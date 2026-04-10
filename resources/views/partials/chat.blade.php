<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood Donation Chatbot</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

    <div id="chatbot-widget" class="fixed bottom-6 right-6 z-50 flex flex-col items-end">

        <!-- Chat toggle button as image -->
        <button id="chatbot-toggle" class="p-0 border-none bg-transparent cursor-pointer">
            <img src="{{ asset('gallery/bloopichat.png') }}" alt="Chatbot" class="w-20 h-20 rounded-full shadow-lg hover:shadow-xl transition">
        </button>

        <!-- Chat window -->
        <div id="chatbot-box" class="hidden mt-3 w-[480px] h-[550px] bg-white rounded-2xl shadow-2xl flex flex-col overflow-hidden">
            <!-- Header -->
            <div class="bg-[#b91c1c] text-white p-4 flex justify-between items-center rounded-t-2xl">
                <span class="font-semibold text-lg">Bloopy Chatbot  </span>
                <button id="chatbot-close" class="text-white text-2xl font-bold hover:text-gray-200">&times;</button>
            </div>

            <!-- Messages -->
            <div id="chatbot-messages" class="flex-1 p-4 overflow-y-auto text-base text-gray-700 bg-gray-50 space-y-2"></div>

            <!-- Input area -->
            <div class="flex border-t p-3">
                <input id="chatbot-input" type="text" placeholder="Ask about blood donation..." 
                       class="flex-1 p-3 border rounded-l-lg text-base focus:outline-none">
                <button id="chatbot-send" class="bg-[#b91c1c] text-white px-6 rounded-r-lg hover:bg-[#991b1b] transition text-base font-medium">
                    Send
                </button>
            </div>
        </div>
    </div>

    <script>
        const toggleBtn = document.getElementById("chatbot-toggle");
        const chatBox = document.getElementById("chatbot-box");
        const closeBtn = document.getElementById("chatbot-close");
        const sendBtn = document.getElementById("chatbot-send");
        const input = document.getElementById("chatbot-input");
        const messages = document.getElementById("chatbot-messages");

        // Toggle chatbox visibility
        toggleBtn.addEventListener("click", () => {
            chatBox.classList.toggle("hidden");

            if (!chatBox.classList.contains("hidden") && messages.innerHTML.trim() === "") {
                showWelcomeMessage();
            }
        });

        closeBtn.addEventListener("click", () => {
            chatBox.classList.add("hidden");
        });

        // Function to show welcome message and suggestions
        function showWelcomeMessage() {
            const welcomeText = `
                <div class="text-left text-green-700 font-medium bg-green-50 p-3 rounded-lg">
                    Bloopy: Welcome to <b>B.A.S.I.C</b>! How may I help you today?
                </div>
                <div class="flex flex-wrap gap-2 mt-3">
                    ${createSuggestionButton("Can I donate blood?")}
                    ${createSuggestionButton("What are the requirements to donate blood?")}
                    ${createSuggestionButton("How often can I donate blood?")}
                </div>
            `;
            messages.innerHTML += welcomeText;
        }

        // Create suggested question button
        function createSuggestionButton(text) {
            return `
                <button class="suggestion-btn bg-gray-200 hover:bg-gray-300 text-gray-800 px-3 py-1 rounded-full text-sm transition">
                    ${text}
                </button>
            `;
        }

        // Handle click on suggested question
        document.addEventListener("click", (e) => {
            if (e.target.classList.contains("suggestion-btn")) {
                input.value = e.target.textContent;
                sendMessage();
            }
        });

        // Send message
        async function sendMessage() {
            const text = input.value.trim();
            if (!text) return;

            // Show user message
            messages.innerHTML += `<div class="text-right text-blue-600 mb-2 font-medium">You: ${text}</div>`;
            input.value = "";
            messages.scrollTop = messages.scrollHeight;

            try {
                const response = await fetch("{{ route('chatbot.ask') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content")
                    },
                    body: JSON.stringify({ message: text })
                });

                const data = await response.json();
                messages.innerHTML += `<div class="text-left text-green-600 mb-2 font-medium">Bot: ${data.reply}</div>`;
                messages.scrollTop = messages.scrollHeight;
            } catch (error) {
                messages.innerHTML += `<div class="text-left text-red-600 mb-2 font-medium">Bot: Sorry, something went wrong.</div>`;
            }
        }

        sendBtn.addEventListener("click", sendMessage);
        input.addEventListener("keypress", (e) => {
            if (e.key === "Enter") sendMessage();
        });
    </script>

</body>
</html>
