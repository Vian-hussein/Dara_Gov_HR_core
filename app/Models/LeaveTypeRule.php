<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaveTypeRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'leave_type_id',
        'assignment_type_id',
        'min_years_service',
        'max_years_service',
        'min_age',
        'max_age',
        'annual_quota_days',
        'paid_ratio',
    ];

    protected $casts = [
        'min_years_service' => 'integer',
        'max_years_service' => 'integer',
        'min_age' => 'integer',
        'max_age' => 'integer',
        'annual_quota_days' => 'integer',
        'paid_ratio' => 'decimal:2',
    ];

    /**
     * Get the leave type for this rule
     */
    public function leaveType(): BelongsTo
    {
        return $this->belongsTo(LeaveType::class);
    }

    /**
     * Get the assignment type for this rule
     */
    public function assignmentType(): BelongsTo
    {
        return $this->belongsTo(AssignmentType::class);
    }
}


