import React, { useState, useEffect } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { useLanguage } from '../../context/LanguageContext';
import { assignmentTypeService } from '../../services/apiService';
import Loading from '../../components/Common/Loading';

const AssignmentTypeForm = () => {
    const { t } = useLanguage();
    const navigate = useNavigate();
    const { id } = useParams();
    const isEdit = Boolean(id);

    const [loading, setLoading] = useState(false);
    const [formData, setFormData] = useState({
        name: '',
        has_insurance: false,
        can_get_promoted: false,
        compensatable: false,
    });
    const [errors, setErrors] = useState({});

    useEffect(() => {
        if (isEdit) {
            fetchAssignmentType();
        }
    }, [id]);

    const fetchAssignmentType = async () => {
        try {
            setLoading(true);
            const response = await assignmentTypeService.getOne(id);
            const type = response.data;
            setFormData({
                name: type.name,
                has_insurance: type.has_insurance,
                can_get_promoted: type.can_get_promoted,
                compensatable: type.compensatable,
            });
        } catch (error) {
            console.error('Error fetching assignment type:', error);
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
                await assignmentTypeService.update(id, formData);
            } else {
                await assignmentTypeService.create(formData);
            }
            navigate('/assignment-types');
        } catch (error) {
            console.error('Error saving assignment type:', error);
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
                    {isEdit ? t('editAssignmentType') : t('addAssignmentType')}
                </h1>
            </div>

            <div className="card">
                <div className="card-body">
                    <form onSubmit={handleSubmit}>
                        <div className="row">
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
                                        placeholder="مثال: موظف رسمي، موظف مؤقت، متعاقد"
                                    />
                                    {errors.name && (
                                        <div className="invalid-feedback">{errors.name[0]}</div>
                                    )}
                                </div>
                            </div>

                            <div className="col-md-12" style={{ marginTop: '1rem' }}>
                                <div className="row">
                                    <div className="col-md-4">
                                        <div className="form-check">
                                            <input
                                                type="checkbox"
                                                name="has_insurance"
                                                checked={formData.has_insurance}
                                                onChange={handleChange}
                                                className="form-check-input"
                                                id="has_insurance"
                                            />
                                            <label className="form-check-label" htmlFor="has_insurance">
                                                {t('hasInsurance')}
                                            </label>
                                        </div>
                                    </div>

                                    <div className="col-md-4">
                                        <div className="form-check">
                                            <input
                                                type="checkbox"
                                                name="can_get_promoted"
                                                checked={formData.can_get_promoted}
                                                onChange={handleChange}
                                                className="form-check-input"
                                                id="can_get_promoted"
                                            />
                                            <label className="form-check-label" htmlFor="can_get_promoted">
                                                {t('canGetPromoted')}
                                            </label>
                                        </div>
                                    </div>

                                    <div className="col-md-4">
                                        <div className="form-check">
                                            <input
                                                type="checkbox"
                                                name="compensatable"
                                                checked={formData.compensatable}
                                                onChange={handleChange}
                                                className="form-check-input"
                                                id="compensatable"
                                            />
                                            <label className="form-check-label" htmlFor="compensatable">
                                                {t('compensatable')}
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
                                onClick={() => navigate('/assignment-types')}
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

export default AssignmentTypeForm;

