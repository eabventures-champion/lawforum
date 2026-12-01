{{-- Quick Jump Article/Section Browser right beside Bookmark in Reader Header --}}
<style id="lf-reader-quick-jump-styles">
    .lf-header-right-actions {
        display: inline-flex !important;
        align-items: center !important;
        gap: 8px !important;
        flex-shrink: 0 !important;
        position: relative !important;
    }

    .lf-quick-jump-wrap {
        position: relative !important;
        display: inline-flex !important;
        align-items: center !important;
    }

    .lf-quick-jump-btn {
        display: inline-flex !important;
        align-items: center !important;
        gap: 7px !important;
        height: 36px !important;
        padding: 0 13px !important;
        border-radius: 999px !important;
        background: #f8fafc !important;
        border: 1px solid #cbd5e1 !important;
        color: #0f172a !important;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        cursor: pointer !important;
        white-space: nowrap !important;
        transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease !important;
    }

    .lf-quick-jump-btn i.qj-icon {
        color: #0f766e !important;
        font-size: 13px !important;
    }

    .lf-quick-jump-btn i.qj-chevron {
        font-size: 10px !important;
        color: #64748b !important;
        transition: transform 0.18s ease !important;
    }

    .lf-quick-jump-btn:hover,
    .lf-quick-jump-wrap.is-open .lf-quick-jump-btn {
        background: #f0fdfa !important;
        border-color: #0f766e !important;
        color: #0f766e !important;
    }

    .lf-quick-jump-wrap.is-open .lf-quick-jump-btn i.qj-chevron {
        transform: rotate(180deg) !important;
        color: #0f766e !important;
    }

    /* Searchable Popover Menu */
    .lf-quick-jump-menu {
        position: absolute !important;
        top: calc(100% + 8px) !important;
        right: 0 !important;
        width: 340px !important;
        max-width: min(340px, 86vw) !important;
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        border-top: 3px solid #0f766e !important;
        border-radius: 14px !important;
        box-shadow: 0 18px 42px rgba(15, 23, 42, 0.16) !important;
        z-index: 1200 !important;
        display: none !important;
        flex-direction: column !important;
        overflow: hidden !important;
    }

    .lf-quick-jump-wrap.is-open .lf-quick-jump-menu {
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
        font-size: 11px !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.05em !important;
        color: #64748b !important;
        background: #ffffff !important;
        border-bottom: 1px solid #f1f5f9 !important;
    }

    .lf-qj-list {
        max-height: 300px !important;
        overflow-y: auto !important;
        padding: 6px !important;
        display: flex !important;
        flex-direction: column !important;
        gap: 2px !important;
    }

    .lf-qj-item {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        gap: 8px !important;
        width: 100% !important;
        padding: 8px 10px !important;
        border: none !important;
        border-radius: 8px !important;
        background: transparent !important;
        color: #334155 !important;
        font-family: 'Inter', sans-serif !important;
        font-size: 13px !important;
        font-weight: 500 !important;
        text-align: left !important;
        line-height: 1.35 !important;
        cursor: pointer !important;
        transition: background-color 0.12s ease, color 0.12s ease !important;
    }

    .lf-qj-item:hover {
        background: #f0fdfa !important;
        color: #0f766e !important;
    }

    .lf-qj-item.is-active {
        background: #0f766e !important;
        color: #ffffff !important;
        font-weight: 700 !important;
    }

    .lf-qj-item .qj-check {
        font-size: 11px !important;
        flex-shrink: 0 !important;
        opacity: 0 !important;
    }

    .lf-qj-item.is-active .qj-check {
        opacity: 1 !important;
        color: #ffffff !important;
    }

    .lf-qj-empty {
        padding: 20px 12px !important;
        text-align: center !important;
        color: #64748b !important;
        font-size: 12.5px !important;
    }

    /* Dark Theme Support */
    html[data-theme="dark"] .lf-quick-jump-btn {
        background: #1a2234 !important;
        border-color: #2b364f !important;
        color: #f8fafc !important;
    }

    html[data-theme="dark"] .lf-quick-jump-btn:hover,
    html[data-theme="dark"] .lf-quick-jump-wrap.is-open .lf-quick-jump-btn {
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

    html[data-theme="dark"] .lf-qj-item {
        color: #cbd5e1 !important;
    }

    html[data-theme="dark"] .lf-qj-item:hover {
        background: rgba(20, 184, 166, 0.14) !important;
        color: #14b8a6 !important;
    }

    html[data-theme="dark"] .lf-qj-item.is-active {
        background: #0f766e !important;
        color: #ffffff !important;
    }

    @media (max-width: 640px) {
        .lf-quick-jump-btn {
            height: 32px !important;
            padding: 0 10px !important;
            font-size: 12px !important;
        }
        .lf-quick-jump-btn .qj-label {
            display: none !important;
        }
        .lf-quick-jump-menu {
            right: -42px !important;
            width: min(300px, 88vw) !important;
        }
    }
</style>
<script>
    (function () {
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
            document.querySelectorAll('.lf-quick-jump-wrap.is-open').forEach(function (wrap) {
                wrap.classList.remove('is-open');
            });
        }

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
                '<button type="button" class="lf-quick-jump-btn" title="Quickly browse & jump to any article or section">' +
                    '<i class="fa-solid fa-compass qj-icon"></i>' +
                    '<span class="qj-label">' + btnLabel + '</span>' +
                    '<i class="fa-solid fa-chevron-down qj-chevron"></i>' +
                '</button>' +
                '<div class="lf-quick-jump-menu" role="dialog" aria-label="Quick Jump Menu">' +
                    '<div class="lf-qj-search-box">' +
                        '<i class="fa-solid fa-magnifying-glass"></i>' +
                        '<input type="text" class="lf-qj-search-input" placeholder="Search ' + (isConstitution ? 'article number or title...' : 'section number or title...') + '" autocomplete="off">' +
                    '</div>' +
                    '<div class="lf-qj-count"></div>' +
                    '<div class="lf-qj-list"></div>' +
                '</div>';

            rightGroup.appendChild(wrap);

            if (bookmarkBtn && bookmarkBtn.parentNode === header) {
                header.insertBefore(rightGroup, bookmarkBtn);
                rightGroup.appendChild(bookmarkBtn);
            } else {
                header.appendChild(rightGroup);
            }

            var triggerBtn = wrap.querySelector('.lf-quick-jump-btn');
            var searchInput = wrap.querySelector('.lf-qj-search-input');
            var countEl = wrap.querySelector('.lf-qj-count');
            var listEl = wrap.querySelector('.lf-qj-list');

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
                    btn.innerHTML = '<span>' + item.label.replace(/</g, '&lt;').replace(/>/g, '&gt;') + '</span><i class="fa-solid fa-check qj-check"></i>';
                    btn.addEventListener('click', function () {
                        closeAllQuickJumpMenus();
                        // Expand parent chapter collapse if closed
                        var collapseParent = item.el.closest('.collapse');
                        if (collapseParent && !collapseParent.classList.contains('show')) {
                            collapseParent.classList.add('show');
                        }
                        item.el.click();
                        try {
                            item.el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        } catch (e) {}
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
                    searchInput.value = '';
                    renderList('');
                    setTimeout(function () { searchInput.focus(); }, 30);
                }
            });

            searchInput.addEventListener('input', function () {
                renderList(searchInput.value);
            });

            searchInput.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    var firstItem = listEl.querySelector('.lf-qj-item');
                    if (firstItem) {
                        e.preventDefault();
                        firstItem.click();
                    }
                }
            });

            wrap.querySelector('.lf-quick-jump-menu').addEventListener('click', function (e) {
                e.stopPropagation();
            });
        }

        document.addEventListener('click', closeAllQuickJumpMenus);
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeAllQuickJumpMenus();
        });

        document.addEventListener('DOMContentLoaded', function () {
            mountQuickJumpInHeader();
            var target = document.getElementById('display_content');
            if (target && typeof MutationObserver !== 'undefined') {
                new MutationObserver(function () {
                    mountQuickJumpInHeader();
                }).observe(target, { childList: true, subtree: true });
            }
        });
    })();
</script>
