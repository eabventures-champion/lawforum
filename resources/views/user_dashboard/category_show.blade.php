@extends('layouts.user')

@section('title', $category->name . ' - Legal Category')

@section('styles')
<style>
    .cat-detail-hero {
        background: linear-gradient(135deg, rgba(13, 20, 38, 0.85) 0%, rgba(20, 30, 55, 0.85) 100%);
        border: 1px solid var(--border-color);
        border-radius: 20px;
        padding: 24px 28px;
        margin-bottom: 22px;
        position: relative;
        overflow: hidden;
        max-width: 100%;
        box-sizing: border-box;
    }
    .cat-detail-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: {{ $category->color ?: '#3b82f6' }};
    }
    .cat-header-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 12px;
        flex-wrap: wrap;
    }
    .cat-title-block {
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
        flex: 1;
    }
    .cat-hero-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: {{ $category->color ?: '#3b82f6' }}22;
        border: 1px solid {{ $category->color ?: '#3b82f6' }}55;
        color: {{ $category->color ?: '#3b82f6' }};
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        flex-shrink: 0;
    }
    .cat-hero-title {
        font-size: 22px;
        font-weight: 800;
        color: #fff;
        line-height: 1.25;
        margin-bottom: 4px;
        word-break: break-word;
    }
    .cat-hero-desc {
        color: #cbd5e1;
        font-size: 13.5px;
        line-height: 1.6;
        max-width: 100%;
        margin-top: 8px;
    }

    /* Category switch tabs - Wrapping so all categories are fully visible */
    .cat-switch-tabs {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 20px;
        width: 100%;
        box-sizing: border-box;
    }
    .cat-switch-pill {
        padding: 7px 14px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        color: var(--text-secondary);
        background: rgba(13, 20, 38, 0.6);
        border: 1px solid var(--border-color);
        display: inline-flex;
        align-items: center;
        gap: 7px;
        transition: all 0.2s ease;
    }
    .cat-switch-pill:hover {
        color: #fff;
        border-color: rgba(59, 130, 246, 0.4);
        background: rgba(59, 130, 246, 0.1);
    }
    .cat-switch-pill.active {
        color: #fff;
        background: rgba(59, 130, 246, 0.2);
        border-color: #3b82f6;
    }

    /* Filter / Search Card */
    .filter-card {
        background: rgba(13, 20, 38, 0.55);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 16px 20px;
        margin-bottom: 22px;
        display: flex;
        flex-direction: column;
        gap: 12px;
        backdrop-filter: blur(12px);
        width: 100%;
        box-sizing: border-box;
    }
    .filter-search-row {
        display: flex;
        gap: 12px;
        align-items: center;
        flex-wrap: wrap;
        width: 100%;
    }
    .search-input-wrap {
        flex: 1;
        min-width: 220px;
        position: relative;
    }
    .filter-input {
        width: 100%;
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid var(--border-color);
        color: #fff;
        padding: 10px 42px 10px 38px;
        border-radius: 10px;
        font-size: 13.5px;
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s;
        box-sizing: border-box;
    }
    .filter-input:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
    }
    .search-icon-pos {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-muted);
        font-size: 13px;
        pointer-events: none;
    }
    .search-spinner-pos {
        position: absolute;
        right: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #60a5fa;
        font-size: 13px;
    }
    .search-clear-pos {
        position: absolute;
        right: 12px;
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
        font-size: 13px;
        transition: color 0.15s;
    }
    .search-clear-pos:hover {
        color: #fff;
    }

    /* Sub-type filter pills */
    .sub-type-pills {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        align-items: center;
    }
    .sub-pill {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 11.5px;
        font-weight: 600;
        text-decoration: none;
        color: var(--text-secondary);
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid var(--border-color);
        transition: all 0.15s ease;
        cursor: pointer;
    }
    .sub-pill:hover,
    .sub-pill.active {
        color: #fff;
        background: rgba(59, 130, 246, 0.15);
        border-color: #3b82f6;
    }

    /* Responsive Documents Grid */
    .docs-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(min(100%, 300px), 1fr));
        gap: 18px;
        margin-bottom: 32px;
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
    }
    .doc-card {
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
    .doc-card:hover {
        transform: translateY(-3px);
        border-color: rgba(59, 130, 246, 0.4);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.35);
    }
    .doc-card-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 12px;
    }
    .doc-badge {
        font-size: 10.5px;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 6px;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        white-space: nowrap;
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
        overflow-wrap: anywhere;
    }
    .doc-desc {
        color: var(--text-secondary);
        font-size: 12.5px;
        line-height: 1.5;
        margin-bottom: 16px;
        flex-grow: 1;
        word-break: break-word;
        overflow-wrap: break-word;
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

    #docs-results-wrapper {
        transition: opacity 0.2s ease;
    }

    @media (max-width: 900px) {
        .cat-detail-hero {
            padding: 18px 20px;
        }
        .cat-hero-title {
            font-size: 19px;
        }
        .docs-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div style="width: 100%; max-width: 100%; box-sizing: border-box; overflow-x: hidden;">
    <!-- Back navigation -->
    <div style="margin-bottom: 14px;">
        <a href="{{ route('accounts.categories') }}" style="color: var(--text-secondary); text-decoration: none; font-size: 13px; display: inline-flex; align-items: center; gap: 6px;">
            <i class="fa-solid fa-arrow-left"></i> Back to All Categories
        </a>
    </div>

    <!-- Hero Card -->
    <div class="cat-detail-hero">
        <div class="cat-header-top">
            <div class="cat-title-block">
                <div class="cat-hero-icon">
                    <i class="fa-solid {{ $category->icon }}"></i>
                </div>
                <div style="min-width: 0;">
                    <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                        <h1 class="cat-hero-title">{{ $category->name }}</h1>
                        @if($category->badge_text)
                            <span style="font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 6px; background: {{ $category->color }}22; color: {{ $category->color }}; border: 1px solid {{ $category->color }}40;">
                                {{ $category->badge_text }}
                            </span>
                        @endif
                    </div>
                    <div style="font-size: 12px; color: var(--text-muted); margin-top: 2px;">
                        Order #{{ $category->order }} in Ghana Legal Hierarchy
                    </div>
                </div>
            </div>

            <div style="display: flex; gap: 8px; flex-shrink: 0;">
                <a href="{{ route('library.index') }}" class="btn btn-secondary" style="background: rgba(255, 255, 255, 0.06); color: #fff; border: 1px solid var(--border-color); padding: 7px 12px; font-size: 12px; border-radius: 8px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fa-solid fa-file-pdf" style="color: #f87171;"></i> PDF Library
                </a>
            </div>
        </div>

        <div class="cat-hero-desc">
            {{ $category->description }}
        </div>
    </div>

    <!-- Category Switch Tabs (Full Visibility & Responsive Wrap) -->
    <div class="cat-switch-tabs">
        @foreach($allCategories as $otherCat)
            <a href="{{ route('accounts.categories.show', $otherCat->slug) }}" class="cat-switch-pill {{ $otherCat->id === $category->id ? 'active' : '' }}">
                <i class="fa-solid {{ $otherCat->icon }}" style="color: {{ $otherCat->color }};"></i>
                <span>{{ $otherCat->name }}</span>
            </a>
        @endforeach
    </div>

    <!-- Filter / Search Controls with Live Instant Search -->
    <div class="filter-card" id="filter-card">
        <form id="live-search-form" action="{{ route('accounts.categories.show', $category->slug) }}" method="GET" class="filter-search-row" onsubmit="event.preventDefault(); triggerImmediateSearch();">
            <input type="hidden" name="type" id="filter-type-input" value="{{ $typeFilter }}">

            <div class="search-input-wrap">
                <i class="fa-solid fa-magnifying-glass search-icon-pos"></i>
                <input type="text"
                       id="category-search-input"
                       name="search"
                       class="filter-input"
                       placeholder="Live search within {{ $category->name }} (e.g. Article 1, Chieftaincy, Supreme Court)..."
                       value="{{ $search }}"
                       autocomplete="off">
                <i class="fa-solid fa-circle-notch fa-spin search-spinner-pos" id="search-loading-spinner" style="display: none;"></i>
                <button type="button" class="search-clear-pos" id="search-clear-btn" title="Clear search" style="{{ !empty($search) ? 'display: inline-flex;' : 'display: none;' }}">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <button type="button" id="search-live-badge" class="btn btn-secondary" style="background: rgba(59, 130, 246, 0.1); border: 1px solid rgba(59, 130, 246, 0.25); color: #60a5fa; padding: 9px 14px; border-radius: 10px; font-size: 12.5px; display: inline-flex; align-items: center; gap: 6px; cursor: default; user-select: none;">
                <span style="width: 7px; height: 7px; border-radius: 50%; background: #34d399; display: inline-block;"></span>
                <span>Live Search</span>
            </button>
        </form>

        <div class="sub-type-pills" id="sub-type-pills-container">
            <a href="javascript:void(0)" onclick="setFilterType('all')" class="sub-pill {{ $typeFilter === 'all' ? 'active' : '' }}" data-type="all">
                All ({{ $paginatedDocuments->total() }})
            </a>
            <a href="javascript:void(0)" onclick="setFilterType('constitution')" class="sub-pill {{ $typeFilter === 'constitution' ? 'active' : '' }}" data-type="constitution">
                Constitution & Articles
            </a>
            <a href="javascript:void(0)" onclick="setFilterType('acts')" class="sub-pill {{ $typeFilter === 'acts' ? 'active' : '' }}" data-type="acts">
                Statutes / Acts
            </a>
            <a href="javascript:void(0)" onclick="setFilterType('regulations')" class="sub-pill {{ $typeFilter === 'regulations' ? 'active' : '' }}" data-type="regulations">
                Subsidiary Leg. (L.I./C.I.)
            </a>
            <a href="javascript:void(0)" onclick="setFilterType('cases')" class="sub-pill {{ $typeFilter === 'cases' ? 'active' : '' }}" data-type="cases">
                Case Precedents
            </a>
            <a href="javascript:void(0)" onclick="setFilterType('library_pdfs')" class="sub-pill {{ $typeFilter === 'library_pdfs' ? 'active' : '' }}" data-type="library_pdfs">
                Library PDFs
            </a>
        </div>
    </div>

    <!-- Live Updatable Results Wrapper (Grid + Pagination) -->
    <div id="docs-results-wrapper">
        <div class="docs-grid">
            @forelse($paginatedDocuments as $doc)
                <div class="doc-card">
                    <div>
                        <div class="doc-card-top">
                            <span class="doc-badge" style="background: rgba(59, 130, 246, 0.15); color: #60a5fa; border: 1px solid rgba(59, 130, 246, 0.3);">
                                {{ $doc->type_label }}
                            </span>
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
                            @if($doc->is_downloadable && isset($doc->download_url))
                                <a href="{{ $doc->download_url }}" class="doc-btn doc-btn-secondary" title="Download Document">
                                    <i class="fa-solid fa-download"></i> Download
                                </a>
                            @elseif(!$doc->is_downloadable)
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
                <div style="grid-column: 1 / -1; text-align: center; padding: 60px 20px; background: rgba(13, 20, 38, 0.4); border: 1px dashed var(--border-color); border-radius: 16px;">
                    <i class="fa-solid fa-folder-open" style="font-size: 42px; color: var(--text-muted); margin-bottom: 14px;"></i>
                    <h3 style="color: #fff; font-size: 17px; margin-bottom: 6px;">No Documents Found</h3>
                    <p style="color: var(--text-secondary); font-size: 13px; max-width: 500px; margin: 0 auto 16px auto;">
                        @if(!empty($search))
                            No documents matched your search query "<strong>{{ $search }}</strong>" in this category.
                        @else
                            There are currently no legal documents indexed under this category filter.
                        @endif
                    </p>
                    @if(!empty($search) || $typeFilter !== 'all')
                        <button type="button" onclick="clearAllFilters()" class="btn btn-primary" style="background: #3b82f6; border: none; padding: 8px 18px; border-radius: 8px; font-size: 13px; color: #fff; cursor: pointer;">
                            Clear Filter & Show All
                        </button>
                    @endif
                </div>
            @endforelse
        </div>

        <!-- Custom Dark Theme Pagination -->
        @if($paginatedDocuments->hasPages())
            {{ $paginatedDocuments->links('partials.custom_pagination') }}
        @endif
    </div>
</div>

<script>
    let searchDebounceTimer = null;
    let activeFetchController = null;

    const searchInput = document.getElementById('category-search-input');
    const searchSpinner = document.getElementById('search-loading-spinner');
    const searchClearBtn = document.getElementById('search-clear-btn');
    const filterTypeInput = document.getElementById('filter-type-input');
    const resultsWrapper = document.getElementById('docs-results-wrapper');
    const categoryBaseUrl = "{{ route('accounts.categories.show', $category->slug) }}";

    // ── Live typing search with 250ms debounce ──────────────
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const query = this.value;

            // Toggle clear button
            if (searchClearBtn) {
                searchClearBtn.style.display = query.trim().length > 0 ? 'inline-flex' : 'none';
            }

            clearTimeout(searchDebounceTimer);
            searchDebounceTimer = setTimeout(() => {
                performLiveSearch();
            }, 250);
        });
    }

    // ── Clear search button ─────────────────────────────────
    if (searchClearBtn) {
        searchClearBtn.addEventListener('click', function() {
            if (searchInput) {
                searchInput.value = '';
                searchClearBtn.style.display = 'none';
                searchInput.focus();
                performLiveSearch();
            }
        });
    }

    // ── Immediate search trigger (e.g. Enter press) ─────────
    function triggerImmediateSearch() {
        clearTimeout(searchDebounceTimer);
        performLiveSearch();
    }

    // ── Sub-type pill filter click ──────────────────────────
    function setFilterType(type) {
        if (filterTypeInput) {
            filterTypeInput.value = type;
        }

        // Update active class on pills
        document.querySelectorAll('#sub-type-pills-container .sub-pill').forEach(pill => {
            if (pill.getAttribute('data-type') === type) {
                pill.classList.add('active');
            } else {
                pill.classList.remove('active');
            }
        });

        performLiveSearch();
    }

    // ── Clear all filters ───────────────────────────────────
    function clearAllFilters() {
        if (searchInput) {
            searchInput.value = '';
            if (searchClearBtn) searchClearBtn.style.display = 'none';
        }
        setFilterType('all');
    }

    // ── Core Live Fetch Routine ─────────────────────────────
    function performLiveSearch(targetPageUrl = null) {
        const query = searchInput ? searchInput.value.trim() : '';
        const currentType = filterTypeInput ? filterTypeInput.value : 'all';

        // Abort previous in-flight search fetch if user continues typing
        if (activeFetchController) {
            activeFetchController.abort();
        }
        activeFetchController = new AbortController();

        // Show spinner & dim results slightly
        if (searchSpinner) searchSpinner.style.display = 'inline-block';
        if (resultsWrapper) resultsWrapper.style.opacity = '0.55';

        // Construct request URL
        let fetchUrl;
        if (targetPageUrl) {
            fetchUrl = new URL(targetPageUrl, window.location.origin);
        } else {
            fetchUrl = new URL(categoryBaseUrl, window.location.origin);
            if (query) {
                fetchUrl.searchParams.set('search', query);
            } else {
                fetchUrl.searchParams.delete('search');
            }
            if (currentType && currentType !== 'all') {
                fetchUrl.searchParams.set('type', currentType);
            } else {
                fetchUrl.searchParams.delete('type');
            }
            // Always reset to page 1 on new filter/search query
            fetchUrl.searchParams.delete('page');
        }

        // Silently update browser URL so back/forward & bookmarks reflect search
        window.history.replaceState({}, '', fetchUrl.toString());

        fetch(fetchUrl.toString(), {
            signal: activeFetchController.signal,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'text/html'
            }
        })
        .then(response => {
            if (!response.ok) throw new Error('Network response error');
            return response.text();
        })
        .then(html => {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');

            const freshResults = doc.getElementById('docs-results-wrapper');
            const freshPills = doc.getElementById('sub-type-pills-container');

            if (freshResults && resultsWrapper) {
                resultsWrapper.innerHTML = freshResults.innerHTML;
            }

            if (freshPills) {
                const currentPills = document.getElementById('sub-type-pills-container');
                if (currentPills) {
                    currentPills.innerHTML = freshPills.innerHTML;
                }
            }

            // Bind click handlers to newly injected pagination links
            bindPaginationLinks();
        })
        .catch(err => {
            if (err.name !== 'AbortError') {
                console.error('Live search error:', err);
            }
        })
        .finally(() => {
            if (searchSpinner) searchSpinner.style.display = 'none';
            if (resultsWrapper) resultsWrapper.style.opacity = '1';
        });
    }

    // ── Bind pagination links to AJAX without full page reloads
    function bindPaginationLinks() {
        const paginationLinks = document.querySelectorAll('#docs-results-wrapper .custom-pagination-list a.page-link');
        paginationLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const targetHref = this.getAttribute('href');
                if (targetHref && targetHref !== '#') {
                    performLiveSearch(targetHref);
                    // Smooth scroll up to results top
                    const filterCard = document.getElementById('filter-card');
                    if (filterCard) {
                        filterCard.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                }
            });
        });
    }

    // Initial binding on page load
    document.addEventListener('DOMContentLoaded', function() {
        bindPaginationLinks();
    });
</script>
@endsection
