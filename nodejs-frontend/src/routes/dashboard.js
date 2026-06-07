const express = require('express');
const router  = express.Router();
const api     = require('../services/api');

router.get('/', async (req, res) => {
  try {
    const data = await api.getDashboard();
    res.render('dashboard/index', { title: 'Dashboard', data: data.data });
  } catch (err) {
    res.render('dashboard/index', { title: 'Dashboard', data: null, error: err.message });
  }
});
module.exports = router;
