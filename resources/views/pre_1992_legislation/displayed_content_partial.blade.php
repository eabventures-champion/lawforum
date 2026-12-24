{{-- 
    Partial view for section content loaded via AJAX in the reader view.
    Contains only the metadata header + article content — NO doctype, html, head, nav, breadcrumbs.
    Used when Pre1992Controller detects an AJAX request.
--}}

@php
    $searchText = $searchText ?? request()->get('search_text', '');
    $actTitle = $allPre1992Article['pre_1992_act'] ?? 'Legal Document';
    $sectionTitle = $allPre1992Article['section'] ?? '';
    $actYear = '';
    if (preg_match('/\b(1[89]\d{2}|20[0-2]\d)\b/', $actTitle, $yearMatch)) {
        $actYear = $yearMatch[1];
    }

    $isBookmarked = false;
    $preAct = \App\Pre1992LegislationAct::where('title', $allPre1992Article['pre_1992_act'])->first();
    $preGroup = $preAct ? $preAct->pre_1992_group : ($allPre1992Article['act_group'] ?? 'Existing Laws');
    $preActId = $preAct ? $preAct->id : ($allPre1992Article['act_id'] ?? 1);
    $prePageUrl = "/existing-laws/" . rawurlencode($preGroup) . "/" . rawurlencode($allPre1992Article['pre_1992_act']) . "/" . $preActId . "#section-" . $allPre1992Article['id'];

    if (auth()->check()) {
        $isBookmarked = \App\UserBookmark::where('user_id', auth()->id())
            ->where(function($q) use ($allPre1992Article, $preActId) {
                $q->where('section_id', $allPre1992Article['id'])
                  ->orWhere('user_section', auth()->id() . '_pre_1992_' . $preActId . '_' . $allPre1992Article['id'])
                  ->orWhere('user_section', auth()->id() . '_pre_1992_' . $allPre1992Article['act_id'] . '_' . $allPre1992Article['id']);
            })->exists();
    }
@endphp

{{-- Unified Sticky Section Header (Matches Ghana Constitution Reader Sheet) --}}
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
                    'adwoaDocExcerpt' => $allPre1992Article['content'] ?? '',
                ])
            </div>
        </div>

        <div class="content-act-header">
            <button type="button"
                    class="btn-bookmark-toggle content-act-bookmark {{ $isBookmarked ? 'is-bookmarked' : '' }}"
                    data-act-title="{{ $allPre1992Article['pre_1992_act'] }}"
                    data-act-section="{{ $allPre1992Article['section'] }}"
                    data-section-id="{{ $allPre1992Article['id'] }}"
                    data-act-id="{{ $preActId }}"
                    data-act-group="{{ $preGroup }}"
                    data-doc-type="pre_1992"
                    data-page-url="{{ $prePageUrl }}"
                    title="{{ $isBookmarked ? 'Remove Bookmark' : 'Bookmark this section' }}"
                    aria-label="Bookmark"
                    onclick="toggleBookmark(this)">
                <i class="{{ $isBookmarked ? 'fa-solid' : 'fa-regular' }} fa-bookmark"></i>
            </button>
        </div>
    </div>
</div>

{{-- Article Content --}}
<div class="premium-article-container" data-sid="{{ $allPre1992Article['id'] }}">
    <div class="article-card">
        <div class="content">
            {!! $allPre1992Article['content'] !!}
        </div>
    </div>
</div>

<script>
    // Copy content function for reader partial
    function copyLegalContent() {
        var contentEl = document.querySelector('#display_content .article-card .content');
        if (!contentEl) contentEl = document.querySelector('.article-card .content');
        if (!contentEl) return;

        var text = contentEl.innerText || contentEl.textContent;
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(text).then(function() {
                var btn = document.getElementById('copyContentBtn');
                if (btn) {
                    var original = btn.innerHTML;
                    btn.innerHTML = '<i class="fa-solid fa-check"></i> Copied!';
                    btn.style.color = '#10b981';
                    btn.style.borderColor = 'rgba(16, 185, 129, 0.3)';
                    setTimeout(function() {
                        btn.innerHTML = original;
                        btn.style.color = '';
                        btn.style.borderColor = '';
                    }, 2000);
                }
            });
        } else {
            var range = document.createRange();
            range.selectNodeContents(contentEl);
            var sel = window.getSelection();
            sel.removeAllRanges();
            sel.addRange(range);
            document.execCommand('copy');
            sel.removeAllRanges();
        }
    }
</script>
