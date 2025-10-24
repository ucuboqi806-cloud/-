<?php
ob_start();
require 'config.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

// Получаем все вертолеты из базы данных
$stmt = $pdo->query("SELECT * FROM fleet ORDER BY id ASC");
$helicopters = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление Флотом</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Стили дублируются для простоты */
        body { background-color: #0f172a; font-family: 'Inter', sans-serif; color: #e2e8f0; }
        .container { max-width: 1200px; margin: 2rem auto; padding: 2rem; }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #334155; padding-bottom: 1rem; margin-bottom: 2rem; }
        .header h1 { font-size: 1.875rem; font-weight: 700; color: #38bdf8; }
        .back-link { background-color: #475569; padding: 0.5rem 1rem; border-radius: 0.5rem; text-decoration: none; transition: background-color 0.2s; font-weight: 600; }
        .back-link:hover { background-color: #64748b; }
        .content-box { background-color: #1e293b; padding: 2rem; border-radius: 0.75rem; }
        .btn-add { display: inline-block; background-color: #38bdf8; color: #0f172a; font-weight: 700; padding: 0.75rem 1.5rem; border-radius: 0.5rem; text-decoration: none; transition: background-color 0.2s; }
        .btn-add:hover { background-color: #0ea5e9; }
        .btn-edit { color: #38bdf8; transition: color 0.2s; }
        .btn-edit:hover { color: #7dd3fc; }
        .btn-delete { color: #f87171; transition: color 0.2s; }
        .btn-delete:hover { color: #fb923c; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Управление Флотом</h1>
            <a href="admin.php" class="back-link">Назад в Панель</a>
        </div>

        <div class="content-box">
            <div class="mb-6">
                <a href="fleet_add.php" class="btn-add">Добавить новый вертолет</a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="border-b border-gray-600">
                        <tr>
                            <th class="p-4 text-left text-sm font-semibold text-gray-400">ID</th>
                            <th class="p-4 text-left text-sm font-semibold text-gray-400">Название</th>
                            <th class="p-4 text-left text-sm font-semibold text-gray-400">Вместимость</th>
                            <th class="p-4 text-left text-sm font-semibold text-gray-400">Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($helicopters as $heli): ?>
                        <tr class="border-b border-gray-700">
                            <td class="p-4"><?php echo htmlspecialchars($heli['id']); ?></td>
                            <td class="p-4 font-semibold"><?php echo htmlspecialchars($heli['name']); ?></td>
                            <td class="p-4"><?php echo htmlspecialchars($heli['capacity']); ?></td>
                            <td class="p-4 space-x-4">
                                <a href="fleet_edit.php?id=<?php echo $heli['id']; ?>" class="font-bold btn-edit">Редактировать</a>
                                <a href="fleet_delete.php?id=<?php echo $heli['id']; ?>" class="font-bold btn-delete" onclick="return confirm('Вы уверены, что хотите удалить этот вертолет?');">Удалить</a>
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
<?php
ob_end_flush();
?>