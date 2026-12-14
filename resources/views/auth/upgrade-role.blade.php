<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Select Your Role | Legals Forum</title>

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
            --surface-subtle: #f1f5f9;
            --border-light: #e2e8f0;
            --border-input: #cbd5e1;
            --brand-primary: #0f766e;
            --brand-primary-hover: #0d645d;
            --brand-tint: #f0fdfa;
            --brand-tint-border: #99f6e4;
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

        .user-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 12px;
            border-radius: 999px;
            background: var(--surface-subtle);
            border: 1px solid var(--border-light);
            color: var(--text-dark);
            font-size: 13px;
            font-weight: 600;
        }

        .user-pill i {
            color: var(--brand-primary);
            font-size: 12px;
        }

        .btn-outline {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 14px;
            border-radius: 8px;
            border: 1px solid var(--border-light);
            background: var(--surface-white);
            color: var(--text-dark);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }

        .btn-outline:hover {
            background: #fef2f2;
            border-color: #fecaca;
            color: #dc2626;
        }

        /* Centered Stage */
        .auth-stage {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px 20px 24px;
        }

        .upgrade-container {
            width: 100%;
            max-width: 720px;
            background: var(--surface-white);
            border: 1px solid var(--border-light);
            border-top: 3.5px solid var(--brand-primary);
            border-radius: 16px;
            padding: 26px 28px 22px;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.06);
        }

        /* Header Row */
        .upgrade-header {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding-bottom: 18px;
            margin-bottom: 20px;
            border-bottom: 1px solid var(--surface-subtle);
        }

        .upgrade-logo-badge {
            width: 44px;
            height: 44px;
            border-radius: 11px;
            background: var(--brand-primary);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            flex-shrink: 0;
            box-shadow: 0 6px 16px rgba(15, 118, 110, 0.22);
        }

        .upgrade-header-text {
            min-width: 0;
        }

        .brand-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 3px 10px;
            background: var(--brand-tint);
            border: 1px solid var(--brand-tint-border);
            border-radius: 999px;
            color: var(--brand-primary);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            margin-bottom: 7px;
        }

        .upgrade-title {
            font-family: var(--font-display);
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.025em;
            color: var(--text-dark);
            margin-bottom: 5px;
            line-height: 1.25;
        }

        .upgrade-description {
            font-size: 13.5px;
            color: var(--text-body);
            line-height: 1.55;
        }

        .upgrade-description strong {
            color: var(--text-dark);
            font-weight: 700;
        }

        /* Error Box */
        .error-alert {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-left: 4px solid #dc2626;
            color: #b91c1c;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 13px;
            font-weight: 500;
            line-height: 1.5;
        }

        .error-alert ul {
            margin: 0;
            padding-left: 18px;
        }

        /* Role Cards Grid */
        .roles-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-bottom: 20px;
        }

        .role-card {
            background: var(--surface-white);
            border: 1.5px solid var(--border-light);
            border-radius: 14px;
            padding: 20px 15px 18px;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.2s ease, background-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            user-select: none;
        }

        .role-card:hover {
            background: var(--surface-muted);
            border-color: var(--border-input);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
        }

        .role-card.selected {
            background: var(--brand-tint);
            border: 2px solid var(--brand-primary);
            box-shadow: 0 10px 24px rgba(15, 118, 110, 0.14);
        }

        .role-card.disabled {
            background: var(--surface-muted);
            opacity: 0.65;
            cursor: not-allowed !important;
            pointer-events: none !important;
            border-color: var(--border-light) !important;
        }

        .role-card.disabled:hover {
            transform: none !important;
            box-shadow: none !important;
        }

        .role-coming-soon {
            margin-top: 10px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: var(--surface-subtle);
            color: var(--text-muted);
            border: 1px solid var(--border-light);
            font-size: 10px;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 999px;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .role-coming-soon .pulse-dot {
            width: 6px;
            height: 6px;
            background: var(--brand-primary);
            border-radius: 50%;
            animation: pulse-coming-soon 2s infinite;
        }

        @keyframes pulse-coming-soon {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.4; transform: scale(0.8); }
        }

        .role-icon-wrapper {
            width: 50px;
            height: 50px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            margin-bottom: 12px;
            transition: transform 0.2s ease;
        }

        .role-card:hover:not(.disabled) .role-icon-wrapper {
            transform: scale(1.05);
        }

        .student .role-icon-wrapper {
            background: #eff6ff;
            color: #2563eb;
            border: 1px solid #bfdbfe;
        }

        .lawyer .role-icon-wrapper {
            background: #ecfdf5;
            color: #0f766e;
            border: 1px solid #a7f3d0;
        }

        .researcher .role-icon-wrapper {
            background: #f5f3ff;
            color: #7c3aed;
            border: 1px solid #ddd6fe;
        }

        .role-card-title {
            font-family: var(--font-display);
            font-size: 15.5px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 5px;
        }

        .role-card-desc {
            font-size: 12px;
            color: var(--text-muted);
            line-height: 1.45;
        }

        .role-check-indicator {
            position: absolute;
            top: 10px;
            right: 10px;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: var(--brand-primary);
            color: #ffffff;
            display: none;
            align-items: center;
            justify-content: center;
            font-size: 11px;
        }

        .role-card.selected .role-check-indicator {
            display: flex;
        }

        /* Researcher Subtype Field */
        .researcher-subfields {
            display: none;
            background: var(--surface-muted);
            border: 1px solid var(--border-light);
            border-left: 3.5px solid var(--brand-primary);
            border-radius: 12px;
            padding: 16px 18px;
            margin-bottom: 20px;
            animation: fadeIn 0.25s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-6px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .form-label {
            display: block;
            font-size: 11.5px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 6px;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .form-select, .form-input {
            width: 100%;
            height: 42px;
            background: var(--surface-white);
            border: 1px solid var(--border-input);
            border-radius: 9px;
            color: var(--text-dark);
            padding: 8px 12px;
            font-size: 13.5px;
            font-weight: 500;
            font-family: var(--font-sans);
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .form-select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            padding-right: 36px;
            background-image: url("data:image/svg+xml;utf8,<svg fill='%23475569' height='22' viewBox='0 0 24 24' width='22' xmlns='http://www.w3.org/2000/svg'><path d='M7 10l5 5 5-5z'/><path d='M0 0h24v24H0z' fill='none'/></svg>");
            background-repeat: no-repeat;
            background-position: right 10px center;
            cursor: pointer;
        }

        .form-select:focus, .form-input:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.14);
        }

        .btn-upgrade-submit {
            width: 100%;
            height: 46px;
            padding: 0 20px;
            background: var(--brand-primary);
            border: 1px solid var(--brand-primary);
            border-radius: 10px;
            color: #ffffff;
            font-size: 14.5px;
            font-weight: 700;
            font-family: var(--font-sans);
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(15, 118, 110, 0.24);
            transition: background-color 0.15s ease, border-color 0.15s ease, transform 0.15s ease, box-shadow 0.15s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
        }

        .btn-upgrade-submit:hover:not(:disabled) {
            background: var(--brand-primary-hover);
            border-color: var(--brand-primary-hover);
            transform: translateY(-1px);
            box-shadow: 0 10px 24px rgba(15, 118, 110, 0.3);
        }

        .btn-upgrade-submit:disabled {
            opacity: 0.55;
            cursor: not-allowed;
        }

        .logout-footer {
            margin-top: 18px;
            padding-top: 14px;
            border-top: 1px solid var(--surface-subtle);
            text-align: center;
        }

        .logout-link {
            color: var(--text-muted);
            font-size: 13px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: color 0.15s ease;
        }

        .logout-link:hover {
            color: #dc2626;
        }

        @media (max-width: 767px) {
            .form-select, .form-input {
                font-size: 16px !important;
                touch-action: manipulation;
            }
        }

        @media (max-width: 640px) {
            .top-bar-inner {
                padding: 10px 16px;
            }
            .user-pill span {
                max-width: 110px;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }
            .btn-outline span {
                display: none;
            }
            .auth-stage {
                padding: 14px 14px 24px;
            }
            .upgrade-container {
                padding: 22px 18px 18px;
            }
            .upgrade-header {
                flex-direction: column;
                gap: 10px;
            }
            .roles-grid {
                grid-template-columns: 1fr;
                gap: 10px;
            }
            .role-card {
                flex-direction: row;
                text-align: left;
                padding: 14px;
                gap: 12px;
                align-items: center;
            }
            .role-icon-wrapper {
                margin-bottom: 0;
                width: 44px;
                height: 44px;
                font-size: 18px;
                flex-shrink: 0;
            }
            .role-card-content {
                min-width: 0;
                flex: 1;
            }
            .role-coming-soon {
                margin-top: 6px;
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
                <span class="user-pill">
                    <i class="fa-regular fa-user"></i>
                    <span>{{ $user->name }}</span>
                </span>
                <a href="javascript:void(0)" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="btn-outline" title="Sign out">
                    <i class="fa-solid fa-right-from-bracket" style="font-size: 12px;"></i>
                    <span>Sign Out</span>
                </a>
            </div>
        </div>
    </header>

    <main class="auth-stage">
        <div class="upgrade-container">
            <div class="upgrade-header">
                @include('partials._header_brand_mark', ['size' => 'lg'])
                <div class="upgrade-header-text">
                    <div class="brand-badge">
                        <i class="fa-solid fa-sparkles"></i>
                        <span>Platform Upgrade</span>
                    </div>
                    <h1 class="upgrade-title">Welcome Back, {{ $user->name }}!</h1>
                    <p class="upgrade-description">
                        Legals Forum now provides role-tailored workspaces for <strong>Students</strong>, <strong>Lawyers</strong>, and <strong>Researchers</strong>. Select your role to configure your workspace and activate your dashboard.
                    </p>
                </div>
            </div>

            @if ($errors->any())
                <div class="error-alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @php
                $studentRegEnabled = $studentRegEnabled ?? (\App\RegistrationSetting::get('student_registration_enabled', '1') === '1');
                $lawyerRegEnabled = $lawyerRegEnabled ?? (\App\RegistrationSetting::get('lawyer_registration_enabled', '1') === '1');
                $researcherRegEnabled = $researcherRegEnabled ?? (\App\RegistrationSetting::get('researcher_registration_enabled', '1') === '1');

                $oldRole = old('user_type');
                if ($oldRole === 'student' && $studentRegEnabled) {
                    $defaultRole = 'student';
                } elseif ($oldRole === 'lawyer' && $lawyerRegEnabled) {
                    $defaultRole = 'lawyer';
                } elseif ($oldRole === 'researcher' && $researcherRegEnabled) {
                    $defaultRole = 'researcher';
                } else {
                    if ($studentRegEnabled) {
                        $defaultRole = 'student';
                    } elseif ($lawyerRegEnabled) {
                        $defaultRole = 'lawyer';
                    } elseif ($researcherRegEnabled) {
                        $defaultRole = 'researcher';
                    } else {
                        $defaultRole = '';
                    }
                }
            @endphp

            <form action="{{ route('account.upgrade.role.store') }}" method="POST" id="roleUpgradeForm">
                @csrf
                <input type="hidden" name="user_type" id="selectedUserType" value="{{ $defaultRole }}" required>

                <div class="roles-grid">
                    <!-- Student Card -->
                    @if($studentRegEnabled)
                    <div class="role-card student {{ $defaultRole === 'student' ? 'selected' : '' }}" onclick="selectRole('student', this)">
                        <div class="role-check-indicator"><i class="fa-solid fa-check"></i></div>
                        <div class="role-icon-wrapper">
                            <i class="fa-solid fa-graduation-cap"></i>
                        </div>
                        <div class="role-card-content">
                            <div class="role-card-title">Student</div>
                            <div class="role-card-desc">LLB, LLM &amp; Law School students for academic studies</div>
                        </div>
                    </div>
                    @else
                    <div class="role-card student disabled" title="Student registration is coming soon">
                        <div class="role-icon-wrapper">
                            <i class="fa-solid fa-graduation-cap"></i>
                        </div>
                        <div class="role-card-content">
                            <div class="role-card-title">Student</div>
                            <div class="role-card-desc">LLB, LLM &amp; Law School students for academic studies</div>
                            <span class="role-coming-soon">
                                <span class="pulse-dot"></span>
                                Coming Soon
                            </span>
                        </div>
                    </div>
                    @endif

                    <!-- Lawyer Card -->
                    @if($lawyerRegEnabled)
                    <div class="role-card lawyer {{ $defaultRole === 'lawyer' ? 'selected' : '' }}" onclick="selectRole('lawyer', this)">
                        <div class="role-check-indicator"><i class="fa-solid fa-check"></i></div>
                        <div class="role-icon-wrapper">
                            <i class="fa-solid fa-gavel"></i>
                        </div>
                        <div class="role-card-content">
                            <div class="role-card-title">Lawyer</div>
                            <div class="role-card-desc">Practicing Advocates, Barristers &amp; Legal Counsels</div>
                        </div>
                    </div>
                    @else
                    <div class="role-card lawyer disabled" title="Lawyer registration is coming soon">
                        <div class="role-icon-wrapper">
                            <i class="fa-solid fa-gavel"></i>
                        </div>
                        <div class="role-card-content">
                            <div class="role-card-title">Lawyer</div>
                            <div class="role-card-desc">Practicing Advocates, Barristers &amp; Legal Counsels</div>
                            <span class="role-coming-soon">
                                <span class="pulse-dot"></span>
                                Coming Soon
                            </span>
                        </div>
                    </div>
                    @endif

                    <!-- Researcher Card -->
                    @if($researcherRegEnabled)
                    <div class="role-card researcher {{ $defaultRole === 'researcher' ? 'selected' : '' }}" onclick="selectRole('researcher', this)">
                        <div class="role-check-indicator"><i class="fa-solid fa-check"></i></div>
                        <div class="role-icon-wrapper">
                            <i class="fa-solid fa-microscope"></i>
                        </div>
                        <div class="role-card-content">
                            <div class="role-card-title">Researcher</div>
                            <div class="role-card-desc">Legal Academics, Policy Analysts &amp; Jurists</div>
                        </div>
                    </div>
                    @else
                    <div class="role-card researcher disabled" title="Researcher registration is coming soon">
                        <div class="role-icon-wrapper">
                            <i class="fa-solid fa-microscope"></i>
                        </div>
                        <div class="role-card-content">
                            <div class="role-card-title">Researcher</div>
                            <div class="role-card-desc">Legal Academics, Policy Analysts &amp; Jurists</div>
                            <span class="role-coming-soon">
                                <span class="pulse-dot"></span>
                                Coming Soon
                            </span>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Researcher Subfields -->
                <div class="researcher-subfields" id="researcherSubfields" style="{{ $defaultRole === 'researcher' ? 'display: block;' : 'display: none;' }}">
                    <label class="form-label" for="researcherTypeSelect">Specify Your Researcher Specialization *</label>
                    <select name="researcher_type" id="researcherTypeSelect" class="form-select" onchange="toggleResearcherOther(this.value)">
                        <option value="">-- Select Specialization --</option>
                        @foreach($researcherTypes as $rt)
                            <option value="{{ $rt->name }}" {{ old('researcher_type') === $rt->name ? 'selected' : '' }}>{{ $rt->name }}</option>
                        @endforeach
                        <option value="Other" {{ old('researcher_type') === 'Other' ? 'selected' : '' }}>Other (Specify below)</option>
                    </select>

                    <div id="researcherOtherBox" style="margin-top: 12px; {{ old('researcher_type') === 'Other' ? 'display: block;' : 'display: none;' }}">
                        <label class="form-label" for="researcherOtherInput">Enter Specialization Title</label>
                        <input type="text" name="researcher_type_other" id="researcherOtherInput" class="form-input" value="{{ old('researcher_type_other') }}" placeholder="e.g. Constitutional Law Scholar">
                    </div>
                </div>

                <button type="submit" class="btn-upgrade-submit" {{ empty($defaultRole) ? 'disabled' : '' }}>
                    <span>Save Role &amp; Activate Dashboard</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
            </form>

            <div class="logout-footer">
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
                <a href="#" class="logout-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fa-solid fa-right-from-bracket"></i> Sign out to login with different credentials
                </a>
            </div>
        </div>
    </main>

    <script>
        const enabledRoles = {
            student: {{ $studentRegEnabled ? 'true' : 'false' }},
            lawyer: {{ $lawyerRegEnabled ? 'true' : 'false' }},
            researcher: {{ $researcherRegEnabled ? 'true' : 'false' }}
        };

        function selectRole(role, cardElement) {
            if (!enabledRoles[role]) return;

            document.querySelectorAll('.role-card').forEach(c => c.classList.remove('selected'));
            cardElement.classList.add('selected');
            document.getElementById('selectedUserType').value = role;

            const subfields = document.getElementById('researcherSubfields');
            if (subfields) {
                subfields.style.display = (role === 'researcher') ? 'block' : 'none';
            }
        }

        function toggleResearcherOther(val) {
            const box = document.getElementById('researcherOtherBox');
            if (box) {
                box.style.display = (val === 'Other') ? 'block' : 'none';
            }
        }
    </script>
</body>
</html>
