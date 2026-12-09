@extends('layouts.user')

@section('title', 'My Blog Posts')

@section('styles')
<style>
    .dash-blog-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
        margin-bottom: 18px;
    }

    .dash-blog-title {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: 21px;
        font-weight: 800;
        color: #0f172a;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin: 0 0 3px 0;
        letter-spacing: -0.02em;
    }

    .dash-blog-title i {
        color: #0f766e;
    }

    .dash-blog-subtitle {
        color: #64748b;
        font-size: 13.5px;
        margin: 0;
    }

    .dash-blog-actions {
        display: flex;
        gap: 10px;
        align-items: center;
        flex-wrap: wrap;
    }

    .btn-blog-outline {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        height: 38px;
        padding: 0 14px;
        border-radius: 9px;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #0f172a;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.15s ease;
    }

    .btn-blog-outline:hover {
        background: #f0fdfa;
        border-color: #0f766e;
        color: #0f766e;
    }

    .btn-blog-primary {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        height: 38px;
        padding: 0 16px;
        border-radius: 9px;
        background: #161925;
        border: 1px solid #161925;
        color: #ffffff;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }

    .btn-blog-primary:hover {
        background: #0f766e;
        border-color: #0f766e;
        color: #ffffff;
    }

    .dash-stats-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 18px;
    }

    .dash-stat-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        padding: 14px 16px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .dash-stat-label {
        font-size: 11px;
        color: #64748b;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 0.05em;
    }

    .dash-stat-val {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        margin-top: 2px;
        line-height: 1.15;
    }

    .dash-stat-icon {
        width: 36px;
        height: 36px;
        border-radius: 9px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        color: #0f766e;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
    }

    .dash-filter-tabs {
        display: inline-flex;
        gap: 4px;
        padding: 4px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        margin-bottom: 18px;
    }

    .dash-tab-link {
        padding: 6px 14px;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 600;
        color: #64748b;
        text-decoration: none;
        transition: all 0.15s ease;
        white-space: nowrap;
    }

    .dash-tab-link:hover {
        color: #0f172a;
        background: rgba(15, 23, 42, 0.04);
    }

    .dash-tab-link.active {
        background: #0f766e;
        color: #ffffff;
        box-shadow: 0 2px 6px rgba(15, 118, 110, 0.22);
    }

    .blog-empty-box {
        text-align: center;
        padding: 48px 20px;
        background: #f8fafc;
        border: 1px dashed #cbd5e1;
        border-radius: 14px;
    }

    .blog-empty-icon {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: #f0fdfa;
        border: 1px solid #ccfbf1;
        color: #0f766e;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin-bottom: 14px;
    }

    .blog-empty-box h3 {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 6px;
    }

    .blog-empty-box p {
        font-size: 13.5px;
        color: #64748b;
        max-width: 440px;
        margin: 0 auto 18px;
        line-height: 1.55;
    }

    .blog-row-action {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #334155;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12.5px;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .blog-row-action:hover {
        background: #f0fdfa;
        border-color: #0f766e;
        color: #0f766e;
    }

    .blog-row-action.is-danger {
        color: #dc2626;
    }

    .blog-row-action.is-danger:hover {
        background: #fef2f2;
        border-color: #fecaca;
        color: #b91c1c;
    }

    @media (max-width: 960px) {
        .dash-stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 560px) {
        .dash-stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }
        .dash-stat-card {
            padding: 12px 11px;
            gap: 8px;
            min-width: 0;
        }
        .dash-stat-card > div {
            min-width: 0;
        }
        .dash-stat-label {
            font-size: 10px;
            line-height: 1.3;
        }
        .dash-stat-val {
            font-size: 19px;
        }
        .dash-stat-icon {
            width: 30px;
            height: 30px;
            font-size: 12px;
        }
    }
</style>
@endsection

@section('content')
<div class="content-card">
    <div class="dash-blog-header">
        <div>
            <h1 class="dash-blog-title">
                <i class="fa-solid fa-feather-pointed"></i>
                <span>My Blog Posts</span>
                <span class="badge" style="background: #f0fdfa; color: #0f766e; border: 1px solid #ccfbf1; padding: 2px 9px; border-radius: 12px; font-size: 13px; font-weight: 700;">
                    {{ $stats['total'] }}
                </span>
            </h1>
            <p class="dash-blog-subtitle">
                Create, manage and publish legal articles to the public Legals Forum Blog.
            </p>
        </div>

        <div class="dash-blog-actions">
            <a href="{{ route('blog.index') }}" target="_blank" class="btn-blog-outline">
                <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 12px;"></i>
                <span>View Public Blog</span>
            </a>
            <a href="{{ route('accounts.blog.create') }}" class="btn-blog-primary">
                <i class="fa-solid fa-plus" style="font-size: 12px;"></i>
                <span>Write New Post</span>
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert-banner alert-banner-success" style="margin-bottom: 18px; padding: 12px 16px; display: flex; align-items: center; gap: 10px; font-size: 13.5px; font-weight: 600;">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Compact Stats Row -->
    <div class="dash-stats-grid">
        <div class="dash-stat-card">
            <div>
                <div class="dash-stat-label">Total Articles</div>
                <div class="dash-stat-val">{{ $stats['total'] }}</div>
            </div>
            <span class="dash-stat-icon"><i class="fa-solid fa-newspaper"></i></span>
        </div>
        <div class="dash-stat-card">
            <div>
                <div class="dash-stat-label">Published Live</div>
                <div class="dash-stat-val" style="color: #0f766e;">{{ $stats['published'] }}</div>
            </div>
            <span class="dash-stat-icon"><i class="fa-solid fa-globe"></i></span>
        </div>
        <div class="dash-stat-card">
            <div>
                <div class="dash-stat-label">Drafts</div>
                <div class="dash-stat-val" style="color: #475569;">{{ $stats['drafts'] }}</div>
            </div>
            <span class="dash-stat-icon"><i class="fa-solid fa-pen-ruler"></i></span>
        </div>
        <div class="dash-stat-card">
            <div>
                <div class="dash-stat-label">Total Reads / Views</div>
                <div class="dash-stat-val" style="color: #0f766e;">{{ number_format($stats['views']) }}</div>
            </div>
            <span class="dash-stat-icon"><i class="fa-solid fa-eye"></i></span>
        </div>
    </div>

    <!-- Segmented Filter Tabs -->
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

    <!-- Articles Table or Empty State -->
    @if(count($posts) > 0)
        <div class="table-responsive">
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>Article Title</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Ads Consent</th>
                        <th>Views</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($posts as $post)
                        <tr>
                            <td>
                                <a href="{{ route('accounts.blog.edit', $post->id) }}" style="font-weight: 700; color: #0f172a; text-decoration: none; font-size: 14px;">
                                    {{ $post->title }}
                                </a>
                                <div style="font-size: 12px; color: #64748b; margin-top: 2px;">
                                    Updated {{ $post->updated_at->diffForHumans() }}
                                </div>
                            </td>
                            <td>
                                <span style="background: #f0fdfa; color: #0f766e; border: 1px solid #ccfbf1; padding: 3px 9px; border-radius: 6px; font-size: 11.5px; font-weight: 700; white-space: nowrap;">
                                    {{ $post->category ? $post->category->name : 'Uncategorised' }}
                                </span>
                            </td>
                            <td>
                                <span style="display: inline-flex; align-items: center; gap: 5px; font-size: 12px; font-weight: 700; color: {{ $post->status_color }};">
                                    <i class="fa-solid fa-circle" style="font-size: 7px;"></i> {{ $post->status_label }}
                                </span>
                            </td>
                            <td>
                                @if($post->ads_confirmed_at)
                                    <span style="font-size: 12px; font-weight: 600; color: {{ $post->show_ads ? '#0f766e' : '#64748b' }};">
                                        <i class="fa-solid {{ $post->show_ads ? 'fa-circle-check' : 'fa-ban' }}"></i> {{ $post->show_ads ? 'Ads Enabled' : 'No Ads' }}
                                    </span>
                                @else
                                    <span style="font-size: 12px; color: #94a3b8;">—</span>
                                @endif
                            </td>
                            <td style="color: #475569; font-weight: 600;">
                                {{ number_format($post->views_count) }}
                            </td>
                            <td style="text-align: right;">
                                <div style="display: inline-flex; gap: 6px;">
                                    <a href="{{ route('blog.show', $post->slug) }}" target="_blank" class="blog-row-action" title="Preview / View">
                                        <i class="fa-regular fa-eye"></i>
                                    </a>
                                    <a href="{{ route('accounts.blog.edit', $post->id) }}" class="blog-row-action" title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <form action="{{ route('accounts.blog.destroy', $post->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this blog post?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="blog-row-action is-danger" title="Delete">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($posts->hasPages())
            <div style="margin-top: 18px;">
                {{ $posts->links() }}
            </div>
        @endif
    @else
        <div class="blog-empty-box">
            <div class="blog-empty-icon">
                <i class="fa-solid fa-feather-pointed"></i>
            </div>
            <h3>No Articles Found</h3>
            <p>You haven't published or saved any articles in this view yet. Start sharing your legal insights with the Legals Forum community.</p>
            <a href="{{ route('accounts.blog.create') }}" class="btn-blog-primary">
                <i class="fa-solid fa-plus" style="font-size: 12px;"></i>
                <span>Write New Post</span>
            </a>
        </div>
    @endif
</div>
@endsection
