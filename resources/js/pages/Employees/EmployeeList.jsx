import React, { useState, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import { useLanguage } from '../../context/LanguageContext';
import { employeeService } from '../../services/apiService';
import DataTable from '../../components/Common/DataTable';
import StatusBadge from '../../components/Common/StatusBadge';
import Loading from '../../components/Common/Loading';

const EmployeeList = () => {
    console.log('👥 EMPLOYEE LIST PAGE RENDERING');
    const { t } = useLanguage();
    const navigate = useNavigate();
    const [employees, setEmployees] = useState([]);
    const [loading, setLoading] = useState(true);
    const [search, setSearch] = useState('');
    const [statusFilter, setStatusFilter] = useState('');

    useEffect(() => {
        fetchEmployees();
    }, []);

    const fetchEmployees = async () => {
        try {
            setLoading(true);
            const response = await employeeService.getAll();
            setEmployees(response.data.data || response.data);
        } catch (error) {
            console.error('Error fetching employees:', error);
        } finally {
            setLoading(false);
        }
    };

    const handleDelete = async (id) => {
        if (window.confirm(t('deleteConfirm'))) {
            try {
                await employeeService.delete(id);
                fetchEmployees();
                alert(t('deleteSuccess'));
            } catch (error) {
                console.error('Error deleting employee:', error);
                alert(t('error'));
            }
        }
    };

    const filteredEmployees = employees.filter(emp => {
        const matchesSearch = search === '' || 
            emp.first_name?.toLowerCase().includes(search.toLowerCase()) ||
            emp.last_name?.toLowerCase().includes(search.toLowerCase()) ||
            emp.national_id?.includes(search);
        
        const matchesStatus = statusFilter === '' || emp.status === statusFilter;
        
        return matchesSearch && matchesStatus;
    });

    const columns = [
        {
            label: t('nationalId'),
            field: 'national_id',
        },
        {
            label: t('firstName'),
            field: 'first_name',
        },
        {
            label: t('lastName'),
            field: 'last_name',
        },
        {
            label: t('department'),
            field: 'department',
            render: (value, row) => row.department?.name || '-',
        },
        {
            label: t('status'),
            field: 'status',
            render: (value) => <StatusBadge status={value} />,
        },
    ];

    if (loading) {
        return <Loading />;
    }

    return (
        <div>
            <div className="page-header">
                <h1 className="page-title">{t('employees')}</h1>
                <button 
                    className="btn btn-primary"
                    onClick={() => navigate('/employees/create')}
                >
                    ➕ {t('add')}
                </button>
            </div>

            <div className="card mb-3">
                <div className="flex gap-2">
                    <input
                        type="text"
                        className="form-control"
                        placeholder={t('search')}
                        value={search}
                        onChange={(e) => setSearch(e.target.value)}
                        style={{ maxWidth: '300px' }}
                    />
                    <select
                        className="form-control"
                        value={statusFilter}
                        onChange={(e) => setStatusFilter(e.target.value)}
                        style={{ maxWidth: '200px' }}
                    >
                        <option value="">كل الحالات</option>
                        <option value="active">{t('active')}</option>
                        <option value="inactive">{t('inactive')}</option>
                        <option value="on_leave">{t('onLeave')}</option>
                        <option value="retired">{t('retired')}</option>
                        <option value="terminated">{t('terminated')}</option>
                    </select>
                </div>
            </div>

            <DataTable
                columns={columns}
                data={filteredEmployees}
                onRowClick={(row) => navigate(`/employees/${row.id}`)}
                actions={(row) => (
                    <>
                        <button
                            className="btn btn-primary"
                            style={{ padding: '0.25rem 0.5rem', fontSize: '0.75rem' }}
                            onClick={(e) => {
                                e.stopPropagation();
                                navigate(`/employees/${row.id}/edit`);
                            }}
                        >
                            ✏️
                        </button>
                        <button
                            className="btn btn-danger"
                            style={{ padding: '0.25rem 0.5rem', fontSize: '0.75rem' }}
                            onClick={(e) => {
                                e.stopPropagation();
                                handleDelete(row.id);
                            }}
                        >
                            🗑️
                        </button>
                    </>
                )}
            />
        </div>
    );
};

export default EmployeeList;


