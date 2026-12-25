<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
        <!-- Break out of iframes if loaded inside embedded view -->
    <script>
        if (window.self !== window.top) {
            window.top.location.href = window.location.href.replace(/[?&]embedded=1/g, '');
        }
    </script>
    <title>@yield('title', 'Admin Dashboard') | Lawsforum</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom Admin CSS -->
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
    <style>
        :root {
            --sidebar-width: 280px !important;
        }
        .sidebar {
            width: 280px !important;
        }
        .main-content {
            margin-left: 280px !important;
            width: calc(100% - 280px) !important;
            max-width: calc(100% - 280px) !important;
        }
        .sidebar.collapsed {
            width: 70px !important;
        }
        .main-content.collapsed-sidebar {
            margin-left: 70px !important;
            width: calc(100% - 70px) !important;
            max-width: calc(100% - 70px) !important;
        }
        .sidebar-header {
            padding: 20px 18px !important;
            gap: 10px !important;
            display: flex !important;
            align-items: center !important;
        }
        .sidebar-logo {
            font-size: 18px !important;
            white-space: nowrap !important;
            overflow: visible !important;
            line-height: 1.2 !important;
        }
        .sidebar-toggle-btn {
            flex-shrink: 0 !important;
            margin-left: auto !important;
        }
        select.form-control {
            background-color: #121824 !important;
            color: #f3f4f6 !important;
            color-scheme: dark;
        }
        select.form-control option,
        select.form-control optgroup {
            background-color: #121824;
            color: #f3f4f6;
        }
    </style>
    @yield('styles')
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header" style="padding: 20px 18px; gap: 10px;">
            @include('partials._header_brand_mark', ['size' => 'sm'])
            <div class="sidebar-logo" style="font-size: 18px; white-space: nowrap !important; line-height: 1.2;">Lawsforum Admin</div>
            <button id="toggle-sidebar" class="sidebar-toggle-btn" title="Toggle Sidebar" style="flex-shrink: 0; margin-left: auto;">
                <i class="fa-solid fa-angles-left"></i>
            </button>
        </div>

        @php
            $isEventModeActive = function_exists('is_researcher_event_mode') && is_researcher_event_mode();
        @endphp
        <div style="margin: 4px 16px 12px 16px;">
            <a href="{{ route('admin.dashboard') }}" title="Click to change operating mode in Dashboard" style="text-decoration: none; display: flex; align-items: center; justify-content: space-between; padding: 7px 12px; border-radius: 8px; font-size: 11px; font-weight: 600; {{ $isEventModeActive ? 'background: rgba(139, 92, 246, 0.15); border: 1px solid rgba(139, 92, 246, 0.35); color: #c4b5fd;' : 'background: rgba(59, 130, 246, 0.08); border: 1px solid rgba(59, 130, 246, 0.2); color: #93c5fd;' }}">
                <span style="display: flex; align-items: center; gap: 6px;">
                    <span style="width: 7px; height: 7px; border-radius: 50%; background: {{ $isEventModeActive ? '#a78bfa' : '#3b82f6' }}; box-shadow: 0 0 8px {{ $isEventModeActive ? '#a78bfa' : '#3b82f6' }};"></span>
                    <span>{{ $isEventModeActive ? 'Researcher Event Mode' : 'Standard Mode' }}</span>
                </span>
                <i class="fa-solid fa-sliders" style="font-size: 10px; opacity: 0.7;"></i>
            </a>
        </div>

        <ul class="sidebar-menu">
            @if(Auth::user()->hasAdminPermission('dashboard'))
            <li class="menu-item {{ Request::is('admin') ? 'active' : '' }}">
                <a href="{{ route('admin.dashboard') }}">
                    <i class="fa-solid fa-chart-pie"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            @endif
            @if(Auth::user()->isSuperAdmin())
            <li class="menu-item {{ Request::is('admin/admins*') ? 'active' : '' }}">
                <a href="{{ route('admin.admins.index') }}">
                    <i class="fa-solid fa-crown" style="color: #fbbf24;"></i>
                    <span>Admins &amp; Privileges</span>
                </a>
            </li>
            <li class="menu-item {{ Request::is('admin/adwoa-settings*') ? 'active' : '' }}">
                @php
                    $adwoaSidebarEnabled = \App\Services\AdwoaLegalAssistantService::isEnabled();
                    $todayAdwoaCount = 0;
                    try {
                        if (\Illuminate\Support\Facades\Schema::hasTable('adwoa_interactions')) {
                            $todayAdwoaCount = \App\AdwoaInteraction::whereDate('created_at', \Carbon\Carbon::today())->count();
                        }
                    } catch (\Throwable $e) {
                        $todayAdwoaCount = 0;
                    }
                @endphp
                <a href="{{ route('admin.adwoa-settings.index') }}" style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <i class="fa-solid fa-gavel" style="color: #10b981;"></i>
                        <span>Adwoa AI Chatbot</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 5px;">
                        @if($todayAdwoaCount > 0)
                            <span style="background-color: #10b981; color: #052e16; font-size: 10px; font-weight: 700; padding: 2px 6px; border-radius: 10px; line-height: 1;">{{ $todayAdwoaCount }}</span>
                        @endif
                        <span style="background-color: {{ $adwoaSidebarEnabled ? 'rgba(16, 185, 129, 0.2)' : 'rgba(148, 163, 184, 0.18)' }}; color: {{ $adwoaSidebarEnabled ? '#34d399' : '#94a3b8' }}; font-size: 10px; font-weight: 700; padding: 2px 7px; border-radius: 999px; letter-spacing: 0.04em;">
                            {{ $adwoaSidebarEnabled ? 'ON' : 'OFF' }}
                        </span>
                    </div>
                </a>
            </li>
            <li class="menu-item {{ Request::is('admin/footer-contact*') ? 'active' : '' }}">
                @php
                    try {
                        $footerContactSidebarEnabled = \App\RegistrationSetting::shouldDisplayFooterContact();
                    } catch (\Throwable $e) {
                        $footerContactSidebarEnabled = false;
                    }
                @endphp
                <a href="{{ route('admin.footer-contact.index') }}" style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <i class="fa-solid fa-phone" style="color: #38bdf8;"></i>
                        <span>Footer Contact</span>
                    </div>
                    <span style="background-color: {{ $footerContactSidebarEnabled ? 'rgba(16, 185, 129, 0.2)' : 'rgba(148, 163, 184, 0.18)' }}; color: {{ $footerContactSidebarEnabled ? '#34d399' : '#94a3b8' }}; font-size: 10px; font-weight: 700; padding: 2px 7px; border-radius: 999px; letter-spacing: 0.04em;">
                        {{ $footerContactSidebarEnabled ? 'ON' : 'OFF' }}
                    </span>
                </a>
            </li>
            <li class="menu-item {{ Request::is('admin/tawk-visits*') ? 'active' : '' }}">
                @php
                    $tawkWeeksBadge = 0;
                    try {
                        if (\Illuminate\Support\Facades\Schema::hasTable('tawk_weekly_visits')) {
                            $tawkWeeksBadge = \App\TawkWeeklyVisit::count();
                        }
                    } catch (\Throwable $e) {
                        $tawkWeeksBadge = 0;
                    }
                @endphp
                <a href="{{ route('admin.tawk-visits.index') }}" style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <i class="fa-solid fa-chart-line" style="color: #06b6d4;"></i>
                        <span>Tawk.to Visits</span>
                    </div>
                    @if($tawkWeeksBadge > 0)
                        <span style="background-color: rgba(6, 182, 212, 0.18); color: #67e8f9; font-size: 10px; font-weight: 700; padding: 2px 7px; border-radius: 999px; letter-spacing: 0.02em;">
                            {{ $tawkWeeksBadge }} wks
                        </span>
                    @endif
                </a>
            </li>
            <li class="menu-item {{ Request::is('admin/homepage-events*') ? 'active' : '' }}">
                @php
                    $eventNavStatus = 'OFF';
                    $eventNavBg = 'rgba(148, 163, 184, 0.18)';
                    $eventNavColor = '#94a3b8';
                    try {
                        if (\Illuminate\Support\Facades\Schema::hasTable('homepage_events')) {
                            $activeEvtNav = \App\HomepageEvent::activeForHomepage();
                            if ($activeEvtNav) {
                                if ($activeEvtNav->hasPdfFile()) {
                                    $eventNavStatus = 'LIVE';
                                    $eventNavBg = 'rgba(16, 185, 129, 0.22)';
                                    $eventNavColor = '#34d399';
                                } else {
                                    $eventNavStatus = 'NO PDF';
                                    $eventNavBg = 'rgba(245, 158, 11, 0.22)';
                                    $eventNavColor = '#fcd34d';
                                }
                            } else {
                                $scheduledEvtNav = \App\HomepageEvent::where('is_active', true)
                                    ->whereNotNull('starts_at')
                                    ->whereDate('starts_at', '>', \Carbon\Carbon::today())
                                    ->first();
                                if ($scheduledEvtNav) {
                                    $eventNavStatus = 'SCHED';
                                    $eventNavBg = 'rgba(56, 189, 248, 0.2)';
                                    $eventNavColor = '#7dd3fc';
                                }
                            }
                        }
                    } catch (\Throwable $e) {
                        $eventNavStatus = 'OFF';
                    }
                @endphp
                <a href="{{ route('admin.homepage-events.index') }}" style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <i class="fa-solid fa-gift" style="color: #f87171;"></i>
                        <span>Homepage Events</span>
                    </div>
                    <span style="background-color: {{ $eventNavBg }}; color: {{ $eventNavColor }}; font-size: 10px; font-weight: 700; padding: 2px 7px; border-radius: 999px; letter-spacing: 0.04em;">
                        {{ $eventNavStatus }}
                    </span>
                </a>
            </li>
            <li class="menu-item {{ Request::is('admin/seo-settings*') ? 'active' : '' }}">
                <a href="{{ route('admin.seo-settings.index') }}" style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <i class="fa-solid fa-magnifying-glass-chart" style="color: #34d399;"></i>
                        <span>SEO &amp; Growth</span>
                    </div>
                    <span style="background-color: rgba(16, 185, 129, 0.22); color: #34d399; font-size: 10px; font-weight: 700; padding: 2px 7px; border-radius: 999px; letter-spacing: 0.04em;">
                        LIVE
                    </span>
                </a>
            </li>
            @endif
            @if(Auth::user()->hasAdminPermission('users'))
            <li class="menu-item {{ Request::is('admin/users*') ? 'active' : '' }}">
                <a href="{{ route('admin.users.index') }}">
                    <i class="fa-solid fa-users"></i>
                    <span>Users Management</span>
                </a>
            </li>
            @endif
            @if(Auth::user()->hasAdminPermission('guest_monitor'))
            <li class="menu-item {{ Request::is('admin/guest-clicks*') ? 'active' : '' }}">
                <a href="{{ route('admin.guest-clicks.index') }}" style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <i class="fa-solid fa-user-secret"></i>
                        <span>Guest Access Monitor</span>
                    </div>
                    @php
                        $todayGuestClicksCount = 0;
                        try {
                            if (\Illuminate\Support\Facades\Schema::hasTable('guest_access_clicks')) {
                                $todayGuestClicksCount = \App\GuestAccessClick::whereDate('created_at', \Carbon\Carbon::today())->count();
                            }
                        } catch (\Throwable $e) {
                            $todayGuestClicksCount = 0;
                        }
                    @endphp
                    @if($todayGuestClicksCount > 0)
                        <span style="background-color: #10b981; color: #052e16; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 10px; line-height: 1;">{{ $todayGuestClicksCount }}</span>
                    @endif
                </a>
            </li>
            @endif
            @if(Auth::user()->hasAdminPermission('bulk_emails'))
            <li class="menu-item {{ Request::is('admin/bulk-emails*') ? 'active' : '' }}">
                <a href="{{ route('admin.bulk-emails.index') }}">
                    <i class="fa-solid fa-envelopes-bulk"></i>
                    <span>Bulk Emails</span>
                </a>
            </li>
            @endif
            @if(Auth::user()->hasAdminPermission('sent_emails'))
            <li class="menu-item {{ Request::is('admin/sent-emails*') ? 'active' : '' }}">
                <a href="{{ route('admin.sent-emails.index') }}">
                    <i class="fa-solid fa-paper-plane"></i>
                    <span>Sent Emails</span>
                </a>
            </li>
            @endif
            <li class="menu-item {{ Request::is('admin/profile*') ? 'active' : '' }}">
                <a href="{{ route('admin.profile.index') }}">
                    <i class="fa-solid fa-user-shield"></i>
                    <span>Admin Profile</span>
                </a>
            </li>
            @if(Auth::user()->hasAdminPermission('notifications'))
            <li class="menu-item {{ Request::is('admin/notifications*') ? 'active' : '' }}">
                <a href="{{ route('admin.notifications.index') }}" style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <i class="fa-solid fa-bell"></i>
                        <span>Notifications</span>
                    </div>
                    @php
                        $unreadNotificationsCount = \App\AdminNotification::whereNull('read_at')->count();
                    @endphp
                    @if($unreadNotificationsCount > 0)
                        <span style="background-color: #ef4444; color: #fff; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 10px; line-height: 1;">{{ $unreadNotificationsCount }}</span>
                    @endif
                </a>
            </li>
            @endif
            @if(Auth::user()->hasAdminPermission('news_blog'))
            <li class="menu-item {{ Request::is('admin/news*') ? 'active' : '' }}">
                <a href="{{ route('admin.news.index') }}">
                    <i class="fa-solid fa-newspaper"></i>
                    <span>News & Articles</span>
                </a>
            </li>
            <li class="menu-item {{ Request::is('admin/blog*') ? 'active' : '' }}">
                <a href="{{ route('admin.blog.index') }}">
                    <i class="fa-solid fa-feather-pointed" style="color: #3b82f6;"></i>
                    <span>Blog Articles</span>
                </a>
            </li>
            @endif
            @if(Auth::user()->hasAdminPermission('legal_content'))
            <li class="menu-item {{ Request::is('admin/constitutions*') ? 'active' : '' }}">
                <a href="{{ route('admin.constitutions.index') }}">
                    <i class="fa-solid fa-landmark-flag"></i>
                    <span>The Constitution</span>
                </a>
            </li>
            <li class="menu-item {{ Request::is('admin/laws*') ? 'active' : '' }}">
                <a href="{{ route('admin.laws.index') }}">
                    <i class="fa-solid fa-book-bookmark"></i>
                    <span>Laws & Acts</span>
                </a>
            </li>
            <li class="menu-item {{ Request::is('admin/case-laws*') ? 'active' : '' }}">
                <a href="{{ route('admin.case-laws.index') }}">
                    <i class="fa-solid fa-gavel"></i>
                    <span>Case Laws</span>
                </a>
            </li>
            <li class="menu-item {{ Request::is('admin/library*') ? 'active' : '' }}">
                <a href="{{ route('admin.library.index') }}">
                    <i class="fa-solid fa-book-open"></i>
                    <span>PDF Library</span>
                </a>
            </li>
            <li class="menu-item {{ Request::is('admin/legal-categories*') ? 'active' : '' }}">
                <a href="{{ route('admin.legal-categories.index') }}">
                    <i class="fa-solid fa-layer-group"></i>
                    <span>Legal Categories</span>
                </a>
            </li>
            @endif
            @if(Auth::user()->hasAdminPermission('site_appearance'))
            <li class="menu-item {{ Request::is('admin/homepage-settings*') ? 'active' : '' }}">
                <a href="{{ route('admin.homepage-settings.index') }}">
                    <i class="fa-solid fa-sliders"></i>
                    <span>Homepage Settings</span>
                </a>
            </li>
            <li class="menu-item {{ Request::is('admin/homepage-custom-slides*') ? 'active' : '' }}">
                <a href="{{ route('admin.homepage-custom-slides.index') }}">
                    <i class="fa-solid fa-circle-plus"></i>
                    <span>Custom Slide Panels</span>
                </a>
            </li>
            <li class="menu-item {{ Request::is('admin/navigation-menus*') ? 'active' : '' }}">
                <a href="{{ route('navigation-menus.index') }}">
                    <i class="fa-solid fa-bars"></i>
                    <span>Header Menus</span>
                </a>
            </li>
            <li class="menu-item {{ Request::is('admin/additional-menus*') ? 'active' : '' }}">
                <a href="{{ route('admin.additional-menus.index') }}">
                    <i class="fa-solid fa-layer-group"></i>
                    <span>Additional Menus</span>
                </a>
            </li>
            <li class="menu-item {{ Request::is('admin/job-category-cards*') ? 'active' : '' }}">
                <a href="{{ route('admin.job-category-cards.index') }}">
                    <i class="fa-solid fa-briefcase"></i>
                    <span>Job Category Cards</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('chatroom.index') }}" target="_blank">
                    <i class="fa-solid fa-comments"></i>
                    <span>Live Chatrooms</span>
                </a>
            </li>
            @endif
            @if(Auth::user()->hasAdminPermission('ads'))
            <li class="menu-item {{ (Request::is('admin/sidebar-ads*') || Request::is('admin/ads*')) ? 'active' : '' }}">
                <a href="{{ route('admin.ads.campaigns') }}">
                    <i class="fa-solid fa-rectangle-ad"></i>
                    <span>Advertisements</span>
                    @php
                        try {
                            $pendingAdCount = \App\AdCampaign::where('status', 'pending_approval')->count();
                        } catch (\Exception $e) { $pendingAdCount = 0; }
                    @endphp
                    @if($pendingAdCount > 0)
                        <span class="badge" style="margin-left: auto; background: #0f766e; color: #000; font-weight: 800; border-radius: 100px; padding: 2px 7px; font-size: 10.5px;">{{ $pendingAdCount }}</span>
                    @endif
                </a>
            </li>
            @endif
            @if(Auth::user()->hasAdminPermission('site_appearance'))
            <li class="menu-item {{ Request::is('admin/researcher-types*') ? 'active' : '' }}">
                <a href="{{ route('admin.researcher-types.index') }}">
                    <i class="fa-solid fa-user-tag"></i>
                    <span>Researcher Types</span>
                </a>
            </li>
            <li class="menu-item {{ Request::is('admin/onboarding-tour*') ? 'active' : '' }}">
                <a href="{{ route('admin.onboarding-tour.index') }}">
                    <i class="fa-solid fa-compass"></i>
                    <span>Guided Tour Content</span>
                </a>
            </li>
            <li class="menu-item {{ Request::is('admin/platform-updates*') ? 'active' : '' }}">
                <a href="{{ route('admin.platform-updates.index') }}">
                    <i class="fa-solid fa-bullhorn"></i>
                    <span>Feature Updates & Tours</span>
                </a>
            </li>
            @endif
            @if(Auth::user()->hasAdminPermission('subscriptions_payments'))
            <li class="menu-item {{ Request::is('admin/demo-settings*') ? 'active' : '' }}">
                <a href="{{ route('admin.demo-settings.index') }}">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    <span>Demo Settings</span>
                </a>
            </li>
            <li class="menu-item {{ Request::is('admin/registration-settings*') ? 'active' : '' }}">
                <a href="{{ route('admin.registration-settings.index') }}">
                    <i class="fa-solid fa-user-lock"></i>
                    <span>Registration Gates</span>
                </a>
            </li>
            <li class="menu-item {{ Request::is('admin/reading-limits*') ? 'active' : '' }}">
                <a href="{{ route('admin.reading-limits.index') }}">
                    <i class="fa-solid fa-gauge-high"></i>
                    <span>Reading Limits & Gates</span>
                </a>
            </li>
            <li class="menu-item {{ Request::is('admin/subscriptions*') ? 'active' : '' }}">
                <a href="{{ route('admin.subscriptions.index') }}">
                    <i class="fa-solid fa-list-check"></i>
                    <span>Subscription Plans</span>
                </a>
            </li>
            <li class="menu-item {{ Request::is('admin/payment-settings*') ? 'active' : '' }}">
                <a href="{{ route('admin.payment-settings.index') }}">
                    <i class="fa-solid fa-credit-card"></i>
                    <span>Flutterwave Gateway</span>
                    @if(\App\PaymentSetting::getActiveGateway() === 'flutterwave')
                        <span style="width: 8px; height: 8px; background: #10b981; border-radius: 50%; display: inline-block; margin-left: 6px; box-shadow: 0 0 8px #10b981;"></span>
                    @endif
                </a>
            </li>
            <li class="menu-item {{ Request::is('admin/payment-settings/alexpay*') ? 'active' : '' }}">
                <a href="{{ route('admin.payment-settings.alexpay') }}">
                    <i class="fa-solid fa-wallet"></i>
                    <span>Alexpay Gateway</span>
                    @if(\App\PaymentSetting::getActiveGateway() === 'alexpay')
                        <span style="width: 8px; height: 8px; background: #10b981; border-radius: 50%; display: inline-block; margin-left: 6px; box-shadow: 0 0 8px #10b981;"></span>
                    @endif
                </a>
            </li>
            @endif
            @if(Auth::user()->hasAdminPermission('system_security'))
            <li class="menu-item {{ Request::is('admin/profile*') ? 'active' : '' }}">
                <a href="{{ route('admin.profile.index') }}#two-factor-auth" style="display: flex; align-items: center; justify-content: space-between;">
                    <span style="display: flex; align-items: center; gap: 12px;">
                        <i class="fa-solid fa-key"></i>
                        <span>Two-Factor Auth (2FA)</span>
                    </span>
                    <span style="width: 8px; height: 8px; border-radius: 50%; display: inline-block; {{ \App\AdminTwoFactorCode::isEnabled() ? 'background: #10b981; box-shadow: 0 0 8px #10b981;' : 'background: #64748b;' }}"></span>
                </a>
            </li>
            <li class="menu-item {{ Request::is('admin/maintenance-settings*') ? 'active' : '' }}">
                <a href="{{ route('admin.maintenance-settings.index') }}">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>Maintenance Mode</span>
                    @if(maintenance_setting('maintenance_enabled', false))
                        <span style="width: 8px; height: 8px; background: #ef4444; border-radius: 50%; display: inline-block; margin-left: 6px; animation: pulse 2s infinite;"></span>
                    @endif
                </a>
            </li>
            @endif
        </ul>

        <div class="sidebar-footer" style="display: flex; flex-direction: column; gap: 8px;">
            <a href="{{ route('admin.profile.index') }}" style="display: flex; align-items: center; gap: 10px; padding: 8px 12px; background: rgba(255, 255, 255, 0.04); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 12px; color: #cbd5e1; text-decoration: none; font-size: 13px; font-weight: 600; transition: all 0.2s ease;">
                <div style="width: 28px; height: 28px; border-radius: 8px; background: {{ Auth::user()->isSuperAdmin() ? 'linear-gradient(135deg, #f59e0b, #d97706)' : '#3b82f6' }}; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 12px; flex-shrink: 0;">
                    <i class="fa-solid {{ Auth::user()->isSuperAdmin() ? 'fa-crown' : 'fa-user-shield' }}"></i>
                </div>
                <div style="flex: 1; min-width: 0; overflow: hidden;">
                    <div style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ Auth::user()->name ?? 'Admin' }}</div>
                    <div style="font-size: 10px; font-weight: 700; color: {{ Auth::user()->isSuperAdmin() ? '#fbbf24' : '#60a5fa' }}; text-transform: uppercase; letter-spacing: 0.4px;">
                        {{ Auth::user()->getAdminRoleLabel() }}
                    </div>
                </div>
                <i class="fa-solid fa-gear" style="font-size: 12px; color: #64748b;"></i>
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Flash Message Container -->
        @if(session('success') || session('error'))
            @php
                $isSuccess = session('success');
                $message = $isSuccess ? session('success') : session('error');
                $accentColor = $isSuccess ? 'var(--success-color)' : 'var(--danger-color)';
                $iconClass = $isSuccess ? 'fa-solid fa-circle-check' : 'fa-solid fa-triangle-exclamation';
                $alertId = $isSuccess ? 'flash-success' : 'flash-error';
            @endphp
            <div id="{{ $alertId }}" class="flash-alert" style="
                background: rgba(18, 24, 36, 0.95);
                border: 1px solid {{ $isSuccess ? 'rgba(16, 185, 129, 0.2)' : 'rgba(239, 68, 68, 0.2)' }};
                border-left: 4px solid {{ $accentColor }};
                border-radius: 12px;
                padding: 16px 24px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-top: 32px;
                margin-bottom: 24px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
                backdrop-filter: blur(8px);
                -webkit-backdrop-filter: blur(8px);
                animation: slideInDown 0.4s cubic-bezier(0.4, 0, 0.2, 1);
                transition: all 0.5s ease;
                position: relative;
                overflow: hidden;
            ">
                <!-- Premium Progress Bar indicating 10s timeout -->
                <div style="
                    position: absolute;
                    bottom: 0;
                    left: 0;
                    height: 3px;
                    width: 100%;
                    background: {{ $accentColor }};
                    opacity: 0.7;
                    transform-origin: left;
                    animation: shrinkProgress 10s linear forwards;
                "></div>

                <div style="display: flex; align-items: center; gap: 12px; z-index: 1;">
                    <i class="{{ $iconClass }}" style="color: {{ $accentColor }}; font-size: 20px;"></i>
                    <span style="font-size: 14px; font-weight: 600; color: #f1f5f9;">{{ $message }}</span>
                </div>
                <button type="button" onclick="dismissFlashAlert('{{ $alertId }}')" style="
                    background: transparent;
                    border: none;
                    color: var(--text-secondary);
                    font-size: 18px;
                    cursor: pointer;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    padding: 4px;
                    border-radius: 6px;
                    transition: var(--transition-smooth);
                    outline: none;
                    z-index: 1;
                " onmouseover="this.style.color='#f3f4f6'; this.style.background='rgba(255,255,255,0.05)';" onmouseout="this.style.color='var(--text-secondary)'; this.style.background='transparent';">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Inline script to prevent layout shift/flicker -->
    <script>
        (function() {
            if (localStorage.getItem('admin_sidebar_collapsed') === 'true') {
                document.querySelector('.sidebar').classList.add('collapsed');
                document.querySelector('.main-content').classList.add('collapsed-sidebar');
            }
        })();
    </script>

    <!-- Sidebar Toggle Event Listener -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toggleBtn = document.getElementById('toggle-sidebar');
            const sidebar = document.querySelector('.sidebar');
            const mainContent = document.querySelector('.main-content');
            const toggleIcon = toggleBtn ? toggleBtn.querySelector('i') : null;

            if (toggleBtn && sidebar && mainContent) {
                // Initialize toggle button icon based on active state
                if (sidebar.classList.contains('collapsed') && toggleIcon) {
                    toggleIcon.classList.replace('fa-angles-left', 'fa-angles-right');
                }

                toggleBtn.addEventListener('click', function() {
                    const collapsed = sidebar.classList.toggle('collapsed');
                    mainContent.classList.toggle('collapsed-sidebar', collapsed);
                    
                    if (toggleIcon) {
                        if (collapsed) {
                            toggleIcon.classList.replace('fa-angles-left', 'fa-angles-right');
                        } else {
                            toggleIcon.classList.replace('fa-angles-right', 'fa-angles-left');
                        }
                    }
                    localStorage.setItem('admin_sidebar_collapsed', collapsed);
                });
            }
        });
    </script>

    <!-- Flash Alert Auto-Dismiss Script -->
    <script>
        function dismissFlashAlert(id) {
            const alertEl = document.getElementById(id);
            if (alertEl) {
                alertEl.style.transform = 'translateY(-20px)';
                alertEl.style.opacity = '0';
                setTimeout(() => {
                    alertEl.remove();
                }, 500);
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const successAlert = document.getElementById('flash-success');
            const errorAlert = document.getElementById('flash-error');
            
            if (successAlert) {
                setTimeout(() => {
                    dismissFlashAlert('flash-success');
                }, 10000);
            }
            if (errorAlert) {
                setTimeout(() => {
                    dismissFlashAlert('flash-error');
                }, 10000);
            }
        });
    </script>

    @yield('scripts')

    <!-- Auto-scroll sidebar to active menu item -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const activeItem = document.querySelector('.sidebar-menu .menu-item.active');
            if (activeItem) {
                activeItem.scrollIntoView({ block: 'center', behavior: 'smooth' });
            }
        });
    </script>
@include('partials._premium_guest_gate')

<!--Start of Tawk.to Script-->
<script type="text/javascript">
   var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
   (function(){
   var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
   s1.async=true;
   s1.src='https://embed.tawk.to/6a7df4c6bc79881d4b22fbbc/1jvu08a2a';
   s1.charset='UTF-8';
   s1.setAttribute('crossorigin','*');
   s0.parentNode.insertBefore(s1,s0);
   })();
</script>
<!--End of Tawk.to Script-->
</body>
</html>
