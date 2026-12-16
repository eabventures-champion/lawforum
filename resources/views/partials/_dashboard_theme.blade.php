{{-- Shared Solid-Color Legals Forum UI Theme for User Dashboard (/home) --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style id="lf-dashboard-theme">
    :root {
        --lf-ink: #161925;
        --lf-ink-hover: #1e2436;
        --lf-ink-border: #23283b;
        --lf-teal: #0f766e;
        --lf-teal-hover: #0d645d;
        --lf-teal-tint: #f0fdfa;
        --lf-teal-border: #ccfbf1;
        --lf-surface: #f8fafc;
        --lf-white: #ffffff;
        --lf-border: #e2e8f0;
        --lf-border-mid: #cbd5e1;
        --lf-text: #0f172a;
        --lf-body: #334155;
        --lf-muted: #64748b;
    }

    /* Solid-Color Dark Theme Palette (toggled via Dark Theme / Light Theme button) */
    html[data-theme="dark"] {
        --lf-surface: #0b0f1a;
        --lf-white: #131926;
        --lf-border: #232b3e;
        --lf-border-mid: #313c54;
        --lf-text: #f8fafc;
        --lf-body: #cbd5e1;
        --lf-muted: #94a3b8;
        --lf-teal: #14b8a6;
        --lf-teal-hover: #0d9488;
        --lf-teal-tint: rgba(20, 184, 166, 0.14);
        --lf-teal-border: rgba(20, 184, 166, 0.32);
    }

    html[data-theme="dark"] body .top-header {
        background: #131926 !important;
        background-color: #131926 !important;
        background-image: none !important;
        border-bottom: 1px solid #232b3e !important;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.35) !important;
    }

    html[data-theme="dark"] body .top-header .header-avatar-btn {
        background: #0f766e !important;
        border-color: rgba(20, 184, 166, 0.55) !important;
    }

    html[data-theme="dark"] body .btn-dash-start-discussion,
    html[data-theme="dark"] body .btn-view-bookmark,
    html[data-theme="dark"] body .btn-view-note,
    html[data-theme="dark"] body .btn-read-pdf,
    html[data-theme="dark"] body .global-search-btn,
    html[data-theme="dark"] body .cat-action-btn,
    html[data-theme="dark"] body .doc-btn-primary,
    html[data-theme="dark"] body .btn-purchase,
    html[data-theme="dark"] body .btn-dl-cta,
    html[data-theme="dark"] body .btn-blog-primary {
        background: #0f766e !important;
        border-color: #0f766e !important;
        color: #ffffff !important;
    }

    html[data-theme="dark"] body .btn-dash-start-discussion:hover,
    html[data-theme="dark"] body .btn-view-bookmark:hover,
    html[data-theme="dark"] body .btn-view-note:hover,
    html[data-theme="dark"] body .btn-read-pdf:hover,
    html[data-theme="dark"] body .global-search-btn:hover,
    html[data-theme="dark"] body .cat-action-btn:hover,
    html[data-theme="dark"] body .doc-btn-primary:hover,
    html[data-theme="dark"] body .btn-purchase:hover,
    html[data-theme="dark"] body .btn-dl-cta:hover,
    html[data-theme="dark"] body .btn-blog-primary:hover {
        background: #14b8a6 !important;
        border-color: #14b8a6 !important;
    }

    html[data-theme="dark"] body .sub-tabs,
    html[data-theme="dark"] body .dash-filter-tabs,
    html[data-theme="dark"] body .dash-stat-card,
    html[data-theme="dark"] body .downloads-empty-box,
    html[data-theme="dark"] body .blog-empty-box,
    html[data-theme="dark"] body .downloads-search-input,
    html[data-theme="dark"] body .team-plan-tile {
        background: #0f1523 !important;
        border-color: #232b3e !important;
        color: #f8fafc !important;
    }

    html[data-theme="dark"] body .dash-blog-title,
    html[data-theme="dark"] body .dash-stat-val,
    html[data-theme="dark"] body .downloads-empty-box h3,
    html[data-theme="dark"] body .blog-empty-box h3,
    html[data-theme="dark"] body .team-card h2,
    html[data-theme="dark"] body .team-card strong,
    html[data-theme="dark"] body .team-plan-tile span[style*="color: #0f172a"] {
        color: #f8fafc !important;
    }

    html[data-theme="dark"] body .dash-blog-subtitle,
    html[data-theme="dark"] body .dash-stat-label,
    html[data-theme="dark"] body .downloads-empty-box p,
    html[data-theme="dark"] body .blog-empty-box p,
    html[data-theme="dark"] body .team-benefits-list li {
        color: #94a3b8 !important;
    }

    html[data-theme="dark"] body .dash-stat-icon,
    html[data-theme="dark"] body .btn-blog-outline,
    html[data-theme="dark"] body .blog-row-action {
        background: #1a2234 !important;
        border-color: #2b364f !important;
        color: #e2e8f0 !important;
    }

    html[data-theme="dark"] body .downloads-empty-icon,
    html[data-theme="dark"] body .blog-empty-icon,
    html[data-theme="dark"] body .team-benefits-list li i {
        background: rgba(20, 184, 166, 0.14) !important;
        border-color: rgba(20, 184, 166, 0.32) !important;
        color: #14b8a6 !important;
    }

    html[data-theme="dark"] body .dashboard-table tbody td {
        border-bottom-color: #1e2638 !important;
    }

    html[data-theme="dark"] body .cat-card-footer,
    html[data-theme="dark"] body .pricing-header,
    html[data-theme="dark"] body .pdf-meta-row,
    html[data-theme="dark"] body .doc-footer,
    html[data-theme="dark"] body .member-table td {
        border-color: #1e2638 !important;
    }

    html,
    html[data-theme="dark"],
    html[data-theme="light"],
    html body {
        background-color: var(--lf-surface) !important;
        background-image: none !important;
        color: var(--lf-text) !important;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
        -webkit-font-smoothing: antialiased;
    }

    html:not([data-theme="dark"]) body,
    html:not([data-theme="dark"]) body .main-content-area,
    html:not([data-theme="dark"]) body .dashboard-content {
        background-color: var(--lf-textile-color, #e4ecef) !important;
        background-image: var(--lf-textile-image) !important;
    }

    /* Preserve Font Awesome glyph font-family (fixes any * { font-family } override) */
    .fa, .fas, .far, .fab, .fa-solid, .fa-regular, .fa-brands {
        font-family: "Font Awesome 6 Free", "Font Awesome 6 Brands" !important;
    }
    .fa-brands, .fab {
        font-family: "Font Awesome 6 Brands" !important;
    }

    /* ============================================
       ADMIN-STYLE DARK INK LEFT SIDEBAR
       ============================================ */
    html body .sidebar {
        background: var(--lf-ink) !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        border-right: 1px solid var(--lf-ink-border) !important;
        color: #f8fafc !important;
    }

    html body .sidebar-header {
        min-height: 64px !important;
        padding: 12px 16px !important;
        border-bottom: 1px solid var(--lf-ink-border) !important;
    }

    html body .sidebar-brand-link {
        gap: 10px !important;
    }

    html body .sidebar-logo-text {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif !important;
        font-size: 17px !important;
        font-weight: 800 !important;
        color: #ffffff !important;
        background: none !important;
        -webkit-text-fill-color: #ffffff !important;
        letter-spacing: -0.02em !important;
    }

    html body .sidebar-toggle {
        background: #1e2436 !important;
        border: 1px solid #2d354d !important;
        color: #cbd5e1 !important;
        border-radius: 8px !important;
    }

    html body .sidebar-toggle:hover {
        background: var(--lf-teal) !important;
        border-color: var(--lf-teal) !important;
        color: #ffffff !important;
    }

    html body .sidebar-section-title,
    html body .menu-section-label {
        color: #64748b !important;
        font-size: 10.5px !important;
        font-weight: 700 !important;
        letter-spacing: 0.08em !important;
    }

    html body .sidebar-menu a,
    html body .sidebar-menu .sidebar-link,
    html body .sidebar-nav-link {
        color: #cbd5e1 !important;
        border-radius: 10px !important;
        font-weight: 500 !important;
        transition: background-color 0.15s ease, color 0.15s ease !important;
    }

    html body .sidebar-menu a:hover,
    html body .sidebar-menu .sidebar-link:hover,
    html body .sidebar-nav-link:hover {
        background: var(--lf-ink-hover) !important;
        color: #ffffff !important;
    }

    html body .sidebar-menu a.active,
    html body .sidebar-menu .sidebar-link.active,
    html body .sidebar-nav-link.active {
        background: var(--lf-teal) !important;
        color: #ffffff !important;
        box-shadow: none !important;
        border: none !important;
    }

    html body .sidebar-menu a.active i,
    html body .sidebar-menu .sidebar-link.active i,
    html body .sidebar-nav-link.active i {
        color: #ffffff !important;
    }

    html body .sidebar-badge,
    html body .menu-badge,
    html body .sidebar-count-badge {
        background: rgba(15, 118, 110, 0.28) !important;
        color: #5eead4 !important;
        border: 1px solid rgba(94, 234, 212, 0.25) !important;
    }

    html body .sidebar-footer {
        border-top: 1px solid var(--lf-ink-border) !important;
        background: #121520 !important;
    }

    html body .sidebar-user-card {
        background: #1c2131 !important;
        border: 1px solid #283046 !important;
        border-radius: 11px !important;
    }

    html body .sidebar-user-card:hover {
        background: #23293d !important;
        border-color: var(--lf-teal) !important;
    }

    html body .sidebar-avatar {
        background: var(--lf-teal) !important;
        color: #ffffff !important;
        box-shadow: none !important;
    }

    html body .sidebar-user-name {
        color: #ffffff !important;
    }

    html body .sidebar-user-role {
        color: #94a3b8 !important;
    }

    html body .sidebar-user-dropdown {
        background: #161925 !important;
        border: 1px solid #2a3148 !important;
        box-shadow: 0 16px 36px rgba(0, 0, 0, 0.35) !important;
    }

    html body .sidebar-user-dropdown .profile-header-name {
        color: #ffffff !important;
    }

    html body .sidebar-user-dropdown .profile-header-email {
        color: #94a3b8 !important;
    }

    html body .sidebar-user-dropdown .sidebar-user-link-item {
        color: #cbd5e1 !important;
    }

    html body .sidebar-user-dropdown .sidebar-user-link-item:hover {
        background: rgba(255, 255, 255, 0.08) !important;
        color: #ffffff !important;
    }

    html body .sidebar-user-dropdown .sidebar-user-link-item:hover i {
        color: #34d399 !important;
    }

    html body .sidebar-user-dropdown .sidebar-user-link-item.item-logout {
        color: #f87171 !important;
    }

    html body .sidebar-user-dropdown .sidebar-user-link-item.item-logout:hover {
        background: rgba(239, 68, 68, 0.14) !important;
        color: #fca5a5 !important;
    }

    html body .sidebar-user-dropdown .sidebar-user-link-item.item-logout:hover i {
        color: #fca5a5 !important;
    }

    /* ============================================
       SOLID WHITE FIXED/STICKY TOP HEADER BAR
       ============================================ */
    html,
    html body,
    html body .app-layout,
    html body .main-content-area {
        overflow-x: clip !important;
    }

    html body .main-content-area {
        background: var(--lf-surface) !important;
    }

    html body .top-header {
        position: sticky !important;
        top: 0 !important;
        z-index: 95 !important;
        background-color: #0f645d !important;
        background-image: linear-gradient(135deg, #0d544f 0%, #0f6e67 52%, #0c5953 100%) !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        border-bottom: 1px solid rgba(15, 23, 42, 0.16) !important;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.12) !important;
        min-height: 64px !important;
        height: 64px !important;
        padding: 0 24px !important;
    }

    html body .top-header .mobile-brand-header span {
        color: #ffffff !important;
    }

    html body .top-header .nav-menu-links-premium > a,
    html body .top-header .nav-menu-links-premium .nav-dropdown > a,
    html body .top-header .nav-menu-links-premium .nav-dropdown > button,
    html body .top-header .top-header-nav a,
    html body .top-header .top-header-nav button {
        color: #f0fdfa !important;
        font-weight: 600 !important;
        font-size: 13.5px !important;
        border-radius: 8px !important;
        transition: background-color 0.15s ease, color 0.15s ease !important;
    }

    html body .top-header .nav-menu-links-premium > a:hover,
    html body .top-header .nav-menu-links-premium .nav-dropdown > a:hover,
    html body .top-header .nav-menu-links-premium .nav-dropdown > button:hover,
    html body .top-header .top-header-nav > a:hover {
        background: rgba(255, 255, 255, 0.15) !important;
        color: #ffffff !important;
    }

    /* Header Dropdown Menus (Constitution, Existing Laws, New Laws) */
    html body .top-header .nav-dropdown-menu,
    html body .top-header .dropdown-menu-premium,
    html body .top-header .sub-dropdown-menu {
        background: var(--lf-white) !important;
        border: 1px solid var(--lf-border) !important;
        box-shadow: 0 14px 32px rgba(15, 23, 42, 0.12) !important;
        border-radius: 12px !important;
    }

    html body .top-header .nav-dropdown-menu a,
    html body .top-header .dropdown-menu-premium a,
    html body .top-header .sub-dropdown-menu a {
        color: var(--lf-body) !important;
    }

    html body .top-header .nav-dropdown-menu a:hover,
    html body .top-header .dropdown-menu-premium a:hover,
    html body .top-header .sub-dropdown-menu a:hover {
        background: var(--lf-teal-tint) !important;
        color: var(--lf-teal) !important;
    }

    /* Quick Search Header Pill */
    html body .quick-search-header-btn {
        background: rgba(255, 255, 255, 0.14) !important;
        border: 1px solid rgba(255, 255, 255, 0.28) !important;
        color: #ffffff !important;
        border-radius: 10px !important;
        padding: 8px 14px !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        box-shadow: none !important;
        transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease !important;
    }

    html body .quick-search-header-btn i {
        color: #99f6e4 !important;
    }

    html body .quick-search-header-btn:hover {
        background: rgba(255, 255, 255, 0.24) !important;
        border-color: rgba(255, 255, 255, 0.48) !important;
        color: #ffffff !important;
        transform: none !important;
    }

    /* Notification & Mobile Menu Icon Buttons */
    html body .top-header .header-icon-btn,
    html body .top-header .notif-bell-btn,
    html body .top-header #notifDropdownBtn {
        background: rgba(255, 255, 255, 0.14) !important;
        border: 1px solid rgba(255, 255, 255, 0.26) !important;
        color: #ffffff !important;
        border-radius: 10px !important;
        box-shadow: none !important;
    }

    html body .top-header .header-icon-btn:hover,
    html body .top-header .notif-bell-btn:hover,
    html body .top-header #notifDropdownBtn:hover {
        background: rgba(255, 255, 255, 0.24) !important;
        border-color: rgba(255, 255, 255, 0.46) !important;
        color: #ffffff !important;
    }

    /* Header Avatar Button */
    html body .header-avatar-btn {
        background: #161925 !important;
        border: 2px solid rgba(255, 255, 255, 0.65) !important;
        color: #ffffff !important;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.24) !important;
        font-weight: 800 !important;
    }

    html body .header-avatar-btn:hover {
        background: #0b1120 !important;
        border-color: #ffffff !important;
    }

    /* Profile Dropdown Menu (Light Solid White) */
    html body .profile-menu-dropdown,
    html body .notif-dropdown-menu {
        background: var(--lf-white) !important;
        border: 1px solid var(--lf-border) !important;
        border-radius: 14px !important;
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.12) !important;
        color: var(--lf-text) !important;
    }

    html body .profile-dropdown-header {
        background: var(--lf-surface) !important;
        border-bottom: 1px solid var(--lf-border) !important;
    }

    html body .profile-header-name {
        color: var(--lf-text) !important;
    }

    html body .profile-header-email {
        color: var(--lf-muted) !important;
    }

    html body .profile-role-pill {
        background: var(--lf-teal-tint) !important;
        border: 1px solid var(--lf-teal-border) !important;
        color: var(--lf-teal) !important;
    }

    html body .profile-role-pill .pill-dot {
        background: var(--lf-teal) !important;
    }

    html body .profile-dropdown-item {
        color: var(--lf-body) !important;
    }

    html body .profile-dropdown-item:hover {
        background: var(--lf-teal-tint) !important;
        color: var(--lf-teal) !important;
    }

    html body .profile-dropdown-divider {
        background: var(--lf-border) !important;
    }

    html body .profile-dropdown-item.item-logout {
        color: #dc2626 !important;
    }

    html body .profile-dropdown-item.item-logout:hover {
        background: #fef2f2 !important;
        color: #b91c1c !important;
    }

    /* ============================================
       DASHBOARD MAIN CONTENT & CARDS
       ============================================ */
    html body .dashboard-content {
        background: var(--lf-surface) !important;
        padding: 24px 28px 40px !important;
    }

    html body .dashboard-content.has-viewer {
        padding: 0 !important;
    }

    /* Welcome & Account Summary Card */
    html body .welcome-account-card {
        background: var(--lf-white) !important;
        border: 1px solid var(--lf-border) !important;
        border-top: 3px solid var(--lf-teal) !important;
        border-radius: 16px !important;
        padding: 18px 24px !important;
        box-shadow: 0 6px 22px rgba(15, 23, 42, 0.04) !important;
        margin-bottom: 18px !important;
    }

    html body .welcome-text h2 {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif !important;
        font-size: 22px !important;
        font-weight: 800 !important;
        color: var(--lf-text) !important;
        letter-spacing: -0.025em !important;
        margin-bottom: 4px !important;
    }

    html body .welcome-text p {
        color: var(--lf-muted) !important;
        font-size: 13.5px !important;
    }

    html body .btn-become-publisher {
        background: var(--lf-teal-tint) !important;
        border: 1px solid var(--lf-teal-border) !important;
        color: var(--lf-teal) !important;
        border-radius: 999px !important;
        font-weight: 700 !important;
        margin-top: 10px !important;
        box-shadow: none !important;
    }

    html body .btn-become-publisher:hover {
        background: var(--lf-teal) !important;
        border-color: var(--lf-teal) !important;
        color: #ffffff !important;
    }

    html body .badge-publisher-pill {
        background: var(--lf-teal) !important;
        color: #ffffff !important;
    }

    html body .btn-become-publisher:hover .badge-publisher-pill {
        background: #ffffff !important;
        color: var(--lf-teal) !important;
    }

    html body .welcome-meta-item .meta-label {
        color: var(--lf-muted) !important;
        font-size: 10.5px !important;
        font-weight: 700 !important;
        letter-spacing: 0.06em !important;
    }

    html body .lf-mobile-trial-top {
        display: none !important;
    }

    html body .welcome-text .lf-welcome-email-row {
        display: flex !important;
        align-items: center !important;
        flex-wrap: nowrap !important;
        gap: 8px !important;
        margin-bottom: 4px !important;
        max-width: 100% !important;
    }

    html body .welcome-text .lf-welcome-email-text {
        margin: 0 !important;
        min-width: 0 !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
        white-space: nowrap !important;
    }

    html body .lf-demo-account-pill {
        display: inline-flex !important;
        align-items: center !important;
        gap: 4px !important;
        padding: 2px 8px !important;
        border-radius: 999px !important;
        background: #fef3c7 !important;
        border: 1px solid #fcd34d !important;
        color: #92400e !important;
        font-size: 9.5px !important;
        font-weight: 800 !important;
        letter-spacing: 0.04em !important;
        text-transform: uppercase !important;
        text-decoration: none !important;
        line-height: 1.25 !important;
        flex-shrink: 0 !important;
        white-space: nowrap !important;
        transition: all 0.15s ease !important;
    }

    html body .lf-demo-account-pill i {
        font-size: 9px !important;
    }

    html body .lf-demo-account-pill:hover {
        background: #fde68a !important;
        border-color: #f59e0b !important;
        color: #78350f !important;
        transform: translateY(-1px) !important;
        text-decoration: none !important;
    }

    html[data-theme="dark"] body .lf-demo-account-pill {
        background: rgba(245, 158, 11, 0.16) !important;
        border-color: rgba(251, 191, 36, 0.36) !important;
        color: #fbbf24 !important;
    }

    html[data-theme="dark"] body .lf-demo-account-pill:hover {
        background: rgba(245, 158, 11, 0.26) !important;
        border-color: rgba(251, 191, 36, 0.55) !important;
        color: #fde68a !important;
    }

    html body .lf-demo-account-pill.is-paid-plan {
        background: #ecfdf5 !important;
        border-color: #6ee7b7 !important;
        color: #047857 !important;
    }

    html body .lf-demo-account-pill.is-paid-plan:hover {
        background: #d1fae5 !important;
        border-color: #10b981 !important;
        color: #065f46 !important;
    }

    html[data-theme="dark"] body .lf-demo-account-pill.is-paid-plan {
        background: rgba(16, 185, 129, 0.16) !important;
        border-color: rgba(52, 211, 153, 0.38) !important;
        color: #34d399 !important;
    }

    html body .lf-demo-account-pill.is-extension-plan {
        background: #ffedd5 !important;
        border-color: #fdba74 !important;
        color: #c2410c !important;
    }

    html body .lf-demo-account-pill.is-extension-plan:hover {
        background: #fed7aa !important;
        border-color: #f97316 !important;
        color: #9a3412 !important;
    }

    html[data-theme="dark"] body .lf-demo-account-pill.is-extension-plan {
        background: rgba(249, 115, 22, 0.18) !important;
        border-color: rgba(251, 146, 60, 0.4) !important;
        color: #fb923c !important;
    }

    html body .lf-demo-account-pill.is-expired-plan {
        background: #fee2e2 !important;
        border-color: #fca5a5 !important;
        color: #b91c1c !important;
    }

    html body .lf-demo-account-pill.is-expired-plan:hover {
        background: #fecaca !important;
        border-color: #ef4444 !important;
        color: #991b1b !important;
    }

    html[data-theme="dark"] body .lf-demo-account-pill.is-expired-plan {
        background: rgba(239, 68, 68, 0.18) !important;
        border-color: rgba(248, 113, 113, 0.4) !important;
        color: #f87171 !important;
    }

    html body .welcome-meta-divider {
        background: var(--lf-border) !important;
    }

    html body .welcome-meta-item .type-badge {
        background: var(--lf-teal-tint) !important;
        border: 1px solid var(--lf-teal-border) !important;
        color: var(--lf-teal) !important;
        font-weight: 700 !important;
        border-radius: 999px !important;
    }

    html body .welcome-meta-item .type-badge.profession-badge {
        background: var(--lf-surface) !important;
        border: 1px solid var(--lf-border-mid) !important;
        color: var(--lf-text) !important;
    }

    html body .welcome-meta-item .type-badge.trial-badge {
        background: var(--lf-surface) !important;
        border: 1px solid var(--lf-border-mid) !important;
        color: var(--lf-text) !important;
    }

    html body .welcome-meta-item .type-badge.trial-badge span {
        color: var(--lf-text) !important;
    }

    html body .welcome-meta-item .countdown-ring .ring-bg {
        stroke: #e2e8f0 !important;
    }

    html body .welcome-meta-item .countdown-ring .ring-progress {
        stroke: var(--lf-teal) !important;
    }

    html body .welcome-meta-item .countdown-ring .ring-days {
        color: var(--lf-teal) !important;
    }

    html body .welcome-meta-item .countdown-ring .ring-label {
        color: var(--lf-muted) !important;
    }

    html body .demo-status-badge.active {
        background: #dcfce7 !important;
        border: 1px solid #bbf7d0 !important;
        color: #15803d !important;
    }

    html body .demo-status-badge.extension {
        background: #fef3c7 !important;
        border: 1px solid #fde68a !important;
        color: #b45309 !important;
    }

    html body .demo-status-badge.expired {
        background: #fee2e2 !important;
        border: 1px solid #fecaca !important;
        color: #b91c1c !important;
    }

    html[data-theme="dark"] body .welcome-meta-item .countdown-ring .ring-bg {
        stroke: #232b3e !important;
    }

    html[data-theme="dark"] body .welcome-meta-item .type-badge.trial-badge .demo-status-badge.active,
    html[data-theme="dark"] body .demo-status-badge.active {
        background: rgba(16, 185, 129, 0.18) !important;
        border: 1px solid rgba(52, 211, 153, 0.35) !important;
        color: #34d399 !important;
    }

    html[data-theme="dark"] body .welcome-meta-item .type-badge.trial-badge .demo-status-badge.extension,
    html[data-theme="dark"] body .demo-status-badge.extension {
        background: rgba(245, 158, 11, 0.18) !important;
        border: 1px solid rgba(251, 191, 36, 0.35) !important;
        color: #fbbf24 !important;
    }

    html[data-theme="dark"] body .welcome-meta-item .type-badge.trial-badge .demo-status-badge.expired,
    html[data-theme="dark"] body .demo-status-badge.expired {
        background: rgba(239, 68, 68, 0.18) !important;
        border: 1px solid rgba(248, 113, 113, 0.35) !important;
        color: #f87171 !important;
    }

    /* Community Chatrooms Card */
    html body .dashboard-chatroom-card {
        background: var(--lf-white) !important;
        border: 1px solid var(--lf-border) !important;
        border-left: 4px solid var(--lf-teal) !important;
        border-radius: 16px !important;
        padding: 18px 22px !important;
        box-shadow: 0 6px 22px rgba(15, 23, 42, 0.04) !important;
        margin-top: 18px !important;
        margin-bottom: 0 !important;
    }

    html body .dash-chatroom-icon {
        background: var(--lf-teal-tint) !important;
        border: 1px solid var(--lf-teal-border) !important;
        color: var(--lf-teal) !important;
        border-radius: 12px !important;
    }

    html body .dash-chatroom-title {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif !important;
        font-size: 16.5px !important;
        font-weight: 800 !important;
        color: var(--lf-text) !important;
        letter-spacing: -0.015em !important;
    }

    html body .dash-chatroom-desc {
        color: var(--lf-muted) !important;
        font-size: 13.5px !important;
    }

    html body .btn-dash-start-discussion {
        background: var(--lf-ink) !important;
        border: 1px solid var(--lf-ink) !important;
        color: #ffffff !important;
        border-radius: 10px !important;
        font-weight: 700 !important;
        box-shadow: none !important;
    }

    html body .btn-dash-start-discussion:hover {
        background: var(--lf-teal) !important;
        border-color: var(--lf-teal) !important;
        transform: none !important;
    }

    html body .btn-dash-open-chatroom {
        background: var(--lf-white) !important;
        border: 1px solid var(--lf-border-mid) !important;
        color: var(--lf-text) !important;
        border-radius: 10px !important;
        font-weight: 600 !important;
    }

    html body .btn-dash-open-chatroom:hover {
        background: var(--lf-teal-tint) !important;
        border-color: var(--lf-teal) !important;
        color: var(--lf-teal) !important;
    }

    /* Quick Legal Library Grid */
    .lf-dash-section-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 12px;
    }

    .lf-dash-section-link {
        font-size: 12.5px;
        font-weight: 700;
        color: var(--lf-teal);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .lf-dash-section-link:hover {
        text-decoration: underline;
    }

    .lf-dash-section-title {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: 12.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.07em;
        color: var(--lf-muted);
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }

    .lf-dash-section-title i {
        color: var(--lf-teal);
    }

    .lf-quick-library-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
    }

    .lf-quick-lib-card {
        background: var(--lf-white);
        border: 1px solid var(--lf-border);
        border-top: 3px solid var(--lf-teal);
        border-radius: 14px;
        padding: 16px 16px 14px;
        text-decoration: none;
        display: flex;
        flex-direction: column;
        gap: 9px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
        transition: border-color 0.16s ease, box-shadow 0.16s ease, transform 0.16s ease;
    }

    .lf-quick-lib-head {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .lf-quick-lib-card:hover {
        border-color: var(--lf-teal);
        box-shadow: 0 10px 26px rgba(15, 118, 110, 0.09);
        transform: translateY(-2px);
    }

    .lf-quick-lib-icon {
        width: 36px;
        height: 36px;
        border-radius: 9px;
        background: var(--lf-teal-tint);
        border: 1px solid var(--lf-teal-border);
        color: var(--lf-teal);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        flex-shrink: 0;
    }

    .lf-quick-lib-title {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: 14.5px;
        font-weight: 800;
        color: var(--lf-text);
        line-height: 1.25;
    }

    .lf-quick-lib-desc {
        font-size: 12.5px;
        color: var(--lf-muted);
        line-height: 1.45;
        flex: 1;
    }

    .lf-quick-lib-cta {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12.5px;
        font-weight: 700;
        color: var(--lf-teal);
        margin-top: 2px;
    }

    /* Modals inside Dashboard (Create Chatroom, Publisher, etc.) */
    html body .chatroom-modal-box,
    html body .publisher-modal-box,
    html body .modal-content {
        background: var(--lf-white) !important;
        border: 1px solid var(--lf-border) !important;
        border-top: 3px solid var(--lf-teal) !important;
        color: var(--lf-text) !important;
        border-radius: 16px !important;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.2) !important;
    }

    html body .chatroom-modal-box h3,
    html body .publisher-modal-box h3,
    html body .modal-content h3,
    html body .modal-content h4 {
        color: var(--lf-text) !important;
    }

    html body .chatroom-modal-box label,
    html body .publisher-modal-box label {
        color: var(--lf-body) !important;
    }

    html body .chatroom-modal-box input,
    html body .chatroom-modal-box select,
    html body .chatroom-modal-box textarea,
    html body .publisher-modal-box input,
    html body .publisher-modal-box select,
    html body .publisher-modal-box textarea {
        background: var(--lf-surface) !important;
        border: 1px solid var(--lf-border-mid) !important;
        color: var(--lf-text) !important;
    }

    /* ============================================
       SHARED USER PORTAL CONTENT CARDS & BOOKMARKS
       ============================================ */
    html body .content-card {
        background: var(--lf-white) !important;
        border: 1px solid var(--lf-border) !important;
        border-top: 3px solid var(--lf-teal) !important;
        border-radius: 16px !important;
        padding: 26px 28px !important;
        box-shadow: 0 6px 22px rgba(15, 23, 42, 0.04) !important;
        color: var(--lf-text) !important;
    }

    html body .content-card .card-title {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif !important;
        font-size: 21px !important;
        font-weight: 800 !important;
        color: var(--lf-text) !important;
        letter-spacing: -0.02em !important;
    }

    html body .content-card .card-subtitle {
        color: var(--lf-muted) !important;
        font-size: 13.5px !important;
    }

    /* View Switcher (Cards / Linear) */
    html body .view-switcher-group {
        background: var(--lf-surface) !important;
        border: 1px solid var(--lf-border) !important;
        border-radius: 10px !important;
        padding: 4px !important;
    }

    html body .view-toggle-btn {
        background: transparent !important;
        color: var(--lf-muted) !important;
        border: none !important;
        border-radius: 7px !important;
        font-weight: 600 !important;
    }

    html body .view-toggle-btn:hover {
        color: var(--lf-text) !important;
        background: rgba(15, 23, 42, 0.04) !important;
    }

    html body .view-toggle-btn.active {
        background: var(--lf-teal) !important;
        color: #ffffff !important;
        box-shadow: 0 2px 6px rgba(15, 118, 110, 0.22) !important;
    }

    /* Bookmarks Search & Filter Controls */
    html body .bookmarks-search-input {
        background: var(--lf-surface) !important;
        border: 1px solid var(--lf-border-mid) !important;
        color: var(--lf-text) !important;
        border-radius: 10px !important;
        height: 42px !important;
    }

    html body .bookmarks-search-input::placeholder {
        color: #94a3b8 !important;
    }

    html body .bookmarks-search-input:focus {
        background: var(--lf-white) !important;
        border-color: var(--lf-teal) !important;
        box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.14) !important;
    }

    html body .custom-filter-trigger {
        background: var(--lf-white) !important;
        border: 1px solid var(--lf-border-mid) !important;
        color: var(--lf-text) !important;
        border-radius: 10px !important;
        height: 42px !important;
        font-weight: 600 !important;
    }

    html body .custom-filter-trigger:hover {
        background: var(--lf-teal-tint) !important;
        border-color: var(--lf-teal) !important;
        color: var(--lf-teal) !important;
    }

    html body .custom-filter-menu {
        background: var(--lf-white) !important;
        border: 1px solid var(--lf-border) !important;
        box-shadow: 0 16px 36px rgba(15, 23, 42, 0.12) !important;
    }

    html body .custom-filter-option {
        color: var(--lf-body) !important;
    }

    html body .custom-filter-option:hover {
        background: var(--lf-teal-tint) !important;
        color: var(--lf-teal) !important;
    }

    html body .custom-filter-option.active {
        background: var(--lf-teal-tint) !important;
        color: var(--lf-teal) !important;
        font-weight: 700 !important;
    }

    /* Bookmark Cards & List Rows */
    html body #bookmarksListDashboard .bookmark-card {
        background: var(--lf-white) !important;
        border: 1px solid var(--lf-border) !important;
        border-radius: 14px !important;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03) !important;
    }

    html body #bookmarksListDashboard .bookmark-card:hover {
        border-color: var(--lf-teal) !important;
        box-shadow: 0 8px 22px rgba(15, 118, 110, 0.08) !important;
    }

    html body #bookmarksListDashboard .bookmark-section-title {
        color: var(--lf-text) !important;
        font-weight: 700 !important;
    }

    html body #bookmarksListDashboard .bookmark-section-title:hover {
        color: var(--lf-teal) !important;
    }

    html body #bookmarksListDashboard .bookmark-doc-source,
    html body #bookmarksListDashboard .bookmark-date,
    html body #bookmarksListDashboard .bookmark-linear-date {
        color: var(--lf-muted) !important;
    }

    html body #bookmarksListDashboard .bookmark-type-badge {
        background: var(--lf-teal-tint) !important;
        border: 1px solid var(--lf-teal-border) !important;
        color: var(--lf-teal) !important;
    }

    html body #bookmarksListDashboard .bookmark-card-footer {
        border-top-color: #f1f5f9 !important;
    }

    html body .btn-view-bookmark {
        background: var(--lf-ink) !important;
        border: 1px solid var(--lf-ink) !important;
        color: #ffffff !important;
        border-radius: 9px !important;
        font-weight: 600 !important;
        box-shadow: none !important;
    }

    html body .btn-view-bookmark:hover {
        background: var(--lf-teal) !important;
        border-color: var(--lf-teal) !important;
        color: #ffffff !important;
    }

    html body .btn-delete-bookmark {
        background: var(--lf-surface) !important;
        border: 1px solid var(--lf-border) !important;
        color: var(--lf-muted) !important;
        border-radius: 8px !important;
    }

    html body .btn-delete-bookmark:hover {
        background: #fef2f2 !important;
        border-color: #fecaca !important;
        color: #dc2626 !important;
    }

    /* Empty States (Initial & Filtered) */
    html body #noBookmarksInitial,
    html body #filterEmptyState {
        background: var(--lf-surface) !important;
        border: 1px dashed var(--lf-border-mid) !important;
        color: var(--lf-muted) !important;
    }

    html body #noBookmarksInitial h3,
    html body #filterEmptyState h4 {
        color: var(--lf-text) !important;
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif !important;
    }

    html body #noBookmarksInitial p,
    html body #filterEmptyState p {
        color: var(--lf-muted) !important;
    }

    /* Bookmark Preview Modal (Solid White Light Mode) */
    html body .bm-modal-backdrop {
        background: rgba(15, 23, 42, 0.5) !important;
    }

    html body .bm-modal-card {
        background: var(--lf-white) !important;
        border: 1px solid var(--lf-border) !important;
        border-top: 3px solid var(--lf-teal) !important;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.2) !important;
    }

    html body .bm-modal-header {
        background: var(--lf-surface) !important;
        border-bottom: 1px solid var(--lf-border) !important;
    }

    html body #bmModalSectionTitle {
        color: var(--lf-text) !important;
    }

    html body #bmModalDocTitleText {
        color: var(--lf-teal) !important;
    }

    html body .bm-modal-close {
        background: var(--lf-white) !important;
        border: 1px solid var(--lf-border) !important;
        color: var(--lf-body) !important;
    }

    html body .bm-modal-close:hover {
        background: var(--lf-teal-tint) !important;
        border-color: var(--lf-teal) !important;
        color: var(--lf-teal) !important;
    }

    html body .bm-modal-body {
        background: var(--lf-white) !important;
        color: var(--lf-body) !important;
    }

    html body .bm-modal-footer {
        background: var(--lf-surface) !important;
        border-top: 1px solid var(--lf-border) !important;
    }

    /* ============================================
       MY NOTES WORKSPACE & MODALS
       ============================================ */
    html body .notes-search-input {
        background: var(--lf-surface) !important;
        border: 1px solid var(--lf-border-mid) !important;
        color: var(--lf-text) !important;
        border-radius: 10px !important;
        height: 42px !important;
    }

    html body .notes-search-input::placeholder {
        color: #94a3b8 !important;
    }

    html body .notes-search-input:focus {
        background: var(--lf-white) !important;
        border-color: var(--lf-teal) !important;
        box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.14) !important;
    }

    html body #notesListDashboard .note-dashboard-card {
        background: var(--lf-white) !important;
        border: 1px solid var(--lf-border) !important;
        border-radius: 14px !important;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03) !important;
    }

    html body #notesListDashboard .note-dashboard-card:hover {
        border-color: var(--lf-teal) !important;
        box-shadow: 0 8px 22px rgba(15, 118, 110, 0.08) !important;
    }

    html body #notesListDashboard .note-section-title {
        color: var(--lf-text) !important;
        font-weight: 700 !important;
    }

    html body #notesListDashboard .note-section-title:hover {
        color: var(--lf-teal) !important;
    }

    html body #notesListDashboard .note-doc-subtitle,
    html body #notesListDashboard .note-doc-source,
    html body #notesListDashboard .note-date,
    html body #notesListDashboard .note-linear-date {
        color: var(--lf-muted) !important;
    }

    html body #notesListDashboard .note-text-content {
        color: var(--lf-body) !important;
    }

    html body #notesListDashboard .note-quote-box {
        background: var(--lf-surface) !important;
        border-left: 3px solid var(--lf-teal) !important;
        color: var(--lf-body) !important;
    }

    html body #notesListDashboard .note-type-badge {
        background: var(--lf-teal-tint) !important;
        border: 1px solid var(--lf-teal-border) !important;
        color: var(--lf-teal) !important;
    }

    html body #notesListDashboard .note-card-footer {
        border-top-color: #f1f5f9 !important;
    }

    html body .btn-view-note {
        background: var(--lf-ink) !important;
        border: 1px solid var(--lf-ink) !important;
        color: #ffffff !important;
        border-radius: 9px !important;
        font-weight: 600 !important;
        box-shadow: none !important;
    }

    html body .btn-view-note:hover {
        background: var(--lf-teal) !important;
        border-color: var(--lf-teal) !important;
        color: #ffffff !important;
    }

    html body .btn-action-note {
        background: var(--lf-surface) !important;
        border: 1px solid var(--lf-border-mid) !important;
        color: var(--lf-body) !important;
        border-radius: 8px !important;
    }

    html body .btn-action-note:hover {
        background: var(--lf-teal-tint) !important;
        border-color: var(--lf-teal) !important;
        color: var(--lf-teal) !important;
    }

    html body .btn-action-note.btn-delete-compact:hover {
        background: #fef2f2 !important;
        border-color: #fecaca !important;
        color: #dc2626 !important;
    }

    html body .notes-export-menu {
        background: var(--lf-white) !important;
        border: 1px solid var(--lf-border) !important;
        box-shadow: 0 16px 36px rgba(15, 23, 42, 0.12) !important;
    }

    html body .notes-export-item {
        color: var(--lf-body) !important;
    }

    html body .notes-export-item:hover {
        background: var(--lf-teal-tint) !important;
        color: var(--lf-teal) !important;
    }

    html body .note-quick-edit-textarea {
        background: var(--lf-surface) !important;
        border: 1px solid var(--lf-border-mid) !important;
        color: var(--lf-text) !important;
    }

    /* Notes Empty States */
    html body #noNotesInitial,
    html body #filterEmptyNotesState {
        background: var(--lf-surface) !important;
        border: 1px dashed var(--lf-border-mid) !important;
        color: var(--lf-muted) !important;
    }

    html body #noNotesInitial h3,
    html body #filterEmptyNotesState h4 {
        color: var(--lf-text) !important;
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif !important;
    }

    html body #noNotesInitial p,
    html body #filterEmptyNotesState p {
        color: var(--lf-muted) !important;
    }

    /* Note Preview & Edit Modals */
    html body .note-modal-backdrop {
        background: rgba(15, 23, 42, 0.5) !important;
    }

    html body .note-modal-card {
        background: var(--lf-white) !important;
        border: 1px solid var(--lf-border) !important;
        border-top: 3px solid var(--lf-teal) !important;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.2) !important;
    }

    html body .note-modal-header {
        background: var(--lf-surface) !important;
        border-bottom: 1px solid var(--lf-border) !important;
    }

    html body .note-modal-header h2,
    html body .note-modal-header h3 {
        color: var(--lf-text) !important;
    }

    html body .note-modal-close {
        background: var(--lf-white) !important;
        border: 1px solid var(--lf-border) !important;
        color: var(--lf-body) !important;
    }

    html body .note-modal-close:hover {
        background: var(--lf-teal-tint) !important;
        border-color: var(--lf-teal) !important;
        color: var(--lf-teal) !important;
    }

    html body .note-modal-body {
        background: var(--lf-white) !important;
        color: var(--lf-body) !important;
    }

    html body .note-modal-body textarea,
    html body .note-modal-body input {
        background: var(--lf-surface) !important;
        border: 1px solid var(--lf-border-mid) !important;
        color: var(--lf-text) !important;
    }

    html body .note-modal-footer {
        background: var(--lf-surface) !important;
        border-top: 1px solid var(--lf-border) !important;
    }

    /* ============================================
       DOCUMENT & PUBLICATION LIBRARY (/accounts/library)
       ============================================ */
    html body .library-title {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif !important;
        color: var(--lf-text) !important;
        font-weight: 800 !important;
        letter-spacing: -0.025em !important;
    }

    html body .library-title i {
        color: var(--lf-teal) !important;
    }

    html body .library-subtitle {
        color: var(--lf-muted) !important;
    }

    html body .lib-controls-card {
        background: var(--lf-white) !important;
        border: 1px solid var(--lf-border) !important;
        border-top: 3px solid var(--lf-teal) !important;
        border-radius: 14px !important;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04) !important;
    }

    html body .lib-search-icon {
        color: #64748b !important;
    }

    html body .lib-search-input {
        background: var(--lf-surface) !important;
        border: 1px solid var(--lf-border-mid) !important;
        color: var(--lf-text) !important;
        border-radius: 10px !important;
    }

    html body .lib-search-input::placeholder {
        color: #94a3b8 !important;
    }

    html body .lib-search-input:focus {
        background: var(--lf-white) !important;
        border-color: var(--lf-teal) !important;
        box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.14) !important;
    }

    html body select.lib-search-input option {
        background: var(--lf-white) !important;
        color: var(--lf-text) !important;
    }

    html body .category-pill {
        background: var(--lf-surface) !important;
        border: 1px solid var(--lf-border) !important;
        color: var(--lf-body) !important;
        font-weight: 600 !important;
    }

    html body .category-pill:hover {
        background: var(--lf-teal-tint) !important;
        border-color: var(--lf-teal) !important;
        color: var(--lf-teal) !important;
    }

    html body .category-pill.active {
        background: var(--lf-teal) !important;
        border-color: var(--lf-teal) !important;
        color: #ffffff !important;
        box-shadow: none !important;
    }

    html body .pdf-card {
        background: var(--lf-white) !important;
        border: 1px solid var(--lf-border) !important;
        border-radius: 14px !important;
        padding: 18px 20px 16px !important;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04) !important;
    }

    html body .pdf-card:hover {
        border-color: var(--lf-teal) !important;
        box-shadow: 0 10px 26px rgba(15, 118, 110, 0.09) !important;
    }

    html body .pdf-icon-badge {
        width: 40px !important;
        height: 40px !important;
        border-radius: 10px !important;
        font-size: 18px !important;
        background: #fef2f2 !important;
        border: 1px solid #fecaca !important;
        color: #dc2626 !important;
    }

    html body .pdf-category-tag {
        background: var(--lf-teal-tint) !important;
        border: 1px solid var(--lf-teal-border) !important;
        color: var(--lf-teal) !important;
    }

    html body .pdf-title {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif !important;
        font-size: 15px !important;
        color: var(--lf-text) !important;
        font-weight: 800 !important;
    }

    html body .pdf-desc {
        color: var(--lf-muted) !important;
        font-size: 12.5px !important;
        margin-bottom: 12px !important;
    }

    html body .pdf-meta-row {
        color: var(--lf-muted) !important;
        border-top-color: #f1f5f9 !important;
    }

    html body .pdf-meta-row i {
        color: var(--lf-teal) !important;
    }

    html body .pdf-permission-badge.perm-downloadable {
        background: #dcfce7 !important;
        border: 1px solid #bbf7d0 !important;
        color: #15803d !important;
    }

    html body .pdf-permission-badge.perm-readonly {
        background: var(--lf-teal-tint) !important;
        border: 1px solid var(--lf-teal-border) !important;
        color: var(--lf-teal) !important;
    }

    html body .btn-read-pdf {
        background: var(--lf-ink) !important;
        border: 1px solid var(--lf-ink) !important;
        color: #ffffff !important;
        border-radius: 10px !important;
        font-weight: 700 !important;
        box-shadow: none !important;
    }

    html body .btn-read-pdf:hover {
        background: var(--lf-teal) !important;
        border-color: var(--lf-teal) !important;
        color: #ffffff !important;
        transform: none !important;
    }

    html body .btn-download-pdf {
        background: var(--lf-teal-tint) !important;
        border: 1px solid var(--lf-teal-border) !important;
        color: var(--lf-teal) !important;
        border-radius: 10px !important;
    }

    html body .btn-download-pdf:hover {
        background: var(--lf-teal) !important;
        border-color: var(--lf-teal) !important;
        color: #ffffff !important;
    }

    html body .btn-download-disabled {
        background: #f1f5f9 !important;
        border: 1px solid var(--lf-border) !important;
        color: #94a3b8 !important;
        border-radius: 10px !important;
    }

    /* PDF Viewer Modal (Light Top Bar) */
    html body .pdf-modal-backdrop {
        background: rgba(15, 23, 42, 0.55) !important;
    }

    html body .pdf-modal-container {
        background: var(--lf-white) !important;
        border: 1px solid var(--lf-border) !important;
        box-shadow: 0 24px 64px rgba(15, 23, 42, 0.25) !important;
    }

    html body .pdf-modal-header {
        background: var(--lf-white) !important;
        border-bottom: 1px solid var(--lf-border) !important;
    }

    html body #modalPdfTitle {
        color: var(--lf-text) !important;
    }

    html body .modal-btn-icon {
        background: var(--lf-surface) !important;
        border: 1px solid var(--lf-border) !important;
        color: var(--lf-body) !important;
    }

    html body .modal-btn-icon:hover {
        background: var(--lf-teal-tint) !important;
        border-color: var(--lf-teal) !important;
        color: var(--lf-teal) !important;
    }

    /* ============================================
       LEGAL DOCUMENT CATEGORIES (/accounts/categories)
       ============================================ */
    html body .cat-title {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif !important;
        color: var(--lf-text) !important;
        font-weight: 800 !important;
        letter-spacing: -0.025em !important;
    }

    html body .cat-title i {
        color: var(--lf-teal) !important;
    }

    html body .cat-subtitle {
        color: var(--lf-muted) !important;
    }

    html body .global-search-card {
        background: var(--lf-white) !important;
        border: 1px solid var(--lf-border) !important;
        border-top: 3px solid var(--lf-teal) !important;
        border-radius: 14px !important;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04) !important;
    }

    html body .global-search-icon {
        color: #64748b !important;
    }

    html body .global-search-input {
        background: var(--lf-surface) !important;
        border: 1px solid var(--lf-border-mid) !important;
        color: var(--lf-text) !important;
        border-radius: 10px !important;
    }

    html body .global-search-input::placeholder {
        color: #94a3b8 !important;
    }

    html body .global-search-input:focus {
        background: var(--lf-white) !important;
        border-color: var(--lf-teal) !important;
        box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.14) !important;
    }

    html body .global-search-btn {
        background: var(--lf-ink) !important;
        border: 1px solid var(--lf-ink) !important;
        color: #ffffff !important;
        border-radius: 10px !important;
        font-weight: 700 !important;
        box-shadow: none !important;
    }

    html body .global-search-btn:hover {
        background: var(--lf-teal) !important;
        border-color: var(--lf-teal) !important;
    }

    html body .breakdown-pill {
        background: var(--lf-surface) !important;
        border: 1px solid var(--lf-border) !important;
        color: var(--lf-body) !important;
    }

    html body .breakdown-pill:hover {
        background: var(--lf-teal-tint) !important;
        border-color: var(--lf-teal) !important;
        color: var(--lf-teal) !important;
    }

    html body .breakdown-pill.active {
        background: var(--lf-teal) !important;
        border-color: var(--lf-teal) !important;
        color: #ffffff !important;
    }

    html body .breakdown-pill.active i {
        color: #ffffff !important;
    }

    html body .hierarchy-banner {
        background: var(--lf-white) !important;
        border: 1px solid var(--lf-border) !important;
        border-left: 4px solid var(--lf-teal) !important;
        border-radius: 14px !important;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03) !important;
    }

    html body .hierarchy-pill {
        background: var(--lf-teal-tint) !important;
        border: 1px solid var(--lf-teal-border) !important;
        color: var(--lf-teal) !important;
        font-weight: 700 !important;
    }

    html body .cat-card {
        background: var(--lf-white) !important;
        border: 1px solid var(--lf-border) !important;
        border-radius: 16px !important;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04) !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
    }

    html body .cat-card:hover {
        border-color: var(--lf-teal) !important;
        box-shadow: 0 12px 28px rgba(15, 118, 110, 0.1) !important;
    }

    html body .cat-icon-wrap {
        box-shadow: none !important;
    }

    html body .cat-card-title {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif !important;
        color: var(--lf-text) !important;
        font-weight: 800 !important;
    }

    html body .cat-card-desc {
        color: var(--lf-muted) !important;
    }

    html body .cat-card-footer {
        border-top: 1px solid #f1f5f9 !important;
    }

    html body .cat-count-badge {
        color: var(--lf-muted) !important;
    }

    html body .cat-action-btn {
        background: var(--lf-ink) !important;
        color: #ffffff !important;
        box-shadow: none !important;
    }

    html body .cat-card:hover .cat-action-btn {
        background: var(--lf-teal) !important;
        filter: none !important;
    }

    /* Categories Global Search Result Cards */
    html body .doc-search-card {
        background: var(--lf-white) !important;
        border: 1px solid var(--lf-border) !important;
        border-radius: 14px !important;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04) !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
    }

    html body .doc-search-card:hover {
        border-color: var(--lf-teal) !important;
        box-shadow: 0 10px 24px rgba(15, 118, 110, 0.09) !important;
    }

    html body .doc-title {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif !important;
        color: var(--lf-text) !important;
    }

    html body .doc-citation {
        color: var(--lf-teal) !important;
    }

    html body .doc-desc {
        color: var(--lf-muted) !important;
    }

    html body .doc-footer {
        border-top: 1px solid #f1f5f9 !important;
    }

    html body .doc-btn-primary {
        background: var(--lf-ink) !important;
        color: #ffffff !important;
    }

    html body .doc-btn-primary:hover {
        background: var(--lf-teal) !important;
    }

    html body .doc-btn-secondary {
        background: var(--lf-surface) !important;
        border: 1px solid var(--lf-border-mid) !important;
        color: var(--lf-body) !important;
    }

    html body .doc-btn-secondary:hover {
        background: var(--lf-teal-tint) !important;
        border-color: var(--lf-teal) !important;
        color: var(--lf-teal) !important;
    }

    /* ============================================
       MY DOWNLOADS & SHARED DASHBOARD TABLES
       ============================================ */
    html body .sub-tab-btn {
        background: var(--lf-surface) !important;
        border: 1px solid var(--lf-border) !important;
        color: var(--lf-body) !important;
        border-radius: 9px !important;
        font-weight: 600 !important;
    }

    html body .sub-tab-btn:hover {
        background: var(--lf-teal-tint) !important;
        border-color: var(--lf-teal) !important;
        color: var(--lf-teal) !important;
    }

    html body .sub-tab-btn.active {
        background: var(--lf-teal) !important;
        border-color: var(--lf-teal) !important;
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(15, 118, 110, 0.2) !important;
    }

    html body .sub-tab-btn span[style*="rgba(255,255,255"] {
        background: rgba(15, 23, 42, 0.08) !important;
        color: inherit !important;
    }

    html body .sub-tab-btn.active span[style*="rgba(255,255,255"] {
        background: rgba(255, 255, 255, 0.22) !important;
        color: #ffffff !important;
    }

    html body .table-responsive {
        border: 1px solid var(--lf-border) !important;
        border-radius: 12px !important;
        background: var(--lf-white) !important;
        overflow-x: auto !important;
    }

    html body .dashboard-table {
        width: 100% !important;
        border-collapse: collapse !important;
        background: var(--lf-white) !important;
    }

    html body .dashboard-table thead th {
        background: var(--lf-surface) !important;
        color: var(--lf-muted) !important;
        border-bottom: 1px solid var(--lf-border) !important;
        font-size: 11px !important;
        font-weight: 700 !important;
        letter-spacing: 0.06em !important;
        text-transform: uppercase !important;
        padding: 13px 16px !important;
    }

    html body .dashboard-table tbody td {
        color: var(--lf-body) !important;
        border-bottom: 1px solid #f1f5f9 !important;
        padding: 14px 16px !important;
        background: transparent !important;
    }

    html body .dashboard-table tbody tr:hover td {
        background: var(--lf-teal-tint) !important;
    }

    html body .dashboard-table tbody td a {
        color: var(--lf-text) !important;
        font-weight: 600 !important;
    }

    html body .dashboard-table tbody td a:hover {
        color: var(--lf-teal) !important;
    }

    html body .btn-action-danger {
        background: #fef2f2 !important;
        border: 1px solid #fecaca !important;
        color: #dc2626 !important;
        border-radius: 8px !important;
        font-weight: 600 !important;
    }

    html body .btn-action-danger:hover {
        background: #dc2626 !important;
        border-color: #dc2626 !important;
        color: #ffffff !important;
    }

    html body .alert-banner-success {
        background: var(--lf-teal-tint) !important;
        border: 1px solid var(--lf-teal-border) !important;
        color: var(--lf-teal) !important;
        border-radius: 10px !important;
    }

    /* ============================================
       SUBSCRIPTION PLANS (/subscription)
       ============================================ */
    html body .subscription-container {
        padding: 0 0 24px !important;
    }

    html body .sub-header-hero {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        flex-wrap: wrap !important;
        gap: 14px !important;
        text-align: center !important;
        margin-bottom: 26px !important;
    }

    html body .sub-hero-left {
        max-width: 680px !important;
        margin: 0 auto !important;
        text-align: center !important;
    }

    html body .sub-pill-badge {
        background: var(--lf-teal-tint) !important;
        border: 1px solid var(--lf-teal-border) !important;
        color: var(--lf-teal) !important;
        padding: 4px 12px !important;
        font-size: 11px !important;
        margin-bottom: 8px !important;
    }

    html body .sub-hero-title {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif !important;
        font-size: 24px !important;
        color: var(--lf-text) !important;
        font-weight: 800 !important;
        margin-bottom: 4px !important;
        line-height: 1.25 !important;
    }

    html body .sub-hero-title span {
        background: none !important;
        -webkit-text-fill-color: var(--lf-teal) !important;
        color: var(--lf-teal) !important;
    }

    html body .sub-hero-desc {
        color: var(--lf-muted) !important;
        font-size: 13.5px !important;
        margin: 0 auto !important;
        line-height: 1.5 !important;
    }

    html body .sub-hero-payments {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        flex-wrap: wrap !important;
        gap: 8px !important;
    }

    html body .sub-pay-chip {
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
        padding: 6px 11px !important;
        border-radius: 8px !important;
        background: var(--lf-white) !important;
        border: 1px solid var(--lf-border) !important;
        color: var(--lf-body) !important;
        font-size: 12px !important;
        font-weight: 600 !important;
    }

    html body .sub-pay-chip i {
        color: var(--lf-teal) !important;
        font-size: 12px !important;
    }

    html body .pricing-grid {
        gap: 18px !important;
        margin-bottom: 24px !important;
    }

    html body .current-plan-card,
    html body .collaborator-billing-banner {
        background: var(--lf-white) !important;
        border: 1px solid var(--lf-border) !important;
        border-left: 4px solid var(--lf-teal) !important;
        box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04) !important;
        padding: 16px 20px !important;
        margin-bottom: 20px !important;
    }

    html body .current-plan-icon,
    html body .collab-banner-icon {
        background: var(--lf-teal-tint) !important;
        border: 1px solid var(--lf-teal-border) !important;
        color: var(--lf-teal) !important;
    }

    html body .current-plan-info h4,
    html body .collab-banner-text h4 {
        color: var(--lf-text) !important;
    }

    html body .current-plan-info p,
    html body .collab-banner-text p {
        color: var(--lf-muted) !important;
    }

    html body .pricing-card {
        background: var(--lf-white) !important;
        border: 1px solid var(--lf-border) !important;
        border-radius: 16px !important;
        padding: 22px 20px 20px !important;
        box-shadow: 0 6px 22px rgba(15, 23, 42, 0.04) !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
    }

    html body .pricing-card:hover {
        border-color: var(--lf-teal) !important;
        box-shadow: 0 14px 32px rgba(15, 118, 110, 0.1) !important;
        transform: translateY(-2px) !important;
    }

    html body .pricing-card.is-popular {
        background: var(--lf-white) !important;
        border: 2px solid var(--lf-teal) !important;
        box-shadow: 0 12px 28px rgba(15, 118, 110, 0.1) !important;
        transform: none !important;
    }

    html body .pricing-card.is-popular:hover {
        transform: translateY(-2px) !important;
    }

    html body .pricing-card.is-current {
        background: var(--lf-white) !important;
        border: 2px solid #10b981 !important;
        box-shadow: 0 10px 28px rgba(16, 185, 129, 0.12) !important;
    }

    html body .popular-badge {
        background: var(--lf-teal) !important;
        border: 1px solid var(--lf-teal) !important;
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(15, 118, 110, 0.28) !important;
    }

    html body .pricing-header {
        border-bottom: 1px solid #f1f5f9 !important;
        margin-bottom: 14px !important;
        padding-bottom: 14px !important;
    }

    html body .plan-head-top-row {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        gap: 8px !important;
        margin-bottom: 10px !important;
    }

    html body .plan-seat-pill {
        display: inline-flex !important;
        align-items: center !important;
        gap: 5px !important;
        padding: 3px 9px !important;
        border-radius: 999px !important;
        font-size: 11px !important;
        font-weight: 700 !important;
        white-space: nowrap !important;
    }

    html body .plan-seat-pill.is-solo {
        background: var(--lf-surface) !important;
        border: 1px solid var(--lf-border) !important;
        color: var(--lf-body) !important;
    }

    html body .plan-seat-pill.is-team {
        background: var(--lf-teal-tint) !important;
        border: 1px solid var(--lf-teal-border) !important;
        color: var(--lf-teal) !important;
    }

    html body .plan-tag-custom {
        background: var(--lf-teal-tint) !important;
        border: 1px solid var(--lf-teal-border) !important;
        color: var(--lf-teal) !important;
    }

    html body .plan-name {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif !important;
        font-size: 18px !important;
        color: var(--lf-text) !important;
        margin-bottom: 0 !important;
    }

    html body .plan-price-wrap {
        display: flex !important;
        align-items: baseline !important;
        flex-wrap: wrap !important;
        gap: 5px !important;
        margin-bottom: 0 !important;
    }

    html body .plan-currency {
        color: var(--lf-teal) !important;
        font-size: 15px !important;
    }

    html body .plan-amount {
        color: var(--lf-text) !important;
        font-size: 30px !important;
    }

    html body .plan-duration {
        color: var(--lf-muted) !important;
        font-size: 12px !important;
    }

    html body .feature-highlight-box {
        background: var(--lf-teal-tint) !important;
        border: 1px solid var(--lf-teal-border) !important;
        color: var(--lf-teal) !important;
        padding: 8px 12px !important;
        margin-bottom: 14px !important;
        font-size: 12px !important;
    }

    html body .feature-highlight-box i {
        color: var(--lf-teal) !important;
    }

    html body .plan-features {
        gap: 9px !important;
        margin-bottom: 20px !important;
    }

    html body .plan-features li {
        color: var(--lf-body) !important;
        font-size: 13px !important;
        gap: 9px !important;
    }

    html body .plan-features li strong {
        color: var(--lf-text) !important;
    }

    html body .plan-features li i.icon-check {
        color: var(--lf-teal) !important;
        font-size: 13.5px !important;
    }

    html body .btn-purchase {
        background: var(--lf-ink) !important;
        border: 1px solid var(--lf-ink) !important;
        color: #ffffff !important;
        border-radius: 10px !important;
        height: 42px !important;
        padding: 0 16px !important;
        font-size: 13.5px !important;
        box-shadow: none !important;
    }

    html body .btn-purchase:hover {
        background: var(--lf-teal) !important;
        border-color: var(--lf-teal) !important;
        color: #ffffff !important;
        box-shadow: 0 6px 16px rgba(15, 118, 110, 0.22) !important;
    }

    html body .pricing-card.is-popular .btn-purchase {
        background: var(--lf-teal) !important;
        border-color: var(--lf-teal) !important;
        color: #ffffff !important;
    }

    html body .pricing-card.is-popular .btn-purchase:hover {
        background: var(--lf-teal-hover) !important;
        border-color: var(--lf-teal-hover) !important;
    }

    html body .btn-purchase.is-current-plan,
    html body .btn-purchase.is-current-plan:disabled {
        background: #dcfce7 !important;
        border-color: #bbf7d0 !important;
        color: #15803d !important;
    }

    html body .btn-purchase.btn-downgrade {
        background: var(--lf-surface) !important;
        border: 1px solid var(--lf-border-mid) !important;
        color: var(--lf-text) !important;
    }

    html body .btn-purchase.btn-downgrade:hover {
        background: var(--lf-teal-tint) !important;
        border-color: var(--lf-teal) !important;
        color: var(--lf-teal) !important;
    }

    html body .sub-trust-bar {
        background: var(--lf-white) !important;
        border: 1px solid var(--lf-border) !important;
        border-radius: 14px !important;
        padding: 16px 20px !important;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04) !important;
    }

    html body .trust-icon {
        width: 36px !important;
        height: 36px !important;
        border-radius: 9px !important;
        font-size: 15px !important;
        background: var(--lf-teal-tint) !important;
        border: 1px solid var(--lf-teal-border) !important;
        color: var(--lf-teal) !important;
    }

    html body .trust-title {
        color: var(--lf-text) !important;
        font-size: 13px !important;
    }

    html body .trust-sub {
        color: var(--lf-muted) !important;
        font-size: 11.5px !important;
    }

    /* ============================================
       TEAM WORKSPACE & COLLABORATION (/team)
       ============================================ */
    html body .team-pill-badge {
        background: var(--lf-teal-tint) !important;
        border: 1px solid var(--lf-teal-border) !important;
        color: var(--lf-teal) !important;
    }

    html body .team-title {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif !important;
        color: var(--lf-text) !important;
        font-weight: 800 !important;
    }

    html body .team-subtitle {
        color: var(--lf-muted) !important;
    }

    html body .team-card {
        background: var(--lf-white) !important;
        border: 1px solid var(--lf-border) !important;
        border-top: 3px solid var(--lf-teal) !important;
        border-radius: 16px !important;
        box-shadow: 0 6px 22px rgba(15, 23, 42, 0.04) !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
    }

    html body .team-card-title {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif !important;
        color: var(--lf-text) !important;
    }

    html body .seats-meter-wrap {
        background: var(--lf-surface) !important;
        border: 1px solid var(--lf-border) !important;
    }

    html body .progress-bar-bg {
        background: #e2e8f0 !important;
    }

    html body .progress-bar-fill {
        background: var(--lf-teal) !important;
    }

    html body .member-table th {
        background: var(--lf-surface) !important;
        color: var(--lf-muted) !important;
        border-bottom: 1px solid var(--lf-border) !important;
    }

    html body .member-table td {
        color: var(--lf-body) !important;
        border-bottom: 1px solid #f1f5f9 !important;
    }

    html body .btn-team-secondary {
        background: var(--lf-surface) !important;
        border: 1px solid var(--lf-border-mid) !important;
        color: var(--lf-text) !important;
    }

    html body .btn-team-secondary:hover {
        background: var(--lf-teal-tint) !important;
        border-color: var(--lf-teal) !important;
        color: var(--lf-teal) !important;
    }

    html body .btn-team-danger {
        background: #fef2f2 !important;
        border: 1px solid #fecaca !important;
        color: #dc2626 !important;
    }

    html body .btn-team-danger:hover {
        background: #dc2626 !important;
        border-color: #dc2626 !important;
        color: #ffffff !important;
    }

    html body .team-card input[type="email"],
    html body .team-card input[type="text"],
    html body .team-card select {
        background: var(--lf-surface) !important;
        border: 1px solid var(--lf-border-mid) !important;
        color: var(--lf-text) !important;
        border-radius: 10px !important;
    }

    /* Mobile Header Brand Text */
    html body .mobile-brand-header span {
        color: var(--lf-text) !important;
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif !important;
    }

    @media (max-width: 1120px) {
        .lf-quick-library-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 768px) {
        html body .main-content-area,
        html body .sidebar.collapsed ~ .main-content-area {
            margin-left: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
            min-width: 0 !important;
        }
        html body .top-header {
            padding: 0 14px !important;
        }
        html body .dashboard-content {
            padding: 16px 14px 32px !important;
        }
        html body .content-card {
            padding: 18px 14px !important;
            border-radius: 14px !important;
        }
        html body .welcome-account-card,
        html body .dashboard-chatroom-card {
            padding: 18px 16px !important;
        }
        html body .dashboard-chatroom-card {
            margin-top: 32px !important;
        }
        .lf-quick-library-grid {
            grid-template-columns: 1fr;
            gap: 12px;
        }
    }

    @media (max-width: 767px) {
        html body .lf-dash-section-head,
        html body .lf-quick-library-grid,
        html body .welcome-meta-item.lf-meta-trial-item {
            display: none !important;
        }

        html body .dashboard-content {
            padding-top: 8px !important;
        }

        html body .welcome-account-card {
            padding-top: 4px !important;
            padding-bottom: 12px !important;
        }

        html body .lf-mobile-trial-top {
            display: flex !important;
            flex-direction: column !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 6px !important;
            width: 100% !important;
            margin-top: 0 !important;
            margin-bottom: 10px !important;
        }

        html body .lf-mobile-trial-row {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 8px !important;
            flex-wrap: wrap !important;
        }

        html body .lf-mobile-tier-row {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 100% !important;
        }

        html body .lf-welcome-email-row .lf-demo-account-pill {
            display: none !important;
        }

        html body .lf-mobile-trial-top .meta-label {
            font-size: 10px !important;
            font-weight: 700 !important;
            letter-spacing: 0.06em !important;
            text-transform: uppercase !important;
            color: var(--lf-muted) !important;
            margin: 0 !important;
            white-space: nowrap !important;
        }

        html body .lf-mobile-trial-top .type-badge.trial-badge {
            display: inline-flex !important;
            align-items: center !important;
            gap: 6px !important;
            padding: 4px 10px !important;
            border-radius: 999px !important;
            background: var(--lf-surface) !important;
            border: 1px solid var(--lf-border-mid) !important;
            color: var(--lf-text) !important;
            text-decoration: none !important;
        }

        html body .lf-mobile-trial-top a.type-badge.trial-badge.is-sub-badge {
            background: rgba(16, 185, 129, 0.12) !important;
            border-color: rgba(16, 185, 129, 0.35) !important;
        }

        html body .lf-mobile-trial-top a.type-badge.trial-badge.is-upgrade-badge {
            background: rgba(15, 118, 110, 0.1) !important;
            border-color: rgba(15, 118, 110, 0.32) !important;
        }

        html body .lf-mobile-trial-top .lf-trial-days-text {
            font-size: 11.5px !important;
            font-weight: 700 !important;
            color: var(--lf-text) !important;
            white-space: nowrap !important;
        }

        html body .lf-mobile-trial-top .demo-status-badge {
            font-size: 9.5px !important;
            padding: 2px 7px !important;
            margin-left: 0 !important;
            white-space: nowrap !important;
        }

        html body .dashboard-chatroom-card {
            margin-top: 32px !important;
        }

        html body .welcome-meta-row {
            display: flex !important;
            flex-wrap: nowrap !important;
            align-items: flex-start !important;
            justify-content: flex-start !important;
            gap: 14px !important;
            width: 100% !important;
            overflow-x: auto !important;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        html body .welcome-meta-row::-webkit-scrollbar {
            display: none;
        }

        html body .welcome-meta-item {
            flex: 0 1 auto !important;
            min-width: 0 !important;
            gap: 4px !important;
        }

        html body .welcome-meta-item .meta-label {
            font-size: 9.5px !important;
            letter-spacing: 0.45px !important;
        }

        html body .welcome-meta-item .type-badge {
            padding: 4px 10px !important;
            font-size: 11.5px !important;
            gap: 5px !important;
        }

        html body .welcome-meta-item .type-badge.trial-badge {
            padding: 3px 6px !important;
            gap: 4px !important;
        }

        html body .welcome-meta-item .countdown-ring.ring-sm {
            width: 20px !important;
            height: 20px !important;
        }

        html body .welcome-meta-item .countdown-ring.ring-sm .ring-days {
            font-size: 8.5px !important;
        }

        html body .welcome-meta-item .countdown-ring.ring-sm .ring-label {
            display: none !important;
        }

        html body .welcome-meta-item .type-badge.trial-badge .lf-trial-days-text {
            font-size: 10px !important;
        }

        html body .welcome-meta-item .demo-status-badge {
            font-size: 8.5px !important;
            padding: 2px 5px !important;
            margin-left: 0 !important;
        }

        html body .sub-hero-title {
            font-size: 19px !important;
            line-height: 1.25 !important;
        }
    }

    @media (max-width: 480px) {
        html body .sub-hero-title {
            font-size: 17.5px !important;
            line-height: 1.25 !important;
        }

        html body .welcome-text .lf-welcome-email-row {
            gap: 6px !important;
        }

        html body .welcome-text .lf-welcome-email-text {
            font-size: 12.5px !important;
        }

        html body .lf-demo-account-pill {
            font-size: 8.5px !important;
            padding: 2px 6px !important;
        }
    }

    @media (max-width: 420px) {
        html body .welcome-meta-item .demo-status-badge i {
            display: none !important;
        }
    }
</style>
