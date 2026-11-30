<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Choose Plan | Legals Forum</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --bg-obsidian: #030712;
            --card-glass: rgba(13, 20, 38, 0.82);
            --card-border: rgba(139, 92, 246, 0.28);
            --accent-indigo: #6366f1;
            --accent-violet: #8b5cf6;
            --accent-blue: #3b82f6;
            --accent-gold: #0f766e;
            --text-heading: #ffffff;
            --text-body: #cbd5e1;
            --text-muted: #94a3b8;
            --glow-indigo: rgba(99, 102, 241, 0.35);
        }

        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }

        html {
            min-height: 100vh;
            width: 100%;
            max-width: 100%;
            overflow-x: hidden;
            -webkit-text-size-adjust: 100%;
        }

        body {
            background-color: var(--bg-obsidian);
            background-image: 
                radial-gradient(circle at 50% -10%, rgba(139, 92, 246, 0.22) 0%, transparent 55%),
                radial-gradient(circle at 15% 85%, rgba(59, 130, 246, 0.12) 0%, transparent 45%),
                radial-gradient(circle at 85% 85%, rgba(236, 72, 153, 0.1) 0%, transparent 45%),
                linear-gradient(rgba(255, 255, 255, 0.02) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.02) 1px, transparent 1px);
            background-size: 100% 100%, 100% 100%, 100% 100%, 48px 48px, 48px 48px;
            color: var(--text-body);
            min-height: 100vh;
            width: 100%;
            max-width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 18px;
            position: relative;
            overflow-x: hidden;
        }

        /* Ambient glowing orbs clipped inside fixed container */
        .ambient-glow-wrapper {
            position: fixed;
            inset: 0;
            overflow: hidden;
            pointer-events: none;
            z-index: 0;
            width: 100%;
            max-width: 100vw;
        }

        .ambient-glow-1 {
            position: absolute;
            top: -120px;
            left: 50%;
            transform: translateX(-50%);
            width: 500px;
            max-width: 90vw;
            height: 350px;
            background: radial-gradient(circle, rgba(139, 92, 246, 0.28) 0%, transparent 70%);
            filter: blur(80px);
            pointer-events: none;
        }

        .ambient-glow-2 {
            position: absolute;
            bottom: -80px;
            right: 0;
            width: 400px;
            max-width: 80vw;
            height: 300px;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.15) 0%, transparent 70%);
            filter: blur(70px);
            pointer-events: none;
        }

        /* Main Container */
        .page-wrapper {
            width: 100%;
            max-width: 100%;
            position: relative;
            z-index: 10;
            display: flex;
            flex-direction: column;
            align-items: center;
            animation: fadeInPage 0.7s cubic-bezier(0.16, 1, 0.3, 1);
            box-sizing: border-box;
        }

        @keyframes fadeInPage {
            from { opacity: 0; transform: translateY(24px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Brand & Header Section */
        .brand-section {
            text-align: center;
            margin-bottom: 32px;
            max-width: 650px;
            width: 100%;
            padding: 0 4px;
            box-sizing: border-box;
        }

        .brand-crest {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 64px;
            height: 64px;
            border-radius: 20px;
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.25) 0%, rgba(59, 130, 246, 0.25) 100%);
            border: 1px solid rgba(139, 92, 246, 0.4);
            box-shadow: 0 10px 30px rgba(139, 92, 246, 0.3), inset 0 1px 1px rgba(255, 255, 255, 0.25);
            margin-bottom: 18px;
            transition: all 0.3s ease;
        }

        .brand-crest:hover {
            transform: scale(1.06) rotate(2deg);
            box-shadow: 0 14px 38px rgba(139, 92, 246, 0.45);
        }

        .brand-crest i {
            font-size: 28px;
            background: linear-gradient(135deg, #ffffff 0%, #c4b5fd 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .prestige-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 5px 14px;
            border-radius: 30px;
            background: rgba(139, 92, 246, 0.12);
            border: 1px solid rgba(139, 92, 246, 0.32);
            color: #c4b5fd;
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            margin-bottom: 12px;
            box-shadow: 0 4px 16px rgba(139, 92, 246, 0.15);
            max-width: 100%;
            box-sizing: border-box;
        }

        .prestige-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #a78bfa;
            box-shadow: 0 0 10px #a78bfa;
            animation: pulseDot 2s infinite ease-in-out;
            flex-shrink: 0;
        }

        @keyframes pulseDot {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.4; transform: scale(0.85); }
        }

        .header-title {
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -0.6px;
            color: #ffffff;
            margin-bottom: 8px;
            line-height: 1.25;
            word-break: break-word;
        }

        .header-subtitle {
            font-size: 15px;
            color: var(--text-muted);
            line-height: 1.55;
            margin: 0 auto;
            word-break: break-word;
        }

        /* Layout Grid */
        .cards-container {
            width: 100%;
            max-width: 100%;
            display: flex;
            justify-content: center;
            box-sizing: border-box;
        }

        /* Single Card (Event Mode Layout) */
        .event-card-layout {
            max-width: 540px;
            width: 100%;
            box-sizing: border-box;
        }

        /* Dual Card (Standard Mode Layout) */
        .dual-card-layout {
            max-width: 960px;
            width: 100%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 28px;
            align-items: stretch;
            box-sizing: border-box;
        }

        @media (max-width: 820px) {
            .dual-card-layout {
                grid-template-columns: 1fr;
                max-width: 520px;
            }
        }

        /* Ultra-Premium Showcase Card */
        .premium-card {
            background: linear-gradient(160deg, #0e172e 0%, #080d1c 100%);
            border: 1px solid rgba(139, 92, 246, 0.35);
            border-radius: 28px;
            padding: 38px 32px 32px 32px;
            box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.8), 0 0 45px rgba(139, 92, 246, 0.16);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
            width: 100%;
            max-width: 100%;
            box-sizing: border-box;
        }

        .premium-card:hover {
            transform: translateY(-4px);
            border-color: rgba(139, 92, 246, 0.55);
            box-shadow: 0 30px 75px -15px rgba(0, 0, 0, 0.85), 0 0 60px rgba(139, 92, 246, 0.25);
        }

        /* Top Radiant Accent Line */
        .card-top-line {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #3b82f6 0%, #8b5cf6 50%, #ec4899 100%);
        }

        /* Event Ribbon Banner */
        .event-ribbon {
            background: linear-gradient(90deg, rgba(139, 92, 246, 0.2) 0%, rgba(59, 130, 246, 0.2) 100%);
            border: 1px solid rgba(139, 92, 246, 0.35);
            border-radius: 12px;
            padding: 9px 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-bottom: 24px;
            color: #f1f5f9;
            font-size: 12.5px;
            font-weight: 700;
            letter-spacing: 0.3px;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.1);
            max-width: 100%;
            box-sizing: border-box;
        }

        .event-ribbon span.ribbon-badge {
            background: #10b981;
            color: #0f172a;
            font-size: 10px;
            font-weight: 800;
            padding: 2px 7px;
            border-radius: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            flex-shrink: 0;
        }

        /* Card Header Area */
        .card-hero-head {
            text-align: center;
            margin-bottom: 24px;
            position: relative;
            width: 100%;
        }

        .vip-icon-emblem {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 72px;
            height: 72px;
            border-radius: 22px;
            background: linear-gradient(135deg, rgba(15, 118, 110, 0.18) 0%, rgba(13, 100, 93, 0.08) 100%);
            border: 1px solid rgba(15, 118, 110, 0.35);
            box-shadow: 0 12px 30px rgba(15, 118, 110, 0.25), inset 0 1px 0 rgba(255, 255, 255, 0.2);
            color: #10b981;
            font-size: 32px;
            margin-bottom: 16px;
            transition: transform 0.3s ease;
        }

        .premium-card:hover .vip-icon-emblem {
            transform: scale(1.08) rotate(3deg);
        }

        .plan-heading-title {
            font-size: 26px;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -0.4px;
            margin-bottom: 6px;
            word-break: break-word;
        }

        .plan-heading-subtitle {
            font-size: 14px;
            color: var(--text-muted);
            line-height: 1.5;
            word-break: break-word;
        }

        /* Event Perk Callout Box */
        .event-perk-callout {
            background: rgba(139, 92, 246, 0.08);
            border: 1px solid rgba(139, 92, 246, 0.25);
            border-radius: 16px;
            padding: 16px 18px;
            margin-bottom: 26px;
            display: flex;
            align-items: center;
            gap: 14px;
            box-sizing: border-box;
            max-width: 100%;
        }

        .event-perk-icon-wrap {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.2) 0%, rgba(236, 72, 153, 0.2) 100%);
            border: 1px solid rgba(139, 92, 246, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .event-perk-text {
            flex: 1;
            min-width: 0;
        }

        .event-perk-text h4 {
            font-size: 14px;
            font-weight: 700;
            color: #f1f5f9;
            margin-bottom: 2px;
            word-break: break-word;
        }

        .event-perk-text p {
            font-size: 12.5px;
            color: #94a3b8;
            line-height: 1.45;
            margin: 0;
            word-break: break-word;
        }

        /* Luxury Feature List */
        .features-wrapper {
            margin-bottom: 30px;
            flex-grow: 1;
            width: 100%;
            box-sizing: border-box;
        }

        .features-title-label {
            font-size: 12px;
            font-weight: 700;
            color: #94a3b8;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .features-title-label::after {
            content: '';
            flex: 1;
            height: 1px;
            background: rgba(255, 255, 255, 0.08);
        }

        .feature-item-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 13px;
            width: 100%;
        }

        .feature-item-row {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            font-size: 14px;
            color: #e2e8f0;
            line-height: 1.5;
            word-break: break-word;
        }

        .check-badge {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: rgba(16, 185, 129, 0.15);
            border: 1px solid rgba(16, 185, 129, 0.35);
            color: #34d399;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            flex-shrink: 0;
            margin-top: 1px;
        }

        /* High Impact Action Button */
        .btn-luxury-action {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 16px 28px;
            border-radius: 14px;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #3b82f6 100%);
            background-size: 200% 200%;
            color: #ffffff;
            font-size: 15.5px;
            font-weight: 700;
            letter-spacing: 0.2px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            box-shadow: 0 10px 28px rgba(99, 102, 241, 0.45);
            position: relative;
            overflow: hidden;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            box-sizing: border-box;
        }

        .btn-luxury-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 38px rgba(99, 102, 241, 0.65);
        }

        .btn-luxury-action::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(60deg, transparent, rgba(255, 255, 255, 0.22), transparent);
            transform: rotate(25deg);
            animation: buttonShine 4s infinite ease-in-out;
        }

        @keyframes buttonShine {
            0% { transform: translate(-100%, -100%) rotate(25deg); }
            35%, 100% { transform: translate(100%, 100%) rotate(25deg); }
        }

        /* Standard Demo Card Specifics */
        .demo-card {
            background: linear-gradient(160deg, #0b1329 0%, #070d1a 100%);
            border: 1px solid rgba(59, 130, 246, 0.25);
            border-radius: 28px;
            padding: 38px 32px 32px 32px;
            box-shadow: 0 20px 50px -15px rgba(0, 0, 0, 0.7);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
            width: 100%;
            max-width: 100%;
            box-sizing: border-box;
        }

        .demo-card:hover {
            transform: translateY(-4px);
            border-color: rgba(59, 130, 246, 0.45);
            box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.8), 0 0 35px rgba(59, 130, 246, 0.15);
        }

        .demo-icon-emblem {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 72px;
            height: 72px;
            border-radius: 22px;
            background: rgba(59, 130, 246, 0.12);
            border: 1px solid rgba(59, 130, 246, 0.3);
            box-shadow: 0 10px 25px rgba(59, 130, 246, 0.2);
            color: #60a5fa;
            font-size: 30px;
            margin-bottom: 16px;
        }

        .btn-demo-action {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 16px 28px;
            border-radius: 14px;
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: #ffffff;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }

        .btn-demo-action:hover {
            background: linear-gradient(135deg, #334155 0%, #1e293b 100%);
            border-color: rgba(255, 255, 255, 0.25);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.4);
        }

        /* Trust & Security Guarantee Footer */
        .trust-strip {
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.07);
            text-align: center;
            width: 100%;
            box-sizing: border-box;
        }

        .trust-badges {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
            font-size: 12px;
            color: var(--text-muted);
            margin-bottom: 12px;
        }

        .trust-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        .trust-item i {
            color: #10b981;
            font-size: 12px;
        }

        .payment-pill-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .payment-pill {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 6px;
            padding: 3px 9px;
            font-size: 11px;
            font-weight: 600;
            color: #94a3b8;
            white-space: nowrap;
        }

        /* Return Link */
        .return-link-wrap {
            margin-top: 32px;
            text-align: center;
        }

        .return-link {
            color: var(--text-muted);
            font-size: 13.5px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
            transition: color 0.2s;
        }

        .return-link:hover {
            color: #ffffff;
        }

        .btn-outline-disabled {
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: var(--text-muted);
            cursor: not-allowed;
            position: relative;
        }

        /* Responsive Mobile Specifics (Eliminates Drift & Horizontal Scroll) */
        @media (max-width: 640px) {
            body {
                padding: 28px 14px;
            }

            .brand-section {
                margin-bottom: 22px;
                padding: 0 4px;
            }

            .brand-crest {
                width: 56px;
                height: 56px;
                border-radius: 16px;
                margin-bottom: 14px;
            }

            .brand-crest i {
                font-size: 24px;
            }

            .header-title {
                font-size: 23px;
                line-height: 1.3;
            }

            .header-subtitle {
                font-size: 13px;
                line-height: 1.5;
            }

            .prestige-pill {
                font-size: 10px;
                padding: 4px 10px;
                letter-spacing: 0.5px;
            }

            .premium-card,
            .demo-card {
                padding: 26px 18px 22px 18px;
                border-radius: 20px;
            }

            .event-ribbon {
                font-size: 11.5px;
                padding: 8px 10px;
                flex-direction: column;
                gap: 6px;
                text-align: center;
            }

            .vip-icon-emblem,
            .demo-icon-emblem {
                width: 60px;
                height: 60px;
                border-radius: 18px;
                font-size: 26px;
                margin-bottom: 12px;
            }

            .plan-heading-title {
                font-size: 21px;
            }

            .plan-heading-subtitle {
                font-size: 13px;
            }

            .event-perk-callout {
                padding: 12px 14px;
                flex-direction: column;
                text-align: center;
                gap: 8px;
            }

            .event-perk-icon-wrap {
                margin: 0 auto;
                width: 38px;
                height: 38px;
                font-size: 18px;
            }

            .event-perk-text h4 {
                font-size: 13px;
            }

            .event-perk-text p {
                font-size: 11.5px;
            }

            .features-title-label {
                font-size: 11px;
                margin-bottom: 12px;
            }

            .feature-item-list {
                gap: 11px;
            }

            .feature-item-row {
                font-size: 13px;
            }

            .btn-luxury-action,
            .btn-demo-action {
                padding: 14px 20px;
                font-size: 14.5px;
            }

            .trust-strip {
                margin-top: 20px;
                padding-top: 16px;
            }

            .trust-badges {
                flex-direction: column;
                gap: 6px;
            }

            .trust-badges span:not(.trust-item) {
                display: none;
            }

            .payment-pill-row {
                gap: 6px;
            }

            .payment-pill {
                font-size: 10px;
                padding: 2px 7px;
            }
        }
    </style>
</head>
<body>

    <!-- Ambient glowing backgrounds strictly contained inside viewport bounds -->
    <div class="ambient-glow-wrapper">
        <div class="ambient-glow-1"></div>
        <div class="ambient-glow-2"></div>
    </div>

    <div class="page-wrapper">
        
        @php
            $isEventMode = function_exists('is_researcher_event_mode') && is_researcher_event_mode();
        @endphp

        <!-- Brand & Header -->
        <div class="brand-section">
            <a href="/" style="text-decoration: none; display: inline-block;">
                <div class="brand-crest">
                    <i class="fa fa-balance-scale"></i>
                </div>
            </a>

            <div>
                <span class="prestige-pill">
                    <span class="prestige-dot"></span>
                    @if($isEventMode)
                        Special Event Invitation • Researcher Tier
                    @else
                        Platform Membership • Choose Plan
                    @endif
                </span>
            </div>

            <h1 class="header-title">
                {{ $headerTitle ?? 'Welcome to Legals Forum!' }}
            </h1>
            
            <p class="header-subtitle">
                @if($isEventMode)
                    Unlock full researcher access with verified case laws, interactive chatrooms, jobs & legal marketplace.
                @else
                    {{ $headerSubtitle ?? 'Choose how you\'d like to get started with Ghana\'s premier legal intelligence network' }}
                @endif
            </p>
        </div>

        <!-- Cards Container -->
        <div class="cards-container">
            
            @if($isEventMode)
                {{-- Single Executive Showcase Card in Event Mode --}}
                <div class="event-card-layout">
                    <div class="premium-card">
                        <div class="card-top-line"></div>

                        <!-- Event Ribbon -->
                        <div class="event-ribbon">
                            <span class="ribbon-badge">Event Privilege</span>
                            <span>🎉 Sign up & get 1 month for free included</span>
                        </div>

                        <!-- Card Hero Head -->
                        <div class="card-hero-head">
                            <div class="vip-icon-emblem">
                                <i class="{{ $subscribeIcon ?? 'fa-solid fa-crown' }}"></i>
                            </div>
                            <h2 class="plan-heading-title">{{ $subscribeTitle ?? 'Subscribe Now' }}</h2>
                            <p class="plan-heading-subtitle">{{ $subscribeSubtitle ?? 'Unlimited premium access & researcher network' }}</p>
                        </div>

                        <!-- Event Perk Callout -->
                        <div class="event-perk-callout">
                            <div class="event-perk-icon-wrap">
                                <span>🎁</span>
                            </div>
                            <div class="event-perk-text">
                                <h4>1 Month Complimentary Access</h4>
                                <p>Special event package: Enjoy your full first month completely free upon subscribing.</p>
                            </div>
                        </div>

                        <!-- Features -->
                        <div class="features-wrapper">
                            <div class="features-title-label">Included Privileges</div>
                            <ul class="feature-item-list">
                                @if(!empty($subscribeFeatures) && count($subscribeFeatures) > 0)
                                    @foreach($subscribeFeatures as $feature)
                                        <li class="feature-item-row">
                                            <span class="check-badge"><i class="fa-solid fa-check"></i></span>
                                            <span>{{ $feature }}</span>
                                        </li>
                                    @endforeach
                                @else
                                    <li class="feature-item-row">
                                        <span class="check-badge"><i class="fa-solid fa-check"></i></span>
                                        <span>Full access to Ghanaian Case Laws, Rulings & Precedents</span>
                                    </li>
                                    <li class="feature-item-row">
                                        <span class="check-badge"><i class="fa-solid fa-check"></i></span>
                                        <span>Legal Researcher Chatrooms, Marketplace & Job Board</span>
                                    </li>
                                    <li class="feature-item-row">
                                        <span class="check-badge"><i class="fa-solid fa-check"></i></span>
                                        <span>No time restrictions or expiration limits</span>
                                    </li>
                                    <li class="feature-item-row">
                                        <span class="check-badge"><i class="fa-solid fa-check"></i></span>
                                        <span>Priority 24/7 researcher concierge & support</span>
                                    </li>
                                @endif
                            </ul>
                        </div>

                        <!-- CTA Action -->
                        <a href="{{ url('/subscription') }}" class="btn-luxury-action">
                            <span>Make Payment</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>

                        <!-- Trust Strip -->
                        <div class="trust-strip">
                            <div class="trust-badges">
                                <span class="trust-item"><i class="fa-solid fa-shield-halved"></i> 256-Bit SSL Encrypted</span>
                                <span>•</span>
                                <span class="trust-item"><i class="fa-solid fa-bolt"></i> Instant Activation</span>
                                <span>•</span>
                                <span class="trust-item"><i class="fa-solid fa-rotate-left"></i> Cancel Anytime</span>
                            </div>
                            <div class="payment-pill-row">
                                <span class="payment-pill"><i class="fa-solid fa-mobile-screen mr-1"></i> MTN MoMo</span>
                                <span class="payment-pill"><i class="fa-solid fa-mobile-screen mr-1"></i> Telecel Cash</span>
                                <span class="payment-pill"><i class="fa-brands fa-cc-visa mr-1"></i> Visa</span>
                                <span class="payment-pill"><i class="fa-brands fa-cc-mastercard mr-1"></i> Mastercard</span>
                            </div>
                        </div>

                    </div>
                </div>

            @else
                {{-- Standard Mode: Dual Cards (Demo + Subscribe) --}}
                <div class="dual-card-layout">
                    
                    <!-- Free Demo Card -->
                    <div class="demo-card">
                        <div class="card-hero-head" style="text-align: left; display: flex; align-items: center; gap: 16px; margin-bottom: 20px;">
                            <div class="demo-icon-emblem" style="margin-bottom: 0;">
                                <i class="{{ $demoIcon ?? 'fa-solid fa-rocket' }}"></i>
                            </div>
                            <div>
                                <h3 class="plan-heading-title" style="font-size: 22px;">{{ $demoTitle ?? 'Start Free Demo' }}</h3>
                                <p class="plan-heading-subtitle">{{ $demoSubtitle ?? 'Trial access with limited duration' }}</p>
                            </div>
                        </div>

                        <div class="features-wrapper">
                            <div class="features-title-label">Demo Features</div>
                            <ul class="feature-item-list">
                                @if(!empty($demoFeatures) && count($demoFeatures) > 0)
                                    @foreach($demoFeatures as $feature)
                                        <li class="feature-item-row">
                                            <span class="check-badge" style="background: rgba(59, 130, 246, 0.15); border-color: rgba(59, 130, 246, 0.35); color: #60a5fa;"><i class="fa-solid fa-check"></i></span>
                                            <span>{{ $feature }}</span>
                                        </li>
                                    @endforeach
                                @endif
                            </ul>
                        </div>

                        <form method="POST" action="/register/activate-demo" style="margin-top: auto;">
                            @csrf
                            <button type="submit" class="btn-demo-action">
                                <span>{{ $demoButtonText ?? 'Continue with Demo' }}</span>
                                <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </form>
                    </div>

                    <!-- Subscribe Card (Featured) -->
                    <div class="premium-card">
                        <div class="card-top-line"></div>

                        <div class="card-hero-head" style="text-align: left; display: flex; align-items: center; gap: 16px; margin-bottom: 20px;">
                            <div class="vip-icon-emblem" style="margin-bottom: 0;">
                                <i class="{{ $subscribeIcon ?? 'fa-solid fa-crown' }}"></i>
                            </div>
                            <div>
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <h3 class="plan-heading-title" style="font-size: 22px;">{{ $subscribeTitle ?? 'Subscribe Now' }}</h3>
                                    <span style="background: rgba(15, 118, 110, 0.15); border: 1px solid rgba(15, 118, 110, 0.35); color: #10b981; font-size: 10px; font-weight: 800; padding: 2px 8px; border-radius: 6px; text-transform: uppercase;">Recommended</span>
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
                                            <span class="check-badge"><i class="fa-solid fa-check"></i></span>
                                            <span>{{ $feature }}</span>
                                        </li>
                                    @endforeach
                                @endif
                            </ul>
                        </div>

                        @if(isset($subscribeButtonAction) && $subscribeButtonAction === 'link' && !empty($subscribeButtonUrl))
                            <a href="{{ $subscribeButtonUrl }}" class="btn-luxury-action" style="margin-top: auto;">
                                <span>{{ $subscribeButtonText ?? 'Subscribe Now' }}</span>
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        @else
                            <button type="button" class="btn-demo-action btn-outline-disabled" style="margin-top: auto;" title="{{ $subscribeButtonTooltip ?? 'Coming Soon' }}">
                                <span>{{ $subscribeButtonText ?? 'Coming Soon' }}</span>
                            </button>
                        @endif

                    </div>

                </div>
            @endif

        </div>

        @if(auth()->check() && auth()->user()->hasVerifiedEmail())
            <div class="return-link-wrap">
                <a href="{{ route('home') }}" class="return-link">
                    <i class="fa-solid fa-arrow-left"></i>
                    <span>Return to Dashboard</span>
                </a>
            </div>
        @endif

    </div>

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
