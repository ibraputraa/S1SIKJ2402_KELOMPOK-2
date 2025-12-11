# Setup Aplikasi Inventory Management WIBI

## Cara Menjalankan Aplikasi

### 1. Setup Database
Pastikan XAMPP sudah running (Apache & MySQL). Kemudian buat database baru:
```bash
# Buka phpmyadmin di browser: http://localhost/phpmyadmin
# Buat database baru dengan nama: wibi_inventory
```

### 2. Konfigurasi .env
Edit file `.env` dan sesuaikan konfigurasi database:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=wibi_inventory
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Install Dependencies
```bash
composer install
```

### 4. Generate Application Key
```bash
php artisan key:generate
```

### 5. Jalankan Migrations
```bash
php artisan migrate
```

### 6. Jalankan Seeders (Data Dummy)
```bash
php artisan db:seed
```

### 7. Jalankan Development Server
```bash
php artisan serve
```

Aplikasi akan berjalan di: **http://localhost:8000**

---

## Login Credentials
Setelah menjalankan seeder, gunakan akun berikut untuk login:

- **Email:** admin@wibi.com
- **Password:** password

---

## Fitur Aplikasi

### 1. **Authentication**
   - Login
   - Register
   - Logout

### 2. **Dashboard**
   - Total produk
   - Jumlah stok rendah
   - Total kategori
   - Chart produk per kategori
   - Chart stok produk terendah

### 3. **Notifikasi**
   - Daftar notifikasi
   - Tandai sebagai dibaca
   - Notifikasi stok rendah

### 4. **Manajemen Produk**
   - Lihat semua produk
   - Filter berdasarkan kategori:
     - Makanan
     - Minuman
     - Sembako
   - Tambah produk baru
   - Edit produk
   - Hapus produk
   - Status stok (Normal/Stok Rendah)

### 5. **Kategori Produk**
   - Makanan
   - Minuman
   - Sembako

---

## Struktur Database

### Tables:
1. **users** - Data pengguna
2. **categories** - Kategori produk (Makanan, Minuman, Sembako)
3. **products** - Data produk
4. **notifications** - Notifikasi sistem

---

## Teknologi yang Digunakan

- **Backend:** Laravel 12
- **Frontend:** Blade Templates + Tailwind CSS
- **Charts:** Chart.js
- **Database:** MySQL
- **Server:** PHP 8.2+

---

## Reset Database (Optional)

Jika ingin reset database dan jalankan ulang seeder:
```bash
php artisan migrate:fresh --seed
```

**Peringatan:** Perintah ini akan menghapus semua data di database!

---

## Troubleshooting

### Error: "The stream or file could not be opened"
```bash
chmod -R 775 storage bootstrap/cache
```

### Error: "No application encryption key"
```bash
php artisan key:generate
```

### Error: Connection refused
Pastikan XAMPP MySQL sudah running dan konfigurasi `.env` sudah benar.

---

## Catatan Penting

- Pastikan PHP version minimal 8.2
- Pastikan composer sudah terinstall
- Pastikan XAMPP (MySQL) sedang berjalan
- Aplikasi menggunakan gradient background sesuai design mockup

---

## Support

Untuk pertanyaan atau masalah, silakan hubungi developer.
