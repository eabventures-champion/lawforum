@php
    $actTitle = $amendedRegulationArticle['title'] ?? $amendedRegulationArticle['act_title'] ?? 'Amended Regulation';
    $sectionTitle = $amendedRegulationArticle['section'] ?? '';
    $actId = $amendedRegulationArticle['act_id'] ?? $amendedRegulationArticle['id'];
    $actGroup = $amendedRegulationArticle['act_group'] ?? 'Amendments';

    $isBookmarked = false;
    if (auth()->check()) {
        $isBookmarked = \App\UserBookmark::where('user_id', auth()->id())
            ->where(function($q) use ($amendedRegulationArticle, $actId) {
                $q->where('section_id', $amendedRegulationArticle['id'])
                  ->orWhere('user_section', auth()->id() . '_legislation_' . $actId . '_' . $amendedRegulationArticle['id']);
            })->exists();
    }
@endphp

<div class="content-header-wrap">
    <div class="content-meta-header">
        <div class="content-section-title">
            <span>{{ $sectionTitle }}</span>
        </div>
        <div class="content-act-header">
            <button type="button"
                    class="btn-bookmark-toggle content-act-bookmark {{ $isBookmarked ? 'is-bookmarked' : '' }}"
                    data-act-title="{{ $actTitle }}"
                    data-act-section="{{ $sectionTitle }}"
                    data-section-id="{{ $amendedRegulationArticle['id'] }}"
                    data-act-id="{{ $actId }}"
                    data-act-group="{{ $actGroup }}"
                    data-doc-type="legislation"
                    data-page-url="{{ url()->current() }}"
                    title="{{ $isBookmarked ? 'Remove Bookmark' : 'Bookmark this section' }}"
                    aria-label="Bookmark"
                    onclick="toggleBookmark(this)">
                <i class="{{ $isBookmarked ? 'fa-solid' : 'fa-regular' }} fa-bookmark"></i>
            </button>
        </div>
    </div>
</div>

<div class="premium-article-container" data-sid="{{ $amendedRegulationArticle['id'] }}">
    <div class="article-card">
        <div class="content">
            {!! $amendedRegulationArticle['content'] !!}
        </div>
    </div>
</div>

@include('partials._bookmark_script')
