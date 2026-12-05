<!-- Neon Stories AI Sales Chatbot Widget -->
<div id="neoChatbotRoot" class="neo-chatbot-root d-none" aria-live="polite">
    <!-- Floating Launcher Button -->
    <button type="button" id="neoChatLauncher" class="neo-chat-launcher" aria-label="Open Neon AI Assistant" title="Chat with Neon AI">
        <span class="neo-chat-launcher-glow" aria-hidden="true"></span>
        <span class="neo-chat-launcher-icon">
           <img src="<?=base_url('public/assets/template/assets/images/aidp.webp');?>" width="100%" />
        </span>
        <!-- <span class="neo-chat-launcher-badge">AI</span> -->
    </button>

    <!-- Chat Window -->
    <div id="neoChatWindow" class="neo-chat-window" role="dialog" aria-modal="false" aria-labelledby="neoChatBotTitle" aria-hidden="true">
        <div class="neo-chat-header">
            <div class="neo-chat-brand">
                <div class="neo-chat-avatar">
                    <!-- <i class="fa-solid fa-sparkles"></i>
                    <span class="neo-chat-online-dot"></span> -->
                    <img src="<?=base_url('public/assets/template/assets/images/aidp.webp');?>" width="100%" />
                </div>
                <div>
                    <h4 id="neoChatBotTitle" class="neo-chat-title">Neon AI Assistant</h4>
                    <span class="neo-chat-subtitle">Online • Sales &amp; Custom Concierge</span>
                </div>
            </div>
            <div class="neo-chat-header-actions">
                <a href="#" id="neoChatHeaderWa" target="_blank" rel="noopener noreferrer" class="neo-chat-icon-btn neo-wa-btn" title="Chat on WhatsApp" aria-label="WhatsApp Support">
                    <i class="fa-brands fa-whatsapp"></i>
                </a>
                <button type="button" id="neoChatResetBtn" class="neo-chat-icon-btn" title="Start New Chat" aria-label="New Chat">
                    <i class="fa-solid fa-rotate-right"></i>
                </button>
                <button type="button" id="neoChatCloseBtn" class="neo-chat-icon-btn" title="Close Chat" aria-label="Close Chat">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>

        <div id="neoChatMessages" class="neo-chat-messages"></div>

        <div id="neoChatQuickActions" class="neo-chat-quick-bar"></div>

        <form id="neoChatForm" class="neo-chat-input-bar" autocomplete="off">
            <input type="text" id="neoChatInput" class="neo-chat-input" placeholder="Ask about neon signs, custom sizes, orders..." maxlength="1000" aria-label="Type your message">
            <button type="submit" id="neoChatSendBtn" class="neo-chat-send-btn" aria-label="Send message">
                <i class="fa-solid fa-paper-plane-top fa-paper-plane"></i>
            </button>
        </form>
    </div>
</div>
