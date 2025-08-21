<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Vacancy;
use Illuminate\Http\Request;

class VacancyController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Vacancy::class, 'vacancy');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Vacancy::all());
    }

    /**
     * Display the specified resource.
     */
    public function show(Vacancy $vacancy)
    {
        return response()->json($vacancy);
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
