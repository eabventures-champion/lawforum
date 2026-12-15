@php
    $lfBrandStyle = $forceStyle ?? (function_exists('homepage_setting') ? homepage_setting('header_logo_style', 'gavel') : 'gavel');
    if (!in_array($lfBrandStyle, ['gavel', 'logo'], true)) {
        $lfBrandStyle = 'gavel';
    }
    $lfSizeClass = isset($size) && in_array($size, ['sm', 'lg'], true) ? 'lf-brand-mark--' . $size : '';
@endphp

@once
<style id="lf-brand-mark-styles">
    .lf-brand-mark.is-logo {
        width: 36px !important;
        height: 36px !important;
        min-width: 36px !important;
        min-height: 36px !important;
        border-radius: 9px !important;
        background: #0f766e !important;
        color: #ffffff !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        flex-shrink: 0 !important;
        position: relative !important;
        overflow: hidden !important;
        line-height: 1 !important;
        box-sizing: border-box !important;
    }

    .lf-brand-mark.is-logo i {
        width: auto !important;
        height: auto !important;
        background: transparent !important;
        border-radius: 0 !important;
        color: #ffffff !important;
        -webkit-text-fill-color: #ffffff !important;
        font-size: 16px !important;
        line-height: 1 !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    .lf-brand-mark.is-gavel {
        width: 42px !important;
        height: 38px !important;
        min-width: 42px !important;
        min-height: 38px !important;
        background: transparent !important;
        border: none !important;
        border-radius: 0 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        flex-shrink: 0 !important;
        position: relative !important;
        overflow: visible !important;
        line-height: 1 !important;
        padding: 0 !important;
        box-sizing: border-box !important;
    }

    .lf-brand-mark.is-logo.lf-brand-mark--sm {
        width: 32px !important;
        height: 32px !important;
        min-width: 32px !important;
        min-height: 32px !important;
        border-radius: 8px !important;
    }

    .lf-brand-mark.is-logo.lf-brand-mark--sm i {
        font-size: 14px !important;
    }

    .lf-brand-mark.is-gavel.lf-brand-mark--sm,
    .lf-brand-mark.is-gavel.lf-brand-mark--sm .lf-header-gavel-svg {
        width: 36px !important;
        height: 32px !important;
        min-width: 36px !important;
        min-height: 32px !important;
    }

    .lf-brand-mark.is-logo.lf-brand-mark--lg {
        width: 48px !important;
        height: 48px !important;
        min-width: 48px !important;
        min-height: 48px !important;
        border-radius: 12px !important;
    }

    .lf-brand-mark.is-logo.lf-brand-mark--lg i {
        font-size: 20px !important;
    }

    .lf-brand-mark.is-gavel.lf-brand-mark--lg,
    .lf-brand-mark.is-gavel.lf-brand-mark--lg .lf-header-gavel-svg {
        width: 58px !important;
        height: 52px !important;
        min-width: 58px !important;
        min-height: 52px !important;
    }

    .lf-brand-mark,
    .lf-brand-mark *,
    .lf-header-gavel-svg {
        pointer-events: none !important;
    }

    .lf-header-gavel-svg {
        width: 42px !important;
        height: 38px !important;
        display: block !important;
        overflow: visible !important;
    }

    .lf-header-gavel-arm {
        transform-origin: 205px 96px;
        animation: lfHeaderGavelStrike 2.6s cubic-bezier(0.4, 0, 0.2, 1) infinite;
    }

    .lf-header-gavel-sparks {
        transform-origin: 158px 112px;
        animation: lfHeaderGavelImpactPop 2.6s ease-out infinite;
    }

    @keyframes lfHeaderGavelStrike {
        0%, 18%  { transform: rotate(22deg); }
        34%      { transform: rotate(-16deg); }
        42%      { transform: rotate(-12deg); }
        50%      { transform: rotate(-16deg); }
        72%, 100%{ transform: rotate(22deg); }
    }

    @keyframes lfHeaderGavelImpactPop {
        0%, 30%  { opacity: 0; transform: scale(0.6); }
        35%      { opacity: 1; transform: scale(1.08); }
        46%      { opacity: 0; transform: scale(1.25); }
        51%      { opacity: 0.9; transform: scale(1.05); }
        64%, 100%{ opacity: 0; transform: scale(1.25); }
    }

    @media (prefers-reduced-motion: reduce) {
        .lf-header-gavel-arm,
        .lf-header-gavel-sparks {
            animation: none !important;
        }
        .lf-header-gavel-sparks {
            opacity: 0 !important;
        }
    }
</style>

@if(!request()->is('admin*'))
<style id="lf-unified-mobile-navbar-styles">
    :root {
        --lf-textile-color: #e4ecef;
        --lf-textile-color-soft: #ebf1f3;
        --lf-textile-image:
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
    }

    /* Woven Textile Navbar Background (Desktop & Mobile, Light Theme) */
    html:not([data-theme="dark"]) body:not(.is-embedded) nav#mainNav.nav-wrap,
    html:not([data-theme="dark"]) body:not(.is-embedded) .nav-wrap,
    html:not([data-theme="dark"]) body:not(.is-embedded) .nav-wrap.scrolled,
    html:not([data-theme="dark"]) body:not(.is-embedded) header.top-bar,
    html:not([data-theme="dark"]) body:not(.is-embedded) header.search-header,
    html:not([data-theme="dark"]) body:not(.is-embedded) header.srp-header,
    html:not([data-theme="dark"]) body:not(.is-embedded) header.news-header-wrapper,
    html:not([data-theme="dark"]) body:not(.is-embedded) header.gate-header,
    html:not([data-theme="dark"]) body:not(.is-embedded) .top-header,
    html:not([data-theme="dark"]) body.standalone-view nav.content-nav,
    html:not([data-theme="dark"]) body:not(.is-embedded) nav.navbar.navbar-light.bg-white {
        background-color: var(--lf-textile-color, #e4ecef) !important;
        background-image: var(--lf-textile-image) !important;
        border-bottom: 1px solid #cbd5e1 !important;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.06) !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
    }

    .nav-wrap .nav-mobile-toggle,
    nav#mainNav .nav-mobile-toggle,
    .srp-header .mobile-menu-toggle {
        background: transparent !important;
        background-color: transparent !important;
        border: none !important;
        box-shadow: none !important;
        color: #0f172a !important;
        font-size: 22px !important;
        width: auto !important;
        height: auto !important;
        padding: 6px 8px !important;
        border-radius: 8px !important;
        line-height: 1 !important;
        cursor: pointer !important;
    }

    .nav-wrap .nav-mobile-toggle:hover,
    nav#mainNav .nav-mobile-toggle:hover,
    .srp-header .mobile-menu-toggle:hover {
        background: rgba(15, 23, 42, 0.05) !important;
        background-color: rgba(15, 23, 42, 0.05) !important;
    }

    html[data-theme="dark"] .nav-wrap .nav-mobile-toggle,
    html[data-theme="dark"] nav#mainNav .nav-mobile-toggle,
    html[data-theme="dark"] .srp-header .mobile-menu-toggle {
        color: #f8fafc !important;
    }

    html[data-theme="dark"] .nav-wrap .nav-mobile-toggle:hover,
    html[data-theme="dark"] nav#mainNav .nav-mobile-toggle:hover,
    html[data-theme="dark"] .srp-header .mobile-menu-toggle:hover {
        background: rgba(255, 255, 255, 0.08) !important;
        background-color: rgba(255, 255, 255, 0.08) !important;
    }

    .lf-nav-brand-group {
        display: inline-flex !important;
        align-items: center !important;
        gap: 10px !important;
        min-width: 0 !important;
        flex-shrink: 0 !important;
    }

    .lf-nav-back-btn {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 34px !important;
        height: 34px !important;
        border-radius: 9px !important;
        background: rgba(255, 255, 255, 0.78) !important;
        border: 1px solid rgba(15, 23, 42, 0.14) !important;
        color: #0f172a !important;
        font-size: 14px !important;
        line-height: 1 !important;
        cursor: pointer !important;
        flex-shrink: 0 !important;
        padding: 0 !important;
        transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease, transform 0.15s ease !important;
    }

    .lf-nav-back-btn:hover {
        background: #e6f4f1 !important;
        border-color: #99f6e4 !important;
        color: #0f766e !important;
        transform: translateX(-1px) !important;
    }

    html[data-theme="dark"] .lf-nav-back-btn {
        background: rgba(255, 255, 255, 0.08) !important;
        border-color: rgba(255, 255, 255, 0.16) !important;
        color: #f8fafc !important;
    }

    @media (max-width: 820px) {
        html:not([data-theme="dark"]) body:not(.is-embedded) .nav-wrap,
        html:not([data-theme="dark"]) body:not(.is-embedded) nav#mainNav.nav-wrap {
            background-color: var(--lf-textile-color, #e4ecef) !important;
            background-image: var(--lf-textile-image) !important;
            border-bottom: 1px solid #cbd5e1 !important;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.06) !important;
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
        }

        html body:not(.is-embedded) .nav-wrap .nav-inner,
        html body:not(.is-embedded) nav#mainNav.nav-wrap .nav-inner {
            padding: 12px 16px !important;
            gap: 10px !important;
        }

        html:not([data-theme="dark"]) body:not(.is-embedded) .nav-wrap .nav-logo-text,
        html:not([data-theme="dark"]) body:not(.is-embedded) nav#mainNav.nav-wrap .nav-logo-text {
            font-size: 18px !important;
            font-weight: 800 !important;
            color: #0f172a !important;
            -webkit-text-fill-color: #0f172a !important;
            background: none !important;
            letter-spacing: -0.02em !important;
            line-height: 1 !important;
        }

        html body:not(.is-embedded) .nav-wrap .nav-inner.lf-has-back-btn,
        html body:not(.is-embedded) nav#mainNav.nav-wrap .nav-inner.lf-has-back-btn {
            position: relative !important;
            min-height: 60px !important;
        }

        html body:not(.is-embedded) .nav-wrap .nav-inner.lf-has-back-btn .lf-nav-brand-group > a.nav-logo,
        html body:not(.is-embedded) nav#mainNav.nav-wrap .nav-inner.lf-has-back-btn .lf-nav-brand-group > a.nav-logo {
            position: absolute !important;
            left: 50% !important;
            top: 50% !important;
            transform: translate(-50%, -50%) !important;
            gap: 7px !important;
            margin: 0 !important;
            max-width: calc(100% - 116px) !important;
            z-index: 1 !important;
        }

        html body:not(.is-embedded) .nav-wrap .nav-inner.lf-has-back-btn .lf-nav-brand-group > a.nav-logo .lf-brand-mark.is-gavel,
        html body:not(.is-embedded) .nav-wrap .nav-inner.lf-has-back-btn .lf-nav-brand-group > a.nav-logo .lf-brand-mark.is-gavel .lf-header-gavel-svg,
        html body:not(.is-embedded) nav#mainNav.nav-wrap .nav-inner.lf-has-back-btn .lf-nav-brand-group > a.nav-logo .lf-brand-mark.is-gavel,
        html body:not(.is-embedded) nav#mainNav.nav-wrap .nav-inner.lf-has-back-btn .lf-nav-brand-group > a.nav-logo .lf-brand-mark.is-gavel .lf-header-gavel-svg {
            width: 32px !important;
            height: 29px !important;
            min-width: 32px !important;
            min-height: 29px !important;
        }

        html body:not(.is-embedded) .nav-wrap .nav-inner.lf-has-back-btn .lf-nav-brand-group > a.nav-logo .lf-brand-mark.is-logo,
        html body:not(.is-embedded) nav#mainNav.nav-wrap .nav-inner.lf-has-back-btn .lf-nav-brand-group > a.nav-logo .lf-brand-mark.is-logo {
            width: 28px !important;
            height: 28px !important;
            min-width: 28px !important;
            min-height: 28px !important;
            border-radius: 7px !important;
        }

        html body:not(.is-embedded) .nav-wrap .nav-inner.lf-has-back-btn .lf-nav-brand-group > a.nav-logo .nav-logo-text,
        html body:not(.is-embedded) nav#mainNav.nav-wrap .nav-inner.lf-has-back-btn .lf-nav-brand-group > a.nav-logo .nav-logo-text {
            font-size: 15.5px !important;
            font-weight: 800 !important;
            letter-spacing: -0.02em !important;
            white-space: nowrap !important;
        }

        html body:not(.is-embedded) .nav-wrap .nav-inner.lf-has-back-btn .lf-nav-back-btn,
        html body:not(.is-embedded) .nav-wrap .nav-inner.lf-has-back-btn .mobile-nav-right,
        html body:not(.is-embedded) .nav-wrap .nav-inner.lf-has-back-btn .nav-mobile-toggle {
            position: relative !important;
            z-index: 2 !important;
        }
    }

    @media (max-width: 480px) {
        .lf-nav-brand-group {
            gap: 8px !important;
        }

        .lf-nav-back-btn {
            width: 32px !important;
            height: 32px !important;
            font-size: 13px !important;
        }
    }
</style>

@if(!request()->is('/') && !request()->is('home*') && !request()->is('accounts*') && !request()->is('get-started*'))
<script id="lf-nav-back-script">
    (function() {
        window.lfNavigateBack = function() {
            try {
                var ref = document.referrer || '';
                if (window.history.length > 1 && ref) {
                    var refUrl = new URL(ref, window.location.origin);
                    if (refUrl.origin === window.location.origin && refUrl.href !== window.location.href) {
                        window.history.back();
                        return;
                    }
                }
            } catch (e) {}
            window.location.href = '/';
        };

        function attachNavbarBackButton() {
            if (window.location.pathname === '/' || window.self !== window.top) {
                return;
            }
            if (document.documentElement.classList.contains('is-embedded') ||
                (document.body && document.body.classList.contains('is-embedded'))) {
                return;
            }

            var logo = document.querySelector('nav.nav-wrap .nav-inner > a.nav-logo, nav#mainNav .nav-inner > a.nav-logo, header.srp-header .brand-link');
            if (!logo || !logo.parentNode) {
                return;
            }
            if (logo.closest('.lf-nav-brand-group') || logo.parentNode.querySelector('.lf-nav-back-btn')) {
                return;
            }

            var backBtn = document.createElement('button');
            backBtn.type = 'button';
            backBtn.className = 'lf-nav-back-btn';
            backBtn.setAttribute('aria-label', 'Go back to previous page');
            backBtn.setAttribute('title', 'Back to previous page');
            backBtn.innerHTML = '<i class="fa-solid fa-arrow-left" aria-hidden="true"></i>';
            backBtn.addEventListener('click', window.lfNavigateBack);

            var group = document.createElement('div');
            group.className = 'lf-nav-brand-group';
            logo.parentNode.insertBefore(group, logo);
            group.appendChild(backBtn);
            group.appendChild(logo);

            var navInner = logo.closest('.nav-inner');
            if (navInner) {
                navInner.classList.add('lf-has-back-btn');
            }
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', attachNavbarBackButton);
        } else {
            attachNavbarBackButton();
        }
    })();
</script>
@endif
@endif
@endonce

<span class="lf-brand-mark {{ $lfBrandStyle === 'logo' ? 'is-logo' : 'is-gavel' }} {{ $lfSizeClass }} {{ $extraClass ?? '' }}" aria-hidden="true">
    @if($lfBrandStyle === 'logo')
        <i class="fa fa-balance-scale fa-solid fa-scale-balanced"></i>
    @else
        <svg class="lf-header-gavel-svg" viewBox="120 34 114 108" fill="none" xmlns="http://www.w3.org/2000/svg">
            <!-- Sound Block (Wooden Striking Base) -->
            <ellipse cx="164" cy="134" rx="34" ry="5" fill="#cbd5e1" fill-opacity="0.7"/>
            <rect x="134" y="121" width="60" height="12" rx="5" fill="#78350f" stroke="#161925" stroke-width="2.6"/>
            <rect x="142" y="114" width="44" height="8" rx="3" fill="#b45309" stroke="#161925" stroke-width="2.4"/>

            <!-- Impact Sparks -->
            <g class="lf-header-gavel-sparks">
                <path d="M135 107 L127 101" stroke="#0f766e" stroke-width="2.6" stroke-linecap="round"/>
                <path d="M142 100 L139 91" stroke="#d97706" stroke-width="2.6" stroke-linecap="round"/>
                <path d="M186 105 L194 99" stroke="#0f766e" stroke-width="2.6" stroke-linecap="round"/>
            </g>

            <!-- Animated Striking Gavel -->
            <g class="lf-header-gavel-arm">
                <!-- Gavel Handle -->
                <path d="M168 74 L222 104 C226 106, 226 112, 222 114 C219 116, 215 115, 213 113 L161 84 Z" fill="#92400e" stroke="#161925" stroke-width="2.6" stroke-linejoin="round"/>
                <!-- Handle Brass Grip Ring -->
                <rect x="206" y="99" width="7" height="11" rx="2" transform="rotate(29 206 99)" fill="#f59e0b" stroke="#161925" stroke-width="2"/>

                <!-- Gavel Mallet Head -->
                <g transform="rotate(29 162 78)">
                    <rect x="148" y="54" width="28" height="48" rx="5" fill="#7c2d12" stroke="#161925" stroke-width="2.6"/>
                    <rect x="144" y="50" width="36" height="9" rx="3.5" fill="#d97706" stroke="#161925" stroke-width="2.4"/>
                    <rect x="144" y="97" width="36" height="9" rx="3.5" fill="#d97706" stroke="#161925" stroke-width="2.4"/>
                    <rect x="148" y="74" width="28" height="8" fill="#f59e0b" stroke="#161925" stroke-width="2"/>
                </g>
            </g>
        </svg>
    @endif
</span>
