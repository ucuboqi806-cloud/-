<?php
// File: mail_handler.php (Updated)

// Enable error reporting for debugging ONLY during development
// ini_set('display_errors', 1);
// error_reporting(E_ALL);

// Start output buffering
ob_start();

// Process the form only if it's a POST request
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Include the database configuration file using absolute path
    require __DIR__ . '/config.php';

    // --- COMMON DATA FOR ALL FORMS ---
    $name = strip_tags(trim($_POST["name"] ?? ''));
    $email = filter_var(trim($_POST["email"] ?? ''), FILTER_SANITIZE_EMAIL);
    $formType = $_POST["form_type"] ?? 'contact';

    // --- COMMON EMAIL SETTINGS (Get recipient from DB settings if available) ---
    try {
        $stmt_settings = $pdo->query("SELECT setting_key, setting_value FROM site_settings WHERE setting_key = 'email'");
        $settings_raw = $stmt_settings->fetchAll(PDO::FETCH_KEY_PAIR);
        $recipient_email_from_db = $settings_raw['email'] ?? null;
    } catch (PDOException $e) {
        $recipient_email_from_db = null; // Fallback if DB error
        error_log("Mail Handler DB Error fetching recipient email: " . $e->getMessage());
    }

    $recipient = !empty($recipient_email_from_db) && filter_var($recipient_email_from_db, FILTER_VALIDATE_EMAIL)
                 ? $recipient_email_from_db
                 : "flybarents@yandex.com"; // Fallback email

    $sender_name = "BarentsFly Website";
    // Sanitize SERVER_NAME before using it
    $server_name = filter_var($_SERVER['SERVER_NAME'] ?? 'barentsfly.com', FILTER_SANITIZE_URL);
    $sender_email = "no-reply@" . $server_name;

    $subject = '';
    $email_content = '';
    $headers = '';

    // --- LOGIC FOR THE "CONTACT" FORM ---
    if ($formType === 'contact') {
        $message = trim($_POST["message"] ?? '');
        if (empty($name) || empty($message) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo "Пожалуйста, заполните все обязательные поля корректно.";
            exit;
        }

        $subject = "Новый вопрос с сайта BarentsFly от $name";

        // Create a plain text email
        $email_content = "Письмо отправлено со страницы 'Контакты'\n=====================================\n\n";
        $email_content .= "Имя: $name\n";
        $email_content .= "Email для ответа: $email\n\n";
        $email_content .= "Сообщение:\n$message\n";

        // Build headers for a plain text email
        $headers = "From: =?UTF-8?B?".base64_encode($sender_name)."?= <$sender_email>\r\n";
        $headers .= "Reply-To: $name <$email>\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion(); // Add X-Mailer header

        // Send the email
        if (mail($recipient, '=?UTF-8?B?'.base64_encode($subject).'?=', $email_content, $headers)) {
            http_response_code(200);
            echo "Спасибо! Ваше сообщение отправлено. В ближайшее время с вами обязательно свяжутся.";
        } else {
            http_response_code(500);
            echo "Ошибка сервера при отправке письма. Пожалуйста, попробуйте позже или свяжитесь с нами напрямую.";
            error_log("Mail Handler Error: Failed to send contact form email. Recipient: $recipient"); // Log error
        }
        exit;

    // --- LOGIC FOR THE "BOOKING" FORM ---
    } elseif ($formType === 'booking') {
        $phone = strip_tags(trim($_POST["phone"] ?? ''));
        $date = !empty($_POST["date"]) ? strip_tags(trim($_POST["date"])) : null;
        $flight_type = strip_tags(trim($_POST["flight_type"] ?? ''));
        $departure_point = strip_tags(trim($_POST["departure_point"] ?? ''));
        $arrival_point = strip_tags(trim($_POST["arrival_point"] ?? ''));
        $passengers = !empty($_POST["passengers"]) ? filter_var($_POST["passengers"], FILTER_SANITIZE_NUMBER_INT) : null;
        $baggage_weight = isset($_POST["baggage_weight"]) && $_POST["baggage_weight"] !== '' ? filter_var($_POST["baggage_weight"], FILTER_SANITIZE_NUMBER_INT) : null; // Handle 0 correctly
        $helicopter_type = strip_tags(trim($_POST["helicopter_type"] ?? ''));
        $comments = trim($_POST["comments"] ?? '');

        if (empty($name) || empty($phone) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo "Пожалуйста, заполните все обязательные поля (Имя, Телефон, Email) корректно.";
            exit;
        }

        // Generate a secure token for viewing the booking
        try {
             $token = bin2hex(random_bytes(16)); // 16 bytes = 32 hex chars
        } catch (Exception $e) {
             // Fallback if random_bytes fails (rare)
             $token = md5(uniqid(rand(), true));
             error_log("Mail Handler Warning: random_bytes failed, using md5 fallback for token.");
        }


        try {
            $sql = "INSERT INTO bookings (name, email, phone, flight_date, flight_type, departure_point, arrival_point, passengers, baggage_weight, helicopter_type, comments, view_token, status, created_at)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Новая', NOW())";
            $stmt = $pdo->prepare($sql);
            // PDO automatically handles null correctly for optional fields like date, passengers, baggage
            $stmt->execute([$name, $email, $phone, $date, $flight_type, $departure_point, $arrival_point, $passengers, $baggage_weight, $helicopter_type, $comments, $token]);
            $booking_id = $pdo->lastInsertId();
        } catch (PDOException $e) {
            http_response_code(500);
            echo "Ошибка сохранения заявки в базу данных. Пожалуйста, попробуйте позже.";
            error_log("Mail Handler DB Error saving booking: " . $e->getMessage()); // Log detailed error
            exit;
        }

        // Generate the view link
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
        $domain_name = $server_name; // Use sanitized server name
        $view_link = $protocol . $domain_name . '/print_booking.php?id=' . $booking_id . '&token=' . $token;

        $subject = "!!! НОВАЯ ЗАЯВКА №{$booking_id} от $name !!!";

        // Create a beautiful HTML email
        $email_content = "<html><body style='font-family: Arial, sans-serif; color: #333;'>";
        $email_content .= "<h2 style='color: #0284c7;'>Новая заявка №{$booking_id} с сайта BarentsFly</h2>";
        $email_content .= "<p><strong>Имя:</strong> " . htmlspecialchars($name) . "</p>";
        $email_content .= "<p><strong>Телефон:</strong> " . htmlspecialchars($phone) . "</p>";
        $email_content .= "<p><strong>Email:</strong> " . htmlspecialchars($email) . "</p>";
        $email_content .= "<hr style='border: none; border-top: 1px solid #e5e7eb; margin: 20px 0;'>";
        // --- Display all booking details nicely ---
        $email_content .= "<p><strong>Желаемая дата:</strong> " . (!empty($date) ? date('d.m.Y', strtotime($date)) : 'Не указана') . "</p>";
        $email_content .= "<p><strong>Тип полета:</strong> " . htmlspecialchars($flight_type) . "</p>";
        $email_content .= "<p><strong>Место вылета:</strong> " . htmlspecialchars($departure_point ?: 'Не указано') . "</p>";
        $email_content .= "<p><strong>Место прилета:</strong> " . htmlspecialchars($arrival_point ?: 'Не указано') . "</p>";
        $email_content .= "<p><strong>Пассажиров:</strong> " . htmlspecialchars($passengers ?: 'Не указано') . "</p>";
        $email_content .= "<p><strong>Вес багажа, кг:</strong> " . (isset($baggage_weight) ? htmlspecialchars($baggage_weight) : 'Не указан') . "</p>";
        $email_content .= "<p><strong>Тип вертолета:</strong> " . htmlspecialchars($helicopter_type ?: 'Любой подходящий') . "</p>";
        $email_content .= "<p><strong>Комментарии:</strong><br>" . (!empty($comments) ? nl2br(htmlspecialchars($comments)) : 'Нет') . "</p>";
        // --- End booking details ---
        $email_content .= "<hr style='border: none; border-top: 1px solid #e5e7eb; margin: 20px 0;'>";
        $email_content .= "<p style='margin-top: 20px;'>Для просмотра и печати полной заявки, пожалуйста, нажмите на кнопку ниже:</p>";
        $email_content .= "<a href='" . htmlspecialchars($view_link) . "' style='display: inline-block; padding: 10px 20px; background-color: #0ea5e9; color: #ffffff; text-decoration: none; border-radius: 5px; font-weight: bold; margin-top: 10px;'>Открыть / Распечатать Заявку №{$booking_id}</a>";
        $email_content .= "<p style='margin-top: 30px; font-size: 12px; color: #6b7280;'>Это письмо отправлено автоматически с сайта $domain_name</p>";
        $email_content .= "</body></html>";

        // Build headers for an HTML email
        $headers = "From: =?UTF-8?B?".base64_encode($sender_name)."?= <$sender_email>\r\n";
        $headers .= "Reply-To: $name <$email>\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion();

        if (mail($recipient, '=?UTF-8?B?'.base64_encode($subject).'?=', $email_content, $headers)) {
            http_response_code(200);
            echo "Спасибо! Ваша заявка №{$booking_id} принята. Мы скоро с вами свяжемся.";
        } else {
            http_response_code(500);
            echo "Ошибка сервера при отправке письма-уведомления. Ваша заявка сохранена (№{$booking_id}), но пожалуйста, свяжитесь с нами для подтверждения.";
            error_log("Mail Handler Error: Failed to send booking form email notification for ID {$booking_id}. Recipient: $recipient"); // Log error
        }
        exit;
    } else {
        // Unknown form type
        http_response_code(400);
        echo "Неизвестный тип формы.";
        error_log("Mail Handler Error: Unknown form_type received: " . $formType);
        exit;
    }

} else {
    // If not a POST request, redirect or show an error
    http_response_code(405); // Method Not Allowed
    echo "Доступ запрещен.";
    exit;
}

// End output buffering and flush output
ob_end_flush();
?>