@extends('layouts.admin')

@section('title', 'Users Management')

@section('content')
<style>
    /* ── User Action Dropdown ────────────────────────────── */
    .card-table {
        overflow: visible !important;
    }
    .custom-table {
        overflow: visible !important;
    }
    .custom-table tbody tr {
        position: relative;
    }
    .user-action-dropdown {
        position: relative;
        display: inline-block;
    }
    .btn-action-dropdown-toggle {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 13px;
        font-size: 12.5px;
        font-weight: 600;
        color: #e2e8f0;
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid var(--border-color);
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        outline: none;
    }
    .btn-action-dropdown-toggle:hover,
    .btn-action-dropdown-toggle.active {
        background: rgba(59, 130, 246, 0.15);
        color: #93c5fd;
        border-color: rgba(59, 130, 246, 0.35);
        box-shadow: 0 0 12px rgba(59, 130, 246, 0.2);
    }
    .btn-action-dropdown-toggle .toggle-icon {
        font-size: 10px;
        transition: transform 0.2s ease;
        opacity: 0.8;
    }
    .btn-action-dropdown-toggle.active .toggle-icon {
        transform: rotate(180deg);
        color: #60a5fa;
    }
    .user-action-dropdown-menu {
        display: none;
        position: absolute;
        right: 0;
        top: calc(100% + 6px);
        background: #0f172a;
        background: linear-gradient(180deg, #131b2e 0%, #0b1120 100%);
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 10px;
        padding: 6px;
        min-width: 188px;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.7), 0 0 15px rgba(59, 130, 246, 0.12);
        z-index: 1000;
        animation: fadeInMenu 0.18s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .user-action-dropdown-menu.show {
        display: block;
    }
    @keyframes fadeInMenu {
        from { opacity: 0; transform: translateY(-4px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .action-dropdown-item {
        display: flex;
        align-items: center;
        gap: 9px;
        width: 100%;
        padding: 8px 12px;
        font-size: 12.5px;
        font-weight: 500;
        color: #cbd5e1;
        background: transparent;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        text-align: left;
        text-decoration: none;
        transition: all 0.15s ease;
        box-sizing: border-box;
    }
    .action-dropdown-item i {
        width: 14px;
        font-size: 13px;
        text-align: center;
    }
    .action-dropdown-item.impersonate-item {
        color: #60a5fa;
    }
    .action-dropdown-item.impersonate-item:hover {
        background: rgba(59, 130, 246, 0.15);
        color: #93c5fd;
    }
    .action-dropdown-item.verify-item {
        color: #34d399;
    }
    .action-dropdown-item.verify-item:hover {
        background: rgba(16, 185, 129, 0.15);
        color: #6ee7b7;
    }
    .action-dropdown-item.edit-item:hover {
        background: rgba(255, 255, 255, 0.08);
        color: #ffffff;
    }
    .action-dropdown-item.delete-item {
        color: #f87171;
    }
    .action-dropdown-item.delete-item:hover {
        background: rgba(239, 68, 68, 0.15);
        color: #fca5a5;
    }
    .action-dropdown-divider {
        height: 1px;
        background: rgba(255, 255, 255, 0.08);
        margin: 4px 0;
    }

    /* ── Filter Tabs & Controls ──────────────────────────── */
    .user-search-toolbar {
        padding: 16px 24px;
        background: rgba(0, 0, 0, 0.22);
        border-top: 1px solid var(--border-color);
        border-bottom: 1px solid var(--border-color);
    }
    .user-filters-section {
        padding: 14px 24px 16px 24px;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        flex-direction: column;
        gap: 12px;
        background: rgba(255, 255, 255, 0.01);
    }
    .filter-tab {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 13px;
        border-radius: 20px;
        font-size: 12.5px;
        font-weight: 500;
        color: #94a3b8;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid var(--border-color);
        text-decoration: none;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        user-select: none;
        cursor: pointer;
    }
    .filter-tab:hover {
        color: #ffffff;
        background: rgba(255, 255, 255, 0.07);
        border-color: rgba(255, 255, 255, 0.18);
        transform: translateY(-1px);
    }
    .filter-tab.active {
        color: #ffffff;
        background: rgba(59, 130, 246, 0.16);
        border-color: rgba(59, 130, 246, 0.45);
        box-shadow: 0 0 12px rgba(59, 130, 246, 0.22);
        font-weight: 600;
    }
    .tab-badge-count {
        font-size: 11px;
        font-weight: 600;
        padding: 1px 7px;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.08);
        color: #94a3b8;
        transition: all 0.2s ease;
    }
    .filter-tab.active .tab-badge-count {
        background: rgba(59, 130, 246, 0.3);
        color: #93c5fd;
    }

    /* ── Collaborator & Team Drawer Styling ───────────── */
    .is-collaborator-row {
        background: rgba(56, 189, 248, 0.02) !important;
    }
    .is-collaborator-row:hover {
        background: rgba(56, 189, 248, 0.05) !important;
    }
    .collaborator-hierarchy-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(56, 189, 248, 0.08);
        border: 1px solid rgba(56, 189, 248, 0.22);
        border-radius: 6px;
        padding: 3px 8px;
        font-size: 11px;
        color: #93c5fd;
        margin-top: 5px;
        width: fit-content;
    }
    .collaborator-hierarchy-tag a {
        color: #38bdf8;
        font-weight: 600;
        text-decoration: underline;
        text-underline-offset: 2px;
    }
    .collaborator-hierarchy-tag a:hover {
        color: #7dd3fc;
    }
    .btn-toggle-team-drawer {
        transition: all 0.2s ease;
    }
    .btn-toggle-team-drawer:hover {
        background: rgba(16, 185, 129, 0.22) !important;
        border-color: rgba(16, 185, 129, 0.5) !important;
        transform: translateY(-1px);
    }

    /* ── Floating Bottom Bulk Action Panel ───────────────── */
    .bulk-actions-floating-bar {
        position: fixed;
        bottom: 24px;
        left: calc(50% + 140px);
        transform: translate(-50%, 24px);
        z-index: 1040;
        width: max-content;
        max-width: calc(100vw - 310px);
        display: flex;
        align-items: center;
        flex-wrap: nowrap;
        white-space: nowrap;
        gap: 12px;
        background: rgba(15, 23, 42, 0.94);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(59, 130, 246, 0.35);
        border-radius: 14px;
        padding: 10px 12px 10px 14px;
        box-shadow: 0 18px 45px rgba(0, 0, 0, 0.55), 0 0 0 1px rgba(255, 255, 255, 0.04) inset;
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transition: opacity 0.2s ease, transform 0.22s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.2s ease, left 0.2s ease;
    }

    .main-content.collapsed-sidebar .bulk-actions-floating-bar {
        left: calc(50% + 35px);
        max-width: calc(100vw - 110px);
    }

    .bulk-actions-floating-bar.is-visible {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
        transform: translate(-50%, 0);
    }

    .bulk-float-meta {
        display: flex;
        align-items: center;
        flex-shrink: 0;
    }

    .bulk-float-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 12px;
        border-radius: 999px;
        background: rgba(59, 130, 246, 0.14);
        border: 1px solid rgba(59, 130, 246, 0.3);
        color: #93c5fd;
        font-size: 12.5px;
        font-weight: 700;
        white-space: nowrap;
    }

    .bulk-float-divider {
        width: 1px;
        height: 24px;
        background: rgba(148, 163, 184, 0.22);
        flex-shrink: 0;
    }

    .bulk-float-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: nowrap;
        flex-shrink: 0;
    }

    .bulk-float-actions .btn-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        height: 36px;
        padding: 0 16px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .bulk-float-clear {
        width: 34px;
        height: 34px;
        padding: 0;
        border-radius: 9px;
        border: 1px solid rgba(148, 163, 184, 0.22);
        background: rgba(255, 255, 255, 0.05);
        color: #94a3b8;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 13px;
        cursor: pointer;
        transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
    }

    .bulk-float-clear:hover {
        background: rgba(255, 255, 255, 0.12);
        color: #f8fafc;
        border-color: rgba(148, 163, 184, 0.45);
    }

    @media (max-width: 992px) {
        .bulk-actions-floating-bar,
        .main-content.collapsed-sidebar .bulk-actions-floating-bar {
            left: 50%;
            bottom: 16px;
            width: max-content;
            max-width: calc(100vw - 28px);
        }
    }

    @media (max-width: 600px) {
        .bulk-actions-floating-bar,
        .main-content.collapsed-sidebar .bulk-actions-floating-bar {
            display: grid;
            grid-template-columns: 1fr auto;
            align-items: center;
            row-gap: 10px;
            column-gap: 10px;
            width: calc(100vw - 28px);
            max-width: 440px;
            padding: 12px 14px;
            white-space: normal;
        }

        .bulk-float-divider {
            display: none;
        }

        .bulk-float-meta {
            grid-column: 1;
            grid-row: 1;
        }

        .bulk-float-clear {
            grid-column: 2;
            grid-row: 1;
            justify-self: end;
        }

        .bulk-float-actions {
            grid-column: 1 / -1;
            grid-row: 2;
            width: 100%;
        }

        .bulk-float-actions .btn-action {
            flex: 1;
            padding: 0 12px;
        }
    }
</style>

<div class="page-header">
    <div>
        <h1 class="page-title">Users Management</h1>
        <p class="page-subtitle">Manage system users, privileges, and subscription statuses.</p>
    </div>
</div>

<div class="card-table">
    <!-- Header with Title & Action Buttons -->
    <div class="table-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; padding: 20px 24px; border-bottom: none !important;">
        <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
            <h2 class="table-title" style="margin-bottom: 0; font-size: 20px;">System Users</h2>
            <span style="background: rgba(59, 130, 246, 0.12); color: #60a5fa; border: 1px solid rgba(59, 130, 246, 0.25); font-size: 12px; font-weight: 600; padding: 4px 10px; border-radius: 20px; display: inline-flex; align-items: center; gap: 6px;">
                <i class="fa-solid fa-users" style="font-size: 11px;"></i> <span id="header-total-count">{{ number_format($totalAll) }}</span> Total Members
            </span>
        </div>

        <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
            <!-- Bulk Email Filtered/All Button -->
            <button type="button" id="bulk-email-filtered-btn" class="btn btn-secondary btn-action" style="height: 38px; padding: 0 16px; gap: 7px; display: inline-flex; align-items: center; font-weight: 500; font-size: 13px; border-radius: 8px; background: rgba(59, 130, 246, 0.12); color: #93c5fd; border: 1px solid rgba(59, 130, 246, 0.3); cursor: pointer;" onclick="openBulkEmailFiltered()">
                <i class="fa-solid fa-envelopes-bulk"></i> Bulk Email
            </button>

            <!-- Email Unregistered / Custom Addresses Button -->
            <a href="{{ route('admin.bulk-emails.create', ['audience_type' => 'custom']) }}" class="btn btn-secondary btn-action" style="height: 38px; padding: 0 16px; gap: 7px; text-decoration: none; display: inline-flex; align-items: center; font-weight: 500; font-size: 13px; border-radius: 8px; background: rgba(139, 92, 246, 0.12); color: #c4b5fd; border: 1px solid rgba(139, 92, 246, 0.35);">
                <i class="fa-solid fa-envelope-open-text"></i> Email Anyone
            </a>

            <!-- Continents Preview Button -->
            <a href="{{ route('admin.users.continents-preview') }}" class="btn btn-secondary btn-action" style="height: 38px; padding: 0 16px; gap: 7px; text-decoration: none; display: inline-flex; align-items: center; font-weight: 500; font-size: 13px; border-radius: 8px; background: rgba(255, 255, 255, 0.04); border: 1px solid var(--border-color); color: #e2e8f0;">
                <i class="fa-solid fa-earth-americas" style="color: #60a5fa;"></i> Continents Preview
            </a>

            <!-- Export CSV Button -->
            <button type="button" id="export-csv-btn" class="btn btn-secondary btn-action" style="height: 38px; padding: 0 16px; gap: 7px; display: inline-flex; align-items: center; font-weight: 500; font-size: 13px; border-radius: 8px; background: rgba(16, 185, 129, 0.08); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.2); cursor: pointer;" onclick="openExportModal()">
                <i class="fa-solid fa-file-csv" style="font-size: 15px;"></i> Export CSV
            </button>

            @if(auth()->user()->isSuperAdmin())
            <a href="{{ route('admin.admins.index') }}" class="btn btn-primary btn-action" style="height: 38px; padding: 0 16px; gap: 7px; text-decoration: none; display: inline-flex; align-items: center; font-weight: 600; font-size: 13px; border-radius: 8px; background: linear-gradient(135deg, rgba(245, 158, 11, 0.22), rgba(217, 119, 6, 0.16)); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.45);">
                <i class="fa-solid fa-crown"></i> Manage Admins
            </a>
            @endif
        </div>
    </div>

    <!-- Search & Country Toolbar -->
    <div class="user-search-toolbar">
        <form id="filter-form" action="{{ route('admin.users.index') }}" method="GET" style="display: flex; flex-wrap: wrap; gap: 12px; align-items: center; justify-content: space-between;">
            @if(request('filter'))
                <input type="hidden" name="filter" id="active-filter-param" value="{{ request('filter') }}">
            @endif

            <div style="display: flex; flex-wrap: wrap; gap: 12px; align-items: center; flex: 1; min-width: 300px;">
                <!-- Search Input with Icon -->
                <div style="position: relative; flex: 1; min-width: 260px;">
                    <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-secondary); font-size: 13px; pointer-events: none;"></i>
                    <input type="text" name="search" id="search-input" class="form-control" placeholder="Search by name, email or contact..." value="{{ request('search') }}" style="padding-left: 38px; height: 40px; border-radius: 8px; font-size: 13.5px; width: 100%;">
                </div>

                <!-- Country Dropdown with Icon -->
                <div style="position: relative; width: 220px; flex-shrink: 0;">
                    <i class="fa-solid fa-globe" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-secondary); font-size: 12px; pointer-events: none; z-index: 1;"></i>
                    <select name="country" id="country-filter" class="form-control" style="padding-left: 36px; padding-right: 28px; height: 40px; border-radius: 8px; background-color: #121824; color: #f3f4f6; border: 1px solid var(--border-color); cursor: pointer; font-size: 13px; width: 100%;">
                        <option value="" style="background-color: #121824; color: #f3f4f6;">All Countries</option>
                        @foreach($countries as $continent => $list)
                            <optgroup label="{{ $continent }}" style="background-color: #121824; color: #60a5fa; font-weight: 600;">
                                @foreach($list as $name => $count)
                                    <option value="{{ $name }}" {{ request('country') === $name ? 'selected' : '' }} style="background-color: #121824; color: #f3f4f6;">{{ $name }} ({{ $count }})</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="display: flex; align-items: center; gap: 8px;">
                <button type="submit" class="btn btn-primary btn-action" style="height: 40px; padding: 0 18px; border-radius: 8px; font-size: 13px; font-weight: 600; display: inline-flex; align-items: center; gap: 7px;">
                    <i class="fa-solid fa-magnifying-glass"></i> Search
                </button>
                @if(request('search') || request('country') || request('filter'))
                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-action" style="height: 40px; padding: 0 14px; border-radius: 8px; font-size: 13px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; color: var(--text-secondary); background: rgba(255,255,255,0.04); border: 1px solid var(--border-color);">
                        <i class="fa-solid fa-rotate-left"></i> Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Structured Filter Tabs (Status & Regions) -->
    <div class="user-filters-section">
        <!-- Row 1: Account Status / Type -->
        <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
            <div style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.6px; color: var(--text-secondary); min-width: 65px; display: inline-flex; align-items: center; gap: 5px;">
                <i class="fa-regular fa-id-badge" style="font-size: 12px; color: #60a5fa;"></i> Status:
            </div>
            <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                <a href="{{ route('admin.users.index', array_merge(request()->except(['page']), ['filter' => ''])) }}" class="filter-tab tab-btn {{ !request('filter') ? 'active' : '' }}" data-filter="">
                    <span>All Users</span>
                    <span id="tab-count-all" class="tab-badge-count">{{ $totalAll }}</span>
                </a>
                <a href="{{ route('admin.users.index', array_merge(request()->except(['page']), ['filter' => 'data'])) }}" class="filter-tab tab-btn {{ request('filter') === 'data' ? 'active' : '' }}" data-filter="data">
                    <i class="fa-solid fa-database" style="font-size: 10.5px; color: #34d399;"></i>
                    <span>Data</span>
                    <span id="tab-count-data" class="tab-badge-count">{{ $totalData }}</span>
                </a>
                <a href="{{ route('admin.users.index', array_merge(request()->except(['page']), ['filter' => 'admins'])) }}" class="filter-tab tab-btn {{ request('filter') === 'admins' ? 'active' : '' }}" data-filter="admins">
                    <i class="fa-solid fa-user-shield" style="font-size: 10px; color: #f59e0b;"></i>
                    <span>Admin Accounts</span>
                    <span id="tab-count-admins" class="tab-badge-count">{{ $totalAdmins }}</span>
                </a>
                <a href="{{ route('admin.users.index', array_merge(request()->except(['page']), ['filter' => 'account_holders'])) }}" class="filter-tab tab-btn {{ request('filter') === 'account_holders' ? 'active' : '' }}" data-filter="account_holders">
                    <i class="fa-solid fa-crown" style="font-size: 10px; color: #10b981;"></i>
                    <span>Account Holders</span>
                    <span id="tab-count-account-holders" class="tab-badge-count">{{ $totalAccountHolders }}</span>
                </a>
                <a href="{{ route('admin.users.index', array_merge(request()->except(['page']), ['filter' => 'collaborators'])) }}" class="filter-tab tab-btn {{ request('filter') === 'collaborators' ? 'active' : '' }}" data-filter="collaborators">
                    <i class="fa-solid fa-user-group" style="font-size: 10px; color: #38bdf8;"></i>
                    <span>Collaborators</span>
                    <span id="tab-count-collaborators" class="tab-badge-count">{{ $totalCollaborators }}</span>
                </a>
                <a href="{{ route('admin.users.index', array_merge(request()->except(['page']), ['filter' => 'with_phone'])) }}" class="filter-tab tab-btn {{ request('filter') === 'with_phone' ? 'active' : '' }}" data-filter="with_phone">
                    <i class="fa-solid fa-phone" style="font-size: 10px; color: #10b981;"></i>
                    <span>With Phone Number</span>
                    <span id="tab-count-phone" class="tab-badge-count">{{ $totalWithPhone }}</span>
                </a>
                <a href="{{ route('admin.users.index', array_merge(request()->except(['page']), ['filter' => 'email_only'])) }}" class="filter-tab tab-btn {{ request('filter') === 'email_only' ? 'active' : '' }}" data-filter="email_only">
                    <i class="fa-regular fa-envelope" style="font-size: 11px; color: #38bdf8;"></i>
                    <span>Email Only</span>
                    <span id="tab-count-email" class="tab-badge-count">{{ $totalEmailOnly }}</span>
                </a>
            </div>
        </div>

        <!-- Row 2: Geographic Regions -->
        <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
            <div style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.6px; color: var(--text-secondary); min-width: 65px; display: inline-flex; align-items: center; gap: 5px;">
                <i class="fa-solid fa-globe" style="font-size: 12px; color: #10b981;"></i> Region:
            </div>
            <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                <a href="{{ route('admin.users.index', array_merge(request()->except(['page']), ['filter' => 'Ghana'])) }}" class="filter-tab tab-btn {{ request('filter') === 'Ghana' ? 'active' : '' }}" data-filter="Ghana">
                    <span style="font-size: 12px;">🇬🇭</span>
                    <span>Ghana</span>
                    <span id="tab-count-ghana" class="tab-badge-count">{{ $totalGhana }}</span>
                </a>
                @foreach($continentCounts as $continent => $count)
                    <a href="{{ route('admin.users.index', array_merge(request()->except(['page']), ['filter' => $continent])) }}" class="filter-tab tab-btn {{ request('filter') === $continent ? 'active' : '' }}" data-filter="{{ $continent }}">
                        <span>{{ $continent }}</span>
                        <span id="tab-count-{{ strtolower(str_replace(' ', '-', $continent)) }}" class="tab-badge-count">{{ $count }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Table Data Wrapper -->
    <div id="table-data-wrapper">
        @include('admin.users.table_data')
    </div>
</div>

<!-- Bulk Delete Form -->
<form id="bulk-delete-form" action="{{ route('admin.users.bulk-destroy') }}" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
    <input type="hidden" name="ids" id="bulk-delete-ids">
</form>

<!-- Floating Bottom Bulk Action Panel -->
<div id="bulk-actions-floating-bar" class="bulk-actions-floating-bar" role="region" aria-label="Bulk actions for selected users" aria-hidden="true">
    <div class="bulk-float-meta">
        <span class="bulk-float-badge"><i class="fa-solid fa-check-double"></i> <span id="floating-selected-count">0</span> Selected</span>
    </div>
    <span class="bulk-float-divider" aria-hidden="true"></span>
    <div class="bulk-float-actions">
        <button type="button" id="bulk-email-btn" class="btn btn-primary btn-action" onclick="openBulkEmailSelected()">
            <i class="fa-solid fa-paper-plane"></i> Email Selected
        </button>
        <button type="button" id="bulk-delete-btn" class="btn btn-danger btn-action" onclick="submitBulkDelete()">
            <i class="fa-solid fa-trash-can"></i> Delete Selected
        </button>
    </div>
    <button type="button" id="bulk-clear-btn" class="bulk-float-clear" onclick="clearSelectedUsers()" title="Clear selection" aria-label="Clear selection">
        <i class="fa-solid fa-xmark"></i>
    </button>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterForm = document.getElementById('filter-form');
        const countryFilter = document.getElementById('country-filter');
        const searchInput = document.getElementById('search-input');
        const tableWrapper = document.getElementById('table-data-wrapper');
        const tabs = document.querySelectorAll('.filter-tab');
        
        // Dynamic counts spans
        const countAll = document.getElementById('tab-count-all');
        const countPhone = document.getElementById('tab-count-phone');
        const countEmail = document.getElementById('tab-count-email');

        // Checkbox variables (delegated)
        const bulkFloatingBar = document.getElementById('bulk-actions-floating-bar');
        const floatingSelectedCountSpan = document.getElementById('floating-selected-count');
        const selectedCountSpan = document.getElementById('selected-count');
        const selectedEmailCountSpan = document.getElementById('selected-email-count');

        function updateBulkDeleteBtnState() {
            const checkedCount = document.querySelectorAll('.user-checkbox:checked').length;
            if (selectedCountSpan) selectedCountSpan.textContent = checkedCount;
            if (selectedEmailCountSpan) selectedEmailCountSpan.textContent = checkedCount;
            if (floatingSelectedCountSpan) floatingSelectedCountSpan.textContent = checkedCount;

            if (bulkFloatingBar) {
                const show = checkedCount > 0;
                bulkFloatingBar.classList.toggle('is-visible', show);
                bulkFloatingBar.setAttribute('aria-hidden', show ? 'false' : 'true');
            }
        }

        window.clearSelectedUsers = function() {
            const selectAll = document.getElementById('select-all-users');
            if (selectAll) selectAll.checked = false;
            document.querySelectorAll('.user-checkbox:checked').forEach(cb => {
                cb.checked = false;
            });
            updateBulkDeleteBtnState();
        };

        // Delegate checkbox actions since table content updates dynamically
        tableWrapper.addEventListener('change', function(e) {
            if (e.target && e.target.id === 'select-all-users') {
                const checkboxes = document.querySelectorAll('.user-checkbox');
                checkboxes.forEach(cb => {
                    cb.checked = e.target.checked;
                });
                updateBulkDeleteBtnState();
            } else if (e.target && e.target.classList.contains('user-checkbox')) {
                const selectAll = document.getElementById('select-all-users');
                const checkboxes = document.querySelectorAll('.user-checkbox');
                if (!e.target.checked) {
                    if (selectAll) selectAll.checked = false;
                } else {
                    const allChecked = document.querySelectorAll('.user-checkbox:checked').length === checkboxes.length;
                    if (selectAll) selectAll.checked = allChecked;
                }
                updateBulkDeleteBtnState();
            }
        });

        // Function to fetch and update users list dynamically
        let currentFilter = "{{ request('filter', '') }}";
        let activeAjax = null;

        function fetchUsers(url = null) {
            // Hide floating bulk action bar on reload
            if (bulkFloatingBar) {
                bulkFloatingBar.classList.remove('is-visible');
                bulkFloatingBar.setAttribute('aria-hidden', 'true');
            }

            // Build request URL
            if (!url) {
                const params = new URLSearchParams(new FormData(filterForm));
                if (currentFilter) {
                    params.set('filter', currentFilter);
                } else {
                    params.delete('filter');
                }
                url = "{{ route('admin.users.index') }}?" + params.toString();
            }

            // Show simple loading state (opacity fade)
            tableWrapper.style.opacity = '0.5';
            tableWrapper.style.transition = 'opacity 0.15s ease-in-out';

            if (activeAjax) {
                activeAjax.abort();
            }

            activeAjax = new AbortController();
            const signal = activeAjax.signal;

            fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                signal: signal
            })
            .then(res => res.json())
            .then(data => {
                tableWrapper.innerHTML = data.html;
                tableWrapper.style.opacity = '1';

                // Update tab counts
                if (countAll) countAll.textContent = data.totalAll;
                const countAdmins = document.getElementById('tab-count-admins');
                if (countAdmins && data.totalAdmins !== undefined) countAdmins.textContent = data.totalAdmins;
                const countData = document.getElementById('tab-count-data');
                if (countData && data.totalData !== undefined) countData.textContent = data.totalData;
                if (countPhone) countPhone.textContent = data.totalWithPhone;
                if (countEmail) countEmail.textContent = data.totalEmailOnly;
                
                const countAccountHolders = document.getElementById('tab-count-account-holders');
                if (countAccountHolders && data.totalAccountHolders !== undefined) countAccountHolders.textContent = data.totalAccountHolders;

                const countCollaborators = document.getElementById('tab-count-collaborators');
                if (countCollaborators && data.totalCollaborators !== undefined) countCollaborators.textContent = data.totalCollaborators;

                const countGhana = document.getElementById('tab-count-ghana');
                if (countGhana) countGhana.textContent = data.totalGhana;

                const headerTotal = document.getElementById('header-total-count');
                if (headerTotal && data.totalAll !== undefined) headerTotal.textContent = Number(data.totalAll).toLocaleString();

                // Update continent tab counts dynamically
                if (data.continentCounts) {
                    Object.entries(data.continentCounts).forEach(([continent, count]) => {
                        const id = `tab-count-${continent.toLowerCase().replace(/\s+/g, '-')}`;
                        const badge = document.getElementById(id);
                        if (badge) {
                            badge.textContent = count;
                        }
                    });
                }

                // Rebuild country dropdown options dynamically based on search context
                if (countryFilter) {
                    const currentValue = countryFilter.value;
                    countryFilter.innerHTML = '<option value="" style="background-color: #181f29; color: #f3f4f6;">All Countries</option>';
                    Object.entries(data.countries).forEach(([continent, list]) => {
                        const optgroup = document.createElement('optgroup');
                        optgroup.label = continent;
                        optgroup.style.backgroundColor = '#181f29';
                        optgroup.style.color = '#3b82f6';
                        optgroup.style.fontWeight = '600';

                        Object.entries(list).forEach(([name, count]) => {
                            const option = document.createElement('option');
                            option.value = name;
                            option.textContent = `${name} (${count})`;
                            option.style.backgroundColor = '#181f29';
                            option.style.color = '#f3f4f6';
                            if (name === currentValue) {
                                option.selected = true;
                            }
                            optgroup.appendChild(option);
                        });
                        countryFilter.appendChild(optgroup);
                    });
                }

                // Update browser address bar (optional but highly premium)
                window.history.pushState({}, '', url);
            })
            .catch(err => {
                if (err.name !== 'AbortError') {
                    tableWrapper.style.opacity = '1';
                    console.error('Error fetching filtered users:', err);
                }
            });
        }

        // Country selection change handler
        if (countryFilter) {
            countryFilter.addEventListener('change', function() {
                fetchUsers();
            });
        }

        // Search input keyup debounce handler
        let debounceTimer;
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => {
                    fetchUsers();
                }, 300);
            });
        }

        // Prevent standard form submission to keep search inputs active without page reload
        if (filterForm) {
            filterForm.addEventListener('submit', function(e) {
                e.preventDefault();
                fetchUsers();
            });
        }

        // Tab click handler
        tabs.forEach(tab => {
            tab.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Toggle active class
                tabs.forEach(t => t.classList.remove('active'));
                tab.classList.add('active');

                // Update filter value
                currentFilter = tab.getAttribute('data-filter');
                
                // Update hidden parameter if it exists
                const hiddenFilter = document.getElementById('active-filter-param');
                if (hiddenFilter) {
                    hiddenFilter.value = currentFilter;
                }

                fetchUsers();
            });
        });

        // Pagination link click handler (delegated to container)
        tableWrapper.addEventListener('click', function(e) {
            const link = e.target.closest('.pagination-wrapper a');
            if (link) {
                e.preventDefault();
                fetchUsers(link.getAttribute('href'));
            }
        });
    });

    // User Action Dropdown Toggle
    window.toggleUserActionDropdown = function(btn, event) {
        if (event) {
            event.stopPropagation();
        }
        const dropdown = btn.closest('.user-action-dropdown');
        const menu = dropdown.querySelector('.user-action-dropdown-menu');
        const isShown = menu.classList.contains('show');

        // Close any other open dropdowns first
        document.querySelectorAll('.user-action-dropdown-menu.show').forEach(function(m) {
            m.classList.remove('show');
        });
        document.querySelectorAll('.btn-action-dropdown-toggle.active').forEach(function(b) {
            b.classList.remove('active');
        });

        if (!isShown) {
            menu.classList.add('show');
            btn.classList.add('active');
        }
    };

    // Close action dropdowns when clicking anywhere outside
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.user-action-dropdown')) {
            document.querySelectorAll('.user-action-dropdown-menu.show').forEach(function(m) {
                m.classList.remove('show');
            });
            document.querySelectorAll('.btn-action-dropdown-toggle.active').forEach(function(b) {
                b.classList.remove('active');
            });
        }
    });

    // Toggle Team Drawer for Account Holder
    window.toggleTeamDrawer = function(ownerId) {
        const drawer = document.getElementById('team-drawer-' + ownerId);
        const chevron = document.getElementById('chevron-drawer-' + ownerId);
        if (!drawer) return;
        if (drawer.style.display === 'none' || !drawer.style.display) {
            drawer.style.display = 'table-row';
            if (chevron) chevron.style.transform = 'rotate(180deg)';
        } else {
            drawer.style.display = 'none';
            if (chevron) chevron.style.transform = 'rotate(0deg)';
        }
    };

    function openBulkEmailSelected() {
        const checkedCheckboxes = document.querySelectorAll('.user-checkbox:checked');
        const ids = Array.from(checkedCheckboxes).map(cb => cb.value);
        if (ids.length === 0) return;
        const baseUrl = "{{ route('admin.bulk-emails.create') }}";
        window.location.href = `${baseUrl}?selected_ids=${encodeURIComponent(ids.join(','))}`;
    }

    function openBulkEmailFiltered() {
        const baseUrl = "{{ route('admin.bulk-emails.create') }}";
        const params = new URLSearchParams();
        const urlParams = new URLSearchParams(window.location.search);
        const searchVal = document.getElementById('search-input')?.value?.trim() || urlParams.get('search') || '';
        const countryVal = document.getElementById('country-filter')?.value?.trim() || urlParams.get('country') || '';
        const activeTab = document.querySelector('.filter-tab.active');
        const filterVal = activeTab ? activeTab.getAttribute('data-filter') : (urlParams.get('filter') || '');

        if (filterVal) params.set('filter', filterVal);
        if (countryVal) params.set('country', countryVal);
        if (searchVal) params.set('search', searchVal);

        const qs = params.toString();
        window.location.href = qs ? `${baseUrl}?${qs}` : baseUrl;
    }

    function submitBulkDelete() {
        const checkedCheckboxes = document.querySelectorAll('.user-checkbox:checked');
        const ids = Array.from(checkedCheckboxes).map(cb => cb.value);
        if (ids.length === 0) return;

        if (confirm(`Are you sure you want to delete the ${ids.length} selected user(s)?`)) {
            document.getElementById('bulk-delete-ids').value = JSON.stringify(ids);
            document.getElementById('bulk-delete-form').submit();
        }
    }

    function openExportModal() {
        document.getElementById('export-modal').style.display = 'flex';
    }

    function closeExportModal() {
        document.getElementById('export-modal').style.display = 'none';
    }

    function openUserStatusModal(actionUrl, actionLabel, targetName, accentHex) {
        const modal = document.getElementById('user-status-modal');
        const form = document.getElementById('user-status-modal-form');
        const title = document.getElementById('user-status-modal-title');
        const desc = document.getElementById('user-status-modal-desc');
        const submit = document.getElementById('user-status-modal-submit');
        const reasonInput = document.getElementById('user-status-modal-reason');
        if (!modal || !form) return;

        form.action = actionUrl;
        title.textContent = `${actionLabel} Account`;
        desc.textContent = `Are you sure you want to ${actionLabel.toLowerCase()} "${targetName}"?`;
        submit.textContent = `Confirm ${actionLabel}`;
        submit.style.background = accentHex;
        submit.style.color = actionLabel === 'Suspend' ? '#0f172a' : '#fff';
        reasonInput.value = '';
        modal.style.display = 'flex';
    }

    function closeUserStatusModal() {
        const modal = document.getElementById('user-status-modal');
        if (modal) modal.style.display = 'none';
    }

    function openDemoDurationModal(actionUrl, userName, userEmail, currentStatus, isActive) {
        const modal = document.getElementById('demo-duration-modal');
        const userEl = document.getElementById('demo-modal-user');
        const statusEl = document.getElementById('demo-modal-status');
        const customForm = document.getElementById('demo-custom-form');
        const expireForm = document.getElementById('demo-expire-form');
        if (!modal || !customForm) return;

        userEl.textContent = `${userName} (${userEmail})`;
        statusEl.textContent = currentStatus;
        customForm.action = actionUrl;
        if (expireForm) {
            expireForm.action = actionUrl;
            expireForm.style.display = isActive ? 'block' : 'none';
        }
        document.querySelectorAll('.demo-quick-add-form').forEach(f => {
            f.action = actionUrl;
        });

        modal.style.display = 'flex';
    }

    function closeDemoDurationModal() {
        const modal = document.getElementById('demo-duration-modal');
        if (modal) modal.style.display = 'none';
    }

    function openDataMigrationDiffModal(triggerEl) {
        const modal = document.getElementById('data-migration-diff-modal');
        if (!modal || !triggerEl) return;

        let payload;
        try {
            payload = JSON.parse(triggerEl.getAttribute('data-diff') || '{}');
        } catch (e) {
            return;
        }

        const emailEl = document.getElementById('diff-modal-email');
        const datesEl = document.getElementById('diff-modal-dates');
        const bannerEl = document.getElementById('diff-modal-banner');
        const tbody = document.getElementById('diff-modal-tbody');

        emailEl.textContent = payload.email || '';

        const dateParts = [];
        if (payload.original_created_at) dateParts.push('Data record: ' + payload.original_created_at);
        if (payload.migrated_at) dateParts.push('Registered/migrated: ' + payload.migrated_at);
        datesEl.textContent = dateParts.join('  •  ');

        const changedCount = Number(payload.changed_count || 0);
        const addedCount = Number(payload.added_count || 0);
        if (changedCount > 0) {
            bannerEl.style.background = 'rgba(245, 158, 11, 0.14)';
            bannerEl.style.borderColor = 'rgba(245, 158, 11, 0.38)';
            bannerEl.style.color = '#fde68a';
            bannerEl.textContent = `${changedCount} existing detail${changedCount === 1 ? '' : 's'} changed from the original Data record` + (addedCount > 0 ? ` (${addedCount} newly added)` : '') + '. Email remained unchanged.';
        } else {
            bannerEl.style.background = 'rgba(16, 185, 129, 0.14)';
            bannerEl.style.borderColor = 'rgba(16, 185, 129, 0.35)';
            bannerEl.style.color = '#a7f3d0';
            bannerEl.textContent = 'All previous Data details matched the new registration' + (addedCount > 0 ? ` (${addedCount} new detail${addedCount === 1 ? '' : 's'} added)` : '') + '.';
        }

        tbody.innerHTML = '';
        const fields = Array.isArray(payload.fields) ? payload.fields : [];
        fields.forEach(function (field) {
            const tr = document.createElement('tr');
            tr.style.borderTop = '1px solid rgba(255, 255, 255, 0.08)';
            const status = field.status || 'matched';
            if (status === 'changed' || status === 'removed') {
                tr.style.background = 'rgba(245, 158, 11, 0.06)';
            }

            const tdLabel = document.createElement('td');
            tdLabel.style.cssText = 'padding: 11px 14px; font-size: 12.5px; font-weight: 600; color: #e2e8f0; white-space: nowrap;';
            tdLabel.textContent = field.label || field.key || '';

            const tdPrev = document.createElement('td');
            tdPrev.style.cssText = 'padding: 11px 14px; font-size: 12.5px; color: ' + ((status === 'changed' || status === 'removed') ? '#fca5a5' : '#94a3b8') + ';';
            if (field.previous) {
                if (status === 'changed' || status === 'removed') {
                    const del = document.createElement('del');
                    del.textContent = field.previous;
                    tdPrev.appendChild(del);
                } else {
                    tdPrev.textContent = field.previous;
                }
            } else {
                const em = document.createElement('span');
                em.style.cssText = 'font-style: italic; opacity: 0.65;';
                em.textContent = '— empty —';
                tdPrev.appendChild(em);
            }

            const tdNew = document.createElement('td');
            tdNew.style.cssText = 'padding: 11px 14px; font-size: 12.5px; color: ' + (status === 'changed' ? '#fde68a' : (status === 'added' ? '#93c5fd' : '#e2e8f0')) + '; font-weight: ' + ((status === 'changed' || status === 'added') ? '600' : '400') + ';';
            if (field.new) {
                tdNew.textContent = field.new;
            } else {
                const em = document.createElement('span');
                em.style.cssText = 'font-style: italic; opacity: 0.65;';
                em.textContent = '— empty —';
                tdNew.appendChild(em);
            }

            const tdStatus = document.createElement('td');
            tdStatus.style.cssText = 'padding: 11px 14px; white-space: nowrap; text-align: right;';
            const pill = document.createElement('span');
            pill.style.cssText = 'display: inline-block; padding: 2px 9px; border-radius: 999px; font-size: 11px; font-weight: 700;';
            if (status === 'changed') {
                pill.textContent = 'Changed';
                pill.style.background = 'rgba(245, 158, 11, 0.2)';
                pill.style.color = '#fbbf24';
                pill.style.border = '1px solid rgba(245, 158, 11, 0.4)';
            } else if (status === 'removed') {
                pill.textContent = 'Cleared';
                pill.style.background = 'rgba(239, 68, 68, 0.18)';
                pill.style.color = '#fca5a5';
                pill.style.border = '1px solid rgba(239, 68, 68, 0.35)';
            } else if (status === 'added') {
                pill.textContent = 'Newly Added';
                pill.style.background = 'rgba(59, 130, 246, 0.18)';
                pill.style.color = '#93c5fd';
                pill.style.border = '1px solid rgba(59, 130, 246, 0.35)';
            } else {
                pill.textContent = 'Matched';
                pill.style.background = 'rgba(16, 185, 129, 0.16)';
                pill.style.color = '#34d399';
                pill.style.border = '1px solid rgba(16, 185, 129, 0.35)';
            }
            tdStatus.appendChild(pill);

            tr.appendChild(tdLabel);
            tr.appendChild(tdPrev);
            tr.appendChild(tdNew);
            tr.appendChild(tdStatus);
            tbody.appendChild(tr);
        });

        modal.style.display = 'flex';
    }

    function closeDataMigrationDiffModal() {
        const modal = document.getElementById('data-migration-diff-modal');
        if (modal) modal.style.display = 'none';
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeDataMigrationDiffModal();
        }
    });
</script>

<!-- Data → Registration Comparison Modal -->
<div id="data-migration-diff-modal" onclick="if (event.target === this) closeDataMigrationDiffModal();" style="display: none; position: fixed; inset: 0; z-index: 1250; background: rgba(0, 0, 0, 0.75); backdrop-filter: blur(8px); align-items: center; justify-content: center; padding: 20px;">
    <div style="background: #111827; border: 1px solid var(--border-color); border-radius: 16px; width: 680px; max-width: 100%; max-height: 90vh; overflow-y: auto; padding: 24px; box-shadow: 0 24px 50px rgba(0, 0, 0, 0.55);">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; margin-bottom: 14px;">
            <div>
                <h3 style="margin: 0; font-size: 18px; font-weight: 700; color: #fff; display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-code-compare" style="color: #fbbf24;"></i>
                    <span>Data &rarr; Registration Comparison</span>
                </h3>
                <div style="font-size: 12.5px; color: #94a3b8; margin-top: 4px;">
                    Email (unchanged): <strong id="diff-modal-email" style="color: #f8fafc;"></strong>
                </div>
                <div id="diff-modal-dates" style="font-size: 11.5px; color: #64748b; margin-top: 2px;"></div>
            </div>
            <button type="button" onclick="closeDataMigrationDiffModal()" aria-label="Close comparison" style="background: transparent; border: none; color: var(--text-secondary); cursor: pointer; font-size: 22px; line-height: 1;">&times;</button>
        </div>

        <div id="diff-modal-banner" style="padding: 10px 14px; border-radius: 10px; border: 1px solid rgba(245, 158, 11, 0.35); font-size: 12.5px; font-weight: 600; margin-bottom: 16px;"></div>

        <div style="border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 12px; overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: rgba(15, 23, 42, 0.85);">
                        <th style="padding: 10px 14px; text-align: left; font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; color: #94a3b8;">Field</th>
                        <th style="padding: 10px 14px; text-align: left; font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; color: #94a3b8;">Previous (Data)</th>
                        <th style="padding: 10px 14px; text-align: left; font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; color: #94a3b8;">New (Registration)</th>
                        <th style="padding: 10px 14px; text-align: right; font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; color: #94a3b8;">Status</th>
                    </tr>
                </thead>
                <tbody id="diff-modal-tbody"></tbody>
            </table>
        </div>

        <div style="display: flex; justify-content: flex-end; margin-top: 18px;">
            <button type="button" class="btn btn-secondary btn-action" onclick="closeDataMigrationDiffModal()" style="height: 38px; padding: 0 18px;">Close</button>
        </div>
    </div>
</div>

<!-- Export Modal -->
<div id="export-modal" style="display: none; position: fixed; inset: 0; z-index: 1000; background: rgba(0, 0, 0, 0.6); backdrop-filter: blur(8px); align-items: center; justify-content: center;">
    <div style="background: #111827; border: 1px solid var(--border-color); border-radius: 16px; width: 440px; padding: 24px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="margin: 0; font-size: 18px; font-weight: 600; color: #fff; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-file-csv" style="color: #10b981;"></i> Export Users to CSV
            </h3>
            <button type="button" onclick="closeExportModal()" style="background: transparent; border: none; color: var(--text-secondary); cursor: pointer; font-size: 18px; line-height: 1;">&times;</button>
        </div>

        <form action="{{ route('admin.users.export') }}" method="GET" onsubmit="closeExportModal()">
            <!-- Segment Option -->
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 11px; font-weight: 600; color: var(--text-secondary); margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">1. Select Data Segment</label>
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <label style="display: inline-flex; align-items: center; gap: 8px; color: #fff; font-size: 14px; cursor: pointer; margin-bottom: 0;">
                        <input type="radio" name="segment" value="all" checked style="cursor: pointer; width: 16px; height: 16px;"> All Users
                    </label>
                    <label style="display: inline-flex; align-items: center; gap: 8px; color: #fff; font-size: 14px; cursor: pointer; margin-bottom: 0;">
                        <input type="radio" name="segment" value="data" style="cursor: pointer; width: 16px; height: 16px;"> Data Users only
                    </label>
                    <label style="display: inline-flex; align-items: center; gap: 8px; color: #fff; font-size: 14px; cursor: pointer; margin-bottom: 0;">
                        <input type="radio" name="segment" value="admins" style="cursor: pointer; width: 16px; height: 16px;"> Admin Accounts only
                    </label>
                    <label style="display: inline-flex; align-items: center; gap: 8px; color: #fff; font-size: 14px; cursor: pointer; margin-bottom: 0;">
                        <input type="radio" name="segment" value="with_phone" style="cursor: pointer; width: 16px; height: 16px;"> With Phone Number only
                    </label>
                    <label style="display: inline-flex; align-items: center; gap: 8px; color: #fff; font-size: 14px; cursor: pointer; margin-bottom: 0;">
                        <input type="radio" name="segment" value="email_only" style="cursor: pointer; width: 16px; height: 16px;"> Email Only
                    </label>
                    <label style="display: inline-flex; align-items: center; gap: 8px; color: #fff; font-size: 14px; cursor: pointer; margin-bottom: 0;">
                        <input type="radio" name="segment" value="ghana_all" style="cursor: pointer; width: 16px; height: 16px;"> Ghana Only (All)
                    </label>
                    <label style="display: inline-flex; align-items: center; gap: 8px; color: #fff; font-size: 14px; cursor: pointer; margin-bottom: 0;">
                        <input type="radio" name="segment" value="ghana_phone" style="cursor: pointer; width: 16px; height: 16px;"> Ghana Only (With Phone Number)
                    </label>
                    <label style="display: inline-flex; align-items: center; gap: 8px; color: #fff; font-size: 14px; cursor: pointer; margin-bottom: 0;">
                        <input type="radio" name="segment" value="ghana_email" style="cursor: pointer; width: 16px; height: 16px;"> Ghana Only (Email Only)
                    </label>
                </div>
            </div>

            <!-- Columns Option -->
            <div style="margin-bottom: 24px;">
                <label style="display: block; font-size: 11px; font-weight: 600; color: var(--text-secondary); margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">2. Columns to Include</label>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                    <label style="display: inline-flex; align-items: center; gap: 8px; color: #fff; font-size: 13px; cursor: pointer; margin-bottom: 0;">
                        <input type="checkbox" name="columns[]" value="name" checked style="cursor: pointer; width: 15px; height: 15px;"> Full Name
                    </label>
                    <label style="display: inline-flex; align-items: center; gap: 8px; color: #fff; font-size: 13px; cursor: pointer; margin-bottom: 0;">
                        <input type="checkbox" name="columns[]" value="email" checked style="cursor: pointer; width: 15px; height: 15px;"> Email
                    </label>
                    <label style="display: inline-flex; align-items: center; gap: 8px; color: #fff; font-size: 13px; cursor: pointer; margin-bottom: 0;">
                        <input type="checkbox" name="columns[]" value="phone" checked style="cursor: pointer; width: 15px; height: 15px;"> Phone
                    </label>
                    <label style="display: inline-flex; align-items: center; gap: 8px; color: #fff; font-size: 13px; cursor: pointer; margin-bottom: 0;">
                        <input type="checkbox" name="columns[]" value="country" checked style="cursor: pointer; width: 15px; height: 15px;"> Country
                    </label>
                    <label style="display: inline-flex; align-items: center; gap: 8px; color: #fff; font-size: 13px; cursor: pointer; margin-bottom: 0;">
                        <input type="checkbox" name="columns[]" value="subscription_status" checked style="cursor: pointer; width: 15px; height: 15px;"> Subs Status
                    </label>
                    <label style="display: inline-flex; align-items: center; gap: 8px; color: #fff; font-size: 13px; cursor: pointer; margin-bottom: 0;">
                        <input type="checkbox" name="columns[]" value="subscription_plan" checked style="cursor: pointer; width: 15px; height: 15px;"> Subs Plan
                    </label>
                    <label style="display: inline-flex; align-items: center; gap: 8px; color: #fff; font-size: 13px; cursor: pointer; margin-bottom: 0;">
                        <input type="checkbox" name="columns[]" value="created_at" checked style="cursor: pointer; width: 15px; height: 15px;"> Reg Date
                    </label>
                </div>
            </div>

            <!-- Footer Buttons -->
            <div style="display: flex; justify-content: flex-end; gap: 12px;">
                <button type="button" class="btn btn-secondary btn-action" onclick="closeExportModal()" style="height: 38px; padding: 0 16px;">Cancel</button>
                <button type="submit" class="btn btn-action" style="height: 38px; padding: 0 16px; background-color: #10b981; color: #fff; border: none; font-weight: 500; border-radius: 8px; display: inline-flex; align-items: center; gap: 6px; cursor: pointer;">
                    <i class="fa-solid fa-download"></i> Download CSV
                </button>
            </div>
        </form>
    </div>
</div>

<!-- User Suspend / Block Reason Modal -->
<div id="user-status-modal" style="display: none; position: fixed; inset: 0; z-index: 1200; background: rgba(0, 0, 0, 0.72); backdrop-filter: blur(8px); align-items: center; justify-content: center; padding: 20px;">
    <div style="background: #111827; border: 1px solid var(--border-color); border-radius: 16px; width: 440px; max-width: 100%; padding: 24px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.4);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
            <h3 id="user-status-modal-title" style="margin: 0; font-size: 18px; font-weight: 600; color: #fff;">Update Account Status</h3>
            <button type="button" onclick="closeUserStatusModal()" style="background: transparent; border: none; color: var(--text-secondary); cursor: pointer; font-size: 20px; line-height: 1;">&times;</button>
        </div>
        <p id="user-status-modal-desc" style="font-size: 13px; color: #94a3b8; margin-bottom: 14px;"></p>
        <form id="user-status-modal-form" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Reason (Optional)</label>
                <input type="text" name="status_reason" id="user-status-modal-reason" class="form-control" maxlength="255" placeholder="e.g. Policy violation or paused access">
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 16px;">
                <button type="button" class="btn btn-secondary btn-action" onclick="closeUserStatusModal()" style="height: 38px; padding: 0 16px;">Cancel</button>
                <button type="submit" id="user-status-modal-submit" class="btn btn-action" style="height: 38px; padding: 0 18px; border: none; font-weight: 600; border-radius: 8px; cursor: pointer;">Confirm</button>
            </div>
        </form>
    </div>
</div>

<!-- Quick Update Demo Duration Modal -->
<div id="demo-duration-modal" style="display: none; position: fixed; inset: 0; z-index: 1200; background: rgba(0, 0, 0, 0.72); backdrop-filter: blur(8px); align-items: center; justify-content: center; padding: 20px;">
    <div style="background: #111827; border: 1px solid var(--border-color); border-radius: 16px; width: 460px; max-width: 100%; padding: 24px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.45);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
            <h3 style="margin: 0; font-size: 18px; font-weight: 700; color: #fff; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-clock-rotate-left" style="color: #60a5fa;"></i> Update Demo Duration
            </h3>
            <button type="button" onclick="closeDemoDurationModal()" style="background: transparent; border: none; color: var(--text-secondary); cursor: pointer; font-size: 20px; line-height: 1;">&times;</button>
        </div>

        <div style="background: rgba(255, 255, 255, 0.03); border: 1px solid var(--border-color); border-radius: 10px; padding: 12px 14px; margin-bottom: 16px;">
            <div id="demo-modal-user" style="font-size: 13.5px; font-weight: 600; color: #f8fafc;"></div>
            <div style="font-size: 12px; color: #94a3b8; margin-top: 3px;">Current Demo: <strong id="demo-modal-status" style="color: #93c5fd;"></strong></div>
        </div>

        <div style="margin-bottom: 18px;">
            <label class="form-label" style="margin-bottom: 8px; display: block;">Quick Increase (+Days)</label>
            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px;">
                @foreach([7, 15, 30, 60] as $qd)
                    <form method="POST" class="demo-quick-add-form" style="margin: 0;">
                        @csrf
                        <input type="hidden" name="mode" value="add">
                        <input type="hidden" name="days" value="{{ $qd }}">
                        <button type="submit" class="btn btn-action" style="width: 100%; height: 36px; justify-content: center; background: rgba(16, 185, 129, 0.14); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.35); border-radius: 8px; font-weight: 700; font-size: 12.5px; cursor: pointer;">
                            +{{ $qd }}d
                        </button>
                    </form>
                @endforeach
            </div>
        </div>

        <form id="demo-custom-form" method="POST" style="border-top: 1px solid var(--border-color); padding-top: 16px;">
            @csrf
            <div style="display: grid; grid-template-columns: 1fr 1.2fr; gap: 12px;">
                <div class="form-group">
                    <label class="form-label">Days</label>
                    <input type="number" name="days" class="form-control" value="30" min="1" max="3650" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Update Mode</label>
                    <select name="mode" class="form-control" style="background-color: #121824; color: #f3f4f6;">
                        <option value="add">Add Days to Demo</option>
                        <option value="set">Set Exact Days Remaining</option>
                    </select>
                </div>
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 8px;">
                <button type="button" class="btn btn-secondary btn-action" onclick="closeDemoDurationModal()" style="height: 38px; padding: 0 16px;">Cancel</button>
                <button type="submit" class="btn btn-primary btn-action" style="height: 38px; padding: 0 18px; font-weight: 600;">Update Demo Duration</button>
            </div>
        </form>

        <form id="demo-expire-form" method="POST" style="margin-top: 12px; padding-top: 12px; border-top: 1px dashed rgba(239, 68, 68, 0.25); display: none;" onsubmit="return confirm('Mark this user demo as expired immediately?')">
            @csrf
            <input type="hidden" name="mode" value="expire">
            <button type="submit" class="btn btn-action" style="width: 100%; height: 34px; justify-content: center; background: rgba(239, 68, 68, 0.12); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.3); border-radius: 8px; font-size: 12px; font-weight: 600; cursor: pointer;">
                <i class="fa-solid fa-hourglass-end" style="margin-right: 6px;"></i> Expire Demo Now
            </button>
        </form>
    </div>
</div>
@endsection
