# Department Type API Documentation

This document describes the Department Type API endpoints and how to import them into Postman.

## Importing into Postman

1. Open Postman
2. Click **Import** button (top left)
3. Select **File** tab
4. Choose `DepartmentType_API_Postman_Collection.json`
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

### 1. Get All Department Types
- **Method**: `GET`
- **URL**: `/api/department-types`
- **Query Parameters** (all optional):
  - `active` (string: "true") - Filter by active status
  - `level` (integer, min 1) - Filter by hierarchy level
  - `root` (string: "true") - Filter root types only
- **Description**: Retrieve a list of all department types with relationships
- **Response**: Array of department type objects with parentType, childTypes, and departments

### 2. Get Department Type by ID
- **Method**: `GET`
- **URL**: `/api/department-types/{id}`
- **Parameters**: 
  - `id` (path) - Department Type ID
- **Description**: Retrieve a specific department type by its ID
- **Response**: Department type object with all relationships loaded

### 3. Create Department Type
- **Method**: `POST`
- **URL**: `/api/department-types`
- **Body** (JSON):
  ```json
  {
    "name_ar": "إداري",
    "name_en": "Administrative",
    "code": "ADMIN",
    "hierarchy_level": 1,
    "parent_type_id": null,
    "description": "Administrative department type",
    "is_active": true
  }
  ```
- **Required Fields**:
  - `name_ar` (string, max 255) - Arabic name
  - `name_en` (string, max 255) - English name
  - `hierarchy_level` (integer, min 1)
- **Optional Fields**:
  - `code` (string, max 50, must be unique)
  - `parent_type_id` (integer, must exist)
  - `description` (string)
  - `is_active` (boolean)

### 4. Update Department Type
- **Method**: `PUT`
- **URL**: `/api/department-types/{id}`
- **Parameters**: 
  - `id` (path) - Department Type ID
- **Body** (JSON): Include only fields to update
- **Validation Rules**:
  - Cannot set department type as its own parent
  - Cannot set a child type as parent
  - Cannot create circular references (deeper hierarchy checks)

### 5. Delete Department Type
- **Method**: `DELETE`
- **URL**: `/api/department-types/{id}`
- **Parameters**: 
  - `id` (path) - Department Type ID
- **Note**: Cannot delete a department type that has:
  - Associated departments
  - Child types

### 6. Get Root Department Types
- **Method**: `GET`
- **URL**: `/api/department-types/roots/all`
- **Description**: Retrieve all root department types (types with no parent) that are active
- **Response**: Array of root department types with childTypes relationships

### 7. Get Department Types Tree
- **Method**: `GET`
- **URL**: `/api/department-types/tree/hierarchy`
- **Description**: Retrieve department types hierarchy tree (root types with children recursively)
- **Response**: Array of root department types with nested childTypes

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
    "error": "Cannot delete department type with associated departments"
}
```

### General Error (500)
```json
{
    "error": "Failed to retrieve department types. Database error occurred."
}
```

## Query Parameter Examples

### Get Active Department Types Only
```
GET /api/department-types?active=true
```

### Get Department Types by Hierarchy Level
```
GET /api/department-types?level=1
```

### Get Root Department Types Only
```
GET /api/department-types?root=true
```

### Combine Filters
```
GET /api/department-types?active=true&level=1&root=true
```

## Notes

- All endpoints require `Accept: application/json` header
- POST and PUT requests require `Content-Type: application/json` header
- Department types support bilingual names (`name_ar` and `name_en`)
- The `code` field must be unique across all department types
- Circular parent references are prevented (direct and indirect)
- Hierarchy level must be a positive integer (>= 1)
- Root department types have `parent_type_id` set to `null`

## Validation Rules

### Create Department Type
- `name_ar`: Required, string, max 255 characters
- `name_en`: Required, string, max 255 characters
- `code`: Optional, string, max 50 characters, must be unique
- `hierarchy_level`: Required, integer, minimum 1
- `parent_type_id`: Optional, must exist in department_types table
- `description`: Optional, string
- `is_active`: Optional, boolean

### Update Department Type
- All fields are optional (use `sometimes` validation)
- `code`: Must be unique excluding current department type
- Cannot set as own parent
- Cannot set child type as parent
- Cannot create circular references

### Delete Department Type
- Cannot delete if has associated departments
- Cannot delete if has child types

