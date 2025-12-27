# HR Management System - API Documentation

Complete CRUD API documentation for all endpoints.

**Base URL**: `/api`

---

## Table of Contents

1. [Core HR Endpoints](#core-hr-endpoints)
2. [Employee Related Endpoints](#employee-related-endpoints)
3. [Classification & Compensation Endpoints](#classification--compensation-endpoints)
4. [Service Management Endpoints](#service-management-endpoints)
5. [Leave Management Endpoints](#leave-management-endpoints)
6. [Lookup Tables Endpoints](#lookup-tables-endpoints)
7. [Change Management Endpoints](#change-management-endpoints)

---

## Core HR Endpoints

### Departments

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/departments` | List all departments |
| POST | `/api/departments` | Create new department |
| GET | `/api/departments/{id}` | Get department details |
| PUT/PATCH | `/api/departments/{id}` | Update department |
| DELETE | `/api/departments/{id}` | Delete department |
| GET | `/api/departments/tree/hierarchy` | Get department tree |

### Offices

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/offices` | List all offices |
| POST | `/api/offices` | Create new office |
| GET | `/api/offices/{id}` | Get office details |
| PUT/PATCH | `/api/offices/{id}` | Update office |
| DELETE | `/api/offices/{id}` | Delete office |
| GET | `/api/offices/department/{departmentId}` | Get offices by department |

### Positions

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/positions` | List all positions |
| POST | `/api/positions` | Create new position |
| GET | `/api/positions/{id}` | Get position details |
| PUT/PATCH | `/api/positions/{id}` | Update position |
| DELETE | `/api/positions/{id}` | Delete position |
| GET | `/api/positions/department/{departmentId}` | Get positions by department |

### Assignment Types

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/assignment-types` | List all assignment types |
| POST | `/api/assignment-types` | Create new assignment type |
| GET | `/api/assignment-types/{id}` | Get assignment type details |
| PUT/PATCH | `/api/assignment-types/{id}` | Update assignment type |
| DELETE | `/api/assignment-types/{id}` | Delete assignment type |

### Employees

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/employees` | List all employees (paginated, filterable) |
| POST | `/api/employees` | Create new employee |
| GET | `/api/employees/{id}` | Get employee details with all relationships |
| PUT/PATCH | `/api/employees/{id}` | Update employee |
| DELETE | `/api/employees/{id}` | Delete employee (soft delete) |
| GET | `/api/employees/status/{status}` | Get employees by status |
| GET | `/api/employees/department/{departmentId}` | Get employees by department |

**Filters for GET /employees**:
- `status`: active, inactive, on_leave, retired, terminated
- `department_id`: Filter by department
- `search`: Search in first_name, last_name, national_id, personal_id

### Occupations

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/occupations` | List all occupations |
| POST | `/api/occupations` | Create new occupation |
| GET | `/api/occupations/{id}` | Get occupation details |
| PUT/PATCH | `/api/occupations/{id}` | Update occupation |
| DELETE | `/api/occupations/{id}` | Delete occupation |
| GET | `/api/occupations/active/all` | Get all active occupations |
| GET | `/api/occupations/employee/{employeeId}` | Get occupations by employee |

---

## Employee Related Endpoints

### Bank Accounts

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/bank-accounts` | List all bank accounts |
| POST | `/api/bank-accounts` | Create new bank account |
| GET | `/api/bank-accounts/{id}` | Get bank account details |
| PUT/PATCH | `/api/bank-accounts/{id}` | Update bank account |
| DELETE | `/api/bank-accounts/{id}` | Delete bank account |
| GET | `/api/bank-accounts/employee/{employeeId}` | Get bank accounts by employee |

### Addresses

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/addresses` | List all addresses |
| POST | `/api/addresses` | Create new address |
| GET | `/api/addresses/{id}` | Get address details |
| PUT/PATCH | `/api/addresses/{id}` | Update address |
| DELETE | `/api/addresses/{id}` | Delete address |
| GET | `/api/addresses/employee/{employeeId}` | Get addresses by employee |

### Contacts

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/contacts` | List all contacts |
| POST | `/api/contacts` | Create new contact |
| GET | `/api/contacts/{id}` | Get contact details |
| PUT/PATCH | `/api/contacts/{id}` | Update contact |
| DELETE | `/api/contacts/{id}` | Delete contact |
| GET | `/api/contacts/employee/{employeeId}` | Get contacts by employee |

### Spouses

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/spouses` | List all spouses |
| POST | `/api/spouses` | Create new spouse |
| GET | `/api/spouses/{id}` | Get spouse details |
| PUT/PATCH | `/api/spouses/{id}` | Update spouse |
| DELETE | `/api/spouses/{id}` | Delete spouse (soft delete) |
| GET | `/api/spouses/employee/{employeeId}` | Get spouses by employee |

### Children

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/children` | List all children |
| POST | `/api/children` | Create new child |
| GET | `/api/children/{id}` | Get child details |
| PUT/PATCH | `/api/children/{id}` | Update child |
| DELETE | `/api/children/{id}` | Delete child (soft delete) |
| GET | `/api/children/spouse/{spouseId}` | Get children by spouse |

### Training Courses

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/training-courses` | List all training courses |
| POST | `/api/training-courses` | Create new training course |
| GET | `/api/training-courses/{id}` | Get training course details |
| PUT/PATCH | `/api/training-courses/{id}` | Update training course |
| DELETE | `/api/training-courses/{id}` | Delete training course |
| GET | `/api/training-courses/employee/{employeeId}` | Get courses by employee |

---

## Classification & Compensation Endpoints

### Classifications

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/classifications` | List all classifications |
| POST | `/api/classifications` | Create new classification |
| GET | `/api/classifications/{id}` | Get classification details |
| PUT/PATCH | `/api/classifications/{id}` | Update classification |
| DELETE | `/api/classifications/{id}` | Delete classification (soft delete) |
| POST | `/api/classifications/{id}/certificates` | Attach certificate to classification |
| DELETE | `/api/classifications/{id}/certificates/{certId}` | Detach certificate |
| POST | `/api/classifications/{id}/employees` | Attach employee to classification |
| DELETE | `/api/classifications/{id}/employees/{empId}` | Detach employee |

### Levels

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/levels` | List all levels |
| POST | `/api/levels` | Create new level |
| GET | `/api/levels/{id}` | Get level details |
| PUT/PATCH | `/api/levels/{id}` | Update level |
| DELETE | `/api/levels/{id}` | Delete level |

### Employee Salaries

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/employee-salaries` | List all employee salaries |
| POST | `/api/employee-salaries` | Create new employee salary |
| GET | `/api/employee-salaries/{id}` | Get employee salary details |
| PUT/PATCH | `/api/employee-salaries/{id}` | Update employee salary |
| DELETE | `/api/employee-salaries/{id}` | Delete employee salary |
| GET | `/api/employee-salaries/employee/{employeeId}` | Get salaries by employee |

### Allowances

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/allowances` | List all allowances |
| POST | `/api/allowances` | Create new allowance |
| GET | `/api/allowances/{id}` | Get allowance details |
| PUT/PATCH | `/api/allowances/{id}` | Update allowance |
| DELETE | `/api/allowances/{id}` | Delete allowance |
| POST | `/api/allowances/{id}/employees` | Attach employee to allowance |
| DELETE | `/api/allowances/{id}/employees/{empId}` | Detach employee |
| PUT | `/api/allowances/{id}/employees/{empId}` | Update employee allowance |

### Deductions

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/deductions` | List all deductions |
| POST | `/api/deductions` | Create new deduction |
| GET | `/api/deductions/{id}` | Get deduction details |
| PUT/PATCH | `/api/deductions/{id}` | Update deduction |
| DELETE | `/api/deductions/{id}` | Delete deduction |
| POST | `/api/deductions/{id}/employees` | Attach employee to deduction |
| DELETE | `/api/deductions/{id}/employees/{empId}` | Detach employee |
| PUT | `/api/deductions/{id}/employees/{empId}` | Update employee deduction |

### Bonuses

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/bonuses` | List all bonuses |
| POST | `/api/bonuses` | Create new bonus |
| GET | `/api/bonuses/{id}` | Get bonus details |
| PUT/PATCH | `/api/bonuses/{id}` | Update bonus |
| DELETE | `/api/bonuses/{id}` | Delete bonus (soft delete) |
| POST | `/api/bonuses/{id}/employees` | Attach employee to bonus |
| DELETE | `/api/bonuses/{id}/employees/{empId}` | Detach employee |

### Classification Salary Scales

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/classification-salary-scales` | List all salary scales |
| POST | `/api/classification-salary-scales` | Create new salary scale |
| GET | `/api/classification-salary-scales/{id}` | Get salary scale details |
| PUT/PATCH | `/api/classification-salary-scales/{id}` | Update salary scale |
| DELETE | `/api/classification-salary-scales/{id}` | Delete salary scale |
| GET | `/api/classification-salary-scales/classification/{classId}` | Get scales by classification |

---

## Service Management Endpoints

### Services

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/services` | List all services (filterable) |
| POST | `/api/services` | Create new service |
| GET | `/api/services/{id}` | Get service details |
| PUT/PATCH | `/api/services/{id}` | Update service |
| DELETE | `/api/services/{id}` | Delete service |
| GET | `/api/services/active/all` | Get all active services |
| GET | `/api/services/department/{departmentId}` | Get services by department |
| GET | `/api/services/office/{officeId}` | Get services by office |

### Service Records

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/service-records` | List all service records (paginated, filterable) |
| POST | `/api/service-records` | Create new service record |
| GET | `/api/service-records/{id}` | Get service record details |
| PUT/PATCH | `/api/service-records/{id}` | Update service record |
| DELETE | `/api/service-records/{id}` | Delete service record |
| GET | `/api/service-records/status/{status}` | Get records by status |
| GET | `/api/service-records/employee/{employeeId}` | Get records by employee |

### Employee Performance

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/employee-performance` | List all performance records |
| POST | `/api/employee-performance` | Create new performance record |
| GET | `/api/employee-performance/{id}` | Get performance record details |
| PUT/PATCH | `/api/employee-performance/{id}` | Update performance record |
| DELETE | `/api/employee-performance/{id}` | Delete performance record |
| GET | `/api/employee-performance/employee/{employeeId}` | Get performance by employee |
| GET | `/api/employee-performance/month/{month}` | Get performance by month (YYYY-MM) |

### Ratings

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/ratings` | List all ratings |
| POST | `/api/ratings` | Create new rating |
| GET | `/api/ratings/{id}` | Get rating details |
| PUT/PATCH | `/api/ratings/{id}` | Update rating |
| DELETE | `/api/ratings/{id}` | Delete rating |
| GET | `/api/ratings/employee/{employeeId}` | Get ratings by employee |
| GET | `/api/ratings/service/{serviceId}` | Get ratings by service |
| GET | `/api/ratings/employee/{employeeId}/average` | Get average rating for employee |
| GET | `/api/ratings/service/{serviceId}/average` | Get average rating for service |

---

## Leave Management Endpoints

### Leave Types

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/leave-types` | List all leave types |
| POST | `/api/leave-types` | Create new leave type |
| GET | `/api/leave-types/{id}` | Get leave type details |
| PUT/PATCH | `/api/leave-types/{id}` | Update leave type |
| DELETE | `/api/leave-types/{id}` | Delete leave type |

### Employee Leave Balances

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/employee-leave-balances` | List all leave balances |
| POST | `/api/employee-leave-balances` | Create new leave balance |
| GET | `/api/employee-leave-balances/{id}` | Get leave balance details |
| PUT/PATCH | `/api/employee-leave-balances/{id}` | Update leave balance |
| DELETE | `/api/employee-leave-balances/{id}` | Delete leave balance |
| GET | `/api/employee-leave-balances/employee/{employeeId}` | Get balances by employee |

### Leave Requests

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/leave-requests` | List all leave requests (filterable) |
| POST | `/api/leave-requests` | Create new leave request |
| GET | `/api/leave-requests/{id}` | Get leave request details |
| PUT/PATCH | `/api/leave-requests/{id}` | Update leave request |
| DELETE | `/api/leave-requests/{id}` | Delete leave request |
| GET | `/api/leave-requests/employee/{employeeId}` | Get requests by employee |

### Leave Type Rules

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/leave-type-rules` | List all leave type rules |
| POST | `/api/leave-type-rules` | Create new leave type rule |
| GET | `/api/leave-type-rules/{id}` | Get leave type rule details |
| PUT/PATCH | `/api/leave-type-rules/{id}` | Update leave type rule |
| DELETE | `/api/leave-type-rules/{id}` | Delete leave type rule |

### Attendance

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/attendances` | List all attendance records |
| POST | `/api/attendances` | Create new attendance record |
| GET | `/api/attendances/{id}` | Get attendance record details |
| PUT/PATCH | `/api/attendances/{id}` | Update attendance record |
| DELETE | `/api/attendances/{id}` | Delete attendance record |
| GET | `/api/attendances/employee/{employeeId}` | Get attendance by employee |

### Work Schedules

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/work-schedules` | List all work schedules |
| POST | `/api/work-schedules` | Create new work schedule |
| GET | `/api/work-schedules/{id}` | Get work schedule details |
| PUT/PATCH | `/api/work-schedules/{id}` | Update work schedule |
| DELETE | `/api/work-schedules/{id}` | Delete work schedule |
| GET | `/api/work-schedules/employee/{employeeId}` | Get schedules by employee |

### Holidays

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/holidays` | List all holidays |
| POST | `/api/holidays` | Create new holiday |
| GET | `/api/holidays/{id}` | Get holiday details |
| PUT/PATCH | `/api/holidays/{id}` | Update holiday |
| DELETE | `/api/holidays/{id}` | Delete holiday |

---

## Lookup Tables Endpoints

### Certificates

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/certificates` | List all certificates |
| POST | `/api/certificates` | Create new certificate |
| GET | `/api/certificates/{id}` | Get certificate details |
| PUT/PATCH | `/api/certificates/{id}` | Update certificate |
| DELETE | `/api/certificates/{id}` | Delete certificate (soft delete) |
| POST | `/api/certificates/{id}/employees` | Attach employee to certificate |
| DELETE | `/api/certificates/{id}/employees/{empId}` | Detach employee |

### Languages

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/languages` | List all languages |
| POST | `/api/languages` | Create new language |
| GET | `/api/languages/{id}` | Get language details |
| PUT/PATCH | `/api/languages/{id}` | Update language |
| DELETE | `/api/languages/{id}` | Delete language (soft delete) |
| POST | `/api/languages/{id}/employees` | Attach employee to language |
| DELETE | `/api/languages/{id}/employees/{empId}` | Detach employee |
| PUT | `/api/languages/{id}/employees/{empId}` | Update employee language proficiency |

### Citizenships

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/citizenships` | List all citizenships |
| POST | `/api/citizenships` | Create new citizenship |
| GET | `/api/citizenships/{id}` | Get citizenship details |
| PUT/PATCH | `/api/citizenships/{id}` | Update citizenship |
| DELETE | `/api/citizenships/{id}` | Delete citizenship (soft delete) |
| POST | `/api/citizenships/{id}/employees` | Attach employee to citizenship |
| DELETE | `/api/citizenships/{id}/employees/{empId}` | Detach employee |

---

## Change Management Endpoints

### Changes

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/changes` | List all changes (paginated, filterable) |
| POST | `/api/changes` | Create new change |
| GET | `/api/changes/{id}` | Get change details |
| PUT/PATCH | `/api/changes/{id}` | Update change |
| DELETE | `/api/changes/{id}` | Delete change (soft delete) |
| POST | `/api/changes/{id}/employees` | Attach employee to change |
| DELETE | `/api/changes/{id}/employees/{empId}` | Detach employee |
| GET | `/api/changes/type/{type}` | Get changes by type |

**Change Types**:
- appointment, commencement, promotion, exceptional_promotion
- transfer, delegation, secondment, temporary_assignment
- assignment_end, classification_change, salary_increase
- salary_deduction, bonus, disciplinary_action, training
- leave_grant, leave_return, resignation, termination
- retirement, death, absence, marital_status_change
- certificate_update, office_reassignment, address_update

### Career Events

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/career-events` | List all career events |
| POST | `/api/career-events` | Create new career event |
| GET | `/api/career-events/{id}` | Get career event details |
| PUT/PATCH | `/api/career-events/{id}` | Update career event |
| DELETE | `/api/career-events/{id}` | Delete career event |
| GET | `/api/career-events/employee/{employeeId}` | Get events by employee |

### Assignments

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/assignments` | List all assignments |
| POST | `/api/assignments` | Create new assignment |
| GET | `/api/assignments/{id}` | Get assignment details |
| PUT/PATCH | `/api/assignments/{id}` | Update assignment |
| DELETE | `/api/assignments/{id}` | Delete assignment |

---

## Schema Visualizer

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/schema` | Get database schema for visualization |

---

## Response Formats

### Success Response (List)
```json
[
  {
    "id": 1,
    "name": "Example",
    "created_at": "2025-01-01T00:00:00.000000Z",
    "updated_at": "2025-01-01T00:00:00.000000Z"
  }
]
```

### Success Response (Single)
```json
{
  "id": 1,
  "name": "Example",
  "created_at": "2025-01-01T00:00:00.000000Z",
  "updated_at": "2025-01-01T00:00:00.000000Z"
}
```

### Error Response
```json
{
  "message": "Error message",
  "errors": {
    "field_name": ["Error description"]
  }
}
```

### Delete Success Response
```json
{
  "message": "Resource deleted successfully"
}
```

---

## HTTP Status Codes

- **200 OK**: Successful GET, PUT, PATCH
- **201 Created**: Successful POST
- **204 No Content**: Successful DELETE (alternative)
- **400 Bad Request**: Invalid request data
- **401 Unauthorized**: Authentication required
- **403 Forbidden**: Insufficient permissions
- **404 Not Found**: Resource not found
- **422 Unprocessable Entity**: Validation errors
- **500 Internal Server Error**: Server error

---

## Total Endpoints

- **36 Controllers**
- **200+ CRUD Endpoints**
- **50+ Custom Endpoints**

All endpoints return JSON responses and follow RESTful conventions.


