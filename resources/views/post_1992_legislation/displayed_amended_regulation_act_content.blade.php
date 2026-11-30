@php
    $isBookmarked = false;
    $actId = $amendedRegulationContent['act_id'] ?? $amendedRegulationContent['id'];
    if (auth()->check()) {
        $isBookmarked = \App\UserBookmark::where('user_id', auth()->id())
            ->where(function($q) use ($amendedRegulationContent, $actId) {
                $q->where('section_id', $amendedRegulationContent['id'])
                  ->orWhere('user_section', auth()->id() . '_legislation_' . $actId . '_' . $amendedRegulationContent['id']);
            })->exists();
    }
@endphp

<div class="content-header-wrap">
    <div class="content-meta-header">
        <div class="content-section-title">
            <span>{{ $amendedRegulationContent['section'] }}</span>
        </div>
        <div class="content-act-header">
            <button type="button"
                    class="btn-bookmark-toggle content-act-bookmark {{ $isBookmarked ? 'is-bookmarked' : '' }}"
                    data-act-title="{{ $amendedRegulationContent['title'] ?? '' }}"
                    data-act-section="{{ $amendedRegulationContent['section'] }}"
                    data-section-id="{{ $amendedRegulationContent['id'] }}"
                    data-act-id="{{ $actId }}"
                    data-act-group="{{ $amendedRegulationContent['act_group'] ?? 'Amendments' }}"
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

<div class="premium-article-container" data-sid="{{ $amendedRegulationContent['id'] }}">
    <div class="article-card">
        <div class="content">
            {!! $amendedRegulationContent['content'] !!}
        </div>
    </div>
</div>

@include('partials._bookmark_script')
