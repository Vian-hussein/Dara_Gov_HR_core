<?php

namespace App\Http\Controllers;

use App\Models\EmployeePosition;
use App\Models\Employee;
use App\Models\Position;
use App\Models\Office;
use App\Models\AssignmentType;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Illuminate\Validation\ValidationException;
use Exception;

class EmployeePositionController extends Controller
{
    /**
     * Display a listing of employee positions
     */
    public function index(Request $request): JsonResponse
    {
        try {
            // Validate query parameters
            $request->validate([
                'employee_id' => 'nullable|integer|exists:employees,id',
                'position_id' => 'nullable|integer|exists:positions,id',
                'office_id' => 'nullable|integer|exists:offices,id',
                'assignment_type_id' => 'nullable|integer|exists:assignment_types,id',
                'is_current' => 'nullable|boolean',
                'is_primary' => 'nullable|boolean',
            ]);

            $query = EmployeePosition::with(['employee', 'position', 'office', 'assignmentType']);

            // Filter by employee if provided
            if ($request->has('employee_id')) {
                $query->where('employee_id', $request->employee_id);
            }

            // Filter by position if provided
            if ($request->has('position_id')) {
                $query->where('position_id', $request->position_id);
            }

            // Filter by office if provided
            if ($request->has('office_id')) {
                $query->where('office_id', $request->office_id);
            }

            // Filter by assignment type if provided
            if ($request->has('assignment_type_id')) {
                $query->where('assignment_type_id', $request->assignment_type_id);
            }

            // Filter by current status
            if ($request->has('is_current')) {
                $query->where('is_current', filter_var($request->is_current, FILTER_VALIDATE_BOOLEAN));
            }

            // Filter by primary status
            if ($request->has('is_primary')) {
                $query->where('is_primary', filter_var($request->is_primary, FILTER_VALIDATE_BOOLEAN));
            }

            $positions = $query->orderBy('start_date', 'desc')->get();

            return response()->json($positions);
        } catch (ValidationException $e) {
            return response()->json([
                'error' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (QueryException $e) {
            Log::error('Failed to retrieve employee positions', [
                'filters' => $request->all(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'Failed to retrieve employee positions. Database error occurred.'
            ], 500);
        } catch (Exception $e) {
            Log::error('Unexpected error while retrieving employee positions', [
                'filters' => $request->all(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'An unexpected error occurred while retrieving employee positions.'
            ], 500);
        }
    }

    /**
     * Store a newly created employee position
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'employee_id' => 'required|exists:employees,id',
                'position_id' => 'nullable|exists:positions,id',
                'office_id' => 'nullable|exists:offices,id',
                'assignment_type_id' => 'required|exists:assignment_types,id',
                'is_current' => 'nullable|boolean',
                'is_primary' => 'nullable|boolean',
                'start_date' => 'nullable|date',
                'end_date' => 'nullable|date|after_or_equal:start_date',
                'document_number' => 'nullable|string|max:255',
                'document_type' => 'nullable|string|max:255',
                'issuance_date' => 'nullable|date',
                'effective_date' => 'nullable|date',
                'title_override' => 'nullable|string|max:255',
                'notes' => 'nullable|string',
            ], [
                'employee_id.required' => 'Employee is required.',
                'employee_id.exists' => 'The selected employee does not exist.',
                'position_id.exists' => 'The selected position does not exist.',
                'office_id.exists' => 'The selected office does not exist.',
                'assignment_type_id.required' => 'Assignment type is required.',
                'assignment_type_id.exists' => 'The selected assignment type does not exist.',
                'is_current.boolean' => 'Is current must be true or false.',
                'is_primary.boolean' => 'Is primary must be true or false.',
                'start_date.date' => 'Start date must be a valid date.',
                'end_date.date' => 'End date must be a valid date.',
                'end_date.after_or_equal' => 'End date must be after or equal to start date.',
                'document_number.string' => 'Document number must be a string.',
                'document_number.max' => 'Document number must not exceed 255 characters.',
                'document_type.string' => 'Document type must be a string.',
                'document_type.max' => 'Document type must not exceed 255 characters.',
                'issuance_date.date' => 'Issuance date must be a valid date.',
                'effective_date.date' => 'Effective date must be a valid date.',
                'title_override.string' => 'Title override must be a string.',
                'title_override.max' => 'Title override must not exceed 255 characters.',
                'notes.string' => 'Notes must be a string.',
            ]);

            // Verify employee exists
            $employee = Employee::find($validated['employee_id']);
            if (!$employee) {
                return response()->json([
                    'error' => 'Validation failed',
                    'errors' => ['employee_id' => ['The selected employee does not exist.']]
                ], 422);
            }

            // Verify position exists if provided
            if (isset($validated['position_id'])) {
                $position = Position::find($validated['position_id']);
                if (!$position) {
                    return response()->json([
                        'error' => 'Validation failed',
                        'errors' => ['position_id' => ['The selected position does not exist.']]
                    ], 422);
                }
            }

            // Verify office exists if provided
            if (isset($validated['office_id'])) {
                $office = Office::find($validated['office_id']);
                if (!$office) {
                    return response()->json([
                        'error' => 'Validation failed',
                        'errors' => ['office_id' => ['The selected office does not exist.']]
                    ], 422);
                }
            }

            // Verify assignment type exists
            $assignmentType = AssignmentType::find($validated['assignment_type_id']);
            if (!$assignmentType) {
                return response()->json([
                    'error' => 'Validation failed',
                    'errors' => ['assignment_type_id' => ['The selected assignment type does not exist.']]
                ], 422);
            }

            // Set defaults
            if (!isset($validated['is_current'])) {
                $validated['is_current'] = true;
            }
            if (!isset($validated['is_primary'])) {
                $validated['is_primary'] = true;
            }

            // Enforce only one primary position per employee
            // If setting this as primary, unset any existing primary positions for this employee
            // Use transaction to ensure atomicity
            $position = DB::transaction(function () use ($validated) {
                if ($validated['is_primary'] === true) {
                    EmployeePosition::where('employee_id', $validated['employee_id'])
                        ->where('is_primary', true)
                        ->where('id', '!=', 0) // Exclude current record (doesn't exist yet, but safe)
                        ->update(['is_primary' => false]);
                }

                return EmployeePosition::create($validated);
            });

            return response()->json($position->load(['employee', 'position', 'office', 'assignmentType']), 201);
        } catch (ValidationException $e) {
            return response()->json([
                'error' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (QueryException $e) {
            Log::error('Failed to create employee position', [
                'data' => $request->all(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'Failed to create employee position. Database error occurred.'
            ], 500);
        } catch (Exception $e) {
            Log::error('Unexpected error while creating employee position', [
                'data' => $request->all(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'An unexpected error occurred while creating the employee position.'
            ], 500);
        }
    }

    /**
     * Display the specified employee position
     */
    public function show(EmployeePosition $employeePosition): JsonResponse
    {
        try {
            // Load relationships in groups to handle errors gracefully
            $relationships = [
                ['employee', 'position', 'office', 'assignmentType']
            ];

            foreach ($relationships as $group) {
                try {
                    $employeePosition->load($group);
                } catch (\Exception $e) {
                    Log::warning('Failed to load relationship group: ' . implode(', ', $group), [
                        'employee_position_id' => $employeePosition->id,
                        'error' => $e->getMessage()
                    ]);
                    // Continue loading other relationships
                }
            }

            return response()->json($employeePosition);
        } catch (QueryException $e) {
            Log::error('Failed to retrieve employee position', [
                'employee_position_id' => $employeePosition->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'Failed to retrieve employee position. Database error occurred.'
            ], 500);
        } catch (Exception $e) {
            Log::error('Unexpected error while retrieving employee position', [
                'employee_position_id' => $employeePosition->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'An unexpected error occurred while retrieving the employee position.'
            ], 500);
        }
    }

    /**
     * Update the specified employee position
     */
    public function update(Request $request, EmployeePosition $employeePosition): JsonResponse
    {
        try {
            $validated = $request->validate([
                'employee_id' => 'sometimes|required|exists:employees,id',
                'position_id' => 'nullable|exists:positions,id',
                'office_id' => 'nullable|exists:offices,id',
                'assignment_type_id' => 'sometimes|required|exists:assignment_types,id',
                'is_current' => 'nullable|boolean',
                'is_primary' => 'nullable|boolean',
                'start_date' => 'nullable|date',
                'end_date' => 'nullable|date|after_or_equal:start_date',
                'document_number' => 'nullable|string|max:255',
                'document_type' => 'nullable|string|max:255',
                'issuance_date' => 'nullable|date',
                'effective_date' => 'nullable|date',
                'title_override' => 'nullable|string|max:255',
                'notes' => 'nullable|string',
            ], [
                'employee_id.required' => 'Employee is required.',
                'employee_id.exists' => 'The selected employee does not exist.',
                'position_id.exists' => 'The selected position does not exist.',
                'office_id.exists' => 'The selected office does not exist.',
                'assignment_type_id.required' => 'Assignment type is required.',
                'assignment_type_id.exists' => 'The selected assignment type does not exist.',
                'is_current.boolean' => 'Is current must be true or false.',
                'is_primary.boolean' => 'Is primary must be true or false.',
                'start_date.date' => 'Start date must be a valid date.',
                'end_date.date' => 'End date must be a valid date.',
                'end_date.after_or_equal' => 'End date must be after or equal to start date.',
                'document_number.string' => 'Document number must be a string.',
                'document_number.max' => 'Document number must not exceed 255 characters.',
                'document_type.string' => 'Document type must be a string.',
                'document_type.max' => 'Document type must not exceed 255 characters.',
                'issuance_date.date' => 'Issuance date must be a valid date.',
                'effective_date.date' => 'Effective date must be a valid date.',
                'title_override.string' => 'Title override must be a string.',
                'title_override.max' => 'Title override must not exceed 255 characters.',
                'notes.string' => 'Notes must be a string.',
            ]);

            // Verify employee exists if being updated
            if (isset($validated['employee_id'])) {
                $employee = Employee::find($validated['employee_id']);
                if (!$employee) {
                    return response()->json([
                        'error' => 'Validation failed',
                        'errors' => ['employee_id' => ['The selected employee does not exist.']]
                    ], 422);
                }
            }

            // Verify position exists if provided
            if (isset($validated['position_id'])) {
                $position = Position::find($validated['position_id']);
                if (!$position) {
                    return response()->json([
                        'error' => 'Validation failed',
                        'errors' => ['position_id' => ['The selected position does not exist.']]
                    ], 422);
                }
            }

            // Verify office exists if provided
            if (isset($validated['office_id'])) {
                $office = Office::find($validated['office_id']);
                if (!$office) {
                    return response()->json([
                        'error' => 'Validation failed',
                        'errors' => ['office_id' => ['The selected office does not exist.']]
                    ], 422);
                }
            }

            // Verify assignment type exists if being updated
            if (isset($validated['assignment_type_id'])) {
                $assignmentType = AssignmentType::find($validated['assignment_type_id']);
                if (!$assignmentType) {
                    return response()->json([
                        'error' => 'Validation failed',
                        'errors' => ['assignment_type_id' => ['The selected assignment type does not exist.']]
                    ], 422);
                }
            }

            // Enforce only one primary position per employee
            // If setting this as primary, unset any existing primary positions for this employee
            // Use transaction to ensure atomicity
            DB::transaction(function () use ($validated, $employeePosition) {
                if (isset($validated['is_primary']) && $validated['is_primary'] === true) {
                    // Get the employee_id (might be updated or use existing)
                    $employeeId = $validated['employee_id'] ?? $employeePosition->employee_id;

                    EmployeePosition::where('employee_id', $employeeId)
                        ->where('is_primary', true)
                        ->where('id', '!=', $employeePosition->id) // Exclude current record
                        ->update(['is_primary' => false]);
                }

                $employeePosition->update($validated);
            });

            return response()->json($employeePosition->load(['employee', 'position', 'office', 'assignmentType']));
        } catch (ValidationException $e) {
            return response()->json([
                'error' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (QueryException $e) {
            Log::error('Failed to update employee position', [
                'employee_position_id' => $employeePosition->id,
                'data' => $request->all(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'Failed to update employee position. Database error occurred.'
            ], 500);
        } catch (Exception $e) {
            Log::error('Unexpected error while updating employee position', [
                'employee_position_id' => $employeePosition->id,
                'data' => $request->all(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'An unexpected error occurred while updating the employee position.'
            ], 500);
        }
    }

    /**
     * Remove the specified employee position
     */
    public function destroy(EmployeePosition $employeePosition): JsonResponse
    {
        try {
            // Store employee position information for logging
            $employeePositionId = $employeePosition->id;
            $employeeId = $employeePosition->employee_id;

            // Perform soft delete
            $deleted = $employeePosition->delete();

            // Verify deletion was successful
            $deletedEmployeePosition = EmployeePosition::withTrashed()->find($employeePositionId);
            if (!$deletedEmployeePosition) {
                Log::error('Employee position not found after deletion attempt', [
                    'employee_position_id' => $employeePositionId
                ]);
                return response()->json([
                    'error' => 'Employee position deletion failed. Record not found after deletion attempt.'
                ], 500);
            }

            if (!$deletedEmployeePosition->trashed()) {
                Log::error('Employee position was not soft-deleted', [
                    'employee_position_id' => $employeePositionId
                ]);
                return response()->json([
                    'error' => 'Employee position deletion failed. Record was not soft-deleted.'
                ], 500);
            }

            Log::info('Employee position deleted successfully', [
                'employee_position_id' => $employeePositionId,
                'employee_id' => $employeeId
            ]);

            return response()->json([
                'message' => 'Employee position deleted successfully'
            ]);
        } catch (QueryException $e) {
            Log::error('Failed to delete employee position', [
                'employee_position_id' => $employeePosition->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'Failed to delete employee position. Database error occurred.',
                'details' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        } catch (Exception $e) {
            Log::error('Unexpected error while deleting employee position', [
                'employee_position_id' => $employeePosition->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'An unexpected error occurred while deleting the employee position.',
                'details' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Get current positions for an employee
     */
    public function current(Request $request): JsonResponse
    {
        try {
            // Validate query parameters
            $request->validate([
                'employee_id' => 'nullable|integer|exists:employees,id',
            ]);

            $query = EmployeePosition::with(['employee', 'position', 'office', 'assignmentType'])
                ->where('is_current', true)
                ->where(function ($q) {
                    $q->whereNull('end_date')
                      ->orWhere('end_date', '>', now());
                });

            if ($request->has('employee_id')) {
                $query->where('employee_id', $request->employee_id);
            }

            $positions = $query->orderBy('start_date', 'desc')->get();

            return response()->json($positions);
        } catch (ValidationException $e) {
            return response()->json([
                'error' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (QueryException $e) {
            Log::error('Failed to retrieve current employee positions', [
                'filters' => $request->all(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'Failed to retrieve current employee positions. Database error occurred.'
            ], 500);
        } catch (Exception $e) {
            Log::error('Unexpected error while retrieving current employee positions', [
                'filters' => $request->all(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'An unexpected error occurred while retrieving current employee positions.'
            ], 500);
        }
    }

    /**
     * Get positions by employee
     */
    public function byEmployee(int $employeeId): JsonResponse
    {
        try {
            // Validate employee ID
            if ($employeeId <= 0) {
                return response()->json([
                    'error' => 'Validation failed',
                    'errors' => ['employee_id' => ['Employee ID must be a positive integer.']]
                ], 422);
            }

            // Verify employee exists
            $employee = Employee::find($employeeId);
            if (!$employee) {
                return response()->json([
                    'error' => 'Employee not found'
                ], 404);
            }

            $positions = EmployeePosition::with(['position', 'office', 'assignmentType'])
                ->where('employee_id', $employeeId)
                ->orderBy('start_date', 'desc')
                ->get();

            return response()->json($positions);
        } catch (QueryException $e) {
            Log::error('Failed to retrieve employee positions by employee', [
                'employee_id' => $employeeId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'Failed to retrieve employee positions by employee. Database error occurred.'
            ], 500);
        } catch (Exception $e) {
            Log::error('Unexpected error while retrieving employee positions by employee', [
                'employee_id' => $employeeId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'An unexpected error occurred while retrieving employee positions by employee.'
            ], 500);
        }
    }

    /**
     * Get positions by position
     */
    public function byPosition(int $positionId): JsonResponse
    {
        try {
            // Validate position ID
            if ($positionId <= 0) {
                return response()->json([
                    'error' => 'Validation failed',
                    'errors' => ['position_id' => ['Position ID must be a positive integer.']]
                ], 422);
            }

            // Verify position exists
            $position = Position::find($positionId);
            if (!$position) {
                return response()->json([
                    'error' => 'Position not found'
                ], 404);
            }

            $positions = EmployeePosition::with(['employee', 'office', 'assignmentType'])
                ->where('position_id', $positionId)
                ->orderBy('start_date', 'desc')
                ->get();

            return response()->json($positions);
        } catch (QueryException $e) {
            Log::error('Failed to retrieve employee positions by position', [
                'position_id' => $positionId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'Failed to retrieve employee positions by position. Database error occurred.'
            ], 500);
        } catch (Exception $e) {
            Log::error('Unexpected error while retrieving employee positions by position', [
                'position_id' => $positionId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'An unexpected error occurred while retrieving employee positions by position.'
            ], 500);
        }
    }
}
