<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

ob_start();
require __DIR__ . '/config.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

$id = $_GET['id'] ?? null;
if ($id) {
    // --- Изначальная версия НЕ удаляла файл изображения ---
    // Перед удалением записи из БД, получим путь к файлу, чтобы его тоже удалить
    // $stmt = $pdo->prepare("SELECT image_url FROM locations WHERE id = ?");
    // $stmt->execute([$id]);
    // $location = $stmt->fetch(PDO::FETCH_ASSOC);
    //
    // if ($location && file_exists($location['image_url']) && !filter_var($location['image_url'], FILTER_VALIDATE_URL)) {
    //     unlink($location['image_url']);
    // }

    // Удаляем запись из базы данных
    $stmt = $pdo->prepare("DELETE FROM locations WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: locations_management.php");
exit;
?>