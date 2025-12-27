<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Services\LeaveServices\AttendanceResolver;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Exception;

class AttendanceController extends Controller
{
    /**
     * Display a listing of attendance records
     */
    public function index(): JsonResponse
    {
        $attendances = Attendance::with('employee')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($attendances);
    }

    /**
     * Store a newly created attendance record
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            // Add more validation based on table structure
        ]);

        $attendance = Attendance::create($validated);

        return response()->json($attendance->load('employee'), 201);
    }

    /**
     * Display the specified attendance record
     */
    public function show(Attendance $attendance): JsonResponse
    {
        $attendance->load('employee');

        return response()->json($attendance);
    }

    /**
     * Update the specified attendance record
     */
    public function update(Request $request, Attendance $attendance): JsonResponse
    {
        $validated = $request->validate([
            'employee_id' => 'sometimes|required|exists:employees,id',
            // Add more validation based on table structure
        ]);

        $attendance->update($validated);

        return response()->json($attendance->load('employee'));
    }

    /**
     * Remove the specified attendance record
     */
    public function destroy(Attendance $attendance): JsonResponse
    {
        $attendance->delete();

        return response()->json(['message' => 'Attendance record deleted successfully']);
    }

    /**
     * Get attendance by employee
     */
    public function byEmployee(int $employeeId): JsonResponse
    {
        $attendances = Attendance::where('employee_id', $employeeId)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($attendances);
    }

    /**
     * Resolve attendance day for an employee on a specific date
     *
     * This endpoint tests the AttendanceResolver service by:
     * - Finding employee by email
     * - Resolving attendance for the given date
     * - Returning the resolved attendance day record
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function resolveAttendance(Request $request): JsonResponse
    {

        try {

            // Validate request
            $validated = $request->validate([
                'email' => 'required|email|exists:employees,email',
                'date' => 'required|date',
            ]);
            

            // Find employee by email
            $employee = Employee::where('email', $validated['email'])->first();

            if (!$employee) {
                return response()->json([
                    'error' => 'Employee not found',
                    'message' => 'No employee found with the provided email address.'
                ], 404);
            }

            // Parse date
            try {
                $date = Carbon::parse($validated['date']);
            } catch (\Exception $e) {
                return response()->json([
                    'error' => 'Invalid date format',
                    'message' => 'The date provided is not in a valid format. Use Y-m-d format (e.g., 2025-12-13).',
                    'details' => $e->getMessage()
                ], 422);
            }

            // Resolve attendance using the service
            $resolver = new AttendanceResolver();
            $attendanceDay = $resolver->resolve($employee, $date);

            // Load relationships for better response
            $attendanceDay->load(['employee', 'department']);

            return response()->json([
                'success' => true,
                'message' => 'Attendance resolved successfully',
                'data' => [
                    'attendance_day' => $attendanceDay,
                    'employee' => [
                        'id' => $employee->id,
                        'name' => $employee->full_name,
                        'email' => $employee->email,
                        'required_minutes_per_day' => $employee->required_minutes_per_day,
                    ],
                    'date' => $date->format('Y-m-d'),
                    'summary' => [
                        'status' => $attendanceDay->status,
                        'worked_minutes' => $attendanceDay->worked_minutes,
                        'expected_minutes' => $attendanceDay->expected_minutes,
                        'leave_minutes' => $attendanceDay->leave_minutes,
                        'absence_minutes' => $attendanceDay->absence_minutes,
                        'accountable' => $attendanceDay->accountable,
                        'worked_hours' => round($attendanceDay->worked_minutes / 60, 2),
                        'expected_hours' => round($attendanceDay->expected_minutes / 60, 2),
                        'leave_hours' => round($attendanceDay->leave_minutes / 60, 2),
                        'absence_hours' => round($attendanceDay->absence_minutes / 60, 2),
                    ]
                ]
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'error' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (Exception $e) {
            Log::error('Error resolving attendance', [
                'email' => $request->input('email'),
                'date' => $request->input('date'),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'error' => 'Failed to resolve attendance',
                'message' => 'An error occurred while resolving attendance.',
                'details' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }
}


