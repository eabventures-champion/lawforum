@php
    $lfBrandStyle = $forceStyle ?? (function_exists('homepage_setting') ? homepage_setting('header_logo_style', 'gavel') : 'gavel');
    if (!in_array($lfBrandStyle, ['gavel', 'logo'], true)) {
        $lfBrandStyle = 'gavel';
    }
@endphp

@once
<style id="lf-brand-mark-styles">
    .lf-brand-mark {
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

    .lf-brand-mark i {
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

    .lf-gavel-svg {
        width: 24px !important;
        height: 24px !important;
        display: block !important;
        overflow: visible !important;
    }

    .lf-gavel-mallet {
        transform-origin: 18px 18px;
        animation: lfGavelStrike 2.6s cubic-bezier(0.4, 0, 0.2, 1) infinite;
    }

    .lf-gavel-impact {
        transform-origin: 11px 20px;
        animation: lfGavelRipple 2.6s cubic-bezier(0.4, 0, 0.2, 1) infinite;
    }

    @keyframes lfGavelStrike {
        0%, 100% { transform: rotate(0deg); }
        14%      { transform: rotate(-28deg); }
        24%      { transform: rotate(10deg); }
        32%      { transform: rotate(-16deg); }
        42%      { transform: rotate(10deg); }
        54%      { transform: rotate(0deg); }
    }

    @keyframes lfGavelRipple {
        0%, 20%, 38%, 100% { opacity: 0; transform: scale(0.5); }
        25%                { opacity: 0.95; transform: scale(1.1); }
        34%                { opacity: 0; transform: scale(1.45); }
        43%                { opacity: 0.95; transform: scale(1.1); }
        54%                { opacity: 0; transform: scale(1.5); }
    }

    @media (prefers-reduced-motion: reduce) {
        .lf-gavel-mallet,
        .lf-gavel-impact {
            animation: none !important;
        }
        .lf-gavel-impact {
            opacity: 0 !important;
        }
    }
</style>
@endonce

<span class="lf-brand-mark {{ $extraClass ?? '' }}" aria-hidden="true">
    @if($lfBrandStyle === 'logo')
        <i class="fa-solid fa-scale-balanced"></i>
    @else
        <svg class="lf-gavel-svg" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
            <!-- Sound Block Base -->
            <rect x="4" y="21" width="14" height="3.2" rx="1.4" fill="#ffffff" fill-opacity="0.95"/>
            <rect x="6" y="19.3" width="10" height="2" rx="0.9" fill="#ffffff" fill-opacity="0.72"/>

            <!-- Impact Spark / Ripple -->
            <g class="lf-gavel-impact" stroke="#fde68a" stroke-width="1.5" stroke-linecap="round">
                <line x1="6.5" y1="17.5" x2="4.2" y2="15.8"/>
                <line x1="11" y1="16.2" x2="11" y2="13.8"/>
                <line x1="15.2" y1="17.5" x2="17.3" y2="15.8"/>
            </g>

            <!-- Animated Mallet (Head + Handle) -->
            <g class="lf-gavel-mallet">
                <!-- Handle -->
                <rect x="12.2" y="10.4" width="12.6" height="2.6" rx="1.3" transform="rotate(34 12.2 10.4)" fill="#ffffff"/>
                <!-- Mallet Head -->
                <rect x="7.8" y="4.8" width="9.2" height="5.2" rx="1.5" transform="rotate(-56 7.8 4.8)" fill="#ffffff"/>
                <!-- Mallet Cap Rings -->
                <rect x="6.6" y="3.5" width="2.2" height="6.2" rx="1" transform="rotate(-56 6.6 3.5)" fill="#ccfbf1"/>
                <rect x="11.8" y="7" width="2.2" height="6.2" rx="1" transform="rotate(-56 11.8 7)" fill="#ccfbf1"/>
            </g>
        </svg>
    @endif
</span>
