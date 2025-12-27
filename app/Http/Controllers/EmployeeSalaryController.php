<?php

namespace App\Http\Controllers;

use App\Models\EmployeeSalary;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class EmployeeSalaryController extends Controller
{
    /**
     * Display a listing of employee salaries
     */
    public function index(): JsonResponse
    {
        $salaries = EmployeeSalary::with([
            'employee',
            'classification',
            'level'
        ])->orderBy('created_at', 'desc')->get();

        return response()->json($salaries);
    }

    /**
     * Store a newly created employee salary
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            // Add validation rules based on table structure
            'employee_id' => 'required|exists:employees,id',
            'classification_id' => 'nullable|exists:classifications,id',
            'level_id' => 'nullable|exists:levels,id',
        ]);

        $salary = EmployeeSalary::create($validated);

        return response()->json($salary->load([
            'employee',
            'classification',
            'level'
        ]), 201);
    }

    /**
     * Display the specified employee salary
     */
    public function show(EmployeeSalary $employeeSalary): JsonResponse
    {
        $employeeSalary->load([
            'employee',
            'classification',
            'level'
        ]);

        return response()->json($employeeSalary);
    }

    /**
     * Update the specified employee salary
     */
    public function update(Request $request, EmployeeSalary $employeeSalary): JsonResponse
    {
        $validated = $request->validate([
            // Add validation rules based on table structure
            'employee_id' => 'sometimes|required|exists:employees,id',
            'classification_id' => 'nullable|exists:classifications,id',
            'level_id' => 'nullable|exists:levels,id',
        ]);

        $employeeSalary->update($validated);

        return response()->json($employeeSalary->load([
            'employee',
            'classification',
            'level'
        ]));
    }

    /**
     * Remove the specified employee salary
     */
    public function destroy(EmployeeSalary $employeeSalary): JsonResponse
    {
        $employeeSalary->delete();

        return response()->json(['message' => 'Employee salary deleted successfully']);
    }

    /**
     * Get salaries by employee
     */
    public function byEmployee(int $employeeId): JsonResponse
    {
        $salaries = EmployeeSalary::with(['classification', 'level'])
            ->where('employee_id', $employeeId)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($salaries);
    }
}


