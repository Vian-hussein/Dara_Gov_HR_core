# 🚀 البدء السريع - نظام إدارة الموظفين

## خطوتان فقط للبدء!

### 1️⃣ إنشاء قاعدة البيانات

افتح MySQL أو phpMyAdmin وقم بتنفيذ:

```sql
CREATE DATABASE db_demo_gov CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 2️⃣ تشغيل الأوامر التالية

```bash
# تشغيل الترحيلات
php artisan migrate

# ملء قاعدة البيانات بالبيانات التجريبية
php artisan db:seed

# تشغيل الخادم
php artisan serve
```

### 3️⃣ افتح المتصفح

انتقل إلى: **http://localhost:8000**

---

## 🎉 مبروك! النظام جاهز

ستجد:
- ✅ 10 موظفين من درعا
- ✅ 4 أقسام حكومية
- ✅ جميع البيانات المرتبطة
- ✅ واجهة عربية كاملة

---

## 📖 للمزيد من المعلومات

- **دليل الإعداد الكامل**: اقرأ `SETUP_INSTRUCTIONS.md`
- **دليل الاستخدام**: اقرأ `DASHBOARD_GUIDE.md`
- **ملخص المشروع**: اقرأ `PROJECT_SUMMARY.md`

---

## ⚠️ في حال واجهت مشكلة

### قاعدة البيانات غير موجودة؟
```sql
CREATE DATABASE db_demo_gov;
```

### خطأ في الاتصال؟
تحقق من ملف `.env`:
```
DB_DATABASE=db_demo_gov
DB_USERNAME=root
DB_PASSWORD=
```

### البيانات لا تظهر؟
```bash
php artisan migrate:fresh --seed
```

---

**استمتع باستخدام النظام! 🎊**


