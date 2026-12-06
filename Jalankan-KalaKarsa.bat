@echo off
setlocal enabledelayedexpansion
title KalaKarsa - Manajemen Waktu & Karya Organisasi
cd /d "%~dp0"

:: 1. Cari executable PHP (PATH -> Laragon -> XAMPP)
set "PHP_BIN="
where php >nul 2>&1
if %errorlevel%==0 (
    set "PHP_BIN=php"
) else (
    for /d %%D in ("C:\laragon\bin\php\php-*") do (
        if exist "%%D\php.exe" set "PHP_BIN=%%D\php.exe"
    )
    if "!PHP_BIN!"=="" (
        if exist "C:\xampp\php\php.exe" set "PHP_BIN=C:\xampp\php\php.exe"
    )
)

if "!PHP_BIN!"=="" (
    echo [ERROR] PHP tidak ditemukan di komputer ini.
    echo Silakan install Laragon (https://laragon.org) atau tambahkan PHP ke PATH Windows.
    pause
    exit /b 1
)

:: 2. Siapkan .env dan database SQLite jika belum ada
if not exist ".env" (
    copy ".env.example" ".env" >nul
    "!PHP_BIN!" artisan key:generate --no-interaction
)

if not exist "database\database.sqlite" (
    type nul > "database\database.sqlite"
    "!PHP_BIN!" artisan migrate --seed --no-interaction
) else (
    "!PHP_BIN!" artisan migrate --graceful --no-interaction
)

echo.
echo ===================================================
echo   KalaKarsa siap digunakan!
echo   Buka di browser: http://127.0.0.1:8000
echo   (Jangan tutup jendela ini selama aplikasi dipakai)
echo ===================================================
echo.

start "" "http://127.0.0.1:8000"
"!PHP_BIN!" artisan serve --host=127.0.0.1 --port=8000
pause
