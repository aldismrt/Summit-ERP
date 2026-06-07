const express = require('express');
const router  = express.Router();
const api     = require('../services/api');

// ─── Dashboard HR ────────────────────────────────────────────────
router.get('/', async (req, res) => {
  try {
    const [summary, leaves, users] = await Promise.all([
      api.getAttendanceSummary({ month: new Date().getMonth()+1, year: new Date().getFullYear() }),
      api.getLeaves({ status: 'pending' }),
      api.getUsers(),
    ]);
    const todayAttendance = await api.getAttendance({ date: new Date().toISOString().split('T')[0] });
    res.render('hr/index', {
      title: 'HR & Absensi',
      summary: summary.data,
      pendingLeaves: leaves.data,
      todayAttendance: todayAttendance.data,
      employees: users.data,
    });
  } catch (e) { res.render('error', { title: 'Error', message: e.message, code: 500 }); }
});

// ─── Attendance ───────────────────────────────────────────────────
router.get('/attendance', async (req, res) => {
  try {
    const [attendance, users] = await Promise.all([
      api.getAttendance({ ...req.query }),
      api.getUsers(),
    ]);
    res.render('hr/attendance', {
      title: 'Data Absensi',
      attendances: attendance.data,
      employees: users.data,
      query: req.query,
    });
  } catch (e) { res.render('error', { title: 'Error', message: e.message, code: 500 }); }
});

router.post('/check-in', async (req, res) => {
  try {
    await api.checkIn(req.body);
    req.session.success = '✅ Absen masuk berhasil!';
  } catch (e) { req.session.error = '❌ ' + e.message; }
  res.redirect('/hr/attendance');
});

router.post('/check-out', async (req, res) => {
  try {
    await api.checkOut(req.body);
    req.session.success = '✅ Absen keluar berhasil!';
  } catch (e) { req.session.error = '❌ ' + e.message; }
  res.redirect('/hr/attendance');
});

// ─── Kiosk Absensi ────────────────────────────────────────────────
router.get('/kiosk', (req, res) => {
  res.render('hr/kiosk', { title: 'Kiosk Absensi' });
});

router.post('/kiosk/lookup', async (req, res) => {
  try {
    const result = await api.kioskLookup(req.body);
    res.json(result);
  } catch (e) {
    res.status(e.status || 422).json({ status: 'error', message: e.message });
  }
});

router.post('/kiosk/submit', async (req, res) => {
  try {
    const result = await api.kioskSubmit(req.body);
    res.json(result);
  } catch (e) {
    res.status(e.status || 422).json({ status: 'error', message: e.message });
  }
});

// ─── Leave Requests ───────────────────────────────────────────────
router.get('/leaves', async (req, res) => {
  try {
    const [leaves, users] = await Promise.all([api.getLeaves(req.query), api.getUsers()]);
    res.render('hr/leaves', { title: 'Izin & Cuti', leaves: leaves.data, employees: users.data, query: req.query });
  } catch (e) { res.render('error', { title: 'Error', message: e.message, code: 500 }); }
});

router.post('/leaves', async (req, res) => {
  try {
    await api.createLeave(req.body);
    req.session.success = '✅ Permohonan izin berhasil diajukan!';
  } catch (e) { req.session.error = '❌ ' + e.message; }
  res.redirect('/hr/leaves');
});

router.post('/leaves/:id/approve', async (req, res) => {
  try {
    await api.approveLeave(req.params.id, req.body);
    req.session.success = `✅ Permohonan ${req.body.status === 'approved' ? 'disetujui' : 'ditolak'}`;
  } catch (e) { req.session.error = '❌ ' + e.message; }
  res.redirect('/hr/leaves');
});

// ─── Payroll ──────────────────────────────────────────────────────
router.get('/payroll', async (req, res) => {
  try {
    const payrolls = await api.getPayrolls({ ...req.query });
    res.render('hr/payroll', { title: 'Penggajian', payrolls: payrolls.data, query: req.query });
  } catch (e) { res.render('error', { title: 'Error', message: e.message, code: 500 }); }
});

router.post('/payroll/generate', async (req, res) => {
  try {
    const result = await api.generatePayroll(req.body);
    req.session.success = `✅ ${result.message}`;
  } catch (e) { req.session.error = '❌ ' + e.message; }
  res.redirect('/hr/payroll');
});

router.get('/payroll/:id', async (req, res) => {
  try {
    const payroll = await api.getPayroll(req.params.id);
    res.render('hr/payroll-show', { title: 'Slip Gaji', payroll: payroll.data });
  } catch (e) { res.render('error', { title: 'Error', message: e.message, code: 500 }); }
});

router.post('/payroll/:id/approve', async (req, res) => {
  try { await api.approvePayroll(req.params.id); req.session.success = '✅ Payroll disetujui!'; }
  catch (e) { req.session.error = '❌ ' + e.message; }
  res.redirect(`/hr/payroll/${req.params.id}`);
});

router.post('/payroll/:id/mark-paid', async (req, res) => {
  try { await api.markPayrollPaid(req.params.id); req.session.success = '✅ Gaji ditandai sudah dibayar!'; }
  catch (e) { req.session.error = '❌ ' + e.message; }
  res.redirect(`/hr/payroll/${req.params.id}`);
});

// ─── Salary Setup ─────────────────────────────────────────────────
router.get('/salary-setup', async (req, res) => {
  try {
    const [salaries, users] = await Promise.all([api.getSalaries(), api.getUsers()]);
    res.render('hr/salary-setup', { title: 'Setup Gaji Karyawan', salaries: salaries.data, employees: users.data });
  } catch (e) { res.render('error', { title: 'Error', message: e.message, code: 500 }); }
});

router.post('/salary-setup', async (req, res) => {
  try { await api.saveSalary(req.body); req.session.success = '✅ Data gaji disimpan!'; }
  catch (e) { req.session.error = '❌ ' + e.message; }
  res.redirect('/hr/salary-setup');
});

module.exports = router;
