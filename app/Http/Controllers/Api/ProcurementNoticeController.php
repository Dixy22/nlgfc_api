<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ProcurementNotice;
use Illuminate\Http\Request;

class ProcurementNoticeController extends Controller
{
    /**
     * Display a listing of the resource with pagination.
     */
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 15);
        $query = ProcurementNotice::with('user')
            ->where('status', 'active')
            ->orderBy('closing_date', 'asc');

        // Filter by type if provided
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        // Filter by status if provided
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        return response()->json($query->paginate($perPage));
    }

    /**
     * Display the specified resource.
     */
    public function show(ProcurementNotice $procurementNotice)
    {
        return response()->json($procurementNotice->load('user'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:procurement_notices',
            'description' => 'required|string',
            'type' => 'required|string|max:255',
            'reference' => 'nullable|string|max:255',
            'closing_date' => 'required|date',
            'status' => 'required|in:active,closed,cancelled',
        ]);

        $procurementNotice = ProcurementNotice::create($request->all());
        return response()->json($procurementNotice->load('user'), 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ProcurementNotice $procurementNotice)
    {
        $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'slug' => 'sometimes|required|string|max:255|unique:procurement_notices,slug,' . $procurementNotice->id,
            'description' => 'sometimes|required|string',
            'type' => 'sometimes|required|string|max:255',
            'reference' => 'nullable|string|max:255',
            'closing_date' => 'sometimes|required|date',
            'status' => 'sometimes|required|in:active,closed,cancelled',
        ]);

        $procurementNotice->update($request->all());
        return response()->json($procurementNotice->load('user'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProcurementNotice $procurementNotice)
    {
        $procurementNotice->delete();
        return response()->json(null, 204);
    }
}

