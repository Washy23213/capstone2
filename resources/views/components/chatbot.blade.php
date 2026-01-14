<!-- Chatbot Toggle Button -->
<div id="chatbot-toggle" class="chatbot-toggle">
    <i class='bx bx-message-rounded-dots'></i>
</div>

<!-- Chatbot Container -->
<div id="chatbot-container" class="chatbot-container">
    <div class="chatbot-header">
        <span>CMU Assistant</span>
        <button id="chatbot-clear" title="Clear Chat">🗑️</button>
        <button id="chatbot-close">&times;</button>
    </div>
    <div class="chatbot-body" id="chatbot-body">
         <!-- Messages will be loaded from localStorage or JS -->
    </div>
    <div class="chatbot-footer">
        <input type="text" id="chatbot-input" placeholder="Type your message..." />
        <button id="chatbot-send"><i class='bx bx-send'></i></button>
    </div>
</div>
