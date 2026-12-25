<!doctype html>
<html lang="en" style="background-color:#f8fafc;">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1.0, user-scalable=no, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ ucwords(strtolower($allGhanaLaw['case_title'])) }} - Legals Forum</title>

    <!-- Google Fonts & Stylesheets -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

    <style>
        :root {
            --bg-primary: #070a13;
            --bg-secondary: #0f172a;
            --card-bg: rgba(17, 24, 39, 0.55);
            --border-color: rgba(255, 255, 255, 0.08);
            --text-primary: #f1f5f9;
            --text-secondary: #94a3b8;
            --text-muted: #64748b;
            --accent: #2563eb;
            --accent-light: #60a5fa;
            --accent-glow: rgba(37, 99, 235, 0.15);
            --accent-gradient: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            --gold: #0f766e;
            --gold-light: #10b981;
        }

        /* Search Highlighting */
        mark.search-highlight {
            background: rgba(234, 179, 8, 0.35) !important;
            color: #fff !important;
            border-radius: 4px !important;
            padding: 2px 4px !important;
            transition: all 0.2s ease !important;
        }

        mark.search-highlight.active-highlight {
            background: #eab308 !important;
            color: #0b0f17 !important;
            box-shadow: 0 0 10px rgba(234, 179, 8, 0.6) !important;
        }

        .sidebar-sticky-wrap {
            position: sticky;
            top: 20px;
            z-index: 10;
        }

        #word-search-card {
            border: 1px solid var(--border-color);
            background: var(--card-bg);
            border-radius: 16px;
            top: 0px !important;
        }

        .floating-word-finder-wrap .premium-card {
            padding: 12px 16px !important;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: radial-gradient(circle at 50% 0%, var(--bg-secondary) 0%, var(--bg-primary) 100%);
            color: var(--text-primary);
            min-height: 100vh;
            overflow-x: hidden;
        }

        body.has-scrollable-wrapper {
            height: 100vh !important;
            min-height: 100vh !important;
            overflow: hidden !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .main-wrapper-scrollable {
            position: fixed !important;
            top: 70px !important;
            left: 0 !important;
            width: 100% !important;
            height: calc(100vh - 70px) !important;
            overflow-y: auto !important;
            overflow-x: hidden !important;
        }

        /* ====== PREMIUM NAVIGATION ====== */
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
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .nav-link-btn:hover {
            color: var(--text-primary);
            background: rgba(255, 255, 255, 0.05);
        }

        .nav-link-dropdown:hover .nav-dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .nav-dropdown-menu {
            position: absolute;
            top: 100%;
            left: 0;
            min-width: 220px;
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 8px;
            margin-top: 8px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.4);
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            z-index: 100;
        }

        .nav-dropdown-menu a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            font-size: 13.5px;
            color: var(--text-secondary);
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.15s ease;
        }

        .nav-dropdown-menu a:hover {
            color: var(--text-primary);
            background: rgba(255, 255, 255, 0.06);
        }

        .nav-auth {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn-login {
            font-size: 13.5px;
            font-weight: 600;
            color: var(--text-primary);
            text-decoration: none !important;
            padding: 8px 16px;
            border: none;
            background: transparent;
            transition: color 0.2s;
        }

        .btn-login:hover {
            color: var(--accent-light);
        }

        .btn-signup {
            font-size: 13.5px;
            font-weight: 600;
            color: #fff !important;
            background: var(--accent-gradient);
            padding: 8px 18px;
            border-radius: 8px;
            text-decoration: none !important;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
            transition: all 0.2s ease;
        }

        .btn-signup:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.35);
        }

        .nav-user-dropdown {
            position: relative;
        }

        .nav-user-btn {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border-color);
            color: var(--text-primary);
            border-radius: 20px;
            padding: 6px 14px;
            font-size: 13.5px;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
        }

        .nav-user-dropdown.active .nav-dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .nav-dropdown-divider {
            height: 1px;
            background: var(--border-color);
            margin: 6px 0;
        }

        /* Premium Continent Scroller */
        .nav-underline-premium {
            display: flex;
            gap: 6px;
            overflow-x: auto;
            padding: 8px;
            background: rgba(7, 10, 19, 0.98) !important;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(148, 163, 184, 0.25) !important;
            border-radius: 12px;
            margin-bottom: 0;
            margin-top: 0;
            flex-wrap: nowrap !important;
            position: sticky;
            top: 0;
            z-index: 100;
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
            display: inline-flex;
            align-items: center;
            text-decoration: none !important;
            white-space: nowrap !important;
        }

        .nav-link-premium:hover {
            color: var(--text-primary) !important;
            background: rgba(255, 255, 255, 0.04) !important;
        }

        .nav-link-premium.active {
            color: #fff !important;
            background: rgba(59, 130, 246, 0.18) !important;
            border-color: rgba(59, 130, 246, 0.35) !important;
        }

        /* ====== MAIN CONTENT & LAYOUT ====== */
        .main-container {
            max-width: 1400px;
            margin: 24px auto 80px;
            padding: 0 24px;
        }

        .premium-card {
            background: var(--card-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 32px;
            margin-bottom: 24px;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.2);
        }

        .premium-card.p-0 img.card-img-top,
        .premium-card.p-0 img {
            width: 100%;
            height: auto;
            display: block;
            border-radius: 16px;
        }

        .premium-card .card {
            background: transparent !important;
            border: none !important;
            margin-bottom: 0 !important;
        }

        .card-header-styled {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 16px;
            margin-bottom: 20px;
        }

        .card-header-styled h5 {
            font-size: 16px;
            font-weight: 700;
            color: var(--text-primary);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* ============================================
           MODAL & TABLE CUSTOMIZATION
           ============================================ */
        .modal {
            z-index: 100050 !important;
        }
        .modal-backdrop {
            z-index: 100040 !important;
        }
        .modal-content {
            background: #0f172a !important; /* Premium dark background */
            border: 1px solid var(--border-color) !important;
            color: var(--text-primary) !important;
            border-radius: 16px !important;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.6) !important;
        }

        .modal-header {
            border-bottom: 1px solid var(--border-color) !important;
            padding: 20px 24px !important;
        }

        .modal-title {
            font-size: 18px !important;
            font-weight: 700 !important;
            color: var(--text-primary) !important;
        }

        .modal-body {
            padding: 24px !important;
            background: #0b0f17 !important; /* Slightly darker inner body */
        }

        /* Customize the datatable inside modal */
        #viewCases table.table {
            background: transparent !important;
            color: var(--text-primary) !important;
            margin-bottom: 0 !important;
        }

        #viewCases table.table th {
            color: var(--gold) !important;
            font-size: 11px !important;
            text-transform: uppercase !important;
            letter-spacing: 0.5px !important;
            font-weight: 700 !important;
            border-bottom: 1px solid var(--border-color) !important;
            padding: 12px 16px !important;
        }

        #viewCases table.table td {
            padding: 12px 16px !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.03) !important;
            color: var(--text-secondary) !important;
            vertical-align: middle !important;
        }

        #viewCases table.table tr:hover td {
            color: var(--text-primary) !important;
            background: rgba(255, 255, 255, 0.02) !important;
        }

        #viewCases table.table td a {
            color: #60a5fa !important;
            text-decoration: none !important;
            font-weight: 600 !important;
            transition: all 0.2s ease !important;
        }

        #viewCases table.table td a:hover {
            color: #3b82f6 !important;
            text-decoration: underline !important;
        }

        /* DataTables controls inside modal */
        #viewCases .dataTables_wrapper {
            color: var(--text-secondary) !important;
        }

        #viewCases .dataTables_length select,
        #viewCases .dataTables_filter input {
            background: rgba(255, 255, 255, 0.05) !important;
            border: 1px solid var(--border-color) !important;
            color: var(--text-primary) !important;
            border-radius: 8px !important;
            padding: 6px 12px !important;
            outline: none !important;
        }

        #viewCases .dataTables_info {
            color: var(--text-muted) !important;
            font-size: 13px !important;
            padding-top: 16px !important;
        }

        #viewCases .dataTables_paginate {
            padding-top: 16px !important;
        }

        #viewCases .dataTables_paginate .paginate_button {
            color: var(--text-secondary) !important;
            background: rgba(255, 255, 255, 0.03) !important;
            border: 1px solid var(--border-color) !important;
            border-radius: 8px !important;
            padding: 6px 12px !important;
            margin: 0 2px !important;
            transition: all 0.2s ease !important;
        }

        #viewCases .dataTables_paginate .paginate_button:hover {
            color: var(--text-primary) !important;
            background: rgba(255, 255, 255, 0.08) !important;
            border-color: rgba(255, 255, 255, 0.15) !important;
        }

        #viewCases .dataTables_paginate .paginate_button.current,
        #viewCases .dataTables_paginate .paginate_button.current:hover {
            color: #fff !important;
            background: rgba(59, 130, 246, 0.2) !important;
            border-color: rgba(59, 130, 246, 0.4) !important;
        }

        /* ====== READABLE TYPOGRAPHY ====== */
        .reading-header-premium {
            margin-bottom: 24px;
        }

        .continent-badge {
            font-size: 11px;
            font-weight: 700;
            color: var(--gold);
            text-transform: uppercase;
            letter-spacing: 1px;
            display: block;
            margin-bottom: 6px;
        }

        .reading-header-premium h1,
        .reading-header-premium h2 {
            font-size: 24px;
            font-weight: 800;
            color: #fff;
            margin: 0 0 8px 0;
            letter-spacing: -0.5px;
            line-height: 1.3;
        }

        .year-badge {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-secondary);
            background: rgba(255, 255, 255, 0.05);
            padding: 4px 10px;
            border-radius: 12px;
            border: 1px solid var(--border-color);
        }

        .judgement_display .content {
            font-size: 15px;
            line-height: 1.8;
            color: var(--text-primary);
        }

        /* Force database inline white HTML text to adapt to dark background */
        .judgement_display .content p,
        .judgement_display .content span,
        .judgement_display .content li,
        .judgement_display .content div,
        .judgement_display .content table,
        .judgement_display .content td,
        .judgement_display .content th,
        .judgement_display .content h1,
        .judgement_display .content h2,
        .judgement_display .content h3,
        .judgement_display .content h4,
        .judgement_display .content h5,
        .judgement_display .content h6 {
            background-color: transparent !important;
            background: transparent !important;
            color: var(--text-primary) !important;
            font-family: 'Inter', sans-serif !important;
        }

        .judgement_display .content p {
            margin-bottom: 20px;
        }

        /* ====== SEARCH BAR UTILITY ====== */
        .search-bar-wrap {
            margin-bottom: 24px;
        }

        .search-input-premium {
            background: rgba(17, 24, 39, 0.6);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            color: var(--text-primary);
            padding: 12px 16px 12px 42px;
            font-size: 14px;
            outline: none;
            width: 100%;
            transition: all 0.3s ease;
        }

        .search-input-premium:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 2px var(--accent-glow);
        }

        .search-bar-wrap i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 15px;
        }

        /* ====== ACTIONS BUTTONS ====== */
        .btn-custom-outline {
            background: rgba(255, 255, 255, 0.03) !important;
            border: 1px solid var(--border-color) !important;
            color: var(--text-primary) !important;
            font-weight: 500 !important;
            font-size: 13px !important;
            padding: 8px 16px !important;
            border-radius: 8px !important;
            transition: all 0.2s ease !important;
        }

        .btn-custom-outline:hover {
            background: rgba(255, 255, 255, 0.08) !important;
            border-color: rgba(255, 255, 255, 0.15) !important;
        }

        body.workspace-maximized .nav-wrap {
            display: none !important;
        }
        body.workspace-maximized .nav-underline-premium {
            top: 10px !important;
        }
        body.workspace-maximized .sidebar-sticky-wrap {
            top: 15px !important;
        }

        .back-to-top {
            position: fixed !important;
            bottom: 24px !important;
            right: 24px !important;
            background: var(--accent-gradient) !important;
            border-radius: 50% !important;
            width: 44px !important;
            height: 44px !important;
            display: none;
            align-items: center !important;
            justify-content: center !important;
            color: #fff !important;
            box-shadow: 0 6px 25px rgba(59, 130, 246, 0.5) !important;
            transition: all 0.2s ease !important;
            z-index: 1015 !important;
            text-decoration: none !important;
        }

        .back-to-top:hover {
            transform: scale(1.1) translateY(-2px) !important;
            box-shadow: 0 8px 30px rgba(59, 130, 246, 0.75) !important;
        }

        /* Desktop: Align Back-to-Top inside Column 2 reading content */
        @media (min-width: 992px) {
            .back-to-top {
                right: calc(25% + 30px) !important;
                bottom: 30px !important;
            }
        }

        /* ====== DATATABLES PREMIUM OVERRIDES ====== */
        .dataTables_wrapper {
            padding: 0;
            color: var(--text-secondary) !important;
        }

        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter,
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_paginate {
            color: var(--text-secondary) !important;
            margin-bottom: 16px;
            font-size: 13px;
        }

        .dataTables_wrapper .dataTables_filter input {
            background: rgba(17, 24, 39, 0.6) !important;
            border: 1px solid var(--border-color) !important;
            border-radius: 8px !important;
            color: var(--text-primary) !important;
            padding: 6px 12px !important;
            outline: none !important;
            margin-left: 8px !important;
            transition: all 0.3s ease;
        }

        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: var(--accent) !important;
            box-shadow: 0 0 0 2px var(--accent-glow) !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            color: var(--text-secondary) !important;
            border-radius: 6px !important;
            border: 1px solid var(--border-color) !important;
            padding: 4px 10px !important;
            background: transparent !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: var(--accent-gradient) !important;
            color: #fff !important;
            border: none !important;
        }

        .table-premium {
            background: transparent !important;
            border-collapse: separate !important;
            border-spacing: 0 8px !important;
            width: 100% !important;
        }

        .table-premium th {
            color: var(--gold) !important;
            font-size: 13px !important;
            text-transform: uppercase !important;
            letter-spacing: 0.5px !important;
            padding: 12px 16px !important;
            font-weight: 700 !important;
        }

        .table-premium tr {
            background: rgba(255, 255, 255, 0.02) !important;
        }

        .table-premium td {
            border-top: 1px solid var(--border-color) !important;
            border-bottom: 1px solid var(--border-color) !important;
            padding: 14px 16px !important;
            color: var(--text-primary) !important;
        }

        .table-premium td a {
            color: var(--accent-light) !important;
            font-weight: 600 !important;
        }
        /* ============================================
           NOTES PANEL — RIGHT SIDEBAR
           ============================================ */
        .notes-section { margin-top: 16px; }
        .notes-section-header {
            font-size: 11px; font-weight: 700; letter-spacing: 1.5px;
            text-transform: uppercase; color: var(--text-secondary);
            margin-bottom: 12px; display: flex; align-items: center; gap: 8px;
        }
        .notes-section-header i { color: var(--accent-light); font-size: 12px; }
        .notes-count-badge {
            background: var(--accent); color: #fff; font-size: 10px;
            padding: 1px 7px; border-radius: 10px; font-weight: 700;
            letter-spacing: 0;
        }
        .note-textarea {
            width: 100%; min-height: 90px; max-height: 200px;
            background: rgba(255,255,255,0.03); border: 1px solid var(--border-color);
            border-radius: 10px; padding: 12px 14px; color: var(--text-primary);
            font-size: 13px; font-family: var(--font-primary); resize: vertical;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
            line-height: 1.5;
        }
        .note-textarea:focus {
            outline: none; border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(59,130,246,0.15);
        }
        .note-textarea::placeholder { color: var(--text-muted); font-size: 12px; }
        .note-color-picker { display: flex; gap: 8px; margin: 10px 0; align-items: center; }
        .note-color-picker label { font-size: 10px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 1px; font-weight: 600; margin-right: 4px; }
        .color-dot {
            width: 20px; height: 20px; border-radius: 50%; cursor: pointer;
            border: 2px solid transparent; transition: all 0.2s ease;
            position: relative;
        }
        .color-dot:hover { transform: scale(1.2); }
        .color-dot.active { border-color: #fff; box-shadow: 0 0 8px currentColor; }
        .color-dot[data-color="yellow"] { background: #0f766e; }
        .color-dot[data-color="blue"] { background: #3b82f6; }
        .color-dot[data-color="green"] { background: #10b981; }
        .color-dot[data-color="pink"] { background: #ec4899; }
        .color-dot[data-color="purple"] { background: #8b5cf6; }

        .note-actions { display: flex; gap: 8px; margin-top: 8px; }
        .btn-save-note {
            flex: 1; background: var(--accent-gradient); color: #fff;
            border: none; padding: 9px 16px; border-radius: 8px;
            font-size: 12px; font-weight: 700; cursor: pointer;
            transition: all 0.2s ease; letter-spacing: 0.3px;
        }
        .btn-save-note:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(59,130,246,0.3); }
        .btn-save-note:disabled { opacity: 0.5; cursor: not-allowed; transform: none; }
        .btn-clear-note {
            background: rgba(255,255,255,0.04); color: var(--text-secondary);
            border: 1px solid var(--border-color); padding: 9px 14px; border-radius: 8px;
            font-size: 12px; font-weight: 600; cursor: pointer; transition: all 0.2s ease;
        }
        .btn-clear-note:hover { background: rgba(255,255,255,0.08); color: var(--text-primary); }

        .highlighted-text-preview {
            background: rgba(15,118,110,0.08); border-left: 3px solid #0f766e;
            padding: 8px 12px; border-radius: 0 8px 8px 0; margin-bottom: 10px;
            font-size: 12px; color: var(--text-secondary); line-height: 1.5;
            max-height: 80px; overflow-y: auto; font-style: italic;
        }
        .highlighted-text-preview .close-highlight {
            float: right; cursor: pointer; color: var(--text-muted); font-size: 14px;
            margin-left: 8px; transition: color 0.2s;
        }
        .highlighted-text-preview .close-highlight:hover { color: #ef4444; }

        /* Saved Notes List Layout */
        .notes-list { margin-top: 16px; display: flex; flex-direction: column; gap: 8px; }
        .notes-list-header {
            font-size: 10px; font-weight: 700; letter-spacing: 1.2px;
            text-transform: uppercase; color: var(--text-muted); margin-bottom: 4px;
        }
        
        /* Notes search bar inside sidebar */
        .notes-search-wrap {
            position: relative;
            margin-bottom: 6px;
        }
        .notes-search-wrap i {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 11px;
            color: var(--text-muted);
        }
        .notes-search-sidebar {
            width: 100%;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--border-color);
            border-radius: 6px;
            padding: 6px 10px 6px 26px;
            color: var(--text-primary);
            font-size: 11px;
            outline: none;
            transition: all 0.2s;
        }
        .notes-search-sidebar:focus {
            border-color: var(--accent);
            background: rgba(255, 255, 255, 0.05);
        }

        /* Color filters tab bar inside sidebar */
        .notes-filter-tabs {
            display: flex;
            gap: 4px;
            margin-bottom: 6px;
            align-items: center;
            overflow-x: auto;
            padding-bottom: 4px;
        }
        .notes-filter-tabs::-webkit-scrollbar {
            height: 2px;
        }
        .notes-filter-tag {
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 3px 8px;
            border-radius: 4px;
            cursor: pointer;
            border: 1px solid var(--border-color);
            background: rgba(255, 255, 255, 0.02);
            color: var(--text-muted);
            transition: all 0.2s;
            white-space: nowrap;
        }
        .notes-filter-tag:hover {
            color: var(--text-primary);
            background: rgba(255, 255, 255, 0.06);
        }
        .notes-filter-tag.active {
            background: rgba(59, 130, 246, 0.15);
            border-color: var(--accent);
            color: var(--accent-light);
        }

        /* Scrollable container viewport */
        .notes-container-scroll {
            max-height: 260px;
            overflow-y: auto;
            padding-right: 4px;
            margin-top: 4px;
        }
        .notes-container-scroll::-webkit-scrollbar {
            width: 4px;
        }
        .notes-container-scroll::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.02);
            border-radius: 4px;
        }
        .notes-container-scroll::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.12);
            border-radius: 4px;
        }
        .notes-container-scroll::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.25);
        }

        /* Interactive Note Cards */
        .note-card {
            background: rgba(255,255,255,0.02); border: 1px solid var(--border-color);
            border-radius: 10px; padding: 12px 14px; position: relative;
            transition: all 0.25s ease; border-left: 3px solid #0f766e;
            margin-bottom: 8px;
            animation: noteSlideIn 0.3s ease;
        }
        @keyframes noteSlideIn {
            from { opacity: 0; transform: translateY(-8px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .note-card:hover { border-color: rgba(255,255,255,0.12); background: rgba(255,255,255,0.04); }
        .note-card[data-color="blue"] { border-left-color: #3b82f6; }
        .note-card[data-color="green"] { border-left-color: #10b981; }
        .note-card[data-color="pink"] { border-left-color: #ec4899; }
        .note-card[data-color="purple"] { border-left-color: #8b5cf6; }
        
        .note-card-quote {
            font-size: 11px; color: var(--text-muted); font-style: italic;
            border-left: 2px solid rgba(255,255,255,0.08); padding-left: 8px;
            margin-bottom: 6px; line-height: 1.4; max-height: 38px; overflow: hidden;
            transition: max-height 0.3s ease;
        }
        .note-card-content {
            font-size: 12px; color: var(--text-primary); line-height: 1.4; margin-bottom: 6px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            cursor: pointer;
            transition: max-height 0.3s ease;
        }
        .note-card.expanded .note-card-content {
            display: block;
            overflow: visible;
            max-height: none;
        }
        .note-card.expanded .note-card-quote {
            max-height: none;
            overflow: visible;
        }
        .note-card-expand-indicator {
            display: block;
            text-align: center;
            font-size: 9px;
            color: var(--text-muted);
            margin-top: 2px;
            cursor: pointer;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .note-card-expand-indicator:hover {
            color: var(--text-secondary);
        }
        .note-card-meta {
            display: flex; justify-content: space-between; align-items: center;
            font-size: 10px; color: var(--text-muted);
            border-top: 1px solid rgba(255, 255, 255, 0.03);
            padding-top: 6px;
            margin-top: 6px;
        }
        .note-card-delete {
            cursor: pointer; color: var(--text-muted); font-size: 13px;
            transition: color 0.2s; padding: 2px 4px;
        }
        .note-card-delete:hover { color: #ef4444; }

        /* Login Prompt for Notes */
        .notes-login-prompt {
            background: rgba(59,130,246,0.06); border: 1px solid rgba(59,130,246,0.15);
            border-radius: 10px; padding: 16px; text-align: center;
            margin-top: 12px; display: none;
        }
        .notes-login-prompt p { font-size: 12px; color: var(--text-secondary); margin-bottom: 10px; line-height: 1.5; }
        .notes-login-prompt .btn-login-prompt {
            display: inline-block; background: var(--accent-gradient); color: #fff;
            padding: 7px 18px; border-radius: 8px; font-size: 12px; font-weight: 700;
            text-decoration: none; transition: all 0.2s ease; margin: 0 4px;
        }
        .notes-login-prompt .btn-login-prompt:hover { transform: translateY(-1px); }
        .notes-login-prompt .btn-signup-prompt {
            display: inline-block; background: rgba(255,255,255,0.05);
            border: 1px solid var(--border-color); color: var(--text-primary);
            padding: 7px 18px; border-radius: 8px; font-size: 12px; font-weight: 600;
            text-decoration: none; transition: all 0.2s ease; margin: 0 4px;
        }
        .notes-login-prompt .btn-signup-prompt:hover { background: rgba(255, 255, 255, 0.1); }

        /* Floating Text Selection Tooltip */
        .text-select-tooltip {
            position: absolute; z-index: 9999; display: none;
            background: #1e293b; border: 1px solid rgba(255,255,255,0.12);
            border-radius: 10px; padding: 6px 8px; box-shadow: 0 8px 30px rgba(0,0,0,0.5);
            animation: tooltipPop 0.15s ease;
        }
        @keyframes tooltipPop {
            from { opacity: 0; transform: scale(0.92); }
            to { opacity: 1; transform: scale(1); }
        }
        .text-select-tooltip button {
            background: transparent; border: none; color: var(--text-secondary);
            padding: 6px 10px; border-radius: 6px; font-size: 12px; font-weight: 600;
            cursor: pointer; display: inline-flex; align-items: center; gap: 5px;
            transition: all 0.15s ease; white-space: nowrap;
        }
        .text-select-tooltip button:hover { background: rgba(255,255,255,0.08); color: #fff; }
        .text-select-tooltip .tooltip-divider {
            display: inline-block; width: 1px; height: 20px;
            background: rgba(255,255,255,0.1); vertical-align: middle; margin: 0 2px;
        }

        /* Reading Progress */
        .reading-progress-wrap {
            padding: 12px 0; margin-bottom: 8px;
        }
        .reading-progress-label {
            font-size: 10px; font-weight: 700; letter-spacing: 1.2px;
            text-transform: uppercase; color: var(--text-muted);
            display: flex; justify-content: space-between; margin-bottom: 6px;
        }
        .reading-progress-label span { color: var(--accent-light); }
        .reading-progress-track {
            width: 100%; height: 4px; background: rgba(255, 255, 255, 0.06);
            border-radius: 4px; overflow: hidden;
        }
        .reading-progress-fill {
            height: 100%; width: 0%; border-radius: 4px;
            background: var(--accent-gradient); transition: width 0.2s ease;
        }

        /* Toast notification */
        .toast-notification {
            position: fixed; bottom: 30px; right: 30px; z-index: 99999;
            background: #1e293b; border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px; padding: 14px 20px; display: none;
            box-shadow: 0 10px 40px rgba(0,0,0,0.5);
            animation: toastSlideIn 0.3s ease;
            max-width: 350px;
        }
        @keyframes toastSlideIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .toast-notification.success { border-left: 3px solid #10b981; }
        .toast-notification.error { border-left: 3px solid #ef4444; }
        .toast-notification.info { border-left: 3px solid #3b82f6; }
        .toast-notification .toast-content {
            display: flex; align-items: center; gap: 10px;
        }
        .toast-notification .toast-icon { font-size: 16px; }
        .toast-notification.success .toast-icon { color: #10b981; }
        .toast-notification.error .toast-icon { color: #ef4444; }
        .toast-notification.info .toast-icon { color: #3b82f6; }
        .toast-notification .toast-text { font-size: 13px; color: var(--text-primary); font-weight: 500; }

        .sidebar-divider {
            height: 1px; background: var(--border-color);
            margin: 16px 0;
        }

        /* Styling matching .premium-card for the Notes Card */
        .notes-card-sidebar {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 24px;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.2);
        }

        /* Collapsible Columns & Sidebar Toggle Elements */
        .transition-width {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .sidebar-collapse-btn {
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            padding: 4px 8px;
            font-size: 13px;
            transition: color 0.2s, transform 0.2s;
            outline: none !important;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .sidebar-collapse-btn:hover {
            color: var(--text-primary);
            transform: scale(1.1);
        }

        .floating-expand-btn {
            position: fixed;
            top: 50%;
            transform: translateY(-50%);
            width: 28px;
            height: 56px;
            background: rgba(15, 23, 42, 0.9);
            border: 1px solid var(--border-color);
            color: var(--text-secondary);
            display: none;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 999999;
            transition: all 0.2s ease;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(8px);
            outline: none !important;
        }
        .floating-expand-btn:hover {
            background: var(--accent-gradient);
            color: #fff;
            border-color: var(--accent-light);
        }
        #expand-left-btn {
            left: 0;
            border-radius: 0 8px 8px 0;
            border-left: none;
            display: none;
        }
        @media (min-width: 992px) {
            #expand-right-btn {
                position: fixed;
                top: 50%;
                right: 0;
                transform: translateY(-50%);
                width: 32px;
                height: 48px;
                background: rgba(15, 23, 42, 0.9);
                border: 1px solid var(--border-color);
                border-right: none;
                border-radius: 8px 0 0 8px;
                color: var(--text-primary);
                display: none;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                z-index: 9999;
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5);
            }
            #expand-right-btn span {
                display: none !important;
            }
            #document-search-input {
                font-size: 16px !important; /* Prevents mobile browser auto-zoom on input focus */
            }
        }
        .collapsed-sidebar {
            display: none !important;
        }

        .floating-word-finder-pill {
            position: fixed !important;
            bottom: 24px !important;
            left: 24px !important;
            width: 44px !important;
            height: 44px !important;
            border-radius: 50% !important;
            background: rgba(15, 23, 42, 0.98) !important;
            border: 1px solid var(--accent-light) !important;
            color: var(--accent-light) !important;
            box-shadow: 0 6px 25px rgba(59, 130, 246, 0.5) !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            font-size: 16px !important;
            cursor: pointer !important;
            z-index: 1015 !important;
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
            outline: none !important;
        }

        .floating-word-finder-pill:hover {
            transform: scale(1.1) translateY(-2px) !important;
            box-shadow: 0 8px 30px rgba(59, 130, 246, 0.75) !important;
            color: #fff !important;
        }

        .case-meta-box {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 18px;
            margin-bottom: 24px;
        }
        .case-meta-item {
            font-size: 13px;
            margin-bottom: 8px;
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }
        .case-meta-label {
            color: var(--accent-light);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 12px;
        }
        .case-meta-val {
            color: var(--text-primary);
            font-weight: 500;
        }

        .action-links-wrap a {
            font-size: 13px;
            color: var(--accent-light);
            font-weight: 600;
            text-decoration: none;
            margin-right: 12px;
            transition: color 0.2s;
        }
        .action-links-wrap a:hover {
            color: var(--gold);
            text-decoration: underline;
        }

        /* Full screen mobile nav panel (Image 1 style) */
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

        .nav-logo-text {
            display: inline-block;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 0.5px;
            background: linear-gradient(to right, #3b82f6, #60a5fa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-family: 'Inter', sans-serif !important;
            margin: 0;
            line-height: 1.3;
        }

        .nav-mobile-toggle {
            display: none;
            background: none;
            border: none;
            color: var(--text-primary);
            font-size: 22px;
            cursor: pointer;
            padding: 8px;
        }

        @media (max-width: 991px) {
            .nav-inner { padding: 14px 20px !important; }
            .nav-menu-links-premium { display: none !important; }
            .nav-mobile-toggle { display: block !important; }
            .nav-auth { display: none !important; }

            #left-sidebar-col { display: none !important; }

            /* Right sidebar off-canvas collapse on mobile (Image 2 style) */
            #right-sidebar-col {
                position: fixed !important;
                top: 70px !important;
                right: 0 !important;
                bottom: 0 !important;
                width: 85vw !important;
                max-width: 340px !important;
                z-index: 1000 !important;
                background: #0b0f17 !important;
                box-shadow: -10px 0 30px rgba(0, 0, 0, 0.8) !important;
                overflow-y: auto !important;
                padding: 16px !important;
                transition: transform 0.3s ease !important;
                transform: translateX(calc(100% + 30px)) !important;
            }

            #right-sidebar-col.open,
            #right-sidebar-col:not(.collapsed-sidebar) {
                transform: translateX(0) !important;
            }

            #expand-right-btn {
                position: fixed !important;
                right: 0 !important;
                top: 150px !important;
                height: 70px !important;
                width: 24px !important;
                z-index: 1005 !important;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 4px;
                padding: 8px 0;
                background: rgba(12, 18, 32, 0.9);
                border: 1px solid var(--border-color);
                border-right: none;
                border-radius: 8px 0 0 8px;
                color: var(--accent-light);
                cursor: pointer;
                box-shadow: -4px 0 10px rgba(0, 0, 0, 0.2);
            }

            body:has(#right-sidebar-col.open) #expand-right-btn,
            body:has(#right-sidebar-col:not(.collapsed-sidebar)) #expand-right-btn,
            #right-sidebar-col.open ~ #expand-right-btn,
            #right-sidebar-col:not(.collapsed-sidebar) ~ #expand-right-btn {
                display: none !important;
            }
        }

        @media (max-width: 768px) {
            .nav-logo i {
                font-size: 18px !important;
            }
            .nav-logo-text {
                font-size: 18px !important;
                letter-spacing: 0.2px !important;
            }
            .main-container {
                margin-top: 12px !important;
                padding: 0 12px !important;
            }
            .premium-card {
                padding: 16px !important;
                margin-top: 0 !important;
            }
            #btnMaximizeWorkspace {
                display: none !important;
            }
            .font-adjuster {
                display: none !important;
            }
        }
    </style>
    @include('partials._nav_subdropdown_styles')
    @include('partials._constitution_directory_theme')
    <style id="lf-case-law-reader-theme">
        html body.has-scrollable-wrapper,
        html body .main-wrapper-scrollable {
            background-color: var(--lf-textile-color, #e4ecef) !important;
            background-image: var(--lf-textile-image) !important;
            color: #0f172a !important;
        }

        /* Left Sidebar: Reading Progress & Notes */
        html body .notes-card-sidebar {
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 16px !important;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.05) !important;
            color: #0f172a !important;
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
        }

        html body .reading-progress-label {
            color: #475569 !important;
            font-weight: 700 !important;
        }

        html body .reading-progress-label span {
            color: #0f766e !important;
        }

        html body .reading-progress-track {
            background: #e2e8f0 !important;
        }

        html body .reading-progress-fill {
            background: #0f766e !important;
        }

        html body .sidebar-divider {
            background: #e2e8f0 !important;
            border-color: #e2e8f0 !important;
        }

        html body .guest-notes-teaser-card {
            background: #f8fafc !important;
            border: 1px dashed #cbd5e1 !important;
            border-radius: 14px !important;
        }

        html body .guest-notes-teaser-card h5 {
            color: #0f172a !important;
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif !important;
            font-weight: 800 !important;
        }

        html body .guest-notes-teaser-card p {
            color: #475569 !important;
        }

        html body .guest-notes-teaser-card button {
            background: #161925 !important;
            color: #ffffff !important;
            border-radius: 9px !important;
            padding: 10px 14px !important;
            font-weight: 700 !important;
            transition: background-color 0.15s ease !important;
        }

        html body .guest-notes-teaser-card button:hover {
            background: #0f766e !important;
        }

        html body .notes-section-header {
            color: #0f172a !important;
        }

        html body .notes-section-header i {
            color: #0f766e !important;
        }

        html body .notes-count-badge {
            background: #f0fdfa !important;
            color: #0f766e !important;
            border: 1px solid #ccfbf1 !important;
        }

        html body .note-textarea,
        html body .notes-search-sidebar {
            background: #f8fafc !important;
            border: 1px solid #cbd5e1 !important;
            color: #0f172a !important;
            border-radius: 9px !important;
        }

        html body .note-textarea:focus,
        html body .notes-search-sidebar:focus {
            background: #ffffff !important;
            border-color: #0f766e !important;
            box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.14) !important;
        }

        html body .btn-save-note {
            background: #161925 !important;
            color: #ffffff !important;
            border-radius: 9px !important;
        }

        html body .btn-save-note:hover {
            background: #0f766e !important;
        }

        html body .btn-clear-note,
        html body .notes-filter-tag {
            background: #f8fafc !important;
            border: 1px solid #e2e8f0 !important;
            color: #475569 !important;
        }

        html body .notes-filter-tag.active {
            background: #0f766e !important;
            border-color: #0f766e !important;
            color: #ffffff !important;
        }

        html body .notes-list-header {
            color: #475569 !important;
        }

        html body .note-item-card,
        html body .saved-note-item {
            background: #f8fafc !important;
            border: 1px solid #e2e8f0 !important;
            color: #0f172a !important;
        }

        /* Court Tabs Bar */
        html body #middle-content-col .nav-underline-premium {
            display: flex !important;
            flex-wrap: nowrap !important;
            align-items: center !important;
            gap: 6px !important;
            padding: 6px !important;
            overflow-x: auto !important;
            scrollbar-width: none !important;
        }

        html body #middle-content-col .nav-underline-premium::-webkit-scrollbar {
            display: none !important;
        }

        html body #middle-content-col .nav-underline-premium .nav-link-premium {
            padding: 8px 13px !important;
            font-size: 13px !important;
            white-space: nowrap !important;
            flex-shrink: 0 !important;
        }

        @media (max-width: 767px) {
            html body #middle-content-col .nav-underline-premium {
                display: grid !important;
                grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
                align-items: stretch !important;
                gap: 8px !important;
                padding: 8px !important;
                overflow: visible !important;
            }
            html body #middle-content-col .nav-underline-premium .nav-link-premium {
                display: inline-flex !important;
                align-items: center !important;
                justify-content: flex-start !important;
                width: 100% !important;
                min-height: 40px !important;
                padding: 9px 11px !important;
                border-radius: 10px !important;
                background: #f8fafc !important;
                border: 1px solid #e2e8f0 !important;
                font-size: 12.5px !important;
                font-weight: 600 !important;
                gap: 8px !important;
                white-space: normal !important;
                line-height: 1.25 !important;
                text-align: left !important;
            }
            html body #middle-content-col .nav-underline-premium .nav-link-premium i {
                margin-right: 0 !important;
                width: 15px !important;
                text-align: center !important;
                flex-shrink: 0 !important;
                font-size: 12px !important;
            }
            html body #middle-content-col .nav-underline-premium .nav-link-premium.active {
                background: #0f766e !important;
                border-color: #0f766e !important;
                color: #ffffff !important;
            }
            html body #middle-content-col .nav-underline-premium .nav-link-premium.active i {
                color: #ffffff !important;
            }
        }

        /* Main Case Reading Card */
        html body #middle-content-col .premium-card {
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            border-top: 3px solid #0f766e !important;
            border-radius: 16px !important;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.05) !important;
        }

        html body .reading-header-premium .continent-badge {
            display: inline-block !important;
            background: #f0fdfa !important;
            border: 1px solid #ccfbf1 !important;
            color: #0f766e !important;
            padding: 3px 10px !important;
            border-radius: 999px !important;
            font-size: 11px !important;
            font-weight: 800 !important;
            letter-spacing: 0.06em !important;
            text-transform: uppercase !important;
            margin-bottom: 0 !important;
        }

        html body .reading-header-premium h1,
        html body .reading-header-premium h2 {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif !important;
            color: #0f172a !important;
            font-size: 1.25rem !important;
            line-height: 1.35 !important;
            font-weight: 800 !important;
            letter-spacing: -0.02em !important;
            margin-bottom: 10px !important;
        }

        html body .reading-header-premium .year-badge {
            display: inline-flex !important;
            align-items: center !important;
            gap: 6px !important;
            background: #f8fafc !important;
            border: 1px solid #e2e8f0 !important;
            color: #475569 !important;
            font-weight: 600 !important;
            font-size: 12px !important;
            padding: 4px 11px !important;
            border-radius: 999px !important;
        }

        html body .btn-custom-outline,
        html body .btn-bookmark-toggle {
            background: #ffffff !important;
            border: 1px solid #cbd5e1 !important;
            color: #0f172a !important;
            border-radius: 9px !important;
            font-size: 13px !important;
            font-weight: 600 !important;
            padding: 8px 14px !important;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease !important;
        }

        html body .btn-custom-outline:hover,
        html body .btn-bookmark-toggle:hover,
        html body .btn-bookmark-toggle.is-bookmarked {
            background: #f0fdfa !important;
            border-color: #0f766e !important;
            color: #0f766e !important;
        }

        /* Judgment Body Typography */
        html body .judgement_display,
        html body #constitution-reading-content,
        html body #constitution-reading-content p,
        html body #constitution-reading-content li,
        html body #constitution-reading-content div,
        html body #constitution-reading-content span {
            color: #1e293b !important;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
            line-height: 1.8 !important;
        }

        html body #constitution-reading-content h1,
        html body #constitution-reading-content h2,
        html body #constitution-reading-content h3,
        html body #constitution-reading-content h4,
        html body #constitution-reading-content h5,
        html body #constitution-reading-content h6,
        html body #constitution-reading-content strong,
        html body #constitution-reading-content b {
            color: #0f172a !important;
        }

        html body #constitution-reading-content .lf-case-court-heading,
        html body #constitution-reading-content .lf-case-court-heading * {
            font-size: 0.95rem !important;
            line-height: 1.45 !important;
            margin-bottom: 4px !important;
        }

        html body #constitution-reading-content .lf-case-party-heading,
        html body #constitution-reading-content .lf-case-party-heading * {
            font-size: 0.9rem !important;
            line-height: 1.45 !important;
            margin-bottom: 2px !important;
        }

        html body #constitution-reading-content label {
            color: #0f766e !important;
            font-weight: 800 !important;
        }

        html body #constitution-reading-content a {
            color: #0f766e !important;
        }

        html body #constitution-reading-content mark,
        html body #constitution-reading-content .search-highlight,
        html body #constitution-reading-content .word-highlight {
            background: #0f766e !important;
            color: #ffffff !important;
            border-radius: 4px !important;
            padding: 1px 5px !important;
            font-weight: 700 !important;
        }

        html body #constitution-reading-content .word-highlight.active,
        html body #constitution-reading-content mark.active {
            background: #161925 !important;
            color: #ffffff !important;
        }

        /* Floating Word Finder Panel & Trigger Pill */
        html body #word-search-card .premium-card {
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            box-shadow: 0 14px 34px rgba(15, 23, 42, 0.12) !important;
            backdrop-filter: none !important;
        }

        html body #word-search-card .card-header-styled {
            border-bottom: 1px solid #e2e8f0 !important;
        }

        html body #word-search-card h5 {
            color: #0f172a !important;
        }

        html body #word-search-card h5 i {
            color: #0f766e !important;
        }

        html body #document-search-input,
        html body #document-search-count,
        html body #search-clear-btn,
        html body #search-prev-btn,
        html body #search-next-btn {
            background: #f8fafc !important;
            border-color: #cbd5e1 !important;
            color: #0f172a !important;
        }

        html body .floating-word-finder-pill {
            background: #161925 !important;
            border: 1px solid #161925 !important;
            color: #ffffff !important;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.22) !important;
        }

        html body .floating-word-finder-pill:hover {
            background: #0f766e !important;
            border-color: #0f766e !important;
        }

        /* View Cases Modal (#viewCases) */
        html body #viewCases .modal-content {
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 16px !important;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.22) !important;
            overflow: hidden !important;
        }

        html body #viewCases .modal-header {
            background: #ffffff !important;
            border-bottom: 1px solid #e2e8f0 !important;
            padding: 18px 22px !important;
        }

        html body #viewCases .modal-title {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif !important;
            color: #0f172a !important;
            font-weight: 800 !important;
            font-size: 17px !important;
        }

        html body #viewCases .modal-title i {
            color: #0f766e !important;
        }

        html body #viewCases .modal-header .close span {
            color: #475569 !important;
        }

        html body #viewCases .modal-body {
            background: #ffffff !important;
            color: #0f172a !important;
            padding: 18px 22px 22px !important;
        }

        html body #viewCases table#datatable tbody td:first-child {
            white-space: normal !important;
            line-height: 1.45 !important;
        }

        /* Right Sidebar Ad Card Wrapper */
        html body #right-sidebar-col .premium-card {
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 16px !important;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.05) !important;
            padding: 14px !important;
            overflow: visible !important;
        }

        html body #right-sidebar-col .premium-placeholder-ad {
            background: #f8fafc !important;
            border: 1px dashed #cbd5e1 !important;
            border-radius: 12px !important;
            padding: 20px 16px !important;
            box-shadow: none !important;
            margin: 0 !important;
        }

        @media (max-width: 991px) {
            html body #right-sidebar-col {
                background: #f8fafc !important;
                border-left: 1px solid #e2e8f0 !important;
            }
            html body .mobile-drawer-header span {
                color: #0f172a !important;
            }
            html body .mobile-drawer-header button {
                background: #ffffff !important;
                border: 1px solid #e2e8f0 !important;
                color: #0f172a !important;
            }
        }

        /* Back to Top */
        html body a.back-to-top {
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            color: #0f172a !important;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.1) !important;
        }

        html body a.back-to-top:hover {
            background: #0f766e !important;
            border-color: #0f766e !important;
            color: #ffffff !important;
        }
    </style>
    @include('partials._global_dark_theme_sync')
</head>
  <body class="has-scrollable-wrapper">

    <!-- ====== PREMIUM NAVIGATION ====== -->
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
                    @if (Route::has('register'))
                        @if(request()->cookie('guest_access'))<span class="nav-guest-label" aria-label="Guest User" style="display: inline-flex; align-items: center; gap: 6px; font-size: 13.5px; font-weight: 600; color: inherit; opacity: 0.85; padding: 0 8px; cursor: default; user-select: none; pointer-events: none; white-space: nowrap;"><i class="fa-solid fa-user-secret"></i> Guest User</span>@endif<a href="/get-started" class="btn-signup">Sign Up</a>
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
                @endauth
            </div>
            <div class="mobile-nav-right">@include('partials._mobile_user_icon')<button class="nav-mobile-toggle" onclick="document.getElementById('mobileNav').classList.add('open')">
                <i class="fa-solid fa-bars"></i>
            </button></div>
        </div>
    </nav>

    <!-- Main Scrollable Wrapper -->
    <div class="main-wrapper-scrollable">

    <!-- Mobile Nav Panel (Image 2 Standard) -->
    <div class="mobile-nav-panel" id="mobileNav">
        <button class="mobile-nav-close" onclick="document.getElementById('mobileNav').classList.remove('open')">
            <i class="fa-solid fa-xmark"></i>
        </button>
        @include('partials._nav_mobile_menu')
        <div style="height: 16px;"></div>
        @guest
            <a href="/pricing">Pricing</a>
            <a href="/">Why Choose Us</a>
            @if (Route::has('register'))
                @if(!request()->cookie('guest_access'))<a href="/get-started" style="color: var(--accent-light);">Sign Up</a>@endif
            @endif
        @else
            <a href="/home">Dashboard</a>
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" style="color: #f43f5e;">Sign Out</a>
        @endguest
    </div>

    <!-- ====== MAIN CONTAINER ====== -->
    <div class="main-container">
        <div class="row">
            <!-- Left Sidebar: Notes & Reading Progress -->
            <div class="col-lg-3 transition-width" id="left-sidebar-col">
                <div class="sidebar-sticky-wrap">
                    <!-- My Notes Panel -->
                    <div class="notes-card-sidebar" style="margin-top: 0;">
                        <!-- Reading Progress -->
                        <div class="reading-progress-wrap">
                            <div class="reading-progress-label">
                                Reading Progress <span id="progressPercent">0%</span>
                            </div>
                            <div class="reading-progress-track">
                                <div class="reading-progress-fill" id="progressFill"></div>
                            </div>
                        </div>

                        @guest
                            <div class="sidebar-divider"></div>
                            <div class="guest-notes-teaser-card" onclick="if(typeof openNotesGateModal==='function'){ openNotesGateModal(); }" style="margin-top: 12px; padding: 18px 14px; background: rgba(15, 23, 42, 0.6); border: 1px dashed rgba(15, 118, 110, 0.35); border-radius: 14px; text-align: center; cursor: pointer; transition: all 0.3s ease;">
                                <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(15, 118, 110, 0.12); color: #0f766e; display: inline-flex; align-items: center; justify-content: center; font-size: 18px; margin-bottom: 10px;">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </div>
                                <h5 style="color: #fff; font-size: 13.5px; font-weight: 700; margin-bottom: 6px;">Personal Notes & Annotations</h5>
                                <p style="color: #94a3b8; font-size: 11.5px; line-height: 1.5; margin-bottom: 14px;">
                                    Highlight key legal ratios and attach personal notes directly to judgment text.
                                </p>
                                <button type="button" style="width: 100%; padding: 8px 12px; background: linear-gradient(135deg, #0f766e 0%, #0d645d 100%); color: #070a13; font-weight: 700; font-size: 11.5px; border: none; border-radius: 8px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px;">
                                    <i class="fa-solid fa-lock" style="font-size: 10px;"></i> Unlock Notes Feature
                                </button>
                            </div>
                        @else
                            <!-- Notes Section Header -->
                            <div class="notes-section-header" style="display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <i class="fa-solid fa-pen-to-square"></i> MY NOTES
                                    <span class="notes-count-badge" id="notesCountBadge">0</span>
                                </div>
                                <button type="button" class="sidebar-collapse-btn" onclick="toggleLeftSidebar()" title="Collapse Left Sidebar">
                                    <i class="fa-solid fa-chevron-left"></i>
                                </button>
                            </div>

                            <!-- Highlighted text preview -->
                            <div class="highlighted-text-preview" id="highlightedTextPreview" style="display: none;">
                                <span class="close-highlight" onclick="clearHighlightPreview()">&times;</span>
                                <span id="highlightedTextContent"></span>
                            </div>

                            <!-- Note textarea -->
                            <textarea class="note-textarea" id="noteTextarea" placeholder="Write your note here... Select text in the document and click 'Add Note' to attach it."></textarea>

                            <!-- Color picker -->
                            <div class="note-color-picker">
                                <label>Label</label>
                                <div class="color-dot active" data-color="yellow" onclick="selectNoteColor(this)"></div>
                                <div class="color-dot" data-color="blue" onclick="selectNoteColor(this)"></div>
                                <div class="color-dot" data-color="green" onclick="selectNoteColor(this)"></div>
                                <div class="color-dot" data-color="pink" onclick="selectNoteColor(this)"></div>
                                <div class="color-dot" data-color="purple" onclick="selectNoteColor(this)"></div>
                            </div>

                            <!-- Action buttons -->
                            <div class="note-actions">
                                <button class="btn-save-note" id="btnSaveNote" onclick="saveNote()">
                                    <i class="fa-solid fa-check mr-1"></i> Save Note
                                </button>
                                <button class="btn-clear-note" onclick="clearNoteForm()">Clear</button>
                            </div>

                            <div class="sidebar-divider"></div>

                            <!-- Saved notes list -->
                            <div class="notes-list" id="notesList">
                                <div class="notes-list-header">Saved Notes</div>

                                <!-- Search notes -->
                                <div class="notes-search-wrap">
                                    <i class="fa-solid fa-magnifying-glass"></i>
                                    <input type="text" class="notes-search-sidebar" id="sidebarNotesSearch" placeholder="Search saved notes..." oninput="filterSidebarNotes()">
                                </div>

                                <!-- Filter by color -->
                                <div class="notes-filter-tabs">
                                    <div class="notes-filter-tag active" data-filter="all" onclick="filterSidebarColor('all', this)">All</div>
                                    <div class="notes-filter-tag" data-filter="yellow" onclick="filterSidebarColor('yellow', this)">Yellow</div>
                                    <div class="notes-filter-tag" data-filter="blue" onclick="filterSidebarColor('blue', this)">Blue</div>
                                    <div class="notes-filter-tag" data-filter="green" onclick="filterSidebarColor('green', this)">Green</div>
                                    <div class="notes-filter-tag" data-filter="pink" onclick="filterSidebarColor('pink', this)">Pink</div>
                                    <div class="notes-filter-tag" data-filter="purple" onclick="filterSidebarColor('purple', this)">Purple</div>
                                </div>

                                <!-- Scroll viewport -->
                                <div class="notes-container-scroll">
                                    <div id="notesContainer">
                                        <!-- Notes loaded via AJAX -->
                                    </div>
                                </div>
                            </div>
                        @endguest
                    </div>
                </div>
            </div>

            <!-- Main Content: Reading Panel -->
            <div class="col-lg-6 transition-width" id="middle-content-col">
                <!-- Floating Word Finder Panel (Hidden by default, toggled by pill) -->
                <div class="floating-word-finder-wrap mb-3" id="word-search-card" style="display: none; position: sticky; top: 0px; z-index: 1010;">
                    <div class="premium-card p-3" style="margin-bottom: 0; background: rgba(11, 15, 23, 0.95); backdrop-filter: blur(16px); border: 1px solid var(--border-color); box-shadow: 0 10px 30px rgba(0,0,0,0.5);">
                        <div class="card-header-styled mb-2 pb-2" style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border-color);">
                            <h5 style="font-size: 13px; font-weight: 700; color: var(--text-primary); margin: 0; display: flex; align-items: center; gap: 8px;">
                                <i class="fa-solid fa-magnifying-glass text-primary"></i> Word Finder
                            </h5>
                            <button type="button" onclick="toggleWordSearchCard()" title="Close Word Finder" style="background: transparent; border: none; color: var(--text-secondary); cursor: pointer; font-size: 14px; padding: 2px 6px; outline: none;">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </div>
                        <div class="search-box-premium-wrap">
                            <div class="input-group" style="display: flex; width: 100%;">
                                <input type="text" id="document-search-input" class="form-control" placeholder="Find word in document..." style="
                                    background: rgba(11, 15, 23, 0.6);
                                    border: 1px solid var(--border-color);
                                    color: var(--text-primary);
                                    border-radius: 8px 0 0 8px;
                                    height: 38px;
                                    font-size: 13px;
                                    font-weight: 500;
                                    padding: 8px 12px;
                                    flex: 1;
                                    outline: none;
                                ">
                                <button type="button" id="search-clear-btn" title="Clear search" style="
                                    background: rgba(255, 255, 255, 0.05);
                                    border: 1px solid var(--border-color);
                                    border-left: none;
                                    border-right: none;
                                    color: var(--text-muted);
                                    height: 38px;
                                    width: 30px;
                                    cursor: pointer;
                                    display: none;
                                    align-items: center;
                                    justify-content: center;
                                    outline: none;
                                    transition: color 0.2s ease;
                                "><i class="fa-solid fa-xmark" style="font-size: 12px;"></i></button>
                                <span id="document-search-count" style="
                                    background: rgba(11, 15, 23, 0.6);
                                    border-top: 1px solid var(--border-color);
                                    border-bottom: 1px solid var(--border-color);
                                    border-left: none;
                                    border-right: none;
                                    color: var(--text-secondary);
                                    font-size: 11px;
                                    font-weight: 700;
                                    height: 38px;
                                    display: flex;
                                    align-items: center;
                                    padding: 0 8px;
                                    white-space: nowrap;
                                    user-select: none;
                                ">0/0</span>
                                <button type="button" id="search-prev-btn" style="
                                    background: rgba(255, 255, 255, 0.05);
                                    border: 1px solid var(--border-color);
                                    border-left: none;
                                    border-right: none;
                                    color: var(--text-secondary);
                                    height: 38px;
                                    width: 32px;
                                    cursor: pointer;
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    outline: none;
                                " disabled><i class="fa-solid fa-chevron-up" style="font-size: 11px;"></i></button>
                                <button type="button" id="search-next-btn" style="
                                    background: rgba(255, 255, 255, 0.05);
                                    border: 1px solid var(--border-color);
                                    border-left: none;
                                    border-radius: 0 8px 8px 0;
                                    color: var(--text-secondary);
                                    height: 38px;
                                    width: 32px;
                                    cursor: pointer;
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    outline: none;
                                " disabled><i class="fa-solid fa-chevron-down" style="font-size: 11px;"></i></button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Premium Court Category Tabs Menu -->
                @php
                    $groupName = $allGhanaLaw['gh_law_judgment_group_name'] ?? '';
                @endphp
                <div class="nav-underline-premium">
                    <a class="nav-link-premium {{ empty($groupName) || strtolower($groupName) === 'ghana' ? 'active' : '' }}" href="/judgement/Ghana">
                        <i class="fa-solid fa-gavel mr-2"></i> Case Laws
                    </a>
                    <a class="nav-link-premium {{ strtolower($groupName) === 'supreme-court' ? 'active' : '' }}" href="/judgement/1/Supreme-Court">
                        <i class="fa-solid fa-landmark mr-2"></i> Supreme Court
                    </a>
                    <a class="nav-link-premium {{ strtolower($groupName) === 'court-of-appeal' ? 'active' : '' }}" href="/judgement/3/Court-of-Appeal">
                        <i class="fa-solid fa-scale-balanced mr-2"></i> Court of Appeal
                    </a>
                    <a class="nav-link-premium {{ strtolower($groupName) === 'high-court' ? 'active' : '' }}" href="/judgement/2/High-Court">
                        <i class="fa-solid fa-building-columns mr-2"></i> High Court
                    </a>
                </div>
                <div style="height: 20px;"></div>

                <div class="premium-card">
                    <!-- Action Headers -->
                    <div class="reading-header-premium mb-4">
                        <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 10px; margin-bottom: 12px;">
                            <span class="continent-badge">{{ str_replace('-', ' ', strtoupper($allGhanaLaw['gh_law_judgment_group_name'])) }}</span>

                            <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
                                <button type="button" class="btn btn-custom-outline" data-toggle="modal" data-target="#viewCases">
                                    <i class="fa-solid fa-scale-balanced mr-1"></i> View {{ $allGhanaLaw['gh_law_judgment_group_name'] }} Cases
                                </button>
                                @php
                                    $isCaseBookmarked = false;
                                    if (auth()->check()) {
                                        $isCaseBookmarked = \App\UserBookmark::where('user_id', auth()->id())
                                            ->where(function($q) use ($allGhanaLaw) {
                                                $q->where('section_id', $allGhanaLaw['id'])
                                                  ->orWhere('user_section', auth()->id() . '_case_law_' . $allGhanaLaw['id'] . '_' . $allGhanaLaw['id']);
                                            })->exists();
                                    }
                                @endphp
                                <button type="button" 
                                        class="btn-bookmark-toggle {{ $isCaseBookmarked ? 'is-bookmarked' : '' }}" 
                                        data-act-title="{{ $allGhanaLaw['case_title'] }}" 
                                        data-act-section="Full Judgment" 
                                        data-section-id="{{ $allGhanaLaw['id'] }}" 
                                        data-act-id="{{ $allGhanaLaw['id'] }}" 
                                        data-act-group="Case Law" 
                                        data-doc-type="case_law" 
                                        data-page-url="/all_court_cases/{{ $allGhanaLaw['gh_law_judgment_group_name'] }}/{{ $allGhanaLaw['id'] }}"
                                        title="{{ $isCaseBookmarked ? 'Remove Bookmark' : 'Bookmark this case' }}"
                                        onclick="toggleBookmark(this)">
                                    <i class="{{ $isCaseBookmarked ? 'fa-solid' : 'fa-regular' }} fa-bookmark"></i>
                                </button>
                                <button type="button" class="btn btn-custom-outline" id="btnMaximizeWorkspace" onclick="toggleMaximizeWorkspace()" title="Maximize View (Toggle Header)">
                                    <i class="fa-solid fa-expand" id="maximizeIcon"></i>
                                </button>
                            </div>
                        </div>

                        <h1>{{ $allGhanaLaw['case_title'] }}</h1>
                        @if(!empty($allGhanaLaw['date']))
                            <span class="year-badge"><i class="fa-regular fa-calendar-check mr-1"></i> {{ $allGhanaLaw['date'] }}</span>
                        @endif
                        <div style="margin-top: 10px;">
                            @include('partials._adwoa_explain_button', [
                                'adwoaDocTitle' => $allGhanaLaw['case_title'] ?? 'Ghana Case Law',
                                'adwoaDocSection' => trim(($allGhanaLaw['court_name'] ?? '') . ' ' . ($allGhanaLaw['reference_number'] ?? '')),
                                'adwoaDocType' => 'case_law',
                                'adwoaDocLabel' => 'Summarize Case',
                                'adwoaDocExcerpt' => $allGhanaLaw['content'] ?? '',
                            ])
                        </div>
                    </div>

                    <!-- Preamble & Document Text Body -->
                    <div class="judgement_display">
                        <div class="content" id="constitution-reading-content">  
                            <!-- Court Name -->
                            <center class="mb-3">
                                <h5 class="lf-case-court-heading" style="color: var(--text-primary); font-size: 0.95rem; line-height: 1.45; font-weight: 700; letter-spacing: 0.3px;"><b>{!! $allGhanaLaw['court_name'] !!}</b></h5>
                            </center>
                            
                            <!-- Case Title Parties -->
                            <center class="mb-3">
                                <h6 class="lf-case-party-heading" style="color: var(--accent-light); font-size: 0.9rem; line-height: 1.45; font-weight: 700; margin-bottom: 2px;"><b>{!! $allGhanaLaw['case_title_1'] !!}</b></h6>
                                <label style="color: var(--gold); font-size: 0.85rem; font-weight: 700; margin: 2px 0;">vs.</label>
                                <h6 class="lf-case-party-heading" style="color: var(--accent-light); font-size: 0.9rem; line-height: 1.45; font-weight: 700; margin-top: 2px;"><b>{!! $allGhanaLaw['case_title_2'] !!}</b></h6>
                            </center>

                            <!-- Case Metadata Box -->
                            <div class="case-meta-box">
                                <div class="case-meta-item">
                                    <span class="case-meta-label">DATE:</span>
                                    <span class="case-meta-val">{{ $allGhanaLaw['date'] }}</span>
                                </div>
                                <div class="case-meta-item">
                                    <span class="case-meta-label">{{ $allGhanaLaw['case_type_name'] }}:</span>
                                    <span class="case-meta-val">{{ $allGhanaLaw['reference_number'] }}</span>
                                </div>
                                <div class="case-meta-item">
                                    <span class="case-meta-label">JUDGES:</span>
                                    <span class="case-meta-val">{{ $allGhanaLaw['coram'] }}</span>
                                </div>
                                <div class="case-meta-item">
                                    <span class="case-meta-label">LAWYERS:</span>
                                    <span class="case-meta-val">{!! $allGhanaLaw['counsellors'] !!}</span>
                                </div>
                            </div>
                            
                            <center class="mb-4">
                                <h6 class="alignment" style="color: var(--accent-light); font-weight: 800; letter-spacing: 1px;"><b>{{ $allGhanaLaw['judgement_type'] }}</b></h6>
                            </center>
                            <hr style="border-color: var(--border-color); margin-bottom: 24px;">
                            
                            <!-- Main Judgement Content HTML -->
                            <div class="judgement-body-content">
                                {!! $allGhanaLaw['content'] !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Sidebar: Advertisements, Search & Mobile Notes -->
            <div class="col-lg-3 transition-width collapsed-sidebar" id="right-sidebar-col">
                <div class="sidebar-sticky-wrap">
                    <!-- Mobile Drawer Close Header -->
                    <div class="mobile-drawer-header d-flex justify-content-between align-items-center mb-3 pb-2 d-lg-none" style="border-bottom: 1px solid var(--border-color);">
                        <span style="font-size: 14px; font-weight: 700; color: var(--text-primary); display: flex; align-items: center; gap: 8px;">
                            <i class="fa-solid fa-sliders text-primary"></i> Reader Tools & Notes
                        </span>
                        <button type="button" onclick="toggleRightSidebar()" title="Collapse Panel" style="background: rgba(255, 255, 255, 0.08); border: 1px solid var(--border-color); color: var(--text-primary); width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; outline: none;">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>

                    <!-- My Notes Panel & Reading Progress (SECOND - Mobile Only) -->
                    <div class="notes-card-sidebar mb-4 d-block d-lg-none" style="margin-top: 0;">
                        <!-- Reading Progress -->
                        <div class="reading-progress-wrap">
                            <div class="reading-progress-label">
                                Reading Progress <span id="progressPercent">0%</span>
                            </div>
                            <div class="reading-progress-track">
                                <div class="reading-progress-fill" id="progressFill"></div>
                            </div>
                        </div>

                        <div class="sidebar-divider"></div>

                        @guest
                            <div class="sidebar-divider"></div>
                            <div class="guest-notes-teaser-card" onclick="if(typeof openNotesGateModal==='function'){ openNotesGateModal(); }" style="margin-top: 12px; padding: 18px 14px; background: rgba(15, 23, 42, 0.6); border: 1px dashed rgba(15, 118, 110, 0.35); border-radius: 14px; text-align: center; cursor: pointer; transition: all 0.3s ease;">
                                <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(15, 118, 110, 0.12); color: #0f766e; display: inline-flex; align-items: center; justify-content: center; font-size: 18px; margin-bottom: 10px;">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </div>
                                <h5 style="color: #fff; font-size: 13.5px; font-weight: 700; margin-bottom: 6px;">Personal Notes & Annotations</h5>
                                <p style="color: #94a3b8; font-size: 11.5px; line-height: 1.5; margin-bottom: 14px;">
                                    Highlight key legal ratios and attach personal notes directly to judgment text.
                                </p>
                                <button type="button" style="width: 100%; padding: 8px 12px; background: linear-gradient(135deg, #0f766e 0%, #0d645d 100%); color: #070a13; font-weight: 700; font-size: 11.5px; border: none; border-radius: 8px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px;">
                                    <i class="fa-solid fa-lock" style="font-size: 10px;"></i> Unlock Notes Feature
                                </button>
                            </div>
                        @else
                            <!-- Notes Section Header -->
                            <div class="notes-section-header" style="display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <i class="fa-solid fa-pen-to-square"></i> MY NOTES
                                    <span class="notes-count-badge" id="notesCountBadge">0</span>
                                </div>
                                <button type="button" class="sidebar-collapse-btn" onclick="toggleRightSidebar()" title="Collapse Right Sidebar">
                                    <i class="fa-solid fa-chevron-right"></i>
                                </button>
                            </div>

                            <!-- Highlighted text preview -->
                            <div class="highlighted-text-preview" id="highlightedTextPreview" style="display: none;">
                                <span class="close-highlight" onclick="clearHighlightPreview()">&times;</span>
                                <span id="highlightedTextContent"></span>
                            </div>

                            <!-- Note textarea -->
                            <textarea class="note-textarea" id="noteTextarea" placeholder="Write your note here... Select text in the document and click 'Add Note' to attach it."></textarea>

                            <!-- Color picker -->
                            <div class="note-color-picker">
                                <label>Label</label>
                                <div class="color-dot active" data-color="yellow" onclick="selectNoteColor(this)"></div>
                                <div class="color-dot" data-color="blue" onclick="selectNoteColor(this)"></div>
                                <div class="color-dot" data-color="green" onclick="selectNoteColor(this)"></div>
                                <div class="color-dot" data-color="pink" onclick="selectNoteColor(this)"></div>
                                <div class="color-dot" data-color="purple" onclick="selectNoteColor(this)"></div>
                            </div>

                            <!-- Action buttons -->
                            <div class="note-actions">
                                <button class="btn-save-note" id="btnSaveNote" onclick="saveNote()">
                                    <i class="fa-solid fa-check mr-1"></i> Save Note
                                </button>
                                <button class="btn-clear-note" onclick="clearNoteForm()">Clear</button>
                            </div>

                            <!-- Login prompt (shown for guests on save attempt) -->
                            <div class="notes-login-prompt" id="notesLoginPrompt">
                                <p><i class="fa-solid fa-lock" style="margin-right:4px;"></i> Create an account to save your notes to your dashboard</p>
                                <a href="{{ route('login') }}" class="btn-login-prompt">Log In</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="btn-signup-prompt">Sign Up</a>
                                @endif
                            </div>

                            <div class="sidebar-divider"></div>

                            <!-- Saved notes list -->
                            <div class="notes-list" id="notesList">
                                <div class="notes-list-header">Saved Notes</div>

                                <!-- Search notes -->
                                <div class="notes-search-wrap">
                                    <i class="fa-solid fa-magnifying-glass"></i>
                                    <input type="text" class="notes-search-sidebar" id="sidebarNotesSearch" placeholder="Search saved notes..." oninput="filterSidebarNotes()">
                                </div>

                                <!-- Filter by color -->
                                <div class="notes-filter-tabs">
                                    <div class="notes-filter-tag active" data-filter="all" onclick="filterSidebarColor('all', this)">All</div>
                                    <div class="notes-filter-tag" data-filter="yellow" onclick="filterSidebarColor('yellow', this)">Yellow</div>
                                    <div class="notes-filter-tag" data-filter="blue" onclick="filterSidebarColor('blue', this)">Blue</div>
                                    <div class="notes-filter-tag" data-filter="green" onclick="filterSidebarColor('green', this)">Green</div>
                                    <div class="notes-filter-tag" data-filter="pink" onclick="filterSidebarColor('pink', this)">Pink</div>
                                    <div class="notes-filter-tag" data-filter="purple" onclick="filterSidebarColor('purple', this)">Purple</div>
                                </div>

                                <!-- Scroll viewport -->
                                <div class="notes-container-scroll">
                                    <div id="notesContainer">
                                        <!-- Notes loaded via AJAX -->
                                    </div>
                                </div>
                            </div>
                        @endguest
                    </div>

                    <!-- Advertisement Module -->
                    <div class="premium-card p-0" style="overflow: hidden;">
                        @include('ads.small_ads_image_main_page')
                </div>
            </div>
        </div>

        <!-- Mobile Right Sidebar Backdrop -->
        <div id="right-sidebar-backdrop" onclick="toggleRightSidebar()" style="display: none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(0,0,0,0.5); backdrop-filter: blur(4px); z-index: 999;"></div>

        <!-- Floating Word Finder Pill Button -->
        <button type="button" class="floating-word-finder-pill" id="word-search-trigger" onclick="toggleWordSearchCard()" title="Word Finder (Click to open)">
            <i class="fa-solid fa-magnifying-glass"></i>
        </button>
    </div>
    </div>
    <!-- End Main Scrollable Wrapper -->

    <!-- Case Selector Modal -->
    <div class="modal fade" id="viewCases" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"><i class="fa-solid fa-gavel mr-2 text-primary"></i> Select Case in {{ $allGhanaLaw['gh_law_judgment_group_name'] }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true" style="color:#fff;">&times;</span>
                    </button>
                </div>
                <div class="modal-body text-left">
                    <table class="table-premium table table-striped" id="datatable">
                        <thead>
                            <tr>
                                <th>Case Laws Title</th>
                                <th>Ref No.</th>
                                <th>Year</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($allGhanaLaws as $law)
                                <tr>
                                    <td>
                                        <a href="/judgement/Ghana/{{ $law->gh_law_judgment_group_name }}/{{ $law->id }}">
                                            {{ $law->case_title }}
                                        </a>
                                    </td>
                                    <td>{{ $law->reference_number }}</td>
                                    <td>{{ $law->year }}</td>
                                </tr>
                            @endforeach 
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>



    <!-- Back to top floating button -->
    <a id="back-to-top" href="#" class="back-to-top">
        <i class="fa-solid fa-arrow-up"></i>
    </a>

    <!-- Scripts -->
    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js" integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js" integrity="sha384-B4gt1jrGC7Jh4AgTPSdUtOBvfO8shuf57BaghqFfPlYxofvL8/KUEfYiJOMMV+rV" crossorigin="anonymous"></script>
    <script src="{{ asset('js/offcanvas.js') }}"></script>
    <script src="{{ asset('js/myscript.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.js"></script>

    <script>
        $(document).ready(function(){
            $('#viewCases').appendTo('body');
            $('#datatable').DataTable({
                "pageLength": 10,
                "ordering": true,
                "responsive": true
            });

            // back-to-top scroll animation
            $(document).on('click', '#back-to-top', function (e) {
                e.preventDefault();
                var mainScrollable = document.querySelector('.main-wrapper-scrollable');
                if (mainScrollable) {
                    mainScrollable.scrollTo({ top: 0, behavior: 'smooth' });
                }
                window.scrollTo({ top: 0, behavior: 'smooth' });
                document.documentElement.scrollTo({ top: 0, behavior: 'smooth' });
                document.body.scrollTo({ top: 0, behavior: 'smooth' });
                $('body,html,.main-wrapper-scrollable').animate({ scrollTop: 0 }, 400);
            });

            // Disable copy paste on document body
            $('body').bind('cut copy paste', function (e) {
                e.preventDefault();
            });

            // Close user dropdown on click outside
            document.addEventListener('click', (e) => {
                const dropdown = document.getElementById('userDropdown');
                if (dropdown && !dropdown.contains(e.target)) {
                    dropdown.classList.remove('active');
                }
            });

            // Premium document word search highlighting and navigation
            let currentIndex = -1;
            let highlights = [];
            let originalHTML = "";
            const contentArea = document.getElementById('constitution-reading-content');
            if (contentArea) {
                originalHTML = contentArea.innerHTML;
            }
            
            const searchInput = document.getElementById('document-search-input');
            const prevBtn = document.getElementById('search-prev-btn');
            const nextBtn = document.getElementById('search-next-btn');
            const clearBtn = document.getElementById('search-clear-btn');
            const countLabel = document.getElementById('document-search-count');
            
            if (searchInput && prevBtn && nextBtn && countLabel) {
                searchInput.addEventListener('input', function() {
                    performSearch(searchInput.value.trim());
                    if (clearBtn) {
                        clearBtn.style.display = searchInput.value.length > 0 ? 'flex' : 'none';
                    }
                });

                searchInput.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        if (e.shiftKey) {
                            prevBtn.click();
                        } else {
                            nextBtn.click();
                        }
                    }
                });
                
                if (clearBtn) {
                    clearBtn.addEventListener('click', function() {
                        searchInput.value = '';
                        performSearch('');
                        clearBtn.style.display = 'none';
                        searchInput.focus();
                    });
                }
                
                prevBtn.addEventListener('click', function() {
                    if (highlights.length > 0) {
                        currentIndex = (currentIndex - 1 + highlights.length) % highlights.length;
                        navigateToHighlight();
                    }
                });
                
                nextBtn.addEventListener('click', function() {
                    if (highlights.length > 0) {
                        currentIndex = (currentIndex + 1) % highlights.length;
                        navigateToHighlight();
                    }
                });
            }
            
            function performSearch(query) {
                if (!contentArea) return;
                
                contentArea.innerHTML = originalHTML;
                currentIndex = -1;
                highlights = [];
                
                if (!query || query.length < 2) {
                    countLabel.textContent = "0/0";
                    prevBtn.disabled = true;
                    nextBtn.disabled = true;
                    return;
                }
                
                const nodes = [];
                const walker = document.createTreeWalker(contentArea, NodeFilter.SHOW_TEXT, null, false);
                while (walker.nextNode()) {
                    nodes.push(walker.currentNode);
                }
                
                const searchRegex = new RegExp('(' + escapeRegExp(query) + ')', 'gi');
                const testRegex = new RegExp(escapeRegExp(query), 'i');
                
                nodes.forEach(node => {
                    const text = node.nodeValue;
                    if (text && testRegex.test(text)) {
                        if (node.parentNode) {
                            const span = document.createElement('span');
                            span.innerHTML = text.replace(searchRegex, '<mark class="search-highlight">$1</mark>');
                            node.parentNode.replaceChild(span, node);
                        }
                    }
                });
                
                highlights = contentArea.querySelectorAll('.search-highlight');
                
                if (highlights.length > 0) {
                    currentIndex = 0;
                    countLabel.textContent = `1/${highlights.length}`;
                    prevBtn.disabled = false;
                    nextBtn.disabled = false;
                    navigateToHighlight();
                } else {
                    countLabel.textContent = "0/0";
                    prevBtn.disabled = true;
                    nextBtn.disabled = true;
                }
            }
            
            function escapeRegExp(string) {
                return string.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
            }
            
            function navigateToHighlight() {
                highlights.forEach(h => {
                    h.classList.remove('active-highlight');
                    h.style.background = 'rgba(234, 179, 8, 0.35)';
                    h.style.color = '#fff';
                });
                
                if (currentIndex >= 0 && currentIndex < highlights.length) {
                    const active = highlights[currentIndex];
                    active.classList.add('active-highlight');
                    active.style.background = '#eab308';
                    active.style.color = '#0b0f17';
                    
                    countLabel.textContent = `${currentIndex + 1}/${highlights.length}`;
                    
                    setTimeout(function() {
                        active.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center',
                            inline: 'nearest'
                        });
                        
                        const scrollContainer = document.querySelector('.main-wrapper-scrollable');
                        if (scrollContainer && scrollContainer.scrollHeight > scrollContainer.clientHeight) {
                            const containerRect = scrollContainer.getBoundingClientRect();
                            const activeRect = active.getBoundingClientRect();
                            const targetTop = scrollContainer.scrollTop + (activeRect.top - containerRect.top) - (containerRect.height / 2);
                            scrollContainer.scrollTo({
                                top: Math.max(0, targetTop),
                                behavior: 'smooth'
                            });
                        }
                    }, 40);
                }
            }

            // Auto-fill Word Finder and scroll to matching term from URL parameter (e.g. ?search_text=criminal)
            const urlParams = new URLSearchParams(window.location.search);
            const initialSearchTerm = urlParams.get('search_text') || urlParams.get('search') || urlParams.get('query') || urlParams.get('highlight');
            if (initialSearchTerm && searchInput) {
                const cleanTerm = initialSearchTerm.trim();
                if (cleanTerm.length > 0) {
                    searchInput.value = cleanTerm;
                    if (clearBtn) {
                        clearBtn.style.display = 'flex';
                    }
                    setTimeout(function() {
                        performSearch(cleanTerm);
                    }, 300);
                }
            }
        });
    </script>

    <!-- Notes & Reader Tools JS -->
    <script>
    var selectedNoteColor = 'yellow';

    function selectNoteColor(el) {
        document.querySelectorAll('.color-dot').forEach(d => d.classList.remove('active'));
        el.classList.add('active');
        selectedNoteColor = el.getAttribute('data-color');
    }

    // ============================================
    // SAVE NOTE
    // ============================================
    function saveNote() {
        var noteTextarea = document.getElementById('noteTextarea');
        var noteContent = noteTextarea ? noteTextarea.value.trim() : '';
        if (!noteContent) {
            showToast('Please write a note first.', 'error');
            if (noteTextarea) noteTextarea.focus();
            return;
        }

        var btn = document.getElementById('btnSaveNote');
        if (btn && btn.disabled) return;
        
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-1"></i> Saving...';
        }

        var highlightedText = '';
        var previewEl = document.getElementById('highlightedTextPreview');
        if (previewEl && previewEl.style.display !== 'none') {
            var contentEl = document.getElementById('highlightedTextContent');
            highlightedText = contentEl ? contentEl.textContent : '';
        }

        var documentTitle = '{{ $allGhanaLaw["case_title"] ?? "Case Law" }}';
        var sectionText = '{{ $allGhanaLaw["gh_law_judgment_group_name"] ?? "" }}';
        $.ajax({
            url: '/notes/save',
            type: 'POST',
            timeout: 8000,
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') || '{{ csrf_token() }}' },
            data: {
                _token: $('meta[name="csrf-token"]').attr('content') || '{{ csrf_token() }}',
                document_type: 'case_law',
                document_id: '{{ $allGhanaLaw["id"] ?? 0 }}',
                document_title: documentTitle,
                highlighted_text: highlightedText,
                note_content: noteContent,
                note_color: selectedNoteColor,
                article_section: sectionText,
                page_url: window.location.pathname + window.location.hash
            },
            success: function(response) {
                if (response && response.success) {
                    try {
                        var container = document.getElementById('notesContainer');
                        if (container && response.note) {
                            var card = createNoteCardElement(response.note);
                            container.insertBefore(card, container.firstChild);
                        }
                        clearNoteForm();
                        updateNotesCount(1);
                    } catch (e) {
                        console.error('Error updating notes UI:', e);
                    }
                    showToast('Note saved!', 'success');
                    if (btn) {
                        btn.innerHTML = '<i class="fa-solid fa-check mr-1"></i> Saved!';
                        setTimeout(function() {
                            btn.innerHTML = '<i class="fa-solid fa-check mr-1"></i> Save Note';
                            btn.disabled = false;
                        }, 1200);
                    }
                } else {
                    showToast(response ? response.message : 'Failed to save note.', 'error');
                    if (btn) {
                        btn.disabled = false;
                        btn.innerHTML = '<i class="fa-solid fa-check mr-1"></i> Save Note';
                    }
                }
            },
            error: function(xhr, status, error) {
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fa-solid fa-check mr-1"></i> Save Note';
                }
                if (status === 'timeout') {
                    showToast('Request timed out. Please try again.', 'error');
                } else if (xhr && xhr.status === 401) {
                    showToast('Please log in to save notes.', 'info');
                } else if (xhr && xhr.status === 422) {
                    showToast('Please fill in all required fields.', 'error');
                } else {
                    showToast('Failed to save note.', 'error');
                }
            },
            complete: function() {
                setTimeout(function() {
                    if (btn && btn.disabled && btn.innerHTML.indexOf('Saving') !== -1) {
                        btn.disabled = false;
                        btn.innerHTML = '<i class="fa-solid fa-check mr-1"></i> Save Note';
                    }
                }, 1500);
            }
        });
    }

    function clearNoteForm() {
        var textarea = document.getElementById('noteTextarea');
        if (textarea) textarea.value = '';
        clearHighlightPreview();
    }

    function clearHighlightPreview() {
        var preview = document.getElementById('highlightedTextPreview');
        if (preview) preview.style.display = 'none';
        var content = document.getElementById('highlightedTextContent');
        if (content) content.textContent = '';
    }

    $(document).ready(function() {
        @auth
        $.ajax({
            url: '/notes/document',
            type: 'GET',
            data: { page_url: window.location.pathname },
            success: function(response) {
                if (response.notes && response.notes.length > 0) {
                    var container = document.getElementById('notesContainer');
                    response.notes.forEach(function(note) {
                        var card = createNoteCardElement(note);
                        container.appendChild(card);
                    });
                    document.getElementById('notesCountBadge').textContent = response.notes.length;
                }
            }
        });
        @endauth

        function updateScrollProgress() {
            var containers = document.querySelectorAll('.main-wrapper-scrollable, .workspace-body, .split-panel-body, #display_content, .reader-container, body, html');
            var scrollTop = 0;
            var scrollHeight = 0;
            var clientHeight = 0;

            containers.forEach(function(el) {
                if (el.scrollHeight > el.clientHeight && el.clientHeight > 0) {
                    if (el.scrollTop > scrollTop || scrollTop === 0) {
                        scrollTop = el.scrollTop;
                        scrollHeight = el.scrollHeight;
                        clientHeight = el.clientHeight;
                    }
                }
            });

            if (scrollHeight === 0 || clientHeight === 0) {
                scrollTop = window.pageYOffset || document.documentElement.scrollTop || document.body.scrollTop || 0;
                clientHeight = window.innerHeight || document.documentElement.clientHeight || 0;
                scrollHeight = document.documentElement.scrollHeight || document.body.scrollHeight || 0;
            }

            var maxScroll = scrollHeight - clientHeight;
            var progress = maxScroll > 0 ? Math.round((scrollTop / maxScroll) * 100) : 0;
            progress = Math.min(100, Math.max(0, progress));

            document.querySelectorAll('[id="progressFill"]').forEach(function(el) {
                el.style.width = progress + '%';
            });
            document.querySelectorAll('[id="progressPercent"]').forEach(function(el) {
                el.textContent = progress + '%';
            });

            var backToTopBtn = document.getElementById('back-to-top');
            if (backToTopBtn) {
                backToTopBtn.style.display = (scrollTop > 100) ? 'flex' : 'none';
            }
        }

        window.addEventListener('scroll', updateScrollProgress, true);
        document.addEventListener('scroll', updateScrollProgress, true);
        setInterval(updateScrollProgress, 250);
        updateScrollProgress();
    });

    function createNoteCardElement(note) {
        var card = document.createElement('div');
        card.className = 'note-card';
        card.setAttribute('data-color', note.note_color);
        card.setAttribute('data-note-id', note.id);

        var html = '';
        if (note.highlighted_text) {
            html += '<div class="note-card-quote">"' + escapeHtml(note.highlighted_text) + '"</div>';
        }
        html += '<div class="note-card-content" onclick="toggleNoteCardExpand(this)">' + escapeHtml(note.note_content) + '</div>';

        var isLong = note.note_content.length > 70 || (note.highlighted_text && note.highlighted_text.length > 70);
        if (isLong) {
            html += '<div class="note-card-expand-indicator" onclick="toggleNoteCardExpand(this)">Read More</div>';
        }

        html += '<div class="note-card-meta">';
        html += '<span>' + (note.article_section ? escapeHtml(note.article_section.substring(0, 30)) : '') + ' · ' + note.created_at + '</span>';
        html += '<i class="fa-solid fa-trash-can note-card-delete" onclick="deleteNote(' + note.id + ', this)" title="Delete note"></i>';
        html += '</div>';
        card.innerHTML = html;
        return card;
    }

    function toggleNoteCardExpand(el) {
        var card = el.closest('.note-card');
        card.classList.toggle('expanded');
        var indicator = card.querySelector('.note-card-expand-indicator');
        if (indicator) {
            indicator.textContent = card.classList.contains('expanded') ? 'Read Less' : 'Read More';
        }
    }

    function deleteNote(noteId, el) {
        if (!confirm('Delete this note?')) return;
        $.ajax({
            url: '/notes/' + noteId,
            type: 'DELETE',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(response) {
                if (response.success) {
                    var card = el.closest('.note-card');
                    card.style.opacity = '0';
                    card.style.transform = 'translateX(20px)';
                    card.style.transition = 'all 0.3s ease';
                    setTimeout(function() { card.remove(); updateNotesCount(-1); applySidebarFilters(); }, 300);
                    showToast('Note deleted.', 'success');
                }
            },
            error: function() { showToast('Failed to delete note.', 'error'); }
        });
    }

    function updateNotesCount(delta) {
        var badge = document.getElementById('notesCountBadge');
        var count = parseInt(badge.textContent) + delta;
        badge.textContent = Math.max(0, count);
    }

    var activeSidebarColorFilter = 'all';
    function filterSidebarColor(color, el) {
        document.querySelectorAll('.notes-filter-tag').forEach(tag => tag.classList.remove('active'));
        el.classList.add('active');
        activeSidebarColorFilter = color;
        applySidebarFilters();
    }

    function filterSidebarNotes() { applySidebarFilters(); }

    function applySidebarFilters() {
        var searchVal = document.getElementById('sidebarNotesSearch').value.toLowerCase();
        var cards = document.querySelectorAll('#notesContainer .note-card');
        var visibleCount = 0;
        cards.forEach(function(card) {
            var colorMatch = (activeSidebarColorFilter === 'all' || card.getAttribute('data-color') === activeSidebarColorFilter);
            var searchMatch = !searchVal || card.textContent.toLowerCase().indexOf(searchVal) !== -1;
            card.style.display = (colorMatch && searchMatch) ? 'block' : 'none';
            if (colorMatch && searchMatch) visibleCount++;
        });
        var emptyMsg = document.getElementById('sidebarNotesEmptyFilter');
        if (visibleCount === 0 && cards.length > 0) {
            if (!emptyMsg) {
                emptyMsg = document.createElement('div');
                emptyMsg.id = 'sidebarNotesEmptyFilter';
                emptyMsg.style.cssText = 'text-align:center;padding:12px;color:var(--text-muted);font-size:11px;';
                emptyMsg.innerHTML = '<i class="fa-solid fa-filter-circle-xmark" style="font-size:16px;margin-bottom:6px;display:block;opacity:0.5;"></i>No matching notes';
                document.getElementById('notesContainer').appendChild(emptyMsg);
            }
        } else if (emptyMsg) { emptyMsg.remove(); }
    }

    var currentSelection = '';

    function checkTextSelection(e) {
        var tooltip = document.getElementById('textSelectTooltip');
        if (!tooltip) return;

        // If clicking inside tooltip buttons, do not process hide logic
        if (e && e.target) {
            var targetEl = (e.target.nodeType === 3) ? e.target.parentElement : e.target;
            if (targetEl && tooltip.contains(targetEl)) {
                return;
            }
        }

        setTimeout(function() {
            var sel = window.getSelection();
            if (!sel || sel.rangeCount === 0 || sel.isCollapsed) {
                tooltip.style.display = 'none';
                return;
            }

            var text = sel.toString().trim();
            if (text.length < 2) {
                tooltip.style.display = 'none';
                return;
            }

            var targetNode = sel.anchorNode || sel.focusNode;
            if (!targetNode) {
                tooltip.style.display = 'none';
                return;
            }

            var anchorEl = (targetNode.nodeType === 3) ? targetNode.parentElement : targetNode;
            if (!anchorEl) {
                tooltip.style.display = 'none';
                return;
            }

            // Container matching - match reading pane or article element
            var container = anchorEl.closest('.judgement_display, #display_content, .workspace-main, .article-card, .content, .reader-container, .main-content-area, .judgment-content, #middle-content-col');
            var isIgnored = anchorEl.closest('input, textarea, select, .toc-sidebar, .notes-card-sidebar, .right-sidebar, #right-sidebar-col, #left-sidebar-col');

            if (!container || isIgnored) {
                tooltip.style.display = 'none';
                return;
            }

            currentSelection = text;
            try {
                var range = sel.getRangeAt(0);
                var clientRects = range.getClientRects();
                var rect = (clientRects && clientRects.length > 0) ? clientRects[0] : range.getBoundingClientRect();

                if (rect && (rect.width > 0 || rect.height > 0)) {
                    var topPos = Math.round(rect.top - 48);
                    if (topPos < 10) topPos = Math.round(rect.bottom + 8);
                    
                    var leftPos = Math.max(10, Math.min(Math.round(rect.left + (rect.width / 2) - 100), window.innerWidth - 230));

                    tooltip.style.position = 'fixed';
                    tooltip.style.top = topPos + 'px';
                    tooltip.style.left = leftPos + 'px';
                    tooltip.style.display = 'flex';
                    tooltip.style.zIndex = '999999';
                } else {
                    tooltip.style.display = 'none';
                }
            } catch (err) {
                tooltip.style.display = 'none';
            }
        }, 10);
    }

    document.addEventListener('mouseup', checkTextSelection);
    document.addEventListener('keyup', checkTextSelection);
    document.addEventListener('touchend', checkTextSelection);

    // Hide tooltip on scroll, re-evaluate when scroll stops
    var scrollHideTimer = null;
    document.addEventListener('scroll', function() {
        var tooltip = document.getElementById('textSelectTooltip');
        if (tooltip && tooltip.style.display !== 'none') {
            tooltip.style.display = 'none';
            clearTimeout(scrollHideTimer);
            scrollHideTimer = setTimeout(function() {
                checkTextSelection();
            }, 150);
        }
    }, true);

    function addNoteFromSelection() {
        if (!currentSelection) return;
        if (window.innerWidth <= 991 && rightSidebarCollapsed) {
            toggleRightSidebar();
        }
        var contentEl = document.getElementById('highlightedTextContent');
        if (contentEl) contentEl.textContent = currentSelection.substring(0, 500);
        var previewEl = document.getElementById('highlightedTextPreview');
        if (previewEl) previewEl.style.display = 'block';
        var noteTextarea = document.getElementById('noteTextarea');
        if (noteTextarea) noteTextarea.focus();
        var tooltip = document.getElementById('textSelectTooltip');
        if (tooltip) tooltip.style.display = 'none';
        var sidebar = document.querySelector('.notes-card-sidebar');
        if (sidebar) sidebar.scrollIntoView({ behavior: 'smooth', block: 'start' });
        showToast('Text attached to note!', 'info');
    }

    function copySelection() {
        if (!currentSelection) return;
        navigator.clipboard.writeText(currentSelection);
        var tooltip = document.getElementById('textSelectTooltip');
        if (tooltip) tooltip.style.display = 'none';
        showToast('Text copied!', 'success');
    }

    function citeSelection() {
        if (!currentSelection) return;
        var documentTitle = '{{ $allGhanaLaw["case_title"] ?? "Case Law" }}';
        var cite = currentSelection + '\n\n— ' + documentTitle + ' (Legals Forum)';
        navigator.clipboard.writeText(cite);
        var tooltip = document.getElementById('textSelectTooltip');
        if (tooltip) tooltip.style.display = 'none';
        showToast('Citation copied!', 'success');
    }

    function escapeHtml(text) {
        if (!text) return '';
        var div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    var toastTimeout;
    function showToast(message, type) {
        var toast = document.getElementById('toastNotification');
        if (!toast) return;
        var toastText = document.getElementById('toastText');
        var toastIcon = toast.querySelector('.toast-icon');
        if (toastText) toastText.textContent = message;
        if (toastIcon) {
            toastIcon.className = 'toast-icon fa-solid ' + (type === 'error' ? 'fa-circle-xmark text-danger' : (type === 'info' ? 'fa-circle-info text-info' : 'fa-check-circle text-success'));
        }
        toast.classList.add('show');
        clearTimeout(toastTimeout);
        toastTimeout = setTimeout(function() {
            toast.classList.remove('show');
        }, 2500);
    }

    window.toggleWordSearchCard = function() {
        var searchCard = document.getElementById('word-search-card');
        var searchTrigger = document.getElementById('word-search-trigger');
        if (!searchCard) return;
        if (searchCard.style.display === 'none' || getComputedStyle(searchCard).display === 'none') {
            searchCard.style.display = 'block';
            if (searchTrigger) searchTrigger.style.display = 'none';
            if (window.innerWidth > 991) {
                var input = document.getElementById('document-search-input');
                if (input) input.focus();
            }
        } else {
            searchCard.style.display = 'none';
            if (searchTrigger) searchTrigger.style.display = 'flex';
        }
    };

    var leftSidebarCollapsed = false;
    var rightSidebarCollapsed = false;

    document.addEventListener('DOMContentLoaded', function() {
        if (window.innerWidth <= 991) {
            rightSidebarCollapsed = true;
            var sidebar = document.getElementById('right-sidebar-col');
            var expandBtn = document.getElementById('expand-right-btn');
            if (sidebar) {
                sidebar.classList.add('collapsed-sidebar');
                sidebar.classList.remove('open');
            }
            if (expandBtn) expandBtn.style.display = 'flex';
        } else {
            rightSidebarCollapsed = false;
            var sidebar = document.getElementById('right-sidebar-col');
            var expandBtn = document.getElementById('expand-right-btn');
            if (sidebar) {
                sidebar.classList.remove('collapsed-sidebar', 'open');
            }
            if (expandBtn) expandBtn.style.display = 'none';
        }
        updateMiddleColumnWidth();
    });

    window.toggleLeftSidebar = function() {
        leftSidebarCollapsed = !leftSidebarCollapsed;
        var sidebar = document.getElementById('left-sidebar-col');
        var expandBtn = document.getElementById('expand-left-btn');
        
        if (sidebar) {
            if (leftSidebarCollapsed) {
                sidebar.classList.add('collapsed-sidebar');
                if (expandBtn) expandBtn.style.display = 'flex';
            } else {
                sidebar.classList.remove('collapsed-sidebar');
                if (expandBtn) expandBtn.style.display = 'none';
            }
        }
        updateMiddleColumnWidth();
    };

    window.toggleRightSidebar = function() {
        rightSidebarCollapsed = !rightSidebarCollapsed;
        var sidebar = document.getElementById('right-sidebar-col');
        var expandBtn = document.getElementById('expand-right-btn');
        var backdrop = document.getElementById('right-sidebar-backdrop');
        var searchTrigger = document.getElementById('word-search-trigger');
        var backToTopBtn = document.getElementById('back-to-top');
        
        if (rightSidebarCollapsed) {
            if (sidebar) {
                sidebar.classList.add('collapsed-sidebar');
                sidebar.classList.remove('open');
            }
            if (expandBtn) expandBtn.style.display = 'flex';
            if (backdrop) backdrop.style.display = 'none';
            var searchCard = document.getElementById('word-search-card');
            if (searchTrigger && (!searchCard || searchCard.style.display === 'none' || getComputedStyle(searchCard).display === 'none')) {
                searchTrigger.style.display = 'flex';
            }
            if (backToTopBtn && window.scrollY > 300) {
                backToTopBtn.style.display = 'flex';
            }
        } else {
            if (sidebar) {
                sidebar.classList.remove('collapsed-sidebar');
                sidebar.classList.add('open');
            }
            if (expandBtn) expandBtn.style.display = 'none';
            if (backdrop && window.innerWidth <= 991) backdrop.style.display = 'block';
            if (searchTrigger) searchTrigger.style.display = 'none';
            if (backToTopBtn && window.innerWidth <= 991) backToTopBtn.style.display = 'none';
        }
        updateMiddleColumnWidth();
    };

    window.updateMiddleColumnWidth = function() {
        var middleCol = document.getElementById('middle-content-col');
        if (!middleCol) return;
        middleCol.classList.remove('col-lg-6', 'col-lg-9', 'col-lg-12');
        
        var leftWidth = leftSidebarCollapsed ? 0 : 3;
        var rightWidth = rightSidebarCollapsed ? 0 : 3;
        var middleWidth = 12 - leftWidth - rightWidth;
             middleCol.classList.add('col-lg-' + middleWidth);
    };

    function toggleMaximizeWorkspace() {
        const body = document.body;
        body.classList.toggle('workspace-maximized');
        
        const btn = document.getElementById('btnMaximizeWorkspace');
        if (btn) {
            if (body.classList.contains('workspace-maximized')) {
                btn.innerHTML = `<i class="fa-solid fa-compress" id="maximizeIcon"></i>`;
                btn.classList.add('active');
            } else {
                btn.innerHTML = `<i class="fa-solid fa-expand" id="maximizeIcon"></i>`;
                btn.classList.remove('active');
            }
        }

        if (body.classList.contains('workspace-maximized')) {
            if (document.documentElement.requestFullscreen) {
                document.documentElement.requestFullscreen().catch(() => {});
            }
        } else {
            if (document.exitFullscreen && document.fullscreenElement) {
                document.exitFullscreen().catch(() => {});
            }
        }
    }

    document.addEventListener('fullscreenchange', () => {
        const body = document.body;
        const btn = document.getElementById('btnMaximizeWorkspace');
        if (!document.fullscreenElement) {
            body.classList.remove('workspace-maximized');
            if (btn) {
                btn.innerHTML = `<i class="fa-solid fa-expand" id="maximizeIcon"></i>`;
                btn.classList.remove('active');
            }
        }
    });
    </script>

    <!-- Floating Expand Buttons -->
    <button class="floating-expand-btn" id="expand-left-btn" onclick="toggleLeftSidebar()" title="Expand Left Sidebar">
        <i class="fa-solid fa-chevron-right"></i>
    </button>
    <button class="sidebar-restore-btn right-restore" id="expand-right-btn" onclick="toggleRightSidebar()" title="Reader Tools & Notes (Click to open)">
        <i class="fa-solid fa-feather-pointed" style="font-size: 11px;"></i>
        <span style="font-size: 9px; font-weight: 800; letter-spacing: 1px; writing-mode: vertical-rl; transform: rotate(180deg);">NOTES</span>
    </button>

    <!-- Floating Text Selection Tooltip -->
    <div class="text-select-tooltip" id="textSelectTooltip">
        <button onclick="addNoteFromSelection()"><i class="fa-solid fa-pen"></i> Note</button>
        <span class="tooltip-divider"></span>
        <button onclick="copySelection()"><i class="fa-regular fa-copy"></i> Copy</button>
        <span class="tooltip-divider"></span>
        <button onclick="citeSelection()"><i class="fa-solid fa-quote-left"></i> Cite</button>
    </div>

    <!-- Toast Notification -->
    <div class="toast-notification" id="toastNotification">
        <div class="toast-content">
            <i class="toast-icon fa-solid fa-circle-check"></i>
            <span class="toast-text" id="toastText"></span>
        </div>
    </div>
    @include('partials._bookmark_script')
  @include('partials._premium_guest_gate')
@include('partials._advertise_modal')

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
