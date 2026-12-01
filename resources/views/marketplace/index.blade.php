@extends('layouts.forum_portal')

@section('title', 'Legal Marketplace - Legals Forum')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
<style>
    /* ============================================
       NEW SOLID-COLOR LEGALS FORUM UI (MARKETPLACE)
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

    /* ====== EXECUTIVE DARK-INK BANNER ====== */
    .market-banner {
        position: relative;
        background-color: #161925;
        background-size: cover;
        background-position: center;
        color: #ffffff;
        padding: 52px 24px 56px;
        border-bottom: 1px solid #2a3044;
    }

    .market-banner::before {
        content: '';
        position: absolute;
        inset: 0;
        background: rgba(22, 25, 37, 0.80);
        pointer-events: none;
    }

    .market-banner-inner {
        position: relative;
        z-index: 2;
        max-width: 1120px;
        margin: 0 auto;
        text-align: center;
    }

    .market-banner-title {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: clamp(30px, 4vw, 44px);
        font-weight: 800;
        color: #ffffff;
        margin-bottom: 12px;
        letter-spacing: -0.025em;
        line-height: 1.15;
    }

    .market-banner-accent {
        color: #34d399;
    }

    .market-banner-desc {
        color: #b4bcd0;
        font-size: 15.5px;
        max-width: 700px;
        margin: 0 auto;
        line-height: 1.65;
    }

    /* ====== MAIN LIGHT CONTENT AREA ====== */
    .market-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px 24px 72px;
    }

    .market-section-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 24px;
    }

    .market-section-heading {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
        letter-spacing: -0.02em;
    }

    .market-dev-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 5px 12px;
        border-radius: 6px;
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #047857;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .market-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 20px;
        margin-bottom: 40px;
    }

    .market-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-top: 3px solid var(--m-accent, #0f766e);
        border-radius: 14px;
        padding: 24px 20px;
        display: flex;
        flex-direction: column;
        text-align: left;
        transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .market-card:hover {
        transform: translateY(-4px);
        border-color: var(--m-accent, #0f766e);
        box-shadow: 0 14px 30px rgba(15, 23, 42, 0.08);
    }

    .market-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 18px;
    }

    .market-icon-wrap {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }

    .market-card-num {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: 12px;
        font-weight: 800;
        color: #94a3b8;
        letter-spacing: 0.04em;
    }

    .market-card h3 {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: 16.5px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 8px 0;
        line-height: 1.35;
        letter-spacing: -0.015em;
    }

    .market-card p {
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
        margin: 0;
    }

    .market-bottom-bar {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
    }

    .market-tagline {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-size: 14px;
        font-weight: 600;
        color: #334155;
    }

    .market-tagline-icon {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        background: #e6f4f1;
        color: #0f766e;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
    }

    .market-home-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #161925;
        color: #ffffff !important;
        padding: 11px 20px;
        border-radius: 9px;
        font-weight: 700;
        font-size: 13.5px;
        text-decoration: none !important;
        transition: background-color 0.15s ease;
    }

    .market-home-btn:hover {
        background: #0f766e;
    }

    @media (max-width: 1024px) {
        .market-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 640px) {
        .market-banner {
            padding: 36px 16px 40px;
        }
        .market-container {
            padding: 28px 16px 56px;
        }
        .market-grid {
            grid-template-columns: 1fr;
            gap: 14px;
        }
        .market-bottom-bar {
            flex-direction: column;
            align-items: stretch;
            text-align: center;
        }
        .market-tagline {
            justify-content: center;
        }
        .market-home-btn {
            justify-content: center;
        }
    }
    /* ====== COMPACT EMBEDDED DASHBOARD LAYOUT (/home?view=/marketplace) ====== */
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

    body.is-embedded .market-banner {
        margin: 20px 24px 0 !important;
        padding: 22px 28px !important;
        border-radius: 16px !important;
        overflow: hidden !important;
        border: 1px solid #23283b !important;
        border-top: 3px solid #0f766e !important;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08) !important;
    }

    body.is-embedded .market-banner-inner {
        text-align: left !important;
        max-width: 100% !important;
    }

    body.is-embedded .market-banner-title {
        font-size: 24px !important;
        margin-bottom: 6px !important;
    }

    body.is-embedded .market-banner-desc {
        font-size: 13.5px !important;
        margin: 0 !important;
        max-width: 680px !important;
        line-height: 1.5 !important;
    }

    body.is-embedded .market-container {
        max-width: 100% !important;
        padding: 18px 24px 36px !important;
    }

    body.is-embedded .market-section-meta {
        margin-bottom: 14px !important;
    }

    body.is-embedded .market-section-heading {
        font-size: 17px !important;
    }

    body.is-embedded .market-grid {
        gap: 14px !important;
        margin-bottom: 24px !important;
    }

    body.is-embedded .market-card {
        padding: 18px 16px 16px !important;
    }

    body.is-embedded .market-card-top {
        margin-bottom: 12px !important;
    }

    @media (max-width: 768px) {
        body.is-embedded .market-banner {
            margin: 14px 14px 0 !important;
            padding: 18px 18px !important;
        }
        body.is-embedded .market-container {
            padding: 14px 14px 28px !important;
        }
    }

    /* Dark Theme Sync when Embedded inside Dashboard */
    html[data-theme="dark"],
    html[data-theme="dark"] body.is-embedded {
        background: #0b0f1a !important;
        color: #f8fafc !important;
    }
    html[data-theme="dark"] body.is-embedded .market-section-heading,
    html[data-theme="dark"] body.is-embedded .market-card,
    html[data-theme="dark"] body.is-embedded .market-card h3 {
        color: #f8fafc !important;
    }
    html[data-theme="dark"] body.is-embedded .market-card,
    html[data-theme="dark"] body.is-embedded .market-bottom-bar {
        background: #131926 !important;
        border-color: #232b3e !important;
    }
    html[data-theme="dark"] body.is-embedded .market-card p,
    html[data-theme="dark"] body.is-embedded .market-tagline {
        color: #94a3b8 !important;
    }
</style>
@endpush

@section('content')
@php
    $heroSlides = \App\Http\Controllers\Admin\HomepageSettingController::getHeroSlides();
    $marketBannerImg = !empty($heroSlides[2]['image'])
        ? asset($heroSlides[2]['image'])
        : (!empty($heroSlides[0]['image']) ? asset($heroSlides[0]['image']) : asset('images/hero/hero-chambers.jpg'));
@endphp

<!-- Executive Marketplace Banner -->
<section class="market-banner" style="background-image: url('{{ $marketBannerImg }}');">
    <div class="market-banner-inner">
        <h1 class="market-banner-title">
            Legals Forum <span class="market-banner-accent">Marketplace</span>
        </h1>
        <p class="market-banner-desc">
            A specialized digital and physical marketplace built for Ghana's legal fraternity. Buy, sell, and access verified precedents, legal literature, academic materials, and courtroom essentials.
        </p>
    </div>
</section>

<!-- Main Marketplace Categories -->
<div class="market-container">
    <div class="market-section-meta">
        <h2 class="market-section-heading">Legal Ecommerce Categories</h2>
        <span class="market-dev-pill">
            <i class="fa-solid fa-store"></i> In Development
        </span>
    </div>

    <div class="market-grid">
        <!-- 01 -->
        <div class="market-card" style="--m-accent: #2563eb;">
            <div class="market-card-top">
                <span class="market-icon-wrap" style="background: #dbeafe; color: #1d4ed8;">
                    <i class="fa-solid fa-file-contract"></i>
                </span>
                <span class="market-card-num">01</span>
            </div>
            <h3>Precedent &amp; Contract Templates</h3>
            <p>Vetted legal agreements, conveyancing drafts, commercial contracts, and litigation pleadings.</p>
        </div>

        <!-- 02 -->
        <div class="market-card" style="--m-accent: #0d645d;">
            <div class="market-card-top">
                <span class="market-icon-wrap" style="background: #ecfdf5; color: #065f46;">
                    <i class="fa-solid fa-book-bookmark"></i>
                </span>
                <span class="market-card-num">02</span>
            </div>
            <h3>Law Books &amp; Literature</h3>
            <p>Ghana Law Reports, legal treaties, constitutional treatises, and student study companions.</p>
        </div>

        <!-- 03 -->
        <div class="market-card" style="--m-accent: #7c3aed;">
            <div class="market-card-top">
                <span class="market-icon-wrap" style="background: #f3e8ff; color: #7e22ce;">
                    <i class="fa-solid fa-graduation-cap"></i>
                </span>
                <span class="market-card-num">03</span>
            </div>
            <h3>Student &amp; Academic Materials</h3>
            <p>Bar exam study summaries, lecture notes, moot court aids, and past examination papers.</p>
        </div>

        <!-- 04 -->
        <div class="market-card" style="--m-accent: #0f766e;">
            <div class="market-card-top">
                <span class="market-icon-wrap" style="background: #dcfce7; color: #15803d;">
                    <i class="fa-solid fa-scale-balanced"></i>
                </span>
                <span class="market-card-num">04</span>
            </div>
            <h3>Court Regalia &amp; Tools</h3>
            <p>Barrister gowns, collarettes, court bibs, legal seals, and legal office productivity tools.</p>
        </div>
    </div>

    <div class="market-bottom-bar">
        <div class="market-tagline">
            <span class="market-tagline-icon"><i class="fa-solid fa-store"></i></span>
            <span>Verified legal templates, books, academic guides &amp; court essentials</span>
        </div>
        <a href="/" class="market-home-btn">
            <i class="fa-solid fa-house"></i> Return to Homepage
        </a>
    </div>
</div>
@endsection
