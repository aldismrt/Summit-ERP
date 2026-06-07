const express = require('express');
const router  = express.Router();
const api     = require('../services/api');
router.get('/', async (req, res) => {
  try { const trx = await api.getTransactions({ ...req.query, per_page: 20 }); res.render('transactions/index', { title: 'Riwayat Transaksi', transactions: trx.data, meta: trx.meta, query: req.query }); }
  catch (e) { res.render('error', { title: 'Error', message: e.message, code: 500 }); }
});
router.get('/:id', async (req, res) => {
  try { const trx = await api.getTransaction(req.params.id); res.render('transactions/show', { title: trx.data.invoice_number, transaction: trx.data }); }
  catch (e) { res.render('error', { title: '404', message: 'Transaksi tidak ditemukan', code: 404 }); }
});
router.post('/:id/void', async (req, res) => {
  try { await api.voidTransaction(req.params.id); req.session.success = '✅ Transaksi di-void'; }
  catch (e) { req.session.error = '❌ ' + e.message; }
  res.redirect(`/transactions/${req.params.id}`);
});
module.exports = router;
