@php
    $svgTheme = $theme ?? 'christmas';
    $svgSize = $size ?? 44;
    $svgId = $uid ?? ('lfevt_' . substr(md5($svgTheme . $svgSize . uniqid('', true)), 0, 6));
@endphp

@if($svgTheme === 'christmas')
<svg class="lfevt-svg lfevt-svg-christmas" viewBox="0 0 80 80" width="{{ $svgSize }}" height="{{ $svgSize }}" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <defs>
        <linearGradient id="{{ $svgId }}_box" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0%" stop-color="#ef4444"/>
            <stop offset="100%" stop-color="#991b1b"/>
        </linearGradient>
        <linearGradient id="{{ $svgId }}_lid" x1="0" y1="0" x2="1" y2="0">
            <stop offset="0%" stop-color="#f87171"/>
            <stop offset="50%" stop-color="#dc2626"/>
            <stop offset="100%" stop-color="#b91c1c"/>
        </linearGradient>
        <linearGradient id="{{ $svgId }}_gold" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0%" stop-color="#fef08a"/>
            <stop offset="55%" stop-color="#f59e0b"/>
            <stop offset="100%" stop-color="#b45309"/>
        </linearGradient>
        <linearGradient id="{{ $svgId }}_tree" x1="0.5" y1="0" x2="0.5" y2="1">
            <stop offset="0%" stop-color="#22c55e"/>
            <stop offset="100%" stop-color="#14532d"/>
        </linearGradient>
    </defs>

    <!-- Animated Christmas Tree (left back) -->
    <g class="lfevt-tree-group">
        <rect x="19.5" y="59" width="5" height="9" rx="1.5" fill="#78350f"/>
        <polygon points="22,19 9,39 35,39" fill="url(#{{ $svgId }}_tree)" stroke="#86efac" stroke-width="0.6"/>
        <polygon points="22,29 6,51 38,51" fill="url(#{{ $svgId }}_tree)" stroke="#86efac" stroke-width="0.6"/>
        <polygon points="22,40 4,62 40,62" fill="#15803d" stroke="#86efac" stroke-width="0.6"/>
        <!-- Tree Star Topper -->
        <polygon class="lfevt-star-glow" points="22,11 24.1,16 29.4,16.4 25.3,19.8 26.6,25 22,22.2 17.4,25 18.7,19.8 14.6,16.4 19.9,16" fill="#fde047" stroke="#f59e0b" stroke-width="0.7"/>
        <!-- Twinkling Ornaments -->
        <circle class="lfevt-ornament lfevt-orn-1" cx="17" cy="36" r="2.2" fill="#ef4444"/>
        <circle class="lfevt-ornament lfevt-orn-2" cx="27" cy="35" r="2" fill="#fde047"/>
        <circle class="lfevt-ornament lfevt-orn-3" cx="14" cy="48" r="2.3" fill="#38bdf8"/>
        <circle class="lfevt-ornament lfevt-orn-1" cx="25" cy="46" r="2.1" fill="#f87171"/>
        <circle class="lfevt-ornament lfevt-orn-2" cx="12" cy="58" r="2.1" fill="#fde047"/>
        <circle class="lfevt-ornament lfevt-orn-3" cx="28" cy="57" r="2.2" fill="#f472b6"/>
    </g>

    <!-- Animated Golden Christmas Bells (top right) -->
    <g class="lfevt-bells-group">
        <!-- Left Bell -->
        <g class="lfevt-bell-left">
            <path d="M51 20 C46 20 44 25 43.5 30 L41 34 H61 L58.5 30 C58 25 56 20 51 20 Z" fill="url(#{{ $svgId }}_gold)" stroke="#92400e" stroke-width="0.8"/>
            <circle cx="51" cy="35.5" r="2.4" fill="#b45309"/>
        </g>
        <!-- Right Bell -->
        <g class="lfevt-bell-right">
            <path d="M63 22 C58.5 22 57 26.5 56.5 31 L54.5 35 H71.5 L69.5 31 C69 26.5 67.5 22 63 22 Z" fill="url(#{{ $svgId }}_gold)" stroke="#92400e" stroke-width="0.8"/>
            <circle cx="63" cy="36.2" r="2.2" fill="#b45309"/>
        </g>
        <!-- Holly Ribbon Bow -->
        <path d="M57 18 C52 12 46 16 52 20 Z" fill="#ef4444" stroke="#991b1b" stroke-width="0.6"/>
        <path d="M57 18 C62 12 68 16 62 20 Z" fill="#ef4444" stroke="#991b1b" stroke-width="0.6"/>
        <circle cx="57" cy="18.5" r="2.5" fill="#dc2626" stroke="#fde047" stroke-width="0.7"/>
        <circle cx="53.5" cy="21" r="1.4" fill="#22c55e"/>
        <circle cx="60.5" cy="21" r="1.4" fill="#22c55e"/>
    </g>

    <!-- Sparkles popping out of the Gift Box -->
    <g class="lfevt-sparkles">
        <path class="lfevt-sparkle lfevt-sp-1" d="M48 39 L49.2 42 L52.2 43.2 L49.2 44.4 L48 47.4 L46.8 44.4 L43.8 43.2 L46.8 42 Z" fill="#fef08a"/>
        <path class="lfevt-sparkle lfevt-sp-2" d="M36 42 L37 44.2 L39.2 45.2 L37 46.2 L36 48.4 L35 46.2 L32.8 45.2 L35 44.2 Z" fill="#ffffff"/>
        <circle class="lfevt-sparkle lfevt-sp-3" cx="62" cy="44" r="2" fill="#fde047"/>
    </g>

    <!-- Animated Christmas Gift Box (center foreground) -->
    <g class="lfevt-box-group">
        <!-- Box Base -->
        <rect x="28" y="48" width="40" height="23" rx="3.5" fill="url(#{{ $svgId }}_box)" stroke="#7f1d1d" stroke-width="1"/>
        <!-- Gold Vertical Ribbon -->
        <rect x="44.5" y="48" width="7" height="23" fill="url(#{{ $svgId }}_gold)"/>
        <!-- Gold Horizontal Accent Ribbon -->
        <rect x="28" y="57" width="40" height="4.5" fill="url(#{{ $svgId }}_gold)" opacity="0.92"/>
        <!-- Gift Lid (bounces & tilts invitingly!) -->
        <g class="lfevt-lid-group">
            <rect x="25" y="41" width="46" height="9.5" rx="2.5" fill="url(#{{ $svgId }}_lid)" stroke="#7f1d1d" stroke-width="1"/>
            <rect x="44.5" y="41" width="7" height="9.5" fill="url(#{{ $svgId }}_gold)"/>
            <!-- Bow Loops -->
            <path d="M48 41 C41 32 32 35 37 41 Z" fill="url(#{{ $svgId }}_gold)" stroke="#b45309" stroke-width="0.8"/>
            <path d="M48 41 C55 32 64 35 59 41 Z" fill="url(#{{ $svgId }}_gold)" stroke="#b45309" stroke-width="0.8"/>
            <circle cx="48" cy="40.5" r="3" fill="#fef08a" stroke="#b45309" stroke-width="0.8"/>
        </g>
    </g>
</svg>
@elseif($svgTheme === 'new_year')
<svg class="lfevt-svg lfevt-svg-newyear" viewBox="0 0 80 80" width="{{ $svgSize }}" height="{{ $svgSize }}" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <g class="lfevt-sparkles">
        <path class="lfevt-sparkle lfevt-sp-1" d="M22 14 L24.5 20 L31 22 L24.5 24 L22 30 L19.5 24 L13 22 L19.5 20 Z" fill="#fde047"/>
        <path class="lfevt-sparkle lfevt-sp-2" d="M58 12 L60 17 L65 19 L60 21 L58 26 L56 21 L51 19 L56 17 Z" fill="#38bdf8"/>
        <circle class="lfevt-sparkle lfevt-sp-3" cx="42" cy="18" r="2.6" fill="#f472b6"/>
        <circle class="lfevt-sparkle lfevt-sp-1" cx="64" cy="34" r="2" fill="#fde047"/>
    </g>
    <g class="lfevt-box-group">
        <rect x="20" y="42" width="40" height="27" rx="4" fill="#312e81" stroke="#fbbf24" stroke-width="1.4"/>
        <rect x="36" y="42" width="8" height="27" fill="#fbbf24"/>
        <g class="lfevt-lid-group">
            <rect x="16" y="34" width="48" height="10" rx="3" fill="#4f46e5" stroke="#fbbf24" stroke-width="1.2"/>
            <rect x="36" y="34" width="8" height="10" fill="#fde047"/>
            <path d="M40 34 C33 24 23 28 29 34 Z" fill="#fbbf24"/>
            <path d="M40 34 C47 24 57 28 51 34 Z" fill="#fbbf24"/>
        </g>
    </g>
</svg>
@elseif($svgTheme === 'easter')
<svg class="lfevt-svg lfevt-svg-easter" viewBox="0 0 80 80" width="{{ $svgSize }}" height="{{ $svgSize }}" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <g class="lfevt-tree-group">
        <ellipse cx="28" cy="40" rx="13" ry="18" fill="#f472b6" stroke="#ffffff" stroke-width="1.2"/>
        <path d="M16 40 Q28 32 40 40" stroke="#fef08a" stroke-width="3" fill="none"/>
        <path d="M17 48 Q28 42 39 48" stroke="#c084fc" stroke-width="2.5" fill="none"/>
    </g>
    <g class="lfevt-box-group">
        <ellipse cx="52" cy="44" rx="12" ry="16" fill="#a855f7" stroke="#fde047" stroke-width="1.2"/>
        <circle cx="48" cy="39" r="2.2" fill="#fde047"/>
        <circle cx="56" cy="46" r="2.4" fill="#f9a8d4"/>
        <path d="M14 52 H66 L61 69 H19 Z" fill="#d97706" stroke="#92400e" stroke-width="1.2"/>
        <path d="M14 52 C14 26 66 26 66 52" stroke="#f59e0b" stroke-width="3" fill="none" opacity="0.8"/>
    </g>
</svg>
@elseif($svgTheme === 'independence')
<svg class="lfevt-svg lfevt-svg-independence" viewBox="0 0 80 80" width="{{ $svgSize }}" height="{{ $svgSize }}" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <g class="lfevt-star-glow">
        <polygon points="40,10 44.5,22 57,22.5 47,30 50.5,42 40,34.8 29.5,42 33,30 23,22.5 35.5,22" fill="#0f172a" stroke="#facc15" stroke-width="1.6"/>
    </g>
    <g class="lfevt-box-group">
        <rect x="20" y="45" width="40" height="24" rx="3.5" fill="#15803d" stroke="#facc15" stroke-width="1.2"/>
        <rect x="36" y="45" width="8" height="24" fill="#dc2626"/>
        <g class="lfevt-lid-group">
            <rect x="17" y="38" width="46" height="9" rx="2.5" fill="#dc2626" stroke="#facc15" stroke-width="1"/>
            <rect x="36" y="38" width="8" height="9" fill="#facc15"/>
        </g>
    </g>
</svg>
@else
<svg class="lfevt-svg lfevt-svg-general" viewBox="0 0 80 80" width="{{ $svgSize }}" height="{{ $svgSize }}" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <g class="lfevt-sparkles">
        <path class="lfevt-sparkle lfevt-sp-1" d="M40 12 L42.5 18 L48.5 20.5 L42.5 23 L40 29 L37.5 23 L31.5 20.5 L37.5 18 Z" fill="#fef08a"/>
        <circle class="lfevt-sparkle lfevt-sp-2" cx="22" cy="24" r="2.2" fill="#7dd3fc"/>
        <circle class="lfevt-sparkle lfevt-sp-3" cx="59" cy="24" r="2.2" fill="#ffffff"/>
    </g>
    <g class="lfevt-box-group">
        <rect x="20" y="40" width="40" height="28" rx="4" fill="#0284c7" stroke="#bae6fd" stroke-width="1.2"/>
        <rect x="36" y="40" width="8" height="28" fill="#fef08a"/>
        <g class="lfevt-lid-group">
            <rect x="16" y="32" width="48" height="10" rx="3" fill="#0d9488" stroke="#bae6fd" stroke-width="1.1"/>
            <rect x="36" y="32" width="8" height="10" fill="#fef08a"/>
            <path d="M40 32 C33 22 23 26 29 32 Z" fill="#fef08a"/>
            <path d="M40 32 C47 22 57 26 51 32 Z" fill="#fef08a"/>
        </g>
    </g>
</svg>
@endif
