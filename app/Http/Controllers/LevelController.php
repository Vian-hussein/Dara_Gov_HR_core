<?php

namespace App\Http\Controllers;

use App\Models\Level;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class LevelController extends Controller
{
    /**
     * Display a listing of levels
     */
    public function index(): JsonResponse
    {
        $levels = Level::orderBy('id')->get();

        return response()->json($levels);
    }

    /**
     * Store a newly created level
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            // Add validation rules based on table structure
        ]);

        $level = Level::create($validated);

        return response()->json($level, 201);
    }

    /**
     * Display the specified level
     */
    public function show(Level $level): JsonResponse
    {
        $level->load('employeeSalaries.employee');

        return response()->json($level);
    }

    /**
     * Update the specified level
     */
    public function update(Request $request, Level $level): JsonResponse
    {
        $validated = $request->validate([
            // Add validation rules based on table structure
        ]);

        $level->update($validated);

        return response()->json($level);
    }

    /**
     * Remove the specified level
     */
    public function destroy(Level $level): JsonResponse
    {
        $level->delete();

        return response()->json(['message' => 'Level deleted successfully']);
    }
}


