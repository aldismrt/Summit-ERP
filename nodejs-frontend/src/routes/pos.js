const express = require('express');
const router  = express.Router();
const api     = require('../services/api');

router.get('/', async (req, res) => {
  try {
    const [categories, customers] = await Promise.all([api.getCategories(), api.getCustomers({ per_page: 100 })]);
    res.render('pos/index', { title: 'Kasir / POS', categories: categories.data, customers: customers.data });
  } catch (e) { res.render('error', { title: 'Error', message: e.message, code: 500 }); }
});

router.post('/transaction', async (req, res) => {
  try {
    let body = req.body;
    if (typeof body.items === 'string') body.items = JSON.parse(body.items);
    if (typeof body.payments === 'string') body.payments = JSON.parse(body.payments);
    const result = await api.createTransaction(body);
    res.json({ status: 'success', data: result.data });
  } catch (e) { res.status(e.status || 500).json({ status: 'error', message: e.message, errors: e.errors }); }
});

router.get('/receipt/:id', async (req, res) => {
  try {
    const trx = await api.getTransaction(req.params.id);
    res.render('pos/receipt', { title: 'Struk', transaction: trx.data });
  } catch (e) { res.render('error', { title: 'Error', message: e.message, code: 500 }); }
});

router.get('/api/search-product', async (req, res) => {
  try {
    const products = await api.getProducts({ search: req.query.q, per_page: 100, is_active: true });
    res.json(products);
  } catch (e) { res.status(500).json({ status: 'error', message: e.message }); }
});

router.post('/api/validate-promo', async (req, res) => {
  try {
    const result = await api.validatePromo(req.body);
    res.json(result);
  } catch (e) { res.status(e.status || 422).json({ status: 'error', message: e.message }); }
});

module.exports = router;
