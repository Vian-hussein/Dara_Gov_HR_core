# Employee API Documentation

This document describes the Employee API endpoints and how to import them into Postman.

## Importing into Postman

1. Open Postman
2. Click **Import** button (top left)
3. Select **File** tab
4. Choose `Employee_API_Postman_Collection.json`
5. Click **Import**

The collection will be imported with all endpoints, examples, and variables configured.

## Setting Up Environment Variables

After importing, you may want to create a Postman Environment:

1. Click **Environments** (left sidebar)
2. Click **+** to create a new environment
3. Add a variable:
   - **Variable**: `base_url`
   - **Initial Value**: `http://localhost:8000` (or your API URL)
   - **Current Value**: `http://localhost:8000`
4. Save the environment
5. Select the environment from the dropdown (top right)

## API Endpoints

### 1. Get All Employees
- **Method**: `GET`
- **URL**: `/api/employees`
- **Query Parameters** (all optional):
  - `status` (string) - Filter by status: `active`, `inactive`, `on_leave`, `retired`, `terminated`
  - `search` (string) - Search by first_name, last_name, national_id, or personal_id
- **Description**: Retrieve a paginated list of employees (50 per page) with positions and manager relationships
- **Response**: Paginated response with employee data

### 2. Get Employee by Email
- **Method**: `GET`
- **URL**: `/api/employees/show`
- **Query Parameters**: 
  - `email` (required) - Employee email address
- **Description**: Retrieve a specific employee by email with all relationships loaded:
  - Manager and subordinates
  - Position assignments (with position, office, assignment type)
  - Contact information (bank accounts, addresses, contacts)
  - Family (spouses, children)
  - Professional (training courses)
  - Certificates, classifications, languages, citizenships
  - Bonuses, allowances, deductions
  - Salaries
  - Leave balances and requests
  - Disciplinary actions and documents
- **Response**: Complete employee object with all relationships
- **Example**: `GET /api/employees/show?email=john.doe@example.com`

### 3. Create Employee
- **Method**: `POST`
- **URL**: `/api/employees`
- **Body** (JSON):
  ```json
  {
    "first_name": "John",
    "middle_name": "Michael",
    "mother_name": "Jane",
    "last_name": "Doe",
    "national_id": "123456789",
    "personal_id": "EMP001",
    "email": "john.doe@example.com",
    "phone": "+1234567890",
    "birth_date": "1990-01-15",
    "insurance_number": 987654321,
    "place_of_birth": "New York",
    "civil_registry_place": "NYC",
    "civil_registry_number": "CR123",
    "gender": "male",
    "hire_date": "2020-01-01",
    "start_date": "2020-01-15",
    "status": "active"
  }
  ```
- **Required Fields**:
  - `first_name` (string, max 100)
  - `last_name` (string, max 100)
  - `national_id` (string, must be unique)
  - `birth_date` (date)
  - `gender` (enum: `male`, `female`)
  - `status` (enum: `active`, `inactive`, `on_leave`, `retired`, `terminated`)
- **Optional Fields**:
  - `manager_id` (integer, must exist in employees table)
  - `middle_name` (string, max 100)
  - `mother_name` (string, max 100)
  - `personal_id` (string, must be unique)
  - `email` (email, must be unique)
  - `phone` (string, max 50)
  - `insurance_number` (numeric, must be unique)
  - `place_of_birth` (string, max 255)
  - `civil_registry_place` (string, max 255)
  - `civil_registry_number` (string, max 255)
  - `hire_date` (date)
  - `start_date` (date)

### 4. Update Employee
- **Method**: `PUT` or `PATCH`
- **URL**: `/api/employees/update`
- **Query Parameters**: 
  - `email` (required) - Employee email address
- **Body** (JSON): Include only fields to update
- **Validation**: Employee cannot be set as their own manager
- **Response**: Updated employee with manager relationship loaded
- **Example**: `PUT /api/employees/update?email=john.doe@example.com`

### 5. Delete Employee
- **Method**: `DELETE`
- **URL**: `/api/employees/delete`
- **Query Parameters**: 
  - `email` (required) - Employee email address
- **Description**: Soft delete an employee (uses soft deletes)
- **Response**: Success message
- **Example**: `DELETE /api/employees/delete?email=john.doe@example.com`

### 6. Get Employees by Status
- **Method**: `GET`
- **URL**: `/api/employees/status/{status}`
- **Parameters**: 
  - `status` (path) - Employee status: `active`, `inactive`, `on_leave`, `retired`, `terminated`
- **Description**: Retrieve all employees with a specific status
- **Response**: Array of employees with manager relationship loaded

### 7. Get Employees by Position
- **Method**: `GET`
- **URL**: `/api/employees/position/{positionId}`
- **Parameters**: 
  - `positionId` (path) - Position ID
- **Description**: Retrieve all employees currently assigned to a specific position. Only returns employees with current position assignments (`is_current = true`)
- **Response**: Array of employees with position details (position, office, assignment type)

### 8. Assign Employee to Position
- **Method**: `POST`
- **URL**: `/api/employees/assign-position`
- **Query Parameters**: 
  - `email` (required) - Employee email address
- **Body** (JSON):
  ```json
  {
    "position_id": 1,
    "office_id": 2,
    "assignment_type_id": 1,
    "is_current": true,
    "is_primary": true,
    "start_date": "2025-01-01",
    "end_date": null,
    "document_number": "DOC123",
    "document_type": "Appointment Letter",
    "issuance_date": "2025-01-01",
    "effective_date": "2025-01-01",
    "notes": "New position assignment"
  }
  ```
- **Required Fields**:
  - `email` (query parameter) - Employee email address
  - `assignment_type_id` (integer, must exist in assignment_types table)
- **Optional Fields**:
  - `position_id` (integer, must exist in positions table)
  - `office_id` (integer, must exist in offices table)
  - `is_current` (boolean, defaults to `true`)
  - `is_primary` (boolean, defaults to `true`)
  - `start_date` (date)
  - `end_date` (date, must be after or equal to start_date)
  - `document_number` (string, max 255)
  - `document_type` (string, max 255)
  - `issuance_date` (date)
  - `effective_date` (date)
  - `notes` (string)
- **Business Logic**: 
  - If `is_primary` is set to `true`, all other primary positions for this employee will be unset
- **Response**: Created employee position assignment with relationships loaded

## Response Codes

- **200 OK**: Successful request
- **201 Created**: Resource created successfully
- **422 Unprocessable Entity**: Validation error or business rule violation
- **500 Internal Server Error**: Server error

## Error Response Format

### Validation Error (422)
```json
{
    "error": "Validation failed",
    "errors": {
        "field_name": [
            "Error message 1",
            "Error message 2"
        ]
    }
}
```

### Business Rule Error (422)
```json
{
    "error": "Employee cannot be their own manager"
}
```

### General Error (500)
```json
{
    "error": "Failed to retrieve employees. Database error occurred."
}
```

## Query Parameter Examples

### Get Active Employees Only
```
GET /api/employees?status=active
```

### Search Employees
```
GET /api/employees?search=john
```

### Combine Filters
```
GET /api/employees?status=active&search=doe
```

## Employee Status Values

- `active` - Currently active employee
- `inactive` - Inactive employee
- `on_leave` - Employee on leave
- `retired` - Retired employee
- `terminated` - Terminated employee

## Gender Values

- `male`
- `female`

## Notes

- All endpoints require `Accept: application/json` header
- POST and PUT requests require `Content-Type: application/json` header
- Employee deletion uses soft deletes (records are not permanently deleted)
- Employees have a many-to-many relationship with positions through the `employee_positions` pivot table
- The `national_id`, `personal_id`, `email`, and `insurance_number` fields must be unique
- When assigning a position as primary, other primary positions for the employee are automatically unset
- The `show` endpoint loads relationships in groups and continues even if some relationships fail to load (errors are logged)
- **Important**: The `show`, `update`, `destroy`, and `assignPosition` endpoints use email as a query parameter instead of ID in the URL path

## Relationship Loading

The `show` endpoint loads relationships in groups to handle errors gracefully:
1. Core relationships (manager, subordinates)
2. Position relationships (positions with position, office, assignment type)
3. Contact information (bank accounts, addresses, contacts)
4. Family (spouses, children)
5. Professional (training courses)
6. Many-to-many relationships (certificates, classifications, languages, citizenships)
7. Financial (bonuses, allowances, deductions, salaries)
8. Leave management (leave balances, leave requests)
9. HR records (disciplinary actions, documents)

If any relationship group fails to load, the error is logged but the request continues with other relationships.

