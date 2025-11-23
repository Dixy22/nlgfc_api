<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LANews;
use Illuminate\Http\Request;

class LANewsController extends Controller
{
    /**
     * Display a listing of the resource with pagination.
     */
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 15);
        $query = LANews::with(['local_authority', 'user'])
            ->where('status', 'published')
            ->orderBy('created_at', 'desc');

        // Filter by local authority if provided
        if ($request->has('local_authority_id')) {
            $query->where('local_authority_id', $request->local_authority_id);
        }

        return response()->json($query->paginate($perPage));
    }

    /**
     * Display the specified resource.
     */
    public function show(LANews $lANews)
    {
        return response()->json($lANews->load(['local_authority', 'user']));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:l_a_news',
            'content' => 'required|string',
            'status' => 'required|in:draft,review,published,archived',
            'image' => 'nullable|string|max:255',
            'local_authority_id' => 'required|exists:local_authorities,id',
        ]);

        $lANews = LANews::create($request->all());
        return response()->json($lANews->load(['local_authority', 'user']), 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, LANews $lANews)
    {
        $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'slug' => 'sometimes|required|string|max:255|unique:l_a_news,slug,' . $lANews->id,
            'content' => 'sometimes|required|string',
            'status' => 'sometimes|required|in:draft,review,published,archived',
            'image' => 'nullable|string|max:255',
            'local_authority_id' => 'sometimes|required|exists:local_authorities,id',
        ]);

        $lANews->update($request->all());
        return response()->json($lANews->load(['local_authority', 'user']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LANews $lANews)
    {
        $lANews->delete();
        return response()->json(null, 204);
    }
}

