@extends('layouts.admin')

@section('title', 'Manage Blog Topic Categories')

@section('content')
<div class="page-header" style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 16px;">
    <div>
        <h1 class="page-title">Blog Topic Categories</h1>
        <p class="page-subtitle">Organise articles into focused legal categories and practice areas.</p>
    </div>
    <a href="{{ route('admin.blog.index') }}" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 6px;">
        <i class="fa-solid fa-arrow-left"></i> Back to Blog Articles
    </a>
</div>

@if(session('success'))
    <div style="background: rgba(16, 185, 129, 0.1); border: 1px solid var(--success-color); color: var(--success-color); padding: 14px 18px; border-radius: 12px; margin-bottom: 24px; display: flex; align-items: center; gap: 10px;">
        <i class="fa-solid fa-circle-check"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif

@if($errors->any())
    <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.35); color: #fca5a5; padding: 14px 18px; border-radius: 12px; margin-bottom: 24px;">
        <ul style="margin: 0; padding-left: 20px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div style="display: grid; grid-template-columns: 360px minmax(0, 1fr); gap: 24px; align-items: start;">
    <!-- Add Category Form -->
    <div class="card-table" style="padding: 24px; border-radius: 16px;">
        <h3 style="font-size: 16px; font-weight: 700; color: #fff; margin: 0 0 16px; display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-plus-circle" style="color: #3b82f6;"></i> Add New Category
        </h3>

        <form action="{{ route('admin.blog-categories.store') }}" method="POST">
            @csrf
            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 13px; font-weight: 600; color: #fff; margin-bottom: 6px;">Category Name</label>
                <input type="text" name="name" class="form-control" required placeholder="e.g. Maritime Law" style="width: 100%;">
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 13px; font-weight: 600; color: #fff; margin-bottom: 6px;">Description (Optional)</label>
                <textarea name="description" class="form-control" rows="2" placeholder="Short description..." style="width: 100%;"></textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 16px;">
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #fff; margin-bottom: 6px;">Color</label>
                    <input type="text" name="color" class="form-control" value="#3b82f6" placeholder="#3b82f6" style="width: 100%;">
                </div>
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #fff; margin-bottom: 6px;">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="0" style="width: 100%;">
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 13px; font-weight: 600; color: #fff; margin-bottom: 6px;">FontAwesome Icon (Optional)</label>
                <input type="text" name="icon" class="form-control" placeholder="fa-solid fa-anchor" style="width: 100%;">
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
                <i class="fa-solid fa-check"></i> Save Category
            </button>
        </form>
    </div>

    <!-- Categories List -->
    <div class="card-table">
        <div class="table-header">
            <h2 class="table-title">Existing Categories ({{ $categories->count() }})</h2>
        </div>
        <table class="custom-table">
            <thead>
                <tr>
                    <th style="width: 50px;">Icon</th>
                    <th>Category Name &amp; Slug</th>
                    <th style="width: 90px; text-align: center;">Articles</th>
                    <th style="width: 90px; text-align: center;">Status</th>
                    <th style="width: 130px; text-align: right;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $cat)
                    <tr>
                        <td>
                            <div style="width: 34px; height: 34px; border-radius: 8px; background: {{ $cat->color ? $cat->color . '22' : 'rgba(59,130,246,0.15)' }}; color: {{ $cat->color ?: '#3b82f6' }}; display: flex; align-items: center; justify-content: center; font-size: 14px;">
                                <i class="{{ $cat->icon ?: 'fa-solid fa-folder' }}"></i>
                            </div>
                        </td>
                        <td>
                            <div style="font-weight: 700; color: #fff; font-size: 14.5px;">{{ $cat->name }}</div>
                            <div style="margin-top: 4px; display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                <code style="color: #93c5fd; background: rgba(59, 130, 246, 0.12); border: 1px solid rgba(59, 130, 246, 0.25); padding: 1px 6px; border-radius: 4px; font-size: 11.5px;">{{ $cat->slug }}</code>
                                @if($cat->description)
                                    <span style="color: var(--text-secondary); font-size: 11.5px;">{{ $cat->description }}</span>
                                @endif
                            </div>
                        </td>
                        <td style="font-weight: 600; color: #fff; text-align: center;">
                            {{ $cat->posts_count }}
                        </td>
                        <td style="text-align: center;">
                            <form action="{{ route('admin.blog-categories.toggle', $cat->id) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="badge" style="cursor: pointer; border: none; font-size: 11px; padding: 4px 8px; border-radius: 6px; {{ $cat->is_active ? 'background: rgba(16, 185, 129, 0.15); color: #10b981;' : 'background: rgba(239, 68, 68, 0.15); color: #ef4444;' }}">
                                    {{ $cat->is_active ? 'Active' : 'Hidden' }}
                                </button>
                            </form>
                        </td>
                        <td style="text-align: right;">
                            <div style="display: inline-flex; gap: 6px; align-items: center;">
                                <button type="button" class="btn btn-secondary btn-action" style="padding: 5px 8px; font-size: 11px;" title="Edit Category"
                                        onclick="openEditCategoryModal({{ json_encode([
                                            'id' => $cat->id,
                                            'name' => $cat->name,
                                            'description' => $cat->description ?? '',
                                            'color' => $cat->color ?? '#3b82f6',
                                            'sort_order' => $cat->sort_order ?? 0,
                                            'icon' => $cat->icon ?? '',
                                            'update_url' => route('admin.blog-categories.update', $cat->id)
                                        ]) }})">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>

                                <form action="{{ route('admin.blog-categories.destroy', $cat->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Delete this category? Associated articles will become uncategorised.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-action" style="padding: 5px 8px; font-size: 11px;" title="Delete Category">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding: 30px; text-align: center; color: var(--text-secondary);">No categories found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Edit Category Modal -->
<div id="editCategoryModal" style="display: none; position: fixed; inset: 0; z-index: 99999; background: rgba(0, 0, 0, 0.7); backdrop-filter: blur(6px); align-items: center; justify-content: center; padding: 16px;">
    <div style="background: #0f172a; border: 1px solid rgba(255, 255, 255, 0.12); border-radius: 18px; width: 100%; max-width: 480px; padding: 24px; box-shadow: 0 25px 60px rgba(0,0,0,0.6);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 12px;">
            <h3 style="font-size: 17px; font-weight: 700; color: #fff; margin: 0; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-pen-to-square" style="color: #3b82f6;"></i> Edit Category
            </h3>
            <button type="button" onclick="closeEditCategoryModal()" style="background: none; border: none; color: var(--text-secondary); font-size: 20px; cursor: pointer; padding: 0;">&times;</button>
        </div>

        <form id="editCategoryForm" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 13px; font-weight: 600; color: #fff; margin-bottom: 6px;">Category Name</label>
                <input type="text" name="name" id="edit_cat_name" class="form-control" required style="width: 100%;">
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 13px; font-weight: 600; color: #fff; margin-bottom: 6px;">Description (Optional)</label>
                <textarea name="description" id="edit_cat_desc" class="form-control" rows="2" style="width: 100%;"></textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 16px;">
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #fff; margin-bottom: 6px;">Color</label>
                    <input type="text" name="color" id="edit_cat_color" class="form-control" style="width: 100%;">
                </div>
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #fff; margin-bottom: 6px;">Sort Order</label>
                    <input type="number" name="sort_order" id="edit_cat_sort" class="form-control" style="width: 100%;">
                </div>
            </div>

            <div style="margin-bottom: 22px;">
                <label style="display: block; font-size: 13px; font-weight: 600; color: #fff; margin-bottom: 6px;">FontAwesome Icon (Optional)</label>
                <input type="text" name="icon" id="edit_cat_icon" class="form-control" style="width: 100%;">
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" onclick="closeEditCategoryModal()" class="btn btn-secondary">Cancel</button>
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Update Category</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditCategoryModal(data) {
        document.getElementById('editCategoryForm').action = data.update_url;
        document.getElementById('edit_cat_name').value = data.name;
        document.getElementById('edit_cat_desc').value = data.description || '';
        document.getElementById('edit_cat_color').value = data.color || '#3b82f6';
        document.getElementById('edit_cat_sort').value = data.sort_order || 0;
        document.getElementById('edit_cat_icon').value = data.icon || '';

        const modal = document.getElementById('editCategoryModal');
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closeEditCategoryModal() {
        const modal = document.getElementById('editCategoryModal');
        modal.style.display = 'none';
        document.body.style.overflow = '';
    }

    document.getElementById('editCategoryModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeEditCategoryModal();
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeEditCategoryModal();
        }
    });
</script>
@endsection
