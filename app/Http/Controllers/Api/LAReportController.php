<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LAReport;
use Illuminate\Http\Request;

class LAReportController extends Controller
{
    /**
     * Display a listing of the resource with pagination.
     */
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 15);
        $query = LAReport::with(['localAuthority', 'user'])
            ->orderBy('created_at', 'desc');

        // Filter by local authority if provided
        if ($request->has('local_authority_id')) {
            $query->where('local_authority_id', $request->local_authority_id);
        }

        // Filter by type if provided
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        // Filter by period if provided
        if ($request->has('period')) {
            $query->where('period', $request->period);
        }

        return response()->json($query->paginate($perPage));
    }

    /**
     * Display the specified resource.
     */
    public function show(LAReport $lAReport)
    {
        return response()->json($lAReport->load(['localAuthority', 'user']));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:financial,technical',
            'period' => 'required|in:quarterly,annually',
            'file' => 'required|string|max:255',
            'description' => 'nullable|string',
            'local_authority_id' => 'required|exists:local_authorities,id',
        ]);

        $lAReport = LAReport::create($request->all());
        return response()->json($lAReport->load(['localAuthority', 'user']), 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, LAReport $lAReport)
    {
        $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'type' => 'sometimes|required|in:financial,technical',
            'period' => 'sometimes|required|in:quarterly,annually',
            'file' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'local_authority_id' => 'sometimes|required|exists:local_authorities,id',
        ]);

        $lAReport->update($request->all());
        return response()->json($lAReport->load(['localAuthority', 'user']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LAReport $lAReport)
    {
        $lAReport->delete();
        return response()->json(null, 204);
    }
}

