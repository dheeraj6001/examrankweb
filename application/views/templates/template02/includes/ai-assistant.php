<?php defined('APP_ROOT') || exit; ?>
<style>
    :root { --ps-grad: linear-gradient(135deg,#667eea 0%,#764ba2 100%); }

    #psAiLauncher {
        position: fixed;
        right: 24px;
        bottom: 24px;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: var(--ps-grad);
        color: #fff;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5em;
        box-shadow: 0 10px 30px rgb(102 126 234 / .45);
        cursor: pointer;
        z-index: 1050;
        transition: transform .2s ease, box-shadow .2s ease;
        animation: psAiPulse 2.6s ease-in-out infinite;
    }
    #psAiLauncher:hover { transform: translateY(-3px) scale(1.05); box-shadow: 0 14px 34px rgb(102 126 234 / .55); }
    #psAiLauncher .fa-times { display: none; }
    #psAiLauncher.open .fa-comment-dots { display: none; }
    #psAiLauncher.open .fa-times { display: inline; }
    #psAiLauncher.open { animation: none; }

    @keyframes psAiPulse {
        0%, 100% { box-shadow: 0 10px 30px rgb(102 126 234 / .45), 0 0 0 0 rgb(102 126 234 / .35); }
        50%      { box-shadow: 0 10px 30px rgb(102 126 234 / .45), 0 0 0 10px rgb(102 126 234 / 0); }
    }

    #psAiPanel {
        position: fixed;
        right: 24px;
        bottom: 96px;
        width: 350px;
        max-width: calc(100vw - 32px);
        height: 480px;
        max-height: calc(100vh - 140px);
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 24px 60px rgb(0 0 0 / .25);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        z-index: 1049;
        opacity: 0;
        transform: translateY(16px) scale(.96);
        pointer-events: none;
        transition: opacity .22s ease, transform .22s ease;
        transform-origin: bottom right;
    }
    #psAiPanel.open {
        opacity: 1;
        transform: translateY(0) scale(1);
        pointer-events: auto;
    }

    #psAiPanel .ps-ai-head {
        background: var(--ps-grad);
        color: #fff;
        padding: 16px 18px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    #psAiPanel .ps-ai-head .ps-ai-avatar {
        width: 34px; height: 34px; border-radius: 50%;
        background: rgb(255 255 255 / .18);
        display: flex; align-items: center; justify-content: center;
        font-size: 1em;
    }
    #psAiPanel .ps-ai-head .ps-ai-title { font-weight: 800; font-size: 1em; line-height: 1.2; }
    #psAiPanel .ps-ai-head .ps-ai-status { font-size: .78em; color: rgb(255 255 255 / .8); display: flex; align-items: center; gap: 5px; }
    #psAiPanel .ps-ai-head .ps-ai-status .dot { width: 6px; height: 6px; border-radius: 50%; background: #42e695; display: inline-block; }

    #psAiMessages {
        flex: 1;
        overflow-y: auto;
        padding: 16px;
        display: flex;
        flex-direction: column;
        gap: 10px;
        background: #f7f8fc;
    }
    #psAiMessages::-webkit-scrollbar { width: 6px; }
    #psAiMessages::-webkit-scrollbar-thumb { background: #d8dcf0; border-radius: 6px; }

    .ps-ai-msg {
        max-width: 85%;
        padding: 9px 13px;
        border-radius: 14px;
        font-size: .88em;
        line-height: 1.5;
        white-space: pre-wrap;
        animation: psMsgIn .25s ease both;
    }
    @keyframes psMsgIn { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: translateY(0); } }

    .ps-ai-msg.bot { background: #fff; color: #333; border: 1px solid #ececf5; align-self: flex-start; border-bottom-left-radius: 4px; box-shadow: 0 2px 8px rgb(0 0 0 / .04); }
    .ps-ai-msg.user { background: var(--ps-grad); color: #fff; align-self: flex-end; border-bottom-right-radius: 4px; }
    .ps-ai-msg.error { background: #fff0f0; color: #b02a2a; border: 1px solid #ffd6d6; align-self: flex-start; }

    .ps-ai-typing { align-self: flex-start; display: flex; gap: 4px; padding: 11px 14px; background: #fff; border: 1px solid #ececf5; border-radius: 14px; border-bottom-left-radius: 4px; }
    .ps-ai-typing span { width: 6px; height: 6px; border-radius: 50%; background: #b6bce0; animation: psTypingDot 1.1s infinite ease-in-out; }
    .ps-ai-typing span:nth-child(2) { animation-delay: .15s; }
    .ps-ai-typing span:nth-child(3) { animation-delay: .3s; }
    @keyframes psTypingDot { 0%, 60%, 100% { transform: translateY(0); opacity: .5; } 30% { transform: translateY(-4px); opacity: 1; } }

    #psAiPanel .ps-ai-input {
        display: flex;
        gap: 8px;
        padding: 12px;
        border-top: 1px solid #eee;
        background: #fff;
    }
    #psAiPanel .ps-ai-input input {
        flex: 1;
        border: 1px solid #e2e4f3;
        border-radius: 10px;
        padding: 9px 12px;
        font-size: .88em;
        outline: none;
        transition: border-color .15s;
    }
    #psAiPanel .ps-ai-input input:focus { border-color: #667eea; }
    #psAiPanel .ps-ai-input button {
        width: 38px; height: 38px; flex-shrink: 0;
        border: none; border-radius: 10px;
        background: var(--ps-grad); color: #fff;
        display: flex; align-items: center; justify-content: center;
        cursor: pointer;
        transition: transform .15s ease;
    }
    #psAiPanel .ps-ai-input button:hover { transform: scale(1.06); }
    #psAiPanel .ps-ai-input button:disabled { opacity: .55; cursor: default; transform: none; }

    @media (max-width: 480px) {
        #psAiPanel { right: 16px; bottom: 88px; width: calc(100vw - 32px); }
        #psAiLauncher { right: 16px; bottom: 16px; }
    }
</style>

<button id="psAiLauncher" aria-label="Open AI assistant">
    <i class="fas fa-comment-dots"></i>
    <i class="fas fa-times"></i>
</button>

<div id="psAiPanel">
    <div class="ps-ai-head">
        <div class="ps-ai-avatar"><i class="fas fa-robot"></i></div>
        <div>
            <div class="ps-ai-title">psofts AI</div>
            <div class="ps-ai-status"><span class="dot"></span> Online — ask me anything</div>
        </div>
    </div>
    <div id="psAiMessages"></div>
    <form class="ps-ai-input" id="psAiForm">
        <input type="text" id="psAiInput" placeholder="Ask about a tool..." autocomplete="off" maxlength="2000">
        <button type="submit" id="psAiSend" aria-label="Send"><i class="fas fa-paper-plane"></i></button>
    </form>
</div>

<script>
(function () {
    var launcher = document.getElementById('psAiLauncher');
    var panel = document.getElementById('psAiPanel');
    var messagesEl = document.getElementById('psAiMessages');
    var form = document.getElementById('psAiForm');
    var input = document.getElementById('psAiInput');
    var sendBtn = document.getElementById('psAiSend');

    var history = [];
    var opened = false;
    var sending = false;

    function addMessage(text, role) {
        var div = document.createElement('div');
        div.className = 'ps-ai-msg ' + role;
        div.textContent = text;
        messagesEl.appendChild(div);
        messagesEl.scrollTop = messagesEl.scrollHeight;
        return div;
    }

    function showTyping() {
        var el = document.createElement('div');
        el.className = 'ps-ai-typing';
        el.id = 'psAiTypingIndicator';
        el.innerHTML = '<span></span><span></span><span></span>';
        messagesEl.appendChild(el);
        messagesEl.scrollTop = messagesEl.scrollHeight;
    }

    function hideTyping() {
        var el = document.getElementById('psAiTypingIndicator');
        if (el) el.remove();
    }

    launcher.addEventListener('click', function () {
        opened = !opened;
        launcher.classList.toggle('open', opened);
        panel.classList.toggle('open', opened);
        if (opened) {
            if (!messagesEl.childElementCount) {
                addMessage("Hi! I'm the psofts AI assistant. Ask me what a tool does, or tell me what you're trying to get done and I'll point you to the right one.", 'bot');
            }
            setTimeout(function () { input.focus(); }, 150);
        }
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        var message = input.value.trim();
        if (!message || sending) return;

        addMessage(message, 'user');
        input.value = '';
        sending = true;
        sendBtn.disabled = true;
        showTyping();

        fetch('/ai/chat', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ message: message, history: history })
        })
            .then(function (res) {
                return res.json().then(function (data) { return { ok: res.ok, data: data }; });
            })
            .then(function (result) {
                hideTyping();
                if (!result.ok) {
                    addMessage(result.data.detail || "Sorry, the AI assistant is unavailable right now.", 'error');
                    return;
                }
                var reply = result.data.reply || "Sorry, I couldn't come up with an answer for that.";
                addMessage(reply, 'bot');
                history.push({ role: 'user', content: message });
                history.push({ role: 'model', content: reply });
                if (history.length > 16) history = history.slice(-16);
            })
            .catch(function () {
                hideTyping();
                addMessage("Couldn't reach the AI assistant — please check your connection and try again.", 'error');
            })
            .finally(function () {
                sending = false;
                sendBtn.disabled = false;
            });
    });
})();
</script>
