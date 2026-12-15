<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1.0, user-scalable=no, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Legals Forum Community')</title>

    <!-- Favicons -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('logo/favicon/apple-touch-icon.png') }}?v=gavel">
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo/favicon/favicon.svg') }}?v=gavel">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('logo/favicon/favicon-32x32.png') }}?v=gavel">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('logo/favicon/favicon-16x16.png') }}?v=gavel">
    <link rel="manifest" href="{{ asset('logo/favicon/site.webmanifest') }}?v=gavel">

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --bg-primary: #060a13;
            --bg-secondary: #0c1220;
            --bg-tertiary: #111827;
            --card-bg: rgba(17, 24, 39, 0.65);
            --card-bg-hover: rgba(25, 35, 55, 0.8);
            --border-color: rgba(255, 255, 255, 0.08);
            --border-hover: rgba(255, 255, 255, 0.16);
            --accent: #3b82f6;
            --accent-light: #60a5fa;
            --accent-glow: rgba(59, 130, 246, 0.25);
            --accent-gradient: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
            --gold: #0f766e;
            --gold-glow: rgba(15, 118, 110, 0.2);
            --emerald: #10b981;
            --emerald-glow: rgba(16, 185, 129, 0.2);
            --rose: #f43f5e;
            --rose-glow: rgba(244, 63, 94, 0.2);
            --violet: #8b5cf6;
            --text-primary: #f1f5f9;
            --text-secondary: #94a3b8;
            --text-muted: #64748b;
            --font: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            --font-heading: 'Outfit', sans-serif;
        }

        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font);
            background: var(--bg-primary);
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
        }

        a {
            text-decoration: none;
            color: inherit;
            transition: all 0.25s ease;
        }

        /* Embedded inside dashboard workspace */
        body.is-embedded .nav-wrap,
        body.is-embedded #mainNav,
        html.is-embedded .nav-wrap,
        html.is-embedded #mainNav {
            display: none !important;
        }

        body.is-embedded .content-body,
        html.is-embedded .content-body {
            margin-top: 0 !important;
            padding: 24px 20px 40px !important;
            max-width: 100% !important;
        }

        body.is-embedded {
            background: transparent !important;
            background-color: transparent !important;
            min-height: auto !important;
            scrollbar-width: thin;
            scrollbar-color: rgba(255, 255, 255, 0.2) transparent;
        }

        html.is-embedded::-webkit-scrollbar,
        body.is-embedded::-webkit-scrollbar {
            width: 7px;
            height: 7px;
        }

        html.is-embedded::-webkit-scrollbar-track,
        body.is-embedded::-webkit-scrollbar-track {
            background: transparent;
        }

        html.is-embedded::-webkit-scrollbar-thumb,
        body.is-embedded::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.18);
            border-radius: 4px;
        }

        html.is-embedded::-webkit-scrollbar-thumb:hover,
        body.is-embedded::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.35);
        }

        /* Navigation - Matching Homepage Navbar Exactly */
        .nav-wrap {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            width: 100%;
            z-index: 100001;
            background: rgba(6, 10, 19, 0.96) !important;
            backdrop-filter: blur(20px) !important;
            -webkit-backdrop-filter: blur(20px) !important;
            border-bottom: 1px solid var(--border-color) !important;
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

        .nav-menu-links-premium {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-menu-links-premium a {
            font-size: 14px;
            font-weight: 500;
            color: var(--text-secondary);
            padding: 8px 16px;
            border-radius: 8px;
            transition: all 0.3s ease;
            text-decoration: none !important;
        }

        .nav-menu-links-premium a:hover {
            color: var(--text-primary);
            background: rgba(255, 255, 255, 0.05);
        }

        /* Dropdown navbar styles for homepage & portal */
        .nav-link-dropdown {
            position: relative;
        }

        .nav-link-btn {
            font-size: 14px;
            font-weight: 500;
            color: var(--text-secondary);
            padding: 8px 16px;
            border-radius: 8px;
            background: transparent;
            border: 1px solid transparent;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 6px;
            outline: none;
            text-decoration: none !important;
        }

        .nav-link-btn:hover {
            color: var(--text-primary);
            background: rgba(255, 255, 255, 0.05) !important;
        }

        /* Active Navigation Menu Item (Matches Constitution master standard) */
        .nav-link-btn.active,
        .nav-link-dropdown.active > .nav-link-btn {
            color: #ffffff !important;
            background: rgba(59, 130, 246, 0.15) !important;
            border: 1px solid rgba(59, 130, 246, 0.3) !important;
            font-weight: 600 !important;
            box-shadow: 0 0 12px rgba(59, 130, 246, 0.2) !important;
        }

        .nav-link-btn.active:hover,
        .nav-link-dropdown.active > .nav-link-btn:hover {
            background: rgba(59, 130, 246, 0.22) !important;
            border-color: rgba(59, 130, 246, 0.45) !important;
            color: #ffffff !important;
        }

        .nav-link-btn.active i,
        .nav-link-dropdown.active > .nav-link-btn i {
            color: var(--accent-light, #60a5fa) !important;
        }

        .nav-dropdown-menu a.active {
            color: var(--accent-light, #60a5fa) !important;
            background: rgba(59, 130, 246, 0.12) !important;
            font-weight: 600 !important;
        }

        .nav-dropdown-menu {
            position: absolute;
            top: calc(100% + 8px);
            left: 50%;
            transform: translateX(-50%) translateY(-10px);
            min-width: 220px;
            background: rgba(17, 24, 39, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 8px;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 100;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
        }

        .nav-link-dropdown:hover .nav-dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateX(-50%) translateY(0);
        }

        .nav-dropdown-menu a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px !important;
            border-radius: 8px;
            font-size: 14px;
            color: var(--text-secondary) !important;
            transition: all 0.2s ease;
            text-align: left;
            text-decoration: none !important;
            width: 100%;
            background: transparent !important;
        }

        .nav-dropdown-menu a:hover {
            color: var(--text-primary) !important;
            background: rgba(255, 255, 255, 0.06) !important;
        }

        .nav-auth {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn-login {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-primary);
            padding: 9px 22px;
            border-radius: 10px;
            border: 1px solid var(--border-hover);
            background: transparent;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none !important;
            display: inline-flex;
            align-items: center;
        }

        .btn-login:hover {
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(255, 255, 255, 0.2);
            transform: translateY(-1px);
            color: #fff;
        }

        .btn-signup {
            font-size: 14px !important;
            font-weight: 600 !important;
            color: #fff !important;
            padding: 9px 22px !important;
            border-radius: 10px !important;
            border: none !important;
            background: var(--accent-gradient, linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%)) !important;
            cursor: pointer !important;
            transition: all 0.3s ease !important;
            box-shadow: 0 4px 15px var(--accent-glow, rgba(59, 130, 246, 0.3)) !important;
            text-decoration: none !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
        }

        .btn-signup:hover {
            transform: translateY(-2px) !important;
            box-shadow: 0 8px 25px var(--accent-glow, rgba(59, 130, 246, 0.45)) !important;
            color: #fff !important;
        }

        .mobile-nav-right {
            display: none;
        }
        .nav-mobile-toggle {
            background: none;
            border: none;
            color: #fff;
            font-size: 20px;
            cursor: pointer;
        }

        /* Mobile drawer */
        .mobile-nav-panel {
            position: fixed;
            inset: 0;
            z-index: 200000;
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

        .content-body {
            flex: 1;
            margin-top: 76px;
            padding: 40px 24px;
            max-width: 1320px;
            width: 100%;
            margin-left: auto;
            margin-right: auto;
        }

        @media (max-width: 991px) {
            .nav-menu-links-premium, .nav-auth {
                display: none;
            }
            .mobile-nav-right {
                display: flex;
                align-items: center;
                gap: 12px;
            }
        }
    </style>
    @include('partials._nav_subdropdown_styles')
    @stack('styles')
</head>
<body>
    <!-- Navbar -->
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
                        <span class="nav-guest-label" aria-label="Guest User" style="display: inline-flex; align-items: center; gap: 6px; font-size: 13.5px; font-weight: 600; color: inherit; opacity: 0.85; padding: 0 8px; cursor: default; user-select: none; pointer-events: none; white-space: nowrap;">
                            <i class="fa-solid fa-user-secret"></i> Guest User
                        </span>
                    @else
                        <a href="/get-started" class="btn-signup">Sign Up</a>
                    @endif
                @else
                    @if(auth()->user()->isAdmin())
                        <a href="/admin" class="btn-login"><i class="fa-solid fa-gauge-high mr-1"></i> Admin Portal</a>
                    @else
                        <a href="/home" class="btn-login"><i class="fa-solid fa-house mr-1"></i> Dashboard</a>
                    @endif
                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="btn-login" style="color: #f43f5e;">
                        <i class="fa-solid fa-power-off mr-1"></i> Sign Out
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
                @endguest
            </div>

            <div class="mobile-nav-right">
                <button class="nav-mobile-toggle" onclick="document.getElementById('mobileNav').classList.add('open')">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>
        </div>
    </nav>

    <!-- Mobile Nav Drawer (Executive Dark-Navy Sheet) -->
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
                    <input type="hidden" name="source" value="{{ request()->is('blog*') ? 'blog_mobile_drawer' : 'interior_mobile_drawer' }}">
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
            z-index: 200000 !important;
        }

        #mobileNav.mobile-nav-panel.open {
            opacity: 1 !important;
            visibility: visible !important;
            pointer-events: auto !important;
            transform: translateX(0) !important;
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
            text-decoration: none !important;
        }

        #mobileNav .mobile-drawer-header .nav-logo-text {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif !important;
            font-size: 18px !important;
            font-weight: 800 !important;
            color: #ffffff !important;
            -webkit-text-fill-color: #ffffff !important;
            background: none !important;
            letter-spacing: -0.02em !important;
            line-height: 1 !important;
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
            cursor: pointer !important;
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
            text-decoration: none !important;
            box-shadow: none !important;
            transition: background-color 0.18s ease, border-color 0.18s ease !important;
        }

        #mobileNav .mobile-drawer-link-left {
            display: inline-flex !important;
            align-items: center !important;
            gap: 11px !important;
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
            text-decoration: none !important;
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
            text-decoration: none !important;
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
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 8px !important;
            border-radius: 10px !important;
            text-decoration: none !important;
            text-align: center !important;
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

    <!-- Main Content -->
    <main class="content-body">
        @yield('content')
    </main>

    @include('partials._login_modal')
    @include('partials._advertise_modal')

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        if (window.self !== window.top || window.location.search.indexOf('embedded=1') !== -1) {
            document.documentElement.classList.add('is-embedded');
            if (document.body) document.body.classList.add('is-embedded');

            // Automatically preserve embedded=1 on internal links within iframe
            document.querySelectorAll('a[href^="/chatroom"], a[href^="/marketplace"], a[href^="/jobs"]').forEach(function(link) {
                var href = link.getAttribute('href');
                if (href && href.indexOf('embedded=1') === -1 && href !== '#' && !href.startsWith('javascript:')) {
                    var sep = href.indexOf('?') !== -1 ? '&' : '?';
                    link.setAttribute('href', href + sep + 'embedded=1');
                }
            });

            // Automatically preserve embedded=1 in forms
            document.querySelectorAll('form[action*="/chatroom"], form[action*="/marketplace"], form[action*="/jobs"]').forEach(function(form) {
                if (!form.querySelector('input[name="embedded"]')) {
                    var input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'embedded';
                    input.value = '1';
                    form.appendChild(input);
                }
            });
        }
    </script>
    @auth
    <script>
        // If an authenticated user directly opens or reloads chatroom/marketplace/jobs outside the dashboard,
        // seamlessly frame it inside the user's dashboard view
        if (window.self === window.top && window.location.search.indexOf('embedded=1') === -1) {
            window.location.replace('/home?view=' + encodeURIComponent(window.location.pathname + window.location.search));
        }
    </script>
    @endauth
    @stack('scripts')
</body>
</html>
