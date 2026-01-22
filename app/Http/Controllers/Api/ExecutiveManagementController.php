<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ExecutiveManagement;
use Illuminate\Http\Request;

class ExecutiveManagementController extends Controller
{
    /**
     * Display a listing of the resource.
     * Returns only active executive management, ordered by sort_order (ascending).
     */
    public function index()
    {
        // Status is stored as string ('active'/'inactive') or boolean (true/false)
        $executives = ExecutiveManagement::where(function($query) {
                $query->where('status', 'active')
                      ->orWhere('status', true)
                      ->orWhere('status', 1);
            })
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc') // Secondary sort for consistency
            ->get();
        
        return response()->json($executives);
    }

    /**
     * Display the specified resource.
     */
    public function show(ExecutiveManagement $executiveManagement)
    {
        return response()->json($executiveManagement);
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

        $executiveManagement = ExecutiveManagement::create($request->all());
        return response()->json($executiveManagement, 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ExecutiveManagement $executiveManagement)
    {
        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'position' => 'sometimes|required|string|max:255',
            'image' => 'nullable|string|max:255',
            'status' => 'sometimes|required|boolean',
            'sort_order' => 'nullable|integer',
            'bio' => 'nullable|string',
        ]);

        $executiveManagement->update($request->all());
        return response()->json($executiveManagement);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ExecutiveManagement $executiveManagement)
    {
        $executiveManagement->delete();
        return response()->json(null, 204);
    }
}
