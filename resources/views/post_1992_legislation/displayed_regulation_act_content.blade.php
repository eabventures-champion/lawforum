@php
    $isBookmarked = false;
    if (auth()->check()) {
        $isBookmarked = \App\UserBookmark::where('user_id', auth()->id())
            ->where(function($q) use ($regulationAct) {
                $q->where('section_id', $regulationAct['id'])
                  ->orWhere('user_section', auth()->id() . '_legislation_' . $regulationAct['act_id'] . '_' . $regulationAct['id']);
            })->exists();
    }
@endphp

<div class="content-header-wrap">
    <div class="content-meta-header">
        <div class="content-section-title">
            <div class="adwoa-section-heading-stack">
                <span class="adwoa-section-heading-title">{{ $regulationAct['section'] }}</span>
                @include('partials._adwoa_explain_button', [
                    'adwoaDocTitle' => $regulationAct['regulation_title'] ?? 'Regulation',
                    'adwoaDocSection' => $regulationAct['section'] ?? '',
                    'adwoaDocType' => 'act',
                    'adwoaDocLabel' => 'Explain Simply',
                    'adwoaDocExcerpt' => $regulationAct['content'] ?? '',
                ])
            </div>
        </div>
        <div class="content-act-header">
            <button type="button"
                    class="btn-bookmark-toggle content-act-bookmark {{ $isBookmarked ? 'is-bookmarked' : '' }}"
                    data-act-title="{{ $regulationAct['regulation_title'] }}"
                    data-act-section="{{ $regulationAct['section'] }}"
                    data-section-id="{{ $regulationAct['id'] }}"
                    data-act-id="{{ $regulationAct['act_id'] }}"
                    data-act-group="{{ $regulationAct['act_group'] ?? 'Legislative Instruments' }}"
                    data-doc-type="legislation"
                    data-page-url="/new-laws/regulation_acts_table_of_content/{{ $regulationAct['act_group'] }}/{{ $regulationAct['regulation_title'] }}/{{ $regulationAct['act_id'] }}"
                    title="{{ $isBookmarked ? 'Remove Bookmark' : 'Bookmark this section' }}"
                    aria-label="Bookmark"
                    onclick="toggleBookmark(this)">
                <i class="{{ $isBookmarked ? 'fa-solid' : 'fa-regular' }} fa-bookmark"></i>
            </button>
        </div>
    </div>
</div>

<div class="premium-article-container" data-sid="{{ $regulationAct['id'] }}">
    <div class="article-card">
        <div class="content">
            {!! $regulationAct['content'] !!}
        </div>
    </div>
</div>

@include('partials._bookmark_script')
@if(!request()->ajax())
    @include('partials._premium_guest_gate')
@endif
