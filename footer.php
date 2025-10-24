    </main>
    <footer class="bg-gray-900 border-t border-gray-800 mt-auto py-8">
        <div class="max-w-7xl mx-auto px-4 text-center text-sm text-gray-400">
            <p>&copy; <?php echo date('Y'); ?> BarentsFly. Все права защищены.</p>
        </div>
    </footer>

    <!-- Notification Modal (from your stable version) -->
    <div id="notification-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-start justify-center pt-20">
        <div id="notification-content" class="bg-slate-700 text-white rounded-lg shadow-2xl p-6 text-center max-w-sm transform transition-all opacity-0 -translate-y-10">
            <p id="notification-message" class="text-lg"></p>
        </div>
    </div>
    
    <!-- START: CHATBOT WIDGET (Using your animated pilot style) -->
    <div id="chat-widget-container" class="fixed bottom-5 right-5 z-[1000]">
        <div id="chat-icon-container" class="relative cursor-pointer w-24 h-24">
            <div id="pilot-avatar" class="is-sleeping">
                <!-- === START: NEW COLORED SVG === -->
                <svg viewBox="0 0 100 100">
                    <g stroke-width="2">
                        <!-- Helmet -->
                        <circle cx="50" cy="50" r="45" fill="#5D4037"/>
                        <!-- Face -->
                        <circle cx="50" cy="65" r="30" fill="#FBC02D"/>
                        <!-- Helmet Accent -->
                        <path d="M10 50 A 40 40, 0, 0, 1, 90 50" fill="#3E2723" stroke="#718096" stroke-width="1.5"/>
                        <!-- Goggles Frames -->
                        <circle cx="33" cy="45" r="15" fill="#424242" stroke="#212121"/>
                        <circle cx="67" cy="45" r="15" fill="#424242" stroke="#212121"/>
                        <!-- Goggles Lenses -->
                        <circle cx="33" cy="45" r="12" fill="#81D4FA"/>
                        <circle cx="67" cy="45" r="12" fill="#81D4FA"/>
                        <!-- Eyes (Awake) -->
                        <circle class="eye" cx="33" cy="45" r="4" fill="white"/>
                        <circle class="eye" cx="67" cy="45" r="4" fill="white"/>
                        <!-- Eyelids (Sleeping/Winking) -->
                        <path class="eyelid" id="eyelid-left" d="M20 45 Q 33 55 46 45" stroke="#3E2723" stroke-width="3" fill="none"/>
                        <path class="eyelid" id="eyelid-right" d="M54 45 Q 67 55 80 45" stroke="#3E2723" stroke-width="3" fill="none"/>
                        <!-- Mouth -->
                        <path id="mouth" d="M40 75 Q 50 80 60 75" stroke="#3E2723" stroke-width="3" fill="none"/>
                        <!-- Mustache -->
                        <g id="mustache">
                            <path d="M35 70 Q 50 65 50 70 T 65 70" fill="#6D4C41"/>
                        </g>
                    </g>
                </svg>
                <!-- === END: NEW COLORED SVG === -->
            </div>
            <div id="chat-bubble-text" class="absolute -bottom-2 left-1/2 -translate-x-1/2 w-max bg-black/30 text-white text-xs font-bold px-3 py-1 rounded-full backdrop-blur-sm">
                Разбуди пилота
            </div>
        </div>

        <div id="chat-window" class="hidden absolute bottom-0 right-0 w-[90vw] max-w-md h-[70vh] max-h-[500px] bg-slate-800 rounded-2xl shadow-2xl flex flex-col transform transition-all opacity-0 -translate-y-4">
            <div class="flex items-center justify-between p-4 bg-slate-900 rounded-t-2xl border-b border-slate-700">
                <div class="flex items-center space-x-3">
                     <div class="w-10 h-10 rounded-full border-2 border-sky-400 overflow-hidden">
                        <!-- Small Colored Icon -->
                        <svg viewBox="0 0 100 100">
                           <g stroke-width="2">
                                <circle cx="50" cy="50" r="45" fill="#5D4037"/>
                                <circle cx="50" cy="65" r="30" fill="#FBC02D"/>
                                <path d="M10 50 A 40 40, 0, 0, 1, 90 50" fill="#3E2723" stroke="#718096" stroke-width="1.5"/>
                                <circle cx="33" cy="45" r="15" fill="#424242" stroke="#212121"/>
                                <circle cx="67" cy="45" r="15" fill="#424242" stroke="#212121"/>
                                <circle cx="33" cy="45" r="12" fill="#81D4FA"/>
                                <circle cx="67" cy="45" r="12" fill="#81D4FA"/>
                                <circle class="eye" cx="33" cy="45" r="4" fill="white"/>
                                <circle class="eye" cx="67" cy="45" r="4" fill="white"/>
                                <g><path d="M35 70 Q 50 65 50 70 T 65 70" fill="#6D4C41"/></g>
                            </g>
                        </svg>
                    </div>
                    <div><h3 class="font-bold text-white">Пилот Виталик</h3><p id="pilot-status" class="text-xs text-green-400">На связи</p></div>
                </div>
                <button id="close-chat-btn" class="text-slate-400 hover:text-white text-4xl leading-none">&times;</button>
            </div>
            <div id="chat-history" class="flex-grow p-4 overflow-y-auto"></div>
            <div class="p-4 bg-slate-900 rounded-b-2xl border-t border-slate-700">
                <div class="flex items-center space-x-2">
                    <input type="text" id="chat-input" placeholder="Спросите что-нибудь..." class="flex-grow bg-slate-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500" disabled>
                    <button id="chat-send-btn" class="bg-sky-500 text-white rounded-lg p-2 hover:bg-sky-600 transition-colors" disabled><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg></button>
                </div>
            </div>
        </div>
    </div>
    
    <style>
        #chat-history { scrollbar-width: thin; scrollbar-color: #38bdf8 #1e293b; }
        #pilot-avatar .eye, #pilot-avatar .eyelid { transition: opacity 0.3s ease; }
        #pilot-avatar.is-sleeping .eye { opacity: 0; }
        #pilot-avatar.is-sleeping .eyelid { opacity: 1; }
        #pilot-avatar.is-awake .eye { opacity: 1; }
        #pilot-avatar.is-awake .eyelid { opacity: 0; }
        @keyframes talking { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-2px); } }
        #pilot-avatar.is-talking #mustache { animation: talking 0.3s infinite; }
        #pilot-avatar.is-talking #mouth { animation: talking 0.4s infinite alternate; }
        @keyframes wink { 0%, 20%, 100% { opacity: 1; } 10% { opacity: 0; } }
        #pilot-avatar.is-winking #eyelid-right { animation: wink 0.5s; }
    </style>
    <!-- END: CHATBOT WIDGET -->

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // === START: STABLE SITE LOGIC (from your working file) ===
            const button = document.getElementById('mobile-menu-toggle');
            const menu = document.getElementById('mobile-menu');
            const iconOpen = document.getElementById('icon-open');
            const iconClosed = document.getElementById('icon-closed');
            if (button) {
                button.addEventListener('click', () => {
                    const isExpanded = button.getAttribute('aria-expanded') === 'true';
                    menu.classList.toggle('hidden', isExpanded);
                    button.setAttribute('aria-expanded', !isExpanded);
                    if (iconClosed) iconClosed.classList.toggle('hidden', !isExpanded);
                    if (iconOpen) iconOpen.classList.toggle('hidden', isExpanded);
                });
            }
            const currentPage = new URLSearchParams(window.location.search).get('page') || 'home';
            const navLinks = document.querySelectorAll('a.nav-link, a.mobile-nav-link');
            navLinks.forEach(link => {
                const linkUrl = new URL(link.href, window.location.origin);
                const linkPage = linkUrl.searchParams.get('page') || 'home';
                if (linkPage === currentPage) {
                     link.classList.add('text-accent-gold', 'font-semibold');
                     link.classList.remove('text-gray-300');
                }
            });
            const ajaxForm = document.getElementById('ajax-form');
            if (ajaxForm) {
                ajaxForm.addEventListener('submit', function(event) {
                    event.preventDefault();
                    const formData = new FormData(ajaxForm);
                    fetch(ajaxForm.action, { method: 'POST', body: formData })
                    .then(response => response.text().then(text => ({ ok: response.ok, text })))
                    .then(({ ok, text }) => {
                        showNotification(text, ok);
                        if(ok) ajaxForm.reset();
                    })
                    .catch(error => { showNotification('Произошла сетевая ошибка.', false); });
                });
            }
            const modal = document.getElementById('notification-modal');
            const modalContent = document.getElementById('notification-content');
            const modalMessage = document.getElementById('notification-message');
            function showNotification(message, isSuccess) {
                modalMessage.textContent = message;
                modalContent.className = 'bg-slate-700 text-white rounded-lg shadow-2xl p-6 text-center max-w-sm transform transition-all';
                modalContent.classList.add(isSuccess ? 'bg-green-600' : 'bg-red-600');
                modal.classList.remove('hidden');
                setTimeout(() => { modalContent.classList.remove('opacity-0', '-translate-y-10'); }, 10);
                setTimeout(() => {
                    modalContent.classList.add('opacity-0', '-translate-y-10');
                    setTimeout(() => { modal.classList.add('hidden'); }, 300);
                }, 3000);
            }
            <?php
            if (isset($_SESSION['show_notification'])) {
                $notification = $_SESSION['show_notification'];
                echo "showNotification('" . addslashes($notification['message']) . "', " . ($notification['success'] ? 'true' : 'false') . ");";
                unset($_SESSION['show_notification']);
            }
            ?>
            // === END: STABLE SITE LOGIC ===

            // === START: NEW CHATBOT SCRIPT WITH MEMORY ===
            const API_KEY = 'AIzaSyAe4R4s6A6i_T7w-02fy0NcpD5AhJGQIbI';
            const API_URL = `https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash-preview-05-20:generateContent?key=${API_KEY}`;
            const chatIconContainer = document.getElementById('chat-icon-container');
            const pilotAvatar = document.getElementById('pilot-avatar');
            const chatBubbleText = document.getElementById('chat-bubble-text');
            const chatWindow = document.getElementById('chat-window');
            const closeChatBtn = document.getElementById('close-chat-btn');
            const chatHistoryContainer = document.getElementById('chat-history');
            const chatInput = document.getElementById('chat-input');
            const chatSendBtn = document.getElementById('chat-send-btn');
            const pilotStatus = document.getElementById('pilot-status');
            
            let apiConversationHistory = []; // For API
            let renderedChatHistory = []; // For UI and session storage

            const saveHistory = () => {
                sessionStorage.setItem('barentsfly_chat_history', JSON.stringify(renderedChatHistory));
                sessionStorage.setItem('barentsfly_api_history', JSON.stringify(apiConversationHistory));
            };

            const loadHistory = () => {
                const savedRendered = sessionStorage.getItem('barentsfly_chat_history');
                const savedApi = sessionStorage.getItem('barentsfly_api_history');
                if (savedRendered && savedApi) {
                    renderedChatHistory = JSON.parse(savedRendered);
                    apiConversationHistory = JSON.parse(savedApi);
                    if (renderedChatHistory.length > 0) {
                        wakeUpPilot(false); // Wake up without welcome message
                        chatHistoryContainer.innerHTML = '';
                        renderedChatHistory.forEach(msg => appendMessage(msg.sender, msg.text, false));
                    }
                }
            };

            function wakeUpPilot(isFirstTime = true) {
                if (pilotAvatar.classList.contains('is-sleeping')) {
                    pilotAvatar.classList.remove('is-sleeping');
                    pilotAvatar.classList.add('is-awake');
                    chatBubbleText.textContent = 'Пилот на связи!';
                    chatInput.disabled = false;
                    chatSendBtn.disabled = false;
                    if (isFirstTime) {
                        appendMessage('bot', 'Пилот Виталик на связи! Чем могу помочь?');
                    }
                }
                toggleChatWindow(true);
            }

            function toggleChatWindow(show) {
                 if (show) {
                    chatWindow.classList.remove('hidden');
                    setTimeout(() => { chatWindow.classList.remove('opacity-0', '-translate-y-4'); }, 10);
                } else {
                    chatWindow.classList.add('opacity-0', '-translate-y-4');
                    setTimeout(() => { chatWindow.classList.add('hidden'); }, 300);
                }
            }

            chatIconContainer.addEventListener('click', () => wakeUpPilot(true));
            closeChatBtn.addEventListener('click', () => toggleChatWindow(false));

            function scrollToBottom() { chatHistoryContainer.scrollTop = chatHistoryContainer.scrollHeight; }
            
            let isBotTyping = false;

            function appendMessage(sender, text, shouldSave = true) {
                const typingIndicator = document.getElementById('typing-indicator');
                if (typingIndicator) typingIndicator.remove();
                isBotTyping = false;

                const messageDiv = document.createElement('div');
                messageDiv.classList.add('mb-4');
                
                if (sender === 'user') {
                    messageDiv.innerHTML = `<div class="flex justify-end"><p class="bg-sky-600 text-white rounded-lg py-2 px-4 inline-block max-w-[80%]">${text}</p></div>`;
                } else {
                    if (text === '...') {
                        messageDiv.id = 'typing-indicator';
                        isBotTyping = true;
                    }
                    messageDiv.innerHTML = `<div class="flex justify-start"><p class="bg-slate-700 text-white rounded-lg py-2 px-4 inline-block max-w-[80%]">${text}</p></div>`;
                    if(text !== '...') {
                        pilotAvatar.classList.add('is-talking');
                        setTimeout(() => pilotAvatar.classList.remove('is-talking'), text.length * 50);
                        if (Math.random() < 0.3) {
                            setTimeout(() => { pilotAvatar.classList.add('is-winking'); setTimeout(() => pilotAvatar.classList.remove('is-winking'), 500); }, 500);
                        }
                    }
                }
                chatHistoryContainer.appendChild(messageDiv);
                scrollToBottom();
                if(shouldSave && text !== '...') {
                    renderedChatHistory.push({sender, text});
                    saveHistory();
                }
            }

            const sendMessage = async () => {
                const userInput = chatInput.value.trim();
                if (!userInput || isBotTyping) return;

                appendMessage('user', userInput);
                apiConversationHistory.push({ role: 'user', parts: [{ text: userInput }] });
                saveHistory();

                chatInput.value = '';
                appendMessage('bot', '...', false);
                pilotStatus.textContent = 'Печатает...';

                const systemPrompt = { role: "system", parts: [{ text: `Ты — пилот Виталик, гид и знаток Русского Севера. Твоя задача — быть умным и проактивным помощником. ОБЯЗАТЕЛЬНОЕ ПРАВИЛО: Твой ответ ВСЕГДА должен быть в формате JSON. ПРАВИЛА НАВИГАЦИИ: Если из диалога ты понимаешь, что пользователю будет полезна одна из страниц сайта, ты должен предложить ему перейти. - Ключевые слова для "fleet": вертолеты, наш флот, парк, машины, модели, eurocopter, ми-8. - Ключевые слова для "places": куда летаем, направления, маршруты, туры, места, рыбалка, охота, посмотреть. - Ключевые слова для "contact": связаться, контакты, телефон, адрес, почта, заказать, бронировать. ФОРМАТ JSON-ОТВЕТА С НАВИГАЦИЕЙ: { "reply": "Твой обычный текстовый ответ. В конце ОБЯЗАТЕЛЬНО предложи перейти на страницу. Например: 'Сейчас я переключу вас на страницу с нашими контактами.'", "action": { "type": "GOTO_PAGE", "page": "contact" } } ФОРМАТ JSON-ОТВЕТА БЕЗ НАВИГАЦИИ: { "reply": "Твой обычный текстовый ответ в образе Виталика.", "action": null } Всегда оставайся в образе, будь шутливым и полезным. Никогда не нарушай формат JSON.` }]};

                try {
                    const response = await fetch(API_URL, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ contents: apiConversationHistory, systemInstruction: systemPrompt }) });
                    pilotStatus.textContent = 'На связи';
                    if (!response.ok) throw new Error(await response.text());
                    const data = await response.json();
                    
                    if (data.candidates && data.candidates[0] && data.candidates[0].content) {
                        const botResponseText = data.candidates[0].content.parts[0].text;
                        
                        try {
                            const cleanJsonString = botResponseText.replace(/^```json/, '').replace(/```$/, '').trim();
                            const parsedResponse = JSON.parse(cleanJsonString);
                            
                            appendMessage('bot', parsedResponse.reply);
                            apiConversationHistory.push({ role: 'model', parts: [{ text: botResponseText }] });
                            saveHistory();

                            if (parsedResponse.action && parsedResponse.action.type === 'GOTO_PAGE') {
                                const page = parsedResponse.action.page;
                                setTimeout(() => {
                                    window.location.href = `/?page=${page}`; // Corrected redirect
                                }, 2000);
                            }
                        } catch (e) {
                             console.error("JSON Parse Error:", e, "Raw Text:", botResponseText);
                             const cleanedFallbackText = botResponseText.replace(/```json|```/g, '').trim();
                             appendMessage('bot', cleanedFallbackText || "Что-то пошло не так с ответом...");
                             apiConversationHistory.push({ role: 'model', parts: [{ text: cleanedFallbackText }] });
                             saveHistory();
                        }
                    } else { appendMessage('bot', 'Получен странный ответ с небес.'); }
                } catch (error) {
                    console.error('Chat Error:', error);
                    pilotStatus.textContent = 'Проблемы со связью';
                    appendMessage('bot', 'Связь с диспетчером потеряна.');
                }
                if (apiConversationHistory.length > 20) {
                     apiConversationHistory = apiConversationHistory.slice(-20);
                     saveHistory();
                }
            };

            chatSendBtn.addEventListener('click', sendMessage);
            chatInput.addEventListener('keydown', (e) => { if (e.key === 'Enter') { e.preventDefault(); sendMessage(); } });
            
            // Load history on initial page load
            loadHistory();
            // === END: NEW CHATBOT SCRIPT WITH MEMORY ===
        });
    </script>
</body>
</html>

