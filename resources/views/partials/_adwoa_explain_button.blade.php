@if(\App\Services\AdwoaLegalAssistantService::isEnabled())
    @php
        $__adwoaTitle = trim((string) ($adwoaDocTitle ?? 'Ghana Legal Document'));
        $__adwoaSection = trim((string) ($adwoaDocSection ?? ''));
        $__adwoaDocType = in_array(($adwoaDocType ?? 'act'), ['constitution', 'act', 'case_law'], true) ? $adwoaDocType : 'act';
        $__adwoaLabel = trim((string) ($adwoaDocLabel ?? ($__adwoaDocType === 'case_law' ? 'Summarize Case' : 'Explain Simply')));
        $__adwoaRawExcerpt = (string) ($adwoaDocExcerpt ?? '');
        $__adwoaExcerpt = \Illuminate\Support\Str::limit(
            trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($__adwoaRawExcerpt), ENT_QUOTES | ENT_HTML5, 'UTF-8'))),
            1400,
            ''
        );
        $__adwoaPrompt = $__adwoaDocType === 'case_law'
            ? "Explain the case {$__adwoaTitle} in plain English"
            : trim("Explain {$__adwoaTitle}" . ($__adwoaSection !== '' ? " ({$__adwoaSection})" : '') . " in plain English");
        $__adwoaPrompt = \Illuminate\Support\Str::limit($__adwoaPrompt, 260, '');
    @endphp
    <div class="adwoa-explain-bar">
        <div class="adwoa-explain-text">
            <span>Want a simpler summary?</span>
        </div>
        <button type="button"
                class="adwoa-explain-btn js-adwoa-explain-btn"
                data-adwoa-title="{{ $__adwoaTitle }}"
                data-adwoa-section="{{ $__adwoaSection }}"
                data-adwoa-doc-type="{{ $__adwoaDocType }}"
                data-adwoa-prompt="{{ $__adwoaPrompt }}"
                data-adwoa-excerpt="{{ $__adwoaExcerpt }}"
                aria-label="Ask Adwoa: {{ $__adwoaLabel }}">
            <span>Ask Adwoa</span>
        </button>
    </div>
@endif
