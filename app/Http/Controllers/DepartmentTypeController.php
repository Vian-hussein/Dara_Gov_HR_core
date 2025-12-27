<?php

namespace App\Http\Controllers;

use App\Models\DepartmentType;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\QueryException;
use Illuminate\Validation\ValidationException;
use Exception;

class DepartmentTypeController extends Controller
{
    /**
     * Display a listing of department types
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = DepartmentType::with(['parentType', 'childTypes', 'departments']);

            // Filter by active status
            if ($request->has('active') && $request->active === 'true') {
                $query->active();
            }

            // Filter by hierarchy level
            if ($request->has('level')) {
                $level = $request->level;
                if (!is_numeric($level) || $level < 1) {
                    return response()->json([
                        'error' => 'Validation failed',
                        'errors' => ['level' => ['Level must be a positive integer']]
                    ], 422);
                }
                $query->byLevel((int) $level);
            }

            // Filter root types only
            if ($request->has('root') && $request->root === 'true') {
                $query->root();
            }

            $types = $query->orderBy('hierarchy_level')->orderBy('name_ar')->get();

            return response()->json($types);
        } catch (QueryException $e) {
            return response()->json([
                'error' => 'Failed to retrieve department types. Database error occurred.'
            ], 500);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'An unexpected error occurred while retrieving department types.'
            ], 500);
        }
    }

    /**
     * Store a newly created department type
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name_ar' => 'required|string|max:255',
                'name_en' => 'required|string|max:255',
                'code' => 'required|string|max:50|unique:department_types,code',
                'hierarchy_level' => 'required|integer|min:1',
                'parent_type_id' => 'nullable|exists:department_types,id',
                'description' => 'nullable|string',
                'is_active' => 'boolean',
            ]);

            // Note: No circular reference check needed in store() since we're creating a new record

            $type = DepartmentType::create($validated);

            return response()->json($type->load(['parentType', 'childTypes']), 201);
        } catch (ValidationException $e) {
            return response()->json([
                'error' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (QueryException $e) {
            return response()->json([
                'error' => 'Failed to create department type. Database error occurred.'
            ], 500);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'An unexpected error occurred while creating the department type.'
            ], 500);
        }
    }

    /**
     * Display the specified department type
     */
    public function show(DepartmentType $departmentType): JsonResponse
    {
        try {
            $departmentType->load([
                'parentType',
                'childTypes',
                'departments.parent',
                'departments.departmentType'
            ]);

            return response()->json($departmentType);
        } catch (QueryException $e) {
            return response()->json([
                'error' => 'Failed to retrieve department type. Database error occurred.'
            ], 500);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'An unexpected error occurred while retrieving the department type.'
            ], 500);
        }
    }

    /**
     * Update the specified department type
     */
    public function update(Request $request, DepartmentType $departmentType): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name_ar' => 'sometimes|required|string|max:255',
                'name_en' => 'sometimes|required|string|max:255',
                'code' => 'sometimes|nullable|string|max:50|unique:department_types,code,' . $departmentType->id,
                'hierarchy_level' => 'sometimes|required|integer|min:1',
                'parent_type_id' => 'nullable|exists:department_types,id',
                'description' => 'nullable|string',
                'is_active' => 'boolean',
            ]);

            // Prevent circular parent reference
            if (isset($validated['parent_type_id'])) {
                if ($validated['parent_type_id'] == $departmentType->id) {
                    return response()->json([
                        'error' => 'Validation failed',
                        'errors' => ['parent_type_id' => ['Department type cannot be its own parent']]
                    ], 422);
                }

                // Prevent setting a child as parent (direct children)
                $childIds = $departmentType->childTypes()->pluck('id')->toArray();
                if (in_array($validated['parent_type_id'], $childIds)) {
                    return response()->json([
                        'error' => 'Validation failed',
                        'errors' => ['parent_type_id' => ['Cannot set a child type as parent']]
                    ], 422);
                }

                // Prevent deeper circular references (check if parent is a descendant)
                $parentType = DepartmentType::find($validated['parent_type_id']);
                if ($parentType && $this->isDescendant($parentType, $departmentType->id)) {
                    return response()->json([
                        'error' => 'Validation failed',
                        'errors' => ['parent_type_id' => ['Cannot set parent: would create circular reference']]
                    ], 422);
                }
            }

            $departmentType->update($validated);

            return response()->json($departmentType->load(['parentType', 'childTypes']));
        } catch (ValidationException $e) {
            return response()->json([
                'error' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (QueryException $e) {
            return response()->json([
                'error' => 'Failed to update department type. Database error occurred.'
            ], 500);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'An unexpected error occurred while updating the department type.'
            ], 500);
        }
    }

    /**
     * Remove the specified department type
     */
    public function destroy(DepartmentType $departmentType): JsonResponse
    {
        try {
            // Check if type has departments
            if ($departmentType->departments()->count() > 0) {
                return response()->json([
                    'error' => 'Cannot delete department type with associated departments'
                ], 422);
            }

            // Check if type has child types
            if ($departmentType->childTypes()->count() > 0) {
                return response()->json([
                    'error' => 'Cannot delete department type with child types'
                ], 422);
            }

            $departmentType->delete();

            return response()->json(['message' => 'Department type deleted successfully']);
        } catch (QueryException $e) {
            return response()->json([
                'error' => 'Failed to delete department type. Database error occurred.'
            ], 500);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'An unexpected error occurred while deleting the department type.'
            ], 500);
        }
    }

    /**
     * Get root department types (no parent)
     */
    public function roots(): JsonResponse
    {
        try {
            $types = DepartmentType::with('childTypes')
                ->root()
                ->active()
                ->orderBy('hierarchy_level')
                ->orderBy('name_ar')
                ->get();

            return response()->json($types);
        } catch (QueryException $e) {
            return response()->json([
                'error' => 'Failed to retrieve root department types. Database error occurred.'
            ], 500);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'An unexpected error occurred while retrieving root department types.'
            ], 500);
        }
    }

    /**
     * Get department types tree
     */
    public function tree(): JsonResponse
    {
        try {
            $types = DepartmentType::with(['childTypes' => function ($query) {
                $query->orderBy('hierarchy_level')->orderBy('name_ar');
            }])
                ->root()
                ->orderBy('hierarchy_level')
                ->orderBy('name_ar')
                ->get();

            return response()->json($types);
        } catch (QueryException $e) {
            return response()->json([
                'error' => 'Failed to retrieve department types tree. Database error occurred.'
            ], 500);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'An unexpected error occurred while retrieving the department types tree.'
            ], 500);
        }
    }

    /**
     * Check if a department type is a descendant of another department type
     */
    private function isDescendant(DepartmentType $departmentType, int $ancestorId): bool
    {
        if ($departmentType->parent_type_id === $ancestorId) {
            return true;
        }

        if ($departmentType->parent_type_id === null) {
            return false;
        }

        $parent = DepartmentType::find($departmentType->parent_type_id);
        if (!$parent) {
            return false;
        }

        return $this->isDescendant($parent, $ancestorId);
    }
}
