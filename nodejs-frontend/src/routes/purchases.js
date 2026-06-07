const express = require('express');
const router  = express.Router();
const api     = require('../services/api');

router.get('/', async (req, res) => {
  try {
    const [pos, suppliers] = await Promise.all([api.getPurchaseOrders({ ...req.query }), api.getSuppliers()]);
    res.render('purchases/index', { title: 'Purchase Order', pos: pos.data, meta: pos.meta, suppliers: suppliers.data, query: req.query });
  } catch (e) { res.render('error', { title: 'Error', message: e.message, code: 500 }); }
});
router.get('/new', async (req, res) => {
  try {
    const [suppliers, products] = await Promise.all([api.getSuppliers(), api.getProducts({ per_page: 200 })]);
    res.render('purchases/form', { title: 'Buat PO Baru', suppliers: suppliers.data, products: products.data, errors: null });
  } catch (e) { res.render('error', { title: 'Error', message: e.message, code: 500 }); }
});
router.post('/', async (req, res) => {
  try {
    let body = req.body;
    if (typeof body.items === 'string') body.items = JSON.parse(body.items);
    await api.createPurchaseOrder(body);
    req.session.success = '✅ Purchase Order dibuat!';
    res.redirect('/purchases');
  } catch (e) {
    const [suppliers, products] = await Promise.all([api.getSuppliers().catch(()=>({data:[]})), api.getProducts({ per_page:200 }).catch(()=>({data:[]}))]);
    res.render('purchases/form', { title: 'Buat PO Baru', suppliers: suppliers.data, products: products.data, errors: e.errors });
  }
});
router.get('/:id', async (req, res) => {
  try { const po = await api.getPurchaseOrder(req.params.id); res.render('purchases/show', { title: po.data.po_number, po: po.data }); }
  catch (e) { res.render('error', { title: '404', message: 'PO tidak ditemukan', code: 404 }); }
});
router.post('/:id/receive', async (req, res) => {
  try {
    let body = req.body;
    if (typeof body.items === 'string') body.items = JSON.parse(body.items);
    await api.receivePO(req.params.id, body);
    req.session.success = '✅ Barang berhasil diterima, stok diperbarui!';
  } catch (e) { req.session.error = '❌ ' + e.message; }
  res.redirect(`/purchases/${req.params.id}`);
});
module.exports = router;
