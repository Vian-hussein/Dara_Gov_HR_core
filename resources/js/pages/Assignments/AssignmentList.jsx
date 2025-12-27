import React, { useState, useEffect } from 'react';
import { Link } from 'react-router-dom';
import { useLanguage } from '../../context/LanguageContext';
import { assignmentService } from '../../services/apiService';
import Loading from '../../components/Common/Loading';

const AssignmentList = () => {
    const { t } = useLanguage();
    const [assignments, setAssignments] = useState([]);
    const [loading, setLoading] = useState(true);
    const [filterStatus, setFilterStatus] = useState('');

    useEffect(() => {
        fetchAssignments();
    }, [filterStatus]);

    const fetchAssignments = async () => {
        try {
            setLoading(true);
            const response = filterStatus 
                ? await assignmentService.getByStatus(filterStatus)
                : await assignmentService.getAll();
            const data = Array.isArray(response.data) 
                ? response.data 
                : (response.data?.data || []);
            setAssignments(data);
        } catch (error) {
            console.error('Error fetching assignments:', error);
        } finally {
            setLoading(false);
        }
    };

    const handleDelete = async (id) => {
        if (window.confirm(t('deleteConfirm'))) {
            try {
                await assignmentService.delete(id);
                fetchAssignments();
            } catch (error) {
                console.error('Error deleting assignment:', error);
                alert(t('error'));
            }
        }
    };

    const getStatusBadge = (status) => {
        const statusMap = {
            active: { class: 'success', label: 'نشط' },
            inactive: { class: 'secondary', label: 'غير نشط' },
            completed: { class: 'info', label: 'مكتمل' },
        };
        const statusInfo = statusMap[status] || { class: 'secondary', label: status };
        return <span className={`badge badge-${statusInfo.class}`}>{statusInfo.label}</span>;
    };

    if (loading) {
        return <Loading />;
    }

    return (
        <div>
            <div className="page-header">
                <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center' }}>
                    <div>
                        <h1 className="page-title">{t('assignments')}</h1>
                        <p className="page-subtitle">إدارة تعيينات الموظفين</p>
                    </div>
                    <Link to="/assignments/create" className="btn btn-primary">
                        {t('addAssignment')}
                    </Link>
                </div>
            </div>

            <div className="card" style={{ marginBottom: '1rem' }}>
                <div className="card-body">
                    <div className="row">
                        <div className="col-md-4">
                            <label className="form-label">{t('filterByStatus')}</label>
                            <select
                                className="form-control"
                                value={filterStatus}
                                onChange={(e) => setFilterStatus(e.target.value)}
                            >
                                <option value="">{t('allStatuses')}</option>
                                <option value="active">نشط</option>
                                <option value="inactive">غير نشط</option>
                                <option value="completed">مكتمل</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div className="card">
                <div className="table-responsive">
                    <table className="table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{t('employee')}</th>
                                <th>{t('assignmentType')}</th>
                                <th>{t('startDate')}</th>
                                <th>{t('endDate')}</th>
                                <th>{t('status')}</th>
                                <th>{t('actions')}</th>
                            </tr>
                        </thead>
                        <tbody>
                            {assignments.length === 0 ? (
                                <tr>
                                    <td colSpan="7" style={{ textAlign: 'center', padding: '2rem' }}>
                                        {t('noData')}
                                    </td>
                                </tr>
                            ) : (
                                assignments.map((assignment) => (
                                    <tr key={assignment.id}>
                                        <td>{assignment.id}</td>
                                        <td>
                                            {assignment.employee 
                                                ? `${assignment.employee.first_name} ${assignment.employee.last_name}`
                                                : '-'}
                                        </td>
                                        <td>{assignment.assignment_type?.name || '-'}</td>
                                        <td>
                                            {assignment.start_date 
                                                ? new Date(assignment.start_date).toLocaleDateString('ar-EG')
                                                : '-'}
                                        </td>
                                        <td>
                                            {assignment.end_date 
                                                ? new Date(assignment.end_date).toLocaleDateString('ar-EG')
                                                : '-'}
                                        </td>
                                        <td>{getStatusBadge(assignment.status)}</td>
                                        <td>
                                            <div style={{ display: 'flex', gap: '0.5rem' }}>
                                                <Link 
                                                    to={`/assignments/${assignment.id}/edit`} 
                                                    className="btn btn-sm btn-warning"
                                                    title={t('edit')}
                                                >
                                                    ✏️
                                                </Link>
                                                <button
                                                    onClick={() => handleDelete(assignment.id)}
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

export default AssignmentList;

