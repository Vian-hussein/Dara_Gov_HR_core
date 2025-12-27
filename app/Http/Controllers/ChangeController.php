<?php

namespace App\Http\Controllers;

use App\Models\Change;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ChangeController extends Controller
{
    /**
     * Display a listing of changes
     */
    public function index(Request $request): JsonResponse
    {
        $query = Change::with([
            'classification',
            'department',
            'position'
        ]);

        // Filters
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        if ($request->has('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        $changes = $query->orderBy('created_at', 'desc')->paginate(50);

        return response()->json($changes);
    }

    /**
     * Store a newly created change
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'type' => 'required|in:appointment,commencement,promotion,exceptional_promotion,transfer,delegation,secondment,temporary_assignment,assignment_end,classification_change,salary_increase,salary_deduction,bonus,disciplinary_action,training,leave_grant,leave_return,resignation,termination,retirement,death,absence,marital_status_change,certificate_update,office_reassignment,address_update',
            'name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'document_type' => 'nullable|string|max:255',
            'document_number' => 'nullable|string|max:255',
            'issuance_date' => 'nullable|date',
            'take_effect_date' => 'nullable|date',
            'classification_id' => 'nullable|exists:classifications,id',
            'department_id' => 'nullable|exists:departments,id',
            'position_id' => 'nullable|exists:positions,id',
            'salary_modification' => 'boolean',
            'new_salary_base' => 'nullable|numeric|min:0',
            'effective_globally' => 'boolean',
            'issued_by' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $change = Change::create($validated);

        return response()->json($change->load([
            'classification',
            'department',
            'position'
        ]), 201);
    }

    /**
     * Display the specified change
     */
    public function show(Change $change): JsonResponse
    {
        $change->load([
            'classification',
            'department',
            'position',
            'employees'
        ]);

        return response()->json($change);
    }

    /**
     * Update the specified change
     */
    public function update(Request $request, Change $change): JsonResponse
    {
        $validated = $request->validate([
            'type' => 'sometimes|required|in:appointment,commencement,promotion,exceptional_promotion,transfer,delegation,secondment,temporary_assignment,assignment_end,classification_change,salary_increase,salary_deduction,bonus,disciplinary_action,training,leave_grant,leave_return,resignation,termination,retirement,death,absence,marital_status_change,certificate_update,office_reassignment,address_update',
            'name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'document_type' => 'nullable|string|max:255',
            'document_number' => 'nullable|string|max:255',
            'issuance_date' => 'nullable|date',
            'take_effect_date' => 'nullable|date',
            'classification_id' => 'nullable|exists:classifications,id',
            'department_id' => 'nullable|exists:departments,id',
            'position_id' => 'nullable|exists:positions,id',
            'salary_modification' => 'boolean',
            'new_salary_base' => 'nullable|numeric|min:0',
            'effective_globally' => 'boolean',
            'issued_by' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $change->update($validated);

        return response()->json($change->load([
            'classification',
            'department',
            'position'
        ]));
    }

    /**
     * Remove the specified change
     */
    public function destroy(Change $change): JsonResponse
    {
        $change->delete();

        return response()->json(['message' => 'Change deleted successfully']);
    }

    /**
     * Attach employee to change
     */
    public function attachEmployee(Request $request, Change $change): JsonResponse
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'from_salary_value' => 'nullable|numeric|min:0',
            'to_salary_value' => 'nullable|numeric|min:0',
            'document_type' => 'nullable|string|max:255',
            'document_number' => 'nullable|string|max:255',
            'issuance_date' => 'nullable|date',
            'take_place_date' => 'nullable|date',
        ]);

        $change->employees()->attach($validated['employee_id'], [
            'from_salary_value' => $validated['from_salary_value'] ?? null,
            'to_salary_value' => $validated['to_salary_value'] ?? null,
            'document_type' => $validated['document_type'] ?? null,
            'document_number' => $validated['document_number'] ?? null,
            'issuance_date' => $validated['issuance_date'] ?? null,
            'take_place_date' => $validated['take_place_date'] ?? null,
        ]);

        return response()->json(['message' => 'Employee attached successfully']);
    }

    /**
     * Detach employee from change
     */
    public function detachEmployee(Change $change, int $employeeId): JsonResponse
    {
        $change->employees()->detach($employeeId);

        return response()->json(['message' => 'Employee detached successfully']);
    }

    /**
     * Get changes by type
     */
    public function byType(string $type): JsonResponse
    {
        $changes = Change::with([
            'classification',
            'department',
            'position'
        ])
            ->where('type', $type)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($changes);
    }
}


