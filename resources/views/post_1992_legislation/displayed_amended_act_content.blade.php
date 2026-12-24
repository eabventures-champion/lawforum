@php
    $isBookmarked = false;
    $actId = $amendedContent['act_id'] ?? $amendedContent['post_id'] ?? $amendedContent['id'];
    if (auth()->check()) {
        $isBookmarked = \App\UserBookmark::where('user_id', auth()->id())
            ->where(function($q) use ($amendedContent, $actId) {
                $q->where('section_id', $amendedContent['id'])
                  ->orWhere('user_section', auth()->id() . '_legislation_' . $actId . '_' . $amendedContent['id']);
            })->exists();
    }
@endphp

<div class="content-header-wrap">
    <div class="content-meta-header">
        <div class="content-section-title">
            <div class="adwoa-section-heading-stack">
                <span class="adwoa-section-heading-title">{{ $amendedContent['section'] }}</span>
                @include('partials._adwoa_explain_button', [
                    'adwoaDocTitle' => $amendedContent['act_title'] ?? 'Amended Act',
                    'adwoaDocSection' => $amendedContent['section'] ?? '',
                    'adwoaDocType' => 'act',
                    'adwoaDocLabel' => 'Explain Simply',
                    'adwoaDocExcerpt' => $amendedContent['content'] ?? '',
                ])
            </div>
        </div>
        <div class="content-act-header">
            <button type="button"
                    class="btn-bookmark-toggle content-act-bookmark {{ $isBookmarked ? 'is-bookmarked' : '' }}"
                    data-act-title="{{ $amendedContent['act_title'] ?? '' }}"
                    data-act-section="{{ $amendedContent['section'] }}"
                    data-section-id="{{ $amendedContent['id'] }}"
                    data-act-id="{{ $actId }}"
                    data-act-group="{{ $amendedContent['act_group'] ?? 'Amendments' }}"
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

<div class="premium-article-container" data-sid="{{ $amendedContent['id'] }}">
    <div class="article-card">
        <div class="content">
            {!! $amendedContent['content'] !!}
        </div>
    </div>
</div>

@include('partials._bookmark_script')
