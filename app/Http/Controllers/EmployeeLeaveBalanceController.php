<?php

namespace App\Http\Controllers;

use App\Models\EmployeeLeaveBalance;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class EmployeeLeaveBalanceController extends Controller
{
    /**
     * Display a listing of employee leave balances
     */
    public function index(): JsonResponse
    {
        $balances = EmployeeLeaveBalance::with([
            'employee',
            'leaveType'
        ])->get();

        return response()->json($balances);
    }

    /**
     * Store a newly created employee leave balance
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'leave_type_id' => 'required|exists:leave_types,id',
            // Add more validation based on table structure
        ]);

        $balance = EmployeeLeaveBalance::create($validated);

        return response()->json($balance->load([
            'employee',
            'leaveType'
        ]), 201);
    }

    /**
     * Display the specified employee leave balance
     */
    public function show(EmployeeLeaveBalance $employeeLeaveBalance): JsonResponse
    {
        $employeeLeaveBalance->load([
            'employee',
            'leaveType'
        ]);

        return response()->json($employeeLeaveBalance);
    }

    /**
     * Update the specified employee leave balance
     */
    public function update(Request $request, EmployeeLeaveBalance $employeeLeaveBalance): JsonResponse
    {
        $validated = $request->validate([
            'employee_id' => 'sometimes|required|exists:employees,id',
            'leave_type_id' => 'sometimes|required|exists:leave_types,id',
            // Add more validation based on table structure
        ]);

        $employeeLeaveBalance->update($validated);

        return response()->json($employeeLeaveBalance->load([
            'employee',
            'leaveType'
        ]));
    }

    /**
     * Remove the specified employee leave balance
     */
    public function destroy(EmployeeLeaveBalance $employeeLeaveBalance): JsonResponse
    {
        $employeeLeaveBalance->delete();

        return response()->json(['message' => 'Employee leave balance deleted successfully']);
    }

    /**
     * Get balances by employee
     */
    public function byEmployee(int $employeeId): JsonResponse
    {
        $balances = EmployeeLeaveBalance::with('leaveType')
            ->where('employee_id', $employeeId)
            ->get();

        return response()->json($balances);
    }

    /**
     * Get calculated annual quotas for all leave types for an employee
     * This calculates quotas from applicable rules even if no balance exists
     */
    public function getAnnualQuotas(int $employeeId, Request $request): JsonResponse
    {
        $year = $request->input('year', date('Y'));

        $employee = \App\Models\Employee::with('positions.assignmentType')->find($employeeId);

        if (!$employee) {
            return response()->json(['error' => 'Employee not found'], 404);
        }

        $leaveTypes = \App\Models\LeaveType::all();
        $ruleService = new \App\Services\LeaveRuleService();
        $quotas = [];

        foreach ($leaveTypes as $leaveType) {
            $quota = $ruleService->getAnnualQuota($employee, $leaveType);
            $quotas[] = [
                'leave_type_id' => $leaveType->id,
                'annual_quota_days' => $quota,
            ];
        }

        return response()->json([
            'employee_id' => $employeeId,
            'year' => $year,
            'quotas' => $quotas,
        ]);
    }

    /**
     * Calculate and refresh balances for an employee based on applicable rules
     */
    public function calculateForEmployee(int $employeeId, Request $request): JsonResponse
    {
        $year = $request->input('year', date('Y'));

        $employee = \App\Models\Employee::with('positions.assignmentType')->find($employeeId);

        if (!$employee) {
            return response()->json(['error' => 'Employee not found'], 404);
        }

        $leaveTypes = \App\Models\LeaveType::all();
        $ruleService = new \App\Services\LeaveRuleService();
        $calculatedBalances = [];

        foreach ($leaveTypes as $leaveType) {
            // Get applicable rule
            $rule = $ruleService->getApplicableRule($employee, $leaveType);

            // Calculate or update balance
            $balance = EmployeeLeaveBalance::recalculateFor($employeeId, $leaveType->id, $year);

            if ($balance) {
                $calculatedBalances[] = [
                    'balance' => $balance->load('leaveType'),
                    'applicable_rule' => $rule ? [
                        'id' => $rule->id,
                        'annual_quota_days' => $rule->annual_quota_days,
                        'assignment_type' => $rule->assignmentType ? [
                            'id' => $rule->assignmentType->id,
                            'name' => $rule->assignmentType->name,
                        ] : null,
                        'min_years_service' => $rule->min_years_service,
                        'max_years_service' => $rule->max_years_service,
                        'min_age' => $rule->min_age,
                        'max_age' => $rule->max_age,
                    ] : null,
                ];
            }
        }

        return response()->json([
            'employee_id' => $employeeId,
            'year' => $year,
            'balances' => $calculatedBalances,
        ]);
    }
}


