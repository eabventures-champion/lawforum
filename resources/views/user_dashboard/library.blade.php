@extends('layouts.user')

@section('title', 'Document Library')

@section('styles')
<style>
    /* ── Library Styling ──────────────────────────────── */
    .library-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .library-heading-group {
        flex: 1 1 320px;
        min-width: 0;
    }
    .library-title-row {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-bottom: 5px;
    }
    .library-title-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: rgba(15, 118, 110, 0.1);
        border: 1px solid rgba(15, 118, 110, 0.22);
        color: #0f766e;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        flex-shrink: 0;
    }
    .library-title {
        font-size: 21px;
        font-weight: 800;
        color: #fff;
        margin: 0;
        line-height: 1.25;
        letter-spacing: -0.4px;
    }
    .library-subtitle {
        color: var(--text-secondary);
        font-size: 13px;
        line-height: 1.45;
        margin: 0;
    }
    .library-stats-badges {
        display: flex;
        gap: 8px;
        align-items: center;
        flex-wrap: wrap;
        flex-shrink: 0;
    }
    .library-stat-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        padding: 6px 12px;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 600;
        color: #0f172a;
        white-space: nowrap;
    }
    .library-stat-pill.is-teal {
        background: #f0fdfa;
        border-color: #ccfbf1;
        color: #0f766e;
    }
    html[data-theme="dark"] .library-title-icon {
        background: rgba(20, 184, 166, 0.16);
        border-color: rgba(20, 184, 166, 0.35);
        color: #2dd4bf;
    }
    html[data-theme="dark"] .library-stat-pill {
        background: #1a2234;
        border-color: #2b364f;
        color: #f8fafc;
    }
    html[data-theme="dark"] .library-stat-pill.is-teal {
        background: rgba(20, 184, 166, 0.16);
        border-color: rgba(20, 184, 166, 0.35);
        color: #2dd4bf;
    }

    /* ── Filter / Search Bar ──────────────────────────── */
    .lib-controls-card {
        background: rgba(13, 20, 38, 0.55);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 16px 20px;
        margin-bottom: 26px;
        display: flex;
        flex-direction: column;
        gap: 14px;
        backdrop-filter: blur(12px);
    }
    .lib-search-row {
        display: flex;
        gap: 12px;
        align-items: center;
        flex-wrap: wrap;
    }
    .lib-search-box {
        flex: 1;
        min-width: 240px;
        position: relative;
    }
    .lib-search-input {
        width: 100%;
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid var(--border-color);
        color: #fff;
        padding: 10px 14px 10px 38px;
        border-radius: 10px;
        font-size: 13.5px;
        outline: none;
        transition: all 0.2s ease;
    }
    .lib-search-input:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
    }
    .lib-search-icon {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-muted);
        font-size: 13px;
    }

    .lib-category-pills {
        display: flex;
        gap: 8px;
        overflow-x: auto;
        padding-bottom: 4px;
        scrollbar-width: none;
    }
    .lib-category-pills::-webkit-scrollbar {
        display: none;
    }
    .category-pill {
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        color: var(--text-secondary);
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid var(--border-color);
        white-space: nowrap;
        transition: all 0.2s ease;
    }
    .category-pill:hover,
    .category-pill.active {
        color: #fff;
        background: rgba(59, 130, 246, 0.15);
        border-color: #3b82f6;
    }

    /* ── PDF Cards Grid ──────────────────────────────── */
    .pdf-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 22px;
        margin-bottom: 32px;
    }
    .pdf-card {
        background: rgba(13, 20, 38, 0.55);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 22px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        backdrop-filter: blur(12px);
        transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
        position: relative;
        overflow: hidden;
    }
    .pdf-card:hover {
        transform: translateY(-4px);
        border-color: rgba(59, 130, 246, 0.4);
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.35), 0 0 20px rgba(59, 130, 246, 0.1);
    }
    .pdf-card-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 14px;
    }
    .pdf-icon-badge {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: rgba(239, 68, 68, 0.12);
        border: 1px solid rgba(239, 68, 68, 0.3);
        color: #f87171;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }
    .pdf-category-tag {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 4px 10px;
        border-radius: 8px;
        background: rgba(59, 130, 246, 0.12);
        color: #93c5fd;
        border: 1px solid rgba(59, 130, 246, 0.25);
    }
    .pdf-title {
        font-size: 15.5px;
        font-weight: 700;
        color: #fff;
        line-height: 1.4;
        margin-bottom: 8px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .pdf-desc {
        color: var(--text-secondary);
        font-size: 12.5px;
        line-height: 1.5;
        margin-bottom: 16px;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 56px;
    }
    .pdf-meta-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 11.5px;
        color: var(--text-muted);
        padding-top: 12px;
        border-top: 1px solid rgba(255, 255, 255, 0.05);
        margin-bottom: 16px;
    }
    .pdf-permission-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 11px;
        font-weight: 600;
        padding: 3px 8px;
        border-radius: 6px;
    }
    .perm-downloadable {
        background: rgba(16, 185, 129, 0.12);
        color: #34d399;
        border: 1px solid rgba(16, 185, 129, 0.25);
    }
    .perm-readonly {
        background: rgba(15, 118, 110, 0.12);
        color: #10b981;
        border: 1px solid rgba(15, 118, 110, 0.25);
    }

    /* ── Action Buttons ──────────────────────────────── */
    .pdf-actions {
        display: flex;
        gap: 10px;
    }
    .btn-read-pdf {
        flex: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: #fff;
        padding: 10px 14px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .btn-read-pdf:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 14px rgba(59, 130, 246, 0.4);
        color: #fff;
    }
    .btn-download-pdf {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        background: rgba(16, 185, 129, 0.12);
        color: #34d399;
        border: 1px solid rgba(16, 185, 129, 0.3);
        padding: 10px 14px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .btn-download-pdf:hover {
        background: rgba(16, 185, 129, 0.2);
        border-color: #34d399;
        color: #34d399;
    }
    .btn-download-disabled {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        background: rgba(255, 255, 255, 0.03);
        color: var(--text-muted);
        border: 1px solid rgba(255, 255, 255, 0.06);
        padding: 10px 14px;
        border-radius: 10px;
        font-size: 12.5px;
        font-weight: 500;
        cursor: not-allowed;
    }

    /* ── In-Dashboard Reader Modal ───────────────────── */
    .pdf-modal-backdrop {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(4, 8, 20, 0.88);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 18px;
    }
    .pdf-modal-container {
        width: 95%;
        max-width: 1200px;
        height: 92vh;
        background: #080c1c;
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 18px;
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.6), 0 0 40px rgba(59, 130, 246, 0.15);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        animation: modalFadeIn 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    }
    @keyframes modalFadeIn {
        from {
            opacity: 0;
            transform: scale(0.97);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }
    .pdf-modal-header {
        padding: 14px 22px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        background: rgba(13, 20, 38, 0.85);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
    }
    .pdf-modal-body {
        flex: 1;
        width: 100%;
        height: 100%;
        background: #111827;
        position: relative;
    }
    .pdf-modal-iframe {
        width: 100%;
        height: 100%;
        border: none;
        background: #111827;
    }
    .modal-btn-icon {
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: #cbd5e1;
        width: 36px;
        height: 36px;
        border-radius: 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.15s ease;
        text-decoration: none;
    }
    .modal-btn-icon:hover {
        background: rgba(255, 255, 255, 0.12);
        color: #fff;
    }
    .modal-close-btn {
        background: rgba(239, 68, 68, 0.15);
        border: 1px solid rgba(239, 68, 68, 0.3);
        color: #f87171;
    }
    .modal-close-btn:hover {
        background: rgba(239, 68, 68, 0.25);
        color: #fff;
    }

    @media (max-width: 768px) {
        html body .lib-controls-card {
            padding: 16px 14px !important;
            margin-bottom: 16px !important;
            gap: 12px !important;
        }
        html body .library-header {
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 12px !important;
            margin-bottom: 14px !important;
        }
        html body .library-heading-group {
            flex: none !important;
            width: 100% !important;
        }
        html body .library-title-row {
            align-items: center !important;
            gap: 10px !important;
            margin-bottom: 6px !important;
        }
        html body .library-title-icon {
            width: 34px !important;
            height: 34px !important;
            font-size: 14px !important;
            border-radius: 9px !important;
        }
        html body .library-title {
            font-size: 17px !important;
            line-height: 1.25 !important;
            margin: 0 !important;
        }
        html body .library-subtitle {
            font-size: 12.5px !important;
            line-height: 1.5 !important;
            margin: 0 !important;
        }
        html body .library-stats-badges {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 8px !important;
            width: 100% !important;
        }
        html body .library-stat-pill {
            width: 100% !important;
            justify-content: center !important;
            padding: 7px 10px !important;
            font-size: 12px !important;
            box-sizing: border-box !important;
        }
        html body .lib-search-row {
            gap: 8px !important;
        }
        html body .lib-search-box {
            flex: 1 1 100% !important;
            min-width: 0 !important;
            width: 100% !important;
        }
        html body .lib-search-input {
            font-size: 16px !important;
        }
        html body select.lib-search-input {
            flex: 1 1 0 !important;
            width: auto !important;
            min-width: 0 !important;
        }
        html body .lib-search-row .btn-read-pdf {
            flex: 0 0 auto !important;
            padding: 0 16px !important;
            height: 40px !important;
        }
        html body .lib-category-pills {
            flex-wrap: wrap !important;
            overflow-x: visible !important;
            gap: 6px !important;
            padding-bottom: 0 !important;
            margin-top: 10px !important;
        }
        html body .category-pill {
            padding: 5px 11px !important;
            font-size: 12px !important;
        }
        html body .pdf-grid {
            grid-template-columns: 1fr !important;
            gap: 14px !important;
        }
    }
</style>
@endsection

@section('content')
<div class="library-container">
    
    <!-- Unified Compact Header + Search & Category Controls Card -->
    <div class="lib-controls-card" style="padding: 20px 24px; margin-bottom: 18px;">
        <div class="library-header" style="margin-bottom: 14px;">
            <div class="library-heading-group">
                <div class="library-title-row">
                    <span class="library-title-icon">
                        <i class="fa-solid fa-book-open"></i>
                    </span>
                    <h1 class="library-title">Document &amp; Publication Library</h1>
                </div>
                <p class="library-subtitle">
                    Access curated legal materials, statutes, court rulings, practice notes, and reference PDFs.
                </p>
            </div>
            <div class="library-stats-badges">
                <div class="library-stat-pill">
                    <i class="fa-solid fa-file-pdf" style="color: #dc2626;"></i>
                    <span>{{ $totalAvailable }} {{ Str::plural('Document', $totalAvailable) }}</span>
                </div>
                <div class="library-stat-pill is-teal">
                    <i class="fa-solid fa-download"></i>
                    <span>{{ $totalDownloadable }} Downloadable</span>
                </div>
            </div>
        </div>

        <form method="GET" action="{{ route('accounts.library') }}" id="searchForm">
            <div class="lib-search-row" style="gap: 10px;">
                <div class="lib-search-box" style="flex: 1 1 auto; min-width: 220px;">
                    <i class="fa-solid fa-magnifying-glass lib-search-icon"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by title, keywords, or description..." class="lib-search-input">
                </div>

                <select name="filter" class="lib-search-input" style="width: 175px; flex: 0 0 auto; cursor: pointer; padding-left: 12px;" onchange="document.getElementById('searchForm').submit()">
                    <option value="">All Documents</option>
                    <option value="downloadable" {{ request('filter') === 'downloadable' ? 'selected' : '' }}>Downloadable Only</option>
                    <option value="viewonly" {{ request('filter') === 'viewonly' ? 'selected' : '' }}>Online Reading Only</option>
                </select>

                <button type="submit" class="btn-read-pdf" style="flex: 0 0 auto; width: auto; height: 40px; padding: 0 20px; white-space: nowrap;">
                    <i class="fa-solid fa-magnifying-glass"></i> Search
                </button>

                @if(request()->anyFilled(['search', 'category', 'filter']))
                    <a href="{{ route('accounts.library') }}" class="modal-btn-icon" title="Reset Filters" style="width: 40px; height: 40px; flex: 0 0 auto;">
                        <i class="fa-solid fa-xmark"></i>
                    </a>
                @endif
            </div>

            <!-- Category Pills -->
            <div class="lib-category-pills" style="margin-top: 12px;">
                <a href="{{ route('accounts.library', array_merge(request()->except('category', 'page'), ['category' => 'all'])) }}" class="category-pill {{ (!request('category') || request('category') === 'all') ? 'active' : '' }}">
                    All Categories
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('accounts.library', array_merge(request()->except('category', 'page'), ['category' => $cat])) }}" class="category-pill {{ request('category') === $cat ? 'active' : '' }}">
                        {{ $cat }}
                    </a>
                @endforeach
            </div>
        </form>
    </div>

    <!-- PDF Cards Grid -->
    @if($pdfs->count() > 0)
        <div class="pdf-grid">
            @foreach($pdfs as $pdf)
                <div class="pdf-card">
                    <div>
                        <div class="pdf-card-top">
                            <div class="pdf-icon-badge">
                                <i class="fa-solid fa-file-pdf"></i>
                            </div>
                            <span class="pdf-category-tag">
                                {{ $pdf->category }}
                            </span>
                        </div>

                        <div class="pdf-title" title="{{ $pdf->title }}">
                            {{ $pdf->title }}
                        </div>

                        <div class="pdf-desc">
                            {{ $pdf->description ?: 'No detailed description provided for this legal publication.' }}
                        </div>
                    </div>

                    <div>
                        <div class="pdf-meta-row">
                            <span><i class="fa-solid fa-file-lines" style="color: #60a5fa; margin-right: 4px;"></i> {{ $pdf->formatted_size }}</span>
                            <span><i class="fa-solid fa-calendar-day" style="margin-right: 4px;"></i> {{ $pdf->created_at->format('M d, Y') }}</span>
                            @if($pdf->is_downloadable)
                                <span class="pdf-permission-badge perm-downloadable" title="You can download this PDF to your device">
                                    <i class="fa-solid fa-circle-check"></i> Downloadable
                                </span>
                            @else
                                <span class="pdf-permission-badge perm-readonly" title="Downloads are restricted. You can read online in your dashboard.">
                                    <i class="fa-solid fa-book-reader"></i> Read Only
                                </span>
                            @endif
                        </div>

                        <div class="pdf-actions">
                            <!-- In-Dashboard Read Button -->
                            <button type="button" class="btn-read-pdf" onclick="openPdfReader('{{ route('library.view', $pdf->id) }}', '{{ addslashes($pdf->title) }}', {{ $pdf->is_downloadable ? 'true' : 'false' }}, '{{ $pdf->is_downloadable ? route('library.download', $pdf->id) : '' }}')">
                                <i class="fa-solid fa-book-open-reader"></i> Open & Read
                            </button>

                            <!-- Download Button -->
                            @if($pdf->is_downloadable)
                                <a href="{{ route('library.download', $pdf->id) }}" class="btn-download-pdf" title="Download {{ $pdf->file_name }}">
                                    <i class="fa-solid fa-download"></i>
                                </a>
                            @else
                                <button type="button" class="btn-download-disabled" title="Downloads restricted by administrator. Available for online reading only." disabled>
                                    <i class="fa-solid fa-lock"></i>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if($pdfs->hasPages())
            <div style="display: flex; justify-content: center; margin-top: 20px;">
                {{ $pdfs->links() }}
            </div>
        @endif
    @else
        <!-- Empty State -->
        <div style="background: #ffffff; border: 1px dashed #cbd5e1; border-radius: 16px; padding: 54px 20px; text-align: center; max-width: 580px; margin: 32px auto;">
            <div style="width: 60px; height: 60px; border-radius: 50%; background: #f0fdfa; border: 1px solid #ccfbf1; display: flex; align-items: center; justify-content: center; color: #0f766e; font-size: 24px; margin: 0 auto 16px;">
                <i class="fa-solid fa-book-open"></i>
            </div>
            <div style="font-size: 18px; font-weight: 800; color: #0f172a; margin-bottom: 8px;">No Documents Found</div>
            <p style="color: #64748b; font-size: 13.5px; line-height: 1.5; margin-bottom: 20px;">
                @if(request()->anyFilled(['search', 'category', 'filter']))
                    No publications matched your search criteria. Try clearing your filters.
                @else
                    There are currently no PDF documents published in the library. Documents pushed by administrators will appear right here.
                @endif
            </p>
            @if(request()->anyFilled(['search', 'category', 'filter']))
                <a href="{{ route('accounts.library') }}" class="btn-read-pdf" style="display: inline-flex; width: auto; padding: 9px 18px;">
                    <i class="fa-solid fa-rotate-left"></i> View All Documents
                </a>
            @endif
        </div>
    @endif

</div>

<!-- ── IN-DASHBOARD PDF VIEWER MODAL ────────────────── -->
<div class="pdf-modal-backdrop" id="pdfReaderModal" onclick="handleBackdropClick(event)">
    <div class="pdf-modal-container" id="pdfModalContainer">
        
        <!-- Modal Top Bar -->
        <div class="pdf-modal-header">
            <div style="display: flex; align-items: center; gap: 12px; min-width: 0;">
                <div style="width: 32px; height: 32px; border-radius: 8px; background: rgba(239, 68, 68, 0.15); color: #f87171; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0;">
                    <i class="fa-solid fa-file-pdf"></i>
                </div>
                <div style="min-width: 0;">
                    <div id="modalPdfTitle" style="font-size: 14.5px; font-weight: 700; color: #fff; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 500px;">
                        Document Viewer
                    </div>
                    <div id="modalPdfBadge" style="font-size: 11px; color: var(--text-secondary); margin-top: 1px;">
                        In-Dashboard Reader
                    </div>
                </div>
            </div>

            <!-- Controls -->
            <div style="display: flex; align-items: center; gap: 8px;">
                <a href="#" id="modalDownloadBtn" class="btn-download-pdf" style="padding: 7px 12px; font-size: 12px; display: none;" title="Download PDF to Device">
                    <i class="fa-solid fa-download"></i> <span>Download</span>
                </a>
                <a href="#" id="modalNewTabBtn" target="_blank" class="modal-btn-icon" title="Open in New Tab">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                </a>
                <button type="button" class="modal-btn-icon" onclick="toggleModalFullscreen()" title="Toggle Fullscreen">
                    <i class="fa-solid fa-expand" id="fullscreenIcon"></i>
                </button>
                <button type="button" class="modal-btn-icon modal-close-btn" onclick="closePdfReader()" title="Close Reader (Esc)">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>

        <!-- Modal Iframe Body -->
        <div class="pdf-modal-body">
            <iframe id="pdfIframe" class="pdf-modal-iframe" src="about:blank"></iframe>
        </div>
    </div>
</div>

<script>
    function openPdfReader(viewUrl, title, isDownloadable, downloadUrl) {
        document.getElementById('modalPdfTitle').textContent = title;
        
        const badge = document.getElementById('modalPdfBadge');
        const dlBtn = document.getElementById('modalDownloadBtn');
        const newTabBtn = document.getElementById('modalNewTabBtn');

        if (isDownloadable && downloadUrl) {
            badge.innerHTML = '<span style="color: #34d399;"><i class="fa-solid fa-circle-check"></i> Download Allowed</span>';
            dlBtn.style.display = 'inline-flex';
            dlBtn.href = downloadUrl;
        } else {
            badge.innerHTML = '<span style="color: #10b981;"><i class="fa-solid fa-lock"></i> Protected Document &bull; Online Reading Only</span>';
            dlBtn.style.display = 'none';
        }

        newTabBtn.href = viewUrl;

        // Load iframe with #toolbar=1 or #toolbar=0 based on download allowance
        const viewerParam = isDownloadable ? '#toolbar=1&navpanes=1' : '#toolbar=0&navpanes=0';
        document.getElementById('pdfIframe').src = viewUrl + viewerParam;

        document.getElementById('pdfReaderModal').style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closePdfReader() {
        document.getElementById('pdfReaderModal').style.display = 'none';
        document.getElementById('pdfIframe').src = 'about:blank';
        document.body.style.overflow = 'auto';

        // Reset fullscreen if active
        const container = document.getElementById('pdfModalContainer');
        container.style.width = '95%';
        container.style.maxWidth = '1200px';
        container.style.height = '92vh';
        container.style.borderRadius = '18px';
        document.getElementById('fullscreenIcon').className = 'fa-solid fa-expand';
    }

    function handleBackdropClick(e) {
        if (e.target.id === 'pdfReaderModal') {
            closePdfReader();
        }
    }

    function toggleModalFullscreen() {
        const container = document.getElementById('pdfModalContainer');
        const icon = document.getElementById('fullscreenIcon');

        if (container.style.maxWidth === '100%') {
            container.style.width = '95%';
            container.style.maxWidth = '1200px';
            container.style.height = '92vh';
            container.style.borderRadius = '18px';
            icon.className = 'fa-solid fa-expand';
        } else {
            container.style.width = '100%';
            container.style.maxWidth = '100%';
            container.style.height = '100vh';
            container.style.borderRadius = '0';
            icon.className = 'fa-solid fa-compress';
        }
    }

    // Keyboard ESC to close reader
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && document.getElementById('pdfReaderModal').style.display === 'flex') {
            closePdfReader();
        }
    });
</script>
@endsection
