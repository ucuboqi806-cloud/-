<?php
// Запускаем сессию, чтобы получить доступ к переменным сессии
session_start();

// Уничтожаем все переменные сессии
$_SESSION = array();

// Если используется cookie для сессии, удаляем и его
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Уничтожаем саму сессию
session_destroy();

// Перенаправляем пользователя на страницу входа
header("Location: login.php");
exit; // Важно завершить выполнение скрипта после редиректа
?>
