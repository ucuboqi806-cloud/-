<?php
// File: index.php - Главный маршрутизатор сайта

// Подключаем конфигурационный файл
require __DIR__ . '/config.php';

// --- ОПРЕДЕЛЕНИЕ ТЕКУЩЕЙ СТРАНИЦЫ ---
// Получаем запрошенный URL (slug)
$request_uri = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$slug = empty($request_uri) ? 'home' : $request_uri;

// Ищем страницу в базе данных по ее slug
$stmt = $pdo->prepare("SELECT * FROM pages WHERE slug = ?");
$stmt->execute([$slug]);
$current_page = $stmt->fetch(PDO::FETCH_ASSOC);

// --- ЗАГРУЗКА ШАБЛОНА ---

// Подключаем общий заголовок сайта
require __DIR__ . '/header.php';

// Проверяем, найдена ли страница в базе данных
if ($current_page) {
    // Формируем путь к специальному файлу шаблона (например, pages/fleet.php)
    $template_file = __DIR__ . '/pages/' . $current_page['slug'] . '.php';

    // Проверяем, существует ли этот специальный файл
    if (file_exists($template_file)) {
        // Если да, подключаем его (для страниц с уникальным дизайном, как Флот, Места и т.д.)
        require $template_file;
    } else {
        // ИНАЧЕ, подключаем шаблон по умолчанию для всех новых страниц
        require __DIR__ . '/pages/default.php';
    }
} else {
    // Если страница не найдена даже в базе данных, показываем ошибку 404
    http_response_code(404);
    require __DIR__ . '/pages/404.php';
}

// Подключаем общий подвал сайта
require __DIR__ . '/footer.php';
?>

