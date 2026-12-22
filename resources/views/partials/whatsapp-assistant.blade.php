@php
    $waEnabled = \App\Models\Setting::get('whatsapp_bot_enabled', '1') === '1';
    $waRawNumber = \App\Models\Setting::get('contact_whatsapp', '+91 70394 94362');
    $waDigits = preg_replace('/[^0-9]/', '', (string) $waRawNumber);
    if (strlen($waDigits) === 10) {
        $waDigits = '91'.$waDigits;
    }
    if (empty($waDigits)) {
        $waDigits = '917039494362';
    }
    $supportEmail = \App\Models\Setting::get('contact_email', 'support@skilllearner.org');
    $siteName = \App\Models\Setting::get('site_name', 'SkillLearner');

    $authUser = auth()->user();
    $sessionUser = session('user', []);
    $waUserName = $authUser?->name ?? ($sessionUser['name'] ?? '');
    $waAffiliateId = $authUser?->affiliate_id ?? ($sessionUser['affiliate_id'] ?? '');
    $waActivePkg = $authUser?->active_package ?? ($sessionUser['active_package'] ?? '');

    $livePackages = [];
    try {
        foreach (\App\Services\PackageService::getAllPackages() as $slug => $pkg) {
            $livePackages[] = [
                'id' => $pkg['id'] ?? $slug,
                'name' => $pkg['name'] ?? ucfirst($slug),
                'price' => (float) ($pkg['price'] ?? 0),
                'active' => (float) ($pkg['active_income'] ?? 0),
                'passive' => (float) ($pkg['passive_income'] ?? 0),
            ];
        }
    } catch (\Throwable $e) {
        foreach (\App\Services\CommissionService::PACKAGES as $slug => $pkg) {
            $livePackages[] = [
                'id' => $pkg['id'],
                'name' => $pkg['name'],
                'price' => (float) $pkg['price'],
                'active' => (float) $pkg['active_income'],
                'passive' => (float) $pkg['passive_income'],
            ];
        }
    }

    $waAssistantConfig = [
        'phone' => $waDigits,
        'displayPhone' => $waRawNumber ?: '+91 70394 94362',
        'email' => $supportEmail,
        'siteName' => $siteName,
        'userName' => $waUserName,
        'affiliateId' => $waAffiliateId,
        'activePackage' => $waActivePkg,
        'packages' => $livePackages,
        'urls' => [
            'plans' => url('/plans'),
            'courses' => url('/my-courses'),
            'kyc' => url('/kyc'),
            'payout' => url('/my-payout'),
            'affiliate' => url('/affiliate-link'),
            'login' => url('/login'),
        ],
    ];
@endphp

@if($waEnabled && !request()->is('admin*'))
<style>
    .skl-wa-launcher {
        position: fixed;
        right: 22px;
        bottom: 22px;
        z-index: 1500;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .skl-wa-fab-label {
        background: #ffffff;
        color: #065f46;
        padding: 8px 14px;
        border-radius: 999px;
        font-size: 0.82rem;
        font-weight: 700;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.14);
        border: 1px solid #d1fae5;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .skl-wa-fab-label:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 28px rgba(16, 185, 129, 0.22);
    }

    .skl-wa-live-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #22c55e;
        box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7);
        animation: sklWaPulse 1.8s infinite;
    }

    @keyframes sklWaPulse {
        0% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.65); }
        70% { box-shadow: 0 0 0 8px rgba(34, 197, 94, 0); }
        100% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0); }
    }

    .skl-wa-fab-btn {
        width: 58px;
        height: 58px;
        border-radius: 50%;
        border: none;
        cursor: pointer;
        background: linear-gradient(135deg, #25d366 0%, #128c7e 100%);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 10px 28px rgba(18, 140, 126, 0.38);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        position: relative;
    }

    .skl-wa-fab-btn:hover {
        transform: scale(1.06);
        box-shadow: 0 14px 34px rgba(18, 140, 126, 0.48);
    }

    .skl-wa-badge-count {
        position: absolute;
        top: -2px;
        right: -2px;
        min-width: 19px;
        height: 19px;
        padding: 0 5px;
        border-radius: 999px;
        background: #ef4444;
        color: #ffffff;
        font-size: 0.68rem;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid #ffffff;
    }

    .skl-wa-widget {
        position: fixed;
        right: 22px;
        bottom: 92px;
        width: 375px;
        max-width: calc(100vw - 24px);
        height: 540px;
        max-height: calc(100vh - 116px);
        background: #efeae2;
        border-radius: 20px;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.28);
        border: 1px solid rgba(15, 23, 42, 0.08);
        z-index: 1501;
        display: none;
        flex-direction: column;
        overflow: hidden;
        font-family: inherit;
    }

    .skl-wa-widget.open {
        display: flex;
        animation: sklWaSlideUp 0.22s ease-out;
    }

    @keyframes sklWaSlideUp {
        from { opacity: 0; transform: translateY(14px) scale(0.97); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    .skl-wa-header {
        background: linear-gradient(135deg, #075e54 0%, #128c7e 100%);
        color: #ffffff;
        padding: 13px 15px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-shrink: 0;
    }

    .skl-wa-header-left {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }

    .skl-wa-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.18);
        border: 1.5px solid rgba(255, 255, 255, 0.45);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 0.92rem;
        flex-shrink: 0;
        position: relative;
    }

    .skl-wa-avatar-online {
        position: absolute;
        bottom: 0;
        right: 0;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: #25d366;
        border: 2px solid #075e54;
    }

    .skl-wa-title-row {
        display: flex;
        align-items: center;
        gap: 5px;
        font-weight: 800;
        font-size: 0.93rem;
        line-height: 1.2;
    }

    .skl-wa-subtitle {
        font-size: 0.72rem;
        opacity: 0.9;
        margin-top: 2px;
    }

    .skl-wa-header-actions {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-shrink: 0;
    }

    .skl-wa-icon-btn {
        background: rgba(255, 255, 255, 0.14);
        border: none;
        color: #ffffff;
        height: 30px;
        padding: 0 9px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 0.76rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: background 0.15s ease;
    }

    .skl-wa-icon-btn:hover {
        background: rgba(255, 255, 255, 0.25);
    }

    .skl-wa-body {
        flex: 1;
        overflow-y: auto;
        padding: 14px 12px;
        display: flex;
        flex-direction: column;
        gap: 10px;
        background-image: radial-gradient(rgba(7, 94, 84, 0.06) 1px, transparent 1px);
        background-size: 16px 16px;
    }

    .skl-wa-date-pill {
        align-self: center;
        background: rgba(255, 255, 255, 0.88);
        color: #475569;
        font-size: 0.69rem;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 999px;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.06);
    }

    .skl-wa-msg {
        max-width: 88%;
        padding: 9px 12px 7px;
        border-radius: 12px;
        font-size: 0.83rem;
        line-height: 1.48;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.1);
        word-wrap: break-word;
    }

    .skl-wa-msg-bot {
        align-self: flex-start;
        background: #ffffff;
        color: #1e293b;
        border-top-left-radius: 3px;
    }

    .skl-wa-msg-user {
        align-self: flex-end;
        background: #d9fdd3;
        color: #0f172a;
        border-top-right-radius: 3px;
    }

    .skl-wa-msg-meta {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 4px;
        margin-top: 4px;
        font-size: 0.66rem;
        color: #64748b;
    }

    .skl-wa-ticks {
        color: #0284c7;
        font-weight: 800;
    }

    .skl-wa-options {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-top: 8px;
    }

    .skl-wa-option-btn {
        width: 100%;
        text-align: left;
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        color: #075e54;
        padding: 8px 11px;
        border-radius: 9px;
        font-size: 0.8rem;
        font-weight: 700;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        transition: all 0.15s ease;
    }

    .skl-wa-option-btn:hover {
        background: #ecfdf5;
        border-color: #10b981;
        color: #065f46;
    }

    .skl-wa-action-row {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 8px;
    }

    .skl-wa-action-link {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 10px;
        border-radius: 8px;
        font-size: 0.76rem;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        border: none;
    }

    .skl-wa-action-wa {
        background: #25d366;
        color: #ffffff;
    }

    .skl-wa-action-wa:hover {
        background: #1ebe5d;
    }

    .skl-wa-action-portal {
        background: #e0f2fe;
        color: #0369a1;
    }

    .skl-wa-action-portal:hover {
        background: #bae6fd;
    }

    .skl-wa-action-menu {
        background: #f1f5f9;
        color: #334155;
    }

    .skl-wa-typing {
        align-self: flex-start;
        background: #ffffff;
        padding: 10px 14px;
        border-radius: 12px;
        border-top-left-radius: 3px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.08);
    }

    .skl-wa-typing span {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #64748b;
        animation: sklWaBounce 1.1s infinite ease-in-out;
    }

    .skl-wa-typing span:nth-child(2) { animation-delay: 0.15s; }
    .skl-wa-typing span:nth-child(3) { animation-delay: 0.3s; }

    @keyframes sklWaBounce {
        0%, 80%, 100% { transform: translateY(0); opacity: 0.45; }
        40% { transform: translateY(-4px); opacity: 1; }
    }

    .skl-wa-footer {
        background: #f0f2f5;
        padding: 9px 10px;
        display: flex;
        align-items: center;
        gap: 8px;
        border-top: 1px solid #e2e8f0;
        flex-shrink: 0;
    }

    .skl-wa-input {
        flex: 1;
        border: 1px solid #cbd5e1;
        border-radius: 999px;
        padding: 8px 14px;
        font-size: 0.83rem;
        background: #ffffff;
        color: #0f172a;
        outline: none;
    }

    .skl-wa-input:focus {
        border-color: #128c7e;
    }

    .skl-wa-send-btn {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        border: none;
        background: #075e54;
        color: #ffffff;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: background 0.15s ease;
    }

    .skl-wa-send-btn:hover {
        background: #128c7e;
    }

    .skl-wa-list {
        margin: 6px 0 2px;
        padding-left: 16px;
    }

    .skl-wa-list li {
        margin-bottom: 4px;
    }

    @media (max-width: 640px) {
        .skl-wa-launcher {
            right: 14px;
            bottom: 16px;
        }
        .skl-wa-fab-label {
            display: none;
        }
        .skl-wa-widget {
            right: 10px;
            left: 10px;
            bottom: 84px;
            width: auto;
            max-width: none;
            height: 74vh;
        }
    }
</style>

<div class="skl-wa-launcher" id="sklWaLauncher">
    <button type="button" class="skl-wa-fab-label" onclick="sklWaToggle()" aria-label="Open WhatsApp Help Desk">
        <span class="skl-wa-live-dot"></span>
        <span>Need Help? Ask Us</span>
    </button>
    <button type="button" class="skl-wa-fab-btn" id="sklWaFabBtn" onclick="sklWaToggle()" aria-label="Open WhatsApp Assistant">
        <span class="skl-wa-badge-count" id="sklWaBadge">1</span>
        <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38c1.45.79 3.08 1.21 4.79 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm5.79 14.07c-.24.68-1.42 1.3-1.95 1.38-.52.08-1.18.11-1.91-.12-.44-.14-1.01-.33-1.73-.64-3.04-1.31-5.03-4.38-5.18-4.58-.15-.2-1.24-1.65-1.24-3.15s.78-2.24 1.06-2.55c.28-.3.61-.38.81-.38.2 0 .41 0 .59.01.19.01.44-.07.69.53.26.62.88 2.15.96 2.31.08.16.13.34.03.54-.1.2-.15.32-.3.5-.15.18-.32.4-.45.54-.15.15-.31.32-.13.63.18.3.79 1.3 1.7 2.11 1.17 1.04 2.16 1.36 2.46 1.51.3.15.48.13.66-.08.18-.2.76-.88.96-1.18.2-.3.41-.25.68-.15.28.1 1.77.83 2.07.98.3.15.5.23.58.36.07.13.07.76-.17 1.44z"/>
        </svg>
    </button>
</div>

<div class="skl-wa-widget" id="sklWaWidget" role="dialog" aria-label="SkillLearner WhatsApp Help Assistant">
    <div class="skl-wa-header">
        <div class="skl-wa-header-left">
            <div class="skl-wa-avatar">
                SL
                <span class="skl-wa-avatar-online"></span>
            </div>
            <div>
                <div class="skl-wa-title-row">
                    <span>{{ $siteName }} Assist</span>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="#38bdf8" aria-label="Verified">
                        <path d="M12 2l2.39 1.8 2.98-.35.88 2.87 2.66 1.37-.35 2.98L22 12l-1.44 1.33.35 2.98-2.66 1.37-.88 2.87-2.98-.35L12 22l-2.39-1.8-2.98.35-.88-2.87-2.66-1.37.35-2.98L2 12l1.44-1.33-.35-2.98 2.66-1.37.88-2.87 2.98.35L12 2zm-1.2 13.6l5.3-5.3-1.4-1.4-3.9 3.88-1.9-1.88-1.4 1.4 3.3 3.3z"/>
                    </svg>
                </div>
                <div class="skl-wa-subtitle">WhatsApp Self-Service • Instant Answers</div>
            </div>
        </div>
        <div class="skl-wa-header-actions">
            <button type="button" class="skl-wa-icon-btn" onclick="sklWaShowMenu(true)" title="Main Menu">Menu</button>
            <button type="button" class="skl-wa-icon-btn" onclick="sklWaClose()" aria-label="Close WhatsApp Assistant">&times;</button>
        </div>
    </div>

    <div class="skl-wa-body" id="sklWaBody"></div>

    <form class="skl-wa-footer" onsubmit="sklWaSubmitInput(event)">
        <input
            type="text"
            id="sklWaInput"
            class="skl-wa-input"
            placeholder="Type 1-7 or ask your question..."
            autocomplete="off"
        >
        <button type="submit" class="skl-wa-send-btn" aria-label="Send message">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/>
            </svg>
        </button>
    </form>
</div>

<script>
    (function () {
        const cfg = @json($waAssistantConfig);
        let initialized = false;

        function escapeHtml(str) {
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function formatTime() {
            const now = new Date();
            return now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        }

        function buildWhatsAppUrl(topicText) {
            const parts = ['Namaste ' + cfg.siteName + ' Support,'];
            if (cfg.userName) {
                parts.push('Name: ' + cfg.userName);
            }
            if (cfg.affiliateId) {
                parts.push('Affiliate ID: ' + cfg.affiliateId);
            }
            if (cfg.activePackage) {
                parts.push('Current Package: ' + cfg.activePackage);
            }
            parts.push('Question: ' + topicText);
            return 'https://wa.me/' + encodeURIComponent(cfg.phone) + '?text=' + encodeURIComponent(parts.join('\n'));
        }

        function scrollBodyToBottom() {
            const body = document.getElementById('sklWaBody');
            if (body) {
                body.scrollTop = body.scrollHeight;
            }


            
        }

        function appendUserBubble(text) {
            const body = document.getElementById('sklWaBody');
            if (!body) return;

            const div = document.createElement('div');
            div.className = 'skl-wa-msg skl-wa-msg-user';
            div.innerHTML = '<div>' + escapeHtml(text) + '</div>' +
                '<div class="skl-wa-msg-meta"><span>' + formatTime() + '</span><span class="skl-wa-ticks">✓✓</span></div>';
            body.appendChild(div);
            scrollBodyToBottom();
        }

        function showTyping(callback) {
            const body = document.getElementById('sklWaBody');
            if (!body) {
                callback();
                return;
            }

            const typing = document.createElement('div');
            typing.className = 'skl-wa-typing';
            typing.innerHTML = '<span></span><span></span><span></span>';
            body.appendChild(typing);
            scrollBodyToBottom();

            setTimeout(function () {
                if (typing.parentNode) {
                    typing.parentNode.removeChild(typing);
                }
                callback();
            }, 280);
        }

        function appendBotBubble(htmlContent, options, actionLinks) {
            const body = document.getElementById('sklWaBody');
            if (!body) return;

            const wrapper = document.createElement('div');
            wrapper.className = 'skl-wa-msg skl-wa-msg-bot';

            let html = '<div>' + htmlContent + '</div>';

            if (Array.isArray(options) && options.length > 0) {
                html += '<div class="skl-wa-options">';
                options.forEach(function (opt) {
                    html += '<button type="button" class="skl-wa-option-btn" data-topic="' + escapeHtml(opt.topic) + '" data-label="' + escapeHtml(opt.label) + '">' +
                        '<span>' + escapeHtml(opt.label) + '</span><span>&rsaquo;</span></button>';
                });
                html += '</div>';
            }

            if (Array.isArray(actionLinks) && actionLinks.length > 0) {
                html += '<div class="skl-wa-action-row">';
                actionLinks.forEach(function (act) {
                    if (act.type === 'menu') {
                        html += '<button type="button" class="skl-wa-action-link skl-wa-action-menu" data-action="menu">' + escapeHtml(act.label) + '</button>';
                    } else if (act.type === 'whatsapp') {
                        html += '<a href="' + escapeHtml(buildWhatsAppUrl(act.question || 'Support Help Needed')) + '" target="_blank" rel="noopener noreferrer" class="skl-wa-action-link skl-wa-action-wa">' + escapeHtml(act.label) + '</a>';
                    } else if (act.type === 'link') {
                        html += '<a href="' + escapeHtml(act.url) + '" class="skl-wa-action-link skl-wa-action-portal">' + escapeHtml(act.label) + '</a>';
                    }
                });
                html += '</div>';
            }

            html += '<div class="skl-wa-msg-meta"><span>' + formatTime() + '</span></div>';
            wrapper.innerHTML = html;

            wrapper.querySelectorAll('.skl-wa-option-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    handleSelection(btn.getAttribute('data-topic'), btn.getAttribute('data-label'));
                });
            });

            wrapper.querySelectorAll('[data-action="menu"]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    window.sklWaShowMenu(true);
                });
            });

            body.appendChild(wrapper);
            scrollBodyToBottom();
        }

        function getMainMenuOptions() {
            return [
                { topic: 'packages', label: '1️⃣ Packages & Prices' },
                { topic: 'upgrade', label: '2️⃣ Package Upgrade & Discount' },
                { topic: 'commission', label: '3️⃣ Active & Passive Commission' },
                { topic: 'kyc_payout', label: '4️⃣ KYC & Payout Withdrawal' },
                { topic: 'courses_cert', label: '5️⃣ My Courses & Certificate' },
                { topic: 'payment_support', label: '6️⃣ Payment / Login Issue' },
                { topic: 'agent', label: '7️⃣ Chat with Agent on WhatsApp' }
            ];
        }

        function getPackageListHtml() {
            if (!Array.isArray(cfg.packages) || cfg.packages.length === 0) {
                return 'All 5 skill packages are available on our Plans page.';
            }
            let list = '<ul class="skl-wa-list">';
            cfg.packages.forEach(function (p) {
                list += '<li><strong>' + escapeHtml(p.name) + '</strong>: ₹' + Number(p.price).toLocaleString('en-IN') +
                    ' <span style="color:#475569;">(Active: ₹' + Number(p.active).toLocaleString('en-IN') +
                    ' | Passive: ₹' + Number(p.passive).toLocaleString('en-IN') + ')</span></li>';
            });
            list += '</ul>';
            return list;
        }

        function getTopicResponse(topic, rawUserText) {
            switch (topic) {
                case 'packages':
                    return {
                        html: '<strong>📦 ' + escapeHtml(cfg.siteName) + ' Packages &amp; Commission Matrix:</strong>' +
                            getPackageListHtml() +
                            '<div style="margin-top:4px;color:#475569;">Har higher package me pichle sabhi courses bhi unlocked milte hain.</div>',
                        options: [
                            { topic: 'upgrade_price', label: 'Upgrade par discount kaise milta hai?' },
                            { topic: 'commission_rules', label: 'Max commission kaunse package me milta hai?' }
                        ],
                        actions: [
                            { type: 'link', label: 'View All Plans ↗', url: cfg.urls.plans },
                            { type: 'whatsapp', label: '💬 Ask on WhatsApp ↗', question: 'Mujhe packages aur enrollment ke baare me jaankari chahiye.' },
                            { type: 'menu', label: '🏠 Main Menu' }
                        ]
                    };

                case 'upgrade':
                case 'upgrade_price':
                    return {
                        html: '<strong>🚀 Package Upgrade &amp; Differential Discount:</strong>' +
                            '<ul class="skl-wa-list">' +
                            '<li><strong>Upgrade Price:</strong> Aapke current package ki value naye package ke price me se automatically minus hoti hai (sirf difference pay karna hota hai).</li>' +
                            '<li><strong>Example:</strong> Agar aap Basic (₹599) se Advance (₹2,499) ya Premium (₹4,999) me upgrade karte hain, to ₹599 minus ho kar hi payment hogi.</li>' +
                            '<li><strong>Referral Commission:</strong> Sponsor/Upline ko bhi lower package ka pehle mila hua Active &amp; Passive commission minus ho kar bacha hua difference milta hai.</li>' +
                            '</ul>',
                        options: [
                            { topic: 'upgrade_commission', label: 'Upgrade par Active & Passive example dekhein' },
                            { topic: 'packages', label: 'Saare Packages & Rates dekhein' }
                        ],
                        actions: [
                            { type: 'link', label: 'Upgrade Package ↗', url: cfg.urls.plans },
                            { type: 'whatsapp', label: '💬 Upgrade Help ↗', question: 'Mujhe apna package upgrade karne me help chahiye.' },
                            { type: 'menu', label: '🏠 Main Menu' }
                        ]
                    };

                case 'commission':
                case 'commission_rules':
                case 'upgrade_commission':
                    return {
                        html: '<strong>💰 Active (Tier-1) &amp; Passive (Tier-2) Commission Rules:</strong>' +
                            '<ul class="skl-wa-list">' +
                            '<li><strong>Active Income (Tier-1):</strong> Direct referral par milta hai.</li>' +
                            '<li><strong>Passive Income (Tier-2):</strong> Aapke direct member ke aage referral karne par aapko milta hai (2 tiers tak).</li>' +
                            '<li><strong>Package Cap Rule:</strong> Commission aapke khud ke active package ke limit tak hi credit hota hai.</li>' +
                            '<li><strong>Upgrade Example:</strong> Buyer Basic (₹420 / ₹50) se Advance (₹1,900 / ₹200) ya Infinity (₹5,500 / ₹500) par jaye to purana ₹420 Active &amp; ₹50 Passive minus ho kar bacha hua difference credit hota hai.</li>' +
                            '</ul>',
                        options: [
                            { topic: 'kyc_payout', label: 'Payout aur KYC kaise karein?' },
                            { topic: 'packages', label: 'Package-wise commission rates dekhein' }
                        ],
                        actions: [
                            { type: 'link', label: 'My Affiliate Link ↗', url: cfg.urls.affiliate },
                            { type: 'whatsapp', label: '💬 Commission Query ↗', question: 'Mera commission / referral calculation check karwana hai.' },
                            { type: 'menu', label: '🏠 Main Menu' }
                        ]
                    };

                case 'kyc_payout':
                    return {
                        html: '<strong>🏦 KYC &amp; Bank Payout Guide:</strong>' +
                            '<ul class="skl-wa-list">' +
                            '<li><strong>Step 1 (KYC):</strong> Apna PAN/Aadhaar aur Bank/UPI details portal ke <em>KYC</em> section me submit karein.</li>' +
                            '<li><strong>Step 2 (Payout Request):</strong> Wallet me balance available hone par <em>My Payout</em> page se withdrawal request dalein.</li>' +
                            '<li><strong>Verification:</strong> Admin verification ke baad payout seedhe aapke registered bank/UPI me transfer hota hai.</li>' +
                            '</ul>',
                        options: [
                            { topic: 'commission', label: 'Wallet / Commission rules samjhein' }
                        ],
                        actions: [
                            { type: 'link', label: 'Open KYC ↗', url: cfg.urls.kyc },
                            { type: 'link', label: 'My Payout ↗', url: cfg.urls.payout },
                            { type: 'whatsapp', label: '💬 Payout / KYC Help ↗', question: 'Mujhe apne KYC / Payout withdrawal ke baare me puchna hai.' },
                            { type: 'menu', label: '🏠 Main Menu' }
                        ]
                    };

                case 'courses_cert':
                    return {
                        html: '<strong>🎓 Courses &amp; Certificate Download:</strong>' +
                            '<ul class="skl-wa-list">' +
                            '<li><strong>Courses Unlock:</strong> Payment verify hote hi aapke package ke sabhi video lessons <em>My Course</em> me unlock ho jate hain.</li>' +
                            '<li><strong>Certificate:</strong> Jab aap kisi course ke sabhi videos dekh kar 100% complete kar lete hain, tab us course par aapka <strong>Dynamic Certificate</strong> (aapke naam aur course name ke sath) download ke liye visible ho jata hai.</li>' +
                            '</ul>',
                        options: [
                            { topic: 'payment_support', label: 'Payment ho gaya par course unlock nahi hua?' }
                        ],
                        actions: [
                            { type: 'link', label: 'Go to My Courses ↗', url: cfg.urls.courses },
                            { type: 'whatsapp', label: '💬 Course / Certificate Help ↗', question: 'Mujhe My Courses / Certificate ke baare me help chahiye.' },
                            { type: 'menu', label: '🏠 Main Menu' }
                        ]
                    };

                case 'payment_support':
                    return {
                        html: '<strong>💳 Payment, Order &amp; Login Support:</strong>' +
                            '<ul class="skl-wa-list">' +
                            '<li><strong>Online Cashfree Payment:</strong> Payment confirm hote hi ID &amp; courses turant activate ho jate hain.</li>' +
                            '<li><strong>Manual / Pending Order:</strong> Agar payment kat gaya hai par status Pending dikh raha hai, to apna <strong>Order ID / UTR</strong> aur registered Email WhatsApp par share karein.</li>' +
                            '<li><strong>Email / Password Issue:</strong> Valid registered email &amp; mobile se login karein; email update ke liye support se contact karein.</li>' +
                            '</ul>',
                        options: [],
                        actions: [
                            { type: 'link', label: 'Login Page ↗', url: cfg.urls.login },
                            { type: 'whatsapp', label: '💬 Share Order / UTR on WhatsApp ↗', question: 'Mera payment / order activation check karwana hai.' },
                            { type: 'menu', label: '🏠 Main Menu' }
                        ]
                    };

                case 'agent':
                    return {
                        html: '<strong>👨‍💻 Connect with Live Support Agent</strong><br>' +
                            'Niche button par click karke aap seedhe hamare official WhatsApp support (' + escapeHtml(cfg.displayPhone) + ') par chat kar sakte hain.<br>' +
                            '<span style="color:#475569;font-size:0.78rem;">Email Support: ' + escapeHtml(cfg.email) + '</span>',
                        options: [],
                        actions: [
                            { type: 'whatsapp', label: '💬 Open WhatsApp Chat Now ↗', question: rawUserText || 'Hello, mujhe live agent se support chahiye.' },
                            { type: 'menu', label: '🏠 Main Menu' }
                        ]
                    };

                default:
                    return {
                        html: 'Maaf kijiye, mujhe <em>"' + escapeHtml(rawUserText) + '"</em> ka exact answer samajh nahi aaya. Aap niche kisi topic par click kar sakte hain ya seedhe WhatsApp agent ko ye sawaal bhej sakte hain:',
                        options: getMainMenuOptions().slice(0, 6),
                        actions: [
                            { type: 'whatsapp', label: '💬 Send Question on WhatsApp ↗', question: rawUserText }
                        ]
                    };
            }
        }

        function resolveTopicFromText(text) {
            const q = text.trim().toLowerCase();
            if (!q || q === '0' || q === 'menu' || q === 'hi' || q === 'hello' || q === 'namaste' || q === 'start' || q === 'help') {
                return 'menu';
            }
            if (q === '1' || /package|plan|price|rate|cost|kitne|basic|growth|advance|premium|infinity/.test(q)) {
                return /upgrade|minus|discount/.test(q) ? 'upgrade' : 'packages';
            }
            if (q === '2' || /upgrade|discount|minus|higher|lower/.test(q)) {
                return 'upgrade';
            }
            if (q === '3' || /commission|commision|active|passive|refer|affiliate|income|earning|tier/.test(q)) {
                return 'commission';
            }
            if (q === '4' || /kyc|payout|withdraw|bank|upi|pan|aadhaar|aadhar/.test(q)) {
                return 'kyc_payout';
            }
            if (q === '5' || /course|video|certificate|watch|download|class|lesson/.test(q)) {
                return 'courses_cert';
            }
            if (q === '6' || /pay|order|utr|cashfree|pending|login|password|email|otp|verify|blocked/.test(q)) {
                return 'payment_support';
            }
            if (q === '7' || /agent|human|call|whatsapp|talk|chat|contact/.test(q)) {
                return 'agent';
            }
            return 'fallback';
        }

        function handleSelection(topic, labelText) {
            appendUserBubble(labelText || topic);
            showTyping(function () {
                const res = getTopicResponse(topic, labelText || topic);
                appendBotBubble(res.html, res.options, res.actions);
            });
        }

        window.sklWaShowMenu = function (asBotReply) {
            const body = document.getElementById('sklWaBody');
            if (!body) return;

            if (!initialized) {
                const datePill = document.createElement('div');
                datePill.className = 'skl-wa-date-pill';
                datePill.innerText = 'TODAY • OFFICIAL SUPPORT';
                body.appendChild(datePill);
                initialized = true;
            }

            const greetingName = cfg.userName ? ' <strong>' + escapeHtml(cfg.userName) + '</strong>' : '';
            const menuHtml = 'Namaste' + greetingName + '! 👋 <strong>' + escapeHtml(cfg.siteName) + ' WhatsApp Help Desk</strong> me aapka swagat hai.<br>' +
                'Kripya apna sawaal choose karein (ya <strong>1-7</strong> / apna question niche type karein):';

            if (asBotReply && body.children.length > 1) {
                showTyping(function () {
                    appendBotBubble(menuHtml, getMainMenuOptions(), [
                        { type: 'whatsapp', label: '💬 Direct WhatsApp ↗', question: 'Mujhe help chahiye.' }
                    ]);
                });
            } else {
                appendBotBubble(menuHtml, getMainMenuOptions(), [
                    { type: 'whatsapp', label: '💬 Direct WhatsApp ↗', question: 'Mujhe help chahiye.' }
                ]);
            }
        };

        window.sklWaOpen = function () {
            const widget = document.getElementById('sklWaWidget');
            const badge = document.getElementById('sklWaBadge');
            if (!widget) return;

            widget.classList.add('open');
            if (badge) badge.style.display = 'none';
            if (!initialized) {
                window.sklWaShowMenu(false);
            }
            const input = document.getElementById('sklWaInput');
            if (input) {
                setTimeout(function () { input.focus(); }, 120);
            }
        };

        window.sklWaClose = function () {
            const widget = document.getElementById('sklWaWidget');
            if (widget) widget.classList.remove('open');
        };

        window.sklWaToggle = function () {
            const widget = document.getElementById('sklWaWidget');
            if (!widget) return;
            if (widget.classList.contains('open')) {
                window.sklWaClose();
            } else {
                window.sklWaOpen();
            }
        };

        window.sklWaSubmitInput = function (e) {
            if (e) e.preventDefault();
            const input = document.getElementById('sklWaInput');
            if (!input) return;

            const text = input.value.trim();
            if (!text) return;
            input.value = '';

            appendUserBubble(text);
            const topic = resolveTopicFromText(text);

            showTyping(function () {
                if (topic === 'menu') {
                    window.sklWaShowMenu(false);
                    return;
                }
                const res = getTopicResponse(topic, text);
                appendBotBubble(res.html, res.options, res.actions);
            });
        };

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                window.sklWaClose();
            }
        });
    })();
</script>
@endif
