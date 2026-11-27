@extends('layouts.admin')

@section('title', 'Upload PDF Document')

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
    .upload-zone {
        border: 2px dashed rgba(59, 130, 246, 0.35);
        background: rgba(59, 130, 246, 0.03);
        border-radius: 14px;
        padding: 36px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s ease;
        position: relative;
    }
    .upload-zone:hover {
        border-color: #3b82f6;
        background: rgba(59, 130, 246, 0.06);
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
    /* Switch */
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
        <h1 class="page-title">Upload New Library Document</h1>
        <p class="page-subtitle">Publish a PDF file to the users' dashboard. Select whether users can download it or only read it online.</p>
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
    <form action="{{ route('admin.library.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- File Upload Zone -->
        <div class="form-group">
            <label class="form-label">PDF File Document <span style="color: #ef4444;">*</span></label>
            <div class="upload-zone" onclick="document.getElementById('pdfFileInput').click()">
                <input type="file" name="pdf_file" id="pdfFileInput" accept=".pdf" style="display: none;" onchange="handleFileSelected(this)" required>
                <div style="width: 52px; height: 52px; border-radius: 12px; background: rgba(59, 130, 246, 0.12); color: #60a5fa; display: flex; align-items: center; justify-content: center; font-size: 24px; margin: 0 auto 12px;">
                    <i class="fa-solid fa-cloud-arrow-up"></i>
                </div>
                <div id="uploadPrompt">
                    <div style="font-weight: 700; color: #fff; font-size: 15px; margin-bottom: 4px;">Click to select or drag PDF file here</div>
                    <div style="font-size: 12.5px; color: var(--text-secondary);">Supports PDF files up to 100MB</div>
                </div>
                <div id="fileSelectedInfo" style="display: none; margin-top: 8px;">
                    <div style="font-weight: 700; color: #34d399; font-size: 14px; display: flex; align-items: center; justify-content: center; gap: 8px;">
                        <i class="fa-solid fa-file-pdf" style="color: #f87171;"></i>
                        <span id="selectedFileName">filename.pdf</span>
                    </div>
                    <div id="selectedFileSize" style="font-size: 12px; color: var(--text-secondary); margin-top: 2px;"></div>
                </div>
            </div>
        </div>

        <!-- Document Title -->
        <div class="form-group">
            <label class="form-label">Document Title <span style="color: #ef4444;">*</span></label>
            <input type="text" name="title" id="titleInput" value="{{ old('title') }}" class="form-control" placeholder="e.g., Supreme Court Practice Direction 2026, 1992 Constitution Commentary" required>
        </div>

        <!-- Category -->
        <div class="form-group">
            <label class="form-label">Category</label>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                <select name="category" id="categorySelect" class="form-control" onchange="toggleCustomCategory(this.value)">
                    <option value="General" {{ old('category') === 'General' ? 'selected' : '' }}>General Legal Resources</option>
                    <option value="Statutes & Acts" {{ old('category') === 'Statutes & Acts' ? 'selected' : '' }}>Statutes & Acts</option>
                    <option value="Constitutional Law" {{ old('category') === 'Constitutional Law' ? 'selected' : '' }}>Constitutional Law</option>
                    <option value="Practice Directions" {{ old('category') === 'Practice Directions' ? 'selected' : '' }}>Practice Directions & Rules</option>
                    <option value="Case Law Digests" {{ old('category') === 'Case Law Digests' ? 'selected' : '' }}>Case Law Digests</option>
                    <option value="Law Journal Articles" {{ old('category') === 'Law Journal Articles' ? 'selected' : '' }}>Law Journal Articles</option>
                    <option value="Court Forms" {{ old('category') === 'Court Forms' ? 'selected' : '' }}>Court Forms & Precedents</option>
                    @foreach($existingCategories as $cat)
                        @if(!in_array($cat, ['General', 'Statutes & Acts', 'Constitutional Law', 'Practice Directions', 'Case Law Digests', 'Law Journal Articles', 'Court Forms']))
                            <option value="{{ $cat }}" {{ old('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endif
                    @endforeach
                    <option value="__custom__">+ Enter Custom Category...</option>
                </select>
                <input type="text" name="custom_category" id="customCategoryInput" class="form-control" placeholder="Type new category name..." style="display: none;" value="{{ old('custom_category') }}">
            </div>
        </div>

        <!-- Description / Summary -->
        <div class="form-group">
            <label class="form-label">Brief Description / Notes <small>(Optional)</small></label>
            <textarea name="description" rows="3" class="form-control" placeholder="Brief summary of document content, citations, or author...">{{ old('description') }}</textarea>
        </div>

        <!-- Download Permission Toggle -->
        <div class="toggle-card">
            <div>
                <div style="font-size: 14.5px; font-weight: 700; color: #fff; display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-download" style="color: #10b981;"></i> Allow User Download
                </div>
                <div style="font-size: 12.5px; color: var(--text-secondary); margin-top: 2px;">
                    When enabled, users can download the PDF to their device. When disabled, the document is <strong>restricted to in-dashboard online reading only</strong>.
                </div>
            </div>
            <label class="switch">
                <input type="checkbox" name="is_downloadable" value="1" {{ old('is_downloadable', '1') ? 'checked' : '' }}>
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
                <input type="checkbox" name="is_published" value="1" {{ old('is_published', '1') ? 'checked' : '' }}>
                <span class="slider"></span>
            </label>
        </div>

        <!-- Buttons -->
        <div style="display: flex; gap: 12px; margin-top: 26px;">
            <button type="submit" class="btn btn-primary btn-action" style="padding: 11px 24px;">
                <i class="fa-solid fa-cloud-arrow-up"></i> Upload Document
            </button>
            <a href="{{ route('admin.library.index') }}" class="btn btn-secondary btn-action" style="padding: 11px 20px;">
                Cancel
            </a>
        </div>
    </form>
</div>

<script>
    function handleFileSelected(input) {
        if (input.files && input.files[0]) {
            const file = input.files[0];
            document.getElementById('uploadPrompt').style.display = 'none';
            document.getElementById('fileSelectedInfo').style.display = 'block';
            document.getElementById('selectedFileName').textContent = file.name;
            
            // Format size
            const sizeInMB = (file.size / (1024 * 1024)).toFixed(2);
            document.getElementById('selectedFileSize').textContent = sizeInMB + ' MB';

            // Auto-fill title if empty
            const titleInput = document.getElementById('titleInput');
            if (!titleInput.value.trim()) {
                const cleanName = file.name.replace(/\.[^/.]+$/, "").replace(/[_-]/g, " ");
                titleInput.value = cleanName.charAt(0).toUpperCase() + cleanName.slice(1);
            }
        }
    }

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
