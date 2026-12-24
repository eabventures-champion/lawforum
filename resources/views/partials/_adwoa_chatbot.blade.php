@php
    $adwoaShouldRender = !request()->attributes->get('_adwoa_chatbot_rendered')
        && \App\Services\AdwoaLegalAssistantService::isEnabled()
        && !request()->is('admin*')
        && !request()->is('login*')
        && !request()->is('register*')
        && !request()->is('password*')
        && !request()->is('email*')
        && !request()->is('maintenance*')
        && !request()->is('get-started*');

    if ($adwoaShouldRender) {
        request()->attributes->set('_adwoa_chatbot_rendered', true);
        $adwoaGuest = \App\Services\AdwoaLegalAssistantService::resolveGuestId(request());
        $adwoaQuota = \App\Services\AdwoaLegalAssistantService::getQuotaStatus(request(), $adwoaGuest['id']);
        $adwoaIsAuth = auth()->check();
    }
@endphp

@if($adwoaShouldRender)
<style id="adwoa-chatbot-styles">
    .adwoa-root {
        position: fixed;
        right: 20px;
        bottom: 86px;
        z-index: 100050;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        pointer-events: none;
    }

    .adwoa-root * {
        box-sizing: border-box;
    }

    .adwoa-launcher-wrap {
        position: relative;
        display: flex;
        align-items: center;
        gap: 12px;
        pointer-events: none;
    }

    .adwoa-teaser {
        pointer-events: auto;
        background: #0f172a;
        color: #f8fafc;
        border: 1px solid rgba(16, 185, 129, 0.45);
        border-radius: 14px;
        padding: 10px 34px 10px 14px;
        max-width: 255px;
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.28);
        font-size: 13px;
        line-height: 1.4;
        cursor: pointer;
        position: relative;
        opacity: 0;
        transform: translateY(8px) scale(0.96);
        visibility: hidden;
        transition: opacity 0.3s ease, transform 0.3s ease, visibility 0.3s ease;
    }

    .adwoa-teaser.is-visible {
        opacity: 1;
        transform: translateY(0) scale(1);
        visibility: visible;
    }

    .adwoa-teaser::after {
        content: '';
        position: absolute;
        right: -7px;
        top: 50%;
        width: 12px;
        height: 12px;
        background: #0f172a;
        border-right: 1px solid rgba(16, 185, 129, 0.45);
        border-top: 1px solid rgba(16, 185, 129, 0.45);
        transform: translateY(-50%) rotate(45deg);
    }

    .adwoa-teaser-title {
        display: block;
        font-weight: 700;
        color: #34d399;
        font-size: 12px;
        margin-bottom: 2px;
    }

    .adwoa-teaser-close {
        position: absolute;
        top: 6px;
        right: 7px;
        width: 20px;
        height: 20px;
        border: none;
        background: rgba(255, 255, 255, 0.08);
        color: #cbd5e1;
        border-radius: 50%;
        font-size: 12px;
        line-height: 1;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .adwoa-teaser-close:hover {
        background: rgba(255, 255, 255, 0.2);
        color: #ffffff;
    }

    .adwoa-launcher-btn {
        pointer-events: auto;
        position: relative;
        width: 62px;
        height: 62px;
        border-radius: 50%;
        border: 2px solid rgba(255, 255, 255, 0.88);
        background: linear-gradient(135deg, #10b981 0%, #047857 100%);
        color: #ffffff;
        box-shadow: 0 12px 28px rgba(4, 120, 87, 0.42), 0 4px 10px rgba(15, 23, 42, 0.2);
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.25s ease;
    }

    .adwoa-launcher-btn::before {
        content: '';
        position: absolute;
        inset: -5px;
        border-radius: 50%;
        border: 2px solid rgba(16, 185, 129, 0.65);
        animation: adwoaHaloPulse 2.4s ease-out infinite;
        pointer-events: none;
    }

    .adwoa-launcher-btn:hover {
        transform: translateY(-3px) scale(1.06);
        box-shadow: 0 16px 34px rgba(4, 120, 87, 0.52), 0 6px 14px rgba(15, 23, 42, 0.24);
    }

    .adwoa-launcher-btn:active {
        transform: scale(0.96);
    }

    .adwoa-online-dot {
        position: absolute;
        top: 2px;
        right: 2px;
        width: 14px;
        height: 14px;
        border-radius: 50%;
        background: #22c55e;
        border: 2.5px solid #ffffff;
        box-shadow: 0 0 0 2px rgba(34, 197, 94, 0.28);
    }

    .adwoa-launcher-badge {
        position: absolute;
        bottom: -7px;
        left: 50%;
        transform: translateX(-50%);
        background: #0f172a;
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.25);
        font-size: 9.5px;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        padding: 2px 7px;
        border-radius: 999px;
        white-space: nowrap;
        box-shadow: 0 4px 10px rgba(15, 23, 42, 0.25);
    }

    .adwoa-wig-svg {
        width: 40px;
        height: 40px;
        display: block;
        overflow: visible;
        pointer-events: none;
        filter: drop-shadow(0 2px 3px rgba(15, 23, 42, 0.28));
    }

    .adwoa-wig-body {
        transform-box: fill-box;
        transform-origin: 50% 50%;
        animation: adwoaWigFloat 2.8s ease-in-out infinite;
    }

    .adwoa-wig-tail-left {
        transform-box: fill-box;
        transform-origin: 65% 5%;
        animation: adwoaWigTailLeft 2.8s ease-in-out infinite;
    }

    .adwoa-wig-tail-right {
        transform-box: fill-box;
        transform-origin: 35% 5%;
        animation: adwoaWigTailRight 2.8s ease-in-out infinite;
    }

    .adwoa-wig-curls-left {
        transform-box: fill-box;
        transform-origin: 100% 50%;
        animation: adwoaWigCurlsLeft 2.8s ease-in-out infinite;
    }

    .adwoa-wig-curls-right {
        transform-box: fill-box;
        transform-origin: 0% 50%;
        animation: adwoaWigCurlsRight 2.8s ease-in-out infinite;
    }

    @keyframes adwoaHaloPulse {
        0% { transform: scale(0.98); opacity: 0.85; }
        70% { transform: scale(1.28); opacity: 0; }
        100% { transform: scale(1.28); opacity: 0; }
    }

    @keyframes adwoaWigFloat {
        0%, 100% { transform: translateY(1.5px) rotate(-3.5deg); }
        50%      { transform: translateY(-2.5px) rotate(3.5deg); }
    }

    @keyframes adwoaWigTailLeft {
        0%, 100% { transform: rotate(7deg); }
        50%      { transform: rotate(-9deg); }
    }

    @keyframes adwoaWigTailRight {
        0%, 100% { transform: rotate(-7deg); }
        50%      { transform: rotate(9deg); }
    }

    @keyframes adwoaWigCurlsLeft {
        0%, 100% { transform: rotate(2deg); }
        50%      { transform: rotate(-3deg); }
    }

    @keyframes adwoaWigCurlsRight {
        0%, 100% { transform: rotate(-2deg); }
        50%      { transform: rotate(3deg); }
    }

    @media (prefers-reduced-motion: reduce) {
        .adwoa-wig-body,
        .adwoa-wig-tail-left,
        .adwoa-wig-tail-right,
        .adwoa-wig-curls-left,
        .adwoa-wig-curls-right,
        .adwoa-launcher-btn::before {
            animation: none !important;
        }
    }

    /* Chat Drawer / Panel */
    .adwoa-panel {
        pointer-events: none;
        width: min(415px, calc(100vw - 24px));
        height: min(500px, calc(100dvh - 245px));
        min-height: 290px;
        margin-bottom: 14px;
        background: #ffffff;
        color: #0f172a;
        border: 1px solid #cbd5e1;
        border-radius: 20px;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.28);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        opacity: 0;
        transform: translateY(16px) scale(0.97);
        visibility: hidden;
        transition: opacity 0.24s ease, transform 0.24s cubic-bezier(0.22, 1, 0.36, 1), visibility 0.24s ease;
    }

    .adwoa-panel.is-open {
        pointer-events: auto;
        opacity: 1;
        transform: translateY(0) scale(1);
        visibility: visible;
    }

    .adwoa-header {
        background: linear-gradient(135deg, #064e3b 0%, #0f766e 100%);
        color: #ffffff;
        padding: 14px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-shrink: 0;
    }

    .adwoa-header-left {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 0;
    }

    .adwoa-avatar {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.16);
        border: 1px solid rgba(255, 255, 255, 0.28);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .adwoa-title-wrap {
        min-width: 0;
    }

    .adwoa-name-row {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 15px;
        font-weight: 700;
        line-height: 1.2;
    }

    .adwoa-status-pill {
        font-size: 10px;
        font-weight: 700;
        padding: 2px 7px;
        border-radius: 999px;
        background: rgba(52, 211, 153, 0.22);
        color: #a7f3d0;
        border: 1px solid rgba(167, 243, 208, 0.35);
    }

    .adwoa-subtitle {
        font-size: 11.5px;
        color: rgba(236, 253, 245, 0.88);
        margin-top: 2px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .adwoa-header-actions {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-shrink: 0;
    }

    .adwoa-icon-btn {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        background: rgba(255, 255, 255, 0.12);
        color: #ffffff;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        transition: background 0.18s ease;
    }

    .adwoa-icon-btn:hover {
        background: rgba(255, 255, 255, 0.24);
    }

    .adwoa-quota-strip {
        background: #f0fdf4;
        border-bottom: 1px solid #dcfce7;
        padding: 7px 14px;
        font-size: 11.5px;
        font-weight: 600;
        color: #166534;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        flex-shrink: 0;
    }

    .adwoa-quota-strip.is-low {
        background: #fffbeb;
        border-bottom-color: #fde68a;
        color: #92400e;
    }

    .adwoa-quota-strip.is-exhausted {
        background: #fef2f2;
        border-bottom-color: #fecaca;
        color: #991b1b;
    }

    .adwoa-messages {
        flex: 1;
        overflow-y: auto;
        padding: 14px;
        background: #f8fafc;
        display: flex;
        flex-direction: column;
        gap: 12px;
        scroll-behavior: smooth;
    }

    .adwoa-msg {
        display: flex;
        flex-direction: column;
        max-width: 92%;
    }

    .adwoa-msg.is-user {
        align-self: flex-end;
        align-items: flex-end;
    }

    .adwoa-msg.is-assistant {
        align-self: flex-start;
        align-items: flex-start;
    }

    .adwoa-bubble {
        padding: 11px 14px;
        border-radius: 15px;
        font-size: 13.5px;
        line-height: 1.55;
        word-break: break-word;
    }

    .adwoa-msg.is-user .adwoa-bubble {
        background: #0f766e;
        color: #ffffff;
        border-bottom-right-radius: 4px;
    }

    .adwoa-msg.is-assistant .adwoa-bubble {
        background: #ffffff;
        color: #1e293b;
        border: 1px solid #e2e8f0;
        border-bottom-left-radius: 4px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
    }

    .adwoa-bubble p {
        margin: 0 0 8px 0;
    }

    .adwoa-bubble p:last-child {
        margin-bottom: 0;
    }

    .adwoa-bubble ul {
        margin: 4px 0 8px 18px;
        padding: 0;
    }

    .adwoa-bubble li {
        margin-bottom: 4px;
    }

    .adwoa-bubble a {
        color: #0f766e;
        font-weight: 600;
        text-decoration: underline;
    }

    .adwoa-refs {
        margin-top: 10px;
        padding-top: 9px;
        border-top: 1px solid #e2e8f0;
    }

    .adwoa-refs-label {
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748b;
        margin-bottom: 6px;
    }

    .adwoa-ref-links {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }

    .adwoa-ref-link {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 9px;
        border-radius: 8px;
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #065f46 !important;
        font-size: 11.5px;
        font-weight: 600;
        text-decoration: none !important;
        line-height: 1.3;
        max-width: 100%;
        transition: background 0.16s ease, border-color 0.16s ease;
    }

    .adwoa-ref-link:hover {
        background: #d1fae5;
        border-color: #10b981;
    }

    .adwoa-feedback-row {
        margin-top: 9px;
        padding-top: 7px;
        border-top: 1px dashed #e2e8f0;
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 11px;
        color: #64748b;
    }

    .adwoa-fb-btn {
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        color: #64748b;
        border-radius: 6px;
        padding: 3px 7px;
        font-size: 11px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: all 0.16s ease;
    }

    .adwoa-fb-btn:hover {
        background: #f1f5f9;
        color: #0f172a;
        border-color: #cbd5e1;
    }

    .adwoa-fb-btn.is-active-up {
        background: #ecfdf5;
        border-color: #10b981;
        color: #059669;
    }

    .adwoa-fb-btn.is-active-down {
        background: #fef2f2;
        border-color: #ef4444;
        color: #dc2626;
    }

    .adwoa-fb-status {
        margin-left: auto;
        font-size: 10.5px;
        font-weight: 600;
        color: #059669;
    }

    .adwoa-lawyer-cta {
        margin-top: 10px;
        padding: 10px 12px;
        border-radius: 11px;
        background: #fffbeb;
        border: 1px solid #fcd34d;
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .adwoa-lawyer-cta-head {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        font-weight: 700;
        color: #92400e;
    }

    .adwoa-lawyer-cta-text {
        font-size: 11.5px;
        line-height: 1.42;
        color: #78350f;
        margin: 0;
    }

    .adwoa-lawyer-cta-btn {
        align-self: flex-start;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 8px;
        border: 1px solid #0f172a;
        background: #0f172a;
        color: #ffffff !important;
        font-family: inherit;
        font-size: 11.5px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none !important;
        transition: background 0.16s ease;
    }

    .adwoa-lawyer-cta-btn:hover {
        background: #047857;
        border-color: #047857;
    }

    .adwoa-chips {
        margin-top: 8px;
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }

    .adwoa-chip-btn {
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #0f172a;
        border-radius: 999px;
        padding: 6px 11px;
        font-size: 12px;
        font-weight: 500;
        text-align: left;
        line-height: 1.3;
        cursor: pointer;
        transition: all 0.18s ease;
    }

    .adwoa-chip-btn:hover {
        background: #ecfdf5;
        border-color: #10b981;
        color: #065f46;
    }

    .adwoa-typing {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 10px 14px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 15px;
    }

    .adwoa-typing span {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #10b981;
        animation: adwoaDotBounce 1.2s infinite ease-in-out;
    }

    .adwoa-typing span:nth-child(2) { animation-delay: 0.15s; }
    .adwoa-typing span:nth-child(3) { animation-delay: 0.3s; }

    @keyframes adwoaDotBounce {
        0%, 80%, 100% { transform: scale(0.65); opacity: 0.45; }
        40% { transform: scale(1); opacity: 1; }
    }

    .adwoa-quota-gate {
        display: none;
        padding: 12px 14px;
        background: #fff7ed;
        border-top: 1px solid #fed7aa;
        flex-shrink: 0;
    }

    .adwoa-quota-gate.is-visible {
        display: block;
    }

    .adwoa-quota-gate p {
        margin: 0 0 9px 0;
        font-size: 12.5px;
        color: #7c2d12;
        line-height: 1.45;
    }

    .adwoa-quota-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .adwoa-gate-btn {
        flex: 1;
        min-width: 120px;
        text-align: center;
        padding: 8px 12px;
        border-radius: 9px;
        font-size: 12.5px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        border: none;
    }

    .adwoa-gate-btn--primary {
        background: #0f766e;
        color: #ffffff !important;
    }

    .adwoa-gate-btn--secondary {
        background: #ffffff;
        color: #0f172a !important;
        border: 1px solid #cbd5e1;
    }

    .adwoa-composer {
        border-top: 1px solid #e2e8f0;
        background: #ffffff;
        padding: 10px 12px;
        flex-shrink: 0;
    }

    .adwoa-form {
        display: flex;
        align-items: flex-end;
        gap: 8px;
    }

    .adwoa-input {
        flex: 1;
        resize: none;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        padding: 9px 12px;
        font-family: inherit;
        font-size: 13.5px;
        line-height: 1.4;
        color: #0f172a;
        background: #f8fafc;
        max-height: 96px;
        outline: none;
    }

    .adwoa-input:focus {
        border-color: #10b981;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.14);
    }

    .adwoa-input:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    .adwoa-send-btn {
        width: 40px;
        height: 40px;
        border-radius: 11px;
        border: none;
        background: #0f766e;
        color: #ffffff;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 15px;
        transition: background 0.18s ease, transform 0.15s ease;
    }

    .adwoa-send-btn:hover:not(:disabled) {
        background: #047857;
    }

    .adwoa-send-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .adwoa-disclaimer {
        margin-top: 6px;
        font-size: 10.5px;
        color: #64748b;
        text-align: center;
    }

    .adwoa-section-heading-stack {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 7px;
        width: 100%;
        min-width: 0;
    }

    .adwoa-section-heading-title {
        display: block;
        width: 100%;
    }

    .adwoa-explain-bar {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        margin: 0;
        padding: 0;
        background: transparent;
        border: none;
        user-select: none;
        max-width: 100%;
    }

    .adwoa-explain-text {
        font-size: 12px;
        font-weight: 500;
        line-height: 1.35;
        color: inherit;
        opacity: 0.72;
        letter-spacing: 0;
    }

    .adwoa-explain-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 5px 12px;
        border-radius: 999px;
        border: 1px solid #059669;
        background: linear-gradient(135deg, #10b981 0%, #047857 100%);
        color: #ffffff;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.25;
        cursor: pointer;
        white-space: nowrap;
        box-shadow: 0 3px 10px rgba(4, 120, 87, 0.22);
        transition: transform 0.15s ease, opacity 0.15s ease;
        box-sizing: border-box;
    }

    .adwoa-explain-btn:hover {
        opacity: 0.94;
        transform: translateY(-1px);
    }

    @media (max-width: 640px) {
        .adwoa-section-heading-stack {
            gap: 6px;
        }

        .adwoa-explain-bar {
            display: inline-flex;
            flex-direction: row;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
            width: auto;
        }

        .adwoa-explain-text {
            font-size: 11px;
            text-align: left;
            white-space: nowrap;
        }

        .adwoa-explain-btn {
            width: auto;
            max-width: none;
            min-height: 0;
            padding: 3.5px 9px;
            font-size: 11px;
            line-height: 1.2;
            white-space: nowrap;
        }

        .adwoa-root {
            right: 14px;
            bottom: 78px;
        }

        .adwoa-launcher-btn {
            width: 56px;
            height: 56px;
        }

        .adwoa-wig-svg {
            width: 36px;
            height: 36px;
        }

        .adwoa-teaser {
            max-width: 210px;
            font-size: 12px;
            padding: 8px 30px 8px 11px;
        }

        .adwoa-panel {
            width: calc(100vw - 20px);
            height: min(470px, calc(100dvh - 215px));
            min-height: 280px;
        }
    }

    @media (max-height: 700px) {
        .adwoa-root {
            bottom: 66px;
        }

        .adwoa-panel {
            margin-bottom: 10px;
            height: min(460px, calc(100dvh - 210px));
        }
    }

    .adwoa-launcher-btn[aria-expanded="true"] .adwoa-launcher-badge {
        background: #047857;
        border-color: rgba(167, 243, 208, 0.7);
    }
</style>

<div id="adwoaChatbotRoot" class="adwoa-root" aria-live="polite">
    <div id="adwoaChatPanel" class="adwoa-panel" role="dialog" aria-label="Adwoa Ghana Legal Assistant" aria-hidden="true">
        <div class="adwoa-header">
            <div class="adwoa-header-left">
                <div class="adwoa-avatar" aria-hidden="true">
                    <svg width="26" height="26" viewBox="8 8 116 122" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M44 86 C40 100, 38 112, 41 122 C44 126, 51 124, 51 117 C51 107, 50 96, 51 86 Z" fill="#e2e8f0" stroke="#161925" stroke-width="3.2" stroke-linejoin="round"/>
                        <rect x="40.5" y="115.5" width="10" height="4.5" rx="2" fill="#facc15" stroke="#161925" stroke-width="1.6"/>
                        <path d="M88 86 C92 100, 94 112, 91 122 C88 126, 81 124, 81 117 C81 107, 82 96, 81 86 Z" fill="#e2e8f0" stroke="#161925" stroke-width="3.2" stroke-linejoin="round"/>
                        <rect x="81.5" y="115.5" width="10" height="4.5" rx="2" fill="#facc15" stroke="#161925" stroke-width="1.6"/>
                        <path d="M32 52 C32 26, 48 14, 66 14 C84 14, 100 26, 100 52 L100 66 C100 80, 91 90, 79 90 L53 90 C41 90, 32 80, 32 66 Z" fill="#ffffff" stroke="#161925" stroke-width="3.4" stroke-linejoin="round"/>
                        <rect x="17" y="42" width="25" height="12" rx="6" fill="#f1f5f9" stroke="#161925" stroke-width="3.1"/>
                        <rect x="13" y="55" width="29" height="12" rx="6" fill="#ffffff" stroke="#161925" stroke-width="3.1"/>
                        <rect x="15" y="68" width="28" height="12" rx="6" fill="#f1f5f9" stroke="#161925" stroke-width="3.1"/>
                        <rect x="20" y="81" width="25" height="12" rx="6" fill="#ffffff" stroke="#161925" stroke-width="3.1"/>
                        <rect x="90" y="42" width="25" height="12" rx="6" fill="#f1f5f9" stroke="#161925" stroke-width="3.1"/>
                        <rect x="90" y="55" width="29" height="12" rx="6" fill="#ffffff" stroke="#161925" stroke-width="3.1"/>
                        <rect x="89" y="68" width="28" height="12" rx="6" fill="#f1f5f9" stroke="#161925" stroke-width="3.1"/>
                        <rect x="87" y="81" width="25" height="12" rx="6" fill="#ffffff" stroke="#161925" stroke-width="3.1"/>
                        <path d="M46 90 V62 C46 50, 55 44, 66 44 C77 44, 86 50, 86 62 V90 Z" fill="#161925"/>
                        <path d="M56 90 L60 100 H72 L76 90 Z" fill="#facc15" stroke="#161925" stroke-width="2" stroke-linejoin="round"/>
                        <circle cx="66" cy="59" r="4" fill="#10b981"/>
                    </svg>
                </div>
                <div class="adwoa-title-wrap">
                    <div class="adwoa-name-row">
                        <span>Adwoa</span>
                        <span class="adwoa-status-pill">Legal AI</span>
                    </div>
                    <div class="adwoa-subtitle">Ghana Constitution, Acts, Cases &amp; Law Updates</div>
                </div>
            </div>
            <div class="adwoa-header-actions">
                <button type="button" id="adwoaResetBtn" class="adwoa-icon-btn" title="Start new conversation" aria-label="Start new conversation">
                    <i class="fa-solid fa-rotate-right"></i>
                </button>
                <button type="button" id="adwoaCloseBtn" class="adwoa-icon-btn" title="Close Adwoa" aria-label="Close Adwoa">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>

        <div id="adwoaQuotaStrip" class="adwoa-quota-strip">
            <span id="adwoaQuotaText">
                @if($adwoaIsAuth)
                    Unlimited daily questions (Signed-in Member)
                @else
                    {{ $adwoaQuota['remaining'] }} of {{ $adwoaQuota['limit'] }} free guest question{{ $adwoaQuota['limit'] === 1 ? '' : 's' }} left today
                @endif
            </span>
            @if(!$adwoaIsAuth)
                <a href="/get-started" id="adwoaQuotaStripSignupLink" style="color: inherit; text-decoration: underline; font-weight: 700; white-space: nowrap;">Get Unlimited</a>
            @endif
        </div>

        <div id="adwoaMessages" class="adwoa-messages"></div>

        <div id="adwoaQuotaGate" class="adwoa-quota-gate">
            <p id="adwoaQuotaGateText">
                You've used your free daily guest questions. Sign up for a free account or sign in for unlimited daily access to Adwoa.
            </p>
            <div class="adwoa-quota-actions">
                <a href="/get-started" id="adwoaGateSignUpLink" class="adwoa-gate-btn adwoa-gate-btn--primary">Sign Up Free</a>
                <button type="button" id="adwoaGateSignInBtn" class="adwoa-gate-btn adwoa-gate-btn--secondary">Sign In</button>
            </div>
        </div>

        <div class="adwoa-composer">
            <form id="adwoaForm" class="adwoa-form">
                <textarea
                    id="adwoaInput"
                    class="adwoa-input"
                    rows="1"
                    maxlength="600"
                    placeholder="Ask Adwoa about your rights, Acts, or cases in Ghana..."
                    aria-label="Ask Adwoa a Ghana legal question"
                ></textarea>
                <button type="submit" id="adwoaSendBtn" class="adwoa-send-btn" aria-label="Send message">
                    <i class="fa-solid fa-paper-plane"></i>
                </button>
            </form>
            <div class="adwoa-disclaimer">
                General Ghana legal info — consult a lawyer for urgent cases.
            </div>
        </div>
    </div>

    <div class="adwoa-launcher-wrap">
        <div id="adwoaTeaserBubble" class="adwoa-teaser" role="button" tabindex="0" aria-label="Open chat with Adwoa">
            <span class="adwoa-teaser-title">Ask Adwoa</span>
            <span>Need legal help today? Chat with me now!</span>
            <button type="button" id="adwoaTeaserCloseBtn" class="adwoa-teaser-close" aria-label="Dismiss Adwoa greeting">&times;</button>
        </div>

        <button type="button" id="adwoaLauncherBtn" class="adwoa-launcher-btn" aria-label="Chat with Adwoa Legal Assistant" aria-expanded="false">
            <svg class="adwoa-wig-svg" viewBox="8 8 116 122" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <g class="adwoa-wig-body">
                    <!-- Twin Hanging Braided Queues -->
                    <g class="adwoa-wig-tail-left">
                        <path d="M44 86 C40 100, 38 112, 41 122 C44 126, 51 124, 51 117 C51 107, 50 96, 51 86 Z" fill="#e2e8f0" stroke="#161925" stroke-width="3.2" stroke-linejoin="round"/>
                        <path d="M41 100 H50 M40 109 H50" stroke="#64748b" stroke-width="2.4" stroke-linecap="round"/>
                        <rect x="40.5" y="115.5" width="10" height="4.5" rx="2" fill="#facc15" stroke="#161925" stroke-width="1.6"/>
                    </g>
                    <g class="adwoa-wig-tail-right">
                        <path d="M88 86 C92 100, 94 112, 91 122 C88 126, 81 124, 81 117 C81 107, 82 96, 81 86 Z" fill="#e2e8f0" stroke="#161925" stroke-width="3.2" stroke-linejoin="round"/>
                        <path d="M82 100 H91 M82 109 H92" stroke="#64748b" stroke-width="2.4" stroke-linecap="round"/>
                        <rect x="81.5" y="115.5" width="10" height="4.5" rx="2" fill="#facc15" stroke="#161925" stroke-width="1.6"/>
                    </g>

                    <!-- Main Crown of Judge's Wig -->
                    <path d="M32 52 C32 26, 48 14, 66 14 C84 14, 100 26, 100 52 L100 66 C100 80, 91 90, 79 90 L53 90 C41 90, 32 80, 32 66 Z" fill="#ffffff" stroke="#161925" stroke-width="3.4" stroke-linejoin="round"/>

                    <!-- Crown Parting & Ridges -->
                    <path d="M66 15 V45" stroke="#94a3b8" stroke-width="2.6" stroke-linecap="round"/>
                    <path d="M44 30 C51 27, 57 27, 62 29" stroke="#cbd5e1" stroke-width="2.6" stroke-linecap="round"/>
                    <path d="M88 30 C81 27, 75 27, 70 29" stroke="#cbd5e1" stroke-width="2.6" stroke-linecap="round"/>

                    <!-- Left Tiered Horizontal Curls -->
                    <g class="adwoa-wig-curls-left">
                        <rect x="17" y="42" width="25" height="12" rx="6" fill="#f1f5f9" stroke="#161925" stroke-width="3.1"/>
                        <rect x="13" y="55" width="29" height="12" rx="6" fill="#ffffff" stroke="#161925" stroke-width="3.1"/>
                        <rect x="15" y="68" width="28" height="12" rx="6" fill="#f1f5f9" stroke="#161925" stroke-width="3.1"/>
                        <rect x="20" y="81" width="25" height="12" rx="6" fill="#ffffff" stroke="#161925" stroke-width="3.1"/>
                    </g>

                    <!-- Right Tiered Horizontal Curls -->
                    <g class="adwoa-wig-curls-right">
                        <rect x="90" y="42" width="25" height="12" rx="6" fill="#f1f5f9" stroke="#161925" stroke-width="3.1"/>
                        <rect x="90" y="55" width="29" height="12" rx="6" fill="#ffffff" stroke="#161925" stroke-width="3.1"/>
                        <rect x="89" y="68" width="28" height="12" rx="6" fill="#f1f5f9" stroke="#161925" stroke-width="3.1"/>
                        <rect x="87" y="81" width="25" height="12" rx="6" fill="#ffffff" stroke="#161925" stroke-width="3.1"/>
                    </g>

                    <!-- Inner Forehead Arch Cutout & Collar Band -->
                    <path d="M46 90 V62 C46 50, 55 44, 66 44 C77 44, 86 50, 86 62 V90 Z" fill="#161925"/>
                    <path d="M56 90 L60 100 H72 L76 90 Z" fill="#facc15" stroke="#161925" stroke-width="2" stroke-linejoin="round"/>
                    <circle cx="66" cy="59" r="4" fill="#10b981"/>
                </g>
            </svg>
            <span class="adwoa-online-dot" aria-hidden="true"></span>
            <span class="adwoa-launcher-badge">Adwoa</span>
        </button>
    </div>
</div>

<script>
(function () {
    'use strict';

    var root = document.getElementById('adwoaChatbotRoot');
    if (!root) return;

    try {
        if (window.self !== window.top) {
            root.style.display = 'none';
            return;
        }
    } catch (e) {
        root.style.display = 'none';
        return;
    }

    var ASK_URL = @json(route('adwoa.ask'));
    var FEEDBACK_URL = @json(route('adwoa.feedback'));
    var EVENT_URL = @json(route('adwoa.event'));
    var CSRF_FALLBACK = @json(csrf_token());
    var TEASER_DISMISS_KEY = 'lf_adwoa_teaser_dismissed_v1';
    var INITIAL_QUOTA = @json($adwoaQuota);
    var IS_AUTH = @json($adwoaIsAuth);

    var panel = document.getElementById('adwoaChatPanel');
    var launcherBtn = document.getElementById('adwoaLauncherBtn');
    var closeBtn = document.getElementById('adwoaCloseBtn');
    var resetBtn = document.getElementById('adwoaResetBtn');
    var teaser = document.getElementById('adwoaTeaserBubble');
    var teaserCloseBtn = document.getElementById('adwoaTeaserCloseBtn');
    var messagesEl = document.getElementById('adwoaMessages');
    var formEl = document.getElementById('adwoaForm');
    var inputEl = document.getElementById('adwoaInput');
    var sendBtn = document.getElementById('adwoaSendBtn');
    var quotaStrip = document.getElementById('adwoaQuotaStrip');
    var quotaText = document.getElementById('adwoaQuotaText');
    var quotaStripSignupLink = document.getElementById('adwoaQuotaStripSignupLink');
    var quotaGate = document.getElementById('adwoaQuotaGate');
    var quotaGateText = document.getElementById('adwoaQuotaGateText');
    var gateSignUpLink = document.getElementById('adwoaGateSignUpLink');
    var gateSignInBtn = document.getElementById('adwoaGateSignInBtn');

    function generateConversationId() {
        return 'adv_' + Date.now().toString(36) + '_' + Math.random().toString(36).slice(2, 10);
    }

    function getCurrentPageUrl() {
        return (window.location.pathname || '/') + (window.location.search || '');
    }

    var isSending = false;
    var history = [];
    var conversationId = generateConversationId();
    var currentQuota = INITIAL_QUOTA || { is_guest: !IS_AUTH, unlimited: IS_AUTH };

    var STARTER_PROMPTS = [
        'When a police stops me, what should I do or say first?',
        'Can my landlord lock me out or evict me without a court order?',
        'What are some recent new laws and Acts passed in Ghana?',
        'What should I check before buying land under the Land Act, 2020?'
    ];

    function getCsrfToken() {
        var meta = document.querySelector('meta[name="csrf-token"]');
        if (meta && meta.getAttribute('content')) {
            return meta.getAttribute('content');
        }
        return CSRF_FALLBACK;
    }

    function trackEvent(eventType, extra) {
        try {
            var payload = Object.assign({
                event_type: eventType,
                conversation_id: conversationId,
                page_url: getCurrentPageUrl()
            }, extra || {});

            fetch(EVENT_URL, {
                method: 'POST',
                keepalive: true,
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken(),
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify(payload)
            }).catch(function () {});
        } catch (e) {}
    }

    function buildLawyerHandoffCard(handoff, interactionId) {
        var box = document.createElement('div');
        box.className = 'adwoa-lawyer-cta';

        var head = document.createElement('div');
        head.className = 'adwoa-lawyer-cta-head';
        head.innerHTML = '<i class="fa-solid fa-gavel" aria-hidden="true"></i>';
        var headText = document.createElement('span');
        headText.textContent = (handoff && handoff.heading) ? handoff.heading : 'Need direct help from a Ghanaian lawyer?';
        head.appendChild(headText);
        box.appendChild(head);

        var p = document.createElement('p');
        p.className = 'adwoa-lawyer-cta-text';
        p.textContent = (handoff && handoff.text) ? handoff.text : 'Connect with a qualified Ghanaian lawyer for urgent legal matters or tailored advice.';
        box.appendChild(p);

        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'adwoa-lawyer-cta-btn';
        btn.innerHTML = '<span>' + escapeHtml((handoff && handoff.cta_label) ? handoff.cta_label : 'Find a Lawyer') + '</span> <span aria-hidden="true">&rarr;</span>';
        btn.addEventListener('click', function () {
            trackEvent('find_lawyer_click', {
                interaction_id: interactionId || null,
                target_label: (handoff && handoff.reason) ? handoff.reason : 'handoff',
                target_url: '#find-a-lawyer'
            });
            if (typeof window.openFindLawyerModal === 'function') {
                window.openFindLawyerModal();
            } else {
                window.location.href = '/chatroom';
            }
        });
        box.appendChild(btn);

        return box;
    }

    function sendFeedback(interactionId, vote, upBtn, downBtn, statusEl, bubbleEl) {
        if (!interactionId) return;
        upBtn.disabled = true;
        downBtn.disabled = true;

        fetch(FEEDBACK_URL, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken(),
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                interaction_id: interactionId,
                feedback: vote
            })
        })
        .then(function (resp) { return resp.ok ? resp.json() : null; })
        .then(function (data) {
            if (data && data.ok) {
                upBtn.classList.toggle('is-active-up', vote === 1);
                downBtn.classList.toggle('is-active-down', vote === -1);
                statusEl.textContent = 'Thanks!';
                if (vote === -1 && bubbleEl && !bubbleEl.querySelector('.adwoa-lawyer-cta')) {
                    bubbleEl.appendChild(buildLawyerHandoffCard({
                        reason: 'thumbs_down',
                        heading: 'Need a human Ghanaian lawyer instead?',
                        text: 'Not quite what you needed? Reach out through our Find a Lawyer flow for tailored legal guidance.',
                        cta_label: 'Find a Lawyer'
                    }, interactionId));
                    scrollToBottom();
                }
            }
        })
        .catch(function () {})
        .finally(function () {
            upBtn.disabled = false;
            downBtn.disabled = false;
        });
    }

    function escapeHtml(str) {
        return String(str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function formatAssistantText(raw) {
        var escaped = escapeHtml(raw);
        // Inline markdown formatting after escaping HTML
        escaped = escaped.replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>');
        escaped = escaped.replace(/\*([^*]+)\*/g, '<em>$1</em>');
        escaped = escaped.replace(/\[([^\]]+)\]\((\/[a-zA-Z0-9\-_\/.?=&%#]+)\)/g, '<a href="$2">$1</a>');

        var blocks = escaped.split(/\n{2,}/);
        var html = [];
        for (var i = 0; i < blocks.length; i++) {
            var block = blocks[i].trim();
            if (!block) continue;
            var lines = block.split('\n');
            var allBullets = lines.every(function (l) {
                return /^\s*-\s+/.test(l);
            });
            if (allBullets) {
                html.push('<ul>' + lines.map(function (l) {
                    return '<li>' + l.replace(/^\s*-\s+/, '') + '</li>';
                }).join('') + '</ul>');
            } else {
                html.push('<p>' + lines.join('<br>') + '</p>');
            }
        }
        return html.join('');
    }

    function updateQuotaUi(quota) {
        if (!quota) return;
        currentQuota = quota;

        if (!quota.is_guest || quota.unlimited) {
            quotaStrip.classList.remove('is-low', 'is-exhausted');
            quotaText.textContent = 'Unlimited daily questions (Signed-in Member)';
            quotaGate.classList.remove('is-visible');
            inputEl.disabled = false;
            sendBtn.disabled = false;
            return;
        }

        var remaining = Number(quota.remaining || 0);
        var limit = Number(quota.limit || 7);
        quotaStrip.classList.remove('is-low', 'is-exhausted');

        if (quota.exhausted || remaining <= 0) {
            quotaStrip.classList.add('is-exhausted');
            quotaText.textContent = '0 of ' + limit + ' free guest questions left today';
            quotaGateText.textContent = 'You have used all ' + limit + ' free guest questions for today. Sign up or sign in to continue chatting with Adwoa without daily limits.';
            quotaGate.classList.add('is-visible');
            inputEl.disabled = true;
            sendBtn.disabled = true;
        } else {
            if (remaining <= 1) {
                quotaStrip.classList.add('is-low');
            }
            quotaText.textContent = remaining + ' of ' + limit + ' free guest question' + (limit === 1 ? '' : 's') + ' left today';
            quotaGate.classList.remove('is-visible');
            inputEl.disabled = false;
            sendBtn.disabled = false;
        }
    }

    function scrollToBottom() {
        messagesEl.scrollTop = messagesEl.scrollHeight;
    }

    function appendWelcomeMessage() {
        messagesEl.innerHTML = '';
        history = [];
        appendAssistantMessage(
            "Akwaaba! I'm **Adwoa**, your Legals Forum Legal Assistant.\n\n"
            + "Ask me everyday legal questions in Ghana, search our **1992 Constitution**, **Pre- & Post-1992 Acts**, **Case Laws**, and explore **new Ghana laws & legal updates**.",
            [],
            STARTER_PROMPTS,
            null,
            'starter_chip'
        );
    }

    function appendUserMessage(text) {
        var wrap = document.createElement('div');
        wrap.className = 'adwoa-msg is-user';
        var bubble = document.createElement('div');
        bubble.className = 'adwoa-bubble';
        bubble.textContent = text;
        wrap.appendChild(bubble);
        messagesEl.appendChild(wrap);
        scrollToBottom();
    }

    function appendAssistantMessage(text, citations, followUps, interactionId, chipSource, lawyerHandoff) {
        var wrap = document.createElement('div');
        wrap.className = 'adwoa-msg is-assistant';

        var bubble = document.createElement('div');
        bubble.className = 'adwoa-bubble';
        bubble.innerHTML = formatAssistantText(text);
        if (Array.isArray(citations) && citations.length > 0) {
            var refsBox = document.createElement('div');
            refsBox.className = 'adwoa-refs';

            var refsLabel = document.createElement('div');
            refsLabel.className = 'adwoa-refs-label';
            refsLabel.textContent = 'References';
            refsBox.appendChild(refsLabel);

            var refsLinks = document.createElement('div');
            refsLinks.className = 'adwoa-ref-links';
            citations.forEach(function (cite) {
                var a = document.createElement('a');
                a.className = 'adwoa-ref-link';
                a.href = cite.url || '#';
                a.title = cite.title || '';
                a.innerHTML =
                    '<i class="fa-solid fa-scale-balanced" aria-hidden="true" style="font-size:10px;"></i>' +
                    '<span>' + escapeHtml(cite.label || cite.title || 'View Law') + '</span>' +
                    '<span aria-hidden="true">&#8599;</span>';
                a.addEventListener('click', function () {
                    trackEvent('citation_click', {
                        interaction_id: interactionId || null,
                        target_url: cite.url || '',
                        target_label: cite.label || cite.title || ''
                    });
                });
                refsLinks.appendChild(a);
            });
            refsBox.appendChild(refsLinks);
            bubble.appendChild(refsBox);
        }

        if (lawyerHandoff && lawyerHandoff.show) {
            bubble.appendChild(buildLawyerHandoffCard(lawyerHandoff, interactionId));
        }

        if (interactionId) {
            var fbRow = document.createElement('div');
            fbRow.className = 'adwoa-feedback-row';

            var fbLabel = document.createElement('span');
            fbLabel.textContent = 'Helpful?';
            fbRow.appendChild(fbLabel);

            var upBtn = document.createElement('button');
            upBtn.type = 'button';
            upBtn.className = 'adwoa-fb-btn';
            upBtn.setAttribute('aria-label', 'Mark answer as helpful');
            upBtn.innerHTML = '<i class="fa-regular fa-thumbs-up" aria-hidden="true"></i>';

            var downBtn = document.createElement('button');
            downBtn.type = 'button';
            downBtn.className = 'adwoa-fb-btn';
            downBtn.setAttribute('aria-label', 'Mark answer as not helpful');
            downBtn.innerHTML = '<i class="fa-regular fa-thumbs-down" aria-hidden="true"></i>';

            var statusEl = document.createElement('span');
            statusEl.className = 'adwoa-fb-status';

            upBtn.addEventListener('click', function () {
                sendFeedback(interactionId, 1, upBtn, downBtn, statusEl, bubble);
            });
            downBtn.addEventListener('click', function () {
                sendFeedback(interactionId, -1, upBtn, downBtn, statusEl, bubble);
            });

            fbRow.appendChild(upBtn);
            fbRow.appendChild(downBtn);
            fbRow.appendChild(statusEl);
            bubble.appendChild(fbRow);
        }

        wrap.appendChild(bubble);

        if (Array.isArray(followUps) && followUps.length > 0) {
            var resolvedSource = chipSource || 'follow_up_chip';
            var chips = document.createElement('div');
            chips.className = 'adwoa-chips';
            followUps.forEach(function (promptText) {
                var btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'adwoa-chip-btn';
                btn.textContent = promptText;
                btn.addEventListener('click', function () {
                    submitQuestion(promptText, resolvedSource);
                });
                chips.appendChild(btn);
            });
            wrap.appendChild(chips);
        }

        messagesEl.appendChild(wrap);
        scrollToBottom();
    }

    function showTyping() {
        var wrap = document.createElement('div');
        wrap.className = 'adwoa-msg is-assistant';
        wrap.id = 'adwoaTypingRow';
        wrap.innerHTML = '<div class="adwoa-typing"><span></span><span></span><span></span></div>';
        messagesEl.appendChild(wrap);
        scrollToBottom();
    }

    function removeTyping() {
        var row = document.getElementById('adwoaTypingRow');
        if (row && row.parentNode) {
            row.parentNode.removeChild(row);
        }
    }

    function hideTeaser(persist) {
        if (teaser) {
            teaser.classList.remove('is-visible');
        }
        if (persist) {
            try { sessionStorage.setItem(TEASER_DISMISS_KEY, '1'); } catch (e) {}
        }
    }

    function openChat() {
        hideTeaser(true);
        panel.classList.add('is-open');
        panel.setAttribute('aria-hidden', 'false');
        launcherBtn.setAttribute('aria-expanded', 'true');
        launcherBtn.setAttribute('title', 'Close Adwoa');
        var badge = launcherBtn.querySelector('.adwoa-launcher-badge');
        if (badge) badge.textContent = 'Close';
        if (!currentQuota.exhausted) {
            setTimeout(function () {
                inputEl.focus();
            }, 120);
        }
    }

    function closeChat() {
        panel.classList.remove('is-open');
        panel.setAttribute('aria-hidden', 'true');
        launcherBtn.setAttribute('aria-expanded', 'false');
        launcherBtn.setAttribute('title', 'Chat with Adwoa');
        var badge = launcherBtn.querySelector('.adwoa-launcher-badge');
        if (badge) badge.textContent = 'Adwoa';
    }

    window.openAdwoaChat = openChat;
    window.closeAdwoaChat = closeChat;

    function submitQuestion(rawQuestion, source, docContext) {
        var question = String(rawQuestion || '').trim();
        if (!question || isSending) return;

        var promptSource = source || 'typed';

        if (currentQuota && currentQuota.is_guest && currentQuota.exhausted) {
            updateQuotaUi(currentQuota);
            return;
        }

        isSending = true;
        sendBtn.disabled = true;
        appendUserMessage(question);
        inputEl.value = '';
        inputEl.style.height = 'auto';
        showTyping();

        var requestBody = {
            message: question,
            history: history.slice(-6),
            conversation_id: conversationId,
            source: promptSource,
            page_url: getCurrentPageUrl()
        };
        if (docContext && typeof docContext === 'object') {
            requestBody.context = docContext;
        }

        fetch(ASK_URL, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken(),
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify(requestBody)
        })
        .then(function (resp) {
            return resp.json().then(function (data) {
                return { status: resp.status, ok: resp.ok, data: data };
            });
        })
        .then(function (res) {
            removeTyping();
            var data = res.data || {};

            if (data.quota) {
                updateQuotaUi(data.quota);
            }

            if (data.disabled) {
                appendAssistantMessage(data.message || 'Adwoa is currently unavailable.', [], []);
                root.style.display = 'none';
                return;
            }

            if (res.status === 429 && data.quota_exceeded) {
                appendAssistantMessage(data.message || 'Daily guest quota reached.', [], []);
                return;
            }

            if (!res.ok) {
                appendAssistantMessage(data.message || 'Sorry, something went wrong. Please try again in a moment.', [], []);
                return;
            }

            history.push({ role: 'user', content: question });
            history.push({ role: 'assistant', content: String(data.reply || '').slice(0, 450) });

            appendAssistantMessage(data.reply || '', data.citations || [], data.follow_ups || [], data.interaction_id || null, 'follow_up_chip', data.lawyer_handoff || null);
        })
        .catch(function () {
            removeTyping();
            appendAssistantMessage('Network error while contacting Adwoa. Please check your connection and try again.', [], []);
        })
        .finally(function () {
            isSending = false;
            if (!(currentQuota && currentQuota.is_guest && currentQuota.exhausted)) {
                sendBtn.disabled = false;
            }
        });
    }

    window.askAdwoaWithContext = function (ctx) {
        if (!ctx || typeof ctx !== 'object') return;
        openChat();
        var promptText = ctx.prompt || ('Explain ' + (ctx.title || 'this legal section') + ' in plain English');
        trackEvent('contextual_ask_click', {
            target_label: (ctx.section ? (ctx.title + ' — ' + ctx.section) : (ctx.title || 'Document')).slice(0, 200),
            target_url: getCurrentPageUrl()
        });
        submitQuestion(promptText, 'contextual_button', {
            title: String(ctx.title || '').slice(0, 220),
            section: String(ctx.section || '').slice(0, 220),
            doc_type: ctx.doc_type || 'act',
            excerpt: String(ctx.excerpt || '').slice(0, 1500)
        });
    };

    document.addEventListener('click', function (ev) {
        var btn = ev.target && ev.target.closest ? ev.target.closest('.js-adwoa-explain-btn') : null;
        if (!btn) return;
        ev.preventDefault();
        window.askAdwoaWithContext({
            title: btn.getAttribute('data-adwoa-title') || '',
            section: btn.getAttribute('data-adwoa-section') || '',
            doc_type: btn.getAttribute('data-adwoa-doc-type') || 'act',
            prompt: btn.getAttribute('data-adwoa-prompt') || '',
            excerpt: btn.getAttribute('data-adwoa-excerpt') || ''
        });
    });

    launcherBtn.addEventListener('click', function () {
        if (panel.classList.contains('is-open')) {
            closeChat();
        } else {
            openChat();
            trackEvent('widget_open_launcher');
        }
    });

    closeBtn.addEventListener('click', closeChat);

    resetBtn.addEventListener('click', function () {
        trackEvent('conversation_reset');
        conversationId = generateConversationId();
        appendWelcomeMessage();
    });

    if (teaser) {
        teaser.addEventListener('click', function (ev) {
            if (ev.target === teaserCloseBtn) return;
            openChat();
            trackEvent('widget_open_teaser');
        });
        teaser.addEventListener('keydown', function (ev) {
            if (ev.key === 'Enter' || ev.key === ' ') {
                ev.preventDefault();
                openChat();
                trackEvent('widget_open_teaser');
            }
        });
    }

    if (teaserCloseBtn) {
        teaserCloseBtn.addEventListener('click', function (ev) {
            ev.stopPropagation();
            hideTeaser(true);
            trackEvent('teaser_dismiss');
        });
    }

    if (quotaStripSignupLink) {
        quotaStripSignupLink.addEventListener('click', function () {
            trackEvent('quota_signup_click', { target_url: '/get-started' });
        });
    }

    if (gateSignUpLink) {
        gateSignUpLink.addEventListener('click', function () {
            trackEvent('quota_signup_click', { target_url: '/get-started' });
        });
    }

    if (gateSignInBtn) {
        gateSignInBtn.addEventListener('click', function () {
            trackEvent('quota_signin_click');
            closeChat();
            if (typeof window.openLoginModal === 'function') {
                window.openLoginModal();
            } else {
                window.location.href = '/login';
            }
        });
    }

    formEl.addEventListener('submit', function (ev) {
        ev.preventDefault();
        submitQuestion(inputEl.value, 'typed');
    });

    inputEl.addEventListener('keydown', function (ev) {
        if (ev.key === 'Enter' && !ev.shiftKey) {
            ev.preventDefault();
            submitQuestion(inputEl.value, 'typed');
        }
    });

    inputEl.addEventListener('input', function () {
        inputEl.style.height = 'auto';
        inputEl.style.height = Math.min(inputEl.scrollHeight, 96) + 'px';
    });

    document.addEventListener('keydown', function (ev) {
        if (ev.key === 'Escape' && panel.classList.contains('is-open')) {
            closeChat();
        }
    });

    // Initialize state
    appendWelcomeMessage();
    updateQuotaUi(currentQuota);

    try {
        if (!sessionStorage.getItem(TEASER_DISMISS_KEY)) {
            setTimeout(function () {
                if (!panel.classList.contains('is-open')) {
                    teaser.classList.add('is-visible');
                }
            }, 2200);
        }
    } catch (e) {}
})();
</script>
@include('partials._find_lawyer_modal')
@endif
