@extends('layouts.forum_portal')

@section('title', 'Legal Job Vacancy Categories - Legals Forum')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
<style>
    /* ============================================
       NEW SOLID-COLOR LEGALS FORUM UI (JOBS PAGE)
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

    /* Mobile Drawer Light Override */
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

    /* ====== EXECUTIVE DARK-INK JOBS BANNER ====== */
    .jobs-banner {
        position: relative;
        background-color: #161925;
        background-size: cover;
        background-position: center;
        color: #ffffff;
        padding: 52px 24px 56px;
        border-bottom: 1px solid #2a3044;
    }

    .jobs-banner::before {
        content: '';
        position: absolute;
        inset: 0;
        background: rgba(22, 25, 37, 0.80);
        pointer-events: none;
    }

    .jobs-banner-inner {
        position: relative;
        z-index: 2;
        max-width: 1120px;
        margin: 0 auto;
        text-align: center;
    }

    .jobs-banner-title {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: clamp(30px, 4vw, 44px);
        font-weight: 800;
        color: #ffffff;
        margin-bottom: 12px;
        letter-spacing: -0.025em;
        line-height: 1.15;
    }

    .jobs-banner-accent {
        color: #34d399;
    }

    .jobs-banner-desc {
        color: #b4bcd0;
        font-size: 15.5px;
        max-width: 720px;
        margin: 0 auto;
        line-height: 1.65;
    }

    .jobs-admin-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 20px;
        background: #10b981;
        color: #ffffff !important;
        border: 1px solid #10b981;
        padding: 10px 18px;
        border-radius: 9px;
        font-size: 13.5px;
        font-weight: 700;
        text-decoration: none !important;
        transition: background-color 0.15s ease;
    }

    .jobs-admin-btn:hover {
        background: #059669;
        border-color: #059669;
    }

    /* ====== MAIN LIGHT CONTENT AREA ====== */
    .jobs-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px 24px 72px;
    }

    .jobs-section-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 24px;
    }

    .jobs-section-heading {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
        letter-spacing: -0.02em;
    }

    .jobs-dev-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 5px 12px;
        border-radius: 6px;
        background: #f0fdfa;
        border: 1px solid #a7f3d0;
        color: #065f46;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .jobs-categories-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 40px;
    }

    .job-category-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-top: 3px solid var(--job-accent, #0f766e);
        border-radius: 14px;
        padding: 22px 20px 20px;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        text-align: left;
        position: relative;
        transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        text-decoration: none !important;
        color: #0f172a;
    }

    a.job-category-card:hover {
        transform: translateY(-4px);
        border-color: var(--job-accent, #0f766e);
        box-shadow: 0 14px 30px rgba(15, 23, 42, 0.08);
    }

    .job-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        margin-bottom: 16px;
    }

    .job-icon-wrap {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }

    .job-card-num {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: 12px;
        font-weight: 800;
        color: #94a3b8;
        letter-spacing: 0.04em;
    }

    .job-card-title {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 8px 0;
        line-height: 1.35;
        letter-spacing: -0.015em;
    }

    .job-card-desc {
        color: #475569;
        font-size: 13px;
        line-height: 1.55;
        margin: 0;
        flex: 1;
    }

    .job-card-footer {
        width: 100%;
        margin-top: 16px;
        padding-top: 12px;
        border-top: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 12.5px;
        font-weight: 700;
        color: #0f766e;
    }

    .job-card-footer i {
        font-size: 11px;
        transition: transform 0.2s ease;
    }

    a.job-category-card:hover .job-card-footer i {
        transform: translateX(3px);
    }

    .jobs-empty-card {
        grid-column: 1 / -1;
        padding: 52px 24px;
        text-align: center;
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
    }

    .jobs-bottom-bar {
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

    .jobs-tagline {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-size: 14px;
        font-weight: 600;
        color: #334155;
    }

    .jobs-tagline-icon {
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

    .jobs-home-btn {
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

    .jobs-home-btn:hover {
        background: #0f766e;
    }

    @media (max-width: 1060px) {
        .jobs-categories-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media (max-width: 768px) {
        .jobs-banner {
            padding: 36px 16px 40px;
        }
        .jobs-container {
            padding: 28px 16px 56px;
        }
        .jobs-categories-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
        }
        .job-category-card {
            padding: 18px 16px;
        }
        .jobs-bottom-bar {
            flex-direction: column;
            align-items: stretch;
            text-align: center;
        }
        .jobs-tagline {
            justify-content: center;
        }
        .jobs-home-btn {
            justify-content: center;
        }
    }

    /* ====== COMPACT EMBEDDED DASHBOARD LAYOUT (/home?view=/jobs) ====== */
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

    body.is-embedded .jobs-banner {
        margin: 20px 24px 0 !important;
        padding: 22px 28px !important;
        border-radius: 16px !important;
        overflow: hidden !important;
        border: 1px solid #23283b !important;
        border-top: 3px solid #0f766e !important;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08) !important;
    }

    body.is-embedded .jobs-banner-inner {
        text-align: left !important;
        max-width: 100% !important;
    }

    body.is-embedded .jobs-banner-title {
        font-size: 24px !important;
        margin-bottom: 6px !important;
    }

    body.is-embedded .jobs-banner-desc {
        font-size: 13.5px !important;
        margin: 0 !important;
        max-width: 680px !important;
        line-height: 1.5 !important;
    }

    body.is-embedded .jobs-container {
        max-width: 100% !important;
        padding: 18px 24px 36px !important;
    }

    body.is-embedded .jobs-section-meta {
        margin-bottom: 14px !important;
    }

    body.is-embedded .jobs-section-heading {
        font-size: 17px !important;
    }

    body.is-embedded .jobs-categories-grid {
        gap: 14px !important;
        margin-bottom: 24px !important;
    }

    body.is-embedded .job-category-card {
        padding: 18px 16px 16px !important;
    }

    body.is-embedded .job-card-top {
        margin-bottom: 12px !important;
    }

    @media (max-width: 768px) {
        body.is-embedded .jobs-banner {
            margin: 14px 14px 0 !important;
            padding: 18px 18px !important;
        }
        body.is-embedded .jobs-container {
            padding: 14px 14px 28px !important;
        }
    }

    /* Dark Theme Sync when Embedded inside Dashboard */
    html[data-theme="dark"],
    html[data-theme="dark"] body.is-embedded {
        background: #0b0f1a !important;
        color: #f8fafc !important;
    }
    html[data-theme="dark"] body.is-embedded .jobs-section-heading,
    html[data-theme="dark"] body.is-embedded .job-category-card,
    html[data-theme="dark"] body.is-embedded .job-category-card h3 {
        color: #f8fafc !important;
    }
    html[data-theme="dark"] body.is-embedded .job-category-card,
    html[data-theme="dark"] body.is-embedded .jobs-bottom-bar {
        background: #131926 !important;
        border-color: #232b3e !important;
    }
    html[data-theme="dark"] body.is-embedded .job-category-card p,
    html[data-theme="dark"] body.is-embedded .jobs-tagline {
        color: #94a3b8 !important;
    }

    @media (max-width: 480px) {
        .jobs-categories-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
@php
    $heroSlides = \App\Http\Controllers\Admin\HomepageSettingController::getHeroSlides();
    $jobsBannerImg = !empty($heroSlides[1]['image'])
        ? asset($heroSlides[1]['image'])
        : (!empty($heroSlides[0]['image']) ? asset($heroSlides[0]['image']) : asset('images/hero/hero-courtroom.jpg'));

    $palette = [
        ['accent' => '#0f766e', 'bg' => '#e6f4f1', 'color' => '#0f766e'],
        ['accent' => '#0d645d', 'bg' => '#ecfdf5', 'color' => '#065f46'],
        ['accent' => '#2563eb', 'bg' => '#dbeafe', 'color' => '#1d4ed8'],
        ['accent' => '#7c3aed', 'bg' => '#f3e8ff', 'color' => '#7e22ce'],
        ['accent' => '#e11d48', 'bg' => '#ffe4e6', 'color' => '#be123c'],
        ['accent' => '#161925', 'bg' => '#f1f5f9', 'color' => '#334155'],
    ];
@endphp

<!-- Executive Jobs Banner -->
<section class="jobs-banner" style="background-image: url('{{ $jobsBannerImg }}');">
    <div class="jobs-banner-inner">
        <h1 class="jobs-banner-title">
            Legals Forum <span class="jobs-banner-accent">Jobs Board</span>
        </h1>
        <p class="jobs-banner-desc">
            Explore opportunities across the legal sector &bull; Designed for students, firms, and job seekers. Connecting Ghana's premier law firms, corporate legal departments, and judicial institutions with top legal talent.
        </p>

        @if(auth()->check() && auth()->user()->isAdmin())
            <div>
                <a href="{{ route('admin.job-category-cards.index') }}" class="jobs-admin-btn">
                    <i class="fa-solid fa-gear"></i> Manage Job Cards in Admin
                </a>
            </div>
        @endif
    </div>
</section>

<!-- Main Jobs Categories Grid -->
<div class="jobs-container">
    <div class="jobs-section-meta">
        <h2 class="jobs-section-heading">Legal Job Vacancy Categories</h2>
        <span class="jobs-dev-pill">
            <i class="fa-solid fa-briefcase"></i> In Development
        </span>
    </div>

    <div class="jobs-categories-grid">
        @forelse($cards as $idx => $card)
            @php
                $swatch = $palette[$idx % count($palette)];
                $numLabel = str_pad($idx + 1, 2, '0', STR_PAD_LEFT);
            @endphp

            @if($card->link_url)
                <a href="{{ $card->link_url }}" class="job-category-card" style="--job-accent: {{ $swatch['accent'] }};">
            @else
                <div class="job-category-card" style="--job-accent: {{ $swatch['accent'] }};">
            @endif
                <div class="job-card-top">
                    <span class="job-icon-wrap" style="background: {{ $swatch['bg'] }}; color: {{ $swatch['color'] }};">
                        <i class="{{ $card->icon ?: 'fa-solid fa-briefcase' }}"></i>
                    </span>
                    <span class="job-card-num">{{ $numLabel }}</span>
                </div>

                <h3 class="job-card-title">{{ $card->title }}</h3>

                @if($card->description)
                    <p class="job-card-desc">{{ $card->description }}</p>
                @endif

                @if($card->link_url)
                    <div class="job-card-footer">
                        <span>View Category</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </div>
                @endif
            @if($card->link_url)
                </a>
            @else
                </div>
            @endif
        @empty
            <div class="jobs-empty-card">
                <div style="width: 54px; height: 54px; border-radius: 12px; background: #ecfdf5; color: #065f46; display: inline-flex; align-items: center; justify-content: center; font-size: 22px; margin-bottom: 14px;">
                    <i class="fa-solid fa-briefcase"></i>
                </div>
                <div style="font-size: 18px; font-weight: 800; color: #0f172a; margin-bottom: 6px;">No Job Categories Found</div>
                <p style="margin: 0; font-size: 14px; color: #64748b;">The job vacancy categories are currently being updated. Please check back shortly!</p>
            </div>
        @endforelse
    </div>

    <div class="jobs-bottom-bar">
        <div class="jobs-tagline">
            <span class="jobs-tagline-icon"><i class="fa-solid fa-briefcase"></i></span>
            <span>Stay updated &bull; Apply now &bull; Build your legal career</span>
        </div>
        <a href="/" class="jobs-home-btn">
            <i class="fa-solid fa-house"></i> Return to Homepage
        </a>
    </div>
</div>
@endsection
