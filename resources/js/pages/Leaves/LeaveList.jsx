import React, { useState, useEffect } from 'react';
import { Link } from 'react-router-dom';
import { useLanguage } from '../../context/LanguageContext';
import { leaveRequestService, leaveTypeService, employeeService } from '../../services/apiService';
import Loading from '../../components/Common/Loading';
import StatusBadge from '../../components/Common/StatusBadge';
import Modal from '../../components/Common/Modal';

const LeaveList = () => {
    const { t } = useLanguage();
    const [leaves, setLeaves] = useState([]);
    const [leaveTypes, setLeaveTypes] = useState([]);
    const [loading, setLoading] = useState(true);
    const [filters, setFilters] = useState({
        status: '',
        leave_type_id: '',
    });
    const [showApproveModal, setShowApproveModal] = useState(false);
    const [showRejectModal, setShowRejectModal] = useState(false);
    const [showStatusModal, setShowStatusModal] = useState(false);
    const [selectedLeave, setSelectedLeave] = useState(null);
    const [newStatus, setNewStatus] = useState('');
    const [approverId, setApproverId] = useState(1); // TODO: Get from auth

// ...existing code...
    const fetchData = async () => {
        try {
            setLoading(true);

            // remove empty filter values so API doesn't treat them as active filters
            const params = Object.entries(filters).reduce((acc, [k, v]) => {
                if (v !== '' && v !== null && v !== undefined) acc[k] = v;
                return acc;
            }, {});

            const [leavesRes, typesRes] = await Promise.all([
                leaveRequestService.getAll(params),
                leaveTypeService.getAll(),
            ]);

            // robust extraction for common API shapes:
            // - array returned directly
            // - axios response { data: [...] }
            // - paginated { data: { data: [...] } }
            const extractArray = (res) => {
                if (!res) return [];
                if (Array.isArray(res)) return res;
                if (Array.isArray(res.data)) return res.data;
                if (Array.isArray(res.data?.data)) return res.data.data;
                if (Array.isArray(res.data?.data?.data)) return res.data.data.data;
                return [];
            };

            console.debug('leavesRes', leavesRes);
            console.debug('typesRes', typesRes);

            const leavesData = extractArray(leavesRes) || [];
            const typesData = extractArray(typesRes) || [];

            setLeaves(leavesData);
            setLeaveTypes(typesData);
        } catch (error) {
            console.error('Error fetching leaves:', error);
        } finally {
            setLoading(false);
        }
    };
// ...existing code...

    // call fetchData on mount and when filters change
    useEffect(() => {
        fetchData();
    }, [filters]);
// ...existing code...

    const handleApprove = async () => {
        try {
            await leaveRequestService.approve(selectedLeave.id, {
                approved_by: approverId,
            });
            setShowApproveModal(false);
            fetchData();
        } catch (error) {
            console.error('Error approving leave:', error);
            alert(t('error'));
        }
    };

    const handleReject = async () => {
        try {
            await leaveRequestService.reject(selectedLeave.id);
            setShowRejectModal(false);
            fetchData();
        } catch (error) {
            console.error('Error rejecting leave:', error);
            alert(error.response?.data?.message || t('error'));
        }
    };

    const handleStatusChange = async () => {
        if (!newStatus || !selectedLeave) return;

        try {
            const updateData = { status: newStatus };
            
            // If approving, include approved_by and approved_at
            if (newStatus === 'approved') {
                updateData.approved_by = approverId;
                updateData.approved_at = new Date().toISOString();
            }

            await leaveRequestService.update(selectedLeave.id, updateData);
            setShowStatusModal(false);
            setNewStatus('');
            setSelectedLeave(null);
            fetchData();
        } catch (error) {
            console.error('Error changing status:', error);
            alert(error.response?.data?.message || error.response?.data?.error || t('error'));
        }
    };

    const openStatusModal = (leave) => {
        setSelectedLeave(leave);
        setNewStatus(leave.status);
        setShowStatusModal(true);
    };

    const handleDelete = async (id) => {
        if (window.confirm(t('deleteConfirm'))) {
            try {
                await leaveRequestService.delete(id);
                fetchData();
            } catch (error) {
                console.error('Error deleting leave:', error);
                alert(t('error'));
            }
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

    return (
        <div>
            <div className="page-header">
                <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center' }}>
                    <div>
                        <h1 className="page-title">{t('leaveRequests')}</h1>
                        <p className="page-subtitle">إدارة طلبات الإجازات</p>
                    </div>
                    <Link to="/leaves/create" className="btn btn-primary">
                        {t('addLeaveRequest')}
                    </Link>
                </div>
            </div>

            {/* Filters */}
            <div className="card" style={{ marginBottom: '1.5rem' }}>
                <div className="card-body" style={{ display: 'flex', gap: '1rem', flexWrap: 'wrap' }}>
                    <div style={{ flex: '1', minWidth: '200px' }}>
                        <label className="form-label">{t('filterByStatus')}</label>
                        <select
                            className="form-control"
                            value={filters.status}
                            onChange={(e) => setFilters({ ...filters, status: e.target.value })}
                        >
                            <option value="">{t('allStatuses')}</option>
                            <option value="pending">{t('pending')}</option>
                            <option value="approved">{t('approved')}</option>
                            <option value="rejected">{t('rejected')}</option>
                            <option value="cancelled">{t('cancelled')}</option>
                        </select>
                    </div>
                    <div style={{ flex: '1', minWidth: '200px' }}>
                        <label className="form-label">{t('filterByType')}</label>
                        <select
                            className="form-control"
                            value={filters.leave_type_id}
                            onChange={(e) => setFilters({ ...filters, leave_type_id: e.target.value })}
                        >
                            <option value="">جميع الأنواع</option>
                            {leaveTypes.map((type) => (
                                <option key={type.id} value={type.id}>
                                    {type.name_ar || type.name}
                                </option>
                            ))}
                        </select>
                    </div>
                </div>
            </div>

            {/* Leaves Table */}
            <div className="card">
                <div className="table-responsive">
                    <table className="table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{t('employees')}</th>
                                <th>{t('leaveType')}</th>
                                <th>{t('startDate')}</th>
                                <th>{t('endDate')}</th>
                                <th>{t('daysCount')}</th>
                                <th>{t('status')}</th>
                                <th>{t('actions')}</th>
                            </tr>
                        </thead>
                        <tbody>
                            {leaves.length === 0 ? (
                                <tr>
                                    <td colSpan="8" style={{ textAlign: 'center', padding: '2rem' }}>
                                        {t('noData')}
                                    </td>
                                </tr>
                            ) : (
                                leaves.map((leave) => (
                                    <tr key={leave.id}>
                                        <td>{leave.id}</td>
                                        <td>
                                            {leave.employee?.first_name} {leave.employee?.last_name}
                                        </td>
                                        <td>{leave.leave_type?.name_ar || leave.leave_type?.name}</td>
                                        <td>{new Date(leave.start_date).toLocaleDateString('ar')}</td>
                                        <td>{new Date(leave.end_date).toLocaleDateString('ar')}</td>
                                        <td>{leave.days_count}</td>
                                        <td>
                                            <StatusBadge
                                                status={leave.status}
                                                label={t(leave.status)}
                                                color={getStatusColor(leave.status)}
                                            />
                                        </td>
                                        <td>
                                            <div style={{ display: 'flex', gap: '0.5rem', flexWrap: 'wrap', alignItems: 'center' }}>
                                                <Link
                                                    to={`/leaves/${leave.id}`}
                                                    className="btn btn-sm btn-info"
                                                    title={t('view')}
                                                >
                                                    👁️
                                                </Link>
                                                
                                                {/* Quick Action Buttons for Pending Requests */}
                                                {leave.status === 'pending' && (
                                                    <>
                                                        <button
                                                            onClick={(e) => {
                                                                e.stopPropagation();
                                                                setSelectedLeave(leave);
                                                                setShowApproveModal(true);
                                                            }}
                                                            className="btn btn-sm btn-success"
                                                            title={t('approve')}
                                                        >
                                                            ✅
                                                        </button>
                                                        <button
                                                            onClick={(e) => {
                                                                e.stopPropagation();
                                                                setSelectedLeave(leave);
                                                                setShowRejectModal(true);
                                                            }}
                                                            className="btn btn-sm btn-danger"
                                                            title={t('reject')}
                                                        >
                                                            ❌
                                                        </button>
                                                        <Link
                                                            to={`/leaves/${leave.id}/edit`}
                                                            className="btn btn-sm btn-warning"
                                                            title={t('edit')}
                                                        >
                                                            ✏️
                                                        </Link>
                                                    </>
                                                )}

                                                {/* Status Change Dropdown/Button for All Requests */}
                                                <div style={{ position: 'relative', display: 'inline-block' }}>
                                                    <button
                                                        onClick={(e) => {
                                                            e.stopPropagation();
                                                            openStatusModal(leave);
                                                        }}
                                                        className={`btn btn-sm ${
                                                            leave.status === 'approved' ? 'btn-success' :
                                                            leave.status === 'rejected' ? 'btn-danger' :
                                                            leave.status === 'cancelled' ? 'btn-secondary' :
                                                            'btn-warning'
                                                        }`}
                                                        title={t('changeStatus')}
                                                        style={{ minWidth: '80px' }}
                                                    >
                                                        🔄 {t('status')}
                                                    </button>
                                                </div>

                                                <button
                                                    onClick={(e) => {
                                                        e.stopPropagation();
                                                        handleDelete(leave.id);
                                                    }}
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

            {/* Approve Modal */}
            {showApproveModal && (
                <div className="modal" style={{ display: 'block', backgroundColor: 'rgba(0,0,0,0.5)' }}>
                    <div className="modal-dialog">
                        <div className="modal-content">
                            <div className="modal-header">
                                <h5 className="modal-title">{t('approveRequest')}</h5>
                                <button onClick={() => setShowApproveModal(false)} className="close">×</button>
                            </div>
                            <div className="modal-body">
                                <p>هل أنت متأكد من الموافقة على هذا الطلب؟</p>
                                <div>
                                    <strong>الموظف:</strong> {selectedLeave?.employee?.first_name} {selectedLeave?.employee?.last_name}
                                </div>
                                <div>
                                    <strong>{t('leaveType')}:</strong> {selectedLeave?.leave_type?.name_ar}
                                </div>
                                <div>
                                    <strong>{t('daysCount')}:</strong> {selectedLeave?.days_count}
                                </div>
                            </div>
                            <div className="modal-footer">
                                <button onClick={() => setShowApproveModal(false)} className="btn btn-secondary">
                                    {t('cancel')}
                                </button>
                                <button onClick={handleApprove} className="btn btn-success">
                                    {t('approve')}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            )}

            {/* Reject Modal */}
            {showRejectModal && (
                <div className="modal" style={{ display: 'block', backgroundColor: 'rgba(0,0,0,0.5)' }}>
                    <div className="modal-dialog">
                        <div className="modal-content">
                            <div className="modal-header">
                                <h5 className="modal-title">{t('rejectRequest')}</h5>
                                <button onClick={() => setShowRejectModal(false)} className="close">×</button>
                            </div>
                            <div className="modal-body">
                                <p>هل أنت متأكد من رفض هذا الطلب؟</p>
                                <div>
                                    <strong>الموظف:</strong> {selectedLeave?.employee?.first_name} {selectedLeave?.employee?.last_name}
                                </div>
                                <div>
                                    <strong>{t('leaveType')}:</strong> {selectedLeave?.leave_type?.name_ar}
                                </div>
                                <div>
                                    <strong>{t('daysCount')}:</strong> {selectedLeave?.days_count}
                                </div>
                            </div>
                            <div className="modal-footer">
                                <button onClick={() => setShowRejectModal(false)} className="btn btn-secondary">
                                    {t('cancel')}
                                </button>
                                <button onClick={handleReject} className="btn btn-danger">
                                    {t('reject')}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            )}

            {/* Status Change Modal */}
            <Modal
                isOpen={showStatusModal}
                onClose={() => {
                    setShowStatusModal(false);
                    setSelectedLeave(null);
                    setNewStatus('');
                }}
                title={t('changeStatus')}
                footer={
                    <>
                        <button
                            onClick={() => {
                                setShowStatusModal(false);
                                setSelectedLeave(null);
                                setNewStatus('');
                            }}
                            className="btn btn-secondary"
                        >
                            {t('cancel')}
                        </button>
                        <button
                            onClick={handleStatusChange}
                            className={`btn ${
                                newStatus === 'approved' ? 'btn-success' :
                                newStatus === 'rejected' ? 'btn-danger' :
                                newStatus === 'cancelled' ? 'btn-secondary' :
                                'btn-warning'
                            }`}
                            disabled={!newStatus || newStatus === selectedLeave?.status}
                        >
                            {t('update')}
                        </button>
                    </>
                }
            >
                {selectedLeave && (
                    <div>
                        <div style={{ marginBottom: '1rem' }}>
                            <p><strong>{t('employees')}:</strong> {selectedLeave.employee?.first_name} {selectedLeave.employee?.last_name}</p>
                            <p><strong>{t('leaveType')}:</strong> {selectedLeave.leave_type?.name_ar || selectedLeave.leave_type?.name}</p>
                            <p><strong>{t('daysCount')}:</strong> {selectedLeave.days_count}</p>
                            <p><strong>{t('currentStatus')}:</strong> 
                                <span style={{ marginLeft: '0.5rem' }}>
                                    <StatusBadge
                                        status={selectedLeave.status}
                                        label={t(selectedLeave.status)}
                                        color={getStatusColor(selectedLeave.status)}
                                    />
                                </span>
                            </p>
                        </div>
                        
                        <div>
                            <label className="form-label"><strong>{t('newStatus')}:</strong></label>
                            <select
                                className="form-control"
                                value={newStatus}
                                onChange={(e) => setNewStatus(e.target.value)}
                                style={{ marginTop: '0.5rem' }}
                            >
                                <option value="pending">{t('pending')}</option>
                                <option value="approved">{t('approved')}</option>
                                <option value="rejected">{t('rejected')}</option>
                                <option value="cancelled">{t('cancelled')}</option>
                            </select>
                        </div>

                        {newStatus === 'approved' && selectedLeave.status !== 'approved' && (
                            <div style={{ marginTop: '1rem', padding: '0.75rem', backgroundColor: 'var(--background)', borderRadius: '4px' }}>
                                <small style={{ color: 'var(--text-secondary)' }}>
                                    {t('approveNote')}
                                </small>
                            </div>
                        )}
                    </div>
                )}
            </Modal>
        </div>
    );
};

export default LeaveList;

