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
if (!$id) {
    header('Location: fleet_management.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM fleet WHERE id = ?");
$stmt->execute([$id]);
$helicopter = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$helicopter) {
    header('Location: fleet_management.php');
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'] ?? '';
    $capacity = $_POST['capacity'] ?? '';
    $speed = $_POST['speed'] ?? '';
    $range_km = $_POST['range_km'] ?? '';
    $description = $_POST['description'] ?? '';
    $image_path = $helicopter['image_url']; // Оставляем старое изображение по умолчанию

    // Приоритет №1: Загружен новый файл
    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 0) {
        // --- Изначальная версия НЕ удаляла старый файл ---
        // if (file_exists($helicopter['image_url']) && !filter_var($helicopter['image_url'], FILTER_VALIDATE_URL)) {
        //     unlink($helicopter['image_url']);
        // }

        $upload_dir = 'images/';
        $file_name = uniqid() . '-' . basename($_FILES['image_file']['name']);
        $target_file = $upload_dir . $file_name;

        if (move_uploaded_file($_FILES['image_file']['tmp_name'], $target_file)) {
            $image_path = $target_file; // Обновляем путь на новый
        }
    }
    // Приоритет №2: Вставлен новый URL
    elseif (!empty($_POST['image_url'])) {
        // --- Изначальная версия НЕ удаляла старый файл ---
        // if (file_exists($helicopter['image_url']) && !filter_var($helicopter['image_url'], FILTER_VALIDATE_URL)) {
        //     unlink($helicopter['image_url']);
        // }
        $image_path = $_POST['image_url']; // Обновляем путь на новый URL
    }

    $stmt = $pdo->prepare("UPDATE fleet SET name = ?, image_url = ?, capacity = ?, speed = ?, range_km = ?, description = ? WHERE id = ?");
    $stmt->execute([$name, $image_path, $capacity, $speed, $range_km, $description, $id]);

    header("Location: fleet_management.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактировать Вертолет</title>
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
            <h1>Редактировать: <?php echo htmlspecialchars($helicopter['name']); ?></h1>
            <a href="fleet_management.php" class="back-link">Отмена</a>
        </div>
        <div class="content-box">
            <form method="POST" action="fleet_edit.php?id=<?php echo $id; ?>" enctype="multipart/form-data">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="form-label">Название</label>
                        <input type="text" id="name" name="name" class="form-input" value="<?php echo htmlspecialchars($helicopter['name']); ?>" required>
                    </div>
                    <div>
                        <label for="capacity" class="form-label">Вместимость</label>
                        <input type="text" id="capacity" name="capacity" class="form-input" value="<?php echo htmlspecialchars($helicopter['capacity']); ?>" required>
                    </div>
                     <div>
                        <label for="speed" class="form-label">Скорость</label>
                        <input type="text" id="speed" name="speed" class="form-input" value="<?php echo htmlspecialchars($helicopter['speed']); ?>" required>
                    </div>
                     <div>
                        <label for="range_km" class="form-label">Дальность</label>
                        <input type="text" id="range_km" name="range_km" class="form-input" value="<?php echo htmlspecialchars($helicopter['range_km']); ?>" required>
                    </div>
                </div>

                <div class="mt-6 border-t border-gray-700 pt-6">
                     <p class="text-lg font-semibold mb-4 text-accent-sky">Изображение</p>
                     <div class="mb-4">
                        <span class="text-sm text-gray-400">Текущее:</span>
                        <img src="<?php echo htmlspecialchars($helicopter['image_url']); ?>" alt="Текущее изображение" class="inline-block h-20 w-auto ml-2 rounded shadow-lg">
                     </div>
                     <div>
                        <label for="image_file" class="form-label">Загрузить новое с компьютера</label>
                        <input type="file" id="image_file" name="image_file" class="form-input" accept="image/*">
                    </div>
                    <div class="text-center my-4 text-gray-500">или</div>
                    <div>
                        <label for="image_url" class="form-label">Вставить новый URL</label>
                        <input type="text" id="image_url" name="image_url" class="form-input" placeholder="Оставьте пустым, чтобы не менять">
                    </div>
                </div>

                <div class="mt-6 border-t border-gray-700 pt-6">
                    <label for="description" class="form-label">Описание</label>
                    <textarea id="description" name="description" class="form-input form-textarea" required><?php echo htmlspecialchars($helicopter['description']); ?></textarea>
                </div>
                <div class="mt-6">
                    <button type="submit" class="btn-save">Сохранить изменения</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
<?php
ob_end_flush();
?>