# Employee Management System - Daraa, Syria

## 🎯 Current Status: Clean Slate

This project has been reset to a clean state with only the database structure and schema visualizer intact.

## ✅ What's Available

### Database Structure
All migration files are intact and have been applied. The database includes:

**Main Tables:**
- `departments` - Department information
- `employees` - Employee records
- `offices` - Office locations
- `positions` - Job positions
- `occupations` - Employee position assignments
- `bank_accounts` - Employee banking details
- `addresses` - Employee addresses
- `contacts` - Contact information
- `spouses` - Spouse information
- `children` - Children information
- `training_courses` - Training course records
- `assignment_types` - Types of assignments

**Many-to-Many Relationship Tables:**
- `certificates` - Education certificates (with `education_level`)
- `leaves` - Leave/vacation records
- `classifications` - Employee classifications
- `languages` - Languages known
- `citizenships` - Citizenship records
- `bonuses` - Bonus records
- `changes` - Employee change records

**Pivot Tables:**
- `certificate_employee` (includes: obtained_date, institution, expiry_date, scope)
- `employee_leave`
- `classification_employee` (includes: assigned_date, document_number)
- `employee_language`
- `citizenship_employee`
- `bonus_employee`
- `change_employee`

### Schema Visualizer
- **Frontend Component**: `resources/js/components/SchemaVisualizer.jsx`
- **Backend Controller**: `app/Http/Controllers/Api/SchemaController.php`
- **Route**: `/schema` (API) and `/` or `/schema-visualizer` (Frontend)
- **Feature**: Interactive visualization of database schema showing tables, columns, and relationships

## 🚀 Getting Started

### Start the Development Server
```bash
# Start Laravel backend
php artisan serve

# Start Vite frontend (in a new terminal)
npm run dev
```

### View Schema Visualizer
Open your browser and navigate to:
- `http://localhost:8000/` or
- `http://localhost:8000/schema-visualizer`

## 📁 Project Structure

```
db_demo_gov/
├── app/
│   └── Http/
│       └── Controllers/
│           ├── Controller.php (Base controller)
│           └── Api/
│               └── SchemaController.php (Schema API)
├── database/
│   ├── migrations/ (All migration files intact)
│   └── seeders/
│       └── DatabaseSeeder.php (Empty - ready for your seeds)
├── resources/
│   └── js/
│       ├── components/
│       │   └── SchemaVisualizer.jsx
│       ├── pages/
│       │   └── SchemaVisualizerPage.jsx
│       ├── services/
│       │   └── api.js (Empty - ready for your API services)
│       └── app.jsx (Minimal router setup)
├── routes/
│   ├── api.php (Empty - ready for your API routes)
│   └── web.php (Schema route + SPA catch-all)
└── app/Models/
    └── User.php (Laravel auth user model)
```

## 🎨 Next Steps

You can now start building your application from scratch with a clean database structure:

1. **Create Models**: Generate Eloquent models for your tables
   ```bash
   php artisan make:model ModelName
   ```

2. **Create Controllers**: Build API controllers for CRUD operations
   ```bash
   php artisan make:controller ModelNameController --api
   ```

3. **Define Routes**: Add API routes in `routes/api.php`

4. **Build Frontend**: Create React components and pages in `resources/js/`

5. **Create Seeders**: Populate database with test data
   ```bash
   php artisan make:seeder ModelNameSeeder
   ```

## 🗄️ Database

The database structure is fully set up and migrated. You can:
- View the schema using the visualizer
- Start creating seeders to populate data
- Begin building your API endpoints

## 📝 Notes

- All previous models, controllers, and frontend pages have been removed
- Only the migration files and schema visualizer have been preserved
- The database is fresh and ready for development
- Ready to implement your employee management system from the ground up

---

**Last Reset**: November 1, 2025
**Database**: MySQL
**Framework**: Laravel 11 + React + Vite
**Location**: Daraa, Syria Government Employee Management
