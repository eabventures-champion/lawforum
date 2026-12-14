<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Two-Factor Authentication | Legals Forum Admin</title>

    <!-- Favicons -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('logo/favicon/apple-touch-icon.png') }}?v=gavel">
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo/favicon/favicon.svg') }}?v=gavel">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('logo/favicon/favicon-32x32.png') }}?v=gavel">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('logo/favicon/favicon-16x16.png') }}?v=gavel">

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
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
            --success-color: #059669;
            --warning-color: #065f46;
            --font-sans: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            --font-display: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            --font-mono: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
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

        .auth-card {
            width: 100%;
            max-width: 460px;
            background: var(--surface-white);
            border: 1px solid var(--border-light);
            border-radius: 16px;
            padding: 38px 34px 32px;
            box-shadow: 0 14px 36px rgba(15, 23, 42, 0.06);
        }

        .auth-header {
            text-align: center;
            margin-bottom: 24px;
        }

        .shield-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background: var(--brand-primary);
            color: #ffffff;
            font-size: 20px;
            margin-bottom: 16px;
        }

        .auth-title {
            font-family: var(--font-display);
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.025em;
            color: var(--text-dark);
            margin-bottom: 8px;
        }

        .auth-desc {
            color: var(--text-muted);
            font-size: 13.5px;
            line-height: 1.5;
            margin-bottom: 14px;
        }

        .masked-email-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 6px 14px;
            background: var(--brand-tint);
            border: 1px solid var(--brand-tint-border);
            border-radius: 999px;
            font-size: 12.5px;
            color: var(--brand-primary);
            font-weight: 600;
        }

        /* OTP Boxes */
        .otp-inputs-container {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 9px;
            margin: 24px 0 18px;
        }

        .otp-box {
            width: 52px;
            height: 58px;
            background: var(--surface-white);
            border: 1.5px solid var(--border-input);
            border-radius: 10px;
            color: var(--text-dark);
            font-family: var(--font-mono);
            font-size: 22px;
            font-weight: 700;
            text-align: center;
            outline: none;
            caret-color: var(--brand-primary);
            transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
        }

        .otp-box:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.14);
            background: var(--surface-white);
        }

        .otp-box.filled {
            border-color: var(--brand-primary);
            background: var(--brand-tint);
        }

        .otp-divider {
            color: #94a3b8;
            font-size: 18px;
            font-weight: 700;
            user-select: none;
        }

        .otp-box.has-error {
            border-color: var(--danger-color) !important;
            background: #fef2f2 !important;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.14) !important;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            20%, 60% { transform: translateX(-6px); }
            40%, 80% { transform: translateX(6px); }
        }

        .shake-animation {
            animation: shake 0.38s cubic-bezier(0.36, 0.07, 0.19, 0.97) both;
        }

        /* Timer & Resend Row */
        .timer-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 18px 0 22px;
            font-size: 13px;
            color: var(--text-muted);
        }

        .timer-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--warning-color);
            font-weight: 600;
            font-variant-numeric: tabular-nums;
        }

        .resend-btn {
            background: none;
            border: none;
            color: var(--brand-primary);
            font-family: var(--font-sans);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            padding: 0;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: color 0.15s ease;
        }

        .resend-btn:hover:not(:disabled) {
            color: var(--brand-primary-hover);
            text-decoration: underline;
        }

        .resend-btn:disabled {
            color: #94a3b8;
            cursor: not-allowed;
            text-decoration: none;
        }

        /* Submit Button */
        .submit-btn {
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

        .submit-btn:hover:not(:disabled) {
            background: var(--brand-primary);
            border-color: var(--brand-primary);
        }

        .submit-btn:disabled {
            opacity: 0.65;
            cursor: not-allowed;
        }

        /* Alerts */
        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 18px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            line-height: 1.45;
        }

        .alert-error i {
            color: var(--danger-color);
            font-size: 15px;
            margin-top: 2px;
            flex-shrink: 0;
        }

        .alert-success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 18px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            line-height: 1.45;
        }

        .alert-success i {
            color: var(--success-color);
            font-size: 15px;
            margin-top: 2px;
            flex-shrink: 0;
        }

        /* Dev Mode Banner */
        .dev-otp-banner {
            margin-top: 18px;
            padding: 9px 12px;
            background: var(--brand-tint);
            border: 1px dashed #99f6e4;
            border-radius: 10px;
            font-size: 12px;
            color: var(--brand-primary);
            text-align: center;
        }

        .dev-otp-banner strong {
            font-family: var(--font-mono);
            letter-spacing: 2px;
            color: var(--text-dark);
        }

        /* Footer */
        .auth-footer {
            text-align: center;
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid #f1f5f9;
            font-size: 13.5px;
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
            .auth-card {
                padding: 28px 20px 24px;
            }
            .otp-box {
                width: 42px;
                height: 50px;
                font-size: 19px;
            }
            .otp-inputs-container {
                gap: 6px;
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
                <a href="/" class="btn-outline">
                    <i class="fa-solid fa-arrow-left" style="font-size: 12px;"></i>
                    <span>Back to Home</span>
                </a>
            </div>
        </div>
    </header>

    <main class="auth-stage">
        <div class="auth-card" id="authCard">
            <!-- Header -->
            <div class="auth-header">
                <div class="shield-badge">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h1 class="auth-title">Two-Factor Authentication</h1>
                <p class="auth-desc">Enter the 6-digit administrative security code sent to your email address:</p>
                <div class="masked-email-pill">
                    <i class="fa-solid fa-envelope" style="font-size: 11.5px;"></i>
                    <span>{{ $maskedEmail }}</span>
                </div>
            </div>

            <!-- Status / Error Messages -->
            <div id="dynamic-alert-container">
                @if (session('success'))
                    <div class="alert-success">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (isset($errors) && $errors->any())
                    <div class="alert-error">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif
            </div>

            <!-- 2FA Form -->
            <form id="otp-form" method="POST" action="{{ route('admin.login.2fa.verify') }}" onsubmit="submitOtpForm(event)">
                @csrf
                <input type="hidden" name="code" id="full-otp-input">

                <!-- 6 Digit Input Boxes -->
                <div class="otp-inputs-container" id="otp-boxes-group">
                    <input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="1" class="otp-box" id="pin-1" data-index="1" autofocus autocomplete="off">
                    <input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="1" class="otp-box" id="pin-2" data-index="2" autocomplete="off">
                    <input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="1" class="otp-box" id="pin-3" data-index="3" autocomplete="off">
                    <span class="otp-divider">&bull;</span>
                    <input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="1" class="otp-box" id="pin-4" data-index="4" autocomplete="off">
                    <input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="1" class="otp-box" id="pin-5" data-index="5" autocomplete="off">
                    <input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="1" class="otp-box" id="pin-6" data-index="6" autocomplete="off">
                </div>

                <!-- Timer & Resend Row -->
                <div class="timer-row">
                    <div class="timer-badge">
                        <i class="fa-regular fa-clock"></i>
                        <span>Expires: <strong id="countdown-timer">10:00</strong></span>
                    </div>
                    <div>
                        <button type="button" class="resend-btn" id="resend-btn" onclick="resendSecurityCode()" disabled>
                            <i class="fa-solid fa-rotate-right"></i>
                            <span id="resend-label">Resend in 60s</span>
                        </button>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="submit-btn" id="verify-submit-btn">
                    <span>Verify &amp; Enter Dashboard</span>
                    <i class="fa-solid fa-arrow-right" style="font-size: 13px;"></i>
                </button>
            </form>

            @if(app()->environment('local') && ($devOtpCode ?? session('admin_2fa_dev_code')))
                <div id="dev-mode-otp-banner" class="dev-otp-banner">
                    <i class="fa-solid fa-code"></i> Dev Mode OTP: <strong id="dev-mode-otp-code">{{ $devOtpCode ?? session('admin_2fa_dev_code') }}</strong>
                </div>
            @endif

            <!-- Footer: Return to Login -->
            <div class="auth-footer">
                <a href="{{ route('admin.login.cancel') }}">
                    <i class="fa-solid fa-arrow-left" style="font-size: 12px;"></i>
                    <span>Cancel and return to login</span>
                </a>
            </div>
        </div>
    </main>

    <script>
        const otpInputs = Array.from(document.querySelectorAll('.otp-box'));
        const fullOtpInput = document.getElementById('full-otp-input');
        const submitBtn = document.getElementById('verify-submit-btn');
        const authCard = document.getElementById('authCard');
        const alertContainer = document.getElementById('dynamic-alert-container');

        // Focus first box
        if (otpInputs[0]) {
            otpInputs[0].focus();
        }

        // Handle OTP input interactions
        otpInputs.forEach((input, index) => {
            // Typing input
            input.addEventListener('input', (e) => {
                const val = e.target.value.replace(/\D/g, '');
                e.target.value = val ? val[0] : '';

                if (val) {
                    input.classList.add('filled');
                    input.classList.remove('has-error');
                    if (index < otpInputs.length - 1) {
                        otpInputs[index + 1].focus();
                        otpInputs[index + 1].select();
                    }
                } else {
                    input.classList.remove('filled');
                }

                syncFullCode();
            });

            // Keydown navigation (Backspace & Arrow keys)
            input.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace') {
                    if (!input.value && index > 0) {
                        otpInputs[index - 1].focus();
                        otpInputs[index - 1].value = '';
                        otpInputs[index - 1].classList.remove('filled');
                    }
                } else if (e.key === 'ArrowLeft' && index > 0) {
                    otpInputs[index - 1].focus();
                    otpInputs[index - 1].select();
                } else if (e.key === 'ArrowRight' && index < otpInputs.length - 1) {
                    otpInputs[index + 1].focus();
                    otpInputs[index + 1].select();
                }
            });

            // Paste event support (copies full 6 digits)
            input.addEventListener('paste', (e) => {
                e.preventDefault();
                const pasteData = (e.clipboardData || window.clipboardData).getData('text');
                const cleanDigits = pasteData.replace(/\D/g, '').slice(0, 6);

                if (cleanDigits) {
                    cleanDigits.split('').forEach((char, i) => {
                        if (otpInputs[i]) {
                            otpInputs[i].value = char;
                            otpInputs[i].classList.add('filled');
                            otpInputs[i].classList.remove('has-error');
                        }
                    });

                    syncFullCode();

                    if (cleanDigits.length === 6) {
                        otpInputs[5].focus();
                        submitOtpForm();
                    } else if (otpInputs[cleanDigits.length]) {
                        otpInputs[cleanDigits.length].focus();
                    }
                }
            });
        });

        function syncFullCode() {
            const code = otpInputs.map(input => input.value).join('');
            fullOtpInput.value = code;
            return code;
        }

        // Handle AJAX form submission
        function submitOtpForm(event) {
            if (event) event.preventDefault();
            const code = syncFullCode();

            if (code.length < 6) {
                showErrorAlert('Please enter the complete 6-digit security code.');
                triggerShake();
                return;
            }

            submitBtn.disabled = true;
            submitBtn.innerHTML = `<i class="fa-solid fa-spinner fa-spin"></i> Authenticating...`;

            fetch("{{ route('admin.login.2fa.verify') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ code: code })
            })
            .then(res => res.json().then(data => ({ status: res.status, body: data })))
            .then(({ status, body }) => {
                if (status === 200 && body.success) {
                    submitBtn.style.background = '#059669';
                    submitBtn.style.borderColor = '#059669';
                    submitBtn.innerHTML = `<i class="fa-solid fa-check"></i> Verified! Redirecting...`;
                    window.location.href = body.redirect || "{{ route('admin.dashboard') }}";
                } else {
                    showErrorAlert(body.message || 'The security code you entered is invalid or expired.');
                    triggerShake();
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = `<span>Verify &amp; Enter Dashboard</span> <i class="fa-solid fa-arrow-right" style="font-size: 13px;"></i>`;
                    otpInputs.forEach(box => {
                        box.classList.add('has-error');
                        box.value = '';
                        box.classList.remove('filled');
                    });
                    otpInputs[0].focus();
                }
            })
            .catch(err => {
                console.error('2FA error:', err);
                document.getElementById('otp-form').submit();
            });
        }

        function triggerShake() {
            authCard.classList.remove('shake-animation');
            void authCard.offsetWidth;
            authCard.classList.add('shake-animation');
        }

        function showErrorAlert(msg) {
            alertContainer.innerHTML = `
                <div class="alert-error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span>${msg}</span>
                </div>
            `;
        }

        function showSuccessAlert(msg) {
            alertContainer.innerHTML = `
                <div class="alert-success">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>${msg}</span>
                </div>
            `;
        }

        // Live 10-minute expiry countdown timer (whole integer seconds)
        let expirySeconds = Math.max(0, Math.floor(Number({{ (int) ($remainingExpirySeconds ?? 600) }})));
        let countdownTimeoutId = null;
        const countdownTimerEl = document.getElementById('countdown-timer');

        function updateCountdown() {
            if (countdownTimeoutId) {
                clearTimeout(countdownTimeoutId);
                countdownTimeoutId = null;
            }
            const totalSecs = Math.max(0, Math.floor(expirySeconds));
            if (totalSecs <= 0) {
                countdownTimerEl.textContent = 'Expired';
                countdownTimerEl.style.color = '#dc2626';
                showErrorAlert('Your security code has expired. Please request a new code.');
                return;
            }
            countdownTimerEl.style.color = '';
            const mins = Math.floor(totalSecs / 60);
            const secs = totalSecs % 60;
            countdownTimerEl.textContent = `${mins.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
            expirySeconds = totalSecs - 1;
            countdownTimeoutId = setTimeout(updateCountdown, 1000);
        }
        updateCountdown();

        // 60-second Resend cooldown (whole integer seconds)
        let resendCooldown = Math.max(0, Math.floor(Number({{ (int) ($resendCooldownRemaining ?? 60) }})));
        let resendTimeoutId = null;
        const resendBtn = document.getElementById('resend-btn');
        const resendLabel = document.getElementById('resend-label');

        function updateResendCooldown() {
            if (resendTimeoutId) {
                clearTimeout(resendTimeoutId);
                resendTimeoutId = null;
            }
            const remaining = Math.max(0, Math.floor(resendCooldown));
            if (remaining <= 0) {
                resendBtn.disabled = false;
                resendLabel.textContent = 'Resend Code';
                return;
            }
            resendBtn.disabled = true;
            resendLabel.textContent = `Resend in ${remaining}s`;
            resendCooldown = remaining - 1;
            resendTimeoutId = setTimeout(updateResendCooldown, 1000);
        }
        updateResendCooldown();

        // Resend Security Code via AJAX
        function resendSecurityCode() {
            resendBtn.disabled = true;
            resendLabel.textContent = 'Sending...';

            fetch("{{ route('admin.login.2fa.resend') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showSuccessAlert(data.message || 'A new security code has been sent to your email.');
                    const devOtpEl = document.getElementById('dev-mode-otp-code');
                    if (devOtpEl && data.dev_code) {
                        devOtpEl.textContent = data.dev_code;
                    }
                    expirySeconds = 600;
                    updateCountdown();
                    resendCooldown = 60;
                    updateResendCooldown();
                    otpInputs.forEach(box => {
                        box.value = '';
                        box.classList.remove('filled', 'has-error');
                    });
                    otpInputs[0].focus();
                } else {
                    showErrorAlert(data.message || 'Could not resend security code. Please wait a moment.');
                    resendCooldown = Math.max(0, Math.floor(Number(data.cooldown || 30)));
                    updateResendCooldown();
                }
            })
            .catch(err => {
                console.error('Resend error:', err);
                showErrorAlert('Connection error. Please try again.');
                resendCooldown = 15;
                updateResendCooldown();
            });
        }
    </script>
</body>
</html>
