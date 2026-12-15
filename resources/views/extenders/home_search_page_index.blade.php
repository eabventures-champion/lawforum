<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Search results for {{ $query }} — Legals Forum Legal Research Platform">
    <title>Search Results — Legals Forum</title>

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

    <!-- Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-174662621-1"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'UA-174662621-1');
    </script>

    <style>
        /* ============================================
           LEGALS FORUM DESIGN TOKENS (SOLID COLORS, ZERO GRADIENTS)
           ============================================ */
        :root {
            --ink-900: #161925;
            --ink-800: #1c2030;
            --brand-primary: #0f766e;
            --brand-primary-hover: #0d645d;
            --brand-primary-soft: #e6f4f1;
            --brand-emerald: #10b981;
            --brand-amber: #0d645d;
            --brand-rose: #dc2626;
            --surface-white: #ffffff;
            --surface-muted: #f8fafc;
            --surface-subtle: #f1f5f9;
            --border-color: #e2e8f0;
            --border-hover: #cbd5e1;
            --text-primary: #0f172a;
            --text-secondary: #475569;
            --text-muted: #64748b;
            --accent: #0f766e;
            --accent-light: #0f766e;
            --gold: #0d645d;
            --emerald: #0f766e;
            --rose: #dc2626;
            --font: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            --font-display: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            --transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            --header-height: 68px;
        }

        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            overflow-x: clip;
            width: 100%;
            max-width: 100%;
        }

        body {
            font-family: var(--font);
            background-color: var(--lf-textile-color, #e4ecef);
            background-image: var(--lf-textile-image);
            color: var(--text-primary);
            -webkit-font-smoothing: antialiased;
            min-height: 100vh;
            overflow-x: clip;
            width: 100%;
            max-width: 100%;
            position: relative;
        }

        a { text-decoration: none; color: inherit; }

        /* Highlight keywords in content with solid teal background and white text */
        mark.search-highlight {
            background: #0f766e;
            color: #ffffff;
            padding: 1px 6px;
            border-radius: 4px;
            font-weight: 700;
            border: 1px solid #0f766e;
        }

        /* Highlight keywords in act titles in crisp emerald capsule */
        mark.title-highlight {
            background: #dcfce7;
            color: #166534;
            padding: 1px 5px;
            border-radius: 4px;
            font-weight: 700;
            border: 1px solid #86efac;
        }

        /* ============================================
           CUSTOM SCROLLBAR
           ============================================ */
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: var(--surface-muted); }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        /* ============================================
           FIXED SOLID WHITE HEADER
           ============================================ */
        .search-header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            width: 100%;
            height: var(--header-height);
            background: var(--surface-white);
            border-bottom: 1px solid var(--border-color);
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .header-inner {
            width: 100%;
            max-width: 1360px;
            padding: 0 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            height: var(--header-height);
        }

        .brand-link {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            flex: 0 0 auto;
            transition: var(--transition);
        }
        .brand-link:hover { opacity: 0.9; }

        .brand-icon {
            width: 36px;
            height: 36px;
            border-radius: 9px;
            background: var(--brand-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            color: #ffffff;
            flex-shrink: 0;
        }

        .brand-name {
            font-family: var(--font-display);
            font-size: 18px;
            font-weight: 800;
            color: var(--text-primary);
            letter-spacing: -0.02em;
            white-space: nowrap;
        }

        .header-search-form {
            flex: 1 1 auto;
            max-width: 720px;
            margin: 0 auto;
            position: relative;
            min-width: 0;
        }

        .search-input-wrap {
            position: relative;
            display: flex;
            align-items: center;
            width: 100%;
        }

        .search-input-wrap .search-icon {
            position: absolute;
            left: 16px;
            color: var(--text-muted);
            font-size: 14px;
            pointer-events: none;
        }

        .search-input-wrap input {
            width: 100%;
            height: 44px;
            padding: 10px 18px 10px 44px;
            background: var(--surface-muted);
            border: 1px solid var(--border-hover);
            border-radius: 10px;
            color: var(--text-primary);
            font-family: var(--font);
            font-size: 14.5px;
            font-weight: 500;
            outline: none;
            transition: var(--transition);
        }

        .search-input-wrap input::placeholder { color: #94a3b8; }

        .search-input-wrap input:focus {
            background: var(--surface-white);
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.14);
        }

        @keyframes searchShake {
            0%, 100% { transform: translateX(0); }
            20%, 60% { transform: translateX(-8px); }
            40%, 80% { transform: translateX(8px); }
        }
        .search-input-wrap.error-shake {
            animation: searchShake 0.4s ease-in-out !important;
        }
        .search-input-wrap.error-shake input {
            border-color: #dc2626 !important;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.15) !important;
        }
        .search-empty-prompt-toast {
            position: absolute;
            top: calc(100% + 8px);
            left: 0;
            right: 0;
            background: #dc2626;
            color: #ffffff;
            padding: 9px 14px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            z-index: 1000;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.18);
            animation: fadeIn 0.2s ease;
        }

        /* Search History & Autocomplete Dropdown (Solid White) */
        .srp-search-history {
            display: none;
            position: absolute;
            top: calc(100% + 8px);
            left: 0;
            right: 0;
            background: var(--surface-white) !important;
            border: 1px solid var(--border-color);
            border-radius: 14px;
            padding: 8px;
            z-index: 10000;
            box-shadow: 0 18px 44px rgba(15, 23, 42, 0.14);
            max-height: 360px;
            overflow-y: auto;
            animation: fadeIn 0.18s ease;
        }
        .srp-search-history.visible { display: block; }
        .srp-sh-header {
            display: flex; align-items: center; justify-content: space-between;
            padding: 8px 10px 4px; font-size: 11px;
        }
        .srp-sh-header-title {
            font-weight: 700; color: var(--text-muted); text-transform: uppercase;
            letter-spacing: 0.06em; display: flex; align-items: center; gap: 6px;
        }
        .srp-sh-clear {
            font-size: 11.5px; font-weight: 600; color: var(--brand-rose);
            background: none; border: none; cursor: pointer; padding: 3px 7px;
            border-radius: 6px; transition: var(--transition); font-family: var(--font);
        }
        .srp-sh-clear:hover { background: #fef2f2; }
        .srp-sh-item {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 10px; border-radius: 8px; cursor: pointer; transition: var(--transition);
            color: var(--text-primary);
        }
        .srp-sh-item:hover { background: var(--surface-muted); }
        .srp-sh-item-icon {
            width: 28px; height: 28px; border-radius: 7px;
            background: var(--brand-primary-soft); display: flex;
            align-items: center; justify-content: center;
            color: var(--brand-primary); font-size: 12px; flex-shrink: 0;
        }
        .srp-sh-item-text { flex: 1; min-width: 0; }
        .srp-sh-item-query {
            font-size: 13.5px; font-weight: 600; color: var(--text-primary);
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .srp-sh-item-time { font-size: 11px; color: var(--text-muted); }
        .srp-sh-item-del {
            width: 24px; height: 24px; border-radius: 6px;
            background: none; border: none; color: var(--text-muted);
            font-size: 11px; cursor: pointer; display: flex;
            align-items: center; justify-content: center;
            opacity: 0; transition: var(--transition); flex-shrink: 0;
        }
        .srp-sh-item:hover .srp-sh-item-del { opacity: 1; }
        .srp-sh-item-del:hover { background: #fef2f2; color: var(--brand-rose); }

        .srp-pop-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: var(--surface-muted);
            border: 1px solid var(--border-color);
            color: var(--text-primary);
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
        }
        .srp-pop-pill:hover {
            background: var(--brand-primary-soft);
            border-color: #99f6e4;
            color: var(--brand-primary);
        }

        /* Did you mean spell correction banner */
        .did-you-mean-banner {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 18px;
            margin-bottom: 18px;
            background: #f0fdfa;
            border: 1px solid #99f6e4;
            border-radius: 12px;
            color: var(--text-primary);
            font-size: 14px;
            animation: fadeIn 0.2s ease;
        }
        .did-you-mean-icon {
            color: var(--brand-primary);
            font-size: 16px;
            flex-shrink: 0;
        }
        .did-you-mean-content {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .did-you-mean-link {
            color: var(--brand-primary);
            font-weight: 700;
            text-decoration: underline;
            text-underline-offset: 3px;
            cursor: pointer;
            transition: color 0.15s ease;
        }
        .did-you-mean-link:hover {
            color: var(--brand-primary-hover);
        }
        .srp-sugg-badge {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 3px 8px;
            border-radius: 6px;
            margin-left: auto;
            flex-shrink: 0;
        }
        .sugg-act {
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
        }
        .sugg-case {
            background: #f5f3ff;
            color: #6d28d9;
            border: 1px solid #ddd6fe;
        }
        .sugg-term {
            background: #e6f4f1;
            color: #0f766e;
            border: 1px solid #99f6e4;
        }
        .sugg-spell {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #6ee7b7;
        }
        .srp-sugg-highlight {
            color: var(--brand-primary);
            font-weight: 800;
        }

        .header-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            flex: 0 0 auto;
        }

        .user-greeting {
            font-size: 14px;
            font-weight: 500;
            color: var(--text-secondary);
            white-space: nowrap;
        }

        .btn-header-login {
            padding: 9px 16px;
            font-size: 13.5px;
            font-weight: 600;
            color: var(--text-primary);
            background: var(--surface-white);
            border: 1px solid var(--border-hover);
            border-radius: 9px;
            transition: var(--transition);
            white-space: nowrap;
        }
        .btn-header-login:hover {
            border-color: var(--brand-primary);
            color: var(--brand-primary);
        }

        .btn-header-signup, .btn-guest-user {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 16px;
            font-size: 13.5px;
            font-weight: 600;
            color: #ffffff !important;
            background: var(--ink-900);
            border: 1px solid var(--ink-900);
            border-radius: 9px;
            transition: var(--transition);
            white-space: nowrap;
            cursor: pointer;
            text-decoration: none !important;
            font-family: var(--font);
        }
        .btn-header-signup:hover, .btn-guest-user:hover {
            background: var(--brand-primary);
            border-color: var(--brand-primary);
            color: #ffffff !important;
        }
        .btn-guest-user i {
            font-size: 13.5px;
            color: #ffffff;
        }

        /* Mobile Menu Toggle Button (Hidden on Desktop, shown on Mobile <= 768px) */
        .mobile-menu-toggle {
            width: auto;
            height: auto;
            padding: 6px 8px;
            border-radius: 8px;
            background: transparent;
            border: none;
            color: var(--text-primary);
            display: none;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            line-height: 1;
            cursor: pointer;
            transition: var(--transition);
            flex-shrink: 0;
        }
        .mobile-menu-toggle:hover {
            background: rgba(15, 23, 42, 0.05);
            color: var(--brand-primary);
        }

        /* Mobile Navigation Drawer (Crisp Solid White Sheet) */
        .mobile-nav-panel {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100dvh;
            background: var(--surface-white);
            z-index: 999999;
            display: flex;
            flex-direction: column;
            align-items: stretch;
            justify-content: flex-start;
            padding: 0;
            overflow: hidden;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity 0.25s ease, visibility 0.25s ease;
        }
        .mobile-nav-panel.open {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }

        /* ============================================
           SEARCH SUMMARY BANNER (DEEP SLATE-INK + LAW LIBRARY PHOTO + SOLID SCRIM)
           ============================================ */
        .search-summary {
            margin-top: var(--header-height);
            padding: 28px 28px;
            background-color: var(--ink-900);
            background-image: url("{{ asset('images/hero/hero-library.jpg') }}");
            background-size: cover;
            background-position: center;
            border-bottom: 1px solid #2a3044;
            position: relative;
            z-index: 1;
            overflow: hidden;
        }

        .search-summary::before {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(22, 25, 37, 0.82);
            z-index: 0;
            pointer-events: none;
        }

        .summary-inner {
            position: relative;
            z-index: 1;
            max-width: 1360px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .summary-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: var(--brand-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            color: #ffffff;
            flex-shrink: 0;
        }

        .summary-text h1 {
            font-family: var(--font-display);
            font-size: 24px;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -0.025em;
            margin-bottom: 4px;
            line-height: 1.2;
        }

        .summary-text p {
            font-size: 14px;
            color: #cbd5e1;
        }

        .result-count {
            color: #34d399;
            font-weight: 800;
        }

        .search-query {
            color: #10b981;
            font-weight: 700;
        }

        .search-time {
            color: #94a3b8;
            font-size: 12.5px;
            margin-left: 6px;
            display: inline-block;
            white-space: nowrap;
        }

        /* ============================================
           MAIN LAYOUT (Grid)
           ============================================ */
        .search-main {
            display: grid;
            grid-template-columns: 290px 1fr;
            gap: 28px;
            max-width: 1360px;
            margin: 0 auto;
            padding: 28px 28px 80px;
            position: relative;
            z-index: 1;
            min-height: 60vh;
        }

        /* ============================================
           FILTER SIDEBAR
           ============================================ */
        .filter-sidebar {
            position: sticky;
            top: calc(var(--header-height) + 20px);
            align-self: start;
            max-height: calc(100vh - var(--header-height) - 40px);
            overflow-y: auto;
            padding-right: 4px;
        }

        .filter-sidebar::-webkit-scrollbar {
            width: 4px;
        }
        .filter-sidebar::-webkit-scrollbar-track {
            background: transparent;
        }
        .filter-sidebar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        .filter-panel {
            background: var(--surface-white);
            border: 1px solid var(--border-color);
            border-radius: 14px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
        }

        .mobile-filter-header {
            display: none;
            color: var(--text-primary);
            font-weight: 700;
            font-size: 14px;
        }

        .mobile-filter-header i {
            color: var(--brand-primary);
            margin-right: 6px;
        }

        .filter-panel-collapsible {
            display: block;
        }

        .filter-title {
            font-family: var(--font-display);
            font-size: 14px;
            font-weight: 800;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 10px;
        }

        .filter-title i {
            color: var(--brand-primary);
            font-size: 13.5px;
        }

        .filter-subtitle {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-secondary);
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .filter-summary {
            font-size: 12px;
            color: var(--text-muted);
            margin-bottom: 14px;
            line-height: 1.5;
        }

        .filter-summary .hl-red { color: var(--brand-rose); font-weight: 700; }
        .filter-summary .hl-query { color: var(--brand-amber); font-weight: 600; }

        .filter-divider {
            height: 1px;
            background: var(--border-color);
            margin-bottom: 12px;
            margin-top: 2px;
        }

        .filter-option {
            display: flex;
            align-items: center;
            padding: 9px 12px;
            border-radius: 9px;
            cursor: pointer;
            transition: var(--transition);
            border: 1px solid transparent;
            margin-bottom: 4px;
            user-select: none;
        }

        .filter-option:hover {
            background: var(--surface-muted);
            border-color: var(--border-color);
        }

        .filter-option.active {
            background: var(--brand-primary-soft);
            border-color: #99f6e4;
        }

        .filter-option.disabled {
            opacity: 0.42;
            cursor: not-allowed;
            pointer-events: none;
        }

        .filter-radio-dot {
            width: 15px;
            height: 15px;
            border-radius: 50%;
            border: 2px solid #cbd5e1;
            margin-right: 11px;
            flex-shrink: 0;
            transition: var(--transition);
            position: relative;
            background: var(--surface-white);
        }

        .filter-option.active .filter-radio-dot {
            border-color: var(--brand-primary);
        }

        .filter-option.active .filter-radio-dot::after {
            content: '';
            position: absolute;
            top: 2.5px;
            left: 2.5px;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--brand-primary);
        }

        .filter-label {
            flex: 1;
            font-size: 13.5px;
            font-weight: 500;
            color: var(--text-secondary);
            transition: var(--transition);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .filter-option.active .filter-label {
            color: var(--brand-primary);
            font-weight: 700;
        }

        .filter-count {
            font-size: 11px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 999px;
            background: var(--surface-subtle);
            color: var(--text-muted);
            transition: var(--transition);
        }

        .filter-option.active .filter-count {
            background: var(--brand-primary);
            color: #ffffff;
        }

        /* ============================================
           RESULTS CONTAINER
           ============================================ */
        .results-container {
            min-width: 0;
        }

        /* ============================================
           RESULT CARDS (CRISP SOLID WHITE)
           ============================================ */
        .result-card {
            background: var(--surface-white);
            border: 1px solid var(--border-color);
            border-radius: 14px;
            padding: 22px 26px;
            margin-bottom: 14px;
            transition: border-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
            position: relative;
            overflow: hidden;
            animation: fadeSlideUp 0.25s ease both;
            max-width: 100% !important;
            word-wrap: break-word !important;
            word-break: break-word !important;
            overflow-wrap: break-word !important;
        }

        .result-card * {
            max-width: 100%;
            word-wrap: break-word !important;
            word-break: break-word !important;
            overflow-wrap: break-word !important;
        }

        .result-card:hover {
            border-color: var(--brand-primary);
            transform: translateY(-2px);
            box-shadow: 0 10px 26px rgba(15, 23, 42, 0.06);
        }

        .result-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 12px;
        }

        /* Category Badges (Crisp Light Tints) */
        .result-type-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 11px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .badge-acts {
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
        }
        .badge-cases {
            background: #f5f3ff;
            color: #6d28d9;
            border: 1px solid #ddd6fe;
        }
        .badge-constitution {
            background: #e6f4f1;
            color: #0f766e;
            border: 1px solid #99f6e4;
        }
        .badge-pre4th {
            background: #ecfeff;
            color: #0e7490;
            border: 1px solid #a5f3fc;
        }
        .badge-countries {
            background: #fff1f2;
            color: #be123c;
            border: 1px solid #fecdd3;
        }

        .result-year-badge {
            font-size: 11.5px;
            font-weight: 700;
            color: var(--text-secondary);
            background: var(--surface-subtle);
            border: 1px solid var(--border-color);
            padding: 3px 9px;
            border-radius: 6px;
            flex-shrink: 0;
        }

        .result-act-title {
            font-family: var(--font-display);
            font-size: 16.5px;
            font-weight: 800;
            color: var(--text-primary);
            line-height: 1.4;
            margin-bottom: 6px;
            letter-spacing: -0.01em;
        }

        .result-section-title {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 12px;
            line-height: 1.45;
        }

        .result-section-title a {
            color: var(--brand-primary);
            transition: color 0.15s ease;
        }
        .result-section-title a:hover {
            color: var(--brand-primary-hover);
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .result-content {
            font-size: 14px;
            line-height: 1.72;
            color: var(--text-secondary);
        }

        /* ============================================
           SKELETON LOADERS
           ============================================ */
        .skeleton-card {
            background: var(--surface-white);
            border: 1px solid var(--border-color);
            border-radius: 14px;
            padding: 22px 26px;
            margin-bottom: 14px;
        }
        .skeleton-line {
            height: 12px;
            background: var(--surface-subtle);
            margin-bottom: 12px;
            border-radius: 5px;
            animation: pulse 1.4s infinite ease-in-out;
        }
        .skeleton-title { height: 18px; width: 48%; }
        .skeleton-subtitle { height: 14px; width: 28%; margin-bottom: 20px; }
        .skeleton-text { height: 12px; }
        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.45; }
            100% { opacity: 1; }
        }

        /* ============================================
           NO RESULTS / WELCOME STATE
           ============================================ */
        .no-results {
            background: var(--surface-white);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 56px 36px;
            text-align: center;
            animation: fadeSlideUp 0.25s ease both;
        }

        .no-results-icon {
            width: 64px;
            height: 64px;
            margin: 0 auto 18px;
            border-radius: 16px;
            background: var(--brand-primary-soft);
            color: var(--brand-primary);
            font-size: 28px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .no-results h3 {
            font-family: var(--font-display);
            font-size: 19px;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 8px;
        }

        .no-results p {
            font-size: 14px;
            color: var(--text-secondary);
            max-width: 440px;
            margin: 0 auto 22px;
            line-height: 1.6;
        }

        .suggested-queries {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            justify-content: center;
            align-items: center;
            margin-top: 20px;
        }

        .suggest-label {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-muted);
            margin-right: 4px;
        }

        .suggest-pill {
            background: var(--surface-muted);
            border: 1px solid var(--border-color);
            color: var(--text-primary);
            font-size: 13px;
            padding: 7px 14px;
            border-radius: 999px;
            cursor: pointer;
            transition: var(--transition);
            font-weight: 600;
            font-family: var(--font);
        }

        .suggest-pill:hover {
            background: var(--brand-primary-soft);
            border-color: #99f6e4;
            color: var(--brand-primary);
        }

        /* ============================================
           PAGINATION
           ============================================ */
        .pagination-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            margin-top: 32px;
            animation: fadeIn 0.3s ease both;
        }

        .page-btn {
            min-width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            border: 1px solid var(--border-color);
            background: var(--surface-white);
            color: var(--text-secondary);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            user-select: none;
            padding: 0 11px;
            font-family: var(--font);
        }

        .page-btn:hover {
            background: var(--surface-muted);
            border-color: var(--brand-primary);
            color: var(--brand-primary);
        }

        .page-btn.active {
            background: var(--brand-primary);
            border-color: var(--brand-primary);
            color: #ffffff;
        }

        .page-btn.disabled {
            opacity: 0.4;
            cursor: not-allowed;
            pointer-events: none;
        }

        /* ============================================
           BACK TO TOP BUTTON
           ============================================ */
        .back-to-top-btn {
            position: fixed;
            bottom: 28px;
            right: 28px;
            width: 46px;
            height: 46px;
            border-radius: 12px;
            background: var(--ink-900);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.22);
            transition: var(--transition);
            z-index: 999;
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
        }

        .back-to-top-btn.visible {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .back-to-top-btn:hover {
            background: var(--brand-primary);
            transform: translateY(-3px);
        }

        /* ============================================
           ANIMATIONS
           ============================================ */
        @keyframes fadeSlideUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        /* ============================================
           RESPONSIVE
           ============================================ */
        @media (max-width: 992px) {
            .search-main {
                display: block !important;
                padding: 18px 16px 80px;
            }

            .filter-sidebar {
                position: -webkit-sticky !important;
                position: sticky !important;
                top: var(--header-height) !important;
                align-self: start !important;
                max-height: calc(100vh - var(--header-height)) !important;
                overflow-y: visible !important;
                background: var(--surface-muted) !important;
                margin: -8px -16px 12px -16px !important;
                padding: 10px 16px 8px 16px !important;
                width: calc(100% + 32px) !important;
                z-index: 600 !important;
            }

            .filter-panel {
                border-radius: 12px;
                padding: 12px 14px;
                background: var(--surface-white) !important;
                border: 1px solid var(--border-color) !important;
                box-shadow: 0 6px 20px rgba(15, 23, 42, 0.08) !important;
            }

            .mobile-filter-header {
                display: flex !important;
                align-items: center;
                justify-content: space-between;
                cursor: pointer;
                user-select: none;
                padding: 4px 4px;
            }

            .desktop-only-title,
            .desktop-only-divider {
                display: none !important;
            }

            .filter-panel-collapsible {
                transition: max-height 0.3s ease, opacity 0.25s ease, visibility 0.25s ease;
                max-height: 1200px;
                opacity: 1;
                visibility: visible;
                overflow: visible;
                margin-top: 12px;
            }

            .filter-panel-collapsible.collapsed {
                max-height: 0 !important;
                opacity: 0 !important;
                visibility: hidden !important;
                overflow: hidden !important;
                margin-top: 0 !important;
            }

            .filter-divider {
                display: none !important;
            }

            .filter-title {
                font-size: 13px !important;
                margin-bottom: 8px !important;
            }

            #subcategory-panel, #year-panel {
                margin-top: 12px !important;
            }

            /* Mobile dropdown containers (Categories, Subcategories, Years) */
            #year-facet-container,
            #subcategory-facet-container,
            #category-facet-container {
                display: flex !important;
                flex-direction: column !important;
                width: 100% !important;
                border: 1px solid var(--border-color) !important;
                border-radius: 10px !important;
                background: var(--surface-muted) !important;
                padding: 4px !important;
                position: relative !important;
                transition: all 0.25s ease !important;
                max-height: none !important;
                overflow-y: visible !important;
            }

            #year-facet-container:not(.expanded) .filter-option-year:not(.active),
            #subcategory-facet-container:not(.expanded) .filter-option-sub:not(.active),
            #category-facet-container:not(.expanded) .filter-option:not(.active) {
                display: none !important;
            }

            #year-facet-container:not(.expanded) .filter-option-year.active,
            #subcategory-facet-container:not(.expanded) .filter-option-sub.active,
            #category-facet-container:not(.expanded) .filter-option.active {
                width: 100% !important;
                background: var(--surface-white) !important;
                border-color: transparent !important;
                display: flex !important;
                align-items: center !important;
                padding: 9px 12px !important;
            }

            #year-facet-container:not(.expanded) .filter-option-year.active::after,
            #subcategory-facet-container:not(.expanded) .filter-option-sub.active::after,
            #category-facet-container:not(.expanded) .filter-option.active::after {
                content: "\f078" !important;
                font-family: "Font Awesome 6 Free" !important;
                font-weight: 900 !important;
                margin-left: auto !important;
                color: var(--text-muted) !important;
                font-size: 12px !important;
            }

            #year-facet-container.expanded .filter-option-year.active::after,
            #subcategory-facet-container.expanded .filter-option-sub.active::after,
            #category-facet-container.expanded .filter-option.active::after {
                content: "\f077" !important;
                font-family: "Font Awesome 6 Free" !important;
                font-weight: 900 !important;
                margin-left: auto !important;
                color: var(--brand-primary) !important;
                font-size: 12px !important;
            }

            #year-facet-container.expanded,
            #subcategory-facet-container.expanded,
            #category-facet-container.expanded {
                border-color: var(--brand-primary) !important;
                background: var(--surface-white) !important;
                box-shadow: 0 8px 24px rgba(15, 23, 42, 0.1) !important;
            }

            #year-facet-container.expanded .filter-option-year,
            #subcategory-facet-container.expanded .filter-option-sub,
            #category-facet-container.expanded .filter-option {
                display: flex !important;
                width: 100% !important;
                border-radius: 8px !important;
                border: 1px solid transparent !important;
                background: transparent !important;
                margin-bottom: 2px !important;
                padding: 9px 12px !important;
            }

            #year-facet-container.expanded .filter-option-year:hover,
            #subcategory-facet-container.expanded .filter-option-sub:hover,
            #category-facet-container.expanded .filter-option:hover {
                background: var(--surface-muted) !important;
            }

            #year-facet-container.expanded .filter-option-year.active,
            #subcategory-facet-container.expanded .filter-option-sub.active,
            #category-facet-container.expanded .filter-option.active {
                background: var(--brand-primary-soft) !important;
                border-color: #99f6e4 !important;
            }

            #year-facet-container .filter-option-year.active .filter-label,
            #subcategory-facet-container .filter-option-sub.active .filter-label,
            #category-facet-container .filter-option.active .filter-label {
                color: var(--brand-primary) !important;
                font-weight: 700 !important;
            }

            #year-facet-container .filter-option-year.active .filter-count,
            #subcategory-facet-container .filter-option-sub.active .filter-count,
            #category-facet-container .filter-option.active .filter-count {
                background: var(--brand-primary) !important;
                color: #ffffff !important;
            }

            .filter-radio-dot {
                display: none !important;
            }

            .filter-label {
                overflow: visible !important;
                text-overflow: clip !important;
                white-space: nowrap !important;
                font-size: 13px !important;
            }

            .filter-count {
                margin-left: 8px !important;
                font-size: 11px !important;
                padding: 2px 8px !important;
            }

            .search-summary { padding: 20px 16px; }

            .summary-icon {
                width: 42px;
                height: 42px;
                font-size: 16px;
                border-radius: 10px;
            }

            .summary-text h1 { font-size: 19px; }

            .search-time {
                display: block !important;
                margin-left: 0 !important;
                margin-top: 3px !important;
            }
        }

        @media (max-width: 768px) {
            :root {
                --header-height: 62px;
            }

            .header-inner {
                padding: 0 12px;
                gap: 8px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                width: 100%;
                box-sizing: border-box;
            }

            .brand-name {
                display: none !important;
            }

            .brand-link {
                flex: 0 0 42px !important;
                width: 42px !important;
                height: 38px !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                position: relative !important;
                z-index: 5 !important;
                cursor: pointer !important;
                touch-action: manipulation !important;
            }

            .header-search-form {
                flex: 1 1 0 !important;
                max-width: none !important;
                margin: 0 !important;
                min-width: 0 !important;
            }

            .search-input-wrap {
                width: 100% !important;
            }

            .search-input-wrap input {
                height: 38px !important;
                padding: 8px 12px 8px 34px !important;
                font-size: 16px !important;
                border-radius: 9px !important;
                width: 100% !important;
                box-sizing: border-box !important;
            }

            input, select, textarea {
                font-size: 16px !important;
            }

            .search-input-wrap .search-icon {
                left: 11px !important;
                font-size: 13px !important;
            }

            .header-actions {
                flex: 0 0 auto !important;
                width: auto !important;
                min-width: 0 !important;
                display: flex !important;
                align-items: center !important;
                justify-content: flex-end !important;
                gap: 6px !important;
            }

            .btn-guest-user {
                display: none !important;
            }

            .mobile-menu-toggle {
                width: auto !important;
                height: auto !important;
                padding: 6px 8px !important;
                border-radius: 8px !important;
                font-size: 22px !important;
                line-height: 1 !important;
                display: inline-flex !important;
                align-items: center !important;
                justify-content: center !important;
                flex-shrink: 0 !important;
            }

            .srp-search-history {
                position: fixed !important;
                top: calc(var(--header-height) + 6px) !important;
                left: 10px !important;
                right: 10px !important;
                width: auto !important;
                max-width: calc(100vw - 20px) !important;
                box-sizing: border-box !important;
                max-height: 65vh !important;
                border-radius: 12px !important;
                box-shadow: 0 16px 40px rgba(15, 23, 42, 0.2) !important;
                z-index: 100000 !important;
            }

            .search-summary {
                margin-top: var(--header-height) !important;
                padding: 16px 14px !important;
            }

            .summary-inner {
                gap: 12px !important;
            }

            .summary-icon {
                width: 38px !important;
                height: 38px !important;
                font-size: 15px !important;
                border-radius: 10px !important;
            }

            .summary-text h1 {
                font-size: 17px !important;
                margin-bottom: 2px !important;
            }

            .summary-text p {
                font-size: 12.5px !important;
            }

            .search-main {
                display: block !important;
                padding: 14px 12px 60px !important;
                width: 100% !important;
                box-sizing: border-box !important;
            }

            .filter-sidebar {
                top: var(--header-height) !important;
                max-height: calc(100vh - var(--header-height)) !important;
                background: var(--surface-muted) !important;
                margin: -6px -12px 10px -12px !important;
                padding: 8px 12px 8px 12px !important;
                width: calc(100% + 24px) !important;
                z-index: 600 !important;
            }

            .filter-panel {
                padding: 10px 12px !important;
                border-radius: 12px !important;
            }

            .results-container {
                width: 100% !important;
            }

            .result-card {
                padding: 16px 15px !important;
                border-radius: 12px !important;
                margin-bottom: 12px !important;
                width: 100% !important;
                box-sizing: border-box !important;
                word-break: break-word !important;
            }

            .result-act-title {
                font-size: 15px !important;
            }

            .result-section-title {
                font-size: 13.5px !important;
            }

            .result-content {
                font-size: 13px !important;
                line-height: 1.6 !important;
            }

            .pagination-container {
                display: flex !important;
                flex-wrap: wrap !important;
                justify-content: center !important;
                gap: 5px !important;
                margin-top: 24px !important;
                padding: 0 4px !important;
                width: 100% !important;
                box-sizing: border-box !important;
            }

            .page-btn {
                min-width: 34px !important;
                height: 34px !important;
                padding: 0 8px !important;
                font-size: 12px !important;
                border-radius: 8px !important;
            }

            .page-btn .pagination-label {
                display: none !important;
            }
        }

        /* Logged-in Header Dashboard & Admin Buttons */
        .btn-srp-dash {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            height: 38px;
            padding: 0 14px;
            border-radius: 9px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            color: #0f172a;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none !important;
            white-space: nowrap;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }
        .btn-srp-dash i {
            color: #0f766e;
            font-size: 13px;
        }
        .btn-srp-dash:hover {
            background: #f0fdfa;
            border-color: #0f766e;
            color: #0f766e;
        }
        .btn-srp-admin {
            background: #161925;
            border-color: #161925;
            color: #ffffff;
        }
        .btn-srp-admin i {
            color: #14b8a6;
        }
        .btn-srp-admin:hover {
            background: #0f766e;
            border-color: #0f766e;
            color: #ffffff;
        }
        .btn-srp-admin:hover i {
            color: #ffffff;
        }
        @media (max-width: 768px) {
            .btn-srp-dash span {
                display: none !important;
            }
            .btn-srp-dash {
                width: 38px !important;
                height: 38px !important;
                padding: 0 !important;
                justify-content: center !important;
                border-radius: 9px !important;
                flex-shrink: 0 !important;
            }
            .btn-srp-dash i {
                font-size: 15px !important;
                margin: 0 !important;
            }
        }
    </style>
    @include('partials._global_dark_theme_sync')
    <style id="lf-srp-dark-theme">
        html[data-theme="dark"] {
            --surface-white: #131926;
            --surface-muted: #0b0f1a;
            --surface-subtle: #1a2234;
            --border-color: #232b3e;
            --border-input: #2b364f;
            --brand-primary: #14b8a6;
            --brand-primary-hover: #2dd4bf;
            --brand-tint: rgba(20, 184, 166, 0.14);
            --text-primary: #f8fafc;
            --text-secondary: #cbd5e1;
            --text-muted: #94a3b8;
        }
        html[data-theme="dark"] body {
            background: #0b0f1a !important;
            background-image: none !important;
            color: #f8fafc !important;
        }
        html[data-theme="dark"] .search-header {
            background: #131926 !important;
            border-bottom-color: #232b3e !important;
        }
        html[data-theme="dark"] .brand-name {
            color: #f8fafc !important;
        }
        html[data-theme="dark"] .search-input-group,
        html[data-theme="dark"] .search-input-group input,
        html[data-theme="dark"] .header-search-input,
        html[data-theme="dark"] .srp-search-history,
        html[data-theme="dark"] .filter-panel,
        html[data-theme="dark"] .result-card,
        html[data-theme="dark"] .page-btn:not(.active),
        html[data-theme="dark"] .btn-srp-dash:not(.btn-srp-admin),
        html[data-theme="dark"] .mobile-menu-toggle {
            background: #131926 !important;
            border-color: #232b3e !important;
            color: #f8fafc !important;
        }
        html[data-theme="dark"] .search-input-group,
        html[data-theme="dark"] .header-search-input,
        html[data-theme="dark"] .btn-srp-dash:not(.btn-srp-admin),
        html[data-theme="dark"] .page-btn:not(.active) {
            background: #1a2234 !important;
            border-color: #2b364f !important;
        }
        html[data-theme="dark"] .btn-srp-dash:not(.btn-srp-admin):hover {
            background: rgba(20, 184, 166, 0.16) !important;
            border-color: #14b8a6 !important;
            color: #14b8a6 !important;
        }
        html[data-theme="dark"] .btn-srp-admin {
            background: #0f766e !important;
            border-color: #0f766e !important;
            color: #ffffff !important;
        }
        html[data-theme="dark"] .filter-option {
            color: #cbd5e1 !important;
        }
        html[data-theme="dark"] .filter-option:hover:not(.disabled) {
            background: #1a2234 !important;
            color: #f8fafc !important;
        }
        html[data-theme="dark"] .filter-option.active {
            background: rgba(20, 184, 166, 0.16) !important;
            border-color: rgba(20, 184, 166, 0.35) !important;
            color: #14b8a6 !important;
        }
        html[data-theme="dark"] .filter-count {
            background: #1a2234 !important;
            color: #94a3b8 !important;
        }
        html[data-theme="dark"] .filter-option.active .filter-count {
            background: #0f766e !important;
            color: #ffffff !important;
        }
        html[data-theme="dark"] .did-you-mean-banner {
            background: #131926 !important;
            border: 1px solid rgba(20, 184, 166, 0.35) !important;
            color: #e2e8f0 !important;
        }
        html[data-theme="dark"] .did-you-mean-content,
        html[data-theme="dark"] .did-you-mean-content span {
            color: #cbd5e1 !important;
        }
        html[data-theme="dark"] .did-you-mean-icon,
        html[data-theme="dark"] .did-you-mean-link {
            color: #14b8a6 !important;
        }
        html[data-theme="dark"] .did-you-mean-link:hover {
            color: #2dd4bf !important;
        }
        html[data-theme="dark"] .srp-search-history .srp-sh-item {
            background: #1a2234 !important;
            border-color: #2b364f !important;
            color: #f8fafc !important;
        }
        html[data-theme="dark"] .srp-search-history .srp-sh-item-query {
            color: #f8fafc !important;
        }
        html[data-theme="dark"] .result-card:hover {
            border-color: #14b8a6 !important;
            box-shadow: 0 10px 28px rgba(0, 0, 0, 0.45) !important;
        }
        html[data-theme="dark"] .badge-acts,
        html[data-theme="dark"] .badge-cases,
        html[data-theme="dark"] .badge-constitution,
        html[data-theme="dark"] .badge-pre4th,
        html[data-theme="dark"] .badge-countries {
            background: rgba(20, 184, 166, 0.14) !important;
            border-color: rgba(20, 184, 166, 0.3) !important;
            color: #14b8a6 !important;
        }
        html[data-theme="dark"] .result-year-badge {
            background: #1a2234 !important;
            border-color: #2b364f !important;
            color: #cbd5e1 !important;
        }
        html[data-theme="dark"] .result-act-title {
            color: #f8fafc !important;
        }
        html[data-theme="dark"] .result-section-title a {
            color: #14b8a6 !important;
        }
        html[data-theme="dark"] .result-content {
            color: #cbd5e1 !important;
        }
        html[data-theme="dark"] .page-btn.active {
            background: #0f766e !important;
            border-color: #0f766e !important;
            color: #ffffff !important;
        }
        html[data-theme="dark"] #mobileNav.mobile-nav-panel,
        html[data-theme="dark"] #mobileNav .mobile-drawer-header,
        html[data-theme="dark"] #mobileNav .mobile-drawer-footer {
            background: #131926 !important;
            border-color: #232b3e !important;
        }
        html[data-theme="dark"] #mobileNav .mobile-nav-close,
        html[data-theme="dark"] #mobileNav a.mobile-nav-card-link,
        html[data-theme="dark"] #mobileNav .mobile-drawer-link,
        html[data-theme="dark"] #mobileNav .mobile-drawer-btn-secondary {
            background: #1a2234 !important;
            border-color: #2b364f !important;
            color: #f8fafc !important;
        }
    </style>
</head>
<body>

    <!-- ============================================
         FIXED HEADER
         ============================================ -->
    <header class="search-header" id="searchHeader">
        <div class="header-inner">
            <a href="/" class="brand-link">
                @include('partials._header_brand_mark')
                <span class="brand-name">Legals Forum</span>
            </a>

            <div class="header-search-form">
                <div class="search-input-wrap" id="header-search-wrap">
                    <i class="fa-solid fa-magnifying-glass search-icon"></i>
                    <input type="text" id="main-search-input" value="{{ $query }}" placeholder="Search any law or case in Ghana...">
                </div>
                <div class="search-empty-prompt-toast" id="header-search-prompt" style="display:none;">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span>Search query cannot be empty. Please enter a keyword to search.</span>
                </div>
                <div class="srp-search-history" id="srpSearchHistory"></div>
            </div>

            <div class="header-actions">
                @guest
                    @if(request()->cookie('guest_access'))
                        <span class="nav-guest-label" aria-label="Guest User" style="display: inline-flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 600; color: inherit; opacity: 0.85; padding: 0 6px; cursor: default; user-select: none; pointer-events: none; white-space: nowrap;">
                            <i class="fa-solid fa-user-secret" style="color: #0f766e;"></i>
                            <span>Guest User</span>
                        </span>
                    @else
                        <a href="/get-started" class="btn-guest-user" title="Sign Up">
                            <i class="fa-solid fa-user-plus"></i>
                            <span>Sign Up</span>
                        </a>
                    @endif
                @else
                    @php
                        $srpUser = Auth::user();
                        $srpIsAdmin = $srpUser && (
                            (method_exists($srpUser, 'isAdmin') && $srpUser->isAdmin())
                            || ($srpUser->role_id == 1)
                            || (strtolower($srpUser->user_type ?? '') === 'admin')
                        );
                    @endphp
                    @if($srpIsAdmin)
                        <a href="/admin" class="btn-srp-dash btn-srp-admin" title="Go to Admin Panel">
                            <i class="fa-solid fa-shield-halved"></i>
                            <span>Admin</span>
                        </a>
                    @endif
                    <a href="/home" class="btn-srp-dash" title="Go to Dashboard">
                        <i class="fa-solid fa-house"></i>
                        <span>Dashboard</span>
                    </a>
                @endguest

                <button class="mobile-menu-toggle" id="mobileMenuToggle" onclick="document.getElementById('mobileNav').classList.add('open')" title="Open Navigation Menu" type="button">
                    <i class="fa-solid fa-bars"></i>
                </button>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </div>
        </div>
    </header>

    <!-- Mobile Navigation Drawer (Crisp Solid White Sheet) -->
    <div class="mobile-nav-panel" id="mobileNav" role="dialog" aria-modal="true" aria-label="Mobile Navigation">
        <div class="mobile-drawer-header">
            <a href="/" class="brand-link" onclick="document.getElementById('mobileNav').classList.remove('open')">
                @include('partials._header_brand_mark')
                <span class="brand-name" style="display:inline-block !important;">Legals Forum</span>
            </a>
            <button class="mobile-nav-close" onclick="document.getElementById('mobileNav').classList.remove('open')" title="Close Menu" type="button">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="mobile-drawer-body">
            @include('partials._nav_mobile_menu')
            <div class="mobile-drawer-section-label">Explore</div>
            <a href="/#section-resources" class="mobile-drawer-link" onclick="document.getElementById('mobileNav').classList.remove('open')">
                <span class="mobile-drawer-link-left">
                    <span class="mobile-drawer-link-icon"><i class="fa-solid fa-compass"></i></span>
                    <span>Legal Resources</span>
                </span>
                <i class="fa-solid fa-chevron-right" style="font-size:11px; color:#94a3b8;"></i>
            </a>
            @if(!auth()->check() && !request()->cookie('guest_access'))
                <a href="/pricing" class="mobile-drawer-link" onclick="document.getElementById('mobileNav').classList.remove('open')">
                    <span class="mobile-drawer-link-left">
                        <span class="mobile-drawer-link-icon"><i class="fa-solid fa-tags"></i></span>
                        <span>Pricing</span>
                    </span>
                    <i class="fa-solid fa-chevron-right" style="font-size:11px; color:#94a3b8;"></i>
                </a>
            @endif
            <a href="/#section-why" class="mobile-drawer-link" onclick="document.getElementById('mobileNav').classList.remove('open')">
                <span class="mobile-drawer-link-left">
                    <span class="mobile-drawer-link-icon"><i class="fa-solid fa-award"></i></span>
                    <span>Why Choose Us</span>
                </span>
                <i class="fa-solid fa-chevron-right" style="font-size:11px; color:#94a3b8;"></i>
            </a>
        </div>

        <div class="mobile-drawer-footer">
            @guest
                @if(request()->cookie('guest_access'))
                    <a href="javascript:void(0)" onclick="openLoginModal(); document.getElementById('mobileNav').classList.remove('open');" class="mobile-drawer-btn-secondary mobile-drawer-btn-signin">
                        Sign In
                    </a>
                @else
                    <a href="javascript:void(0)" onclick="openLoginModal(); document.getElementById('mobileNav').classList.remove('open');" class="mobile-drawer-btn-secondary">
                        Sign In
                    </a>
                    <a href="/get-started" class="mobile-drawer-btn-primary">
                        Get Started <i class="fa-solid fa-arrow-right" style="font-size: 12px;"></i>
                    </a>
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
        /* Executive Dark-Navy Mobile Drawer (Matches Image 2 Standard) */
        #mobileNav.mobile-nav-panel {
            background: radial-gradient(circle at 90% 0%, rgba(16, 185, 129, 0.16) 0%, transparent 42%),
                        radial-gradient(circle at 10% 100%, rgba(245, 158, 11, 0.10) 0%, transparent 45%),
                        linear-gradient(180deg, #0f172a 0%, #131c31 55%, #0b1120 100%) !important;
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
            color: #f8fafc !important;
            padding: 0 !important;
            gap: 0 !important;
            align-items: stretch !important;
            justify-content: flex-start !important;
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

        #mobileNav .mobile-drawer-header a.brand-link {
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
        #mobileNav .mobile-drawer-header .brand-name {
            color: #ffffff !important;
            -webkit-text-fill-color: #ffffff !important;
        }
        #mobileNav .mobile-nav-close {
            position: static !important;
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
            cursor: pointer !important;
        }
        #mobileNav .mobile-nav-close:hover {
            background: rgba(244, 63, 94, 0.18) !important;
            border-color: rgba(244, 63, 94, 0.35) !important;
            color: #fda4af !important;
        }
        #mobileNav .mobile-drawer-body {
            flex: 1 1 auto !important;
            min-height: 0 !important;
            width: 100% !important;
            padding: 14px 18px 16px !important;
            display: flex !important;
            flex-direction: column !important;
            gap: 8px !important;
            overflow-y: auto !important;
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
            margin: 0 !important;
            padding: 0 !important;
        }
        #mobileNav a.mobile-nav-card-link,
        #mobileNav #mobileGroup_menu_1 a.mobile-nav-card-link {
            width: 100% !important;
            max-width: 100% !important;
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
            opacity: 1 !important;
            transform: none !important;
        }
        #mobileNav .mobile-drawer-link-left {
            display: inline-flex !important;
            align-items: center !important;
            gap: 12px !important;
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
            opacity: 1 !important;
            transform: none !important;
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
            background: rgba(11, 17, 32, 0.72) !important;
            display: flex !important;
            flex-direction: column !important;
            gap: 10px !important;
            flex-shrink: 0 !important;
        }
        #mobileNav .mobile-drawer-btn-primary {
            width: 100% !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 8px !important;
            padding: 12px 16px !important;
            border-radius: 10px !important;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
            border: 1px solid rgba(52, 211, 153, 0.45) !important;
            color: #ffffff !important;
            font-size: 14.5px !important;
            font-weight: 700 !important;
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.32) !important;
        }
        #mobileNav .mobile-drawer-btn-secondary {
            width: 100% !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 8px !important;
            padding: 12px 16px !important;
            border-radius: 10px !important;
            background: rgba(255, 255, 255, 0.08) !important;
            border: 1px solid rgba(255, 255, 255, 0.22) !important;
            color: #f8fafc !important;
            font-size: 14px !important;
            font-weight: 600 !important;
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
        #mobileNav .mobile-drawer-btn-danger {
            width: 100% !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 8px !important;
            padding: 12px 16px !important;
            border-radius: 10px !important;
            background: rgba(239, 68, 68, 0.14) !important;
            border: 1px solid rgba(239, 68, 68, 0.32) !important;
            color: #fca5a5 !important;
            font-size: 14px !important;
            font-weight: 700 !important;
        }
    </style>

    <!-- ============================================
         SEARCH SUMMARY STRIP
         ============================================ -->
    <section class="search-summary">
        <div class="summary-inner">
            <div class="summary-icon">
                <i class="fa-solid fa-magnifying-glass"></i>
            </div>
            <div class="summary-text">
                <h1>Search Results</h1>
                <p id="search-stats-container">
                    @if(!empty($query))
                        <span class="result-count">{{ number_format($all_total_count) }}</span> results found for
                        &ldquo;<span class="search-query">{{ $query }}</span>&rdquo;
                    @else
                        Enter a keyword above to start searching.
                    @endif
                </p>
            </div>
        </div>
    </section>

    <!-- ============================================
         MAIN CONTENT (Sidebar + Results)
         ============================================ -->
    <main class="search-main">

        <!-- FILTER SIDEBAR -->
        <aside class="filter-sidebar">
            <div class="filter-panel">
                <!-- Mobile Toggle Header -->
                <div class="mobile-filter-header" onclick="toggleFilterPanel()">
                    <span>
                        <i class="fa-solid fa-sliders"></i> Search Filters
                    </span>
                    <span id="mobile-filter-toggle-icon" style="transition: transform 0.25s ease; display: inline-block;">
                        <i class="fa-solid fa-chevron-down"></i>
                    </span>
                </div>

                <div class="filter-panel-collapsible collapsed" id="filterPanelCollapsible">
                    <h3 class="filter-title desktop-only-title">
                        <i class="fa-solid fa-filter"></i> Categories
                    </h3>
                    <div class="filter-divider desktop-only-divider"></div>

                <div class="filter-options-grid" id="category-facet-container">
                    <!-- All -->
                    <div class="filter-option active" data-category="All" id="filter-all">
                        <span class="filter-radio-dot"></span>
                        <span class="filter-label">All Results</span>
                        <span class="filter-count" id="count-all">{{ $all_total_count }}</span>
                    </div>

                    <!-- Constitution (Ghana) -->
                    <div class="filter-option {{ $total_constitution_articles_count == 0 ? 'disabled' : '' }}" data-category="Constitution_Ghana" id="filter-consti-ghana">
                        <span class="filter-radio-dot"></span>
                        <span class="filter-label">Constitution (Ghana)</span>
                        <span class="filter-count" id="count-consti-ghana">{{ $total_constitution_articles_count }}</span>
                    </div>

                    <!-- New Laws -->
                    <div class="filter-option {{ $posts_total_count == 0 ? 'disabled' : '' }}" data-category="4th_Republic" id="filter-4th-rep">
                        <span class="filter-radio-dot"></span>
                        <span class="filter-label">New Laws</span>
                        <span class="filter-count" id="count-4th-rep">{{ $posts_total_count }}</span>
                    </div>

                    <!-- Case Laws -->
                    <div class="filter-option {{ $cases_total_count == 0 ? 'disabled' : '' }}" data-category="Case_Laws" id="filter-cases">
                        <span class="filter-radio-dot"></span>
                        <span class="filter-label">Case Laws</span>
                        <span class="filter-count" id="count-cases">{{ $cases_total_count }}</span>
                    </div>

                    <!-- Existing Laws -->
                    <div class="filter-option {{ $pre_total_count == 0 ? 'disabled' : '' }}" data-category="Pre_4th_Republic" id="filter-pre4th">
                        <span class="filter-radio-dot"></span>
                        <span class="filter-label">Existing Laws</span>
                        <span class="filter-count" id="count-pre4th">{{ $pre_total_count }}</span>
                    </div>

                    <!-- Constitution (Others) -->
                    <div class="filter-option {{ $total_constitution_countries == 0 ? 'disabled' : '' }}" data-category="Constitution_Others" id="filter-consti-others">
                        <span class="filter-radio-dot"></span>
                        <span class="filter-label">Other Constitutions</span>
                        <span class="filter-count" id="count-consti-others">{{ $total_constitution_countries }}</span>
                    </div>
                </div>

                <!-- Dynamic Subcategories Panel -->
                <div id="subcategory-panel" style="display: none; margin-top: 24px;">
                    <h3 class="filter-title">
                        <i class="fa-solid fa-folder-tree"></i> Document Types
                    </h3>
                    <div class="filter-divider"></div>
                    <div class="filter-options-grid" id="subcategory-facet-container"></div>
                </div>

                <!-- Dynamic Year Panel -->
                <div id="year-panel" style="display: none; margin-top: 24px;">
                    <h3 class="filter-title">
                        <i class="fa-solid fa-calendar-days"></i> Filter by Year
                    </h3>
                    <div class="filter-divider"></div>
                    <div class="filter-options-grid" id="year-facet-container" style="max-height: 220px; overflow-y: auto; padding-right: 4px;"></div>
                </div> <!-- /filter-panel-collapsible -->
            </div>
        </aside>

        <!-- RESULTS AREA -->
        <section class="results-container">
            <!-- Did You Mean / Spell Correction Alert Banner -->
            <div id="did-you-mean-banner" class="did-you-mean-banner" style="display: {{ !empty($did_you_mean) ? 'flex' : 'none' }};">
                <i class="fa-solid fa-wand-magic-sparkles did-you-mean-icon"></i>
                <div class="did-you-mean-content">
                    <span>Did you mean:</span>
                    <a href="javascript:void(0)" class="did-you-mean-link" id="did-you-mean-link" onclick="triggerSearch('{{ $did_you_mean ?? '' }}')">{{ $did_you_mean ?? '' }}</a>
                </div>
            </div>

            <div id="search-results-feed">
                <!-- Result cards rendered here -->
            </div>
            
            <div id="search-pagination" class="pagination-container">
                <!-- Pagination buttons rendered here -->
            </div>
        </section>

    </main>

    <!-- ============================================
         BACK TO TOP BUTTON
         ============================================ -->
    <a id="back-to-top" href="#" class="back-to-top-btn" title="Back to top">
        <i class="fa-solid fa-arrow-up"></i>
    </a>

    <!-- ============================================
         SCRIPTS
         ============================================ -->
    <script src="{{ asset('js/jquery.min.js') }}"></script>

    <script>
        $(document).ready(function(){
            // Back to top
            $(window).scroll(function(){
                if ($(this).scrollTop() > 300) {
                    $('#back-to-top').addClass('visible');
                } else {
                    $('#back-to-top').removeClass('visible');
                }
            });

            $('#back-to-top').click(function(e){
                e.preventDefault();
                $('body,html').animate({ scrollTop: 0 }, 400);
            });
            
            // Prevent copy-paste on search results
            $('body').bind('cut copy paste', function (e) {
                e.preventDefault();
            });
        });
    </script>

    <!-- SPA SEARCH ENGINE LOGIC -->
    <script>
        // Search State
        const state = {
            query: "{{ $query }}",
            category: "All",
            subcategory: "All",
            year: "All",
            page: 1,
            per_page: 15
        };

        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        // DOM elements
        const elements = {
            searchInput: document.getElementById('main-search-input'),
            resultsFeed: document.getElementById('search-results-feed'),
            pagination: document.getElementById('search-pagination'),
            statsContainer: document.getElementById('search-stats-container'),
            categoryContainer: document.getElementById('category-facet-container'),
            subcategoryPanel: document.getElementById('subcategory-panel'),
            subcategoryContainer: document.getElementById('subcategory-facet-container'),
            yearPanel: document.getElementById('year-panel'),
            yearContainer: document.getElementById('year-facet-container')
        };

        // Trigger search programmatically (e.g. from suggestion pills)
        window.triggerSearch = function(term) {
            elements.searchInput.value = term;
            state.query = term;
            state.page = 1;
            state.subcategory = 'All';
            state.year = 'All';
            performSearch();
        };

        // Render Skeletons during loads
        function renderSkeletons() {
            elements.resultsFeed.innerHTML = Array(3).fill(0).map(() => `
                <div class="skeleton-card">
                    <div class="skeleton-line skeleton-title"></div>
                    <div class="skeleton-line skeleton-subtitle"></div>
                    <div class="skeleton-line skeleton-text" style="width: 95%;"></div>
                    <div class="skeleton-line skeleton-text" style="width: 85%;"></div>
                    <div class="skeleton-line skeleton-text" style="width: 60%;"></div>
                </div>
            `).join('');
            elements.pagination.innerHTML = '';
        }

        // Mapping badge properties based on category
        function getBadgeClass(cat) {
            switch(cat) {
                case '4th_republic': return 'acts';
                case 'case_laws': return 'cases';
                case 'constitution_ghana': return 'constitution';
                case 'pre_4th_republic': return 'pre4th';
                case 'constitution_others': return 'countries';
                default: return 'acts';
            }
        }

        function getBadgeIcon(cat) {
            switch(cat) {
                case '4th_republic': return 'fa-solid fa-gavel';
                case 'case_laws': return 'fa fa-balance-scale';
                case 'constitution_ghana': return 'fa-solid fa-book-open';
                case 'pre_4th_republic': return 'fa-solid fa-landmark';
                case 'constitution_others': return 'fa-solid fa-globe';
                default: return 'fa-solid fa-file-contract';
            }
        }

        // Helper to highlight title matches in green
        function highlightTitle(text, query) {
            if (!query || !text) return text || '';
            const cleanWord = decodeURIComponent(query).replace(/[\+_]/g, ' ').trim();
            if (!cleanWord) return text;
            
            try {
                const words = cleanWord.split(/[\s\-+]+/).filter(w => w.length > 0);
                if (words.length === 0) return text;
                const escapedWords = words.map(w => w.replace(/[-\/\\^$*+?.()|[\]{}]/g, '\\$&'));
                const pattern = escapedWords.join('[ \\-]+');
                const regex = new RegExp(`(${pattern})`, 'gi');
                return String(text).replace(regex, '<mark class="title-highlight">$1</mark>');
            } catch(e) {
                return text;
            }
        }

        // Render individual result card
        function renderCard(item) {
            const highlightParam = state.query ? `?search_text=${encodeURIComponent(state.query)}` : '';
            const finalLink = item.link + highlightParam;
            
            // Highlight search word in act title & subtitle in green
            const highlightedParentTitle = highlightTitle(item.parent_title, state.query);
            const highlightedSubtitle = highlightTitle(item.subtitle, state.query);
            
            return `
                <div class="result-card">
                    <div class="result-card-header">
                        <span class="result-type-badge badge-${getBadgeClass(item.category)}">
                            <i class="${getBadgeIcon(item.category)}"></i> ${item.type}
                        </span>
                        ${item.year ? `<span class="result-year-badge">${item.year}</span>` : ''}
                    </div>
                    <div class="result-act-title">${highlightedParentTitle}</div>
                    <div class="result-section-title">
                        <a href="${finalLink}">${highlightedSubtitle}</a>
                    </div>
                    <div class="result-content">
                        ${item.snippet}
                    </div>
                </div>
            `;
        }

        // Render dynamic pagination controls
        function renderPagination(page, totalPages) {
            if (totalPages <= 1) {
                elements.pagination.innerHTML = '';
                return;
            }

            // Use fewer page buttons on mobile
            const isMobile = window.innerWidth <= 768;
            const rangeLimit = isMobile ? 1 : 2;

            let html = `
                <button class="page-btn ${page === 1 ? 'disabled' : ''}" data-page="${page - 1}">
                    <i class="fa-solid fa-chevron-left"></i><span class="pagination-label">&nbsp;Prev</span>
                </button>
            `;

            for (let i = 1; i <= totalPages; i++) {
                if (i === 1 || i === totalPages || (i >= page - rangeLimit && i <= page + rangeLimit)) {
                    html += `
                        <button class="page-btn ${page === i ? 'active' : ''}" data-page="${i}">
                            ${i}
                        </button>
                    `;
                } else if (i === page - rangeLimit - 1 || i === page + rangeLimit + 1) {
                    html += `<span style="color: var(--text-muted); padding: 0 2px; font-size: 12px;">…</span>`;
                }
            }

            html += `
                <button class="page-btn ${page === totalPages ? 'disabled' : ''}" data-page="${page + 1}">
                    <span class="pagination-label">Next&nbsp;</span><i class="fa-solid fa-chevron-right"></i>
                </button>
            `;

            elements.pagination.innerHTML = html;
        }

        let activeAbortController = null;

        // Perform AJAX search and update UI
        async function performSearch() {
            // Abort any active in-flight fetch request
            if (activeAbortController) {
                activeAbortController.abort();
                activeAbortController = null;
            }

            if (!state.query) {
                // 1. Reset results feed to clean Suggestion/Welcome landing card
                elements.resultsFeed.innerHTML = `
                    <div class="no-results search-welcome">
                        <div class="no-results-icon" style="color: var(--accent);"><i class="fa fa-balance-scale"></i></div>
                        <h3>Discover Laws & Cases in Ghana</h3>
                        <p>Search through the Constitution, Acts of Parliament, Case Judgments, and Regulations. Enter a keyword above to start your research.</p>
                        
                        <div class="suggested-queries">
                            <span class="suggest-label"><i class="fa-solid fa-lightbulb" style="color: var(--gold); margin-right: 4px;"></i> Try searching:</span>
                            <button class="suggest-pill" onclick="triggerSearch('constitution')">Constitution</button>
                            <button class="suggest-pill" onclick="triggerSearch('money laundering')">Money Laundering</button>
                            <button class="suggest-pill" onclick="triggerSearch('criminal')">Criminal</button>
                            <button class="suggest-pill" onclick="triggerSearch('tax')">Taxation</button>
                        </div>
                    </div>
                `;
                
                // 2. Reset other display components
                elements.statsContainer.innerHTML = 'Enter a keyword above to start searching.';
                elements.pagination.innerHTML = '';
                elements.subcategoryPanel.style.display = 'none';
                elements.yearPanel.style.display = 'none';
                
                // 3. Reset URL in the address bar to base search URL without query parameters
                const baseUrl = `${window.location.origin}/main_home_search`;
                history.pushState(null, '', baseUrl);
                
                // 4. Reset sidebar category counts to 0 and re-enable all categories
                const zeroCounts = {
                    All: 0,
                    Constitution_Ghana: 0,
                    Constitution_Others: 0,
                    Pre_4th_Republic: 0,
                    '4th_Republic': 0,
                    Case_Laws: 0
                };
                updateCategoryCounts(zeroCounts);
                
                return;
            }

            renderSkeletons();

            // Build url search params
            const params = new URLSearchParams({
                search_text: state.query,
                category: state.category,
                subcategory: state.subcategory,
                year: state.year,
                page: state.page,
                per_page: state.per_page
            });

            const url = `${window.location.origin}/main_home_search?${params.toString()}`;

            // Sync query parameters into browser url bar without reloading
            history.pushState(null, '', url);

            // Capture state parameters to prevent out-of-order responses (race conditions)
            const currentQuery = state.query;
            const currentCategory = state.category;
            const currentSubcategory = state.subcategory;
            const currentYear = state.year;
            const currentPage = state.page;

            try {
                // Initialize AbortController for the fetch request
                activeAbortController = new AbortController();
                const signal = activeAbortController.signal;

                const response = await fetch(url, {
                    headers: { 
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    credentials: 'same-origin',
                    signal: signal
                });
                
                if (!response.ok) throw new Error('Search request failed (' + response.status + ' ' + response.statusText + ')');
                const data = await response.json();

                // Record search into history dropdown safely
                try {
                    if (currentQuery && currentQuery.trim().length >= 2 && typeof window.recordSearchQuery === 'function') {
                        window.recordSearchQuery(currentQuery.trim());
                    }
                } catch(recErr) {}

                // Clear active controller reference
                activeAbortController = null;

                // If state changed while request was in flight, discard this response
                if (state.query !== currentQuery ||
                    state.category !== currentCategory ||
                    state.subcategory !== currentSubcategory ||
                    state.year !== currentYear ||
                    state.page !== currentPage) {
                    return;
                }

                // 1. Update stats
                if (elements.statsContainer) {
                    elements.statsContainer.innerHTML = `
                        <span class="result-count">${(data.total || 0).toLocaleString()}</span> results found for 
                        &ldquo;<span class="search-query">${escapeHtml(data.query || currentQuery)}</span>&rdquo; 
                        <span class="search-time">(took ${data.time_ms || 0}ms)</span>
                    `;
                }

                // 1.1 Update Did You Mean Banner
                const didYouMeanBanner = document.getElementById('did-you-mean-banner');
                const didYouMeanLink = document.getElementById('did-you-mean-link');
                if (didYouMeanBanner && didYouMeanLink) {
                    if (data.did_you_mean && data.did_you_mean.toLowerCase() !== (data.query || currentQuery).toLowerCase()) {
                        didYouMeanLink.textContent = data.did_you_mean;
                        didYouMeanLink.onclick = function() { triggerSearch(data.did_you_mean); };
                        didYouMeanBanner.style.display = 'flex';
                    } else {
                        didYouMeanBanner.style.display = 'none';
                    }
                }

                // 2. Render cards
                if (!data.results || data.results.length === 0) {
                    elements.resultsFeed.innerHTML = `
                        <div class="no-results">
                            <div class="no-results-icon"><i class="fa-solid fa-circle-question"></i></div>
                            <h3>No Results Found</h3>
                            <p>We couldn't find matches for "${escapeHtml(data.query || currentQuery)}" with the current filters. Try refining your spelling or clearing filters.</p>
                        </div>
                    `;
                } else {
                    elements.resultsFeed.innerHTML = data.results.map(renderCard).join('');
                }

                // 3. Render pagination
                try { renderPagination(data.page || 1, data.total_pages || 1); } catch(e) {}

                // 4. Update sidebar category counts
                try { updateCategoryCounts((data.facets && data.facets.categories) ? data.facets.categories : {}); } catch(e) {}

                // 5. Render subcategories if selected category is not 'All'
                try { renderSubcategories((data.facets && data.facets.subcategories) ? data.facets.subcategories : {}); } catch(e) {}

                // 6. Render year facets
                try { renderYears((data.facets && data.facets.years) ? data.facets.years : {}); } catch(e) {}

            } catch (error) {
                if (error.name === 'AbortError') {
                    // Ignore aborted request errors
                    return;
                }
                console.error('Search Error:', error);
                elements.resultsFeed.innerHTML = `
                    <div class="no-results">
                        <div class="no-results-icon" style="color: var(--rose);"><i class="fa-solid fa-circle-exclamation"></i></div>
                        <h3>Search Error</h3>
                        <p>${escapeHtml(error.message || 'There was a problem querying the database. Please try again.')}</p>
                    </div>
                `;
            }
        }

        // Helper to escape HTML tags safely in strings
        function escapeHtml(text) {
            return text
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }

        // Update counts on main category options in sidebar
        function updateCategoryCounts(categories) {
            const cats = categories || {};
            const elAll = document.getElementById('count-all');
            const elConsti = document.getElementById('count-consti-ghana');
            const el4th = document.getElementById('count-4th-rep');
            const elCases = document.getElementById('count-cases');
            const elPre = document.getElementById('count-pre4th');
            const elOthers = document.getElementById('count-consti-others');

            if (elAll) elAll.innerText = (cats.All || 0).toLocaleString();
            if (elConsti) elConsti.innerText = (cats.Constitution_Ghana || 0).toLocaleString();
            if (el4th) el4th.innerText = (cats['4th_Republic'] || 0).toLocaleString();
            if (elCases) elCases.innerText = (cats.Case_Laws || 0).toLocaleString();
            if (elPre) elPre.innerText = (cats.Pre_4th_Republic || 0).toLocaleString();
            if (elOthers) elOthers.innerText = (cats.Constitution_Others || 0).toLocaleString();

            // Disable filters with 0 counts
            if (elements.categoryContainer) {
                elements.categoryContainer.querySelectorAll('.filter-option').forEach(option => {
                    const cat = option.dataset.category;
                    const count = cats[cat] || 0;
                    
                    if (cat !== 'All' && count === 0) {
                        option.classList.add('disabled');
                        if (state.category === cat) {
                            setActiveCategory('All');
                        }
                    } else {
                        option.classList.remove('disabled');
                    }
                });
            }
        }

        // Helper to set active category class
        function setActiveCategory(cat) {
            state.category = cat;
            if (elements.categoryContainer) {
                elements.categoryContainer.querySelectorAll('.filter-option').forEach(opt => {
                    if (opt.dataset.category === cat) {
                        opt.classList.add('active');
                    } else {
                        opt.classList.remove('active');
                    }
                });
            }
        }

        // Render subcategory list dynamically
        function renderSubcategories(subcategories) {
            const subs = subcategories || {};
            if (state.category === 'All' || Object.keys(subs).length === 0) {
                if (elements.subcategoryPanel) elements.subcategoryPanel.style.display = 'none';
                return;
            }

            if (elements.subcategoryPanel) elements.subcategoryPanel.style.display = 'block';

            let html = `
                <div class="filter-option filter-option-sub ${state.subcategory === 'All' ? 'active' : ''}" data-value="All">
                    <span class="filter-radio-dot"></span>
                    <span class="filter-label">All Types</span>
                </div>
            `;

            for (const [sub, count] of Object.entries(subs)) {
                if (count > 0) {
                    html += `
                        <div class="filter-option filter-option-sub ${state.subcategory === sub ? 'active' : ''}" data-value="${sub}">
                            <span class="filter-radio-dot"></span>
                            <span class="filter-label" title="${sub}">${sub}</span>
                            <span class="filter-count">${count.toLocaleString()}</span>
                        </div>
                    `;
                }
            }

            if (elements.subcategoryContainer) elements.subcategoryContainer.innerHTML = html;
        }

        // Render year list dynamically
        function renderYears(years) {
            const yrs = years || {};
            if (!years || Object.keys(yrs).length === 0) {
                if (elements.yearPanel) elements.yearPanel.style.display = 'none';
                return;
            }

            if (elements.yearPanel) elements.yearPanel.style.display = 'block';

            let html = `
                <div class="filter-option filter-option-year ${state.year === 'All' ? 'active' : ''}" data-value="All">
                    <span class="filter-radio-dot"></span>
                    <span class="filter-label">All Years</span>
                </div>
            `;

            for (const [year, count] of Object.entries(years)) {
                html += `
                    <div class="filter-option filter-option-year ${state.year === year ? 'active' : ''}" data-value="${year}">
                        <span class="filter-radio-dot"></span>
                        <span class="filter-label">${year}</span>
                        <span class="filter-count">${count.toLocaleString()}</span>
                    </div>
                `;
            }

            elements.yearContainer.innerHTML = html;
        }

        // --- EVENT LISTENERS ---

        // As-you-type search input debounced (with min query length guard)
        let debounceTimer;
        elements.searchInput.addEventListener('input', (e) => {
            clearTimeout(debounceTimer);
            const val = e.target.value.trim();
            
            // If cleared, reset search immediately
            if (val === '') {
                state.query = '';
                state.page = 1;
                state.subcategory = 'All';
                state.year = 'All';
                performSearch();
                return;
            }
            
            // Only auto-search if query is at least 3 characters
            if (val.length >= 3) {
                debounceTimer = setTimeout(() => {
                    state.query = val;
                    state.page = 1; // reset page
                    state.subcategory = 'All'; // reset sub filters
                    state.year = 'All';
                    performSearch();
                }, 450);
            }
        });

        function showEmptySearchPrompt() {
            const wrap = document.getElementById('header-search-wrap');
            const prompt = document.getElementById('header-search-prompt');
            if (wrap) {
                wrap.classList.remove('error-shake');
                void wrap.offsetWidth;
                wrap.classList.add('error-shake');
                setTimeout(() => wrap.classList.remove('error-shake'), 800);
            }
            if (prompt) {
                prompt.style.display = 'flex';
                setTimeout(() => {
                    if (prompt) prompt.style.display = 'none';
                }, 4000);
            }
            if (elements.searchInput) elements.searchInput.focus();
        }

        // Immediate search on Enter keypress
        elements.searchInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                clearTimeout(debounceTimer);
                const val = e.target.value.trim();
                if (!val) {
                    e.preventDefault();
                    showEmptySearchPrompt();
                    return;
                }
                const prompt = document.getElementById('header-search-prompt');
                if (prompt) prompt.style.display = 'none';
                state.query = val;
                state.page = 1;
                state.subcategory = 'All';
                state.year = 'All';
                performSearch();
            }
        });

        elements.searchInput.addEventListener('input', (e) => {
            const prompt = document.getElementById('header-search-prompt');
            if (prompt && e.target.value.trim()) {
                prompt.style.display = 'none';
            }
        });

        // Clicking category filters in sidebar
        elements.categoryContainer.addEventListener('click', (e) => {
            if (window.innerWidth <= 992) {
                const option = e.target.closest('.filter-option');
                if (option && !option.classList.contains('disabled')) {
                    if (!elements.categoryContainer.classList.contains('expanded')) {
                        // Open dropdown
                        elements.categoryContainer.classList.add('expanded');
                        e.stopPropagation();
                        return;
                    } else {
                        // Close dropdown on selection
                        elements.categoryContainer.classList.remove('expanded');
                    }
                }
            }

            const option = e.target.closest('.filter-option');
            if (option && !option.classList.contains('disabled')) {
                setActiveCategory(option.dataset.category);
                state.subcategory = 'All';
                state.year = 'All';
                state.page = 1;
                performSearch();
            }
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', (e) => {
            if (elements.categoryContainer && !elements.categoryContainer.contains(e.target)) {
                elements.categoryContainer.classList.remove('expanded');
            }
        });

        // Clicking subcategory filters (delegated)
        elements.subcategoryContainer.addEventListener('click', (e) => {
            if (window.innerWidth <= 992) {
                const option = e.target.closest('.filter-option-sub');
                if (option) {
                    if (!elements.subcategoryContainer.classList.contains('expanded')) {
                        // Open dropdown
                        elements.subcategoryContainer.classList.add('expanded');
                        e.stopPropagation();
                        return;
                    } else {
                        // Close dropdown on selection
                        elements.subcategoryContainer.classList.remove('expanded');
                    }
                }
            }

            const option = e.target.closest('.filter-option-sub');
            if (option) {
                state.subcategory = option.dataset.value;
                state.page = 1;
                performSearch();
            }
        });

        // Close dropdowns when clicking outside
        document.addEventListener('click', (e) => {
            if (elements.subcategoryContainer && !elements.subcategoryContainer.contains(e.target)) {
                elements.subcategoryContainer.classList.remove('expanded');
            }
        });

        // Clicking year filters (delegated)
        elements.yearContainer.addEventListener('click', (e) => {
            if (window.innerWidth <= 992) {
                const option = e.target.closest('.filter-option-year');
                if (option) {
                    if (!elements.yearContainer.classList.contains('expanded')) {
                        // Open dropdown
                        elements.yearContainer.classList.add('expanded');
                        e.stopPropagation();
                        return;
                    } else {
                        // Close dropdown on selection
                        elements.yearContainer.classList.remove('expanded');
                    }
                }
            }

            const option = e.target.closest('.filter-option-year');
            if (option) {
                state.year = option.dataset.value;
                state.page = 1;
                performSearch();
            }
        });

        // Close dropdowns when clicking outside
        document.addEventListener('click', (e) => {
            if (elements.yearContainer && !elements.yearContainer.contains(e.target)) {
                elements.yearContainer.classList.remove('expanded');
            }
        });

        // Pagination buttons (delegated)
        elements.pagination.addEventListener('click', (e) => {
            const btn = e.target.closest('.page-btn');
            if (btn && !btn.classList.contains('disabled') && !btn.classList.contains('active')) {
                state.page = parseInt(btn.dataset.page, 10);
                performSearch();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        });

        // Preloaded server-rendered initial data
        window.initialSearchData = {!! isset($initialSearchData) ? json_encode($initialSearchData) : 'null' !!};

        // Initialize state on page load from URL parameters if present
        function initFromUrl() {
            const params = new URLSearchParams(window.location.search);
            if (params.has('search_text')) state.query = params.get('search_text').trim();
            if (params.has('category')) {
                state.category = params.get('category');
                setActiveCategory(state.category);
            }
            if (params.has('subcategory')) state.subcategory = params.get('subcategory');
            if (params.has('year')) state.year = params.get('year');
            if (params.has('page')) state.page = parseInt(params.get('page'), 10) || 1;

            if (elements.searchInput) elements.searchInput.value = state.query;

            // Instant Preload: If initial search data was bundled on page load, render immediately without an extra network request
            if (window.initialSearchData && window.initialSearchData.results && window.initialSearchData.query === state.query && state.category === 'All' && state.subcategory === 'All' && state.year === 'All' && state.page === 1) {
                const data = window.initialSearchData;
                window.initialSearchData = null; // Clear so subsequent filter clicks use AJAX

                // 1. Update stats
                if (elements.statsContainer) {
                    elements.statsContainer.innerHTML = `
                        <span class="result-count">${(data.total || 0).toLocaleString()}</span> results found for 
                        &ldquo;<span class="search-query">${escapeHtml(data.query || state.query)}</span>&rdquo; 
                        <span class="search-time">(took ${data.time_ms || 0}ms)</span>
                    `;
                }

                // 2. Render cards
                if (!data.results || data.results.length === 0) {
                    elements.resultsFeed.innerHTML = `
                        <div class="no-results">
                            <div class="no-results-icon"><i class="fa-solid fa-circle-question"></i></div>
                            <h3>No Results Found</h3>
                            <p>We couldn't find matches for "${escapeHtml(data.query || state.query)}" with the current filters.</p>
                        </div>
                    `;
                } else {
                    elements.resultsFeed.innerHTML = data.results.map(renderCard).join('');
                }

                // 3. Render pagination, facets, counts
                try { renderPagination(data.page || 1, data.total_pages || 1); } catch(e) {}
                try { updateCategoryCounts((data.facets && data.facets.categories) ? data.facets.categories : {}); } catch(e) {}
                try { renderSubcategories((data.facets && data.facets.subcategories) ? data.facets.subcategories : {}); } catch(e) {}
                try { renderYears((data.facets && data.facets.years) ? data.facets.years : {}); } catch(e) {}

                // Record search into history dropdown safely
                try {
                    if (state.query && state.query.trim().length >= 2 && typeof window.recordSearchQuery === 'function') {
                        window.recordSearchQuery(state.query.trim());
                    }
                } catch(e) {}

                return;
            }

            performSearch();
        }

        // Toggle collapse/expand of mobile filter panel content
        window.toggleFilterPanel = function() {
            const content = document.getElementById('filterPanelCollapsible');
            const icon = document.getElementById('mobile-filter-toggle-icon');
            if (content && icon) {
                const isCollapsed = content.classList.toggle('collapsed');
                if (isCollapsed) {
                    icon.style.transform = 'rotate(0deg)';
                } else {
                    icon.style.transform = 'rotate(-180deg)';
                }
            }
        };

        // Load initially
        window.addEventListener('popstate', initFromUrl);
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initFromUrl);
        } else {
            initFromUrl();
        }

        // ============================================
        // SEARCH HISTORY DROPDOWN (Search Results Page)
        // ============================================
        (function() {
            const srpHistoryEl = document.getElementById('srpSearchHistory');
            const srpSearchInput = document.getElementById('main-search-input');
            if (!srpHistoryEl || !srpSearchInput) return;

            @php
                $srpPopularTags = array_values(array_filter(array_map('trim', explode(',', homepage_setting('slide_0_popular_tags', 'tax, finance, land, rent')))));
            @endphp
            const popularTerms = {!! json_encode($srpPopularTags) !!};

            function getLocal() {
                try { return JSON.parse(localStorage.getItem('lawsforum_recent_searches') || '[]'); } catch(e) { return []; }
            }

            function saveLocal(q) {
                if (!q || !q.trim()) return;
                try {
                    let list = getLocal().filter(i => i.search_text.toLowerCase() !== q.trim().toLowerCase());
                    list.unshift({ id: 'loc_' + Date.now(), search_text: q.trim(), searched_at: 'Just now' });
                    localStorage.setItem('lawsforum_recent_searches', JSON.stringify(list.slice(0, 10)));
                } catch(e) {}
            }

            function renderSH(data) {
                let h = '';

                if (data && data.length > 0) {
                    h += '<div class="srp-sh-header">';
                    h += '<span class="srp-sh-header-title"><i class="fa-solid fa-clock-rotate-left" style="color:#0f766e;"></i> Recent Searches</span>';
                    h += '<div style="display:flex; align-items:center; gap:10px;">';
                    @auth
                    h += '<a href="/accounts/search-history" style="font-size:11.5px; font-weight:700; color:#0f766e; text-decoration:none;">Full History &rarr;</a>';
                    @endauth
                    h += '<button type="button" class="srp-sh-clear" id="srpShClear">Clear All</button></div></div>';

                    data.forEach(item => {
                        const eq = item.search_text.replace(/"/g, '&quot;').replace(/</g, '&lt;');
                        h += '<div class="srp-sh-item" data-q="' + eq + '" data-id="' + item.id + '">';
                        h += '<div class="srp-sh-item-icon"><i class="fa-solid fa-magnifying-glass"></i></div>';
                        h += '<div class="srp-sh-item-text"><div class="srp-sh-item-query">' + eq + '</div>';
                        h += '<div class="srp-sh-item-time">' + (item.searched_at || 'Recently') + '</div></div>';
                        h += '<button type="button" class="srp-sh-item-del" data-del-id="' + item.id + '"><i class="fa-solid fa-xmark"></i></button>';
                        h += '</div>';
                    });
                }

                h += '<div class="srp-sh-header" style="margin-top:' + (data && data.length > 0 ? '8px' : '0') + ';">';
                h += '<span class="srp-sh-header-title"><i class="fa-solid fa-fire" style="color:#0d645d;"></i> Popular Suggestions</span></div>';
                h += '<div style="display:flex; flex-wrap:wrap; gap:6px; padding:6px 4px;">';
                popularTerms.forEach(t => {
                    const eq = t.replace(/"/g, '&quot;').replace(/</g, '&lt;');
                    h += '<span class="srp-sh-item srp-pop-pill" data-q="' + eq + '">';
                    h += '<i class="fa-solid fa-arrow-trend-up" style="color:#0f766e; font-size:10px;"></i> ' + eq;
                    h += '</span>';
                });
                h += '</div>';

                srpHistoryEl.innerHTML = h;
                srpHistoryEl.classList.add('visible');

                // Item click → search
                srpHistoryEl.querySelectorAll('.srp-sh-item').forEach(el => {
                    el.addEventListener('click', (e) => {
                        if (e.target.closest('.srp-sh-item-del')) return;
                        const q = el.getAttribute('data-q');
                        if (q) {
                            srpSearchInput.value = q;
                            saveLocal(q);
                            srpHistoryEl.classList.remove('visible');
                            state.query = q;
                            state.page = 1;
                            state.subcategory = 'All';
                            state.year = 'All';
                            performSearch();
                        }
                    });
                });

                // Delete item
                srpHistoryEl.querySelectorAll('.srp-sh-item-del').forEach(btn => {
                    btn.addEventListener('click', (e) => {
                        e.stopPropagation();
                        const id = btn.getAttribute('data-del-id');
                        const row = btn.closest('.srp-sh-item');
                        if (row) { row.style.opacity = '0'; row.style.transition = 'opacity 0.2s'; }

                        try {
                            let localData = getLocal().filter(i => String(i.id) !== String(id));
                            localStorage.setItem('lawsforum_recent_searches', JSON.stringify(localData));
                        } catch(e) {}

                        if (!String(id).startsWith('loc_')) {
                            fetch('/search-history/' + id, {
                                method: 'DELETE',
                                headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrfToken }
                            }).catch(() => {});
                        }

                        setTimeout(() => {
                            if (row) row.remove();
                            if (!srpHistoryEl.querySelector('.srp-sh-item')) renderSH([]);
                            shCache = null;
                        }, 200);
                    });
                });

                // Clear all
                const clearBtn = document.getElementById('srpShClear');
                if (clearBtn) {
                    clearBtn.addEventListener('click', (e) => {
                        e.stopPropagation();
                        try { localStorage.removeItem('lawsforum_recent_searches'); } catch(e) {}
                        fetch('/search-history', {
                            method: 'DELETE',
                            headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrfToken }
                        }).catch(() => {});
                        shCache = null;
                        renderSH([]);
                    });
                }
            }

            function fetchSH() {
                const local = getLocal();
                if (local && local.length > 0) renderSH(local); else renderSH([]);

                if (shFetching) return;
                shFetching = true;
                fetch('/search-history?limit=8', {
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                })
                .then(r => r.json())
                .then(d => {
                    shFetching = false;
                    if (d.success && d.data && d.data.length > 0) {
                        shCache = d.data;
                        try { localStorage.setItem('lawsforum_recent_searches', JSON.stringify(d.data)); } catch(e) {}
                        renderSH(d.data);
                    }
                })
                .catch(() => { shFetching = false; });
            }

            function showIfReady() {
                const local = getLocal();
                if (local && local.length > 0) {
                    renderSH(local);
                } else if (shCache && shCache.length > 0) {
                    renderSH(shCache);
                } else {
                    fetchSH();
                }
            }

            // Expose globally so performSearch can record every search immediately
            window.recordSearchQuery = function(query) {
                if (!query || !query.trim() || query.trim().length < 2) return;
                saveLocal(query.trim());
                shCache = null;
                // Re-fetch in background to sync server IDs
                if (shFetching) return;
                shFetching = true;
                fetch('/search-history?limit=8', {
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                })
                .then(r => r.json())
                .then(d => {
                    shFetching = false;
                    if (d.success && d.data && d.data.length > 0) {
                        shCache = d.data;
                        try { localStorage.setItem('lawsforum_recent_searches', JSON.stringify(d.data)); } catch(e) {}
                    }
                })
                .catch(() => { shFetching = false; });
            };

            // Seed initial query if present
            const initQ = @json($query);
            if (initQ && initQ.trim().length >= 2) {
                saveLocal(initQ.trim());
            }

            function highlightMatch(text, query) {
                if (!query) return escapeHtml(text);
                const safeQuery = query.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
                const regex = new RegExp('(' + safeQuery + ')', 'gi');
                return escapeHtml(text).replace(regex, '<span class="srp-sugg-highlight">$1</span>');
            }

            function renderAutocomplete(suggestions, didYouMean, query) {
                if ((!suggestions || suggestions.length === 0) && !didYouMean) {
                    srpHistoryEl.classList.remove('visible');
                    return;
                }

                let h = '';

                // 1. Did you mean suggestion
                if (didYouMean && didYouMean.toLowerCase() !== query.toLowerCase()) {
                    const eq = didYouMean.replace(/"/g, '&quot;').replace(/</g, '&lt;');
                    h += '<div class="srp-sh-header" style="padding-bottom: 2px;">';
                    h += '<span class="srp-sh-header-title"><i class="fa-solid fa-wand-magic-sparkles" style="color:#0f766e;"></i> Spelling Correction</span></div>';
                    h += '<div class="srp-sh-item" data-q="' + eq + '" style="background:#f0fdfa; border:1px solid #99f6e4; margin-bottom:6px;">';
                    h += '<div class="srp-sh-item-icon" style="color:#0f766e; background:#ccfbf1;"><i class="fa-solid fa-wand-magic-sparkles"></i></div>';
                    h += '<div class="srp-sh-item-text"><div class="srp-sh-item-query" style="color:#0f172a;">Did you mean: <strong style="color:#0f766e;">' + eq + '</strong>?</div></div>';
                    h += '<span class="srp-sugg-badge sugg-spell">Fix</span>';
                    h += '</div>';
                }

                // 2. Suggestions & Word completions
                if (suggestions && suggestions.length > 0) {
                    h += '<div class="srp-sh-header">';
                    h += '<span class="srp-sh-header-title"><i class="fa-solid fa-lightbulb" style="color:#0f766e;"></i> Word Completions & Terms</span></div>';

                    suggestions.forEach(item => {
                        const originalText = item.text || '';
                        const eq = originalText.replace(/"/g, '&quot;').replace(/</g, '&lt;');
                        let badgeHtml = '';
                        let iconHtml = '<i class="fa-solid fa-magnifying-glass"></i>';

                        if (item.type === 'legislation') {
                            badgeHtml = '<span class="srp-sugg-badge sugg-act"><i class="fa-solid fa-scale-balanced"></i> Law</span>';
                            iconHtml = '<i class="fa-solid fa-book-bookmark"></i>';
                        } else if (item.type === 'case_law') {
                            badgeHtml = '<span class="srp-sugg-badge sugg-case"><i class="fa-solid fa-gavel"></i> Case</span>';
                            iconHtml = '<i class="fa-solid fa-gavel"></i>';
                        } else if (item.is_correction || item.type === 'spelling_suggestion') {
                            badgeHtml = '<span class="srp-sugg-badge sugg-spell"><i class="fa-solid fa-wand-magic-sparkles"></i> Fix</span>';
                            iconHtml = '<i class="fa-solid fa-wand-magic-sparkles"></i>';
                        } else {
                            badgeHtml = '<span class="srp-sugg-badge sugg-term">Term</span>';
                        }

                        h += '<div class="srp-sh-item" data-q="' + eq + '">';
                        h += '<div class="srp-sh-item-icon">' + iconHtml + '</div>';
                        h += '<div class="srp-sh-item-text"><div class="srp-sh-item-query">' + highlightMatch(originalText, query) + '</div></div>';
                        h += badgeHtml;
                        h += '</div>';
                    });
                }

                srpHistoryEl.innerHTML = h;
                srpHistoryEl.classList.add('visible');

                // Item click → search
                srpHistoryEl.querySelectorAll('.srp-sh-item').forEach(el => {
                    el.addEventListener('click', () => {
                        const q = el.getAttribute('data-q');
                        if (q) {
                            srpSearchInput.value = q;
                            saveLocal(q);
                            srpHistoryEl.classList.remove('visible');
                            state.query = q;
                            state.page = 1;
                            state.subcategory = 'All';
                            state.year = 'All';
                            performSearch();
                        }
                    });
                });
            }

            srpSearchInput.addEventListener('focus', () => {
                if (!srpSearchInput.value.trim()) {
                    showIfReady();
                }
            });
            srpSearchInput.addEventListener('click', () => {
                if (!srpSearchInput.value.trim()) {
                    showIfReady();
                }
            });

            let autocompleteDebounceTimer;
            srpSearchInput.addEventListener('input', () => {
                clearTimeout(autocompleteDebounceTimer);
                const val = srpSearchInput.value.trim();

                if (val.length === 0) {
                    showIfReady();
                    return;
                }

                if (val.length >= 2) {
                    autocompleteDebounceTimer = setTimeout(() => {
                        fetch('/search-autocomplete?q=' + encodeURIComponent(val) + '&limit=6', {
                            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                        })
                        .then(r => r.json())
                        .then(d => {
                            if (d && (d.suggestions || d.did_you_mean) && srpSearchInput.value.trim() === val) {
                                renderAutocomplete(d.suggestions, d.did_you_mean, val);
                            }
                        })
                        .catch(() => {});
                    }, 180);
                } else {
                    srpHistoryEl.classList.remove('visible');
                }
            });

            document.addEventListener('click', (e) => {
                if (srpHistoryEl.classList.contains('visible')) {
                    if (!srpHistoryEl.contains(e.target) && e.target !== srpSearchInput) {
                        srpHistoryEl.classList.remove('visible');
                    }
                }
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    const mobNav = document.getElementById('mobileNav');
                    if (mobNav && mobNav.classList.contains('open')) mobNav.classList.remove('open');
                }
            });
        })();
    </script>

@include('partials._premium_guest_gate')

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
</body>
</html>