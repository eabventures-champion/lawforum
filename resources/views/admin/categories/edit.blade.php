@extends('layouts.admin')

@section('title', 'Edit Category: ' . $category->name)

@section('styles')
<style>
    .form-card {
        background: rgba(13, 20, 38, 0.6);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 30px;
        max-width: 860px;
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
    .source-box {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 14px 16px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .source-box:hover {
        background: rgba(59, 130, 246, 0.05);
        border-color: rgba(59, 130, 246, 0.3);
    }
    .source-box input[type="checkbox"] {
        margin-top: 3px;
        width: 17px;
        height: 17px;
        accent-color: #3b82f6;
        cursor: pointer;
    }
    .color-swatch {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        cursor: pointer;
        border: 2px solid transparent;
        display: inline-block;
        transition: transform 0.15s;
    }
    .color-swatch:hover {
        transform: scale(1.1);
    }
    .color-swatch.active {
        border-color: #fff;
        box-shadow: 0 0 0 2px #3b82f6;
    }
</style>
@endsection

@section('content')
<div class="page-header" style="margin-bottom: 24px;">
    <div>
        <a href="{{ route('admin.legal-categories.index') }}" style="color: var(--text-secondary); text-decoration: none; font-size: 13px; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 8px;">
            <i class="fa-solid fa-arrow-left"></i> Back to Legal Categories
        </a>
        <h1 class="page-title">Edit Category: {{ $category->name }}</h1>
        <p class="page-subtitle">Update description, visual badges, display order, or mapped document sources.</p>
    </div>
    <div style="display: flex; gap: 10px;">
        <a href="{{ route('admin.legal-categories.documents', $category->id) }}" class="btn btn-secondary btn-action" style="background: rgba(59, 130, 246, 0.1); color: #60a5fa; border: 1px solid rgba(59, 130, 246, 0.25);">
            <i class="fa-solid fa-link"></i> Manage Documents ({{ $category->documentMappings()->count() }})
        </a>
    </div>
</div>

@if(isset($errors) && $errors->any())
    <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid var(--danger-color); color: var(--danger-color); padding: 14px 18px; border-radius: 12px; margin-bottom: 24px;">
        <div style="font-weight: 600; margin-bottom: 6px;">Please correct the errors below:</div>
        <ul style="margin: 0; padding-left: 20px; font-size: 13px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="form-card">
    <form action="{{ route('admin.legal-categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row" style="display: flex; gap: 20px; flex-wrap: wrap;">
            <div style="flex: 2; min-width: 280px;" class="form-group">
                <label class="form-label" for="name">Category Name <span style="color: #ef4444;">*</span></label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $category->name) }}" required>
            </div>

            <div style="flex: 1; min-width: 200px;" class="form-group">
                <label class="form-label" for="badge_text">Badge / Subtitle <small>(Optional)</small></label>
                <input type="text" id="badge_text" name="badge_text" class="form-control" value="{{ old('badge_text', $category->badge_text) }}">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="slug">URL Slug <span style="color: #ef4444;">*</span></label>
            <input type="text" id="slug" name="slug" class="form-control" value="{{ old('slug', $category->slug) }}" required>
            <small style="color: var(--text-secondary); display: block; margin-top: 5px;">Category URL: <code>{{ url('/accounts/categories') }}/{{ $category->slug }}</code></small>
        </div>

        <div class="form-group">
            <label class="form-label" for="description">Detailed Description <span style="color: #ef4444;">*</span></label>
            <textarea id="description" name="description" rows="5" class="form-control" required>{{ old('description', $category->description) }}</textarea>
            <small style="color: var(--text-secondary); display: block; margin-top: 5px;">This description appears prominently to users when they view the Library and Category explorer.</small>
        </div>

        <div class="row" style="display: flex; gap: 20px; flex-wrap: wrap;">
            <div style="flex: 1; min-width: 220px;" class="form-group">
                <label class="form-label" for="icon">Icon Class (FontAwesome)</label>
                <div style="position: relative;">
                    <input type="text" id="icon" name="icon" class="form-control" value="{{ old('icon', $category->icon) }}" style="padding-left: 38px;">
                    <i id="icon-preview" class="fa-solid {{ $category->icon }}" style="position: absolute; left: 14px; top: 13px; color: {{ $category->color }};"></i>
                </div>
            </div>

            <div style="flex: 1; min-width: 220px;" class="form-group">
                <label class="form-label" for="color">Theme Color</label>
                <div style="display: flex; gap: 8px; align-items: center;">
                    <input type="color" id="color" name="color" value="{{ old('color', $category->color) }}" style="width: 44px; height: 42px; border: none; border-radius: 8px; background: transparent; cursor: pointer;">
                    <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                        <span class="color-swatch" data-color="#3b82f6" style="background: #3b82f6;" title="Blue"></span>
                        <span class="color-swatch" data-color="#10b981" style="background: #10b981;" title="Emerald"></span>
                        <span class="color-swatch" data-color="#8b5cf6" style="background: #8b5cf6;" title="Purple"></span>
                        <span class="color-swatch" data-color="#f59e0b" style="background: #f59e0b;" title="Amber"></span>
                        <span class="color-swatch" data-color="#ec4899" style="background: #ec4899;" title="Rose"></span>
                        <span class="color-swatch" data-color="#06b6d4" style="background: #06b6d4;" title="Cyan"></span>
                    </div>
                </div>
            </div>

            <div style="flex: 1; min-width: 140px;" class="form-group">
                <label class="form-label" for="order">Display Order</label>
                <input type="number" id="order" name="order" class="form-control" value="{{ old('order', $category->order) }}" min="0">
            </div>
        </div>

        @php $sources = old('sources', $category->sources ?: []); @endphp

        <div class="form-group" style="margin-top: 10px;">
            <label class="form-label">
                Dynamic Document Sources <small>(Select which platform tables populate this category)</small>
            </label>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 12px; margin-top: 8px;">
                <label class="source-box">
                    <input type="checkbox" name="sources[]" value="constitution" {{ in_array('constitution', $sources) ? 'checked' : '' }}>
                    <div>
                        <div style="font-weight: 600; color: #fff; font-size: 13.5px;">1992 Constitution</div>
                        <div style="font-size: 11.5px; color: var(--text-secondary);">Articles, preamble & constitutional structure</div>
                    </div>
                </label>

                <label class="source-box">
                    <input type="checkbox" name="sources[]" value="post1992_acts" {{ in_array('post1992_acts', $sources) ? 'checked' : '' }}>
                    <div>
                        <div style="font-weight: 600; color: #fff; font-size: 13.5px;">Acts of Parliament (Post-1992)</div>
                        <div style="font-size: 11.5px; color: var(--text-secondary);">Fourth Republican statutory enactments</div>
                    </div>
                </label>

                <label class="source-box">
                    <input type="checkbox" name="sources[]" value="pre1992_acts" {{ in_array('pre1992_acts', $sources) ? 'checked' : '' }}>
                    <div>
                        <div style="font-weight: 600; color: #fff; font-size: 13.5px;">Pre-1992 Legislation & Decrees</div>
                        <div style="font-size: 11.5px; color: var(--text-secondary);">Historical statutory acts and decrees in force</div>
                    </div>
                </label>

                <label class="source-box">
                    <input type="checkbox" name="sources[]" value="regulations" {{ in_array('regulations', $sources) ? 'checked' : '' }}>
                    <div>
                        <div style="font-weight: 600; color: #fff; font-size: 13.5px;">Subsidiary Legislation (LI, CI, EI)</div>
                        <div style="font-size: 11.5px; color: var(--text-secondary);">Legislative, Constitutional & Executive Instruments</div>
                    </div>
                </label>

                <label class="source-box">
                    <input type="checkbox" name="sources[]" value="cases" {{ in_array('cases', $sources) ? 'checked' : '' }}>
                    <div>
                        <div style="font-weight: 600; color: #fff; font-size: 13.5px;">Case Precedents & Judgments</div>
                        <div style="font-size: 11.5px; color: var(--text-secondary);">Supreme Court & Court of Appeal rulings</div>
                    </div>
                </label>

                <label class="source-box">
                    <input type="checkbox" name="sources[]" value="customary" {{ in_array('customary', $sources) ? 'checked' : '' }}>
                    <div>
                        <div style="font-weight: 600; color: #fff; font-size: 13.5px;">Customary Law Jurisprudence</div>
                        <div style="font-size: 11.5px; color: var(--text-secondary);">Chieftaincy, customary tenure & tradition cases</div>
                    </div>
                </label>

                <label class="source-box">
                    <input type="checkbox" name="sources[]" value="international" {{ in_array('international', $sources) ? 'checked' : '' }}>
                    <div>
                        <div style="font-weight: 600; color: #fff; font-size: 13.5px;">International Law & Treaties</div>
                        <div style="font-size: 11.5px; color: var(--text-secondary);">International treaties & comparative constitutions</div>
                    </div>
                </label>

                <label class="source-box">
                    <input type="checkbox" name="sources[]" value="library_pdfs" {{ in_array('library_pdfs', $sources) ? 'checked' : '' }}>
                    <div>
                        <div style="font-weight: 600; color: #fff; font-size: 13.5px;">PDF Library Uploads</div>
                        <div style="font-size: 11.5px; color: var(--text-secondary);">Include published PDF documents from Library</div>
                    </div>
                </label>
            </div>
        </div>

        <div class="form-group" style="margin-top: 15px;">
            <label class="source-box" style="cursor: pointer;">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }}>
                <div>
                    <div style="font-weight: 600; color: #fff; font-size: 14px;">Active & Visible to Users</div>
                    <div style="font-size: 12px; color: var(--text-secondary);">When enabled, this category and its legal documents will appear on the user dashboard.</div>
                </div>
            </label>
        </div>

        <div style="display: flex; gap: 12px; justify-content: flex-end; margin-top: 30px; padding-top: 20px; border-top: 1px solid var(--border-color);">
            <a href="{{ route('admin.legal-categories.index') }}" class="btn btn-secondary btn-action">Cancel</a>
            <button type="submit" class="btn btn-primary btn-action">
                <i class="fa-solid fa-check"></i> Save Changes
            </button>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('icon').addEventListener('input', function() {
        const preview = document.getElementById('icon-preview');
        preview.className = 'fa-solid ' + (this.value || 'fa-scale-balanced');
    });

    document.querySelectorAll('.color-swatch').forEach(swatch => {
        swatch.addEventListener('click', function() {
            const color = this.getAttribute('data-color');
            document.getElementById('color').value = color;
            document.querySelectorAll('.color-swatch').forEach(s => s.classList.remove('active'));
            this.classList.add('active');
        });
    });
</script>
@endsection
