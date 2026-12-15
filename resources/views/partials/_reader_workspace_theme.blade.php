{{-- Shared Solid-Color 3-Pane Reader Workspace Theme (Constitution, Existing Laws, New Laws) --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <style id="lf-solid-ui-theme">
        /* ============================================
           NEW SOLID-COLOR LEGALS FORUM UI (CONSTITUTION)
           ============================================ */
        :root {
            --bg-primary: #f8fafc;
            --bg-secondary: #ffffff;
            --bg-tertiary: #f1f5f9;
            --card-bg: #ffffff;
            --card-bg-hover: #f8fafc;
            --border-color: #e2e8f0;
            --border-hover: #cbd5e1;
            --accent: #0f766e;
            --accent-light: #0f766e;
            --accent-glow: rgba(15, 118, 110, 0.14);
            --accent-gradient: #161925;
            --ink-900: #161925;
            --brand-tint: #f0fdfa;
            --brand-tint-border: #ccfbf1;
            --gold: #065f46;
            --gold-glow: rgba(180, 83, 9, 0.12);
            --text-primary: #0f172a;
            --text-secondary: #475569;
            --text-muted: #64748b;
            --font: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            --font-display: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            --reader-font-size: 15.5px;
        }

        html, body {
            background-color: var(--lf-textile-color, #e4ecef) !important;
            background-image: var(--lf-textile-image) !important;
            color: #0f172a !important;
            font-family: var(--font) !important;
            -webkit-font-smoothing: antialiased;
        }

        /* Solid White Top Navbar (Matches Homepage & Blog â€” high specificity so AJAX fragments cannot override) */
        html body nav#mainNav.nav-wrap {
            background: #ffffff !important;
            border-bottom: 1px solid #e2e8f0 !important;
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04) !important;
        }

        html body nav#mainNav .nav-inner {
            max-width: 1280px !important;
            padding: 13px 28px !important;
        }

        html body nav#mainNav .nav-logo {
            gap: 11px !important;
        }

        html body nav#mainNav .nav-logo:hover {
            transform: none !important;
        }

        html body nav#mainNav .nav-logo > i {
            width: 36px !important;
            height: 36px !important;
            border-radius: 9px !important;
            background: #0f766e !important;
            color: #ffffff !important;
            -webkit-text-fill-color: #ffffff !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            font-size: 16px !important;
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
            box-shadow: none !important;
        }

        html body nav#mainNav .nav-user-btn {
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            color: #0f172a !important;
            font-weight: 600 !important;
        }

        html body nav#mainNav .nav-user-btn:hover {
            background: #f8fafc !important;
            border-color: #cbd5e1 !important;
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

        #mobileNav.mobile-nav-panel {
            background: #ffffff !important;
            border-left: 1px solid #e2e8f0 !important;
            color: #0f172a !important;
        }

        #mobileNav.mobile-nav-panel a,
        #mobileNav.mobile-nav-panel button {
            color: #334155 !important;
        }

        #mobileNav.mobile-nav-panel .mobile-nav-close {
            background: #f1f5f9 !important;
            color: #0f172a !important;
            border: 1px solid #e2e8f0 !important;
        }

        /* Workspace Layout */
        .workspace-wrapper {
            top: 68px !important;
            height: calc(100vh - 68px) !important;
            background-color: var(--lf-textile-color, #e4ecef) !important;
            background-image: var(--lf-textile-image) !important;
        }

        html body nav#mainNav {
            height: 64px !important;
            min-height: 64px !important;
            border-bottom: 1px solid #e2e8f0 !important;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.06) !important;
            z-index: 1030 !important;
        }

        html body nav#mainNav .nav-inner {
            height: 64px !important;
            padding-top: 0 !important;
            padding-bottom: 0 !important;
            align-items: center !important;
        }

        /* Left Sidebar: Signature Dark Admin-Style Navigation Rail (#161925) */
        .workspace-sidebar {
            background: #ffffff !important;
            border-right: 1px solid #e2e8f0 !important;
            transition: width 0.32s cubic-bezier(0.22, 1, 0.36, 1),
                        min-width 0.32s cubic-bezier(0.22, 1, 0.36, 1),
                        max-width 0.32s cubic-bezier(0.22, 1, 0.36, 1),
                        flex-basis 0.32s cubic-bezier(0.22, 1, 0.36, 1),
                        opacity 0.24s ease,
                        border-color 0.24s ease !important;
            will-change: width, opacity;
        }

        @media (min-width: 992px) {
            html body .workspace-sidebar {
                display: flex !important;
                flex: 0 0 300px;
                width: 300px;
                min-width: 300px;
                max-width: 300px;
                opacity: 1;
                overflow: hidden;
            }

            html body .workspace-sidebar.right-sidebar {
                flex: 0 0 320px;
                width: 320px;
                min-width: 320px;
                max-width: 320px;
            }

            html body #leftSidebar > * {
                min-width: 300px;
            }

            html body #rightSidebar > * {
                min-width: 320px;
            }

            html body .workspace-sidebar.collapsed {
                display: flex !important;
                width: 0 !important;
                min-width: 0 !important;
                max-width: 0 !important;
                flex: 0 0 0px !important;
                opacity: 0 !important;
                border-color: transparent !important;
                pointer-events: none !important;
                overflow: hidden !important;
            }

            html body .workspace-main {
                transition: all 0.32s cubic-bezier(0.22, 1, 0.36, 1) !important;
            }
        }

        .right-sidebar {
            background: #ffffff !important;
            border-right: none !important;
            border-left: 1px solid #e2e8f0 !important;
        }

        #leftSidebar.workspace-sidebar {
            background: #161925 !important;
            border-right: 1px solid #252b3f !important;
            color: #e2e8f0 !important;
        }

        .sidebar-header {
            background: #ffffff !important;
            border-bottom: 1px solid #f1f5f9 !important;
            padding: 13px 16px !important;
        }

        #leftSidebar .sidebar-header {
            background: #121520 !important;
            border-bottom: 1px solid #252b3f !important;
            padding: 14px 16px !important;
        }

        .sidebar-header h6 {
            color: #0f172a !important;
            font-family: var(--font-display) !important;
            font-size: 13px !important;
            font-weight: 700 !important;
            text-transform: none !important;
            letter-spacing: -0.01em !important;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        #leftSidebar .sidebar-header h6 {
            color: #ffffff !important;
        }

        .sidebar-header h6 i {
            color: #0f766e !important;
            font-size: 13px !important;
        }

        #leftSidebar .sidebar-header h6 i {
            color: #2dd4bf !important;
        }

        .toggle-sidebar-btn {
            color: #64748b !important;
            width: 28px;
            height: 28px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 7px !important;
            border: 1px solid transparent !important;
        }

        .toggle-sidebar-btn:hover {
            color: #0f172a !important;
            background: #f1f5f9 !important;
            border-color: #e2e8f0 !important;
        }

        #leftSidebar .toggle-sidebar-btn {
            color: #94a3b8 !important;
        }

        #leftSidebar .toggle-sidebar-btn:hover {
            color: #ffffff !important;
            background: #23293d !important;
            border-color: #323a54 !important;
        }

        #leftSidebar .current-doc-title {
            background: #1c2132 !important;
            border-bottom: 1px solid #252b3f !important;
            padding: 12px 16px !important;
            display: flex !important;
            flex-direction: column !important;
            gap: 4px !important;
        }

        #leftSidebar .current-doc-kicker {
            font-size: 10px !important;
            font-weight: 700 !important;
            color: #2dd4bf !important;
            text-transform: uppercase !important;
            letter-spacing: 0.07em !important;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        #leftSidebar .current-doc-name {
            font-family: var(--font-display) !important;
            font-size: 12.5px !important;
            font-weight: 700 !important;
            color: #f8fafc !important;
            line-height: 1.4 !important;
        }

        /* TOC Search (Dark Admin Rail) */
        #leftSidebar .sidebar-search {
            background: #161925 !important;
            border-bottom: 1px solid #252b3f !important;
            padding: 11px 14px !important;
        }

        #leftSidebar .sidebar-search i {
            color: #64748b !important;
            left: 25px !important;
            font-size: 12.5px !important;
        }

        #leftSidebar .sidebar-search input {
            height: 36px !important;
            background: #1e2334 !important;
            border: 1px solid #2e364f !important;
            color: #f8fafc !important;
            border-radius: 9px !important;
            font-size: 12.5px !important;
            padding: 0 12px 0 32px !important;
            transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease !important;
        }

        #leftSidebar .sidebar-search input::placeholder {
            color: #64748b !important;
        }

        #leftSidebar .sidebar-search input:focus {
            background: #23293d !important;
            border-color: #14b8a6 !important;
            box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.18) !important;
        }

        #leftSidebar .sidebar-content {
            padding: 10px 10px 14px !important;
            flex: 1 !important;
            overflow-y: auto !important;
            background: #161925 !important;
        }

        #leftSidebar .sidebar-content::-webkit-scrollbar-thumb {
            background: #2e364f !important;
        }

        #leftSidebar .sidebar-content::-webkit-scrollbar-thumb:hover {
            background: #434e70 !important;
        }

        /* Admin-Style Tree: Chapters & Articles */
        #leftSidebar .accordion-content .panel,
        #leftSidebar .accordion-content .panel-default {
            background: transparent !important;
            border: none !important;
            border-radius: 0 !important;
            margin-bottom: 6px !important;
            overflow: visible !important;
            box-shadow: none !important;
        }

        #leftSidebar .accordion-content .panel-heading {
            background: transparent !important;
            border: none !important;
            border-radius: 8px !important;
            padding: 8px 10px !important;
            transition: background-color 0.15s ease !important;
        }

        #leftSidebar .accordion-content .panel-heading:hover {
            background: #1f2538 !important;
        }

        #leftSidebar .accordion-content .panel-heading > span {
            line-height: 1.35 !important;
            display: block !important;
        }

        #leftSidebar .accordion-content .panel-heading a {
            color: #f1f5f9 !important;
            font-family: var(--font-display) !important;
            font-size: 11.5px !important;
            font-weight: 700 !important;
            letter-spacing: 0.03em !important;
            text-decoration: none !important;
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            gap: 8px !important;
        }

        #leftSidebar .accordion-content .panel-heading a span {
            color: #f1f5f9 !important;
            line-height: 1.35 !important;
        }

        #leftSidebar .accordion-content .panel-heading a:hover span {
            color: #2dd4bf !important;
        }

        #leftSidebar .accordion-content .panel-heading a::after {
            color: #64748b !important;
            font-size: 10px !important;
        }

        #leftSidebar .accordion-content .panel-body {
            background: transparent !important;
            padding: 3px 0 6px 12px !important;
            margin-left: 10px !important;
            border-left: 1.5px solid #293047 !important;
        }

        #leftSidebar .accordion-content .panel-body ul {
            margin: 0 !important;
            padding: 0 !important;
        }

        #leftSidebar .accordion-content ul li {
            margin: 2px 0 !important;
        }

        #leftSidebar .accordion-content ul li a.constitution_content_link {
            display: block !important;
            color: #cbd5e1 !important;
            font-size: 12.8px !important;
            font-weight: 500 !important;
            line-height: 1.42 !important;
            border-radius: 8px !important;
            margin: 0 !important;
            padding: 7px 10px !important;
            border-left: none !important;
            background: transparent !important;
            transition: background-color 0.15s ease, color 0.15s ease !important;
        }

        #leftSidebar .accordion-content ul li a.constitution_content_link::before {
            display: none !important;
        }

        #leftSidebar .accordion-content ul li a.constitution_content_link:hover {
            background: #1f2538 !important;
            color: #ffffff !important;
            padding-left: 10px !important;
        }

        #leftSidebar .accordion-content ul li a.constitution_content_link.active,
        #leftSidebar .accordion-content ul li a.constitution_content_link.active-article,
        #leftSidebar .accordion-content ul li a.constitution_content_link.active-article-highlight,
        #leftSidebar .accordion-content ul li a.constitution_content_link.toc-active {
            background: #0f766e !important;
            color: #ffffff !important;
            font-weight: 600 !important;
            border-left: none !important;
            padding-left: 10px !important;
            box-shadow: 0 2px 8px rgba(15, 118, 110, 0.35) !important;
        }

        /* Pinned Dark Sidebar Footer (Constitution List) */
        .toc-sidebar-footer {
            padding: 12px 14px !important;
            background: #121520 !important;
            border-top: 1px solid #252b3f !important;
            flex-shrink: 0 !important;
        }

        .toc-sidebar-footer .btn-customised {
            width: 100% !important;
            margin: 0 !important;
            background: #1e2436 !important;
            border: 1px solid #303954 !important;
            color: #f8fafc !important;
            border-radius: 9px !important;
            padding: 9px 12px !important;
            font-size: 12.5px !important;
            font-weight: 600 !important;
            letter-spacing: 0 !important;
            text-transform: none !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 8px !important;
            box-shadow: none !important;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease !important;
        }

        .toc-sidebar-footer .btn-customised i {
            color: #2dd4bf !important;
            transition: color 0.15s ease !important;
        }

        .toc-sidebar-footer .btn-customised:hover {
            background: #0f766e !important;
            border-color: #0f766e !important;
            color: #ffffff !important;
        }

        .toc-sidebar-footer .btn-customised:hover i {
            color: #ffffff !important;
        }

        /* Sidebar Restore Tabs */
        .sidebar-restore-btn {
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            color: #475569 !important;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.08) !important;
        }

        .sidebar-restore-btn:hover {
            background: #f0fdfa !important;
            border-color: #0f766e !important;
            color: #0f766e !important;
        }

        .sidebar-restore-btn .pulse-dot {
            background: #0f766e !important;
            box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.18) !important;
        }

        /* Center Reading Toolbar */
        .workspace-main {
            background-color: var(--lf-textile-color, #e4ecef) !important;
            background-image: var(--lf-textile-image) !important;
        }

        .reading-toolbar {
            background: #ffffff !important;
            border-bottom: 1px solid #e2e8f0 !important;
            height: 58px !important;
            min-height: 58px !important;
            padding: 10px 24px !important;
            display: flex !important;
            align-items: center !important;
            box-sizing: border-box !important;
        }

        .toolbar-icon-btn {
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            color: #334155 !important;
            border-radius: 8px !important;
            box-shadow: none !important;
        }

        .toolbar-icon-btn:hover {
            background: #f1f5f9 !important;
            border-color: #cbd5e1 !important;
            color: #0f766e !important;
        }

        #viewModeSelectorBtn {
            background: #161925 !important;
            border: 1px solid #161925 !important;
            color: #ffffff !important;
            border-radius: 8px !important;
            box-shadow: none !important;
        }

        #viewModeSelectorBtn:hover {
            background: #0f766e !important;
            border-color: #0f766e !important;
        }

        #viewModeSelectorWrap .dropdown-menu {
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            box-shadow: 0 14px 36px rgba(15, 23, 42, 0.12) !important;
            padding: 6px !important;
        }

        #viewModeSelectorWrap .dropdown-item {
            color: #334155 !important;
            border-radius: 6px !important;
        }

        #viewModeSelectorWrap .dropdown-item:hover {
            background: #f1f5f9 !important;
            color: #0f172a !important;
        }

        #viewModeSelectorWrap .dropdown-item.active {
            background: #f0fdfa !important;
            color: #0f766e !important;
        }

        .toolbar-center {
            max-width: none !important;
            min-width: 0 !important;
        }

        .content-search-box {
            background: #f8fafc !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 8px !important;
            height: 36px !important;
            width: auto !important;
            min-width: 240px !important;
            max-width: 340px !important;
            flex: 1 1 260px !important;
            padding: 0 8px 0 11px !important;
            gap: 6px !important;
            overflow: hidden !important;
        }

        .content-search-box:focus-within {
            background: #ffffff !important;
            border-color: #0f766e !important;
            box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.12) !important;
        }

        .content-search-box input {
            flex: 1 1 90px !important;
            min-width: 75px !important;
            width: 100% !important;
            color: #0f172a !important;
            background: transparent !important;
            font-size: 13px !important;
            padding: 0 !important;
        }

        .content-search-box input::placeholder {
            color: #94a3b8 !important;
        }

        .content-search-box > i {
            color: #94a3b8 !important;
            flex-shrink: 0 !important;
            font-size: 13px !important;
        }

        .content-search-box #searchClearBtn {
            flex-shrink: 0 !important;
            color: #64748b !important;
            padding: 2px 4px !important;
        }

        .content-search-box #searchClearBtn:hover {
            color: #0f172a !important;
        }

        .content-search-box .search-matches-count {
            flex-shrink: 0 !important;
            background: #e2e8f0 !important;
            color: #334155 !important;
            font-size: 11px !important;
            font-weight: 700 !important;
            padding: 2px 6px !important;
            border-radius: 5px !important;
            margin-right: 0 !important;
            font-variant-numeric: tabular-nums !important;
        }

        .content-search-box .search-navigation-arrows {
            flex-shrink: 0 !important;
            border-left: 1px solid #e2e8f0 !important;
            padding-left: 5px !important;
            gap: 1px !important;
        }

        .content-search-box .search-navigation-arrows button {
            color: #475569 !important;
            width: 22px !important;
            height: 22px !important;
            border-radius: 5px !important;
        }

        .content-search-box .search-navigation-arrows button:hover {
            background: #f1f5f9 !important;
            color: #0f766e !important;
        }

        /* Crisp Light-Mode Search Match Highlights */
        html body mark.highlight-match {
            background-color: #fef08a !important;
            color: #0f172a !important;
            border-radius: 3px !important;
            padding: 0 2px !important;
            box-shadow: none !important;
        }

        html body mark.highlight-match.active-match,
        html body mark.highlight-match.current-match {
            background-color: #0f766e !important;
            color: #ffffff !important;
            box-shadow: 0 0 0 2px rgba(15, 118, 110, 0.25) !important;
        }

        /* High-Contrast Speech Reader Active Sentence Highlight */
        html body .tts-sentence.active-sentence,
        html body #display_content .tts-sentence.active-sentence,
        html body #acts_expanded_view .tts-sentence.active-sentence,
        html body .split-panel-body .tts-sentence.active-sentence {
            background-color: #161925 !important;
            color: #ffffff !important;
            border-radius: 4px !important;
            padding: 1px 4px !important;
            box-shadow: none !important;
            box-decoration-break: clone;
            -webkit-box-decoration-break: clone;
        }

        .font-adjuster {
            background: #f8fafc !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 8px !important;
        }

        .font-adjuster button,
        .font-adjuster span {
            color: #334155 !important;
        }

        .font-adjuster button:hover {
            background: #e2e8f0 !important;
            color: #0f172a !important;
        }

        /* Reader Body & Redesigned Welcome Card */
        html body .workspace-body {
            background-color: var(--lf-textile-color, #e4ecef) !important;
            background-image: var(--lf-textile-image) !important;
            padding: 0 18px 88px !important;
        }

        html body .reader-container,
        html body .expanded-container {
            max-width: 100% !important;
            width: 100% !important;
        }

        html body .reader-container,
        html body #v-pills-tabContent,
        html body #v-pills-profile,
        html body #display_content {
            overflow: visible !important;
        }

        /* Hide standalone-only chrome when content views are injected into the 3-pane Act Reader */
        html body #display_content .lf-standalone-topbar,
        html body #display_content .lf-standalone-sidebar,
        html body #display_content .lf-drawer-backdrop {
            display: none !important;
        }

        html body #display_content .lf-standalone-shell,
        html body #display_content .lf-standalone-grid,
        html body #display_content .lf-doc-sheet {
            display: block !important;
            padding: 0 !important;
            margin: 0 !important;
            border: none !important;
            border-radius: 0 !important;
            background: transparent !important;
            box-shadow: none !important;
            max-width: none !important;
        }

        @media (max-width: 991px) {
            html body .workspace-body {
                padding-left: 12px !important;
                padding-right: 12px !important;
            }
            html body .reader-container {
                overflow-x: clip !important;
                overflow-y: visible !important;
            }
            html body #display_content .content-meta-header,
            html body #display_content .nav-links {
                flex-wrap: nowrap !important;
                align-items: center !important;
                justify-content: space-between !important;
                gap: 10px !important;
                padding: 13px 16px !important;
            }
            html body #display_content .content-section-title,
            html body #display_content .nav-links span {
                flex: 1 1 auto !important;
                min-width: 0 !important;
                font-size: 14.5px !important;
                line-height: 1.35 !important;
            }
            html body #display_content .btn-bookmark-toggle {
                height: 32px !important;
                padding: 0 11px !important;
                font-size: 12px !important;
                gap: 5px !important;
                flex-shrink: 0 !important;
            }
            html body #display_content .premium-article-container .content,
            html body #display_content > .content {
                padding: 18px 16px 32px !important;
                font-size: var(--reader-font-size, 15px) !important;
            }
        }

        @media (max-width: 480px) {
            html body .workspace-body {
                padding-left: 10px !important;
                padding-right: 10px !important;
            }
            html body #display_content .toc-welcome {
                padding: 22px 16px 20px !important;
            }
            html body #display_content .content-meta-header,
            html body #display_content .nav-links {
                padding: 12px 14px !important;
                gap: 10px !important;
            }
            html body #display_content .content-section-title,
            html body #display_content .nav-links span {
                font-size: 14px !important;
            }
            html body #display_content .btn-bookmark-toggle {
                width: 34px !important;
                height: 34px !important;
                padding: 0 !important;
                border-radius: 50% !important;
            }
            html body #display_content .btn-bookmark-toggle::after {
                display: none !important;
            }
        }

        html body #display_content .toc-welcome {
            max-width: 680px !important;
            width: 100% !important;
            height: auto !important;
            min-height: 0 !important;
            margin: 28px auto 32px !important;
            padding: 36px 36px 28px !important;
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            border-top: 3px solid #0f766e !important;
            border-radius: 16px !important;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.05) !important;
            text-align: left !important;
            display: block !important;
        }

        .lf-welcome-top-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }

        .lf-welcome-kicker {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 5px 12px;
            border-radius: 999px;
            background: #f0fdfa;
            border: 1px solid #ccfbf1;
            color: #0f766e;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .lf-welcome-toc-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 8px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #334155;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }

        .lf-welcome-toc-btn:hover {
            background: #f0fdfa;
            border-color: #0f766e;
            color: #0f766e;
        }

        html body #display_content .toc-welcome h5.lf-welcome-title {
            font-family: var(--font-display) !important;
            font-size: 19px !important;
            font-weight: 800 !important;
            letter-spacing: -0.02em !important;
            line-height: 1.32 !important;
            color: #0f172a !important;
            margin: 0 0 10px 0 !important;
            text-align: left !important;
        }

        html body #display_content .toc-welcome p.lf-welcome-desc {
            color: #475569 !important;
            font-size: 14.5px !important;
            line-height: 1.65 !important;
            margin: 0 0 24px 0 !important;
            max-width: 100% !important;
            text-align: left !important;
        }

        .lf-welcome-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 26px;
        }

        html body #display_content a.lf-welcome-btn-primary {
            display: inline-flex !important;
            align-items: center !important;
            gap: 8px !important;
            padding: 11px 20px !important;
            border-radius: 10px !important;
            background: #161925 !important;
            border: 1px solid #161925 !important;
            color: #ffffff !important;
            font-size: 13.5px !important;
            font-weight: 700 !important;
            text-decoration: none !important;
            box-shadow: none !important;
            transition: background-color 0.15s ease, border-color 0.15s ease !important;
        }

        html body #display_content a.lf-welcome-btn-primary:hover {
            background: #0f766e !important;
            border-color: #0f766e !important;
            color: #ffffff !important;
        }

        html body #display_content a.lf-welcome-btn-secondary {
            display: inline-flex !important;
            align-items: center !important;
            gap: 8px !important;
            padding: 11px 18px !important;
            border-radius: 10px !important;
            background: #ffffff !important;
            border: 1px solid #cbd5e1 !important;
            color: #0f172a !important;
            font-size: 13.5px !important;
            font-weight: 600 !important;
            text-decoration: none !important;
            box-shadow: none !important;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease !important;
        }

        html body #display_content a.lf-welcome-btn-secondary:hover {
            background: #f0fdfa !important;
            border-color: #0f766e !important;
            color: #0f766e !important;
        }

        .lf-welcome-features {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            padding-top: 22px;
            border-top: 1px solid #f1f5f9;
        }

        .lf-welcome-feature {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 11px 13px;
            border-radius: 12px;
            background: linear-gradient(135deg, #ecfdf5 0%, #e0f7f1 100%);
            border: 1px solid #a7f3d0;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .lf-welcome-feature:nth-child(1) {
            background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
            border-color: #a7f3d0;
        }

        .lf-welcome-feature:nth-child(2) {
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            border-color: #bfdbfe;
        }

        .lf-welcome-feature:nth-child(3) {
            background: linear-gradient(135deg, #fefce8 0%, #fef3c7 100%);
            border-color: #fde68a;
        }

        .lf-welcome-feature-icon {
            width: 32px;
            height: 32px;
            min-width: 32px;
            border-radius: 9px;
            background: #ffffff;
            border: 1px solid #99f6e4;
            color: #0f766e;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.06);
        }

        .lf-welcome-feature:nth-child(2) .lf-welcome-feature-icon {
            border-color: #bfdbfe;
            color: #1d4ed8;
        }

        .lf-welcome-feature:nth-child(3) .lf-welcome-feature-icon {
            border-color: #fcd34d;
            color: #b45309;
        }

        .lf-welcome-feature-title {
            font-size: 12.5px;
            font-weight: 700;
            color: #064e3b;
            line-height: 1.3;
            margin-bottom: 2px;
        }

        .lf-welcome-feature:nth-child(2) .lf-welcome-feature-title {
            color: #1e3a8a;
        }

        .lf-welcome-feature:nth-child(3) .lf-welcome-feature-title {
            color: #78350f;
        }

        .lf-welcome-feature-text {
            font-size: 11.5px;
            color: #334155;
            line-height: 1.4;
        }

        @media (max-width: 640px) {
            html body #display_content .toc-welcome {
                margin: 12px auto 20px !important;
                padding: 24px 20px 22px !important;
            }
            html body #display_content .toc-welcome h5.lf-welcome-title {
                font-size: 16.5px !important;
                line-height: 1.35 !important;
            }
            .lf-welcome-features {
                grid-template-columns: 1fr;
            }
            .lf-welcome-actions a {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            html body #display_content .toc-welcome h5.lf-welcome-title {
                font-size: 15.5px !important;
            }
        }

        /* AJAX-Loaded Article & Preamble Content Override (Unified Document Sheet + Sticky Header + Bookmark Pill) */
        html body #display_content .content-header-wrap,
        html body #bodyPanelA .content-header-wrap,
        html body #bodyPanelB .content-header-wrap {
            position: sticky !important;
            top: 0 !important;
            z-index: 25 !important;
            animation: none !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 12px 0 0 0 !important;
            background-color: #ffffff !important;
        }

        html body #display_content .content-header-wrap {
            background-color: var(--lf-textile-color, #e4ecef) !important;
            background-image: var(--lf-textile-image) !important;
        }

        html body #display_content .content-meta-header,
        html body #bodyPanelA .content-meta-header,
        html body #bodyPanelB .content-meta-header {
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            border-bottom: 1px solid #e2e8f0 !important;
            border-radius: 16px 16px 0 0 !important;
            padding: 18px 32px !important;
            margin: 0 !important;
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            justify-content: space-between !important;
            gap: 14px !important;
            flex-wrap: nowrap !important;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04) !important;
        }

        html body #display_content .content-section-title,
        html body #bodyPanelA .content-section-title,
        html body #bodyPanelB .content-section-title {
            order: 1 !important;
            flex: 1 1 0% !important;
            min-width: 0 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: flex-start !important;
            gap: 0 !important;
            margin: 0 !important;
            padding: 0 !important;
            text-align: left !important;
            font-family: var(--font-display) !important;
            font-size: 16px !important;
            font-weight: 700 !important;
            letter-spacing: -0.015em !important;
            color: #0f172a !important;
            line-height: 1.35 !important;
        }

        html body #display_content .content-section-title i,
        html body #bodyPanelA .content-section-title i,
        html body #bodyPanelB .content-section-title i {
            display: none !important;
        }

        html body #display_content .content-act-header,
        html body #bodyPanelA .content-act-header,
        html body #bodyPanelB .content-act-header {
            order: 2 !important;
            margin: 0 0 0 auto !important;
            padding: 0 !important;
            width: auto !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: flex-end !important;
            flex-shrink: 0 !important;
        }

        /* User-Friendly Bookmark Pill Button (Article & Preamble) */
        html body #display_content .btn-bookmark-toggle,
        html body #bodyPanelA .btn-bookmark-toggle,
        html body #bodyPanelB .btn-bookmark-toggle {
            width: auto !important;
            height: 36px !important;
            padding: 0 14px !important;
            margin: 0 !important;
            border-radius: 999px !important;
            background: #f8fafc !important;
            border: 1px solid #cbd5e1 !important;
            color: #334155 !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 7px !important;
            font-family: var(--font) !important;
            font-size: 12.5px !important;
            font-weight: 600 !important;
            cursor: pointer !important;
            box-shadow: none !important;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease !important;
        }

        html body #display_content .btn-bookmark-toggle::after,
        html body #bodyPanelA .btn-bookmark-toggle::after,
        html body #bodyPanelB .btn-bookmark-toggle::after {
            content: 'Bookmark';
            line-height: 1;
        }

        html body #display_content .btn-bookmark-toggle i,
        html body #bodyPanelA .btn-bookmark-toggle i,
        html body #bodyPanelB .btn-bookmark-toggle i {
            font-size: 13px !important;
            color: #64748b !important;
            transition: color 0.15s ease !important;
        }

        html body #display_content .btn-bookmark-toggle:hover,
        html body #bodyPanelA .btn-bookmark-toggle:hover,
        html body #bodyPanelB .btn-bookmark-toggle:hover {
            background: #f0fdfa !important;
            border-color: #0f766e !important;
            color: #0f766e !important;
        }

        html body #display_content .btn-bookmark-toggle:hover i,
        html body #bodyPanelA .btn-bookmark-toggle:hover i,
        html body #bodyPanelB .btn-bookmark-toggle:hover i {
            color: #0f766e !important;
        }

        html body #display_content .btn-bookmark-toggle.is-bookmarked,
        html body #bodyPanelA .btn-bookmark-toggle.is-bookmarked,
        html body #bodyPanelB .btn-bookmark-toggle.is-bookmarked {
            background: #ecfdf5 !important;
            border-color: #0f766e !important;
            color: #065f46 !important;
        }

        html body #display_content .btn-bookmark-toggle.is-bookmarked::after,
        html body #bodyPanelA .btn-bookmark-toggle.is-bookmarked::after,
        html body #bodyPanelB .btn-bookmark-toggle.is-bookmarked::after {
            content: 'Bookmarked';
        }

        html body #display_content .btn-bookmark-toggle.is-bookmarked i,
        html body #bodyPanelA .btn-bookmark-toggle.is-bookmarked i,
        html body #bodyPanelB .btn-bookmark-toggle.is-bookmarked i {
            color: #0d645d !important;
        }

        @media (max-width: 991px) {
            html body #display_content .content-meta-header,
            html body #display_content .nav-links {
                padding: 13px 16px !important;
                gap: 10px !important;
            }
            html body #display_content .content-section-title,
            html body #display_content .nav-links span {
                font-size: 14.5px !important;
            }
            html body #display_content .btn-bookmark-toggle {
                height: 32px !important;
                padding: 0 11px !important;
                font-size: 12px !important;
                gap: 5px !important;
            }
        }

        @media (max-width: 480px) {
            html body #display_content .content-meta-header,
            html body #display_content .nav-links {
                padding: 12px 14px !important;
                gap: 10px !important;
            }
            html body #display_content .content-section-title,
            html body #display_content .nav-links span {
                font-size: 14px !important;
            }
            html body #display_content .btn-bookmark-toggle {
                width: 34px !important;
                height: 34px !important;
                padding: 0 !important;
                border-radius: 50% !important;
            }
            html body #display_content .btn-bookmark-toggle::after {
                display: none !important;
            }
        }

        /* Seamless Article Body Sheet (Aligned 32px Padding, Zero Gap) */
        html body #display_content .premium-article-container,
        html body #bodyPanelA .premium-article-container,
        html body #bodyPanelB .premium-article-container,
        html body #acts_expanded_view .premium-article-container {
            --bg-primary: #ffffff !important;
            --bg-secondary: #f8fafc !important;
            --bg-tertiary: #f1f5f9 !important;
            --card-bg: #ffffff !important;
            --card-bg-hover: #f8fafc !important;
            --border-color: #e2e8f0 !important;
            --border-hover: #cbd5e1 !important;
            --accent: #0f766e !important;
            --accent-light: #0f766e !important;
            --accent-glow: rgba(15, 118, 110, 0.12) !important;
            --accent-gradient: #161925 !important;
            --text-primary: #0f172a !important;
            --text-secondary: #475569 !important;
            --text-muted: #64748b !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            border-top: none !important;
            border-radius: 0 0 16px 16px !important;
            color: #0f172a !important;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05) !important;
        }

        html body #display_content .premium-article-container .article-card,
        html body #bodyPanelA .premium-article-container .article-card,
        html body #bodyPanelB .premium-article-container .article-card {
            background: transparent !important;
            border: none !important;
            border-radius: 0 !important;
            box-shadow: none !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        html body #display_content .premium-article-container .content,
        html body #bodyPanelA .premium-article-container .content,
        html body #bodyPanelB .premium-article-container .content {
            background: transparent !important;
            border: none !important;
            border-radius: 0 !important;
            box-shadow: none !important;
            padding: 26px 32px 38px !important;
            margin: 0 !important;
            color: #1e293b !important;
            font-family: var(--font) !important;
            font-size: var(--reader-font-size, 15.5px) !important;
            font-weight: 400 !important;
            line-height: 1.8 !important;
            letter-spacing: -0.005em !important;
        }

        html body #display_content .premium-article-container .content p,
        html body #display_content .premium-article-container .content li,
        html body #bodyPanelA .premium-article-container .content p,
        html body #bodyPanelB .premium-article-container .content p {
            font-size: inherit !important;
        }

        html body #display_content .premium-article-container .content *,
        html body #bodyPanelA .premium-article-container .content *,
        html body #bodyPanelB .premium-article-container .content *,
        html body #display_content > .content *,
        html body #bodyPanelA > .content *,
        html body #bodyPanelB > .content * {
            font-family: var(--font) !important;
        }

        #display_content .nav-links,
        #bodyPanelA .nav-links,
        #bodyPanelB .nav-links {
            position: sticky !important;
            top: 0 !important;
            z-index: 25 !important;
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            border-bottom: 1px solid #e2e8f0 !important;
            border-radius: 16px 16px 0 0 !important;
            padding: 18px 32px !important;
            margin-top: 12px !important;
            margin-bottom: 0 !important;
            box-shadow: 0 -14px 0 0 var(--lf-textile-color, #e4ecef), 0 4px 12px rgba(15, 23, 42, 0.04) !important;
        }

        #display_content .nav-links span,
        #bodyPanelA .nav-links span,
        #bodyPanelB .nav-links span {
            color: #0f172a !important;
            font-family: var(--font-display) !important;
            font-size: 16px !important;
            font-weight: 700 !important;
        }

        #display_content .nav-links span i,
        #bodyPanelA .nav-links span i,
        #bodyPanelB .nav-links span i {
            color: #0f766e !important;
        }

        #display_content > .content,
        #bodyPanelA > .content,
        #bodyPanelB > .content,
        html body #acts_expanded_view {
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 0 0 16px 16px !important;
            padding: 26px 32px 38px !important;
            color: #1e293b !important;
            font-family: var(--font) !important;
            font-size: var(--reader-font-size, 15.5px) !important;
            font-weight: 400 !important;
            line-height: 1.8 !important;
            letter-spacing: -0.005em !important;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05) !important;
        }

        html body #acts_expanded_view {
            border-radius: 16px !important;
            margin-top: 12px !important;
        }

        html body #acts_expanded_view *:not(i):not(.fa):not(.fa-solid):not(.fa-regular) {
            font-family: var(--font) !important;
        }

        html body #acts_expanded_view p,
        html body #acts_expanded_view div,
        html body #acts_expanded_view li,
        html body #acts_expanded_view span {
            font-size: var(--reader-font-size, 15.5px) !important;
            line-height: 1.8 !important;
            letter-spacing: -0.005em !important;
            color: #1e293b !important;
        }

        html body #acts_expanded_view h1,
        html body #acts_expanded_view h2,
        html body #acts_expanded_view h3,
        html body #acts_expanded_view h4,
        html body #acts_expanded_view h5 {
            font-family: var(--font-display) !important;
            color: #0f172a !important;
            font-weight: 700 !important;
        }

        #display_content .content p,
        #bodyPanelA .content p,
        #bodyPanelB .content p {
            color: #1e293b !important;
            margin-bottom: 16px !important;
            line-height: 1.85 !important;
        }

        #display_content .content p:last-child,
        #bodyPanelA .content p:last-child,
        #bodyPanelB .content p:last-child {
            margin-bottom: 0 !important;
        }

        #display_content .content div,
        #display_content .content li,
        #display_content .article-body,
        #display_content .article-body p,
        #acts_expanded_view p,
        #acts_expanded_view div,
        #acts_expanded_view h1,
        #acts_expanded_view h2,
        #acts_expanded_view h3,
        #acts_expanded_view h4,
        #acts_expanded_view h5 {
            color: #1e293b !important;
        }

        #display_content ::selection,
        #bodyPanelA ::selection,
        #bodyPanelB ::selection {
            background: rgba(15, 118, 110, 0.18) !important;
            color: #0f172a !important;
        }

        /* Crisp Text Selection Popover (Note | Copy | Cite) */
        #textSelectTooltip.text-select-tooltip {
            background: #161925 !important;
            border: 1px solid #2d3548 !important;
            border-radius: 10px !important;
            padding: 5px 6px !important;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.25) !important;
        }

        #textSelectTooltip.text-select-tooltip button {
            color: #ffffff !important;
            background: transparent !important;
            border-radius: 7px !important;
            padding: 6px 11px !important;
            font-size: 12.5px !important;
            font-weight: 600 !important;
            transition: background-color 0.15s ease !important;
        }

        #textSelectTooltip.text-select-tooltip button:hover {
            background: #0f766e !important;
            color: #ffffff !important;
        }

        #textSelectTooltip.text-select-tooltip .tooltip-divider {
            background: rgba(255, 255, 255, 0.16) !important;
        }

        /* Split View Panels */
        .split-panel {
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 12px !important;
        }

        .split-panel.active {
            border-color: #0f766e !important;
            box-shadow: 0 0 0 2px rgba(15, 118, 110, 0.14) !important;
        }

        .split-panel-header {
            background: #f8fafc !important;
            border-bottom: 1px solid #e2e8f0 !important;
            color: #0f172a !important;
        }

        .panel-badge {
            background: #f0fdfa !important;
            color: #0f766e !important;
            border: 1px solid #ccfbf1 !important;
        }

        .loaded-title {
            color: #475569 !important;
        }

        .panel-nav-controls {
            background: #ffffff !important;
            border-color: #e2e8f0 !important;
        }

        .panel-nav-btn i {
            color: #334155 !important;
        }

        .split-article-select {
            background-color: #ffffff !important;
            color: #0f172a !important;
            border: 1px solid #cbd5e1 !important;
        }
        .split-article-select option {
            background-color: #ffffff !important;
            color: #0f172a !important;
        }

        /* Right Sidebar Modules & Notes */
        .sidebar-view-modes {
            background: #f8fafc !important;
            border: 1px solid #e2e8f0 !important;
        }

        .sidebar-view-modes label {
            color: #334155 !important;
        }

        .sidebar-view-modes label i {
            color: #0f766e !important;
        }

        .sidebar-view-btn {
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            color: #334155 !important;
        }

        .sidebar-view-btn:hover {
            background: #f1f5f9 !important;
            color: #0f172a !important;
        }

        .sidebar-view-btn.active {
            background: #f0fdfa !important;
            border-color: #0f766e !important;
            color: #0f766e !important;
        }

        .sidebar-view-btn.active i.fa-circle-check {
            color: #0f766e !important;
        }

        .sidebar-divider {
            background: #e2e8f0 !important;
        }

        .reading-progress-label {
            color: #334155 !important;
        }

        .reading-progress-track {
            background: #e2e8f0 !important;
        }

        .reading-progress-fill {
            background: #0f766e !important;
        }

        .guest-notes-teaser-card {
            background: #f8fafc !important;
            border: 1px dashed #cbd5e1 !important;
        }

        .guest-notes-teaser-card h5 {
            color: #0f172a !important;
        }

        .guest-notes-teaser-card p {
            color: #475569 !important;
        }

        .guest-notes-teaser-card button {
            background: #161925 !important;
            color: #ffffff !important;
        }

        .guest-notes-teaser-card button:hover {
            background: #0f766e !important;
        }

        /* Right Sidebar Advertisement Card (.premium-placeholder-ad & .lf-live-ad-card) */
        #rightSidebar .premium-ad-card {
            margin-top: 4px !important;
        }

        #rightSidebar .premium-placeholder-ad {
            background: #f8fafc !important;
            border: 1px dashed #cbd5e1 !important;
            border-radius: 14px !important;
            padding: 20px 16px !important;
            box-shadow: none !important;
            text-align: center !important;
        }

        #rightSidebar .premium-placeholder-ad .placeholder-icon {
            width: 44px !important;
            height: 44px !important;
            border-radius: 12px !important;
            background: #f0fdfa !important;
            border: 1px solid #ccfbf1 !important;
            margin: 0 auto 12px !important;
        }

        #rightSidebar .premium-placeholder-ad .placeholder-icon i {
            color: #0f766e !important;
            font-size: 18px !important;
        }

        #rightSidebar .premium-placeholder-ad h5 {
            color: #0f172a !important;
            font-family: var(--font-display) !important;
            font-size: 13.5px !important;
            font-weight: 800 !important;
            letter-spacing: 0.02em !important;
            margin-bottom: 6px !important;
        }

        #rightSidebar .premium-placeholder-ad p {
            color: #475569 !important;
            font-size: 12px !important;
            line-height: 1.55 !important;
            margin-bottom: 14px !important;
        }

        #rightSidebar .premium-placeholder-ad .btn-advertise-with-us {
            background: #ffffff !important;
            border: 1px solid #0f766e !important;
            color: #0f766e !important;
            border-radius: 8px !important;
            padding: 9px 12px !important;
            font-size: 12.5px !important;
            font-weight: 700 !important;
            transition: background-color 0.15s ease, color 0.15s ease !important;
        }

        #rightSidebar .premium-placeholder-ad .btn-advertise-with-us:hover {
            background: #0f766e !important;
            border-color: #0f766e !important;
            color: #ffffff !important;
        }

        #rightSidebar .lf-live-ad-card {
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.06) !important;
        }

        .note-textarea,
        .notes-search-sidebar {
            background: #ffffff !important;
            border: 1px solid #cbd5e1 !important;
            color: #0f172a !important;
        }

        .note-textarea:focus,
        .notes-search-sidebar:focus {
            border-color: #0f766e !important;
            box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.12) !important;
        }

        .btn-save-note {
            background: #161925 !important;
            border-color: #161925 !important;
            color: #ffffff !important;
        }

        .btn-save-note:hover {
            background: #0f766e !important;
            border-color: #0f766e !important;
        }

        .btn-clear-note {
            background: #f1f5f9 !important;
            border: 1px solid #e2e8f0 !important;
            color: #334155 !important;
        }

        .notes-filter-tag {
            background: #f8fafc !important;
            border: 1px solid #e2e8f0 !important;
            color: #475569 !important;
        }

        .notes-filter-tag.active {
            background: #0f766e !important;
            border-color: #0f766e !important;
            color: #ffffff !important;
        }

        /* Audio Player Banner (Redesigned Solid-Color Floating Dock) */
        #audioPlayerBanner,
        #audioPlayerBanner.audio-floating-pane {
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 999px !important;
            padding: 6px 10px 6px 8px !important;
            height: 46px !important;
            gap: 10px !important;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.12), 0 2px 6px rgba(15, 23, 42, 0.06) !important;
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
            transition: all 0.22s cubic-bezier(0.4, 0, 0.2, 1) !important;
        }

        #audioPlayerBanner .audio-ctrl-group {
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        #audioPlayerBanner .audio-divider {
            width: 1px;
            height: 20px;
            background: #e2e8f0;
            flex-shrink: 0;
        }

        #audioPlayerBanner #audioPlayBtn {
            width: 32px !important;
            height: 32px !important;
            border-radius: 50% !important;
            background: #161925 !important;
            border: 1px solid #161925 !important;
            color: #ffffff !important;
            font-size: 11px !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        #audioPlayerBanner #audioPlayBtn:hover {
            background: #0f766e !important;
            border-color: #0f766e !important;
        }

        #audioPlayerBanner #audioPauseBtn {
            width: 32px !important;
            height: 32px !important;
            border-radius: 50% !important;
            background: #0f766e !important;
            border: 1px solid #0f766e !important;
            color: #ffffff !important;
            font-size: 11px !important;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }

        #audioPlayerBanner #audioPauseBtn:hover {
            background: #0d645d !important;
        }

        #audioPlayerBanner #audioStopBtn {
            width: 30px !important;
            height: 30px !important;
            border-radius: 50% !important;
            background: #f1f5f9 !important;
            border: 1px solid #e2e8f0 !important;
            color: #475569 !important;
            font-size: 10px !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        }

        #audioPlayerBanner #audioStopBtn:hover {
            background: #fef2f2 !important;
            border-color: #fecaca !important;
            color: #dc2626 !important;
        }

        #audioPlayerBanner .audio-status-wrap {
            margin-left: 0 !important;
            max-width: 115px !important;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        #audioPlayerBanner .audio-status-label {
            display: inline-flex !important;
            align-items: center !important;
            gap: 5px !important;
            padding: 4px 10px !important;
            border-radius: 999px !important;
            background: #f1f5f9 !important;
            border: 1px solid #e2e8f0 !important;
            color: #475569 !important;
            font-size: 10.5px !important;
            font-weight: 700 !important;
            letter-spacing: 0.04em !important;
            text-transform: uppercase !important;
            line-height: 1.1 !important;
            box-shadow: none !important;
        }

        #audioPlayerBanner .audio-status-label.playing,
        #audioPlayerBanner .audio-status-label.active {
            background: #f0fdfa !important;
            border-color: #ccfbf1 !important;
            color: #0f766e !important;
        }

        #audioPlayerBanner #audioModeSelectDropdown {
            height: 30px !important;
            min-width: 122px !important;
            width: auto !important;
            padding: 0 26px 0 11px !important;
            border-radius: 999px !important;
            background-color: #f8fafc !important;
            color: #0f172a !important;
            border: 1px solid #cbd5e1 !important;
            font-size: 12px !important;
            font-weight: 600 !important;
            appearance: none !important;
            -webkit-appearance: none !important;
            background-image: url("data:image/svg+xml;utf8,<svg fill='%23475569' height='18' viewBox='0 0 24 24' width='18' xmlns='http://www.w3.org/2000/svg'><path d='M7 10l5 5 5-5z'/></svg>") !important;
            background-repeat: no-repeat !important;
            background-position: right 7px center !important;
            cursor: pointer !important;
            box-shadow: none !important;
        }

        #audioPlayerBanner #audioModeSelectDropdown:focus {
            border-color: #0f766e !important;
            outline: none !important;
            box-shadow: 0 0 0 2px rgba(15, 118, 110, 0.14) !important;
        }

        #audioPlayerBanner #audioModeSelectDropdown option {
            background: #ffffff !important;
            color: #0f172a !important;
        }

        #audioPlayerBanner .split-layout-btn {
            height: 30px !important;
            padding: 0 10px !important;
            border-radius: 999px !important;
            background: #f8fafc !important;
            border: 1px solid #e2e8f0 !important;
            color: #334155 !important;
            font-size: 11px !important;
            font-weight: 600 !important;
        }

        #audioPlayerBanner .split-layout-btn.active {
            background: #f0fdfa !important;
            border-color: #0f766e !important;
            color: #0f766e !important;
        }

        #audioPlayerBanner #audioSettingsDropdown {
            width: 30px !important;
            height: 30px !important;
            border-radius: 50% !important;
            background: #f8fafc !important;
            border: 1px solid #e2e8f0 !important;
            color: #475569 !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        }

        #audioPlayerBanner #audioSettingsDropdown:hover {
            background: #f0fdfa !important;
            border-color: #0f766e !important;
            color: #0f766e !important;
        }

        #audioPlayerBanner #audioSettingsDropdown i {
            color: inherit !important;
            font-size: 12px !important;
        }

        #audioPlayerBanner .dropdown-menu {
            background-color: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 12px !important;
            box-shadow: 0 14px 36px rgba(15, 23, 42, 0.14) !important;
            bottom: calc(100% + 10px) !important;
            top: auto !important;
            margin-top: 0 !important;
        }

        #audioPlayerBanner .dropdown-header {
            color: #0f172a !important;
            border-bottom: 1px solid #e2e8f0 !important;
            font-family: var(--font-display) !important;
        }

        #audioPlayerBanner #audioVoiceSelect {
            background-color: #f8fafc !important;
            color: #0f172a !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 8px !important;
        }

        #audioPlayerBanner #audioRateLabel {
            color: #0f766e !important;
            font-weight: 700 !important;
        }

        /* Minimize / Restore Button (Works cleanly on BOTH Desktop & Mobile) */
        #audioPlayerBanner .audio-minimize-pill-btn {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 30px !important;
            height: 30px !important;
            border-radius: 50% !important;
            background: #f1f5f9 !important;
            border: 1px solid #e2e8f0 !important;
            color: #475569 !important;
            font-size: 11px !important;
            cursor: pointer !important;
            padding: 0 !important;
            transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        }

        #audioPlayerBanner .audio-minimize-pill-btn:hover {
            background: #e2e8f0 !important;
            color: #0f172a !important;
        }

        #audioPlayerBanner:not(.pill-minimized) .audio-pill-restore-icon {
            display: none !important;
        }

        #audioPlayerBanner.pill-minimized {
            width: 44px !important;
            min-width: 44px !important;
            max-width: 44px !important;
            height: 44px !important;
            padding: 0 !important;
            justify-content: center !important;
            background: #161925 !important;
            border-color: #161925 !important;
            cursor: pointer !important;
        }

        #audioPlayerBanner.pill-minimized:hover {
            background: #0f766e !important;
            border-color: #0f766e !important;
        }

        #audioPlayerBanner.pill-minimized > *:not(.audio-pill-restore-icon) {
            display: none !important;
        }

        #audioPlayerBanner.pill-minimized .audio-pill-restore-icon {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 100% !important;
            height: 100% !important;
            color: #ffffff !important;
            font-size: 16px !important;
            cursor: pointer !important;
        }

        html body.on-welcome-screen #audioPlayerBanner {
            display: none !important;
        }

        /* Mobile Responsive Floating Audio Dock (Fits cleanly on 375px+ screens) */
        @media (max-width: 767px) {
            html body #audioPlayerBanner:not(.pill-minimized),
            html body #audioPlayerBanner.audio-floating-pane:not(.pill-minimized) {
                position: fixed !important;
                left: 50% !important;
                right: auto !important;
                bottom: calc(14px + env(safe-area-inset-bottom, 0px)) !important;
                transform: translateX(-50%) !important;
                width: auto !important;
                max-width: calc(100vw - 20px) !important;
                height: 44px !important;
                padding: 5px 8px !important;
                gap: 6px !important;
                border-radius: 999px !important;
                justify-content: center !important;
                z-index: 1040 !important;
            }

            html body #audioPlayerBanner .audio-divider {
                display: none !important;
            }

            html body #audioPlayerBanner .audio-ctrl-group {
                gap: 4px !important;
            }

            html body #audioPlayerBanner #audioPlayBtn,
            html body #audioPlayerBanner #audioPauseBtn {
                width: 30px !important;
                height: 30px !important;
                font-size: 10px !important;
            }

            html body #audioPlayerBanner #audioStopBtn,
            html body #audioPlayerBanner #audioSettingsDropdown,
            html body #audioPlayerBanner .audio-minimize-pill-btn {
                width: 28px !important;
                height: 28px !important;
                font-size: 10px !important;
            }

            html body #audioPlayerBanner .audio-status-wrap {
                display: none !important;
            }

            html body #audioPlayerBanner #audioModeSelectDropdown {
                min-width: 0 !important;
                width: 112px !important;
                height: 28px !important;
                font-size: 11.5px !important;
                padding: 0 22px 0 9px !important;
                background-position: right 4px center !important;
            }

            html body #audioPlayerBanner.pill-minimized {
                left: 14px !important;
                right: auto !important;
                bottom: calc(16px + env(safe-area-inset-bottom, 0px)) !important;
                transform: none !important;
            }
        }

        /* Back to Top Button */
        .workspace-back-to-top {
            background: #161925 !important;
            color: #ffffff !important;
            border: 1px solid #161925 !important;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.18) !important;
        }

        .workspace-back-to-top:hover {
            background: #0f766e !important;
            border-color: #0f766e !important;
        }

        /* Country Selector Modal (#viewActs) â€” Redesigned Solid-Color UI */
        html body #viewActs .modal-dialog {
            max-width: 860px !important;
        }

        html body #viewActs .modal-content {
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 16px !important;
            color: #0f172a !important;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.24) !important;
            overflow: hidden !important;
        }

        html body #viewActs .modal-header {
            background: #ffffff !important;
            border-bottom: 1px solid #e2e8f0 !important;
            padding: 18px 24px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
        }

        html body #viewActs .modal-title-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        html body #viewActs .modal-title-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: #f0fdfa;
            border: 1px solid #ccfbf1;
            color: #0f766e;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        html body #viewActs .modal-title {
            color: #0f172a !important;
            font-family: var(--font-display) !important;
            font-size: 17px !important;
            font-weight: 800 !important;
            letter-spacing: -0.02em !important;
            margin: 0 !important;
            line-height: 1.25 !important;
        }

        html body #viewActs .modal-subtitle {
            font-size: 12.5px;
            color: #64748b;
            margin: 2px 0 0 0;
            font-weight: 500;
        }

        html body #viewActs .close {
            width: 34px !important;
            height: 34px !important;
            padding: 0 !important;
            margin: 0 !important;
            border-radius: 8px !important;
            background: #f8fafc !important;
            border: 1px solid #e2e8f0 !important;
            opacity: 1 !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            text-shadow: none !important;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease !important;
        }

        html body #viewActs .close span {
            color: #475569 !important;
            font-size: 20px !important;
            line-height: 1 !important;
        }

        html body #viewActs .close:hover {
            background: #fef2f2 !important;
            border-color: #fecaca !important;
        }

        html body #viewActs .close:hover span {
            color: #dc2626 !important;
        }

        html body #viewActs .modal-body {
            background: #ffffff !important;
            padding: 20px 24px 24px !important;
            color: #0f172a !important;
            max-height: 75vh !important;
            overflow-y: auto !important;
        }

        html body #viewActs .dataTables_wrapper {
            color: #334155 !important;
            font-family: var(--font) !important;
        }

        html body #viewActs .dataTables_wrapper .dataTables_length,
        html body #viewActs .dataTables_wrapper .dataTables_filter {
            margin-bottom: 16px !important;
            font-size: 13px !important;
            color: #475569 !important;
            font-weight: 500 !important;
        }

        html body #viewActs .dataTables_wrapper .dataTables_length select {
            background: #f8fafc !important;
            border: 1px solid #cbd5e1 !important;
            color: #0f172a !important;
            border-radius: 8px !important;
            padding: 5px 10px !important;
            margin: 0 6px !important;
            font-weight: 600 !important;
            outline: none !important;
        }

        html body #viewActs .dataTables_wrapper .dataTables_filter input {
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

        html body #viewActs .dataTables_wrapper .dataTables_filter input:focus,
        html body #viewActs .dataTables_wrapper .dataTables_length select:focus {
            background: #ffffff !important;
            border-color: #0f766e !important;
            box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.14) !important;
        }

        html body #viewActs table.dataTable,
        html body #viewActs .table {
            width: 100% !important;
            background: #ffffff !important;
            color: #0f172a !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 12px !important;
            border-collapse: separate !important;
            border-spacing: 0 !important;
            overflow: hidden !important;
            margin-bottom: 16px !important;
        }

        html body #viewActs table.dataTable thead th {
            background: #f8fafc !important;
            color: #475569 !important;
            font-size: 11px !important;
            font-weight: 700 !important;
            letter-spacing: 0.05em !important;
            text-transform: uppercase !important;
            padding: 12px 16px !important;
            border-bottom: 1px solid #e2e8f0 !important;
            border-top: none !important;
        }

        html body #viewActs table.dataTable tbody tr,
        html body #viewActs table.dataTable tbody tr.odd,
        html body #viewActs table.dataTable tbody tr.even {
            background: #ffffff !important;
            background-color: #ffffff !important;
            transition: background-color 0.12s ease !important;
        }

        html body #viewActs table.dataTable tbody tr.even {
            background-color: #fafcff !important;
        }

        html body #viewActs table.dataTable tbody tr:hover {
            background-color: #f0fdfa !important;
        }

        html body #viewActs table.dataTable tbody td {
            background: transparent !important;
            border-top: 1px solid #f1f5f9 !important;
            border-bottom: none !important;
            padding: 12px 16px !important;
            color: #334155 !important;
            font-size: 13.5px !important;
            vertical-align: middle !important;
        }

        html body #viewActs table.dataTable tbody td:first-child {
            font-weight: 600 !important;
            color: #0f172a !important;
            white-space: nowrap !important;
        }

        html body #viewActs table.dataTable tbody td:last-child {
            font-weight: 600 !important;
            color: #64748b !important;
            font-variant-numeric: tabular-nums !important;
            white-space: nowrap !important;
        }

        html body #viewActs table.dataTable tbody a {
            color: #0f766e !important;
            font-weight: 600 !important;
            font-size: 13px !important;
            text-decoration: none !important;
            line-height: 1.45 !important;
        }

        html body #viewActs table.dataTable tbody a:hover {
            color: #0d645d !important;
            text-decoration: underline !important;
        }

        html body #viewActs .dataTables_wrapper .dataTables_info {
            font-size: 12.5px !important;
            color: #64748b !important;
            padding-top: 10px !important;
        }

        html body #viewActs .dataTables_wrapper .dataTables_paginate {
            padding-top: 8px !important;
            display: flex !important;
            align-items: center !important;
            gap: 4px !important;
            flex-wrap: wrap !important;
            justify-content: flex-end !important;
        }

        html body #viewActs .dataTables_wrapper .dataTables_paginate .paginate_button {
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

        html body #viewActs .dataTables_wrapper .dataTables_paginate .paginate_button:hover:not(.disabled):not(.current) {
            background: #f0fdfa !important;
            border-color: #0f766e !important;
            color: #0f766e !important;
        }

        html body #viewActs .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        html body #viewActs .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            background: #161925 !important;
            border-color: #161925 !important;
            color: #ffffff !important;
        }

        html body #viewActs .dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
            opacity: 0.45 !important;
            cursor: not-allowed !important;
        }

        @media (max-width: 767px) {
            html body #viewActs .dataTables_wrapper {
                display: flex !important;
                flex-wrap: wrap !important;
                align-items: center !important;
                column-gap: 8px !important;
                row-gap: 12px !important;
            }
            html body #viewActs .dataTables_wrapper::after {
                display: none !important;
                content: none !important;
            }
            html body #viewActs .dataTables_wrapper .dataTables_filter {
                order: 1 !important;
                float: none !important;
                flex: 1 1 0% !important;
                min-width: 0 !important;
                margin: 0 !important;
                text-align: left !important;
            }
            html body #viewActs .dataTables_wrapper .dataTables_filter label {
                position: relative !important;
                display: flex !important;
                align-items: center !important;
                width: 100% !important;
                margin: 0 !important;
                font-size: 0 !important;
                line-height: 1 !important;
            }
            html body #viewActs .dataTables_wrapper .dataTables_filter label::before {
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
            html body #viewActs .dataTables_wrapper .dataTables_filter input {
                width: 100% !important;
                min-width: 0 !important;
                height: 40px !important;
                margin: 0 !important;
                padding: 0 12px 0 34px !important;
                border-radius: 10px !important;
                font-size: 16px !important;
                box-sizing: border-box !important;
                touch-action: manipulation !important;
            }
            html body #viewActs .dataTables_wrapper .dataTables_length {
                order: 2 !important;
                float: none !important;
                flex: 0 0 auto !important;
                margin: 0 !important;
                text-align: right !important;
            }
            html body #viewActs .dataTables_wrapper .dataTables_length label {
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
            }
            html body #viewActs .dataTables_wrapper .dataTables_length label:focus-within {
                background: #ffffff !important;
                border-color: #0f766e !important;
                box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.14) !important;
            }
            html body #viewActs .dataTables_wrapper .dataTables_length label::before {
                content: "Show" !important;
                font-size: 11px !important;
                font-weight: 700 !important;
                text-transform: uppercase !important;
                letter-spacing: 0.04em !important;
                color: #64748b !important;
                white-space: nowrap !important;
            }
            html body #viewActs .dataTables_wrapper .dataTables_length select {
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
                touch-action: manipulation !important;
            }
            html body #viewActs .dataTables_wrapper table.dataTable,
            html body #viewActs .dataTables_wrapper .table-responsive {
                order: 3 !important;
                flex: 0 0 100% !important;
                width: 100% !important;
            }
            html body #viewActs .dataTables_wrapper .dataTables_info {
                order: 4 !important;
                float: none !important;
                flex: 0 0 100% !important;
                width: 100% !important;
                text-align: center !important;
            }
            html body #viewActs .dataTables_wrapper .dataTables_paginate {
                order: 5 !important;
                float: none !important;
                flex: 0 0 100% !important;
                width: 100% !important;
                justify-content: center !important;
            }
            html[data-theme="dark"] body #viewActs .dataTables_wrapper .dataTables_filter label::before {
                background-color: #94a3b8 !important;
            }
            html[data-theme="dark"] body #viewActs .dataTables_wrapper .dataTables_length label {
                background: #1a2234 !important;
                border-color: #2b364f !important;
            }
            html[data-theme="dark"] body #viewActs .dataTables_wrapper .dataTables_length label:focus-within {
                background: #0f1523 !important;
                border-color: #14b8a6 !important;
            }
            html[data-theme="dark"] body #viewActs .dataTables_wrapper .dataTables_length label::before {
                color: #94a3b8 !important;
            }
            html[data-theme="dark"] body #viewActs .dataTables_wrapper .dataTables_length select {
                color: #f8fafc !important;
            }
            html body #tocSearch,
            html body #docSearchInput,
            html body .toolbar-search input,
            html body .sidebar-search input {
                font-size: 16px !important;
                touch-action: manipulation !important;
            }
        }

        /* Subtle Light Scrollbars */
        .sidebar-content::-webkit-scrollbar,
        .workspace-body::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar-content::-webkit-scrollbar-track,
        .workspace-body::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar-content::-webkit-scrollbar-thumb,
        .workspace-body::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 999px;
        }

        .sidebar-content::-webkit-scrollbar-thumb:hover,
        .workspace-body::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
<style id="lf-legislation-reader-extras">
    /* Strip Bootstrap white .list-group-item boxes inside Dark Left TOC Rail (Amendments / Regulations) */
    html body #leftSidebar .panel-body a.list-group-item,
    html body #leftSidebar a.amendments_content_link,
    html body #leftSidebar a.amended_regulation_content_link {
        background: transparent !important;
        background-color: transparent !important;
        border: none !important;
        border-radius: 8px !important;
        color: #cbd5e1 !important;
        padding: 8px 12px !important;
        margin: 2px 0 !important;
        font-size: 13px !important;
        line-height: 1.45 !important;
        display: block !important;
        transition: background-color 0.15s ease, color 0.15s ease !important;
    }

    html body #leftSidebar .panel-body a.list-group-item li,
    html body #leftSidebar a.amendments_content_link li,
    html body #leftSidebar a.amended_regulation_content_link li {
        color: inherit !important;
        list-style: none !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    html body #leftSidebar .panel-body a.list-group-item:hover,
    html body #leftSidebar a.amendments_content_link:hover,
    html body #leftSidebar a.amended_regulation_content_link:hover {
        background: rgba(255, 255, 255, 0.06) !important;
        color: #ffffff !important;
    }

    /* Active TOC Section Highlight across ALL Legislation Views (Matches Ghana Constitution Teal Pill) */
    html body #leftSidebar .panel-body a.active-article-highlight,
    html body #leftSidebar .panel-body a.pre_content_active,
    html body #leftSidebar .panel-body a.toc-active,
    html body #leftSidebar a.pre_content_link.active-article-highlight,
    html body #leftSidebar a.post_content_link.active-article-highlight,
    html body #leftSidebar a.regulation_content_link.active-article-highlight,
    html body #leftSidebar a.regulation_content_link.pre_content_active,
    html body #leftSidebar a.regulation_content_link.toc-active,
    html body #leftSidebar a.constitutional_content_link.active-article-highlight,
    html body #leftSidebar a.executive_content_link.active-article-highlight,
    html body #leftSidebar a.amended_content_link.active-article-highlight,
    html body #leftSidebar a.amendments_content_link.active-article-highlight,
    html body #leftSidebar a.amended_regulation_content_link.active-article-highlight,
    html body #leftSidebar a.amended_regulation_content_link.pre_content_active,
    html body #leftSidebar a.amended_regulation_content_link.toc-active,
    html body #leftSidebar a.content_link.active-article-highlight,
    html body #leftSidebar .panel-body a.active-article-highlight.inactive-window {
        background: #0f766e !important;
        background-color: #0f766e !important;
        color: #ffffff !important;
        border: 1px solid #0f766e !important;
        border-radius: 8px !important;
        font-weight: 600 !important;
        box-shadow: 0 2px 8px rgba(15, 118, 110, 0.35) !important;
    }

    html body #leftSidebar .panel-body a.active-article-highlight span,
    html body #leftSidebar .panel-body a.pre_content_active span,
    html body #leftSidebar .panel-body a.toc-active span,
    html body #leftSidebar .panel-body a.active-article-highlight i,
    html body #leftSidebar a.pre_content_link.active-article-highlight span,
    html body #leftSidebar a.post_content_link.active-article-highlight span,
    html body #leftSidebar a.regulation_content_link.active-article-highlight span,
    html body #leftSidebar a.regulation_content_link.toc-active span,
    html body #leftSidebar .panel-body a.active-article-highlight.inactive-window span {
        color: #ffffff !important;
    }

    html body #leftSidebar .panel-body a.active-article-highlight::before,
    html body #leftSidebar .panel-body a.pre_content_active::before,
    html body #leftSidebar .panel-body a.toc-active::before {
        background: #ffffff !important;
    }

    /* Legislation Find An Act Button in Dark Left TOC Rail */
    html body #leftSidebar .btn-customised,
    html body .toc-sidebar .btn-find-act,
    html body .toc-sidebar a.btn-find-act,
    html body .toc-sidebar button.btn-find-act {
        width: 100% !important;
        background: rgba(255, 255, 255, 0.06) !important;
        border: 1px solid rgba(255, 255, 255, 0.14) !important;
        color: #f8fafc !important;
        border-radius: 10px !important;
        padding: 9px 14px !important;
        font-size: 12.5px !important;
        font-weight: 700 !important;
        letter-spacing: 0.03em !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 6px !important;
        transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease !important;
    }
    html body #leftSidebar .btn-customised i {
        color: #34d399 !important;
    }
    html body #leftSidebar .btn-customised:hover,
    html body .toc-sidebar .btn-find-act:hover {
        background: #0f766e !important;
        border-color: #0f766e !important;
        color: #ffffff !important;
    }
    html body #leftSidebar .btn-customised:hover i {
        color: #ffffff !important;
    }
    /* Light-Mode Split View Panels */
    html body .split-panel {
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 14px !important;
        color: #1e293b !important;
    }
    html body .split-panel.active {
        border-color: #0f766e !important;
        box-shadow: 0 8px 24px rgba(15, 118, 110, 0.08) !important;
    }
    html body .split-panel-header {
        background: #f8fafc !important;
        border-bottom: 1px solid #e2e8f0 !important;
        color: #0f172a !important;
    }
    html body .split-panel-header .panel-badge {
        background: #f0fdfa !important;
        color: #0f766e !important;
        border: 1px solid #ccfbf1 !important;
    }
    html body .split-panel-header .panel-nav-controls {
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
    }
    html body .split-panel-header .panel-nav-btn i {
        color: #475569 !important;
    }
    html body .split-panel-body,
    html body .split-panel-body p,
    html body .split-panel-body div,
    html body .split-panel-body span {
        color: #1e293b !important;
    }
</style>

@include('partials._global_dark_theme_sync')
@include('partials._reader_quick_jump')
