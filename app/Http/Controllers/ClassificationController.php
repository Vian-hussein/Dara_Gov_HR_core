<?php

namespace App\Http\Controllers;

use App\Models\Classification;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ClassificationController extends Controller
{
    /**
     * Display a listing of classifications
     */
    public function index(Request $request): JsonResponse
    {
        $query = Classification::with(['parent', 'children']);

        // Filter by parent_id
        if ($request->has('parent_id')) {
            if ($request->parent_id === 'null' || $request->parent_id === null) {
                $query->whereNull('parent_id'); // Root classifications
            } else {
                $query->where('parent_id', $request->parent_id);
            }
        }

        // Filter by active status
        if ($request->has('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        // Filter by hierarchy level
        if ($request->has('hierarchy_level')) {
            $query->where('hierarchy_level', $request->hierarchy_level);
        }

        $classifications = $query->orderBy('hierarchy_level')
                                 ->orderBy('name')
                                 ->get();

        return response()->json($classifications);
    }

    /**
     * Store a newly created classification
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'parent_id' => 'nullable|exists:classifications,id',
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:classifications,code',
            'hierarchy_level' => 'required|integer|min:1',
            'base_salary' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
            'legal_document_number' => 'nullable|string|max:100',
            'legal_document_type' => 'nullable|in:law,decree,decision,instruction,other',
            'legal_issuance_date' => 'nullable|date',
            'effective_date' => 'nullable|date',
            'legal_source_url' => 'nullable|string|max:255|url',
            'description' => 'nullable|string',
        ]);

        $classification = Classification::create($validated);

        return response()->json($classification->load(['parent', 'children']), 201);
    }

    /**
     * Display the specified classification
     */
    public function show(Classification $classification): JsonResponse
    {
        $classification->load([
            'parent',
            'children',
            'employees',
            'certificates',
            'salaryScales'
        ]);

        return response()->json($classification);
    }

    /**
     * Update the specified classification
     */
    public function update(Request $request, Classification $classification): JsonResponse
    {
        $validated = $request->validate([
            'parent_id' => 'nullable|exists:classifications,id',
            'name' => 'sometimes|required|string|max:255',
            'code' => 'sometimes|required|string|max:50|unique:classifications,code,' . $classification->id,
            'hierarchy_level' => 'sometimes|required|integer|min:1',
            'base_salary' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
            'legal_document_number' => 'nullable|string|max:100',
            'legal_document_type' => 'nullable|in:law,decree,decision,instruction,other',
            'legal_issuance_date' => 'nullable|date',
            'effective_date' => 'nullable|date',
            'legal_source_url' => 'nullable|string|max:255|url',
            'description' => 'nullable|string',
        ]);

        // Prevent parent loop
        if (isset($validated['parent_id'])) {
            if ($validated['parent_id'] == $classification->id) {
                return response()->json(['error' => 'Classification cannot be its own parent'], 422);
            }
        }

        $classification->update($validated);

        return response()->json($classification->load(['parent', 'children']));
    }

    /**
     * Remove the specified classification
     */
    public function destroy(Classification $classification): JsonResponse
    {
        // Check if has children
        if ($classification->children()->exists()) {
            return response()->json([
                'error' => 'Cannot delete classification with sub-classifications'
            ], 422);
        }

        // Check if has employees
        if ($classification->employees()->exists()) {
            return response()->json([
                'error' => 'Cannot delete classification with assigned employees'
            ], 422);
        }

        $classification->delete();

        return response()->json(['message' => 'Classification deleted successfully']);
    }

    /**
     * Get tree structure of classifications
     */
    public function tree(): JsonResponse
    {
        $rootClassifications = Classification::with('descendants')
            ->whereNull('parent_id')
            ->orderBy('name')
            ->get();

        return response()->json($rootClassifications);
    }

    /**
     * Get all root classifications (no parent)
     */
    public function roots(): JsonResponse
    {
        $roots = Classification::root()
            ->with('children')
            ->active()
            ->orderBy('name')
            ->get();

        return response()->json($roots);
    }
}
