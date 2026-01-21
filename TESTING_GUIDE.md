# 🧪 TESTING GUIDE - Sistem Penyewaan Sepeda

## 📋 Table of Contents
1. [Manual Testing](#manual-testing)
2. [Test Scenarios](#test-scenarios)
3. [Edge Cases](#edge-cases)
4. [Performance Testing](#performance-testing)

---

## Manual Testing

### Prerequisites
- Server running: `php artisan serve`
- Database migrated: `php artisan migrate`
- Browser: Chrome/Firefox/Safari (modern)

### 1️⃣ Authentication Testing

**Test Case 1: Register New Account**
```
1. Go to: /register
2. Fill form:
   - Name: Test Admin
   - Email: test@example.com
   - Password: password123
   - Confirm: password123
3. Click: Register
✓ Expected: Email verification sent
✓ Check: /email/verify page appears
✓ Check: Email sent (check Laravel logs/test mailbox)
```

**Test Case 2: Verify Email**
```
1. Click verify link in email
✓ Expected: Email verified
✓ Expected: Redirect to /dashboard
```

**Test Case 3: Login**
```
1. Go to: /login
2. Fill form:
   - Email: test@example.com
   - Password: password123
3. Click: Sign In
✓ Expected: Redirect to /dashboard
✓ Expected: User logged in
```

**Test Case 4: Logout**
```
1. Click profile icon (top right)
2. Click: Logout
✓ Expected: Redirect to /login
✓ Expected: Session cleared
```

---

## Test Scenarios

### 2️⃣ Jenis Sepeda CRUD Testing

**Test Case 1: Create Jenis Sepeda**
```
1. Login → Dashboard
2. Click: "Kelola" (Jenis Sepeda card)
3. Click: "Tambah Jenis Sepeda"
4. Fill form:
   - Nama: Sepeda Gunung
   - Deskripsi: Cocok untuk medan berat
   - Harga per Hari: 50000
5. Click: Simpan
✓ Expected: Success message
✓ Expected: New item in list
✓ Expected: DB: jenis_sepedas insert
```

**Test Case 2: Edit Jenis Sepeda**
```
1. From list, click: Edit
2. Change: Nama → Sepeda Gunung Pro
3. Change: Harga per Hari → 75000
4. Click: Update
✓ Expected: Success message
✓ Expected: List updated
✓ Expected: DB: jenis_sepedas update
```

**Test Case 3: Delete Jenis Sepeda (Success)**
```
1. Create jenis sepeda tanpa unit
2. Click: Delete → Confirm
✓ Expected: Success message
✓ Expected: Item removed from list
✓ Expected: DB: jenis_sepedas deleted
```

**Test Case 4: Delete Jenis Sepeda (Prevent)**
```
1. Create jenis sepeda dengan unit
2. Click: Delete → Confirm
✓ Expected: Error message
✓ Expected: Item NOT deleted
✓ Expected: DB: no change
```

**Test Case 5: Validation Testing**
```
Nama field:
- Leave empty → Error: "required"
- Enter duplicate → Error: "unique"
- Enter <255 chars → OK

Harga field:
- Leave empty → Error: "required"
- Enter text → Error: "numeric"
- Enter negative → Error: "min"
- Enter 50000 → OK
```

---

### 3️⃣ Sepeda CRUD Testing

**Test Case 1: Create Sepeda**
```
1. Go to: /sepeda
2. Click: "Tambah Sepeda"
3. Fill form:
   - Nomor Seri: BIKE001
   - Jenis Sepeda: Sepeda Gunung
   - Status: tersedia
4. Click: Simpan
✓ Expected: Success message
✓ Expected: New item in list
✓ Expected: Status badge: green "Tersedia"
✓ Expected: DB: sepedas insert
```

**Test Case 2: Edit Sepeda Status**
```
1. Click: Edit
2. Change: Status → disewa
3. Click: Update
✓ Expected: Success message
✓ Expected: Status badge updated: red "Disewa"
✓ Expected: DB: sepedas status updated
```

**Test Case 3: Delete Sepeda (Success)**
```
1. Create sepeda dengan status tersedia
2. Click: Delete → Confirm
✓ Expected: Success message
✓ Expected: Item deleted
✓ Expected: DB: deleted
```

**Test Case 4: Delete Sepeda (Prevent)**
```
1. Create sepeda & sewa
2. Try delete
✓ Expected: Error message
✓ Expected: NOT deleted
✓ Expected: Show reason
```

**Test Case 5: Validation Testing**
```
Nomor Seri:
- Leave empty → Error: "required"
- Enter duplicate → Error: "unique"

Jenis Sepeda:
- Leave empty → Error: "required"
- Select valid → OK

Status:
- Leave empty → Error: "required"
- Select valid → OK
```

---

### 4️⃣ Penyewaan (Rental) Testing

**Test Case 1: Create Penyewaan**
```
Prerequisite: Ada sepeda dengan status "tersedia"

1. Go to: /penyewaan
2. Click: "Sewa Sepeda Baru"
3. Dropdown Sepeda:
   ✓ Only tersedia sepedas shown
   ✓ Display: nomor_seri, jenis, harga/hari
4. Fill form:
   - Sepeda: BIKE001 (Rp 50000/hari)
   - Tanggal: 2025-12-31 10:00
5. Harga otomatis muncul: Rp 50000
6. Click: "Sewa Sekarang"
✓ Expected: Success message
✓ Expected: New item in penyewaan list
✓ Expected: Status: "Sedang Disewa"
✓ Expected: DB penyewaans insert
✓ Expected: DB sepedas status → disewa
```

**Test Case 2: Prevent Double Penyewaan**
```
1. Already rented sepeda: BIKE001
2. Try sewa again
✓ Expected: BIKE001 NOT in dropdown
✓ Expected: Dropdown only show tersedia
```

**Test Case 3: Pengembalian (Return) - Same Day**
```
Prerequisite: Penyewaan aktif

1. Go to: /penyewaan
2. Click: "Kembalikan" (on active rental)
3. Fill: Tanggal Pengembalian: 2025-12-31 16:00 (same day)
4. Preview:
   ✓ Jumlah hari: 1 hari (minimum)
   ✓ Total Bayar: Rp 50000 (live update)
5. Click: "Kembalikan Sepeda"
✓ Expected: Success message + "Total: Rp 50000"
✓ Expected: Penyewaan status → "Sudah Dikembalikan"
✓ Expected: Sepeda status → "Tersedia"
✓ Expected: DB penyewaans updated
✓ Expected: DB sepedas status updated
```

**Test Case 4: Pengembalian - Multiple Days**
```
Prerequisite: Penyewaan aktif
- Sewa: 1 Jan 10:00
- Harga: Rp 50000/hari

1. Click: "Kembalikan"
2. Fill: Tanggal Pengembalian: 4 Jan 10:00 (3 hari kemudian)
3. Preview:
   ✓ Jumlah hari: 3 hari
   ✓ Total Bayar: Rp 150000 (otomatis hitung)
4. Click: "Kembalikan Sepeda"
✓ Expected: Success message + "Total: Rp 150000"
✓ Expected: DB: jumlah_hari = 3
✓ Expected: DB: total_bayar = 150000
```

**Test Case 5: Pengembalian - Validation**
```
1. Click: "Kembalikan"
2. Fill: Tanggal < Tanggal Sewa
✓ Expected: Error message
✓ Expected: Form not submitted
```

---

### 5️⃣ Dashboard Testing

**Test Case 1: Statistics Accuracy**
```
1. Go to: /dashboard
2. Check cards:
   - Jenis Sepeda: count from DB ✓
   - Total Sepeda: count from DB ✓
   - Tersedia: count where status = tersedia ✓
   - Disewa: count where status = disewa ✓
3. After action, refresh:
   ✓ Numbers update correctly
```

**Test Case 2: Quick Menu Buttons**
```
1. Click each menu button:
   - Jenis Sepeda → /jenis-sepeda
   - Sepeda → /sepeda
   - Penyewaan → /penyewaan
✓ Expected: Correct navigation
```

---

## Edge Cases

### 6️⃣ Validation Edge Cases

**Test Case 1: Numeric Limits**
```
Harga:
- 0 → Error or OK? (check requirement)
- 99999999.99 → OK
- -100 → Error (must be >= 0)
```

**Test Case 2: String Length**
```
Nama:
- 255 chars → OK
- 256+ chars → Error (max 255)
- Empty string → Error (required)
```

**Test Case 3: Date Boundaries**
```
Tanggal Penyewaan:
- Past date → Error (must >= today)
- Today → OK
- Future → OK

Tanggal Pengembalian:
- Before sewa → Error
- Same as sewa → OK (= 1 hari)
- After sewa → OK
```

---

### 7️⃣ Concurrency Testing

**Test Case 1: Simultaneous Rental**
```
1. User A: Open /penyewaan/create
2. User B: Open /penyewaan/create
3. User A: Select BIKE001, Sewa
4. User B: Try select BIKE001
✓ Expected: BIKE001 NOT available for User B
✓ Expected: Dropdown refresh shows only tersedia
```

---

## Performance Testing

### 8️⃣ Load Testing

**Test Case 1: Large Dataset**
```
1. Seed 1000 jenis sepeda
2. Seed 5000 unit sepeda
3. Seed 10000 penyewaan
4. Go to: /penyewaan
5. Check pagination
✓ Expected: Page load < 2 seconds
✓ Expected: Pagination works
✓ Expected: No SQL errors
```

**Test Case 2: Query Optimization**
```
Run: php artisan tinker
>>> Penyewaan::with('user', 'sepeda.jenisSepeda')->limit(10)->get()
✓ Check SQL queries (should use eager loading)
✓ Expected: < 3 queries
```

---

## Automation Testing (Optional)

### 9️⃣ Pest/PHPUnit Tests

**Feature Test Example:**
```php
// tests/Feature/PenyewaanTest.php
public function test_can_create_penyewaan()
{
    $user = User::factory()->create();
    $sepeda = Sepeda::factory()->create(['status' => 'tersedia']);
    
    $response = $this->actingAs($user)
        ->post('/penyewaan', [
            'sepeda_id' => $sepeda->id,
            'tanggal_penyewaan' => now()->addDay(),
        ]);
    
    $this->assertDatabaseHas('penyewaans', [
        'sepeda_id' => $sepeda->id,
    ]);
    
    $this->assertEquals('disewa', $sepeda->fresh()->status);
}
```

---

## 🔍 Common Issues & Solutions

### Issue 1: Migrations not running
```
Solution:
$ php artisan migrate:refresh
$ php artisan migrate
```

### Issue 2: Sepeda not showing in dropdown
```
Check:
- Sepeda exists in database
- Status = 'tersedia'
- Jenis Sepeda exists
```

### Issue 3: Total bayar not calculating
```
Check:
- JavaScript loaded (check console)
- Date inputs valid
- Math calculation logic
```

### Issue 4: Status not updating
```
Check:
- Model update() called
- Database transaction committed
- Foreign keys correct
```

---

## ✅ Testing Checklist

- [ ] Authentication works (login/register/logout)
- [ ] All CRUD operations work
- [ ] Validations trigger correctly
- [ ] Error messages display
- [ ] Success messages display
- [ ] Status updates correctly
- [ ] Calculations accurate
- [ ] Database records saved
- [ ] Pagination works
- [ ] UI responsive (mobile/desktop)
- [ ] Dark mode works
- [ ] Dropdown filters correct
- [ ] Delete confirmations work
- [ ] Navigation links work
- [ ] Performance acceptable

---

## 📊 Test Coverage Goals

Target: 80%+ coverage
- Models: 100% (simple models)
- Controllers: 85%
- Routes: 100%

---

## 🎯 Sign-off Checklist

- [ ] All test scenarios passed
- [ ] No console errors
- [ ] No database errors
- [ ] Performance acceptable
- [ ] Ready for production

---

**Last Updated:** 31 Desember 2025

For more testing strategies, see: CONTOH_IMPLEMENTASI.md (Testing section)
