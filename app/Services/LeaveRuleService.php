<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\LeaveType;
use App\Models\LeaveTypeRule;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class LeaveRuleService
{
    /**
     * Get the applicable leave rule for an employee and leave type
     * Returns the rule with the highest annual_quota_days that matches the employee's criteria
     *
     * @param Employee $employee
     * @param LeaveType $leaveType
     * @return LeaveTypeRule|null
     */
    public function getApplicableRule(Employee $employee, LeaveType $leaveType): ?LeaveTypeRule
    {
        // Get all rules for this leave type
        $rules = LeaveTypeRule::where('leave_type_id', $leaveType->id)
            ->with('assignmentType')
            ->get();

        if ($rules->isEmpty()) {
            Log::info('No rules found for leave type', [
                'leave_type_id' => $leaveType->id,
                'employee_id' => $employee->id
            ]);
            return null;
        }

        // Calculate employee attributes
        $employeeAge = $this->calculateAge($employee->birth_date);
        $yearsOfService = $this->calculateYearsOfService($employee);
        $employeeAssignmentTypeId = $this->getEmployeeAssignmentTypeId($employee);

        Log::info('Employee attributes for rule matching', [
            'employee_id' => $employee->id,
            'leave_type_id' => $leaveType->id,
            'age' => $employeeAge,
            'years_of_service' => $yearsOfService,
            'assignment_type_id' => $employeeAssignmentTypeId,
            'total_rules' => $rules->count()
        ]);

        // Filter rules that apply to this employee
        $applicableRules = $rules->filter(function ($rule) use ($employeeAge, $yearsOfService, $employeeAssignmentTypeId) {
            return $this->ruleApplies($rule, $employeeAge, $yearsOfService, $employeeAssignmentTypeId);
        });

        if ($applicableRules->isEmpty()) {
            Log::warning('No applicable rules found', [
                'employee_id' => $employee->id,
                'leave_type_id' => $leaveType->id,
                'total_rules' => $rules->count()
            ]);
            return null;
        }

        // Return the rule with the highest annual_quota_days (prioritized)
        $selectedRule = $applicableRules->sortByDesc('annual_quota_days')->first();
        Log::info('Selected applicable rule', [
            'employee_id' => $employee->id,
            'leave_type_id' => $leaveType->id,
            'rule_id' => $selectedRule->id,
            'quota' => $selectedRule->annual_quota_days,
            'applicable_rules_count' => $applicableRules->count()
        ]);

        return $selectedRule;
    }

    /**
     * Check if a rule applies to an employee
     *
     * @param LeaveTypeRule $rule
     * @param int|null $employeeAge
     * @param float $yearsOfService
     * @param int|null $employeeAssignmentTypeId
     * @return bool
     */
    protected function ruleApplies(
        LeaveTypeRule $rule,
        ?int $employeeAge,
        float $yearsOfService,
        ?int $employeeAssignmentTypeId
    ): bool {
        // Check assignment type match
        // If rule has null assignment_type_id, it applies to all (skip this check)
        // Otherwise, check if employee's assignment type matches
        if ($rule->assignment_type_id !== null) {
            if ($employeeAssignmentTypeId !== $rule->assignment_type_id) {
                return false;
            }
        }

        // Check years of service range
        if ($yearsOfService < $rule->min_years_service) {
            return false;
        }

        if ($rule->max_years_service !== null && $yearsOfService > $rule->max_years_service) {
            return false;
        }

        // Check age range (if specified in rule)
        if ($rule->min_age !== null && ($employeeAge === null || $employeeAge < $rule->min_age)) {
            return false;
        }

        if ($rule->max_age !== null && ($employeeAge === null || $employeeAge > $rule->max_age)) {
            return false;
        }

        return true;
    }

    /**
     * Calculate employee's age
     *
     * @param string|null $birthDate
     * @return int|null
     */
    protected function calculateAge(?string $birthDate): ?int
    {
        if (!$birthDate) {
            return null;
        }

        try {
            $birth = Carbon::parse($birthDate);
            return $birth->age;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Calculate employee's years of service
     * Uses hire_date if available, otherwise start_date
     *
     * @param Employee $employee
     * @return float
     */
    protected function calculateYearsOfService(Employee $employee): float
    {
        $startDate = $employee->hire_date ?? $employee->start_date;

        if (!$startDate) {
            return 0;
        }

        try {
            $start = Carbon::parse($startDate);
            $now = Carbon::now();

            // Calculate years with decimal precision
            return round($start->diffInDays($now) / 365.25, 2);
        } catch (\Exception $e) {
            return 0;
        }
    }

    /**
     * Get employee's current assignment type ID
     * Returns the primary current position's assignment_type_id, or null if not found
     *
     * @param Employee $employee
     * @return int|null
     */
    protected function getEmployeeAssignmentTypeId(Employee $employee): ?int
    {
        // Load positions if not already loaded
        if (!$employee->relationLoaded('positions')) {
            $employee->load('positions');
        }

        // Find primary current position
        $primaryPosition = $employee->positions
            ->where('is_current', true)
            ->where('is_primary', true)
            ->first();

        if ($primaryPosition) {
            return $primaryPosition->assignment_type_id;
        }

        // Fallback to any current position
        $currentPosition = $employee->positions
            ->where('is_current', true)
            ->first();

        return $currentPosition?->assignment_type_id;
    }

    /**
     * Get the calculated annual quota for an employee and leave type
     * Uses the applicable rule's quota, or 0 if no rule applies
     *
     * @param Employee $employee
     * @param LeaveType $leaveType
     * @return int
     */
    public function getAnnualQuota(Employee $employee, LeaveType $leaveType): int
    {
        // Get applicable rule for this employee and leave type
        $rule = $this->getApplicableRule($employee, $leaveType);

        if ($rule && $rule->annual_quota_days > 0) {
            Log::info('Using rule quota', [
                'employee_id' => $employee->id,
                'leave_type_id' => $leaveType->id,
                'rule_id' => $rule->id,
                'quota' => $rule->annual_quota_days
            ]);
            return $rule->annual_quota_days;
        }

        // No applicable rule or rule has 0 quota
        Log::info('No quota available (no applicable rule or rule quota is 0)', [
            'employee_id' => $employee->id,
            'leave_type_id' => $leaveType->id,
            'has_rule' => $rule !== null,
            'rule_quota' => $rule ? $rule->annual_quota_days : 0
        ]);
        return 0;
    }
}

