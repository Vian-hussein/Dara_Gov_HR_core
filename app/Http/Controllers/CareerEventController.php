<?php

namespace App\Http\Controllers;

use App\Models\CareerEvent;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CareerEventController extends Controller
{
    /**
     * Display a listing of career events
     */
    public function index(): JsonResponse
    {
        $events = CareerEvent::with('employee')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($events);
    }

    /**
     * Store a newly created career event
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            // Add more validation based on table structure
        ]);

        $event = CareerEvent::create($validated);

        return response()->json($event->load('employee'), 201);
    }

    /**
     * Display the specified career event
     */
    public function show(CareerEvent $careerEvent): JsonResponse
    {
        $careerEvent->load('employee');

        return response()->json($careerEvent);
    }

    /**
     * Update the specified career event
     */
    public function update(Request $request, CareerEvent $careerEvent): JsonResponse
    {
        $validated = $request->validate([
            'employee_id' => 'sometimes|required|exists:employees,id',
            // Add more validation based on table structure
        ]);

        $careerEvent->update($validated);

        return response()->json($careerEvent->load('employee'));
    }

    /**
     * Remove the specified career event
     */
    public function destroy(CareerEvent $careerEvent): JsonResponse
    {
        $careerEvent->delete();

        return response()->json(['message' => 'Career event deleted successfully']);
    }

    /**
     * Get career events by employee
     */
    public function byEmployee(int $employeeId): JsonResponse
    {
        $events = CareerEvent::where('employee_id', $employeeId)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($events);
    }
}


