# Fix untuk Pagination dan Image Upload

## Masalah yang Diperbaiki

### 1. **Pagination Arrows Terlalu Besar (« Previous Next »)**

- **Masalah**: Tanda `<` dan `>` di pagination footer terlihat terlalu besar
- **Solusi**: Menambahkan CSS custom untuk styling pagination
  - Font size diperkecil menjadi 12px
  - Padding dikurangi menjadi 5px 8px
  - Spacing antar tombol dikurangi menjadi 6px
  - Styling tombol active dan hover ditambahkan

### 2. **Image Cover Produk Tidak Muncul**

- **Masalah**: Ketika upload gambar cover, gambar tidak menampil di admin dashboard dan product pages
- **Solusi**:
  - Mengubah path dari `asset('storage/'.$path)` ke `url('storage/'.$path)`
  - Menambahkan fallback image dengan `onerror` handler
  - Membuat script setup untuk symlink storage ke public folder

## File yang Dimodifikasi

### 1. **resources/views/admin/dashboard.blade.php**

- Menambahkan CSS pagination styling (baris 147-151)
- Memperbaiki image path untuk cover preview di admin (baris 286-292)

### 2. **resources/views/layouts/app.blade.php**

- Menambahkan CSS pagination styling untuk tampilan customer (baris 240-243)

### 3. **resources/views/customer/index.blade.php**

- Memperbaiki image path dengan error handler (baris 160-162)

### 4. **resources/views/customer/product-detail.blade.php**

- Memperbaiki image path dengan fallback ke placeholder (baris 91-101)

### 5. **resources/views/customer/cart.blade.php**

- Memperbaiki image path dengan error handler di cart items (baris 76-82)

### 6. **setup-storage-link.php** (File Baru)

- Script untuk membuat symlink storage ke public folder
- Mendukung Windows (menggunakan mklink /D) dan Linux/Mac (symlink)

## Cara Setup

### Option 1: Manual Setup di Local (Windows)

```bash
# Jalankan script setup untuk membuat symlink
php setup-storage-link.php
```

### Option 2: Menggunakan Artisan Command (Jika Ada)

```bash
# Jika project sudah memiliki symlink yang benar
php artisan storage:link
```

### Option 3: Manual di Windows (Command Prompt Admin)

```batch
# Buka Command Prompt sebagai Administrator, lalu jalankan:
mklink /D "public\storage" "storage\app\public"
```

## Verifikasi

Setelah melakukan setup, pastikan:

1. ✅ Folder `public/storage` ada dan link ke `storage/app/public`
2. ✅ Folder `storage/app/public/covers` sudah ada
3. ✅ Tombol pagination di admin dan customer terlihat lebih kecil
4. ✅ Upload gambar cover → gambar tampil di dashboard admin
5. ✅ Browse produk → cover image tampil di customer page

## Catatan Teknis

- **Image Storage Path**: `storage/app/public/covers/[filename]`
- **Public URL**: `storage/covers/[filename]`
- **Error Handling**: Jika gambar gagal load, otomatis menampilkan placeholder icon 📖
- **Fallback Gradient**: Setiap buku punya background color gradient yang berbeda berdasarkan ID

## Testing

Coba test:

1. Upload produk baru dengan gambar cover → lihat di dashboard admin
2. Buka halaman toko → lihat cover images produk
3. Buka detail produk → lihat cover besar
4. Tambahkan ke keranjang → lihat thumbnail di cart
5. Navigasi pagination → lihat tombol lebih kecil
