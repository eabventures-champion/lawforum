{{-- Shared Solid-Color UI Theme for Legislation Directory Pages (Existing Laws / New Laws) --}}
@include('partials._constitution_directory_theme')
<style id="lf-legislation-directory-theme">
    html body.has-scrollable-wrapper,
    html body .main-wrapper-scrollable {
        background: #f8fafc !important;
        color: #0f172a !important;
    }

    /* Left Category Sidebar Card */
    html body .premium-sidebar-card {
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        border-top: 3px solid #0f766e !important;
        border-radius: 16px !important;
        box-shadow: 0 10px 28px rgba(15, 23, 42, 0.05) !important;
        color: #0f172a !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
    }

    html body .premium-sidebar-card > div:first-child {
        background: #ffffff !important;
        border-bottom: 1px solid #e2e8f0 !important;
    }

    html body .premium-sidebar-card h5 {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif !important;
        color: #0f172a !important;
        font-weight: 800 !important;
        font-size: 14.5px !important;
    }

    html body .premium-sidebar-card h5 i {
        color: #0f766e !important;
    }

    html body .vertical-nav-group {
        padding: 10px !important;
        display: flex !important;
        flex-direction: column !important;
        gap: 4px !important;
    }

    html body .vertical-nav-link {
        display: flex !important;
        align-items: center !important;
        padding: 10px 14px !important;
        border-radius: 10px !important;
        border: 1px solid transparent !important;
        border-left: 3px solid transparent !important;
        background: transparent !important;
        color: #334155 !important;
        font-size: 13.5px !important;
        font-weight: 600 !important;
        text-decoration: none !important;
        transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease !important;
    }

    html body .vertical-nav-link i {
        color: #64748b !important;
        transition: color 0.15s ease !important;
    }

    html body .vertical-nav-link:hover {
        background: #f8fafc !important;
        color: #0f766e !important;
    }

    html body .vertical-nav-link:hover i {
        color: #0f766e !important;
    }

    html body .vertical-nav-link.active {
        background: #f0fdfa !important;
        border-color: #ccfbf1 !important;
        border-left: 3px solid #0f766e !important;
        color: #0f766e !important;
        font-weight: 700 !important;
        box-shadow: none !important;
    }

    html body .vertical-nav-link.active i {
        color: #0f766e !important;
    }

    /* Decree Sub-Group Accordion */
    html body .sidebar-decree-group {
        border-top: 1px solid #f1f5f9 !important;
        border-bottom: 1px solid #f1f5f9 !important;
        padding: 4px 0 !important;
        margin: 2px 0 !important;
    }

    html body .sidebar-group-header {
        display: flex !important;
        align-items: center !important;
        padding: 10px 14px !important;
        border-radius: 10px !important;
        color: #0f172a !important;
        font-size: 12.5px !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.05em !important;
        cursor: pointer !important;
        transition: background-color 0.15s ease, color 0.15s ease !important;
    }

    html body .sidebar-group-header:hover {
        background: #f8fafc !important;
        color: #0f766e !important;
    }

    html body .sidebar-group-header i {
        color: #0f766e !important;
    }

    html body .sidebar-group-header .decree-chevron {
        margin-left: auto !important;
        color: #64748b !important;
    }

    html body .decree-sub-link {
        padding-left: 28px !important;
        font-size: 13px !important;
    }

    /* Allow long Act titles in Column 1 to wrap cleanly */
    html body table#datatable tbody td:first-child,
    html body table.dataTable tbody td:first-child {
        white-space: normal !important;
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

    /* Mobile Sidebar Drawer & Floating Trigger */
    html body .mobile-sidebar-toggle-btn {
        background: #161925 !important;
        border: 1px solid #161925 !important;
        color: #ffffff !important;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.22) !important;
    }

    html body .mobile-sidebar-toggle-btn:hover {
        background: #0f766e !important;
        border-color: #0f766e !important;
    }

    @media (max-width: 767px) {
        html body .mobile-sidebar-drawer {
            background: #ffffff !important;
            border-right: 1px solid #e2e8f0 !important;
            color: #0f172a !important;
        }
        html body .mobile-sidebar-close-header {
            background: #f8fafc !important;
            border-bottom: 1px solid #e2e8f0 !important;
            color: #0f172a !important;
        }
        html body .mobile-sidebar-close-header i {
            color: #0f766e !important;
        }
        html body .mobile-sidebar-close-btn {
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            color: #475569 !important;
        }
    }

    /* Right Sidebar Cards Spacing */
    html body .col-lg-3 .premium-placeholder-ad {
        margin-bottom: 20px !important;
    }
</style>
