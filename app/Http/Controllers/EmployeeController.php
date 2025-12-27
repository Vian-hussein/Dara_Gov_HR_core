<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use Illuminate\Validation\ValidationException;
use Exception;

class EmployeeController extends Controller
{
    /**
     * Display a listing of employees
     */
    public function index(Request $request): JsonResponse
    {
        try {
            // Validate query parameters
            $request->validate([
                'status' => 'nullable|in:active,inactive,on_leave,retired,terminated',
                'search' => 'nullable|string|max:255',
            ]);

            $query = Employee::with(['positions', 'manager']);

            // Filters
            if ($request->has('status')) {
                $query->where('status', $request->status);
            }

            if ($request->has('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('national_id', 'like', "%{$search}%")
                        ->orWhere('personal_id', 'like', "%{$search}%");
                });
            }

            $employees = $query->orderBy('first_name')->paginate(50);

            return response()->json($employees);
        } catch (ValidationException $e) {
            return response()->json([
                'error' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (QueryException $e) {
            return response()->json([
                'error' => 'Failed to retrieve employees. Database error occurred.',
                'details' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'An unexpected error occurred while retrieving employees.',
                'details' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Store a newly created employee
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'manager_id' => 'nullable|exists:employees,id',
                'first_name' => 'required|string|max:100',
                'middle_name' => 'nullable|string|max:100',
                'mother_name' => 'nullable|string|max:100',
                'last_name' => 'required|string|max:100',
                'national_id' => 'required|string|unique:employees,national_id',
                'personal_id' => 'nullable|string|unique:employees,personal_id',
                'email' => 'nullable|email|unique:employees,email',
                'phone' => 'nullable|string|max:50',
                'birth_date' => 'required|date',
                'insurance_number' => 'nullable|numeric|unique:employees,insurance_number',
                'place_of_birth' => 'nullable|string|max:255',
                'civil_registry_place' => 'nullable|string|max:255',
                'civil_registry_number' => 'nullable|string|max:255',
                'gender' => 'required|in:male,female',
                'hire_date' => 'nullable|date',
                'start_date' => 'nullable|date',
                'status' => 'required|in:active,inactive,on_leave,retired,terminated',
            ]);

            $employee = Employee::create($validated);

            return response()->json($employee->load(['manager']), 201);
        } catch (ValidationException $e) {
            return response()->json([
                'error' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (QueryException $e) {
            return response()->json([
                'error' => 'Failed to create employee. Database error occurred.',
                'details' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'An unexpected error occurred while creating the employee.',
                'details' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Display the specified employee
     */
    public function show(Request $request): JsonResponse
    {
        try {
            // Validate that email parameter exists
            if (!$request->email) {
                return response()->json([
                    'error' => 'Validation failed',
                    'errors' => ['email' => ['Employee email is required']]
                ], 422);
            }

            $employee = Employee::where('email', $request->email)->first();

            if (!$employee) {
                return response()->json([
                    'error' => 'Employee not found'
                ], 404);
            }

            // Load relationships in groups to handle errors gracefully
            $relationships = [
                // Core relationships
                ['manager', 'subordinates'],
                // Position relationships
                ['positions.position', 'positions.office', 'positions.assignmentType'],
                // Contact information
                ['bankAccounts', 'addresses', 'contacts'],
                // Family
                ['spouses', 'children'],
                // Professional
                ['trainingCourses'],
                // Many-to-many relationships
                ['certificates', 'classifications', 'languages', 'citizenships'],
                ['bonuses', 'allowances', 'deductions'],
                // Financial
                ['salaries'],
                // Leave management
                ['leaveBalances.leaveType', 'leaveRequests.leaveType', 'leaveRequests.approver'],
                // HR records
                ['disciplinaryActions.issuer', 'documents.uploader'],
            ];

            foreach ($relationships as $group) {
                try {
                    $employee->load($group);
                } catch (\Exception $e) {
                    Log::warning('Failed to load relationship group: ' . implode(', ', $group), [
                        'employee_id' => $employee->id,
                        'error' => $e->getMessage()
                    ]);
                    // Continue loading other relationships
                }
            }

            return response()->json($employee);
        } catch (QueryException $e) {
            return response()->json([
                'error' => 'Failed to retrieve employee. Database error occurred.'
            ], 500);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'An unexpected error occurred while retrieving the employee.'
            ], 500);
        }
    }

    /**
     * Update the specified employee
     */
    public function update(Request $request): JsonResponse
    {
        try {
            // Validate that email parameter exists
            if (!$request->email) {
                return response()->json([
                    'error' => 'Validation failed',
                    'errors' => ['email' => ['Employee email is required']]
                ], 422);
            }

            $employee = Employee::where('email', $request->email)->first();

            if (!$employee) {
                return response()->json([
                    'error' => 'Employee not found'
                ], 404);
            }

            $validated = $request->validate([
                'manager_id' => 'nullable|exists:employees,id',
                'first_name' => 'sometimes|required|string|max:100',
                'middle_name' => 'nullable|string|max:100',
                'mother_name' => 'nullable|string|max:100',
                'last_name' => 'sometimes|required|string|max:100',
                'national_id' => 'sometimes|required|string|unique:employees,national_id,' . $employee->id,
                'personal_id' => 'nullable|string|unique:employees,personal_id,' . $employee->id,
                'email' => 'required|email|unique:employees,email,' . $employee->id,
                'phone' => 'nullable|string|max:50',
                'birth_date' => 'sometimes|required|date',
                'insurance_number' => 'nullable|numeric|unique:employees,insurance_number,' . $employee->id,
                'place_of_birth' => 'nullable|string|max:255',
                'civil_registry_place' => 'nullable|string|max:255',
                'civil_registry_number' => 'nullable|string|max:255',
                'gender' => 'sometimes|required|in:male,female',
                'hire_date' => 'nullable|date',
                'start_date' => 'nullable|date',
                'status' => 'sometimes|required|in:active,inactive,on_leave,retired,terminated',
            ]);

            // Prevent employee from being their own manager
            if (isset($validated['manager_id']) && $validated['manager_id'] == $employee->id) {
                return response()->json([
                    'error' => 'Validation failed',
                    'errors' => ['manager_id' => ['Employee cannot be their own manager']]
                ], 422);
            }

            $employee->update($validated);

            return response()->json($employee->load(['manager']));
        } catch (ValidationException $e) {
            return response()->json([
                'error' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (QueryException $e) {
            return response()->json([
                'error' => 'Failed to update employee. Database error occurred.',
                'details' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'An unexpected error occurred while updating the employee.',
                'details' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Remove the specified employee
     */
    public function destroy(Request $request): JsonResponse
    {
        try {
            // Validate that email parameter exists
            if (!$request->email) {
                return response()->json([
                    'error' => 'Validation failed',
                    'errors' => ['email' => ['Employee email is required']]
                ], 422);
            }

            // Validate email format
            if (!filter_var($request->email, FILTER_VALIDATE_EMAIL)) {
                return response()->json([
                    'error' => 'Validation failed',
                    'errors' => ['email' => ['Invalid email format']]
                ], 422);
            }

            // Find employee by email (case-insensitive, exact match)
            $employee = Employee::whereRaw('LOWER(email) = ?', [strtolower($request->email)])->first();

            if (!$employee) {
                Log::warning('Employee not found for deletion', ['email' => $request->email]);
                return response()->json([
                    'error' => 'Employee not found'
                ], 404);
            }

            Log::info('Attempting to delete employee', [
                'employee_id' => $employee->id,
                'email' => $employee->email,
                'is_trashed' => $employee->trashed()
            ]);

            // Store employee ID for verification
            $employeeId = $employee->id;

            // Perform soft delete
            $deleted = $employee->delete();

            // Verify deletion was successful by checking if record is trashed
            // Use withTrashed() to include soft-deleted records in the query
            $deletedEmployee = Employee::withTrashed()->find($employeeId);

            if (!$deletedEmployee) {
                return response()->json([
                    'error' => 'Employee not found after deletion attempt.'
                ], 500);
            }

            if (!$deletedEmployee->trashed()) {
                return response()->json([
                    'error' => 'Employee deletion failed. Record was not soft-deleted.'
                ], 500);
            }

            return response()->json(['message' => 'Employee deleted successfully']);
        } catch (QueryException $e) {
            Log::error('Employee delete query exception', [
                'email' => $request->email,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'Failed to delete employee. Database error occurred.',
                'details' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        } catch (Exception $e) {
            Log::error('Employee delete exception', [
                'email' => $request->email,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'An unexpected error occurred while deleting the employee.',
                'details' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Get employees by status
     */
    public function byStatus(string $status): JsonResponse
    {
        try {
            // Validate status parameter
            $validStatuses = ['active', 'inactive', 'on_leave', 'retired', 'terminated'];
            if (!in_array($status, $validStatuses)) {
                return response()->json([
                    'error' => 'Validation failed',
                    'errors' => ['status' => ['Invalid status. Must be one of: ' . implode(', ', $validStatuses)]]
                ], 422);
            }

            $employees = Employee::with(['manager'])
                ->where('status', $status)
                ->orderBy('first_name')
                ->get();

            return response()->json($employees);
        } catch (QueryException $e) {
            return response()->json([
                'error' => 'Failed to retrieve employees by status. Database error occurred.'
            ], 500);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'An unexpected error occurred while retrieving employees by status.'
            ], 500);
        }
    }

    /**
     * Get employees by position
     */
    public function byPosition(int $positionId): JsonResponse
    {
        try {
            // Validate that position exists
            if ($positionId <= 0) {
                return response()->json([
                    'error' => 'Validation failed',
                    'errors' => ['position_id' => ['Position ID must be a positive integer']]
                ], 422);
            }

            $employees = Employee::with(['manager', 'positions.position', 'positions.office', 'positions.assignmentType'])
                ->whereHas('positions', function ($query) use ($positionId) {
                    $query->where('position_id', $positionId)
                        ->where('is_current', true);
                })
                ->orderBy('first_name')
                ->get();

            return response()->json($employees);
        } catch (QueryException $e) {
            return response()->json([
                'error' => 'Failed to retrieve employees by position. Database error occurred.'
            ], 500);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'An unexpected error occurred while retrieving employees by position.'
            ], 500);
        }
    }



    /**
     * Permanently delete an employee (final delete)
     * Requires confirmation sentence to proceed
     */
    public function finalDelete(Request $request): JsonResponse
    {
        try {
            // Validate that email parameter exists
            if (!$request->email) {
                return response()->json([
                    'error' => 'Validation failed',
                    'errors' => ['email' => ['Employee email is required']]
                ], 422);
            }

            // Validate email format
            if (!filter_var($request->email, FILTER_VALIDATE_EMAIL)) {
                return response()->json([
                    'error' => 'Validation failed',
                    'errors' => ['email' => ['Invalid email format']]
                ], 422);
            }

            // Validate confirmation sentence
            $requiredConfirmation = 'DELETE EMPLOYEE PERMANENTLY';
            if (!$request->has('confirmation') || $request->confirmation !== $requiredConfirmation) {
                return response()->json([
                    'error' => 'Validation failed',
                    'errors' => [
                        'confirmation' => [
                            'Confirmation sentence is required and must match exactly. ' .
                            'Please type: "' . $requiredConfirmation . '" to confirm permanent deletion.'
                        ]
                    ],
                    'required_confirmation' => $requiredConfirmation
                ], 422);
            }

            // Find employee by email (include soft-deleted records)
            $employee = Employee::withTrashed()
                ->whereRaw('LOWER(email) = ?', [strtolower($request->email)])
                ->first();

            if (!$employee) {
                Log::warning('Employee not found for final deletion', ['email' => $request->email]);
                return response()->json([
                    'error' => 'Employee not found'
                ], 404);
            }

            Log::info('Attempting to permanently delete employee', [
                'employee_id' => $employee->id,
                'email' => $employee->email,
                'is_trashed' => $employee->trashed()
            ]);

            // Store employee information for logging
            $employeeId = $employee->id;
            $employeeEmail = $employee->email;
            $employeeName = $employee->full_name;

            // Perform permanent deletion
            $employee->forceDelete();

            // Verify deletion was successful
            $deletedEmployee = Employee::withTrashed()->find($employeeId);
            if ($deletedEmployee) {
                Log::error('Employee still exists after force delete', [
                    'employee_id' => $employeeId,
                    'email' => $employeeEmail
                ]);
                return response()->json([
                    'error' => 'Employee permanent deletion failed. Record still exists.'
                ], 500);
            }

            Log::info('Employee permanently deleted successfully', [
                'employee_id' => $employeeId,
                'email' => $employeeEmail,
                'name' => $employeeName
            ]);

            return response()->json([
                'message' => 'Employee permanently deleted successfully',
                'deleted_employee' => [
                    'id' => $employeeId,
                    'email' => $employeeEmail,
                    'name' => $employeeName
                ]
            ]);
        } catch (QueryException $e) {
            Log::error('Employee final delete query exception', [
                'email' => $request->email,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'Failed to permanently delete employee. Database error occurred.',
                'details' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        } catch (Exception $e) {
            Log::error('Employee final delete exception', [
                'email' => $request->email,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'An unexpected error occurred while permanently deleting the employee.',
                'details' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }
}


