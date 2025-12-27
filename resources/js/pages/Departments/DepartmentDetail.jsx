import { useState, useEffect } from 'react';
import { useParams, useNavigate, Link } from 'react-router-dom';
import { departmentService } from '../../services/apiService';
import { useLanguage } from '../../context/LanguageContext';
import Loading from '../../components/Common/Loading';
import StatusBadge from '../../components/Common/StatusBadge';

const DepartmentDetail = () => {
    const { t } = useLanguage();
    const { id } = useParams();
    const navigate = useNavigate();
    const [department, setDepartment] = useState(null);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState(null);

    useEffect(() => {
        fetchDepartment();
    }, [id]);

    const fetchDepartment = async () => {
        try {
            setLoading(true);
            setError(null);
            const response = await departmentService.getOne(id);
            setDepartment(response.data);
        } catch (err) {
            const errorMessage = err.response?.data?.message || err.message || 'Failed to load department';
            setError(errorMessage);
            console.error('Error fetching department:', err);
        } finally {
            setLoading(false);
        }
    };

    if (loading) return <Loading />;
    if (error) return <div className="alert alert-danger">{error}</div>;
    if (!department) return <div className="alert alert-warning">{t('notFound')}</div>;

    return (
        <div className="page-container">
            <div className="page-header">
                <div>
                    <h1 className="page-title">{department.name}</h1>
                    <p className="page-subtitle">
                        {department.code && `${department.code} • `}
                        {department.department_type?.name_ar || department.department_type?.name_en || '-'}
                    </p>
                </div>
                <div className="page-actions">
                    <button onClick={() => navigate('/departments')} className="btn btn-secondary">
                        ← {t('back')}
                    </button>
                </div>
            </div>

            <div className="row">
                {/* Basic Information */}
                <div className="col-md-6">
                    <div className="card mb-3">
                        <div className="card-header">
                            <h5>📋 {t('basicInfo')}</h5>
                        </div>
                        <div className="card-body">
                            <div className="row">
                                <div className="col-md-6">
                                    <div className="info-item mb-3">
                                        <label className="text-muted small">{t('name')}</label>
                                        <p className="mb-0">{department.name || '-'}</p>
                                    </div>
                                </div>
                                <div className="col-md-6">
                                    <div className="info-item mb-3">
                                        <label className="text-muted small">{t('code')}</label>
                                        <p className="mb-0">{department.code || '-'}</p>
                                    </div>
                                </div>
                                <div className="col-md-6">
                                    <div className="info-item mb-3">
                                        <label className="text-muted small">{t('status')}</label>
                                        <p className="mb-0">
                                            <StatusBadge status={department.is_active ? 'active' : 'inactive'} />
                                        </p>
                                    </div>
                                </div>
                                <div className="col-md-6">
                                    <div className="info-item mb-3">
                                        <label className="text-muted small">{t('location')}</label>
                                        <p className="mb-0">{department.location || '-'}</p>
                                    </div>
                                </div>
                                {department.parent && (
                                    <div className="col-md-12">
                                        <div className="info-item mb-3">
                                            <label className="text-muted small">{t('parentDepartment')}</label>
                                            <p className="mb-0">
                                                <Link to={`/departments/${department.parent.id}`}>
                                                    {department.parent.name}
                                                </Link>
                                            </p>
                                        </div>
                                    </div>
                                )}
                                {department.description && (
                                    <div className="col-md-12">
                                        <div className="info-item mb-3">
                                            <label className="text-muted small">{t('description')}</label>
                                            <p className="mb-0">{department.description}</p>
                                        </div>
                                    </div>
                                )}
                            </div>
                        </div>
                    </div>
                </div>

                {/* Department Type Information */}
                {department.department_type && (
                    <div className="col-md-6">
                        <div className="card mb-3">
                            <div className="card-header">
                                <h5>🏷️ {t('departmentType')}</h5>
                            </div>
                            <div className="card-body">
                                <div className="row">
                                    <div className="col-md-6">
                                        <div className="info-item mb-3">
                                            <label className="text-muted small">{t('nameAr')}</label>
                                            <p className="mb-0">{department.department_type.name_ar || '-'}</p>
                                        </div>
                                    </div>
                                    <div className="col-md-6">
                                        <div className="info-item mb-3">
                                            <label className="text-muted small">{t('nameEn')}</label>
                                            <p className="mb-0">{department.department_type.name_en || '-'}</p>
                                        </div>
                                    </div>
                                    <div className="col-md-6">
                                        <div className="info-item mb-3">
                                            <label className="text-muted small">{t('code')}</label>
                                            <p className="mb-0">{department.department_type.code || '-'}</p>
                                        </div>
                                    </div>
                                    <div className="col-md-6">
                                        <div className="info-item mb-3">
                                            <label className="text-muted small">{t('hierarchyLevel')}</label>
                                            <p className="mb-0">{department.department_type.hierarchy_level || '-'}</p>
                                        </div>
                                    </div>
                                    {department.department_type.parent_type && (
                                        <div className="col-md-12">
                                            <div className="info-item mb-3">
                                                <label className="text-muted small">{t('parentType')}</label>
                                                <p className="mb-0">
                                                    {department.department_type.parent_type.name_ar || 
                                                     department.department_type.parent_type.name_en || '-'}
                                                </p>
                                            </div>
                                        </div>
                                    )}
                                    {department.department_type.description && (
                                        <div className="col-md-12">
                                            <div className="info-item mb-3">
                                                <label className="text-muted small">{t('description')}</label>
                                                <p className="mb-0">{department.department_type.description}</p>
                                            </div>
                                        </div>
                                    )}
                                    <div className="col-md-12">
                                        <div className="info-item mb-3">
                                            <label className="text-muted small">{t('status')}</label>
                                            <p className="mb-0">
                                                <StatusBadge status={department.department_type.is_active ? 'active' : 'inactive'} />
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                )}
            </div>

            {/* Statistics */}
            <div className="row">
                <div className="col-md-3">
                    <div className="card">
                        <div className="card-body text-center">
                            <h3 style={{ margin: 0, fontSize: '2rem' }}>{department.employees?.length || 0}</h3>
                            <p style={{ margin: 0, color: 'var(--text-secondary)' }}>{t('employees')}</p>
                        </div>
                    </div>
                </div>
                <div className="col-md-3">
                    <div className="card">
                        <div className="card-body text-center">
                            <h3 style={{ margin: 0, fontSize: '2rem' }}>{department.children?.length || 0}</h3>
                            <p style={{ margin: 0, color: 'var(--text-secondary)' }}>{t('subDepartments')}</p>
                        </div>
                    </div>
                </div>
                <div className="col-md-3">
                    <div className="card">
                        <div className="card-body text-center">
                            <h3 style={{ margin: 0, fontSize: '2rem' }}>{department.offices?.length || 0}</h3>
                            <p style={{ margin: 0, color: 'var(--text-secondary)' }}>{t('offices')}</p>
                        </div>
                    </div>
                </div>
                <div className="col-md-3">
                    <div className="card">
                        <div className="card-body text-center">
                            <h3 style={{ margin: 0, fontSize: '2rem' }}>{department.positions?.length || 0}</h3>
                            <p style={{ margin: 0, color: 'var(--text-secondary)' }}>{t('positions')}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
};

export default DepartmentDetail;

