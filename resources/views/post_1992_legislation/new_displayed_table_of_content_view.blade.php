@php
    // Unify active act variable
    if (isset($allPost1992Act)) {
        $activeAct = $allPost1992Act;
        $documentType = 'post_1992_legislation';
    } elseif (isset($regulationAct)) {
        $activeAct = $regulationAct;
        $documentType = 'regulation';
    } elseif (isset($allConstitutionalAct)) {
        $activeAct = $allConstitutionalAct;
        $documentType = 'constitutional';
    } elseif (isset($allExecutiveAct)) {
        $activeAct = $allExecutiveAct;
        $documentType = 'executive';
    } elseif (isset($amendedAct)) {
        $activeAct = $amendedAct;
        $documentType = 'amendment_act';
    } elseif (isset($amendedRegulationAct)) {
        $activeAct = $amendedRegulationAct;
        $documentType = 'amendment_regulation';
    }

    // Unify active articles variable
    if (isset($allPost1992Articles)) {
        $activeArticles = $allPost1992Articles;
    } elseif (isset($allRegulationArticles)) {
        $activeArticles = $allRegulationArticles;
    } elseif (isset($allConstitutionalArticles)) {
        $activeArticles = $allConstitutionalArticles;
    } elseif (isset($allExecutiveArticles)) {
        $activeArticles = $allExecutiveArticles;
    } elseif (isset($allAmendedArticles)) {
        $activeArticles = $allAmendedArticles;
    } elseif (isset($allAmendedRegulationArticles)) {
        $activeArticles = $allAmendedRegulationArticles;
    }

    $actGroup = '';
    if (isset($activeAct['post_group'])) {
        $actGroup = $activeAct['post_group'];
    } elseif (isset($activeAct['group'])) {
        $actGroup = $activeAct['group'];
    } elseif (isset($activeAct['constitutional_group'])) {
        $actGroup = $activeAct['constitutional_group'];
    } elseif (isset($activeAct['executive_group'])) {
        $actGroup = $activeAct['executive_group'];
    } elseif (isset($activeAct['act_category'])) {
        $actGroup = $activeAct['act_category'];
    } elseif (isset($activeAct['post_category'])) {
        $actGroup = $activeAct['post_category'];
    }

    $prevClass = 'previous_content_pre_act';
    $nextClass = 'next_content_pre_act';
    if (isset($documentType)) {
        switch ($documentType) {
            case 'post_1992_legislation':
                $prevClass = 'previous_content_act';
                $nextClass = 'next_content_act';
                break;
            case 'regulation':
                $prevClass = 'previous_content_regulation';
                $nextClass = 'next_content_regulation';
                break;
            case 'constitutional':
                $prevClass = 'previous_constitutional_acts';
                $nextClass = 'next_constitutional_acts';
                break;
            case 'executive':
                $prevClass = 'previous_executive_acts';
                $nextClass = 'next_executive_acts';
                break;
            case 'amendment_act':
                $prevClass = 'previous_amended_under_act';
                $nextClass = 'next_amended_under_act';
                break;
            case 'amendment_regulation':
                $prevClass = 'previous_amendment_under_regulation';
                $nextClass = 'next_amendment_under_regulation';
                break;
        }
    }
@endphp
<!doctype html>
<html lang="en" style="background-color:#060a13;">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1.0, user-scalable=no, shrink-to-fit=no">
    <meta name="description" content="Read and search the Post-1992 Legislation {{ $activeAct['title'] }} on Legals Forum.">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ucwords(strtolower($activeAct['title']))}} — Legals Forum</title>

    <!-- Bootstrap core CSS -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.css">

    <!-- Favicons -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('logo/favicon/apple-touch-icon.png') }}?v=gavel">
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo/favicon/favicon.svg') }}?v=gavel">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('logo/favicon/favicon-32x32.png') }}?v=gavel">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('logo/favicon/favicon-16x16.png') }}?v=gavel">
    <link rel="manifest" href="{{ asset('logo/favicon/site.webmanifest') }}?v=gavel">

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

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
            height: 100vh;
            min-height: 100vh;
            overflow: hidden;
            padding-top: 0;
        }

        /* ============================================
           PREMIUM FIXED NAVIGATION BAR
           ============================================ */
        /* Font-family isolation to prevent font changes from loaded articles */
        .nav-wrap,
        .nav-wrap *,
        .nav-menu-links-premium,
        .nav-menu-links-premium *,
        .nav-link-btn,
        .nav-link-btn *,
        .nav-dropdown-menu,
        .nav-dropdown-menu a,
        .continent-nav-wrap,
        .continent-nav-wrap * {
            font-family: var(--font) !important;
        }
        .nav-wrap i.fa,
        .nav-wrap i.fa-solid,
        .nav-wrap i.fa-regular {
            font-family: 'Font Awesome 6 Free' !important;
            font-weight: 900 !important;
        }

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
        }

        .btn-login:hover {
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(255, 255, 255, 0.2);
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
        }

        .btn-signup:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px var(--accent-glow);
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
        }

        .nav-user-btn i {
            color: var(--accent-light);
        }

        .nav-user-dropdown:hover .nav-dropdown-menu,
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
           THREE PANEL WORKSPACE LAYOUT
           ============================================ */
        .workspace-wrapper {
            display: flex;
            height: calc(100vh - 70px);
            width: 100vw;
            position: fixed;
            top: 70px;
            left: 0;
            overflow: hidden;
            background: var(--bg-primary);
        }

        body.workspace-maximized .nav-wrap {
            display: none !important;
        }

        body.workspace-maximized .workspace-wrapper {
            height: 100vh !important;
            top: 0 !important;
        }

        .workspace-sidebar {
            width: 300px;
            min-width: 300px;
            background: var(--bg-secondary);
            border-right: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            position: relative;
            z-index: 10;
        }

        .workspace-sidebar.sidebar-animating {
            transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1), min-width 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .right-sidebar {
            width: 320px;
            min-width: 320px;
            border-right: none;
            border-left: 1px solid var(--border-color);
        }

        .workspace-sidebar.collapsed {
            width: 0 !important;
            min-width: 0 !important;
            overflow: hidden;
            border: none !important;
        }

        .sidebar-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .sidebar-header h6 {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-primary);
            margin: 0;
        }

        .toggle-sidebar-btn {
            background: transparent;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            font-size: 16px;
            padding: 4px;
            border-radius: 4px;
            transition: all 0.2s ease;
        }

        .toggle-sidebar-btn:hover {
            color: var(--text-primary);
            background: rgba(255, 255, 255, 0.05);
        }

        .sidebar-search {
            padding: 12px 20px;
            border-bottom: 1px solid var(--border-color);
            position: relative;
        }

        .sidebar-search i {
            position: absolute;
            left: 32px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 13px;
        }

        .sidebar-search input {
            width: 100%;
            background: rgba(17, 24, 39, 0.6);
            border: 1px solid var(--border-color);
            border-radius: 6px;
            color: var(--text-primary);
            padding: 8px 12px 8px 34px;
            font-size: 13px;
            outline: none;
            transition: all 0.3s ease;
        }

        .sidebar-search input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 2px var(--accent-glow);
        }

        .sidebar-content {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
        }

        /* Restore buttons when sidebar is collapsed */
        .sidebar-restore-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 20px;
            height: 48px;
            background: var(--bg-secondary);
            border: 1px solid var(--border-color);
            color: var(--text-secondary);
            display: none;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 20;
            transition: all 0.2s ease;
            outline: none;
        }

        .left-restore {
            left: 0;
            border-left: none;
            border-radius: 0 8px 8px 0;
            box-shadow: 4px 0 10px rgba(0, 0, 0, 0.2);
        }

        .right-restore {
            right: 0;
            border-right: none;
            border-radius: 8px 0 0 8px;
            box-shadow: -4px 0 10px rgba(0, 0, 0, 0.2);
            height: 110px !important;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4px;
            padding: 8px 0;
        }

        .right-restore .pulse-dot {
            width: 6px;
            height: 6px;
            background: #10b981;
            border-radius: 50%;
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
            animation: pulse-emerald 1.8s infinite;
            position: absolute;
            top: 8px;
        }

        @keyframes pulse-emerald {
            0% {
                transform: scale(0.95);
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
            }
            70% {
                transform: scale(1);
                box-shadow: 0 0 0 6px rgba(16, 185, 129, 0);
            }
            100% {
                transform: scale(0.95);
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0);
            }
        }

        .sidebar-restore-btn:hover {
            color: var(--text-primary);
            background: var(--card-bg-hover);
        }

        /* Center reading workspace */
        .workspace-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            height: 100%;
            background: var(--bg-primary);
            overflow: hidden;
            position: relative;
            border-right: none;
        }

        .reading-toolbar {
            height: 56px;
            min-height: 56px;
            border-bottom: 1px solid var(--border-color);
            background: rgba(12, 18, 32, 0.4);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            flex-wrap: nowrap !important;
        }

        .nav-tabs-premium {
            display: flex;
            gap: 4px;
            border: none !important;
            flex-wrap: nowrap !important;
        }

        .nav-tab-premium {
            font-size: 14px !important;
            font-weight: 600 !important;
            color: var(--text-secondary) !important;
            background: rgba(255, 255, 255, 0.02) !important;
            border: 1px solid var(--border-color) !important;
            padding: 10px 20px !important;
            border-radius: 8px !important;
            transition: all 0.2s ease !important;
            text-decoration: none !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            white-space: nowrap !important;
            gap: 8px !important;
        }

        .nav-tab-premium:hover {
            color: var(--text-primary) !important;
            background: rgba(255, 255, 255, 0.08) !important;
            border-color: rgba(255, 255, 255, 0.15) !important;
        }

        .nav-tab-premium.active {
            color: #fff !important;
            background: var(--accent-gradient) !important;
            border-color: var(--accent) !important;
            box-shadow: 0 4px 12px var(--accent-glow) !important;
        }

        /* Premium Split View Layout */
        .split-view-container {
            display: flex;
            width: 100%;
            height: calc(100vh - 150px);
            gap: 16px;
            padding: 16px;
            background: var(--bg-primary);
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .split-view-container.split-direction-horizontal {
            flex-direction: row;
        }

        .split-view-container.split-direction-vertical {
            flex-direction: column;
        }

        .split-panel {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: rgba(30, 41, 59, 0.2);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 2px dashed rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.25s ease;
            position: relative;
            cursor: pointer;
        }

        .split-panel.active {
            background: rgba(30, 41, 59, 0.45);
            border: 2px solid var(--accent);
            box-shadow: 0 0 15px rgba(212, 175, 55, 0.15);
        }

        .split-panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 16px;
            background: rgba(15, 23, 42, 0.6);
            border-bottom: 1px solid var(--border-color);
        }

        .panel-badge {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--text-muted);
            background: rgba(255, 255, 255, 0.05);
            padding: 2px 8px;
            border-radius: 4px;
            transition: all 0.2s ease;
        }

        .split-panel.active .panel-badge {
            color: var(--gold);
            background: rgba(212, 175, 55, 0.15);
        }

        .loaded-title {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-primary);
            max-width: 300px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .split-panel-body {
            flex: 1;
            padding: 8px 20px 20px;
            overflow-y: auto;
            color: var(--text-primary);
            font-size: 14px;
            line-height: 1.6;
        }

        .split-panel-body .highlight-match {
            background: rgba(212, 175, 55, 0.3) !important;
            color: #fff !important;
            border-bottom: 2px solid var(--gold);
            border-radius: 2px;
        }

        .split-panel-body .active-match {
            background: var(--gold) !important;
            color: #000 !important;
        }
        
        /* Layout direction switcher in toolbar */
        .split-layout-controls {
            display: flex;
            align-items: center;
            background: rgba(17, 24, 39, 0.6);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 2px;
            gap: 2px;
        }
        
        .split-layout-btn {
            background: transparent;
            border: none;
            color: var(--text-secondary);
            font-size: 11px;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 6px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s ease;
        }
        
        .split-layout-btn.active {
            color: #fff;
            background: rgba(255, 255, 255, 0.1);
        }
        
        .split-layout-btn:hover:not(.active) {
            color: #fff;
            background: rgba(255, 255, 255, 0.05);
        }

        .tab-hidden-initially {
            display: none !important;
        }

        .toolbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .font-adjuster {
            display: flex;
            align-items: center;
            background: rgba(17, 24, 39, 0.6);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 2px;
        }

        .font-adjuster button {
            background: transparent;
            border: none;
            color: var(--text-secondary);
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border-radius: 6px;
            transition: all 0.2s ease;
        }

        .font-adjuster button:hover {
            color: var(--text-primary);
            background: rgba(255, 255, 255, 0.05);
        }

        .font-adjuster span {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-primary);
            padding: 0 10px;
            user-select: none;
        }

        .toolbar-icon-btn {
            background: rgba(17, 24, 39, 0.6);
            border: 1px solid var(--border-color);
            color: var(--text-secondary);
            width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .toolbar-icon-btn:hover {
            color: var(--text-primary);
            border-color: var(--border-hover);
            background: rgba(255, 255, 255, 0.05);
        }

        .toolbar-icon-btn.active {
            color: var(--accent-light) !important;
            border-color: var(--accent) !important;
            background: rgba(59, 130, 246, 0.15) !important;
            box-shadow: 0 0 10px var(--accent-glow) !important;
        }

        .workspace-body {
            flex: 1;
            overflow-y: auto;
            padding: 8px 40px 32px;
        }

        /* Reading view containers */
        .reader-container, .expanded-container {
            max-width: 820px;
            margin: 0 auto;
        }

        .preamble-card {
            background: rgba(15, 118, 110, 0.05);
            border: 1px solid rgba(15, 118, 110, 0.15);
            border-radius: 10px;
            padding: 8px 14px !important;
            text-align: center;
            margin-bottom: 24px;
        }

        .toc-welcome {
            text-align: center;
            max-width: 500px;
            margin: 80px auto 0;
            color: var(--text-secondary);
        }

        .toc-welcome-arrow {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: rgba(59, 130, 246, 0.1);
            border: 1px solid rgba(59, 130, 246, 0.3);
            color: var(--accent-light);
            font-size: 18px;
            cursor: pointer;
            margin-bottom: 70px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            animation: bounceLeft 1.8s infinite ease-in-out;
            outline: none !important;
        }

        .toc-welcome-arrow:hover {
            background: var(--accent-gradient);
            color: #ffffff;
            border-color: var(--accent);
            transform: scale(1.12);
            box-shadow: 0 0 20px var(--accent-glow);
            animation-play-state: paused;
        }

        @keyframes bounceLeft {
            0%, 100% { transform: translateX(0); }
            50% { transform: translateX(-8px); }
        }

        .toc-welcome h5 {
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 12px;
        }

        .toc-welcome p {
            font-size: 14px;
            line-height: 1.6;
        }

        /* ============================================
           COLLAPSIBLE CHAPTER ACCORDION TREE (Left Pane)
           ============================================ */
        .btn-outlined {
            background: rgba(15, 118, 110, 0.1) !important;
            border: 1px solid rgba(15, 118, 110, 0.3) !important;
            color: var(--gold) !important;
            font-weight: 700 !important;
            border-radius: 8px !important;
            padding: 10px 14px !important;
            width: 100% !important;
            font-size: 12px !important;
            line-height: 1.5 !important;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px var(--gold-glow);
        }

        .btn-outlined:hover {
            background: rgba(15, 118, 110, 0.2) !important;
            border-color: var(--gold) !important;
            box-shadow: 0 6px 18px var(--gold-glow);
            transform: translateY(-1px);
        }

        .panel-group .panel {
            background: transparent !important;
            border: none !important;
            margin-bottom: 8px !important;
        }

        .panel-heading {
            background: rgba(17, 24, 39, 0.35) !important;
            border: 1px solid var(--border-color) !important;
            border-radius: 8px !important;
            padding: 10px 14px !important;
            transition: all 0.3s ease;
        }

        .panel-heading:hover {
            border-color: var(--border-hover) !important;
            background: rgba(17, 24, 39, 0.5) !important;
        }

        .panel-heading a {
            color: var(--text-primary) !important;
            font-weight: 700 !important;
            font-size: 13px !important;
            display: flex !important;
            justify-content: space-between;
            align-items: center;
            text-decoration: none !important;
        }

        .panel-heading a.collapsed {
            color: var(--text-secondary) !important;
        }

        .panel-heading a::after {
            content: '\f078';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            font-size: 10px;
            color: var(--text-muted);
            transition: transform 0.3s ease;
        }

        .panel-heading a:not(.collapsed)::after {
            transform: rotate(180deg);
            color: var(--accent-light);
        }

        .panel-body {
            padding: 8px 0 8px 16px !important;
            border-top: none !important;
        }

        .panel-body ul {
            list-style: none !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        .panel-body li {
            margin: 4px 0 !important;
            position: relative;
        }

        .panel-body li::before {
            content: '';
            position: absolute;
            left: -12px;
            top: 13px;
            width: 4px;
            height: 4px;
            border-radius: 50%;
            background: var(--text-muted);
        }

        a.pre_content_link,
        a.content_link,
        a.regulation_content_link,
        a.constitution_content_link,
        a.executive_content_link,
        a.amendments_content_link,
        a.amended_regulation_content_link {
            display: block !important;
            padding: 6px 10px !important;
            color: wheat !important;
            border-radius: 6px !important;
            font-size: 12px !important;
            font-weight: 500 !important;
            transition: all 0.2s ease !important;
            text-decoration: none !important;
        }

        .panel-body a.pre_content_link span,
        .panel-body a.content_link span,
        .panel-body a.regulation_content_link span,
        .panel-body a.constitution_content_link span,
        .panel-body a.executive_content_link span,
        .panel-body a.amendments_content_link span,
        .panel-body a.amended_regulation_content_link span {
            color: inherit !important;
        }

        a.pre_content_link:hover,
        a.content_link:hover,
        a.regulation_content_link:hover,
        a.constitution_content_link:hover,
        a.executive_content_link:hover,
        a.amendments_content_link:hover,
        a.amended_regulation_content_link:hover {
            background: rgba(59, 130, 246, 0.08) !important;
            color: var(--accent-light) !important;
            padding-left: 14px !important;
        }

        .pre_preamble_content_link,
        .post_preamble_content_link,
        .regulation_preamble_link,
        .preamble_link,
        .amendments_preamble_link,
        .pre_preamble_content_link,
        .constitution_preamble_link,
        .single_preamble_amended_regulation_link {
            display: inline-block;
            font-size: 14px;
            font-weight: 700;
            color: var(--accent-light) !important;
            text-decoration: none !important;
        }

        /* Active section highlighting styles */
        .panel-body a.pre_content_link.active-article-highlight,
        .panel-body a.pre_content_link.pre_content_active,
        .panel-body a.pre_content_link.toc-active,
        a.pre_content_link.active-article-highlight,
        a.pre_content_link.pre_content_active,
        a.pre_content_link.toc-active,
        a.pre_content_link.active-article-highlight span,
        a.pre_content_link.pre_content_active span,
        a.pre_content_link.toc-active span,
        a.content_link.active-article-highlight,
        a.content_link.pre_content_active,
        a.content_link.toc-active,
        a.content_link.active-article-highlight span,
        a.content_link.pre_content_active span,
        a.content_link.toc-active span,
        a.regulation_content_link.active-article-highlight,
        a.regulation_content_link.pre_content_active,
        a.regulation_content_link.toc-active,
        a.regulation_content_link.active-article-highlight span,
        a.regulation_content_link.pre_content_active span,
        a.regulation_content_link.toc-active span,
        a.constitution_content_link.active-article-highlight,
        a.constitution_content_link.pre_content_active,
        a.constitution_content_link.toc-active,
        a.constitution_content_link.active-article-highlight span,
        a.constitution_content_link.pre_content_active span,
        a.constitution_content_link.toc-active span,
        a.executive_content_link.active-article-highlight,
        a.executive_content_link.pre_content_active,
        a.executive_content_link.toc-active,
        a.executive_content_link.active-article-highlight span,
        a.executive_content_link.pre_content_active span,
        a.executive_content_link.toc-active span,
        a.amendments_content_link.active-article-highlight,
        a.amendments_content_link.pre_content_active,
        a.amendments_content_link.toc-active,
        a.amendments_content_link.active-article-highlight span,
        a.amendments_content_link.pre_content_active span,
        a.amendments_content_link.toc-active span,
        a.amended_regulation_content_link.active-article-highlight,
        a.amended_regulation_content_link.pre_content_active,
        a.amended_regulation_content_link.toc-active,
        a.amended_regulation_content_link.active-article-highlight span,
        a.amended_regulation_content_link.pre_content_active span,
        a.amended_regulation_content_link.toc-active span {
            background: rgba(59, 130, 246, 0.18) !important;
            color: var(--accent-light, #60a5fa) !important;
            border-left: 3px solid var(--accent-light, #60a5fa) !important;
            padding-left: 12px !important;
            font-weight: 600 !important;
            border-radius: 6px !important;
            box-shadow: none !important;
        }

        .panel-body a.pre_content_link.active-article-highlight.inactive-window,
        .panel-body a.pre_content_link.pre_content_active.inactive-window,
        .panel-body a.pre_content_link.toc-active.inactive-window,
        a.pre_content_link.active-article-highlight.inactive-window,
        a.pre_content_link.pre_content_active.inactive-window,
        a.pre_content_link.toc-active.inactive-window,
        a.pre_content_link.active-article-highlight.inactive-window span,
        a.pre_content_link.pre_content_active.inactive-window span,
        a.pre_content_link.toc-active.inactive-window span,
        a.content_link.active-article-highlight.inactive-window,
        a.content_link.pre_content_active.inactive-window,
        a.content_link.toc-active.inactive-window,
        a.content_link.active-article-highlight.inactive-window span,
        a.content_link.pre_content_active.inactive-window span,
        a.content_link.toc-active.inactive-window span,
        a.regulation_content_link.active-article-highlight.inactive-window,
        a.regulation_content_link.pre_content_active.inactive-window,
        a.regulation_content_link.toc-active.inactive-window,
        a.regulation_content_link.active-article-highlight.inactive-window span,
        a.regulation_content_link.pre_content_active.inactive-window span,
        a.regulation_content_link.toc-active.inactive-window span,
        a.constitution_content_link.active-article-highlight.inactive-window,
        a.constitution_content_link.pre_content_active.inactive-window,
        a.constitution_content_link.toc-active.inactive-window,
        a.constitution_content_link.active-article-highlight.inactive-window span,
        a.constitution_content_link.pre_content_active.inactive-window span,
        a.constitution_content_link.toc-active.inactive-window span,
        a.executive_content_link.active-article-highlight.inactive-window,
        a.executive_content_link.pre_content_active.inactive-window,
        a.executive_content_link.toc-active.inactive-window,
        a.executive_content_link.active-article-highlight.inactive-window span,
        a.executive_content_link.pre_content_active.inactive-window span,
        a.executive_content_link.toc-active.inactive-window span,
        a.amendments_content_link.active-article-highlight.inactive-window,
        a.amendments_content_link.pre_content_active.inactive-window,
        a.amendments_content_link.toc-active.inactive-window,
        a.amendments_content_link.active-article-highlight.inactive-window span,
        a.amendments_content_link.pre_content_active.inactive-window span,
        a.amendments_content_link.toc-active.inactive-window span,
        a.amended_regulation_content_link.active-article-highlight.inactive-window,
        a.amended_regulation_content_link.pre_content_active.inactive-window,
        a.amended_regulation_content_link.toc-active.inactive-window,
        a.amended_regulation_content_link.active-article-highlight.inactive-window span,
        a.amended_regulation_content_link.pre_content_active.inactive-window span,
        a.amended_regulation_content_link.toc-active.inactive-window span {
            background: rgba(59, 130, 246, 0.15) !important;
            color: var(--accent-light, #60a5fa) !important;
            border-left: 3px solid var(--accent-light, #60a5fa) !important;
        }

        /* ============================================
           SIDEBAR MODULER STRUCTURING (Right Pane)
           ============================================ */
        .workspace-sidebar .mobile-filter-hide {
            width: 100% !important;
            max-width: 100% !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        .workspace-sidebar .sidebar {
            width: 100% !important;
            max-width: 100% !important;
            position: static !important;
            padding: 0 !important;
        }

        .workspace-sidebar .card {
            width: 100% !important;
            max-width: 100% !important;
            background: rgba(17, 24, 39, 0.45) !important;
            backdrop-filter: blur(12px);
            border: 1px solid var(--border-color) !important;
            border-radius: 12px !important;
            color: var(--text-primary) !important;
            margin-bottom: 16px !important;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15) !important;
        }

        .workspace-sidebar .card-header {
            background: rgba(255, 255, 255, 0.02) !important;
            border-bottom: 1px solid var(--border-color) !important;
            color: var(--text-primary) !important;
            font-weight: 700 !important;
            font-size: 12px !important;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 10px 16px !important;
        }

        .workspace-sidebar .card-body {
            padding: 16px !important;
        }

        .dropdown-toggle.btn-outline-dark {
            border-color: var(--border-color) !important;
            color: var(--text-primary) !important;
            background: rgba(255, 255, 255, 0.03) !important;
            font-size: 13px !important;
            font-weight: 600 !important;
            padding: 8px 16px !important;
            border-radius: 8px !important;
            width: 100% !important;
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
        }

        .dropdown-toggle.btn-outline-dark:hover {
            background: rgba(255, 255, 255, 0.08) !important;
            border-color: var(--border-hover) !important;
        }

        .dropdown-menu {
            background: rgba(17, 24, 39, 0.95) !important;
            backdrop-filter: blur(20px) !important;
            border: 1px solid var(--border-color) !important;
            border-radius: 10px !important;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.5) !important;
            padding: 6px !important;
        }

        .dropdown-item {
            color: var(--text-secondary) !important;
            font-size: 13px !important;
            font-weight: 500 !important;
            border-radius: 6px !important;
            padding: 8px 14px !important;
            transition: all 0.2s ease !important;
        }

        .dropdown-item:hover {
            color: var(--text-primary) !important;
            background: rgba(255, 255, 255, 0.05) !important;
        }

        .scroll-view {
            max-height: 280px !important;
            overflow-y: auto !important;
        }

        /* ============================================
           DYNAMICAL INNER ARTICLE OVERRIDES
           ============================================ */
        #display_content, #acts_expanded_view, .split-panel-body {
            color: var(--text-primary) !important;
            transition: font-size 0.25s ease;
        }

        #display_content .nav-links, #acts_expanded_view .nav-links {
            background: transparent !important;
            border: none !important;
            border-bottom: 1px solid var(--border-color) !important;
            color: var(--accent-light) !important;
            border-radius: 0 !important;
            padding: 10px 0 !important;
            font-weight: 700 !important;
            font-size: 12px !important;
            margin-bottom: 24px !important;
            box-shadow: none !important;
            display: flex !important;
            align-items: center !important;
            position: relative !important;
            top: auto !important;
            z-index: 1 !important;
        }

        #display_content .nav-links::before, #acts_expanded_view .nav-links::before {
            display: none !important;
        }

        #display_content .nav-links span, #acts_expanded_view .nav-links span {
            font-size: 13px !important;
            gap: 8px !important;
        }

        #display_content .nav-links span i, #acts_expanded_view .nav-links span i {
            font-size: 14px !important;
        }

        .split-panel-body .nav-links {
            display: none !important;
        }

        #display_content .content, #acts_expanded_view .content, .split-panel-body .content {
            font-size: 1em !important;
            line-height: 1.8 !important;
            color: var(--text-primary) !important;
            padding: 10px 0 !important;
        }

        /* Force light text on all children to override inline styles from stored HTML */
        #display_content .content *:not(a),
        #acts_expanded_view .content *:not(a),
        .split-panel-body .content *:not(a) {
            color: var(--text-primary) !important;
        }

        #display_content .content a,
        #acts_expanded_view .content a,
        .split-panel-body .content a {
            color: var(--accent-light) !important;
        }

        #display_content .content p, #acts_expanded_view .content p, .split-panel-body .content p {
            margin-bottom: 20px !important;
        }

        #display_content .content u, #acts_expanded_view .content u, .split-panel-body .content u {
            color: var(--gold) !important;
            text-decoration: none !important;
            border-bottom: 1px dashed var(--gold);
            padding-bottom: 2px;
        }

        #display_content a#print_options, #acts_expanded_view a#print_options, .split-panel-body a#print_options, #print_options, .actions-container, .menu_options {
            display: none !important;
        }

        #display_content .menu_options, #acts_expanded_view .menu_options, .split-panel-body .menu_options {
            background: rgba(17, 24, 39, 0.85) !important;
            border: 1px solid var(--border-color) !important;
            border-radius: 8px !important;
            padding: 12px 18px !important;
            margin-top: 10px !important;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.4) !important;
        }

        #display_content .menu_options a, #acts_expanded_view .menu_options a, .split-panel-body .menu_options a {
            color: var(--text-secondary) !important;
            font-weight: 600 !important;
            font-size: 13px !important;
            text-decoration: none !important;
        }

        #display_content .menu_options a:hover, #acts_expanded_view .menu_options a:hover {
            color: var(--text-primary) !important;
        }

        .previous_content_constitution_act, .next_content_constitution_act {
            border-color: var(--border-color) !important;
            color: var(--text-secondary) !important;
            background: rgba(255, 255, 255, 0.02) !important;
            font-weight: 600 !important;
            font-size: 13px !important;
            padding: 8px 16px !important;
            border-radius: 8px !important;
            transition: all 0.3s ease !important;
        }

        .previous_content_constitution_act:hover, .next_content_constitution_act:hover {
            background: rgba(255, 255, 255, 0.08) !important;
            color: var(--text-primary) !important;
            border-color: var(--border-hover) !important;
        }

        /* Continent / Sub-navigation */
        .continent-nav-wrap {
            max-width: 1440px;
            margin: 0 auto;
            padding: 16px 24px 12px 24px;
            position: sticky;
            top: 62px;
            z-index: 99;
            background: rgba(7, 10, 19, 0.95);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }

        /* ============================================
           MODAL & TABLE CUSTOMIZATION
           ============================================ */
        .modal-content {
            background: #0c1220 !important;
            border: 1px solid var(--border-color) !important;
            color: var(--text-primary) !important;
            border-radius: 16px !important;
            box-shadow: 0 20px 50px rgba(0,0,0,0.6) !important;
        }

        .modal-header {
            background: #0c1220 !important;
            border-bottom: 1px solid var(--border-color) !important;
        }

        .modal-body {
            background: #0c1220 !important;
        }

        .modal-header .close {
            color: var(--text-primary) !important;
            text-shadow: none !important;
            opacity: 0.8;
        }

        .modal-header .close:hover {
            opacity: 1;
        }

        #datatable {
            background-color: #0c1220 !important;
            color: var(--text-secondary) !important;
        }

        #datatable th {
            background-color: #0c1220 !important;
            border-bottom: 2px solid var(--border-color) !important;
            color: var(--text-primary) !important;
            font-weight: 700 !important;
            font-size: 13px !important;
            text-transform: uppercase;
        }

        #datatable td {
            background-color: #0c1220 !important;
            border-bottom: 1px solid var(--border-color) !important;
            color: rgba(255, 255, 255, 0.7) !important;
            font-size: 14px !important;
        }

        /* Force Datatables hover highlight backgrounds to be subtle and dark */
        #datatable tbody tr:hover,
        #datatable tbody tr:hover td,
        table.dataTable.hover tbody tr:hover,
        table.dataTable.display tbody tr:hover,
        .table-hover tbody tr:hover,
        .table-hover tbody tr:hover td {
            background-color: rgba(255, 255, 255, 0.06) !important;
            background: rgba(255, 255, 255, 0.06) !important;
            color: #fff !important;
        }

        #datatable td a {
            color: var(--accent-light) !important;
            font-weight: 600 !important;
            text-decoration: none !important;
        }

        #datatable td a:hover {
            text-decoration: underline !important;
        }

        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter,
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_paginate {
            color: var(--text-secondary) !important;
            font-size: 13px !important;
        }

        .dataTables_wrapper .dataTables_filter input {
            background: rgba(17, 24, 39, 0.7) !important;
            border: 1px solid var(--border-color) !important;
            border-radius: 8px !important;
            color: var(--text-primary) !important;
            padding: 6px 12px !important;
            font-size: 13px !important;
        }

        .dataTables_wrapper .dataTables_length select {
            background: rgba(17, 24, 39, 0.7) !important;
            border: 1px solid var(--border-color) !important;
            border-radius: 8px !important;
            color: var(--text-primary) !important;
            padding: 4px 8px !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            color: var(--text-secondary) !important;
            border-radius: 6px !important;
            border: 1px solid var(--border-color) !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: var(--accent-gradient) !important;
            color: #fff !important;
            border: none !important;
        }

        /* ============================================
           SCROLLBARS & UTILITIES
           ============================================ */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--bg-primary);
        }

        ::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .bg-light {
            background-color: var(--bg-primary) !important;
        }

        /* Keyword content search styling */
        .content-search-box {
            position: relative;
            display: flex;
            align-items: center;
            background: rgba(17, 24, 39, 0.6);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 0 10px;
            height: 36px;
            width: 260px;
            min-width: 220px;
            max-width: 340px;
            transition: all 0.3s ease;
        }

        .content-search-box:focus-within {
            border-color: var(--accent);
            box-shadow: 0 0 0 2px var(--accent-glow);
            width: 300px;
        }

        .content-search-box i {
            color: var(--text-muted);
            font-size: 13px;
            flex-shrink: 0;
        }

        .content-search-box input {
            background: transparent;
            border: none;
            color: var(--text-primary);
            padding: 0 8px;
            font-size: 13px;
            outline: none;
            width: 100%;
            flex: 1 1 auto;
            min-width: 80px;
        }

        .search-matches-count {
            font-size: 11px;
            color: var(--text-muted);
            font-weight: 600;
            white-space: nowrap;
            margin-right: 8px;
            background: rgba(255, 255, 255, 0.05);
            padding: 2px 6px;
            border-radius: 4px;
        }

        .search-navigation-arrows {
            display: flex;
            gap: 2px;
            border-left: 1px solid var(--border-color);
            padding-left: 8px;
        }

        .search-navigation-arrows button {
            background: transparent;
            border: none;
            color: var(--text-secondary);
            cursor: pointer;
            width: 22px;
            height: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 4px;
            transition: all 0.2s ease;
            outline: none;
        }

        .search-navigation-arrows button:hover {
            color: var(--text-primary);
            background: rgba(255, 255, 255, 0.08);
        }

        mark.highlight-match {
            background-color: rgba(15, 118, 110, 0.35) !important;
            color: #fff !important;
            border-radius: 2px;
            padding: 0 2px;
            box-shadow: 0 0 4px rgba(15, 118, 110, 0.4);
            transition: all 0.2s ease;
        }

        mark.highlight-match.active-match {
            background-color: var(--accent) !important;
            box-shadow: 0 0 10px var(--accent-glow) !important;
            outline: 2px solid var(--accent-light);
        }

        /* Article Select Modal Styling */
        .modal-search-bar {
            padding: 16px 24px;
            border-bottom: 1px solid var(--border-color);
            position: relative;
        }

        .modal-search-bar i {
            position: absolute;
            left: 38px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 15px;
        }

        .modal-search-bar input {
            width: 100%;
            background: rgba(17, 24, 39, 0.6);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            color: var(--text-primary);
            padding: 12px 16px 12px 42px;
            font-size: 14px;
            outline: none;
            transition: all 0.3s ease;
        }

        .modal-search-bar input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 2px var(--accent-glow);
        }

        .articles-grid-layout {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            padding: 8px;
        }

        @media (max-width: 768px) {
            .articles-grid-layout {
                grid-template-columns: 1fr;
            }
        }

        .article-modal-card {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            transition: all 0.2s ease;
        }

        .article-modal-card:hover {
            background: rgba(59, 130, 246, 0.08);
            border-color: rgba(59, 130, 246, 0.3);
            transform: translateY(-2px);
        }

        .article-modal-card a {
            display: block;
            padding: 14px 16px;
            text-decoration: none !important;
        }

        .article-card-header {
            margin-bottom: 6px;
        }

        .chapter-badge {
            font-size: 10px;
            font-weight: 700;
            color: var(--gold);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .article-card-body h6 {
            color: var(--text-primary);
            font-size: 13px;
            font-weight: 600;
            margin: 0;
            line-height: 1.4;
        }

        @keyframes slideUp {
            from {
                transform: translate(-50%, 20px);
                opacity: 0;
            }
            to {
                transform: translate(-50%, 0);
                opacity: 1;
            }
        }
        
        .audio-floating-pane {
            position: fixed !important;
            bottom: 24px !important;
            left: 50% !important;
            transform: translateX(-50%) !important;
            z-index: 1040 !important;
            background: rgba(15, 23, 42, 0.95) !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            border-radius: 50px !important;
            padding: 6px 20px !important;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.8) !important;
            height: 44px !important;
            max-width: 90vw !important;
            backdrop-filter: blur(16px) !important;
            -webkit-backdrop-filter: blur(16px) !important;
            animation: slideUp 0.3s cubic-bezier(0.16, 1, 0.3, 1) !important;
        }

        /* ============================================
           PREMIUM AUDIO PLAYER BANNER
           ============================================ */
        .audio-player-banner {
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border-color);
            padding: 8px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            z-index: 5;
            transition: all 0.3s ease;
        }

        @media (max-width: 1024px) {
            .audio-player-banner {
                flex-direction: column;
                align-items: stretch;
                padding: 12px;
                gap: 12px;
            }
        }

        .audio-controls-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .audio-player-btn {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid var(--border-color);
            color: var(--text-primary);
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.2s ease;
            outline: none !important;
        }

        .audio-player-btn:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: var(--border-hover);
            transform: scale(1.05);
        }

        .audio-player-btn.play-btn {
            background: var(--accent-gradient);
            border: none;
            box-shadow: 0 4px 10px var(--accent-glow);
        }

        .audio-player-btn.play-btn:hover {
            box-shadow: 0 6px 16px var(--accent-glow);
        }

        .audio-status-wrap {
            display: flex;
            flex-direction: column;
            margin-left: 6px;
        }

        .audio-status-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-muted);
            line-height: 1.2;
        }

        .audio-playing-title {
            font-size: 13px;
            font-weight: 600;
            color: var(--gold);
            margin-top: 1px;
            max-width: 200px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .audio-controls-center {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .audio-mode-selector {
            display: flex;
            background: rgba(17, 24, 39, 0.6);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 2px;
        }

        .mode-btn {
            background: transparent;
            border: none;
            color: var(--text-secondary);
            font-size: 12px;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s ease;
            outline: none !important;
        }

        .mode-btn:hover {
            color: var(--text-primary);
        }

        .mode-btn.active {
            background: rgba(255, 255, 255, 0.08);
            color: var(--text-primary);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.05);
        }

        .audio-selection-count {
            font-size: 11px;
            font-weight: 700;
            background: rgba(59, 130, 246, 0.15);
            color: var(--accent-light);
            border: 1px solid rgba(59, 130, 246, 0.3);
            padding: 2px 8px;
            border-radius: 12px;
            text-transform: uppercase;
        }

        .audio-controls-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        @media (max-width: 1024px) {
            .audio-controls-right {
                justify-content: space-between;
            }
        }

        .audio-setting-item {
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(17, 24, 39, 0.6);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 4px 10px;
        }

        .audio-select-dropdown {
            background: transparent;
            border: none;
            color: var(--text-secondary);
            font-size: 12px;
            font-weight: 500;
            outline: none;
            cursor: pointer;
            max-width: 140px;
        }

        .audio-select-dropdown option {
            background: var(--bg-secondary);
            color: var(--text-primary);
        }

        .audio-rate-slider {
            width: 70px;
            height: 4px;
            accent-color: var(--accent);
            cursor: pointer;
        }

        .audio-rate-label {
            font-size: 11px;
            font-weight: 700;
            color: var(--text-primary);
            min-width: 24px;
        }

        /* Checkbox styling inside TOC/Modal */
        .article-audio-checkbox {
            accent-color: var(--gold);
            cursor: pointer;
            width: 14px;
            height: 14px;
            margin-right: 8px;
            flex-shrink: 0;
            position: relative;
            top: 1px;
        }
        
        .article-modal-card {
            position: relative;
        }
        
        .article-modal-card-checkbox {
            position: absolute;
            top: 14px;
            right: 14px;
            accent-color: var(--gold);
            cursor: pointer;
            z-index: 5;
            width: 16px;
            height: 16px;
        }

        .panel-body a.constitution_content_link.active-playing-audio {
            background: rgba(15, 118, 110, 0.12) !important;
            color: var(--gold) !important;
            border-left: 3px solid var(--gold) !important;
            padding-left: 12px !important;
        }

        .tts-sentence {
            transition: background-color 0.15s ease, color 0.15s ease;
        }
        .tts-sentence.active-sentence {
            background-color: rgba(15, 118, 110, 0.22) !important;
            color: #fff !important;
            border-radius: 4px;
            padding: 0 4px;
            box-shadow: 0 0 6px rgba(15, 118, 110, 0.15);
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
        .notes-login-prompt .btn-signup-prompt:hover { background: rgba(255,255,255,0.1); }

        /* ============================================
           FLOATING TEXT SELECTION TOOLTIP
           ============================================ */
        .text-select-tooltip {
            position: fixed !important; z-index: 999999 !important; display: none;
            background: #1e293b !important; border: 1px solid rgba(255,255,255,0.15) !important;
            border-radius: 10px !important; padding: 6px 8px !important; box-shadow: 0 8px 30px rgba(0,0,0,0.6) !important;
            animation: tooltipPop 0.15s ease !important;
        }

        /* Ensure View Options dropdown overshadows ad card */
        .premium-filter-card, .toc-sidebar-module {
            position: relative !important;
            z-index: 100 !important;
            overflow: visible !important;
        }
        .dropdown-menu-premium {
            z-index: 999999 !important;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.85) !important;
        }
        .premium-ad-card {
            position: relative !important;
            z-index: 1 !important;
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

        /* ============================================
           READING PROGRESS BAR
           ============================================ */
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
            width: 100%; height: 4px; background: rgba(255,255,255,0.06);
            border-radius: 4px; overflow: hidden;
        }
        .reading-progress-fill {
            height: 100%; width: 0%; border-radius: 4px;
            background: var(--accent-gradient); transition: width 0.2s ease;
        }

        /* ============================================
           TOAST NOTIFICATION
           ============================================ */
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

        /* Separator line between sidebar sections */
        .sidebar-divider {
            height: 1px; background: var(--border-color);
            margin: 16px 0;
        }

        /* Floating Back to Top Button */
        .workspace-back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 44px;
            height: 44px;
            background: var(--accent-gradient);
            color: #fff !important;
            border: none;
            border-radius: 50%;
            display: none;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.4);
            cursor: pointer;
            z-index: 1000;
            transition: all 0.3s ease;
            outline: none;
        }
        .workspace-back-to-top:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(59, 130, 246, 0.6);
            background: var(--accent-light);
            color: #fff !important;
        }
        .workspace-back-to-top i {
            font-size: 16px;
        }
        /* Split view layout active state styling */
        .split-layout-btn {
            background: rgba(255, 255, 255, 0.03) !important;
            border: 1px solid var(--border-color) !important;
            color: var(--text-secondary) !important;
            transition: all 0.2s ease;
        }
        .split-layout-btn:hover {
            background: rgba(255, 255, 255, 0.06) !important;
            color: var(--text-primary) !important;
        }
        .split-layout-btn.active {
            background: var(--accent) !important;
            border-color: var(--accent) !important;
            color: #fff !important;
            box-shadow: 0 0 10px rgba(59, 130, 246, 0.3) !important;
        }
        .mobile-workspace-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            z-index: 99;
            transition: opacity 0.3s ease;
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
            .workspace-wrapper {
                top: 70px !important;
                left: 0 !important;
                right: 0 !important;
                width: 100vw !important;
                height: calc(100vh - 70px) !important;
                position: fixed !important;
                overflow: hidden !important;
            }

            /* Off-canvas mobile sidebars */
            .workspace-sidebar {
                position: absolute !important;
                top: 0 !important;
                bottom: 44px !important;
                z-index: 100 !important;
                width: 85vw !important;
                max-width: 320px !important;
                min-width: 0 !important;
                box-shadow: 0 0 40px rgba(0, 0, 0, 0.8) !important;
                transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
            }

            .left-sidebar {
                left: 0 !important;
                transform: translateX(calc(-100% - 30px)) !important;
            }

            .left-sidebar.open {
                transform: translateX(0) !important;
            }

            .left-sidebar.collapsed {
                transform: translateX(calc(-100% - 30px)) !important;
            }

            .right-sidebar {
                right: 0 !important;
                transform: translateX(calc(100% + 30px)) !important;
            }

            .right-sidebar.open {
                transform: translateX(0) !important;
            }

            .right-sidebar.collapsed {
                transform: translateX(calc(100% + 30px)) !important;
            }

            /* Main Reader pane occupies full mobile width */
            .workspace-main {
                width: 100vw !important;
                min-width: 100vw !important;
                flex: 1 0 100% !important;
            }

            .mobile-workspace-backdrop.active {
                display: block !important;
            }

            .sidebar-restore-btn.left-restore {
                left: 0 !important;
                top: 150px !important;
                height: 44px !important;
                width: 24px !important;
                z-index: 95 !important;
                display: flex !important;
            }

            .sidebar-restore-btn.right-restore {
                right: 0 !important;
                top: 150px !important;
                height: 70px !important;
                width: 24px !important;
                z-index: 95 !important;
                display: flex !important;
            }

            .premium-details-card,
            .premium-filter-card {
                display: none !important;
            }

            #viewModeSelectorWrap {
                display: none !important;
            }
            #btnViewSplit,
            a[onclick*="'split'"] {
                display: none !important;
            }

            .workspace-main:has(#v-pills-profile.active .toc-welcome) .reading-toolbar {
                display: none !important;
            }

            .reading-toolbar {
                padding: 0 10px !important;
                height: 52px !important;
                min-height: 52px !important;
                position: sticky !important;
                top: 0 !important;
                z-index: 1010 !important;
                background: rgba(12, 18, 32, 0.95) !important;
                backdrop-filter: blur(10px) !important;
                -webkit-backdrop-filter: blur(10px) !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
            }

            /* Hide article navigation (< and >) when in expanded view or split view */
            .workspace-main:has(#v-pills-messages.active) #readerArticleNav,
            .workspace-main:has(#v-pills-split.active) #readerArticleNav {
                display: none !important;
            }

            .toolbar-center {
                flex: 1 1 100% !important;
                max-width: 100% !important;
                justify-content: center !important;
                align-items: center !important;
                gap: 6px !important;
                margin: 0 auto !important;
                display: flex !important;
            }

            .content-search-box {
                flex: 1 1 auto !important;
                min-width: 0 !important;
                width: 100% !important;
                max-width: calc(100vw - 32px) !important;
                margin: 0 auto !important;
            }

            .content-search-box input,
            .sidebar-search input,
            .notes-search-sidebar,
            input, select, textarea {
                font-size: 16px !important; /* Prevents mobile browser auto-zoom on input focus */
            }

            .toolbar-center:has(#readerArticleNav:not([style*="display: none"])) .content-search-box {
                max-width: calc(100vw - 110px) !important;
            }

            #readerArticleNav {
                flex-shrink: 0 !important;
                display: flex !important;
                align-items: center !important;
                gap: 4px !important;
            }

            #readerArticleNav .toolbar-icon-btn {
                width: 32px !important;
                height: 32px !important;
                min-width: 32px !important;
                flex-shrink: 0 !important;
            }

            .nav-inner { padding: 14px 20px !important; }
            .nav-menu-links-premium { display: none !important; }
            .nav-mobile-toggle { display: block !important; }
            .nav-auth { display: none !important; }
            #btnMaximizeWorkspace {
                display: none !important;
            }
            .font-adjuster {
                display: none !important;
            }
            /* Move Back to Top button floating opposite audio icon on mobile */
            .workspace-back-to-top {
                position: fixed !important;
                bottom: 48px !important;
                bottom: calc(48px + env(safe-area-inset-bottom, 0px)) !important;
                right: 16px !important;
                left: auto !important;
                width: 44px !important;
                height: 44px !important;
                min-width: 44px !important;
                border-radius: 50% !important;
                z-index: 1000 !important;
                box-shadow: 0 6px 25px rgba(59, 130, 246, 0.5) !important;
            }
            /* Show audio player as floating pill elevated above mobile browser address/search bar */
            #audioPlayerBanner,
            #audioPlayerBanner.audio-floating-pane {
                display: flex !important;
                position: fixed !important;
                bottom: 48px !important;
                bottom: calc(48px + env(safe-area-inset-bottom, 0px)) !important;
                left: 16px !important;
                width: auto !important;
                max-width: calc(100vw - 80px) !important;
                z-index: 1000 !important;
                background: #0f172a !important;
                border: 1px solid rgba(59, 130, 246, 0.4) !important;
                border-radius: 30px !important;
                padding: 4px 12px 4px 8px !important;
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.6), 0 0 15px rgba(59, 130, 246, 0.2) !important;
                margin: 0 !important;
                height: 42px !important;
                backdrop-filter: blur(10px);
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
            }

            .audio-minimize-pill-btn {
                display: flex !important;
                align-items: center;
                justify-content: center;
                width: 26px;
                height: 26px;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.08);
                color: #94a3b8;
                border: none;
                cursor: pointer;
                margin-left: 4px;
                font-size: 11px;
                transition: all 0.2s ease;
            }

            .audio-minimize-pill-btn:hover {
                background: rgba(255, 255, 255, 0.18);
                color: #fff;
            }

            #audioPlayerBanner.pill-minimized {
                width: 42px !important;
                max-width: 42px !important;
                height: 42px !important;
                padding: 0 !important;
                border-radius: 50% !important;
                left: 16px !important;
                bottom: 48px !important;
                bottom: calc(48px + env(safe-area-inset-bottom, 0px)) !important;
                right: auto !important;
                justify-content: center !important;
                align-items: center !important;
                cursor: pointer !important;
                box-shadow: 0 6px 25px rgba(59, 130, 246, 0.5) !important;
                background: rgba(15, 23, 42, 0.98) !important;
                border: 1px solid var(--accent-light) !important;
            }

            #audioPlayerBanner.pill-minimized > *:not(.audio-pill-restore-icon) {
                display: none !important;
            }

            #audioPlayerBanner.pill-minimized .audio-pill-restore-icon {
                display: flex !important;
                align-items: center;
                justify-content: center;
                width: 100%;
                height: 100%;
                font-size: 16px;
                color: var(--accent-light);
            }

            #audioPlayerBanner:not(.pill-minimized) .audio-pill-restore-icon {
                display: none !important;
            }
        }
    </style>
    @include('partials._nav_subdropdown_styles')
    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-174662621-1"></script>
    <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'UA-174662621-1');
    </script>
    @include('partials._reader_workspace_theme')
</head>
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

  <body style="background-color:#f8fafc;">
    <!-- ====== PREMIUM NAVIGATION ====== -->
    <nav class="nav-wrap" id="mainNav">
        <div class="nav-inner">
            <a href="/" class="nav-logo">
                @include('partials._header_brand_mark')
                <span class="nav-logo-text">Legals Forum</span>
            </a>

            <div class="mobile-nav-right">@include('partials._mobile_user_icon')<button class="nav-mobile-toggle" onclick="document.getElementById('mobileNav').classList.add('open')">
                <i class="fa-solid fa-bars"></i>
            </button></div>

            <div class="nav-menu-links-premium">
                @include('partials._nav_desktop_menu')
            </div>

            <div class="nav-auth">
                @guest
                    <a href="/pricing" class="btn-login">Pricing</a>
                    <a href="/" class="btn-login">Why Choose Us</a>
                    @if (Route::has('register'))
                        @if(request()->cookie('guest_access'))<span class="nav-guest-label" aria-label="Guest User" style="display: inline-flex; align-items: center; gap: 6px; font-size: 13.5px; font-weight: 600; color: inherit; opacity: 0.85; padding: 0 8px; cursor: default; user-select: none; pointer-events: none; white-space: nowrap;"><i class="fa-solid fa-user-secret"></i> Guest User</span>@else<a href="/get-started" class="btn-signup">Sign Up</a>@endif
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
            @if (Route::has('register'))
                @if(!request()->cookie('guest_access'))<a href="/get-started" style="color: var(--accent-light);">Sign Up</a>@endif
            @endif
        @else
            <a href="/home">Dashboard</a>
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" style="color: #f43f5e;">Sign Out</a>
        @endguest
    </div>

    <!-- ====== THREE PANEL SPLIT WORKSPACE ====== -->
    <div class="workspace-wrapper">
        <div class="mobile-workspace-backdrop" id="mobileWorkspaceBackdrop" onclick="closeMobileSidebars()"></div>
        <!-- Left Panel: Table of Contents -->
        <aside class="workspace-sidebar left-sidebar" id="leftSidebar">
            <div class="sidebar-header">
                <h6><i class="fa-solid fa-list-ul" style="color: #10b981; margin-right: 8px;"></i>Table of Contents</h6>
                <button class="toggle-sidebar-btn" onclick="toggleSidebar('left')" title="Collapse TOC">
                    <i class="fa-solid fa-angle-left"></i>
                </button>
            </div>

            {{-- Active Document Title (Fixed above search box) --}}
            <div class="current-doc-title" style="padding: 12px 16px; background: rgba(255, 255, 255, 0.03); border-bottom: 1px solid rgba(255, 255, 255, 0.08); display: flex; flex-direction: column; gap: 5px;">
                <span style="font-size: 10px; font-weight: 800; color: #34d399; text-transform: uppercase; letter-spacing: 0.08em; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fa-solid fa-book-bookmark" style="color: #34d399; font-size: 11px;"></i>
                    Active Document
                </span>
                <span style="font-size: 12.5px; font-weight: 700; color: #f8fafc; line-height: 1.45;">
                    {{ strtoupper($activeAct['title']) }}
                </span>
            </div>

            <div class="sidebar-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="tocSearch" placeholder="Filter by chapter or section...">
            </div>
            <div class="sidebar-content">
                <div class="accordion-content">
                    @if ($documentType === 'post_1992_legislation')
                        @include('post_1992_legislation.displayed_parts_sections')
                    @elseif ($documentType === 'regulation')
                        @include('post_1992_legislation.displayed_regulation_parts_sections')
                    @elseif ($documentType === 'constitutional')
                        @include('post_1992_legislation.displayed_constitutional_parts_sections')
                    @elseif ($documentType === 'executive')
                        @include('post_1992_legislation.displayed_executive_parts_sections')
                    @elseif ($documentType === 'amendment_act')
                        @include('post_1992_legislation.displayed_amended_parts_sections')
                    @elseif ($documentType === 'amendment_regulation')
                        @include('post_1992_legislation.displayed_amended_regulation_parts_sections')
                    @endif
                </div>
            </div>
            <div class="toc-sidebar-footer">
                <button type="button" class="btn btn-outlined btn-sm btn-customised" data-toggle="modal" data-target="#viewActs">
                    <i class="fa-solid fa-gavel"></i>
                    <span>Find an Act</span>
                </button>
            </div>
        </aside>

        <!-- Left restore tab -->
        <button class="sidebar-restore-btn left-restore" id="leftRestoreBtn" onclick="toggleSidebar('left')" title="Expand TOC">
            <i class="fa-solid fa-angle-right"></i>
        </button>

        <!-- Center Panel: Active Reading Pane -->
        <main class="workspace-main">
            <div class="reading-toolbar">
                <div class="toolbar-left">
                    <!-- Hidden actual Bootstrap tab anchors for trigger functionality -->
                    <div id="tabs" class="nav" role="tablist" style="position: absolute; width: 0; height: 0; opacity: 0; pointer-events: none; overflow: hidden;">
                        <a class="nav-tab-premium tabPanedHide_acts_content active" id="v-pills-profile-tab" data-toggle="pill" href="#v-pills-profile">Reader</a>
                        <a class="nav-tab-premium tabPanedHide_expanded_view" id="v-pills-messages-tab" data-toggle="pill" href="#v-pills-messages">Expanded View</a>
                        <a class="nav-tab-premium tabPanedHide_split_view" id="v-pills-split-tab" data-toggle="pill" href="#v-pills-split">Split View</a>
                    </div>
                    
                    <!-- Premium View Mode Dropdown -->
                    <div class="dropdown tab-hidden-initially" id="viewModeSelectorWrap">
                        <button class="nav-tab-premium dropdown-toggle" type="button" id="viewModeSelectorBtn" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="min-width: 90px; justify-content: space-between !important; background: var(--accent-gradient) !important; color: #fff !important; border-color: var(--accent) !important; box-shadow: 0 4px 12px var(--accent-glow) !important; cursor: pointer; padding: 6px 12px !important; font-size: 13px !important;">
                            <span><i class="fa-solid fa-book-open mr-1"></i> Reader</span>
                        </button>
                        <div class="dropdown-menu" aria-labelledby="viewModeSelectorBtn">
                            <a class="dropdown-item py-2 px-3 active" href="#" onclick="selectViewMode('reader')" style="font-size: 13px; font-weight: 600; display: flex; align-items: center; gap: 10px; cursor: pointer;">
                                <i class="fa-solid fa-book-open" style="width: 16px;"></i> Reader
                            </a>
                            <a class="dropdown-item py-2 px-3" href="#" onclick="selectViewMode('expanded')" style="font-size: 13px; font-weight: 600; display: flex; align-items: center; gap: 10px; cursor: pointer;">
                                <i class="fa-solid fa-expand" style="width: 16px;"></i> Expanded View
                            </a>
                            <a class="dropdown-item py-2 px-3" href="#" onclick="selectViewMode('split')" style="font-size: 13px; font-weight: 600; display: flex; align-items: center; gap: 10px; cursor: pointer;">
                                <i class="fa-solid fa-columns" style="width: 16px;"></i> Split View
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Toolbar Center: Keyword Search Box & Integrated Audio controls -->
                <div class="toolbar-center" style="display: flex; align-items: center; gap: 12px; flex-grow: 1; justify-content: center; max-width: 65%;">
                    <div class="content-search-box" style="flex-shrink: 0; visibility: hidden;">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="keywordSearch" placeholder="Find in document...">
                        <button id="searchClearBtn" onclick="clearKeywordSearch()" title="Clear search" style="display:none; background: transparent; border: none; color: var(--text-muted); cursor: pointer; padding: 0 4px; font-size: 13px; line-height: 1; align-items: center; justify-content: center; outline: none !important;" onmouseover="this.style.color='var(--text-primary)'" onmouseout="this.style.color='var(--text-muted)'">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                        <span class="search-matches-count" id="searchMatchCount" style="display:none;"></span>
                        <div class="search-navigation-arrows" id="searchNavArrows" style="display:none;">
                            <button id="searchPrevBtn" onclick="navigateMatches('prev')" title="Previous match"><i class="fa-solid fa-chevron-up"></i></button>
                            <button id="searchNextBtn" onclick="navigateMatches('next')" title="Next match"><i class="fa-solid fa-chevron-down"></i></button>
                        </div>
                    </div>

                    <!-- Reader Mode Article Navigation -->
                    <div id="readerArticleNav" style="display: none; align-items: center; gap: 6px;">
                        <a href="#" class="toolbar-icon-btn {{ $prevClass }}" title="Previous Section" style="text-decoration: none;">
                            <i class="fa-solid fa-chevron-left" style="font-size: 13px;"></i>
                        </a>
                        <a href="#" class="toolbar-icon-btn {{ $nextClass }}" title="Next Section" style="text-decoration: none;">
                            <i class="fa-solid fa-chevron-right" style="font-size: 13px;"></i>
                        </a>
                    </div>
                </div>

                <div class="toolbar-right">
                    <!-- Maximize button -->
                    <button class="toolbar-icon-btn mr-1" id="btnMaximizeWorkspace" title="Maximize View (Toggle Header)">
                        <i class="fa-solid fa-expand" id="maximizeIcon" style="font-size: 13px;"></i>
                    </button>

                    <!-- Font adjuster -->
                    <div class="font-adjuster" style="visibility: hidden;">
                        <button onclick="changeFontSize('decrease')" title="Decrease text size"><i class="fa-solid fa-minus"></i></button>
                        <span>Aa</span>
                        <button onclick="changeFontSize('increase')" title="Increase text size"><i class="fa-solid fa-plus"></i></button>
                    </div>


                </div>
            </div>

            <div class="workspace-body">
                <div class="tab-content" id="v-pills-tabContent">
                    {{-- Reader Pane --}}
                    <div class="tab-pane fade show active" id="v-pills-profile" role="tabpanel" aria-labelledby="v-pills-profile-tab">
                        <div class="reader-container">
                            <div id="display_content">
                                @php
                                    $readerLabel = 'Legislation Reader';
                                    if ($documentType === 'regulation' || $documentType === 'amendment_regulation') {
                                        $readerLabel = 'Legislative Instrument Reader';
                                    } elseif ($documentType === 'amendment_act') {
                                        $readerLabel = 'Amendment Act Reader';
                                    } elseif ($documentType === 'constitutional') {
                                        $readerLabel = 'Constitutional Instrument Reader';
                                    } elseif ($documentType === 'executive') {
                                        $readerLabel = 'Executive Instrument Reader';
                                    }
                                @endphp
                                <div class="toc-welcome">
                                    <div class="lf-welcome-top-row">
                                        <span class="lf-welcome-kicker">
                                            <i class="fa-solid fa-scale-balanced"></i>
                                            Ghana &middot; {{ $readerLabel }}
                                        </span>
                                        <button class="lf-welcome-toc-btn" onclick="openLeftSidebar()" title="Open Table of Contents" type="button">
                                            <i class="fa-solid fa-arrow-left" style="font-size: 11px;"></i>
                                            <span>Browse Sections</span>
                                        </button>
                                    </div>

                                    <h5 class="lf-welcome-title">{{ $activeAct['title'] }}</h5>
                                    <p class="lf-welcome-desc">Select any part or section from the Table of Contents on the left to read, highlight, bookmark, or listen hands-free.</p>

                                    <div class="lf-welcome-actions">
                                        @if($activeAct['preamble'] != null)
                                            @if($documentType === 'post_1992_legislation')
                                                <a class="post_preamble_content_link lf-welcome-btn-primary" sid="preamble" href="/new-laws/preamble/{{ $activeAct['id'] }}">
                                            @elseif($documentType === 'regulation')
                                                <a class="regulation_preamble_link lf-welcome-btn-primary" sid="preamble" href="/new-laws/regulation/preamble/{{ $activeAct['id'] }}">
                                            @elseif($documentType === 'constitutional')
                                                <a class="preamble_link lf-welcome-btn-primary" sid="preamble" href="/new-laws/constitutional-acts/preamble/{{ $activeAct['id'] }}">
                                            @elseif($documentType === 'executive')
                                                <a class="preamble_link lf-welcome-btn-primary" sid="preamble" href="/new-laws/executive-acts/preamble/{{ $activeAct['id'] }}">
                                            @elseif($documentType === 'amendment_act')
                                                <a class="preamble_link lf-welcome-btn-primary" sid="preamble" href="/new-laws/amended_preamble/{{ $activeAct['id'] }}">
                                            @elseif($documentType === 'amendment_regulation')
                                                <a class="preamble_link lf-welcome-btn-primary" sid="preamble" href="/new-laws/amended_regulation_acts/preamble/{{ $activeAct['id'] }}">
                                            @endif
                                                <i class="fa-solid fa-scroll"></i>
                                                <span>Read Act Introductory Text</span>
                                            </a>
                                        @endif
                                        <a href="/new-laws" class="lf-welcome-btn-secondary">
                                            <i class="fa-solid fa-gavel"></i>
                                            <span>Browse New Laws</span>
                                            <i class="fa-solid fa-arrow-right" style="font-size: 11px;"></i>
                                        </a>
                                    </div>

                                    <div class="lf-welcome-features">
                                        <div class="lf-welcome-feature">
                                            <span class="lf-welcome-feature-icon"><i class="fa-solid fa-list-ul"></i></span>
                                            <div>
                                                <div class="lf-welcome-feature-title">Section Tree</div>
                                                <div class="lf-welcome-feature-text">Jump to any section on the left</div>
                                            </div>
                                        </div>
                                        <div class="lf-welcome-feature">
                                            <span class="lf-welcome-feature-icon"><i class="fa-solid fa-headphones"></i></span>
                                            <div>
                                                <div class="lf-welcome-feature-title">Audio Reader</div>
                                                <div class="lf-welcome-feature-text">Listen to sections with speech controls</div>
                                            </div>
                                        </div>
                                        <div class="lf-welcome-feature">
                                            <span class="lf-welcome-feature-icon"><i class="fa-solid fa-bookmark"></i></span>
                                            <div>
                                                <div class="lf-welcome-feature-title">Bookmarks &amp; Notes</div>
                                                <div class="lf-welcome-feature-text">Save and annotate key provisions</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="display_view_all_section"></div>
                        </div>

                        @include('layouts.plain_view_no_subscription')
                        @include('layouts.plain_view_subscription_expiry')
                        @include('layouts.plain_view_downloaded_exceeded')
                        @include('layouts.plain_create_account')
                    </div>

                    {{-- Expanded Pane --}}
                    <div class="tab-pane fade" id="v-pills-messages" role="tabpanel" aria-labelledby="v-pills-messages-tab">
                        <div class="expanded-container">
                            <div id="acts_expanded_view">
                                <div class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-spinner fa-spin fa-2x mb-3" style="opacity: 0.3;"></i>
                                    <p>Loading full expanded act view...</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Split View Pane --}}
                    <div class="tab-pane fade" id="v-pills-split" role="tabpanel" aria-labelledby="v-pills-split-tab">
                        <div class="split-view-container split-direction-horizontal" id="splitViewContainer">
                            <!-- Panel A -->
                            <div class="split-panel active" id="splitPanelA" onclick="focusSplitPanel('A')">
                                <div class="split-panel-header" style="justify-content: space-between !important; flex-wrap: wrap; gap: 10px;">
                                    <div class="d-flex align-items-center" style="gap: 10px;">
                                        <span class="panel-badge" id="badgePanelA">Panel A (Active)</span>
                                        <!-- Panel Navigation Controls -->
                                        <div class="panel-nav-controls" style="display: flex; gap: 2px; background: rgba(255,255,255,0.05); border: 1px solid var(--border-color); border-radius: 6px; padding: 2px;">
                                            <button class="panel-nav-btn" onclick="navigatePanelSection('A', 'prev'); event.stopPropagation();" title="Previous Section" style="background: transparent; border: none; width: 22px; height: 22px; display: flex; align-items: center; justify-content: center; border-radius: 4px; color: var(--text-secondary); cursor: pointer; transition: all 0.2s ease;" onmouseover="this.style.background='rgba(255,255,255,0.1)'" onmouseout="this.style.background='transparent'">
                                                <i class="fa-solid fa-chevron-left" style="font-size: 10px; color: #fff;"></i>
                                            </button>
                                            <button class="panel-nav-btn" onclick="navigatePanelSection('A', 'next'); event.stopPropagation();" title="Next Section" style="background: transparent; border: none; width: 22px; height: 22px; display: flex; align-items: center; justify-content: center; border-radius: 4px; color: var(--text-secondary); cursor: pointer; transition: all 0.2s ease;" onmouseover="this.style.background='rgba(255,255,255,0.1)'" onmouseout="this.style.background='transparent'">
                                                <i class="fa-solid fa-chevron-right" style="font-size: 10px; color: #fff;"></i>
                                            </button>
                                        </div>
                                        <span class="loaded-title" id="titlePanelA" style="max-width: 180px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">No Section Loaded</span>
                                    </div>
                                    <div style="width: 200px;">
                                        <select class="form-control split-article-select" data-panel="A" style="height: 32px; font-size: 12px; padding: 2px 8px; border-radius: 7px; background-color: #ffffff; color: #0f172a; border: 1px solid #cbd5e1;">
                                            <option value="">-- Load Section --</option>
                                            @if($activeAct['preamble'] != null)
                                                @if($documentType === 'post_1992_legislation')
                                                    <option value="/new-laws/preamble/{{ $activeAct['id'] }}">Introductory Text</option>
                                                @elseif($documentType === 'regulation')
                                                    <option value="/new-laws/regulation/preamble/{{ $activeAct['id'] }}">Introductory Text</option>
                                                @elseif($documentType === 'constitutional')
                                                    <option value="/new-laws/constitutional-acts/preamble/{{ $activeAct['id'] }}">Introductory Text</option>
                                                @elseif($documentType === 'executive')
                                                    <option value="/new-laws/executive-acts/preamble/{{ $activeAct['id'] }}">Introductory Text</option>
                                                @elseif($documentType === 'amendment_act')
                                                    <option value="/new-laws/amended_preamble/{{ $activeAct['id'] }}">Introductory Text</option>
                                                @elseif($documentType === 'amendment_regulation')
                                                    <option value="/new-laws/amended_regulation_acts/preamble/{{ $activeAct['id'] }}">Introductory Text</option>
                                                @endif
                                            @endif
                                            @foreach($activeArticles as $art)
                                                @if($documentType === 'post_1992_legislation')
                                                    <option value="/new-laws/content/{{ $art->id }}">{{ $art->section }}</option>
                                                @elseif($documentType === 'regulation')
                                                    <option value="/new-laws/regulation_act/content/{{ $art->id }}">{{ $art->section }}</option>
                                                @elseif($documentType === 'constitutional')
                                                    <option value="/new-laws/constitutional-acts/content/{{ $art->id }}">{{ $art->section }}</option>
                                                @elseif($documentType === 'executive')
                                                    <option value="/new-laws/executive-acts/content/{{ $art->id }}">{{ $art->section }}</option>
                                                @elseif($documentType === 'amendment_act')
                                                    <option value="/new-laws/amended_act_content/{{ $art->id }}">{{ $art->section }}</option>
                                                @elseif($documentType === 'amendment_regulation')
                                                    <option value="/new-laws/amended_regulation_acts/content/{{ $art->id }}">{{ $art->section }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="split-panel-body" id="bodyPanelA">
                                    <div class="text-center py-5 text-muted">
                                        <i class="fa-solid fa-book-open fa-2x mb-3" style="opacity: 0.3;"></i>
                                        <p>Make sure this panel is active (highlighted border) and select any section from the dropdown at the top right of this panel (or the left Table of Contents) to compare.</p>
                                    </div>
                                </div>
                            </div>
                            <!-- Panel B -->
                            <div class="split-panel" id="splitPanelB" onclick="focusSplitPanel('B')">
                                <div class="split-panel-header" style="justify-content: space-between !important; flex-wrap: wrap; gap: 10px;">
                                    <div class="d-flex align-items-center" style="gap: 10px;">
                                        <span class="panel-badge" id="badgePanelB">Panel B</span>
                                        <!-- Panel Navigation Controls -->
                                        <div class="panel-nav-controls" style="display: flex; gap: 2px; background: rgba(255,255,255,0.05); border: 1px solid var(--border-color); border-radius: 6px; padding: 2px;">
                                            <button class="panel-nav-btn" onclick="navigatePanelSection('B', 'prev'); event.stopPropagation();" title="Previous Section" style="background: transparent; border: none; width: 22px; height: 22px; display: flex; align-items: center; justify-content: center; border-radius: 4px; color: var(--text-secondary); cursor: pointer; transition: all 0.2s ease;" onmouseover="this.style.background='rgba(255,255,255,0.1)'" onmouseout="this.style.background='transparent'">
                                                <i class="fa-solid fa-chevron-left" style="font-size: 10px; color: #fff;"></i>
                                            </button>
                                            <button class="panel-nav-btn" onclick="navigatePanelSection('B', 'next'); event.stopPropagation();" title="Next Section" style="background: transparent; border: none; width: 22px; height: 22px; display: flex; align-items: center; justify-content: center; border-radius: 4px; color: var(--text-secondary); cursor: pointer; transition: all 0.2s ease;" onmouseover="this.style.background='rgba(255,255,255,0.1)'" onmouseout="this.style.background='transparent'">
                                                <i class="fa-solid fa-chevron-right" style="font-size: 10px; color: #fff;"></i>
                                            </button>
                                        </div>
                                        <span class="loaded-title" id="titlePanelB" style="max-width: 180px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">No Section Loaded</span>
                                    </div>
                                    <div style="width: 200px;">
                                        <select class="form-control split-article-select" data-panel="B" style="height: 32px; font-size: 12px; padding: 2px 8px; border-radius: 7px; background-color: #ffffff; color: #0f172a; border: 1px solid #cbd5e1;">
                                            <option value="">-- Load Section --</option>
                                            @if($activeAct['preamble'] != null)
                                                @if($documentType === 'post_1992_legislation')
                                                    <option value="/new-laws/preamble/{{ $activeAct['id'] }}">Introductory Text</option>
                                                @elseif($documentType === 'regulation')
                                                    <option value="/new-laws/regulation/preamble/{{ $activeAct['id'] }}">Introductory Text</option>
                                                @elseif($documentType === 'constitutional')
                                                    <option value="/new-laws/constitutional-acts/preamble/{{ $activeAct['id'] }}">Introductory Text</option>
                                                @elseif($documentType === 'executive')
                                                    <option value="/new-laws/executive-acts/preamble/{{ $activeAct['id'] }}">Introductory Text</option>
                                                @elseif($documentType === 'amendment_act')
                                                    <option value="/new-laws/amended_preamble/{{ $activeAct['id'] }}">Introductory Text</option>
                                                @elseif($documentType === 'amendment_regulation')
                                                    <option value="/new-laws/amended_regulation_acts/preamble/{{ $activeAct['id'] }}">Introductory Text</option>
                                                @endif
                                            @endif
                                            @foreach($activeArticles as $art)
                                                @if($documentType === 'post_1992_legislation')
                                                    <option value="/new-laws/content/{{ $art->id }}">{{ $art->section }}</option>
                                                @elseif($documentType === 'regulation')
                                                    <option value="/new-laws/regulation_act/content/{{ $art->id }}">{{ $art->section }}</option>
                                                @elseif($documentType === 'constitutional')
                                                    <option value="/new-laws/constitutional-acts/content/{{ $art->id }}">{{ $art->section }}</option>
                                                @elseif($documentType === 'executive')
                                                    <option value="/new-laws/executive-acts/content/{{ $art->id }}">{{ $art->section }}</option>
                                                @elseif($documentType === 'amendment_act')
                                                    <option value="/new-laws/amended_act_content/{{ $art->id }}">{{ $art->section }}</option>
                                                @elseif($documentType === 'amendment_regulation')
                                                    <option value="/new-laws/amended_regulation_acts/content/{{ $art->id }}">{{ $art->section }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="split-panel-body" id="bodyPanelB">
                                    <div class="text-center py-5 text-muted">
                                        <i class="fa-solid fa-book-open fa-2x mb-3" style="opacity: 0.3;"></i>
                                        <p>Make sure this panel is active (highlighted border) and select any section from the dropdown at the top right of this panel (or the left Table of Contents) to compare.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Floating Back to Top Button for reading workspace -->
            <button id="workspace-back-to-top" class="workspace-back-to-top" title="Back to top">
                <i class="fa-solid fa-arrow-up"></i>
            </button>
        </main>

        <!-- Right Panel: Reader Tools -->
        <aside class="workspace-sidebar right-sidebar collapsed" id="rightSidebar">
            <div class="sidebar-header">
                <button class="toggle-sidebar-btn" onclick="toggleSidebar('right')" title="Collapse Info Panel">
                    <i class="fa-solid fa-angle-right"></i>
                </button>
                <h6>Reader Tools</h6>
            </div>
            <div class="sidebar-content">
                <div id="rightSidebarContent">

                    <!-- View Mode Selection Module -->
                    <div class="sidebar-view-modes mb-3" style="padding: 12px; background: rgba(255, 255, 255, 0.03); border-radius: 10px; border: 1px solid var(--border-color);">
                        <label style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--text-secondary); letter-spacing: 0.5px; display: flex; align-items: center; gap: 6px; margin-bottom: 10px;">
                            <i class="fa-solid fa-layer-group text-primary"></i> View Mode
                        </label>
                        <div class="d-flex flex-column" style="gap: 6px;">
                            <button class="btn btn-sm text-left d-flex align-items-center justify-content-between sidebar-view-btn active" id="btnViewReader" onclick="selectViewMode('reader')" style="font-size: 12px; font-weight: 600; padding: 8px 12px; border-radius: 6px; background: rgba(59, 130, 246, 0.15); border: 1px solid var(--accent); color: #fff;">
                                <span><i class="fa-solid fa-book-open mr-2" style="width: 16px;"></i> Reader View</span>
                                <i class="fa-solid fa-circle-check text-primary"></i>
                            </button>
                            <button class="btn btn-sm text-left d-flex align-items-center justify-content-between sidebar-view-btn" id="btnViewExpanded" onclick="selectViewMode('expanded')" style="font-size: 12px; font-weight: 600; padding: 8px 12px; border-radius: 6px; background: rgba(255, 255, 255, 0.04); border: 1px solid var(--border-color); color: var(--text-secondary); margin-top: 6px;">
                                <span><i class="fa-solid fa-expand mr-2" style="width: 16px;"></i> Expanded View</span>
                            </button>
                            <button class="btn btn-sm text-left d-flex align-items-center justify-content-between sidebar-view-btn" id="btnViewSplit" onclick="selectViewMode('split')" style="font-size: 12px; font-weight: 600; padding: 8px 12px; border-radius: 6px; background: rgba(255, 255, 255, 0.04); border: 1px solid var(--border-color); color: var(--text-secondary); margin-top: 6px;">
                                <span><i class="fa-solid fa-columns mr-2" style="width: 16px;"></i> Split View</span>
                            </button>
                        </div>
                    </div>

                    <div class="sidebar-divider sidebar-view-modes-divider"></div>

                    <!-- Reading Progress -->
                    <div class="reading-progress-wrap">
                        <div class="reading-progress-label">
                            <span>Reading Progress</span>
                            <span id="progressPercent">0%</span>
                        </div>
                        <div class="reading-progress-track">
                            <div class="reading-progress-fill" id="progressFill"></div>
                        </div>
                    </div>

                    <div class="sidebar-divider"></div>

                    @guest
                        <div class="guest-notes-teaser-card" onclick="if(typeof openNotesGateModal==='function'){ openNotesGateModal(); }" style="margin-top: 14px; margin-bottom: 20px; padding: 20px 16px; background: rgba(15, 23, 42, 0.6); border: 1px dashed rgba(15, 118, 110, 0.35); border-radius: 14px; text-align: center; cursor: pointer; transition: all 0.3s ease;">
                            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(15, 118, 110, 0.12); color: #0f766e; display: inline-flex; align-items: center; justify-content: center; font-size: 18px; margin-bottom: 10px;">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </div>
                            <h5 style="color: #fff; font-size: 13.5px; font-weight: 700; margin-bottom: 6px;">Personal Notes & Annotations</h5>
                            <p style="color: #94a3b8; font-size: 11.5px; line-height: 1.5; margin-bottom: 14px;">
                                Highlight key legal ratios and attach personal notes directly to judgment text.
                            </p>
                            <button type="button" style="width: 100%; padding: 10px 12px; background: linear-gradient(135deg, #0f766e 0%, #0d645d 100%); color: #070a13; font-weight: 700; font-size: 12px; border: none; border-radius: 8px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px;">
                                <i class="fa-solid fa-lock" style="font-size: 10px;"></i> Unlock Notes Feature
                            </button>
                        </div>
                    @else
                        <!-- Notes Section -->
                        <div class="notes-section" id="notesSection">
                            <div class="notes-section-header">
                                <i class="fa-solid fa-pen-to-square"></i> My Notes
                                <span class="notes-count-badge" id="notesCountBadge">0</span>
                            </div>

                            <!-- Highlighted text preview -->
                            <div class="highlighted-text-preview" id="highlightedTextPreview" style="display:none;">
                                <span class="close-highlight" onclick="clearHighlightedText()">&times;</span>
                                <span id="highlightedTextContent"></span>
                            </div>

                            <!-- Note textarea -->
                            <textarea class="note-textarea" id="noteTextarea" placeholder="Write your note here... Select text in the document and click 'Add Note' to attach it."></textarea>

                            <!-- Color picker -->
                            <div class="note-color-picker">
                                <label>Label:</label>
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

                            <!-- Saved notes list -->
                            <div class="notes-list" id="notesList">
                                <div class="notes-list-header">Saved Notes</div>

                                <!-- Search notes inside sidebar -->
                                <div class="notes-search-wrap">
                                    <i class="fa-solid fa-magnifying-glass"></i>
                                    <input type="text" class="notes-search-sidebar" id="sidebarNotesSearch" placeholder="Search saved notes..." oninput="filterSidebarNotes()">
                                </div>

                                <!-- Filter by color tag inside sidebar -->
                                <div class="notes-filter-tabs">
                                    <div class="notes-filter-tag active" data-filter="all" onclick="filterSidebarColor('all', this)">All</div>
                                    <div class="notes-filter-tag" data-filter="yellow" onclick="filterSidebarColor('yellow', this)">Yellow</div>
                                    <div class="notes-filter-tag" data-filter="blue" onclick="filterSidebarColor('blue', this)">Blue</div>
                                    <div class="notes-filter-tag" data-filter="green" onclick="filterSidebarColor('green', this)">Green</div>
                                    <div class="notes-filter-tag" data-filter="pink" onclick="filterSidebarColor('pink', this)">Pink</div>
                                    <div class="notes-filter-tag" data-filter="purple" onclick="filterSidebarColor('purple', this)">Purple</div>
                                </div>

                                <!-- Scroll viewport container -->
                                <div class="notes-container-scroll">
                                    <div id="notesContainer">
                                        <div style="text-align:center; padding:24px 16px; color: var(--text-muted); font-size:12px;">
                                            <i class="fa-regular fa-note-sticky" style="font-size:28px; margin-bottom:10px; display:block; opacity:0.35;"></i>
                                            No notes yet for this document
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endguest

                    <div class="sidebar-divider"></div>

                    <!-- Existing View Options -->
                    <div class="toc-sidebar-module">
                        @if ($documentType === 'post_1992_legislation')
                            @include('post_1992_legislation.new_container_main_act_page')
                        @elseif ($documentType === 'regulation')
                            @include('post_1992_legislation.new_container_main_regulation_acts_page')
                        @elseif ($documentType === 'amendment_act')
                            @include('post_1992_legislation.new_amends_container_main_act_page')
                        @elseif (in_array($documentType, ['constitutional', 'executive', 'amendment_regulation']))
                            <div class="premium-ad-card">
                                @include('ads.small_ads_image_main_page')
                            </div>
                        @endif
                    </div>
                    <div class="content-sidebar-module" style="display:none;">
                        @if ($documentType === 'post_1992_legislation')
                            @include('post_1992_legislation.container_details_main_act_page')
                        @elseif ($documentType === 'regulation')
                            @include('post_1992_legislation.new_container_details_main_regulation_acts_page')
                        @elseif ($documentType === 'constitutional')
                            @include('post_1992_legislation.container_details_main_constitutional_acts_page')
                        @elseif ($documentType === 'executive')
                            @include('post_1992_legislation.container_details_main_executive_acts_page')
                        @elseif ($documentType === 'amendment_act')
                            @include('post_1992_legislation.new_container_details_main_amended_acts_page')
                        @elseif ($documentType === 'amendment_regulation')
                            @include('post_1992_legislation.container_details_main_amended_regulation_acts_page')
                        @endif
                    </div>
                </div>
            </div>
        </aside>

        <!-- Right restore tab -->
        <button class="sidebar-restore-btn right-restore" id="rightRestoreBtn" onclick="toggleSidebar('right')" title="Reader Tools & Notes (Click to open)">
            <span class="pulse-dot"></span>
            <i class="fa-solid fa-angle-left" style="margin-top: 10px;"></i>
            <span style="font-size: 9px; font-weight: 700; text-transform: uppercase; writing-mode: vertical-rl; transform: rotate(180deg); margin-top: 6px; letter-spacing: 1px; color: var(--text-secondary);">Notes</span>
        </button>
        <!-- Integrated Audio Reader Panel -->
        <div id="audioPlayerBanner" class="pill-minimized audio-floating-pane" style="display: none; align-items: center; gap: 8px; background: rgba(17, 24, 39, 0.4); border: 1px solid var(--border-color); border-radius: 8px; padding: 3px 8px; height: 36px; flex-shrink: 0;">
            <!-- Left controls: Play / Pause / Stop -->
            <div class="d-flex align-items-center" style="gap: 4px;">
                <button id="audioPlayBtn" class="audio-player-btn play-btn" onclick="handleAudioPlay()" title="Play Speech" style="width: 26px; height: 26px; border-radius: 6px; font-size: 10px; padding: 0; display: flex; align-items: center; justify-content: center; background: rgba(255, 255, 255, 0.04); border: none; color: #fff; cursor: pointer;">
                    <i class="fa-solid fa-play"></i>
                </button>
                <button id="audioPauseBtn" class="audio-player-btn play-btn" onclick="handleAudioPause()" title="Pause Speech" style="display:none; background: var(--accent-gradient); width: 26px; height: 26px; border-radius: 6px; font-size: 10px; padding: 0; display: flex; align-items: center; justify-content: center; border: none; color: #fff; cursor: pointer;">
                    <i class="fa-solid fa-pause"></i>
                </button>
                <button id="audioStopBtn" class="audio-player-btn stop-btn" onclick="handleAudioStop()" title="Stop Speech" style="width: 26px; height: 26px; border-radius: 6px; font-size: 10px; padding: 0; display: flex; align-items: center; justify-content: center; background: rgba(255, 255, 255, 0.04); border: none; color: #fff; cursor: pointer;">
                    <i class="fa-solid fa-stop"></i>
                </button>
            </div>
            
            <!-- Status text -->
            <div class="audio-status-wrap" style="max-width: 100px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-size: 11px; color: var(--text-secondary); display: flex; flex-direction: column; justify-content: center; line-height: 1.2;">
                <span class="audio-status-label" id="audioStatusLabel" style="font-size: 10px; font-weight: 600;">Audio Off</span>
                <span class="audio-playing-title" id="audioPlayingTitle" style="display:none; font-size: 9px; color: var(--text-muted);"></span>
            </div>
            
            <!-- Mode selector dropdown -->
            <div id="audioModeSelectorContainer" style="display: flex; align-items: center;">
                <select class="form-control text-white bg-dark border-secondary" id="audioModeSelectDropdown" onchange="setAudioMode(this.value)" style="height: 26px; font-size: 11px; padding: 2px 5px; border-radius: 5px; width: 110px; background-color: rgba(17, 24, 39, 0.8) !important; color: #fff; border: 1px solid var(--border-color); outline: none;">
                    <option value="current">Current Article</option>
                    <option value="all">Read All</option>
                </select>
            </div>

            <!-- Split Layout controls -->
            <div id="splitLayoutControls" style="display: none; align-items: center; gap: 3px;">
                <button class="mode-btn active split-layout-btn" id="btnSplitHorizontal" onclick="setSplitDirection('horizontal')" title="Side-by-Side" style="height: 26px; font-size: 10px; padding: 2px 8px; border-radius: 5px; margin: 0; background: rgba(255,255,255,0.05); border: 1px solid var(--border-color); color: #fff; cursor: pointer;">
                    <i class="fa-solid fa-columns"></i> Side
                </button>
                <button class="mode-btn split-layout-btn" id="btnSplitVertical" onclick="setSplitDirection('vertical')" title="Stacked" style="height: 26px; font-size: 10px; padding: 2px 8px; border-radius: 5px; margin: 0; background: rgba(255,255,255,0.05); border: 1px solid var(--border-color); color: #fff; cursor: pointer;">
                    <i class="fa-solid fa-window-maximize" style="transform: rotate(90deg); font-size: 9px;"></i> Stack
                </button>
            </div>
            
            <!-- Settings Popover/Dropdown (Volume / Rate) -->
            <div class="dropdown">
                <button class="btn btn-sm btn-dark text-muted border-0 p-0" type="button" id="audioSettingsDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width: 26px; height: 26px; border-radius: 6px; display: flex; align-items: center; justify-content: center; background: transparent; cursor: pointer;">
                    <i class="fa-solid fa-sliders" style="font-size: 11px; color: var(--text-muted);"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-right bg-dark border-secondary p-3" aria-labelledby="audioSettingsDropdown" onclick="event.stopPropagation()" style="width: 250px; border-radius: 8px; margin-top: 10px; box-shadow: 0 8px 24px rgba(0,0,0,0.5); border: 1px solid var(--border-color); background-color: rgb(17, 24, 39) !important; z-index: 1050;">
                    <h6 class="dropdown-header text-white px-0 pb-2 mb-2 border-bottom border-secondary" style="font-size: 12px; font-weight: 700; color: #fff !important; border-bottom: 1px solid rgba(255,255,255,0.1) !important;">Audio Settings</h6>
                    
                    <div class="form-group mb-2">
                        <label class="text-muted mb-1" style="font-size: 10px; font-weight: 600; color: var(--text-secondary) !important;">Voice Engine</label>
                        <select id="audioVoiceSelect" class="form-control text-white bg-dark border-secondary" onchange="VoicePlayer.stop()" style="font-size: 11px; height: 28px; padding: 2px; background-color: rgba(0,0,0,0.5) !important; color: #fff;"></select>
                    </div>
                    <div class="form-group mb-0">
                        <label class="text-muted mb-1 d-flex justify-content-between" style="font-size: 10px; font-weight: 600; color: var(--text-secondary) !important;">
                            <span>Reading Speed</span>
                            <span class="text-warning" id="audioRateLabel">1.0x</span>
                        </label>
                        <input type="range" id="audioRateRange" class="w-100" min="0.5" max="2.0" step="0.1" value="1.0" onchange="updateRateLabel(this.value)" style="accent-color: var(--accent-light);">
                    </div>
                </div>
            </div>
            
            <!-- Restore Icon (Visible when minimized on mobile) -->
            <div class="audio-pill-restore-icon" onclick="toggleAudioPillMinimize(event)" title="Restore Audio Panel">
                <i class="fa-solid fa-headphones"></i>
            </div>

            <!-- Minimize Button (Visible on mobile) -->
            <button class="audio-minimize-pill-btn" onclick="toggleAudioPillMinimize(event)" title="Minimize Audio Panel" type="button">
                <i class="fa-solid fa-chevron-down"></i>
            </button>
        </div>
    </div>

    <!-- Act Selection Modal -->
    <div class="modal fade" id="viewActs" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"><i class="fa-solid fa-gavel mr-2"></i> Select New Laws</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true" style="color:#fff;">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <table class="table" id="datatable" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>All Legislation</th>
                                <th>Year</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $activeActsList = collect();
                                if ($documentType === 'post_1992_legislation') {
                                    $activeActsList = isset($actsOfParliaments) ? $actsOfParliaments : \App\Post1992Act::all();
                                } elseif ($documentType === 'regulation') {
                                    $activeActsList = isset($allRegulations) ? $allRegulations : \App\RegulationTitle::all();
                                } elseif ($documentType === 'constitutional') {
                                    $activeActsList = \App\ConstitutionalAct::all();
                                } elseif ($documentType === 'executive') {
                                    $activeActsList = \App\ExecutiveAct::all();
                                } elseif ($documentType === 'amendment_act') {
                                    $activeActsList = isset($allAmendments) ? $allAmendments : \App\AmendedTitle::all();
                                } elseif ($documentType === 'amendment_regulation') {
                                    $activeActsList = \App\AmendRegulationAct::all();
                                }
                            @endphp
                            @foreach($activeActsList as $actItem)
                                <tr>
                                    <td>
                                        @if($documentType === 'post_1992_legislation')
                                            <a href="/new-laws/table-of-content/{{$actItem->post_group}}/{{ $actItem->title }}/{{ $actItem->id}}">{{ $actItem->title }}</a>
                                        @elseif($documentType === 'regulation')
                                            <a href="/new-laws/regulation_acts_table_of_content/{{$actItem->act_category}}/{{ $actItem->title }}/{{ $actItem->id}}">{{ $actItem->title }}</a>
                                        @elseif($documentType === 'constitutional')
                                            <a href="/new-laws/constitutional-acts-table-of-content/{{$actItem->constitutional_group}}/{{ $actItem->title }}/{{ $actItem->id}}">{{ $actItem->title }}</a>
                                        @elseif($documentType === 'executive')
                                            <a href="/new-laws/executive-acts-table-of-content/{{$actItem->executive_group}}/{{ $actItem->title }}/{{ $actItem->id}}">{{ $actItem->title }}</a>
                                        @elseif($documentType === 'amendment_act')
                                            <a href="/new-laws/amended_acts_table_of_content/{{$actItem->post_category}}/{{ $actItem->title }}/{{ $actItem->id}}">{{ $actItem->title }}</a>
                                        @elseif($documentType === 'amendment_regulation')
                                            <a href="/new-laws/amended_regulation_acts_table_of_content/{{$actItem->act_category}}/{{ $actItem->title }}/{{ $actItem->id}}">{{ $actItem->title }}</a>
                                        @endif
                                    </td>
                                    <td>{{ $actItem->year }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js" integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js" integrity="sha384-B4gt1jrGC7Jh4AgTPSdUtOBvfO8shuf57BaghqFfPlYxofvL8/KUEfYiJOMMV+rV" crossorigin="anonymous"></script>

    <script src="{{ asset('js/tooltipster.bundle.min.js') }}"></script>
    <script src="{{ asset('js/print-preview.js') }}"></script>
    <script src="{{ asset('js/offcanvas.js') }}"></script>
    <script src="{{ asset('js/myscript.js') }}?v={{ file_exists(public_path('js/myscript.js')) ? filemtime(public_path('js/myscript.js')) : time() }}"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.js"></script>
    <!-- Sidebar control functions - isolated to prevent breakage from template data errors -->
    <script>
        // Audio Player layout responsive docking / floating helper
        function toggleAudioPillMinimize(e) {
            if (e) e.stopPropagation();
            const banner = document.getElementById('audioPlayerBanner');
            if (banner) {
                banner.classList.toggle('pill-minimized');
            }
        }
        window.toggleAudioPillMinimize = toggleAudioPillMinimize;

        function syncAudioPlayerLayout() {
            if (window.innerWidth <= 991) {
                $('#audioPlayerBanner').removeClass('audio-floating-pane');
                return;
            }
            $('#audioPlayerBanner').addClass('audio-floating-pane');
        }

        function updateMobileAudioBannerClasses() {
            const wrapper = document.querySelector('.workspace-wrapper');
            if (!wrapper) return;
            const leftSidebar = document.getElementById('leftSidebar');
            const rightSidebar = document.getElementById('rightSidebar');
            
            const leftOpen = leftSidebar && (window.innerWidth > 991 ? !leftSidebar.classList.contains('collapsed') : leftSidebar.classList.contains('open'));
            const rightOpen = rightSidebar && (window.innerWidth > 991 ? !rightSidebar.classList.contains('collapsed') : rightSidebar.classList.contains('open'));
            
            wrapper.classList.toggle('sidebar-open-left', leftOpen);
            wrapper.classList.toggle('sidebar-open-right', rightOpen);
        }

        function openLeftSidebar() {
            if (window.innerWidth > 991) {
                // Desktop: Open both sidebars & load first section
                setSidebarState('left', false);
                setSidebarState('right', false);
                const firstSection = $('#leftSidebar .panel-body a.content_link, #leftSidebar .panel-body a.regulation_content_link, #leftSidebar .panel-body a.constitutional_content_link, #leftSidebar .panel-body a.executive_content_link, #leftSidebar .panel-body a.amendments_content_link, #leftSidebar .panel-body a.amended_regulation_content_link').first();
                if (firstSection.length) {
                    const collapseParent = firstSection.closest('.collapse');
                    if (collapseParent.length && !collapseParent.hasClass('show')) {
                        collapseParent.addClass('show');
                    }
                    firstSection[0].click();
                }
            } else {
                setSidebarState('left', false);
                $('#leftSidebar .collapse').addClass('show');
                $('#leftSidebar .panel-heading a').removeClass('collapsed').attr('aria-expanded', 'true');
                const sidebarContent = $('#leftSidebar .sidebar-content');
                if (sidebarContent.length) {
                    sidebarContent.animate({ scrollTop: 0 }, 300);
                }
                const backdrop = document.getElementById('mobileWorkspaceBackdrop');
                if (backdrop) {
                    backdrop.classList.add('active');
                }
            }
        }

        // Sidebar Toggle Handler
        function toggleSidebar(side) {
            const sidebar = document.getElementById(side + 'Sidebar');
            const restoreBtn = document.getElementById(side + 'RestoreBtn');
            const backdrop = document.getElementById('mobileWorkspaceBackdrop');
            if (!sidebar) return;
            
            sidebar.classList.add('sidebar-animating');
            const isCurrentlyCollapsed = sidebar.classList.contains('collapsed') || (window.innerWidth <= 991 && !sidebar.classList.contains('open'));

            if (isCurrentlyCollapsed) {
                sidebar.classList.remove('collapsed');
                sidebar.classList.add('open');
                if (restoreBtn) restoreBtn.style.display = 'none';
                if (window.innerWidth <= 991 && backdrop) {
                    backdrop.classList.add('active');
                }
            } else {
                sidebar.classList.add('collapsed');
                sidebar.classList.remove('open');
                if (restoreBtn) restoreBtn.style.display = 'flex';
                if (window.innerWidth <= 991 && backdrop) {
                    backdrop.classList.remove('active');
                }
            }
            
            setTimeout(function() { sidebar.classList.remove('sidebar-animating'); }, 350);
            updateMobileAudioBannerClasses();
            
            if (side === 'right') {
                window._userCollapsedRight = sidebar.classList.contains('collapsed');
                syncAudioPlayerLayout();
            }
        }

        function closeMobileSidebars() {
            setSidebarState('left', true);
            setSidebarState('right', true);
            const backdrop = document.getElementById('mobileWorkspaceBackdrop');
            if (backdrop) backdrop.classList.remove('active');
            updateMobileAudioBannerClasses();
        }

        function setSidebarState(side, collapsed, animate) {
            const sidebar = document.getElementById(side + 'Sidebar');
            const restoreBtn = document.getElementById(side + 'RestoreBtn');
            if (!sidebar) return;
            
            if (window.innerWidth <= 991 && !collapsed && side === 'right') {
                collapsed = true;
            }

            if (animate) {
                sidebar.classList.add('sidebar-animating');
                setTimeout(function() { sidebar.classList.remove('sidebar-animating'); }, 350);
            }

            if (collapsed) {
                sidebar.classList.add('collapsed');
                sidebar.classList.remove('open');
                if (restoreBtn) restoreBtn.style.display = 'flex';
            } else {
                sidebar.classList.remove('collapsed');
                sidebar.classList.add('open');
                if (restoreBtn) restoreBtn.style.display = 'none';
            }
            
            updateMobileAudioBannerClasses();
        }

        // Font Size adjusters
        var currentSizeLevel = 1.0; 
        function changeFontSize(action) {
            var reader = document.getElementById('display_content');
            var expanded = document.getElementById('acts_expanded_view');
            
            if (action === 'increase') {
                if (currentSizeLevel < 1.4) currentSizeLevel += 0.1;
            } else {
                if (currentSizeLevel > 0.8) currentSizeLevel -= 0.1;
            }
            
            if (reader) reader.style.fontSize = currentSizeLevel + 'rem';
            if (expanded) expanded.style.fontSize = currentSizeLevel + 'rem';
        }



        // Show all toolbar elements when content is loaded
        function showToolbarElements() {
            if (typeof $ === 'undefined') return;
            // Show View Mode dropdown
            $('#viewModeSelectorWrap').removeClass('tab-hidden-initially').css('display', '');
            // Show search box and font adjusters
            $('.content-search-box').css('visibility', 'visible');
            $('.font-adjuster').css('visibility', 'visible');
            // Show article navigation arrows
            if ($('#v-pills-profile-tab').hasClass('active')) {
                $('#readerArticleNav').css('display', 'flex');
            } else {
                $('#readerArticleNav').hide();
            }
            // Show audio player banner
            $('#audioPlayerBanner').css('display', 'flex');
            syncAudioPlayerLayout();
        }

        // Attach click handlers as soon as jQuery is ready
        if (typeof $ !== 'undefined') {
            $(document).on('click', '.pre_content_link, .pre_preamble_content_link, .previous_content_pre_act, .next_content_pre_act, .content_link, .regulation_content_link, .constitution_content_link, .executive_content_link, .amendments_content_link, .amended_regulation_content_link, .post_preamble_content_link, .regulation_preamble_link, .preamble_link, .amendments_preamble_link, .previous_content_act, .next_content_act, .previous_constitutional_acts, .next_constitutional_acts, .previous_executive_acts, .next_executive_acts, .previous_content_regulation, .next_content_regulation, .previous_content_amendments, .next_content_amendments, .previous_amended_under_act, .next_amended_under_act, .previous_amendment_under_regulation, .next_amendment_under_regulation', function() {
                showToolbarElements();
            });

            // Also set up a MutationObserver on #display_content as a fallback
            $(document).ready(function() {
                var displayEl = document.getElementById('display_content');
                if (displayEl) {
                    var toolbarObserver = new MutationObserver(function() {
                        var hasWelcome = displayEl.querySelector('.toc-welcome');
                        if (!hasWelcome) {
                            showToolbarElements();
                        }
                    });
                    toolbarObserver.observe(displayEl, { childList: true, subtree: true });
                }
            });
        }
    </script>

    <script>
        // Datatables activation
        $(document).ready(function(){
            $('#datatable').DataTable({
                "pageLength": 10,
                "ordering": true,
                "responsive": true
            });

            // Observer to dynamically hide/show search input and font size adjuster on welcome screen
            function checkWelcomeScreenState() {
                const isExpandedOrSplit = (typeof window.currentViewMode !== 'undefined' && (window.currentViewMode === 'expanded' || window.currentViewMode === 'split')) ||
                                          $('#v-pills-messages-tab').hasClass('active') ||
                                          $('#v-pills-messages').hasClass('active') ||
                                          $('#v-pills-split-tab').hasClass('active') ||
                                          $('#v-pills-split').hasClass('active');
                if (isExpandedOrSplit) {
                    $('.tab-hidden-initially').removeClass('tab-hidden-initially');
                    $('.reading-toolbar').css('display', 'flex').show();
                    $('.content-search-box').css('visibility', 'visible');
                    $('.font-adjuster').css('visibility', 'visible');
                    $('#viewModeSelectorWrap').removeClass('tab-hidden-initially');
                    $('#readerArticleNav').hide();
                    $('#audioPlayerBanner').css('display', 'flex');
                    return;
                }

                const hasWelcome = $('#display_content').find('.toc-welcome').length > 0;
                if (hasWelcome) {
                    $('.content-search-box').css('visibility', 'hidden');
                    $('.font-adjuster').css('visibility', 'hidden');
                    $('#viewModeSelectorWrap').addClass('tab-hidden-initially');
                    $('#readerArticleNav').hide();
                    $('#audioPlayerBanner').hide();
                    if (window.innerWidth <= 991) {
                        $('.reading-toolbar').hide();
                    } else {
                        $('.reading-toolbar').show();
                    }
                } else {
                    $('.reading-toolbar').show();
                    $('.content-search-box').css('visibility', 'visible');
                    $('.font-adjuster').css('visibility', 'visible');
                    $('#viewModeSelectorWrap').removeClass('tab-hidden-initially');
                    const isReaderActive = !$('#v-pills-messages').hasClass('active') && !$('#v-pills-split').hasClass('active');
                    if (isReaderActive) {
                        $('#readerArticleNav').css('display', 'flex');
                        $('.toc-sidebar-module').hide();
                        $('.content-sidebar-module').show();
                        if (window.innerWidth > 991 && !window._userCollapsedRight) setSidebarState('right', false);
                    } else {
                        $('#readerArticleNav').hide();
                    }
                    $('#audioPlayerBanner').css('display', 'flex');
                    if (typeof updateActiveTOCHighlight === 'function') {
                        updateActiveTOCHighlight();
                    }
                }
            }

            $(window).on('resize', function() {
                checkWelcomeScreenState();
            });

            const welcomeObserver = new MutationObserver(function() {
                checkWelcomeScreenState();
            });
            
            const displayEl = document.getElementById('display_content');
            if (displayEl) {
                welcomeObserver.observe(displayEl, { childList: true });
                checkWelcomeScreenState();
            }

            if (window.innerWidth <= 991) {
                setSidebarState('left', true);
                setSidebarState('right', true);
            }
            
        });

        // Close user dropdown on click outside
        document.addEventListener('click', (e) => {
            const dropdown = document.getElementById('userDropdown');
            if (dropdown && !dropdown.contains(e.target)) {
                dropdown.classList.remove('active');
            }
        });

        // Copy/paste protection
        $(document).ready(function () {
            $('body').bind('cut copy paste', function (e) {
                e.preventDefault();
            });
        });


        // Toggle expanded view tab programmatically from button clicks
        $(document).on('click', '.toggle_expanded_view, .expanded_link', function(e) {
            e.preventDefault();
            // Reveal all toolbar elements that are hidden until first article load
            window.currentViewMode = 'expanded';
            $('.tab-hidden-initially').removeClass('tab-hidden-initially');
            $('.reading-toolbar').css('display', 'flex');
            $('.content-search-box').css('visibility', 'visible');
            $('.font-adjuster').css('visibility', 'visible');
            $('#audioPlayerBanner').css('display', 'flex');
            $('#readerArticleNav').hide();
            $('#v-pills-messages-tab').trigger('click');
        });

        // Dynamic Right sidebar module switcher and auto sidebar toggle based on Active Tab
        $('#tabs a[data-toggle="pill"]').on('shown.bs.tab', function (e) {
            const targetId = $(e.target).attr('href');
            
            // Sync View Mode Selector dropdown button state
            $('#viewModeSelectorWrap .dropdown-item').removeClass('active');
            if (targetId === '#v-pills-profile') {
                window.currentViewMode = 'reader';
                $(`#viewModeSelectorWrap .dropdown-item[onclick*="selectViewMode('reader')"]`).addClass('active');
                $('#viewModeSelectorBtn span').html('<i class="fa-solid fa-book-open mr-2"></i> Reader');
            } else if (targetId === '#v-pills-messages') {
                window.currentViewMode = 'expanded';
                $(`#viewModeSelectorWrap .dropdown-item[onclick*="selectViewMode('expanded')"]`).addClass('active');
                $('#viewModeSelectorBtn span').html('<i class="fa-solid fa-expand mr-2"></i> Expanded View');
            } else if (targetId === '#v-pills-split') {
                window.currentViewMode = 'split';
                $(`#viewModeSelectorWrap .dropdown-item[onclick*="selectViewMode('split')"]`).addClass('active');
                $('#viewModeSelectorBtn span').html('<i class="fa-solid fa-columns mr-2"></i> Split View');
            }
                      // Switch sidebar sub-modules
            if (targetId === '#v-pills-profile') {
                setSidebarState('left', true);
                setSidebarState('right', true);
                closeMobileSidebars();
                
                const hasWelcome = $('#display_content').find('.toc-welcome').length > 0;
                if (hasWelcome) {
                    $('.toc-sidebar-module').show();
                    $('.content-sidebar-module').hide();
                    $('#readerArticleNav').hide();
                } else {
                    $('.toc-sidebar-module').hide();
                    $('.content-sidebar-module').show();
                    if (window.innerWidth > 991) setSidebarState('right', false);
                    $('#readerArticleNav').css('display', 'flex');
                }
                $('#splitLayoutControls').hide();
                $('#audioModeSelectorContainer').show();
            } else if (targetId === '#v-pills-messages') {
                setSidebarState('left', true);
                setSidebarState('right', true);
                closeMobileSidebars();
                $('.toc-sidebar-module').hide();
                $('.content-sidebar-module').hide();
                $('#splitLayoutControls').hide();
                $('#audioModeSelectorContainer').hide();
            } else if (targetId === '#v-pills-split') {
                setSidebarState('left', true);
                setSidebarState('right', true);
                closeMobileSidebars();
                $('.toc-sidebar-module').hide();
                $('.content-sidebar-module').hide();
                $('#splitLayoutControls').css('display', 'flex');
                $('#audioModeSelectorContainer').hide();
                $('#readerArticleNav').hide();
                if (typeof setAudioMode === 'function') setAudioMode('current');
                
                // Trigger auto load of split A/B if empty
                if (!$('#bodyPanelA').attr('data-loaded-sid')) {
                    const firstOption = $('.split-article-select[data-panel="A"] option:eq(1)').val();
                    if (firstOption) {
                        $('.split-article-select[data-panel="A"]').val(firstOption).trigger('change');
                    }
                }
                if (!$('#bodyPanelB').attr('data-loaded-sid')) {
                    const secondOption = $('.split-article-select[data-panel="B"] option:eq(2)').val() || $('.split-article-select[data-panel="B"] option:eq(1)').val();
                    if (secondOption) {
                        $('.split-article-select[data-panel="B"]').val(secondOption).trigger('change');
                    }
                }
            }
            if (typeof updateActiveTOCHighlight === 'function') {
                updateActiveTOCHighlight();
            }
        });

        // Toggle modules on left sidebar link clicks
        $(document).on('click', '.pre_content_link, .pre_preamble_content_link, .previous_content_pre_act, .next_content_pre_act, .content_link, .regulation_content_link, .constitution_content_link, .executive_content_link, .amendments_content_link, .amended_regulation_content_link, .post_preamble_content_link, .regulation_preamble_link, .preamble_link, .amendments_preamble_link, .previous_content_act, .next_content_act, .previous_constitutional_acts, .next_constitutional_acts, .previous_executive_acts, .next_executive_acts, .previous_content_regulation, .next_content_regulation, .previous_content_amendments, .next_content_amendments, .previous_amended_under_act, .next_amended_under_act, .previous_amendment_under_regulation, .next_amendment_under_regulation', function() {
            // Don't switch view mode or update TOC if a guest restriction modal is open
            if (window._sectionClickModalOpen) return;

            if (window.currentViewMode === 'expanded') {
                selectViewMode('reader');
            }
            $('.toc-sidebar-module').hide();
            $('.content-sidebar-module').show();
            if (window.innerWidth <= 991) {
                closeMobileSidebars();
            }
            
            const sid = $(this).attr('sid');
            console.log('[TOC-DEBUG] Inline click handler fired, sid:', sid, 'element:', this);
            if (sid) {
                updateActiveTOCHighlight(sid);
                // Robust fallback: re-apply highlight after AJAX content loads
                setTimeout(function() {
                    console.log('[TOC-DEBUG] Delayed re-highlight for sid:', sid);
                    updateActiveTOCHighlight(sid);
                }, 500);
            }
        });

        // Realtime Table of Contents Search Filter
        $('#tocSearch').on('input', function() {
            const query = $(this).val().toLowerCase();
            
            if (!query) {
                $('.panel-group .panel').show();
                $('.panel-body li').show();
                return;
            }
            
            $('.panel-group .panel').each(function() {
                const chapter = $(this);
                const chapterTitle = chapter.find('.panel-heading').text().toLowerCase();
                let matches = false;
                
                chapter.find('.panel-body li').each(function() {
                    const article = $(this);
                    const articleText = article.text().toLowerCase();
                    
                    if (articleText.includes(query)) {
                        article.show();
                        matches = true;
                    } else {
                        article.hide();
                    }
                });
                
                if (chapterTitle.includes(query) || matches) {
                    chapter.show();
                    chapter.find('.collapse').addClass('show');
                } else {
                    chapter.hide();
                }
            });
        });

        /* ============================================
           KEYWORD IN-DOCUMENT SEARCH & HIGHLIGHTS
           ============================================ */
        let searchMatches = [];
        let currentMatchIndex = -1;
        let originalArticleHTML = '';
        let originalExpandedHTML = '';
        let originalPanelHTML = { A: '', B: '' };

        $('#keywordSearch').on('input', function() {
            const query = $(this).val().trim();
            highlightKeyword(query);
        });

        // Trigger search on Enter keypress or clear on Escape
        $('#keywordSearch').on('keypress', function(e) {
            if (e.which === 13) {
                e.preventDefault();
                navigateMatches('next');
            }
        }).on('keyup', function(e) {
            if (e.key === 'Escape' || e.keyCode === 27) {
                clearKeywordSearch();
            }
        });

        function clearKeywordSearch() {
            $('#keywordSearch').val('').focus();
            highlightKeyword('');
            updateSearchUI();
        }
        window.clearKeywordSearch = clearKeywordSearch;

        function clearDOMHighlights(container) {
            if (!container) return;
            const marks = container.querySelectorAll('mark.highlight-match');
            marks.forEach(mark => {
                const parent = mark.parentNode;
                if (parent) {
                    parent.replaceChild(document.createTextNode(mark.textContent), mark);
                    parent.normalize();
                }
            });
        }

        function highlightKeyword(query) {
            const isExpanded = $('#v-pills-messages-tab').hasClass('active');
            const isSplit = $('#v-pills-split-tab').hasClass('active');
            
            let container = null;
            if (isExpanded) {
                container = document.getElementById('acts_expanded_view');
            } else if (isSplit) {
                container = document.getElementById(`bodyPanel${activeSplitPanel}`);
            } else {
                container = document.getElementById('display_content');
            }
            
            if (!container) return;

            // Clear any existing highlighted mark tags from DOM first
            clearDOMHighlights(container);

            // Restore/save original clean HTML (only if clean/uncontaminated)
            if (isExpanded) {
                if (originalExpandedHTML && !originalExpandedHTML.includes('class="highlight-match"')) {
                    container.innerHTML = originalExpandedHTML;
                } else {
                    originalExpandedHTML = container.innerHTML;
                }
            } else if (isSplit) {
                if (originalPanelHTML[activeSplitPanel] && !originalPanelHTML[activeSplitPanel].includes('class="highlight-match"')) {
                    container.innerHTML = originalPanelHTML[activeSplitPanel];
                } else {
                    originalPanelHTML[activeSplitPanel] = container.innerHTML;
                }
            } else {
                if (originalArticleHTML && !originalArticleHTML.includes('class="highlight-match"')) {
                    container.innerHTML = originalArticleHTML;
                } else {
                    originalArticleHTML = container.innerHTML;
                }
            }

            searchMatches = [];
            currentMatchIndex = -1;
            updateSearchUI();

            if (!query || query.length < 2) return;

            // Select all child text nodes under target container, excluding script/style elements
            const nodes = [];
            const walker = document.createTreeWalker(
                container, 
                NodeFilter.SHOW_TEXT, 
                {
                    acceptNode: function(node) {
                        const parent = node.parentNode;
                        if (parent) {
                            const tagName = parent.tagName.toLowerCase();
                            if (tagName === 'script' || tagName === 'style' || tagName === 'noscript') {
                                return NodeFilter.FILTER_REJECT;
                            }
                        }
                        return NodeFilter.FILTER_ACCEPT;
                    }
                }, 
                false
            );
            while (walker.nextNode()) {
                nodes.push(walker.currentNode);
            }

            const escapedQuery = escapeRegExp(query);
            const regex = new RegExp('(' + escapedQuery + ')', 'gi');

            nodes.forEach(node => {
                const text = node.nodeValue;
                if (!text || !text.trim()) return;

                const testRegex = new RegExp(escapedQuery, 'i');
                if (testRegex.test(text)) {
                    const span = document.createElement('span');
                    span.innerHTML = text.replace(regex, '<mark class="highlight-match">$1</mark>');
                    node.parentNode.replaceChild(span, node);
                }
            });

            // Find all newly inserted highlighted tags
            searchMatches = container.querySelectorAll('mark.highlight-match');

            if (searchMatches.length > 0) {
                currentMatchIndex = 0;
                searchMatches[currentMatchIndex].classList.add('active-match');
                searchMatches[currentMatchIndex].scrollIntoView({ behavior: 'smooth', block: 'center' });
            }

            updateSearchUI();
        }

        function escapeRegExp(string) {
            return string.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
        }

        function navigateMatches(direction) {
            if (searchMatches.length === 0) return;

            if (currentMatchIndex >= 0 && currentMatchIndex < searchMatches.length) {
                searchMatches[currentMatchIndex].classList.remove('active-match');
            }

            if (direction === 'next') {
                currentMatchIndex = (currentMatchIndex + 1) % searchMatches.length;
            } else {
                currentMatchIndex = (currentMatchIndex - 1 + searchMatches.length) % searchMatches.length;
            }

            searchMatches[currentMatchIndex].classList.add('active-match');
            searchMatches[currentMatchIndex].scrollIntoView({ behavior: 'smooth', block: 'center' });
            updateSearchUI();
        }

        function updateSearchUI() {
            const countEl = document.getElementById('searchMatchCount');
            const navEl = document.getElementById('searchNavArrows');
            const clearBtn = document.getElementById('searchClearBtn');
            const query = $('#keywordSearch').val();

            if (clearBtn) {
                clearBtn.style.display = (query && query.length > 0) ? 'flex' : 'none';
            }

            if (searchMatches.length > 0) {
                countEl.textContent = (currentMatchIndex + 1) + ' / ' + searchMatches.length;
                countEl.style.display = 'block';
                navEl.style.display = 'flex';
            } else {
                countEl.style.display = 'none';
                navEl.style.display = 'none';
            }
        }

        // Reset search states when a new article is loaded via AJAX
        $(document).on('click', '.content_link, .pre_content_link, .constitutional_content_link, .executive_content_link, .sinlge_amended_act_content_link, .amended_regulation_content_link, .post_preamble_content_link, .regulation_preamble_link, .preamble_link, .amendments_preamble_link, .pre_preamble_content_link', function() {
            $('#keywordSearch').val('');
            originalArticleHTML = '';
            originalExpandedHTML = '';
            originalPanelHTML = { A: '', B: '' };
            searchMatches = [];
            currentMatchIndex = -1;
            updateSearchUI();
        });

        /* ============================================
           PREMIUM WEB SPEECH SYNTHESIS CONTROLLER
           ============================================ */
        
        @php
            $mappedArticles = $activeArticles->map(function($article) {
                return [
                    'id' => $article->id,
                    'section' => $article->section,
                    'articles' => strip_tags($article->content)
                ];
            })->values();
        @endphp
        const allArticlesData = @json($mappedArticles);
        const preambleText = @json(strip_tags($activeAct['preamble'] ?? ''));
        const pre1992ActId = @json($activeAct['id']);
        const pre1992Group = @json($actGroup);
        const pre1992Title = @json($activeAct['title']);
        const activeDocumentType = @json($documentType);

        let contentBaseUrl = '/new-laws/content';
        let preambleBaseUrl = '/new-laws/preamble';
        if (activeDocumentType === 'regulation') {
            contentBaseUrl = '/new-laws/regulation_act/content';
            preambleBaseUrl = '/new-laws/regulation/preamble';
        } else if (activeDocumentType === 'constitutional') {
            contentBaseUrl = '/new-laws/constitutional-acts/content';
            preambleBaseUrl = '/new-laws/constitutional-acts/preamble';
        } else if (activeDocumentType === 'executive') {
            contentBaseUrl = '/new-laws/executive-acts/content';
            preambleBaseUrl = '/new-laws/executive-acts/preamble';
        } else if (activeDocumentType === 'amendment_act') {
            contentBaseUrl = '/new-laws/amended_acts/content';
            preambleBaseUrl = '/new-laws/amended_acts/preamble';
        } else if (activeDocumentType === 'amendment_regulation') {
            contentBaseUrl = '/new-laws/amended_regulation_act/content';
            preambleBaseUrl = '/new-laws/amended_regulation_act/preamble';
        }

        let voices = [];
        function populateVoiceList() {
            if (typeof speechSynthesis === 'undefined') return;
            voices = speechSynthesis.getVoices();
            const voiceSelect = document.getElementById('audioVoiceSelect');
            if (!voiceSelect) return;
            
            const currentSelection = voiceSelect.value;
            voiceSelect.innerHTML = '';
            
            voices.forEach((voice, i) => {
                const option = document.createElement('option');
                option.textContent = `${voice.name} (${voice.lang})`;
                option.value = i;
                if (voice.lang.includes('en') || voice.default) {
                    option.selected = true;
                }
                voiceSelect.appendChild(option);
            });
            
            if (currentSelection && voiceSelect.querySelector(`option[value="${currentSelection}"]`)) {
                voiceSelect.value = currentSelection;
            }
        }

        populateVoiceList();
        if (speechSynthesis.onvoiceschanged !== undefined) {
            speechSynthesis.onvoiceschanged = populateVoiceList;
        }

        const VoicePlayer = {
            queue: [],
            currentIndex: 0,
            isPlaying: false,
            isPaused: false,
            utterance: null,
            sentenceQueue: [],
            currentSentenceIndex: 0,
            
            play(items) {
                this.stop();
                this.queue = items;
                this.currentIndex = 0;
                this.isPlaying = true;
                this.isPaused = false;
                this.playNextArticle();
            },
            
            playNextArticle() {
                if (this.currentIndex >= this.queue.length) {
                    this.stop();
                    updatePlayerUI('stopped');
                    return;
                }
                
                const item = this.queue[this.currentIndex];
                
                if (item.id) {
                    highlightPlayingArticle(item.id);
                }
                
                // If it is an article and it's not the currently loaded one, load it programmatically
                if (item.id && String(gsid) !== String(item.id)) {
                    loadArticleProgrammatically(item.id, () => {
                        this.startReadingArticle(item);
                    });
                } else {
                    this.startReadingArticle(item);
                }
            },
            
            startReadingArticle(item) {
                // Wrap and get all sentences from the reader content
                const sentences = prepareSentencesForHighlighting();
                
                this.sentenceQueue = sentences;
                this.currentSentenceIndex = 0;
                
                if (this.sentenceQueue.length === 0) {
                    // Fallback if no text could be parsed
                    this.sentenceQueue = [{ el: null, text: item.text }];
                }
                
                this.speakCurrentSentence();
            },
            
            speakCurrentSentence() {
                if (!this.isPlaying) return;
                if (this.isPaused) return;
                
                if (this.currentSentenceIndex >= this.sentenceQueue.length) {
                    // Finished reading all sentences of this article, proceed to next article
                    this.currentIndex++;
                    this.playNextArticle();
                    return;
                }
                
                const sentenceItem = this.sentenceQueue[this.currentSentenceIndex];
                
                // Highlight current sentence
                clearSentenceHighlights();
                if (sentenceItem.el) {
                    sentenceItem.el.classList.add('active-sentence');
                    sentenceItem.el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
                
                updatePlayerUI('playing', this.queue[this.currentIndex].title);
                
                this.utterance = new SpeechSynthesisUtterance(sentenceItem.text);
                
                // Set voice
                const voiceSelect = document.getElementById('audioVoiceSelect');
                if (voiceSelect && voices[voiceSelect.value]) {
                    this.utterance.voice = voices[voiceSelect.value];
                }
                
                // Set rate
                const rateRange = document.getElementById('audioRateRange');
                if (rateRange) {
                    this.utterance.rate = parseFloat(rateRange.value);
                }
                
                this.utterance.onend = () => {
                    if (sentenceItem.el) {
                        sentenceItem.el.classList.remove('active-sentence');
                    }
                    if (this.isPlaying && !this.isPaused) {
                        this.currentSentenceIndex++;
                        this.speakCurrentSentence();
                    }
                };
                
                this.utterance.onerror = (e) => {
                    console.error("Speech error", e);
                    if (sentenceItem.el) {
                        sentenceItem.el.classList.remove('active-sentence');
                    }
                    if (e.error !== 'interrupted') {
                        this.currentSentenceIndex++;
                        this.speakCurrentSentence();
                    }
                };
                
                window.speechSynthesis.speak(this.utterance);
            },
            
            pause() {
                if (this.isPlaying && !this.isPaused) {
                    window.speechSynthesis.pause();
                    this.isPaused = true;
                    updatePlayerUI('paused');
                }
            },
            
            resume() {
                if (this.isPlaying && this.isPaused) {
                    if (window.speechSynthesis.paused) {
                        window.speechSynthesis.resume();
                    } else {
                        this.speakCurrentSentence();
                    }
                    this.isPaused = false;
                    updatePlayerUI('playing', this.queue[this.currentIndex] ? this.queue[this.currentIndex].title : '');
                }
            },
            
            stop() {
                this.isPlaying = false;
                this.isPaused = false;
                window.speechSynthesis.cancel();
                if (this.utterance) {
                    this.utterance.onend = null;
                    this.utterance.onerror = null;
                }
                this.utterance = null;
                clearSentenceHighlights();
                clearActiveArticleHighlight();
                updatePlayerUI('stopped');
            }
        };

        function prepareSentencesForHighlighting() {
            let container = null;
            if ($('#v-pills-messages-tab').hasClass('active')) {
                container = document.getElementById('acts_expanded_view');
            } else if ($('#v-pills-split-tab').hasClass('active')) {
                const root = document.querySelector('.split-panel.active .split-panel-body');
                container = root ? root.querySelector('.content') : null;
            } else {
                container = document.getElementById('display_content');
            }
            
            if (!container) return [];
            
            // Check if sentences are already prepared
            if ($(container).find('.tts-sentence').length) {
                const list = [];
                $(container).find('.tts-sentence').each(function() {
                    list.push({
                        el: this,
                        text: $(this).text().trim()
                    });
                });
                return list;
            }
            
            const textNodes = [];
            const walker = document.createTreeWalker(container, NodeFilter.SHOW_TEXT, null, false);
            while (walker.nextNode()) {
                const parent = walker.currentNode.parentNode;
                if (parent && parent.tagName !== 'SCRIPT' && parent.tagName !== 'STYLE' && !parent.classList.contains('loaded-title') && !parent.classList.contains('panel-badge')) {
                    textNodes.push(walker.currentNode);
                }
            }
            
            const sentences = [];
            let sentenceIndex = 0;
            
            textNodes.forEach(node => {
                const val = node.nodeValue;
                if (!val || !val.trim()) return;
                
                const parts = val.split(/(?<=[.!?])\s+/);
                const spanContainer = document.createElement('span');
                
                parts.forEach(part => {
                    if (!part.trim()) return;
                    const span = document.createElement('span');
                    span.className = 'tts-sentence';
                    span.setAttribute('data-index', sentenceIndex++);
                    span.textContent = part + ' ';
                    spanContainer.appendChild(span);
                    
                    sentences.push({
                        el: span,
                        text: part.trim()
                    });
                });
                
                if (node.parentNode) {
                    node.parentNode.replaceChild(spanContainer, node);
                }
            });
            
            return sentences;
        }

        function clearSentenceHighlights() {
            $('.tts-sentence').removeClass('active-sentence');
        }

        function loadArticleProgrammatically(sid, callback) {
            const linkEl = $(`a.pre_content_link[sid="${sid}"]`);
            if (linkEl.length) {
                const observer = new MutationObserver((mutations, obs) => {
                    obs.disconnect();
                    setTimeout(callback, 250);
                });
                
                // Determine target container for mutation observation
                let displayEl = null;
                if ($('#v-pills-split-tab').hasClass('active')) {
                    displayEl = document.getElementById(`bodyPanel${activeSplitPanel}`);
                } else {
                    displayEl = document.getElementById('display_content');
                }
                
                if (displayEl) {
                    observer.observe(displayEl, { childList: true, subtree: true });
                }
                
                linkEl.trigger('click');
            } else {
                callback();
            }
        }

        let activeAudioMode = 'current';

        function setAudioMode(mode) {
            activeAudioMode = mode;
            
            // Sync dropdown value if exists
            const selectDropdown = document.getElementById('audioModeSelectDropdown');
            if (selectDropdown) {
                selectDropdown.value = mode;
            }
            
            // Update checkbox count visibility
            if (mode === 'selected') {
                $('#audioSelectionCount').show();
            } else {
                $('#audioSelectionCount').hide();
            }
            
            if (mode === 'all') {
                // Auto switch to Expanded View format when Read All is active
                selectViewMode('expanded');
            }
            
            if (VoicePlayer.isPlaying) {
                VoicePlayer.stop();
            }
        }

        function handleAudioPlay() {
            if (VoicePlayer.isPaused) {
                VoicePlayer.resume();
                return;
            }
            
            let playlist = [];
            
            if (activeAudioMode === 'current') {
                let container = null;
                let titleText = '';
                let articleBody = '';
                let idVal = typeof gsid !== 'undefined' ? gsid : null;
                
                if ($('#v-pills-messages-tab').hasClass('active')) {
                    // Expanded View
                    container = document.getElementById('acts_expanded_view');
                    titleText = 'Expanded Act View';
                    articleBody = $(container).text().trim();
                } else if ($('#v-pills-split-tab').hasClass('active')) {
                    // Split View
                    container = document.querySelector('.split-panel.active .split-panel-body');
                    const activeLetter = $('.split-panel.active').attr('id') === 'splitPanelA' ? 'A' : 'B';
                    titleText = $(`#titlePanel${activeLetter}`).text().trim();
                    const contentEl = container ? container.querySelector('.content') : null;
                    articleBody = contentEl ? $(contentEl).text().trim() : $(container).text().trim();
                } else {
                    // Reader View
                    container = document.getElementById('display_content');
                    if (container && container.querySelector('.toc-welcome')) {
                        alert("Please select a section from the left panel first.");
                        return;
                    }
                    titleText = $('#display_content .nav-links').text().trim();
                    articleBody = $('#display_content .content').text().trim();
                }
                
                playlist.push({
                    id: idVal,
                    title: titleText || 'Current Content',
                    text: (titleText ? titleText + ". " : "") + articleBody
                });
            } else if (activeAudioMode === 'all') {
                if (preambleText) {
                    playlist.push({
                        title: 'Introductory Text',
                        text: 'Introductory Text. ' + preambleText
                    });
                }
                allArticlesData.forEach(item => {
                    playlist.push({
                        id: item.id,
                        title: item.section,
                        text: item.section + ". " + item.articles
                    });
                });
            }
            
            if (playlist.length > 0) {
                VoicePlayer.play(playlist);
            }
        }

        function handleAudioPause() {
            VoicePlayer.pause();
        }

        // Expose function globally so inline onclick events work
        window.handleAudioPlay = handleAudioPlay;
        window.handleAudioPause = handleAudioPause;
        window.handleAudioStop = function() {
            VoicePlayer.stop();
        };
        window.setAudioMode = setAudioMode;
        window.updateRateLabel = updateRateLabel;

        function updateRateLabel(value) {
            const label = document.getElementById('audioRateLabel');
            if (label) label.textContent = parseFloat(value).toFixed(1) + 'x';
            
            if (VoicePlayer.isPlaying && !VoicePlayer.isPaused) {
                const currIdx = VoicePlayer.currentIndex;
                const queue = VoicePlayer.queue;
                VoicePlayer.stop();
                VoicePlayer.queue = queue;
                VoicePlayer.currentIndex = currIdx;
                VoicePlayer.isPlaying = true;
                VoicePlayer.speakCurrent();
            }
        }

        function updatePlayerUI(state, activeTitle = '') {
            const playBtn = document.getElementById('audioPlayBtn');
            const pauseBtn = document.getElementById('audioPauseBtn');
            const statusLabel = document.getElementById('audioStatusLabel');
            const titleEl = document.getElementById('audioPlayingTitle');
            
            if (state === 'playing') {
                if (playBtn) playBtn.style.display = 'none';
                if (pauseBtn) pauseBtn.style.display = 'flex';
                if (statusLabel) statusLabel.textContent = 'Now Reading';
                if (titleEl) {
                    if (activeTitle) {
                        titleEl.textContent = activeTitle;
                        titleEl.style.display = 'block';
                    }
                }
            } else if (state === 'paused') {
                if (playBtn) playBtn.style.display = 'flex';
                if (pauseBtn) pauseBtn.style.display = 'none';
                if (statusLabel) statusLabel.textContent = 'Paused';
            } else {
                if (playBtn) playBtn.style.display = 'flex';
                if (pauseBtn) pauseBtn.style.display = 'none';
                if (statusLabel) statusLabel.textContent = 'Audio Reader Off';
                if (titleEl) {
                    titleEl.style.display = 'none';
                    titleEl.textContent = '';
                }
            }
        }

        function updateReaderNavigation(activeSid) {
            const idsVal = $('#act_contents').val() || $('#regulation_under_act_contents').val() || $('#constitutional_act_contents').val() || $('#executive_act_contents').val() || $('#amends_under_act_contents').val() || $('#amends_under_regulations_contents').val();
            if (!idsVal) return;
            const ids = JSON.parse(idsVal);
            if (!ids || !ids.length) return;
            
            const prevBtn = $('{{ "." . $prevClass }}');
            const nextBtn = $('{{ "." . $nextClass }}');
            const isGuest = {{ Auth::check() ? 'false' : 'true' }};
            
            // Reset styles
            prevBtn.css({ opacity: 1, 'pointer-events': 'auto' });
            nextBtn.css({ opacity: 1, 'pointer-events': 'auto' });
            
            if (!activeSid || activeSid === 'preamble') {
                // We are on the preamble
                prevBtn.attr('href', 'javascript:;').css({ opacity: 0.5, 'pointer-events': 'none' });
                nextBtn.attr('href', `${contentBaseUrl}/${ids[0]}`);
            } else {
                const index = ids.findIndex(id => String(id) === String(activeSid));
                
                if (index === -1) {
                    prevBtn.attr('href', `${preambleBaseUrl}/${pre1992ActId}`);
                    nextBtn.attr('href', `${contentBaseUrl}/${ids[0]}`);
                } else if (index === 0) {
                    prevBtn.attr('href', `${preambleBaseUrl}/${pre1992ActId}`);
                    if (ids.length > 1) {
                        nextBtn.attr('href', `${contentBaseUrl}/${ids[1]}`);
                    } else {
                        nextBtn.attr('href', 'javascript:;').css({ opacity: 0.5, 'pointer-events': 'none' });
                    }
                } else {
                    prevBtn.attr('href', `${contentBaseUrl}/${ids[index - 1]}`);
                    if (index === ids.length - 1 || (isGuest && index >= 3)) {
                        nextBtn.attr('href', 'javascript:;').css({ opacity: 0.5, 'pointer-events': 'none' });
                    } else {
                        nextBtn.attr('href', `${contentBaseUrl}/${ids[index + 1]}`);
                    }
                }
            }
        }

        function navigatePanelSection(panel, direction) {
            const currentSid = $(`#bodyPanel${panel}`).attr('data-loaded-sid');
            const idsVal = $('#act_contents').val() || $('#regulation_under_act_contents').val() || $('#constitutional_act_contents').val() || $('#executive_act_contents').val() || $('#amends_under_act_contents').val() || $('#amends_under_regulations_contents').val();
            if (!idsVal) return;
            const ids = JSON.parse(idsVal);
            if (!ids || !ids.length) return;
            
            let targetArticle = null;
            let targetUrl = '';
            let isPreamble = false;
            
            if (!currentSid || currentSid === 'preamble') {
                if (direction === 'next') {
                    targetArticle = allArticlesData[0];
                    targetUrl = `${contentBaseUrl}/${targetArticle.id}`;
                }
            } else {
                const currentIndex = allArticlesData.findIndex(item => String(item.id) === String(currentSid));
                if (direction === 'next') {
                    if (currentIndex >= 0 && currentIndex < allArticlesData.length - 1) {
                        targetArticle = allArticlesData[currentIndex + 1];
                        targetUrl = `${contentBaseUrl}/${targetArticle.id}`;
                    }
                } else {
                    if (currentIndex === 0) {
                        isPreamble = true;
                        targetUrl = `${preambleBaseUrl}/${pre1992ActId}`;
                    } else if (currentIndex > 0) {
                        targetArticle = allArticlesData[currentIndex - 1];
                        targetUrl = `${contentBaseUrl}/${targetArticle.id}`;
                    }
                }
            }
            
            if (isPreamble) {
                focusSplitPanel(panel);
                $(`#bodyPanel${panel}`).attr('data-loaded-sid', 'preamble');
                $(`.split-article-select[data-panel="${panel}"]`).val(targetUrl);
                $(`#titlePanel${panel}`).text('Introductory Text');
                
                $(`#bodyPanel${panel}`).html(`
                    <div class="text-center py-5 text-muted">
                        <i class="fa-solid fa-spinner fa-spin fa-2x mb-3" style="opacity: 0.3;"></i>
                        <p>Loading preamble content...</p>
                    </div>
                `);
                
                $.get(targetUrl, function(response) {
                    $(`#bodyPanel${panel}`).html(response);
                    originalPanelHTML[panel] = response;
                    $(`#bodyPanel${panel} a`).css('color', 'var(--gold)');
                    const query = $('#keywordSearch').val();
                    if (query) highlightKeyword(query);
                    if (typeof resetReaderScroll === 'function') resetReaderScroll(panel);
                });
                
                updateActiveTOCHighlight('preamble');
            } else if (targetArticle && targetUrl) {
                focusSplitPanel(panel);
                $(`#bodyPanel${panel}`).attr('data-loaded-sid', targetArticle.id);
                $(`.split-article-select[data-panel="${panel}"]`).val(targetUrl);
                $(`#titlePanel${panel}`).text(targetArticle.section);
                
                $(`#bodyPanel${panel}`).html(`
                    <div class="text-center py-5 text-muted">
                        <i class="fa-solid fa-spinner fa-spin fa-2x mb-3" style="opacity: 0.3;"></i>
                        <p>Loading section content...</p>
                    </div>
                `);
                
                $.get(targetUrl, function(response) {
                    $(`#bodyPanel${panel}`).html(response);
                    originalPanelHTML[panel] = response;
                    $(`#bodyPanel${panel} a`).css('color', 'var(--gold)');
                    const query = $('#keywordSearch').val();
                    if (query) highlightKeyword(query);
                    if (typeof resetReaderScroll === 'function') resetReaderScroll(panel);
                });
                
                updateActiveTOCHighlight(targetArticle.id);
            }
        }

        window.navigatePanelSection = navigatePanelSection;

        const tocLinkSelector = 'a.content_link, a.pre_content_link, a.constitutional_content_link, a.executive_content_link, a.sinlge_amended_act_content_link, a.amendments_content_link, a.amended_regulation_content_link, a.regulation_content_link';
        const preambleLinkSelector = 'a.post_preamble_content_link, a.regulation_preamble_link, a.preamble_link, a.amendments_preamble_link, a.pre_preamble_content_link';

        function updateActiveTOCHighlight(forcedSid) {
            console.log('[TOC-DEBUG] updateActiveTOCHighlight called with forcedSid:', forcedSid);
            $(`${tocLinkSelector}, ${preambleLinkSelector}`).removeClass('active-article-highlight inactive-window pre_content_active toc-active');
            
            let activeSid = forcedSid;
            
            if (!activeSid) {
                if ($('#v-pills-split-tab').hasClass('active')) {
                    activeSid = typeof activeSplitPanel !== 'undefined' ? $(`#bodyPanel${activeSplitPanel}`).attr('data-loaded-sid') : null;
                } else {
                    activeSid = $('#display_content .premium-article-container').attr('data-sid') || $('#display_content').find('[data-sid]').attr('data-sid');
                    console.log('[TOC-DEBUG] Read data-sid from DOM:', activeSid, 'element found:', $('#display_content .premium-article-container').length);
                    if (!activeSid && $('#display_content').find('.nav-links').text().includes('Introductory Text')) {
                        activeSid = 'preamble';
                    }
                }
            }
            
            console.log('[TOC-DEBUG] Final activeSid:', activeSid);
            
            // update reader mode nav buttons
            if (!$('#v-pills-split-tab').hasClass('active')) {
                updateReaderNavigation(activeSid);
            }
            
            if (activeSid) {
                const targetLink = activeSid === 'preamble' 
                    ? $(preambleLinkSelector) 
                    : $(tocLinkSelector).filter(`[sid="${activeSid}"]`);
                console.log('[TOC-DEBUG] Target link found:', targetLink.length, 'for sid:', activeSid);
                if (targetLink.length) {
                    targetLink.addClass('active-article-highlight pre_content_active toc-active');
                    console.log('[TOC-DEBUG] Classes added. Has class now:', targetLink.hasClass('active-article-highlight'));
                    if (!document.hasFocus()) {
                        targetLink.addClass('inactive-window');
                    }
                    
                    // Auto-expand parent panel/chapter if it is collapsed
                    const collapsePanel = targetLink.closest('.collapse');
                    if (collapsePanel.length && !collapsePanel.hasClass('show')) {
                        collapsePanel.addClass('show');
                    }
                    
                    // Scroll target link into view within the sidebar container (without moving parent page)
                    const sidebarContent = targetLink.closest('.sidebar-content')[0] || document.querySelector('#leftSidebar .sidebar-content');
                    if (sidebarContent && targetLink[0]) {
                        const linkTop = targetLink[0].offsetTop;
                        sidebarContent.scrollTop = Math.max(0, linkTop - 100);
                    }
                } else {
                    console.log('[TOC-DEBUG] WARNING: No link found! All pre_content_links:', $('a.pre_content_link').length);
                    $('a.pre_content_link').each(function(i) {
                        if (i < 5) console.log('[TOC-DEBUG]   Link', i, 'sid:', $(this).attr('sid'), 'text:', $(this).text().trim().substring(0,30));
                    });
                }
            } else {
                console.log('[TOC-DEBUG] Skipped: activeSid is', activeSid);
            }
        }

        // Expose globally so myscript.js can call it
        window.highlightActiveTOCItem = function(sid) {
            updateActiveTOCHighlight(sid);
        };

        // Window focus/blur listeners to dynamically toggle the highlight's active/inactive style state
        window.addEventListener('focus', function() {
            $('a.pre_content_link.active-article-highlight').removeClass('inactive-window');
        });

        window.addEventListener('blur', function() {
            $('a.pre_content_link.active-article-highlight').addClass('inactive-window');
        });

        function highlightPlayingArticle(sid) {
            $(tocLinkSelector).removeClass('active-playing-audio');
            $($(tocLinkSelector).filter(`[sid="${sid}"]`)).addClass('active-playing-audio');
        }
        
        function clearActiveArticleHighlight() {
            $(tocLinkSelector).removeClass('active-playing-audio');
        }

        // Show toolbar article navigation arrows and audio player banner when an article is loaded
        $(document).on('click', '.pre_content_link, .pre_preamble_content_link, .previous_content_pre_act, .next_content_pre_act, .content_link, .regulation_content_link, .constitution_content_link, .executive_content_link, .amendments_content_link, .amended_regulation_content_link, .post_preamble_content_link, .regulation_preamble_link, .preamble_link, .amendments_preamble_link, .previous_content_act, .next_content_act, .previous_constitutional_acts, .next_constitutional_acts, .previous_executive_acts, .next_executive_acts, .previous_content_regulation, .next_content_regulation, .previous_content_amendments, .next_content_amendments, .previous_amended_under_act, .next_amended_under_act, .previous_amendment_under_regulation, .next_amendment_under_regulation', function(e) {
            $('.tab-hidden-initially').removeClass('tab-hidden-initially');
            if ($('#v-pills-profile-tab').hasClass('active')) {
                $('#readerArticleNav').css('display', 'flex');
            } else {
                $('#readerArticleNav').hide();
            }
            $('#audioPlayerBanner').css('display', 'flex');
            
            // Stop voice reader if user manually clicks a link (real user click)
            if (e.originalEvent && VoicePlayer.isPlaying) {
                VoicePlayer.stop();
            }
            if (typeof resetReaderScroll === 'function') {
                resetReaderScroll();
            }
        });

        // Split comparative view state and actions
        let activeSplitPanel = 'A';
        
        function focusSplitPanel(panel) {
            activeSplitPanel = panel;
            $('.split-panel').removeClass('active');
            $(`#splitPanel${panel}`).addClass('active');
            
            if (panel === 'A') {
                $('#badgePanelA').text('Panel A (Active)');
                $('#badgePanelB').text('Panel B');
            } else {
                $('#badgePanelA').text('Panel A');
                $('#badgePanelB').text('Panel B (Active)');
            }
            
            if (typeof updateActiveTOCHighlight === 'function') {
                updateActiveTOCHighlight();
            }
            
            // Re-run the search on the newly focused panel if there is a query
            const query = $('#keywordSearch').val();
            if (query) {
                highlightKeyword(query);
            }
        }
        
        function setSplitDirection(dir) {
            const container = document.getElementById('splitViewContainer');
            if (!container) return;
            
            $('.split-layout-btn').removeClass('active');
            
            if (dir === 'horizontal') {
                container.classList.remove('split-direction-vertical');
                container.classList.add('split-direction-horizontal');
                $('#btnSplitHorizontal').addClass('active');
            } else {
                container.classList.remove('split-direction-horizontal');
                container.classList.add('split-direction-vertical');
                $('#btnSplitVertical').addClass('active');
            }
        }
        
        window.triggerSplitView = function(direction) {
            // Reveal tab bar if hidden
            $('.tab-hidden-initially').removeClass('tab-hidden-initially');
            
            // First show split view tab
            $('#v-pills-split-tab').trigger('click');
            
            // Set direction
            setSplitDirection(direction);
        };

        window.focusSplitPanel = focusSplitPanel;
        window.setSplitDirection = setSplitDirection;

        function toggleMaximizeWorkspace() {
            const body = document.body;
            body.classList.toggle('workspace-maximized');
            
            const btn = document.getElementById('btnMaximizeWorkspace');
            if (btn) {
                if (body.classList.contains('workspace-maximized')) {
                    btn.innerHTML = `<i class="fa-solid fa-compress" id="maximizeIcon" style="font-size: 13px;"></i>`;
                    btn.classList.add('active');
                } else {
                    btn.innerHTML = `<i class="fa-solid fa-expand" id="maximizeIcon" style="font-size: 13px;"></i>`;
                    btn.classList.remove('active');
                }
            }

            // Enter HTML5 Fullscreen mode for clear distraction-free reading if supported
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
        window.toggleMaximizeWorkspace = toggleMaximizeWorkspace;

        // Synchronize state back if browser exits fullscreen via Escape key press
        document.addEventListener('fullscreenchange', () => {
            const body = document.body;
            const btn = document.getElementById('btnMaximizeWorkspace');
            if (!document.fullscreenElement) {
                body.classList.remove('workspace-maximized');
                if (btn) {
                    btn.innerHTML = `<i class="fa-solid fa-expand" id="maximizeIcon" style="font-size: 13px;"></i>`;
                    btn.classList.remove('active');
                }
            }
        });

        // Robust maximize button click binding
        $(document).on('click', '#btnMaximizeWorkspace', function() {
            toggleMaximizeWorkspace();
        });

        // Intercept article TOC link clicks when Split View is active
        $(document).on('click', '.pre_content_link, .pre_preamble_content_link', function(e) {
            if ($('#v-pills-split-tab').hasClass('active')) {
                // Intercept and prevent normal single-pane behavior
                e.preventDefault();
                e.stopImmediatePropagation();
                
                const link = $(this).attr('href');
                const titleText = $(this).text().trim();
                const targetPanel = activeSplitPanel;
                
                // Extract sid from link
                let sid = 'preamble';
                if (link.includes('/content/')) {
                    const match = link.match(/\/(\d+)$/);
                    if (match) sid = match[1];
                }
                $(`#bodyPanel${targetPanel}`).attr('data-loaded-sid', sid);
                updateActiveTOCHighlight(sid);
                
                // Sync dropdown selector with this loaded article
                $(`.split-article-select[data-panel="${targetPanel}"]`).val(link);
                
                $(`#bodyPanel${targetPanel}`).html(`
                    <div class="text-center py-5 text-muted">
                        <i class="fa-solid fa-spinner fa-spin fa-2x mb-3" style="opacity: 0.3;"></i>
                        <p>Loading section content...</p>
                    </div>
                `);
                
                $(`#titlePanel${targetPanel}`).text(titleText);
                
                $.get(link, function(response) {
                    $(`#bodyPanel${targetPanel}`).html(response);
                    originalPanelHTML[targetPanel] = response;
                    
                    // Style links inside the loaded panel to be clean
                    $(`#bodyPanel${targetPanel} a`).css('color', 'var(--gold)');
                    const query = $('#keywordSearch').val();
                    if (query) highlightKeyword(query);
                });
            }
        });

        // Handle direct article loading from header dropdowns inside Split panels
        $(document).on('change', '.split-article-select', function() {
            const panel = $(this).attr('data-panel');
            const link = $(this).val();
            if (!link) return;
            
            // Set the panel as active
            focusSplitPanel(panel);
            
            // Extract sid from link
            let sid = 'preamble';
            if (link.includes('/content/')) {
                const match = link.match(/\/(\d+)$/);
                if (match) sid = match[1];
            }
            $(`#bodyPanel${panel}`).attr('data-loaded-sid', sid);
            updateActiveTOCHighlight(sid);
            
            const titleText = $(this).find('option:selected').text().trim();
            
            $(`#bodyPanel${panel}`).html(`
                <div class="text-center py-5 text-muted">
                    <i class="fa-solid fa-spinner fa-spin fa-2x mb-3" style="opacity: 0.3;"></i>
                    <p>Loading section content...</p>
                </div>
            `);
            
            $(`#titlePanel${panel}`).text(titleText);
            
            $.get(link, function(response) {
                $(`#bodyPanel${panel}`).html(response);
                originalPanelHTML[panel] = response;
                
                // Style links inside the loaded panel to be clean
                $(`#bodyPanel${panel} a`).css('color', 'var(--gold)');
                const query = $('#keywordSearch').val();
                if (query) highlightKeyword(query);
            });
        });

        // Intercept Toolbar Previous / Next article navigation clicks in Split View
        $(document).on('click', '.previous_content_pre_act, .next_content_pre_act, .previous_content_act, .next_content_act, .previous_constitutional_acts, .next_constitutional_acts, .previous_executive_acts, .next_executive_acts, .previous_content_regulation, .next_content_regulation, .previous_content_amendments, .next_content_amendments, .previous_amended_under_act, .next_amended_under_act, .previous_amendment_under_regulation, .next_amendment_under_regulation', function(e) {
            if ($('#v-pills-split-tab').hasClass('active')) {
                e.preventDefault();
                e.stopImmediatePropagation();
                
                const $btn = $(this);
                const isNext = $btn.hasClass('next_content_pre_act') || $btn.hasClass('next_content_act') || $btn.hasClass('next_constitutional_acts') || $btn.hasClass('next_executive_acts') || $btn.hasClass('next_content_regulation') || $btn.hasClass('next_content_amendments') || $btn.hasClass('next_amended_under_act') || $btn.hasClass('next_amendment_under_regulation');
                const panel = activeSplitPanel;
                const currentSid = $(`#bodyPanel${panel}`).attr('data-loaded-sid');
                
                let targetArticle = null;
                let targetUrl = '';
                
                if (!currentSid || currentSid === 'preamble') {
                    // Preamble loaded or welcome screen
                    if (isNext && allArticlesData.length > 0) {
                        targetArticle = allArticlesData[0];
                        targetUrl = `${contentBaseUrl}/${targetArticle.id}`;
                    } else {
                        // Previous clicked on preamble: do nothing
                        return;
                    }
                } else {
                    const currentIndex = allArticlesData.findIndex(item => String(item.id) === String(currentSid));
                    if (isNext) {
                        if (currentIndex >= 0 && currentIndex < allArticlesData.length - 1) {
                            targetArticle = allArticlesData[currentIndex + 1];
                            targetUrl = `${contentBaseUrl}/${targetArticle.id}`;
                        }
                    } else {
                        if (currentIndex === 0) {
                            // First article: go to preamble
                            targetUrl = `${preambleBaseUrl}/${pre1992ActId}`;
                             $(`#bodyPanel${panel}`).attr('data-loaded-sid', 'preamble');
                             updateActiveTOCHighlight('preamble');
                            $(`.split-article-select[data-panel="${panel}"]`).val(targetUrl);
                            $(`#titlePanel${panel}`).text('Introductory Text');
                            
                            $(`#bodyPanel${panel}`).html(`
                                <div class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-spinner fa-spin fa-2x mb-3" style="opacity: 0.3;"></i>
                                    <p>Loading preamble content...</p>
                                </div>
                            `);
                            $.get(targetUrl, function(response) {
                                $(`#bodyPanel${panel}`).html(response);
                                originalPanelHTML[panel] = response;
                                $(`#bodyPanel${panel} a`).css('color', 'var(--gold)');
                                const query = $('#keywordSearch').val();
                                if (query) highlightKeyword(query);
                            });
                            return;
                        } else if (currentIndex > 0) {
                            targetArticle = allArticlesData[currentIndex - 1];
                            targetUrl = `${contentBaseUrl}/${targetArticle.id}`;
                        }
                    }
                }
                
                if (targetArticle && targetUrl) {
                    $(`#bodyPanel${panel}`).attr('data-loaded-sid', targetArticle.id);
                    updateActiveTOCHighlight(targetArticle.id);
                    $(`.split-article-select[data-panel="${panel}"]`).val(targetUrl);
                    $(`#titlePanel${panel}`).text(targetArticle.section);
                    
                    $(`#bodyPanel${panel}`).html(`
                        <div class="text-center py-5 text-muted">
                            <i class="fa-solid fa-spinner fa-spin fa-2x mb-3" style="opacity: 0.3;"></i>
                            <p>Loading section content...</p>
                        </div>
                    `);
                    
                    $.get(targetUrl, function(response) {
                        $(`#bodyPanel${panel}`).html(response);
                        originalPanelHTML[panel] = response;
                        $(`#bodyPanel${panel} a`).css('color', 'var(--gold)');
                        const query = $('#keywordSearch').val();
                        if (query) highlightKeyword(query);
                    });
                }
            }
        });

        // Toggle View modes programmatically from Dropdown Selector
        function selectViewMode(mode) {
            window.currentViewMode = mode;
            $('.tab-hidden-initially').removeClass('tab-hidden-initially');
            $('#viewModeSelectorWrap .dropdown-item').removeClass('active');

            // Sync Right Sidebar View Mode buttons
            $('.sidebar-view-btn').css({
                'background': 'rgba(255, 255, 255, 0.04)',
                'border-color': 'var(--border-color)',
                'color': 'var(--text-secondary)'
            }).find('.fa-circle-check').remove();
            let tabId = '';
            
            // Sync the top-left toolbar dropdown button label
            window.currentViewMode = mode;
            $('#viewModeSelectorWrap .dropdown-item').removeClass('active');
            if (mode === 'reader') {
                $('#viewModeSelectorBtn span').html('<i class="fa-solid fa-book-open mr-2"></i> Reader');
                $(`#viewModeSelectorWrap .dropdown-item[onclick*="selectViewMode('reader')"]`).addClass('active');
            } else if (mode === 'expanded') {
                $('#viewModeSelectorBtn span').html('<i class="fa-solid fa-expand mr-2"></i> Expanded View');
                $(`#viewModeSelectorWrap .dropdown-item[onclick*="selectViewMode('expanded')"]`).addClass('active');
            } else if (mode === 'split') {
                $('#viewModeSelectorBtn span').html('<i class="fa-solid fa-columns mr-2"></i> Split View');
                $(`#viewModeSelectorWrap .dropdown-item[onclick*="selectViewMode('split')"]`).addClass('active');
            }

            if (mode === 'reader') {
                tabId = '#v-pills-profile-tab';
                $('#btnViewReader').css({
                    'background': 'rgba(59, 130, 246, 0.15)',
                    'border-color': 'var(--accent)',
                    'color': '#fff'
                }).append('<i class="fa-solid fa-circle-check text-primary"></i>');
                // Restores sidebars for Reader View
                if (window.innerWidth > 991) {
                    setSidebarState('left', false);
                    setSidebarState('right', false);
                } else {
                    setSidebarState('left', true);
                    setSidebarState('right', true);
                }
                $('.toc-sidebar-module').hide();
                if ($('#display_content').find('.toc-welcome').length > 0) {
                    $('.toc-sidebar-module').show();
                    $('.content-sidebar-module').hide();
                } else {
                    $('.toc-sidebar-module').hide();
                    $('.content-sidebar-module').show();
                }
            } else if (mode === 'expanded') {
                tabId = '#v-pills-messages-tab';
                $('#btnViewExpanded').css({
                    'background': 'rgba(59, 130, 246, 0.15)',
                    'border-color': 'var(--accent)',
                    'color': '#fff'
                }).append('<i class="fa-solid fa-circle-check text-primary"></i>');
                // Collapses sidebars for Expanded View
                setSidebarState('left', true);
                setSidebarState('right', true);
                $('.toc-sidebar-module').hide();
                $('.content-sidebar-module').hide();
                
                // Fetch content if it's not loaded yet
                const expandedContainer = $('#acts_expanded_view');
                if (!expandedContainer.attr('data-loading') && (expandedContainer.find('.fa-spinner').length > 0 || !expandedContainer.attr('data-loaded'))) {
                    expandedContainer.attr('data-loading', 'true');
                    
                    let expandedUrl = '';
                    if (activeDocumentType === 'post_1992_legislation') {
                        expandedUrl = `/new-laws/1/${pre1992Group}/${pre1992Title}/expanded-view/${pre1992ActId}`.replace(/ /g, '%20');
                    } else if (activeDocumentType === 'regulation') {
                        expandedUrl = `/new-laws/regulation/expanded_view/${pre1992Group}/${pre1992Title}/${pre1992ActId}`.replace(/ /g, '%20');
                    } else if (activeDocumentType === 'constitutional') {
                        expandedUrl = `/new-laws/constitutional-acts/expanded-view/${pre1992Group}/${pre1992Title}/${pre1992ActId}`.replace(/ /g, '%20');
                    } else if (activeDocumentType === 'executive') {
                        expandedUrl = `/new-laws/executive-acts/expanded-view/${pre1992Group}/${pre1992Title}/${pre1992ActId}`.replace(/ /g, '%20');
                    } else if (activeDocumentType === 'amendment_act') {
                        expandedUrl = `/new-laws/amended_acts/expanded_view/${pre1992Group}/${pre1992Title}/${pre1992ActId}`.replace(/ /g, '%20');
                    } else if (activeDocumentType === 'amendment_regulation') {
                        expandedUrl = `/new-laws/amended_regulation_acts/expanded_view/${pre1992Group}/${pre1992Title}/${pre1992ActId}`.replace(/ /g, '%20');
                    }
                    
                    const startTime = Date.now();
                    $.get(expandedUrl, function(response) {
                        const elapsed = Date.now() - startTime;
                        const delay = Math.max(0, 300 - elapsed);
                        setTimeout(function() {
                            expandedContainer.html(response);
                            expandedContainer.removeAttr('data-loading');
                            expandedContainer.attr('data-loaded', 'true');
                            if (typeof window.resetGateForExpandedView === 'function') {
                                window.resetGateForExpandedView();
                                // Additional delayed resets to cover browser reflow on mobile
                                setTimeout(function() { window.resetGateForExpandedView(); }, 100);
                                setTimeout(function() { window.resetGateForExpandedView(); }, 500);
                            }
                        }, delay);
                    }).fail(function() {
                        expandedContainer.removeAttr('data-loading');
                    });
                }
            } else if (mode === 'split') {
                tabId = '#v-pills-split-tab';
                $('#btnViewSplit').css({
                    'background': 'rgba(59, 130, 246, 0.15)',
                    'border-color': 'var(--accent)',
                    'color': '#fff'
                }).append('<i class="fa-solid fa-circle-check text-primary"></i>');
                // Collapses sidebars for Split View
                setSidebarState('left', true);
                setSidebarState('right', true);
                $('.toc-sidebar-module').hide();
                $('.content-sidebar-module').hide();
            }
            
            // Reveal toolbar elements that may still be hidden
            if (mode === 'expanded' || mode === 'split') {
                $('.reading-toolbar').css('display', 'flex');
                $('.content-search-box').css('visibility', 'visible');
                $('.font-adjuster').css('visibility', 'visible');
                $('#audioPlayerBanner').css('display', 'flex');
                $('#readerArticleNav').hide();
            }
            
            if (window.innerWidth <= 991) {
                closeMobileSidebars();
            }

            // Direct tab activation fallback to guarantee tab pane switching
            if (tabId) {
                const paneId = tabId === '#v-pills-profile-tab' ? '#v-pills-profile' : (tabId === '#v-pills-messages-tab' ? '#v-pills-messages' : '#v-pills-split');
                
                $('#tabs .nav-tab-premium').removeClass('active');
                $(tabId).addClass('active');
                
                $('.workspace-main .tab-pane').removeClass('show active').css({'display': 'none', 'opacity': '0'});
                $(paneId).addClass('show active').css({'display': 'block', 'opacity': '1'}).show();

                $(tabId).trigger('click');
                if (typeof $.fn.tab !== 'undefined') {
                    $(tabId).tab('show');
                }
            }
        }
        window.selectViewMode = selectViewMode;

        $(document).ready(function() {
            syncAudioPlayerLayout();
        });

        // Cancel voice synthesis when navigating away
        window.addEventListener('beforeunload', () => {
            window.speechSynthesis.cancel();
        });
    </script>

    <!-- Floating Text Selection Tooltip -->
    <div class="text-select-tooltip" id="textSelectTooltip">
        <button onclick="addNoteFromSelection()" title="Add Note"><i class="fa-solid fa-pen-to-square"></i> Note</button>
        <span class="tooltip-divider"></span>
        <button onclick="copySelectedText()" title="Copy"><i class="fa-regular fa-copy"></i> Copy</button>
        <span class="tooltip-divider"></span>
        <button onclick="copyWithCitation()" title="Copy with Citation"><i class="fa-solid fa-quote-left"></i> Cite</button>
    </div>

    <!-- Toast Notification -->
    <div class="toast-notification" id="toastNotification">
        <div class="toast-content">
            <i class="toast-icon fa-solid fa-check-circle"></i>
            <span class="toast-text" id="toastText">Success!</span>
        </div>
    </div>

    <script>
    // ============================================
    // NOTES SYSTEM
    // ============================================
    var selectedNoteColor = 'yellow';
    var selectedHighlightText = '';
    var currentDocumentId = {{ isset($activeAct) ? (is_array($activeAct) ? ($activeAct['id'] ?? 0) : ($activeAct->id ?? 0)) : 0 }};
    var currentDocumentTitle = @json(isset($activeAct) ? (is_array($activeAct) ? ($activeAct['title'] ?? '') : ($activeAct->title ?? '')) : '');
    var currentDocumentType = @json($documentType ?? 'post_1992_legislation');

    // Color picker
    function selectNoteColor(el) {
        document.querySelectorAll('.color-dot').forEach(d => d.classList.remove('active'));
        el.classList.add('active');
        selectedNoteColor = el.getAttribute('data-color');
    }

    // Clear the form
    function clearNoteForm() {
        var textarea = document.getElementById('noteTextarea');
        if (textarea) textarea.value = '';
        clearHighlightedText();
        var prompt = document.getElementById('notesLoginPrompt');
        if (prompt) prompt.style.display = 'none';
    }

    // Clear highlighted text
    function clearHighlightedText() {
        selectedHighlightText = '';
        var preview = document.getElementById('highlightedTextPreview');
        if (preview) preview.style.display = 'none';
        var content = document.getElementById('highlightedTextContent');
        if (content) content.textContent = '';
    }

    // Set highlighted text from selection
    function setHighlightedText(text) {
        if (!text || text.trim().length === 0) return;
        selectedHighlightText = text.trim().substring(0, 2000);
        var preview = document.getElementById('highlightedTextPreview');
        var content = document.getElementById('highlightedTextContent');
        if (content) {
            content.textContent = selectedHighlightText.length > 200 ? selectedHighlightText.substring(0, 200) + '...' : selectedHighlightText;
        }
        if (preview) preview.style.display = 'block';
    }

    // Save note via AJAX
    function saveNote() {
        var noteTextarea = document.getElementById('noteTextarea');
        var noteContent = noteTextarea ? noteTextarea.value.trim() : '';
        if (!noteContent) {
            showToast('Please write a note before saving.', 'error');
            if (noteTextarea) noteTextarea.focus();
            return;
        }

        var btn = document.getElementById('btnSaveNote');
        if (btn && btn.disabled) return;
        
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-1"></i> Saving...';
        }

        var postData = {
            document_type: currentDocumentType,
            document_id: currentDocumentId,
            document_title: currentDocumentTitle,
            note_content: noteContent,
            note_color: selectedNoteColor,
            highlighted_text: selectedHighlightText || null,
            article_section: getCurrentArticleSection(),
            page_url: window.location.pathname + window.location.hash
        };

        $.ajax({
            url: '/notes/save',
            type: 'POST',
            timeout: 8000,
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: postData,
            success: function(response) {
                if (response && response.success) {
                    showToast('Note saved successfully!', 'success');
                    try {
                        clearNoteForm();
                        if (response.note) {
                            prependNoteCard(response.note);
                            updateNotesCount(1);
                        }
                    } catch (e) {
                        console.error('Error updating note UI:', e);
                    }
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
                    var prompt = document.getElementById('notesLoginPrompt');
                    if (prompt) prompt.style.display = 'block';
                    showToast('Please log in to save notes.', 'info');
                } else if (xhr && xhr.status === 422) {
                    showToast('Please fill in all required fields.', 'error');
                } else {
                    showToast('Failed to save note. Please check your connection.', 'error');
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

    // Get current article/section being read
    function getCurrentArticleSection() {
        var activeLink = document.querySelector('.active-article-highlight, .pre_content_active, .toc-active');
        if (activeLink) return activeLink.textContent.trim();
        return null;
    }

    // Load notes for current document
    function loadDocumentNotes() {
        $.ajax({
            url: '/notes/document',
            type: 'GET',
            data: {
                document_type: currentDocumentType,
                document_id: currentDocumentId
            },
            success: function(response) {
                var container = document.getElementById('notesContainer');
                container.innerHTML = '';
                if (response.notes && response.notes.length > 0) {
                    response.notes.forEach(function(note) {
                        appendNoteCard(note, container);
                    });
                    document.getElementById('notesCountBadge').textContent = response.notes.length;
                } else {
                    container.innerHTML = '<div style="text-align:center; padding:16px; color: var(--text-muted); font-size:12px;"><i class="fa-regular fa-note-sticky" style="font-size:24px; margin-bottom:8px; display:block; opacity:0.4;"></i>No notes yet for this document</div>';
                    document.getElementById('notesCountBadge').textContent = '0';
                }
            }
        });
    }

    // Prepend a note card (newest first)
    function prependNoteCard(note) {
        var container = document.getElementById('notesContainer');
        // Remove empty state if present
        var emptyState = container.querySelector('div[style*="text-align:center"]');
        if (emptyState) emptyState.remove();

        var card = createNoteCardElement(note);
        container.insertBefore(card, container.firstChild);
    }

    // Append a note card
    function appendNoteCard(note, container) {
        var card = createNoteCardElement(note);
        container.appendChild(card);
    }

    // Create note card DOM element with expand/collapse logic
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
        
        // Add expand/collapse indicator if content is long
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

    // Toggle expand/collapse of note cards
    function toggleNoteCardExpand(el) {
        var card = el.closest('.note-card');
        card.classList.toggle('expanded');
        var indicator = card.querySelector('.note-card-expand-indicator');
        if (indicator) {
            indicator.textContent = card.classList.contains('expanded') ? 'Read Less' : 'Read More';
        }
    }

    // Client-side color filter inside sidebar
    var activeSidebarColorFilter = 'all';
    function filterSidebarColor(color, el) {
        document.querySelectorAll('.notes-filter-tag').forEach(tag => tag.classList.remove('active'));
        el.classList.add('active');
        activeSidebarColorFilter = color;
        applySidebarFilters();
    }

    // Client-side search filter inside sidebar
    function filterSidebarNotes() {
        applySidebarFilters();
    }

    // Apply combined filters
    function applySidebarFilters() {
        var searchVal = document.getElementById('sidebarNotesSearch').value.toLowerCase();
        var cards = document.querySelectorAll('#notesContainer .note-card');
        var visibleCount = 0;

        cards.forEach(function(card) {
            var colorMatch = (activeSidebarColorFilter === 'all' || card.getAttribute('data-color') === activeSidebarColorFilter);
            var contentText = card.textContent.toLowerCase();
            var searchMatch = !searchVal || contentText.indexOf(searchVal) !== -1;

            if (colorMatch && searchMatch) {
                card.style.display = 'block';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        var container = document.getElementById('notesContainer');
        var emptyMsg = document.getElementById('sidebarNotesEmptyFilter');
        if (visibleCount === 0 && cards.length > 0) {
            if (!emptyMsg) {
                emptyMsg = document.createElement('div');
                emptyMsg.id = 'sidebarNotesEmptyFilter';
                emptyMsg.style.textAlign = 'center';
                emptyMsg.style.padding = '12px';
                emptyMsg.style.color = 'var(--text-muted)';
                emptyMsg.style.fontSize = '11px';
                emptyMsg.innerHTML = '<i class="fa-solid fa-filter-circle-xmark" style="font-size:16px; margin-bottom:6px; display:block; opacity:0.5;"></i>No matching notes';
                container.appendChild(emptyMsg);
            }
        } else if (emptyMsg) {
            emptyMsg.remove();
        }
    }

    // Delete note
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

    // Update notes count badge
    function updateNotesCount(delta) {
        var badge = document.getElementById('notesCountBadge');
        var count = parseInt(badge.textContent) + delta;
        badge.textContent = Math.max(0, count);
    }

    // ============================================
    // TEXT SELECTION FLOATING TOOLTIP
    // ============================================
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

            // Container matching - match any reader pane or article element
            var container = anchorEl.closest('#display_content, #acts_expanded_view, .split-panel, .workspace-main, .article-card, .content, .reader-container, .premium-article-container, .preamble-card, .split-panel-body, .main-content-area');
            var isIgnored = anchorEl.closest('input, textarea, select, .toc-sidebar, .notes-sidebar-container, .right-sidebar, #rightSidebar');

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
                    tooltip.style.display = 'block';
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

    // Hide tooltip when scroll begins, re-evaluate selection when scroll stops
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

    // Universal Clipboard Copy helper (bypasses copy-protection listeners via stopPropagation)
    function copyToClipboard(text) {
        if (navigator.clipboard && navigator.clipboard.writeText) {
            return navigator.clipboard.writeText(text).catch(function() {
                return fallbackCopy(text);
            });
        } else {
            return Promise.resolve(fallbackCopy(text));
        }
    }

    function fallbackCopy(text) {
        var textArea = document.createElement("textarea");
        textArea.value = text;
        textArea.style.position = "fixed";
        textArea.style.top = "-9999px";
        textArea.style.left = "-9999px";
        document.body.appendChild(textArea);
        textArea.focus();
        textArea.select();

        var allowCopy = function(e) { e.stopPropagation(); };
        textArea.addEventListener('copy', allowCopy, true);

        try {
            document.execCommand('copy');
        } catch (err) {
            console.error('Fallback copy failed', err);
        }
        textArea.removeEventListener('copy', allowCopy, true);
        document.body.removeChild(textArea);
    }

    // Add Note from text selection
    function addNoteFromSelection() {
        if (currentSelection) {
            setHighlightedText(currentSelection);
            
            var noteArea = document.getElementById('noteTextarea');
            if (noteArea) noteArea.focus();

            // Ensure right sidebar is open
            var rightSidebar = document.getElementById('rightSidebar');
            if (rightSidebar && rightSidebar.classList.contains('collapsed')) {
                toggleSidebar('right');
            }
        }
        var tooltip = document.getElementById('textSelectTooltip');
        if (tooltip) tooltip.style.display = 'none';
        window.getSelection().removeAllRanges();
    }

    // Copy selected text
    function copySelectedText() {
        if (currentSelection) {
            copyToClipboard(currentSelection).then(function() {
                showToast('Text copied to clipboard!', 'success');
            });
        }
        var tooltip = document.getElementById('textSelectTooltip');
        if (tooltip) tooltip.style.display = 'none';
        window.getSelection().removeAllRanges();
    }

    // Copy with citation
    function copyWithCitation() {
        if (currentSelection) {
            var section = getCurrentArticleSection() || '';
            var docTitle = (typeof currentDocumentTitle !== 'undefined' && currentDocumentTitle) ? currentDocumentTitle : 'Legals Forum';
            var citation = currentSelection + '\n\n— ' + docTitle;
            if (section) citation += ', ' + section;
            citation += ' (Legals Forum)';

            copyToClipboard(citation).then(function() {
                showToast('Copied with citation!', 'success');
            });
        }
        var tooltip = document.getElementById('textSelectTooltip');
        if (tooltip) tooltip.style.display = 'none';
        window.getSelection().removeAllRanges();
    }

    // ============================================
    // READING PROGRESS TRACKER & BACK TO TOP
    // ============================================
    function updateReadingProgress() {
        var containers = document.querySelectorAll('.workspace-body, .split-panel-body, #display_content, .reader-container');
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

        // Fallback to window/document scroll
        if (scrollHeight === 0 || clientHeight === 0) {
            scrollTop = window.pageYOffset || document.documentElement.scrollTop || document.body.scrollTop || 0;
            clientHeight = window.innerHeight || document.documentElement.clientHeight || 0;
            scrollHeight = document.documentElement.scrollHeight || document.body.scrollHeight || 0;
        }

        var maxScroll = scrollHeight - clientHeight;
        var progress = maxScroll > 0 ? Math.round((scrollTop / maxScroll) * 100) : 0;
        progress = Math.min(100, Math.max(0, progress));

        var progressFill = document.getElementById('progressFill');
        var progressPercent = document.getElementById('progressPercent');
        if (progressFill) progressFill.style.width = progress + '%';
        if (progressPercent) progressPercent.textContent = progress + '%';

        // Show/hide back to top button when scrolled down
        var backToTopBtn = document.getElementById('workspace-back-to-top');
        if (backToTopBtn) {
            backToTopBtn.style.display = (scrollTop > 200) ? 'flex' : 'none';
        }
    }

    // Attach scroll listener to reading pane and window
    $(document).ready(function() {
        window.addEventListener('scroll', updateReadingProgress, true);

        // Re-evaluate on AJAX content load and section selection
        $(document).ajaxComplete(function() {
            setTimeout(updateReadingProgress, 100);
        });

        // Click handler for Back to Top button
        $('#workspace-back-to-top').click(function() {
            var scrollContainers = $('.workspace-body, .split-panel-body, #display_content, html, body');
            scrollContainers.animate({ scrollTop: 0 }, 400);
        });

        // Also update progress on tab switch
        $('#tabs a[data-toggle="pill"], .workspace-view-tabs button').on('shown.bs.tab click', function () {
            setTimeout(updateReadingProgress, 100);
        });

        // Initial progress calculation
        setTimeout(updateReadingProgress, 200);

        // Load saved notes on page load
        loadDocumentNotes();
    });

    // ============================================
    // TOAST NOTIFICATION
    // ============================================
    var toastTimeout;
    function showToast(message, type) {
        type = type || 'success';
        var toast = document.getElementById('toastNotification');
        var text = document.getElementById('toastText');
        var icon = toast.querySelector('.toast-icon');

        toast.className = 'toast-notification ' + type;
        text.textContent = message;

        if (type === 'success') icon.className = 'toast-icon fa-solid fa-check-circle';
        else if (type === 'error') icon.className = 'toast-icon fa-solid fa-exclamation-circle';
        else icon.className = 'toast-icon fa-solid fa-info-circle';

        toast.style.display = 'block';
        clearTimeout(toastTimeout);
        toastTimeout = setTimeout(function() {
            toast.style.display = 'none';
        }, 3000);
    }

    // HTML escape helper
    function escapeHtml(text) {
        var div = document.createElement('div');
        div.appendChild(document.createTextNode(text));
        return div.innerHTML;
    }
    </script>
  @include('partials._bookmark_script')
  @include('partials._premium_guest_gate')
@include('partials._advertise_modal')
</body>
</html>
