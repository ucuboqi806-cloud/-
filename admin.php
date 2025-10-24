<?php
ob_start();
require __DIR__ . '/config.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Панель Управления</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #0f172a; font-family: 'Inter', sans-serif; color: #e2e8f0; }
        .container { max-width: 1200px; margin: 2rem auto; padding: 2rem; }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #334155; padding-bottom: 1rem; margin-bottom: 2rem; }
        .header h1 { font-size: 1.875rem; font-weight: 700; color: #38bdf8; }
        .logout-btn { background-color: #fbbf24; color: #0f172a; font-weight: 700; padding: 0.5rem 1rem; border-radius: 0.5rem; text-decoration: none; transition: background-color 0.2s; }
        .logout-btn:hover { background-color: #f59e0b; }
        .content-box { background-color: #1e293b; padding: 2rem; border-radius: 0.75rem; }
        .nav-link { background-color: #334155; color: #e2e8f0; padding: 1rem; border-radius: 0.5rem; text-decoration: none; display: block; margin-bottom: 1rem; font-weight: 600; transition: background-color 0.2s; }
        .nav-link:hover { background-color: #475569; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Панель Управления BarentsFly</h1>
            <a href="logout.php" class="logout-btn">Выйти</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <aside>
                <nav>
                    <a href="pages_management.php" class="nav-link">Управление страницами</a>
                    <a href="theme_management.php" class="nav-link">Управление дизайном</a>
                    <hr class="border-gray-600 my-4">
                    <a href="bookings_management.php" class="nav-link">Управление бронью</a>
                    <a href="fleet_management.php" class="nav-link">Управление флотом</a>
                    <a href="locations_management.php" class="nav-link">Управление местами</a>
                    <a href="testimonials_management.php" class="nav-link">Управление отзывами</a>
                    <a href="settings_management.php" class="nav-link">Настройки (Контакты)</a>
                </nav>
            </aside>

            <main class="md:col-span-3">
                <div class="content-box">
                    <h2 class="text-2xl font-bold mb-4">Добро пожаловать, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
                    <p>Выберите раздел в меню слева для начала работы.</p>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
<?php
ob_end_flush();
?>