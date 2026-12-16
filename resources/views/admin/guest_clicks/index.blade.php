@extends('layouts.admin')

@section('title', 'Guest Access Monitor')

@section('styles')
<style>
    .gc-analytics-grid {
        display: grid;
        grid-template-columns: 1.45fr 1fr;
        gap: 20px;
        margin-bottom: 28px;
    }

    @media (max-width: 1100px) {
        .gc-analytics-grid {
            grid-template-columns: 1fr;
        }
    }

    .gc-panel {
        background: var(--card-bg);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 22px 24px;
    }

    .gc-panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
    }

    .gc-panel-title {
        font-size: 15px;
        font-weight: 700;
        color: var(--text-primary);
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0;
    }

    .gc-panel-sub {
        font-size: 12px;
        color: var(--text-secondary);
    }

    .gc-chart-wrap {
        height: 190px;
        display: flex;
        align-items: flex-end;
        gap: 8px;
        padding-top: 22px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }

    .gc-bar-col {
        flex: 1;
        min-width: 0;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-end;
        gap: 6px;
    }

    .gc-bar-count {
        font-size: 11px;
        font-weight: 700;
        color: #93c5fd;
        line-height: 1;
        min-height: 12px;
    }

    .gc-bar-track {
        width: 100%;
        max-width: 28px;
        flex: 1;
        display: flex;
        align-items: flex-end;
        justify-content: center;
    }

    .gc-bar-fill {
        width: 100%;
        border-radius: 6px 6px 0 0;
        background: linear-gradient(180deg, #10b981 0%, #0f766e 100%);
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);
        transition: opacity 0.2s ease, transform 0.2s ease;
    }

    .gc-bar-fill.is-zero {
        height: 3px !important;
        background: rgba(255, 255, 255, 0.08);
        box-shadow: none;
    }

    .gc-bar-col:hover .gc-bar-fill:not(.is-zero) {
        opacity: 0.9;
        transform: scaleY(1.03);
        transform-origin: bottom;
    }

    .gc-bar-labels {
        display: flex;
        gap: 8px;
        margin-top: 8px;
    }

    .gc-bar-date {
        flex: 1;
        min-width: 0;
        text-align: center;
        font-size: 10px;
        color: var(--text-secondary);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .gc-breakdown-section + .gc-breakdown-section {
        margin-top: 22px;
        padding-top: 18px;
        border-top: 1px solid var(--border-color);
    }

    .gc-breakdown-list {
        display: flex;
        flex-direction: column;
        gap: 11px;
    }

    .gc-progress-row {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .gc-progress-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 12.5px;
        color: var(--text-primary);
        gap: 8px;
    }

    .gc-progress-track {
        width: 100%;
        height: 7px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.06);
        overflow: hidden;
    }

    .gc-progress-bar {
        height: 100%;
        border-radius: 999px;
        background: linear-gradient(90deg, #3b82f6 0%, #10b981 100%);
    }

    .gc-filter-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: flex-end;
        padding: 18px 24px;
        border-bottom: 1px solid var(--border-color);
        background: rgba(15, 23, 42, 0.45);
    }

    .gc-filter-group {
        display: flex;
        flex-direction: column;
        gap: 5px;
        min-width: 140px;
        flex: 1;
    }

    .gc-filter-group.is-search {
        flex: 1.6;
        min-width: 200px;
    }

    .gc-filter-group label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--text-secondary);
    }

    .gc-filter-control {
        width: 100%;
        padding: 8px 12px;
        background: var(--bg-secondary);
        border: 1px solid var(--border-color);
        border-radius: 8px;
        color: var(--text-primary);
        font-size: 13px;
        outline: none;
    }

    .gc-filter-control:focus {
        border-color: var(--accent-color);
    }

    .gc-source-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 600;
        background: rgba(59, 130, 246, 0.14);
        color: #93c5fd;
        border: 1px solid rgba(59, 130, 246, 0.28);
        white-space: nowrap;
    }

    .gc-device-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 3px 9px;
        border-radius: 6px;
        font-size: 11.5px;
        font-weight: 600;
        background: rgba(255, 255, 255, 0.05);
        color: #cbd5e1;
        border: 1px solid rgba(255, 255, 255, 0.08);
        white-space: nowrap;
    }

    .gc-url-cell {
        max-width: 280px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        color: var(--text-secondary);
        font-size: 12.5px;
    }

    .gc-page-links {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .gc-page-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 14px;
        border-radius: 8px;
        font-size: 12.5px;
        font-weight: 600;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid var(--border-color);
        color: var(--text-primary);
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .gc-page-btn:hover:not(.is-disabled) {
        background: rgba(59, 130, 246, 0.18);
        border-color: rgba(59, 130, 246, 0.4);
    }

    .gc-page-btn.is-disabled {
        opacity: 0.45;
        pointer-events: none;
    }

    .gc-date-group-row {
        cursor: pointer;
        user-select: none;
    }

    .gc-date-group-row td {
        background: rgba(59, 130, 246, 0.08) !important;
        border-top: 1px solid rgba(59, 130, 246, 0.22);
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        padding: 10px 24px !important;
        transition: background-color 0.15s ease;
    }

    .gc-date-group-row:hover td {
        background: rgba(59, 130, 246, 0.14) !important;
    }

    .gc-date-chevron {
        font-size: 11px;
        color: #93c5fd;
        transition: transform 0.2s ease;
        display: inline-block;
    }

    .gc-date-group-row.is-expanded .gc-date-chevron {
        transform: rotate(90deg);
    }

    .gc-date-group-item.is-collapsed {
        display: none;
    }

    .gc-date-group-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .gc-date-group-title {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 700;
        color: #f8fafc;
    }

    .gc-date-group-meta {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 11.5px;
        font-weight: 600;
        color: #93c5fd;
    }
</style>
@endsection

@section('content')
<div class="page-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
    <div>
        <h1 class="page-title">Guest Access Monitor</h1>
        <p class="page-subtitle">Track every "Continue as Guest" click to measure users attempting to explore the platform.</p>
    </div>
    <div style="display: flex; align-items: center; gap: 10px;">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 600; padding: 10px 16px; border-radius: 10px; background: rgba(255, 255, 255, 0.05); border: 1px solid var(--border-color); color: #cbd5e1; text-decoration: none;">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Dashboard</span>
        </a>
        <a href="{{ route('admin.guest-clicks.export', request()->query()) }}" class="btn btn-primary btn-action" style="display: inline-flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 600; padding: 10px 18px; border-radius: 10px; text-decoration: none;">
            <i class="fa-solid fa-file-csv"></i>
            <span>Export CSV</span>
        </a>
    </div>
</div>

<!-- KPI Stats Grid -->
<div class="grid-stats">
    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-title">Total Guest Clicks</span>
            <div class="stat-icon" style="color: #10b981;"><i class="fa-solid fa-user-secret"></i></div>
        </div>
        <div class="stat-value">{{ number_format($totalClicks) }}</div>
        <div style="font-size: 12px; color: var(--text-secondary);">All-time Continue as Guest attempts</div>
    </div>

    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-title">Unique Visitors</span>
            <div class="stat-icon" style="color: #60a5fa;"><i class="fa-solid fa-fingerprint"></i></div>
        </div>
        <div class="stat-value">{{ number_format($uniqueVisitors) }}</div>
        <div style="font-size: 12px; color: var(--text-secondary);">
            @php
                $avgPerVisitor = $uniqueVisitors > 0 ? round($totalClicks / $uniqueVisitors, 1) : 0;
            @endphp
            Distinct IPs ({{ $avgPerVisitor }} clicks/visitor avg)
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-title">Clicks Today</span>
            <div class="stat-icon" style="color: #f59e0b;"><i class="fa-solid fa-bolt"></i></div>
        </div>
        <div class="stat-value">{{ number_format($todayClicks) }}</div>
        <div style="font-size: 12px; color: var(--text-secondary);">{{ number_format($todayUniqueVisitors) }} unique visitors today</div>
    </div>

    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-title">Last 7 Days</span>
            <div class="stat-icon" style="color: #a78bfa;"><i class="fa-solid fa-calendar-week"></i></div>
        </div>
        <div class="stat-value" style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
            <span>{{ number_format($last7DaysClicks) }}</span>
            <span style="font-size: 11px; font-weight: 600; color: #c4b5fd; background: rgba(139, 92, 246, 0.16); border: 1px solid rgba(139, 92, 246, 0.3); padding: 2px 8px; border-radius: 999px;">
                {{ number_format($last30DaysClicks) }} in 30d
            </span>
        </div>
        <div style="font-size: 12px; color: var(--text-secondary);">Rolling 7-day &amp; 30-day volume</div>
    </div>
</div>

<!-- Analytics Row -->
<div class="gc-analytics-grid">
    <!-- 14-Day Daily Trend Chart -->
    <div class="gc-panel">
        <div class="gc-panel-header">
            <div>
                <h2 class="gc-panel-title">
                    <i class="fa-solid fa-chart-column" style="color: #10b981;"></i>
                    <span>14-Day Click Activity</span>
                </h2>
                <div class="gc-panel-sub">Daily "Continue as Guest" clicks over the past two weeks</div>
            </div>
        </div>

        <div class="gc-chart-wrap">
            @foreach($dailyTrend as $day)
                <div class="gc-bar-col" title="{{ $day['date'] }}: {{ $day['count'] }} clicks ({{ $day['unique_ips'] }} unique IPs)">
                    <span class="gc-bar-count">{{ $day['count'] > 0 ? $day['count'] : '' }}</span>
                    <div class="gc-bar-track">
                        <div class="gc-bar-fill {{ $day['count'] === 0 ? 'is-zero' : '' }}" style="height: {{ $day['percent'] }}%;"></div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="gc-bar-labels">
            @foreach($dailyTrend as $idx => $day)
                <div class="gc-bar-date" title="{{ $day['date'] }}">
                    {{ $idx % 2 === 0 || $idx === count($dailyTrend) - 1 ? $day['label'] : '' }}
                </div>
            @endforeach
        </div>
    </div>

    <!-- Source & Device Breakdown -->
    <div class="gc-panel">
        <div class="gc-breakdown-section">
            <div class="gc-panel-header" style="margin-bottom: 12px;">
                <h2 class="gc-panel-title">
                    <i class="fa-solid fa-route" style="color: #60a5fa;"></i>
                    <span>Clicks by Entry Point</span>
                </h2>
            </div>

            <div class="gc-breakdown-list">
                @forelse($sourceBreakdown as $src)
                    <div class="gc-progress-row">
                        <div class="gc-progress-meta">
                            <span>{{ $src['label'] }}</span>
                            <span style="color: var(--text-secondary); font-weight: 600;">
                                {{ number_format($src['count']) }} ({{ $src['percent'] }}%)
                            </span>
                        </div>
                        <div class="gc-progress-track">
                            <div class="gc-progress-bar" style="width: {{ $src['percent'] }}%;"></div>
                        </div>
                    </div>
                @empty
                    <div style="font-size: 13px; color: var(--text-secondary);">No clicks recorded yet.</div>
                @endforelse
            </div>
        </div>

        <div class="gc-breakdown-section">
            <div class="gc-panel-header" style="margin-bottom: 12px;">
                <h2 class="gc-panel-title">
                    <i class="fa-solid fa-mobile-screen-button" style="color: #a78bfa;"></i>
                    <span>Clicks by Device</span>
                </h2>
            </div>

            <div class="gc-breakdown-list">
                @foreach($deviceBreakdown as $dev)
                    @php
                        $devIcon = $dev['type'] === 'mobile'
                            ? 'fa-mobile-screen'
                            : ($dev['type'] === 'tablet' ? 'fa-tablet-screen-button' : 'fa-desktop');
                    @endphp
                    <div class="gc-progress-row">
                        <div class="gc-progress-meta">
                            <span style="display: inline-flex; align-items: center; gap: 7px;">
                                <i class="fa-solid {{ $devIcon }}" style="color: var(--text-secondary); width: 14px;"></i>
                                <span>{{ $dev['label'] }}</span>
                            </span>
                            <span style="color: var(--text-secondary); font-weight: 600;">
                                {{ number_format($dev['count']) }} ({{ $dev['percent'] }}%)
                            </span>
                        </div>
                        <div class="gc-progress-track">
                            <div class="gc-progress-bar" style="width: {{ $dev['percent'] }}%; background: linear-gradient(90deg, #8b5cf6 0%, #3b82f6 100%);"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- Filterable Click Log Table -->
<div class="card-table" style="width: 100%; margin-bottom: 40px;">
    <div class="table-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; padding: 20px 24px;">
        <div>
            <h2 style="font-size: 16px; font-weight: 700; color: #fff; margin: 0;">Guest Access Click Log</h2>
            <p style="font-size: 12.5px; color: var(--text-secondary); margin: 4px 0 0 0;">
                Showing {{ number_format($clicks->total()) }} matching click{{ $clicks->total() === 1 ? '' : 's' }}
            </p>
        </div>
        @if($clicks->count() > 0)
            <button type="button" id="gcToggleAllDatesBtn" class="gc-page-btn" style="cursor: pointer;">
                <i class="fa-solid fa-angles-down" style="font-size: 11px;"></i>
                <span>Expand All</span>
            </button>
        @endif
    </div>

    <form action="{{ route('admin.guest-clicks.index') }}" method="GET" class="gc-filter-bar">
        <div class="gc-filter-group">
            <label for="filter-source">Entry Point</label>
            <select id="filter-source" name="source" class="gc-filter-control">
                <option value="">All Sources</option>
                @foreach($sourceLabels as $key => $label)
                    <option value="{{ $key }}" {{ request('source') === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div class="gc-filter-group">
            <label for="filter-device">Device</label>
            <select id="filter-device" name="device_type" class="gc-filter-control">
                <option value="">All Devices</option>
                <option value="mobile" {{ request('device_type') === 'mobile' ? 'selected' : '' }}>Mobile</option>
                <option value="desktop" {{ request('device_type') === 'desktop' ? 'selected' : '' }}>Desktop</option>
                <option value="tablet" {{ request('device_type') === 'tablet' ? 'selected' : '' }}>Tablet</option>
            </select>
        </div>

        <div class="gc-filter-group">
            <label for="filter-from">From Date</label>
            <input id="filter-from" type="date" name="date_from" value="{{ request('date_from') }}" class="gc-filter-control">
        </div>

        <div class="gc-filter-group">
            <label for="filter-to">To Date</label>
            <input id="filter-to" type="date" name="date_to" value="{{ request('date_to') }}" class="gc-filter-control">
        </div>

        <div class="gc-filter-group is-search">
            <label for="filter-search">Search IP / URL / Browser</label>
            <input id="filter-search" type="text" name="search" value="{{ request('search') }}" placeholder="e.g. 127.0.0.1 or /pricing" class="gc-filter-control">
        </div>

        <div style="display: flex; gap: 8px; align-items: center;">
            <button type="submit" class="btn btn-primary btn-action" style="padding: 9px 16px; font-size: 13px; font-weight: 600; border-radius: 8px;">
                <i class="fa-solid fa-filter"></i> Apply Filters
            </button>
            @if(request()->hasAny(['source', 'device_type', 'date_from', 'date_to', 'search']) && (request('source') || request('device_type') || request('date_from') || request('date_to') || request('search')))
                <a href="{{ route('admin.guest-clicks.index') }}" class="btn btn-secondary" style="padding: 9px 14px; font-size: 13px; font-weight: 600; border-radius: 8px; background: rgba(255, 255, 255, 0.05); border: 1px solid var(--border-color); color: #cbd5e1; text-decoration: none;">
                    Reset
                </a>
            @endif
        </div>
    </form>

    <div style="overflow-x: auto; width: 100%;">
        <table class="custom-table" style="width: 100%; min-width: 680px;">
            <thead>
                <tr>
                    <th style="padding-left: 24px;">Time / Entry Point</th>
                    <th>Device / IP Address</th>
                    <th>Redirect Destination</th>
                    <th style="padding-right: 24px;">Referer</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $groupedClicks = $clicks->getCollection()->groupBy(function ($item) {
                        return $item->created_at ? $item->created_at->format('Y-m-d') : 'unknown';
                    });
                    $todayKey = \Carbon\Carbon::today()->format('Y-m-d');
                    $yesterdayKey = \Carbon\Carbon::yesterday()->format('Y-m-d');
                @endphp
                @forelse($groupedClicks as $dateKey => $dayClicks)
                    @php
                        $firstClick = $dayClicks->first();
                        $dateFormatted = ($firstClick && $firstClick->created_at)
                            ? $firstClick->created_at->format('l, M d, Y')
                            : 'Unknown Date';
                        $dayStat = isset($dateTotals) ? $dateTotals->get($dateKey) : null;
                        $dayTotal = $dayStat ? (int) $dayStat->total : $dayClicks->count();
                        $dayUniqueIps = $dayStat
                            ? (int) $dayStat->unique_ips
                            : $dayClicks->pluck('ip_address')->filter()->unique()->count();
                    @endphp
                    <tr class="gc-date-group-row" data-date-group="{{ $dateKey }}" role="button" tabindex="0" aria-expanded="false" onclick="toggleGuestDateGroup(this)">
                        <td colspan="4">
                            <div class="gc-date-group-header">
                                <span class="gc-date-group-title">
                                    <i class="fa-solid fa-chevron-right gc-date-chevron" aria-hidden="true"></i>
                                    <i class="fa-regular fa-calendar" style="color: #60a5fa;"></i>
                                    <span>{{ $dateFormatted }}</span>
                                    @if($dateKey === $todayKey)
                                        <span style="font-size: 10px; font-weight: 700; padding: 2px 7px; border-radius: 999px; background: rgba(16, 185, 129, 0.18); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.35);">Today</span>
                                    @elseif($dateKey === $yesterdayKey)
                                        <span style="font-size: 10px; font-weight: 700; padding: 2px 7px; border-radius: 999px; background: rgba(255, 255, 255, 0.08); color: #cbd5e1; border: 1px solid rgba(255, 255, 255, 0.14);">Yesterday</span>
                                    @endif
                                </span>
                                <span class="gc-date-group-meta">
                                    @if($dayClicks->count() < $dayTotal)
                                        <span>Showing {{ number_format($dayClicks->count()) }} of {{ number_format($dayTotal) }} click{{ $dayTotal === 1 ? '' : 's' }}</span>
                                    @else
                                        <span>{{ number_format($dayTotal) }} click{{ $dayTotal === 1 ? '' : 's' }}</span>
                                    @endif
                                    <span style="opacity: 0.5;">&middot;</span>
                                    <span>{{ number_format($dayUniqueIps) }} unique IP{{ $dayUniqueIps === 1 ? '' : 's' }}</span>
                                </span>
                            </div>
                        </td>
                    </tr>
                    @foreach($dayClicks as $click)
                        @php
                            $rowIcon = $click->device_type === 'mobile'
                                ? 'fa-mobile-screen'
                                : ($click->device_type === 'tablet' ? 'fa-tablet-screen-button' : 'fa-desktop');
                        @endphp
                        <tr class="gc-date-group-item is-collapsed" data-date-group="{{ $dateKey }}">
                            <td style="padding-left: 24px;">
                                <div style="color: #fff; font-weight: 600; font-size: 13px; white-space: nowrap;">
                                    {{ $click->created_at ? $click->created_at->format('h:i A') : 'N/A' }}
                                </div>
                                <div style="color: var(--text-secondary); font-size: 11px; margin-top: 2px;">
                                    {{ $click->created_at ? $click->created_at->diffForHumans() : '' }}
                                </div>
                                <div style="margin-top: 7px;">
                                    <span class="gc-source-pill">
                                        <i class="fa-solid fa-arrow-right-to-bracket" style="font-size: 10px;"></i>
                                        <span>{{ \App\GuestAccessClick::labelForSource($click->source) }}</span>
                                    </span>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <span class="gc-device-pill" title="{{ $click->user_agent ?? '' }}">
                                        <i class="fa-solid {{ $rowIcon }}"></i>
                                        <span>{{ ucfirst($click->device_type ?? 'desktop') }}</span>
                                    </span>
                                </div>
                                <div style="margin-top: 7px;">
                                    <code style="font-size: 12.5px; color: #e2e8f0; background: rgba(255, 255, 255, 0.05); padding: 3px 7px; border-radius: 5px; display: inline-block;">
                                        {{ $click->ip_address ?? 'Unknown' }}
                                    </code>
                                </div>
                            </td>
                            <td>
                                <div class="gc-url-cell" title="{{ $click->redirect_to ?? '/' }}">
                                    {{ $click->redirect_to ?: '/' }}
                                </div>
                            </td>
                            <td style="padding-right: 24px;">
                                <div class="gc-url-cell" title="{{ $click->referer_url ?? 'Direct / None' }}">
                                    {{ $click->referer_url ?: 'Direct / None' }}
                                </div>
                            </td>
                        </tr>
                    @endforeach
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: var(--text-secondary); padding: 48px 20px;">
                            <i class="fa-solid fa-user-secret" style="font-size: 26px; margin-bottom: 10px; opacity: 0.45; display: block;"></i>
                            No "Continue as Guest" clicks match your current filters yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($clicks->hasPages())
        <div class="pagination-wrapper">
            <div style="font-size: 13px; color: var(--text-secondary);">
                Page <strong style="color: #fff;">{{ $clicks->currentPage() }}</strong> of <strong style="color: #fff;">{{ $clicks->lastPage() }}</strong>
                &middot; {{ number_format($clicks->total()) }} total records
            </div>
            <div class="gc-page-links">
                <a href="{{ $clicks->previousPageUrl() ?: '#' }}" class="gc-page-btn {{ $clicks->onFirstPage() ? 'is-disabled' : '' }}">
                    <i class="fa-solid fa-chevron-left" style="font-size: 11px;"></i> Previous
                </a>
                <a href="{{ $clicks->nextPageUrl() ?: '#' }}" class="gc-page-btn {{ !$clicks->hasMorePages() ? 'is-disabled' : '' }}">
                    Next <i class="fa-solid fa-chevron-right" style="font-size: 11px;"></i>
                </a>
            </div>
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    function setGuestDateGroupState(headerRow, expand) {
        if (!headerRow) return;
        const key = headerRow.getAttribute('data-date-group');
        if (!key) return;
        headerRow.classList.toggle('is-expanded', expand);
        headerRow.setAttribute('aria-expanded', expand ? 'true' : 'false');
        document.querySelectorAll('.gc-date-group-item').forEach(function (row) {
            if (row.getAttribute('data-date-group') === key) {
                row.classList.toggle('is-collapsed', !expand);
            }
        });
    }

    function syncToggleAllDatesButton() {
        const btn = document.getElementById('gcToggleAllDatesBtn');
        if (!btn) return;
        const headers = Array.from(document.querySelectorAll('.gc-date-group-row'));
        const allExpanded = headers.length > 0 && headers.every(h => h.classList.contains('is-expanded'));
        const icon = btn.querySelector('i');
        const label = btn.querySelector('span');
        if (icon) {
            icon.className = allExpanded ? 'fa-solid fa-angles-up' : 'fa-solid fa-angles-down';
        }
        if (label) {
            label.textContent = allExpanded ? 'Collapse All' : 'Expand All';
        }
    }

    window.toggleGuestDateGroup = function (headerRow) {
        const isExpanded = headerRow.classList.contains('is-expanded');
        setGuestDateGroupState(headerRow, !isExpanded);
        syncToggleAllDatesButton();
    };

    document.addEventListener('keydown', function (e) {
        const headerRow = e.target.closest('.gc-date-group-row');
        if (!headerRow) return;
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            window.toggleGuestDateGroup(headerRow);
        }
    });

    const toggleAllBtn = document.getElementById('gcToggleAllDatesBtn');
    if (toggleAllBtn) {
        toggleAllBtn.addEventListener('click', function () {
            const headers = Array.from(document.querySelectorAll('.gc-date-group-row'));
            const anyCollapsed = headers.some(h => !h.classList.contains('is-expanded'));
            headers.forEach(function (h) {
                setGuestDateGroupState(h, anyCollapsed);
            });
            syncToggleAllDatesButton();
        });
    }
</script>
@endsection
