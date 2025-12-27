<?php

namespace App\Http\Controllers;

use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class RatingController extends Controller
{
    /**
     * Display a listing of ratings
     */
    public function index(): JsonResponse
    {
        $ratings = Rating::with([
            'rater',
            'employee',
            'service',
            'serviceRecord'
        ])->orderBy('created_at', 'desc')->get();

        return response()->json($ratings);
    }

    /**
     * Store a newly created rating
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'rater_id' => 'required|integer',
            'rater_type' => 'required|string|max:255',
            'employee_id' => 'required|exists:employees,id',
            'service_id' => 'nullable|exists:services,id',
            'service_record_id' => 'nullable|exists:service_records,id',
            'rating' => 'required|integer|min:1|max:5',
            'feedback' => 'nullable|string',
        ]);

        $rating = Rating::create($validated);

        return response()->json($rating->load([
            'rater',
            'employee',
            'service',
            'serviceRecord'
        ]), 201);
    }

    /**
     * Display the specified rating
     */
    public function show(Rating $rating): JsonResponse
    {
        $rating->load([
            'rater',
            'employee',
            'service',
            'serviceRecord'
        ]);

        return response()->json($rating);
    }

    /**
     * Update the specified rating
     */
    public function update(Request $request, Rating $rating): JsonResponse
    {
        $validated = $request->validate([
            'rater_id' => 'sometimes|required|integer',
            'rater_type' => 'sometimes|required|string|max:255',
            'employee_id' => 'sometimes|required|exists:employees,id',
            'service_id' => 'nullable|exists:services,id',
            'service_record_id' => 'nullable|exists:service_records,id',
            'rating' => 'sometimes|required|integer|min:1|max:5',
            'feedback' => 'nullable|string',
        ]);

        $rating->update($validated);

        return response()->json($rating->load([
            'rater',
            'employee',
            'service',
            'serviceRecord'
        ]));
    }

    /**
     * Remove the specified rating
     */
    public function destroy(Rating $rating): JsonResponse
    {
        $rating->delete();

        return response()->json(['message' => 'Rating deleted successfully']);
    }

    /**
     * Get ratings by employee
     */
    public function byEmployee(int $employeeId): JsonResponse
    {
        $ratings = Rating::with(['rater', 'service', 'serviceRecord'])
            ->where('employee_id', $employeeId)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($ratings);
    }

    /**
     * Get ratings by service
     */
    public function byService(int $serviceId): JsonResponse
    {
        $ratings = Rating::with(['rater', 'employee', 'serviceRecord'])
            ->where('service_id', $serviceId)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($ratings);
    }

    /**
     * Get average rating for employee
     */
    public function averageByEmployee(int $employeeId): JsonResponse
    {
        $average = Rating::where('employee_id', $employeeId)->avg('rating');

        return response()->json([
            'employee_id' => $employeeId,
            'average_rating' => round($average, 2)
        ]);
    }

    /**
     * Get average rating for service
     */
    public function averageByService(int $serviceId): JsonResponse
    {
        $average = Rating::where('service_id', $serviceId)->avg('rating');

        return response()->json([
            'service_id' => $serviceId,
            'average_rating' => round($average, 2)
        ]);
    }
}


