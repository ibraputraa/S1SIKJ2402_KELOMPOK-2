# Sistem Role User - Warung Pakpahan

## 📋 Daftar User

Aplikasi sekarang memiliki 2 jenis user dengan hak akses berbeda:

### 1. **Admin**
- **Email:** admin@wibi.com
- **Password:** password
- **Hak Akses:**
  - ✅ Lihat semua produk
  - ✅ Tambah produk baru
  - ✅ Edit produk
  - ✅ Hapus produk
  - ✅ Lihat dashboard
  - ✅ Lihat notifikasi

### 2. **Karyawan**
- **Email:** karyawan@wibi.com
- **Password:** password
- **Hak Akses:**
  - ✅ Lihat semua produk
  - ❌ Tidak bisa tambah produk
  - ❌ Tidak bisa edit produk
  - ❌ Tidak bisa hapus produk
  - ✅ Lihat dashboard
  - ✅ Lihat notifikasi

---

## 🔐 Cara Login

### Login sebagai Admin:
1. Buka: http://127.0.0.1:8000/login
2. Email: `admin@wibi.com`
3. Password: `password`
4. Klik Login

### Login sebagai Karyawan:
1. Buka: http://127.0.0.1:8000/login
2. Email: `karyawan@wibi.com`
3. Password: `password`
4. Klik Login

---

## 🎨 Perbedaan Tampilan

### Tampilan Admin:
- ✅ Tombol **"Tambah Produk"** terlihat di halaman stok produk
- ✅ Kolom **"Action"** dengan icon Edit dan Hapus terlihat di tabel

### Tampilan Karyawan:
- ❌ Tombol **"Tambah Produk"** TIDAK terlihat
- ❌ Kolom **"Action"** TIDAK terlihat di tabel
- ✅ Hanya bisa melihat data produk (read-only)

---

## 🛠️ Perubahan yang Dilakukan

### 1. **Database**
- Menambahkan kolom `role` di tabel `users`
- Default role: `karyawan`
- Pilihan role: `admin` atau `karyawan`

### 2. **User Model**
- Menambahkan `role` ke `$fillable`

### 3. **Views**
- Halaman stok produk: Tombol "Tambah Produk" hanya muncul untuk admin
- Tabel produk: Kolom "Action" (Edit/Hapus) hanya muncul untuk admin
- Header: Menampilkan nama user dan role

### 4. **Routes**
- Semua route tetap sama
- Pembatasan akses dilakukan di level view (blade templates)

---

## 📝 Cara Membuat User Baru

### Via Tinker:
```bash
php artisan tinker
```

Kemudian jalankan:
```php
// Membuat admin baru
App\Models\User::create([
    'name' => 'Admin Baru',
    'email' => 'admin2@wibi.com',
    'password' => bcrypt('password'),
    'role' => 'admin'
]);

// Membuat karyawan baru
App\Models\User::create([
    'name' => 'Karyawan Baru',
    'email' => 'karyawan2@wibi.com',
    'password' => bcrypt('password'),
    'role' => 'karyawan'
]);
```

### Via Register (Otomatis jadi Karyawan):
- User yang register akan otomatis menjadi **karyawan**
- Untuk menjadi admin, perlu diubah manual oleh admin lain

---

## 🔒 Keamanan

- Role disimpan di database
- Validasi role dilakukan di blade templates dengan `@if(auth()->user()->role === 'admin')`
- Untuk keamanan lebih lanjut, bisa ditambahkan middleware untuk protect routes

---

## 🧪 Testing

### Test sebagai Admin:
1. Login dengan `admin@wibi.com`
2. Buka halaman Stok Produk
3. Pastikan tombol "Tambah Produk" muncul
4. Pastikan kolom "Action" dengan icon edit/hapus muncul
5. Coba tambah produk baru
6. Coba edit produk
7. Coba hapus produk

### Test sebagai Karyawan:
1. Logout dari admin
2. Login dengan `karyawan@wibi.com`
3. Buka halaman Stok Produk
4. Pastikan tombol "Tambah Produk" TIDAK muncul
5. Pastikan kolom "Action" TIDAK muncul
6. Pastikan hanya bisa melihat data produk

---

## ⚠️ Catatan Penting

1. **Password Default:** Semua user menggunakan password `password` - ganti di production
2. **Role Validation:** Saat ini validasi hanya di view layer - pertimbangkan tambahkan middleware untuk keamanan lebih baik
3. **Database Backup:** Sebelum migrasi, backup database Anda
4. **Existing Users:** User yang sudah ada akan otomatis mendapat role `karyawan` (default)

---

## 🔄 Rollback (Jika Diperlukan)

Jika ingin menghapus sistem role:

```bash
php artisan migrate:rollback
```

Ini akan menghapus kolom `role` dari tabel users.
