/**
 * Neon Stories AI Sales Chatbot Frontend Controller
 */
(function () {
    'use strict';

    var TOKEN_KEY = 'neo_chatbot_session_token';
    var OPEN_KEY = 'neo_chatbot_is_open';

    var rootEl = document.getElementById('neoChatbotRoot');
    if (!rootEl) return;

    var launcherBtn = document.getElementById('neoChatLauncher');
    var chatWindow = document.getElementById('neoChatWindow');
    var closeBtn = document.getElementById('neoChatCloseBtn');
    var resetBtn = document.getElementById('neoChatResetBtn');
    var headerWaBtn = document.getElementById('neoChatHeaderWa');
    var titleEl = document.getElementById('neoChatBotTitle');
    var messagesEl = document.getElementById('neoChatMessages');
    var quickBarEl = document.getElementById('neoChatQuickActions');
    var formEl = document.getElementById('neoChatForm');
    var inputEl = document.getElementById('neoChatInput');
    var sendBtn = document.getElementById('neoChatSendBtn');

    var configData = null;
    var isSending = false;

    function getSiteUrl() {
        if (window.App && typeof window.App.getSiteurl === 'function') {
            var url = window.App.getSiteurl();
            return url.endsWith('/') ? url : url + '/';
        }
        return '/';
    }

    function getSessionToken() {
        try {
            var token = sessionStorage.getItem(TOKEN_KEY);
            if (!token) {
                token = 'neo_' + Math.random().toString(36).slice(2) + Date.now().toString(36);
                sessionStorage.setItem(TOKEN_KEY, token);
            }
            return token;
        } catch (e) {
            return 'neo_' + Date.now().toString(36);
        }
    }

    function setSessionToken(token) {
        if (!token) return;
        try {
            sessionStorage.setItem(TOKEN_KEY, token);
        } catch (e) {}
    }

    function escapeHtml(str) {
        var d = document.createElement('div');
        d.textContent = str == null ? '' : String(str);
        return d.innerHTML;
    }

    function formatMessageHtml(text) {
        var html = escapeHtml(text || '');
        // Bold **text**
        html = html.replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>');
        // Inline code `code`
        html = html.replace(/`([^`]+)`/g, '<code class="neo-chat-code">$1</code>');
        // Markdown links [label](url)
        html = html.replace(/\[([^\]]+)\]\((https?:\/\/[^\s)]+)\)/g, '<a href="$2" class="neo-chat-inline-link">$1</a>');
        // Line breaks
        html = html.replace(/\n/g, '<br>');
        return html;
    }

    function scrollToBottom() {
        if (!messagesEl) return;
        messagesEl.scrollTop = messagesEl.scrollHeight;
    }

    function appendMessage(opts) {
        var sender = opts.sender === 'user' ? 'user' : 'bot';
        var wrap = document.createElement('div');
        wrap.className = 'neo-chat-msg neo-chat-msg-' + sender;

        var bubble = document.createElement('div');
        bubble.className = 'neo-chat-bubble';
        bubble.innerHTML = formatMessageHtml(opts.message || '');
        wrap.appendChild(bubble);

        // Product recommendations grid
        if (sender === 'bot' && Array.isArray(opts.products) && opts.products.length > 0) {
            var prodList = document.createElement('div');
            prodList.className = 'neo-chat-products';

            opts.products.forEach(function (p) {
                var card = document.createElement('a');
                card.href = p.url || '#';
                card.className = 'neo-chat-product-card';

                var badgeHtml = p.discount_label
                    ? '<span class="neo-chat-prod-badge">' + escapeHtml(p.discount_label) + '</span>'
                    : '';

                var regularHtml = p.has_discount
                    ? '<span class="neo-chat-prod-old">' + escapeHtml(p.price_formatted) + '</span>'
                    : '';

                card.innerHTML =
                    '<div class="neo-chat-prod-thumb">' +
                        '<img src="' + escapeHtml(p.image || '') + '" alt="' + escapeHtml(p.title || '') + '" loading="lazy">' +
                        badgeHtml +
                    '</div>' +
                    '<div class="neo-chat-prod-info">' +
                        '<span class="neo-chat-prod-cat">' + escapeHtml(p.category || 'Neon Sign') + '</span>' +
                        '<div class="neo-chat-prod-title">' + escapeHtml(p.title || '') + '</div>' +
                        '<div class="neo-chat-prod-price">' +
                            '<span>' + escapeHtml(p.sales_price_formatted || p.price_formatted || '') + '</span>' +
                            regularHtml +
                        '</div>' +
                        '<span class="neo-chat-prod-cta">View Sign <i class="fa-solid fa-arrow-right"></i></span>' +
                    '</div>';

                prodList.appendChild(card);
            });

            wrap.appendChild(prodList);
        }

        // Action CTA button (Customizer / Order Tracking / Policies)
        if (sender === 'bot' && opts.action_link && opts.action_link.url) {
            var actionWrap = document.createElement('div');
            actionWrap.className = 'neo-chat-action-wrap';
            var actionA = document.createElement('a');
            actionA.href = opts.action_link.url;
            actionA.className = 'neo-chat-action-btn';
            actionA.innerHTML = '<span>' + escapeHtml(opts.action_link.label || 'Open Page') + '</span> <i class="fa-solid fa-arrow-up-right-from-square"></i>';
            actionWrap.appendChild(actionA);
            wrap.appendChild(actionWrap);
        }

        // WhatsApp Support button
        if (sender === 'bot' && opts.show_whatsapp && (opts.whatsapp_url || (configData && configData.whatsapp_url))) {
            var waWrap = document.createElement('div');
            waWrap.className = 'neo-chat-action-wrap';
            var waBtn = document.createElement('a');
            waBtn.href = opts.whatsapp_url || configData.whatsapp_url;
            waBtn.target = '_blank';
            waBtn.rel = 'noopener noreferrer';
            waBtn.className = 'neo-chat-wa-cta';
            waBtn.innerHTML = '<i class="fa-brands fa-whatsapp"></i> <span>Chat with Support on WhatsApp</span>';
            waWrap.appendChild(waBtn);
            wrap.appendChild(waWrap);
        }

        messagesEl.appendChild(wrap);
        scrollToBottom();
    }

    function showTyping() {
        removeTyping();
        var typing = document.createElement('div');
        typing.id = 'neoChatTyping';
        typing.className = 'neo-chat-msg neo-chat-msg-bot';
        typing.innerHTML = '<div class="neo-chat-bubble neo-chat-typing"><span></span><span></span><span></span></div>';
        messagesEl.appendChild(typing);
        scrollToBottom();
    }

    function removeTyping() {
        var existing = document.getElementById('neoChatTyping');
        if (existing) existing.remove();
    }

    function renderQuickActions(actions) {
        if (!quickBarEl) return;
        quickBarEl.innerHTML = '';
        if (!Array.isArray(actions) || actions.length === 0) return;

        actions.forEach(function (label) {
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'neo-chat-quick-chip';
            btn.textContent = label;
            btn.addEventListener('click', function () {
                sendMessage(label);
            });
            quickBarEl.appendChild(btn);
        });
    }

    function openChat() {
        chatWindow.classList.add('is-open');
        chatWindow.setAttribute('aria-hidden', 'false');
        launcherBtn.classList.add('is-hidden');
        try { sessionStorage.setItem(OPEN_KEY, '1'); } catch (e) {}
        setTimeout(function () {
            if (inputEl && window.innerWidth > 575) {
                inputEl.focus();
            }
            scrollToBottom();
        }, 120);
    }

    function closeChat() {
        chatWindow.classList.remove('is-open');
        chatWindow.setAttribute('aria-hidden', 'true');
        launcherBtn.classList.remove('is-hidden');
        try { sessionStorage.setItem(OPEN_KEY, '0'); } catch (e) {}
    }

    function sendMessage(text) {
        var clean = (text || '').trim();
        if (!clean || isSending) return;

        isSending = true;
        if (sendBtn) sendBtn.disabled = true;
        if (inputEl) inputEl.value = '';

        appendMessage({ sender: 'user', message: clean });
        showTyping();

        fetch(getSiteUrl() + 'chatbot/message', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                message: clean,
                session_token: getSessionToken(),
                page_url: window.location.href
            })
        })
        .then(function (r) { return r.json(); })
        .then(function (res) {
            removeTyping();
            isSending = false;
            if (sendBtn) sendBtn.disabled = false;

            if (res && res.session_token) {
                setSessionToken(res.session_token);
            }

            if (res && res.success) {
                appendMessage({
                    sender: 'bot',
                    message: res.reply,
                    products: res.products || [],
                    action_link: res.action_link || null,
                    show_whatsapp: !!res.show_whatsapp,
                    whatsapp_url: res.whatsapp_url || ''
                });
                if (Array.isArray(res.quick_replies) && res.quick_replies.length > 0) {
                    renderQuickActions(res.quick_replies);
                }
                if (res.redirect_url) {
                    try {
                        var targetUrl = new URL(res.redirect_url, window.location.origin);
                        if (targetUrl.origin === window.location.origin) {
                            setTimeout(function () {
                                window.location.href = targetUrl.href;
                            }, 900);
                        }
                    } catch (e) {}
                }
            } else {
                appendMessage({
                    sender: 'bot',
                    message: (res && res.message) ? res.message : 'Something went wrong. Please try again or reach us on WhatsApp.',
                    show_whatsapp: true
                });
            }
        })
        .catch(function () {
            removeTyping();
            isSending = false;
            if (sendBtn) sendBtn.disabled = false;
            appendMessage({
                sender: 'bot',
                message: 'Connection issue. Please try again in a moment or connect with our team on WhatsApp.',
                show_whatsapp: true
            });
        });
    }

    function resetConversation() {
        var newToken = 'neo_' + Math.random().toString(36).slice(2) + Date.now().toString(36);
        setSessionToken(newToken);
        messagesEl.innerHTML = '';
        if (configData) {
            appendMessage({ sender: 'bot', message: configData.welcome_message });
            renderQuickActions(configData.quick_actions || []);
        }
    }

    function init() {
        var path = window.location.pathname.toLowerCase();
        if (path.indexOf('/admin') !== -1) return;

        var token = getSessionToken();

        fetch(getSiteUrl() + 'chatbot/init?token=' + encodeURIComponent(token), {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function (r) { return r.json(); })
        .then(function (res) {
            if (!res || !res.enabled) return;

            configData = res;
            if (titleEl && res.bot_name) titleEl.textContent = res.bot_name;
            if (headerWaBtn && res.whatsapp_url) headerWaBtn.href = res.whatsapp_url;

            rootEl.classList.remove('d-none');

            messagesEl.innerHTML = '';
            appendMessage({ sender: 'bot', message: res.welcome_message });

            if (Array.isArray(res.history) && res.history.length > 0) {
                res.history.forEach(function (item) {
                    appendMessage({
                        sender: item.sender,
                        message: item.message,
                        products: item.products || []
                    });
                });
            }

            renderQuickActions(res.quick_actions || []);

            try {
                if (sessionStorage.getItem(OPEN_KEY) === '1') {
                    openChat();
                }
            } catch (e) {}
        })
        .catch(function () {});
    }

    if (launcherBtn) launcherBtn.addEventListener('click', openChat);
    if (closeBtn) closeBtn.addEventListener('click', closeChat);
    if (resetBtn) resetBtn.addEventListener('click', resetConversation);

    if (formEl) {
        formEl.addEventListener('submit', function (e) {
            e.preventDefault();
            if (inputEl) {
                sendMessage(inputEl.value);
            }
        });
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && chatWindow && chatWindow.classList.contains('is-open')) {
            closeChat();
        }
    });

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

    window.NeoChatbot = {
        open: openChat,
        close: closeChat,
        ask: function (msg) {
            openChat();
            sendMessage(msg);
        }
    };
})();
