@echo off
rem Menyiapkan PHP portable (sekali ekstrak) atau memakai PHP 8.3+ yang sudah ada.
if exist "%ROOT%php\php.exe" goto siap
set "ZIP="
for %%f in ("%ROOT%php-windows\*.zip") do set "ZIP=%%~ff"
if not defined ZIP goto sistem
echo Mengekstrak PHP portable Windows (sekali saja)...
mkdir "%ROOT%php" 2>nul
tar -xf "%ZIP%" -C "%ROOT%php" 2>nul
if not exist "%ROOT%php\php.exe" powershell -NoProfile -Command "Expand-Archive -Force -LiteralPath '%ZIP%' -DestinationPath '%ROOT%php'"
if not exist "%ROOT%php\php.exe" goto sistem
:siap
"%ROOT%php\php.exe" -n "%ROOT%bin\helper.php" phpini "%ROOT%php" >nul
set "PATH=%ROOT%php;%PATH%"
"%ROOT%php\php.exe" -v >nul 2>nul
if errorlevel 1 goto gagalvc
exit /b 0
:sistem
where php >nul 2>nul
if errorlevel 1 goto gagal
php -r "exit(PHP_VERSION_ID>=80300?0:1);"
if errorlevel 1 goto gagal
echo Memakai PHP yang sudah terpasang di komputer ini.
exit /b 0
:gagalvc
echo PHP portable gagal jalan. Komputer ini butuh "Microsoft Visual C++ Redistributable 2015-2022 x64".
echo Atau pakai PHP 8.3+ yang sudah ada di komputer (rename folder php-windows lalu jalankan ulang).
exit /b 1
:gagal
echo PHP 8.3+ tidak ditemukan dan PHP portable tidak tersedia di folder php-windows.
exit /b 1
