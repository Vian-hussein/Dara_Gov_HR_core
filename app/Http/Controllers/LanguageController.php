<?php

namespace App\Http\Controllers;

use App\Models\Language;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class LanguageController extends Controller
{
    /**
     * Display a listing of languages
     */
    public function index(): JsonResponse
    {
        $languages = Language::orderBy('name')->get();

        return response()->json($languages);
    }

    /**
     * Store a newly created language
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:languages,name',
        ]);

        $language = Language::create($validated);

        return response()->json($language, 201);
    }

    /**
     * Display the specified language
     */
    public function show(Language $language): JsonResponse
    {
        $language->load('employees');

        return response()->json($language);
    }

    /**
     * Update the specified language
     */
    public function update(Request $request, Language $language): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255|unique:languages,name,' . $language->id,
        ]);

        $language->update($validated);

        return response()->json($language);
    }

    /**
     * Remove the specified language
     */
    public function destroy(Language $language): JsonResponse
    {
        $language->delete();

        return response()->json(['message' => 'Language deleted successfully']);
    }

    /**
     * Attach employee to language
     */
    public function attachEmployee(Request $request, Language $language): JsonResponse
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'proficiency' => 'required|in:basic,intermediate,advanced,fluent,native',
        ]);

        $language->employees()->attach($validated['employee_id'], [
            'proficiency' => $validated['proficiency'],
        ]);

        return response()->json(['message' => 'Employee attached successfully']);
    }

    /**
     * Detach employee from language
     */
    public function detachEmployee(Language $language, int $employeeId): JsonResponse
    {
        $language->employees()->detach($employeeId);

        return response()->json(['message' => 'Employee detached successfully']);
    }

    /**
     * Update employee language proficiency
     */
    public function updateEmployee(Request $request, Language $language, int $employeeId): JsonResponse
    {
        $validated = $request->validate([
            'proficiency' => 'required|in:basic,intermediate,advanced,fluent,native',
        ]);

        $language->employees()->updateExistingPivot($employeeId, $validated);

        return response()->json(['message' => 'Employee language proficiency updated successfully']);
    }
}


