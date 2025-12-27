<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class AssignmentType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'has_insurance',
        'can_get_promoted',
        'is_compensated',
        'is_active',
        'min_months_for_promotion',
        'description',
    ];

    protected $casts = [
        'has_insurance' => 'boolean',
        'can_get_promoted' => 'boolean',
        'is_compensated' => 'boolean',
        'is_active' => 'boolean',
        'min_months_for_promotion' => 'integer',
    ];

    /**
     * Get all employee position assignments with this assignment type
     */
    public function employeePositions(): HasMany
    {
        return $this->hasMany(EmployeePosition::class);
    }

    /**
     * Get all leave type rules for this assignment type
     */
    public function leaveTypeRules(): HasMany
    {
        return $this->hasMany(LeaveTypeRule::class);
    }

    /**
     * Get all leave types associated with this assignment type through rules
     */
    public function leaveTypes(): BelongsToMany
    {
        return $this->belongsToMany(LeaveType::class, 'leave_type_rules')
            ->withPivot('min_years_service', 'max_years_service', 'min_age', 'max_age', 'annual_quota_days', 'paid_ratio')
            ->withTimestamps();
    }
}


