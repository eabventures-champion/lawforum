@php
    $lfIsSignedIn = false;
    try {
        $lfIsSignedIn = auth()->check();
    } catch (\Throwable $e) {
        $lfIsSignedIn = false;
    }
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — Page Not Found | Legals Forum</title>

    <!-- Favicons -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('logo/favicon/apple-touch-icon.png') }}?v=gavel">
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo/favicon/favicon.svg') }}?v=gavel">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('logo/favicon/favicon-32x32.png') }}?v=gavel">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('logo/favicon/favicon-16x16.png') }}?v=gavel">

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --bg-canvas: #060b16;
            --card-surface: rgba(13, 20, 38, 0.82);
            --card-border: rgba(255, 255, 255, 0.09);
            --brand-teal: #0f766e;
            --brand-emerald: #10b981;
            --brand-emerald-soft: #34d399;
            --brand-amber: #f59e0b;
            --text-primary: #f8fafc;
            --text-secondary: #94a3b8;
            --text-muted: #64748b;
        }

        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            background-color: var(--bg-canvas);
            background-image:
                linear-gradient(rgba(148, 163, 184, 0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(148, 163, 184, 0.04) 1px, transparent 1px),
                radial-gradient(circle at 18% 20%, rgba(16, 185, 129, 0.14) 0%, transparent 45%),
                radial-gradient(circle at 82% 80%, rgba(245, 158, 11, 0.09) 0%, transparent 48%);
            background-size: 40px 40px, 40px 40px, 100% 100%, 100% 100%;
            color: var(--text-primary);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 28px 18px;
            position: relative;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        .lf-404-ambient-left,
        .lf-404-ambient-right {
            position: fixed;
            border-radius: 50%;
            filter: blur(80px);
            pointer-events: none;
            z-index: 0;
        }

        .lf-404-ambient-left {
            top: -120px;
            left: -120px;
            width: 380px;
            height: 380px;
            background: rgba(16, 185, 129, 0.16);
        }

        .lf-404-ambient-right {
            bottom: -120px;
            right: -120px;
            width: 360px;
            height: 360px;
            background: rgba(245, 158, 11, 0.11);
        }

        .lf-404-shell {
            width: 100%;
            max-width: 580px;
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 18px;
        }

        .lf-404-brand {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            text-decoration: none;
            color: #ffffff;
            padding: 7px 14px 7px 8px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
            transition: background-color 0.2s ease, border-color 0.2s ease, transform 0.2s ease;
        }

        .lf-404-brand:hover {
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(16, 185, 129, 0.35);
            transform: translateY(-1px);
        }

        .lf-404-brand-badge {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: linear-gradient(135deg, #0f766e 0%, #10b981 100%);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.28);
        }

        .lf-404-brand-name {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            font-size: 16.5px;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: #ffffff;
        }

        .lf-404-card {
            width: 100%;
            background: var(--card-surface);
            border: 1px solid var(--card-border);
            border-radius: 24px;
            padding: 38px 34px 30px;
            text-align: center;
            box-shadow: 0 28px 65px rgba(0, 0, 0, 0.55), 0 0 0 1px rgba(255, 255, 255, 0.03) inset;
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            animation: lf404FadeUp 0.32s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes lf404FadeUp {
            from {
                opacity: 0;
                transform: translateY(14px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .lf-404-emblem-row {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
            margin-bottom: 14px;
        }

        .lf-404-icon-box {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            background: linear-gradient(135deg, rgba(15, 118, 110, 0.24) 0%, rgba(16, 185, 129, 0.14) 100%);
            border: 1px solid rgba(52, 211, 153, 0.32);
            color: var(--brand-emerald-soft);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            box-shadow: 0 10px 26px rgba(16, 185, 129, 0.18);
        }

        .lf-404-code {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            font-size: 64px;
            font-weight: 800;
            line-height: 1;
            letter-spacing: -0.04em;
            background: linear-gradient(135deg, #ffffff 10%, #34d399 58%, #fbbf24 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .lf-404-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 5px 13px;
            border-radius: 999px;
            background: rgba(16, 185, 129, 0.12);
            border: 1px solid rgba(52, 211, 153, 0.28);
            color: #6ee7b7;
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            margin-bottom: 14px;
        }

        .lf-404-pill-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--brand-amber);
        }

        .lf-404-title {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            font-size: 27px;
            font-weight: 800;
            color: #ffffff;
            line-height: 1.25;
            letter-spacing: -0.02em;
            margin-bottom: 10px;
        }

        .lf-404-desc {
            font-size: 14.5px;
            line-height: 1.65;
            color: var(--text-secondary);
            max-width: 460px;
            margin: 0 auto 26px;
        }

        .lf-404-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 26px;
        }

        .lf-404-btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            width: 100%;
            padding: 13px 22px;
            border-radius: 12px;
            background: linear-gradient(135deg, #0f766e 0%, #10b981 100%);
            color: #ffffff;
            font-size: 14.5px;
            font-weight: 700;
            text-decoration: none;
            border: 1px solid rgba(52, 211, 153, 0.35);
            box-shadow: 0 10px 24px rgba(16, 185, 129, 0.25);
            transition: transform 0.16s ease, filter 0.16s ease, box-shadow 0.16s ease;
        }

        .lf-404-btn-primary:hover {
            transform: translateY(-1px);
            filter: brightness(1.06);
            box-shadow: 0 14px 28px rgba(16, 185, 129, 0.34);
        }

        .lf-404-secondary-row {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .lf-404-btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 16px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.11);
            color: #e2e8f0;
            font-family: inherit;
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: background-color 0.16s ease, border-color 0.16s ease, color 0.16s ease;
        }

        .lf-404-btn-secondary:hover {
            background: rgba(255, 255, 255, 0.11);
            border-color: rgba(255, 255, 255, 0.24);
            color: #ffffff;
        }

        .lf-404-destinations {
            padding-top: 22px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            text-align: left;
        }

        .lf-404-dest-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--text-muted);
            margin-bottom: 11px;
            text-align: center;
        }

        .lf-404-dest-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 9px;
        }

        .lf-404-dest-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 10px 13px;
            border-radius: 11px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.07);
            color: #cbd5e1;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease, transform 0.15s ease;
        }

        .lf-404-dest-link:hover {
            background: rgba(16, 185, 129, 0.1);
            border-color: rgba(52, 211, 153, 0.3);
            color: #ffffff;
            transform: translateY(-1px);
        }

        .lf-404-dest-left {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-width: 0;
        }

        .lf-404-dest-left i {
            color: var(--brand-emerald-soft);
            font-size: 13px;
            flex-shrink: 0;
        }

        .lf-404-dest-arrow {
            font-size: 11px;
            color: var(--text-muted);
            transition: transform 0.15s ease, color 0.15s ease;
        }

        .lf-404-dest-link:hover .lf-404-dest-arrow {
            transform: translateX(2px);
            color: var(--brand-emerald-soft);
        }

        .lf-404-footer {
            margin-top: 20px;
            font-size: 12px;
            color: var(--text-muted);
            text-align: center;
        }

        @media (max-width: 520px) {
            body {
                padding: 20px 14px;
            }

            .lf-404-card {
                padding: 28px 18px 22px;
                border-radius: 20px;
            }

            .lf-404-code {
                font-size: 52px;
            }

            .lf-404-icon-box {
                width: 48px;
                height: 48px;
                font-size: 20px;
                border-radius: 13px;
            }

            .lf-404-title {
                font-size: 22px;
            }

            .lf-404-desc {
                font-size: 13.5px;
            }

            .lf-404-secondary-row,
            .lf-404-dest-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="lf-404-ambient-left" aria-hidden="true"></div>
    <div class="lf-404-ambient-right" aria-hidden="true"></div>

    <main class="lf-404-shell">
        <a href="{{ url('/') }}" class="lf-404-brand" aria-label="Legals Forum Homepage">
            <span class="lf-404-brand-badge" aria-hidden="true">
                <i class="fa-solid fa-scale-balanced"></i>
            </span>
            <span class="lf-404-brand-name">Legals Forum</span>
        </a>

        <section class="lf-404-card" aria-labelledby="lf404Heading">
            <div class="lf-404-emblem-row" aria-hidden="true">
                <div class="lf-404-icon-box">
                    <i class="fa-solid fa-compass"></i>
                </div>
                <div class="lf-404-code">404</div>
            </div>

            <div>
                <span class="lf-404-pill">
                    <span class="lf-404-pill-dot" aria-hidden="true"></span>
                    Error 404 &bull; Page Not Found
                </span>
            </div>

            <h1 class="lf-404-title" id="lf404Heading">We Couldn't Find That Page</h1>
            <p class="lf-404-desc">
                The link you followed may have moved, expired, or been mistyped. Use one of the options below to continue your legal research.
            </p>

            <div class="lf-404-actions">
                <a href="{{ url('/') }}" class="lf-404-btn-primary">
                    <i class="fa-solid fa-house" aria-hidden="true"></i>
                    <span>Return to Homepage</span>
                </a>

                <div class="lf-404-secondary-row">
                    <button type="button" onclick="goBackSafely()" class="lf-404-btn-secondary">
                        <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                        <span>Go Back</span>
                    </button>
                    @if($lfIsSignedIn)
                        <a href="{{ url('/home') }}" class="lf-404-btn-secondary">
                            <i class="fa-solid fa-table-columns" aria-hidden="true"></i>
                            <span>My Dashboard</span>
                        </a>
                    @else
                        <a href="{{ url('/#section-resources') }}" class="lf-404-btn-secondary">
                            <i class="fa-solid fa-book-open" aria-hidden="true"></i>
                            <span>Explore Resources</span>
                        </a>
                    @endif
                </div>
            </div>

            <div class="lf-404-destinations">
                <div class="lf-404-dest-label">Quick Destinations</div>
                <div class="lf-404-dest-grid">
                    <a href="{{ url('/constitution/Republic/Ghana/1') }}" class="lf-404-dest-link">
                        <span class="lf-404-dest-left">
                            <i class="fa-solid fa-landmark" aria-hidden="true"></i>
                            <span>1992 Constitution</span>
                        </span>
                        <i class="fa-solid fa-arrow-right lf-404-dest-arrow" aria-hidden="true"></i>
                    </a>
                    <a href="{{ url('/new-laws') }}" class="lf-404-dest-link">
                        <span class="lf-404-dest-left">
                            <i class="fa-solid fa-scroll" aria-hidden="true"></i>
                            <span>Acts of Parliament</span>
                        </span>
                        <i class="fa-solid fa-arrow-right lf-404-dest-arrow" aria-hidden="true"></i>
                    </a>
                    <a href="{{ url('/judgement/Ghana') }}" class="lf-404-dest-link">
                        <span class="lf-404-dest-left">
                            <i class="fa-solid fa-gavel" aria-hidden="true"></i>
                            <span>Ghana Case Laws</span>
                        </span>
                        <i class="fa-solid fa-arrow-right lf-404-dest-arrow" aria-hidden="true"></i>
                    </a>
                    <a href="{{ url('/chatroom') }}" class="lf-404-dest-link">
                        <span class="lf-404-dest-left">
                            <i class="fa-solid fa-comments" aria-hidden="true"></i>
                            <span>Legal Chatroom</span>
                        </span>
                        <i class="fa-solid fa-arrow-right lf-404-dest-arrow" aria-hidden="true"></i>
                    </a>
                </div>
            </div>

            <div class="lf-404-footer">
                &copy; {{ date('Y') }} Legals Forum &middot; Ghana's Premier Legal Research Platform
            </div>
        </section>
    </main>

    <script>
        function goBackSafely() {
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
            window.location.href = "{{ url('/') }}";
        }
    </script>
</body>
</html>
