# HR Management System - React UI Documentation

## 🎨 Color Theme

The application uses a professional color palette based on Syrian cultural elements:

### Colors
- **Primary**: Forest (#054239) - Main brand color
- **Secondary**: Golden Wheat (#B9A779) - Accent color
- **Background**: Golden Wheat Light (#EDEBE0) - Page background
- **Text Primary**: Charcoal Dark (#161616) - Main text
- **Text Secondary**: Charcoal (#3D3A3B) - Secondary text

### Full Palette
```css
Forest: #428177 (light), #054239 (base), #002623 (dark)
Golden Wheat: #EDEBE0 (light), #B9A779 (base), #988561 (dark)
Deep Umber: #6B1F2A (light), #4A151E (base), #260F14 (dark)
Charcoal: #FFFFFF (light), #3D3A3B (base), #161616 (dark)
```

## 📁 Project Structure

```
resources/
├── css/
│   ├── app.css          # Main CSS import file
│   ├── theme.css        # Color variables & base styles
│   └── layout.css       # Layout-specific styles
│
└── js/
    ├── app.jsx          # Main React app with routing
    │
    ├── components/
    │   ├── Common/      # Reusable components
    │   │   ├── Loading.jsx
    │   │   ├── Modal.jsx
    │   │   ├── DataTable.jsx
    │   │   ├── StatusBadge.jsx
    │   │   └── StatCard.jsx
    │   │
    │   └── Layout/      # Layout components
    │       ├── MainLayout.jsx
    │       ├── Sidebar.jsx
    │       └── Topbar.jsx
    │
    ├── context/
    │   └── LanguageContext.jsx  # i18n context
    │
    ├── pages/
    │   ├── Dashboard.jsx
    │   ├── Employees/
    │   │   ├── EmployeeList.jsx
    │   │   └── EmployeeForm.jsx
    │   └── Departments/
    │       └── DepartmentList.jsx
    │
    └── services/
        └── apiService.js   # API integration
```

## 🚀 Getting Started

### 1. Install Dependencies

```bash
npm install
```

### 2. Start Development Server

```bash
npm run dev
```

### 3. Build for Production

```bash
npm run build
```

## 🔑 Key Features

### ✅ Complete CRUD Operations
- **Employees**: Full CRUD with advanced search and filtering
- **Departments**: CRUD with modal interface
- **More modules coming soon**

### ✅ Responsive Design
- Mobile-first approach
- Collapsible sidebar on mobile
- Adaptive layouts

### ✅ Bilingual Support (RTL/LTR)
- Arabic (RTL) - Default
- English (LTR)
- Easy language switching
- Full RTL support in CSS

### ✅ Modern UI Components
- Reusable DataTable
- Modal dialogs
- Loading states
- Status badges
- Statistics cards

### ✅ API Integration
- Axios-based service layer
- Error handling
- Request/response interceptors
- Generic CRUD services

## 📱 Pages Overview

### 1. Dashboard (`/`)
- Statistics cards showing:
  - Total Employees
  - Active Employees
  - Employees on Leave
  - Retired Employees
  - Total Departments
- Status distribution chart
- Recent activities feed

### 2. Employee Management (`/employees`)
- **List View**:
  - Search by name or national ID
  - Filter by status
  - Sortable table
  - Quick actions (edit/delete)
  
- **Create/Edit Form** (`/employees/create`, `/employees/:id/edit`):
  - Personal information
  - Contact details
  - Employment information
  - Department assignment
  - Form validation

### 3. Department Management (`/departments`)
- List view with CRUD operations
- Modal-based create/edit
- Hierarchical structure support
- Parent department selection

## 🎨 UI Components

### Layout Components

#### Sidebar
```jsx
<Sidebar isOpen={sidebarOpen} onClose={handleClose} />
```
- Collapsible navigation menu
- Active route highlighting
- Icon-based menu items
- Mobile-responsive

#### Topbar
```jsx
<Topbar onMenuToggle={handleMenuToggle} />
```
- Breadcrumb navigation
- Language switcher
- User menu
- Mobile menu toggle

### Common Components

#### Loading
```jsx
<Loading message="Loading..." />
```

#### Modal
```jsx
<Modal 
  isOpen={isOpen} 
  onClose={handleClose}
  title="Modal Title"
  size="md"
  footer={<button>Save</button>}
>
  {children}
</Modal>
```

#### DataTable
```jsx
<DataTable
  columns={columns}
  data={data}
  onRowClick={handleRowClick}
  actions={(row) => <button>Edit</button>}
/>
```

#### StatusBadge
```jsx
<StatusBadge status="active" />
```

#### StatCard
```jsx
<StatCard
  icon="👥"
  label="Total Employees"
  value={120}
  change={5}
  color="primary"
/>
```

## 🌐 Internationalization

### Using Language Context

```jsx
import { useLanguage } from '../context/LanguageContext';

const MyComponent = () => {
  const { t, language, toggleLanguage } = useLanguage();
  
  return <div>{t('employees')}</div>;
};
```

### Adding New Translations

Edit `resources/js/context/LanguageContext.jsx`:

```javascript
const translations = {
  ar: {
    myKey: 'القيمة بالعربية',
  },
  en: {
    myKey: 'Value in English',
  },
};
```

## 🔗 API Integration

### Using API Services

```javascript
import { employeeService } from '../services/apiService';

// Get all employees
const response = await employeeService.getAll();

// Get one employee
const response = await employeeService.getOne(id);

// Create employee
const response = await employeeService.create(data);

// Update employee
const response = await employeeService.update(id, data);

// Delete employee
await employeeService.delete(id);

// Custom endpoints
const response = await employeeService.getByStatus('active');
```

### Creating New Services

```javascript
export const myService = {
  ...createCRUDService('my-resource'),
  customMethod: () => api.get('/my-resource/custom'),
};
```

## 🎯 Next Steps

### Immediate Tasks
1. ✅ Dashboard - **Done**
2. ✅ Employees CRUD - **Done**
3. ✅ Departments CRUD - **Done**
4. ⏳ Offices CRUD - Placeholder ready
5. ⏳ Positions CRUD - Placeholder ready
6. ⏳ Classifications CRUD - Placeholder ready

### Future Enhancements
- [ ] Employee detail view
- [ ] Advanced search and filters
- [ ] Bulk operations
- [ ] Export to Excel/PDF
- [ ] File uploads
- [ ] Notifications
- [ ] User authentication
- [ ] Role-based access control
- [ ] Data visualization charts
- [ ] Print functionality

## 🎨 Customization

### Changing Colors

Edit `resources/css/theme.css`:

```css
:root {
  --primary: #YOUR_COLOR;
  --secondary: #YOUR_COLOR;
  /* ... */
}
```

### Adding New Styles

Create a new CSS file or add to `resources/css/app.css`:

```css
.my-custom-class {
  /* Your styles */
}
```

## 📦 Dependencies

```json
{
  "react": "^18.2.0",
  "react-dom": "^18.2.0",
  "react-router-dom": "^6.21.1",
  "axios": "^1.6.4",
  "vite": "^5.0",
  "@vitejs/plugin-react": "^4.2.1"
}
```

## 🐛 Troubleshooting

### API Connection Issues
- Ensure Laravel backend is running
- Check API routes in `routes/api.php`
- Verify CORS settings in `config/cors.php`

### Build Errors
```bash
# Clear node modules and reinstall
rm -rf node_modules package-lock.json
npm install

# Clear Vite cache
npm run build -- --force
```

### Styling Issues
```bash
# Clear browser cache
# Hard refresh (Ctrl+Shift+R or Cmd+Shift+R)
```

## 📚 Resources

- [React Documentation](https://react.dev/)
- [React Router](https://reactrouter.com/)
- [Axios](https://axios-http.com/)
- [Vite](https://vitejs.dev/)

---

**Built with ❤️ for Syrian Government HR Management**


