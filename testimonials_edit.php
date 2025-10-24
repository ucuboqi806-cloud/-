<?php
ob_start();
require __DIR__ . '/config.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

// Проверяем, был ли передан ID отзыва
$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: testimonials_management.php');
    exit;
}

// Получаем текущие данные отзыва из БД
$stmt = $pdo->prepare("SELECT * FROM testimonials WHERE id = ?");
$stmt->execute([$id]);
$testimonial = $stmt->fetch(PDO::FETCH_ASSOC);

// Если отзыв с таким ID не найден, перенаправляем обратно
if (!$testimonial) {
    header('Location: testimonials_management.php');
    exit;
}

// Обработка отправки формы
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $text = $_POST['text'] ?? '';
    $author = $_POST['author'] ?? '';
    $location = $_POST['location'] ?? '';

    // Обновляем данные в БД
    $stmt = $pdo->prepare("UPDATE testimonials SET text = ?, author = ?, location = ? WHERE id = ?");
    $stmt->execute([$text, $author, $location, $id]);

    header("Location: testimonials_management.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактировать Отзыв</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #0f172a; font-family: 'Inter', sans-serif; color: #e2e8f0; }
        .container { max-width: 800px; margin: 2rem auto; padding: 2rem; }
        .header h1 { font-size: 1.875rem; font-weight: 700; color: #38bdf8; }
        .back-link { background-color: #475569; padding: 0.5rem 1rem; border-radius: 0.5rem; text-decoration: none; font-weight: 600; }
        .content-box { background-color: #1e293b; padding: 2rem; border-radius: 0.75rem; }
        .form-label { display: block; margin-bottom: 0.5rem; font-weight: 600; color: #94a3b8; }
        .form-input { width: 100%; background-color: #334155; border: 1px solid #475569; border-radius: 0.5rem; padding: 0.75rem 1rem; color: #e2e8f0; }
        .form-textarea { min-height: 150px; resize: vertical; }
        .btn-save { background-color: #38bdf8; color: #0f172a; font-weight: 700; padding: 0.75rem 1.5rem; border-radius: 0.5rem; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <div class="container">
        <div class="flex justify-between items-center border-b border-gray-700 pb-4 mb-8">
            <h1>Редактировать отзыв</h1>
            <a href="testimonials_management.php" class="back-link">Отмена</a>
        </div>
        <div class="content-box">
            <form method="POST" action="testimonials_edit.php?id=<?php echo $id; ?>">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="author" class="form-label">Автор</label>
                        <input type="text" id="author" name="author" class="form-input" value="<?php echo htmlspecialchars($testimonial['author']); ?>" required>
                    </div>
                    <div>
                        <label for="location" class="form-label">Город/Место</label>
                        <input type="text" id="location" name="location" class="form-input" value="<?php echo htmlspecialchars($testimonial['location']); ?>" required>
                    </div>
                </div>
                <div class="mt-6">
                    <label for="text" class="form-label">Текст отзыва</label>
                    <textarea id="text" name="text" class="form-input form-textarea" required><?php echo htmlspecialchars($testimonial['text']); ?></textarea>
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