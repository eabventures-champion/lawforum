@extends('layouts.admin')

@section('title', 'Manage Blog Articles')

@section('content')
<div class="page-header" style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 16px;">
    <div>
        <h1 class="page-title">Blog Articles & Editorial Management</h1>
        <p class="page-subtitle">
            Manage legal blog posts authored across the platform by administrators, researchers, practicing lawyers, and law students.
        </p>
    </div>
    <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
        <a href="{{ route('blog.index') }}" target="_blank" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 6px;">
            <i class="fa-solid fa-arrow-up-right-from-square"></i> View Public Blog
        </a>
        <a href="{{ route('admin.blog-categories.index') }}" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 6px;">
            <i class="fa-solid fa-folder-open"></i> Categories
        </a>
        <a href="{{ route('admin.blog.create') }}" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 6px;">
            <i class="fa-solid fa-plus"></i> Write Editorial Post
        </a>
    </div>
</div>

@if(session('success'))
    <div style="background: rgba(16, 185, 129, 0.1); border: 1px solid var(--success-color); color: var(--success-color); padding: 14px 18px; border-radius: 12px; margin-bottom: 24px; display: flex; align-items: center; gap: 10px;">
        <i class="fa-solid fa-circle-check"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif

<!-- Metric Cards -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div style="background: var(--card-bg, rgba(17, 24, 39, 0.6)); border: 1px solid var(--border-color); padding: 16px 20px; border-radius: 12px;">
        <span style="font-size: 11.5px; color: var(--text-secondary); text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px;">Total Posts</span>
        <div style="font-size: 24px; font-weight: 800; color: #fff; margin-top: 4px;">{{ $stats['total'] }}</div>
    </div>
    <div style="background: var(--card-bg, rgba(17, 24, 39, 0.6)); border: 1px solid var(--border-color); padding: 16px 20px; border-radius: 12px;">
        <span style="font-size: 11.5px; color: var(--text-secondary); text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px;">Published</span>
        <div style="font-size: 24px; font-weight: 800; color: #10b981; margin-top: 4px;">{{ $stats['published'] }}</div>
    </div>
    <div style="background: var(--card-bg, rgba(17, 24, 39, 0.6)); border: 1px solid var(--border-color); padding: 16px 20px; border-radius: 12px;">
        <span style="font-size: 11.5px; color: var(--text-secondary); text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px;">Drafts</span>
        <div style="font-size: 24px; font-weight: 800; color: #0f766e; margin-top: 4px;">{{ $stats['drafts'] }}</div>
    </div>
    <div style="background: var(--card-bg, rgba(17, 24, 39, 0.6)); border: 1px solid var(--border-color); padding: 16px 20px; border-radius: 12px;">
        <span style="font-size: 11.5px; color: var(--text-secondary); text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px;">Ads Enabled</span>
        <div style="font-size: 24px; font-weight: 800; color: #10b981; margin-top: 4px;">{{ $stats['with_ads'] }}</div>
    </div>
    <div style="background: var(--card-bg, rgba(17, 24, 39, 0.6)); border: 1px solid var(--border-color); padding: 16px 20px; border-radius: 12px;">
        <span style="font-size: 11.5px; color: var(--text-secondary); text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px;">Total Views</span>
        <div style="font-size: 24px; font-weight: 800; color: #60a5fa; margin-top: 4px;">{{ number_format($stats['views']) }}</div>
    </div>
</div>

<!-- Filter Bar -->
<div class="card-table" style="padding: 16px 20px; border-radius: 14px; margin-bottom: 20px;">
    <form action="{{ route('admin.blog.index') }}" method="GET" style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search title or tags..." class="form-control" style="width: 220px; padding: 7px 12px; font-size: 13px;">

        <select name="status" class="form-control" style="width: 150px; padding: 7px 12px; font-size: 13px;">
            <option value="all">All Statuses</option>
            <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
            <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
            <option value="hidden" {{ request('status') === 'hidden' ? 'selected' : '' }}>Hidden</option>
            <option value="featured" {{ request('status') === 'featured' ? 'selected' : '' }}>Featured</option>
        </select>

        <select name="role" class="form-control" style="width: 160px; padding: 7px 12px; font-size: 13px;">
            <option value="all">All Author Roles</option>
            <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Editorial / Admin</option>
            <option value="lawyer" {{ request('role') === 'lawyer' ? 'selected' : '' }}>Lawyers</option>
            <option value="student" {{ request('role') === 'student' ? 'selected' : '' }}>Law Students</option>
            <option value="researcher" {{ request('role') === 'researcher' ? 'selected' : '' }}>Researchers</option>
        </select>

        <select name="category" class="form-control" style="width: 180px; padding: 7px 12px; font-size: 13px;">
            <option value="all">All Categories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ (string) request('category') === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
        </select>

        <select name="ads" class="form-control" style="width: 140px; padding: 7px 12px; font-size: 13px;">
            <option value="all">Ads (All)</option>
            <option value="1" {{ request('ads') === '1' ? 'selected' : '' }}>Ads: Yes</option>
            <option value="0" {{ request('ads') === '0' ? 'selected' : '' }}>Ads: No</option>
        </select>

        <button type="submit" class="btn btn-secondary" style="padding: 7px 14px; font-size: 13px;">
            <i class="fa-solid fa-filter"></i> Filter
        </button>
        @if(request()->hasAny(['search', 'status', 'role', 'category', 'ads']))
            <a href="{{ route('admin.blog.index') }}" class="btn btn-ghost" style="font-size: 13px; color: var(--text-secondary); text-decoration: underline;">Reset</a>
        @endif
    </form>
</div>

<!-- Table Card -->
<div class="card-table">
    <table class="custom-table">
        <thead>
            <tr>
                <th>Article</th>
                <th>Author</th>
                <th>Category</th>
                <th>Status</th>
                <th>Ads</th>
                <th>Views</th>
                <th style="width: 220px; text-align: right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($posts as $post)
                <tr>
                    <td>
                        <div style="font-weight: 700; color: #fff; font-size: 14.5px;">
                            {{ $post->title }}
                            @if($post->is_featured)
                                <span style="background: rgba(15, 118, 110, 0.15); color: #0f766e; border: 1px solid rgba(15, 118, 110, 0.3); font-size: 10.5px; padding: 2px 6px; border-radius: 4px; margin-left: 6px;">
                                    <i class="fa-solid fa-star"></i> Featured
                                </span>
                            @endif
                        </div>
                        <small style="color: var(--text-secondary); font-size: 12px;">
                            Updated {{ $post->updated_at->diffForHumans() }}
                        </small>
                    </td>
                    <td>
                        <div style="font-weight: 600; color: #fff; font-size: 13.5px;">{{ $post->author_name }}</div>
                        <span style="font-size: 11px; color: {{ \App\BlogPost::roleColorFor($post->author_role) }}; font-weight: 600;">
                            {{ $post->author_role }}
                        </span>
                    </td>
                    <td>
                        <span style="background: rgba(59, 130, 246, 0.12); color: #60a5fa; padding: 3px 8px; border-radius: 6px; font-size: 11.5px; font-weight: 600;">
                            {{ $post->category ? $post->category->name : 'Uncategorised' }}
                        </span>
                    </td>
                    <td>
                        <span style="display: inline-flex; align-items: center; gap: 5px; font-size: 12px; font-weight: 700; color: {{ $post->status_color }};">
                            <i class="fa-solid fa-circle" style="font-size: 8px;"></i> {{ $post->status_label }}
                        </span>
                    </td>
                    <td>
                        @if($post->ads_confirmed_at)
                            <span style="font-size: 12px; font-weight: 600; color: {{ $post->show_ads ? '#0f766e' : '#94a3b8' }};">
                                <i class="fa-solid {{ $post->show_ads ? 'fa-circle-check' : 'fa-ban' }}"></i> {{ $post->show_ads ? 'Yes' : 'No' }}
                            </span>
                        @else
                            <span style="font-size: 12px; color: var(--text-secondary);">Pending</span>
                        @endif
                    </td>
                    <td style="color: var(--text-secondary); font-size: 13px;">
                        {{ number_format($post->views_count) }}
                    </td>
                    <td style="text-align: right;">
                        <div style="display: inline-flex; gap: 6px;">
                            <!-- Feature Toggle -->
                            <form action="{{ route('admin.blog.toggle-featured', $post->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-secondary btn-action" style="padding: 5px 9px; font-size: 11.5px; color: {{ $post->is_featured ? '#0f766e' : 'inherit' }};" title="{{ $post->is_featured ? 'Unfeature' : 'Feature on Blog' }}">
                                    <i class="fa-solid fa-star"></i>
                                </button>
                            </form>

                            <!-- Hide / Restore Toggle -->
                            <form action="{{ route('admin.blog.toggle-visibility', $post->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-secondary btn-action" style="padding: 5px 9px; font-size: 11.5px;" title="{{ $post->isHidden() ? 'Restore Post' : 'Hide from Public Blog' }}">
                                    <i class="fa-solid {{ $post->isHidden() ? 'fa-eye' : 'fa-eye-slash' }}"></i>
                                </button>
                            </form>

                            <a href="{{ route('blog.show', $post->slug) }}" target="_blank" class="btn btn-secondary btn-action" style="padding: 5px 9px; font-size: 11.5px;" title="View Article">
                                <i class="fa-regular fa-eye"></i>
                            </a>

                            <a href="{{ route('admin.blog.edit', $post->id) }}" class="btn btn-secondary btn-action" style="padding: 5px 9px; font-size: 11.5px;" title="Edit Article">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>

                            <form action="{{ route('admin.blog.destroy', $post->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to permanently delete this blog post?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-action" style="padding: 5px 9px; font-size: 11.5px;" title="Delete Article">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="padding: 40px; text-align: center; color: var(--text-secondary);">
                        No blog posts found matching your filters.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top: 20px;">
    {{ $posts->links() }}
</div>
@endsection
