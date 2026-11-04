-- База из текста задания. Выполнить один раз в MySQL-клиенте.
CREATE DATABASE IF NOT EXISTS forstudtest
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

-- После создания переключите .env на mysql:
--   DB_CONNECTION=mysql
--   DB_DATABASE=forstudtest
-- и выполните: php artisan migrate:fresh --seed
