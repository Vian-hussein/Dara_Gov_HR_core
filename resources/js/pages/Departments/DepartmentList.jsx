import React, { useState, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import { useLanguage } from '../../context/LanguageContext';
import { departmentService, departmentTypeService } from '../../services/apiService';
import DataTable from '../../components/Common/DataTable';
import Loading from '../../components/Common/Loading';
import Modal from '../../components/Common/Modal';

const DepartmentList = () => {
    console.log('🏢 DEPARTMENT LIST PAGE RENDERING');
    const { t } = useLanguage();
    const navigate = useNavigate();
    const [departments, setDepartments] = useState([]);
    const [departmentTypes, setDepartmentTypes] = useState([]);
    const [loading, setLoading] = useState(true);
    const [isModalOpen, setIsModalOpen] = useState(false);
    const [editingDept, setEditingDept] = useState(null);
    const [formData, setFormData] = useState({
        name: '',
        code: '',
        department_type_id: '',
        description: '',
        location: '',
        parent_id: '',
        is_active: true,
    });

    useEffect(() => {
        fetchDepartments();
        fetchDepartmentTypes();
    }, []);

    const fetchDepartments = async () => {
        try {
            setLoading(true);
            const response = await departmentService.getAll();
            setDepartments(response.data);
        } catch (error) {
            console.error('Error fetching departments:', error);
        } finally {
            setLoading(false);
        }
    };

    const fetchDepartmentTypes = async () => {
        try {
            const response = await departmentTypeService.getAll();
            setDepartmentTypes(response.data);
        } catch (error) {
            console.error('Error fetching department types:', error);
        }
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        try {
            if (editingDept) {
                await departmentService.update(editingDept.id, formData);
                alert(t('updateSuccess'));
            } else {
                await departmentService.create(formData);
                alert(t('saveSuccess'));
            }
            setIsModalOpen(false);
            setEditingDept(null);
            setFormData({ name: '', code: '', department_type_id: '', description: '', location: '', parent_id: '', is_active: true });
            fetchDepartments();
        } catch (error) {
            console.error('Error saving department:', error);
            alert(t('error'));
        }
    };

    const handleEdit = (dept) => {
        setEditingDept(dept);
        setFormData({
            name: dept.name || '',
            code: dept.code || '',
            department_type_id: dept.department_type_id || '',
            description: dept.description || '',
            location: dept.location || '',
            parent_id: dept.parent_id || '',
            is_active: dept.is_active !== undefined ? dept.is_active : true,
        });
        setIsModalOpen(true);
    };

    const handleDelete = async (id) => {
        if (window.confirm(t('deleteConfirm'))) {
            try {
                await departmentService.delete(id);
                fetchDepartments();
                alert(t('deleteSuccess'));
            } catch (error) {
                console.error('Error deleting department:', error);
                alert(t('error'));
            }
        }
    };

    const columns = [
        { label: t('name'), field: 'name' },
        {
            label: t('departmentType'),
            field: 'department_type',
            render: (value, row) => row.department_type?.name_ar || row.department_type?.name_en || '-',
        },
        {
            label: t('parentDepartment'),
            field: 'parent',
            render: (value, row) => row.parent?.name || '-',
        },
        {
            label: t('status'),
            field: 'is_active',
            render: (value) => value ? t('active') : t('inactive'),
        },
    ];

    if (loading) {
        return <Loading />;
    }

    return (
        <div>
            <div className="page-header">
                <h1 className="page-title">{t('departments')}</h1>
                <button 
                    className="btn btn-primary"
                    onClick={() => {
                        setEditingDept(null);
                        setFormData({ name: '', code: '', department_type_id: '', description: '', location: '', parent_id: '', is_active: true });
                        setIsModalOpen(true);
                    }}
                >
                    ➕ {t('add')}
                </button>
            </div>

            <DataTable
                columns={columns}
                data={departments}
                onRowClick={(row) => navigate(`/departments/${row.id}`)}
                actions={(row) => (
                    <>
                        <button
                            className="btn btn-primary"
                            style={{ padding: '0.25rem 0.5rem', fontSize: '0.75rem' }}
                            onClick={(e) => {
                                e.stopPropagation();
                                handleEdit(row);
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

            <Modal
                isOpen={isModalOpen}
                onClose={() => setIsModalOpen(false)}
                title={editingDept ? t('editDepartment') : t('addDepartment')}
                footer={
                    <>
                        <button type="submit" form="dept-form" className="btn btn-primary">
                            {t('save')}
                        </button>
                        <button 
                            type="button" 
                            className="btn btn-outline"
                            onClick={() => setIsModalOpen(false)}
                        >
                            {t('cancel')}
                        </button>
                    </>
                }
            >
                <form id="dept-form" onSubmit={handleSubmit}>
                    <div className="form-group">
                        <label className="form-label">{t('name')} *</label>
                        <input
                            type="text"
                            className="form-control"
                            value={formData.name}
                            onChange={(e) => setFormData({ ...formData, name: e.target.value })}
                            required
                        />
                    </div>

                    <div className="form-group">
                        <label className="form-label">{t('code')}</label>
                        <input
                            type="text"
                            className="form-control"
                            value={formData.code}
                            onChange={(e) => setFormData({ ...formData, code: e.target.value })}
                        />
                    </div>

                    <div className="form-group">
                        <label className="form-label">{t('departmentType')} *</label>
                        <select
                            className="form-control"
                            value={formData.department_type_id}
                            onChange={(e) => setFormData({ ...formData, department_type_id: e.target.value })}
                            required
                        >
                            <option value="">{t('select')}</option>
                            {departmentTypes.map(type => (
                                <option key={type.id} value={type.id}>
                                    {type.name_ar} {type.name_en && `(${type.name_en})`}
                                </option>
                            ))}
                        </select>
                    </div>

                    <div className="form-group">
                        <label className="form-label">{t('location')}</label>
                        <input
                            type="text"
                            className="form-control"
                            value={formData.location}
                            onChange={(e) => setFormData({ ...formData, location: e.target.value })}
                        />
                    </div>

                    <div className="form-group">
                        <label className="form-label">{t('description')}</label>
                        <textarea
                            className="form-control"
                            value={formData.description}
                            onChange={(e) => setFormData({ ...formData, description: e.target.value })}
                            rows="3"
                        />
                    </div>

                    <div className="form-group">
                        <label className="form-label">{t('parentDepartment')}</label>
                        <select
                            className="form-control"
                            value={formData.parent_id}
                            onChange={(e) => setFormData({ ...formData, parent_id: e.target.value })}
                        >
                            <option value="">{t('none')}</option>
                            {departments
                                .filter(d => !editingDept || d.id !== editingDept.id)
                                .map(dept => (
                                    <option key={dept.id} value={dept.id}>
                                        {dept.name}
                                    </option>
                                ))
                            }
                        </select>
                    </div>

                    <div className="form-group">
                        <label className="form-label">
                            <input
                                type="checkbox"
                                checked={formData.is_active}
                                onChange={(e) => setFormData({ ...formData, is_active: e.target.checked })}
                                className="me-2"
                            />
                            {t('isActive')}
                        </label>
                    </div>
                </form>
            </Modal>
        </div>
    );
};

export default DepartmentList;


