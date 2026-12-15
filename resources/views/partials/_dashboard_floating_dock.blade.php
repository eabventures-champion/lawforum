@auth
@once
@php
    $dockUser = auth()->user();
    $dockCanAccess = $dockUser && (!method_exists($dockUser, 'hasFullAccess') || $dockUser->hasFullAccess());

    $isDockHome = request()->is('home') && !request()->has('view');
    $isDockNotes = request()->is('accounts/notes*') || request()->is('notes*');
    $isDockBookmarks = request()->is('accounts/bookmarks*') || request()->is('bookmarks*');
    $isDockProfile = request()->is('accounts/profile*');
@endphp

<style>
    /* Move Report Concern trigger into the floating horizontal dock on desktop dashboard pages */
    @media (min-width: 992px) {
        #lfReportConcernDock,
        #lfReportConcernRestoreTab,
        #lfReportConcernModal .lf-rc-hide-btn {
            display: none !important;
        }
    }

    /* Ensure scrolled dashboard content clears the bottom floating dock */
    .dashboard-content {
        padding-bottom: 96px !important;
    }

    .lf-dash-dock {
        position: fixed;
        bottom: 14px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 180;
        width: auto;
        max-width: calc(100vw - 24px);
        transition: left 0.3s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.25s ease, transform 0.25s ease;
    }

    @media (min-width: 992px) {
        .lf-dash-dock {
            left: calc(50% + 130px);
        }

        .lf-dash-dock.sidebar-is-collapsed {
            left: calc(50% + 36px);
        }
    }

    .lf-dash-dock-inner {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 7px 10px;
        border-radius: 20px;
        background: linear-gradient(135deg, rgba(22, 25, 37, 0.96) 0%, rgba(15, 29, 36, 0.96) 100%);
        border: 1px solid rgba(255, 255, 255, 0.12);
        box-shadow:
            0 16px 36px -8px rgba(15, 23, 42, 0.45),
            0 4px 12px rgba(15, 23, 42, 0.25),
            inset 0 1px 0 rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
    }

    html[data-theme="dark"] .lf-dash-dock-inner {
        border-color: rgba(148, 163, 184, 0.22);
        box-shadow:
            0 18px 40px -8px rgba(0, 0, 0, 0.65),
            0 4px 14px rgba(0, 0, 0, 0.4),
            inset 0 1px 0 rgba(255, 255, 255, 0.1);
    }

    .lf-dash-dock-item {
        position: relative;
        display: inline-flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 4px;
        min-width: 68px;
        padding: 8px 12px;
        border-radius: 14px;
        border: 1px solid transparent;
        background: transparent;
        color: #cbd5e1;
        text-decoration: none;
        font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        font-size: 0.72rem;
        font-weight: 600;
        line-height: 1.1;
        letter-spacing: 0.01em;
        cursor: pointer;
        white-space: nowrap;
        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        -webkit-tap-highlight-color: transparent;
    }

    .lf-dash-dock-item i {
        font-size: 1.05rem;
        line-height: 1;
        transition: transform 0.2s ease, color 0.2s ease;
    }

    .lf-dash-dock-item:hover {
        background: rgba(255, 255, 255, 0.08);
        color: #ffffff;
        text-decoration: none;
    }

    .lf-dash-dock-item:hover i {
        transform: translateY(-1px);
    }

    .lf-dash-dock-item.is-active {
        background: rgba(15, 118, 110, 0.28);
        border-color: rgba(94, 234, 212, 0.35);
        color: #5eead4;
        box-shadow: 0 4px 14px rgba(15, 118, 110, 0.22);
    }

    .lf-dash-dock-item.is-active::before {
        content: '';
        position: absolute;
        top: 3px;
        left: 50%;
        transform: translateX(-50%);
        width: 18px;
        height: 2.5px;
        border-radius: 999px;
        background: #5eead4;
    }

    .lf-dash-dock-divider {
        width: 1px;
        height: 30px;
        margin: 0 2px;
        background: rgba(255, 255, 255, 0.14);
        flex-shrink: 0;
    }

    .lf-dash-dock-report {
        background: linear-gradient(135deg, rgba(15, 118, 110, 0.28), rgba(13, 148, 136, 0.22));
        border-color: rgba(45, 212, 191, 0.35);
        color: #f0fdfa;
    }

    .lf-dash-dock-report i {
        color: #5eead4;
    }

    .lf-dash-dock-report:hover {
        background: linear-gradient(135deg, rgba(15, 118, 110, 0.45), rgba(13, 148, 136, 0.36));
        border-color: rgba(94, 234, 212, 0.55);
        color: #ffffff;
        box-shadow: 0 6px 18px rgba(20, 184, 166, 0.3);
    }

    .lf-dash-dock-report:hover i {
        color: #99f6e4;
    }

    @media (max-width: 991px) {
        .dashboard-content {
            padding-bottom: 88px !important;
        }

        .lf-dash-dock {
            left: 10px;
            right: 10px;
            bottom: max(10px, env(safe-area-inset-bottom));
            max-width: 480px;
            width: auto;
            margin: 0 auto;
            transform: none;
        }

        .lf-dash-dock-inner {
            width: 100%;
            justify-content: space-between;
            gap: 3px;
            padding: 6px;
            border-radius: 18px;
        }

        .lf-dash-dock-item {
            flex: 1 1 0;
            min-width: 0;
            padding: 7px 4px;
            border-radius: 12px;
            font-size: 0.68rem;
        }

        .lf-dash-dock-divider,
        .lf-dash-dock-report {
            display: none !important;
        }

        #lfReportConcernDock {
            right: 14px !important;
            bottom: calc(max(10px, env(safe-area-inset-bottom)) + 118px) !important;
            z-index: 185 !important;
        }

        #lfReportConcernRestoreTab {
            bottom: calc(max(10px, env(safe-area-inset-bottom)) + 122px) !important;
            z-index: 185 !important;
        }
    }

    @media (max-width: 420px) {
        .lf-dash-dock {
            left: 8px;
            right: 8px;
        }

        .lf-dash-dock-inner {
            gap: 2px;
            padding: 5px;
        }

        .lf-dash-dock-item {
            padding: 7px 2px;
            gap: 3px;
            font-size: 0.64rem;
        }

        .lf-dash-dock-item i {
            font-size: 0.95rem;
        }
    }

    body.is-embedded .lf-dash-dock,
    .lf-dash-dock.is-hidden-embed {
        display: none !important;
    }

    @media print {
        .lf-dash-dock,
        .lf-docs-modal-backdrop {
            display: none !important;
        }
    }

    /* ── Legal Library Documents Modal ── */
    .lf-docs-modal-backdrop {
        position: fixed;
        inset: 0;
        z-index: 99990;
        background: rgba(15, 23, 42, 0.62);
        backdrop-filter: blur(7px);
        -webkit-backdrop-filter: blur(7px);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
        box-sizing: border-box;
        opacity: 0;
        transition: opacity 0.2s ease;
    }

    .lf-docs-modal-backdrop.is-open {
        display: flex;
        opacity: 1;
    }

    .lf-docs-modal-card {
        width: 100%;
        max-width: 580px;
        max-height: 86vh;
        max-height: 86dvh;
        background: #ffffff;
        border: 1px solid rgba(15, 118, 110, 0.25);
        border-radius: 22px;
        box-shadow: 0 28px 68px rgba(15, 23, 42, 0.34);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        color: #0f172a;
        font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        transform: translateY(12px) scale(0.98);
        transition: transform 0.22s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .lf-docs-modal-backdrop.is-open .lf-docs-modal-card {
        transform: translateY(0) scale(1);
    }

    html[data-theme="dark"] .lf-docs-modal-card {
        background: #0f172a;
        border-color: rgba(45, 212, 191, 0.25);
        color: #f8fafc;
        box-shadow: 0 30px 76px rgba(0, 0, 0, 0.72);
    }

    .lf-docs-modal-header {
        padding: 16px 18px;
        background: linear-gradient(135deg, #0d3b38 0%, #0f524c 52%, #115e59 100%);
        border-bottom: 1px solid rgba(255, 255, 255, 0.14);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-shrink: 0;
        color: #ffffff;
    }

    .lf-docs-header-title-wrap {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .lf-docs-header-logo {
        width: 44px;
        height: 44px;
        border-radius: 13px;
        background: rgba(255, 255, 255, 0.94);
        border: 1px solid rgba(255, 255, 255, 0.55);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .lf-docs-header-text {
        min-width: 0;
    }

    .lf-docs-header-eyebrow {
        display: block;
        font-size: 0.64rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #5eead4;
        margin-bottom: 2px;
    }

    .lf-docs-header-text h3 {
        margin: 0;
        font-size: 1.04rem;
        font-weight: 800;
        line-height: 1.2;
        color: #ffffff;
    }

    .lf-docs-header-text p {
        margin: 2px 0 0;
        font-size: 0.74rem;
        color: rgba(226, 232, 240, 0.88);
        line-height: 1.3;
    }

    .lf-docs-close-btn {
        width: 34px;
        height: 34px;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.24);
        background: rgba(255, 255, 255, 0.14);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        flex-shrink: 0;
        transition: background-color 0.15s ease, transform 0.15s ease;
    }

    .lf-docs-close-btn:hover {
        background: rgba(255, 255, 255, 0.26);
        transform: rotate(90deg);
    }

    .lf-docs-search-bar {
        padding: 12px 16px;
        background: #ffffff;
        border-bottom: 1px solid #e2e8f0;
        flex-shrink: 0;
    }

    html[data-theme="dark"] .lf-docs-search-bar {
        background: #0f172a;
        border-bottom-color: rgba(148, 163, 184, 0.16);
    }

    .lf-docs-search-input-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }

    .lf-docs-search-input-wrap > i {
        position: absolute;
        left: 13px;
        color: #64748b;
        font-size: 0.85rem;
        pointer-events: none;
    }

    .lf-docs-search-input {
        width: 100%;
        padding: 9px 36px 9px 36px;
        border-radius: 12px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        color: #0f172a;
        font-size: 0.84rem;
        font-family: inherit;
        outline: none;
        transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
    }

    .lf-docs-search-input:focus {
        border-color: #0f766e;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.12);
    }

    html[data-theme="dark"] .lf-docs-search-input {
        background: #1e293b;
        border-color: rgba(148, 163, 184, 0.24);
        color: #f8fafc;
    }

    html[data-theme="dark"] .lf-docs-search-input:focus {
        border-color: #14b8a6;
        background: #161d31;
        box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.2);
    }

    .lf-docs-search-clear {
        position: absolute;
        right: 9px;
        width: 22px;
        height: 22px;
        border-radius: 999px;
        border: none;
        background: #e2e8f0;
        color: #475569;
        display: none;
        align-items: center;
        justify-content: center;
        font-size: 0.72rem;
        cursor: pointer;
        padding: 0;
    }

    .lf-docs-search-clear.is-visible {
        display: inline-flex;
    }

    html[data-theme="dark"] .lf-docs-search-clear {
        background: rgba(148, 163, 184, 0.22);
        color: #e2e8f0;
    }

    .lf-docs-modal-body {
        padding: 14px 16px 16px;
        background: #f1f5f9;
        overflow-y: auto;
        -webkit-overflow-scrolling: touch;
        display: flex;
        flex-direction: column;
        gap: 10px;
        flex: 1 1 auto;
        min-height: 0;
    }

    html[data-theme="dark"] .lf-docs-modal-body {
        background: #0b1120;
    }

    .lf-docs-section {
        flex-shrink: 0;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        background: #ffffff;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        transition: border-color 0.18s ease, box-shadow 0.18s ease;
    }

    .lf-docs-section.is-expanded {
        border-color: rgba(15, 118, 110, 0.42);
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
    }

    .lf-docs-section.is-cat-cases {
        background: linear-gradient(135deg, rgba(15, 118, 110, 0.06) 0%, #ffffff 65%);
        border-color: rgba(15, 118, 110, 0.3);
    }

    html[data-theme="dark"] .lf-docs-section {
        background: #161d31;
        border-color: rgba(148, 163, 184, 0.18);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
    }

    html[data-theme="dark"] .lf-docs-section.is-expanded {
        border-color: rgba(45, 212, 191, 0.45);
        box-shadow: 0 10px 28px rgba(0, 0, 0, 0.45);
    }

    html[data-theme="dark"] .lf-docs-section.is-cat-cases {
        background: linear-gradient(135deg, rgba(20, 184, 166, 0.14) 0%, #161d31 65%);
        border-color: rgba(45, 212, 191, 0.32);
    }

    .lf-docs-section-trigger {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 13px 14px;
        background: transparent;
        border: none;
        color: inherit;
        text-decoration: none;
        font-family: inherit;
        cursor: pointer;
        text-align: left;
    }

    .lf-docs-section-trigger:hover {
        background: rgba(248, 250, 252, 0.85);
        text-decoration: none;
        color: inherit;
    }

    html[data-theme="dark"] .lf-docs-section-trigger:hover {
        background: rgba(255, 255, 255, 0.03);
    }

    .lf-docs-section-left {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
        flex: 1 1 auto;
    }

    .lf-docs-section-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: rgba(15, 118, 110, 0.12);
        color: #0f766e;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
    }

    .is-cat-existing .lf-docs-section-icon {
        background: rgba(37, 99, 235, 0.12);
        color: #2563eb;
    }

    .is-cat-new .lf-docs-section-icon {
        background: rgba(124, 58, 237, 0.12);
        color: #7c3aed;
    }

    .is-cat-cases .lf-docs-section-icon {
        background: #0f766e;
        color: #ffffff;
    }

    html[data-theme="dark"] .lf-docs-section-icon {
        background: rgba(20, 184, 166, 0.16);
        color: #5eead4;
    }

    html[data-theme="dark"] .is-cat-existing .lf-docs-section-icon {
        background: rgba(59, 130, 246, 0.18);
        color: #60a5fa;
    }

    html[data-theme="dark"] .is-cat-new .lf-docs-section-icon {
        background: rgba(139, 92, 246, 0.18);
        color: #c084fc;
    }

    html[data-theme="dark"] .is-cat-cases .lf-docs-section-icon {
        background: #0d9488;
        color: #ffffff;
    }

    .lf-docs-section-meta {
        display: flex;
        flex-direction: column;
        gap: 2px;
        min-width: 0;
    }

    .lf-docs-section-title {
        font-size: 0.92rem;
        font-weight: 800;
        color: inherit;
        line-height: 1.2;
    }

    .lf-docs-section-sub {
        font-size: 0.72rem;
        font-weight: 500;
        color: #64748b;
        line-height: 1.25;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    html[data-theme="dark"] .lf-docs-section-sub {
        color: #94a3b8;
    }

    .lf-docs-section-right {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
    }

    .lf-docs-count-pill {
        font-size: 0.7rem;
        font-weight: 800;
        padding: 3px 8px;
        border-radius: 999px;
        background: #f1f5f9;
        color: #334155;
        border: 1px solid #e2e8f0;
    }

    html[data-theme="dark"] .lf-docs-count-pill {
        background: rgba(148, 163, 184, 0.14);
        border-color: rgba(148, 163, 184, 0.22);
        color: #e2e8f0;
    }

    .lf-docs-open-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 5px 10px;
        border-radius: 999px;
        background: #0f766e;
        color: #ffffff;
    }

    .lf-docs-lock-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 0.68rem;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 999px;
        background: rgba(239, 68, 68, 0.1);
        color: #dc2626;
        border: 1px solid rgba(239, 68, 68, 0.25);
    }

    html[data-theme="dark"] .lf-docs-lock-pill {
        color: #f87171;
        background: rgba(239, 68, 68, 0.16);
        border-color: rgba(248, 113, 113, 0.32);
    }

    .lf-docs-chevron {
        color: #64748b;
        font-size: 0.78rem;
        transition: transform 0.2s ease, color 0.2s ease;
    }

    .lf-docs-section.is-expanded .lf-docs-chevron {
        transform: rotate(180deg);
        color: #0f766e;
    }

    html[data-theme="dark"] .lf-docs-section.is-expanded .lf-docs-chevron {
        color: #5eead4;
    }

    .lf-docs-submenu {
        display: none;
        padding: 10px 12px 12px;
        border-top: 1px solid #f1f5f9;
        background: #f8fafc;
    }

    .lf-docs-section.is-expanded .lf-docs-submenu {
        display: block;
    }

    html[data-theme="dark"] .lf-docs-submenu {
        border-top-color: rgba(148, 163, 184, 0.14);
        background: rgba(15, 23, 42, 0.55);
    }

    .lf-docs-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px;
    }

    .lf-docs-unlock-banner {
        grid-column: 1 / -1;
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 2px;
        padding: 8px 11px;
        border-radius: 10px;
        background: rgba(239, 68, 68, 0.08);
        border: 1px solid rgba(239, 68, 68, 0.22);
        color: #dc2626;
        font-size: 0.76rem;
        font-weight: 700;
        text-decoration: none;
    }

    html[data-theme="dark"] .lf-docs-unlock-banner {
        background: rgba(239, 68, 68, 0.14);
        color: #fca5a5;
    }

    .lf-docs-group-label {
        grid-column: 1 / -1;
        font-size: 0.68rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #64748b;
        padding: 6px 4px 0;
    }

    html[data-theme="dark"] .lf-docs-group-label {
        color: #94a3b8;
    }

    .lf-docs-link {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 9px 11px;
        border-radius: 11px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        color: #1e293b;
        text-decoration: none;
        font-size: 0.79rem;
        font-weight: 700;
        min-width: 0;
        transition: all 0.15s ease;
    }

    .lf-docs-link-main {
        display: flex;
        align-items: center;
        gap: 7px;
        min-width: 0;
        flex: 1 1 auto;
    }

    .lf-docs-link-text {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .lf-docs-link:hover {
        background: rgba(15, 118, 110, 0.07);
        border-color: rgba(15, 118, 110, 0.45);
        color: #0f766e;
        text-decoration: none;
        transform: translateY(-1px);
    }

    .is-cat-existing .lf-docs-link:hover {
        background: rgba(37, 99, 235, 0.07);
        border-color: rgba(37, 99, 235, 0.42);
        color: #2563eb;
    }

    .is-cat-new .lf-docs-link:hover {
        background: rgba(124, 58, 237, 0.07);
        border-color: rgba(124, 58, 237, 0.42);
        color: #7c3aed;
    }

    html[data-theme="dark"] .lf-docs-link {
        background: #1e293b;
        border-color: rgba(148, 163, 184, 0.18);
        color: #e2e8f0;
    }

    html[data-theme="dark"] .lf-docs-link:hover {
        background: rgba(20, 184, 166, 0.14);
        border-color: rgba(45, 212, 191, 0.45);
        color: #5eead4;
    }

    .lf-docs-link-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #0f766e;
        flex-shrink: 0;
    }

    .is-cat-existing .lf-docs-link-dot {
        background: #2563eb;
    }

    .is-cat-new .lf-docs-link-dot {
        background: #7c3aed;
    }

    html[data-theme="dark"] .lf-docs-link-dot {
        background: #5eead4;
    }

    .lf-docs-link-arrow {
        font-size: 0.68rem;
        color: #94a3b8;
        flex-shrink: 0;
    }

    .lf-docs-empty {
        display: none;
        text-align: center;
        padding: 28px 14px;
        color: #64748b;
        font-size: 0.85rem;
    }

    .lf-docs-empty i {
        display: block;
        font-size: 1.5rem;
        margin-bottom: 8px;
        opacity: 0.6;
    }

    .lf-docs-modal-footer {
        padding: 12px 16px;
        background: #ffffff;
        border-top: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-shrink: 0;
    }

    html[data-theme="dark"] .lf-docs-modal-footer {
        background: #161d31;
        border-top-color: rgba(148, 163, 184, 0.16);
    }

    .lf-docs-footer-search-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 14px;
        border-radius: 11px;
        background: #0f766e;
        color: #ffffff;
        font-size: 0.8rem;
        font-weight: 700;
        text-decoration: none;
        transition: background-color 0.15s ease;
    }

    .lf-docs-footer-search-btn:hover {
        background: #0d645d;
        color: #ffffff;
        text-decoration: none;
    }

    .lf-docs-footer-close-btn {
        padding: 9px 16px;
        border-radius: 11px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        font-size: 0.8rem;
        font-weight: 700;
        font-family: inherit;
        cursor: pointer;
    }

    html[data-theme="dark"] .lf-docs-footer-close-btn {
        background: rgba(255, 255, 255, 0.06);
        border-color: rgba(148, 163, 184, 0.22);
        color: #e2e8f0;
    }

    @media (max-width: 640px) {
        .lf-docs-modal-backdrop {
            align-items: flex-end;
            padding: 10px 8px;
        }

        .lf-docs-modal-card {
            max-height: 84dvh;
            border-radius: 20px;
        }
    }
</style>

<nav id="lfDashboardFloatingDock" class="lf-dash-dock" aria-label="Quick dashboard navigation">
    <div class="lf-dash-dock-inner">
        <a href="{{ url('/home') }}" class="lf-dash-dock-item {{ $isDockHome ? 'is-active' : '' }}" title="Dashboard Home">
            <i class="fa-solid fa-house"></i>
            <span>Home</span>
        </a>

        <a href="{{ $dockCanAccess ? url('/accounts/notes/' . $dockUser->id) : url('/subscription') }}" class="lf-dash-dock-item {{ $isDockNotes ? 'is-active' : '' }}" title="My Notes">
            <i class="fa-solid fa-pen-to-square"></i>
            <span>Notes</span>
        </a>

        <a href="{{ $dockCanAccess ? url('/accounts/bookmarks/' . $dockUser->id) : url('/subscription') }}" class="lf-dash-dock-item {{ $isDockBookmarks ? 'is-active' : '' }}" title="My Bookmarks">
            <i class="fa-solid fa-bookmark"></i>
            <span>Bookmarks</span>
        </a>

        <button type="button"
                id="lfDockDocumentsBtn"
                class="lf-dash-dock-item"
                onclick="openDockDocumentsModal()"
                title="Legal Library &amp; Documents"
                aria-label="Legal Library &amp; Documents"
                aria-haspopup="dialog"
                aria-controls="lfDockDocumentsModal">
            <i class="fa-solid fa-folder-open"></i>
            <span>Documents</span>
        </button>

        <a href="{{ url('/accounts/profile/' . $dockUser->id) }}" class="lf-dash-dock-item {{ $isDockProfile ? 'is-active' : '' }}" title="My Profile">
            <i class="fa-solid fa-circle-user"></i>
            <span>Profile</span>
        </a>

        <span class="lf-dash-dock-divider" aria-hidden="true"></span>

        <button type="button"
                id="lfDockReportBtn"
                class="lf-dash-dock-item lf-dash-dock-report"
                onclick="if (typeof openReportConcernModal === 'function') { openReportConcernModal(); }"
                title="Report a Concern"
                aria-label="Report a Concern">
            <i class="fa-solid fa-flag"></i>
            <span>Report</span>
        </button>
    </div>
</nav>

<div id="lfDockDocumentsModal"
     class="lf-docs-modal-backdrop"
     role="dialog"
     aria-modal="true"
     aria-labelledby="lfDockDocsTitle"
     aria-hidden="true">
    <div class="lf-docs-modal-card">
        <div class="lf-docs-modal-header">
            <div class="lf-docs-header-title-wrap">
                <span class="lf-docs-header-logo">
                    @include('partials._header_brand_mark', ['forceStyle' => 'gavel', 'size' => 'sm'])
                </span>
                <div class="lf-docs-header-text">
                    <span class="lf-docs-header-eyebrow">Legals Forum Repository</span>
                    <h3 id="lfDockDocsTitle">Legal Library</h3>
                    <p>Constitutions, statutes, legislation &amp; case laws</p>
                </div>
            </div>
            <button type="button"
                    class="lf-docs-close-btn"
                    onclick="closeDockDocumentsModal()"
                    aria-label="Close Legal Library modal">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="lf-docs-search-bar">
            <div class="lf-docs-search-input-wrap">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text"
                       id="lfDockDocsSearch"
                       class="lf-docs-search-input"
                       placeholder="Filter legal library documents..."
                       autocomplete="off">
                <button type="button"
                        id="lfDockDocsSearchClear"
                        class="lf-docs-search-clear"
                        aria-label="Clear filter">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>

        <div class="lf-docs-modal-body" id="lfDockDocsBody">
            @if(isset($headerMenus) && $headerMenus->count() > 0)
                @foreach($headerMenus as $menuIndex => $menu)
                    @php
                        $titleLower = strtolower(trim($menu->title));
                        $isConstitution = ($titleLower === 'constitution' || $menu->slug === 'constitution' || strpos($titleLower, 'constitution') !== false);
                        $isMenuLocked = !$dockCanAccess && !$isConstitution;

                        $menuIcon = 'fa-book-bookmark';
                        $catClass = 'is-cat-constitution';
                        $menuSubtitle = 'Curated Legal Collection';
                        if ($isConstitution) {
                            $menuIcon = 'fa-landmark';
                            $catClass = 'is-cat-constitution';
                            $menuSubtitle = 'Ghana & International Constitutions';
                        } elseif (strpos($titleLower, 'existing') !== false || strpos($titleLower, 'pre-1992') !== false || strpos($titleLower, 'pre 1992') !== false) {
                            $menuIcon = 'fa-scroll';
                            $catClass = 'is-cat-existing';
                            $menuSubtitle = 'Pre-1992 Ordinances & Republic Acts';
                        } elseif (strpos($titleLower, 'new') !== false || strpos($titleLower, 'post-1992') !== false || strpos($titleLower, 'post 1992') !== false) {
                            $menuIcon = 'fa-scale-balanced';
                            $catClass = 'is-cat-new';
                            $menuSubtitle = 'Post-1992 Acts & Legislative Instruments';
                        } elseif (strpos($titleLower, 'case') !== false || strpos($titleLower, 'judgement') !== false || strpos($titleLower, 'report') !== false) {
                            $menuIcon = 'fa-gavel';
                            $catClass = 'is-cat-cases';
                            $menuSubtitle = 'Supreme, Appeal & High Court Judgments';
                        } elseif (strpos($titleLower, 'news') !== false) {
                            $menuIcon = 'fa-newspaper';
                            $catClass = 'is-cat-new';
                            $menuSubtitle = 'Legal Updates & Gazettes';
                        }

                        $hasChildren = $menu->is_dropdown && $menu->children && $menu->children->count() > 0;
                        $menuUrl = $isMenuLocked ? url('/subscription') : ($menu->custom_content ? route('dynamic.page', $menu->slug) : ($menu->url ?? '#'));
                        $childTotal = 0;
                        if ($hasChildren) {
                            foreach ($menu->children as $childCountItem) {
                                if ($childCountItem->is_dropdown && $childCountItem->children && $childCountItem->children->count() > 0) {
                                    $childTotal += $childCountItem->children->count();
                                } else {
                                    $childTotal++;
                                }
                            }
                        }
                    @endphp

                    @if($hasChildren)
                        <div class="lf-docs-section {{ $catClass }} {{ $menuIndex === 0 ? 'is-expanded' : '' }}" data-section-title="{{ strtolower($menu->title) }}">
                            <button type="button"
                                    class="lf-docs-section-trigger"
                                    onclick="toggleDockDocsSection(this)">
                                <span class="lf-docs-section-left">
                                    <span class="lf-docs-section-icon">
                                        <i class="fa-solid {{ $menuIcon }}"></i>
                                    </span>
                                    <span class="lf-docs-section-meta">
                                        <span class="lf-docs-section-title">{{ $menu->title }}</span>
                                        <span class="lf-docs-section-sub">{{ $menuSubtitle }}</span>
                                    </span>
                                </span>
                                <span class="lf-docs-section-right">
                                    @if($isMenuLocked)
                                        <span class="lf-docs-lock-pill">
                                            <i class="fa-solid fa-lock"></i> Lock
                                        </span>
                                    @endif
                                    <span class="lf-docs-count-pill">{{ $childTotal }}</span>
                                    <i class="fa-solid fa-chevron-down lf-docs-chevron"></i>
                                </span>
                            </button>

                            <div class="lf-docs-submenu">
                                <div class="lf-docs-grid">
                                    @if($isMenuLocked)
                                        <a href="{{ url('/subscription') }}" class="lf-docs-unlock-banner">
                                            <i class="fa-solid fa-lock"></i>
                                            <span>Subscribe to Unlock {{ $menu->title }}</span>
                                        </a>
                                    @endif

                                    @foreach($menu->children as $child)
                                        @php
                                            $childUrl = $isMenuLocked ? url('/subscription') : ($child->custom_content ? route('dynamic.page', $child->slug) : ($child->url ?? '#'));
                                            $hasGrandChildren = $child->is_dropdown && $child->children && $child->children->count() > 0;
                                        @endphp
                                        @if($hasGrandChildren)
                                            <div class="lf-docs-group-label" data-group-label="{{ strtolower($child->title) }}">{{ $child->title }}</div>
                                            @foreach($child->children as $grandchild)
                                                @php
                                                    $gcUrl = $isMenuLocked ? url('/subscription') : ($grandchild->custom_content ? route('dynamic.page', $grandchild->slug) : ($grandchild->url ?? '#'));
                                                @endphp
                                                <a href="{{ $gcUrl }}" class="lf-docs-link" data-link-text="{{ strtolower($child->title . ' ' . $grandchild->title) }}" title="{{ $grandchild->title }}">
                                                    <span class="lf-docs-link-main">
                                                        <span class="lf-docs-link-dot"></span>
                                                        <span class="lf-docs-link-text">{{ $grandchild->title }}</span>
                                                    </span>
                                                    @if($isMenuLocked)
                                                        <i class="fa-solid fa-lock" style="font-size: 10px; color: #f87171;"></i>
                                                    @else
                                                        <i class="fa-solid fa-chevron-right lf-docs-link-arrow"></i>
                                                    @endif
                                                </a>
                                            @endforeach
                                        @else
                                            <a href="{{ $childUrl }}" class="lf-docs-link" data-link-text="{{ strtolower($child->title) }}" title="{{ $child->title }}">
                                                <span class="lf-docs-link-main">
                                                    <span class="lf-docs-link-dot"></span>
                                                    <span class="lf-docs-link-text">{{ $child->title }}</span>
                                                </span>
                                                @if($isMenuLocked)
                                                    <i class="fa-solid fa-lock" style="font-size: 10px; color: #f87171;"></i>
                                                @else
                                                    <i class="fa-solid fa-chevron-right lf-docs-link-arrow"></i>
                                                @endif
                                            </a>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="lf-docs-section {{ $catClass }}" data-section-title="{{ strtolower($menu->title) }}">
                            <a href="{{ $menuUrl }}" class="lf-docs-section-trigger">
                                <span class="lf-docs-section-left">
                                    <span class="lf-docs-section-icon">
                                        <i class="fa-solid {{ $menuIcon }}"></i>
                                    </span>
                                    <span class="lf-docs-section-meta">
                                        <span class="lf-docs-section-title">{{ $menu->title }}</span>
                                        <span class="lf-docs-section-sub">{{ $menuSubtitle }}</span>
                                    </span>
                                </span>
                                <span class="lf-docs-section-right">
                                    @if($isMenuLocked)
                                        <span class="lf-docs-lock-pill">
                                            <i class="fa-solid fa-lock"></i> Lock
                                        </span>
                                    @else
                                        <span class="lf-docs-open-pill">
                                            Open <i class="fa-solid fa-arrow-right"></i>
                                        </span>
                                    @endif
                                </span>
                            </a>
                        </div>
                    @endif
                @endforeach
            @endif

            <div class="lf-docs-empty" id="lfDockDocsEmpty">
                <i class="fa-solid fa-folder-open"></i>
                No legal library documents match your filter.
            </div>
        </div>

        <div class="lf-docs-modal-footer">
            <a href="{{ url('/?quick_search=1') }}" class="lf-docs-footer-search-btn">
                <i class="fa-solid fa-magnifying-glass"></i>
                <span>Full Search</span>
            </a>
            <button type="button" class="lf-docs-footer-close-btn" onclick="closeDockDocumentsModal()">Close</button>
        </div>
    </div>
</div>

<script>
    (function () {
        var modal = document.getElementById('lfDockDocumentsModal');
        var docsBtn = document.getElementById('lfDockDocumentsBtn');
        var searchInput = document.getElementById('lfDockDocsSearch');
        var searchClearBtn = document.getElementById('lfDockDocsSearchClear');
        var emptyState = document.getElementById('lfDockDocsEmpty');
        var previousOverflow = '';

        function filterDockDocuments(query) {
            if (!modal) return;
            var raw = query || '';
            var term = raw.trim().toLowerCase();
            if (searchClearBtn) {
                searchClearBtn.classList.toggle('is-visible', raw.length > 0);
            }

            var sections = modal.querySelectorAll('.lf-docs-section');
            var visibleSections = 0;

            sections.forEach(function (sec, idx) {
                var sectionTitle = sec.getAttribute('data-section-title') || '';
                var sectionMatch = term === '' || sectionTitle.indexOf(term) !== -1;
                var links = sec.querySelectorAll('.lf-docs-link');
                var groupLabels = sec.querySelectorAll('.lf-docs-group-label');

                if (!links.length) {
                    sec.style.display = sectionMatch ? '' : 'none';
                    if (sectionMatch) visibleSections++;
                    return;
                }

                var matchedLinks = 0;
                links.forEach(function (link) {
                    var text = link.getAttribute('data-link-text') || (link.textContent || '').toLowerCase();
                    var isMatch = term === '' || sectionMatch || text.indexOf(term) !== -1;
                    link.style.display = isMatch ? '' : 'none';
                    if (isMatch) matchedLinks++;
                });

                groupLabels.forEach(function (lbl) {
                    var labelText = lbl.getAttribute('data-group-label') || '';
                    lbl.style.display = (term === '' || sectionMatch || labelText.indexOf(term) !== -1 || matchedLinks > 0) ? '' : 'none';
                });

                var showSection = sectionMatch || matchedLinks > 0;
                sec.style.display = showSection ? '' : 'none';
                if (term !== '' && matchedLinks > 0) {
                    sec.classList.add('is-expanded');
                } else if (term === '') {
                    sec.classList.toggle('is-expanded', idx === 0);
                }

                if (showSection) visibleSections++;
            });

            if (emptyState) {
                emptyState.style.display = visibleSections === 0 ? 'block' : 'none';
            }
        }

        window.openDockDocumentsModal = function () {
            if (!modal) return;
            previousOverflow = document.body.style.overflow || '';
            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            if (docsBtn) docsBtn.classList.add('is-active');

            if (searchInput) {
                searchInput.value = '';
                filterDockDocuments('');
                if (window.innerWidth >= 992) {
                    setTimeout(function () {
                        try { searchInput.focus(); } catch (e) {}
                    }, 80);
                }
            }
        };

        window.closeDockDocumentsModal = function () {
            if (!modal) return;
            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = previousOverflow;
            if (docsBtn) docsBtn.classList.remove('is-active');
        };

        window.toggleDockDocsSection = function (btn) {
            var section = btn ? btn.closest('.lf-docs-section') : null;
            if (!section || !modal) return;
            var willExpand = !section.classList.contains('is-expanded');
            modal.querySelectorAll('.lf-docs-section.is-expanded').forEach(function (openSec) {
                if (openSec !== section) {
                    openSec.classList.remove('is-expanded');
                }
            });
            section.classList.toggle('is-expanded', willExpand);
        };

        if (searchInput) {
            searchInput.addEventListener('input', function () {
                filterDockDocuments(searchInput.value);
            });
        }

        if (searchClearBtn && searchInput) {
            searchClearBtn.addEventListener('click', function () {
                searchInput.value = '';
                filterDockDocuments('');
                searchInput.focus();
            });
        }

        if (modal) {
            modal.addEventListener('click', function (e) {
                if (e.target === modal) {
                    window.closeDockDocumentsModal();
                }
            });
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && modal && modal.classList.contains('is-open')) {
                window.closeDockDocumentsModal();
            }
        });
    })();

    (function () {
        var dock = document.getElementById('lfDashboardFloatingDock');
        if (!dock) return;

        if (window.self !== window.top) {
            dock.classList.add('is-hidden-embed');
            return;
        }

        var sidebar = document.getElementById('sidebar') || document.querySelector('.sidebar');
        if (!sidebar) return;

        function syncSidebarCenter() {
            dock.classList.toggle('sidebar-is-collapsed', sidebar.classList.contains('collapsed'));
        }

        syncSidebarCenter();

        if (typeof MutationObserver !== 'undefined') {
            var observer = new MutationObserver(syncSidebarCenter);
            observer.observe(sidebar, { attributes: true, attributeFilter: ['class'] });
        }
    })();
</script>
@endonce
@endauth
