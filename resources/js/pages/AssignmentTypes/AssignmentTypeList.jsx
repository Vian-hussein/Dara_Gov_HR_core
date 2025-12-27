import React, { useState, useEffect } from 'react';
import { Link } from 'react-router-dom';
import { useLanguage } from '../../context/LanguageContext';
import { assignmentTypeService } from '../../services/apiService';
import Loading from '../../components/Common/Loading';

const AssignmentTypeList = () => {
    const { t } = useLanguage();
    const [assignmentTypes, setAssignmentTypes] = useState([]);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        fetchAssignmentTypes();
    }, []);

    const fetchAssignmentTypes = async () => {
        try {
            setLoading(true);
            const response = await assignmentTypeService.getAll();
            const data = Array.isArray(response.data) 
                ? response.data 
                : (response.data?.data || []);
            setAssignmentTypes(data);
        } catch (error) {
            console.error('Error fetching assignment types:', error);
        } finally {
            setLoading(false);
        }
    };

    const handleDelete = async (id) => {
        if (window.confirm(t('deleteConfirm'))) {
            try {
                await assignmentTypeService.delete(id);
                fetchAssignmentTypes();
            } catch (error) {
                console.error('Error deleting assignment type:', error);
                alert(t('error'));
            }
        }
    };

    if (loading) {
        return <Loading />;
    }

    return (
        <div>
            <div className="page-header">
                <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center' }}>
                    <div>
                        <h1 className="page-title">{t('assignmentTypes')}</h1>
                        <p className="page-subtitle">إدارة أنواع التعيين والإعدادات</p>
                    </div>
                    <Link to="/assignment-types/create" className="btn btn-primary">
                        {t('addAssignmentType')}
                    </Link>
                </div>
            </div>

            <div className="card">
                <div className="table-responsive">
                    <table className="table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{t('name')}</th>
                                <th>{t('hasInsurance')}</th>
                                <th>{t('canGetPromoted')}</th>
                                <th>{t('compensatable')}</th>
                                <th>{t('actions')}</th>
                            </tr>
                        </thead>
                        <tbody>
                            {assignmentTypes.length === 0 ? (
                                <tr>
                                    <td colSpan="6" style={{ textAlign: 'center', padding: '2rem' }}>
                                        {t('noData')}
                                    </td>
                                </tr>
                            ) : (
                                assignmentTypes.map((type) => (
                                    <tr key={type.id}>
                                        <td>{type.id}</td>
                                        <td>{type.name}</td>
                                        <td>
                                            <span className={`badge badge-${type.has_insurance ? 'success' : 'secondary'}`}>
                                                {type.has_insurance ? 'نعم' : 'لا'}
                                            </span>
                                        </td>
                                        <td>
                                            <span className={`badge badge-${type.can_get_promoted ? 'success' : 'secondary'}`}>
                                                {type.can_get_promoted ? 'نعم' : 'لا'}
                                            </span>
                                        </td>
                                        <td>
                                            <span className={`badge badge-${type.compensatable ? 'success' : 'secondary'}`}>
                                                {type.compensatable ? 'نعم' : 'لا'}
                                            </span>
                                        </td>
                                        <td>
                                            <div style={{ display: 'flex', gap: '0.5rem' }}>
                                                <Link 
                                                    to={`/assignment-types/${type.id}/edit`} 
                                                    className="btn btn-sm btn-warning"
                                                    title={t('edit')}
                                                >
                                                    ✏️
                                                </Link>
                                                <button
                                                    onClick={() => handleDelete(type.id)}
                                                    className="btn btn-sm btn-danger"
                                                    title={t('delete')}
                                                >
                                                    🗑️
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                ))
                            )}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    );
};

export default AssignmentTypeList;

