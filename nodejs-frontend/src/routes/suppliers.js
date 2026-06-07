const express = require('express');
const router  = express.Router();
const api     = require('../services/api');

router.get('/', async (req, res) => {
  try {
    const suppliers = await api.getSuppliers({ ...req.query });
    res.render('suppliers/index', { title: 'Supplier', suppliers: suppliers.data, meta: suppliers.meta, query: req.query });
  } catch (e) { res.render('error', { title: 'Error', message: e.message, code: 500 }); }
});
router.get('/new', (req, res) => res.render('suppliers/form', { title: 'Tambah Supplier', supplier: null, errors: null }));
router.post('/', async (req, res) => {
  try { await api.createSupplier(req.body); req.session.success = '✅ Supplier ditambahkan!'; res.redirect('/suppliers'); }
  catch (e) { res.render('suppliers/form', { title: 'Tambah Supplier', supplier: req.body, errors: e.errors }); }
});
router.get('/:id', async (req, res) => {
  try { const s = await api.getSupplier(req.params.id); res.render('suppliers/show', { title: s.data.name, supplier: s.data }); }
  catch (e) { res.render('error', { title: '404', message: 'Supplier tidak ditemukan', code: 404 }); }
});
router.get('/:id/edit', async (req, res) => {
  try { const s = await api.getSupplier(req.params.id); res.render('suppliers/form', { title: 'Edit Supplier', supplier: s.data, errors: null }); }
  catch (e) { res.render('error', { title: 'Error', message: e.message, code: 500 }); }
});
router.put('/:id', async (req, res) => {
  try { await api.updateSupplier(req.params.id, req.body); req.session.success = '✅ Supplier diperbarui!'; res.redirect(`/suppliers/${req.params.id}`); }
  catch (e) { res.render('suppliers/form', { title: 'Edit Supplier', supplier: { ...req.body, id: req.params.id }, errors: e.errors }); }
});
router.delete('/:id', async (req, res) => {
  try { await api.deleteSupplier(req.params.id); req.session.success = '🗑️ Supplier dihapus'; }
  catch (e) { req.session.error = '❌ ' + e.message; }
  res.redirect('/suppliers');
});
module.exports = router;
