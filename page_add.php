<?php
ob_start();
require __DIR__ . '/config.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

$error_message = '';

// Обработка отправки формы
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    $is_in_menu = isset($_POST['is_in_menu']) ? 1 : 0;

    // Простая валидация
    if (empty($title) || empty($slug)) {
        $error_message = 'Заголовок и URL (slug) являются обязательными полями.';
    } else {
        try {
            // Вставляем новую страницу в базу данных
            $stmt = $pdo->prepare("INSERT INTO pages (title, slug, is_in_menu, content) VALUES (?, ?, ?, ?)");
            $stmt->execute([$title, $slug, $is_in_menu, '']); // Пока создаем с пустым контентом

            // Перенаправляем обратно на список страниц
            header("Location: pages_management.php");
            exit;
        } catch (PDOException $e) {
            // Проверяем, не является ли ошибка дубликатом slug
            if ($e->errorInfo[1] == 1062) {
                $error_message = 'Ошибка: Страница с таким URL (slug) уже существует. Пожалуйста, выберите другой.';
            } else {
                $error_message = 'Ошибка базы данных: ' . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Создать новую страницу</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #0f172a; font-family: 'Inter', sans-serif; color: #e2e8f0; }
        .container { max-width: 800px; margin: 2rem auto; padding: 2rem; }
        .header h1 { font-size: 1.875rem; font-weight: 700; color: #38bdf8; }
        .back-link { background-color: #475569; padding: 0.5rem 1rem; border-radius: 0.5rem; text-decoration: none; font-weight: 600; }
        .content-box { background-color: #1e293b; padding: 2rem; border-radius: 0.75rem; }
        .form-label { display: block; margin-bottom: 0.5rem; font-weight: 600; color: #94a3b8; }
        .form-input { width: 100%; background-color: #334155; border: 1px solid #475569; border-radius: 0.5rem; padding: 0.75rem 1rem; color: #e2e8f0; }
        .form-checkbox { width: 1.25rem; height: 1.25rem; background-color: #334155; border-color: #475569; }
        .btn-save { background-color: #38bdf8; color: #0f172a; font-weight: 700; padding: 0.75rem 1.5rem; border-radius: 0.5rem; border: none; cursor: pointer; }
        .error-banner { background-color: #991b1b; color: #fecaca; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem; }
    </style>
</head>
<body>
    <div class="container">
        <div class="flex justify-between items-center border-b border-gray-700 pb-4 mb-8">
            <h1>Создать новую страницу</h1>
            <a href="pages_management.php" class="back-link">Отмена</a>
        </div>
        <div class="content-box">
            <?php if ($error_message): ?>
                <div class="error-banner">
                    <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="page_add.php">
                <div class="space-y-6">
                    <div>
                        <label for="title" class="form-label">Заголовок страницы</label>
                        <input type="text" id="title" name="title" class="form-input" required>
                        <p class="text-xs text-gray-500 mt-1">Например: "О компании" или "Наши услуги"</p>
                    </div>
                    <div>
                        <label for="slug" class="form-label">URL (slug)</label>
                        <input type="text" id="slug" name="slug" class="form-input font-mono" required>
                        <p class="text-xs text-gray-500 mt-1">Будет видно в адресной строке: barentsfly.com/<span class="text-amber-400">slug</span>. Используйте только латинские буквы, цифры, дефисы.</p>
                    </div>
                    <div class="flex items-center">
                        <input type="checkbox" id="is_in_menu" name="is_in_menu" class="form-checkbox" checked>
                        <label for="is_in_menu" class="ml-3 form-label">Показывать в главном меню</label>
                    </div>
                </div>
                <div class="mt-8 border-t border-gray-700 pt-6">
                    <button type="submit" class="btn-save">Создать и перейти к редактированию</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Скрипт для автоматической генерации slug из заголовка
        const titleInput = document.getElementById('title');
        const slugInput = document.getElementById('slug');

        function translit(str) {
            const ru = "А-а-Б-б-В-в-Г-г-Д-д-Е-е-Ё-ё-Ж-ж-З-з-И-и-Й-й-К-к-Л-л-М-м-Н-н-О-о-П-п-Р-р-С-с-Т-т-У-у-Ф-ф-Х-х-Ц-ц-Ч-ч-Ш-ш-Щ-щ-Ъ-ъ-Ы-ы-Ь-ь-Э-э-Ю-ю-Я-я".split("-");
            const en = "A-a-B-b-V-v-G-g-D-d-E-e-E-e-Zh-zh-Z-z-I-i-J-j-K-k-L-l-M-m-N-n-O-o-P-p-R-r-S-s-T-t-U-u-F-f-H-h-C-c-Ch-ch-Sh-sh-Shch-shch-''-Y-y-'-'-E-e-Yu-yu-Ya-ya".split("-");
            let res = '';
            for (let i = 0, l = str.length; i < l; i++) {
                const s = str.charAt(i), n = ru.indexOf(s);
                if (n >= 0) { res += en[n]; }
                else { res += s; }
            }
            return res;
        }

        titleInput.addEventListener('input', function() {
            let slug = translit(this.value.toLowerCase());
            slug = slug.replace(/[^a-z0-9\s-]/g, ''); // убираем все, кроме букв, цифр, пробелов и дефисов
            slug = slug.replace(/\s+/g, '-'); // заменяем пробелы на дефисы
            slugInput.value = slug;
        });
    </script>
</body>
</html>
<?php ob_end_flush(); ?>