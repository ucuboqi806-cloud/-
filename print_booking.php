<?php
// File: print_booking.php (Updated)

// Start output buffering
ob_start();

// Include config using absolute path, but DO NOT start session for public access
require __DIR__ . '/config.php';

// Get ID and token from URL
$booking_id = $_GET['id'] ?? null;
$token = $_GET['token'] ?? null;

// Validate ID and token
if (!$booking_id || !filter_var($booking_id, FILTER_VALIDATE_INT) || !$token || !ctype_xdigit($token) || strlen($token) < 32) { // Basic token format check
    // Don't reveal specific errors for security
    die("Ошибка: Неверная или неполная ссылка на заявку.");
}

// Fetch booking from the database using ID and token
try {
    $stmt = $pdo->prepare("SELECT * FROM bookings WHERE id = ? AND view_token = ?");
    $stmt->execute([$booking_id, $token]);
    $booking = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
     error_log("Print Booking DB Error: " . $e->getMessage()); // Log error
     die("Ошибка сервера при получении данных заявки. Пожалуйста, попробуйте позже.");
}

// If booking not found or token mismatch
if (!$booking) {
    die("Ошибка: Заявка не найдена или ссылка устарела. Пожалуйста, обратитесь к менеджеру.");
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Заявка №<?php echo htmlspecialchars($booking['id']); ?> - BarentsFly</title>
    <script src="https://cdn.tailwindcss.com"></script> <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #e5e7eb; /* Light gray background outside the page */
            color: #1f2937; /* Darker text for print */
            line-height: 1.6;
        }
        .print-page {
            width: 210mm; /* A4 width */
            min-height: 270mm; /* Slightly less than A4 height to prevent extra blank pages */
            padding: 20mm;
            margin: 15mm auto; /* Center page */
            background: white;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            font-size: 11pt; /* Standard print size */
        }
        .field-group {
            margin-bottom: 1.25rem; /* ~20px */
            padding-bottom: 0.5rem; /* ~8px */
            border-bottom: 1px solid #d1d5db; /* Lighter border */
        }
        .field-group:last-child {
            margin-bottom: 0;
            border-bottom: none;
        }
        .field-label {
            color: #6b7280; /* Gray label */
            font-size: 0.85em; /* Smaller label */
            display: block;
            margin-bottom: 2px;
        }
        .field-value {
            font-weight: 500; /* Medium weight value */
            min-height: 1.5em; /* Ensure space even if empty */
            word-wrap: break-word; /* Prevent long text overflow */
        }
         .field-value.italic-placeholder {
             font-style: italic;
             color: #9ca3af; /* Lighter placeholder */
             font-weight: 400;
         }
        .print-header h1 {
            font-size: 1.5rem; /* ~24pt */
            font-weight: 700;
            text-align: center;
            color: #111827;
        }
         .print-header h2 {
            font-size: 1rem; /* ~16pt */
            text-align: center;
            color: #4b5563;
            margin-bottom: 2rem; /* ~32px */
         }
         .comments-section {
             margin-top: 1.5rem; /* ~24px */
         }
         .comments-box {
             margin-top: 0.5rem;
             padding: 0.75rem; /* ~12px */
             border: 1px solid #e5e7eb;
             border-radius: 4px;
             background-color: #f9fafb; /* Very light gray */
             min-height: 80px;
             font-size: 0.95em;
             white-space: pre-wrap; /* Preserve line breaks */
         }
         .signatures {
             margin-top: 4rem; /* ~64px */
             padding-top: 1rem;
             border-top: 1px solid #d1d5db;
             font-size: 0.9em;
             color: #4b5563;
         }
         .signature-line {
             margin-top: 3rem; /* ~48px */
             border-top: 1px solid #6b7280;
             padding-top: 0.5rem;
         }

        @media print {
            body, .print-page {
                margin: 0;
                padding: 0; /* Remove padding for print */
                box-shadow: none;
                background: white;
                 font-size: 10pt; /* Slightly smaller for print margins */
            }
             .print-page {
                 /* Adjust padding specifically for print if needed */
                 padding: 15mm; /* Reduce padding slightly for print */
                 min-height: 277mm; /* Adjust if needed */
             }
            .print-hide {
                display: none !important; /* Ensure buttons/links are hidden */
            }
             /* Avoid breaking inside sections if possible */
            .field-group, .comments-section, .signatures > div {
                 page-break-inside: avoid;
            }
             .signatures {
                 margin-top: 3rem; /* Reduce space before signatures in print */
             }
        }
    </style>
</head>
<body onload="window.print()"> <div class="text-center my-4 print-hide">
        <p class="mb-4 text-sm text-gray-700">Документ готов к печати. Если окно печати не появилось, нажмите кнопку.</p>
        <button onclick="window.print()" class="bg-sky-600 hover:bg-sky-700 text-white font-bold py-2 px-5 rounded text-sm shadow">
            Распечатать
        </button>
        <a href="javascript:window.close()" class="ml-4 text-sm text-gray-600 hover:text-gray-800 underline">Закрыть окно</a>
    </div>

    <div class="print-page">
        <div class="print-header">
            <h1>Заявка на организацию рейса</h1>
            <h2>№ <?php echo htmlspecialchars($booking['id']); ?> от <?php echo date('d.m.Y', strtotime($booking['created_at'])); ?></h2>
        </div>

        <div class="field-group">
            <span class="field-label">Заказчик (ФИО / Наименование):</span>
            <div class="field-value"><?php echo htmlspecialchars($booking['name']); ?></div>
        </div>
        <div class="grid grid-cols-2 gap-x-6">
            <div class="field-group">
                <span class="field-label">Телефон:</span>
                <div class="field-value"><?php echo htmlspecialchars($booking['phone']); ?></div>
            </div>
            <div class="field-group">
                <span class="field-label">Электронный адрес:</span>
                <div class="field-value"><?php echo htmlspecialchars($booking['email']); ?></div>
            </div>
        </div>

         <div class="field-group">
            <span class="field-label">Характер полета:</span>
            <div class="field-value"><?php echo htmlspecialchars($booking['flight_type']); ?></div>
        </div>

        <div class="grid grid-cols-2 gap-x-6">
             <div class="field-group">
                <span class="field-label">Дата вылета:</span>
                <div class="field-value"><?php echo !empty($booking['flight_date']) ? date('d.m.Y', strtotime($booking['flight_date'])) : '<span class="italic-placeholder">Не указана</span>'; ?></div>
            </div>
             <div class="field-group">
                <span class="field-label">Время вылета (МСК):</span>
                <div class="field-value"><span class="italic-placeholder">Уточняется</span></div> </div>
            <div class="field-group">
                <span class="field-label">Место вылета:</span>
                <div class="field-value"><?php echo !empty($booking['departure_point']) ? htmlspecialchars($booking['departure_point']) : '<span class="italic-placeholder">Не указано</span>'; ?></div>
            </div>
            <div class="field-group">
                <span class="field-label">Место прилета:</span>
                <div class="field-value"><?php echo !empty($booking['arrival_point']) ? htmlspecialchars($booking['arrival_point']) : '<span class="italic-placeholder">Не указано</span>'; ?></div>
            </div>
        </div>

        <div class="grid grid-cols-3 gap-x-6">
            <div class="field-group">
                <span class="field-label">Пассажиров:</span>
                <div class="field-value"><?php echo !empty($booking['passengers']) ? htmlspecialchars($booking['passengers']) : '<span class="italic-placeholder">Не указано</span>'; ?></div>
            </div>
             <div class="field-group">
                <span class="field-label">Багаж, вес (кг):</span>
                 <div class="field-value"><?php echo isset($booking['baggage_weight']) ? htmlspecialchars($booking['baggage_weight']) : '<span class="italic-placeholder">Не указан</span>'; ?></div>
            </div>
             <div class="field-group">
                <span class="field-label">Тип ВС:</span>
                <div class="field-value"><?php echo !empty($booking['helicopter_type']) ? htmlspecialchars($booking['helicopter_type']) : '<span class="italic-placeholder">Любой / Уточняется</span>'; ?></div>
            </div>
        </div>

        <div class="comments-section field-group">
             <span class="field-label">Дополнительные комментарии и пожелания:</span>
             <div class="comments-box">
                 <?php echo !empty($booking['comments']) ? nl2br(htmlspecialchars($booking['comments'])) : '<span class="italic-placeholder">Нет комментариев.</span>'; ?>
             </div>
        </div>

        <div class="signatures grid grid-cols-2 gap-x-12">
             <div>
                <span class="field-label">Заказчик:</span>
                <div class="signature-line">/ <?php echo htmlspecialchars($booking['name']); ?> /</div>
            </div>
             <div>
                 <span class="field-label">Исполнитель (Представитель BarentsFly):</span>
                 <div class="signature-line">/ _________________________ /</div>
             </div>
        </div>
    </div>

</body>
</html>
<?php
// End output buffering and flush output
ob_end_flush();
?>