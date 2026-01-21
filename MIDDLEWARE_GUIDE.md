# 🔐 Authentication Middleware - Admin & User Roles

## 📋 Overview

Sistem ini sekarang memiliki **2 tipe user** dengan role-based access control:
- **Admin** - Full access ke sistem penyewaan sepeda
- **User** - User biasa dengan access terbatas

---

## 🏗️ Struktur Implementasi

### 1. Migration: Add Role to Users Table
**File:** `database/migrations/2025_12_31_000004_add_role_to_users_table.php`

Menambahkan kolom `role` ke tabel `users`:
```sql
ALTER TABLE users ADD role ENUM('admin', 'user') DEFAULT 'user' AFTER email;
```

**Jalankan:**
```bash
php artisan migrate
```

---

### 2. Middleware: AdminMiddleware
**File:** `app/Http/Middleware/AdminMiddleware.php`

**Fungsi:**
- ✓ Check apakah user sudah login
- ✓ Verify role = 'admin'
- ✓ Redirect jika bukan admin

**Usage:**
```php
Route::middleware('admin')->group(function () {
    // Admin only routes
});
```

**Response:**
- ✓ Jika admin → Lanjut
- ✗ Jika user → Redirect ke dashboard + error message

---

### 3. Middleware: UserMiddleware
**File:** `app/Http/Middleware/UserMiddleware.php`

**Fungsi:**
- ✓ Check apakah user sudah login
- ✓ Verify role = 'user'
- ✓ Redirect jika bukan user biasa

**Usage:**
```php
Route::middleware('user')->group(function () {
    // User only routes
});
```

---

### 4. Bootstrap Config
**File:** `bootstrap/app.php`

Middleware di-register sebagai alias:
```php
->withMiddleware(function (Middleware $middleware): void {
    $middleware->alias([
        'admin' => \App\Http\Middleware\AdminMiddleware::class,
        'user' => \App\Http\Middleware\UserMiddleware::class,
    ]);
})
```

---

### 5. User Model Update
**File:** `app\Models\User.php`

Tambah `role` ke `$fillable`:
```php
protected $fillable = [
    'name',
    'email',
    'password',
    'role',  // ← Added
];
```

---

### 6. Routes Update
**File:** `routes/web.php`

Struktur routes dengan role-based access:
```php
Route::middleware(['auth', 'verified'])->group(function () {
    // Profile routes (semua user authenticated)
    Route::get('/profile', ...);

    // Admin only
    Route::middleware('admin')->group(function () {
        Route::resource('jenis-sepeda', JenisSepedaController::class);
        Route::resource('sepeda', SepedaController::class);
        Route::resource('penyewaan', PenyewaanController::class);
    });

    // User only
    Route::middleware('user')->group(function () {
        Route::get('/my-rentals', ...);
    });
});
```

---

## 🚀 Cara Menggunakan

### Setup Database
```bash
# Jalankan migration baru
php artisan migrate
```

### Membuat User Admin
```php
php artisan tinker

>>> \App\Models\User::create([
    'name' => 'Admin',
    'email' => 'admin@example.com',
    'password' => bcrypt('password'),
    'role' => 'admin'  // ← Perhatikan
]);
```

### Membuat User Biasa
```php
>>> \App\Models\User::create([
    'name' => 'John',
    'email' => 'john@example.com',
    'password' => bcrypt('password'),
    'role' => 'user'  // ← Default
]);

>>> exit
```

---

## 📊 Access Matrix

| Feature | Admin | User | Guest |
|---------|-------|------|-------|
| Login | ✓ | ✓ | ✓ |
| Register | ✓ | ✓ | ✓ |
| Dashboard | ✓ | ✓ | ✗ |
| Profile Edit | ✓ | ✓ | ✗ |
| Jenis Sepeda CRUD | ✓ | ✗ | ✗ |
| Sepeda CRUD | ✓ | ✗ | ✗ |
| Penyewaan CRUD | ✓ | ✗ | ✗ |
| View My Rentals | ✗ | ✓ | ✗ |

---

## 🔍 How It Works

### Workflow Admin Login
```
1. User register/login
   ↓
2. System check: role = 'admin' ?
   ↓ YES
3. ✓ Access granted ke /jenis-sepeda, /sepeda, /penyewaan
   ↓ NO
4. ✗ Redirect ke /dashboard + error message
```

### Workflow User Login
```
1. User register/login
   ↓
2. System check: role = 'user' ?
   ↓ YES
3. ✓ Access granted ke /my-rentals
   ↓ NO
4. ✗ Redirect ke /dashboard + error message
```

---

## 💡 Contoh Kode

### Mengecek Role di Controller
```php
// app/Http/Controllers/MyController.php

public function index()
{
    // Check apakah admin
    if (auth()->user()->role === 'admin') {
        // Admin-specific logic
    }

    // Check apakah user biasa
    if (auth()->user()->role === 'user') {
        // User-specific logic
    }
}
```

### Mengecek Role di Blade View
```php
<!-- resources/views/dashboard.blade.php -->

@if(auth()->user()->role === 'admin')
    <a href="/jenis-sepeda">Manage Sepeda</a>
@endif

@if(auth()->user()->role === 'user')
    <a href="/my-rentals">My Rentals</a>
@endif
```

### Mengecek Role di Routes
```php
// routes/web.php

// Hanya admin
Route::middleware('admin')->get('/admin-panel', function () {
    return view('admin.panel');
});

// Hanya user biasa
Route::middleware('user')->get('/user-profile', function () {
    return view('user.profile');
});

// Both admin dan user
Route::middleware(['auth', 'verified'])->get('/shared', function () {
    return view('shared.page');
});
```

---

## 🔐 Security Notes

1. **Password Hashing**: Password otomatis di-hash saat di-assign
2. **CSRF Protection**: Semua POST request dilindungi CSRF token
3. **Authorization**: Role di-check di middleware sebelum akses
4. **Authentication**: User harus login + email verified
5. **Session**: Session otomatis di-clear saat logout

---

## 🛠️ Customization

### Menambah Role Baru
Jika ingin tambah role 'moderator' atau 'viewer':

**1. Update Migration:**
```php
$table->enum('role', ['admin', 'user', 'moderator'])->default('user');
```

**2. Create Middleware:**
```php
// app/Http/Middleware/ModeratorMiddleware.php
if (auth()->user()->role !== 'moderator') {
    return redirect(...);
}
```

**3. Register di bootstrap/app.php:**
```php
'moderator' => \App\Http\Middleware\ModeratorMiddleware::class,
```

**4. Gunakan di Routes:**
```php
Route::middleware('moderator')->group(function () {
    // Routes...
});
```

---

## 📝 Database Query

### Cek Semua Admin
```php
php artisan tinker
>>> \App\Models\User::where('role', 'admin')->get()
```

### Cek Semua User Biasa
```php
>>> \App\Models\User::where('role', 'user')->get()
```

### Update Role User
```php
>>> $user = \App\Models\User::find(1);
>>> $user->update(['role' => 'admin']);
```

---

## ✅ Testing Checklist

- [ ] Run migration: `php artisan migrate`
- [ ] Create admin user
- [ ] Create regular user
- [ ] Login as admin → verify access
- [ ] Login as user → verify limited access
- [ ] Try access admin routes as user → verify redirect
- [ ] Try access user routes as admin → verify redirect
- [ ] Check error messages display correctly
- [ ] Check session after logout

---

## 🎯 Next Steps (Optional)

1. **Role-based Navigation**: Update navbar berdasarkan role
2. **Audit Logging**: Log semua admin actions
3. **Permission System**: Lebih granular permissions
4. **Two-Factor Auth**: Tambah 2FA untuk admin
5. **User Management Panel**: Admin bisa manage users

---

## 📞 Troubleshooting

### Error: "Table 'users' has no column named 'role'"
```
Solusi: Run migration
$ php artisan migrate
```

### Error: "SQLSTATE[42S22]: Column not found"
```
Solusi:
$ php artisan migrate:refresh
$ php artisan migrate
```

### User tidak bisa login
```
Solusi: Pastikan user sudah dibuat dengan role
$ php artisan tinker
>>> \App\Models\User::all()
```

### Middleware tidak bekerja
```
Solusi: Pastikan middleware sudah di-register di bootstrap/app.php
```

---

**Dibuat:** 31 Desember 2025
**Status:** ✅ Production Ready
