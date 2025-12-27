<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'manager_id',
        'first_name',
        'middle_name',
        'mother_name',
        'last_name',
        'national_id',
        'personal_id',
        'email',
        'phone',
        'birth_date',
        'insurance_number',
        'place_of_birth',
        'civil_registry_place',
        'civil_registry_number',
        'gender',
        'hire_date',
        'start_date',
        'status',
        'required_working_minutes',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'hire_date' => 'date',
        'start_date' => 'date',
    ];



    /**
     * Get the manager of this employee
     */
    public function manager(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'manager_id');
    }

    /**
     * Get all subordinates (employees managed by this employee)
     */
    public function subordinates(): HasMany
    {
        return $this->hasMany(Employee::class, 'manager_id');
    }

    /**
     * Get all position assignments for this employee
     */
    public function positions(): HasMany
    {
        return $this->hasMany(EmployeePosition::class);
    }

    /**
     * Get current position assignments for this employee
     */
    public function currentPositions(): HasMany
    {
        return $this->hasMany(EmployeePosition::class)->current();
    }

    /**
     * Get primary position assignment for this employee
     */
    public function primaryPosition()
    {
        return $this->hasOne(EmployeePosition::class)->primary()->current();
    }

    /**
     * Get all bank accounts for this employee
     */
    public function bankAccounts(): HasMany
    {
        return $this->hasMany(BankAccount::class);
    }

    /**
     * Get all addresses for this employee
     */
    public function addresses(): HasMany
    {
        return $this->hasMany(Address::class);
    }

    /**
     * Get all contacts for this employee
     */
    public function contacts(): HasMany
    {
        return $this->hasMany(Contact::class);
    }

    /**
     * Get all spouses for this employee
     */
    public function spouses(): HasMany
    {
        return $this->hasMany(Spouse::class);
    }

    /**
     * Get all children for this employee
     */
    public function children(): HasMany
    {
        return $this->hasMany(Child::class);
    }

    /**
     * Get all training courses for this employee
     */
    public function trainingCourses(): HasMany
    {
        return $this->hasMany(TrainingCourse::class);
    }

    /**
     * Get all service records for this employee
     */
    public function serviceRecords(): HasMany
    {
        return $this->hasMany(ServiceRecord::class);
    }

    /**
     * Get all performance records for this employee
     */
    public function performanceRecords(): HasMany
    {
        return $this->hasMany(EmployeePerformance::class);
    }

    /**
     * Get all ratings for this employee
     */
    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class);
    }

    /**
     * Get all ratings given by this employee (as a rater)
     */
    public function givenRatings(): MorphMany
    {
        return $this->morphMany(Rating::class, 'rater');
    }

    /**
     * Get all certificates for this employee (many-to-many)
     */
    public function certificates(): BelongsToMany
    {
        return $this->belongsToMany(Certificate::class, 'certificate_employee')
            ->withPivot('obtained_date', 'institution', 'expiry_date', 'scope')
            ->withTimestamps();
    }

    /**
     * Get all classifications for this employee (many-to-many)
     */
    public function classifications(): BelongsToMany
    {
        return $this->belongsToMany(Classification::class, 'classification_employee')
            ->withPivot('assigned_date', 'document_number', 'issuance_date', 'certificate_id')
            ->withTimestamps();
    }

    /**
     * Get all languages for this employee (many-to-many)
     */
    public function languages(): BelongsToMany
    {
        return $this->belongsToMany(Language::class, 'employee_language')
            ->withPivot('proficiency')
            ->withTimestamps();
    }

    /**
     * Get all citizenships for this employee (many-to-many)
     */
    public function citizenships(): BelongsToMany
    {
        return $this->belongsToMany(Citizenship::class, 'citizenship_employee')
            ->withPivot('type', 'acquisition_date', 'passport_number')
            ->withTimestamps();
    }

    /**
     * Get all bonuses for this employee (many-to-many)
     */
    public function bonuses(): BelongsToMany
    {
        return $this->belongsToMany(Bonus::class, 'bonus_employee')
            ->withPivot('reason', 'issued_by', 'document_number', 'document_type', 'issuance_date', 'take_effect_date')
            ->withTimestamps();
    }

    /**
     * Get all changes for this employee (many-to-many)
     */
    public function changes(): BelongsToMany
    {
        return $this->belongsToMany(Change::class, 'change_employee')
            ->withPivot('from_salary_value', 'to_salary_value', 'document_type', 'document_number', 'issuance_date', 'take_place_date')
            ->withTimestamps();
    }

    /**
     * Get all allowances for this employee (many-to-many)
     */
    public function allowances(): BelongsToMany
    {
        return $this->belongsToMany(Allowance::class, 'allowance_employee')
            ->withPivot('amount', 'is_active')
            ->withTimestamps();
    }

    /**
     * Get all deductions for this employee (many-to-many)
     */
    public function deductions(): BelongsToMany
    {
        return $this->belongsToMany(Deduction::class, 'deduction_employee')
            ->withPivot('amount', 'is_active')
            ->withTimestamps();
    }

    /**
     * Get all salaries for this employee
     */
    public function salaries(): HasMany
    {
        return $this->hasMany(EmployeeSalary::class);
    }

    /**
     * Get all career events for this employee
     */
    public function careerEvents(): HasMany
    {
        return $this->hasMany(CareerEvent::class);
    }

    /**
     * Get all leave balances for this employee
     */
    public function leaveBalances(): HasMany
    {
        return $this->hasMany(EmployeeLeaveBalance::class);
    }

    /**
     * Get all leave requests for this employee
     */
    public function leaveRequests(): HasMany
    {
        return $this->hasMany(LeaveRequest::class);
    }

    /**
     * Get all attendance records for this employee
     */
    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Get all work schedules for this employee
     */
    public function workSchedules(): HasMany
    {
        return $this->hasMany(WorkSchedule::class);
    }

    /**
     * Get all disciplinary actions for this employee
     */
    public function disciplinaryActions(): HasMany
    {
        return $this->hasMany(DisciplinaryAction::class);
    }

    /**
     * Get all documents for this employee
     */
    public function documents(): HasMany
    {
        return $this->hasMany(EmployeeDocument::class);
    }

    /**
     * Helper: Get full name
     */
    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->middle_name} {$this->last_name}");
    }

    /**
     * Get required minutes per day (alias for required_working_minutes)
     */
    public function getRequiredMinutesPerDayAttribute(): int
    {
        return $this->required_working_minutes ?? 480; // Default to 480 minutes (8 hours)
    }

    /**
     * Helper: Get current active position (backward compatibility)
     * @deprecated Use primaryPosition() instead
     */
    public function currentOccupation()
    {
        return $this->primaryPosition;
    }
}


