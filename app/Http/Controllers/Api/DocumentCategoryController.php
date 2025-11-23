<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DocumentCategory;
use Illuminate\Http\Request;

class DocumentCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Get main categories with their children
        if ($request->has('main_only') && $request->main_only) {
            return response()->json(DocumentCategory::mainCategories()->with('children')->get());
        }

        return response()->json(DocumentCategory::with(['parent', 'children'])->get());
    }

    /**
     * Display the specified resource.
     */
    public function show(DocumentCategory $documentCategory)
    {
        return response()->json($documentCategory->load(['parent', 'children', 'documents']));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:document_categories,id',
            'order' => 'nullable|integer|min:0',
        ]);

        $documentCategory = DocumentCategory::create($request->all());
        return response()->json($documentCategory->load(['parent', 'children']), 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DocumentCategory $documentCategory)
    {
        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'parent_id' => 'nullable|exists:document_categories,id',
            'order' => 'nullable|integer|min:0',
        ]);

        $documentCategory->update($request->all());
        return response()->json($documentCategory->load(['parent', 'children']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DocumentCategory $documentCategory)
    {
        $documentCategory->delete();
        return response()->json(null, 204);
    }
}

