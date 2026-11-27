@extends('layouts.admin')

@section('title', 'PDF Library Management')

@section('styles')
<style>
    .stat-card-lib {
        background: rgba(13, 20, 38, 0.6);
        border: 1px solid var(--border-color);
        border-radius: 14px;
        padding: 20px 22px;
        display: flex;
        align-items: center;
        gap: 16px;
        transition: transform 0.2s ease, border-color 0.2s ease;
    }
    .stat-card-lib:hover {
        transform: translateY(-2px);
        border-color: rgba(59, 130, 246, 0.4);
    }
    .stat-icon-lib {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }
    .lib-table th {
        padding: 14px 16px !important;
        font-size: 12px !important;
        letter-spacing: 0.5px !important;
        text-transform: uppercase !important;
        white-space: nowrap !important;
    }
    .lib-table td {
        padding: 14px 16px !important;
        font-size: 13.5px !important;
        vertical-align: middle !important;
    }
    .badge-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11.5px;
        font-weight: 600;
        line-height: 1.2;
    }
    .badge-downloadable {
        background: rgba(16, 185, 129, 0.15);
        color: #34d399;
        border: 1px solid rgba(16, 185, 129, 0.3);
    }
    .badge-readonly {
        background: rgba(245, 158, 11, 0.15);
        color: #fbbf24;
        border: 1px solid rgba(245, 158, 11, 0.3);
    }
    .filter-bar {
        background: rgba(13, 20, 38, 0.6);
        border: 1px solid var(--border-color);
        border-radius: 14px;
        padding: 16px 20px;
        margin-bottom: 24px;
        display: flex;
        gap: 14px;
        align-items: center;
        flex-wrap: wrap;
    }
    .filter-input {
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid var(--border-color);
        color: #fff;
        padding: 9px 14px;
        border-radius: 9px;
        font-size: 13.5px;
        outline: none;
        transition: border-color 0.2s;
    }
    .filter-input:focus {
        border-color: #3b82f6;
    }
    .filter-select {
        background: #0b1329;
        border: 1px solid var(--border-color);
        color: #fff;
        padding: 9px 14px;
        border-radius: 9px;
        font-size: 13px;
        outline: none;
        cursor: pointer;
    }
</style>
@endsection

@section('content')
<div class="page-header" style="margin-bottom: 24px;">
    <div>
        <h1 class="page-title">PDF Library Management</h1>
        <p class="page-subtitle">Upload and organize reference PDFs, statutes, practice notes, and articles for users. Control which documents are downloadable vs view-only in the dashboard.</p>
    </div>
    <div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
        <a href="{{ route('accounts.library') }}" target="_blank" class="btn btn-secondary btn-action" style="background: rgba(59, 130, 246, 0.1); color: #60a5fa; border: 1px solid rgba(59, 130, 246, 0.25);">
            <i class="fa-solid fa-arrow-up-right-from-square"></i> Preview User View
        </a>
        <a href="{{ route('admin.library.create') }}" class="btn btn-primary btn-action">
            <i class="fa-solid fa-cloud-arrow-up"></i> Upload New PDF
        </a>
    </div>
</div>

@if(session('success'))
    <div style="background: rgba(16, 185, 129, 0.1); border: 1px solid var(--success-color); color: var(--success-color); padding: 14px 18px; border-radius: 12px; margin-bottom: 24px; display: flex; align-items: center; gap: 10px;">
        <i class="fa-solid fa-circle-check"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif

<!-- Quick Stats Row -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 18px; margin-bottom: 24px;">
    <div class="stat-card-lib">
        <div class="stat-icon-lib" style="background: rgba(59, 130, 246, 0.15); color: #60a5fa; border: 1px solid rgba(59, 130, 246, 0.3);">
            <i class="fa-solid fa-book-open"></i>
        </div>
        <div>
            <div style="font-size: 24px; font-weight: 800; color: #fff;">{{ $totalPdfs }}</div>
            <div style="font-size: 12.5px; color: var(--text-secondary);">Total Library PDFs</div>
        </div>
    </div>
    <div class="stat-card-lib">
        <div class="stat-icon-lib" style="background: rgba(16, 185, 129, 0.15); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3);">
            <i class="fa-solid fa-download"></i>
        </div>
        <div>
            <div style="font-size: 24px; font-weight: 800; color: #fff;">{{ $downloadableCount }}</div>
            <div style="font-size: 12.5px; color: var(--text-secondary);">Downloadable by Users</div>
        </div>
    </div>
    <div class="stat-card-lib">
        <div class="stat-icon-lib" style="background: rgba(139, 92, 246, 0.15); color: #c4b5fd; border: 1px solid rgba(139, 92, 246, 0.3);">
            <i class="fa-solid fa-eye"></i>
        </div>
        <div>
            <div style="font-size: 24px; font-weight: 800; color: #fff;">{{ number_format($totalViews) }}</div>
            <div style="font-size: 12.5px; color: var(--text-secondary);">User Reads / Views</div>
        </div>
    </div>
    <div class="stat-card-lib">
        <div class="stat-icon-lib" style="background: rgba(245, 158, 11, 0.15); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.3);">
            <i class="fa-solid fa-cloud-arrow-down"></i>
        </div>
        <div>
            <div style="font-size: 24px; font-weight: 800; color: #fff;">{{ number_format($totalDownloads) }}</div>
            <div style="font-size: 12.5px; color: var(--text-secondary);">Total File Downloads</div>
        </div>
    </div>
</div>

<!-- Filters Bar -->
<form method="GET" action="{{ route('admin.library.index') }}" class="filter-bar">
    <div style="flex: 1; min-width: 220px; position: relative;">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search title, category, description..." class="filter-input" style="width: 100%; padding-left: 36px;">
        <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: var(--text-muted); font-size: 13px;"></i>
    </div>
    
    <select name="category" class="filter-select">
        <option value="all">All Categories</option>
        @foreach($categories as $cat)
            <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
        @endforeach
    </select>

    <select name="downloadable" class="filter-select">
        <option value="all">All Download Rights</option>
        <option value="1" {{ request('downloadable') === '1' ? 'selected' : '' }}>Downloadable Only</option>
        <option value="0" {{ request('downloadable') === '0' ? 'selected' : '' }}>Read Only (No Download)</option>
    </select>

    <select name="status" class="filter-select">
        <option value="all">All Status</option>
        <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Published</option>
        <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Hidden / Draft</option>
    </select>

    <button type="submit" class="btn btn-secondary btn-action" style="padding: 9px 16px;">
        <i class="fa-solid fa-filter"></i> Filter
    </button>
    @if(request()->anyFilled(['search', 'category', 'downloadable', 'status']))
        <a href="{{ route('admin.library.index') }}" class="btn btn-secondary btn-action" style="padding: 9px 14px; background: rgba(255,255,255,0.04); color: var(--text-secondary);" title="Clear Filters">
            <i class="fa-solid fa-xmark"></i>
        </a>
    @endif
</form>

<!-- Table Card -->
<div class="card-table" style="background: rgba(13, 20, 38, 0.6); border: 1px solid var(--border-color); border-radius: 14px; overflow: hidden;">
    <div style="overflow-x: auto;">
        <table class="table lib-table" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 1px solid var(--border-color); background: rgba(255, 255, 255, 0.02);">
                    <th style="color: var(--text-secondary); width: 35%;">Document Details</th>
                    <th style="color: var(--text-secondary); width: 14%;">Category</th>
                    <th style="color: var(--text-secondary); width: 11%;">File Size</th>
                    <th style="color: var(--text-secondary); width: 15%; text-align: center;">Download Permission</th>
                    <th style="color: var(--text-secondary); width: 10%; text-align: center;">Status</th>
                    <th style="color: var(--text-secondary); width: 15%; text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pdfs as $pdf)
                    <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.04); transition: background 0.15s ease;" onmouseover="this.style.background='rgba(255,255,255,0.02)'" onmouseout="this.style.background='transparent'">
                        <td>
                            <div style="display: flex; align-items: flex-start; gap: 12px;">
                                <div style="width: 38px; height: 38px; border-radius: 10px; background: rgba(239, 68, 68, 0.12); border: 1px solid rgba(239, 68, 68, 0.3); display: flex; align-items: center; justify-content: center; color: #f87171; font-size: 18px; flex-shrink: 0; margin-top: 2px;">
                                    <i class="fa-solid fa-file-pdf"></i>
                                </div>
                                <div style="min-width: 0;">
                                    <div style="font-weight: 700; color: #fff; font-size: 14px; line-height: 1.3; margin-bottom: 4px;">
                                        {{ $pdf->title }}
                                    </div>
                                    @if($pdf->description)
                                        <div style="color: var(--text-secondary); font-size: 12px; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                            {{ $pdf->description }}
                                        </div>
                                    @endif
                                    <div style="font-size: 11px; color: var(--text-muted); margin-top: 4px; display: flex; gap: 12px;">
                                        <span><i class="fa-solid fa-calendar-days"></i> {{ $pdf->created_at->format('M d, Y') }}</span>
                                        <span><i class="fa-solid fa-eye"></i> {{ $pdf->views_count }} reads</span>
                                        <span><i class="fa-solid fa-download"></i> {{ $pdf->downloads_count }} downloads</span>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span style="background: rgba(59, 130, 246, 0.12); color: #93c5fd; border: 1px solid rgba(59, 130, 246, 0.25); padding: 4px 10px; border-radius: 8px; font-size: 12px; font-weight: 600;">
                                {{ $pdf->category }}
                            </span>
                        </td>
                        <td style="color: var(--text-secondary); font-weight: 500;">
                            {{ $pdf->formatted_size }}
                        </td>
                        <td style="text-align: center;">
                            <form action="{{ route('admin.library.toggle-download', $pdf->id) }}" method="POST" style="display: inline-block;">
                                @csrf
                                <button type="submit" class="badge-pill {{ $pdf->is_downloadable ? 'badge-downloadable' : 'badge-readonly' }}" style="cursor: pointer; border: none;" title="Click to toggle download allowance">
                                    <i class="fa-solid {{ $pdf->is_downloadable ? 'fa-circle-check' : 'fa-lock' }}"></i>
                                    <span>{{ $pdf->is_downloadable ? 'Download Allowed' : 'Read Only' }}</span>
                                </button>
                            </form>
                        </td>
                        <td style="text-align: center;">
                            <form action="{{ route('admin.library.toggle-status', $pdf->id) }}" method="POST" style="display: inline-block;">
                                @csrf
                                <button type="submit" style="background: transparent; border: none; cursor: pointer;">
                                    @if($pdf->is_published)
                                        <span class="badge-pill" style="background: rgba(16, 185, 129, 0.12); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.25);">
                                            <i class="fa-solid fa-check"></i> Published
                                        </span>
                                    @else
                                        <span class="badge-pill" style="background: rgba(107, 114, 128, 0.15); color: #9ca3af; border: 1px solid rgba(107, 114, 128, 0.3);">
                                            <i class="fa-solid fa-eye-slash"></i> Hidden
                                        </span>
                                    @endif
                                </button>
                            </form>
                        </td>
                        <td style="text-align: right; white-space: nowrap;">
                            <div style="display: flex; gap: 8px; justify-content: flex-end;">
                                <a href="{{ route('admin.library.preview', $pdf->id) }}" target="_blank" class="btn btn-secondary btn-action" style="padding: 7px 11px; font-size: 12px;" title="Preview PDF">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.library.edit', $pdf->id) }}" class="btn btn-secondary btn-action" style="padding: 7px 11px; font-size: 12px;" title="Edit Metadata">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                <form action="{{ route('admin.library.destroy', $pdf->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this PDF document from the library? This cannot be undone.');" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-action" style="padding: 7px 11px; font-size: 12px; background: rgba(239, 68, 68, 0.12); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.25);" title="Delete PDF">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 48px 20px;">
                            <div style="width: 60px; height: 60px; border-radius: 50%; background: rgba(59, 130, 246, 0.08); border: 1px solid rgba(59, 130, 246, 0.2); display: flex; align-items: center; justify-content: center; color: #60a5fa; font-size: 24px; margin: 0 auto 16px;">
                                <i class="fa-solid fa-book-open"></i>
                            </div>
                            <div style="font-size: 16px; font-weight: 700; color: #fff; margin-bottom: 6px;">No PDFs Found in Library</div>
                            <p style="color: var(--text-secondary); font-size: 13.5px; max-width: 420px; margin: 0 auto 20px;">Upload your first document (Acts, practice directions, legal articles, or research guides) to push to users' dashboard.</p>
                            <a href="{{ route('admin.library.create') }}" class="btn btn-primary btn-action">
                                <i class="fa-solid fa-cloud-arrow-up"></i> Upload PDF Now
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($pdfs->hasPages())
        <div style="padding: 16px 20px; border-top: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center;">
            <div style="font-size: 12.5px; color: var(--text-secondary);">
                Showing {{ $pdfs->firstItem() }} to {{ $pdfs->lastItem() }} of {{ $pdfs->total() }} documents
            </div>
            <div>
                {{ $pdfs->links() }}
            </div>
        </div>
    @endif
</div>
@endsection
