<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\AssignmentType;
use App\Models\LeaveType;
use App\Models\LeaveTypeRule;

class TestPivotRelationships extends Command
{
    protected $signature = 'test:pivot';
    protected $description = 'Test pivot table relationships between Assignment Types and Leave Types';

    public function handle()
    {
        $this->info('🔧 Creating Assignment Types...');

        $permanent = AssignmentType::create([
            'name' => 'موظف رسمي - Permanent Employee',
            'code' => 'PERM',
            'has_insurance' => true,
            'can_get_promoted' => true,
            'is_compensated' => true,
            'is_active' => true,
        ]);

        $contract = AssignmentType::create([
            'name' => 'متعاقد - Contractor',
            'code' => 'CONT',
            'has_insurance' => false,
            'can_get_promoted' => false,
            'is_compensated' => true,
            'is_active' => true,
        ]);

        $temporary = AssignmentType::create([
            'name' => 'موظف مؤقت - Temporary',
            'code' => 'TEMP',
            'has_insurance' => true,
            'can_get_promoted' => false,
            'is_compensated' => false,
            'is_active' => true,
        ]);

        $this->info('✅ Created 3 Assignment Types');

        $this->newLine();
        $this->info('🏖️ Creating Leave Types...');

        $annualLeave = LeaveType::create([
            'name' => 'Annual Leave',
            'name_ar' => 'إجازة سنوية',
            'requires_approval' => true,
            'requires_document' => false,
            'paid' => true,
            'affects_balance' => true,
            'annual_quota_days' => 21,
            'gender_restriction' => 'all',
            'carry_forward' => true,
            'max_carry_days' => 5,
        ]);

        $sickLeave = LeaveType::create([
            'name' => 'Sick Leave',
            'name_ar' => 'إجازة مرضية',
            'requires_approval' => true,
            'requires_document' => true,
            'paid' => true,
            'affects_balance' => true,
            'annual_quota_days' => 15,
            'gender_restriction' => 'all',
            'carry_forward' => false,
            'max_carry_days' => 0,
        ]);

        $maternityLeave = LeaveType::create([
            'name' => 'Maternity Leave',
            'name_ar' => 'إجازة أمومة',
            'requires_approval' => true,
            'requires_document' => true,
            'paid' => true,
            'affects_balance' => false,
            'annual_quota_days' => 90,
            'gender_restriction' => 'female',
            'carry_forward' => false,
            'max_carry_days' => 0,
        ]);

        $this->info('✅ Created 3 Leave Types');

        $this->newLine();
        $this->info('📋 Creating Leave Type Rules (Pivot Records)...');

        // Annual Leave Rules (with age intervals)
        LeaveTypeRule::create([
            'leave_type_id' => $annualLeave->id,
            'assignment_type_id' => $permanent->id,
            'min_years_service' => 0,
            'max_years_service' => 5,
            'min_age' => null,
            'max_age' => null,
            'annual_quota_days' => 15,
            'paid_ratio' => 1.00,
        ]);

        LeaveTypeRule::create([
            'leave_type_id' => $annualLeave->id,
            'assignment_type_id' => $permanent->id,
            'min_years_service' => 5,
            'max_years_service' => 10,
            'min_age' => null,
            'max_age' => null,
            'annual_quota_days' => 21,
            'paid_ratio' => 1.00,
        ]);

        LeaveTypeRule::create([
            'leave_type_id' => $annualLeave->id,
            'assignment_type_id' => $permanent->id,
            'min_years_service' => 10,
            'max_years_service' => null,
            'min_age' => null,
            'max_age' => null,
            'annual_quota_days' => 30,
            'paid_ratio' => 1.00,
        ]);

        LeaveTypeRule::create([
            'leave_type_id' => $annualLeave->id,
            'assignment_type_id' => $contract->id,
            'min_years_service' => 0,
            'max_years_service' => null,
            'min_age' => null,
            'max_age' => null,
            'annual_quota_days' => 0,
            'paid_ratio' => 0.00,
        ]);

        // Sick Leave Rules
        LeaveTypeRule::create([
            'leave_type_id' => $sickLeave->id,
            'assignment_type_id' => $permanent->id,
            'min_years_service' => 0,
            'max_years_service' => null,
            'min_age' => null,
            'max_age' => null,
            'annual_quota_days' => 15,
            'paid_ratio' => 1.00,
        ]);

        LeaveTypeRule::create([
            'leave_type_id' => $sickLeave->id,
            'assignment_type_id' => $temporary->id,
            'min_years_service' => 0,
            'max_years_service' => null,
            'min_age' => null,
            'max_age' => null,
            'annual_quota_days' => 7,
            'paid_ratio' => 0.50,
        ]);

        // Maternity Leave Rules (with age restriction)
        LeaveTypeRule::create([
            'leave_type_id' => $maternityLeave->id,
            'assignment_type_id' => $permanent->id,
            'min_years_service' => 0,
            'max_years_service' => null,
            'min_age' => 20,
            'max_age' => 45,
            'annual_quota_days' => 90,
            'paid_ratio' => 1.00,
        ]);

        LeaveTypeRule::create([
            'leave_type_id' => $maternityLeave->id,
            'assignment_type_id' => $temporary->id,
            'min_years_service' => 0,
            'max_years_service' => null,
            'min_age' => 20,
            'max_age' => 45,
            'annual_quota_days' => 45,
            'paid_ratio' => 0.50,
        ]);

        $this->info('✅ Created 8 Leave Type Rules');

        $this->newLine();
        $this->info('🔗 Testing Relationships...');

        // Test: Get all assignment types for Annual Leave
        $this->newLine();
        $this->info('📊 Assignment Types for "Annual Leave":');
        $assignmentTypesForAnnual = $annualLeave->assignmentTypes;
        foreach ($assignmentTypesForAnnual as $at) {
            $maxYears = $at->pivot->max_years_service ?? '∞';
            $this->line("  - {$at->name}");
            $this->line("    Pivot: {$at->pivot->min_years_service}-{$maxYears} years, {$at->pivot->annual_quota_days} days, {$at->pivot->paid_ratio} ratio");
        }

        // Test: Get all leave types for Permanent Employee
        $this->newLine();
        $this->info('📊 Leave Types for "Permanent Employee":');
        $leaveTypesForPermanent = $permanent->leaveTypes;
        foreach ($leaveTypesForPermanent as $lt) {
            $this->line("  - {$lt->name_ar}");
        }

        // Test: Get rules for a specific leave type
        $this->newLine();
        $this->info('📊 All Rules for "Annual Leave":');
        $rulesForAnnual = $annualLeave->rules()->with(['assignmentType'])->get();
        foreach ($rulesForAnnual as $rule) {
            $maxYears = $rule->max_years_service ?? '∞';
            $this->line("  - {$rule->assignmentType->name}: {$rule->min_years_service}-{$maxYears} years = {$rule->annual_quota_days} days");
        }

        $this->newLine();
        $this->info('✅ All tests completed successfully!');

        return 0;
    }
}
