<?php
ob_start();
require __DIR__ . '/config.php';

// Проверяем, вошел ли пользователь в систему
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

// Получаем ID заявки из URL
$booking_id = $_GET['id'] ?? null;
if (!$booking_id) {
    die("Ошибка: ID заявки не указан.");
}

// Получаем все данные о конкретной заявке из базы
$stmt = $pdo->prepare("SELECT * FROM bookings WHERE id = ?");
$stmt->execute([$booking_id]);
$booking = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$booking) {
    die("Заявка не найдена.");
}

// Обработка смены статуса
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_status'])) {
    $new_status = $_POST['status'];
    $update_stmt = $pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?");
    $update_stmt->execute([$new_status, $booking_id]);
    // Перезагружаем страницу, чтобы увидеть новый статус
    header('Location: booking_view.php?id=' . $booking_id);
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Просмотр Заявки №<?php echo htmlspecialchars($booking['id']); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #0f172a; font-family: 'Inter', sans-serif; color: #e2e8f0; }
        .container { max-width: 800px; margin: 2rem auto; padding: 2rem; }
        .header h1 { font-size: 1.875rem; font-weight: 700; color: #38bdf8; }
        .back-link { background-color: #475569; padding: 0.5rem 1rem; border-radius: 0.5rem; text-decoration: none; font-weight: 600; }
        .content-box { background-color: #1e293b; padding: 2rem; border-radius: 0.75rem; }
        .field-label { color: #94a3b8; font-size: 0.9em; }
        .field-value { font-size: 1.1em; font-weight: 500; }
        .status-select { background-color: #334155; border: 1px solid #475569; }
        .btn-update { background-color: #fbbf24; color: #0f172a; font-weight: 700; }
    </style>
</head>
<body>
    <div class="container">
        <div class="flex justify-between items-center border-b border-gray-700 pb-4 mb-8">
            <h1>Заявка №<?php echo htmlspecialchars($booking['id']); ?></h1>
            <a href="bookings_management.php" class="back-link">Назад к списку</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="md:col-span-2 space-y-6">
                <div class="content-box">
                    <h2 class="text-xl font-bold text-accent-sky mb-4">Информация о заказчике</h2>
                    <p><span class="field-label">Имя:</span> <span class="field-value"><?php echo htmlspecialchars($booking['name']); ?></span></p>
                    <p><span class="field-label">Email:</span> <span class="field-value"><?php echo htmlspecialchars($booking['email']); ?></span></p>
                    <p><span class="field-label">Телефон:</span> <span class="field-value"><?php echo htmlspecialchars($booking['phone']); ?></span></p>
                </div>
                <div class="content-box">
                    <h2 class="text-xl font-bold text-accent-sky mb-4">Детали полета</h2>
                    <p><span class="field-label">Тип полета:</span> <span class="field-value"><?php echo htmlspecialchars($booking['flight_type']); ?></span></p>
                    <p><span class="field-label">Желаемая дата:</span> <span class="field-value"><?php echo !empty($booking['flight_date']) ? date('d.m.Y', strtotime($booking['flight_date'])) : 'Не указана'; ?></span></p>
                    <p><span class="field-label">Место вылета:</span> <span class="field-value"><?php echo htmlspecialchars($booking['departure_point']); ?></span></p>
                    <p><span class="field-label">Место прилета:</span> <span class="field-value"><?php echo htmlspecialchars($booking['arrival_point']); ?></span></p>
                    <p><span class="field-label">Кол-во пассажиров:</span> <span class="field-value"><?php echo htmlspecialchars($booking['passengers']); ?></span></p>
                    <p><span class="field-label">Вес багажа, кг:</span> <span class="field-value"><?php echo htmlspecialchars($booking['baggage_weight']); ?></span></p>
                    <p><span class="field-label">Тип вертолета:</span> <span class="field-value"><?php echo htmlspecialchars($booking['helicopter_type']); ?></span></p>
                </div>
                <div class="content-box">
                      <h2 class="text-xl font-bold text-accent-sky mb-4">Комментарии</h2>
                      <p class="whitespace-pre-wrap"><?php echo htmlspecialchars($booking['comments']); ?></p>
                </div>
            </div>
            <div class="md:col-span-1">
                <div class="content-box">
                    <h2 class="text-xl font-bold text-accent-sky mb-4">Статус заявки</h2>
                    <form method="POST" action="booking_view.php?id=<?php echo $booking_id; ?>">
                        <select name="status" class="w-full p-2 rounded-lg status-select mb-4">
                            <option value="Новая" <?php if($booking['status'] == 'Новая') echo 'selected'; ?>>Новая</option>
                            <option value="Подтверждена" <?php if($booking['status'] == 'Подтверждена') echo 'selected'; ?>>Подтверждена</option>
                            <option value="Отменена" <?php if($booking['status'] == 'Отменена') echo 'selected'; ?>>Отменена</option>
                        </select>
                        <button type="submit" name="change_status" class="w-full p-2 rounded-lg btn-update">Обновить статус</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php
ob_end_flush();
?>