<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AddressController extends Controller
{
    /**
     * Display a listing of addresses
     */
    public function index(): JsonResponse
    {
        $addresses = Address::with('employee')->get();

        return response()->json($addresses);
    }

    /**
     * Store a newly created address
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'country' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'street' => 'required|string|max:255',
            'postal_code' => 'nullable|string|max:50',
            'additional_info' => 'nullable|string|max:255',
            'type' => 'required|in:permanent,temporary,home,work,postal',
        ]);

        $address = Address::create($validated);

        return response()->json($address->load('employee'), 201);
    }

    /**
     * Display the specified address
     */
    public function show(Address $address): JsonResponse
    {
        $address->load('employee');

        return response()->json($address);
    }

    /**
     * Update the specified address
     */
    public function update(Request $request, Address $address): JsonResponse
    {
        $validated = $request->validate([
            'employee_id' => 'sometimes|required|exists:employees,id',
            'country' => 'sometimes|required|string|max:100',
            'city' => 'sometimes|required|string|max:100',
            'street' => 'sometimes|required|string|max:255',
            'postal_code' => 'nullable|string|max:50',
            'additional_info' => 'nullable|string|max:255',
            'type' => 'sometimes|required|in:permanent,temporary,home,work,postal',
        ]);

        $address->update($validated);

        return response()->json($address->load('employee'));
    }

    /**
     * Remove the specified address
     */
    public function destroy(Address $address): JsonResponse
    {
        $address->delete();

        return response()->json(['message' => 'Address deleted successfully']);
    }

    /**
     * Get addresses by employee
     */
    public function byEmployee(int $employeeId): JsonResponse
    {
        $addresses = Address::where('employee_id', $employeeId)->get();

        return response()->json($addresses);
    }
}


