<?php

use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DepartmentTypeController;
use App\Http\Controllers\OfficeController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\AssignmentTypeController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeePositionController;
use App\Http\Controllers\BankAccountController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\SpouseController;
use App\Http\Controllers\ChildController;
use App\Http\Controllers\TrainingCourseController;
use App\Http\Controllers\ClassificationController;
use App\Http\Controllers\LevelController;
use App\Http\Controllers\EmployeeSalaryController;
use App\Http\Controllers\AllowanceController;
use App\Http\Controllers\DeductionController;
use App\Http\Controllers\BonusController;
use App\Http\Controllers\ClassificationSalaryScaleController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ServiceRecordController;
use App\Http\Controllers\EmployeePerformanceController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\LeaveTypeController;
use App\Http\Controllers\EmployeeLeaveBalanceController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\LeaveTypeRuleController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\WorkScheduleController;
use App\Http\Controllers\HolidayController;
use App\Http\Controllers\TrelloController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\CitizenshipController;
use App\Http\Controllers\ChangeController;
use App\Http\Controllers\CareerEventController;
use App\Http\Controllers\DisciplinaryActionController;
use App\Http\Controllers\EmployeeDocumentController;
use App\Http\Controllers\Api\SchemaController;
use Illuminate\Support\Facades\Route;

// ============================================
// CORE HR ROUTES
// ============================================

// Departments
Route::apiResource('departments', DepartmentController::class);
Route::get('departments/tree/hierarchy', [DepartmentController::class, 'tree']);

// Department Types
Route::apiResource('department-types', DepartmentTypeController::class);
Route::get('department-types/roots/all', [DepartmentTypeController::class, 'roots']);
Route::get('department-types/tree/hierarchy', [DepartmentTypeController::class, 'tree']);

// Offices
Route::apiResource('offices', OfficeController::class);
Route::get('offices/department/{departmentId}', [OfficeController::class, 'byDepartment']);

// Positions
Route::apiResource('positions', PositionController::class);
Route::get('positions/department/{departmentId}', [PositionController::class, 'byDepartment']);

// Assignment Types
Route::apiResource('assignment-types', AssignmentTypeController::class);

// Employees
Route::get('employees', [EmployeeController::class, 'index']);
Route::post('employees', [EmployeeController::class, 'store']);
Route::get('employees/show', [EmployeeController::class, 'show']); // Uses email query parameter
Route::put('employees/update', [EmployeeController::class, 'update']); // Uses email query parameter
Route::delete('employees/delete', [EmployeeController::class, 'destroy']); // Uses email query parameter (soft delete)
Route::delete('employees/final-delete', [EmployeeController::class, 'finalDelete']); // Uses email query parameter (permanent delete)
Route::get('employees/status/{status}', [EmployeeController::class, 'byStatus']);
Route::get('employees/position/{positionId}', [EmployeeController::class, 'byPosition']);

// Employee Positions (merged from assignments and occupations)
Route::apiResource('employee-positions', EmployeePositionController::class);
Route::get('employee-positions/current/all', [EmployeePositionController::class, 'current']);
Route::get('employee-positions/employee/{employeeId}', [EmployeePositionController::class, 'byEmployee']);
Route::get('employee-positions/position/{positionId}', [EmployeePositionController::class, 'byPosition']);

// ============================================
// EMPLOYEE RELATED ROUTES
// ============================================

// Bank Accounts
Route::apiResource('bank-accounts', BankAccountController::class);
Route::get('bank-accounts/employee/{employeeId}', [BankAccountController::class, 'byEmployee']);

// Addresses
Route::apiResource('addresses', AddressController::class);
Route::get('addresses/employee/{employeeId}', [AddressController::class, 'byEmployee']);

// Contacts
Route::apiResource('contacts', ContactController::class);
Route::get('contacts/employee/{employeeId}', [ContactController::class, 'byEmployee']);

// Spouses
Route::apiResource('spouses', SpouseController::class);
Route::get('spouses/employee/{employeeId}', [SpouseController::class, 'byEmployee']);

// Children
Route::apiResource('children', ChildController::class);
Route::get('children/employee/{employeeId}', [ChildController::class, 'byEmployee']);
Route::get('children/spouse/{spouseId}', [ChildController::class, 'bySpouse']);

// Training Courses
Route::apiResource('training-courses', TrainingCourseController::class);
Route::get('training-courses/employee/{employeeId}', [TrainingCourseController::class, 'byEmployee']);

// ============================================
// CLASSIFICATION & COMPENSATION ROUTES
// ============================================

// Classifications
Route::apiResource('classifications', ClassificationController::class);
Route::get('classifications-tree', [ClassificationController::class, 'tree']);
Route::get('classifications-roots', [ClassificationController::class, 'roots']);
Route::post('classifications/{classification}/certificates', [ClassificationController::class, 'attachCertificate']);
Route::delete('classifications/{classification}/certificates/{certificateId}', [ClassificationController::class, 'detachCertificate']);
Route::post('classifications/{classification}/employees', [ClassificationController::class, 'attachEmployee']);
Route::delete('classifications/{classification}/employees/{employeeId}', [ClassificationController::class, 'detachEmployee']);

// Levels
Route::apiResource('levels', LevelController::class);

// Employee Salaries
Route::apiResource('employee-salaries', EmployeeSalaryController::class);
Route::get('employee-salaries/employee/{employeeId}', [EmployeeSalaryController::class, 'byEmployee']);

// Allowances
Route::apiResource('allowances', AllowanceController::class);
Route::post('allowances/{allowance}/employees', [AllowanceController::class, 'attachEmployee']);
Route::delete('allowances/{allowance}/employees/{employeeId}', [AllowanceController::class, 'detachEmployee']);
Route::put('allowances/{allowance}/employees/{employeeId}', [AllowanceController::class, 'updateEmployee']);

// Deductions
Route::apiResource('deductions', DeductionController::class);
Route::post('deductions/{deduction}/employees', [DeductionController::class, 'attachEmployee']);
Route::delete('deductions/{deduction}/employees/{employeeId}', [DeductionController::class, 'detachEmployee']);
Route::put('deductions/{deduction}/employees/{employeeId}', [DeductionController::class, 'updateEmployee']);

// Bonuses
Route::apiResource('bonuses', BonusController::class);
Route::post('bonuses/{bonus}/employees', [BonusController::class, 'attachEmployee']);
Route::delete('bonuses/{bonus}/employees/{employeeId}', [BonusController::class, 'detachEmployee']);

// Classification Salary Scales
Route::apiResource('classification-salary-scales', ClassificationSalaryScaleController::class);
Route::get('classification-salary-scales/classification/{classificationId}', [ClassificationSalaryScaleController::class, 'byClassification']);

// ============================================
// SERVICE MANAGEMENT ROUTES
// ============================================

// Services
Route::apiResource('services', ServiceController::class);
Route::get('services/active/all', [ServiceController::class, 'active']);
Route::get('services/department/{departmentId}', [ServiceController::class, 'byDepartment']);
Route::get('services/office/{officeId}', [ServiceController::class, 'byOffice']);

// Service Records
Route::apiResource('service-records', ServiceRecordController::class);
Route::get('service-records/status/{status}', [ServiceRecordController::class, 'byStatus']);
Route::get('service-records/employee/{employeeId}', [ServiceRecordController::class, 'byEmployee']);

// Employee Performance
Route::apiResource('employee-performance', EmployeePerformanceController::class);
Route::get('employee-performance/employee/{employeeId}', [EmployeePerformanceController::class, 'byEmployee']);
Route::get('employee-performance/month/{month}', [EmployeePerformanceController::class, 'byMonth']);

// Ratings
Route::apiResource('ratings', RatingController::class);
Route::get('ratings/employee/{employeeId}', [RatingController::class, 'byEmployee']);
Route::get('ratings/service/{serviceId}', [RatingController::class, 'byService']);
Route::get('ratings/employee/{employeeId}/average', [RatingController::class, 'averageByEmployee']);
Route::get('ratings/service/{serviceId}/average', [RatingController::class, 'averageByService']);

// ============================================
// LEAVE MANAGEMENT ROUTES
// ============================================

// Leave Types
Route::apiResource('leave-types', LeaveTypeController::class);

// Employee Leave Balances
// Place specific routes BEFORE apiResource to avoid route conflicts
Route::get('employee-leave-balances/employee/{employeeId}', [EmployeeLeaveBalanceController::class, 'byEmployee']);
Route::get('employee-leave-balances/employee/{employeeId}/quotas', [EmployeeLeaveBalanceController::class, 'getAnnualQuotas']);
Route::post('employee-leave-balances/employee/{employeeId}/calculate', [EmployeeLeaveBalanceController::class, 'calculateForEmployee']);
Route::apiResource('employee-leave-balances', EmployeeLeaveBalanceController::class);

// Leave Requests
Route::apiResource('leave-requests', LeaveRequestController::class);
Route::get('leave-requests/employee/{employeeId}', [LeaveRequestController::class, 'byEmployee']);
Route::post('leave-requests/{leaveRequest}/approve', [LeaveRequestController::class, 'approve']);
Route::post('leave-requests/{leaveRequest}/reject', [LeaveRequestController::class, 'reject']);

// Leave Type Rules
Route::apiResource('leave-type-rules', LeaveTypeRuleController::class);
Route::get('leave-types/{leaveTypeId}/rules', [LeaveTypeRuleController::class, 'index']);

// Attendance
Route::apiResource('attendances', AttendanceController::class);
Route::get('attendances/employee/{employeeId}', [AttendanceController::class, 'byEmployee']);
Route::post('attendances/resolve', [AttendanceController::class, 'resolveAttendance']);

// Work Schedules
Route::apiResource('work-schedules', WorkScheduleController::class);
Route::get('work-schedules/employee/{employeeId}', [WorkScheduleController::class, 'byEmployee']);

// Holidays
Route::apiResource('holidays', HolidayController::class);

// ============================================
// LOOKUP TABLES ROUTES
// ============================================

// Certificates
Route::apiResource('certificates', CertificateController::class);
Route::post('certificates/{certificate}/employees', [CertificateController::class, 'attachEmployee']);
Route::delete('certificates/{certificate}/employees/{employeeId}', [CertificateController::class, 'detachEmployee']);

// Languages
Route::apiResource('languages', LanguageController::class);
Route::post('languages/{language}/employees', [LanguageController::class, 'attachEmployee']);
Route::delete('languages/{language}/employees/{employeeId}', [LanguageController::class, 'detachEmployee']);
Route::put('languages/{language}/employees/{employeeId}', [LanguageController::class, 'updateEmployee']);

// Citizenships
Route::apiResource('citizenships', CitizenshipController::class);
Route::post('citizenships/{citizenship}/employees', [CitizenshipController::class, 'attachEmployee']);
Route::delete('citizenships/{citizenship}/employees/{employeeId}', [CitizenshipController::class, 'detachEmployee']);

// ============================================
// CHANGE MANAGEMENT ROUTES
// ============================================

// Changes
Route::apiResource('changes', ChangeController::class);
Route::post('changes/{change}/employees', [ChangeController::class, 'attachEmployee']);
Route::delete('changes/{change}/employees/{employeeId}', [ChangeController::class, 'detachEmployee']);
Route::get('changes/type/{type}', [ChangeController::class, 'byType']);

// Career Events
Route::apiResource('career-events', CareerEventController::class);
Route::get('career-events/employee/{employeeId}', [CareerEventController::class, 'byEmployee']);

// Disciplinary Actions
Route::apiResource('disciplinary-actions', DisciplinaryActionController::class);
Route::get('disciplinary-actions/employee/{employeeId}', [DisciplinaryActionController::class, 'byEmployee']);
Route::get('disciplinary-actions/active/all', [DisciplinaryActionController::class, 'active']);

// Employee Documents
Route::apiResource('employee-documents', EmployeeDocumentController::class);
Route::get('employee-documents/employee/{employeeId}', [EmployeeDocumentController::class, 'byEmployee']);
Route::get('employee-documents/type/{type}', [EmployeeDocumentController::class, 'byType']);
Route::get('employee-documents/expired/all', [EmployeeDocumentController::class, 'expired']);
Route::get('employee-documents/expiring-soon', [EmployeeDocumentController::class, 'expiringSoon']);
Route::get('employee-documents/requiring-renewal/all', [EmployeeDocumentController::class, 'requiringRenewal']);
//Route::post('/employee-documents', [EmployeeDocumentController::class, 'store']);
// ============================================
// SCHEMA VISUALIZER ROUTE
// ============================================

Route::get('/schema', [SchemaController::class, 'getSchema']);

// ============================================
// TRELLO INTEGRATION ROUTES
// ============================================

Route::prefix('trello')->group(function () {
    Route::get('/boards', [TrelloController::class, 'getBoards']);
    Route::get('/lists', [TrelloController::class, 'getLists']);
    Route::get('/cards', [TrelloController::class, 'getCards']);
    Route::post('/cards', [TrelloController::class, 'createCard']);
    Route::post('/cards/{cardId}/comments', [TrelloController::class, 'addComment']);
    Route::put('/cards/{cardId}/move', [TrelloController::class, 'moveCard']);
});
