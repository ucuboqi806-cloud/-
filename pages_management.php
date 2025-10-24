<?php
ob_start();
require __DIR__ . '/config.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

// Получаем все страницы из базы данных, сортируя их по порядку в меню
$stmt = $pdo->query("SELECT * FROM pages ORDER BY menu_order ASC");
$pages = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление Страницами</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #0f172a; font-family: 'Inter', sans-serif; color: #e2e8f0; }
        .container { max-width: 1200px; margin: 2rem auto; padding: 2rem; }
        .header h1 { font-size: 1.875rem; font-weight: 700; color: #38bdf8; }
        .back-link { background-color: #475569; padding: 0.5rem 1rem; border-radius: 0.5rem; text-decoration: none; font-weight: 600; }
        .content-box { background-color: #1e293b; padding: 2rem; border-radius: 0.75rem; }
        .btn-add { display: inline-block; background-color: #38bdf8; color: #0f172a; font-weight: 700; padding: 0.75rem 1.5rem; border-radius: 0.5rem; text-decoration: none; }
        .btn-edit { color: #38bdf8; }
        .btn-delete { color: #f87171; }
        .btn-disabled { color: #64748b; cursor: not-allowed; }
        .arrow-link { color: #94a3b8; transition: color 0.2s; }
        .arrow-link:hover { color: #e2e8f0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="flex justify-between items-center border-b border-gray-700 pb-4 mb-8">
            <h1>Управление Страницами</h1>
            <a href="admin.php" class="back-link">Назад в Панель</a>
        </div>

        <div class="content-box">
            <div class="mb-6">
                <a href="page_add.php" class="btn-add">Создать новую страницу</a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="border-b border-gray-600">
                        <tr>
                            <th class="p-4 text-left text-sm font-semibold text-gray-400 w-1/12">Порядок</th>
                            <th class="p-4 text-left text-sm font-semibold text-gray-400">Заголовок</th>
                            <th class="p-4 text-left text-sm font-semibold text-gray-400">URL (slug)</th>
                            <th class="p-4 text-left text-sm font-semibold text-gray-400">В меню</th>
                            <th class="p-4 text-left text-sm font-semibold text-gray-400">Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pages as $index => $page): ?>
                        <tr class="border-b border-gray-700">
                            <td class="p-4 text-center">
                                <div class="flex flex-col items-center justify-center h-full space-y-2">
                                    <?php if ($index > 0): ?>
                                    <a href="page_move.php?id=<?php echo $page['id']; ?>&dir=up" class="arrow-link" title="Переместить вверх">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z" clip-rule="evenodd" /></svg>
                                    </a>
                                    <?php else: ?>
                                        <div class="h-6 w-6"></div>
                                    <?php endif; ?>

                                    <?php if ($index < count($pages) - 1): ?>
                                    <a href="page_move.php?id=<?php echo $page['id']; ?>&dir=down" class="arrow-link" title="Переместить вниз">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                                    </a>
                                    <?php else: ?>
                                        <div class="h-6 w-6"></div>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="p-4 font-semibold"><?php echo htmlspecialchars($page['title']); ?></td>
                            <td class="p-4 text-gray-400 font-mono">/<?php echo htmlspecialchars($page['slug']); ?></td>
                            <td class="p-4">
                                <span class="px-2 py-1 text-xs font-bold rounded-full <?php echo $page['is_in_menu'] ? 'bg-green-700 text-green-200' : 'bg-gray-600 text-gray-300'; ?>">
                                    <?php echo $page['is_in_menu'] ? 'Да' : 'Нет'; ?>
                                </span>
                            </td>
                            <td class="p-4 space-x-4">
                                <a href="page_edit.php?id=<?php echo $page['id']; ?>" class="font-bold btn-edit">Редактировать</a>
                                <?php if ($page['is_deletable']): ?>
                                    <a href="page_delete.php?id=<?php echo $page['id']; ?>"
                                       class="font-bold btn-delete"
                                       onclick="return confirm('Вы уверены, что хотите безвозвратно удалить эту страницу?');">
                                        Удалить
                                    </a>
                                <?php else: ?>
                                    <span class="font-bold btn-disabled" title="Эту страницу нельзя удалить">Удалить</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
<?php ob_end_flush(); ?>