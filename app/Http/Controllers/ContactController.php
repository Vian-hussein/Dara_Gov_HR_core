<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ContactController extends Controller
{
    /**
     * Display a listing of contacts
     */
    public function index(): JsonResponse
    {
        $contacts = Contact::with('employee')->get();

        return response()->json($contacts);
    }

    /**
     * Store a newly created contact
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'type' => 'required|in:personal,emergency',
            'name' => 'nullable|string|max:255',
            'phone' => 'required|string|max:50',
            'relationship' => 'nullable|string|max:100',
        ]);

        $contact = Contact::create($validated);

        return response()->json($contact->load('employee'), 201);
    }

    /**
     * Display the specified contact
     */
    public function show(Contact $contact): JsonResponse
    {
        $contact->load('employee');

        return response()->json($contact);
    }

    /**
     * Update the specified contact
     */
    public function update(Request $request, Contact $contact): JsonResponse
    {
        $validated = $request->validate([
            'employee_id' => 'sometimes|required|exists:employees,id',
            'type' => 'sometimes|required|in:personal,emergency',
            'name' => 'nullable|string|max:255',
            'phone' => 'sometimes|required|string|max:50',
            'relationship' => 'nullable|string|max:100',
        ]);

        $contact->update($validated);

        return response()->json($contact->load('employee'));
    }

    /**
     * Remove the specified contact
     */
    public function destroy(Contact $contact): JsonResponse
    {
        $contact->delete();

        return response()->json(['message' => 'Contact deleted successfully']);
    }

    /**
     * Get contacts by employee
     */
    public function byEmployee(int $employeeId): JsonResponse
    {
        $contacts = Contact::where('employee_id', $employeeId)->get();

        return response()->json($contacts);
    }
}


