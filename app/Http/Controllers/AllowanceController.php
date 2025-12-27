<?php

namespace App\Http\Controllers;

use App\Models\Allowance;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AllowanceController extends Controller
{
    /**
     * Display a listing of allowances
     */
    public function index(): JsonResponse
    {
        $allowances = Allowance::orderBy('id')->get();

        return response()->json($allowances);
    }

    /**
     * Store a newly created allowance
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            // Add validation rules based on table structure
        ]);

        $allowance = Allowance::create($validated);

        return response()->json($allowance, 201);
    }

    /**
     * Display the specified allowance
     */
    public function show(Allowance $allowance): JsonResponse
    {
        $allowance->load('employees');

        return response()->json($allowance);
    }

    /**
     * Update the specified allowance
     */
    public function update(Request $request, Allowance $allowance): JsonResponse
    {
        $validated = $request->validate([
            // Add validation rules based on table structure
        ]);

        $allowance->update($validated);

        return response()->json($allowance);
    }

    /**
     * Remove the specified allowance
     */
    public function destroy(Allowance $allowance): JsonResponse
    {
        $allowance->delete();

        return response()->json(['message' => 'Allowance deleted successfully']);
    }

    /**
     * Attach employee to allowance
     */
    public function attachEmployee(Request $request, Allowance $allowance): JsonResponse
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'amount' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        $allowance->employees()->attach($validated['employee_id'], [
            'amount' => $validated['amount'] ?? null,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return response()->json(['message' => 'Employee attached successfully']);
    }

    /**
     * Detach employee from allowance
     */
    public function detachEmployee(Allowance $allowance, int $employeeId): JsonResponse
    {
        $allowance->employees()->detach($employeeId);

        return response()->json(['message' => 'Employee detached successfully']);
    }

    /**
     * Update employee allowance
     */
    public function updateEmployee(Request $request, Allowance $allowance, int $employeeId): JsonResponse
    {
        $validated = $request->validate([
            'amount' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        $allowance->employees()->updateExistingPivot($employeeId, $validated);

        return response()->json(['message' => 'Employee allowance updated successfully']);
    }
}


