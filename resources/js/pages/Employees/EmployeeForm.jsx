import React, { useState, useEffect } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { useLanguage } from '../../context/LanguageContext';
import { employeeService, departmentService } from '../../services/apiService';
import Loading from '../../components/Common/Loading';

const EmployeeForm = () => {
    const { t } = useLanguage();
    const navigate = useNavigate();
    const { id } = useParams();
    const isEdit = Boolean(id);

    const [loading, setLoading] = useState(false);
    const [departments, setDepartments] = useState([]);
    const [formData, setFormData] = useState({
        first_name: '',
        middle_name: '',
        last_name: '',
        mother_name: '',
        national_id: '',
        personal_id: '',
        email: '',
        phone: '',
        birth_date: '',
        gender: 'male',
        status: 'active',
        department_id: '',
        hire_date: '',
        start_date: '',
    });
    const [errors, setErrors] = useState({});

    useEffect(() => {
        fetchDepartments();
        if (isEdit) {
            fetchEmployee();
        }
    }, [id]);

    const fetchDepartments = async () => {
        try {
            const response = await departmentService.getAll();
            setDepartments(response.data);
        } catch (error) {
            console.error('Error fetching departments:', error);
        }
    };

    const fetchEmployee = async () => {
        try {
            setLoading(true);
            const response = await employeeService.getOne(id);
            const employee = response.data;
            setFormData({
                first_name: employee.first_name || '',
                middle_name: employee.middle_name || '',
                last_name: employee.last_name || '',
                mother_name: employee.mother_name || '',
                national_id: employee.national_id || '',
                personal_id: employee.personal_id || '',
                email: employee.email || '',
                phone: employee.phone || '',
                birth_date: employee.birth_date || '',
                gender: employee.gender || 'male',
                status: employee.status || 'active',
                department_id: employee.department_id || '',
                hire_date: employee.hire_date || '',
                start_date: employee.start_date || '',
            });
        } catch (error) {
            console.error('Error fetching employee:', error);
        } finally {
            setLoading(false);
        }
    };

    const handleChange = (e) => {
        const { name, value } = e.target;
        setFormData(prev => ({ ...prev, [name]: value }));
        if (errors[name]) {
            setErrors(prev => ({ ...prev, [name]: null }));
        }
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        setErrors({});

        try {
            setLoading(true);
            if (isEdit) {
                await employeeService.update(id, formData);
                alert(t('updateSuccess'));
            } else {
                await employeeService.create(formData);
                alert(t('saveSuccess'));
            }
            navigate('/employees');
        } catch (error) {
            console.error('Error saving employee:', error);
            if (error.response?.data?.errors) {
                setErrors(error.response.data.errors);
            } else {
                alert(t('error'));
            }
        } finally {
            setLoading(false);
        }
    };

    if (loading && isEdit) {
        return <Loading />;
    }

    return (
        <div>
            <div className="page-header">
                <h1 className="page-title">
                    {isEdit ? 'تعديل موظف' : 'إضافة موظف جديد'}
                </h1>
            </div>

            <form onSubmit={handleSubmit} className="card">
                <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(250px, 1fr))', gap: '1rem' }}>
                    <div className="form-group">
                        <label className="form-label">{t('firstName')} *</label>
                        <input
                            type="text"
                            name="first_name"
                            className="form-control"
                            value={formData.first_name}
                            onChange={handleChange}
                            required
                        />
                        {errors.first_name && <span className="form-error">{errors.first_name[0]}</span>}
                    </div>

                    <div className="form-group">
                        <label className="form-label">{t('middleName')}</label>
                        <input
                            type="text"
                            name="middle_name"
                            className="form-control"
                            value={formData.middle_name}
                            onChange={handleChange}
                        />
                    </div>

                    <div className="form-group">
                        <label className="form-label">{t('lastName')} *</label>
                        <input
                            type="text"
                            name="last_name"
                            className="form-control"
                            value={formData.last_name}
                            onChange={handleChange}
                            required
                        />
                        {errors.last_name && <span className="form-error">{errors.last_name[0]}</span>}
                    </div>

                    <div className="form-group">
                        <label className="form-label">{t('motherName')}</label>
                        <input
                            type="text"
                            name="mother_name"
                            className="form-control"
                            value={formData.mother_name}
                            onChange={handleChange}
                        />
                    </div>

                    <div className="form-group">
                        <label className="form-label">{t('nationalId')} *</label>
                        <input
                            type="text"
                            name="national_id"
                            className="form-control"
                            value={formData.national_id}
                            onChange={handleChange}
                            required
                        />
                        {errors.national_id && <span className="form-error">{errors.national_id[0]}</span>}
                    </div>

                    <div className="form-group">
                        <label className="form-label">{t('personalId')}</label>
                        <input
                            type="text"
                            name="personal_id"
                            className="form-control"
                            value={formData.personal_id}
                            onChange={handleChange}
                        />
                    </div>

                    <div className="form-group">
                        <label className="form-label">{t('email')}</label>
                        <input
                            type="email"
                            name="email"
                            className="form-control"
                            value={formData.email}
                            onChange={handleChange}
                        />
                        {errors.email && <span className="form-error">{errors.email[0]}</span>}
                    </div>

                    <div className="form-group">
                        <label className="form-label">{t('phone')}</label>
                        <input
                            type="tel"
                            name="phone"
                            className="form-control"
                            value={formData.phone}
                            onChange={handleChange}
                        />
                    </div>

                    <div className="form-group">
                        <label className="form-label">{t('birthDate')} *</label>
                        <input
                            type="date"
                            name="birth_date"
                            className="form-control"
                            value={formData.birth_date}
                            onChange={handleChange}
                            required
                        />
                    </div>

                    <div className="form-group">
                        <label className="form-label">{t('gender')} *</label>
                        <select
                            name="gender"
                            className="form-control"
                            value={formData.gender}
                            onChange={handleChange}
                            required
                        >
                            <option value="male">{t('male')}</option>
                            <option value="female">{t('female')}</option>
                        </select>
                    </div>

                    <div className="form-group">
                        <label className="form-label">{t('status')} *</label>
                        <select
                            name="status"
                            className="form-control"
                            value={formData.status}
                            onChange={handleChange}
                            required
                        >
                            <option value="active">{t('active')}</option>
                            <option value="inactive">{t('inactive')}</option>
                            <option value="on_leave">{t('onLeave')}</option>
                            <option value="retired">{t('retired')}</option>
                            <option value="terminated">{t('terminated')}</option>
                        </select>
                    </div>

                    <div className="form-group">
                        <label className="form-label">{t('department')}</label>
                        <select
                            name="department_id"
                            className="form-control"
                            value={formData.department_id}
                            onChange={handleChange}
                        >
                            <option value="">اختر الإدارة</option>
                            {departments.map(dept => (
                                <option key={dept.id} value={dept.id}>
                                    {dept.name}
                                </option>
                            ))}
                        </select>
                    </div>

                    <div className="form-group">
                        <label className="form-label">{t('hireDate')}</label>
                        <input
                            type="date"
                            name="hire_date"
                            className="form-control"
                            value={formData.hire_date}
                            onChange={handleChange}
                        />
                    </div>

                    <div className="form-group">
                        <label className="form-label">تاريخ المباشرة</label>
                        <input
                            type="date"
                            name="start_date"
                            className="form-control"
                            value={formData.start_date}
                            onChange={handleChange}
                        />
                    </div>
                </div>

                <div className="mt-3 flex gap-2">
                    <button 
                        type="submit" 
                        className="btn btn-primary"
                        disabled={loading}
                    >
                        {loading ? t('loading') : t('save')}
                    </button>
                    <button 
                        type="button" 
                        className="btn btn-outline"
                        onClick={() => navigate('/employees')}
                        disabled={loading}
                    >
                        {t('cancel')}
                    </button>
                </div>
            </form>
        </div>
    );
};

export default EmployeeForm;


