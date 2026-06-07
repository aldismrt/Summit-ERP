require('dotenv').config();
const express       = require('express');
const morgan        = require('morgan');
const session       = require('express-session');
const methodOverride = require('method-override');
const path          = require('path');
const moment        = require('moment');

const app  = express();
const PORT = process.env.PORT || 3000;

// ─── View Engine ─────────────────────────────────────────────
app.set('view engine', 'ejs');
app.set('views', path.join(__dirname, 'views'));

// ─── Middleware ───────────────────────────────────────────────
app.use(morgan('dev'));
app.use(express.urlencoded({ extended: true }));
app.use(express.json());
app.use(methodOverride('_method'));
app.use(express.static(path.join(__dirname, 'public')));
app.use(session({
  secret: process.env.SESSION_SECRET || 'summit-secret',
  resave: false,
  saveUninitialized: false,
  cookie: { secure: false, maxAge: 8 * 60 * 60 * 1000 }
}));

// ─── Global locals ────────────────────────────────────────────
app.use((req, res, next) => {
  res.locals.success    = req.session.success || null;
  res.locals.error      = req.session.error   || null;
  res.locals.appName    = process.env.APP_NAME || 'Summit ERP';
  res.locals.currentPath = req.path;
  res.locals.moment     = moment;
  res.locals.formatRp   = (n) => 'Rp ' + Number(n || 0).toLocaleString('id-ID');
  delete req.session.success;
  delete req.session.error;
  next();
});

// ─── Routes ───────────────────────────────────────────────────
app.get('/', (req, res) => res.redirect('/dashboard'));
app.use('/dashboard',      require('./routes/dashboard'));
app.use('/pos',            require('./routes/pos'));
app.use('/products',       require('./routes/products'));
app.use('/categories',     require('./routes/categories'));
app.use('/customers',      require('./routes/customers'));
app.use('/suppliers',      require('./routes/suppliers'));
app.use('/purchases',      require('./routes/purchases'));
app.use('/rentals',        require('./routes/rentals'));
app.use('/services',       require('./routes/services'));
app.use('/promotions',     require('./routes/promotions'));
app.use('/reports',        require('./routes/reports'));
app.use('/employees',      require('./routes/employees'));
app.use('/transactions',   require('./routes/transactions'));
app.use('/hr',             require('./routes/hr'));


// ─── 404 & Error ─────────────────────────────────────────────
app.use((req, res) => res.status(404).render('error', { title: '404', message: 'Halaman tidak ditemukan', code: 404 }));
app.use((err, req, res, _next) => {
  console.error(err);
  res.status(500).render('error', { title: '500', message: 'Server error', code: 500 });
});

app.listen(PORT, () => {
  console.log(`\n⛰️  Summit ERP running at http://localhost:${PORT}`);
  console.log(`📡 API: ${process.env.API_BASE_URL}\n`);
});
