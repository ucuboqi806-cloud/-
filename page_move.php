<?php
ob_start();
require __DIR__ . '/config.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

$id = $_GET['id'] ?? null;
$direction = $_GET['dir'] ?? '';

if ($id && ($direction === 'up' || $direction === 'down')) {
    // Получаем текущий порядок всех страниц
    $stmt = $pdo->query("SELECT id, menu_order FROM pages ORDER BY menu_order ASC");
    $pages = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Находим нашу страницу в массиве
    $currentIndex = -1;
    foreach ($pages as $index => $page) {
        if ($page['id'] == $id) {
            $currentIndex = $index;
            break;
        }
    }

    if ($currentIndex !== -1) {
        $targetIndex = ($direction === 'up') ? $currentIndex - 1 : $currentIndex + 1;

        // Проверяем, что не выходим за границы массива
        if ($targetIndex >= 0 && $targetIndex < count($pages)) {
            // Меняем местами значения menu_order у нашей и соседней страницы
            $currentPageOrder = $pages[$currentIndex]['menu_order'];
            $targetPageOrder = $pages[$targetIndex]['menu_order'];
            $targetPageId = $pages[$targetIndex]['id'];

            // --- Изначальная версия использовала 2 отдельных запроса без транзакции ---
            $pdo->beginTransaction(); // Транзакция добавлена позже для надежности
            $stmt1 = $pdo->prepare("UPDATE pages SET menu_order = ? WHERE id = ?");
            $stmt1->execute([$targetPageOrder, $id]);
            $stmt2 = $pdo->prepare("UPDATE pages SET menu_order = ? WHERE id = ?");
            $stmt2->execute([$currentPageOrder, $targetPageId]);
            $pdo->commit();
        }
    }
}

// Перенаправляем обратно, чтобы увидеть изменения
header('Location: pages_management.php');
exit;
?>