<?php
// Включаем отображение всех ошибок для отладки
ini_set('display_errors', 1);
error_reporting(E_ALL);

ob_start();
require __DIR__ . '/config.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

// Обработка отправки формы
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'] ?? '';
    $capacity = $_POST['capacity'] ?? '';
    $speed = $_POST['speed'] ?? '';
    $range_km = $_POST['range_km'] ?? '';
    $description = $_POST['description'] ?? '';
    $image_path = ''; // Изначально путь/URL пустой

    // Приоритет №1: Загрузка файла с компьютера
    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 0) {
        $upload_dir = 'images/';
        // Создаем папку, если ее нет
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        $file_name = uniqid() . '-' . basename($_FILES['image_file']['name']);
        $target_file = $upload_dir . $file_name;

        if (move_uploaded_file($_FILES['image_file']['tmp_name'], $target_file)) {
            $image_path = $target_file; // Сохраняем локальный путь
        }
    }
    // Приоритет №2: URL-адрес
    elseif (!empty($_POST['image_url'])) {
        $image_path = $_POST['image_url']; // Сохраняем URL как есть
    }

    $stmt = $pdo->prepare("INSERT INTO fleet (name, image_url, capacity, speed, range_km, description) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$name, $image_path, $capacity, $speed, $range_km, $description]);

    header("Location: fleet_management.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добавить Вертолет</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #0f172a; font-family: 'Inter', sans-serif; color: #e2e8f0; }
        .container { max-width: 800px; margin: 2rem auto; padding: 2rem; }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #334155; padding-bottom: 1rem; margin-bottom: 2rem; }
        .header h1 { font-size: 1.875rem; font-weight: 700; color: #38bdf8; }
        .back-link { background-color: #475569; padding: 0.5rem 1rem; border-radius: 0.5rem; text-decoration: none; transition: background-color 0.2s; font-weight: 600; }
        .back-link:hover { background-color: #64748b; }
        .content-box { background-color: #1e293b; padding: 2rem; border-radius: 0.75rem; }
        .form-label { display: block; margin-bottom: 0.5rem; font-weight: 600; color: #94a3b8; }
        .form-input { width: 100%; background-color: #334155; border: 1px solid #475569; border-radius: 0.5rem; padding: 0.75rem 1rem; color: #e2e8f0; }
        .form-textarea { min-height: 120px; resize: vertical; }
        .btn-save { display: inline-block; background-color: #38bdf8; color: #0f172a; font-weight: 700; padding: 0.75rem 1.5rem; border-radius: 0.5rem; text-decoration: none; transition: background-color 0.2s; border: none; cursor: pointer; }
        .btn-save:hover { background-color: #0ea5e9; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Добавить новый вертолет</h1>
            <a href="fleet_management.php" class="back-link">Отмена</a>
        </div>
        <div class="content-box">
            <form method="POST" action="fleet_add.php" enctype="multipart/form-data">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="form-label">Название</label>
                        <input type="text" id="name" name="name" class="form-input" required>
                    </div>
                    <div>
                        <label for="capacity" class="form-label">Вместимость</label>
                        <input type="text" id="capacity" name="capacity" class="form-input" required>
                    </div>
                     <div>
                        <label for="speed" class="form-label">Скорость</label>
                        <input type="text" id="speed" name="speed" class="form-input" required>
                    </div>
                     <div>
                        <label for="range_km" class="form-label">Дальность</label>
                        <input type="text" id="range_km" name="range_km" class="form-input" required>
                    </div>
                </div>

                <div class="mt-6 border-t border-gray-700 pt-6">
                     <p class="text-lg font-semibold mb-4 text-accent-sky">Изображение</p>
                     <div>
                        <label for="image_file" class="form-label">Загрузить с компьютера</label>
                        <input type="file" id="image_file" name="image_file" class="form-input" accept="image/*">
                    </div>
                    <div class="text-center my-4 text-gray-500">или</div>
                    <div>
                        <label for="image_url" class="form-label">Вставить URL</label>
                        <input type="text" id="image_url" name="image_url" class="form-input" placeholder="https://...">
                    </div>
                </div>

                <div class="mt-6 border-t border-gray-700 pt-6">
                    <label for="description" class="form-label">Описание</label>
                    <textarea id="description" name="description" class="form-input form-textarea" required></textarea>
                </div>
                <div class="mt-6">
                    <button type="submit" class="btn-save">Сохранить вертолет</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
<?php
ob_end_flush();
?>