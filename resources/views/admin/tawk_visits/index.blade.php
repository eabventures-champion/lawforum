@extends('layouts.admin')

@section('title', 'Tawk.to Weekly Visits Analytics')

@section('styles')
<style>
    .tv-header-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .tv-filter-select {
        padding: 9px 12px;
        background: var(--bg-secondary);
        border: 1px solid var(--border-color);
        border-radius: 10px;
        color: var(--text-primary);
        font-size: 13px;
        font-weight: 600;
        outline: none;
        cursor: pointer;
    }

    .tv-filter-select:focus {
        border-color: #22d3ee;
    }

    .tv-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 15px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        border: 1px solid var(--border-color);
        background: rgba(255, 255, 255, 0.05);
        color: #e2e8f0;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .tv-btn:hover {
        background: rgba(255, 255, 255, 0.1);
        color: #fff;
    }

    .tv-btn-primary {
        border: none;
        background: linear-gradient(135deg, #06b6d4, #0891b2);
        color: #fff;
        box-shadow: 0 4px 14px rgba(6, 182, 212, 0.28);
    }

    .tv-btn-primary:hover {
        background: linear-gradient(135deg, #22d3ee, #06b6d4);
        color: #082f49;
    }

    .tv-btn-emerald {
        border: none;
        background: linear-gradient(135deg, #10b981, #059669);
        color: #fff;
        box-shadow: 0 4px 14px rgba(16, 185, 129, 0.25);
    }

    .tv-btn-emerald:hover {
        filter: brightness(1.08);
        color: #fff;
    }

    .tv-panel {
        background: var(--card-bg);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 22px 24px;
        margin-bottom: 24px;
    }

    .tv-panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 18px;
    }

    .tv-panel-title {
        font-size: 16px;
        font-weight: 700;
        color: #fff;
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 0;
    }

    .tv-panel-sub {
        font-size: 12.5px;
        color: var(--text-secondary);
        margin-top: 3px;
    }

    .tv-mode-switcher {
        display: inline-flex;
        align-items: center;
        background: rgba(15, 23, 42, 0.85);
        padding: 4px;
        border-radius: 11px;
        border: 1px solid rgba(255, 255, 255, 0.08);
        gap: 4px;
        flex-wrap: wrap;
    }

    .tv-mode-btn {
        padding: 7px 14px;
        border-radius: 8px;
        font-size: 12.5px;
        font-weight: 600;
        border: none;
        background: transparent;
        color: var(--text-secondary);
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .tv-mode-btn:hover {
        color: #fff;
    }

    .tv-mode-btn.active {
        background: linear-gradient(135deg, #06b6d4, #0891b2);
        color: #fff;
        box-shadow: 0 3px 10px rgba(6, 182, 212, 0.28);
    }

    .tv-ops-grid {
        display: grid;
        grid-template-columns: 1.25fr 1fr;
        gap: 22px;
        margin-bottom: 24px;
    }

    @media (max-width: 1120px) {
        .tv-ops-grid {
            grid-template-columns: 1fr;
        }
    }

    .tv-month-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
        margin-bottom: 14px;
    }

    .tv-month-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 11px;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 600;
        border: 1px solid rgba(255, 255, 255, 0.09);
        background: rgba(15, 23, 42, 0.65);
        color: #cbd5e1;
        cursor: pointer;
        transition: all 0.18s ease;
    }

    .tv-month-pill:hover {
        border-color: rgba(6, 182, 212, 0.45);
        color: #fff;
    }

    .tv-month-pill.active {
        background: rgba(6, 182, 212, 0.18);
        border-color: rgba(34, 211, 238, 0.6);
        color: #67e8f9;
    }

    .tv-pill-dot {
        font-size: 10px;
        font-weight: 700;
        padding: 1px 6px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.08);
        color: #94a3b8;
    }

    .tv-pill-dot.is-full {
        background: rgba(16, 185, 129, 0.22);
        color: #6ee7b7;
    }

    .tv-pill-dot.is-partial {
        background: rgba(245, 158, 11, 0.22);
        color: #fcd34d;
    }

    .tv-batch-row {
        display: grid;
        grid-template-columns: 170px 115px 1fr;
        gap: 10px;
        align-items: center;
        padding: 10px 12px;
        border-radius: 10px;
        background: rgba(15, 23, 42, 0.55);
        border: 1px solid rgba(255, 255, 255, 0.06);
        margin-bottom: 9px;
    }

    @media (max-width: 640px) {
        .tv-batch-row {
            grid-template-columns: 1fr;
        }
    }

    .tv-batch-row.is-saved {
        border-color: rgba(16, 185, 129, 0.25);
        background: rgba(16, 185, 129, 0.05);
    }

    .tv-input {
        width: 100%;
        padding: 8px 10px;
        background: var(--bg-secondary);
        border: 1px solid var(--border-color);
        border-radius: 8px;
        color: #fff;
        font-size: 13px;
        outline: none;
    }

    .tv-input:focus {
        border-color: #22d3ee;
    }

    .tv-progress-item {
        padding: 12px 14px;
        border-radius: 11px;
        background: rgba(15, 23, 42, 0.5);
        border: 1px solid rgba(255, 255, 255, 0.06);
        margin-bottom: 10px;
    }

    .tv-progress-track {
        width: 100%;
        height: 8px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.06);
        overflow: hidden;
        margin: 8px 0;
    }

    .tv-progress-bar {
        height: 100%;
        border-radius: 999px;
        background: linear-gradient(90deg, #06b6d4 0%, #3b82f6 100%);
    }

    .tv-month-group-row td {
        background: rgba(6, 182, 212, 0.08) !important;
        border-top: 1px solid rgba(6, 182, 212, 0.24);
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        padding: 11px 24px !important;
    }

    .tv-delta-up {
        color: #6ee7b7;
        background: rgba(16, 185, 129, 0.14);
        border: 1px solid rgba(16, 185, 129, 0.25);
    }

    .tv-delta-down {
        color: #fca5a5;
        background: rgba(239, 68, 68, 0.14);
        border: 1px solid rgba(239, 68, 68, 0.25);
    }

    .tv-delta-flat {
        color: #cbd5e1;
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .tv-delta-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 11.5px;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 999px;
        white-space: nowrap;
    }

    .tv-modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 1200;
        background: rgba(0, 0, 0, 0.65);
        backdrop-filter: blur(8px);
        align-items: center;
        justify-content: center;
        padding: 16px;
    }

    .tv-modal-card {
        background: #111827;
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 16px;
        width: 500px;
        max-width: 100%;
        padding: 24px;
        box-shadow: 0 24px 48px rgba(0, 0, 0, 0.5);
    }
</style>
@endsection

@section('content')
@php
    $summary = $analytics['summary'];
    $weeklySeries = $analytics['weekly_series'];
    $monthlySeries = $analytics['monthly_series'];
    $weekSlotComparison = $analytics['week_slot_comparison'];
    $batchGridByMonth = $analytics['batch_grid_by_month'];
    $availableYears = $analytics['available_years'];
@endphp

<div class="page-header">
    <div>
        <h1 class="page-title" style="display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-chart-line" style="color: #22d3ee;"></i>
            Tawk.to Weekly Visits Analytics
        </h1>
        <p class="page-subtitle">Record weekly Tawk.to visitor counts per month and track progress visually with trend &amp; rollup charts.</p>
    </div>

    <div class="tv-header-actions">
        <form method="GET" action="{{ route('admin.tawk-visits.index') }}" style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
            <select name="year" class="tv-filter-select" onchange="this.form.submit()" title="Filter by year">
                <option value="all" {{ $isAllYears ? 'selected' : '' }}>All Years</option>
                @foreach($availableYears as $yr)
                    <option value="{{ $yr }}" {{ (!$isAllYears && (int) $selectedYear === (int) $yr) ? 'selected' : '' }}>{{ $yr }}</option>
                @endforeach
            </select>
            <select name="month" class="tv-filter-select" onchange="this.form.submit()" title="Filter by month">
                <option value="">All Months</option>
                @foreach($monthNames as $mNum => $mLabel)
                    <option value="{{ $mNum }}" {{ ((int) $selectedMonth === (int) $mNum) ? 'selected' : '' }}>{{ $mLabel }}</option>
                @endforeach
            </select>
        </form>

        <button type="button" class="tv-btn" onclick="exportActiveChartPng()" title="Download active chart as PNG">
            <i class="fa-solid fa-image"></i>
            <span>Export PNG</span>
        </button>

        <a href="{{ route('admin.tawk-visits.export', ['year' => $isAllYears ? 'all' : $selectedYear, 'month' => $selectedMonth]) }}" class="tv-btn">
            <i class="fa-solid fa-file-csv"></i>
            <span>Export CSV</span>
        </a>

        <button type="button" class="tv-btn tv-btn-primary" onclick="openVisitModal()">
            <i class="fa-solid fa-plus"></i>
            <span>Add Custom Week</span>
        </button>
    </div>
</div>

@if($errors->any())
    <div style="background: rgba(239, 68, 68, 0.12); border: 1px solid rgba(239, 68, 68, 0.3); border-left: 4px solid #ef4444; border-radius: 12px; padding: 14px 18px; margin-bottom: 22px; color: #fecaca; font-size: 13px;">
        <strong>Please check your input:</strong>
        <ul style="margin: 6px 0 0 18px; padding: 0;">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if(!$hasTable)
    <div class="tv-panel" style="border-color: rgba(245, 158, 11, 0.35); background: rgba(245, 158, 11, 0.08); color: #fde68a;">
        <i class="fa-solid fa-triangle-exclamation"></i>
        The <code>tawk_weekly_visits</code> table has not been migrated yet. Run <code>php artisan migrate</code> to enable weekly visit reporting.
    </div>
@endif

<!-- KPI Stat Strip -->
<div class="grid-stats" style="grid-template-columns: repeat(auto-fit, minmax(195px, 1fr)); margin-bottom: 24px;">
    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-title">Total Visits</span>
            <div class="stat-icon" style="color: #22d3ee;"><i class="fa-solid fa-eye"></i></div>
        </div>
        <div class="stat-value">{{ number_format($summary['total_visits']) }}</div>
        <div style="font-size: 11.5px; color: var(--text-secondary);">Across {{ $summary['weeks_count'] }} logged week(s)</div>
    </div>

    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-title">Weekly Average</span>
            <div class="stat-icon" style="color: #38bdf8;"><i class="fa-solid fa-gauge-high"></i></div>
        </div>
        <div class="stat-value">{{ number_format($summary['weekly_avg'], 1) }}</div>
        <div style="font-size: 11.5px; color: var(--text-secondary);">Average visits per week</div>
    </div>

    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-title">Peak Week</span>
            <div class="stat-icon" style="color: #fbbf24;"><i class="fa-solid fa-crown"></i></div>
        </div>
        <div class="stat-value" style="color: #fbbf24;">
            {{ $summary['peak_week'] ? number_format($summary['peak_week']['visits']) : '—' }}
        </div>
        <div style="font-size: 11.5px; color: var(--text-secondary);">
            {{ $summary['peak_week'] ? $summary['peak_week']['label'] . ' (' . $summary['peak_week']['month_short'] . ')' : 'No data yet' }}
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-title">Latest Week</span>
            <div class="stat-icon" style="color: #10b981;"><i class="fa-solid fa-clock-rotate-left"></i></div>
        </div>
        <div class="stat-value" style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
            <span>{{ $summary['latest_week'] ? number_format($summary['latest_week']['visits']) : '—' }}</span>
            @if($summary['latest_wow_pct'] !== null)
                @php $latestUp = $summary['latest_wow_pct'] >= 0; @endphp
                <span class="tv-delta-pill {{ $latestUp ? 'tv-delta-up' : 'tv-delta-down' }}">
                    {{ $latestUp ? '+' : '' }}{{ $summary['latest_wow_pct'] }}%
                </span>
            @endif
        </div>
        <div style="font-size: 11.5px; color: var(--text-secondary);">
            {{ $summary['latest_week'] ? $summary['latest_week']['full_label'] : 'No data yet' }}
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-title">Months Tracked</span>
            <div class="stat-icon" style="color: #a78bfa;"><i class="fa-solid fa-calendar-days"></i></div>
        </div>
        <div class="stat-value">{{ $summary['months_tracked'] }}</div>
        <div style="font-size: 11.5px; color: {{ !empty($summary['missing_months']) ? '#fcd34d' : 'var(--text-secondary)' }};">
            @if(!empty($summary['missing_months']))
                Pending: {{ implode(', ', array_map(fn ($m) => substr($m, 0, 3), $summary['missing_months'])) }}
            @else
                {{ $summary['date_span_label'] }}
            @endif
        </div>
    </div>
</div>

<!-- Hero Interactive Chart Panel -->
<div class="tv-panel">
    <div class="tv-panel-header">
        <div>
            <h2 class="tv-panel-title" id="tv-chart-title">
                <i class="fa-solid fa-chart-area" style="color: #22d3ee;"></i>
                <span>Weekly Visits Progress &amp; 3-Week Moving Average</span>
            </h2>
            <div class="tv-panel-sub" id="tv-chart-subtitle">
                {{ $summary['date_span_label'] }} &middot; Peak week highlighted in amber gold &middot; Hover any bar for Week-over-Week delta and monthly share.
            </div>
        </div>

        <div class="tv-mode-switcher">
            <button type="button" class="tv-mode-btn active" data-mode="weekly" onclick="switchTawkChartMode('weekly')">Weekly Trend</button>
            <button type="button" class="tv-mode-btn" data-mode="monthly" onclick="switchTawkChartMode('monthly')">Monthly Rollup</button>
            <button type="button" class="tv-mode-btn" data-mode="compare" onclick="switchTawkChartMode('compare')">Month Compare (W1–W5)</button>
        </div>
    </div>

    @if(!empty($weeklySeries))
        <div style="position: relative; height: 340px; width: 100%;">
            <canvas id="tawkMainChart"></canvas>
        </div>
    @else
        <div style="text-align: center; padding: 60px 20px; color: var(--text-secondary); border: 1px dashed rgba(255,255,255,0.1); border-radius: 12px;">
            <i class="fa-solid fa-chart-column" style="font-size: 32px; opacity: 0.4; margin-bottom: 10px; display: block;"></i>
            No weekly visit records match the selected filters. Use the <strong>Monthly Batch Quick-Fill</strong> form below to add reports.
        </div>
    @endif
</div>

<!-- Operational Two-Column Grid -->
<div class="tv-ops-grid">
    <!-- Left Column: Monthly Batch Quick-Fill Grid -->
    <div class="tv-panel" id="batch-fill-panel" style="margin-bottom: 0;">
        <div class="tv-panel-header" style="margin-bottom: 14px;">
            <div>
                <h2 class="tv-panel-title">
                    <i class="fa-solid fa-bolt" style="color: #10b981;"></i>
                    Monthly Batch Quick-Fill ({{ $batchYear }})
                </h2>
                <div class="tv-panel-sub">Select a month to fill all Monday–Sunday weeks in one shot.</div>
            </div>

            <select id="batch-month-dropdown" class="tv-filter-select" onchange="selectBatchMonth(Number(this.value))" style="padding: 6px 10px; font-size: 12px;">
                @foreach($monthNames as $mNum => $mLabel)
                    <option value="{{ $mNum }}" {{ $batchMonth === $mNum ? 'selected' : '' }}>{{ $mLabel }} {{ $batchYear }}</option>
                @endforeach
            </select>
        </div>

        <!-- Quick highlight pills for Aug–Dec (plus completion badge) -->
        <div class="tv-month-pills" id="batch-month-pills">
            @foreach([8, 9, 10, 11, 12] as $pm)
                @php
                    $info = $batchGridByMonth[$pm] ?? ['logged_weeks' => 0, 'expected_weeks' => 4, 'month_short' => $monthShort[$pm]];
                    $isFull = $info['expected_weeks'] > 0 && $info['logged_weeks'] >= $info['expected_weeks'];
                    $isPartial = $info['logged_weeks'] > 0 && !$isFull;
                @endphp
                <button type="button" class="tv-month-pill {{ $batchMonth === $pm ? 'active' : '' }}" data-month="{{ $pm }}" onclick="selectBatchMonth({{ $pm }})">
                    <span>{{ $info['month_short'] }}</span>
                    <span class="tv-pill-dot {{ $isFull ? 'is-full' : ($isPartial ? 'is-partial' : '') }}">
                        {{ $info['logged_weeks'] }}/{{ $info['expected_weeks'] }}
                    </span>
                </button>
            @endforeach
        </div>

        <form action="{{ route('admin.tawk-visits.batch') }}" method="POST" id="batch-fill-form">
            @csrf
            <input type="hidden" name="report_year" value="{{ $batchYear }}">
            <input type="hidden" name="report_month" id="batch-report-month-input" value="{{ $batchMonth }}">

            <div id="batch-weeks-container"></div>

            <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-top: 14px; padding-top: 14px; border-top: 1px solid rgba(255,255,255,0.06);">
                <div style="font-size: 11.5px; color: var(--text-secondary);">
                    <i class="fa-solid fa-circle-info" style="color: #22d3ee;"></i>
                    Leave blank to skip a week. Enter <strong>0</strong> if a week genuinely had zero visits.
                </div>
                <button type="submit" class="tv-btn tv-btn-emerald" id="batch-save-btn">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span id="batch-save-btn-label">Save All Entered Weeks for {{ $monthNames[$batchMonth] ?? '' }}</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Right Column: Monthly Progress Breakdown -->
    <div class="tv-panel" style="margin-bottom: 0;">
        <div class="tv-panel-header" style="margin-bottom: 14px;">
            <div>
                <h2 class="tv-panel-title">
                    <i class="fa-solid fa-layer-group" style="color: #818cf8;"></i>
                    Monthly Progress Breakdown
                </h2>
                <div class="tv-panel-sub">Total visits, weekly average, and completion per month.</div>
            </div>
        </div>

        @forelse($monthlySeries as $mRow)
            <div class="tv-progress-item">
                <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px; flex-wrap: wrap;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <strong style="color: #fff; font-size: 13.5px;">{{ $mRow['month_name'] }} {{ $mRow['year'] }}</strong>
                        <span class="tv-pill-dot {{ $mRow['weeks_logged'] >= $mRow['expected_weeks'] ? 'is-full' : 'is-partial' }}">
                            {{ $mRow['weeks_logged'] }}/{{ $mRow['expected_weeks'] }} wks
                        </span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <strong style="color: #67e8f9; font-size: 14px;">{{ number_format($mRow['total_visits']) }}</strong>
                        @if($mRow['mom_total_pct'] !== null)
                            <span class="tv-delta-pill {{ $mRow['mom_total_pct'] >= 0 ? 'tv-delta-up' : 'tv-delta-down' }}" style="font-size: 10.5px; padding: 1px 7px;">
                                {{ $mRow['mom_total_pct'] >= 0 ? '+' : '' }}{{ $mRow['mom_total_pct'] }}%
                            </span>
                        @endif
                    </div>
                </div>

                <div class="tv-progress-track">
                    <div class="tv-progress-bar" style="width: {{ $mRow['bar_percent'] }}%;"></div>
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center; font-size: 11.5px; color: var(--text-secondary);">
                    <span>Avg: <strong style="color: #e2e8f0;">{{ number_format($mRow['avg_visits'], 1) }}</strong> / wk &middot; Peak: <strong style="color: #fbbf24;">{{ number_format($mRow['peak_week_visits']) }}</strong></span>
                    @if((int) $mRow['year'] === (int) $batchYear)
                        <button type="button" onclick="selectBatchMonth({{ $mRow['month'] }}); document.getElementById('batch-fill-panel').scrollIntoView({ behavior: 'smooth', block: 'center' });" style="background: transparent; border: none; color: #38bdf8; font-size: 11.5px; font-weight: 600; cursor: pointer;">
                            Fill / Edit &rarr;
                        </button>
                    @endif
                </div>
            </div>
        @empty
            <div style="text-align: center; padding: 36px 12px; color: var(--text-secondary); font-size: 13px;">
                No monthly summaries yet.
            </div>
        @endforelse

        @if(!empty($summary['missing_months']))
            <div style="margin-top: 12px; padding: 11px 14px; border-radius: 10px; background: rgba(245, 158, 11, 0.08); border: 1px dashed rgba(245, 158, 11, 0.35); font-size: 12px; color: #fde68a;">
                <i class="fa-solid fa-calendar-plus"></i>
                <strong>Missing months in span:</strong>
                @foreach($summary['missing_months'] as $idx => $missName)
                    @php $missNum = array_search($missName, $monthNames, true); @endphp
                    @if($missNum)
                        <button type="button" onclick="selectBatchMonth({{ $missNum }}); document.getElementById('batch-fill-panel').scrollIntoView({ behavior: 'smooth', block: 'center' });" style="background: rgba(245,158,11,0.18); border: 1px solid rgba(245,158,11,0.35); color: #fde68a; border-radius: 6px; padding: 2px 8px; font-size: 11px; font-weight: 600; cursor: pointer; margin-left: 4px;">
                            + {{ $missName }}
                        </button>
                    @endif
                @endforeach
            </div>
        @endif
    </div>
</div>

<!-- Month-by-Month Weekly Records Table -->
<div class="card-table" style="width: 100%; margin-bottom: 40px;">
    <div class="table-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; padding: 20px 24px;">
        <div>
            <h3 style="margin: 0; font-size: 16px; font-weight: 700; color: #fff; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-table-list" style="color: #22d3ee;"></i>
                Weekly Reports Log
            </h3>
            <p style="margin: 3px 0 0 0; font-size: 12.5px; color: var(--text-secondary);">Grouped by month with Week-over-Week changes and share of monthly total.</p>
        </div>
        <button type="button" class="tv-btn tv-btn-primary" onclick="openVisitModal()" style="padding: 8px 14px; font-size: 12.5px;">
            <i class="fa-solid fa-plus"></i>
            <span>Add Week</span>
        </button>
    </div>

    <div style="overflow-x: auto; width: 100%;">
        <table class="custom-table" style="width: 100%; min-width: 780px;">
            <thead>
                <tr>
                    <th style="padding-left: 24px;">Week Date Range</th>
                    <th>Visits</th>
                    <th>Week-over-Week</th>
                    <th>Share of Month</th>
                    <th>Notes</th>
                    <th style="text-align: right; padding-right: 24px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($monthlySeries as $mRow)
                    <tr class="tv-month-group-row">
                        <td colspan="6">
                            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <i class="fa-regular fa-calendar" style="color: #22d3ee;"></i>
                                    <strong style="color: #fff; font-size: 13.5px;">{{ $mRow['month_name'] }} {{ $mRow['year'] }}</strong>
                                    <span style="font-size: 11px; color: #67e8f9; background: rgba(6, 182, 212, 0.14); padding: 2px 8px; border-radius: 999px; font-weight: 600;">
                                        {{ $mRow['weeks_logged'] }}/{{ $mRow['expected_weeks'] }} weeks
                                    </span>
                                </div>
                                <div style="font-size: 12.5px; color: #cbd5e1;">
                                    Total: <strong style="color: #67e8f9;">{{ number_format($mRow['total_visits']) }}</strong>
                                    &nbsp;&middot;&nbsp;
                                    Weekly Avg: <strong style="color: #e2e8f0;">{{ number_format($mRow['avg_visits'], 1) }}</strong>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @foreach($mRow['weeks'] as $w)
                        <tr>
                            <td style="padding-left: 24px;">
                                <div style="font-weight: 600; color: #fff; font-size: 13.5px;">{{ $w['full_label'] }}</div>
                                <div style="font-size: 11.5px; color: var(--text-secondary); margin-top: 2px;">{{ $w['ordinal_range'] }}</div>
                            </td>
                            <td>
                                <div style="display: inline-flex; align-items: center; gap: 7px;">
                                    <span style="font-weight: 700; font-size: 14px; color: {{ $w['is_peak'] ? '#fbbf24' : '#e2e8f0' }};">
                                        {{ number_format($w['visits']) }}
                                    </span>
                                    @if($w['is_peak'])
                                        <span style="font-size: 10px; font-weight: 700; color: #fde68a; background: rgba(245, 158, 11, 0.18); border: 1px solid rgba(245, 158, 11, 0.35); padding: 1px 6px; border-radius: 6px;">
                                            <i class="fa-solid fa-crown" style="font-size: 9px;"></i> Peak
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                @if($w['wow_diff'] === null)
                                    <span class="tv-delta-pill tv-delta-flat">Baseline</span>
                                @elseif($w['wow_diff'] > 0)
                                    <span class="tv-delta-pill tv-delta-up">
                                        <i class="fa-solid fa-arrow-trend-up" style="font-size: 10px;"></i>
                                        +{{ number_format($w['wow_diff']) }}{{ $w['wow_pct'] !== null ? ' (+' . $w['wow_pct'] . '%)' : '' }}
                                    </span>
                                @elseif($w['wow_diff'] < 0)
                                    <span class="tv-delta-pill tv-delta-down">
                                        <i class="fa-solid fa-arrow-trend-down" style="font-size: 10px;"></i>
                                        {{ number_format($w['wow_diff']) }}{{ $w['wow_pct'] !== null ? ' (' . $w['wow_pct'] . '%)' : '' }}
                                    </span>
                                @else
                                    <span class="tv-delta-pill tv-delta-flat">0 (0%)</span>
                                @endif
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 8px; min-width: 130px;">
                                    <div style="flex: 1; height: 6px; border-radius: 999px; background: rgba(255,255,255,0.07); overflow: hidden;">
                                        <div style="width: {{ min(100, $w['month_share_pct']) }}%; height: 100%; background: linear-gradient(90deg, #06b6d4, #3b82f6);"></div>
                                    </div>
                                    <span style="font-size: 12px; color: #cbd5e1; min-width: 40px; text-align: right;">{{ $w['month_share_pct'] }}%</span>
                                </div>
                            </td>
                            <td>
                                <span style="font-size: 12.5px; color: {{ $w['notes'] ? '#cbd5e1' : 'var(--text-secondary)' }};">
                                    {{ $w['notes'] ?: '—' }}
                                </span>
                            </td>
                            <td style="text-align: right; padding-right: 24px; white-space: nowrap;">
                                <button type="button" class="tv-btn" style="padding: 5px 11px; font-size: 12px; margin-right: 6px;"
                                    onclick='openVisitModal(@json($w))'>
                                    <i class="fa-solid fa-pen-to-square"></i>
                                    <span>Edit</span>
                                </button>
                                <form action="{{ route('admin.tawk-visits.destroy', $w['id']) }}" method="POST" style="display: inline;" onsubmit="return confirm('Delete the weekly report for {{ addslashes($w['full_label']) }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="tv-btn" style="padding: 5px 10px; font-size: 12px; border-color: rgba(239,68,68,0.3); color: #fca5a5;">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 48px 20px; color: var(--text-secondary);">
                            <i class="fa-solid fa-chart-line" style="font-size: 28px; opacity: 0.4; margin-bottom: 10px; display: block;"></i>
                            No weekly visit reports found. Use the Monthly Batch Quick-Fill panel above to add records.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Add / Edit Custom Week Modal -->
<div class="tv-modal-overlay" id="visit-modal">
    <div class="tv-modal-card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; padding-bottom: 12px; border-bottom: 1px solid rgba(255,255,255,0.08);">
            <h3 id="visit-modal-title" style="margin: 0; font-size: 17px; font-weight: 700; color: #fff; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-calendar-plus" style="color: #22d3ee;"></i>
                <span>Add Custom Weekly Report</span>
            </h3>
            <button type="button" onclick="closeVisitModal()" style="background: transparent; border: none; color: var(--text-secondary); font-size: 22px; cursor: pointer; line-height: 1;">&times;</button>
        </div>

        <form id="visit-modal-form" method="POST" action="{{ route('admin.tawk-visits.store') }}">
            @csrf
            <input type="hidden" name="_method" id="visit-modal-method" value="POST">

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 12px;">
                <div>
                    <label style="display: block; font-size: 11.5px; font-weight: 700; color: var(--text-secondary); text-transform: uppercase; margin-bottom: 5px;">Week Start</label>
                    <input type="date" name="week_start" id="modal_week_start" class="tv-input" required>
                </div>
                <div>
                    <label style="display: block; font-size: 11.5px; font-weight: 700; color: var(--text-secondary); text-transform: uppercase; margin-bottom: 5px;">Week End</label>
                    <input type="date" name="week_end" id="modal_week_end" class="tv-input" required>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 12px;">
                <div>
                    <label style="display: block; font-size: 11.5px; font-weight: 700; color: var(--text-secondary); text-transform: uppercase; margin-bottom: 5px;">Assigned Month</label>
                    <select name="report_month" id="modal_report_month" class="tv-input">
                        @foreach($monthNames as $mNum => $mLabel)
                            <option value="{{ $mNum }}">{{ $mLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="display: block; font-size: 11.5px; font-weight: 700; color: var(--text-secondary); text-transform: uppercase; margin-bottom: 5px;">Assigned Year</label>
                    <input type="number" name="report_year" id="modal_report_year" class="tv-input" min="2020" max="2100" value="{{ $batchYear }}">
                </div>
            </div>

            <div style="margin-bottom: 12px;">
                <label style="display: block; font-size: 11.5px; font-weight: 700; color: var(--text-secondary); text-transform: uppercase; margin-bottom: 5px;">Total Visits (Tawk.to)</label>
                <input type="number" name="visits" id="modal_visits" class="tv-input" min="0" max="10000000" required placeholder="e.g. 248">
            </div>

            <div style="margin-bottom: 18px;">
                <label style="display: block; font-size: 11.5px; font-weight: 700; color: var(--text-secondary); text-transform: uppercase; margin-bottom: 5px;">Notes (Optional)</label>
                <input type="text" name="notes" id="modal_notes" class="tv-input" maxlength="255" placeholder="e.g. Researcher launch week, promo campaign...">
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" class="tv-btn" onclick="closeVisitModal()">Cancel</button>
                <button type="submit" class="tv-btn tv-btn-emerald" id="visit-modal-submit">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Save Weekly Report</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    const tvWeeklySeries = @json($weeklySeries);
    const tvMonthlySeries = @json($monthlySeries);
    const tvSlotComparison = @json($weekSlotComparison);
    const tvBatchGrid = @json($batchGridByMonth);
    const tvStoreUrl = @json(route('admin.tawk-visits.store'));
    const tvUpdateUrlTemplate = @json(route('admin.tawk-visits.update', ['visit' => '__ID__']));
    const tvInitialBatchMonth = {{ (int) $batchMonth }};

    let tvChartInstance = null;
    let tvActiveMode = 'weekly';

    const tvValueLabelPlugin = {
        id: 'tvValueLabels',
        afterDatasetsDraw(chart) {
            if (tvActiveMode === 'compare') return;
            const { ctx } = chart;
            const meta = chart.getDatasetMeta(0);
            if (!meta || !meta.data) return;
            ctx.save();
            ctx.font = '700 11px Inter, sans-serif';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'bottom';
            ctx.fillStyle = '#e2e8f0';
            meta.data.forEach((bar, idx) => {
                const val = chart.data.datasets[0].data[idx];
                if (val === null || val === undefined) return;
                ctx.fillText(Number(val).toLocaleString(), bar.x, bar.y - 6);
            });
            ctx.restore();
        }
    };

    function renderTawkMainChart(mode) {
        if (typeof Chart === 'undefined') return;
        const canvas = document.getElementById('tawkMainChart');
        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        tvActiveMode = mode;

        if (tvChartInstance) {
            tvChartInstance.destroy();
            tvChartInstance = null;
        }

        const titleEl = document.getElementById('tv-chart-title');
        const subEl = document.getElementById('tv-chart-subtitle');

        if (mode === 'weekly') {
            if (titleEl) titleEl.innerHTML = '<i class="fa-solid fa-chart-area" style="color: #22d3ee;"></i><span>Weekly Visits Progress &amp; 3-Week Moving Average</span>';
            if (subEl) subEl.textContent = 'Peak week highlighted in amber gold. Hover any bar for Week-over-Week delta, share of month, and notes.';

            const grad = ctx.createLinearGradient(0, 0, 0, 320);
            grad.addColorStop(0, 'rgba(34, 211, 238, 0.92)');
            grad.addColorStop(1, 'rgba(15, 118, 110, 0.62)');

            const peakGrad = ctx.createLinearGradient(0, 0, 0, 320);
            peakGrad.addColorStop(0, 'rgba(251, 191, 36, 0.96)');
            peakGrad.addColorStop(1, 'rgba(217, 119, 6, 0.72)');

            tvChartInstance = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: tvWeeklySeries.map(w => w.label),
                    datasets: [
                        {
                            type: 'bar',
                            label: 'Weekly Visits',
                            data: tvWeeklySeries.map(w => w.visits),
                            backgroundColor: tvWeeklySeries.map(w => w.is_peak ? peakGrad : grad),
                            borderRadius: 8,
                            maxBarThickness: 58,
                            order: 2,
                        },
                        {
                            type: 'line',
                            label: '3-Week Moving Avg',
                            data: tvWeeklySeries.map(w => w.moving_avg),
                            borderColor: '#38bdf8',
                            backgroundColor: '#38bdf8',
                            borderWidth: 2.5,
                            borderDash: [6, 4],
                            pointRadius: 4,
                            pointHoverRadius: 7,
                            tension: 0.32,
                            order: 1,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: { padding: { top: 24 } },
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: {
                            position: 'top',
                            align: 'end',
                            labels: { color: '#cbd5e1', usePointStyle: true, boxWidth: 12, font: { size: 12 } }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(15, 23, 42, 0.96)',
                            titleColor: '#fff',
                            bodyColor: '#cbd5e1',
                            borderColor: 'rgba(6, 182, 212, 0.45)',
                            borderWidth: 1,
                            padding: 13,
                            callbacks: {
                                title(items) {
                                    const w = tvWeeklySeries[items[0].dataIndex];
                                    return w ? `${w.full_label}${w.is_peak ? ' ★ Peak Week' : ''}` : '';
                                },
                                afterBody(items) {
                                    const w = tvWeeklySeries[items[0].dataIndex];
                                    if (!w) return [];
                                    const lines = [];
                                    if (w.wow_diff !== null) {
                                        const sign = w.wow_diff >= 0 ? '+' : '';
                                        const pct = w.wow_pct !== null ? ` (${sign}${w.wow_pct}%)` : '';
                                        lines.push(`WoW Change: ${sign}${w.wow_diff}${pct}`);
                                    } else {
                                        lines.push('WoW Change: Baseline week');
                                    }
                                    lines.push(`Share of ${w.month_name}: ${w.month_share_pct}%`);
                                    if (w.notes) lines.push(`Note: ${w.notes}`);
                                    return lines;
                                }
                            }
                        }
                    },
                    scales: {
                        x: { grid: { display: false }, ticks: { color: '#94a3b8', font: { size: 12 } } },
                        y: { beginAtZero: true, grid: { color: 'rgba(255,255,255,0.06)' }, ticks: { color: '#94a3b8', font: { size: 11.5 } } }
                    }
                },
                plugins: [tvValueLabelPlugin]
            });
            return;
        }

        if (mode === 'monthly') {
            if (titleEl) titleEl.innerHTML = '<i class="fa-solid fa-chart-column" style="color: #818cf8;"></i><span>Monthly Rollup — Total Visits &amp; Average per Week</span>';
            if (subEl) subEl.textContent = 'Compares both total monthly visits and normalized weekly average so 4-week, 5-week, and partial months compare fairly.';

            const grad = ctx.createLinearGradient(0, 0, 0, 320);
            grad.addColorStop(0, 'rgba(99, 102, 241, 0.92)');
            grad.addColorStop(1, 'rgba(37, 99, 235, 0.6)');

            tvChartInstance = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: tvMonthlySeries.map(m => m.label),
                    datasets: [
                        {
                            type: 'bar',
                            label: 'Monthly Total Visits',
                            data: tvMonthlySeries.map(m => m.total_visits),
                            backgroundColor: grad,
                            borderRadius: 9,
                            maxBarThickness: 72,
                            order: 2,
                        },
                        {
                            type: 'line',
                            label: 'Avg Visits / Week',
                            data: tvMonthlySeries.map(m => m.avg_visits),
                            borderColor: '#fbbf24',
                            backgroundColor: '#fbbf24',
                            borderWidth: 2.5,
                            pointRadius: 5.5,
                            pointHoverRadius: 8,
                            tension: 0.28,
                            order: 1,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: { padding: { top: 24 } },
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: {
                            position: 'top',
                            align: 'end',
                            labels: { color: '#cbd5e1', usePointStyle: true, boxWidth: 12, font: { size: 12 } }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(15, 23, 42, 0.96)',
                            titleColor: '#fff',
                            bodyColor: '#cbd5e1',
                            borderColor: 'rgba(99, 102, 241, 0.45)',
                            borderWidth: 1,
                            padding: 13,
                            callbacks: {
                                afterBody(items) {
                                    const m = tvMonthlySeries[items[0].dataIndex];
                                    if (!m) return [];
                                    const lines = [
                                        `Weeks logged: ${m.weeks_logged}/${m.expected_weeks}`,
                                        `Peak week: ${m.peak_week_visits.toLocaleString()}`,
                                    ];
                                    if (m.mom_total_pct !== null) {
                                        lines.push(`MoM Total: ${m.mom_total_pct >= 0 ? '+' : ''}${m.mom_total_pct}%`);
                                    }
                                    if (m.mom_avg_pct !== null) {
                                        lines.push(`MoM Weekly Avg: ${m.mom_avg_pct >= 0 ? '+' : ''}${m.mom_avg_pct}%`);
                                    }
                                    return lines;
                                }
                            }
                        }
                    },
                    scales: {
                        x: { grid: { display: false }, ticks: { color: '#94a3b8', font: { size: 12 } } },
                        y: { beginAtZero: true, grid: { color: 'rgba(255,255,255,0.06)' }, ticks: { color: '#94a3b8', font: { size: 11.5 } } }
                    }
                },
                plugins: [tvValueLabelPlugin]
            });
            return;
        }

        // Compare Mode: W1..W5 curves across each logged month
        if (titleEl) titleEl.innerHTML = '<i class="fa-solid fa-wave-square" style="color: #34d399;"></i><span>Month-by-Month Week Comparison (W1 – W5)</span>';
        if (subEl) subEl.textContent = 'Overlay each month\'s weekly curve (Monday Week 1 through Week 5) to spot repeating intra-month patterns.';

        const palette = ['#22d3ee', '#fbbf24', '#a78bfa', '#34d399', '#fb7185', '#60a5fa', '#f97316'];
        tvChartInstance = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4', 'Week 5'],
                datasets: tvSlotComparison.map((series, idx) => {
                    const color = palette[idx % palette.length];
                    return {
                        label: series.label,
                        data: series.data,
                        borderColor: color,
                        backgroundColor: color,
                        borderWidth: 2.5,
                        pointRadius: 5,
                        pointHoverRadius: 8,
                        spanGaps: true,
                        tension: 0.3,
                        fill: false,
                    };
                })
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: {
                        position: 'top',
                        align: 'end',
                        labels: { color: '#cbd5e1', usePointStyle: true, boxWidth: 12, font: { size: 12 } }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(15, 23, 42, 0.96)',
                        titleColor: '#fff',
                        bodyColor: '#cbd5e1',
                        borderColor: 'rgba(52, 211, 153, 0.4)',
                        borderWidth: 1,
                        padding: 13,
                    }
                },
                scales: {
                    x: { grid: { display: false }, ticks: { color: '#94a3b8', font: { size: 12 } } },
                    y: { beginAtZero: true, grid: { color: 'rgba(255,255,255,0.06)' }, ticks: { color: '#94a3b8', font: { size: 11.5 } } }
                }
            }
        });
    }

    function switchTawkChartMode(mode) {
        document.querySelectorAll('.tv-mode-btn').forEach(btn => {
            btn.classList.toggle('active', btn.dataset.mode === mode);
        });
        renderTawkMainChart(mode);
    }

    function exportActiveChartPng() {
        const canvas = document.getElementById('tawkMainChart');
        if (!canvas || !tvChartInstance) {
            alert('No chart is currently available to export.');
            return;
        }
        const link = document.createElement('a');
        link.download = `tawk-weekly-visits-${tvActiveMode}.png`;
        link.href = canvas.toDataURL('image/png', 1.0);
        link.click();
    }

    function escapeHtml(str) {
        return String(str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function selectBatchMonth(monthNum) {
        const info = tvBatchGrid[monthNum];
        if (!info) return;

        const dropdown = document.getElementById('batch-month-dropdown');
        if (dropdown) dropdown.value = String(monthNum);

        const hiddenMonth = document.getElementById('batch-report-month-input');
        if (hiddenMonth) hiddenMonth.value = String(monthNum);

        const btnLabel = document.getElementById('batch-save-btn-label');
        if (btnLabel) btnLabel.textContent = `Save All Entered Weeks for ${info.month_name}`;

        document.querySelectorAll('#batch-month-pills .tv-month-pill').forEach(pill => {
            pill.classList.toggle('active', Number(pill.dataset.month) === monthNum);
        });

        const container = document.getElementById('batch-weeks-container');
        if (!container) return;

        container.innerHTML = info.rows.map((row, idx) => {
            const val = row.visits !== null && row.visits !== undefined ? row.visits : '';
            const savedBadge = row.is_saved
                ? '<span style="font-size:10px;font-weight:700;color:#6ee7b7;background:rgba(16,185,129,0.18);padding:1px 6px;border-radius:6px;margin-left:6px;">Saved</span>'
                : '<span style="font-size:10px;font-weight:600;color:#94a3b8;background:rgba(255,255,255,0.06);padding:1px 6px;border-radius:6px;margin-left:6px;">Pending</span>';
            const customTag = row.is_custom
                ? '<span style="font-size:10px;color:#c4b5fd;margin-left:4px;">(Custom)</span>'
                : '';

            return `
                <div class="tv-batch-row ${row.is_saved ? 'is-saved' : ''}">
                    <div>
                        <div style="font-size:13px;font-weight:600;color:#fff;display:flex;align-items:center;flex-wrap:wrap;">
                            <span>${escapeHtml(row.short_range)}</span>${savedBadge}${customTag}
                        </div>
                        <div style="font-size:11px;color:var(--text-secondary);margin-top:2px;">${escapeHtml(row.ordinal_range)}</div>
                        <input type="hidden" name="entries[${idx}][week_start]" value="${escapeHtml(row.week_start)}">
                        <input type="hidden" name="entries[${idx}][week_end]" value="${escapeHtml(row.week_end)}">
                    </div>
                    <div>
                        <input type="number" name="entries[${idx}][visits]" value="${val}" min="0" max="10000000" placeholder="Visits" class="tv-input">
                    </div>
                    <div>
                        <input type="text" name="entries[${idx}][notes]" value="${escapeHtml(row.notes)}" maxlength="255" placeholder="Optional note..." class="tv-input">
                    </div>
                </div>
            `;
        }).join('');
    }

    function openVisitModal(existing = null) {
        const modal = document.getElementById('visit-modal');
        const form = document.getElementById('visit-modal-form');
        const methodInput = document.getElementById('visit-modal-method');
        const titleEl = document.getElementById('visit-modal-title');
        const startEl = document.getElementById('modal_week_start');
        const endEl = document.getElementById('modal_week_end');
        const monthEl = document.getElementById('modal_report_month');
        const yearEl = document.getElementById('modal_report_year');
        const visitsEl = document.getElementById('modal_visits');
        const notesEl = document.getElementById('modal_notes');

        if (existing) {
            form.action = tvUpdateUrlTemplate.replace('__ID__', existing.id);
            methodInput.value = 'PUT';
            titleEl.innerHTML = '<i class="fa-solid fa-pen-to-square" style="color: #22d3ee;"></i><span>Edit Weekly Report</span>';
            startEl.value = existing.week_start;
            endEl.value = existing.week_end;
            monthEl.value = String(existing.report_month);
            yearEl.value = String(existing.report_year);
            visitsEl.value = existing.visits;
            notesEl.value = existing.notes || '';
        } else {
            form.action = tvStoreUrl;
            methodInput.value = 'POST';
            titleEl.innerHTML = '<i class="fa-solid fa-calendar-plus" style="color: #22d3ee;"></i><span>Add Custom Weekly Report</span>';
            const today = new Date();
            const day = today.getDay();
            const diff = day === 0 ? -6 : 1 - day;
            const monday = new Date(today);
            monday.setDate(today.getDate() + diff);
            const sunday = new Date(monday);
            sunday.setDate(monday.getDate() + 6);
            startEl.value = monday.toISOString().slice(0, 10);
            endEl.value = sunday.toISOString().slice(0, 10);
            monthEl.value = String(monday.getMonth() + 1);
            yearEl.value = String(monday.getFullYear());
            visitsEl.value = '';
            notesEl.value = '';
        }

        modal.style.display = 'flex';
    }

    function closeVisitModal() {
        document.getElementById('visit-modal').style.display = 'none';
    }

    document.addEventListener('DOMContentLoaded', function () {
        selectBatchMonth(tvInitialBatchMonth);

        if (tvWeeklySeries.length > 0) {
            renderTawkMainChart('weekly');
        }

        const startEl = document.getElementById('modal_week_start');
        const endEl = document.getElementById('modal_week_end');
        const monthEl = document.getElementById('modal_report_month');
        const yearEl = document.getElementById('modal_report_year');
        if (startEl) {
            startEl.addEventListener('change', function () {
                if (!this.value) return;
                const d = new Date(this.value + 'T00:00:00');
                if (isNaN(d.getTime())) return;
                monthEl.value = String(d.getMonth() + 1);
                yearEl.value = String(d.getFullYear());
                d.setDate(d.getDate() + 6);
                const yyyy = d.getFullYear();
                const mm = String(d.getMonth() + 1).padStart(2, '0');
                const dd = String(d.getDate()).padStart(2, '0');
                endEl.value = `${yyyy}-${mm}-${dd}`;
            });
        }

        const modal = document.getElementById('visit-modal');
        if (modal) {
            modal.addEventListener('click', function (e) {
                if (e.target === modal) closeVisitModal();
            });
        }
    });
</script>
@endsection
