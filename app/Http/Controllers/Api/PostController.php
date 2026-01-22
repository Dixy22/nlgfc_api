<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PostController extends Controller
{
    /**
     * Display a listing of the resource with pagination.
     */
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 15);
        $query = Post::with(['category', 'localAuthority', 'user'])
            ->where('status', 'published')
            ->orderBy('created_at', 'desc');

        // Filter by category if provided
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by local authority if provided
        if ($request->has('local_authority_id')) {
            $query->where('local_authority_id', $request->local_authority_id);
        }

        // Search by title if provided
        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        return response()->json($query->paginate($perPage));
    }

    public function latest($count = 3)
    {
        $posts = Post::with('category') // Eager load relationships if needed
            ->where('status', 'published') // Only published posts
            ->orderBy('created_at', 'desc')
            ->take($count)
            ->get();

        return response()->json($posts);
    }

    /**
     * Display the specified resource.
     * Supports both ID and slug lookups
     */
    public function show(Request $request, $post)
    {
        // Try to find by slug first, then fallback to ID
        // Both must be published
        $postModel = Post::where('status', 'published')
            ->where(function($query) use ($post) {
                $query->where('slug', $post)
                      ->orWhere('id', $post);
            })
            ->first();
        
        if (!$postModel) {
            abort(404, 'Post not found');
        }
            
        return response()->json($postModel->load(['category', 'localAuthority', 'user']));
    }
}
