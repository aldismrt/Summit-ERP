const express = require('express');
const router  = express.Router();
const api     = require('../services/api');

router.get('/', async (req, res) => {
  try {
    const [products, categories] = await Promise.all([
      api.getProducts({ ...req.query, per_page: 15 }),
      api.getCategories(),
    ]);
    res.render('products/index', { title: 'Produk', products: products.data, meta: products.meta, categories: categories.data, query: req.query });
  } catch (e) { res.render('error', { title: 'Error', message: e.message, code: 500 }); }
});

router.get('/new', async (req, res) => {
  try {
    const [categories, suppliers] = await Promise.all([api.getCategories(), api.getSuppliers()]);
    res.render('products/form', { title: 'Tambah Produk', product: null, categories: categories.data, suppliers: suppliers.data, errors: null });
  } catch (e) { res.render('error', { title: 'Error', message: e.message, code: 500 }); }
});

router.post('/', async (req, res) => {
  try {
    const data = { ...req.body, is_rentable: req.body.is_rentable === 'on', is_active: req.body.is_active !== 'off' };
    await api.createProduct(data);
    req.session.success = '✅ Produk berhasil ditambahkan!';
    res.redirect('/products');
  } catch (e) {
    const [categories, suppliers] = await Promise.all([api.getCategories().catch(()=>({data:[]})), api.getSuppliers().catch(()=>({data:[]}))]);
    res.render('products/form', { title: 'Tambah Produk', product: req.body, categories: categories.data, suppliers: suppliers.data, errors: e.errors });
  }
});

router.get('/:id', async (req, res) => {
  try {
    const product = await api.getProduct(req.params.id);
    res.render('products/show', { title: product.data.name, product: product.data });
  } catch (e) { res.render('error', { title: '404', message: 'Produk tidak ditemukan', code: 404 }); }
});

router.get('/:id/edit', async (req, res) => {
  try {
    const [product, categories, suppliers] = await Promise.all([api.getProduct(req.params.id), api.getCategories(), api.getSuppliers()]);
    res.render('products/form', { title: 'Edit Produk', product: product.data, categories: categories.data, suppliers: suppliers.data, errors: null });
  } catch (e) { res.render('error', { title: 'Error', message: e.message, code: 500 }); }
});

router.put('/:id', async (req, res) => {
  try {
    const data = { ...req.body, is_rentable: req.body.is_rentable === 'on', is_active: req.body.is_active !== 'off' };
    await api.updateProduct(req.params.id, data);
    req.session.success = '✅ Produk berhasil diperbarui!';
    res.redirect(`/products/${req.params.id}`);
  } catch (e) {
    const [categories, suppliers] = await Promise.all([api.getCategories().catch(()=>({data:[]})), api.getSuppliers().catch(()=>({data:[]}))]);
    res.render('products/form', { title: 'Edit Produk', product: { ...req.body, id: req.params.id }, categories: categories.data, suppliers: suppliers.data, errors: e.errors });
  }
});

router.delete('/:id', async (req, res) => {
  try { await api.deleteProduct(req.params.id); req.session.success = '🗑️ Produk dihapus'; }
  catch (e) { req.session.error = '❌ ' + e.message; }
  res.redirect('/products');
});

router.post('/:id/stock', async (req, res) => {
  try { await api.adjustStock(req.params.id, req.body); req.session.success = '✅ Stok berhasil diubah'; }
  catch (e) { req.session.error = '❌ ' + e.message; }
  res.redirect(`/products/${req.params.id}`);
});

module.exports = router;
