@if(\App\Services\AdwoaLegalAssistantService::isEnabled())
    @php
        $__adwoaTitle = trim((string) ($adwoaDocTitle ?? 'Ghana Legal Document'));
        $__adwoaSection = trim((string) ($adwoaDocSection ?? ''));
        $__adwoaDocType = in_array(($adwoaDocType ?? 'act'), ['constitution', 'act', 'case_law'], true) ? $adwoaDocType : 'act';
        $__adwoaLabel = trim((string) ($adwoaDocLabel ?? ($__adwoaDocType === 'case_law' ? 'Explain this case in plain English' : 'Explain this section in plain English')));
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
    <div class="adwoa-explain-bar" style="display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; margin: 0 0 18px 0; padding: 10px 14px; border-radius: 11px; background: rgba(16, 185, 129, 0.09); border: 1px solid rgba(16, 185, 129, 0.28);">
        <div style="display: flex; align-items: center; gap: 8px; font-size: 12.5px; color: inherit; opacity: 0.9; min-width: 0;">
            <i class="fa-solid fa-sparkles" aria-hidden="true" style="color: #10b981; flex-shrink: 0;"></i>
            <span>Need a simpler breakdown of this {{ $__adwoaDocType === 'case_law' ? 'judgment' : 'provision' }}?</span>
        </div>
        <button type="button"
                class="js-adwoa-explain-btn"
                data-adwoa-title="{{ $__adwoaTitle }}"
                data-adwoa-section="{{ $__adwoaSection }}"
                data-adwoa-doc-type="{{ $__adwoaDocType }}"
                data-adwoa-prompt="{{ $__adwoaPrompt }}"
                data-adwoa-excerpt="{{ $__adwoaExcerpt }}"
                style="display: inline-flex; align-items: center; gap: 7px; padding: 7px 14px; border-radius: 8px; border: 1px solid #059669; background: linear-gradient(135deg, #10b981 0%, #047857 100%); color: #ffffff; font-family: inherit; font-size: 12.5px; font-weight: 700; cursor: pointer; white-space: nowrap; box-shadow: 0 4px 12px rgba(4, 120, 87, 0.22); transition: transform 0.15s ease, opacity 0.15s ease;">
            <i class="fa-solid fa-scale-balanced" aria-hidden="true" style="font-size: 11.5px;"></i>
            <span>Ask Adwoa: {{ $__adwoaLabel }}</span>
        </button>
    </div>
@endif
