<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
<style id="lf-constitution-directory-theme">
    /* ============================================
       NEW SOLID-COLOR LEGALS FORUM UI
       (WORLD & CONTINENT CONSTITUTIONS DIRECTORY)
       ============================================ */
    :root {
        --ink-900: #161925;
        --surface-white: #ffffff;
        --surface-muted: #f8fafc;
        --border-color: #e2e8f0;
        --border-input: #cbd5e1;
        --brand-primary: #0f766e;
        --brand-primary-hover: #0d645d;
        --brand-tint: #f0fdfa;
        --brand-tint-border: #ccfbf1;
        --text-primary: #0f172a;
        --text-secondary: #475569;
        --text-muted: #64748b;
        --font: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        --font-display: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    }

    html, body {
        background-color: var(--lf-textile-color, #e4ecef) !important;
        background-image: var(--lf-textile-image) !important;
        color: #0f172a !important;
        font-family: var(--font) !important;
        -webkit-font-smoothing: antialiased;
    }

    body {
        padding-top: 84px !important;
        padding-bottom: 64px !important;
    }

    /* Remove fixed-navbar top offset when embedded inside the Dashboard iframe */
    html.is-embedded body,
    body.is-embedded {
        padding-top: 18px !important;
    }

    html.is-embedded body > .container,
    html.is-embedded body > .container-fluid,
    html.is-embedded body .main-wrapper-scrollable > .container-fluid,
    body.is-embedded > .container,
    body.is-embedded > .container-fluid,
    body.is-embedded .main-wrapper-scrollable > .container-fluid {
        margin-top: 0 !important;
        padding-top: 8px !important;
    }

    /* Solid White Fixed Navbar */
    html body nav#mainNav.nav-wrap {
        background: #ffffff !important;
        border-bottom: 1px solid #e2e8f0 !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04) !important;
        height: auto !important;
    }

    html body nav#mainNav .nav-inner {
        max-width: 1280px !important;
        padding: 13px 28px !important;
    }

    html body nav#mainNav .nav-logo {
        display: inline-flex !important;
        align-items: center !important;
        gap: 11px !important;
        padding: 0 !important;
    }

    html body nav#mainNav .nav-logo:hover {
        transform: none !important;
    }

    html body nav#mainNav .nav-logo-text {
        font-family: var(--font-display) !important;
        font-size: 18px !important;
        font-weight: 800 !important;
        color: #0f172a !important;
        background: none !important;
        -webkit-background-clip: initial !important;
        -webkit-text-fill-color: #0f172a !important;
        letter-spacing: -0.02em !important;
    }

    html body nav#mainNav .nav-menu-links-premium a,
    html body nav#mainNav .nav-menu-links-premium .nav-link-btn {
        color: #0f172a !important;
        font-size: 13.5px !important;
        font-weight: 600 !important;
        background: transparent !important;
        border: 1px solid transparent !important;
        box-shadow: none !important;
        padding: 8px 13px !important;
        border-radius: 8px !important;
    }

    html body nav#mainNav .nav-menu-links-premium a:hover,
    html body nav#mainNav .nav-menu-links-premium .nav-link-btn:hover {
        color: #0f766e !important;
        background: #f1f5f9 !important;
    }

    html body nav#mainNav .nav-link-btn.active,
    html body nav#mainNav .nav-link-dropdown.active > .nav-link-btn {
        color: #0f766e !important;
        background: #e6f4f1 !important;
        border: 1px solid #cceae4 !important;
        box-shadow: none !important;
    }

    html body nav#mainNav .nav-dropdown-menu,
    html body nav#mainNav .nav-sub-dropdown-menu {
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        box-shadow: 0 14px 36px rgba(15, 23, 42, 0.12) !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
    }

    html body nav#mainNav .nav-dropdown-menu a,
    html body nav#mainNav .nav-sub-dropdown-trigger,
    html body nav#mainNav .nav-sub-dropdown-menu a {
        color: #334155 !important;
    }

    html body nav#mainNav .nav-dropdown-menu a:hover,
    html body nav#mainNav .nav-sub-dropdown-menu a:hover {
        color: #0f172a !important;
        background: #f1f5f9 !important;
    }

    html body nav#mainNav .nav-dropdown-divider {
        background: #e2e8f0 !important;
    }

    html body nav#mainNav .nav-auth .btn-login {
        color: #0f172a !important;
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 8px !important;
        padding: 8px 15px !important;
        font-size: 13.5px !important;
        font-weight: 600 !important;
        box-shadow: none !important;
    }

    html body nav#mainNav .nav-auth .btn-login:hover {
        background: #f8fafc !important;
        border-color: #cbd5e1 !important;
    }

    html body nav#mainNav .nav-auth .btn-signup {
        background: #161925 !important;
        color: #ffffff !important;
        border: 1px solid #161925 !important;
        border-radius: 8px !important;
        padding: 8px 16px !important;
        font-size: 13.5px !important;
        font-weight: 600 !important;
        box-shadow: none !important;
    }

    html body nav#mainNav .nav-auth .btn-signup:hover {
        background: #0f766e !important;
        border-color: #0f766e !important;
        transform: none !important;
    }

    html body nav#mainNav .nav-user-btn {
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        color: #0f172a !important;
        font-weight: 600 !important;
    }

    html body nav#mainNav .nav-user-btn i {
        color: #0f766e !important;
    }

    html body nav#mainNav .nav-mobile-toggle {
        background: transparent !important;
        border: none !important;
        color: #0f172a !important;
        font-size: 22px !important;
        width: auto !important;
        height: auto !important;
        padding: 6px 8px !important;
        border-radius: 8px !important;
    }

    html body #mobileNav.mobile-nav-panel {
        background: #ffffff !important;
        border-left: 1px solid #e2e8f0 !important;
        color: #0f172a !important;
    }

    html body #mobileNav.mobile-nav-panel a,
    html body #mobileNav.mobile-nav-panel button {
        color: #334155 !important;
    }

    html body #mobileNav.mobile-nav-panel .mobile-nav-close {
        background: #f1f5f9 !important;
        color: #0f172a !important;
        border: 1px solid #e2e8f0 !important;
    }

    /* Page Header */
    html body h1.page-title {
        font-family: var(--font-display) !important;
        font-size: 2rem !important;
        font-weight: 800 !important;
        letter-spacing: -0.025em !important;
        color: #0f172a !important;
        background: none !important;
        -webkit-background-clip: initial !important;
        -webkit-text-fill-color: #0f172a !important;
        margin-bottom: 6px !important;
    }

    html body p.page-subtitle {
        color: #475569 !important;
        font-size: 14.5px !important;
        line-height: 1.6 !important;
    }

    /* Continent Filter Tabs */
    html body .nav-underline-premium {
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 12px !important;
        padding: 6px !important;
        margin-bottom: 20px !important;
        display: flex !important;
        flex-wrap: wrap !important;
        gap: 6px !important;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04) !important;
    }

    html body .nav-underline-premium a.nav-link-premium {
        color: #475569 !important;
        background: transparent !important;
        border: 1px solid transparent !important;
        border-radius: 9px !important;
        padding: 8px 14px !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        box-shadow: none !important;
        transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease !important;
    }

    html body .nav-underline-premium a.nav-link-premium:hover {
        background: #f1f5f9 !important;
        color: #0f172a !important;
    }

    html body .nav-underline-premium a.nav-link-premium.active {
        background: #0f766e !important;
        border-color: #0f766e !important;
        color: #ffffff !important;
        box-shadow: none !important;
    }

    /* Main Constitutions Table Card */
    html body .premium-card {
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 16px !important;
        padding: 24px !important;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05) !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
    }

    html body .table-loading-overlay {
        background: rgba(255, 255, 255, 0.8) !important;
        border-radius: 16px !important;
    }

    html body .spinner-dot {
        background: #0f766e !important;
    }

    html body .dataTables_wrapper {
        color: #334155 !important;
        font-family: var(--font) !important;
    }

    html body .dataTables_wrapper .dataTables_length,
    html body .dataTables_wrapper .dataTables_filter {
        color: #475569 !important;
        font-size: 13px !important;
        font-weight: 500 !important;
        margin-bottom: 16px !important;
    }

    html body .dataTables_wrapper .dataTables_length select {
        background: #f8fafc !important;
        border: 1px solid #cbd5e1 !important;
        color: #0f172a !important;
        border-radius: 8px !important;
        padding: 5px 10px !important;
        margin: 0 6px !important;
        font-weight: 600 !important;
        outline: none !important;
    }

    html body .dataTables_wrapper .dataTables_filter input {
        background: #f8fafc !important;
        border: 1px solid #cbd5e1 !important;
        color: #0f172a !important;
        border-radius: 9px !important;
        padding: 7px 12px !important;
        margin-left: 8px !important;
        min-width: 220px !important;
        font-size: 13px !important;
        outline: none !important;
        transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease !important;
    }

    html body .dataTables_wrapper .dataTables_filter input:focus,
    html body .dataTables_wrapper .dataTables_length select:focus {
        background: #ffffff !important;
        border-color: #0f766e !important;
        box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.14) !important;
    }

    html body .table-responsive {
        border: none !important;
        margin: 0 !important;
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch !important;
    }

    html body table.dataTable,
    html body table#datatable,
    html body #datatable.table {
        width: 100% !important;
        background: #ffffff !important;
        background-color: #ffffff !important;
        color: #0f172a !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 12px !important;
        border-collapse: separate !important;
        border-spacing: 0 !important;
        overflow: hidden !important;
        margin: 0 0 16px 0 !important;
        box-sizing: border-box !important;
    }

    html body table.dataTable thead th,
    html body table#datatable thead th,
    html body table#datatable th {
        background: #f8fafc !important;
        background-color: #f8fafc !important;
        color: #475569 !important;
        font-family: var(--font) !important;
        font-size: 11px !important;
        font-weight: 700 !important;
        letter-spacing: 0.05em !important;
        text-transform: uppercase !important;
        padding: 13px 16px !important;
        border-bottom: 1px solid #e2e8f0 !important;
        border-top: none !important;
    }

    html body table.dataTable tbody tr,
    html body table.dataTable tbody tr.odd,
    html body table.dataTable tbody tr.even,
    html body table#datatable tbody tr,
    html body table#datatable tbody tr.odd,
    html body table#datatable tbody tr.even {
        background: #ffffff !important;
        background-color: #ffffff !important;
        color: #334155 !important;
        transition: background-color 0.12s ease !important;
    }

    html body table.dataTable tbody tr.even,
    html body table#datatable tbody tr.even {
        background: #f8fafc !important;
        background-color: #f8fafc !important;
    }

    html body table.dataTable tbody td,
    html body table#datatable tbody td,
    html body table#datatable td,
    html body table#datatable tbody tr.odd td,
    html body table#datatable tbody tr.even td {
        background: transparent !important;
        background-color: transparent !important;
        border-top: 1px solid #f1f5f9 !important;
        border-bottom: none !important;
        padding: 13px 16px !important;
        color: #334155 !important;
        font-family: var(--font) !important;
        font-size: 13.5px !important;
        vertical-align: middle !important;
    }

    html body table.dataTable tbody tr:hover,
    html body table.dataTable tbody tr:hover td,
    html body table#datatable tbody tr:hover,
    html body table#datatable tbody tr:hover td,
    html body table#datatable.table-hover tbody tr:hover,
    html body table#datatable.table-hover tbody tr:hover td {
        background: #f0fdfa !important;
        background-color: #f0fdfa !important;
        color: #0f172a !important;
    }

    html body table.dataTable tbody td:first-child,
    html body table#datatable tbody td:first-child,
    html body table#datatable tbody tr:hover td:first-child {
        font-weight: 600 !important;
        color: #0f172a !important;
        white-space: normal !important;
    }

    html body table.dataTable tbody td:last-child,
    html body table#datatable tbody td:last-child,
    html body table#datatable tbody tr:hover td:last-child {
        font-weight: 600 !important;
        color: #64748b !important;
        font-variant-numeric: tabular-nums !important;
        white-space: nowrap !important;
    }

    html body table.dataTable tbody a,
    html body table#datatable tbody a,
    html body table#datatable td a {
        color: #0f766e !important;
        font-weight: 600 !important;
        font-size: 13.5px !important;
        text-decoration: none !important;
    }

    html body table.dataTable tbody a:hover,
    html body table#datatable tbody a:hover,
    html body table#datatable td a:hover {
        color: #0d645d !important;
        text-decoration: underline !important;
    }

    /* Light-mode scrollbars */
    ::-webkit-scrollbar-track {
        background: #f1f5f9 !important;
    }
    ::-webkit-scrollbar-thumb {
        background: #cbd5e1 !important;
    }
    ::-webkit-scrollbar-thumb:hover {
        background: #94a3b8 !important;
    }

    html body .dataTables_wrapper .dataTables_info {
        color: #64748b !important;
        font-size: 12.5px !important;
        padding-top: 10px !important;
    }

    html body .dataTables_wrapper .dataTables_paginate {
        padding-top: 8px !important;
        display: flex !important;
        align-items: center !important;
        gap: 4px !important;
        flex-wrap: wrap !important;
        justify-content: flex-end !important;
    }

    html body .dataTables_wrapper .dataTables_paginate .paginate_button {
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        color: #334155 !important;
        border-radius: 7px !important;
        padding: 5px 11px !important;
        font-size: 12.5px !important;
        font-weight: 600 !important;
        margin: 0 !important;
        cursor: pointer !important;
        transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease !important;
    }

    html body .dataTables_wrapper .dataTables_paginate .paginate_button:hover:not(.disabled):not(.current) {
        background: #f0fdfa !important;
        border-color: #0f766e !important;
        color: #0f766e !important;
    }

    html body .dataTables_wrapper .dataTables_paginate .paginate_button.current,
    html body .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
        background: #161925 !important;
        border-color: #161925 !important;
        color: #ffffff !important;
    }

    html body .dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
        opacity: 0.45 !important;
        cursor: not-allowed !important;
    }

    /* Right Sidebar Cards (Advertise + Daily Feed) */
    html body .premium-placeholder-ad {
        background: #ffffff !important;
        border: 1px dashed #cbd5e1 !important;
        border-radius: 14px !important;
        padding: 22px 18px !important;
        box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04) !important;
        text-align: center !important;
    }

    html body .premium-placeholder-ad .placeholder-icon {
        width: 48px !important;
        height: 48px !important;
        border-radius: 12px !important;
        background: #f0fdfa !important;
        border: 1px solid #ccfbf1 !important;
        margin: 0 auto 12px !important;
    }

    html body .premium-placeholder-ad .placeholder-icon i {
        color: #0f766e !important;
        font-size: 20px !important;
    }

    html body .premium-placeholder-ad h5 {
        color: #0f172a !important;
        font-family: var(--font-display) !important;
        font-size: 14px !important;
        font-weight: 800 !important;
        margin-bottom: 6px !important;
    }

    html body .premium-placeholder-ad p {
        color: #475569 !important;
        font-size: 12.5px !important;
        line-height: 1.55 !important;
        margin-bottom: 16px !important;
    }

    html body .premium-placeholder-ad .btn-advertise-with-us {
        background: #161925 !important;
        border: 1px solid #161925 !important;
        color: #ffffff !important;
        border-radius: 9px !important;
        padding: 9px 14px !important;
        font-size: 12.5px !important;
        font-weight: 700 !important;
        transition: background-color 0.15s ease, border-color 0.15s ease !important;
    }

    html body .premium-placeholder-ad .btn-advertise-with-us:hover {
        background: #0f766e !important;
        border-color: #0f766e !important;
        color: #ffffff !important;
    }

    html body .lf-live-ad-card,
    html body .news-feed-card,
    html body .premium-news-feed-card,
    html body .news-feed-placeholder-ad,
    html body .col-md-3 .card {
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 14px !important;
        color: #0f172a !important;
        box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04) !important;
    }

    html body .news-feed-placeholder-ad > div:first-child {
        background: #f8fafc !important;
        border-bottom: 1px solid #e2e8f0 !important;
    }

    html body .news-feed-placeholder-ad > div:first-child i {
        color: #0f766e !important;
    }

    html body .news-feed-placeholder-ad > div:first-child span {
        color: #475569 !important;
    }

    html body .news-feed-placeholder-ad > div:first-child a:last-child {
        background: #f0fdfa !important;
        color: #0f766e !important;
        border: 1px solid #ccfbf1 !important;
    }

    html body .news-feed-placeholder-ad > div:first-child a:last-child:hover {
        background: #ccfbf1 !important;
        color: #0d645d !important;
    }

    html body .news-feed-placeholder-ad h6,
    html body .news-feed-placeholder-ad h6 a,
    html body .col-md-3 .card h5,
    html body .col-md-3 .card h6,
    html body .col-md-3 .card h6 a,
    html body .col-md-3 .card .text-white {
        color: #0f172a !important;
    }

    html body .news-feed-placeholder-ad h6 a:hover {
        color: #0f766e !important;
    }

    html body .news-feed-placeholder-ad p,
    html body .col-md-3 .card p,
    html body .col-md-3 .card small {
        color: #475569 !important;
    }

    html body .news-feed-placeholder-ad .carousel-slide > div:last-child a {
        color: #0f766e !important;
    }

    html body .news-feed-placeholder-ad .carousel-slide > div:last-child a:hover {
        color: #0d645d !important;
    }

    html body .news-feed-placeholder-ad > div:last-child:not(.slides-wrapper) {
        background: #f8fafc !important;
        border-top: 1px solid #e2e8f0 !important;
    }

    html body .news-feed-placeholder-ad .carousel-arrow {
        color: #64748b !important;
    }

    html body .news-feed-placeholder-ad .carousel-arrow:hover {
        color: #0f766e !important;
    }

    @media (max-width: 767px) {
        html body nav#mainNav .nav-inner {
            padding: 12px 16px !important;
        }
        html body h1.page-title {
            font-size: 1.55rem !important;
        }
        html body .premium-card {
            padding: 16px 14px !important;
        }
        html body .dataTables_wrapper .dataTables_filter input {
            min-width: 160px !important;
            width: 100% !important;
            margin-left: 0 !important;
            margin-top: 6px !important;
        }
        html body .nav-underline-premium {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            align-items: stretch !important;
            gap: 8px !important;
            padding: 8px !important;
            overflow: visible !important;
        }
        html body .nav-underline-premium a.nav-link-premium {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: flex-start !important;
            width: 100% !important;
            min-height: 40px !important;
            padding: 9px 11px !important;
            border-radius: 10px !important;
            background: #f8fafc !important;
            border: 1px solid #e2e8f0 !important;
            color: #475569 !important;
            font-size: 12.5px !important;
            font-weight: 600 !important;
            gap: 8px !important;
            white-space: normal !important;
            line-height: 1.25 !important;
            text-align: left !important;
        }
        html body .nav-underline-premium a.nav-link-premium i {
            margin-right: 0 !important;
            width: 15px !important;
            text-align: center !important;
            flex-shrink: 0 !important;
            color: #64748b !important;
            font-size: 12px !important;
        }
        html body .nav-underline-premium a.nav-link-premium.active {
            background: #0f766e !important;
            border-color: #0f766e !important;
            color: #ffffff !important;
            font-weight: 700 !important;
        }
        html body .nav-underline-premium a.nav-link-premium.active i {
            color: #ffffff !important;
        }
    }
</style>

@include('partials._global_dark_theme_sync')
<style id="lf-datatables-mobile-controls">
    @media (max-width: 767px) {
        html body .dataTables_wrapper {
            display: flex !important;
            flex-wrap: wrap !important;
            align-items: center !important;
            column-gap: 8px !important;
            row-gap: 12px !important;
        }
        html body .dataTables_wrapper::after {
            display: none !important;
            content: none !important;
        }
        html body .dataTables_wrapper .dataTables_filter {
            order: 1 !important;
            float: none !important;
            flex: 1 1 0% !important;
            min-width: 0 !important;
            margin: 0 !important;
            text-align: left !important;
        }
        html body .dataTables_wrapper .dataTables_filter label {
            position: relative !important;
            display: flex !important;
            align-items: center !important;
            width: 100% !important;
            margin: 0 !important;
            font-size: 0 !important;
            line-height: 1 !important;
        }
        html body .dataTables_wrapper .dataTables_filter label::before {
            content: "" !important;
            position: absolute !important;
            left: 11px !important;
            top: 50% !important;
            transform: translateY(-50%) !important;
            width: 14px !important;
            height: 14px !important;
            pointer-events: none !important;
            background-color: #64748b !important;
            -webkit-mask: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='black' stroke-width='2.4' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='11' cy='11' r='8'/%3E%3Cpath d='m21 21-4.3-4.3'/%3E%3C/svg%3E") no-repeat center / contain !important;
            mask: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='black' stroke-width='2.4' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='11' cy='11' r='8'/%3E%3Cpath d='m21 21-4.3-4.3'/%3E%3C/svg%3E") no-repeat center / contain !important;
        }
        html body .dataTables_wrapper .dataTables_filter input {
            width: 100% !important;
            min-width: 0 !important;
            height: 40px !important;
            margin: 0 !important;
            padding: 0 12px 0 34px !important;
            border-radius: 10px !important;
            background: #f8fafc !important;
            border: 1px solid #cbd5e1 !important;
            color: #0f172a !important;
            font-size: 16px !important;
            font-weight: 500 !important;
            box-sizing: border-box !important;
            touch-action: manipulation !important;
        }
        html body .dataTables_wrapper .dataTables_filter input::placeholder {
            color: #94a3b8 !important;
            opacity: 1 !important;
        }
        html body .dataTables_wrapper .dataTables_length {
            order: 2 !important;
            float: none !important;
            flex: 0 0 auto !important;
            margin: 0 !important;
            text-align: right !important;
        }
        html body .dataTables_wrapper .dataTables_length label {
            display: inline-flex !important;
            align-items: center !important;
            gap: 5px !important;
            height: 40px !important;
            margin: 0 !important;
            padding: 0 8px 0 10px !important;
            border-radius: 10px !important;
            background: #f8fafc !important;
            border: 1px solid #cbd5e1 !important;
            font-size: 0 !important;
            line-height: 1 !important;
            box-sizing: border-box !important;
            transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease !important;
        }
        html body .dataTables_wrapper .dataTables_length label:focus-within {
            background: #ffffff !important;
            border-color: #0f766e !important;
            box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.14) !important;
        }
        html body .dataTables_wrapper .dataTables_length label::before {
            content: "Show" !important;
            font-size: 11px !important;
            font-weight: 700 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.04em !important;
            color: #64748b !important;
            white-space: nowrap !important;
        }
        html body .dataTables_wrapper .dataTables_length select {
            height: 30px !important;
            min-width: 44px !important;
            margin: 0 !important;
            padding: 0 4px !important;
            border: none !important;
            background: transparent !important;
            color: #0f172a !important;
            font-size: 16px !important;
            font-weight: 700 !important;
            box-shadow: none !important;
            outline: none !important;
            cursor: pointer !important;
            touch-action: manipulation !important;
        }
        html body .dataTables_wrapper table.dataTable,
        html body .dataTables_wrapper table#datatable,
        html body .dataTables_wrapper .table-responsive {
            order: 3 !important;
            flex: 0 0 100% !important;
            width: 100% !important;
        }
        html body .dataTables_wrapper .dataTables_info {
            order: 4 !important;
            float: none !important;
            flex: 0 0 100% !important;
            width: 100% !important;
            padding-top: 4px !important;
            margin: 0 !important;
            text-align: center !important;
        }
        html body .dataTables_wrapper .dataTables_paginate {
            order: 5 !important;
            float: none !important;
            flex: 0 0 100% !important;
            width: 100% !important;
            padding-top: 2px !important;
            margin: 0 !important;
            justify-content: center !important;
        }
        html body .dataTables_wrapper .dataTables_paginate .paginate_button {
            min-height: 34px !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            padding: 5px 11px !important;
        }

        /* Dark Theme Parity */
        html[data-theme="dark"] body .dataTables_wrapper .dataTables_filter label::before {
            background-color: #94a3b8 !important;
        }
        html[data-theme="dark"] body .dataTables_wrapper .dataTables_filter input {
            background: #1a2234 !important;
            border-color: #2b364f !important;
            color: #f8fafc !important;
        }
        html[data-theme="dark"] body .dataTables_wrapper .dataTables_filter input::placeholder {
            color: #64748b !important;
        }
        html[data-theme="dark"] body .dataTables_wrapper .dataTables_length label {
            background: #1a2234 !important;
            border-color: #2b364f !important;
        }
        html[data-theme="dark"] body .dataTables_wrapper .dataTables_length label:focus-within {
            background: #0f1523 !important;
            border-color: #14b8a6 !important;
            box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.2) !important;
        }
        html[data-theme="dark"] body .dataTables_wrapper .dataTables_length label::before {
            color: #94a3b8 !important;
        }
        html[data-theme="dark"] body .dataTables_wrapper .dataTables_length select {
            background: transparent !important;
            color: #f8fafc !important;
        }

        /* Stacked Mobile Cards for Constitutions Directory (Countries | Constitution Title | Year) */
        html body:not(.has-scrollable-wrapper) .premium-card .table-responsive {
            overflow-x: visible !important;
        }
        html body:not(.has-scrollable-wrapper) .premium-card table#datatable,
        html body:not(.has-scrollable-wrapper) .premium-card table#datatable.dataTable {
            display: block !important;
            width: 100% !important;
            border: none !important;
            background: transparent !important;
            background-color: transparent !important;
            overflow: visible !important;
        }
        html body:not(.has-scrollable-wrapper) .premium-card table#datatable thead {
            display: none !important;
        }
        html body:not(.has-scrollable-wrapper) .premium-card table#datatable tbody {
            display: flex !important;
            flex-direction: column !important;
            gap: 10px !important;
            width: 100% !important;
        }
        html body:not(.has-scrollable-wrapper) .premium-card table#datatable tbody tr,
        html body:not(.has-scrollable-wrapper) .premium-card table#datatable tbody tr.odd,
        html body:not(.has-scrollable-wrapper) .premium-card table#datatable tbody tr.even {
            display: grid !important;
            grid-template-columns: minmax(0, 1fr) auto !important;
            row-gap: 10px !important;
            column-gap: 10px !important;
            align-items: center !important;
            width: 100% !important;
            padding: 14px 14px 12px !important;
            background: #ffffff !important;
            background-color: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            border-left: 3.5px solid #0f766e !important;
            border-radius: 12px !important;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04) !important;
        }
        html body:not(.has-scrollable-wrapper) .premium-card table#datatable tbody tr:hover,
        html body:not(.has-scrollable-wrapper) .premium-card table#datatable.table-hover tbody tr:hover {
            background: #f0fdfa !important;
            background-color: #f0fdfa !important;
            border-color: #99f6e4 !important;
            border-left-color: #0f766e !important;
        }
        html body:not(.has-scrollable-wrapper) .premium-card table#datatable tbody tr td,
        html body:not(.has-scrollable-wrapper) .premium-card table#datatable tbody tr:hover td,
        html body:not(.has-scrollable-wrapper) .premium-card table#datatable tbody tr.odd td,
        html body:not(.has-scrollable-wrapper) .premium-card table#datatable tbody tr.even td {
            display: block !important;
            border: none !important;
            padding: 0 !important;
            background: transparent !important;
            background-color: transparent !important;
        }
        /* Row 1: Full-width Constitution Title (Col 2) */
        html body:not(.has-scrollable-wrapper) .premium-card table#datatable tbody tr td:nth-child(2):not(.dataTables_empty),
        html body:not(.has-scrollable-wrapper) .premium-card table#datatable tbody tr:hover td:nth-child(2):not(.dataTables_empty) {
            grid-row: 1 !important;
            grid-column: 1 / -1 !important;
            padding-bottom: 10px !important;
            border-bottom: 1px solid #f1f5f9 !important;
            white-space: normal !important;
            word-break: break-word !important;
            overflow-wrap: break-word !important;
            text-align: left !important;
        }
        html body:not(.has-scrollable-wrapper) .premium-card table#datatable tbody tr td:nth-child(2) a {
            display: block !important;
            font-size: 13.5px !important;
            font-weight: 700 !important;
            line-height: 1.48 !important;
            color: #0f766e !important;
            text-decoration: none !important;
        }
        /* Row 2 Left: Country (Col 1) with inline label badge */
        html body:not(.has-scrollable-wrapper) .premium-card table#datatable tbody tr td:nth-child(1):not(.dataTables_empty),
        html body:not(.has-scrollable-wrapper) .premium-card table#datatable tbody tr:hover td:nth-child(1):not(.dataTables_empty) {
            grid-row: 2 !important;
            grid-column: 1 !important;
            display: flex !important;
            align-items: center !important;
            flex-wrap: wrap !important;
            gap: 6px !important;
            font-size: 12px !important;
            font-weight: 600 !important;
            color: #475569 !important;
            white-space: normal !important;
            word-break: break-word !important;
            text-align: left !important;
        }
        html body:not(.has-scrollable-wrapper) .premium-card table#datatable tbody tr td:nth-child(1):not(.dataTables_empty)::before {
            content: "Country:";
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            border-radius: 5px;
            padding: 2px 6px;
            flex-shrink: 0;
        }
        html body:not(.has-scrollable-wrapper) .premium-card table#datatable tbody tr td:nth-child(1):empty::after {
            content: "—";
            color: #94a3b8;
        }
        /* Row 2 Right: Year pill badge (Col 3) */
        html body:not(.has-scrollable-wrapper) .premium-card table#datatable tbody tr td:nth-child(3):not(.dataTables_empty),
        html body:not(.has-scrollable-wrapper) .premium-card table#datatable tbody tr:hover td:nth-child(3):not(.dataTables_empty) {
            grid-row: 2 !important;
            grid-column: 2 !important;
            justify-self: end !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            padding: 3px 10px !important;
            border-radius: 999px !important;
            background: #f0fdfa !important;
            background-color: #f0fdfa !important;
            border: 1px solid #ccfbf1 !important;
            color: #0f766e !important;
            font-size: 11.5px !important;
            font-weight: 700 !important;
            white-space: nowrap !important;
            text-align: center !important;
        }
        /* Empty search results row */
        html body:not(.has-scrollable-wrapper) .premium-card table#datatable tbody tr td.dataTables_empty {
            grid-column: 1 / -1 !important;
            text-align: center !important;
            padding: 20px 12px !important;
            color: #64748b !important;
            font-size: 13px !important;
        }

        /* Dark Theme Parity for Mobile Constitution Cards */
        html[data-theme="dark"] body:not(.has-scrollable-wrapper) .premium-card table#datatable tbody tr,
        html[data-theme="dark"] body:not(.has-scrollable-wrapper) .premium-card table#datatable tbody tr.odd,
        html[data-theme="dark"] body:not(.has-scrollable-wrapper) .premium-card table#datatable tbody tr.even {
            background: #131926 !important;
            background-color: #131926 !important;
            border-color: #232b3e !important;
            border-left-color: #14b8a6 !important;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.35) !important;
        }
        html[data-theme="dark"] body:not(.has-scrollable-wrapper) .premium-card table#datatable tbody tr:hover,
        html[data-theme="dark"] body:not(.has-scrollable-wrapper) .premium-card table#datatable.table-hover tbody tr:hover {
            background: #1a2234 !important;
            background-color: #1a2234 !important;
            border-color: #2b364f !important;
            border-left-color: #14b8a6 !important;
        }
        html[data-theme="dark"] body:not(.has-scrollable-wrapper) .premium-card table#datatable tbody tr td:nth-child(2):not(.dataTables_empty) {
            border-bottom-color: #1f293d !important;
        }
        html[data-theme="dark"] body:not(.has-scrollable-wrapper) .premium-card table#datatable tbody tr td:nth-child(2) a {
            color: #2dd4bf !important;
        }
        html[data-theme="dark"] body:not(.has-scrollable-wrapper) .premium-card table#datatable tbody tr td:nth-child(1):not(.dataTables_empty),
        html[data-theme="dark"] body:not(.has-scrollable-wrapper) .premium-card table#datatable tbody tr:hover td:nth-child(1):not(.dataTables_empty) {
            color: #cbd5e1 !important;
        }
        html[data-theme="dark"] body:not(.has-scrollable-wrapper) .premium-card table#datatable tbody tr td:nth-child(1):not(.dataTables_empty)::before {
            background: #1a2234;
            border-color: #2b364f;
            color: #94a3b8;
        }
        html[data-theme="dark"] body:not(.has-scrollable-wrapper) .premium-card table#datatable tbody tr td:nth-child(3):not(.dataTables_empty),
        html[data-theme="dark"] body:not(.has-scrollable-wrapper) .premium-card table#datatable tbody tr:hover td:nth-child(3):not(.dataTables_empty) {
            background: rgba(20, 184, 166, 0.14) !important;
            background-color: rgba(20, 184, 166, 0.14) !important;
            border-color: rgba(20, 184, 166, 0.35) !important;
            color: #2dd4bf !important;
        }
    }
</style>
<script>
    (function () {
        function syncDataTableSearchPlaceholders() {
            document.querySelectorAll('.dataTables_filter input').forEach(function (input) {
                if (!input.getAttribute('placeholder')) {
                    input.setAttribute('placeholder', 'Search...');
                }
                if (!input.getAttribute('aria-label')) {
                    input.setAttribute('aria-label', 'Search table');
                }
            });
        }
        function bindDataTablePlaceholderHooks() {
            syncDataTableSearchPlaceholders();
            setTimeout(syncDataTableSearchPlaceholders, 150);
            if (typeof jQuery !== 'undefined') {
                jQuery(document).on('init.dt draw.dt', syncDataTableSearchPlaceholders);
            }
        }
        document.addEventListener('DOMContentLoaded', bindDataTablePlaceholderHooks);
        window.addEventListener('load', syncDataTableSearchPlaceholders);
    })();
</script>
<style id="lf-mobile-right-ad-pane-styles">
    .lf-mobile-ad-pane-handle,
    .lf-right-pane-drawer-header,
    .lf-mobile-right-pane-backdrop {
        display: none !important;
    }

    @media (max-width: 991px) {
        .lf-mobile-title-row.lf-rp-title-lg {
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            gap: 10px !important;
        }
        .lf-mobile-title-row.lf-rp-title-lg h1,
        .lf-mobile-title-row.lf-rp-title-lg h5,
        .lf-mobile-title-row.lf-rp-title-lg .page-title {
            margin-bottom: 0 !important;
            flex: 1 1 auto !important;
            min-width: 0 !important;
        }
        .lf-mobile-ad-pane-handle.lf-rp-handle-lg {
            display: inline-flex !important;
        }
        html body .main-wrapper-scrollable > .container-fluid > .row:has(#leftSidebarCol) > .col-lg-3.lf-right-pane-col.lf-rp-lg,
        html body .lf-right-pane-col.lf-rp-lg {
            position: fixed !important;
            top: 0 !important;
            right: 0 !important;
            bottom: 0 !important;
            left: auto !important;
            width: min(332px, 88vw) !important;
            max-width: min(332px, 88vw) !important;
            height: 100dvh !important;
            max-height: 100dvh !important;
            margin: 0 !important;
            padding: 0 14px 24px 14px !important;
            background: #f8fafc !important;
            border-left: 1px solid #e2e8f0 !important;
            box-shadow: -12px 0 32px rgba(15, 23, 42, 0.18) !important;
            overflow-y: auto !important;
            overflow-x: hidden !important;
            -webkit-overflow-scrolling: touch !important;
            z-index: 100050 !important;
            transform: translateX(105%) !important;
            visibility: hidden !important;
            pointer-events: none !important;
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), visibility 0.28s ease !important;
            display: block !important;
            flex: none !important;
            grid-column: auto !important;
            grid-row: auto !important;
        }
        html body .main-wrapper-scrollable > .container-fluid > .row:has(#leftSidebarCol) > .col-lg-3.lf-right-pane-col.lf-rp-lg.lf-right-pane-open,
        html body .lf-right-pane-col.lf-rp-lg.lf-right-pane-open {
            transform: translateX(0) !important;
            visibility: visible !important;
            pointer-events: auto !important;
            opacity: 1 !important;
            filter: none !important;
            backdrop-filter: none !important;
        }
        .lf-right-pane-col.lf-rp-lg > .lf-right-pane-drawer-header {
            display: flex !important;
        }
        .lf-mobile-right-pane-backdrop.lf-rp-backdrop-lg {
            display: block !important;
        }
    }

    @media (max-width: 767px) {
        .lf-mobile-title-row.lf-rp-title-md {
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            gap: 10px !important;
            margin-top: 16px !important;
            margin-bottom: 6px !important;
        }
        .lf-mobile-title-row.lf-rp-title-md h1,
        .lf-mobile-title-row.lf-rp-title-md .page-title {
            margin-bottom: 0 !important;
            flex: 1 1 auto !important;
            min-width: 0 !important;
        }
        .lf-mobile-ad-pane-handle.lf-rp-handle-md {
            display: inline-flex !important;
        }
        html body .lf-right-pane-col.lf-rp-md {
            position: fixed !important;
            top: 0 !important;
            right: 0 !important;
            bottom: 0 !important;
            left: auto !important;
            width: min(332px, 88vw) !important;
            max-width: min(332px, 88vw) !important;
            height: 100dvh !important;
            max-height: 100dvh !important;
            margin: 0 !important;
            padding: 0 14px 24px 14px !important;
            background: #f8fafc !important;
            border-left: 1px solid #e2e8f0 !important;
            box-shadow: -12px 0 32px rgba(15, 23, 42, 0.18) !important;
            overflow-y: auto !important;
            overflow-x: hidden !important;
            -webkit-overflow-scrolling: touch !important;
            z-index: 100050 !important;
            transform: translateX(105%) !important;
            visibility: hidden !important;
            pointer-events: none !important;
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), visibility 0.28s ease !important;
            display: block !important;
            flex: none !important;
        }
        html body .lf-right-pane-col.lf-rp-md.lf-right-pane-open {
            transform: translateX(0) !important;
            visibility: visible !important;
            pointer-events: auto !important;
            opacity: 1 !important;
            filter: none !important;
            backdrop-filter: none !important;
        }
        .lf-right-pane-col.lf-rp-md > .lf-right-pane-drawer-header {
            display: flex !important;
        }
        .lf-mobile-right-pane-backdrop.lf-rp-backdrop-md {
            display: block !important;
        }
    }

    .lf-mobile-ad-pane-handle {
        align-items: center !important;
        justify-content: center !important;
        gap: 6px !important;
        height: 34px !important;
        padding: 0 11px !important;
        flex-shrink: 0 !important;
        border-radius: 10px !important;
        background: #ffffff !important;
        border: 1px solid #cbd5e1 !important;
        border-right: 3px solid #0f766e !important;
        color: #0f172a !important;
        font-size: 0.78rem !important;
        font-weight: 700 !important;
        line-height: 1 !important;
        white-space: nowrap !important;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08) !important;
        cursor: pointer !important;
        transition: background-color 0.2s ease, border-color 0.2s ease, transform 0.15s ease !important;
    }
    .lf-mobile-ad-pane-handle:active {
        transform: scale(0.97);
    }
    .lf-mobile-ad-pane-handle .lf-handle-icon {
        color: #0f766e !important;
        font-size: 0.8rem !important;
    }
    .lf-mobile-ad-pane-handle .lf-handle-chevron {
        font-size: 0.68rem !important;
        color: #64748b !important;
        transition: transform 0.25s ease !important;
    }
    .lf-mobile-ad-pane-handle[aria-expanded="true"] .lf-handle-chevron {
        transform: rotate(180deg) !important;
    }

    .lf-right-pane-drawer-header {
        align-items: center !important;
        justify-content: space-between !important;
        gap: 10px !important;
        position: sticky !important;
        top: 0 !important;
        z-index: 5 !important;
        margin: 0 -14px 14px -14px !important;
        padding: 14px 14px 12px 14px !important;
        background: #ffffff !important;
        border-bottom: 1px solid #e2e8f0 !important;
    }
    .lf-right-pane-drawer-title {
        display: inline-flex !important;
        align-items: center !important;
        gap: 8px !important;
        font-size: 0.85rem !important;
        font-weight: 700 !important;
        color: #0f172a !important;
        letter-spacing: -0.01em !important;
    }
    .lf-right-pane-drawer-title i {
        color: #0f766e !important;
        font-size: 0.9rem !important;
    }
    .lf-right-pane-close-btn {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 32px !important;
        height: 32px !important;
        border-radius: 8px !important;
        border: 1px solid #e2e8f0 !important;
        background: #f8fafc !important;
        color: #334155 !important;
        cursor: pointer !important;
        font-size: 0.9rem !important;
        padding: 0 !important;
    }
    .lf-right-pane-close-btn:hover {
        background: #f1f5f9 !important;
        color: #0f172a !important;
    }

    .lf-mobile-right-pane-backdrop {
        position: fixed !important;
        inset: 0 !important;
        z-index: 100040 !important;
        background: rgba(15, 23, 42, 0.48) !important;
        backdrop-filter: blur(2px) !important;
        opacity: 0 !important;
        visibility: hidden !important;
        pointer-events: none !important;
        transition: opacity 0.25s ease, visibility 0.25s ease !important;
    }
    .lf-mobile-right-pane-backdrop.is-visible {
        opacity: 1 !important;
        visibility: visible !important;
        pointer-events: auto !important;
    }

    html[data-theme="dark"] .lf-mobile-ad-pane-handle {
        background: #1e293b !important;
        border-color: #334155 !important;
        border-right-color: #14b8a6 !important;
        color: #f8fafc !important;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.35) !important;
    }
    html[data-theme="dark"] .lf-mobile-ad-pane-handle .lf-handle-icon {
        color: #2dd4bf !important;
    }
    html[data-theme="dark"] .lf-mobile-ad-pane-handle .lf-handle-chevron {
        color: #94a3b8 !important;
    }
    @media (max-width: 991px) {
        html[data-theme="dark"] body .main-wrapper-scrollable > .container-fluid > .row:has(#leftSidebarCol) > .col-lg-3.lf-right-pane-col.lf-rp-lg,
        html[data-theme="dark"] body .lf-right-pane-col.lf-rp-lg {
            background: #0f172a !important;
            border-left-color: #1e293b !important;
            box-shadow: -12px 0 32px rgba(0, 0, 0, 0.5) !important;
        }
    }
    @media (max-width: 767px) {
        html[data-theme="dark"] body .lf-right-pane-col.lf-rp-md {
            background: #0f172a !important;
            border-left-color: #1e293b !important;
            box-shadow: -12px 0 32px rgba(0, 0, 0, 0.5) !important;
        }
    }
    html[data-theme="dark"] .lf-right-pane-drawer-header {
        background: #1e293b !important;
        border-bottom-color: #334155 !important;
    }
    html[data-theme="dark"] .lf-right-pane-drawer-title {
        color: #f8fafc !important;
    }
    html[data-theme="dark"] .lf-right-pane-drawer-title i {
        color: #2dd4bf !important;
    }
    html[data-theme="dark"] .lf-right-pane-close-btn {
        background: #334155 !important;
        border-color: #475569 !important;
        color: #f8fafc !important;
    }
    html[data-theme="dark"] .lf-right-pane-close-btn:hover {
        background: #475569 !important;
    }
</style>
<script id="lf-mobile-right-ad-pane-script">
    (function () {
        function initMobileRightAdPane() {
            var rightCol = null;
            var titleRow = null;
            var mode = null;

            // Layout A: Existing Laws / New Laws (#leftSidebarCol + .col-lg-3:last-child)
            var leftCol = document.getElementById('leftSidebarCol');
            if (leftCol) {
                var lgRow = leftCol.closest('.row');
                if (lgRow) {
                    var candidateLg = lgRow.querySelector(':scope > .col-lg-3:last-child');
                    if (candidateLg && candidateLg !== leftCol) {
                        rightCol = candidateLg;
                        titleRow = leftCol.querySelector('.premium-sidebar-card > div:first-child');
                        mode = 'lg';
                    }
                }
            }

            // Layout B: Ghana Case Laws / Constitutions (.col-md-9 with .page-title + .col-md-3)
            if (!rightCol) {
                var rows = document.querySelectorAll('.row');
                for (var i = 0; i < rows.length; i++) {
                    var row = rows[i];
                    var mdMain = row.querySelector(':scope > .col-md-9');
                    var mdSide = row.querySelector(':scope > .col-md-3');
                    if (mdMain && mdSide && mdSide.querySelector('.premium-placeholder-ad, .lf-live-ad-card, .news-feed-placeholder-ad')) {
                        var pageTitle = mdMain.querySelector('.page-title');
                        if (pageTitle && pageTitle.parentNode) {
                            var wrapper = document.createElement('div');
                            wrapper.className = 'lf-mobile-title-row lf-rp-title-md';
                            pageTitle.parentNode.insertBefore(wrapper, pageTitle);
                            wrapper.appendChild(pageTitle);
                            rightCol = mdSide;
                            titleRow = wrapper;
                            mode = 'md';
                            break;
                        }
                    }
                }
            }

            if (!rightCol || !titleRow || !mode) return;
            if (!rightCol.querySelector('.premium-placeholder-ad, .lf-live-ad-card, .news-feed-placeholder-ad')) return;
            if (rightCol.dataset.lfRightPaneReady === '1') return;
            rightCol.dataset.lfRightPaneReady = '1';

            if (!rightCol.id) {
                rightCol.id = 'lfMobileRightAdPane';
            }

            rightCol.classList.add('lf-right-pane-col', 'lf-rp-' + mode);
            if (mode === 'lg') {
                titleRow.classList.add('lf-mobile-title-row', 'lf-rp-title-lg');
            }

            // Build heading-level right-pane handle button
            var handleBtn = document.createElement('button');
            handleBtn.type = 'button';
            handleBtn.className = 'lf-mobile-ad-pane-handle lf-rp-handle-' + mode;
            handleBtn.setAttribute('aria-expanded', 'false');
            handleBtn.setAttribute('aria-controls', rightCol.id);
            handleBtn.setAttribute('aria-label', 'Open Advertise & Sponsored panel');
            handleBtn.innerHTML =
                '<i class="fas fa-bullhorn lf-handle-icon" aria-hidden="true"></i>' +
                '<span>Advertise</span>' +
                '<i class="fas fa-chevron-left lf-handle-chevron" aria-hidden="true"></i>';
            titleRow.appendChild(handleBtn);

            // Build sticky drawer header
            var drawerHeader = document.createElement('div');
            drawerHeader.className = 'lf-right-pane-drawer-header';
            drawerHeader.innerHTML =
                '<span class="lf-right-pane-drawer-title"><i class="fas fa-bullhorn" aria-hidden="true"></i>Sponsored &amp; Feed</span>' +
                '<button type="button" class="lf-right-pane-close-btn" aria-label="Close sponsored panel"><i class="fas fa-times" aria-hidden="true"></i></button>';
            rightCol.insertBefore(drawerHeader, rightCol.firstChild);

            var closeBtn = drawerHeader.querySelector('.lf-right-pane-close-btn');

            // Build backdrop
            var backdrop = document.createElement('div');
            backdrop.className = 'lf-mobile-right-pane-backdrop lf-rp-backdrop-' + mode;
            backdrop.setAttribute('aria-hidden', 'true');
            document.body.appendChild(backdrop);

            var homeAnchor = document.createComment('lf-right-pane-home');
            if (rightCol.parentNode) {
                rightCol.parentNode.insertBefore(homeAnchor, rightCol);
            }

            var maxWidth = mode === 'lg' ? 991 : 767;

            function syncRightPaneMount() {
                if (window.innerWidth <= maxWidth) {
                    if (rightCol.parentNode !== document.body) {
                        document.body.appendChild(rightCol);
                    }
                } else {
                    closePane();
                    if (homeAnchor.parentNode && rightCol.parentNode !== homeAnchor.parentNode) {
                        homeAnchor.parentNode.insertBefore(rightCol, homeAnchor.nextSibling);
                    }
                }
            }

            function openPane() {
                syncRightPaneMount();
                rightCol.classList.add('lf-right-pane-open');
                backdrop.classList.add('is-visible');
                handleBtn.setAttribute('aria-expanded', 'true');
            }

            function closePane() {
                rightCol.classList.remove('lf-right-pane-open');
                backdrop.classList.remove('is-visible');
                handleBtn.setAttribute('aria-expanded', 'false');
            }

            syncRightPaneMount();

            handleBtn.addEventListener('click', function () {
                if (rightCol.classList.contains('lf-right-pane-open')) {
                    closePane();
                } else {
                    openPane();
                }
            });

            if (closeBtn) {
                closeBtn.addEventListener('click', closePane);
            }
            backdrop.addEventListener('click', closePane);

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && rightCol.classList.contains('lf-right-pane-open')) {
                    closePane();
                }
            });

            rightCol.addEventListener('click', function (e) {
                if (e.target.closest('.btn-advertise-with-us, [onclick*="openAdvertiseModal"]')) {
                    closePane();
                }
            });

            window.addEventListener('resize', syncRightPaneMount);
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initMobileRightAdPane);
        } else {
            initMobileRightAdPane();
        }
    })();
</script>
