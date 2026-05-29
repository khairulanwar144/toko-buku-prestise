#!/bin/bash
# Refresh composer autoloader and run seeder

echo "Refreshing composer autoloader..."
composer dump-autoload

echo ""
echo "Running migrations with seed..."
php artisan migrate --seed

echo ""
echo "Done! You can now run:"
echo "  php artisan serve"
