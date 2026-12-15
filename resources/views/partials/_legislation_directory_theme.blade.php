{{-- Shared Solid-Color UI Theme for Legislation Directory Pages (Existing Laws / New Laws / Case Laws) --}}
@include('partials._constitution_directory_theme')
<style id="lf-legislation-directory-theme">
    html body.has-scrollable-wrapper,
    html body .main-wrapper-scrollable {
        background-color: var(--lf-textile-color, #e4ecef) !important;
        background-image: var(--lf-textile-image) !important;
        color: #0f172a !important;
    }

    /* Hide off-canvas mobile sidebar trigger/backdrop since menu sits cleanly on top */
    html body .mobile-sidebar-toggle-btn,
    html body .mobile-sidebar-backdrop,
    html body .mobile-sidebar-close-header {
        display: none !important;
    }

    /* 2-Column Image-1 Layout (Top Menu + Wide Table on Left 9 cols, Ads/Feed on Right 3 cols) */
    html body .main-wrapper-scrollable > .container-fluid:has(#leftSidebarCol) {
        max-width: 1400px !important;
        margin-left: auto !important;
        margin-right: auto !important;
        padding-left: 28px !important;
        padding-right: 28px !important;
    }

    html body .main-wrapper-scrollable > .container-fluid > .row:has(#leftSidebarCol) {
        display: grid !important;
        grid-template-columns: minmax(0, 9fr) minmax(260px, 3fr) !important;
        grid-template-rows: auto 1fr !important;
        column-gap: 28px !important;
        row-gap: 18px !important;
        align-items: start !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
    }

    html body .main-wrapper-scrollable > .container-fluid > .row:has(#leftSidebarCol) > #leftSidebarCol {
        grid-column: 1 !important;
        grid-row: 1 !important;
        position: static !important;
        transform: none !important;
        width: 100% !important;
        max-width: 100% !important;
        flex: none !important;
        padding: 0 !important;
        margin: 0 !important;
        height: auto !important;
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
        overflow: visible !important;
        z-index: 20 !important;
    }

    html body .main-wrapper-scrollable > .container-fluid > .row:has(#leftSidebarCol) > .col-lg-6 {
        grid-column: 1 !important;
        grid-row: 2 !important;
        width: 100% !important;
        max-width: 100% !important;
        flex: none !important;
        padding: 0 !important;
        margin: 0 !important;
    }

    html body .main-wrapper-scrollable > .container-fluid > .row:has(#leftSidebarCol) > .col-lg-3:last-child {
        grid-column: 2 !important;
        grid-row: 1 / span 2 !important;
        width: 100% !important;
        max-width: 100% !important;
        flex: none !important;
        padding: 0 !important;
        margin: 0 !important;
    }

    /* Turn Left Sidebar Card into Clean Top Heading + Horizontal Pill Bar (Matching Image 1) */
    html body #leftSidebarCol .premium-sidebar-card {
        background: transparent !important;
        border: none !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        padding: 0 !important;
        position: static !important;
        overflow: visible !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
    }

    html body #leftSidebarCol .premium-sidebar-card > div:first-child {
        background: transparent !important;
        border: none !important;
        padding: 0 0 14px 0 !important;
    }

    html body #leftSidebarCol .premium-sidebar-card h5 {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif !important;
        color: #0f172a !important;
        font-weight: 800 !important;
        font-size: 2rem !important;
        letter-spacing: -0.03em !important;
        line-height: 1.15 !important;
        margin: 0 !important;
    }

    html body #leftSidebarCol .premium-sidebar-card h5 i {
        display: none !important;
    }

    html body #leftSidebarCol #sidebarNav.vertical-nav-group {
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 12px !important;
        padding: 5px !important;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04) !important;
        display: flex !important;
        flex-direction: row !important;
        flex-wrap: wrap !important;
        align-items: center !important;
        justify-content: flex-start !important;
        gap: 4px !important;
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
        overflow: visible !important;
    }

    html body #leftSidebarCol .vertical-nav-link {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 5px !important;
        padding: 7px 9px !important;
        border-radius: 8px !important;
        border: none !important;
        background: transparent !important;
        color: #475569 !important;
        font-size: 12px !important;
        font-weight: 600 !important;
        text-decoration: none !important;
        white-space: nowrap !important;
        flex-shrink: 0 !important;
        transition: background-color 0.15s ease, color 0.15s ease !important;
    }

    html body #leftSidebarCol .vertical-nav-link i {
        margin-right: 0 !important;
        width: auto !important;
        color: #64748b !important;
        font-size: 11.5px !important;
        transition: color 0.15s ease !important;
    }

    html body #leftSidebarCol .vertical-nav-link:hover {
        background: #f0fdfa !important;
        color: #0f766e !important;
    }

    html body #leftSidebarCol .vertical-nav-link:hover i {
        color: #0f766e !important;
    }

    html body #leftSidebarCol .vertical-nav-link.active {
        background: #0f766e !important;
        color: #ffffff !important;
        font-weight: 700 !important;
        box-shadow: none !important;
    }

    html body #leftSidebarCol .vertical-nav-link.active i {
        color: #ffffff !important;
    }

    /* Decree Group as Clean Horizontal Tab Dropdown */
    html body #leftSidebarCol .sidebar-decree-group {
        position: relative !important;
        border: none !important;
        padding: 0 !important;
        margin: 0 !important;
    }

    html body #leftSidebarCol .sidebar-group-header {
        display: inline-flex !important;
        align-items: center !important;
        gap: 7px !important;
        padding: 8px 15px !important;
        border-radius: 9px !important;
        color: #475569 !important;
        font-size: 13.5px !important;
        font-weight: 600 !important;
        text-transform: none !important;
        letter-spacing: 0 !important;
        cursor: pointer !important;
        white-space: nowrap !important;
        transition: background-color 0.15s ease, color 0.15s ease !important;
    }

    html body #leftSidebarCol .sidebar-group-header:hover,
    html body #leftSidebarCol .sidebar-decree-group.expanded .sidebar-group-header {
        background: #f0fdfa !important;
        color: #0f766e !important;
    }

    html body #leftSidebarCol .sidebar-group-header i {
        margin-right: 0 !important;
        width: auto !important;
        color: #64748b !important;
        font-size: 13px !important;
    }

    html body #leftSidebarCol .sidebar-group-header:hover i,
    html body #leftSidebarCol .sidebar-decree-group.expanded .sidebar-group-header i {
        color: #0f766e !important;
    }

    html body #leftSidebarCol .sidebar-group-header .decree-chevron {
        font-size: 11px !important;
        margin-left: 2px !important;
        transition: transform 0.2s ease !important;
    }

    html body #leftSidebarCol .sidebar-decree-group.expanded .decree-chevron {
        transform: rotate(90deg) !important;
    }

    html body #leftSidebarCol .decree-sub-links {
        display: none !important;
        position: absolute !important;
        top: calc(100% + 8px) !important;
        left: 0 !important;
        min-width: 175px !important;
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 12px !important;
        padding: 6px !important;
        box-shadow: 0 14px 32px rgba(15, 23, 42, 0.14) !important;
        z-index: 60 !important;
        flex-direction: column !important;
        gap: 3px !important;
        max-height: none !important;
        opacity: 1 !important;
        overflow: visible !important;
    }

    html body #leftSidebarCol .sidebar-decree-group.expanded .decree-sub-links {
        display: flex !important;
    }

    html body #leftSidebarCol .decree-sub-links .decree-sub-link {
        width: 100% !important;
        padding: 8px 12px !important;
        justify-content: flex-start !important;
    }

    /* Allow long Act / Case titles in Column 1 to wrap cleanly (including on hover) */
    html body table#datatable tbody td:first-child,
    html body table#datatable tbody tr:hover td:first-child,
    html body table.dataTable tbody td:first-child,
    html body table.dataTable tbody tr:hover td:first-child {
        white-space: normal !important;
        word-break: break-word !important;
        line-height: 1.5 !important;
    }

    html body table#datatable tbody td:last-child,
    html body table.dataTable tbody td:last-child {
        white-space: nowrap !important;
        text-align: right !important;
    }

    html body table#datatable thead th:last-child,
    html body table.dataTable thead th:last-child {
        text-align: right !important;
    }

    /* Right Sidebar Cards Spacing */
    html body .col-lg-3 .premium-placeholder-ad {
        margin-bottom: 20px !important;
    }

    @media (max-width: 991px) {
        html body .main-wrapper-scrollable > .container-fluid:has(#leftSidebarCol) {
            padding-left: 16px !important;
            padding-right: 16px !important;
        }
        html body .main-wrapper-scrollable > .container-fluid > .row:has(#leftSidebarCol) {
            grid-template-columns: 1fr !important;
            row-gap: 18px !important;
        }
        html body .main-wrapper-scrollable > .container-fluid > .row:has(#leftSidebarCol) > .col-lg-3:last-child {
            grid-column: 1 !important;
            grid-row: 3 !important;
        }
        html body #leftSidebarCol .premium-sidebar-card h5 {
            font-size: 1.55rem !important;
        }
        html body #leftSidebarCol #sidebarNav.vertical-nav-group {
            display: grid !important;
            grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
            align-items: stretch !important;
            gap: 8px !important;
            padding: 8px !important;
        }
        html body #leftSidebarCol #sidebarNav > .vertical-nav-link,
        html body #leftSidebarCol #sidebarNav .sidebar-group-header {
            width: 100% !important;
            min-height: 40px !important;
            padding: 9px 11px !important;
            border-radius: 10px !important;
            background: #f8fafc !important;
            border: 1px solid #e2e8f0 !important;
            font-size: 12.5px !important;
            font-weight: 600 !important;
            justify-content: flex-start !important;
            gap: 8px !important;
            white-space: normal !important;
            line-height: 1.25 !important;
            text-align: left !important;
        }
        html body #leftSidebarCol #sidebarNav > .vertical-nav-link i,
        html body #leftSidebarCol #sidebarNav .sidebar-group-header > i:first-child {
            width: 15px !important;
            text-align: center !important;
            flex-shrink: 0 !important;
            font-size: 12px !important;
        }
        html body #leftSidebarCol #sidebarNav > .vertical-nav-link.active {
            background: #0f766e !important;
            border-color: #0f766e !important;
            color: #ffffff !important;
        }
        html body #leftSidebarCol #sidebarNav .sidebar-decree-group {
            width: 100% !important;
            display: flex !important;
            flex-direction: column !important;
        }
        html body #leftSidebarCol #sidebarNav .sidebar-group-header .decree-chevron {
            margin-left: auto !important;
            flex-shrink: 0 !important;
        }
        html body #leftSidebarCol #sidebarNav .sidebar-decree-group:has(.decree-sub-link.active) .sidebar-group-header {
            background: #f0fdfa !important;
            border-color: #99f6e4 !important;
            color: #0f766e !important;
        }
        html body #leftSidebarCol #sidebarNav .decree-sub-links {
            top: calc(100% + 6px) !important;
            left: 0 !important;
            right: auto !important;
            min-width: 100% !important;
            width: max-content !important;
            max-width: calc(100vw - 48px) !important;
            padding: 6px !important;
            gap: 4px !important;
        }
        html body #leftSidebarCol #sidebarNav .decree-sub-links .decree-sub-link {
            min-height: 38px !important;
            padding: 8px 12px !important;
            border-radius: 8px !important;
            background: transparent !important;
            border: 1px solid transparent !important;
            font-size: 12.5px !important;
            justify-content: flex-start !important;
            gap: 8px !important;
            white-space: nowrap !important;
        }
        html body #leftSidebarCol #sidebarNav .decree-sub-links .decree-sub-link.active {
            background: #0f766e !important;
            border-color: #0f766e !important;
            color: #ffffff !important;
        }
    }

    @media (max-width: 767px) {
        html body #leftSidebarCol #sidebarNav.vertical-nav-group {
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 8px !important;
            padding: 8px !important;
        }
    }
    /* Dark Theme Overrides for Legislation Directories (New Laws, Existing Laws, Case Laws) */
    html[data-theme="dark"] body.has-scrollable-wrapper,
    html[data-theme="dark"] body .main-wrapper-scrollable {
        background: #0b0f1a !important;
        background-color: #0b0f1a !important;
        color: #f8fafc !important;
    }

    html[data-theme="dark"] body #leftSidebarCol .premium-sidebar-card {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
    }

    html[data-theme="dark"] body #leftSidebarCol .premium-sidebar-card h5 {
        color: #f8fafc !important;
        -webkit-text-fill-color: #f8fafc !important;
    }

    html[data-theme="dark"] body #leftSidebarCol #sidebarNav.vertical-nav-group {
        background: #131926 !important;
        border-color: #232b3e !important;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.35) !important;
    }

    html[data-theme="dark"] body #leftSidebarCol .vertical-nav-link,
    html[data-theme="dark"] body #leftSidebarCol .sidebar-group-header {
        background: transparent !important;
        color: #cbd5e1 !important;
        border-color: transparent !important;
    }

    html[data-theme="dark"] body #leftSidebarCol .vertical-nav-link i,
    html[data-theme="dark"] body #leftSidebarCol .sidebar-group-header i {
        color: #94a3b8 !important;
    }

    html[data-theme="dark"] body #leftSidebarCol .vertical-nav-link:hover,
    html[data-theme="dark"] body #leftSidebarCol .sidebar-group-header:hover,
    html[data-theme="dark"] body #leftSidebarCol .sidebar-decree-group.expanded .sidebar-group-header {
        background: rgba(20, 184, 166, 0.14) !important;
        color: #14b8a6 !important;
    }

    html[data-theme="dark"] body #leftSidebarCol .vertical-nav-link:hover i,
    html[data-theme="dark"] body #leftSidebarCol .sidebar-group-header:hover i,
    html[data-theme="dark"] body #leftSidebarCol .sidebar-decree-group.expanded .sidebar-group-header i {
        color: #14b8a6 !important;
    }

    html[data-theme="dark"] body #leftSidebarCol .vertical-nav-link.active {
        background: #0f766e !important;
        color: #ffffff !important;
    }

    html[data-theme="dark"] body #leftSidebarCol .vertical-nav-link.active i {
        color: #ffffff !important;
    }

    html[data-theme="dark"] body #leftSidebarCol .decree-sub-links {
        background: #131926 !important;
        border-color: #232b3e !important;
        box-shadow: 0 14px 32px rgba(0, 0, 0, 0.5) !important;
    }

    @media (max-width: 991px) {
        html[data-theme="dark"] body #leftSidebarCol #sidebarNav > .vertical-nav-link:not(.active),
        html[data-theme="dark"] body #leftSidebarCol #sidebarNav .sidebar-group-header {
            background: #1a2234 !important;
            border-color: #2b364f !important;
            color: #cbd5e1 !important;
        }
        html[data-theme="dark"] body #leftSidebarCol #sidebarNav > .vertical-nav-link.active,
        html[data-theme="dark"] body #leftSidebarCol #sidebarNav .decree-sub-links .decree-sub-link.active {
            background: #0f766e !important;
            border-color: #0f766e !important;
            color: #ffffff !important;
        }
        html[data-theme="dark"] body #leftSidebarCol #sidebarNav .sidebar-decree-group:has(.decree-sub-link.active) .sidebar-group-header {
            background: rgba(20, 184, 166, 0.14) !important;
            border-color: rgba(20, 184, 166, 0.35) !important;
            color: #14b8a6 !important;
        }
        html[data-theme="dark"] body #leftSidebarCol #sidebarNav .decree-sub-links .decree-sub-link:not(.active) {
            background: transparent !important;
            border-color: transparent !important;
        }
    }
</style>
<script>
    document.addEventListener('click', function(e) {
        var dg = document.getElementById('decreeGroup');
        if (!dg) return;
        if (e.target.closest('.decree-sub-link') || !dg.contains(e.target)) {
            dg.classList.remove('expanded');
        }
    });
</script>
