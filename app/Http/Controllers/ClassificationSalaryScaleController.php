<?php

namespace App\Http\Controllers;

use App\Models\ClassificationSalaryScale;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ClassificationSalaryScaleController extends Controller
{
    /**
     * Display a listing of classification salary scales
     */
    public function index(): JsonResponse
    {
        $salaryScales = ClassificationSalaryScale::with('classification')
            ->orderBy('classification_id')
            ->get();

        return response()->json($salaryScales);
    }

    /**
     * Store a newly created classification salary scale
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            // Add validation rules based on table structure
            'classification_id' => 'required|exists:classifications,id',
        ]);

        $salaryScale = ClassificationSalaryScale::create($validated);

        return response()->json($salaryScale->load('classification'), 201);
    }

    /**
     * Display the specified classification salary scale
     */
    public function show(ClassificationSalaryScale $classificationSalaryScale): JsonResponse
    {
        $classificationSalaryScale->load('classification');

        return response()->json($classificationSalaryScale);
    }

    /**
     * Update the specified classification salary scale
     */
    public function update(Request $request, ClassificationSalaryScale $classificationSalaryScale): JsonResponse
    {
        $validated = $request->validate([
            // Add validation rules based on table structure
            'classification_id' => 'sometimes|required|exists:classifications,id',
        ]);

        $classificationSalaryScale->update($validated);

        return response()->json($classificationSalaryScale->load('classification'));
    }

    /**
     * Remove the specified classification salary scale
     */
    public function destroy(ClassificationSalaryScale $classificationSalaryScale): JsonResponse
    {
        $classificationSalaryScale->delete();

        return response()->json(['message' => 'Classification salary scale deleted successfully']);
    }

    /**
     * Get salary scales by classification
     */
    public function byClassification(int $classificationId): JsonResponse
    {
        $salaryScales = ClassificationSalaryScale::where('classification_id', $classificationId)
            ->get();

        return response()->json($salaryScales);
    }
}


