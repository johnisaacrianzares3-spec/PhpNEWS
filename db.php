<?php
// UrbanPulse database connection helper for XAMPP / phpMyAdmin
function getDB(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $host = getenv('UP_DB_HOST') ?: '127.0.0.1';
    $port = getenv('UP_DB_PORT') ?: '3306';
    $name = getenv('UP_DB_NAME') ?: 'urbanpulse_db';
    $user = getenv('UP_DB_USER') ?: 'root';
    $pass = getenv('UP_DB_PASS');
    if ($pass === false) {
        $pass = '';
    }

    $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $host, $port, $name);

    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    return $pdo;
}
