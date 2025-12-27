<?php

namespace App\Http\Controllers;

use App\Models\Bonus;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class BonusController extends Controller
{
    /**
     * Display a listing of bonuses
     */
    public function index(): JsonResponse
    {
        $bonuses = Bonus::orderBy('title')->get();

        return response()->json($bonuses);
    }

    /**
     * Store a newly created bonus
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'explanation' => 'nullable|string',
        ]);

        $bonus = Bonus::create($validated);

        return response()->json($bonus, 201);
    }

    /**
     * Display the specified bonus
     */
    public function show(Bonus $bonus): JsonResponse
    {
        $bonus->load('employees');

        return response()->json($bonus);
    }

    /**
     * Update the specified bonus
     */
    public function update(Request $request, Bonus $bonus): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'amount' => 'sometimes|required|numeric|min:0',
            'explanation' => 'nullable|string',
        ]);

        $bonus->update($validated);

        return response()->json($bonus);
    }

    /**
     * Remove the specified bonus
     */
    public function destroy(Bonus $bonus): JsonResponse
    {
        $bonus->delete();

        return response()->json(['message' => 'Bonus deleted successfully']);
    }

    /**
     * Attach employee to bonus
     */
    public function attachEmployee(Request $request, Bonus $bonus): JsonResponse
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'reason' => 'nullable|string',
            'issued_by' => 'nullable|string|max:255',
            'document_number' => 'nullable|string|max:255',
            'document_type' => 'nullable|string|max:255',
            'issuance_date' => 'nullable|date',
            'take_effect_date' => 'nullable|date',
        ]);

        $bonus->employees()->attach($validated['employee_id'], [
            'reason' => $validated['reason'] ?? null,
            'issued_by' => $validated['issued_by'] ?? null,
            'document_number' => $validated['document_number'] ?? null,
            'document_type' => $validated['document_type'] ?? null,
            'issuance_date' => $validated['issuance_date'] ?? null,
            'take_effect_date' => $validated['take_effect_date'] ?? null,
        ]);

        return response()->json(['message' => 'Employee bonus assigned successfully']);
    }

    /**
     * Detach employee from bonus
     */
    public function detachEmployee(Bonus $bonus, int $employeeId): JsonResponse
    {
        $bonus->employees()->detach($employeeId);

        return response()->json(['message' => 'Employee bonus removed successfully']);
    }
}


