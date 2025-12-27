import React, { useState, useEffect } from 'react';
import { useNavigate, useParams, Link } from 'react-router-dom';
import { useLanguage } from '../../context/LanguageContext';
import { leaveRequestService } from '../../services/apiService';
import Loading from '../../components/Common/Loading';
import StatusBadge from '../../components/Common/StatusBadge';

const LeaveDetail = () => {
    const { t } = useLanguage();
    const navigate = useNavigate();
    const { id } = useParams();
    const [leave, setLeave] = useState(null);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        fetchLeave();
    }, [id]);

    const fetchLeave = async () => {
        try {
            setLoading(true);
            const response = await leaveRequestService.getOne(id);
            setLeave(response.data);
        } catch (error) {
            console.error('Error fetching leave:', error);
            alert(t('error'));
        } finally {
            setLoading(false);
        }
    };

    const getStatusColor = (status) => {
        switch (status) {
            case 'approved':
                return 'success';
            case 'rejected':
                return 'danger';
            case 'cancelled':
                return 'secondary';
            default:
                return 'warning';
        }
    };

    if (loading) {
        return <Loading />;
    }

    if (!leave) {
        return <div>{t('noData')}</div>;
    }

    return (
        <div>
            <div className="page-header">
                <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center' }}>
                    <h1 className="page-title">{t('viewLeaveRequest')}</h1>
                    <div style={{ display: 'flex', gap: '0.5rem' }}>
                        {leave.status === 'pending' && (
                            <Link to={`/leaves/${id}/edit`} className="btn btn-warning">
                                {t('edit')}
                            </Link>
                        )}
                        <button onClick={() => navigate('/leaves')} className="btn btn-secondary">
                            رجوع
                        </button>
                    </div>
                </div>
            </div>

            <div className="row">
                <div className="col-md-8">
                    <div className="card">
                        <div className="card-header">
                            <h3>معلومات الإجازة</h3>
                        </div>
                        <div className="card-body">
                            <div className="row">
                                <div className="col-md-6 mb-3">
                                    <strong>{t('employees')}:</strong>
                                    <div>
                                        {leave.employee?.first_name} {leave.employee?.last_name}
                                    </div>
                                </div>

                                <div className="col-md-6 mb-3">
                                    <strong>{t('leaveType')}:</strong>
                                    <div>{leave.leave_type?.name_ar || leave.leave_type?.name}</div>
                                </div>

                                <div className="col-md-6 mb-3">
                                    <strong>{t('startDate')}:</strong>
                                    <div>{new Date(leave.start_date).toLocaleDateString('ar')}</div>
                                </div>

                                <div className="col-md-6 mb-3">
                                    <strong>{t('endDate')}:</strong>
                                    <div>{new Date(leave.end_date).toLocaleDateString('ar')}</div>
                                </div>

                                <div className="col-md-6 mb-3">
                                    <strong>{t('daysCount')}:</strong>
                                    <div>{leave.days_count} أيام</div>
                                </div>

                                <div className="col-md-6 mb-3">
                                    <strong>{t('status')}:</strong>
                                    <div>
                                        <StatusBadge 
                                            status={leave.status} 
                                            label={t(leave.status)} 
                                            color={getStatusColor(leave.status)}
                                        />
                                    </div>
                                </div>

                                {leave.reason && (
                                    <div className="col-12 mb-3">
                                        <strong>{t('reason')}:</strong>
                                        <div style={{ 
                                            padding: '1rem', 
                                            backgroundColor: '#f8f9fa', 
                                            borderRadius: '4px',
                                            marginTop: '0.5rem'
                                        }}>
                                            {leave.reason}
                                        </div>
                                    </div>
                                )}

                                {leave.document_path && (
                                    <div className="col-12 mb-3">
                                        <strong>{t('documentPath')}:</strong>
                                        <div style={{ 
                                            padding: '0.5rem', 
                                            backgroundColor: '#f8f9fa', 
                                            borderRadius: '4px',
                                            marginTop: '0.5rem',
                                            fontFamily: 'monospace'
                                        }}>
                                            {leave.document_path}
                                        </div>
                                    </div>
                                )}

                                {leave.attachment && (
                                    <div className="col-12 mb-3">
                                        <strong>{t('attachment')}:</strong>
                                        <div style={{ marginTop: '0.5rem' }}>
                                            <a href={leave.attachment} target="_blank" rel="noopener noreferrer">
                                                عرض المرفق 📎
                                            </a>
                                        </div>
                                    </div>
                                )}
                            </div>
                        </div>
                    </div>
                </div>

                <div className="col-md-4">
                    {(leave.status === 'approved' || leave.status === 'rejected') && (
                        <div className="card">
                            <div className="card-header">
                                <h3>معلومات الموافقة</h3>
                            </div>
                            <div className="card-body">
                                {leave.approver && (
                                    <div className="mb-3">
                                        <strong>{t('approvedBy')}:</strong>
                                        <div>
                                            {leave.approver.first_name} {leave.approver.last_name}
                                        </div>
                                    </div>
                                )}

                                {leave.approved_at && (
                                    <div className="mb-3">
                                        <strong>{t('approvedAt')}:</strong>
                                        <div>
                                            {new Date(leave.approved_at).toLocaleString('ar')}
                                        </div>
                                    </div>
                                )}

                            </div>
                        </div>
                    )}

                    <div className="card">
                        <div className="card-header">
                            <h3>معلومات إضافية</h3>
                        </div>
                        <div className="card-body">
                            <div className="mb-3">
                                <strong>تاريخ الإنشاء:</strong>
                                <div>{new Date(leave.created_at).toLocaleString('ar')}</div>
                            </div>

                            <div className="mb-3">
                                <strong>آخر تحديث:</strong>
                                <div>{new Date(leave.updated_at).toLocaleString('ar')}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
};

export default LeaveDetail;

