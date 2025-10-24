<?php
// File: header.php

$fleetFromDB = $pdo->query("SELECT * FROM fleet ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);
$locationsFromDB = $pdo->query("SELECT * FROM locations ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);
$testimonialsFromDB = $pdo->query("SELECT * FROM testimonials ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);
$settingsFromDB = $pdo->query("SELECT setting_key, setting_value FROM site_settings")->fetchAll(PDO::FETCH_KEY_PAIR);

$menu_pages = $pdo->query("SELECT slug, title FROM pages WHERE is_in_menu = 1 ORDER BY menu_order ASC")->fetchAll(PDO::FETCH_ASSOC);

$theme_settings = [
    'phone'                 => $settingsFromDB['phone'] ?? '',
    'email'                 => $settingsFromDB['email'] ?? '',
    'address'               => $settingsFromDB['address'] ?? '',
    'color_primary_dark'    => $settingsFromDB['color_primary_dark'] ?? '#0f172a',
    'color_accent_sky'      => $settingsFromDB['color_accent_sky']   ?? '#38bdf8',
    'color_accent_gold'     => $settingsFromDB['color_accent_gold']  ?? '#fbbf24',
    'color_border_heading'  => $settingsFromDB['color_border_heading'] ?? '#fbbf24',
    'color_text_body'       => $settingsFromDB['color_text_body'] ?? '#e2e8f0',
    'color_heading_main'    => $settingsFromDB['color_heading_main'] ?? '#ffffff',
    'color_heading_section' => $settingsFromDB['color_heading_section'] ?? '#ffffff',
    'color_heading_card'    => $settingsFromDB['color_heading_card'] ?? '#38bdf8',
    'font_family'           => $settingsFromDB['font_family'] ?? 'Inter',
    'font_size'             => $settingsFromDB['font_size'] ?? '16',
    'background_image_url'  => $settingsFromDB['background_image_url'] ?? '',
    'color_bg_fleet'        => $settingsFromDB['color_bg_fleet'] ?? '',
    'image_bg_fleet'        => $settingsFromDB['image_bg_fleet'] ?? '',
    'color_bg_places'       => $settingsFromDB['color_bg_places'] ?? '',
    'image_bg_places'       => $settingsFromDB['image_bg_places'] ?? '',
    'color_bg_testimonials' => $settingsFromDB['color_bg_testimonials'] ?? '',
    'image_bg_testimonials' => $settingsFromDB['image_bg_testimonials'] ?? '',
    'color_bg_hero'         => $settingsFromDB['color_bg_hero'] ?? '',
    'image_bg_hero'         => $settingsFromDB['image_bg_hero'] ?? '',
    'color_bg_accent_strip' => $settingsFromDB['color_bg_accent_strip'] ?? '',
    'image_bg_accent_strip' => $settingsFromDB['image_bg_accent_strip'] ?? '',
    'color_bg_card'         => $settingsFromDB['color_bg_card'] ?? '',
    'image_bg_card'         => $settingsFromDB['image_bg_card'] ?? '',
    'color_bg_page_default' => $settingsFromDB['color_bg_page_default'] ?? '', // NEW
    'image_bg_page_default' => $settingsFromDB['image_bg_page_default'] ?? '', // NEW
];

function getSectionBgStyle($sectionKey, $settings) {
    $imageKey = 'image_bg_' . $sectionKey;
    $colorKey = 'color_bg_' . $sectionKey;
    
    if (!empty($settings[$imageKey])) {
        $imageUrl = htmlspecialchars($settings[$imageKey]);
        if (strpos($imageUrl, 'http') !== 0) {
            $imageUrl = '/' . ltrim($imageUrl, '/');
        }
        return "background-image: url('" . $imageUrl . "'); background-size: cover; background-position: center;";
    } elseif (!empty($settings[$colorKey])) {
        return "background-color: " . htmlspecialchars($settings[$colorKey]) . ";";
    }
    return ''; 
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($current_page['title']) ? htmlspecialchars($current_page['title']) . ' | BarentsFly' : 'BarentsFly - Аренда вертолетов'; ?></title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&family=Lato:wght@400;700&family=Lora:ital,wght@0,400;0,700;1,400&family=Montserrat:wght@400;700&family=Oswald:wght@400;700&family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --color-primary-dark: <?php echo htmlspecialchars($theme_settings['color_primary_dark']); ?>;
            --color-accent-sky: <?php echo htmlspecialchars($theme_settings['color_accent_sky']); ?>;
            --color-accent-gold: <?php echo htmlspecialchars($theme_settings['color_accent_gold']); ?>;
            --color-border-heading: <?php echo htmlspecialchars($theme_settings['color_border_heading']); ?>;
            --color-heading-main: <?php echo htmlspecialchars($theme_settings['color_heading_main']); ?>;
            --color-heading-section: <?php echo htmlspecialchars($theme_settings['color_heading_section']); ?>;
            --color-heading-card: <?php echo htmlspecialchars($theme_settings['color_heading_card']); ?>;
            --color-text-body: <?php echo htmlspecialchars($theme_settings['color_text_body']); ?>;
        }
        body { 
            font-family: '<?php echo htmlspecialchars($theme_settings['font_family']); ?>', sans-serif; 
            font-size: <?php echo htmlspecialchars($theme_settings['font_size']); ?>px;
            background-color: var(--color-primary-dark); 
            color: var(--color-text-body);
            <?php 
                $bg_image_url = $theme_settings['background_image_url'];
                if (!empty($bg_image_url)) {
                    if (strpos($bg_image_url, 'http') !== 0) {
                        $bg_image_url = '/' . ltrim($bg_image_url, '/');
                    }
                    echo "background-image: url('" . htmlspecialchars($bg_image_url) . "'); background-size: cover; background-position: center; background-attachment: fixed;";
                }
            ?>
        }
        .text-heading-main { color: var(--color-heading-main); }
        .text-heading-section { color: var(--color-heading-section); }
        .text-heading-card { color: var(--color-heading-card); }
        .text-body { color: var(--color-text-body); }
        .text-accent-sky { color: var(--color-accent-sky); }
        .text-accent-gold { color: var(--color-accent-gold); }
    </style>
</head>
<body class="bg-primary-dark">
    <header class="bg-primary-dark/95 backdrop-blur-sm shadow-lg sticky top-0 z-50 border-b border-gray-700">
         <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
             <div class="flex justify-between items-center h-16">
                <a href="/" class="text-2xl font-bold text-accent-sky tracking-wider">BARENTS<span class="text-accent-gold">FLY</span></a>
                <div class="hidden md:flex space-x-4 items-center">
                    <?php foreach ($menu_pages as $page): ?>
                        <a href="/<?php echo $page['slug'] === 'home' ? '' : htmlspecialchars($page['slug']); ?>" 
                           class="nav-link text-gray-300 hover:text-accent-sky px-3 py-2 rounded-lg font-medium transition <?php echo ($current_page['slug'] ?? '') === $page['slug'] ? 'text-accent-gold font-semibold' : ''; ?>">
                            <?php echo htmlspecialchars($page['title']); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-toggle" type="button" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-white hover:bg-gray-700"><svg id="icon-closed" class="block h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg><svg id="icon-open" class="hidden h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg></button>
                </div>
            </div>
        </nav>
        <div class="md:hidden hidden" id="mobile-menu">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3 border-t border-gray-700 bg-gray-900/90">
                <?php foreach ($menu_pages as $page): ?>
                    <a href="/<?php echo $page['slug'] === 'home' ? '' : htmlspecialchars($page['slug']); ?>" class="mobile-nav-link text-white hover:bg-gray-700 block px-3 py-2 rounded-md text-base font-medium transition">
                        <?php echo htmlspecialchars($page['title']); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </header>

    <main class="min-h-[80vh]">

