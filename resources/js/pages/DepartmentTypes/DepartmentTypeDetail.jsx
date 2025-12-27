import { useState, useEffect } from 'react';
import { useParams, useNavigate, Link } from 'react-router-dom';
import { departmentTypeService } from '../../services/apiService';
import { useLanguage } from '../../context/LanguageContext';
import Loading from '../../components/Common/Loading';
import StatusBadge from '../../components/Common/StatusBadge';

const DepartmentTypeDetail = () => {
    const { t } = useLanguage();
    const { id } = useParams();
    const navigate = useNavigate();
    const [type, setType] = useState(null);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState(null);

    useEffect(() => {
        fetchType();
    }, [id]);

    const fetchType = async () => {
        try {
            setLoading(true);
            setError(null);
            const response = await departmentTypeService.getOne(id);
            setType(response.data);
        } catch (err) {
            const errorMessage = err.response?.data?.message || err.message || 'Failed to load department type';
            setError(errorMessage);
            console.error('Error fetching department type:', err);
        } finally {
            setLoading(false);
        }
    };

    if (loading) return <Loading />;
    if (error) return <div className="alert alert-danger">{error}</div>;
    if (!type) return <div className="alert alert-warning">{t('notFound')}</div>;

    return (
        <div className="page-container">
            <div className="page-header">
                <div>
                    <h1 className="page-title">{type.name_ar}</h1>
                    <p className="page-subtitle">{type.name_en} • {t('level')} {type.hierarchy_level}</p>
                </div>
                <div className="page-actions">
                    <Link to={`/department-types/${id}/edit`} className="btn btn-warning">
                        ✏️ {t('edit')}
                    </Link>
                    <button onClick={() => navigate('/department-types')} className="btn btn-secondary">
                        ← {t('back')}
                    </button>
                </div>
            </div>

            <div className="row">
                {/* Basic Information */}
                <div className="col-md-6">
                    <div className="card mb-3">
                        <div className="card-header">
                            <h5>{t('basicInfo')}</h5>
                        </div>
                        <div className="card-body">
                            <div className="row">
                                <div className="col-md-6">
                                    <div className="info-item mb-3">
                                        <label className="text-muted small">{t('nameAr')}</label>
                                        <p className="mb-0">{type.name_ar || '-'}</p>
                                    </div>
                                </div>
                                <div className="col-md-6">
                                    <div className="info-item mb-3">
                                        <label className="text-muted small">{t('nameEn')}</label>
                                        <p className="mb-0">{type.name_en || '-'}</p>
                                    </div>
                                </div>
                                <div className="col-md-6">
                                    <div className="info-item mb-3">
                                        <label className="text-muted small">{t('code')}</label>
                                        <p className="mb-0">{type.code || '-'}</p>
                                    </div>
                                </div>
                                <div className="col-md-6">
                                    <div className="info-item mb-3">
                                        <label className="text-muted small">{t('hierarchyLevel')}</label>
                                        <p className="mb-0">{type.hierarchy_level || '-'}</p>
                                    </div>
                                </div>
                                {type.parent_type && (
                                    <div className="col-md-12">
                                        <div className="info-item mb-3">
                                            <label className="text-muted small">{t('parentType')}</label>
                                            <p className="mb-0">
                                                <Link to={`/department-types/${type.parent_type.id}`}>
                                                    {type.parent_type.name_ar} ({type.parent_type.name_en})
                                                </Link>
                                            </p>
                                        </div>
                                    </div>
                                )}
                                {type.description && (
                                    <div className="col-md-12">
                                        <div className="info-item mb-3">
                                            <label className="text-muted small">{t('description')}</label>
                                            <p className="mb-0">{type.description}</p>
                                        </div>
                                    </div>
                                )}
                                <div className="col-md-12">
                                    <div className="info-item mb-3">
                                        <label className="text-muted small">{t('status')}</label>
                                        <p className="mb-0">
                                            <StatusBadge status={type.is_active ? 'active' : 'inactive'} />
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {/* Statistics */}
                <div className="col-md-6">
                    <div className="card mb-3">
                        <div className="card-header">
                            <h5>{t('statistics')}</h5>
                        </div>
                        <div className="card-body">
                            <div className="stat-item" style={{ display: 'flex', alignItems: 'center', gap: '1rem', marginBottom: '1rem' }}>
                                <div className="stat-icon" style={{ fontSize: '2rem' }}>
                                    🏢
                                </div>
                                <div className="stat-details">
                                    <h3 style={{ margin: 0 }}>{type.departments?.length || 0}</h3>
                                    <p style={{ margin: 0, color: 'var(--text-secondary)' }}>{t('departments')}</p>
                                </div>
                            </div>
                            {type.child_types && type.child_types.length > 0 && (
                                <div className="stat-item" style={{ display: 'flex', alignItems: 'center', gap: '1rem', marginBottom: '1rem' }}>
                                    <div className="stat-icon" style={{ fontSize: '2rem' }}>
                                        📋
                                    </div>
                                    <div className="stat-details">
                                        <h3 style={{ margin: 0 }}>{type.child_types.length}</h3>
                                        <p style={{ margin: 0, color: 'var(--text-secondary)' }}>{t('subTypes')}</p>
                                    </div>
                                </div>
                            )}
                        </div>
                    </div>
                </div>
            </div>

            {/* Departments */}
            {type.departments && type.departments.length > 0 && (
                <div className="card mb-3">
                    <div className="card-header">
                        <h5>{t('departments')}</h5>
                    </div>
                    <div className="card-body">
                        <div className="table-responsive">
                            <table className="table table-striped">
                                <thead>
                                    <tr>
                                        <th>{t('name')}</th>
                                        <th>{t('code')}</th>
                                        <th>{t('parentDepartment')}</th>
                                        <th>{t('status')}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {type.departments.map((dept) => (
                                        <tr key={dept.id}>
                                            <td>
                                                <Link to={`/departments/${dept.id}`}>
                                                    {dept.name}
                                                </Link>
                                            </td>
                                            <td>{dept.code || '-'}</td>
                                            <td>{dept.parent?.name || '-'}</td>
                                            <td><StatusBadge status={dept.is_active ? 'active' : 'inactive'} /></td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
};

export default DepartmentTypeDetail;

