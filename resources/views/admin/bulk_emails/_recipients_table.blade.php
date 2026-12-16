<div style="overflow-x: auto;">
    <table class="custom-table">
        <thead>
            <tr>
                <th>Recipient</th>
                <th>Status</th>
                <th>Rejection Reason / Details</th>
                <th>Attempts</th>
                <th>Timestamp</th>
            </tr>
        </thead>
        <tbody>
            @forelse($recipients as $r)
                <tr>
                    <td>
                        <div style="font-weight: 600; color: #fff; font-size: 13.5px; display: flex; align-items: center; gap: 7px; flex-wrap: wrap;">
                            <span>{{ $r->name ?: ($r->user_id ? 'User' : 'External Recipient') }}</span>
                            @if(!$r->user_id)
                                <span style="font-size: 10px; font-weight: 700; padding: 1px 7px; border-radius: 999px; background: rgba(139, 92, 246, 0.16); color: #c4b5fd; border: 1px solid rgba(139, 92, 246, 0.35);">External</span>
                            @endif
                        </div>
                        <div style="font-size: 12.5px; color: {{ $r->email ? '#93c5fd' : '#f87171' }};">
                            {{ $r->email ?: '(missing email)' }}
                        </div>
                    </td>
                    <td>
                        @if($r->status === 'sent')
                            <span class="badge" style="background: rgba(16,185,129,0.16); color: #34d399; border: 1px solid rgba(16,185,129,0.35); padding: 4px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 700; display: inline-flex; align-items: center; gap: 5px;">
                                <i class="fa-solid fa-circle-check"></i> Delivered
                            </span>
                        @elseif($r->status === 'rejected')
                            <span class="badge" style="background: rgba(239,68,68,0.16); color: #f87171; border: 1px solid rgba(239,68,68,0.35); padding: 4px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 700; display: inline-flex; align-items: center; gap: 5px;">
                                <i class="fa-solid fa-circle-xmark"></i> Rejected
                            </span>
                        @else
                            <span class="badge" style="background: rgba(245,158,11,0.15); color: #fbbf24; border: 1px solid rgba(245,158,11,0.35); padding: 4px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 700; display: inline-flex; align-items: center; gap: 5px;">
                                <i class="fa-regular fa-clock"></i> Pending
                            </span>
                        @endif
                    </td>
                    <td style="max-width: 420px;">
                        @if($r->status === 'rejected')
                            <div style="margin-bottom: 4px;">
                                <span style="display: inline-block; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 6px; background: rgba(239,68,68,0.12); color: #fca5a5; border: 1px solid rgba(239,68,68,0.28);">
                                    {{ $r->categoryLabel() }}
                                </span>
                            </div>
                            @if($r->error_message)
                                <div style="font-size: 12px; color: #cbd5e1; line-height: 1.45; word-break: break-word;">
                                    {{ $r->error_message }}
                                </div>
                            @endif
                        @elseif($r->status === 'sent')
                            <span style="font-size: 12px; color: #6ee7b7;">Accepted by mail transport</span>
                        @else
                            <span style="font-size: 12px; color: var(--text-secondary);">Queued for sending</span>
                        @endif
                    </td>
                    <td>
                        <span style="font-size: 13px; color: #cbd5e1; font-weight: 600;">{{ $r->attempts }}</span>
                    </td>
                    <td>
                        @if($r->sent_at)
                            <div style="font-size: 12.5px; color: #e2e8f0;">{{ $r->sent_at->format('M d, Y H:i:s') }}</div>
                        @elseif($r->updated_at && $r->status !== 'pending')
                            <div style="font-size: 12.5px; color: #94a3b8;">{{ $r->updated_at->format('M d, Y H:i:s') }}</div>
                        @else
                            <span style="font-size: 12px; color: var(--text-secondary);">—</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 36px 16px; color: var(--text-secondary);">
                        No recipients match the current filter.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($recipients->hasPages())
    <div class="pagination-wrapper">
        <div style="color: var(--text-secondary); font-size: 13px;">
            Showing {{ $recipients->firstItem() }} to {{ $recipients->lastItem() }} of {{ $recipients->total() }} recipients
        </div>
        <div style="display: flex; gap: 8px;">
            @if($recipients->onFirstPage())
                <button class="btn btn-secondary btn-action" disabled>First</button>
                <button class="btn btn-secondary btn-action" disabled>Previous</button>
            @else
                <a href="{{ $recipients->url(1) }}" class="btn btn-secondary btn-action">First</a>
                <a href="{{ $recipients->previousPageUrl() }}" class="btn btn-secondary btn-action">Previous</a>
            @endif
            @if($recipients->hasMorePages())
                <a href="{{ $recipients->nextPageUrl() }}" class="btn btn-secondary btn-action">Next</a>
                <a href="{{ $recipients->url($recipients->lastPage()) }}" class="btn btn-secondary btn-action">Last</a>
            @else
                <button class="btn btn-secondary btn-action" disabled>Next</button>
                <button class="btn btn-secondary btn-action" disabled>Last</button>
            @endif
        </div>
    </div>
@endif
