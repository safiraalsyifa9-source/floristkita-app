<div id="florist-ai-chat">
    <button id="ai-chat-toggle" type="button">
        🌸 Chat AI FLORISTKITA
    </button>

    <div id="ai-chat-window" class="ai-hidden">
        <div class="ai-header">
            <div>
                <strong>🌸 Asisten FLORISTKITA</strong>
                <small>Siap membantu Anda</small>
            </div>
            <button id="ai-chat-close" type="button">×</button>
        </div>

        <div id="ai-chat-messages">
            <div class="ai-message ai-bot">
                Halo! Selamat datang di FLORISTKITA 🌷
                Ada yang bisa saya bantu?
            </div>
        </div>

        <form id="ai-chat-form">
            <input
                type="text"
                id="ai-chat-input"
                placeholder="Tulis pesan Anda..."
                maxlength="2000"
                required
            >
            <button type="submit">Kirim</button>
        </form>
    </div>
</div>

<style>
#florist-ai-chat {
    font-family: Arial, sans-serif;
}

#ai-chat-toggle {
    position: fixed;
    bottom: 25px;
    right: 25px;
    z-index: 9999;
    border: none;
    border-radius: 30px;
    padding: 14px 20px;
    background: #d98ca5;
    color: white;
    font-weight: bold;
    cursor: pointer;
    box-shadow: 0 4px 15px #0002;
}

#ai-chat-window {
    position: fixed;
    bottom: 85px;
    right: 25px;
    width: 350px;
    max-width: calc(100vw - 30px);
    height: 460px;
    max-height: calc(100vh - 120px);
    background: white;
    border-radius: 16px;
    box-shadow: 0 5px 25px #0003;
    z-index: 9999;
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

.ai-hidden {
    display: none !important;
}

.ai-header {
    background: #d98ca5;
    color: white;
    padding: 16px;
    display: flex;
    justify-content: space-between;
}

.ai-header small {
    display: block;
    margin-top: 5px;
}

.ai-header button {
    border: none;
    background: transparent;
    color: white;
    font-size: 25px;
    cursor: pointer;
}

#ai-chat-messages {
    flex: 1;
    overflow-y: auto;
    padding: 15px;
    background: #fff8fa;
}

.ai-message {
    padding: 11px 13px;
    border-radius: 12px;
    margin-bottom: 12px;
    max-width: 85%;
    font-size: 14px;
    line-height: 1.5;
    white-space: pre-wrap;
    overflow-wrap: anywhere;
}

.ai-bot {
    background: #f4e4eb;
    color: #49343d;
}

.ai-user {
    background: #d98ca5;
    color: white;
    margin-left: auto;
}

#ai-chat-form {
    display: flex;
    padding: 12px;
    gap: 8px;
    border-top: 1px solid #eee;
}

#ai-chat-input {
    flex: 1;
    min-width: 0;
    padding: 11px;
    border: 1px solid #ddd;
    border-radius: 20px;
    outline: none;
}

#ai-chat-form button {
    border: none;
    background: #d98ca5;
    color: white;
    padding: 10px 14px;
    border-radius: 20px;
    cursor: pointer;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggle = document.getElementById('ai-chat-toggle');
    const close = document.getElementById('ai-chat-close');
    const windowChat = document.getElementById('ai-chat-window');
    const form = document.getElementById('ai-chat-form');
    const input = document.getElementById('ai-chat-input');
    const messages = document.getElementById('ai-chat-messages');

    if (!toggle || !windowChat || !form) return;

    toggle.addEventListener('click', function () {
        windowChat.classList.toggle('ai-hidden');
    });

    close.addEventListener('click', function () {
        windowChat.classList.add('ai-hidden');
    });

    function addMessage(text, type) {
        const div = document.createElement('div');
        div.className = 'ai-message ' + type;
        div.textContent = text;
        messages.appendChild(div);
        messages.scrollTop = messages.scrollHeight;
        return div;
    }

    form.addEventListener('submit', async function (e) {
        e.preventDefault();

        const message = input.value.trim();
        if (!message) return;

        addMessage(message, 'ai-user');
        input.value = '';

        const loading = addMessage('AI sedang mengetik...', 'ai-bot');

        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}';
            const response = await fetch("{{ route('ai.chat', [], false) }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ message: message })
            });

            const rawText = await response.text();
            let data = null;

            try {
                data = JSON.parse(rawText);
            } catch (parseError) {
                console.error('AI response bukan JSON (HTTP ' + response.status + '):', rawText.slice(0, 300));
                loading.textContent = 'Maaf, koneksi AI sedang bermasalah (HTTP ' + response.status + ').';
                return;
            }

            if (response.status === 419) {
                loading.textContent = 'Sesi Anda telah berakhir. Silakan muat ulang halaman lalu coba lagi.';
                return;
            }

            if (response.status === 429) {
                loading.textContent = 'Terlalu banyak pesan. Mohon tunggu sebentar sebelum mengirim lagi.';
                return;
            }

            loading.textContent = data?.reply || 'Maaf, terjadi kesalahan.';

        } catch (error) {
            console.error('AI fetch error:', error);
            loading.textContent = 'Maaf, koneksi AI sedang bermasalah.';
        }
    });
});
</script>
