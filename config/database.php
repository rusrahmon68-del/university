<?php

declare(strict_types=1);

$config = require __DIR__ . '/app.php';

date_default_timezone_set($config['timezone'] ?? 'Asia/Dushanbe');

$dbHost = 'localhost';
$dbName = 'university_site';
$dbUser = 'root';
$dbPass = '';
$dbCharset = 'utf8mb4';

$dsn = "mysql:host={$dbHost};dbname={$dbName};charset={$dbCharset}";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $dbUser, $dbPass, $options);
} catch (PDOException $e) {
    die('Ошибка подключения к базе данных.');
}
