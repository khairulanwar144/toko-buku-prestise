# 📚 Toko Buku Prestise
### Website UMKM – Toko Buku Online (Laravel 11)

> Proyek Individu | SMK Negeri 1 Cirebon | Pengembang Web

---

## 🖼️ Tampilan

| Halaman | Deskripsi |
|---|---|
| **Home** | Carousel, kategori, buku unggulan, statistik |
| **Toko** | Grid produk, filter kategori, pencarian |
| **Detail Produk** | Informasi lengkap, tambah keranjang |
| **Keranjang** | Manajemen item, update qty |
| **Checkout** | Alamat, pengiriman, pembayaran |
| **Invoice** | Cetak/download invoice |
| **Profil** | Edit profil, riwayat transaksi |
| **Admin Dashboard** | Statistik, produk CRUD |
| **Admin Transaksi** | Daftar & detail transaksi |
| **Admin Pelanggan** | Reset password, hapus |

---

## 🚀 Cara Instalasi

### 1. Clone Repository
```bash
git clone https://github.com/username/toko-buku-prestise.git
cd toko-buku-prestise
```

### 2. Install Dependensi
```bash
composer install
```

### 3. Konfigurasi Environment
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Konfigurasi Database
Edit file `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=toko_buku_prestise
DB_USERNAME=root
DB_PASSWORD=
```

Buat database di MySQL:
```sql
CREATE DATABASE toko_buku_prestise;
```

### 5. Jalankan Migrasi & Seeder
```bash
php artisan migrate --seed
```

### 6. Storage Link
```bash
php artisan storage:link
```

### 7. Jalankan Server
```bash
php artisan serve
```

Buka browser: **http://localhost:8000**

---

## 🔑 Akun Demo

| Role | Email | Password |
|---|---|---|
| **Admin** | admin@tokobukuprestise.com | admin123 |
| **Pelanggan** | budi@email.com | pelanggan123 |

---

## 📁 Struktur Proyek

```
toko-buku-prestise/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php      ← Login, register, logout
│   │   │   ├── HomeController.php      ← Halaman utama
│   │   │   ├── AdminController.php     ← Dashboard admin
│   │   │   └── CustomerController.php  ← Toko pelanggan
│   │   └── Middleware/
│   │       └── AdminMiddleware.php     ← Guard admin
│   └── Models/
│       ├── User.php
│       ├── Category.php
│       ├── Product.php
│       ├── Cart.php
│       ├── Transaction.php
│       └── TransactionItem.php
├── database/
│   ├── migrations/                     ← Struktur tabel
│   └── seeders/
│       └── DatabaseSeeder.php          ← Data awal
├── resources/views/
│   ├── layouts/app.blade.php           ← Layout utama
│   ├── auth/                           ← Login & register
│   ├── admin/                          ← Dashboard admin
│   ├── customer/                       ← Halaman pelanggan
│   ├── home.blade.php                  ← Beranda
│   └── invoice.blade.php               ← Cetak invoice
└── routes/web.php                      ← Semua routes
```

---

## 🗃️ Skema Database

| Tabel | Deskripsi |
|---|---|
| `users` | Admin & pelanggan (role-based) |
| `categories` | Kategori buku |
| `products` | Data buku |
| `carts` | Keranjang belanja |
| `transactions` | Header transaksi |
| `transaction_items` | Detail item transaksi |

---

## ✅ Fitur yang Diimplementasikan

- [x] Login & Logout (email/username)
- [x] Registrasi pelanggan
- [x] Role-based access (Admin & Pelanggan)
- [x] Halaman utama dengan carousel otomatis
- [x] Filter produk per kategori
- [x] Pencarian produk
- [x] Detail produk
- [x] Keranjang belanja (CRUD)
- [x] Checkout dengan pilihan pengiriman & pembayaran
- [x] Cetak Invoice (admin & pelanggan)
- [x] Dashboard Admin (statistik, CRUD produk)
- [x] Manajemen transaksi admin (lihat, update status, hapus)
- [x] Manajemen pelanggan (lihat, reset password, hapus)
- [x] Profil pelanggan (edit, ganti password)
- [x] Riwayat transaksi pelanggan
- [x] Upload cover buku
- [x] Manajemen stok otomatis

---

## 🛠️ Teknologi

- **Backend:** Laravel 11 (PHP 8.2)
- **Database:** MySQL
- **Frontend:** Blade Templates, CSS3, JavaScript vanilla
- **Icons:** Font Awesome 6
- **Fonts:** Google Fonts (Playfair Display, DM Sans)

---

## 📬 Pengumpulan

**Deadline:** Jumat, 19 September 2025

**Email:** dwi.putri.handayani@smkn1-cirebon.sch.id
# toko-buku-prestise
