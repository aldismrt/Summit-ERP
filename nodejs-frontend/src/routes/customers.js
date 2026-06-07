const express = require('express');
const router  = express.Router();
const api     = require('../services/api');

router.get('/', async (req, res) => {
  try {
    const customers = await api.getCustomers({ ...req.query, per_page: 15 });
    res.render('customers/index', { title: 'Pelanggan', customers: customers.data, meta: customers.meta, query: req.query });
  } catch (e) { res.render('error', { title: 'Error', message: e.message, code: 500 }); }
});

router.get('/new', (req, res) => res.render('customers/form', { title: 'Tambah Member', customer: null, errors: null }));

router.post('/', async (req, res) => {
  try {
    const data = { ...req.body, mountains_climbed: req.body.mountains_climbed ? req.body.mountains_climbed.split(',').map(s=>s.trim()).filter(Boolean) : [] };
    await api.createCustomer(data);
    req.session.success = '✅ Member berhasil didaftarkan!';
    res.redirect('/customers');
  } catch (e) { res.render('customers/form', { title: 'Tambah Member', customer: req.body, errors: e.errors }); }
});

router.get('/:id', async (req, res) => {
  try {
    const customer = await api.getCustomer(req.params.id);
    res.render('customers/show', { title: customer.data.name, customer: customer.data });
  } catch (e) { res.render('error', { title: '404', message: 'Pelanggan tidak ditemukan', code: 404 }); }
});

router.get('/:id/edit', async (req, res) => {
  try {
    const customer = await api.getCustomer(req.params.id);
    res.render('customers/form', { title: 'Edit Member', customer: customer.data, errors: null });
  } catch (e) { res.render('error', { title: 'Error', message: e.message, code: 500 }); }
});

router.put('/:id', async (req, res) => {
  try {
    const data = { ...req.body, mountains_climbed: req.body.mountains_climbed ? req.body.mountains_climbed.split(',').map(s=>s.trim()).filter(Boolean) : [] };
    await api.updateCustomer(req.params.id, data);
    req.session.success = '✅ Data member diperbarui!';
    res.redirect(`/customers/${req.params.id}`);
  } catch (e) { res.render('customers/form', { title: 'Edit Member', customer: { ...req.body, id: req.params.id }, errors: e.errors }); }
});

router.delete('/:id', async (req, res) => {
  try { await api.deleteCustomer(req.params.id); req.session.success = '🗑️ Member dihapus'; }
  catch (e) { req.session.error = '❌ ' + e.message; }
  res.redirect('/customers');
});

module.exports = router;
