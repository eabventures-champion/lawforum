@php
    $isBookmarked = false;
    if (auth()->check()) {
        $isBookmarked = \App\UserBookmark::where('user_id', auth()->id())
            ->where(function($q) use ($allConstitutionalAct) {
                $q->where('section_id', $allConstitutionalAct['id'])
                  ->orWhere('user_section', auth()->id() . '_legislation_' . $allConstitutionalAct['consti_act_id'] . '_' . $allConstitutionalAct['id']);
            })->exists();
    }
@endphp

<div class="content-header-wrap">
    <div class="content-meta-header">
        <div class="content-section-title">
            <div class="adwoa-section-heading-stack">
                <span class="adwoa-section-heading-title">{{ $allConstitutionalAct['section'] }}</span>
                @include('partials._adwoa_explain_button', [
                    'adwoaDocTitle' => $allConstitutionalAct['constitutional_act'] ?? 'Constitutional Act',
                    'adwoaDocSection' => $allConstitutionalAct['section'] ?? '',
                    'adwoaDocType' => 'act',
                    'adwoaDocLabel' => 'Explain Simply',
                    'adwoaDocExcerpt' => $allConstitutionalAct['content'] ?? '',
                ])
            </div>
        </div>
        <div class="content-act-header">
            <button type="button"
                    class="btn-bookmark-toggle content-act-bookmark {{ $isBookmarked ? 'is-bookmarked' : '' }}"
                    data-act-title="{{ $allConstitutionalAct['constitutional_act'] }}"
                    data-act-section="{{ $allConstitutionalAct['section'] }}"
                    data-section-id="{{ $allConstitutionalAct['id'] }}"
                    data-act-id="{{ $allConstitutionalAct['consti_act_id'] }}"
                    data-act-group="{{ $allConstitutionalAct['consti_group'] ?? 'Constitutional Acts' }}"
                    data-doc-type="legislation"
                    data-page-url="/new-laws/constitutional-acts-table-of-content/{{ $allConstitutionalAct['consti_group'] }}/{{ $allConstitutionalAct['constitutional_act'] }}/{{ $allConstitutionalAct['consti_act_id'] }}"
                    title="{{ $isBookmarked ? 'Remove Bookmark' : 'Bookmark this section' }}"
                    aria-label="Bookmark"
                    onclick="toggleBookmark(this)">
                <i class="{{ $isBookmarked ? 'fa-solid' : 'fa-regular' }} fa-bookmark"></i>
            </button>
        </div>
    </div>
</div>

<div class="premium-article-container" data-sid="{{ $allConstitutionalAct['id'] }}">
    <div class="article-card">
        <div class="content">
            {!! $allConstitutionalAct['content'] !!}
        </div>
    </div>
</div>

@include('partials._bookmark_script')
@if(!request()->ajax())
    @include('partials._premium_guest_gate')
@endif
