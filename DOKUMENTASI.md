# Dokumentasi Sistem Penyewaan Sepeda - Laravel 12 Breeze

## 📋 Daftar Isi
- [Struktur Tabel Database](#struktur-tabel-database)
- [Model dan Relasi](#model-dan-relasi)
- [Controllers](#controllers)
- [Routes](#routes)
- [Instalasi dan Setup](#instalasi-dan-setup)
- [Fitur Utama](#fitur-utama)

---

## 📊 Struktur Tabel Database

### Tabel: `jenis_sepedas`
Menyimpan data jenis-jenis sepeda yang tersedia di sistem.

```sql
CREATE TABLE jenis_sepedas (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(255) NOT NULL UNIQUE,
    deskripsi TEXT NULL,
    harga_per_hari DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

**Contoh Data:**
```
| id | nama          | deskripsi              | harga_per_hari | 
|----|---------------|------------------------|----------------|
| 1  | Sepeda Gunung | Cocok untuk medan berat| 50000          |
| 2  | Sepeda Balap  | Sepeda balap profesional | 75000        |
| 3  | Sepeda Kota   | Cocok untuk perkotaan  | 40000          |
```

---

### Tabel: `sepedas`
Menyimpan data unit sepeda individual dengan tracking status.

```sql
CREATE TABLE sepedas (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    nomor_seri VARCHAR(255) NOT NULL UNIQUE,
    jenis_sepeda_id BIGINT NOT NULL FOREIGN KEY,
    status ENUM('tersedia', 'disewa') DEFAULT 'tersedia',
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (jenis_sepeda_id) REFERENCES jenis_sepedas(id) ON DELETE CASCADE
);
```

**Contoh Data:**
```
| id | nomor_seri | jenis_sepeda_id | status   |
|----|------------|-----------------|----------|
| 1  | SEP001     | 1               | tersedia |
| 2  | SEP002     | 2               | disewa   |
| 3  | SEP003     | 1               | tersedia |
```

---

### Tabel: `penyewaans`
Menyimpan data transaksi penyewaan dan pengembalian.

```sql
CREATE TABLE penyewaans (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NOT NULL FOREIGN KEY,
    sepeda_id BIGINT NOT NULL FOREIGN KEY,
    tanggal_penyewaan DATETIME NOT NULL,
    tanggal_pengembalian DATETIME NULL,
    harga_per_hari DECIMAL(10,2) NOT NULL,
    jumlah_hari INT NULL,
    total_bayar DECIMAL(10,2) NULL,
    status ENUM('sedang_disewa', 'sudah_dikembalikan') DEFAULT 'sedang_disewa',
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (sepeda_id) REFERENCES sepedas(id) ON DELETE CASCADE
);
```

**Contoh Data:**
```
| id | user_id | sepeda_id | tanggal_penyewaan | tanggal_pengembalian | harga_per_hari | jumlah_hari | total_bayar | status               |
|----|---------|-----------|-------------------|----------------------|----------------|-------------|-------------|----------------------|
| 1  | 1       | 1         | 2025-12-31 10:00  | 2026-01-02 10:00     | 50000          | 2           | 100000      | sudah_dikembalikan   |
| 2  | 1       | 2         | 2025-12-31 14:00  | NULL                 | 75000          | NULL        | NULL        | sedang_disewa        |
```

---

## 🔗 Model dan Relasi

### Model: `JenisSepeda`
```php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisSepeda extends Model
{
    protected $fillable = ['nama', 'deskripsi', 'harga_per_hari'];
    
    protected $casts = ['harga_per_hari' => 'decimal:2'];

    // Relasi: Satu jenis sepeda memiliki banyak sepeda
    public function sepedas(): HasMany
    {
        return $this->hasMany(Sepeda::class);
    }
}
```

---

### Model: `Sepeda`
```php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sepeda extends Model
{
    protected $fillable = ['nomor_seri', 'jenis_sepeda_id', 'status'];

    // Relasi: Banyak sepeda termasuk dalam satu jenis sepeda
    public function jenisSepeda(): BelongsTo
    {
        return $this->belongsTo(JenisSepeda::class);
    }

    // Relasi: Satu sepeda memiliki banyak penyewaan
    public function penyewaans(): HasMany
    {
        return $this->hasMany(Penyewaan::class);
    }

    // Scope: Filter sepeda yang tersedia
    public function scopeTersedia($query)
    {
        return $query->where('status', 'tersedia');
    }

    // Scope: Filter sepeda yang sedang disewa
    public function scopeDisewa($query)
    {
        return $query->where('status', 'disewa');
    }
}
```

---

### Model: `Penyewaan`
```php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penyewaan extends Model
{
    protected $fillable = [
        'user_id', 'sepeda_id', 'tanggal_penyewaan', 'tanggal_pengembalian',
        'harga_per_hari', 'jumlah_hari', 'total_bayar', 'status'
    ];

    protected $casts = [
        'tanggal_penyewaan' => 'datetime',
        'tanggal_pengembalian' => 'datetime',
        'harga_per_hari' => 'decimal:2',
        'total_bayar' => 'decimal:2',
    ];

    // Relasi: Banyak penyewaan milik satu user
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Banyak penyewaan dari satu sepeda
    public function sepeda(): BelongsTo
    {
        return $this->belongsTo(Sepeda::class);
    }

    // Hitung total bayar berdasarkan jumlah hari
    public function hitungTotalBayar(): void
    {
        if ($this->tanggal_pengembalian) {
            $this->jumlah_hari = $this->tanggal_penyewaan->diffInDays($this->tanggal_pengembalian);
            if ($this->jumlah_hari == 0) {
                $this->jumlah_hari = 1;
            }
            $this->total_bayar = $this->harga_per_hari * $this->jumlah_hari;
        }
    }

    // Scope: Filter penyewaan yang sedang berlangsung
    public function scopeSedangDisewa($query)
    {
        return $query->where('status', 'sedang_disewa');
    }

    // Scope: Filter penyewaan yang sudah dikembalikan
    public function scopeSudahDikembalikan($query)
    {
        return $query->where('status', 'sudah_dikembalikan');
    }
}
```

---

## 🎮 Controllers

### JenisSepedaController - CRUD Jenis Sepeda
Lokasi: `app/Http/Controllers/JenisSepedaController.php`

**Operasi Utama:**
- `index()` - Tampilkan daftar jenis sepeda
- `create()` - Form tambah jenis sepeda
- `store()` - Simpan jenis sepeda baru
- `edit()` - Form edit jenis sepeda
- `update()` - Update data jenis sepeda
- `destroy()` - Hapus jenis sepeda

---

### SepedaController - CRUD Sepeda
Lokasi: `app/Http/Controllers/SepedaController.php`

**Operasi Utama:**
- `index()` - Tampilkan daftar sepeda dengan status
- `create()` - Form tambah sepeda baru
- `store()` - Simpan data sepeda
- `edit()` - Form edit sepeda
- `update()` - Update data sepeda
- `destroy()` - Hapus sepeda (cek apakah sedang disewa)

---

### PenyewaanController - Penyewaan & Pengembalian
Lokasi: `app/Http/Controllers/PenyewaanController.php`

**Operasi Penyewaan:**
```php
// Proses penyewaan sepeda
public function store(Request $request)
{
    // 1. Validasi input
    $validated = $request->validate([
        'sepeda_id' => 'required|exists:sepedas,id',
        'tanggal_penyewaan' => 'required|date|after_or_equal:today',
    ]);

    // 2. Ambil sepeda dan cek status
    $sepeda = Sepeda::findOrFail($validated['sepeda_id']);
    
    if ($sepeda->status !== 'tersedia') {
        return redirect()->back()->with('error', 'Sepeda tidak tersedia');
    }

    // 3. Buat record penyewaan
    $penyewaan = Penyewaan::create([
        'user_id' => auth()->id(),
        'sepeda_id' => $validated['sepeda_id'],
        'tanggal_penyewaan' => $validated['tanggal_penyewaan'],
        'harga_per_hari' => $sepeda->jenisSepeda->harga_per_hari,
        'status' => 'sedang_disewa'
    ]);

    // 4. Update status sepeda menjadi 'disewa'
    $sepeda->update(['status' => 'disewa']);

    return redirect()->route('penyewaan.index')
                    ->with('success', 'Sepeda berhasil disewa');
}
```

**Operasi Pengembalian:**
```php
// Proses pengembalian dan perhitungan bayar
public function updatePengembalian(Request $request, Penyewaan $penyewaan)
{
    // 1. Validasi tanggal pengembalian
    $validated = $request->validate([
        'tanggal_pengembalian' => 'required|date|after_or_equal:tanggal_penyewaan',
    ]);

    // 2. Set tanggal pengembalian
    $penyewaan->tanggal_pengembalian = $validated['tanggal_pengembalian'];
    
    // 3. Hitung total bayar
    $penyewaan->hitungTotalBayar();
    
    // 4. Update status penyewaan
    $penyewaan->status = 'sudah_dikembalikan';
    $penyewaan->save();

    // 5. Kembalikan status sepeda menjadi 'tersedia'
    $penyewaan->sepeda->update(['status' => 'tersedia']);

    $message = 'Sepeda dikembalikan. Total: Rp ' . 
               number_format($penyewaan->total_bayar, 0, ',', '.');
    
    return redirect()->route('penyewaan.index')
                    ->with('success', $message);
}
```

---

## 🛣️ Routes

Lokasi: `routes/web.php`

```php
Route::middleware(['auth', 'verified'])->group(function () {
    // Jenis Sepeda CRUD
    Route::resource('jenis-sepeda', JenisSepedaController::class);

    // Sepeda CRUD
    Route::resource('sepeda', SepedaController::class);

    // Penyewaan CRUD + Pengembalian
    Route::resource('penyewaan', PenyewaanController::class);
    Route::get('/penyewaan/{penyewaan}/pengembalian', 
        [PenyewaanController::class, 'editPengembalian'])
        ->name('penyewaan.editPengembalian');
    Route::put('/penyewaan/{penyewaan}/pengembalian', 
        [PenyewaanController::class, 'updatePengembalian'])
        ->name('penyewaan.updatePengembalian');
});
```

**URL Endpoints:**
```
GET    /jenis-sepeda                    → Tampilkan daftar
GET    /jenis-sepeda/create             → Form tambah
POST   /jenis-sepeda                    → Simpan
GET    /jenis-sepeda/{id}               → Detail
GET    /jenis-sepeda/{id}/edit          → Form edit
PUT    /jenis-sepeda/{id}               → Update
DELETE /jenis-sepeda/{id}               → Hapus

GET    /sepeda                          → Tampilkan daftar
GET    /sepeda/create                   → Form tambah
POST   /sepeda                          → Simpan
GET    /sepeda/{id}                     → Detail
GET    /sepeda/{id}/edit                → Form edit
PUT    /sepeda/{id}                     → Update
DELETE /sepeda/{id}                     → Hapus

GET    /penyewaan                       → Tampilkan daftar
GET    /penyewaan/create                → Form sewa
POST   /penyewaan                       → Proses sewa
GET    /penyewaan/{id}                  → Detail penyewaan
GET    /penyewaan/{id}/pengembalian     → Form kembalikan
PUT    /penyewaan/{id}/pengembalian     → Proses pengembalian
DELETE /penyewaan/{id}                  → Hapus record
```

---

## 🚀 Instalasi dan Setup

### 1. Jalankan Migrations
```bash
php artisan migrate
```

### 2. Seeding Data (Optional)
Buat sepada dasar menggunakan tinker:

```bash
php artisan tinker

>>> $jenis1 = \App\Models\JenisSepeda::create([
    'nama' => 'Sepeda Gunung',
    'deskripsi' => 'Cocok untuk medan berat',
    'harga_per_hari' => 50000
]);

>>> $jenis2 = \App\Models\JenisSepeda::create([
    'nama' => 'Sepeda Balap',
    'deskripsi' => 'Sepeda balap profesional',
    'harga_per_hari' => 75000
]);

>>> \App\Models\Sepeda::create([
    'nomor_seri' => 'SEP001',
    'jenis_sepeda_id' => $jenis1->id,
    'status' => 'tersedia'
]);

>>> \App\Models\Sepeda::create([
    'nomor_seri' => 'SEP002',
    'jenis_sepeda_id' => $jenis2->id,
    'status' => 'tersedia'
]);

>>> exit
```

### 3. Start Laravel Development Server
```bash
php artisan serve
```

Akses: `http://localhost:8000`

---

## ✨ Fitur Utama

### 1. **Authentication (Laravel Breeze)**
- Login/Register untuk Admin
- Profile management
- Logout

### 2. **Manajemen Jenis Sepeda**
- ✅ Tambah jenis sepeda baru
- ✅ Edit nama, deskripsi, harga per hari
- ✅ Hapus jenis sepeda (dengan validasi)
- ✅ Tampilkan daftar dengan pagination

### 3. **Manajemen Sepeda**
- ✅ Tambah unit sepeda baru (nomor seri unik)
- ✅ Hubungkan ke jenis sepeda
- ✅ Kelola status (tersedia/disewa)
- ✅ Edit dan hapus sepeda
- ✅ Validasi penghapusan saat sedang disewa

### 4. **Penyewaan Sepeda**
- ✅ Admin dapat menyewa sepeda untuk customer
- ✅ Status sepeda otomatis berubah ke "disewa"
- ✅ Catat tanggal penyewaan
- ✅ Hanya sepeda tersedia yang dapat disewa

### 5. **Pengembalian Sepeda**
- ✅ Admin mencatat pengembalian
- ✅ Otomatis hitung jumlah hari (diffInDays)
- ✅ Otomatis hitung total bayar = harga/hari × jumlah hari
- ✅ Status sepeda kembali menjadi "tersedia"
- ✅ Status penyewaan berubah ke "sudah_dikembalikan"

### 6. **Dashboard**
- 📊 Statistik jumlah jenis sepeda
- 📊 Total sepeda
- 📊 Sepeda tersedia
- 📊 Sepeda sedang disewa
- 🔗 Quick menu ke halaman CRUD

### 7. **Validasi**
- ✅ Nomor seri sepeda unik
- ✅ Nama jenis sepeda unik
- ✅ Validasi harga (numeric, min 0)
- ✅ Tanggal pengembalian >= tanggal penyewaan
- ✅ Prevent penghapusan data yang masih digunakan

---

## 💾 Contoh Query Eloquent

```php
// Ambil sepeda yang tersedia
$sepedaTersedia = Sepeda::tersedia()->get();

// Ambil penyewaan yang sedang berlangsung
$penyewaanAktif = Penyewaan::sedangDisewa()->get();

// Ambil penyewaan user tertentu
$penyewaanUser = auth()->user()->penyewaans;

// Ambil semua penyewaan dengan relasi
$penyewaans = Penyewaan::with('user', 'sepeda.jenisSepeda')->get();

// Hitung total pendapatan
$totalPendapatan = Penyewaan::sudahDikembalikan()
    ->sum('total_bayar');

// Cek sepeda tersedia per jenis
$gunung = JenisSepeda::where('nama', 'Sepeda Gunung')
    ->first()
    ->sepedas()
    ->tersedia()
    ->count();
```

---

## 📁 Struktur File

```
penyewaan-sepeda-new/
├── app/
│   ├── Models/
│   │   ├── JenisSepeda.php
│   │   ├── Sepeda.php
│   │   └── Penyewaan.php
│   └── Http/
│       └── Controllers/
│           ├── JenisSepedaController.php
│           ├── SepedaController.php
│           └── PenyewaanController.php
├── database/
│   └── migrations/
│       ├── 2025_12_31_000001_create_jenis_sepedas_table.php
│       ├── 2025_12_31_000002_create_sepedas_table.php
│       └── 2025_12_31_000003_create_penyewaans_table.php
├── resources/
│   └── views/
│       ├── dashboard.blade.php
│       ├── jenis-sepeda/
│       │   ├── index.blade.php
│       │   ├── create.blade.php
│       │   ├── edit.blade.php
│       │   └── show.blade.php
│       ├── sepeda/
│       │   ├── index.blade.php
│       │   ├── create.blade.php
│       │   ├── edit.blade.php
│       │   └── show.blade.php
│       └── penyewaan/
│           ├── index.blade.php
│           ├── create.blade.php
│           ├── show.blade.php
│           └── pengembalian.blade.php
└── routes/
    └── web.php
```

---

## 🎯 Alur Workflow

### Alur Penyewaan:
```
1. Admin membuka halaman Penyewaan
2. Klik "Sewa Sepeda Baru"
3. Pilih sepeda (hanya yang tersedia)
4. Isi tanggal penyewaan
5. Harga per hari ditampilkan otomatis
6. Klik "Sewa Sekarang"
7. Status sepeda berubah menjadi "disewa"
8. Record penyewaan dibuat dengan status "sedang_disewa"
```

### Alur Pengembalian:
```
1. Admin membuka halaman Penyewaan
2. Klik "Kembalikan" pada penyewaan aktif
3. Isi tanggal pengembalian
4. Sistem otomatis hitung:
   - Jumlah hari = tanggal_pengembalian - tanggal_penyewaan
   - Total bayar = harga_per_hari × jumlah_hari
5. Preview total bayar tampil otomatis
6. Klik "Kembalikan Sepeda"
7. Status penyewaan berubah "sudah_dikembalikan"
8. Status sepeda berubah kembali "tersedia"
```

---

## 📝 Catatan Penting

1. **Autentikasi**: Semua fitur memerlukan login sebagai admin
2. **Soft Delete**: Jika diperlukan, tambahkan soft delete pada models
3. **Audit Trail**: Pertimbangkan menambahkan log aktivitas
4. **Backup Database**: Lakukan backup berkala terutama sebelum hapus data
5. **Testing**: Test dengan berbagai skenario (hari pecahan, tanggal yang sama, dll)

---

**Terakhir diperbarui:** 31 Desember 2025
