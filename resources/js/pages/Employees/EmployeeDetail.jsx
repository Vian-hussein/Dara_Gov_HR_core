import React, { useState, useEffect } from 'react';
import { useParams, useNavigate, Link } from 'react-router-dom';
import { employeeService, leaveTypeService, employeeLeaveBalanceService } from '../../services/apiService';
import { useLanguage } from '../../context/LanguageContext';
import Loading from '../../components/Common/Loading';
import StatusBadge from '../../components/Common/StatusBadge';
import Tabs, { Tab } from '../../components/Common/Tabs';

const EmployeeDetail = () => {
    const { t } = useLanguage();
    const { id } = useParams();
    const navigate = useNavigate();
    const [employee, setEmployee] = useState(null);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState(null);

    useEffect(() => {
        fetchEmployee();
    }, [id]);

    const fetchEmployee = async () => {
        try {
            setLoading(true);
            setError(null);
            const response = await employeeService.getOne(id);
            // Handle both direct employee object and nested employee object
            const employeeData = response.data.employee || response.data;
            setEmployee(employeeData);
            
            // If there's an error message in the response, log it
            if (response.data.error) {
                console.warn('Partial data loaded:', response.data.message);
            }
        } catch (err) {
            const errorMessage = err.response?.data?.message || err.message || 'Failed to load employee';
            setError(errorMessage);
            console.error('Error fetching employee:', err);
            console.error('Error details:', err.response?.data);
        } finally {
            setLoading(false);
        }
    };

    const formatDate = (date) => {
        if (!date) return '-';
        return new Date(date).toLocaleDateString('ar-EG', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
    };

    const calculateAge = (birthDate) => {
        if (!birthDate) return '-';
        const today = new Date();
        const birth = new Date(birthDate);
        let age = today.getFullYear() - birth.getFullYear();
        const monthDiff = today.getMonth() - birth.getMonth();
        if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birth.getDate())) {
            age--;
        }
        return `${age} ${t('yearsOld')}`;
    };

    if (loading) return <Loading />;
    if (error) return <div className="alert alert-danger">{error}</div>;
    if (!employee) return <div className="alert alert-warning">{t('notFound')}</div>;

    const fullName = `${employee.first_name || ''} ${employee.middle_name || ''} ${employee.last_name || ''}`.trim();

    return (
        <div className="page-container">
            <div className="page-header">
                <div>
                    <h1 className="page-title">{fullName}</h1>
                    <p className="page-subtitle">{employee.national_id} • {employee.department?.name || '-'}</p>
                </div>
                <div className="page-actions">
                    <Link to={`/employees/${id}/edit`} className="btn btn-warning">
                        ✏️ {t('edit')}
                    </Link>
                    <button onClick={() => navigate('/employees')} className="btn btn-secondary">
                        ← {t('back')}
                    </button>
                </div>
            </div>

            <div className="row">
                {/* Personal Information */}
                <div className="col-md-6">
                    <div className="card mb-3">
                        <div className="card-header">
                            <h5>👤 {t('personalInformation')}</h5>
                        </div>
                        <div className="card-body">
                            <div className="row">
                                <div className="col-md-6">
                                    <div className="info-item mb-3">
                                        <label className="text-muted small">{t('firstName')}</label>
                                        <p className="mb-0">{employee.first_name || '-'}</p>
                                    </div>
                                </div>
                                <div className="col-md-6">
                                    <div className="info-item mb-3">
                                        <label className="text-muted small">{t('middleName')}</label>
                                        <p className="mb-0">{employee.middle_name || '-'}</p>
                                    </div>
                                </div>
                                <div className="col-md-6">
                                    <div className="info-item mb-3">
                                        <label className="text-muted small">{t('lastName')}</label>
                                        <p className="mb-0">{employee.last_name || '-'}</p>
                                    </div>
                                </div>
                                <div className="col-md-6">
                                    <div className="info-item mb-3">
                                        <label className="text-muted small">{t('motherName')}</label>
                                        <p className="mb-0">{employee.mother_name || '-'}</p>
                                    </div>
                                </div>
                                <div className="col-md-6">
                                    <div className="info-item mb-3">
                                        <label className="text-muted small">{t('nationalId')}</label>
                                        <p className="mb-0">{employee.national_id || '-'}</p>
                                    </div>
                                </div>
                                <div className="col-md-6">
                                    <div className="info-item mb-3">
                                        <label className="text-muted small">{t('personalId')}</label>
                                        <p className="mb-0">{employee.personal_id || '-'}</p>
                                    </div>
                                </div>
                                <div className="col-md-6">
                                    <div className="info-item mb-3">
                                        <label className="text-muted small">{t('birthDate')}</label>
                                        <p className="mb-0">{formatDate(employee.birth_date)}</p>
                                    </div>
                                </div>
                                <div className="col-md-6">
                                    <div className="info-item mb-3">
                                        <label className="text-muted small">{t('age')}</label>
                                        <p className="mb-0">{calculateAge(employee.birth_date)}</p>
                                    </div>
                                </div>
                                <div className="col-md-6">
                                    <div className="info-item mb-3">
                                        <label className="text-muted small">{t('gender')}</label>
                                        <p className="mb-0">{employee.gender === 'male' ? t('male') : t('female')}</p>
                                    </div>
                                </div>
                                <div className="col-md-6">
                                    <div className="info-item mb-3">
                                        <label className="text-muted small">{t('placeOfBirth')}</label>
                                        <p className="mb-0">{employee.place_of_birth || '-'}</p>
                                    </div>
                                </div>
                                <div className="col-md-6">
                                    <div className="info-item mb-3">
                                        <label className="text-muted small">{t('civilRegistryPlace')}</label>
                                        <p className="mb-0">{employee.civil_registry_place || '-'}</p>
                                    </div>
                                </div>
                                <div className="col-md-6">
                                    <div className="info-item mb-3">
                                        <label className="text-muted small">{t('civilRegistryNumber')}</label>
                                        <p className="mb-0">{employee.civil_registry_number || '-'}</p>
                                    </div>
                                </div>
                                <div className="col-md-6">
                                    <div className="info-item mb-3">
                                        <label className="text-muted small">{t('insuranceNumber')}</label>
                                        <p className="mb-0">{employee.insurance_number || '-'}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {/* Employment Information */}
                <div className="col-md-6">
                    <div className="card mb-3">
                        <div className="card-header">
                            <h5>💼 {t('employmentInformation')}</h5>
                        </div>
                        <div className="card-body">
                            <div className="row">
                                <div className="col-md-12">
                                    <div className="info-item mb-3">
                                        <label className="text-muted small">{t('status')}</label>
                                        <p className="mb-0">
                                            <StatusBadge status={employee.status} />
                                        </p>
                                    </div>
                                </div>
                                <div className="col-md-6">
                                    <div className="info-item mb-3">
                                        <label className="text-muted small">{t('department')}</label>
                                        <p className="mb-0">{employee.department?.name || '-'}</p>
                                    </div>
                                </div>
                                <div className="col-md-6">
                                    <div className="info-item mb-3">
                                        <label className="text-muted small">{t('manager')}</label>
                                        <p className="mb-0">
                                            {employee.manager 
                                                ? `${employee.manager.first_name} ${employee.manager.last_name}`
                                                : '-'
                                            }
                                        </p>
                                    </div>
                                </div>
                                <div className="col-md-6">
                                    <div className="info-item mb-3">
                                        <label className="text-muted small">{t('hireDate')}</label>
                                        <p className="mb-0">{formatDate(employee.hire_date)}</p>
                                    </div>
                                </div>
                                <div className="col-md-6">
                                    <div className="info-item mb-3">
                                        <label className="text-muted small">{t('startDate')}</label>
                                        <p className="mb-0">{formatDate(employee.start_date)}</p>
                                    </div>
                                </div>
                                {employee.positions && employee.positions.length > 0 && (
                                    <>
                                        {(() => {
                                            const currentPos = employee.positions.find(p => p.is_current && p.is_primary) || employee.positions.find(p => p.is_current) || employee.positions[0];
                                            return currentPos ? (
                                                <>
                                                    <div className="col-md-6">
                                                        <div className="info-item mb-3">
                                                            <label className="text-muted small">{t('currentPosition')}</label>
                                                            <p className="mb-0">{currentPos.position?.name || '-'}</p>
                                                        </div>
                                                    </div>
                                                    <div className="col-md-6">
                                                        <div className="info-item mb-3">
                                                            <label className="text-muted small">{t('office')}</label>
                                                            <p className="mb-0">{currentPos.office?.name || '-'}</p>
                                                        </div>
                                                    </div>
                                                </>
                                            ) : null;
                                        })()}
                                    </>
                                )}
                            </div>
                        </div>
                    </div>
                </div>

                {/* Contact Information */}
                <div className="col-md-6">
                    <div className="card mb-3">
                        <div className="card-header">
                            <h5>📞 {t('contactInformation')}</h5>
                        </div>
                        <div className="card-body">
                            <div className="row">
                                <div className="col-md-6">
                                    <div className="info-item mb-3">
                                        <label className="text-muted small">{t('email')}</label>
                                        <p className="mb-0">{employee.email || '-'}</p>
                                    </div>
                                </div>
                                <div className="col-md-6">
                                    <div className="info-item mb-3">
                                        <label className="text-muted small">{t('phone')}</label>
                                        <p className="mb-0">{employee.phone || '-'}</p>
                                    </div>
                                </div>
                            </div>
                            {employee.addresses && employee.addresses.length > 0 && (
                                <div className="mt-3">
                                    <h6 className="mb-2">{t('addresses')}</h6>
                                    {employee.addresses.map((addr, idx) => (
                                        <div key={addr.id || idx} className="mb-2 p-2 bg-light rounded">
                                            <small className="text-muted">{addr.address_type || '-'}</small>
                                            <p className="mb-0 small">{addr.address}</p>
                                            <p className="mb-0 small text-muted">{addr.city}, {addr.country}</p>
                                        </div>
                                    ))}
                                </div>
                            )}
                            {employee.contacts && employee.contacts.length > 0 && (
                                <div className="mt-3">
                                    <h6 className="mb-2">{t('contacts')}</h6>
                                    {employee.contacts.map((contact, idx) => (
                                        <div key={contact.id || idx} className="mb-2 p-2 bg-light rounded">
                                            <small className="text-muted">{contact.contact_type || '-'}</small>
                                            <p className="mb-0 small">{contact.contact_value || '-'}</p>
                                        </div>
                                    ))}
                                </div>
                            )}
                        </div>
                    </div>
                </div>

                {/* Family Information */}
                <div className="col-md-6">
                    <div className="card mb-3">
                        <div className="card-header">
                            <h5>👨‍👩‍👧‍👦 {t('familyInformation')}</h5>
                        </div>
                        <div className="card-body">
                            {employee.spouses && employee.spouses.length > 0 && (
                                <div className="mb-3">
                                    <h6 className="mb-2">{t('spouses')}</h6>
                                    {employee.spouses.map((spouse) => (
                                        <div key={spouse.id} className="mb-2 p-2 bg-light rounded">
                                            <p className="mb-1"><strong>{spouse.name || '-'}</strong></p>
                                            <p className="mb-0 small text-muted">
                                                {t('spouseNationalId')}: {spouse.national_id || '-'} • {formatDate(spouse.marriage_date)}
                                            </p>
                                        </div>
                                    ))}
                                </div>
                            )}
                            {employee.children && employee.children.length > 0 && (
                                <div>
                                    <h6 className="mb-2">{t('children')}</h6>
                                    {employee.children.map((child) => (
                                        <div key={child.id} className="mb-2 p-2 bg-light rounded">
                                            <p className="mb-1">
                                                <strong>{child.name || '-'}</strong>
                                                {child.is_dependent && <span className="badge badge-primary ms-2">{t('isDependent')}</span>}
                                            </p>
                                            <p className="mb-0 small text-muted">
                                                {formatDate(child.birth_date)} • {child.gender === 'male' ? t('male') : t('female')}
                                                {child.education_level && ` • ${child.education_level}`}
                                            </p>
                                        </div>
                                    ))}
                                </div>
                            )}
                            {(!employee.spouses || employee.spouses.length === 0) && 
                             (!employee.children || employee.children.length === 0) && (
                                <p className="text-muted">{t('noDataAvailable')}</p>
                            )}
                        </div>
                    </div>
                </div>
            </div>

            {/* Positions */}
            {employee.positions && employee.positions.length > 0 && (
                <div className="card mb-3">
                    <div className="card-header">
                        <h5>📋 {t('positions')}</h5>
                    </div>
                    <div className="card-body">
                        <div className="table-responsive">
                            <table className="table table-striped">
                                <thead>
                                    <tr>
                                        <th>{t('position')}</th>
                                        <th>{t('office')}</th>
                                        <th>{t('assignmentType')}</th>
                                        <th>{t('startDate')}</th>
                                        <th>{t('endDate')}</th>
                                        <th>{t('status')}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {employee.positions.map((pos) => (
                                        <tr key={pos.id}>
                                            <td>{pos.position?.name || '-'}</td>
                                            <td>{pos.office?.name || '-'}</td>
                                            <td>{pos.assignment_type?.name || '-'}</td>
                                            <td>{formatDate(pos.start_date)}</td>
                                            <td>{formatDate(pos.end_date)}</td>
                                            <td>
                                                {pos.is_current && <span className="badge badge-success">{t('isCurrent')}</span>}
                                                {pos.is_primary && <span className="badge badge-primary ms-1">{t('isPrimary')}</span>}
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            )}

            {/* Bank Accounts */}
            {employee.bank_accounts && employee.bank_accounts.length > 0 && (
                <div className="card mb-3">
                    <div className="card-header">
                        <h5>🏦 {t('bankAccounts')}</h5>
                    </div>
                    <div className="card-body">
                        <div className="table-responsive">
                            <table className="table table-striped">
                                <thead>
                                    <tr>
                                        <th>{t('accountNumber')}</th>
                                        <th>{t('bankName')}</th>
                                        <th>{t('branchName')}</th>
                                        <th>{t('accountType')}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {employee.bank_accounts.map((account) => (
                                        <tr key={account.id}>
                                            <td>{account.account_number || '-'}</td>
                                            <td>{account.bank_name || '-'}</td>
                                            <td>{account.branch_name || '-'}</td>
                                            <td>{account.account_type || '-'}</td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            )}

            {/* Training Courses */}
            {employee.training_courses && employee.training_courses.length > 0 && (
                <div className="card mb-3">
                    <div className="card-header">
                        <h5>🎓 {t('trainingCourses')}</h5>
                    </div>
                    <div className="card-body">
                        <div className="table-responsive">
                            <table className="table table-striped">
                                <thead>
                                    <tr>
                                        <th>{t('courseName')}</th>
                                        <th>{t('courseInstitution')}</th>
                                        <th>{t('courseStartDate')}</th>
                                        <th>{t('courseEndDate')}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {employee.training_courses.map((course) => (
                                        <tr key={course.id}>
                                            <td>{course.name || '-'}</td>
                                            <td>{course.institution || '-'}</td>
                                            <td>{formatDate(course.start_date)}</td>
                                            <td>{formatDate(course.end_date)}</td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            )}

            {/* Certificates */}
            {employee.certificates && employee.certificates.length > 0 && (
                <div className="card mb-3">
                    <div className="card-header">
                        <h5>📜 {t('certificates')}</h5>
                    </div>
                    <div className="card-body">
                        <div className="row">
                            {employee.certificates.map((cert, idx) => (
                                <div key={idx} className="col-md-4 mb-3">
                                    <div className="p-3 bg-light rounded">
                                        <h6>{cert.name || '-'}</h6>
                                        <p className="mb-1 small text-muted">
                                            {t('obtainedDate')}: {formatDate(cert.pivot?.obtained_date)}
                                        </p>
                                        {cert.pivot?.institution && (
                                            <p className="mb-1 small">{cert.pivot.institution}</p>
                                        )}
                                        {cert.pivot?.expiry_date && (
                                            <p className="mb-0 small text-muted">
                                                {t('expiryDate')}: {formatDate(cert.pivot.expiry_date)}
                                            </p>
                                        )}
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>
                </div>
            )}

            {/* Disciplinary Actions */}
            {employee.disciplinary_actions && employee.disciplinary_actions.length > 0 && (
                <div className="card mb-3">
                    <div className="card-header">
                        <h5>⚠️ {t('disciplinaryActions')}</h5>
                    </div>
                    <div className="card-body">
                        <div className="table-responsive">
                            <table className="table table-striped">
                                <thead>
                                    <tr>
                                        <th>{t('actionType')}</th>
                                        <th>{t('incidentDate')}</th>
                                        <th>{t('description')}</th>
                                        <th>{t('actionStatus')}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {employee.disciplinary_actions.map((action) => (
                                        <tr key={action.id}>
                                            <td>{action.type || '-'}</td>
                                            <td>{formatDate(action.incident_date)}</td>
                                            <td>{action.description || '-'}</td>
                                            <td><StatusBadge status={action.status} /></td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            )}

            {/* Documents */}
            {employee.documents && employee.documents.length > 0 && (
                <div className="card mb-3">
                    <div className="card-header">
                        <h5>📄 {t('documents')}</h5>
                    </div>
                    <div className="card-body">
                        <div className="table-responsive">
                            <table className="table table-striped">
                                <thead>
                                    <tr>
                                        <th>{t('documentTitle')}</th>
                                        <th>{t('documentType')}</th>
                                        <th>{t('issueDate')}</th>
                                        <th>{t('expiryDate')}</th>
                                        <th>{t('requiresRenewal')}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {employee.documents.map((doc) => (
                                        <tr key={doc.id}>
                                            <td>{doc.title || '-'}</td>
                                            <td>{doc.type || '-'}</td>
                                            <td>{formatDate(doc.issue_date)}</td>
                                            <td>{formatDate(doc.expiry_date)}</td>
                                            <td>{doc.requires_renewal ? '✓' : '-'}</td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            )}

            {/* Leaves Tab */}
            <div className="card mb-3">
                <div className="card-header">
                    <h5>🏖️ {t('leaves')}</h5>
                </div>
                <div className="card-body">
                    <Tabs defaultTab={0}>
                        <Tab label={t('leaveBalances')} icon="📊">
                            <LeaveBalancesTab 
                                employee={employee} 
                                formatDate={formatDate} 
                                t={t} 
                                onEmployeeUpdate={setEmployee}
                            />
                        </Tab>
                        <Tab label={t('leaveRequests')} icon="📝">
                            <LeaveRequestsTab employee={employee} formatDate={formatDate} t={t} />
                        </Tab>
                    </Tabs>
                </div>
            </div>
        </div>
    );
};

// Leave Balances Tab Component
const LeaveBalancesTab = ({ employee, formatDate, t, onEmployeeUpdate }) => {
    const currentYear = new Date().getFullYear();
    const [leaveTypes, setLeaveTypes] = useState([]);
    const [annualQuotas, setAnnualQuotas] = useState({}); // Map of leave_type_id -> annual_quota_days
    const [loading, setLoading] = useState(true);
    const [refreshing, setRefreshing] = useState(false);
    const [employeeData, setEmployeeData] = useState(employee);

    useEffect(() => {
        fetchLeaveTypes();
        fetchAnnualQuotas();
    }, [employee?.id]);

    useEffect(() => {
        setEmployeeData(employee);
    }, [employee]);

    const fetchLeaveTypes = async () => {
        try {
            setLoading(true);
            const response = await leaveTypeService.getAll();
            const data = Array.isArray(response.data) 
                ? response.data 
                : (response.data?.data || []);
            setLeaveTypes(data);
        } catch (error) {
            console.error('Error fetching leave types:', error);
        } finally {
            setLoading(false);
        }
    };

    const fetchAnnualQuotas = async () => {
        if (!employee?.id) return;
        
        try {
            const response = await employeeLeaveBalanceService.getAnnualQuotas(employee.id, currentYear);
            const quotasData = response.data.quotas || [];
            const quotasMap = {};
            quotasData.forEach(q => {
                quotasMap[q.leave_type_id] = q.annual_quota_days;
            });
            console.log('Fetched annual quotas:', quotasMap);
            setAnnualQuotas(quotasMap);
        } catch (error) {
            console.error('Error fetching annual quotas:', error);
            console.error('Error details:', error.response?.data);
        }
    };

    const handleRecalculateBalances = async () => {
        try {
            setRefreshing(true);
            const calculateResponse = await employeeLeaveBalanceService.calculateForEmployee(employee.id, currentYear);
            console.log('Calculate response:', calculateResponse.data);
            
            // Small delay to ensure database is updated
            await new Promise(resolve => setTimeout(resolve, 500));
            
            // Refresh employee data to get updated balances
            const response = await employeeService.getOne(employee.id);
            const updatedEmployeeData = response.data.employee || response.data;
            console.log('Updated employee data:', updatedEmployeeData);
            console.log('Leave balances:', updatedEmployeeData.leave_balances);
            
            // Refresh annual quotas
            await fetchAnnualQuotas();
            
            // Update local state - create new object reference to force re-render
            const freshEmployeeData = {
                ...updatedEmployeeData,
                leave_balances: updatedEmployeeData.leave_balances ? [...updatedEmployeeData.leave_balances] : []
            };
            setEmployeeData(freshEmployeeData);
            
            // Update parent component's employee state if callback provided
            if (onEmployeeUpdate) {
                onEmployeeUpdate(freshEmployeeData);
            }
        } catch (error) {
            console.error('Error recalculating balances:', error);
            console.error('Error details:', error.response?.data);
            alert(error.response?.data?.message || t('error'));
        } finally {
            setRefreshing(false);
        }
    };

    // Memoize balances calculation to ensure React detects changes
    const balancesData = React.useMemo(() => {
        // Create a map of balances by leave_type_id and year for quick lookup
        const balancesMap = {};
        const leaveBalances = employeeData?.leave_balances || [];
        
        if (leaveBalances.length > 0) {
            leaveBalances.forEach(balance => {
                const key = `${balance.leave_type_id}_${balance.year}`;
                balancesMap[key] = balance;
            });
        }

        // Group balances by year for display
        const balancesByYear = {};
        if (leaveBalances.length > 0) {
            leaveBalances.forEach(balance => {
                if (!balancesByYear[balance.year]) {
                    balancesByYear[balance.year] = {};
                }
                balancesByYear[balance.year][balance.leave_type_id] = balance;
            });
        }

        const years = Object.keys(balancesByYear).sort((a, b) => b - a);
        // Always include current year
        if (!years.includes(currentYear.toString())) {
            years.unshift(currentYear.toString());
        }
        
        return { balancesMap, balancesByYear, years };
    }, [employeeData?.leave_balances, currentYear]);
    
    const { balancesMap, balancesByYear, years } = balancesData;
    
    // Debug logging
    useEffect(() => {
        console.log('EmployeeData updated:', employeeData);
        console.log('Leave balances:', employeeData?.leave_balances);
        console.log('Balances by year:', balancesByYear);
        console.log('Years:', years);
    }, [employeeData, balancesByYear, years]);

    if (loading) {
        return <Loading />;
    }

    if (!leaveTypes || leaveTypes.length === 0) {
        return (
            <div className="alert alert-info">
                {t('noLeaveTypes')}
            </div>
        );
    }

    return (
        <div>
            <div className="mb-3" style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center' }}>
                <div>
                    <h6 className="mb-0">{t('leaveBalances')}</h6>
                    <small className="text-muted">
                        {t('calculatedFromRules')}
                    </small>
                </div>
                <button
                    onClick={handleRecalculateBalances}
                    disabled={refreshing}
                    className="btn btn-sm btn-primary"
                    title={t('recalculateBalances')}
                >
                    {refreshing ? '⏳' : '🔄'} {t('refresh')}
                </button>
            </div>
            {years.map(year => {
                const yearBalances = balancesByYear[year] || {};
                
                return (
                    <div key={year} className="mb-4">
                        <h6 className="mb-3">
                            {t('year')} {year}
                            {parseInt(year) === currentYear && (
                                <span className="badge badge-primary ms-2">{t('currentYear')}</span>
                            )}
                        </h6>
                        <div className="table-responsive">
                            <table className="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>{t('leaveType')}</th>
                                        <th>{t('annualQuota')}</th>
                                        <th>{t('initialQuota')}</th>
                                        <th>{t('carriedOver')}</th>
                                        <th>{t('used')}</th>
                                        <th>{t('remaining')}</th>
                                        <th>{t('utilization')}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {leaveTypes.map((leaveType) => {
                                        const balance = yearBalances[leaveType.id];
                                        // Annual quota comes from calculated quotas (from applicable rules)
                                        // Fallback to balance's initial_quota if quota not yet calculated
                                        // Use !== undefined to handle 0 values correctly
                                        const annualQuota = annualQuotas[leaveType.id] !== undefined 
                                            ? annualQuotas[leaveType.id] 
                                            : (balance?.initial_quota !== undefined ? balance.initial_quota : null);
                                        const initialQuota = balance?.initial_quota ?? 0;
                                        const carriedOver = balance?.carried_over_days || 0;
                                        const usedDays = balance?.used_days || 0;
                                        
                                        // Calculate remaining days: (initial_quota + carried_over) - used_days
                                        // Use balance.remaining_days if available, otherwise calculate it
                                        let remainingDays;
                                        if (balance && balance.remaining_days !== null && balance.remaining_days !== undefined) {
                                            remainingDays = balance.remaining_days;
                                        } else if (balance) {
                                            // Calculate if not provided
                                            remainingDays = Math.max(0, (initialQuota + carriedOver) - usedDays);
                                        } else {
                                            // No balance record - show 0 as remaining (quota is determined by rules)
                                            remainingDays = 0;
                                        }
                                        
                                        const totalAvailable = initialQuota + carriedOver;
                                        const utilization = totalAvailable > 0 
                                            ? ((usedDays / totalAvailable) * 100).toFixed(1)
                                            : 0;
                                        const isLowBalance = totalAvailable > 0 && remainingDays < (totalAvailable * 0.2);
                                        const hasNoBalance = !balance;
                                        
                                        return (
                                            <tr key={leaveType.id} className={hasNoBalance ? 'opacity-75' : ''}>
                                                <td>
                                                    <strong>{leaveType.name_ar || leaveType.name || '-'}</strong>
                                                    {leaveType.name_en && leaveType.name_en !== leaveType.name_ar && (
                                                        <small className="text-muted d-block">{leaveType.name_en}</small>
                                                    )}
                                                    {hasNoBalance && (
                                                        <small className="text-muted d-block">({t('noBalanceRecord')})</small>
                                                    )}
                                                </td>
                                                <td>
                                                    {annualQuota !== null && annualQuota > 0 ? (
                                                        <strong className="text-primary">
                                                            {annualQuota} {t('days')}
                                                        </strong>
                                                    ) : annualQuota === 0 ? (
                                                        <strong className="text-muted">
                                                            0 {t('days')}
                                                        </strong>
                                                    ) : (
                                                        <strong className="text-muted">
                                                            - <small className="d-block">({t('calculatedFromRules')})</small>
                                                        </strong>
                                                    )}
                                                </td>
                                                <td>
                                                    {initialQuota} {t('days')}
                                                </td>
                                                <td>{carriedOver} {t('days')}</td>
                                                <td>
                                                    <span className={usedDays > 0 ? 'text-warning' : ''}>
                                                        {usedDays} {t('days')}
                                                    </span>
                                                </td>
                                                <td>
                                                    <span className={hasNoBalance ? 'text-muted' : (isLowBalance ? 'text-danger fw-bold' : 'text-success')}>
                                                        {remainingDays} {t('days')}
                                                    </span>
                                                    {hasNoBalance && (
                                                        <small className="text-muted d-block">({t('estimated')})</small>
                                                    )}
                                                </td>
                                                <td>
                                                    {hasNoBalance ? (
                                                        <span className="text-muted">-</span>
                                                    ) : (
                                                        <div className="progress" style={{ height: '20px' }}>
                                                            <div
                                                                className={`progress-bar ${utilization > 80 ? 'bg-danger' : utilization > 50 ? 'bg-warning' : 'bg-success'}`}
                                                                role="progressbar"
                                                                style={{ width: `${Math.min(utilization, 100)}%` }}
                                                                aria-valuenow={utilization}
                                                                aria-valuemin="0"
                                                                aria-valuemax="100"
                                                            >
                                                                {utilization}%
                                                            </div>
                                                        </div>
                                                    )}
                                                </td>
                                            </tr>
                                        );
                                    })}
                                </tbody>
                            </table>
                        </div>
                    </div>
                );
            })}
        </div>
    );
};

// Leave Requests Tab Component
const LeaveRequestsTab = ({ employee, formatDate, t }) => {
    if (!employee.leave_requests || employee.leave_requests.length === 0) {
        return (
            <div className="alert alert-info">
                {t('noLeaveRequests')}
            </div>
        );
    }

    // Sort by start_date descending (most recent first)
    const sortedRequests = [...employee.leave_requests].sort((a, b) => {
        return new Date(b.start_date) - new Date(a.start_date);
    });

    return (
        <div className="table-responsive">
            <table className="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>{t('leaveType')}</th>
                        <th>{t('startDate')}</th>
                        <th>{t('endDate')}</th>
                        <th>{t('daysCount')}</th>
                        <th>{t('reason')}</th>
                        <th>{t('status')}</th>
                        <th>{t('approvedBy')}</th>
                        <th>{t('approvedAt')}</th>
                    </tr>
                </thead>
                <tbody>
                    {sortedRequests.map((request) => (
                        <tr key={request.id}>
                            <td>
                                <strong>{request.leave_type?.name_ar || request.leave_type?.name || '-'}</strong>
                                {request.leave_type?.name_en && request.leave_type.name_en !== request.leave_type.name_ar && (
                                    <small className="text-muted d-block">{request.leave_type.name_en}</small>
                                )}
                            </td>
                            <td>{formatDate(request.start_date)}</td>
                            <td>{formatDate(request.end_date)}</td>
                            <td>
                                <span className="badge badge-info">
                                    {request.days_count || 0} {t('days')}
                                </span>
                            </td>
                            <td>
                                <span className="text-truncate d-inline-block" style={{ maxWidth: '200px' }} title={request.reason}>
                                    {request.reason || '-'}
                                </span>
                            </td>
                            <td>
                                <StatusBadge status={request.status} />
                            </td>
                            <td>
                                {request.approver?.name || request.approved_by || '-'}
                            </td>
                            <td>
                                {request.approved_at 
                                    ? formatDate(request.approved_at) 
                                    : '-'
                                }
                            </td>
                        </tr>
                    ))}
                </tbody>
            </table>
        </div>
    );
};

export default EmployeeDetail;

