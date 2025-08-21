<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ExecutiveManagement;
use Illuminate\Http\Request;

class ExecutiveManagementController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(ExecutiveManagement::class, 'executiveManagement');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(ExecutiveManagement::all());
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
