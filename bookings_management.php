<?php
ob_start();
require __DIR__ . '/config.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

// Получаем все заявки из базы данных, самые новые - вверху
$stmt = $pdo->query("SELECT id, name, flight_date, status, created_at FROM bookings ORDER BY created_at DESC");
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление Бронированиями</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #0f172a; font-family: 'Inter', sans-serif; color: #e2e8f0; }
        .container { max-width: 1200px; margin: 2rem auto; padding: 2rem; }
        .header h1 { font-size: 1.875rem; font-weight: 700; color: #38bdf8; }
        .back-link { background-color: #475569; padding: 0.5rem 1rem; border-radius: 0.5rem; text-decoration: none; font-weight: 600; }
        .content-box { background-color: #1e293b; padding: 2rem; border-radius: 0.75rem; }
        .status-new { background-color: #ca8a04; color: #fefce8; }
        .status-confirmed { background-color: #166534; color: #dcfce7; }
        .status-canceled { background-color: #991b1b; color: #fee2e2; }
    </style>
</head>
<body>
    <div class="container">
        <div class="flex justify-between items-center border-b border-gray-700 pb-4 mb-8">
            <h1>Управление Бронированиями</h1>
            <a href="admin.php" class="back-link">Назад в Панель</a>
        </div>

        <div class="content-box">
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="border-b border-gray-600">
                        <tr>
                            <th class="p-4 text-left text-sm font-semibold text-gray-400">ID</th>
                            <th class="p-4 text-left text-sm font-semibold text-gray-400">Имя Клиента</th>
                            <th class="p-4 text-left text-sm font-semibold text-gray-400">Дата Заявки</th>
                            <th class="p-4 text-left text-sm font-semibold text-gray-400">Статус</th>
                            <th class="p-4 text-left text-sm font-semibold text-gray-400">Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($bookings)): ?>
                            <tr>
                                <td colspan="5" class="p-4 text-center text-gray-500">Заявок на бронирование пока нет.</td>
                            </tr>
                        <?php endif; ?>
                        <?php foreach ($bookings as $booking): ?>
                        <tr class="border-b border-gray-700">
                            <td class="p-4"><?php echo htmlspecialchars($booking['id']); ?></td>
                            <td class="p-4 font-semibold"><?php echo htmlspecialchars($booking['name']); ?></td>
                            <td class="p-4"><?php echo date('d.m.Y H:i', strtotime($booking['created_at'])); ?></td>
                            <td class="p-4">
                                <span class="px-2 py-1 text-xs font-bold rounded-full
                                    <?php
                                        if($booking['status'] == 'Новая') echo 'status-new';
                                        elseif($booking['status'] == 'Подтверждена') echo 'status-confirmed';
                                        elseif($booking['status'] == 'Отменена') echo 'status-canceled';
                                    ?>
                                ">
                                    <?php echo htmlspecialchars($booking['status']); ?>
                                </span>
                            </td>
                            <td class="p-4 space-x-4">
                                <a href="booking_view.php?id=<?php echo $booking['id']; ?>" class="font-bold text-accent-sky hover:underline">Просмотр</a>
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