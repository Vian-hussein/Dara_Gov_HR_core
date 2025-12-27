import React from 'react';
import ReactDOM from 'react-dom/client';
import { BrowserRouter, Routes, Route } from 'react-router-dom';
import { LanguageProvider } from './context/LanguageContext';
import MainLayout from './components/Layout/MainLayout';
import Dashboard from './pages/Dashboard';
import EmployeeList from './pages/Employees/EmployeeList';
import EmployeeForm from './pages/Employees/EmployeeForm';
import EmployeeDetail from './pages/Employees/EmployeeDetail';
import DepartmentList from './pages/Departments/DepartmentList';
import DepartmentDetail from './pages/Departments/DepartmentDetail';
import DepartmentTypeList from './pages/DepartmentTypes/DepartmentTypeList';
import DepartmentTypeForm from './pages/DepartmentTypes/DepartmentTypeForm';
import DepartmentTypeDetail from './pages/DepartmentTypes/DepartmentTypeDetail';
import LeaveList from './pages/Leaves/LeaveList';
import LeaveForm from './pages/Leaves/LeaveForm';
import LeaveDetail from './pages/Leaves/LeaveDetail';
import LeaveTypeList from './pages/LeaveTypes/LeaveTypeList';
import LeaveTypeForm from './pages/LeaveTypes/LeaveTypeForm';
import LeaveTypeDetail from './pages/LeaveTypes/LeaveTypeDetail';
import AssignmentTypeList from './pages/AssignmentTypes/AssignmentTypeList';
import AssignmentTypeForm from './pages/AssignmentTypes/AssignmentTypeForm';
import AssignmentList from './pages/Assignments/AssignmentList';
import AssignmentForm from './pages/Assignments/AssignmentForm';
import ClassificationList from './pages/Classifications/ClassificationList';
import ClassificationForm from './pages/Classifications/ClassificationForm';
import ClassificationDetail from './pages/Classifications/ClassificationDetail';
import SchemaVisualizerPage from './pages/SchemaVisualizerPage';
import '../css/app.css';

const App = () => {
    console.log('⚛️ APP COMPONENT RENDERING');
    console.log('🌍 Current window.location.pathname:', window.location.pathname);
    console.log('🌍 Current window.location.href:', window.location.href);

    return (
        <LanguageProvider>
            <BrowserRouter>
                <Routes>
                    <Route path="/" element={<MainLayout />}>
                        <Route index element={<Dashboard />} />
                        <Route path="employees" element={<EmployeeList />} />
                        <Route path="employees/create" element={<EmployeeForm />} />
                        <Route path="employees/:id" element={<EmployeeDetail />} />
                        <Route path="employees/:id/edit" element={<EmployeeForm />} />
                        <Route path="departments" element={<DepartmentList />} />
                        <Route path="departments/:id" element={<DepartmentDetail />} />
                        <Route path="department-types" element={<DepartmentTypeList />} />
                        <Route path="department-types/create" element={<DepartmentTypeForm />} />
                        <Route path="department-types/:id" element={<DepartmentTypeDetail />} />
                        <Route path="department-types/:id/edit" element={<DepartmentTypeForm />} />
                        <Route path="leaves" element={<LeaveList />} />
                        <Route path="leaves/create" element={<LeaveForm />} />
                        <Route path="leaves/:id" element={<LeaveDetail />} />
                        <Route path="leaves/:id/edit" element={<LeaveForm />} />
                        <Route path="leave-types" element={<LeaveTypeList />} />
                        <Route path="leave-types/create" element={<LeaveTypeForm />} />
                        <Route path="leave-types/:id" element={<LeaveTypeDetail />} />
                        <Route path="leave-types/:id/edit" element={<LeaveTypeForm />} />
                        <Route path="assignment-types" element={<AssignmentTypeList />} />
                        <Route path="assignment-types/create" element={<AssignmentTypeForm />} />
                        <Route path="assignment-types/:id/edit" element={<AssignmentTypeForm />} />
                        <Route path="assignments" element={<AssignmentList />} />
                        <Route path="assignments/create" element={<AssignmentForm />} />
                        <Route path="assignments/:id/edit" element={<AssignmentForm />} />
                        <Route path="schema" element={<SchemaVisualizerPage />} />
                        <Route path="offices" element={<div className="page-header"><h1 className="page-title">المكاتب</h1><p>قريباً...</p></div>} />
                        <Route path="positions" element={<div className="page-header"><h1 className="page-title">المناصب</h1><p>قريباً...</p></div>} />
                        <Route path="classifications" element={<ClassificationList />} />
                        <Route path="classifications/create" element={<ClassificationForm />} />
                        <Route path="classifications/:id" element={<ClassificationDetail />} />
                        <Route path="classifications/:id/edit" element={<ClassificationForm />} />
                        <Route path="services" element={<div className="page-header"><h1 className="page-title">الخدمات</h1><p>قريباً...</p></div>} />
                        <Route path="attendance" element={<div className="page-header"><h1 className="page-title">الحضور</h1><p>قريباً...</p></div>} />
                        <Route path="reports" element={<div className="page-header"><h1 className="page-title">التقارير</h1><p>قريباً...</p></div>} />
                        <Route path="settings" element={<div className="page-header"><h1 className="page-title">الإعدادات</h1><p>قريباً...</p></div>} />
                        <Route path="*" element={<div className="page-header"><h1 className="page-title">404</h1><p>الصفحة غير موجودة</p></div>} />
                    </Route>
                </Routes>
            </BrowserRouter>
        </LanguageProvider>
    );
};

ReactDOM.createRoot(document.getElementById('app')).render(
    <React.StrictMode>
        <App />
    </React.StrictMode>
);
