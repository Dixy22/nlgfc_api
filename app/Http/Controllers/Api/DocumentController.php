<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class DocumentController extends Controller
{
    // No authorization required - public API for website consumption

    /**
     * Display a listing of the resource with pagination.
     */
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 15);
        $query = Document::with(['DocumentCategory', 'user'])
            ->orderBy('created_at', 'desc');

        // Filter by category if provided
        if ($request->has('document_category_id')) {
            $query->where('document_category_id', $request->document_category_id);
        }

        // Search by name if provided
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        return response()->json($query->paginate($perPage));
    }

    /**
     * Display the specified resource.
     */
    public function show(Document $document)
    {
        return response()->json($document->load(['DocumentCategory', 'user']));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'files' => 'required|string|max:255',
            'document_category_id' => 'required|exists:document_categories,id',
        ]);

        $document = Document::create($request->all());
        return response()->json($document, 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Document $document)
    {
        $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'files' => 'sometimes|required|string|max:255',
            'document_category_id' => 'sometimes|required|exists:document_categories,id',
        ]);

        $document->update($request->all());
        return response()->json($document);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Document $document)
    {
        $document->delete();
        return response()->json(null, 204);
    }
}
