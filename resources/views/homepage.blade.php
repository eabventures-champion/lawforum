<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1.0, user-scalable=no, shrink-to-fit=no">
    <meta name="description" content="Ghana's premier cloud-based legal research platform. Access thousands of laws, cases, and legal resources efficiently.">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ setting('site.title') }} — Ghana's Premier Legal Research Platform</title>

    <!-- Favicons -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('logo/favicon/apple-touch-icon.png') }}?v=gavel">
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo/favicon/favicon.svg') }}?v=gavel">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('logo/favicon/favicon-32x32.png') }}?v=gavel">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('logo/favicon/favicon-16x16.png') }}?v=gavel">
    <link rel="manifest" href="{{ asset('logo/favicon/site.webmanifest') }}?v=gavel">

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @include('partials._nav_subdropdown_styles')

    <style>
        /* ============================================
           SOLID-COLOR MODERN DESIGN SYSTEM (NO GRADIENTS)
           ============================================ */
        :root {
            --ink-950: #11141f;
            --ink-900: #161925;
            --ink-850: #1c2030;
            --ink-800: #222738;
            --ink-700: #2d3348;
            --ink-600: #3d455e;

            --surface-white: #ffffff;
            --surface-muted: #f8fafc;
            --surface-subtle: #f1f5f9;

            --border-light: #e2e8f0;
            --border-light-hover: #cbd5e1;
            --border-dark: #2a3044;
            --border-dark-hover: #3b435e;

            --brand-primary: #0f766e;
            --brand-primary-hover: #0d645d;
            --brand-emerald: #10b981;
            --brand-emerald-hover: #059669;
            --brand-amber: #0d645d;
            --brand-amber-bright: #0f766e;
            --brand-blue: #2563eb;
            --brand-rose: #e11d48;

            --text-dark: #0f172a;
            --text-body: #475569;
            --text-muted-light: #64748b;

            --text-on-dark: #ffffff;
            --text-on-dark-muted: #a6aec4;
            --text-on-dark-subtle: #7e87a1;

            /* Compatibility vars for included partials */
            --text-primary: #0f172a;
            --text-secondary: #475569;
            --accent: #0f766e;
            --accent-light: #10b981;
            --rose: #e11d48;

            --font-sans: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            --font-display: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --container: 1200px;
        }

        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        section[id] {
            scroll-margin-top: 72px;
        }

        body {
            font-family: var(--font-sans);
            background-color: var(--lf-textile-color, #e4ecef);
            background-image: var(--lf-textile-image);
            color: var(--text-dark);
            line-height: 1.6;
            padding-top: 65px;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .container {
            max-width: var(--container);
            margin: 0 auto;
            padding: 0 28px;
        }

        /* ============================================
           QUICK SEARCH BACK BUTTON
           ============================================ */
        .quick-search-back-btn {
            position: fixed;
            bottom: 24px;
            left: 24px;
            z-index: 9998;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 18px;
            background: var(--ink-900);
            color: #ffffff;
            border: 1px solid var(--border-dark);
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 600;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.18);
            transition: background-color 0.2s ease, transform 0.2s ease;
        }
        .quick-search-back-btn:hover {
            background: var(--brand-primary);
            transform: translateY(-2px);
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

        .footer .nav-logo-text {
            color: #ffffff !important;
            -webkit-text-fill-color: #ffffff !important;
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

        /* Light-theme overrides for included _nav_mobile_menu items inside drawer */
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

        /* ============================================
           HERO SECTION (FULL-BLEED BG SLIDER + SOLID SCRIM)
           ============================================ */
        .hero-section {
            background: var(--ink-900);
            color: var(--text-on-dark);
            padding: 72px 0 80px;
            border-bottom: 1px solid var(--border-dark);
            position: relative;
        }

        .hero-bg-slider {
            position: absolute;
            inset: 0;
            overflow: hidden;
            z-index: 0;
            pointer-events: none;
        }

        .hero-bg-slide {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            opacity: 0;
            transform: scale(1.06);
            filter: brightness(1.06) contrast(1.04) saturate(1.08);
            transition: opacity 1.1s cubic-bezier(0.22, 1, 0.36, 1),
                        transform 6.5s ease-out;
            will-change: opacity, transform;
        }

        .hero-bg-slide.active {
            opacity: 1;
            transform: scale(1);
            z-index: 1;
        }

        /* Balanced directional dark scrim: keeps hero photography clear while preserving text legibility */
        .hero-bg-scrim {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                90deg,
                rgba(14, 17, 26, 0.54) 0%,
                rgba(14, 17, 26, 0.36) 52%,
                rgba(14, 17, 26, 0.24) 100%
            );
            z-index: 2;
            pointer-events: none;
        }

        .hero-section > .container {
            position: relative;
        }

        /* Minimalist vertical pill-dot slide indicators on right edge */
        .hero-slide-dots {
            position: absolute;
            right: 22px;
            top: 50%;
            transform: translateY(-50%);
            z-index: 10;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }

        .hero-slide-dot {
            width: 8px;
            height: 8px;
            border-radius: 999px;
            border: 1.5px solid rgba(255, 255, 255, 0.55);
            background: rgba(255, 255, 255, 0.25);
            padding: 0;
            cursor: pointer;
            transition: height 0.3s cubic-bezier(0.22, 1, 0.36, 1),
                        background-color 0.25s ease,
                        border-color 0.25s ease;
        }

        .hero-slide-dot:hover {
            background: rgba(255, 255, 255, 0.7);
            border-color: #ffffff;
        }

        .hero-slide-dot.active {
            height: 28px;
            background: var(--brand-emerald);
            border-color: var(--brand-emerald);
        }

        .hero-divider {
            height: 1px;
            width: 100%;
            max-width: 560px;
            background: rgba(255, 255, 255, 0.14);
            margin: 22px 0;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.15fr) minmax(0, 0.85fr);
            gap: 48px;
            align-items: center;
        }

        .hero-content {
            min-width: 0;
            max-width: 100%;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 13px;
            border-radius: 999px;
            background: #142c2a;
            border: 1px solid #1d4542;
            color: #34d399;
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 22px;
        }

        .hero-title {
            font-family: var(--font-display);
            font-size: clamp(34px, 4.4vw, 52px);
            font-weight: 800;
            line-height: 1.12;
            letter-spacing: -0.03em;
            color: #ffffff;
            text-shadow: 0 2px 14px rgba(0, 0, 0, 0.55), 0 1px 3px rgba(0, 0, 0, 0.65);
            margin-bottom: 18px;
        }

        .hero-title-accent {
            color: #34d399;
        }

        .hero-title.hero-title-typing,
        .students-title.students-title-typing {
            position: relative;
        }

        .hero-title-sizer {
            display: block;
            visibility: hidden;
            pointer-events: none;
            user-select: none;
        }

        .hero-title-sizer-stack {
            display: grid;
            visibility: hidden;
            pointer-events: none;
            user-select: none;
        }

        .hero-title-sizer-stack > .hero-title-sizer {
            grid-area: 1 / 1;
        }

        .hero-title-live {
            position: absolute;
            inset: 0;
            display: block;
        }

        .hero-typing-caret {
            display: inline-block;
            width: 3px;
            height: 0.88em;
            margin-left: 3px;
            vertical-align: -0.08em;
            background: #34d399;
            border-radius: 2px;
            animation: heroCaretBlink 0.85s step-end infinite;
        }

        .students-typing-caret {
            background: var(--brand-primary);
        }

        @keyframes heroCaretBlink {
            0%, 49% { opacity: 1; }
            50%, 100% { opacity: 0; }
        }

        @media (prefers-reduced-motion: reduce) {
            .hero-title-sizer {
                visibility: visible;
            }
            .hero-title-sizer-stack > .hero-title-sizer-primary {
                visibility: visible;
            }
            .hero-title-sizer-stack > .hero-title-sizer-secondary {
                visibility: hidden;
            }
            .hero-title-live {
                display: none;
            }
        }

        .hero-subtitle {
            font-size: 16px;
            line-height: 1.65;
            color: #e2e8f0;
            text-shadow: 0 1px 10px rgba(0, 0, 0, 0.65), 0 1px 2px rgba(0, 0, 0, 0.75);
            max-width: 560px;
            margin-bottom: 28px;
        }

        /* Hero Search Box (High-contrast solid white input bar) */
        .hero-search-slot {
            position: relative;
            width: 100%;
            max-width: 580px;
            min-height: 58px;
            margin-bottom: 14px;
        }

        .hero-search {
            position: relative;
            width: 100%;
            z-index: 30;
            transform-origin: top left;
            will-change: transform;
        }

        /* Focused Search Takeover Mode (active hero image + solid dark scrim) */
        .search-takeover-backdrop {
            position: fixed;
            inset: 0;
            background-color: var(--ink-900);
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            z-index: 900;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity 0.32s cubic-bezier(0.22, 1, 0.36, 1), visibility 0.32s ease;
        }

        .search-takeover-backdrop::after {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(22, 25, 37, 0.72);
            pointer-events: none;
        }

        body.search-history-open {
            overflow: hidden;
        }

        body.search-history-open .search-takeover-backdrop {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }

        body.search-history-open .nav-wrap {
            z-index: 1001;
        }

        .hero-search.has-history-open {
            position: fixed;
            top: 120px;
            left: 50%;
            margin-left: calc(min(680px, calc(100vw - 36px)) / -2);
            width: min(680px, calc(100vw - 36px));
            max-width: 680px;
            z-index: 950;
        }

        .hero-search.has-history-open .search-history-dropdown {
            max-height: calc(100vh - 240px);
        }

        .search-container {
            display: flex;
            align-items: center;
            width: 100%;
            max-width: 100%;
            box-sizing: border-box;
            background: #ffffff;
            border: 2px solid #ffffff;
            border-radius: var(--radius-md);
            padding: 5px 5px 5px 16px;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .search-container:focus-within {
            border-color: var(--brand-emerald);
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.25);
        }

        .search-container.error-shake {
            border-color: var(--brand-rose);
            animation: shake 0.35s ease;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-6px); }
            75% { transform: translateX(6px); }
        }

        .search-icon {
            color: var(--text-muted-light);
            font-size: 15px;
            margin-right: 10px;
            flex-shrink: 0;
        }

        #hero-search-input {
            flex: 1;
            border: none;
            outline: none;
            background: transparent;
            color: var(--text-dark);
            font-size: 14.5px;
            font-weight: 500;
            padding: 10px 6px;
            min-width: 0;
        }

        #hero-search-input::placeholder {
            color: #94a3b8;
        }

        .search-btn {
            background: var(--brand-emerald);
            color: #ffffff;
            border: none;
            border-radius: 9px;
            padding: 11px 22px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
            transition: background-color 0.15s ease;
        }

        .search-btn:hover {
            background: var(--brand-emerald-hover);
        }

        .search-progress-bar {
            height: 3px;
            background: var(--ink-800);
            border-radius: 999px;
            overflow: hidden;
            margin-top: 8px;
            display: none;
        }

        .search-progress-bar.active {
            display: block;
        }

        .search-progress-fill {
            width: 45%;
            height: 100%;
            background: var(--brand-emerald);
            animation: progressSlide 1.1s infinite ease-in-out;
        }

        @keyframes progressSlide {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(260%); }
        }

        .search-empty-prompt {
            margin-top: 10px;
            padding: 10px 14px;
            border-radius: 8px;
            background: #2f1722;
            border: 1px solid #6b2137;
            color: #fda4af;
            font-size: 13px;
            font-weight: 500;
            display: none;
            align-items: center;
            gap: 8px;
        }

        /* Search History & Autocomplete Dropdown (Solid White Card) */
        .search-history-dropdown {
            position: absolute;
            top: calc(100% + 10px);
            left: 0;
            right: 0;
            background: #ffffff;
            border: 1px solid var(--border-light);
            border-radius: var(--radius-md);
            padding: 14px;
            box-shadow: 0 20px 48px rgba(15, 23, 42, 0.28);
            display: flex;
            flex-direction: column;
            max-height: 380px;
            z-index: 60;
            color: var(--text-dark);
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transform: translateY(-10px);
            transition: opacity 0.28s cubic-bezier(0.22, 1, 0.36, 1) 0.06s,
                        transform 0.28s cubic-bezier(0.22, 1, 0.36, 1) 0.06s,
                        visibility 0.28s ease;
        }

        .search-history-dropdown.visible {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
            transform: translateY(0);
        }

        .search-history-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 6px;
        }

        .search-history-header-title {
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--text-muted-light);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .search-history-clear-btn {
            background: none;
            border: none;
            color: var(--brand-rose);
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .recent-searches-scroll-area {
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .search-history-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 10px;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }

        .search-history-item:hover {
            background: var(--surface-subtle);
        }

        .popular-chip-item.search-history-item {
            display: inline-flex;
            padding: 6px 11px;
            background: var(--surface-muted);
            border: 1px solid var(--border-light);
            border-radius: 7px;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text-dark);
        }

        .popular-chip-item.search-history-item:hover {
            background: #ecfdf5;
            border-color: #a7f3d0;
            color: var(--brand-primary);
        }

        .search-history-item-icon {
            width: 30px;
            height: 30px;
            border-radius: 7px;
            background: var(--surface-subtle);
            color: var(--text-body);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            flex-shrink: 0;
        }

        .search-history-item-text {
            flex: 1;
            min-width: 0;
        }

        .search-history-item-query {
            font-size: 13.5px;
            font-weight: 600;
            color: var(--text-dark);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .search-history-item-time {
            font-size: 11.5px;
            color: var(--text-muted-light);
        }

        .search-history-item-delete {
            background: none;
            border: none;
            color: #94a3b8;
            cursor: pointer;
            padding: 4px 6px;
            border-radius: 6px;
        }

        .search-history-item-delete:hover {
            background: #fee2e2;
            color: var(--brand-rose);
        }

        .search-sugg-badge {
            font-size: 11px;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 6px;
            flex-shrink: 0;
        }
        .sugg-act { background: #dcfce7; color: #15803d; }
        .sugg-case { background: #dbeafe; color: #1d4ed8; }
        .sugg-spell { background: #ecfdf5; color: #065f46; }
        .sugg-term { background: #f1f5f9; color: #475569; }
        .sugg-highlight { color: var(--brand-primary); font-weight: 800; }

        /* Popular tags row */
        .search-hint {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            font-size: 12.5px;
            color: #cbd5e1;
            text-shadow: 0 1px 6px rgba(0, 0, 0, 0.7);
            margin-bottom: 26px;
        }

        .search-hint span {
            padding: 4px 10px;
            border-radius: 6px;
            background: rgba(17, 20, 31, 0.78);
            border: 1px solid rgba(255, 255, 255, 0.16);
            color: #e2e8f0;
            text-shadow: none;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }

        .search-hint span:hover {
            background: var(--ink-700);
            border-color: var(--brand-emerald);
            color: #ffffff;
        }

        .hero-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .btn-hero-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 13px 22px;
            border-radius: 10px;
            background: var(--brand-emerald);
            color: #ffffff;
            font-size: 14.5px;
            font-weight: 700;
            border: 1px solid var(--brand-emerald);
            transition: background-color 0.15s ease;
        }

        .btn-hero-primary:hover {
            background: var(--brand-emerald-hover);
            border-color: var(--brand-emerald-hover);
        }

        .btn-hero-secondary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 13px 22px;
            border-radius: 10px;
            background: var(--ink-800);
            color: #ffffff;
            font-size: 14.5px;
            font-weight: 600;
            border: 1px solid var(--border-dark-hover);
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .btn-hero-secondary:hover {
            background: var(--ink-700);
            border-color: #525c7a;
        }

        /* Right Column: Live Legal Repository Preview Card (Image 2 inspired, solid surfaces) */
        .hero-preview-card {
            background: var(--ink-850);
            border: 1px solid var(--border-dark);
            border-radius: var(--radius-lg);
            padding: 24px;
            box-shadow: 0 24px 50px rgba(0, 0, 0, 0.35);
        }

        .preview-card-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 20px;
        }

        .preview-eyebrow {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--text-on-dark-subtle);
            margin-bottom: 4px;
        }

        .preview-heading {
            font-family: var(--font-display);
            font-size: 17px;
            font-weight: 700;
            color: #ffffff;
        }

        .preview-status-pill {
            padding: 5px 11px;
            border-radius: 999px;
            background: #142c2a;
            border: 1px solid #1d4542;
            color: #34d399;
            font-size: 11.5px;
            font-weight: 700;
            white-space: nowrap;
        }

        .preview-metrics-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-bottom: 14px;
        }

        .preview-metric-box {
            background: var(--ink-900);
            border: 1px solid var(--border-dark);
            border-radius: var(--radius-md);
            padding: 16px;
        }

        .preview-metric-label {
            font-size: 12px;
            color: var(--text-on-dark-subtle);
            margin-bottom: 6px;
        }

        .preview-metric-value {
            font-family: var(--font-display);
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -0.02em;
            font-variant-numeric: tabular-nums;
        }

        .preview-metric-value.emerald { color: #34d399; }
        .preview-metric-value.amber { color: #10b981; }

        .preview-quick-panel {
            background: var(--ink-900);
            border: 1px solid var(--border-dark);
            border-radius: var(--radius-md);
            padding: 16px;
        }

        .preview-quick-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }

        .preview-quick-title {
            font-size: 13px;
            font-weight: 700;
            color: #ffffff;
        }

        .preview-quick-tag {
            font-size: 11.5px;
            font-weight: 700;
            color: #34d399;
        }

        .preview-quick-links {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
        }

        .preview-quick-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 9px 11px;
            border-radius: 8px;
            background: var(--ink-850);
            border: 1px solid var(--border-dark);
            color: #d8deee;
            font-size: 12.5px;
            font-weight: 600;
            transition: border-color 0.15s ease, color 0.15s ease, background-color 0.15s ease;
        }

        .preview-quick-link:hover {
            border-color: var(--brand-emerald);
            background: var(--ink-800);
            color: #ffffff;
        }

        .preview-quick-link i {
            font-size: 11px;
            color: var(--text-on-dark-subtle);
        }

        /* ============================================
           LIGHT CONTENT SECTIONS (IMAGE 3 INSPIRED)
           ============================================ */
        .section-light-muted {
            background-color: var(--lf-textile-color, #e4ecef);
            background-image: var(--lf-textile-image);
            padding: 80px 0;
            border-bottom: 1px solid var(--border-light);
        }

        .section-light-white {
            background-color: var(--lf-textile-color-soft, #ebf1f3);
            background-image: var(--lf-textile-image);
            padding: 80px 0;
            border-bottom: 1px solid var(--border-light);
        }

        .section-header {
            max-width: 680px;
            margin-bottom: 44px;
        }

        .section-kicker {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 5px 12px;
            border-radius: 6px;
            background: #e6f4f1;
            color: var(--brand-primary);
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 14px;
        }

        .section-title {
            font-family: var(--font-display);
            font-size: clamp(26px, 3vw, 34px);
            font-weight: 800;
            color: var(--text-dark);
            letter-spacing: -0.025em;
            line-height: 1.2;
            margin-bottom: 12px;
        }

        .section-subtitle {
            font-size: 15.5px;
            color: var(--text-body);
            line-height: 1.65;
        }

        /* Single-Row 6-Card Premium Legal Resource Strip */
        .resources-container {
            max-width: 1340px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .resources-header-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 28px;
            margin-bottom: 40px;
        }

        .resources-header-row .section-header {
            margin-bottom: 0;
        }

        /* Animated Judge's Wig & Gavel Composition (Solid Vector, Zero Gradients) */
        .judge-wig-stage {
            position: relative;
            width: 240px;
            height: 150px;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .judge-wig-svg {
            width: 236px;
            height: 146px;
            overflow: visible;
        }

        .judge-wig-group {
            transform-origin: 66px 65px;
            animation: wigFloat 3.6s ease-in-out infinite;
        }

        .judge-wig-tail-left {
            transform-origin: 44px 86px;
            animation: wigTailSwingLeft 3.6s ease-in-out infinite;
        }

        .judge-wig-tail-right {
            transform-origin: 88px 86px;
            animation: wigTailSwingRight 3.6s ease-in-out infinite;
        }

        .judge-gavel-arm {
            transform-origin: 205px 96px;
            animation: gavelStrike 2.6s cubic-bezier(0.4, 0, 0.2, 1) infinite;
        }

        .gavel-impact-sparks {
            transform-origin: 158px 112px;
            animation: gavelImpactPop 2.6s ease-out infinite;
        }

        .judge-wig-shadow-ellipse {
            transform-origin: 66px 132px;
            animation: wigShadowPulse 3.6s ease-in-out infinite;
        }

        @keyframes wigFloat {
            0%, 100% { transform: translateY(0) rotate(-1.2deg); }
            50%      { transform: translateY(-7px) rotate(1.5deg); }
        }

        @keyframes wigTailSwingLeft {
            0%, 100% { transform: rotate(2deg); }
            50%      { transform: rotate(-4deg); }
        }

        @keyframes wigTailSwingRight {
            0%, 100% { transform: rotate(-2deg); }
            50%      { transform: rotate(4deg); }
        }

        @keyframes gavelStrike {
            0%, 18%  { transform: rotate(22deg); }
            34%      { transform: rotate(-16deg); }
            42%      { transform: rotate(-12deg); }
            50%      { transform: rotate(-16deg); }
            72%, 100%{ transform: rotate(22deg); }
        }

        @keyframes gavelImpactPop {
            0%, 30%  { opacity: 0; transform: scale(0.6); }
            35%      { opacity: 1; transform: scale(1.08); }
            46%      { opacity: 0; transform: scale(1.25); }
            51%      { opacity: 0.9; transform: scale(1.05); }
            64%, 100%{ opacity: 0; transform: scale(1.25); }
        }

        @keyframes wigShadowPulse {
            0%, 100% { transform: scaleX(1); opacity: 0.7; }
            50%      { transform: scaleX(0.82); opacity: 0.35; }
        }

        .resources-grid {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 14px;
            align-items: stretch;
        }
        .resources-grid.resources-grid--5 {
            grid-template-columns: repeat(5, minmax(0, 1fr));
        }

        .resource-card {
            background: var(--surface-white);
            border: 1px solid var(--border-light);
            border-top: 3px solid var(--card-accent, var(--brand-primary));
            border-radius: 14px;
            padding: 18px 15px 16px;
            display: grid;
            grid-template-columns: 36px minmax(0, 1fr) auto;
            grid-template-rows: auto 1fr auto;
            column-gap: 10px;
            row-gap: 12px;
            align-items: center;
            transition: border-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
            position: relative;
            min-width: 0;
        }

        .resource-card.accent-emerald { --card-accent: #10b981; }
        .resource-card.accent-amber   { --card-accent: #0d645d; }
        .resource-card.accent-rose    { --card-accent: #e11d48; }
        .resource-card.accent-blue    { --card-accent: #2563eb; }
        .resource-card.accent-purple  { --card-accent: #7c3aed; }
        .resource-card.accent-slate   { --card-accent: #161925; }

        a.resource-card:hover {
            border-color: var(--card-accent, var(--brand-primary));
            transform: translateY(-4px);
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.08);
        }

        .resource-card.card-disabled {
            background: #fcfdff;
            cursor: default;
        }

        .resource-card-top {
            display: contents;
        }

        .num-badge {
            grid-column: 1;
            grid-row: 1;
            width: 36px;
            height: 36px;
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            flex-shrink: 0;
        }

        .resource-index {
            grid-column: 3;
            grid-row: 1;
            justify-self: end;
            font-family: var(--font-display);
            font-size: 11.5px;
            font-weight: 800;
            color: #94a3b8;
            letter-spacing: 0.04em;
        }

        .num-emerald { background: #dcfce7; color: #15803d; }
        .num-amber   { background: #ecfdf5; color: #065f46; }
        .num-rose    { background: #ffe4e6; color: #be123c; }
        .num-blue    { background: #dbeafe; color: #1d4ed8; }
        .num-purple  { background: #f3e8ff; color: #7e22ce; }
        .num-slate   { background: #f1f5f9; color: #334155; }

        .card-status-tag {
            grid-column: 3;
            grid-row: 1;
            justify-self: end;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            padding: 3px 7px;
            border-radius: 5px;
            background: #ecfdf5;
            color: #065f46;
            white-space: nowrap;
        }

        .resource-card-title {
            grid-column: 2;
            grid-row: 1;
            min-width: 0;
            font-family: var(--font-display);
            font-size: 14.5px;
            font-weight: 800;
            color: var(--text-dark);
            letter-spacing: -0.015em;
            line-height: 1.25;
            margin-bottom: 0;
        }

        .resource-card-desc {
            grid-column: 1 / -1;
            grid-row: 2;
            align-self: start;
            font-size: 12.5px;
            color: var(--text-body);
            line-height: 1.55;
            min-height: 39px;
            margin-bottom: 4px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .resource-card-link {
            grid-column: 1 / -1;
            grid-row: 3;
            align-self: end;
            margin-top: 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 12px;
            border-top: 1px solid var(--surface-subtle);
            font-size: 12.5px;
            font-weight: 700;
            color: var(--brand-primary);
            gap: 6px;
        }

        a.resource-card:hover .resource-card-link i {
            transform: translateX(3px);
        }

        .resource-card-link i {
            font-size: 11px;
            transition: transform 0.2s ease;
        }

        .resource-card.card-disabled .resource-card-link {
            color: var(--text-muted-light);
        }

        /* ============================================
           STATS STRIP & FEATURES SECTION
           ============================================ */
        .stats-strip {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            background: var(--surface-white);
            border: 1px solid var(--border-light);
            border-radius: var(--radius-lg);
            margin-bottom: 64px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
        }

        .stat-cell {
            padding: 28px 24px;
            text-align: center;
            border-right: 1px solid var(--border-light);
        }

        .stat-cell:last-child {
            border-right: none;
        }

        .stat-number {
            font-family: var(--font-display);
            font-size: 34px;
            font-weight: 800;
            letter-spacing: -0.03em;
            line-height: 1.1;
            margin-bottom: 6px;
            font-variant-numeric: tabular-nums;
        }

        .stat-number.blue    { color: #1d4ed8; }
        .stat-number.gold    { color: #065f46; }
        .stat-number.emerald { color: #0f766e; }
        .stat-number.violet  { color: #161925; }

        .stat-label {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-body);
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 22px;
        }

        .features-grid .feature-card {
            grid-column: span 2;
        }

        .features-grid .feature-card:nth-child(4) {
            grid-column: 2 / span 2;
        }

        .features-grid .feature-card:nth-child(5) {
            grid-column: 4 / span 2;
        }

        .why-mobile-tabs,
        .why-mobile-controls {
            display: none;
        }

        @keyframes whyCardFadeIn {
            from { opacity: 0; transform: translateY(4px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .feature-card {
            position: relative;
            overflow: hidden;
            cursor: default;
            background: var(--surface-white);
            border: 1px solid var(--border-light);
            border-radius: var(--radius-lg);
            padding: 26px 24px;
            display: grid;
            grid-template-columns: 44px minmax(0, 1fr);
            grid-template-rows: auto 1fr;
            column-gap: 14px;
            row-gap: 12px;
            align-items: center;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.28s ease, border-color 0.28s ease;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3.5px;
            background: var(--brand-primary);
            transform: scaleX(0);
            transform-origin: left center;
            transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .feature-icon {
            grid-column: 1;
            grid-row: 1;
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: var(--ink-900);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            margin-bottom: 0;
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), background-color 0.25s ease, box-shadow 0.25s ease;
        }

        .feature-title {
            grid-column: 2;
            grid-row: 1;
            font-family: var(--font-display);
            font-size: 17.5px;
            font-weight: 700;
            color: var(--text-dark);
            line-height: 1.3;
            margin-bottom: 0;
            transition: color 0.22s ease;
        }

        .feature-desc {
            grid-column: 1 / -1;
            grid-row: 2;
            align-self: start;
            font-size: 14px;
            color: var(--text-body);
            line-height: 1.65;
            margin-bottom: 0;
        }

        .feature-card:hover,
        #section-why .feature-card:hover {
            transform: translateY(-7px);
            border-color: rgba(255, 255, 255, 0.65);
            box-shadow: 0 22px 44px rgba(15, 23, 42, 0.24);
        }

        .feature-card:hover::before {
            transform: scaleX(1);
        }

        .feature-card:hover .feature-icon {
            background: var(--brand-primary);
            transform: scale(1.08) rotate(-5deg);
            box-shadow: 0 8px 18px rgba(15, 118, 110, 0.32);
        }

        .feature-card:hover .feature-title {
            color: var(--brand-primary);
        }

        @media (prefers-reduced-motion: reduce) {
            .feature-card,
            .feature-card::before,
            .feature-icon,
            .feature-title {
                transition: none;
            }
            .feature-card:hover,
            #section-why .feature-card:hover,
            .feature-card:hover .feature-icon {
                transform: none;
            }
        }

        #section-why {
            background: var(--brand-primary);
            border-bottom: 1px solid rgba(255, 255, 255, 0.14);
        }

        #section-why .section-kicker {
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.28);
            color: #ffffff;
        }

        #section-why .section-title {
            color: #ffffff;
        }

        #section-why .section-subtitle {
            color: rgba(255, 255, 255, 0.88);
        }

        #section-why .stats-strip {
            background: var(--surface-white);
            border-color: rgba(255, 255, 255, 0.25);
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.16);
        }

        #section-why .feature-card {
            background: var(--surface-white);
            border: 1px solid rgba(255, 255, 255, 0.25);
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.14);
        }

        /* ============================================
           STUDENTS SECTION
           ============================================ */
        .students-grid {
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            gap: 48px;
            align-items: start;
        }

        .students-title {
            font-family: var(--font-display);
            font-size: clamp(26px, 3vw, 34px);
            font-weight: 800;
            color: var(--text-dark);
            letter-spacing: -0.025em;
            line-height: 1.2;
            margin-bottom: 14px;
        }

        .students-title .highlight {
            color: var(--brand-primary);
        }

        .students-desc {
            font-size: 15.5px;
            color: var(--text-body);
            margin-bottom: 28px;
            line-height: 1.65;
        }

        .student-benefits {
            list-style: none;
            display: grid;
            grid-template-columns: 1fr;
            gap: 16px;
            margin-bottom: 28px;
        }

        .student-benefit {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            background: var(--surface-white);
            border: 1px solid var(--border-light);
            border-radius: var(--radius-md);
            padding: 16px 18px;
        }

        .benefit-icon {
            width: 40px;
            height: 40px;
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        .benefit-icon.gold    { background: #ecfdf5; color: #065f46; }
        .benefit-icon.blue    { background: #dbeafe; color: #1d4ed8; }
        .benefit-icon.emerald { background: #dcfce7; color: #15803d; }
        .benefit-icon.violet  { background: #f3e8ff; color: #7e22ce; }

        .benefit-text h4 {
            font-size: 15px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 3px;
        }

        .benefit-text p {
            font-size: 13.5px;
            color: var(--text-body);
            line-height: 1.55;
        }

        .btn-solid-teal {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 13px 24px;
            border-radius: 10px;
            background: var(--brand-primary);
            color: #ffffff;
            font-size: 14.5px;
            font-weight: 700;
            border: 1px solid var(--brand-primary);
            transition: background-color 0.15s ease;
        }

        .btn-solid-teal:hover {
            background: var(--brand-primary-hover);
        }

        .student-quote-card {
            background: var(--surface-white);
            border: 1px solid var(--border-light);
            border-radius: var(--radius-lg);
            padding: 28px;
            margin-bottom: 18px;
        }

        .quote-mark {
            font-family: Georgia, serif;
            font-size: 42px;
            line-height: 1;
            color: var(--brand-primary);
            margin-bottom: 8px;
        }

        .quote-text {
            font-size: 15px;
            color: var(--text-dark);
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .quote-author {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .quote-avatar {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: var(--ink-900);
            color: #ffffff;
            font-weight: 800;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .quote-name {
            font-size: 14.5px;
            font-weight: 700;
            color: var(--text-dark);
        }

        .quote-role {
            font-size: 12.5px;
            color: var(--text-muted-light);
        }

        .student-stats-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
        }

        .student-stat-card {
            background: var(--surface-white);
            border: 1px solid var(--border-light);
            border-radius: var(--radius-md);
            padding: 18px;
        }

        .student-stat-number {
            font-family: var(--font-display);
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 4px;
        }

        .s-gold    { color: #065f46; }
        .s-blue    { color: #1d4ed8; }
        .s-emerald { color: #0f766e; }
        .s-violet  { color: #161925; }

        .student-stat-label {
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text-body);
        }

        /* ============================================
           CUSTOM ADMIN SLIDES (SOLID CARDS)
           ============================================ */
        .custom-slide-section {
            background-color: var(--lf-textile-color-soft, #ebf1f3);
            background-image: var(--lf-textile-image);
            padding: 72px 0;
            border-bottom: 1px solid var(--border-light);
        }

        .custom-slide-grid {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 40px;
            align-items: center;
        }

        .custom-slide-visual {
            background: var(--surface-muted);
            border: 1px solid var(--border-light);
            border-radius: var(--radius-lg);
            padding: 36px 28px;
            text-align: center;
            position: relative;
        }

        .custom-slide-icon-box {
            width: 68px;
            height: 68px;
            border-radius: 14px;
            background: var(--ink-900);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin-bottom: 18px;
        }

        /* ============================================
           BOTTOM CTA BAND (SOLID DEEP INK CARD)
           ============================================ */
        .cta-band {
            background-color: var(--lf-textile-color, #e4ecef);
            background-image: var(--lf-textile-image);
            padding: 72px 0;
        }

        .cta-box {
            background: var(--ink-900);
            border: 1px solid var(--border-dark);
            border-radius: var(--radius-lg);
            padding: 52px 44px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 32px;
            flex-wrap: wrap;
        }

        .cta-copy {
            max-width: 600px;
        }

        .cta-title {
            font-family: var(--font-display);
            font-size: clamp(24px, 3vw, 32px);
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -0.02em;
            margin-bottom: 10px;
        }

        .cta-subtitle {
            font-size: 15px;
            color: var(--text-on-dark-muted);
            line-height: 1.65;
        }

        .cta-buttons {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        /* ============================================
           FOOTER (SOLID DEEP CHARCOAL)
           ============================================ */
        .footer {
            background: var(--ink-950);
            color: var(--text-on-dark-muted);
            padding: 64px 0 32px;
            border-top: 1px solid var(--border-dark);
        }

        .footer-top {
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr 1fr;
            gap: 36px;
            padding-bottom: 40px;
            border-bottom: 1px solid #222738;
        }

        .footer-brand p {
            font-size: 14px;
            color: var(--text-on-dark-muted);
            line-height: 1.65;
            max-width: 320px;
            margin-top: 14px;
        }

        .footer-col h4 {
            font-family: var(--font-display);
            font-size: 13.5px;
            font-weight: 700;
            color: #ffffff;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 14px;
        }

        .footer-col a {
            display: block;
            font-size: 14px;
            color: var(--text-on-dark-muted);
            padding: 5px 0;
            transition: color 0.15s ease;
        }

        .footer-col a:hover {
            color: #ffffff;
        }

        .footer-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 24px;
            font-size: 13px;
            color: var(--text-on-dark-subtle);
            flex-wrap: wrap;
            gap: 12px;
        }

        .footer-socials {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .footer-socials a {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background: var(--ink-850);
            border: 1px solid var(--border-dark);
            color: var(--text-on-dark-muted);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .footer-socials a:hover {
            background: var(--brand-primary);
            border-color: var(--brand-primary);
            color: #ffffff;
        }

        /* ============================================
           SUPPORT FLOATING BUTTON & SOLID MODAL
           ============================================ */
        .feedback-fab {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 9990;
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 12px 18px;
            border-radius: 999px;
            background: var(--brand-primary);
            color: #ffffff;
            border: 1px solid #0d645d;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.22);
            transition: background-color 0.15s ease, transform 0.15s ease;
        }

        .feedback-fab:hover {
            background: var(--brand-primary-hover);
            transform: translateY(-2px);
        }

        /* Back to Top Floating Button (Solid Deep Ink, Zero Gradients) */
        .back-to-top-btn {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 9989;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: var(--ink-900);
            color: #ffffff;
            border: 1px solid var(--border-dark-hover);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.22);
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transform: translateY(12px);
            transition: opacity 0.22s ease, transform 0.22s ease, visibility 0.22s ease, background-color 0.15s ease, border-color 0.15s ease;
        }

        .back-to-top-btn.has-feedback-fab {
            bottom: 80px;
        }

        .back-to-top-btn.visible {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
            transform: translateY(0);
        }

        .back-to-top-btn:hover {
            background: var(--brand-primary);
            border-color: var(--brand-primary);
            transform: translateY(-2px);
        }

        body.search-history-open .back-to-top-btn {
            opacity: 0 !important;
            visibility: hidden !important;
            pointer-events: none !important;
        }

        .feedback-modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 10000;
            background: rgba(15, 23, 42, 0.65);
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.2s ease;
            padding: 20px;
        }

        .feedback-modal-card {
            background: #ffffff;
            border: 1px solid var(--border-light);
            border-radius: var(--radius-lg);
            width: 480px;
            max-width: 100%;
            max-height: calc(100vh - 48px);
            overflow-y: auto;
            padding: 28px;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.25);
            transform: translateY(18px);
            transition: transform 0.2s ease;
        }

        .feedback-modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            padding-bottom: 14px;
            border-bottom: 1px solid var(--border-light);
        }

        .feedback-modal-header h3 {
            font-family: var(--font-display);
            font-size: 18px;
            font-weight: 800;
            color: var(--text-dark);
            display: inline-flex;
            align-items: center;
            gap: 9px;
        }

        .feedback-modal-close {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: 1px solid var(--border-light);
            background: var(--surface-muted);
            color: var(--text-body);
            font-size: 18px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .feedback-field {
            margin-bottom: 14px;
        }

        .feedback-field label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 6px;
        }

        .feedback-field input,
        .feedback-field select,
        .feedback-field textarea {
            width: 100%;
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid var(--border-light);
            background: var(--surface-white);
            color: var(--text-dark);
            font-size: 13.5px;
            font-family: var(--font-sans);
            outline: none;
            transition: border-color 0.15s ease;
        }

        .feedback-field input:focus,
        .feedback-field select:focus,
        .feedback-field textarea:focus {
            border-color: var(--brand-primary);
        }

        .feedback-submit-btn {
            width: 100%;
            padding: 12px 16px;
            border-radius: 9px;
            border: none;
            background: var(--ink-900);
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background-color 0.15s ease;
        }

        .feedback-submit-btn:hover {
            background: var(--brand-primary);
        }

        /* ============================================
           RESPONSIVE BREAKPOINTS
           ============================================ */
        @media (max-width: 1120px) {
            .resources-grid,
            .resources-grid.resources-grid--5 {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 1024px) {
            .hero-grid,
            .students-grid,
            .custom-slide-grid {
                grid-template-columns: minmax(0, 1fr);
                gap: 36px;
            }
            .features-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .features-grid .feature-card,
            .features-grid .feature-card:nth-child(4) {
                grid-column: auto;
            }
            .features-grid .feature-card:nth-child(5) {
                grid-column: 1 / -1;
            }
            .stats-strip {
                grid-template-columns: repeat(2, 1fr);
            }
            .stat-cell:nth-child(2) {
                border-right: none;
            }
            .stat-cell:nth-child(1),
            .stat-cell:nth-child(2) {
                border-bottom: 1px solid var(--border-light);
            }
            .footer-top {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 820px) {
            body {
                padding-top: 61px;
            }
            .nav-menu-links-premium,
            .nav-auth {
                display: none;
            }
            .mobile-nav-right {
                display: inline-flex;
            }
            .nav-inner {
                padding: 12px 16px;
            }
            .container,
            .resources-container {
                padding: 0 16px;
            }
            .hero-section {
                padding: 32px 0 88px;
            }
            .hero-bg-scrim {
                background: linear-gradient(
                    180deg,
                    rgba(14, 17, 26, 0.48) 0%,
                    rgba(14, 17, 26, 0.34) 55%,
                    rgba(14, 17, 26, 0.46) 100%
                );
            }
            .hero-grid {
                gap: 28px;
            }
            .hero-title {
                font-size: clamp(22px, 6.2vw, 30px);
                line-height: 1.2;
                letter-spacing: -0.03em;
                white-space: normal;
                overflow-wrap: break-word;
                margin-top: 24px;
                margin-bottom: 12px;
            }
            .hero-subtitle {
                font-size: 14px;
                line-height: 1.55;
                margin-bottom: 20px;
            }
            .hero-search-slot {
                width: 100%;
                max-width: 100%;
            }
            .search-container {
                width: 100%;
                max-width: 100%;
                padding: 4px 4px 4px 12px;
            }
            #hero-search-input {
                font-size: 16px;
                padding: 9px 4px;
                touch-action: manipulation;
            }
            .search-btn {
                padding: 10px 15px;
                font-size: 13px;
            }
            .search-hint {
                margin-bottom: 20px;
                gap: 6px;
            }
            .hero-actions {
                width: 100%;
                justify-content: center;
                margin-top: 36px;
            }
            .hero-actions .btn-hero-primary {
                width: auto;
                justify-content: center;
                padding: 12px 22px;
            }
            /* Hide "Sign In to Account" button in mobile hero view */
            .hero-actions .hero-signin-mobile-hide {
                display: none !important;
            }
            .hero-search.has-history-open {
                top: clamp(120px, 24vh, 210px);
                left: 16px;
                right: 16px;
                width: auto;
                margin-left: 0;
            }
            .hero-search.has-history-open .search-history-dropdown {
                max-height: calc(100vh - 280px);
            }
            /* Hide Live Legal Repository card in mobile view */
            .hero-preview-card {
                display: none !important;
            }
            .preview-metric-box {
                padding: 13px;
            }
            .preview-metric-value {
                font-size: 22px;
            }
            .preview-quick-links {
                grid-template-columns: repeat(2, 1fr);
                gap: 8px;
            }
            .preview-quick-link {
                padding: 9px 10px;
                font-size: 12px;
            }
            .hero-slide-dots {
                right: auto;
                left: 50%;
                top: auto;
                bottom: 56px;
                transform: translateX(-50%);
                flex-direction: row;
            }
            .hero-slide-dot.active {
                height: 8px;
                width: 26px;
            }
            .section-light-muted,
            .section-light-white,
            .cta-band,
            .custom-slide-section {
                padding: 48px 0;
            }
            .section-header {
                margin-bottom: 28px;
            }
            .resources-header-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 16px;
                margin-bottom: 26px;
            }
            .judge-wig-stage {
                width: 140px;
                height: 88px;
                align-self: center;
            }
            .judge-wig-svg {
                width: 136px;
                height: 84px;
            }
            .section-title,
            .students-title {
                font-size: 24px;
            }
            .section-subtitle,
            .students-desc {
                font-size: 14px;
            }
            .stats-strip {
                margin-bottom: 40px;
            }
            .stat-cell {
                padding: 20px 14px;
            }
            .stat-number {
                font-size: 26px;
            }
            .resources-grid {
                display: flex;
                flex-direction: column;
                gap: 0;
                background: var(--surface-white);
                border: 1px solid var(--border-light);
                border-radius: 18px;
                overflow: hidden;
                box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
            }
            .resource-card {
                display: grid;
                grid-template-columns: 42px minmax(0, 1fr) auto;
                grid-template-rows: auto auto;
                column-gap: 14px;
                row-gap: 3px;
                align-items: center;
                background: transparent;
                border: none;
                border-left: 3.5px solid var(--card-accent, var(--brand-primary));
                border-radius: 0;
                padding: 15px 15px 15px 13px;
                box-shadow: none;
                transition: background-color 0.15s ease;
            }
            .resource-card + .resource-card {
                border-top: 1px solid #f1f5f9;
            }
            a.resource-card:hover,
            a.resource-card:active {
                transform: none;
                box-shadow: none;
                background: #f8fafc;
                border-color: #f1f5f9;
                border-left-color: var(--card-accent, var(--brand-primary));
            }
            .resource-card.card-disabled {
                background: #fafcff;
            }
            .resource-card-top {
                display: contents;
            }
            .resource-card-top .num-badge {
                grid-column: 1;
                grid-row: 1 / 3;
                width: 42px;
                height: 42px;
                border-radius: 11px;
                font-size: 16px;
            }
            .resource-card-top .resource-index {
                display: none;
            }
            .resource-card-top .card-status-tag {
                grid-column: 3;
                grid-row: 1 / 3;
                align-self: center;
                padding: 4px 9px;
                border-radius: 999px;
                font-size: 10px;
            }
            .resource-card-title {
                grid-column: 2;
                grid-row: 1;
                font-size: 15px;
                line-height: 1.25;
                margin-bottom: 0;
            }
            .resource-card-desc {
                grid-column: 2;
                grid-row: 2;
                font-size: 12.5px;
                line-height: 1.45;
                color: var(--text-muted-light);
                min-height: 0;
                margin-bottom: 0;
                -webkit-line-clamp: 2;
                line-clamp: 2;
            }
            .resource-card-link {
                grid-column: 3;
                grid-row: 1 / 3;
                margin-top: 0;
                padding-top: 0;
                border-top: none;
                align-self: center;
            }
            .resource-card-link span {
                display: none;
            }
            .resource-card-link i {
                width: 30px;
                height: 30px;
                border-radius: 8px;
                background: #f1f5f9;
                color: var(--brand-primary);
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 12px;
            }
            .resource-card.card-disabled .resource-card-link {
                display: none;
            }
            .features-carousel-shell {
                background: var(--surface-white);
                border: 1px solid rgba(255, 255, 255, 0.25);
                border-radius: var(--radius-lg);
                box-shadow: 0 12px 30px rgba(15, 23, 42, 0.16);
                overflow: hidden;
            }
            .why-mobile-tabs {
                display: flex;
                align-items: center;
                gap: 6px;
                padding: 12px 14px;
                background: #f8fafc;
                border-bottom: 1px solid #e2e8f0;
                overflow-x: auto;
                scrollbar-width: none;
                -webkit-overflow-scrolling: touch;
            }
            .why-mobile-tabs::-webkit-scrollbar {
                display: none;
            }
            .why-mobile-tab {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                padding: 7px 11px;
                border-radius: 999px;
                border: 1px solid #e2e8f0;
                background: #ffffff;
                color: #475569;
                font-size: 12px;
                font-weight: 600;
                font-family: var(--font-sans);
                white-space: nowrap;
                flex-shrink: 0;
                cursor: pointer;
                transition: all 0.2s ease;
            }
            .why-mobile-tab.is-active {
                background: var(--brand-primary);
                border-color: var(--brand-primary);
                color: #ffffff;
                box-shadow: 0 4px 10px rgba(15, 118, 110, 0.25);
            }
            .features-grid {
                display: block;
                min-height: 210px;
            }
            .features-grid .feature-card,
            .features-grid .feature-card:nth-child(4),
            .features-grid .feature-card:nth-child(5) {
                grid-column: auto;
            }
            #section-why .features-grid .feature-card {
                display: none;
                background: transparent;
                border: none;
                border-radius: 0;
                box-shadow: none !important;
                transform: none !important;
                padding: 18px 16px 16px;
            }
            #section-why .features-grid .feature-card::before {
                display: none;
            }
            #section-why .features-grid .feature-card.is-mobile-active {
                display: grid;
                grid-template-columns: 40px minmax(0, 1fr);
                column-gap: 12px;
                row-gap: 12px;
                animation: whyCardFadeIn 0.25s ease;
            }
            .feature-card .feature-icon {
                width: 40px;
                height: 40px;
                font-size: 16px;
            }
            .why-mobile-controls {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                padding: 11px 14px;
                background: #f8fafc;
                border-top: 1px solid #e2e8f0;
            }
            .why-mobile-nav-btn {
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
            .why-mobile-nav-btn:active {
                background: var(--brand-primary);
                border-color: var(--brand-primary);
                color: #ffffff;
            }
            .why-mobile-indicator {
                display: flex;
                align-items: center;
                gap: 10px;
            }
            .why-mobile-dots {
                display: inline-flex;
                align-items: center;
                gap: 6px;
            }
            .why-mobile-dot {
                width: 7px;
                height: 7px;
                padding: 0;
                border: none;
                border-radius: 999px;
                background: #cbd5e1;
                cursor: pointer;
                transition: width 0.22s ease, background-color 0.22s ease;
            }
            .why-mobile-dot.is-active {
                width: 20px;
                background: var(--brand-primary);
            }
            .why-mobile-counter {
                font-size: 11.5px;
                font-weight: 700;
                color: #64748b;
                min-width: 30px;
                text-align: center;
            }
            .student-benefit {
                padding: 14px;
            }
            .btn-solid-teal {
                width: 100%;
                justify-content: center;
            }
            #section-students .btn-solid-teal {
                display: flex;
                width: fit-content;
                max-width: 100%;
                margin: 0 auto;
                padding: 11px 22px;
                justify-content: center;
            }
            .student-quote-card {
                padding: 22px 18px;
            }
            .cta-box {
                padding: 28px 20px;
                gap: 20px;
            }
            .cta-buttons {
                width: 100%;
                flex-direction: column;
            }
            .cta-buttons a {
                width: 100%;
                justify-content: center;
            }
            .footer {
                padding: 44px 0 28px;
            }
            .footer-top {
                grid-template-columns: 1fr;
                gap: 24px;
            }
            .feedback-fab span {
                display: none;
            }
            .feedback-fab {
                width: 46px;
                height: 46px;
                padding: 0;
                justify-content: center;
                bottom: 16px;
                right: 16px;
            }
            .back-to-top-btn {
                width: 44px;
                height: 44px;
                bottom: 20px;
                right: 17px;
            }
            .back-to-top-btn.has-feedback-fab {
                bottom: 72px;
            }
        }

        @media (max-width: 420px) {
            .preview-quick-links {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
@php
    $isQuickSearch = request()->has('quick_search') && homepage_setting('slide_0_published', '1') == '1';
    $heroBgSlides = \App\Http\Controllers\Admin\HomepageSettingController::getHeroSlides();
    $initialTakeoverBg = '';
    if (!empty($heroBgSlides[0]['image'])) {
        $firstBgPath = public_path($heroBgSlides[0]['image']);
        $firstBgVer = file_exists($firstBgPath) ? filemtime($firstBgPath) : 1;
        $initialTakeoverBg = asset($heroBgSlides[0]['image']) . '?v=' . $firstBgVer;
    }
@endphp
<body{!! $isQuickSearch ? ' class="search-history-open"' : '' !!}>
    @if(request()->has('quick_search'))
        <a href="/home" class="quick-search-back-btn">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Dashboard</span>
        </a>
    @endif

    @php
        $slides = [];
        if (homepage_setting('slide_0_published', '1') == '1') {
            $slides[] = ['key' => 'slide_0', 'target' => 'section-hero', 'label' => 'Home'];
        }
        if (homepage_setting('slide_1_published', '1') == '1') {
            $slides[] = ['key' => 'slide_1', 'target' => 'section-why', 'label' => 'Why Choose Us'];
        }
        if (homepage_setting('slide_2_published', '1') == '1') {
            $slides[] = ['key' => 'slide_2', 'target' => 'section-students', 'label' => 'Students Package'];
        }

        $customSlides = collect();
        try {
            $customSlides = \App\HomepageCustomSlide::where('is_published', 1)->orderBy('order', 'asc')->get();
            foreach ($customSlides as $cSlide) {
                $slides[] = [
                    'key' => 'custom_' . $cSlide->id,
                    'target' => 'custom-slide-' . $cSlide->id,
                    'label' => $cSlide->title,
                    'is_custom' => true,
                    'model' => $cSlide,
                ];
            }
        } catch (\Exception $e) {
            $customSlides = collect();
        }

        $stat1Num = (int) preg_replace('/[^0-9]/', '', homepage_setting('slide_1_stat1_num', '10000')) ?: 10000;
        $stat2Num = (int) preg_replace('/[^0-9]/', '', homepage_setting('slide_1_stat2_num', '5000')) ?: 5000;
        $stat1Short = $stat1Num >= 1000 ? number_format($stat1Num / 1000, 0) . 'K+' : $stat1Num . '+';
        $stat2Short = $stat2Num >= 1000 ? number_format($stat2Num / 1000, 0) . 'K+' : $stat2Num . '+';
    @endphp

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
                    <a href="{{ route('pricing') }}" class="btn-nav-ghost">Pricing</a>
                    @if(homepage_setting('slide_1_published', '1') == '1')
                        <a href="#section-why" class="btn-nav-ghost">Why Choose Us</a>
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

    <!-- Solid Backdrop for Centered Search Focus Takeover -->
    <div class="search-takeover-backdrop" id="searchTakeoverBackdrop" onclick="hideSearchHistory()"{!! ($isQuickSearch && $initialTakeoverBg) ? ' style="background-image: url(\'' . e($initialTakeoverBg) . '\');"' : '' !!}></div>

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
                <a href="#section-resources" class="mobile-drawer-link" onclick="document.getElementById('mobileNav').classList.remove('open');">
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
                <a href="#section-why" class="mobile-drawer-link" onclick="document.getElementById('mobileNav').classList.remove('open');">
                    <span class="mobile-drawer-link-left">
                        <span class="mobile-drawer-link-icon"><i class="fa-solid fa-award"></i></span>
                        <span>Why Choose Us</span>
                    </span>
                    <i class="fa-solid fa-chevron-right" style="font-size: 11px; color: #94a3b8;"></i>
                </a>
            @endif
            @if(homepage_setting('slide_2_published', '1') == '1')
                <a href="#section-students" class="mobile-drawer-link" onclick="document.getElementById('mobileNav').classList.remove('open');">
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
                    <input type="hidden" name="source" value="homepage_mobile_drawer">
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

        /* High-specificity overrides placed AFTER _nav_mobile_menu for executive dark mobile drawer */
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

    <!-- ====== HERO SECTION (FULL-BLEED BG SLIDER + SOLID SCRIM, 2-COLUMN SPLIT) ====== -->
    @if(homepage_setting('slide_0_published', '1') == '1')
    @php
        $heroBgSlides = $heroBgSlides ?? \App\Http\Controllers\Admin\HomepageSettingController::getHeroSlides();
    @endphp
    <section class="hero-section" id="section-hero">
        <!-- Sliding Background Photography + Solid Dark Scrim -->
        <div class="hero-bg-slider" aria-hidden="true">
            @foreach($heroBgSlides as $bgIdx => $bgSlide)
                @php
                    $bgFullPath = public_path($bgSlide['image']);
                    $bgVer = file_exists($bgFullPath) ? filemtime($bgFullPath) : 1;
                @endphp
                <div class="hero-bg-slide {{ $bgIdx === 0 ? 'active' : '' }}" style="background-image: url('{{ asset($bgSlide['image']) }}?v={{ $bgVer }}');"></div>
            @endforeach
            <div class="hero-bg-scrim"></div>
        </div>

        @if(count($heroBgSlides) > 1)
        <!-- Vertical Pill-Dot Slide Indicators -->
        <div class="hero-slide-dots" id="heroSlideDots" role="tablist" aria-label="Hero background slides">
            @foreach($heroBgSlides as $bgIdx => $bgSlide)
                <button type="button"
                        class="hero-slide-dot {{ $bgIdx === 0 ? 'active' : '' }}"
                        data-hero-slide="{{ $bgIdx }}"
                        aria-label="Slide {{ $bgIdx + 1 }}: {{ $bgSlide['label'] ?? 'Hero Background' }}"
                        aria-selected="{{ $bgIdx === 0 ? 'true' : 'false' }}"></button>
            @endforeach
        </div>
        @endif

        <div class="container">
            <div class="hero-grid">
                <!-- Left Column: Headline, Description, Live Search, CTAs -->
                <div class="hero-content">
                    @php
                        $heroPart1 = trim((string) homepage_setting('slide_0_title_part1', "Ghana's Premier"));
                        $heroPart2 = trim((string) homepage_setting('slide_0_title_part2', 'Legal Research'));
                        $heroPart3 = trim((string) homepage_setting('slide_0_title_part3', 'Platform'));
                        $heroFullTitle = trim(preg_replace('/\s+/', ' ', $heroPart1 . ' ' . $heroPart2 . ' ' . $heroPart3));

                        $heroP1Seg = $heroPart1 !== '' ? ($heroPart1 . ($heroPart2 !== '' ? ' ' : '')) : '';
                        $heroP2Seg = $heroPart2;
                        $heroP3Seg = $heroPart3 !== '' ? (($heroPart1 !== '' || $heroPart2 !== '' ? ' ' : '') . $heroPart3) : '';

                        $heroAltTitleRaw = trim((string) homepage_setting('slide_2_title', 'Empowering the Next Generation of Legal Minds'));
                        $heroAltNeedle = 'Next Generation';
                        $heroAltPos = strpos($heroAltTitleRaw, $heroAltNeedle);
                        if ($heroAltPos !== false) {
                            $heroAltPart1 = substr($heroAltTitleRaw, 0, $heroAltPos);
                            $heroAltPart2 = $heroAltNeedle;
                            $heroAltPart3 = substr($heroAltTitleRaw, $heroAltPos + strlen($heroAltNeedle));
                        } else {
                            $heroAltPart1 = $heroAltTitleRaw;
                            $heroAltPart2 = '';
                            $heroAltPart3 = '';
                        }

                        $heroTypingPhrases = [
                            ['seg1' => $heroP1Seg, 'seg2' => $heroP2Seg, 'seg3' => $heroP3Seg],
                        ];
                        if ($heroAltTitleRaw !== '' && $heroAltTitleRaw !== $heroFullTitle) {
                            $heroTypingPhrases[] = ['seg1' => $heroAltPart1, 'seg2' => $heroAltPart2, 'seg3' => $heroAltPart3];
                        }
                    @endphp
                    <h1 class="hero-title hero-title-typing"
                        id="heroTypingTitle"
                        aria-label="{{ $heroFullTitle }}"
                        data-part1="{{ $heroPart1 }}"
                        data-part2="{{ $heroPart2 }}"
                        data-part3="{{ $heroPart3 }}"
                        data-phrases="{{ json_encode($heroTypingPhrases) }}">
                        <span class="hero-title-sizer-stack" aria-hidden="true">
                            <span class="hero-title-sizer hero-title-sizer-primary">{{ $heroPart1 }}@if($heroPart1 !== '' && $heroPart2 !== '') @endif<span class="hero-title-accent">{{ $heroPart2 }}</span>@if($heroPart3 !== '' && ($heroPart1 !== '' || $heroPart2 !== '')) @endif{{ $heroPart3 }}</span>
                            @if(count($heroTypingPhrases) > 1)
                                <span class="hero-title-sizer hero-title-sizer-secondary">{{ $heroAltPart1 }}@if($heroAltPart2 !== '')<span class="hero-title-accent">{{ $heroAltPart2 }}</span>@endif{{ $heroAltPart3 }}</span>
                            @endif
                        </span>
                        <span class="hero-title-live" aria-hidden="true"><span class="hero-typed-part1"></span><span class="hero-title-accent hero-typed-part2"></span><span class="hero-typed-part3"></span><span class="hero-typing-caret"></span></span>
                    </h1>

                    <p class="hero-subtitle">
                        {{ homepage_setting('slide_0_description', 'Access thousands of laws, cases, constitutional instruments, and legal news — all in one powerful, searchable platform built for legal professionals.') }}
                    </p>

                    <div class="hero-search-slot" id="heroSearchSlot">
                    <div class="hero-search{{ $isQuickSearch ? ' has-history-open' : '' }}" id="heroSearchWrapper">
                        <form action="{{ url('main_home_search') }}" method="GET" id="hero-search-form">
                            {{ csrf_field() }}
                            <div class="search-container" id="hero-search-container">
                                <span class="search-icon"><i class="fa-solid fa-magnifying-glass"></i></span>
                                <input type="text" name="search_text" id="hero-search-input"
                                       placeholder="{{ homepage_setting('slide_0_search_placeholder', 'Search any law, case, or legal document...') }}"
                                       autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false">
                                <button type="submit" class="search-btn" id="hero-search-btn">
                                    <span class="search-btn-content">{{ homepage_setting('slide_0_search_btn', 'Search') }}</span>
                                </button>
                            </div>

                            <div class="search-progress-bar" id="searchProgressBar">
                                <div class="search-progress-fill"></div>
                            </div>

                            <div class="search-empty-prompt" id="hero-search-prompt">
                                <i class="fa-solid fa-triangle-exclamation"></i>
                                <span>Search query cannot be empty. Please enter a keyword to search.</span>
                            </div>
                        </form>

                        <!-- Search History & Autocomplete Dropdown -->
                        <div class="search-history-dropdown" id="searchHistoryDropdown"></div>
                    </div>
                    </div>

                    <div class="search-hint">
                        {{ homepage_setting('slide_0_popular_prefix', 'Popular:') }}
                        @php
                            $tags = explode(',', homepage_setting('slide_0_popular_tags', 'Criminal Offences Act, 1992 Constitution, Land Act, Court of Appeal'));
                        @endphp
                        @foreach($tags as $tag)
                            @if(trim($tag) !== '')
                                <span>{{ trim($tag) }}</span>
                            @endif
                        @endforeach
                    </div>

                    <div class="hero-actions">
                        @guest
                            @if(request()->cookie('guest_access') && !(function_exists('is_researcher_event_mode') && is_researcher_event_mode()))
                                <a href="javascript:void(0)" onclick="openSignUpOptionsModal()" class="btn-hero-primary">
                                    Start Free Research <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            @else
                                <a href="{{ (function_exists('is_researcher_event_mode') && is_researcher_event_mode()) ? route('register', ['role' => 'researcher']) : '/get-started' }}" class="btn-hero-primary">
                                    Start Free Research <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            @endif
                        @else
                            <a href="/home" class="btn-hero-primary">
                                Open My Workspace <i class="fa-solid fa-arrow-right"></i>
                            </a>
                            <a href="#section-resources" class="btn-hero-secondary">
                                Browse Legal Library
                            </a>
                        @endguest
                    </div>
                </div>

                <!-- Right Column: Live Legal Repository Preview Card -->
                <div class="hero-preview-card">
                    <div class="preview-card-top">
                        <div>
                            <div class="preview-eyebrow">Live Legal Repository</div>
                            <div class="preview-heading">Ghana &amp; Global Legal Index</div>
                        </div>
                        <span class="preview-status-pill">Updated Daily</span>
                    </div>

                    <div class="preview-metrics-grid">
                        <div class="preview-metric-box">
                            <div class="preview-metric-label">{{ homepage_setting('slide_1_stat1_label', 'Laws & Acts') }}</div>
                            <div class="preview-metric-value emerald">{{ $stat1Short }}</div>
                        </div>
                        <div class="preview-metric-box">
                            <div class="preview-metric-label">{{ homepage_setting('slide_1_stat2_label', 'Case Laws') }}</div>
                            <div class="preview-metric-value amber">{{ $stat2Short }}</div>
                        </div>
                    </div>

                    <div class="preview-quick-panel">
                        <div class="preview-quick-header">
                            <span class="preview-quick-title">Direct Corpus Access</span>
                            <span class="preview-quick-tag">100% Searchable</span>
                        </div>
                        <div class="preview-quick-links">
                            <a href="/constitution/Republic/Ghana/1" class="preview-quick-link">
                                <span>1992 Constitution</span>
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                            <a href="/new-laws" class="preview-quick-link">
                                <span>Acts of Parliament</span>
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                            <a href="/existing-laws" class="preview-quick-link">
                                <span>Pre-1992 Laws</span>
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                            <a href="/judgement/Ghana" class="preview-quick-link">
                                <span>Ghana Case Laws</span>
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- ====== BROWSE LEGAL RESOURCES (6-IN-A-ROW PREMIUM CARDS) ====== -->
    @if(homepage_setting('slide_1_published', '1') == '1')
    <section class="section-light-muted" id="section-resources">
        <div class="resources-container">
            <div class="resources-header-row">
                <div class="section-header">
                    <div class="section-kicker">
                        <i class="fa-solid fa-compass"></i>
                        {{ homepage_setting('slide_1_browse_badge', 'Explore') }}
                    </div>
                    <h2 class="section-title">{{ homepage_setting('slide_1_browse_title', 'Browse Legal Resources') }}</h2>
                    <p class="section-subtitle">{{ homepage_setting('slide_1_browse_desc', "Navigate Ghana's most comprehensive collection of legislation, case law, and constitutional instruments.") }}</p>
                </div>
            </div>

            @php
                $showLegalNewsCard = homepage_setting('slide_1_news_visible', '0') == '1';
            @endphp
            <div class="resources-grid {{ $showLegalNewsCard ? '' : 'resources-grid--5' }}">
                <!-- 01: Constitution -->
                <a href="/constitution/Republic/Ghana/1" class="resource-card accent-emerald">
                    <div class="resource-card-top">
                        <span class="num-badge num-emerald"><i class="fa-solid fa-landmark-dome"></i></span>
                        <span class="resource-index">01</span>
                    </div>
                    <h3 class="resource-card-title">{{ homepage_setting('slide_1_card1_title', 'Constitution') }}</h3>
                    <p class="resource-card-desc">{{ homepage_setting('slide_1_card1_desc', 'Access the Constitution of Ghana along with constitutions of over 100 countries across Africa, Asia, the Americas, and Europe.') }}</p>
                    <span class="resource-card-link"><span>Explore</span> <i class="fa-solid fa-arrow-right"></i></span>
                </a>

                <!-- 02: Existing Laws -->
                <a href="/existing-laws" class="resource-card accent-amber">
                    <div class="resource-card-top">
                        <span class="num-badge num-amber"><i class="fa-solid fa-scroll"></i></span>
                        <span class="resource-index">02</span>
                    </div>
                    <h3 class="resource-card-title">{{ homepage_setting('slide_1_card2_title', 'Existing Laws') }}</h3>
                    <p class="resource-card-desc">{{ homepage_setting('slide_1_card2_desc', 'Access over 200 Ghanaian laws and enactments passed before the Fourth Republic, covering historical legislation and ordinances.') }}</p>
                    <span class="resource-card-link"><span>Explore</span> <i class="fa-solid fa-arrow-right"></i></span>
                </a>

                <!-- 03: Post-1992 Laws -->
                <a href="/new-laws" class="resource-card accent-rose">
                    <div class="resource-card-top">
                        <span class="num-badge num-rose"><i class="fa-solid fa-scale-balanced"></i></span>
                        <span class="resource-index">03</span>
                    </div>
                    <h3 class="resource-card-title">{{ homepage_setting('slide_1_card3_title', 'Post-1992 Laws') }}</h3>
                    <p class="resource-card-desc">{{ homepage_setting('slide_1_card3_desc', 'Access over 200 consolidated laws of Ghana including Acts, Regulations, and Amendments enacted in the Fourth Republic.') }}</p>
                    <span class="resource-card-link"><span>Explore</span> <i class="fa-solid fa-arrow-right"></i></span>
                </a>

                <!-- 04: Case Laws -->
                <a href="/judgement/Ghana" class="resource-card accent-blue">
                    <div class="resource-card-top">
                        <span class="num-badge num-blue"><i class="fa-solid fa-gavel"></i></span>
                        <span class="resource-index">04</span>
                    </div>
                    <h3 class="resource-card-title">{{ homepage_setting('slide_1_card4_title', 'Case Laws') }}</h3>
                    <p class="resource-card-desc">{{ homepage_setting('slide_1_card4_desc', 'Access decided cases in Ghana including Supreme Court, High Court, and Court of Appeal rulings and judgments.') }}</p>
                    <span class="resource-card-link"><span>Explore</span> <i class="fa-solid fa-arrow-right"></i></span>
                </a>

                @if($showLegalNewsCard)
                <!-- 05: Legal News -->
                @if(homepage_setting('slide_1_news_coming_soon', '1') == '1')
                <div class="resource-card accent-purple card-disabled">
                    <div class="resource-card-top">
                        <span class="num-badge num-purple"><i class="fa-solid fa-newspaper"></i></span>
                        <span class="card-status-tag">{{ homepage_setting('slide_1_news_badge', 'Soon') }}</span>
                    </div>
                    <h3 class="resource-card-title">{{ homepage_setting('slide_1_card5_title', 'Legal News') }}</h3>
                    <p class="resource-card-desc">{{ homepage_setting('slide_1_card5_desc', 'Stay updated with relevant legal and business news content from Ghana, Africa, Asia, Europe, and America.') }}</p>
                    <span class="resource-card-link"><span>{{ homepage_setting('slide_1_news_btn_text', 'Coming Soon') }}</span> <i class="fa-regular fa-clock"></i></span>
                </div>
                @else
                <a href="/News/Ghana-News/1" class="resource-card accent-purple">
                    <div class="resource-card-top">
                        <span class="num-badge num-purple"><i class="fa-solid fa-newspaper"></i></span>
                        <span class="resource-index">05</span>
                    </div>
                    <h3 class="resource-card-title">{{ homepage_setting('slide_1_card5_title', 'Legal News') }}</h3>
                    <p class="resource-card-desc">{{ homepage_setting('slide_1_card5_desc', 'Stay updated with relevant legal and business news content from Ghana, Africa, Asia, Europe, and America.') }}</p>
                    <span class="resource-card-link"><span>Read News</span> <i class="fa-solid fa-arrow-right"></i></span>
                </a>
                @endif
                @endif

                <!-- Legal Blog & Commentary -->
                <a href="/blog" class="resource-card accent-slate">
                    <div class="resource-card-top">
                        <span class="num-badge num-slate"><i class="fa-solid fa-feather-pointed"></i></span>
                        <span class="resource-index">{{ $showLegalNewsCard ? '06' : '05' }}</span>
                    </div>
                    <h3 class="resource-card-title">Legal Blog</h3>
                    <p class="resource-card-desc">Read in-depth legal articles, case analyses, and commentary published by lawyers, researchers, and law students across Ghana.</p>
                    <span class="resource-card-link"><span>Articles</span> <i class="fa-solid fa-arrow-right"></i></span>
                </a>
            </div>
        </div>
    </section>

    <!-- ====== PLATFORM STATS & WHY LEGALS FORUM (SOLID WHITE) ====== -->
    <section class="section-light-white" id="section-why">
        <div class="container">
            @if(homepage_setting('slide_1_stats_published', '1') == '1')
            <div class="stats-strip" id="statsStrip">
                <div class="stat-cell">
                    <div class="stat-number blue" data-target="{{ homepage_setting('slide_1_stat1_num', '10000') }}">0</div>
                    <div class="stat-label">{{ homepage_setting('slide_1_stat1_label', 'Laws & Acts') }}</div>
                </div>
                <div class="stat-cell">
                    <div class="stat-number gold" data-target="{{ homepage_setting('slide_1_stat2_num', '5000') }}">0</div>
                    <div class="stat-label">{{ homepage_setting('slide_1_stat2_label', 'Case Laws') }}</div>
                </div>
                <div class="stat-cell">
                    <div class="stat-number emerald" data-target="{{ homepage_setting('slide_1_stat3_num', '100') }}">0</div>
                    <div class="stat-label">{{ homepage_setting('slide_1_stat3_label', 'Constitutions') }}</div>
                </div>
                <div class="stat-cell">
                    <div class="stat-number violet" data-target="{{ homepage_setting('slide_1_stat4_num', '50000') }}">0</div>
                    <div class="stat-label">{{ homepage_setting('slide_1_stat4_label', 'Registered Users') }}</div>
                </div>
            </div>
            @endif

            <div class="section-header">
                <div class="section-kicker">
                    <i class="fa-solid fa-award"></i>
                    {{ homepage_setting('slide_1_features_badge', 'Why Legals Forum') }}
                </div>
                <h2 class="section-title">{{ homepage_setting('slide_1_features_title', 'Built for Legal Professionals') }}</h2>
                <p class="section-subtitle">{{ homepage_setting('slide_1_features_desc', 'Our platform is engineered to streamline your legal research workflow with powerful tools and complete accuracy.') }}</p>
            </div>

            @php
                $whyCards = [
                    [
                        'icon' => 'fa-magnifying-glass',
                        'title' => homepage_setting('slide_1_f1_title', 'Precise Search'),
                        'desc' => homepage_setting('slide_1_f1_desc', 'Find exactly what you need, fast. Advanced search filters and keyword matching help you locate the exact statute, case citation, court, or constitutional provision — not just related results. Perfect for exams, briefs, theses, and opinions.'),
                    ],
                    [
                        'icon' => 'fa-book-open',
                        'title' => homepage_setting('slide_1_f2_title', 'Library'),
                        'desc' => homepage_setting('slide_1_f2_desc', 'Your entire legal library in one place. Access 10K+ Laws & Acts, 5K+ Case Laws, the Constitution, Constitutional Instruments, New Laws, Existing Laws, and the Legal Blog. Download, bookmark, and organize your research effortlessly from any device.'),
                    ],
                    [
                        'icon' => 'fa-users',
                        'title' => homepage_setting('slide_1_f3_title', 'Collaboration'),
                        'desc' => homepage_setting('slide_1_f3_desc', "Never research alone. Join Chatrooms and discussion groups for students, lawyers, and researchers to ask questions, debate cases, share insights, and get peer feedback. Read and publish case analyses and commentary on the Legal Blog and build your reputation in Ghana’s legal community."),
                    ],
                    [
                        'icon' => 'fa-headset',
                        'title' => homepage_setting('slide_1_f4_title', 'Support'),
                        'desc' => homepage_setting('slide_1_f4_desc', 'Always on, always current. Cloud-based platform available 24/7 from any device — in the library, in chambers, in court, or at home. Updated daily so you never cite an outdated law, with support when you need it.'),
                    ],
                    [
                        'icon' => 'fa-database',
                        'title' => homepage_setting('slide_1_f5_title', 'Comprehensive'),
                        'desc' => homepage_setting('slide_1_f5_desc', 'One of the largest collections of Ghanaian legislation — from pre-independence ordinances to the latest Acts of Parliament, plus Supreme Court, High Court, and Court of Appeal rulings, and the Ghana & Global Legal Index. Depth, breadth, and accuracy in one place.'),
                    ],
                ];
            @endphp

            <div class="features-carousel-shell" id="whyFeaturesCarousel">
                <div class="why-mobile-tabs" role="tablist" aria-label="Why Choose Us features">
                    @foreach($whyCards as $idx => $wCard)
                        <button type="button" class="why-mobile-tab {{ $idx === 0 ? 'is-active' : '' }}" data-why-index="{{ $idx }}" role="tab" aria-selected="{{ $idx === 0 ? 'true' : 'false' }}">
                            <i class="fa-solid {{ $wCard['icon'] }}" aria-hidden="true"></i>
                            <span>{{ $wCard['title'] }}</span>
                        </button>
                    @endforeach
                </div>

                <div class="features-grid">
                    @foreach($whyCards as $idx => $wCard)
                        <div class="feature-card {{ $idx === 0 ? 'is-mobile-active' : '' }}" data-why-card="{{ $idx }}">
                            <div class="feature-icon"><i class="fa-solid {{ $wCard['icon'] }}"></i></div>
                            <h3 class="feature-title">{{ $wCard['title'] }}</h3>
                            <p class="feature-desc">{{ $wCard['desc'] }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="why-mobile-controls">
                    <button type="button" class="why-mobile-nav-btn" id="whyMobilePrev" aria-label="Previous feature">
                        <i class="fa-solid fa-chevron-left"></i>
                    </button>
                    <div class="why-mobile-indicator">
                        <div class="why-mobile-dots" role="tablist" aria-label="Select feature card">
                            @foreach($whyCards as $idx => $wCard)
                                <button type="button" class="why-mobile-dot {{ $idx === 0 ? 'is-active' : '' }}" data-why-dot="{{ $idx }}" aria-label="Show {{ $wCard['title'] }}"></button>
                            @endforeach
                        </div>
                        <span class="why-mobile-counter" id="whyMobileCounter">1 / {{ count($whyCards) }}</span>
                    </div>
                    <button type="button" class="why-mobile-nav-btn" id="whyMobileNext" aria-label="Next feature">
                        <i class="fa-solid fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- ====== STUDENTS SECTION ====== -->
    @if(homepage_setting('slide_2_published', '1') == '1')
    <section class="section-light-muted" id="section-students">
        <div class="container">
            <div class="students-grid">
                <div>
                    <div class="section-kicker">
                        <i class="fa-solid fa-graduation-cap"></i>
                        {{ homepage_setting('slide_2_badge', 'For Law Students') }}
                    </div>
                    @php
                        $studentsTitleRaw = trim((string) homepage_setting('slide_2_title', 'Empowering the Next Generation of Legal Minds'));
                        $studentsHighlightNeedle = 'Next Generation';
                        $studentsHighlightPos = strpos($studentsTitleRaw, $studentsHighlightNeedle);
                        if ($studentsHighlightPos !== false) {
                            $studentsPart1 = substr($studentsTitleRaw, 0, $studentsHighlightPos);
                            $studentsPart2 = $studentsHighlightNeedle;
                            $studentsPart3 = substr($studentsTitleRaw, $studentsHighlightPos + strlen($studentsHighlightNeedle));
                        } else {
                            $studentsPart1 = $studentsTitleRaw;
                            $studentsPart2 = '';
                            $studentsPart3 = '';
                        }
                    @endphp
                    <h2 class="students-title students-title-typing"
                        id="studentsTypingTitle"
                        aria-label="{{ $studentsTitleRaw }}"
                        data-part1="{{ $studentsPart1 }}"
                        data-part2="{{ $studentsPart2 }}"
                        data-part3="{{ $studentsPart3 }}">
                        <span class="hero-title-sizer" aria-hidden="true">{{ $studentsPart1 }}@if($studentsPart2 !== '')<span class="highlight">{{ $studentsPart2 }}</span>@endif{{ $studentsPart3 }}</span>
                        <span class="hero-title-live" aria-hidden="true"><span class="students-typed-part1"></span><span class="highlight students-typed-part2"></span><span class="students-typed-part3"></span><span class="hero-typing-caret students-typing-caret"></span></span>
                    </h2>
                    <p class="students-desc">
                        {{ homepage_setting('slide_2_desc', "Whether you're preparing for exams, writing a thesis, or building practical research skills — Legals Forum gives you the same tools used by practising lawyers, at your fingertips.") }}
                    </p>

                    <ul class="student-benefits">
                        <li class="student-benefit">
                            <div class="benefit-icon gold"><i class="fa-solid fa-book-open-reader"></i></div>
                            <div class="benefit-text">
                                <h4>{{ homepage_setting('slide_2_bullet1_title', 'Exam & Thesis Preparation') }}</h4>
                                <p>{{ homepage_setting('slide_2_bullet1_desc', 'Quickly find statutes, case citations, and constitutional provisions to strengthen your academic work.') }}</p>
                            </div>
                        </li>
                        <li class="student-benefit">
                            <div class="benefit-icon blue"><i class="fa-solid fa-wallet"></i></div>
                            <div class="benefit-text">
                                <h4>{{ homepage_setting('slide_2_bullet2_title', 'Affordable Access') }}</h4>
                                <p>{{ homepage_setting('slide_2_bullet2_desc', 'Student-friendly subscription plans so cost never stands between you and quality legal research.') }}</p>
                            </div>
                        </li>
                        <li class="student-benefit">
                            <div class="benefit-icon emerald"><i class="fa-solid fa-laptop-code"></i></div>
                            <div class="benefit-text">
                                <h4>{{ homepage_setting('slide_2_bullet3_title', 'Research Anywhere, Anytime') }}</h4>
                                <p>{{ homepage_setting('slide_2_bullet3_desc', 'Access from your phone, tablet, or laptop — in the library, at home, or on campus. No heavy textbooks needed.') }}</p>
                            </div>
                        </li>
                        <li class="student-benefit">
                            <div class="benefit-icon violet"><i class="fa-solid fa-briefcase"></i></div>
                            <div class="benefit-text">
                                <h4>{{ homepage_setting('slide_2_bullet4_title', 'Career-Ready Skills') }}</h4>
                                <p>{{ homepage_setting('slide_2_bullet4_desc', 'Build the digital legal research skills that top law firms and chambers expect from modern graduates.') }}</p>
                            </div>
                        </li>
                    </ul>

                    <a href="/subscription" class="btn-solid-teal">
                        <i class="fa-solid fa-graduation-cap"></i>
                        {{ homepage_setting('slide_2_btn_text', 'Claim Student Discount') }}
                    </a>
                </div>

                <div>
                    <div class="student-quote-card">
                        <div class="quote-mark">&ldquo;</div>
                        <p class="quote-text">{{ homepage_setting('slide_2_quote', "Legals Forum made my final year research so much easier. I could find cases and statutes in minutes instead of spending hours in the library. It's an essential tool for every law student in Ghana.") }}</p>
                        <div class="quote-author">
                            <div class="quote-avatar">AK</div>
                            <div>
                                <div class="quote-name">{{ homepage_setting('slide_2_author', 'Ama K.') }}</div>
                                <div class="quote-role">{{ homepage_setting('slide_2_author_role', 'LLB Graduate, University of Ghana') }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="student-stats-grid">
                        <div class="student-stat-card">
                            <div class="student-stat-number s-gold">{{ homepage_setting('slide_2_tstat1_num', '15K+') }}</div>
                            <div class="student-stat-label">{{ homepage_setting('slide_2_tstat1_label', 'Student Users') }}</div>
                        </div>
                        <div class="student-stat-card">
                            <div class="student-stat-number s-blue">{{ homepage_setting('slide_2_tstat2_num', '12') }}</div>
                            <div class="student-stat-label">{{ homepage_setting('slide_2_tstat2_label', 'Universities') }}</div>
                        </div>
                        <div class="student-stat-card">
                            <div class="student-stat-number s-emerald">{{ homepage_setting('slide_2_tstat3_num', '24/7') }}</div>
                            <div class="student-stat-label">{{ homepage_setting('slide_2_tstat3_label', 'Always Available') }}</div>
                        </div>
                        <div class="student-stat-card">
                            <div class="student-stat-number s-violet">{{ homepage_setting('slide_2_tstat4_num', 'Free') }}</div>
                            <div class="student-stat-label">{{ homepage_setting('slide_2_tstat4_label', 'To Get Started') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- ====== CUSTOM ADMIN SLIDES (IF ANY PUBLISHED) ====== -->
    @foreach($customSlides as $cSlide)
    <section class="custom-slide-section" id="custom-slide-{{ $cSlide->id }}">
        <div class="container">
            <div class="custom-slide-grid">
                <div>
                    @if($cSlide->is_coming_soon)
                        <div class="card-status-tag" style="display: inline-flex; align-items: center; gap: 6px; margin-bottom: 14px;">
                            <i class="fa-solid fa-lock"></i> Coming Soon
                        </div>
                    @endif
                    @if($cSlide->subtitle)
                        <div>
                            <div class="section-kicker">
                                <i class="fa-solid {{ $cSlide->icon ?: 'fa-circle-dot' }}"></i>
                                {{ $cSlide->subtitle }}
                            </div>
                        </div>
                    @endif
                    <h2 class="section-title">{{ $cSlide->title }}</h2>
                    @if($cSlide->content)
                        <p class="section-subtitle" style="margin-bottom: 24px;">{!! nl2br(e($cSlide->content)) !!}</p>
                    @endif
                    @if($cSlide->is_coming_soon)
                        <span class="btn-nav-outline" style="display: inline-flex; align-items: center; gap: 8px; opacity: 0.7; cursor: not-allowed;">
                            <i class="fa-solid fa-hourglass-half"></i> Coming Soon
                        </span>
                    @elseif($cSlide->btn_text)
                        <a href="{{ $cSlide->btn_link ?: '#' }}" class="btn-solid-teal">
                            {{ $cSlide->btn_text }} <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    @endif
                </div>
                <div class="custom-slide-visual">
                    <div class="custom-slide-icon-box">
                        <i class="fa-solid {{ $cSlide->icon ?: 'fa-circle-dot' }}"></i>
                    </div>
                    <h4 style="font-family: var(--font-display); font-size: 18px; font-weight: 700; color: var(--text-dark); margin-bottom: 8px;">{{ $cSlide->title }}</h4>
                    <p style="font-size: 13.5px; color: var(--text-body);">Explore this section's features and resources on Legals Forum.</p>
                </div>
            </div>
        </div>
    </section>
    @endforeach

    <!-- ====== CTA BAND ====== -->
    @guest
    <section class="cta-band">
        <div class="container">
            <div class="cta-box">
                <div class="cta-copy">
                    <h2 class="cta-title">{{ homepage_setting('slide_2_cta_title', 'Start Your Legal Research Today') }}</h2>
                    <p class="cta-subtitle">{{ homepage_setting('slide_2_cta_desc', 'Join thousands of legal professionals, students, and researchers who trust Legals Forum for accurate and efficient legal research.') }}</p>
                </div>
                <div class="cta-buttons">
                    <a href="{{ route('register') }}" class="btn-hero-primary">
                        <i class="fa-solid fa-user-plus"></i>
                        {{ homepage_setting('slide_2_cta_btn1_text', 'Create Account') }}
                    </a>
                    <a href="{{ route('login') }}" class="btn-hero-secondary">
                        <i class="fa-solid fa-arrow-right-to-bracket"></i>
                        {{ homepage_setting('slide_2_cta_btn2_text', 'Sign In') }}
                    </a>
                </div>
            </div>
        </div>
    </section>
    @endguest

    <!-- ====== FOOTER ====== -->
    <footer class="footer">
        <div class="container">
            <div class="footer-top">
                <div class="footer-brand">
                    <a href="/" class="nav-logo">
                        @include('partials._header_brand_mark')
                        <span class="nav-logo-text" style="color: #ffffff;">Legals Forum</span>
                    </a>
                    <p>Ghana's premier cloud-based legal research platform. Providing efficient access to legislation, case law, and constitutional resources.</p>
                </div>
                <div class="footer-col">
                    <h4>Resources</h4>
                    <a href="/constitution/Republic/Ghana/1">Constitution</a>
                    <a href="/existing-laws">Existing Laws</a>
                    <a href="/new-laws">New Laws</a>
                    <a href="/judgement/Ghana">Case Laws</a>
                    <a href="/blog">Legal Blog</a>
                    @if($showLegalNewsCard)
                        @if(homepage_setting('slide_1_news_coming_soon', '1') == '1')
                            <a href="javascript:void(0);" style="opacity: 0.65; cursor: default;" title="Coming Soon">
                                Legal News <span style="font-size: 10px; padding: 2px 6px; border-radius: 4px; background: #2d2128; color: #fda4af; margin-left: 4px;">Soon</span>
                            </a>
                        @else
                            <a href="/News/Ghana-News/1">Legal News</a>
                        @endif
                    @endif
                </div>
                <div class="footer-col">
                    <h4>Account</h4>
                    <a href="{{ route('login') }}">Log In</a>
                    <a href="{{ route('register') }}">Sign Up</a>
                    <a href="{{ route('pricing') }}">Subscription</a>
                </div>
                <div class="footer-col">
                    <h4>Contact</h4>
                    <a href="mailto:info@legalsforum.com"><i class="fa-solid fa-envelope" style="width: 18px;"></i> info@legalsforum.com</a>
                    <a href="tel:+233550688597"><i class="fa-solid fa-phone" style="width: 18px;"></i> Contact Us</a>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} {{ setting('site.title') }}. All rights reserved.</p>
                <div class="footer-socials">
                    <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" aria-label="Twitter"><i class="fa-brands fa-x-twitter"></i></a>
                    <a href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <!-- ====== BACK TO TOP BUTTON ====== -->
    @php
        $showStandaloneSupportFab = auth()->check() && auth()->user()->hasFullAccess();
    @endphp

    <button type="button" id="backToTopBtn" class="back-to-top-btn{{ $showStandaloneSupportFab ? ' has-feedback-fab' : '' }}" onclick="window.scrollTo({ top: 0, behavior: 'smooth' })" aria-label="Back to top" title="Back to top">
        <i class="fa-solid fa-arrow-up"></i>
    </button>

    <!-- ====== SUPPORT / FEEDBACK FLOATING BUTTON & MODAL ====== -->
    @if($showStandaloneSupportFab)
    <button type="button" onclick="openFeedbackModal()" id="feedback-trigger-btn" class="feedback-fab" aria-label="Support & Feedback">
        <i class="fa-solid fa-comments" id="feedback-icon"></i>
        <span>Support</span>
    </button>
    @endif

    <div id="feedback-modal" class="feedback-modal-overlay">
        <div id="feedback-modal-card" class="feedback-modal-card">
            <div class="feedback-modal-header">
                <h3><i class="fa-solid fa-headset" style="color: var(--brand-primary);"></i> Support</h3>
                <button type="button" onclick="closeFeedbackModal()" class="feedback-modal-close" aria-label="Close">&times;</button>
            </div>

            <div id="feedback-form-container">
                <form id="ajax-feedback-form" onsubmit="submitFeedbackForm(event)">
                    @csrf
                    <div class="feedback-field">
                        <label for="feedback-name">Your Name (Optional)</label>
                        <input id="feedback-name" type="text" name="name" value="{{ auth()->user() ? auth()->user()->name . ' ' . auth()->user()->lname : '' }}" placeholder="John Doe">
                    </div>
                    <div class="feedback-field">
                        <label for="feedback-email">Email Address <span style="color: var(--brand-rose);">*</span></label>
                        <input id="feedback-email" type="email" name="email" value="{{ auth()->user() ? auth()->user()->email : '' }}" placeholder="john@example.com" required>
                    </div>
                    <div class="feedback-field">
                        <label for="feedback-type">Feedback Type</label>
                        <select id="feedback-type" name="type" required>
                            <option value="complaint">Complaint</option>
                            <option value="suggestion">Suggestion</option>
                        </select>
                    </div>
                    <div class="feedback-field">
                        <label for="feedback-subject">Subject</label>
                        <input id="feedback-subject" type="text" name="subject" required placeholder="Brief topic summary">
                    </div>
                    <div class="feedback-field" style="margin-bottom: 18px;">
                        <label for="feedback-message">Message Description</label>
                        <textarea id="feedback-message" name="message" rows="4" required placeholder="Describe your issue or suggestion in detail..."></textarea>
                    </div>

                    <button type="submit" id="feedback-submit-btn" class="feedback-submit-btn">
                        <i class="fa-solid fa-paper-plane"></i> Submit Feedback
                    </button>
                </form>
            </div>

            <div id="feedback-success-container" style="display: none; text-align: center; padding: 32px 0;">
                <div style="width: 60px; height: 60px; background: #dcfce7; color: #15803d; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 26px; margin-bottom: 16px;">
                    <i class="fa-solid fa-check"></i>
                </div>
                <h4 style="font-family: var(--font-display); font-size: 18px; font-weight: 800; color: var(--text-dark); margin-bottom: 8px;">Submission Successful!</h4>
                <p style="font-size: 14px; color: var(--text-body); line-height: 1.55;">Thank you for your feedback. Our administrative team will review it and reply via email shortly.</p>
            </div>
        </div>
    </div>

    <!-- ====== FEEDBACK MODAL SCRIPT ====== -->
    <script>
        function openFeedbackModal() {
            const modal = document.getElementById('feedback-modal');
            const card = document.getElementById('feedback-modal-card');
            document.body.classList.add('feedback-modal-open');
            modal.style.display = 'flex';
            setTimeout(() => {
                modal.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, 10);
        }

        function closeFeedbackModal() {
            const modal = document.getElementById('feedback-modal');
            const card = document.getElementById('feedback-modal-card');
            document.body.classList.remove('feedback-modal-open');
            modal.style.opacity = '0';
            card.style.transform = 'translateY(18px)';
            setTimeout(() => {
                modal.style.display = 'none';
                document.getElementById('feedback-form-container').style.display = 'block';
                document.getElementById('feedback-success-container').style.display = 'none';
                document.getElementById('ajax-feedback-form').reset();
            }, 220);
        }

        function submitFeedbackForm(event) {
            event.preventDefault();
            const form = document.getElementById('ajax-feedback-form');
            const formData = new FormData(form);
            const submitBtn = document.getElementById('feedback-submit-btn');

            submitBtn.disabled = true;
            submitBtn.innerHTML = `<i class="fa-solid fa-spinner fa-spin"></i> Submitting...`;

            fetch('{{ route("complaints.store") }}', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('feedback-form-container').style.display = 'none';
                    document.getElementById('feedback-success-container').style.display = 'block';
                    setTimeout(() => closeFeedbackModal(), 3000);
                } else {
                    const errorMsg = (data.errors && data.errors.email ? data.errors.email[0] : null)
                                  || (data.errors ? Object.values(data.errors).flat().join('\n') : null)
                                  || data.message
                                  || 'An error occurred during submission. Sender email is compulsory.';
                    alert(errorMsg);
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = `<i class="fa-solid fa-paper-plane"></i> Submit Feedback`;
                }
            })
            .catch(err => {
                console.error('Error submitting feedback:', err);
                document.getElementById('feedback-form-container').style.display = 'none';
                document.getElementById('feedback-success-container').style.display = 'block';
                setTimeout(() => closeFeedbackModal(), 3000);
            });
        }
    </script>

    <!-- ====== MAIN INTERACTIVITY, STATS COUNTER, AUTOCOMPLETE & SEARCH HISTORY ====== -->
    <script>
        const nav = document.getElementById('mainNav');
        const backToTopBtn = document.getElementById('backToTopBtn');

        window.addEventListener('scroll', () => {
            if (nav) {
                nav.classList.toggle('scrolled', window.scrollY > 12);
            }
            if (backToTopBtn) {
                backToTopBtn.classList.toggle('visible', window.scrollY > 380);
            }
        });

        // Close user dropdown when clicking outside
        document.addEventListener('click', (e) => {
            const dropdown = document.getElementById('userDropdown');
            if (dropdown && !dropdown.contains(e.target)) {
                dropdown.classList.remove('active');
            }
        });

        // Backward-compatible section navigation helper
        const slideTargets = {!! json_encode(array_column($slides, 'target')) !!};
        function goToSlide(slideIndex) {
            const targetId = slideTargets[slideIndex];
            if (targetId) {
                const el = document.getElementById(targetId);
                if (el) el.scrollIntoView({ behavior: 'smooth' });
            }
        }

        // Stats counter animation when visible
        let countersAnimated = false;
        function animateCounters() {
            if (countersAnimated) return;
            countersAnimated = true;

            document.querySelectorAll('.stat-number[data-target]').forEach(counter => {
                const target = parseInt(counter.getAttribute('data-target'), 10);
                if (isNaN(target)) return;
                const duration = 1400;
                const startTime = performance.now();

                function updateCounter(currentTime) {
                    const elapsed = currentTime - startTime;
                    const progress = Math.min(elapsed / duration, 1);
                    const eased = 1 - Math.pow(1 - progress, 3);
                    const current = Math.floor(eased * target);

                    if (target >= 1000) {
                        counter.textContent = (current / 1000).toFixed(current >= target ? 0 : 1) + 'K+';
                    } else {
                        counter.textContent = current + '+';
                    }

                    if (progress < 1) {
                        requestAnimationFrame(updateCounter);
                    }
                }
                requestAnimationFrame(updateCounter);
            });
        }

        const statsStrip = document.getElementById('statsStrip');
        if (statsStrip && 'IntersectionObserver' in window) {
            const statsObserver = new IntersectionObserver((entries) => {
                if (entries.some(entry => entry.isIntersecting)) {
                    animateCounters();
                    statsObserver.disconnect();
                }
            }, { threshold: 0.25 });
            statsObserver.observe(statsStrip);
        } else {
            animateCounters();
        }

        // ============================================
        // SEARCH FORM, AUTOCOMPLETE & SEARCH HISTORY
        // ============================================
        const heroSearchForm = document.getElementById('hero-search-form');
        const heroSearchBtn = document.getElementById('hero-search-btn');
        const heroSearchInput = document.getElementById('hero-search-input');
        const heroSearchContainer = document.getElementById('hero-search-container');
        const heroSearchPrompt = document.getElementById('hero-search-prompt');
        const searchProgressBar = document.getElementById('searchProgressBar');
        const searchHistoryDropdown = document.getElementById('searchHistoryDropdown');

        let isSearchSubmitting = false;
        let searchHistoryCache = null;
        let searchHistoryFetching = false;
        let searchHistoryVisible = false;
        let lastHistoryOpenedTime = 0;

        @php
            $popularTagsList = array_values(array_filter(array_map('trim', explode(',', homepage_setting('slide_0_popular_tags', 'Criminal Offences Act, 1992 Constitution, Land Act, Court of Appeal')))));
        @endphp
        const defaultPopularSearches = {!! json_encode($popularTagsList) !!};

        function showSearchingUI() {
            if (heroSearchBtn) {
                heroSearchBtn.classList.add('is-searching');
                heroSearchBtn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> <span>Searching...</span>';
            }
            if (searchProgressBar) searchProgressBar.classList.add('active');
            if (heroSearchPrompt) heroSearchPrompt.style.display = 'none';
        }

        function getLocalSearchHistory() {
            try {
                return JSON.parse(localStorage.getItem('lawsforum_recent_searches') || '[]');
            } catch (e) {
                return [];
            }
        }

        function saveLocalSearchHistory(query) {
            if (!query || !query.trim()) return;
            try {
                let list = getLocalSearchHistory();
                list = list.filter(item => item.search_text.toLowerCase() !== query.trim().toLowerCase());
                list.unshift({
                    id: 'loc_' + Date.now(),
                    search_text: query.trim(),
                    searched_at: 'Just now'
                });
                localStorage.setItem('lawsforum_recent_searches', JSON.stringify(list.slice(0, 10)));
            } catch (e) {}
        }

        function getPopularTagsList() {
            const spans = document.querySelectorAll('.search-hint span');
            if (spans && spans.length > 0) {
                const list = Array.from(spans).map(s => s.innerText.trim()).filter(Boolean);
                if (list.length > 0) return list;
            }
            return defaultPopularSearches || ['tax', 'finance', 'land', 'rent'];
        }

        function renderSearchHistory(data) {
            if (!searchHistoryDropdown) return;
            lastHistoryOpenedTime = Date.now();

            let html = '';
            const popularTags = getPopularTagsList();

            if (popularTags && popularTags.length > 0) {
                html += '<div style="flex-shrink: 0;">';
                html += '<div class="search-history-header">';
                html += '<span class="search-history-header-title"><i class="fa-solid fa-fire" style="color:#0d645d;"></i> Popular Suggestions</span>';
                html += '</div>';
                html += '<div style="display:flex; flex-wrap:wrap; gap:7px; padding-bottom:' + (data && data.length > 0 ? '12px' : '2px') + '; border-bottom:' + (data && data.length > 0 ? '1px solid #e2e8f0' : 'none') + ';">';
                popularTags.forEach(term => {
                    const escapedTerm = term.replace(/"/g, '&quot;').replace(/</g, '&lt;');
                    html += '<div class="popular-chip-item search-history-item" data-query="' + escapedTerm + '">';
                    html += '<i class="fa-solid fa-arrow-trend-up" style="color:#0f766e; font-size:11px;"></i>';
                    html += '<span>' + escapedTerm + '</span>';
                    html += '</div>';
                });
                html += '</div></div>';
            }

            if (data && data.length > 0) {
                html += '<div style="flex-shrink: 0; margin-top: 10px;">';
                html += '<div class="search-history-header">';
                html += '<span class="search-history-header-title"><i class="fa-solid fa-clock-rotate-left" style="color:#0f766e;"></i> Recent Searches</span>';
                html += '<div style="display:flex; align-items:center; gap:10px;">';
                @auth
                html += '<a href="/accounts/search-history" style="font-size:12px; font-weight:700; color:#0f766e; text-decoration:none;">Full History &rarr;</a>';
                @endauth
                html += '<button type="button" class="search-history-clear-btn" onclick="clearSearchHistory(event)">Clear All</button>';
                html += '</div>';
                html += '</div></div>';

                html += '<div class="recent-searches-scroll-area">';
                data.forEach(item => {
                    const escapedQuery = item.search_text.replace(/"/g, '&quot;').replace(/</g, '&lt;');
                    html += '<div class="search-history-item" data-query="' + escapedQuery + '" data-id="' + item.id + '">';
                    html += '<div class="search-history-item-icon"><i class="fa-solid fa-magnifying-glass"></i></div>';
                    html += '<div class="search-history-item-text">';
                    html += '<div class="search-history-item-query">' + escapedQuery + '</div>';
                    html += '<div class="search-history-item-time">' + (item.searched_at || 'Recently') + '</div>';
                    html += '</div>';
                    html += '<button type="button" class="search-history-item-delete" onclick="deleteSearchHistoryItem(event, \'' + item.id + '\')" title="Remove"><i class="fa-solid fa-xmark"></i></button>';
                    html += '</div>';
                });
                html += '</div>';
            }

            searchHistoryDropdown.innerHTML = html;
            openSearchTakeover();

            searchHistoryDropdown.querySelectorAll('.search-history-item').forEach(item => {
                item.addEventListener('click', (e) => {
                    if (e.target.closest('.search-history-item-delete')) return;
                    const query = item.getAttribute('data-query');
                    if (heroSearchInput && query) {
                        heroSearchInput.value = query;
                        saveLocalSearchHistory(query);
                        isSearchSubmitting = true;
                        showSearchingUI();
                        heroSearchForm.submit();
                    }
                });
            });
        }

        function renderHeroAutocomplete(suggestions, didYouMean, query) {
            if (!searchHistoryDropdown) return;
            lastHistoryOpenedTime = Date.now();

            if ((!suggestions || suggestions.length === 0) && !didYouMean) return;

            let html = '';

            if (didYouMean && didYouMean.toLowerCase() !== query.toLowerCase()) {
                const escapedCorrection = didYouMean.replace(/"/g, '&quot;').replace(/</g, '&lt;');
                html += '<div style="flex-shrink: 0; margin-bottom: 8px;">';
                html += '<div class="search-history-header"><span class="search-history-header-title"><i class="fa-solid fa-wand-magic-sparkles" style="color:#0d645d;"></i> Spelling Suggestion</span></div>';
                html += '<div class="search-history-item" data-query="' + escapedCorrection + '" style="background: #f0fdfa; border: 1px solid #a7f3d0;">';
                html += '<div class="search-history-item-icon" style="background:#ecfdf5; color:#065f46;"><i class="fa-solid fa-wand-magic-sparkles"></i></div>';
                html += '<div class="search-history-item-text"><div class="search-history-item-query">Did you mean: <strong>' + escapedCorrection + '</strong>?</div></div>';
                html += '<span class="search-sugg-badge sugg-spell">Fix</span>';
                html += '</div></div>';
            }

            if (suggestions && suggestions.length > 0) {
                html += '<div class="search-history-header"><span class="search-history-header-title"><i class="fa-solid fa-lightbulb" style="color:#0f766e;"></i> Suggestions</span></div>';
                html += '<div class="recent-searches-scroll-area">';
                suggestions.forEach(item => {
                    const originalText = item.text || '';
                    const escapedText = originalText.replace(/"/g, '&quot;').replace(/</g, '&lt;');
                    let badgeHtml = '<span class="search-sugg-badge sugg-term">Term</span>';
                    let iconHtml = '<i class="fa-solid fa-magnifying-glass"></i>';

                    if (item.type === 'legislation') {
                        badgeHtml = '<span class="search-sugg-badge sugg-act"><i class="fa-solid fa-scale-balanced"></i> Law</span>';
                        iconHtml = '<i class="fa-solid fa-book-bookmark"></i>';
                    } else if (item.type === 'case_law') {
                        badgeHtml = '<span class="search-sugg-badge sugg-case"><i class="fa-solid fa-gavel"></i> Case</span>';
                        iconHtml = '<i class="fa-solid fa-gavel"></i>';
                    } else if (item.is_correction || item.type === 'spelling_suggestion') {
                        badgeHtml = '<span class="search-sugg-badge sugg-spell"><i class="fa-solid fa-wand-magic-sparkles"></i> Fix</span>';
                        iconHtml = '<i class="fa-solid fa-wand-magic-sparkles"></i>';
                    }

                    const safeQuery = query.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
                    const regex = new RegExp('(' + safeQuery + ')', 'gi');
                    const highlighted = escapedText.replace(regex, '<span class="sugg-highlight">$1</span>');

                    html += '<div class="search-history-item" data-query="' + escapedText + '">';
                    html += '<div class="search-history-item-icon">' + iconHtml + '</div>';
                    html += '<div class="search-history-item-text"><div class="search-history-item-query">' + highlighted + '</div></div>';
                    html += badgeHtml;
                    html += '</div>';
                });
                html += '</div>';
            }

            searchHistoryDropdown.innerHTML = html;
            openSearchTakeover();

            searchHistoryDropdown.querySelectorAll('.search-history-item').forEach(item => {
                item.addEventListener('click', () => {
                    const q = item.getAttribute('data-query');
                    if (heroSearchInput && q) {
                        heroSearchInput.value = q;
                        saveLocalSearchHistory(q);
                        isSearchSubmitting = true;
                        showSearchingUI();
                        heroSearchForm.submit();
                    }
                });
            });
        }

        function fetchSearchHistory() {
            const localData = getLocalSearchHistory();
            renderSearchHistory(localData && localData.length > 0 ? localData : []);

            if (searchHistoryFetching) return;
            searchHistoryFetching = true;

            fetch('/search-history?limit=8', {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            })
            .then(res => res.json())
            .then(data => {
                searchHistoryFetching = false;
                if (data.success && data.data && data.data.length > 0) {
                    searchHistoryCache = data.data;
                    try { localStorage.setItem('lawsforum_recent_searches', JSON.stringify(data.data)); } catch (e) {}
                    if (searchHistoryVisible || document.activeElement === heroSearchInput) {
                        renderSearchHistory(data.data);
                    }
                }
            })
            .catch(() => { searchHistoryFetching = false; });
        }

        function openSearchTakeover() {
            const heroSearchWrapper = document.getElementById('heroSearchWrapper');
            const takeoverBackdrop = document.getElementById('searchTakeoverBackdrop');
            if (!heroSearchWrapper || !searchHistoryDropdown) return;

            if (takeoverBackdrop) {
                const activeHeroSlide = document.querySelector('.hero-bg-slide.active') || document.querySelector('.hero-bg-slide');
                if (activeHeroSlide && activeHeroSlide.style.backgroundImage) {
                    takeoverBackdrop.style.backgroundImage = activeHeroSlide.style.backgroundImage;
                }
            }

            if (!heroSearchWrapper.classList.contains('has-history-open')) {
                const first = heroSearchWrapper.getBoundingClientRect();

                document.body.classList.add('search-history-open');
                heroSearchWrapper.classList.add('has-history-open');

                const last = heroSearchWrapper.getBoundingClientRect();
                const dx = first.left - last.left;
                const dy = first.top - last.top;
                const scaleX = last.width ? (first.width / last.width) : 1;

                heroSearchWrapper.style.transition = 'none';
                heroSearchWrapper.style.transform = `translate3d(${dx}px, ${dy}px, 0) scaleX(${scaleX})`;
                void heroSearchWrapper.offsetWidth;

                heroSearchWrapper.style.transition = 'transform 0.34s cubic-bezier(0.22, 1, 0.36, 1)';
                heroSearchWrapper.style.transform = 'translate3d(0, 0, 0) scaleX(1)';
            }

            searchHistoryDropdown.classList.add('visible');
            searchHistoryVisible = true;
        }

        function hideSearchHistory() {
            if (isSearchSubmitting) return;
            const heroSearchWrapper = document.getElementById('heroSearchWrapper');
            const heroSearchSlot = document.getElementById('heroSearchSlot');

            if (searchHistoryDropdown) {
                searchHistoryDropdown.classList.remove('visible');
            }
            document.body.classList.remove('search-history-open');
            searchHistoryVisible = false;

            if (heroSearchWrapper && heroSearchWrapper.classList.contains('has-history-open')) {
                if (heroSearchSlot) {
                    const current = heroSearchWrapper.getBoundingClientRect();
                    const target = heroSearchSlot.getBoundingClientRect();
                    const dx = target.left - current.left;
                    const dy = target.top - current.top;
                    const scaleX = current.width ? (target.width / current.width) : 1;

                    heroSearchWrapper.style.transition = 'transform 0.28s cubic-bezier(0.22, 1, 0.36, 1)';
                    heroSearchWrapper.style.transform = `translate3d(${dx}px, ${dy}px, 0) scaleX(${scaleX})`;

                    setTimeout(() => {
                        if (!searchHistoryVisible) {
                            heroSearchWrapper.classList.remove('has-history-open');
                            heroSearchWrapper.style.transition = '';
                            heroSearchWrapper.style.transform = '';
                        }
                    }, 280);
                } else {
                    heroSearchWrapper.classList.remove('has-history-open');
                    heroSearchWrapper.style.transition = '';
                    heroSearchWrapper.style.transform = '';
                }
            }
        }

        function showSearchHistoryIfAppropriate() {
            if (!heroSearchInput) return;
            if (searchHistoryCache && searchHistoryCache.length > 0) {
                renderSearchHistory(searchHistoryCache);
            } else {
                fetchSearchHistory();
            }
        }

        window.deleteSearchHistoryItem = function(e, id) {
            e.stopPropagation();
            const item = e.target.closest('.search-history-item');
            if (item) item.remove();

            try {
                let localData = getLocalSearchHistory().filter(i => String(i.id) !== String(id));
                localStorage.setItem('lawsforum_recent_searches', JSON.stringify(localData));
            } catch (e) {}

            if (!String(id).startsWith('loc_')) {
                fetch('/search-history/' + id, {
                    method: 'DELETE',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                }).catch(() => {});
            }
            searchHistoryCache = null;
        };

        window.clearSearchHistory = function(e) {
            e.stopPropagation();
            try { localStorage.removeItem('lawsforum_recent_searches'); } catch (e) {}
            fetch('/search-history', {
                method: 'DELETE',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            }).catch(() => {});
            searchHistoryCache = null;
            renderSearchHistory([]);
        };

        if (heroSearchForm) {
            heroSearchForm.addEventListener('submit', (e) => {
                const query = heroSearchInput ? heroSearchInput.value.trim() : '';
                if (!query) {
                    e.preventDefault();
                    if (heroSearchContainer) {
                        heroSearchContainer.classList.remove('error-shake');
                        void heroSearchContainer.offsetWidth;
                        heroSearchContainer.classList.add('error-shake');
                    }
                    if (heroSearchPrompt) heroSearchPrompt.style.display = 'flex';
                    if (heroSearchInput) heroSearchInput.focus();
                    return;
                }
                if (isSearchSubmitting) {
                    e.preventDefault();
                    return;
                }
                saveLocalSearchHistory(query);
                isSearchSubmitting = true;
                showSearchingUI();
            });

            let heroAutocompleteDebounceTimer;
            if (heroSearchInput) {
                heroSearchInput.addEventListener('input', () => {
                    if (heroSearchPrompt && heroSearchInput.value.trim()) {
                        heroSearchPrompt.style.display = 'none';
                    }
                    clearTimeout(heroAutocompleteDebounceTimer);
                    const val = heroSearchInput.value.trim();

                    if (val.length === 0) {
                        showSearchHistoryIfAppropriate();
                        return;
                    }
                    if (val.length >= 2) {
                        heroAutocompleteDebounceTimer = setTimeout(() => {
                            fetch('/search-autocomplete?q=' + encodeURIComponent(val) + '&limit=6', {
                                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                            })
                            .then(r => r.json())
                            .then(d => {
                                if (d && (d.suggestions || d.did_you_mean) && heroSearchInput.value.trim() === val) {
                                    renderHeroAutocomplete(d.suggestions, d.did_you_mean, val);
                                }
                            })
                            .catch(() => {});
                        }, 180);
                    }
                });

                const isQuickSearchMode = @json($isQuickSearch);
                if (isQuickSearchMode) {
                    showSearchHistoryIfAppropriate();
                    try {
                        heroSearchInput.focus({ preventScroll: true });
                    } catch (err) {
                        heroSearchInput.focus();
                    }
                }

                heroSearchInput.addEventListener('focus', showSearchHistoryIfAppropriate);
                heroSearchInput.addEventListener('click', showSearchHistoryIfAppropriate);
            }

            document.querySelectorAll('.search-hint span').forEach(tag => {
                tag.addEventListener('click', () => {
                    if (heroSearchInput && heroSearchForm) {
                        const q = tag.innerText.trim();
                        heroSearchInput.value = q;
                        saveLocalSearchHistory(q);
                        isSearchSubmitting = true;
                        showSearchingUI();
                        heroSearchForm.submit();
                    }
                });
            });
        }

        document.addEventListener('click', (e) => {
            if (isSearchSubmitting) return;
            if (searchHistoryVisible && searchHistoryDropdown) {
                if (Date.now() - lastHistoryOpenedTime < 250) return;
                if (!e.target.closest('.hero-search') && !e.target.closest('.quick-search-back-btn')) {
                    hideSearchHistory();
                }
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && searchHistoryVisible) {
                hideSearchHistory();
                if (heroSearchInput) heroSearchInput.blur();
            }
        });

        // ============================================
        // HERO BACKGROUND IMAGE SLIDER
        // ============================================
        (function initHeroBgSlider() {
            const bgSlides = document.querySelectorAll('.hero-bg-slide');
            const bgDots = document.querySelectorAll('.hero-slide-dot');
            if (!bgSlides.length) return;

            let activeIdx = 0;
            let sliderTimer = null;

            function showHeroBgSlide(index) {
                activeIdx = (index + bgSlides.length) % bgSlides.length;
                bgSlides.forEach((s, i) => s.classList.toggle('active', i === activeIdx));
                bgDots.forEach((d, i) => {
                    const isActive = i === activeIdx;
                    d.classList.toggle('active', isActive);
                    d.setAttribute('aria-selected', isActive ? 'true' : 'false');
                });
            }

            function startHeroBgAutoplay() {
                clearInterval(sliderTimer);
                sliderTimer = setInterval(() => {
                    if (!document.body.classList.contains('search-history-open') && !document.hidden) {
                        showHeroBgSlide(activeIdx + 1);
                    }
                }, 6000);
            }

            bgDots.forEach((dot) => {
                dot.addEventListener('click', () => {
                    const idx = parseInt(dot.getAttribute('data-hero-slide'), 10);
                    if (!isNaN(idx)) {
                        showHeroBgSlide(idx);
                        startHeroBgAutoplay();
                    }
                });
            });

            startHeroBgAutoplay();
        })();
    </script>

    <script>
        (function () {
            if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                return;
            }

            /**
             * Attach a zero-CLS looping typewriter animation to a 3-segment heading.
             */
            function attachLoopingTypewriter(cfg) {
                const el = document.getElementById(cfg.id);
                if (!el) return;

                const p1El = el.querySelector(cfg.p1Selector);
                const p2El = el.querySelector(cfg.p2Selector);
                const p3El = el.querySelector(cfg.p3Selector);
                if (!p1El || !p2El || !p3El) return;

                const phrases = (typeof cfg.phrases === 'function'
                    ? cfg.phrases(el)
                    : [{ seg1: cfg.seg1(el), seg2: cfg.seg2(el), seg3: cfg.seg3(el) }]
                ).filter(function (p) {
                    return (p.seg1.length + p.seg2.length + p.seg3.length) > 0;
                });
                if (phrases.length === 0) return;

                let phraseIndex = 0;
                let charCount = 0;
                let direction = 1; // 1 = typing, -1 = erasing
                let timerId = null;
                let inView = !cfg.observeVisibility;

                function render(count) {
                    const current = phrases[phraseIndex];
                    const c1 = Math.min(count, current.seg1.length);
                    const rem1 = Math.max(0, count - current.seg1.length);
                    const c2 = Math.min(rem1, current.seg2.length);
                    const rem2 = Math.max(0, rem1 - current.seg2.length);
                    const c3 = Math.min(rem2, current.seg3.length);

                    p1El.textContent = current.seg1.slice(0, c1);
                    p2El.textContent = current.seg2.slice(0, c2);
                    p3El.textContent = current.seg3.slice(0, c3);
                }

                function clearScheduled() {
                    if (timerId !== null) {
                        window.clearTimeout(timerId);
                        timerId = null;
                    }
                }

                function scheduleNext(delay) {
                    clearScheduled();
                    if (!inView || document.hidden) return;
                    timerId = window.setTimeout(tick, delay);
                }

                function tick() {
                    timerId = null;
                    if (!inView || document.hidden) return;

                    const current = phrases[phraseIndex];
                    const totalLen = current.seg1.length + current.seg2.length + current.seg3.length;

                    if (direction === 1) {
                        charCount += 1;
                        render(charCount);
                        if (charCount >= totalLen) {
                            direction = -1;
                            scheduleNext(cfg.holdMs);
                        } else {
                            scheduleNext(cfg.typeMs);
                        }
                    } else {
                        charCount -= 1;
                        render(charCount);
                        if (charCount <= 0) {
                            phraseIndex = (phraseIndex + 1) % phrases.length;
                            direction = 1;
                            scheduleNext(cfg.restartMs);
                        } else {
                            scheduleNext(cfg.eraseMs);
                        }
                    }
                }

                document.addEventListener('visibilitychange', function () {
                    if (!document.hidden && inView && timerId === null) {
                        scheduleNext(200);
                    } else if (document.hidden) {
                        clearScheduled();
                    }
                });

                render(0);

                if (cfg.observeVisibility && typeof window.IntersectionObserver === 'function') {
                    const observer = new window.IntersectionObserver(function (entries) {
                        entries.forEach(function (entry) {
                            if (entry.target !== el) return;
                            inView = entry.isIntersecting;
                            if (inView) {
                                if (timerId === null) {
                                    scheduleNext(charCount === 0 ? cfg.startDelayMs : 200);
                                }
                            } else {
                                clearScheduled();
                            }
                        });
                    }, { threshold: 0.2 });
                    observer.observe(el);
                } else {
                    inView = true;
                    scheduleNext(cfg.startDelayMs);
                }
            }

            attachLoopingTypewriter({
                id: 'heroTypingTitle',
                p1Selector: '.hero-typed-part1',
                p2Selector: '.hero-typed-part2',
                p3Selector: '.hero-typed-part3',
                phrases: function (el) {
                    const raw = el.getAttribute('data-phrases');
                    if (raw) {
                        try {
                            const parsed = JSON.parse(raw);
                            if (Array.isArray(parsed) && parsed.length) {
                                return parsed.map(function (p) {
                                    return {
                                        seg1: String((p && p.seg1) || ''),
                                        seg2: String((p && p.seg2) || ''),
                                        seg3: String((p && p.seg3) || '')
                                    };
                                });
                            }
                        } catch (e) {}
                    }
                    const p1 = (el.getAttribute('data-part1') || '').trim();
                    const p2 = (el.getAttribute('data-part2') || '').trim();
                    const p3 = (el.getAttribute('data-part3') || '').trim();
                    return [{
                        seg1: p1 ? (p1 + (p2 ? ' ' : '')) : '',
                        seg2: p2,
                        seg3: p3 ? ((p1 || p2 ? ' ' : '') + p3) : ''
                    }];
                },
                typeMs: 62,
                holdMs: 2800,
                eraseMs: 30,
                restartMs: 450,
                startDelayMs: 550,
                observeVisibility: false
            });

            attachLoopingTypewriter({
                id: 'studentsTypingTitle',
                p1Selector: '.students-typed-part1',
                p2Selector: '.students-typed-part2',
                p3Selector: '.students-typed-part3',
                seg1: function (el) { return el.getAttribute('data-part1') || ''; },
                seg2: function (el) { return el.getAttribute('data-part2') || ''; },
                seg3: function (el) { return el.getAttribute('data-part3') || ''; },
                typeMs: 58,
                holdMs: 2800,
                eraseMs: 28,
                restartMs: 450,
                startDelayMs: 180,
                observeVisibility: true
            });
        })();

        // Mobile single-card switcher for Why Choose Us features
        (function initWhyMobileCarousel() {
            const shell = document.getElementById('whyFeaturesCarousel');
            if (!shell) return;

            const cards = Array.from(shell.querySelectorAll('[data-why-card]'));
            const tabsWrap = shell.querySelector('.why-mobile-tabs');
            const tabs = Array.from(shell.querySelectorAll('[data-why-index]'));
            const dots = Array.from(shell.querySelectorAll('[data-why-dot]'));
            const prevBtn = document.getElementById('whyMobilePrev');
            const nextBtn = document.getElementById('whyMobileNext');
            const counterEl = document.getElementById('whyMobileCounter');

            if (!cards.length) return;

            let currentIdx = 0;
            let autoTimer = null;
            let isInView = true;
            let touchStartX = null;
            let touchStartY = null;

            const mobileMq = window.matchMedia('(max-width: 820px)');
            const reducedMotionMq = window.matchMedia('(prefers-reduced-motion: reduce)');

            function centerActiveTab(tab) {
                if (!tabsWrap || !tab) return;
                const targetLeft = tab.offsetLeft - (tabsWrap.clientWidth / 2) + (tab.offsetWidth / 2);
                tabsWrap.scrollTo({ left: Math.max(0, targetLeft), behavior: 'smooth' });
            }

            function showWhyCard(nextIdx, shouldCenterTab) {
                const total = cards.length;
                currentIdx = ((nextIdx % total) + total) % total;

                cards.forEach(function (card, idx) {
                    card.classList.toggle('is-mobile-active', idx === currentIdx);
                });

                tabs.forEach(function (tab, idx) {
                    const active = idx === currentIdx;
                    tab.classList.toggle('is-active', active);
                    tab.setAttribute('aria-selected', active ? 'true' : 'false');
                    if (active && shouldCenterTab) {
                        centerActiveTab(tab);
                    }
                });

                dots.forEach(function (dot, idx) {
                    dot.classList.toggle('is-active', idx === currentIdx);
                });

                if (counterEl) {
                    counterEl.textContent = (currentIdx + 1) + ' / ' + total;
                }
            }

            function stopAutoAdvance() {
                if (autoTimer) {
                    clearInterval(autoTimer);
                    autoTimer = null;
                }
            }

            function startAutoAdvance() {
                stopAutoAdvance();
                if (!mobileMq.matches || reducedMotionMq.matches || !isInView) return;
                autoTimer = setInterval(function () {
                    showWhyCard(currentIdx + 1, true);
                }, 6500);
            }

            function goTo(idx) {
                showWhyCard(idx, true);
                startAutoAdvance();
            }

            tabs.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    const idx = parseInt(tab.getAttribute('data-why-index'), 10);
                    if (!isNaN(idx)) goTo(idx);
                });
            });

            dots.forEach(function (dot) {
                dot.addEventListener('click', function () {
                    const idx = parseInt(dot.getAttribute('data-why-dot'), 10);
                    if (!isNaN(idx)) goTo(idx);
                });
            });

            if (prevBtn) {
                prevBtn.addEventListener('click', function () {
                    goTo(currentIdx - 1);
                });
            }

            if (nextBtn) {
                nextBtn.addEventListener('click', function () {
                    goTo(currentIdx + 1);
                });
            }

            shell.addEventListener('touchstart', function (e) {
                if (!e.touches || !e.touches.length) return;
                touchStartX = e.touches[0].clientX;
                touchStartY = e.touches[0].clientY;
                stopAutoAdvance();
            }, { passive: true });

            shell.addEventListener('touchend', function (e) {
                if (touchStartX === null || !e.changedTouches || !e.changedTouches.length) {
                    startAutoAdvance();
                    return;
                }
                const dx = e.changedTouches[0].clientX - touchStartX;
                const dy = e.changedTouches[0].clientY - touchStartY;
                touchStartX = null;
                touchStartY = null;

                if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy)) {
                    goTo(dx < 0 ? currentIdx + 1 : currentIdx - 1);
                } else {
                    startAutoAdvance();
                }
            }, { passive: true });

            if ('IntersectionObserver' in window) {
                const io = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        isInView = entry.isIntersecting;
                        if (isInView) {
                            startAutoAdvance();
                        } else {
                            stopAutoAdvance();
                        }
                    });
                }, { threshold: 0.25 });
                io.observe(shell);
            }

            if (mobileMq.addEventListener) {
                mobileMq.addEventListener('change', startAutoAdvance);
            }
            if (reducedMotionMq.addEventListener) {
                reducedMotionMq.addEventListener('change', startAutoAdvance);
            }

            startAutoAdvance();
        })();
    </script>

    <!--Start of Tawk.to Script-->
    <script type="text/javascript">
       var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
       (function(){
       var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
       s1.async=true;
       s1.src='https://embed.tawk.to/6a7df4c6bc79881d4b22fbbc/1jvu08a2a';
       s1.charset='UTF-8';
       s1.setAttribute('crossorigin','*');
       s0.parentNode.insertBefore(s1,s0);
       })();
    </script>
    <!--End of Tawk.to Script-->

    @include('partials._subscriber_features_dock')
    @include('partials._premium_guest_gate')
    @include('partials._researcher_event_modal')
    @include('partials._advertise_modal')
</body>
</html>
