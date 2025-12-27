import React, { useState, useEffect } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { useLanguage } from '../../context/LanguageContext';
import { leaveRequestService, leaveTypeService, employeeService } from '../../services/apiService';
import Loading from '../../components/Common/Loading';

const LeaveForm = () => {
    const { t } = useLanguage();
    const navigate = useNavigate();
    const { id } = useParams();
    const isEdit = Boolean(id);

    const [loading, setLoading] = useState(false);
    const [employees, setEmployees] = useState([]);
    const [leaveTypes, setLeaveTypes] = useState([]);
    const [formData, setFormData] = useState({
        employee_id: '',
        leave_type_id: '',
        start_date: '',
        end_date: '',
        days_count: '',
        reason: '',
        document_path: '',
        attachment: '',
    });
    const [errors, setErrors] = useState({});

    useEffect(() => {
        fetchOptions();
        if (isEdit) {
            fetchLeave();
        }
    }, [id]);

    useEffect(() => {
        // Calculate days when dates change
        if (formData.start_date && formData.end_date) {
            const start = new Date(formData.start_date);
            const end = new Date(formData.end_date);
            const diffTime = Math.abs(end - start);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
            setFormData(prev => ({ ...prev, days_count: diffDays }));
        }
    }, [formData.start_date, formData.end_date]);

    const fetchOptions = async () => {
        try {
            const [employeesRes, typesRes] = await Promise.all([
                employeeService.getAll(),
                leaveTypeService.getAll(),
            ]);

            const employeesData = Array.isArray(employeesRes.data) 
                ? employeesRes.data 
                : (employeesRes.data?.data || []);
            
            const typesData = Array.isArray(typesRes.data) 
                ? typesRes.data 
                : (typesRes.data?.data || []);

            setEmployees(employeesData);
            setLeaveTypes(typesData);
        } catch (error) {
            console.error('Error fetching options:', error);
        }
    };

    const fetchLeave = async () => {
        try {
            setLoading(true);
            const response = await leaveRequestService.getOne(id);
            const leave = response.data;
            setFormData({
                employee_id: leave.employee_id,
                leave_type_id: leave.leave_type_id,
                start_date: leave.start_date,
                end_date: leave.end_date,
                days_count: leave.days_count,
                reason: leave.reason || '',
                document_path: leave.document_path || '',
                attachment: leave.attachment || '',
            });
        } catch (error) {
            console.error('Error fetching leave:', error);
            alert(t('error'));
        } finally {
            setLoading(false);
        }
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        setErrors({});

        try {
            setLoading(true);
            if (isEdit) {
                await leaveRequestService.update(id, formData);
            } else {
                await leaveRequestService.create(formData);
            }
            navigate('/leaves');
        } catch (error) {
            console.error('Error saving leave:', error);
            if (error.response?.data?.errors) {
                setErrors(error.response.data.errors);
            } else {
                alert(t('error'));
            }
        } finally {
            setLoading(false);
        }
    };

    const handleChange = (e) => {
        const { name, value } = e.target;
        setFormData(prev => ({
            ...prev,
            [name]: value
        }));
    };

    if (loading && isEdit) {
        return <Loading />;
    }

    return (
        <div>
            <div className="page-header">
                <h1 className="page-title">
                    {isEdit ? t('editLeaveRequest') : t('addLeaveRequest')}
                </h1>
            </div>

            <div className="card">
                <div className="card-body">
                    <form onSubmit={handleSubmit}>
                        <div className="row">
                            <div className="col-md-6">
                                <div className="form-group">
                                    <label className="form-label">
                                        {t('employees')} *
                                    </label>
                                    <select
                                        name="employee_id"
                                        value={formData.employee_id}
                                        onChange={handleChange}
                                        className={`form-control ${errors.employee_id ? 'is-invalid' : ''}`}
                                        required
                                    >
                                        <option value="">اختر الموظف</option>
                                        {employees.map((employee) => (
                                            <option key={employee.id} value={employee.id}>
                                                {employee.first_name} {employee.last_name}
                                            </option>
                                        ))}
                                    </select>
                                    {errors.employee_id && (
                                        <div className="invalid-feedback">{errors.employee_id[0]}</div>
                                    )}
                                </div>
                            </div>

                            <div className="col-md-6">
                                <div className="form-group">
                                    <label className="form-label">
                                        {t('leaveType')} *
                                    </label>
                                    <select
                                        name="leave_type_id"
                                        value={formData.leave_type_id}
                                        onChange={handleChange}
                                        className={`form-control ${errors.leave_type_id ? 'is-invalid' : ''}`}
                                        required
                                    >
                                        <option value="">اختر نوع الإجازة</option>
                                        {leaveTypes.map((type) => (
                                            <option key={type.id} value={type.id}>
                                                {type.name_ar || type.name}
                                            </option>
                                        ))}
                                    </select>
                                    {errors.leave_type_id && (
                                        <div className="invalid-feedback">{errors.leave_type_id[0]}</div>
                                    )}
                                </div>
                            </div>

                            <div className="col-md-4">
                                <div className="form-group">
                                    <label className="form-label">
                                        {t('startDate')} *
                                    </label>
                                    <input
                                        type="date"
                                        name="start_date"
                                        value={formData.start_date}
                                        onChange={handleChange}
                                        className={`form-control ${errors.start_date ? 'is-invalid' : ''}`}
                                        required
                                    />
                                    {errors.start_date && (
                                        <div className="invalid-feedback">{errors.start_date[0]}</div>
                                    )}
                                </div>
                            </div>

                            <div className="col-md-4">
                                <div className="form-group">
                                    <label className="form-label">
                                        {t('endDate')} *
                                    </label>
                                    <input
                                        type="date"
                                        name="end_date"
                                        value={formData.end_date}
                                        onChange={handleChange}
                                        className={`form-control ${errors.end_date ? 'is-invalid' : ''}`}
                                        required
                                        min={formData.start_date}
                                    />
                                    {errors.end_date && (
                                        <div className="invalid-feedback">{errors.end_date[0]}</div>
                                    )}
                                </div>
                            </div>

                            <div className="col-md-4">
                                <div className="form-group">
                                    <label className="form-label">
                                        {t('daysCount')} *
                                    </label>
                                    <input
                                        type="number"
                                        name="days_count"
                                        value={formData.days_count}
                                        onChange={handleChange}
                                        className={`form-control ${errors.days_count ? 'is-invalid' : ''}`}
                                        required
                                        min="1"
                                        readOnly
                                    />
                                    {errors.days_count && (
                                        <div className="invalid-feedback">{errors.days_count[0]}</div>
                                    )}
                                </div>
                            </div>

                            <div className="col-md-12">
                                <div className="form-group">
                                    <label className="form-label">
                                        {t('reason')}
                                    </label>
                                    <textarea
                                        name="reason"
                                        value={formData.reason}
                                        onChange={handleChange}
                                        className={`form-control ${errors.reason ? 'is-invalid' : ''}`}
                                        rows="3"
                                    />
                                    {errors.reason && (
                                        <div className="invalid-feedback">{errors.reason[0]}</div>
                                    )}
                                </div>
                            </div>

                            <div className="col-md-6">
                                <div className="form-group">
                                    <label className="form-label">
                                        {t('documentPath')}
                                    </label>
                                    <input
                                        type="text"
                                        name="document_path"
                                        value={formData.document_path}
                                        onChange={handleChange}
                                        className={`form-control ${errors.document_path ? 'is-invalid' : ''}`}
                                        placeholder="مسار الوثيقة"
                                        maxLength="255"
                                    />
                                    {errors.document_path && (
                                        <div className="invalid-feedback">{errors.document_path[0]}</div>
                                    )}
                                </div>
                            </div>

                            <div className="col-md-6">
                                <div className="form-group">
                                    <label className="form-label">
                                        {t('attachment')}
                                    </label>
                                    <input
                                        type="text"
                                        name="attachment"
                                        value={formData.attachment}
                                        onChange={handleChange}
                                        className={`form-control ${errors.attachment ? 'is-invalid' : ''}`}
                                        placeholder="رابط المرفق"
                                    />
                                    {errors.attachment && (
                                        <div className="invalid-feedback">{errors.attachment[0]}</div>
                                    )}
                                </div>
                            </div>
                        </div>

                        <div style={{ display: 'flex', gap: '1rem', marginTop: '1.5rem' }}>
                            <button
                                type="submit"
                                className="btn btn-primary"
                                disabled={loading}
                            >
                                {loading ? t('loading') : t('save')}
                            </button>
                            <button
                                type="button"
                                onClick={() => navigate('/leaves')}
                                className="btn btn-secondary"
                            >
                                {t('cancel')}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    );
};

export default LeaveForm;

