import { useState, useEffect } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { classificationService } from '../../services/apiService';
import { useLanguage } from '../../context/LanguageContext';
import Loading from '../../components/Common/Loading';

const ClassificationForm = () => {
    const { t } = useLanguage();
    const navigate = useNavigate();
    const { id } = useParams();
    const isEditMode = Boolean(id);

    const [loading, setLoading] = useState(isEditMode);
    const [saving, setSaving] = useState(false);
    const [errors, setErrors] = useState({});
    const [parentClassifications, setParentClassifications] = useState([]);
    
    const [formData, setFormData] = useState({
        parent_id: '',
        name: '',
        code: '',
        hierarchy_level: 1,
        base_salary: '',
        is_active: true,
        legal_document_number: '',
        legal_document_type: '',
        legal_issuance_date: '',
        effective_date: '',
        legal_source_url: '',
        description: '',
    });

    useEffect(() => {
        fetchParentClassifications();
        if (isEditMode) {
            fetchClassification();
        }
    }, [id]);

    const fetchParentClassifications = async () => {
        try {
            const response = await classificationService.getAll();
            const data = Array.isArray(response.data) ? response.data : (response.data?.data || []);
            setParentClassifications(data.filter(c => c.id != id)); // Exclude self if editing
        } catch (err) {
            console.error('Error fetching parent classifications:', err);
        }
    };

    const fetchClassification = async () => {
        try {
            setLoading(true);
            const response = await classificationService.getOne(id);
            const classification = response.data;
            setFormData({
                parent_id: classification.parent_id || '',
                name: classification.name,
                code: classification.code,
                hierarchy_level: classification.hierarchy_level,
                base_salary: classification.base_salary || '',
                is_active: classification.is_active,
                legal_document_number: classification.legal_document_number || '',
                legal_document_type: classification.legal_document_type || '',
                legal_issuance_date: classification.legal_issuance_date || '',
                effective_date: classification.effective_date || '',
                legal_source_url: classification.legal_source_url || '',
                description: classification.description || '',
            });
        } catch (err) {
            console.error('Error fetching classification:', err);
            alert(t('loadError'));
            navigate('/classifications');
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
        // Clear error for this field
        if (errors[name]) {
            setErrors(prev => ({ ...prev, [name]: null }));
        }
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        setSaving(true);
        setErrors({});

        try {
            // Clean up the data
            const dataToSubmit = {
                ...formData,
                parent_id: formData.parent_id || null,
                base_salary: formData.base_salary || null,
                legal_document_number: formData.legal_document_number || null,
                legal_document_type: formData.legal_document_type || null,
                legal_issuance_date: formData.legal_issuance_date || null,
                effective_date: formData.effective_date || null,
                legal_source_url: formData.legal_source_url || null,
                description: formData.description || null,
            };

            if (isEditMode) {
                await classificationService.update(id, dataToSubmit);
            } else {
                await classificationService.create(dataToSubmit);
            }

            navigate('/classifications');
        } catch (err) {
            if (err.response?.data?.errors) {
                setErrors(err.response.data.errors);
            } else if (err.response?.data?.error) {
                alert(err.response.data.error);
            } else {
                alert(t('saveError'));
            }
            console.error('Error saving classification:', err);
        } finally {
            setSaving(false);
        }
    };

    if (loading) return <Loading />;

    return (
        <div className="page-container">
            <div className="page-header">
                <h1 className="page-title">
                    {isEditMode ? t('editClassification') : t('addClassification')}
                </h1>
            </div>

            <div className="card">
                <div className="card-body">
                    <form onSubmit={handleSubmit}>
                        <div className="row">
                            {/* Basic Information */}
                            <div className="col-md-12">
                                <h5 className="section-title">{t('basicInfo')}</h5>
                            </div>

                            <div className="col-md-6">
                                <div className="form-group">
                                    <label>{t('name')} *</label>
                                    <input
                                        type="text"
                                        name="name"
                                        value={formData.name}
                                        onChange={handleChange}
                                        className={`form-control ${errors.name ? 'is-invalid' : ''}`}
                                        required
                                    />
                                    {errors.name && (
                                        <div className="invalid-feedback">{errors.name[0]}</div>
                                    )}
                                </div>
                            </div>

                            <div className="col-md-6">
                                <div className="form-group">
                                    <label>{t('code')} *</label>
                                    <input
                                        type="text"
                                        name="code"
                                        value={formData.code}
                                        onChange={handleChange}
                                        className={`form-control ${errors.code ? 'is-invalid' : ''}`}
                                        required
                                    />
                                    {errors.code && (
                                        <div className="invalid-feedback">{errors.code[0]}</div>
                                    )}
                                </div>
                            </div>

                            <div className="col-md-4">
                                <div className="form-group">
                                    <label>{t('parentClassification')}</label>
                                    <select
                                        name="parent_id"
                                        value={formData.parent_id}
                                        onChange={handleChange}
                                        className={`form-control ${errors.parent_id ? 'is-invalid' : ''}`}
                                    >
                                        <option value="">{t('none')}</option>
                                        {parentClassifications.map(pc => (
                                            <option key={pc.id} value={pc.id}>
                                                {pc.name} ({pc.code})
                                            </option>
                                        ))}
                                    </select>
                                    {errors.parent_id && (
                                        <div className="invalid-feedback">{errors.parent_id[0]}</div>
                                    )}
                                </div>
                            </div>

                            <div className="col-md-4">
                                <div className="form-group">
                                    <label>{t('hierarchyLevel')} *</label>
                                    <input
                                        type="number"
                                        name="hierarchy_level"
                                        value={formData.hierarchy_level}
                                        onChange={handleChange}
                                        className={`form-control ${errors.hierarchy_level ? 'is-invalid' : ''}`}
                                        required
                                        min="1"
                                    />
                                    {errors.hierarchy_level && (
                                        <div className="invalid-feedback">{errors.hierarchy_level[0]}</div>
                                    )}
                                </div>
                            </div>

                            <div className="col-md-4">
                                <div className="form-group">
                                    <label>{t('baseSalary')}</label>
                                    <input
                                        type="number"
                                        name="base_salary"
                                        value={formData.base_salary}
                                        onChange={handleChange}
                                        className={`form-control ${errors.base_salary ? 'is-invalid' : ''}`}
                                        min="0"
                                        step="0.01"
                                    />
                                    {errors.base_salary && (
                                        <div className="invalid-feedback">{errors.base_salary[0]}</div>
                                    )}
                                </div>
                            </div>

                            <div className="col-md-12">
                                <div className="form-group">
                                    <div className="form-check">
                                        <input
                                            type="checkbox"
                                            name="is_active"
                                            checked={formData.is_active}
                                            onChange={handleChange}
                                            className="form-check-input"
                                            id="is_active"
                                        />
                                        <label className="form-check-label" htmlFor="is_active">
                                            {t('isActive')}
                                        </label>
                                    </div>
                                </div>
                            </div>

                            {/* Legal Information */}
                            <div className="col-md-12">
                                <h5 className="section-title">{t('legalInfo')}</h5>
                            </div>

                            <div className="col-md-6">
                                <div className="form-group">
                                    <label>{t('legalDocumentNumber')}</label>
                                    <input
                                        type="text"
                                        name="legal_document_number"
                                        value={formData.legal_document_number}
                                        onChange={handleChange}
                                        className={`form-control ${errors.legal_document_number ? 'is-invalid' : ''}`}
                                    />
                                    {errors.legal_document_number && (
                                        <div className="invalid-feedback">{errors.legal_document_number[0]}</div>
                                    )}
                                </div>
                            </div>

                            <div className="col-md-6">
                                <div className="form-group">
                                    <label>{t('legalDocumentType')}</label>
                                    <select
                                        name="legal_document_type"
                                        value={formData.legal_document_type}
                                        onChange={handleChange}
                                        className={`form-control ${errors.legal_document_type ? 'is-invalid' : ''}`}
                                    >
                                        <option value="">{t('select')}</option>
                                        <option value="law">{t('law')}</option>
                                        <option value="decree">{t('decree')}</option>
                                        <option value="decision">{t('decision')}</option>
                                        <option value="instruction">{t('instruction')}</option>
                                        <option value="other">{t('other')}</option>
                                    </select>
                                    {errors.legal_document_type && (
                                        <div className="invalid-feedback">{errors.legal_document_type[0]}</div>
                                    )}
                                </div>
                            </div>

                            <div className="col-md-6">
                                <div className="form-group">
                                    <label>{t('legalIssuanceDate')}</label>
                                    <input
                                        type="date"
                                        name="legal_issuance_date"
                                        value={formData.legal_issuance_date}
                                        onChange={handleChange}
                                        className={`form-control ${errors.legal_issuance_date ? 'is-invalid' : ''}`}
                                    />
                                    {errors.legal_issuance_date && (
                                        <div className="invalid-feedback">{errors.legal_issuance_date[0]}</div>
                                    )}
                                </div>
                            </div>

                            <div className="col-md-6">
                                <div className="form-group">
                                    <label>{t('effectiveDate')}</label>
                                    <input
                                        type="date"
                                        name="effective_date"
                                        value={formData.effective_date}
                                        onChange={handleChange}
                                        className={`form-control ${errors.effective_date ? 'is-invalid' : ''}`}
                                    />
                                    {errors.effective_date && (
                                        <div className="invalid-feedback">{errors.effective_date[0]}</div>
                                    )}
                                </div>
                            </div>

                            <div className="col-md-12">
                                <div className="form-group">
                                    <label>{t('legalSourceUrl')}</label>
                                    <input
                                        type="url"
                                        name="legal_source_url"
                                        value={formData.legal_source_url}
                                        onChange={handleChange}
                                        className={`form-control ${errors.legal_source_url ? 'is-invalid' : ''}`}
                                        placeholder="https://example.com/document.pdf"
                                    />
                                    {errors.legal_source_url && (
                                        <div className="invalid-feedback">{errors.legal_source_url[0]}</div>
                                    )}
                                </div>
                            </div>

                            <div className="col-md-12">
                                <div className="form-group">
                                    <label>{t('description')}</label>
                                    <textarea
                                        name="description"
                                        value={formData.description}
                                        onChange={handleChange}
                                        className={`form-control ${errors.description ? 'is-invalid' : ''}`}
                                        rows="4"
                                    />
                                    {errors.description && (
                                        <div className="invalid-feedback">{errors.description[0]}</div>
                                    )}
                                </div>
                            </div>
                        </div>

                        <div className="form-actions">
                            <button
                                type="button"
                                onClick={() => navigate('/classifications')}
                                className="btn btn-secondary"
                            >
                                {t('cancel')}
                            </button>
                            <button type="submit" className="btn btn-primary" disabled={saving}>
                                {saving ? t('saving') : t('save')}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    );
};

export default ClassificationForm;

