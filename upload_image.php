<?php
// File: upload_image.php (Updated for Quill editor)

// Start session to potentially add user ID to filename or check permissions later
session_start();

// --- CONFIGURATION ---
// Directory for uploads (relative to this script's location)
$upload_dir_relative = 'images/content/';
// Maximum file size in bytes (e.g., 5MB)
$max_file_size = 5 * 1024 * 1024;
// Allowed MIME types (more reliable than extensions)
$allowed_mime_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
// Base URL for constructing the image link (adjust if needed, usually just '/')
$base_url = '/';
// --- END CONFIGURATION ---

// Set JSON header
header('Content-Type: application/json');

// --- Security Check (Optional but recommended) ---
/*
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    echo json_encode(['error' => 'Authentication required.']);
    http_response_code(403); // Forbidden
    exit;
}
*/
// --- End Security Check ---


// Check if a file was uploaded successfully
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $file = $_FILES['image'];

    // 1. Check file size
    if ($file['size'] > $max_file_size) {
        echo json_encode(['error' => 'Файл слишком большой. Макс. размер: ' . ($max_file_size / 1024 / 1024) . ' MB.']);
        http_response_code(400); // Bad Request
        exit;
    }

    // 2. Check MIME type using finfo (more reliable)
    try {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime_type = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mime_type, $allowed_mime_types)) {
            echo json_encode(['error' => 'Недопустимый тип файла. Разрешены: JPG, PNG, GIF, WEBP.']);
            http_response_code(400); // Bad Request
            exit;
        }
    } catch (Exception $e) {
         error_log("Finfo error during image upload: " . $e->getMessage());
         echo json_encode(['error' => 'Не удалось проверить тип файла.']);
         http_response_code(500); // Internal Server Error
         exit;
    }


    // 3. Create upload directory if it doesn't exist
    $upload_path_absolute = __DIR__ . '/' . rtrim($upload_dir_relative, '/'); // Absolute path
    if (!is_dir($upload_path_absolute)) {
        if (!@mkdir($upload_path_absolute, 0755, true)) { // Use @ to suppress warning if dir exists race condition
            // Check again if directory was created by another process just now
             if (!is_dir($upload_path_absolute)) {
                error_log("Failed to create upload directory: " . $upload_path_absolute);
                echo json_encode(['error' => 'Ошибка сервера: не удалось создать директорию для загрузки.']);
                http_response_code(500); // Internal Server Error
                exit;
            }
        }
    }

    // 4. Generate a unique filename to prevent overwrites and conflicts
    $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    // Add more randomness and ensure lowercase extension
    $new_filename = 'img_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . strtolower($file_extension);
    $destination_absolute = $upload_path_absolute . '/' . $new_filename;
    $destination_relative = rtrim($upload_dir_relative, '/') . '/' . $new_filename; // Relative path for URL

    // 5. Move the uploaded file
    if (move_uploaded_file($file['tmp_name'], $destination_absolute)) {
        // Construct the URL for the editor
        $url = rtrim($base_url, '/') . '/' . ltrim($destination_relative, '/');

        // Success: Return JSON with the URL
        echo json_encode(['url' => $url]);
        exit;
    } else {
        error_log("Failed to move uploaded file to: " . $destination_absolute);
        echo json_encode(['error' => 'Ошибка при сохранении файла на сервере.']);
        http_response_code(500); // Internal Server Error
        exit;
    }

} else {
    // Handle upload errors
    $error_code = $_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE; // Default if no file
    $error_message = 'Ошибка загрузки файла. ';
    switch ($error_code) {
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            $error_message .= 'Размер файла превысил лимит.';
            break;
        case UPLOAD_ERR_PARTIAL:
            $error_message .= 'Файл был загружен только частично.';
            break;
        case UPLOAD_ERR_NO_FILE:
            $error_message .= 'Файл не был загружен.';
            break;
        case UPLOAD_ERR_NO_TMP_DIR:
            $error_message .= 'Отсутствует временная папка для загрузки.';
            break;
        case UPLOAD_ERR_CANT_WRITE:
            $error_message .= 'Не удалось записать файл на диск.';
            break;
        case UPLOAD_ERR_EXTENSION:
            $error_message .= 'PHP-расширение остановило загрузку файла.';
            break;
        default:
            $error_message .= 'Неизвестная ошибка (код: ' . $error_code . ').';
            break;
    }
    error_log("Image Upload Error: Code " . $error_code . " - " . $error_message);
    echo json_encode(['error' => $error_message]);
    http_response_code(400); // Bad Request or appropriate code
    exit;
}
?>