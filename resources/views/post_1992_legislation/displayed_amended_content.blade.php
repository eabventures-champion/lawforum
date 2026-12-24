@php
    $actTitle = $amendedAct['act_title'] ?? $amendedAct['post_act'] ?? 'Amendment Act';
    $sectionTitle = $amendedAct['section'] ?? '';
    $actId = $amendedAct['act_id'] ?? $amendedAct['id'];
    $actGroup = $amendedAct['act_group'] ?? 'Amendments';

    $isBookmarked = false;
    if (auth()->check()) {
        $isBookmarked = \App\UserBookmark::where('user_id', auth()->id())
            ->where(function($q) use ($amendedAct, $actId) {
                $q->where('section_id', $amendedAct['id'])
                  ->orWhere('user_section', auth()->id() . '_legislation_' . $actId . '_' . $amendedAct['id']);
            })->exists();
    }
@endphp

<div class="content-header-wrap">
    <div class="content-meta-header">
        <div class="content-section-title">
            <div class="adwoa-section-heading-stack">
                <span class="adwoa-section-heading-title">{{ $sectionTitle }}</span>
                @include('partials._adwoa_explain_button', [
                    'adwoaDocTitle' => $actTitle,
                    'adwoaDocSection' => $sectionTitle,
                    'adwoaDocType' => 'act',
                    'adwoaDocLabel' => 'Explain Simply',
                    'adwoaDocExcerpt' => $amendedAct['content'] ?? '',
                ])
            </div>
        </div>
        <div class="content-act-header">
            <button type="button"
                    class="btn-bookmark-toggle content-act-bookmark {{ $isBookmarked ? 'is-bookmarked' : '' }}"
                    data-act-title="{{ $actTitle }}"
                    data-act-section="{{ $sectionTitle }}"
                    data-section-id="{{ $amendedAct['id'] }}"
                    data-act-id="{{ $actId }}"
                    data-act-group="{{ $actGroup }}"
                    data-doc-type="legislation"
                    data-page-url="/new-laws/amended_acts_table_of_content/{{ rawurlencode($actGroup) }}/{{ rawurlencode($actTitle) }}/{{ $actId }}"
                    title="{{ $isBookmarked ? 'Remove Bookmark' : 'Bookmark this section' }}"
                    aria-label="Bookmark"
                    onclick="toggleBookmark(this)">
                <i class="{{ $isBookmarked ? 'fa-solid' : 'fa-regular' }} fa-bookmark"></i>
            </button>
        </div>
    </div>
</div>

<div class="premium-article-container" data-sid="{{ $amendedAct['id'] }}">
    <div class="article-card">
        <div class="content">
            {!! $amendedAct['content'] !!}
        </div>
    </div>
</div>

@include('partials._bookmark_script')
@if(!request()->ajax())
    @include('partials._premium_guest_gate')
@endif
