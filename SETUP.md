# Toko Buku Prestise - Setup Guide

## Quick Setup (Recommended)

Run these commands in order:

```bash
# 1. Setup all directories and files
php final-setup.php

# 2. Run database migrations and seeders
php artisan migrate --seed

# 3. Start the development server
php artisan serve
```

The application will be available at: **http://localhost:8000**

---

## Manual Setup (If Quick Setup Fails)

### Step 1: Create Directories

```bash
# Option A: Using PHP script
php setup-dirs.php

# Option B: Manual commands (Linux/Mac)
mkdir -p bootstrap/cache
mkdir -p storage/{app/public,framework/{cache/data,sessions,views},logs}
mkdir -p public tests/{Feature,Unit}
```

### Step 2: Create Public Files

- The `public/index.php` and `public/.htaccess` files will be created automatically by `final-setup.php`

### Step 3: Environment Setup

```bash
# Copy environment file (should already be done)
cp .env.example .env

# Generate app key (should already be done)
php artisan key:generate
```

### Step 4: Database Setup

Make sure your `.env` file has correct database credentials:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=toko_buku_prestise
DB_USERNAME=root
DB_PASSWORD=
```

Then run migrations and seeders:

```bash
php artisan migrate --seed
```

When prompted to create the database, select `yes`.

### Step 5: Create Storage Link

```bash
php artisan storage:link
```

### Step 6: Start Development Server

```bash
php artisan serve
```

---

## Demo Credentials

After seeding, you can login with:

**Admin:**

- Username: `admin`
- Password: `admin123`

**Customer:**

- Username: `budi`
- Password: `pelanggan123`

---

## Troubleshooting

### "bootstrap/cache directory must be present and writable"

Run:

```bash
php final-setup.php
```

Or manually create:

```bash
mkdir -p bootstrap/cache
```

### "DatabaseSeeder class does not exist"

The seeder exists but wasn't loaded. Run:

```bash
composer dump-autoload
php artisan migrate --seed
```

### "public directory does not exist"

Run:

```bash
php final-setup.php
```

This will create the `public/index.php` and `public/.htaccess` files.

### Database Connection Error

1. Ensure MySQL is running
2. Check `.env` database credentials
3. Verify the database exists or Laravel can create it

---

## Files Created

- `artisan` - Laravel CLI entry point
- `bootstrap/cache/` - Cached package manifests
- `public/index.php` - Application entry point
- `public/.htaccess` - Apache rewrite rules
- `setup-dirs.php` - Directory creation script
- `setup.sh` - Unix/Linux setup script
- `setup.bat` - Windows setup script
- `final-setup.php` - Complete setup script

---

## Project Structure

```
toko-buku-prestise/
├── app/                 # Application code
│   ├── Http/           # Controllers, Middleware
│   └── Models/         # Eloquent models
├── bootstrap/          # Framework bootstrap
│   └── cache/          # Cached files
├── database/           # Migrations and seeders
├── public/             # Web root
├── resources/          # Views, assets
├── routes/             # Route definitions
├── storage/            # Logs, cache, uploads
└── vendor/             # Dependencies
```

---

For more information, visit: http://localhost:8000
