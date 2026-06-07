const express = require('express');
const router  = express.Router();
const api     = require('../services/api');

router.get('/', async (req, res) => {
  try {
    const services = await api.getServices({ ...req.query, per_page: 15 });
    res.render('services/index', { title: 'Servis Alat', services: services.data, meta: services.meta, query: req.query });
  } catch (e) { res.render('error', { title: 'Error', message: e.message, code: 500 }); }
});
router.get('/new', async (req, res) => {
  try {
    const [customers, employees] = await Promise.all([api.getCustomers({ per_page: 200 }), api.getUsers()]);
    res.render('services/form', { title: 'Terima Servis', service: null, customers: customers.data, employees: employees.data, errors: null });
  } catch (e) { res.render('error', { title: 'Error', message: e.message, code: 500 }); }
});
router.post('/', async (req, res) => {
  try { await api.createService(req.body); req.session.success = '✅ Servis berhasil diterima!'; res.redirect('/services'); }
  catch (e) {
    const [customers, employees] = await Promise.all([api.getCustomers({ per_page:200 }).catch(()=>({data:[]})), api.getUsers().catch(()=>({data:[]}))]);
    res.render('services/form', { title: 'Terima Servis', service: req.body, customers: customers.data, employees: employees.data, errors: e.errors });
  }
});
router.get('/:id', async (req, res) => {
  try {
    const [service, employees] = await Promise.all([api.getService(req.params.id), api.getUsers()]);
    res.render('services/show', { title: service.data.service_number, service: service.data, employees: employees.data });
  } catch (e) { res.render('error', { title: '404', message: 'Data servis tidak ditemukan', code: 404 }); }
});
router.put('/:id', async (req, res) => {
  try { await api.updateService(req.params.id, req.body); req.session.success = '✅ Status servis diperbarui!'; }
  catch (e) { req.session.error = '❌ ' + e.message; }
  res.redirect(`/services/${req.params.id}`);
});
module.exports = router;
