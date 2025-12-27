<?php

namespace App\Http\Controllers;

use App\Models\DisciplinaryAction;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class DisciplinaryActionController extends Controller
{
    /**
     * Display a listing of disciplinary actions
     */
    public function index(Request $request): JsonResponse
    {
        $query = DisciplinaryAction::with(['employee', 'issuer']);

        // Filter by employee if provided
        if ($request->has('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        // Filter by type if provided
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        // Filter by status if provided
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range if provided
        if ($request->has('from_date')) {
            $query->where('incident_date', '>=', $request->from_date);
        }

        if ($request->has('to_date')) {
            $query->where('incident_date', '<=', $request->to_date);
        }

        $disciplinaryActions = $query->orderBy('incident_date', 'desc')->get();

        return response()->json($disciplinaryActions);
    }

    /**
     * Store a newly created disciplinary action
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'type' => 'required|in:warning,suspension,fine,dismissal',
            'incident_date' => 'required|date',
            'description' => 'required|string',
            'violation_code' => 'nullable|string|max:255',
            'fine_amount' => 'nullable|numeric|min:0',
            'suspension_days' => 'nullable|integer|min:0',
            'decision_number' => 'nullable|string|max:255',
            'issued_by' => 'required|exists:users,id',
            'status' => 'sometimes|in:active,appealed,cancelled',
        ]);

        // Validate type-specific fields
        if ($validated['type'] === 'fine' && empty($validated['fine_amount'])) {
            return response()->json([
                'message' => 'Fine amount is required for fine type disciplinary actions'
            ], 422);
        }

        if ($validated['type'] === 'suspension' && empty($validated['suspension_days'])) {
            return response()->json([
                'message' => 'Suspension days is required for suspension type disciplinary actions'
            ], 422);
        }

        $disciplinaryAction = DisciplinaryAction::create($validated);

        return response()->json($disciplinaryAction->load(['employee', 'issuer']), 201);
    }

    /**
     * Display the specified disciplinary action
     */
    public function show(DisciplinaryAction $disciplinaryAction): JsonResponse
    {
        $disciplinaryAction->load(['employee', 'issuer']);

        return response()->json($disciplinaryAction);
    }

    /**
     * Update the specified disciplinary action
     */
    public function update(Request $request, DisciplinaryAction $disciplinaryAction): JsonResponse
    {
        $validated = $request->validate([
            'employee_id' => 'sometimes|required|exists:employees,id',
            'type' => 'sometimes|required|in:warning,suspension,fine,dismissal',
            'incident_date' => 'sometimes|required|date',
            'description' => 'sometimes|required|string',
            'violation_code' => 'nullable|string|max:255',
            'fine_amount' => 'nullable|numeric|min:0',
            'suspension_days' => 'nullable|integer|min:0',
            'decision_number' => 'nullable|string|max:255',
            'issued_by' => 'sometimes|required|exists:users,id',
            'status' => 'sometimes|in:active,appealed,cancelled',
        ]);

        // Validate type-specific fields if type is being updated
        if (isset($validated['type'])) {
            if ($validated['type'] === 'fine' && empty($validated['fine_amount']) && empty($disciplinaryAction->fine_amount)) {
                return response()->json([
                    'message' => 'Fine amount is required for fine type disciplinary actions'
                ], 422);
            }

            if ($validated['type'] === 'suspension' && empty($validated['suspension_days']) && empty($disciplinaryAction->suspension_days)) {
                return response()->json([
                    'message' => 'Suspension days is required for suspension type disciplinary actions'
                ], 422);
            }
        }

        $disciplinaryAction->update($validated);

        return response()->json($disciplinaryAction->load(['employee', 'issuer']));
    }

    /**
     * Remove the specified disciplinary action
     */
    public function destroy(DisciplinaryAction $disciplinaryAction): JsonResponse
    {
        $disciplinaryAction->delete();

        return response()->json(['message' => 'Disciplinary action deleted successfully']);
    }

    /**
     * Get disciplinary actions by employee
     */
    public function byEmployee(int $employeeId): JsonResponse
    {
        $disciplinaryActions = DisciplinaryAction::with(['issuer'])
            ->where('employee_id', $employeeId)
            ->orderBy('incident_date', 'desc')
            ->get();

        return response()->json($disciplinaryActions);
    }

    /**
     * Get active disciplinary actions
     */
    public function active(): JsonResponse
    {
        $disciplinaryActions = DisciplinaryAction::with(['employee', 'issuer'])
            ->active()
            ->orderBy('incident_date', 'desc')
            ->get();

        return response()->json($disciplinaryActions);
    }
}
