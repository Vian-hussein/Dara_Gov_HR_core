import React, { useState, useEffect } from 'react';
import { useLanguage } from '../context/LanguageContext';
import { employeeService, departmentService } from '../services/apiService';
import StatCard from '../components/Common/StatCard';
import Loading from '../components/Common/Loading';

const Dashboard = () => {
    console.log('🏠 DASHBOARD PAGE RENDERING');
    const { t } = useLanguage();
    const [loading, setLoading] = useState(true);
    const [stats, setStats] = useState({
        totalEmployees: 0,
        activeEmployees: 0,
        onLeaveEmployees: 0,
        retiredEmployees: 0,
        totalDepartments: 0,
    });

    useEffect(() => {
        fetchDashboardData();
    }, []);

    const fetchDashboardData = async () => {
        try {
            setLoading(true);
            const [employeesRes, departmentsRes] = await Promise.all([
                employeeService.getAll(),
                departmentService.getAll(),
            ]);

            console.log('📊 Dashboard data received:', { employeesRes, departmentsRes });

            // Handle both array and object responses
            const employees = Array.isArray(employeesRes.data) 
                ? employeesRes.data 
                : (employeesRes.data?.data || []);
            
            const departments = Array.isArray(departmentsRes.data) 
                ? departmentsRes.data 
                : (departmentsRes.data?.data || []);

            console.log('📊 Processed data:', { 
                employeesCount: employees.length, 
                departmentsCount: departments.length 
            });

            setStats({
                totalEmployees: employees.length,
                activeEmployees: employees.filter(e => e.status === 'active').length,
                onLeaveEmployees: employees.filter(e => e.status === 'on_leave').length,
                retiredEmployees: employees.filter(e => e.status === 'retired').length,
                totalDepartments: departments.length,
            });
        } catch (error) {
            console.error('Error fetching dashboard data:', error);
            // Set default values on error
            setStats({
                totalEmployees: 0,
                activeEmployees: 0,
                onLeaveEmployees: 0,
                retiredEmployees: 0,
                totalDepartments: 0,
            });
        } finally {
            setLoading(false);
        }
    };

    if (loading) {
        return <Loading />;
    }

    return (
        <div>
            <div className="page-header">
                <h1 className="page-title">{t('dashboard')}</h1>
                <p className="page-subtitle">نظرة عامة على النظام</p>
            </div>

            <div className="dashboard-grid">
                <StatCard
                    icon="👥"
                    label={t('totalEmployees')}
                    value={stats.totalEmployees}
                    color="primary"
                />
                <StatCard
                    icon="✅"
                    label={t('activeEmployees')}
                    value={stats.activeEmployees}
                    color="success"
                />
                <StatCard
                    icon="🏖️"
                    label={t('onLeaveEmployees')}
                    value={stats.onLeaveEmployees}
                    color="warning"
                />
                <StatCard
                    icon="👴"
                    label={t('retiredEmployees')}
                    value={stats.retiredEmployees}
                    color="danger"
                />
                <StatCard
                    icon="🏢"
                    label={t('totalDepartments')}
                    value={stats.totalDepartments}
                    color="primary"
                />
            </div>

            <div className="mt-4" style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(300px, 1fr))', gap: '1.5rem' }}>
                <div className="card">
                    <div className="card-header">
                        <h3>توزيع الموظفين حسب الحالة</h3>
                    </div>
                    <div style={{ padding: '1rem 0' }}>
                        <div style={{ display: 'flex', flexDirection: 'column', gap: '0.75rem' }}>
                            {[
                                { label: t('active'), value: stats.activeEmployees, color: 'var(--success)' },
                                { label: t('onLeave'), value: stats.onLeaveEmployees, color: 'var(--warning)' },
                                { label: t('retired'), value: stats.retiredEmployees, color: 'var(--danger)' },
                            ].map((item, index) => (
                                <div key={index}>
                                    <div className="flex justify-between mb-1">
                                        <span className="text-secondary" style={{ fontSize: '0.875rem' }}>{item.label}</span>
                                        <span style={{ fontWeight: '600' }}>{item.value}</span>
                                    </div>
                                    <div style={{ 
                                        height: '8px', 
                                        backgroundColor: 'var(--background)', 
                                        borderRadius: '4px',
                                        overflow: 'hidden'
                                    }}>
                                        <div style={{ 
                                            height: '100%', 
                                            width: `${(item.value / stats.totalEmployees * 100) || 0}%`,
                                            backgroundColor: item.color,
                                            transition: 'width 0.3s ease'
                                        }}></div>
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>
                </div>

                <div className="card">
                    <div className="card-header">
                        <h3>الأنشطة الأخيرة</h3>
                    </div>
                    <div style={{ padding: '1rem 0' }}>
                        <div style={{ display: 'flex', flexDirection: 'column', gap: '1rem' }}>
                            <div style={{ display: 'flex', gap: '0.75rem', alignItems: 'flex-start' }}>
                                <div style={{ 
                                    width: '8px', 
                                    height: '8px', 
                                    borderRadius: '50%', 
                                    backgroundColor: 'var(--primary)',
                                    marginTop: '0.5rem'
                                }}></div>
                                <div style={{ flex: 1 }}>
                                    <p style={{ fontSize: '0.875rem', marginBottom: '0.25rem' }}>
                                        تم إضافة موظف جديد
                                    </p>
                                    <p style={{ fontSize: '0.75rem', color: 'var(--text-secondary)' }}>
                                        منذ ساعة واحدة
                                    </p>
                                </div>
                            </div>
                            <div style={{ display: 'flex', gap: '0.75rem', alignItems: 'flex-start' }}>
                                <div style={{ 
                                    width: '8px', 
                                    height: '8px', 
                                    borderRadius: '50%', 
                                    backgroundColor: 'var(--success)',
                                    marginTop: '0.5rem'
                                }}></div>
                                <div style={{ flex: 1 }}>
                                    <p style={{ fontSize: '0.875rem', marginBottom: '0.25rem' }}>
                                        تمت الموافقة على طلب إجازة
                                    </p>
                                    <p style={{ fontSize: '0.75rem', color: 'var(--text-secondary)' }}>
                                        منذ 3 ساعات
                                    </p>
                                </div>
                            </div>
                            <div style={{ display: 'flex', gap: '0.75rem', alignItems: 'flex-start' }}>
                                <div style={{ 
                                    width: '8px', 
                                    height: '8px', 
                                    borderRadius: '50%', 
                                    backgroundColor: 'var(--warning)',
                                    marginTop: '0.5rem'
                                }}></div>
                                <div style={{ flex: 1 }}>
                                    <p style={{ fontSize: '0.875rem', marginBottom: '0.25rem' }}>
                                        تحديث بيانات الإدارة
                                    </p>
                                    <p style={{ fontSize: '0.75rem', color: 'var(--text-secondary)' }}>
                                        منذ 5 ساعات
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
};

export default Dashboard;


