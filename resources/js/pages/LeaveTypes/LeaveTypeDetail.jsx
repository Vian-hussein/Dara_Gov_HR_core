import React, { useState, useEffect } from 'react';
import { useNavigate, useParams, Link } from 'react-router-dom';
import { useLanguage } from '../../context/LanguageContext';
import { leaveTypeService, leaveTypeRuleService, assignmentTypeService } from '../../services/apiService';
import Loading from '../../components/Common/Loading';

const LeaveTypeDetail = () => {
    const { t } = useLanguage();
    const navigate = useNavigate();
    const { id } = useParams();
    const [leaveType, setLeaveType] = useState(null);
    const [rules, setRules] = useState([]);
    const [assignmentTypes, setAssignmentTypes] = useState([]);
    const [loading, setLoading] = useState(true);
    const [showRuleModal, setShowRuleModal] = useState(false);
    const [editingRule, setEditingRule] = useState(null);
    const [ruleForm, setRuleForm] = useState({
        leave_type_id: id,
        assignment_type_id: '',
        min_years_service: 0,
        max_years_service: '',
        min_age: '',
        max_age: '',
        annual_quota_days: 0,
        paid_ratio: 1.00,
    });
    const [ruleErrors, setRuleErrors] = useState({});

    useEffect(() => {
        fetchData();
    }, [id]);

    const fetchData = async () => {
        try {
            setLoading(true);
            const [typeRes, rulesRes, assignmentTypesRes] = await Promise.all([
                leaveTypeService.getOne(id),
                leaveTypeRuleService.getByLeaveType(id),
                assignmentTypeService.getAll(),
            ]);

            setLeaveType(typeRes.data);
            
            const rulesData = Array.isArray(rulesRes.data) 
                ? rulesRes.data 
                : (rulesRes.data?.data || []);
            setRules(rulesData);

            const assignmentTypesData = Array.isArray(assignmentTypesRes.data) 
                ? assignmentTypesRes.data 
                : (assignmentTypesRes.data?.data || []);
            setAssignmentTypes(assignmentTypesData);
        } catch (error) {
            console.error('Error fetching data:', error);
            alert(t('error'));
        } finally {
            setLoading(false);
        }
    };

    const handleAddRule = () => {
        setEditingRule(null);
        setRuleForm({
            leave_type_id: id,
            assignment_type_id: '',
            min_years_service: 0,
            max_years_service: '',
            min_age: '',
            max_age: '',
            annual_quota_days: 0,
            paid_ratio: 1.00,
        });
        setRuleErrors({});
        setShowRuleModal(true);
    };

    const handleEditRule = (rule) => {
        setEditingRule(rule);
        setRuleForm({
            leave_type_id: id,
            assignment_type_id: rule.assignment_type_id || '',
            min_years_service: rule.min_years_service,
            max_years_service: rule.max_years_service || '',
            min_age: rule.min_age || '',
            max_age: rule.max_age || '',
            annual_quota_days: rule.annual_quota_days,
            paid_ratio: rule.paid_ratio,
        });
        setRuleErrors({});
        setShowRuleModal(true);
    };

    const handleSaveRule = async (e) => {
        e.preventDefault();
        setRuleErrors({});

        try {
            const dataToSend = {
                ...ruleForm,
                assignment_type_id: ruleForm.assignment_type_id || null,
                max_years_service: ruleForm.max_years_service || null,
                min_age: ruleForm.min_age || null,
                max_age: ruleForm.max_age || null,
            };

            if (editingRule) {
                await leaveTypeRuleService.update(editingRule.id, dataToSend);
            } else {
                await leaveTypeRuleService.create(dataToSend);
            }
            
            setShowRuleModal(false);
            fetchData();
        } catch (error) {
            console.error('Error saving rule:', error);
            if (error.response?.data?.errors) {
                setRuleErrors(error.response.data.errors);
            } else {
                alert(t('error'));
            }
        }
    };

    const handleDeleteRule = async (ruleId) => {
        if (window.confirm(t('deleteConfirm'))) {
            try {
                await leaveTypeRuleService.delete(ruleId);
                fetchData();
            } catch (error) {
                console.error('Error deleting rule:', error);
                alert(t('error'));
            }
        }
    };

    const handleRuleFormChange = (e) => {
        const { name, value } = e.target;
        setRuleForm(prev => ({
            ...prev,
            [name]: value
        }));
    };

    if (loading) {
        return <Loading />;
    }

    if (!leaveType) {
        return <div>{t('noData')}</div>;
    }

    return (
        <div>
            <div className="page-header">
                <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center' }}>
                    <h1 className="page-title">{t('viewLeaveType')}</h1>
                    <div style={{ display: 'flex', gap: '0.5rem' }}>
                        <Link to={`/leave-types/${id}/edit`} className="btn btn-warning">
                            {t('edit')}
                        </Link>
                        <button onClick={() => navigate('/leave-types')} className="btn btn-secondary">
                            رجوع
                        </button>
                    </div>
                </div>
            </div>

            <div className="row">
                <div className="col-md-6">
                    <div className="card">
                        <div className="card-header">
                            <h3>معلومات نوع الإجازة</h3>
                        </div>
                        <div className="card-body">
                            <div className="row">
                                <div className="col-md-6 mb-3">
                                    <strong>{t('nameAr')}:</strong>
                                    <div>{leaveType.name_ar}</div>
                                </div>

                                <div className="col-md-6 mb-3">
                                    <strong>{t('name')}:</strong>
                                    <div>{leaveType.name}</div>
                                </div>

                                <div className="col-md-6 mb-3">
                                    <strong>{t('genderRestriction')}:</strong>
                                    <div>
                                        {leaveType.gender_restriction === 'all' && 'الكل'}
                                        {leaveType.gender_restriction === 'male' && 'ذكور'}
                                        {leaveType.gender_restriction === 'female' && 'إناث'}
                                    </div>
                                </div>

                                <div className="col-md-6 mb-3">
                                    <strong>{t('maxCarryDays')}:</strong>
                                    <div>{leaveType.max_carry_days || '-'}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div className="col-md-6">
                    <div className="card">
                        <div className="card-header">
                            <h3>الخصائص</h3>
                        </div>
                        <div className="card-body">
                            <div className="mb-3">
                                <strong>{t('requiresApproval')}:</strong>
                                <span className={`badge badge-${leaveType.requires_approval ? 'success' : 'secondary'} ms-2`}>
                                    {leaveType.requires_approval ? 'نعم' : 'لا'}
                                </span>
                            </div>

                            <div className="mb-3">
                                <strong>{t('requiresDocument')}:</strong>
                                <span className={`badge badge-${leaveType.requires_document ? 'success' : 'secondary'} ms-2`}>
                                    {leaveType.requires_document ? 'نعم' : 'لا'}
                                </span>
                            </div>

                            <div className="mb-3">
                                <strong>{t('paid')}:</strong>
                                <span className={`badge badge-${leaveType.paid ? 'success' : 'danger'} ms-2`}>
                                    {leaveType.paid ? 'مدفوعة' : 'غير مدفوعة'}
                                </span>
                            </div>

                            <div className="mb-3">
                                <strong>{t('affectsBalance')}:</strong>
                                <span className={`badge badge-${leaveType.affects_balance ? 'success' : 'secondary'} ms-2`}>
                                    {leaveType.affects_balance ? 'نعم' : 'لا'}
                                </span>
                            </div>

                            <div className="mb-3">
                                <strong>{t('carryForward')}:</strong>
                                <span className={`badge badge-${leaveType.carry_forward ? 'success' : 'secondary'} ms-2`}>
                                    {leaveType.carry_forward ? 'نعم' : 'لا'}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {/* Rules Section */}
            <div className="card" style={{ marginTop: '1.5rem' }}>
                <div className="card-header" style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center' }}>
                    <h3>{t('leaveTypeRules')}</h3>
                    <button onClick={handleAddRule} className="btn btn-sm btn-primary">
                        {t('addRule')}
                    </button>
                </div>
                <div className="table-responsive">
                    <table className="table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{t('assignmentType')}</th>
                                <th>{t('yearsOfService')}</th>
                                <th>{t('ageRange')}</th>
                                <th>{t('quota')}</th>
                                <th>{t('paidRatio')}</th>
                                <th>{t('actions')}</th>
                            </tr>
                        </thead>
                        <tbody>
                            {rules.length === 0 ? (
                                <tr>
                                    <td colSpan="7" style={{ textAlign: 'center', padding: '2rem' }}>
                                        لا توجد قواعد محددة
                                    </td>
                                </tr>
                            ) : (
                                rules.map((rule) => (
                                    <tr key={rule.id}>
                                        <td>{rule.id}</td>
                                        <td>{rule.assignment_type?.name_ar || rule.assignment_type?.name || t('all')}</td>
                                        <td>
                                            {rule.min_years_service} - {rule.max_years_service || '∞'}
                                        </td>
                                        <td>
                                            {rule.min_age ? `${rule.min_age} - ${rule.max_age || '∞'}` : '-'}
                                        </td>
                                        <td>{rule.annual_quota_days} يوم</td>
                                        <td>{(rule.paid_ratio * 100).toFixed(0)}%</td>
                                        <td>
                                            <div style={{ display: 'flex', gap: '0.5rem' }}>
                                                <button
                                                    onClick={() => handleEditRule(rule)}
                                                    className="btn btn-sm btn-warning"
                                                    title={t('edit')}
                                                >
                                                    ✏️
                                                </button>
                                                <button
                                                    onClick={() => handleDeleteRule(rule.id)}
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

            {/* Rule Modal */}
            {showRuleModal && (
                <div className="modal" style={{ display: 'block', backgroundColor: 'rgba(0,0,0,0.5)' }}>
                    <div className="modal-dialog">
                        <div className="modal-content">
                            <div className="modal-header">
                                <h5 className="modal-title">
                                    {editingRule ? t('editRule') : t('addRule')}
                                </h5>
                                <button onClick={() => setShowRuleModal(false)} className="close">×</button>
                            </div>
                            <form onSubmit={handleSaveRule}>
                                <div className="modal-body">
                                    <div className="form-group">
                                        <label>{t('assignmentType')}</label>
                                        <select
                                            name="assignment_type_id"
                                            value={ruleForm.assignment_type_id || ''}
                                            onChange={handleRuleFormChange}
                                            className={`form-control ${ruleErrors.assignment_type_id ? 'is-invalid' : ''}`}
                                        >
                                            <option value="">{t('all')}</option>
                                            {assignmentTypes.map((type) => (
                                                <option key={type.id} value={type.id}>
                                                    {type.name_ar || type.name}
                                                </option>
                                            ))}
                                        </select>
                                        {ruleErrors.assignment_type_id && (
                                            <div className="invalid-feedback">{ruleErrors.assignment_type_id[0]}</div>
                                        )}
                                        <small className="form-text text-muted">
                                            اختر "الكل" لتطبيق القاعدة على جميع أنواع التعيين
                                        </small>
                                    </div>

                                    <div className="form-group">
                                        <label>{t('minYearsService')} *</label>
                                        <input
                                            type="number"
                                            name="min_years_service"
                                            value={ruleForm.min_years_service}
                                            onChange={handleRuleFormChange}
                                            className={`form-control ${ruleErrors.min_years_service ? 'is-invalid' : ''}`}
                                            required
                                            min="0"
                                        />
                                        {ruleErrors.min_years_service && (
                                            <div className="invalid-feedback">{ruleErrors.min_years_service[0]}</div>
                                        )}
                                    </div>

                                    <div className="form-group">
                                        <label>{t('maxYearsService')}</label>
                                        <input
                                            type="number"
                                            name="max_years_service"
                                            value={ruleForm.max_years_service}
                                            onChange={handleRuleFormChange}
                                            className={`form-control ${ruleErrors.max_years_service ? 'is-invalid' : ''}`}
                                            min="0"
                                            placeholder="اتركه فارغاً لعدم وجود حد أقصى"
                                        />
                                        {ruleErrors.max_years_service && (
                                            <div className="invalid-feedback">{ruleErrors.max_years_service[0]}</div>
                                        )}
                                    </div>

                                    <div className="form-group">
                                        <label>{t('minAge')}</label>
                                        <input
                                            type="number"
                                            name="min_age"
                                            value={ruleForm.min_age}
                                            onChange={handleRuleFormChange}
                                            className={`form-control ${ruleErrors.min_age ? 'is-invalid' : ''}`}
                                            min="18"
                                            max="100"
                                            placeholder="الحد الأدنى للعمر (اختياري)"
                                        />
                                        {ruleErrors.min_age && (
                                            <div className="invalid-feedback">{ruleErrors.min_age[0]}</div>
                                        )}
                                    </div>

                                    <div className="form-group">
                                        <label>{t('maxAge')}</label>
                                        <input
                                            type="number"
                                            name="max_age"
                                            value={ruleForm.max_age}
                                            onChange={handleRuleFormChange}
                                            className={`form-control ${ruleErrors.max_age ? 'is-invalid' : ''}`}
                                            min="18"
                                            max="100"
                                            placeholder="الحد الأقصى للعمر (اختياري)"
                                        />
                                        {ruleErrors.max_age && (
                                            <div className="invalid-feedback">{ruleErrors.max_age[0]}</div>
                                        )}
                                    </div>

                                    <div className="form-group">
                                        <label>{t('annualQuotaDays')} *</label>
                                        <input
                                            type="number"
                                            name="annual_quota_days"
                                            value={ruleForm.annual_quota_days}
                                            onChange={handleRuleFormChange}
                                            className={`form-control ${ruleErrors.annual_quota_days ? 'is-invalid' : ''}`}
                                            required
                                            min="0"
                                        />
                                        {ruleErrors.annual_quota_days && (
                                            <div className="invalid-feedback">{ruleErrors.annual_quota_days[0]}</div>
                                        )}
                                    </div>

                                    <div className="form-group">
                                        <label>{t('paidRatio')} * (0-1)</label>
                                        <input
                                            type="number"
                                            name="paid_ratio"
                                            value={ruleForm.paid_ratio}
                                            onChange={handleRuleFormChange}
                                            className={`form-control ${ruleErrors.paid_ratio ? 'is-invalid' : ''}`}
                                            required
                                            min="0"
                                            max="1"
                                            step="0.01"
                                        />
                                        {ruleErrors.paid_ratio && (
                                            <div className="invalid-feedback">{ruleErrors.paid_ratio[0]}</div>
                                        )}
                                        <small className="form-text text-muted">
                                            1.00 = 100% من الأجر، 0.50 = 50% من الأجر
                                        </small>
                                    </div>
                                </div>
                                <div className="modal-footer">
                                    <button type="button" onClick={() => setShowRuleModal(false)} className="btn btn-secondary">
                                        {t('cancel')}
                                    </button>
                                    <button type="submit" className="btn btn-primary">
                                        {t('save')}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
};

export default LeaveTypeDetail;

