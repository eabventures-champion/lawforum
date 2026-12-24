@extends('layouts.admin')

@section('title', 'Adwoa AI Chatbot & Analytics')

@section('styles')
<style>
    .adv-analytics-grid {
        display: grid;
        grid-template-columns: 1.45fr 1fr;
        gap: 20px;
        margin-bottom: 24px;
    }

    @media (max-width: 1100px) {
        .adv-analytics-grid {
            grid-template-columns: 1fr;
        }
    }

    .adv-panel {
        background: var(--card-bg);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 22px 24px;
    }

    .adv-panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
        flex-wrap: wrap;
    }

    .adv-panel-title {
        font-size: 15px;
        font-weight: 700;
        color: var(--text-primary);
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0;
    }

    .adv-panel-sub {
        font-size: 12px;
        color: var(--text-secondary);
        margin-top: 2px;
    }

    .adv-chart-wrap {
        height: 190px;
        display: flex;
        align-items: flex-end;
        gap: 8px;
        padding-top: 22px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }

    .adv-bar-col {
        flex: 1;
        min-width: 0;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-end;
        gap: 6px;
    }

    .adv-bar-count {
        font-size: 11px;
        font-weight: 700;
        color: #6ee7b7;
        line-height: 1;
        min-height: 12px;
    }

    .adv-bar-track {
        width: 100%;
        max-width: 28px;
        flex: 1;
        display: flex;
        align-items: flex-end;
        justify-content: center;
    }

    .adv-bar-fill {
        width: 100%;
        border-radius: 6px 6px 0 0;
        background: linear-gradient(180deg, #10b981 0%, #0f766e 100%);
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);
        transition: opacity 0.2s ease, transform 0.2s ease;
    }

    .adv-bar-fill.is-zero {
        height: 3px !important;
        background: rgba(255, 255, 255, 0.08);
        box-shadow: none;
    }

    .adv-bar-col:hover .adv-bar-fill:not(.is-zero) {
        opacity: 0.9;
        transform: scaleY(1.03);
        transform-origin: bottom;
    }

    .adv-bar-labels {
        display: flex;
        gap: 8px;
        margin-top: 8px;
    }

    .adv-bar-date {
        flex: 1;
        min-width: 0;
        text-align: center;
        font-size: 10px;
        color: var(--text-secondary);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .adv-breakdown-section + .adv-breakdown-section {
        margin-top: 20px;
        padding-top: 16px;
        border-top: 1px solid var(--border-color);
    }

    .adv-breakdown-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .adv-progress-row {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .adv-progress-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 12.5px;
        color: var(--text-primary);
        gap: 8px;
    }

    .adv-progress-track {
        width: 100%;
        height: 7px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.06);
        overflow: hidden;
    }

    .adv-progress-bar {
        height: 100%;
        border-radius: 999px;
        background: linear-gradient(90deg, #10b981 0%, #3b82f6 100%);
    }

    .adv-funnel-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 12px;
        margin-top: 16px;
    }

    .adv-funnel-chip {
        background: rgba(15, 23, 42, 0.5);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 12px 14px;
    }

    .adv-funnel-label {
        font-size: 11px;
        color: var(--text-secondary);
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .adv-funnel-value {
        font-size: 18px;
        font-weight: 700;
        color: var(--text-primary);
        margin-top: 3px;
    }

    .adv-gap-list {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .adv-gap-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 12px;
        border-radius: 10px;
        background: rgba(245, 158, 11, 0.1);
        border: 1px solid rgba(245, 158, 11, 0.28);
        color: #fde68a;
        font-size: 12.5px;
    }

    .adv-filter-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: flex-end;
        padding: 18px 24px;
        border-bottom: 1px solid var(--border-color);
        background: rgba(15, 23, 42, 0.45);
    }

    .adv-filter-group {
        display: flex;
        flex-direction: column;
        gap: 5px;
        min-width: 125px;
        flex: 1;
    }

    .adv-filter-group.is-search {
        flex: 1.7;
        min-width: 190px;
    }

    .adv-filter-group label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--text-secondary);
    }

    .adv-filter-control {
        width: 100%;
        padding: 8px 11px;
        background: var(--bg-secondary);
        border: 1px solid var(--border-color);
        border-radius: 8px;
        color: var(--text-primary);
        font-size: 12.5px;
        outline: none;
    }

    .adv-filter-control:focus {
        border-color: var(--accent-color);
    }

    .adv-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .adv-pill--topic {
        background: rgba(59, 130, 246, 0.14);
        color: #93c5fd;
        border: 1px solid rgba(59, 130, 246, 0.28);
    }

    .adv-pill--guest {
        background: rgba(148, 163, 184, 0.14);
        color: #cbd5e1;
        border: 1px solid rgba(148, 163, 184, 0.28);
    }

    .adv-pill--member {
        background: rgba(16, 185, 129, 0.14);
        color: #6ee7b7;
        border: 1px solid rgba(16, 185, 129, 0.3);
    }

    .adv-pill--gap {
        background: rgba(245, 158, 11, 0.14);
        color: #fde68a;
        border: 1px solid rgba(245, 158, 11, 0.3);
    }

    .adv-pill--up {
        background: rgba(16, 185, 129, 0.16);
        color: #34d399;
        border: 1px solid rgba(16, 185, 129, 0.32);
    }

    .adv-pill--down {
        background: rgba(239, 68, 68, 0.16);
        color: #fca5a5;
        border: 1px solid rgba(239, 68, 68, 0.32);
    }

    .adv-reply-toggle {
        background: none;
        border: none;
        color: #34d399;
        font-size: 11.5px;
        font-weight: 600;
        padding: 0;
        margin-top: 4px;
        cursor: pointer;
    }

    .adv-reply-detail {
        display: none;
        margin-top: 8px;
        padding: 10px 12px;
        border-radius: 10px;
        background: rgba(15, 23, 42, 0.65);
        border: 1px solid var(--border-color);
        font-size: 12px;
        color: #cbd5e1;
        line-height: 1.5;
        white-space: pre-wrap;
        max-width: 480px;
    }

    .adv-reply-detail.is-open {
        display: block;
    }

    .adv-page-btn {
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
    }

    .adv-page-btn.is-disabled {
        opacity: 0.45;
        pointer-events: none;
    }

    .adv-settings-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
        margin-bottom: 24px;
        align-items: stretch;
    }

    @media (max-width: 900px) {
        .adv-settings-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div class="page-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
    <div>
        <h1 class="page-title">Adwoa AI Legal Chatbot</h1>
        <p class="page-subtitle">Monitor how guests and members engage with Adwoa, review unanswered legal gaps, and manage platform-wide controls.</p>
    </div>
    <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
        <a href="#adwoa-settings-controls" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 600; padding: 10px 16px; border-radius: 10px; background: rgba(255, 255, 255, 0.05); border: 1px solid var(--border-color); color: #cbd5e1; text-decoration: none;">
            <i class="fa-solid fa-sliders"></i>
            <span>Jump to Settings</span>
        </a>
        <a href="{{ route('admin.adwoa-settings.export', request()->query()) }}" class="btn btn-primary btn-action" style="display: inline-flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 600; padding: 10px 18px; border-radius: 10px; text-decoration: none;">
            <i class="fa-solid fa-file-csv"></i>
            <span>Export CSV</span>
        </a>
    </div>
</div>

@if(!$hasInteractionsTable)
    <div class="card-table" style="padding: 16px 20px; margin-bottom: 22px; border-left: 4px solid #f59e0b;">
        <div style="font-size: 13.5px; font-weight: 600; color: #fde68a;">
            <i class="fa-solid fa-triangle-exclamation"></i> Analytics tables are not migrated yet.
        </div>
        <div style="font-size: 12.5px; color: var(--text-secondary); margin-top: 4px;">
            Run <code>php artisan migrate</code> to enable Adwoa question logs, feedback ratings, and funnel tracking.
        </div>
    </div>
@endif

{{-- KPI Stats Grid --}}
<div class="grid-stats">
    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-title">Total Questions Asked</span>
            <div class="stat-icon" style="color: #10b981;"><i class="fa-solid fa-comments"></i></div>
        </div>
        <div class="stat-value" style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
            <span>{{ number_format($totalQuestions) }}</span>
            <span style="font-size: 11px; font-weight: 600; color: #34d399; background: rgba(16, 185, 129, 0.14); border: 1px solid rgba(16, 185, 129, 0.28); padding: 2px 8px; border-radius: 999px;">
                +{{ number_format($todayQuestions) }} today
            </span>
        </div>
        <div style="font-size: 12px; color: var(--text-secondary);">
            {{ number_format($last7DaysQuestions) }} in 7d &middot; {{ number_format($last30DaysQuestions) }} in 30d
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-title">Unique Engagers</span>
            <div class="stat-icon" style="color: #60a5fa;"><i class="fa-solid fa-users"></i></div>
        </div>
        <div class="stat-value">{{ number_format($uniqueGuests + $uniqueMembers) }}</div>
        <div style="font-size: 12px; color: var(--text-secondary);">
            {{ number_format($uniqueGuests) }} guests &middot; {{ number_format($uniqueMembers) }} members ({{ $avgQuestionsPerSession }} q/session)
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-title">Widget Opens &amp; Refs</span>
            <div class="stat-icon" style="color: #a78bfa;"><i class="fa-solid fa-arrow-pointer"></i></div>
        </div>
        <div class="stat-value">{{ number_format($totalOpens) }}</div>
        <div style="font-size: 12px; color: var(--text-secondary);">
            {{ number_format($citationClicks) }} reference link click{{ $citationClicks === 1 ? '' : 's' }}
            @if($openToAskRate !== null)
                &middot; {{ $openToAskRate }}% asked
            @endif
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-title">Helpfulness &amp; Gaps</span>
            <div class="stat-icon" style="color: #f59e0b;"><i class="fa-solid fa-thumbs-up"></i></div>
        </div>
        <div class="stat-value">
            @if($satisfactionRate !== null)
                {{ $satisfactionRate }}%
            @else
                &mdash;
            @endif
        </div>
        <div style="font-size: 12px; color: var(--text-secondary);">
            {{ number_format($helpfulCount) }} up / {{ number_format($notHelpfulCount) }} down &middot; {{ number_format($fallbackCount) }} gap{{ $fallbackCount === 1 ? '' : 's' }}
            @if($avgResponseMs !== null)
                &middot; {{ number_format($avgResponseMs) }}ms avg
            @endif
        </div>
    </div>
</div>

{{-- Funnel Strip --}}
<div class="adv-panel" style="margin-bottom: 24px;">
    <div class="adv-panel-header" style="margin-bottom: 6px;">
        <div>
            <h2 class="adv-panel-title">
                <i class="fa-solid fa-filter-circle-dollar" style="color: #38bdf8;"></i>
                <span>Engagement &amp; Conversion Funnel</span>
            </h2>
            <div class="adv-panel-sub">How visitors move from seeing Adwoa to asking questions, reading laws, and signing up</div>
        </div>
    </div>
    <div class="adv-funnel-grid">
        <div class="adv-funnel-chip">
            <div class="adv-funnel-label">Launcher Opens</div>
            <div class="adv-funnel-value">{{ number_format($launcherOpens) }}</div>
        </div>
        <div class="adv-funnel-chip">
            <div class="adv-funnel-label">Teaser Opens</div>
            <div class="adv-funnel-value">{{ number_format($teaserOpens) }}</div>
        </div>
        <div class="adv-funnel-chip">
            <div class="adv-funnel-label">Teaser Dismissed</div>
            <div class="adv-funnel-value">{{ number_format($teaserDismisses) }}</div>
        </div>
        <div class="adv-funnel-chip">
            <div class="adv-funnel-label">Guest / Member Qs</div>
            <div class="adv-funnel-value">{{ number_format($guestQuestions) }} / {{ number_format($memberQuestions) }}</div>
        </div>
        <div class="adv-funnel-chip">
            <div class="adv-funnel-label">Guest Quota Hits</div>
            <div class="adv-funnel-value" style="color: #fbbf24;">{{ number_format($quotaHits) }}</div>
        </div>
        <div class="adv-funnel-chip">
            <div class="adv-funnel-label">Sign-Up / Sign-In CTAs</div>
            <div class="adv-funnel-value" style="color: #34d399;">{{ number_format($quotaSignupClicks) }} / {{ number_format($quotaSigninClicks) }}</div>
        </div>
        <div class="adv-funnel-chip">
            <div class="adv-funnel-label">Law / Case Page Asks</div>
            <div class="adv-funnel-value" style="color: #60a5fa;">{{ number_format($contextualAskClicks ?? 0) }}</div>
        </div>
        <div class="adv-funnel-chip">
            <div class="adv-funnel-label">Find a Lawyer Clicks</div>
            <div class="adv-funnel-value" style="color: #fbbf24;">{{ number_format($findLawyerClicks ?? 0) }}</div>
        </div>
    </div>
</div>

{{-- Analytics Row: 14-Day Chart + Breakdowns --}}
<div class="adv-analytics-grid">
    <div class="adv-panel">
        <div class="adv-panel-header">
            <div>
                <h2 class="adv-panel-title">
                    <i class="fa-solid fa-chart-column" style="color: #10b981;"></i>
                    <span>14-Day Question Activity</span>
                </h2>
                <div class="adv-panel-sub">Daily questions asked to Adwoa over the past two weeks</div>
            </div>
        </div>

        <div class="adv-chart-wrap">
            @foreach($dailyTrend as $day)
                <div class="adv-bar-col" title="{{ $day['date'] }}: {{ $day['count'] }} questions ({{ $day['guest_count'] }} guest, {{ $day['member_count'] }} member)">
                    <span class="adv-bar-count">{{ $day['count'] > 0 ? $day['count'] : '' }}</span>
                    <div class="adv-bar-track">
                        <div class="adv-bar-fill {{ $day['count'] === 0 ? 'is-zero' : '' }}" style="height: {{ $day['percent'] }}%;"></div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="adv-bar-labels">
            @foreach($dailyTrend as $idx => $day)
                <div class="adv-bar-date" title="{{ $day['date'] }}">
                    {{ $idx % 2 === 0 || $idx === count($dailyTrend) - 1 ? $day['label'] : '' }}
                </div>
            @endforeach
        </div>
    </div>

    <div class="adv-panel">
        <div class="adv-breakdown-section">
            <div class="adv-panel-header" style="margin-bottom: 12px;">
                <h2 class="adv-panel-title">
                    <i class="fa-solid fa-layer-group" style="color: #60a5fa;"></i>
                    <span>Top Legal Topics</span>
                </h2>
            </div>
            @if($topicBreakdown->isEmpty())
                <div style="font-size: 12.5px; color: var(--text-secondary);">No topic data recorded yet.</div>
            @else
                <div class="adv-breakdown-list">
                    @foreach($topicBreakdown as $item)
                        <div class="adv-progress-row">
                            <div class="adv-progress-meta">
                                <span>{{ $item['label'] }}</span>
                                <span style="color: var(--text-secondary); font-weight: 600;">{{ number_format($item['count']) }} ({{ $item['percent'] }}%)</span>
                            </div>
                            <div class="adv-progress-track">
                                <div class="adv-progress-bar" style="width: {{ max(3, $item['percent']) }}%;"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="adv-breakdown-section">
            <div class="adv-panel-header" style="margin-bottom: 12px;">
                <h2 class="adv-panel-title">
                    <i class="fa-solid fa-wand-magic-sparkles" style="color: #a78bfa;"></i>
                    <span>How Users Ask &amp; Devices</span>
                </h2>
            </div>
            <div class="adv-breakdown-list" style="margin-bottom: 12px;">
                @foreach($sourceBreakdown as $src)
                    <div class="adv-progress-meta">
                        <span style="color: #cbd5e1;">{{ $src['label'] }}</span>
                        <span style="color: var(--text-secondary); font-weight: 600;">{{ number_format($src['count']) }} ({{ $src['percent'] }}%)</span>
                    </div>
                @endforeach
            </div>
            <div style="display: flex; flex-wrap: wrap; gap: 8px; padding-top: 8px; border-top: 1px dashed rgba(255,255,255,0.08);">
                @foreach($deviceBreakdown as $dev)
                    <span class="adv-pill adv-pill--guest">
                        <i class="fa-solid {{ $dev['type'] === 'mobile' ? 'fa-mobile-screen' : ($dev['type'] === 'tablet' ? 'fa-tablet-screen-button' : 'fa-desktop') }}"></i>
                        {{ $dev['label'] }}: {{ number_format($dev['count']) }} ({{ $dev['percent'] }}%)
                    </span>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- Content Gap Spotlight --}}
@if($recentGaps->isNotEmpty())
<div class="adv-panel" style="margin-bottom: 24px; border-color: rgba(245, 158, 11, 0.3);">
    <div class="adv-panel-header" style="margin-bottom: 12px;">
        <div>
            <h2 class="adv-panel-title" style="color: #fde68a;">
                <i class="fa-solid fa-lightbulb" style="color: #f59e0b;"></i>
                <span>Content Gaps — Unmatched Questions</span>
            </h2>
            <div class="adv-panel-sub">Recent questions where Adwoa found no playbook or law citation match. Consider adding playbooks for popular ones.</div>
        </div>
        <a href="{{ route('admin.adwoa-settings.index', ['match' => 'gaps']) }}" style="font-size: 12.5px; font-weight: 600; color: #fde68a; text-decoration: none;">
            Filter all gaps &rarr;
        </a>
    </div>
    <div class="adv-gap-list">
        @foreach($recentGaps as $gap)
            <span class="adv-gap-pill" title="{{ $gap->created_at ? $gap->created_at->format('M d, Y H:i') : '' }}">
                <i class="fa-regular fa-circle-question"></i>
                <span>{{ \Illuminate\Support\Str::limit($gap->question, 80) }}</span>
                <button type="button"
                    data-gap-question="{{ $gap->question }}"
                    onclick="openAdwoaPlaybookModal(this.getAttribute('data-gap-question'))"
                    style="background: rgba(16, 185, 129, 0.22); border: 1px solid rgba(16, 185, 129, 0.45); color: #a7f3d0; font-size: 11px; font-weight: 700; border-radius: 6px; padding: 2px 8px; cursor: pointer; white-space: nowrap;">
                    + Playbook
                </button>
            </span>
        @endforeach
    </div>
</div>
@endif

{{-- Filterable Question & Engagement Log --}}
<div class="card-table" style="margin-bottom: 28px; overflow: hidden;">
    <div style="padding: 20px 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; border-bottom: 1px solid var(--border-color);">
        <div>
            <h2 style="font-size: 16px; font-weight: 700; color: var(--text-primary); margin: 0;">
                <i class="fa-solid fa-list-ul" style="color: #10b981; margin-right: 6px;"></i>
                Question &amp; Engagement Log
            </h2>
            <div style="font-size: 12px; color: var(--text-secondary); margin-top: 2px;">
                Review actual questions asked, matched topics, citations returned, and user helpfulness ratings.
            </div>
        </div>
        @if($interactions)
            <div style="font-size: 12px; color: var(--text-secondary);">
                Showing {{ $interactions->firstItem() ?? 0 }}–{{ $interactions->lastItem() ?? 0 }} of {{ number_format($interactions->total()) }}
            </div>
        @endif
    </div>

    <form action="{{ route('admin.adwoa-settings.index') }}" method="GET" class="adv-filter-bar">
        <div class="adv-filter-group is-search">
            <label for="adv-filter-search">Search</label>
            <input id="adv-filter-search" type="text" name="search" value="{{ request('search') }}" class="adv-filter-control" placeholder="Question, reply, page URL, or IP...">
        </div>
        <div class="adv-filter-group">
            <label for="adv-filter-audience">Audience</label>
            <select id="adv-filter-audience" name="audience" class="adv-filter-control">
                <option value="">All</option>
                <option value="guest" {{ request('audience') === 'guest' ? 'selected' : '' }}>Guests</option>
                <option value="member" {{ request('audience') === 'member' ? 'selected' : '' }}>Members</option>
            </select>
        </div>
        <div class="adv-filter-group">
            <label for="adv-filter-topic">Topic</label>
            <select id="adv-filter-topic" name="topic" class="adv-filter-control">
                <option value="">All Topics</option>
                @foreach($topicLabels as $key => $label)
                    <option value="{{ $key }}" {{ request('topic') === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="adv-filter-group">
            <label for="adv-filter-source">Source</label>
            <select id="adv-filter-source" name="source" class="adv-filter-control">
                <option value="">All Sources</option>
                @foreach($sourceLabels as $key => $label)
                    <option value="{{ $key }}" {{ request('source') === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="adv-filter-group">
            <label for="adv-filter-feedback">Feedback</label>
            <select id="adv-filter-feedback" name="feedback" class="adv-filter-control">
                <option value="">Any</option>
                <option value="helpful" {{ request('feedback') === 'helpful' ? 'selected' : '' }}>Helpful (Up)</option>
                <option value="not_helpful" {{ request('feedback') === 'not_helpful' ? 'selected' : '' }}>Not Helpful (Down)</option>
                <option value="unrated" {{ request('feedback') === 'unrated' ? 'selected' : '' }}>Unrated</option>
            </select>
        </div>
        <div class="adv-filter-group">
            <label for="adv-filter-match">Match</label>
            <select id="adv-filter-match" name="match" class="adv-filter-control">
                <option value="">All</option>
                <option value="gaps" {{ request('match') === 'gaps' ? 'selected' : '' }}>Content Gaps</option>
                <option value="matched" {{ request('match') === 'matched' ? 'selected' : '' }}>Matched</option>
            </select>
        </div>
        <div class="adv-filter-group">
            <label for="adv-filter-from">From</label>
            <input id="adv-filter-from" type="date" name="date_from" value="{{ request('date_from') }}" class="adv-filter-control">
        </div>
        <div class="adv-filter-group">
            <label for="adv-filter-to">To</label>
            <input id="adv-filter-to" type="date" name="date_to" value="{{ request('date_to') }}" class="adv-filter-control">
        </div>
        <div style="display: flex; gap: 8px; align-items: center;">
            <button type="submit" style="background: #10b981; color: #fff; border: none; padding: 8px 16px; border-radius: 8px; font-size: 12.5px; font-weight: 600; cursor: pointer;">
                <i class="fa-solid fa-filter"></i> Filter
            </button>
            @if(request()->hasAny(['search', 'audience', 'topic', 'source', 'feedback', 'match', 'date_from', 'date_to']) && count(array_filter(request()->only(['search', 'audience', 'topic', 'source', 'feedback', 'match', 'date_from', 'date_to']))) > 0)
                <a href="{{ route('admin.adwoa-settings.index') }}" style="padding: 8px 12px; font-size: 12.5px; font-weight: 600; border-radius: 8px; background: rgba(255,255,255,0.05); border: 1px solid var(--border-color); color: #cbd5e1; text-decoration: none;">
                    Reset
                </a>
            @endif
        </div>
    </form>

    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr>
                    <th style="padding: 12px 18px; text-align: left; font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-secondary);">Time</th>
                    <th style="padding: 12px 18px; text-align: left; font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-secondary);">Audience</th>
                    <th style="padding: 12px 18px; text-align: left; font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-secondary);">Question &amp; Reply</th>
                    <th style="padding: 12px 18px; text-align: left; font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-secondary);">Topic / Source</th>
                    <th style="padding: 12px 18px; text-align: left; font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-secondary);">Refs / Rating</th>
                    <th style="padding: 12px 18px; text-align: left; font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-secondary);">Page / Device</th>
                </tr>
            </thead>
            <tbody>
                @if(!$interactions || $interactions->isEmpty())
                    <tr>
                        <td colspan="6" style="padding: 36px 24px; text-align: center; color: var(--text-secondary); font-size: 13.5px;">
                            No Adwoa questions logged matching your filters yet.
                        </td>
                    </tr>
                @else
                    @foreach($interactions as $row)
                        <tr style="border-top: 1px solid var(--border-color); vertical-align: top;">
                            <td style="padding: 13px 18px; font-size: 12px; color: var(--text-secondary); white-space: nowrap;">
                                <div style="color: var(--text-primary); font-weight: 600;">{{ $row->created_at ? $row->created_at->format('M d, Y') : '—' }}</div>
                                <div>{{ $row->created_at ? $row->created_at->format('h:i A') : '' }}</div>
                                @if($row->response_time_ms !== null)
                                    <div style="font-size: 10.5px; opacity: 0.8;">{{ $row->response_time_ms }} ms</div>
                                @endif
                            </td>
                            <td style="padding: 13px 18px; font-size: 12px;">
                                @if($row->is_guest)
                                    <span class="adv-pill adv-pill--guest"><i class="fa-solid fa-user-clock"></i> Guest</span>
                                    <div style="color: var(--text-secondary); font-size: 11px; margin-top: 4px;">
                                        {{ $row->ip_address ?: 'Unknown IP' }}
                                    </div>
                                @else
                                    <span class="adv-pill adv-pill--member"><i class="fa-solid fa-user-check"></i> Member</span>
                                    <div style="color: var(--text-primary); font-size: 11.5px; font-weight: 600; margin-top: 4px;">
                                        {{ $row->user ? trim($row->user->name . ' ' . ($row->user->lname ?? '')) : 'User #' . $row->user_id }}
                                    </div>
                                @endif
                            </td>
                            <td style="padding: 13px 18px; font-size: 13px; color: var(--text-primary); max-width: 440px;">
                                <div style="font-weight: 600; line-height: 1.4;">{{ $row->question }}</div>
                                @if($row->was_fallback)
                                    <div style="margin-top: 4px;">
                                        <span class="adv-pill adv-pill--gap"><i class="fa-solid fa-lightbulb"></i> Content Gap</span>
                                    </div>
                                @endif
                                <button type="button" class="adv-reply-toggle" onclick="
                                    const el = document.getElementById('adv-reply-{{ $row->id }}');
                                    const open = el.classList.toggle('is-open');
                                    this.textContent = open ? 'Hide Adwoa reply ▲' : 'Show Adwoa reply ▼';
                                ">Show Adwoa reply &#9660;</button>
                                <div id="adv-reply-{{ $row->id }}" class="adv-reply-detail">{{ $row->reply }}</div>
                            </td>
                            <td style="padding: 13px 18px; font-size: 12px;">
                                <span class="adv-pill adv-pill--topic">{{ \App\AdwoaInteraction::labelForTopic($row->topic) }}</span>
                                <div style="color: var(--text-secondary); font-size: 11px; margin-top: 5px;">
                                    {{ \App\AdwoaInteraction::labelForSource($row->source) }}
                                </div>
                            </td>
                            <td style="padding: 13px 18px; font-size: 12px; white-space: nowrap;">
                                <div style="color: var(--text-primary); font-weight: 600;">
                                    {{ (int) $row->citations_count }} citation{{ (int) $row->citations_count === 1 ? '' : 's' }}
                                </div>
                                <div style="margin-top: 5px;">
                                    @if($row->feedback === 1)
                                        <span class="adv-pill adv-pill--up"><i class="fa-solid fa-thumbs-up"></i> Helpful</span>
                                    @elseif($row->feedback === -1)
                                        <span class="adv-pill adv-pill--down"><i class="fa-solid fa-thumbs-down"></i> Not helpful</span>
                                    @else
                                        <span style="font-size: 11px; color: var(--text-secondary);">Unrated</span>
                                    @endif
                                </div>
                            </td>
                            <td style="padding: 13px 18px; font-size: 12px; color: var(--text-secondary); max-width: 190px;">
                                <div style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $row->page_url ?: '/' }}">
                                    {{ $row->page_url ?: '/' }}
                                </div>
                                <div style="margin-top: 4px; font-size: 11px;">
                                    <i class="fa-solid {{ $row->device_type === 'mobile' ? 'fa-mobile-screen' : ($row->device_type === 'tablet' ? 'fa-tablet-screen-button' : 'fa-desktop') }}"></i>
                                    {{ ucfirst($row->device_type ?: 'desktop') }}
                                </div>
                            </td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>

    @if($interactions && $interactions->hasPages())
        <div style="padding: 16px 24px; border-top: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;">
            <span style="font-size: 12px; color: var(--text-secondary);">
                Page {{ $interactions->currentPage() }} of {{ $interactions->lastPage() }}
            </span>
            <div style="display: flex; gap: 8px;">
                <a href="{{ $interactions->previousPageUrl() ?: '#' }}" class="adv-page-btn {{ $interactions->onFirstPage() ? 'is-disabled' : '' }}">
                    <i class="fa-solid fa-chevron-left"></i> Previous
                </a>
                <a href="{{ $interactions->nextPageUrl() ?: '#' }}" class="adv-page-btn {{ !$interactions->hasMorePages() ? 'is-disabled' : '' }}">
                    Next <i class="fa-solid fa-chevron-right"></i>
                </a>
            </div>
        </div>
    @endif
</div>

{{-- Custom Playbooks Manager --}}
<div class="adv-panel" style="margin-bottom: 28px;" id="adwoa-playbooks-panel">
    <div class="adv-panel-header">
        <div>
            <h2 class="adv-panel-title">
                <i class="fa-solid fa-book-medical" style="color: #10b981;"></i>
                <span>Custom Ghana Legal Playbooks ({{ isset($customPlaybooks) ? $customPlaybooks->count() : 0 }})</span>
            </h2>
            <div class="adv-panel-sub">Turn weekly Content Gaps into instant, plain-English playbooks with optional "Find a Lawyer" urgent handoff. Built-in topics already cover Police, Bail, Rent &amp; Tenancy Disputes, Labour, Land, Road Traffic, Family, Cyber/Contracts, Company Registration (ORC), Tax (GRA), Immigration, Consumer/Debt &amp; Recent Laws.</div>
        </div>
        <button type="button" onclick="openAdwoaPlaybookModal('')" style="background: #10b981; color: #fff; border: none; padding: 9px 16px; border-radius: 9px; font-size: 13px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 7px; white-space: nowrap;">
            <i class="fa-solid fa-plus"></i> New Playbook
        </button>
    </div>

    @if(!empty($hasPlaybooksTable) && isset($customPlaybooks) && $customPlaybooks->isNotEmpty())
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 1px solid var(--border-color);">
                        <th style="padding: 10px 12px; text-align: left; font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-secondary);">Playbook Title</th>
                        <th style="padding: 10px 12px; text-align: left; font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-secondary);">Triggers</th>
                        <th style="padding: 10px 12px; text-align: left; font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-secondary);">Status / CTA</th>
                        <th style="padding: 10px 12px; text-align: right; font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-secondary);">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($customPlaybooks as $pb)
                        <tr style="border-top: 1px solid var(--border-color); vertical-align: top;">
                            <td style="padding: 12px; font-size: 13px; color: var(--text-primary); font-weight: 600;">
                                {{ $pb->title }}
                                @if($pb->source_gap_question)
                                    <div style="font-size: 11px; font-weight: 400; color: #fde68a; margin-top: 3px;">
                                        From gap: "{{ \Illuminate\Support\Str::limit($pb->source_gap_question, 65) }}"
                                    </div>
                                @endif
                            </td>
                            <td style="padding: 12px; font-size: 12px; color: var(--text-secondary); max-width: 280px;">
                                {{ $pb->triggers }}
                            </td>
                            <td style="padding: 12px; white-space: nowrap;">
                                <span class="adv-pill {{ $pb->is_active ? 'adv-pill--up' : 'adv-pill--guest' }}">
                                    {{ $pb->is_active ? 'Active' : 'Paused' }}
                                </span>
                                @if($pb->is_urgent)
                                    <span class="adv-pill adv-pill--gap" style="margin-left: 4px;">
                                        <i class="fa-solid fa-gavel"></i> Find a Lawyer CTA
                                    </span>
                                @endif
                            </td>
                            <td style="padding: 12px; text-align: right; white-space: nowrap;">
                                <form action="{{ route('admin.adwoa-settings.playbooks.toggle', $pb->id) }}" method="POST" style="display: inline-block; margin-right: 6px;">
                                    @csrf
                                    <button type="submit" style="background: rgba(59, 130, 246, 0.14); border: 1px solid rgba(59, 130, 246, 0.35); color: #93c5fd; font-size: 11.5px; font-weight: 600; padding: 5px 10px; border-radius: 7px; cursor: pointer;">
                                        {{ $pb->is_active ? 'Pause' : 'Activate' }}
                                    </button>
                                </form>
                                <form action="{{ route('admin.adwoa-settings.playbooks.destroy', $pb->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Delete this custom playbook?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background: rgba(239, 68, 68, 0.14); border: 1px solid rgba(239, 68, 68, 0.35); color: #fca5a5; font-size: 11.5px; font-weight: 600; padding: 5px 10px; border-radius: 7px; cursor: pointer;">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div style="font-size: 13px; color: var(--text-secondary); padding: 8px 0;">
            No custom playbooks yet. Click <strong>+ Playbook</strong> on any unmatched Content Gap above or <strong>New Playbook</strong> to add one.
        </div>
    @endif
</div>

{{-- Create Custom Playbook Modal --}}
<div id="adwoa-playbook-modal" onclick="if (event.target === this) closeAdwoaPlaybookModal();" style="display: none; position: fixed; inset: 0; z-index: 1250; background: rgba(0,0,0,0.75); backdrop-filter: blur(8px); align-items: center; justify-content: center; padding: 20px;">
    <div style="background: #111827; border: 1px solid var(--border-color); border-radius: 16px; width: 620px; max-width: 100%; max-height: 92vh; overflow-y: auto; padding: 24px; box-shadow: 0 24px 50px rgba(0,0,0,0.55);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
            <h3 style="margin: 0; font-size: 18px; font-weight: 700; color: #fff; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-book-medical" style="color: #10b981;"></i>
                <span>Create Adwoa Playbook</span>
            </h3>
            <button type="button" onclick="closeAdwoaPlaybookModal()" style="background: transparent; border: none; color: var(--text-secondary); font-size: 22px; cursor: pointer;">&times;</button>
        </div>

        <form action="{{ route('admin.adwoa-settings.playbooks.store') }}" method="POST" style="display: flex; flex-direction: column; gap: 14px;">
            @csrf
            <input type="hidden" name="source_gap_question" id="pb-source-gap">

            <div>
                <label class="form-label" style="display: block; font-size: 12px; font-weight: 700; color: #cbd5e1; margin-bottom: 5px;">Headline / Title *</label>
                <input type="text" name="title" id="pb-title" class="adv-filter-control" required maxlength="160" placeholder="e.g., Trademark Registration in Ghana">
            </div>

            <div>
                <label class="form-label" style="display: block; font-size: 12px; font-weight: 700; color: #cbd5e1; margin-bottom: 5px;">Trigger Keywords / Phrases (comma-separated) *</label>
                <input type="text" name="triggers" id="pb-triggers" class="adv-filter-control" required maxlength="1000" placeholder="e.g., trademark, brand name, register logo, intellectual property">
            </div>

            <div>
                <label class="form-label" style="display: block; font-size: 12px; font-weight: 700; color: #cbd5e1; margin-bottom: 5px;">Short Plain-English Summary *</label>
                <input type="text" name="summary" id="pb-summary" class="adv-filter-control" required maxlength="300" placeholder="e.g., Here is how to protect your brand name in Ghana in simple steps:">
            </div>

            <div>
                <label class="form-label" style="display: block; font-size: 12px; font-weight: 700; color: #cbd5e1; margin-bottom: 5px;">Guidance Bullet Points (one per line, up to 6) *</label>
                <textarea name="steps" id="pb-steps" rows="4" class="adv-filter-control" required maxlength="3000" placeholder="**Search first**: Check if the name is already taken at the Registrar General.&#10;**Submit application**: File Form TM2 with your logo and pay the fee."></textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                <div>
                    <label class="form-label" style="display: block; font-size: 12px; font-weight: 700; color: #cbd5e1; margin-bottom: 5px;">Law Search Terms (optional)</label>
                    <input type="text" name="search_terms" id="pb-search-terms" class="adv-filter-control" maxlength="500" placeholder="e.g., trademarks act, act 664">
                </div>
                <div>
                    <label class="form-label" style="display: block; font-size: 12px; font-weight: 700; color: #cbd5e1; margin-bottom: 5px;">Follow-up Chips (optional, 1 per line)</label>
                    <textarea name="follow_ups" id="pb-follow-ups" rows="2" class="adv-filter-control" maxlength="1000" placeholder="How long does a trademark last in Ghana?"></textarea>
                </div>
            </div>

            <label style="display: inline-flex; align-items: center; gap: 8px; font-size: 13px; color: #fde68a; cursor: pointer;">
                <input type="checkbox" name="is_urgent" value="1" id="pb-is-urgent" style="width: 16px; height: 16px;">
                <span>Urgent legal topic — show <strong>Find a Lawyer</strong> handoff CTA inside Adwoa's reply</span>
            </label>

            <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 6px;">
                <button type="button" onclick="closeAdwoaPlaybookModal()" style="padding: 9px 16px; border-radius: 9px; border: 1px solid var(--border-color); background: rgba(255,255,255,0.05); color: #cbd5e1; font-weight: 600; cursor: pointer;">Cancel</button>
                <button type="submit" style="padding: 9px 20px; border-radius: 9px; border: none; background: #10b981; color: #fff; font-weight: 700; cursor: pointer;">Save &amp; Publish Playbook</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openAdwoaPlaybookModal(gapQuestion) {
        const modal = document.getElementById('adwoa-playbook-modal');
        if (!modal) return;
        const sourceEl = document.getElementById('pb-source-gap');
        const titleEl = document.getElementById('pb-title');
        const triggersEl = document.getElementById('pb-triggers');
        const summaryEl = document.getElementById('pb-summary');
        const stepsEl = document.getElementById('pb-steps');

        const rawGap = (gapQuestion || '').trim();
        sourceEl.value = rawGap;

        if (rawGap) {
            const cleanTitle = rawGap.replace(/[?!.]+$/, '');
            titleEl.value = cleanTitle.charAt(0).toUpperCase() + cleanTitle.slice(1, 100);
            const stop = new Set(['what','when','where','how','who','why','can','does','did','the','and','for','with','from','about','your','ghana','law','laws','under','are','this','that','have','has','will','into']);
            const kws = Array.from(new Set(
                rawGap.toLowerCase().replace(/[^a-z0-9\s]/g, ' ').split(/\s+/).filter(w => w.length >= 4 && !stop.has(w))
            )).slice(0, 5);
            triggersEl.value = kws.join(', ');
            summaryEl.value = 'Here is what you should know in Ghana in simple, plain English:';
            stepsEl.value = '';
        } else {
            titleEl.value = '';
            triggersEl.value = '';
            summaryEl.value = '';
            stepsEl.value = '';
        }
        modal.style.display = 'flex';
    }

    function closeAdwoaPlaybookModal() {
        const modal = document.getElementById('adwoa-playbook-modal');
        if (modal) modal.style.display = 'none';
    }
</script>

{{-- Settings & Controls Section --}}
<div id="adwoa-settings-controls" style="scroll-margin-top: 24px;">
    <h2 style="font-size: 17px; font-weight: 700; color: var(--text-primary); margin: 0 0 14px;">
        <i class="fa-solid fa-sliders" style="color: #10b981; margin-right: 6px;"></i>
        Platform Settings &amp; Controls
    </h2>

    {{-- Status Overview Strip --}}
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 16px; margin-bottom: 20px;">
        <div class="card-table" style="padding: 18px 20px; display: flex; align-items: center; gap: 14px;">
            <div style="width: 42px; height: 42px; border-radius: 11px; background: {{ $adwoa_enabled ? 'rgba(16, 185, 129, 0.14)' : 'rgba(239, 68, 68, 0.14)' }}; display: flex; align-items: center; justify-content: center;">
                <i class="fa-solid fa-gavel" style="color: {{ $adwoa_enabled ? '#10b981' : '#ef4444' }}; font-size: 18px;"></i>
            </div>
            <div>
                <div style="font-size: 12px; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.05em;">Platform Status</div>
                <div style="font-size: 16px; font-weight: 700; color: {{ $adwoa_enabled ? '#10b981' : '#ef4444' }}; margin-top: 2px;">
                    {{ $adwoa_enabled ? 'Active & Visible' : 'Disabled & Hidden' }}
                </div>
            </div>
        </div>

        <div class="card-table" style="padding: 18px 20px; display: flex; align-items: center; gap: 14px;">
            <div style="width: 42px; height: 42px; border-radius: 11px; background: rgba(59, 130, 246, 0.12); display: flex; align-items: center; justify-content: center;">
                <i class="fa-solid fa-user-clock" style="color: #3b82f6; font-size: 18px;"></i>
            </div>
            <div>
                <div style="font-size: 12px; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.05em;">Guest Daily Quota</div>
                <div style="font-size: 16px; font-weight: 700; color: var(--text-primary); margin-top: 2px;">
                    {{ $adwoa_guest_daily_quota }} Question{{ $adwoa_guest_daily_quota === 1 ? '' : 's' }} / Day
                </div>
            </div>
        </div>

        <div class="card-table" style="padding: 18px 20px; display: flex; align-items: center; gap: 14px;">
            <div style="width: 42px; height: 42px; border-radius: 11px; background: rgba(245, 158, 11, 0.14); display: flex; align-items: center; justify-content: center;">
                <i class="fa-solid fa-infinity" style="color: #f59e0b; font-size: 18px;"></i>
            </div>
            <div>
                <div style="font-size: 12px; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.05em;">Registered Users</div>
                <div style="font-size: 16px; font-weight: 700; color: var(--text-primary); margin-top: 2px;">Unlimited Daily Access</div>
            </div>
        </div>

        <div class="card-table" style="padding: 18px 20px; display: flex; align-items: center; gap: 14px;">
            <div style="width: 42px; height: 42px; border-radius: 11px; background: rgba(139, 92, 246, 0.14); display: flex; align-items: center; justify-content: center;">
                <i class="fa-solid fa-scale-balanced" style="color: #8b5cf6; font-size: 18px;"></i>
            </div>
            <div>
                <div style="font-size: 12px; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.05em;">Knowledge Engine</div>
                <div style="font-size: 14px; font-weight: 700; color: var(--text-primary); margin-top: 2px;">
                    Platform Legal DB{{ $has_external_llm ? ' + ' . strtoupper($llm_provider) . ' LLM' : '' }}
                </div>
            </div>
        </div>
    </div>

    <div class="card-table" style="padding: 32px;">
        <form action="{{ route('admin.adwoa-settings.update') }}" method="POST">
            @csrf

            <div class="adv-settings-grid">
                {{-- Enable / Disable Toggle --}}
                <div style="display: flex; align-items: center; justify-content: space-between; height: 100%; box-sizing: border-box; padding: 20px 24px; background: var(--bg-secondary); border: 1px solid var(--border-color); border-radius: 14px; gap: 16px;">
                    <div style="display: flex; align-items: center; gap: 14px;">
                        <div style="width: 46px; height: 46px; border-radius: 12px; background: rgba(16, 185, 129, 0.12); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fa-solid fa-robot" style="color: #10b981; font-size: 20px;"></i>
                        </div>
                        <div>
                            <div style="font-size: 15px; font-weight: 600; color: var(--text-primary);">Show Adwoa Chatbot on Platform</div>
                            <div style="font-size: 13px; color: var(--text-secondary); margin-top: 3px;">
                                When disabled, Adwoa's bottom-right gavel launcher is hidden across the entire site and chat requests are blocked.
                            </div>
                        </div>
                    </div>
                    <label style="position: relative; display: inline-block; width: 52px; height: 28px; cursor: pointer; flex-shrink: 0;">
                        <input type="checkbox" name="adwoa_enabled" value="1" {{ $adwoa_enabled ? 'checked' : '' }} style="opacity: 0; width: 0; height: 0;">
                        <span style="position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: {{ $adwoa_enabled ? '#10b981' : '#374151' }}; transition: 0.3s; border-radius: 28px;" onclick="
                            const cb = this.previousElementSibling;
                            setTimeout(() => {
                                this.style.backgroundColor = cb.checked ? '#10b981' : '#374151';
                                const dot = this.querySelector('span');
                                dot.style.transform = cb.checked ? 'translateX(24px)' : 'translateX(0)';
                            }, 10);
                        ">
                            <span style="position: absolute; content: ''; height: 22px; width: 22px; left: 3px; bottom: 3px; background-color: white; transition: 0.3s; border-radius: 50%; transform: {{ $adwoa_enabled ? 'translateX(24px)' : 'translateX(0)' }};"></span>
                        </span>
                    </label>
                </div>

                {{-- Guest Daily Quota Setting --}}
                <div style="display: flex; flex-direction: column; justify-content: center; height: 100%; box-sizing: border-box; padding: 20px 24px; background: var(--bg-secondary); border: 1px solid var(--border-color); border-radius: 14px;">
                    <label for="adwoa_guest_daily_quota" style="display: block; font-size: 15px; font-weight: 600; color: var(--text-primary); margin-bottom: 6px;">
                        Guest Daily Question Quota
                    </label>
                    <p style="font-size: 13px; color: var(--text-secondary); margin: 0 0 14px;">
                        Maximum number of questions an unauthenticated guest visitor can ask Adwoa per calendar day before being prompted to sign up or log in. Allowed range: {{ \App\Services\AdwoaLegalAssistantService::MIN_GUEST_DAILY_QUOTA }}–{{ \App\Services\AdwoaLegalAssistantService::MAX_GUEST_DAILY_QUOTA }}.
                    </p>
                    <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                        <input
                            type="number"
                            id="adwoa_guest_daily_quota"
                            name="adwoa_guest_daily_quota"
                            value="{{ old('adwoa_guest_daily_quota', $adwoa_guest_daily_quota) }}"
                            min="{{ \App\Services\AdwoaLegalAssistantService::MIN_GUEST_DAILY_QUOTA }}"
                            max="{{ \App\Services\AdwoaLegalAssistantService::MAX_GUEST_DAILY_QUOTA }}"
                            required
                            style="width: 120px; padding: 10px 14px; border-radius: 10px; border: 1px solid var(--border-color); background: var(--bg-card); color: var(--text-primary); font-size: 15px; font-weight: 700;"
                        >
                        <span style="font-size: 13px; color: var(--text-secondary);">questions per guest per day (tracked by IP &amp; browser cookie)</span>
                    </div>
                    @error('adwoa_guest_daily_quota')
                        <div style="color: #ef4444; font-size: 13px; margin-top: 8px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <button type="submit" style="background: #10b981; color: #fff; border: none; padding: 12px 28px; border-radius: 10px; font-size: 14px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-floppy-disk"></i>
                Save Adwoa Settings
            </button>
        </form>
    </div>
</div>
@endsection
