@echo off
REM Fix seeder autoloader issue

echo Refreshing composer autoloader...
composer dump-autoload

echo.
echo Running migrations with seed...
php artisan migrate --seed

echo.
echo Done! You can now run:
echo   php artisan serve
