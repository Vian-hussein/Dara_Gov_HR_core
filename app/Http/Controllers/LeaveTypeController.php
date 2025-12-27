<?php

namespace App\Http\Controllers;

use App\Models\LeaveType;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class LeaveTypeController extends Controller
{
    /**
     * Display a listing of leave types
     */
    public function index(): JsonResponse
    {
        $leaveTypes = LeaveType::orderBy('name_ar')->get();

        return response()->json($leaveTypes);
    }

    /**
     * Store a newly created leave type
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'name_ar' => 'required|string|max:100',
            'requires_approval' => 'boolean',
            'requires_document' => 'boolean',
            'paid' => 'boolean',
            'affects_balance' => 'boolean',
            'gender_restriction' => 'required|in:all,male,female',
            'carry_forward' => 'boolean',
            'max_carry_days' => 'nullable|integer|min:0',
        ]);

        $leaveType = LeaveType::create($validated);

        return response()->json($leaveType, 201);
    }

    /**
     * Display the specified leave type
     */
    public function show(LeaveType $leaveType): JsonResponse
    {
        $leaveType->load([
            'leaveBalances.employee',
            'leaveRequests.employee',
            'rules'
        ]);

        return response()->json($leaveType);
    }

    /**
     * Update the specified leave type
     */
    public function update(Request $request, LeaveType $leaveType): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:100',
            'name_ar' => 'sometimes|required|string|max:100',
            'requires_approval' => 'boolean',
            'requires_document' => 'boolean',
            'paid' => 'boolean',
            'affects_balance' => 'boolean',
            'gender_restriction' => 'sometimes|required|in:all,male,female',
            'carry_forward' => 'boolean',
            'max_carry_days' => 'nullable|integer|min:0',
        ]);

        $leaveType->update($validated);

        return response()->json($leaveType);
    }

    /**
     * Remove the specified leave type
     */
    public function destroy(LeaveType $leaveType): JsonResponse
    {
        $leaveType->delete();

        return response()->json(['message' => 'Leave type deleted successfully']);
    }
}


