<?php

namespace App\Http\Controllers;

use App\Models\Citizenship;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CitizenshipController extends Controller
{
    /**
     * Display a listing of citizenships
     */
    public function index(): JsonResponse
    {
        $citizenships = Citizenship::orderBy('country')->get();

        return response()->json($citizenships);
    }

    /**
     * Store a newly created citizenship
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'country' => 'required|string|max:255',
        ]);

        $citizenship = Citizenship::create($validated);

        return response()->json($citizenship, 201);
    }

    /**
     * Display the specified citizenship
     */
    public function show(Citizenship $citizenship): JsonResponse
    {
        $citizenship->load('employees');

        return response()->json($citizenship);
    }

    /**
     * Update the specified citizenship
     */
    public function update(Request $request, Citizenship $citizenship): JsonResponse
    {
        $validated = $request->validate([
            'country' => 'sometimes|required|string|max:255',
        ]);

        $citizenship->update($validated);

        return response()->json($citizenship);
    }

    /**
     * Remove the specified citizenship
     */
    public function destroy(Citizenship $citizenship): JsonResponse
    {
        $citizenship->delete();

        return response()->json(['message' => 'Citizenship deleted successfully']);
    }

    /**
     * Attach employee to citizenship
     */
    public function attachEmployee(Request $request, Citizenship $citizenship): JsonResponse
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'type' => 'required|in:by_birth,by_naturalization,residency',
            'acquisition_date' => 'nullable|date',
            'passport_number' => 'nullable|string|max:255',
        ]);

        $citizenship->employees()->attach($validated['employee_id'], [
            'type' => $validated['type'],
            'acquisition_date' => $validated['acquisition_date'] ?? null,
            'passport_number' => $validated['passport_number'] ?? null,
        ]);

        return response()->json(['message' => 'Employee attached successfully']);
    }

    /**
     * Detach employee from citizenship
     */
    public function detachEmployee(Citizenship $citizenship, int $employeeId): JsonResponse
    {
        $citizenship->employees()->detach($employeeId);

        return response()->json(['message' => 'Employee detached successfully']);
    }
}


