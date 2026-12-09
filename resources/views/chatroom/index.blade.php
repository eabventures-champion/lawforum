@extends('layouts.forum_portal')

@php
    $isHub = ($category === 'all');
    $currentCategoryLabel = $isHub ? 'Chatroom Hub' : ($categoryLabels[$category] ?? ucfirst($category));
    $canStartDiscussion = false;
    if ($category === 'all' || $category === 'general') {
        $canStartDiscussion = true;
    } elseif (auth()->check()) {
        $userRole = strtolower(auth()->user()->user_type ?? '');
        if (auth()->user()->isAdmin() || $userRole === $category) {
            $canStartDiscussion = true;
        }
    }

    $currentRoute = $isHub ? route('chatroom.index') : route('chatroom.category', $category);
    $allTabUrl = $isHub ? route('chatroom.index', ['tab' => 'all']) : route('chatroom.category', [$category, 'tab' => 'all']);
    $premiumTabUrl = $isHub ? route('chatroom.index', ['tab' => 'premium']) : route('chatroom.category', [$category, 'tab' => 'premium']);
    $trendingTabUrl = $isHub ? route('chatroom.index', ['tab' => 'trending']) : route('chatroom.category', [$category, 'tab' => 'trending']);

    $heroSlides = \App\Http\Controllers\Admin\HomepageSettingController::getHeroSlides();
    $chatBannerImg = !empty($heroSlides[0]['image']) ? asset($heroSlides[0]['image']) : asset('images/hero/hero-library.jpg');
@endphp

@section('title', $currentCategoryLabel . ' - Legals Forum Community')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
<style>
    /* ============================================
       NEW SOLID-COLOR LEGALS FORUM UI (CHATROOM)
       ============================================ */
    body:not(.is-embedded) {
        background: #f8fafc !important;
        color: #0f172a !important;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
    }

    body:not(.is-embedded) .content-body {
        margin-top: 65px !important;
        padding: 0 !important;
        max-width: 100% !important;
    }

    /* Solid White Top Navbar (matches homepage) */
    body:not(.is-embedded) .nav-wrap {
        background: #ffffff !important;
        border-bottom: 1px solid #e2e8f0 !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04) !important;
    }

    body:not(.is-embedded) .nav-inner {
        max-width: 1200px !important;
        padding: 13px 28px !important;
    }

    body:not(.is-embedded) .nav-logo {
        gap: 11px !important;
    }

    body:not(.is-embedded) .nav-logo i {
        width: 36px !important;
        height: 36px !important;
        border-radius: 9px !important;
        background: #0f766e !important;
        color: #ffffff !important;
        -webkit-text-fill-color: #ffffff !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-size: 16px !important;
    }

    body:not(.is-embedded) .nav-logo-text {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif !important;
        font-size: 18px !important;
        font-weight: 800 !important;
        color: #0f172a !important;
        background: none !important;
        -webkit-background-clip: initial !important;
        -webkit-text-fill-color: #0f172a !important;
        letter-spacing: -0.02em !important;
    }

    body:not(.is-embedded) .nav-menu-links-premium a,
    body:not(.is-embedded) .nav-menu-links-premium .nav-link-btn {
        color: #0f172a !important;
        font-size: 13.5px !important;
        font-weight: 600 !important;
        background: transparent !important;
        border: 1px solid transparent !important;
        box-shadow: none !important;
        padding: 8px 13px !important;
    }

    body:not(.is-embedded) .nav-menu-links-premium a:hover,
    body:not(.is-embedded) .nav-menu-links-premium .nav-link-btn:hover {
        color: #0f766e !important;
        background: #f1f5f9 !important;
    }

    body:not(.is-embedded) .nav-link-btn.active,
    body:not(.is-embedded) .nav-link-dropdown.active > .nav-link-btn {
        color: #0f766e !important;
        background: #e6f4f1 !important;
        border: 1px solid #cceae4 !important;
        box-shadow: none !important;
    }

    body:not(.is-embedded) .nav-wrap .nav-dropdown-menu,
    body:not(.is-embedded) .nav-wrap .nav-sub-dropdown-menu {
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        box-shadow: 0 14px 36px rgba(15, 23, 42, 0.12) !important;
        backdrop-filter: none !important;
    }

    body:not(.is-embedded) .nav-wrap .nav-dropdown-menu a,
    body:not(.is-embedded) .nav-wrap .nav-sub-dropdown-trigger,
    body:not(.is-embedded) .nav-wrap .nav-sub-dropdown-menu a {
        color: #334155 !important;
    }

    body:not(.is-embedded) .nav-wrap .nav-dropdown-menu a:hover,
    body:not(.is-embedded) .nav-wrap .nav-sub-dropdown-menu a:hover {
        color: #0f172a !important;
        background: #f1f5f9 !important;
    }

    body:not(.is-embedded) .nav-auth .btn-login {
        color: #0f172a !important;
        background: transparent !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 8px !important;
        padding: 8px 15px !important;
        font-size: 13.5px !important;
        font-weight: 600 !important;
        box-shadow: none !important;
    }

    body:not(.is-embedded) .nav-auth .btn-login:hover {
        background: #f8fafc !important;
        border-color: #cbd5e1 !important;
        transform: none !important;
    }

    body:not(.is-embedded) .nav-auth .btn-signup {
        background: #161925 !important;
        color: #ffffff !important;
        border: 1px solid #161925 !important;
        border-radius: 8px !important;
        padding: 8px 16px !important;
        font-size: 13.5px !important;
        font-weight: 600 !important;
        box-shadow: none !important;
    }

    body:not(.is-embedded) .nav-auth .btn-signup:hover {
        background: #0f766e !important;
        border-color: #0f766e !important;
        transform: none !important;
        box-shadow: none !important;
    }

    body:not(.is-embedded) .nav-mobile-toggle {
        background: #f1f5f9 !important;
        border: 1px solid #e2e8f0 !important;
        color: #0f172a !important;
        width: 38px !important;
        height: 38px !important;
        border-radius: 8px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
    }

    body:not(.is-embedded) #mobileNav.mobile-nav-panel {
        background: #ffffff !important;
        border-left: 1px solid #e2e8f0 !important;
        color: #0f172a !important;
    }
    body:not(.is-embedded) #mobileNav .mobile-nav-close {
        background: #f1f5f9 !important;
        color: #0f172a !important;
        border: 1px solid #e2e8f0 !important;
        width: 36px !important;
        height: 36px !important;
        border-radius: 8px !important;
    }
    body:not(.is-embedded) #mobileNav a {
        color: #0f172a !important;
    }

    /* ====== EXECUTIVE DARK-INK HERO BANNER ====== */
    .chatroom-hero-banner {
        position: relative;
        background-color: #161925;
        background-size: cover;
        background-position: center;
        color: #ffffff;
        padding: 46px 24px 50px;
        border-bottom: 1px solid #2a3044;
    }

    .chatroom-hero-banner::before {
        content: '';
        position: absolute;
        inset: 0;
        background: rgba(22, 25, 37, 0.80);
        pointer-events: none;
    }

    .chatroom-hero-inner {
        position: relative;
        z-index: 2;
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 28px;
        flex-wrap: wrap;
    }

    .chatroom-hero-text {
        flex: 1;
        min-width: 280px;
    }

    .chatroom-hero-top-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 12px;
    }

    .chatroom-hero-title {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: clamp(28px, 3.6vw, 40px);
        font-weight: 800;
        color: #ffffff;
        letter-spacing: -0.025em;
        line-height: 1.18;
        margin-bottom: 10px;
    }

    .chatroom-hero-desc {
        color: #b4bcd0;
        font-size: 15px;
        max-width: 650px;
        line-height: 1.6;
        margin: 0;
    }

    /* Live Online Presence Card (Solid Elevated Ink) */
    .chatroom-desktop-presence-card {
        background: #1c2030;
        border: 1px solid #2d3348;
        border-radius: 14px;
        padding: 18px 24px;
        display: flex;
        align-items: center;
        gap: 14px;
        flex-shrink: 0;
    }

    .live-pulse-dot {
        position: relative;
        display: inline-flex;
        width: 12px;
        height: 12px;
        flex-shrink: 0;
    }

    .live-pulse-dot .dot-base {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        background: #10b981;
    }

    .live-pulse-dot .dot-ping {
        position: absolute;
        inset: 0;
        border-radius: 50%;
        background: #10b981;
        opacity: 0.6;
        animation: ping 1.6s cubic-bezier(0, 0, 0.2, 1) infinite;
    }

    .desktop-presence-num {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: 26px;
        font-weight: 800;
        color: #34d399;
        line-height: 1;
        margin-bottom: 4px;
        font-variant-numeric: tabular-nums;
    }

    .desktop-presence-label {
        font-size: 12px;
        color: #94a3b8;
        font-weight: 500;
    }

    .chatroom-mobile-live-pill {
        display: none;
        align-items: center;
        gap: 7px;
        padding: 5px 11px;
        border-radius: 999px;
        background: #142c2a;
        border: 1px solid #1d4542;
        color: #34d399;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
        flex-shrink: 0;
    }

    /* ====== MAIN CONTENT CONTAINER ====== */
    .chatroom-body-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 32px 24px 72px;
    }

    /* Flash Banners */
    .chatroom-flash-error {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #b91c1c;
        padding: 14px 18px;
        border-radius: 12px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
    }

    .chatroom-flash-success {
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #065f46;
        padding: 14px 18px;
        border-radius: 12px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    /* Category Selector Navigation */
    .chatroom-category-nav {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 20px;
    }

    .chatroom-cat-tab {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 16px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none !important;
        background: #ffffff;
        color: #334155 !important;
        border: 1px solid #e2e8f0;
        transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        white-space: nowrap;
    }

    .chatroom-cat-tab:hover {
        border-color: #0f766e;
        color: #0f766e !important;
        background: #f0fdfa;
    }

    .chatroom-cat-tab.active {
        background: #161925;
        color: #ffffff !important;
        border-color: #161925;
    }

    .chatroom-cat-tab.active .cat-tab-icon {
        color: #34d399 !important;
    }

    /* Actions & Filter Bar */
    .chatroom-action-bar {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 12px 16px;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
    }

    .chatroom-topic-tabs {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .chatroom-filter-tab {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        color: #475569 !important;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        text-decoration: none !important;
        transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
    }

    .chatroom-filter-tab:hover {
        background: #f1f5f9;
        color: #0f172a !important;
    }

    .chatroom-filter-tab.active {
        background: #0f766e;
        border-color: #0f766e;
        color: #ffffff !important;
    }

    .chatroom-action-controls {
        display: flex;
        align-items: center;
        gap: 10px;
        flex: 1;
        justify-content: flex-end;
        min-width: 260px;
    }

    .chatroom-search-form {
        position: relative;
        display: flex;
        align-items: center;
        flex: 1 1 auto;
        max-width: 320px;
        background: #f8fafc;
        border: 1.5px solid #cbd5e1;
        border-radius: 11px;
        padding: 0 6px 0 13px;
        height: 42px;
        min-height: 42px;
        gap: 8px;
        box-sizing: border-box;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
    }

    .chatroom-search-form:focus-within {
        border-color: #0f766e;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.14);
    }

    .chatroom-search-form .search-icon {
        color: #0f766e;
        font-size: 13.5px;
        margin-right: 0;
        flex-shrink: 0;
    }

    .chatroom-search-input {
        background: transparent;
        border: none;
        outline: none;
        color: #0f172a;
        font-size: 13.5px;
        font-weight: 500;
        width: 100%;
        height: 100%;
        min-width: 0;
        flex: 1;
    }

    .chatroom-search-input::placeholder {
        color: #94a3b8;
    }

    .search-clear-btn {
        color: #64748b;
        font-size: 13px;
        padding: 2px 4px;
        flex-shrink: 0;
    }

    .chatroom-search-submit {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        border: none;
        background: #e2e8f0;
        color: #334155;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        cursor: pointer;
        flex-shrink: 0;
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .chatroom-search-form:focus-within .chatroom-search-submit,
    .chatroom-search-submit:hover {
        background: #0f766e;
        color: #ffffff;
    }

    .chatroom-new-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        height: 42px;
        padding: 0 18px;
        border-radius: 11px;
        border: none;
        background: #10b981;
        color: #ffffff;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        white-space: nowrap;
        transition: background-color 0.15s ease;
    }

    .chatroom-new-btn:hover {
        background: #059669;
    }

    /* Discussions List */
    .chatroom-discussions-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .chatroom-thread-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 22px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        transition: border-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
    }

    .chatroom-thread-card:hover {
        border-color: #0f766e;
        transform: translateY(-2px);
        box-shadow: 0 10px 26px rgba(15, 23, 42, 0.06);
    }

    .chatroom-thread-card.is-premium {
        border-left: 4px solid #0d645d;
    }

    .thread-main-col {
        flex: 1;
        min-width: 0;
    }

    .thread-badges-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 10px;
    }

    .thread-badges-left {
        display: flex;
        align-items: center;
        gap: 7px;
        flex-wrap: wrap;
    }

    .thread-chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 10px;
        border-radius: 6px;
        font-size: 11.5px;
        font-weight: 700;
        text-decoration: none !important;
    }

    .chip-pinned {
        background: #e6f4f1;
        color: #0f766e;
        border: 1px solid #cceae4;
    }

    .chip-cat-solid {
        background: #f1f5f9;
        color: #334155;
        border: 1px solid #e2e8f0;
    }

    .chip-premium {
        background: #f0fdfa;
        color: #065f46;
        border: 1px solid #a7f3d0;
    }

    .chip-ended {
        background: #fef2f2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }

    .chip-days {
        background: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
    }

    .thread-time-badge {
        font-size: 12px;
        color: #64748b;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .thread-title {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.35;
        margin: 0 0 8px 0;
        letter-spacing: -0.015em;
    }

    .thread-title-link {
        color: #0f172a !important;
        text-decoration: none !important;
    }

    .thread-title-link:hover {
        color: #0f766e !important;
    }

    .thread-desc {
        font-size: 13.5px;
        color: #475569;
        line-height: 1.55;
        margin: 0 0 14px 0;
    }

    .thread-author-row {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        font-size: 12.5px;
    }

    .thread-author-avatar {
        width: 26px;
        height: 26px;
        border-radius: 7px;
        background: #0f766e;
        color: #ffffff;
        font-size: 11px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .author-label {
        color: #64748b;
    }

    .author-name {
        color: #0f172a;
        font-weight: 700;
    }

    .author-role-badge {
        font-size: 11px;
        padding: 2px 7px;
        border-radius: 5px;
        background: #f1f5f9;
        color: #475569;
        font-weight: 600;
    }

    .thread-side-col {
        display: flex;
        align-items: center;
        gap: 18px;
        flex-shrink: 0;
    }

    .thread-stats-group {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .thread-stat-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 8px 12px;
        min-width: 66px;
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .thread-stat-box .stat-icon {
        display: none;
    }

    .thread-stat-box .stat-value {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.1;
    }

    .thread-stat-box .stat-unit {
        font-size: 11px;
        color: #64748b;
        margin-top: 2px;
    }

    .thread-action-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 16px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none !important;
        white-space: nowrap;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }

    .thread-action-btn.btn-join {
        background: #161925;
        color: #ffffff !important;
        border: 1px solid #161925;
    }

    .thread-action-btn.btn-join:hover {
        background: #0f766e;
        border-color: #0f766e;
    }

    .thread-action-btn.btn-locked {
        background: #f0fdfa;
        color: #065f46 !important;
        border: 1px solid #a7f3d0;
    }

    .thread-action-btn.btn-locked:hover {
        background: #ecfdf5;
    }

    /* Empty State */
    .chatroom-empty-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 52px 24px;
        text-align: center;
    }

    /* Premium Room Lock Modal (Solid White Card) */
    .premium-lock-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.72);
        z-index: 250000;
        align-items: center;
        justify-content: center;
        padding: 20px 16px;
    }

    .premium-lock-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        width: 100%;
        max-width: 450px;
        padding: 34px 30px 28px;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.28);
        text-align: center;
        position: relative;
        color: #0f172a;
    }

    @keyframes ping {
        75%, 100% {
            transform: scale(2);
            opacity: 0;
        }
    }

    @media (max-width: 820px) {
        .chatroom-hero-banner {
            padding: 22px 16px 24px;
        }
        .chatroom-hero-text {
            min-width: 0;
            width: 100%;
        }
        .chatroom-hero-top-row {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
            margin-bottom: 8px;
        }
        .chatroom-hero-title {
            font-size: 19px;
            line-height: 1.25;
            margin: 0;
        }
        .chatroom-hero-desc {
            font-size: 12.5px;
            line-height: 1.5;
        }
        .chatroom-desktop-presence-card {
            display: none;
        }
        .chatroom-mobile-live-pill {
            display: inline-flex;
            order: -1;
            padding: 4px 10px;
            font-size: 11.5px;
            white-space: nowrap;
        }
        .chatroom-body-container {
            padding: 16px 14px 48px;
        }
        .chatroom-category-nav {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
            overflow-x: visible;
            padding-bottom: 0;
            margin-bottom: 14px;
        }
        .chatroom-cat-tab {
            width: 100%;
            justify-content: center;
            padding: 9px 10px;
            font-size: 12.5px;
            border-radius: 10px;
            box-sizing: border-box;
            min-width: 0;
        }
        .chatroom-cat-tab:first-child {
            grid-column: 1 / -1;
        }
        .hub-subtext {
            display: inline;
        }
        .chatroom-action-bar {
            flex-direction: column;
            align-items: stretch;
            gap: 10px;
            padding: 12px;
        }
        .chatroom-topic-tabs {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 6px;
            width: 100%;
        }
        .chatroom-filter-tab {
            justify-content: center;
            padding: 8px 6px;
            font-size: 12px;
            white-space: nowrap;
        }
        .chatroom-action-controls {
            flex-direction: column;
            align-items: stretch;
            gap: 8px;
            width: 100%;
            min-width: 0;
        }
        .chatroom-search-form {
            flex: 0 0 auto !important;
            width: 100%;
            max-width: none;
            height: 44px;
            min-height: 44px;
            padding: 0 6px 0 14px;
            box-sizing: border-box;
        }
        .chatroom-search-submit {
            width: 32px;
            height: 32px;
        }
        .chatroom-search-input {
            font-size: 16px;
            height: 100%;
        }
        .chatroom-new-btn {
            width: 100%;
            justify-content: center;
            height: 44px;
            border-radius: 11px;
        }
        .chatroom-thread-card {
            flex-direction: column;
            align-items: stretch;
            padding: 18px 16px;
            gap: 14px;
        }
        .thread-side-col {
            justify-content: space-between;
            padding-top: 12px;
            border-top: 1px solid #f1f5f9;
        }
        .thread-stat-box {
            flex-direction: row;
            gap: 5px;
            padding: 5px 10px;
            min-width: 0;
        }
        .thread-stat-box .stat-icon {
            display: inline-block;
            font-size: 12px;
            color: #0f766e;
        }
        .thread-stat-box .stat-value {
            font-size: 13px;
        }
        .thread-stat-box .stat-unit {
            margin: 0;
        }
    }

    /* ====== COMPACT EMBEDDED DASHBOARD LAYOUT (/home?view=/chatroom) ====== */
    body.is-embedded {
        background: #f8fafc !important;
        color: #0f172a !important;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
    }

    body.is-embedded .content-body {
        padding: 0 !important;
        margin: 0 !important;
        max-width: 100% !important;
    }

    body.is-embedded .chatroom-hero-banner {
        margin: 20px 24px 0 !important;
        padding: 20px 26px !important;
        border-radius: 16px !important;
        overflow: hidden !important;
        border: 1px solid #23283b !important;
        border-top: 3px solid #0f766e !important;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08) !important;
    }

    body.is-embedded .chatroom-hero-inner {
        max-width: 100% !important;
        gap: 18px !important;
    }

    body.is-embedded .chatroom-hero-title {
        font-size: 24px !important;
        margin-bottom: 5px !important;
    }

    body.is-embedded .chatroom-hero-desc {
        font-size: 13.5px !important;
        line-height: 1.5 !important;
    }

    body.is-embedded .chatroom-desktop-presence-card {
        padding: 12px 18px !important;
        border-radius: 12px !important;
    }

    body.is-embedded .chatroom-body {
        max-width: 100% !important;
        padding: 16px 24px 32px !important;
    }

    body.is-embedded .chatroom-category-nav {
        margin-bottom: 14px !important;
        gap: 8px !important;
    }

    body.is-embedded .chatroom-action-bar {
        padding: 12px 14px !important;
        margin-bottom: 16px !important;
        border-radius: 12px !important;
    }

    @media (max-width: 768px) {
        body.is-embedded .chatroom-hero-banner {
            margin: 12px 12px 0 !important;
            padding: 16px 15px !important;
        }
        body.is-embedded .chatroom-hero-title {
            font-size: 19px !important;
            line-height: 1.25 !important;
            margin: 0 !important;
        }
        body.is-embedded .chatroom-hero-desc {
            font-size: 12.5px !important;
            line-height: 1.5 !important;
        }
        body.is-embedded .chatroom-body,
        body.is-embedded .chatroom-body-container {
            padding: 14px 12px 28px !important;
        }
        body.is-embedded .chatroom-category-nav {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 8px !important;
            margin-bottom: 14px !important;
        }
        body.is-embedded .chatroom-action-bar {
            padding: 12px !important;
            margin-bottom: 16px !important;
        }
    }

    /* Dark Theme Sync */
    html[data-theme="dark"],
    html[data-theme="dark"] body,
    html[data-theme="dark"] body.is-embedded {
        background: #0b0f1a !important;
        color: #f8fafc !important;
    }
    html[data-theme="dark"] .chatroom-cat-tab:not(.active),
    html[data-theme="dark"] .chatroom-action-bar,
    html[data-theme="dark"] .chatroom-thread-card,
    html[data-theme="dark"] .chatroom-empty-card,
    html[data-theme="dark"] .chatroom-empty-state {
        background: #131926 !important;
        border-color: #232b3e !important;
        color: #cbd5e1 !important;
    }
    html[data-theme="dark"] .chatroom-filter-tab:not(.active) {
        background: #1a2234 !important;
        border-color: #2b364f !important;
        color: #cbd5e1 !important;
    }
    html[data-theme="dark"] .chatroom-search-form {
        background: #1a2234 !important;
        border-color: #2b364f !important;
    }
    html[data-theme="dark"] .chatroom-search-form:focus-within {
        border-color: #14b8a6 !important;
        box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.18) !important;
    }
    html[data-theme="dark"] .chatroom-search-form .search-icon,
    html[data-theme="dark"] .chatroom-search-input::placeholder {
        color: #94a3b8 !important;
    }
    html[data-theme="dark"] .chatroom-search-input {
        background: transparent !important;
        border: none !important;
        color: #f8fafc !important;
    }
    html[data-theme="dark"] .chatroom-search-submit {
        background: #232b3e !important;
        color: #cbd5e1 !important;
    }
    html[data-theme="dark"] .chatroom-search-form:focus-within .chatroom-search-submit,
    html[data-theme="dark"] .chatroom-search-submit:hover {
        background: #14b8a6 !important;
        color: #0b0f1a !important;
    }
    html[data-theme="dark"] .chatroom-empty-card > div:first-child {
        background: rgba(20, 184, 166, 0.14) !important;
        color: #14b8a6 !important;
    }
    html[data-theme="dark"] .thread-title,
    html[data-theme="dark"] .chatroom-empty-card h3,
    html[data-theme="dark"] .chatroom-empty-state h3 {
        color: #f8fafc !important;
    }
    html[data-theme="dark"] .thread-preview,
    html[data-theme="dark"] .chatroom-empty-card p,
    html[data-theme="dark"] .chatroom-empty-state p {
        color: #94a3b8 !important;
    }
</style>
@endpush

@section('content')
<div id="chatroomMainWrapper" data-current-category="{{ $category }}" style="transition: opacity 0.15s ease;">

    <!-- Executive Hero Banner -->
    <section class="chatroom-hero-banner" style="background-image: url('{{ $chatBannerImg }}');">
        <div class="chatroom-hero-inner">
            <div class="chatroom-hero-text">
                <div class="chatroom-hero-top-row">
                    <h1 class="chatroom-hero-title">
                        @if($isHub)
                            Legal Community <span style="color: #34d399;">Chatrooms</span>
                        @else
                            {{ $currentCategoryLabel }}
                        @endif
                    </h1>

                    <div class="chatroom-mobile-live-pill">
                        <span class="live-pulse-dot" style="width: 8px; height: 8px;">
                            <span class="dot-base"></span>
                            <span class="dot-ping"></span>
                        </span>
                        <span><span id="liveOnlineCountMobile">{{ $onlineCount }}</span> {{ $isHub ? 'Online across all rooms' : 'Online in this room' }}</span>
                    </div>
                </div>

                <p class="chatroom-hero-desc">
                    @if($isHub)
                        Explore legal discourse, collaborative research, case analyses, and study discussions aggregated across all forum rooms.
                    @elseif($category === 'student')
                        Discussions tailored for law students, exam preparations, coursework questions, and academic legal research.
                    @elseif($category === 'lawyer')
                        Dedicated practitioner forum for counsel, legal advocates, bar members, and litigation strategy exchanges.
                    @elseif($category === 'researcher')
                        In-depth judicial research, statutory critique, legislative policy discourse, and comparative law.
                    @else
                        Participate in thread-based legal discourse, collaborative research, case analyses, and study discussions across Ghana and global jurisdictions.
                    @endif
                </p>
            </div>

            <!-- Live Online Users Presence Card (Desktop) -->
            <div class="chatroom-desktop-presence-card">
                <div class="live-pulse-dot">
                    <span class="dot-base"></span>
                    <span class="dot-ping"></span>
                </div>
                <div>
                    <div class="desktop-presence-num" id="liveOnlineCount">{{ $onlineCount }}</div>
                    <small class="desktop-presence-label">
                        {{ $isHub ? 'Online across all rooms' : 'Online in this room' }}
                    </small>
                </div>
            </div>
        </div>
    </section>

    <div class="chatroom-body-container">
        <!-- Flash Notifications -->
        @if(session('error'))
            <div class="chatroom-flash-error">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-lock" style="color: #dc2626;"></i>
                    <span style="font-size: 13.5px; font-weight: 600;">{{ session('error') }}</span>
                </div>
                @guest
                    <button onclick="openPremiumLockModal('Premium Access Required', '{{ addslashes(session('error')) }}')"
                            style="background: #dc2626; color: #fff; border: none; padding: 8px 15px; border-radius: 8px; font-size: 12.5px; font-weight: 700; cursor: pointer; white-space: nowrap;">
                        Sign In / Register
                    </button>
                @endguest
            </div>
        @endif

        @if(session('success'))
            <div class="chatroom-flash-success">
                <i class="fa-solid fa-circle-check" style="color: #059669;"></i>
                <span style="font-size: 13.5px; font-weight: 600;">{{ session('success') }}</span>
            </div>
        @endif

        <!-- Category Selector Navigation -->
        <div class="chatroom-category-nav">
            <a href="{{ route('chatroom.index') }}" class="chatroom-cat-tab {{ $isHub ? 'active' : '' }}">
                <i class="fa-solid fa-layer-group cat-tab-icon" style="{{ $isHub ? '' : 'color: #0f766e;' }}"></i>
                <span>Chatroom Hub<span class="hub-subtext"> (All Rooms)</span></span>
            </a>
            @foreach($categoryLabels as $catKey => $catLabel)
                @php
                    $isActiveCat = (!$isHub && $category === $catKey);
                    $catColorInfo = $categoryColors[$catKey] ?? ['color' => '#0f766e'];
                @endphp
                <a href="{{ route('chatroom.category', $catKey) }}" class="chatroom-cat-tab {{ $isActiveCat ? 'active' : '' }}">
                    <i class="fa-solid {{ $categoryIcons[$catKey] ?? 'fa-comments' }} cat-tab-icon"
                       style="{{ $isActiveCat ? '' : 'color: ' . $catColorInfo['color'] . ';' }}"></i>
                    <span>{{ $catLabel }}</span>
                </a>
            @endforeach
        </div>

        <!-- Actions & Filter Bar -->
        <div class="chatroom-action-bar">
            <div class="chatroom-topic-tabs">
                <a href="{{ $allTabUrl }}" class="chatroom-filter-tab {{ $tab === 'all' ? 'active' : '' }}">
                    <span>All Topics</span>
                </a>
                @guest
                    <a href="javascript:void(0)"
                       onclick="openPremiumLockModal('Premium Rooms Restricted', 'Guest users cannot access premium rooms. Please sign in or register to explore premium discussions.')"
                       class="chatroom-filter-tab"
                       title="Sign in required for premium rooms">
                        <i class="fa-solid fa-crown" style="color: #0d645d;"></i>
                        <span>Premium</span>
                        <i class="fa-solid fa-lock" style="font-size: 10px; color: #0d645d;"></i>
                    </a>
                @else
                    <a href="{{ $premiumTabUrl }}" class="chatroom-filter-tab {{ $tab === 'premium' ? 'active' : '' }}">
                        <i class="fa-solid fa-crown"></i>
                        <span>Premium</span>
                    </a>
                @endguest
                <a href="{{ $trendingTabUrl }}" class="chatroom-filter-tab {{ $tab === 'trending' ? 'active' : '' }}">
                    <i class="fa-solid fa-fire"></i>
                    <span>Trending</span>
                </a>
            </div>

            <div class="chatroom-action-controls">
                <form action="{{ $currentRoute }}" method="GET" class="chatroom-search-form">
                    <i class="fa-solid fa-magnifying-glass search-icon"></i>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Search discussions..." class="chatroom-search-input">
                    @if(request('q'))
                        <a href="{{ $currentRoute }}" class="search-clear-btn" title="Clear search"><i class="fa-solid fa-xmark"></i></a>
                    @endif
                    <button type="submit" class="chatroom-search-submit" title="Search discussions" aria-label="Search discussions">
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </form>

                @if($canStartDiscussion)
                    <button type="button" onclick="document.getElementById('createChatroomModal').style.display='flex'" class="chatroom-new-btn">
                        <i class="fa-solid fa-plus"></i>
                        <span>Start Discussion</span>
                    </button>
                @endif
            </div>
        </div>

        <!-- Discussions List -->
        <div class="chatroom-discussions-list">
            @forelse($chatrooms as $room)
                @php
                    $threadUrl = route('chatroom.show', [$room->category, $room->slug]);
                    $authorInitial = strtoupper(mb_substr($room->author_name ?? 'U', 0, 1));
                @endphp
                <div class="chatroom-thread-card {{ $room->is_premium ? 'is-premium' : '' }}">
                    <div class="thread-main-col">
                        <div class="thread-badges-row">
                            <div class="thread-badges-left">
                                @if($room->is_pinned)
                                    <span class="thread-chip chip-pinned">
                                        <i class="fa-solid fa-thumbtack"></i> Pinned
                                    </span>
                                @endif

                                <a href="{{ route('chatroom.category', $room->category) }}"
                                   class="thread-chip chip-cat-solid"
                                   title="View discussions in {{ $categoryLabels[$room->category] ?? ucfirst($room->category) }}">
                                    <i class="fa-solid {{ $categoryIcons[$room->category] ?? 'fa-comments' }}" style="color: #0f766e;"></i>
                                    <span>{{ $categoryLabels[$room->category] ?? ucfirst($room->category) }}</span>
                                </a>

                                @if($room->is_premium)
                                    <span class="thread-chip chip-premium">
                                        <i class="fa-solid fa-crown"></i> Premium
                                    </span>

                                    @if($room->security_code)
                                        <span class="thread-chip chip-premium">
                                            <i class="fa-solid fa-key"></i> Security Pass
                                        </span>
                                    @endif

                                    @if($room->isExpired())
                                        <span class="thread-chip chip-ended">
                                            <i class="fa-solid fa-lock"></i> 1-Month Ended
                                        </span>
                                    @elseif($room->expires_at)
                                        <span class="thread-chip chip-days">
                                            <i class="fa-regular fa-clock"></i> {{ $room->daysRemaining() }}d left
                                        </span>
                                    @endif
                                @endif
                            </div>

                            <span class="thread-time-badge" title="{{ $room->created_at->format('M d, Y H:i') }}">
                                <i class="fa-regular fa-clock"></i> {{ $room->created_at->diffForHumans() }}
                            </span>
                        </div>

                        <h3 class="thread-title">
                            <a href="{{ $threadUrl }}" class="thread-title-link">
                                <span>{{ $room->title }}</span>
                                @if($room->is_premium && !$room->isUnlockedBy(auth()->user(), session()->getId()))
                                    <i class="fa-solid fa-lock" style="color: #0d645d; margin-left: 6px; font-size: 13px;" title="Security Pass Required"></i>
                                @endif
                            </a>
                        </h3>

                        @if($room->description)
                            <p class="thread-desc">{{ Str::limit($room->description, 140) }}</p>
                        @endif

                        <div class="thread-author-row">
                            <div class="thread-author-avatar">{{ $authorInitial }}</div>
                            <span class="author-label">Started by</span>
                            <strong class="author-name">{{ $room->author_name }}</strong>
                            @if($room->author_role)
                                <span class="author-role-badge">{{ $room->author_role }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="thread-side-col">
                        <div class="thread-stats-group">
                            <div class="thread-stat-box" title="{{ $room->replies_count }} {{ Str::plural('reply', $room->replies_count) }}">
                                <i class="fa-regular fa-comment-dots stat-icon"></i>
                                <span class="stat-value">{{ $room->replies_count }}</span>
                                <span class="stat-unit">{{ Str::plural('reply', $room->replies_count) }}</span>
                            </div>
                            <div class="thread-stat-box" title="{{ $room->views_count }} {{ Str::plural('view', $room->views_count) }}">
                                <i class="fa-regular fa-eye stat-icon"></i>
                                <span class="stat-value">{{ $room->views_count }}</span>
                                <span class="stat-unit">{{ Str::plural('view', $room->views_count) }}</span>
                            </div>
                        </div>

                        <div class="thread-action-wrap">
                            @if($room->is_premium && !$room->isUnlockedBy(auth()->user(), session()->getId()))
                                <a href="{{ $threadUrl }}" class="thread-action-btn btn-locked" title="Enter Security Pass to Join">
                                    <i class="fa-solid fa-key"></i>
                                    <span>Security Pass</span>
                                </a>
                            @else
                                <a href="{{ $threadUrl }}" class="thread-action-btn btn-join">
                                    <span>Join Thread</span>
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="chatroom-empty-card">
                    <div style="width: 56px; height: 56px; border-radius: 14px; background: #e6f4f1; color: #0f766e; font-size: 22px; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 14px;">
                        <i class="fa-solid fa-comments"></i>
                    </div>
                    <h3 style="font-size: 18px; font-weight: 800; color: #0f172a; margin-bottom: 8px;">No discussions yet in {{ $isHub ? 'the Chatroom Hub' : ($categoryLabels[$category] ?? 'this room') }}</h3>
                    <p style="color: #64748b; font-size: 14px; max-width: 450px; margin: 0 auto 20px;">
                        @if($canStartDiscussion)
                            Be the first to start a legal discussion thread in {{ $isHub ? 'the community forum' : ($categoryLabels[$category] ?? 'this room') }}!
                        @else
                            Discussions in this room are reserved for verified {{ $categoryLabels[$category] ?? 'Room' }} members.
                        @endif
                    </p>
                    @if($canStartDiscussion)
                        <button type="button" onclick="document.getElementById('createChatroomModal').style.display='flex'" class="chatroom-new-btn" style="display: inline-flex;">
                            <i class="fa-solid fa-plus"></i> Start First Discussion
                        </button>
                    @endif
                </div>
            @endforelse
        </div>

        @if($chatrooms->hasPages())
            <div style="margin-top: 28px; display: flex; justify-content: center;">
                {{ $chatrooms->links() }}
            </div>
        @endif

        <div id="chatroomModalWrapper">
            @if($canStartDiscussion)
                @include('chatroom.create_modal')
            @endif
        </div>
    </div>
</div>

<!-- Premium Room Guest Lock Modal (Solid White UI) -->
<div id="premiumLockModal" class="premium-lock-overlay" onclick="if(event.target === this) closePremiumLockModal()">
    <div class="premium-lock-card">
        <button type="button" onclick="closePremiumLockModal()"
                style="position: absolute; top: 16px; right: 16px; background: #f8fafc; border: 1px solid #e2e8f0; color: #64748b; width: 34px; height: 34px; border-radius: 8px; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 14px;">
            <i class="fa-solid fa-xmark"></i>
        </button>

        <div style="width: 48px; height: 48px; border-radius: 12px; background: #ecfdf5; color: #065f46; display: inline-flex; align-items: center; justify-content: center; font-size: 20px; margin-bottom: 16px;">
            <i class="fa-solid fa-crown"></i>
        </div>

        <h3 id="premiumLockModalTitle" style="font-family: 'Plus Jakarta Sans', 'Inter', sans-serif; font-size: 21px; font-weight: 800; color: #0f172a; margin-bottom: 8px;">
            Premium Discussion Room
        </h3>

        <p id="premiumLockModalDesc" style="font-size: 13.5px; color: #64748b; line-height: 1.6; margin-bottom: 24px;">
            Guest users cannot access premium rooms. Sign in to your account or register to unlock access to exclusive legal discussions, case studies, and practitioner rooms.
        </p>

        <div style="display: flex; flex-direction: column; gap: 10px;">
            <button type="button" onclick="closePremiumLockModal(); openLoginModal();"
                    style="width: 100%; background: #161925; border: 1px solid #161925; color: #ffffff; padding: 12px 18px; border-radius: 10px; font-size: 14px; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px;">
                <i class="fa-solid fa-arrow-right-to-bracket"></i> Sign In to Access
            </button>

            <a href="/get-started"
               style="width: 100%; background: #f8fafc; border: 1px solid #cbd5e1; color: #0f172a; padding: 11px 18px; border-radius: 10px; font-size: 13.5px; font-weight: 600; text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 8px;">
                <i class="fa-solid fa-user-plus"></i> Create Free Account
            </a>
        </div>

        <div style="margin-top: 16px;">
            <button type="button" onclick="closePremiumLockModal()"
                    style="background: none; border: none; color: #64748b; font-size: 12.5px; font-weight: 600; cursor: pointer; text-decoration: underline;">
                Continue browsing general topics
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openPremiumLockModal(title, desc) {
        if (title) $('#premiumLockModalTitle').text(title);
        if (desc) $('#premiumLockModalDesc').text(desc);
        $('#premiumLockModal').css('display', 'flex');
    }

    function closePremiumLockModal() {
        $('#premiumLockModal').hide();
    }

    // Realtime Presence Heartbeat every 25 seconds
    setInterval(function() {
        var wrapper = document.getElementById('chatroomMainWrapper');
        var cat = (wrapper && wrapper.getAttribute('data-current-category')) ? wrapper.getAttribute('data-current-category') : 'all';
        $.ajax({
            url: "/chatroom/heartbeat/" + cat,
            type: "POST",
            data: { _token: "{{ csrf_token() }}" },
            success: function(res) {
                if (res && res.onlineCount) {
                    $('#liveOnlineCount, #liveOnlineCountMobile').text(res.onlineCount);
                }
            }
        });
    }, 25000);

    function scrollActiveCategoryTabIntoView() {
        var activeTab = document.querySelector('.chatroom-cat-tab.active');
        if (activeTab && window.innerWidth <= 820) {
            activeTab.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
        }
    }

    $(document).ready(function() {
        scrollActiveCategoryTabIntoView();
    });

    var isChatroomLoading = false;

    function loadChatroomUrl(url, pushHistory) {
        if (isChatroomLoading) return;
        var wrapper = document.getElementById('chatroomMainWrapper');
        if (!wrapper) return;

        isChatroomLoading = true;
        var listEl = wrapper.querySelector('.chatroom-discussions-list');
        if (listEl) listEl.style.opacity = '0.6';
        wrapper.style.pointerEvents = 'none';

        fetch(url)
            .then(function(response) {
                if (!response.ok) throw new Error('HTTP ' + response.status);
                return response.text();
            })
            .then(function(htmlText) {
                var parser = new DOMParser();
                var doc = parser.parseFromString(htmlText, 'text/html');
                var newWrapper = doc.getElementById('chatroomMainWrapper');
                if (newWrapper) {
                    var curHeroInner = wrapper.querySelector('.chatroom-hero-inner');
                    var newHeroInner = newWrapper.querySelector('.chatroom-hero-inner');
                    var curBody = wrapper.querySelector('.chatroom-body-container');
                    var newBody = newWrapper.querySelector('.chatroom-body-container');

                    if (curHeroInner && newHeroInner && curBody && newBody) {
                        curHeroInner.innerHTML = newHeroInner.innerHTML;
                        curBody.innerHTML = newBody.innerHTML;
                    } else {
                        wrapper.innerHTML = newWrapper.innerHTML;
                    }

                    var newCat = newWrapper.getAttribute('data-current-category') || 'all';
                    wrapper.setAttribute('data-current-category', newCat);
                    document.title = doc.title;
                    if (pushHistory) window.history.pushState({ chatroomUrl: url }, '', url);
                    scrollActiveCategoryTabIntoView();
                } else {
                    window.location.href = url;
                }
            })
            .catch(function(err) {
                console.warn('Chatroom AJAX navigation fallback:', err);
                window.location.href = url;
            })
            .finally(function() {
                isChatroomLoading = false;
                if (wrapper) {
                    var updatedList = wrapper.querySelector('.chatroom-discussions-list');
                    if (updatedList) updatedList.style.opacity = '1';
                    wrapper.style.pointerEvents = '';
                }
            });
    }

    document.addEventListener('click', function(e) {
        var catTab = e.target.closest('.chatroom-cat-tab');
        if (catTab) {
            var href = catTab.getAttribute('href');
            if (href && href !== '#' && !href.startsWith('javascript:')) {
                e.preventDefault();
                loadChatroomUrl(href, true);
                return;
            }
        }

        var filterTab = e.target.closest('.chatroom-filter-tab');
        if (filterTab) {
            var href = filterTab.getAttribute('href');
            if (href && href !== '#' && !href.startsWith('javascript:')) {
                e.preventDefault();
                loadChatroomUrl(href, true);
                return;
            }
        }

        var pageLink = e.target.closest('#chatroomMainWrapper .pagination a');
        if (pageLink) {
            var href = pageLink.getAttribute('href');
            if (href && href !== '#' && !href.startsWith('javascript:')) {
                e.preventDefault();
                loadChatroomUrl(href, true);
                return;
            }
        }
    });

    document.addEventListener('submit', function(e) {
        var searchForm = e.target.closest('.chatroom-search-form');
        if (searchForm) {
            e.preventDefault();
            var action = searchForm.getAttribute('action') || window.location.pathname;
            var params = new URLSearchParams(new FormData(searchForm)).toString();
            loadChatroomUrl(action + (params ? '?' + params : ''), true);
        }
    });

    window.addEventListener('popstate', function() {
        if (location.pathname.indexOf('/chatroom') !== -1) {
            loadChatroomUrl(location.href, false);
        }
    });
</script>
@endpush
