<!doctype html>
<html lang="en" style="background-color:#f8fafc;">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, shrink-to-fit=no">
    <meta name="description" content="Browse and search Ghana case laws including Supreme Court, Court of Appeal, and High Court judgements on Legals Forum.">
    <title>Ghana Case Laws - Legals Forum</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Bootstrap core CSS -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.css">

    <!-- Favicons -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('logo/favicon/apple-touch-icon.png') }}?v=gavel">
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo/favicon/favicon.svg') }}?v=gavel">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('logo/favicon/favicon-32x32.png') }}?v=gavel">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('logo/favicon/favicon-16x16.png') }}?v=gavel">
    
    <style>
        /* ============================================
           THEME & CSS VARIABLES
           ============================================ */
        :root {
            --bg-primary: #060a13;
            --bg-secondary: #0c1220;
            --bg-tertiary: #111827;
            --card-bg: rgba(17, 24, 39, 0.65);
            --card-bg-hover: rgba(25, 35, 55, 0.8);
            --border-color: rgba(255, 255, 255, 0.06);
            --border-hover: rgba(255, 255, 255, 0.12);
            --accent: #3b82f6;
            --accent-light: #60a5fa;
            --accent-glow: rgba(59, 130, 246, 0.25);
            --accent-gradient: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
            --gold: #0f766e;
            --gold-glow: rgba(15, 118, 110, 0.2);
            --text-primary: #f1f5f9;
            --text-secondary: #94a3b8;
            --text-muted: #64748b;
            --font: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }

        body {
            font-family: var(--font);
            background-color: var(--bg-primary);
            color: var(--text-primary);
            min-height: 100vh;
            padding-top: 90px; /* offset for fixed navbar */
            padding-bottom: 40px;
        }

        /* ============================================
           PREMIUM FIXED NAVIGATION BAR
           ============================================ */
        .nav-wrap {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            background: rgba(6, 10, 19, 0.88);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border-color);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .nav-inner {
            max-width: 1280px;
            margin: 0 auto;
            padding: 18px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            line-height: 1;
        }

        .nav-logo,
        .nav-logo:hover,
        .nav-logo:focus,
        .nav-logo:active,
        .nav-logo:visited {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none !important;
            transition: transform 0.3s ease;
        }

        .nav-logo:hover,
        .nav-logo:focus,
        .nav-logo:active {
            transform: scale(1.03);
            text-decoration: none !important;
        }

        .nav-logo *,
        .nav-logo-text {
            text-decoration: none !important;
        }

        .nav-logo img {
            height: 38px;
            width: auto;
            transition: transform 0.3s ease;
        }

        .nav-menu-links-premium {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .nav-link-dropdown {
            position: relative;
        }

        .nav-link-btn {
            font-size: 14px;
            font-weight: 500;
            color: var(--text-secondary);
            padding: 8px 14px;
            border-radius: 8px;
            background: transparent;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .nav-link-btn:hover {
            color: var(--text-primary);
            background: rgba(255, 255, 255, 0.05);
        }

        .nav-link-btn i {
            font-size: 10px;
            color: var(--text-muted);
        }

        .nav-logo-text {
            display: inline-block;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 0.5px;
            background: linear-gradient(to right, #3b82f6, #60a5fa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-family: 'Inter', sans-serif;
            margin: 0;
            line-height: 1.3;
        }

        .nav-dropdown-menu {
            position: absolute;
            top: calc(100% + 8px);
            left: 0;
            min-width: 220px;
            background: rgba(17, 24, 39, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 8px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
            z-index: 100;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
        }

        .nav-link-dropdown:hover .nav-dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .nav-dropdown-menu a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 14px;
            color: var(--text-secondary);
            transition: all 0.2s ease;
            text-align: left;
            text-decoration: none !important;
        }

        .nav-dropdown-menu a:hover {
            color: var(--text-primary);
            background: rgba(255, 255, 255, 0.06);
        }

        .nav-dropdown-divider {
            height: 1px;
            background: var(--border-color);
            margin: 6px 0;
        }

        .nav-auth {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn-login {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-primary);
            padding: 8px 18px;
            border-radius: 8px;
            border: 1px solid var(--border-hover);
            background: transparent;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none !important;
        }

        .btn-login:hover {
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(255, 255, 255, 0.2);
            color: var(--text-primary);
        }

        .btn-signup {
            font-size: 13px;
            font-weight: 600;
            color: #fff;
            padding: 8px 18px;
            border-radius: 8px;
            border: none;
            background: var(--accent-gradient);
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px var(--accent-glow);
            text-decoration: none !important;
        }

        .btn-signup:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px var(--accent-glow);
            color: #fff;
        }

        /* User dropdown */
        .nav-user-dropdown {
            position: relative;
        }

        .nav-user-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border-radius: 8px;
            border: 1px solid var(--border-color);
            background: var(--card-bg);
            color: var(--text-primary);
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .nav-user-btn:hover {
            background: var(--card-bg-hover);
            border-color: var(--border-hover);
        }

        .nav-user-dropdown.active .nav-dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .nav-dropdown-menu a.logout-link {
            color: #f43f5e;
        }

        .nav-dropdown-menu a.logout-link:hover {
            background: rgba(244, 63, 94, 0.1);
        }

        /* ============================================
           WORKSPACE COMPONENTS & CARDS
           ============================================ */
        .premium-card {
            background: var(--bg-secondary) !important;
            border: 1px solid var(--border-color) !important;
            border-radius: 16px !important;
            padding: 24px !important;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5) !important;
            margin-bottom: 24px;
        }

        .premium-sidebar-card {
            background: var(--bg-secondary) !important;
            border: 1px solid var(--border-color) !important;
            border-radius: 16px !important;
            padding: 20px !important;
            box-shadow: 0 8px 24px rgba(0,0,0,0.5) !important;
            margin-bottom: 24px;
        }

        /* Premium Tabs Scroller */
        .nav-underline-premium {
            display: flex;
            gap: 6px;
            overflow-x: auto;
            padding: 8px;
            background: rgba(148, 163, 184, 0.08) !important;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(148, 163, 184, 0.25) !important;
            border-radius: 12px;
            margin-bottom: 24px;
            flex-wrap: nowrap !important;
            position: relative !important;
            top: auto !important;
            z-index: auto !important;
            scrollbar-width: none !important;
            -ms-overflow-style: none !important;
        }

        .nav-underline-premium::-webkit-scrollbar {
            display: none !important;
            width: 0 !important;
            height: 0 !important;
        }

        .nav-link-premium {
            font-size: 13px !important;
            font-weight: 600 !important;
            color: var(--text-secondary) !important;
            background: transparent !important;
            border: 1px solid transparent !important;
            padding: 8px 16px !important;
            border-radius: 8px !important;
            transition: all 0.2s ease !important;
            white-space: nowrap !important;
            text-decoration: none !important;
            display: inline-flex !important;
            align-items: center;
        }

        .nav-link-premium:hover {
            color: var(--text-primary) !important;
            background: rgba(255, 255, 255, 0.05) !important;
            border-color: var(--border-color) !important;
        }

        .nav-link-premium.active {
            color: #fff !important;
            background: var(--accent-gradient) !important;
            border-color: var(--accent) !important;
            box-shadow: 0 4px 12px var(--accent-glow) !important;
        }

        /* Loading spinner overlay */
        .table-loading-overlay {
            position: absolute; top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(6,10,19,0.7); display: flex; align-items: center;
            justify-content: center; z-index: 10; border-radius: 16px;
            backdrop-filter: blur(4px); opacity: 0; visibility: hidden;
            transition: all 0.2s ease;
        }
        .table-loading-overlay.show { opacity: 1; visibility: visible; }
        .spinner-dot {
            width: 10px; height: 10px; border-radius: 50%; margin: 0 4px;
            animation: dotPulse 1.2s ease-in-out infinite;
        }
        .spinner-dot:nth-child(1) { background: var(--accent); animation-delay: 0s; }
        .spinner-dot:nth-child(2) { background: #8b5cf6; animation-delay: 0.15s; }
        .spinner-dot:nth-child(3) { background: var(--accent-light); animation-delay: 0.3s; }
        @keyframes dotPulse {
            0%, 80%, 100% { transform: scale(0.6); opacity: 0.4; }
            40% { transform: scale(1); opacity: 1; }
        }

        /* ============================================
           PREMIUM DATATABLE OVERRIDES
           ============================================ */
        #datatable {
            background-color: #0c1220 !important;
            color: var(--text-secondary) !important;
            border-collapse: collapse !important;
        }

        #datatable th {
            background-color: #0c1220 !important;
            border-bottom: 2px solid var(--border-color) !important;
            color: var(--text-primary) !important;
            font-weight: 700 !important;
            font-size: 12px !important;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 14px 16px !important;
        }

        #datatable td {
            background-color: #0c1220 !important;
            border-bottom: 1px solid var(--border-color) !important;
            color: rgba(255, 255, 255, 0.8) !important;
            font-size: 14px !important;
            padding: 14px 16px !important;
        }

        /* Force Datatables hover highlight backgrounds to be subtle and dark */
        #datatable tbody tr:hover,
        #datatable tbody tr:hover td,
        table.dataTable.hover tbody tr:hover,
        table.dataTable.display tbody tr:hover,
        .table-hover tbody tr:hover,
        .table-hover tbody tr:hover td {
            background-color: rgba(255, 255, 255, 0.05) !important;
            background: rgba(255, 255, 255, 0.05) !important;
            color: #fff !important;
        }

        #datatable td a {
            color: var(--accent-light) !important;
            font-weight: 600 !important;
            text-decoration: none !important;
        }

        #datatable td a:hover {
            color: var(--gold) !important;
            text-decoration: underline !important;
        }

        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter,
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_paginate {
            color: var(--text-secondary) !important;
            font-size: 13px !important;
            margin-bottom: 15px;
        }

        .dataTables_wrapper .dataTables_filter input {
            background: rgba(17, 24, 39, 0.7) !important;
            border: 1px solid var(--border-color) !important;
            border-radius: 8px !important;
            color: var(--text-primary) !important;
            padding: 6px 12px !important;
            font-size: 13px !important;
            outline: none !important;
            margin-left: 8px;
        }

        .dataTables_wrapper .dataTables_length select {
            background: rgba(17, 24, 39, 0.7) !important;
            border: 1px solid var(--border-color) !important;
            border-radius: 8px !important;
            color: var(--text-primary) !important;
            padding: 4px 8px !important;
            outline: none !important;
            margin: 0 4px;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            color: var(--text-secondary) !important;
            border-radius: 6px !important;
            border: 1px solid var(--border-color) !important;
            padding: 4px 10px !important;
            margin: 0 2px !important;
            cursor: pointer !important;
            background: transparent !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: rgba(255, 255, 255, 0.05) !important;
            color: #fff !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            background: var(--accent-gradient) !important;
            color: #fff !important;
            border: 1px solid var(--accent) !important;
            box-shadow: 0 4px 12px var(--accent-glow) !important;
        }

        /* Scrollbars styling */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: var(--bg-primary);
        }
        ::-webkit-scrollbar-thumb {
            background: var(--border-color);
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: var(--border-hover);
        }

        /* Mobile hamburger (Homepage standard) */
        .nav-mobile-toggle {
            display: none;
            background: none;
            border: none;
            color: var(--text-primary);
            font-size: 22px;
            cursor: pointer;
            padding: 8px;
        }

        /* Full screen mobile nav panel (Homepage standard) */
        .mobile-nav-panel {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(6, 10, 19, 0.98);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            z-index: 999999;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 16px;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.4s cubic-bezier(0.4, 0, 0.2, 1), visibility 0.4s;
        }

        .mobile-nav-panel.open {
            opacity: 1;
            visibility: visible;
        }

        .mobile-nav-panel a {
            font-size: 22px;
            font-weight: 600;
            color: var(--text-secondary);
            padding: 12px 24px;
            border-radius: 12px;
            line-height: 1.5;
            transform: translateY(24px);
            opacity: 0;
            transition: all 0.3s ease, transform 0.5s cubic-bezier(0.34, 1.56, 0.64, 1), opacity 0.5s ease;
            text-decoration: none !important;
        }

        .mobile-nav-panel.open a {
            transform: translateY(0);
            opacity: 1;
        }

        .mobile-nav-panel.open a:nth-of-type(1) { transition-delay: 0.05s; }
        .mobile-nav-panel.open a:nth-of-type(2) { transition-delay: 0.1s; }
        .mobile-nav-panel.open a:nth-of-type(3) { transition-delay: 0.15s; }
        .mobile-nav-panel.open a:nth-of-type(4) { transition-delay: 0.2s; }
        .mobile-nav-panel.open a:nth-of-type(5) { transition-delay: 0.25s; }
        .mobile-nav-panel.open a:nth-of-type(6) { transition-delay: 0.3s; }
        .mobile-nav-panel.open a:nth-of-type(7) { transition-delay: 0.35s; }
        .mobile-nav-panel.open a:nth-of-type(8) { transition-delay: 0.4s; }
        .mobile-nav-panel.open a:nth-of-type(9) { transition-delay: 0.45s; }
        .mobile-nav-panel.open a:nth-of-type(10) { transition-delay: 0.5s; }

        .mobile-nav-panel a:hover {
            color: var(--text-primary);
            background: rgba(255, 255, 255, 0.05);
            transform: translateY(-2px) scale(1.05);
        }

        .mobile-nav-close {
            position: absolute !important;
            top: 24px !important;
            right: 24px !important;
            background: none !important;
            border: none !important;
            padding: 0 !important;
            margin: 0 !important;
            line-height: 1 !important;
            color: var(--text-primary) !important;
            font-size: 28px !important;
            cursor: pointer !important;
            opacity: 0;
            transform: rotate(-90deg) scale(0.5);
            transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1) 0.25s;
            box-shadow: none !important;
            outline: none !important;
            width: 28px !important;
            height: 28px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            z-index: 1000000 !important;
        }

        .mobile-nav-panel.open .mobile-nav-close {
            opacity: 1 !important;
            transform: rotate(0) scale(1) !important;
        }
        @media (max-width: 991px) {
            .nav-inner { padding: 14px 20px !important; }
            .nav-menu-links-premium { display: none !important; }
            .nav-mobile-toggle { display: block !important; }
            .nav-auth { display: none !important; }
            .nav-underline-premium { position: relative !important; top: auto !important; }
        }

        @media (max-width: 768px) {
            .nav-logo i {
                font-size: 18px !important;
            }
            .nav-logo-text {
                font-size: 18px !important;
                letter-spacing: 0.2px !important;
            }
        }
    </style>
    @include('partials._nav_master_styles')
    @include('partials._nav_subdropdown_styles')
    @include('partials._legislation_directory_theme')
    <style id="lf-case-laws-mobile-cards">
        @media (max-width: 767px) {
            html body .premium-card .table-responsive {
                overflow-x: visible !important;
            }
            html body .premium-card table#datatable,
            html body .premium-card table#datatable.dataTable {
                display: block !important;
                width: 100% !important;
                border: none !important;
                background: transparent !important;
                background-color: transparent !important;
                overflow: visible !important;
            }
            html body .premium-card table#datatable thead {
                display: none !important;
            }
            html body .premium-card table#datatable tbody {
                display: flex !important;
                flex-direction: column !important;
                gap: 10px !important;
                width: 100% !important;
            }
            html body .premium-card table#datatable tbody tr,
            html body .premium-card table#datatable tbody tr.odd,
            html body .premium-card table#datatable tbody tr.even {
                display: grid !important;
                grid-template-columns: minmax(0, 1fr) auto !important;
                row-gap: 10px !important;
                column-gap: 10px !important;
                align-items: center !important;
                width: 100% !important;
                padding: 14px 14px 12px !important;
                background: #ffffff !important;
                background-color: #ffffff !important;
                border: 1px solid #e2e8f0 !important;
                border-left: 3.5px solid #0f766e !important;
                border-radius: 12px !important;
                box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04) !important;
            }
            html body .premium-card table#datatable tbody tr:hover,
            html body .premium-card table#datatable.table-hover tbody tr:hover {
                background: #f0fdfa !important;
                background-color: #f0fdfa !important;
                border-color: #99f6e4 !important;
                border-left-color: #0f766e !important;
            }
            html body .premium-card table#datatable tbody tr td,
            html body .premium-card table#datatable tbody tr:hover td,
            html body .premium-card table#datatable tbody tr.odd td,
            html body .premium-card table#datatable tbody tr.even td {
                display: block !important;
                border: none !important;
                padding: 0 !important;
                background: transparent !important;
                background-color: transparent !important;
            }
            /* Row 1: Full-width Case Law Title */
            html body .premium-card table#datatable tbody tr td:nth-child(1):not(.dataTables_empty),
            html body .premium-card table#datatable tbody tr:hover td:nth-child(1):not(.dataTables_empty) {
                grid-column: 1 / -1 !important;
                padding-bottom: 10px !important;
                border-bottom: 1px solid #f1f5f9 !important;
                white-space: normal !important;
                word-break: break-word !important;
                overflow-wrap: break-word !important;
            }
            html body .premium-card table#datatable tbody tr td:nth-child(1) a {
                display: block !important;
                font-size: 13.5px !important;
                font-weight: 700 !important;
                line-height: 1.48 !important;
                color: #0f766e !important;
                text-decoration: none !important;
            }
            /* Row 2 Left: Ref No. with inline badge label */
            html body .premium-card table#datatable tbody tr td:nth-child(2):not(.dataTables_empty) {
                grid-column: 1 !important;
                display: flex !important;
                align-items: center !important;
                flex-wrap: wrap !important;
                gap: 6px !important;
                font-size: 12px !important;
                font-weight: 600 !important;
                color: #475569 !important;
                white-space: normal !important;
                word-break: break-word !important;
                text-align: left !important;
            }
            html body .premium-card table#datatable tbody tr td:nth-child(2):not(.dataTables_empty)::before {
                content: "Ref No:";
                font-size: 10px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.04em;
                color: #64748b;
                background: #f1f5f9;
                border: 1px solid #e2e8f0;
                border-radius: 5px;
                padding: 2px 6px;
                flex-shrink: 0;
            }
            html body .premium-card table#datatable tbody tr td:nth-child(2):empty::after {
                content: "—";
                color: #94a3b8;
            }
            /* Row 2 Right: Year pill badge */
            html body .premium-card table#datatable tbody tr td:nth-child(3):not(.dataTables_empty),
            html body .premium-card table#datatable tbody tr:hover td:nth-child(3):not(.dataTables_empty) {
                grid-column: 2 !important;
                justify-self: end !important;
                display: inline-flex !important;
                align-items: center !important;
                justify-content: center !important;
                padding: 3px 10px !important;
                border-radius: 999px !important;
                background: #f0fdfa !important;
                background-color: #f0fdfa !important;
                border: 1px solid #ccfbf1 !important;
                color: #0f766e !important;
                font-size: 11.5px !important;
                font-weight: 700 !important;
                white-space: nowrap !important;
                text-align: center !important;
            }
            /* Empty search results row */
            html body .premium-card table#datatable tbody tr td.dataTables_empty {
                grid-column: 1 / -1 !important;
                text-align: center !important;
                padding: 20px 12px !important;
                color: #64748b !important;
                font-size: 13px !important;
            }

            /* Dark Theme Parity for Mobile Case Cards */
            html[data-theme="dark"] body .premium-card table#datatable tbody tr,
            html[data-theme="dark"] body .premium-card table#datatable tbody tr.odd,
            html[data-theme="dark"] body .premium-card table#datatable tbody tr.even {
                background: #131926 !important;
                background-color: #131926 !important;
                border-color: #232b3e !important;
                border-left-color: #14b8a6 !important;
                box-shadow: 0 4px 14px rgba(0, 0, 0, 0.35) !important;
            }
            html[data-theme="dark"] body .premium-card table#datatable tbody tr:hover,
            html[data-theme="dark"] body .premium-card table#datatable.table-hover tbody tr:hover {
                background: #1a2234 !important;
                background-color: #1a2234 !important;
                border-color: #2b364f !important;
                border-left-color: #14b8a6 !important;
            }
            html[data-theme="dark"] body .premium-card table#datatable tbody tr td:nth-child(1):not(.dataTables_empty) {
                border-bottom-color: #1f293d !important;
            }
            html[data-theme="dark"] body .premium-card table#datatable tbody tr td:nth-child(1) a {
                color: #2dd4bf !important;
            }
            html[data-theme="dark"] body .premium-card table#datatable tbody tr td:nth-child(2):not(.dataTables_empty) {
                color: #cbd5e1 !important;
            }
            html[data-theme="dark"] body .premium-card table#datatable tbody tr td:nth-child(2):not(.dataTables_empty)::before {
                background: #1a2234;
                border-color: #2b364f;
                color: #94a3b8;
            }
            html[data-theme="dark"] body .premium-card table#datatable tbody tr td:nth-child(3):not(.dataTables_empty),
            html[data-theme="dark"] body .premium-card table#datatable tbody tr:hover td:nth-child(3):not(.dataTables_empty) {
                background: rgba(20, 184, 166, 0.14) !important;
                background-color: rgba(20, 184, 166, 0.14) !important;
                border-color: rgba(20, 184, 166, 0.35) !important;
                color: #2dd4bf !important;
            }
        }
    </style>
</head>
  <body class="has-scrollable-wrapper">
      
    <!-- ====== PREMIUM NAVIGATION (Homepage Standard) ====== -->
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
                    <a href="/pricing" class="btn-login">Pricing</a>
                    <a href="/" class="btn-login">Why Choose Us</a>
                    @if(request()->cookie('guest_access'))
                        <a href="javascript:void(0)" onclick="openLoginModal()" class="btn-signup" style="background: rgba(255,255,255,0.08); box-shadow: none; cursor: pointer;">
                            <i class="fa-solid fa-user-secret" style="margin-right: 4px;"></i> Guest User
                        </a>
                    @else
                        <a href="/get-started" class="btn-signup">Sign Up</a>
                    @endif
                @else
                    <div class="nav-user-dropdown" id="userDropdown">
                        <button class="nav-user-btn" onclick="document.getElementById('userDropdown').classList.toggle('active')">
                            <i class="fa-solid fa-circle-user"></i>
                            {{ Auth::user()->name }}
                            <i class="fa-solid fa-chevron-down" style="font-size: 10px; margin-left: 2px;"></i>
                        </button>
                        <div class="nav-dropdown-menu dropdown-menu-right" style="right: 0; left: auto;">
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

            <div class="mobile-nav-right">@include('partials._mobile_user_icon')<button class="nav-mobile-toggle" onclick="document.getElementById('mobileNav').classList.add('open')" title="Toggle Menu">
                <i class="fa-solid fa-bars"></i>
            </button></div>
        </div>
    </nav>

    <!-- Mobile Nav Panel -->
    <div class="mobile-nav-panel" id="mobileNav">
        <button class="mobile-nav-close" onclick="document.getElementById('mobileNav').classList.remove('open')">
            <i class="fa-solid fa-xmark"></i>
        </button>
        @include('partials._nav_mobile_menu')
        <div style="height: 16px;"></div>
        @guest
            <a href="/pricing">Pricing</a>
            <a href="/">Why Choose Us</a>
            @if(request()->cookie('guest_access'))
                <a href="javascript:void(0)" onclick="openLoginModal(); document.getElementById('mobileNav').classList.remove('open');" style="color: var(--text-secondary); cursor: pointer;"><i class="fa-solid fa-user-secret"></i> Guest User</a>
            @else
                <a href="/get-started" style="color: var(--accent-light);">Sign Up</a>
            @endif
        @else
            <a href="/home">Dashboard</a>
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" style="color: #f43f5e;">Sign Out</a>
        @endguest
    </div>

    <!-- ====== MAIN SCROLLABLE WRAPPER ====== -->
    <div class="main-wrapper-scrollable">
        <!-- ====== MAIN PORTAL AREA ====== -->
        <div class="container-fluid px-md-5 mt-4">
        
        <div class="row">
            
            <!-- Left Main Column -->
            <div class="col-md-9">

                @php
                    $currentGroup = $groupName ?? (request()->route('name') ?? '');
                    if (strtolower($currentGroup) === 'supreme-court') {
                        $pageTitle = 'Supreme Court';
                        $pageSubtitle = 'Browse and search Ghana Supreme Court case laws and judgements.';
                    } elseif (strtolower($currentGroup) === 'court-of-appeal') {
                        $pageTitle = 'Court of Appeal';
                        $pageSubtitle = 'Browse and search Ghana Court of Appeal case laws and judgements.';
                    } elseif (strtolower($currentGroup) === 'high-court') {
                        $pageTitle = 'High Court';
                        $pageSubtitle = 'Browse and search Ghana High Court case laws and judgements.';
                    } else {
                        $pageTitle = 'Ghana Case Laws';
                        $pageSubtitle = 'Browse and search Ghana case laws including Supreme Court, Court of Appeal, and High Court judgements.';
                    }
                @endphp

                <!-- Header Text Block -->
                <div class="mb-4">
                    <h1 class="page-title" style="font-size: 2.2rem; font-weight: 800; font-family: 'Outfit', sans-serif; letter-spacing: -0.5px; background: linear-gradient(135deg, #fff 0%, #94a3b8 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">{{ $pageTitle }}</h1>
                    <p class="page-subtitle" style="font-size: 15px; color: var(--text-secondary); line-height: 1.6;">{{ $pageSubtitle }}</p>
                </div>

                <!-- Premium Court Category Tabs -->
                <div class="nav-underline-premium">
                    <a class="nav-link-premium {{ empty($currentGroup) || strtolower($currentGroup) === 'ghana' ? 'active' : '' }}" href="/judgement/Ghana">
                        <i class="fa-solid fa-gavel mr-2"></i> Case Laws
                    </a>
                    <a class="nav-link-premium {{ strtolower($currentGroup) === 'supreme-court' ? 'active' : '' }}" href="/judgement/1/Supreme-Court">
                        <i class="fa-solid fa-landmark mr-2"></i> Supreme Court
                    </a>
                    <a class="nav-link-premium {{ strtolower($currentGroup) === 'court-of-appeal' ? 'active' : '' }}" href="/judgement/3/Court-of-Appeal">
                        <i class="fa-solid fa-scale-balanced mr-2"></i> Court of Appeal
                    </a>
                    <a class="nav-link-premium {{ strtolower($currentGroup) === 'high-court' ? 'active' : '' }}" href="/judgement/2/High-Court">
                        <i class="fa-solid fa-building-columns mr-2"></i> High Court
                    </a>
                </div>

                <!-- Premium Table Card -->
                <div class="premium-card" style="position: relative;">
                    <!-- Loading overlay -->
                    <div class="table-loading-overlay" id="tableLoader">
                        <div style="display: flex; align-items: center;">
                            <div class="spinner-dot"></div>
                            <div class="spinner-dot"></div>
                            <div class="spinner-dot"></div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover" id="datatable" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>Case Laws Title</th>
                                    <th>Ref No.</th>
                                    <th>Year</th>
                                </tr>
                            </thead>
                            <tbody>
                              @foreach($ghlawjudgments as $ghlawjudgment)
                                <tr>
                                    <td>
                                        <a href="/judgement/Ghana/{{ $ghlawjudgment->gh_law_judgment_group_name }}/{{ $ghlawjudgment->id}}">{{ $ghlawjudgment->case_title }}</a>
                                    </td>
                                    <td>{{ $ghlawjudgment->reference_number }}</td>
                                    <td>{{ $ghlawjudgment->year }}</td>
                                </tr>
                              @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Right Sidebar Column -->
            <div class="col-md-3">
                @include('ads.small_ads_image_main_page')
                <div style="margin-bottom: 20px;">
                    @include('ads.adsense_vertical')
                </div>
            </div>

        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js" integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js" integrity="sha384-B4gt1jrGC7Jh4AgTPSdUtOBvfO8shuf57BaghqFfPlYxofvL8/KUEfYiJOMMV+rV" crossorigin="anonymous"></script>
    <script src="{{ asset('js/offcanvas.js') }}"></script>
    
    <!-- DataTables JS -->
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.js"></script>
    
    <script>
        $(document).ready(function(){
            // Initialize DataTable with premium settings
            var table = $('#datatable').DataTable({
                "pageLength": 5,
                "lengthMenu": [[5, 10, 25, 50, -1], [5, 10, 25, 50, "All"]],
                "ordering": true,
                "responsive": true,
                "order": [[2, "desc"]]
            });

            // Intercept tab clicks for AJAX content switching (no page refresh)
            $('.nav-underline-premium').on('click', 'a.nav-link-premium', function(e) {
                e.preventDefault();
                var $link = $(this);
                var href = $link.attr('href');

                // Don't reload if already active
                if ($link.hasClass('active')) return;

                // Determine court type from href
                var court = 'all';
                if (href.indexOf('/1/Supreme-Court') !== -1) court = 'Supreme-Court';
                else if (href.indexOf('/3/Court-of-Appeal') !== -1) court = 'Court-of-Appeal';
                else if (href.indexOf('/2/High-Court') !== -1) court = 'High-Court';

                // Update active tab state
                $('.nav-underline-premium a.nav-link-premium').removeClass('active');
                $link.addClass('active');

                // Show loading spinner
                $('#tableLoader').addClass('show');

                // Update page title & subtitle
                var headerMap = {
                    'all': {
                        h1: 'Ghana Case Laws',
                        p: 'Browse and search Ghana case laws including Supreme Court, Court of Appeal, and High Court judgements.'
                    },
                    'Supreme-Court': {
                        h1: 'Supreme Court',
                        p: 'Browse and search Ghana Supreme Court case laws and judgements.'
                    },
                    'Court-of-Appeal': {
                        h1: 'Court of Appeal',
                        p: 'Browse and search Ghana Court of Appeal case laws and judgements.'
                    },
                    'High-Court': {
                        h1: 'High Court',
                        p: 'Browse and search Ghana High Court case laws and judgements.'
                    }
                };

                if (headerMap[court]) {
                    $('h1.page-title').text(headerMap[court].h1);
                    $('p.page-subtitle').text(headerMap[court].p);
                    document.title = headerMap[court].h1 + ' - Legals Forum';
                }

                if (window.history && window.history.pushState) {
                    window.history.pushState(null, '', href);
                }

                // Fetch data via AJAX
                $.ajax({
                    url: '/judgement/ajax-data',
                    data: { court: court },
                    dataType: 'json',
                    success: function(response) {
                        // Clear existing data and add new rows
                        table.clear();
                        if (response.data && response.data.length > 0) {
                            response.data.forEach(function(item) {
                                table.row.add([
                                    '<a href="' + item.url + '">' + item.case_title + '</a>',
                                    item.reference_number,
                                    item.year
                                ]);
                            });
                        }
                        table.draw();

                        // Update browser URL without reload
                        history.pushState({ court: court }, '', href);

                        // Hide loading spinner
                        $('#tableLoader').removeClass('show');
                    },
                    error: function() {
                        $('#tableLoader').removeClass('show');
                        alert('Failed to load case law data. Please try again.');
                    }
                });
            });

            // Handle browser back/forward buttons
            window.addEventListener('popstate', function(e) {
                var path = window.location.pathname;
                var link = $('.nav-underline-premium a.nav-link-premium[href="' + path + '"]');
                if (link.length) {
                    link.trigger('click');
                }
            });

            // Close user dropdown on click outside
            document.addEventListener('click', (e) => {
                const dropdown = document.getElementById('userDropdown');
                if (dropdown && !dropdown.contains(e.target)) {
                    dropdown.classList.remove('active');
                }
            });

            // Close mobile menu on click outside
            document.addEventListener('click', (e) => {
                const menu = document.querySelector('.nav-menu-links-premium');
                const btn = document.querySelector('.mobile-menu-btn');
                if (menu && btn && !menu.contains(e.target) && !btn.contains(e.target)) {
                    menu.classList.remove('show');
                }
            });
        });
    </script>

    </div>
    <!-- End Main Scrollable Wrapper -->

    <!-- Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-174662621-1"></script>
    <script>
       window.dataLayer = window.dataLayer || [];
       function gtag(){dataLayer.push(arguments);}
       gtag('js', new Date());
       gtag('config', 'UA-174662621-1');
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
    @include('partials._premium_guest_gate')
  </body>
</html>