{{-- Shared Solid-Color UI Theme & 2-Column Workspace Layout for Standalone Legislation Content Reader Views --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
<style id="lf-standalone-content-theme">
    /* Never show standalone-only chrome when this view is injected into the 3-pane Act Reader */
    body:not(.standalone-view) .lf-standalone-topbar,
    body:not(.standalone-view) .lf-standalone-sidebar,
    body:not(.standalone-view) .lf-drawer-backdrop {
        display: none !important;
    }

    body:not(.standalone-view) .lf-standalone-shell,
    body:not(.standalone-view) .lf-standalone-grid,
    body:not(.standalone-view) .lf-doc-sheet {
        display: block !important;
        padding: 0 !important;
        margin: 0 !important;
        border: none !important;
        background: transparent !important;
        box-shadow: none !important;
        max-width: none !important;
    }

    html,
    html body.standalone-view {
        background-color: var(--lf-textile-color, #e4ecef) !important;
        background-image: var(--lf-textile-image) !important;
        color: #0f172a !important;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
        -webkit-font-smoothing: antialiased;
    }

    html body.standalone-view::before,
    html body.standalone-view::after {
        display: none !important;
    }

    /* Sticky Solid-White Top Navbar (Full Workspace Width) */
    html body.standalone-view nav.content-nav {
        background-color: var(--lf-textile-color, #e4ecef) !important;
        background-image: var(--lf-textile-image) !important;
        border-bottom: 1px solid #cbd5e1 !important;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04) !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        padding: 0 28px !important;
    }

    html body.standalone-view .content-nav-inner {
        max-width: 1380px !important;
        width: 100% !important;
        margin: 0 auto !important;
        height: 64px !important;
        gap: 20px !important;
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
    html body.standalone-view .content-nav-search {
        flex: 1 1 auto !important;
        max-width: 560px !important;
    }

    html body.standalone-view .content-nav-search-icon {
        color: #64748b !important;
    }

    html body.standalone-view .content-nav-search-input {
        background: #f8fafc !important;
        border: 1px solid #cbd5e1 !important;
        color: #0f172a !important;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif !important;
        border-radius: 10px !important;
        height: 40px !important;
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

    /* ============================================
       FULL-WIDTH 2-COLUMN WORKSPACE SHELL
       ============================================ */
    html body.standalone-view .lf-standalone-shell {
        max-width: 1380px !important;
        width: 100% !important;
        margin: 0 auto !important;
        padding: 18px 28px 48px !important;
        box-sizing: border-box !important;
    }

    /* Compact Top Action Strip */
    html body.standalone-view .lf-standalone-topbar {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        flex-wrap: wrap !important;
        gap: 10px !important;
        margin-bottom: 14px !important;
    }

    html body.standalone-view .lf-label-mobile {
        display: none !important;
    }

    html body.standalone-view .lf-topbar-right {
        display: inline-flex !important;
        align-items: center !important;
        gap: 8px !important;
    }

    html body.standalone-view .lf-mobile-tools-toggle,
    html body.standalone-view .lf-mobile-search-slot,
    html body.standalone-view .lf-drawer-backdrop,
    html body.standalone-view .lf-drawer-header {
        display: none !important;
    }

    html body.standalone-view .lf-drawer-body {
        display: flex !important;
        flex-direction: column !important;
        gap: 16px !important;
    }

    html body.standalone-view .content-back-search {
        background: #ffffff !important;
        border: 1px solid #cbd5e1 !important;
        color: #0f172a !important;
        border-radius: 9px !important;
        font-weight: 600 !important;
        font-size: 13px !important;
        padding: 7px 14px !important;
        margin-bottom: 0 !important;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04) !important;
        transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 8px !important;
        text-decoration: none !important;
    }

    html body.standalone-view .content-back-search:hover {
        background: #f0fdfa !important;
        border-color: #0f766e !important;
        color: #0f766e !important;
    }

    html body.standalone-view .lf-topbar-open-act {
        display: inline-flex !important;
        align-items: center !important;
        gap: 7px !important;
        padding: 7px 14px !important;
        border-radius: 9px !important;
        background: #f0fdfa !important;
        border: 1px solid #99f6e4 !important;
        color: #0f766e !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        text-decoration: none !important;
        transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease !important;
    }

    html body.standalone-view .lf-topbar-open-act:hover {
        background: #0f766e !important;
        border-color: #0f766e !important;
        color: #ffffff !important;
    }

    /* 2-Column Grid: Wide Main Reading Sheet + Sticky Utility Sidebar */
    html body.standalone-view .lf-standalone-grid {
        display: grid !important;
        grid-template-columns: minmax(0, 1fr) 310px !important;
        gap: 22px !important;
        align-items: start !important;
    }

    /* Unified Legal Document Sheet (Header + Article seamlessly joined) */
    html body.standalone-view .lf-doc-sheet {
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        border-top: 3px solid #0f766e !important;
        border-radius: 14px !important;
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04) !important;
        overflow: hidden !important;
    }

    html body.standalone-view .content-header-wrap {
        max-width: none !important;
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    /* Metadata Header Band inside the Sheet */
    html body.standalone-view .content-meta-header {
        background: #f8fafc !important;
        border: none !important;
        border-bottom: 1px solid #e2e8f0 !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        padding: 20px 28px !important;
        margin-bottom: 0 !important;
    }

    html body.standalone-view .content-meta-header::before {
        display: none !important;
    }

    html body.standalone-view .content-meta-badges {
        display: flex !important;
        align-items: center !important;
        gap: 8px !important;
        margin-bottom: 10px !important;
        flex-wrap: wrap !important;
    }

    html body.standalone-view .content-badge {
        padding: 4px 10px !important;
        border-radius: 6px !important;
        font-size: 11px !important;
        letter-spacing: 0.05em !important;
    }

    html body.standalone-view .content-badge-category {
        background: #f0fdfa !important;
        border: 1px solid #ccfbf1 !important;
        color: #0f766e !important;
        font-weight: 700 !important;
    }

    html body.standalone-view .content-badge-year {
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        color: #475569 !important;
        font-weight: 700 !important;
    }

    html body.standalone-view .content-act-header {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        gap: 14px !important;
        margin-bottom: 8px !important;
        flex-wrap: nowrap !important;
    }

    html body.standalone-view .content-act-title {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif !important;
        font-size: 17px !important;
        line-height: 1.35 !important;
        color: #0f172a !important;
        font-weight: 800 !important;
        letter-spacing: -0.02em !important;
        margin: 0 !important;
        flex: 1 1 auto !important;
        min-width: 0 !important;
    }

    html body.standalone-view .content-act-bookmark {
        flex-shrink: 0 !important;
        width: 36px !important;
        height: 36px !important;
        background: #ffffff !important;
        border: 1px solid #cbd5e1 !important;
        color: #475569 !important;
        border-radius: 9px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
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
        font-size: 14px !important;
        display: flex !important;
        align-items: center !important;
        gap: 8px !important;
        margin: 0 !important;
    }

    html body.standalone-view .content-section-title i {
        color: #0f766e !important;
    }

    /* Article Content Body inside the Unified Sheet */
    html body.standalone-view .premium-article-container {
        max-width: none !important;
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    html body.standalone-view .article-card {
        background: #ffffff !important;
        border: none !important;
        border-left: none !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        padding: 26px 32px 32px !important;
    }

    html body.standalone-view .article-card::before {
        display: none !important;
    }

    html body.standalone-view .article-card .content {
        font-size: var(--lf-reader-font-size, 15.5px) !important;
        line-height: 1.8 !important;
        color: #1e293b !important;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
    }

    html body.standalone-view .article-card .content p,
    html body.standalone-view .article-card .content li,
    html body.standalone-view .article-card .content div,
    html body.standalone-view .article-card .content span {
        color: #1e293b !important;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
        line-height: 1.8 !important;
    }

    html body.standalone-view .article-card .content p {
        margin-bottom: 1em !important;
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

    /* ============================================
       RIGHT UTILITY SIDEBAR
       ============================================ */
    html body.standalone-view .lf-standalone-sidebar {
        position: sticky !important;
        top: 82px !important;
        display: flex !important;
        flex-direction: column !important;
        gap: 16px !important;
    }

    html body.standalone-view .lf-side-card {
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 14px !important;
        padding: 18px !important;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04) !important;
    }

    html body.standalone-view .lf-side-card-title {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif !important;
        font-size: 12px !important;
        font-weight: 800 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.07em !important;
        color: #64748b !important;
        margin: 0 0 12px 0 !important;
        display: flex !important;
        align-items: center !important;
        gap: 7px !important;
    }

    html body.standalone-view .lf-side-card-title i {
        color: #0f766e !important;
    }

    html body.standalone-view .lf-meta-list {
        display: flex !important;
        flex-direction: column !important;
        gap: 10px !important;
        margin-bottom: 16px !important;
    }

    html body.standalone-view .lf-meta-item {
        display: flex !important;
        flex-direction: column !important;
        gap: 2px !important;
        padding-bottom: 9px !important;
        border-bottom: 1px solid #f1f5f9 !important;
    }

    html body.standalone-view .lf-meta-item:last-child {
        border-bottom: none !important;
        padding-bottom: 0 !important;
    }

    html body.standalone-view .lf-meta-label {
        font-size: 11px !important;
        font-weight: 600 !important;
        color: #64748b !important;
        text-transform: uppercase !important;
        letter-spacing: 0.04em !important;
    }

    html body.standalone-view .lf-meta-value {
        font-size: 13px !important;
        font-weight: 600 !important;
        color: #0f172a !important;
        line-height: 1.4 !important;
        word-break: break-word !important;
    }

    html body.standalone-view .lf-side-btn-primary {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 8px !important;
        width: 100% !important;
        padding: 10px 14px !important;
        border-radius: 10px !important;
        background: #161925 !important;
        border: 1px solid #161925 !important;
        color: #ffffff !important;
        font-size: 13px !important;
        font-weight: 700 !important;
        text-decoration: none !important;
        transition: background-color 0.15s ease, border-color 0.15s ease !important;
        margin-bottom: 10px !important;
    }

    html body.standalone-view .lf-side-btn-primary:hover {
        background: #0f766e !important;
        border-color: #0f766e !important;
        color: #ffffff !important;
    }

    html body.standalone-view .lf-side-actions-row {
        display: grid !important;
        grid-template-columns: 1fr !important;
        gap: 8px !important;
    }

    html body.standalone-view .lf-side-btn-outline {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 6px !important;
        padding: 8px 10px !important;
        border-radius: 9px !important;
        background: #f8fafc !important;
        border: 1px solid #e2e8f0 !important;
        color: #334155 !important;
        font-size: 12.5px !important;
        font-weight: 600 !important;
        cursor: pointer !important;
        transition: all 0.15s ease !important;
        font-family: 'Inter', sans-serif !important;
    }

    html body.standalone-view .lf-side-btn-outline:hover {
        background: #f0fdfa !important;
        border-color: #0f766e !important;
        color: #0f766e !important;
    }

    /* Reading Comfort Controls */
    html body.standalone-view .lf-font-controls {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        background: #f8fafc !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 10px !important;
        padding: 4px !important;
        margin-bottom: 12px !important;
    }

    html body.standalone-view .lf-font-btn {
        flex: 1 1 0 !important;
        height: 34px !important;
        border: none !important;
        background: transparent !important;
        color: #0f172a !important;
        font-size: 13px !important;
        font-weight: 700 !important;
        border-radius: 7px !important;
        cursor: pointer !important;
        transition: background-color 0.15s ease, color 0.15s ease !important;
        font-family: 'Inter', sans-serif !important;
    }

    html body.standalone-view .lf-font-btn:hover {
        background: #ffffff !important;
        color: #0f766e !important;
    }

    html body.standalone-view .lf-font-indicator {
        min-width: 56px !important;
        text-align: center !important;
        font-size: 12px !important;
        font-weight: 700 !important;
        color: #0f766e !important;
    }

    html body.standalone-view .lf-side-hint {
        font-size: 12px !important;
        line-height: 1.55 !important;
        color: #64748b !important;
        margin: 0 !important;
    }

    html body.standalone-view .lf-side-hint kbd {
        background: #f1f5f9 !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 4px !important;
        padding: 1px 5px !important;
        font-size: 11px !important;
        font-weight: 600 !important;
        color: #0f172a !important;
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

    /* Tablet Collapse (<= 980px) */
    @media (max-width: 980px) {
        html body.standalone-view .lf-standalone-shell {
            padding: 16px 18px 40px !important;
        }

        html body.standalone-view .lf-standalone-grid {
            grid-template-columns: 1fr !important;
            gap: 16px !important;
        }

        html body.standalone-view .lf-standalone-sidebar {
            position: static !important;
        }
    }

    /* Mobile Fixed Header & Compact Layout (<= 768px) */
    @media (max-width: 768px) {
        html,
        html body.standalone-view {
            overflow-x: clip !important;
        }

        html body.standalone-view {
            padding-top: 101px !important;
        }

        html body.standalone-view nav.content-nav {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            width: 100% !important;
            z-index: 1000 !important;
            padding: 0 12px !important;
        }

        html body.standalone-view .content-nav-inner {
            height: 52px !important;
            gap: 8px !important;
        }

        html body.standalone-view .lf-standalone-shell {
            padding: 12px 12px 36px !important;
        }

        html body.standalone-view .lf-standalone-topbar {
            position: fixed !important;
            top: 53px !important;
            left: 0 !important;
            right: 0 !important;
            width: 100% !important;
            z-index: 990 !important;
            background: #f8fafc !important;
            border-bottom: 1px solid #e2e8f0 !important;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04) !important;
            padding: 8px 12px !important;
            margin-bottom: 0 !important;
            flex-wrap: nowrap !important;
            align-items: flex-start !important;
            justify-content: space-between !important;
            gap: 8px !important;
            box-sizing: border-box !important;
        }

        html body.standalone-view .lf-label-desktop {
            display: none !important;
        }

        html body.standalone-view .lf-label-mobile {
            display: inline !important;
        }

        html body.standalone-view .content-back-search {
            font-size: 12px !important;
            padding: 6px 9px !important;
            white-space: nowrap !important;
            flex-shrink: 0 !important;
            height: 34px !important;
        }

        html body.standalone-view .lf-topbar-open-act {
            display: none !important;
        }

        html body.standalone-view .lf-mobile-search-slot {
            display: block !important;
            flex: 1 1 auto !important;
            min-width: 0 !important;
        }

        html body.standalone-view #lfMobileSearchSlot .content-nav-search {
            display: block !important;
            width: 100% !important;
            max-width: none !important;
            position: relative !important;
            margin: 0 !important;
        }

        html body.standalone-view #lfMobileSearchSlot .content-nav-search-icon {
            left: 10px !important;
            top: 17px !important;
            transform: translateY(-50%) !important;
            font-size: 12px !important;
        }

        html body.standalone-view #lfMobileSearchSlot .content-nav-search-input {
            height: 34px !important;
            padding: 6px 10px 6px 30px !important;
            font-size: 13px !important;
            border-radius: 9px !important;
            background: #ffffff !important;
        }

        /* Place match count & prev/next/clear neatly underneath the input so typed text is never clipped */
        html body.standalone-view #lfMobileSearchSlot .content-search-tools {
            position: static !important;
            top: auto !important;
            right: auto !important;
            transform: none !important;
            width: 100% !important;
            margin-top: 6px !important;
            padding: 3px 6px !important;
            border-radius: 8px !important;
            justify-content: space-between !important;
            align-items: center !important;
            gap: 4px !important;
            box-sizing: border-box !important;
        }

        html body.standalone-view #lfMobileSearchSlot .content-search-count {
            font-size: 11px !important;
            padding: 0 4px !important;
            margin-right: auto !important;
            white-space: nowrap !important;
        }

        html body.standalone-view #lfMobileSearchSlot .content-search-btn {
            width: 24px !important;
            height: 24px !important;
            font-size: 11px !important;
            border-radius: 6px !important;
        }

        html body.standalone-view #lfMobileSearchSlot .content-search-dropdown {
            position: fixed !important;
            top: var(--lf-mobile-dropdown-top, 106px) !important;
            left: 12px !important;
            right: 12px !important;
            width: auto !important;
            max-height: 60vh !important;
            z-index: 1050 !important;
        }

        html body.standalone-view .lf-topbar-right {
            gap: 6px !important;
            flex-shrink: 0 !important;
        }

        /* Premium Mobile Right Toggle Pill */
        html body.standalone-view .lf-mobile-tools-toggle {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 5px !important;
            height: 34px !important;
            padding: 0 10px !important;
            border-radius: 9px !important;
            background: #161925 !important;
            border: 1px solid #161925 !important;
            color: #ffffff !important;
            font-size: 12px !important;
            font-weight: 600 !important;
            font-family: 'Inter', sans-serif !important;
            white-space: nowrap !important;
            cursor: pointer !important;
            box-shadow: 0 2px 6px rgba(22, 25, 37, 0.16) !important;
            transition: background-color 0.18s ease, border-color 0.18s ease, transform 0.15s ease !important;
        }

        html body.standalone-view .lf-mobile-tools-toggle:active {
            transform: scale(0.97) !important;
        }

        html body.standalone-view .lf-mobile-tools-toggle[aria-expanded="true"] {
            background: #0f766e !important;
            border-color: #0f766e !important;
        }

        /* Slide-Over Backdrop */
        html body.standalone-view .lf-drawer-backdrop {
            display: block !important;
            position: fixed !important;
            inset: 0 !important;
            background: rgba(15, 23, 42, 0.48) !important;
            backdrop-filter: blur(2px) !important;
            -webkit-backdrop-filter: blur(2px) !important;
            z-index: 1090 !important;
            opacity: 0 !important;
            visibility: hidden !important;
            pointer-events: none !important;
            transition: opacity 0.24s ease, visibility 0.24s ease !important;
        }

        html body.standalone-view .lf-drawer-backdrop.is-open {
            opacity: 1 !important;
            visibility: visible !important;
            pointer-events: auto !important;
        }

        /* Premium Right Slide-Over Drawer for Document Details & Reading Comfort */
        html body.standalone-view .lf-standalone-sidebar {
            position: fixed !important;
            top: 0 !important;
            right: 0 !important;
            bottom: 0 !important;
            width: min(320px, 86vw) !important;
            max-width: 100vw !important;
            z-index: 1100 !important;
            background: #f8fafc !important;
            border-left: 1px solid #e2e8f0 !important;
            box-shadow: -12px 0 36px rgba(15, 23, 42, 0.18) !important;
            display: flex !important;
            flex-direction: column !important;
            gap: 0 !important;
            padding: 0 !important;
            transform: translateX(100%) !important;
            visibility: hidden !important;
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), visibility 0.28s ease !important;
            overflow: hidden !important;
        }

        html body.standalone-view .lf-standalone-sidebar.is-open {
            transform: translateX(0) !important;
            visibility: visible !important;
        }

        html body.standalone-view .lf-drawer-header {
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            padding: 14px 16px !important;
            background: #ffffff !important;
            border-bottom: 1px solid #e2e8f0 !important;
            flex-shrink: 0 !important;
        }

        html body.standalone-view .lf-drawer-header-title {
            display: inline-flex !important;
            align-items: center !important;
            gap: 9px !important;
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif !important;
            font-size: 14.5px !important;
            font-weight: 800 !important;
            color: #0f172a !important;
            letter-spacing: -0.01em !important;
        }

        html body.standalone-view .lf-drawer-header-icon {
            width: 28px !important;
            height: 28px !important;
            border-radius: 8px !important;
            background: #f0fdfa !important;
            border: 1px solid #ccfbf1 !important;
            color: #0f766e !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            font-size: 12.5px !important;
        }

        html body.standalone-view .lf-drawer-close {
            width: 32px !important;
            height: 32px !important;
            border-radius: 8px !important;
            background: #f8fafc !important;
            border: 1px solid #e2e8f0 !important;
            color: #475569 !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            font-size: 14px !important;
            cursor: pointer !important;
            transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease !important;
        }

        html body.standalone-view .lf-drawer-close:hover {
            background: #f0fdfa !important;
            border-color: #0f766e !important;
            color: #0f766e !important;
        }

        html body.standalone-view .lf-drawer-body {
            flex: 1 1 auto !important;
            overflow-y: auto !important;
            -webkit-overflow-scrolling: touch !important;
            padding: 14px !important;
            gap: 12px !important;
        }

        html body.standalone-view .lf-doc-sheet {
            border-radius: 12px !important;
        }

        html body.standalone-view .content-meta-header {
            padding: 16px 15px !important;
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
        }

        html body.standalone-view .content-section-title {
            margin-top: 11px !important;
            padding-top: 10px !important;
            border-top: 1px solid #e2e8f0 !important;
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

        html body.standalone-view .article-card {
            padding: 18px 15px 22px !important;
        }

        html body.standalone-view .lf-side-card {
            padding: 15px !important;
            border-radius: 12px !important;
        }
    }

    @media print {
        html body.standalone-view nav.content-nav,
        html body.standalone-view .lf-standalone-topbar,
        html body.standalone-view .lf-standalone-sidebar,
        html body.standalone-view .back-to-top-btn,
        html body.standalone-view .content-act-bookmark {
            display: none !important;
        }

        html body.standalone-view {
            padding-top: 0 !important;
            background: #ffffff !important;
        }

        html body.standalone-view .lf-standalone-shell {
            padding: 0 !important;
            max-width: 100% !important;
        }

        html body.standalone-view .lf-standalone-grid {
            display: block !important;
        }

        html body.standalone-view .lf-doc-sheet {
            border: none !important;
            box-shadow: none !important;
        }
    }
</style>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var root = document.documentElement;
        var decBtn = document.getElementById('lfFontDecrease');
        var incBtn = document.getElementById('lfFontIncrease');
        var ind = document.getElementById('lfFontIndicator');
        var baseSize = 15.5;
        var savedScale = parseFloat(localStorage.getItem('lf_standalone_font_scale') || '1');
        var scale = isNaN(savedScale) ? 1 : Math.min(1.4, Math.max(0.85, savedScale));

        function applyScale() {
            root.style.setProperty('--lf-reader-font-size', (baseSize * scale).toFixed(2) + 'px');
            if (ind) ind.textContent = Math.round(scale * 100) + '%';
        }
        applyScale();

        if (decBtn) {
            decBtn.addEventListener('click', function () {
                scale = Math.max(0.85, Math.round((scale - 0.1) * 100) / 100);
                localStorage.setItem('lf_standalone_font_scale', String(scale));
                applyScale();
            });
        }
        if (incBtn) {
            incBtn.addEventListener('click', function () {
                scale = Math.min(1.4, Math.round((scale + 0.1) * 100) / 100);
                localStorage.setItem('lf_standalone_font_scale', String(scale));
                applyScale();
            });
        }

        var copyBtn = document.getElementById('lfCopyCitationBtn');
        if (copyBtn) {
            var copyLabel = copyBtn.querySelector('span');
            var origLabel = copyLabel ? copyLabel.textContent : 'Copy Cite';
            var copyResetTimer = null;
            copyBtn.addEventListener('click', function () {
                var text = window.location.href;
                var done = function () {
                    if (copyLabel) {
                        copyLabel.textContent = 'Link Copied!';
                        if (copyResetTimer) clearTimeout(copyResetTimer);
                        copyResetTimer = setTimeout(function () { copyLabel.textContent = origLabel; }, 1600);
                    }
                };
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(text).then(done).catch(done);
                } else {
                    var ta = document.createElement('textarea');
                    ta.value = text;
                    document.body.appendChild(ta);
                    ta.select();
                    try { document.execCommand('copy'); } catch (e) {}
                    document.body.removeChild(ta);
                    done();
                }
            });
        }

        /* Mobile Document Tools Slide-Over Drawer */
        var toolsToggle = document.getElementById('lfMobileToolsToggle');
        var drawer = document.getElementById('lfStandaloneSidebar');
        var backdrop = document.getElementById('lfDrawerBackdrop');
        var closeBtn = document.getElementById('lfDrawerClose');

        function setDrawerOpen(open) {
            if (!drawer || !backdrop || !toolsToggle) return;
            drawer.classList.toggle('is-open', open);
            backdrop.classList.toggle('is-open', open);
            toolsToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            document.body.style.overflow = open ? 'hidden' : '';
        }

        if (toolsToggle && drawer && backdrop) {
            toolsToggle.addEventListener('click', function () {
                setDrawerOpen(!drawer.classList.contains('is-open'));
            });
            backdrop.addEventListener('click', function () {
                setDrawerOpen(false);
            });
            if (closeBtn) {
                closeBtn.addEventListener('click', function () {
                    setDrawerOpen(false);
                });
            }
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && drawer.classList.contains('is-open')) {
                    setDrawerOpen(false);
                }
            });
            window.addEventListener('resize', function () {
                if (window.innerWidth > 768 && drawer.classList.contains('is-open')) {
                    setDrawerOpen(false);
                }
            });
        }

        /* Relocate live search box into mobile fixed topbar (<= 768px) and back to navbar on desktop */
        var searchBox = document.querySelector('.content-nav-search');
        var navInner = document.querySelector('.content-nav-inner');
        var navActions = document.querySelector('.content-nav-actions');
        var mobileSearchSlot = document.getElementById('lfMobileSearchSlot');

        var mobileTopbar = document.querySelector('.lf-standalone-topbar');
        var searchToolsEl = document.getElementById('contentSearchTools');

        function syncMobileTopOffset() {
            if (!mobileTopbar) return;
            if (window.innerWidth <= 768) {
                var offset = 53 + mobileTopbar.offsetHeight;
                document.body.style.setProperty('padding-top', offset + 'px', 'important');
                root.style.setProperty('--lf-mobile-dropdown-top', (offset + 4) + 'px');
            } else {
                document.body.style.removeProperty('padding-top');
            }
        }

        function syncSearchPlacement() {
            if (!searchBox || !navInner || !mobileSearchSlot) return;
            if (window.innerWidth <= 768) {
                if (searchBox.parentNode !== mobileSearchSlot) {
                    mobileSearchSlot.appendChild(searchBox);
                }
            } else {
                if (searchBox.parentNode !== navInner) {
                    if (navActions && navActions.parentNode === navInner) {
                        navInner.insertBefore(searchBox, navActions);
                    } else {
                        navInner.appendChild(searchBox);
                    }
                }
            }
            syncMobileTopOffset();
        }
        syncSearchPlacement();
        window.addEventListener('resize', syncSearchPlacement);

        if (mobileTopbar && typeof ResizeObserver !== 'undefined') {
            new ResizeObserver(syncMobileTopOffset).observe(mobileTopbar);
        }
        if (searchToolsEl && typeof MutationObserver !== 'undefined') {
            new MutationObserver(syncMobileTopOffset).observe(searchToolsEl, { attributes: true, attributeFilter: ['style', 'class'] });
        }
    });
</script>

@include('partials._global_dark_theme_sync')
