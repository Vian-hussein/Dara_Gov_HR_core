<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class LeaveType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'name_ar',
        'requires_approval',
        'requires_document',
        'paid',
        'affects_balance',
        'gender_restriction',
        'carry_forward',
        'max_carry_days',
    ];

    protected $casts = [
        'requires_approval' => 'boolean',
        'requires_document' => 'boolean',
        'paid' => 'boolean',
        'affects_balance' => 'boolean',
        'carry_forward' => 'boolean',
        'max_carry_days' => 'integer',
    ];

    /**
     * Get all leave balances for this leave type
     */
    public function leaveBalances(): HasMany
    {
        return $this->hasMany(EmployeeLeaveBalance::class);
    }

    /**
     * Get all leave requests for this leave type
     */
    public function leaveRequests(): HasMany
    {
        return $this->hasMany(LeaveRequest::class);
    }

    /**
     * Get all leave type rules for this leave type
     */
    public function rules(): HasMany
    {
        return $this->hasMany(LeaveTypeRule::class);
    }

    /**
     * Get all assignment types associated with this leave type through rules
     */
    public function assignmentTypes(): BelongsToMany
    {
        return $this->belongsToMany(AssignmentType::class, 'leave_type_rules')
            ->withPivot('min_years_service', 'max_years_service', 'min_age', 'max_age', 'annual_quota_days', 'paid_ratio')
            ->withTimestamps();
    }
}


