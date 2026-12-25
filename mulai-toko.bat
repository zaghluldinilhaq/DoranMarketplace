@echo off
setlocal
cd /d "%~dp0"

set "LARAGON_PHP=D:\software\laragon\bin\php\php-8.3.38-Win32-vs16-x64"
set "LARAGON_COMP=D:\software\laragon\bin\composer"
if exist "%LARAGON_PHP%\php.exe" set "PATH=%LARAGON_PHP%;%LARAGON_COMP%;%PATH%"

set "HERD_BIN=%USERPROFILE%\.config\herd\bin"
if exist "%HERD_BIN%\php.exe" set "PATH=%HERD_BIN%;%PATH%"

where php >nul 2>nul
if errorlevel 1 (
    echo [!] PHP belum ditemukan.
    echo     Pastikan Laragon terpasang di D:\software\laragon atau tambahkan PHP ke PATH.
    pause
    exit /b 1
)

if not exist "vendor\autoload.php" (
    where composer >nul 2>nul
    if errorlevel 1 (
        echo [!] Composer belum ditemukan di PATH. Pastikan Laragon Terminal atau Composer aktif.
        pause
        exit /b 1
    )
    echo [1/3] Menginstall dependensi Laravel ^(composer install^)...
    call composer install
    if errorlevel 1 (
        pause
        exit /b 1
    )
)

echo [2/3] Menjalankan migrasi database ^& data awal...
if not exist "database\database.sqlite" type nul > "database\database.sqlite"
php artisan migrate --seed --force
if errorlevel 1 (
    pause
    exit /b 1
)

if not exist "public\storage" (
    php artisan storage:link
)

echo [3/3] Menyalakan server lokal DoranMarketplace di http://127.0.0.1:8000 ...
echo     Panel Admin: http://127.0.0.1:8000/admin
start "" http://127.0.0.1:8000
php artisan serve
