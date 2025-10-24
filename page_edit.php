<?php
ob_start();
require __DIR__ . '/config.php';

// Security check
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

$page_id = $_GET['id'] ?? null;
if (!$page_id) {
    header('Location: pages_management.php');
    exit;
}

$error_message = '';

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    $content = $_POST['content'] ?? '';
    $is_in_menu = isset($_POST['is_in_menu']) ? 1 : 0;

    if (empty($title) || empty($slug)) {
        $error_message = 'Заголовок и URL (slug) являются обязательными полями.';
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE pages SET title = ?, slug = ?, content = ?, is_in_menu = ? WHERE id = ?");
            $stmt->execute([$title, $slug, $content, $is_in_menu, $page_id]);
            header("Location: pages_management.php");
            exit;
        } catch (PDOException $e) {
            if ($e->errorInfo[1] == 1062) { // Duplicate entry
                $error_message = 'Ошибка: Страница с таким URL (slug) уже существует.';
            } else {
                $error_message = 'Ошибка базы данных: ' . $e->getMessage();
            }
        }
    }
}

// Fetch current page data
$stmt = $pdo->prepare("SELECT * FROM pages WHERE id = ?");
$stmt->execute([$page_id]);
$page = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$page) {
    header('Location: pages_management.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Редактировать страницу</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/quill-image-resize-module@3.0.0/image-resize.min.js"></script>

    <style>
        body { background-color: #0f172a; font-family: 'Inter', sans-serif; color: #e2e8f0; }
        .container { max-width: 1000px; margin: 2rem auto; padding: 2rem; }
        .content-box { background-color: #1e293b; padding: 2rem; border-radius: 0.75rem; }
        .form-label { display: block; margin-bottom: 0.5rem; font-weight: 600; color: #94a3b8; }
        .form-input { width: 100%; background-color: #334155; border: 1px solid #475569; border-radius: 0.5rem; padding: 0.75rem 1rem; color: #e2e8f0; }
        .btn-save { background-color: #38bdf8; color: #0f172a; font-weight: 700; padding: 0.75rem 1.5rem; border-radius: 0.5rem; border: none; cursor: pointer; }

        #editor-container { background-color: #fff; color: #111; border-radius: 0.5rem; }
        .ql-toolbar { border-top-left-radius: 0.5rem; border-top-right-radius: 0.5rem; }
        .ql-container { border-bottom-left-radius: 0.5rem; border-bottom-right-radius: 0.5rem; min-height: 400px; font-size: 16px; }

        .ql-snow .ql-toolbar button.ql-customFontSize { width: auto; padding: 0 6px; }
        .ql-snow .ql-toolbar button.ql-customFontSize:after { content: "px ..."; font-size: 12px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <div class="flex justify-between items-center border-b border-gray-700 pb-4 mb-8">
            <h1 class="text-xl md:text-2xl font-bold text-sky-400">Редактирование: <?php echo htmlspecialchars($page['title']); ?></h1>
            <a href="pages_management.php" class="bg-gray-600 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded-lg">Назад к списку</a>
        </div>
        <div class="content-box">
            <form id="edit-form" method="POST" action="page_edit.php?id=<?php echo $page_id; ?>">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="title" class="form-label">Заголовок страницы</label>
                        <input type="text" id="title" name="title" class="form-input" value="<?php echo htmlspecialchars($page['title']); ?>" required>
                    </div>
                    <div>
                        <label for="slug" class="form-label">URL (slug)</label>
                        <input type="text" id="slug" name="slug" class="form-input font-mono" value="<?php echo htmlspecialchars($page['slug']); ?>" <?php echo $page['is_deletable'] ? '' : 'readonly'; ?>>
                         <?php if (!$page['is_deletable']): ?>
                            <p class="text-xs text-amber-500 mt-1">URL системных страниц менять нельзя.</p>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="mb-6">
                    <label class="form-label">Содержимое страницы</label>
                    <div id="editor-container"></div>
                    <input type="hidden" name="content" id="content-input">
                </div>
                <div class="flex items-center mb-6">
                    <input type="checkbox" id="is_in_menu" name="is_in_menu" class="form-checkbox" <?php echo $page['is_in_menu'] ? 'checked' : ''; ?>>
                    <label for="is_in_menu" class="ml-3 form-label">Показывать в главном меню</label>
                </div>
                <div class="mt-8 border-t border-gray-700 pt-6">
                    <button type="submit" class="btn-save">Сохранить изменения</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // --- QUILL INITIALIZATION SCRIPT ---

        // 1. Register modules and formats
        Quill.register('modules/imageResize', ImageResize);
        const Size = Quill.import('attributors/style/size');
        Size.whitelist = ['8px', '9px', '10px', '11px', '12px', '14px', '16px', '18px', '24px', '30px', '36px', '48px', '60px', '72px'];
        Quill.register(Size, true);

        // 2. Define custom handler for font size
        function customFontSizeHandler() {
            const range = this.quill.getSelection();
            if (range) {
                let size = prompt('Введите желаемый размер шрифта в пикселях (например, 21):');
                if (size) {
                    size = parseInt(size.replace('px', '').trim(), 10);
                    if (!isNaN(size) && size > 0) {
                        this.quill.format('size', size + 'px');
                    }
                }
            }
        }

        // 3. Define the toolbar
         const customColorPalette = [ '#0f172a', '#38bdf8', '#fbbf24', '#e2e8f0', '#94a3b8', '#475569', '#1e293b', '#000000', '#e60000', '#ff9900', '#ffff00', '#008a00', '#0066cc', '#9933ff', '#ffffff', '#facccc', '#ffebcc', '#ffffcc', '#cce8cc', '#cce0f5', '#ebd6ff', '#bbbbbb', '#f06666', '#ffc266', '#ffff66', '#66b966', '#66a3e0', '#c285ff', '#888888', '#a10000', '#b26b00', '#b2b200', '#006100', '#0047b2', '#6b24b2', '#444444', '#5c0000', '#794800', '#797900', '#003d00', '#002979', '#481879' ];
        const toolbarOptions = [
            [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
            [{ 'font': [] }],
            [{ 'size': Size.whitelist }],
            ['customFontSize'],
            ['bold', 'italic', 'underline', 'strike'],
            ['blockquote', 'code-block'],
            [{ 'list': 'ordered'}, { 'list': 'bullet' }],
            [{ 'indent': '-1'}, { 'indent': '+1' }],
            [{ 'align': [] }],
            [{ 'color': customColorPalette }, { 'background': customColorPalette }],
            ['link', 'image', 'video'],
            ['clean']
        ];

        // 4. Initialize Quill
        const quill = new Quill('#editor-container', {
            theme: 'snow',
            modules: {
                imageResize: {
                     displaySize: true
                },
                toolbar: {
                    container: toolbarOptions,
                    handlers: {
                        'customFontSize': customFontSizeHandler,
                        // --- Изначальная версия НЕ имела кастомного обработчика загрузки изображений ---
                    }
                }
            }
        });

        // 5. Load initial content and set up form submission
        const initialContent = <?php echo json_encode($page['content']); ?>;
        quill.root.innerHTML = initialContent;

        const form = document.getElementById('edit-form');
        form.onsubmit = function() {
            const contentInput = document.getElementById('content-input');
            contentInput.value = quill.root.innerHTML;
        };
    </script>
</body>
</html>
<?php ob_end_flush(); ?>