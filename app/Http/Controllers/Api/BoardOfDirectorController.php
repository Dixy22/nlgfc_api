<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BoardOfDirector;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class BoardOfDirectorController extends Controller
{
    use AuthorizesRequests;
    public function __construct()
    {
        $this->authorizeResource(BoardOfDirector::class, 'boardOfDirector');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(BoardOfDirector::all());
    }

    /**
     * Display the specified resource.
     */
    public function show(BoardOfDirector $boardOfDirector)
    {
        return response()->json($boardOfDirector);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'image' => 'nullable|string|max:255',
            'status' => 'required|boolean',
            'sort_order' => 'nullable|integer',
            'bio' => 'nullable|string',
        ]);

        $boardOfDirector = BoardOfDirector::create($request->all());
        return response()->json($boardOfDirector, 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BoardOfDirector $boardOfDirector)
    {
        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'position' => 'sometimes|required|string|max:255',
            'image' => 'nullable|string|max:255',
            'status' => 'sometimes|required|boolean',
            'sort_order' => 'nullable|integer',
            'bio' => 'nullable|string',
        ]);

        $boardOfDirector->update($request->all());
        return response()->json($boardOfDirector);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BoardOfDirector $boardOfDirector)
    {
        $boardOfDirector->delete();
        return response()->json(null, 204);
    }
}
