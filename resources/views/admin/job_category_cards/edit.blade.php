@extends('layouts.admin')

@section('title', 'Edit Job Category Card')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Edit Job Category Card</h1>
        <p class="page-subtitle">Update information, icon, colors, and order for card: <strong style="color: #fff;">{{ $card->title }}</strong></p>
    </div>
    <a href="{{ route('admin.job-category-cards.index') }}" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i> Back to Cards List
    </a>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 28px; align-items: flex-start;">

    <!-- Form Container -->
    <div class="card-table" style="padding: 32px; border-radius: 20px;">
        <form action="{{ route('admin.job-category-cards.update', $card->id) }}" method="POST" id="jobCardForm">
            @csrf
            @method('PUT')

            <div class="form-group" style="margin-bottom: 20px;">
                <label for="title" class="form-label" style="font-weight: 600; color: #fff; margin-bottom: 8px; display: block;">Card Title (Required)</label>
                <input type="text" id="title" name="title" class="form-control" placeholder="e.g. 1. Internships &amp; Attachments" value="{{ old('title', $card->title) }}" required>
                @error('title') <small style="color: var(--danger-color);">{{ $message }}</small> @enderror
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <label for="description" class="form-label" style="font-weight: 600; color: #fff; margin-bottom: 8px; display: block;">Description / Target Roles (Optional)</label>
                <textarea id="description" name="description" class="form-control" style="min-height: 90px;" placeholder="e.g. Law students, vacation clerkships">{{ old('description', $card->description) }}</textarea>
                @error('description') <small style="color: var(--danger-color);">{{ $message }}</small> @enderror
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div class="form-group">
                    <label for="icon" class="form-label" style="font-weight: 600; color: #fff; margin-bottom: 8px; display: block;">FontAwesome Icon Class (Required)</label>
                    <input type="text" id="icon" name="icon" class="form-control" placeholder="e.g. fa-solid fa-briefcase" value="{{ old('icon', $card->icon) }}" required>
                    <small style="color: var(--text-secondary); font-size: 12px; margin-top: 4px; display: block;">Supports FontAwesome 6 classes.</small>
                    @error('icon') <small style="color: var(--danger-color);">{{ $message }}</small> @enderror

                    <!-- Popular Icon Quick Picks -->
                    <div style="margin-top: 10px; display: flex; gap: 6px; flex-wrap: wrap;">
                        <span style="font-size: 11px; color: var(--text-secondary); width: 100%;">Quick Presets:</span>
                        <button type="button" class="btn btn-secondary" style="padding: 2px 8px; font-size: 11px;" onclick="selectIcon('fa-solid fa-graduation-cap')"><i class="fa-solid fa-graduation-cap"></i> Cap</button>
                        <button type="button" class="btn btn-secondary" style="padding: 2px 8px; font-size: 11px;" onclick="selectIcon('fa-solid fa-scale-balanced')"><i class="fa-solid fa-scale-balanced"></i> Scale</button>
                        <button type="button" class="btn btn-secondary" style="padding: 2px 8px; font-size: 11px;" onclick="selectIcon('fa-solid fa-user-tie')"><i class="fa-solid fa-user-tie"></i> Lawyer</button>
                        <button type="button" class="btn btn-secondary" style="padding: 2px 8px; font-size: 11px;" onclick="selectIcon('fa-solid fa-clipboard-list')"><i class="fa-solid fa-clipboard-list"></i> List</button>
                        <button type="button" class="btn btn-secondary" style="padding: 2px 8px; font-size: 11px;" onclick="selectIcon('fa-solid fa-shield-halved')"><i class="fa-solid fa-shield-halved"></i> Shield</button>
                        <button type="button" class="btn btn-secondary" style="padding: 2px 8px; font-size: 11px;" onclick="selectIcon('fa-solid fa-gavel')"><i class="fa-solid fa-gavel"></i> Gavel</button>
                    </div>
                </div>

                <div class="form-group">
                    <label for="sort_order" class="form-label" style="font-weight: 600; color: #fff; margin-bottom: 8px; display: block;">Display Sort Order (Required)</label>
                    <input type="number" id="sort_order" name="sort_order" class="form-control" value="{{ old('sort_order', $card->sort_order) }}" required>
                    <small style="color: var(--text-secondary); font-size: 12px; margin-top: 4px; display: block;">Lower numbers appear first on the page.</small>
                    @error('sort_order') <small style="color: var(--danger-color);">{{ $message }}</small> @enderror
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div class="form-group">
                    <label for="color" class="form-label" style="font-weight: 600; color: #fff; margin-bottom: 8px; display: block;">Icon Accent Color</label>
                    <div style="display: flex; gap: 8px; align-items: center;">
                        <input type="color" id="colorPicker" value="{{ $card->color ?: '#0f766e' }}" style="width: 44px; height: 38px; border: none; border-radius: 8px; cursor: pointer; background: transparent;" onchange="updateColorFromPicker(this.value)">
                        <input type="text" id="color" name="color" class="form-control" placeholder="#0f766e" value="{{ old('color', $card->color) }}" oninput="updateColorFromText(this.value)">
                    </div>
                    @error('color') <small style="color: var(--danger-color);">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label for="bg_color" class="form-label" style="font-weight: 600; color: #fff; margin-bottom: 8px; display: block;">Icon Background Pill</label>
                    <input type="text" id="bg_color" name="bg_color" class="form-control" placeholder="rgba(15, 118, 110, 0.15)" value="{{ old('bg_color', $card->bg_color) }}">
                    <small style="color: var(--text-secondary); font-size: 12px; margin-top: 4px; display: block;">CSS color/rgba string.</small>
                    @error('bg_color') <small style="color: var(--danger-color);">{{ $message }}</small> @enderror
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 24px;">
                <label for="link_url" class="form-label" style="font-weight: 600; color: #fff; margin-bottom: 8px; display: block;">Card Action Link / URL (Optional)</label>
                <input type="text" id="link_url" name="link_url" class="form-control" placeholder="e.g. /get-started or https://..." value="{{ old('link_url', $card->link_url) }}">
                <small style="color: var(--text-secondary); font-size: 12px; margin-top: 4px; display: block;">If specified, clicking the card will navigate to this link.</small>
                @error('link_url') <small style="color: var(--danger-color);">{{ $message }}</small> @enderror
            </div>

            <!-- Active Status Switch -->
            <div style="display: flex; align-items: center; justify-content: space-between; padding: 16px; background: rgba(255,255,255,0.02); border-radius: 12px; border: 1px solid var(--border-color); margin-bottom: 28px;">
                <div>
                    <span style="font-weight: 600; color: #fff; display: block;">Active Status</span>
                    <small style="color: var(--text-secondary); font-size: 12px;">Display this card publicly on the Jobs Board page.</small>
                </div>
                <label class="switch">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $card->is_active) ? 'checked' : '' }}>
                    <span class="slider"></span>
                </label>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center;">
                <button type="button" class="btn btn-danger" onclick="if(confirm('Delete this category card?')) document.getElementById('deleteCardForm').submit();">
                    <i class="fa-solid fa-trash"></i> Delete Card
                </button>
                <div style="display: flex; gap: 12px;">
                    <a href="{{ route('admin.job-category-cards.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary" style="padding: 10px 24px;">
                        <i class="fa-solid fa-floppy-disk mr-2"></i> Update Category Card
                    </button>
                </div>
            </div>
        </form>

        <form id="deleteCardForm" action="{{ route('admin.job-category-cards.destroy', $card->id) }}" method="POST" style="display: none;">
            @csrf
            @method('DELETE')
        </form>
    </div>

    <!-- Live Card Preview -->
    <div style="position: sticky; top: 20px;">
        <div style="font-size: 13px; font-weight: 700; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 12px;">
            <i class="fa-solid fa-eye" style="margin-right: 4px;"></i> Live Card Preview
        </div>

        <div style="background: rgba(17, 24, 39, 0.9); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 18px; padding: 26px 20px; display: flex; flex-direction: column; align-items: center; text-align: center; position: relative; overflow: hidden; box-shadow: 0 12px 30px rgba(0,0,0,0.4);">
            <!-- Gold ribbon corner -->
            <div style="position: absolute; top: 0; left: 0; width: 0; height: 0; border-top: 26px solid #0f766e; border-right: 26px solid transparent;"></div>

            <!-- Icon Wrap -->
            <div id="previewIconWrap" style="width: 52px; height: 52px; border-radius: 14px; background: {{ $card->bg_color ?: 'rgba(15, 118, 110, 0.15)' }}; color: {{ $card->color ?: '#0f766e' }}; display: flex; align-items: center; justify-content: center; font-size: 22px; margin-bottom: 16px;">
                <i id="previewIcon" class="{{ $card->icon ?: 'fa-solid fa-briefcase' }}"></i>
            </div>

            <h3 id="previewTitle" style="font-size: 16px; font-weight: 700; color: #ffffff; margin: 0 0 8px 0; line-height: 1.35;">
                {{ $card->title }}
            </h3>

            <p id="previewDesc" style="color: #94a3b8; font-size: 13.5px; line-height: 1.5; margin: 0;">
                {{ $card->description ?: 'No description provided.' }}
            </p>
        </div>

        <p style="font-size: 12px; color: var(--text-secondary); text-align: center; margin-top: 14px;">
            This matches the exact design on the public Jobs Board.
        </p>
    </div>

</div>

<script>
    function selectIcon(iconClass) {
        document.getElementById('icon').value = iconClass;
        updatePreview();
    }

    function hexToRgba(hex, alpha) {
        hex = hex.replace('#', '');
        if (hex.length === 3) {
            hex = hex.split('').map(c => c + c).join('');
        }
        if (hex.length === 6) {
            const r = parseInt(hex.substring(0, 2), 16);
            const g = parseInt(hex.substring(2, 4), 16);
            const b = parseInt(hex.substring(4, 6), 16);
            return `rgba(${r}, ${g}, ${b}, ${alpha})`;
        }
        return `rgba(15, 118, 110, ${alpha})`;
    }

    function updateColorFromPicker(hex) {
        document.getElementById('color').value = hex;
        document.getElementById('bg_color').value = hexToRgba(hex, 0.15);
        updatePreview();
    }

    function updateColorFromText(val) {
        if (val.startsWith('#') && (val.length === 4 || val.length === 7)) {
            document.getElementById('colorPicker').value = val;
            document.getElementById('bg_color').value = hexToRgba(val, 0.15);
        }
        updatePreview();
    }

    function updatePreview() {
        const title = document.getElementById('title').value || 'Sample Category Title';
        const desc = document.getElementById('description').value || '';
        const icon = document.getElementById('icon').value || 'fa-solid fa-briefcase';
        const color = document.getElementById('color').value || '#0f766e';
        const bgColor = document.getElementById('bg_color').value || 'rgba(15, 118, 110, 0.15)';

        document.getElementById('previewTitle').innerText = title;
        document.getElementById('previewDesc').innerText = desc;
        document.getElementById('previewIcon').className = icon;
        document.getElementById('previewIconWrap').style.color = color;
        document.getElementById('previewIconWrap').style.background = bgColor;
    }

    document.getElementById('title').addEventListener('input', updatePreview);
    document.getElementById('description').addEventListener('input', updatePreview);
    document.getElementById('icon').addEventListener('input', updatePreview);
    document.getElementById('bg_color').addEventListener('input', updatePreview);

    updatePreview();
</script>
@endsection
