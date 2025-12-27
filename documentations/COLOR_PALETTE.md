# نظام ألوان الموارد البشرية
# HR System Color Palette

## 🌿 الألوان المستخدمة / Color Scheme

### Forest (الغابة)
- **Forest Light** (`#428177`) - للعناصر التفاعلية والأزرار عند التمرير
- **Forest** (`#054239`) - اللون الأساسي للنظام
- **Forest Dark** (`#002623`) - للحدود والعناصر الداكنة

### Golden Wheat (القمح الذهبي)
- **Wheat Light** (`#EDEBE0`) - لون الخلفية الرئيسية
- **Wheat** (`#B9A779`) - اللون الثانوي
- **Wheat Dark** (`#988561`) - للعناصر الثانوية الداكنة

### Deep Umber (البني العميق)
- **Umber Light** (`#6B1F2A`) - للعناصر التحذيرية الفاتحة
- **Umber** (`#4A151E`) - لأزرار الحذف والتحذيرات
- **Umber Dark** (`#260F14`) - للعناصر التحذيرية الداكنة

### Charcoal (الفحم)
- **Charcoal Light** (`#FFFFFF`) - الأبيض
- **Charcoal** (`#3D3A3B`) - لون النص الثانوي
- **Charcoal Dark** (`#161616`) - لون النص الأساسي

## 🎨 استخدام الألوان / Color Usage

### Primary Elements (العناصر الأساسية)
- **Sidebar Background**: `forest` (#054239)
- **Main Background**: `background` / `wheat-light` (#EDEBE0)
- **Primary Buttons**: `forest` (#054239) with `forest-light` (#428177) on hover
- **Primary Text**: `text-primary` / `charcoal-dark` (#161616)
- **Secondary Text**: `text-secondary` / `charcoal` (#3D3A3B)

### Interactive Elements (العناصر التفاعلية)
- **Links**: `forest` (#054239) → `forest-light` (#428177) on hover
- **Active Menu Items**: `forest-light` (#428177)
- **Edit Buttons**: `forest` → `forest-light`
- **Delete Buttons**: `umber` (#4A151E) → `umber-light` (#6B1F2A)

### Status Indicators (مؤشرات الحالة)
- **Active/Success**: `forest-light` (#428177) with white text
- **Inactive/Neutral**: `wheat` (#B9A779) with `charcoal-dark` (#161616) text
- **Warning/Pending**: `wheat-dark` (#988561) with white text
- **Error/Rejected**: `umber` (#4A151E) with white text

### Form Elements (عناصر النماذج)
- **Focus Ring**: `forest` (#054239)
- **Border Cards**: Various colors from palette for visual distinction

## 📦 Tailwind Configuration

```javascript
colors: {
  'forest-light': '#428177',
  'forest': '#054239',
  'forest-dark': '#002623',
  'wheat-light': '#EDEBE0',
  'wheat': '#B9A779',
  'wheat-dark': '#988561',
  'umber-light': '#6B1F2A',
  'umber': '#4A151E',
  'umber-dark': '#260F14',
  'charcoal-light': '#FFFFFF',
  'charcoal': '#3D3A3B',
  'charcoal-dark': '#161616',
  'primary': '#054239',
  'primary-light': '#428177',
  'primary-dark': '#002623',
  'secondary': '#B9A779',
  'secondary-light': '#EDEBE0',
  'secondary-dark': '#988561',
  'background': '#EDEBE0',
  'text-primary': '#161616',
  'text-secondary': '#3D3A3B',
}
```

## 🔄 Updated Components

- ✅ `tailwind.config.js` - Color palette configuration
- ✅ `Layout.jsx` - Sidebar and navigation
- ✅ `Dashboard.jsx` - Stats cards and activity feeds
- ✅ `EmployeesPage.jsx` - Employee management
- ✅ `DepartmentsPage.jsx` - Department management
- ✅ `ServicesPage.jsx` - Service management
- ✅ `PerformancePage.jsx` - Performance tracking

## 🎯 Design Philosophy

The color palette creates a professional, nature-inspired aesthetic that is:
- **Calming**: Forest greens and wheat tones
- **Professional**: Deep, sophisticated colors
- **Accessible**: High contrast for readability
- **Cohesive**: Harmonious color relationships
- **Modern**: Contemporary design trends

---

تم تطبيق الألوان على جميع مكونات النظام بنجاح! ✨
All colors have been successfully applied to all system components! ✨

