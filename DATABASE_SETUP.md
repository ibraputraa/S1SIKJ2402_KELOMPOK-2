# Setup Database untuk Aplikasi WIBI

## Lokasi Database

Database aplikasi ini disimpan di **MySQL Server XAMPP** Anda:
- **Path fisik:** `/Applications/XAMPP/xamppfiles/var/mysql/`
- **Server:** localhost / 127.0.0.1
- **Port:** 3306 (default)

---

## Langkah Setup Database

### 1. Jalankan XAMPP
Pastikan MySQL di XAMPP sudah running:
- Buka XAMPP Control Panel
- Start Apache
- Start MySQL

### 2. Buat Database Baru
Ada 2 cara:

#### Cara A: Via phpMyAdmin (Recommended)
1. Buka browser: `http://localhost/phpmyadmin`
2. Klik tab **"Databases"** atau **"New"**
3. Masukkan nama database: `wibi_inventory`
4. Pilih Collation: `utf8mb4_unicode_ci`
5. Klik **"Create"**

#### Cara B: Via Terminal/Command Line
```bash
# Masuk ke MySQL
/Applications/XAMPP/xamppfiles/bin/mysql -u root

# Buat database
CREATE DATABASE wibi_inventory CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# Keluar
EXIT;
```

### 3. Konfigurasi File .env

Edit file `.env` di root project Anda dan ubah bagian database:

**UBAH DARI:**
```env
DB_CONNECTION=sqlite
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=laravel
# DB_USERNAME=root
# DB_PASSWORD=
```

**MENJADI:**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=wibi_inventory
DB_USERNAME=root
DB_PASSWORD=
```

**Catatan:**
- `DB_USERNAME` biasanya `root` di XAMPP
- `DB_PASSWORD` biasanya kosong di XAMPP (tidak ada password)
- Jika Anda set password untuk MySQL, isi sesuai password Anda

### 4. Jalankan Migrations
Setelah konfigurasi .env selesai, jalankan perintah berikut di terminal:

```bash
# Masuk ke folder project
cd /Applications/XAMPP/xamppfiles/htdocs/Capstone-WIBI

# Jalankan migrations untuk membuat tabel
php artisan migrate

# Isi database dengan data dummy
php artisan db:seed
```

---

## Struktur Database

Setelah migration berhasil, database akan memiliki tabel-tabel berikut:

### Tabel Utama:
1. **users** - Menyimpan data pengguna/admin
2. **categories** - Menyimpan kategori produk (Makanan, Minuman, Sembako)
3. **products** - Menyimpan data produk inventory
4. **notifications** - Menyimpan notifikasi sistem

### Tabel System Laravel:
- cache
- cache_locks
- jobs
- job_batches
- failed_jobs
- password_reset_tokens
- sessions

---

## Mengakses Database

### Via phpMyAdmin (GUI)
1. Buka: `http://localhost/phpmyadmin`
2. Login dengan username `root` (password kosong atau sesuai setting)
3. Pilih database `wibi_inventory`
4. Anda bisa melihat semua tabel dan data

### Via MySQL Command Line
```bash
# Login ke MySQL
/Applications/XAMPP/xamppfiles/bin/mysql -u root -p wibi_inventory

# Tampilkan semua tabel
SHOW TABLES;

# Contoh query
SELECT * FROM products;
SELECT * FROM categories;
SELECT * FROM users;
```

### Via Laravel Tinker
```bash
php artisan tinker

# Contoh query
>>> App\Models\Product::count();
>>> App\Models\Category::all();
>>> App\Models\User::first();
```

---

## Troubleshooting

### Error: "could not find driver"
**Solusi:** Aktifkan extension PDO MySQL di php.ini
```bash
# Edit php.ini di XAMPP
# Uncomment baris berikut:
extension=pdo_mysql
```

### Error: "Access denied for user"
**Solusi:** 
- Periksa username dan password di .env
- Default XAMPP: username=`root`, password=kosong

### Error: "Unknown database"
**Solusi:** 
- Database belum dibuat
- Ikuti langkah pembuatan database di atas

### Error: "Connection refused"
**Solusi:**
- Pastikan MySQL di XAMPP sudah running
- Cek di XAMPP Control Panel

---

## Reset Database

Jika ingin reset database (hapus semua data dan isi ulang):

```bash
# Hapus semua tabel dan migrasi ulang + seed
php artisan migrate:fresh --seed
```

**⚠️ PERINGATAN:** Perintah ini akan menghapus SEMUA data di database!

---

## Backup Database

### Via phpMyAdmin
1. Buka phpMyAdmin
2. Pilih database `wibi_inventory`
3. Klik tab **"Export"**
4. Pilih format SQL
5. Klik **"Go"** untuk download

### Via Command Line
```bash
/Applications/XAMPP/xamppfiles/bin/mysqldump -u root wibi_inventory > backup.sql
```

---

## Informasi Tambahan

- **Lokasi file .env:** `/Applications/XAMPP/xamppfiles/htdocs/Capstone-WIBI/.env`
- **Lokasi migrations:** `database/migrations/`
- **Lokasi seeders:** `database/seeders/`
- **Lokasi models:** `app/Models/`
