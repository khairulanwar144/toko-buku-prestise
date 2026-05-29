@echo off
REM Fix storage symlink and image display issues
REM Run this as Administrator

echo.
echo ========================================
echo Toko Buku Prestise - Setup Symlink Fix
echo ========================================
echo.

cd /d "%~dp0"

REM Check if running as Administrator
net session >nul 2>&1
if %ERRORLEVEL% NEQ 0 (
    echo ERROR: You must run this script as Administrator!
    echo.
    echo Right-click this file and select "Run as Administrator"
    pause
    exit /b 1
)

REM Create storage directories if they don't exist
echo Creating storage directories...
if not exist "storage\app\public" mkdir storage\app\public
if not exist "storage\app\public\covers" mkdir storage\app\public\covers

REM Remove old symlink if it exists
echo Checking for existing symlink...
if exist "public\storage" (
    echo Removing old symlink...
    rmdir "public\storage" 2>nul
)

REM Create the symlink
echo Creating symlink from public\storage to storage\app\public...
mklink /D "public\storage" "storage\app\public"

if %ERRORLEVEL% EQU 0 (
    echo.
    echo ========================================
    echo SUCCESS: Symlink created successfully!
    echo ========================================
    echo.
    echo The public\storage directory now links to storage\app\public
    echo Your book cover images should now display correctly.
    echo.
    pause
) else (
    echo.
    echo ========================================
    echo ERROR: Failed to create symlink!
    echo ========================================
    echo.
    echo Possible reasons:
    echo - You did not run this script as Administrator
    echo - The directories are in use by another program
    echo - Permission denied
    echo.
    pause
    exit /b 1
)
