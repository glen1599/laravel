@echo off
title Reset Data Laundry ke Kondisi Awal
set "ROOT=%~dp0"
call "%ROOT%bin\siapkan-php.bat"
if errorlevel 1 (pause & exit /b 1)
cd /d "%ROOT%"
php artisan laundry:reset
pause
