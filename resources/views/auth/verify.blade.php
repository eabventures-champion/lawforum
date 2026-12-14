<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Verify Your Email | Legals Forum</title>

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
            --text-body: #475569;
            --text-muted: #64748b;
            --danger-color: #dc2626;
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
            z-index: 900;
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

        .brand-text {
            font-family: var(--font-display);
            font-size: 18px;
            font-weight: 800;
            color: var(--text-dark);
            letter-spacing: -0.02em;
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
        }

        .user-chip i {
            color: var(--brand-primary);
            font-size: 12px;
        }

        /* Centered Stage */
        .verify-stage {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px 18px 32px;
        }

        /* Warning Banner */
        .expiry-banner {
            background: var(--brand-tint);
            border: 1px solid var(--brand-tint-border);
            border-radius: 12px;
            padding: 12px 16px;
            margin-bottom: 16px;
            display: flex;
            gap: 10px;
            align-items: center;
            max-width: 480px;
            width: 100%;
            color: var(--brand-primary);
            font-size: 13px;
            font-weight: 600;
            line-height: 1.45;
        }

        .expiry-banner i {
            font-size: 16px;
            flex-shrink: 0;
        }

        /* Main Verify Card */
        .auth-container {
            width: 100%;
            max-width: 480px;
            background: var(--surface-white);
            border: 1px solid var(--border-light);
            border-top: 3px solid var(--brand-primary);
            border-radius: 16px;
            padding: 34px 32px 26px;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.06);
            text-align: center;
            animation: slideUp 0.35s ease;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .verify-header {
            margin-bottom: 22px;
        }

        .verify-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 56px;
            height: 56px;
            border-radius: 14px;
            background: var(--brand-tint);
            border: 1px solid var(--brand-tint-border);
            margin-bottom: 16px;
            color: var(--brand-primary);
            font-size: 22px;
        }

        .verify-title {
            font-family: var(--font-display);
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.025em;
            color: var(--text-dark);
            margin-bottom: 8px;
        }

        .verify-description {
            font-size: 14px;
            color: var(--text-body);
            line-height: 1.6;
        }

        .verify-description strong {
            color: var(--text-dark);
            font-weight: 700;
        }

        .workspace-pill {
            margin-top: 14px;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: var(--surface-muted);
            border: 1px solid var(--border-light);
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 12px;
            color: var(--text-muted);
        }

        .workspace-pill strong {
            color: var(--brand-primary);
            font-weight: 700;
            text-transform: capitalize;
        }

        .workspace-pill a {
            color: var(--text-body);
            text-decoration: underline;
            margin-left: 4px;
            font-weight: 600;
            font-size: 11.5px;
        }

        .workspace-pill a:hover {
            color: var(--brand-primary);
        }

        /* Success Alert */
        .success-alert {
            background: var(--brand-tint);
            border: 1px solid var(--brand-tint-border);
            border-radius: 10px;
            padding: 12px 14px;
            margin-bottom: 18px;
            display: flex;
            gap: 10px;
            align-items: flex-start;
            text-align: left;
        }

        .success-icon {
            color: var(--brand-primary);
            font-size: 16px;
            margin-top: 2px;
            flex-shrink: 0;
        }

        .success-message {
            font-size: 13px;
            color: var(--brand-primary);
            font-weight: 600;
            line-height: 1.45;
        }

        /* Primary CTA */
        .btn-submit {
            width: 100%;
            height: 44px;
            padding: 0 20px;
            background: var(--ink-900);
            border: 1px solid var(--ink-900);
            border-radius: 10px;
            color: #ffffff;
            font-family: var(--font-sans);
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-submit:hover {
            background: var(--brand-primary);
            border-color: var(--brand-primary);
        }

        /* Card Footer */
        .card-footer-links {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 22px;
            padding-top: 16px;
            border-top: 1px solid #f1f5f9;
            font-size: 13px;
        }

        .footer-home-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--text-muted);
            font-weight: 600;
            transition: color 0.15s ease;
        }

        .footer-home-link:hover {
            color: var(--brand-primary);
        }

        .logout-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--text-muted);
            font-size: 13px;
            font-weight: 600;
            transition: color 0.15s ease;
        }

        .logout-link:hover {
            color: var(--danger-color);
        }

        /* Solid-Color Light Modal Popup */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.5);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 18px;
            z-index: 1100;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.25s ease;
        }

        .modal-overlay.active {
            opacity: 1;
            pointer-events: auto;
        }

        .modal-card {
            background: var(--surface-white);
            border: 1px solid var(--border-light);
            border-top: 3px solid var(--brand-primary);
            border-radius: 18px;
            padding: 32px 28px 26px;
            max-width: 430px;
            width: 100%;
            text-align: center;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.18);
            transform: scale(0.95);
            transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .modal-overlay.active .modal-card {
            transform: scale(1);
        }

        .modal-badge {
            width: 60px;
            height: 60px;
            background: var(--brand-tint);
            border: 1px solid var(--brand-tint-border);
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: var(--brand-primary);
            font-size: 25px;
            margin-bottom: 18px;
        }

        .modal-title {
            font-family: var(--font-display);
            font-size: 21px;
            font-weight: 800;
            color: var(--text-dark);
            letter-spacing: -0.02em;
            margin-bottom: 10px;
        }

        .modal-message {
            font-size: 14px;
            color: var(--text-body);
            line-height: 1.6;
            margin-bottom: 24px;
        }

        .btn-modal-close {
            background: var(--ink-900);
            border: 1px solid var(--ink-900);
            color: #ffffff;
            height: 42px;
            padding: 0 28px;
            border-radius: 10px;
            font-family: var(--font-sans);
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-modal-close:hover {
            background: var(--brand-primary);
            border-color: var(--brand-primary);
        }

        @media (max-width: 560px) {
            .top-bar-inner {
                padding: 10px 16px;
            }
            .auth-container {
                padding: 26px 20px 22px;
            }
            .modal-card {
                padding: 26px 20px 22px;
            }
        }
    </style>
</head>
<body>
    @php
        $demoDurationDays = (int) \App\DemoSetting::get('demo_duration_days', 2);
    @endphp

    <!-- Fixed Solid-White Top Header -->
    <header class="top-bar">
        <div class="top-bar-inner">
            <a href="/" class="brand">
                @include('partials._header_brand_mark')
                <span class="brand-text">Legals Forum</span>
            </a>
            @auth
                <span class="user-chip">
                    <i class="fa-regular fa-user"></i>
                    <span>{{ auth()->user()->name }}</span>
                </span>
            @endauth
        </div>
    </header>

    <main class="verify-stage">
        @if (session('demo_expiry_warning'))
            <div class="expiry-banner">
                <i class="fa-solid fa-clock"></i>
                <span>{{ session('demo_expiry_warning') }}</span>
            </div>
        @endif

        <div class="auth-container">
            <div class="verify-header">
                <a href="/" style="display: inline-block;">
                    <div class="verify-icon">
                        <i class="fa-solid fa-envelope-open-text"></i>
                    </div>
                </a>
                <h1 class="verify-title">Verify Your Email</h1>
                <p class="verify-description">
                    Hi <strong>{{ auth()->user()->name }}</strong>, please confirm your email address (<strong>{{ auth()->user()->email }}</strong>) to activate your dashboard.
                </p>

                @if(auth()->user()->user_type)
                    <div class="workspace-pill">
                        <span>Selected Workspace:</span>
                        <strong>{{ auth()->user()->user_type }}</strong>
                        <a href="{{ route('account.upgrade.role') }}">Change</a>
                    </div>
                @endif
            </div>

            @if (session('success'))
                <div class="success-alert">
                    <i class="fa-solid fa-circle-check success-icon"></i>
                    <div class="success-message">{{ session('success') }}</div>
                </div>
            @endif

            @if (session('resent'))
                <div class="success-alert">
                    <i class="fa-solid fa-circle-check success-icon"></i>
                    <div class="success-message">
                        A fresh verification link has been sent to your email address ({{ auth()->user()->email }}).
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('verification.resend') }}">
                @csrf
                <button type="submit" class="btn-submit">
                    <span>Resend Verification Email</span>
                    <i class="fa-solid fa-paper-plane"></i>
                </button>
            </form>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
            <div class="card-footer-links">
                <a href="/" class="footer-home-link">
                    <i class="fa-solid fa-house"></i> Public Library
                </a>
                <a href="#" class="logout-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fa-solid fa-right-from-bracket"></i> Sign Out
                </a>
            </div>
        </div>
    </main>

    @if (session('subscription_activated') || session('payment_success'))
        <div class="modal-overlay active" id="welcomeModal">
            <div class="modal-card">
                <div class="modal-badge">
                    <i class="fa-solid fa-crown"></i>
                </div>
                <h2 class="modal-title">Payment Successful!</h2>
                <p class="modal-message">
                    {{ session('success') ?? 'Your subscription package has been activated successfully! Please confirm your email address below to activate your dashboard.' }}
                </p>
                <button type="button" class="btn-modal-close" onclick="closeWelcomeModal()">
                    <span>Got It, Verify Email</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
            </div>
        </div>
    @elseif (session('demo_activated'))
        <div class="modal-overlay active" id="welcomeModal">
            <div class="modal-card">
                <div class="modal-badge">
                    <i class="fa-solid fa-rocket"></i>
                </div>
                <h2 class="modal-title">Demo Mode Activated!</h2>
                <p class="modal-message">
                    Your free demo has been activated! You now have full access to Legals Forum for {{ $demoDurationDays }} {{ \Illuminate\Support\Str::plural('day', $demoDurationDays) }}. Please verify your email to get started.
                </p>
                <button type="button" class="btn-modal-close" onclick="closeWelcomeModal()">
                    <span>Got It, Let's Go</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
            </div>
        </div>
    @elseif (session('new_registration'))
        <div class="modal-overlay active" id="welcomeModal">
            <div class="modal-card">
                <div class="modal-badge">
                    <i class="fa-solid fa-envelope-open-text"></i>
                </div>
                <h2 class="modal-title">Account Created!</h2>
                <p class="modal-message">
                    Welcome to Legals Forum! Your account has been registered successfully. We have sent a verification email to your address. Please check your inbox and click the activation link to verify your account.
                </p>
                <button type="button" class="btn-modal-close" onclick="closeWelcomeModal()">
                    <span>Got It, Thanks</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
            </div>
        </div>
    @endif

    <script>
        function closeWelcomeModal() {
            var modal = document.getElementById('welcomeModal');
            if (modal) {
                modal.classList.remove('active');
                setTimeout(function () {
                    modal.remove();
                }, 260);
            }
        }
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
