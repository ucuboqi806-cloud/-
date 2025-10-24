<?php
// Включаем отображение всех ошибок для отладки
ini_set('display_errors', 1);
error_reporting(E_ALL);

ob_start();
// ИСПОЛЬЗУЕМ АБСОЛЮТНЫЙ ПУТЬ ДЛЯ НАДЕЖНОСТИ
require __DIR__ . '/config.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

$id = $_GET['id'] ?? null;
if ($id) {
    // --- Изначальная версия НЕ удаляла файл изображения ---
    // Удаляем запись из базы данных
    $stmt = $pdo->prepare("DELETE FROM fleet WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: fleet_management.php");
exit;
?>