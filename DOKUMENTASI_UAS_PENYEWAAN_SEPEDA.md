# Dokumentasi Proyek UAS

## 1. Identitas Proyek (Cover)

- **Judul Proyek:** Aplikasi Penyewaan Sepeda Online
- **Nama Mahasiswa:** [Nama Anda]
- **Mata Kuliah:** [Nama Mata Kuliah]
- **Dosen Pengampu:** [Nama Dosen]

---

## 2. Deskripsi Singkat Aplikasi

### Gambaran Umum Aplikasi
Aplikasi Penyewaan Sepeda Online adalah sistem berbasis web yang memudahkan pengguna untuk melakukan pemesanan dan penyewaan sepeda secara online. Aplikasi ini menyediakan fitur pencarian sepeda, pemesanan, pengelolaan data sepeda, serta manajemen transaksi penyewaan.

### Masalah yang Diselesaikan
Aplikasi ini membantu mengatasi masalah proses penyewaan sepeda yang sebelumnya dilakukan secara manual, sehingga menjadi lebih efisien, transparan, dan mudah diakses oleh pengguna maupun admin.

### Siapa Pengguna Aplikasi (Admin/User)
- **Admin:** Bertugas mengelola data sepeda, jenis sepeda, transaksi penyewaan, dan pengguna.
- **User:** Dapat melakukan pendaftaran, login, melihat daftar sepeda, melakukan pemesanan, dan melihat riwayat penyewaan.

---

## 3. Fitur Utama

- Registrasi dan login user
- Manajemen data sepeda (CRUD)
- Manajemen jenis sepeda
- Pemesanan dan penyewaan sepeda
- Riwayat transaksi penyewaan
- Dashboard admin dan user
- Hak akses berdasarkan role (admin/user)
- Notifikasi status penyewaan

---

## 4. Struktur Database

### Tabel-tabel Utama:
- **users:** id, name, email, password, role, dll
- **jenis_sepedas:** id, nama_jenis, deskripsi
- **sepedas:** id, nama_sepeda, jenis_sepeda_id, status, harga_sewa, dll
- **penyewaans:** id, user_id, sepeda_id, tanggal_sewa, tanggal_kembali, status, total_biaya

### Relasi:
- User dapat memiliki banyak penyewaan
- Sepeda memiliki satu jenis sepeda
- Penyewaan terkait satu user dan satu sepeda

---

## 5. Teknologi yang Digunakan

- **Backend:** Laravel (PHP)
- **Frontend:** Blade Template, Tailwind CSS
- **Database:** MySQL/MariaDB
- **Package Manager:** Composer, NPM
- **Testing:** Pest, PHPUnit
- **Lain-lain:** Vite, PostCSS

---

## 6. Screenshot Aplikasi, Link Demo Proyek, Link Github

### Screenshot Aplikasi
_(Silakan masukkan screenshot halaman utama, dashboard, form penyewaan, dll)_

### Link Demo Proyek
- [Demo Online](#) _(isi jika ada)_

### Link Github
- [Repository Github](#) _(isi dengan link repo Anda)_

---

Silakan copy-paste ke Word, lalu lengkapi bagian identitas, screenshot, dan link sesuai kebutuhan. Jika ingin file .docx langsung, mohon konfirmasi agar saya buatkan file-nya.