<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Vacancy;
use Illuminate\Http\Request;

class VacancyController extends Controller
{
    // No authorization required - public API for website consumption

    /**
     * Display a listing of the resource with pagination.
     */
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 15);
        $query = Vacancy::with(['department', 'user'])
            ->orderBy('created_at', 'desc');

        // Filter by status if provided
        if ($request->has('status')) {
            $query->where('status', $request->status);
        } else {
            // Default to active vacancies only
            $query->where('status', 'active');
        }

        // Filter by department if provided
        if ($request->has('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        // Filter expired vacancies
        if ($request->has('include_expired') && !$request->include_expired) {
            $query->where(function($q) {
                $q->whereNull('expiry_date')
                  ->orWhere('expiry_date', '>=', now());
            });
        }

        // Search by title if provided
        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        return response()->json($query->paginate($perPage));
    }

    /**
     * Display the specified resource.
     */
    public function show(Vacancy $vacancy)
    {
        return response()->json($vacancy->load(['department', 'user']));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:vacancies',
            'description' => 'nullable|string',
            'department_id' => 'required|exists:departments,id',
            'user_id' => 'required|exists:users,id',
            'location' => 'nullable|string|max:255',
            'expiry_date' => 'nullable|date',
            'status' => 'required|string|max:255',
        ]);

        $vacancy = Vacancy::create($request->all());
        return response()->json($vacancy, 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Vacancy $vacancy)
    {
        $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'slug' => 'sometimes|required|string|max:255|unique:vacancies,slug,' . $vacancy->id,
            'description' => 'nullable|string',
            'department_id' => 'sometimes|required|exists:departments,id',
            'user_id' => 'sometimes|required|exists:users,id',
            'location' => 'nullable|string|max:255',
            'expiry_date' => 'nullable|date',
            'status' => 'sometimes|required|string|max:255',
        ]);

        $vacancy->update($request->all());
        return response()->json($vacancy);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vacancy $vacancy)
    {
        $vacancy->delete();
        return response()->json(null, 204);
    }
}
