<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ProjectController extends Controller
{
    // No authorization required - public API for website consumption

    /**
     * Display a listing of the resource with pagination.
     */
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 15);
        $query = Project::with(['status', 'fundingType', 'page'])
            ->orderBy('created_at', 'desc');

        // Filter by status if provided
        if ($request->has('project_status_id')) {
            $query->where('project_status_id', $request->project_status_id);
        }

        // Filter by funding type if provided
        if ($request->has('funding_type_id')) {
            $query->where('funding_type_id', $request->funding_type_id);
        }

        // Search by name if provided
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        return response()->json($query->paginate($perPage));
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        return response()->json($project->load(['status', 'fundingType', 'page', 'laProjectsStats']));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:projects',
            'category' => 'nullable|string|max:255',
            'status' => 'nullable|string|max:255',
            'subcategory' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'logo' => 'nullable|string|max:255',
            'bg_image' => 'nullable|string|max:255',
            'components' => 'nullable|string',
            'website' => 'nullable|string|max:255',
            'page_id' => 'nullable|exists:pages,id',
        ]);

        $project = Project::create($request->all());
        return response()->json($project, 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'slug' => 'sometimes|required|string|max:255|unique:projects,slug,' . $project->id,
            'category' => 'nullable|string|max:255',
            'status' => 'nullable|string|max:255',
            'subcategory' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'logo' => 'nullable|string|max:255',
            'bg_image' => 'nullable|string|max:255',
            'components' => 'nullable|string',
            'website' => 'nullable|string|max:255',
            'page_id' => 'nullable|exists:pages,id',
        ]);

        $project->update($request->all());
        return response()->json($project);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        $project->delete();
        return response()->json(null, 204);
    }
}
