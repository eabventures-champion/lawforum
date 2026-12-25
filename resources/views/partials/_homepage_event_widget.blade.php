@php
    $activeHomepageEvent = null;
    if (!request()->attributes->get('_homepage_event_widget_rendered')) {
        try {
            $activeHomepageEvent = \App\HomepageEvent::activeForHomepage();
        } catch (\Throwable $e) {
            $activeHomepageEvent = null;
        }
    }

    if ($activeHomepageEvent) {
        request()->attributes->set('_homepage_event_widget_rendered', true);
        $evtTheme = $activeHomepageEvent->themeConfig();
        $evtHasPdf = $activeHomepageEvent->hasPdfFile();
        $evtIsSuperAdmin = auth()->check() && auth()->user()->isSuperAdmin();
    }
@endphp

@if($activeHomepageEvent)
<style id="lf-homepage-event-styles">
    .lfevt-root {
        position: fixed;
        left: 20px;
        bottom: 86px;
        z-index: 100049;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        display: flex;
        align-items: center;
        gap: 12px;
        pointer-events: none;
    }

    .lfevt-root * {
        box-sizing: border-box;
    }

    .lfevt-launcher-btn {
        pointer-events: auto;
        position: relative;
        width: 66px;
        height: 66px;
        border-radius: 50%;
        border: 2px solid {{ $evtTheme['border'] }};
        background: {{ $evtTheme['gradient'] }};
        box-shadow: 0 14px 32px rgba(0, 0, 0, 0.36), 0 0 22px {{ $evtTheme['halo'] }};
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.25s ease;
    }

    .lfevt-launcher-btn::before {
        content: '';
        position: absolute;
        inset: -6px;
        border-radius: 50%;
        border: 2px solid {{ $evtTheme['halo'] }};
        animation: lfevtHaloPulse 2.3s ease-out infinite;
        pointer-events: none;
    }

    .lfevt-launcher-btn:hover {
        transform: translateY(-4px) scale(1.07);
        box-shadow: 0 18px 38px rgba(0, 0, 0, 0.45), 0 0 28px {{ $evtTheme['halo'] }};
    }

    .lfevt-launcher-btn:active {
        transform: scale(0.95);
    }

    .lfevt-badge {
        position: absolute;
        bottom: -8px;
        left: 50%;
        transform: translateX(-50%);
        background: #0f172a;
        color: {{ $evtTheme['accent_soft'] }};
        border: 1px solid {{ $evtTheme['border'] }};
        font-size: 9px;
        font-weight: 800;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        padding: 2px 7px;
        border-radius: 999px;
        white-space: nowrap;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.4);
    }

    .lfevt-dot {
        position: absolute;
        top: 1px;
        right: 1px;
        width: 14px;
        height: 14px;
        border-radius: 50%;
        background: {{ $evtTheme['accent'] }};
        border: 2px solid #ffffff;
        box-shadow: 0 0 10px {{ $evtTheme['accent'] }};
        animation: lfevtTwinkle 1.6s ease-in-out infinite;
    }

    .lfevt-teaser {
        pointer-events: auto;
        background: #0f172a;
        color: #f8fafc;
        border: 1px solid {{ $evtTheme['border'] }};
        border-radius: 14px;
        padding: 10px 32px 10px 14px;
        max-width: 245px;
        box-shadow: 0 14px 32px rgba(15, 23, 42, 0.35);
        font-size: 12.5px;
        line-height: 1.4;
        cursor: pointer;
        position: relative;
        opacity: 0;
        transform: translateY(8px) scale(0.96);
        visibility: hidden;
        transition: opacity 0.3s ease, transform 0.3s ease, visibility 0.3s ease;
    }

    .lfevt-teaser.is-visible {
        opacity: 1;
        transform: translateY(0) scale(1);
        visibility: visible;
    }

    .lfevt-teaser::before {
        content: '';
        position: absolute;
        left: -7px;
        top: 50%;
        width: 12px;
        height: 12px;
        background: #0f172a;
        border-left: 1px solid {{ $evtTheme['border'] }};
        border-bottom: 1px solid {{ $evtTheme['border'] }};
        transform: translateY(-50%) rotate(45deg);
    }

    .lfevt-teaser-title {
        display: block;
        font-weight: 800;
        color: {{ $evtTheme['accent_soft'] }};
        font-size: 12px;
        margin-bottom: 2px;
    }

    .lfevt-teaser-cta {
        display: inline-block;
        margin-top: 3px;
        font-size: 11px;
        font-weight: 700;
        color: {{ $evtTheme['accent'] }};
    }

    .lfevt-teaser-close {
        position: absolute;
        top: 6px;
        right: 7px;
        width: 20px;
        height: 20px;
        border: none;
        background: rgba(255, 255, 255, 0.08);
        color: #cbd5e1;
        border-radius: 50%;
        font-size: 12px;
        line-height: 1;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .lfevt-teaser-close:hover {
        background: rgba(255, 255, 255, 0.2);
        color: #fff;
    }

    /* Animated SVG Keyframes (Shared by widget, modal, and admin live preview) */
    .lfevt-svg {
        display: block;
        overflow: visible;
        pointer-events: none;
        filter: drop-shadow(0 3px 5px rgba(0, 0, 0, 0.35));
    }

    .lfevt-box-group {
        transform-box: fill-box;
        transform-origin: 50% 100%;
        animation: lfevtBoxHop 2.8s ease-in-out infinite;
    }

    .lfevt-lid-group {
        transform-box: fill-box;
        transform-origin: 20% 100%;
        animation: lfevtLidBounce 2.8s ease-in-out infinite;
    }

    .lfevt-tree-group {
        transform-box: fill-box;
        transform-origin: 50% 95%;
        animation: lfevtTreeSway 3.6s ease-in-out infinite;
    }

    .lfevt-bell-left {
        transform-box: fill-box;
        transform-origin: 50% 8%;
        animation: lfevtBellSwingL 1.8s ease-in-out infinite;
    }

    .lfevt-bell-right {
        transform-box: fill-box;
        transform-origin: 50% 8%;
        animation: lfevtBellSwingR 1.8s ease-in-out infinite;
    }

    .lfevt-star-glow {
        transform-box: fill-box;
        transform-origin: 50% 50%;
        animation: lfevtStarPulse 2s ease-in-out infinite;
    }

    .lfevt-orn-1 { animation: lfevtTwinkle 1.4s ease-in-out infinite; }
    .lfevt-orn-2 { animation: lfevtTwinkle 1.9s ease-in-out 0.4s infinite; }
    .lfevt-orn-3 { animation: lfevtTwinkle 1.6s ease-in-out 0.8s infinite; }

    .lfevt-sp-1 { transform-box: fill-box; transform-origin: center; animation: lfevtSparkleFloat 2.4s ease-in-out infinite; }
    .lfevt-sp-2 { transform-box: fill-box; transform-origin: center; animation: lfevtSparkleFloat 2.4s ease-in-out 0.7s infinite; }
    .lfevt-sp-3 { transform-box: fill-box; transform-origin: center; animation: lfevtSparkleFloat 2.4s ease-in-out 1.3s infinite; }

    @keyframes lfevtHaloPulse {
        0% { transform: scale(0.96); opacity: 0.85; }
        70% { transform: scale(1.3); opacity: 0; }
        100% { transform: scale(1.3); opacity: 0; }
    }

    @keyframes lfevtBoxHop {
        0%, 60%, 100% { transform: translateY(0) scale(1); }
        70% { transform: translateY(-2.5px) scale(1.03, 0.98); }
        80% { transform: translateY(0) scale(0.99, 1.01); }
    }

    @keyframes lfevtLidBounce {
        0%, 55%, 100% { transform: translateY(0) rotate(0deg); }
        68% { transform: translateY(-6px) rotate(-14deg); }
        80% { transform: translateY(-2px) rotate(6deg); }
        90% { transform: translateY(0) rotate(0deg); }
    }

    @keyframes lfevtTreeSway {
        0%, 100% { transform: rotate(-2.5deg); }
        50% { transform: rotate(2.5deg); }
    }

    @keyframes lfevtBellSwingL {
        0%, 100% { transform: rotate(-12deg); }
        50% { transform: rotate(10deg); }
    }

    @keyframes lfevtBellSwingR {
        0%, 100% { transform: rotate(12deg); }
        50% { transform: rotate(-10deg); }
    }

    @keyframes lfevtStarPulse {
        0%, 100% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.22); opacity: 0.85; }
    }

    @keyframes lfevtTwinkle {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.35; }
    }

    @keyframes lfevtSparkleFloat {
        0% { transform: translateY(4px) scale(0.5); opacity: 0; }
        45% { transform: translateY(-4px) scale(1.1); opacity: 1; }
        100% { transform: translateY(-10px) scale(0.6); opacity: 0; }
    }

    /* Unwrap Modal */
    .lfevt-modal-backdrop {
        position: fixed;
        inset: 0;
        z-index: 100080;
        background: rgba(2, 6, 23, 0.72);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
        opacity: 0;
        transition: opacity 0.22s ease;
    }

    .lfevt-modal-backdrop.is-open {
        display: flex;
        opacity: 1;
    }

    .lfevt-modal-card {
        width: min(460px, 100%);
        border-radius: 22px;
        overflow: hidden;
        background: #0f172a;
        border: 1px solid {{ $evtTheme['border'] }};
        box-shadow: 0 28px 65px rgba(0, 0, 0, 0.55);
        color: #f8fafc;
        animation: lfevtModalPop 0.26s cubic-bezier(0.22, 1, 0.36, 1);
    }

    @keyframes lfevtModalPop {
        from { transform: translateY(14px) scale(0.95); opacity: 0; }
        to { transform: translateY(0) scale(1); opacity: 1; }
    }

    .lfevt-modal-hero {
        position: relative;
        background: {{ $evtTheme['hero_gradient'] }};
        padding: 26px 24px 20px;
        text-align: center;
        overflow: hidden;
    }

    .lfevt-snow {
        position: absolute;
        inset: 0;
        pointer-events: none;
        overflow: hidden;
    }

    .lfevt-flake {
        position: absolute;
        top: -12px;
        color: rgba(255, 255, 255, 0.65);
        font-size: 12px;
        animation: lfevtSnowFall linear infinite;
    }

    @keyframes lfevtSnowFall {
        from { transform: translateY(-10px) rotate(0deg); }
        to { transform: translateY(230px) rotate(180deg); }
    }

    .lfevt-modal-close {
        position: absolute;
        top: 12px;
        right: 12px;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        border: 1px solid rgba(255, 255, 255, 0.22);
        background: rgba(15, 23, 42, 0.45);
        color: #f8fafc;
        font-size: 18px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        z-index: 2;
    }

    .lfevt-modal-close:hover {
        background: rgba(15, 23, 42, 0.78);
    }

    .lfevt-modal-svg-wrap {
        width: 96px;
        height: 96px;
        margin: 0 auto 10px;
        border-radius: 24px;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.25);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        z-index: 1;
    }

    .lfevt-modal-kicker {
        display: inline-block;
        padding: 3px 11px;
        border-radius: 999px;
        background: rgba(0, 0, 0, 0.3);
        border: 1px solid rgba(255, 255, 255, 0.2);
        font-size: 10.5px;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: {{ $evtTheme['accent_soft'] }};
        margin-bottom: 8px;
        position: relative;
        z-index: 1;
    }

    .lfevt-modal-title {
        margin: 0;
        font-size: 21px;
        font-weight: 800;
        color: #ffffff;
        position: relative;
        z-index: 1;
    }

    .lfevt-modal-body {
        padding: 20px 24px 24px;
    }

    .lfevt-modal-desc {
        margin: 0 0 16px;
        font-size: 13.5px;
        line-height: 1.6;
        color: #cbd5e1;
        text-align: center;
    }

    .lfevt-pdf-card {
        display: flex;
        align-items: center;
        gap: 12px;
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        padding: 12px 14px;
        margin-bottom: 16px;
    }

    .lfevt-pdf-icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        background: rgba(239, 68, 68, 0.16);
        border: 1px solid rgba(239, 68, 68, 0.32);
        color: #f87171;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        flex-shrink: 0;
    }

    .lfevt-download-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        width: 100%;
        padding: 13px 18px;
        border-radius: 12px;
        background: {{ $evtTheme['cta_gradient'] }};
        color: #ffffff;
        text-decoration: none;
        font-size: 14.5px;
        font-weight: 800;
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.32);
        transition: transform 0.18s ease, filter 0.18s ease;
    }

    .lfevt-download-btn:hover {
        transform: translateY(-2px);
        filter: brightness(1.08);
        color: #ffffff;
    }

    @media (max-width: 760px) {
        .lfevt-teaser {
            display: none !important;
        }
    }

    @media (max-width: 640px) {
        .lfevt-root {
            left: 14px;
            bottom: 78px;
        }

        .lfevt-launcher-btn {
            width: 58px;
            height: 58px;
        }

        .lfevt-launcher-btn .lfevt-svg {
            width: 42px;
            height: 42px;
        }
    }

    @media (max-height: 700px) {
        .lfevt-root {
            bottom: 66px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .lfevt-launcher-btn::before,
        .lfevt-dot,
        .lfevt-box-group,
        .lfevt-lid-group,
        .lfevt-tree-group,
        .lfevt-bell-left,
        .lfevt-bell-right,
        .lfevt-star-glow,
        .lfevt-orn-1,
        .lfevt-orn-2,
        .lfevt-orn-3,
        .lfevt-sparkle,
        .lfevt-flake {
            animation: none !important;
        }
    }
</style>

<div class="lfevt-root" id="lfHomepageEventRoot" aria-live="polite">
    <button
        type="button"
        class="lfevt-launcher-btn"
        id="lfEventLauncherBtn"
        aria-haspopup="dialog"
        aria-controls="lfEventModal"
        aria-label="{{ $activeHomepageEvent->title }} — Click to open free gift package"
        title="{{ $activeHomepageEvent->title }}"
    >
        @include('partials._homepage_event_svg', ['theme' => $activeHomepageEvent->theme, 'size' => 48, 'uid' => 'evt_fab'])
        <span class="lfevt-dot" aria-hidden="true"></span>
        <span class="lfevt-badge">{{ $activeHomepageEvent->badge_label ?: 'FREE GIFT' }}</span>
    </button>

    <div class="lfevt-teaser" id="lfEventTeaser" role="button" tabindex="0" aria-label="Open {{ $activeHomepageEvent->title }}">
        <button type="button" class="lfevt-teaser-close" id="lfEventTeaserClose" aria-label="Dismiss event notification">&times;</button>
        <span class="lfevt-teaser-title">{{ $activeHomepageEvent->teaser_title ?: $evtTheme['default_teaser_title'] }}</span>
        <div>{{ $activeHomepageEvent->teaser_text ?: $evtTheme['default_teaser_text'] }}</div>
        <span class="lfevt-teaser-cta">Click to unwrap &rarr;</span>
    </div>
</div>

<!-- Festive Unwrap & Free PDF Download Modal -->
<div class="lfevt-modal-backdrop" id="lfEventModal" role="dialog" aria-modal="true" aria-labelledby="lfEventModalTitle" aria-hidden="true">
    <div class="lfevt-modal-card">
        <div class="lfevt-modal-hero">
            @if($activeHomepageEvent->theme === 'christmas')
                <div class="lfevt-snow" aria-hidden="true">
                    <span class="lfevt-flake" style="left:8%; animation-duration:6s; animation-delay:0s;">❄</span>
                    <span class="lfevt-flake" style="left:22%; animation-duration:7.5s; animation-delay:1.2s; font-size:10px;">✦</span>
                    <span class="lfevt-flake" style="left:41%; animation-duration:6.8s; animation-delay:0.5s;">❄</span>
                    <span class="lfevt-flake" style="left:65%; animation-duration:7.2s; animation-delay:1.8s; font-size:10px;">✦</span>
                    <span class="lfevt-flake" style="left:82%; animation-duration:5.8s; animation-delay:0.9s;">❄</span>
                    <span class="lfevt-flake" style="left:92%; animation-duration:8s; animation-delay:2.1s; font-size:9px;">❄</span>
                </div>
            @endif
            <button type="button" class="lfevt-modal-close" id="lfEventModalClose" aria-label="Close event modal">&times;</button>
            <div class="lfevt-modal-svg-wrap">
                @include('partials._homepage_event_svg', ['theme' => $activeHomepageEvent->theme, 'size' => 76, 'uid' => 'evt_mod'])
            </div>
            <div class="lfevt-modal-kicker">{{ $evtTheme['kicker'] }}</div>
            <h2 class="lfevt-modal-title" id="lfEventModalTitle">{{ $activeHomepageEvent->title }}</h2>
        </div>

        <div class="lfevt-modal-body">
            <p class="lfevt-modal-desc">
                {{ $activeHomepageEvent->description ?: $evtTheme['default_description'] }}
            </p>

            @if($evtHasPdf)
                <div class="lfevt-pdf-card">
                    <div class="lfevt-pdf-icon">
                        <i class="fa-solid fa-file-pdf" aria-hidden="true"></i>
                    </div>
                    <div style="flex: 1; min-width: 0;">
                        <div style="font-size: 13px; font-weight: 700; color: #f8fafc; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            {{ $activeHomepageEvent->file_name ?: $activeHomepageEvent->downloadFilename() }}
                        </div>
                        <div style="font-size: 11.5px; color: #94a3b8; margin-top: 2px;">
                            PDF Document
                            @if($activeHomepageEvent->formattedFileSize())
                                &middot; {{ $activeHomepageEvent->formattedFileSize() }}
                            @endif
                            &middot; <span style="color: #34d399; font-weight: 600;">100% Free</span>
                        </div>
                    </div>
                </div>

                <a href="{{ route('homepage-events.download', $activeHomepageEvent->slug) }}" class="lfevt-download-btn">
                    <i class="fa-solid fa-download" aria-hidden="true"></i>
                    <span>{{ $activeHomepageEvent->cta_label ?: $evtTheme['default_cta'] }}</span>
                </a>
                <div style="text-align: center; font-size: 11.5px; color: #94a3b8; margin-top: 10px;">
                    No sign-in required &middot; Instant download
                    @if($activeHomepageEvent->ends_at)
                        &middot; Available free through {{ $activeHomepageEvent->ends_at->format('M j, Y') }}
                    @endif
                </div>
            @else
                <div style="background: rgba(245, 158, 11, 0.1); border: 1px dashed rgba(245, 158, 11, 0.35); border-radius: 12px; padding: 14px 16px; text-align: center; color: #fde68a; font-size: 13px;">
                    <i class="fa-solid fa-gift" style="margin-right: 5px;"></i>
                    Our {{ strtolower($evtTheme['name']) }} gift package is being wrapped right now — check back shortly!
                    @if($evtIsSuperAdmin)
                        <div style="margin-top: 10px;">
                            <a href="{{ route('admin.homepage-events.index') }}" style="display: inline-flex; align-items: center; gap: 6px; padding: 7px 13px; border-radius: 8px; background: #f59e0b; color: #0f172a; font-weight: 700; font-size: 12px; text-decoration: none;">
                                <i class="fa-solid fa-upload"></i> Upload PDF in Super Admin
                            </a>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>

<script>
    (function () {
        var dismissKey = 'lf_event_teaser_dismissed_' + @json($activeHomepageEvent->slug);
        var launcher = document.getElementById('lfEventLauncherBtn');
        var teaser = document.getElementById('lfEventTeaser');
        var teaserClose = document.getElementById('lfEventTeaserClose');
        var modal = document.getElementById('lfEventModal');
        var modalClose = document.getElementById('lfEventModalClose');

        if (!launcher || !modal) return;

        function openModal() {
            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');
            if (teaser) teaser.classList.remove('is-visible');
        }

        function closeModal() {
            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');
        }

        launcher.addEventListener('click', openModal);

        if (teaser) {
            teaser.addEventListener('click', function (e) {
                if (e.target === teaserClose || (teaserClose && teaserClose.contains(e.target))) return;
                openModal();
            });
            teaser.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    openModal();
                }
            });
        }

        if (teaserClose) {
            teaserClose.addEventListener('click', function (e) {
                e.stopPropagation();
                teaser.classList.remove('is-visible');
                try { sessionStorage.setItem(dismissKey, '1'); } catch (err) {}
            });
        }

        if (modalClose) modalClose.addEventListener('click', closeModal);
        modal.addEventListener('click', function (e) {
            if (e.target === modal) closeModal();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && modal.classList.contains('is-open')) {
                closeModal();
            }
        });

        var isDismissed = false;
        try { isDismissed = sessionStorage.getItem(dismissKey) === '1'; } catch (err) {}
        if (teaser && !isDismissed) {
            window.setTimeout(function () {
                if (!modal.classList.contains('is-open')) {
                    teaser.classList.add('is-visible');
                }
            }, 900);
        }
    })();
</script>
@endif
