<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Get Started | Legals Forum</title>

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
            background-color: #e4ecef;
            background-image:
                repeating-linear-gradient(
                    45deg,
                    rgba(15, 118, 110, 0.045) 0px,
                    rgba(15, 118, 110, 0.045) 1px,
                    transparent 1px,
                    transparent 7px
                ),
                repeating-linear-gradient(
                    -45deg,
                    rgba(15, 23, 42, 0.04) 0px,
                    rgba(15, 23, 42, 0.04) 1px,
                    transparent 1px,
                    transparent 7px
                ),
                repeating-linear-gradient(
                    0deg,
                    rgba(255, 255, 255, 0.32) 0px,
                    rgba(255, 255, 255, 0.32) 1px,
                    transparent 1px,
                    transparent 4px
                ),
                repeating-linear-gradient(
                    90deg,
                    rgba(15, 23, 42, 0.025) 0px,
                    rgba(15, 23, 42, 0.025) 1px,
                    transparent 1px,
                    transparent 4px
                ),
                radial-gradient(circle at 12% 18%, rgba(15, 118, 110, 0.11) 0%, transparent 45%),
                radial-gradient(circle at 88% 82%, rgba(22, 25, 37, 0.08) 0%, transparent 48%);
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
            max-width: 1120px;
            margin: 0 auto;
            padding: 14px 28px;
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
            padding: 9px 16px;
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
            border-color: var(--border-light-hover);
        }

        .btn-solid-ink {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 18px;
            border-radius: 8px;
            border: 1px solid var(--ink-900);
            background: var(--ink-900);
            color: #ffffff;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .btn-solid-ink:hover {
            background: var(--brand-primary);
            border-color: var(--brand-primary);
        }

        /* ====== EXECUTIVE HERO BANNER (LAW LIBRARY PHOTO + SOLID SCRIM) ====== */
        .portal-banner {
            position: relative;
            background-color: var(--ink-900);
            background-size: cover;
            background-position: center;
            color: #ffffff;
            padding: 52px 28px 60px;
            border-bottom: 1px solid #2a3044;
        }

        .portal-banner::before {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(22, 25, 37, 0.78);
            pointer-events: none;
        }

        .portal-banner-inner {
            position: relative;
            z-index: 2;
            max-width: 1040px;
            margin: 0 auto;
            text-align: center;
        }

        .portal-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 5px 13px;
            border-radius: 999px;
            background: #142c2a;
            border: 1px solid #1d4542;
            color: #34d399;
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 16px;
        }

        .portal-banner h1 {
            font-family: var(--font-display);
            font-size: clamp(28px, 3.6vw, 40px);
            font-weight: 800;
            letter-spacing: -0.025em;
            line-height: 1.18;
            color: #ffffff;
            margin-bottom: 12px;
        }

        .portal-banner p {
            font-size: 15.5px;
            color: #b4bcd0;
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.6;
        }

        /* ====== MAIN ROLE SELECTION GRID ====== */
        .main-wrap {
            flex: 1;
            max-width: 1040px;
            width: 100%;
            margin: 0 auto;
            padding: 44px 28px 60px;
        }

        .options-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 22px;
            margin-bottom: 36px;
        }

        .card-form {
            display: flex;
            width: 100%;
        }

        .role-card {
            background: var(--surface-white);
            border: 1px solid rgba(15, 23, 42, 0.10);
            border-radius: 16px;
            padding: 28px;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            text-align: left;
            width: 100%;
            cursor: pointer;
            font-family: inherit;
            color: var(--text-dark);
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.06);
            transition: border-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
            position: relative;
        }

        button.role-card:hover,
        a.role-card:hover {
            border-color: var(--brand-primary);
            transform: translateY(-3px);
            box-shadow: 0 14px 32px rgba(15, 23, 42, 0.08);
        }

        .role-card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            margin-bottom: 18px;
            gap: 12px;
        }

        .role-icon-group {
            display: inline-flex;
            align-items: center;
            gap: 12px;
        }

        .role-icon {
            width: 46px;
            height: 46px;
            border-radius: 11px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            flex-shrink: 0;
        }

        .role-guest .role-icon      { background: #dcfce7; color: #15803d; }
        .role-student .role-icon    { background: #dbeafe; color: #1d4ed8; }
        .role-lawyer .role-icon     { background: #ecfdf5; color: #065f46; }
        .role-researcher .role-icon { background: #f3e8ff; color: #7e22ce; }

        .role-tier-pill {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 4px 10px;
            border-radius: 6px;
            white-space: nowrap;
        }

        .tier-guest      { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
        .tier-student    { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
        .tier-lawyer     { background: #f0fdfa; color: #065f46; border: 1px solid #a7f3d0; }
        .tier-researcher { background: #faf5ff; color: #7e22ce; border: 1px solid #e9d5ff; }

        .coming-soon-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #f0fdfa;
            color: #065f46;
            border: 1px solid #a7f3d0;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 6px;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .role-title {
            font-family: var(--font-display);
            font-size: 19px;
            font-weight: 800;
            color: var(--text-dark);
            letter-spacing: -0.015em;
            margin-bottom: 8px;
        }

        .role-desc {
            font-size: 14px;
            color: var(--text-body);
            line-height: 1.6;
            margin-bottom: 20px;
            flex: 1;
        }

        .role-perks {
            list-style: none;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 22px;
        }

        .role-perks li {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-body);
            background: var(--surface-muted);
            border: 1px solid var(--border-light);
            padding: 4px 10px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .role-perks li i {
            color: var(--brand-primary);
            font-size: 10px;
        }

        .role-action {
            width: 100%;
            padding-top: 16px;
            border-top: 1px solid var(--surface-subtle);
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 13.5px;
            font-weight: 700;
            color: var(--brand-primary);
        }

        .role-action i {
            transition: transform 0.2s ease;
        }

        button.role-card:hover .role-action i,
        a.role-card:hover .role-action i {
            transform: translateX(4px);
        }

        /* Coming Soon Disabled Card */
        .role-card.card-disabled {
            background: rgba(255, 255, 255, 0.84);
            border-color: rgba(15, 23, 42, 0.08);
            opacity: 0.78;
            cursor: not-allowed;
        }

        .role-card.card-disabled .role-action {
            color: var(--text-muted);
        }

        /* ====== TRUST STRIP & SIGN-IN FOOTER ====== */
        .trust-strip {
            background: var(--surface-white);
            border: 1px solid rgba(15, 23, 42, 0.10);
            border-radius: 14px;
            padding: 20px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.06);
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

        @media (max-width: 768px) {
            .top-bar-inner {
                padding: 12px 18px;
            }
            .portal-banner {
                padding: 36px 18px 42px;
            }
            .main-wrap {
                padding: 28px 18px 44px;
            }
            .options-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }
            .role-card {
                padding: 22px;
            }
            .trust-strip {
                flex-direction: column;
                align-items: flex-start;
            }
            .btn-outline span {
                display: none;
            }
        }
    </style>
</head>
<body>
    @php
        $targetUrl = request('redirect_to') ?: request('redirect') ?: session('url.intended') ?: ($redirectTo ?? null);
        $redirParam = $targetUrl ? '&redirect_to=' . urlencode($targetUrl) : '';
        $studentRegEnabled = \App\RegistrationSetting::get('student_registration_enabled', '1') === '1';
        $lawyerRegEnabled = \App\RegistrationSetting::get('lawyer_registration_enabled', '1') === '1';
        $researcherRegEnabled = \App\RegistrationSetting::get('researcher_registration_enabled', '1') === '1';

        $heroSlides = \App\Http\Controllers\Admin\HomepageSettingController::getHeroSlides();
        $bannerImg = !empty($heroSlides[0]['image']) ? asset($heroSlides[0]['image']) : asset('images/hero/hero-library.jpg');
    @endphp

    <!-- Top Solid White Header -->
    <header class="top-bar">
        <div class="top-bar-inner">
            <a href="/" class="brand">
                @include('partials._header_brand_mark')
                <span class="brand-text">Legals Forum</span>
            </a>
            <div class="top-bar-actions">
                <a href="/" class="btn-outline" onclick="event.preventDefault(); if (typeof window.lfNavigateBack === 'function') { window.lfNavigateBack(); } else { try { var r = document.referrer || ''; if (window.history.length > 1 && r && new URL(r, window.location.origin).origin === window.location.origin && r !== window.location.href) { window.history.back(); return; } } catch (e) {} window.location.href = '/'; }" title="Go back to previous page">
                    <i class="fa-solid fa-arrow-left" style="font-size: 12px;"></i>
                    <span>Back</span>
                </a>
                <button type="button" onclick="openLoginModal()" class="btn-solid-ink">
                    Sign In <i class="fa-solid fa-arrow-right" style="font-size: 11px;"></i>
                </button>
            </div>
        </div>
    </header>

    <!-- Executive Dark-Ink Banner -->
    <section class="portal-banner" style="background-image: url('{{ $bannerImg }}');">
        <div class="portal-banner-inner">
            <h1>Choose How You'd Like to Get Started</h1>
            <p>Select your access profile below to enter Ghana's comprehensive legal research workspace — statutes, court judgments, and constitutional instruments.</p>
        </div>
    </section>

    <!-- Main Role Selection Cards -->
    <main class="main-wrap">
        <div class="options-grid">
            <!-- 1. Guest Card -->
            <form action="/set-guest-access" method="POST" class="card-form">
                @csrf
                <input type="hidden" name="source" value="get_started">
                @if($targetUrl)
                    <input type="hidden" name="redirect_to" value="{{ $targetUrl }}">
                @endif
                <button type="submit" class="role-card role-guest">
                    <div class="role-card-top">
                        <span class="role-icon"><i class="fa-solid fa-user-secret"></i></span>
                        <span class="role-tier-pill tier-guest">Instant Preview</span>
                    </div>
                    <h2 class="role-title">Continue as Guest</h2>
                    <p class="role-desc">Browse the platform immediately with preview access to constitutions and legal resources. No account required.</p>
                    <ul class="role-perks">
                        <li><i class="fa-solid fa-check"></i> No Registration</li>
                        <li><i class="fa-solid fa-check"></i> Quick Search</li>
                    </ul>
                    <div class="role-action">
                        <span>Enter as Guest</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </div>
                </button>
            </form>

            <!-- 2. Student Card -->
            @if($studentRegEnabled)
            <a href="/register?role=student{{ $redirParam }}" class="role-card role-student">
                <div class="role-card-top">
                    <span class="role-icon"><i class="fa-solid fa-graduation-cap"></i></span>
                    <span class="role-tier-pill tier-student">Academic</span>
                </div>
                <h2 class="role-title">Sign Up as a Student</h2>
                <p class="role-desc">Access student discounts and tailored legal resources designed for LLB coursework, exams, and thesis research.</p>
                <ul class="role-perks">
                    <li><i class="fa-solid fa-check"></i> Student Plans</li>
                    <li><i class="fa-solid fa-check"></i> Case Citations &amp; Notes</li>
                </ul>
                <div class="role-action">
                    <span>Register as Student</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </div>
            </a>
            @else
            <div class="role-card role-student card-disabled" title="Student registration is coming soon">
                <div class="role-card-top">
                    <span class="role-icon"><i class="fa-solid fa-graduation-cap"></i></span>
                    <span class="coming-soon-badge"><i class="fa-regular fa-clock"></i> Coming Soon</span>
                </div>
                <h2 class="role-title">Sign Up as a Student</h2>
                <p class="role-desc">Access student discounts and tailored legal resources designed for LLB coursework, exams, and thesis research.</p>
                <ul class="role-perks">
                    <li><i class="fa-solid fa-check"></i> Student Plans</li>
                    <li><i class="fa-solid fa-check"></i> Case Citations &amp; Notes</li>
                </ul>
                <div class="role-action">
                    <span>Registration Opening Soon</span>
                    <i class="fa-solid fa-lock"></i>
                </div>
            </div>
            @endif

            <!-- 3. Lawyer Card -->
            @if($lawyerRegEnabled)
            <a href="/register?role=lawyer{{ $redirParam }}" class="role-card role-lawyer">
                <div class="role-card-top">
                    <span class="role-icon"><i class="fa-solid fa-gavel"></i></span>
                    <span class="role-tier-pill tier-lawyer">Practitioner</span>
                </div>
                <h2 class="role-title">Sign Up as a Lawyer</h2>
                <p class="role-desc">Full chambers-grade access to consolidated legislation, Supreme Court and High Court judgments, bookmarks, and team collaboration.</p>
                <ul class="role-perks">
                    <li><i class="fa-solid fa-check"></i> Full Case Law</li>
                    <li><i class="fa-solid fa-check"></i> Team Workspace</li>
                </ul>
                <div class="role-action">
                    <span>Register as Lawyer</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </div>
            </a>
            @else
            <div class="role-card role-lawyer card-disabled" title="Lawyer registration is coming soon">
                <div class="role-card-top">
                    <span class="role-icon"><i class="fa-solid fa-gavel"></i></span>
                    <span class="coming-soon-badge"><i class="fa-regular fa-clock"></i> Coming Soon</span>
                </div>
                <h2 class="role-title">Sign Up as a Lawyer</h2>
                <p class="role-desc">Full chambers-grade access to consolidated legislation, Supreme Court and High Court judgments, bookmarks, and team collaboration.</p>
                <ul class="role-perks">
                    <li><i class="fa-solid fa-check"></i> Full Case Law</li>
                    <li><i class="fa-solid fa-check"></i> Team Workspace</li>
                </ul>
                <div class="role-action">
                    <span>Registration Opening Soon</span>
                    <i class="fa-solid fa-lock"></i>
                </div>
            </div>
            @endif

            <!-- 4. Researcher Card -->
            @if($researcherRegEnabled)
            <a href="/register?role=researcher{{ $redirParam }}" class="role-card role-researcher">
                <div class="role-card-top">
                    <span class="role-icon"><i class="fa-solid fa-microscope"></i></span>
                    <span class="role-tier-pill tier-researcher">Research</span>
                </div>
                <h2 class="role-title">Sign Up as a Researcher</h2>
                <p class="role-desc">Deep access to historical Pre-1992 enactments, international constitutions, PDF library, and cross-referenced research tools.</p>
                <ul class="role-perks">
                    <li><i class="fa-solid fa-check"></i> Full Archives</li>
                    <li><i class="fa-solid fa-check"></i> PDF &amp; Word Exports</li>
                </ul>
                <div class="role-action">
                    <span>Register as Researcher</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </div>
            </a>
            @else
            <div class="role-card role-researcher card-disabled" title="Researcher registration is coming soon">
                <div class="role-card-top">
                    <span class="role-icon"><i class="fa-solid fa-microscope"></i></span>
                    <span class="coming-soon-badge"><i class="fa-regular fa-clock"></i> Coming Soon</span>
                </div>
                <h2 class="role-title">Sign Up as a Researcher</h2>
                <p class="role-desc">Deep access to historical Pre-1992 enactments, international constitutions, PDF library, and cross-referenced research tools.</p>
                <ul class="role-perks">
                    <li><i class="fa-solid fa-check"></i> Full Archives</li>
                    <li><i class="fa-solid fa-check"></i> PDF &amp; Word Exports</li>
                </ul>
                <div class="role-action">
                    <span>Registration Opening Soon</span>
                    <i class="fa-solid fa-lock"></i>
                </div>
            </div>
            @endif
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
            Already have a Legals Forum account?
            <a href="javascript:void(0)" onclick="openLoginModal()">Sign In</a>
        </div>
    </main>

    @include('partials._premium_guest_gate')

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
