<style id="lf-page-preloader-styles">
    #lf-page-preloader {
        position: fixed !important;
        inset: 0 !important;
        z-index: 2147483640 !important;
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 18px !important;
        background: radial-gradient(circle at center, #ffffff 0%, #f8fafc 100%) !important;
        opacity: 1 !important;
        visibility: visible !important;
        transition: opacity 0.35s ease, visibility 0.35s ease !important;
        margin: 0 !important;
        padding: 20px !important;
        box-sizing: border-box !important;
    }

    #lf-page-preloader.is-hidden {
        opacity: 0 !important;
        visibility: hidden !important;
        pointer-events: none !important;
    }

    #lf-page-preloader.lf-preloader-dark,
    html[data-theme="dark"] #lf-page-preloader {
        background: radial-gradient(circle at center, #0f172a 0%, #0b0f1a 100%) !important;
    }

    @media print {
        #lf-page-preloader {
            display: none !important;
        }
    }

    .lf-preloader-stage {
        position: relative;
        width: 124px;
        height: 124px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .lf-preloader-halo {
        position: absolute;
        width: 124px;
        height: 124px;
        border-radius: 50%;
        border: 1.5px solid rgba(15, 118, 110, 0.11);
        box-sizing: border-box;
        pointer-events: none;
    }

    #lf-page-preloader.lf-preloader-dark .lf-preloader-halo,
    html[data-theme="dark"] #lf-page-preloader .lf-preloader-halo {
        border-color: rgba(20, 184, 166, 0.18);
    }

    .lf-preloader-orbit-outer {
        position: absolute;
        width: 122px;
        height: 122px;
        animation: lfPreloaderOrbitReverse 2.8s linear infinite;
        pointer-events: none;
    }

    .lf-preloader-orbit-outer-arc {
        stroke: rgba(15, 118, 110, 0.28);
    }

    #lf-page-preloader.lf-preloader-dark .lf-preloader-orbit-outer-arc,
    html[data-theme="dark"] #lf-page-preloader .lf-preloader-orbit-outer-arc {
        stroke: rgba(45, 212, 191, 0.34);
    }

    .lf-preloader-orbit-svg {
        position: absolute;
        width: 108px;
        height: 108px;
        animation: lfPreloaderOrbit 1.3s linear infinite;
        pointer-events: none;
    }

    .lf-preloader-orbit-track {
        stroke: rgba(15, 118, 110, 0.12);
    }

    .lf-preloader-orbit-primary {
        stroke: #0f766e;
    }

    .lf-preloader-orbit-secondary {
        stroke: #d97706;
    }

    .lf-preloader-orbit-dot {
        fill: #0f766e;
    }

    #lf-page-preloader.lf-preloader-dark .lf-preloader-orbit-track,
    html[data-theme="dark"] #lf-page-preloader .lf-preloader-orbit-track {
        stroke: rgba(20, 184, 166, 0.18);
    }

    #lf-page-preloader.lf-preloader-dark .lf-preloader-orbit-primary,
    html[data-theme="dark"] #lf-page-preloader .lf-preloader-orbit-primary {
        stroke: #14b8a6;
    }

    #lf-page-preloader.lf-preloader-dark .lf-preloader-orbit-secondary,
    html[data-theme="dark"] #lf-page-preloader .lf-preloader-orbit-secondary {
        stroke: #f59e0b;
    }

    #lf-page-preloader.lf-preloader-dark .lf-preloader-orbit-dot,
    html[data-theme="dark"] #lf-page-preloader .lf-preloader-orbit-dot {
        fill: #14b8a6;
    }

    .lf-preloader-medallion {
        position: relative;
        width: 86px;
        height: 86px;
        border-radius: 50%;
        background: #ffffff;
        border: 1px solid rgba(226, 232, 240, 0.9);
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 2;
        box-sizing: border-box;
    }

    #lf-page-preloader.lf-preloader-dark .lf-preloader-medallion,
    html[data-theme="dark"] #lf-page-preloader .lf-preloader-medallion {
        background: #131926;
        border-color: rgba(51, 65, 85, 0.85);
        box-shadow: 0 10px 28px rgba(0, 0, 0, 0.45);
    }

    .lf-preloader-gavel-svg {
        width: 50px;
        height: 46px;
        display: block;
        overflow: visible;
        pointer-events: none;
    }

    .lf-preloader-gavel-arm {
        transform-origin: 205px 96px;
        animation: lfPreloaderGavelStrike 1.6s cubic-bezier(0.4, 0, 0.2, 1) infinite;
    }

    .lf-preloader-gavel-sparks {
        transform-origin: 158px 112px;
        animation: lfPreloaderGavelImpactPop 1.6s ease-out infinite;
    }

    .lf-preloader-brand {
        font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 1.15rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        line-height: 1.2;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        user-select: none;
    }

    .lf-preloader-word-primary {
        color: #0f172a;
    }

    .lf-preloader-word-accent {
        color: #0f766e;
    }

    #lf-page-preloader.lf-preloader-dark .lf-preloader-word-primary,
    html[data-theme="dark"] #lf-page-preloader .lf-preloader-word-primary {
        color: #f8fafc;
    }

    #lf-page-preloader.lf-preloader-dark .lf-preloader-word-accent,
    html[data-theme="dark"] #lf-page-preloader .lf-preloader-word-accent {
        color: #14b8a6;
    }

    .lf-preloader-bar {
        width: 134px;
        height: 3px;
        border-radius: 999px;
        background: rgba(15, 118, 110, 0.14);
        overflow: hidden;
        position: relative;
    }

    #lf-page-preloader.lf-preloader-dark .lf-preloader-bar,
    html[data-theme="dark"] #lf-page-preloader .lf-preloader-bar {
        background: rgba(20, 184, 166, 0.2);
    }

    .lf-preloader-bar-fill {
        position: absolute;
        top: 0;
        left: 0;
        height: 100%;
        width: 48%;
        border-radius: 999px;
        background: #0f766e;
        animation: lfPreloaderProgress 1.15s ease-in-out infinite;
    }

    #lf-page-preloader.lf-preloader-dark .lf-preloader-bar-fill,
    html[data-theme="dark"] #lf-page-preloader .lf-preloader-bar-fill {
        background: #14b8a6;
    }

    @keyframes lfPreloaderOrbit {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    @keyframes lfPreloaderOrbitReverse {
        0% { transform: rotate(360deg); }
        100% { transform: rotate(0deg); }
    }

    @keyframes lfPreloaderGavelStrike {
        0%, 18%  { transform: rotate(22deg); }
        34%      { transform: rotate(-16deg); }
        42%      { transform: rotate(-12deg); }
        50%      { transform: rotate(-16deg); }
        72%, 100%{ transform: rotate(22deg); }
    }

    @keyframes lfPreloaderGavelImpactPop {
        0%, 30%  { opacity: 0; transform: scale(0.6); }
        35%      { opacity: 1; transform: scale(1.08); }
        46%      { opacity: 0; transform: scale(1.25); }
        51%      { opacity: 0.9; transform: scale(1.05); }
        64%, 100%{ opacity: 0; transform: scale(1.25); }
    }

    @keyframes lfPreloaderProgress {
        0%   { transform: translateX(-110%); }
        100% { transform: translateX(220%); }
    }

    @media (prefers-reduced-motion: reduce) {
        .lf-preloader-orbit-outer,
        .lf-preloader-orbit-svg,
        .lf-preloader-gavel-arm,
        .lf-preloader-gavel-sparks,
        .lf-preloader-bar-fill {
            animation: none !important;
        }
        .lf-preloader-gavel-sparks {
            opacity: 0 !important;
        }
        .lf-preloader-bar-fill {
            width: 100% !important;
            transform: none !important;
        }
    }
</style>

@php
    $lfPreloaderStyle = function_exists('homepage_setting') ? homepage_setting('header_logo_style', 'gavel') : 'gavel';
    if (!in_array($lfPreloaderStyle, ['gavel', 'logo'], true)) {
        $lfPreloaderStyle = 'gavel';
    }
@endphp

<div id="lf-page-preloader" role="status" aria-live="polite" aria-label="Loading Legals Forum">
    <div class="lf-preloader-stage" aria-hidden="true">
        <div class="lf-preloader-halo"></div>

        <svg class="lf-preloader-orbit-outer" viewBox="0 0 122 122" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle class="lf-preloader-orbit-outer-arc" cx="61" cy="61" r="57" stroke-width="1.4" stroke-linecap="round" stroke-dasharray="48 130 22 160"/>
        </svg>

        <svg class="lf-preloader-orbit-svg" viewBox="0 0 108 108" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle class="lf-preloader-orbit-track" cx="54" cy="54" r="48" stroke-width="2.4"/>
            <circle class="lf-preloader-orbit-primary" cx="54" cy="54" r="48" stroke-width="3.2" stroke-linecap="round" stroke-dasharray="96 206"/>
            <circle class="lf-preloader-orbit-secondary" cx="54" cy="54" r="48" stroke-width="2.8" stroke-linecap="round" stroke-dasharray="56 246" stroke-dashoffset="-168"/>
            <circle class="lf-preloader-orbit-dot" cx="54" cy="6" r="3.4"/>
        </svg>

        <div class="lf-preloader-medallion">
            @if($lfPreloaderStyle === 'logo')
                <i class="fa-solid fa-scale-balanced" style="font-size: 30px; color: #0f766e;"></i>
            @else
                <svg class="lf-preloader-gavel-svg" viewBox="120 34 114 108" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <!-- Sound Block (Wooden Striking Base) -->
                    <ellipse cx="164" cy="134" rx="34" ry="5" fill="#cbd5e1" fill-opacity="0.7"/>
                    <rect x="134" y="121" width="60" height="12" rx="5" fill="#78350f" stroke="#161925" stroke-width="2.6"/>
                    <rect x="142" y="114" width="44" height="8" rx="3" fill="#b45309" stroke="#161925" stroke-width="2.4"/>

                    <!-- Impact Sparks -->
                    <g class="lf-preloader-gavel-sparks">
                        <path d="M135 107 L127 101" stroke="#0f766e" stroke-width="2.6" stroke-linecap="round"/>
                        <path d="M142 100 L139 91" stroke="#d97706" stroke-width="2.6" stroke-linecap="round"/>
                        <path d="M186 105 L194 99" stroke="#0f766e" stroke-width="2.6" stroke-linecap="round"/>
                    </g>

                    <!-- Animated Striking Gavel -->
                    <g class="lf-preloader-gavel-arm">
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
        </div>
    </div>

    <div class="lf-preloader-brand" aria-hidden="true">
        <span class="lf-preloader-word-primary">Legals</span>
        <span class="lf-preloader-word-accent">Forum</span>
    </div>

    <div class="lf-preloader-bar" aria-hidden="true">
        <div class="lf-preloader-bar-fill"></div>
    </div>
</div>

<script id="lf-page-preloader-script">
    (function () {
        var el = document.getElementById('lf-page-preloader');
        if (!el) return;

        if (window.self !== window.top) {
            el.parentNode.removeChild(el);
            return;
        }

        try {
            var docTheme = document.documentElement.getAttribute('data-theme');
            var storedTheme = window.localStorage ? window.localStorage.getItem('theme') : null;
            if (docTheme === 'dark' || storedTheme === 'dark') {
                el.classList.add('lf-preloader-dark');
            }
        } catch (e) {}

        var startTime = Date.now();
        var dismissed = false;

        function hidePreloader() {
            if (dismissed) return;
            dismissed = true;

            var elapsed = Date.now() - startTime;
            var wait = Math.max(0, 420 - elapsed);

            window.setTimeout(function () {
                el.classList.add('is-hidden');
                window.setTimeout(function () {
                    if (el && el.parentNode) {
                        el.parentNode.removeChild(el);
                    }
                }, 380);
            }, wait);
        }

        if (document.readyState === 'complete') {
            hidePreloader();
        } else {
            window.addEventListener('load', hidePreloader);
        }

        window.addEventListener('pageshow', function (event) {
            if (event && event.persisted) {
                dismissed = true;
                if (el && el.parentNode) {
                    el.parentNode.removeChild(el);
                }
            }
        });

        window.setTimeout(hidePreloader, 3500);
    })();
</script>
