<?php

namespace App\Services\LeaveServices;

use App\Models\Holiday;
use App\Models\LeaveRequest;
use App\Models\Employee;
use App\Models\AttendanceEvent;
use App\Models\AttendanceDay;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Exception;

class AttendanceResolver
{



 /**
     * Resolve attendance day for an employee on a specific date
     *
     * This function integrates all attendance-related calculations:
     * - Checks if the date is a holiday
     * - Calculates worked minutes from attendance events
     * - Calculates leave minutes from approved leave requests
     * - Determines absence minutes
     * - Resolves the attendance status
     * - Creates or updates the AttendanceDay record
     *
     * @param Employee $employee The employee model
     * @param Carbon $date The date to resolve
     * @return AttendanceDay The resolved attendance day record
     * @throws Exception If employee or date is invalid
     */
    public function resolve(Employee $employee, Carbon $date): AttendanceDay
    {
        try {
            // Validate employee
            if (!$employee || !$employee->id) {
                throw new Exception('Invalid employee provided to resolve');
            }

            // Validate date
            if (!$date || !$date instanceof Carbon) {
                throw new Exception('Invalid date provided to resolve');
            }

            // Normalize date to start of day
            $date = $date->copy()->startOfDay();


            // Get expected minutes from employee's required working minutes
            $expectedMinutes = $employee->required_minutes_per_day;

            // Check if date is a holiday
            if ($this->isHoliday($date)) {
                return AttendanceDay::holiday($employee, $date);
            }

            // Get leave minutes for the date
            $leaveMinutes = $this->getLeaveMinutes($employee, $date);
            // Get worked minutes from attendance events
            $workedMinutes = $this->getWorkedMinutes($employee, $date);

            // Calculate absence minutes
            $absenceMinutes = max(
                0,
                $expectedMinutes - ($workedMinutes + $leaveMinutes)
            );

            // Determine if the employee is accountable (has absence)
            $accountable = $absenceMinutes > 0;

            // Get department_id from employee's current position or default
            $departmentId = $employee->primaryPosition?->position?->department_id ?? 1; // Default to 1 if no position

            // Resolve status based on worked and leave minutes
            $status = $this->resolveStatus($workedMinutes, $leaveMinutes);

            // Create or update attendance day record
            return AttendanceDay::updateOrCreate(
                [
                    'employee_id' => $employee->id,
                    'date' => $date->toDateString(),
                ],
                [
                    'department_id' => $departmentId,
                    'status' => $status,
                    'worked_minutes' => $workedMinutes,
                    'expected_minutes' => $expectedMinutes,
                    'leave_minutes' => $leaveMinutes,
                    'absence_minutes' => $absenceMinutes,
                    'accountable' => $accountable,
                ]
            );
        } catch (Exception $e) {
            Log::error('Error in resolve attendance day', [
                'employee_id' => $employee->id ?? null,
                'date' => $date ? $date->toDateString() : null,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    /**
     * Check if a given date is a holiday
     *
     * @param string|Carbon $date The date to check (can be string or Carbon instance)
     * @return bool True if the date is a holiday, false otherwise
     */
    public function isHoliday($date): bool
    {
        // Convert to Carbon instance if string is provided
        if (!$date instanceof Carbon) {
            try {
                $date = Carbon::parse($date);
            } catch (\Exception $e) {
                Log::error('Invalid date format provided to isHoliday', [
                    'date' => $date,
                    'error' => $e->getMessage()
                ]);
                return false;
            }
        }

        // Check non-recurring holidays (exact date range match)
        $nonRecurringHoliday = Holiday::where('recurring', false)
            ->where(function ($query) use ($date) {
                $query->whereDate('start_date', '<=', $date)
                    ->whereDate('end_date', '>=', $date);
            })
            ->exists();

        if ($nonRecurringHoliday) {
            return true;
        }

        // Check recurring holidays (same month and day, ignoring year)
        $recurringHolidays = Holiday::where('recurring', true)->get();

        foreach ($recurringHolidays as $holiday) {
            $startDate = Carbon::parse($holiday->start_date);
            $endDate = Carbon::parse($holiday->end_date);

            // Create date objects for comparison using the current year
            $checkStart = Carbon::create($date->year, $startDate->month, $startDate->day);
            $checkEnd = Carbon::create($date->year, $endDate->month, $endDate->day);

            // Handle holidays that span across year boundary (e.g., Dec 25 - Jan 5)
            if ($startDate->month > $endDate->month ||
                ($startDate->month === $endDate->month && $startDate->day > $endDate->day)) {
                // Holiday spans across year boundary
                // Check if date is after start_date or before end_date
                if ($date->month > $startDate->month ||
                    ($date->month === $startDate->month && $date->day >= $startDate->day) ||
                    $date->month < $endDate->month ||
                    ($date->month === $endDate->month && $date->day <= $endDate->day)) {
                    return true;
                }
            } else {
                // Normal date range within same year
                if ($date->gte($checkStart) && $date->lte($checkEnd)) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Get the holiday information for a given date
     *
     * @param string|Carbon $date The date to check
     * @return Holiday|null The holiday if found, null otherwise
     */
    public function getHoliday($date): ?Holiday
    {
        // Convert to Carbon instance if string is provided
        if (!$date instanceof Carbon) {
            try {
                $date = Carbon::parse($date);
            } catch (\Exception $e) {
                Log::error('Invalid date format provided to getHoliday', [
                    'date' => $date,
                    'error' => $e->getMessage()
                ]);
                return null;
            }
        }

        // Check non-recurring holidays first
        $nonRecurringHoliday = Holiday::where('recurring', false)
            ->where(function ($query) use ($date) {
                $query->whereDate('start_date', '<=', $date)
                    ->whereDate('end_date', '>=', $date);
            })
            ->first();

        if ($nonRecurringHoliday) {
            return $nonRecurringHoliday;
        }

        // Check recurring holidays
        $recurringHolidays = Holiday::where('recurring', true)->get();

        foreach ($recurringHolidays as $holiday) {
            $startDate = Carbon::parse($holiday->start_date);
            $endDate = Carbon::parse($holiday->end_date);

            // Create date objects for comparison using the current year
            $checkStart = Carbon::create($date->year, $startDate->month, $startDate->day);
            $checkEnd = Carbon::create($date->year, $endDate->month, $endDate->day);

            // Handle holidays that span across year boundary (e.g., Dec 25 - Jan 5)
            if ($startDate->month > $endDate->month ||
                ($startDate->month === $endDate->month && $startDate->day > $endDate->day)) {
                // Holiday spans across year boundary
                // Check if date is after start_date or before end_date
                if ($date->month > $startDate->month ||
                    ($date->month === $startDate->month && $date->day >= $startDate->day) ||
                    $date->month < $endDate->month ||
                    ($date->month === $endDate->month && $date->day <= $endDate->day)) {
                    return $holiday;
                }
            } else {
                // Normal date range within same year
                if ($date->gte($checkStart) && $date->lte($checkEnd)) {
                    return $holiday;
                }
            }
        }

        return null;
    }

    /**
     * Get leave minutes for an employee on a specific date from approved leave requests
     *
     * @param Employee $employee The employee model
     * @param Carbon $date The date to check
     * @return int Total leave minutes for the employee on that date (0 if no leave)
     * @throws Exception If employee or date is invalid
     */
    private function getLeaveMinutes(Employee $employee, Carbon $date): int
    {
        try {
            // Validate employee
            if (!$employee || !$employee->id) {
                throw new Exception('Invalid employee provided to getLeaveMinutes');
            }

            // Validate date
            if (!$date || !$date instanceof Carbon) {
                throw new Exception('Invalid date provided to getLeaveMinutes');
            }

            // Normalize date to start of day
            $date = $date->copy()->startOfDay();

            // Find approved leave requests that cover this date
            $leaves = LeaveRequest::approved()
                ->where('employee_id', $employee->id)
                ->whereDate('start_date', '<=', $date)
                ->whereDate('end_date', '>=', $date)
                ->get();

            if ($leaves->isEmpty()) {
                return 0;
            }

            return $leaves->sum(function ($leave) use ($employee, $date) {
                try {
                    // Check if start_time and end_time have values (partial day leave)
                    if ($leave->start_time && $leave->end_time) {
                        $startTime = Carbon::parse($leave->start_time);
                        $endTime = Carbon::parse($leave->end_time);
                        // Calculate difference from start to end (always positive)
                        return abs($startTime->diffInMinutes($endTime));
                    }

                    // Full day leave - use employee's required minutes per day
                    return $employee->required_minutes_per_day;
                } catch (\Exception $e) {
                    Log::error('Error calculating leave minutes for leave request', [
                        'leave_request_id' => $leave->id,
                        'employee_id' => $employee->id,
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString()
                    ]);
                    // Return default full day minutes on error
                    return 480; // 8 hours default
                }
            });
        } catch (Exception $e) {
            Log::error('Error in getLeaveMinutes', [
                'employee_id' => $employee->id ?? null,
                'date' => $date ? $date->toDateString() : null,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    /**
     * Resolve attendance status based on worked minutes and leave minutes
     *
     * @param int $worked Worked minutes
     * @param int $leave Leave minutes
     * @return string Status: 'partial', 'leave', 'present', or 'absent'
     */
    private function resolveStatus(int $worked, int $leave): string
    {
        if ($leave > 0 && $worked > 0) {
            return 'partial';
        }
        if ($leave > 0) {
            return 'leave';
        }
        if ($worked > 0) {
            return 'present';
        }

        return 'absent';
    }

    /**
     * Calculate worked hours for a specific employee from attendance events
     *
     * @param Employee|string $employee Employee model or email string
     * @param string|Carbon|null $startDate Start date (optional, defaults to today)
     * @param string|Carbon|null $endDate End date (optional, defaults to startDate if provided, or today)
     * @return array Returns array with 'minutes', 'hours', and 'formatted' keys
     * @throws Exception If employee or date is invalid
     */
    public function calculateWorkedHours($employee, $startDate = null, $endDate = null): array
    {
        try {
            // Resolve employee email
            $email = null;
            if ($employee instanceof Employee) {
                if (!$employee->email) {
                    throw new Exception('Employee does not have an email address');
                }
                $email = $employee->email;
            } elseif (is_string($employee)) {
                $email = $employee;
            } else {
                throw new Exception('Invalid employee parameter. Expected Employee model or email string.');
            }

            // Parse dates
            if ($startDate === null) {
                $startDate = Carbon::today();
            } elseif (!$startDate instanceof Carbon) {
                try {
                    $startDate = Carbon::parse($startDate)->startOfDay();
                } catch (\Exception $e) {
                    throw new Exception('Invalid start date format: ' . $e->getMessage());
                }
            } else {
                $startDate = $startDate->copy()->startOfDay();
            }

            if ($endDate === null) {
                $endDate = $startDate->copy()->endOfDay();
            } elseif (!$endDate instanceof Carbon) {
                try {
                    $endDate = Carbon::parse($endDate)->endOfDay();
                } catch (\Exception $e) {
                    throw new Exception('Invalid end date format: ' . $e->getMessage());
                }
            } else {
                $endDate = $endDate->copy()->endOfDay();
            }

            // Ensure end date is after start date
            if ($endDate->lt($startDate)) {
                throw new Exception('End date must be after or equal to start date');
            }

            // Fetch all attendance events for the employee in the date range
            // Use distinct at database level and collection level to avoid duplicate records
            $events = AttendanceEvent::where('email', $email)
                ->whereDate('occurred_at', '>=', $startDate->toDateString())
                ->whereDate('occurred_at', '<=', $endDate->toDateString())
                ->distinct() // Database-level distinct
                ->orderBy('occurred_at', 'asc')
                ->get()
                ->unique('id') // Collection-level unique by ID (removes any duplicates)
                ->values(); // Re-index the collection

            // Filter events that are actually within the datetime range (handles time component)
            $events = $events->filter(function ($event) use ($startDate, $endDate) {
                $eventTime = Carbon::parse($event->occurred_at);
                return $eventTime->gte($startDate) && $eventTime->lte($endDate);
            })->values(); // Re-index the collection

            if ($events->isEmpty()) {
                return [
                    'minutes' => 0,
                    'hours' => 0,
                    'formatted' => '0:00',
                    'days' => [],
                ];
            }

            // Group events by date
            $eventsByDate = $events->groupBy(function ($event) {
                return Carbon::parse($event->occurred_at)->format('Y-m-d');
            });


            $totalMinutes = 0;
            $days = [];

            // Process each day
            foreach ($eventsByDate as $date => $dayEvents) {
                // Ensure unique events by ID within each day
                $dayEvents = $dayEvents->unique('id')->values();

                $clockIns = $dayEvents->where('type', 'clock_in')->sortBy('occurred_at');
                $clockOuts = $dayEvents->where('type', 'clock_out')->sortBy('occurred_at');

                $dayMinutes = 0;
                $pairs = [];

                // Match clock_in with clock_out pairs
                foreach ($clockIns as $clockIn) {
                    $clockInTime = Carbon::parse($clockIn->occurred_at);

                    // Find the next clock_out after this clock_in
                    $clockOut = $clockOuts->first(function ($out) use ($clockInTime) {
                        return Carbon::parse($out->occurred_at)->gt($clockInTime);
                    });

                    if ($clockOut) {
                        $clockOutTime = Carbon::parse($clockOut->occurred_at);
                        // Ensure we calculate from earlier time to later time (always positive)
                        if ($clockOutTime->gte($clockInTime)) {
                            $minutes = $clockInTime->diffInMinutes($clockOutTime);
                        } else {
                            // If clock_out is before clock_in (data error), skip this pair
                            Log::warning('Clock out time is before clock in time', [
                                'email' => $email,
                                'date' => $date,
                                'clock_in_time' => $clockInTime->format('Y-m-d H:i:s'),
                                'clock_out_time' => $clockOutTime->format('Y-m-d H:i:s'),
                            ]);
                            continue; // Skip this invalid pair
                        }
                        $dayMinutes += $minutes;


                        $pairs[] = [
                            'clock_in' => $clockInTime->format('H:i:s'),
                            'clock_out' => $clockOutTime->format('H:i:s'),
                            'minutes' => $minutes,
                        ];


                        // Remove the used clock_out from collection
                        $clockOuts = $clockOuts->reject(function ($out) use ($clockOut) {
                            return $out->id === $clockOut->id;
                        });
                    } else {
                        // Clock in without clock out - log warning but don't count
                        Log::warning('Clock in without matching clock out', [
                            'email' => $email,
                            'date' => $date,
                            'clock_in_time' => $clockInTime->format('Y-m-d H:i:s'),
                        ]);
                    }
                }

                // Only add to total if we have positive minutes worked
                if ($dayMinutes > 0) {
                    $totalMinutes += $dayMinutes;
                    $days[$date] = [
                        'minutes' => $dayMinutes,
                        'hours' => round($dayMinutes / 60, 2),
                        'formatted' => $this->formatMinutes($dayMinutes),
                        'pairs' => $pairs,
                    ];
                } elseif ($dayMinutes < 0) {
                    // Log warning if we somehow got negative minutes (shouldn't happen with the fix above)
                    Log::warning('Negative day minutes calculated', [
                        'email' => $email,
                        'date' => $date,
                        'day_minutes' => $dayMinutes,
                        'pairs_count' => count($pairs),
                    ]);
                }
            }
            return [
                'minutes' => $totalMinutes,
                'hours' => round($totalMinutes / 60, 2),
                'formatted' => $this->formatMinutes($totalMinutes),
                'days' => $days,
            ];
        } catch (Exception $e) {
            Log::error('Error calculating worked hours', [
                'employee' => is_string($employee) ? $employee : ($employee->email ?? 'unknown'),
                'start_date' => $startDate ? ($startDate instanceof Carbon ? $startDate->toDateString() : $startDate) : null,
                'end_date' => $endDate ? ($endDate instanceof Carbon ? $endDate->toDateString() : $endDate) : null,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    /**
     * Format minutes into hours:minutes format
     *
     * @param int $minutes Total minutes
     * @return string Formatted string like "8:30" (8 hours 30 minutes)
     */
    private function formatMinutes(int $minutes): string
    {
        $hours = floor($minutes / 60);
        $mins = $minutes % 60;
        return sprintf('%d:%02d', $hours, $mins);
    }

    /**
     * Get worked minutes for an employee on a specific date from attendance events
     *
     * @param Employee $employee The employee model
     * @param Carbon $date The date to check
     * @return int Total worked minutes for the employee on that date (0 if no attendance)
     * @throws Exception If employee or date is invalid
     */
    private function getWorkedMinutes(Employee $employee, Carbon $date): int
    {
        try {
            // Validate employee
            if (!$employee || !$employee->id) {
                throw new Exception('Invalid employee provided to getWorkedMinutes');
            }

            // Validate date
            if (!$date || !$date instanceof Carbon) {
                throw new Exception('Invalid date provided to getWorkedMinutes');
            }

            // If employee doesn't have email, return 0 (no attendance events possible)
            if (!$employee->email) {
                return 0;
            }

            // Use calculateWorkedHours for a single date
            $startOfDay = $date->copy()->startOfDay();
            $endOfDay = $date->copy()->endOfDay();
            $result = $this->calculateWorkedHours($employee, $startOfDay, $endOfDay);

            // Return minutes for the specific date if available, otherwise 0
            $dateString = $date->format('Y-m-d');

            // Check if we have data for this date
            if (isset($result['days'][$dateString])) {
                return (int) $result['days'][$dateString]['minutes'];
            }

            // Also check if we have total minutes but no days breakdown (shouldn't happen, but just in case)
            // If the date range is exactly one day and we have minutes, return them
            if ($startOfDay->isSameDay($endOfDay) && $result['minutes'] > 0) {
                return (int) $result['minutes'];
            }

            // If no events for this date, return 0
            return 0;
        } catch (Exception $e) {
            Log::error('Error in getWorkedMinutes', [
                'employee_id' => $employee->id ?? null,
                'date' => $date ? $date->toDateString() : null,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            // Return 0 instead of throwing to allow attendance resolution to continue
            return 0;
        }
    }


}

