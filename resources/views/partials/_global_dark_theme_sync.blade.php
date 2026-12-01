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
    html[data-theme="dark"] .content-panel,
    html[data-theme="dark"] .table-card,
    html[data-theme="dark"] .dataTables_wrapper,
    html[data-theme="dark"] #sidebarNav,
    html[data-theme="dark"] .continent-tabs,
    html[data-theme="dark"] .ad-card,
    html[data-theme="dark"] .news-feed-card,
    html[data-theme="dark"] .placeholder-news-card {
        background: #131926 !important;
        background-color: #131926 !important;
        border-color: #232b3e !important;
        color: #f8fafc !important;
    }

    html[data-theme="dark"] table#datatable,
    html[data-theme="dark"] table#datatable tbody tr,
    html[data-theme="dark"] table#datatable tbody td {
        background: #131926 !important;
        background-color: #131926 !important;
        color: #cbd5e1 !important;
        border-color: #1e2638 !important;
    }

    html[data-theme="dark"] table#datatable thead th {
        background: #0f1523 !important;
        background-color: #0f1523 !important;
        color: #94a3b8 !important;
        border-color: #232b3e !important;
    }

    html[data-theme="dark"] table#datatable tbody tr:nth-child(even),
    html[data-theme="dark"] table#datatable tbody tr:nth-child(even) td {
        background: #161d2c !important;
        background-color: #161d2c !important;
    }

    html[data-theme="dark"] table#datatable tbody tr:hover,
    html[data-theme="dark"] table#datatable tbody tr:hover td {
        background: rgba(20, 184, 166, 0.12) !important;
        background-color: rgba(20, 184, 166, 0.12) !important;
    }

    html[data-theme="dark"] table#datatable tbody td a {
        color: #f8fafc !important;
    }

    html[data-theme="dark"] table#datatable tbody td a:hover {
        color: #14b8a6 !important;
    }

    html[data-theme="dark"] .dataTables_filter input,
    html[data-theme="dark"] .dataTables_length select {
        background: #1a2234 !important;
        border-color: #2b364f !important;
        color: #f8fafc !important;
    }

    html[data-theme="dark"] .dataTables_info,
    html[data-theme="dark"] .dataTables_length label,
    html[data-theme="dark"] .dataTables_filter label {
        color: #94a3b8 !important;
    }

    html[data-theme="dark"] .dataTables_paginate .paginate_button {
        background: #1a2234 !important;
        border-color: #2b364f !important;
        color: #cbd5e1 !important;
    }

    html[data-theme="dark"] .dataTables_paginate .paginate_button.current {
        background: #0f766e !important;
        border-color: #0f766e !important;
        color: #ffffff !important;
    }

    html[data-theme="dark"] #sidebarNav a:not(.active),
    html[data-theme="dark"] .continent-tab:not(.active) {
        background: #1a2234 !important;
        border-color: #2b364f !important;
        color: #cbd5e1 !important;
    }

    html[data-theme="dark"] .section-title,
    html[data-theme="dark"] .page-heading,
    html[data-theme="dark"] h1,
    html[data-theme="dark"] h2,
    html[data-theme="dark"] h3 {
        color: #f8fafc !important;
    }
</style>
