<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BoardOfDirector;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class BoardOfDirectorController extends Controller
{
    /**
     * Display a listing of the resource.
     * Returns only active board members, ordered by sort_order (ascending).
     */
    public function index()
    {
        // Status is stored as string ('active'/'inactive') or boolean (true/false)
        $boardMembers = BoardOfDirector::where(function($query) {
                $query->where('status', 'active')
                      ->orWhere('status', true)
                      ->orWhere('status', 1);
            })
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc') // Secondary sort for consistency
            ->get();
        
        return response()->json($boardMembers);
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
