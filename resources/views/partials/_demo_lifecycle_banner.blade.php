@php
    $dlUser = auth()->user();
    $dlStatus = isset($demoLifecycleStatus)
        ? $demoLifecycleStatus
        : ($dlUser ? \App\Services\DemoLifecycleService::evaluateUser($dlUser->getEffectivePlanOwner()) : ['phase' => 'none']);
    $dlPhase = $dlStatus['phase'] ?? 'none';
    $dlDaysLeft = (int) ($dlStatus['days_left'] ?? 0);
    $dlExtDays = (int) ($dlStatus['extension_days'] ?? 15);
    $dlEndDate = $dlStatus['end_date'] ?? null;
    $dlUserId = $dlUser ? (int) $dlUser->id : 0;
    $dlEndDateKey = $dlEndDate ? $dlEndDate->format('Y-m-d') : 'none';
    $dlDismissKey = "lf_dl_banner_dismissed:{$dlUserId}:{$dlPhase}:{$dlDaysLeft}:{$dlEndDateKey}";
@endphp

@if(in_array($dlPhase, ['demo_expiring_soon', 'extension_active', 'extension_expiring_soon', 'extension_expired'], true))
    @php
        $bannerBg = '#f0fdfa';
        $bannerBorder = '#99f6e4';
        $bannerAccent = '#0f766e';
        $bannerTitle = '';
        $bannerText = '';
        $bannerBtn = 'View Premium Plan';

        if ($dlPhase === 'demo_expiring_soon') {
            $bannerBg = '#fffbeb';
            $bannerBorder = '#fde68a';
            $bannerAccent = '#b45309';
            $bannerTitle = "Demo Duration Expiring in {$dlDaysLeft} " . ($dlDaysLeft === 1 ? 'Day' : 'Days');
            $bannerText = "Your Demo Duration ends on " . ($dlEndDate ? $dlEndDate->format('M d, Y') : 'soon') . ". Your {$dlExtDays}-day Extension Duration will activate automatically upon expiry, or you can subscribe to the Premium Plan anytime.";
        } elseif ($dlPhase === 'extension_active') {
            $bannerBg = '#eff6ff';
            $bannerBorder = '#bfdbfe';
            $bannerAccent = '#1d4ed8';
            $bannerTitle = "Extension Duration Active ({$dlDaysLeft} " . ($dlDaysLeft === 1 ? 'Day' : 'Days') . ' Remaining)';
            $bannerText = "Your Demo Duration has ended and your {$dlExtDays}-day Extension Duration is active until " . ($dlEndDate ? $dlEndDate->format('M d, Y') : 'soon') . '.';
            $bannerBtn = 'Explore Premium Plan';
        } elseif ($dlPhase === 'extension_expiring_soon') {
            $bannerBg = '#fef2f2';
            $bannerBorder = '#fecaca';
            $bannerAccent = '#b91c1c';
            $bannerTitle = "Extension Duration Expiring in {$dlDaysLeft} " . ($dlDaysLeft === 1 ? 'Day' : 'Days');
            $bannerText = "Your Extension Duration ends on " . ($dlEndDate ? $dlEndDate->format('M d, Y') : 'soon') . '. Your account will not be suspended — subscribe to the Premium Plan to keep uninterrupted access & team collaboration.';
            $bannerBtn = 'Subscribe to Premium';
        } elseif ($dlPhase === 'extension_expired') {
            $bannerBg = '#f5f3ff';
            $bannerBorder = '#ddd6fe';
            $bannerAccent = '#6d28d9';
            $bannerTitle = 'Demo Extension Ended — Subscribe to Premium Plan';
            $bannerText = 'Your Extension Duration has ended. Your account remains active and is NOT suspended — the next step is to subscribe to the Premium Plan to continue full research & team collaboration.';
            $bannerBtn = 'Subscribe to Premium Plan';
        }
    @endphp

    @once
        <style id="lf-demo-lifecycle-banner-styles">
            .lf-dl-banner {
                position: relative;
                background: var(--dl-bg, #f0fdfa);
                border: 1px solid var(--dl-border, #99f6e4);
                border-left: 4px solid var(--dl-accent, #0f766e);
                border-radius: 14px;
                padding: 14px 48px 14px 18px;
                margin-bottom: 18px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                flex-wrap: wrap;
                gap: 16px;
                box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05);
            }

            .lf-dl-banner.is-dismissing {
                opacity: 0;
                transform: translateY(-4px);
                transition: opacity 0.18s ease, transform 0.18s ease;
                pointer-events: none;
            }

            .lf-dl-banner.is-dismissed {
                display: none !important;
            }

            .lf-dl-close {
                position: absolute;
                top: 10px;
                right: 10px;
                width: 28px;
                height: 28px;
                padding: 0;
                border: none;
                border-radius: 8px;
                background: transparent;
                color: #64748b;
                cursor: pointer;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 14px;
                line-height: 1;
                transition: background 0.15s ease, color 0.15s ease;
            }

            .lf-dl-close:hover {
                background: rgba(15, 23, 42, 0.08);
                color: #0f172a;
            }

            .lf-dl-close:focus-visible {
                outline: 2px solid var(--dl-accent, #0f766e);
                outline-offset: 2px;
            }

            .lf-dl-content {
                display: grid;
                grid-template-columns: 38px minmax(0, 1fr);
                column-gap: 12px;
                row-gap: 2px;
                align-items: start;
                flex: 1 1 320px;
                min-width: 0;
            }

            .lf-dl-icon {
                grid-column: 1;
                grid-row: 1 / span 2;
                width: 38px;
                height: 38px;
                border-radius: 10px;
                background: #ffffff;
                border: 1px solid var(--dl-border, #99f6e4);
                color: var(--dl-accent, #0f766e);
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 16px;
                flex-shrink: 0;
            }

            .lf-dl-title {
                grid-column: 2;
                grid-row: 1;
                font-size: 14px;
                font-weight: 800;
                color: #0f172a;
                line-height: 1.3;
            }

            .lf-dl-text {
                grid-column: 2;
                grid-row: 2;
                font-size: 13px;
                color: #334155;
                line-height: 1.5;
            }

            .lf-dl-cta {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 7px;
                padding: 10px 18px;
                border-radius: 10px;
                background: var(--dl-accent, #0f766e);
                color: #ffffff !important;
                font-size: 13px;
                font-weight: 700;
                text-decoration: none !important;
                white-space: nowrap;
                box-shadow: 0 4px 12px rgba(15, 23, 42, 0.12);
                transition: transform 0.15s ease, filter 0.15s ease;
            }

            .lf-dl-cta:hover {
                filter: brightness(1.06);
                transform: translateY(-1px);
            }

            .lf-dl-cta i {
                font-size: 11px;
            }

            html[data-theme="dark"] .lf-dl-banner {
                background: #131926;
                border-color: rgba(148, 163, 184, 0.24);
                border-left-color: var(--dl-accent, #14b8a6);
                box-shadow: 0 8px 24px rgba(0, 0, 0, 0.35);
            }

            html[data-theme="dark"] .lf-dl-icon {
                background: rgba(255, 255, 255, 0.06);
                border-color: rgba(148, 163, 184, 0.22);
            }

            html[data-theme="dark"] .lf-dl-title {
                color: #f8fafc;
            }

            html[data-theme="dark"] .lf-dl-text {
                color: #cbd5e1;
            }

            html[data-theme="dark"] .lf-dl-close {
                color: #94a3b8;
            }

            html[data-theme="dark"] .lf-dl-close:hover {
                background: rgba(255, 255, 255, 0.1);
                color: #f8fafc;
            }

            @media (max-width: 767px) {
                .lf-dl-banner {
                    flex-direction: column;
                    align-items: stretch;
                    gap: 9px;
                    padding: 11px 13px;
                    margin-bottom: 12px;
                    border-radius: 13px;
                }

                .lf-dl-content {
                    grid-template-columns: 30px minmax(0, 1fr);
                    column-gap: 9px;
                    row-gap: 6px;
                    align-items: center;
                    flex: none;
                }

                .lf-dl-icon {
                    grid-row: 1;
                    width: 30px;
                    height: 30px;
                    border-radius: 8px;
                    font-size: 13px;
                }

                .lf-dl-title {
                    font-size: 13px;
                    line-height: 1.25;
                    padding-right: 28px;
                }

                .lf-dl-close {
                    top: 8px;
                    right: 8px;
                    width: 26px;
                    height: 26px;
                    font-size: 13px;
                }

                .lf-dl-text {
                    grid-column: 1 / -1;
                    grid-row: 2;
                    font-size: 12px;
                    line-height: 1.42;
                }

                .lf-dl-cta {
                    width: 100%;
                    padding: 9px 14px;
                    font-size: 12.5px;
                }
            }
        </style>
    @endonce

    <div class="lf-dl-banner" data-dl-dismiss-key="{{ $dlDismissKey }}" style="--dl-bg: {{ $bannerBg }}; --dl-border: {{ $bannerBorder }}; --dl-accent: {{ $bannerAccent }};">
        <button type="button" class="lf-dl-close" aria-label="Dismiss notice" title="Dismiss">
            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        </button>
        <div class="lf-dl-content">
            <div class="lf-dl-icon">
                <i class="fa-solid {{ $dlPhase === 'extension_expired' ? 'fa-crown' : 'fa-clock-rotate-left' }}"></i>
            </div>
            <div class="lf-dl-title">{{ $bannerTitle }}</div>
            <div class="lf-dl-text">{{ $bannerText }}</div>
        </div>
        <a href="{{ route('subscription.index', ['plan' => 'premium']) }}" class="lf-dl-cta">
            <span>{{ $bannerBtn }}</span>
            <i class="fa-solid fa-arrow-right"></i>
        </a>
    </div>
    <script>
        (function () {
            var scriptEl = document.currentScript;
            var banner = scriptEl ? scriptEl.previousElementSibling : null;
            if (!banner || !banner.classList || !banner.classList.contains('lf-dl-banner')) {
                return;
            }

            var dismissKey = banner.getAttribute('data-dl-dismiss-key');
            try {
                if (dismissKey && window.localStorage.getItem(dismissKey) === '1') {
                    banner.classList.add('is-dismissed');
                    banner.remove();
                    return;
                }
            } catch (e) {}

            var closeBtn = banner.querySelector('.lf-dl-close');
            if (!closeBtn) {
                return;
            }

            closeBtn.addEventListener('click', function () {
                try {
                    if (dismissKey) {
                        window.localStorage.setItem(dismissKey, '1');
                    }
                } catch (e) {}

                banner.classList.add('is-dismissing');
                window.setTimeout(function () {
                    banner.remove();
                }, 180);
            });
        })();
    </script>
@endif
