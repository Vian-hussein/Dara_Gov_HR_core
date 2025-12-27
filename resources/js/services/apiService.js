import axios from 'axios';

const api = axios.create({
    baseURL: '/api',
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
    },
});

// Request interceptor
api.interceptors.request.use(
    (config) => {
        // Add auth token if available
        const token = localStorage.getItem('token');
        if (token) {
            config.headers.Authorization = `Bearer ${token}`;
        }
        return config;
    },
    (error) => Promise.reject(error)
);

// Response interceptor
api.interceptors.response.use(
    (response) => response,
    (error) => {
        if (error.response?.status === 401) {
            // Handle unauthorized
            localStorage.removeItem('token');
            window.location.href = '/login';
        }
        return Promise.reject(error);
    }
);

// Generic CRUD operations
const createCRUDService = (resource) => ({
    getAll: (params = {}) => api.get(`/${resource}`, { params }),
    getOne: (id) => api.get(`/${resource}/${id}`),
    create: (data) => api.post(`/${resource}`, data),
    update: (id, data) => api.put(`/${resource}/${id}`, data),
    delete: (id) => api.delete(`/${resource}/${id}`),
});

// Specific services
export const employeeService = {
    ...createCRUDService('employees'),
    getByStatus: (status) => api.get(`/employees/status/${status}`),
    getByDepartment: (departmentId) => api.get(`/employees/department/${departmentId}`),
};

export const departmentService = {
    ...createCRUDService('departments'),
    getTree: () => api.get('/departments/tree/hierarchy'),
};

export const departmentTypeService = {
    ...createCRUDService('department-types'),
    getRoots: () => api.get('/department-types/roots/all'),
    getTree: () => api.get('/department-types/tree/hierarchy'),
};

export const officeService = {
    ...createCRUDService('offices'),
    getByDepartment: (departmentId) => api.get(`/offices/department/${departmentId}`),
};

export const positionService = {
    ...createCRUDService('positions'),
    getByDepartment: (departmentId) => api.get(`/positions/department/${departmentId}`),
};

export const occupationService = {
    ...createCRUDService('occupations'),
    getActive: () => api.get('/occupations/active/all'),
    getByEmployee: (employeeId) => api.get(`/occupations/employee/${employeeId}`),
};

export const serviceService = {
    ...createCRUDService('services'),
    getActive: () => api.get('/services/active/all'),
    getByDepartment: (departmentId) => api.get(`/services/department/${departmentId}`),
    getByOffice: (officeId) => api.get(`/services/office/${officeId}`),
};

export const leaveTypeService = createCRUDService('leave-types');

export const leaveTypeRuleService = {
    ...createCRUDService('leave-type-rules'),
    getByLeaveType: (leaveTypeId) => api.get(`/leave-type-rules`, { params: { leave_type_id: leaveTypeId } }),
};

export const assignmentTypeService = createCRUDService('assignment-types');

export const assignmentService = {
    ...createCRUDService('assignments'),
    getByEmployee: (employeeId) => api.get(`/assignments`, { params: { employee_id: employeeId } }),
    getByStatus: (status) => api.get(`/assignments`, { params: { status } }),
};

export const classificationService = {
    ...createCRUDService('classifications'),
    getTree: () => api.get('/classifications-tree'),
    getRoots: () => api.get('/classifications-roots'),
    attachCertificate: (id, data) => api.post(`/classifications/${id}/certificates`, data),
    detachCertificate: (id, certId) => api.delete(`/classifications/${id}/certificates/${certId}`),
    attachEmployee: (id, data) => api.post(`/classifications/${id}/employees`, data),
    detachEmployee: (id, empId) => api.delete(`/classifications/${id}/employees/${empId}`),
};

export const leaveRequestService = {
    ...createCRUDService('leave-requests'),
    getByEmployee: (employeeId) => api.get(`/leave-requests/employee/${employeeId}`),
    approve: (id, data) => api.post(`/leave-requests/${id}/approve`, data),
    reject: (id, data) => api.post(`/leave-requests/${id}/reject`, data),
};

export const employeeLeaveBalanceService = {
    ...createCRUDService('employee-leave-balances'),
    getByEmployee: (employeeId) => api.get(`/employee-leave-balances/employee/${employeeId}`),
    getAnnualQuotas: (employeeId, year) => api.get(`/employee-leave-balances/employee/${employeeId}/quotas`, { params: { year } }),
    calculateForEmployee: (employeeId, year) => api.post(`/employee-leave-balances/employee/${employeeId}/calculate`, { year }),
};

export const certificateService = {
    ...createCRUDService('certificates'),
    attachEmployee: (id, data) => api.post(`/certificates/${id}/employees`, data),
    detachEmployee: (id, empId) => api.delete(`/certificates/${id}/employees/${empId}`),
};

export const changeService = {
    ...createCRUDService('changes'),
    getByType: (type) => api.get(`/changes/type/${type}`),
    attachEmployee: (id, data) => api.post(`/changes/${id}/employees`, data),
    detachEmployee: (id, empId) => api.delete(`/changes/${id}/employees/${empId}`),
};

export const statisticsService = {
    getDashboard: () => api.get('/statistics/dashboard'),
};

export default api;


