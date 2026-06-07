# ⛰️ Summit ERP — Sistem Manajemen Toko Alat Mendaki

ERP sistem lengkap untuk toko alat mendaki gunung. Dibangun dengan **Laravel 11** (REST API) + **Node.js Express** (Frontend).

---

## 📋 Modul Sistem

| # | Modul | Fitur Utama |
|---|-------|-------------|
| 1 | **POS / Kasir** | Transaksi jual, scan barcode, multi-payment, promo, poin |
| 2 | **Manajemen Produk** | CRUD produk, barcode, stok, harga sewa |
| 3 | **Pembelian (PO)** | Purchase Order ke supplier, penerimaan barang, update stok otomatis |
| 4 | **Pelanggan / Member** | Profil pendaki, tier member, poin reward, histori |
| 5 | **Rental Alat** | Sewa tenda/carrier/sleeping bag, deposit, denda keterlambatan |
| 6 | **Servis Alat** | Tiket servis, tracking status, teknisi, biaya |
| 7 | **Supplier** | Manajemen supplier, info bank, riwayat PO |
| 8 | **Promo & Diskon** | Kode voucher, diskon %, nominal, batas penggunaan |
| 9 | **Laporan** | Penjualan, stok, laba rugi, analitik pelanggan |
| 10 | **Karyawan** | User management, role-based (admin/kasir/gudang/owner) |

---

## 🏗️ Tech Stack

```
Backend   : PHP 8.2 + Laravel 11 (REST API)
Frontend  : Node.js 18+ + Express 4 + EJS Templates
Database  : MySQL 8.0
Charts    : Chart.js 4
Icons     : Tabler Icons
Container : Docker + Docker Compose
```

---

## ⚡ Quick Start

### A. Manual Setup

**Step 1 — Clone & Setup Laravel API**
```bash
cd laravel-api
composer install
cp .env.example .env
php artisan key:generate
```

Edit `laravel-api/.env`:
```env
DB_DATABASE=summit_erp
DB_USERNAME=root
DB_PASSWORD=yourpassword
```

```bash
php artisan migrate --seed
php artisan serve
# API running at http://localhost:8000
```

**Step 2 — Setup Node.js Frontend**
```bash
cd nodejs-frontend
npm install
cp .env.example .env
npm run dev
# Frontend running at http://localhost:3000
```

**Step 3 — Buka Browser**
```
http://localhost:3000
```

### B. Docker Setup (Opsional)
```bash
docker-compose up -d
# Buka: http://localhost:3000
# phpMyAdmin: http://localhost:8080
```

### C. Auto Setup Script (Linux/Mac)
```bash
chmod +x setup.sh && ./setup.sh
```

---

## 🔑 Default Login

| Role | Email | Password |
|------|-------|----------|
| Owner | owner@summit.id | password |
| Admin | admin@summit.id | password |
| Kasir | budi@summit.id | password |
| Gudang | eko@summit.id | password |

---

## 📡 API Endpoints

Base URL: `http://localhost:8000/api/v1`

```
GET    /health                        Health check
GET    /dashboard                     Dashboard stats

GET    /products                      List produk
POST   /products                      Buat produk
GET    /products/{id}                 Detail produk
PUT    /products/{id}                 Update produk
DELETE /products/{id}                 Hapus produk
POST   /products/{id}/stock           Adjust stok
GET    /products/barcode?barcode=xxx  Cari by barcode

GET    /categories                    List kategori
GET    /suppliers                     List supplier
GET    /customers                     List member
GET    /purchase-orders               List PO
POST   /purchase-orders/{id}/receive  Terima barang PO

GET    /transactions                  Riwayat transaksi
POST   /transactions                  Buat transaksi (POS)
POST   /transactions/{id}/void        Void transaksi
GET    /transactions/summary          Rekap harian

GET    /rentals                       List rental
POST   /rentals                       Buat rental
POST   /rentals/{id}/return           Proses pengembalian

GET    /services                      List servis
POST   /services                      Terima servis
PUT    /services/{id}                 Update status servis

POST   /promotions/validate           Validasi kode promo

GET    /reports/sales                 Laporan penjualan
GET    /reports/stock                 Laporan stok
GET    /reports/profit                Laporan laba rugi
GET    /reports/customers             Laporan pelanggan
```

---

## 🗄️ Database Schema

```
users               — Karyawan & role
categories          — Kategori produk (Tenda, Carrier, dll)
suppliers           — Supplier/vendor
products            — Produk dengan harga beli/jual/sewa
customers           — Member + profil pendaki
transactions        — Header transaksi POS
transaction_items   — Detail item transaksi
transaction_payments— Pembayaran (cash/QRIS/debit)
purchase_orders     — Header PO ke supplier
purchase_order_items— Detail item PO
rentals             — Header rental alat
rental_items        — Detail item yang disewa
services            — Tiket servis alat
stock_movements     — Log mutasi stok (audit trail)
promotions          — Kode promo & diskon
point_transactions  — Log transaksi poin member
cash_sessions       — Sesi buka/tutup kasir
```

---

## 📁 Struktur Project

```
summit-erp/
├── laravel-api/                    ← Backend REST API
│   ├── app/
│   │   ├── Http/Controllers/Api/   ← 12 API controllers
│   │   └── Models/                 ← 15 Eloquent models
│   ├── database/
│   │   ├── migrations/             ← 8 migration files
│   │   └── seeders/                ← Sample data lengkap
│   └── routes/api.php              ← Semua API routes
│
├── nodejs-frontend/                ← Frontend Server
│   └── src/
│       ├── app.js                  ← Express entry point
│       ├── routes/                 ← 12 route handlers
│       ├── services/api.js         ← Axios API wrapper
│       ├── views/                  ← 50+ EJS templates
│       └── public/                 ← CSS & JS assets
│
├── docker-compose.yml              ← Docker setup
├── setup.sh                        ← Auto setup
└── README.md
```

---

## 📦 Sample Data (Setelah Seed)

- **5 karyawan** dengan berbagai role
- **8 kategori** produk outdoor
- **4 supplier** (Consina, Eiger, REI, dll)
- **20 produk** lengkap dengan spesifikasi teknis
- **7 member** dengan profil pendaki
- **3 promo** aktif
- **30 transaksi** sample
- **2 rental** aktif (1 overdue)
- **3 tiket servis**

---

## 🎨 UI Features

- ✅ Dark theme profesional
- ✅ Responsive (mobile-friendly)
- ✅ Sidebar navigasi lengkap
- ✅ Real-time search di POS
- ✅ Chart.js untuk grafik dashboard
- ✅ Flash messages
- ✅ Pagination
- ✅ Print struk transaksi
