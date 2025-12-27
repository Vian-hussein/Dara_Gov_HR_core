<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CertificateController extends Controller
{
    /**
     * Display a listing of certificates
     */
    public function index(): JsonResponse
    {
        $certificates = Certificate::orderBy('name')->get();

        return response()->json($certificates);
    }

    /**
     * Store a newly created certificate
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'education_level' => 'required|string|max:255',
        ]);

        $certificate = Certificate::create($validated);

        return response()->json($certificate, 201);
    }

    /**
     * Display the specified certificate
     */
    public function show(Certificate $certificate): JsonResponse
    {
        $certificate->load([
            'employees',
            'classifications'
        ]);

        return response()->json($certificate);
    }

    /**
     * Update the specified certificate
     */
    public function update(Request $request, Certificate $certificate): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'education_level' => 'sometimes|required|string|max:255',
        ]);

        $certificate->update($validated);

        return response()->json($certificate);
    }

    /**
     * Remove the specified certificate
     */
    public function destroy(Certificate $certificate): JsonResponse
    {
        $certificate->delete();

        return response()->json(['message' => 'Certificate deleted successfully']);
    }

    /**
     * Attach employee to certificate
     */
    public function attachEmployee(Request $request, Certificate $certificate): JsonResponse
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'obtained_date' => 'nullable|date',
            'institution' => 'nullable|string|max:255',
            'expiry_date' => 'nullable|date',
            'scope' => 'required|in:national,international',
        ]);

        $certificate->employees()->attach($validated['employee_id'], [
            'obtained_date' => $validated['obtained_date'] ?? null,
            'institution' => $validated['institution'] ?? null,
            'expiry_date' => $validated['expiry_date'] ?? null,
            'scope' => $validated['scope'],
        ]);

        return response()->json(['message' => 'Employee attached successfully']);
    }

    /**
     * Detach employee from certificate
     */
    public function detachEmployee(Certificate $certificate, int $employeeId): JsonResponse
    {
        $certificate->employees()->detach($employeeId);

        return response()->json(['message' => 'Employee detached successfully']);
    }
}


