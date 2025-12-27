<?php

namespace App\Http\Controllers;

use App\Models\Holiday;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\QueryException;
use Illuminate\Validation\ValidationException;
use Exception;

class HolidayController extends Controller
{
    /**
     * Display a listing of holidays
     */
    public function index(): JsonResponse
    {
        try {
            $holidays = Holiday::orderBy('created_at', 'desc')->get();
            return response()->json($holidays);
        } catch (QueryException $e) {
            return response()->json([
                'error' => 'Failed to retrieve holidays. Database error occurred.',
                'details' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'An unexpected error occurred while retrieving holidays.',
                'details' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Store a newly created holiday
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
                'recurring' => 'sometimes|boolean',
            ]);

            $holiday = Holiday::create($validated);

            return response()->json($holiday, 201);
        } catch (ValidationException $e) {
            return response()->json([
                'error' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (QueryException $e) {
            return response()->json([
                'error' => 'Failed to create holiday. Database error occurred.',
                'details' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'An unexpected error occurred while creating the holiday.',
                'details' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Display the specified holiday
     */
    public function show(Holiday $holiday): JsonResponse
    {
        try {
            return response()->json($holiday);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'An unexpected error occurred while retrieving the holiday.',
                'details' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Update the specified holiday
     */
    public function update(Request $request, Holiday $holiday): JsonResponse
    {
        try {
            // Determine the start_date to use for validation (request value or existing model value)
            $startDateForValidation = $request->has('start_date') ? $request->input('start_date') : ($holiday->start_date ? $holiday->start_date->format('Y-m-d') : null);

            $rules = [
                'name' => 'sometimes|required|string|max:255',
                'start_date' => 'sometimes|required|date',
                'recurring' => 'sometimes|boolean',
            ];

            // Add end_date validation - use conditional rule based on whether start_date is in request
            if ($request->has('end_date')) {
                if ($request->has('start_date')) {
                    // Both dates in request - use standard validation
                    $rules['end_date'] = 'required|date|after_or_equal:start_date';
                } else {
                    // Only end_date in request - validate against existing start_date
                    $rules['end_date'] = 'required|date';
                    if ($startDateForValidation) {
                        $rules['end_date'] .= '|after_or_equal:' . $startDateForValidation;
                    }
                }
            }

            $validated = $request->validate($rules);

            // Additional validation: ensure end_date >= start_date after merge (double-check)
            if (isset($validated['end_date'])) {
                $finalStartDate = $validated['start_date'] ?? ($holiday->start_date ? $holiday->start_date->format('Y-m-d') : null);
                if ($finalStartDate && $validated['end_date'] < $finalStartDate) {
                    return response()->json([
                        'error' => 'Validation failed',
                        'errors' => ['end_date' => ['The end date must be after or equal to the start date.']]
                    ], 422);
                }
            }

            $holiday->update($validated);
            return response()->json($holiday);
        } catch (ValidationException $e) {
            return response()->json([
                'error' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (QueryException $e) {
            return response()->json([
                'error' => 'Failed to update holiday. Database error occurred.',
                'details' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'An unexpected error occurred while updating the holiday.',
                'details' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Remove the specified holiday
     */
    public function destroy(Holiday $holiday): JsonResponse
    {
        try {
            $holiday->delete();
            return response()->json(['message' => 'Holiday deleted successfully']);
        } catch (QueryException $e) {
            return response()->json([
                'error' => 'Failed to delete holiday. Database error occurred.',
                'details' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'An unexpected error occurred while deleting the holiday.',
                'details' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }
}


