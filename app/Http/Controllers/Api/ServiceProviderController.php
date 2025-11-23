<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ServiceProvider;
use Illuminate\Http\Request;

class ServiceProviderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(ServiceProvider::all());
    }

    /**
     * Display the specified resource.
     */
    public function show(ServiceProvider $serviceProvider)
    {
        return response()->json($serviceProvider);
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

        $serviceProvider = ServiceProvider::create($request->all());
        return response()->json($serviceProvider, 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ServiceProvider $serviceProvider)
    {
        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'logo' => 'nullable|string|max:255',
        ]);

        $serviceProvider->update($request->all());
        return response()->json($serviceProvider);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ServiceProvider $serviceProvider)
    {
        $serviceProvider->delete();
        return response()->json(null, 204);
    }
}

