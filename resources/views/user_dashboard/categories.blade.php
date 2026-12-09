@extends('layouts.user')

@section('title', 'Legal Document Categories')

@section('styles')
<style>
    .cat-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 22px;
        flex-wrap: wrap;
    }
    .cat-title {
        font-size: 20px;
        font-weight: 800;
        color: #fff;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 4px;
        letter-spacing: -0.4px;
    }
    .cat-title-main {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        flex-wrap: nowrap;
        line-height: 1.25;
    }
    .cat-title-main i {
        flex-shrink: 0;
    }
    .cat-title i {
        color: #3b82f6;
    }
    .cat-subtitle {
        color: var(--text-secondary);
        font-size: 13.5px;
        margin-top: 4px;
        max-width: 780px;
        line-height: 1.5;
    }

    /* ── Global General Search Card ────────────────────────── */
    .global-search-card {
        background: rgba(13, 20, 38, 0.65);
        border: 1px solid var(--border-color);
        border-radius: 18px;
        padding: 18px 22px;
        margin-bottom: 24px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25);
        backdrop-filter: blur(14px);
        width: 100%;
        box-sizing: border-box;
    }
    .global-search-form {
        display: flex;
        gap: 12px;
        align-items: center;
        flex-wrap: wrap;
        width: 100%;
    }
    .global-search-input-wrap {
        flex: 1;
        min-width: 260px;
        position: relative;
    }
    .global-search-input {
        width: 100%;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid var(--border-color);
        color: #fff;
        padding: 12px 44px 12px 42px;
        border-radius: 12px;
        font-size: 14px;
        outline: none;
        transition: all 0.2s ease;
        box-sizing: border-box;
    }
    .global-search-input:focus {
        border-color: #3b82f6;
        background: rgba(255, 255, 255, 0.08);
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
    }
    .global-search-icon {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #60a5fa;
        font-size: 15px;
        pointer-events: none;
    }
    .global-search-spinner {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #60a5fa;
        font-size: 14px;
    }
    .global-search-clear {
        position: absolute;
        right: 14px;
        top: 50%;
        transform: translateY(-50%);
        background: transparent;
        border: none;
        color: var(--text-muted);
        cursor: pointer;
        padding: 4px;
        display: none;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        transition: color 0.15s;
    }
    .global-search-clear:hover {
        color: #fff;
    }
    .global-search-btn {
        background: #3b82f6;
        border: none;
        padding: 12px 22px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 13.5px;
        color: #fff;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: background 0.2s ease;
        white-space: nowrap;
    }
    .global-search-btn:hover {
        background: #2563eb;
    }

    /* Category filter pills inside search results */
    .search-breakdown-pills {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-top: 14px;
        padding-top: 14px;
        border-top: 1px solid rgba(255, 255, 255, 0.06);
    }
    .breakdown-pill {
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        color: var(--text-secondary);
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid var(--border-color);
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.15s ease;
        cursor: pointer;
    }
    .breakdown-pill:hover,
    .breakdown-pill.active {
        color: #fff;
        background: rgba(59, 130, 246, 0.18);
        border-color: #3b82f6;
    }

    /* Hierarchy banner */
    .hierarchy-banner {
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.12) 0%, rgba(139, 92, 246, 0.12) 100%);
        border: 1px solid rgba(59, 130, 246, 0.3);
        border-radius: 16px;
        padding: 18px 24px;
        margin-bottom: 26px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }
    .hierarchy-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11.5px;
        font-weight: 700;
        background: rgba(59, 130, 246, 0.2);
        color: #93c5fd;
        border: 1px solid rgba(59, 130, 246, 0.35);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Category Cards Grid */
    .categories-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(min(100%, 320px), 1fr));
        gap: 20px;
        margin-bottom: 36px;
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
    }
    .cat-card {
        background: rgba(13, 20, 38, 0.6);
        border: 1px solid var(--border-color);
        border-radius: 18px;
        padding: 24px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        backdrop-filter: blur(12px);
        transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
        position: relative;
        overflow: hidden;
        text-decoration: none;
        min-width: 0;
        box-sizing: border-box;
    }
    .cat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 16px 32px rgba(0, 0, 0, 0.4), 0 0 24px rgba(59, 130, 246, 0.15);
    }
    .cat-card-header {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        margin-bottom: 10px;
    }
    .cat-icon-wrap {
        width: 44px;
        height: 44px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        flex-shrink: 0;
    }
    .cat-card-title {
        font-size: 15.5px;
        font-weight: 800;
        color: #fff;
        line-height: 1.3;
        margin-bottom: 4px;
    }
    .cat-badge {
        display: inline-block;
        font-size: 10.5px;
        font-weight: 700;
        padding: 2px 7px;
        border-radius: 6px;
        letter-spacing: 0.2px;
    }
    .cat-card-desc {
        color: var(--text-secondary);
        font-size: 12.5px;
        line-height: 1.5;
        margin-bottom: 14px;
        flex-grow: 1;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .cat-card-footer {
        padding-top: 12px;
        border-top: 1px solid rgba(255, 255, 255, 0.05);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }
    .cat-count-badge {
        font-size: 12px;
        color: var(--text-secondary);
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .cat-action-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        border-radius: 10px;
        font-size: 12.5px;
        font-weight: 700;
        color: #fff;
        transition: all 0.2s ease;
        border: none;
    }
    .cat-card:hover .cat-action-btn {
        filter: brightness(1.15);
        gap: 10px;
    }

    /* ── Search Results Cards Grid ────────────────────────── */
    .search-results-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(min(100%, 300px), 1fr));
        gap: 18px;
        margin-bottom: 32px;
        width: 100%;
        box-sizing: border-box;
    }
    .doc-search-card {
        background: rgba(13, 20, 38, 0.6);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 20px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        backdrop-filter: blur(12px);
        transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        min-width: 0;
        max-width: 100%;
        box-sizing: border-box;
        overflow: hidden;
    }
    .doc-search-card:hover {
        transform: translateY(-3px);
        border-color: rgba(59, 130, 246, 0.4);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.35);
    }
    .doc-search-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 12px;
        flex-wrap: wrap;
    }
    .doc-cat-tag {
        font-size: 11px;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        text-decoration: none;
        white-space: nowrap;
    }
    .doc-cat-tag:hover {
        filter: brightness(1.2);
    }
    .doc-title {
        font-size: 15px;
        font-weight: 700;
        color: #fff;
        line-height: 1.4;
        margin-bottom: 6px;
        word-break: break-word;
        overflow-wrap: break-word;
    }
    .doc-citation {
        font-size: 11.5px;
        color: #60a5fa;
        font-weight: 600;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 6px;
        word-break: break-all;
    }
    .doc-desc {
        color: var(--text-secondary);
        font-size: 12.5px;
        line-height: 1.5;
        margin-bottom: 16px;
        flex-grow: 1;
        word-break: break-word;
    }
    .doc-footer {
        padding-top: 14px;
        border-top: 1px solid rgba(255, 255, 255, 0.05);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        flex-wrap: wrap;
    }
    .doc-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 14px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s ease;
        white-space: nowrap;
    }
    .doc-btn-primary {
        background: #3b82f6;
        color: #fff;
    }
    .doc-btn-primary:hover {
        background: #2563eb;
    }
    .doc-btn-secondary {
        background: rgba(255, 255, 255, 0.06);
        color: #cbd5e1;
        border: 1px solid var(--border-color);
    }
    .doc-btn-secondary:hover {
        background: rgba(255, 255, 255, 0.12);
        color: #fff;
    }

    #categories-live-container {
        transition: opacity 0.2s ease;
    }

    @media (max-width: 768px) {
        html body .global-search-card {
            padding: 16px 14px !important;
            margin-bottom: 16px !important;
        }
        html body .cat-header {
            gap: 12px !important;
            margin-bottom: 14px !important;
        }
        html body .cat-title {
            font-size: 16.5px !important;
            gap: 8px !important;
            margin-bottom: 6px !important;
        }
        html body .cat-title-main {
            gap: 8px !important;
        }
        html body .cat-title-main i {
            font-size: 16px !important;
        }
        html body .cat-subtitle {
            font-size: 12.5px !important;
            line-height: 1.5 !important;
        }
        html body .global-search-input-wrap {
            min-width: 0 !important;
            width: 100% !important;
        }
        html body .global-search-input {
            font-size: 16px !important;
        }
    }
</style>
@endsection

@section('content')
<div style="width: 100%; max-width: 100%; box-sizing: border-box; overflow-x: hidden;">
    <!-- Unified Compact Header + Global Search Card -->
    <div class="global-search-card" id="global-search-card" style="padding: 20px 24px; margin-bottom: 18px;">
        <div class="cat-header" style="margin-bottom: 14px; align-items: center;">
            <div>
                <h1 class="cat-title">
                    <span class="cat-title-main">
                        <i class="fa-solid fa-layer-group"></i>
                        <span>Legal Document Categories</span>
                    </span>
                    <span class="hierarchy-pill" style="font-size: 11px; padding: 3px 10px; border-radius: 999px; display: inline-flex; align-items: center; gap: 5px;">
                        <i class="fa-solid fa-shield-halved" style="font-size: 10px;"></i> 6 Primary Divisions
                    </span>
                </h1>
                <p class="cat-subtitle" style="margin: 0; font-size: 13px;">
                    Structured by Article 11 of the 1992 Constitution. Click any division below or search across all legal documents.
                </p>
            </div>
            <div>
                <a href="{{ route('library.index') }}" class="btn btn-secondary" style="background: #f8fafc; color: #0f172a; border: 1px solid #cbd5e1; padding: 8px 14px; font-size: 12.5px; font-weight: 600; border-radius: 9px; text-decoration: none; display: inline-flex; align-items: center; gap: 7px; white-space: nowrap;">
                    <i class="fa-solid fa-file-pdf" style="color: #dc2626;"></i> Browse PDF Library
                </a>
            </div>
        </div>

        <form id="global-search-form" action="{{ route('accounts.categories') }}" method="GET" class="global-search-form" onsubmit="event.preventDefault(); triggerGlobalSearch();">
            <input type="hidden" name="category" id="global-category-filter" value="{{ $categoryFilter }}">

            <div class="global-search-input-wrap">
                <i class="fa-solid fa-magnifying-glass global-search-icon"></i>
                <input type="text"
                       id="global-search-input"
                       name="search"
                       class="global-search-input"
                       placeholder="Search any legal document across all categories (e.g. Immigration, Water Use, Chieftaincy, Act 908)..."
                       value="{{ $search }}"
                       autocomplete="off">
                <i class="fa-solid fa-circle-notch fa-spin global-search-spinner" id="global-search-spinner" style="display: none;"></i>
                <button type="button" class="global-search-clear" id="global-search-clear" title="Clear search" style="{{ !empty($search) ? 'display: inline-flex;' : 'display: none;' }}">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <button type="submit" class="global-search-btn">
                <i class="fa-solid fa-magnifying-glass"></i>
                <span>Search</span>
            </button>
        </form>

        {{-- Category Breakdown Pills when searching --}}
        @if(!empty($search) && $categoryBreakdown->isNotEmpty())
            <div class="search-breakdown-pills" id="search-breakdown-pills">
                <a href="javascript:void(0)" onclick="setCategoryFilter('all')" class="breakdown-pill {{ $categoryFilter === 'all' ? 'active' : '' }}" data-category="all">
                    All Categories ({{ $categoryBreakdown->sum('count') }})
                </a>
                @foreach($categoryBreakdown as $b)
                    <a href="javascript:void(0)" onclick="setCategoryFilter('{{ $b->slug }}')" class="breakdown-pill {{ $categoryFilter === $b->slug ? 'active' : '' }}" data-category="{{ $b->slug }}">
                        <i class="fa-solid {{ $b->icon }}" style="color: {{ $b->color }};"></i>
                        <span>{{ $b->name }} ({{ $b->count }})</span>
                    </a>
                @endforeach
            </div>
        @endif
    </div>

    <!-- ── Live Dynamic Content Container ──────────────────── -->
    <div id="categories-live-container">
        @if(!empty($search))
            {{-- SEARCH RESULTS VIEW --}}
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; flex-wrap: wrap; gap: 10px;">
                <div style="font-size: 15px; font-weight: 700; color: #0f172a;">
                    Search Results for "<span style="color: #0f766e;">{{ $search }}</span>"
                    @if($paginatedSearchResults)
                        <span style="font-size: 12.5px; font-weight: normal; color: #64748b; margin-left: 6px;">
                            ({{ number_format($paginatedSearchResults->total()) }} documents found)
                        </span>
                    @endif
                </div>

                <button type="button" onclick="clearGlobalSearch()" class="btn btn-secondary" style="background: #ffffff; border: 1px solid #cbd5e1; color: #334155; padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fa-solid fa-xmark"></i> Close Search & View Categories
                </button>
            </div>

            <div class="search-results-grid">
                @forelse($paginatedSearchResults as $doc)
                    <div class="doc-search-card">
                        <div>
                            <div class="doc-search-top">
                                <a href="{{ $doc->category_slug !== 'library' && $doc->category_slug !== 'all' ? route('accounts.categories.show', ['slug' => $doc->category_slug, 'search' => $search]) : '#' }}"
                                   class="doc-cat-tag"
                                   style="background: {{ $doc->category_color }}22; color: {{ $doc->category_color }}; border: 1px solid {{ $doc->category_color }}45;"
                                   title="Category: {{ $doc->category_name }}">
                                    <i class="fa-solid {{ $doc->category_icon }}"></i>
                                    <span>{{ $doc->category_name }}</span>
                                </a>

                                @if($doc->year)
                                    <span style="font-size: 11.5px; font-weight: 700; color: var(--text-muted);">
                                        {{ $doc->year }}
                                    </span>
                                @endif
                            </div>

                            <h3 class="doc-title">{{ $doc->title }}</h3>

                            @if($doc->citation)
                                <div class="doc-citation">
                                    <i class="fa-solid fa-bookmark" style="flex-shrink: 0;"></i>
                                    <span>{{ $doc->citation }}</span>
                                </div>
                            @endif

                            <p class="doc-desc">
                                {{ $doc->description }}
                            </p>
                        </div>

                        <div class="doc-footer">
                            <div>
                                @if(isset($doc->is_downloadable) && $doc->is_downloadable && isset($doc->download_url))
                                    <a href="{{ $doc->download_url }}" class="doc-btn doc-btn-secondary" title="Download Document">
                                        <i class="fa-solid fa-download"></i> Download
                                    </a>
                                @elseif(!isset($doc->is_downloadable) || !$doc->is_downloadable)
                                    <span style="font-size: 11px; color: var(--text-muted); display: inline-flex; align-items: center; gap: 4px;">
                                        <i class="fa-solid fa-lock"></i> Read Only
                                    </span>
                                @endif
                            </div>

                            <a href="{{ $doc->url }}" class="doc-btn doc-btn-primary">
                                <i class="fa-solid fa-book-open"></i> Read Document
                            </a>
                        </div>
                    </div>
                @empty
                    <div style="grid-column: 1 / -1; text-align: center; padding: 54px 20px; background: #ffffff; border: 1px dashed #cbd5e1; border-radius: 16px;">
                        <i class="fa-solid fa-folder-open" style="font-size: 40px; color: #0f766e; margin-bottom: 14px;"></i>
                        <h3 style="color: #0f172a; font-size: 17px; font-weight: 800; margin-bottom: 6px;">No Documents Found</h3>
                        <p style="color: #64748b; font-size: 13px; max-width: 500px; margin: 0 auto 16px auto;">
                            No legal documents matched your search query "<strong>{{ $search }}</strong>" across any category.
                        </p>
                        <button type="button" onclick="clearGlobalSearch()" class="btn btn-primary" style="background: #161925; border: none; padding: 9px 18px; border-radius: 9px; font-size: 13px; font-weight: 700; color: #fff; cursor: pointer;">
                            Back to All Categories
                        </button>
                    </div>
                @endforelse
            </div>

            <!-- Custom Pagination -->
            @if($paginatedSearchResults && $paginatedSearchResults->hasPages())
                {{ $paginatedSearchResults->links('partials.custom_pagination') }}
            @endif

        @else
            {{-- DEFAULT CATEGORIES OVERVIEW VIEW --}}

            <div class="categories-grid">
                @forelse($categories as $category)
                    @php
                        $color = $category->color ?: '#3b82f6';
                    @endphp
                    <a href="{{ route('accounts.categories.show', $category->slug) }}" class="cat-card" style="border-top: 3px solid {{ $color }};">
                        <div>
                            <div class="cat-card-header">
                                <div class="cat-icon-wrap" style="background: {{ $color }}20; border: 1px solid {{ $color }}45; color: {{ $color }};">
                                    <i class="fa-solid {{ $category->icon }}"></i>
                                </div>
                                <div style="min-width: 0;">
                                    <h2 class="cat-card-title">{{ $category->name }}</h2>
                                    @if($category->badge_text)
                                        <span class="cat-badge" style="background: {{ $color }}22; color: {{ $color }}; border: 1px solid {{ $color }}40;">
                                            {{ $category->badge_text }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <p class="cat-card-desc">
                                {{ $category->description }}
                            </p>
                        </div>

                        <div class="cat-card-footer">
                            <div class="cat-count-badge">
                                <i class="fa-solid fa-folder-open" style="color: {{ $color }};"></i>
                                <span>~{{ number_format($category->estimated_count) }} Documents</span>
                            </div>

                            <div class="cat-action-btn" style="background: {{ $color }};">
                                <span>Browse</span>
                                <i class="fa-solid fa-arrow-right"></i>
                            </div>
                        </div>
                    </a>
                @empty
                    <div style="grid-column: 1 / -1; text-align: center; padding: 60px 20px; background: rgba(13, 20, 38, 0.4); border: 1px dashed var(--border-color); border-radius: 16px;">
                        <i class="fa-solid fa-folder-open" style="font-size: 40px; color: var(--text-muted); margin-bottom: 14px;"></i>
                        <h3 style="color: #fff; font-size: 16px; margin-bottom: 6px;">No Legal Categories Found</h3>
                        <p style="color: var(--text-secondary); font-size: 13px;">Categories are being configured by the platform administrator.</p>
                    </div>
                @endforelse
            </div>
        @endif
    </div>
</div>

<script>
    let globalDebounceTimer = null;
    let globalFetchController = null;

    const globalSearchInput = document.getElementById('global-search-input');
    const globalSearchSpinner = document.getElementById('global-search-spinner');
    const globalSearchClear = document.getElementById('global-search-clear');
    const globalCategoryFilter = document.getElementById('global-category-filter');
    const liveContainer = document.getElementById('categories-live-container');
    const categoriesUrl = "{{ route('accounts.categories') }}";

    // ── Live keystroke search (debounced 250ms) ─────────────
    if (globalSearchInput) {
        globalSearchInput.addEventListener('input', function() {
            const query = this.value;

            // Toggle clear button
            if (globalSearchClear) {
                globalSearchClear.style.display = query.trim().length > 0 ? 'inline-flex' : 'none';
            }

            clearTimeout(globalDebounceTimer);
            globalDebounceTimer = setTimeout(() => {
                performGlobalSearch();
            }, 250);
        });
    }

    // ── Clear button ────────────────────────────────────────
    if (globalSearchClear) {
        globalSearchClear.addEventListener('click', function() {
            clearGlobalSearch();
        });
    }

    // ── Immediate search trigger ────────────────────────────
    function triggerGlobalSearch() {
        clearTimeout(globalDebounceTimer);
        performGlobalSearch();
    }

    // ── Category breakdown pill click ───────────────────────
    function setCategoryFilter(categorySlug) {
        if (globalCategoryFilter) {
            globalCategoryFilter.value = categorySlug;
        }
        performGlobalSearch();
    }

    // ── Reset to full categories overview ───────────────────
    function clearGlobalSearch() {
        if (globalSearchInput) {
            globalSearchInput.value = '';
            globalSearchClear.style.display = 'none';
        }
        if (globalCategoryFilter) {
            globalCategoryFilter.value = 'all';
        }
        performGlobalSearch();
    }

    // ── Execute Ajax Search / Filter ────────────────────────
    function performGlobalSearch(targetPageUrl = null) {
        const query = globalSearchInput ? globalSearchInput.value.trim() : '';
        const category = globalCategoryFilter ? globalCategoryFilter.value : 'all';

        if (globalFetchController) {
            globalFetchController.abort();
        }
        globalFetchController = new AbortController();

        if (globalSearchSpinner) globalSearchSpinner.style.display = 'inline-block';
        if (liveContainer) liveContainer.style.opacity = '0.55';

        let fetchUrl;
        if (targetPageUrl) {
            fetchUrl = new URL(targetPageUrl, window.location.origin);
        } else {
            fetchUrl = new URL(categoriesUrl, window.location.origin);
            if (query) {
                fetchUrl.searchParams.set('search', query);
            } else {
                fetchUrl.searchParams.delete('search');
            }
            if (category && category !== 'all') {
                fetchUrl.searchParams.set('category', category);
            } else {
                fetchUrl.searchParams.delete('category');
            }
            fetchUrl.searchParams.delete('page');
        }

        window.history.replaceState({}, '', fetchUrl.toString());

        fetch(fetchUrl.toString(), {
            signal: globalFetchController.signal,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'text/html'
            }
        })
        .then(res => {
            if (!res.ok) throw new Error('Network error');
            return res.text();
        })
        .then(html => {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');

            const freshContainer = doc.getElementById('categories-live-container');
            const freshPills = doc.getElementById('search-breakdown-pills');
            const searchCard = document.getElementById('global-search-card');

            if (freshContainer && liveContainer) {
                liveContainer.innerHTML = freshContainer.innerHTML;
            }

            // Update breakdown pills in the search card
            const currentPills = document.getElementById('search-breakdown-pills');
            if (freshPills) {
                if (currentPills) {
                    currentPills.outerHTML = freshPills.outerHTML;
                } else if (searchCard) {
                    searchCard.appendChild(freshPills);
                }
            } else if (currentPills) {
                currentPills.remove();
            }

            bindGlobalPaginationLinks();
        })
        .catch(err => {
            if (err.name !== 'AbortError') {
                console.error('Global search error:', err);
            }
        })
        .finally(() => {
            if (globalSearchSpinner) globalSearchSpinner.style.display = 'none';
            if (liveContainer) liveContainer.style.opacity = '1';
        });
    }

    // ── Pagination link binding ─────────────────────────────
    function bindGlobalPaginationLinks() {
        const links = document.querySelectorAll('#categories-live-container .custom-pagination-list a.page-link');
        links.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const target = this.getAttribute('href');
                if (target && target !== '#') {
                    performGlobalSearch(target);
                    const card = document.getElementById('global-search-card');
                    if (card) {
                        card.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                }
            });
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        bindGlobalPaginationLinks();
    });
</script>
@endsection
