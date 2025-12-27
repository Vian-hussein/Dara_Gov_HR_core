<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class LeaveRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'leave_type_id',
        'start_date',
        'end_date',
        'start_time',
        'end_time',
        'days_count',
        'reason',
        'document_path',
        'status',
        'approved_by',
        'approved_at',
        'attachment',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'approved_at' => 'datetime',
        'days_count' => 'integer',
    ];

    /**
     * Boot the model and register event listeners
     */
    protected static function boot()
    {
        parent::boot();

        // When a leave request is created, updated, or deleted, recalculate the balance
        static::created(function ($leaveRequest) {
            static::recalculateBalance($leaveRequest);
        });

        static::updated(function ($leaveRequest) {
            // Only recalculate if status or days_count changed
            if ($leaveRequest->wasChanged('status') || $leaveRequest->wasChanged('days_count') || $leaveRequest->wasChanged('start_date')) {
                static::recalculateBalance($leaveRequest);
            }
        });

        static::deleted(function ($leaveRequest) {
            static::recalculateBalance($leaveRequest);
        });
    }

    /**
     * Recalculate leave balance from all approved leave requests
     * This ensures used_days is always accurate and derived from actual data
     */
    protected static function recalculateBalance(LeaveRequest $leaveRequest)
    {
        // Use a transaction only if we're not already in one
        $callback = function () use ($leaveRequest) {
            try {
                // Ensure leaveType relationship is loaded
                if (!$leaveRequest->relationLoaded('leaveType')) {
                    $leaveRequest->load('leaveType');
                }

                // Only process if leave type affects balance
                $leaveType = $leaveRequest->leaveType;
                if (!$leaveType) {
                    Log::warning('Leave type not found for leave request', [
                        'leave_request_id' => $leaveRequest->id,
                        'leave_type_id' => $leaveRequest->leave_type_id,
                    ]);
                    return;
                }

                if (!$leaveType->affects_balance) {
                    Log::info('Leave type does not affect balance', [
                        'leave_request_id' => $leaveRequest->id,
                        'leave_type_id' => $leaveRequest->leave_type_id,
                    ]);
                    return;
                }

                $year = $leaveRequest->start_date->year;

                Log::info('Recalculating leave balance', [
                    'leave_request_id' => $leaveRequest->id,
                    'employee_id' => $leaveRequest->employee_id,
                    'leave_type_id' => $leaveRequest->leave_type_id,
                    'year' => $year,
                ]);

                // Use the static method to recalculate balance
                $balance = EmployeeLeaveBalance::recalculateFor(
                    $leaveRequest->employee_id,
                    $leaveRequest->leave_type_id,
                    $year
                );

                if ($balance) {
                    Log::info('Leave balance recalculated successfully', [
                        'leave_request_id' => $leaveRequest->id,
                        'employee_id' => $leaveRequest->employee_id,
                        'leave_type_id' => $leaveRequest->leave_type_id,
                        'year' => $year,
                        'used_days' => $balance->used_days,
                        'remaining_days' => $balance->remaining_days,
                        'balance_id' => $balance->id,
                    ]);
                }
            } catch (\Exception $e) {
                Log::error('Error recalculating leave balance', [
                    'leave_request_id' => $leaveRequest->id,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]);
                throw $e; // Re-throw to rollback transaction
            }
        };

        // Only wrap in transaction if not already in one
        if (DB::transactionLevel() === 0) {
            DB::transaction($callback);
        } else {
            $callback();
        }
    }

    /**
     * Scope a query to only include approved leave requests
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Get the employee for this leave request
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get the leave type for this request
     */
    public function leaveType(): BelongsTo
    {
        return $this->belongsTo(LeaveType::class);
    }

    /**
     * Get the user who approved this leave request
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'approved_by');
    }
}


