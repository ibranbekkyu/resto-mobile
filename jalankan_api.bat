@echo off
setlocal enabledelayedexpansion
title Backend API Delicioso

:loop
cls
echo ==========================================
echo   Menjalankan Backend API Delicioso...
echo   Pastikan XAMPP (MySQL) sudah menyala!
echo ==========================================
echo.

:: Cek apakah port 8000 sudah terpakai
netstat -ano | findstr :8000 > nul
if %errorlevel% equ 0 (
    echo [WARNING] Port 8000 sudah terpakai oleh proses lain!
    echo Mencoba tetap menjalankan server...
    echo.
)

echo Membuka server di http://127.0.0.1:8000
echo Tekan CTRL+C untuk menghentikan server.
echo.

C:\xampp\php\php.exe -S 127.0.0.1:8000 -t api

echo.
echo Server berhenti! Mengulang dalam 3 detik...
timeout /t 3
goto loop
