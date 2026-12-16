@echo off
title Elektronik Modern - Local Server
echo ========================================================
echo           MENJALANKAN ELEKTRONIK MODERN
echo ========================================================

REM Cek apakah port MariaDB 3306 sudah aktif
netstat -ano | findstr 127.0.0.1:3306 >nul
if %errorlevel% neq 0 (
    echo [1/2] Menyalakan MariaDB (GajahWeb)...
    start "" /B "C:\gajahweb\mariadb\bin\mysqld.exe" --defaults-file="C:\gajahweb\mariadb\data\my.ini"
    timeout /t 2 /nobreak >nul
) else (
    echo [1/2] Database MariaDB sudah aktif di port 3306.
)

echo [2/2] Menjalankan Laravel Development Server...
cd /d "%~dp0"

REM Buka browser otomatis
start http://127.0.0.1:8000

REM Jalankan server
php artisan serve
pause
