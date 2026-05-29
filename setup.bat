@echo off
REM Laravel setup script for Windows

REM Create necessary directories
if not exist "bootstrap\cache" mkdir bootstrap\cache
if not exist "storage\app" mkdir storage\app
if not exist "storage\app\public" mkdir storage\app\public
if not exist "storage\framework" mkdir storage\framework
if not exist "storage\framework\cache" mkdir storage\framework\cache
if not exist "storage\framework\sessions" mkdir storage\framework\sessions
if not exist "storage\framework\views" mkdir storage\framework\views
if not exist "storage\logs" mkdir storage\logs

REM Run composer install
echo Installing dependencies...
composer install

REM Copy .env
if not exist ".env" (
    echo Copying .env.example to .env...
    copy .env.example .env
)

REM Generate app key
echo Generating application key...
php artisan key:generate

REM Run migrations
echo Running migrations...
php artisan migrate --seed

REM Create storage symlink
echo Creating storage symlink...
php artisan storage:link

REM Start the development server
echo Starting development server...
php artisan serve
