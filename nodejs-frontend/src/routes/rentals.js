const express = require('express');
const router  = express.Router();
const api     = require('../services/api');

router.get('/', async (req, res) => {
  try {
    const rentals = await api.getRentals({ ...req.query, per_page: 15 });
    res.render('rentals/index', { title: 'Rental Alat', rentals: rentals.data, meta: rentals.meta, query: req.query });
  } catch (e) { res.render('error', { title: 'Error', message: e.message, code: 500 }); }
});
router.get('/new', async (req, res) => {
  try {
    const [customers, products] = await Promise.all([api.getCustomers({ per_page: 200 }), api.getProducts({ is_rentable: true, per_page: 100 })]);
    res.render('rentals/form', { title: 'Buat Rental', customers: customers.data, products: products.data, errors: null });
  } catch (e) { res.render('error', { title: 'Error', message: e.message, code: 500 }); }
});
router.post('/', async (req, res) => {
  try {
    let body = req.body;
    if (typeof body.items === 'string') body.items = JSON.parse(body.items);
    await api.createRental(body);
    req.session.success = '✅ Rental berhasil dibuat!';
    res.redirect('/rentals');
  } catch (e) {
    const [customers, products] = await Promise.all([api.getCustomers({ per_page:200 }).catch(()=>({data:[]})), api.getProducts({ is_rentable:true, per_page:100 }).catch(()=>({data:[]}))]);
    res.render('rentals/form', { title: 'Buat Rental', customers: customers.data, products: products.data, errors: e.errors });
  }
});
router.get('/:id', async (req, res) => {
  try { const rental = await api.getRental(req.params.id); res.render('rentals/show', { title: rental.data.rental_number, rental: rental.data }); }
  catch (e) { res.render('error', { title: '404', message: 'Rental tidak ditemukan', code: 404 }); }
});
router.post('/:id/return', async (req, res) => {
  try {
    let body = req.body;
    if (typeof body.items === 'string') body.items = JSON.parse(body.items);
    const result = await api.returnRental(req.params.id, body);
    req.session.success = `✅ Alat dikembalikan! ${result.data?.late_fee > 0 ? 'Denda: Rp '+Number(result.data.late_fee).toLocaleString('id-ID') : ''}`;
  } catch (e) { req.session.error = '❌ ' + e.message; }
  res.redirect(`/rentals/${req.params.id}`);
});
module.exports = router;
