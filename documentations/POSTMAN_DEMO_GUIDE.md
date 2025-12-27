# Postman Integration - Demo Guide

This guide demonstrates how to use the Postman integration with your HR Management System API.

## 🎯 Overview

The Postman integration automatically generates collections from your Laravel API routes, making it easy to test and document your API endpoints.

---

## 📦 Step 1: Generate Postman Collection

### Basic Export

```bash
php artisan postman:sync --export
```

This creates: `documentations/HR Management System API_Postman_Collection.json`

### Custom Export

```bash
php artisan postman:sync --export \
    --collection="HR API Demo" \
    --file="documentations/Demo_Postman_Collection.json" \
    --base-url="http://localhost:8000"
```

**Output:**
```
📦 Generating Postman collection: HR API Demo

✅ Collection exported to: documentations/Demo_Postman_Collection.json
   Total endpoints: 93
```

---

## 📥 Step 2: Import into Postman

### Method 1: Import JSON File

1. **Open Postman**
   - Launch Postman application or go to https://web.postman.co/

2. **Click Import**
   - Click the **"Import"** button (top left)

3. **Select File**
   - Click **"Upload Files"** tab
   - Choose `documentations/Demo_Postman_Collection.json`
   - Click **"Import"**

4. **Verify Import**
   - You should see "HR API Demo" collection in your workspace
   - Expand to see all 93 API endpoints

### Method 2: Direct URL Import

1. **Get Collection URL** (if synced to Postman cloud)
2. **Click Import** → **"Link"** tab
3. **Paste URL** and import

---

## 🧪 Step 3: Configure Environment

### Create Environment Variable

1. **Click "Environments"** (left sidebar)
2. **Click "+"** to create new environment
3. **Name it**: "HR System Local"
4. **Add Variable**:
   - Variable: `base_url`
   - Initial Value: `http://localhost:8000`
   - Current Value: `http://localhost:8000`
5. **Click "Save"**
6. **Select the environment** from dropdown (top right)

### Environment Variables

| Variable | Value | Description |
|----------|-------|-------------|
| `base_url` | `http://localhost:8000` | Local development |
| `base_url` | `https://api.example.com` | Production |
| `api_token` | `your_token` | Authentication token (if needed) |

---

## 🚀 Step 4: Test API Endpoints

### Example 1: Get All Departments

1. **Find Request**: "Departments Index" in collection
2. **Method**: GET
3. **URL**: `{{base_url}}/api/departments`
4. **Click "Send"**
5. **View Response**: JSON data with all departments

**Expected Response:**
```json
{
  "data": [
    {
      "id": 1,
      "name": "IT Department",
      "code": "IT",
      "parent_id": null,
      ...
    }
  ]
}
```

### Example 2: Create Department

1. **Find Request**: "Departments Store"
2. **Method**: POST
3. **URL**: `{{base_url}}/api/departments`
4. **Body Tab** → Select **"raw"** → **"JSON"**
5. **Add JSON**:
```json
{
  "name": "New Department",
  "code": "NEW",
  "department_type_id": 1,
  "parent_id": null
}
```
6. **Click "Send"**
7. **View Response**: Created department object

### Example 3: Get Employee by Email

1. **Find Request**: "Employees Show"
2. **Method**: GET
3. **URL**: `{{base_url}}/api/employees/show?email=employee@example.com`
4. **Click "Send"**
5. **View Response**: Employee details

---

## 📊 Collection Structure

The generated collection includes:

### Core HR Endpoints
- ✅ Departments (CRUD + tree hierarchy)
- ✅ Department Types (CRUD + tree)
- ✅ Offices (CRUD + by department)
- ✅ Positions (CRUD + by department)
- ✅ Assignment Types (CRUD)
- ✅ Employees (CRUD + by status/position)

### Employee Related
- ✅ Bank Accounts
- ✅ Addresses
- ✅ Contacts
- ✅ Spouses
- ✅ Children
- ✅ Training Courses

### Leave Management
- ✅ Leave Types
- ✅ Leave Requests (with approve/reject)
- ✅ Employee Leave Balances
- ✅ Leave Type Rules
- ✅ Attendance
- ✅ Work Schedules
- ✅ Holidays

### And More...
- Classification & Compensation
- Service Management
- Performance & Ratings
- Lookup Tables

**Total: 93 API Endpoints**

---

## 🔄 Step 5: Sync to Postman Cloud (Optional)

### Prerequisites

1. **Get Postman API Key**:
   - Go to: https://web.postman.co/settings/me/api-keys
   - Click **"Generate API Key"**
   - Copy the key

2. **Add to .env**:
   ```env
   POSTMAN_API_KEY=your_api_key_here
   ```

### Sync Collection

```bash
php artisan postman:sync --collection="HR Management System API"
```

**Output:**
```
📦 Generating Postman collection: HR Management System API
🔄 Syncing to Postman...
➕ Creating new collection...
✅ Collection created successfully!
   Collection ID: abc123-def456-ghi789
   Total endpoints: 93
```

### Update Existing Collection

If collection exists, it will be updated:

```bash
php artisan postman:sync --collection="HR Management System API"
```

**Output:**
```
📝 Updating existing collection: abc123-def456-ghi789
✅ Collection updated successfully!
```

---

## 🎨 Advanced Usage

### Generate Multiple Collections

```bash
# Core HR endpoints
php artisan postman:sync --export \
    --collection="Core HR API" \
    --file="documentations/Core_HR.json"

# Leave Management endpoints
php artisan postman:sync --export \
    --collection="Leave Management API" \
    --file="documentations/Leave_API.json"
```

### Custom Base URL

```bash
php artisan postman:sync --export \
    --base-url="https://api.hr-system.com" \
    --collection="Production API"
```

### Scheduled Sync (Cron Job)

Add to `app/Console/Kernel.php`:

```php
protected function schedule(Schedule $schedule)
{
    // Sync Postman collection daily
    $schedule->command('postman:sync --collection="HR API"')
             ->daily()
             ->at('02:00');
}
```

---

## 📝 Collection Features

### Auto-Generated Features

✅ **Standard Headers**
- `Accept: application/json`
- `Content-Type: application/json`

✅ **Base URL Variable**
- Uses `{{base_url}}` for easy environment switching

✅ **Request Names**
- Formatted from route names
- Example: `departments.index` → "Departments Index"

✅ **Descriptions**
- Includes route name and endpoint info

### Manual Enhancements (After Import)

You can manually add to Postman:

- **Pre-request Scripts**: Authentication, data setup
- **Tests**: Response validation, status checks
- **Variables**: Dynamic values
- **Folders**: Organize by module
- **Examples**: Sample requests/responses

---

## 🧪 Testing Workflow

### 1. Setup Environment

```bash
# Start Laravel server
php artisan serve

# In Postman, set base_url = http://localhost:8000
```

### 2. Test Authentication (if needed)

```javascript
// Pre-request Script (in Postman)
pm.environment.set("api_token", "your_token_here");
```

### 3. Run Collection

- **Select Collection** → Click **"Run"** button
- **Choose requests** to test
- **Click "Run HR API Demo"**
- **View results** in test results tab

### 4. Add Tests

```javascript
// Tests tab in Postman
pm.test("Status code is 200", function () {
    pm.response.to.have.status(200);
});

pm.test("Response has data", function () {
    var jsonData = pm.response.json();
    pm.expect(jsonData).to.have.property('data');
});
```

---

## 📚 Example Requests

### Get All Departments

```http
GET {{base_url}}/api/departments
Accept: application/json
```

### Create Department

```http
POST {{base_url}}/api/departments
Content-Type: application/json
Accept: application/json

{
  "name": "IT Department",
  "code": "IT",
  "department_type_id": 1
}
```

### Get Department Tree

```http
GET {{base_url}}/api/departments/tree/hierarchy
Accept: application/json
```

### Create Leave Request

```http
POST {{base_url}}/api/leave-requests
Content-Type: application/json
Accept: application/json

{
  "employee_id": 1,
  "leave_type_id": 1,
  "start_date": "2025-12-20",
  "end_date": "2025-12-25",
  "reason": "Vacation"
}
```

### Approve Leave Request

```http
POST {{base_url}}/api/leave-requests/1/approve
Content-Type: application/json
Accept: application/json
```

---

## 🔍 Troubleshooting

### Issue: Collection has 0 endpoints

**Solution**: 
- Check that routes start with `api/`
- Verify routes are registered: `php artisan route:list --path=api`

### Issue: Import fails in Postman

**Solution**:
- Verify JSON file is valid: `php artisan postman:sync --export`
- Check file encoding (should be UTF-8)
- Try importing via Postman web app

### Issue: API requests fail

**Solution**:
- Verify Laravel server is running: `php artisan serve`
- Check base_url environment variable
- Verify CORS settings if testing from browser
- Check Laravel logs: `storage/logs/laravel.log`

### Issue: Sync to Postman fails

**Solution**:
- Verify API key is correct
- Check API key has workspace access
- Try exporting to JSON instead

---

## 📊 Collection Statistics

After generating your collection:

- **Total Endpoints**: 93
- **GET Requests**: ~45
- **POST Requests**: ~25
- **PUT Requests**: ~15
- **DELETE Requests**: ~8

---

## 🎯 Best Practices

1. **Version Control**
   - Commit collection JSON files to git
   - Update collections when routes change

2. **Environment Management**
   - Use different environments (local, staging, production)
   - Never commit API keys

3. **Documentation**
   - Add descriptions to requests
   - Include example responses
   - Document authentication requirements

4. **Testing**
   - Add automated tests to requests
   - Use collection runner for batch testing
   - Monitor API performance

---

## 🔗 Quick Links

- **Generated Collection**: `documentations/Demo_Postman_Collection.json`
- **Complete Collection**: `documentations/Complete_API_Postman_Collection.json`
- **Integration Guide**: `documentations/POSTMAN_INTEGRATION_GUIDE.md`
- **Postman API Docs**: https://www.postman.com/postman/workspace/postman-public-workspace/documentation

---

## ✅ Summary

You now have:

1. ✅ **PostmanService** - Service class for Postman API
2. ✅ **PostmanSync Command** - Artisan command to generate/sync collections
3. ✅ **Demo Collection** - Ready-to-use Postman collection
4. ✅ **Complete Collection** - All 93 API endpoints
5. ✅ **Documentation** - Comprehensive guides

**Next Steps:**
1. Import collection into Postman
2. Configure environment variables
3. Start testing your API endpoints!

---

**Last Updated**: December 2025  
**Command**: `php artisan postman:sync`  
**Service**: `App\Services\PostmanService`

