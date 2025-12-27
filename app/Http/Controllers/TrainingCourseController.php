<?php

namespace App\Http\Controllers;

use App\Models\TrainingCourse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class TrainingCourseController extends Controller
{
    /**
     * Display a listing of training courses
     */
    public function index(): JsonResponse
    {
        $courses = TrainingCourse::with('employee')
            ->orderBy('start_date', 'desc')
            ->get();

        return response()->json($courses);
    }

    /**
     * Store a newly created training course
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'title' => 'required|string|max:255',
            'institution' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        $course = TrainingCourse::create($validated);

        return response()->json($course->load('employee'), 201);
    }

    /**
     * Display the specified training course
     */
    public function show(TrainingCourse $trainingCourse): JsonResponse
    {
        $trainingCourse->load('employee');

        return response()->json($trainingCourse);
    }

    /**
     * Update the specified training course
     */
    public function update(Request $request, TrainingCourse $trainingCourse): JsonResponse
    {
        $validated = $request->validate([
            'employee_id' => 'sometimes|required|exists:employees,id',
            'title' => 'sometimes|required|string|max:255',
            'institution' => 'sometimes|required|string|max:255',
            'start_date' => 'sometimes|required|date',
            'end_date' => 'sometimes|required|date|after:start_date',
        ]);

        $trainingCourse->update($validated);

        return response()->json($trainingCourse->load('employee'));
    }

    /**
     * Remove the specified training course
     */
    public function destroy(TrainingCourse $trainingCourse): JsonResponse
    {
        $trainingCourse->delete();

        return response()->json(['message' => 'Training course deleted successfully']);
    }

    /**
     * Get training courses by employee
     */
    public function byEmployee(int $employeeId): JsonResponse
    {
        $courses = TrainingCourse::where('employee_id', $employeeId)
            ->orderBy('start_date', 'desc')
            ->get();

        return response()->json($courses);
    }
}


