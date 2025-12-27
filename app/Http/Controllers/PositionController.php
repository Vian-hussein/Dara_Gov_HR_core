<?php

namespace App\Http\Controllers;

use App\Models\Position;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use Illuminate\Validation\ValidationException;
use Exception;

class PositionController extends Controller
{
    /**
     * Display a listing of positions
     */
    public function index(): JsonResponse
    {
        try {
            $positions = Position::with('department')
                ->orderBy('name')
                ->get();

            return response()->json($positions);
        } catch (QueryException $e) {
            Log::error('Failed to retrieve positions', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'Failed to retrieve positions. Database error occurred.'
            ], 500);
        } catch (Exception $e) {
            Log::error('Unexpected error while retrieving positions', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'An unexpected error occurred while retrieving positions.'
            ], 500);
        }
    }

    /**
     * Store a newly created position
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'department_id' => 'required|exists:departments,id',
                'name' => 'required|string|max:255',
                'description' => 'required|string',
            ], [
                'department_id.required' => 'Department is required.',
                'department_id.exists' => 'The selected department does not exist.',
                'name.required' => 'Position name is required.',
                'name.string' => 'Position name must be a string.',
                'name.max' => 'Position name must not exceed 255 characters.',
                'description.required' => 'Position description is required.',
                'description.string' => 'Position description must be a string.',
            ]);

            // Verify department exists and is not soft-deleted
            $department = Department::find($validated['department_id']);
            if (!$department) {
                return response()->json([
                    'error' => 'Validation failed',
                    'errors' => ['department_id' => ['The selected department does not exist.']]
                ], 422);
            }

            $position = Position::create($validated);

            return response()->json($position->load('department'), 201);
        } catch (ValidationException $e) {
            return response()->json([
                'error' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (QueryException $e) {
            Log::error('Failed to create position', [
                'data' => $request->all(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'Failed to create position. Database error occurred.'
            ], 500);
        } catch (Exception $e) {
            Log::error('Unexpected error while creating position', [
                'data' => $request->all(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'An unexpected error occurred while creating the position.'
            ], 500);
        }
    }

    /**
     * Display the specified position
     */
    public function show(Position $position): JsonResponse
    {
        try {
            // Load relationships in groups to handle errors gracefully
            $relationships = [
                ['department'],
                ['employeePositions.employee'],
                ['changes']
            ];

            foreach ($relationships as $group) {
                try {
                    $position->load($group);
                } catch (\Exception $e) {
                    Log::warning('Failed to load relationship group: ' . implode(', ', $group), [
                        'position_id' => $position->id,
                        'error' => $e->getMessage()
                    ]);
                    // Continue loading other relationships
                }
            }

            return response()->json($position);
        } catch (QueryException $e) {
            Log::error('Failed to retrieve position', [
                'position_id' => $position->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'Failed to retrieve position. Database error occurred.'
            ], 500);
        } catch (Exception $e) {
            Log::error('Unexpected error while retrieving position', [
                'position_id' => $position->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'An unexpected error occurred while retrieving the position.'
            ], 500);
        }
    }

    /**
     * Update the specified position
     */
    public function update(Request $request, Position $position): JsonResponse
    {
        try {
            $validated = $request->validate([
                'department_id' => 'sometimes|required|exists:departments,id',
                'name' => 'sometimes|required|string|max:255',
                'description' => 'sometimes|required|string',
            ], [
                'department_id.required' => 'Department is required.',
                'department_id.exists' => 'The selected department does not exist.',
                'name.required' => 'Position name is required.',
                'name.string' => 'Position name must be a string.',
                'name.max' => 'Position name must not exceed 255 characters.',
                'description.required' => 'Position description is required.',
                'description.string' => 'Position description must be a string.',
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

            $position->update($validated);

            return response()->json($position->load('department'));
        } catch (ValidationException $e) {
            return response()->json([
                'error' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (QueryException $e) {
            Log::error('Failed to update position', [
                'position_id' => $position->id,
                'data' => $request->all(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'Failed to update position. Database error occurred.'
            ], 500);
        } catch (Exception $e) {
            Log::error('Unexpected error while updating position', [
                'position_id' => $position->id,
                'data' => $request->all(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'An unexpected error occurred while updating the position.'
            ], 500);
        }
    }

    /**
     * Remove the specified position
     */
    public function destroy(Position $position): JsonResponse
    {
        try {
            // Check if position has active employee assignments
            $activeAssignments = $position->employeePositions()
                ->where('is_current', true)
                ->count();

            if ($activeAssignments > 0) {
                return response()->json([
                    'error' => 'Cannot delete position',
                    'message' => 'This position has active employee assignments. Please reassign or deactivate employees before deleting the position.',
                    'active_assignments_count' => $activeAssignments
                ], 422);
            }

            // Store position information for logging
            $positionId = $position->id;
            $positionName = $position->name;

            // Perform soft delete
            $deleted = $position->delete();

            // Verify deletion was successful
            $deletedPosition = Position::withTrashed()->find($positionId);
            if (!$deletedPosition) {
                Log::error('Position not found after deletion attempt', [
                    'position_id' => $positionId
                ]);
                return response()->json([
                    'error' => 'Position deletion failed. Record not found after deletion attempt.'
                ], 500);
            }

            if (!$deletedPosition->trashed()) {
                Log::error('Position was not soft-deleted', [
                    'position_id' => $positionId
                ]);
                return response()->json([
                    'error' => 'Position deletion failed. Record was not soft-deleted.'
                ], 500);
            }

            Log::info('Position deleted successfully', [
                'position_id' => $positionId,
                'position_name' => $positionName
            ]);

            return response()->json([
                'message' => 'Position deleted successfully'
            ]);
        } catch (QueryException $e) {
            Log::error('Failed to delete position', [
                'position_id' => $position->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'Failed to delete position. Database error occurred.',
                'details' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        } catch (Exception $e) {
            Log::error('Unexpected error while deleting position', [
                'position_id' => $position->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'An unexpected error occurred while deleting the position.',
                'details' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Get positions by department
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

            $positions = Position::where('department_id', $departmentId)
                ->orderBy('name')
                ->get();

            return response()->json($positions);
        } catch (QueryException $e) {
            Log::error('Failed to retrieve positions by department', [
                'department_id' => $departmentId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'Failed to retrieve positions by department. Database error occurred.'
            ], 500);
        } catch (Exception $e) {
            Log::error('Unexpected error while retrieving positions by department', [
                'department_id' => $departmentId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'An unexpected error occurred while retrieving positions by department.'
            ], 500);
        }
    }
}


