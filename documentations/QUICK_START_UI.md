# 🚀 Quick Start Guide - HR Management React UI

## ✨ What's Been Created

A complete, modern React UI for your HR Management System with:
- ✅ Professional color theme (Forest Green, Golden Wheat)
- ✅ Full RTL/LTR support (Arabic/English)
- ✅ Responsive design (mobile-friendly)
- ✅ Complete CRUD for Employees & Departments
- ✅ Dashboard with statistics
- ✅ Reusable components
- ✅ API integration layer

---

## 🎯 Quick Start (3 Steps)

### 1. Start the Development Server

```bash
npm run dev
```

### 2. Start Laravel Backend

In a separate terminal:

```bash
php artisan serve
```

### 3. Open Your Browser

Navigate to: `http://localhost:5173` (or the URL shown by Vite)

---

## 📱 Features Overview

### 🏠 Dashboard
- **Statistics Cards**: Total employees, active, on leave, retired, total departments
- **Visual Distribution**: Employee status breakdown
- **Recent Activities**: Activity timeline

### 👥 Employee Management
- **List View**: Search, filter by status, sortable table
- **Create/Edit**: Comprehensive form with validation
- **Quick Actions**: Edit and delete buttons
- **Fields Supported**:
  - Personal info (names, national ID, personal ID)
  - Contact (email, phone)
  - Birth date, gender
  - Employment (department, hire date, status)

### 🏢 Department Management
- **Modal-based CRUD**: Quick create/edit in modal
- **Hierarchical Support**: Parent department selection
- **Clean Interface**: Table view with actions

---

## 🎨 Color Theme

Your custom Syrian-inspired color palette:

```css
Primary (Forest): #054239
Secondary (Golden Wheat): #B9A779
Background: #EDEBE0
Text: #161616 & #3D3A3B
```

**Status Colors**:
- Success (Active): #428177
- Warning (On Leave): #B9A779
- Danger (Terminated/Retired): #6B1F2A

---

## 🌍 Language Support

**Switch Between Arabic & English**:
- Click the language buttons in the top-right corner
- **ع** for Arabic (RTL)
- **EN** for English (LTR)

---

## 📁 Project Structure

```
resources/
├── css/
│   ├── theme.css      ← Colors & base styles
│   ├── layout.css     ← Layout styles
│   └── app.css        ← Main import file
│
└── js/
    ├── app.jsx        ← Main app entry
    ├── components/    ← Reusable UI components
    ├── context/       ← Language context
    ├── pages/         ← Page components
    └── services/      ← API integration
```

---

## 🔧 Available Routes

| Route | Description |
|-------|-------------|
| `/` | Dashboard |
| `/employees` | Employee list |
| `/employees/create` | Create new employee |
| `/employees/:id/edit` | Edit employee |
| `/departments` | Department list |
| `/offices` | Offices (placeholder) |
| `/positions` | Positions (placeholder) |
| `/classifications` | Classifications (placeholder) |
| `/services` | Services (placeholder) |
| `/leaves` | Leaves (placeholder) |
| `/attendance` | Attendance (placeholder) |
| `/reports` | Reports (placeholder) |
| `/settings` | Settings (placeholder) |

---

## 🎯 Next Steps

### Immediate Use
1. ✅ **Start using** the Dashboard, Employees, and Departments modules
2. ✅ **Test** CRUD operations
3. ✅ **Switch languages** to test RTL/LTR

### Add More Modules
Copy the pattern from `EmployeeList.jsx` or `DepartmentList.jsx` to create:
- Offices management
- Positions management
- Classifications management
- Services management
- Leave management

### Customize
1. **Colors**: Edit `resources/css/theme.css`
2. **Translations**: Edit `resources/js/context/LanguageContext.jsx`
3. **Logo**: Update sidebar logo in `Sidebar.jsx`

---

## 🔗 API Integration

All API calls go through `resources/js/services/apiService.js`:

```javascript
import { employeeService } from '../services/apiService';

// Example usage
const employees = await employeeService.getAll();
const employee = await employeeService.getOne(id);
await employeeService.create(data);
await employeeService.update(id, data);
await employeeService.delete(id);
```

---

## 📦 Tech Stack

- **React 18** - UI framework
- **React Router 6** - Routing
- **Axios** - HTTP client
- **Vite** - Build tool
- **Custom CSS** - Styling (no framework dependencies)

---

## 🐛 Troubleshooting

### Port Already in Use
```bash
# Kill process on port 5173
npx kill-port 5173
npm run dev
```

### API Not Connecting
1. Ensure Laravel is running: `php artisan serve`
2. Check API routes: `php artisan route:list`
3. Verify CORS settings in `config/cors.php`

### Styling Not Loading
```bash
# Hard refresh browser
# Windows/Linux: Ctrl + Shift + R
# Mac: Cmd + Shift + R
```

### Build Errors
```bash
# Clear and reinstall
rm -rf node_modules package-lock.json
npm install
```

---

## 📝 Common Tasks

### Add New Page

1. Create page component in `resources/js/pages/`
2. Add route in `resources/js/app.jsx`
3. Add navigation item in `Sidebar.jsx`

### Add New Translation

Edit `LanguageContext.jsx`:

```javascript
ar: { myKey: 'النص بالعربية' },
en: { myKey: 'Text in English' }
```

Use in component:

```javascript
const { t } = useLanguage();
return <div>{t('myKey')}</div>;
```

### Add New API Service

Edit `apiService.js`:

```javascript
export const myService = {
  ...createCRUDService('my-endpoint'),
  customMethod: () => api.get('/my-endpoint/custom'),
};
```

---

## 🎨 UI Components Available

### Layout
- `<Sidebar />` - Navigation sidebar
- `<Topbar />` - Top navigation bar
- `<MainLayout />` - Main layout wrapper

### Common
- `<Loading />` - Loading spinner
- `<Modal />` - Modal dialog
- `<DataTable />` - Data table with actions
- `<StatusBadge />` - Status indicator
- `<StatCard />` - Statistics card

### Usage Example

```jsx
<DataTable
  columns={[
    { label: 'Name', field: 'name' },
    { label: 'Status', field: 'status', render: (val) => <StatusBadge status={val} /> }
  ]}
  data={employees}
  onRowClick={handleRowClick}
  actions={(row) => (
    <>
      <button onClick={() => handleEdit(row)}>Edit</button>
      <button onClick={() => handleDelete(row.id)}>Delete</button>
    </>
  )}
/>
```

---

## 📚 Documentation

- **Complete API Docs**: `API_DOCUMENTATION.md`
- **Models & Relationships**: `MODELS_AND_RELATIONSHIPS.md`
- **CRUD Summary**: `CRUD_OPERATIONS_SUMMARY.md`
- **UI Guide**: `HR_UI_README.md`

---

## ✅ Checklist

- [x] Install dependencies
- [x] Theme configured with custom colors
- [x] Layout components created
- [x] Dashboard implemented
- [x] Employee CRUD implemented
- [x] Department CRUD implemented
- [x] API integration configured
- [x] Bilingual support (AR/EN)
- [x] Responsive design
- [ ] Authentication (next step)
- [ ] More modules (next step)
- [ ] Advanced features (next step)

---

## 🎉 You're Ready!

Your HR Management System UI is fully configured and ready to use!

**Start developing**:
```bash
npm run dev
```

**Build for production**:
```bash
npm run build
```

---

**Need Help?** Check the documentation files or inspect the existing components for examples.

**Happy Coding! 🚀**


