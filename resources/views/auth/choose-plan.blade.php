<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Choose Plan | Legals Forum</title>

    <!-- Favicons -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('logo/favicon/apple-touch-icon.png') }}?v=gavel">
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo/favicon/favicon.svg') }}?v=gavel">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('logo/favicon/favicon-32x32.png') }}?v=gavel">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('logo/favicon/favicon-16x16.png') }}?v=gavel">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- FontAwesome 6.5.1 Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --ink-900: #161925;
            --surface-white: #ffffff;
            --surface-muted: #f8fafc;
            --border-light: #e2e8f0;
            --border-mid: #cbd5e1;
            --brand-primary: #0f766e;
            --brand-primary-hover: #0d645d;
            --brand-tint: #f0fdfa;
            --brand-tint-border: #ccfbf1;
            --text-dark: #0f172a;
            --text-body: #334155;
            --text-muted: #64748b;
            --font-sans: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            --font-display: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }

        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            overflow-x: hidden;
            overflow-y: auto;
            background-color: var(--surface-muted);
        }

        body {
            font-family: var(--font-sans);
            background-color: var(--surface-muted);
            color: var(--text-dark);
            min-height: 100vh;
            padding-top: 56px;
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* Solid White Fixed Top Header */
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
            max-width: 1120px;
            margin: 0 auto;
            padding: 10px 24px;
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
            white-space: nowrap;
        }

        .top-bar-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .user-chip {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 13px;
            border-radius: 8px;
            background: var(--surface-muted);
            border: 1px solid var(--border-light);
            color: var(--text-body);
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        .user-chip i {
            color: var(--brand-primary);
            font-size: 12px;
        }

        .btn-outline {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 14px;
            border-radius: 8px;
            border: 1px solid var(--border-light);
            background: var(--surface-white);
            color: var(--text-dark);
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }

        .btn-outline:hover {
            background: var(--brand-tint);
            border-color: var(--brand-primary);
            color: var(--brand-primary);
        }

        /* Main Stage */
        .page-wrapper {
            flex: 1;
            width: 100%;
            max-width: 960px;
            margin: 0 auto;
            padding: 18px 20px 22px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            animation: fadeInPage 0.35s ease;
        }

        @keyframes fadeInPage {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Compact Header Block */
        .brand-section {
            text-align: center;
            margin-bottom: 18px;
            max-width: 620px;
            width: 100%;
        }

        .prestige-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 4px 12px;
            border-radius: 999px;
            background: var(--brand-tint);
            border: 1px solid var(--brand-tint-border);
            color: var(--brand-primary);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .prestige-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--brand-primary);
            flex-shrink: 0;
        }

        .header-title {
            font-family: var(--font-display);
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -0.025em;
            color: var(--text-dark);
            margin-bottom: 4px;
            line-height: 1.25;
        }

        .header-subtitle {
            font-size: 13.5px;
            color: var(--text-muted);
            line-height: 1.45;
        }

        /* Cards Layout */
        .cards-container {
            width: 100%;
            display: flex;
            justify-content: center;
        }

        .event-card-layout {
            max-width: 520px;
            width: 100%;
        }

        .dual-card-layout {
            max-width: 860px;
            width: 100%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            align-items: stretch;
        }

        /* Plan Cards */
        .plan-card {
            background: var(--surface-white);
            border: 1px solid var(--border-light);
            border-radius: 16px;
            padding: 22px 24px 20px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
            display: flex;
            flex-direction: column;
            position: relative;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
        }

        .plan-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 32px rgba(15, 23, 42, 0.08);
        }

        .plan-card.is-featured {
            border-color: var(--border-mid);
            border-top: 3px solid var(--brand-primary);
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.07);
        }

        .plan-card.is-featured:hover {
            border-color: var(--brand-primary);
        }

        /* Event Ribbon */
        .event-ribbon {
            background: var(--brand-tint);
            border: 1px solid var(--brand-tint-border);
            border-radius: 10px;
            padding: 7px 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-bottom: 14px;
            color: var(--brand-primary);
            font-size: 12px;
            font-weight: 700;
        }

        .event-ribbon .ribbon-badge {
            background: var(--brand-primary);
            color: #ffffff;
            font-size: 10px;
            font-weight: 800;
            padding: 2px 7px;
            border-radius: 5px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            flex-shrink: 0;
        }

        /* Card Header */
        .card-hero-head {
            display: flex;
            align-items: center;
            gap: 14px;
            padding-bottom: 14px;
            margin-bottom: 14px;
            border-bottom: 1px solid #f1f5f9;
        }

        .card-icon-emblem {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            flex-shrink: 0;
        }

        .card-icon-emblem.is-demo {
            background: #f1f5f9;
            border: 1px solid var(--border-light);
            color: var(--ink-900);
        }

        .card-icon-emblem.is-featured {
            background: var(--brand-primary);
            border: 1px solid var(--brand-primary);
            color: #ffffff;
        }

        .card-head-text {
            min-width: 0;
            flex: 1;
        }

        .card-title-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 2px;
        }

        .plan-heading-title {
            font-family: var(--font-display);
            font-size: 18px;
            font-weight: 800;
            color: var(--text-dark);
            letter-spacing: -0.02em;
            line-height: 1.25;
        }

        .recommended-badge {
            background: var(--brand-tint);
            border: 1px solid var(--brand-tint-border);
            color: var(--brand-primary);
            font-size: 10px;
            font-weight: 800;
            padding: 2px 8px;
            border-radius: 999px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .plan-heading-subtitle {
            font-size: 13px;
            color: var(--text-muted);
            line-height: 1.4;
        }

        /* Event Perk Callout */
        .event-perk-callout {
            background: var(--surface-muted);
            border: 1px solid var(--border-light);
            border-left: 3px solid var(--brand-primary);
            border-radius: 10px;
            padding: 10px 12px;
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .event-perk-icon-wrap {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background: var(--brand-tint);
            border: 1px solid var(--brand-tint-border);
            color: var(--brand-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            flex-shrink: 0;
        }

        .event-perk-text h4 {
            font-size: 13px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 1px;
        }

        .event-perk-text p {
            font-size: 12px;
            color: var(--text-muted);
            line-height: 1.35;
        }

        /* Features List */
        .features-wrapper {
            margin-bottom: 18px;
            flex-grow: 1;
        }

        .features-title-label {
            font-size: 11px;
            font-weight: 700;
            color: var(--text-muted);
            letter-spacing: 0.06em;
            text-transform: uppercase;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .features-title-label::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #f1f5f9;
        }

        .feature-item-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .feature-item-row {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13.5px;
            color: var(--text-body);
            line-height: 1.4;
        }

        .check-badge {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            flex-shrink: 0;
        }

        .check-badge.is-demo {
            background: #f1f5f9;
            border: 1px solid var(--border-mid);
            color: var(--ink-900);
        }

        .check-badge.is-featured {
            background: var(--brand-tint);
            border: 1px solid var(--brand-tint-border);
            color: var(--brand-primary);
        }

        /* Action Buttons */
        .btn-plan-primary {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            height: 42px;
            padding: 0 20px;
            border-radius: 10px;
            background: var(--ink-900);
            border: 1px solid var(--ink-900);
            color: #ffffff;
            font-family: var(--font-sans);
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .btn-plan-primary:hover {
            background: var(--brand-primary);
            border-color: var(--brand-primary);
            color: #ffffff;
        }

        .btn-plan-secondary {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            height: 42px;
            padding: 0 20px;
            border-radius: 10px;
            background: var(--surface-white);
            border: 1px solid var(--border-mid);
            color: var(--text-dark);
            font-family: var(--font-sans);
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }

        .btn-plan-secondary:hover {
            background: var(--brand-tint);
            border-color: var(--brand-primary);
            color: var(--brand-primary);
        }

        .btn-plan-disabled {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            height: 42px;
            padding: 0 20px;
            border-radius: 10px;
            background: var(--surface-muted);
            border: 1px solid var(--border-light);
            color: var(--text-muted);
            font-family: var(--font-sans);
            font-size: 13.5px;
            font-weight: 600;
            cursor: not-allowed;
        }

        /* Compact Trust Strip */
        .trust-strip {
            margin-top: 16px;
            width: 100%;
            max-width: 860px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
            gap: 10px 18px;
            font-size: 12px;
            color: var(--text-muted);
        }

        .trust-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        .trust-item i {
            color: var(--brand-primary);
            font-size: 12px;
        }

        .payment-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: var(--surface-white);
            border: 1px solid var(--border-light);
            border-radius: 6px;
            padding: 3px 8px;
            font-size: 11px;
            font-weight: 600;
            color: var(--text-body);
            white-space: nowrap;
        }

        .return-link-wrap {
            margin-top: 14px;
            text-align: center;
        }

        .return-link {
            color: var(--text-muted);
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-weight: 600;
            transition: color 0.15s ease;
        }

        .return-link:hover {
            color: var(--brand-primary);
        }

        /* Responsive Mobile */
        @media (max-width: 780px) {
            .top-bar-inner {
                padding: 10px 12px;
                gap: 8px;
            }
            .brand {
                gap: 7px;
            }
            .brand-text {
                font-size: 15px;
                white-space: nowrap;
            }
            .top-bar-actions {
                gap: 6px;
                min-width: 0;
                flex-shrink: 1;
            }
            .btn-outline {
                padding: 6px 10px;
                font-size: 12px;
                gap: 5px;
                flex-shrink: 0;
            }
            .user-chip {
                padding: 6px 9px;
                font-size: 12px;
                gap: 5px;
                min-width: 0;
            }
            .page-wrapper {
                padding: 16px 14px 28px;
                justify-content: flex-start;
            }
            .dual-card-layout {
                grid-template-columns: 1fr;
                max-width: 480px;
                gap: 14px;
            }
            .header-title {
                font-size: 20px;
            }
            .plan-card {
                padding: 18px 18px 16px;
            }
            .user-chip span {
                max-width: 72px;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }
        }

        @media (max-width: 360px) {
            .brand-text {
                font-size: 14px;
            }
            .btn-outline,
            .user-chip {
                padding: 5px 8px;
            }
            .user-chip span {
                max-width: 48px;
            }
        }
    </style>
</head>
<body>
    @php
        $isEventMode = function_exists('is_researcher_event_mode') && is_researcher_event_mode();
    @endphp

    <!-- Fixed Solid-White Top Header -->
    <header class="top-bar">
        <div class="top-bar-inner">
            <a href="/" class="brand">
                @include('partials._header_brand_mark')
                <span class="brand-text">Legals Forum</span>
            </a>
            <div class="top-bar-actions">
                @if(auth()->check() && auth()->user()->hasVerifiedEmail())
                    <a href="{{ route('home') }}" class="btn-outline">
                        <i class="fa-solid fa-house"></i>
                        <span>Dashboard</span>
                    </a>
                @endif
                @auth
                    <span class="user-chip">
                        <i class="fa-regular fa-user"></i>
                        <span>{{ auth()->user()->name }}</span>
                    </span>
                @endauth
            </div>
        </div>
    </header>

    <main class="page-wrapper">
        <!-- Compact Header -->
        <div class="brand-section">
            <h1 class="header-title">
                {{ $headerTitle ?? 'Welcome to Legals Forum!' }}
            </h1>

            <p class="header-subtitle">
                @if($isEventMode)
                    Unlock full researcher access with verified case laws, interactive chatrooms, jobs &amp; legal marketplace.
                @else
                    {{ $headerSubtitle ?? "Choose how you'd like to get started" }}
                @endif
            </p>
        </div>

        <!-- Cards Container -->
        <div class="cards-container">
            @if($isEventMode)
                {{-- Single Executive Card in Event Mode --}}
                <div class="event-card-layout">
                    <div class="plan-card is-featured">
                        <div class="event-ribbon">
                            <span class="ribbon-badge">Event Privilege</span>
                            <span>Sign up &amp; get 1 month for free included</span>
                        </div>

                        <div class="card-hero-head">
                            <div class="card-icon-emblem is-featured">
                                <i class="{{ $subscribeIcon ?? 'fa-solid fa-crown' }}"></i>
                            </div>
                            <div class="card-head-text">
                                <div class="card-title-row">
                                    <h2 class="plan-heading-title">{{ $subscribeTitle ?? 'Subscribe Now' }}</h2>
                                    <span class="recommended-badge">Researcher</span>
                                </div>
                                <p class="plan-heading-subtitle">{{ $subscribeSubtitle ?? 'Unlimited premium access & researcher network' }}</p>
                            </div>
                        </div>

                        <div class="event-perk-callout">
                            <div class="event-perk-icon-wrap">
                                <i class="fa-solid fa-gift"></i>
                            </div>
                            <div class="event-perk-text">
                                <h4>1 Month Complimentary Access</h4>
                                <p>Special event package: Enjoy your full first month completely free upon subscribing.</p>
                            </div>
                        </div>

                        <div class="features-wrapper">
                            <div class="features-title-label">Included Privileges</div>
                            <ul class="feature-item-list">
                                @if(!empty($subscribeFeatures) && count($subscribeFeatures) > 0)
                                    @foreach($subscribeFeatures as $feature)
                                        <li class="feature-item-row">
                                            <span class="check-badge is-featured"><i class="fa-solid fa-check"></i></span>
                                            <span>{{ $feature }}</span>
                                        </li>
                                    @endforeach
                                @else
                                    <li class="feature-item-row">
                                        <span class="check-badge is-featured"><i class="fa-solid fa-check"></i></span>
                                        <span>Full access to Ghanaian Case Laws, Rulings &amp; Precedents</span>
                                    </li>
                                    <li class="feature-item-row">
                                        <span class="check-badge is-featured"><i class="fa-solid fa-check"></i></span>
                                        <span>Legal Researcher Chatrooms, Marketplace &amp; Job Board</span>
                                    </li>
                                    <li class="feature-item-row">
                                        <span class="check-badge is-featured"><i class="fa-solid fa-check"></i></span>
                                        <span>No time restrictions or expiration limits</span>
                                    </li>
                                    <li class="feature-item-row">
                                        <span class="check-badge is-featured"><i class="fa-solid fa-check"></i></span>
                                        <span>Priority 24/7 researcher concierge &amp; support</span>
                                    </li>
                                @endif
                            </ul>
                        </div>

                        <a href="{{ url('/subscription') }}" class="btn-plan-primary">
                            <span>Make Payment</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            @else
                {{-- Standard Mode: Side-by-Side Dual Cards --}}
                <div class="dual-card-layout">
                    <!-- Free Demo Card -->
                    <div class="plan-card">
                        <div class="card-hero-head">
                            <div class="card-icon-emblem is-demo">
                                <i class="{{ $demoIcon ?? 'fa-solid fa-rocket' }}"></i>
                            </div>
                            <div class="card-head-text">
                                <div class="card-title-row">
                                    <h2 class="plan-heading-title">{{ $demoTitle ?? 'Start Free Demo' }}</h2>
                                </div>
                                <p class="plan-heading-subtitle">{{ $demoSubtitle ?? 'Trial access with limited duration' }}</p>
                            </div>
                        </div>

                        <div class="features-wrapper">
                            <div class="features-title-label">Demo Features</div>
                            <ul class="feature-item-list">
                                @if(!empty($demoFeatures) && count($demoFeatures) > 0)
                                    @foreach($demoFeatures as $feature)
                                        <li class="feature-item-row">
                                            <span class="check-badge is-demo"><i class="fa-solid fa-check"></i></span>
                                            <span>{{ $feature }}</span>
                                        </li>
                                    @endforeach
                                @endif
                            </ul>
                        </div>

                        <form method="POST" action="/register/activate-demo" style="margin-top: auto;">
                            @csrf
                            <button type="submit" class="btn-plan-secondary">
                                <span>{{ $demoButtonText ?? 'Continue with Demo' }}</span>
                                <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </form>
                    </div>

                    <!-- Subscribe Card (Featured) -->
                    <div class="plan-card is-featured">
                        <div class="card-hero-head">
                            <div class="card-icon-emblem is-featured">
                                <i class="{{ $subscribeIcon ?? 'fa-solid fa-crown' }}"></i>
                            </div>
                            <div class="card-head-text">
                                <div class="card-title-row">
                                    <h2 class="plan-heading-title">{{ $subscribeTitle ?? 'Subscribe Now' }}</h2>
                                    <span class="recommended-badge">Recommended</span>
                                </div>
                                <p class="plan-heading-subtitle">{{ $subscribeSubtitle ?? 'Unlimited premium access' }}</p>
                            </div>
                        </div>

                        <div class="features-wrapper">
                            <div class="features-title-label">Everything in Demo, Plus:</div>
                            <ul class="feature-item-list">
                                @if(!empty($subscribeFeatures) && count($subscribeFeatures) > 0)
                                    @foreach($subscribeFeatures as $feature)
                                        <li class="feature-item-row">
                                            <span class="check-badge is-featured"><i class="fa-solid fa-check"></i></span>
                                            <span>{{ $feature }}</span>
                                        </li>
                                    @endforeach
                                @endif
                            </ul>
                        </div>

                        @if(isset($subscribeButtonAction) && $subscribeButtonAction === 'link' && !empty($subscribeButtonUrl))
                            <a href="{{ $subscribeButtonUrl }}" class="btn-plan-primary" style="margin-top: auto;">
                                <span>{{ $subscribeButtonText ?? 'Subscribe Now' }}</span>
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        @else
                            <button type="button" class="btn-plan-disabled" style="margin-top: auto;" title="{{ $subscribeButtonTooltip ?? 'Coming Soon' }}">
                                <span>{{ $subscribeButtonText ?? 'Coming Soon' }}</span>
                            </button>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        <!-- Compact Security & Payment Trust Strip -->
        <div class="trust-strip">
            <span class="trust-item"><i class="fa-solid fa-shield-halved"></i> 256-Bit SSL Encrypted</span>
            <span class="trust-item"><i class="fa-solid fa-bolt"></i> Instant Activation</span>
            <span class="payment-pill"><i class="fa-solid fa-mobile-screen"></i> MTN MoMo</span>
            <span class="payment-pill"><i class="fa-solid fa-mobile-screen"></i> Telecel Cash</span>
            <span class="payment-pill"><i class="fa-brands fa-cc-visa"></i> Visa</span>
            <span class="payment-pill"><i class="fa-brands fa-cc-mastercard"></i> Mastercard</span>
        </div>

        @if(auth()->check() && auth()->user()->hasVerifiedEmail())
            <div class="return-link-wrap">
                <a href="{{ route('home') }}" class="return-link">
                    <i class="fa-solid fa-arrow-left"></i>
                    <span>Return to Dashboard</span>
                </a>
            </div>
        @endif
    </main>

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
