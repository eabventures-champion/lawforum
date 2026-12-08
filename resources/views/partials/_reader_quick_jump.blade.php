{{-- Rich Searchable Article/Section Dropdowns for Reader Header & Split View Panels --}}
<style id="lf-reader-quick-jump-styles">
    .lf-header-right-actions {
        display: inline-flex !important;
        align-items: center !important;
        gap: 8px !important;
        flex-shrink: 0 !important;
        margin-left: auto !important;
        order: 99 !important;
        position: relative !important;
    }

    .lf-quick-jump-wrap,
    .lf-split-select-wrap {
        position: relative !important;
        display: inline-flex !important;
        align-items: center !important;
    }

    .lf-split-select-wrap {
        width: 100% !important;
    }

    .lf-quick-jump-btn {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 36px !important;
        height: 36px !important;
        padding: 0 !important;
        border-radius: 999px !important;
        background: #f8fafc !important;
        border: 1px solid #cbd5e1 !important;
        color: #0f766e !important;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif !important;
        font-size: 14px !important;
        cursor: pointer !important;
        flex-shrink: 0 !important;
        transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease, transform 0.15s ease !important;
    }

    .lf-split-select-trigger {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        gap: 8px !important;
        width: 100% !important;
        min-width: 165px !important;
        height: 34px !important;
        padding: 0 11px !important;
        border-radius: 9px !important;
        background: #ffffff !important;
        border: 1px solid #cbd5e1 !important;
        color: #0f172a !important;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif !important;
        font-size: 12.5px !important;
        font-weight: 600 !important;
        cursor: pointer !important;
        text-align: left !important;
        transition: background-color 0.15s ease, border-color 0.15s ease, box-shadow 0.15s ease !important;
    }

    .lf-split-select-trigger .lf-split-trigger-text {
        overflow: hidden !important;
        text-overflow: ellipsis !important;
        white-space: nowrap !important;
        flex: 1 1 auto !important;
        min-width: 0 !important;
    }

    .lf-quick-jump-btn i.qj-icon,
    .lf-split-select-trigger i.qj-icon {
        color: #0f766e !important;
        font-size: 12.5px !important;
        flex-shrink: 0 !important;
    }

    .lf-quick-jump-btn i.qj-chevron,
    .lf-split-select-trigger i.qj-chevron {
        font-size: 10px !important;
        color: #64748b !important;
        flex-shrink: 0 !important;
        transition: transform 0.18s ease !important;
    }

    .lf-quick-jump-btn:hover,
    .lf-quick-jump-wrap.is-open .lf-quick-jump-btn,
    .lf-split-select-trigger:hover,
    .lf-split-select-wrap.is-open .lf-split-select-trigger {
        background: #f0fdfa !important;
        border-color: #0f766e !important;
        color: #0f766e !important;
    }

    .lf-quick-jump-wrap.is-open .lf-quick-jump-btn i.qj-chevron,
    .lf-split-select-wrap.is-open .lf-split-select-trigger i.qj-chevron {
        transform: rotate(180deg) !important;
        color: #0f766e !important;
    }

    /* Searchable Rich Popover Menu (Fixed & Viewport-Clamped so it never clips behind sidebars) */
    .lf-quick-jump-menu {
        position: fixed !important;
        top: 0;
        left: 0;
        width: 520px !important;
        max-width: calc(100vw - 24px) !important;
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        border-top: 3px solid #0f766e !important;
        border-radius: 14px !important;
        box-shadow: 0 20px 48px rgba(15, 23, 42, 0.2) !important;
        z-index: 99999 !important;
        display: none !important;
        flex-direction: column !important;
        overflow: hidden !important;
    }

    .lf-quick-jump-menu.is-open {
        display: flex !important;
    }

    .lf-qj-search-box {
        padding: 10px 12px !important;
        background: #f8fafc !important;
        border-bottom: 1px solid #e2e8f0 !important;
        position: relative !important;
    }

    .lf-qj-search-box i {
        position: absolute !important;
        left: 22px !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        color: #94a3b8 !important;
        font-size: 12px !important;
        pointer-events: none !important;
    }

    .lf-qj-search-input {
        width: 100% !important;
        height: 36px !important;
        padding: 0 12px 0 32px !important;
        border-radius: 8px !important;
        background: #ffffff !important;
        border: 1px solid #cbd5e1 !important;
        color: #0f172a !important;
        font-size: 13px !important;
        font-family: 'Inter', sans-serif !important;
        outline: none !important;
    }

    .lf-qj-search-input:focus {
        border-color: #0f766e !important;
        box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.14) !important;
    }

    .lf-qj-count {
        padding: 6px 14px !important;
        font-size: 10.5px !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.06em !important;
        color: #64748b !important;
        background: #ffffff !important;
        border-bottom: 1px solid #f1f5f9 !important;
    }

    .lf-qj-list {
        max-height: 320px !important;
        overflow-y: auto !important;
        padding: 6px !important;
        display: flex !important;
        flex-direction: column !important;
        gap: 3px !important;
    }

    /* Rich Article/Section Row Item */
    .lf-qj-item {
        display: flex !important;
        align-items: flex-start !important;
        justify-content: space-between !important;
        gap: 10px !important;
        width: 100% !important;
        padding: 9px 10px !important;
        border: 1px solid transparent !important;
        border-radius: 9px !important;
        background: transparent !important;
        color: #1e293b !important;
        font-family: 'Inter', sans-serif !important;
        font-size: 13px !important;
        font-weight: 500 !important;
        text-align: left !important;
        line-height: 1.38 !important;
        cursor: pointer !important;
        transition: background-color 0.12s ease, border-color 0.12s ease, color 0.12s ease !important;
    }

    .lf-qj-item-main {
        display: flex !important;
        align-items: flex-start !important;
        gap: 9px !important;
        flex: 1 1 auto !important;
        min-width: 0 !important;
    }

    .lf-qj-badge {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 2px 7px !important;
        border-radius: 6px !important;
        background: #f0fdfa !important;
        border: 1px solid #ccfbf1 !important;
        color: #0f766e !important;
        font-size: 10.5px !important;
        font-weight: 800 !important;
        letter-spacing: 0.02em !important;
        white-space: nowrap !important;
        flex-shrink: 0 !important;
        margin-top: 1px !important;
    }

    .lf-qj-title {
        color: #0f172a !important;
        font-weight: 600 !important;
        font-size: 12.8px !important;
        word-break: break-word !important;
    }

    .lf-qj-item:hover {
        background: #f0fdfa !important;
        border-color: #ccfbf1 !important;
    }

    .lf-qj-item:hover .lf-qj-title {
        color: #0f766e !important;
    }

    .lf-qj-item.is-active {
        background: #0f766e !important;
        border-color: #0f766e !important;
        color: #ffffff !important;
    }

    .lf-qj-item.is-active .lf-qj-badge {
        background: rgba(255, 255, 255, 0.2) !important;
        border-color: rgba(255, 255, 255, 0.3) !important;
        color: #ffffff !important;
    }

    .lf-qj-item.is-active .lf-qj-title {
        color: #ffffff !important;
        font-weight: 700 !important;
    }

    .lf-qj-item .qj-check {
        font-size: 11px !important;
        flex-shrink: 0 !important;
        margin-top: 3px !important;
        opacity: 0 !important;
    }

    .lf-qj-item.is-active .qj-check {
        opacity: 1 !important;
        color: #ffffff !important;
    }

    .lf-qj-empty {
        padding: 22px 12px !important;
        text-align: center !important;
        color: #64748b !important;
        font-size: 12.5px !important;
    }

    /* Dark Theme Support */
    html[data-theme="dark"] .lf-quick-jump-btn,
    html[data-theme="dark"] .lf-split-select-trigger {
        background: #1a2234 !important;
        border-color: #2b364f !important;
        color: #f8fafc !important;
    }

    html[data-theme="dark"] .lf-quick-jump-btn:hover,
    html[data-theme="dark"] .lf-quick-jump-wrap.is-open .lf-quick-jump-btn,
    html[data-theme="dark"] .lf-split-select-trigger:hover,
    html[data-theme="dark"] .lf-split-select-wrap.is-open .lf-split-select-trigger {
        background: rgba(20, 184, 166, 0.16) !important;
        border-color: #14b8a6 !important;
        color: #14b8a6 !important;
    }

    html[data-theme="dark"] .lf-quick-jump-menu {
        background: #131926 !important;
        border-color: #232b3e !important;
        box-shadow: 0 20px 44px rgba(0, 0, 0, 0.55) !important;
    }

    html[data-theme="dark"] .lf-qj-search-box,
    html[data-theme="dark"] .lf-qj-count {
        background: #0f1523 !important;
        border-color: #232b3e !important;
        color: #94a3b8 !important;
    }

    html[data-theme="dark"] .lf-qj-search-input {
        background: #1a2234 !important;
        border-color: #2b364f !important;
        color: #f8fafc !important;
    }

    html[data-theme="dark"] .lf-qj-badge {
        background: rgba(20, 184, 166, 0.15) !important;
        border-color: rgba(20, 184, 166, 0.32) !important;
        color: #14b8a6 !important;
    }

    html[data-theme="dark"] .lf-qj-title {
        color: #e2e8f0 !important;
    }

    html[data-theme="dark"] .lf-qj-item:hover {
        background: rgba(20, 184, 166, 0.14) !important;
        border-color: rgba(20, 184, 166, 0.25) !important;
    }

    html[data-theme="dark"] .lf-qj-item:hover .lf-qj-title {
        color: #14b8a6 !important;
    }

    html[data-theme="dark"] .lf-qj-item.is-active {
        background: #0f766e !important;
        border-color: #0f766e !important;
    }

    html[data-theme="dark"] .lf-qj-item.is-active .lf-qj-title,
    html[data-theme="dark"] .lf-qj-item.is-active .lf-qj-badge {
        color: #ffffff !important;
    }

    @media (max-width: 640px) {
        .lf-quick-jump-btn {
            width: 32px !important;
            height: 32px !important;
            font-size: 13px !important;
        }
        .lf-quick-jump-menu {
            width: min(340px, calc(100vw - 24px)) !important;
            max-width: calc(100vw - 24px) !important;
        }
        .lf-qj-search-input {
            font-size: 16px !important;
            touch-action: manipulation !important;
        }
    }
</style>
<script>
    (function () {
        function escapeHtml(str) {
            return String(str || '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;');
        }

        function formatArticleRowHtml(label) {
            var clean = (label || '').replace(/\s+/g, ' ').trim();
            var match = clean.match(/^((?:Article|Section|Regulation|Order|Rule|Schedule|Amendment|Part|Chapter)\s+[0-9A-Za-z.()-]+)\s*[-–—:]\s*(.+)$/i);
            if (match) {
                return '<span class="lf-qj-item-main">' +
                    '<span class="lf-qj-badge">' + escapeHtml(match[1]) + '</span>' +
                    '<span class="lf-qj-title">' + escapeHtml(match[2]) + '</span>' +
                '</span><i class="fa-solid fa-check qj-check"></i>';
            }
            if (/introductory|preamble/i.test(clean)) {
                return '<span class="lf-qj-item-main">' +
                    '<span class="lf-qj-badge">Preamble</span>' +
                    '<span class="lf-qj-title">' + escapeHtml(clean) + '</span>' +
                '</span><i class="fa-solid fa-check qj-check"></i>';
            }
            return '<span class="lf-qj-item-main">' +
                '<span class="lf-qj-title">' + escapeHtml(clean) + '</span>' +
            '</span><i class="fa-solid fa-check qj-check"></i>';
        }

        function collectTocItems() {
            var sidebar = document.getElementById('leftSidebar') ||
                          document.getElementById('tocSidebar') ||
                          document.querySelector('.toc-sidebar');
            if (!sidebar) return [];
            var anchors = sidebar.querySelectorAll('a');
            var items = [];
            var seen = new Set();

            anchors.forEach(function (a) {
                if (a.closest('.toc-sidebar-footer')) return;
                if (a.hasAttribute('data-toggle') || a.hasAttribute('data-bs-toggle')) return;
                var href = (a.getAttribute('href') || '').trim();
                var text = (a.textContent || '').replace(/\s+/g, ' ').trim();
                if (!text || text.length < 2) return;
                if (href === '' || href === '#' || href.indexOf('javascript:') === 0) {
                    if (!a.className || a.className.indexOf('content_link') === -1) return;
                }
                var key = text + '|' + href;
                if (seen.has(key)) return;
                seen.add(key);

                var isActive = a.classList.contains('active') ||
                    a.classList.contains('active-article-highlight') ||
                    a.classList.contains('toc-active') ||
                    a.classList.contains('active-toc') ||
                    a.classList.contains('active-toc-link') ||
                    (a.parentElement && a.parentElement.classList.contains('active'));

                items.push({ el: a, label: text, active: isActive });
            });
            return items;
        }

        function closeAllQuickJumpMenus() {
            document.querySelectorAll('.lf-quick-jump-wrap.is-open, .lf-split-select-wrap.is-open').forEach(function (wrap) {
                wrap.classList.remove('is-open');
            });
            document.querySelectorAll('.lf-quick-jump-menu.is-open').forEach(function (menu) {
                menu.classList.remove('is-open');
            });
        }

        function positionQuickJumpMenu(triggerBtn, menuEl) {
            if (!triggerBtn || !menuEl) return;
            var rect = triggerBtn.getBoundingClientRect();
            var vw = window.innerWidth || document.documentElement.clientWidth;
            var vh = window.innerHeight || document.documentElement.clientHeight;
            var isMobile = vw <= 640;
            var menuWidth;
            var left;
            if (isMobile) {
                menuWidth = Math.min(340, vw - 24);
                menuEl.style.setProperty('width', menuWidth + 'px', 'important');
                left = Math.max(12, Math.round((vw - menuWidth) / 2));
            } else {
                // Keep clear of the left TOC sidebar if visible
                var minLeft = 12;
                var sidebar = document.getElementById('leftSidebar') || document.getElementById('tocSidebar') || document.querySelector('.toc-sidebar');
                if (sidebar) {
                    var sbRect = sidebar.getBoundingClientRect();
                    if (sbRect.width > 0 && sbRect.right > 0 && sbRect.right < vw - 260) {
                        minLeft = Math.max(minLeft, Math.round(sbRect.right) + 12);
                    }
                }

                menuWidth = Math.min(520, Math.max(320, vw - minLeft - 12), vw - 24);
                menuEl.style.setProperty('width', menuWidth + 'px', 'important');

                // Prefer aligning right edge with triggerBtn; clamp cleanly inside [minLeft, vw - menuWidth - 12]
                left = rect.right - menuWidth;
                if (left < minLeft) {
                    left = Math.max(minLeft, rect.left);
                }
                if (left + menuWidth > vw - 12) {
                    left = Math.max(minLeft, vw - menuWidth - 12);
                }
            }

            var top = rect.bottom + 8;
            var availableHeight = vh - top - 16;
            var listEl = menuEl.querySelector('.lf-qj-list');
            if (listEl) {
                var listMax = Math.max(160, Math.min(320, availableHeight - 102));
                listEl.style.setProperty('max-height', listMax + 'px', 'important');
            }

            menuEl.style.left = Math.round(left) + 'px';
            menuEl.style.top = Math.round(top) + 'px';
            menuEl.style.right = 'auto';
        }

        /* 1. Reader View Header Quick Jump */
        function mountQuickJumpInHeader() {
            var container = document.getElementById('display_content');
            if (!container) return;

            var header = container.querySelector('.content-meta-header, .nav-links');
            if (!header || header.querySelector('.lf-quick-jump-wrap')) return;

            var tocItems = collectTocItems();
            if (!tocItems.length) return;

            var bookmarkBtn = header.querySelector('.btn-bookmark-toggle, .content-act-bookmark');

            var rightGroup = document.createElement('div');
            rightGroup.className = 'lf-header-right-actions';

            var wrap = document.createElement('div');
            wrap.className = 'lf-quick-jump-wrap';

            var isConstitution = window.location.pathname.indexOf('/constitution') !== -1;
            var btnLabel = isConstitution ? 'Browse Articles' : 'Browse Sections';

            wrap.innerHTML =
                '<button type="button" class="lf-quick-jump-btn" title="' + btnLabel + '" aria-label="' + btnLabel + '">' +
                    '<i class="fa-solid fa-list-ul qj-icon"></i>' +
                '</button>';

            // Remove any stale portal menu from previous article render
            var oldPortal = document.getElementById('lfHeaderQuickJumpPortal');
            if (oldPortal) oldPortal.remove();

            var menuEl = document.createElement('div');
            menuEl.id = 'lfHeaderQuickJumpPortal';
            menuEl.className = 'lf-quick-jump-menu';
            menuEl.setAttribute('role', 'dialog');
            menuEl.setAttribute('aria-label', 'Quick Jump Menu');
            menuEl.innerHTML =
                '<div class="lf-qj-search-box">' +
                    '<i class="fa-solid fa-magnifying-glass"></i>' +
                    '<input type="text" class="lf-qj-search-input" placeholder="Search ' + (isConstitution ? 'article number or title...' : 'section number or title...') + '" autocomplete="off">' +
                '</div>' +
                '<div class="lf-qj-count"></div>' +
                '<div class="lf-qj-list"></div>';
            document.body.appendChild(menuEl);

            rightGroup.appendChild(wrap);

            if (bookmarkBtn && bookmarkBtn.parentNode) {
                bookmarkBtn.parentNode.insertBefore(rightGroup, bookmarkBtn);
                rightGroup.appendChild(bookmarkBtn);
            } else {
                header.appendChild(rightGroup);
            }

            var triggerBtn = wrap.querySelector('.lf-quick-jump-btn');
            var searchInput = menuEl.querySelector('.lf-qj-search-input');
            var countEl = menuEl.querySelector('.lf-qj-count');
            var listEl = menuEl.querySelector('.lf-qj-list');

            function renderList(filterText) {
                var latest = collectTocItems();
                var q = (filterText || '').trim().toLowerCase();
                var filtered = q ? latest.filter(function (it) { return it.label.toLowerCase().indexOf(q) !== -1; }) : latest;

                countEl.textContent = filtered.length + ' of ' + latest.length + (isConstitution ? ' Articles' : ' Sections');
                listEl.innerHTML = '';

                if (!filtered.length) {
                    listEl.innerHTML = '<div class="lf-qj-empty">No matching ' + (isConstitution ? 'articles' : 'sections') + ' found.</div>';
                    return;
                }

                var frag = document.createDocumentFragment();
                filtered.forEach(function (item) {
                    var btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'lf-qj-item' + (item.active ? ' is-active' : '');
                    btn.innerHTML = formatArticleRowHtml(item.label);
                    btn.addEventListener('click', function () {
                        closeAllQuickJumpMenus();
                        var collapseParent = item.el.closest('.collapse');
                        if (collapseParent && !collapseParent.classList.contains('show')) {
                            collapseParent.classList.add('show');
                        }
                        item.el.click();
                        try { item.el.scrollIntoView({ behavior: 'smooth', block: 'center' }); } catch (e) {}
                    });
                    frag.appendChild(btn);
                });
                listEl.appendChild(frag);

                var activeEl = listEl.querySelector('.lf-qj-item.is-active');
                if (activeEl && !q) {
                    try { activeEl.scrollIntoView({ block: 'center' }); } catch (e) {}
                }
            }

            triggerBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                var willOpen = !wrap.classList.contains('is-open');
                closeAllQuickJumpMenus();
                if (willOpen) {
                    wrap.classList.add('is-open');
                    menuEl.classList.add('is-open');
                    searchInput.value = '';
                    renderList('');
                    positionQuickJumpMenu(triggerBtn, menuEl);
                    setTimeout(function () { searchInput.focus(); }, 30);
                }
            });

            searchInput.addEventListener('input', function () { renderList(searchInput.value); });
            searchInput.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    var firstItem = listEl.querySelector('.lf-qj-item');
                    if (firstItem) { e.preventDefault(); firstItem.click(); }
                }
            });
            menuEl.addEventListener('click', function (e) { e.stopPropagation(); });
        }

        /* 2. Upgrade Split View Native <select class="split-article-select"> to Rich Searchable Dropdown */
        function enhanceSplitArticleSelects() {
            var isConstitution = window.location.pathname.indexOf('/constitution') !== -1;
            document.querySelectorAll('select.split-article-select').forEach(function (selectEl) {
                if (selectEl.getAttribute('data-lf-enhanced') === '1') return;
                selectEl.setAttribute('data-lf-enhanced', '1');
                selectEl.style.display = 'none';

                var wrap = document.createElement('div');
                wrap.className = 'lf-split-select-wrap';

                var defaultLabel = isConstitution ? 'Load Article' : 'Load Section';
                wrap.innerHTML =
                    '<button type="button" class="lf-split-select-trigger">' +
                        '<i class="fa-solid fa-compass qj-icon"></i>' +
                        '<span class="lf-split-trigger-text">' + defaultLabel + '</span>' +
                        '<i class="fa-solid fa-chevron-down qj-chevron"></i>' +
                    '</button>';

                var menuEl = document.createElement('div');
                menuEl.className = 'lf-quick-jump-menu';
                menuEl.setAttribute('role', 'dialog');
                menuEl.setAttribute('aria-label', 'Select Article');
                menuEl.innerHTML =
                    '<div class="lf-qj-search-box">' +
                        '<i class="fa-solid fa-magnifying-glass"></i>' +
                        '<input type="text" class="lf-qj-search-input" placeholder="Search ' + (isConstitution ? 'article number or title...' : 'section number or title...') + '" autocomplete="off">' +
                    '</div>' +
                    '<div class="lf-qj-count"></div>' +
                    '<div class="lf-qj-list"></div>';
                document.body.appendChild(menuEl);

                selectEl.parentNode.insertBefore(wrap, selectEl.nextSibling);

                var triggerBtn = wrap.querySelector('.lf-split-select-trigger');
                var triggerText = wrap.querySelector('.lf-split-trigger-text');
                var searchInput = menuEl.querySelector('.lf-qj-search-input');
                var countEl = menuEl.querySelector('.lf-qj-count');
                var listEl = menuEl.querySelector('.lf-qj-list');

                function syncTriggerLabel() {
                    var opt = selectEl.options[selectEl.selectedIndex];
                    if (opt && opt.value) {
                        triggerText.textContent = opt.textContent.trim();
                    } else {
                        triggerText.textContent = defaultLabel;
                    }
                }

                function renderSplitOptions(filterText) {
                    var opts = Array.prototype.slice.call(selectEl.options).filter(function (o) { return o.value !== ''; });
                    var q = (filterText || '').trim().toLowerCase();
                    var filtered = q ? opts.filter(function (o) { return o.textContent.toLowerCase().indexOf(q) !== -1; }) : opts;

                    countEl.textContent = filtered.length + ' of ' + opts.length + (isConstitution ? ' Articles' : ' Sections');
                    listEl.innerHTML = '';

                    if (!filtered.length) {
                        listEl.innerHTML = '<div class="lf-qj-empty">No matching ' + (isConstitution ? 'articles' : 'sections') + ' found.</div>';
                        return;
                    }

                    var currentVal = selectEl.value;
                    var frag = document.createDocumentFragment();
                    filtered.forEach(function (opt) {
                        var btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = 'lf-qj-item' + (opt.value === currentVal ? ' is-active' : '');
                        btn.innerHTML = formatArticleRowHtml(opt.textContent);
                        btn.addEventListener('click', function () {
                            selectEl.value = opt.value;
                            syncTriggerLabel();
                            closeAllQuickJumpMenus();
                            if (typeof jQuery !== 'undefined') {
                                jQuery(selectEl).trigger('change');
                            } else {
                                selectEl.dispatchEvent(new Event('change', { bubbles: true }));
                            }
                        });
                        frag.appendChild(btn);
                    });
                    listEl.appendChild(frag);

                    var activeEl = listEl.querySelector('.lf-qj-item.is-active');
                    if (activeEl && !q) {
                        try { activeEl.scrollIntoView({ block: 'center' }); } catch (e) {}
                    }
                }

                triggerBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    var willOpen = !wrap.classList.contains('is-open');
                    closeAllQuickJumpMenus();
                    if (willOpen) {
                        wrap.classList.add('is-open');
                        menuEl.classList.add('is-open');
                        searchInput.value = '';
                        renderSplitOptions('');
                        positionQuickJumpMenu(triggerBtn, menuEl);
                        setTimeout(function () { searchInput.focus(); }, 30);
                    }
                });

                searchInput.addEventListener('input', function () { renderSplitOptions(searchInput.value); });
                searchInput.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter') {
                        var firstItem = listEl.querySelector('.lf-qj-item');
                        if (firstItem) { e.preventDefault(); firstItem.click(); }
                    }
                });
                menuEl.addEventListener('click', function (e) { e.stopPropagation(); });

                selectEl.addEventListener('change', syncTriggerLabel);
                // Poll lightly when external scripts update selectEl.value programmatically
                setInterval(syncTriggerLabel, 800);
                syncTriggerLabel();
            });
        }

        document.addEventListener('click', closeAllQuickJumpMenus);
        window.addEventListener('resize', closeAllQuickJumpMenus);
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeAllQuickJumpMenus();
        });

        document.addEventListener('DOMContentLoaded', function () {
            mountQuickJumpInHeader();
            enhanceSplitArticleSelects();
            var target = document.getElementById('display_content');
            if (target && typeof MutationObserver !== 'undefined') {
                new MutationObserver(function () {
                    mountQuickJumpInHeader();
                }).observe(target, { childList: true, subtree: true });
            }
        });
    })();
</script>
