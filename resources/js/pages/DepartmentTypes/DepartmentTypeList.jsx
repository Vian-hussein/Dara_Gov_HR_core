import React, { useState, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import { useLanguage } from '../../context/LanguageContext';
import { departmentTypeService } from '../../services/apiService';
import DataTable from '../../components/Common/DataTable';
import StatusBadge from '../../components/Common/StatusBadge';
import Loading from '../../components/Common/Loading';

const DepartmentTypeList = () => {
    const { t } = useLanguage();
    const navigate = useNavigate();
    const [types, setTypes] = useState([]);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        fetchTypes();
    }, []);

    const fetchTypes = async () => {
        try {
            setLoading(true);
            const response = await departmentTypeService.getAll();
            setTypes(response.data);
        } catch (error) {
            console.error('Error fetching department types:', error);
        } finally {
            setLoading(false);
        }
    };

    const handleDelete = async (id) => {
        if (window.confirm(t('deleteConfirm'))) {
            try {
                await departmentTypeService.delete(id);
                fetchTypes();
                alert(t('deleteSuccess'));
            } catch (error) {
                console.error('Error deleting department type:', error);
                alert(error.response?.data?.error || t('error'));
            }
        }
    };

    const columns = [
        {
            label: t('nameAr'),
            field: 'name_ar',
        },
        {
            label: t('nameEn'),
            field: 'name_en',
        },
        {
            label: t('code'),
            field: 'code',
        },
        {
            label: t('hierarchyLevel'),
            field: 'hierarchy_level',
        },
        {
            label: t('parentType'),
            field: 'parent_type',
            render: (value, row) => row.parent_type?.name_ar || row.parent_type?.name_en || '-',
        },
        {
            label: t('status'),
            field: 'is_active',
            render: (value) => <StatusBadge status={value ? 'active' : 'inactive'} />,
        },
    ];

    if (loading) {
        return <Loading />;
    }

    return (
        <div>
            <div className="page-header">
                <div>
                    <h1 className="page-title">{t('departmentTypes')}</h1>
                    <p className="page-subtitle">{t('totalRecords')}: {types.length}</p>
                </div>
                <button 
                    className="btn btn-primary"
                    onClick={() => navigate('/department-types/create')}
                >
                    ➕ {t('add')}
                </button>
            </div>

            <DataTable
                columns={columns}
                data={types}
                onRowClick={(row) => navigate(`/department-types/${row.id}`)}
                actions={(row) => (
                    <>
                        <button
                            className="btn btn-primary"
                            style={{ padding: '0.25rem 0.5rem', fontSize: '0.75rem' }}
                            onClick={(e) => {
                                e.stopPropagation();
                                navigate(`/department-types/${row.id}/edit`);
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

export default DepartmentTypeList;

