<?php

namespace App\Http\Controllers;

use App\Models\{Page, PageVersion, BlockType};
use App\Http\Resources\{PageResource, PageVersionResource};
use App\Services\BlocksRegistry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PageController extends Controller
{
    // PUBLIC
    public function showPublic($slug)
    {
        $page = Page::with('publishedVersion')->where('slug', $slug)->first();
        if (!$page || !$page->publishedVersion) {
            return response()->json(['error' => 'Not found'], 404);
        }
        return new PageResource($page);
    }

    // ADMIN (no auth for now)
    public function getOrCreateDraft($slug, Request $req)
    {
        $page = Page::firstOrCreate(['slug' => $slug], ['title' => ucfirst($slug)]);
        $draft = $page->versions()->where('status','draft')->first();
        if (!$draft) {
            $draft = $page->versions()->create([
                'label' => 'draft-'.now()->format('Ymd-His'),
                'status' => 'draft',
                'is_current_published' => false,
                'created_by' => 'admin',
                'created_at' => now(),
            ]);
        }
        $draft->load(['blocks.type','page']);
        return new PageVersionResource($draft);
    }

    public function saveDraft($slug, Request $req)
    {
        $registry = BlocksRegistry::map();

        $validated = $req->validate([
            'title'  => 'nullable|string|max:255',
            'blocks' => 'array',
            'blocks.*.type'  => 'required|string',
            'blocks.*.props' => 'array',
        ]);

        $page = Page::firstOrCreate(['slug' => $slug]);
        if (!empty($validated['title'])) {
            $page->title = $validated['title'];
            $page->save();
        }

        $blocks = $validated['blocks'] ?? [];

        // per-block validation based on registry (RELAXED for drafts)
        // Allow saving incomplete blocks while editing; enforce strict rules at publish time.
        foreach ($blocks as $i => $b) {
            $typeKey = $b['type'];
            if (!isset($registry[$typeKey])) {
                return response()->json(['error' => "Unknown block type: {$typeKey} at index {$i}"], 422);
            }
            $rules = [];
            foreach ($registry[$typeKey]['fields'] as $field) {
                $name = $field['name'];
                $rule = $field['rules'] ?? 'nullable';
                // Relax any 'required' rules for draft saves
                $rule = preg_replace('/\brequired\b/', 'nullable', $rule);
                $rules["props.{$name}"] = $rule;
            }
            Validator::make($b, $rules)->validate();
        }

        $draft = $page->versions()->where('status','draft')->first()
              ?? $page->versions()->create([
                    'label' => 'draft-'.now()->format('Ymd-His'),
                    'status' => 'draft',
                    'is_current_published' => false,
                    'created_by' => 'admin',
                    'created_at' => now(),
                 ]);

        DB::transaction(function () use ($draft, $blocks) {
            $draft->blocks()->delete();

            $typeMap = BlockType::pluck('id','type_key'); // cache

            foreach ($blocks as $i => $b) {
                $typeKey = $b['type'];
                // ensure block type exists in DB
                if (!isset($typeMap[$typeKey])) {
                    $bt = \App\Models\BlockType::create([
                        'type_key' => $typeKey,
                        'display_name' => ucfirst($typeKey),
                    ]);
                    $typeMap[$typeKey] = $bt->id;
                }

                $draft->blocks()->create([
                    'block_type_id' => $typeMap[$typeKey],
                    'sort_index'    => $i,
                    'props_json'    => $b['props'] ?? (object)[],
                ]);
            }
        });

        $draft->load(['blocks.type','page']);
        return new PageVersionResource($draft);
    }

    public function publish($slug)
    {
        $page = Page::where('slug', $slug)->firstOrFail();
        $draft = $page->versions()->where('status','draft')->with(['blocks.type'])->first();
        if (!$draft) return response()->json(['error' => 'No draft'], 400);

        // STRICT validation before publishing
        $registry = BlocksRegistry::map();
        foreach ($draft->blocks as $i => $block) {
            $typeKey = $block->type->type_key ?? null;
            if (!$typeKey || !isset($registry[$typeKey])) {
                return response()->json(['error' => "Unknown block type at index {$i}"], 422);
            }
            $rules = [];
            foreach ($registry[$typeKey]['fields'] as $field) {
                $name = $field['name'];
                $rule = $field['rules'] ?? 'nullable';
                $rules["props.{$name}"] = $rule; // do not relax for publish
            }
            $data = ['props' => is_array($block->props_json) ? $block->props_json : (array) json_decode(json_encode($block->props_json), true)];
            $validator = Validator::make($data, $rules);
            if ($validator->fails()) {
                return response()->json(['error' => 'Validation failed', 'messages' => $validator->errors(), 'block_index' => $i, 'block_type' => $typeKey], 422);
            }
        }

        DB::transaction(function () use ($page, $draft) {
            $page->versions()->where('is_current_published', true)->update(['is_current_published' => false]);
            $pub = $page->versions()->create([
                'label' => 'v'.now()->format('Ymd-His'),
                'status' => 'published',
                'is_current_published' => true,
                'created_by' => 'admin',
                'created_at' => now(),
            ]);

            foreach ($draft->blocks as $b) {
                $pub->blocks()->create([
                    'block_type_id' => $b->block_type_id,
                    'sort_index'    => $b->sort_index,
                    'props_json'    => $b->props_json,
                    'key'           => $b->key,
                ]);
            }
        });

        return response()->json(['ok' => true]);
    }

    // LIST PAGES (admin)
public function index()
{
    $pages = \App\Models\Page::withCount([
        'versions as drafts_count' => fn($q) => $q->where('status','draft'),
        'versions as published_count' => fn($q) => $q->where('status','published'),
    ])->with('publishedVersion')->orderBy('slug')->get();

    return $pages->map(fn($p) => [
        'slug' => $p->slug,
        'title' => $p->title,
        'has_published' => (bool) $p->publishedVersion,
        'drafts' => $p->drafts_count,
        'published' => $p->published_count,
        'updated_at' => $p->updated_at?->toDateTimeString(),
    ]);
}

// CREATE PAGE (admin)
public function store(Request $req)
{
    $data = $req->validate([
        'slug' => 'required|string|max:150|unique:pages,slug',
        'title' => 'nullable|string|max:255',
    ]);

    $page = \App\Models\Page::create([
        'slug' => $data['slug'],
        'title' => $data['title'] ?? ucfirst($data['slug']),
    ]);

    // make an empty draft so the editor opens with it
    $page->versions()->create([
        'label' => 'draft-'.now()->format('Ymd-His'),
        'status' => 'draft',
        'is_current_published' => false,
        'created_by' => 'admin',
        'created_at' => now(),
    ]);

    return response()->json(['ok' => true]);
}

// DELETE PAGE (admin)
public function destroy($slug)
{
    $page = \App\Models\Page::where('slug',$slug)->first();
    if (!$page) return response()->json(['error' => 'Not found'], 404);
    $page->delete();
    return response()->json(['ok' => true]);
}

// --- BLOCK CRUD for the DRAFT version ---

protected function requireDraft(string $slug): \App\Models\PageVersion
{
    $page = \App\Models\Page::firstOrCreate(['slug' => $slug], ['title' => ucfirst($slug)]);
    $draft = $page->versions()->where('status','draft')->first();
    if (!$draft) {
        $draft = $page->versions()->create([
            'label' => 'draft-'.now()->format('Ymd-His'),
            'status' => 'draft',
            'is_current_published' => false,
            'created_by' => 'admin',
            'created_at' => now(),
        ]);
    }
    return $draft;
}

// CREATE block (append or insert at index)
public function blockCreate($slug, Request $req)
{
    $draft = $this->requireDraft($slug);
    $registry = \App\Services\BlocksRegistry::map();

    $data = $req->validate([
        'type' => 'required|string',
        'props' => 'array',
        'index' => 'nullable|integer|min:0',
    ]);

    $typeKey = $data['type'];
    if (!isset($registry[$typeKey])) {
        return response()->json(['error' => "Unknown block type {$typeKey}"], 422);
    }

    $typeId = \App\Models\BlockType::firstOrCreate(
        ['type_key' => $typeKey],
        ['display_name' => ucfirst($typeKey)]
    )->id;

    // shift sort_index if inserting in middle
    $insertAt = $data['index'] ?? $draft->blocks()->count();
    \DB::transaction(function () use ($draft, $insertAt) {
        $draft->blocks()->where('sort_index','>=',$insertAt)->increment('sort_index');
    });

    $block = $draft->blocks()->create([
        'block_type_id' => $typeId,
        'sort_index'    => $insertAt,
        'props_json'    => $data['props'] ?? (object)[],
    ]);

    $block->load('type');
    return new \App\Http\Resources\BlockResource($block);
}

// UPDATE block props
public function blockUpdate($slug, $blockId, Request $req)
{
    $draft = $this->requireDraft($slug);
    $block = $draft->blocks()->where('id',$blockId)->with('type')->first();
    if (!$block) return response()->json(['error' => 'Block not found'], 404);

    $registry = \App\Services\BlocksRegistry::map();
    $typeKey = $block->type->type_key;

    // validate against registry
    $rules = ['props' => 'required|array'];
    foreach ($registry[$typeKey]['fields'] as $field) {
        $rules["props.{$field['name']}"] = $field['rules'] ?? 'nullable';
    }
    $data = $req->validate($rules);

    $block->update(['props_json' => $data['props']]);
    $block->refresh()->load('type');
    return new \App\Http\Resources\BlockResource($block);
}

// MOVE block (to target index)
public function blockMove($slug, $blockId, Request $req)
{
    $draft = $this->requireDraft($slug);
    $data = $req->validate(['to' => 'required|integer|min:0']);

    $blocks = $draft->blocks()->orderBy('sort_index')->get();
    $fromIdx = $blocks->firstWhere('id', (int)$blockId)?->sort_index;
    if ($fromIdx === null) return response()->json(['error' => 'Block not found'], 404);

    $toIdx = $data['to'];
    if ($toIdx == $fromIdx) return response()->json(['ok' => true]);

    \DB::transaction(function () use ($draft, $fromIdx, $toIdx, $blockId) {
        if ($toIdx > $fromIdx) {
            $draft->blocks()->whereBetween('sort_index', [$fromIdx+1, $toIdx])->decrement('sort_index');
        } else {
            $draft->blocks()->whereBetween('sort_index', [$toIdx, $fromIdx-1])->increment('sort_index');
        }
        $draft->blocks()->where('id',$blockId)->update(['sort_index' => $toIdx]);
    });

    return response()->json(['ok' => true]);
}

// DUPLICATE block (inserts copy after original)
public function blockDuplicate($slug, $blockId)
{
    $draft = $this->requireDraft($slug);
    $orig = $draft->blocks()->where('id',$blockId)->first();
    if (!$orig) return response()->json(['error' => 'Block not found'], 404);

    $insertAt = $orig->sort_index + 1;
    \DB::transaction(function () use ($draft, $orig, $insertAt) {
        $draft->blocks()->where('sort_index','>=',$insertAt)->increment('sort_index');
        $draft->blocks()->create([
            'block_type_id' => $orig->block_type_id,
            'sort_index'    => $insertAt,
            'props_json'    => $orig->props_json,
            'key'           => $orig->key,
        ]);
    });

    return response()->json(['ok' => true]);
}

// DELETE block
public function blockDelete($slug, $blockId)
{
    $draft = $this->requireDraft($slug);
    $block = $draft->blocks()->where('id',$blockId)->first();
    if (!$block) return response()->json(['error' => 'Block not found'], 404);

    $deletedIndex = $block->sort_index;
    \DB::transaction(function () use ($draft, $block, $deletedIndex) {
        $block->delete();
        $draft->blocks()->where('sort_index','>', $deletedIndex)->decrement('sort_index');
    });

    return response()->json(['ok' => true]);
}

}
