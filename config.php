<?php
// Запустите сессию для отслеживания входа пользователя
session_start();

// --- НАСТРОЙКИ ПОДКЛЮЧЕНИЯ К БАЗЕ ДАННЫХ ---
define('DB_HOST', 'localhost');
define('DB_USER', 'adnri4d1_barents');
define('DB_PASS', 'Kasper@51Murmansk');
define('DB_NAME', 'adnri4d1_barents');

// Попытка подключения к базе данных
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("set names utf8");
} catch(PDOException $e) {
    die("Ошибка подключения к базе данных: " . $e->getMessage());
}

