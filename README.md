# 🚲 Sistem Penyewaan Sepeda - Laravel 12 Breeze

Aplikasi web lengkap untuk mengelola sistem penyewaan sepeda dengan fitur CRUD, tracking status, dan perhitungan otomatis bayar.

## ✨ Fitur Utama

### Authentication & Authorization
- ✅ Login & Register dengan Laravel Breeze
- ✅ Password reset & session management
- ✅ Middleware authentication & verification

### Manajemen Jenis Sepeda
- ✅ CRUD operasi (Create, Read, Update, Delete)
- ✅ Kelola nama, deskripsi, dan harga per hari
- ✅ Validation dan error handling
- ✅ Pagination & search

### Manajemen Sepeda
- ✅ CRUD operasi lengkap
- ✅ Link ke jenis sepeda
- ✅ Status tracking (tersedia/disewa)
- ✅ Nomor seri unik
- ✅ Prevent delete jika sedang disewa

### Penyewaan Sepeda
- ✅ Buat penyewaan baru
- ✅ Auto capture tanggal dan harga
- ✅ Status sepeda otomatis berubah ke "disewa"
- ✅ Hanya sepeda tersedia yang dapat dipilih
- ✅ Track history penyewaan

### Pengembalian Sepeda
- ✅ Proses pengembalian dengan form
- ✅ Otomatis hitung jumlah hari
- ✅ Otomatis hitung total bayar (harga × hari)
- ✅ Live preview estimasi bayar
- ✅ Status sepeda kembali otomatis ke "tersedia"
- ✅ Simpan record pengembalian

### Dashboard Analytics
- 📊 Total jenis sepeda
- 📊 Total unit sepeda
- 📊 Sepeda tersedia (real-time)
- 📊 Sepeda sedang disewa (real-time)
- 🔗 Quick access menu

### User Interface
- 📱 Responsive design (mobile-friendly)
- 🌙 Dark mode support
- 🎨 Tailwind CSS styling
- 📋 Pagination & data display
- ⚠️ Validation messages & alerts

---

## 🛠️ Tech Stack

| Component | Technology |
|-----------|-----------|
| **Framework** | Laravel 12 |
| **Authentication** | Laravel Breeze |
| **Database** | MySQL |
| **ORM** | Eloquent |
| **CSS Framework** | Tailwind CSS |
| **Templating** | Blade |
| **Package Manager** | Composer |

---

## 📊 Database Schema

### Tabel: `jenis_sepedas`
Menyimpan tipe-tipe sepeda dengan harga per hari

### Tabel: `sepedas`
Menyimpan unit sepeda individual dengan tracking status

### Tabel: `penyewaans`
Menyimpan data transaksi penyewaan dan pengembalian

---

## 🚀 Quick Start

### 1. Setup Database
```bash
php artisan migrate
```

### 2. Seed Data (Optional)
```bash
php artisan tinker
>>> \App\Models\JenisSepeda::create(['nama' => 'Sepeda Gunung', 'harga_per_hari' => 50000]);
>>> exit
```

### 3. Start Server
```bash
php artisan serve
```

Akses: **http://localhost:8000**

---

## 📁 Struktur Project

```
app/
├── Models/
│   ├── JenisSepeda.php       # Model jenis sepeda
│   ├── Sepeda.php            # Model sepeda
│   └── Penyewaan.php         # Model penyewaan
└── Http/Controllers/
    ├── JenisSepedaController.php
    ├── SepedaController.php
    └── PenyewaanController.php

database/migrations/
├── 2025_12_31_000001_create_jenis_sepedas_table.php
├── 2025_12_31_000002_create_sepedas_table.php
└── 2025_12_31_000003_create_penyewaans_table.php

resources/views/
├── jenis-sepeda/    # Template CRUD jenis sepeda
├── sepeda/          # Template CRUD sepeda
└── penyewaan/       # Template penyewaan & pengembalian

routes/web.php      # All application routes
```

---

## 🔗 URL Routes

| Method | Route | Controller | Action |
|--------|-------|-----------|--------|
| GET | `/jenis-sepeda` | JenisSepedaController@index | List jenis |
| POST | `/jenis-sepeda` | JenisSepedaController@store | Create jenis |
| GET | `/jenis-sepeda/{id}/edit` | JenisSepedaController@edit | Edit form |
| PUT | `/jenis-sepeda/{id}` | JenisSepedaController@update | Update jenis |
| DELETE | `/jenis-sepeda/{id}` | JenisSepedaController@destroy | Delete jenis |
| GET | `/sepeda` | SepedaController@index | List sepeda |
| POST | `/sepeda` | SepedaController@store | Create sepeda |
| GET | `/penyewaan` | PenyewaanController@index | List penyewaan |
| POST | `/penyewaan` | PenyewaanController@store | Create penyewaan |
| GET | `/penyewaan/{id}/pengembalian` | PenyewaanController@editPengembalian | Return form |
| PUT | `/penyewaan/{id}/pengembalian` | PenyewaanController@updatePengembalian | Process return |

---

## 💡 Workflow Umum

### Alur Penyewaan:
```
1. Admin → Penyewaan → Sewa Sepeda Baru
2. Pilih sepeda tersedia
3. Input tanggal penyewaan
4. Sistem auto capture harga per hari
5. Klik "Sewa Sekarang"
6. Status sepeda otomatis berubah "disewa"
```

### Alur Pengembalian:
```
1. Admin → Penyewaan (pilih yang sedang disewa)
2. Klik "Kembalikan"
3. Input tanggal pengembalian
4. Preview total bayar muncul otomatis
5. Klik "Kembalikan Sepeda"
6. Sistem auto hitung: jumlah_hari × harga_per_hari
7. Status sepeda kembali "tersedia"
```

---

## 📖 Dokumentasi

Baca dokumentasi lengkap di:

- **[DOKUMENTASI.md](DOKUMENTASI.md)** - Dokumentasi teknis lengkap
  - Struktur tabel database
  - Model dan relasi
  - Controllers detail
  - Routes mapping
  - Query examples

- **[SETUP_CEPAT.md](SETUP_CEPAT.md)** - Quick start guide
  - Setup awal
  - Seed data
  - Troubleshooting
  - Workflow umum

- **[CONTOH_IMPLEMENTASI.md](CONTOH_IMPLEMENTASI.md)** - Code examples
  - Form requests
  - Repository pattern
  - Service layer
  - Events & listeners
  - API endpoints
  - Testing

- **[CHECKLIST_FITUR.md](CHECKLIST_FITUR.md)** - Feature checklist
  - Status semua fitur
  - Testing scenarios
  - Deployment checklist

---

## 🎯 Contoh Kalkulasi

**Scenario:**
- Jenis: Sepeda Gunung (Rp 50.000/hari)
- Disewa: 1 Jan 2026 jam 10:00
- Dikembalikan: 3 Jan 2026 jam 10:00
- Jumlah hari: 2 hari
- **Total Bayar: Rp 50.000 × 2 = Rp 100.000**

---

## 📝 Model & Relasi

### JenisSepeda → Sepeda (1:N)
Satu jenis sepeda memiliki banyak unit sepeda

### Sepeda → Penyewaan (1:N)
Satu unit sepeda bisa disewa berkali-kali

### User → Penyewaan (1:N)
Satu admin membuat banyak penyewaan

---

## ✅ Fitur yang Sudah Diimplementasi

- ✅ Authentication (Login/Register)
- ✅ CRUD Jenis Sepeda
- ✅ CRUD Sepeda
- ✅ CRUD Penyewaan
- ✅ Proses Pengembalian
- ✅ Auto Status Update
- ✅ Auto Perhitungan Bayar
- ✅ Validasi Data
- ✅ Error Handling
- ✅ Dashboard Analytics
- ✅ Responsive UI
- ✅ Dark Mode
- ✅ Pagination
- ✅ Flash Messages

---

## 🔒 Security

- ✅ CSRF protection
- ✅ SQL injection prevention (Eloquent)
- ✅ XSS protection
- ✅ Password hashing
- ✅ Authentication middleware
- ✅ Form validation

---

## 📞 Support & Kontribusi

Untuk questions atau issues:
1. Check dokumentasi terlebih dahulu
2. Baca file TROUBLESHOOTING di SETUP_CEPAT.md
3. Review code di controllers dan models

---

## 📄 License

This project uses Laravel which is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

---

## 🎉 Summary

**Status:** ✅ READY TO USE

**Total Files:** 22 files
**Total Code:** 3000+ lines
**Fitur Utama:** 14+ features
**Database Tables:** 3 tables (jenis_sepedas, sepedas, penyewaans)

**Dibuat dengan ❤️ menggunakan Laravel 12 + Breeze**

Dibuat: 31 Desember 2025


Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
