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
    header('Location: locations_management.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM locations WHERE id = ?");
$stmt->execute([$id]);
$location = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$location) {
    header('Location: locations_management.php');
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $image_path = $location['image_url'];

    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 0) {
        // --- Изначальная версия НЕ удаляла старый файл ---
        // if (file_exists($location['image_url']) && !filter_var($location['image_url'], FILTER_VALIDATE_URL)) {
        //     unlink($location['image_url']);
        // }
        $upload_dir = 'images/';
        $file_name = uniqid() . '-' . basename($_FILES['image_file']['name']);
        $target_file = $upload_dir . $file_name;
        if (move_uploaded_file($_FILES['image_file']['tmp_name'], $target_file)) {
            $image_path = $target_file;
        }
    } elseif (!empty($_POST['image_url'])) {
        // --- Изначальная версия НЕ удаляла старый файл ---
        // if (file_exists($location['image_url']) && !filter_var($location['image_url'], FILTER_VALIDATE_URL)) {
        //     unlink($location['image_url']);
        // }
        $image_path = $_POST['image_url'];
    }

    $stmt = $pdo->prepare("UPDATE locations SET title = ?, description = ?, image_url = ? WHERE id = ?");
    $stmt->execute([$title, $description, $image_path, $id]);

    header("Location: locations_management.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактировать Место</title>
    <script src="https://cdn.tailwindcss.com"></script>
     <style>
        body { background-color: #0f172a; font-family: 'Inter', sans-serif; color: #e2e8f0; }
        .container { max-width: 800px; margin: 2rem auto; padding: 2rem; }
        .header h1 { font-size: 1.875rem; font-weight: 700; color: #38bdf8; }
        .back-link { background-color: #475569; padding: 0.5rem 1rem; border-radius: 0.5rem; text-decoration: none; font-weight: 600; }
        .content-box { background-color: #1e293b; padding: 2rem; border-radius: 0.75rem; }
        .form-label { display: block; margin-bottom: 0.5rem; font-weight: 600; color: #94a3b8; }
        .form-input { width: 100%; background-color: #334155; border: 1px solid #475569; border-radius: 0.5rem; padding: 0.75rem 1rem; color: #e2e8f0; }
        .btn-save { background-color: #38bdf8; color: #0f172a; font-weight: 700; padding: 0.75rem 1.5rem; border-radius: 0.5rem; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <div class="container">
        <div class="flex justify-between items-center border-b border-gray-700 pb-4 mb-8">
            <h1>Редактировать: <?php echo htmlspecialchars($location['title']); ?></h1>
            <a href="locations_management.php" class="back-link">Отмена</a>
        </div>
        <div class="content-box">
            <form method="POST" action="locations_edit.php?id=<?php echo $id; ?>" enctype="multipart/form-data">
                <div class="mb-6">
                    <label for="title" class="form-label">Заголовок</label>
                    <input type="text" id="title" name="title" class="form-input" value="<?php echo htmlspecialchars($location['title']); ?>" required>
                </div>
                <div class="mb-6">
                    <label for="description" class="form-label">Описание</label>
                    <textarea id="description" name="description" class="form-input h-32" required><?php echo htmlspecialchars($location['description']); ?></textarea>
                </div>
                 <div class="border-t border-gray-700 pt-6">
                     <p class="text-lg font-semibold mb-4 text-accent-sky">Изображение</p>
                     <div class="mb-4">
                        <span class="text-sm text-gray-400">Текущее:</span>
                        <img src="<?php echo htmlspecialchars($location['image_url']); ?>" alt="Текущее" class="inline-block h-20 w-auto ml-2 rounded shadow-lg">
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
                <div class="mt-8">
                    <button type="submit" class="btn-save">Сохранить изменения</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
<?php ob_end_flush(); ?>