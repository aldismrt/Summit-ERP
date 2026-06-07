const express = require('express');
const router  = express.Router();
const api     = require('../services/api');
router.get('/', async (req, res) => {
  try { const cats = await api.getCategories(); res.render('categories/index', { title: 'Kategori', categories: cats.data }); }
  catch (e) { res.render('error', { title: 'Error', message: e.message, code: 500 }); }
});
router.get('/new', (req, res) => res.render('categories/form', { title: 'Tambah Kategori', category: null, errors: null }));
router.post('/', async (req, res) => {
  try { await api.createCategory(req.body); req.session.success = '✅ Kategori ditambahkan!'; res.redirect('/categories'); }
  catch (e) { res.render('categories/form', { title: 'Tambah Kategori', category: req.body, errors: e.errors }); }
});
router.put('/:id', async (req, res) => {
  try { await api.updateCategory(req.params.id, req.body); req.session.success = '✅ Kategori diperbarui!'; }
  catch (e) { req.session.error = '❌ ' + e.message; }
  res.redirect('/categories');
});
router.delete('/:id', async (req, res) => {
  try { await api.deleteCategory(req.params.id); req.session.success = '🗑️ Kategori dihapus'; }
  catch (e) { req.session.error = '❌ ' + e.message; }
  res.redirect('/categories');
});
module.exports = router;
