<?php
ob_start();
require __DIR__ . '/config.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

// Проверяем, был ли передан ID
$id = $_GET['id'] ?? null;
if ($id) {
    // Удаляем запись из базы данных
    $stmt = $pdo->prepare("DELETE FROM testimonials WHERE id = ?");
    $stmt->execute([$id]);
}

// Возвращаемся на страницу управления отзывами
header("Location: testimonials_management.php");
exit;
?>
<?php // Duplicate code block removed ?>