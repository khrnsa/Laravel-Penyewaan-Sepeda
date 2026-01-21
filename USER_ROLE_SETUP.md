# 🔑 User Role Setup - Quick Reference

## ⚡ Langkah Cepat

### 1️⃣ Run Migration
```bash
php artisan migrate
```

### 2️⃣ Buat User Admin
```bash
php artisan tinker
```

Paste ini:
```php
\App\Models\User::create([
    'name' => 'Admin Dashboard',
    'email' => 'admin@penyewaan.local',
    'password' => bcrypt('admin123'),
    'role' => 'admin',
    'email_verified_at' => now(),
]);
```

### 3️⃣ Buat User Biasa
```php
\App\Models\User::create([
    'name' => 'John Doe',
    'email' => 'john@example.com',
    'password' => bcrypt('user123'),
    'role' => 'user',
    'email_verified_at' => now(),
]);

exit
```

### 4️⃣ Login & Test
```
Buka: http://localhost:8000/login

Coba Admin:
- Email: admin@penyewaan.local
- Password: admin123
✓ Bisa akses: /jenis-sepeda, /sepeda, /penyewaan

Coba User Biasa:
- Email: john@example.com
- Password: user123
✗ Tidak bisa akses: /jenis-sepeda, /sepeda, /penyewaan
✓ Bisa akses: /my-rentals (jika ingin buat)
```

---

## 📋 User Credentials

### Admin (Full Access)
```
Email:    admin@penyewaan.local
Password: admin123
Role:     admin
Access:   Semua fitur sistem penyewaan
```

### Regular User
```
Email:    john@example.com
Password: user123
Role:     user
Access:   Limited features
```

---

## 🔍 Verifikasi

### Check Users yang Sudah Dibuat
```bash
php artisan tinker

>>> \App\Models\User::all()
```

**Output Expected:**
```
[
  {
    "id": 1,
    "name": "Admin Dashboard",
    "email": "admin@penyewaan.local",
    "role": "admin",
    ...
  },
  {
    "id": 2,
    "name": "John Doe",
    "email": "john@example.com",
    "role": "user",
    ...
  }
]
```

---

## 🛡️ Role-Based Access

### Admin Dapat Akses
- ✅ `/jenis-sepeda` - Manage jenis sepeda
- ✅ `/sepeda` - Manage sepeda
- ✅ `/penyewaan` - Manage penyewaan
- ✅ `/dashboard` - Dashboard
- ✅ `/profile` - Edit profile

### User Biasa Dapat Akses
- ✅ `/dashboard` - Dashboard
- ✅ `/profile` - Edit profile
- ✅ `/my-rentals` - Lihat penyewaan mereka
- ❌ `/jenis-sepeda` - **BLOCKED**
- ❌ `/sepeda` - **BLOCKED**
- ❌ `/penyewaan` - **BLOCKED**

---

## 🚀 Testing Admin Access

```
1. Login sebagai admin@penyewaan.local
2. Buka: http://localhost:8000/jenis-sepeda
   ✓ Expected: Bisa akses, tampil list jenis sepeda
3. Buka: http://localhost:8000/sepeda
   ✓ Expected: Bisa akses, tampil list sepeda
4. Buka: http://localhost:8000/penyewaan
   ✓ Expected: Bisa akses, tampil list penyewaan
```

---

## 🚀 Testing User Access (Restricted)

```
1. Login sebagai john@example.com
2. Buka: http://localhost:8000/jenis-sepeda
   ✗ Expected: Redirect ke /dashboard + error message
           Message: "Anda tidak memiliki akses ke halaman ini..."
3. Buka: http://localhost:8000/sepeda
   ✗ Expected: Redirect + error message
4. Buka: http://localhost:8000/penyewaan
   ✗ Expected: Redirect + error message
```

---

## 📊 Database Structure

```sql
-- Users table sekarang punya role column
SELECT id, name, email, role FROM users;

+----+------------------+-------------------------+-------+
| id | name             | email                   | role  |
+----+------------------+-------------------------+-------+
| 1  | Admin Dashboard  | admin@penyewaan.local   | admin |
| 2  | John Doe         | john@example.com        | user  |
+----+------------------+-------------------------+-------+
```

---

## 🔄 Mengubah Role User

Jika ingin upgrade user menjadi admin:

```bash
php artisan tinker

>>> $user = \App\Models\User::find(2);  // John
>>> $user->update(['role' => 'admin']);
>>> exit
```

Sekarang John bisa akses semua fitur admin.

---

## 🔐 Security Best Practices

1. **Password Strength**: Gunakan password yang kuat
2. **Email Verification**: Verifikasi email sebelum login
3. **Role Assignment**: Assign role dengan hati-hati
4. **Audit Log**: Monitor siapa login kapan
5. **Session Timeout**: Logout otomatis setelah idle

---

## ✅ Checklist Setup

- [ ] Run migration: `php artisan migrate`
- [ ] Buat admin user
- [ ] Buat user biasa
- [ ] Test admin login
- [ ] Test user login
- [ ] Test access control
- [ ] Check error messages
- [ ] Verify database

---

## 📞 Troubleshooting

### Problem: Column 'role' not found
**Solusi:** Run migration
```bash
php artisan migrate
```

### Problem: Cannot create user
**Solusi:** Check email uniqueness
```bash
php artisan tinker
>>> \App\Models\User::where('email', 'admin@penyewaan.local')->first()
```

### Problem: Cannot login
**Solusi:** Check credentials
```bash
>>> \App\Models\User::find(1)  # Check if user exists
```

---

**Status:** ✅ Ready to Use
**Dibuat:** 31 Desember 2025
