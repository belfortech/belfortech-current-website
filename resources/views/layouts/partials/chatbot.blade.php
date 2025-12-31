@if (config('chatbot.enabled'))
    <div id="aiChatbotWidget" class="ai-chatbot collapsed"
        data-endpoint="{{ route('chatbot.message') }}"
        data-contact-endpoint="{{ route('chatbot.contact') }}"
        style="position: fixed; bottom: 24px; right: 24px;">
        <div class="ai-chatbot__panel">
            <div class="ai-chatbot__header">
                <div class="ai-chatbot__identity">
                    <div class="ai-chatbot__avatar">AI</div>
                    <div>
                        <p class="ai-chatbot__label">Belfor ChatAI</p>
                        <p class="ai-chatbot__status">
                            <span class="ai-chatbot__status-dot is-online"></span>
                            <span data-role="status">Online - Typically replies in under a minute</span>
                        </p>
                    </div>
                </div>
                <div class="ai-chatbot__header-actions">
                    <button type="button" class="ai-chatbot__utility" data-role="new-chat">
                        <i class="tji-rotate-right"></i>
                        <span>New chat</span>
                    </button>
                    <button class="ai-chatbot__close" type="button" data-action="close" aria-label="Close chatbot">
                        &times;
                    </button>
                </div>
            </div>

            <div class="ai-chatbot__body">
                <div class="ai-chatbot__hero">
                    <p class="ai-chatbot__hero-eyebrow">Belfor ChatAI</p>
                    <p class="ai-chatbot__hero-title">Instant answers about Belfor Tech</p>
                    <p class="ai-chatbot__hero-subtitle">Ask anything about our expertise, services, timelines, or engagement models.</p>
                </div>

                <div class="ai-chatbot__suggestions" data-role="suggestions">
                    <button type="button" data-role="suggestion"
                        data-message="Can you outline Belfor Tech's core services and industries served?">
                        Can you outline Belfor Tech's core services and industries served?
                    </button>
                    <button type="button" data-role="suggestion"
                        data-message="How does onboarding work if we start a new project with Belfor Tech?">
                        How does onboarding work if we start a new project with Belfor Tech?
                    </button>
                    <button type="button" data-role="suggestion"
                        data-message="What AI automation or integration projects have you delivered recently?">
                        What AI automation or integration projects have you delivered recently?
                    </button>
                    <button type="button" data-role="suggestion"
                        data-message="Who can I talk to for an urgent enterprise support request?">
                        Who can I talk to for an urgent enterprise support request?
                    </button>
                </div>

                <div class="ai-chatbot__messages" data-role="messages">
                    <div class="ai-chatbot__message ai-chatbot__message--bot">
                        <div class="ai-chatbot__message-avatar">AI</div>
                        <div class="ai-chatbot__bubble">
                            <div class="ai-chatbot__message-meta">
                                <span>Belfor ChatAI</span>
                                <time>Just now</time>
                            </div>
                            <div class="ai-chatbot__message-content">
                                Hi! I'm the Belfor Tech AI assistant. How can I help you today?
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="ai-chatbot__error" data-role="error" aria-live="polite"></div>

            <form class="ai-chatbot__composer" data-role="composer">
                <div class="ai-chatbot__composer-field">
                    <textarea name="message" rows="1" placeholder="Message Belfor Copilot..." required></textarea>
                    <div class="ai-chatbot__composer-hint">Press Enter to send | Shift + Enter for a new line</div>
                </div>
                <button type="submit" class="ai-chatbot__composer-submit">
                    <span class="visually-hidden">Send</span>
                    <i class="tji-arrow-right-long"></i>
                </button>
            </form>

            <div class="ai-chatbot__meta">
                Belfor ChatAI uses AI to draft answers. Please verify critical information.
            </div>

            <div class="ai-chatbot__contact-panel" data-role="contact-panel" aria-hidden="true">
                <div class="ai-chatbot__contact-card">
                    <h4>Before you go</h4>
                    <p>Could you share your contact details so our team can follow up?</p>
                    <form data-role="contact-form">
                        <label>
                            <span>Name</span>
                            <input type="text" name="name" required>
                        </label>
                        <label>
                            <span>Email</span>
                            <input type="email" name="email" required>
                        </label>
                        <label>
                            <span>Phone (optional)</span>
                            <input type="text" name="phone">
                        </label>
                        <button type="submit">
                            Share details
                        </button>
                    </form>
                    <button type="button" class="ai-chatbot__contact-skip" data-role="contact-skip">
                        Not now
                    </button>
                    <div class="ai-chatbot__contact-feedback" data-role="contact-feedback" aria-live="polite"></div>
                </div>
            </div>
        </div>

        <button class="ai-chatbot__toggle" data-action="toggle" type="button">
            <span class="ai-chatbot__toggle-icon">
                <span>AI</span>
            </span>
            <span class="ai-chatbot__toggle-label">
                <strong>Belfor ChatAI</strong>
                <small>Chat with Smart AI partner</small>
            </span>
        </button>
    </div>

    @once
        <style>
            .ai-chatbot,
            .ai-chatbot *,
            .ai-chatbot *::before,
            .ai-chatbot *::after {
                box-sizing: border-box;
            }

            .ai-chatbot {
                position: fixed;
                bottom: 24px;
                right: 24px;
                z-index: 10000;
                font-family: var(--tj-ff-heading, 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif);
                display: inline-flex;
                flex-direction: column;
                align-items: flex-end;
                gap: 12px;
                color: var(--tj-color-theme-dark, #0f172a);
                --ai-color-primary: var(--tj-color-theme-primary, #2563eb);
                --ai-color-muted: #5b6472;
                --ai-color-border: rgba(15, 23, 42, 0.12);
            }

            .ai-chatbot.collapsed {
                pointer-events: none;
            }

            .ai-chatbot.collapsed .ai-chatbot__toggle,
            .ai-chatbot.collapsed .ai-chatbot__toggle * {
                pointer-events: auto;
            }

            .ai-chatbot__panel {
                width: min(420px, calc(100vw - 32px));
                height: min(640px, calc(100vh - 80px));
                border-radius: 20px;
                background: linear-gradient(180deg, rgba(255, 255, 255, 0.98), rgba(248, 250, 252, 0.98));
                border: 1px solid rgba(15, 23, 42, 0.08);
                box-shadow: 0 20px 60px rgba(15, 23, 42, 0.35);
                display: flex;
                flex-direction: column;
                overflow: hidden;
                position: relative;
                backdrop-filter: blur(16px);
                transform-origin: bottom right;
                transition: transform 0.3s ease, opacity 0.25s ease, visibility 0.25s ease;
            }

            .ai-chatbot__panel::before {
                content: '';
                position: absolute;
                inset: 0;
                background: radial-gradient(circle at top right, rgba(37, 99, 235, 0.12), transparent 45%),
                    radial-gradient(circle at bottom, rgba(14, 165, 233, 0.15), transparent 40%);
                pointer-events: none;
                z-index: 0;
            }

            .ai-chatbot__panel > * {
                position: relative;
                z-index: 1;
            }

            .ai-chatbot.collapsed .ai-chatbot__panel {
                transform: translateY(12px) scale(0.9);
                opacity: 0;
                visibility: hidden;
                pointer-events: none;
            }

            .ai-chatbot__header {
                padding: 18px 20px 14px;
                display: flex;
                justify-content: space-between;
                gap: 16px;
                border-bottom: 1px solid var(--ai-color-border);
            }

            .ai-chatbot__identity {
                display: flex;
                gap: 12px;
                align-items: center;
            }

            .ai-chatbot__avatar {
                width: 44px;
                height: 44px;
                border-radius: 14px;
                background: rgba(37, 99, 235, 0.08);
                color: var(--ai-color-primary);
                font-weight: 700;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .ai-chatbot__label {
                font-weight: 600;
                margin: 0;
                color: var(--tj-color-theme-dark, #0f172a);
            }

            .ai-chatbot__status {
                margin: 0;
                font-size: 13px;
                color: var(--ai-color-muted);
                display: flex;
                align-items: center;
                gap: 6px;
            }

            .ai-chatbot__status-dot {
                width: 8px;
                height: 8px;
                border-radius: 999px;
                background: #22c55e;
                display: inline-block;
                animation: aiPulse 2s ease infinite;
            }

            .ai-chatbot__header-actions {
                display: flex;
                align-items: center;
                gap: 8px;
            }

            .ai-chatbot__utility {
                border: 1px solid var(--ai-color-border);
                background: transparent;
                border-radius: 999px;
                padding: 6px 12px;
                font-size: 13px;
                font-weight: 600;
                color: var(--ai-color-muted);
                display: flex;
                align-items: center;
                gap: 6px;
                cursor: pointer;
                transition: border-color 0.2s ease, color 0.2s ease;
            }

            .ai-chatbot__utility:hover {
                border-color: var(--ai-color-primary);
                color: var(--ai-color-primary);
            }

            .ai-chatbot__close {
                border: none;
                background: transparent;
                font-size: 26px;
                line-height: 1;
                cursor: pointer;
                color: var(--ai-color-muted);
            }

            .ai-chatbot__body {
                flex: 1;
                display: flex;
                flex-direction: column;
                gap: 14px;
                padding: 16px 20px 0;
                overflow: hidden;
            }

            .ai-chatbot__hero {
                padding: 16px;
                border-radius: 16px;
                background: linear-gradient(135deg, rgba(37, 99, 235, 0.1), rgba(14, 165, 233, 0.08));
                border: 1px solid rgba(37, 99, 235, 0.12);
            }

            .ai-chatbot__hero-eyebrow {
                margin: 0 0 6px;
                font-size: 12px;
                letter-spacing: 0.08em;
                text-transform: uppercase;
                color: var(--ai-color-muted);
            }

            .ai-chatbot__hero-title {
                margin: 0;
                font-size: 18px;
                font-weight: 600;
                color: var(--tj-color-theme-dark, #0f172a);
            }

            .ai-chatbot__hero-subtitle {
                margin: 6px 0 0;
                font-size: 13px;
                color: var(--ai-color-muted);
                line-height: 1.5;
            }

            .ai-chatbot.has-history .ai-chatbot__hero,
            .ai-chatbot.has-history .ai-chatbot__suggestions {
                display: none;
            }

            .ai-chatbot__suggestions {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }

            .ai-chatbot__suggestions button {
                border: 1px solid var(--ai-color-border);
                border-radius: 14px;
                background: #fff;
                padding: 10px 12px;
                font-size: 13px;
                text-align: left;
                cursor: pointer;
                color: var(--tj-color-theme-dark, #0f172a);
                transition: border-color 0.2s ease, box-shadow 0.2s ease;
            }

            .ai-chatbot__suggestions button:hover {
                border-color: var(--ai-color-primary);
                box-shadow: 0 5px 14px rgba(37, 99, 235, 0.1);
            }

            .ai-chatbot__messages {
                flex: 1;
                overflow-y: auto;
                padding: 4px 2px 20px;
                display: flex;
                flex-direction: column;
                gap: 16px;
            }

            .ai-chatbot__messages::-webkit-scrollbar {
                width: 6px;
            }

            .ai-chatbot__messages::-webkit-scrollbar-thumb {
                background: rgba(15, 23, 42, 0.15);
                border-radius: 999px;
            }

            .ai-chatbot__message {
                display: flex;
                gap: 12px;
                align-items: flex-start;
                animation: aiMessageIntro 0.25s ease;
            }

            .ai-chatbot__message-avatar {
                width: 34px;
                height: 34px;
                border-radius: 12px;
                background: rgba(37, 99, 235, 0.08);
                color: var(--ai-color-primary);
                font-size: 12px;
                font-weight: 600;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .ai-chatbot__bubble {
                background: #fff;
                border-radius: 18px;
                padding: 12px 14px;
                border: 1px solid rgba(15, 23, 42, 0.05);
                max-width: 90%;
                box-shadow: 0 6px 20px rgba(15, 23, 42, 0.05);
            }

            .ai-chatbot__message-meta {
                display: flex;
                justify-content: space-between;
                font-size: 12px;
                color: var(--ai-color-muted);
                margin-bottom: 6px;
            }

            .ai-chatbot__message-content {
                font-size: 14px;
                color: var(--tj-color-theme-dark, #0f172a);
                line-height: 1.5;
                white-space: pre-line;
            }

            .ai-chatbot__message--user {
                flex-direction: row-reverse;
            }

            .ai-chatbot__message--user .ai-chatbot__message-avatar {
                background: rgba(15, 23, 42, 0.08);
                color: #0f172a;
            }

            .ai-chatbot__message--user .ai-chatbot__bubble {
                background: var(--ai-color-primary);
                color: #fff;
                border-color: transparent;
            }

            .ai-chatbot__message--user .ai-chatbot__message-meta {
                color: rgba(255, 255, 255, 0.8);
            }

            .ai-chatbot__message--user .ai-chatbot__message-content {
                color: #fff;
            }

            .ai-chatbot__message--thinking .ai-chatbot__bubble {
                border-style: dashed;
            }

            .ai-chatbot__message--thinking .ai-chatbot__message-content::after {
                content: '...';
                display: inline-block;
                margin-left: 6px;
                animation: aiThinking 1s infinite;
            }

            .ai-chatbot__composer {
                padding: 14px 16px;
                border-top: 1px solid var(--ai-color-border);
                display: flex;
                gap: 10px;
                align-items: flex-end;
            }

            .ai-chatbot__composer-field {
                flex: 1;
                display: flex;
                flex-direction: column;
                gap: 6px;
            }

            .ai-chatbot__composer textarea {
                width: 100%;
                border-radius: 14px;
                border: 1px solid var(--ai-color-border);
                padding: 10px 14px;
                resize: none;
                min-height: 46px;
                max-height: 160px;
                font-size: 14px;
                line-height: 1.5;
            }

            .ai-chatbot__composer textarea:focus {
                outline: 2px solid rgba(37, 99, 235, 0.3);
                border-color: transparent;
            }

            .ai-chatbot__composer-hint {
                font-size: 12px;
                color: var(--ai-color-muted);
            }

            .ai-chatbot__composer-submit {
                width: 48px;
                height: 48px;
                border-radius: 16px;
                border: none;
                background: var(--ai-color-primary);
                color: #fff;
                display: flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                box-shadow: 0 10px 25px rgba(37, 99, 235, 0.35);
                transition: transform 0.2s ease;
            }

            .ai-chatbot__composer-submit:disabled {
                opacity: 0.4;
                cursor: not-allowed;
                box-shadow: none;
            }

            .ai-chatbot__composer-submit:hover:not(:disabled) {
                transform: translateY(-1px);
            }

            .ai-chatbot__meta {
                padding: 0 20px 18px;
                font-size: 12px;
                color: var(--ai-color-muted);
                text-align: center;
            }

            .ai-chatbot__error {
                padding: 0 20px;
                font-size: 13px;
                color: #b91c1c;
            }

            .ai-chatbot__error:empty {
                display: none;
            }

            .ai-chatbot__contact-panel {
                position: absolute;
                inset: 0;
                background: rgba(15, 23, 42, 0.7);
                backdrop-filter: blur(4px);
                display: none;
                align-items: center;
                justify-content: center;
                padding: 20px;
                z-index: 5;
            }

            .ai-chatbot__contact-panel.is-visible {
                display: flex;
            }

            .ai-chatbot__contact-card {
                background: #fff;
                border-radius: 18px;
                padding: 22px;
                width: 100%;
                max-width: 320px;
                box-shadow: 0 20px 50px rgba(15, 23, 42, 0.25);
            }

            .ai-chatbot__contact-card h4 {
                margin: 0 0 6px;
                font-size: 18px;
            }

            .ai-chatbot__contact-card p {
                margin: 0 0 16px;
                font-size: 14px;
                color: var(--ai-color-muted);
            }

            .ai-chatbot__contact-card form {
                display: flex;
                flex-direction: column;
                gap: 10px;
            }

            .ai-chatbot__contact-card label {
                font-size: 13px;
                font-weight: 600;
                display: flex;
                flex-direction: column;
                gap: 4px;
            }

            .ai-chatbot__contact-card input {
                border: 1px solid var(--ai-color-border);
                border-radius: 10px;
                padding: 8px 10px;
                font-size: 14px;
            }

            .ai-chatbot__contact-card form button {
                border: none;
                border-radius: 12px;
                padding: 10px;
                background: var(--ai-color-primary);
                color: #fff;
                font-weight: 600;
                cursor: pointer;
            }

            .ai-chatbot__contact-skip {
                width: 100%;
                margin-top: 10px;
                border: none;
                border-radius: 10px;
                padding: 9px;
                background: transparent;
                color: var(--ai-color-primary);
                font-weight: 600;
                cursor: pointer;
            }

            .ai-chatbot__contact-feedback {
                margin-top: 10px;
                font-size: 13px;
            }

            .ai-chatbot__contact-feedback.text-success {
                color: #15803d;
            }

            .ai-chatbot__contact-feedback.text-danger {
                color: #b91c1c;
            }

            .ai-chatbot__toggle {
                border: none;
                border-radius: 999px;
                padding: 10px 16px;
                background: #0f172a;
                color: #fff;
                display: flex;
                align-items: center;
                gap: 12px;
                cursor: pointer;
                box-shadow: 0 15px 25px rgba(15, 23, 42, 0.35);
            }

            .ai-chatbot__toggle:focus-visible {
                outline: 2px solid #fff;
                outline-offset: 3px;
            }

            .ai-chatbot__toggle-icon {
                width: 40px;
                height: 40px;
                border-radius: 12px;
                background: rgba(255, 255, 255, 0.12);
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-weight: 700;
                letter-spacing: 0.04em;
            }

            .ai-chatbot__toggle-label {
                display: flex;
                flex-direction: column;
                align-items: flex-start;
                line-height: 1.2;
            }

            .ai-chatbot__toggle-label strong {
                font-size: 15px;
            }

            .ai-chatbot__toggle-label small {
                font-size: 12px;
                color: rgba(255, 255, 255, 0.8);
            }

            .visually-hidden {
                position: absolute;
                width: 1px;
                height: 1px;
                padding: 0;
                margin: -1px;
                overflow: hidden;
                clip: rect(0, 0, 0, 0);
                border: 0;
            }

            @media (max-width: 575px) {
                .ai-chatbot {
                    right: 12px;
                    bottom: 12px;
                }

                .ai-chatbot__panel {
                    width: calc(100vw - 24px);
                    height: calc(100vh - 120px);
                }

                .ai-chatbot__suggestions {
                    grid-template-columns: 1fr;
                }
            }

            @media (prefers-reduced-motion: reduce) {
                .ai-chatbot__panel,
                .ai-chatbot__message,
                .ai-chatbot__composer-submit {
                    transition: none;
                    animation: none;
                }

                .ai-chatbot__status-dot {
                    animation: none;
                }
            }

            @keyframes aiPulse {
                0% {
                    opacity: 0.4;
                    transform: scale(0.9);
                }

                50% {
                    opacity: 1;
                    transform: scale(1.1);
                }

                100% {
                    opacity: 0.4;
                    transform: scale(0.9);
                }
            }

            @keyframes aiMessageIntro {
                from {
                    opacity: 0;
                    transform: translateY(6px);
                }

                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            @keyframes aiThinking {
                0% {
                    opacity: 0.2;
                }

                50% {
                    opacity: 1;
                }

                100% {
                    opacity: 0.2;
                }
            }
        </style>
    @endonce

    @once
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const widget = document.getElementById('aiChatbotWidget');
                if (!widget) {
                    return;
                }

                if (widget.parentElement !== document.body) {
                    document.body.appendChild(widget);
                }

                const endpoint = widget.dataset.endpoint;
                const contactEndpoint = widget.dataset.contactEndpoint;
                const toggleButton = widget.querySelector('[data-action="toggle"]');
                const closeButton = widget.querySelector('[data-action="close"]');
                const form = widget.querySelector('[data-role="composer"]');
                const textarea = form?.querySelector('textarea');
                const submitButton = form?.querySelector('button[type="submit"]') ?? form?.querySelector('button');
                const messagesEl = widget.querySelector('[data-role="messages"]');
                const suggestionsEl = widget.querySelector('[data-role="suggestions"]');
                const suggestionButtons = suggestionsEl ? Array.from(suggestionsEl.querySelectorAll('[data-role="suggestion"]')) : [];
                const newChatButton = widget.querySelector('[data-role="new-chat"]');
                const errorEl = widget.querySelector('[data-role="error"]');
                const statusEl = widget.querySelector('[data-role="status"]');
                const contactPanel = widget.querySelector('[data-role="contact-panel"]');
                const contactForm = widget.querySelector('[data-role="contact-form"]');
                const contactFeedback = widget.querySelector('[data-role="contact-feedback"]');
                const contactSkip = widget.querySelector('[data-role="contact-skip"]');
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
                const CONTACT_PROMPT = 'Before you go, could you share your contact details so we can follow up?';
                const MAX_HISTORY = 10;

                const state = {
                    history: [],
                    loadingMessage: null,
                    lastInquiryId: null,
                    contactPrompted: false,
                    contactPromptAcknowledged: false,
                    contactSubmitted: false,
                    isCollapsed: widget.classList.contains('collapsed'),
                };

                const setStatus = (text) => {
                    if (statusEl) {
                        statusEl.textContent = text;
                    }
                };

                const showError = (message) => {
                    if (errorEl) {
                        errorEl.textContent = message || '';
                    }
                };

                const clearError = () => showError('');

                const scrollMessages = () => {
                    if (messagesEl) {
                        messagesEl.scrollTop = messagesEl.scrollHeight;
                    }
                };

                const appendMessage = (content, role, options = {}) => {
                    if (!messagesEl) {
                        return null;
                    }

                    const container = document.createElement('div');
                    container.className = `ai-chatbot__message ai-chatbot__message--${role}`;

                    const avatar = document.createElement('div');
                    avatar.className = 'ai-chatbot__message-avatar';
                    avatar.textContent = options.avatar ?? (role === 'user' ? 'You' : 'AI');

                    const bubble = document.createElement('div');
                    bubble.className = 'ai-chatbot__bubble';

                    const meta = document.createElement('div');
                    meta.className = 'ai-chatbot__message-meta';

                    const label = document.createElement('span');
                    label.textContent = options.label ?? (role === 'user' ? 'You' : 'Belfor ChatAI');

                    const timestamp = options.timestamp instanceof Date ? options.timestamp : new Date();
                    const time = document.createElement('time');
                    time.dateTime = timestamp.toISOString();
                    time.textContent = options.timestampText ?? timestamp.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });

                    meta.append(label, time);

                    const body = document.createElement('div');
                    body.className = 'ai-chatbot__message-content';
                    body.textContent = content;

                    bubble.append(meta, body);
                    container.append(avatar, bubble);

                    if (options.thinking) {
                        container.classList.add('ai-chatbot__message--thinking');
                    }

                    messagesEl.append(container);
                    scrollMessages();
                    return container;
                };

                const trimHistory = () => {
                    if (state.history.length > MAX_HISTORY) {
                        state.history = state.history.slice(-MAX_HISTORY);
                    }
                };

                const updateHistoryState = () => {
                    widget.classList.toggle('has-history', state.history.length > 0);
                };

                const setThinking = (enabled) => {
                    if (enabled && !state.loadingMessage) {
                        state.loadingMessage = appendMessage('Belfor ChatAI is preparing a response...', 'bot', {
                            thinking: true,
                            timestampText: 'Just now',
                        });
                    }

                    if (!enabled && state.loadingMessage) {
                        state.loadingMessage.remove();
                        state.loadingMessage = null;
                    }
                };

                const autoResizeTextarea = () => {
                    if (!textarea) {
                        return;
                    }
                    textarea.style.height = 'auto';
                    textarea.style.height = `${Math.min(textarea.scrollHeight, 160)}px`;
                };

                const shouldPreventClose = () => (!state.contactSubmitted && !state.contactPromptAcknowledged);

                const showContactPanel = () => {
                    if (contactPanel) {
                        contactPanel.classList.add('is-visible');
                        contactPanel.setAttribute('aria-hidden', 'false');
                    }

                    if (!state.contactPrompted) {
                        appendMessage(CONTACT_PROMPT, 'bot');
                        state.contactPrompted = true;
                    }
                };

                const hideContactPanel = () => {
                    contactPanel?.classList.remove('is-visible');
                    contactPanel?.setAttribute('aria-hidden', 'true');
                };

                const setCollapsed = (collapsed) => {
                    widget.classList.toggle('collapsed', collapsed);
                    state.isCollapsed = collapsed;
                    if (!collapsed) {
                        textarea?.focus();
                    }
                };

                const resetConversation = ({ resetContact = true } = {}) => {
                    state.history = [];
                    state.lastInquiryId = null;
                    if (resetContact) {
                        state.contactPrompted = false;
                        state.contactPromptAcknowledged = false;
                        state.contactSubmitted = false;
                    }

                    if (messagesEl) {
                        messagesEl.innerHTML = '';
                        appendMessage("Hi! I'm the Belfor Tech AI assistant. How can I help you today?", 'bot', {
                            timestampText: 'Just now',
                        });
                    }

                    clearError();
                    setThinking(false);
                    updateHistoryState();
                    setStatus('Online - Typically replies in under a minute');
                };

                resetConversation({ resetContact: false });

                suggestionButtons.forEach((button) => {
                    button.addEventListener('click', () => {
                        const suggestion = button.dataset.message;
                        if (!suggestion || !textarea) {
                            return;
                        }
                        textarea.value = suggestion;
                        autoResizeTextarea();
                        textarea.focus();
                    });
                });

                newChatButton?.addEventListener('click', () => {
                    resetConversation();
                    if (textarea) {
                        textarea.value = '';
                        autoResizeTextarea();
                        textarea.focus();
                    }
                });

                toggleButton?.addEventListener('click', () => {
                    if (state.isCollapsed) {
                        setCollapsed(false);
                        return;
                    }

                    if (shouldPreventClose()) {
                        showContactPanel();
                        return;
                    }

                    setCollapsed(true);
                });

                closeButton?.addEventListener('click', (event) => {
                    if (!state.isCollapsed && shouldPreventClose()) {
                        event.preventDefault();
                        showContactPanel();
                        return;
                    }
                    setCollapsed(true);
                });

                document.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape' && !state.isCollapsed) {
                        if (shouldPreventClose()) {
                            showContactPanel();
                        } else {
                            setCollapsed(true);
                        }
                    }
                });

                textarea?.addEventListener('input', autoResizeTextarea);
                autoResizeTextarea();

                textarea?.addEventListener('keydown', (event) => {
                    if (event.key === 'Enter' && !event.shiftKey) {
                        event.preventDefault();
                        if (typeof form?.requestSubmit === 'function') {
                            form.requestSubmit();
                        } else {
                            form?.dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
                        }
                    }
                });

                form?.addEventListener('submit', async (event) => {
                    event.preventDefault();
                    if (!textarea || !endpoint) {
                        return;
                    }

                    const message = textarea.value.trim();
                    if (!message) {
                        return;
                    }

                    appendMessage(message, 'user');
                    state.history.push({ role: 'user', content: message });
                    trimHistory();
                    updateHistoryState();
                    textarea.value = '';
                    autoResizeTextarea();
                    textarea.focus();
                    clearError();
                    setThinking(true);
                    setStatus('Drafting a response...');
                    if (submitButton) {
                        submitButton.disabled = true;
                    }

                    try {
                        const response = await fetch(endpoint, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify({
                                message,
                                history: state.history,
                            }),
                        });

                        if (!response.ok) {
                            throw new Error('Failed to send message.');
                        }

                        const data = await response.json();
                        const reply = data.message || 'Thanks for reaching out! A teammate will follow up with you.';

                        state.history.push({ role: 'assistant', content: reply });
                        trimHistory();
                        appendMessage(reply, 'bot');
                        updateHistoryState();
                        if (data.inquiry_id) {
                            state.lastInquiryId = data.inquiry_id;
                        }
                        setStatus('Online - Ready to help');
                    } catch (error) {
                        appendMessage('I could not connect right now. Please try again or use the contact form.', 'bot');
                        showError('The AI service is unreachable. Please try again shortly.');
                        setStatus('Temporarily unavailable');
                    } finally {
                        setThinking(false);
                        if (submitButton) {
                            submitButton.disabled = false;
                        }
                    }
                });

                contactForm?.addEventListener('submit', async (event) => {
                    event.preventDefault();
                    if (!contactEndpoint) {
                        state.contactSubmitted = true;
                        state.contactPromptAcknowledged = true;
                        hideContactPanel();
                        setCollapsed(true);
                        return;
                    }

                    const formData = new FormData(contactForm);
                    const payload = {
                        name: formData.get('name'),
                        email: formData.get('email'),
                        phone: formData.get('phone'),
                        inquiry_id: state.lastInquiryId,
                    };

                    const contactButton = contactForm.querySelector('button[type="submit"]') ?? contactForm.querySelector('button');
                    if (contactButton) {
                        contactButton.disabled = true;
                    }
                    if (contactFeedback) {
                        contactFeedback.textContent = 'Sending...';
                        contactFeedback.classList.remove('text-success', 'text-danger');
                    }

                    try {
                        const response = await fetch(contactEndpoint, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify(payload),
                        });

                        if (!response.ok) {
                            throw new Error('Failed to save contact details.');
                        }

                        if (contactFeedback) {
                            contactFeedback.textContent = 'Thanks! Our team will be in touch shortly.';
                            contactFeedback.classList.add('text-success');
                        }

                        state.contactSubmitted = true;
                        state.contactPromptAcknowledged = true;
                        hideContactPanel();
                        setTimeout(() => setCollapsed(true), 900);
                    } catch (error) {
                        if (contactFeedback) {
                            contactFeedback.textContent = 'Could not send your details. Please try again.';
                            contactFeedback.classList.add('text-danger');
                        }
                    } finally {
                        if (contactButton) {
                            contactButton.disabled = false;
                        }
                    }
                });

                contactSkip?.addEventListener('click', () => {
                    state.contactPromptAcknowledged = true;
                    hideContactPanel();
                    setCollapsed(true);
                });
            });
        </script>
    @endonce
@endif
