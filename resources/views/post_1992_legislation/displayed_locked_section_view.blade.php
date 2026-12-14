<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $searchText = $searchText ?? request()->get('search_text', '');
        $actTitle = $allPost1992Article['post_act'] ?? $allPost1992Article['regulation_title'] ?? $allPost1992Article['constitutional_act'] ?? $allPost1992Article['executive_act'] ?? $allPost1992Article['act_title'] ?? $allPost1992Article['title'] ?? 'Legal Document';
        $sectionTitle = $allPost1992Article['section'] ?? 'Section Locked';
    @endphp

    <title>{{ $sectionTitle }} — Locked Preview — Legals Forum</title>

    <!-- Favicons -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('logo/favicon/apple-touch-icon.png') }}?v=gavel">
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo/favicon/favicon.svg') }}?v=gavel">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('logo/favicon/favicon-32x32.png') }}?v=gavel">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('logo/favicon/favicon-16x16.png') }}?v=gavel">

    <!-- Google Fonts -->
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
            --font-sans: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            --font-display: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-sans);
            background-color: var(--surface-muted);
            color: var(--text-dark);
            min-height: 100vh;
            padding-top: 66px;
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* Solid White Fixed Header */
        .gate-header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            width: 100%;
            background: var(--surface-white);
            border-bottom: 1px solid var(--border-light);
            z-index: 1000;
        }

        .gate-header-inner {
            max-width: 1120px;
            margin: 0 auto;
            padding: 13px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .gate-logo {
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .logo-text {
            font-family: var(--font-display);
            font-size: 18px;
            font-weight: 800;
            color: var(--text-dark);
            letter-spacing: -0.02em;
        }

        .gate-header-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-nav-back {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 15px;
            border-radius: 9px;
            background: var(--surface-white);
            border: 1px solid var(--border-light);
            color: var(--text-dark);
            font-size: 13.5px;
            font-weight: 600;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .btn-nav-back:hover {
            background: var(--surface-muted);
            border-color: var(--border-input);
        }

        .btn-nav-login {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 16px;
            border-radius: 9px;
            background: var(--ink-900);
            border: 1px solid var(--ink-900);
            color: #ffffff;
            font-size: 13.5px;
            font-weight: 600;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .btn-nav-login:hover {
            background: var(--brand-primary);
            border-color: var(--brand-primary);
        }

        /* Main Stage */
        .gate-main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px 56px;
        }

        .gate-card {
            width: 100%;
            max-width: 820px;
            background: var(--surface-white);
            border: 1px solid var(--border-light);
            border-top: 3px solid var(--brand-primary);
            border-radius: 18px;
            padding: 40px 38px 32px;
            box-shadow: 0 14px 36px rgba(15, 23, 42, 0.06);
            text-align: center;
        }

        .gate-top-badge-row {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .lock-icon-wrap {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: #f0fdfa;
            border: 1px solid #a7f3d0;
            color: #0d645d;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .gate-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 6px 14px;
            border-radius: 999px;
            background: #f0fdfa;
            border: 1px solid #a7f3d0;
            color: #065f46;
            font-size: 11.5px;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .gate-title {
            font-family: var(--font-display);
            font-size: clamp(1.35rem, 2.5vw, 1.85rem);
            font-weight: 800;
            color: var(--text-dark);
            letter-spacing: -0.025em;
            line-height: 1.25;
            margin: 0 auto 14px;
            max-width: 680px;
        }

        .gate-act-meta {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 14px;
            border-radius: 9px;
            background: var(--brand-tint);
            border: 1px solid var(--brand-tint-border);
            color: var(--brand-primary);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.02em;
            margin-bottom: 18px;
            max-width: 100%;
        }

        .gate-act-meta span {
            overflow-wrap: anywhere;
        }

        .gate-desc {
            font-size: 14.5px;
            line-height: 1.65;
            color: var(--text-body);
            max-width: 600px;
            margin: 0 auto 28px;
        }

        .gate-desc strong {
            color: var(--text-dark);
            font-weight: 700;
        }

        /* Role Signup Grid */
        .roles-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 28px;
            text-align: left;
        }

        .role-card {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 16px;
            background: var(--surface-white);
            border: 1px solid var(--border-light);
            border-radius: 14px;
            padding: 20px 18px;
            transition: border-color 0.18s ease, box-shadow 0.18s ease, transform 0.18s ease, background-color 0.18s ease;
        }

        a.role-card:hover {
            border-color: var(--brand-primary);
            background: var(--brand-tint);
            box-shadow: 0 10px 24px rgba(15, 118, 110, 0.10);
            transform: translateY(-2px);
        }

        a.role-card.featured {
            border: 1.5px solid var(--brand-primary);
            box-shadow: 0 8px 22px rgba(15, 118, 110, 0.08);
        }

        .role-featured-tag {
            position: absolute;
            top: -10px;
            right: 14px;
            background: var(--brand-primary);
            color: #ffffff;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            padding: 3px 9px;
            border-radius: 999px;
        }

        .role-card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .role-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            flex-shrink: 0;
        }

        .role-student .role-icon {
            background: #eff6ff;
            color: #2563eb;
            border: 1px solid #dbeafe;
        }

        .role-lawyer .role-icon {
            background: #f0fdfa;
            color: #0f766e;
            border: 1px solid #ccfbf1;
        }

        .role-researcher .role-icon {
            background: #f5f3ff;
            color: #7c3aed;
            border: 1px solid #ede9fe;
        }

        .role-name {
            font-family: var(--font-display);
            font-size: 15.5px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 6px;
            line-height: 1.3;
        }

        .role-subtitle {
            font-size: 12.5px;
            line-height: 1.5;
            color: var(--text-muted);
        }

        .role-btn-text {
            display: inline-flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding-top: 12px;
            border-top: 1px solid #f1f5f9;
            font-size: 13px;
            font-weight: 700;
            color: var(--brand-primary);
        }

        a.role-card:hover .role-btn-text {
            color: var(--brand-primary-hover);
        }

        a.role-card:hover .role-btn-text i {
            transform: translateX(3px);
        }

        .role-btn-text i {
            font-size: 12px;
            transition: transform 0.15s ease;
        }

        /* Disabled / Coming Soon Card */
        .role-card.card-disabled {
            background: var(--surface-muted);
            border: 1px dashed var(--border-input);
            cursor: not-allowed;
        }

        .role-card.card-disabled .role-icon {
            background: #ffffff;
            color: #94a3b8;
            border: 1px solid var(--border-light);
        }

        .role-card.card-disabled .role-name {
            color: var(--text-body);
        }

        .role-card.card-disabled .role-btn-text {
            border-top-color: var(--border-light);
        }

        .coming-soon-badge-sm {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 999px;
            background: #f0fdfa;
            border: 1px solid #a7f3d0;
            color: #065f46;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .pulse-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #0d645d;
            display: inline-block;
        }

        /* Footer Row */
        .gate-footer-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding-top: 22px;
            border-top: 1px solid var(--border-light);
            flex-wrap: wrap;
        }

        .gate-back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 13.5px;
            font-weight: 600;
            color: var(--text-body);
            transition: color 0.15s ease;
        }

        .gate-back-link:hover {
            color: var(--brand-primary);
        }

        .gate-login-prompt {
            font-size: 13.5px;
            color: var(--text-muted);
        }

        .gate-login-prompt a {
            color: var(--brand-primary);
            font-weight: 700;
            margin-left: 4px;
        }

        .gate-login-prompt a:hover {
            color: var(--brand-primary-hover);
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .gate-header-inner {
                padding: 12px 16px;
            }
            .gate-main {
                padding: 24px 14px 40px;
            }
            .gate-card {
                padding: 28px 18px 24px;
                border-radius: 14px;
            }
            .roles-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }
            .gate-footer-actions {
                flex-direction: column;
                align-items: center;
                text-align: center;
                gap: 12px;
            }
        }
    </style>
</head>
<body>

    <!-- STICKY HEADER -->
    <header class="gate-header">
        <div class="gate-header-inner">
            <a href="/" class="gate-logo">
                @include('partials._header_brand_mark')
                <span class="logo-text">Legals Forum</span>
            </a>

            <div class="gate-header-actions">
                @if(!empty($searchText))
                    <a href="{{ url('main_home_search') }}?search_text={{ urlencode($searchText) }}" class="btn-nav-back">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span>Search</span>
                    </a>
                @else
                    <a href="/" class="btn-nav-back">
                        <i class="fa-solid fa-house"></i>
                        <span>Home</span>
                    </a>
                @endif
                <a href="/login" class="btn-nav-login">
                    <i class="fa-solid fa-right-to-bracket"></i>
                    <span>Log In</span>
                </a>
            </div>
        </div>
    </header>

    <!-- MAIN GATE HERO -->
    <main class="gate-main">
        <div class="gate-card">

            <div class="gate-top-badge-row">
                <div class="lock-icon-wrap">
                    <i class="fa-solid fa-lock"></i>
                </div>
                <div class="gate-badge">
                    <i class="fa-solid fa-crown"></i>
                    <span>Guest Preview Limit Reached</span>
                </div>
            </div>

            <h1 class="gate-title">
                {{ !empty($sectionTitle) ? $sectionTitle . ' is Locked' : 'Section Locked for Guest Users' }}
            </h1>

            <div class="gate-act-meta">
                <i class="fa-solid fa-file-shield"></i>
                <span>{{ $actTitle }}</span>
            </div>

            <p class="gate-desc">
                Guest access includes the first <strong>3 preview sections</strong> of every enactment. To unlock <strong>{{ $sectionTitle }}</strong> and explore the full legal library, create an account below.
            </p>

            <!-- ROLE SIGNUP CARDS -->
            <div class="roles-grid">
                @php
                    $studentRegEnabled = \App\RegistrationSetting::get('student_registration_enabled', '1') === '1';
                    $lawyerRegEnabled = \App\RegistrationSetting::get('lawyer_registration_enabled', '1') === '1';
                    $researcherRegEnabled = \App\RegistrationSetting::get('researcher_registration_enabled', '1') === '1';
                @endphp

                <!-- Student -->
                @if($studentRegEnabled)
                <a href="/register?role=student" class="role-card role-student">
                    <div>
                        <div class="role-card-head" style="margin-bottom: 12px;">
                            <div class="role-icon">
                                <i class="fa-solid fa-graduation-cap"></i>
                            </div>
                        </div>
                        <div class="role-name">Student Account</div>
                        <div class="role-subtitle">Academic research, course readings &amp; case studies</div>
                    </div>
                    <div class="role-btn-text">
                        <span>Sign Up</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </div>
                </a>
                @else
                <div class="role-card role-student card-disabled" title="Student registration is coming soon">
                    <div>
                        <div class="role-card-head" style="margin-bottom: 12px;">
                            <div class="role-icon">
                                <i class="fa-solid fa-graduation-cap"></i>
                            </div>
                        </div>
                        <div class="role-name">Student Account</div>
                        <div class="role-subtitle">Academic research, course readings &amp; case studies</div>
                    </div>
                    <div class="role-btn-text">
                        <span class="coming-soon-badge-sm"><span class="pulse-dot"></span>Coming Soon</span>
                    </div>
                </div>
                @endif

                <!-- Lawyer / Practitioner (Featured) -->
                @if($lawyerRegEnabled)
                <a href="/register?role=lawyer" class="role-card role-lawyer featured">
                    <span class="role-featured-tag">Popular</span>
                    <div>
                        <div class="role-card-head" style="margin-bottom: 12px;">
                            <div class="role-icon">
                                <i class="fa-solid fa-scale-balanced"></i>
                            </div>
                        </div>
                        <div class="role-name">Legal Practitioner</div>
                        <div class="role-subtitle">Full law library, judgment citations &amp; advanced research</div>
                    </div>
                    <div class="role-btn-text">
                        <span>Join as Lawyer</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </div>
                </a>
                @else
                <div class="role-card role-lawyer card-disabled" title="Lawyer registration is coming soon">
                    <div>
                        <div class="role-card-head" style="margin-bottom: 12px;">
                            <div class="role-icon">
                                <i class="fa-solid fa-scale-balanced"></i>
                            </div>
                        </div>
                        <div class="role-name">Legal Practitioner</div>
                        <div class="role-subtitle">Full law library, judgment citations &amp; advanced research</div>
                    </div>
                    <div class="role-btn-text">
                        <span class="coming-soon-badge-sm"><span class="pulse-dot"></span>Coming Soon</span>
                    </div>
                </div>
                @endif

                <!-- Researcher -->
                @if($researcherRegEnabled)
                <a href="/register?role=researcher" class="role-card role-researcher">
                    <div>
                        <div class="role-card-head" style="margin-bottom: 12px;">
                            <div class="role-icon">
                                <i class="fa-solid fa-microscope"></i>
                            </div>
                        </div>
                        <div class="role-name">Researcher</div>
                        <div class="role-subtitle">Historical Acts, amendments &amp; legal publications</div>
                    </div>
                    <div class="role-btn-text">
                        <span>Sign Up</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </div>
                </a>
                @else
                <div class="role-card role-researcher card-disabled" title="Researcher registration is coming soon">
                    <div>
                        <div class="role-card-head" style="margin-bottom: 12px;">
                            <div class="role-icon">
                                <i class="fa-solid fa-microscope"></i>
                            </div>
                        </div>
                        <div class="role-name">Researcher</div>
                        <div class="role-subtitle">Historical Acts, amendments &amp; legal publications</div>
                    </div>
                    <div class="role-btn-text">
                        <span class="coming-soon-badge-sm"><span class="pulse-dot"></span>Coming Soon</span>
                    </div>
                </div>
                @endif
            </div>

            <!-- FOOTER NAVIGATION -->
            <div class="gate-footer-actions">
                @if(!empty($searchText))
                    <a href="{{ url('main_home_search') }}?search_text={{ urlencode($searchText) }}" class="gate-back-link">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span>Return to Results for &ldquo;{{ $searchText }}&rdquo;</span>
                    </a>
                @else
                    <a href="/" class="gate-back-link">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span>Return to Homepage</span>
                    </a>
                @endif

                <div class="gate-login-prompt">
                    Already have an account? <a href="/login">Log in here</a>
                </div>
            </div>

        </div>
    </main>

</body>
</html>
