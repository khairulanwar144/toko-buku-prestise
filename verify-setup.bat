@echo off
REM Toko Buku Prestise - Storage Setup Verification
REM Check if symlink and storage are configured correctly

setlocal enabledelayedexpansion

cls
echo.
echo ========================================
echo Toko Buku Prestise - Setup Verification
echo ========================================
echo.

cd /d "%~dp0"

set issues=0

REM Check 1: storage/app/public exists
echo [Check 1] Verifying storage/app/public directory...
if exist "storage\app\public" (
    echo   ✓ PASS: storage\app\public exists
) else (
    echo   ✗ FAIL: storage\app\public does NOT exist
    set /a issues+=1
)

REM Check 2: storage/app/public/covers exists
echo [Check 2] Verifying storage/app/public/covers directory...
if exist "storage\app\public\covers" (
    echo   ✓ PASS: storage\app\public\covers exists
) else (
    echo   ✗ FAIL: storage\app\public\covers does NOT exist
    set /a issues+=1
)

REM Check 3: Count files in covers directory
echo [Check 3] Checking for cover image files...
for /f %%A in ('dir /b "storage\app\public\covers" 2^>nul ^| find /c /v ""') do set file_count=%%A
if defined file_count (
    if %file_count% GTR 0 (
        echo   ✓ PASS: Found %file_count% cover files
    ) else (
        echo   ! WARNING: No cover files found (but directory exists)
    )
) else (
    echo   ✗ FAIL: storage\app\public\covers directory not accessible
    set /a issues+=1
)

REM Check 4: public/storage symlink exists
echo [Check 4] Checking for public/storage symlink...
if exist "public\storage" (
    REM Check if it's a directory junction
    dir "public" | findstr /i "storage" >nul
    if !ERRORLEVEL! EQU 0 (
        echo   ✓ PASS: public\storage exists
        
        REM Try to list contents
        dir "public\storage\covers" 2>nul >nul
        if !ERRORLEVEL! EQU 0 (
            for /f %%A in ('dir /b "public\storage\covers" 2^>nul ^| find /c /v ""') do set symlink_file_count=%%A
            echo   ✓ PASS: Symlink is working - can access !symlink_file_count! files through it
        ) else (
            echo   ! WARNING: public\storage exists but cannot access covers directory
        )
    ) else (
        echo   ✗ FAIL: public\storage directory exists but may not be a symlink
        set /a issues+=1
    )
) else (
    echo   ✗ FAIL: public/storage does NOT exist - SYMLINK NEEDS TO BE CREATED
    set /a issues+=1
)

REM Check 5: .env file exists
echo [Check 5] Checking configuration files...
if exist ".env" (
    echo   ✓ PASS: .env file exists
) else (
    echo   ! WARNING: .env file not found
    set /a issues+=1
)

REM Check 6: Public folder writable
echo [Check 6] Checking public folder permissions...
if exist "public" (
    echo   ✓ PASS: public folder exists
) else (
    echo   ✗ FAIL: public folder does NOT exist
    set /a issues+=1
)

REM Summary
echo.
echo ========================================
echo SUMMARY
echo ========================================
if %issues% EQU 0 (
    echo ✓ All checks PASSED!
    echo.
    echo Your setup looks good. Book cover images should display correctly.
    echo If images are still not showing:
    echo  1. Hard refresh browser (Ctrl+F5)
    echo  2. Clear browser cache
    echo  3. Restart PHP development server
) else (
    echo ✗ Found %issues% issue(s) that need fixing!
    echo.
    if exist "fix-symlink.bat" (
        echo Run: fix-symlink.bat (as Administrator)
        echo or
        echo Run: php setup-storage-link.php
    )
)

echo.
echo Press any key to exit...
pause >nul
