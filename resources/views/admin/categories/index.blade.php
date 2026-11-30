@extends('layouts.admin')

@section('title', 'Legal Categories Management')

@section('styles')
<style>
    .cat-table th {
        padding: 14px 16px !important;
        font-size: 12px !important;
        letter-spacing: 0.5px !important;
        text-transform: uppercase !important;
        white-space: nowrap !important;
    }
    .cat-table td {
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
    .source-tag {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 11px;
        font-weight: 600;
        padding: 3px 8px;
        border-radius: 6px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.08);
        color: #cbd5e1;
        margin: 2px;
    }
</style>
@endsection

@section('content')
<div class="page-header" style="margin-bottom: 24px;">
    <div>
        <h1 class="page-title">Legal Document Categories</h1>
        <p class="page-subtitle">Dynamically configure legal hierarchy categories (Constitutional Law, Statutes, Subsidiary Legislation, Customary Law, Common Law & Precedents, International Law). Assign document sources and manage linked publications.</p>
    </div>
    <div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
        <a href="{{ route('accounts.categories') }}" target="_blank" class="btn btn-secondary btn-action" style="background: rgba(59, 130, 246, 0.1); color: #60a5fa; border: 1px solid rgba(59, 130, 246, 0.25);">
            <i class="fa-solid fa-arrow-up-right-from-square"></i> Preview User Categories
        </a>
        <a href="{{ route('admin.legal-categories.create') }}" class="btn btn-primary btn-action">
            <i class="fa-solid fa-plus"></i> Add New Category
        </a>
    </div>
</div>

@if(session('success'))
    <div style="background: rgba(16, 185, 129, 0.1); border: 1px solid var(--success-color); color: var(--success-color); padding: 14px 18px; border-radius: 12px; margin-bottom: 24px; display: flex; align-items: center; gap: 10px;">
        <i class="fa-solid fa-circle-check"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif

<div class="card-table" style="background: rgba(13, 20, 38, 0.6); border: 1px solid var(--border-color); border-radius: 14px; overflow: hidden;">
    <div style="overflow-x: auto;">
        <table class="table cat-table" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 1px solid var(--border-color); background: rgba(255, 255, 255, 0.02);">
                    <th style="color: var(--text-secondary); width: 6%;">Order</th>
                    <th style="color: var(--text-secondary); width: 32%;">Category & Description</th>
                    <th style="color: var(--text-secondary); width: 28%;">Mapped Document Sources</th>
                    <th style="color: var(--text-secondary); width: 12%; text-align: center;">Estimated Docs</th>
                    <th style="color: var(--text-secondary); width: 10%; text-align: center;">Status</th>
                    <th style="color: var(--text-secondary); width: 12%; text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $cat)
                    <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.04); transition: background 0.15s ease;" onmouseover="this.style.background='rgba(255,255,255,0.02)'" onmouseout="this.style.background='transparent'">
                        <td style="font-weight: 700; color: #64748b; text-align: center;">
                            #{{ $cat->order }}
                        </td>
                        <td>
                            <div style="display: flex; align-items: flex-start; gap: 14px;">
                                <div style="width: 42px; height: 42px; border-radius: 12px; background: {{ $cat->color }}22; border: 1px solid {{ $cat->color }}55; color: {{ $cat->color }}; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0; margin-top: 2px;">
                                    <i class="fa-solid {{ $cat->icon }}"></i>
                                </div>
                                <div style="min-width: 0;">
                                    <div style="font-weight: 700; color: #fff; font-size: 14.5px; margin-bottom: 4px;">
                                        {{ $cat->name }}
                                        @if($cat->badge_text)
                                            <span style="font-size: 11px; font-weight: 600; padding: 2px 7px; border-radius: 6px; background: {{ $cat->color }}20; color: {{ $cat->color }}; border: 1px solid {{ $cat->color }}40; margin-left: 6px;">
                                                {{ $cat->badge_text }}
                                            </span>
                                        @endif
                                    </div>
                                    <div style="color: var(--text-secondary); font-size: 12px; line-height: 1.45; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                        {{ $cat->description }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div style="display: flex; flex-wrap: wrap;">
                                @php $sources = $cat->sources ?: []; @endphp
                                @if(in_array('constitution', $sources))
                                    <span class="source-tag"><i class="fa-solid fa-scale-balanced" style="color: #3b82f6;"></i> 1992 Constitution</span>
                                @endif
                                @if(in_array('post1992_acts', $sources))
                                    <span class="source-tag"><i class="fa-solid fa-landmark" style="color: #10b981;"></i> Post-1992 Acts</span>
                                @endif
                                @if(in_array('pre1992_acts', $sources))
                                    <span class="source-tag"><i class="fa-solid fa-landmark" style="color: #6ee7b7;"></i> Pre-1992 Statutes</span>
                                @endif
                                @if(in_array('regulations', $sources))
                                    <span class="source-tag"><i class="fa-solid fa-scroll" style="color: #8b5cf6;"></i> Subsidiary Leg. (LI/CI/EI)</span>
                                @endif
                                @if(in_array('cases', $sources))
                                    <span class="source-tag"><i class="fa-solid fa-gavel" style="color: #ec4899;"></i> Case Precedents</span>
                                @endif
                                @if(in_array('customary', $sources))
                                    <span class="source-tag"><i class="fa-solid fa-crown" style="color: #0f766e;"></i> Customary Jurisprudence</span>
                                @endif
                                @if(in_array('international', $sources))
                                    <span class="source-tag"><i class="fa-solid fa-globe" style="color: #06b6d4;"></i> Treaties & Int'l Laws</span>
                                @endif
                                @if(in_array('library_pdfs', $sources))
                                    <span class="source-tag"><i class="fa-solid fa-file-pdf" style="color: #f87171;"></i> Library PDFs</span>
                                @endif
                                @if(empty($sources))
                                    <span style="font-size: 11.5px; color: var(--text-muted); font-style: italic;">No automated sources (manual mapping only)</span>
                                @endif
                            </div>
                        </td>
                        <td style="text-align: center;">
                            <span style="font-weight: 700; color: #fff; font-size: 14px; background: rgba(255, 255, 255, 0.05); padding: 4px 10px; border-radius: 8px; border: 1px solid rgba(255, 255, 255, 0.08);">
                                {{ number_format($cat->estimated_count) }}
                            </span>
                        </td>
                        <td style="text-align: center;">
                            <form action="{{ route('admin.legal-categories.toggle-status', $cat->id) }}" method="POST" style="display: inline-block;">
                                @csrf
                                <button type="submit" style="background: transparent; border: none; cursor: pointer;">
                                    @if($cat->is_active)
                                        <span class="badge-pill" style="background: rgba(16, 185, 129, 0.12); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.25);">
                                            <i class="fa-solid fa-check"></i> Active
                                        </span>
                                    @else
                                        <span class="badge-pill" style="background: rgba(107, 114, 128, 0.15); color: #9ca3af; border: 1px solid rgba(107, 114, 128, 0.3);">
                                            <i class="fa-solid fa-eye-slash"></i> Disabled
                                        </span>
                                    @endif
                                </button>
                            </form>
                        </td>
                        <td style="text-align: right; white-space: nowrap;">
                            <div style="display: flex; gap: 8px; justify-content: flex-end;">
                                <a href="{{ route('admin.legal-categories.documents', $cat->id) }}" class="btn btn-secondary btn-action" style="padding: 7px 11px; font-size: 12px;" title="Manage Explicit Documents">
                                    <i class="fa-solid fa-link"></i>
                                </a>
                                <a href="{{ route('admin.legal-categories.edit', $cat->id) }}" class="btn btn-secondary btn-action" style="padding: 7px 11px; font-size: 12px;" title="Edit Category">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                <form action="{{ route('admin.legal-categories.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Delete category &quot;{{ $cat->name }}&quot;?');" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-action" style="padding: 7px 11px; font-size: 12px; background: rgba(239, 68, 68, 0.12); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.25);" title="Delete Category">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px;">
                            No legal categories defined yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
