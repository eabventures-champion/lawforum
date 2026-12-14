<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Create an Account | Legals Forum</title>

    <!-- Favicons -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('logo/favicon/apple-touch-icon.png') }}?v=gavel">
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo/favicon/favicon.svg') }}?v=gavel">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('logo/favicon/favicon-32x32.png') }}?v=gavel">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('logo/favicon/favicon-16x16.png') }}?v=gavel">

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --ink-900: #161925;
            --surface-white: #ffffff;
            --surface-muted: #f8fafc;
            --border-light: #e2e8f0;
            --border-input: #cbd5e1;
            --brand-primary: #0f766e;
            --brand-primary-hover: #0d645d;
            --brand-tint: #f0fdfa;
            --brand-tint-border: #ccfbf1;
            --text-dark: #0f172a;
            --text-body: #475569;
            --text-muted: #64748b;
            --danger-color: #dc2626;
            --font-sans: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            --font-display: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            overflow-x: hidden;
            overflow-y: auto;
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

        /* Solid White Top Header (Fixed) */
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
        }

        .brand-mark {
            width: 36px;
            height: 36px;
            border-radius: 9px;
            background: var(--brand-primary);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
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
            gap: 10px;
        }

        .btn-outline {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 15px;
            border-radius: 8px;
            border: 1px solid var(--border-light);
            background: var(--surface-white);
            color: var(--text-dark);
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .btn-outline:hover {
            background: var(--surface-muted);
            border-color: var(--border-input);
        }

        .btn-solid-ink {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 17px;
            border-radius: 8px;
            border: 1px solid var(--ink-900);
            background: var(--ink-900);
            color: #ffffff;
            font-size: 13.5px;
            font-weight: 600;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .btn-solid-ink:hover {
            background: var(--brand-primary);
            border-color: var(--brand-primary);
        }

        /* Centered Auth Stage */
        .auth-stage {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 14px 20px 18px;
        }

        .auth-container {
            width: 100%;
            max-width: 740px;
            background: var(--surface-white);
            border: 1px solid var(--border-light);
            border-top: 3px solid var(--brand-primary);
            border-radius: 16px;
            padding: 22px 28px 18px;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.06);
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Compact Horizontal Brand Header */
        .brand-header {
            display: flex;
            align-items: center;
            gap: 13px;
            text-align: left;
            padding-bottom: 14px;
            margin-bottom: 16px;
            border-bottom: 1px solid #f1f5f9;
        }

        .brand-header-text {
            min-width: 0;
        }

        .brand-logo {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: var(--brand-primary);
            color: #ffffff;
            font-size: 17px;
            flex-shrink: 0;
        }

        .brand-name {
            font-family: var(--font-display);
            font-size: 19px;
            font-weight: 800;
            letter-spacing: -0.025em;
            color: var(--text-dark);
            line-height: 1.25;
            margin-bottom: 2px;
        }

        .brand-tagline {
            font-size: 12.5px;
            color: var(--text-muted);
            line-height: 1.4;
        }

        /* Form Layout Grid */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 11px 16px;
        }

        .form-group {
            margin-bottom: 0;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 5px;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 12px;
            color: #94a3b8;
            font-size: 13px;
            pointer-events: none;
            transition: color 0.15s ease;
        }

        .form-control {
            width: 100%;
            height: 40px;
            padding: 8px 12px 8px 36px;
            background: #ffffff;
            border: 1px solid var(--border-input);
            border-radius: 9px;
            color: var(--text-dark);
            font-size: 13.5px;
            font-weight: 500;
            font-family: var(--font-sans);
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .form-control.has-toggle {
            padding-right: 44px;
        }

        .form-control::placeholder {
            color: #94a3b8;
            font-weight: 400;
        }

        .form-control:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.14);
        }

        .form-control:-webkit-autofill,
        .form-control:-webkit-autofill:hover,
        .form-control:-webkit-autofill:focus {
            -webkit-text-fill-color: var(--text-dark);
            -webkit-box-shadow: 0 0 0 1000px #ffffff inset;
            transition: background-color 5000s ease-in-out 0s;
        }

        .input-wrapper:focus-within .input-icon {
            color: var(--brand-primary);
        }

        select.form-control {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            padding-right: 36px;
            background-image: url("data:image/svg+xml;utf8,<svg fill='%23475569' height='22' viewBox='0 0 24 24' width='22' xmlns='http://www.w3.org/2000/svg'><path d='M7 10l5 5 5-5z'/><path d='M0 0h24v24H0z' fill='none'/></svg>");
            background-repeat: no-repeat;
            background-position: right 10px center;
            cursor: pointer;
        }

        select.form-control option {
            background-color: #ffffff;
            color: var(--text-dark);
        }

        .password-toggle {
            position: absolute;
            right: 12px;
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            padding: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            border-radius: 6px;
            transition: color 0.15s ease, background-color 0.15s ease;
        }

        .password-toggle:hover {
            color: var(--text-dark);
            background: var(--surface-muted);
        }

        /* Submit Button */
        .btn-submit {
            width: 100%;
            height: 42px;
            background: var(--ink-900);
            border: 1px solid var(--ink-900);
            border-radius: 10px;
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            font-family: var(--font-sans);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 15px;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .btn-submit:hover:not(:disabled) {
            background: var(--brand-primary);
            border-color: var(--brand-primary);
        }

        .btn-submit:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        /* Alerts */
        .status-alert {
            background: var(--brand-tint);
            border: 1px solid var(--brand-tint-border);
            border-radius: 10px;
            padding: 12px 14px;
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
            align-items: flex-start;
            text-align: left;
            color: var(--brand-primary);
            font-size: 13px;
            font-weight: 600;
            line-height: 1.45;
        }

        .status-alert i {
            font-size: 16px;
            margin-top: 2px;
            flex-shrink: 0;
        }

        .error-alert {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 10px;
            padding: 12px 14px;
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
            align-items: flex-start;
            text-align: left;
        }

        .error-icon {
            color: var(--danger-color);
            font-size: 16px;
            margin-top: 2px;
            flex-shrink: 0;
        }

        .error-message {
            font-size: 13px;
            color: #b91c1c;
            font-weight: 500;
            line-height: 1.45;
        }

        /* Footer */
        .auth-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 14px;
            padding-top: 12px;
            border-top: 1px solid #f1f5f9;
            font-size: 13px;
            color: var(--text-muted);
        }

        .auth-footer-signin a {
            color: var(--brand-primary);
            font-weight: 700;
            margin-left: 4px;
            transition: color 0.15s ease;
        }

        .auth-footer-signin a:hover {
            color: var(--brand-primary-hover);
            text-decoration: underline;
        }

        .auth-return-wrap {
            margin-top: 0;
        }

        .auth-return-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--text-muted);
            font-size: 12.5px;
            font-weight: 500;
            transition: color 0.15s ease;
        }

        .auth-return-link:hover {
            color: var(--text-dark);
        }

        @media (max-width: 767px) {
            .form-control,
            input[type="email"],
            input[type="password"],
            input[type="text"],
            input[type="tel"],
            select.form-control {
                font-size: 16px !important;
                touch-action: manipulation;
            }
        }

        @media (max-width: 600px) {
            .top-bar-inner {
                padding: 10px 16px;
            }
            .btn-outline span {
                display: none;
            }
            .auth-stage {
                padding: 18px 14px 32px;
            }
            .auth-container {
                padding: 20px 18px 18px;
            }
            .form-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }
            .auth-footer {
                flex-direction: column;
                justify-content: center;
                text-align: center;
                gap: 8px;
            }
        }

        /* Interactive Account Creation Overlay */
        #lfAccountCreatingOverlay {
            position: fixed;
            inset: 0;
            z-index: 99999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: radial-gradient(circle at center, rgba(255, 255, 255, 0.96) 0%, rgba(248, 250, 252, 0.98) 100%);
            backdrop-filter: blur(8px);
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity 0.28s ease, visibility 0.28s ease;
        }

        #lfAccountCreatingOverlay.is-active {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }

        .lf-reg-card {
            max-width: 410px;
            width: 100%;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-top: 3.5px solid #0f766e;
            border-radius: 20px;
            padding: 32px 26px 26px;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.12);
            text-align: center;
            transform: translateY(14px) scale(0.97);
            transition: transform 0.32s cubic-bezier(0.22, 1, 0.36, 1);
        }

        #lfAccountCreatingOverlay.is-active .lf-reg-card {
            transform: translateY(0) scale(1);
        }

        .lf-reg-stage {
            position: relative;
            width: 126px;
            height: 126px;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .lf-reg-pulse-ring {
            position: absolute;
            width: 122px;
            height: 122px;
            border-radius: 50%;
            border: 1.5px solid rgba(15, 118, 110, 0.25);
            animation: lfRegPulse 2s ease-out infinite;
            pointer-events: none;
        }

        .lf-reg-orbit-svg {
            position: absolute;
            width: 112px;
            height: 112px;
            animation: lfRegOrbit 1.3s linear infinite;
            pointer-events: none;
        }

        .lf-reg-medallion {
            position: relative;
            width: 86px;
            height: 86px;
            border-radius: 50%;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            box-shadow: 0 10px 26px rgba(15, 23, 42, 0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 2;
        }

        .lf-reg-gavel-svg {
            width: 50px;
            height: 46px;
            display: block;
            overflow: visible;
            pointer-events: none;
        }

        .lf-reg-gavel-arm {
            transform-origin: 205px 96px;
            animation: lfRegGavelStrike 1.5s cubic-bezier(0.4, 0, 0.2, 1) infinite;
        }

        .lf-reg-gavel-sparks {
            transform-origin: 158px 112px;
            animation: lfRegGavelImpactPop 1.5s ease-out infinite;
        }

        .lf-reg-title {
            font-family: var(--font-display);
            font-size: 20px;
            font-weight: 800;
            color: var(--text-dark);
            letter-spacing: -0.02em;
            line-height: 1.3;
            margin-bottom: 6px;
        }

        .lf-reg-subtitle {
            font-size: 13px;
            color: var(--text-muted);
            margin-bottom: 20px;
            line-height: 1.45;
        }

        .lf-reg-progress-track {
            width: 100%;
            height: 6px;
            border-radius: 999px;
            background: #f1f5f9;
            overflow: hidden;
            margin-bottom: 20px;
        }

        .lf-reg-progress-fill {
            width: 10%;
            height: 100%;
            border-radius: 999px;
            background: #0f766e;
            transition: width 0.55s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .lf-reg-steps {
            list-style: none;
            text-align: left;
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 18px;
        }

        .lf-reg-step {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 9px 12px;
            border-radius: 11px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            font-size: 13px;
            font-weight: 500;
            color: #64748b;
            transition: background-color 0.25s ease, border-color 0.25s ease, color 0.25s ease;
        }

        .lf-reg-step.is-active {
            background: #f0fdfa;
            border-color: #99f6e4;
            color: #0f172a;
            font-weight: 600;
        }

        .lf-reg-step.is-done {
            background: #f0fdf4;
            border-color: #bbf7d0;
            color: #065f46;
            font-weight: 600;
        }

        .lf-reg-step-icon {
            position: relative;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            border: 2px solid #cbd5e1;
            background: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: background-color 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
        }

        .lf-reg-step-icon i {
            font-size: 10px;
            color: #ffffff;
            opacity: 0;
            transform: scale(0.5);
            transition: opacity 0.2s ease, transform 0.2s ease;
        }

        .lf-reg-step.is-active .lf-reg-step-icon {
            border-color: #0f766e;
            box-shadow: 0 0 0 4px rgba(15, 118, 110, 0.14);
        }

        .lf-reg-step.is-active .lf-reg-step-icon::after {
            content: '';
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #0f766e;
            animation: lfRegStepPulse 1s ease-in-out infinite;
        }

        .lf-reg-step.is-done .lf-reg-step-icon {
            background: #10b981;
            border-color: #10b981;
            box-shadow: none;
        }

        .lf-reg-step.is-done .lf-reg-step-icon::after {
            display: none;
        }

        .lf-reg-step.is-done .lf-reg-step-icon i {
            opacity: 1;
            transform: scale(1);
        }

        .lf-reg-note {
            font-size: 12px;
            color: #64748b;
            font-weight: 500;
        }

        @keyframes lfRegOrbit {
            0%   { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @keyframes lfRegPulse {
            0%   { transform: scale(0.92); opacity: 0.7; }
            70%  { transform: scale(1.12); opacity: 0; }
            100% { transform: scale(1.12); opacity: 0; }
        }

        @keyframes lfRegStepPulse {
            0%, 100% { transform: scale(0.85); opacity: 0.65; }
            50%      { transform: scale(1.15); opacity: 1; }
        }

        @keyframes lfRegGavelStrike {
            0%, 18%  { transform: rotate(22deg); }
            34%      { transform: rotate(-16deg); }
            42%      { transform: rotate(-12deg); }
            50%      { transform: rotate(-16deg); }
            72%, 100%{ transform: rotate(22deg); }
        }

        @keyframes lfRegGavelImpactPop {
            0%, 30%  { opacity: 0; transform: scale(0.6); }
            35%      { opacity: 1; transform: scale(1.08); }
            46%      { opacity: 0; transform: scale(1.25); }
            51%      { opacity: 0.9; transform: scale(1.05); }
            64%, 100%{ opacity: 0; transform: scale(1.25); }
        }

        @media (prefers-reduced-motion: reduce) {
            .lf-reg-pulse-ring,
            .lf-reg-orbit-svg,
            .lf-reg-gavel-arm,
            .lf-reg-gavel-sparks,
            .lf-reg-step.is-active .lf-reg-step-icon::after {
                animation: none !important;
            }
            .lf-reg-gavel-sparks {
                opacity: 0 !important;
            }
        }
    </style>
</head>
<body>
    <header class="top-bar">
        <div class="top-bar-inner">
            <a href="/" class="brand">
                @include('partials._header_brand_mark')
                <span class="brand-text">Legals Forum</span>
            </a>
            <div class="top-bar-actions">
                <a href="javascript:void(0)" onclick="handleGoBack()" class="btn-outline" title="Go back to previous page">
                    <i class="fa-solid fa-arrow-left" style="font-size: 12px;"></i>
                    <span>Back</span>
                </a>
                <a href="{{ route('login') }}" class="btn-solid-ink">
                    Sign In <i class="fa-solid fa-arrow-right" style="font-size: 11px;"></i>
                </a>
            </div>
        </div>
    </header>

    <main class="auth-stage">
        <div class="auth-container">
            <!-- Brand Header -->
            <div class="brand-header">
                <div class="brand-header-text">
                    <h1 class="brand-name">
                        @if(function_exists('is_researcher_event_mode') && is_researcher_event_mode())
                            Researcher Registration
                        @else
                            Create an Account
                        @endif
                    </h1>
                    <p class="brand-tagline">
                        @if(function_exists('is_researcher_event_mode') && is_researcher_event_mode())
                            Join Legals Forum as a researcher &amp; get 1 month for free
                        @else
                            Join Legals Forum to download legal books &amp; search case laws
                        @endif
                    </p>
                </div>
            </div>

            <!-- Status Alerts -->
            @if (session('status'))
                <div class="status-alert">
                    <i class="fa-solid fa-circle-info"></i>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            <!-- Error Alerts -->
            @if ($errors->any())
                <div class="error-alert">
                    <i class="fa-solid fa-circle-exclamation error-icon"></i>
                    <div class="error-message">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Registration Form -->
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <input type="hidden" name="user_type" value="{{ (function_exists('is_researcher_event_mode') && is_researcher_event_mode()) ? 'researcher' : old('user_type', request('role', ($role ?? ''))) }}">

                <div class="form-grid">
                    <!-- First Name -->
                    <div class="form-group">
                        <label for="name" class="form-label">First Name</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-user input-icon"></i>
                            <input id="name" type="text" class="form-control" name="name" value="{{ old('name') }}" placeholder="John" required autocomplete="name" autofocus>
                        </div>
                    </div>

                    <!-- Last Name -->
                    <div class="form-group">
                        <label for="lname" class="form-label">Last Name</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-user-tag input-icon"></i>
                            <input id="lname" type="text" class="form-control" name="lname" value="{{ old('lname') }}" placeholder="Doe" required autocomplete="lname">
                        </div>
                    </div>

                    @php
                        $showResearcherField = (function_exists('is_researcher_event_mode') && is_researcher_event_mode()) || request('role') === 'researcher' || (isset($role) && $role === 'researcher') || old('user_type') === 'researcher';
                        $showStudentFields = !$showResearcherField && (request('role') === 'student' || (isset($role) && $role === 'student') || old('user_type') === 'student');
                    @endphp

                    @if($showResearcherField)
                    <!-- I am a... Field -->
                    <div class="form-group">
                        <label for="researcher_type" class="form-label">I am a...</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-briefcase input-icon"></i>
                            <select class="form-control" id="researcher_type" name="researcher_type" required>
                                <option value="" disabled selected>Select your profession</option>
                                @foreach($researcherTypes as $type)
                                    <option value="{{ $type->name }}" {{ old('researcher_type') == $type->name ? 'selected' : '' }}>{{ $type->name }}</option>
                                @endforeach
                                <option value="Other" {{ old('researcher_type') == 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>
                    </div>
                    @endif

                    <!-- Email Address -->
                    <div class="form-group {{ $showResearcherField ? '' : 'full-width' }}">
                        <label for="email" class="form-label">E-Mail Address</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-envelope input-icon"></i>
                            <input id="email" type="email" class="form-control" name="email" value="{{ old('email', request('email', session('pending_team_invite_email'))) }}" placeholder="john.doe@example.com" required autocomplete="email">
                        </div>
                    </div>

                    @if($showResearcherField)
                    <!-- Other Type Field (hidden by default) -->
                    <div class="form-group full-width" id="researcher-type-other-wrapper" style="display: none;">
                        <label for="researcher_type_other" class="form-label">Please specify</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-pen input-icon"></i>
                            <input id="researcher_type_other" type="text" class="form-control" name="researcher_type_other" value="{{ old('researcher_type_other') }}" placeholder="Enter your profession">
                        </div>
                    </div>
                    @endif

                    <!-- Country -->
                    <div class="form-group">
                        <label for="country" class="form-label">Country</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-earth-americas input-icon"></i>
                            <select class="form-control" id="country" name="country">
                            <option value="Afganistan">Afghanistan</option>
                            <option value="Albania">Albania</option>
                            <option value="Algeria">Algeria</option>
                            <option value="American Samoa">American Samoa</option>
                            <option value="Andorra">Andorra</option>
                            <option value="Angola">Angola</option>
                            <option value="Anguilla">Anguilla</option>
                            <option value="Antigua & Barbuda">Antigua & Barbuda</option>
                            <option value="Argentina">Argentina</option>
                            <option value="Armenia">Armenia</option>
                            <option value="Aruba">Aruba</option>
                            <option value="Australia">Australia</option>
                            <option value="Austria">Austria</option>
                            <option value="Azerbaijan">Azerbaijan</option>
                            <option value="Bahamas">Bahamas</option>
                            <option value="Bahrain">Bahrain</option>
                            <option value="Bangladesh">Bangladesh</option>
                            <option value="Barbados">Barbados</option>
                            <option value="Belarus">Belarus</option>
                            <option value="Belgium">Belgium</option>
                            <option value="Belize">Belize</option>
                            <option value="Benin">Benin</option>
                            <option value="Bermuda">Bermuda</option>
                            <option value="Bhutan">Bhutan</option>
                            <option value="Bolivia">Bolivia</option>
                            <option value="Bonaire">Bonaire</option>
                            <option value="Bosnia & Herzegovina">Bosnia & Herzegovina</option>
                            <option value="Botswana">Botswana</option>
                            <option value="Brazil">Brazil</option>
                            <option value="British Indian Ocean Ter">British Indian Ocean Ter</option>
                            <option value="Brunei">Brunei</option>
                            <option value="Bulgaria">Bulgaria</option>
                            <option value="Burkina Faso">Burkina Faso</option>
                            <option value="Burundi">Burundi</option>
                            <option value="Cambodia">Cambodia</option>
                            <option value="Cameroon">Cameroon</option>
                            <option value="Canada">Canada</option>
                            <option value="Canary Islands">Canary Islands</option>
                            <option value="Cape Verde">Cape Verde</option>
                            <option value="Cayman Islands">Cayman Islands</option>
                            <option value="Central African Republic">Central African Republic</option>
                            <option value="Chad">Chad</option>
                            <option value="Channel Islands">Channel Islands</option>
                            <option value="Chile">Chile</option>
                            <option value="China">China</option>
                            <option value="Christmas Island">Christmas Island</option>
                            <option value="Cocos Island">Cocos Island</option>
                            <option value="Colombia">Colombia</option>
                            <option value="Comoros">Comoros</option>
                            <option value="Congo">Congo</option>
                            <option value="Cook Islands">Cook Islands</option>
                            <option value="Costa Rica">Costa Rica</option>
                            <option value="Cote DIvoire">Cote DIvoire</option>
                            <option value="Croatia">Croatia</option>
                            <option value="Cuba">Cuba</option>
                            <option value="Curaco">Curacao</option>
                            <option value="Cyprus">Cyprus</option>
                            <option value="Czech Republic">Czech Republic</option>
                            <option value="Denmark">Denmark</option>
                            <option value="Djibouti">Djibouti</option>
                            <option value="Dominica">Dominica</option>
                            <option value="Dominican Republic">Dominican Republic</option>
                            <option value="East Timor">East Timor</option>
                            <option value="Ecuador">Ecuador</option>
                            <option value="Egypt">Egypt</option>
                            <option value="El Salvador">El Salvador</option>
                            <option value="Equatorial Guinea">Equatorial Guinea</option>
                            <option value="Eritrea">Eritrea</option>
                            <option value="Estonia">Estonia</option>
                            <option value="Ethiopia">Ethiopia</option>
                            <option value="Falkland Islands">Falkland Islands</option>
                            <option value="Faroe Islands">Faroe Islands</option>
                            <option value="Fiji">Fiji</option>
                            <option value="Finland">Finland</option>
                            <option value="France">France</option>
                            <option value="French Guiana">French Guiana</option>
                            <option value="French Polynesia">French Polynesia</option>
                            <option value="French Southern Ter">French Southern Ter</option>
                            <option value="Gabon">Gabon</option>
                            <option value="Gambia">Gambia</option>
                            <option value="Georgia">Georgia</option>
                            <option value="Germany">Germany</option>
                            <option value="Ghana" selected>Ghana</option>
                            <option value="Gibraltar">Gibraltar</option>
                            <option value="Great Britain">Great Britain</option>
                            <option value="Greece">Greece</option>
                            <option value="Greenland">Greenland</option>
                            <option value="Grenada">Grenada</option>
                            <option value="Guadeloupe">Guadeloupe</option>
                            <option value="Guam">Guam</option>
                            <option value="Guatemala">Guatemala</option>
                            <option value="Guinea">Guinea</option>
                            <option value="Guyana">Guyana</option>
                            <option value="Haiti">Haiti</option>
                            <option value="Hawaii">Hawaii</option>
                            <option value="Honduras">Honduras</option>
                            <option value="Hong Kong">Hong Kong</option>
                            <option value="Hungary">Hungary</option>
                            <option value="Iceland">Iceland</option>
                            <option value="Indonesia">Indonesia</option>
                            <option value="India">India</option>
                            <option value="Iran">Iran</option>
                            <option value="Iraq">Iraq</option>
                            <option value="Ireland">Ireland</option>
                            <option value="Isle of Man">Isle of Man</option>
                            <option value="Israel">Israel</option>
                            <option value="Italy">Italy</option>
                            <option value="Jamaica">Jamaica</option>
                            <option value="Japan">Japan</option>
                            <option value="Jordan">Jordan</option>
                            <option value="Kazakhstan">Kazakhstan</option>
                            <option value="Kenya">Kenya</option>
                            <option value="Kiribati">Kiribati</option>
                            <option value="Korea North">Korea North</option>
                            <option value="Korea Sout">Korea South</option>
                            <option value="Kuwait">Kuwait</option>
                            <option value="Kyrgyzstan">Kyrgyzstan</option>
                            <option value="Laos">Laos</option>
                            <option value="Latvia">Latvia</option>
                            <option value="Lebanon">Lebanon</option>
                            <option value="Lesotho">Lesotho</option>
                            <option value="Liberia">Liberia</option>
                            <option value="Libya">Libya</option>
                            <option value="Liechtenstein">Liechtenstein</option>
                            <option value="Lithuania">Lithuania</option>
                            <option value="Luxembourg">Luxembourg</option>
                            <option value="Macau">Macau</option>
                            <option value="Macedonia">Macedonia</option>
                            <option value="Madagascar">Madagascar</option>
                            <option value="Malaysia">Malaysia</option>
                            <option value="Malawi">Malawi</option>
                            <option value="Maldives">Maldives</option>
                            <option value="Mali">Mali</option>
                            <option value="Malta">Malta</option>
                            <option value="Marshall Islands">Marshall Islands</option>
                            <option value="Martinique">Martinique</option>
                            <option value="Mauritania">Mauritania</option>
                            <option value="Mauritius">Mauritius</option>
                            <option value="Mayotte">Mayotte</option>
                            <option value="Mexico">Mexico</option>
                            <option value="Midway Islands">Midway Islands</option>
                            <option value="Moldova">Moldova</option>
                            <option value="Monaco">Monaco</option>
                            <option value="Mongolia">Mongolia</option>
                            <option value="Montserrat">Montserrat</option>
                            <option value="Morocco">Morocco</option>
                            <option value="Mozambique">Mozambique</option>
                            <option value="Myanmar">Myanmar</option>
                            <option value="Nambia">Nambia</option>
                            <option value="Nauru">Nauru</option>
                            <option value="Nepal">Nepal</option>
                            <option value="Netherland Antilles">Netherland Antilles</option>
                            <option value="Netherlands">Netherlands (Holland, Europe)</option>
                            <option value="Nevis">Nevis</option>
                            <option value="New Caledonia">New Caledonia</option>
                            <option value="New Zealand">New Zealand</option>
                            <option value="Nicaragua">Nicaragua</option>
                            <option value="Niger">Niger</option>
                            <option value="Nigeria">Nigeria</option>
                            <option value="Niue">Niue</option>
                            <option value="Norfolk Island">Norfolk Island</option>
                            <option value="Norway">Norway</option>
                            <option value="Oman">Oman</option>
                            <option value="Pakistan">Pakistan</option>
                            <option value="Palau Island">Palau Island</option>
                            <option value="Palestine">Palestine</option>
                            <option value="Panama">Panama</option>
                            <option value="Papua New Guinea">Papua New Guinea</option>
                            <option value="Paraguay">Paraguay</option>
                            <option value="Peru">Peru</option>
                            <option value="Phillipines">Philippines</option>
                            <option value="Pitcairn Island">Pitcairn Island</option>
                            <option value="Poland">Poland</option>
                            <option value="Portugal">Portugal</option>
                            <option value="Puerto Rico">Puerto Rico</option>
                            <option value="Qatar">Qatar</option>
                            <option value="Republic of Montenegro">Republic of Montenegro</option>
                            <option value="Republic of Serbia">Republic of Serbia</option>
                            <option value="Reunion">Reunion</option>
                            <option value="Romania">Romania</option>
                            <option value="Russia">Russia</option>
                            <option value="Rwanda">Rwanda</option>
                            <option value="St Barthelemy">St Barthelemy</option>
                            <option value="St Eustatius">St Eustatius</option>
                            <option value="St Helena">St Helena</option>
                            <option value="St Kitts-Nevis">St Kitts-Nevis</option>
                            <option value="St Lucia">St Lucia</option>
                            <option value="St Maarten">St Maarten</option>
                            <option value="St Pierre & Miquelon">St Pierre & Miquelon</option>
                            <option value="St Vincent & Grenadines">St Vincent & Grenadines</option>
                            <option value="Saipan">Saipan</option>
                            <option value="Samoa">Samoa</option>
                            <option value="Samoa American">Samoa American</option>
                            <option value="San Marino">San Marino</option>
                            <option value="Sao Tome & Principe">Sao Tome & Principe</option>
                            <option value="Saudi Arabia">Saudi Arabia</option>
                            <option value="Senegal">Senegal</option>
                            <option value="Seychelles">Seychelles</option>
                            <option value="Sierra Leone">Sierra Leone</option>
                            <option value="Singapore">Singapore</option>
                            <option value="Slovakia">Slovakia</option>
                            <option value="Slovenia">Slovenia</option>
                            <option value="Solomon Islands">Solomon Islands</option>
                            <option value="Somalia">Somalia</option>
                            <option value="South Africa">South Africa</option>
                            <option value="Spain">Spain</option>
                            <option value="Sri Lanka">Sri Lanka</option>
                            <option value="Sudan">Sudan</option>
                            <option value="Suriname">Suriname</option>
                            <option value="Swaziland">Swaziland</option>
                            <option value="Sweden">Sweden</option>
                            <option value="Switzerland">Switzerland</option>
                            <option value="Syria">Syria</option>
                            <option value="Tahiti">Tahiti</option>
                            <option value="Taiwan">Taiwan</option>
                            <option value="Tajikistan">Tajikistan</option>
                            <option value="Tanzania">Tanzania</option>
                            <option value="Thailand">Thailand</option>
                            <option value="Togo">Togo</option>
                            <option value="Tokelau">Tokelau</option>
                            <option value="Tonga">Tonga</option>
                            <option value="Trinidad & Tobago">Trinidad & Tobago</option>
                            <option value="Tunisia">Tunisia</option>
                            <option value="Turkey">Turkey</option>
                            <option value="Turkmenistan">Turkmenistan</option>
                            <option value="Turks & Caicos Is">Turks & Caicos Is</option>
                            <option value="Tuvalu">Tuvalu</option>
                            <option value="Uganda">Uganda</option>
                            <option value="United Kingdom">United Kingdom</option>
                            <option value="Ukraine">Ukraine</option>
                            <option value="United Arab Erimates">United Arab Emirates</option>
                            <option value="United States of America">United States of America</option>
                            <option value="Uraguay">Uruguay</option>
                            <option value="Uzbekistan">Uzbekistan</option>
                            <option value="Vanuatu">Vanuatu</option>
                            <option value="Vatican City State">Vatican City State</option>
                            <option value="Venezuela">Venezuela</option>
                            <option value="Vietnam">Vietnam</option>
                            <option value="Virgin Islands (Brit)">Virgin Islands (Brit)</option>
                            <option value="Virgin Islands (USA)">Virgin Islands (USA)</option>
                            <option value="Wake Island">Wake Island</option>
                            <option value="Wallis & Futana Is">Wake Island</option>
                            <option value="Yemen">Yemen</option>
                            <option value="Zaire">Zaire</option>
                            <option value="Zambia">Zambia</option>
                            <option value="Zimbabwe">Zimbabwe</option>
                            </select>
                        </div>
                    </div>

                    <!-- Phone Number -->
                    <div class="form-group">
                        <label for="phone" class="form-label">Phone Number</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-phone input-icon"></i>
                            <input id="phone" type="text" class="form-control" name="phone" value="{{ old('phone') }}" placeholder="+233 24 000 0000" required>
                        </div>
                    </div>

                    @if($showStudentFields)
                    <!-- Institution (School) -->
                    <div class="form-group full-width">
                        <label for="institution" class="form-label">Institution (School)</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-building-columns input-icon"></i>
                            <input id="institution" type="text" class="form-control" name="institution" value="{{ old('institution') }}" placeholder="e.g. University of Ghana School of Law" required maxlength="255">
                        </div>
                    </div>

                    <!-- ID Card No. -->
                    <div class="form-group">
                        <label for="id_card_no" class="form-label">ID Card No.</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-id-card input-icon"></i>
                            <input id="id_card_no" type="text" class="form-control" name="id_card_no" value="{{ old('id_card_no') }}" placeholder="Enter student ID number" required maxlength="100">
                        </div>
                    </div>

                    <!-- Year of Completion -->
                    <div class="form-group">
                        <label for="year_of_completion" class="form-label">Year of Completion</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-calendar-check input-icon"></i>
                            <select id="year_of_completion" class="form-control" name="year_of_completion" required>
                                <option value="" disabled {{ old('year_of_completion') ? '' : 'selected' }}>Select year</option>
                                @for($yr = (int) date('Y'); $yr <= (int) date('Y') + 10; $yr++)
                                    <option value="{{ $yr }}" {{ (string) old('year_of_completion') === (string) $yr ? 'selected' : '' }}>{{ $yr }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                    @endif

                    <!-- Password -->
                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-lock input-icon"></i>
                            <input id="password" type="password" class="form-control has-toggle" name="password" placeholder="Create password" required autocomplete="new-password">
                            <button type="button" class="password-toggle" onclick="togglePasswordVisibility('password', this)" aria-label="Toggle password visibility" title="Toggle password visibility">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Confirm Password -->
                    <div class="form-group">
                        <label for="password-confirm" class="form-label">Confirm Password</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-circle-check input-icon"></i>
                            <input id="password-confirm" type="password" class="form-control has-toggle" name="password_confirmation" placeholder="Confirm password" required autocomplete="new-password">
                            <button type="button" class="password-toggle" onclick="togglePasswordVisibility('password-confirm', this)" aria-label="Toggle password visibility" title="Toggle password visibility">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-submit">
                    <span>Create Account</span>
                    <i class="fa-solid fa-user-plus" style="font-size: 13px;"></i>
                </button>
            </form>

            <div class="auth-footer">
                <div class="auth-footer-signin">
                    Already have an account? <a href="{{ route('login') }}">Sign In</a>
                </div>
                <div class="auth-return-wrap">
                    <a href="javascript:void(0)" onclick="handleGoBack()" class="auth-return-link">
                        <i class="fa-solid fa-arrow-left" style="font-size: 12px;"></i>
                        <span>Return to Previous Page</span>
                    </a>
                </div>
            </div>
        </div>
    </main>

    <!-- Interactive Account Creation Overlay -->
    <div id="lfAccountCreatingOverlay" role="status" aria-live="polite" aria-hidden="true">
        <div class="lf-reg-card">
            <div class="lf-reg-stage" aria-hidden="true">
                <div class="lf-reg-pulse-ring"></div>

                <svg class="lf-reg-orbit-svg" viewBox="0 0 112 112" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="56" cy="56" r="50" stroke="rgba(15, 118, 110, 0.14)" stroke-width="2.4"/>
                    <circle cx="56" cy="56" r="50" stroke="#0f766e" stroke-width="3.2" stroke-linecap="round" stroke-dasharray="98 216"/>
                    <circle cx="56" cy="56" r="50" stroke="#d97706" stroke-width="2.8" stroke-linecap="round" stroke-dasharray="54 260" stroke-dashoffset="-172"/>
                    <circle cx="56" cy="6" r="3.6" fill="#0f766e"/>
                </svg>

                <div class="lf-reg-medallion">
                    <svg class="lf-reg-gavel-svg" viewBox="120 34 114 108" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <ellipse cx="164" cy="134" rx="34" ry="5" fill="#cbd5e1" fill-opacity="0.7"/>
                        <rect x="134" y="121" width="60" height="12" rx="5" fill="#78350f" stroke="#161925" stroke-width="2.6"/>
                        <rect x="142" y="114" width="44" height="8" rx="3" fill="#b45309" stroke="#161925" stroke-width="2.4"/>
                        <g class="lf-reg-gavel-sparks">
                            <path d="M135 107 L127 101" stroke="#0f766e" stroke-width="2.6" stroke-linecap="round"/>
                            <path d="M142 100 L139 91" stroke="#d97706" stroke-width="2.6" stroke-linecap="round"/>
                            <path d="M186 105 L194 99" stroke="#0f766e" stroke-width="2.6" stroke-linecap="round"/>
                        </g>
                        <g class="lf-reg-gavel-arm">
                            <path d="M168 74 L222 104 C226 106, 226 112, 222 114 C219 116, 215 115, 213 113 L161 84 Z" fill="#92400e" stroke="#161925" stroke-width="2.6" stroke-linejoin="round"/>
                            <rect x="206" y="99" width="7" height="11" rx="2" transform="rotate(29 206 99)" fill="#f59e0b" stroke="#161925" stroke-width="2"/>
                            <g transform="rotate(29 162 78)">
                                <rect x="148" y="54" width="28" height="48" rx="5" fill="#7c2d12" stroke="#161925" stroke-width="2.6"/>
                                <rect x="144" y="50" width="36" height="9" rx="3.5" fill="#d97706" stroke="#161925" stroke-width="2.4"/>
                                <rect x="144" y="97" width="36" height="9" rx="3.5" fill="#d97706" stroke="#161925" stroke-width="2.4"/>
                                <rect x="148" y="74" width="28" height="8" fill="#f59e0b" stroke="#161925" stroke-width="2"/>
                            </g>
                        </g>
                    </svg>
                </div>
            </div>

            <h2 class="lf-reg-title" id="lfRegTitle">Creating your account...</h2>
            <p class="lf-reg-subtitle">Setting up your Legals Forum profile and workspace</p>

            <div class="lf-reg-progress-track">
                <div class="lf-reg-progress-fill" id="lfRegProgressFill"></div>
            </div>

            <ul class="lf-reg-steps">
                <li class="lf-reg-step" data-step="0">
                    <span class="lf-reg-step-icon"><i class="fa-solid fa-check"></i></span>
                    <span>Securing your Legals Forum profile</span>
                </li>
                <li class="lf-reg-step" data-step="1">
                    <span class="lf-reg-step-icon"><i class="fa-solid fa-check"></i></span>
                    <span>Preparing your legal research workspace</span>
                </li>
                <li class="lf-reg-step" data-step="2">
                    <span class="lf-reg-step-icon"><i class="fa-solid fa-check"></i></span>
                    <span>Sending welcome email &amp; finalizing setup</span>
                </li>
            </ul>

            <p class="lf-reg-note">Please wait — you'll be redirected automatically.</p>
        </div>
    </div>

    <script>
        function handleGoBack() {
            if (document.referrer && document.referrer.indexOf(window.location.host) !== -1) {
                window.history.back();
            } else {
                window.location.href = '/';
            }
        }

        function togglePasswordVisibility(fieldId, btn) {
            const passwordField = document.getElementById(fieldId);
            const icon = btn.querySelector('i');
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordField.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const countrySelect = document.getElementById('country');
            const phoneInput = document.getElementById('phone');
            const emailInput = document.getElementById('email');
            const registerForm = document.querySelector('form');
            const submitBtn = document.querySelector('.btn-submit');

            // Researcher Type "Other" toggle
            const researcherTypeSelect = document.getElementById('researcher_type');
            const otherWrapper = document.getElementById('researcher-type-other-wrapper');
            const otherInput = document.getElementById('researcher_type_other');

            if (researcherTypeSelect && otherWrapper) {
                function toggleOtherField() {
                    if (researcherTypeSelect.value === 'Other') {
                        otherWrapper.style.display = 'block';
                        otherWrapper.style.animation = 'slideUp 0.3s cubic-bezier(0.16, 1, 0.3, 1)';
                        if (otherInput) otherInput.required = true;
                    } else {
                        otherWrapper.style.display = 'none';
                        if (otherInput) {
                            otherInput.required = false;
                            otherInput.value = '';
                        }
                    }
                }
                researcherTypeSelect.addEventListener('change', toggleOtherField);
                // Check on page load for old() values
                toggleOtherField();
            }

            let emailTimeout = null;
            let phoneTimeout = null;
            let emailValid = true;
            let phoneValid = true;

            function setInputError(inputElement, errorMessage) {
                // Clear any existing error first
                clearInputError(inputElement);

                inputElement.style.borderColor = '#dc2626';
                inputElement.style.boxShadow = '0 0 0 3px rgba(220, 38, 38, 0.14)';
                
                const wrapper = inputElement.parentElement;
                const icon = wrapper.querySelector('.input-icon');
                if (icon) {
                    icon.style.color = '#dc2626';
                }

                const errorDiv = document.createElement('div');
                errorDiv.className = 'ajax-error-msg';
                errorDiv.style.color = '#dc2626';
                errorDiv.style.fontSize = '12px';
                errorDiv.style.marginTop = '6px';
                errorDiv.style.fontWeight = '500';
                errorDiv.style.display = 'flex';
                errorDiv.style.alignItems = 'center';
                errorDiv.style.gap = '6px';
                errorDiv.innerHTML = `<i class="fa-solid fa-circle-exclamation"></i> ${errorMessage}`;
                
                // Insert after wrapper
                wrapper.parentElement.appendChild(errorDiv);
            }

            function clearInputError(inputElement) {
                inputElement.style.borderColor = '';
                inputElement.style.boxShadow = '';
                
                const wrapper = inputElement.parentElement;
                const icon = wrapper.querySelector('.input-icon');
                if (icon) {
                    icon.style.color = '';
                }

                const parent = wrapper.parentElement;
                const existingError = parent.querySelector('.ajax-error-msg');
                if (existingError) {
                    existingError.remove();
                }
            }

            function updateSubmitBtnState() {
                if (submitBtn) {
                    if (!emailValid || !phoneValid) {
                        submitBtn.disabled = true;
                        submitBtn.style.opacity = '0.5';
                        submitBtn.style.cursor = 'not-allowed';
                    } else {
                        submitBtn.disabled = false;
                        submitBtn.style.opacity = '';
                        submitBtn.style.cursor = '';
                    }
                }
            }

            function checkEmail(emailValue) {
                if (!emailValue) {
                    setInputError(emailInput, 'Email address is required.');
                    emailValid = false;
                    updateSubmitBtnState();
                    return;
                }

                // Simple regex pre-check
                if (!emailValue.includes('@') || !emailValue.includes('.')) {
                    clearInputError(emailInput);
                    emailValid = true;
                    updateSubmitBtnState();
                    return;
                }

                fetch(`/register/check-duplicate?email=${encodeURIComponent(emailValue)}`)
                    .then(res => res.json())
                    .then(data => {
                        if (data.email_taken) {
                            setInputError(emailInput, 'This email address is already registered.');
                            emailValid = false;
                        } else {
                            clearInputError(emailInput);
                            emailValid = true;
                        }
                        updateSubmitBtnState();
                    })
                    .catch(err => console.error('Error checking email:', err));
            }

            function checkPhone(phoneValue, skipEmptyError = false) {
                if (!phoneValue) {
                    if (!skipEmptyError) {
                        setInputError(phoneInput, 'Phone number is required.');
                    } else {
                        clearInputError(phoneInput);
                    }
                    phoneValid = false;
                    updateSubmitBtnState();
                    return;
                }

                // For Ghana, only check duplicate if length is exactly 10 digits
                if (countrySelect && countrySelect.value === 'Ghana' && phoneValue.length !== 10) {
                    clearInputError(phoneInput);
                    phoneValid = true;
                    updateSubmitBtnState();
                    return;
                }

                fetch(`/register/check-duplicate?phone=${encodeURIComponent(phoneValue)}`)
                    .then(res => res.json())
                    .then(data => {
                        if (data.phone_taken) {
                            setInputError(phoneInput, 'This phone number is already registered.');
                            phoneValid = false;
                        } else {
                            clearInputError(phoneInput);
                            phoneValid = true;
                        }
                        updateSubmitBtnState();
                    })
                    .catch(err => console.error('Error checking phone:', err));
            }

            const countryPlaceholders = {
                "Afghanistan": "+93 70 000 0000",
                "Albania": "+355 67 000 0000",
                "Algeria": "+213 50 000 0000",
                "American Samoa": "+1 684 000 0000",
                "Andorra": "+376 300 000",
                "Angola": "+244 910 000 000",
                "Anguilla": "+1 264 497 0000",
                "Antigua & Barbuda": "+1 268 460 0000",
                "Argentina": "+54 9 11 0000 0000",
                "Armenia": "+374 90 000000",
                "Aruba": "+297 590 0000",
                "Australia": "+61 400 123 456",
                "Austria": "+43 660 0000000",
                "Azerbaijan": "+994 50 000 00 00",
                "Bahamas": "+1 242 300 0000",
                "Bahrain": "+973 3000 0000",
                "Bangladesh": "+880 1700 000000",
                "Barbados": "+1 246 400 0000",
                "Belarus": "+375 29 000 00 00",
                "Belgium": "+32 470 00 00 00",
                "Belize": "+501 600 0000",
                "Benin": "+229 90 000 000",
                "Bermuda": "+1 441 300 0000",
                "Bhutan": "+975 17 000 000",
                "Bolivia": "+591 700 00000",
                "Bonaire": "+599 700 0000",
                "Bosnia & Herzegovina": "+387 61 000 000",
                "Botswana": "+267 71 000 000",
                "Brazil": "+55 11 90000-0000",
                "Brunei": "+673 800 0000",
                "Bulgaria": "+359 87 000 0000",
                "Burkina Faso": "+226 70 00 00 00",
                "Burundi": "+257 71 00 00 00",
                "Cambodia": "+855 12 000 000",
                "Cameroon": "+237 600 000 000",
                "Canada": "+1 416 000 0000",
                "Cape Verde": "+238 900 00 00",
                "Cayman Islands": "+1 345 949 0000",
                "Central African Republic": "+236 70 00 00 00",
                "Chad": "+235 60 00 00 00",
                "Chile": "+56 9 0000 0000",
                "China": "+86 139 0000 0000",
                "Colombia": "+57 300 000 0000",
                "Comoros": "+269 320 00 00",
                "Congo": "+242 05 000 00 00",
                "Cook Islands": "+682 50 000",
                "Costa Rica": "+506 8000 0000",
                "Cote DIvoire": "+225 05 00 00 00",
                "Croatia": "+385 91 000 0000",
                "Cuba": "+53 5 000 0000",
                "Curaco": "+599 9 500 0000",
                "Cyprus": "+357 99 000000",
                "Czech Republic": "+420 700 000 000",
                "Denmark": "+45 20 00 00 00",
                "Djibouti": "+253 77 00 00 00",
                "Dominica": "+1 767 200 0000",
                "Dominican Republic": "+1 809 200 0000",
                "East Timor": "+670 770 0000",
                "Ecuador": "+593 90 000 0000",
                "Egypt": "+20 100 000 0000",
                "El Salvador": "+503 7000 0000",
                "Equatorial Guinea": "+240 222 000 000",
                "Eritrea": "+291 7 00 00 00",
                "Estonia": "+372 5000 0000",
                "Ethiopia": "+251 90 000 0000",
                "Falkland Islands": "+500 50000",
                "Faroe Islands": "+298 500000",
                "Fiji": "+679 900 0000",
                "Finland": "+358 40 0000000",
                "France": "+33 6 00 00 00 00",
                "French Guiana": "+594 694 00 00 00",
                "French Polynesia": "+689 87 00 00 00",
                "Gabon": "+241 06 00 00 00",
                "Gambia": "+220 700 0000",
                "Georgia": "+995 500 00 00 00",
                "Germany": "+49 150 00000000",
                "Gibraltar": "+350 50000000",
                "Greece": "+30 690 000 0000",
                "Greenland": "+299 50 00 00",
                "Grenada": "+1 473 400 0000",
                "Guadeloupe": "+590 690 00 00 00",
                "Guam": "+1 671 400 0000",
                "Guatemala": "+502 5000 0000",
                "Guinea": "+224 600 00 00 00",
                "Guyana": "+592 600 0000",
                "Haiti": "+509 30 00 0000",
                "Hawaii": "+1 808 000 0000",
                "Honduras": "+504 9000-0000",
                "Hong Kong": "+852 9000 0000",
                "Hungary": "+36 20 000 0000",
                "Iceland": "+354 800 0000",
                "India": "+91 90000 00000",
                "Indonesia": "+62 812-3456-7890",
                "Iran": "+98 900 000 0000",
                "Iraq": "+964 700 000 0000",
                "Ireland": "+353 80 000 0000",
                "Israel": "+972 50-000-0000",
                "Italy": "+39 300 000 0000",
                "Jamaica": "+1 876 900 0000",
                "Japan": "+81 90-0000-0000",
                "Jordan": "+962 7 9000 0000",
                "Kazakhstan": "+7 700 000 0000",
                "Kenya": "+254 700 000000",
                "Kuwait": "+965 9000 0000",
                "Kyrgyzstan": "+996 500 000 000",
                "Laos": "+856 20 50 000 000",
                "Latvia": "+371 20 000 000",
                "Lebanon": "+961 70 000 000",
                "Lesotho": "+266 50 000 000",
                "Liberia": "+231 77 000 000",
                "Libya": "+218 90 000 0000",
                "Liechtenstein": "+423 700 00 00",
                "Lithuania": "+370 600 00000",
                "Luxembourg": "+352 691 000 000",
                "Macau": "+853 6000 0000",
                "Macedonia": "+389 70 000 000",
                "Madagascar": "+261 32 00 000 00",
                "Malaysia": "+60 10-000 0000",
                "Malawi": "+265 99 000 0000",
                "Maldives": "+960 700-0000",
                "Mali": "+223 70 00 00 00",
                "Malta": "+356 9900 0000",
                "Marshall Islands": "+692 400 0000",
                "Mauritania": "+222 40 00 00 00",
                "Mauritius": "+230 500 0000",
                "Mexico": "+52 55 0000 0000",
                "Moldova": "+373 60 000000",
                "Monaco": "+377 6 00 00 00 00",
                "Mongolia": "+976 9000 0000",
                "Montserrat": "+1 664 491 0000",
                "Morocco": "+212 600-000000",
                "Mozambique": "+258 80 000 0000",
                "Myanmar": "+95 9 0000 0000",
                "Nambia": "+264 81 000 0000",
                "Nauru": "+674 555 0000",
                "Nepal": "+977 980-0000000",
                "Netherlands": "+31 6 00000000",
                "New Caledonia": "+687 70.00.00",
                "New Zealand": "+64 20 000 0000",
                "Nicaragua": "+505 8000 0000",
                "Niger": "+227 90 00 00 00",
                "Nigeria": "+234 803 000 0000",
                "Norway": "+47 900 00 000",
                "Oman": "+968 9000 0000",
                "Pakistan": "+92 300 0000000",
                "Palestine": "+970 59 000 0000",
                "Panama": "+507 6000-0000",
                "Papua New Guinea": "+675 7000 0000",
                "Paraguay": "+595 981 000 000",
                "Peru": "+51 900 000 00",
                "Phillipines": "+63 900 000 0000",
                "Poland": "+48 500 000 000",
                "Portugal": "+351 900 000 000",
                "Puerto Rico": "+1 787 000 0000",
                "Qatar": "+974 5000 0000",
                "Romania": "+40 700 000 000",
                "Russia": "+7 900 000-00-00",
                "Rwanda": "+250 780 000 000",
                "Saudi Arabia": "+966 50 000 0000",
                "Senegal": "+221 77 000 00 00",
                "Seychelles": "+248 2 000 000",
                "Sierra Leone": "+232 70 000000",
                "Singapore": "+65 9000 0000",
                "Slovakia": "+421 900 000 000",
                "Slovenia": "+386 40 000 000",
                "Solomon Islands": "+677 70 00000",
                "Somalia": "+252 90 000000",
                "South Africa": "+27 82 000 0000",
                "Spain": "+34 600 000 000",
                "Sri Lanka": "+94 70 000 0000",
                "Sudan": "+249 90 000 0000",
                "Suriname": "+597 800-0000",
                "Sweden": "+46 70 000 00 00",
                "Switzerland": "+41 78 000 00 00",
                "Syria": "+963 90 000 0000",
                "Taiwan": "+886 900 000 000",
                "Tanzania": "+255 700 000 000",
                "Thailand": "+66 80 000 0000",
                "Togo": "+228 90 00 00 00",
                "Tonga": "+676 70 000",
                "Trinidad & Tobago": "+1 868 400 0000",
                "Tunisia": "+216 90 000 000",
                "Turkey": "+90 500 000 00 00",
                "Uganda": "+256 700 000000",
                "Ukraine": "+380 50 000 0000",
                "United Arab Erimates": "+971 50 000 0000",
                "United Kingdom": "+44 7911 123456",
                "United States of America": "+1 202-555-0199",
                "Uraguay": "+598 90 000 000",
                "Uzbekistan": "+998 90 000 00 00",
                "Venezuela": "+58 412 000 0000",
                "Vietnam": "+84 90 000 0000",
                "Yemen": "+967 70 000 000",
                "Zambia": "+260 95 0000000",
                "Zimbabwe": "+263 77 000 0000"
            };

            if (countrySelect && phoneInput) {
                function updatePhoneConstraints() {
                    const selectedCountry = countrySelect.value;
                    if (selectedCountry === 'Ghana') {
                        phoneInput.placeholder = '0240000000';
                        phoneInput.maxLength = 10;
                        // Strip non-digits and limit to 10
                        phoneInput.value = phoneInput.value.replace(/\D/g, '').slice(0, 10);
                    } else {
                        const placeholder = countryPlaceholders[selectedCountry] || '+1 555 000 0000';
                        phoneInput.placeholder = placeholder;
                        phoneInput.removeAttribute('maxLength');
                    }
                    // Run duplicate check again since input value changes
                    checkPhone(phoneInput.value.trim(), true);
                }

                // Run on page load
                updatePhoneConstraints();

                // Run on country change
                countrySelect.addEventListener('change', updatePhoneConstraints);

                // Filter non-digits and enforce limit for Ghana
                phoneInput.addEventListener('input', function() {
                    if (countrySelect.value === 'Ghana') {
                        this.value = this.value.replace(/\D/g, '');
                        if (this.value.length > 10) {
                            this.value = this.value.slice(0, 10);
                        }
                    }
                    
                    clearTimeout(phoneTimeout);
                    phoneTimeout = setTimeout(() => {
                        checkPhone(this.value.trim());
                    }, 400);
                });

                phoneInput.addEventListener('blur', function() {
                    clearTimeout(phoneTimeout);
                    checkPhone(this.value.trim());
                });
            }

            if (emailInput) {
                emailInput.addEventListener('input', function() {
                    clearTimeout(emailTimeout);
                    emailTimeout = setTimeout(() => {
                        checkEmail(this.value.trim());
                    }, 400);
                });

                emailInput.addEventListener('blur', function() {
                    clearTimeout(emailTimeout);
                    checkEmail(this.value.trim());
                });
            }

            let isSubmitting = false;
            let stepTimers = [];
            const overlayEl = document.getElementById('lfAccountCreatingOverlay');
            const overlayTitle = document.getElementById('lfRegTitle');
            const progressFill = document.getElementById('lfRegProgressFill');
            const stepItems = overlayEl ? overlayEl.querySelectorAll('.lf-reg-step') : [];
            const firstNameInput = document.getElementById('name');

            function resetAccountCreatingOverlay() {
                stepTimers.forEach(function (t) { clearTimeout(t); });
                stepTimers = [];
                isSubmitting = false;
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.style.pointerEvents = '';
                }
                if (overlayEl) {
                    overlayEl.classList.remove('is-active');
                    overlayEl.setAttribute('aria-hidden', 'true');
                }
                if (progressFill) {
                    progressFill.style.width = '10%';
                }
                stepItems.forEach(function (item) {
                    item.classList.remove('is-active', 'is-done');
                });
            }

            function setOverlayStepState(activeIdx) {
                stepItems.forEach(function (item, idx) {
                    item.classList.remove('is-active', 'is-done');
                    if (idx < activeIdx) {
                        item.classList.add('is-done');
                    } else if (idx === activeIdx) {
                        item.classList.add('is-active');
                    }
                });
            }

            function showAccountCreatingOverlay() {
                if (!overlayEl) return;
                stepTimers.forEach(function (t) { clearTimeout(t); });
                stepTimers = [];

                const firstName = firstNameInput ? firstNameInput.value.trim() : '';
                if (overlayTitle) {
                    overlayTitle.textContent = firstName
                        ? `Creating your account, ${firstName}...`
                        : 'Creating your account...';
                }

                overlayEl.classList.add('is-active');
                overlayEl.setAttribute('aria-hidden', 'false');

                stepTimers.push(setTimeout(function () {
                    setOverlayStepState(0);
                    if (progressFill) progressFill.style.width = '28%';
                }, 60));

                stepTimers.push(setTimeout(function () {
                    setOverlayStepState(1);
                    if (progressFill) progressFill.style.width = '64%';
                }, 750));

                stepTimers.push(setTimeout(function () {
                    setOverlayStepState(2);
                    if (progressFill) progressFill.style.width = '90%';
                }, 1650));
            }

            window.addEventListener('pageshow', function (event) {
                if (event && event.persisted) {
                    resetAccountCreatingOverlay();
                }
            });

            if (registerForm) {
                registerForm.addEventListener('submit', function(e) {
                    if (!emailValid || !phoneValid) {
                        e.preventDefault();
                        alert('Please correct the duplicate registration errors before submitting.');
                        return;
                    }
                    if (isSubmitting) {
                        e.preventDefault();
                        return;
                    }
                    isSubmitting = true;
                    if (submitBtn) {
                        submitBtn.style.pointerEvents = 'none';
                        setTimeout(function () {
                            submitBtn.disabled = true;
                        }, 0);
                    }
                    showAccountCreatingOverlay();
                });
            }
        });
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
</body>
</html>
