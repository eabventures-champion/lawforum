<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Administration Login | Legals Forum</title>

    <!-- Favicons -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('logo/favicon/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('logo/favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('logo/favicon/favicon-16x16.png') }}">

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
            padding-top: 65px;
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
            padding: 14px 24px;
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
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .btn-outline:hover {
            background: var(--surface-muted);
            border-color: var(--border-input);
        }

        /* Centered Auth Stage */
        .auth-stage {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .auth-container {
            width: 100%;
            max-width: 440px;
            background: var(--surface-white);
            border: 1px solid var(--border-light);
            border-radius: 16px;
            padding: 38px 34px 32px;
            box-shadow: 0 14px 36px rgba(15, 23, 42, 0.06);
        }

        .brand-header {
            text-align: center;
            margin-bottom: 26px;
        }

        .brand-logo {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background: var(--brand-primary);
            color: #ffffff;
            font-size: 20px;
            margin-bottom: 14px;
        }

        .admin-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 11px;
            border-radius: 999px;
            background: var(--brand-tint);
            border: 1px solid var(--brand-tint-border);
            color: var(--brand-primary);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .brand-name {
            font-family: var(--font-display);
            font-size: 23px;
            font-weight: 800;
            letter-spacing: -0.025em;
            color: var(--text-dark);
            margin-bottom: 6px;
        }

        .brand-tagline {
            font-size: 13.5px;
            color: var(--text-muted);
            line-height: 1.5;
        }

        /* Form Elements */
        .form-group {
            margin-bottom: 18px;
        }

        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 7px;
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
            left: 14px;
            color: #94a3b8;
            font-size: 14px;
            pointer-events: none;
            transition: color 0.15s ease;
        }

        .form-control {
            width: 100%;
            height: 46px;
            padding: 11px 14px 11px 42px;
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

        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 22px;
        }

        .remember-me {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            color: var(--text-body);
            font-size: 13.5px;
            font-weight: 500;
            user-select: none;
        }

        .remember-me input {
            width: 16px;
            height: 16px;
            border-radius: 4px;
            border: 1px solid var(--border-input);
            cursor: pointer;
            accent-color: var(--brand-primary);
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
            font-family: var(--font-sans);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .btn-submit:hover {
            background: var(--brand-primary);
            border-color: var(--brand-primary);
        }

        /* Alerts */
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
            color: #dc2626;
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

        .success-alert {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            border-radius: 10px;
            padding: 12px 14px;
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
            align-items: flex-start;
            text-align: left;
        }

        .success-icon {
            color: #059669;
            font-size: 16px;
            margin-top: 2px;
            flex-shrink: 0;
        }

        .success-message {
            font-size: 13px;
            color: #065f46;
            font-weight: 600;
            line-height: 1.45;
        }

        .auth-footer {
            text-align: center;
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid #f1f5f9;
            font-size: 13.5px;
            color: var(--text-muted);
        }

        .auth-footer a {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--brand-primary);
            font-weight: 600;
            transition: color 0.15s ease;
        }

        .auth-footer a:hover {
            color: var(--brand-primary-hover);
            text-decoration: underline;
        }

        @media (max-width: 520px) {
            .top-bar-inner {
                padding: 12px 16px;
            }
            .btn-outline span {
                display: none;
            }
            .auth-stage {
                padding: 28px 16px;
            }
            .auth-container {
                padding: 28px 22px 24px;
            }
        }
    </style>
</head>
<body>
    <header class="top-bar">
        <div class="top-bar-inner">
            <a href="/" class="brand">
                <span class="brand-mark"><i class="fa-solid fa-scale-balanced"></i></span>
                <span class="brand-text">Legals Forum</span>
            </a>
            <div class="top-bar-actions">
                <a href="/" class="btn-outline">
                    <i class="fa-solid fa-arrow-left" style="font-size: 12px;"></i>
                    <span>Back to Home</span>
                </a>
            </div>
        </div>
    </header>

    <main class="auth-stage">
        <div class="auth-container">
            <div class="brand-header">
                <a href="/" style="display: inline-block;">
                    <div class="brand-logo">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                </a>
                <div>
                    <span class="admin-badge">
                        <i class="fa-solid fa-lock" style="font-size: 10px;"></i>
                        Administration Portal
                    </span>
                </div>
                <h1 class="brand-name">Admin Sign In</h1>
                <p class="brand-tagline">Sign in with your administrator credentials to manage Legals Forum.</p>
            </div>

            @if (session('status') || session('success'))
                <div class="success-alert">
                    <i class="fa-solid fa-circle-check success-icon"></i>
                    <div class="success-message">{{ session('status') ?? session('success') }}</div>
                </div>
            @endif

            @if ($errors->any())
                <div class="error-alert">
                    <i class="fa-solid fa-circle-exclamation error-icon"></i>
                    <div class="error-message">{{ $errors->first() }}</div>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="email">Admin Email Address</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-envelope input-icon"></i>
                        <input id="email" type="email" class="form-control" name="email" value="{{ old('email', Cookie::get('remember_email')) }}" required autocomplete="email" autofocus placeholder="name@admin.com">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Security Password</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-lock input-icon"></i>
                        <input id="password" type="password" class="form-control has-toggle" name="password" required autocomplete="current-password" placeholder="Enter your password">
                        <button type="button" class="password-toggle" onclick="togglePasswordVisibility('password', this)" aria-label="Toggle password visibility" title="Toggle password visibility">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="form-options">
                    <label class="remember-me">
                        <input type="checkbox" name="remember" id="remember" value="1" {{ old('remember') || Cookie::has('remember_email') ? 'checked' : '' }}>
                        <span>Remember session</span>
                    </label>
                </div>

                <button type="submit" class="btn-submit">
                    <span>Authenticate Admin</span>
                    <i class="fa-solid fa-arrow-right-to-bracket" style="font-size: 13px;"></i>
                </button>
            </form>

            <div class="auth-footer">
                <a href="/">
                    <i class="fa-solid fa-arrow-left" style="font-size: 12px;"></i>
                    <span>Return to Homepage</span>
                </a>
            </div>
        </div>
    </main>

    <script>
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
