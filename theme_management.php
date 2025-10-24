<?php
ob_start();
require __DIR__ . '/config.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

$success_message = '';
$error_message = '';

// --- Handle Background Deletion ---
if (isset($_GET['delete_section_bg'])) {
    $section = $_GET['delete_section_bg'];
    // --- Original version was missing 'global' here ---
    $valid_sections = ['fleet', 'places', 'testimonials', 'hero', 'card', 'accent_strip', 'page_default']; // Removed 'global'
    if (in_array($section, $valid_sections)) {
        $key_image = 'image_bg_' . $section; // Original didn't handle global key difference
        $key_color = 'color_bg_' . $section;

        // --- Original version didn't properly delete files ---
        // $stmt_img = $pdo->prepare("SELECT setting_value FROM site_settings WHERE setting_key = ?");
        // $stmt_img->execute([$key_image]);
        // $current_bg = $stmt_img->fetchColumn();
        // if ($current_bg && !filter_var($current_bg, FILTER_VALIDATE_URL) && file_exists(__DIR__ . '/' . $current_bg)) {
        //     @unlink(__DIR__ . '/' . $current_bg);
        // }

        // --- Original version used UPDATE instead of robust INSERT ON DUPLICATE ---
        $stmt_delete = $pdo->prepare("UPDATE site_settings SET setting_value = '' WHERE setting_key = ? OR setting_key = ?");
        $stmt_delete->execute([$key_image, $key_color]);

        header('Location: theme_management.php'); // Original didn't pass message
        exit;
    }
}


// --- Handle Form Submission ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $settings_to_update = [
        'color_primary_dark'    => $_POST['color_primary_dark'] ?? '#0f172a',
        'color_accent_sky'      => $_POST['color_accent_sky']   ?? '#38bdf8',
        'color_accent_gold'     => $_POST['color_accent_gold']  ?? '#fbbf24',
        'color_border_heading'  => $_POST['color_border_heading'] ?? '#fbbf24',
        'color_heading_main'    => $_POST['color_heading_main'] ?? '#ffffff',
        'color_heading_section' => $_POST['color_heading_section'] ?? '#ffffff',
        'color_heading_card'    => $_POST['color_heading_card'] ?? '#38bdf8',
        'color_text_body'       => $_POST['color_text_body'] ?? '#e2e8f0',
        'font_family'           => $_POST['font_family']        ?? 'Inter',
        'font_size'             => $_POST['font_size']          ?? '16',
        'color_bg_fleet'        => trim($_POST['color_bg_fleet_text'] ?? ''),
        'color_bg_places'       => trim($_POST['color_bg_places_text'] ?? ''),
        'color_bg_testimonials' => trim($_POST['color_bg_testimonials_text'] ?? ''),
        'color_bg_hero'         => trim($_POST['color_bg_hero_text'] ?? ''),
        'color_bg_card'         => trim($_POST['color_bg_card_text'] ?? ''),
        'color_bg_accent_strip' => trim($_POST['color_bg_accent_strip_text'] ?? ''),
        'color_bg_page_default' => trim($_POST['color_bg_page_default_text'] ?? ''),
    ];

    // --- Original image handling was less robust ---
    $upload_dir_relative = 'images/backgrounds/';
    $upload_dir_absolute = __DIR__ . '/' . $upload_dir_relative;
    if (!is_dir($upload_dir_absolute)) {
        if (!mkdir($upload_dir_absolute, 0755, true)) {
            $error_message = "Ошибка: Не удалось создать директорию для загрузки фонов.";
        }
    }

    if (empty($error_message)) {
        // --- Original didn't handle 'global' correctly ---
        $sections = ['fleet', 'places', 'testimonials', 'hero', 'card', 'accent_strip', 'page_default']; // Removed 'global'
        foreach ($sections as $section) {
            $key_image = 'image_bg_' . $section;
            $file_input_name = 'background_image_file_' . $section;
            $url_input_name = 'background_image_url_' . $section;

            // --- Original didn't fetch current BG properly inside loop ---
            // $stmt = $pdo->prepare("SELECT setting_value FROM site_settings WHERE setting_key = ?");
            // $stmt->execute([$key_image]);
            // $current_bg = $stmt->fetchColumn();
            $image_path = $settings[$key_image] ?? ''; // Get from initially fetched settings

            if (isset($_FILES[$file_input_name]) && $_FILES[$file_input_name]['error'] == 0) {
                $file_name = uniqid($section.'-') . '-' . basename($_FILES[$file_input_name]['name']);
                if (move_uploaded_file($_FILES[$file_input_name]['tmp_name'], $upload_dir_absolute . $file_name)) {
                    // --- Original didn't delete old file ---
                    $image_path = $upload_dir_relative . $file_name;
                } else { $error_message = "Ошибка при загрузке фона для " . $section; }
            } elseif (isset($_POST[$url_input_name])) { // Original didn't check against current value
                // --- Original didn't delete old file ---
                $image_path = $_POST[$url_input_name];
            }
            $settings_to_update[$key_image] = $image_path;
        }
        // --- Original didn't handle global image separately ---
        // Handle global background image
        $global_key_image = 'background_image_url';
        $global_file_input = 'background_image_file';
        $global_url_input = 'background_image_url'; // Name conflict in original form
        $global_image_path = $settings[$global_key_image] ?? '';

         if (isset($_FILES[$global_file_input]) && $_FILES[$global_file_input]['error'] == 0) {
              $file_name = uniqid('global-') . '-' . basename($_FILES[$global_file_input]['name']);
              if (move_uploaded_file($_FILES[$global_file_input]['tmp_name'], $upload_dir_absolute . $file_name)) {
                  $global_image_path = $upload_dir_relative . $file_name;
              } else { $error_message = "Ошибка при загрузке глобального фона."; }
         } elseif (isset($_POST[$global_url_input])) { // Used conflicting name 'background_image_url'
             $global_image_path = $_POST[$global_url_input];
         }
         $settings_to_update[$global_key_image] = $global_image_path;
    }

    if (empty($error_message)) {
        foreach ($settings_to_update as $key => $value) {
            $stmt = $pdo->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
            $stmt->execute([$key, $value, $value]);
        }
        $success_message = "Настройки дизайна успешно сохранены!";
    }
}

$settings = $pdo->query("SELECT setting_key, setting_value FROM site_settings")->fetchAll(PDO::FETCH_KEY_PAIR);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Управление Дизайном</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #0f172a; font-family: 'Inter', sans-serif; color: #e2e8f0; }
        /* --- Original version had fewer styles --- */
        .form-label { display: block; margin-bottom: 0.5rem; font-weight: 600; color: #94a3b8; }
        .form-input { width: 100%; background-color: #334155; border: 1px solid #475569; border-radius: 0.5rem; padding: 0.75rem 1rem; color: #e2e8f0; }
        .color-picker { height: 40px; padding: 2px; cursor: pointer; border: none; background-color: transparent; width: 40px; }
        .form-select { appearance: none; background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%239ca3af' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e"); background-position: right 0.5rem center; background-repeat: no-repeat; background-size: 1.5em 1.5em; }
        .preview-container { height: calc(100vh - 4rem); }
        #preview-frame { width: 100%; height: 100%; border: none; border-radius: 0.75rem; background-color: #1e293b; }
    </style>
</head>
<body>
    <div class="max-w-screen-2xl mx-auto px-4 py-8">
        <div class="flex justify-between items-center border-b border-gray-700 pb-4 mb-8">
            <h1 class="text-2xl font-bold text-sky-400">Управление дизайном</h1>
            <a href="admin.php" class="bg-gray-600 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded-lg">Назад в Панель</a>
        </div>

        <?php if ($success_message): ?><div class="bg-green-800 text-green-200 p-4 rounded-lg mb-6"><?php echo htmlspecialchars($success_message); ?></div><?php endif; ?>
        <?php if ($error_message): ?><div class="bg-red-800 text-red-200 p-4 rounded-lg mb-6"><?php echo htmlspecialchars($error_message); ?></div><?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <div class="lg:col-span-2 preview-container">
                <iframe id="preview-frame" src="/" title="Предпросмотр сайта"></iframe>
            </div>

                        <div class="lg:col-span-1 bg-slate-800 p-6 rounded-xl self-start">
                <form id="theme-form" method="POST" action="theme_management.php" enctype="multipart/form-data">
                    <div class="space-y-8">
                                                <div>
                            <h3 class="text-xl font-bold text-sky-400 mb-4">Основные цвета</h3>
                            <div class="grid grid-cols-2 gap-4">
                                <div><label class="form-label text-sm">Фон сайта</label><input type="color" name="color_primary_dark" data-css-var="--color-primary-dark" class="form-input live-update" value="<?php echo htmlspecialchars($settings['color_primary_dark'] ?? '#0f172a'); ?>"></div>
                                <div><label class="form-label text-sm">Акцент (небо)</label><input type="color" name="color_accent_sky" data-css-var="--color-accent-sky" class="form-input live-update" value="<?php echo htmlspecialchars($settings['color_accent_sky'] ?? '#38bdf8'); ?>"></div>
                                <div><label class="form-label text-sm">Акцент (золото)</label><input type="color" name="color_accent_gold" data-css-var="--color-accent-gold" class="form-input live-update" value="<?php echo htmlspecialchars($settings['color_accent_gold'] ?? '#fbbf24'); ?>"></div>
                                <div><label class="form-label text-sm">Разделитель</label><input type="color" name="color_border_heading" data-css-var="--color-border-heading" class="form-input live-update" value="<?php echo htmlspecialchars($settings['color_border_heading'] ?? '#fbbf24'); ?>"></div>
                            </div>
                        </div>

                                                 <div>
                            <h3 class="text-xl font-bold text-sky-400 mb-4 pt-6 border-t border-gray-700">Текст</h3>
                            <div class="grid grid-cols-2 gap-x-4 gap-y-6">
                                <div class="col-span-2"><label class="form-label">Шрифт</label>
                                    <select name="font_family" id="font-family-select" class="form-input form-select">
                                        <?php $fonts = ['Inter', 'Roboto', 'Montserrat', 'Lato', 'Oswald', 'Lora', 'Playfair Display'];
                                        foreach ($fonts as $font): ?>
                                            <option value="<?php echo $font; ?>" <?php echo (($settings['font_family'] ?? 'Inter') == $font) ? 'selected' : ''; ?>><?php echo $font; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                                                <div><label class="form-label">Основной текст</label><input type="color" name="color_text_body" data-css-var="--color-text-body" class="form-input live-update" value="<?php echo htmlspecialchars($settings['color_text_body'] ?? '#e2e8f0'); ?>"></div>
                                <div><label class="form-label">Главный заголовок</label><input type="color" name="color_heading_main" data-css-var="--color-heading-main" class="form-input live-update" value="<?php echo htmlspecialchars($settings['color_heading_main'] ?? '#ffffff'); ?>"></div>
                                <div><label class="form-label">Заголовки секций</label><input type="color" name="color_heading_section" data-css-var="--color-heading-section" class="form-input live-update" value="<?php echo htmlspecialchars($settings['color_heading_section'] ?? '#ffffff'); ?>"></div>
                                <div><label class="form-label">Заголовки карточек</label><input type="color" name="color_heading_card" data-css-var="--color-heading-card" class="form-input live-update" value="<?php echo htmlspecialchars($settings['color_heading_card'] ?? '#38bdf8'); ?>"></div>
                            </div>
                        </div>

                                                <div>
                            <h3 class="text-xl font-bold text-sky-400 mb-4 pt-6 border-t border-gray-700">Фоны Секций</h3>
                             <div class="space-y-6">
                                <?php
                                $sections = [
                                    'hero' => 'Главный экран',
                                    'accent_strip' => 'Промежуточная полоса',
                                    'page_default' => 'Фон для простых страниц',
                                    'card' => 'Карточки / Контейнеры',
                                    'fleet' => 'Наш Флот',
                                    'places' => 'Места',
                                    'testimonials' => 'Отзывы'
                                ];
                                foreach ($sections as $key => $title):
                                    $color_key = 'color_bg_' . $key;
                                    $image_key = 'image_bg_' . $key;
                                ?>
                                <div class="bg-slate-700/50 p-4 rounded-lg">
                                    <h4 class="font-bold text-sky-300 mb-3"><?php echo $title; ?></h4>
                                    <label class="form-label text-xs mt-2">Цвет фона</label>
                                    <div class="flex items-center gap-2">
                                        <input type="text" name="color_bg_<?php echo $key; ?>_text" id="color_bg_<?php echo $key; ?>_text" class="form-input text-sm" placeholder="Напр. #1a2b3c" value="<?php echo htmlspecialchars($settings[$color_key] ?? ''); ?>">
                                        <input type="color" class="color-picker" data-target="color_bg_<?php echo $key; ?>_text" value="<?php echo htmlspecialchars($settings[$color_key] ?? '#1e293b'); ?>">
                                    </div>
                                    <label class="form-label text-xs mt-3">... или Изображение фона</label>
                                    <input type="file" name="background_image_file_<?php echo $key; ?>" class="form-input text-sm mb-2" accept="image/*">
                                    <input type="text" name="background_image_url_<?php echo $key; ?>" class="form-input text-sm" placeholder="... или URL изображения">
                                     <?php if (!empty($settings[$image_key] ?? '') || !empty($settings[$color_key] ?? '')): ?>
                                    <a href="theme_management.php?delete_section_bg=<?php echo $key; ?>" onclick="return confirm('Сбросить фон для этой секции?');" class="text-red-400 hover:text-red-300 text-xs font-semibold mt-2 inline-block">Удалить текущий фон</a>
                                    <?php endif; ?>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                                                <div>
                           <h3 class="text-xl font-bold text-sky-400 mb-4 pt-6 border-t border-gray-700">Глобальный фон сайта</h3>
                           <div class="space-y-2">
                               <div><label class="form-label text-sm">Загрузить новый</label><input type="file" name="background_image_file" class="form-input" accept="image/*"></div>
                               <div><label class="form-label text-sm">... или вставить URL</label><input type="text" name="background_image_url" class="form-input" placeholder="Оставьте пустым, если загружаете файл" value="<?php echo filter_var($settings['background_image_url'] ?? '', FILTER_VALIDATE_URL) ? htmlspecialchars($settings['background_image_url']) : ''; ?>"></div>
                               <?php if (!empty($settings['background_image_url'])): ?>
                                <a href="theme_management.php?delete_section_bg=global" onclick="return confirm('Вы уверены, что хотите удалить фоновое изображение?');" class="text-red-400 hover:text-red-300 text-sm font-semibold mt-2 inline-block">Удалить текущий фон</a>                                <?php endif; ?>
                           </div>
                        </div>
                    </div>
                    <div class="mt-8 border-t border-gray-700 pt-6">
                        <button type="submit" class="w-full bg-sky-500 hover:bg-sky-600 text-white font-bold py-3 rounded-lg">Сохранить дизайн</button>
                    </div>
                </form>
            </div>

        </div>
    </div>

        <script>
        document.addEventListener('DOMContentLoaded', () => {
            const iframe = document.getElementById('preview-frame');
            const form = document.getElementById('theme-form');

            // Simplified live update from original
            form.querySelectorAll('.live-update').forEach(input => {
                input.addEventListener('input', function() {
                    // This logic might be incomplete or incorrect if iframe isn't loaded
                    if(iframe.contentDocument) {
                        iframe.contentDocument.documentElement.style.setProperty(this.dataset.cssVar, this.value);
                    }
                });
            });
            // Font update logic was missing in original script section provided previously
            document.getElementById('font-family-select').addEventListener('change', function() {
                 if(iframe.contentDocument && iframe.contentDocument.body) {
                     iframe.contentDocument.body.style.fontFamily = `'${this.value}', sans-serif`;
                 }
            });

            // Color picker linking logic was missing in original script section
            document.querySelectorAll('.color-picker').forEach(picker => {
                const targetInput = document.getElementById(picker.dataset.target);
                if (targetInput) {
                    picker.addEventListener('input', () => {
                        targetInput.value = picker.value;
                    });
                    targetInput.addEventListener('input', () => {
                        picker.value = targetInput.value;
                    });
                }
            });
        });
    </script>
</body>
</html>
<?php
ob_end_flush();
?>