@extends('layouts.admin')

@section('title', 'Sent Emails')

@section('styles')
<style>
    .se-kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .se-kpi-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 14px;
        padding: 18px 20px;
        display: flex;
        align-items: center;
        gap: 14px;
    }
    .se-kpi-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }
    .se-kpi-label {
        font-size: 11.5px;
        color: var(--text-secondary);
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 4px;
    }
    .se-kpi-value {
        font-size: 24px;
        font-weight: 800;
        color: #fff;
        line-height: 1.1;
    }
    .se-filter-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: flex-end;
        padding: 18px 24px;
        border-bottom: 1px solid var(--border-color);
        background: rgba(15, 23, 42, 0.45);
    }
    .se-filter-group {
        display: flex;
        flex-direction: column;
        gap: 5px;
        min-width: 145px;
        flex: 1;
    }
    .se-filter-group.is-search {
        flex: 1.8;
        min-width: 220px;
    }
    .se-filter-group label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--text-secondary);
    }
    .se-filter-control {
        width: 100%;
        padding: 8px 12px;
        background: var(--bg-secondary);
        border: 1px solid var(--border-color);
        border-radius: 8px;
        color: var(--text-primary);
        font-size: 13px;
        outline: none;
        box-sizing: border-box;
    }
    .se-filter-control:focus {
        border-color: var(--accent-color);
    }
    .se-source-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 700;
        white-space: nowrap;
        text-decoration: none;
    }
    .se-subject-btn {
        background: transparent;
        border: none;
        padding: 0;
        margin: 0;
        text-align: left;
        color: #fff;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        line-height: 1.35;
    }
    .se-subject-btn:hover {
        color: #60a5fa;
        text-decoration: underline;
    }
    .se-snippet {
        font-size: 12px;
        color: var(--text-secondary);
        margin-top: 3px;
        max-width: 420px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .se-modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(2, 6, 23, 0.82);
        backdrop-filter: blur(6px);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        padding: 16px;
    }
    .se-modal-overlay.show {
        display: flex;
    }
    .se-modal {
        background: #0f172a;
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 18px;
        width: 100%;
        max-width: 820px;
        padding: 22px 24px;
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.75);
        max-height: 92vh;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }
    .se-meta-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 10px 16px;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 12px 16px;
        font-size: 12.5px;
    }
    .se-meta-label {
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--text-secondary);
        margin-bottom: 2px;
    }
    .se-meta-value {
        color: #f1f5f9;
        font-weight: 600;
        word-break: break-word;
    }
    .se-mode-btn {
        padding: 5px 12px;
        font-size: 12px;
        font-weight: 600;
        border-radius: 7px;
        border: 1px solid var(--border-color);
        background: rgba(255, 255, 255, 0.04);
        color: #cbd5e1;
        cursor: pointer;
    }
    .se-mode-btn.active {
        background: rgba(59, 130, 246, 0.2);
        border-color: rgba(59, 130, 246, 0.5);
        color: #fff;
    }
</style>
@endsection

@section('content')
<div class="page-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
    <div>
        <h1 class="page-title">Sent Emails</h1>
        <p class="page-subtitle">Browse every email dispatched from the platform and inspect its exact content.</p>
    </div>
    <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
        <a href="{{ route('admin.bulk-emails.index') }}" class="btn btn-secondary btn-action" style="height: 40px; padding: 0 16px; border-radius: 10px; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; font-weight: 600; background: rgba(255,255,255,0.05); border: 1px solid var(--border-color); color: #e2e8f0;">
            <i class="fa-solid fa-envelopes-bulk"></i> Bulk Campaigns
        </a>
        <a href="{{ route('admin.bulk-emails.create', ['audience_type' => 'custom']) }}" class="btn btn-primary btn-action" style="height: 40px; padding: 0 18px; border-radius: 10px; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; font-weight: 600;">
            <i class="fa-solid fa-paper-plane"></i> Compose Email
        </a>
    </div>
</div>

<div class="se-kpi-grid">
    <div class="se-kpi-card">
        <div class="se-kpi-icon" style="background: rgba(16, 185, 129, 0.16); color: #34d399;">
            <i class="fa-solid fa-paper-plane"></i>
        </div>
        <div>
            <div class="se-kpi-label">Total Sent Logged</div>
            <div class="se-kpi-value">{{ number_format($totalSent) }}</div>
        </div>
    </div>
    <div class="se-kpi-card">
        <div class="se-kpi-icon" style="background: rgba(59, 130, 246, 0.16); color: #60a5fa;">
            <i class="fa-solid fa-bolt"></i>
        </div>
        <div>
            <div class="se-kpi-label">Sent Today</div>
            <div class="se-kpi-value">{{ number_format($sentToday) }}</div>
        </div>
    </div>
    <div class="se-kpi-card">
        <div class="se-kpi-icon" style="background: rgba(139, 92, 246, 0.16); color: #c4b5fd;">
            <i class="fa-solid fa-envelopes-bulk"></i>
        </div>
        <div>
            <div class="se-kpi-label">Bulk Campaigns</div>
            <div class="se-kpi-value">{{ number_format($bulkCount) }}</div>
        </div>
    </div>
    <div class="se-kpi-card">
        <div class="se-kpi-icon" style="background: rgba(245, 158, 11, 0.16); color: #fbbf24;">
            <i class="fa-solid fa-vial"></i>
        </div>
        <div>
            <div class="se-kpi-label">Test &amp; System</div>
            <div class="se-kpi-value">{{ number_format($testCount + $systemCount) }}</div>
        </div>
    </div>
</div>

<div class="card-table" style="width: 100%; margin-bottom: 40px;">
    <div class="table-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; padding: 20px 24px;">
        <div>
            <h2 style="font-size: 16px; font-weight: 700; color: #fff; margin: 0;">Outgoing Email History</h2>
            <p style="font-size: 12.5px; color: var(--text-secondary); margin: 4px 0 0 0;">
                Showing {{ number_format($sentEmails->total()) }} logged email{{ $sentEmails->total() === 1 ? '' : 's' }} (captures all emails sent after this feature was enabled)
            </p>
        </div>
    </div>

    <form action="{{ route('admin.sent-emails.index') }}" method="GET" class="se-filter-bar">
        <div class="se-filter-group is-search">
            <label for="se-search">Search Recipient / Subject / Content</label>
            <input id="se-search" type="text" name="search" value="{{ $search }}" placeholder="e.g. info@legalsforum.com or Welcome" class="se-filter-control">
        </div>

        <div class="se-filter-group">
            <label for="se-source">Source</label>
            <select id="se-source" name="source" class="se-filter-control">
                <option value="all" {{ $source === 'all' ? 'selected' : '' }}>All Sources</option>
                <option value="bulk_campaign" {{ $source === 'bulk_campaign' ? 'selected' : '' }}>Bulk Campaigns ({{ $bulkCount }})</option>
                <option value="test_email" {{ $source === 'test_email' ? 'selected' : '' }}>Test Emails ({{ $testCount }})</option>
                <option value="system" {{ $source === 'system' ? 'selected' : '' }}>System Emails ({{ $systemCount }})</option>
            </select>
        </div>

        <div class="se-filter-group">
            <label for="se-from">From Date</label>
            <input id="se-from" type="date" name="date_from" value="{{ $dateFrom }}" class="se-filter-control">
        </div>

        <div class="se-filter-group">
            <label for="se-to">To Date</label>
            <input id="se-to" type="date" name="date_to" value="{{ $dateTo }}" class="se-filter-control">
        </div>

        <div style="display: flex; gap: 8px; align-items: center;">
            <button type="submit" class="btn btn-primary btn-action" style="padding: 9px 16px; font-size: 13px; font-weight: 600; border-radius: 8px;">
                <i class="fa-solid fa-filter"></i> Apply
            </button>
            @if(($source && $source !== 'all') || $search || $dateFrom || $dateTo)
                <a href="{{ route('admin.sent-emails.index') }}" class="btn btn-secondary" style="padding: 9px 14px; font-size: 13px; font-weight: 600; border-radius: 8px; background: rgba(255, 255, 255, 0.05); border: 1px solid var(--border-color); color: #cbd5e1; text-decoration: none;">
                    Reset
                </a>
            @endif
        </div>
    </form>

    <div style="overflow-x: auto; width: 100%;">
        <table class="custom-table" style="width: 100%; min-width: 780px;">
            <thead>
                <tr>
                    <th style="padding-left: 24px;">Recipient</th>
                    <th>Subject &amp; Content Preview</th>
                    <th>Source</th>
                    <th>Sent At</th>
                    <th style="padding-right: 24px; text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sentEmails as $item)
                    @php
                        $snippet = trim(preg_replace('/\s+/', ' ', (string) ($item->body_text ?: strip_tags((string) $item->body_html))));
                        $badgeStyle = match ($item->source) {
                            \App\SentEmail::SOURCE_BULK_CAMPAIGN => 'background: rgba(139, 92, 246, 0.16); color: #c4b5fd; border: 1px solid rgba(139, 92, 246, 0.35);',
                            \App\SentEmail::SOURCE_TEST_EMAIL => 'background: rgba(245, 158, 11, 0.16); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.35);',
                            default => 'background: rgba(59, 130, 246, 0.16); color: #93c5fd; border: 1px solid rgba(59, 130, 246, 0.35);',
                        };
                    @endphp
                    <tr>
                        <td style="padding-left: 24px;">
                            @if($item->to_name)
                                <div style="font-weight: 600; color: #fff; font-size: 13.5px;">{{ $item->to_name }}</div>
                            @endif
                            <div style="font-size: 12.5px; color: #93c5fd;">{{ $item->to_email }}</div>
                        </td>
                        <td>
                            <button type="button" class="se-subject-btn" onclick="openSentEmailModal({{ $item->id }})">
                                {{ $item->subject ?: '(No Subject)' }}
                            </button>
                            @if($snippet !== '')
                                <div class="se-snippet">{{ \Illuminate\Support\Str::limit($snippet, 95) }}</div>
                            @endif
                        </td>
                        <td>
                            @if($item->campaign_id)
                                <a href="{{ route('admin.bulk-emails.show', $item->campaign_id) }}" class="se-source-pill" style="{{ $badgeStyle }}" title="View Bulk Campaign Report">
                                    <i class="fa-solid fa-envelopes-bulk" style="font-size: 10px;"></i>
                                    <span>{{ $item->sourceLabel() }}</span>
                                </a>
                            @else
                                <span class="se-source-pill" style="{{ $badgeStyle }}">
                                    <i class="fa-solid {{ $item->source === \App\SentEmail::SOURCE_TEST_EMAIL ? 'fa-vial' : 'fa-envelope' }}" style="font-size: 10px;"></i>
                                    <span>{{ $item->sourceLabel() }}</span>
                                </span>
                            @endif
                        </td>
                        <td>
                            <div style="color: #fff; font-weight: 600; font-size: 13px; white-space: nowrap;">
                                {{ $item->sent_at ? $item->sent_at->format('M d, Y h:i A') : ($item->created_at ? $item->created_at->format('M d, Y h:i A') : 'N/A') }}
                            </div>
                            <div style="color: var(--text-secondary); font-size: 11px; margin-top: 2px;">
                                {{ $item->sent_at ? $item->sent_at->diffForHumans() : '' }}
                            </div>
                        </td>
                        <td style="padding-right: 24px; text-align: right; white-space: nowrap;">
                            <button type="button" class="btn btn-secondary btn-action" onclick="openSentEmailModal({{ $item->id }})" style="padding: 6px 12px; font-size: 12px; border-radius: 8px; background: rgba(59, 130, 246, 0.14); color: #93c5fd; border: 1px solid rgba(59, 130, 246, 0.35); cursor: pointer;">
                                <i class="fa-regular fa-eye"></i> View Content
                            </button>
                            <form action="{{ route('admin.sent-emails.destroy', $item->id) }}" method="POST" style="display: inline-block; margin-left: 6px;" onsubmit="return confirm('Delete this sent email log entry?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-secondary btn-action" title="Delete log entry" style="padding: 6px 10px; font-size: 12px; border-radius: 8px; background: rgba(239, 68, 68, 0.12); color: #fca5a5; border: 1px solid rgba(239, 68, 68, 0.3); cursor: pointer;">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: var(--text-secondary); padding: 48px 20px;">
                            <i class="fa-regular fa-paper-plane" style="font-size: 28px; margin-bottom: 10px; opacity: 0.45; display: block;"></i>
                            No sent emails logged yet. Send a Test Email or launch a Bulk Email campaign to see records here.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($sentEmails->hasPages())
        <div class="pagination-wrapper" style="display: flex; justify-content: space-between; align-items: center; padding: 16px 24px; border-top: 1px solid var(--border-color); flex-wrap: wrap; gap: 12px;">
            <div style="font-size: 13px; color: var(--text-secondary);">
                Page <strong style="color: #fff;">{{ $sentEmails->currentPage() }}</strong> of <strong style="color: #fff;">{{ $sentEmails->lastPage() }}</strong>
                &middot; {{ number_format($sentEmails->total()) }} total emails
            </div>
            <div style="display: flex; gap: 8px;">
                @if($sentEmails->onFirstPage())
                    <button type="button" class="btn btn-secondary btn-action" disabled>Previous</button>
                @else
                    <a href="{{ $sentEmails->previousPageUrl() }}" class="btn btn-secondary btn-action" style="text-decoration: none;">Previous</a>
                @endif
                @if($sentEmails->hasMorePages())
                    <a href="{{ $sentEmails->nextPageUrl() }}" class="btn btn-secondary btn-action" style="text-decoration: none;">Next</a>
                @else
                    <button type="button" class="btn btn-secondary btn-action" disabled>Next</button>
                @endif
            </div>
        </div>
    @endif
</div>

<!-- Sent Email Content Viewer Modal -->
<div id="sePreviewModal" class="se-modal-overlay" role="dialog" aria-modal="true" aria-labelledby="seModalSubject">
    <div class="se-modal">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 12px;">
            <div style="min-width: 0; flex: 1;">
                <h3 id="seModalSubject" style="margin: 0; font-size: 17px; font-weight: 700; color: #fff; line-height: 1.35;">Loading email...</h3>
                <div id="seModalSubmeta" style="font-size: 12px; color: #34d399; margin-top: 4px;"></div>
            </div>
            <button type="button" id="seCloseModalBtn" aria-label="Close" style="background: rgba(255,255,255,0.06); border: 1px solid var(--border-color); border-radius: 8px; width: 34px; height: 34px; color: #cbd5e1; font-size: 18px; cursor: pointer; flex-shrink: 0;">&times;</button>
        </div>

        <div class="se-meta-grid">
            <div>
                <div class="se-meta-label">From</div>
                <div class="se-meta-value" id="seMetaFrom">—</div>
            </div>
            <div>
                <div class="se-meta-label">To</div>
                <div class="se-meta-value" id="seMetaTo">—</div>
            </div>
            <div id="seMetaCcWrap" style="display: none;">
                <div class="se-meta-label">CC</div>
                <div class="se-meta-value" id="seMetaCc"></div>
            </div>
            <div>
                <div class="se-meta-label">Sent At</div>
                <div class="se-meta-value" id="seMetaSentAt">—</div>
            </div>
            <div>
                <div class="se-meta-label">Source</div>
                <div class="se-meta-value" id="seMetaSource">—</div>
            </div>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px;">
            <div style="display: flex; gap: 6px; align-items: center;">
                <button type="button" class="se-mode-btn active" id="seModeHtmlBtn">HTML View</button>
                <button type="button" class="se-mode-btn" id="seModeTextBtn">Plain Text</button>
            </div>
            <div style="display: flex; gap: 6px; align-items: center; flex-wrap: wrap;">
                <button type="button" class="se-mode-btn active" id="seWidthDesktopBtn">Desktop</button>
                <button type="button" class="se-mode-btn" id="seWidthMobileBtn">Mobile</button>
                <a href="#" id="seCampaignLinkBtn" class="se-mode-btn" style="display: none; text-decoration: none; color: #c4b5fd; border-color: rgba(139, 92, 246, 0.4);">
                    <i class="fa-solid fa-chart-line"></i> Campaign Report
                </a>
                <a href="#" id="seComposeToBtn" class="se-mode-btn" style="text-decoration: none; color: #34d399; border-color: rgba(16, 185, 129, 0.4);">
                    <i class="fa-solid fa-reply"></i> Email Recipient
                </a>
            </div>
        </div>

        <div id="seHtmlFrameWrap" style="background: #e2e8f0; border-radius: 12px; padding: 10px; display: flex; justify-content: center; overflow: auto;">
            <iframe id="sePreviewFrame" sandbox="allow-same-origin" style="width: 100%; height: 440px; border: none; border-radius: 8px; background: #ffffff;"></iframe>
        </div>

        <pre id="seTextBody" style="display: none; margin: 0; padding: 16px; background: #020617; border: 1px solid var(--border-color); border-radius: 12px; color: #e2e8f0; font-size: 13px; line-height: 1.6; white-space: pre-wrap; word-break: break-word; max-height: 440px; overflow: auto;"></pre>
    </div>
</div>
@endsection

@section('scripts')
<script>
(function () {
    const showBaseUrl = @json(url('admin/sent-emails'));
    const modal = document.getElementById('sePreviewModal');
    const closeBtn = document.getElementById('seCloseModalBtn');
    const frameWrap = document.getElementById('seHtmlFrameWrap');
    const frame = document.getElementById('sePreviewFrame');
    const textPre = document.getElementById('seTextBody');
    const modeHtmlBtn = document.getElementById('seModeHtmlBtn');
    const modeTextBtn = document.getElementById('seModeTextBtn');
    const widthDesktopBtn = document.getElementById('seWidthDesktopBtn');
    const widthMobileBtn = document.getElementById('seWidthMobileBtn');

    let currentHasHtml = true;

    function setViewMode(mode) {
        const showHtml = mode === 'html' && currentHasHtml;
        modeHtmlBtn.classList.toggle('active', showHtml);
        modeTextBtn.classList.toggle('active', !showHtml);
        frameWrap.style.display = showHtml ? 'flex' : 'none';
        textPre.style.display = showHtml ? 'none' : 'block';
        widthDesktopBtn.style.display = showHtml ? 'inline-block' : 'none';
        widthMobileBtn.style.display = showHtml ? 'inline-block' : 'none';
    }

    window.openSentEmailModal = function (id) {
        document.getElementById('seModalSubject').textContent = 'Loading email...';
        document.getElementById('seModalSubmeta').textContent = '';
        frame.srcdoc = '';
        textPre.textContent = '';
        modal.classList.add('show');

        fetch(`${showBaseUrl}/${id}`, {
            headers: { 'Accept': 'application/json' },
            credentials: 'same-origin'
        })
        .then(r => {
            if (!r.ok) throw new Error('Failed to load email');
            return r.json();
        })
        .then(data => {
            document.getElementById('seModalSubject').textContent = data.subject || '(No Subject)';
            document.getElementById('seModalSubmeta').textContent = data.sent_at_relative
                ? `Sent ${data.sent_at_relative}`
                : '';

            const fromDisplay = data.from_name && data.from_email
                ? `${data.from_name} <${data.from_email}>`
                : (data.from_email || '—');
            const toDisplay = data.to_name
                ? `${data.to_name} <${data.to_email}>`
                : (data.to_email || '—');

            document.getElementById('seMetaFrom').textContent = fromDisplay;
            document.getElementById('seMetaTo').textContent = toDisplay;

            const ccWrap = document.getElementById('seMetaCcWrap');
            if (data.cc) {
                ccWrap.style.display = 'block';
                document.getElementById('seMetaCc').textContent = data.cc;
            } else {
                ccWrap.style.display = 'none';
            }

            document.getElementById('seMetaSentAt').textContent = data.sent_at_formatted || '—';
            document.getElementById('seMetaSource').textContent = data.source_label || 'System';

            const campLink = document.getElementById('seCampaignLinkBtn');
            if (data.campaign_url) {
                campLink.href = data.campaign_url;
                campLink.style.display = 'inline-block';
            } else {
                campLink.style.display = 'none';
            }

            const composeLink = document.getElementById('seComposeToBtn');
            composeLink.href = data.compose_to_url || '#';

            currentHasHtml = Boolean(data.body_html && data.body_html.trim() !== '');
            modeHtmlBtn.style.display = currentHasHtml ? 'inline-block' : 'none';
            frame.srcdoc = currentHasHtml ? data.body_html : '';
            textPre.textContent = data.body_text || '(No plain text body stored)';

            frame.style.width = '100%';
            widthDesktopBtn.classList.add('active');
            widthMobileBtn.classList.remove('active');
            setViewMode(currentHasHtml ? 'html' : 'text');
        })
        .catch(() => {
            document.getElementById('seModalSubject').textContent = 'Could not load email details';
        });
    };

    function closeModal() {
        modal.classList.remove('show');
        frame.srcdoc = '';
    }

    closeBtn.addEventListener('click', closeModal);
    modal.addEventListener('click', function (e) {
        if (e.target === modal) closeModal();
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modal.classList.contains('show')) {
            closeModal();
        }
    });

    modeHtmlBtn.addEventListener('click', () => setViewMode('html'));
    modeTextBtn.addEventListener('click', () => setViewMode('text'));
    widthDesktopBtn.addEventListener('click', () => {
        frame.style.width = '100%';
        widthDesktopBtn.classList.add('active');
        widthMobileBtn.classList.remove('active');
    });
    widthMobileBtn.addEventListener('click', () => {
        frame.style.width = '375px';
        widthMobileBtn.classList.add('active');
        widthDesktopBtn.classList.remove('active');
    });
})();
</script>
@endsection
