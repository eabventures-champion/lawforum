<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Set Up Administrator Account | Legals Forum</title>

    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('logo/favicon/apple-touch-icon.png') }}?v=gavel">
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo/favicon/favicon.svg') }}?v=gavel">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('logo/favicon/favicon-32x32.png') }}?v=gavel">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('logo/favicon/favicon-16x16.png') }}?v=gavel">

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
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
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
        a { text-decoration: none; color: inherit; }
        .top-bar {
            background: var(--surface-white);
            border-bottom: 1px solid var(--border-light);
            position: fixed;
            top: 0; left: 0; right: 0;
            width: 100%;
            z-index: 1000;
        }
        .top-bar-inner {
            max-width: 1120px;
            margin: 0 auto;
            padding: 14px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .brand { display: inline-flex; align-items: center; gap: 11px; }
        .brand-text {
            font-family: var(--font-display);
            font-size: 18px;
            font-weight: 800;
            color: var(--text-dark);
            letter-spacing: -0.02em;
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
        }
        .btn-outline:hover { background: var(--surface-muted); }
        .auth-stage {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 36px 20px;
        }
        .auth-container {
            width: 100%;
            max-width: 560px;
            background: var(--surface-white);
            border: 1px solid var(--border-light);
            border-radius: 16px;
            padding: 34px 32px 28px;
            box-shadow: 0 14px 36px rgba(15, 23, 42, 0.06);
        }
        .brand-header { text-align: center; margin-bottom: 22px; }
        .brand-logo {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: var(--brand-primary);
            color: #ffffff;
            font-size: 20px;
            margin-bottom: 12px;
        }
        .admin-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 999px;
            background: var(--brand-tint);
            border: 1px solid var(--brand-tint-border);
            color: var(--brand-primary);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }
        .invite-summary-box {
            background: var(--brand-tint);
            border: 1px solid var(--brand-tint-border);
            border-radius: 12px;
            padding: 14px 16px;
            margin-bottom: 20px;
        }
        .priv-chip {
            display: inline-block;
            background: #ffffff;
            border: 1px solid #99f6e4;
            color: #0f766e;
            font-size: 11.5px;
            font-weight: 600;
            padding: 3px 9px;
            border-radius: 6px;
            margin: 3px 4px 0 0;
        }
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }
        .form-group { margin-bottom: 16px; }
        .form-label {
            display: block;
            font-size: 11.5px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 6px;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }
        .input-wrapper { position: relative; display: flex; align-items: center; }
        .input-icon {
            position: absolute;
            left: 13px;
            color: #94a3b8;
            font-size: 13.5px;
            pointer-events: none;
        }
        .form-control {
            width: 100%;
            height: 44px;
            padding: 10px 14px 10px 38px;
            background: #ffffff;
            border: 1px solid var(--border-input);
            border-radius: 10px;
            color: var(--text-dark);
            font-size: 14px;
            font-weight: 500;
            font-family: var(--font-sans);
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .form-control.has-toggle { padding-right: 42px; }
        .form-control:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.14);
        }
        .password-toggle {
            position: absolute;
            right: 10px;
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            padding: 6px;
            font-size: 14px;
        }
        .btn-submit {
            width: 100%;
            height: 46px;
            background: var(--ink-900);
            border: 1px solid var(--ink-900);
            border-radius: 10px;
            color: #ffffff;
            font-size: 14.5px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 6px;
        }
        .btn-submit:hover { background: var(--brand-primary); border-color: var(--brand-primary); }
        .error-alert {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 10px;
            padding: 12px 14px;
            margin-bottom: 18px;
            display: flex;
            gap: 10px;
            align-items: flex-start;
        }
        .error-icon { color: #dc2626; font-size: 16px; margin-top: 2px; flex-shrink: 0; }
        .error-message { font-size: 13px; color: #b91c1c; font-weight: 500; line-height: 1.45; }
        .helper-text { font-size: 11.5px; color: var(--text-muted); margin-top: 4px; }
        .auth-footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid #f1f5f9;
            font-size: 13px;
            color: var(--text-muted);
        }
        .auth-footer a { color: var(--brand-primary); font-weight: 600; }
        @media (max-width: 580px) {
            .grid-2 { grid-template-columns: 1fr; gap: 0; }
            .auth-container { padding: 26px 20px 22px; }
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
                <a href="{{ route('admin.login') }}" class="btn-outline">
                    <i class="fa-solid fa-right-to-bracket" style="font-size: 12px;"></i>
                    <span>Admin Sign In</span>
                </a>
            </div>
        </div>
    </header>

    <main class="auth-stage">
        <div class="auth-container">
            <div class="brand-header">
                <div class="brand-logo">
                    <i class="fa-solid fa-user-shield"></i>
                </div>
                <div>
                    <span class="admin-badge">
                        <i class="fa-solid fa-envelope-circle-check" style="font-size: 11px;"></i>
                        Administrator Invitation
                    </span>
                </div>
                <h1 style="font-family: var(--font-display); font-size: 22px; font-weight: 800; margin-top: 12px; color: var(--text-dark);">
                    Set Up Your Admin Profile
                </h1>
                <p style="font-size: 13.5px; color: var(--text-body); margin-top: 5px;">
                    Confirm your email, enter your details, and create your password to activate portal access.
                </p>
            </div>

            @if(session('error'))
                <div class="error-alert">
                    <i class="fa-solid fa-circle-exclamation error-icon"></i>
                    <div class="error-message">{{ session('error') }}</div>
                </div>
            @endif

            @if($invalidReason)
                <div class="error-alert">
                    <i class="fa-solid fa-triangle-exclamation error-icon"></i>
                    <div class="error-message">{{ $invalidReason }}</div>
                </div>
                <a href="{{ route('admin.login') }}" class="btn-submit" style="text-decoration: none;">
                    <i class="fa-solid fa-arrow-right-to-bracket"></i>
                    <span>Go to Admin Login</span>
                </a>
            @else
                <div class="invite-summary-box">
                    <div style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: #0f766e;">
                        Invited Role: {{ $roleLabel }}
                    </div>
                    @if(!empty($privilegeLabels))
                        <div style="margin-top: 6px;">
                            @foreach($privilegeLabels as $label)
                                <span class="priv-chip">{{ explode('&', $label)[0] }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>

                @if(isset($errors) && $errors->any())
                    <div class="error-alert">
                        <i class="fa-solid fa-circle-exclamation error-icon"></i>
                        <div class="error-message">
                            @foreach($errors->all() as $err)
                                <div>{{ $err }}</div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.invite.complete', $invitation->token) }}">
                    @csrf

                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label" for="name">First Name</label>
                            <div class="input-wrapper">
                                <i class="fa-solid fa-user input-icon"></i>
                                <input id="name" type="text" name="name" class="form-control" value="{{ old('name', $existingUser->name ?? '') }}" required autofocus placeholder="First name">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="lname">Last Name</label>
                            <div class="input-wrapper">
                                <i class="fa-solid fa-user-tag input-icon"></i>
                                <input id="lname" type="text" name="lname" class="form-control" value="{{ old('lname', $existingUser->lname ?? '') }}" required placeholder="Last name">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="email">Admin Email Address</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-envelope input-icon"></i>
                            <input id="email" type="email" name="email" class="form-control" value="{{ old('email', $invitation->email) }}" required placeholder="you@legalsforum.com">
                        </div>
                        <div class="helper-text">You can keep the invited email or update it to your preferred admin email.</div>
                    </div>

                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label" for="phone">Phone Number</label>
                            <div class="input-wrapper">
                                <i class="fa-solid fa-phone input-icon"></i>
                                <input id="phone" type="text" name="phone" class="form-control" value="{{ old('phone', $existingUser->phone ?? '') }}" placeholder="+233...">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="country">Country</label>
                            <div class="input-wrapper">
                                <i class="fa-solid fa-globe input-icon"></i>
                                <input id="country" type="text" name="country" class="form-control" value="{{ old('country', $existingUser->country ?? 'Ghana') }}" placeholder="Ghana">
                            </div>
                        </div>
                    </div>

                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label" for="password">Create Password</label>
                            <div class="input-wrapper">
                                <i class="fa-solid fa-lock input-icon"></i>
                                <input id="password" type="password" name="password" class="form-control has-toggle" required minlength="8" autocomplete="new-password" placeholder="Min 8 characters">
                                <button type="button" class="password-toggle" onclick="togglePasswordVisibility('password', this)" aria-label="Toggle password visibility">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="password_confirmation">Confirm Password</label>
                            <div class="input-wrapper">
                                <i class="fa-solid fa-shield-halved input-icon"></i>
                                <input id="password_confirmation" type="password" name="password_confirmation" class="form-control has-toggle" required minlength="8" autocomplete="new-password" placeholder="Repeat password">
                                <button type="button" class="password-toggle" onclick="togglePasswordVisibility('password_confirmation', this)" aria-label="Toggle password visibility">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn-submit">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Complete Setup &amp; Enter Admin Portal</span>
                    </button>
                </form>
            @endif

            <div class="auth-footer">
                Invited in error? <a href="/">Return to Legals Forum</a>
            </div>
        </div>
    </main>

    <script>
        function togglePasswordVisibility(fieldId, btn) {
            const field = document.getElementById(fieldId);
            const icon = btn.querySelector('i');
            if (field.type === 'password') {
                field.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                field.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>
