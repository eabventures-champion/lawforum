<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1.0, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sitemap — Browse All Ghana Laws, Constitution &amp; Case Laws | {{ setting('site.title', 'Legals Forum') }}</title>
    <meta name="description" content="Navigate the complete Legals Forum sitemap: Ghana 1992 Constitution, Post-1992 Acts of Parliament, Pre-1992 legislation, Supreme Court &amp; High Court case laws, legal blog, and XML sitemaps.">

    <!-- Favicons -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('logo/favicon/apple-touch-icon.png') }}?v=gavel">
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo/favicon/favicon.svg') }}?v=gavel">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('logo/favicon/favicon-32x32.png') }}?v=gavel">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('logo/favicon/favicon-16x16.png') }}?v=gavel">
    <link rel="manifest" href="{{ asset('logo/favicon/site.webmanifest') }}?v=gavel">

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --ink-950: #11141f;
            --ink-900: #161925;
            --ink-800: #222738;
            --surface-white: #ffffff;
            --surface-muted: #f8fafc;
            --surface-subtle: #f1f5f9;
            --border-light: #e2e8f0;
            --border-light-hover: #cbd5e1;
            --brand-primary: #0f766e;
            --brand-primary-hover: #0d645d;
            --brand-emerald: #10b981;
            --text-dark: #0f172a;
            --text-body: #475569;
            --text-muted: #64748b;
            --text-on-dark-muted: #a6aec4;
            --font-sans: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            --font-display: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            --container: 1200px;
        }

        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: var(--font-sans);
            background-color: var(--surface-muted);
            color: var(--text-dark);
            line-height: 1.6;
            padding-top: 66px;
            -webkit-font-smoothing: antialiased;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .container {
            max-width: var(--container);
            margin: 0 auto;
            padding: 0 24px;
        }

        /* Top Nav */
        .sm-nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 66px;
            background: var(--surface-white);
            border-bottom: 1px solid var(--border-light);
            z-index: 1000;
            display: flex;
            align-items: center;
        }

        .sm-nav-inner {
            width: 100%;
            max-width: var(--container);
            margin: 0 auto;
            padding: 0 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .sm-brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-family: var(--font-display);
            font-size: 18px;
            font-weight: 800;
            color: var(--text-dark);
            white-space: nowrap;
        }

        .sm-nav-links {
            display: flex;
            align-items: center;
            gap: 18px;
            font-size: 13.5px;
            font-weight: 600;
            color: var(--text-body);
        }

        .sm-nav-links a:hover {
            color: var(--brand-primary);
        }

        .sm-cta {
            background: var(--brand-primary);
            color: #ffffff;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
            transition: background-color 0.15s ease;
        }

        .sm-cta:hover {
            background: var(--brand-primary-hover);
        }

        /* Hero */
        .sm-hero {
            background: var(--ink-950);
            color: #ffffff;
            padding: 56px 0 44px;
            border-bottom: 1px solid var(--ink-800);
        }

        .sm-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #6ee7b7;
            margin-bottom: 14px;
        }

        .sm-hero h1 {
            font-family: var(--font-display);
            font-size: clamp(30px, 4vw, 44px);
            font-weight: 800;
            letter-spacing: -0.025em;
            line-height: 1.15;
            margin-bottom: 12px;
        }

        .sm-hero-sub {
            max-width: 720px;
            font-size: 15.5px;
            color: var(--text-on-dark-muted);
            margin-bottom: 26px;
        }

        .sm-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 12px;
            margin-bottom: 26px;
        }

        .sm-stat {
            background: var(--ink-900);
            border: 1px solid var(--ink-800);
            border-radius: 12px;
            padding: 14px 16px;
        }

        .sm-stat-num {
            font-family: var(--font-display);
            font-size: 24px;
            font-weight: 800;
            color: var(--brand-emerald);
            line-height: 1.1;
        }

        .sm-stat-label {
            font-size: 12px;
            color: var(--text-on-dark-muted);
            margin-top: 4px;
        }

        .sm-search-wrap {
            position: relative;
            max-width: 620px;
            margin-bottom: 20px;
        }

        .sm-search-wrap i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 14px;
        }

        .sm-search-input {
            width: 100%;
            padding: 13px 16px 13px 44px;
            border-radius: 10px;
            border: 1px solid #334155;
            background: #ffffff;
            color: var(--text-dark);
            font-size: 14.5px;
            outline: none;
        }

        .sm-search-input:focus {
            border-color: var(--brand-emerald);
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.22);
        }

        .sm-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .sm-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 14px;
            border-radius: 999px;
            background: var(--ink-900);
            border: 1px solid var(--ink-800);
            color: #e2e8f0;
            font-size: 12.5px;
            font-weight: 600;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .sm-pill:hover {
            background: var(--brand-primary);
            border-color: var(--brand-primary);
            color: #ffffff;
        }

        /* Main Sections */
        .sm-main {
            padding: 40px 0 64px;
        }

        .sm-section {
            background: var(--surface-white);
            border: 1px solid var(--border-light);
            border-radius: 16px;
            padding: 28px;
            margin-bottom: 24px;
            scroll-margin-top: 84px;
        }

        .sm-section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding-bottom: 16px;
            margin-bottom: 20px;
            border-bottom: 1px solid var(--border-light);
        }

        .sm-section-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-family: var(--font-display);
            font-size: 20px;
            font-weight: 800;
            color: var(--text-dark);
        }

        .sm-section-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: #e6f4f1;
            color: var(--brand-primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            flex-shrink: 0;
        }

        .sm-view-all {
            font-size: 13px;
            font-weight: 700;
            color: var(--brand-primary);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .sm-view-all:hover {
            text-decoration: underline;
        }

        .sm-subhead {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--text-muted);
            margin: 18px 0 10px;
        }

        .sm-subhead:first-of-type {
            margin-top: 0;
        }

        .sm-core-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 12px;
        }

        .sm-core-card {
            display: block;
            padding: 14px 16px;
            border-radius: 10px;
            background: var(--surface-muted);
            border: 1px solid var(--border-light);
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }

        .sm-core-card:hover {
            border-color: var(--brand-primary);
            background: #f0fdfa;
        }

        .sm-core-card strong {
            display: block;
            font-size: 14px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 3px;
        }

        .sm-core-card span {
            display: block;
            font-size: 12.5px;
            color: var(--text-muted);
            line-height: 1.4;
        }

        .sm-hub-row {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 16px;
        }

        .sm-hub-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 8px;
            background: #f1f5f9;
            border: 1px solid var(--border-light);
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text-dark);
        }

        .sm-hub-chip:hover {
            border-color: var(--brand-primary);
            color: var(--brand-primary);
            background: #f0fdfa;
        }

        .sm-link-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
            gap: 8px 20px;
            list-style: none;
        }

        .sm-link-grid li a {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
            padding: 7px 10px;
            border-radius: 7px;
            font-size: 13px;
            color: var(--text-body);
            transition: background-color 0.12s ease, color 0.12s ease;
        }

        .sm-link-grid li a:hover {
            background: #f0fdfa;
            color: var(--brand-primary);
        }

        .sm-link-text {
            line-height: 1.35;
        }

        .sm-badge {
            flex-shrink: 0;
            font-size: 10.5px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 999px;
            background: #f1f5f9;
            color: #475569;
            white-space: nowrap;
        }

        .sm-xml-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
            gap: 10px;
        }

        .sm-xml-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 12px 14px;
            border-radius: 10px;
            background: var(--surface-muted);
            border: 1px solid var(--border-light);
            font-size: 13px;
            font-weight: 600;
            color: var(--text-dark);
        }

        .sm-xml-card:hover {
            border-color: var(--brand-primary);
            color: var(--brand-primary);
            background: #f0fdfa;
        }

        .sm-empty-filter {
            display: none;
            text-align: center;
            padding: 40px 24px;
            background: var(--surface-white);
            border: 1px dashed var(--border-light-hover);
            border-radius: 14px;
            color: var(--text-muted);
            margin-bottom: 24px;
        }

        .sm-note {
            margin-top: 16px;
            font-size: 12.5px;
            color: var(--text-muted);
        }

        .sm-note a {
            color: var(--brand-primary);
            font-weight: 600;
            text-decoration: underline;
        }

        /* Footer */
        .sm-footer {
            background: var(--ink-950);
            color: var(--text-on-dark-muted);
            padding: 36px 0;
            border-top: 1px solid var(--ink-800);
            font-size: 13.5px;
        }

        .sm-footer-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
        }

        .sm-footer-links {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
        }

        .sm-footer-links a:hover {
            color: #ffffff;
        }

        @media (max-width: 820px) {
            .sm-nav-links {
                display: none;
            }
            .sm-section {
                padding: 20px 18px;
            }
        }
    </style>
</head>
<body>
    @php
        $stats = $data['stats'] ?? [];
        $constitution = $data['constitution'] ?? [];
        $newLaws = $data['new_laws'] ?? [];
        $existingLaws = $data['existing_laws'] ?? [];
        $caseLaws = $data['case_laws'] ?? [];
        $editorial = $data['editorial'] ?? [];
    @endphp

    <!-- Top Navigation -->
    <nav class="sm-nav">
        <div class="sm-nav-inner">
            <a href="/" class="sm-brand">
                @include('partials._header_brand_mark', ['size' => 'sm'])
                <span>{{ setting('site.title', 'Legals Forum') }}</span>
            </a>
            <div class="sm-nav-links">
                <a href="/">Home</a>
                <a href="/constitution/Republic/Ghana/1">Constitution</a>
                <a href="/existing-laws">Existing Laws</a>
                <a href="/new-laws">New Laws</a>
                <a href="/judgement/Ghana">Case Laws</a>
                <a href="/blog">Blog</a>
                <a href="/pricing">Pricing</a>
            </div>
            @auth
                <a href="/home" class="sm-cta">Open Workspace <i class="fa-solid fa-arrow-right"></i></a>
            @else
                <a href="/get-started" class="sm-cta">Get Started <i class="fa-solid fa-arrow-right"></i></a>
            @endauth
        </div>
    </nav>

    <!-- Hero -->
    <header class="sm-hero">
        <div class="container">
            <div class="sm-eyebrow">
                <i class="fa-solid fa-sitemap"></i> Complete Directory &amp; Navigation Index
            </div>
            <h1>Platform Sitemap</h1>
            <p class="sm-hero-sub">
                Browse every section of {{ setting('site.title', 'Legals Forum') }} — from Ghana's 1992 Constitution, Post-1992 Acts of Parliament, and Pre-1992 legislation to Supreme Court &amp; High Court judgments, commentary, and machine-readable XML sitemaps.
            </p>

            <div class="sm-stats">
                <div class="sm-stat">
                    <div class="sm-stat-num">{{ number_format($stats['total_indexable'] ?? 0) }}</div>
                    <div class="sm-stat-label">Total Indexable Pages</div>
                </div>
                <div class="sm-stat">
                    <div class="sm-stat-num">{{ number_format($stats['ghana_articles'] ?? 0) }}</div>
                    <div class="sm-stat-label">1992 Constitution Articles</div>
                </div>
                <div class="sm-stat">
                    <div class="sm-stat-num">{{ number_format(($stats['new_laws'] ?? 0) + ($stats['existing_laws'] ?? 0)) }}</div>
                    <div class="sm-stat-label">Acts, Decrees &amp; Regulations</div>
                </div>
                <div class="sm-stat">
                    <div class="sm-stat-num">{{ number_format($stats['case_laws'] ?? 0) }}</div>
                    <div class="sm-stat-label">Court Judgments</div>
                </div>
                <div class="sm-stat">
                    <div class="sm-stat-num">{{ number_format($stats['world_constitutions'] ?? 0) }}</div>
                    <div class="sm-stat-label">World Constitutions</div>
                </div>
            </div>

            <div class="sm-search-wrap">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="search" id="sitemapFilterInput" class="sm-search-input" placeholder="Filter laws, constitutions, courts, articles, or pages..." aria-label="Filter sitemap links">
            </div>

            <div class="sm-pills">
                <a href="#core-pages" class="sm-pill"><i class="fa-solid fa-compass"></i> Core Pages</a>
                <a href="#constitutions" class="sm-pill"><i class="fa-solid fa-scroll"></i> Constitutions</a>
                <a href="#new-laws" class="sm-pill"><i class="fa-solid fa-book-open"></i> New Laws</a>
                <a href="#existing-laws" class="sm-pill"><i class="fa-solid fa-landmark"></i> Existing Laws</a>
                <a href="#case-laws" class="sm-pill"><i class="fa-solid fa-gavel"></i> Case Laws</a>
                <a href="#editorial" class="sm-pill"><i class="fa-solid fa-newspaper"></i> Blog &amp; News</a>
                <a href="#xml-sitemaps" class="sm-pill"><i class="fa-solid fa-code"></i> XML Sitemaps</a>
            </div>
        </div>
    </header>

    <main class="sm-main">
        <div class="container">
            <div id="sitemapEmptyState" class="sm-empty-filter">
                <i class="fa-solid fa-filter-circle-xmark" style="font-size: 28px; margin-bottom: 10px; color: #94a3b8;"></i>
                <p style="font-weight: 700; color: #0f172a;">No matching pages found in this directory.</p>
                <p style="font-size: 13px; margin-top: 4px;">Try a broader keyword or search the entire legal database via <a href="/main_home_search" style="color: #0f766e; font-weight: 600; text-decoration: underline;">Global Search</a>.</p>
            </div>

            <!-- 1. Core Pages -->
            <section id="core-pages" class="sm-section" data-sitemap-section>
                <div class="sm-section-header">
                    <h2 class="sm-section-title">
                        <span class="sm-section-icon"><i class="fa-solid fa-compass"></i></span>
                        Core Platform Pages
                    </h2>
                    <a href="/" class="sm-view-all">Go to Homepage <i class="fa-solid fa-arrow-right"></i></a>
                </div>
                <div class="sm-core-grid">
                    @foreach(($data['core_pages'] ?? []) as $page)
                        <a href="{{ $page['url'] }}" class="sm-core-card" data-sitemap-item data-search="{{ strtolower($page['label'] . ' ' . $page['desc']) }}">
                            <strong>{{ $page['label'] }}</strong>
                            <span>{{ $page['desc'] }}</span>
                        </a>
                    @endforeach
                    @foreach(($data['footer_pages'] ?? []) as $fp)
                        <a href="{{ $fp['url'] }}" class="sm-core-card" data-sitemap-item data-search="{{ strtolower($fp['title']) }}">
                            <strong>{{ $fp['title'] }}</strong>
                            <span>Platform information &amp; policy</span>
                        </a>
                    @endforeach
                </div>
            </section>

            <!-- 2. Constitutions -->
            <section id="constitutions" class="sm-section" data-sitemap-section>
                <div class="sm-section-header">
                    <h2 class="sm-section-title">
                        <span class="sm-section-icon"><i class="fa-solid fa-scroll"></i></span>
                        Constitutions
                    </h2>
                    <a href="/constitution/all_countries" class="sm-view-all">Browse all constitutions <i class="fa-solid fa-arrow-right"></i></a>
                </div>

                <div class="sm-subhead">Ghana 1992 Constitution</div>
                <ul class="sm-link-grid">
                    @foreach(($constitution['ghana_acts'] ?? []) as $act)
                        <li data-sitemap-item data-search="{{ strtolower($act['title']) }}">
                            <a href="{{ $act['url'] }}">
                                <span class="sm-link-text">{{ $act['title'] }}</span>
                                <span class="sm-badge">{{ $act['badge'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>

                @if(!empty($constitution['ghana_chapters']))
                    <div class="sm-subhead">Chapters of the 1992 Constitution</div>
                    <ul class="sm-link-grid">
                        @foreach($constitution['ghana_chapters'] as $ch)
                            <li data-sitemap-item data-search="{{ strtolower($ch['title']) }}">
                                <a href="{{ $ch['url'] }}">
                                    <span class="sm-link-text">{{ $ch['title'] }}</span>
                                    <span class="sm-badge">{{ $ch['count'] }} art.</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif

                <div class="sm-subhead">World Constitutions by Continent</div>
                <div class="sm-hub-row">
                    @foreach(($constitution['continents'] ?? []) as $cont)
                        <a href="{{ $cont['url'] }}" class="sm-hub-chip" data-sitemap-item data-search="{{ strtolower($cont['title']) }}">
                            {{ $cont['title'] }}
                        </a>
                    @endforeach
                </div>

                @if(!empty($constitution['world_constitutions']))
                    <ul class="sm-link-grid">
                        @foreach($constitution['world_constitutions'] as $wc)
                            <li data-sitemap-item data-search="{{ strtolower($wc['title'] . ' ' . $wc['badge']) }}">
                                <a href="{{ $wc['url'] }}">
                                    <span class="sm-link-text">{{ $wc['title'] }}</span>
                                    @if(!empty($wc['badge']))
                                        <span class="sm-badge">{{ $wc['badge'] }}</span>
                                    @endif
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            <!-- 3. New Laws (Post-1992) -->
            <section id="new-laws" class="sm-section" data-sitemap-section>
                <div class="sm-section-header">
                    <h2 class="sm-section-title">
                        <span class="sm-section-icon"><i class="fa-solid fa-book-open"></i></span>
                        New Laws (Post-1992 Legislation)
                    </h2>
                    <a href="/new-laws" class="sm-view-all">Browse full library ({{ number_format($stats['new_laws'] ?? 0) }}) <i class="fa-solid fa-arrow-right"></i></a>
                </div>

                <div class="sm-hub-row">
                    @foreach(($newLaws['hubs'] ?? []) as $hub)
                        <a href="{{ $hub['url'] }}" class="sm-hub-chip" data-sitemap-item data-search="{{ strtolower($hub['title']) }}">
                            {{ $hub['title'] }}
                        </a>
                    @endforeach
                </div>

                @if(!empty($newLaws['items']))
                    <ul class="sm-link-grid">
                        @foreach($newLaws['items'] as $law)
                            <li data-sitemap-item data-search="{{ strtolower($law['title'] . ' ' . $law['group'] . ' ' . $law['year']) }}">
                                <a href="{{ $law['url'] }}">
                                    <span class="sm-link-text">{{ $law['title'] }}</span>
                                    <span class="sm-badge">{{ trim(($law['group'] ?? '') . ' ' . ($law['year'] ?? '')) }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                    <p class="sm-note">
                        Showing a curated index of Acts, Legislative Instruments, and Amendments. View all {{ number_format($stats['new_laws'] ?? 0) }} entries in <a href="/new-laws">New Laws</a> or the <a href="/sitemap-new-laws-1.xml">New Laws XML sitemap</a>.
                    </p>
                @endif
            </section>

            <!-- 4. Existing Laws (Pre-1992) -->
            <section id="existing-laws" class="sm-section" data-sitemap-section>
                <div class="sm-section-header">
                    <h2 class="sm-section-title">
                        <span class="sm-section-icon"><i class="fa-solid fa-landmark"></i></span>
                        Existing Laws (Pre-1992 Legislation)
                    </h2>
                    <a href="/existing-laws" class="sm-view-all">Browse full library ({{ number_format($stats['existing_laws'] ?? 0) }}) <i class="fa-solid fa-arrow-right"></i></a>
                </div>

                <div class="sm-hub-row">
                    @foreach(($existingLaws['hubs'] ?? []) as $hub)
                        <a href="{{ $hub['url'] }}" class="sm-hub-chip" data-sitemap-item data-search="{{ strtolower($hub['title']) }}">
                            {{ $hub['title'] }}
                        </a>
                    @endforeach
                </div>

                @if(!empty($existingLaws['items']))
                    <ul class="sm-link-grid">
                        @foreach($existingLaws['items'] as $law)
                            <li data-sitemap-item data-search="{{ strtolower($law['title'] . ' ' . $law['group'] . ' ' . $law['year']) }}">
                                <a href="{{ $law['url'] }}">
                                    <span class="sm-link-text">{{ $law['title'] }}</span>
                                    <span class="sm-badge">{{ trim(($law['year'] ?? '') ?: ($law['group'] ?? '')) }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                    <p class="sm-note">
                        Showing up to 150 historical statutes. Explore all {{ number_format($stats['existing_laws'] ?? 0) }} entries in <a href="/existing-laws">Existing Laws</a> or the <a href="/sitemap-existing-laws-1.xml">Existing Laws XML sitemap</a>.
                    </p>
                @endif
            </section>

            <!-- 5. Case Laws -->
            <section id="case-laws" class="sm-section" data-sitemap-section>
                <div class="sm-section-header">
                    <h2 class="sm-section-title">
                        <span class="sm-section-icon"><i class="fa-solid fa-gavel"></i></span>
                        Ghana &amp; Foreign Case Laws
                    </h2>
                    <a href="/judgement/Ghana" class="sm-view-all">Browse all cases ({{ number_format($stats['case_laws'] ?? 0) }}) <i class="fa-solid fa-arrow-right"></i></a>
                </div>

                <div class="sm-hub-row">
                    @foreach(($caseLaws['hubs'] ?? []) as $hub)
                        <a href="{{ $hub['url'] }}" class="sm-hub-chip" data-sitemap-item data-search="{{ strtolower($hub['title']) }}">
                            {{ $hub['title'] }}
                        </a>
                    @endforeach
                </div>

                @if(!empty($caseLaws['items']))
                    <div class="sm-subhead">Recent &amp; Notable Judgments</div>
                    <ul class="sm-link-grid">
                        @foreach($caseLaws['items'] as $case)
                            <li data-sitemap-item data-search="{{ strtolower($case['title'] . ' ' . ($case['ref'] ?? '') . ' ' . ($case['group'] ?? '') . ' ' . ($case['year'] ?? '')) }}">
                                <a href="{{ $case['url'] }}">
                                    <span class="sm-link-text">{{ $case['title'] }}</span>
                                    <span class="sm-badge">{{ trim(($case['year'] ?? '') ?: ($case['group'] ?? '')) }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                    <p class="sm-note">
                        Showing the 150 most recent indexed judgments. View all {{ number_format($stats['case_laws'] ?? 0) }} judgments in <a href="/judgement/Ghana">Ghana Case Laws</a> or the <a href="/sitemap-case-laws-1.xml">Case Laws XML sitemap</a>.
                    </p>
                @endif
            </section>

            <!-- 6. Blog & News -->
            <section id="editorial" class="sm-section" data-sitemap-section>
                <div class="sm-section-header">
                    <h2 class="sm-section-title">
                        <span class="sm-section-icon"><i class="fa-solid fa-newspaper"></i></span>
                        Legal Blog &amp; Newsroom
                    </h2>
                    <a href="/blog" class="sm-view-all">Visit Legal Blog <i class="fa-solid fa-arrow-right"></i></a>
                </div>

                @if(!empty($editorial['blog_categories']))
                    <div class="sm-subhead">Blog Categories</div>
                    <div class="sm-hub-row">
                        @foreach($editorial['blog_categories'] as $cat)
                            <a href="{{ $cat['url'] }}" class="sm-hub-chip" data-sitemap-item data-search="{{ strtolower($cat['title']) }}">
                                {{ $cat['title'] }}
                            </a>
                        @endforeach
                    </div>
                @endif

                @if(!empty($editorial['blog_posts']))
                    <div class="sm-subhead">Published Articles</div>
                    <ul class="sm-link-grid">
                        @foreach($editorial['blog_posts'] as $post)
                            <li data-sitemap-item data-search="{{ strtolower($post['title']) }}">
                                <a href="{{ $post['url'] }}">
                                    <span class="sm-link-text">{{ $post['title'] }}</span>
                                    <span class="sm-badge">{{ $post['date'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @elseif(empty($editorial['news_articles']))
                    <p style="font-size: 13.5px; color: var(--text-muted);">
                        Explore legal commentary and insights on the <a href="/blog" style="color: #0f766e; font-weight: 600; text-decoration: underline;">Legals Forum Blog</a>.
                    </p>
                @endif

                @if(!empty($editorial['news_categories']))
                    <div class="sm-subhead">News Categories</div>
                    <div class="sm-hub-row">
                        @foreach($editorial['news_categories'] as $nc)
                            <a href="{{ $nc['url'] }}" class="sm-hub-chip" data-sitemap-item data-search="{{ strtolower($nc['title']) }}">
                                {{ $nc['title'] }}
                            </a>
                        @endforeach
                    </div>
                @endif

                @if(!empty($editorial['news_articles']))
                    <div class="sm-subhead">Latest Legal News</div>
                    <ul class="sm-link-grid">
                        @foreach($editorial['news_articles'] as $na)
                            <li data-sitemap-item data-search="{{ strtolower($na['title']) }}">
                                <a href="{{ $na['url'] }}">
                                    <span class="sm-link-text">{{ $na['title'] }}</span>
                                    <span class="sm-badge">{{ $na['date'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            <!-- 7. Machine-Readable XML Sitemaps -->
            <section id="xml-sitemaps" class="sm-section" data-sitemap-section>
                <div class="sm-section-header">
                    <h2 class="sm-section-title">
                        <span class="sm-section-icon"><i class="fa-solid fa-code"></i></span>
                        Search Engine &amp; Machine-Readable Sitemaps
                    </h2>
                    <span style="font-size: 12px; color: var(--text-muted);">Last refreshed: {{ $data['updated_at'] ?? date('M j, Y') }}</span>
                </div>
                <p style="font-size: 13.5px; color: var(--text-body); margin-bottom: 16px;">
                    Search engines (Google, Bing, Yandex) and AI assistants use these structured feeds to discover and index every public legal resource on {{ setting('site.title', 'Legals Forum') }}.
                </p>
                <div class="sm-xml-grid">
                    @foreach(($data['xml_sitemaps'] ?? []) as $xml)
                        <a href="{{ $xml['url'] }}" class="sm-xml-card" data-sitemap-item data-search="{{ strtolower($xml['label'] . ' ' . $xml['url'] . ' ' . $xml['type']) }}">
                            <span>{{ $xml['label'] }}</span>
                            <span class="sm-badge">{{ $xml['type'] }}</span>
                        </a>
                    @endforeach
                </div>
            </section>
        </div>
    </main>

    <!-- Footer -->
    <footer class="sm-footer">
        <div class="container sm-footer-inner">
            <p>&copy; {{ date('Y') }} {{ setting('site.title', 'Legals Forum') }}. All rights reserved.</p>
            <div class="sm-footer-links">
                <a href="/">Home</a>
                <a href="/constitution/Republic/Ghana/1">Constitution</a>
                <a href="/new-laws">New Laws</a>
                <a href="/existing-laws">Existing Laws</a>
                <a href="/judgement/Ghana">Case Laws</a>
                <a href="/sitemap.xml">XML Sitemap</a>
                <a href="/feed.xml">RSS Feed</a>
            </div>
        </div>
    </footer>

    <script>
        (function () {
            var input = document.getElementById('sitemapFilterInput');
            var emptyState = document.getElementById('sitemapEmptyState');
            if (!input) return;

            var sections = Array.prototype.slice.call(document.querySelectorAll('[data-sitemap-section]'));

            input.addEventListener('input', function () {
                var query = input.value.trim().toLowerCase();
                var anySectionVisible = false;

                sections.forEach(function (section) {
                    var items = Array.prototype.slice.call(section.querySelectorAll('[data-sitemap-item]'));
                    if (items.length === 0) {
                        section.style.display = query === '' ? '' : 'none';
                        if (query === '') anySectionVisible = true;
                        return;
                    }

                    var matchCount = 0;
                    items.forEach(function (item) {
                        var text = (item.getAttribute('data-search') || item.textContent || '').toLowerCase();
                        var matched = query === '' || text.indexOf(query) !== -1;
                        item.style.display = matched ? '' : 'none';
                        if (matched) matchCount++;
                    });

                    section.style.display = matchCount > 0 ? '' : 'none';
                    if (matchCount > 0) anySectionVisible = true;
                });

                if (emptyState) {
                    emptyState.style.display = anySectionVisible ? 'none' : 'block';
                }
            });
        })();
    </script>
</body>
</html>
