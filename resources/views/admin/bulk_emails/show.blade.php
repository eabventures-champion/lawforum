@extends('layouts.admin')

@section('title', 'Campaign Delivery Report')

@section('content')
@php
    $total = max(0, (int) $campaign->total_recipients);
    $sentPct = $total > 0 ? round(($campaign->sent_count / $total) * 100, 1) : 0;
    $rejPct = $total > 0 ? round(($campaign->rejected_count / $total) * 100, 1) : 0;
    $isSendable = (int) $campaign->pending_count > 0 || in_array($campaign->status, ['sending', 'paused', 'scheduled'], true);
    $dailyLimit = (int) ($dailyQuota['daily_limit'] ?? 100);
    $sentTodayGlobal = (int) ($dailyQuota['sent_today_global'] ?? 0);
    $remainingToday = $dailyQuota['remaining_today'];
    $limitReached = !empty($dailyQuota['limit_reached']);
    $quotaPct = $dailyLimit > 0 ? min(100, round(($sentTodayGlobal / $dailyLimit) * 100, 1)) : 0;
    $estDaysRemaining = ($dailyLimit > 0 && (int) $campaign->pending_count > 0)
        ? (int) ceil((int) $campaign->pending_count / $dailyLimit)
        : 0;
@endphp

<style>
    .be-kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 16px;
        margin-bottom: 22px;
    }
    .be-kpi-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 14px;
        padding: 18px 20px;
    }
    .be-kpi-label {
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: var(--text-secondary);
        margin-bottom: 6px;
    }
    .be-kpi-value {
        font-size: 26px;
        font-weight: 800;
        color: #fff;
        line-height: 1.1;
    }
    .be-kpi-sub {
        font-size: 12px;
        color: var(--text-secondary);
        margin-top: 5px;
    }
    .be-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 20px 24px;
        margin-bottom: 20px;
    }
    .be-progress-bar-lg {
        width: 100%;
        height: 14px;
        background: rgba(255, 255, 255, 0.08);
        border-radius: 999px;
        overflow: hidden;
        display: flex;
        margin: 14px 0 10px;
    }
    .be-bar-sent {
        background: linear-gradient(90deg, #10b981, #34d399);
        height: 100%;
        transition: width 0.35s ease;
    }
    .be-bar-rejected {
        background: linear-gradient(90deg, #dc2626, #f87171);
        height: 100%;
        transition: width 0.35s ease;
    }
    .be-activity-feed {
        background: rgba(11, 15, 23, 0.7);
        border: 1px solid var(--border-color);
        border-radius: 10px;
        padding: 10px 14px;
        max-height: 170px;
        overflow-y: auto;
        font-size: 12px;
        margin-top: 14px;
    }
    .be-activity-item {
        padding: 4px 0;
        border-bottom: 1px dashed rgba(255, 255, 255, 0.06);
        display: flex;
        justify-content: space-between;
        gap: 10px;
        align-items: center;
    }
    .be-activity-item:last-child { border-bottom: none; }
    .be-filter-tabs {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        align-items: center;
    }
    .be-tab {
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
        cursor: pointer;
    }
    .be-tab.active {
        color: #fff;
        background: rgba(59, 130, 246, 0.18);
        border-color: rgba(59, 130, 246, 0.45);
        font-weight: 600;
    }
    .be-tab-count {
        font-size: 11px;
        font-weight: 700;
        padding: 1px 7px;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.08);
    }
</style>

<div class="page-header" style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 16px;">
    <div>
        <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap; margin-bottom: 6px;">
            <h1 class="page-title" style="margin: 0;">{{ $campaign->subject }}</h1>
            <span id="beStatusBadge" class="badge" style="padding: 4px 12px; border-radius: 999px; font-size: 12px; font-weight: 700; {{ $campaign->status === 'scheduled' ? 'background: rgba(14,165,233,0.18); color: #38bdf8; border: 1px solid rgba(56,189,248,0.4);' : 'background: rgba(59,130,246,0.16); color: #93c5fd; border: 1px solid rgba(59,130,246,0.35);' }}">
                {{ $campaign->statusLabel() }}
            </span>
        </div>
        <p class="page-subtitle">
            {{ $campaign->audienceLabel() }} &bull; Created {{ $campaign->created_at->format('M d, Y H:i') }}
            @if($campaign->completed_at)
                &bull; Completed {{ $campaign->completed_at->format('M d, Y H:i') }}
            @endif
        </p>
    </div>

    <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
        <a href="{{ route('admin.bulk-emails.index') }}" class="btn btn-secondary btn-action" style="height: 38px; padding: 0 14px; border-radius: 8px; display: inline-flex; align-items: center; gap: 6px; text-decoration: none; background: rgba(255,255,255,0.05); border: 1px solid var(--border-color); color: #e2e8f0;">
            <i class="fa-solid fa-arrow-left"></i> Campaigns
        </a>
        <form action="{{ route('admin.bulk-emails.duplicate', $campaign->id) }}" method="POST" style="margin: 0;">
            @csrf
            <button type="submit" class="btn btn-secondary btn-action" style="height: 38px; padding: 0 14px; border-radius: 8px; background: rgba(255,255,255,0.05); border: 1px solid var(--border-color); color: #e2e8f0; cursor: pointer;">
                <i class="fa-regular fa-copy"></i> Duplicate
            </button>
        </form>
        <a href="{{ route('admin.bulk-emails.export', ['id' => $campaign->id, 'status' => 'all']) }}" class="btn btn-secondary btn-action" style="height: 38px; padding: 0 14px; border-radius: 8px; display: inline-flex; align-items: center; gap: 6px; text-decoration: none; background: rgba(16,185,129,0.1); border: 1px solid rgba(16,185,129,0.28); color: #34d399;">
            <i class="fa-solid fa-file-csv"></i> Export All CSV
        </a>
        <a href="{{ route('admin.bulk-emails.export', ['id' => $campaign->id, 'status' => 'rejected']) }}" class="btn btn-secondary btn-action" style="height: 38px; padding: 0 14px; border-radius: 8px; display: inline-flex; align-items: center; gap: 6px; text-decoration: none; background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.28); color: #fca5a5;">
            <i class="fa-solid fa-file-csv"></i> Export Rejected CSV
        </a>
    </div>
</div>

<!-- LIVE DELIVERY RUNNER -->
<div id="beLiveRunnerCard" class="be-card" style="{{ $isSendable ? '' : 'display:none;' }} border-color: rgba(59,130,246,0.35);">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
        <div>
            <h3 style="margin: 0; font-size: 16px; color: #fff; display: flex; align-items: center; gap: 8px;">
                <i id="beRunnerIcon" class="fa-solid {{ $limitReached || $campaign->status === 'scheduled' ? 'fa-clock' : 'fa-paper-plane' }}" style="color: {{ $limitReached || $campaign->status === 'scheduled' ? '#38bdf8' : '#60a5fa' }};"></i>
                <span id="beRunnerHeadline">
                    @if($limitReached || $campaign->status === 'scheduled')
                        Today's Daily Limit Reached ({{ $sentTodayGlobal }}/{{ $dailyLimit }}) — Queued for Next Day
                    @elseif($campaign->status === 'paused')
                        Campaign Paused
                    @else
                        Ready to Dispatch Emails
                    @endif
                </span>
            </h3>
            <div style="font-size: 12.5px; color: var(--text-secondary); margin-top: 3px;">
                Segments sending up to <strong>{{ $dailyLimit > 0 ? $dailyLimit . ' emails/day' : 'unlimited emails/day' }}</strong>. Any quota rejections are re-queued automatically for tomorrow.
            </div>
        </div>

        <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
            <select id="beBatchSizeSelect" class="form-control" style="height: 36px; border-radius: 8px; background: #0f172a; color: #e2e8f0; border: 1px solid var(--border-color); font-size: 12.5px; padding: 0 10px;">
                <option value="5">Gentle (5 / batch)</option>
                <option value="10" selected>Standard (10 / batch)</option>
                <option value="20">Fast (20 / batch)</option>
            </select>
            <button type="button" id="beStartBtn" class="btn btn-primary btn-action" style="height: 36px; padding: 0 16px; border-radius: 8px; font-weight: 600; cursor: pointer; {{ $limitReached ? 'display:none;' : '' }}">
                <i class="fa-solid fa-play"></i> {{ $campaign->status === 'paused' ? 'Resume Sending' : 'Start Sending' }}
            </button>
            <button type="button" id="bePauseBtn" class="btn btn-secondary btn-action" style="display: none; height: 36px; padding: 0 16px; border-radius: 8px; background: rgba(245,158,11,0.16); color: #fbbf24; border: 1px solid rgba(245,158,11,0.35); font-weight: 600; cursor: pointer;">
                <i class="fa-solid fa-pause"></i> Pause
            </button>
        </div>
    </div>

    <!-- Daily Quota Segmentation Bar & Settings -->
    <div style="margin-top: 14px; padding: 14px 16px; border-radius: 12px; background: rgba(15, 23, 42, 0.72); border: 1px solid rgba(56, 189, 248, 0.22); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px;">
        <div style="flex: 1; min-width: 240px;">
            <div style="display: flex; justify-content: space-between; align-items: center; font-size: 12px; margin-bottom: 6px; gap: 8px; flex-wrap: wrap;">
                <span style="color: #bae6fd; font-weight: 700;">
                    <i class="fa-solid fa-calendar-day" style="margin-right: 5px;"></i>
                    Today's Sending Quota: <span id="beDailySentToday">{{ number_format($sentTodayGlobal) }}</span> / <span id="beDailyLimitText">{{ $dailyLimit > 0 ? number_format($dailyLimit) : 'Unlimited' }}</span>
                </span>
                <span id="beDailyRemainingText" style="color: {{ $limitReached ? '#fbbf24' : '#34d399' }}; font-weight: 600;">
                    @if($dailyLimit <= 0)
                        Unlimited
                    @elseif($limitReached)
                        Limit reached · Resumes {{ $dailyQuota['next_window_label'] }}
                    @else
                        {{ number_format($remainingToday) }} remaining today
                    @endif
                </span>
            </div>
            @if($dailyLimit > 0)
                <div style="width: 100%; height: 8px; background: rgba(255,255,255,0.08); border-radius: 999px; overflow: hidden;">
                    <div id="beDailyQuotaBar" style="width: {{ $quotaPct }}%; height: 100%; background: {{ $limitReached ? 'linear-gradient(90deg, #f59e0b, #ef4444)' : 'linear-gradient(90deg, #0ea5e9, #10b981)' }}; transition: width 0.3s ease;"></div>
                </div>
            @endif
            @if($estDaysRemaining > 0)
                <div style="font-size: 11.5px; color: var(--text-secondary); margin-top: 6px;">
                    Estimated ~<strong>{{ $estDaysRemaining }} day(s)</strong> remaining at {{ $dailyLimit }}/day
                    @if($campaign->next_send_at && $limitReached)
                        &bull; Next batch scheduled: <strong style="color: #38bdf8;">{{ $campaign->next_send_at->format('M d, Y H:i') }}</strong>
                    @endif
                </div>
            @endif
        </div>

        <form action="{{ route('admin.bulk-emails.daily-limit', $campaign->id) }}" method="POST" style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap; margin: 0;">
            @csrf
            <label for="beShowDailyLimitInput" style="font-size: 11.5px; color: #94a3b8; font-weight: 600;">Daily Limit:</label>
            <input type="number" id="beShowDailyLimitInput" name="daily_limit" min="0" max="10000" value="{{ $dailyLimit }}" style="width: 82px; height: 32px; border-radius: 7px; border: 1px solid var(--border-color); background: #0b1120; color: #fff; padding: 0 8px; font-size: 12.5px; font-weight: 700;">
            <label style="display: inline-flex; align-items: center; gap: 5px; font-size: 12px; color: #cbd5e1; cursor: pointer; margin: 0;">
                <input type="checkbox" name="auto_continue_daily" value="1" {{ $campaign->auto_continue_daily !== false ? 'checked' : '' }} style="width: 14px; height: 14px;">
                Auto next day
            </label>
            <button type="submit" class="btn btn-secondary btn-action" style="height: 32px; padding: 0 12px; font-size: 12px; border-radius: 7px; background: rgba(56,189,248,0.14); color: #bae6fd; border: 1px solid rgba(56,189,248,0.35); cursor: pointer;">
                Save
            </button>
        </form>
    </div>

    <div class="be-progress-bar-lg">
        <div id="beBarSent" class="be-bar-sent" style="width: {{ $sentPct }}%;"></div>
        <div id="beBarRejected" class="be-bar-rejected" style="width: {{ $rejPct }}%;"></div>
    </div>
    <div style="display: flex; justify-content: space-between; font-size: 12.5px; color: var(--text-secondary); flex-wrap: wrap; gap: 8px;">
        <span><strong id="beProgressPct" style="color: #fff;">{{ number_format($campaign->progressPercent(), 1) }}%</strong> processed (<span id="beProcessedCount">{{ number_format($campaign->processedCount()) }}</span> / <span id="beTotalBarCount">{{ number_format($campaign->total_recipients) }}</span>)</span>
        <span><span style="color: #34d399;">Green: Delivered</span> &bull; <span style="color: #f87171;">Red: Rejected</span></span>
    </div>

    <div id="beActivityFeed" class="be-activity-feed" style="display: none;"></div>
</div>

<!-- 4 DELIVERY SUMMARY CARDS -->
<div class="be-kpi-grid">
    <div class="be-kpi-card">
        <div class="be-kpi-label">Total Recipients</div>
        <div class="be-kpi-value" id="beKpiTotal">{{ number_format($campaign->total_recipients) }}</div>
        <div class="be-kpi-sub">Snapshot from target audience</div>
    </div>
    <div class="be-kpi-card" style="border-color: rgba(16,185,129,0.25);">
        <div class="be-kpi-label" style="color: #34d399;">Successfully Delivered</div>
        <div class="be-kpi-value" id="beKpiSent" style="color: #34d399;">{{ number_format($campaign->sent_count) }}</div>
        <div class="be-kpi-sub"><span id="beKpiRate">{{ number_format($campaign->deliveryRate(), 1) }}%</span> delivery rate</div>
    </div>
    <div class="be-kpi-card" style="border-color: rgba(239,68,68,0.25);">
        <div class="be-kpi-label" style="color: #f87171;">Rejected / Failed</div>
        <div class="be-kpi-value" id="beKpiRejected" style="color: #f87171;">{{ number_format($campaign->rejected_count) }}</div>
        <div class="be-kpi-sub">Invalid, dummy, DNS or SMTP errors</div>
    </div>
    <div class="be-kpi-card" style="border-color: rgba(245,158,11,0.25);">
        <div class="be-kpi-label" style="color: #fbbf24;">Pending</div>
        <div class="be-kpi-value" id="beKpiPending" style="color: #fbbf24;">{{ number_format($campaign->pending_count) }}</div>
        <div class="be-kpi-sub">Remaining in queue</div>
    </div>
</div>

<div style="background: rgba(59,130,246,0.07); border: 1px solid rgba(59,130,246,0.2); border-radius: 10px; padding: 11px 16px; margin-bottom: 20px; font-size: 12.5px; color: #cbd5e1; display: flex; align-items: center; gap: 10px;">
    <i class="fa-solid fa-circle-info" style="color: #60a5fa; font-size: 15px;"></i>
    <span>
        <strong>Delivered</strong> means the message passed validation and was accepted by your configured mail server (SMTP).
        <strong>Rejected</strong> captures missing/malformed emails, dummy domains, missing domain MX records, and SMTP/transport rejections.
    </span>
</div>

<!-- REJECTION BREAKDOWN CARD -->
<div id="beRejectionCard" class="be-card" style="{{ $campaign->rejected_count > 0 ? '' : 'display:none;' }} border-color: rgba(239,68,68,0.28);">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 14px;">
        <h3 style="margin: 0; font-size: 16px; color: #fff; display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-triangle-exclamation" style="color: #f87171;"></i> Rejection Breakdown
        </h3>
        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
            @if($smtpRetryableCount > 0)
                <form action="{{ route('admin.bulk-emails.retry-rejected', $campaign->id) }}" method="POST" style="margin: 0;">
                    @csrf
                    <input type="hidden" name="scope" value="smtp_only">
                    <button type="submit" class="btn btn-secondary btn-action" style="padding: 6px 12px; font-size: 12px; border-radius: 8px; background: rgba(245,158,11,0.14); color: #fbbf24; border: 1px solid rgba(245,158,11,0.35); cursor: pointer;">
                        <i class="fa-solid fa-rotate-right"></i> Queue SMTP Rejected for Next Submission ({{ $smtpRetryableCount }})
                    </button>
                </form>
            @endif
            <form action="{{ route('admin.bulk-emails.retry-rejected', $campaign->id) }}" method="POST" onsubmit="return confirm('Re-queue all rejected recipients (including invalid/dummy emails) for another attempt?')" style="margin: 0;">
                @csrf
                <input type="hidden" name="scope" value="all">
                <button type="submit" class="btn btn-secondary btn-action" style="padding: 6px 12px; font-size: 12px; border-radius: 8px; background: rgba(239,68,68,0.14); color: #fca5a5; border: 1px solid rgba(239,68,68,0.35); cursor: pointer;">
                    <i class="fa-solid fa-arrows-rotate"></i> Retry All Rejected
                </button>
            </form>
        </div>
    </div>

    <div id="beRejectionBreakdownList" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 10px;">
        @foreach($rejectionBreakdown as $item)
            <div style="background: rgba(239,68,68,0.07); border: 1px solid rgba(239,68,68,0.2); border-radius: 10px; padding: 12px 14px; display: flex; justify-content: space-between; align-items: center;">
                <span style="font-size: 13px; color: #f1f5f9; font-weight: 500;">{{ $item['label'] }}</span>
                <span style="font-size: 14px; font-weight: 800; color: #f87171;">{{ number_format($item['total']) }}</span>
            </div>
        @endforeach
    </div>
</div>

<!-- DAILY BATCH DELIVERY REPORT (PER DAILY LIMIT) -->
<div id="beDailyReportCard" class="be-card" style="{{ count($dailyReport) > 0 ? '' : 'display:none;' }} border-color: rgba(16,185,129,0.28);">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 14px;">
        <div>
            <h3 style="margin: 0; font-size: 16px; color: #fff; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-calendar-check" style="color: #34d399;"></i>
                <span>Daily Delivery Report (Per {{ $dailyLimit > 0 ? $dailyLimit . '-Email' : '' }} Batch Limit)</span>
            </h3>
            <div style="font-size: 12px; color: var(--text-secondary); margin-top: 3px;">
                Track the exact recipients who successfully received their emails on each day.
            </div>
        </div>
    </div>

    <div style="overflow-x: auto;">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Batch Day</th>
                    <th>Date</th>
                    <th>Delivered</th>
                    <th>Time Window</th>
                    <th style="text-align: right;">Report Actions</th>
                </tr>
            </thead>
            <tbody id="beDailyReportBody">
                @foreach($dailyReport as $day)
                    <tr>
                        <td>
                            <span class="badge" style="background: rgba(16,185,129,0.14); color: #34d399; border: 1px solid rgba(16,185,129,0.3); padding: 3px 9px; border-radius: 6px; font-weight: 700; font-size: 11.5px;">
                                Day {{ $day['day_number'] }}
                            </span>
                        </td>
                        <td style="font-weight: 600; color: #f8fafc;">{{ $day['date_label'] }}</td>
                        <td>
                            <strong style="color: #34d399;">{{ number_format($day['sent_count']) }}</strong>
                            @if($day['daily_limit'] > 0)
                                <span style="color: var(--text-secondary); font-size: 12px;"> / {{ number_format($day['daily_limit']) }}</span>
                            @endif
                        </td>
                        <td style="font-size: 12.5px; color: #cbd5e1;">
                            {{ $day['first_sent_at'] }} &ndash; {{ $day['last_sent_at'] }}
                        </td>
                        <td style="text-align: right; white-space: nowrap;">
                            <div style="display: inline-flex; gap: 6px;">
                                <a href="{{ route('admin.bulk-emails.show', ['id' => $campaign->id, 'sent_date' => $day['date']]) }}" class="btn btn-secondary btn-action" style="height: 30px; padding: 0 11px; font-size: 12px; border-radius: 7px; display: inline-flex; align-items: center; gap: 5px;">
                                    <i class="fa-solid fa-eye"></i> View Recipients
                                </a>
                                <a href="{{ route('admin.bulk-emails.export', ['id' => $campaign->id, 'sent_date' => $day['date']]) }}" class="btn btn-secondary btn-action" style="height: 30px; padding: 0 11px; font-size: 12px; border-radius: 7px; background: rgba(16,185,129,0.12); color: #34d399; border: 1px solid rgba(16,185,129,0.3); display: inline-flex; align-items: center; gap: 5px;">
                                    <i class="fa-solid fa-file-csv"></i> Export CSV
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- RECIPIENTS DELIVERY REPORT TABLE -->
<div class="card-table" style="margin-bottom: 20px;">
    <div class="table-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; padding: 18px 24px;">
        <div class="be-filter-tabs">
            @if(!empty($sentDate))
                <span class="badge" style="background: rgba(16,185,129,0.16); color: #34d399; border: 1px solid rgba(16,185,129,0.35); padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; display: inline-flex; align-items: center; gap: 7px;">
                    <i class="fa-solid fa-calendar-day"></i> Delivered on {{ \Carbon\Carbon::parse($sentDate)->format('M d, Y') }}
                    <a href="{{ route('admin.bulk-emails.show', $campaign->id) }}" style="color: #fff; text-decoration: none; margin-left: 4px;" title="Clear date filter">&times;</a>
                </span>
            @endif
            <a href="{{ route('admin.bulk-emails.show', ['id' => $campaign->id, 'status' => 'all', 'search' => $search]) }}" data-status="all" class="be-tab {{ empty($sentDate) && $statusFilter === 'all' ? 'active' : '' }}">
                <span>All</span><span class="be-tab-count" id="tabCntAll">{{ $campaign->total_recipients }}</span>
            </a>
            <a href="{{ route('admin.bulk-emails.show', ['id' => $campaign->id, 'status' => 'sent', 'search' => $search]) }}" data-status="sent" class="be-tab {{ empty($sentDate) && $statusFilter === 'sent' ? 'active' : '' }}">
                <span style="color: #34d399;">Delivered</span><span class="be-tab-count" id="tabCntSent">{{ $campaign->sent_count }}</span>
            </a>
            <a href="{{ route('admin.bulk-emails.show', ['id' => $campaign->id, 'status' => 'rejected', 'search' => $search]) }}" data-status="rejected" class="be-tab {{ empty($sentDate) && $statusFilter === 'rejected' ? 'active' : '' }}">
                <span style="color: #f87171;">Rejected</span><span class="be-tab-count" id="tabCntRejected">{{ $campaign->rejected_count }}</span>
            </a>
            <a href="{{ route('admin.bulk-emails.show', ['id' => $campaign->id, 'status' => 'pending', 'search' => $search]) }}" data-status="pending" class="be-tab {{ empty($sentDate) && $statusFilter === 'pending' ? 'active' : '' }}">
                <span style="color: #fbbf24;">Pending</span><span class="be-tab-count" id="tabCntPending">{{ $campaign->pending_count }}</span>
            </a>
        </div>

        <form id="beRecipientSearchForm" style="display: flex; gap: 8px; align-items: center;">
            <input type="text" id="beRecipientSearchInput" class="form-control" value="{{ $search }}" placeholder="Search recipient or error..." style="height: 36px; width: 240px; border-radius: 8px; font-size: 13px;">
        </form>
    </div>

    <div id="beRecipientsWrapper">
        @include('admin.bulk_emails._recipients_table')
    </div>
</div>

<!-- COLLAPSIBLE EMAIL CONTENT PREVIEW -->
<details class="be-card">
    <summary style="cursor: pointer; font-weight: 700; font-size: 14px; color: #f1f5f9; list-style: none; display: flex; justify-content: space-between; align-items: center;">
        <span><i class="fa-regular fa-envelope-open" style="color: #60a5fa; margin-right: 8px;"></i> View Dispatched Email Content</span>
        <span style="font-size: 12px; color: var(--text-secondary);">Click to expand</span>
    </summary>
    <div style="margin-top: 16px; background: #e2e8f0; border-radius: 12px; padding: 10px;">
        <iframe sandbox="" srcdoc="{{ $renderedPreview['html'] }}" style="width: 100%; height: 520px; border: none; border-radius: 8px; background: #f1f5f9;"></iframe>
    </div>
</details>
@endsection

@section('scripts')
<script>
(function () {
    const csrf = @json(csrf_token());
    const showUrl = @json(route('admin.bulk-emails.show', $campaign->id));
    const processUrl = @json(route('admin.bulk-emails.process-batch', $campaign->id));
    const pauseUrl = @json(route('admin.bulk-emails.pause', $campaign->id));
    const autostart = @json(request()->boolean('autostart'));

    let isRunning = false;
    let stopRequested = false;
    let currentStatusFilter = @json($statusFilter);
    let currentSentDate = @json($sentDate ?? '');

    const startBtn = document.getElementById('beStartBtn');
    const pauseBtn = document.getElementById('bePauseBtn');
    const batchSelect = document.getElementById('beBatchSizeSelect');
    const runnerCard = document.getElementById('beLiveRunnerCard');
    const runnerHeadline = document.getElementById('beRunnerHeadline');
    const runnerIcon = document.getElementById('beRunnerIcon');
    const activityFeed = document.getElementById('beActivityFeed');
    const recipientsWrapper = document.getElementById('beRecipientsWrapper');
    const searchInput = document.getElementById('beRecipientSearchInput');

    function updateCounters(d) {
        document.getElementById('beStatusBadge').textContent = d.status_label || ((d.status || '').charAt(0).toUpperCase() + (d.status || '').slice(1));
        document.getElementById('beKpiTotal').textContent = Number(d.total_recipients || 0).toLocaleString();
        document.getElementById('beKpiSent').textContent = Number(d.sent_count || 0).toLocaleString();
        document.getElementById('beKpiRejected').textContent = Number(d.rejected_count || 0).toLocaleString();
        document.getElementById('beKpiPending').textContent = Number(d.pending_count || 0).toLocaleString();
        document.getElementById('beKpiRate').textContent = Number(d.delivery_rate || 0).toFixed(1) + '%';

        document.getElementById('tabCntAll').textContent = d.total_recipients || 0;
        document.getElementById('tabCntSent').textContent = d.sent_count || 0;
        document.getElementById('tabCntRejected').textContent = d.rejected_count || 0;
        document.getElementById('tabCntPending').textContent = d.pending_count || 0;

        if (d.daily_quota) {
            const dq = d.daily_quota;
            const sentTodayEl = document.getElementById('beDailySentToday');
            const remEl = document.getElementById('beDailyRemainingText');
            const barEl = document.getElementById('beDailyQuotaBar');
            if (sentTodayEl) sentTodayEl.textContent = Number(dq.sent_today_global || 0).toLocaleString();
            if (remEl) {
                if (dq.daily_limit <= 0) {
                    remEl.textContent = 'Unlimited';
                } else if (dq.limit_reached) {
                    remEl.style.color = '#fbbf24';
                    remEl.textContent = 'Limit reached · Resumes ' + (dq.next_window_label || 'tomorrow');
                } else {
                    remEl.style.color = '#34d399';
                    remEl.textContent = Number(dq.remaining_today || 0).toLocaleString() + ' remaining today';
                }
            }
            if (barEl && dq.daily_limit > 0) {
                const pct = Math.min(100, ((dq.sent_today_global || 0) / dq.daily_limit) * 100);
                barEl.style.width = pct.toFixed(1) + '%';
            }
        }

        if (d.daily_report && d.daily_report.length > 0) {
            const reportCard = document.getElementById('beDailyReportCard');
            const reportBody = document.getElementById('beDailyReportBody');
            if (reportCard && reportBody) {
                reportCard.style.display = 'block';
                reportBody.innerHTML = d.daily_report.map(day => `
                    <tr>
                        <td><span class="badge" style="background: rgba(16,185,129,0.14); color: #34d399; border: 1px solid rgba(16,185,129,0.3); padding: 3px 9px; border-radius: 6px; font-weight: 700; font-size: 11.5px;">Day ${day.day_number}</span></td>
                        <td style="font-weight: 600; color: #f8fafc;">${escapeHtml(day.date_label)}</td>
                        <td><strong style="color: #34d399;">${Number(day.sent_count).toLocaleString()}</strong>${day.daily_limit > 0 ? `<span style="color: var(--text-secondary); font-size: 12px;"> / ${Number(day.daily_limit).toLocaleString()}</span>` : ''}</td>
                        <td style="font-size: 12.5px; color: #cbd5e1;">${escapeHtml(day.first_sent_at)} &ndash; ${escapeHtml(day.last_sent_at)}</td>
                        <td style="text-align: right; white-space: nowrap;">
                            <div style="display: inline-flex; gap: 6px;">
                                <a href="${showUrl}?sent_date=${encodeURIComponent(day.date)}" class="btn btn-secondary btn-action" style="height: 30px; padding: 0 11px; font-size: 12px; border-radius: 7px; display: inline-flex; align-items: center; gap: 5px;"><i class="fa-solid fa-eye"></i> View Recipients</a>
                                <a href="${showUrl}/export?sent_date=${encodeURIComponent(day.date)}" class="btn btn-secondary btn-action" style="height: 30px; padding: 0 11px; font-size: 12px; border-radius: 7px; background: rgba(16,185,129,0.12); color: #34d399; border: 1px solid rgba(16,185,129,0.3); display: inline-flex; align-items: center; gap: 5px;"><i class="fa-solid fa-file-csv"></i> Export CSV</a>
                            </div>
                        </td>
                    </tr>
                `).join('');
            }
        }

        const total = Math.max(1, Number(d.total_recipients || 0));
        const sentPct = ((d.sent_count || 0) / total) * 100;
        const rejPct = ((d.rejected_count || 0) / total) * 100;
        document.getElementById('beBarSent').style.width = sentPct.toFixed(1) + '%';
        document.getElementById('beBarRejected').style.width = rejPct.toFixed(1) + '%';
        document.getElementById('beProgressPct').textContent = Number(d.progress_percent || 0).toFixed(1) + '%';
        document.getElementById('beProcessedCount').textContent = Number(d.processed_count || 0).toLocaleString();
        document.getElementById('beTotalBarCount').textContent = Number(d.total_recipients || 0).toLocaleString();

        if (d.rejected_count > 0 && d.rejection_breakdown) {
            const rejCard = document.getElementById('beRejectionCard');
            const list = document.getElementById('beRejectionBreakdownList');
            rejCard.style.display = 'block';
            list.innerHTML = d.rejection_breakdown.map(item => `
                <div style="background: rgba(239,68,68,0.07); border: 1px solid rgba(239,68,68,0.2); border-radius: 10px; padding: 12px 14px; display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-size: 13px; color: #f1f5f9; font-weight: 500;">${escapeHtml(item.label)}</span>
                    <span style="font-size: 14px; font-weight: 800; color: #f87171;">${Number(item.total).toLocaleString()}</span>
                </div>
            `).join('');
        }
    }

    function appendActivity(items) {
        if (!items || !items.length) return;
        activityFeed.style.display = 'block';
        items.forEach(item => {
            const row = document.createElement('div');
            row.className = 'be-activity-item';
            const badge = item.status === 'sent'
                ? '<span style="color:#34d399;font-weight:700;">Delivered</span>'
                : `<span style="color:#f87171;font-weight:700;">Rejected (${escapeHtml(item.category_label || item.category)})</span>`;
            row.innerHTML = `<span style="color:#e2e8f0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">${escapeHtml(item.email)}</span><span>${badge}</span>`;
            activityFeed.prepend(row);
        });
        while (activityFeed.children.length > 30) {
            activityFeed.removeChild(activityFeed.lastChild);
        }
    }

    function refreshRecipientsTable(url = null) {
        if (!url) {
            const params = new URLSearchParams();
            params.set('status', currentStatusFilter);
            if (currentSentDate) params.set('sent_date', currentSentDate);
            if (searchInput.value.trim()) params.set('search', searchInput.value.trim());
            url = `${showUrl}?${params.toString()}`;
        }
        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } })
            .then(r => r.json())
            .then(data => {
                if (data.html) recipientsWrapper.innerHTML = data.html;
            })
            .catch(() => {});
    }

    async function runBatchLoop(resumeFirst = false) {
        if (isRunning) return;
        isRunning = true;
        stopRequested = false;

        startBtn.style.display = 'none';
        pauseBtn.style.display = 'inline-flex';
        runnerIcon.className = 'fa-solid fa-spinner fa-spin';
        runnerHeadline.textContent = 'Sending Emails in Live Batches...';

        let isFirst = resumeFirst;
        while (!stopRequested) {
            try {
                const res = await fetch(processUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        batch_size: parseInt(batchSelect.value, 10) || 10,
                        resume: isFirst ? 1 : 0
                    }),
                    credentials: 'same-origin'
                });
                isFirst = false;

                if (!res.ok) throw new Error('Batch request failed');
                const data = await res.json();
                updateCounters(data);
                appendActivity(data.recent_items);
                refreshRecipientsTable();

                if (data.done || data.status === 'completed' || data.daily_limit_reached || data.status === 'scheduled' || data.status === 'paused' || data.batch_processed === 0) {
                    if (data.done || data.status === 'completed') {
                        runnerIcon.className = 'fa-solid fa-circle-check';
                        runnerIcon.style.color = '#34d399';
                        runnerHeadline.textContent = 'Campaign Completed!';
                        pauseBtn.style.display = 'none';
                        startBtn.style.display = 'none';
                    } else if (data.daily_limit_reached || data.status === 'scheduled') {
                        runnerIcon.className = 'fa-solid fa-clock';
                        runnerIcon.style.color = '#38bdf8';
                        const dq = data.daily_quota || {};
                        const limLabel = dq.daily_limit > 0 ? `${dq.sent_today_global}/${dq.daily_limit}` : 'quota';
                        runnerHeadline.textContent = `Today's Limit Reached (${limLabel}) — Remaining Emails Queued for Tomorrow`;
                        pauseBtn.style.display = 'none';
                        startBtn.style.display = 'none';
                    } else if (data.status === 'paused') {
                        runnerIcon.className = 'fa-solid fa-pause';
                        runnerHeadline.textContent = 'Campaign Paused';
                        pauseBtn.style.display = 'none';
                        startBtn.style.display = 'inline-flex';
                        startBtn.innerHTML = '<i class="fa-solid fa-play"></i> Resume Sending';
                    }
                    break;
                }
            } catch (err) {
                runnerIcon.className = 'fa-solid fa-triangle-exclamation';
                runnerIcon.style.color = '#f87171';
                runnerHeadline.textContent = 'Network interruption — click Resume to continue';
                pauseBtn.style.display = 'none';
                startBtn.style.display = 'inline-flex';
                startBtn.innerHTML = '<i class="fa-solid fa-play"></i> Resume Sending';
                break;
            }
        }

        isRunning = false;
    }

    if (startBtn) {
        startBtn.addEventListener('click', () => runBatchLoop(true));
    }

    if (pauseBtn) {
        pauseBtn.addEventListener('click', function () {
            stopRequested = true;
            pauseBtn.disabled = true;
            fetch(pauseUrl, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                credentials: 'same-origin'
            }).finally(() => {
                pauseBtn.disabled = false;
                pauseBtn.style.display = 'none';
                startBtn.style.display = 'inline-flex';
                startBtn.innerHTML = '<i class="fa-solid fa-play"></i> Resume Sending';
                runnerIcon.className = 'fa-solid fa-pause';
                runnerHeadline.textContent = 'Campaign Paused';
            });
        });
    }

    // Warn before leaving while actively sending
    window.addEventListener('beforeunload', function (e) {
        if (!isRunning) return;
        e.preventDefault();
        e.returnValue = '';
    });

    // Filter tabs & search & pagination via AJAX
    document.querySelectorAll('.be-tab[data-status]').forEach(tab => {
        tab.addEventListener('click', function (e) {
            e.preventDefault();
            currentStatusFilter = this.getAttribute('data-status');
            currentSentDate = '';
            document.querySelectorAll('.be-tab[data-status]').forEach(t => t.classList.toggle('active', t === this));
            refreshRecipientsTable();
        });
    });

    let searchTimer;
    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => refreshRecipientsTable(), 300);
    });
    document.getElementById('beRecipientSearchForm').addEventListener('submit', function (e) {
        e.preventDefault();
        refreshRecipientsTable();
    });
    recipientsWrapper.addEventListener('click', function (e) {
        const link = e.target.closest('.pagination-wrapper a');
        if (link) {
            e.preventDefault();
            refreshRecipientsTable(link.getAttribute('href'));
        }
    });

    if (autostart && {{ (int) $campaign->pending_count }} > 0 && !@json($limitReached) && @json($campaign->status) !== 'paused') {
        runBatchLoop(false);
    }

    function escapeHtml(str) {
        return String(str || '').replace(/[&<>"']/g, s => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[s]));
    }
})();
</script>
@endsection
