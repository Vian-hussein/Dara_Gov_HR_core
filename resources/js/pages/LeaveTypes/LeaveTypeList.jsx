import React, { useState, useEffect } from 'react';
import { Link } from 'react-router-dom';
import { useLanguage } from '../../context/LanguageContext';
import { leaveTypeService } from '../../services/apiService';
import Loading from '../../components/Common/Loading';

const LeaveTypeList = () => {
    const { t } = useLanguage();
    const [leaveTypes, setLeaveTypes] = useState([]);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        fetchLeaveTypes();
    }, []);

    const fetchLeaveTypes = async () => {
        try {
            setLoading(true);
            const response = await leaveTypeService.getAll();
            const data = Array.isArray(response.data) 
                ? response.data 
                : (response.data?.data || []);
            setLeaveTypes(data);
        } catch (error) {
            console.error('Error fetching leave types:', error);
        } finally {
            setLoading(false);
        }
    };

    const handleDelete = async (id) => {
        if (window.confirm(t('deleteConfirm'))) {
            try {
                await leaveTypeService.delete(id);
                fetchLeaveTypes();
            } catch (error) {
                console.error('Error deleting leave type:', error);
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
                        <h1 className="page-title">{t('leaveTypes')}</h1>
                        <p className="page-subtitle">إدارة أنواع الإجازات والقواعد</p>
                    </div>
                    <Link to="/leave-types/create" className="btn btn-primary">
                        {t('addLeaveType')}
                    </Link>
                </div>
            </div>

            <div className="card">
                <div className="table-responsive">
                    <table className="table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{t('nameAr')}</th>
                                <th>{t('name')}</th>
                                <th>{t('requiresApproval')}</th>
                                <th>{t('paid')}</th>
                                <th>{t('genderRestriction')}</th>
                                <th>{t('actions')}</th>
                            </tr>
                        </thead>
                        <tbody>
                            {leaveTypes.length === 0 ? (
                                <tr>
                                    <td colSpan="7" style={{ textAlign: 'center', padding: '2rem' }}>
                                        {t('noData')}
                                    </td>
                                </tr>
                            ) : (
                                leaveTypes.map((type) => (
                                    <tr key={type.id}>
                                        <td>{type.id}</td>
                                        <td>{type.name_ar}</td>
                                        <td>{type.name}</td>
                                        <td>
                                            <span className={`badge badge-${type.requires_approval ? 'success' : 'secondary'}`}>
                                                {type.requires_approval ? 'نعم' : 'لا'}
                                            </span>
                                        </td>
                                        <td>
                                            <span className={`badge badge-${type.paid ? 'success' : 'danger'}`}>
                                                {type.paid ? 'مدفوعة' : 'غير مدفوعة'}
                                            </span>
                                        </td>
                                        <td>
                                            {type.gender_restriction === 'all' && 'الكل'}
                                            {type.gender_restriction === 'male' && 'ذكور'}
                                            {type.gender_restriction === 'female' && 'إناث'}
                                        </td>
                                        <td>
                                            <div style={{ display: 'flex', gap: '0.5rem' }}>
                                                <Link 
                                                    to={`/leave-types/${type.id}`} 
                                                    className="btn btn-sm btn-info"
                                                    title={t('view')}
                                                >
                                                    👁️
                                                </Link>
                                                <Link 
                                                    to={`/leave-types/${type.id}/edit`} 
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

export default LeaveTypeList;

