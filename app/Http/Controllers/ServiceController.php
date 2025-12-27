<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class ServiceController extends Controller
{
    /**
     * Display a listing of services
     */
    public function index(Request $request): JsonResponse
    {
        $query = Service::with(['department', 'office']);

        // Filters
        if ($request->has('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        if ($request->has('office_id')) {
            $query->where('office_id', $request->office_id);
        }

        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $services = $query->orderBy('name')->get();

        return response()->json($services);
    }

    /**
     * Store a newly created service
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'office_id' => 'required|exists:offices,id',
            'code' => 'required|string|max:255|unique:services,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'requirements' => 'nullable|string',
            'processing_time' => 'nullable|string|max:255',
            'fee' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['created_by'] = Auth::id() ?? 1; // Default to user 1 if not authenticated
        $service = Service::create($validated);

        return response()->json($service->load(['department', 'office']), 201);
    }

    /**
     * Display the specified service
     */
    public function show(Service $service): JsonResponse
    {
        $service->load([
            'department',
            'office',
            'creator',
            'updater',
            'serviceRecords',
            'ratings'
        ]);

        return response()->json($service);
    }

    /**
     * Update the specified service
     */
    public function update(Request $request, Service $service): JsonResponse
    {
        $validated = $request->validate([
            'department_id' => 'sometimes|required|exists:departments,id',
            'office_id' => 'sometimes|required|exists:offices,id',
            'code' => 'sometimes|required|string|max:255|unique:services,code,' . $service->id,
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'requirements' => 'nullable|string',
            'processing_time' => 'nullable|string|max:255',
            'fee' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['updated_by'] = Auth::id() ?? 1;
        $service->update($validated);

        return response()->json($service->load(['department', 'office']));
    }

    /**
     * Remove the specified service
     */
    public function destroy(Service $service): JsonResponse
    {
        $service->delete();

        return response()->json(['message' => 'Service deleted successfully']);
    }

    /**
     * Get active services
     */
    public function active(): JsonResponse
    {
        $services = Service::with(['department', 'office'])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return response()->json($services);
    }

    /**
     * Get services by department
     */
    public function byDepartment(int $departmentId): JsonResponse
    {
        $services = Service::with('office')
            ->where('department_id', $departmentId)
            ->orderBy('name')
            ->get();

        return response()->json($services);
    }

    /**
     * Get services by office
     */
    public function byOffice(int $officeId): JsonResponse
    {
        $services = Service::with('department')
            ->where('office_id', $officeId)
            ->orderBy('name')
            ->get();

        return response()->json($services);
    }
}


