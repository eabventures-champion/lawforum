@extends('layouts.admin')

@section('title', 'User Ad Campaigns')

@section('styles')
<style>
    .ad-stat-card {
        background: #0f172a;
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 14px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 16px;
        transition: transform 0.2s ease;
    }
    .ad-stat-card:hover {
        transform: translateY(-2px);
    }
    .ad-stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
    }
    .ad-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        color: #f1f5f9;
    }
    .ad-table th {
        background: rgba(255, 255, 255, 0.03);
        padding: 14px 16px;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #94a3b8;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        font-weight: 700;
    }
    .ad-table td {
        padding: 16px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        vertical-align: middle;
        font-size: 13px;
    }
    .ad-table tr:hover td {
        background: rgba(255, 255, 255, 0.02);
    }
    .ad-thumb {
        width: 90px;
        height: 60px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        cursor: pointer;
        transition: transform 0.2s;
    }
    .ad-thumb:hover {
        transform: scale(1.08);
    }
    .nav-tabs-ad {
        display: flex;
        gap: 8px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        margin-bottom: 24px;
        overflow-x: auto;
    }
    .nav-tab-item {
        padding: 10px 18px;
        font-size: 13px;
        font-weight: 700;
        color: #94a3b8;
        text-decoration: none;
        border-bottom: 2px solid transparent;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
    }
    .nav-tab-item:hover {
        color: #fff;
    }
    .nav-tab-item.active {
        color: #60a5fa;
        border-bottom-color: #3b82f6;
    }
    .badge-counter {
        padding: 2px 7px;
        border-radius: 100px;
        font-size: 11px;
        font-weight: 800;
    }
    .status-pill {
        padding: 4px 10px;
        border-radius: 100px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .status-pill.pending { background: rgba(245, 158, 11, 0.15); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.3); }
    .status-pill.active { background: rgba(16, 185, 129, 0.15); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3); }
    .status-pill.paused { background: rgba(148, 163, 184, 0.15); color: #94a3b8; border: 1px solid rgba(148, 163, 184, 0.3); }
    .status-pill.expired { background: rgba(100, 116, 139, 0.15); color: #64748b; border: 1px solid rgba(100, 116, 139, 0.3); }
    .status-pill.rejected { background: rgba(239, 68, 68, 0.15); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.3); }
</style>
@endsection

@section('content')
<div class="page-header" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px; margin-bottom: 24px;">
    <div>
        <h1 class="page-title" style="margin: 0; font-size: 24px; font-weight: 800; color: #fff;">
            <i class="fa-solid fa-rectangle-ad" style="color: #f59e0b; margin-right: 8px;"></i>
            User Advertisements &amp; Campaigns
        </h1>
        <p class="page-subtitle" style="margin: 4px 0 0; color: #94a3b8; font-size: 13.5px;">
            Review user-submitted ads, approve or reject campaigns, and set the live rotation interval.
        </p>
    </div>
    <div style="display: flex; gap: 10px; align-items: center;">
        <a href="{{ route('admin.ads.settings') }}" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 8px; padding: 9px 16px; border-radius: 10px; font-weight: 600; font-size: 13px;">
            <i class="fa-solid fa-sliders"></i> Rotation &amp; Pricing Settings
        </a>
    </div>
</div>

@if(session('success'))
    <div style="background: rgba(16, 185, 129, 0.15); border: 1px solid rgba(16, 185, 129, 0.3); color: #34d399; padding: 12px 18px; border-radius: 10px; margin-bottom: 20px; font-size: 13.5px;">
        <i class="fa-solid fa-circle-check mr-2"></i> {{ session('success') }}
    </div>
@endif

@if(session('info'))
    <div style="background: rgba(59, 130, 246, 0.15); border: 1px solid rgba(59, 130, 246, 0.3); color: #60a5fa; padding: 12px 18px; border-radius: 10px; margin-bottom: 20px; font-size: 13.5px;">
        <i class="fa-solid fa-circle-info mr-2"></i> {{ session('info') }}
    </div>
@endif

<!-- Stat Cards -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div class="ad-stat-card">
        <div class="ad-stat-icon" style="background: rgba(245, 158, 11, 0.15); color: #f59e0b;">
            <i class="fa-solid fa-hourglass-half"></i>
        </div>
        <div>
            <div style="font-size: 24px; font-weight: 900; color: #fff;">{{ $counts['pending'] }}</div>
            <div style="font-size: 12px; color: #94a3b8; font-weight: 600; text-transform: uppercase;">Pending Approval</div>
        </div>
    </div>

    <div class="ad-stat-card">
        <div class="ad-stat-icon" style="background: rgba(16, 185, 129, 0.15); color: #10b981;">
            <i class="fa-solid fa-bullhorn"></i>
        </div>
        <div>
            <div style="font-size: 24px; font-weight: 900; color: #fff;">{{ $counts['active'] }}</div>
            <div style="font-size: 12px; color: #94a3b8; font-weight: 600; text-transform: uppercase;">Active Live Ads</div>
        </div>
    </div>

    <div class="ad-stat-card">
        <div class="ad-stat-icon" style="background: rgba(59, 130, 246, 0.15); color: #3b82f6;">
            <i class="fa-solid fa-rotate"></i>
        </div>
        <div>
            <div style="font-size: 24px; font-weight: 900; color: #fff;">{{ $displaySeconds }}s</div>
            <div style="font-size: 12px; color: #94a3b8; font-weight: 600; text-transform: uppercase;">Time Frame Per Ad</div>
        </div>
    </div>

    <div class="ad-stat-card">
        <div class="ad-stat-icon" style="background: rgba(139, 92, 246, 0.15); color: #8b5cf6;">
            <i class="fa-solid fa-layer-group"></i>
        </div>
        <div>
            <div style="font-size: 24px; font-weight: 900; color: #fff;">{{ $counts['all'] }}</div>
            <div style="font-size: 12px; color: #94a3b8; font-weight: 600; text-transform: uppercase;">Total Campaigns</div>
        </div>
    </div>
</div>

<!-- Tabs & Search -->
<div style="background: #0f172a; border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 16px; padding: 20px;">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px; margin-bottom: 16px;">
        <div class="nav-tabs-ad" style="margin-bottom: 0;">
            <a href="{{ route('admin.ads.campaigns', ['status' => 'all']) }}" class="nav-tab-item {{ $status === 'all' ? 'active' : '' }}">
                All <span class="badge-counter" style="background: rgba(255,255,255,0.1); color: #fff;">{{ $counts['all'] }}</span>
            </a>
            <a href="{{ route('admin.ads.campaigns', ['status' => 'pending']) }}" class="nav-tab-item {{ $status === 'pending' ? 'active' : '' }}">
                Pending Review <span class="badge-counter" style="background: rgba(245, 158, 11, 0.2); color: #fbbf24;">{{ $counts['pending'] }}</span>
            </a>
            <a href="{{ route('admin.ads.campaigns', ['status' => 'active']) }}" class="nav-tab-item {{ $status === 'active' ? 'active' : '' }}">
                Active Live <span class="badge-counter" style="background: rgba(16, 185, 129, 0.2); color: #34d399;">{{ $counts['active'] }}</span>
            </a>
            <a href="{{ route('admin.ads.campaigns', ['status' => 'expired']) }}" class="nav-tab-item {{ $status === 'expired' ? 'active' : '' }}">
                Expired <span class="badge-counter" style="background: rgba(100, 116, 139, 0.2); color: #94a3b8;">{{ $counts['expired'] }}</span>
            </a>
            <a href="{{ route('admin.ads.campaigns', ['status' => 'rejected']) }}" class="nav-tab-item {{ $status === 'rejected' ? 'active' : '' }}">
                Rejected <span class="badge-counter" style="background: rgba(239, 68, 68, 0.2); color: #f87171;">{{ $counts['rejected'] }}</span>
            </a>
        </div>

        <form method="GET" action="{{ route('admin.ads.campaigns') }}" style="display: flex; gap: 8px;">
            <input type="hidden" name="status" value="{{ $status }}">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search advertiser, email, link..." style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.1); color: #fff; padding: 8px 14px; border-radius: 8px; font-size: 13px; outline: none; min-width: 220px;">
            <button type="submit" class="btn btn-primary" style="padding: 8px 14px; border-radius: 8px; font-size: 13px;">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>
        </form>
    </div>

    <!-- Campaigns Table -->
    <div style="overflow-x: auto;">
        <table class="ad-table">
            <thead>
                <tr>
                    <th>Ad Image</th>
                    <th>Advertiser</th>
                    <th>Destination Link</th>
                    <th>Duration &amp; Dates</th>
                    <th>Amount &amp; Payment</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($campaigns as $camp)
                    <tr>
                        <!-- Image -->
                        <td>
                            <img src="{{ $camp->image_url }}" alt="Ad Image" class="ad-thumb" onclick="previewAdModal('{{ $camp->image_url }}', '{{ addslashes($camp->advertiser_name) }}')">
                        </td>

                        <!-- Advertiser -->
                        <td>
                            <div style="font-weight: 700; color: #fff; margin-bottom: 2px;">{{ $camp->advertiser_name }}</div>
                            <div style="font-size: 12px; color: #60a5fa;"><i class="fa-solid fa-envelope mr-1"></i> {{ $camp->advertiser_email }}</div>
                            @if($camp->advertiser_phone)
                                <div style="font-size: 11.5px; color: #94a3b8;"><i class="fa-solid fa-phone mr-1"></i> {{ $camp->advertiser_phone }}</div>
                            @endif
                            @if($camp->user)
                                <span style="font-size: 10px; background: rgba(59, 130, 246, 0.12); color: #60a5fa; border: 1px solid rgba(59, 130, 246, 0.3); padding: 1px 6px; border-radius: 4px;">User #{{ $camp->user_id }}</span>
                            @else
                                <span style="font-size: 10px; background: rgba(245, 158, 11, 0.12); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.3); padding: 1px 6px; border-radius: 4px;">Guest</span>
                            @endif
                        </td>

                        <!-- Destination URL -->
                        <td>
                            <a href="{{ $camp->target_url }}" target="_blank" rel="noopener noreferrer" style="color: #60a5fa; text-decoration: underline; font-size: 12.5px; word-break: break-all; max-width: 200px; display: inline-block;">
                                {{ \Illuminate\Support\Str::limit($camp->target_url, 40) }}
                                <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 10px; margin-left: 4px;"></i>
                            </a>
                            <div style="font-size: 11px; color: #94a3b8; margin-top: 4px;">
                                Clicks: <strong style="color: #fff;">{{ $camp->clicks_count }}</strong>
                            </div>
                        </td>

                        <!-- Duration & Dates -->
                        <td>
                            <div style="font-weight: 700; color: #fff;">{{ $camp->duration_days }} Days</div>
                            @if($camp->status === 'approved')
                                <div style="font-size: 11.5px; color: #34d399;">
                                    <i class="fa-regular fa-calendar-check mr-1"></i> Live: {{ $camp->starts_at ? $camp->starts_at->format('M d, Y') : '-' }}
                                </div>
                                <div style="font-size: 11.5px; color: {{ $camp->days_remaining <= 2 ? '#f87171' : '#94a3b8' }};">
                                    Expires: {{ $camp->expires_at ? $camp->expires_at->format('M d, Y') : '-' }}
                                    @if($camp->days_remaining > 0)
                                        ({{ $camp->days_remaining }}d left)
                                    @else
                                        (Expired)
                                    @endif
                                </div>
                            @else
                                <span style="font-size: 11px; color: #94a3b8;">Requested on {{ $camp->created_at->format('M d, Y') }}</span>
                            @endif
                        </td>

                        <!-- Amount & Payment -->
                        <td>
                            <div style="font-weight: 800; color: #f59e0b; font-size: 14px;">{{ $camp->formatted_amount }}</div>
                            @if($camp->payment_status === 'paid')
                                <span style="font-size: 11px; color: #10b981; font-weight: 600;"><i class="fa-solid fa-circle-check mr-1"></i> Paid</span>
                            @else
                                <span style="font-size: 11px; color: #f59e0b; font-weight: 600;"><i class="fa-solid fa-clock mr-1"></i> Pending Payment</span>
                            @endif
                            @if($camp->payment_reference)
                                <div style="font-size: 10px; color: #64748b; font-family: monospace;">{{ $camp->payment_reference }}</div>
                            @endif
                        </td>

                        <!-- Status -->
                        <td>
                            @if($camp->status === 'pending_approval')
                                <span class="status-pill pending"><i class="fa-solid fa-clock"></i> Pending Review</span>
                            @elseif($camp->status === 'approved' && $camp->isCurrentlyActive())
                                <span class="status-pill active"><i class="fa-solid fa-circle-check"></i> Live Active</span>
                            @elseif($camp->status === 'approved' && $camp->expires_at && $camp->expires_at->isPast())
                                <span class="status-pill expired"><i class="fa-solid fa-calendar-xmark"></i> Expired</span>
                            @elseif($camp->status === 'paused')
                                <span class="status-pill paused"><i class="fa-solid fa-pause"></i> Paused</span>
                            @elseif($camp->status === 'rejected')
                                <span class="status-pill rejected" title="{{ $camp->rejection_reason }}"><i class="fa-solid fa-xmark"></i> Rejected</span>
                            @else
                                <span class="status-pill" style="background: rgba(255,255,255,0.05); color: #cbd5e1;">{{ $camp->status }}</span>
                            @endif
                        </td>

                        <!-- Actions -->
                        <td>
                            <div style="display: flex; gap: 6px; align-items: center; flex-wrap: wrap;">
                                @if($camp->status === 'pending_approval' || $camp->status === 'rejected')
                                    <form action="{{ route('admin.ads.campaigns.approve', $camp->id) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Approve this ad campaign? It will become active immediately for {{ $camp->duration_days }} days.');">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success" style="padding: 5px 10px; font-size: 11.5px; border-radius: 6px; font-weight: 700; background: #10b981; border: none; color: #fff;">
                                            <i class="fa-solid fa-check mr-1"></i> Approve
                                        </button>
                                    </form>
                                @endif

                                @if($camp->status === 'pending_approval')
                                    <button type="button" class="btn btn-sm btn-danger" onclick="openRejectModal({{ $camp->id }}, '{{ addslashes($camp->advertiser_name) }}')" style="padding: 5px 10px; font-size: 11.5px; border-radius: 6px; font-weight: 700; background: rgba(239, 68, 68, 0.2); border: 1px solid rgba(239, 68, 68, 0.4); color: #f87171;">
                                        <i class="fa-solid fa-xmark mr-1"></i> Reject
                                    </button>
                                @endif

                                @if($camp->status === 'approved' || $camp->status === 'paused')
                                    <form action="{{ route('admin.ads.campaigns.pause', $camp->id) }}" method="POST" style="margin: 0;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm" style="padding: 5px 10px; font-size: 11.5px; border-radius: 6px; font-weight: 600; background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.15); color: #cbd5e1;">
                                            @if($camp->status === 'approved')
                                                <i class="fa-solid fa-pause mr-1"></i> Pause
                                            @else
                                                <i class="fa-solid fa-play mr-1"></i> Resume
                                            @endif
                                        </button>
                                    </form>
                                @endif

                                <form action="{{ route('admin.ads.campaigns.delete', $camp->id) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Delete this ad campaign permanently?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm text-danger" style="background: transparent; border: none; padding: 5px 8px; cursor: pointer;" title="Delete">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 50px 20px; color: #94a3b8;">
                            <i class="fa-solid fa-rectangle-ad" style="font-size: 36px; color: #3b82f6; opacity: 0.5; margin-bottom: 12px; display: block;"></i>
                            <div style="font-size: 15px; font-weight: 700; color: #fff; margin-bottom: 4px;">No Ad Campaigns Found</div>
                            <p style="font-size: 13px; margin: 0;">When users or guests submit advertisements, they will show up here for your review and approval.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div style="margin-top: 20px; display: flex; justify-content: center;">
        {{ $campaigns->links() }}
    </div>
</div>

<!-- Image Lightbox Modal -->
<div id="imageLightboxModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.85); backdrop-filter: blur(8px); z-index: 999999; align-items: center; justify-content: center; padding: 20px;" onclick="closeImageLightbox()">
    <div style="max-width: 600px; width: 100%; background: #0f172a; border-radius: 16px; border: 1px solid rgba(255,255,255,0.15); overflow: hidden;" onclick="event.stopPropagation()">
        <div style="padding: 14px 18px; border-bottom: 1px solid rgba(255,255,255,0.08); display: flex; justify-content: space-between; align-items: center;">
            <h5 id="lightboxTitle" style="color: #fff; margin: 0; font-size: 15px; font-weight: 700;">Ad Preview</h5>
            <button type="button" onclick="closeImageLightbox()" style="background: none; border: none; color: #94a3b8; font-size: 22px; cursor: pointer;">&times;</button>
        </div>
        <div style="padding: 20px; text-align: center;">
            <img id="lightboxImage" src="" alt="Ad Full Preview" style="max-width: 100%; max-height: 420px; border-radius: 10px; object-fit: contain;">
        </div>
    </div>
</div>

<!-- Rejection Reason Modal -->
<div id="rejectionModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.85); backdrop-filter: blur(8px); z-index: 999999; align-items: center; justify-content: center; padding: 20px;">
    <div style="max-width: 480px; width: 100%; background: #0f172a; border-radius: 16px; border: 1px solid rgba(255,255,255,0.15); overflow: hidden;">
        <form id="rejectionForm" method="POST" action="">
            @csrf
            <div style="padding: 16px 20px; border-bottom: 1px solid rgba(255,255,255,0.08); display: flex; justify-content: space-between; align-items: center;">
                <h5 style="color: #fff; margin: 0; font-size: 16px; font-weight: 700;">Reject Ad Campaign</h5>
                <button type="button" onclick="closeRejectModal()" style="background: none; border: none; color: #94a3b8; font-size: 22px; cursor: pointer;">&times;</button>
            </div>
            <div style="padding: 20px;">
                <p style="color: #cbd5e1; font-size: 13px; margin-bottom: 12px;" id="rejectAdvertiserLabel">
                    Rejecting advertisement request.
                </p>
                <label style="font-size: 12px; font-weight: 700; color: #94a3b8; text-transform: uppercase; display: block; margin-bottom: 6px;">
                    Reason for Rejection (Optional)
                </label>
                <textarea name="rejection_reason" placeholder="e.g. Image violates policy, destination link is invalid, etc." style="width: 100%; min-height: 90px; background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.1); border-radius: 8px; color: #fff; padding: 10px; font-size: 13px; outline: none;"></textarea>
            </div>
            <div style="padding: 14px 20px; background: rgba(255,255,255,0.02); border-top: 1px solid rgba(255,255,255,0.08); display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" onclick="closeRejectModal()" class="btn btn-secondary" style="padding: 8px 16px; border-radius: 8px; font-size: 13px;">Cancel</button>
                <button type="submit" class="btn btn-danger" style="padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 700;">Confirm Rejection</button>
            </div>
        </form>
    </div>
</div>

<script>
function previewAdModal(imgUrl, title) {
    document.getElementById('lightboxImage').src = imgUrl;
    document.getElementById('lightboxTitle').innerText = title + ' - Ad Preview';
    var m = document.getElementById('imageLightboxModal');
    m.style.display = 'flex';
}

function closeImageLightbox() {
    document.getElementById('imageLightboxModal').style.display = 'none';
}

function openRejectModal(id, advertiserName) {
    var form = document.getElementById('rejectionForm');
    form.action = '/admin/ads/campaigns/' + id + '/reject';
    document.getElementById('rejectAdvertiserLabel').innerText = 'Rejecting ad request from ' + advertiserName + '.';
    document.getElementById('rejectionModal').style.display = 'flex';
}

function closeRejectModal() {
    document.getElementById('rejectionModal').style.display = 'none';
}
</script>
@endsection
