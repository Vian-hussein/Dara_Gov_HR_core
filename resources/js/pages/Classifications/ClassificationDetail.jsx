import { useState, useEffect } from 'react';
import { useParams, useNavigate, Link } from 'react-router-dom';
import { classificationService } from '../../services/apiService';
import { useLanguage } from '../../context/LanguageContext';
import Loading from '../../components/Common/Loading';
import StatusBadge from '../../components/Common/StatusBadge';

const ClassificationDetail = () => {
    const { t } = useLanguage();
    const { id } = useParams();
    const navigate = useNavigate();
    const [classification, setClassification] = useState(null);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState(null);

    useEffect(() => {
        fetchClassification();
    }, [id]);

    const fetchClassification = async () => {
        try {
            setLoading(true);
            const response = await classificationService.getOne(id);
            setClassification(response.data);
        } catch (err) {
            setError(err.message || 'Failed to load classification');
            console.error('Error fetching classification:', err);
        } finally {
            setLoading(false);
        }
    };

    if (loading) return <Loading />;
    if (error) return <div className="alert alert-danger">{error}</div>;
    if (!classification) return <div className="alert alert-warning">{t('notFound')}</div>;

    return (
        <div className="page-container">
            <div className="page-header">
                <h1 className="page-title">{t('viewClassification')}</h1>
                <div className="page-actions">
                    <Link to={`/classifications/${id}/edit`} className="btn btn-warning">
                        ✏️ {t('edit')}
                    </Link>
                    <button onClick={() => navigate('/classifications')} className="btn btn-secondary">
                        ← {t('back')}
                    </button>
                </div>
            </div>

            <div className="row">
                {/* Basic Information */}
                <div className="col-md-8">
                    <div className="card">
                        <div className="card-header">
                            <h5>{t('basicInfo')}</h5>
                        </div>
                        <div className="card-body">
                            <div className="row">
                                <div className="col-md-6">
                                    <div className="info-item">
                                        <label>{t('name')}:</label>
                                        <p>{classification.name}</p>
                                    </div>
                                </div>
                                <div className="col-md-6">
                                    <div className="info-item">
                                        <label>{t('code')}:</label>
                                        <p>{classification.code}</p>
                                    </div>
                                </div>
                                <div className="col-md-4">
                                    <div className="info-item">
                                        <label>{t('hierarchyLevel')}:</label>
                                        <p>{classification.hierarchy_level}</p>
                                    </div>
                                </div>
                                <div className="col-md-4">
                                    <div className="info-item">
                                        <label>{t('baseSalary')}:</label>
                                        <p>
                                            {classification.base_salary 
                                                ? `${Number(classification.base_salary).toLocaleString()} ${t('currency')}`
                                                : '-'
                                            }
                                        </p>
                                    </div>
                                </div>
                                <div className="col-md-4">
                                    <div className="info-item">
                                        <label>{t('status')}:</label>
                                        <p>
                                            <StatusBadge 
                                                status={classification.is_active ? 'active' : 'inactive'} 
                                                text={classification.is_active ? t('active') : t('inactive')}
                                            />
                                        </p>
                                    </div>
                                </div>
                                {classification.parent && (
                                    <div className="col-md-12">
                                        <div className="info-item">
                                            <label>{t('parentClassification')}:</label>
                                            <p>
                                                <Link to={`/classifications/${classification.parent.id}`}>
                                                    {classification.parent.name} ({classification.parent.code})
                                                </Link>
                                            </p>
                                        </div>
                                    </div>
                                )}
                                {classification.description && (
                                    <div className="col-md-12">
                                        <div className="info-item">
                                            <label>{t('description')}:</label>
                                            <p>{classification.description}</p>
                                        </div>
                                    </div>
                                )}
                            </div>
                        </div>
                    </div>

                    {/* Legal Information */}
                    {(classification.legal_document_number || 
                      classification.legal_document_type || 
                      classification.legal_issuance_date || 
                      classification.effective_date ||
                      classification.legal_source_url) && (
                        <div className="card mt-3">
                            <div className="card-header">
                                <h5>{t('legalInfo')}</h5>
                            </div>
                            <div className="card-body">
                                <div className="row">
                                    {classification.legal_document_number && (
                                        <div className="col-md-6">
                                            <div className="info-item">
                                                <label>{t('legalDocumentNumber')}:</label>
                                                <p>{classification.legal_document_number}</p>
                                            </div>
                                        </div>
                                    )}
                                    {classification.legal_document_type && (
                                        <div className="col-md-6">
                                            <div className="info-item">
                                                <label>{t('legalDocumentType')}:</label>
                                                <p>
                                                    <span className="badge badge-secondary">
                                                        {t(classification.legal_document_type)}
                                                    </span>
                                                </p>
                                            </div>
                                        </div>
                                    )}
                                    {classification.legal_issuance_date && (
                                        <div className="col-md-6">
                                            <div className="info-item">
                                                <label>{t('legalIssuanceDate')}:</label>
                                                <p>{new Date(classification.legal_issuance_date).toLocaleDateString()}</p>
                                            </div>
                                        </div>
                                    )}
                                    {classification.effective_date && (
                                        <div className="col-md-6">
                                            <div className="info-item">
                                                <label>{t('effectiveDate')}:</label>
                                                <p>{new Date(classification.effective_date).toLocaleDateString()}</p>
                                            </div>
                                        </div>
                                    )}
                                    {classification.legal_source_url && (
                                        <div className="col-md-12">
                                            <div className="info-item">
                                                <label>{t('legalSourceUrl')}:</label>
                                                <p>
                                                    <a href={classification.legal_source_url} target="_blank" rel="noopener noreferrer">
                                                        🔗 {t('viewDocument')}
                                                    </a>
                                                </p>
                                            </div>
                                        </div>
                                    )}
                                </div>
                            </div>
                        </div>
                    )}

                    {/* Sub-Classifications */}
                    {classification.children && classification.children.length > 0 && (
                        <div className="card mt-3">
                            <div className="card-header">
                                <h5>{t('subClassifications')}</h5>
                            </div>
                            <div className="card-body">
                                <div className="table-responsive">
                                    <table className="table">
                                        <thead>
                                            <tr>
                                                <th>{t('name')}</th>
                                                <th>{t('code')}</th>
                                                <th>{t('baseSalary')}</th>
                                                <th>{t('status')}</th>
                                                <th>{t('actions')}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            {classification.children.map(child => (
                                                <tr key={child.id}>
                                                    <td>{child.name}</td>
                                                    <td>{child.code}</td>
                                                    <td>
                                                        {child.base_salary 
                                                            ? `${Number(child.base_salary).toLocaleString()} ${t('currency')}`
                                                            : '-'
                                                        }
                                                    </td>
                                                    <td>
                                                        <StatusBadge 
                                                            status={child.is_active ? 'active' : 'inactive'} 
                                                            text={child.is_active ? t('active') : t('inactive')}
                                                        />
                                                    </td>
                                                    <td>
                                                        <Link 
                                                            to={`/classifications/${child.id}`} 
                                                            className="btn btn-sm btn-info"
                                                        >
                                                            👁️ {t('view')}
                                                        </Link>
                                                    </td>
                                                </tr>
                                            ))}
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    )}
                </div>

                {/* Statistics */}
                <div className="col-md-4">
                    <div className="card">
                        <div className="card-header">
                            <h5>{t('statistics')}</h5>
                        </div>
                        <div className="card-body">
                            <div className="stat-item" style={{ display: 'flex', alignItems: 'center', gap: '1rem', marginBottom: '1rem' }}>
                                <div className="stat-icon" style={{ fontSize: '2rem' }}>
                                    👥
                                </div>
                                <div className="stat-details">
                                    <h3 style={{ margin: 0 }}>{classification.employees?.length || 0}</h3>
                                    <p style={{ margin: 0, color: 'var(--text-secondary)' }}>{t('employees')}</p>
                                </div>
                            </div>
                            <div className="stat-item" style={{ display: 'flex', alignItems: 'center', gap: '1rem', marginBottom: '1rem' }}>
                                <div className="stat-icon" style={{ fontSize: '2rem' }}>
                                    📜
                                </div>
                                <div className="stat-details">
                                    <h3 style={{ margin: 0 }}>{classification.certificates?.length || 0}</h3>
                                    <p style={{ margin: 0, color: 'var(--text-secondary)' }}>{t('certificates')}</p>
                                </div>
                            </div>
                            <div className="stat-item" style={{ display: 'flex', alignItems: 'center', gap: '1rem', marginBottom: '1rem' }}>
                                <div className="stat-icon" style={{ fontSize: '2rem' }}>
                                    🌳
                                </div>
                                <div className="stat-details">
                                    <h3 style={{ margin: 0 }}>{classification.children?.length || 0}</h3>
                                    <p style={{ margin: 0, color: 'var(--text-secondary)' }}>{t('subClassifications')}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {/* Quick Actions */}
                    <div className="card mt-3">
                        <div className="card-header">
                            <h5>{t('quickActions')}</h5>
                        </div>
                        <div className="card-body">
                            <Link 
                                to={`/classifications/${id}/edit`} 
                                className="btn btn-block btn-warning mb-2"
                            >
                                ✏️ {t('edit')}
                            </Link>
                            <Link 
                                to="/classifications/create" 
                                className="btn btn-block btn-primary"
                                state={{ parent_id: id }}
                            >
                                ➕ {t('addSubClassification')}
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
};

export default ClassificationDetail;

