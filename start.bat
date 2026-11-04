@echo off
chcp 65001 >nul
setlocal
cd /d "%~dp0"

where php >nul 2>nul
if errorlevel 1 (
    echo PHP не найден в PATH. Установите PHP 8.3+ и добавьте его в PATH.
    pause
    exit /b 1
)

if not exist "vendor\autoload.php" (
    where composer >nul 2>nul
    if errorlevel 1 (
        echo Composer не найден в PATH. Установите Composer и повторите запуск.
        pause
        exit /b 1
    )

    echo Устанавливаю зависимости...
    call composer install --no-interaction
    if errorlevel 1 (
        echo Не удалось установить зависимости.
        pause
        exit /b 1
    )
)

if not exist ".env" copy ".env.example" ".env" >nul
if not exist "database\database.sqlite" type nul > "database\database.sqlite"

php artisan key:generate --force >nul
php artisan migrate --seed --force

start "" http://127.0.0.1:8000
php artisan serve --host=127.0.0.1 --port=8000
