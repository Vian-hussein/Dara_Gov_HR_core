<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Department;
use App\Models\Office;
use App\Models\Position;
use App\Models\AssignmentType;
use App\Models\DepartmentType;
use App\Models\Employee;
use App\Models\Service;
use App\Models\ServiceRecord;
use App\Models\EmployeePerformance;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\AttendanceEvent;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        $admin = User::create([
            'name' => 'مدير النظام',
            'email' => 'admin@daraa.gov.sy',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
        ]);
        $departmentTypes = [
    ['name_ar' => 'مديرية', 'name_en' => 'Directorate', 'code' => 'DIR', 'hierarchy_level' => 1],
    ['name_ar' => 'دائرة', 'name_en' => 'Division', 'code' => 'DIV', 'hierarchy_level' => 2],
    ['name_ar' => 'شعبة', 'name_en' => 'Section', 'code' => 'SEC', 'hierarchy_level' => 3],
    ['name_ar' => 'مكتب', 'name_en' => 'Office', 'code' => 'OFF', 'hierarchy_level' => 4],
    ['name_ar' => 'وحدة', 'name_en' => 'Unit', 'code' => 'UNIT', 'hierarchy_level' => 5],
    ['name_ar' => 'قسم', 'name_en' => 'Department', 'code' => 'DEP', 'hierarchy_level' => 6],
];

foreach ($departmentTypes as $type) {
    DepartmentType::create($type);
}
$leaveTypes = [
    [
        'name' => 'Annual Leave',
        'name_ar' => 'إجازة سنوية',
        'requires_approval' => true,
        'requires_document' => false,
        'paid' => true,
        'affects_balance' => true,
        'gender_restriction' => 'all',
        'carry_forward' => true,
        'max_carry_days' => 7,
    ],

];

foreach ($leaveTypes as $type) {
    LeaveType::create($type);
}

$this->command->info('✅ Leave Types Seeded');




        // Create Departments (الأقسام)
         $departments = [
            Department::create(['name' => 'إدارة الموارد البشرية','code' => 'HR', 'description' => 'إدارة شؤون الموظفين والتوظيف',"department_type_id"=>1]),
            Department::create(['name' => 'الشؤون الإدارية', 'code' => 'ADM', 'description' => 'إدارة الشؤون الإدارية والخدمات',"department_type_id"=>1]),
            Department::create(['name' => 'الشؤون المالية', 'code' => 'FIN', 'description' => 'إدارة الشؤون المالية والمحاسبية',"department_type_id"=>1]),
            Department::create(['name' => 'تكنولوجيا المعلومات', 'code' => 'IT', 'description' => 'إدارة الأنظمة والبرمجيات',"department_type_id"=>1]),
        ];
        // Create Offices (المكاتب)
        $offices = [
            Office::create(['department_id' => $departments[0]->id, 'name' => 'مكتب التوظيف', 'location' => 'درعا - الشارع الرئيسي']),
            Office::create(['department_id' => $departments[1]->id, 'name' => 'مكتب الخدمات', 'location' => 'درعا - حي الصنمين']),
            Office::create(['department_id' => $departments[2]->id, 'name' => 'مكتب المحاسبة', 'location' => 'درعا - المدينة القديمة']),
            Office::create(['department_id' => $departments[3]->id, 'name' => 'مكتب تقنية المعلومات', 'location' => 'درعا - حي البلد']),
        ];

        // Create Positions (المناصب)
        $positions = [
            Position::create(['department_id' => $departments[0]->id, 'name' => 'مدير إدارة', 'description' => 'إدارة القسم والإشراف على الموظفين']),
            Position::create(['department_id' => $departments[1]->id, 'name' => 'موظف إداري', 'description' => 'تنفيذ المهام الإدارية اليومية']),
            Position::create(['department_id' => $departments[2]->id, 'name' => 'محاسب', 'description' => 'إدارة الحسابات المالية']),
            Position::create(['department_id' => $departments[3]->id, 'name' => 'مبرمج', 'description' => 'تطوير وصيانة الأنظمة البرمجية']),
            Position::create(['department_id' => $departments[1]->id, 'name' => 'موظف خدمات', 'description' => 'تقديم الخدمات للمواطنين']),
        ];

        // Create Assignment Types (أنواع التعيين)
        $assignmentTypes = [
            AssignmentType::create(['name' => 'دائم' , 'code' => 'PERMANENT']),
            AssignmentType::create(['name' => 'مؤقت' , 'code' => 'TEMPORARY']),
            AssignmentType::create(['name' => 'عقد' , 'code' => 'CONTRACT']),
        ];

        // Syrian Names from Daraa
        $syrianNames = [
            ['first' => 'محمد', 'middle' => 'أحمد', 'mother' => 'فاطمة', 'last' => 'الحريري', 'gender' => 'male'],
            ['first' => 'فاطمة', 'middle' => 'علي', 'mother' => 'زينب', 'last' => 'الزعبي', 'gender' => 'female'],
            ['first' => 'أحمد', 'middle' => 'خالد', 'mother' => 'سعاد', 'last' => 'المصري', 'gender' => 'male'],
            ['first' => 'سارة', 'middle' => 'محمود', 'mother' => 'نور', 'last' => 'الحوراني', 'gender' => 'female'],
            ['first' => 'خالد', 'middle' => 'عمر', 'mother' => 'ليلى', 'last' => 'البدوي', 'gender' => 'male'],
            ['first' => 'نور', 'middle' => 'حسن', 'mother' => 'أمينة', 'last' => 'النعيمي', 'gender' => 'female'],
            ['first' => 'عمر', 'middle' => 'يوسف', 'mother' => 'رانيا', 'last' => 'الشامي', 'gender' => 'male'],
            ['first' => 'ريم', 'middle' => 'سعيد', 'mother' => 'هدى', 'last' => 'الجولاني', 'gender' => 'female'],
            ['first' => 'يوسف', 'middle' => 'ماجد', 'mother' => 'سلمى', 'last' => 'الدرعاوي', 'gender' => 'male'],
            ['first' => 'لينا', 'middle' => 'رامي', 'mother' => 'ياسمين', 'last' => 'الحموي', 'gender' => 'female'],
        ];

        // Create 10 Employees
        $employees = [];
        foreach ($syrianNames as $index => $nameData) {
            $employee = Employee::create([
                'first_name' => $nameData['first'],
                'middle_name' => $nameData['middle'],
                'mother_name' => $nameData['mother'],
                'last_name' => $nameData['last'],
                'national_id' => '0' . str_pad($index + 1, 10, '0', STR_PAD_LEFT),
                'personal_id' => 'SY' . str_pad($index + 1, 8, '0', STR_PAD_LEFT),
                'email' => strtolower($nameData['first']) . '.' . strtolower($nameData['last']) . '@daraa.gov.sy',
                'phone' => '+963-9' . rand(40, 99) . '-' . rand(100000, 999999),
                'birth_date' => now()->subYears(rand(25, 50))->format('Y-m-d'),
                'place_of_birth' => 'درعا',
                'civil_registry_place' => 'سجل مدني درعا',
                'civil_registry_number' => 'DR' . str_pad($index + 1, 6, '0', STR_PAD_LEFT),
                'gender' => $nameData['gender'],
                'hire_date' => now()->subYears(rand(1, 10))->format('Y-m-d'),
                'start_date' => now()->subYears(rand(1, 10))->format('Y-m-d'),
                'status' => $index < 8 ? 'active' : ['inactive', 'on_leave'][array_rand(['inactive', 'on_leave'])],
            ]);
            $employees[] = $employee;
        }

        // ===============================
// ✅ Leave Requests Seeding
// ===============================
$leaveTypesModels = LeaveType::all();
$admins = \App\Models\User::all();

foreach ($employees as $employee) {

    for ($i = 0; $i < rand(1,3); $i++) {

        $start = now()->subDays(rand(5, 30));
        $end = (clone $start)->addDays(rand(1, 10));

        $status = ['pending','approved','rejected','cancelled'][rand(0,3)];

        LeaveRequest::create([
            'employee_id' => $employee->id,
            'leave_type_id' => $leaveTypesModels->random()->id,
            'start_date' => $start,
            'end_date' => $end,
            'days_count' => $start->diffInDays($end) + 1,
            'reason' => 'طلب إجازة شخصية',
            'document_path' => null,
            'status' => $status,
            'approved_by' => $status === 'approved' ? $admins->random()->id : null,
            'approved_at' => $status === 'approved' ? now() : null,
            'attachment' => null,
        ]);
    }
}

$this->command->info('✅ Leave Requests Seeded');

        // ===============================
        // ✅ Attendance Events Seeding
        // ===============================
        $sources = ['mobile', 'web', 'device'];
        $deviceIds = ['BIO-001', 'BIO-002', 'TABLET-001', 'TABLET-002', 'DESKTOP-001'];
        $ipAddresses = ['192.168.1.100', '192.168.1.101', '192.168.1.102', '10.0.0.50', '10.0.0.51'];

        // Generate attendance events for the last 30 days for active employees
        $activeEmployees = array_filter($employees, function($emp) {
            return $emp->status === 'active';
        });

        foreach ($activeEmployees as $employee) {
            // Skip if employee doesn't have an email
            if (!$employee->email) {
                continue;
            }

            // Generate events for the last 30 days (only weekdays)
            for ($day = 0; $day < 30; $day++) {
                $date = now()->subDays($day);

                // Skip weekends (Saturday = 6, Sunday = 0)
                if ($date->dayOfWeek === 0 || $date->dayOfWeek === 6) {
                    continue;
                }

                // Randomly skip some days (10% chance of absence)
                if (rand(1, 100) <= 10) {
                    continue;
                }

                // Generate clock_in time (between 7:00 AM and 9:00 AM)
                $clockInHour = rand(7, 9);
                $clockInMinute = rand(0, 59);
                $clockInTime = $date->copy()->setTime($clockInHour, $clockInMinute, rand(0, 59));

                // Generate clock_out time (between 2:00 PM and 5:00 PM, at least 4 hours after clock_in)
                $clockOutHour = rand(14, 17);
                $clockOutMinute = rand(0, 59);
                $clockOutTime = $date->copy()->setTime($clockOutHour, $clockOutMinute, rand(0, 59));

                // Ensure clock_out is after clock_in
                if ($clockOutTime->lte($clockInTime)) {
                    $clockOutTime = $clockInTime->copy()->addHours(rand(4, 8));
                }

                $source = $sources[array_rand($sources)];
                $deviceId = $source === 'device' ? $deviceIds[array_rand($deviceIds)] : null;
                $ipAddress = $source === 'web' ? $ipAddresses[array_rand($ipAddresses)] : null;

                // Create clock_in event
                AttendanceEvent::create([
                    'email' => $employee->email,
                    'type' => 'clock_in',
                    'occurred_at' => $clockInTime,
                    'source' => $source,
                    'device_id' => $deviceId,
                    'ip_address' => $ipAddress,
                    'is_manual' => rand(1, 100) <= 5, // 5% chance of manual entry
                    'created_by' => rand(1, 100) <= 5 ? $admin->id : null,
                ]);

                // Create clock_out event
                AttendanceEvent::create([
                    'email' => $employee->email,
                    'type' => 'clock_out',
                    'occurred_at' => $clockOutTime,
                    'source' => $source,
                    'device_id' => $deviceId,
                    'ip_address' => $ipAddress,
                    'is_manual' => rand(1, 100) <= 5, // 5% chance of manual entry
                    'created_by' => rand(1, 100) <= 5 ? $admin->id : null,
                ]);
            }
        }

        $this->command->info('✅ Attendance Events Seeded');

        // Create Services (الخدمات)
        $services = [
            Service::create([
                'department_id' => $departments[0]->id,
                'office_id' => $offices[0]->id,
                'code' => 'HR-001',
                'name' => 'إصدار شهادة عمل',
                'description' => 'إصدار شهادة عمل للموظفين',
                'requirements' => 'الهوية الشخصية، طلب خطي',
                'processing_time' => '2-3 أيام عمل',
                'fee' => 500,
                'is_active' => true,
                'created_by' => $admin->id,
            ]),
            Service::create([
                'department_id' => $departments[1]->id,
                'office_id' => $offices[1]->id,
                'code' => 'ADM-001',
                'name' => 'طلب إجازة',
                'description' => 'تقديم طلب إجازة رسمية',
                'requirements' => 'نموذج طلب إجازة معبأ',
                'processing_time' => '1-2 يوم عمل',
                'fee' => 0,
                'is_active' => true,
                'created_by' => $admin->id,
            ]),
            Service::create([
                'department_id' => $departments[2]->id,
                'office_id' => $offices[2]->id,
                'code' => 'FIN-001',
                'name' => 'استعلام عن الراتب',
                'description' => 'الاستعلام عن تفاصيل الراتب والبدلات',
                'requirements' => 'الرقم الوظيفي',
                'processing_time' => 'فوري',
                'fee' => 0,
                'is_active' => true,
                'created_by' => $admin->id,
            ]),
        ];

        // Create Service Records
        foreach ($services as $service) {
            for ($i = 0; $i < 3; $i++) {
                $requestDate = now()->subDays(rand(1, 30));
                $status = ['pending', 'in_progress', 'completed'][array_rand(['pending', 'in_progress', 'completed'])];

                ServiceRecord::create([
                    'service_id' => $service->id,
                    'office_id' => $service->office_id,
                    'employee_id' => $employees[array_rand($employees)]->id,
                    'client_name' => $syrianNames[array_rand($syrianNames)]['first'] . ' ' . $syrianNames[array_rand($syrianNames)]['last'],
                    'request_date' => $requestDate->format('Y-m-d'),
                    'completion_date' => $status === 'completed' ? $requestDate->addDays(rand(1, 5))->format('Y-m-d') : null,
                    'status' => $status,
                    'processing_time_days' => $status === 'completed' ? rand(1, 5) : null,
                    'feedback_score' => $status === 'completed' ? rand(3, 5) : null,
                    'notes' => 'تم إنجاز الخدمة بشكل ممتاز',
                ]);
            }
        }

        // Create Employee Performance Records (last 3 months)
        foreach ($employees as $employee) {
            for ($month = 0; $month < 3; $month++) {
                $monthDate = now()->subMonths($month);
                EmployeePerformance::create([
                    'employee_id' => $employee->id,
                    'month' => $monthDate->format('Y-m'),
                    'total_services_completed' => rand(5, 20),
                    'average_completion_time' => rand(2, 5) + (rand(0, 99) / 100),
                    'average_feedback_score' => rand(35, 50) / 10,
                    'bonus_earned' => rand(0, 50000),
                    'remarks' => 'أداء جيد خلال الشهر',
                ]);
            }
        }

        $this->command->info('✅ تم إنشاء البيانات بنجاح!');
        $this->command->info('📊 الإحصائيات:');
        $this->command->info('   - المستخدمين: 1');
        $this->command->info('   - الأقسام: ' . count($departments));
        $this->command->info('   - المكاتب: ' . count($offices));
        $this->command->info('   - المناصب: ' . count($positions));
        $this->command->info('   - الموظفين: ' . count($employees));
        $this->command->info('   - الخدمات: ' . count($services));
        $this->command->info('   - سجلات الخدمات: ' . (count($services) * 3));
        $this->command->info('   - سجلات الأداء: ' . (count($employees) * 3));
        $this->command->info('   - أحداث الحضور: ' . AttendanceEvent::count());
        $this->command->info('');
        $this->command->info('🔐 بيانات تسجيل الدخول:');
        $this->command->info('   البريد: admin@daraa.gov.sy');
        $this->command->info('   كلمة المرور: password');
    }
}
