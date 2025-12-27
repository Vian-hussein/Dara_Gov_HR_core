import React, { useState, useEffect } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { useLanguage } from '../../context/LanguageContext';
import { leaveTypeService } from '../../services/apiService';
import Loading from '../../components/Common/Loading';

const LeaveTypeForm = () => {
    const { t } = useLanguage();
    const navigate = useNavigate();
    const { id } = useParams();
    const isEdit = Boolean(id);

    const [loading, setLoading] = useState(false);
    const [formData, setFormData] = useState({
        name: '',
        name_ar: '',
        requires_approval: true,
        requires_document: false,
        paid: true,
        affects_balance: true,
        gender_restriction: 'all',
        carry_forward: false,
        max_carry_days: 0,
    });
    const [errors, setErrors] = useState({});

    useEffect(() => {
        if (isEdit) {
            fetchLeaveType();
        }
    }, [id]);

    const fetchLeaveType = async () => {
        try {
            setLoading(true);
            const response = await leaveTypeService.getOne(id);
            const type = response.data;
            setFormData({
                name: type.name,
                name_ar: type.name_ar,
                requires_approval: type.requires_approval,
                requires_document: type.requires_document,
                paid: type.paid,
                affects_balance: type.affects_balance,
                gender_restriction: type.gender_restriction,
                carry_forward: type.carry_forward,
                max_carry_days: type.max_carry_days,
            });
        } catch (error) {
            console.error('Error fetching leave type:', error);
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
                await leaveTypeService.update(id, formData);
            } else {
                await leaveTypeService.create(formData);
            }
            navigate('/leave-types');
        } catch (error) {
            console.error('Error saving leave type:', error);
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
        const { name, value, type, checked } = e.target;
        setFormData(prev => ({
            ...prev,
            [name]: type === 'checkbox' ? checked : value
        }));
    };

    if (loading && isEdit) {
        return <Loading />;
    }

    return (
        <div>
            <div className="page-header">
                <h1 className="page-title">
                    {isEdit ? t('editLeaveType') : t('addLeaveType')}
                </h1>
            </div>

            <div className="card">
                <div className="card-body">
                    <form onSubmit={handleSubmit}>
                        <div className="row">
                            <div className="col-md-6">
                                <div className="form-group">
                                    <label className="form-label">
                                        {t('nameAr')} *
                                    </label>
                                    <input
                                        type="text"
                                        name="name_ar"
                                        value={formData.name_ar}
                                        onChange={handleChange}
                                        className={`form-control ${errors.name_ar ? 'is-invalid' : ''}`}
                                        required
                                        maxLength="100"
                                    />
                                    {errors.name_ar && (
                                        <div className="invalid-feedback">{errors.name_ar[0]}</div>
                                    )}
                                </div>
                            </div>

                            <div className="col-md-6">
                                <div className="form-group">
                                    <label className="form-label">
                                        {t('name')} *
                                    </label>
                                    <input
                                        type="text"
                                        name="name"
                                        value={formData.name}
                                        onChange={handleChange}
                                        className={`form-control ${errors.name ? 'is-invalid' : ''}`}
                                        required
                                        maxLength="100"
                                    />
                                    {errors.name && (
                                        <div className="invalid-feedback">{errors.name[0]}</div>
                                    )}
                                </div>
                            </div>

                            <div className="col-md-6">
                                <div className="form-group">
                                    <label className="form-label">
                                        {t('genderRestriction')} *
                                    </label>
                                    <select
                                        name="gender_restriction"
                                        value={formData.gender_restriction}
                                        onChange={handleChange}
                                        className={`form-control ${errors.gender_restriction ? 'is-invalid' : ''}`}
                                        required
                                    >
                                        <option value="all">الكل</option>
                                        <option value="male">ذكور فقط</option>
                                        <option value="female">إناث فقط</option>
                                    </select>
                                    {errors.gender_restriction && (
                                        <div className="invalid-feedback">{errors.gender_restriction[0]}</div>
                                    )}
                                </div>
                            </div>

                            <div className="col-md-6">
                                <div className="form-group">
                                    <label className="form-label">
                                        {t('maxCarryDays')}
                                    </label>
                                    <input
                                        type="number"
                                        name="max_carry_days"
                                        value={formData.max_carry_days}
                                        onChange={handleChange}
                                        className={`form-control ${errors.max_carry_days ? 'is-invalid' : ''}`}
                                        min="0"
                                    />
                                    {errors.max_carry_days && (
                                        <div className="invalid-feedback">{errors.max_carry_days[0]}</div>
                                    )}
                                </div>
                            </div>

                            <div className="col-md-12">
                                <div className="row">
                                    <div className="col-md-3">
                                        <div className="form-check">
                                            <input
                                                type="checkbox"
                                                name="requires_approval"
                                                checked={formData.requires_approval}
                                                onChange={handleChange}
                                                className="form-check-input"
                                                id="requires_approval"
                                            />
                                            <label className="form-check-label" htmlFor="requires_approval">
                                                {t('requiresApproval')}
                                            </label>
                                        </div>
                                    </div>

                                    <div className="col-md-3">
                                        <div className="form-check">
                                            <input
                                                type="checkbox"
                                                name="requires_document"
                                                checked={formData.requires_document}
                                                onChange={handleChange}
                                                className="form-check-input"
                                                id="requires_document"
                                            />
                                            <label className="form-check-label" htmlFor="requires_document">
                                                {t('requiresDocument')}
                                            </label>
                                        </div>
                                    </div>

                                    <div className="col-md-3">
                                        <div className="form-check">
                                            <input
                                                type="checkbox"
                                                name="paid"
                                                checked={formData.paid}
                                                onChange={handleChange}
                                                className="form-check-input"
                                                id="paid"
                                            />
                                            <label className="form-check-label" htmlFor="paid">
                                                {t('paid')}
                                            </label>
                                        </div>
                                    </div>

                                    <div className="col-md-3">
                                        <div className="form-check">
                                            <input
                                                type="checkbox"
                                                name="affects_balance"
                                                checked={formData.affects_balance}
                                                onChange={handleChange}
                                                className="form-check-input"
                                                id="affects_balance"
                                            />
                                            <label className="form-check-label" htmlFor="affects_balance">
                                                {t('affectsBalance')}
                                            </label>
                                        </div>
                                    </div>

                                    <div className="col-md-3" style={{ marginTop: '1rem' }}>
                                        <div className="form-check">
                                            <input
                                                type="checkbox"
                                                name="carry_forward"
                                                checked={formData.carry_forward}
                                                onChange={handleChange}
                                                className="form-check-input"
                                                id="carry_forward"
                                            />
                                            <label className="form-check-label" htmlFor="carry_forward">
                                                {t('carryForward')}
                                            </label>
                                        </div>
                                    </div>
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
                                onClick={() => navigate('/leave-types')}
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

export default LeaveTypeForm;

