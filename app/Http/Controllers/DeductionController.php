<?php

namespace App\Http\Controllers;

use App\Models\Deduction;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class DeductionController extends Controller
{
    /**
     * Display a listing of deductions
     */
    public function index(): JsonResponse
    {
        $deductions = Deduction::orderBy('id')->get();

        return response()->json($deductions);
    }

    /**
     * Store a newly created deduction
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            // Add validation rules based on table structure
        ]);

        $deduction = Deduction::create($validated);

        return response()->json($deduction, 201);
    }

    /**
     * Display the specified deduction
     */
    public function show(Deduction $deduction): JsonResponse
    {
        $deduction->load('employees');

        return response()->json($deduction);
    }

    /**
     * Update the specified deduction
     */
    public function update(Request $request, Deduction $deduction): JsonResponse
    {
        $validated = $request->validate([
            // Add validation rules based on table structure
        ]);

        $deduction->update($validated);

        return response()->json($deduction);
    }

    /**
     * Remove the specified deduction
     */
    public function destroy(Deduction $deduction): JsonResponse
    {
        $deduction->delete();

        return response()->json(['message' => 'Deduction deleted successfully']);
    }

    /**
     * Attach employee to deduction
     */
    public function attachEmployee(Request $request, Deduction $deduction): JsonResponse
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'amount' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        $deduction->employees()->attach($validated['employee_id'], [
            'amount' => $validated['amount'] ?? null,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return response()->json(['message' => 'Employee attached successfully']);
    }

    /**
     * Detach employee from deduction
     */
    public function detachEmployee(Deduction $deduction, int $employeeId): JsonResponse
    {
        $deduction->employees()->detach($employeeId);

        return response()->json(['message' => 'Employee detached successfully']);
    }

    /**
     * Update employee deduction
     */
    public function updateEmployee(Request $request, Deduction $deduction, int $employeeId): JsonResponse
    {
        $validated = $request->validate([
            'amount' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        $deduction->employees()->updateExistingPivot($employeeId, $validated);

        return response()->json(['message' => 'Employee deduction updated successfully']);
    }
}


