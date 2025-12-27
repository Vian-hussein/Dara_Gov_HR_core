<?php

namespace App\Http\Controllers;

use App\Models\ServiceRecord;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ServiceRecordController extends Controller
{
    /**
     * Display a listing of service records
     */
    public function index(Request $request): JsonResponse
    {
        $query = ServiceRecord::with([
            'service',
            'office',
            'employee'
        ]);

        // Filters
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('service_id')) {
            $query->where('service_id', $request->service_id);
        }

        if ($request->has('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        $records = $query->orderBy('request_date', 'desc')->paginate(50);

        return response()->json($records);
    }

    /**
     * Store a newly created service record
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'office_id' => 'required|exists:offices,id',
            'employee_id' => 'required|exists:employees,id',
            'client_name' => 'nullable|string|max:255',
            'request_date' => 'required|date',
            'completion_date' => 'nullable|date|after:request_date',
            'status' => 'required|in:pending,in_progress,completed,rejected',
            'processing_time_days' => 'nullable|integer|min:0',
            'feedback_score' => 'nullable|integer|min:1|max:5',
            'notes' => 'nullable|string',
        ]);

        $record = ServiceRecord::create($validated);

        return response()->json($record->load([
            'service',
            'office',
            'employee'
        ]), 201);
    }

    /**
     * Display the specified service record
     */
    public function show(ServiceRecord $serviceRecord): JsonResponse
    {
        $serviceRecord->load([
            'service',
            'office',
            'employee',
            'ratings'
        ]);

        return response()->json($serviceRecord);
    }

    /**
     * Update the specified service record
     */
    public function update(Request $request, ServiceRecord $serviceRecord): JsonResponse
    {
        $validated = $request->validate([
            'service_id' => 'sometimes|required|exists:services,id',
            'office_id' => 'sometimes|required|exists:offices,id',
            'employee_id' => 'sometimes|required|exists:employees,id',
            'client_name' => 'nullable|string|max:255',
            'request_date' => 'sometimes|required|date',
            'completion_date' => 'nullable|date|after:request_date',
            'status' => 'sometimes|required|in:pending,in_progress,completed,rejected',
            'processing_time_days' => 'nullable|integer|min:0',
            'feedback_score' => 'nullable|integer|min:1|max:5',
            'notes' => 'nullable|string',
        ]);

        $serviceRecord->update($validated);

        return response()->json($serviceRecord->load([
            'service',
            'office',
            'employee'
        ]));
    }

    /**
     * Remove the specified service record
     */
    public function destroy(ServiceRecord $serviceRecord): JsonResponse
    {
        $serviceRecord->delete();

        return response()->json(['message' => 'Service record deleted successfully']);
    }

    /**
     * Get records by status
     */
    public function byStatus(string $status): JsonResponse
    {
        $records = ServiceRecord::with([
            'service',
            'office',
            'employee'
        ])
            ->where('status', $status)
            ->orderBy('request_date', 'desc')
            ->get();

        return response()->json($records);
    }

    /**
     * Get records by employee
     */
    public function byEmployee(int $employeeId): JsonResponse
    {
        $records = ServiceRecord::with([
            'service',
            'office'
        ])
            ->where('employee_id', $employeeId)
            ->orderBy('request_date', 'desc')
            ->get();

        return response()->json($records);
    }
}


