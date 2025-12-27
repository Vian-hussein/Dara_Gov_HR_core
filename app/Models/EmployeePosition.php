<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class EmployeePosition extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'employee_id',
        'position_id',
        'office_id',
        'assignment_type_id',
        'is_current',
        'is_primary',
        'start_date',
        'end_date',
        'document_number',
        'document_type',
        'issuance_date',
        'effective_date',
        'title_override',
        'notes',
    ];

    protected $casts = [
        'is_current' => 'boolean',
        'is_primary' => 'boolean',
        'start_date' => 'date',
        'end_date' => 'date',
        'issuance_date' => 'date',
        'effective_date' => 'date',
    ];

    /**
     * Get the employee that owns this position assignment
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get the position for this assignment
     */
    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

    /**
     * Get the office for this assignment
     */
    public function office(): BelongsTo
    {
        return $this->belongsTo(Office::class);
    }

    /**
     * Get the assignment type for this assignment
     */
    public function assignmentType(): BelongsTo
    {
        return $this->belongsTo(AssignmentType::class);
    }

    /**
     * Check if position assignment is currently active
     */
    public function isActive(): bool
    {
        return $this->is_current && ($this->end_date === null || $this->end_date->isFuture());
    }

    /**
     * Scope: Get only current positions
     */
    public function scopeCurrent($query)
    {
        return $query->where('is_current', true)
            ->where(function ($q) {
                $q->whereNull('end_date')
                  ->orWhere('end_date', '>', now());
            });
    }

    /**
     * Scope: Get only primary positions
     */
    public function scopePrimary($query)
    {
        return $query->where('is_primary', true);
    }
}
