@echo off
title Laundry Bersih - http://127.0.0.1:8000 (JANGAN DITUTUP)
set "ROOT=%~dp0"
call "%ROOT%bin\siapkan-php.bat"
if errorlevel 1 (pause & exit /b 1)
cd /d "%ROOT%"
php "%ROOT%bin\helper.php" init
if errorlevel 1 (pause & exit /b 1)
echo.
echo ========================================================
echo  Aplikasi + API : http://127.0.0.1:8000  (API: /api/rekap)
echo  Petugas   : petugas@laundry.test / password
echo  Pelanggan : budi@ / sari@ / andi@laundry.test (password)
echo  Jangan tutup jendela ini selama website digunakan.
echo ========================================================
echo.
php artisan serve
pause
