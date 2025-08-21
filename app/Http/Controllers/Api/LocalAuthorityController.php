<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LocalAuthority;
use Illuminate\Http\Request;

class LocalAuthorityController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(LocalAuthority::class, 'localAuthority');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(LocalAuthority::all());
    }

    /**
     * Display the specified resource.
     */
    public function show(LocalAuthority $localAuthority)
    {
        return response()->json($localAuthority);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:local_authorities',
        ]);

        $localAuthority = LocalAuthority::create($request->all());
        return response()->json($localAuthority, 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, LocalAuthority $localAuthority)
    {
        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'slug' => 'sometimes|required|string|max:255|unique:local_authorities,slug,' . $localAuthority->id,
        ]);

        $localAuthority->update($request->all());
        return response()->json($localAuthority);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LocalAuthority $localAuthority)
    {
        $localAuthority->delete();
        return response()->json(null, 204);
    }
}
