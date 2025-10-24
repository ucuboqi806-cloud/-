<?php
// File: login.php (Updated)
// Place ob_start() at the very beginning to avoid "headers already sent" errors
ob_start();
require __DIR__ . '/config.php'; // Use absolute path for reliability
$error_message = '';

// Redirect if already logged in
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header('Location: admin.php');
    exit;
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty(trim($_POST["username"])) || empty(trim($_POST["password"]))) {
        $error_message = 'Пожалуйста, введите имя пользователя и пароль.';
    } else {
        $username = trim($_POST["username"]);
        $password = trim($_POST["password"]);

        try {
            $stmt = $pdo->prepare("SELECT id, username, password FROM admins WHERE username = ?");
            $stmt->execute([$username]);

            if ($stmt->rowCount() == 1) {
                $user = $stmt->fetch();
                if (password_verify($password, $user['password'])) {
                    // Authentication successful
                    session_regenerate_id(true); // Regenerate session ID for security
                    $_SESSION['loggedin'] = true;
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['id'] = $user['id'];

                    // FIX: Force session save before redirect
                    session_write_close();

                    // Redirect to the admin page
                    header('Location: admin.php');
                    exit(); // Stop script execution after redirect
                } else {
                    $error_message = 'Неверное имя пользователя или пароль.';
                }
            } else {
                $error_message = 'Неверное имя пользователя или пароль.';
            }
        } catch (PDOException $e) {
             $error_message = 'Ошибка базы данных: ' . $e->getMessage();
             // In a production environment, you might log this error instead of showing details
             error_log("Login DB Error: " . $e->getMessage());
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход в Панель Управления</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Use styles similar to the admin panel but centered */
        body { background-color: #0f172a; font-family: 'Inter', sans-serif; display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 1rem; }
        .login-card { background-color: #1e293b; padding: 2rem; border-radius: 0.5rem; /* Match admin box radius */ box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06); width: 100%; max-width: 24rem; /* 384px */ }
        .login-card h1 { color: #38bdf8; /* Match admin header */ font-size: 1.25rem; /* Slightly smaller */ font-weight: 700; text-align: center; margin-bottom: 1.5rem; }
        .login-card .admin-form-label { display: block; margin-bottom: 0.5rem; font-weight: 500; color: #94a3b8; font-size: 0.875rem; }
        .login-card .admin-form-input { width: 100%; background-color: #334155; border: 1px solid #475569; border-radius: 0.375rem; padding: 0.6rem 0.8rem; color: #e2e8f0; font-size: 0.9rem; transition: border-color 0.2s, box-shadow 0.2s; margin-top: 0.25rem; margin-bottom: 1rem; }
        .login-card .admin-form-input:focus { outline: none; border-color: #38bdf8; box-shadow: 0 0 0 2px rgba(56, 189, 248, 0.4); }
        .login-card .admin-btn { /* Use admin button styles */ display: inline-block; font-weight: 600; padding: 0.6rem 1.2rem; border-radius: 0.375rem; text-decoration: none; transition: background-color 0.2s, border-color 0.2s, color 0.2s; font-size: 0.9rem; border: 1px solid transparent; width: 100%; cursor: pointer; }
        .login-card .admin-btn-warning { background-color: #f59e0b; color: #1e293b; }
        .login-card .admin-btn-warning:hover { background-color: #d97706; }
        .error-message { background-color: #991b1b; color: #fecaca; padding: 0.75rem 1rem; border-radius: 0.375rem; text-align: center; margin-bottom: 1.5rem; font-size: 0.875rem; }
    </style>
</head>
<body>
    <div class="login-card">
        <h1>BarentsFly | Вход в Панель</h1>

        <?php if (!empty($error_message)): ?>
            <div class="error-message">
                <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="post">
            <div>
                <label for="username" class="admin-form-label">Имя пользователя (Email):</label>
                <input type="text" id="username" name="username" class="admin-form-input" required value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
            </div>
            <div>
                <label for="password" class="admin-form-label">Пароль:</label>
                <input type="password" id="password" name="password" class="admin-form-input" required>
            </div>
            <button type="submit" class="admin-btn admin-btn-warning mt-4">Войти</button>
        </form>
    </div>
</body>
</html>
<?php
// End output buffering and flush output
ob_end_flush();
?>