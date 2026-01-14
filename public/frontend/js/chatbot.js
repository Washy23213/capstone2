document.addEventListener("DOMContentLoaded", () => {
    const toggle = document.getElementById("chatbot-toggle");
    const container = document.getElementById("chatbot-container");
    const closeBtn = document.getElementById("chatbot-close");
    const clearBtn = document.getElementById("chatbot-clear");
    const sendBtn = document.getElementById("chatbot-send");
    const input = document.getElementById("chatbot-input");
    const body = document.getElementById("chatbot-body");

    // =========================
    // Load saved chat messages from localStorage
    // =========================
    const savedMessages = JSON.parse(localStorage.getItem("chatMessages") || "[]");

    savedMessages.forEach(msg => {
        appendMessage(msg.sender, msg.text);
    });

    // Always show initial bot greeting
    if (!savedMessages.find(m => m.text === "Hello! How can I assist you today?")) {
        appendMessage("bot", "Hello! How can I assist you today?");
    }

    // =========================
    // Toggle chatbot open/close
    // =========================
    toggle.addEventListener("click", () => {
        container.style.display = container.style.display === "flex" ? "none" : "flex";
    });

    closeBtn.addEventListener("click", () => {
        container.style.display = "none";
    });

    // =========================
    // Clear chat (keep initial greeting)
    // =========================
    clearBtn.addEventListener("click", () => {
        localStorage.setItem("chatMessages", JSON.stringify([
            { sender: "bot", text: "Hello! How can I assist you today?" }
        ]));
        body.innerHTML = "";
        appendMessage("bot", "Hello! How can I assist you today?");
    });

    // =========================
    // Send message
    // =========================
    sendBtn.addEventListener("click", sendMessage);
    input.addEventListener("keydown", e => { if (e.key === "Enter") sendMessage(); });

    function sendMessage() {
        const message = input.value.trim();
        if (!message) return;

        // Append user message and save
        appendMessage("user", message);
        saveMessage("user", message);

        input.value = "";

        // Simulate bot response
        setTimeout(() => {
            const botResponse = "I’m still learning. You said: " + message;
            appendMessage("bot", botResponse);
            saveMessage("bot", botResponse);
        }, 500);
    }

    // =========================
    // Append message to chat window
    // =========================
    function appendMessage(sender, text) {
        const msgDiv = document.createElement("div");
        msgDiv.classList.add("chatbot-message", sender === "user" ? "user-message" : "bot-message");
        msgDiv.innerText = text;
        body.appendChild(msgDiv);
        body.scrollTop = body.scrollHeight;
    }

    // =========================
    // Save message to localStorage
    // =========================
    function saveMessage(sender, text) {
        const messages = JSON.parse(localStorage.getItem("chatMessages") || "[]");
        messages.push({ sender, text });
        localStorage.setItem("chatMessages", JSON.stringify(messages));
    }
});
