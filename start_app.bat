@echo off
echo Memulai Server E-Arsip...
echo.
echo Mohon tunggu sebentar, browser akan terbuka otomatis...
echo.
start http://127.0.0.1:8000
php artisan serve
pause
