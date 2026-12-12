@echo off
rem Membuka Command Prompt di folder proyek dengan PHP portable aktif.
set "ROOT=%~dp0"
call "%ROOT%bin\siapkan-php.bat"
if errorlevel 1 (pause & exit /b 1)
cd /d "%ROOT%"
start "Terminal Laundry Bersih" cmd /k "echo PHP siap dipakai. Ketik: code .  (untuk buka VS Code) atau  php artisan ..."
