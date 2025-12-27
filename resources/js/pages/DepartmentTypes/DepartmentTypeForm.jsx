import React, { useState, useEffect } from 'react';
import { useParams, useNavigate } from 'react-router-dom';
import { useLanguage } from '../../context/LanguageContext';
import { departmentTypeService } from '../../services/apiService';
import Loading from '../../components/Common/Loading';

const DepartmentTypeForm = () => {
    const { t } = useLanguage();
    const { id } = useParams();
    const navigate = useNavigate();
    const [loading, setLoading] = useState(!!id);
    const [types, setTypes] = useState([]);
    const [formData, setFormData] = useState({
        name_ar: '',
        name_en: '',
        code: '',
        hierarchy_level: 1,
        parent_type_id: '',
        description: '',
        is_active: true,
    });

    useEffect(() => {
        fetchParentTypes();
        if (id) {
            fetchType();
        }
    }, [id]);

    const fetchType = async () => {
        try {
            setLoading(true);
            const response = await departmentTypeService.getOne(id);
            const type = response.data;
            setFormData({
                name_ar: type.name_ar || '',
                name_en: type.name_en || '',
                code: type.code || '',
                hierarchy_level: type.hierarchy_level || 1,
                parent_type_id: type.parent_type_id || '',
                description: type.description || '',
                is_active: type.is_active !== undefined ? type.is_active : true,
            });
        } catch (error) {
            console.error('Error fetching department type:', error);
            alert(t('error'));
        } finally {
            setLoading(false);
        }
    };

    const fetchParentTypes = async () => {
        try {
            const response = await departmentTypeService.getAll();
            setTypes(response.data.filter(t => !id || t.id !== parseInt(id)));
        } catch (error) {
            console.error('Error fetching parent types:', error);
        }
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        try {
            if (id) {
                await departmentTypeService.update(id, formData);
                alert(t('updateSuccess'));
            } else {
                await departmentTypeService.create(formData);
                alert(t('saveSuccess'));
            }
            navigate('/department-types');
        } catch (error) {
            console.error('Error saving department type:', error);
            alert(error.response?.data?.error || t('error'));
        }
    };

    if (loading) {
        return <Loading />;
    }

    return (
        <div>
            <div className="page-header">
                <h1 className="page-title">{id ? t('editDepartmentType') : t('addDepartmentType')}</h1>
                <button onClick={() => navigate('/department-types')} className="btn btn-secondary">
                    ← {t('back')}
                </button>
            </div>

            <div className="card">
                <div className="card-body">
                    <form onSubmit={handleSubmit}>
                        <div className="row">
                            <div className="col-md-6">
                                <div className="form-group">
                                    <label className="form-label">{t('nameAr')} *</label>
                                    <input
                                        type="text"
                                        className="form-control"
                                        value={formData.name_ar}
                                        onChange={(e) => setFormData({ ...formData, name_ar: e.target.value })}
                                        required
                                    />
                                </div>
                            </div>
                            <div className="col-md-6">
                                <div className="form-group">
                                    <label className="form-label">{t('nameEn')} *</label>
                                    <input
                                        type="text"
                                        className="form-control"
                                        value={formData.name_en}
                                        onChange={(e) => setFormData({ ...formData, name_en: e.target.value })}
                                        required
                                    />
                                </div>
                            </div>
                            <div className="col-md-6">
                                <div className="form-group">
                                    <label className="form-label">{t('code')}</label>
                                    <input
                                        type="text"
                                        className="form-control"
                                        value={formData.code}
                                        onChange={(e) => setFormData({ ...formData, code: e.target.value })}
                                    />
                                </div>
                            </div>
                            <div className="col-md-6">
                                <div className="form-group">
                                    <label className="form-label">{t('hierarchyLevel')} *</label>
                                    <input
                                        type="number"
                                        className="form-control"
                                        value={formData.hierarchy_level}
                                        onChange={(e) => setFormData({ ...formData, hierarchy_level: parseInt(e.target.value) || 1 })}
                                        min="1"
                                        required
                                    />
                                </div>
                            </div>
                            <div className="col-md-6">
                                <div className="form-group">
                                    <label className="form-label">{t('parentType')}</label>
                                    <select
                                        className="form-control"
                                        value={formData.parent_type_id}
                                        onChange={(e) => setFormData({ ...formData, parent_type_id: e.target.value || null })}
                                    >
                                        <option value="">{t('none')}</option>
                                        {types.map(type => (
                                            <option key={type.id} value={type.id}>
                                                {type.name_ar} {type.name_en && `(${type.name_en})`}
                                            </option>
                                        ))}
                                    </select>
                                </div>
                            </div>
                            <div className="col-md-6">
                                <div className="form-group">
                                    <label className="form-label">
                                        <input
                                            type="checkbox"
                                            checked={formData.is_active}
                                            onChange={(e) => setFormData({ ...formData, is_active: e.target.checked })}
                                            className="me-2"
                                        />
                                        {t('isActive')}
                                    </label>
                                </div>
                            </div>
                            <div className="col-md-12">
                                <div className="form-group">
                                    <label className="form-label">{t('description')}</label>
                                    <textarea
                                        className="form-control"
                                        value={formData.description}
                                        onChange={(e) => setFormData({ ...formData, description: e.target.value })}
                                        rows="3"
                                    />
                                </div>
                            </div>
                        </div>

                        <div className="form-actions mt-3">
                            <button type="submit" className="btn btn-primary">
                                {t('save')}
                            </button>
                            <button 
                                type="button" 
                                className="btn btn-outline"
                                onClick={() => navigate('/department-types')}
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

export default DepartmentTypeForm;

