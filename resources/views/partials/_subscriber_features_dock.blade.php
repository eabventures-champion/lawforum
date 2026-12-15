{{-- ====== SUBSCRIBER FEATURES SHOWCASE DOCK (HOMEPAGE ONLY) ====== --}}
@if(!auth()->check() || !auth()->user()->hasFullAccess())
@once
<style id="sf-dock-styles">
    /* ======================================================
       SUBSCRIBER FEATURES DOCK (SOLID DESIGN SYSTEM)
       Desktop: horizontal bottom-center pill
       Mobile (<= 768px): vertical rail on the left side
       ====================================================== */
    .sf-dock-shell {
        position: fixed;
        bottom: 22px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 9400;
        display: inline-flex;
        flex-direction: row;
        align-items: center;
        gap: 6px;
        padding: 6px 8px;
        background: #161925;
        border: 1px solid #2d3348;
        border-radius: 999px;
        box-shadow: 0 14px 36px rgba(15, 23, 42, 0.34), 0 2px 8px rgba(15, 23, 42, 0.18);
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        transition: opacity 0.2s ease, transform 0.2s ease, visibility 0.2s ease;
        max-width: calc(100vw - 24px);
    }

    .sf-dock-shell.is-collapsed {
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transform: translateX(-50%) translateY(14px);
    }

    body.search-history-open .sf-dock-shell,
    body.search-history-open .sf-dock-reopen,
    body.search-history-open .sf-mobile-radial-backdrop,
    body.search-history-open .sf-spotlight-backdrop {
        opacity: 0 !important;
        visibility: hidden !important;
        pointer-events: none !important;
    }

    .sf-dock-mobile-crown {
        display: none;
        width: 28px;
        height: 22px;
        align-items: center;
        justify-content: center;
        color: #10b981;
        font-size: 12px;
        flex-shrink: 0;
    }

    .sf-dock-items {
        display: flex;
        flex-direction: row;
        align-items: center;
        gap: 6px;
    }

    .sf-dock-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 13px 7px 8px;
        border-radius: 999px;
        background: #1e2334;
        border: 1px solid #2e354d;
        color: #e2e8f0;
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
        transition: background-color 0.16s ease, border-color 0.16s ease, color 0.16s ease, transform 0.16s ease;
    }

    .sf-dock-btn:hover {
        background: #272e45;
        border-color: #465175;
        color: #ffffff;
        transform: translateY(-1px);
    }

    .sf-dock-btn.is-active {
        background: #0f766e;
        border-color: #14b8a6;
        color: #ffffff;
    }

    .sf-dock-icon {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        flex-shrink: 0;
        transition: background-color 0.16s ease, color 0.16s ease;
    }

    .sf-dock-btn[data-feature="bookmarks"] .sf-dock-icon {
        background: rgba(16, 185, 129, 0.18);
        color: #34d399;
    }
    .sf-dock-btn[data-feature="notes"] .sf-dock-icon {
        background: rgba(59, 130, 246, 0.18);
        color: #60a5fa;
    }
    .sf-dock-btn[data-feature="library"] .sf-dock-icon {
        background: rgba(139, 92, 246, 0.2);
        color: #c084fc;
    }
    .sf-dock-btn[data-feature="workspace"] .sf-dock-icon {
        background: rgba(20, 184, 166, 0.2);
        color: #2dd4bf;
    }
    .sf-dock-btn[data-feature="chatroom"] .sf-dock-icon {
        background: rgba(245, 158, 11, 0.18);
        color: #fbbf24;
    }
    .sf-dock-btn[data-feature="audio"] .sf-dock-icon {
        background: rgba(14, 165, 233, 0.2);
        color: #38bdf8;
    }

    .sf-dock-btn.sf-dock-support-btn .sf-dock-icon {
        background: rgba(244, 63, 94, 0.18);
        color: #fb7185;
    }

    body.feedback-modal-open .sf-dock-support-btn {
        background: #0f766e;
        border-color: #14b8a6;
        color: #ffffff;
    }

    body.feedback-modal-open .sf-dock-support-btn .sf-dock-icon {
        background: rgba(255, 255, 255, 0.2) !important;
        color: #ffffff !important;
    }

    .sf-dock-btn.is-active .sf-dock-icon {
        background: rgba(255, 255, 255, 0.2) !important;
        color: #ffffff !important;
    }

    .sf-dock-collapse {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: #22283a;
        border: 1px solid #323a52;
        color: #94a3b8;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        cursor: pointer;
        flex-shrink: 0;
        transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
    }

    .sf-dock-collapse:hover {
        background: #313952;
        color: #ffffff;
        border-color: #495476;
    }

    /* Reopen Pill (when collapsed) */
    .sf-dock-reopen {
        position: fixed;
        bottom: 22px;
        left: 50%;
        transform: translateX(-50%) translateY(10px);
        z-index: 9400;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 16px 7px 12px;
        border-radius: 999px;
        background: #161925;
        border: 1px solid #2d3348;
        color: #ffffff;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 10px 26px rgba(15, 23, 42, 0.3);
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transition: opacity 0.2s ease, transform 0.2s ease, visibility 0.2s ease, background-color 0.15s ease;
    }

    .sf-dock-reopen.is-visible {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
        transform: translateX(-50%) translateY(0);
    }

    .sf-dock-reopen:hover {
        background: #0f766e;
        border-color: #14b8a6;
    }

    .sf-dock-reopen i {
        color: #10b981;
    }

    .sf-dock-reopen-arrow,
    .sf-mobile-radial-backdrop {
        display: none;
    }

    .sf-dock-reopen-wig {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 22px;
        height: 22px;
        flex-shrink: 0;
        pointer-events: none;
        filter: drop-shadow(0 1px 2px rgba(15, 23, 42, 0.3));
        transition: transform 0.14s ease;
    }

    .sf-dock-reopen-wig .sf-wig-svg {
        width: 22px;
        height: 22px;
        overflow: visible;
    }

    .sf-wig-body {
        transform-box: fill-box;
        transform-origin: 50% 50%;
        animation: sfWigFloat 2.8s ease-in-out infinite;
    }

    .sf-wig-tail-left {
        transform-box: fill-box;
        transform-origin: 65% 5%;
        animation: sfWigTailLeft 2.8s ease-in-out infinite;
    }

    .sf-wig-tail-right {
        transform-box: fill-box;
        transform-origin: 35% 5%;
        animation: sfWigTailRight 2.8s ease-in-out infinite;
    }

    .sf-wig-curls-left {
        transform-box: fill-box;
        transform-origin: 100% 50%;
        animation: sfWigCurlsLeft 2.8s ease-in-out infinite;
    }

    .sf-wig-curls-right {
        transform-box: fill-box;
        transform-origin: 0% 50%;
        animation: sfWigCurlsRight 2.8s ease-in-out infinite;
    }

    @media (prefers-reduced-motion: reduce) {
        .sf-wig-body,
        .sf-wig-tail-left,
        .sf-wig-tail-right,
        .sf-wig-curls-left,
        .sf-wig-curls-right {
            animation: none !important;
        }
    }

    /* ======================================================
       FEATURE SPOTLIGHT PANEL (INTERACTIVE EXPLORER)
       ====================================================== */
    .sf-spotlight-backdrop {
        position: fixed;
        inset: 0;
        z-index: 9405;
        background: transparent;
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transition: opacity 0.2s ease, visibility 0.2s ease;
    }

    .sf-spotlight-backdrop.is-open {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
    }

    .sf-spotlight-card {
        position: fixed;
        bottom: 84px;
        left: 50%;
        transform: translateX(-50%) translateY(12px) scale(0.98);
        z-index: 9410;
        width: min(660px, calc(100vw - 32px));
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.26);
        overflow: hidden;
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transition: opacity 0.22s ease, transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), visibility 0.22s ease;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        color: #0f172a;
        text-align: left;
    }

    .sf-spotlight-backdrop.is-open .sf-spotlight-card {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
        transform: translateX(-50%) translateY(0) scale(1);
    }

    .sf-spotlight-header {
        background: #161925;
        color: #ffffff;
        padding: 15px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        border-bottom: 1px solid #2a3044;
    }

    .sf-spotlight-header-left {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 0;
    }

    .sf-spotlight-badge-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
        background: #0f766e;
        color: #ffffff;
    }

    .sf-spotlight-eyebrow {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #34d399;
        line-height: 1.2;
    }

    .sf-spotlight-heading-title {
        font-size: 15.5px;
        font-weight: 800;
        color: #ffffff;
        line-height: 1.25;
        margin-top: 2px;
    }

    .sf-spotlight-close {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: #23283b;
        border: 1px solid #353d58;
        color: #cbd5e1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        cursor: pointer;
        flex-shrink: 0;
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .sf-spotlight-close:hover {
        background: #dc2626;
        border-color: #dc2626;
        color: #ffffff;
    }

    .sf-spotlight-tabs {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 6px;
        padding: 10px 16px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }

    .sf-spotlight-tab {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 7px 6px;
        border-radius: 9px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        color: #475569;
        font-size: 11.5px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }

    .sf-spotlight-tab:hover {
        border-color: #cbd5e1;
        color: #0f172a;
    }

    .sf-spotlight-tab.is-active {
        background: #0f766e;
        border-color: #0f766e;
        color: #ffffff;
    }

    .sf-spotlight-body {
        padding: 18px 20px 16px;
    }

    .sf-spotlight-headline {
        font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.3;
        margin-bottom: 7px;
    }

    .sf-spotlight-desc {
        font-size: 13.5px;
        color: #475569;
        line-height: 1.55;
        margin-bottom: 14px;
    }

    .sf-spotlight-benefits {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 9px;
    }

    .sf-spotlight-benefits li {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-size: 13px;
        color: #1e293b;
        line-height: 1.45;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 9px 12px;
    }

    .sf-spotlight-benefits li i {
        color: #0f766e;
        font-size: 13px;
        margin-top: 2px;
        flex-shrink: 0;
    }

    .sf-spotlight-footer {
        padding: 13px 20px 16px;
        border-top: 1px solid #e2e8f0;
        background: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
    }

    .sf-spotlight-nav {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .sf-spotlight-nav-btn {
        padding: 8px 12px;
        border-radius: 9px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }

    .sf-spotlight-nav-btn:hover {
        background: #161925;
        border-color: #161925;
        color: #ffffff;
    }

    .sf-spotlight-cta {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 18px;
        border-radius: 10px;
        background: #0f766e;
        border: 1px solid #0d645d;
        color: #ffffff !important;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none !important;
        transition: background-color 0.15s ease, transform 0.15s ease;
    }

    .sf-spotlight-cta:hover {
        background: #0d645d;
        transform: translateY(-1px);
    }

    @media (max-width: 1240px) and (min-width: 769px) {
        .sf-dock-btn {
            padding: 6px 10px 6px 6px;
            gap: 6px;
            font-size: 12px;
        }
    }

    @keyframes sfMobilePulse {
        0% {
            transform: scale(1);
            opacity: 0.55;
        }
        75%, 100% {
            transform: scale(1.38);
            opacity: 0;
        }
    }

    @keyframes sfWigFloat {
        0%, 100% { transform: translateY(1.5px) rotate(-3.5deg); }
        50%      { transform: translateY(-2.5px) rotate(3.5deg); }
    }

    @keyframes sfWigTailLeft {
        0%, 100% { transform: rotate(7deg); }
        50%      { transform: rotate(-9deg); }
    }

    @keyframes sfWigTailRight {
        0%, 100% { transform: rotate(-7deg); }
        50%      { transform: rotate(9deg); }
    }

    @keyframes sfWigCurlsLeft {
        0%, 100% { transform: rotate(2deg); }
        50%      { transform: rotate(-3deg); }
    }

    @keyframes sfWigCurlsRight {
        0%, 100% { transform: rotate(-2deg); }
        50%      { transform: rotate(3deg); }
    }

    /* ======================================================
       MOBILE VIEW (<= 768px): BOTTOM-LEFT RADIAL MENU
       ====================================================== */
    @media (max-width: 768px) {
        .sf-mobile-radial-backdrop {
            display: block;
            position: fixed;
            inset: 0;
            z-index: 9395;
            background: rgba(15, 23, 42, 0.48);
            backdrop-filter: blur(3px);
            -webkit-backdrop-filter: blur(3px);
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity 0.22s ease, visibility 0.22s ease;
        }

        .sf-mobile-radial-backdrop.is-open {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }

        .sf-dock-shell {
            left: 44px;
            bottom: 104px;
            right: auto;
            top: auto;
            width: 0;
            height: 0;
            padding: 0;
            border: none;
            border-radius: 0;
            background: transparent;
            box-shadow: none;
            transform: none;
            max-width: none;
            overflow: visible;
            z-index: 9400;
        }

        .sf-dock-shell.is-collapsed {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transform: none;
        }

        .sf-dock-mobile-crown {
            display: none;
        }

        .sf-dock-items {
            position: relative;
            width: 0;
            height: 0;
            display: block;
        }

        .sf-dock-btn {
            position: absolute;
            left: -23px;
            top: -23px;
            width: 46px;
            height: 46px;
            min-height: 46px;
            padding: 0;
            border-radius: 50%;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 0;
            background: #161925;
            border: 1.5px solid #334155;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.42);
            opacity: 1;
            transform: translate(var(--rx, 0px), var(--ry, 0px)) scale(1);
            transition: transform 0.34s cubic-bezier(0.34, 1.56, 0.64, 1) var(--rdelay, 0ms),
                        opacity 0.22s ease var(--rdelay, 0ms),
                        background-color 0.15s ease,
                        border-color 0.15s ease;
        }

        .sf-dock-shell.is-collapsed .sf-dock-btn {
            opacity: 0;
            transform: translate(0px, 0px) scale(0.3);
            pointer-events: none;
            transition-delay: 0ms;
        }

        .sf-dock-btn:hover {
            transform: translate(var(--rx, 0px), var(--ry, 0px)) scale(1.06);
        }

        /* Inner radial arc (R = 114px, 3 items up & right from bottom-left hub) */
        .sf-dock-btn[data-feature="bookmarks"] {
            --rx: 20px;
            --ry: -112px;
            --rdelay: 0ms;
            border-color: rgba(52, 211, 153, 0.55);
        }

        .sf-dock-btn[data-feature="notes"] {
            --rx: 81px;
            --ry: -81px;
            --rdelay: 30ms;
            border-color: rgba(96, 165, 250, 0.55);
        }

        .sf-dock-btn[data-feature="library"] {
            --rx: 112px;
            --ry: -20px;
            --rdelay: 60ms;
            border-color: rgba(192, 132, 252, 0.55);
        }

        /* Outer radial arc (R = 198px, 4 items up & right from bottom-left hub) */
        .sf-dock-btn[data-feature="workspace"] {
            --rx: 28px;
            --ry: -196px;
            --rdelay: 90ms;
            border-color: rgba(45, 212, 191, 0.55);
        }

        .sf-dock-btn[data-feature="chatroom"] {
            --rx: 111px;
            --ry: -164px;
            --rdelay: 120ms;
            border-color: rgba(251, 191, 36, 0.55);
        }

        .sf-dock-btn[data-feature="audio"] {
            --rx: 171px;
            --ry: -99px;
            --rdelay: 150ms;
            border-color: rgba(56, 189, 248, 0.55);
        }

        .sf-dock-btn.sf-dock-support-btn {
            --rx: 198px;
            --ry: -14px;
            --rdelay: 180ms;
            border-color: rgba(251, 113, 133, 0.55);
        }

        .sf-dock-icon {
            width: 30px;
            height: 30px;
            font-size: 14px;
        }

        .sf-dock-label {
            display: block !important;
            position: absolute;
            top: calc(100% + 3px);
            left: 50%;
            transform: translateX(-50%);
            background: #161925;
            border: 1px solid #2d3348;
            color: #f8fafc;
            font-size: 9.5px;
            font-weight: 700;
            line-height: 1.1;
            padding: 2px 7px;
            border-radius: 999px;
            white-space: nowrap;
            box-shadow: 0 4px 10px rgba(15, 23, 42, 0.36);
            pointer-events: none;
        }

        .sf-dock-collapse {
            position: absolute;
            left: -26px;
            top: -26px;
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background: #161925;
            border: 2px solid #14b8a6;
            color: #ffffff;
            font-size: 18px;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.45);
            transform: scale(1) rotate(0deg);
            transition: transform 0.24s cubic-bezier(0.34, 1.56, 0.64, 1), background-color 0.15s ease;
        }

        .sf-dock-shell.is-collapsed .sf-dock-collapse {
            transform: scale(0.5) rotate(-90deg);
        }

        .sf-dock-reopen {
            left: 16px;
            bottom: 76px;
            right: auto;
            top: auto;
            width: 56px;
            height: 56px;
            padding: 0;
            transform: scale(0.85);
            border-radius: 50%;
            background: linear-gradient(135deg, #0f766e 0%, #10b981 100%);
            border: 2px solid rgba(255, 255, 255, 0.32);
            color: #ffffff;
            box-shadow: 0 10px 28px rgba(15, 118, 110, 0.48), 0 3px 10px rgba(15, 23, 42, 0.28);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0;
            writing-mode: horizontal-tb;
        }

        .sf-dock-reopen.is-visible {
            transform: scale(1);
        }

        .sf-dock-reopen.is-visible::before {
            content: '';
            position: absolute;
            inset: -4px;
            border-radius: 50%;
            border: 2px solid rgba(16, 185, 129, 0.72);
            pointer-events: none;
            animation: sfMobilePulse 2.1s ease-out infinite;
        }

        .sf-dock-reopen:hover {
            background: linear-gradient(135deg, #0d645d 0%, #059669 100%);
            border-color: rgba(255, 255, 255, 0.45);
        }

        .sf-dock-reopen-text,
        .sf-dock-reopen-arrow {
            display: none;
        }

        .sf-dock-reopen-wig {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            pointer-events: none;
            filter: drop-shadow(0 2px 3px rgba(15, 23, 42, 0.28));
            transition: transform 0.14s ease;
        }

        .sf-dock-reopen:active .sf-dock-reopen-wig {
            transform: scale(0.92);
        }

        .sf-dock-reopen-wig .sf-wig-svg {
            width: 36px;
            height: 36px;
            overflow: visible;
        }

        @media (prefers-reduced-motion: reduce) {
            .sf-dock-reopen.is-visible::before {
                animation: none;
                display: none;
            }
        }

        .sf-spotlight-backdrop {
            background: rgba(15, 23, 42, 0.62);
        }

        .sf-spotlight-card {
            left: 50%;
            top: 50%;
            bottom: auto;
            width: calc(100vw - 24px);
            max-width: 420px;
            max-height: 86vh;
            overflow-y: auto;
            transform: translate(-50%, -46%) scale(0.97);
        }

        .sf-spotlight-backdrop.is-open .sf-spotlight-card {
            transform: translate(-50%, -50%) scale(1);
        }

        .sf-spotlight-tabs {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            padding: 10px 14px;
        }

        .sf-spotlight-tab {
            flex: 1 1 30%;
        }

        .sf-spotlight-body {
            padding: 16px;
        }

        .sf-spotlight-footer {
            padding: 12px 16px 14px;
            flex-direction: column;
            align-items: stretch;
        }

        .sf-spotlight-nav {
            justify-content: space-between;
        }

        .sf-spotlight-cta {
            justify-content: center;
            width: 100%;
        }
    }

    @media (max-width: 360px) {
        .sf-dock-btn[data-feature="bookmarks"] { --rx: 17px; --ry: -98px; }
        .sf-dock-btn[data-feature="notes"] { --rx: 71px; --ry: -71px; }
        .sf-dock-btn[data-feature="library"] { --rx: 98px; --ry: -17px; }
        .sf-dock-btn[data-feature="workspace"] { --rx: 24px; --ry: -174px; }
        .sf-dock-btn[data-feature="chatroom"] { --rx: 98px; --ry: -146px; }
        .sf-dock-btn[data-feature="audio"] { --rx: 152px; --ry: -88px; }
        .sf-dock-btn.sf-dock-support-btn { --rx: 176px; --ry: -12px; }
    }
</style>

<!-- Mobile Radial Overlay Backdrop -->
<div class="sf-mobile-radial-backdrop" id="sfRadialBackdrop" aria-hidden="true"></div>

<!-- Interactive Feature Dock -->
<aside class="sf-dock-shell is-collapsed" id="sfDockShell" aria-label="Subscriber features preview">
    <div class="sf-dock-mobile-crown" title="Available when you subscribe" aria-hidden="true">
        <i class="fa-solid fa-crown"></i>
    </div>

    <div class="sf-dock-items" role="tablist" aria-label="Subscriber features">
        <button type="button" class="sf-dock-btn" data-feature="bookmarks" aria-expanded="false" aria-label="Bookmarks" title="Bookmarks — Save statutes &amp; cases">
            <span class="sf-dock-icon"><i class="fa-solid fa-bookmark"></i></span>
            <span class="sf-dock-label">Bookmarks</span>
        </button>
        <button type="button" class="sf-dock-btn" data-feature="notes" aria-expanded="false" aria-label="Notes" title="Notes — Annotate &amp; export">
            <span class="sf-dock-icon"><i class="fa-solid fa-pen-to-square"></i></span>
            <span class="sf-dock-label">Notes</span>
        </button>
        <button type="button" class="sf-dock-btn" data-feature="library" aria-expanded="false" aria-label="Library" title="Library — Curated legal PDFs">
            <span class="sf-dock-icon"><i class="fa-solid fa-book-open"></i></span>
            <span class="sf-dock-label">Library</span>
        </button>
        <button type="button" class="sf-dock-btn" data-feature="workspace" aria-expanded="false" aria-label="Workspace" title="Workspace — Unified legal tools">
            <span class="sf-dock-icon"><i class="fa-solid fa-table-columns"></i></span>
            <span class="sf-dock-label">Workspace</span>
        </button>
        <button type="button" class="sf-dock-btn" data-feature="chatroom" aria-expanded="false" aria-label="Chatroom" title="Chatroom — Live legal discussions">
            <span class="sf-dock-icon"><i class="fa-solid fa-comments"></i></span>
            <span class="sf-dock-label">Chatroom</span>
        </button>
        <button type="button" class="sf-dock-btn" data-feature="audio" aria-expanded="false" aria-label="Audio" title="Audio — Hands-free legal reader">
            <span class="sf-dock-icon"><i class="fa-solid fa-volume-high"></i></span>
            <span class="sf-dock-label">Audio</span>
        </button>
        <button type="button" class="sf-dock-btn sf-dock-support-btn" id="sfDockSupportBtn" aria-haspopup="dialog" aria-label="Support" title="Support — Contact our team or send feedback">
            <span class="sf-dock-icon"><i class="fa-solid fa-headset"></i></span>
            <span class="sf-dock-label">Support</span>
        </button>
    </div>

    <button type="button" class="sf-dock-collapse" id="sfDockCollapseBtn" title="Hide subscriber features bar" aria-label="Hide subscriber features bar">
        <i class="fa-solid fa-xmark"></i>
    </button>
</aside>

<!-- Slim Reopen Pill / Mobile Bottom-Left Trigger -->
<button type="button" class="sf-dock-reopen is-visible" id="sfDockReopenBtn" aria-label="Explore Subscriber Features" title="Explore Bookmarks, Notes, Library, Workspace, Chatroom, Audio &amp; Support">
    <span class="sf-dock-reopen-wig" aria-hidden="true">
        <svg class="sf-wig-svg" viewBox="8 8 116 122" fill="none" xmlns="http://www.w3.org/2000/svg">
            <g class="sf-wig-body">
                <!-- Twin Hanging Braided Queues -->
                <g class="sf-wig-tail-left">
                    <path d="M44 86 C40 100, 38 112, 41 122 C44 126, 51 124, 51 117 C51 107, 50 96, 51 86 Z" fill="#e2e8f0" stroke="#161925" stroke-width="3.2" stroke-linejoin="round"/>
                    <path d="M41 100 H50 M40 109 H50" stroke="#64748b" stroke-width="2.4" stroke-linecap="round"/>
                    <rect x="40.5" y="115.5" width="10" height="4.5" rx="2" fill="#facc15" stroke="#161925" stroke-width="1.6"/>
                </g>
                <g class="sf-wig-tail-right">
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
                <g class="sf-wig-curls-left">
                    <rect x="17" y="42" width="25" height="12" rx="6" fill="#f1f5f9" stroke="#161925" stroke-width="3.1"/>
                    <rect x="13" y="55" width="29" height="12" rx="6" fill="#ffffff" stroke="#161925" stroke-width="3.1"/>
                    <rect x="15" y="68" width="28" height="12" rx="6" fill="#f1f5f9" stroke="#161925" stroke-width="3.1"/>
                    <rect x="20" y="81" width="25" height="12" rx="6" fill="#ffffff" stroke="#161925" stroke-width="3.1"/>
                </g>

                <!-- Right Tiered Horizontal Curls -->
                <g class="sf-wig-curls-right">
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
    </span>
    <span class="sf-dock-reopen-text">Subscriber Features</span>
    <i class="fa-solid fa-chevron-right sf-dock-reopen-arrow" aria-hidden="true"></i>
</button>

<!-- Interactive Feature Benefits Spotlight Panel -->
<div class="sf-spotlight-backdrop" id="sfSpotlightBackdrop" aria-hidden="true">
    <div class="sf-spotlight-card" id="sfSpotlightCard" role="dialog" aria-modal="true" aria-labelledby="sfSpotlightTitle">
        <div class="sf-spotlight-header">
            <div class="sf-spotlight-header-left">
                <span class="sf-spotlight-badge-icon" id="sfSpotlightIcon"><i class="fa-solid fa-bookmark"></i></span>
                <div>
                    <div class="sf-spotlight-eyebrow" id="sfSpotlightEyebrow">Subscriber Feature &middot; 1 of 6</div>
                    <div class="sf-spotlight-heading-title" id="sfSpotlightTitle">Bookmarks</div>
                </div>
            </div>
            <button type="button" class="sf-spotlight-close" id="sfSpotlightCloseBtn" aria-label="Close feature details">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="sf-spotlight-tabs" role="tablist" aria-label="Switch subscriber feature">
            <button type="button" class="sf-spotlight-tab" data-tab="bookmarks"><i class="fa-solid fa-bookmark"></i> Bookmarks</button>
            <button type="button" class="sf-spotlight-tab" data-tab="notes"><i class="fa-solid fa-pen-to-square"></i> Notes</button>
            <button type="button" class="sf-spotlight-tab" data-tab="library"><i class="fa-solid fa-book-open"></i> Library</button>
            <button type="button" class="sf-spotlight-tab" data-tab="workspace"><i class="fa-solid fa-table-columns"></i> Workspace</button>
            <button type="button" class="sf-spotlight-tab" data-tab="chatroom"><i class="fa-solid fa-comments"></i> Chatroom</button>
            <button type="button" class="sf-spotlight-tab" data-tab="audio"><i class="fa-solid fa-volume-high"></i> Audio</button>
        </div>

        <div class="sf-spotlight-body">
            <h4 class="sf-spotlight-headline" id="sfSpotlightHeadline"></h4>
            <p class="sf-spotlight-desc" id="sfSpotlightDesc"></p>
            <ul class="sf-spotlight-benefits" id="sfSpotlightBenefits"></ul>
        </div>

        <div class="sf-spotlight-footer">
            <div class="sf-spotlight-nav">
                <button type="button" class="sf-spotlight-nav-btn" id="sfSpotlightPrevBtn">
                    <i class="fa-solid fa-arrow-left"></i> Prev
                </button>
                <button type="button" class="sf-spotlight-nav-btn" id="sfSpotlightNextBtn">
                    <span id="sfSpotlightNextLabel">Next</span> <i class="fa-solid fa-arrow-right"></i>
                </button>
            </div>
            <a href="/subscription" class="sf-spotlight-cta">
                <i class="fa-solid fa-crown"></i> Subscribe &amp; Unlock All 6
            </a>
        </div>
    </div>
</div>

<script>
(function () {
    const STORAGE_KEY_DESKTOP = 'lf_sf_dock_collapsed_desktop_v2';
    const STORAGE_KEY_MOBILE = 'lf_sf_dock_collapsed_mobile_v3';
    const mobileQuery = window.matchMedia('(max-width: 768px)');
    const order = ['bookmarks', 'notes', 'library', 'workspace', 'chatroom', 'audio'];

    const features = {
        bookmarks: {
            title: 'Bookmarks',
            icon: 'fa-solid fa-bookmark',
            accent: '#10b981',
            headline: 'Save Key Statutes, Articles & Case Laws Instantly',
            desc: 'Keep every critical section of the 1992 Constitution, Acts of Parliament, and court judgments one click away while researching.',
            benefits: [
                'One-click bookmarking across Constitutions, Legislation & Case Laws',
                'Jump straight back to exact sections and legal citations anytime',
                'Synced personal reference list accessible across desktop & mobile'
            ]
        },
        notes: {
            title: 'Notes',
            icon: 'fa-solid fa-pen-to-square',
            accent: '#2563eb',
            headline: 'Write Personal Legal Notes & Case Annotations',
            desc: 'Draft legal opinions, case briefs, and research takeaways directly alongside the laws you read, then export them in seconds.',
            benefits: [
                'Attach structured notes directly to specific statutes and judgments',
                'Export individual or all notes to PDF and Microsoft Word',
                'Collaborate with team members through shared note comments'
            ]
        },
        library: {
            title: 'Library',
            icon: 'fa-solid fa-book-open',
            accent: '#7c3aed',
            headline: 'Unlock the Curated Legal PDF Library',
            desc: 'Browse an expanding collection of legal reference texts, practice guides, and curated PDF publications right inside your account.',
            benefits: [
                'Read curated legal PDFs directly in the built-in viewer',
                'Filter publications by legal category for faster discovery',
                'Download approved reference materials for offline reading'
            ]
        },
        workspace: {
            title: 'Workspace',
            icon: 'fa-solid fa-table-columns',
            accent: '#0f766e',
            headline: 'Your Unified Cloud Legal Research Workspace',
            desc: 'Bring bookmarks, notes, search history, split-view comparison, and hands-free audio reading together in one dashboard.',
            benefits: [
                'Compare legal provisions side-by-side with Split View & Expanded View',
                'Pin and revisit past queries with Search History tracking',
                'Manage multi-user team seats and shared research in one place'
            ]
        },
        chatroom: {
            title: 'Chatroom',
            icon: 'fa-solid fa-comments',
            accent: '#d97706',
            headline: 'Join Live Legal Discussions & Peer Chatrooms',
            desc: 'Connect with Ghanaian lawyers, researchers, and law students in dedicated legal chatrooms to debate cases, share insights, and ask questions in real time.',
            benefits: [
                'Participate in topic-focused legal discussions with peers and practitioners',
                'Access exclusive premium chatrooms and specialist legal groups',
                'Exchange case citations, study tips, and practical guidance live'
            ]
        },
        audio: {
            title: 'Audio',
            icon: 'fa-solid fa-volume-high',
            accent: '#0284c7',
            headline: 'Listen Hands-Free with the Built-In Audio Reader',
            desc: 'Turn Constitutions, Acts of Parliament, and case judgments into spoken audio so you can study, review, and research effortlessly on the go.',
            benefits: [
                'Hands-free audio playback across Ghanaian Constitutions, statutes & case laws',
                'Control playback anytime with play, pause, stop, and the floating audio dock',
                'Listen while commuting, revising for exams, or drafting legal notes'
            ]
        }
    };

    const dockShell = document.getElementById('sfDockShell');
    const collapseBtn = document.getElementById('sfDockCollapseBtn');
    const reopenBtn = document.getElementById('sfDockReopenBtn');
    const radialBackdrop = document.getElementById('sfRadialBackdrop');
    const backdrop = document.getElementById('sfSpotlightBackdrop');
    const card = document.getElementById('sfSpotlightCard');
    const closeBtn = document.getElementById('sfSpotlightCloseBtn');
    const prevBtn = document.getElementById('sfSpotlightPrevBtn');
    const nextBtn = document.getElementById('sfSpotlightNextBtn');
    const dockBtns = Array.from(document.querySelectorAll('.sf-dock-btn[data-feature]'));
    const supportBtn = document.getElementById('sfDockSupportBtn');
    const tabBtns = Array.from(document.querySelectorAll('.sf-spotlight-tab'));

    if (!dockShell || !backdrop || !card) return;

    let activeKey = null;

    function renderFeature(key) {
        const data = features[key];
        if (!data) return;
        const idx = order.indexOf(key);
        const nextKey = order[(idx + 1) % order.length];

        document.getElementById('sfSpotlightIcon').innerHTML = `<i class="${data.icon}"></i>`;
        document.getElementById('sfSpotlightIcon').style.background = data.accent;
        document.getElementById('sfSpotlightEyebrow').textContent = `Subscriber Feature · ${idx + 1} of ${order.length}`;
        document.getElementById('sfSpotlightTitle').textContent = data.title;
        document.getElementById('sfSpotlightHeadline').textContent = data.headline;
        document.getElementById('sfSpotlightDesc').textContent = data.desc;
        document.getElementById('sfSpotlightNextLabel').textContent = `Next: ${features[nextKey].title}`;

        const list = document.getElementById('sfSpotlightBenefits');
        list.innerHTML = '';
        data.benefits.forEach(text => {
            const li = document.createElement('li');
            li.innerHTML = `<i class="fa-solid fa-circle-check"></i><span></span>`;
            li.querySelector('span').textContent = text;
            list.appendChild(li);
        });

        dockBtns.forEach(b => {
            const match = b.getAttribute('data-feature') === key;
            b.classList.toggle('is-active', match);
            b.setAttribute('aria-expanded', match ? 'true' : 'false');
        });
        tabBtns.forEach(t => {
            t.classList.toggle('is-active', t.getAttribute('data-tab') === key);
        });
    }

    function openFeature(key) {
        if (activeKey === key && backdrop.classList.contains('is-open')) {
            closeSpotlight();
            return;
        }
        activeKey = key;
        renderFeature(key);
        backdrop.classList.add('is-open');
        backdrop.setAttribute('aria-hidden', 'false');
    }

    function closeSpotlight() {
        activeKey = null;
        backdrop.classList.remove('is-open');
        backdrop.setAttribute('aria-hidden', 'true');
        dockBtns.forEach(b => {
            b.classList.remove('is-active');
            b.setAttribute('aria-expanded', 'false');
        });
    }

    function setCollapsed(collapsed, persist = true) {
        dockShell.classList.toggle('is-collapsed', collapsed);
        reopenBtn.classList.toggle('is-visible', collapsed);
        if (radialBackdrop) {
            radialBackdrop.classList.toggle('is-open', !collapsed && mobileQuery.matches);
        }
        if (collapsed) closeSpotlight();
        if (persist && !mobileQuery.matches) {
            try {
                sessionStorage.setItem(STORAGE_KEY_DESKTOP, collapsed ? '1' : '0');
            } catch (e) {}
        }
    }

    function applyResponsiveDefaultState() {
        try {
            if (mobileQuery.matches) {
                // On mobile, start collapsed as the prominent right-side trigger
                setCollapsed(true, false);
            } else {
                // On desktop, start collapsed by default unless explicitly expanded by user
                const saved = sessionStorage.getItem(STORAGE_KEY_DESKTOP);
                setCollapsed(saved !== '0', false);
            }
        } catch (e) {
            setCollapsed(true, false);
        }
    }

    dockBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            const featureKey = this.getAttribute('data-feature');
            if (mobileQuery.matches) {
                setCollapsed(true, false);
            }
            openFeature(featureKey);
        });
    });

    if (supportBtn) {
        supportBtn.addEventListener('click', function () {
            if (mobileQuery.matches) {
                setCollapsed(true, false);
            }
            closeSpotlight();
            if (typeof window.openFeedbackModal === 'function') {
                window.openFeedbackModal();
            } else {
                const fallbackTrigger = document.getElementById('feedback-trigger-btn');
                if (fallbackTrigger) fallbackTrigger.click();
            }
        });
    }

    tabBtns.forEach(tab => {
        tab.addEventListener('click', function () {
            const key = this.getAttribute('data-tab');
            activeKey = key;
            renderFeature(key);
        });
    });

    prevBtn.addEventListener('click', function () {
        const idx = order.indexOf(activeKey || 'bookmarks');
        const prevKey = order[(idx - 1 + order.length) % order.length];
        activeKey = prevKey;
        renderFeature(prevKey);
    });

    nextBtn.addEventListener('click', function () {
        const idx = order.indexOf(activeKey || 'bookmarks');
        const nextKey = order[(idx + 1) % order.length];
        activeKey = nextKey;
        renderFeature(nextKey);
    });

    closeBtn.addEventListener('click', closeSpotlight);
    backdrop.addEventListener('click', function (e) {
        if (!card.contains(e.target)) {
            closeSpotlight();
        }
    });

    if (radialBackdrop) {
        radialBackdrop.addEventListener('click', () => setCollapsed(true, false));
    }

    collapseBtn.addEventListener('click', () => setCollapsed(true, true));
    reopenBtn.addEventListener('click', () => setCollapsed(false, true));

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            if (backdrop.classList.contains('is-open')) {
                closeSpotlight();
            } else if (mobileQuery.matches && !dockShell.classList.contains('is-collapsed')) {
                setCollapsed(true, false);
            }
        }
    });

    applyResponsiveDefaultState();
    if (typeof mobileQuery.addEventListener === 'function') {
        mobileQuery.addEventListener('change', applyResponsiveDefaultState);
    } else if (typeof mobileQuery.addListener === 'function') {
        mobileQuery.addListener(applyResponsiveDefaultState);
    }
})();
</script>
@endonce
@endif
