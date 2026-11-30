@extends('layouts.user')

@section('title', 'My Blog Posts')

@section('content')
<style>
    .dash-blog-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 24px;
    }
    .dash-blog-title {
        font-size: 24px;
        font-weight: 800;
        color: #fff;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .dash-blog-title i {
        color: #3b82f6;
    }
    .dash-stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .dash-stat-card {
        background: rgba(13, 20, 38, 0.6);
        border: 1px solid var(--border-color);
        padding: 16px 20px;
        border-radius: 14px;
    }
    .dash-stat-label {
        font-size: 11.5px;
        color: var(--text-secondary);
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 0.5px;
    }
    .dash-stat-val {
        font-size: 24px;
        font-weight: 800;
        color: #fff;
        margin-top: 4px;
    }

    .dash-filter-tabs {
        display: flex;
        gap: 8px;
        margin-bottom: 20px;
        border-bottom: 1px solid var(--border-color);
        padding-bottom: 12px;
        overflow-x: auto;
    }
    .dash-tab-link {
        padding: 6px 14px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        color: var(--text-secondary);
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .dash-tab-link:hover, .dash-tab-link.active {
        background: rgba(59, 130, 246, 0.15);
        color: #60a5fa;
    }
</style>

<div class="dash-blog-header">
    <div>
        <h1 class="dash-blog-title">
            <i class="fa-solid fa-feather-pointed"></i> My Blog Posts
        </h1>
        <p style="color: var(--text-secondary); font-size: 13.5px; margin: 4px 0 0;">
            Create, manage and publish legal articles to the public Legals Forum Blog.
        </p>
    </div>

    <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
        <a href="{{ route('blog.index') }}" target="_blank" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 6px;">
            <i class="fa-solid fa-arrow-up-right-from-square"></i> View Public Blog
        </a>
        <a href="{{ route('accounts.blog.create') }}" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 6px; background: linear-gradient(135deg, #3b82f6, #8b5cf6);">
            <i class="fa-solid fa-plus"></i> Write New Post
        </a>
    </div>
</div>

@if(session('success'))
    <div style="background: rgba(16, 185, 129, 0.12); border: 1px solid #10b981; color: #10b981; padding: 14px 18px; border-radius: 12px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; font-size: 14px;">
        <i class="fa-solid fa-circle-check"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif

<!-- Stats -->
<div class="dash-stats-grid">
    <div class="dash-stat-card">
        <div class="dash-stat-label">Total Articles</div>
        <div class="dash-stat-val">{{ $stats['total'] }}</div>
    </div>
    <div class="dash-stat-card">
        <div class="dash-stat-label">Published Live</div>
        <div class="dash-stat-val" style="color: #10b981;">{{ $stats['published'] }}</div>
    </div>
    <div class="dash-stat-card">
        <div class="dash-stat-label">Drafts</div>
        <div class="dash-stat-val" style="color: #0f766e;">{{ $stats['drafts'] }}</div>
    </div>
    <div class="dash-stat-card">
        <div class="dash-stat-label">Total Reads / Views</div>
        <div class="dash-stat-val" style="color: #60a5fa;">{{ number_format($stats['views']) }}</div>
    </div>
</div>

<!-- Filter Tabs -->
<div class="dash-filter-tabs">
    <a href="{{ route('accounts.blog.index', ['status' => 'all']) }}" class="dash-tab-link {{ $status === 'all' ? 'active' : '' }}">
        All ({{ $stats['total'] }})
    </a>
    <a href="{{ route('accounts.blog.index', ['status' => 'published']) }}" class="dash-tab-link {{ $status === 'published' ? 'active' : '' }}">
        Published ({{ $stats['published'] }})
    </a>
    <a href="{{ route('accounts.blog.index', ['status' => 'draft']) }}" class="dash-tab-link {{ $status === 'draft' ? 'active' : '' }}">
        Drafts ({{ $stats['drafts'] }})
    </a>
</div>

<!-- Table Card -->
<div class="card-table" style="background: rgba(13, 20, 38, 0.6); border: 1px solid var(--border-color); border-radius: 16px; overflow: hidden;">
    <table class="custom-table" style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="border-bottom: 1px solid var(--border-color); text-align: left; font-size: 12.5px; color: var(--text-secondary);">
                <th style="padding: 14px 18px;">Article Title</th>
                <th style="padding: 14px 18px;">Category</th>
                <th style="padding: 14px 18px;">Status</th>
                <th style="padding: 14px 18px;">Ads Consent</th>
                <th style="padding: 14px 18px;">Views</th>
                <th style="padding: 14px 18px; text-align: right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($posts as $post)
                <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.05); font-size: 13.5px;">
                    <td style="padding: 14px 18px;">
                        <a href="{{ route('accounts.blog.edit', $post->id) }}" style="font-weight: 700; color: #fff; text-decoration: none; font-size: 14.5px;">
                            {{ $post->title }}
                        </a>
                        <div style="font-size: 12px; color: var(--text-secondary); margin-top: 3px;">
                            Updated {{ $post->updated_at->diffForHumans() }}
                        </div>
                    </td>
                    <td style="padding: 14px 18px;">
                        <span style="background: rgba(59, 130, 246, 0.12); color: #60a5fa; padding: 3px 8px; border-radius: 6px; font-size: 11.5px; font-weight: 600;">
                            {{ $post->category ? $post->category->name : 'Uncategorised' }}
                        </span>
                    </td>
                    <td style="padding: 14px 18px;">
                        <span style="display: inline-flex; align-items: center; gap: 5px; font-size: 12px; font-weight: 700; color: {{ $post->status_color }};">
                            <i class="fa-solid fa-circle" style="font-size: 8px;"></i> {{ $post->status_label }}
                        </span>
                    </td>
                    <td style="padding: 14px 18px;">
                        @if($post->ads_confirmed_at)
                            <span style="font-size: 12px; font-weight: 600; color: {{ $post->show_ads ? '#0f766e' : '#94a3b8' }};">
                                <i class="fa-solid {{ $post->show_ads ? 'fa-circle-check' : 'fa-ban' }}"></i> {{ $post->show_ads ? 'Ads Enabled' : 'No Ads' }}
                            </span>
                        @else
                            <span style="font-size: 12px; color: var(--text-secondary);">—</span>
                        @endif
                    </td>
                    <td style="padding: 14px 18px; color: var(--text-secondary);">
                        {{ number_format($post->views_count) }}
                    </td>
                    <td style="padding: 14px 18px; text-align: right;">
                        <div style="display: inline-flex; gap: 8px;">
                            <a href="{{ route('blog.show', $post->slug) }}" target="_blank" class="btn btn-secondary btn-sm" style="padding: 5px 10px; font-size: 12px; border-radius: 6px; text-decoration: none;" title="Preview/View">
                                <i class="fa-regular fa-eye"></i>
                            </a>
                            <a href="{{ route('accounts.blog.edit', $post->id) }}" class="btn btn-secondary btn-sm" style="padding: 5px 10px; font-size: 12px; border-radius: 6px; text-decoration: none;" title="Edit">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <form action="{{ route('accounts.blog.destroy', $post->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this blog post?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" style="padding: 5px 10px; font-size: 12px; border-radius: 6px;" title="Delete">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="padding: 40px; text-align: center; color: var(--text-secondary);">
                        <i class="fa-solid fa-feather-pointed" style="font-size: 32px; color: #3b82f6; margin-bottom: 12px; display: block;"></i>
                        No articles found in this view. Click "Write New Post" to start sharing your legal insights!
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
