import React, { useState, useEffect } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { useLanguage } from '../../context/LanguageContext';
import { assignmentService, employeeService, assignmentTypeService } from '../../services/apiService';
import Loading from '../../components/Common/Loading';

const AssignmentForm = () => {
    const { t } = useLanguage();
    const navigate = useNavigate();
    const { id } = useParams();
    const isEdit = Boolean(id);

    const [loading, setLoading] = useState(false);
    const [employees, setEmployees] = useState([]);
    const [assignmentTypes, setAssignmentTypes] = useState([]);
    const [formData, setFormData] = useState({
        employee_id: '',
        assignment_type_id: '',
        start_date: '',
        end_date: '',
        status: 'active',
        notes: '',
    });
    const [errors, setErrors] = useState({});

    useEffect(() => {
        fetchInitialData();
    }, []);

    useEffect(() => {
        if (isEdit && employees.length > 0 && assignmentTypes.length > 0) {
            fetchAssignment();
        }
    }, [id, employees.length, assignmentTypes.length]);

    const fetchInitialData = async () => {
        try {
            setLoading(true);
            const [employeesRes, typesRes] = await Promise.all([
                employeeService.getAll(),
                assignmentTypeService.getAll(),
            ]);

            const employeesData = Array.isArray(employeesRes.data) 
                ? employeesRes.data 
                : (employeesRes.data?.data || []);
            setEmployees(employeesData);

            const typesData = Array.isArray(typesRes.data) 
                ? typesRes.data 
                : (typesRes.data?.data || []);
            setAssignmentTypes(typesData);
        } catch (error) {
            console.error('Error fetching initial data:', error);
            alert(t('error'));
        } finally {
            setLoading(false);
        }
    };

    const fetchAssignment = async () => {
        try {
            setLoading(true);
            const response = await assignmentService.getOne(id);
            const assignment = response.data;
            setFormData({
                employee_id: assignment.employee_id,
                assignment_type_id: assignment.assignment_type_id,
                start_date: assignment.start_date || '',
                end_date: assignment.end_date || '',
                status: assignment.status,
                notes: assignment.notes || '',
            });
        } catch (error) {
            console.error('Error fetching assignment:', error);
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
            const dataToSend = {
                ...formData,
                start_date: formData.start_date || null,
                end_date: formData.end_date || null,
            };
            
            if (isEdit) {
                await assignmentService.update(id, dataToSend);
            } else {
                await assignmentService.create(dataToSend);
            }
            navigate('/assignments');
        } catch (error) {
            console.error('Error saving assignment:', error);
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

    if (loading && (employees.length === 0 || assignmentTypes.length === 0)) {
        return <Loading />;
    }

    return (
        <div>
            <div className="page-header">
                <h1 className="page-title">
                    {isEdit ? t('editAssignment') : t('addAssignment')}
                </h1>
            </div>

            <div className="card">
                <div className="card-body">
                    <form onSubmit={handleSubmit}>
                        <div className="row">
                            <div className="col-md-6">
                                <div className="form-group">
                                    <label className="form-label">
                                        {t('employee')} *
                                    </label>
                                    <select
                                        name="employee_id"
                                        value={formData.employee_id}
                                        onChange={handleChange}
                                        className={`form-control ${errors.employee_id ? 'is-invalid' : ''}`}
                                        required
                                    >
                                        <option value="">اختر الموظف</option>
                                        {employees.map((emp) => (
                                            <option key={emp.id} value={emp.id}>
                                                {emp.first_name} {emp.last_name}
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
                                        {t('assignmentType')} *
                                    </label>
                                    <select
                                        name="assignment_type_id"
                                        value={formData.assignment_type_id}
                                        onChange={handleChange}
                                        className={`form-control ${errors.assignment_type_id ? 'is-invalid' : ''}`}
                                        required
                                    >
                                        <option value="">اختر نوع التعيين</option>
                                        {assignmentTypes.map((type) => (
                                            <option key={type.id} value={type.id}>
                                                {type.name}
                                            </option>
                                        ))}
                                    </select>
                                    {errors.assignment_type_id && (
                                        <div className="invalid-feedback">{errors.assignment_type_id[0]}</div>
                                    )}
                                </div>
                            </div>

                            <div className="col-md-6">
                                <div className="form-group">
                                    <label className="form-label">
                                        {t('startDate')}
                                    </label>
                                    <input
                                        type="date"
                                        name="start_date"
                                        value={formData.start_date}
                                        onChange={handleChange}
                                        className={`form-control ${errors.start_date ? 'is-invalid' : ''}`}
                                    />
                                    {errors.start_date && (
                                        <div className="invalid-feedback">{errors.start_date[0]}</div>
                                    )}
                                </div>
                            </div>

                            <div className="col-md-6">
                                <div className="form-group">
                                    <label className="form-label">
                                        {t('endDate')}
                                    </label>
                                    <input
                                        type="date"
                                        name="end_date"
                                        value={formData.end_date}
                                        onChange={handleChange}
                                        className={`form-control ${errors.end_date ? 'is-invalid' : ''}`}
                                    />
                                    {errors.end_date && (
                                        <div className="invalid-feedback">{errors.end_date[0]}</div>
                                    )}
                                </div>
                            </div>

                            <div className="col-md-6">
                                <div className="form-group">
                                    <label className="form-label">
                                        {t('status')} *
                                    </label>
                                    <select
                                        name="status"
                                        value={formData.status}
                                        onChange={handleChange}
                                        className={`form-control ${errors.status ? 'is-invalid' : ''}`}
                                        required
                                    >
                                        <option value="active">نشط</option>
                                        <option value="inactive">غير نشط</option>
                                        <option value="completed">مكتمل</option>
                                    </select>
                                    {errors.status && (
                                        <div className="invalid-feedback">{errors.status[0]}</div>
                                    )}
                                </div>
                            </div>

                            <div className="col-md-12">
                                <div className="form-group">
                                    <label className="form-label">
                                        {t('notes')}
                                    </label>
                                    <textarea
                                        name="notes"
                                        value={formData.notes}
                                        onChange={handleChange}
                                        className={`form-control ${errors.notes ? 'is-invalid' : ''}`}
                                        rows="3"
                                    ></textarea>
                                    {errors.notes && (
                                        <div className="invalid-feedback">{errors.notes[0]}</div>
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
                                onClick={() => navigate('/assignments')}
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

export default AssignmentForm;

