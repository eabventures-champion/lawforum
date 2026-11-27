@extends('layouts.forum_portal')

@section('title', 'Legal Blog & Articles - Ghana Law Research & Opinions | Legals Forum')

@section('content')
<style>
    .content-body {
        padding-top: 15px !important;
    }
    .blog-container {
        max-width: 1240px;
        margin: 0 auto;
        padding: 0 20px 60px 20px;
    }
    .blog-hero {
        text-align: center;
        padding: 10px 16px 15px;
        position: relative;
    }
    .blog-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(59, 130, 246, 0.12);
        border: 1px solid rgba(59, 130, 246, 0.3);
        color: #60a5fa;
        padding: 6px 18px;
        border-radius: 100px;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 20px;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }
    .blog-title {
        font-size: 2.8rem;
        font-weight: 900;
        color: #fff;
        margin-bottom: 8px;
        letter-spacing: -1px;
        line-height: 1.2;
    }
    .blog-subtitle {
        color: var(--text-secondary, #94a3b8);
        font-size: 16px;
        max-width: 740px;
        margin: 0 auto 20px;
        line-height: 1.6;
    }

    /* Search & Filter Bar */
    .blog-filter-bar {
        background: var(--card-bg, rgba(17, 24, 39, 0.7));
        border: 1px solid var(--border-color, rgba(255, 255, 255, 0.08));
        border-radius: 18px;
        padding: 16px 20px;
        margin-bottom: 20px;
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
        align-items: center;
        justify-content: space-between;
    }
    .blog-search-form {
        display: flex;
        align-items: center;
        gap: 10px;
        flex: 1;
        min-width: 260px;
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid var(--border-color, rgba(255, 255, 255, 0.08));
        border-radius: 12px;
        padding: 6px 14px;
    }
    .blog-search-form input {
        background: transparent;
        border: none;
        outline: none;
        color: #fff;
        width: 100%;
        font-size: 14px;
    }
    .blog-search-form button {
        background: transparent;
        border: none;
        color: var(--text-secondary, #94a3b8);
        cursor: pointer;
        padding: 4px;
    }

    /* Category pills */
    .blog-categories-scroll {
        display: flex;
        gap: 8px;
        overflow-x: auto;
        padding-bottom: 8px;
        margin-bottom: 20px;
        scrollbar-width: thin;
    }
    .blog-cat-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 16px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 600;
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.08);
        color: var(--text-secondary, #94a3b8);
        text-decoration: none;
        white-space: nowrap;
        transition: all 0.2s ease;
    }
    .blog-cat-pill:hover, .blog-cat-pill.active {
        background: rgba(59, 130, 246, 0.18);
        border-color: #3b82f6;
        color: #fff;
    }

    /* Posts Grid */
    .blog-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 26px;
        margin-bottom: 40px;
    }
    #blogPostsContainer {
        position: relative;
        min-height: 260px;
        transition: opacity 0.2s ease;
    }
    #blogPostsContainer.is-loading {
        opacity: 0.45;
        pointer-events: none;
    }
    .blog-loading-spinner {
        display: none;
        position: absolute;
        top: 60px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 20;
        background: rgba(12, 18, 32, 0.94);
        border: 1px solid rgba(59, 130, 246, 0.45);
        padding: 10px 22px;
        border-radius: 999px;
        color: #60a5fa;
        font-weight: 600;
        font-size: 13px;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.6);
        backdrop-filter: blur(8px);
    }
    #blogPostsContainer.is-loading .blog-loading-spinner {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    @media (max-width: 1024px) {
        .blog-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 640px) {
        .blog-grid { grid-template-columns: 1fr; }
    }

    .blog-card {
        background: var(--card-bg, rgba(17, 24, 39, 0.7));
        border: 1px solid var(--border-color, rgba(255, 255, 255, 0.08));
        border-radius: 18px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
        text-decoration: none;
        color: inherit;
    }
    .blog-card:hover {
        transform: translateY(-4px);
        border-color: rgba(59, 130, 246, 0.4);
        box-shadow: 0 12px 30px -8px rgba(0, 0, 0, 0.5);
    }
    .blog-card-cover {
        width: 100%;
        height: 190px;
        object-fit: cover;
        background: #0f172a;
    }
    .blog-card-cover-placeholder {
        width: 100%;
        height: 190px;
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: rgba(255, 255, 255, 0.15);
        font-size: 42px;
    }
    .blog-card-body {
        padding: 20px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }
    .blog-meta-top {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 12px;
        color: var(--text-secondary, #94a3b8);
        margin-bottom: 12px;
    }
    .blog-category-tag {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 10px;
        border-radius: 6px;
        font-size: 11.5px;
        font-weight: 700;
        background: rgba(59, 130, 246, 0.15);
        color: #60a5fa;
    }
    .blog-card-title {
        font-size: 18px;
        font-weight: 700;
        color: #fff;
        line-height: 1.4;
        margin: 0 0 10px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .blog-card-excerpt {
        font-size: 13.5px;
        color: var(--text-secondary, #94a3b8);
        line-height: 1.55;
        margin: 0 0 18px;
        flex: 1;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .blog-card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 14px;
        border-top: 1px solid var(--border-color, rgba(255, 255, 255, 0.08));
        font-size: 12px;
        color: var(--text-secondary, #94a3b8);
    }
    .blog-author-info {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .blog-author-avatar {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: linear-gradient(135deg, #3b82f6, #8b5cf6);
        color: #fff;
        font-weight: 700;
        font-size: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .author-role-badge {
        font-size: 10px;
        padding: 1px 6px;
        border-radius: 4px;
        font-weight: 600;
    }
</style>

<div class="blog-container">

    <!-- Header Section -->
    <div class="blog-hero">
        <div class="blog-badge">
            <i class="fa-solid fa-feather-pointed"></i> Legal Insights, Analysis & Commentary
        </div>

        <h1 class="blog-title">
            Legals Forum <span style="background: linear-gradient(135deg, #3b82f6, #8b5cf6); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Blog</span>
        </h1>

        <p class="blog-subtitle">
            Authoritative legal thoughts, case breakdowns, and scholarly articles contributed by our community of legal researchers, practicing lawyers, law students, and legal scholars.
        </p>

        @if($canWrite)
            <div style="margin-bottom: 10px;">
                <a href="{{ auth()->user()->isAdmin() ? route('admin.blog.create') : route('accounts.blog.create') }}" target="_top" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 8px; background: linear-gradient(135deg, #3b82f6, #8b5cf6); color: #fff; padding: 10px 22px; border-radius: 100px; font-weight: 700; text-decoration: none;">
                    <i class="fa-solid fa-pen-nib"></i> Write a New Blog Post
                </a>
            </div>
        @endif
    </div>

    <!-- Search & Filter Controls -->
    <div class="blog-filter-bar">
        <form action="{{ route('blog.index') }}" method="GET" class="blog-search-form">
            @if(request('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
            @endif
            @if(request('tag'))
                <input type="hidden" name="tag" value="{{ request('tag') }}">
            @endif
            <i class="fa-solid fa-magnifying-glass" style="color: var(--text-secondary);"></i>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search articles by title, keywords or tags...">
            @if(request('q'))
                <a href="{{ route('blog.index', array_filter(['category' => request('category'), 'tag' => request('tag')])) }}" style="color: var(--text-secondary); text-decoration: none;">
                    <i class="fa-solid fa-xmark"></i>
                </a>
            @endif
            <button type="submit">Search</button>
        </form>

        <div style="display: flex; align-items: center; gap: 10px;">
            <span style="font-size: 13px; color: var(--text-secondary);">Sort:</span>
            <a href="{{ route('blog.index', array_merge(request()->query(), ['sort' => 'latest'])) }}" class="btn btn-sm blog-sort-btn {{ $sort !== 'popular' ? 'btn-primary' : 'btn-secondary' }}" data-sort="latest" style="padding: 6px 14px; border-radius: 8px; font-size: 12px; text-decoration: none;">
                Latest
            </a>
            <a href="{{ route('blog.index', array_merge(request()->query(), ['sort' => 'popular'])) }}" class="btn btn-sm blog-sort-btn {{ $sort === 'popular' ? 'btn-primary' : 'btn-secondary' }}" data-sort="popular" style="padding: 6px 14px; border-radius: 8px; font-size: 12px; text-decoration: none;">
                Most Viewed
            </a>
        </div>
    </div>

    <!-- Category Pills -->
    <div class="blog-categories-scroll">
        <a href="{{ route('blog.index', array_filter(['q' => request('q'), 'sort' => request('sort'), 'embedded' => request('embedded')])) }}" class="blog-cat-pill {{ !request('category') ? 'active' : '' }}" data-category="">
            <i class="fa-solid fa-border-all"></i> All Topics
        </a>
        @foreach($categories as $cat)
            <a href="{{ route('blog.index', array_filter(['category' => $cat->slug, 'q' => request('q'), 'sort' => request('sort'), 'embedded' => request('embedded')])) }}" class="blog-cat-pill {{ request('category') === $cat->slug ? 'active' : '' }}" data-category="{{ $cat->slug }}">
                @if($cat->icon)
                    <i class="{{ $cat->icon }}"></i>
                @endif
                {{ $cat->name }}
                <span style="opacity: 0.6; font-size: 11px;">({{ $cat->live_posts_count }})</span>
            </a>
        @endforeach
    </div>

    @include('blog._posts_list')

</div>
@endsection

@push('scripts')
<script>
(function() {
    function loadBlogPosts(url, pushState) {
        if (typeof pushState === 'undefined') pushState = true;

        var container = document.getElementById('blogPostsContainer');
        if (container) {
            container.classList.add('is-loading');
        }

        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(function(res) {
            if (!res.ok) throw new Error('Network error: ' + res.status);
            return res.json();
        })
        .then(function(data) {
            if (data && typeof data.html !== 'undefined') {
                var current = document.getElementById('blogPostsContainer');
                if (current) {
                    var temp = document.createElement('div');
                    temp.innerHTML = data.html.trim();
                    var newEl = temp.firstElementChild;
                    if (newEl) {
                        current.replaceWith(newEl);
                    } else {
                        current.innerHTML = data.html;
                    }
                }

                if (pushState && window.history && window.history.pushState) {
                    window.history.pushState({ url: url }, '', url);
                }

                syncFilterControlsFromUrl(url);
            }
        })
        .catch(function(err) {
            console.error('AJAX blog post loading failed, navigating directly:', err);
            window.location.href = url;
        })
        .finally(function() {
            var c = document.getElementById('blogPostsContainer');
            if (c) c.classList.remove('is-loading');
        });
    }

    function syncFilterControlsFromUrl(url) {
        try {
            var parsed = new URL(url, window.location.origin);
            var cat = parsed.searchParams.get('category') || '';
            var sort = parsed.searchParams.get('sort') || 'latest';

            // Sync category pills
            document.querySelectorAll('.blog-cat-pill').forEach(function(pill) {
                var pCat = pill.getAttribute('data-category') || '';
                if (pCat === cat) {
                    pill.classList.add('active');
                } else {
                    pill.classList.remove('active');
                }
            });

            // Sync sort buttons
            document.querySelectorAll('.blog-sort-btn').forEach(function(btn) {
                var bSort = btn.getAttribute('data-sort') || 'latest';
                if (bSort === sort) {
                    btn.classList.add('btn-primary');
                    btn.classList.remove('btn-secondary');
                } else {
                    btn.classList.remove('btn-primary');
                    btn.classList.add('btn-secondary');
                }

                var sortUrl = new URL(btn.getAttribute('href'), window.location.origin);
                if (cat) {
                    sortUrl.searchParams.set('category', cat);
                } else {
                    sortUrl.searchParams.delete('category');
                }
                btn.setAttribute('href', sortUrl.pathname + sortUrl.search);
            });

            // Sync category in search form
            var form = document.querySelector('.blog-search-form');
            if (form) {
                var input = form.querySelector('input[name="category"]');
                if (cat) {
                    if (!input) {
                        input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'category';
                        form.appendChild(input);
                    }
                    input.value = cat;
                } else if (input) {
                    input.remove();
                }
            }
        } catch (e) {
            console.warn('Error syncing blog controls:', e);
        }
    }

    document.addEventListener('click', function(e) {
        // Category pill clicked
        var pill = e.target.closest('.blog-cat-pill');
        if (pill) {
            e.preventDefault();
            // Optimistically update active state immediately
            document.querySelectorAll('.blog-cat-pill').forEach(function(p) { p.classList.remove('active'); });
            pill.classList.add('active');

            var href = pill.getAttribute('href');
            loadBlogPosts(href, true);
            return;
        }

        // Sort button clicked
        var sortBtn = e.target.closest('.blog-sort-btn');
        if (sortBtn) {
            e.preventDefault();
            var href = sortBtn.getAttribute('href');
            loadBlogPosts(href, true);
            return;
        }

        // Pagination links & clear tag / view all links inside blog container
        var ajaxLink = e.target.closest('.blog-pagination-wrap a, .blog-ajax-link');
        if (ajaxLink) {
            e.preventDefault();
            var href = ajaxLink.getAttribute('href');
            loadBlogPosts(href, true);

            var c = document.getElementById('blogPostsContainer');
            if (c) {
                var top = c.getBoundingClientRect().top + window.pageYOffset - 120;
                window.scrollTo({ top: Math.max(0, top), behavior: 'smooth' });
            }
            return;
        }
    });

    window.addEventListener('popstate', function(e) {
        var targetUrl = (e.state && e.state.url) ? e.state.url : window.location.href;
        loadBlogPosts(targetUrl, false);
    });
})();
</script>
@endpush
