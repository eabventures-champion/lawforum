@extends('layouts.admin')

@section('title', 'Homepage Events & Gift Packages')

@section('styles')
<style>
    .page-header.ev-page-header {
        display: flex !important;
        flex-direction: column !important;
        align-items: flex-start !important;
        gap: 12px !important;
    }

    .ev-header-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        width: 100%;
    }

    .ev-panel {
        background: var(--card-bg);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 22px 24px;
        margin-bottom: 24px;
    }

    .ev-spotlight-grid {
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: 24px;
        align-items: center;
    }

    @media (max-width: 960px) {
        .ev-spotlight-grid {
            grid-template-columns: 1fr;
        }
    }

    .ev-preview-stage {
        border-radius: 16px;
        padding: 24px 16px;
        text-align: center;
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.14);
    }

    .ev-preview-circle {
        width: 82px;
        height: 82px;
        border-radius: 50%;
        margin: 0 auto 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid rgba(251, 191, 36, 0.6);
        box-shadow: 0 10px 28px rgba(0, 0, 0, 0.35), 0 0 22px rgba(245, 158, 11, 0.45);
    }

    /* Include keyframe animations for live admin preview */
    .lfevt-svg { display: block; overflow: visible; filter: drop-shadow(0 3px 5px rgba(0,0,0,0.35)); }
    .lfevt-box-group { transform-box: fill-box; transform-origin: 50% 100%; animation: lfevtBoxHop 2.8s ease-in-out infinite; }
    .lfevt-lid-group { transform-box: fill-box; transform-origin: 20% 100%; animation: lfevtLidBounce 2.8s ease-in-out infinite; }
    .lfevt-tree-group { transform-box: fill-box; transform-origin: 50% 95%; animation: lfevtTreeSway 3.6s ease-in-out infinite; }
    .lfevt-bell-left { transform-box: fill-box; transform-origin: 50% 8%; animation: lfevtBellSwingL 1.8s ease-in-out infinite; }
    .lfevt-bell-right { transform-box: fill-box; transform-origin: 50% 8%; animation: lfevtBellSwingR 1.8s ease-in-out infinite; }
    .lfevt-star-glow { transform-box: fill-box; transform-origin: 50% 50%; animation: lfevtStarPulse 2s ease-in-out infinite; }
    .lfevt-orn-1 { animation: lfevtTwinkle 1.4s ease-in-out infinite; }
    .lfevt-orn-2 { animation: lfevtTwinkle 1.9s ease-in-out 0.4s infinite; }
    .lfevt-orn-3 { animation: lfevtTwinkle 1.6s ease-in-out 0.8s infinite; }
    .lfevt-sp-1 { transform-box: fill-box; transform-origin: center; animation: lfevtSparkleFloat 2.4s ease-in-out infinite; }
    .lfevt-sp-2 { transform-box: fill-box; transform-origin: center; animation: lfevtSparkleFloat 2.4s ease-in-out 0.7s infinite; }
    .lfevt-sp-3 { transform-box: fill-box; transform-origin: center; animation: lfevtSparkleFloat 2.4s ease-in-out 1.3s infinite; }
    @keyframes lfevtBoxHop { 0%,60%,100% { transform: translateY(0); } 70% { transform: translateY(-2.5px) scale(1.03,0.98); } 80% { transform: translateY(0); } }
    @keyframes lfevtLidBounce { 0%,55%,100% { transform: translateY(0) rotate(0); } 68% { transform: translateY(-6px) rotate(-14deg); } 80% { transform: translateY(-2px) rotate(6deg); } }
    @keyframes lfevtTreeSway { 0%,100% { transform: rotate(-2.5deg); } 50% { transform: rotate(2.5deg); } }
    @keyframes lfevtBellSwingL { 0%,100% { transform: rotate(-12deg); } 50% { transform: rotate(10deg); } }
    @keyframes lfevtBellSwingR { 0%,100% { transform: rotate(12deg); } 50% { transform: rotate(-10deg); } }
    @keyframes lfevtStarPulse { 0%,100% { transform: scale(1); } 50% { transform: scale(1.22); } }
    @keyframes lfevtTwinkle { 0%,100% { opacity: 1; } 50% { opacity: 0.35; } }
    @keyframes lfevtSparkleFloat { 0% { transform: translateY(4px) scale(0.5); opacity: 0; } 45% { transform: translateY(-4px) scale(1.1); opacity: 1; } 100% { transform: translateY(-10px) scale(0.6); opacity: 0; } }

    .ev-btn {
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

    .ev-btn:hover { background: rgba(255, 255, 255, 0.1); color: #fff; }
    .ev-btn-primary {
        border: none;
        background: linear-gradient(135deg, #ef4444, #b91c1c);
        color: #fff;
        box-shadow: 0 4px 14px rgba(239, 68, 68, 0.3);
    }
    .ev-btn-primary:hover { filter: brightness(1.08); color: #fff; }
    .ev-btn-emerald {
        border: none;
        background: linear-gradient(135deg, #10b981, #059669);
        color: #fff;
    }
    .ev-btn-emerald:hover { filter: brightness(1.08); color: #fff; }

    .ev-icon-btn {
        width: 32px;
        height: 32px;
        padding: 0;
        justify-content: center;
        border-radius: 8px;
        font-size: 13px;
    }

    .ev-input {
        width: 100%;
        padding: 9px 12px;
        background: var(--bg-secondary);
        border: 1px solid var(--border-color);
        border-radius: 9px;
        color: #fff;
        font-size: 13px;
        outline: none;
    }
    .ev-input:focus { border-color: #f87171; }

    .ev-label {
        display: block;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--text-secondary);
        margin-bottom: 5px;
    }

    .ev-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 11px;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 999px;
        white-space: nowrap;
    }

    .ev-modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 1200;
        background: rgba(0, 0, 0, 0.68);
        backdrop-filter: blur(8px);
        align-items: center;
        justify-content: center;
        padding: 16px;
        overflow-y: auto;
    }

    .ev-modal-card {
        background: #111827;
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 16px;
        width: 620px;
        max-width: 100%;
        max-height: 92vh;
        overflow-y: auto;
        padding: 24px;
        box-shadow: 0 24px 48px rgba(0, 0, 0, 0.55);
    }
</style>
@endsection

@section('content')
<div class="page-header ev-page-header">
    <div style="width: 100%;">
        <h1 class="page-title" style="display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-gift" style="color: #f87171;"></i>
            Homepage Events &amp; Gift Packages
        </h1>
        <p class="page-subtitle">Manage the animated seasonal gift widget opposite Adwoa on the homepage (Christmas, New Year, Easter &amp; more) and upload the free downloadable PDF package.</p>
    </div>

    <div class="ev-header-bar">
        <a href="{{ url('/') }}" target="_blank" class="ev-btn">
            <i class="fa-solid fa-arrow-up-right-from-square"></i>
            <span>View Live Homepage</span>
        </a>
        <button type="button" class="ev-btn ev-btn-primary" onclick="openEventModal()">
            <i class="fa-solid fa-plus"></i>
            <span>Create New Event</span>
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
    <div class="ev-panel" style="border-color: rgba(245, 158, 11, 0.35); background: rgba(245, 158, 11, 0.08); color: #fde68a;">
        <i class="fa-solid fa-triangle-exclamation"></i>
        The <code>homepage_events</code> table has not been migrated yet. Run <code>php artisan migrate</code>.
    </div>
@endif

<!-- KPI Strip -->
<div class="grid-stats" style="grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); margin-bottom: 24px;">
    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-title">Active Homepage Event</span>
            <div class="stat-icon" style="color: #f87171;"><i class="fa-solid fa-gift"></i></div>
        </div>
        <div class="stat-value" style="font-size: 20px;">
            {{ $activeEvent ? $activeEvent->title : 'None Active' }}
        </div>
        <div style="font-size: 11.5px; color: var(--text-secondary);">
            @if($activeEvent)
                Theme: {{ $activeEvent->themeConfig()['name'] }}
            @else
                Hidden from homepage
            @endif
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-title">Active PDF Package</span>
            <div class="stat-icon" style="color: {{ ($activeEvent && $activeEvent->hasPdfFile()) ? '#10b981' : '#f59e0b' }};"><i class="fa-solid fa-file-pdf"></i></div>
        </div>
        <div class="stat-value" style="font-size: 20px; color: {{ ($activeEvent && $activeEvent->hasPdfFile()) ? '#34d399' : '#fcd34d' }};">
            {{ ($activeEvent && $activeEvent->hasPdfFile()) ? 'Ready to Claim' : 'PDF Missing' }}
        </div>
        <div style="font-size: 11.5px; color: var(--text-secondary);">
            {{ ($activeEvent && $activeEvent->hasPdfFile()) ? ($activeEvent->file_name . ' · ' . $activeEvent->formattedFileSize()) : 'Upload a PDF below to activate downloads' }}
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-title">Total Free Downloads</span>
            <div class="stat-icon" style="color: #22d3ee;"><i class="fa-solid fa-download"></i></div>
        </div>
        <div class="stat-value">{{ number_format($totalDownloads) }}</div>
        <div style="font-size: 11.5px; color: var(--text-secondary);">
            <span style="color: #6ee7b7; font-weight: 600;">{{ number_format($totalUniqueDownloads ?? 0) }} unique</span>
            &middot;
            <span style="color: {{ ($totalRepeatDownloads ?? 0) > 0 ? '#fcd34d' : 'var(--text-secondary)' }}; font-weight: 600;">{{ number_format($totalRepeatDownloads ?? 0) }} repeat</span>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-title">Saved Events</span>
            <div class="stat-icon" style="color: #a78bfa;"><i class="fa-solid fa-calendar-check"></i></div>
        </div>
        <div class="stat-value">{{ $totalEvents }}</div>
        <div style="font-size: 11.5px; color: var(--text-secondary);">
            @if(!empty($upcomingScheduledEvent) && (!$activeEvent || $upcomingScheduledEvent->id !== $activeEvent->id))
                <span style="color: #7dd3fc;">Next auto-live: {{ $upcomingScheduledEvent->title }} ({{ $upcomingScheduledEvent->starts_at->format('M j, Y') }})</span>
            @else
                Christmas, New Year, Easter &amp; more
            @endif
        </div>
    </div>
</div>

<!-- Active Event Spotlight & Quick PDF Upload -->
@if($activeEvent)
    @php $spotTheme = $activeEvent->themeConfig(); @endphp
    <div class="ev-panel" style="border-color: {{ $spotTheme['border'] }};">
        <div class="ev-spotlight-grid">
            <div class="ev-preview-stage" style="background: {{ $spotTheme['hero_gradient'] }};">
                <div style="font-size: 10px; font-weight: 800; letter-spacing: 0.06em; text-transform: uppercase; color: {{ $spotTheme['accent_soft'] }}; margin-bottom: 10px;">
                    Live Widget Preview
                </div>
                <div class="ev-preview-circle" style="background: {{ $spotTheme['gradient'] }};">
                    @include('partials._homepage_event_svg', ['theme' => $activeEvent->theme, 'size' => 62, 'uid' => 'adm_spot'])
                </div>
                <div style="display: inline-block; background: #0f172a; color: {{ $spotTheme['accent_soft'] }}; border: 1px solid {{ $spotTheme['border'] }}; font-size: 10px; font-weight: 800; padding: 2px 9px; border-radius: 999px; letter-spacing: 0.05em;">
                    {{ $activeEvent->badge_label ?: 'FREE GIFT' }}
                </div>
                <div style="font-size: 12px; color: #f8fafc; font-weight: 700; margin-top: 8px;">{{ $activeEvent->teaser_title }}</div>
                <div style="font-size: 11px; color: #cbd5e1; margin-top: 2px;">{{ $activeEvent->teaser_text }}</div>
            </div>

            <div>
                @php $spotStatus = $activeEvent->lifecycleStatus(); @endphp
                <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap; margin-bottom: 6px;">
                    <h2 style="margin: 0; font-size: 18px; font-weight: 700; color: #fff;">{{ $activeEvent->title }}</h2>
                    <span class="ev-pill" style="background: {{ $spotStatus['bg'] }}; color: {{ $spotStatus['color'] }}; border: 1px solid {{ $spotStatus['border'] }};">
                        <i class="fa-solid fa-circle-dot"></i> {{ $spotStatus['label'] }}
                    </span>
                    <span class="ev-pill" style="background: rgba(255,255,255,0.06); color: #e2e8f0; border: 1px solid rgba(255,255,255,0.12);">
                        <i class="fa-regular fa-calendar"></i>
                        {{ $activeEvent->starts_at ? $activeEvent->starts_at->format('M j, Y') : 'Any' }} &ndash; {{ $activeEvent->ends_at ? $activeEvent->ends_at->format('M j, Y') : 'No limit' }}
                        &middot; <strong style="color: #67e8f9;">{{ $activeEvent->durationSummary() }}</strong>
                    </span>
                </div>
                <p style="font-size: 13px; color: var(--text-secondary); margin: 0 0 14px; line-height: 1.55;">
                    {{ $activeEvent->description }}
                </p>

                <!-- Quick Visibility Duration Form -->
                <div style="background: rgba(15, 23, 42, 0.55); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 12px; padding: 13px 16px; margin-bottom: 12px;">
                    <div style="font-size: 12.5px; font-weight: 700; color: #fff; margin-bottom: 8px; display: flex; align-items: center; gap: 7px;">
                        <i class="fa-regular fa-clock" style="color: #38bdf8;"></i>
                        Homepage Visibility Duration (Auto-Expires After End Date)
                    </div>
                    <form action="{{ route('admin.homepage-events.update', $activeEvent->id) }}" method="POST" style="display: flex; gap: 10px; flex-wrap: wrap; align-items: flex-end;">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="quick_duration_update" value="1">
                        <div style="flex: 1; min-width: 150px;">
                            <label class="ev-label" style="margin-bottom: 4px;">Start Date</label>
                            <input type="date" name="starts_at" required value="{{ $activeEvent->starts_at ? $activeEvent->starts_at->format('Y-m-d') : '' }}" class="ev-input" style="padding: 7px 10px;">
                        </div>
                        <div style="flex: 1; min-width: 150px;">
                            <label class="ev-label" style="margin-bottom: 4px;">Expiration End Date</label>
                            <input type="date" name="ends_at" required value="{{ $activeEvent->ends_at ? $activeEvent->ends_at->format('Y-m-d') : '' }}" class="ev-input" style="padding: 7px 10px;">
                        </div>
                        <button type="submit" class="ev-btn" style="padding: 8px 14px; border-color: rgba(56,189,248,0.4); color: #7dd3fc;">
                            <i class="fa-solid fa-floppy-disk"></i>
                            <span>Update Duration</span>
                        </button>
                    </form>
                </div>

                <!-- Quick PDF Upload Form -->
                <div style="background: rgba(15, 23, 42, 0.65); border: 1px solid rgba(255, 255, 255, 0.09); border-radius: 12px; padding: 16px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; margin-bottom: 10px;">
                        <strong style="font-size: 13px; color: #fff;">
                            <i class="fa-solid fa-file-arrow-up" style="color: #f87171;"></i>
                            {{ $activeEvent->hasPdfFile() ? 'Replace Free Gift PDF Package' : 'Upload Free Gift PDF Package' }}
                        </strong>
                        @if($activeEvent->hasPdfFile())
                            <a href="{{ route('admin.homepage-events.preview', $activeEvent->id) }}" target="_blank" style="font-size: 12px; color: #38bdf8; text-decoration: none; font-weight: 600;">
                                <i class="fa-solid fa-eye"></i> Preview Current PDF ({{ $activeEvent->formattedFileSize() }})
                            </a>
                        @endif
                    </div>

                    <form id="quick-pdf-upload-form" action="{{ route('admin.homepage-events.update', $activeEvent->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="quick_pdf_upload" value="1">
                        <input type="hidden" name="uploaded_pdf_token" id="quick_uploaded_pdf_token" value="">
                        <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
                            <input type="file" name="pdf_file" id="quick_pdf_file" accept="application/pdf,.pdf" class="ev-input" style="flex: 1; min-width: 220px; padding: 7px 10px;">
                            <button type="submit" id="quick_pdf_submit_btn" class="ev-btn ev-btn-emerald">
                                <i class="fa-solid fa-upload"></i>
                                <span>{{ $activeEvent->hasPdfFile() ? 'Replace PDF' : 'Upload PDF Package' }}</span>
                            </button>
                        </div>
                        <div id="quick_upload_progress_wrap" style="display: none; margin-top: 10px;">
                            <div style="display: flex; justify-content: space-between; font-size: 11.5px; color: #67e8f9; margin-bottom: 4px;">
                                <span id="quick_upload_status">Uploading PDF...</span>
                                <span id="quick_upload_pct">0%</span>
                            </div>
                            <div style="width: 100%; height: 7px; border-radius: 999px; background: rgba(255,255,255,0.08); overflow: hidden;">
                                <div id="quick_upload_bar" style="width: 0%; height: 100%; background: linear-gradient(90deg, #06b6d4, #10b981); transition: width 0.15s ease;"></div>
                            </div>
                        </div>
                        <div id="quick_upload_error" style="display: none; margin-top: 8px; font-size: 12px; color: #fca5a5;"></div>
                    </form>
                    <div style="font-size: 11px; color: var(--text-secondary); margin-top: 8px;">
                        Accepts PDF files up to 20 MB (auto-uploaded in chunks so large PDFs never hit server POST limits).
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif

<!-- All Events Table -->
<div class="card-table" style="width: 100%; margin-bottom: 40px;">
    <div class="table-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; padding: 20px 24px;">
        <div>
            <h3 style="margin: 0; font-size: 16px; font-weight: 700; color: #fff;">All Seasonal Events</h3>
            <p style="margin: 3px 0 0 0; font-size: 12.5px; color: var(--text-secondary);">Schedule Christmas, New Year, Easter &amp; more in advance &mdash; each event automatically activates on its Start Date and expires after its End Date.</p>
        </div>
    </div>

    <div style="overflow-x: auto; width: 100%;">
        <table class="custom-table" style="width: 100%; min-width: 680px;">
            <thead>
                <tr>
                    <th style="padding-left: 24px;">Event</th>
                    <th>Theme / Status</th>
                    <th>Gift PDF Package</th>
                    <th>Downloads</th>
                    <th>Schedule</th>
                    <th style="text-align: right; padding-right: 24px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($events as $evt)
                    @php
                        $tc = $evt->themeConfig();
                        $evtPayload = [
                            'id' => $evt->id,
                            'title' => $evt->title,
                            'theme' => $evt->theme,
                            'badge_label' => $evt->badge_label,
                            'teaser_title' => $evt->teaser_title,
                            'teaser_text' => $evt->teaser_text,
                            'description' => $evt->description,
                            'cta_label' => $evt->cta_label,
                            'starts_at' => $evt->starts_at ? $evt->starts_at->format('Y-m-d') : '',
                            'ends_at' => $evt->ends_at ? $evt->ends_at->format('Y-m-d') : '',
                            'is_active' => (bool) $evt->is_active,
                            'has_pdf' => $evt->hasPdfFile(),
                            'file_name' => $evt->file_name,
                        ];
                    @endphp
                    <tr>
                        <td style="padding-left: 24px;">
                            <div style="font-weight: 700; color: #fff; font-size: 14px;">{{ $evt->title }}</div>
                            <div style="font-size: 11.5px; color: var(--text-secondary); margin-top: 2px;">{{ $evt->badge_label }} &middot; {{ $evt->teaser_title }}</div>
                        </td>
                        <td>
                            @php $lc = $evt->lifecycleStatus(); @endphp
                            <div style="display: flex; flex-direction: column; align-items: flex-start; gap: 6px;">
                                <span class="ev-pill" style="background: rgba(255,255,255,0.06); color: {{ $tc['accent_soft'] }}; border: 1px solid {{ $tc['border'] }};">
                                    <i class="{{ $tc['icon'] }}" style="color: {{ $tc['accent'] }};"></i>
                                    {{ $tc['name'] }}
                                </span>
                                <span class="ev-pill" style="background: {{ $lc['bg'] }}; color: {{ $lc['color'] }}; border: 1px solid {{ $lc['border'] }};">
                                    {{ $lc['label'] }}
                                </span>
                            </div>
                        </td>
                        <td>
                            @if($evt->hasPdfFile())
                                <div style="display: flex; align-items: center; gap: 7px;">
                                    <i class="fa-solid fa-file-pdf" style="color: #f87171;"></i>
                                    <a href="{{ route('admin.homepage-events.preview', $evt->id) }}" target="_blank" style="color: #67e8f9; text-decoration: none; font-size: 12.5px; font-weight: 600;">
                                        {{ \Illuminate\Support\Str::limit($evt->file_name ?: $evt->downloadFilename(), 28) }}
                                    </a>
                                </div>
                                <div style="font-size: 11px; color: var(--text-secondary); margin-top: 2px;">{{ $evt->formattedFileSize() }}</div>
                            @else
                                <span class="ev-pill" style="background: rgba(245,158,11,0.14); color: #fcd34d; border: 1px solid rgba(245,158,11,0.3);">
                                    No PDF uploaded
                                </span>
                            @endif
                        </td>
                        <td>
                            @php
                                $dlStat = $eventDownloadStats[$evt->id] ?? ['tracked_total' => 0, 'unique_visitors' => 0, 'repeat_downloads' => 0];
                                $preTrackCount = max(0, (int) $evt->downloads_count - (int) $dlStat['tracked_total']);
                            @endphp
                            <strong style="color: #e2e8f0; font-size: 14px;">{{ number_format($evt->downloads_count) }}</strong>
                            @if($dlStat['tracked_total'] > 0)
                                <div style="display: flex; flex-direction: column; align-items: flex-start; gap: 3px; margin-top: 4px;">
                                    <span style="font-size: 10.5px; font-weight: 700; color: #6ee7b7; background: rgba(16,185,129,0.14); border: 1px solid rgba(16,185,129,0.28); padding: 1px 6px; border-radius: 999px; white-space: nowrap;">
                                        {{ number_format($dlStat['unique_visitors']) }} unique
                                    </span>
                                    <span style="font-size: 10.5px; font-weight: 700; color: {{ $dlStat['repeat_downloads'] > 0 ? '#fcd34d' : '#94a3b8' }}; background: {{ $dlStat['repeat_downloads'] > 0 ? 'rgba(245,158,11,0.14)' : 'rgba(148,163,184,0.12)' }}; border: 1px solid {{ $dlStat['repeat_downloads'] > 0 ? 'rgba(245,158,11,0.28)' : 'rgba(148,163,184,0.22)' }}; padding: 1px 6px; border-radius: 999px; white-space: nowrap;">
                                        {{ number_format($dlStat['repeat_downloads']) }} repeat
                                    </span>
                                </div>
                                @if($preTrackCount > 0)
                                    <div style="font-size: 10px; color: var(--text-secondary); margin-top: 3px;" title="Downloads recorded before unique visitor tracking was enabled">
                                        +{{ $preTrackCount }} prior
                                    </div>
                                @endif
                            @elseif($evt->downloads_count > 0)
                                <div style="font-size: 10.5px; color: var(--text-secondary); margin-top: 2px;" title="Downloads recorded before unique visitor tracking was enabled">
                                    Before tracking
                                </div>
                            @endif
                        </td>
                        <td>
                            @if($evt->starts_at || $evt->ends_at)
                                <div style="font-size: 12px; color: #e2e8f0; font-weight: 600;">
                                    {{ $evt->starts_at ? $evt->starts_at->format('M j, Y') : 'Any' }}
                                    &rarr;
                                    {{ $evt->ends_at ? $evt->ends_at->format('M j, Y') : 'No limit' }}
                                </div>
                                <div style="font-size: 11px; color: {{ $evt->isExpired() ? '#fca5a5' : ($evt->isScheduled() ? '#7dd3fc' : '#67e8f9') }}; margin-top: 2px;">
                                    {{ $evt->durationSummary() }}
                                </div>
                            @else
                                <span style="font-size: 12px; color: #fcd34d;">No duration set</span>
                            @endif
                        </td>
                        <td style="text-align: right; padding-right: 24px; white-space: nowrap;">
                            <div style="display: inline-flex; align-items: center; gap: 6px;">
                                <form action="{{ route('admin.homepage-events.toggle', $evt->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="ev-btn ev-icon-btn" title="{{ $evt->is_active ? 'Pause event' : 'Enable auto-activation on schedule' }}" aria-label="{{ $evt->is_active ? 'Pause event' : 'Enable auto-activation on schedule' }}">
                                        <i class="fa-solid {{ $evt->is_active ? 'fa-eye-slash' : 'fa-play' }}"></i>
                                    </button>
                                </form>
                                <button type="button" class="ev-btn ev-icon-btn" title="Edit event" aria-label="Edit event" onclick='openEventModal(@json($evtPayload))'>
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>
                                <form action="{{ route('admin.homepage-events.destroy', $evt->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Delete event &quot;{{ addslashes($evt->title) }}&quot; and its uploaded PDF?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="ev-btn ev-icon-btn" title="Delete event" aria-label="Delete event" style="border-color: rgba(239,68,68,0.3); color: #fca5a5;">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 48px 20px; color: var(--text-secondary);">
                            No homepage events created yet. Click <strong>Create New Event</strong> to add Christmas, New Year, or Easter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Visitor Download Breakdown (Unique vs. Repeat) -->
<div class="card-table" style="width: 100%; margin-bottom: 40px;">
    <div class="table-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; padding: 20px 24px;">
        <div>
            <h3 style="margin: 0; font-size: 16px; font-weight: 700; color: #fff; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-users-viewfinder" style="color: #22d3ee;"></i>
                Visitor Download Breakdown
            </h3>
            <p style="margin: 3px 0 0 0; font-size: 12.5px; color: var(--text-secondary);">
                See whether downloads come from unique people or the same person downloading multiple times. (Tracked by user account for members, cookie + IP for guests.)
            </p>
        </div>
        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
            <span class="ev-pill" style="background: rgba(16,185,129,0.16); color: #6ee7b7; border: 1px solid rgba(16,185,129,0.32);">
                {{ number_format($totalUniqueDownloads ?? 0) }} Unique
            </span>
            <span class="ev-pill" style="background: rgba(245,158,11,0.16); color: #fcd34d; border: 1px solid rgba(245,158,11,0.32);">
                {{ number_format($totalRepeatDownloads ?? 0) }} Repeat
            </span>
        </div>
    </div>

    <div style="overflow-x: auto; width: 100%;">
        <table class="custom-table" style="width: 100%; min-width: 680px;">
            <thead>
                <tr>
                    <th style="padding-left: 24px;">Visitor</th>
                    <th>Event</th>
                    <th>Download Count</th>
                    <th>First Download</th>
                    <th style="padding-right: 24px;">Latest Download</th>
                </tr>
            </thead>
            <tbody>
                @forelse($visitorBreakdown as $vb)
                    <tr>
                        <td style="padding-left: 24px;">
                            <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                <i class="fa-solid {{ $vb['is_member'] ? 'fa-user-check' : 'fa-user-secret' }}" style="color: {{ $vb['is_member'] ? '#34d399' : '#94a3b8' }}; font-size: 12px;"></i>
                                <span style="font-weight: 600; color: #fff; font-size: 13px;">{{ $vb['visitor_label'] }}</span>
                                <span style="font-size: 10px; padding: 1px 6px; border-radius: 5px; background: rgba(255,255,255,0.06); color: #cbd5e1; text-transform: capitalize;">
                                    {{ $vb['device_type'] }}
                                </span>
                            </div>
                            <div style="font-size: 11px; color: var(--text-secondary); margin-top: 2px;">{{ $vb['visitor_sub'] }}</div>
                        </td>
                        <td>
                            <span style="font-size: 12.5px; color: #e2e8f0; font-weight: 500;">{{ $vb['event_title'] }}</span>
                        </td>
                        <td>
                            @if($vb['is_repeat_visitor'])
                                <span class="ev-pill" style="background: rgba(245,158,11,0.16); color: #fcd34d; border: 1px solid rgba(245,158,11,0.32);">
                                    {{ $vb['download_count'] }}&times; Repeat
                                </span>
                            @else
                                <span class="ev-pill" style="background: rgba(16,185,129,0.16); color: #6ee7b7; border: 1px solid rgba(16,185,129,0.32);">
                                    1&times; Unique
                                </span>
                            @endif
                        </td>
                        <td style="font-size: 12px; color: #cbd5e1;">
                            {{ $vb['first_downloaded_at'] ? $vb['first_downloaded_at']->format('M j, Y g:i A') : '—' }}
                        </td>
                        <td style="font-size: 12px; color: #cbd5e1; padding-right: 24px;">
                            {{ $vb['last_downloaded_at'] ? $vb['last_downloaded_at']->format('M j, Y g:i A') : '—' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 34px 20px; color: var(--text-secondary); font-size: 13px;">
                            No tracked downloads yet. New downloads will appear here automatically with unique vs. repeat classification.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Create / Edit Event Modal -->
<div class="ev-modal-overlay" id="event-modal">
    <div class="ev-modal-card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; padding-bottom: 12px; border-bottom: 1px solid rgba(255,255,255,0.08);">
            <h3 id="event-modal-title" style="margin: 0; font-size: 17px; font-weight: 700; color: #fff; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-gift" style="color: #f87171;"></i>
                <span>Create Seasonal Event</span>
            </h3>
            <button type="button" onclick="closeEventModal()" style="background: transparent; border: none; color: var(--text-secondary); font-size: 22px; cursor: pointer; line-height: 1;">&times;</button>
        </div>

        <form id="event-modal-form" method="POST" action="{{ route('admin.homepage-events.store') }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="_method" id="ev_method" value="POST">

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 12px;">
                <div>
                    <label class="ev-label">Event Theme</label>
                    <select name="theme" id="ev_theme" class="ev-input" required>
                        @foreach($themes as $tKey => $tCfg)
                            <option value="{{ $tKey }}">{{ $tCfg['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="ev-label">Badge Label (Under Icon)</label>
                    <input type="text" name="badge_label" id="ev_badge_label" class="ev-input" maxlength="40" placeholder="FREE GIFT">
                </div>
            </div>

            <div style="margin-bottom: 12px;">
                <label class="ev-label">Event Title</label>
                <input type="text" name="title" id="ev_title" class="ev-input" maxlength="160" required placeholder="e.g. New Year Legal Starter Kit">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 12px;">
                <div>
                    <label class="ev-label">Teaser Heading</label>
                    <input type="text" name="teaser_title" id="ev_teaser_title" class="ev-input" maxlength="80" placeholder="Merry Christmas!">
                </div>
                <div>
                    <label class="ev-label">CTA Button Label</label>
                    <input type="text" name="cta_label" id="ev_cta_label" class="ev-input" maxlength="80" placeholder="Download Free Gift (PDF)">
                </div>
            </div>

            <div style="margin-bottom: 12px;">
                <label class="ev-label">Teaser Bubble Message</label>
                <input type="text" name="teaser_text" id="ev_teaser_text" class="ev-input" maxlength="180" placeholder="Unwrap your free Christmas legal package!">
            </div>

            <div style="margin-bottom: 12px;">
                <label class="ev-label">Modal Description</label>
                <textarea name="description" id="ev_description" class="ev-input" rows="3" maxlength="2000" placeholder="Describe what visitors get inside the free PDF package..."></textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 6px;">
                <div>
                    <label class="ev-label">Display Start Date *</label>
                    <input type="date" name="starts_at" id="ev_starts_at" class="ev-input" required>
                </div>
                <div>
                    <label class="ev-label">Expiration End Date *</label>
                    <input type="date" name="ends_at" id="ev_ends_at" class="ev-input" required>
                </div>
            </div>
            <div style="font-size: 11px; color: var(--text-secondary); margin-bottom: 12px;">
                Event shows on the homepage during this window and automatically disappears after the expiration date.
            </div>

            <div style="margin-bottom: 14px;">
                <label class="ev-label">Gift Package PDF (Optional — max 20 MB)</label>
                <input type="hidden" name="uploaded_pdf_token" id="ev_uploaded_pdf_token" value="">
                <input type="file" name="pdf_file" id="ev_pdf_file" accept="application/pdf,.pdf" class="ev-input" style="padding: 7px 10px;">
                <div id="ev_upload_progress_wrap" style="display: none; margin-top: 10px;">
                    <div style="display: flex; justify-content: space-between; font-size: 11.5px; color: #67e8f9; margin-bottom: 4px;">
                        <span id="ev_upload_status">Uploading PDF...</span>
                        <span id="ev_upload_pct">0%</span>
                    </div>
                    <div style="width: 100%; height: 7px; border-radius: 999px; background: rgba(255,255,255,0.08); overflow: hidden;">
                        <div id="ev_upload_bar" style="width: 0%; height: 100%; background: linear-gradient(90deg, #06b6d4, #10b981); transition: width 0.15s ease;"></div>
                    </div>
                </div>
                <div id="ev_upload_error" style="display: none; margin-top: 6px; font-size: 12px; color: #fca5a5;"></div>
                <div id="ev_current_pdf_wrap" style="display: none; margin-top: 8px; font-size: 12px; color: #cbd5e1;">
                    Current file: <strong id="ev_current_pdf_name" style="color: #67e8f9;"></strong>
                    <label style="margin-left: 12px; color: #fca5a5; cursor: pointer;">
                        <input type="checkbox" name="remove_pdf" value="1"> Remove PDF
                    </label>
                </div>
            </div>

            <label style="display: flex; align-items: flex-start; gap: 9px; font-size: 13px; color: #e2e8f0; margin-bottom: 18px; cursor: pointer;">
                <input type="checkbox" name="is_active" id="ev_is_active" value="1" checked style="margin-top: 2px;">
                <span>
                    <strong>Auto-activate on homepage during its schedule</strong>
                    <span style="display: block; font-size: 11.5px; color: var(--text-secondary); margin-top: 2px;">Non-overlapping events stay scheduled and automatically go live on their start date.</span>
                </span>
            </label>

            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" class="ev-btn" onclick="closeEventModal()">Cancel</button>
                <button type="submit" id="ev_submit_btn" class="ev-btn ev-btn-emerald">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Save Event</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const evThemes = @json($themes);
    const evStoreUrl = @json(route('admin.homepage-events.store'));
    const evUpdateUrlTemplate = @json(route('admin.homepage-events.update', ['event' => '__ID__']));
    const evChunkUploadUrl = @json(route('admin.homepage-events.upload-chunk'));
    const evCsrfToken = @json(csrf_token());
    const evMaxPdfBytes = 20 * 1024 * 1024;
    const evChunkSize = 1024 * 1024; // 1 MB chunks bypass server post_max_size=8M
    let evIsCreating = true;

    async function uploadPdfInChunks(file, onProgress) {
        const uploadId = 'evt_' + Date.now() + '_' + Math.random().toString(36).slice(2, 12);
        const totalChunks = Math.ceil(file.size / evChunkSize);

        let finalResult = null;
        for (let i = 0; i < totalChunks; i++) {
            const start = i * evChunkSize;
            const end = Math.min(file.size, start + evChunkSize);
            const slice = file.slice(start, end);

            const fd = new FormData();
            fd.append('_token', evCsrfToken);
            fd.append('upload_id', uploadId);
            fd.append('chunk_index', String(i));
            fd.append('total_chunks', String(totalChunks));
            fd.append('file_name', file.name);
            fd.append('total_size', String(file.size));
            fd.append('chunk', slice, file.name + '.part');

            const resp = await fetch(evChunkUploadUrl, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': evCsrfToken,
                },
                body: fd,
            });

            let payload = {};
            try { payload = await resp.json(); } catch (e) {}

            if (!resp.ok) {
                throw new Error(payload.message || ('Upload failed (HTTP ' + resp.status + ').'));
            }

            const pct = Math.round(((i + 1) / totalChunks) * 100);
            onProgress(pct, i + 1, totalChunks);
            if (payload.complete) {
                finalResult = payload;
            }
        }

        if (!finalResult || !finalResult.upload_token) {
            throw new Error('Upload finished without a confirmation token. Please try again.');
        }

        return finalResult;
    }

    function bindChunkedPdfForm(opts) {
        const form = document.getElementById(opts.formId);
        const fileInput = document.getElementById(opts.fileInputId);
        const tokenInput = document.getElementById(opts.tokenInputId);
        const submitBtn = document.getElementById(opts.submitBtnId);
        const progressWrap = document.getElementById(opts.progressWrapId);
        const statusEl = document.getElementById(opts.statusId);
        const pctEl = document.getElementById(opts.pctId);
        const barEl = document.getElementById(opts.barId);
        const errorEl = document.getElementById(opts.errorId);

        if (!form || !fileInput || !tokenInput) return;

        let uploading = false;

        form.addEventListener('submit', async function (e) {
            if (tokenInput.value) {
                return;
            }

            const file = fileInput.files && fileInput.files[0];
            if (!file) {
                if (opts.requireFile) {
                    e.preventDefault();
                    errorEl.textContent = 'Please select a PDF file (up to 20 MB) to upload.';
                    errorEl.style.display = 'block';
                }
                return;
            }

            e.preventDefault();
            if (uploading) return;

            errorEl.style.display = 'none';
            errorEl.textContent = '';

            if (!file.name.toLowerCase().endsWith('.pdf')) {
                errorEl.textContent = 'Only PDF (.pdf) files are allowed.';
                errorEl.style.display = 'block';
                return;
            }
            if (file.size > evMaxPdfBytes) {
                const mb = (file.size / (1024 * 1024)).toFixed(2);
                errorEl.textContent = `This PDF is ${mb} MB, which exceeds the 20 MB maximum limit.`;
                errorEl.style.display = 'block';
                return;
            }

            uploading = true;
            if (submitBtn) submitBtn.disabled = true;
            progressWrap.style.display = 'block';
            barEl.style.width = '0%';
            pctEl.textContent = '0%';
            statusEl.textContent = 'Uploading ' + file.name + '...';

            try {
                const result = await uploadPdfInChunks(file, function (pct, done, total) {
                    barEl.style.width = pct + '%';
                    pctEl.textContent = pct + '%';
                    statusEl.textContent = `Uploading chunk ${done} of ${total}...`;
                });
                tokenInput.value = result.upload_token;
                fileInput.value = '';
                statusEl.textContent = 'Finalizing and saving event...';
                form.submit();
            } catch (err) {
                uploading = false;
                if (submitBtn) submitBtn.disabled = false;
                progressWrap.style.display = 'none';
                errorEl.textContent = err.message || 'Upload failed. Please try again.';
                errorEl.style.display = 'block';
            }
        });
    }

    function applyThemeDefaults(themeKey) {
        const cfg = evThemes[themeKey];
        if (!cfg) return;
        document.getElementById('ev_title').value = cfg.default_title || '';
        document.getElementById('ev_badge_label').value = cfg.default_badge || '';
        document.getElementById('ev_teaser_title').value = cfg.default_teaser_title || '';
        document.getElementById('ev_teaser_text').value = cfg.default_teaser_text || '';
        document.getElementById('ev_description').value = cfg.default_description || '';
        document.getElementById('ev_cta_label').value = cfg.default_cta || '';
    }

    function openEventModal(existing = null) {
        const modal = document.getElementById('event-modal');
        const form = document.getElementById('event-modal-form');
        const methodEl = document.getElementById('ev_method');
        const titleEl = document.getElementById('event-modal-title');
        const currentPdfWrap = document.getElementById('ev_current_pdf_wrap');
        const currentPdfName = document.getElementById('ev_current_pdf_name');
        document.getElementById('ev_pdf_file').value = '';
        document.getElementById('ev_uploaded_pdf_token').value = '';
        document.getElementById('ev_upload_progress_wrap').style.display = 'none';
        document.getElementById('ev_upload_error').style.display = 'none';
        document.getElementById('ev_submit_btn').disabled = false;

        if (existing) {
            evIsCreating = false;
            form.action = evUpdateUrlTemplate.replace('__ID__', existing.id);
            methodEl.value = 'PUT';
            titleEl.innerHTML = '<i class="fa-solid fa-pen-to-square" style="color: #f87171;"></i><span>Edit Seasonal Event</span>';
            document.getElementById('ev_theme').value = existing.theme || 'christmas';
            document.getElementById('ev_title').value = existing.title || '';
            document.getElementById('ev_badge_label').value = existing.badge_label || '';
            document.getElementById('ev_teaser_title').value = existing.teaser_title || '';
            document.getElementById('ev_teaser_text').value = existing.teaser_text || '';
            document.getElementById('ev_description').value = existing.description || '';
            document.getElementById('ev_cta_label').value = existing.cta_label || '';
            document.getElementById('ev_starts_at').value = existing.starts_at || '';
            document.getElementById('ev_ends_at').value = existing.ends_at || '';
            document.getElementById('ev_is_active').checked = !!existing.is_active;

            if (existing.has_pdf && existing.file_name) {
                currentPdfWrap.style.display = 'block';
                currentPdfName.textContent = existing.file_name;
            } else {
                currentPdfWrap.style.display = 'none';
            }
        } else {
            evIsCreating = true;
            form.action = evStoreUrl;
            methodEl.value = 'POST';
            titleEl.innerHTML = '<i class="fa-solid fa-gift" style="color: #f87171;"></i><span>Create Seasonal Event</span>';
            document.getElementById('ev_theme').value = 'new_year';
            applyThemeDefaults('new_year');
            const today = new Date();
            const end = new Date(today);
            end.setDate(today.getDate() + 7);
            const fmtDate = d => `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
            document.getElementById('ev_starts_at').value = fmtDate(today);
            document.getElementById('ev_ends_at').value = fmtDate(end);
            document.getElementById('ev_is_active').checked = true;
            currentPdfWrap.style.display = 'none';
        }

        modal.style.display = 'flex';
    }

    function closeEventModal() {
        document.getElementById('event-modal').style.display = 'none';
    }

    document.addEventListener('DOMContentLoaded', function () {
        const themeSel = document.getElementById('ev_theme');
        if (themeSel) {
            themeSel.addEventListener('change', function () {
                if (evIsCreating) {
                    applyThemeDefaults(this.value);
                }
            });
        }
        const modal = document.getElementById('event-modal');
        if (modal) {
            modal.addEventListener('click', function (e) {
                if (e.target === modal) closeEventModal();
            });
        }

        bindChunkedPdfForm({
            formId: 'quick-pdf-upload-form',
            fileInputId: 'quick_pdf_file',
            tokenInputId: 'quick_uploaded_pdf_token',
            submitBtnId: 'quick_pdf_submit_btn',
            progressWrapId: 'quick_upload_progress_wrap',
            statusId: 'quick_upload_status',
            pctId: 'quick_upload_pct',
            barId: 'quick_upload_bar',
            errorId: 'quick_upload_error',
            requireFile: true,
        });

        bindChunkedPdfForm({
            formId: 'event-modal-form',
            fileInputId: 'ev_pdf_file',
            tokenInputId: 'ev_uploaded_pdf_token',
            submitBtnId: 'ev_submit_btn',
            progressWrapId: 'ev_upload_progress_wrap',
            statusId: 'ev_upload_status',
            pctId: 'ev_upload_pct',
            barId: 'ev_upload_bar',
            errorId: 'ev_upload_error',
            requireFile: false,
        });
    });
</script>
@endsection
