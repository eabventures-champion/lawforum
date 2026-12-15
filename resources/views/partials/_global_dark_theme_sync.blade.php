{{-- Global Dark/Light Theme Sync for Constitution, Existing Laws, New Laws & Case Laws --}}
<script>
    (function () {
        function applyGlobalTheme(theme) {
            var resolved = theme === 'dark' ? 'dark' : 'light';
            document.documentElement.setAttribute('data-theme', resolved);
            document.documentElement.style.backgroundColor = resolved === 'dark' ? '#0b0f1a' : '#e4ecef';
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
    html[data-theme="dark"] body.has-scrollable-wrapper,
    html[data-theme="dark"] .main-wrapper-scrollable,
    html[data-theme="dark"] .workspace-wrapper,
    html[data-theme="dark"] .workspace-main,
    html[data-theme="dark"] .workspace-body,
    html[data-theme="dark"] .reader-workspace,
    html[data-theme="dark"] .main-content-wrapper,
    html[data-theme="dark"] .main-content-area,
    html[data-theme="dark"] body #display_content .content-header-wrap {
        background-color: #0b0f1a !important;
        background: #0b0f1a !important;
        background-image: none !important;
        color: #f8fafc !important;
    }

    /* Top Navbars */
    html[data-theme="dark"] body nav#mainNav,
    html[data-theme="dark"] body nav#mainNav.nav-wrap,
    html[data-theme="dark"] body .nav-wrap,
    html[data-theme="dark"] body.standalone-view nav.content-nav,
    html[data-theme="dark"] body .reading-toolbar,
    html[data-theme="dark"] body .tools-drawer,
    html[data-theme="dark"] body .tools-header {
        background: #131926 !important;
        background-color: #131926 !important;
        background-image: none !important;
        border-color: #232b3e !important;
        color: #f8fafc !important;
    }

    html[data-theme="dark"] body nav#mainNav .nav-logo-text,
    html[data-theme="dark"] body .content-nav-logo-text,
    html[data-theme="dark"] body .tools-header,
    html[data-theme="dark"] body .tools-header span {
        color: #f8fafc !important;
        -webkit-text-fill-color: #f8fafc !important;
    }

    html[data-theme="dark"] body nav#mainNav .nav-menu-links-premium a,
    html[data-theme="dark"] body nav#mainNav .nav-menu-links-premium .nav-link-btn,
    html[data-theme="dark"] body nav#mainNav .nav-link-btn,
    html[data-theme="dark"] body nav#mainNav .nav-user-btn,
    html[data-theme="dark"] body .content-nav-btn-outline {
        color: #e2e8f0 !important;
    }

    html[data-theme="dark"] body nav#mainNav .nav-menu-links-premium a:hover,
    html[data-theme="dark"] body nav#mainNav .nav-menu-links-premium .nav-link-btn:hover {
        background: rgba(20, 184, 166, 0.14) !important;
        color: #14b8a6 !important;
    }

    html[data-theme="dark"] body nav#mainNav .nav-link-btn.active,
    html[data-theme="dark"] body nav#mainNav .nav-link-dropdown.active > .nav-link-btn {
        background: rgba(20, 184, 166, 0.16) !important;
        border-color: rgba(20, 184, 166, 0.32) !important;
        color: #14b8a6 !important;
    }

    html[data-theme="dark"] body nav#mainNav .nav-user-btn,
    html[data-theme="dark"] body .content-nav-btn-outline,
    html[data-theme="dark"] body .content-back-search {
        background: #1a2234 !important;
        border-color: #2b364f !important;
        color: #f8fafc !important;
    }

    html[data-theme="dark"] body #display_content .toc-welcome .lf-welcome-kicker {
        background: rgba(20, 184, 166, 0.14) !important;
        border-color: rgba(20, 184, 166, 0.32) !important;
        color: #14b8a6 !important;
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

    /* 3-Pane Readers: Welcome Card, Article Cards, Split View, Toolbar Controls, Right Drawer, Audio Dock */
    html[data-theme="dark"] body #display_content .toc-welcome,
    html[data-theme="dark"] body #display_content .premium-article-container,
    html[data-theme="dark"] body #bodyPanelA .premium-article-container,
    html[data-theme="dark"] body #bodyPanelB .premium-article-container,
    html[data-theme="dark"] body #acts_expanded_view .premium-article-container,
    html[data-theme="dark"] body #display_content > .content,
    html[data-theme="dark"] body #bodyPanelA > .content,
    html[data-theme="dark"] body #bodyPanelB > .content,
    html[data-theme="dark"] body #acts_expanded_view,
    html[data-theme="dark"] body #display_content .article-card,
    html[data-theme="dark"] body #display_content .content-meta-header,
    html[data-theme="dark"] body .split-panel,
    html[data-theme="dark"] body .split-panel-header,
    html[data-theme="dark"] body .split-panel-body,
    html[data-theme="dark"] body .expanded-article-card,
    html[data-theme="dark"] body .tool-module-card,
    html[data-theme="dark"] body .notes-locked-card,
    html[data-theme="dark"] body .audio-bar-floating,
    html[data-theme="dark"] body .lf-doc-sheet,
    html[data-theme="dark"] body .lf-side-card,
    html[data-theme="dark"] body .reading-header-premium,
    html[data-theme="dark"] body .case-content-card,
    html[data-theme="dark"] body .constitution-content-card {
        background: #131926 !important;
        background-color: #131926 !important;
        background-image: none !important;
        border-color: #232b3e !important;
        color: #e2e8f0 !important;
    }

    html[data-theme="dark"] body #display_content .nav-links,
    html[data-theme="dark"] body #bodyPanelA .nav-links,
    html[data-theme="dark"] body #bodyPanelB .nav-links {
        background: #131926 !important;
        background-color: #131926 !important;
        background-image: none !important;
        border-color: #232b3e !important;
        box-shadow: 0 -14px 0 0 #0b0f1a, 0 4px 14px rgba(0, 0, 0, 0.35) !important;
    }

    html[data-theme="dark"] body #display_content .nav-links span,
    html[data-theme="dark"] body #bodyPanelA .nav-links span,
    html[data-theme="dark"] body #bodyPanelB .nav-links span {
        color: #f8fafc !important;
    }

    html[data-theme="dark"] body #display_content .premium-article-container .content,
    html[data-theme="dark"] body #bodyPanelA .premium-article-container .content,
    html[data-theme="dark"] body #bodyPanelB .premium-article-container .content {
        background: transparent !important;
        color: #e2e8f0 !important;
    }

    html[data-theme="dark"] body .lf-doc-sheet .content-meta-header,
    html[data-theme="dark"] body .lf-welcome-feature,
    html[data-theme="dark"] body .lf-font-controls,
    html[data-theme="dark"] body .view-mode-option {
        background: #0f1523 !important;
        border-color: #232b3e !important;
        color: #cbd5e1 !important;
    }

    html[data-theme="dark"] body .lf-welcome-feature:nth-child(1) {
        background: rgba(16, 185, 129, 0.14) !important;
        border-color: rgba(52, 211, 153, 0.3) !important;
    }

    html[data-theme="dark"] body .lf-welcome-feature:nth-child(2) {
        background: rgba(59, 130, 246, 0.14) !important;
        border-color: rgba(96, 165, 250, 0.3) !important;
    }

    html[data-theme="dark"] body .lf-welcome-feature:nth-child(3) {
        background: rgba(245, 158, 11, 0.14) !important;
        border-color: rgba(251, 191, 36, 0.3) !important;
    }

    html[data-theme="dark"] body .lf-welcome-feature:nth-child(1) .lf-welcome-feature-icon {
        background: rgba(16, 185, 129, 0.22) !important;
        border-color: rgba(52, 211, 153, 0.38) !important;
        color: #34d399 !important;
    }

    html[data-theme="dark"] body .lf-welcome-feature:nth-child(2) .lf-welcome-feature-icon {
        background: rgba(59, 130, 246, 0.22) !important;
        border-color: rgba(96, 165, 250, 0.38) !important;
        color: #60a5fa !important;
    }

    html[data-theme="dark"] body .lf-welcome-feature:nth-child(3) .lf-welcome-feature-icon {
        background: rgba(245, 158, 11, 0.22) !important;
        border-color: rgba(251, 191, 36, 0.38) !important;
        color: #fbbf24 !important;
    }

    html[data-theme="dark"] body #display_content .toc-welcome h5.lf-welcome-title,
    html[data-theme="dark"] body #display_content .content-section-title,
    html[data-theme="dark"] body .lf-doc-sheet .content-act-title,
    html[data-theme="dark"] body .lf-meta-value,
    html[data-theme="dark"] body .reading-header-premium h2,
    html[data-theme="dark"] body .split-panel-title,
    html[data-theme="dark"] body .lf-welcome-feature-title,
    html[data-theme="dark"] body #acts_expanded_view h1,
    html[data-theme="dark"] body #acts_expanded_view h2,
    html[data-theme="dark"] body #acts_expanded_view h3,
    html[data-theme="dark"] body #acts_expanded_view h4,
    html[data-theme="dark"] body #acts_expanded_view h5 {
        color: #f8fafc !important;
    }

    html[data-theme="dark"] body #display_content .toc-welcome p.lf-welcome-desc,
    html[data-theme="dark"] body #display_content .content,
    html[data-theme="dark"] body #display_content .content p,
    html[data-theme="dark"] body #display_content .content li,
    html[data-theme="dark"] body #display_content .content div,
    html[data-theme="dark"] body #display_content .article-body,
    html[data-theme="dark"] body #display_content .article-body p,
    html[data-theme="dark"] body #bodyPanelA .content p,
    html[data-theme="dark"] body #bodyPanelB .content p,
    html[data-theme="dark"] body #acts_expanded_view p,
    html[data-theme="dark"] body #acts_expanded_view div,
    html[data-theme="dark"] body #acts_expanded_view li,
    html[data-theme="dark"] body #acts_expanded_view span,
    html[data-theme="dark"] body .article-card .content,
    html[data-theme="dark"] body .article-card .content p,
    html[data-theme="dark"] body .article-card .content li,
    html[data-theme="dark"] body .article-card .content div,
    html[data-theme="dark"] body .article-card .content span,
    html[data-theme="dark"] body .split-panel-body,
    html[data-theme="dark"] body .split-panel-body p,
    html[data-theme="dark"] body .split-panel-body li,
    html[data-theme="dark"] body .lf-welcome-feature-text,
    html[data-theme="dark"] body .lf-welcome-feature-desc {
        color: #e2e8f0 !important;
    }

    html[data-theme="dark"] body .article-card .content strong,
    html[data-theme="dark"] body .article-card .content b,
    html[data-theme="dark"] body #display_content .content strong,
    html[data-theme="dark"] body #display_content .content b {
        color: #f8fafc !important;
    }

    /* Responsive Reading Toolbar Layout (prevents Reader button overlap & keeps Prev/Next visible in narrow 3-pane mode) */
    html body .reading-toolbar {
        display: flex !important;
        align-items: center !important;
        flex-wrap: wrap !important;
        gap: 8px 10px !important;
        height: auto !important;
        min-height: 52px !important;
        padding: 8px 14px !important;
    }

    html body .reading-toolbar .toolbar-left {
        flex-shrink: 0 !important;
        display: inline-flex !important;
        align-items: center !important;
    }

    html body .reading-toolbar .toolbar-center {
        flex: 1 1 200px !important;
        max-width: none !important;
        min-width: 0 !important;
        margin-left: 0 !important;
        display: flex !important;
        align-items: center !important;
        justify-content: flex-start !important;
        gap: 8px !important;
    }

    html body .reading-toolbar .content-search-box {
        flex: 1 1 120px !important;
        min-width: 110px !important;
        max-width: 320px !important;
        width: auto !important;
    }

    html body .reading-toolbar .content-search-box input {
        min-width: 0 !important;
        width: 100% !important;
    }

    html body .reading-toolbar #readerArticleNav {
        flex-shrink: 0 !important;
        gap: 5px !important;
    }

    html body .reading-toolbar .toolbar-right {
        flex-shrink: 0 !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
        margin-left: auto !important;
    }

    /* Toolbar Inputs, Buttons, Font Adjuster & Bookmark */
    html[data-theme="dark"] body .content-search-box,
    html[data-theme="dark"] body .search-in-doc,
    html[data-theme="dark"] body .toolbar-search-box,
    html[data-theme="dark"] body .content-nav-search-input,
    html[data-theme="dark"] body .split-article-select,
    html[data-theme="dark"] body .split-article-select option,
    html[data-theme="dark"] body .font-adjuster,
    html[data-theme="dark"] body .toolbar-icon-btn,
    html[data-theme="dark"] body .lf-welcome-btn-secondary,
    html[data-theme="dark"] body .lf-welcome-toc-btn,
    html[data-theme="dark"] body .lf-side-btn-outline,
    html[data-theme="dark"] body #display_content .btn-bookmark-toggle,
    html[data-theme="dark"] body .btn-bookmark-toggle,
    html[data-theme="dark"] body .content-act-bookmark {
        background: #1a2234 !important;
        background-color: #1a2234 !important;
        border-color: #2b364f !important;
        color: #f8fafc !important;
    }

    html[data-theme="dark"] body .content-search-box input,
    html[data-theme="dark"] body #keywordSearch,
    html[data-theme="dark"] body .search-in-doc input,
    html[data-theme="dark"] body .toolbar-search-box input,
    html[data-theme="dark"] body #docSearchInput {
        background: transparent !important;
        background-color: transparent !important;
        color: #f8fafc !important;
    }

    html[data-theme="dark"] body .content-search-box i {
        color: #94a3b8 !important;
    }

    html[data-theme="dark"] body .content-search-box:focus-within {
        border-color: #14b8a6 !important;
        box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.18) !important;
    }

    html[data-theme="dark"] body .content-search-box input::placeholder,
    html[data-theme="dark"] body #keywordSearch::placeholder,
    html[data-theme="dark"] body .search-in-doc input::placeholder,
    html[data-theme="dark"] body #docSearchInput::placeholder {
        color: #94a3b8 !important;
    }

    html[data-theme="dark"] body .font-adjuster button,
    html[data-theme="dark"] body .font-adjuster span,
    html[data-theme="dark"] body .toolbar-icon-btn i,
    html[data-theme="dark"] body #display_content .btn-bookmark-toggle i {
        color: #e2e8f0 !important;
    }

    /* Floating Audio Dock */
    html[data-theme="dark"] body #audioPlayerBanner,
    html[data-theme="dark"] body #audioPlayerBanner.audio-floating-pane {
        background: #131926 !important;
        background-color: #131926 !important;
        background-image: none !important;
        border-color: #232b3e !important;
        color: #f8fafc !important;
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.5) !important;
    }

    html[data-theme="dark"] body #audioPlayerBanner #audioPlayBtn {
        background: #0f766e !important;
        border-color: #0f766e !important;
        color: #ffffff !important;
    }

    html[data-theme="dark"] body #audioPlayerBanner .audio-player-btn:not(#audioPlayBtn),
    html[data-theme="dark"] body #audioPlayerBanner .audio-select-dropdown,
    html[data-theme="dark"] body #audioPlayerBanner #audioModeSelectDropdown,
    html[data-theme="dark"] body #audioPlayerBanner #audioModeSelectDropdown option,
    html[data-theme="dark"] body #audioPlayerBanner .audio-minimize-pill-btn,
    html[data-theme="dark"] body #audioPlayerBanner .audio-settings-btn,
    html[data-theme="dark"] body #audioPlayerBanner button:not(#audioPlayBtn) {
        background: #1a2234 !important;
        background-color: #1a2234 !important;
        border-color: #2b364f !important;
        color: #e2e8f0 !important;
    }

    html[data-theme="dark"] body #audioPlayerBanner .audio-status-label {
        background: #1a2234 !important;
        color: #cbd5e1 !important;
    }

    html[data-theme="dark"] body #audioPlayerBanner .audio-divider {
        background: #232b3e !important;
    }

    /* Right Reader Tools Sidebar (#rightSidebar) & Expand/Restore Tabs (#leftRestoreBtn, #rightRestoreBtn) */
    html[data-theme="dark"] body #rightSidebar,
    html[data-theme="dark"] body #rightSidebar .sidebar-header,
    html[data-theme="dark"] body #leftRestoreBtn,
    html[data-theme="dark"] body #rightRestoreBtn,
    html[data-theme="dark"] body .sidebar-restore-btn,
    html[data-theme="dark"] body .floating-expand-btn,
    html[data-theme="dark"] body .tools-drawer,
    html[data-theme="dark"] body .right-sidebar-header,
    html[data-theme="dark"] body .tools-header {
        background: #131926 !important;
        background-color: #131926 !important;
        background-image: none !important;
        border-color: #232b3e !important;
        color: #f8fafc !important;
    }

    html[data-theme="dark"] body #leftRestoreBtn:hover,
    html[data-theme="dark"] body #rightRestoreBtn:hover,
    html[data-theme="dark"] body .sidebar-restore-btn:hover,
    html[data-theme="dark"] body .floating-expand-btn:hover {
        background: #1a2234 !important;
        border-color: #14b8a6 !important;
        color: #14b8a6 !important;
    }

    html[data-theme="dark"] body #rightSidebar .sidebar-header h6,
    html[data-theme="dark"] body #rightSidebar .toggle-sidebar-btn,
    html[data-theme="dark"] body #rightSidebar .toggle-sidebar-btn i,
    html[data-theme="dark"] body #leftRestoreBtn i,
    html[data-theme="dark"] body #leftRestoreBtn span,
    html[data-theme="dark"] body #rightRestoreBtn i,
    html[data-theme="dark"] body #rightRestoreBtn span,
    html[data-theme="dark"] body .sidebar-restore-btn i,
    html[data-theme="dark"] body .floating-expand-btn i {
        color: #f8fafc !important;
    }

    html[data-theme="dark"] body #rightSidebar .toggle-sidebar-btn {
        background: #1a2234 !important;
        border-color: #2b364f !important;
    }

    html[data-theme="dark"] body #rightSidebar .sidebar-view-modes,
    html[data-theme="dark"] body #rightSidebar .guest-notes-teaser-card,
    html[data-theme="dark"] body #rightSidebar .premium-placeholder-ad,
    html[data-theme="dark"] body #rightSidebar .lf-live-ad-card {
        background: #0f1523 !important;
        border-color: #232b3e !important;
        color: #e2e8f0 !important;
    }

    html[data-theme="dark"] body #rightSidebar .sidebar-view-btn {
        background: #1a2234 !important;
        border-color: #2b364f !important;
        color: #cbd5e1 !important;
    }

    html[data-theme="dark"] body #rightSidebar .sidebar-view-btn:hover {
        background: #232e45 !important;
        color: #f8fafc !important;
    }

    html[data-theme="dark"] body #rightSidebar .sidebar-view-btn.active {
        background: rgba(20, 184, 166, 0.16) !important;
        border-color: #14b8a6 !important;
        color: #14b8a6 !important;
    }

    html[data-theme="dark"] body #rightSidebar .sidebar-view-modes label,
    html[data-theme="dark"] body #rightSidebar .reading-progress-label,
    html[data-theme="dark"] body #rightSidebar .guest-notes-teaser-card h5,
    html[data-theme="dark"] body #rightSidebar .notes-section-header,
    html[data-theme="dark"] body #rightSidebar h5,
    html[data-theme="dark"] body #rightSidebar h6 {
        color: #f8fafc !important;
    }

    html[data-theme="dark"] body #rightSidebar .guest-notes-teaser-card p,
    html[data-theme="dark"] body #rightSidebar .sidebar-section-sub,
    html[data-theme="dark"] body #rightSidebar .note-label-title {
        color: #94a3b8 !important;
    }

    html[data-theme="dark"] body #rightSidebar .reading-progress-track,
    html[data-theme="dark"] body #rightSidebar .sidebar-divider {
        background: #232b3e !important;
    }

    html[data-theme="dark"] body #rightSidebar .note-textarea,
    html[data-theme="dark"] body #rightSidebar .notes-search-sidebar,
    html[data-theme="dark"] body #rightSidebar .btn-clear-note,
    html[data-theme="dark"] body #rightSidebar .notes-filter-tag:not(.active) {
        background: #1a2234 !important;
        border-color: #2b364f !important;
        color: #f8fafc !important;
    }

    html[data-theme="dark"] body #rightSidebar .note-textarea::placeholder {
        color: #94a3b8 !important;
    }

    html[data-theme="dark"] body #rightSidebar .btn-save-note,
    html[data-theme="dark"] body #rightSidebar .guest-notes-teaser-card button,
    html[data-theme="dark"] body #rightSidebar .premium-placeholder-ad .btn-advertise-with-us {
        background: #0f766e !important;
        border-color: #0f766e !important;
        color: #ffffff !important;
    }

    html[data-theme="dark"] body .lf-welcome-btn-primary,
    html[data-theme="dark"] body .lf-side-btn-primary,
    html[data-theme="dark"] body .notes-unlock-btn {
        background: #0f766e !important;
        border-color: #0f766e !important;
        color: #ffffff !important;
    }

    html[data-theme="dark"] body .lf-welcome-btn-primary:hover,
    html[data-theme="dark"] body .lf-side-btn-primary:hover {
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
        background-image: none !important;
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
        background-image: none !important;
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
        background-image: none !important;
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

    /* Case Laws & Judgment Readers (#middle-content-col, #left-sidebar-col, #right-sidebar-col, #constitution-reading-content) */
    html[data-theme="dark"] body #middle-content-col .premium-card,
    html[data-theme="dark"] body #left-sidebar-col .premium-card,
    html[data-theme="dark"] body #left-sidebar-col .notes-card-sidebar,
    html[data-theme="dark"] body .notes-card-sidebar,
    html[data-theme="dark"] body #right-sidebar-col .premium-card,
    html[data-theme="dark"] body #word-search-card .premium-card,
    html[data-theme="dark"] body #viewCases .modal-content,
    html[data-theme="dark"] body #viewCases .modal-header,
    html[data-theme="dark"] body #viewCases .modal-body {
        background: #131926 !important;
        background-color: #131926 !important;
        background-image: none !important;
        border-color: #232b3e !important;
        color: #e2e8f0 !important;
        box-shadow: 0 10px 28px rgba(0, 0, 0, 0.35) !important;
    }

    html[data-theme="dark"] body .notes-card-sidebar .sidebar-collapse-btn,
    html[data-theme="dark"] body .highlighted-text-preview {
        background: #1a2234 !important;
        border-color: #2b364f !important;
        color: #e2e8f0 !important;
    }

    html[data-theme="dark"] body .notes-card-sidebar .sidebar-collapse-btn:hover {
        background: #232e45 !important;
        color: #14b8a6 !important;
    }

    html[data-theme="dark"] body .notes-card-sidebar .color-label-row,
    html[data-theme="dark"] body .notes-card-sidebar .color-label-row span,
    html[data-theme="dark"] body .notes-card-sidebar label {
        color: #94a3b8 !important;
    }

    html[data-theme="dark"] body #right-sidebar-col .premium-placeholder-ad {
        background: #0f1523 !important;
        border-color: #2b364f !important;
    }

    html[data-theme="dark"] body .reading-header-premium {
        background: transparent !important;
        border-color: #232b3e !important;
    }

    html[data-theme="dark"] body .reading-header-premium .continent-badge {
        background: rgba(20, 184, 166, 0.16) !important;
        border-color: rgba(20, 184, 166, 0.32) !important;
        color: #14b8a6 !important;
    }

    html[data-theme="dark"] body .reading-header-premium h2 {
        color: #f8fafc !important;
    }

    html[data-theme="dark"] body .reading-header-premium .year-badge {
        background: #1a2234 !important;
        border-color: #2b364f !important;
        color: #cbd5e1 !important;
    }

    html[data-theme="dark"] body .btn-custom-outline,
    html[data-theme="dark"] body .btn-bookmark-toggle,
    html[data-theme="dark"] body a.back-to-top {
        background: #1a2234 !important;
        border-color: #2b364f !important;
        color: #f8fafc !important;
    }

    html[data-theme="dark"] body .btn-custom-outline:hover,
    html[data-theme="dark"] body .btn-bookmark-toggle:hover,
    html[data-theme="dark"] body .btn-bookmark-toggle.is-bookmarked {
        background: rgba(20, 184, 166, 0.16) !important;
        border-color: #14b8a6 !important;
        color: #14b8a6 !important;
    }

    html[data-theme="dark"] body .judgement_display,
    html[data-theme="dark"] body #constitution-reading-content,
    html[data-theme="dark"] body #constitution-reading-content p,
    html[data-theme="dark"] body #constitution-reading-content li,
    html[data-theme="dark"] body #constitution-reading-content div,
    html[data-theme="dark"] body #constitution-reading-content span {
        color: #e2e8f0 !important;
    }

    html[data-theme="dark"] body #constitution-reading-content h1,
    html[data-theme="dark"] body #constitution-reading-content h2,
    html[data-theme="dark"] body #constitution-reading-content h3,
    html[data-theme="dark"] body #constitution-reading-content h4,
    html[data-theme="dark"] body #constitution-reading-content h5,
    html[data-theme="dark"] body #constitution-reading-content h6,
    html[data-theme="dark"] body #constitution-reading-content strong,
    html[data-theme="dark"] body #constitution-reading-content b {
        color: #f8fafc !important;
    }

    html[data-theme="dark"] body #constitution-reading-content a,
    html[data-theme="dark"] body #constitution-reading-content label {
        color: #14b8a6 !important;
    }

    html[data-theme="dark"] body .notes-section-header,
    html[data-theme="dark"] body .reading-progress-label,
    html[data-theme="dark"] body #word-search-card h5,
    html[data-theme="dark"] body #viewCases .modal-title {
        color: #f8fafc !important;
    }

    html[data-theme="dark"] body .notes-list-header,
    html[data-theme="dark"] body .notes-label-row {
        color: #94a3b8 !important;
    }

    html[data-theme="dark"] body .notes-count-badge {
        background: rgba(20, 184, 166, 0.16) !important;
        border-color: rgba(20, 184, 166, 0.32) !important;
        color: #14b8a6 !important;
    }

    html[data-theme="dark"] body .note-textarea,
    html[data-theme="dark"] body .notes-search-sidebar,
    html[data-theme="dark"] body .btn-clear-note,
    html[data-theme="dark"] body .notes-filter-tag:not(.active),
    html[data-theme="dark"] body .note-item-card,
    html[data-theme="dark"] body .saved-note-item,
    html[data-theme="dark"] body #document-search-input,
    html[data-theme="dark"] body #document-search-count,
    html[data-theme="dark"] body #search-clear-btn,
    html[data-theme="dark"] body #search-prev-btn,
    html[data-theme="dark"] body #search-next-btn {
        background: #1a2234 !important;
        border-color: #2b364f !important;
        color: #f8fafc !important;
    }

    html[data-theme="dark"] body .note-textarea::placeholder,
    html[data-theme="dark"] body .notes-search-sidebar::placeholder,
    html[data-theme="dark"] body #document-search-input::placeholder {
        color: #94a3b8 !important;
    }

    html[data-theme="dark"] body .btn-save-note {
        background: #0f766e !important;
        border-color: #0f766e !important;
        color: #ffffff !important;
    }

    html[data-theme="dark"] body .btn-save-note:hover {
        background: #14b8a6 !important;
        border-color: #14b8a6 !important;
    }

    html[data-theme="dark"] body .reading-progress-track {
        background: #232b3e !important;
    }

    /* Text Selection Highlight Tooltip (Note | Copy | Cite) */
    html[data-theme="dark"] body #textSelectTooltip,
    html[data-theme="dark"] body .text-select-tooltip {
        background: #161925 !important;
        border: 1px solid #334155 !important;
        box-shadow: 0 14px 32px rgba(0, 0, 0, 0.55) !important;
    }

    html[data-theme="dark"] body #textSelectTooltip button,
    html[data-theme="dark"] body .text-select-tooltip button {
        color: #f8fafc !important;
        background: transparent !important;
    }

    html[data-theme="dark"] body #textSelectTooltip button i,
    html[data-theme="dark"] body .text-select-tooltip button i {
        color: #14b8a6 !important;
    }

    html[data-theme="dark"] body #textSelectTooltip button:hover,
    html[data-theme="dark"] body .text-select-tooltip button:hover {
        background: #0f766e !important;
        color: #ffffff !important;
    }

    html[data-theme="dark"] body #textSelectTooltip button:hover i,
    html[data-theme="dark"] body .text-select-tooltip button:hover i {
        color: #ffffff !important;
    }

    html[data-theme="dark"] body #textSelectTooltip .tooltip-divider,
    html[data-theme="dark"] body .text-select-tooltip .tooltip-divider {
        background: rgba(255, 255, 255, 0.18) !important;
    }

    /* Standalone Legislation Content View (/existing-laws/content/* & /new-laws/content/*) */
    html[data-theme="dark"] body.standalone-view .lf-doc-sheet,
    html[data-theme="dark"] body.standalone-view .article-card,
    html[data-theme="dark"] body.standalone-view .lf-side-card,
    html[data-theme="dark"] body.standalone-view .content-search-dropdown,
    html[data-theme="dark"] body.standalone-view .lf-mobile-tools-drawer,
    html[data-theme="dark"] body.standalone-view .lf-mobile-tools-head {
        background: #131926 !important;
        background-color: #131926 !important;
        background-image: none !important;
        border-color: #232b3e !important;
        color: #e2e8f0 !important;
    }

    html[data-theme="dark"] body.standalone-view .article-card .content,
    html[data-theme="dark"] body.standalone-view .article-card .content p,
    html[data-theme="dark"] body.standalone-view .article-card .content li,
    html[data-theme="dark"] body.standalone-view .article-card .content div,
    html[data-theme="dark"] body.standalone-view .article-card .content span {
        color: #e2e8f0 !important;
    }

    html[data-theme="dark"] body.standalone-view .article-card .content h1,
    html[data-theme="dark"] body.standalone-view .article-card .content h2,
    html[data-theme="dark"] body.standalone-view .article-card .content h3,
    html[data-theme="dark"] body.standalone-view .article-card .content h4,
    html[data-theme="dark"] body.standalone-view .article-card .content strong,
    html[data-theme="dark"] body.standalone-view .article-card .content b,
    html[data-theme="dark"] body.standalone-view .content-nav-logo-text {
        color: #f8fafc !important;
        -webkit-text-fill-color: #f8fafc !important;
    }

    html[data-theme="dark"] body.standalone-view .article-card .content a,
    html[data-theme="dark"] body.standalone-view .content-section-title i {
        color: #14b8a6 !important;
    }

    html[data-theme="dark"] body.standalone-view mark.search-highlight.active-highlight,
    html[data-theme="dark"] body.standalone-view .article-card .content mark.search-highlight.active-highlight {
        background: #14b8a6 !important;
        border-color: #14b8a6 !important;
        color: #0b0f1a !important;
    }

    html[data-theme="dark"] body.standalone-view .content-nav-search-input,
    html[data-theme="dark"] body.standalone-view #lfMobileSearchSlot .content-nav-search-input,
    html[data-theme="dark"] body.standalone-view .content-back-search,
    html[data-theme="dark"] body.standalone-view .content-nav-btn-outline,
    html[data-theme="dark"] body.standalone-view .content-search-tools,
    html[data-theme="dark"] body.standalone-view .lf-font-btn {
        background: #1a2234 !important;
        background-color: #1a2234 !important;
        border-color: #2b364f !important;
        color: #f8fafc !important;
    }

    html[data-theme="dark"] body.standalone-view .content-nav-search-input:focus,
    html[data-theme="dark"] body.standalone-view #lfMobileSearchSlot .content-nav-search-input:focus {
        background: #0f1523 !important;
        border-color: #14b8a6 !important;
        box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.2) !important;
        color: #f8fafc !important;
    }

    html[data-theme="dark"] body.standalone-view .content-back-search:hover {
        background: #232e45 !important;
        border-color: #14b8a6 !important;
        color: #14b8a6 !important;
    }

    html[data-theme="dark"] body.standalone-view .lf-topbar-open-act {
        background: rgba(20, 184, 166, 0.14) !important;
        border-color: rgba(20, 184, 166, 0.35) !important;
        color: #14b8a6 !important;
    }

    html[data-theme="dark"] body.standalone-view .lf-topbar-open-act:hover {
        background: #0f766e !important;
        border-color: #0f766e !important;
        color: #ffffff !important;
    }

    html[data-theme="dark"] body.standalone-view .content-search-tools button,
    html[data-theme="dark"] body.standalone-view .content-search-tools span,
    html[data-theme="dark"] body.standalone-view .content-search-count,
    html[data-theme="dark"] body.standalone-view .content-nav-btn-outline i {
        color: #e2e8f0 !important;
    }

    html[data-theme="dark"] body.standalone-view a.content-nav-btn-outline:hover {
        background: #232e45 !important;
        border-color: #14b8a6 !important;
        color: #14b8a6 !important;
    }

    html[data-theme="dark"] body.standalone-view .content-search-dropdown a {
        background: #131926 !important;
        border-color: #1e293b !important;
        color: #e2e8f0 !important;
    }

    html[data-theme="dark"] body.standalone-view .content-search-dropdown a:hover {
        background: rgba(20, 184, 166, 0.14) !important;
        color: #14b8a6 !important;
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
