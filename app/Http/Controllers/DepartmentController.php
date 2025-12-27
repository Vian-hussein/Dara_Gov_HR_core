<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use Illuminate\Validation\ValidationException;
use Exception;

class DepartmentController extends Controller
{
    /**
     * Display a listing of departments
     */
    public function index(): JsonResponse
    {
        try {
            // Load relationships in groups to handle errors gracefully
            // Avoid loading 'children' recursively to prevent potential infinite loops
            $departments = Department::with(['parent', 'departmentType'])
                ->orderBy('name')
                ->get();

            // Note: Employees are related through positions, so we don't load count here
            // If you need employees count, query it separately through the positions relationship

            return response()->json($departments);
        } catch (QueryException $e) {
            Log::error('Failed to retrieve departments', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'Failed to retrieve departments. Database error occurred.',
                'details' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        } catch (Exception $e) {
            Log::error('Unexpected error while retrieving departments', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'An unexpected error occurred while retrieving departments.',
                'details' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Store a newly created department
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'code' => 'nullable|unique:departments,code|string|max:50',
                'department_type_id' => 'required|exists:department_types,id',
                'parent_id' => 'nullable|exists:departments,id',
                'location' => 'nullable|string|max:255',
                'description' => 'nullable|string',
                'is_active' => 'boolean',
            ]);

            $department = Department::create($validated);

            return response()->json($department->load('parent'), 201);
        } catch (ValidationException $e) {
            return response()->json([
                'error' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (QueryException $e) {
            return response()->json([
                'error' => 'Failed to create department. Database error occurred.'
            ], 500);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'An unexpected error occurred while creating the department.'
            ], 500);
        }
    }

    /**
     * Display the specified department
     */
    public function show(Request $request): JsonResponse
    {
        try {
            // Validate that department parameter exists
            if (!$request->department) {
                return response()->json([
                    'error' => 'Department code is required'
                ], 422);
            }

            $department = Department::where("code", $request->department)->first();

            if (!$department) {
                return response()->json([
                    'error' => 'Department not found'
                ], 404);
            }

            $department->load([
                'parent',
                'departmentType.parentType',
                'departmentType.childTypes',
                'children',
                'employees',
                'offices',
                'positions',
                'services',
                'changes'
            ]);

            return response()->json($department);
        } catch (QueryException $e) {
            return response()->json([
                'error' => 'Failed to retrieve department. Database error occurred.'
            ], 500);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'An unexpected error occurred while retrieving the department.'
            ], 500);
        }
    }

    /**
     * Update the specified department
     */
    public function update(Request $request): JsonResponse
    {
        try {
            // Validate that department parameter exists
            if (!$request->department) {
                return response()->json([
                    'error' => 'Department code is required'
                ], 422);
            }

            $department = Department::where("code", $request->department)->first();

            if (!$department) {
                return response()->json([
                    'error' => 'Department not found'
                ], 404);
            }

            $validated = $request->validate([
                'name' => 'sometimes|required|string|max:255',
                'code' => 'sometimes|nullable|unique:departments,code,' . $department->id . '|string|max:50',
                'department_type_id' => 'sometimes|required|exists:department_types,id',
                'parent_id' => 'nullable|exists:departments,id',
                'location' => 'nullable|string|max:255',
                'description' => 'nullable|string',
                'is_active' => 'boolean',
            ]);

            // Prevent circular parent reference
            if (isset($validated['parent_id'])) {
                if ($validated['parent_id'] == $department->id) {
                    return response()->json([
                        'error' => 'Validation failed',
                        'errors' => ['parent_id' => ['Department cannot be its own parent']]
                    ], 422);
                }

                // Check if the parent is a descendant of this department (deeper circular reference)
                $parentDepartment = Department::find($validated['parent_id']);
                if ($parentDepartment && $this->isDescendant($parentDepartment, $department->id)) {
                    return response()->json([
                        'error' => 'Validation failed',
                        'errors' => ['parent_id' => ['Cannot set parent: would create circular reference']]
                    ], 422);
                }
            }

            $department->update($validated);

            return response()->json($department->load('parent'));
        } catch (ValidationException $e) {
            return response()->json([
                'error' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (QueryException $e) {
            return response()->json([
                'error' => 'Failed to update department. Database error occurred.'
            ], 500);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'An unexpected error occurred while updating the department.'
            ], 500);
        }
    }

    /**
     * Remove the specified department
     */
    public function destroy(Request $request): JsonResponse
    {
        try {
            // Validate that department parameter exists
            if (!$request->department) {
                return response()->json([
                    'error' => 'Department code is required'
                ], 422);
            }

            $department = Department::where("code", $request->department)->first();

            if (!$department) {
                return response()->json([
                    'error' => 'Department not found'
                ], 404);
            }

            // Check if department has employees through their positions
            $hasEmployees = \App\Models\Employee::whereHas('positions', function ($query) use ($department) {
                $query->whereHas('position', function ($q) use ($department) {
                    $q->where('department_id', $department->id);
                });
            })->exists();

            if ($hasEmployees) {
                return response()->json([
                    'error' => 'Cannot delete department with employees'
                ], 422);
            }

            $department->delete();

            return response()->json(['message' => 'Department deleted successfully']);
        } catch (QueryException $e) {
            return response()->json([
                'error' => 'Failed to delete department. Database error occurred.'
            ], 500);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'An unexpected error occurred while deleting the department.'
            ], 500);
        }
    }

    /**
     * Get department hierarchy tree
     */
    public function tree(): JsonResponse
    {
        try {
            $departments = Department::with('children')
                ->whereNull('parent_id')
                ->orderBy('name')
                ->get();

            return response()->json($departments);
        } catch (QueryException $e) {
            return response()->json([
                'error' => 'Failed to retrieve department tree. Database error occurred.'
            ], 500);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'An unexpected error occurred while retrieving the department tree.'
            ], 500);
        }
    }

    /**
     * Check if a department is a descendant of another department
     */
    private function isDescendant(Department $department, int $ancestorId): bool
    {
        if ($department->parent_id === $ancestorId) {
            return true;
        }

        if ($department->parent_id === null) {
            return false;
        }

        $parent = Department::find($department->parent_id);
        if (!$parent) {
            return false;
        }

        return $this->isDescendant($parent, $ancestorId);
    }
}


