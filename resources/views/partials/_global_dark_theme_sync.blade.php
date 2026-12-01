{{-- Global Dark/Light Theme Sync for Constitution, Existing Laws, New Laws & Case Laws --}}
<script>
    (function () {
        function applyGlobalTheme(theme) {
            var resolved = theme === 'dark' ? 'dark' : 'light';
            document.documentElement.setAttribute('data-theme', resolved);
            document.documentElement.style.backgroundColor = resolved === 'dark' ? '#0b0f1a' : '#f8fafc';
        }
        applyGlobalTheme(localStorage.getItem('theme') || 'light');
        window.addEventListener('storage', function (e) {
            if (e.key === 'theme') {
                applyGlobalTheme(e.newValue || 'light');
            }
        });
    })();
</script>
<style id="lf-global-dark-theme-sync">
    /* ============================================
       GLOBAL DARK THEME (ACTIVE WHEN data-theme="dark")
       ============================================ */
    html[data-theme="dark"],
    html[data-theme="dark"] body,
    html[data-theme="dark"] body.standalone-view,
    html[data-theme="dark"] .workspace-body,
    html[data-theme="dark"] .reader-workspace,
    html[data-theme="dark"] .main-content-wrapper,
    html[data-theme="dark"] .main-content-area {
        background-color: #0b0f1a !important;
        background: #0b0f1a !important;
        color: #f8fafc !important;
    }

    /* Top Navbars */
    html[data-theme="dark"] nav#mainNav,
    html[data-theme="dark"] .nav-wrap,
    html[data-theme="dark"] body.standalone-view nav.content-nav,
    html[data-theme="dark"] .reading-toolbar,
    html[data-theme="dark"] .tools-drawer,
    html[data-theme="dark"] .tools-header {
        background: #131926 !important;
        background-color: #131926 !important;
        border-color: #232b3e !important;
        color: #f8fafc !important;
    }

    html[data-theme="dark"] nav#mainNav .nav-logo-text,
    html[data-theme="dark"] .content-nav-logo-text,
    html[data-theme="dark"] .tools-header,
    html[data-theme="dark"] .tools-header span {
        color: #f8fafc !important;
        -webkit-text-fill-color: #f8fafc !important;
    }

    html[data-theme="dark"] nav#mainNav .nav-menu-links-premium a,
    html[data-theme="dark"] nav#mainNav .nav-link-btn,
    html[data-theme="dark"] nav#mainNav .nav-user-btn,
    html[data-theme="dark"] .content-nav-btn-outline {
        color: #e2e8f0 !important;
    }

    html[data-theme="dark"] nav#mainNav .nav-user-btn,
    html[data-theme="dark"] .content-nav-btn-outline,
    html[data-theme="dark"] .content-back-search {
        background: #1a2234 !important;
        border-color: #2b364f !important;
        color: #f8fafc !important;
    }

    html[data-theme="dark"] nav#mainNav .nav-dropdown-menu,
    html[data-theme="dark"] nav#mainNav .nav-sub-dropdown-menu,
    html[data-theme="dark"] .view-mode-dropdown .dropdown-menu,
    html[data-theme="dark"] .content-search-dropdown {
        background: #131926 !important;
        border-color: #232b3e !important;
        box-shadow: 0 18px 40px rgba(0, 0, 0, 0.5) !important;
    }

    html[data-theme="dark"] nav#mainNav .nav-dropdown-menu a,
    html[data-theme="dark"] nav#mainNav .nav-sub-dropdown-menu a,
    html[data-theme="dark"] .view-mode-dropdown .dropdown-item {
        color: #cbd5e1 !important;
    }

    html[data-theme="dark"] nav#mainNav .nav-dropdown-menu a:hover,
    html[data-theme="dark"] nav#mainNav .nav-sub-dropdown-menu a:hover,
    html[data-theme="dark"] .view-mode-dropdown .dropdown-item:hover {
        background: rgba(20, 184, 166, 0.14) !important;
        color: #14b8a6 !important;
    }

    /* 3-Pane Readers: Welcome Card, Article Cards, Split View, Toolbar Controls, Right Drawer */
    html[data-theme="dark"] #display_content .toc-welcome,
    html[data-theme="dark"] #display_content .article-card,
    html[data-theme="dark"] #display_content .content-header-wrap,
    html[data-theme="dark"] #display_content .content-meta-header,
    html[data-theme="dark"] .split-panel,
    html[data-theme="dark"] .split-panel-header,
    html[data-theme="dark"] .split-panel-body,
    html[data-theme="dark"] .expanded-article-card,
    html[data-theme="dark"] .tool-module-card,
    html[data-theme="dark"] .notes-locked-card,
    html[data-theme="dark"] .audio-bar-floating,
    html[data-theme="dark"] .lf-doc-sheet,
    html[data-theme="dark"] .lf-side-card,
    html[data-theme="dark"] .reading-header-premium,
    html[data-theme="dark"] .case-content-card,
    html[data-theme="dark"] .constitution-content-card {
        background: #131926 !important;
        background-color: #131926 !important;
        border-color: #232b3e !important;
        color: #e2e8f0 !important;
    }

    html[data-theme="dark"] .lf-doc-sheet .content-meta-header,
    html[data-theme="dark"] .lf-welcome-feature,
    html[data-theme="dark"] .lf-font-controls,
    html[data-theme="dark"] .view-mode-option {
        background: #0f1523 !important;
        border-color: #232b3e !important;
        color: #cbd5e1 !important;
    }

    html[data-theme="dark"] #display_content .toc-welcome h5.lf-welcome-title,
    html[data-theme="dark"] #display_content .content-section-title,
    html[data-theme="dark"] .lf-doc-sheet .content-act-title,
    html[data-theme="dark"] .lf-meta-value,
    html[data-theme="dark"] .reading-header-premium h2,
    html[data-theme="dark"] .split-panel-title,
    html[data-theme="dark"] .lf-welcome-feature-title {
        color: #f8fafc !important;
    }

    html[data-theme="dark"] #display_content .toc-welcome p.lf-welcome-desc,
    html[data-theme="dark"] #display_content .content,
    html[data-theme="dark"] #display_content .content p,
    html[data-theme="dark"] #display_content .content li,
    html[data-theme="dark"] #display_content .content div,
    html[data-theme="dark"] .article-card .content,
    html[data-theme="dark"] .article-card .content p,
    html[data-theme="dark"] .article-card .content li,
    html[data-theme="dark"] .article-card .content div,
    html[data-theme="dark"] .article-card .content span,
    html[data-theme="dark"] .split-panel-body,
    html[data-theme="dark"] .split-panel-body p,
    html[data-theme="dark"] .split-panel-body li,
    html[data-theme="dark"] .lf-welcome-feature-desc {
        color: #cbd5e1 !important;
    }

    html[data-theme="dark"] .article-card .content strong,
    html[data-theme="dark"] .article-card .content b,
    html[data-theme="dark"] #display_content .content strong,
    html[data-theme="dark"] #display_content .content b {
        color: #f8fafc !important;
    }

    /* Toolbar Inputs, Buttons & Split Select */
    html[data-theme="dark"] .search-in-doc input,
    html[data-theme="dark"] .content-nav-search-input,
    html[data-theme="dark"] .split-article-select,
    html[data-theme="dark"] .split-article-select option,
    html[data-theme="dark"] .font-adjuster,
    html[data-theme="dark"] .toolbar-icon-btn,
    html[data-theme="dark"] .lf-welcome-btn-secondary,
    html[data-theme="dark"] .lf-welcome-toc-btn,
    html[data-theme="dark"] .lf-side-btn-outline,
    html[data-theme="dark"] .btn-bookmark-toggle,
    html[data-theme="dark"] .content-act-bookmark {
        background: #1a2234 !important;
        background-color: #1a2234 !important;
        border-color: #2b364f !important;
        color: #f8fafc !important;
    }

    html[data-theme="dark"] .lf-welcome-btn-primary,
    html[data-theme="dark"] .lf-side-btn-primary,
    html[data-theme="dark"] .notes-unlock-btn {
        background: #0f766e !important;
        border-color: #0f766e !important;
        color: #ffffff !important;
    }

    html[data-theme="dark"] .lf-welcome-btn-primary:hover,
    html[data-theme="dark"] .lf-side-btn-primary:hover {
        background: #14b8a6 !important;
        border-color: #14b8a6 !important;
    }

    /* Directories: Constitutions, Existing Laws, New Laws, Case Laws (#datatable + Tabs + Ads) */
    html[data-theme="dark"] body .main-wrapper-scrollable,
    html[data-theme="dark"] body .container-fluid,
    html[data-theme="dark"] body .mobile-sidebar-drawer {
        background: transparent !important;
    }

    html[data-theme="dark"] body h1.page-title,
    html[data-theme="dark"] body .section-title,
    html[data-theme="dark"] body .page-heading,
    html[data-theme="dark"] body h1,
    html[data-theme="dark"] body h2,
    html[data-theme="dark"] body h3 {
        color: #f8fafc !important;
        -webkit-text-fill-color: #f8fafc !important;
    }

    html[data-theme="dark"] body p.page-subtitle {
        color: #94a3b8 !important;
    }

    html[data-theme="dark"] body .premium-card,
    html[data-theme="dark"] body .premium-sidebar-card,
    html[data-theme="dark"] body .content-panel,
    html[data-theme="dark"] body .table-card,
    html[data-theme="dark"] body .nav-underline-premium,
    html[data-theme="dark"] body .continent-tabs {
        background: #131926 !important;
        background-color: #131926 !important;
        border-color: #232b3e !important;
        color: #f8fafc !important;
        box-shadow: 0 10px 28px rgba(0, 0, 0, 0.35) !important;
    }

    html[data-theme="dark"] body .table-loading-overlay {
        background: rgba(11, 15, 26, 0.78) !important;
    }

    html[data-theme="dark"] body .dataTables_wrapper {
        background: transparent !important;
        color: #cbd5e1 !important;
    }

    html[data-theme="dark"] body .dataTables_wrapper .dataTables_length,
    html[data-theme="dark"] body .dataTables_wrapper .dataTables_filter,
    html[data-theme="dark"] body .dataTables_wrapper .dataTables_length label,
    html[data-theme="dark"] body .dataTables_wrapper .dataTables_filter label,
    html[data-theme="dark"] body .dataTables_wrapper .dataTables_info {
        color: #94a3b8 !important;
    }

    html[data-theme="dark"] body .dataTables_wrapper .dataTables_length select,
    html[data-theme="dark"] body .dataTables_wrapper .dataTables_filter input {
        background: #1a2234 !important;
        background-color: #1a2234 !important;
        border: 1px solid #2b364f !important;
        color: #f8fafc !important;
    }

    html[data-theme="dark"] body .dataTables_wrapper .dataTables_length select option {
        background: #131926 !important;
        color: #f8fafc !important;
    }

    html[data-theme="dark"] body .dataTables_wrapper .dataTables_length select:focus,
    html[data-theme="dark"] body .dataTables_wrapper .dataTables_filter input:focus {
        background: #0f1523 !important;
        border-color: #14b8a6 !important;
        box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.2) !important;
    }

    html[data-theme="dark"] body table.dataTable,
    html[data-theme="dark"] body table#datatable,
    html[data-theme="dark"] body #datatable.table {
        background: #131926 !important;
        background-color: #131926 !important;
        border-color: #232b3e !important;
        color: #e2e8f0 !important;
    }

    html[data-theme="dark"] body table.dataTable thead th,
    html[data-theme="dark"] body table#datatable thead th,
    html[data-theme="dark"] body table#datatable th {
        background: #0f1523 !important;
        background-color: #0f1523 !important;
        color: #94a3b8 !important;
        border-bottom: 1px solid #232b3e !important;
    }

    html[data-theme="dark"] body table.dataTable tbody tr,
    html[data-theme="dark"] body table.dataTable tbody tr.odd,
    html[data-theme="dark"] body table#datatable tbody tr,
    html[data-theme="dark"] body table#datatable tbody tr.odd {
        background: #131926 !important;
        background-color: #131926 !important;
        color: #e2e8f0 !important;
    }

    html[data-theme="dark"] body table.dataTable tbody tr.even,
    html[data-theme="dark"] body table#datatable tbody tr.even {
        background: #172033 !important;
        background-color: #172033 !important;
        color: #e2e8f0 !important;
    }

    html[data-theme="dark"] body table.dataTable tbody td,
    html[data-theme="dark"] body table#datatable tbody td,
    html[data-theme="dark"] body table#datatable td,
    html[data-theme="dark"] body table#datatable tbody tr.odd td,
    html[data-theme="dark"] body table#datatable tbody tr.even td {
        background: transparent !important;
        background-color: transparent !important;
        border-top: 1px solid #1e293b !important;
        color: #cbd5e1 !important;
    }

    html[data-theme="dark"] body table.dataTable tbody td:first-child,
    html[data-theme="dark"] body table#datatable tbody td:first-child,
    html[data-theme="dark"] body table#datatable tbody tr:hover td:first-child {
        color: #f8fafc !important;
    }

    html[data-theme="dark"] body table.dataTable tbody td:last-child,
    html[data-theme="dark"] body table#datatable tbody td:last-child,
    html[data-theme="dark"] body table#datatable tbody tr:hover td:last-child {
        color: #94a3b8 !important;
    }

    html[data-theme="dark"] body table.dataTable tbody tr:hover,
    html[data-theme="dark"] body table.dataTable tbody tr:hover td,
    html[data-theme="dark"] body table#datatable tbody tr:hover,
    html[data-theme="dark"] body table#datatable tbody tr:hover td,
    html[data-theme="dark"] body table#datatable.table-hover tbody tr:hover,
    html[data-theme="dark"] body table#datatable.table-hover tbody tr:hover td {
        background: rgba(20, 184, 166, 0.14) !important;
        background-color: rgba(20, 184, 166, 0.14) !important;
        color: #f8fafc !important;
    }

    html[data-theme="dark"] body table.dataTable tbody a,
    html[data-theme="dark"] body table#datatable tbody a,
    html[data-theme="dark"] body table#datatable td a {
        color: #f1f5f9 !important;
    }

    html[data-theme="dark"] body table.dataTable tbody a:hover,
    html[data-theme="dark"] body table#datatable tbody a:hover,
    html[data-theme="dark"] body table#datatable td a:hover {
        color: #14b8a6 !important;
    }

    html[data-theme="dark"] body .dataTables_wrapper .dataTables_paginate .paginate_button {
        background: #1a2234 !important;
        border-color: #2b364f !important;
        color: #cbd5e1 !important;
    }

    html[data-theme="dark"] body .dataTables_wrapper .dataTables_paginate .paginate_button:hover:not(.disabled):not(.current) {
        background: rgba(20, 184, 166, 0.16) !important;
        border-color: #14b8a6 !important;
        color: #14b8a6 !important;
    }

    html[data-theme="dark"] body .dataTables_wrapper .dataTables_paginate .paginate_button.current,
    html[data-theme="dark"] body .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
        background: #0f766e !important;
        border-color: #0f766e !important;
        color: #ffffff !important;
    }

    html[data-theme="dark"] body .nav-underline-premium a.nav-link-premium:not(.active),
    html[data-theme="dark"] body #sidebarNav a:not(.active),
    html[data-theme="dark"] body .continent-tab:not(.active) {
        background: #1a2234 !important;
        border-color: #2b364f !important;
        color: #cbd5e1 !important;
    }

    html[data-theme="dark"] body .nav-underline-premium a.nav-link-premium:not(.active):hover,
    html[data-theme="dark"] body #sidebarNav a:not(.active):hover,
    html[data-theme="dark"] body .continent-tab:not(.active):hover {
        background: #232e45 !important;
        color: #f8fafc !important;
    }

    html[data-theme="dark"] body .nav-underline-premium a.nav-link-premium.active,
    html[data-theme="dark"] body #sidebarNav a.active,
    html[data-theme="dark"] body .continent-tab.active {
        background: #0f766e !important;
        border-color: #0f766e !important;
        color: #ffffff !important;
    }

    /* Right Sidebar Cards (Advertise Your Product + Daily Feed / Ghana News) */
    html[data-theme="dark"] body .premium-placeholder-ad,
    html[data-theme="dark"] body .lf-live-ad-card,
    html[data-theme="dark"] body .news-feed-card,
    html[data-theme="dark"] body .premium-news-feed-card,
    html[data-theme="dark"] body .news-feed-placeholder-ad,
    html[data-theme="dark"] body .col-md-3 .card,
    html[data-theme="dark"] body .col-lg-3 .card {
        background: #131926 !important;
        background-color: #131926 !important;
        border-color: #232b3e !important;
        color: #e2e8f0 !important;
        box-shadow: 0 10px 28px rgba(0, 0, 0, 0.35) !important;
    }

    html[data-theme="dark"] body .premium-placeholder-ad {
        border-style: dashed !important;
        border-color: #2b364f !important;
    }

    html[data-theme="dark"] body .premium-placeholder-ad .placeholder-icon {
        background: rgba(20, 184, 166, 0.14) !important;
        border-color: rgba(20, 184, 166, 0.3) !important;
    }

    html[data-theme="dark"] body .premium-placeholder-ad .placeholder-icon i {
        color: #14b8a6 !important;
    }

    html[data-theme="dark"] body .premium-placeholder-ad h5,
    html[data-theme="dark"] body .news-feed-placeholder-ad h6,
    html[data-theme="dark"] body .news-feed-placeholder-ad h6 a,
    html[data-theme="dark"] body .col-md-3 .card h5,
    html[data-theme="dark"] body .col-md-3 .card h6,
    html[data-theme="dark"] body .col-md-3 .card h6 a,
    html[data-theme="dark"] body .col-md-3 .card .text-white,
    html[data-theme="dark"] body .col-lg-3 .card h5,
    html[data-theme="dark"] body .col-lg-3 .card h6,
    html[data-theme="dark"] body .col-lg-3 .card h6 a,
    html[data-theme="dark"] body .col-lg-3 .card .text-white {
        color: #f8fafc !important;
    }

    html[data-theme="dark"] body .premium-placeholder-ad p,
    html[data-theme="dark"] body .news-feed-placeholder-ad p,
    html[data-theme="dark"] body .col-md-3 .card p,
    html[data-theme="dark"] body .col-md-3 .card small,
    html[data-theme="dark"] body .col-lg-3 .card p,
    html[data-theme="dark"] body .col-lg-3 .card small {
        color: #94a3b8 !important;
    }

    html[data-theme="dark"] body .premium-placeholder-ad .btn-advertise-with-us {
        background: #0f766e !important;
        border-color: #0f766e !important;
        color: #ffffff !important;
    }

    html[data-theme="dark"] body .premium-placeholder-ad .btn-advertise-with-us:hover {
        background: #14b8a6 !important;
        border-color: #14b8a6 !important;
    }

    html[data-theme="dark"] body .news-feed-placeholder-ad > div:first-child,
    html[data-theme="dark"] body .news-feed-placeholder-ad > div:last-child:not(.slides-wrapper) {
        background: #0f1523 !important;
        border-color: #232b3e !important;
    }

    html[data-theme="dark"] body .news-feed-placeholder-ad > div:first-child span {
        color: #cbd5e1 !important;
    }

    html[data-theme="dark"] body .news-feed-placeholder-ad > div:first-child i,
    html[data-theme="dark"] body .news-feed-placeholder-ad .carousel-slide > div:last-child a,
    html[data-theme="dark"] body .news-feed-placeholder-ad h6 a:hover {
        color: #14b8a6 !important;
    }

    html[data-theme="dark"] body .news-feed-placeholder-ad > div:first-child a:last-child {
        background: rgba(20, 184, 166, 0.14) !important;
        color: #14b8a6 !important;
        border-color: rgba(20, 184, 166, 0.3) !important;
    }

    /* Dark-mode scrollbars */
    html[data-theme="dark"] ::-webkit-scrollbar-track {
        background: #0b0f1a !important;
    }
    html[data-theme="dark"] ::-webkit-scrollbar-thumb {
        background: #2b364f !important;
    }
    html[data-theme="dark"] ::-webkit-scrollbar-thumb:hover {
        background: #3f4f73 !important;
    }
</style>
