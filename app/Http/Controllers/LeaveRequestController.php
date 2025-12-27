<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\EmployeeLeaveBalance;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use Illuminate\Validation\ValidationException;
use Exception;

class LeaveRequestController extends Controller
{
    /**
     * Display a listing of leave requests
     */
    public function index(Request $request): JsonResponse
    {
        $query = LeaveRequest::with([
            'employee',
            'leaveType',
            'approver'
        ]);

        // Filters
        if ($request->has('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('leave_type_id')) {
            $query->where('leave_type_id', $request->leave_type_id);
        }

        $requests = $query->orderBy('start_date', 'desc')->get();

        return response()->json($requests);
    }

    /**
     * Store a newly created leave request
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'employee_id' => 'required|exists:employees,id',
                'leave_type_id' => 'required|exists:leave_types,id',
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
                'start_time' => 'nullable|date_format:H:i:s',
                'end_time' => 'nullable|date_format:H:i:s',
                'days_count' => 'nullable|integer|min:1',
                'reason' => 'nullable|string',
                'document_path' => 'nullable|string|max:255',
                'attachment' => 'nullable|string',
            ]);

            $leaveRequest = LeaveRequest::create($validated);

            return response()->json($leaveRequest->load([
                'employee',
                'leaveType',
                'approver'
            ]), 201);
        } catch (ValidationException $e) {
            return response()->json([
                'error' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (QueryException $e) {
            Log::error('Failed to create leave request', [
                'data' => $request->all(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'Failed to create leave request. Database error occurred.',
                'details' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        } catch (Exception $e) {
            Log::error('Unexpected error while creating leave request', [
                'data' => $request->all(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'An unexpected error occurred while creating the leave request.',
                'details' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Display the specified leave request
     */
    public function show(LeaveRequest $leaveRequest): JsonResponse
    {
        $leaveRequest->load([
            'employee',
            'leaveType',
            'approver'
        ]);

        return response()->json($leaveRequest);
    }

    /**
     * Update the specified leave request
     */
    public function update(Request $request, LeaveRequest $leaveRequest): JsonResponse
    {
        try {
            $validated = $request->validate([
                'employee_id' => 'sometimes|required|exists:employees,id',
                'leave_type_id' => 'sometimes|required|exists:leave_types,id',
                'start_date' => 'sometimes|required|date',
                'end_date' => 'sometimes|required|date|after_or_equal:start_date',
                'start_time' => 'nullable|date_format:H:i:s',
                'end_time' => 'nullable|date_format:H:i:s',
                'days_count' => 'nullable|integer|min:1',
                'reason' => 'nullable|string',
                'document_path' => 'nullable|string|max:255',
                'status' => 'sometimes|in:pending,approved,rejected,cancelled',
                'approved_by' => 'nullable|exists:users,id',
                'attachment' => 'nullable|string',
            ]);

            $oldStatus = $leaveRequest->status;

            // Auto-set approval timestamp when status changes to approved
            if (isset($validated['status']) && $validated['status'] === 'approved' && $oldStatus !== 'approved') {
                $validated['approved_at'] = now();
            }

            $leaveRequest->update($validated);

            // Note: Balance update is handled by LeaveRequest model events

            return response()->json($leaveRequest->load([
                'employee',
                'leaveType',
                'approver'
            ]));
        } catch (ValidationException $e) {
            return response()->json([
                'error' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (QueryException $e) {
            Log::error('Failed to update leave request', [
                'leave_request_id' => $leaveRequest->id,
                'data' => $request->all(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'Failed to update leave request. Database error occurred.',
                'details' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        } catch (Exception $e) {
            Log::error('Unexpected error while updating leave request', [
                'leave_request_id' => $leaveRequest->id,
                'data' => $request->all(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'An unexpected error occurred while updating the leave request.',
                'details' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Remove the specified leave request
     */
    public function destroy(LeaveRequest $leaveRequest): JsonResponse
    {
        $leaveRequest->delete();

        return response()->json(['message' => 'Leave request deleted successfully']);
    }

    /**
     * Get leave requests by employee
     */
    public function byEmployee(int $employeeId): JsonResponse
    {
        $requests = LeaveRequest::with(['leaveType', 'approver'])
            ->where('employee_id', $employeeId)
            ->orderBy('start_date', 'desc')
            ->get();

        return response()->json($requests);
    }

    /**
     * Approve a leave request
     */
    public function approve(Request $request, LeaveRequest $leaveRequest): JsonResponse
    {
        $validated = $request->validate([
            'approved_by' => 'required|exists:users,id',
        ]);

        // Load leave type relationship
        $leaveRequest->load('leaveType');

        // Check if leave type affects balance
        $leaveType = $leaveRequest->leaveType;
        if ($leaveType && $leaveType->affects_balance) {

            // Check balance availability
            $year = $leaveRequest->start_date->year;

            // Calculate current used days from approved requests (excluding this one)
            $currentUsedDays = LeaveRequest::where('employee_id', $leaveRequest->employee_id)
                ->where('leave_type_id', $leaveRequest->leave_type_id)
                ->where('status', 'approved')
                ->whereYear('start_date', $year)
                ->where('id', '!=', $leaveRequest->id) // Exclude current request
                ->sum('days_count');

            // Get or calculate balance
            $balance = EmployeeLeaveBalance::where('employee_id', $leaveRequest->employee_id)
                ->where('leave_type_id', $leaveRequest->leave_type_id)
                ->where('year', $year)
                ->first();

            if ($balance) {
                // Calculate available days: initial_quota + carried_over - current_used
                $availableDays = ($balance->initial_quota + $balance->carried_over_days) - $currentUsedDays;

                if ($availableDays < $leaveRequest->days_count) {
                    return response()->json([
                        'error' => 'Insufficient leave balance',
                        'available' => max(0, $availableDays),
                        'requested' => $leaveRequest->days_count,
                        'current_used' => $currentUsedDays,
                    ], 422);
                }
            } else {
                // No balance record exists yet, calculate quota from applicable rule
                // Load employee with positions to ensure rule service can determine assignment type
                $employee = $leaveRequest->employee;
                if (!$employee->relationLoaded('positions')) {
                    $employee->load('positions.assignmentType');
                }
                $ruleService = new \App\Services\LeaveRuleService();
                $annualQuota = $ruleService->getAnnualQuota($employee, $leaveType);

                // Check for carried over days from previous year
                $previousYearBalance = EmployeeLeaveBalance::where('employee_id', $leaveRequest->employee_id)
                    ->where('leave_type_id', $leaveRequest->leave_type_id)
                    ->where('year', $year - 1)
                    ->first();

                $carriedOverDays = 0;
                if ($previousYearBalance && $leaveType->carry_forward) {
                    $carriedOverDays = min(
                        $previousYearBalance->remaining_days,
                        $leaveType->max_carry_days ?? $previousYearBalance->remaining_days
                    );
                }

                $availableDays = $annualQuota + $carriedOverDays - $currentUsedDays;

                if ($availableDays < $leaveRequest->days_count) {
                    return response()->json([
                        'error' => 'Insufficient leave balance',
                        'available' => max(0, $availableDays),
                        'requested' => $leaveRequest->days_count,
                        'annual_quota' => $annualQuota,
                        'carried_over' => $carriedOverDays,
                        'current_used' => $currentUsedDays,
                    ], 422);
                }
            }
        }

        // Update status - this will trigger model events to update balance
        $leaveRequest->update([
            'status' => 'approved',
            'approved_by' => $validated['approved_by'],
            'approved_at' => now(),
        ]);

        // Refresh the leave request to ensure relationships are loaded
        $leaveRequest->refresh();
        $leaveRequest->load(['employee', 'leaveType', 'approver']);

        return response()->json($leaveRequest);
    }

    /**
     * Reject a leave request
     */
    public function reject(Request $request, LeaveRequest $leaveRequest): JsonResponse
    {
        // If previously approved, restore balance (handled by model events)
        $leaveRequest->update([
            'status' => 'rejected',
        ]);

        return response()->json($leaveRequest->load(['employee', 'leaveType', 'approver']));
    }
}


