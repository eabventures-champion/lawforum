@extends('layouts.admin')

@section('title', 'Manage Documents: ' . $category->name)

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
    .form-card {
        background: rgba(13, 20, 38, 0.6);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
    }
    .form-group {
        margin-bottom: 18px;
    }
    .form-label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #fff;
        margin-bottom: 6px;
    }
    .form-control {
        width: 100%;
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid var(--border-color);
        color: #fff;
        padding: 10px 14px;
        border-radius: 10px;
        font-size: 13.5px;
        outline: none;
        transition: border-color 0.2s;
    }
    .form-control:focus {
        border-color: #3b82f6;
    }
    .tab-btn {
        background: transparent;
        border: none;
        color: var(--text-secondary);
        font-size: 13.5px;
        font-weight: 600;
        padding: 10px 16px;
        border-bottom: 2px solid transparent;
        cursor: pointer;
    }
    .tab-btn.active {
        color: #60a5fa;
        border-bottom-color: #3b82f6;
    }
</style>
@endsection

@section('content')
<div class="page-header" style="margin-bottom: 24px;">
    <div>
        <a href="{{ route('admin.legal-categories.index') }}" style="color: var(--text-secondary); text-decoration: none; font-size: 13px; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 8px;">
            <i class="fa-solid fa-arrow-left"></i> Back to Legal Categories
        </a>
        <div style="display: flex; align-items: center; gap: 12px;">
            <div style="width: 38px; height: 38px; border-radius: 10px; background: {{ $category->color }}22; border: 1px solid {{ $category->color }}55; color: {{ $category->color }}; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                <i class="fa-solid {{ $category->icon }}"></i>
            </div>
            <div>
                <h1 class="page-title" style="margin-bottom: 2px;">{{ $category->name }}</h1>
                <p class="page-subtitle" style="margin-bottom: 0;">Explicitly link Library PDFs or custom legal reference URLs directly to this category.</p>
            </div>
        </div>
    </div>
    <div style="display: flex; gap: 10px;">
        <a href="{{ route('accounts.categories.show', $category->slug) }}" target="_blank" class="btn btn-secondary btn-action" style="background: rgba(59, 130, 246, 0.1); color: #60a5fa; border: 1px solid rgba(59, 130, 246, 0.25);">
            <i class="fa-solid fa-arrow-up-right-from-square"></i> View in User Dashboard
        </a>
        <a href="{{ route('admin.legal-categories.edit', $category->id) }}" class="btn btn-secondary btn-action">
            <i class="fa-solid fa-pen"></i> Edit Category
        </a>
    </div>
</div>

@if(session('success'))
    <div style="background: rgba(16, 185, 129, 0.1); border: 1px solid var(--success-color); color: var(--success-color); padding: 14px 18px; border-radius: 12px; margin-bottom: 24px; display: flex; align-items: center; gap: 10px;">
        <i class="fa-solid fa-circle-check"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif

<div class="row" style="display: flex; gap: 24px; flex-wrap: wrap;">
    <!-- Add Document Form -->
    <div style="flex: 1; min-width: 320px;">
        <div class="form-card">
            <h3 style="font-size: 16px; font-weight: 700; color: #fff; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-plus-circle" style="color: #60a5fa;"></i> Link Legal Document
            </h3>

            <div style="display: flex; border-bottom: 1px solid var(--border-color); margin-bottom: 18px;">
                <button type="button" class="tab-btn active" id="tab-from-library" onclick="switchMode('library')">
                    <i class="fa-solid fa-file-pdf"></i> From Library
                </button>
                <button type="button" class="tab-btn" id="tab-custom" onclick="switchMode('custom')">
                    <i class="fa-solid fa-globe"></i> Custom URL / Act
                </button>
            </div>

            <form action="{{ route('admin.legal-categories.documents.store', $category->id) }}" method="POST">
                @csrf

                <!-- Presets from Library -->
                <div id="library-picker-group" class="form-group">
                    <label class="form-label" for="library_select">Select Library PDF</label>
                    <select id="library_select" class="form-control" onchange="fillFromLibrary(this)">
                        <option value="">-- Choose a published PDF --</option>
                        @foreach($libraryPdfs as $lpdf)
                            <option value="{{ $lpdf->id }}"
                                data-title="{{ $lpdf->title }}"
                                data-url="{{ route('library.view', $lpdf->id) }}"
                                data-desc="{{ $lpdf->description }}"
                                data-downloadable="{{ $lpdf->is_downloadable ? '1' : '0' }}"
                                data-type="pdf">
                                {{ $lpdf->title }} ({{ $lpdf->category ?: 'General' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="doc_title">Document Title <span style="color: #ef4444;">*</span></label>
                    <input type="text" id="doc_title" name="title" class="form-control" placeholder="e.g. 1992 Fourth Republican Constitution" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="doc_url">Document Target URL <span style="color: #ef4444;">*</span></label>
                    <input type="text" id="doc_url" name="url" class="form-control" placeholder="e.g. /library/1/view or /new-laws/..." required>
                    <small style="color: var(--text-secondary); display: block; margin-top: 4px;">Can be relative or full link where user reads document.</small>
                </div>

                <div class="row" style="display: flex; gap: 14px;">
                    <div style="flex: 1;" class="form-group">
                        <label class="form-label" for="document_type">Document Type <span style="color: #ef4444;">*</span></label>
                        <select id="document_type" name="document_type" class="form-control" required>
                            <option value="pdf">PDF Document</option>
                            <option value="constitution">Constitutional Article</option>
                            <option value="acts">Act / Statute</option>
                            <option value="regulations">Subsidiary Legislation (L.I./C.I.)</option>
                            <option value="cases">Judicial Precedent</option>
                            <option value="customary">Customary Ruling</option>
                            <option value="international">International Treaty</option>
                        </select>
                    </div>

                    <div style="flex: 1;" class="form-group">
                        <label class="form-label" for="doc_year">Year <small>(Optional)</small></label>
                        <input type="text" id="doc_year" name="year" class="form-control" placeholder="e.g. 1992" maxlength="10">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="doc_citation">Citation / Reference <small>(Optional)</small></label>
                    <input type="text" id="doc_citation" name="citation" class="form-control" placeholder="e.g. Act 1059 or [2021] GHASC 12">
                </div>

                <div class="form-group">
                    <label class="form-label" for="doc_desc">Brief Note / Excerpt <small>(Optional)</small></label>
                    <textarea id="doc_desc" name="description" rows="2" class="form-control" placeholder="Short description shown in category document card..."></textarea>
                </div>

                <div class="form-group">
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; color: #fff; font-size: 13px;">
                        <input type="checkbox" id="is_downloadable" name="is_downloadable" value="1" style="accent-color: #3b82f6;">
                        Allow direct download of file
                    </label>
                </div>

                <button type="submit" class="btn btn-primary btn-action" style="width: 100%;">
                    <i class="fa-solid fa-link"></i> Link Document to Category
                </button>
            </form>
        </div>
    </div>

    <!-- Mapped Documents List -->
    <div style="flex: 2; min-width: 360px;">
        <div style="background: rgba(13, 20, 38, 0.6); border: 1px solid var(--border-color); border-radius: 14px; overflow: hidden;">
            <div style="padding: 16px 20px; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center;">
                <h3 style="font-size: 15px; font-weight: 700; color: #fff; margin: 0;">
                    Explicitly Linked Documents ({{ $category->documentMappings->count() }})
                </h3>
                <span style="font-size: 12px; color: var(--text-secondary);">
                    Category also pulls dynamically from: <strong>{{ implode(', ', $category->sources ?: ['None']) }}</strong>
                </span>
            </div>

            <div style="overflow-x: auto;">
                <table class="table cat-table" style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="border-bottom: 1px solid var(--border-color); background: rgba(255, 255, 255, 0.02);">
                            <th style="color: var(--text-secondary); width: 45%;">Document</th>
                            <th style="color: var(--text-secondary); width: 20%;">Type</th>
                            <th style="color: var(--text-secondary); width: 15%; text-align: center;">Year</th>
                            <th style="color: var(--text-secondary); width: 20%; text-align: right;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($category->documentMappings as $doc)
                            <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.04);">
                                <td>
                                    <div style="font-weight: 600; color: #fff;">{{ $doc->title }}</div>
                                    @if($doc->citation)
                                        <div style="font-size: 11.5px; color: #60a5fa;">{{ $doc->citation }}</div>
                                    @endif
                                    <a href="{{ $doc->url }}" target="_blank" style="font-size: 11px; color: var(--text-secondary); text-decoration: none;">
                                        <i class="fa-solid fa-arrow-up-right-from-square"></i> Open Link
                                    </a>
                                </td>
                                <td>
                                    <span style="font-size: 11.5px; font-weight: 600; padding: 3px 8px; border-radius: 6px; background: rgba(255,255,255,0.06); color: #cbd5e1;">
                                        {{ ucfirst($doc->document_type) }}
                                    </span>
                                </td>
                                <td style="text-align: center; color: var(--text-secondary);">
                                    {{ $doc->year ?: '-' }}
                                </td>
                                <td style="text-align: right;">
                                    <form action="{{ route('admin.legal-categories.documents.destroy', [$category->id, $doc->id]) }}" method="POST" onsubmit="return confirm('Remove document &quot;{{ $doc->title }}&quot; from this category?');" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-action" style="padding: 6px 10px; font-size: 11.5px; background: rgba(239, 68, 68, 0.12); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.25);" title="Remove">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align: center; padding: 36px; color: var(--text-secondary);">
                                    No manual documents linked yet. Documents are dynamically gathered from the category's enabled sources.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function switchMode(mode) {
        const libTab = document.getElementById('tab-from-library');
        const customTab = document.getElementById('tab-custom');
        const picker = document.getElementById('library-picker-group');

        if (mode === 'library') {
            libTab.classList.add('active');
            customTab.classList.remove('active');
            picker.style.display = 'block';
        } else {
            customTab.classList.add('active');
            libTab.classList.remove('active');
            picker.style.display = 'none';
        }
    }

    function fillFromLibrary(select) {
        const opt = select.options[select.selectedIndex];
        if (!opt || !opt.value) return;

        document.getElementById('doc_title').value = opt.getAttribute('data-title') || '';
        document.getElementById('doc_url').value = opt.getAttribute('data-url') || '';
        document.getElementById('doc_desc').value = opt.getAttribute('data-desc') || '';
        document.getElementById('document_type').value = opt.getAttribute('data-type') || 'pdf';
        document.getElementById('is_downloadable').checked = opt.getAttribute('data-downloadable') === '1';
    }
</script>
@endsection
