const axios = require('axios');

const api = axios.create({
  baseURL: process.env.API_BASE_URL || 'http://localhost:8000/api/v1',
  timeout: 15000,
  headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
});

api.interceptors.response.use(
  r => r,
  err => {
    const e      = new Error(err.response?.data?.message || err.message || 'API error');
    e.status     = err.response?.status || 500;
    e.errors     = err.response?.data?.errors || null;
    e.apiData    = err.response?.data || null;
    return Promise.reject(e);
  }
);

const get  = (url, params = {}) => api.get(url, { params }).then(r => r.data);
const post = (url, data)        => api.post(url, data).then(r => r.data);
const put  = (url, data)        => api.put(url, data).then(r => r.data);
const del  = (url)              => api.delete(url).then(r => r.data);

module.exports = {
  // Dashboard
  getDashboard: ()           => get('/dashboard'),
  // Products
  getProducts:  (p = {})    => get('/products', p),
  getProduct:   (id)        => get(`/products/${id}`),
  createProduct:(d)         => post('/products', d),
  updateProduct:(id, d)     => put(`/products/${id}`, d),
  deleteProduct:(id)        => del(`/products/${id}`),
  adjustStock:  (id, d)     => post(`/products/${id}/stock`, d),
  searchBarcode:(b)         => get('/products/barcode', { barcode: b }),
  // Categories
  getCategories:(p = {})    => get('/categories', p),
  getCategory:  (id)        => get(`/categories/${id}`),
  createCategory:(d)        => post('/categories', d),
  updateCategory:(id, d)    => put(`/categories/${id}`, d),
  deleteCategory:(id)       => del(`/categories/${id}`),
  // Customers
  getCustomers: (p = {})    => get('/customers', p),
  getCustomer:  (id)        => get(`/customers/${id}`),
  createCustomer:(d)        => post('/customers', d),
  updateCustomer:(id, d)    => put(`/customers/${id}`, d),
  deleteCustomer:(id)       => del(`/customers/${id}`),
  // Suppliers
  getSuppliers: (p = {})    => get('/suppliers', p),
  getSupplier:  (id)        => get(`/suppliers/${id}`),
  createSupplier:(d)        => post('/suppliers', d),
  updateSupplier:(id, d)    => put(`/suppliers/${id}`, d),
  deleteSupplier:(id)       => del(`/suppliers/${id}`),
  // Transactions
  getTransactions:(p = {})  => get('/transactions', p),
  getTransaction: (id)      => get(`/transactions/${id}`),
  createTransaction:(d)     => post('/transactions', d),
  voidTransaction:(id)      => post(`/transactions/${id}/void`),
  getTransactionSummary:(p) => get('/transactions/summary', p),
  // Purchase Orders
  getPurchaseOrders:(p = {}) => get('/purchase-orders', p),
  getPurchaseOrder: (id)     => get(`/purchase-orders/${id}`),
  createPurchaseOrder:(d)    => post('/purchase-orders', d),
  receivePO:       (id, d)   => post(`/purchase-orders/${id}/receive`, d),
  deletePurchaseOrder:(id)   => del(`/purchase-orders/${id}`),
  // Rentals
  getRentals:   (p = {})    => get('/rentals', p),
  getRental:    (id)        => get(`/rentals/${id}`),
  createRental: (d)         => post('/rentals', d),
  returnRental: (id, d)     => post(`/rentals/${id}/return`, d),
  // Services
  getServices:   (p = {})   => get('/services', p),
  getService:    (id)       => get(`/services/${id}`),
  createService: (d)        => post('/services', d),
  updateService: (id, d)    => put(`/services/${id}`, d),
  deleteService: (id)       => del(`/services/${id}`),
  // Promotions
  getPromotions: (p = {})   => get('/promotions', p),
  createPromotion:(d)       => post('/promotions', d),
  updatePromotion:(id, d)   => put(`/promotions/${id}`, d),
  deletePromotion:(id)      => del(`/promotions/${id}`),
  validatePromo:  (d)       => post('/promotions/validate', d),
  // Reports
  getReportSales:    (p)    => get('/reports/sales', p),
  getReportStock:    ()     => get('/reports/stock'),
  getReportCustomers:()     => get('/reports/customers'),
  getReportProfit:   (p)    => get('/reports/profit', p),
  // Users/Employees
  getUsers:    (p = {})     => get('/users', p),
  getUser:     (id)         => get(`/users/${id}`),
  createUser:  (d)          => post('/users', d),
  updateUser:  (id, d)      => put(`/users/${id}`, d),
  deleteUser:  (id)         => del(`/users/${id}`),
};

// ─── HR / Attendance ──────────────────────────────────────────
// ─── HR ──────────────────────────────────────────────────────────
module.exports.getAttendance       = (p={}) => get('/hr/attendance', p);
module.exports.checkIn             = (d)    => post('/hr/attendance/check-in', d);
module.exports.checkOut            = (d)    => post('/hr/attendance/check-out', d);
module.exports.getAttendanceSummary= (p={}) => get('/hr/attendance/summary', p);
module.exports.kioskAbsen          = (d)    => post('/hr/attendance/kiosk', d);
module.exports.getLeaves           = (p={}) => get('/hr/leaves', p);
module.exports.createLeave         = (d)    => post('/hr/leaves', d);
module.exports.approveLeave        = (id,d) => post(`/hr/leaves/${id}/approve`, d);
module.exports.getPayrolls         = (p={}) => get('/hr/payroll', p);
module.exports.generatePayroll     = (d)    => post('/hr/payroll/generate', d);
module.exports.getPayroll          = (id)   => get(`/hr/payroll/${id}`);
module.exports.approvePayroll      = (id)   => post(`/hr/payroll/${id}/approve`);
module.exports.markPayrollPaid     = (id)   => post(`/hr/payroll/${id}/mark-paid`);
module.exports.getShifts           = ()     => get('/hr/shifts');
module.exports.getSalaries         = ()     => get('/hr/salaries');
module.exports.saveSalary          = (d)    => post('/hr/salaries', d);
module.exports.kioskLookup         = (d) => post('/hr/attendance/kiosk-lookup', d);
module.exports.kioskSubmit         = (d) => post('/hr/attendance/kiosk-submit', d);
