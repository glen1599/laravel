@echo off
title Cek Proyek Laundry Bersih
set "ROOT=%~dp0"
call "%ROOT%bin\siapkan-php.bat"
if errorlevel 1 (pause & exit /b 1)
cd /d "%ROOT%"
php "%ROOT%bin\cek-laravel.php"
pause
