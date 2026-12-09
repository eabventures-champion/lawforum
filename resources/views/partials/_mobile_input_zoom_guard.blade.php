<style id="lf-global-input-zoom-guard">
    @media (max-width: 991px), (hover: none) and (pointer: coarse) {
        html,
        body {
            -webkit-text-size-adjust: 100% !important;
            text-size-adjust: 100% !important;
        }

        html body input:not([type="checkbox"]):not([type="radio"]):not([type="range"]):not([type="file"]):not([type="button"]):not([type="submit"]):not([type="reset"]):not([type="hidden"]):not([type="color"]),
        html body textarea,
        html body select,
        html body [contenteditable="true"],
        html body [contenteditable=""],
        html body .form-control,
        html body .form-select,
        html body .form-input,
        html body .dataTables_filter input,
        html body .dataTables_length select {
            font-size: 16px !important;
            touch-action: manipulation !important;
            -webkit-text-size-adjust: 100% !important;
        }
    }
</style>
<script id="lf-global-zoom-guard-script">
    (function () {
        if (!document.head) return;

        var meta = document.querySelector('meta[name="viewport"]');
        if (!meta) {
            meta = document.createElement('meta');
            meta.name = 'viewport';
            meta.content = 'width=device-width, initial-scale=1, maximum-scale=1.0';
            document.head.appendChild(meta);
            return;
        }

        var raw = (meta.getAttribute('content') || '').trim();
        var directives = [];
        var seen = {};

        if (raw) {
            raw.split(',').forEach(function (part) {
                var trimmed = part.trim();
                if (!trimmed) return;
                var eqIdx = trimmed.indexOf('=');
                var key = (eqIdx !== -1 ? trimmed.slice(0, eqIdx) : trimmed).trim().toLowerCase();
                if (!seen[key]) {
                    seen[key] = true;
                    directives.push({ key: key, raw: trimmed });
                }
            });
        }

        function ensureDirective(key, value) {
            if (!seen[key]) {
                seen[key] = true;
                directives.push({ key: key, raw: key + '=' + value });
            }
        }

        ensureDirective('width', 'device-width');
        ensureDirective('initial-scale', '1');

        if (!seen['maximum-scale']) {
            ensureDirective('maximum-scale', '1.0');
        } else {
            for (var i = 0; i < directives.length; i++) {
                if (directives[i].key === 'maximum-scale') {
                    var parts = directives[i].raw.split('=');
                    var num = parts[1] ? parseFloat(parts[1]) : NaN;
                    if (isNaN(num) || num > 1) {
                        directives[i].raw = 'maximum-scale=1.0';
                    }
                    break;
                }
            }
        }

        meta.setAttribute('content', directives.map(function (d) { return d.raw; }).join(', '));
    })();
</script>
