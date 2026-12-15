<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pricing — Students, Researcher &amp; Lawyer | Legals Forum</title>

    <!-- Favicons -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('logo/favicon/apple-touch-icon.png') }}?v=gavel">
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo/favicon/favicon.svg') }}?v=gavel">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('logo/favicon/favicon-32x32.png') }}?v=gavel">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('logo/favicon/favicon-16x16.png') }}?v=gavel">
    <link rel="manifest" href="{{ asset('logo/favicon/site.webmanifest') }}?v=gavel">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --ink-950: #11141f;
            --ink-900: #161925;
            --ink-850: #1c2030;
            --surface-white: #ffffff;
            --surface-muted: #f8fafc;
            --surface-subtle: #f1f5f9;
            --border-light: #e2e8f0;
            --border-light-hover: #cbd5e1;
            --brand-primary: #0f766e;
            --brand-primary-hover: #0d645d;
            --brand-emerald: #10b981;
            --brand-rose: #e11d48;
            --text-dark: #0f172a;
            --text-body: #475569;
            --text-muted: #64748b;
            --text-muted-light: #64748b;
            --text-primary: #0f172a;
            --text-secondary: #475569;
            --accent: #0f766e;
            --accent-light: #10b981;
            --rose: #e11d48;
            --container: 1200px;
            --font-sans: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            --font-display: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            overflow-x: hidden;
            width: 100%;
        }

        body {
            font-family: var(--font-sans);
            background-color: var(--lf-textile-color, #e4ecef);
            background-image: var(--lf-textile-image);
            color: var(--text-dark);
            min-height: 100vh;
            padding-top: 65px;
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* ============================================
           TOP NAVIGATION (SOLID WHITE HEADER)
           ============================================ */
        .nav-wrap {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            width: 100%;
            z-index: 1000;
            background: var(--surface-white) !important;
            border-bottom: 1px solid var(--border-light) !important;
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
            transition: box-shadow 0.2s ease;
        }

        .nav-wrap.scrolled {
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.06);
        }

        .nav-inner {
            max-width: var(--container);
            margin: 0 auto;
            padding: 14px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .nav-logo {
            display: inline-flex !important;
            align-items: center !important;
            gap: 11px !important;
            text-decoration: none !important;
            flex-shrink: 0;
        }

        .nav-logo-mark {
            width: 36px !important;
            height: 36px !important;
            border-radius: 9px !important;
            background: var(--brand-primary) !important;
            color: #ffffff !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            font-size: 16px !important;
            flex-shrink: 0;
            box-shadow: none !important;
        }

        .nav-logo-mark i {
            color: #ffffff !important;
            -webkit-text-fill-color: #ffffff !important;
            background: none !important;
            font-size: 16px !important;
            line-height: 1 !important;
            margin: 0 !important;
        }

        .nav-logo-text {
            font-family: var(--font-display) !important;
            font-size: 18px !important;
            font-weight: 800 !important;
            color: var(--text-dark) !important;
            background: none !important;
            -webkit-background-clip: initial !important;
            -webkit-text-fill-color: var(--text-dark) !important;
            letter-spacing: -0.02em !important;
            line-height: 1 !important;
        }

        /* Desktop menu links override for solid white header */
        .nav-menu-links-premium {
            display: flex;
            align-items: center;
            gap: 4px;
            flex-wrap: nowrap;
        }

        .nav-menu-links-premium a,
        .nav-menu-links-premium .nav-link-btn {
            font-size: 13.5px;
            font-weight: 600;
            color: #0f172a !important;
            padding: 8px 13px;
            border-radius: 8px;
            background: transparent;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: background-color 0.15s ease, color 0.15s ease;
            white-space: nowrap;
        }

        .nav-menu-links-premium a:hover,
        .nav-menu-links-premium .nav-link-btn:hover,
        .nav-menu-links-premium .nav-link-btn.active {
            color: var(--brand-primary) !important;
            background: var(--surface-subtle) !important;
        }

        .nav-link-dropdown {
            position: relative;
        }

        .nav-wrap .nav-dropdown-menu,
        .nav-wrap .nav-sub-dropdown-menu {
            background: var(--surface-white) !important;
            border: 1px solid var(--border-light) !important;
            border-radius: 12px !important;
            padding: 6px !important;
            box-shadow: 0 14px 36px rgba(15, 23, 42, 0.12) !important;
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
        }

        .nav-wrap .nav-dropdown-menu {
            position: absolute;
            top: calc(100% + 8px);
            left: 0;
            min-width: 220px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-6px);
            transition: opacity 0.18s ease, transform 0.18s ease, visibility 0.18s ease;
            z-index: 120;
        }

        .nav-link-dropdown:hover .nav-dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .nav-wrap .nav-dropdown-menu a,
        .nav-wrap .nav-sub-dropdown-trigger,
        .nav-wrap .nav-sub-dropdown-menu a {
            display: flex !important;
            align-items: center;
            gap: 9px;
            padding: 9px 12px !important;
            border-radius: 8px !important;
            font-size: 13.5px !important;
            font-weight: 500 !important;
            color: var(--text-body) !important;
            background: transparent !important;
            width: 100%;
            text-align: left;
        }

        .nav-wrap .nav-dropdown-menu a:hover,
        .nav-wrap .nav-sub-dropdown-trigger:hover,
        .nav-wrap .nav-sub-dropdown-menu a:hover {
            color: var(--text-dark) !important;
            background: var(--surface-subtle) !important;
        }

        .nav-dropdown-divider {
            height: 1px;
            background: var(--border-light);
            margin: 6px 4px;
        }

        .nav-auth {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .btn-nav-ghost {
            font-size: 13.5px;
            font-weight: 600;
            color: var(--text-body);
            padding: 9px 15px;
            border-radius: 8px;
            border: 1px solid transparent;
            background: transparent;
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease;
            white-space: nowrap;
        }

        .btn-nav-ghost:hover {
            color: var(--text-dark);
            background: var(--surface-subtle);
        }

        .btn-nav-ghost.is-active {
            background: #f0fdfa;
            color: var(--brand-primary);
            font-weight: 700;
        }

        .btn-nav-outline {
            font-size: 13.5px;
            font-weight: 600;
            color: var(--text-dark);
            padding: 9px 16px;
            border-radius: 8px;
            border: 1px solid var(--border-light);
            background: var(--surface-white);
            cursor: pointer;
            transition: border-color 0.15s ease, background-color 0.15s ease;
            white-space: nowrap;
        }

        .btn-nav-outline:hover {
            background: var(--surface-muted);
            border-color: var(--border-light-hover);
        }

        .nav-guest-label {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 13.5px;
            font-weight: 600;
            color: var(--text-body);
            padding: 0 4px 0 12px;
            border-left: 1px solid var(--border-light);
            background: transparent;
            cursor: default;
            user-select: none;
            pointer-events: none;
            white-space: nowrap;
        }

        .nav-guest-label i {
            color: var(--brand-primary);
            font-size: 13px;
        }

        .btn-nav-solid {
            font-size: 13.5px;
            font-weight: 600;
            color: #ffffff !important;
            padding: 9px 18px;
            border-radius: 8px;
            border: 1px solid var(--ink-900);
            background: var(--ink-900);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            transition: background-color 0.15s ease, border-color 0.15s ease;
            white-space: nowrap;
        }

        .btn-nav-solid:hover {
            background: var(--brand-primary);
            border-color: var(--brand-primary);
        }

        /* Logged-in user dropdown */
        .nav-user-dropdown {
            position: relative;
        }

        .nav-user-btn {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 5px 12px 5px 6px;
            border-radius: 999px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #0f172a;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            font-size: 13.5px;
            font-weight: 700;
            line-height: 1;
            cursor: pointer;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
            transition: background-color 0.16s ease, border-color 0.16s ease, box-shadow 0.16s ease, color 0.16s ease;
        }

        .nav-user-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #0f766e;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.02em;
            flex-shrink: 0;
        }

        .nav-user-name {
            color: #0f172a;
            max-width: 140px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .nav-user-chevron {
            font-size: 10px;
            color: #64748b;
            transition: transform 0.2s ease, color 0.16s ease;
        }

        .nav-user-btn:hover,
        .nav-user-dropdown.active .nav-user-btn {
            background: #f0fdfa;
            border-color: #0f766e;
            box-shadow: 0 4px 12px rgba(15, 118, 110, 0.12);
        }

        .nav-user-btn:hover .nav-user-chevron,
        .nav-user-dropdown.active .nav-user-chevron {
            color: #0f766e;
        }

        .nav-user-dropdown.active .nav-user-chevron {
            transform: rotate(180deg);
        }

        .nav-user-dropdown .nav-dropdown-menu {
            left: auto;
            right: 0;
            min-width: 210px;
        }

        .nav-user-dropdown.active .nav-dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .nav-user-dropdown .logout-link {
            color: var(--brand-rose) !important;
        }

        .mobile-nav-right {
            display: none;
            align-items: center;
            gap: 10px;
        }

        .nav-mobile-toggle {
            background: transparent;
            border: none;
            color: var(--text-dark);
            width: auto;
            height: auto;
            padding: 6px 8px;
            border-radius: 8px;
            font-size: 22px;
            line-height: 1;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .mobile-user-role-badge {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.12);
        }

        /* Mobile Nav Drawer (Crisp Solid White Sheet) */
        .mobile-nav-panel {
            position: fixed;
            inset: 0;
            z-index: 100005;
            background: #ffffff;
            color: var(--text-dark);
            display: flex;
            flex-direction: column;
            align-items: stretch;
            justify-content: flex-start;
            padding: 0;
            overflow-y: auto;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transform: translateX(24px);
            transition: opacity 0.22s ease, transform 0.22s ease, visibility 0.22s ease;
        }

        .mobile-nav-panel.open {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
            transform: translateX(0);
        }

        .mobile-drawer-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 18px;
            border-bottom: 1px solid var(--border-light);
            background: #ffffff;
            flex-shrink: 0;
        }

        .mobile-nav-close {
            position: static;
            width: 38px;
            height: 38px;
            border-radius: 9px;
            background: var(--surface-subtle);
            border: 1px solid var(--border-light);
            color: var(--text-dark);
            font-size: 16px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .mobile-nav-close:hover {
            background: #fee2e2;
            color: #e11d48;
            border-color: #fecdd3;
        }

        .mobile-drawer-body {
            flex: 1;
            padding: 20px 18px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            overflow-y: auto;
        }

        .mobile-drawer-section-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--text-muted-light);
            padding: 6px 10px 4px;
        }

        .mobile-drawer-link {
            display: flex !important;
            align-items: center;
            justify-content: space-between;
            padding: 13px 14px !important;
            border-radius: 10px !important;
            background: var(--surface-muted);
            border: 1px solid var(--border-light);
            color: var(--text-dark) !important;
            font-size: 15px !important;
            font-weight: 600 !important;
            text-decoration: none !important;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .mobile-drawer-link:hover {
            background: var(--surface-subtle);
            border-color: var(--border-light-hover);
        }

        .mobile-drawer-link-left {
            display: inline-flex;
            align-items: center;
            gap: 11px;
        }

        .mobile-drawer-link-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: #e6f4f1;
            color: var(--brand-primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13.5px;
        }

        .mobile-nav-panel .mobile-nav-group {
            align-items: stretch !important;
            text-align: left !important;
            margin-bottom: 6px !important;
        }

        .mobile-nav-panel a.mobile-nav-card-link {
            width: 100% !important;
            max-width: 100% !important;
            min-width: 0 !important;
            flex-direction: row !important;
            justify-content: space-between !important;
            padding: 12px 14px !important;
            border-radius: 10px !important;
            background: var(--surface-muted) !important;
            border: 1px solid var(--border-light) !important;
            color: var(--text-dark) !important;
            font-size: 15px !important;
        }

        .mobile-nav-panel a.mobile-nav-card-link .mobile-menu-label-wrap {
            font-size: 15px !important;
            color: var(--text-dark) !important;
            width: 100%;
            justify-content: space-between !important;
        }

        .mobile-nav-panel .mobile-submenu-list a,
        .mobile-nav-panel .mobile-submenu-list a.mobile-submenu-item {
            width: 100% !important;
            max-width: 100% !important;
            min-width: 0 !important;
            justify-content: flex-start !important;
            background: #ffffff !important;
            border: 1px solid var(--border-light) !important;
            color: var(--text-body) !important;
            font-size: 14px !important;
            padding: 10px 14px !important;
        }

        .mobile-drawer-footer {
            padding: 16px 18px 24px;
            border-top: 1px solid var(--border-light);
            background: var(--surface-muted);
            display: flex;
            flex-direction: column;
            gap: 10px;
            flex-shrink: 0;
        }

        .mobile-drawer-auth-row {
            width: 100%;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            align-items: stretch;
        }

        .mobile-drawer-btn-primary {
            display: flex !important;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 13px 18px !important;
            border-radius: 10px !important;
            background: var(--ink-900) !important;
            color: #ffffff !important;
            font-size: 14.5px !important;
            font-weight: 700 !important;
            border: 1px solid var(--ink-900);
            text-align: center;
        }

        .mobile-drawer-btn-secondary {
            display: flex !important;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 12px 18px !important;
            border-radius: 10px !important;
            background: #ffffff !important;
            color: var(--text-dark) !important;
            font-size: 14.5px !important;
            font-weight: 600 !important;
            border: 1px solid var(--border-light-hover);
            text-align: center;
        }

        .mobile-drawer-btn-danger {
            display: flex !important;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 12px 18px !important;
            border-radius: 10px !important;
            background: #fef2f2 !important;
            color: #dc2626 !important;
            font-size: 14.5px !important;
            font-weight: 700 !important;
            border: 1px solid #fecaca;
            text-align: center;
        }

        /* ====== EXECUTIVE HERO BANNER (SOLID DARK INK + PHOTO SCRIM) ====== */
        .pricing-banner {
            position: relative;
            background-color: var(--ink-900);
            background-size: cover;
            background-position: center;
            color: #ffffff;
            padding: 50px 28px 56px;
            border-bottom: 1px solid #2a3044;
        }

        .pricing-banner::before {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(22, 25, 37, 0.8);
            pointer-events: none;
        }

        .pricing-banner-inner {
            position: relative;
            z-index: 2;
            max-width: 1120px;
            margin: 0 auto;
            text-align: center;
        }

        .pricing-banner h1 {
            font-family: var(--font-display);
            font-size: clamp(28px, 3.6vw, 42px);
            font-weight: 800;
            letter-spacing: -0.025em;
            line-height: 1.18;
            color: #ffffff;
            margin-bottom: 12px;
        }

        .pricing-banner p {
            font-size: 15.5px;
            color: #b4bcd0;
            max-width: 650px;
            margin: 0 auto;
            line-height: 1.6;
        }

        /* ====== MAIN 3-CARD PRICING GRID ====== */
        .main-wrap {
            flex: 1;
            max-width: 1200px;
            width: 100%;
            margin: 0 auto;
            padding: 42px 28px 60px;
        }

        .pricing-cards-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
            align-items: start;
            margin-bottom: 36px;
        }

        .pricing-mobile-role-tabs,
        .pricing-mobile-controls {
            display: none;
        }

        @keyframes pricingRoleFadeIn {
            from { opacity: 0; transform: translateY(4px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .role-pricing-card {
            background: var(--surface-white);
            border: 1px solid var(--border-light);
            border-top: 4px solid var(--role-accent, var(--brand-primary));
            border-radius: 16px;
            padding: 26px 24px 24px;
            display: flex;
            flex-direction: column;
            transition: border-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
            position: relative;
            min-width: 0;
        }

        .role-pricing-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 16px 36px rgba(15, 23, 42, 0.08);
            border-color: var(--border-light-hover);
            border-top-color: var(--role-accent, var(--brand-primary));
        }

        .role-pricing-card.accent-student    { --role-accent: #2563eb; }
        .role-pricing-card.accent-researcher { --role-accent: #7c3aed; }
        .role-pricing-card.accent-lawyer     { --role-accent: #0f766e; }

        .role-card-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 16px;
        }

        .role-head-left {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .role-icon {
            width: 44px;
            height: 44px;
            border-radius: 11px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .accent-student .role-icon    { background: #dbeafe; color: #1d4ed8; }
        .accent-researcher .role-icon { background: #f3e8ff; color: #7e22ce; }
        .accent-lawyer .role-icon     { background: #e6f4f1; color: #0f766e; }

        .role-title {
            font-family: var(--font-display);
            font-size: 20px;
            font-weight: 800;
            color: var(--text-dark);
            letter-spacing: -0.015em;
            line-height: 1.2;
        }

        .role-subtitle {
            font-size: 12.5px;
            color: var(--text-muted);
            margin-top: 2px;
        }

        .role-tier-pill {
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 4px 9px;
            border-radius: 6px;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .accent-student .role-tier-pill    { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
        .accent-researcher .role-tier-pill { background: #faf5ff; color: #7e22ce; border: 1px solid #e9d5ff; }
        .accent-lawyer .role-tier-pill     { background: #f0fdfa; color: #065f46; border: 1px solid #a7f3d0; }

        /* Role perks chips */
        .role-perks-strip {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 16px;
        }

        .role-perk-chip {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 11.5px;
            font-weight: 600;
            color: var(--text-body);
            background: var(--surface-muted);
            border: 1px solid var(--border-light);
            border-radius: 6px;
            padding: 3px 9px;
        }

        .role-perk-chip i {
            color: var(--role-accent, var(--brand-primary));
            font-size: 10px;
        }

        /* Tier Switcher Tabs inside Card */
        .tier-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            padding: 4px;
            background: #eef2f6;
            border: 1px solid #cbd5e1;
            border-radius: 11px;
            margin-bottom: 18px;
        }

        .tier-tab-btn {
            flex: 1 1 auto;
            border: 1px solid transparent;
            background: transparent;
            color: #475569;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            padding: 8px 10px;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.18s ease, color 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
            white-space: nowrap;
        }

        .tier-tab-btn:hover:not(.is-active) {
            color: var(--text-dark);
            background: rgba(255, 255, 255, 0.85);
        }

        .tier-tab-btn.is-active {
            background: var(--role-accent, var(--brand-primary));
            border-color: var(--role-accent, var(--brand-primary));
            color: #ffffff;
            font-weight: 700;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.18);
        }

        /* Plan Panel */
        .pricing-plan-panel {
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .pricing-plan-panel[hidden] {
            display: none !important;
        }

        .plan-badge-tag {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 10.5px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 999px;
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
            white-space: nowrap;
        }

        .plan-seat-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 11.5px;
            font-weight: 600;
            padding: 3px 9px;
            border-radius: 999px;
            background: var(--surface-subtle);
            color: var(--text-body);
            border: 1px solid var(--border-light);
            white-space: nowrap;
            flex-shrink: 0;
        }

        .plan-price-block {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            padding-bottom: 14px;
            margin-bottom: 14px;
            border-bottom: 1px solid var(--surface-subtle);
        }

        .plan-price-side {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 6px;
            margin-left: auto;
            flex-shrink: 0;
        }

        .plan-price-main {
            display: inline-flex;
            align-items: baseline;
            gap: 6px;
            flex-wrap: wrap;
        }

        .plan-currency {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-muted);
        }

        .plan-amount {
            font-family: var(--font-display);
            font-size: 36px;
            font-weight: 800;
            letter-spacing: -0.03em;
            color: var(--text-dark);
            line-height: 1;
        }

        .plan-duration {
            font-size: 13px;
            font-weight: 500;
            color: var(--text-muted);
        }

        .plan-highlight-box {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 9px 12px;
            border-radius: 9px;
            background: var(--surface-muted);
            border: 1px solid var(--border-light);
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 16px;
        }

        .plan-highlight-box i {
            color: var(--role-accent, var(--brand-primary));
            font-size: 13px;
            flex-shrink: 0;
        }

        .plan-features {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 9px;
            margin-bottom: 22px;
        }

        .plan-features li {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            font-size: 13px;
            color: var(--text-body);
            line-height: 1.45;
        }

        .plan-features li i {
            color: var(--brand-emerald);
            font-size: 13px;
            margin-top: 3px;
            flex-shrink: 0;
        }

        .plan-cta-btn {
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 16px;
            border-radius: 10px;
            border: 1px solid transparent;
            background: var(--ink-900);
            color: #ffffff;
            font-family: inherit;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.16s ease, transform 0.16s ease;
            text-align: center;
        }

        .plan-cta-btn:hover {
            background: var(--role-accent, var(--brand-primary));
            transform: translateY(-1px);
        }

        .accent-lawyer .plan-cta-btn {
            background: var(--brand-primary);
        }

        .accent-lawyer .plan-cta-btn:hover {
            background: var(--brand-primary-hover);
        }

        .plan-cta-btn.is-disabled {
            background: var(--surface-subtle);
            border-color: var(--border-light);
            color: var(--text-muted);
            cursor: not-allowed;
            transform: none;
        }

        .plan-cta-btn.is-disabled:hover {
            background: var(--surface-subtle);
            transform: none;
        }

        .empty-plan-state {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 32px 16px;
            color: var(--text-muted);
            font-size: 13.5px;
            background: var(--surface-muted);
            border: 1px dashed var(--border-light);
            border-radius: 12px;
        }

        /* ====== TRUST STRIP & FOOTER PROMPT ====== */
        .trust-strip {
            background: var(--surface-white);
            border: 1px solid var(--border-light);
            border-radius: 14px;
            padding: 20px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
        }

        .trust-item {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-body);
        }

        .trust-item i {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            background: #e6f4f1;
            color: var(--brand-primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
        }

        .signin-bar {
            text-align: center;
            font-size: 14px;
            color: var(--text-body);
        }

        .signin-bar a {
            color: var(--brand-primary);
            font-weight: 700;
            margin-left: 4px;
        }

        .signin-bar a:hover {
            text-decoration: underline;
        }

        .signin-bar-sep {
            margin: 0 2px 0 6px;
        }

        @media (max-width: 992px) {
            .pricing-cards-grid {
                grid-template-columns: 1fr;
                max-width: 540px;
                margin-left: auto;
                margin-right: auto;
                gap: 20px;
            }
        }

        @media (max-width: 991px) {
            .nav-menu-links-premium,
            .nav-auth {
                display: none !important;
            }
            .mobile-nav-right {
                display: inline-flex !important;
            }
        }

        @media (max-width: 820px) {
            body {
                padding-top: 61px;
            }
            .nav-inner {
                padding: 12px 16px !important;
            }
            .pricing-carousel-shell {
                --shell-accent: #2563eb;
                background: var(--surface-white);
                border: 1px solid var(--border-light);
                border-top: 4px solid var(--shell-accent);
                border-radius: 16px;
                box-shadow: 0 12px 28px rgba(15, 23, 42, 0.08);
                overflow: hidden;
                margin-bottom: 28px;
                transition: border-top-color 0.22s ease;
            }
            .pricing-carousel-shell.accent-student    { --shell-accent: #2563eb; }
            .pricing-carousel-shell.accent-researcher { --shell-accent: #7c3aed; }
            .pricing-carousel-shell.accent-lawyer     { --shell-accent: #0f766e; }
            .pricing-mobile-role-tabs {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 6px;
                padding: 11px 12px;
                background: #f8fafc;
                border-bottom: 1px solid #e2e8f0;
            }
            .pricing-mobile-role-tab {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 5px;
                padding: 8px 6px;
                border-radius: 10px;
                border: 1px solid #e2e8f0;
                background: #ffffff;
                color: #475569;
                font-size: 12px;
                font-weight: 700;
                font-family: var(--font-sans);
                cursor: pointer;
                white-space: nowrap;
                transition: all 0.2s ease;
            }
            .pricing-mobile-role-tab.is-active.accent-student {
                background: #2563eb;
                border-color: #2563eb;
                color: #ffffff;
                box-shadow: 0 4px 10px rgba(37, 99, 235, 0.25);
            }
            .pricing-mobile-role-tab.is-active.accent-researcher {
                background: #7c3aed;
                border-color: #7c3aed;
                color: #ffffff;
                box-shadow: 0 4px 10px rgba(124, 58, 237, 0.25);
            }
            .pricing-mobile-role-tab.is-active.accent-lawyer {
                background: #0f766e;
                border-color: #0f766e;
                color: #ffffff;
                box-shadow: 0 4px 10px rgba(15, 118, 110, 0.25);
            }
            .pricing-cards-grid {
                display: block;
                max-width: none;
                margin-bottom: 0;
            }
            .pricing-carousel-shell .role-pricing-card {
                display: none;
                border: none;
                border-top: none;
                border-radius: 0;
                box-shadow: none !important;
                transform: none !important;
                padding: 20px 16px 18px;
            }
            .pricing-carousel-shell .role-pricing-card.is-mobile-active {
                display: flex;
                animation: pricingRoleFadeIn 0.24s ease;
            }
            .pricing-mobile-controls {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                padding: 11px 14px;
                background: #f8fafc;
                border-top: 1px solid #e2e8f0;
            }
            .pricing-mobile-nav-btn {
                width: 34px;
                height: 34px;
                border-radius: 999px;
                border: 1px solid #cbd5e1;
                background: #ffffff;
                color: #0f172a;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 12px;
                cursor: pointer;
                transition: all 0.18s ease;
            }
            .pricing-mobile-nav-btn:active {
                background: var(--shell-accent);
                border-color: var(--shell-accent);
                color: #ffffff;
            }
            .pricing-mobile-indicator {
                display: flex;
                align-items: center;
                gap: 10px;
            }
            .pricing-mobile-dots {
                display: inline-flex;
                align-items: center;
                gap: 6px;
            }
            .pricing-mobile-dot {
                width: 7px;
                height: 7px;
                padding: 0;
                border: none;
                border-radius: 999px;
                background: #cbd5e1;
                cursor: pointer;
                transition: width 0.22s ease, background-color 0.22s ease;
            }
            .pricing-mobile-dot.is-active {
                width: 20px;
                background: var(--shell-accent);
            }
            .pricing-mobile-counter {
                font-size: 11.5px;
                font-weight: 700;
                color: #64748b;
                min-width: 30px;
                text-align: center;
            }
            .plan-price-block {
                flex-wrap: nowrap;
                gap: 8px;
            }
            .plan-price-main {
                gap: 4px;
                flex-wrap: nowrap;
                min-width: 0;
            }
            .plan-currency {
                font-size: 12.5px;
            }
            .plan-amount {
                font-size: clamp(24px, 7.2vw, 31px);
            }
            .plan-duration {
                font-size: 12px;
                white-space: nowrap;
            }
            .plan-seat-pill {
                font-size: 11px;
                padding: 3px 8px;
            }
            .plan-badge-tag {
                font-size: 10px;
                padding: 2px 7px;
            }
        }

        @media (max-width: 768px) {
            .pricing-banner {
                padding: 28px 14px 32px;
            }
            .pricing-banner h1 {
                font-size: clamp(15px, 4.7vw, 22px);
                line-height: 1.2;
                letter-spacing: -0.03em;
                white-space: nowrap;
                margin-bottom: 10px;
            }
            .pricing-banner p {
                font-size: 13.5px;
                line-height: 1.5;
            }
            .main-wrap {
                padding: 28px 16px 44px;
            }
            .role-pricing-card {
                padding: 22px 18px 20px;
            }
            .trust-strip {
                flex-direction: column;
                align-items: flex-start;
            }
            .signin-bar {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 8px;
            }
            .signin-bar-actions {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 8px;
            }
            .signin-bar-sep {
                display: none;
            }
            .signin-bar a {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <!-- ====== SOLID WHITE TOP NAVIGATION ====== -->
    <nav class="nav-wrap" id="mainNav">
        <div class="nav-inner">
            <a href="/" class="nav-logo">
                @include('partials._header_brand_mark')
                <span class="nav-logo-text">Legals Forum</span>
            </a>

            <div class="nav-menu-links-premium">
                @include('partials._nav_desktop_menu')
            </div>

            <div class="nav-auth">
                @guest
                    <a href="{{ route('pricing') }}" class="btn-nav-ghost is-active">Pricing</a>
                    @if(homepage_setting('slide_1_published', '1') == '1')
                        <a href="/#section-why" class="btn-nav-ghost">Why Choose Us</a>
                    @endif
                    @if(request()->cookie('guest_access'))
                        <span class="nav-guest-label" aria-label="Guest User">
                            <i class="fa-solid fa-user-secret"></i> Guest User
                        </span>
                    @else
                        <a href="javascript:void(0)" onclick="openLoginModal()" class="btn-nav-outline">Login</a>
                        <a href="{{ (function_exists('is_researcher_event_mode') && is_researcher_event_mode()) ? route('register', ['role' => 'researcher']) : '/get-started' }}" class="btn-nav-solid">
                            Sign Up <i class="fa-solid fa-arrow-right" style="font-size: 11px;"></i>
                        </a>
                    @endif
                @else
                    <div class="nav-user-dropdown" id="userDropdown">
                        <button type="button" class="nav-user-btn" onclick="document.getElementById('userDropdown').classList.toggle('active')">
                            <span class="nav-user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                            <span class="nav-user-name">{{ Auth::user()->name }}</span>
                            <i class="fa-solid fa-chevron-down nav-user-chevron"></i>
                        </button>
                        <div class="nav-dropdown-menu">
                            <a href="/home"><i class="fa-solid fa-house"></i> Dashboard</a>
                            <a href="/accounts/profile/{{ Auth::user()->id }}"><i class="fa-solid fa-user"></i> Profile</a>
                            <a href="/accounts/manage-password"><i class="fa-solid fa-gear"></i> Settings</a>
                            <div class="nav-dropdown-divider"></div>
                            <a href="/accounts/downloads/{{ Auth::user()->id }}"><i class="fa-solid fa-download"></i> Downloads</a>
                            <a href="/accounts/bookmarks/{{ Auth::user()->id }}"><i class="fa-solid fa-bookmark"></i> Bookmarks</a>
                            <a href="/subscription"><i class="fa-solid fa-credit-card"></i> Subscription</a>
                            <div class="nav-dropdown-divider"></div>
                            <a href="{{ route('logout') }}" class="logout-link"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fa-solid fa-power-off"></i> Sign Out
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                @csrf
                            </form>
                        </div>
                    </div>
                @endguest
            </div>

            <div class="mobile-nav-right">
                @include('partials._mobile_user_icon')
                <button type="button" class="nav-mobile-toggle" onclick="document.getElementById('mobileNav').classList.add('open')" aria-label="Open menu">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>
        </div>
    </nav>

    <!-- Mobile Nav Drawer (Crisp Solid White Sheet) -->
    <div class="mobile-nav-panel" id="mobileNav" role="dialog" aria-modal="true" aria-label="Mobile Navigation">
        <div class="mobile-drawer-header">
            <a href="/" class="nav-logo" onclick="document.getElementById('mobileNav').classList.remove('open')">
                @include('partials._header_brand_mark')
                <span class="nav-logo-text">Legals Forum</span>
            </a>
            <button type="button" class="mobile-nav-close" onclick="document.getElementById('mobileNav').classList.remove('open')" aria-label="Close menu">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="mobile-drawer-body">
            @if(auth()->check() || request()->cookie('guest_access'))
                @include('partials._nav_mobile_menu')
            @endif

            <div class="mobile-drawer-section-label">Explore</div>
            @if(homepage_setting('slide_1_published', '1') == '1')
                <a href="/#section-resources" class="mobile-drawer-link" onclick="document.getElementById('mobileNav').classList.remove('open');">
                    <span class="mobile-drawer-link-left">
                        <span class="mobile-drawer-link-icon"><i class="fa-solid fa-compass"></i></span>
                        <span>Legal Resources</span>
                    </span>
                    <i class="fa-solid fa-chevron-right" style="font-size: 11px; color: #94a3b8;"></i>
                </a>
                @if(!auth()->check() && !request()->cookie('guest_access'))
                    <a href="{{ route('pricing') }}" class="mobile-drawer-link" onclick="document.getElementById('mobileNav').classList.remove('open');">
                        <span class="mobile-drawer-link-left">
                            <span class="mobile-drawer-link-icon"><i class="fa-solid fa-tags"></i></span>
                            <span>Pricing</span>
                        </span>
                        <i class="fa-solid fa-chevron-right" style="font-size: 11px; color: #94a3b8;"></i>
                    </a>
                @endif
                <a href="/#section-why" class="mobile-drawer-link" onclick="document.getElementById('mobileNav').classList.remove('open');">
                    <span class="mobile-drawer-link-left">
                        <span class="mobile-drawer-link-icon"><i class="fa-solid fa-award"></i></span>
                        <span>Why Choose Us</span>
                    </span>
                    <i class="fa-solid fa-chevron-right" style="font-size: 11px; color: #94a3b8;"></i>
                </a>
            @endif
            @if(homepage_setting('slide_2_published', '1') == '1')
                <a href="/#section-students" class="mobile-drawer-link" onclick="document.getElementById('mobileNav').classList.remove('open');">
                    <span class="mobile-drawer-link-left">
                        <span class="mobile-drawer-link-icon"><i class="fa-solid fa-graduation-cap"></i></span>
                        <span>For Law Students</span>
                    </span>
                    <i class="fa-solid fa-chevron-right" style="font-size: 11px; color: #94a3b8;"></i>
                </a>
            @endif
            @if(!auth()->check() && !request()->cookie('guest_access'))
                <a href="/blog" class="mobile-drawer-link" onclick="document.getElementById('mobileNav').classList.remove('open');">
                    <span class="mobile-drawer-link-left">
                        <span class="mobile-drawer-link-icon"><i class="fa-solid fa-feather-pointed"></i></span>
                        <span>Legal Blog</span>
                    </span>
                    <i class="fa-solid fa-chevron-right" style="font-size: 11px; color: #94a3b8;"></i>
                </a>
            @endif
            @if(!auth()->check() && !request()->cookie('guest_access'))
                <form action="{{ route('set-guest-access') }}" method="POST" class="mobile-drawer-guest-form">
                    @csrf
                    <input type="hidden" name="source" value="pricing_mobile_drawer">
                    <button type="submit" class="mobile-drawer-guest-spotlight">
                        <span class="mobile-drawer-guest-left">
                            <span class="mobile-drawer-guest-icon">
                                <i class="fa-solid fa-user-secret"></i>
                            </span>
                            <span class="mobile-drawer-guest-copy">
                                <span class="mobile-drawer-guest-title-row">
                                    <span class="mobile-drawer-guest-title">Continue as Guest</span>
                                    <span class="mobile-drawer-guest-pill">FREE PREVIEW</span>
                                </span>
                                <span class="mobile-drawer-guest-sub">Try instantly — no signup required</span>
                            </span>
                        </span>
                        <span class="mobile-drawer-guest-arrow">
                            <i class="fa-solid fa-arrow-right"></i>
                        </span>
                    </button>
                </form>
            @endif
        </div>

        <div class="mobile-drawer-footer">
            @guest
                @if(request()->cookie('guest_access'))
                    <a href="javascript:void(0)" onclick="document.getElementById('mobileNav').classList.remove('open'); openLoginModal();" class="mobile-drawer-btn-secondary mobile-drawer-btn-signin">
                        Sign In
                    </a>
                @else
                    <div class="mobile-drawer-auth-row">
                        <a href="{{ (function_exists('is_researcher_event_mode') && is_researcher_event_mode()) ? route('register', ['role' => 'researcher']) : '/get-started' }}" class="mobile-drawer-btn-primary">
                            Sign Up <i class="fa-solid fa-arrow-right" style="font-size: 12px;"></i>
                        </a>
                        <a href="javascript:void(0)" onclick="document.getElementById('mobileNav').classList.remove('open'); openLoginModal();" class="mobile-drawer-btn-secondary">
                            Sign In
                        </a>
                    </div>
                @endif
            @else
                <a href="/home" class="mobile-drawer-btn-primary">
                    <i class="fa-solid fa-house"></i> Go to Dashboard
                </a>
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="mobile-drawer-btn-danger">
                    <i class="fa-solid fa-power-off"></i> Sign Out
                </a>
            @endguest
        </div>
    </div>

    <style>
        /* High-specificity overrides placed AFTER _nav_mobile_menu / _nav_master_styles */
        html body .nav-mobile-toggle {
            background: transparent !important;
            border: none !important;
            color: #0f172a !important;
            width: auto !important;
            height: auto !important;
            border-radius: 8px !important;
            font-size: 22px !important;
            line-height: 1 !important;
            padding: 6px 8px !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
        }

        html body #userDropdown .nav-user-btn {
            display: inline-flex !important;
            align-items: center !important;
            gap: 9px !important;
            padding: 5px 13px 5px 6px !important;
            border-radius: 999px !important;
            border: 1px solid #cbd5e1 !important;
            background: #ffffff !important;
            background-color: #ffffff !important;
            color: #0f172a !important;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif !important;
            font-size: 13.5px !important;
            font-weight: 700 !important;
            line-height: 1 !important;
            cursor: pointer !important;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06) !important;
            transition: background-color 0.16s ease, border-color 0.16s ease, box-shadow 0.16s ease !important;
        }

        html body #userDropdown .nav-user-btn:hover,
        html body #userDropdown.active .nav-user-btn {
            background: #f0fdfa !important;
            background-color: #f0fdfa !important;
            border-color: #0f766e !important;
            box-shadow: 0 4px 12px rgba(15, 118, 110, 0.14) !important;
        }

        html body #userDropdown .nav-user-btn i.nav-user-chevron {
            font-size: 10px !important;
            color: #64748b !important;
            transition: transform 0.2s ease, color 0.16s ease !important;
        }

        html body #userDropdown .nav-user-btn:hover i.nav-user-chevron,
        html body #userDropdown.active .nav-user-btn i.nav-user-chevron {
            color: #0f766e !important;
        }

        html body #userDropdown.active .nav-user-btn i.nav-user-chevron {
            transform: rotate(180deg) !important;
        }

        #mobileNav.mobile-nav-panel {
            position: fixed !important;
            inset: 0 !important;
            width: 100vw !important;
            height: 100vh !important;
            height: 100dvh !important;
            background: radial-gradient(circle at 90% 0%, rgba(16, 185, 129, 0.16) 0%, transparent 42%),
                        radial-gradient(circle at 10% 100%, rgba(245, 158, 11, 0.10) 0%, transparent 45%),
                        linear-gradient(180deg, #0f172a 0%, #131c31 55%, #0b1120 100%) !important;
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
            color: #f8fafc !important;
            display: flex !important;
            flex-direction: column !important;
            align-items: stretch !important;
            justify-content: flex-start !important;
            padding: 0 !important;
            gap: 0 !important;
            overflow: hidden !important;
            z-index: 100005 !important;
        }

        #mobileNav.mobile-nav-panel.mobile-focus-mode {
            justify-content: flex-start !important;
            align-items: stretch !important;
            padding: 0 !important;
        }

        #mobileNav .mobile-drawer-header {
            width: 100% !important;
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            padding: 14px 18px !important;
            background: rgba(15, 23, 42, 0.78) !important;
            border-bottom: 1px solid rgba(148, 163, 184, 0.14) !important;
            flex-shrink: 0 !important;
        }

        #mobileNav .mobile-drawer-header a.nav-logo {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: flex-start !important;
            gap: 10px !important;
            padding: 0 !important;
            margin: 0 !important;
            border: none !important;
            border-radius: 0 !important;
            background: transparent !important;
            line-height: 1 !important;
            text-align: left !important;
        }

        #mobileNav .mobile-drawer-header .nav-logo-text {
            color: #ffffff !important;
            -webkit-text-fill-color: #ffffff !important;
        }

        #mobileNav .mobile-nav-close {
            position: static !important;
            top: auto !important;
            right: auto !important;
            width: 38px !important;
            height: 38px !important;
            border-radius: 9px !important;
            background: rgba(255, 255, 255, 0.08) !important;
            border: 1px solid rgba(255, 255, 255, 0.14) !important;
            color: #e2e8f0 !important;
            font-size: 16px !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            margin: 0 !important;
        }

        #mobileNav .mobile-nav-close:hover {
            background: rgba(244, 63, 94, 0.18) !important;
            border-color: rgba(244, 63, 94, 0.35) !important;
            color: #fda4af !important;
        }

        #mobileNav .mobile-drawer-body {
            flex: 0 1 auto !important;
            min-height: 0 !important;
            width: 100% !important;
            padding: 14px 18px 12px !important;
            display: flex !important;
            flex-direction: column !important;
            align-items: stretch !important;
            justify-content: flex-start !important;
            gap: 8px !important;
            overflow-y: auto !important;
            -webkit-overflow-scrolling: touch;
        }

        #mobileNav .mobile-drawer-section-label {
            font-size: 11px !important;
            font-weight: 700 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.1em !important;
            color: #94a3b8 !important;
            padding: 2px 4px 2px !important;
            text-align: left !important;
        }

        #mobileNav .mobile-drawer-section-label:not(:first-child) {
            margin-top: 8px !important;
        }

        #mobileNav .mobile-nav-group {
            width: 100% !important;
            display: flex !important;
            flex-direction: column !important;
            align-items: stretch !important;
            justify-content: flex-start !important;
            text-align: left !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        #mobileNav a.mobile-nav-card-link,
        #mobileNav #mobileGroup_menu_1 a.mobile-nav-card-link {
            width: 100% !important;
            max-width: 100% !important;
            min-width: 0 !important;
            margin: 0 !important;
            padding: 11px 14px !important;
            border-radius: 12px !important;
            background: rgba(30, 41, 59, 0.72) !important;
            border: 1px solid rgba(148, 163, 184, 0.16) !important;
            color: #f1f5f9 !important;
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            justify-content: flex-start !important;
            gap: 12px !important;
            text-align: left !important;
            box-shadow: none !important;
            transition: background-color 0.18s ease, border-color 0.18s ease !important;
        }

        #mobileNav .mobile-drawer-link-icon,
        #mobileNav a.mobile-nav-card-link .mobile-menu-icon {
            font-size: 15px !important;
            width: 30px !important;
            height: 30px !important;
            border-radius: 8px !important;
            background: rgba(16, 185, 129, 0.14) !important;
            border: 1px solid rgba(16, 185, 129, 0.28) !important;
            color: #34d399 !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            margin: 0 !important;
            flex-shrink: 0 !important;
        }

        #mobileNav a.mobile-nav-card-link .mobile-menu-label-wrap {
            flex: 1 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            font-size: 14.5px !important;
            font-weight: 600 !important;
            color: #f1f5f9 !important;
            line-height: 1.3 !important;
        }

        #mobileNav .mobile-submenu-list {
            width: 100% !important;
            align-items: stretch !important;
            padding-left: 12px !important;
            margin: 6px 0 4px !important;
            gap: 6px !important;
        }

        #mobileNav .mobile-submenu-list a,
        #mobileNav .mobile-submenu-list a.mobile-submenu-item {
            width: 100% !important;
            max-width: 100% !important;
            min-width: 0 !important;
            margin: 0 !important;
            padding: 10px 14px !important;
            border-radius: 8px !important;
            background: rgba(15, 23, 42, 0.72) !important;
            border: 1px solid rgba(148, 163, 184, 0.14) !important;
            color: #cbd5e1 !important;
            font-size: 13.5px !important;
            font-weight: 500 !important;
            justify-content: flex-start !important;
            text-align: left !important;
            box-shadow: none !important;
        }

        #mobileNav .mobile-drawer-guest-form {
            width: 100% !important;
            margin: 22px 0 0 0 !important;
            padding-top: 18px !important;
            border-top: 1px solid rgba(148, 163, 184, 0.16) !important;
        }

        #mobileNav .mobile-drawer-guest-spotlight {
            width: 100% !important;
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            gap: 10px !important;
            padding: 13px 14px !important;
            border-radius: 14px !important;
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.22) 0%, rgba(15, 118, 110, 0.34) 100%) !important;
            border: 1.5px solid rgba(251, 191, 36, 0.62) !important;
            box-shadow: 0 10px 24px rgba(245, 158, 11, 0.16), inset 0 1px 0 rgba(255, 255, 255, 0.12) !important;
            color: #ffffff !important;
            font-family: inherit !important;
            cursor: pointer !important;
            text-align: left !important;
            transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease !important;
        }

        #mobileNav .mobile-drawer-guest-spotlight:hover,
        #mobileNav .mobile-drawer-guest-spotlight:active {
            transform: translateY(-1px) !important;
            border-color: rgba(253, 224, 71, 0.85) !important;
            box-shadow: 0 12px 28px rgba(245, 158, 11, 0.26), inset 0 1px 0 rgba(255, 255, 255, 0.18) !important;
        }

        #mobileNav .mobile-drawer-guest-left {
            display: flex !important;
            align-items: center !important;
            gap: 12px !important;
            min-width: 0 !important;
            flex: 1 !important;
        }

        #mobileNav .mobile-drawer-guest-icon {
            width: 38px !important;
            height: 38px !important;
            border-radius: 10px !important;
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%) !important;
            color: #ffffff !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            font-size: 16px !important;
            flex-shrink: 0 !important;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.38) !important;
        }

        #mobileNav .mobile-drawer-guest-copy {
            display: flex !important;
            flex-direction: column !important;
            gap: 3px !important;
            min-width: 0 !important;
        }

        #mobileNav .mobile-drawer-guest-title-row {
            display: flex !important;
            align-items: center !important;
            gap: 7px !important;
            flex-wrap: wrap !important;
        }

        #mobileNav .mobile-drawer-guest-title {
            font-size: 14.5px !important;
            font-weight: 800 !important;
            color: #ffffff !important;
            line-height: 1.2 !important;
        }

        #mobileNav .mobile-drawer-guest-pill {
            display: inline-flex !important;
            align-items: center !important;
            padding: 2px 7px !important;
            border-radius: 999px !important;
            background: #fbbf24 !important;
            color: #1e293b !important;
            font-size: 9.5px !important;
            font-weight: 800 !important;
            letter-spacing: 0.05em !important;
            line-height: 1.2 !important;
            white-space: nowrap !important;
        }

        #mobileNav .mobile-drawer-guest-sub {
            font-size: 11.5px !important;
            font-weight: 500 !important;
            color: #e2e8f0 !important;
            line-height: 1.25 !important;
        }

        #mobileNav .mobile-drawer-guest-arrow {
            width: 30px !important;
            height: 30px !important;
            border-radius: 999px !important;
            background: rgba(251, 191, 36, 0.2) !important;
            border: 1px solid rgba(251, 191, 36, 0.45) !important;
            color: #fde68a !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            font-size: 12px !important;
            flex-shrink: 0 !important;
        }

        #mobileNav .mobile-drawer-link {
            width: 100% !important;
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            padding: 11px 14px !important;
            border-radius: 12px !important;
            background: rgba(30, 41, 59, 0.72) !important;
            border: 1px solid rgba(148, 163, 184, 0.16) !important;
            color: #f1f5f9 !important;
            font-size: 14.5px !important;
            font-weight: 600 !important;
            margin: 0 !important;
            font-family: inherit !important;
            cursor: pointer !important;
            text-align: left !important;
            transition: background-color 0.18s ease, border-color 0.18s ease !important;
        }

        #mobileNav .mobile-drawer-link:hover,
        #mobileNav a.mobile-nav-card-link:hover,
        #mobileNav #mobileGroup_menu_1 a.mobile-nav-card-link:hover {
            background: rgba(30, 41, 59, 0.96) !important;
            border-color: rgba(16, 185, 129, 0.42) !important;
        }

        #mobileNav .mobile-drawer-footer {
            width: 100% !important;
            padding: 14px 18px 20px !important;
            border-top: 1px solid rgba(148, 163, 184, 0.14) !important;
            background: transparent !important;
            display: flex !important;
            flex-direction: column !important;
            gap: 10px !important;
            flex-shrink: 0 !important;
        }

        #mobileNav .mobile-drawer-body:has(.mobile-drawer-guest-form) + .mobile-drawer-footer {
            border-top: none !important;
            padding-top: 4px !important;
        }

        #mobileNav .mobile-drawer-btn-primary,
        #mobileNav .mobile-drawer-btn-secondary,
        #mobileNav .mobile-drawer-btn-danger {
            width: 100% !important;
            white-space: nowrap !important;
            padding: 12px 16px !important;
            font-size: 14px !important;
        }

        #mobileNav a.mobile-drawer-btn-primary {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
            border: 1px solid rgba(52, 211, 153, 0.45) !important;
            color: #ffffff !important;
            font-size: 15px !important;
            font-weight: 700 !important;
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.32) !important;
        }

        #mobileNav a.mobile-drawer-btn-primary:hover {
            background: #059669 !important;
            border-color: #047857 !important;
        }

        #mobileNav a.mobile-drawer-btn-primary i {
            color: #ffffff !important;
        }

        #mobileNav a.mobile-drawer-btn-secondary {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            text-align: center !important;
            background: rgba(255, 255, 255, 0.08) !important;
            border: 1px solid rgba(255, 255, 255, 0.22) !important;
            color: #f8fafc !important;
            font-weight: 600 !important;
        }

        #mobileNav a.mobile-drawer-btn-secondary:hover {
            background: rgba(255, 255, 255, 0.14) !important;
            border-color: rgba(255, 255, 255, 0.36) !important;
        }

        #mobileNav .mobile-drawer-auth-row {
            width: 100% !important;
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 10px !important;
            align-items: stretch !important;
        }

        #mobileNav .mobile-drawer-auth-row a.mobile-drawer-btn-primary,
        #mobileNav .mobile-drawer-auth-row a.mobile-drawer-btn-secondary {
            width: 100% !important;
            min-width: 0 !important;
            padding: 12px 10px !important;
            font-size: 14px !important;
            line-height: 1.25 !important;
            margin: 0 !important;
        }

        #mobileNav a.mobile-drawer-btn-signin {
            width: auto !important;
            min-width: 170px !important;
            max-width: 220px !important;
            margin: 0 auto !important;
            padding: 11px 28px !important;
            background: #0f766e !important;
            border: 1px solid #0d645d !important;
            color: #ffffff !important;
            font-weight: 700 !important;
            box-shadow: 0 4px 12px rgba(15, 118, 110, 0.24) !important;
        }

        #mobileNav a.mobile-drawer-btn-signin:hover {
            background: #0d645d !important;
            border-color: #0b534d !important;
        }

        #mobileNav a.mobile-drawer-btn-danger {
            background: rgba(239, 68, 68, 0.14) !important;
            border: 1px solid rgba(239, 68, 68, 0.32) !important;
            color: #fca5a5 !important;
            font-weight: 700 !important;
        }
    </style>

    <!-- Executive Dark-Ink Banner -->
    <section class="pricing-banner" style="background-image: url('{{ $bannerImg }}');">
        <div class="pricing-banner-inner">
            <h1>Pricing Built for Every Legal Path</h1>
            <p>Compare subscription pricing for Students, Researchers, and Practicing Lawyers — instant access to Ghana's constitutions, legislation, and court judgments.</p>
        </div>
    </section>

    <!-- Main 3-Card Pricing Grid -->
    <main class="main-wrap">
        @php
            $roleCardsList = collect($roleCards)->values();
            $initialRoleAccent = ($roleCardsList->first()['accent'] ?? 'student');
        @endphp
        <div class="pricing-carousel-shell accent-{{ $initialRoleAccent }}" id="pricingRoleCarousel">
            <div class="pricing-mobile-role-tabs" role="tablist" aria-label="Select pricing category">
                @foreach($roleCardsList as $cardIdx => $tabCard)
                    <button type="button"
                            class="pricing-mobile-role-tab accent-{{ $tabCard['accent'] }} {{ $cardIdx === 0 ? 'is-active' : '' }}"
                            data-pricing-role-index="{{ $cardIdx }}"
                            data-pricing-role-accent="{{ $tabCard['accent'] }}"
                            role="tab"
                            aria-selected="{{ $cardIdx === 0 ? 'true' : 'false' }}">
                        <i class="{{ $tabCard['icon'] }}" aria-hidden="true"></i>
                        <span>{{ $tabCard['title'] }}</span>
                    </button>
                @endforeach
            </div>

            <div class="pricing-cards-grid">
                @foreach($roleCardsList as $cardIdx => $card)
                    @php
                        $plans = $card['plans'];
                        $defaultPlanId = $card['default_plan_id'];
                    @endphp
                    <article class="role-pricing-card accent-{{ $card['accent'] }} {{ $cardIdx === 0 ? 'is-mobile-active' : '' }}"
                             data-role-card="{{ $card['key'] }}"
                             data-pricing-role-card="{{ $cardIdx }}"
                             data-pricing-role-accent="{{ $card['accent'] }}">
                    <div class="role-card-head">
                        <div class="role-head-left">
                            <span class="role-icon"><i class="{{ $card['icon'] }}"></i></span>
                            <div>
                                <h2 class="role-title">{{ $card['title'] }}</h2>
                                <div class="role-subtitle">{{ $card['subtitle'] }}</div>
                            </div>
                        </div>
                        <span class="role-tier-pill">{{ $card['pill'] }}</span>
                    </div>

                    @if($plans->isEmpty())
                        <div class="empty-plan-state">
                            <i class="fa-regular fa-clock" style="font-size: 22px; margin-bottom: 8px;"></i>
                            <span>Plans for {{ $card['title'] }} are coming soon.</span>
                        </div>
                    @else
                        @if($plans->count() > 1)
                            <div class="tier-tabs" role="tablist" aria-label="{{ $card['title'] }} subscription tiers">
                                @foreach($plans as $plan)
                                    @php $isActiveTab = (int) $plan->id === (int) $defaultPlanId; @endphp
                                    <button type="button"
                                            class="tier-tab-btn {{ $isActiveTab ? 'is-active' : '' }}"
                                            data-pricing-tab="{{ $card['key'] }}-{{ $plan->id }}"
                                            role="tab"
                                            aria-selected="{{ $isActiveTab ? 'true' : 'false' }}">
                                        {{ $plan->type }}
                                    </button>
                                @endforeach
                            </div>
                        @endif

                        @foreach($plans as $plan)
                            @php
                                $isActivePanel = (int) $plan->id === (int) $defaultPlanId;
                                $currency = $plan->currency ?? 'GHS';
                                $priceVal = (float) $plan->price;
                                $formattedPrice = number_format($priceVal, fmod($priceVal, 1.0) == 0.0 ? 0 : 2);
                                $badgeText = !empty($plan->badge) ? $plan->badge : ($plan->is_popular ? 'Most Popular' : null);
                            @endphp
                            <div class="pricing-plan-panel"
                                 data-pricing-panel="{{ $card['key'] }}-{{ $plan->id }}"
                                 @if(!$isActivePanel) hidden @endif>
                                <div class="plan-price-block">
                                    <div class="plan-price-main">
                                        <span class="plan-currency">{{ $currency }}</span>
                                        <span class="plan-amount">{{ $formattedPrice }}</span>
                                        <span class="plan-duration">/ {{ $plan->display_duration }}</span>
                                    </div>
                                    <div class="plan-price-side">
                                        <span class="plan-seat-pill">
                                            <i class="fa-solid {{ (int)($plan->max_users ?: 1) === 1 ? 'fa-user' : 'fa-users' }}" style="font-size: 10px;"></i>
                                            {{ $plan->display_seats }}
                                        </span>
                                        @if($badgeText)
                                            <span class="plan-badge-tag">
                                                <i class="fa-solid fa-star" style="font-size: 9px;"></i> {{ $badgeText }}
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="plan-highlight-box">
                                    <i class="fa-solid fa-file-arrow-down"></i>
                                    <span>{{ $plan->display_highlight }}</span>
                                </div>

                                <ul class="plan-features">
                                    @foreach($plan->feature_list as $feature)
                                        <li>
                                            <i class="fa-solid fa-circle-check"></i>
                                            <span>{{ $feature }}</span>
                                        </li>
                                    @endforeach
                                </ul>

                                @if($plan->is_button_disabled)
                                    <button type="button" class="plan-cta-btn is-disabled" disabled>
                                        <i class="fa-solid fa-lock" style="font-size: 12px;"></i>
                                        <span>Temporarily Unavailable</span>
                                    </button>
                                @elseif(auth()->check())
                                    <a href="/subscription" class="plan-cta-btn">
                                        <span>{{ $plan->display_button_text }}</span>
                                        <i class="fa-solid fa-arrow-right" style="font-size: 12px;"></i>
                                    </a>
                                @elseif($card['reg_enabled'])
                                    <a href="/register?role={{ $card['key'] }}" class="plan-cta-btn">
                                        <span>{{ !empty($plan->button_text) ? $plan->button_text : 'Get Started as ' . $card['singular'] }}</span>
                                        <i class="fa-solid fa-arrow-right" style="font-size: 12px;"></i>
                                    </a>
                                @else
                                    <button type="button" class="plan-cta-btn is-disabled" disabled>
                                        <i class="fa-solid fa-lock" style="font-size: 12px;"></i>
                                        <span>Registration Opening Soon</span>
                                    </button>
                                @endif
                            </div>
                        @endforeach
                    @endif
                </article>
            @endforeach
            </div>

            <div class="pricing-mobile-controls">
                <button type="button" class="pricing-mobile-nav-btn" id="pricingMobilePrev" aria-label="Previous pricing card">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>
                <div class="pricing-mobile-indicator">
                    <div class="pricing-mobile-dots" role="tablist" aria-label="Select pricing card">
                        @foreach($roleCardsList as $cardIdx => $dotCard)
                            <button type="button"
                                    class="pricing-mobile-dot {{ $cardIdx === 0 ? 'is-active' : '' }}"
                                    data-pricing-role-dot="{{ $cardIdx }}"
                                    aria-label="Show {{ $dotCard['title'] }} pricing"></button>
                        @endforeach
                    </div>
                    <span class="pricing-mobile-counter" id="pricingMobileCounter">1 / {{ $roleCardsList->count() }}</span>
                </div>
                <button type="button" class="pricing-mobile-nav-btn" id="pricingMobileNext" aria-label="Next pricing card">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
            </div>
        </div>

        <!-- Trust Strip -->
        <div class="trust-strip">
            <div class="trust-item">
                <i class="fa-solid fa-book-open"></i>
                <span>1992 Constitution &amp; Consolidated Acts</span>
            </div>
            <div class="trust-item">
                <i class="fa-solid fa-gavel"></i>
                <span>Ghana &amp; Foreign Court Judgments</span>
            </div>
            <div class="trust-item">
                <i class="fa-solid fa-shield-halved"></i>
                <span>Secure Cloud Research Workspace</span>
            </div>
        </div>

        <div class="signin-bar">
            @guest
                <span class="signin-bar-prompt">Already have a Legals Forum account?</span>
                <span class="signin-bar-actions">
                    <a href="javascript:void(0)" onclick="openLoginModal()">Sign In</a>
                    <span class="signin-bar-sep" aria-hidden="true">&middot;</span>
                    <a href="/">Back to Home</a>
                </span>
            @else
                <span class="signin-bar-prompt">Ready to manage or upgrade your active plan?</span>
                <a href="/subscription">Open Subscription Billing</a>
            @endguest
        </div>
    </main>

    <script>
        (function () {
            document.querySelectorAll('.role-pricing-card').forEach(function (card) {
                var tabs = card.querySelectorAll('[data-pricing-tab]');
                var panels = card.querySelectorAll('[data-pricing-panel]');
                if (!tabs.length || !panels.length) return;

                tabs.forEach(function (tab) {
                    tab.addEventListener('click', function () {
                        var targetKey = tab.getAttribute('data-pricing-tab');

                        tabs.forEach(function (t) {
                            var active = t === tab;
                            t.classList.toggle('is-active', active);
                            t.setAttribute('aria-selected', active ? 'true' : 'false');
                        });

                        panels.forEach(function (panel) {
                            var match = panel.getAttribute('data-pricing-panel') === targetKey;
                            if (match) {
                                panel.removeAttribute('hidden');
                            } else {
                                panel.setAttribute('hidden', '');
                            }
                        });
                    });
                });
            });

            // Mobile single-card switcher between Students, Researcher, and Lawyer pricing
            (function initPricingMobileCarousel() {
                var shell = document.getElementById('pricingRoleCarousel');
                if (!shell) return;

                var cards = Array.prototype.slice.call(shell.querySelectorAll('[data-pricing-role-card]'));
                var roleTabs = Array.prototype.slice.call(shell.querySelectorAll('[data-pricing-role-index]'));
                var dots = Array.prototype.slice.call(shell.querySelectorAll('[data-pricing-role-dot]'));
                var prevBtn = document.getElementById('pricingMobilePrev');
                var nextBtn = document.getElementById('pricingMobileNext');
                var counterEl = document.getElementById('pricingMobileCounter');

                if (!cards.length) return;

                var currentIdx = 0;
                var touchStartX = null;
                var touchStartY = null;
                var accentClasses = ['accent-student', 'accent-researcher', 'accent-lawyer'];

                function showRoleCard(nextIdx) {
                    var total = cards.length;
                    currentIdx = ((nextIdx % total) + total) % total;

                    cards.forEach(function (card, idx) {
                        card.classList.toggle('is-mobile-active', idx === currentIdx);
                    });

                    var activeCard = cards[currentIdx];
                    var activeAccent = activeCard ? activeCard.getAttribute('data-pricing-role-accent') : '';
                    accentClasses.forEach(function (cls) {
                        shell.classList.remove(cls);
                    });
                    if (activeAccent) {
                        shell.classList.add('accent-' + activeAccent);
                    }

                    roleTabs.forEach(function (tab, idx) {
                        var active = idx === currentIdx;
                        tab.classList.toggle('is-active', active);
                        tab.setAttribute('aria-selected', active ? 'true' : 'false');
                    });

                    dots.forEach(function (dot, idx) {
                        dot.classList.toggle('is-active', idx === currentIdx);
                    });

                    if (counterEl) {
                        counterEl.textContent = (currentIdx + 1) + ' / ' + total;
                    }
                }

                roleTabs.forEach(function (tab) {
                    tab.addEventListener('click', function () {
                        var idx = parseInt(tab.getAttribute('data-pricing-role-index'), 10);
                        if (!isNaN(idx)) showRoleCard(idx);
                    });
                });

                dots.forEach(function (dot) {
                    dot.addEventListener('click', function () {
                        var idx = parseInt(dot.getAttribute('data-pricing-role-dot'), 10);
                        if (!isNaN(idx)) showRoleCard(idx);
                    });
                });

                if (prevBtn) {
                    prevBtn.addEventListener('click', function () {
                        showRoleCard(currentIdx - 1);
                    });
                }

                if (nextBtn) {
                    nextBtn.addEventListener('click', function () {
                        showRoleCard(currentIdx + 1);
                    });
                }

                shell.addEventListener('touchstart', function (e) {
                    if (!e.touches || !e.touches.length) return;
                    touchStartX = e.touches[0].clientX;
                    touchStartY = e.touches[0].clientY;
                }, { passive: true });

                shell.addEventListener('touchend', function (e) {
                    if (touchStartX === null || !e.changedTouches || !e.changedTouches.length) return;
                    var dx = e.changedTouches[0].clientX - touchStartX;
                    var dy = e.changedTouches[0].clientY - touchStartY;
                    touchStartX = null;
                    touchStartY = null;

                    if (Math.abs(dx) > 45 && Math.abs(dx) > Math.abs(dy)) {
                        showRoleCard(dx < 0 ? currentIdx + 1 : currentIdx - 1);
                    }
                }, { passive: true });
            })();

            document.addEventListener('click', function (e) {
                var dd = document.getElementById('userDropdown');
                if (dd && !dd.contains(e.target)) {
                    dd.classList.remove('active');
                }
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    var mobileNav = document.getElementById('mobileNav');
                    if (mobileNav) {
                        mobileNav.classList.remove('open');
                    }
                }
            });
        })();
    </script>

    @include('partials._premium_guest_gate')
</body>
</html>
