<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use Illuminate\Http\Request;

class PartnerController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Partner::class, 'partner');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Partner::all());
    }

    /**
     * Display the specified resource.
     */
    public function show(Partner $partner)
    {
        return response()->json($partner);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'nullable|string|max:255',
        ]);

        $partner = Partner::create($request->all());
        return response()->json($partner, 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Partner $partner)
    {
        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'logo' => 'nullable|string|max:255',
        ]);

        $partner->update($request->all());
        return response()->json($partner);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Partner $partner)
    {
        $partner->delete();
        return response()->json(null, 204);
    }
}
