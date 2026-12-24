@php
    $isBookmarked = false;
    if (auth()->check()) {
        $isBookmarked = \App\UserBookmark::where('user_id', auth()->id())
            ->where(function($q) use ($allExecutiveAct) {
                $q->where('section_id', $allExecutiveAct['id'])
                  ->orWhere('user_section', auth()->id() . '_legislation_' . $allExecutiveAct['executive_act_id'] . '_' . $allExecutiveAct['id']);
            })->exists();
    }
@endphp

<div class="content-header-wrap">
    <div class="content-meta-header">
        <div class="content-section-title">
            <div class="adwoa-section-heading-stack">
                <span class="adwoa-section-heading-title">{{ $allExecutiveAct['section'] }}</span>
                @include('partials._adwoa_explain_button', [
                    'adwoaDocTitle' => $allExecutiveAct['executive_act'] ?? 'Executive Act',
                    'adwoaDocSection' => $allExecutiveAct['section'] ?? '',
                    'adwoaDocType' => 'act',
                    'adwoaDocLabel' => 'Explain Simply',
                    'adwoaDocExcerpt' => $allExecutiveAct['content'] ?? '',
                ])
            </div>
        </div>
        <div class="content-act-header">
            <button type="button"
                    class="btn-bookmark-toggle content-act-bookmark {{ $isBookmarked ? 'is-bookmarked' : '' }}"
                    data-act-title="{{ $allExecutiveAct['executive_act'] }}"
                    data-act-section="{{ $allExecutiveAct['section'] }}"
                    data-section-id="{{ $allExecutiveAct['id'] }}"
                    data-act-id="{{ $allExecutiveAct['executive_act_id'] }}"
                    data-act-group="{{ $allExecutiveAct['executive_group'] ?? 'Executive Acts' }}"
                    data-doc-type="legislation"
                    data-page-url="/new-laws/executive-acts-table-of-content/{{ $allExecutiveAct['executive_group'] }}/{{ $allExecutiveAct['executive_act'] }}/{{ $allExecutiveAct['executive_act_id'] }}"
                    title="{{ $isBookmarked ? 'Remove Bookmark' : 'Bookmark this section' }}"
                    aria-label="Bookmark"
                    onclick="toggleBookmark(this)">
                <i class="{{ $isBookmarked ? 'fa-solid' : 'fa-regular' }} fa-bookmark"></i>
            </button>
        </div>
    </div>
</div>

<div class="premium-article-container" data-sid="{{ $allExecutiveAct['id'] }}">
    <div class="article-card">
        <div class="content">
            {!! $allExecutiveAct['content'] !!}
        </div>
    </div>
</div>

@include('partials._bookmark_script')
@if(!request()->ajax())
    @include('partials._premium_guest_gate')
@endif
