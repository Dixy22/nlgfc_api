<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FundingType;
use Illuminate\Http\Request;

class FundingTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(FundingType::withCount('projects')->get());
    }

    /**
     * Display the specified resource.
     */
    public function show(FundingType $fundingType)
    {
        return response()->json($fundingType->load('projects'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:funding_types',
        ]);

        $fundingType = FundingType::create($request->all());
        return response()->json($fundingType, 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, FundingType $fundingType)
    {
        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'slug' => 'sometimes|required|string|max:255|unique:funding_types,slug,' . $fundingType->id,
        ]);

        $fundingType->update($request->all());
        return response()->json($fundingType);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FundingType $fundingType)
    {
        $fundingType->delete();
        return response()->json(null, 204);
    }
}

