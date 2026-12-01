{{-- Shared Solid-Color UI Theme for Standalone Legislation Content Reader Views --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
<style id="lf-standalone-content-theme">
    html,
    html body.standalone-view {
        background-color: #f8fafc !important;
        background: #f8fafc !important;
        color: #0f172a !important;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
        -webkit-font-smoothing: antialiased;
    }

    html body.standalone-view::before,
    html body.standalone-view::after {
        display: none !important;
    }

    /* Sticky Solid-White Top Navbar */
    html body.standalone-view nav.content-nav {
        background: #ffffff !important;
        background-color: #ffffff !important;
        border-bottom: 1px solid #e2e8f0 !important;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04) !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
    }

    html body.standalone-view .content-nav-logo {
        display: inline-flex !important;
        align-items: center !important;
        gap: 10px !important;
        text-decoration: none !important;
    }

    html body.standalone-view .content-nav-logo-text {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif !important;
        font-size: 18px !important;
        font-weight: 800 !important;
        color: #0f172a !important;
        background: none !important;
        -webkit-text-fill-color: #0f172a !important;
        letter-spacing: -0.02em !important;
    }

    /* Navbar Search Input */
    html body.standalone-view .content-nav-search-icon {
        color: #64748b !important;
    }

    html body.standalone-view .content-nav-search-input {
        background: #f8fafc !important;
        border: 1px solid #cbd5e1 !important;
        color: #0f172a !important;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif !important;
        border-radius: 10px !important;
    }

    html body.standalone-view .content-nav-search-input::placeholder {
        color: #94a3b8 !important;
    }

    html body.standalone-view .content-nav-search-input:focus {
        background: #ffffff !important;
        border-color: #0f766e !important;
        box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.14) !important;
    }

    /* In-Page Search Tools Pill */
    html body.standalone-view .content-search-tools {
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 8px !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
    }

    html body.standalone-view .content-search-count {
        color: #0f766e !important;
        font-weight: 700 !important;
    }

    html body.standalone-view .content-search-btn {
        color: #475569 !important;
    }

    html body.standalone-view .content-search-btn:hover {
        background: #f0fdfa !important;
        color: #0f766e !important;
    }

    /* Live Search Dropdown */
    html body.standalone-view .content-search-dropdown {
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 12px !important;
        box-shadow: 0 16px 36px rgba(15, 23, 42, 0.12) !important;
    }

    html body.standalone-view .content-search-dropdown .dropdown-header {
        background: #f8fafc !important;
        border-bottom: 1px solid #e2e8f0 !important;
        color: #475569 !important;
    }

    html body.standalone-view .content-search-dropdown .dropdown-item,
    html body.standalone-view .content-search-dropdown a.dropdown-item {
        background: #ffffff !important;
        border-bottom: 1px solid #f1f5f9 !important;
    }

    html body.standalone-view .content-search-dropdown .dropdown-item:hover {
        background: #f0fdfa !important;
    }

    html body.standalone-view .content-search-dropdown .dropdown-item-title {
        color: #0f172a !important;
    }

    html body.standalone-view .content-search-dropdown .dropdown-item-subtitle {
        color: #0f766e !important;
    }

    html body.standalone-view .content-search-dropdown .dropdown-item-snippet {
        color: #475569 !important;
    }

    html body.standalone-view .content-search-dropdown .dropdown-item-snippet mark {
        background: #0f766e !important;
        color: #ffffff !important;
        padding: 0 4px !important;
        border-radius: 3px !important;
    }

    html body.standalone-view .content-search-dropdown .dropdown-footer {
        background: #f8fafc !important;
        border-top: 1px solid #e2e8f0 !important;
    }

    html body.standalone-view .content-search-dropdown .view-all-link {
        color: #0f766e !important;
    }

    /* Top Nav Action Buttons */
    html body.standalone-view .content-nav-btn-outline {
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        color: #0f172a !important;
        border-radius: 9px !important;
        font-weight: 600 !important;
        transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease !important;
    }

    html body.standalone-view a.content-nav-btn-outline:hover {
        background: #f8fafc !important;
        border-color: #cbd5e1 !important;
        color: #0f766e !important;
    }

    html body.standalone-view .content-nav-btn-primary {
        background: #161925 !important;
        border: 1px solid #161925 !important;
        color: #ffffff !important;
        border-radius: 9px !important;
        font-weight: 600 !important;
        box-shadow: none !important;
    }

    html body.standalone-view .content-nav-btn-primary:hover {
        background: #0f766e !important;
        border-color: #0f766e !important;
    }

    /* Back to Search & Breadcrumb */
    html body.standalone-view .content-back-search {
        background: #ffffff !important;
        border: 1px solid #cbd5e1 !important;
        color: #0f172a !important;
        border-radius: 9px !important;
        font-weight: 600 !important;
        font-size: 13px !important;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04) !important;
        transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease !important;
    }

    html body.standalone-view .content-back-search:hover {
        background: #f0fdfa !important;
        border-color: #0f766e !important;
        color: #0f766e !important;
    }

    html body.standalone-view .content-breadcrumb {
        color: #64748b !important;
    }

    html body.standalone-view .content-breadcrumb a {
        color: #475569 !important;
        font-weight: 500 !important;
    }

    html body.standalone-view .content-breadcrumb a:hover {
        color: #0f766e !important;
    }

    html body.standalone-view .content-breadcrumb .breadcrumb-sep {
        color: #cbd5e1 !important;
    }

    html body.standalone-view .content-breadcrumb .breadcrumb-current {
        color: #0f172a !important;
        font-weight: 600 !important;
    }

    /* Metadata Header Card */
    html body.standalone-view .content-meta-header {
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        border-top: 3px solid #0f766e !important;
        border-radius: 16px !important;
        box-shadow: 0 10px 28px rgba(15, 23, 42, 0.05) !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
    }

    html body.standalone-view .content-meta-header::before {
        display: none !important;
    }

    html body.standalone-view .content-badge-category {
        background: #f0fdfa !important;
        border: 1px solid #ccfbf1 !important;
        color: #0f766e !important;
        font-weight: 700 !important;
    }

    html body.standalone-view .content-badge-year {
        background: #f8fafc !important;
        border: 1px solid #e2e8f0 !important;
        color: #475569 !important;
        font-weight: 700 !important;
    }

    html body.standalone-view .content-act-title {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif !important;
        font-size: 17px !important;
        line-height: 1.35 !important;
        color: #0f172a !important;
        font-weight: 800 !important;
        letter-spacing: -0.02em !important;
    }

    html body.standalone-view .content-act-bookmark {
        background: #f8fafc !important;
        border: 1px solid #e2e8f0 !important;
        color: #475569 !important;
        border-radius: 10px !important;
    }

    html body.standalone-view .content-act-bookmark:hover {
        background: #f0fdfa !important;
        border-color: #0f766e !important;
        color: #0f766e !important;
    }

    html body.standalone-view .content-act-bookmark.is-bookmarked {
        background: #f0fdfa !important;
        border-color: #0f766e !important;
        color: #0f766e !important;
    }

    html body.standalone-view .content-section-title {
        color: #0f766e !important;
        font-weight: 700 !important;
    }

    html body.standalone-view .content-section-title i {
        color: #0f766e !important;
    }

    /* Article Content Card */
    html body.standalone-view .article-card {
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        border-left: 4px solid #0f766e !important;
        border-radius: 16px !important;
        box-shadow: 0 10px 28px rgba(15, 23, 42, 0.05) !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
    }

    html body.standalone-view .article-card::before {
        display: none !important;
    }

    html body.standalone-view .article-card .content,
    html body.standalone-view .article-card .content p,
    html body.standalone-view .article-card .content li,
    html body.standalone-view .article-card .content div,
    html body.standalone-view .article-card .content span {
        color: #1e293b !important;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
        line-height: 1.8 !important;
    }

    html body.standalone-view .article-card .content h1,
    html body.standalone-view .article-card .content h2,
    html body.standalone-view .article-card .content h3,
    html body.standalone-view .article-card .content h4,
    html body.standalone-view .article-card .content strong,
    html body.standalone-view .article-card .content b {
        color: #0f172a !important;
    }

    html body.standalone-view .article-card .content a {
        color: #0f766e !important;
    }

    /* In-Content Search Highlights (Solid Background + White Text) */
    html body.standalone-view mark.search-highlight,
    html body.standalone-view .article-card .content mark.search-highlight {
        background: #0f766e !important;
        color: #ffffff !important;
        border: 1px solid #0f766e !important;
        border-radius: 4px !important;
        padding: 1px 6px !important;
        font-weight: 700 !important;
        box-shadow: none !important;
    }

    html body.standalone-view mark.search-highlight.active-highlight,
    html body.standalone-view .article-card .content mark.search-highlight.active-highlight {
        background: #161925 !important;
        color: #ffffff !important;
        border: 1px solid #161925 !important;
        border-radius: 4px !important;
        padding: 1px 6px !important;
        font-weight: 700 !important;
        box-shadow: 0 2px 8px rgba(22, 25, 37, 0.25) !important;
    }

    /* Back to Top Button */
    html body.standalone-view .back-to-top-btn {
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        color: #0f172a !important;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08) !important;
    }

    html body.standalone-view .back-to-top-btn:hover {
        background: #0f766e !important;
        border-color: #0f766e !important;
        color: #ffffff !important;
    }

    /* Mobile Metadata Card & Header Polish */
    @media (max-width: 768px) {
        html,
        html body.standalone-view {
            overflow-x: clip !important;
        }

        html body.standalone-view {
            padding-top: 53px !important;
        }

        html body.standalone-view nav.content-nav {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            width: 100% !important;
            z-index: 1000 !important;
        }

        html body.standalone-view .content-meta-header {
            padding: 16px 15px !important;
            border-radius: 14px !important;
        }

        html body.standalone-view .content-meta-badges {
            display: flex !important;
            flex-wrap: wrap !important;
            align-items: center !important;
            gap: 6px !important;
            margin-bottom: 10px !important;
        }

        html body.standalone-view .content-act-header {
            display: flex !important;
            flex-direction: row !important;
            align-items: flex-start !important;
            justify-content: space-between !important;
            flex-wrap: nowrap !important;
            gap: 10px !important;
            margin-bottom: 0 !important;
        }

        html body.standalone-view .content-act-title {
            flex: 1 1 auto !important;
            min-width: 0 !important;
            font-size: 15.5px !important;
            line-height: 1.35 !important;
            margin: 0 !important;
        }

        html body.standalone-view .content-act-bookmark {
            flex-shrink: 0 !important;
            width: 34px !important;
            height: 34px !important;
            margin: 0 !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
        }

        html body.standalone-view .content-section-title {
            margin-top: 11px !important;
            padding-top: 10px !important;
            border-top: 1px solid #f1f5f9 !important;
            font-size: 13px !important;
            line-height: 1.4 !important;
            display: flex !important;
            align-items: flex-start !important;
            gap: 7px !important;
        }

        html body.standalone-view .content-section-title i {
            margin-top: 2px !important;
            flex-shrink: 0 !important;
        }
    }
</style>
