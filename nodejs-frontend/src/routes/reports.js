const express = require('express');
const router  = express.Router();
const api     = require('../services/api');
router.get('/', (req, res) => res.render('reports/index', { title: 'Laporan' }));
router.get('/sales', async (req, res) => {
  try { const data = await api.getReportSales(req.query); res.render('reports/sales', { title: 'Laporan Penjualan', report: data.data, query: req.query }); }
  catch (e) { res.render('error', { title: 'Error', message: e.message, code: 500 }); }
});
router.get('/stock', async (req, res) => {
  try { const data = await api.getReportStock(); res.render('reports/stock', { title: 'Laporan Stok', report: data.data }); }
  catch (e) { res.render('error', { title: 'Error', message: e.message, code: 500 }); }
});
router.get('/customers', async (req, res) => {
  try { const data = await api.getReportCustomers(); res.render('reports/customers', { title: 'Laporan Pelanggan', report: data.data }); }
  catch (e) { res.render('error', { title: 'Error', message: e.message, code: 500 }); }
});
router.get('/profit', async (req, res) => {
  try { const data = await api.getReportProfit(req.query); res.render('reports/profit', { title: 'Laporan Laba Rugi', report: data.data, query: req.query }); }
  catch (e) { res.render('error', { title: 'Error', message: e.message, code: 500 }); }
});
module.exports = router;
