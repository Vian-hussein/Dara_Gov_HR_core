<?php

namespace App\Http\Controllers;

use App\Models\AssignmentType;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use Illuminate\Validation\ValidationException;
use Exception;

class AssignmentTypeController extends Controller
{
    /**
     * Display a listing of assignment types
     */
    public function index(): JsonResponse
    {
        try {
            $assignmentTypes = AssignmentType::orderBy('name')->get();

            return response()->json($assignmentTypes);
        } catch (QueryException $e) {
            Log::error('Failed to retrieve assignment types', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'Failed to retrieve assignment types. Database error occurred.'
            ], 500);
        } catch (Exception $e) {
            Log::error('Unexpected error while retrieving assignment types', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'An unexpected error occurred while retrieving assignment types.'
            ], 500);
        }
    }

    /**
     * Store a newly created assignment type
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255|unique:assignment_types,name',
                'code' => 'required|string|max:255|unique:assignment_types,code',
                'has_insurance' => 'nullable|boolean',
                'can_get_promoted' => 'nullable|boolean',
                'is_compensated' => 'nullable|boolean',
                'is_active' => 'nullable|boolean',
                'min_months_for_promotion' => 'nullable|integer|min:0',
                'description' => 'nullable|string',
            ], [
                'name.required' => 'Assignment type name is required.',
                'name.string' => 'Assignment type name must be a string.',
                'name.max' => 'Assignment type name must not exceed 255 characters.',
                'name.unique' => 'The assignment type name has already been taken.',
                'code.required' => 'Assignment type code is required.',
                'code.string' => 'Assignment type code must be a string.',
                'code.max' => 'Assignment type code must not exceed 255 characters.',
                'code.unique' => 'The assignment type code has already been taken.',
                'has_insurance.boolean' => 'Has insurance must be true or false.',
                'can_get_promoted.boolean' => 'Can get promoted must be true or false.',
                'is_compensated.boolean' => 'Is compensated must be true or false.',
                'is_active.boolean' => 'Is active must be true or false.',
                'min_months_for_promotion.integer' => 'Minimum months for promotion must be an integer.',
                'min_months_for_promotion.min' => 'Minimum months for promotion must be a positive number.',
                'description.string' => 'Description must be a string.',
            ]);

            // Set defaults
            if (!isset($validated['has_insurance'])) {
                $validated['has_insurance'] = false;
            }
            if (!isset($validated['can_get_promoted'])) {
                $validated['can_get_promoted'] = false;
            }
            if (!isset($validated['is_compensated'])) {
                $validated['is_compensated'] = false;
            }
            if (!isset($validated['is_active'])) {
                $validated['is_active'] = true;
            }

            $assignmentType = AssignmentType::create($validated);

            return response()->json($assignmentType, 201);
        } catch (ValidationException $e) {
            return response()->json([
                'error' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (QueryException $e) {
            Log::error('Failed to create assignment type', [
                'data' => $request->all(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'Failed to create assignment type. Database error occurred.'
            ], 500);
        } catch (Exception $e) {
            Log::error('Unexpected error while creating assignment type', [
                'data' => $request->all(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'An unexpected error occurred while creating the assignment type.'
            ], 500);
        }
    }

    /**
     * Display the specified assignment type
     */
    public function show(AssignmentType $assignmentType): JsonResponse
    {
        try {
            // Load relationships in groups to handle errors gracefully
            $relationships = [
                ['employeePositions.employee', 'employeePositions.position'],
                ['leaveTypeRules.leaveType']
            ];

            foreach ($relationships as $group) {
                try {
                    $assignmentType->load($group);
                } catch (\Exception $e) {
                    Log::warning('Failed to load relationship group: ' . implode(', ', $group), [
                        'assignment_type_id' => $assignmentType->id,
                        'error' => $e->getMessage()
                    ]);
                    // Continue loading other relationships
                }
            }

            return response()->json($assignmentType);
        } catch (QueryException $e) {
            Log::error('Failed to retrieve assignment type', [
                'assignment_type_id' => $assignmentType->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'Failed to retrieve assignment type. Database error occurred.'
            ], 500);
        } catch (Exception $e) {
            Log::error('Unexpected error while retrieving assignment type', [
                'assignment_type_id' => $assignmentType->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'An unexpected error occurred while retrieving the assignment type.'
            ], 500);
        }
    }

    /**
     * Update the specified assignment type
     */
    public function update(Request $request, AssignmentType $assignmentType): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'sometimes|required|string|max:255|unique:assignment_types,name,' . $assignmentType->id,
                'code' => 'sometimes|required|string|max:255|unique:assignment_types,code,' . $assignmentType->id,
                'has_insurance' => 'nullable|boolean',
                'can_get_promoted' => 'nullable|boolean',
                'is_compensated' => 'nullable|boolean',
                'is_active' => 'nullable|boolean',
                'min_months_for_promotion' => 'nullable|integer|min:0',
                'description' => 'nullable|string',
            ], [
                'name.required' => 'Assignment type name is required.',
                'name.string' => 'Assignment type name must be a string.',
                'name.max' => 'Assignment type name must not exceed 255 characters.',
                'name.unique' => 'The assignment type name has already been taken.',
                'code.required' => 'Assignment type code is required.',
                'code.string' => 'Assignment type code must be a string.',
                'code.max' => 'Assignment type code must not exceed 255 characters.',
                'code.unique' => 'The assignment type code has already been taken.',
                'has_insurance.boolean' => 'Has insurance must be true or false.',
                'can_get_promoted.boolean' => 'Can get promoted must be true or false.',
                'is_compensated.boolean' => 'Is compensated must be true or false.',
                'is_active.boolean' => 'Is active must be true or false.',
                'min_months_for_promotion.integer' => 'Minimum months for promotion must be an integer.',
                'min_months_for_promotion.min' => 'Minimum months for promotion must be a positive number.',
                'description.string' => 'Description must be a string.',
            ]);

            $assignmentType->update($validated);

            return response()->json($assignmentType);
        } catch (ValidationException $e) {
            return response()->json([
                'error' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (QueryException $e) {
            Log::error('Failed to update assignment type', [
                'assignment_type_id' => $assignmentType->id,
                'data' => $request->all(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'Failed to update assignment type. Database error occurred.'
            ], 500);
        } catch (Exception $e) {
            Log::error('Unexpected error while updating assignment type', [
                'assignment_type_id' => $assignmentType->id,
                'data' => $request->all(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'An unexpected error occurred while updating the assignment type.'
            ], 500);
        }
    }

    /**
     * Remove the specified assignment type
     */
    public function destroy(AssignmentType $assignmentType): JsonResponse
    {
        try {
            // Check if assignment type has active employee position assignments
            $activeAssignments = $assignmentType->employeePositions()
                ->where('is_current', true)
                ->count();

            if ($activeAssignments > 0) {
                return response()->json([
                    'error' => 'Cannot delete assignment type',
                    'message' => 'This assignment type has active employee assignments. Please reassign or deactivate employees before deleting the assignment type.',
                    'active_assignments_count' => $activeAssignments
                ], 422);
            }

            // Store assignment type information for logging
            $assignmentTypeId = $assignmentType->id;
            $assignmentTypeName = $assignmentType->name;

            // Perform delete (no soft deletes for assignment types)
            $assignmentType->delete();

            Log::info('Assignment type deleted successfully', [
                'assignment_type_id' => $assignmentTypeId,
                'assignment_type_name' => $assignmentTypeName
            ]);

            return response()->json([
                'message' => 'Assignment type deleted successfully'
            ]);
        } catch (QueryException $e) {
            Log::error('Failed to delete assignment type', [
                'assignment_type_id' => $assignmentType->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'Failed to delete assignment type. Database error occurred.',
                'details' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        } catch (Exception $e) {
            Log::error('Unexpected error while deleting assignment type', [
                'assignment_type_id' => $assignmentType->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'An unexpected error occurred while deleting the assignment type.',
                'details' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }
}


