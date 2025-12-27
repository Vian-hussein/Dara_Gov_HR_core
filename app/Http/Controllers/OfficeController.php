<?php

namespace App\Http\Controllers;

use App\Models\Office;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use Illuminate\Validation\ValidationException;
use Exception;

class OfficeController extends Controller
{
    /**
     * Display a listing of offices
     */
    public function index(): JsonResponse
    {
        try {
            $offices = Office::with(['department', 'manager'])
                ->orderBy('name')
                ->get();

            return response()->json($offices);
        } catch (QueryException $e) {
            Log::error('Failed to retrieve offices', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'Failed to retrieve offices. Database error occurred.'
            ], 500);
        } catch (Exception $e) {
            Log::error('Unexpected error while retrieving offices', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'An unexpected error occurred while retrieving offices.'
            ], 500);
        }
    }

    /**
     * Store a newly created office
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'department_id' => 'required|exists:departments,id',
                'name' => 'required|string|max:255',
                'code' => 'nullable|string|max:255|unique:offices,code',
                'location' => 'required|string|max:255',
                'building' => 'nullable|string|max:255',
                'floor' => 'nullable|string|max:255',
                'capacity' => 'nullable|integer|min:0',
                'manager_id' => 'nullable|exists:employees,id',
                'status' => 'nullable|in:active,inactive,closed',
                'phone' => 'nullable|string|max:255',
                'email' => 'nullable|email|max:255',
                'description' => 'nullable|string',
            ], [
                'department_id.required' => 'Department is required.',
                'department_id.exists' => 'The selected department does not exist.',
                'name.required' => 'Office name is required.',
                'name.string' => 'Office name must be a string.',
                'name.max' => 'Office name must not exceed 255 characters.',
                'code.string' => 'Office code must be a string.',
                'code.max' => 'Office code must not exceed 255 characters.',
                'code.unique' => 'The office code has already been taken.',
                'location.required' => 'Office location is required.',
                'location.string' => 'Office location must be a string.',
                'location.max' => 'Office location must not exceed 255 characters.',
                'building.string' => 'Building must be a string.',
                'building.max' => 'Building must not exceed 255 characters.',
                'floor.string' => 'Floor must be a string.',
                'floor.max' => 'Floor must not exceed 255 characters.',
                'capacity.integer' => 'Capacity must be an integer.',
                'capacity.min' => 'Capacity must be a positive number.',
                'manager_id.exists' => 'The selected manager does not exist.',
                'status.in' => 'Status must be one of: active, inactive, closed.',
                'phone.string' => 'Phone must be a string.',
                'phone.max' => 'Phone must not exceed 255 characters.',
                'email.email' => 'Email must be a valid email address.',
                'email.max' => 'Email must not exceed 255 characters.',
                'description.string' => 'Description must be a string.',
            ]);

            // Verify department exists and is not soft-deleted
            $department = Department::find($validated['department_id']);
            if (!$department) {
                return response()->json([
                    'error' => 'Validation failed',
                    'errors' => ['department_id' => ['The selected department does not exist.']]
                ], 422);
            }

            // Verify manager exists if provided
            if (isset($validated['manager_id'])) {
                $manager = Employee::find($validated['manager_id']);
                if (!$manager) {
                    return response()->json([
                        'error' => 'Validation failed',
                        'errors' => ['manager_id' => ['The selected manager does not exist.']]
                    ], 422);
                }
            }

            // Set default status if not provided
            if (!isset($validated['status'])) {
                $validated['status'] = 'active';
            }

            $office = Office::create($validated);

            return response()->json($office->load(['department', 'manager']), 201);
        } catch (ValidationException $e) {
            return response()->json([
                'error' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (QueryException $e) {
            Log::error('Failed to create office', [
                'data' => $request->all(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'Failed to create office. Database error occurred.'
            ], 500);
        } catch (Exception $e) {
            Log::error('Unexpected error while creating office', [
                'data' => $request->all(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'An unexpected error occurred while creating the office.'
            ], 500);
        }
    }

    /**
     * Display the specified office
     */
    public function show(Office $office): JsonResponse
    {
        try {
            // Load relationships in groups to handle errors gracefully
            $relationships = [
                ['department', 'manager'],
                ['employeePositions.employee'],
                ['services'],
                ['serviceRecords']
            ];

            foreach ($relationships as $group) {
                try {
                    $office->load($group);
                } catch (\Exception $e) {
                    Log::warning('Failed to load relationship group: ' . implode(', ', $group), [
                        'office_id' => $office->id,
                        'error' => $e->getMessage()
                    ]);
                    // Continue loading other relationships
                }
            }

            return response()->json($office);
        } catch (QueryException $e) {
            Log::error('Failed to retrieve office', [
                'office_id' => $office->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'Failed to retrieve office. Database error occurred.'
            ], 500);
        } catch (Exception $e) {
            Log::error('Unexpected error while retrieving office', [
                'office_id' => $office->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'An unexpected error occurred while retrieving the office.'
            ], 500);
        }
    }

    /**
     * Update the specified office
     */
    public function update(Request $request, Office $office): JsonResponse
    {
        try {
            $validated = $request->validate([
                'department_id' => 'sometimes|required|exists:departments,id',
                'name' => 'sometimes|required|string|max:255',
                'code' => 'nullable|string|max:255|unique:offices,code,' . $office->id,
                'location' => 'sometimes|required|string|max:255',
                'building' => 'nullable|string|max:255',
                'floor' => 'nullable|string|max:255',
                'capacity' => 'nullable|integer|min:0',
                'manager_id' => 'nullable|exists:employees,id',
                'status' => 'nullable|in:active,inactive,closed',
                'phone' => 'nullable|string|max:255',
                'email' => 'nullable|email|max:255',
                'description' => 'nullable|string',
            ], [
                'department_id.required' => 'Department is required.',
                'department_id.exists' => 'The selected department does not exist.',
                'name.required' => 'Office name is required.',
                'name.string' => 'Office name must be a string.',
                'name.max' => 'Office name must not exceed 255 characters.',
                'code.string' => 'Office code must be a string.',
                'code.max' => 'Office code must not exceed 255 characters.',
                'code.unique' => 'The office code has already been taken.',
                'location.required' => 'Office location is required.',
                'location.string' => 'Office location must be a string.',
                'location.max' => 'Office location must not exceed 255 characters.',
                'building.string' => 'Building must be a string.',
                'building.max' => 'Building must not exceed 255 characters.',
                'floor.string' => 'Floor must be a string.',
                'floor.max' => 'Floor must not exceed 255 characters.',
                'capacity.integer' => 'Capacity must be an integer.',
                'capacity.min' => 'Capacity must be a positive number.',
                'manager_id.exists' => 'The selected manager does not exist.',
                'status.in' => 'Status must be one of: active, inactive, closed.',
                'phone.string' => 'Phone must be a string.',
                'phone.max' => 'Phone must not exceed 255 characters.',
                'email.email' => 'Email must be a valid email address.',
                'email.max' => 'Email must not exceed 255 characters.',
                'description.string' => 'Description must be a string.',
            ]);

            // Verify department exists if it's being updated
            if (isset($validated['department_id'])) {
                $department = Department::find($validated['department_id']);
                if (!$department) {
                    return response()->json([
                        'error' => 'Validation failed',
                        'errors' => ['department_id' => ['The selected department does not exist.']]
                    ], 422);
                }
            }

            // Verify manager exists if provided
            if (isset($validated['manager_id'])) {
                $manager = Employee::find($validated['manager_id']);
                if (!$manager) {
                    return response()->json([
                        'error' => 'Validation failed',
                        'errors' => ['manager_id' => ['The selected manager does not exist.']]
                    ], 422);
                }
            }

            $office->update($validated);

            return response()->json($office->load(['department', 'manager']));
        } catch (ValidationException $e) {
            return response()->json([
                'error' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (QueryException $e) {
            Log::error('Failed to update office', [
                'office_id' => $office->id,
                'data' => $request->all(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'Failed to update office. Database error occurred.'
            ], 500);
        } catch (Exception $e) {
            Log::error('Unexpected error while updating office', [
                'office_id' => $office->id,
                'data' => $request->all(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'An unexpected error occurred while updating the office.'
            ], 500);
        }
    }

    /**
     * Remove the specified office
     */
    public function destroy(Office $office): JsonResponse
    {
        try {
            // Check if office has active employee assignments
            $activeAssignments = $office->employeePositions()
                ->where('is_current', true)
                ->count();

            if ($activeAssignments > 0) {
                return response()->json([
                    'error' => 'Cannot delete office',
                    'message' => 'This office has active employee assignments. Please reassign or deactivate employees before deleting the office.',
                    'active_assignments_count' => $activeAssignments
                ], 422);
            }

            // Store office information for logging
            $officeId = $office->id;
            $officeName = $office->name;

            // Perform soft delete
            $deleted = $office->delete();

            // Verify deletion was successful
            $deletedOffice = Office::withTrashed()->find($officeId);
            if (!$deletedOffice) {
                Log::error('Office not found after deletion attempt', [
                    'office_id' => $officeId
                ]);
                return response()->json([
                    'error' => 'Office deletion failed. Record not found after deletion attempt.'
                ], 500);
            }

            if (!$deletedOffice->trashed()) {
                Log::error('Office was not soft-deleted', [
                    'office_id' => $officeId
                ]);
                return response()->json([
                    'error' => 'Office deletion failed. Record was not soft-deleted.'
                ], 500);
            }

            Log::info('Office deleted successfully', [
                'office_id' => $officeId,
                'office_name' => $officeName
            ]);

            return response()->json([
                'message' => 'Office deleted successfully'
            ]);
        } catch (QueryException $e) {
            Log::error('Failed to delete office', [
                'office_id' => $office->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'Failed to delete office. Database error occurred.',
                'details' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        } catch (Exception $e) {
            Log::error('Unexpected error while deleting office', [
                'office_id' => $office->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'An unexpected error occurred while deleting the office.',
                'details' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Get offices by department
     */
    public function byDepartment(int $departmentId): JsonResponse
    {
        try {
            // Validate department ID
            if ($departmentId <= 0) {
                return response()->json([
                    'error' => 'Validation failed',
                    'errors' => ['department_id' => ['Department ID must be a positive integer.']]
                ], 422);
            }

            // Verify department exists
            $department = Department::find($departmentId);
            if (!$department) {
                return response()->json([
                    'error' => 'Department not found'
                ], 404);
            }

            $offices = Office::where('department_id', $departmentId)
                ->with(['manager'])
                ->orderBy('name')
                ->get();

            return response()->json($offices);
        } catch (QueryException $e) {
            Log::error('Failed to retrieve offices by department', [
                'department_id' => $departmentId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'Failed to retrieve offices by department. Database error occurred.'
            ], 500);
        } catch (Exception $e) {
            Log::error('Unexpected error while retrieving offices by department', [
                'department_id' => $departmentId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'An unexpected error occurred while retrieving offices by department.'
            ], 500);
        }
    }
}


