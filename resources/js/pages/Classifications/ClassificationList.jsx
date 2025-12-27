import { useState, useEffect } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { classificationService } from '../../services/apiService';
import { useLanguage } from '../../context/LanguageContext';
import Loading from '../../components/Common/Loading';
import Modal from '../../components/Common/Modal';
import StatusBadge from '../../components/Common/StatusBadge';

const ClassificationList = () => {
    const { t, language } = useLanguage();
    const navigate = useNavigate();
    const [classifications, setClassifications] = useState([]);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState(null);
    const [deleteModal, setDeleteModal] = useState({ show: false, id: null });
    const [viewMode, setViewMode] = useState('list'); // 'list' or 'tree'
    const [expandedRows, setExpandedRows] = useState(new Set()); // Track expanded rows

    useEffect(() => {
        fetchClassifications();
    }, []);

    const fetchClassifications = async () => {
        try {
            setLoading(true);
            const response = await classificationService.getAll();
            const data = Array.isArray(response.data) ? response.data : (response.data?.data || []);
            setClassifications(data);
        } catch (err) {
            setError(err.message || 'Failed to fetch classifications');
            console.error('Error fetching classifications:', err);
        } finally {
            setLoading(false);
        }
    };

    const handleDelete = async () => {
        if (!deleteModal.id) return;

        try {
            await classificationService.delete(deleteModal.id);
            setClassifications(classifications.filter(c => c.id !== deleteModal.id));
            setDeleteModal({ show: false, id: null });
        } catch (err) {
            alert(err.response?.data?.error || t('deleteError'));
            console.error('Error deleting classification:', err);
        }
    };

    const toggleRow = (id) => {
        setExpandedRows(prev => {
            const newSet = new Set(prev);
            if (newSet.has(id)) {
                newSet.delete(id);
            } else {
                newSet.add(id);
            }
            return newSet;
        });
    };

    const renderClassificationRow = (classification, level = 0, renderChildren = true) => {
        const hasChildren = classification.children && classification.children.length > 0;
        const isExpanded = expandedRows.has(classification.id);
        const paddingStyle = {
            paddingRight: language === 'ar' ? `${level * 30 + 16}px` : '16px',
            paddingLeft: language === 'en' ? `${level * 30 + 16}px` : '16px',
        };

        return (
            <>
                <tr key={classification.id} style={{ cursor: hasChildren ? 'pointer' : 'default' }}>
                    <td style={paddingStyle} onClick={() => hasChildren && toggleRow(classification.id)}>
                        <div style={{ display: 'flex', alignItems: 'center', gap: '8px' }}>
                            {hasChildren && (
                                <button
                                    onClick={(e) => {
                                        e.stopPropagation();
                                        toggleRow(classification.id);
                                    }}
                                    style={{
                                        background: 'none',
                                        border: 'none',
                                        cursor: 'pointer',
                                        fontSize: '1rem',
                                        padding: '0',
                                        width: '20px',
                                        display: 'flex',
                                        alignItems: 'center',
                                        justifyContent: 'center',
                                        transition: 'transform 0.2s',
                                        transform: isExpanded ? 'rotate(90deg)' : 'rotate(0deg)',
                                    }}
                                    title={isExpanded ? t('collapse') : t('expand')}
                                >
                                    ▶
                                </button>
                            )}
                            {!hasChildren && level > 0 && (
                                <span style={{ width: '20px', opacity: 0.5 }}>└─</span>
                            )}
                            <strong>{classification.name}</strong>
                            {hasChildren && (
                                <span style={{ 
                                    fontSize: '0.75rem', 
                                    opacity: 0.6, 
                                    background: 'var(--hover-bg)',
                                    padding: '2px 6px',
                                    borderRadius: '10px'
                                }}>
                                    {classification.children.length} {t('subItems')}
                                </span>
                            )}
                        </div>
                    </td>
                    <td>
                        <span className="badge badge-info">{classification.code}</span>
                    </td>
                    <td className="text-center">
                        <span className="badge badge-secondary">
                            {t('level')} {classification.hierarchy_level}
                        </span>
                    </td>
                    <td className="text-end">
                        {classification.base_salary 
                            ? <strong>{Number(classification.base_salary).toLocaleString()} {t('currency')}</strong>
                            : <span style={{ opacity: 0.5 }}>-</span>
                        }
                    </td>
                    <td className="text-center">
                        <StatusBadge 
                            status={classification.is_active ? 'active' : 'inactive'} 
                            text={classification.is_active ? t('active') : t('inactive')}
                        />
                    </td>
                    <td className="text-center">
                        {classification.legal_document_type ? (
                            <span className="badge badge-primary">
                                {t(classification.legal_document_type)}
                            </span>
                        ) : (
                            <span style={{ opacity: 0.5 }}>-</span>
                        )}
                    </td>
                    <td className="actions-cell">
                        <div className="actions-group">
                            <Link 
                                to={`/classifications/${classification.id}`} 
                                className="btn btn-sm btn-info"
                                title={t('view')}
                            >
                                👁️
                            </Link>
                            <Link 
                                to={`/classifications/${classification.id}/edit`} 
                                className="btn btn-sm btn-warning"
                                title={t('edit')}
                            >
                                ✏️
                            </Link>
                            <button
                                onClick={() => setDeleteModal({ show: true, id: classification.id })}
                                className="btn btn-sm btn-danger"
                                title={t('delete')}
                            >
                                🗑️
                            </button>
                        </div>
                    </td>
                </tr>
                {renderChildren && hasChildren && isExpanded && classification.children.map(child => 
                    renderClassificationRow(child, level + 1, true)
                )}
            </>
        );
    };

    if (loading) return <Loading />;

    return (
        <div className="page-container">
            <div className="page-header">
                <div>
                    <h1 className="page-title">{t('classifications')}</h1>
                    <p className="page-subtitle">
                        {t('totalRecords')}: {classifications.filter(c => !c.parent_id).length} {t('rootClassifications')}
                        {classifications.filter(c => c.parent_id).length > 0 && (
                            <span style={{ marginInlineStart: '8px', opacity: 0.7 }}>
                                ({classifications.filter(c => c.parent_id).length} {t('subClassifications')})
                            </span>
                        )}
                    </p>
                </div>
                <div className="page-actions">
                    <button 
                        onClick={() => setExpandedRows(new Set(classifications.map(c => c.id)))}
                        className="btn btn-outline-secondary"
                        style={{ marginInlineEnd: '10px' }}
                    >
                        ⬇️ {t('expandAll')}
                    </button>
                    <button 
                        onClick={() => setExpandedRows(new Set())}
                        className="btn btn-outline-secondary"
                        style={{ marginInlineEnd: '10px' }}
                    >
                        ⬆️ {t('collapseAll')}
                    </button>
                    <Link to="/classifications/create" className="btn btn-primary">
                        ➕ {t('addClassification')}
                    </Link>
                </div>
            </div>

            {error && (
                <div className="alert alert-danger">
                    ⚠️ {error}
                </div>
            )}

            <div className="card">
                <div className="card-body">
                    <div className="table-responsive">
                        <table className="table">
                            <thead>
                                <tr>
                                    <th>{t('name')}</th>
                                    <th>{t('code')}</th>
                                    <th>{t('hierarchyLevel')}</th>
                                    <th>{t('baseSalary')}</th>
                                    <th>{t('status')}</th>
                                    <th>{t('legalDocumentType')}</th>
                                    <th>{t('actions')}</th>
                                </tr>
                            </thead>
                            <tbody>
                                {classifications.length === 0 ? (
                                    <tr>
                                        <td colSpan="7" className="text-center">
                                            {t('noData')}
                                        </td>
                                    </tr>
                                ) : (
                                    classifications
                                        .filter(c => !c.parent_id)
                                        .map(classification => renderClassificationRow(classification, 0, true))
                                )}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <Modal
                isOpen={deleteModal.show}
                onClose={() => setDeleteModal({ show: false, id: null })}
                title={t('deleteConfirm')}
                footer={
                    <>
                        <button
                            onClick={() => setDeleteModal({ show: false, id: null })}
                            className="btn btn-secondary"
                        >
                            {t('cancel')}
                        </button>
                        <button
                            onClick={handleDelete}
                            className="btn btn-danger"
                        >
                            {t('delete')}
                        </button>
                    </>
                }
            >
                <p>{t('deleteWarning')}</p>
            </Modal>
        </div>
    );
};

export default ClassificationList;

