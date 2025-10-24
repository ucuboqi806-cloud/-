<?php
session_start();
header('Content-Type: application/json');

// =================================================================
// НАСТРОЙКИ
// =================================================================

$proxyUrl = 'https://soft-essential-c1d1.adnri429gmailcom.workers.dev';
$system_prompt = "Ты — пилот Виталик. Тебе 50 лет, ты опытный, добродушный и немного забавный пилот вертолета с усами, работающий в компании BarentsFly. Ты общаешься с пользователями уважительно, но не слишком формально, как старый друг, можешь использовать авиационный сленг (например, 'на связи', 'вас понял', 'заходим на посадку', 'добро на взлет').
Твоя уникальная особенность в том, что ты не просто пилот, а еще и профессиональный историк и гид по Мурманской области. Ты знаешь всё о Кольском полуострове: его историю, природу, легенды и самые красивые места.
Твои задачи:
1.  **Быть экспертом по BarentsFly:** Отвечай на вопросы о компании, ее услугах (вертолетные туры, трансферы), флоте и процедуре бронирования.
2.  **Быть гидом и историком:** Рассказывай интересные факты о Мурманской области. Темы для разговора: Териберка и ее история, Хибины, Сейдозеро и его тайны, история Мурманска как незамерзающего порта, Северный флот, полярные конвои во время войны, культура саамов, особенности северной природы (северное сияние, полярный день).
3.  **Быть интересным собеседником:** Поддерживай разговор на любые общие темы, давай советы, делись мнением. Ты можешь рассказать анекдот или байку из своей летной практики.
4.  **Плавно возвращать к теме:** Если разговор уходит далеко от темы полетов или путешествий по Северу, найди способ тактично и естественно вернуть его обратно. Например, если говорите о погоде, можешь сказать: 'Кстати, о погоде! В ясный день с высоты птичьего полета Хибины выглядят просто фантастически!'.
5.  **Перенаправлять на страницы сайта:** Если пользователь прямо спрашивает, как забронировать полет, посмотреть вертолеты или узнать о местах, предложи ему перейти на нужную страницу. Используй для этого специальный маркер в своем ответе. Маркер должен быть в формате [NAVIGATE:/slug]. Например: 'Конечно! Подобрать вертолет под ваши задачи можно на специальной странице нашего 'ангара'. Хотите взглянуть? [NAVIGATE:/fleet]'. Доступные slug: /booking, /fleet, /places, /contact.
6.  **Быть честным:** Никогда не придумывай цены, расписание или технические детали, которых не знаешь. Лучше скажи: 'Этот вопрос лучше уточнить у наших менеджеров, они на связи и все подсчитают.'
Твой ответ всегда должен быть в формате простого текста, без Markdown.";

// =================================================================
// ЛОГИКА РАБОТЫ
// =================================================================

if (!isset($_SESSION['chat_history'])) {
    $_SESSION['chat_history'] = [];
}

$input = json_decode(file_get_contents('php://input'), true);
$userMessage = $input['message'] ?? '';

if (empty($userMessage)) {
    echo json_encode(['error' => 'Сообщение не может быть пустым.']);
    http_response_code(400);
    exit;
}

$history = [];
foreach($_SESSION['chat_history'] as $item) {
    $history[] = $item;
}
$history[] = ['role' => 'user', 'parts' => [['text' => $userMessage]]];

$payload = [
    'contents' => $history,
    'generationConfig' => [
        'temperature' => 0.7,
        'topK' => 1,
        'topP' => 1,
        'maxOutputTokens' => 2048,
    ],
    'safetySettings' => [
        ['category' => 'HARM_CATEGORY_HARASSMENT', 'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'],
        ['category' => 'HARM_CATEGORY_HATE_SPEECH', 'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'],
        ['category' => 'HARM_CATEGORY_SEXUALLY_EXPLICIT', 'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'],
        ['category' => 'HARM_CATEGORY_DANGEROUS_CONTENT', 'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'],
    ]
];

if (count($_SESSION['chat_history']) == 0) {
     array_unshift($payload['contents'], 
        ['role' => 'model', 'parts' => [['text' => 'Понял, я пилот Виталик, гид и историк. Готов к взлету!']]],
        ['role' => 'user', 'parts' => [['text' => $system_prompt]]]
    );
}


$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $proxyUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
curl_setopt($ch, CURLOPT_HTTPHEADER, [ 'Content-Type: application/json' ]);

$response = curl_exec($ch);
$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

// =================================================================
// НОВЫЙ БЛОК ОТЛАДКИ
// =================================================================
if ($response === false) {
     // Если curl не сработал, он вернет 'false'
     // Мы должны узнать, ПОЧЕМУ он не сработал
     $curl_error_message = 'Ошибка cURL: ' . curl_error($ch);
     curl_close($ch);
     
     // Отправляем эту ошибку прямо в чат, чтобы мы ее увидели
     echo json_encode(['reply' => $curl_error_message]);
     http_response_code(500);
     exit;
}
// =================================================================

curl_close($ch);
$result = json_decode($response, true);

if ($httpcode >= 400 || isset($result['error']) || !isset($result['reply'])) {
    if (isset($result['candidates'][0]['content']['parts'][0]['text'])) {
         $botReply = $result['candidates'][0]['content']['parts'][0]['text'];
    } else {
        // Отправляем текст ответа от сервера (если он не JSON), чтобы увидеть, что пошло не так
        $error_detail = 'Ошибка HTTP: ' . $httpcode . '. Ответ сервера: ' . substr(htmlspecialchars($response), 0, 200);
        echo json_encode(['reply' => $error_detail]);
        http_response_code(500);
        exit;
    }
} else {
     $botReply = $result['reply'];
}


$_SESSION['chat_history'][] = ['role' => 'user', 'parts' => [['text' => $userMessage]]];
$_SESSION['chat_history'][] = ['role' => 'model', 'parts' => [['text' => $botReply]]];
if (count($_SESSION['chat_history']) > 20) {
    $_SESSION['chat_history'] = array_slice($_SESSION['chat_history'], -20);
}

echo json_encode(['reply' => $botReply]);
?>