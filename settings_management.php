<?php
ob_start();
require __DIR__ . '/config.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

// Processing form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $settings_to_update = [
        'phone'   => $_POST['phone'] ?? '',
        'email'   => $_POST['email'] ?? '',
        'address' => $_POST['address'] ?? ''
    ];

    // Use a more robust query that creates or updates settings
    $stmt = $pdo->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");

    foreach ($settings_to_update as $key => $value) {
        $stmt->execute([$key, $value, $value]);
    }

    // Set a session variable to trigger the notification
    $_SESSION['show_notification'] = [
        'message' => 'Настройки успешно сохранены!',
        'success' => 'true' // Note: This was a string 'true' in original
    ];

    // Redirect to the same page to show updated data and the notification
    header("Location: settings_management.php");
    exit;
}

// Fetch current settings
$stmt = $pdo->query("SELECT setting_key, setting_value FROM site_settings");
$settings_raw = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

$settings = [
    'phone' => $settings_raw['phone'] ?? '',
    'email' => $settings_raw['email'] ?? '',
    'address' => $settings_raw['address'] ?? '',
];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Настройки Сайта</title>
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
        .btn-save { display: inline-block; background-color: #38bdf8; color: #0f172a; font-weight: 700; padding: 0.75rem 1.5rem; border-radius: 0.5rem; text-decoration: none; transition: background-color 0.2s; border: none; cursor: pointer; }
        .btn-save:hover { background-color: #0ea5e9; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Настройки сайта (Контакты)</h1>
            <a href="admin.php" class="back-link">Назад в Панель</a>
        </div>

        <div class="content-box">
            <form method="POST" action="settings_management.php">
                <div class="space-y-6">
                    <div>
                        <label for="phone" class="form-label">Телефон</label>
                        <input type="text" id="phone" name="phone" class="form-input" value="<?php echo htmlspecialchars($settings['phone']); ?>" required>
                    </div>
                    <div>
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" class="form-input" value="<?php echo htmlspecialchars($settings['email']); ?>" required>
                    </div>
                     <div>
                        <label for="address" class="form-label">Адрес</label>
                        <input type="text" id="address" name="address" class="form-input" value="<?php echo htmlspecialchars($settings['address']); ?>" required>
                    </div>
                </div>

                <div class="mt-8 border-t border-gray-700 pt-6">
                    <button type="submit" class="btn-save">Сохранить настройки</button>
                </div>
            </form>
        </div>
    </div>

    <?php
        // --- Original file included footer.php here ---
        // if (session_status() == PHP_SESSION_NONE) { // Check might be needed depending on footer content
        //    session_start();
        // }
        // include 'footer.php';
    ?>
</body> </html>
<?php
ob_end_flush();
?>