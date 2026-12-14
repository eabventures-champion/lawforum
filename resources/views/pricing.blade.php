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
            --text-dark: #0f172a;
            --text-body: #475569;
            --text-muted: #64748b;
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
            background-color: var(--surface-muted);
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

        /* ====== TOP WHITE NAVBAR (FIXED) ====== */
        .top-bar {
            background: var(--surface-white);
            border-bottom: 1px solid var(--border-light);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            width: 100%;
            z-index: 1000;
        }

        .top-bar-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 13px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            flex-shrink: 0;
        }

        .brand-text {
            font-family: var(--font-display);
            font-size: 18px;
            font-weight: 800;
            color: var(--text-dark);
            letter-spacing: -0.02em;
        }

        .top-bar-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .btn-nav-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 13px;
            border-radius: 8px;
            font-size: 13.5px;
            font-weight: 600;
            color: var(--text-body);
            transition: background-color 0.15s ease, color 0.15s ease;
            white-space: nowrap;
        }

        .btn-nav-link:hover {
            background: var(--surface-subtle);
            color: var(--text-dark);
        }

        .btn-nav-link.is-active {
            background: #f0fdfa;
            color: var(--brand-primary);
            font-weight: 700;
        }

        .btn-outline {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 15px;
            border-radius: 8px;
            border: 1px solid var(--border-light);
            background: var(--surface-white);
            color: var(--text-dark);
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease;
            white-space: nowrap;
        }

        .btn-outline:hover {
            background: var(--surface-muted);
            border-color: var(--border-light-hover);
        }

        .btn-solid-ink {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 16px;
            border-radius: 8px;
            border: 1px solid var(--ink-900);
            background: var(--ink-900);
            color: #ffffff;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease;
            white-space: nowrap;
        }

        .btn-solid-ink:hover {
            background: var(--brand-primary);
            border-color: var(--brand-primary);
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

        .pricing-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 5px 14px;
            border-radius: 999px;
            background: #142c2a;
            border: 1px solid #1d4542;
            color: #34d399;
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 14px;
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
            margin: 0 auto 20px;
            line-height: 1.6;
        }

        .pricing-pay-chips {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .pricing-pay-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.14);
            color: #e2e8f0;
            font-size: 12px;
            font-weight: 600;
        }

        .pricing-pay-chip i {
            color: #34d399;
            font-size: 11.5px;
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
            align-items: stretch;
            margin-bottom: 36px;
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
            padding: 5px;
            background: var(--surface-subtle);
            border: 1px solid var(--border-light);
            border-radius: 10px;
            margin-bottom: 18px;
        }

        .tier-tab-btn {
            flex: 1 1 auto;
            border: none;
            background: transparent;
            color: var(--text-body);
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            padding: 6px 9px;
            border-radius: 7px;
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease, box-shadow 0.15s ease;
            white-space: nowrap;
        }

        .tier-tab-btn:hover {
            color: var(--text-dark);
            background: rgba(255, 255, 255, 0.7);
        }

        .tier-tab-btn.is-active {
            background: var(--surface-white);
            color: var(--text-dark);
            font-weight: 700;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.08);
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

        .plan-meta-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 10px;
        }

        .plan-name-wrap {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            flex-wrap: wrap;
        }

        .plan-tier-name {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-dark);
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
        }

        .plan-price-block {
            display: flex;
            align-items: baseline;
            gap: 6px;
            flex-wrap: wrap;
            padding-bottom: 14px;
            margin-bottom: 14px;
            border-bottom: 1px solid var(--surface-subtle);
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
            flex: 1;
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
            margin-top: auto;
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

        @media (max-width: 992px) {
            .pricing-cards-grid {
                grid-template-columns: 1fr;
                max-width: 540px;
                margin-left: auto;
                margin-right: auto;
                gap: 20px;
            }
        }

        @media (max-width: 768px) {
            .top-bar-inner {
                padding: 11px 16px;
            }
            .btn-nav-link {
                display: none;
            }
            .pricing-banner {
                padding: 36px 18px 42px;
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
        }
    </style>
</head>
<body>
    <!-- Fixed Solid White Header -->
    <header class="top-bar">
        <div class="top-bar-inner">
            <a href="/" class="brand">
                @include('partials._header_brand_mark')
                <span class="brand-text">Legals Forum</span>
            </a>
            <div class="top-bar-actions">
                <a href="{{ route('pricing') }}" class="btn-nav-link is-active">Pricing</a>
                <a href="/#section-why" class="btn-nav-link">Why Choose Us</a>
                @guest
                    @if(request()->cookie('guest_access'))
                        <button type="button" onclick="openLoginModal()" class="btn-outline">
                            <i class="fa-solid fa-user-secret" style="font-size: 12px;"></i>
                            <span>Guest User</span>
                        </button>
                    @else
                        <button type="button" onclick="openLoginModal()" class="btn-outline">Login</button>
                        <a href="{{ (function_exists('is_researcher_event_mode') && is_researcher_event_mode()) ? route('register', ['role' => 'researcher']) : '/get-started' }}" class="btn-solid-ink">
                            Sign Up <i class="fa-solid fa-arrow-right" style="font-size: 11px;"></i>
                        </a>
                    @endif
                @else
                    <a href="{{ auth()->user()->isAdmin() ? '/admin' : '/home' }}" class="btn-outline">
                        <i class="fa-solid fa-house" style="font-size: 12px;"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="/subscription" class="btn-solid-ink">
                        My Subscription <i class="fa-solid fa-arrow-right" style="font-size: 11px;"></i>
                    </a>
                @endguest
            </div>
        </div>
    </header>

    <!-- Executive Dark-Ink Banner -->
    <section class="pricing-banner" style="background-image: url('{{ $bannerImg }}');">
        <div class="pricing-banner-inner">
            <div class="pricing-eyebrow">
                <i class="fa-solid fa-tags"></i> Transparent Plans
            </div>
            <h1>Pricing Built for Every Legal Path</h1>
            <p>Compare subscription pricing for Students, Researchers, and Practicing Lawyers — instant access to Ghana's constitutions, legislation, and court judgments.</p>
            <div class="pricing-pay-chips">
                <span class="pricing-pay-chip"><i class="fa-solid fa-shield-halved"></i> SSL Secured</span>
                <span class="pricing-pay-chip"><i class="fa-solid fa-mobile-screen"></i> MTN MoMo &amp; Telecel</span>
                <span class="pricing-pay-chip"><i class="fa-regular fa-credit-card"></i> Visa / Mastercard</span>
            </div>
        </div>
    </section>

    <!-- Main 3-Card Pricing Grid -->
    <main class="main-wrap">
        <div class="pricing-cards-grid">
            @foreach($roleCards as $card)
                @php
                    $plans = $card['plans'];
                    $defaultPlanId = $card['default_plan_id'];
                @endphp
                <article class="role-pricing-card accent-{{ $card['accent'] }}" data-role-card="{{ $card['key'] }}">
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

                    <div class="role-perks-strip">
                        @foreach($card['role_perks'] as $perk)
                            <span class="role-perk-chip"><i class="fa-solid fa-check"></i> {{ $perk }}</span>
                        @endforeach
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
                                <div class="plan-meta-row">
                                    <div class="plan-name-wrap">
                                        <span class="plan-tier-name">{{ $plan->type }} Plan</span>
                                        @if($badgeText)
                                            <span class="plan-badge-tag">
                                                <i class="fa-solid fa-star" style="font-size: 9px;"></i> {{ $badgeText }}
                                            </span>
                                        @endif
                                    </div>
                                    <span class="plan-seat-pill">
                                        <i class="fa-solid {{ (int)($plan->max_users ?: 1) === 1 ? 'fa-user' : 'fa-users' }}" style="font-size: 10px;"></i>
                                        {{ $plan->display_seats }}
                                    </span>
                                </div>

                                <div class="plan-price-block">
                                    <span class="plan-currency">{{ $currency }}</span>
                                    <span class="plan-amount">{{ $formattedPrice }}</span>
                                    <span class="plan-duration">/ {{ $plan->display_duration }}</span>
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
                Already have a Legals Forum account?
                <a href="javascript:void(0)" onclick="openLoginModal()">Sign In</a>
                &nbsp;&middot;&nbsp;
                <a href="/">Back to Home</a>
            @else
                Ready to manage or upgrade your active plan?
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
        })();
    </script>

    @include('partials._premium_guest_gate')
</body>
</html>
