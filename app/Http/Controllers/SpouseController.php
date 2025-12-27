<?php

namespace App\Http\Controllers;

use App\Models\Spouse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SpouseController extends Controller
{
    /**
     * Display a listing of spouses
     */
    public function index(): JsonResponse
    {
        $spouses = Spouse::with(['employee', 'children'])->get();

        return response()->json($spouses);
    }

    /**
     * Store a newly created spouse
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'name' => 'required|string|max:255',
            'national_id' => 'nullable|string|max:255',
            'birth_date' => 'required|date',
            'marriage_date' => 'required|date',
            'occupation' => 'nullable|string|max:255',
        ]);

        $spouse = Spouse::create($validated);

        return response()->json($spouse->load('employee'), 201);
    }

    /**
     * Display the specified spouse
     */
    public function show(Spouse $spouse): JsonResponse
    {
        $spouse->load(['employee', 'children']);

        return response()->json($spouse);
    }

    /**
     * Update the specified spouse
     */
    public function update(Request $request, Spouse $spouse): JsonResponse
    {
        $validated = $request->validate([
            'employee_id' => 'sometimes|required|exists:employees,id',
            'name' => 'sometimes|required|string|max:255',
            'national_id' => 'nullable|string|max:255',
            'birth_date' => 'sometimes|required|date',
            'marriage_date' => 'sometimes|required|date',
            'occupation' => 'nullable|string|max:255',
        ]);

        $spouse->update($validated);

        return response()->json($spouse->load('employee'));
    }

    /**
     * Remove the specified spouse
     */
    public function destroy(Spouse $spouse): JsonResponse
    {
        $spouse->delete();

        return response()->json(['message' => 'Spouse deleted successfully']);
    }

    /**
     * Get spouses by employee
     */
    public function byEmployee(int $employeeId): JsonResponse
    {
        $spouses = Spouse::with('children')
            ->where('employee_id', $employeeId)
            ->get();

        return response()->json($spouses);
    }
}


