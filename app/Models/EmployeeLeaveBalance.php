<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use App\Services\LeaveRuleService;
use App\Models\Employee;
use App\Models\LeaveType;

class EmployeeLeaveBalance extends Model
{
    use HasFactory;

    // Only track updated_at, not created_at (as per migration)
    public $timestamps = true;
    const CREATED_AT = null;
    const UPDATED_AT = 'updated_at';

    protected $fillable = [
        'employee_id',
        'leave_type_id',
        'year',
        'initial_quota',
        'used_days',
        'carried_over_days',
        'remaining_days',
    ];

    protected $casts = [
        'year' => 'integer',
        'initial_quota' => 'integer',
        'used_days' => 'integer',
        'carried_over_days' => 'integer',
        'remaining_days' => 'integer',
    ];

    /**
     * Get the employee for this leave balance
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get the leave type for this balance
     */
    public function leaveType(): BelongsTo
    {
        return $this->belongsTo(LeaveType::class);
    }

    /**
     * Calculate used_days from all approved leave requests for this balance
     * This ensures accuracy by deriving from actual data
     */
    public function recalculateUsedDays(): int
    {
        $usedDays = LeaveRequest::where('employee_id', $this->employee_id)
            ->where('leave_type_id', $this->leave_type_id)
            ->where('status', 'approved')
            ->whereYear('start_date', $this->year)
            ->sum('days_count');

        $this->used_days = (int) $usedDays;
        return $this->used_days;
    }

    /**
     * Accessor for used_days: return stored value, but ensure it's recalculated when needed
     * The value is recalculated via recalculateUsedDays() method which is called
     * automatically when leave requests change (via model events)
     */
    public function getUsedDaysAttribute($value): int
    {
        // Return stored value - it should be kept in sync via recalculateUsedDays()
        // This avoids N+1 query problems while maintaining accuracy
        return (int) $value;
    }

    /**
     * Recalculate remaining days based on initial quota, carried over, and used days
     */
    public function recalculateRemainingDays(): void
    {
        $this->remaining_days = max(0, ($this->initial_quota + $this->carried_over_days) - $this->used_days);
    }

    /**
     * Accessor to ensure remaining_days is always calculated correctly
     */
    public function getRemainingDaysAttribute($value)
    {
        // Always calculate remaining days on the fly to ensure accuracy
        $calculated = max(0, ($this->initial_quota + $this->carried_over_days) - $this->used_days);
        return $calculated;
    }

    /**
     * Boot method to auto-calculate remaining days
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($balance) {
            // Recalculate used_days from approved leave requests before saving
            $balance->recalculateUsedDays();

            // Calculate and set remaining_days before saving
            $balance->attributes['remaining_days'] = max(0,
                ($balance->initial_quota + $balance->carried_over_days) - $balance->used_days
            );
        });
    }

    /**
     * Recalculate balance for a specific employee, leave type, and year
     * Useful for syncing after bulk updates or data corrections
     */
    public static function recalculateFor(int $employeeId, int $leaveTypeId, int $year): ?self
    {
        $balance = self::where('employee_id', $employeeId)
            ->where('leave_type_id', $leaveTypeId)
            ->where('year', $year)
            ->first();

        if (!$balance) {
            // Create balance if it doesn't exist
            $employee = Employee::with('positions.assignmentType')->find($employeeId);
            $leaveType = LeaveType::find($leaveTypeId);

            if (!$employee || !$leaveType) {
                return null;
            }

            // Use LeaveRuleService to get the applicable rule and calculate quota
            $ruleService = new LeaveRuleService();
            $initialQuota = $ruleService->getAnnualQuota($employee, $leaveType);

            // Check for previous year's balance to calculate carried over days
            $previousYearBalance = self::where('employee_id', $employeeId)
                ->where('leave_type_id', $leaveTypeId)
                ->where('year', $year - 1)
                ->first();

            $carriedOverDays = 0;
            if ($previousYearBalance && $leaveType->carry_forward && $year > ($previousYearBalance->year)) {
                $carriedOverDays = min(
                    $previousYearBalance->remaining_days,
                    $leaveType->max_carry_days ?? $previousYearBalance->remaining_days
                );
            }

            $balance = self::create([
                'employee_id' => $employeeId,
                'leave_type_id' => $leaveTypeId,
                'year' => $year,
                'initial_quota' => $initialQuota,
                'used_days' => 0,
                'carried_over_days' => $carriedOverDays,
            ]);
        } else {
            // Update existing balance with the correct quota from applicable rule
            // Load employee with positions to ensure assignment type is available
            $employee = Employee::with('positions.assignmentType')->find($employeeId);
            $leaveType = $balance->leaveType;

            if ($employee && $leaveType) {
                $ruleService = new LeaveRuleService();
                $initialQuota = $ruleService->getAnnualQuota($employee, $leaveType);

                // Always update the quota to ensure it's correct (rules might have changed)
                $balance->initial_quota = $initialQuota;
            }
        }

        // Recalculate used_days from approved leave requests
        $balance->recalculateUsedDays();
        $balance->recalculateRemainingDays();
        $balance->save();

        return $balance;
    }
}


