@guest
{{-- ====== REUSABLE LOGIN MODAL COMPONENT ====== --}}
<style>
    .login-modal-backdrop {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        z-index: 2147483646;
        background: rgba(15, 23, 42, 0.72);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transition: opacity 0.28s cubic-bezier(0.22, 1, 0.36, 1), visibility 0.28s ease;
        box-sizing: border-box;
    }

    .login-modal-backdrop.active {
        opacity: 1 !important;
        visibility: visible !important;
        pointer-events: auto !important;
    }

    .login-modal-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        max-width: 430px;
        width: 100%;
        padding: 36px 32px 32px;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.28);
        position: relative;
        transform: translateY(16px) scale(0.97);
        transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1);
        color: #0f172a;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        box-sizing: border-box;
    }

    .login-modal-backdrop.active .login-modal-card {
        transform: translateY(0) scale(1);
    }

    .login-modal-close {
        position: absolute;
        top: 16px;
        right: 16px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #64748b;
        width: 34px;
        height: 34px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        font-size: 14px;
        padding: 0;
    }

    .login-modal-close:hover {
        background: #fee2e2;
        color: #e11d48;
        border-color: #fecdd3;
    }

    .login-modal-header {
        text-align: center;
        margin-bottom: 24px;
    }

    .login-modal-logo {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: #0f766e;
        margin-bottom: 14px;
        color: #ffffff;
        font-size: 20px;
    }

    .login-modal-title {
        font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        font-size: 22px;
        font-weight: 800;
        letter-spacing: -0.025em;
        color: #0f172a;
        margin: 0 0 6px 0;
        line-height: 1.2;
    }

    .login-modal-subtitle {
        font-size: 13.5px;
        color: #64748b;
        margin: 0;
        line-height: 1.45;
    }

    /* Alerts */
    .login-modal-error {
        background: #fef2f2;
        border: 1px solid #fecaca;
        border-radius: 10px;
        padding: 11px 14px;
        margin-bottom: 18px;
        display: flex;
        align-items: flex-start;
        gap: 10px;
        color: #b91c1c;
        font-size: 13px;
        font-weight: 500;
        line-height: 1.45;
        animation: modalShake 0.35s ease;
    }

    .login-modal-error-icon {
        color: #dc2626;
        font-size: 15px;
        margin-top: 2px;
        flex-shrink: 0;
    }

    .login-modal-success {
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        border-radius: 10px;
        padding: 11px 14px;
        margin-bottom: 18px;
        display: flex;
        align-items: center;
        gap: 10px;
        color: #065f46;
        font-size: 13px;
        font-weight: 600;
    }

    @keyframes modalShake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
    }

    /* Form Elements */
    .login-form-group {
        margin-bottom: 16px;
        text-align: left;
    }

    .login-label-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 6px;
    }

    .login-form-label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: #334155;
        letter-spacing: 0.03em;
        text-transform: uppercase;
        margin-bottom: 6px;
    }

    .login-label-row .login-form-label {
        margin-bottom: 0;
    }

    .login-forgot-link {
        color: #0f766e;
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.15s ease;
    }

    .login-forgot-link:hover {
        color: #0d645d;
        text-decoration: underline;
    }

    .login-input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    .login-input-icon {
        position: absolute;
        left: 14px;
        color: #94a3b8;
        font-size: 14px;
        pointer-events: none;
        transition: color 0.15s ease;
    }

    .login-form-control {
        width: 100%;
        height: 46px;
        padding: 11px 14px 11px 42px;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        color: #0f172a;
        font-size: 14px;
        font-weight: 500;
        outline: none;
        box-sizing: border-box;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .login-form-control::placeholder {
        color: #94a3b8;
        font-weight: 400;
    }

    .login-form-control:focus {
        border-color: #0f766e;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.14);
    }

    .login-form-control:focus ~ .login-input-icon,
    .login-input-wrapper:focus-within .login-input-icon {
        color: #0f766e;
    }

    .login-password-toggle {
        position: absolute;
        right: 12px;
        background: none;
        border: none;
        color: #64748b;
        cursor: pointer;
        padding: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        transition: color 0.15s ease;
    }

    .login-password-toggle:hover {
        color: #0f172a;
    }

    .login-options-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
    }

    .login-remember-me {
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        color: #475569;
        font-size: 13px;
        font-weight: 500;
        user-select: none;
    }

    .login-remember-checkbox {
        width: 16px;
        height: 16px;
        border-radius: 4px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        cursor: pointer;
        accent-color: #0f766e;
    }

    .login-btn-submit {
        width: 100%;
        height: 46px;
        background: #161925;
        border: 1px solid #161925;
        border-radius: 10px;
        color: #ffffff;
        font-size: 14.5px;
        font-weight: 700;
        cursor: pointer;
        transition: background-color 0.15s ease, border-color 0.15s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-sizing: border-box;
    }

    .login-btn-submit:hover {
        background: #0f766e;
        border-color: #0f766e;
    }

    .login-btn-submit:disabled {
        opacity: 0.65;
        cursor: not-allowed;
    }

    .login-modal-footer {
        text-align: center;
        margin-top: 20px;
        padding-top: 18px;
        border-top: 1px solid #f1f5f9;
        font-size: 13.5px;
        color: #64748b;
    }

    .login-signup-link {
        color: #0f766e;
        font-weight: 700;
        text-decoration: none;
        margin-left: 4px;
        transition: color 0.15s ease;
    }

    .login-signup-link:hover {
        color: #0d645d;
        text-decoration: underline;
    }

    @media (max-width: 480px) {
        .login-modal-card {
            padding: 28px 20px 24px;
            border-radius: 14px;
        }
        .login-modal-title {
            font-size: 20px;
        }
    }
</style>

<!-- Login Modal Overlay -->
<div class="login-modal-backdrop" id="loginModalBackdrop" onclick="if(event.target === this) closeLoginModal();">
    <div class="login-modal-card" role="dialog" aria-modal="true" aria-labelledby="loginModalTitle">
        <!-- Close Button -->
        <button type="button" class="login-modal-close" onclick="closeLoginModal()" aria-label="Close modal">
            <i class="fa-solid fa-xmark"></i>
        </button>

        <!-- Brand Header -->
        <div class="login-modal-header">
            <div class="login-modal-logo">
                <i class="fa fa-balance-scale"></i>
            </div>
            <h2 class="login-modal-title" id="loginModalTitle">Welcome Back</h2>
            <p class="login-modal-subtitle">Sign in to access your Legals Forum account</p>
        </div>

        <!-- Dynamic Error Alert -->
        <div class="login-modal-error" id="loginModalError" style="display: none;">
            <i class="fa-solid fa-circle-exclamation login-modal-error-icon"></i>
            <span id="loginModalErrorMessage"></span>
        </div>

        <!-- Dynamic Success Alert -->
        <div class="login-modal-success" id="loginModalSuccess" style="display: none;">
            <i class="fa-solid fa-circle-check"></i>
            <span>Login successful! Refreshing...</span>
        </div>

        <!-- Login Form -->
        <form id="ajaxLoginForm" method="POST" action="{{ route('login') }}" onsubmit="handleAjaxLogin(event)">
            @csrf

            <!-- Email Address -->
            <div class="login-form-group">
                <label for="modalEmail" class="login-form-label">E-Mail Address</label>
                <div class="login-input-wrapper">
                    <i class="fa-solid fa-envelope login-input-icon"></i>
                    <input id="modalEmail" type="email" class="login-form-control" name="email" placeholder="name@example.com" required autocomplete="email">
                </div>
            </div>

            <!-- Password -->
            <div class="login-form-group">
                <div class="login-label-row">
                    <label for="modalPassword" class="login-form-label">Password</label>
                    @if (Route::has('password.request'))
                        <a class="login-forgot-link" href="{{ route('password.request') }}">
                            Forgot?
                        </a>
                    @endif
                </div>
                <div class="login-input-wrapper">
                    <i class="fa-solid fa-lock login-input-icon"></i>
                    <input id="modalPassword" type="password" class="login-form-control" name="password" placeholder="••••••••" required autocomplete="current-password" style="padding-right: 44px;">
                    <button type="button" class="login-password-toggle" onclick="toggleModalPassword()" aria-label="Toggle password visibility">
                        <i class="fa-solid fa-eye" id="modalPasswordToggleIcon"></i>
                    </button>
                </div>
            </div>

            <!-- Remember Me -->
            <div class="login-options-row">
                <label class="login-remember-me" for="modalRemember">
                    <input class="login-remember-checkbox" type="checkbox" name="remember" id="modalRemember">
                    <span>Remember Me</span>
                </label>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="login-btn-submit" id="loginSubmitBtn">
                <span id="loginBtnText">Sign In</span>
                <i class="fa-solid fa-arrow-right" id="loginBtnIcon"></i>
                <i class="fa-solid fa-circle-notch fa-spin" id="loginBtnSpinner" style="display: none;"></i>
            </button>
        </form>

        <div class="login-modal-footer">
            <span>Don't have an account?</span>
            <a href="javascript:void(0)" onclick="openSignUpOptionsModal()" class="login-signup-link" style="cursor: pointer;">Sign Up</a>
        </div>
    </div>
</div>

<script>
    function ensureLoginModalInBody() {
        try {
            const backdrops = document.querySelectorAll('#loginModalBackdrop');
            if (backdrops.length > 1) {
                for (let i = 1; i < backdrops.length; i++) {
                    backdrops[i].remove();
                }
            }
            const backdrop = document.getElementById('loginModalBackdrop');
            if (backdrop && backdrop.parentNode !== document.body) {
                document.body.appendChild(backdrop);
            }
        } catch(e) {}
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', ensureLoginModalInBody);
    } else {
        ensureLoginModalInBody();
    }

    if (typeof $ !== 'undefined') {
        $(document).ajaxComplete(function() {
            ensureLoginModalInBody();
        });
    }

    // Global Login Modal Controller
    window.openLoginModal = function() {
        if (window.top && window.top !== window && typeof window.top.openLoginModal === 'function') {
            window.top.openLoginModal();
            return;
        }
        if (window.parent && window.parent !== window && typeof window.parent.openLoginModal === 'function') {
            window.parent.openLoginModal();
            return;
        }

        ensureLoginModalInBody();

        const backdrop = document.getElementById('loginModalBackdrop');
        if (backdrop) {
            if (backdrop.parentNode !== document.body) {
                document.body.appendChild(backdrop);
            }
            backdrop.classList.add('active');
            // Clear prior errors
            const errEl = document.getElementById('loginModalError');
            if (errEl) errEl.style.display = 'none';
            const succEl = document.getElementById('loginModalSuccess');
            if (succEl) succEl.style.display = 'none';
            
            // Close mobile navigation drawer if open
            const mobileNav = document.getElementById('mobileNav');
            if (mobileNav) mobileNav.classList.remove('open');

            // Focus email input smoothly
            setTimeout(function() {
                const emailInput = document.getElementById('modalEmail');
                if (emailInput) emailInput.focus();
            }, 150);
        }
    };

    window.closeLoginModal = function() {
        if (window.top && window.top !== window && typeof window.top.closeLoginModal === 'function') {
            window.top.closeLoginModal();
        }
        if (window.parent && window.parent !== window && typeof window.parent.closeLoginModal === 'function') {
            window.parent.closeLoginModal();
        }
        const backdrop = document.getElementById('loginModalBackdrop');
        if (backdrop) {
            backdrop.classList.remove('active');
        }
    };

    window.openSignUpOptionsModal = function(title, message) {
        if (window.top && window.top !== window && typeof window.top.openSignUpOptionsModal === 'function') {
            window.top.openSignUpOptionsModal(title, message);
            return;
        }
        if (window.parent && window.parent !== window && typeof window.parent.openSignUpOptionsModal === 'function') {
            window.parent.openSignUpOptionsModal(title, message);
            return;
        }

        window.closeLoginModal();
        const modalTitle = title || 'Create an Account of Your Choice';
        const modalDesc = message || 'Please select your preferred account type below to create an account and enjoy full access tailored to your legal needs.';
        if (typeof window.openPremiumGateModal === 'function') {
            window.openPremiumGateModal(modalTitle, modalDesc, false, true);
        } else {
            window.location.href = '/get-started';
        }
    };

    window.toggleModalPassword = function() {
        const passwordInput = document.getElementById('modalPassword');
        const icon = document.getElementById('modalPasswordToggleIcon');
        if (!passwordInput || !icon) return;

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    };

    window.handleAjaxLogin = function(e) {
        e.preventDefault();
        const form = document.getElementById('ajaxLoginForm');
        const submitBtn = document.getElementById('loginSubmitBtn');
        const btnText = document.getElementById('loginBtnText');
        const btnIcon = document.getElementById('loginBtnIcon');
        const btnSpinner = document.getElementById('loginBtnSpinner');
        const errorBox = document.getElementById('loginModalError');
        const errorMsg = document.getElementById('loginModalErrorMessage');
        const successBox = document.getElementById('loginModalSuccess');

        if (!form) return;

        // Reset states
        if (errorBox) errorBox.style.display = 'none';
        if (successBox) successBox.style.display = 'none';

        // Set Loading state
        if (submitBtn) submitBtn.disabled = true;
        if (btnText) btnText.textContent = 'Signing in...';
        if (btnIcon) btnIcon.style.display = 'none';
        if (btnSpinner) btnSpinner.style.display = 'inline-block';

        const formData = new FormData(form);

        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': formData.get('_token') || ''
            }
        })
        .then(async function(response) {
            if (response.ok || response.status === 200 || response.status === 204 || response.redirected) {
                if (successBox) successBox.style.display = 'flex';
                if (btnText) btnText.textContent = 'Success!';
                if (btnSpinner) btnSpinner.style.display = 'none';
                if (btnIcon) {
                    btnIcon.className = 'fa-solid fa-check';
                    btnIcon.style.display = 'inline-block';
                }
                
                // Reload current page or redirect to /
                setTimeout(function() {
                    window.location.reload();
                }, 700);
            } else if (response.status === 422) {
                const data = await response.json();
                let message = 'The provided credentials do not match our records.';
                if (data && data.errors) {
                    const firstKey = Object.keys(data.errors)[0];
                    if (firstKey && data.errors[firstKey] && data.errors[firstKey][0]) {
                        message = data.errors[firstKey][0];
                    }
                } else if (data && data.message) {
                    message = data.message;
                }
                showLoginError(message);
            } else if (response.status === 419) {
                showLoginError('Session expired. Page is reloading...');
                setTimeout(function() { window.location.reload(); }, 1200);
            } else {
                showLoginError('An unexpected error occurred. Please try again.');
            }
        })
        .catch(function(err) {
            console.error('Login error:', err);
            // Fallback: Submit form natively
            form.submit();
        })
        .finally(function() {
            if (submitBtn && (!successBox || successBox.style.display === 'none')) {
                submitBtn.disabled = false;
                if (btnText) btnText.textContent = 'Sign In';
                if (btnIcon) {
                    btnIcon.className = 'fa-solid fa-arrow-right';
                    btnIcon.style.display = 'inline-block';
                }
                if (btnSpinner) btnSpinner.style.display = 'none';
            }
        });

        function showLoginError(msg) {
            if (errorMsg) errorMsg.textContent = msg;
            if (errorBox) errorBox.style.display = 'flex';
            if (submitBtn) {
                submitBtn.disabled = false;
                if (btnText) btnText.textContent = 'Sign In';
                if (btnIcon) {
                    btnIcon.className = 'fa-solid fa-arrow-right';
                    btnIcon.style.display = 'inline-block';
                }
                if (btnSpinner) btnSpinner.style.display = 'none';
            }
        }
    };

    // Close on Escape key press
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' || e.keyCode === 27) {
            closeLoginModal();
        }
    });

    // Global click listener to intercept any link/button containing "Guest User"
    document.addEventListener('click', function(e) {
        const guestTarget = e.target.closest('a, button, .mobile-user-role-badge, .btn-signup');
        if (guestTarget && guestTarget.textContent && guestTarget.textContent.toLowerCase().includes('guest user')) {
            e.preventDefault();
            e.stopPropagation();
            window.openLoginModal();
        }
    }, true);
</script>
@endguest
