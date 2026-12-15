@auth
@once
@php
    $dockUser = auth()->user();
    $dockCanAccess = $dockUser && (!method_exists($dockUser, 'hasFullAccess') || $dockUser->hasFullAccess());
    $dockRole = strtolower(trim((string) ($dockUser->user_type ?? '')));
    $dockChatroomSlug = in_array($dockRole, ['student', 'lawyer', 'researcher'], true) ? $dockRole : 'general';

    $isDockHome = request()->is('home') && !request()->has('view');
    $isDockNotes = request()->is('accounts/notes*') || request()->is('notes*');
    $isDockBookmarks = request()->is('accounts/bookmarks*') || request()->is('bookmarks*');
    $isDockChatroom = request()->is('chatroom*') || str_contains((string) request('view', ''), 'chatroom');
    $isDockProfile = request()->is('accounts/profile*');
@endphp

<style>
    /* Move Report Concern trigger into the floating horizontal dock on desktop dashboard pages */
    @media (min-width: 992px) {
        #lfReportConcernDock,
        #lfReportConcernRestoreTab,
        #lfReportConcernModal .lf-rc-hide-btn {
            display: none !important;
        }
    }

    /* Ensure scrolled dashboard content clears the bottom floating dock */
    .dashboard-content {
        padding-bottom: 96px !important;
    }

    .lf-dash-dock {
        position: fixed;
        bottom: 14px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 180;
        width: auto;
        max-width: calc(100vw - 24px);
        transition: left 0.3s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.25s ease, transform 0.25s ease;
    }

    @media (min-width: 992px) {
        .lf-dash-dock {
            left: calc(50% + 130px);
        }

        .lf-dash-dock.sidebar-is-collapsed {
            left: calc(50% + 36px);
        }
    }

    .lf-dash-dock-inner {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 7px 10px;
        border-radius: 20px;
        background: linear-gradient(135deg, rgba(22, 25, 37, 0.96) 0%, rgba(15, 29, 36, 0.96) 100%);
        border: 1px solid rgba(255, 255, 255, 0.12);
        box-shadow:
            0 16px 36px -8px rgba(15, 23, 42, 0.45),
            0 4px 12px rgba(15, 23, 42, 0.25),
            inset 0 1px 0 rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
    }

    html[data-theme="dark"] .lf-dash-dock-inner {
        border-color: rgba(148, 163, 184, 0.22);
        box-shadow:
            0 18px 40px -8px rgba(0, 0, 0, 0.65),
            0 4px 14px rgba(0, 0, 0, 0.4),
            inset 0 1px 0 rgba(255, 255, 255, 0.1);
    }

    .lf-dash-dock-item {
        position: relative;
        display: inline-flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 4px;
        min-width: 68px;
        padding: 8px 12px;
        border-radius: 14px;
        border: 1px solid transparent;
        background: transparent;
        color: #cbd5e1;
        text-decoration: none;
        font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        font-size: 0.72rem;
        font-weight: 600;
        line-height: 1.1;
        letter-spacing: 0.01em;
        cursor: pointer;
        white-space: nowrap;
        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        -webkit-tap-highlight-color: transparent;
    }

    .lf-dash-dock-item i {
        font-size: 1.05rem;
        line-height: 1;
        transition: transform 0.2s ease, color 0.2s ease;
    }

    .lf-dash-dock-item:hover {
        background: rgba(255, 255, 255, 0.08);
        color: #ffffff;
        text-decoration: none;
    }

    .lf-dash-dock-item:hover i {
        transform: translateY(-1px);
    }

    .lf-dash-dock-item.is-active {
        background: rgba(15, 118, 110, 0.28);
        border-color: rgba(94, 234, 212, 0.35);
        color: #5eead4;
        box-shadow: 0 4px 14px rgba(15, 118, 110, 0.22);
    }

    .lf-dash-dock-item.is-active::before {
        content: '';
        position: absolute;
        top: 3px;
        left: 50%;
        transform: translateX(-50%);
        width: 18px;
        height: 2.5px;
        border-radius: 999px;
        background: #5eead4;
    }

    .lf-dash-dock-divider {
        width: 1px;
        height: 30px;
        margin: 0 2px;
        background: rgba(255, 255, 255, 0.14);
        flex-shrink: 0;
    }

    .lf-dash-dock-report {
        background: linear-gradient(135deg, rgba(15, 118, 110, 0.28), rgba(13, 148, 136, 0.22));
        border-color: rgba(45, 212, 191, 0.35);
        color: #f0fdfa;
    }

    .lf-dash-dock-report i {
        color: #5eead4;
    }

    .lf-dash-dock-report:hover {
        background: linear-gradient(135deg, rgba(15, 118, 110, 0.45), rgba(13, 148, 136, 0.36));
        border-color: rgba(94, 234, 212, 0.55);
        color: #ffffff;
        box-shadow: 0 6px 18px rgba(20, 184, 166, 0.3);
    }

    .lf-dash-dock-report:hover i {
        color: #99f6e4;
    }

    @media (max-width: 991px) {
        .dashboard-content {
            padding-bottom: 88px !important;
        }

        .lf-dash-dock {
            left: 10px;
            right: 10px;
            bottom: max(10px, env(safe-area-inset-bottom));
            max-width: 480px;
            width: auto;
            margin: 0 auto;
            transform: none;
        }

        .lf-dash-dock-inner {
            width: 100%;
            justify-content: space-between;
            gap: 3px;
            padding: 6px;
            border-radius: 18px;
        }

        .lf-dash-dock-item {
            flex: 1 1 0;
            min-width: 0;
            padding: 7px 4px;
            border-radius: 12px;
            font-size: 0.68rem;
        }

        .lf-dash-dock-divider,
        .lf-dash-dock-report {
            display: none !important;
        }

        #lfReportConcernDock {
            right: 14px !important;
            bottom: calc(max(10px, env(safe-area-inset-bottom)) + 74px) !important;
            z-index: 185 !important;
        }

        #lfReportConcernRestoreTab {
            bottom: calc(max(10px, env(safe-area-inset-bottom)) + 78px) !important;
            z-index: 185 !important;
        }
    }

    @media (max-width: 420px) {
        .lf-dash-dock {
            left: 8px;
            right: 8px;
        }

        .lf-dash-dock-inner {
            gap: 2px;
            padding: 5px;
        }

        .lf-dash-dock-item {
            padding: 7px 2px;
            gap: 3px;
            font-size: 0.64rem;
        }

        .lf-dash-dock-item i {
            font-size: 0.95rem;
        }
    }

    body.is-embedded .lf-dash-dock,
    .lf-dash-dock.is-hidden-embed {
        display: none !important;
    }

    @media print {
        .lf-dash-dock {
            display: none !important;
        }
    }
</style>

<nav id="lfDashboardFloatingDock" class="lf-dash-dock" aria-label="Quick dashboard navigation">
    <div class="lf-dash-dock-inner">
        <a href="{{ url('/home') }}" class="lf-dash-dock-item {{ $isDockHome ? 'is-active' : '' }}" title="Dashboard Home">
            <i class="fa-solid fa-house"></i>
            <span>Home</span>
        </a>

        <a href="{{ $dockCanAccess ? url('/accounts/notes/' . $dockUser->id) : url('/subscription') }}" class="lf-dash-dock-item {{ $isDockNotes ? 'is-active' : '' }}" title="My Notes">
            <i class="fa-solid fa-pen-to-square"></i>
            <span>Notes</span>
        </a>

        <a href="{{ $dockCanAccess ? url('/accounts/bookmarks/' . $dockUser->id) : url('/subscription') }}" class="lf-dash-dock-item {{ $isDockBookmarks ? 'is-active' : '' }}" title="My Bookmarks">
            <i class="fa-solid fa-bookmark"></i>
            <span>Bookmarks</span>
        </a>

        <a href="{{ url('/chatroom/' . $dockChatroomSlug) }}" class="lf-dash-dock-item {{ $isDockChatroom ? 'is-active' : '' }}" title="Community Chatroom">
            <i class="fa-solid fa-comments"></i>
            <span>Chatroom</span>
        </a>

        <a href="{{ url('/accounts/profile/' . $dockUser->id) }}" class="lf-dash-dock-item {{ $isDockProfile ? 'is-active' : '' }}" title="My Profile">
            <i class="fa-solid fa-circle-user"></i>
            <span>Profile</span>
        </a>

        <span class="lf-dash-dock-divider" aria-hidden="true"></span>

        <button type="button"
                id="lfDockReportBtn"
                class="lf-dash-dock-item lf-dash-dock-report"
                onclick="if (typeof openReportConcernModal === 'function') { openReportConcernModal(); }"
                title="Report a Concern"
                aria-label="Report a Concern">
            <i class="fa-solid fa-flag"></i>
            <span>Report</span>
        </button>
    </div>
</nav>

<script>
    (function () {
        var dock = document.getElementById('lfDashboardFloatingDock');
        if (!dock) return;

        if (window.self !== window.top) {
            dock.classList.add('is-hidden-embed');
            return;
        }

        var sidebar = document.getElementById('sidebar') || document.querySelector('.sidebar');
        if (!sidebar) return;

        function syncSidebarCenter() {
            dock.classList.toggle('sidebar-is-collapsed', sidebar.classList.contains('collapsed'));
        }

        syncSidebarCenter();

        if (typeof MutationObserver !== 'undefined') {
            var observer = new MutationObserver(syncSidebarCenter);
            observer.observe(sidebar, { attributes: true, attributeFilter: ['class'] });
        }
    })();
</script>
@endonce
@endauth
