{{-- ====== PREMIUM GUEST UPGRADE MODAL & 10% SCROLL GATE ====== --}}
@php
    $isGuestOrExpired = !auth()->check() || !auth()->user()->hasFullAccess();
@endphp
@if($isGuestOrExpired)
<style>
    .notes-section, #notesSection, .notes-section-header,
    #btnViewSplit, #v-pills-split-tab, .tabPanedHide_split_view,
    a[onclick*="selectViewMode('split')"], button[onclick*="selectViewMode('split')"],
    .dropdown-item[onclick*="selectViewMode('split')"],
    .sidebar-divider, .sidebar-view-modes-divider,
    .premium-details-card, .premium-filter-card {
        display: none !important;
    }

    .premium-gate-modal-backdrop {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        z-index: 2147483647 !important;
        background: rgba(15, 23, 42, 0.72);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transition: opacity 0.28s cubic-bezier(0.22, 1, 0.36, 1), visibility 0.28s ease;
    }

    .premium-gate-modal-backdrop.active {
        opacity: 1 !important;
        visibility: visible !important;
        pointer-events: auto !important;
    }

    .premium-gate-modal {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        max-width: 460px;
        width: 100%;
        padding: 34px 30px 28px;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.28);
        text-align: center;
        position: relative;
        transform: translateY(16px) scale(0.97);
        transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1);
        color: #0f172a;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        filter: none !important;
        box-sizing: border-box;
    }

    .premium-gate-modal-backdrop.active .premium-gate-modal {
        transform: translateY(0) scale(1);
    }

    .premium-gate-close {
        position: absolute;
        top: 16px;
        right: 16px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #64748b;
        width: 34px;
        height: 34px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        font-size: 14px;
    }

    .premium-gate-close:hover {
        background: #fee2e2;
        color: #e11d48;
        border-color: #fecdd3;
    }

    .premium-gate-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: #0f766e;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
        font-size: 20px;
        color: #ffffff;
    }

    .premium-gate-title {
        font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        font-size: 16.5px;
        line-height: 1.35;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 8px;
        letter-spacing: -0.02em;
    }

    .premium-gate-desc {
        font-size: 13.5px;
        color: #64748b;
        line-height: 1.55;
        margin-bottom: 22px;
    }

    .premium-gate-roles {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-bottom: 16px;
    }

    .premium-role-btn {
        display: flex;
        align-items: center;
        padding: 12px 14px;
        border-radius: 11px;
        text-decoration: none !important;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        transition: border-color 0.15s ease, background-color 0.15s ease, transform 0.15s ease;
        text-align: left;
    }

    .premium-role-btn:hover {
        background: #f8fafc;
        border-color: #0f766e;
        color: #0f172a;
        transform: translateY(-1px);
    }

    .premium-role-btn.student,
    .premium-role-btn.lawyer,
    .premium-role-btn.researcher {
        background: #ffffff;
        color: #0f172a;
        border-color: #e2e8f0;
    }

    .premium-role-btn.student:hover    { border-color: #2563eb; background: #f8fafc; }
    .premium-role-btn.lawyer:hover     { border-color: #0d645d; background: #f8fafc; }
    .premium-role-btn.researcher:hover { border-color: #0f766e; background: #f8fafc; }

    .premium-role-icon {
        width: 36px;
        height: 36px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 12px;
        font-size: 15px;
        flex-shrink: 0;
    }
    .student .premium-role-icon    { background: #dbeafe; color: #1d4ed8; }
    .lawyer .premium-role-icon     { background: #ecfdf5; color: #065f46; }
    .researcher .premium-role-icon { background: #f3e8ff; color: #7e22ce; }

    .premium-role-arrow {
        margin-left: auto;
        font-size: 12px;
        color: #94a3b8;
    }

    .premium-role-btn:hover .premium-role-arrow {
        color: #0f766e;
    }

    .premium-role-btn.disabled {
        opacity: 0.65;
        background: #f8fafc;
        color: #64748b;
        cursor: not-allowed !important;
        pointer-events: none !important;
    }
    .premium-role-btn.disabled:hover {
        transform: none !important;
        border-color: #e2e8f0 !important;
    }

    .premium-role-badge-soon {
        margin-left: auto;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #f0fdfa;
        color: #065f46;
        border: 1px solid #a7f3d0;
        font-size: 10.5px;
        font-weight: 700;
        padding: 4px 9px;
        border-radius: 6px;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        line-height: 1;
    }

    .premium-role-badge-soon .pulse-dot {
        width: 6px;
        height: 6px;
        background: #0d645d;
        border-radius: 50%;
    }

    .premium-escape-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        padding: 12px 16px;
        margin-top: 4px;
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        color: #0f172a;
        font-size: 13.5px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }
    .premium-escape-btn:hover {
        background: #161925;
        color: #ffffff;
        border-color: #161925;
    }

    .content-blurred-by-gate {
        filter: blur(10px) opacity(0.25) !important;
        pointer-events: none !important;
        user-select: none !important;
        transition: filter 0.5s ease-out, opacity 0.5s ease-out !important;
    }

    /* Floating Unlock Notes Feature Widget for Guests */
    .guest-floating-notes-pill {
        position: fixed;
        bottom: 30px;
        right: 24px;
        z-index: 9999;
        display: none;
        opacity: 0;
        align-items: center;
        gap: 10px;
        padding: 8px 16px;
        background: rgba(15, 23, 42, 0.92);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(15, 118, 110, 0.45);
        border-radius: 50px;
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.5), 0 0 15px rgba(15, 118, 110, 0.15);
        cursor: pointer;
        transition: opacity 0.3s ease, transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        animation: guestPillFloat 3s infinite ease-in-out alternate;
    }

    @keyframes guestPillFloat {
        0% { transform: translateY(0); }
        100% { transform: translateY(-6px); }
    }

    .guest-floating-notes-pill:hover {
        transform: translateY(-4px) scale(1.03) !important;
        border-color: rgba(15, 118, 110, 0.8) !important;
        box-shadow: 0 16px 40px rgba(15, 118, 110, 0.3) !important;
    }

    .guest-pill-content {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .guest-pill-icon {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: rgba(15, 118, 110, 0.18);
        color: #0f766e;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
    }

    .guest-pill-text {
        color: #fff;
        font-size: 12.5px;
        font-weight: 600;
        letter-spacing: 0.2px;
    }

    .guest-pill-lock {
        color: #0f766e;
        font-size: 11px;
    }

    .guest-pill-close {
        background: rgba(255, 255, 255, 0.1);
        border: none;
        color: #94a3b8;
        width: 22px;
        height: 22px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        line-height: 1;
        cursor: pointer;
        margin-left: 4px;
        transition: all 0.2s ease;
    }

    .guest-pill-close:hover {
        color: #fff;
        background: rgba(239, 68, 68, 0.85);
    }
</style>

<div class="premium-gate-modal-backdrop" id="premiumGateModalBackdrop">
    <div class="premium-gate-modal">
        <button class="premium-gate-close" onclick="closePremiumGateModal()" id="premiumGateCloseBtn">
            <i class="fa-solid fa-xmark"></i>
        </button>

        <div class="premium-gate-icon">
            <i class="fa-solid fa-lock"></i>
        </div>

        <h3 class="premium-gate-title" id="premiumGateTitle">Create an Account of Your Choice</h3>
        
        <p class="premium-gate-desc" id="premiumGateDesc">
            Please select your preferred account type below to create an account and enjoy full access tailored to your legal needs.
        </p>

        <div class="premium-gate-roles">
            @auth
                @if(!auth()->user()->hasFullAccess())
                <a href="/subscription" class="premium-role-btn" style="background: #0f766e; border-color: #0f766e; color: #ffffff; margin-bottom: 10px;">
                    <span class="premium-role-icon" style="background: rgba(255, 255, 255, 0.18); color: #ffffff;"><i class="fa-solid fa-credit-card"></i></span>
                    <span><strong>Choose a Subscription Plan</strong></span>
                    <i class="fa-solid fa-chevron-right premium-role-arrow" style="color: #ffffff;"></i>
                </a>
                @endif
            @endauth

            @php
                $studentRegEnabled = \App\RegistrationSetting::get('student_registration_enabled', '1') === '1';
                $lawyerRegEnabled = \App\RegistrationSetting::get('lawyer_registration_enabled', '1') === '1';
                $researcherRegEnabled = \App\RegistrationSetting::get('researcher_registration_enabled', '1') === '1';
            @endphp

            @guest
                @if($studentRegEnabled)
                <a href="/register?role=student" class="premium-role-btn student">
                    <span class="premium-role-icon"><i class="fa-solid fa-graduation-cap"></i></span>
                    <span>Sign Up as a Student</span>
                    <i class="fa-solid fa-chevron-right premium-role-arrow"></i>
                </a>
                @else
                <div class="premium-role-btn student disabled" title="Student registration is coming soon">
                    <span class="premium-role-icon"><i class="fa-solid fa-graduation-cap"></i></span>
                    <span>Sign Up as a Student</span>
                    <span class="premium-role-badge-soon"><span class="pulse-dot"></span>Coming Soon</span>
                </div>
                @endif

                @if($lawyerRegEnabled)
                <a href="/register?role=lawyer" class="premium-role-btn lawyer">
                    <span class="premium-role-icon"><i class="fa-solid fa-gavel"></i></span>
                    <span>Sign Up as a Lawyer</span>
                    <i class="fa-solid fa-chevron-right premium-role-arrow"></i>
                </a>
                @else
                <div class="premium-role-btn lawyer disabled" title="Lawyer registration is coming soon">
                    <span class="premium-role-icon"><i class="fa-solid fa-gavel"></i></span>
                    <span>Sign Up as a Lawyer</span>
                    <span class="premium-role-badge-soon"><span class="pulse-dot"></span>Coming Soon</span>
                </div>
                @endif

                @if($researcherRegEnabled)
                <a href="/register?role=researcher" class="premium-role-btn researcher">
                    <span class="premium-role-icon"><i class="fa-solid fa-microscope"></i></span>
                    <span>Sign Up as a Researcher</span>
                    <i class="fa-solid fa-chevron-right premium-role-arrow"></i>
                </a>
                @else
                <div class="premium-role-btn researcher disabled" title="Researcher registration is coming soon">
                    <span class="premium-role-icon"><i class="fa-solid fa-microscope"></i></span>
                    <span>Sign Up as a Researcher</span>
                    <span class="premium-role-badge-soon"><span class="pulse-dot"></span>Coming Soon</span>
                </div>
                @endif
            @endguest
        </div>

        <button class="premium-escape-btn" onclick="returnToStartOfContent()" id="premiumEscapeBtn">
            <i class="fa-solid fa-arrow-up"></i> Return to Start of Content
        </button>
    </div>
</div>



@php
    $readingLimitEnabled = \App\ReadingLimitSetting::get('reading_limit_enabled', '1') == '1';
    $defaultScrollPercentage = (int) \App\ReadingLimitSetting::get('default_scroll_percentage', 10);
    $constitutionScrollPercentage = (int) \App\ReadingLimitSetting::get('constitution_scroll_percentage', 50);
    $caseLawScrollPercentage = (int) \App\ReadingLimitSetting::get('case_law_scroll_percentage', 20);
    $freePreviewSectionsCount = (int) \App\ReadingLimitSetting::get('free_preview_sections_count', 3);
@endphp

<script>
    window.GUEST_GATE_CONFIG = {
        enabled: {{ $readingLimitEnabled ? 'true' : 'false' }},
        defaultThreshold: {{ $defaultScrollPercentage }},
        constitutionThreshold: {{ $constitutionScrollPercentage }},
        caseLawThreshold: {{ $caseLawScrollPercentage }},
        freePreviewSections: {{ $freePreviewSectionsCount }}
    };

    (function() {
        if (window._premiumGuestGateScriptLoaded) {
            if (typeof window.resetGateForExpandedView === 'function') {
                window.resetGateForExpandedView();
            }
            return;
        }
        window._premiumGuestGateScriptLoaded = true;

        let scrollLocked = false;
        window._sectionClickModalOpen = false;
        let _userHasScrolledInExpandedView = false;

        window.hideGuestFloatingNotes = function() {
            try {
                sessionStorage.setItem('guestNotesPillDismissed', 'true');
            } catch(e) {}
            const pills = document.querySelectorAll('.guest-floating-notes-pill, #guestFloatingNotesWidget');
            pills.forEach(function(pill) {
                pill.setAttribute('data-dismissed-by-user', 'true');
                pill.style.opacity = '0';
                pill.style.transform = 'scale(0.8)';
                setTimeout(function() { pill.style.display = 'none'; }, 250);
            });
        };

        // Move modal backdrop & floating notes widget directly to <body> on DOM load
        function moveModalToBody() {
            const backdrops = document.querySelectorAll('#premiumGateModalBackdrop');
            if (backdrops.length > 1) {
                for (let i = 1; i < backdrops.length; i++) {
                    backdrops[i].remove();
                }
            }
            const backdrop = document.getElementById('premiumGateModalBackdrop');
            if (backdrop && backdrop.parentNode !== document.body) {
                document.body.appendChild(backdrop);
            }

            const pills = document.querySelectorAll('.guest-floating-notes-pill, #guestFloatingNotesWidget');
            pills.forEach(function(pill) {
                pill.remove();
            });
        }
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', moveModalToBody);
        } else {
            moveModalToBody();
        }

        if (typeof $ !== 'undefined') {
            $(document).ajaxComplete(function() {
                moveModalToBody();
            });
        }

        // Prevent wheel/touch scroll without hiding body scrollbar (zero layout shift)
        function preventScrollEvents(e) {
            if (scrollLocked) {
                e.preventDefault();
            }
        }
        window.addEventListener('wheel', preventScrollEvents, { passive: false });
        window.addEventListener('touchmove', preventScrollEvents, { passive: false });

        const path = window.location.pathname;
        const isConstitution = path.startsWith('/constitution');
        const isHomePage = path === '/';
        const isPublicPage = path.startsWith('/login') || path.startsWith('/register') || path.startsWith('/get-started');

        window.openPremiumGateModal = function(title, message, isScrollLock = false, isSectionClick = false) {
            moveModalToBody();
            const backdrop = document.getElementById('premiumGateModalBackdrop');
            const titleEl = document.getElementById('premiumGateTitle');
            const descEl = document.getElementById('premiumGateDesc');
            const closeBtn = document.getElementById('premiumGateCloseBtn');
            const escapeBtn = document.getElementById('premiumEscapeBtn');

            if (title) titleEl.textContent = title;
            if (message) descEl.textContent = message;

            if (isScrollLock) {
                if (closeBtn) closeBtn.style.display = 'none';
                if (escapeBtn) {
                    escapeBtn.style.display = 'inline-flex';
                    escapeBtn.innerHTML = '<i class="fa-solid fa-arrow-up"></i> Return to Start of Content';
                    escapeBtn.onclick = function() { window.returnToStartOfContent(); };
                }
            } else {
                if (closeBtn) closeBtn.style.display = 'flex';
                if (escapeBtn) {
                    escapeBtn.style.display = 'inline-flex';
                    @auth
                        escapeBtn.innerHTML = '<i class="fa-solid fa-credit-card"></i> View Subscription Plans';
                        escapeBtn.onclick = function() {
                            window.location.href = '/subscription';
                        };
                    @else
                        escapeBtn.innerHTML = '<i class="fa-solid fa-arrow-left"></i> Already have an account? Sign In';
                        escapeBtn.onclick = function() {
                            window.closePremiumGateModal();
                            if (typeof window.openLoginModal === 'function') {
                                window.openLoginModal();
                            }
                        };
                    @endauth
                }
            }

            // Track section-click modals so scroll gate and view-mode resets don't close them
            if (isSectionClick) {
                window._sectionClickModalOpen = true;
            }

            if (backdrop) backdrop.classList.add('active');
        };

        window.closePremiumGateModal = function() {
            const backdrop = document.getElementById('premiumGateModalBackdrop');
            if (backdrop) backdrop.classList.remove('active');
            window._sectionClickModalOpen = false;
        };

        window.openSignUpOptionsModal = function(title, message) {
            if (typeof window.closeLoginModal === 'function') {
                window.closeLoginModal();
            }
            const modalTitle = title || 'Create an Account of Your Choice';
            const modalDesc = message || 'Please select your preferred account type below to create an account and enjoy full access tailored to your legal needs.';
            window.openPremiumGateModal(modalTitle, modalDesc, false, true);
        };

        @if(!auth()->check() && request()->cookie('guest_access'))
        // In guest mode, intercept /get-started links (e.g., navbar Sign Up) to open the account-type modal
        document.addEventListener('click', function(e) {
            const link = e.target.closest('a[href]');
            if (!link) return;
            const rawHref = (link.getAttribute('href') || '').trim();
            if (rawHref === '/get-started' || rawHref.startsWith('/get-started?') || rawHref.endsWith('/get-started')) {
                e.preventDefault();
                e.stopPropagation();
                e.stopImmediatePropagation();
                window.openSignUpOptionsModal();
            }
        }, true);
        @endif

        window.returnToStartOfContent = function() {
            scrollLocked = false;
            ignoreGateUntil = Date.now() + 1000; // 1-second grace period while scrolling to top

            window.closePremiumGateModal();

            // Unblur content smoothly
            const blurredElements = document.querySelectorAll('.content-blurred-by-gate');
            blurredElements.forEach(function(el) {
                el.classList.remove('content-blurred-by-gate');
            });

            // Reset progress text indicators to 0%
            const progressEl = document.getElementById('progressPercent');
            const progressFill = document.getElementById('progressFill');
            if (progressEl) progressEl.textContent = '0%';
            if (progressFill) progressFill.style.width = '0%';

            // Immediately scroll window & document bodies to top
            window.scrollTo(0, 0);
            if (document.documentElement) document.documentElement.scrollTop = 0;
            if (document.body) document.body.scrollTop = 0;

            // Scroll all workspace/reader/case containers to top
            const containers = document.querySelectorAll('.main-wrapper-scrollable, .workspace-body, .split-panel-body, #display_content, .reader-container, #display_view_all_section, .reader-content-pane, .judgement_display, #v-pills-messages');
            containers.forEach(function(el) {
                el.scrollTop = 0;
            });
        };

        // Section Click Gate for Existing Laws, New Laws, Case Laws & Search Results (Section 4+)
        document.addEventListener('click', function(e) {
            const link = e.target.closest('a[href]');
            if (!link) return;

            const href = link.getAttribute('href') || '';
            const isSectionLinkClass = link.matches('.pre_content_link, .content_link, .regulation_content_link, .constitutional_content_link, .executive_content_link, .amendments_content_link, .amended_regulation_content_link, .sinlge_amended_act_content_link, .sinlge_regulation_act_content_link');
            const isSectionUrl = href.includes('/content/') || href.includes('/content_section/') || href.includes('/content?');

            if (isSectionLinkClass || isSectionUrl) {
                // Check 1: data-section-index attribute (position-based)
                const indexAttr = link.getAttribute('data-section-index');
                let index = indexAttr ? parseInt(indexAttr, 10) : null;

                // Check 2: If no data-section-index, determine position among sibling section links
                if (index === null) {
                    const sectionLinkSelector = '.pre_content_link, .content_link, .regulation_content_link, .constitutional_content_link, .executive_content_link, .amendments_content_link, .amended_regulation_content_link, .sinlge_amended_act_content_link, .sinlge_regulation_act_content_link';
                    const container = link.closest('.sidebar-content, .panel-body, #leftSidebar, .toc-tree, .toc-list, nav, ul, ol') || link.parentElement;
                    if (container) {
                        const allSectionLinks = container.querySelectorAll(sectionLinkSelector);
                        for (let i = 0; i < allSectionLinks.length; i++) {
                            if (allSectionLinks[i] === link) {
                                index = i + 1; // 1-based position
                                break;
                            }
                        }
                    }
                }
                
                const maxFreeSections = (window.GUEST_GATE_CONFIG && typeof window.GUEST_GATE_CONFIG.freePreviewSections !== 'undefined') ? window.GUEST_GATE_CONFIG.freePreviewSections : 3;
                const gateEnabled = !window.GUEST_GATE_CONFIG || window.GUEST_GATE_CONFIG.enabled;

                let isRestricted = false;

                if (gateEnabled && index !== null && index > maxFreeSections) {
                    isRestricted = true;
                }

                if (isRestricted) {
                    e.preventDefault();
                    e.stopPropagation();
                    e.stopImmediatePropagation();

                    // Format full section title text
                    const sectionSpan = link.querySelector('span');
                    let sectionTitle = sectionSpan ? sectionSpan.innerText.trim() : linkText;
                    sectionTitle = sectionTitle.replace(/\s+/g, ' ');

                    // Clean up title if it contains pipes from search result subtitles
                    if (sectionTitle.includes('|')) {
                        const parts = sectionTitle.split('|');
                        sectionTitle = parts[parts.length - 1].trim();
                    }

                    var isAuthUser = {{ auth()->check() ? 'true' : 'false' }};
                    var gateHeading = isAuthUser ? (sectionTitle + ' Requires Active Subscription') : (sectionTitle + ' is Locked for Guests');
                    var gateMsg = isAuthUser
                        ? ('Your demo period has expired. Please subscribe to regain full access and view ' + sectionTitle + ' and all sections.')
                        : ('As a guest, you can access full content for the first ' + maxFreeSections + ' sections. Please sign up as a Student, Lawyer, or Researcher to view ' + sectionTitle + ' and all remaining sections.');

                    openPremiumGateModal(
                        gateHeading,
                        gateMsg,
                        false,
                        true
                    );
                    return false;
                }
            }
        }, true);

        let ignoreGateUntil = 0;

        window.openNotesGateModal = function() {
            var isAuthUser = {{ auth()->check() ? 'true' : 'false' }};
            var notesHeading = isAuthUser ? 'Subscribe to Access Notes' : 'Create an Account of Your Choice';
            var notesMsg = isAuthUser
                ? 'Your demo period has expired. Please subscribe to regain full access to personal notes, bookmarks, and downloads.'
                : 'Please select your preferred account type below as a Student, Lawyer, or Researcher to save personal notes, annotations, and organize your legal research.';

            openPremiumGateModal(
                notesHeading,
                notesMsg,
                false,
                true
            );
        };

        function isExpandedViewActive() {
            const path = window.location.pathname;
            if (path.includes('/judgement') || path.includes('/case-law') || path.includes('/case_law') || path.includes('/cases')) {
                // Listing & category search pages (e.g. /judgement/Ghana, /judgement/all-countries) should NOT be restricted on scroll
                const segments = path.split('/').filter(Boolean);
                const lastSegment = segments[segments.length - 1] || '';
                const isNumericCaseId = /^\d+$/.test(lastSegment);

                if (!isNumericCaseId) {
                    return false;
                }
                return true;
            }
            if (path.includes('expanded') || path.includes('expanded-view') || path.includes('expanded_view')) {
                return true;
            }
            if (typeof window.currentViewMode !== 'undefined' && window.currentViewMode === 'expanded') {
                return true;
            }
            const expandedTab = document.getElementById('v-pills-messages-tab') || document.querySelector('a[href="#expandedTab"]');
            if (expandedTab && (expandedTab.classList.contains('active') || expandedTab.getAttribute('aria-selected') === 'true')) {
                return true;
            }
            const expandedPane = document.getElementById('v-pills-messages') || document.getElementById('expandedTab') || document.getElementById('acts_expanded_view');
            if (expandedPane && (expandedPane.classList.contains('active') || expandedPane.classList.contains('show'))) {
                return true;
            }
            return false;
        }

        function resetGateForExpandedView() {
            // Don't reset if a section-click restriction modal is currently open
            if (window._sectionClickModalOpen) return;

            scrollLocked = false;
            _userHasScrolledInExpandedView = false;
            ignoreGateUntil = Date.now() + 5000; // 5-second grace period while tab switches and renders

            // Unblur content
            const blurredElements = document.querySelectorAll('.content-blurred-by-gate');
            blurredElements.forEach(function(el) {
                el.classList.remove('content-blurred-by-gate');
            });
            window.closePremiumGateModal();

            // Reset progress text
            const progressEl = document.getElementById('progressPercent');
            const progressFill = document.getElementById('progressFill');
            if (progressEl) progressEl.textContent = '0%';
            if (progressFill) progressFill.style.width = '0%';

            // Immediately scroll all containers to top
            window.scrollTo(0, 0);
            const containers = document.querySelectorAll('.workspace-body, #v-pills-messages, #display_view_all_section, #display_content, .reader-container, .split-panel-body, .main-wrapper-scrollable, #expandedTab, #acts_expanded_view, #display_country_constitution');
            containers.forEach(function(el) {
                el.scrollTop = 0;
            });
        }
        window.resetGateForExpandedView = resetGateForExpandedView;

        // Track genuine user scroll to enable the reading progress gate
        // This prevents false-positive blur on initial expanded view load
        (function() {
            let scrollDebounce = null;
            function onUserScroll() {
                if (isExpandedViewActive() && !_userHasScrolledInExpandedView) {
                    // Only count as genuine scroll if past grace period
                    if (Date.now() >= ignoreGateUntil) {
                        if (scrollDebounce) clearTimeout(scrollDebounce);
                        scrollDebounce = setTimeout(function() {
                            _userHasScrolledInExpandedView = true;
                        }, 100);
                    }
                }
            }
            window.addEventListener('scroll', onUserScroll, true);
            window.addEventListener('touchmove', function() {
                if (isExpandedViewActive() && Date.now() >= ignoreGateUntil) {
                    _userHasScrolledInExpandedView = true;
                }
            }, true);
        })();

        // Reset scroll gate synchronously when user clicks Expanded View or switches tabs
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('[onclick*="selectViewMode"], #v-pills-messages-tab, .toggle_expanded_view, .nav-tab-premium, .sidebar-view-btn, .dropdown-item, .bg-color-expanded, .expanded_link');
            if (btn) {
                resetGateForExpandedView();
                setTimeout(resetGateForExpandedView, 150);
                setTimeout(resetGateForExpandedView, 500);
                setTimeout(resetGateForExpandedView, 1200);
            }
        }, true);

        // Also listen to Bootstrap tab change events
        if (typeof $ !== 'undefined') {
            $(document).on('show.bs.tab shown.bs.tab', '#v-pills-messages-tab, a[href="#v-pills-messages"], a[href="#expandedTab"]', function() {
                resetGateForExpandedView();
                setTimeout(resetGateForExpandedView, 300);
                setTimeout(resetGateForExpandedView, 800);
            });
        }

        // Reading Progress Gate for Existing Laws, New Laws, Case Laws, and Constitution (50% Constitution, 20% Case Laws, 10% Expanded View)
        if (!isHomePage && !isPublicPage) {
            const checkReadingProgressGate = function() {
                // If in grace period, do not evaluate gate
                if (Date.now() < ignoreGateUntil) {
                    return;
                }

                if (window.GUEST_GATE_CONFIG && !window.GUEST_GATE_CONFIG.enabled) {
                    if (scrollLocked && !window._sectionClickModalOpen) {
                        scrollLocked = false;
                        const blurredElements = document.querySelectorAll('.content-blurred-by-gate');
                        blurredElements.forEach(function(el) {
                            el.classList.remove('content-blurred-by-gate');
                        });
                        window.closePremiumGateModal();
                    }
                    return;
                }

                // The reading progress gate applies to Expanded View & Case Laws pages
                if (!isExpandedViewActive()) {
                    if (scrollLocked && !window._sectionClickModalOpen) {
                        scrollLocked = false;
                        const blurredElements = document.querySelectorAll('.content-blurred-by-gate');
                        blurredElements.forEach(function(el) {
                            el.classList.remove('content-blurred-by-gate');
                        });
                        window.closePremiumGateModal();
                    }
                    return;
                }

                const pathSegments = path.split('/').filter(Boolean);
                const lastPathSegment = pathSegments[pathSegments.length - 1] || '';
                const isCaseLawPage = (path.includes('/judgement') || path.includes('/case-law') || path.includes('/case_law') || path.includes('/cases')) && /^\d+$/.test(lastPathSegment);
                
                const cfg = window.GUEST_GATE_CONFIG || {
                    defaultThreshold: 10,
                    constitutionThreshold: 50,
                    caseLawThreshold: 20
                };

                let targetThreshold = cfg.defaultThreshold;
                let docTypeName = 'document';

                if (isConstitution) {
                    targetThreshold = cfg.constitutionThreshold;
                    docTypeName = 'Constitution document';
                } else if (isCaseLawPage) {
                    targetThreshold = cfg.caseLawThreshold;
                    docTypeName = 'case judgment';
                }

                let currentProgress = 0;

                // Find active scroll container
                const scrollEl = document.querySelector('.main-wrapper-scrollable') || document.querySelector('.workspace-body') || document.querySelector('#display_view_all_section') || document.querySelector('.judgement_display') || document.querySelector('#expandedTab') || document.querySelector('#acts_expanded_view');

                let scrollTop = 0;
                let scrollHeight = 0;
                let clientHeight = 0;

                if (scrollEl && scrollEl.scrollHeight > scrollEl.clientHeight) {
                    scrollTop = scrollEl.scrollTop;
                    scrollHeight = scrollEl.scrollHeight;
                    clientHeight = scrollEl.clientHeight;
                } else {
                    scrollTop = window.pageYOffset || document.documentElement.scrollTop || document.body.scrollTop || 0;
                    scrollHeight = document.documentElement.scrollHeight || document.body.scrollHeight || 0;
                    clientHeight = window.innerHeight || document.documentElement.clientHeight || 0;
                }

                const maxScroll = scrollHeight - clientHeight;
                if (maxScroll > 20) {
                    currentProgress = Math.round((scrollTop / maxScroll) * 100);
                }

                // Update reading progress bar text if present
                const progressEl = document.getElementById('progressPercent');
                const progressFill = document.getElementById('progressFill');
                if (progressEl) {
                    progressEl.textContent = currentProgress + '%';
                }
                if (progressFill) {
                    progressFill.style.width = currentProgress + '%';
                }

                // Automatically reset scrollLocked and unblur if user is under target threshold or at top of page
                // But never close a section-click restriction modal (only close scroll-gate modals)
                if ((currentProgress < targetThreshold || scrollTop <= 50) && !window._sectionClickModalOpen) {
                    scrollLocked = false;
                    const blurredElements = document.querySelectorAll('.content-blurred-by-gate');
                    blurredElements.forEach(function(el) {
                        el.classList.remove('content-blurred-by-gate');
                    });
                    window.closePremiumGateModal();
                }

                if (currentProgress >= targetThreshold && !scrollLocked && _userHasScrolledInExpandedView) {
                    scrollLocked = true;

                    // Apply blur to reading containers smoothly
                    const targetElements = document.querySelectorAll('.main-wrapper-scrollable, .container-fluid, .content-wrapper, main, .workspace-body, #display_view_all_section, .reader-container, .judgement_display, #display_country_constitution, #v-pills-messages, #expandedTab, #acts_expanded_view');
                    targetElements.forEach(function(target) {
                        target.classList.add('content-blurred-by-gate');
                    });

                    let isAuthUser = {{ auth()->check() ? 'true' : 'false' }};
                    let modalTitle = 'Reading Limit Reached (' + targetThreshold + '%)';
                    let modalDesc = '';

                    if (isAuthUser) {
                        modalDesc = 'You have reached ' + targetThreshold + '% of this ' + docTypeName + '. Your demo period has expired. Please subscribe to regain full access to read full laws and case judgments without limits.';
                    } else {
                        modalDesc = 'You have reached ' + targetThreshold + '% of this ' + docTypeName + '. Sign up as a Student, Lawyer, or Researcher to continue reading full laws and case judgments.';
                        if (isConstitution) {
                            modalDesc = 'You have reached ' + targetThreshold + '% of the Constitution document in Expanded View. Sign up as a Student, Lawyer, or Researcher to continue reading full constitutional texts and legal documents.';
                        } else if (isCaseLawPage) {
                            modalDesc = 'You have reached ' + targetThreshold + '% of this case judgment. Sign up as a Student, Lawyer, or Researcher to continue reading full legal judgments and case laws.';
                        }
                    }

                    openPremiumGateModal(modalTitle, modalDesc, true);
                }
            };

            // Run check on fast interval (4x per second)
            setInterval(checkReadingProgressGate, 250);

            // Event listeners
            window.addEventListener('scroll', checkReadingProgressGate, true);
            window.addEventListener('touchmove', checkReadingProgressGate, true);
        }
    })();
</script>
@guest
@include('partials._login_modal')
@include('partials._demo_intro_modal')
@endguest
@endif
@include('partials._adwoa_chatbot')

