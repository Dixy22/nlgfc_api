<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Division;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class DivisionController extends Controller
{
    // No authorization required - public API for website consumption

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Division::with('department');

        // Filter by department if provided
        if ($request->has('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        return response()->json($query->get());
    }

    /**
     * Display the specified resource.
     */
    public function show(Division $division)
    {
        return response()->json($division->load('department'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'department_id' => 'required|exists:departments,id',
            'description' => 'nullable|string',
        ]);

        $division = Division::create($request->all());
        return response()->json($division->load('department'), 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Division $division)
    {
        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'department_id' => 'sometimes|required|exists:departments,id',
            'description' => 'nullable|string',
        ]);

        $division->update($request->all());
        return response()->json($division->load('department'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Division $division)
    {
        $division->delete();
        return response()->json(null, 204);
    }
}
