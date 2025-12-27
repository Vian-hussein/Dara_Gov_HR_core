<?php

namespace App\Http\Controllers;

use App\Models\Child;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ChildController extends Controller
{
    /**
     * Display a listing of children
     */
    public function index(Request $request): JsonResponse
    {
        $query = Child::with(['employee', 'spouse']);

        // Filter by employee if provided
        if ($request->has('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        // Filter by spouse if provided
        if ($request->has('spouse_id')) {
            $query->where('spouse_id', $request->spouse_id);
        }

        $children = $query->orderBy('birth_date', 'desc')->get();

        return response()->json($children);
    }

    /**
     * Store a newly created child
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'spouse_id' => 'nullable|exists:spouses,id',
            'name' => 'required|string|max:255',
            'national_id' => 'nullable|string|max:255',
            'birth_date' => 'required|date',
            'gender' => 'nullable|string|in:male,female',
            'is_dependent' => 'boolean',
            'education_level' => 'nullable|string|max:255',
        ]);

        $child = Child::create($validated);

        return response()->json($child->load(['employee', 'spouse']), 201);
    }

    /**
     * Display the specified child
     */
    public function show(Child $child): JsonResponse
    {
        $child->load(['employee', 'spouse']);

        return response()->json($child);
    }

    /**
     * Update the specified child
     */
    public function update(Request $request, Child $child): JsonResponse
    {
        $validated = $request->validate([
            'employee_id' => 'sometimes|required|exists:employees,id',
            'spouse_id' => 'nullable|exists:spouses,id',
            'name' => 'sometimes|required|string|max:255',
            'national_id' => 'nullable|string|max:255',
            'birth_date' => 'sometimes|required|date',
            'gender' => 'nullable|string|in:male,female',
            'is_dependent' => 'boolean',
            'education_level' => 'nullable|string|max:255',
        ]);

        $child->update($validated);

        return response()->json($child->load(['employee', 'spouse']));
    }

    /**
     * Remove the specified child
     */
    public function destroy(Child $child): JsonResponse
    {
        $child->delete();

        return response()->json(['message' => 'Child deleted successfully']);
    }

    /**
     * Get children by employee
     */
    public function byEmployee(int $employeeId): JsonResponse
    {
        $children = Child::with(['spouse'])
            ->where('employee_id', $employeeId)
            ->orderBy('birth_date', 'desc')
            ->get();

        return response()->json($children);
    }

    /**
     * Get children by spouse
     */
    public function bySpouse(int $spouseId): JsonResponse
    {
        $children = Child::with(['employee'])
            ->where('spouse_id', $spouseId)
            ->orderBy('birth_date', 'desc')
            ->get();

        return response()->json($children);
    }
}


