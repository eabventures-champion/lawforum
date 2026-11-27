@extends('layouts.forum_portal')

@section('title', 'Legal Blog & Articles - Ghana Law Research & Opinions | Legals Forum')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
<style>
    /* ============================================
       NEW SOLID-COLOR LEGALS FORUM UI (BLOG PAGE)
       ============================================ */
    body:not(.is-embedded) {
        background: #f8fafc !important;
        color: #0f172a !important;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
    }

    body:not(.is-embedded) .content-body {
        margin-top: 65px !important;
        padding: 0 !important;
        max-width: 100% !important;
    }

    /* Solid White Top Navbar (matches homepage) */
    body:not(.is-embedded) .nav-wrap {
        background: #ffffff !important;
        border-bottom: 1px solid #e2e8f0 !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04) !important;
    }

    body:not(.is-embedded) .nav-inner {
        max-width: 1200px !important;
        padding: 13px 28px !important;
    }

    body:not(.is-embedded) .nav-logo {
        gap: 11px !important;
    }

    body:not(.is-embedded) .nav-logo i {
        width: 36px !important;
        height: 36px !important;
        border-radius: 9px !important;
        background: #0f766e !important;
        color: #ffffff !important;
        -webkit-text-fill-color: #ffffff !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-size: 16px !important;
    }

    body:not(.is-embedded) .nav-logo-text {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif !important;
        font-size: 18px !important;
        font-weight: 800 !important;
        color: #0f172a !important;
        background: none !important;
        -webkit-background-clip: initial !important;
        -webkit-text-fill-color: #0f172a !important;
        letter-spacing: -0.02em !important;
    }

    body:not(.is-embedded) .nav-menu-links-premium a,
    body:not(.is-embedded) .nav-menu-links-premium .nav-link-btn {
        color: #0f172a !important;
        font-size: 13.5px !important;
        font-weight: 600 !important;
        background: transparent !important;
        border: 1px solid transparent !important;
        box-shadow: none !important;
        padding: 8px 13px !important;
    }

    body:not(.is-embedded) .nav-menu-links-premium a:hover,
    body:not(.is-embedded) .nav-menu-links-premium .nav-link-btn:hover {
        color: #0f766e !important;
        background: #f1f5f9 !important;
    }

    body:not(.is-embedded) .nav-link-btn.active,
    body:not(.is-embedded) .nav-link-dropdown.active > .nav-link-btn {
        color: #0f766e !important;
        background: #e6f4f1 !important;
        border: 1px solid #cceae4 !important;
        box-shadow: none !important;
    }

    body:not(.is-embedded) .nav-wrap .nav-dropdown-menu,
    body:not(.is-embedded) .nav-wrap .nav-sub-dropdown-menu {
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        box-shadow: 0 14px 36px rgba(15, 23, 42, 0.12) !important;
        backdrop-filter: none !important;
    }

    body:not(.is-embedded) .nav-wrap .nav-dropdown-menu a,
    body:not(.is-embedded) .nav-wrap .nav-sub-dropdown-trigger,
    body:not(.is-embedded) .nav-wrap .nav-sub-dropdown-menu a {
        color: #334155 !important;
    }

    body:not(.is-embedded) .nav-wrap .nav-dropdown-menu a:hover,
    body:not(.is-embedded) .nav-wrap .nav-sub-dropdown-menu a:hover {
        color: #0f172a !important;
        background: #f1f5f9 !important;
    }

    body:not(.is-embedded) .nav-auth .btn-login {
        color: #0f172a !important;
        background: transparent !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 8px !important;
        padding: 8px 15px !important;
        font-size: 13.5px !important;
        font-weight: 600 !important;
        box-shadow: none !important;
    }

    body:not(.is-embedded) .nav-auth .btn-login:hover {
        background: #f8fafc !important;
        border-color: #cbd5e1 !important;
        transform: none !important;
    }

    body:not(.is-embedded) .nav-auth .btn-signup {
        background: #161925 !important;
        color: #ffffff !important;
        border: 1px solid #161925 !important;
        border-radius: 8px !important;
        padding: 8px 16px !important;
        font-size: 13.5px !important;
        font-weight: 600 !important;
        box-shadow: none !important;
    }

    body:not(.is-embedded) .nav-auth .btn-signup:hover {
        background: #0f766e !important;
        border-color: #0f766e !important;
        transform: none !important;
        box-shadow: none !important;
    }

    body:not(.is-embedded) .nav-mobile-toggle {
        background: #f1f5f9 !important;
        border: 1px solid #e2e8f0 !important;
        color: #0f172a !important;
        width: 38px !important;
        height: 38px !important;
        border-radius: 8px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
    }

    /* Mobile Drawer Light Override */
    body:not(.is-embedded) #mobileNav.mobile-nav-panel {
        background: #ffffff !important;
        border-left: 1px solid #e2e8f0 !important;
        color: #0f172a !important;
    }
    body:not(.is-embedded) #mobileNav .mobile-nav-close {
        background: #f1f5f9 !important;
        color: #0f172a !important;
        border: 1px solid #e2e8f0 !important;
        width: 36px !important;
        height: 36px !important;
        border-radius: 8px !important;
    }
    body:not(.is-embedded) #mobileNav a {
        color: #0f172a !important;
    }

    /* ====== EDITORIAL DARK-INK BLOG BANNER (SOLID SCRIM, ZERO GRADIENTS) ====== */
    .blog-banner {
        position: relative;
        background-color: #161925;
        background-size: cover;
        background-position: center;
        color: #ffffff;
        padding: 52px 24px 56px;
        border-bottom: 1px solid #2a3044;
    }

    .blog-banner::before {
        content: '';
        position: absolute;
        inset: 0;
        background: rgba(22, 25, 37, 0.80);
        pointer-events: none;
    }

    .blog-banner-inner {
        position: relative;
        z-index: 2;
        max-width: 1200px;
        margin: 0 auto;
        text-align: center;
    }

    .blog-title {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: clamp(30px, 4vw, 44px);
        font-weight: 800;
        color: #ffffff;
        margin-bottom: 12px;
        letter-spacing: -0.025em;
        line-height: 1.15;
    }

    .blog-title-accent {
        color: #34d399;
    }

    .blog-subtitle {
        color: #b4bcd0;
        font-size: 15.5px;
        max-width: 680px;
        margin: 0 auto 24px;
        line-height: 1.6;
    }

    .btn-write-post {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #10b981;
        color: #ffffff !important;
        padding: 11px 22px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        border: 1px solid #10b981;
        margin-bottom: 24px;
        transition: background-color 0.15s ease;
    }

    .btn-write-post:hover {
        background: #059669;
        border-color: #059669;
    }

    /* Search & Sort Bar inside Banner */
    .blog-filter-bar {
        max-width: 860px;
        margin: 0 auto;
        background: #1c2030;
        border: 1px solid #2d3348;
        border-radius: 14px;
        padding: 10px 12px;
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
        justify-content: space-between;
    }

    .blog-search-form {
        display: flex;
        align-items: center;
        gap: 10px;
        flex: 1;
        min-width: 240px;
        background: #ffffff;
        border: 1px solid #ffffff;
        border-radius: 10px;
        padding: 5px 6px 5px 14px;
    }

    .blog-search-form input {
        background: transparent;
        border: none;
        outline: none;
        color: #0f172a;
        width: 100%;
        font-size: 14px;
        font-weight: 500;
    }

    .blog-search-form input::placeholder {
        color: #94a3b8;
    }

    .blog-search-form button[type="submit"] {
        background: #0f766e;
        border: none;
        color: #ffffff;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        padding: 8px 16px;
        border-radius: 7px;
        transition: background-color 0.15s ease;
        flex-shrink: 0;
    }

    .blog-search-form button[type="submit"]:hover {
        background: #0d645d;
    }

    .blog-sort-group {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 0 4px;
    }

    .blog-sort-label {
        font-size: 12.5px;
        font-weight: 600;
        color: #94a3b8;
        margin-right: 4px;
    }

    .blog-sort-btn {
        padding: 8px 14px;
        border-radius: 8px;
        font-size: 12.5px;
        font-weight: 700;
        text-decoration: none !important;
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .blog-sort-btn.btn-primary {
        background: #10b981;
        color: #ffffff !important;
        border: 1px solid #10b981;
    }

    .blog-sort-btn.btn-secondary {
        background: #252b3f;
        color: #cbd5e1 !important;
        border: 1px solid #353d56;
    }

    .blog-sort-btn.btn-secondary:hover {
        background: #2f364f;
        color: #ffffff !important;
    }

    /* ====== MAIN LIGHT CONTENT CONTAINER ====== */
    .blog-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 32px 24px 72px;
    }

    /* Clean Category Pills (no ugly scrollbar) */
    .blog-categories-scroll {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 28px;
    }

    .blog-cat-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 15px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 600;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        color: #334155 !important;
        text-decoration: none !important;
        white-space: nowrap;
        transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }

    .blog-cat-pill:hover {
        border-color: #0f766e;
        color: #0f766e !important;
        background: #f0fdfa;
    }

    .blog-cat-pill.active {
        background: #161925;
        border-color: #161925;
        color: #ffffff !important;
    }

    /* Posts Grid */
    .blog-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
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
        background: #161925;
        border: 1px solid #2d3348;
        padding: 10px 22px;
        border-radius: 999px;
        color: #ffffff;
        font-weight: 600;
        font-size: 13px;
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.25);
    }

    #blogPostsContainer.is-loading .blog-loading-spinner {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    /* Solid White Editorial Article Cards */
    .blog-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        text-decoration: none;
        color: #0f172a;
    }

    .blog-card:hover {
        transform: translateY(-4px);
        border-color: #0f766e;
        box-shadow: 0 14px 32px rgba(15, 23, 42, 0.08);
    }

    .blog-card-cover {
        width: 100%;
        height: 196px;
        object-fit: cover;
        background: #f1f5f9;
        display: block;
    }

    .blog-card-cover-placeholder {
        width: 100%;
        height: 196px;
        background: #161925;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #334155;
        font-size: 40px;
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
        gap: 8px;
        font-size: 12px;
        font-weight: 500;
        color: #64748b;
        margin-bottom: 11px;
    }

    .blog-category-tag {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 9px;
        border-radius: 6px;
        font-size: 11.5px;
        font-weight: 700;
        background: #e6f4f1;
        color: #0f766e;
    }

    .blog-card-title {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: 17.5px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.38;
        margin: 0 0 9px;
        letter-spacing: -0.015em;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .blog-card-excerpt {
        font-size: 13.5px;
        color: #475569;
        line-height: 1.58;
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
        border-top: 1px solid #f1f5f9;
        font-size: 12px;
        color: #64748b;
    }

    .blog-author-info {
        display: flex;
        align-items: center;
        gap: 9px;
    }

    .blog-author-avatar {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        background: #0f766e;
        color: #ffffff;
        font-weight: 800;
        font-size: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .blog-author-name {
        font-weight: 700;
        color: #0f172a;
        font-size: 12.5px;
    }

    .author-role-badge {
        font-size: 10.5px;
        padding: 1px 6px;
        border-radius: 4px;
        font-weight: 600;
        background: #f1f5f9;
        color: #475569;
    }

    .blog-empty-card {
        grid-column: 1 / -1;
        padding: 56px 24px;
        text-align: center;
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
    }

    .blog-empty-icon {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        background: #e6f4f1;
        color: #0f766e;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 16px;
    }

    @media (max-width: 1024px) {
        .blog-grid { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 640px) {
        .blog-banner { padding: 36px 16px 40px; }
        .blog-container { padding: 24px 16px 56px; }
        .blog-grid { grid-template-columns: 1fr; gap: 18px; }
        .blog-filter-bar { padding: 10px; }
        .blog-sort-group { width: 100%; justify-content: flex-end; }
    }
</style>
@endpush

@section('content')
@php
    $heroSlides = \App\Http\Controllers\Admin\HomepageSettingController::getHeroSlides();
    $blogBannerImg = !empty($heroSlides[0]['image']) ? asset($heroSlides[0]['image']) : asset('images/hero/hero-library.jpg');
@endphp

<!-- Editorial Blog Header Banner -->
<section class="blog-banner" style="background-image: url('{{ $blogBannerImg }}');">
    <div class="blog-banner-inner">
        <h1 class="blog-title">
            Legals Forum <span class="blog-title-accent">Blog</span>
        </h1>

        <p class="blog-subtitle">
            Authoritative legal thoughts, case breakdowns, and scholarly articles contributed by our community of legal researchers, practicing lawyers, law students, and legal scholars.
        </p>

        @if($canWrite)
            <div>
                <a href="{{ auth()->user()->isAdmin() ? route('admin.blog.create') : route('accounts.blog.create') }}" target="_top" class="btn-write-post">
                    <i class="fa-solid fa-pen-nib"></i> Write a New Blog Post
                </a>
            </div>
        @endif

        <!-- Search & Sort Controls -->
        <div class="blog-filter-bar">
            <form action="{{ route('blog.index') }}" method="GET" class="blog-search-form">
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                @if(request('tag'))
                    <input type="hidden" name="tag" value="{{ request('tag') }}">
                @endif
                <i class="fa-solid fa-magnifying-glass" style="color: #64748b; font-size: 14px;"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search articles by title, keywords or tags...">
                @if(request('q'))
                    <a href="{{ route('blog.index', array_filter(['category' => request('category'), 'tag' => request('tag')])) }}" style="color: #64748b; text-decoration: none; padding: 0 4px;">
                        <i class="fa-solid fa-xmark"></i>
                    </a>
                @endif
                <button type="submit">Search</button>
            </form>

            <div class="blog-sort-group">
                <span class="blog-sort-label">Sort:</span>
                <a href="{{ route('blog.index', array_merge(request()->query(), ['sort' => 'latest'])) }}" class="blog-sort-btn {{ $sort !== 'popular' ? 'btn-primary' : 'btn-secondary' }}" data-sort="latest">
                    Latest
                </a>
                <a href="{{ route('blog.index', array_merge(request()->query(), ['sort' => 'popular'])) }}" class="blog-sort-btn {{ $sort === 'popular' ? 'btn-primary' : 'btn-secondary' }}" data-sort="popular">
                    Most Viewed
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Main Blog Feed -->
<div class="blog-container">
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
                <span style="opacity: 0.65; font-size: 11.5px;">({{ $cat->live_posts_count }})</span>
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

            document.querySelectorAll('.blog-cat-pill').forEach(function(pill) {
                var pCat = pill.getAttribute('data-category') || '';
                pill.classList.toggle('active', pCat === cat);
            });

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
        var pill = e.target.closest('.blog-cat-pill');
        if (pill) {
            e.preventDefault();
            document.querySelectorAll('.blog-cat-pill').forEach(function(p) { p.classList.remove('active'); });
            pill.classList.add('active');
            loadBlogPosts(pill.getAttribute('href'), true);
            return;
        }

        var sortBtn = e.target.closest('.blog-sort-btn');
        if (sortBtn) {
            e.preventDefault();
            loadBlogPosts(sortBtn.getAttribute('href'), true);
            return;
        }

        var ajaxLink = e.target.closest('.blog-pagination-wrap a, .blog-ajax-link');
        if (ajaxLink) {
            e.preventDefault();
            loadBlogPosts(ajaxLink.getAttribute('href'), true);
            var c = document.getElementById('blogPostsContainer');
            if (c) {
                var top = c.getBoundingClientRect().top + window.pageYOffset - 100;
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
