<?php

namespace App\Http\Controllers;

use App\Models\EmployeeDocument;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class EmployeeDocumentController extends Controller
{
    /**
     * Display a listing of employee documents
     */
    public function index(Request $request): JsonResponse
    {
        $query = EmployeeDocument::with(['employee', 'uploader']);

        // Filter by employee if provided
        if ($request->has('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        // Filter by type if provided
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        // Filter by requires renewal
        if ($request->has('requires_renewal')) {
            $query->where('requires_renewal', filter_var($request->requires_renewal, FILTER_VALIDATE_BOOLEAN));
        }

        // Filter expired documents
        if ($request->has('expired') && $request->expired === 'true') {
            $query->expired();
        }

        // Filter expiring soon documents
        if ($request->has('expiring_soon')) {
            $days = (int) $request->expiring_soon;
            $query->expiringSoon($days > 0 ? $days : 30);
        }

        $documents = $query->orderBy('created_at', 'desc')->get();

        return response()->json($documents);
    }

    /**
     * Store a newly created employee document
     */
    public function store(Request $request): JsonResponse
    { 
       
        $validator = Validator::make($request->all(), [
        'employee_id' => 'required|exists:employees,id',
        'type' => 'required|in:id_card,passport,contract,medical_report,degree,certificate,clearance,resignation,other',
        'title' => 'required|string|max:255',
        'document_number' => 'nullable|string|max:255',
        'issue_date' => 'nullable|date',
        'expiry_date' => 'nullable|date|after_or_equal:issue_date',
        'file' => 'required|file|max:10240',
        'requires_renewal' => 'boolean',
        'uploaded_by' => 'required|exists:users,id',
    ]);

    // ✅ هنا نضع if
    if ($validator->fails()) {
        return response()->json([
            'message' => 'Validation failed',
            'errors'  => $validator->errors(),
        ], 422);
    }

    $validated = $validator->validated();

    // ✅ إنشاء السجل بدون الملف
    $document = EmployeeDocument::create(
        collect($validated)->except('file')->toArray()
    );

    // ✅ رفع الملف
    $media = $document
        ->addMedia($request->file('file'))
        ->usingName($validated['title'])
        ->toMediaCollection('documents', 'public');

    // ✅ تحديث معلومات الملف
    $document->update([
        'file_path' => $media->getUrl(),
        'file_type' => $media->mime_type,
    ]);

    // ✅ هنا سترى 201 Created
    return response()->json(
        $document->load(['employee', 'uploader']),
        201
    );
    }

    /**
     * Display the specified employee document
     */
    public function show(EmployeeDocument $employeeDocument): JsonResponse
    {
        $employeeDocument->load(['employee', 'uploader']);

        return response()->json($employeeDocument);
    }

    /**
     * Update the specified employee document
     */
    public function update(Request $request, EmployeeDocument $employeeDocument): JsonResponse
    {
        $validated = $request->validate([
            'employee_id' => 'sometimes|required|exists:employees,id',
            'type' => 'sometimes|required|in:id_card,passport,contract,medical_report,degree,certificate,clearance,resignation,other',
            'title' => 'sometimes|required|string|max:255',
            'document_number' => 'nullable|string|max:255',
            'issue_date' => 'nullable|date',
            'expiry_date' => 'nullable|date|after_or_equal:issue_date',
            'file' => 'sometimes|file|max:10240', 
            'requires_renewal' => 'boolean',
            'uploaded_by' => 'sometimes|required|exists:users,id',
        ]);

        $employeeDocument->update(
            collect($validated)->except('file')->toArray()
);
       
       if($request->hasFile('file')){
        $media = $employeeDocument
            ->addMedia($request->file('file'))
            ->usingName($employeeDocument->title)
            ->toMediaCollection('documents', 'public');

        $employeeDocument->update([
            'file_path' => $media->getUrl(),
            'file_type' => $media->mime_type,
        ]) ;

       }
        return response()->json($employeeDocument->load(['employee', 'uploader']));
    }

    /**
     * Remove the specified employee document
     */
    public function destroy(EmployeeDocument $employeeDocument): JsonResponse
    {
        $employeeDocument->delete();

        return response()->json(['message' => 'Employee document deleted successfully']);
    }

    /**
     * Get documents by employee
     */
    public function byEmployee(int $employeeId): JsonResponse
    {
        $documents = EmployeeDocument::with(['uploader'])
            ->where('employee_id', $employeeId)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($documents);
    }

    /**
     * Get documents by type
     */
    public function byType(string $type): JsonResponse
    {
        $documents = EmployeeDocument::with(['employee', 'uploader'])
            ->where('type', $type)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($documents);
    }

    /**
     * Get expired documents
     */
    public function expired(): JsonResponse
    {
        $documents = EmployeeDocument::with(['employee', 'uploader'])
            ->expired()
            ->orderBy('expiry_date', 'asc')
            ->get();

        return response()->json($documents);
    }

    /**
     * Get documents expiring soon
     */
    public function expiringSoon(Request $request): JsonResponse
    {
        $days = $request->has('days') ? (int) $request->days : 30;
        
        $documents = EmployeeDocument::with(['employee', 'uploader'])
            ->expiringSoon($days)
            ->orderBy('expiry_date', 'asc')
            ->get();

        return response()->json($documents);
    }

    /**
     * Get documents requiring renewal
     */
    public function requiringRenewal(): JsonResponse
    {
        $documents = EmployeeDocument::with(['employee', 'uploader'])
            ->requiringRenewal()
            ->orderBy('expiry_date', 'asc')
            ->get();

        return response()->json($documents);
    }
}
