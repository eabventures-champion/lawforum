@extends('layouts.forum_portal')

@section('title', ($post->meta_title ?: $post->title) . ' - Legals Forum Blog')

@section('content')
<style>
    /* Expand content-body on single blog page to allow ample room for 3 panes */
    .content-body {
        max-width: 1480px !important;
        padding: 24px 20px 80px 20px !important;
    }

    /* 3-Pane Responsive Layout */
    .blog-show-grid {
        display: grid;
        grid-template-columns: 290px minmax(0, 1fr) 320px;
        gap: 30px;
        align-items: start;
    }

    @media (max-width: 1250px) {
        .blog-show-grid {
            grid-template-columns: 260px minmax(0, 1fr) 290px;
            gap: 22px;
        }
    }

    @media (max-width: 1080px) {
        .blog-show-grid {
            grid-template-columns: minmax(0, 1fr) 310px;
        }
        .blog-left-sidebar {
            display: none !important;
        }
        .blog-left-mobile-section {
            display: block !important;
        }
    }

    @media (max-width: 820px) {
        .blog-show-grid {
            grid-template-columns: minmax(0, 1fr);
            gap: 32px;
        }
        .blog-right-sidebar {
            order: 3;
        }
    }

    .blog-left-mobile-section {
        display: none;
        margin-top: 40px;
    }

    /* Sticky Sidebars */
    .sticky-pane {
        position: sticky;
        top: 90px;
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    /* Common Card Styling */
    .sidebar-widget {
        background: rgba(17, 24, 39, 0.7);
        border: 1px solid var(--border-color, rgba(255, 255, 255, 0.08));
        border-radius: 16px;
        padding: 20px;
        backdrop-filter: blur(10px);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.25);
    }

    .widget-title {
        font-size: 14px;
        font-weight: 800;
        color: #fff;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.06);
        padding-bottom: 10px;
    }

    /* Search Widget */
    .sidebar-search-box {
        position: relative;
    }
    .sidebar-search-box input {
        width: 100%;
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 10px;
        padding: 10px 14px 10px 38px;
        color: #fff;
        font-size: 13px;
        outline: none;
        transition: all 0.2s;
    }
    .sidebar-search-box input:focus {
        border-color: #3b82f6;
        background: rgba(255, 255, 255, 0.07);
        box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.2);
    }
    .sidebar-search-box i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 13px;
        pointer-events: none;
    }

    /* Category List Widget */
    .sidebar-category-list {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .sidebar-category-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 8px 12px;
        border-radius: 10px;
        text-decoration: none;
        color: #cbd5e1;
        font-size: 13px;
        font-weight: 500;
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid transparent;
        transition: all 0.2s ease;
    }
    .sidebar-category-item:hover, .sidebar-category-item.active {
        background: rgba(59, 130, 246, 0.12);
        border-color: rgba(59, 130, 246, 0.3);
        color: #fff;
        transform: translateX(3px);
    }
    .category-item-left {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .category-item-icon {
        width: 26px;
        height: 26px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
    }
    .category-count-badge {
        font-size: 11px;
        font-weight: 700;
        padding: 2px 7px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.06);
        color: #94a3b8;
    }

    /* Post Mini Item (Recent & Related) */
    .sidebar-post-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }
    .sidebar-post-card {
        text-decoration: none;
        display: flex;
        flex-direction: column;
        gap: 4px;
        padding: 10px;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.04);
        transition: all 0.2s;
    }
    .sidebar-post-card:hover {
        background: rgba(255, 255, 255, 0.05);
        border-color: rgba(59, 130, 246, 0.3);
        transform: translateY(-2px);
    }
    .sidebar-post-tag {
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        color: #60a5fa;
        letter-spacing: 0.3px;
    }
    .sidebar-post-title {
        color: #f1f5f9;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.4;
        margin: 0;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .sidebar-post-meta {
        font-size: 11px;
        color: #94a3b8;
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 4px;
    }

    /* Tags Cloud */
    .sidebar-tag-cloud {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }
    .sidebar-tag-pill {
        font-size: 11.5px;
        padding: 4px 10px;
        border-radius: 6px;
        background: rgba(139, 92, 246, 0.1);
        border: 1px solid rgba(139, 92, 246, 0.25);
        color: #c084fc;
        text-decoration: none;
        transition: all 0.2s;
    }
    .sidebar-tag-pill:hover {
        background: rgba(139, 92, 246, 0.2);
        color: #fff;
    }

    /* Center Main Article Pane */
    .blog-main-pane {
        background: rgba(17, 24, 39, 0.7);
        border: 1px solid var(--border-color, rgba(255, 255, 255, 0.08));
        border-radius: 20px;
        padding: 36px 40px;
        box-shadow: 0 6px 30px rgba(0, 0, 0, 0.35);
        backdrop-filter: blur(10px);
        min-width: 0;
    }

    @media (max-width: 640px) {
        .blog-main-pane {
            padding: 22px 16px;
        }
    }

    .post-category-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
        background: rgba(59, 130, 246, 0.15);
        color: #60a5fa;
        text-decoration: none;
        margin-bottom: 16px;
    }
    .post-title {
        font-size: 2.3rem;
        font-weight: 900;
        color: #fff;
        line-height: 1.25;
        letter-spacing: -0.5px;
        margin-bottom: 20px;
    }
    @media (max-width: 768px) {
        .post-title {
            font-size: 1.8rem;
        }
    }

    .post-author-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        padding: 16px 0;
        border-top: 1px solid var(--border-color, rgba(255, 255, 255, 0.08));
        border-bottom: 1px solid var(--border-color, rgba(255, 255, 255, 0.08));
        font-size: 13px;
        color: var(--text-secondary, #94a3b8);
        margin-bottom: 24px;
    }
    .author-details {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .author-avatar {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: linear-gradient(135deg, #3b82f6, #8b5cf6);
        color: #fff;
        font-weight: 700;
        font-size: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    }
    .post-cover {
        width: 100%;
        max-height: 460px;
        object-fit: cover;
        border-radius: 16px;
        margin: 10px 0 32px 0;
        border: 1px solid var(--border-color, rgba(255, 255, 255, 0.08));
        box-shadow: 0 8px 25px rgba(0,0,0,0.4);
    }

    /* Article Content Styles */
    .post-content {
        font-size: 16.5px;
        line-height: 1.8;
        color: #e2e8f0;
        word-break: break-word;
    }
    .post-content h1, .post-content h2, .post-content h3, .post-content h4 {
        color: #fff;
        font-weight: 800;
        margin: 36px 0 16px;
        line-height: 1.35;
    }
    .post-content p {
        margin-bottom: 20px;
    }
    .post-content a {
        color: #60a5fa;
        text-decoration: underline;
    }
    .post-content blockquote {
        border-left: 4px solid #3b82f6;
        padding: 16px 20px;
        margin: 24px 0;
        color: #cbd5e1;
        font-style: italic;
        background: rgba(59, 130, 246, 0.06);
        border-radius: 0 10px 10px 0;
    }
    .post-content img {
        max-width: 100%;
        height: auto;
        border-radius: 12px;
        margin: 20px 0;
    }
    .post-content ul, .post-content ol {
        margin: 16px 0 24px 24px;
    }
    .post-content li {
        margin-bottom: 8px;
    }

    /* Tags Section */
    .post-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin: 36px 0 24px;
        padding-top: 24px;
        border-top: 1px solid var(--border-color, rgba(255, 255, 255, 0.08));
    }
    .post-tag-item {
        background: rgba(59, 130, 246, 0.1);
        border: 1px solid rgba(59, 130, 246, 0.25);
        color: #60a5fa;
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 12.5px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.2s ease;
    }
    .post-tag-item:hover {
        background: rgba(59, 130, 246, 0.2);
        color: #fff;
    }

    /* Bottom Share & Navigation */
    .post-bottom-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        padding: 24px 0;
        border-top: 1px solid var(--border-color, rgba(255, 255, 255, 0.08));
    }
    .share-btn {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: #94a3b8;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: all 0.2s ease;
        cursor: pointer;
    }
    .share-btn:hover {
        background: rgba(59, 130, 246, 0.15);
        color: #60a5fa;
        border-color: #3b82f6;
    }

    /* Author Profile Card */
    .author-profile-box {
        margin-top: 36px;
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 16px;
        padding: 24px;
        display: flex;
        gap: 20px;
        align-items: center;
    }
    @media (max-width: 600px) {
        .author-profile-box {
            flex-direction: column;
            text-align: center;
        }
    }

    /* Right Pane Specifics */
    .ad-card-wrapper {
        margin-bottom: 24px;
    }

    .ad-banner-secondary {
        background: linear-gradient(135deg, rgba(15, 23, 42, 0.9), rgba(30, 41, 59, 0.9));
        border: 1px solid rgba(15, 118, 110, 0.3);
        border-radius: 14px;
        padding: 22px 18px;
        text-align: center;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    }
    .ad-banner-secondary .ad-badge {
        display: inline-block;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        color: #10b981;
        background: rgba(15, 118, 110, 0.15);
        border: 1px solid rgba(15, 118, 110, 0.3);
        padding: 2px 8px;
        border-radius: 4px;
        margin-bottom: 12px;
    }
    .ad-banner-secondary h5 {
        color: #fff;
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 8px;
        line-height: 1.4;
    }
    .ad-banner-secondary p {
        font-size: 11.5px;
        color: #94a3b8;
        line-height: 1.5;
        margin-bottom: 14px;
    }
</style>

<div class="blog-show-grid">

    <!-- ==========================================
         LEFT PANE: Categories, Recent Blogs, Related & Features
         ========================================== -->
    <aside class="blog-pane blog-left-sidebar">
        <div class="sticky-pane">

            <!-- 1. Search Blog Input -->
            <div class="sidebar-widget" style="padding: 14px 16px;">
                <form action="{{ route('blog.index') }}" method="GET">
                    <div class="sidebar-search-box">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" name="q" placeholder="Search blog topics...">
                    </div>
                </form>
            </div>

            <!-- 2. Blog Categories -->
            <div class="sidebar-widget">
                <div class="widget-title">
                    <i class="fa-solid fa-layer-group" style="color: #60a5fa;"></i> Blog Categories
                </div>
                <div class="sidebar-category-list">
                    <a href="{{ route('blog.index') }}" class="sidebar-category-item {{ !request('category') && !$post->blog_category_id ? 'active' : '' }}">
                        <div class="category-item-left">
                            <span class="category-item-icon" style="background: rgba(59, 130, 246, 0.15); color: #60a5fa;">
                                <i class="fa-solid fa-asterisk"></i>
                            </span>
                            <span>All Topics</span>
                        </div>
                    </a>

                    @foreach($categories as $cat)
                        @php
                            $isActiveCat = ($post->category && $post->category->id === $cat->id);
                            $catColor = $cat->color ?: '#3b82f6';
                        @endphp
                        <a href="{{ route('blog.index', ['category' => $cat->slug]) }}" class="sidebar-category-item {{ $isActiveCat ? 'active' : '' }}">
                            <div class="category-item-left">
                                <span class="category-item-icon" style="background: {{ $catColor }}22; color: {{ $catColor }};">
                                    <i class="{{ $cat->icon ?: 'fa-solid fa-folder-closed' }}"></i>
                                </span>
                                <span>{{ $cat->name }}</span>
                            </div>
                            <span class="category-count-badge">{{ $cat->live_posts_count }}</span>
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- 3. Related Articles -->
            @if(isset($related) && $related->count() > 0)
                <div class="sidebar-widget">
                    <div class="widget-title">
                        <i class="fa-solid fa-bookmark" style="color: #0f766e;"></i> Related Blogs
                    </div>
                    <div class="sidebar-post-list">
                        @foreach($related as $rel)
                            <a href="{{ route('blog.show', $rel->slug) }}" class="sidebar-post-card">
                                @if($rel->category)
                                    <span class="sidebar-post-tag" style="color: {{ $rel->category->color ?: '#60a5fa' }};">
                                        {{ $rel->category->name }}
                                    </span>
                                @endif
                                <h4 class="sidebar-post-title">{{ $rel->title }}</h4>
                                <div class="sidebar-post-meta">
                                    <span><i class="fa-regular fa-clock"></i> {{ $rel->reading_time }}m</span>
                                    <span>&bull;</span>
                                    <span>{{ $rel->author_name }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- 4. Recent Blogs -->
            @if(isset($recentPosts) && $recentPosts->count() > 0)
                <div class="sidebar-widget">
                    <div class="widget-title">
                        <i class="fa-solid fa-clock-rotate-left" style="color: #10b981;"></i> Recent Blogs
                    </div>
                    <div class="sidebar-post-list">
                        @foreach($recentPosts as $rec)
                            <a href="{{ route('blog.show', $rec->slug) }}" class="sidebar-post-card">
                                <h4 class="sidebar-post-title">{{ $rec->title }}</h4>
                                <div class="sidebar-post-meta">
                                    <span><i class="fa-regular fa-calendar"></i> {{ $rec->published_at ? $rec->published_at->format('M j') : 'Recent' }}</span>
                                    <span>&bull;</span>
                                    <span>{{ $rec->reading_time }} min read</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- 5. Popular Tags Cloud -->
            @if(isset($popularTags) && count($popularTags) > 0)
                <div class="sidebar-widget">
                    <div class="widget-title">
                        <i class="fa-solid fa-hashtag" style="color: #a855f7;"></i> Popular Tags
                    </div>
                    <div class="sidebar-tag-cloud">
                        @foreach($popularTags as $ptag)
                            <a href="{{ route('blog.index', ['tag' => $ptag]) }}" class="sidebar-tag-pill">
                                #{{ $ptag }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </aside>


    <!-- ==========================================
         CENTER PANE: The Blog Article
         ========================================== -->
    <main class="blog-pane blog-main-pane">

        <!-- Top Breadcrumbs & Management Navigation -->
        <div style="margin-bottom: 22px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
            <a href="{{ route('blog.index') }}" style="display: inline-flex; align-items: center; gap: 6px; color: var(--text-secondary); text-decoration: none; font-size: 13.5px; font-weight: 500;">
                <i class="fa-solid fa-arrow-left"></i> Back to Blog
            </a>

            @if($canManage && $editUrl)
                <div style="display: flex; gap: 8px; align-items: center;">
                    @if($isPreview)
                        <span style="background: rgba(15, 118, 110, 0.15); color: #0f766e; border: 1px solid rgba(15, 118, 110, 0.3); padding: 4px 10px; border-radius: 6px; font-size: 11.5px; font-weight: 700;">
                            <i class="fa-solid fa-eye"></i> Author Preview (Unpublished)
                        </span>
                    @endif
                    <a href="{{ $editUrl }}" target="_top" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; border-radius: 8px; text-decoration: none; font-size: 12px; background: rgba(59, 130, 246, 0.15); border: 1px solid rgba(59, 130, 246, 0.3); color: #60a5fa;">
                        <i class="fa-solid fa-pen-to-square"></i> Edit Post
                    </a>
                </div>
            @endif
        </div>

        <!-- Article Header -->
        <header class="post-header">
            @if($post->category)
                <a href="{{ route('blog.index', ['category' => $post->category->slug]) }}" class="post-category-badge" style="background: {{ $post->category->color ? $post->category->color . '22' : 'rgba(59,130,246,0.15)' }}; color: {{ $post->category->color ?: '#60a5fa' }}; border: 1px solid {{ $post->category->color ? $post->category->color . '44' : 'rgba(59,130,246,0.3)' }};">
                    @if($post->category->icon)
                        <i class="{{ $post->category->icon }}"></i>
                    @else
                        <i class="fa-solid fa-scale-balanced"></i>
                    @endif
                    {{ $post->category->name }}
                </a>
            @endif

            <h1 class="post-title">{{ $post->title }}</h1>

            <div class="post-author-meta">
                <div class="author-details">
                    <div class="author-avatar">
                        {{ strtoupper(substr($post->author_name, 0, 1)) }}
                    </div>
                    <div>
                        <div style="font-weight: 700; color: #fff; font-size: 15px;">{{ $post->author_name }}</div>
                        <div style="font-size: 12px; margin-top: 2px;">
                            <span style="color: {{ \App\BlogPost::roleColorFor($post->author_role) }}; font-weight: 600;">
                                {{ $post->author_role }}
                            </span>
                        </div>
                    </div>
                </div>

                <div style="display: flex; align-items: center; gap: 16px; flex-wrap: wrap;">
                    <span><i class="fa-regular fa-calendar" style="margin-right: 5px; color: #60a5fa;"></i> {{ $post->published_at ? $post->published_at->format('M j, Y') : 'Draft' }}</span>
                    <span><i class="fa-regular fa-clock" style="margin-right: 5px; color: #0f766e;"></i> {{ $post->reading_time }} min read</span>
                    <span><i class="fa-regular fa-eye" style="margin-right: 5px; color: #10b981;"></i> {{ number_format($post->views_count) }} views</span>
                </div>
            </div>
        </header>

        <!-- Cover Image -->
        @if($post->cover_url)
            <img src="{{ $post->cover_url }}" alt="{{ $post->title }}" class="post-cover">
        @endif

        <!-- Article Content -->
        <article class="post-content">
            {!! $post->content !!}
        </article>

        <!-- Tags -->
        @if(count($post->tag_list) > 0)
            <div class="post-tags">
                <span style="color: var(--text-secondary); font-size: 13px; margin-right: 4px; align-self: center;">Tags:</span>
                @foreach($post->tag_list as $tag)
                    <a href="{{ route('blog.index', ['tag' => $tag]) }}" class="post-tag-item">
                        #{{ $tag }}
                    </a>
                @endforeach
            </div>
        @endif

        <!-- Social Share & Navigation Actions -->
        <div class="post-bottom-actions">
            <a href="{{ route('blog.index') }}" class="btn btn-secondary" style="padding: 8px 18px; border-radius: 8px; text-decoration: none; font-size: 13px; display: inline-flex; align-items: center; gap: 6px; background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); color: #fff;">
                <i class="fa-solid fa-arrow-left"></i> All Blog Posts
            </a>

            <div style="display: flex; gap: 8px; align-items: center;">
                <span style="font-size: 13px; color: var(--text-secondary); margin-right: 4px;">Share:</span>
                <a href="https://twitter.com/intent/tweet?text={{ urlencode($post->title) }}&url={{ urlencode($post->url) }}" target="_blank" rel="noopener noreferrer" class="share-btn" title="Share on X">
                    <i class="fa-brands fa-x-twitter"></i>
                </a>
                <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode($post->url) }}" target="_blank" rel="noopener noreferrer" class="share-btn" title="Share on LinkedIn">
                    <i class="fa-brands fa-linkedin-in"></i>
                </a>
                <a href="https://api.whatsapp.com/send?text={{ urlencode($post->title . ' ' . $post->url) }}" target="_blank" rel="noopener noreferrer" class="share-btn" title="Share on WhatsApp">
                    <i class="fa-brands fa-whatsapp"></i>
                </a>
                <button type="button" class="share-btn" onclick="copyPostLink()" title="Copy link to article" id="btnCopyLink">
                    <i class="fa-solid fa-link"></i>
                </button>
            </div>
        </div>

        <!-- Author Profile Box -->
        <div class="author-profile-box">
            <div class="author-avatar" style="width: 56px; height: 56px; font-size: 20px; flex-shrink: 0;">
                {{ strtoupper(substr($post->author_name, 0, 1)) }}
            </div>
            <div>
                <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                    <h4 style="color: #fff; font-size: 16px; font-weight: 700; margin: 0;">{{ $post->author_name }}</h4>
                    <span style="font-size: 11.5px; font-weight: 600; padding: 2px 8px; border-radius: 6px; background: rgba(255, 255, 255, 0.06); color: {{ \App\BlogPost::roleColorFor($post->author_role) }};">
                        {{ $post->author_role }}
                    </span>
                </div>
                <p style="color: #94a3b8; font-size: 13px; margin: 6px 0 10px; line-height: 1.5;">
                    Contributing author and legal research analyst on Legals Forum. Providing in-depth commentary on Ghanaian, African and international jurisprudence.
                </p>
                @if($post->user_id)
                    <a href="{{ route('blog.index', ['author' => $post->user_id]) }}" style="color: #60a5fa; font-size: 12.5px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 4px;">
                        <span>View all articles by this author</span>
                        <i class="fa-solid fa-chevron-right" style="font-size: 10px;"></i>
                    </a>
                @endif
            </div>
        </div>

        <!-- Mobile Left Sidebar Fallback (shown on tablet/mobile screens) -->
        <div class="blog-left-mobile-section">
            <h3 style="color: #fff; font-size: 18px; font-weight: 800; margin-bottom: 16px;">
                <i class="fa-solid fa-layer-group text-primary mr-2"></i> Explore Blog Categories
            </h3>
            <div style="display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 30px;">
                @foreach($categories as $mcat)
                    <a href="{{ route('blog.index', ['category' => $mcat->slug]) }}" style="padding: 6px 14px; border-radius: 8px; background: rgba(255, 255, 255, 0.04); border: 1px solid rgba(255, 255, 255, 0.08); color: #cbd5e1; text-decoration: none; font-size: 12.5px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;">
                        <i class="{{ $mcat->icon ?: 'fa-solid fa-folder-closed' }}" style="color: {{ $mcat->color ?: '#60a5fa' }}; font-size: 11px;"></i>
                        <span>{{ $mcat->name }} ({{ $mcat->live_posts_count }})</span>
                    </a>
                @endforeach
            </div>
        </div>

    </main>


    <!-- ==========================================
         RIGHT PANE: Advertisements & Sponsorships
         ========================================== -->
    <aside class="blog-pane blog-right-sidebar">
        <div class="sticky-pane">

            <!-- Primary Advertisement Slot (Rotator when active approved ads exist, or placeholder card with modal) -->
            <div class="ad-card-wrapper">
                @include('ads.placeholder_advertise')
            </div>

            <!-- Secondary Sponsored Showcase Card -->
            <div class="ad-banner-secondary">
                <span class="ad-badge"><i class="fa-solid fa-bullhorn mr-1"></i> Partner Spotlight</span>
                <h5>Put Your Law Firm or Brand in Front of Top Legal Minds</h5>
                <p>
                    Target advocates, corporate legal teams, magistrates, law firms and researchers across Africa.
                </p>
                <button type="button" 
                        onclick="openAdvertiseModal()" 
                        class="btn btn-warning btn-sm btn-block"
                        style="background: linear-gradient(135deg, #0f766e, #0d645d); border: none; color: #000; font-weight: 700; font-size: 12.5px; padding: 10px 16px; border-radius: 10px; cursor: pointer; transition: transform 0.2s;"
                        onmouseover="this.style.transform='scale(1.02)'"
                        onmouseout="this.style.transform='scale(1)'">
                    <i class="fa-solid fa-rocket mr-1"></i> Advertise With Us
                </button>
            </div>

            <!-- Quick Legal Research Explorer Box -->
            <div class="sidebar-widget" style="background: rgba(15, 23, 42, 0.5); border-color: rgba(59, 130, 246, 0.2);">
                <div class="widget-title" style="color: #60a5fa;">
                    <i class="fa-solid fa-landmark"></i> Legal Research Tools
                </div>
                <p style="font-size: 12px; color: #94a3b8; line-height: 1.5; margin-bottom: 14px;">
                    Search acts, judgments, and legal instruments seamlessly while reading.
                </p>
                <div style="display: flex; flex-direction: column; gap: 8px;">
                    <a href="/constitution/Republic/Ghana/1" style="display: flex; align-items: center; justify-content: space-between; padding: 8px 12px; border-radius: 8px; background: rgba(255, 255, 255, 0.03); color: #cbd5e1; text-decoration: none; font-size: 12px; border: 1px solid rgba(255, 255, 255, 0.05); transition: all 0.2s;" onmouseover="this.style.borderColor='#3b82f6'" onmouseout="this.style.borderColor='rgba(255,255,255,0.05)'">
                        <span><i class="fa-solid fa-scale-balanced text-warning mr-2"></i> Ghana Constitution</span>
                        <i class="fa-solid fa-arrow-right" style="font-size: 10px; color: #64748b;"></i>
                    </a>
                    <a href="/laws_and_acts/post-1992" style="display: flex; align-items: center; justify-content: space-between; padding: 8px 12px; border-radius: 8px; background: rgba(255, 255, 255, 0.03); color: #cbd5e1; text-decoration: none; font-size: 12px; border: 1px solid rgba(255, 255, 255, 0.05); transition: all 0.2s;" onmouseover="this.style.borderColor='#3b82f6'" onmouseout="this.style.borderColor='rgba(255,255,255,0.05)'">
                        <span><i class="fa-solid fa-book-bookmark text-info mr-2"></i> Laws &amp; Acts of Parliament</span>
                        <i class="fa-solid fa-arrow-right" style="font-size: 10px; color: #64748b;"></i>
                    </a>
                    <a href="/case-laws/ghana" style="display: flex; align-items: center; justify-content: space-between; padding: 8px 12px; border-radius: 8px; background: rgba(255, 255, 255, 0.03); color: #cbd5e1; text-decoration: none; font-size: 12px; border: 1px solid rgba(255, 255, 255, 0.05); transition: all 0.2s;" onmouseover="this.style.borderColor='#3b82f6'" onmouseout="this.style.borderColor='rgba(255,255,255,0.05)'">
                        <span><i class="fa-solid fa-gavel text-success mr-2"></i> Court Judgments</span>
                        <i class="fa-solid fa-arrow-right" style="font-size: 10px; color: #64748b;"></i>
                    </a>
                </div>
            </div>

        </div>
    </aside>

</div>

<script>
function copyPostLink() {
    var url = window.location.href;
    var btn = document.getElementById('btnCopyLink');
    if (navigator.clipboard) {
        navigator.clipboard.writeText(url).then(function() {
            showCopyFeedback(btn);
        });
    } else {
        var tempInput = document.createElement('input');
        tempInput.value = url;
        document.body.appendChild(tempInput);
        tempInput.select();
        document.execCommand('copy');
        document.body.removeChild(tempInput);
        showCopyFeedback(btn);
    }
}

function showCopyFeedback(btn) {
    if (!btn) return;
    var originalHtml = btn.innerHTML;
    btn.innerHTML = '<i class="fa-solid fa-check" style="color: #10b981;"></i>';
    setTimeout(function() {
        btn.innerHTML = originalHtml;
    }, 2000);
}
</script>
@endsection
