<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class AttendanceDay extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'department_id',
        'date',
        'status',
        'accountable',
        'worked_minutes',
        'expected_minutes',
        'leave_minutes',
        'absence_minutes',
        'notes',
    ];

    protected $casts = [
        'date' => 'date',
        'accountable' => 'boolean',
    ];

    /**
     * Get the employee for this attendance day
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get the department for this attendance day
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Create or update an attendance day record for a holiday
     *
     * @param Employee $employee
     * @param Carbon $date
     * @return AttendanceDay
     */
    public static function holiday(Employee $employee, Carbon $date): AttendanceDay
    {
        // Get department_id from employee's current position or default
        $departmentId = $employee->primaryPosition?->position?->department_id ?? 1; // Default to 1 if no position

        return self::updateOrCreate(
            [
                'employee_id' => $employee->id,
                'date' => $date->toDateString(),
            ],
            [
                'department_id' => $departmentId,
                'status' => 'holiday',
                'accountable' => false,
                'worked_minutes' => 0,
                'expected_minutes' => $employee->required_minutes_per_day,
                'leave_minutes' => 0,
                'absence_minutes' => 0,
            ]
        );
    }
}

