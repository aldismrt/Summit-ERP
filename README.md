# ⛰️ Summit ERP

<div align="center">

![Summit ERP](https://img.shields.io/badge/Summit-ERP-2ea043?style=for-the-badge&logo=mountain&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel_11-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![Node.js](https://img.shields.io/badge/Node.js-339933?style=for-the-badge&logo=nodedotjs&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)

**Sistem ERP lengkap untuk Toko Alat Mendaki Gunung**

*Laravel 11 REST API + Node.js Express Frontend*

</div>

---

## 📋 Deskripsi

Summit ERP adalah sistem manajemen toko outdoor yang dirancang khusus untuk toko alat mendaki gunung. Mencakup 11 modul terintegrasi mulai dari kasir POS, manajemen stok, rental alat, servis, HR, hingga penggajian karyawan.

---

## 🖥️ Tech Stack

| Layer | Teknologi |
|-------|-----------|
| **Backend API** | PHP 8.2 + Laravel 11 |
| **Frontend Server** | Node.js 18+ + Express 4 |
| **Template Engine** | EJS |
| **Database** | MySQL 8.0 |
| **HTTP Client** | Axios |
| **Charts** | Chart.js 4 |
| **Icons** | Tabler Icons |

---

## ✨ Modul Sistem

| # | Modul | Fitur Utama |
|---|-------|-------------|
| 1 | **POS / Kasir** | Transaksi real-time, multi-payment, promo, poin reward |
| 2 | **Inventory** | CRUD produk, barcode, stok, alert minimum |
| 3 | **Pembelian (PO)** | Purchase Order, penerimaan barang, update stok otomatis |
| 4 | **CRM Pelanggan** | Member, tier Bronze-Platinum, profil pendaki |
| 5 | **Rental Alat** | Sewa alat, deposit, denda keterlambatan |
| 6 | **Servis Alat** | Tiket servis, tracking status, biaya |
| 7 | **Supplier** | Manajemen supplier & info rekening bank |
| 8 | **Promo & Diskon** | Kode voucher, diskon %, nominal |
| 9 | **HR & Absensi** | Kiosk absen foto selfie, izin & cuti |
| 10 | **Penggajian** | Slip gaji otomatis dari absensi |
| 11 | **Laporan** | Dashboard grafik, laba rugi, analitik |

---

## 📸 Screenshots

> <img width="1919" height="1079" alt="image" src="https://github.com/user-attachments/assets/7d9973f8-72e4-4e10-aff4-a98d6c9b3e4f" />
<img width="1919" height="1079" alt="image" src="https://github.com/user-attachments/assets/5a6405fb-b1ef-41ed-8dc2-e3c477186577" />
<img width="1919" height="1079" alt="image" src="https://github.com/user-attachments/assets/5bdd9065-9499-4768-bc6a-ce150fe01b87" />
<img width="1919" height="1079" alt="image" src="https://github.com/user-attachments/assets/37b4010f-82d4-4f05-9cab-e2d557ad51dc" />
<img width="1919" height="1079" alt="image" src="https://github.com/user-attachments/assets/bf1d85ef-3fc8-46e6-bdf9-4e53142dba50" />
<img width="1919" height="1079" alt="image" src="https://github.com/user-attachments/assets/aa7bb86b-2380-47d6-8cbc-b1be1a503b7b" />






---

## 🗄️ Database (22 Tabel)

```
users, categories, suppliers, products
customers, transactions, transaction_items, transaction_payments
purchase_orders, purchase_order_items
rentals, rental_items, services
stock_movements, promotions, point_transactions, cash_sessions
shifts, attendances, leave_requests, employee_salaries, payrolls
```

---

## 🚀 Cara Install

### Prerequisites
- PHP 8.2+ & Composer
- Node.js 18+
- MySQL 8.0 (XAMPP/Laragon)

### Step 1 — Clone
```bash
git clone https://github.com/aldismrt/Summit-ERP.git
cd Summit-ERP
```

### Step 2 — Setup Laravel API
```bash
composer create-project laravel/laravel laravel-fresh
xcopy /E /Y laravel-api\app\*       laravel-fresh\app\
xcopy /E /Y laravel-api\database\*  laravel-fresh\database\
xcopy /E /Y laravel-api\routes\*    laravel-fresh\routes\
xcopy /E /Y laravel-api\config\*    laravel-fresh\config\
xcopy /E /Y laravel-api\bootstrap\* laravel-fresh\bootstrap\
cd laravel-fresh
copy .env.example .env
```

Edit `.env` — isi database:
```env
DB_DATABASE=summit_erp
DB_USERNAME=root
DB_PASSWORD=
```

```bash
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

### Step 3 — Setup Node.js
```bash
cd nodejs-frontend
npm install
copy .env.example .env
npm run dev
```

### Step 4 — Buka Browser
```
http://localhost:3000
```

---

## 🔑 Default Login

| Role | Email | Password |
|------|-------|----------|
| Owner | owner@summit.id | password |
| Admin | admin@summit.id | password |
| Kasir | budi@summit.id | password |
| Gudang | eko@summit.id | password |

### PIN Kiosk Absensi
PIN = 4 digit terakhir nomor HP karyawan

---

## 📁 Struktur Project

```
Summit-ERP/
├── laravel-api/          ← Backend (file kustom Laravel)
│   ├── app/Http/Controllers/Api/   ← 13 controllers
│   ├── app/Models/                 ← 20+ models
│   └── database/migrations/       ← 10 migrations
├── nodejs-frontend/      ← Frontend Node.js
│   └── src/
│       ├── routes/       ← 13 route handlers
│       ├── views/        ← 60+ EJS templates
│       └── services/     ← API wrapper
└── README.md
```

---

## 👨‍💻 Developer

**Aldis** — [@aldismrt](https://github.com/aldismrt)

---

## 📄 License

MIT License
