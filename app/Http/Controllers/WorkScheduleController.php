<?php

namespace App\Http\Controllers;

use App\Models\WorkSchedule;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class WorkScheduleController extends Controller
{
    /**
     * Display a listing of work schedules
     */
    public function index(): JsonResponse
    {
        $schedules = WorkSchedule::with('employee')->get();

        return response()->json($schedules);
    }

    /**
     * Store a newly created work schedule
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            // Add more validation based on table structure
        ]);

        $schedule = WorkSchedule::create($validated);

        return response()->json($schedule->load('employee'), 201);
    }

    /**
     * Display the specified work schedule
     */
    public function show(WorkSchedule $workSchedule): JsonResponse
    {
        $workSchedule->load('employee');

        return response()->json($workSchedule);
    }

    /**
     * Update the specified work schedule
     */
    public function update(Request $request, WorkSchedule $workSchedule): JsonResponse
    {
        $validated = $request->validate([
            'employee_id' => 'sometimes|required|exists:employees,id',
            // Add more validation based on table structure
        ]);

        $workSchedule->update($validated);

        return response()->json($workSchedule->load('employee'));
    }

    /**
     * Remove the specified work schedule
     */
    public function destroy(WorkSchedule $workSchedule): JsonResponse
    {
        $workSchedule->delete();

        return response()->json(['message' => 'Work schedule deleted successfully']);
    }

    /**
     * Get work schedules by employee
     */
    public function byEmployee(int $employeeId): JsonResponse
    {
        $schedules = WorkSchedule::where('employee_id', $employeeId)->get();

        return response()->json($schedules);
    }
}


