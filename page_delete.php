<?php
ob_start();
require __DIR__ . '/config.php';

// Проверяем, вошел ли пользователь в систему
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

// Получаем ID страницы из URL
$id = $_GET['id'] ?? null;

if ($id) {
    // Готовим запрос на удаление.
    // ВАЖНО: Мы добавляем условие `is_deletable = 1`, чтобы случайно не удалить системные страницы.
    $stmt = $pdo->prepare("DELETE FROM pages WHERE id = ? AND is_deletable = 1");
    $stmt->execute([$id]);
}

// Возвращаемся на страницу управления
header("Location: pages_management.php");
exit;
?>