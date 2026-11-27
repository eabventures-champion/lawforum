@extends('layouts.admin')

@section('title', 'Edit Library Document')

@section('styles')
<style>
    .form-card {
        background: rgba(13, 20, 38, 0.6);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 30px;
        max-width: 800px;
    }
    .form-group {
        margin-bottom: 22px;
    }
    .form-label {
        display: block;
        font-size: 13.5px;
        font-weight: 600;
        color: #fff;
        margin-bottom: 8px;
    }
    .form-label small {
        color: var(--text-secondary);
        font-weight: normal;
        margin-left: 6px;
    }
    .form-control {
        width: 100%;
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid var(--border-color);
        color: #fff;
        padding: 11px 14px;
        border-radius: 10px;
        font-size: 14px;
        outline: none;
        transition: border-color 0.2s;
    }
    .form-control:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
    }
    .toggle-card {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 16px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 14px;
    }
    .switch {
        position: relative;
        display: inline-block;
        width: 46px;
        height: 24px;
        flex-shrink: 0;
    }
    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }
    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(255, 255, 255, 0.15);
        transition: .3s;
        border-radius: 24px;
    }
    .slider:before {
        position: absolute;
        content: "";
        height: 18px;
        width: 18px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        transition: .3s;
        border-radius: 50%;
    }
    input:checked + .slider {
        background-color: #3b82f6;
    }
    input:checked + .slider:before {
        transform: translateX(22px);
    }
</style>
@endsection

@section('content')
<div class="page-header" style="margin-bottom: 24px;">
    <div>
        <a href="{{ route('admin.library.index') }}" style="color: var(--text-secondary); text-decoration: none; font-size: 13px; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 8px;">
            <i class="fa-solid fa-arrow-left"></i> Back to Library List
        </a>
        <h1 class="page-title">Edit Library Document</h1>
        <p class="page-subtitle">Update title, category, download permission, or replace the PDF file.</p>
    </div>
</div>

@if ($errors->any())
    <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); color: #f87171; padding: 14px 18px; border-radius: 12px; margin-bottom: 24px;">
        <ul style="margin: 0; padding-left: 20px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="form-card">
    <form action="{{ route('admin.library.update', $pdf->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Current File Banner -->
        <div style="background: rgba(59, 130, 246, 0.08); border: 1px solid rgba(59, 130, 246, 0.25); border-radius: 12px; padding: 14px 18px; margin-bottom: 22px; display: flex; align-items: center; justify-content: space-between; gap: 12px;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <i class="fa-solid fa-file-pdf" style="color: #f87171; font-size: 24px;"></i>
                <div>
                    <div style="font-weight: 700; color: #fff; font-size: 13.5px;">{{ $pdf->file_name }}</div>
                    <div style="font-size: 12px; color: var(--text-secondary);">Size: {{ $pdf->formatted_size }} &bull; {{ $pdf->views_count }} reads &bull; {{ $pdf->downloads_count }} downloads</div>
                </div>
            </div>
            <a href="{{ route('admin.library.preview', $pdf->id) }}" target="_blank" class="btn btn-secondary btn-action" style="padding: 6px 12px; font-size: 12px;">
                <i class="fa-solid fa-arrow-up-right-from-square"></i> View PDF
            </a>
        </div>

        <!-- Optional Replace File -->
        <div class="form-group">
            <label class="form-label">Replace PDF File <small>(Leave empty to keep existing file)</small></label>
            <input type="file" name="pdf_file" class="form-control" accept=".pdf">
        </div>

        <!-- Document Title -->
        <div class="form-group">
            <label class="form-label">Document Title <span style="color: #ef4444;">*</span></label>
            <input type="text" name="title" value="{{ old('title', $pdf->title) }}" class="form-control" required>
        </div>

        <!-- Category -->
        <div class="form-group">
            <label class="form-label">Category</label>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                <select name="category" id="categorySelect" class="form-control" onchange="toggleCustomCategory(this.value)">
                    @php
                        $presetCategories = ['General', 'Statutes & Acts', 'Constitutional Law', 'Practice Directions', 'Case Law Digests', 'Law Journal Articles', 'Court Forms'];
                        $allCategories = array_unique(array_merge($presetCategories, $existingCategories->toArray()));
                    @endphp
                    @foreach($allCategories as $cat)
                        <option value="{{ $cat }}" {{ old('category', $pdf->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                    <option value="__custom__">+ Enter Custom Category...</option>
                </select>
                <input type="text" name="custom_category" id="customCategoryInput" class="form-control" placeholder="Type new category name..." style="display: none;" value="{{ old('custom_category') }}">
            </div>
        </div>

        <!-- Description / Summary -->
        <div class="form-group">
            <label class="form-label">Brief Description / Notes <small>(Optional)</small></label>
            <textarea name="description" rows="3" class="form-control">{{ old('description', $pdf->description) }}</textarea>
        </div>

        <!-- Download Permission Toggle -->
        <div class="toggle-card">
            <div>
                <div style="font-size: 14.5px; font-weight: 700; color: #fff; display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-download" style="color: #10b981;"></i> Allow User Download
                </div>
                <div style="font-size: 12.5px; color: var(--text-secondary); margin-top: 2px;">
                    When enabled, users can download the PDF. When disabled, the document is <strong>restricted to in-dashboard online reading only</strong>.
                </div>
            </div>
            <label class="switch">
                <input type="checkbox" name="is_downloadable" value="1" {{ old('is_downloadable', $pdf->is_downloadable) ? 'checked' : '' }}>
                <span class="slider"></span>
            </label>
        </div>

        <!-- Publish Toggle -->
        <div class="toggle-card">
            <div>
                <div style="font-size: 14.5px; font-weight: 700; color: #fff; display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-eye" style="color: #3b82f6;"></i> Publish to User Library
                </div>
                <div style="font-size: 12.5px; color: var(--text-secondary); margin-top: 2px;">
                    Visible to logged-in users under the <strong>Library</strong> menu in their dashboard.
                </div>
            </div>
            <label class="switch">
                <input type="checkbox" name="is_published" value="1" {{ old('is_published', $pdf->is_published) ? 'checked' : '' }}>
                <span class="slider"></span>
            </label>
        </div>

        <!-- Buttons -->
        <div style="display: flex; gap: 12px; margin-top: 26px;">
            <button type="submit" class="btn btn-primary btn-action" style="padding: 11px 24px;">
                <i class="fa-solid fa-check"></i> Save Changes
            </button>
            <a href="{{ route('admin.library.index') }}" class="btn btn-secondary btn-action" style="padding: 11px 20px;">
                Cancel
            </a>
        </div>
    </form>
</div>

<script>
    function toggleCustomCategory(val) {
        const customInput = document.getElementById('customCategoryInput');
        if (val === '__custom__') {
            customInput.style.display = 'block';
            customInput.focus();
        } else {
            customInput.style.display = 'none';
        }
    }
</script>
@endsection
