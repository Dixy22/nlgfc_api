<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Redberry\PageBuilderPlugin\Models\PageBuilderBlock;

class PageController extends Controller
{
    public function show(string $slug, Request $request)
    {
        $page = Page::where('slug', $slug)->firstOrFail();

        $rows = PageBuilderBlock::query()
            ->where('page_builder_blockable_type', Page::class)
            ->where('page_builder_blockable_id', $page->id)
            ->orderBy('order')
            ->get(['id', 'block_type', 'order', 'data']);

        $blocks = $rows->map(function (PageBuilderBlock $row) {
            // If the plugin already casts `data` to array, this will be an array.
            // If not, fallback to decoding.
            $data = is_array($row->data) ? $row->data : (json_decode($row->data ?? '[]', true) ?: []);

            return [
                'id'    => (string) $row->id,   // uuid
                'type'  => $row->block_type,    // e.g. "RichTextBlock"
                'data'  => $data,               // form payload
                'order' => (int) $row->order,
            ];
        })->values();

        return response()->json([
            'slug'       => $page->slug,
            'title'      => $page->title,
            'blocks'     => $blocks,
            'updated_at' => $page->updated_at,
        ]);
    }
}
