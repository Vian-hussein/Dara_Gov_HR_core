# Postman Integration Guide

This guide explains how to integrate your HR Management System with Postman for API testing and documentation.

## 📋 Table of Contents

1. [Setup](#setup)
2. [Getting Postman API Key](#getting-postman-api-key)
3. [Configuration](#configuration)
4. [Usage](#usage)
5. [Commands](#commands)
6. [Export Collections](#export-collections)

---

## 🔧 Setup

### Step 1: Get Postman API Key

1. **Sign in to Postman:**
   - Go to: https://web.postman.co/
   - Sign in with your account

2. **Generate API Key:**
   - Go to: https://web.postman.co/settings/me/api-keys
   - Click **"Generate API Key"**
   - Copy the API key (you'll only see it once)

### Step 2: Configure Environment Variables

Add to your `.env` file:

```env
POSTMAN_API_KEY=your_postman_api_key_here
```

---

## 🚀 Usage

### Export Collection to JSON File (No API Key Required)

```bash
# Export all API routes to a Postman collection JSON file
php artisan postman:sync --export

# Custom collection name and file path
php artisan postman:sync --export --collection="HR API" --file="documentations/HR_API.json"
```

### Sync to Postman Cloud (Requires API Key)

```bash
# Sync all routes to Postman
php artisan postman:sync --collection="HR Management System API"

# Custom base URL
php artisan postman:sync --collection="HR API" --base-url="https://api.example.com"
```

---

## 📡 Commands

### `postman:sync`

Sync Laravel API routes to Postman collection.

**Options:**
- `--collection`: Collection name (default: "HR Management System API")
- `--base-url`: Base URL variable (default: "{{base_url}}")
- `--export`: Export to JSON file instead of syncing to Postman
- `--file`: Output file path for export

**Examples:**

```bash
# Export to JSON file
php artisan postman:sync --export

# Sync to Postman cloud
php artisan postman:sync --collection="HR API"

# Export with custom name and path
php artisan postman:sync --export --collection="Complete API" --file="api/complete.json"
```

---

## 📦 Export Collections

### Generate Collection JSON Files

The `--export` flag allows you to generate Postman collection JSON files without needing a Postman API key:

```bash
# Generate main collection
php artisan postman:sync --export --collection="HR Management System API"

# Generate specific module collections
php artisan postman:sync --export --collection="Employee API" --file="documentations/Employee_API.json"
php artisan postman:sync --export --collection="Leave Management API" --file="documentations/Leave_API.json"
```

### Import to Postman

1. Open Postman
2. Click **"Import"** button
3. Select **"File"** tab
4. Choose the generated JSON file
5. Click **"Import"**

---

## 🔄 Auto-Sync Workflow

### Option 1: Manual Export

```bash
# Generate collection file
php artisan postman:sync --export

# Import manually in Postman
```

### Option 2: Cloud Sync (Requires API Key)

```bash
# Sync directly to Postman workspace
php artisan postman:sync --collection="HR Management System API"
```

---

## 📚 Collection Structure

The generated collection includes:

- **All API Routes**: Automatically discovered from Laravel routes
- **Standard Headers**: Accept and Content-Type headers
- **Base URL Variable**: Uses `{{base_url}}` for easy environment switching
- **Route Names**: Formatted as readable request names

### Example Collection Structure

```json
{
  "info": {
    "name": "HR Management System API",
    "description": "Auto-generated collection",
    "schema": "https://schema.getpostman.com/json/collection/v2.1.0/collection.json"
  },
  "item": [
    {
      "name": "Get All Departments",
      "request": {
        "method": "GET",
        "url": {
          "raw": "{{base_url}}/api/departments"
        }
      }
    }
  ]
}
```

---

## 🛠️ Advanced Usage

### Custom Base URL

```bash
php artisan postman:sync --base-url="https://api.hr-system.local"
```

### Multiple Collections

```bash
# Core HR endpoints
php artisan postman:sync --export --collection="Core HR API" --file="documentations/Core_HR_API.json"

# Leave Management endpoints
php artisan postman:sync --export --collection="Leave API" --file="documentations/Leave_API.json"
```

---

## 🔍 Troubleshooting

### Issue: "Postman API key not configured"
- **Solution**: Add `POSTMAN_API_KEY` to your `.env` file, or use `--export` flag

### Issue: "Failed to sync collection"
- **Solution**: 
  - Verify your API key is correct
  - Check your Postman account has workspace access
  - Try exporting to JSON file instead

### Issue: "Collection not found"
- **Solution**: The command will create a new collection if it doesn't exist

---

## 📝 Notes

- **Export Mode**: Works without Postman API key - generates JSON files
- **Cloud Sync**: Requires valid Postman API key
- **Route Discovery**: Automatically discovers all routes starting with `api/`
- **Updates**: Existing collections are updated, new ones are created

---

## 🔗 Additional Resources

- [Postman API Documentation](https://www.postman.com/postman/workspace/postman-public-workspace/documentation/12959542-c8142d51-e97c-46b6-bd77-52c667e1c658)
- [Postman Collection Format](https://schema.getpostman.com/json/collection/v2.1.0/docs/index.html)

---

**Last Updated**: December 2025  
**Service**: `App\Services\PostmanService`  
**Command**: `php artisan postman:sync`

