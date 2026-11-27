@extends('layouts.admin')

@section('title', 'Header Navigation Menus')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Header Navigation Menus</h1>
        <p class="page-subtitle">Configure, disable, edit, reorder, or hide menu links in the header navbar.</p>
    </div>
    <a href="{{ route('navigation-menus.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i> Create Menu Item
    </a>
</div>

@if(session('success'))
    <div style="background: rgba(16, 185, 129, 0.1); border: 1px solid var(--success-color); color: var(--success-color); padding: 16px; border-radius: 12px; margin-bottom: 24px; display: flex; align-items: center; gap: 10px;">
        <i class="fa-solid fa-circle-check"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif

<div class="card-table">
    <div class="table-header">
        <h2 class="table-title">All Navigation Menus & Submenus</h2>
    </div>

    <table class="custom-table">
        <thead>
            <tr>
                <th style="width: 250px;">Menu Title</th>
                <th>Link / Target</th>
                <th style="width: 100px;">Order</th>
                <th style="width: 150px;">Type</th>
                <th style="width: 120px;">Status</th>
                <th style="width: 200px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($menus as $menu)
                {{-- Parent Row --}}
                <tr style="background: rgba(255, 255, 255, 0.02);">
                    <td style="font-weight: 700; color: #fff; font-size: 15px;">
                        @if($menu->is_dropdown)
                            <i class="fa-solid fa-folder-open" style="color: var(--primary-color); margin-right: 8px;"></i>
                        @else
                            <i class="fa-solid fa-link" style="color: var(--text-secondary); margin-right: 8px;"></i>
                        @endif
                        {{ $menu->title }}
                    </td>
                    <td>
                        @if($menu->is_dropdown)
                            <span style="color: var(--text-secondary); font-size: 13px;">Dropdown Menu Parent</span>
                        @elseif($menu->custom_content)
                            <code style="color: var(--accent-light);">/page/{{ $menu->slug }}</code>
                        @else
                            <code style="color: var(--text-secondary);">{{ $menu->url }}</code>
                        @endif
                    </td>
                    <td>{{ $menu->order }}</td>
                    <td>
                        @if($menu->is_dropdown)
                            <span class="badge badge-accent">Dropdown Parent</span>
                        @elseif($menu->custom_content)
                            <span class="badge" style="background: rgba(16, 185, 129, 0.1); color: var(--success-color); border: 1px solid rgba(16, 185, 129, 0.2);">Custom Page</span>
                        @else
                            <span class="badge" style="background: rgba(59, 130, 246, 0.1); color: var(--primary-color); border: 1px solid rgba(59, 130, 246, 0.2);">Direct URL</span>
                        @endif
                    </td>
                    <td>
                        <form action="{{ route('navigation-menus.toggle', $menu->id) }}" method="POST" style="margin: 0; display: inline-block;">
                            @csrf
                            <button type="submit" title="Click to {{ $menu->is_active ? 'Hide from Header' : 'Show in Header' }}" style="background: {{ $menu->is_active ? 'rgba(16, 185, 129, 0.15)' : 'rgba(239, 68, 68, 0.15)' }}; color: {{ $menu->is_active ? 'var(--success-color)' : 'var(--danger-color)' }}; border: 1px solid {{ $menu->is_active ? 'rgba(16, 185, 129, 0.3)' : 'rgba(239, 68, 68, 0.3)' }}; cursor: pointer; padding: 5px 12px; border-radius: 20px; font-weight: 600; font-size: 12px; display: inline-flex; align-items: center; gap: 6px; transition: all 0.2s;">
                                <i class="fa-solid {{ $menu->is_active ? 'fa-eye' : 'fa-eye-slash' }}"></i>
                                <span>{{ $menu->is_active ? 'Active' : 'Hidden' }}</span>
                            </button>
                        </form>
                    </td>
                    <td>
                        <div style="display: flex; gap: 8px;">
                            <a href="{{ route('navigation-menus.edit', $menu->id) }}" class="btn btn-secondary btn-action" style="padding: 6px 12px; font-size: 12px;">
                                <i class="fa-solid fa-pen-to-square"></i> Edit
                            </a>
                            <form action="{{ route('navigation-menus.destroy', $menu->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this menu item? Deleting a parent dropdown menu will delete all its child links!')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-action" style="padding: 6px 12px; font-size: 12px;">
                                    <i class="fa-solid fa-trash"></i> Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>

                {{-- Child Rows --}}
                @if($menu->is_dropdown && $menu->children->count() > 0)
                    @foreach($menu->children as $child)
                        <tr>
                            <td style="padding-left: 40px; color: var(--text-secondary); font-size: 14px;">
                                <i class="fa-solid fa-arrow-turn-up" style="transform: rotate(90deg); margin-right: 8px; color: var(--border-hover); font-size: 11px;"></i>
                                @if($child->is_dropdown)
                                    <i class="fa-solid fa-folder" style="color: var(--gold); font-size: 12px; margin-right: 4px;"></i>
                                @else
                                    <i class="fa-solid fa-link" style="color: var(--text-muted); font-size: 12px; margin-right: 4px;"></i>
                                @endif
                                {{ $child->title }}
                            </td>
                            <td>
                                @if($child->is_dropdown)
                                    <span style="color: var(--text-secondary); font-size: 13px;">Sub-Dropdown Group</span>
                                @elseif($child->custom_content)
                                    <code style="color: var(--accent-light);">/page/{{ $child->slug }}</code>
                                @else
                                    <code style="color: var(--text-secondary);">{{ $child->url }}</code>
                                @endif
                            </td>
                            <td>{{ $child->order }}</td>
                            <td>
                                @if($child->is_dropdown)
                                    <span class="badge" style="background: rgba(245, 158, 11, 0.1); color: var(--gold); border: 1px solid rgba(245, 158, 11, 0.2);">Sub-Dropdown</span>
                                @elseif($child->custom_content)
                                    <span class="badge" style="background: rgba(16, 185, 129, 0.1); color: var(--success-color); border: 1px solid rgba(16, 185, 129, 0.2);">Custom Page</span>
                                @else
                                    <span class="badge" style="background: rgba(59, 130, 246, 0.1); color: var(--primary-color); border: 1px solid rgba(59, 130, 246, 0.2);">Direct URL</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('navigation-menus.toggle', $child->id) }}" method="POST" style="margin: 0; display: inline-block;">
                                    @csrf
                                    <button type="submit" title="Click to {{ $child->is_active ? 'Hide from Header' : 'Show in Header' }}" style="background: {{ $child->is_active ? 'rgba(16, 185, 129, 0.15)' : 'rgba(239, 68, 68, 0.15)' }}; color: {{ $child->is_active ? 'var(--success-color)' : 'var(--danger-color)' }}; border: 1px solid {{ $child->is_active ? 'rgba(16, 185, 129, 0.3)' : 'rgba(239, 68, 68, 0.3)' }}; cursor: pointer; padding: 5px 12px; border-radius: 20px; font-weight: 600; font-size: 12px; display: inline-flex; align-items: center; gap: 6px; transition: all 0.2s;">
                                        <i class="fa-solid {{ $child->is_active ? 'fa-eye' : 'fa-eye-slash' }}"></i>
                                        <span>{{ $child->is_active ? 'Active' : 'Hidden' }}</span>
                                    </button>
                                </form>
                            </td>
                            <td>
                                <div style="display: flex; gap: 8px;">
                                    <a href="{{ route('navigation-menus.edit', $child->id) }}" class="btn btn-secondary btn-action" style="padding: 6px 12px; font-size: 12px;">
                                        <i class="fa-solid fa-pen-to-square"></i> Edit
                                    </a>
                                    <form action="{{ route('navigation-menus.destroy', $child->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this link?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-action" style="padding: 6px 12px; font-size: 12px;">
                                            <i class="fa-solid fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        {{-- Grandchild Rows (3rd level) --}}
                        @if($child->is_dropdown && $child->children->count() > 0)
                            @foreach($child->children as $grandchild)
                                <tr>
                                    <td style="padding-left: 76px; color: var(--text-muted); font-size: 13px;">
                                        <i class="fa-solid fa-arrow-turn-up" style="transform: rotate(90deg); margin-right: 6px; color: var(--border-color); font-size: 10px;"></i>
                                        <i class="fa-solid fa-arrow-turn-up" style="transform: rotate(90deg); margin-right: 6px; color: var(--border-color); font-size: 10px;"></i>
                                        <i class="fa-solid fa-link" style="color: var(--text-muted); font-size: 11px; margin-right: 4px;"></i>
                                        {{ $grandchild->title }}
                                    </td>
                                    <td>
                                        @if($grandchild->custom_content)
                                            <code style="color: var(--accent-light);">/page/{{ $grandchild->slug }}</code>
                                        @else
                                            <code style="color: var(--text-muted);">{{ $grandchild->url }}</code>
                                        @endif
                                    </td>
                                    <td>{{ $grandchild->order }}</td>
                                    <td>
                                        @if($grandchild->custom_content)
                                            <span class="badge" style="background: rgba(16, 185, 129, 0.1); color: var(--success-color); border: 1px solid rgba(16, 185, 129, 0.2);">Custom Page</span>
                                        @else
                                            <span class="badge" style="background: rgba(59, 130, 246, 0.1); color: var(--primary-color); border: 1px solid rgba(59, 130, 246, 0.2);">Direct URL</span>
                                        @endif
                                    </td>
                                    <td>
                                        <form action="{{ route('navigation-menus.toggle', $grandchild->id) }}" method="POST" style="margin: 0; display: inline-block;">
                                            @csrf
                                            <button type="submit" title="Click to {{ $grandchild->is_active ? 'Hide from Header' : 'Show in Header' }}" style="background: {{ $grandchild->is_active ? 'rgba(16, 185, 129, 0.15)' : 'rgba(239, 68, 68, 0.15)' }}; color: {{ $grandchild->is_active ? 'var(--success-color)' : 'var(--danger-color)' }}; border: 1px solid {{ $grandchild->is_active ? 'rgba(16, 185, 129, 0.3)' : 'rgba(239, 68, 68, 0.3)' }}; cursor: pointer; padding: 5px 12px; border-radius: 20px; font-weight: 600; font-size: 12px; display: inline-flex; align-items: center; gap: 6px; transition: all 0.2s;">
                                                <i class="fa-solid {{ $grandchild->is_active ? 'fa-eye' : 'fa-eye-slash' }}"></i>
                                                <span>{{ $grandchild->is_active ? 'Active' : 'Hidden' }}</span>
                                            </button>
                                        </form>
                                    </td>
                                    <td>
                                        <div style="display: flex; gap: 8px;">
                                            <a href="{{ route('navigation-menus.edit', $grandchild->id) }}" class="btn btn-secondary btn-action" style="padding: 6px 12px; font-size: 12px;">
                                                <i class="fa-solid fa-pen-to-square"></i> Edit
                                            </a>
                                            <form action="{{ route('navigation-menus.destroy', $grandchild->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this link?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-action" style="padding: 6px 12px; font-size: 12px;">
                                                    <i class="fa-solid fa-trash"></i> Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    @endforeach
                @endif
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; color: var(--text-secondary); padding: 40px;">No navigation menus created yet. Click "Create Menu Item" to get started!</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
