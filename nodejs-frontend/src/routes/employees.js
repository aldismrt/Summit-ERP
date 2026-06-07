const express = require('express');
const router  = express.Router();
const api     = require('../services/api');
router.get('/', async (req, res) => {
  try { const users = await api.getUsers(req.query); res.render('employees/index', { title: 'Karyawan', users: users.data, query: req.query }); }
  catch (e) { res.render('error', { title: 'Error', message: e.message, code: 500 }); }
});
router.get('/new', (req, res) => res.render('employees/form', { title: 'Tambah Karyawan', user: null, errors: null }));
router.post('/', async (req, res) => {
  try { await api.createUser(req.body); req.session.success = '✅ Karyawan ditambahkan!'; res.redirect('/employees'); }
  catch (e) { res.render('employees/form', { title: 'Tambah Karyawan', user: req.body, errors: e.errors }); }
});
router.get('/:id/edit', async (req, res) => {
  try { const user = await api.getUser(req.params.id); res.render('employees/form', { title: 'Edit Karyawan', user: user.data, errors: null }); }
  catch (e) { res.render('error', { title: 'Error', message: e.message, code: 500 }); }
});
router.put('/:id', async (req, res) => {
  try { await api.updateUser(req.params.id, { ...req.body, is_active: req.body.is_active !== 'off' }); req.session.success = '✅ Data karyawan diperbarui!'; res.redirect('/employees'); }
  catch (e) { res.render('employees/form', { title: 'Edit Karyawan', user: { ...req.body, id: req.params.id }, errors: e.errors }); }
});
router.delete('/:id', async (req, res) => {
  try { await api.deleteUser(req.params.id); req.session.success = '🗑️ Karyawan dihapus'; }
  catch (e) { req.session.error = '❌ ' + e.message; }
  res.redirect('/employees');
});
module.exports = router;
