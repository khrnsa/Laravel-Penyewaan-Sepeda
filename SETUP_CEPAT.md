# 🚲 Sistem Penyewaan Sepeda - Setup Cepat

## ⚡ Quick Start

### 1️⃣ Generate Database Schema
```bash
php artisan migrate
```

### 2️⃣ Seed Data Awal (Optional)
```bash
php artisan tinker
```

```php
// Buat jenis sepeda
$gunung = \App\Models\JenisSepeda::create([
    'nama' => 'Sepeda Gunung',
    'deskripsi' => 'Cocok untuk medan berat dan off-road',
    'harga_per_hari' => 50000
]);

$balap = \App\Models\JenisSepeda::create([
    'nama' => 'Sepeda Balap',
    'deskripsi' => 'Sepeda balap profesional untuk jalanan',
    'harga_per_hari' => 75000
]);

$kota = \App\Models\JenisSepeda::create([
    'nama' => 'Sepeda Kota',
    'deskripsi' => 'Sepeda casual untuk perkotaan',
    'harga_per_hari' => 40000
]);

// Buat unit sepeda
\App\Models\Sepeda::create(['nomor_seri' => 'BIKE001', 'jenis_sepeda_id' => $gunung->id, 'status' => 'tersedia']);
\App\Models\Sepeda::create(['nomor_seri' => 'BIKE002', 'jenis_sepeda_id' => $gunung->id, 'status' => 'tersedia']);
\App\Models\Sepeda::create(['nomor_seri' => 'BIKE003', 'jenis_sepeda_id' => $balap->id, 'status' => 'tersedia']);
\App\Models\Sepeda::create(['nomor_seri' => 'BIKE004', 'jenis_sepeda_id' => $kota->id, 'status' => 'tersedia']);
\App\Models\Sepeda::create(['nomor_seri' => 'BIKE005', 'jenis_sepeda_id' => $kota->id, 'status' => 'tersedia']);

exit
```

### 3️⃣ Start Server
```bash
php artisan serve
```

Akses: **http://localhost:8000**

---

## 📋 Halaman Utama

| Fitur | URL | Akses |
|-------|-----|-------|
| **Dashboard** | `/dashboard` | Login |
| **Jenis Sepeda** | `/jenis-sepeda` | Login |
| **Data Sepeda** | `/sepeda` | Login |
| **Penyewaan** | `/penyewaan` | Login |

---

## 🔐 Login Default

Gunakan akun yang telah didaftarkan saat setup Laravel Breeze.

**Untuk membuat user baru:**
1. Buka `/register` (jika belum ada user)
2. Atau gunakan Tinker:
```php
\App\Models\User::create([
    'name' => 'Admin',
    'email' => 'admin@example.com',
    'password' => bcrypt('password')
]);
```

---

## 🎯 Workflow Umum

### Skenario 1: Tambah Jenis Sepeda Baru
```
1. Login → Dashboard
2. Klik "Kelola" di card Jenis Sepeda
3. Klik "Tambah Jenis Sepeda"
4. Isi: Nama, Deskripsi, Harga per Hari
5. Klik "Simpan"
```

### Skenario 2: Tambah Unit Sepeda Baru
```
1. Dashboard → Klik "Kelola" di card Sepeda
2. Klik "Tambah Sepeda"
3. Isi: Nomor Seri, Pilih Jenis Sepeda, Status
4. Klik "Simpan"
```

### Skenario 3: Sewa Sepeda
```
1. Dashboard → Klik "Kelola" di card Penyewaan
2. Klik "Sewa Sepeda Baru"
3. Pilih sepeda dari dropdown (hanya tersedia)
4. Isi tanggal penyewaan
5. Klik "Sewa Sekarang"
6. Sepeda otomatis status "Disewa"
```

### Skenario 4: Kembalikan Sepeda
```
1. Dashboard → Klik "Kelola" di card Penyewaan
2. Cari penyewaan dengan status "Sedang Disewa"
3. Klik tombol "Kembalikan"
4. Isi tanggal pengembalian
5. Lihat preview hitung bayar otomatis
6. Klik "Kembalikan Sepeda"
7. Sepeda otomatis status "Tersedia"
8. Total bayar tercatat
```

---

## 💡 Contoh Kalkulasi

**Jenis Sepeda:** Sepeda Gunung = Rp 50.000/hari

**Skenario:**
- Disewa: 1 Januari 2026 jam 10:00
- Dikembalikan: 3 Januari 2026 jam 10:00
- Jumlah hari: 2 hari
- **Total Bayar: Rp 50.000 × 2 = Rp 100.000**

---

## 🛠️ Troubleshooting

### ❌ Error: Table not exists
**Solusi:**
```bash
php artisan migrate:refresh
```

### ❌ Error: SQLSTATE[HY000]: General error
**Solusi:**
```bash
php artisan migrate:reset
php artisan migrate
```

### ❌ Sepeda tidak bisa dipilih saat penyewaan
**Kemungkinan:** Tidak ada sepeda dengan status "tersedia"
**Solusi:** 
1. Buka halaman Sepeda
2. Edit sepeda dan ubah status ke "tersedia"

### ❌ Tidak bisa menghapus jenis sepeda
**Kemungkinan:** Masih ada unit sepeda yang terikat
**Solusi:**
1. Hapus semua unit sepeda terlebih dahulu
2. Atau edit unit sepeda ke jenis lain

---

## 📊 Database Relationships Diagram

```
┌─────────────────┐
│  jenis_sepedas  │
├─────────────────┤
│ id (PK)         │
│ nama            │
│ deskripsi       │
│ harga_per_hari  │
└────────┬────────┘
         │ 1:N
         │
         ▼
┌─────────────────┐
│    sepedas      │
├─────────────────┤
│ id (PK)         │
│ nomor_seri      │
│ jenis_sepeda_id │ (FK)
│ status          │
└────────┬────────┘
         │ 1:N
         │
         ▼
┌─────────────────┐
│   penyewaans    │
├─────────────────┤
│ id (PK)         │
│ user_id (FK)    │────────┐
│ sepeda_id (FK)  │        │
│ tanggal_sewa    │        │
│ tanggal_kembali │        │ N:1
│ total_bayar     │        │
│ status          │        │
└─────────────────┘        │
                     ┌─────▼─────┐
                     │   users    │
                     ├────────────┤
                     │ id (PK)    │
                     │ name       │
                     │ email      │
                     └────────────┘
```

---

## 🔍 Query Berguna

### Check Penjualan Hari Ini
```bash
php artisan tinker

>>> \App\Models\Penyewaan::whereDate('tanggal_penyewaan', today())->sum('total_bayar')
```

### List Sepeda Tersedia
```bash
>>> \App\Models\Sepeda::tersedia()->get()
```

### List Penyewaan Aktif
```bash
>>> \App\Models\Penyewaan::sedangDisewa()->with('user', 'sepeda')->get()
```

### Total Pendapatan
```bash
>>> \App\Models\Penyewaan::where('status', 'sudah_dikembalikan')->sum('total_bayar')
```

---

## 📁 Struktur File Penting

```
app/
├── Models/
│   ├── JenisSepeda.php       ← Jenis sepeda model
│   ├── Sepeda.php            ← Sepeda model  
│   └── Penyewaan.php         ← Penyewaan model
└── Http/Controllers/
    ├── JenisSepedaController.php
    ├── SepedaController.php
    └── PenyewaanController.php

database/migrations/
├── 2025_12_31_000001_create_jenis_sepedas_table.php
├── 2025_12_31_000002_create_sepedas_table.php
└── 2025_12_31_000003_create_penyewaans_table.php

resources/views/
├── jenis-sepeda/     ← Template CRUD jenis sepeda
├── sepeda/           ← Template CRUD sepeda
└── penyewaan/        ← Template penyewaan & pengembalian

routes/web.php       ← Semua routes sistem
```

---

## ✅ Fitur Terimplementasi

- ✅ Authentication (Login/Register/Logout)
- ✅ CRUD Jenis Sepeda
- ✅ CRUD Sepeda  
- ✅ CRUD Penyewaan
- ✅ Pengembalian Sepeda
- ✅ Auto Kalkulasi Total Bayar
- ✅ Status Management (Tersedia/Disewa)
- ✅ Validasi Data
- ✅ Dashboard dengan Statistik
- ✅ Responsive Design (Tailwind CSS)
- ✅ Dark Mode Support

---

## 📚 Referensi Dokumentasi Lengkap

Lihat file **DOKUMENTASI.md** untuk detail:
- Struktur Database
- Relasi Model
- Contoh Code
- Routes Lengkap
- Troubleshooting

---

## 🤝 Support

Jika ada pertanyaan atau issues, silakan:
1. Check file DOKUMENTASI.md
2. Baca kode di Controllers dan Models
3. Test di Laravel Tinker

---

**Dibuat dengan ❤️ menggunakan Laravel 12 + Breeze**
