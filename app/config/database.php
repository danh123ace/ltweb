<?php
declare(strict_types=1);

// Mặc định dành cho XAMPP trên máy local; môi trường triển khai nên đặt biến môi trường.
const DB_HOST = '127.0.0.1';
const DB_NAME = 'viphamgiaothong';
const DB_USER = 'root';
const DB_PASS = '';

/** Tạo và trả về kết nối PDO tới MySQL với UTF-8, exception và prepared statements thật. */
function databaseConnection(): PDO
{
    $environment = getenv('APP_ENV') ?: 'local';
    $host = getenv('DB_HOST') ?: DB_HOST;
    $name = getenv('DB_NAME') ?: DB_NAME;
    $user = getenv('DB_USER') ?: DB_USER;
    $pass = getenv('DB_PASS');
    if ($pass === false) {
        $pass = DB_PASS;
    }

    if ($environment === 'production' && ($user === 'root' || $pass === '')) {
        throw new PDOException('Production requires a dedicated database user and password.');
    }

    return new PDO(
        "mysql:host={$host};dbname={$name};charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
}
