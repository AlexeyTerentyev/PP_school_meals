<?php

declare(strict_types=1);

/**
 * Конфигурация подключения к MySQL через PDO.
 */
const DB_HOST = '127.0.1.13';
const DB_NAME = 'school_meals';
const DB_USER = 'root';

// Пароль оставлен переменной окружения. Например: DB_PASSWORD=secret
$dbPassword = getenv('DB_PASSWORD');
if ($dbPassword === false) {
    $dbPassword = '';
}

/**
 * Возвращает единый экземпляр PDO.
 */
function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    global $dbPassword;

    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_NAME);

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    $pdo = new PDO($dsn, DB_USER, $dbPassword, $options);

    return $pdo;
}
