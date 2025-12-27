# Models and Relationships Documentation

This document provides a comprehensive overview of all models in the HR Management System and their relationships.

## Table of Contents
1. [Core HR Models](#core-hr-models)
2. [Employee Related Models](#employee-related-models)
3. [Classification & Compensation Models](#classification--compensation-models)
4. [Service Management Models](#service-management-models)
5. [Leave Management Models](#leave-management-models)
6. [Lookup Tables](#lookup-tables)
7. [Pivot Tables](#pivot-tables)

---

## Core HR Models

### 1. Employee
**File**: `app/Models/Employee.php`  
**Table**: `employees`  
**Soft Deletes**: Yes

**Fillable Fields**:
- department_id, manager_id
- first_name, middle_name, mother_name, last_name
- national_id, personal_id, email, phone
- birth_date, insurance_number
- place_of_birth, civil_registry_place, civil_registry_number
- gender, hire_date, start_date, status

**Relationships**:
- `department()` - BelongsTo Department
- `manager()` - BelongsTo Employee (self-referencing)
- `subordinates()` - HasMany Employee (employees managed by this)
- `occupations()` - HasMany Occupation
- `bankAccounts()` - HasMany BankAccount
- `addresses()` - HasMany Address
- `contacts()` - HasMany Contact
- `spouses()` - HasMany Spouse
- `trainingCourses()` - HasMany TrainingCourse
- `serviceRecords()` - HasMany ServiceRecord
- `performanceRecords()` - HasMany EmployeePerformance
- `ratings()` - HasMany Rating (ratings received)
- `givenRatings()` - MorphMany Rating (ratings given as rater)
- `salaries()` - HasMany EmployeeSalary
- `careerEvents()` - HasMany CareerEvent
- `leaveBalances()` - HasMany EmployeeLeaveBalance
- `leaveRequests()` - HasMany LeaveRequest
- `attendances()` - HasMany Attendance
- `workSchedules()` - HasMany WorkSchedule

**Many-to-Many Relationships** (via pivot tables):
- `certificates()` - BelongsToMany Certificate
- `classifications()` - BelongsToMany Classification
- `languages()` - BelongsToMany Language
- `citizenships()` - BelongsToMany Citizenship
- `bonuses()` - BelongsToMany Bonus
- `changes()` - BelongsToMany Change
- `allowances()` - BelongsToMany Allowance
- `deductions()` - BelongsToMany Deduction

**Helper Methods**:
- `getFullNameAttribute()` - Returns full name
- `currentOccupation()` - Returns current active occupation

---

### 2. Department
**File**: `app/Models/Department.php`  
**Table**: `departments`

**Fillable Fields**:
- name, parent_id, description

**Relationships**:
- `parent()` - BelongsTo Department (self-referencing)
- `children()` - HasMany Department
- `employees()` - HasMany Employee
- `offices()` - HasMany Office
- `positions()` - HasMany Position
- `services()` - HasMany Service
- `changes()` - HasMany Change

---

### 3. Office
**File**: `app/Models/Office.php`  
**Table**: `offices`  
**Soft Deletes**: Yes

**Fillable Fields**:
- department_id, name, location

**Relationships**:
- `department()` - BelongsTo Department
- `occupations()` - HasMany Occupation
- `services()` - HasMany Service
- `serviceRecords()` - HasMany ServiceRecord

---

### 4. Position
**File**: `app/Models/Position.php`  
**Table**: `positions`  
**Soft Deletes**: Yes

**Fillable Fields**:
- department_id, name, description

**Relationships**:
- `department()` - BelongsTo Department
- `occupations()` - HasMany Occupation
- `changes()` - HasMany Change

---

### 5. Occupation
**File**: `app/Models/Occupation.php`  
**Table**: `occupations`  
**Soft Deletes**: Yes

**Fillable Fields**:
- employee_id, position_id, office_id, assignment_type_id
- is_main, start_date, end_date
- document_number, document_type, issuance_date, take_effect_date

**Relationships**:
- `employee()` - BelongsTo Employee
- `position()` - BelongsTo Position
- `office()` - BelongsTo Office
- `assignmentType()` - BelongsTo AssignmentType

**Helper Methods**:
- `isActive()` - Check if occupation is currently active

---

## Employee Related Models

### 6. BankAccount
**File**: `app/Models/BankAccount.php`  
**Table**: `bank_accounts`

**Fillable Fields**:
- employee_id, bank_name, account_number, iban, payment_method

**Relationships**:
- `employee()` - BelongsTo Employee

---

### 7. Address
**File**: `app/Models/Address.php`  
**Table**: `addresses`

**Fillable Fields**:
- employee_id, country, city, street, postal_code, additional_info, type

**Relationships**:
- `employee()` - BelongsTo Employee

---

### 8. Contact
**File**: `app/Models/Contact.php`  
**Table**: `contacts`

**Fillable Fields**:
- employee_id, type, name, phone, relationship

**Relationships**:
- `employee()` - BelongsTo Employee

---

### 9. Spouse
**File**: `app/Models/Spouse.php`  
**Table**: `spouses`  
**Soft Deletes**: Yes

**Fillable Fields**:
- employee_id, name, national_id, birth_date, marriage_date, occupation

**Relationships**:
- `employee()` - BelongsTo Employee
- `children()` - HasMany Child

---

### 10. Child
**File**: `app/Models/Child.php`  
**Table**: `children`  
**Soft Deletes**: Yes

**Fillable Fields**:
- spouse_id, name, national_id, birth_date, gender

**Relationships**:
- `spouse()` - BelongsTo Spouse

---

### 11. TrainingCourse
**File**: `app/Models/TrainingCourse.php`  
**Table**: `training_courses`

**Fillable Fields**:
- employee_id, title, institution, start_date, end_date

**Relationships**:
- `employee()` - BelongsTo Employee

---

## Classification & Compensation Models

### 12. Classification
**File**: `app/Models/Classification.php`  
**Table**: `classifications`  
**Soft Deletes**: Yes

**Fillable Fields**:
- name, base_salary, description

**Relationships**:
- `employees()` - BelongsToMany Employee (via classification_employee)
- `certificates()` - BelongsToMany Certificate (via certificate_classification)
- `changes()` - HasMany Change
- `salaries()` - HasMany EmployeeSalary
- `salaryScales()` - HasMany ClassificationSalaryScale

---

### 13. Level
**File**: `app/Models/Level.php`  
**Table**: `levels`

**Note**: Table structure needs to be defined in migration.

**Relationships**:
- `employeeSalaries()` - HasMany EmployeeSalary

---

### 14. EmployeeSalary
**File**: `app/Models/EmployeeSalary.php`  
**Table**: `employee_salaries`

**Note**: Table structure needs to be defined in migration.

**Relationships**:
- `employee()` - BelongsTo Employee
- `classification()` - BelongsTo Classification
- `level()` - BelongsTo Level

---

### 15. Allowance
**File**: `app/Models/Allowance.php`  
**Table**: `allowances`

**Note**: Table structure needs to be defined in migration.

**Relationships**:
- `employees()` - BelongsToMany Employee (via allowance_employee)

---

### 16. Deduction
**File**: `app/Models/Deduction.php`  
**Table**: `deductions`

**Note**: Table structure needs to be defined in migration.

**Relationships**:
- `employees()` - BelongsToMany Employee (via deduction_employee)

---

### 17. ClassificationSalaryScale
**File**: `app/Models/ClassificationSalaryScale.php`  
**Table**: `classification_salary_scales`

**Note**: Table structure needs to be defined in migration.

**Relationships**:
- `classification()` - BelongsTo Classification

---

### 18. Bonus
**File**: `app/Models/Bonus.php`  
**Table**: `bonuses`  
**Soft Deletes**: Yes

**Fillable Fields**:
- title, amount, explanation

**Relationships**:
- `employees()` - BelongsToMany Employee (via bonus_employee)

---

## Service Management Models

### 19. Service
**File**: `app/Models/Service.php`  
**Table**: `services`

**Fillable Fields**:
- department_id, office_id, code, name
- description, requirements, processing_time
- fee, is_active, created_by, updated_by

**Relationships**:
- `department()` - BelongsTo Department
- `office()` - BelongsTo Office
- `creator()` - BelongsTo User (created_by)
- `updater()` - BelongsTo User (updated_by)
- `serviceRecords()` - HasMany ServiceRecord
- `ratings()` - HasMany Rating

---

### 20. ServiceRecord
**File**: `app/Models/ServiceRecord.php`  
**Table**: `service_records`

**Fillable Fields**:
- service_id, office_id, employee_id, client_name
- request_date, completion_date, status
- processing_time_days, feedback_score, notes

**Relationships**:
- `service()` - BelongsTo Service
- `office()` - BelongsTo Office
- `employee()` - BelongsTo Employee
- `ratings()` - HasMany Rating

---

### 21. EmployeePerformance
**File**: `app/Models/EmployeePerformance.php`  
**Table**: `employee_performance`

**Fillable Fields**:
- employee_id, month
- total_services_completed, average_completion_time
- average_feedback_score, bonus_earned, remarks

**Relationships**:
- `employee()` - BelongsTo Employee

---

### 22. Rating
**File**: `app/Models/Rating.php`  
**Table**: `ratings`

**Fillable Fields**:
- rater_id, rater_type (polymorphic)
- employee_id, service_id, service_record_id
- rating, feedback

**Relationships**:
- `rater()` - MorphTo (polymorphic)
- `employee()` - BelongsTo Employee
- `service()` - BelongsTo Service
- `serviceRecord()` - BelongsTo ServiceRecord

---

## Leave Management Models

### 23. LeaveType
**File**: `app/Models/LeaveType.php`  
**Table**: `leave_types`

**Fillable Fields**:
- name, name_ar
- requires_approval, requires_document, paid
- affects_balance, annual_quota_days
- gender_restriction, carry_forward, max_carry_days

**Relationships**:
- `leaveBalances()` - HasMany EmployeeLeaveBalance
- `leaveRequests()` - HasMany LeaveRequest
- `rules()` - HasMany LeaveTypeRule

---

### 24. EmployeeLeaveBalance
**File**: `app/Models/EmployeeLeaveBalance.php`  
**Table**: `employee_leave_balances`

**Note**: Table structure needs to be defined in migration.

**Relationships**:
- `employee()` - BelongsTo Employee
- `leaveType()` - BelongsTo LeaveType

---

### 25. LeaveRequest
**File**: `app/Models/LeaveRequest.php`  
**Table**: `leave_requests`

**Note**: Table structure needs to be defined in migration.

**Relationships**:
- `employee()` - BelongsTo Employee
- `leaveType()` - BelongsTo LeaveType

---

### 26. LeaveTypeRule
**File**: `app/Models/LeaveTypeRule.php`  
**Table**: `leave_type_rules`

**Note**: Table structure needs to be defined in migration.

**Relationships**:
- `leaveType()` - BelongsTo LeaveType

---

### 27. Attendance
**File**: `app/Models/Attendance.php`  
**Table**: `attendances`

**Note**: Table structure needs to be defined in migration.

**Relationships**:
- `employee()` - BelongsTo Employee

---

### 28. WorkSchedule
**File**: `app/Models/WorkSchedule.php`  
**Table**: `work_schedules`

**Note**: Table structure needs to be defined in migration.

**Relationships**:
- `employee()` - BelongsTo Employee

---

### 29. Holiday
**File**: `app/Models/Holiday.php`  
**Table**: `holidays`

**Note**: Table structure needs to be defined in migration.

---

## Lookup Tables

### 30. Certificate
**File**: `app/Models/Certificate.php`  
**Table**: `certificates`  
**Soft Deletes**: Yes

**Fillable Fields**:
- name, education_level

**Relationships**:
- `employees()` - BelongsToMany Employee (via certificate_employee)
- `classifications()` - BelongsToMany Classification (via certificate_classification)

---

### 31. Language
**File**: `app/Models/Language.php`  
**Table**: `languages`  
**Soft Deletes**: Yes

**Fillable Fields**:
- name

**Relationships**:
- `employees()` - BelongsToMany Employee (via employee_language)

---

### 32. Citizenship
**File**: `app/Models/Citizenship.php`  
**Table**: `citizenships`  
**Soft Deletes**: Yes

**Fillable Fields**:
- country

**Relationships**:
- `employees()` - BelongsToMany Employee (via citizenship_employee)

---

### 33. AssignmentType
**File**: `app/Models/AssignmentType.php`  
**Table**: `assignment_types`

**Fillable Fields**:
- name

**Relationships**:
- `occupations()` - HasMany Occupation

---

## Change Management Models

### 34. Change
**File**: `app/Models/Change.php`  
**Table**: `changes`  
**Soft Deletes**: Yes

**Fillable Fields**:
- type (enum with 26 types), name, description
- document_type, document_number
- issuance_date, take_effect_date
- classification_id, department_id, position_id
- salary_modification, new_salary_base
- effective_globally, issued_by, notes

**Change Types**:
- appointment, commencement, promotion, exceptional_promotion
- transfer, delegation, secondment, temporary_assignment
- assignment_end, classification_change, salary_increase
- salary_deduction, bonus, disciplinary_action, training
- leave_grant, leave_return, resignation, termination
- retirement, death, absence, marital_status_change
- certificate_update, office_reassignment, address_update

**Relationships**:
- `classification()` - BelongsTo Classification
- `department()` - BelongsTo Department
- `position()` - BelongsTo Position
- `employees()` - BelongsToMany Employee (via change_employee)

---

### 35. CareerEvent
**File**: `app/Models/CareerEvent.php`  
**Table**: `career_events`

**Note**: Table structure needs to be defined in migration.  
**Note**: Uses polymorphic relationships for source tracking.

**Relationships**:
- `employee()` - BelongsTo Employee

---

### 36. Assignment
**File**: `app/Models/Assignment.php`  
**Table**: `assignments`

**Note**: Table structure needs to be defined in migration.

---

## Pivot Tables

### Pivot Table: certificate_employee
- Links: Certificate ↔ Employee
- Pivot Data: obtained_date, institution, expiry_date, scope

### Pivot Table: classification_employee
- Links: Classification ↔ Employee
- Pivot Data: assigned_date, document_number, issuance_date, certificate_id

### Pivot Table: employee_language
- Links: Employee ↔ Language
- Pivot Data: proficiency (enum: basic, intermediate, advanced, fluent, native)

### Pivot Table: citizenship_employee
- Links: Citizenship ↔ Employee
- Pivot Data: type, acquisition_date, passport_number

### Pivot Table: bonus_employee
- Links: Bonus ↔ Employee
- Pivot Data: reason, issued_by, document_number, document_type, issuance_date, take_effect_date

### Pivot Table: change_employee
- Links: Change ↔ Employee
- Pivot Data: from_salary_value, to_salary_value, document_type, document_number, issuance_date, take_place_date

### Pivot Table: allowance_employee
- Links: Allowance ↔ Employee
- Pivot Data: amount, is_active

### Pivot Table: deduction_employee
- Links: Deduction ↔ Employee
- Pivot Data: amount, is_active

### Pivot Table: certificate_classification
- Links: Certificate ↔ Classification

---

## User Model

### User
**File**: `app/Models/User.php`  
**Table**: `users`

**Fillable Fields**:
- name, email, password

**Relationships**:
- `createdServices()` - HasMany Service (as creator)
- `updatedServices()` - HasMany Service (as updater)

---

## Entity Relationship Summary

### Employee is the Central Entity
The Employee model is the core of the system with relationships to:
- **Organizational**: Department, Manager (self-ref), Subordinates, Occupations
- **Personal Info**: Addresses, Contacts, BankAccounts, Spouses, Children
- **Professional**: TrainingCourses, Certificates, Classifications, Languages, Citizenships
- **Compensation**: Bonuses, Changes, Allowances, Deductions, Salaries
- **Leave**: LeaveBalances, LeaveRequests, Attendances, WorkSchedules
- **Performance**: ServiceRecords, PerformanceRecords, Ratings, CareerEvents

### Hierarchical Structures
- **Departments**: Self-referencing tree (parent/children)
- **Employees**: Manager/subordinate hierarchy
- **Services**: Organized by Department → Office

### Many-to-Many Relationships
- Employee ↔ Certificate (with qualification details)
- Employee ↔ Classification (with assignment details)
- Employee ↔ Language (with proficiency level)
- Employee ↔ Citizenship (with acquisition details)
- Employee ↔ Bonus (with issuance details)
- Employee ↔ Change (with salary change details)
- Employee ↔ Allowance (with amount)
- Employee ↔ Deduction (with amount)
- Certificate ↔ Classification (eligibility mapping)

### Polymorphic Relationships
- **Rating**: rater can be any model (Employee, User, etc.)
- **CareerEvent**: source can track events from various tables

---

## Notes on Empty Tables

The following tables have empty migrations and may need to be populated:
- assignments
- leave_type_rules
- employee_leave_balances
- leave_requests
- attendances
- work_schedules
- holidays
- certificate_classification (basic pivot)
- levels
- employee_salaries
- allowances
- deductions
- allowance_employee (basic pivot)
- deduction_employee (basic pivot)
- career_events
- classification_salary_scales

These models have basic structure with relationships defined but may require additional fields when the business requirements are fully specified.

---

## Usage Examples

### Get all employees in a department with their manager:
```php
$department = Department::with('employees.manager')->find(1);
```

### Get an employee with all their qualifications:
```php
$employee = Employee::with([
    'certificates',
    'classifications',
    'languages',
    'trainingCourses'
])->find(1);
```

### Get all changes affecting an employee:
```php
$employee = Employee::with('changes')->find(1);
foreach ($employee->changes as $change) {
    echo $change->type . ': ' . $change->pivot->from_salary_value . ' → ' . $change->pivot->to_salary_value;
}
```

### Get employee's current occupation:
```php
$employee = Employee::find(1);
$currentOccupation = $employee->currentOccupation();
```

### Get all services created by a user:
```php
$user = User::with('createdServices')->find(1);
```

---

**Last Updated**: Generated automatically from migrations  
**Total Models**: 36  
**Total Pivot Tables**: 8


