<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class BankAccountController extends Controller
{
    /**
     * Display a listing of bank accounts
     */
    public function index(): JsonResponse
    {
        $bankAccounts = BankAccount::with('employee')->get();

        return response()->json($bankAccounts);
    }

    /**
     * Store a newly created bank account
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'bank_name' => 'required|string|max:255',
            'account_number' => 'required|string|max:255',
            'iban' => 'required|string|max:255',
            'payment_method' => 'required|string|max:255',
        ]);

        $bankAccount = BankAccount::create($validated);

        return response()->json($bankAccount->load('employee'), 201);
    }

    /**
     * Display the specified bank account
     */
    public function show(BankAccount $bankAccount): JsonResponse
    {
        $bankAccount->load('employee');

        return response()->json($bankAccount);
    }

    /**
     * Update the specified bank account
     */
    public function update(Request $request, BankAccount $bankAccount): JsonResponse
    {
        $validated = $request->validate([
            'employee_id' => 'sometimes|required|exists:employees,id',
            'bank_name' => 'sometimes|required|string|max:255',
            'account_number' => 'sometimes|required|string|max:255',
            'iban' => 'sometimes|required|string|max:255',
            'payment_method' => 'sometimes|required|string|max:255',
        ]);

        $bankAccount->update($validated);

        return response()->json($bankAccount->load('employee'));
    }

    /**
     * Remove the specified bank account
     */
    public function destroy(BankAccount $bankAccount): JsonResponse
    {
        $bankAccount->delete();

        return response()->json(['message' => 'Bank account deleted successfully']);
    }

    /**
     * Get bank accounts by employee
     */
    public function byEmployee(int $employeeId): JsonResponse
    {
        $bankAccounts = BankAccount::where('employee_id', $employeeId)->get();

        return response()->json($bankAccounts);
    }
}


