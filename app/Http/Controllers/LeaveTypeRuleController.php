<?php

namespace App\Http\Controllers;

use App\Models\LeaveTypeRule;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class LeaveTypeRuleController extends Controller
{
    /**
     * Display a listing of leave type rules
     */
    public function index(Request $request): JsonResponse
    {
        $query = LeaveTypeRule::with(['leaveType', 'assignmentType']);

        // Filter by leave type if provided
        if ($request->has('leave_type_id')) {
            $query->where('leave_type_id', $request->leave_type_id);
        }

        $rules = $query->get();

        return response()->json($rules);
    }

    /**
     * Store a newly created leave type rule
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'leave_type_id' => 'required|exists:leave_types,id',
            'assignment_type_id' => 'nullable|exists:assignment_types,id',
            'min_years_service' => 'required|integer|min:0',
            'max_years_service' => 'nullable|integer|min:0|gt:min_years_service',
            'min_age' => 'nullable|integer|min:18|max:100',
            'max_age' => 'nullable|integer|min:18|max:100|gt:min_age',
            'annual_quota_days' => 'required|integer|min:0',
            'paid_ratio' => 'required|numeric|min:0|max:1',
        ]);

        $rule = LeaveTypeRule::create($validated);

        return response()->json($rule->load(['leaveType', 'assignmentType']), 201);
    }

    /**
     * Display the specified leave type rule
     */
    public function show(LeaveTypeRule $leaveTypeRule): JsonResponse
    {
        $leaveTypeRule->load(['leaveType', 'assignmentType']);

        return response()->json($leaveTypeRule);
    }

    /**
     * Update the specified leave type rule
     */
    public function update(Request $request, LeaveTypeRule $leaveTypeRule): JsonResponse
    {
        $validated = $request->validate([
            'leave_type_id' => 'sometimes|required|exists:leave_types,id',
            'assignment_type_id' => 'nullable|exists:assignment_types,id',
            'min_years_service' => 'sometimes|required|integer|min:0',
            'max_years_service' => 'nullable|integer|min:0|gt:min_years_service',
            'min_age' => 'nullable|integer|min:18|max:100',
            'max_age' => 'nullable|integer|min:18|max:100|gt:min_age',
            'annual_quota_days' => 'sometimes|required|integer|min:0',
            'paid_ratio' => 'sometimes|required|numeric|min:0|max:1',
        ]);

        $leaveTypeRule->update($validated);

        return response()->json($leaveTypeRule->load(['leaveType', 'assignmentType']));
    }

    /**
     * Remove the specified leave type rule
     */
    public function destroy(LeaveTypeRule $leaveTypeRule): JsonResponse
    {
        $leaveTypeRule->delete();

        return response()->json(['message' => 'Leave type rule deleted successfully']);
    }
}


