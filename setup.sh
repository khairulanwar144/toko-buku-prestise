#!/bin/bash
# Laravel setup script

# Create necessary directories
mkdir -p bootstrap/cache
mkdir -p storage/app
mkdir -p storage/app/public
mkdir -p storage/framework
mkdir -p storage/framework/cache
mkdir -p storage/framework/sessions
mkdir -p storage/framework/views
mkdir -p storage/logs

# Set permissions (on Windows, may not be necessary)
chmod -R 777 bootstrap/cache storage 2>/dev/null || true

# Run composer install
composer install

# Copy .env
cp .env.example .env

# Generate app key
php artisan key:generate

# Run migrations
php artisan migrate --seed

# Create storage symlink
php artisan storage:link

# Start the development server
php artisan serve
