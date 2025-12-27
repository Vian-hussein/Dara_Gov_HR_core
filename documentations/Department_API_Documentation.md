# Department API Documentation

This document describes the Department API endpoints and how to import them into Postman.

## Importing into Postman

1. Open Postman
2. Click **Import** button (top left)
3. Select **File** tab
4. Choose `Department_API_Postman_Collection.json`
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

### 1. Get All Departments
- **Method**: `GET`
- **URL**: `/api/departments`
- **Description**: Retrieve a list of all departments with relationships
- **Response**: Array of department objects with parent, departmentType, children, and employees

### 2. Get Department by Code
- **Method**: `GET`
- **URL**: `/api/departments/{department}`
- **Parameters**: 
  - `department` (path) - Department code
- **Description**: Retrieve a specific department by its code
- **Response**: Department object with all relationships loaded

### 3. Create Department
- **Method**: `POST`
- **URL**: `/api/departments`
- **Body** (JSON):
  ```json
  {
    "name": "Human Resources",
    "code": "HR",
    "department_type_id": 1,
    "parent_id": null,
    "location": "Building A",
    "description": "HR Department",
    "is_active": true
  }
  ```
- **Required Fields**:
  - `name` (string, max 255)
  - `department_type_id` (integer, must exist)
- **Optional Fields**:
  - `code` (string, max 50, must be unique)
  - `parent_id` (integer, must exist)
  - `location` (string, max 255)
  - `description` (string)
  - `is_active` (boolean)

### 4. Update Department
- **Method**: `PUT`
- **URL**: `/api/departments/{department}`
- **Parameters**: 
  - `department` (path) - Department code
- **Body** (JSON): Include only fields to update
- **Validation**: Cannot set department as its own parent or create circular references

### 5. Delete Department
- **Method**: `DELETE`
- **URL**: `/api/departments/{department}`
- **Parameters**: 
  - `department` (path) - Department code
- **Note**: Cannot delete a department that has employees

### 6. Get Department Tree
- **Method**: `GET`
- **URL**: `/api/departments/tree/hierarchy`
- **Description**: Retrieve department hierarchy tree (root departments with children)

## Response Codes

- **200 OK**: Successful request
- **201 Created**: Resource created successfully
- **404 Not Found**: Department not found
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

### General Error (404, 500)
```json
{
    "error": "Error message"
}
```

## Notes

- All endpoints require `Accept: application/json` header
- POST and PUT requests require `Content-Type: application/json` header
- Department identification uses `code` field (not `id`)
- The `code` field must be unique across all departments
- Circular parent references are prevented (direct and indirect)

