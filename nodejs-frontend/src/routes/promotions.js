const express = require('express');
const router  = express.Router();
const api     = require('../services/api');
router.get('/', async (req, res) => {
  try { const promos = await api.getPromotions(req.query); res.render('promotions/index', { title: 'Promo & Diskon', promos: promos.data, query: req.query }); }
  catch (e) { res.render('error', { title: 'Error', message: e.message, code: 500 }); }
});
router.get('/new', (req, res) => res.render('promotions/form', { title: 'Buat Promo', promo: null, errors: null }));
router.post('/', async (req, res) => {
  try { await api.createPromotion({ ...req.body, member_only: req.body.member_only === 'on', is_active: req.body.is_active !== 'off' }); req.session.success = '✅ Promo dibuat!'; res.redirect('/promotions'); }
  catch (e) { res.render('promotions/form', { title: 'Buat Promo', promo: req.body, errors: e.errors }); }
});
router.put('/:id', async (req, res) => {
  try { await api.updatePromotion(req.params.id, { ...req.body, member_only: req.body.member_only === 'on', is_active: req.body.is_active !== 'off' }); req.session.success = '✅ Promo diperbarui!'; }
  catch (e) { req.session.error = '❌ ' + e.message; }
  res.redirect('/promotions');
});
router.delete('/:id', async (req, res) => {
  try { await api.deletePromotion(req.params.id); req.session.success = '🗑️ Promo dihapus'; }
  catch (e) { req.session.error = '❌ ' + e.message; }
  res.redirect('/promotions');
});
module.exports = router;
