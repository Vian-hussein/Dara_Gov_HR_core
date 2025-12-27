<?php

namespace App\Http\Controllers;

use App\Models\EmployeePerformance;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class EmployeePerformanceController extends Controller
{
    /**
     * Display a listing of employee performance records
     */
    public function index(): JsonResponse
    {
        $performances = EmployeePerformance::with('employee')
            ->orderBy('month', 'desc')
            ->get();

        return response()->json($performances);
    }

    /**
     * Store a newly created employee performance record
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'month' => 'required|string|regex:/^\d{4}-\d{2}$/',
            'total_services_completed' => 'nullable|integer|min:0',
            'average_completion_time' => 'nullable|numeric|min:0',
            'average_feedback_score' => 'nullable|numeric|min:0|max:5',
            'bonus_earned' => 'nullable|numeric|min:0',
            'remarks' => 'nullable|string',
        ]);

        $performance = EmployeePerformance::create($validated);

        return response()->json($performance->load('employee'), 201);
    }

    /**
     * Display the specified employee performance record
     */
    public function show(EmployeePerformance $employeePerformance): JsonResponse
    {
        $employeePerformance->load('employee');

        return response()->json($employeePerformance);
    }

    /**
     * Update the specified employee performance record
     */
    public function update(Request $request, EmployeePerformance $employeePerformance): JsonResponse
    {
        $validated = $request->validate([
            'employee_id' => 'sometimes|required|exists:employees,id',
            'month' => 'sometimes|required|string|regex:/^\d{4}-\d{2}$/',
            'total_services_completed' => 'nullable|integer|min:0',
            'average_completion_time' => 'nullable|numeric|min:0',
            'average_feedback_score' => 'nullable|numeric|min:0|max:5',
            'bonus_earned' => 'nullable|numeric|min:0',
            'remarks' => 'nullable|string',
        ]);

        $employeePerformance->update($validated);

        return response()->json($employeePerformance->load('employee'));
    }

    /**
     * Remove the specified employee performance record
     */
    public function destroy(EmployeePerformance $employeePerformance): JsonResponse
    {
        $employeePerformance->delete();

        return response()->json(['message' => 'Employee performance record deleted successfully']);
    }

    /**
     * Get performance records by employee
     */
    public function byEmployee(int $employeeId): JsonResponse
    {
        $performances = EmployeePerformance::where('employee_id', $employeeId)
            ->orderBy('month', 'desc')
            ->get();

        return response()->json($performances);
    }

    /**
     * Get performance records by month
     */
    public function byMonth(string $month): JsonResponse
    {
        $performances = EmployeePerformance::with('employee')
            ->where('month', $month)
            ->orderBy('total_services_completed', 'desc')
            ->get();

        return response()->json($performances);
    }
}


