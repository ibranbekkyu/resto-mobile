@echo off
title Delicioso Full Stack Starter
cd /d "%~dp0"

echo ==========================================
echo   Menjalankan Aplikasi Delicioso...
echo ==========================================
echo.

:: 1. Cek MySQL
echo [1/2] Mengecek MySQL...
netstat -ano | findstr :3306 > nul
if %errorlevel% neq 0 (
    echo [WARNING] MySQL sepertinya belum menyala di XAMPP!
)

:: 2. Jalankan Backend (Buka jendela baru)
echo [2/2] Menjalankan Backend API...
start "BACKEND API" cmd /k "jalankan_api.bat"

:: 3. Jalankan Frontend
echo.
echo Menjalankan Frontend...
npm run serve

pause
