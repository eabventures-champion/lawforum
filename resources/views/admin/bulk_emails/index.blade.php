@extends('layouts.admin')

@section('title', 'Bulk Email Campaigns')

@section('content')
<style>
    .be-kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .be-kpi-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 14px;
        padding: 18px 20px;
        display: flex;
        align-items: center;
        gap: 14px;
    }
    .be-kpi-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }
    .be-kpi-label {
        font-size: 12px;
        color: var(--text-secondary);
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 4px;
    }
    .be-kpi-value {
        font-size: 24px;
        font-weight: 800;
        color: #fff;
        line-height: 1.1;
    }
    .be-filter-tabs {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        padding: 14px 24px;
        border-bottom: 1px solid var(--border-color);
        background: rgba(255, 255, 255, 0.01);
    }
    .be-tab {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12.5px;
        font-weight: 500;
        color: #94a3b8;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid var(--border-color);
        text-decoration: none;
        transition: all 0.2s;
    }
    .be-tab:hover {
        color: #fff;
        background: rgba(255, 255, 255, 0.07);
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
    .be-progress-track {
        width: 140px;
        height: 7px;
        background: rgba(255, 255, 255, 0.08);
        border-radius: 999px;
        overflow: hidden;
        display: flex;
        margin-bottom: 5px;
    }
    .be-progress-sent {
        background: #10b981;
        height: 100%;
    }
    .be-progress-rejected {
        background: #ef4444;
        height: 100%;
    }
    .be-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 700;
        text-transform: capitalize;
    }
</style>

<div class="page-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
    <div>
        <h1 class="page-title">Bulk Email Campaigns</h1>
        <p class="page-subtitle">Send rich announcements with text &amp; images to users and track delivery vs rejections.</p>
    </div>
    <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
        <a href="{{ route('admin.sent-emails.index') }}" class="btn btn-secondary btn-action" style="height: 42px; padding: 0 18px; border-radius: 10px; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; font-weight: 600; background: rgba(16, 185, 129, 0.12); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.35);">
            <i class="fa-solid fa-inbox"></i> Sent Emails
        </a>
        <a href="{{ route('admin.bulk-emails.create', ['audience_type' => 'custom']) }}" class="btn btn-secondary btn-action" style="height: 42px; padding: 0 18px; border-radius: 10px; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; font-weight: 600; background: rgba(139, 92, 246, 0.14); color: #c4b5fd; border: 1px solid rgba(139, 92, 246, 0.35);">
            <i class="fa-solid fa-envelope-open-text"></i> Email External
        </a>
        <a href="{{ route('admin.bulk-emails.create') }}" class="btn btn-primary btn-action" style="height: 42px; padding: 0 20px; border-radius: 10px; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; font-weight: 600;">
            <i class="fa-solid fa-paper-plane"></i> Compose Bulk Email
        </a>
    </div>
</div>

<div class="be-kpi-grid">
    <div class="be-kpi-card">
        <div class="be-kpi-icon" style="background: rgba(59, 130, 246, 0.15); color: #60a5fa;">
            <i class="fa-solid fa-envelopes-bulk"></i>
        </div>
        <div>
            <div class="be-kpi-label">Total Campaigns</div>
            <div class="be-kpi-value">{{ number_format($totalCampaigns) }}</div>
        </div>
    </div>
    <div class="be-kpi-card">
        <div class="be-kpi-icon" style="background: rgba(16, 185, 129, 0.15); color: #34d399;">
            <i class="fa-solid fa-circle-check"></i>
        </div>
        <div>
            <div class="be-kpi-label">Delivered</div>
            <div class="be-kpi-value" style="color: #34d399;">{{ number_format($totalSent) }}</div>
        </div>
    </div>
    <div class="be-kpi-card">
        <div class="be-kpi-icon" style="background: rgba(239, 68, 68, 0.15); color: #f87171;">
            <i class="fa-solid fa-circle-xmark"></i>
        </div>
        <div>
            <div class="be-kpi-label">Rejected / Failed</div>
            <div class="be-kpi-value" style="color: #f87171;">{{ number_format($totalRejected) }}</div>
        </div>
    </div>
    <div class="be-kpi-card">
        <div class="be-kpi-icon" style="background: rgba(14, 165, 233, 0.15); color: #38bdf8;">
            <i class="fa-solid fa-chart-line"></i>
        </div>
        <div>
            <div class="be-kpi-label">Delivery Rate</div>
            <div class="be-kpi-value" style="color: #38bdf8;">{{ number_format($overallDeliveryRate, 1) }}%</div>
        </div>
    </div>
</div>

<div class="card-table">
    <div class="table-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; padding: 18px 24px;">
        <h2 class="table-title" style="margin: 0; font-size: 18px;">Campaign History</h2>
        <span style="font-size: 12.5px; color: var(--text-secondary);">
            Showing {{ $campaigns->total() }} campaign(s)
        </span>
    </div>

    <div class="be-filter-tabs">
        @foreach(['all' => 'All', 'sending' => 'Sending', 'scheduled' => 'Waiting Next Day', 'paused' => 'Paused', 'completed' => 'Completed', 'draft' => 'Drafts'] as $key => $label)
            <a href="{{ route('admin.bulk-emails.index', ['status' => $key]) }}" class="be-tab {{ $statusFilter === $key ? 'active' : '' }}">
                <span>{{ $label }}</span>
                <span class="be-tab-count">{{ $statusCounts[$key] ?? 0 }}</span>
            </a>
        @endforeach
    </div>

    <div style="overflow-x: auto;">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Campaign Subject</th>
                    <th>Audience</th>
                    <th>Delivery Progress</th>
                    <th>Created</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($campaigns as $c)
                    @php
                        $total = max(0, (int) $c->total_recipients);
                        $sentPct = $total > 0 ? round(($c->sent_count / $total) * 100, 1) : 0;
                        $rejPct = $total > 0 ? round(($c->rejected_count / $total) * 100, 1) : 0;

                        $statusStyles = [
                            'draft'     => 'background: rgba(148,163,184,0.12); color: #cbd5e1; border: 1px solid rgba(148,163,184,0.3);',
                            'sending'   => 'background: rgba(59,130,246,0.16); color: #60a5fa; border: 1px solid rgba(59,130,246,0.38);',
                            'scheduled' => 'background: rgba(14,165,233,0.16); color: #38bdf8; border: 1px solid rgba(56,189,248,0.4);',
                            'paused'    => 'background: rgba(245,158,11,0.15); color: #fbbf24; border: 1px solid rgba(245,158,11,0.35);',
                            'completed' => 'background: rgba(16,185,129,0.15); color: #34d399; border: 1px solid rgba(16,185,129,0.35);',
                            'failed'    => 'background: rgba(239,68,68,0.15); color: #f87171; border: 1px solid rgba(239,68,68,0.35);',
                        ];
                    @endphp
                    <tr>
                        <td>
                            <div style="font-weight: 700; color: #fff; font-size: 14px; margin-bottom: 4px;">
                                @if($c->status === 'draft')
                                    <a href="{{ route('admin.bulk-emails.edit', $c->id) }}" style="color: #fff; text-decoration: none;">{{ $c->subject }}</a>
                                @else
                                    <a href="{{ route('admin.bulk-emails.show', $c->id) }}" style="color: #fff; text-decoration: none;">{{ $c->subject }}</a>
                                @endif
                            </div>
                            <div style="font-size: 12px; color: var(--text-secondary); display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                                @if($c->banner_image)
                                    <span style="color: #93c5fd;"><i class="fa-regular fa-image"></i> Banner</span>
                                @endif
                                @if(preg_match('/<img\b/i', (string) $c->body_html))
                                    <span style="color: #34d399;"><i class="fa-solid fa-images"></i> Inline Images</span>
                                @endif
                                @if($c->creator)
                                    <span>By {{ $c->creator->name }}</span>
                                @endif
                            </div>
                        </td>
                        <td>
                            <span class="badge" style="font-size: 11.5px; padding: 4px 9px; border-radius: 6px; background: rgba(255,255,255,0.05); color: #cbd5e1; border: 1px solid var(--border-color);">
                                {{ $c->audienceLabel() }}
                            </span>
                        </td>
                        <td>
                            @if($c->status === 'draft')
                                <span style="font-size: 12.5px; color: var(--text-secondary);">~{{ number_format($c->total_recipients) }} matched (not sent)</span>
                            @else
                                <div class="be-progress-track" title="Sent: {{ $c->sent_count }} | Rejected: {{ $c->rejected_count }} | Pending: {{ $c->pending_count }}">
                                    <div class="be-progress-sent" style="width: {{ $sentPct }}%;"></div>
                                    <div class="be-progress-rejected" style="width: {{ $rejPct }}%;"></div>
                                </div>
                                <div style="font-size: 12px; color: var(--text-secondary); display: flex; gap: 8px; flex-wrap: wrap;">
                                    <span style="color: #34d399; font-weight: 600;">{{ number_format($c->sent_count) }} sent</span>
                                    <span>&bull;</span>
                                    <span style="color: {{ $c->rejected_count > 0 ? '#f87171' : 'var(--text-secondary)' }}; font-weight: 600;">{{ number_format($c->rejected_count) }} rejected</span>
                                    @if($c->pending_count > 0)
                                        <span>&bull;</span>
                                        <span style="color: #fbbf24;">{{ number_format($c->pending_count) }} pending</span>
                                    @endif
                                </div>
                            @endif

                            <div style="margin-top: 8px; display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                <span class="be-status-pill" style="{{ $statusStyles[$c->status] ?? $statusStyles['draft'] }}">
                                    @if($c->status === 'sending')
                                        <i class="fa-solid fa-spinner fa-spin"></i>
                                    @elseif($c->status === 'scheduled')
                                        <i class="fa-solid fa-clock"></i>
                                    @elseif($c->status === 'completed')
                                        <i class="fa-solid fa-check"></i>
                                    @elseif($c->status === 'paused')
                                        <i class="fa-solid fa-pause"></i>
                                    @else
                                        <i class="fa-regular fa-file-lines"></i>
                                    @endif
                                    {{ $c->statusLabel() }}
                                </span>

                                @if($c->status === 'draft' || $c->processedCount() === 0)
                                    <span style="color: var(--text-secondary); font-size: 12px;">—</span>
                                @else
                                    <span style="font-weight: 700; font-size: 12.5px; color: {{ $c->deliveryRate() >= 90 ? '#34d399' : ($c->deliveryRate() >= 70 ? '#fbbf24' : '#f87171') }};">
                                        {{ number_format($c->deliveryRate(), 1) }}% success
                                    </span>
                                @endif
                            </div>
                        </td>
                        <td>
                            <div style="font-size: 12.5px; color: #e2e8f0;">{{ $c->created_at->format('M d, Y') }}</div>
                            <div style="font-size: 11px; color: var(--text-secondary);">{{ $c->created_at->format('H:i') }}</div>
                        </td>
                        <td style="text-align: right;">
                            <div style="display: inline-flex; gap: 6px; align-items: center;">
                                @if($c->status === 'draft')
                                    <a href="{{ route('admin.bulk-emails.edit', $c->id) }}" class="btn btn-primary btn-action" style="padding: 6px 12px; font-size: 12px; border-radius: 7px; text-decoration: none;">
                                        <i class="fa-solid fa-pen-to-square"></i> Edit &amp; Send
                                    </a>
                                @else
                                    <a href="{{ route('admin.bulk-emails.show', $c->id) }}" class="btn btn-secondary btn-action" title="{{ $c->pending_count > 0 ? 'Send / Report' : 'Report' }}" aria-label="{{ $c->pending_count > 0 ? 'Send / Report' : 'Report' }}" style="padding: 6px 10px; font-size: 12px; border-radius: 7px; display: inline-flex; align-items: center; justify-content: center; text-decoration: none; background: rgba(59,130,246,0.14); color: #93c5fd; border: 1px solid rgba(59,130,246,0.3);">
                                        <i class="fa-solid fa-chart-column"></i>
                                    </a>
                                @endif

                                <form action="{{ route('admin.bulk-emails.duplicate', $c->id) }}" method="POST" style="margin: 0;">
                                    @csrf
                                    <button type="submit" class="btn btn-secondary btn-action" title="Duplicate as Draft" style="padding: 6px 10px; font-size: 12px; border-radius: 7px; background: rgba(255,255,255,0.05); border: 1px solid var(--border-color); color: #cbd5e1; cursor: pointer;">
                                        <i class="fa-regular fa-copy"></i>
                                    </button>
                                </form>

                                <form action="{{ route('admin.bulk-emails.destroy', $c->id) }}" method="POST" onsubmit="return confirm('Delete this bulk email campaign and all its delivery records?')" style="margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-action" title="Delete Campaign" style="padding: 6px 10px; font-size: 12px; border-radius: 7px; cursor: pointer;">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 48px 20px; color: var(--text-secondary);">
                            <i class="fa-solid fa-envelopes-bulk" style="font-size: 36px; opacity: 0.35; margin-bottom: 12px; display: block;"></i>
                            <div style="font-size: 15px; font-weight: 600; color: #e2e8f0; margin-bottom: 6px;">No bulk email campaigns yet</div>
                            <div style="font-size: 13px; margin-bottom: 16px;">Create your first email campaign with formatted text and images.</div>
                            <a href="{{ route('admin.bulk-emails.create') }}" class="btn btn-primary btn-action" style="padding: 8px 18px; border-radius: 8px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                                <i class="fa-solid fa-plus"></i> Compose Bulk Email
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($campaigns->hasPages())
        <div class="pagination-wrapper">
            <div style="color: var(--text-secondary); font-size: 14px;">
                Showing {{ $campaigns->firstItem() }} to {{ $campaigns->lastItem() }} of {{ $campaigns->total() }} campaigns
            </div>
            <div style="display: flex; gap: 8px;">
                @if($campaigns->onFirstPage())
                    <button class="btn btn-secondary btn-action" disabled>Previous</button>
                @else
                    <a href="{{ $campaigns->previousPageUrl() }}" class="btn btn-secondary btn-action">Previous</a>
                @endif
                @if($campaigns->hasMorePages())
                    <a href="{{ $campaigns->nextPageUrl() }}" class="btn btn-secondary btn-action">Next</a>
                @else
                    <button class="btn btn-secondary btn-action" disabled>Next</button>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection
