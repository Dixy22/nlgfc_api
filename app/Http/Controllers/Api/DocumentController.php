<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class DocumentController extends Controller

{
    use AuthorizesRequests;
    public function __construct()
    {
        $this->authorizeResource(Document::class, 'document');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Document::all());
    }

    /**
     * Display the specified resource.
     */
    public function show(Document $document)
    {
        return response()->json($document);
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
