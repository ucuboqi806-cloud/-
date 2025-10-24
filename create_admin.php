<?php
// Включаем строгую отчетность об ошибках
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Подключаем конфигурацию базы данных
require __DIR__ . '/config.php';

// --- НАСТРОЙКИ НОВОГО АДМИНИСТРАТОРА ---
$newUsername = 'admin';
$newPassword = '555238';
// -----------------------------------------

// Хешируем пароль для безопасного хранения
$hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

try {
    // 1. Проверяем, существует ли уже таблица admins. Если нет - создаем.
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `admins` (
          `id` int(11) NOT NULL AUTO_INCREMENT,
          `username` varchar(50) NOT NULL,
          `password` varchar(255) NOT NULL,
          PRIMARY KEY (`id`),
          UNIQUE KEY `username` (`username`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
    ");

    // 2. НОВОЕ: Убеждаемся, что колонка для пароля имеет правильный размер (VARCHAR 255)
    // Это исправит проблему, если таблица уже существовала со старой структурой.
    $pdo->exec("ALTER TABLE admins MODIFY COLUMN password VARCHAR(255) NOT NULL");
    
    // 3. Готовим запрос на вставку/обновление пользователя.
    $stmt = $pdo->prepare(
        "INSERT INTO admins (username, password) VALUES (?, ?)
         ON DUPLICATE KEY UPDATE password = ?"
    );
    
    // Выполняем запрос
    $stmt->execute([$newUsername, $hashedPassword, $hashedPassword]);

    echo "<div style='font-family: sans-serif; padding: 20px; background-color: #dff0d8; border: 1px solid #d6e9c6; color: #3c763d; border-radius: 5px;'>";
    echo "<h1>Успешно!</h1>";
    echo "<p>Структура базы данных проверена и исправлена (при необходимости).</p>";
    echo "<p>Пользователь <strong>" . htmlspecialchars($newUsername) . "</strong> был успешно создан/обновлен.</p>";
    echo "<p>Теперь вы можете войти в <a href='login.php'>панель управления</a> с вашим новым паролем.</p>";
    echo "<p style='color: #a94442; font-weight: bold;'><strong>ВНИМАНИЕ:</strong> Не забудьте немедленно удалить этот файл (create_admin.php) с вашего сервера!</p>";
    echo "</div>";

} catch (PDOException $e) {
    echo "<div style='font-family: sans-serif; padding: 20px; background-color: #f2dede; border: 1px solid #ebccd1; color: #a94442; border-radius: 5px;'>";
    echo "<h1>Ошибка!</h1>";
    echo "<p>Не удалось выполнить операцию. Ошибка базы данных:</p>";
    echo "<pre>" . $e->getMessage() . "</pre>";
    echo "</div>";
}
?>

