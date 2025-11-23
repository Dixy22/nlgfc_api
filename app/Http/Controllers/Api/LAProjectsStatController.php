<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LAProjectsStat;
use Illuminate\Http\Request;

class LAProjectsStatController extends Controller
{
    /**
     * Display a listing of the resource with pagination.
     */
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 15);
        $query = LAProjectsStat::with(['project', 'localAuthority', 'user'])
            ->orderBy('created_at', 'desc');

        // Filter by local authority if provided
        if ($request->has('local_authority_id')) {
            $query->where('local_authority_id', $request->local_authority_id);
        }

        // Filter by project if provided
        if ($request->has('project_id')) {
            $query->where('project_id', $request->project_id);
        }

        return response()->json($query->paginate($perPage));
    }

    /**
     * Display the specified resource.
     */
    public function show(LAProjectsStat $lAProjectsStat)
    {
        return response()->json($lAProjectsStat->load(['project', 'localAuthority', 'user']));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'local_authority_id' => 'required|exists:local_authorities,id',
            'total_projects' => 'required|integer|min:0',
            'no_of_beneficiaries' => 'nullable|integer|min:0',
            'total_funds_disbursed' => 'required|numeric|min:0',
        ]);

        $lAProjectsStat = LAProjectsStat::create($request->all());
        return response()->json($lAProjectsStat->load(['project', 'localAuthority', 'user']), 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, LAProjectsStat $lAProjectsStat)
    {
        $request->validate([
            'project_id' => 'sometimes|required|exists:projects,id',
            'local_authority_id' => 'sometimes|required|exists:local_authorities,id',
            'total_projects' => 'sometimes|required|integer|min:0',
            'no_of_beneficiaries' => 'nullable|integer|min:0',
            'total_funds_disbursed' => 'sometimes|required|numeric|min:0',
        ]);

        $lAProjectsStat->update($request->all());
        return response()->json($lAProjectsStat->load(['project', 'localAuthority', 'user']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LAProjectsStat $lAProjectsStat)
    {
        $lAProjectsStat->delete();
        return response()->json(null, 204);
    }
}

