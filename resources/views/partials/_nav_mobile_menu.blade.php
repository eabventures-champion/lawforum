{{-- Mobile Navigation Menu Links --}}
{{-- Renders the headerMenus for the mobile nav panel with active item support --}}
@if(auth()->check() || request()->cookie('guest_access'))
@php
    $currentPath = trim(request()->path(), '/');
    $isGuest = !auth()->check();
    $isDashboard = (isset($inDashboardHeader) && $inDashboardHeader) || request()->is('home*') || request()->is('accounts/*') || request()->is('subscription*');

    // Identify primary section from current URL route
    $activeSection = '';
    if (strpos($currentPath, 'constitution') === 0) {
        $activeSection = 'constitution';
    } elseif (strpos($currentPath, 'judgement') === 0 || strpos($currentPath, 'case') === 0 || strpos($currentPath, 'ghana-case-laws') === 0) {
        $activeSection = 'case_laws';
    } elseif (strpos($currentPath, 'existing-laws') === 0 || strpos($currentPath, 'pre_1992') === 0 || strpos($currentPath, 'pre-1992') === 0) {
        $activeSection = 'existing_laws';
    } elseif (strpos($currentPath, 'post_1992') === 0 || strpos($currentPath, 'post-1992') === 0 || strpos($currentPath, 'new-laws') === 0) {
        $activeSection = 'new_laws';
    } elseif (strpos($currentPath, 'news') === 0 || strpos($currentPath, 'News') === 0) {
        $activeSection = 'news';
    } elseif (strpos($currentPath, 'chatroom') === 0) {
        $activeSection = 'chatroom';
    } elseif (strpos($currentPath, 'marketplace') === 0) {
        $activeSection = 'marketplace';
    } elseif (strpos($currentPath, 'jobs') === 0) {
        $activeSection = 'jobs';
    } elseif (strpos($currentPath, 'blog') === 0) {
        $activeSection = 'blog';
    }

    $isAdminMob = auth()->check() && (
        (method_exists(auth()->user(), 'isAdmin') && auth()->user()->isAdmin())
        || (auth()->user()->role_id == 1)
        || (strtolower(auth()->user()->user_type ?? '') === 'admin')
    );
    $isResearcherMob = auth()->check() && !$isAdminMob && (strtolower(auth()->user()->user_type ?? '') === 'researcher');
    $navbarResearcherAllowedMob = \App\AdditionalMenuSetting::isEnabled('navbar_researcher_enabled', true);
    $canShowAdditionalMenusMob = !$isAdminMob && (!$isResearcherMob || $navbarResearcherAllowedMob);
@endphp

@if(!$isDashboard)
<div class="mobile-drawer-section-label">Main</div>
@endif

@foreach($headerMenus as $menu)
    @php
        $titleLower = strtolower(trim($menu->title));
        $isConstitution = ($titleLower === 'constitution' || $menu->slug === 'constitution' || strpos($titleLower, 'constitution') !== false);

        // For guest users, or researchers on non-dashboard pages (e.g. homepage http://localhost:8000/),
        // don't show the menus from Existing Laws to News & Articles; they are replaced with Chatroom, Marketplace & Jobs
        if (($isGuest || ($isResearcherMob && !$isDashboard)) && !$isConstitution) {
            continue;
        }

        $menuUrl = '#';
        if ($menu->is_dropdown) {
            if ($menu->children && count($menu->children) > 0) {
                $firstChild = $menu->children->first();
                if ($firstChild->is_dropdown && $firstChild->children->count() > 0) {
                    $firstGrandchild = $firstChild->children->first();
                    $menuUrl = $firstGrandchild->custom_content ? route('dynamic.page', $firstGrandchild->slug) : $firstGrandchild->url;
                } else {
                    $menuUrl = $firstChild->custom_content ? route('dynamic.page', $firstChild->slug) : $firstChild->url;
                }
            }
        } else {
            $menuUrl = $menu->custom_content ? route('dynamic.page', $menu->slug) : $menu->url;
        }

        $menuPath = trim(parse_url($menuUrl, PHP_URL_PATH) ?? '', '/');
        $isMenuActive = false;

        if ($activeSection !== '') {
            if ($activeSection === 'constitution' && $titleLower === 'constitution') {
                $isMenuActive = true;
            } elseif ($activeSection === 'case_laws' && ($titleLower === 'case laws' || $titleLower === 'case-laws' || $titleLower === 'judgement')) {
                $isMenuActive = true;
            } elseif ($activeSection === 'existing_laws' && (strpos($titleLower, 'existing') !== false || strpos($titleLower, 'pre-1992') !== false || strpos($titleLower, 'pre 1992') !== false)) {
                $isMenuActive = true;
            } elseif ($activeSection === 'new_laws' && strpos($titleLower, 'news') === false && (strpos($titleLower, 'new') !== false || strpos($titleLower, 'post-1992') !== false || strpos($titleLower, 'post 1992') !== false)) {
                $isMenuActive = true;
            } elseif ($activeSection === 'news' && ($titleLower === 'news' || strpos($titleLower, 'news') !== false)) {
                $isMenuActive = true;
            }
        } else {
            if (!empty($menuPath) && $menuPath !== '#' && $menuPath !== '/') {
                if ($currentPath === $menuPath || strpos($currentPath, $menuPath . '/') === 0) {
                    $isMenuActive = true;
                }
            }
        }
    @endphp
    @if($menu->is_dropdown && $menu->children && $menu->children->count() > 0)
        <div class="mobile-nav-group mobile-nav-dropdown-wrap" id="mobileGroup_menu_{{ $menu->id }}">
            <a href="javascript:void(0)" 
               class="mobile-nav-card-link mobile-nav-dropdown-toggle {{ $isMenuActive ? 'active' : '' }}" 
               onclick="toggleMobileNavFocus('mobileGroup_menu_{{ $menu->id }}', this)">
                <i class="fa-solid {{ $isConstitution ? 'fa-landmark-dome' : 'fa-folder-open' }} mobile-menu-icon" style="color: #0f766e;"></i>
                <span class="mobile-menu-label-wrap">
                    <span>{{ $menu->title }}</span>
                    <i class="fa-solid fa-chevron-down mobile-submenu-arrow"></i>
                </span>
            </a>

            <div class="mobile-submenu-list" id="mobileSubmenu_menu_{{ $menu->id }}" style="display: none;">
                @foreach($menu->children as $child)
                    @php
                        $childUrl = $child->custom_content ? route('dynamic.page', $child->slug) : ($child->url ?? '#');
                        $childPath = trim(parse_url($childUrl, PHP_URL_PATH) ?? '', '/');
                        $isChildActive = !empty($childPath) && $childPath !== '#' && ($currentPath === $childPath || strpos($currentPath, $childPath . '/') === 0);

                        $childTitle = trim($child->title);
                        $iconClass = 'fa-circle-dot';
                        $iconColor = '#94a3b8';
                        if ($isConstitution) {
                            if (stripos($childTitle, 'Ghana') !== false) {
                                $iconClass = 'fa-star';
                                $iconColor = '#0f766e';
                            } elseif (stripos($childTitle, 'Africa') !== false) {
                                $iconClass = 'fa-earth-africa';
                                $iconColor = '#10b981';
                            } elseif (stripos($childTitle, 'Asia') !== false) {
                                $iconClass = 'fa-earth-asia';
                                $iconColor = '#0f766e';
                            } elseif (stripos($childTitle, 'Europe') !== false) {
                                $iconClass = 'fa-earth-europe';
                                $iconColor = '#3b82f6';
                            } elseif (stripos($childTitle, 'North America') !== false || stripos($childTitle, 'North-America') !== false) {
                                $iconClass = 'fa-earth-americas';
                                $iconColor = '#06b6d4';
                            } elseif (stripos($childTitle, 'South America') !== false || stripos($childTitle, 'South-America') !== false) {
                                $iconClass = 'fa-earth-americas';
                                $iconColor = '#8b5cf6';
                            }
                        } else {
                            if (stripos($childTitle, 'Republic') !== false) {
                                $iconClass = 'fa-landmark';
                                $iconColor = '#0f766e';
                            } elseif (stripos($childTitle, 'Law') !== false || stripos($childTitle, 'Act') !== false) {
                                $iconClass = 'fa-scale-balanced';
                                $iconColor = '#3b82f6';
                            } elseif (stripos($childTitle, 'Decree') !== false) {
                                $iconClass = 'fa-scroll';
                                $iconColor = '#10b981';
                            } elseif (stripos($childTitle, 'Instrument') !== false) {
                                $iconClass = 'fa-file-shield';
                                $iconColor = '#8b5cf6';
                            } elseif (stripos($childTitle, 'Amendment') !== false) {
                                $iconClass = 'fa-pen-to-square';
                                $iconColor = '#06b6d4';
                            }
                        }
                    @endphp
                    @if($child->is_dropdown && $child->children && $child->children->count() > 0)
                        @foreach($child->children as $grandchild)
                            @php
                                $gcUrl = $grandchild->custom_content ? route('dynamic.page', $grandchild->slug) : ($grandchild->url ?? '#');
                                $gcPath = trim(parse_url($gcUrl, PHP_URL_PATH) ?? '', '/');
                                $isGcActive = !empty($gcPath) && $gcPath !== '#' && ($currentPath === $gcPath || strpos($currentPath, $gcPath . '/') === 0);
                            @endphp
                            <a href="{{ $gcUrl }}" class="mobile-submenu-item {{ $isGcActive ? 'active' : '' }}">
                                <i class="fa-solid fa-scroll" style="color: #10b981; width: 16px;"></i>
                                <span>{{ $grandchild->title }}</span>
                            </a>
                        @endforeach
                    @else
                        <a href="{{ $childUrl }}" class="mobile-submenu-item {{ $isChildActive ? 'active' : '' }}">
                            <i class="fa-solid {{ $iconClass }}" style="color: {{ $iconColor }}; width: 16px;"></i>
                            <span>{{ $child->title }}</span>
                        </a>
                    @endif
                @endforeach
            </div>
        </div>
    @elseif($titleLower === 'news' || strpos($titleLower, 'news') !== false)
        <div class="mobile-nav-group" id="mobileGroup_menu_{{ $menu->id }}">
            <a href="{{ (!empty($menuUrl) && $menuUrl !== '#') ? $menuUrl : '/News/Ghana-News/1' }}" class="mobile-nav-card-link {{ $isMenuActive ? 'active' : '' }}" style="color: #0f766e !important; font-weight: 700;">
                <i class="fa-solid fa-newspaper mobile-menu-icon" style="color: #0f766e;"></i>
                <span class="mobile-menu-label-wrap">
                    <span>{{ $menu->title }}</span>
                    <i class="fa-solid fa-chevron-right mobile-link-chevron" aria-hidden="true"></i>
                </span>
            </a>
        </div>
    @else
        <div class="mobile-nav-group" id="mobileGroup_menu_{{ $menu->id }}">
            <a href="{{ $menuUrl }}" class="mobile-nav-card-link {{ $isMenuActive ? 'active' : '' }}">
                <i class="fa-solid fa-scale-balanced mobile-menu-icon" style="color: #0f766e;"></i>
                <span class="mobile-menu-label-wrap">
                    <span>{{ $menu->title }}</span>
                    <i class="fa-solid fa-chevron-right mobile-link-chevron" aria-hidden="true"></i>
                </span>
            </a>
        </div>
    @endif

    @if($isConstitution && !$isDashboard)
        <div class="mobile-nav-group" id="mobileGroup_pricing">
            <a href="{{ route('pricing') }}" class="mobile-nav-card-link {{ request()->is('pricing*') ? 'active' : '' }}" onclick="document.getElementById('mobileNav').classList.remove('open');">
                <i class="fa-solid fa-tags mobile-menu-icon" style="color: #0f766e;"></i>
                <span class="mobile-menu-label-wrap">
                    <span>Pricing</span>
                    <i class="fa-solid fa-chevron-right mobile-link-chevron" aria-hidden="true"></i>
                </span>
            </a>
        </div>
    @endif

    @if($isConstitution && !$isDashboard && $canShowAdditionalMenusMob)
        {{-- Navigation Section in Mobile Drawer (Blog, Chatroom, Marketplace, Jobs) --}}
        @php
            $blogEnabledMob = \App\AdditionalMenuSetting::isEnabled('blog_enabled', true);
            $chatroomEnabledMob = \App\AdditionalMenuSetting::isEnabled('chatroom_enabled', true);
            $marketplaceEnabledMob = \App\AdditionalMenuSetting::isEnabled('marketplace_enabled', true);
            $jobsEnabledMob = \App\AdditionalMenuSetting::isEnabled('jobs_enabled', true);

            $isBlogActiveMob = ($activeSection === 'blog') || (strpos($currentPath, 'blog') === 0);
            $isChatroomActiveMob = ($activeSection === 'chatroom') || (strpos($currentPath, 'chatroom') === 0);
            $isMarketplaceActiveMob = ($activeSection === 'marketplace') || (strpos($currentPath, 'marketplace') === 0);
            $isJobsActiveMob = ($activeSection === 'jobs') || (strpos($currentPath, 'jobs') === 0);
        @endphp

        @if($blogEnabledMob || $chatroomEnabledMob || $marketplaceEnabledMob || $jobsEnabledMob)
            <div class="mobile-drawer-section-label">Navigation</div>
        @endif

        @if($blogEnabledMob)
            <div class="mobile-nav-group" id="mobileGroup_blog">
                <a href="/blog" class="mobile-nav-card-link {{ $isBlogActiveMob ? 'active' : '' }}">
                    <i class="fa-solid fa-feather-pointed mobile-menu-icon" style="color: #3b82f6;"></i>
                    <span class="mobile-menu-label-wrap">
                        <span>Blog</span>
                        <i class="fa-solid fa-chevron-right mobile-link-chevron" aria-hidden="true"></i>
                    </span>
                </a>
            </div>
        @endif

        @if($chatroomEnabledMob)
            <div class="mobile-nav-group mobile-nav-dropdown-wrap" id="mobileGroup_chatroom">
                <a href="javascript:void(0)" 
                   class="mobile-nav-card-link mobile-nav-dropdown-toggle {{ $isChatroomActiveMob ? 'active' : '' }}" 
                   onclick="toggleMobileNavFocus('mobileGroup_chatroom', this)">
                    <i class="fa-solid fa-comments mobile-menu-icon" style="color: #3b82f6;"></i>
                    <span class="mobile-menu-label-wrap">
                        <span>Chatroom</span>
                        <i class="fa-solid fa-chevron-down mobile-submenu-arrow"></i>
                    </span>
                </a>

                <div class="mobile-submenu-list" id="mobileChatroomSubmenu" style="display: none;">
                    @if(\App\AdditionalMenuSetting::isEnabled('chatroom_general_enabled', true))
                        <a href="/chatroom/general" class="mobile-submenu-item {{ ($currentPath === 'chatroom/general' || $currentPath === 'chatroom' || strpos($currentPath, 'chatroom/general/') === 0) ? 'active' : '' }}">
                            <i class="fa-solid fa-comments" style="color: #3b82f6; width: 16px;"></i>
                            <span>General</span>
                        </a>
                    @endif
                    @if(\App\AdditionalMenuSetting::isEnabled('chatroom_student_enabled', true))
                        <a href="/chatroom/student" class="mobile-submenu-item {{ ($currentPath === 'chatroom/student' || strpos($currentPath, 'chatroom/student/') === 0) ? 'active' : '' }}">
                            <i class="fa-solid fa-graduation-cap" style="color: #10b981; width: 16px;"></i>
                            <span>Student</span>
                        </a>
                    @endif
                    @if(\App\AdditionalMenuSetting::isEnabled('chatroom_lawyer_enabled', true))
                        <a href="/chatroom/lawyer" class="mobile-submenu-item {{ ($currentPath === 'chatroom/lawyer' || strpos($currentPath, 'chatroom/lawyer/') === 0) ? 'active' : '' }}">
                            <i class="fa-solid fa-scale-balanced" style="color: #0f766e; width: 16px;"></i>
                            <span>Lawyer</span>
                        </a>
                    @endif
                    @if(\App\AdditionalMenuSetting::isEnabled('chatroom_researcher_enabled', true))
                        <a href="/chatroom/researcher" class="mobile-submenu-item {{ ($currentPath === 'chatroom/researcher' || strpos($currentPath, 'chatroom/researcher/') === 0) ? 'active' : '' }}">
                            <i class="fa-solid fa-microscope" style="color: #8b5cf6; width: 16px;"></i>
                            <span>Researcher</span>
                        </a>
                    @endif
                </div>
            </div>
        @endif

        @if($marketplaceEnabledMob)
            <div class="mobile-nav-group" id="mobileGroup_marketplace">
                <a href="/marketplace" class="mobile-nav-card-link {{ $isMarketplaceActiveMob ? 'active' : '' }}">
                    <i class="fa-solid fa-store mobile-menu-icon" style="color: #10b981;"></i>
                    <span class="mobile-menu-label-wrap">
                        <span>Marketplace</span>
                        <i class="fa-solid fa-chevron-right mobile-link-chevron" aria-hidden="true"></i>
                    </span>
                </a>
            </div>
        @endif

        @if($jobsEnabledMob)
            <div class="mobile-nav-group" id="mobileGroup_jobs">
                <a href="/jobs" class="mobile-nav-card-link {{ $isJobsActiveMob ? 'active' : '' }}">
                    <i class="fa-solid fa-briefcase mobile-menu-icon" style="color: #0f766e;"></i>
                    <span class="mobile-menu-label-wrap">
                        <span>Jobs</span>
                        <i class="fa-solid fa-chevron-right mobile-link-chevron" aria-hidden="true"></i>
                    </span>
                </a>
            </div>
        @endif
    @endif
@endforeach
@endif

<style>
    /* ================================================================
       MODERN INTERIOR MOBILE DRAWER REDESIGN (.lf-modern-drawer)
       Matches Image 2 Dark Executive Mobile Drawer Standard
       ================================================================ */
    html body #mobileNav.mobile-nav-panel.lf-modern-drawer {
        position: fixed !important;
        inset: 0 !important;
        width: 100vw !important;
        height: 100vh !important;
        height: 100dvh !important;
        background: radial-gradient(circle at 90% 0%, rgba(16, 185, 129, 0.16) 0%, transparent 42%),
                    radial-gradient(circle at 10% 100%, rgba(245, 158, 11, 0.10) 0%, transparent 45%),
                    linear-gradient(180deg, #0f172a 0%, #131c31 55%, #0b1120 100%) !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        color: #f8fafc !important;
        display: flex !important;
        flex-direction: column !important;
        align-items: stretch !important;
        justify-content: flex-start !important;
        padding: 0 !important;
        gap: 0 !important;
        overflow: hidden !important;
        z-index: 100005 !important;
        text-align: left !important;
        border-left: none !important;
    }

    html body #mobileNav.mobile-nav-panel.lf-modern-drawer .lf-drawer-topbar {
        width: 100% !important;
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        padding: 14px 18px !important;
        background: rgba(15, 23, 42, 0.78) !important;
        border-bottom: 1px solid rgba(148, 163, 184, 0.14) !important;
        flex-shrink: 0 !important;
        box-sizing: border-box !important;
    }

    html body #mobileNav.mobile-nav-panel.lf-modern-drawer .lf-drawer-brand {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: flex-start !important;
        gap: 10px !important;
        padding: 0 !important;
        margin: 0 !important;
        border: none !important;
        background: transparent !important;
        text-decoration: none !important;
        transform: none !important;
        opacity: 1 !important;
        line-height: 1 !important;
    }

    html body #mobileNav.mobile-nav-panel.lf-modern-drawer .lf-drawer-brand img {
        width: 28px !important;
        height: 26px !important;
        object-fit: contain !important;
        display: block !important;
    }

    html body #mobileNav.mobile-nav-panel.lf-modern-drawer .lf-drawer-brand span {
        font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif !important;
        font-size: 18px !important;
        font-weight: 800 !important;
        letter-spacing: -0.02em !important;
        color: #ffffff !important;
        -webkit-text-fill-color: #ffffff !important;
        background: none !important;
    }

    html body #mobileNav.mobile-nav-panel.lf-modern-drawer .mobile-nav-close {
        position: static !important;
        top: auto !important;
        right: auto !important;
        width: 38px !important;
        height: 38px !important;
        border-radius: 9px !important;
        background: rgba(255, 255, 255, 0.08) !important;
        border: 1px solid rgba(255, 255, 255, 0.14) !important;
        color: #e2e8f0 !important;
        font-size: 16px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        cursor: pointer !important;
        opacity: 1 !important;
        padding: 0 !important;
        margin: 0 !important;
        transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease !important;
    }

    html body #mobileNav.mobile-nav-panel.lf-modern-drawer .mobile-nav-close:hover {
        background: rgba(244, 63, 94, 0.18) !important;
        color: #fda4af !important;
        border-color: rgba(244, 63, 94, 0.35) !important;
    }

    html body #mobileNav.mobile-nav-panel.lf-modern-drawer .lf-drawer-body {
        flex: 1 1 auto !important;
        min-height: 0 !important;
        width: 100% !important;
        padding: 14px 18px 16px !important;
        display: flex !important;
        flex-direction: column !important;
        align-items: stretch !important;
        justify-content: flex-start !important;
        gap: 8px !important;
        overflow-y: auto !important;
        -webkit-overflow-scrolling: touch !important;
        box-sizing: border-box !important;
    }

    html body #mobileNav.mobile-nav-panel.lf-modern-drawer .lf-drawer-section-label {
        font-size: 11px !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.1em !important;
        color: #94a3b8 !important;
        padding: 2px 4px 2px !important;
        text-align: left !important;
        margin-top: 2px !important;
    }

    html body #mobileNav.mobile-nav-panel.lf-modern-drawer .lf-drawer-section-label:not(:first-child) {
        margin-top: 8px !important;
    }

    html body #mobileNav.mobile-nav-panel.lf-modern-drawer .mobile-nav-group {
        display: flex !important;
        flex-direction: column !important;
        align-items: stretch !important;
        justify-content: flex-start !important;
        width: 100% !important;
        text-align: left !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    html body #mobileNav.mobile-nav-panel.lf-modern-drawer a.mobile-nav-card-link,
    html body #mobileNav.mobile-nav-panel.lf-modern-drawer a.lf-drawer-explore-link {
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        margin: 0 !important;
        padding: 11px 14px !important;
        border-radius: 12px !important;
        background: rgba(30, 41, 59, 0.72) !important;
        border: 1px solid rgba(148, 163, 184, 0.16) !important;
        color: #f1f5f9 !important;
        display: flex !important;
        flex-direction: row !important;
        align-items: center !important;
        justify-content: flex-start !important;
        gap: 12px !important;
        text-align: left !important;
        box-shadow: none !important;
        box-sizing: border-box !important;
        line-height: 1.3 !important;
        cursor: pointer !important;
        text-decoration: none !important;
        transform: none !important;
        opacity: 1 !important;
        transition: background-color 0.18s ease, border-color 0.18s ease !important;
    }

    html body #mobileNav.mobile-nav-panel.lf-modern-drawer a.mobile-nav-card-link:hover,
    html body #mobileNav.mobile-nav-panel.lf-modern-drawer a.lf-drawer-explore-link:hover {
        background: rgba(30, 41, 59, 0.96) !important;
        border-color: rgba(16, 185, 129, 0.42) !important;
        transform: none !important;
    }

    html body #mobileNav.mobile-nav-panel.lf-modern-drawer a.mobile-nav-card-link.active {
        background: rgba(16, 185, 129, 0.16) !important;
        border-color: rgba(52, 211, 153, 0.42) !important;
    }

    html body #mobileNav.mobile-nav-panel.lf-modern-drawer .mobile-menu-icon,
    html body #mobileNav.mobile-nav-panel.lf-modern-drawer .lf-drawer-explore-icon {
        width: 30px !important;
        height: 30px !important;
        border-radius: 8px !important;
        background: rgba(16, 185, 129, 0.14) !important;
        border: 1px solid rgba(16, 185, 129, 0.28) !important;
        color: #34d399 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-size: 15px !important;
        margin: 0 !important;
        flex-shrink: 0 !important;
        line-height: 1 !important;
    }

    html body #mobileNav.mobile-nav-panel.lf-modern-drawer .lf-drawer-explore-icon i {
        color: #34d399 !important;
    }

    html body #mobileNav.mobile-nav-panel.lf-modern-drawer a.mobile-nav-card-link.active .mobile-menu-icon {
        border-color: rgba(52, 211, 153, 0.48) !important;
        background: rgba(16, 185, 129, 0.22) !important;
        color: #6ee7b7 !important;
    }

    html body #mobileNav.mobile-nav-panel.lf-modern-drawer .mobile-menu-label-wrap,
    html body #mobileNav.mobile-nav-panel.lf-modern-drawer .lf-drawer-explore-label {
        flex: 1 1 auto !important;
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        gap: 8px !important;
        font-size: 14.5px !important;
        font-weight: 600 !important;
        color: #f1f5f9 !important;
        line-height: 1.3 !important;
    }

    html body #mobileNav.mobile-nav-panel.lf-modern-drawer a.mobile-nav-card-link.active .mobile-menu-label-wrap {
        color: #6ee7b7 !important;
        font-weight: 700 !important;
    }

    html body #mobileNav.mobile-nav-panel.lf-modern-drawer .mobile-link-chevron,
    html body #mobileNav.mobile-nav-panel.lf-modern-drawer .mobile-submenu-arrow {
        font-size: 11px !important;
        color: #94a3b8 !important;
        transition: transform 0.22s ease !important;
    }

    html body #mobileNav.mobile-nav-panel.lf-modern-drawer .mobile-submenu-list {
        display: none;
        flex-direction: column !important;
        align-items: stretch !important;
        justify-content: flex-start !important;
        gap: 6px !important;
        width: calc(100% - 14px) !important;
        margin: 6px 0 4px 14px !important;
        padding: 2px 0 2px 12px !important;
        border-left: 2px solid rgba(148, 163, 184, 0.22) !important;
        text-align: left !important;
        animation: fadeInSubmenu 0.2s ease forwards !important;
    }

    html body #mobileNav.mobile-nav-panel.lf-modern-drawer .mobile-submenu-list a.mobile-submenu-item {
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        margin: 0 !important;
        padding: 10px 14px !important;
        border-radius: 8px !important;
        background: rgba(15, 23, 42, 0.72) !important;
        border: 1px solid rgba(148, 163, 184, 0.14) !important;
        color: #cbd5e1 !important;
        font-size: 13.5px !important;
        font-weight: 500 !important;
        display: flex !important;
        align-items: center !important;
        justify-content: flex-start !important;
        text-align: left !important;
        gap: 10px !important;
        box-shadow: none !important;
        transform: none !important;
        opacity: 1 !important;
        text-decoration: none !important;
        box-sizing: border-box !important;
    }

    html body #mobileNav.mobile-nav-panel.lf-modern-drawer .mobile-submenu-list a.mobile-submenu-item:hover {
        background: rgba(30, 41, 59, 0.92) !important;
        border-color: rgba(16, 185, 129, 0.35) !important;
        color: #f8fafc !important;
        transform: none !important;
    }

    html body #mobileNav.mobile-nav-panel.lf-modern-drawer .mobile-submenu-list a.mobile-submenu-item.active {
        background: rgba(16, 185, 129, 0.16) !important;
        border-color: rgba(52, 211, 153, 0.42) !important;
        color: #6ee7b7 !important;
        font-weight: 700 !important;
    }

    html body #mobileNav.mobile-nav-panel.lf-modern-drawer .lf-drawer-footer {
        width: 100% !important;
        padding: 14px 18px 20px !important;
        border-top: 1px solid rgba(148, 163, 184, 0.14) !important;
        background: rgba(11, 17, 32, 0.72) !important;
        display: flex !important;
        flex-direction: column !important;
        gap: 10px !important;
        flex-shrink: 0 !important;
        box-sizing: border-box !important;
    }

    html body #mobileNav.mobile-nav-panel.lf-modern-drawer .lf-drawer-cta-primary {
        width: 100% !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 8px !important;
        padding: 12px 16px !important;
        border-radius: 10px !important;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
        border: 1px solid rgba(52, 211, 153, 0.45) !important;
        color: #ffffff !important;
        font-size: 14.5px !important;
        font-weight: 700 !important;
        text-decoration: none !important;
        box-shadow: 0 8px 20px rgba(16, 185, 129, 0.32) !important;
        transform: none !important;
        opacity: 1 !important;
        box-sizing: border-box !important;
    }

    html body #mobileNav.mobile-nav-panel.lf-modern-drawer .lf-drawer-cta-primary:hover {
        background: #059669 !important;
        border-color: #047857 !important;
    }

    html body #mobileNav.mobile-nav-panel.lf-modern-drawer .lf-drawer-cta-signin {
        width: auto !important;
        min-width: 170px !important;
        max-width: 220px !important;
        margin: 0 auto !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 8px !important;
        padding: 11px 28px !important;
        border-radius: 10px !important;
        background: #0f766e !important;
        border: 1px solid #0d645d !important;
        color: #ffffff !important;
        font-size: 14px !important;
        font-weight: 700 !important;
        text-decoration: none !important;
        box-shadow: 0 4px 12px rgba(15, 118, 110, 0.24) !important;
        transform: none !important;
        opacity: 1 !important;
        box-sizing: border-box !important;
    }

    html body #mobileNav.mobile-nav-panel.lf-modern-drawer .lf-drawer-cta-signin:hover {
        background: #0d645d !important;
        border-color: #0b534d !important;
    }

    html body #mobileNav.mobile-nav-panel.lf-modern-drawer .lf-drawer-cta-danger {
        width: 100% !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 8px !important;
        padding: 12px 16px !important;
        border-radius: 10px !important;
        background: rgba(239, 68, 68, 0.14) !important;
        border: 1px solid rgba(239, 68, 68, 0.32) !important;
        color: #fca5a5 !important;
        font-size: 14px !important;
        font-weight: 700 !important;
        text-decoration: none !important;
        transform: none !important;
        opacity: 1 !important;
        box-sizing: border-box !important;
    }

    /* Compatibility styles for existing drawers (homepage / quick search) */
    .mobile-nav-panel {
        transition: padding 0.25s ease !important;
    }

    .mobile-nav-panel .mobile-nav-group {
        display: flex !important;
        flex-direction: column !important;
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    .mobile-nav-panel a.mobile-nav-card-link {
        text-decoration: none !important;
        box-sizing: border-box !important;
    }

    .mobile-nav-panel .mobile-submenu-list {
        display: none;
        flex-direction: column;
        gap: 6px;
        width: 100%;
        animation: fadeInSubmenu 0.22s ease forwards;
    }

    .mobile-submenu-arrow {
        display: inline-block !important;
        transition: transform 0.25s cubic-bezier(0.4, 0, 0.2, 1) !important;
        font-size: 11px !important;
    }

    @keyframes fadeInSubmenu {
        from {
            opacity: 0;
            transform: translateY(-6px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<script>
    (function() {
        function getMobilePanel(el) {
            if (el) {
                var panel = el.closest('.mobile-nav-panel');
                if (panel) return panel;
            }
            return document.getElementById('mobileNav') || document.querySelector('.mobile-nav-panel');
        }

        var isGuestAccessDrawer = {{ (!auth()->check() && request()->cookie('guest_access')) ? 'true' : 'false' }};
        var loginUrlDrawer = @json(route('login'));

        function enhanceInteriorMobileDrawer() {
            var panel = document.getElementById('mobileNav');
            if (!panel || panel.classList.contains('lf-modern-drawer') || panel.querySelector('.mobile-drawer-body')) {
                return;
            }

            panel.classList.add('lf-modern-drawer');

            var closeBtn = panel.querySelector('.mobile-nav-close');
            var topbar = document.createElement('div');
            topbar.className = 'lf-drawer-topbar';

            var brandLink = document.createElement('a');
            brandLink.href = '/';
            brandLink.className = 'lf-drawer-brand';
            var headerMark = document.querySelector('nav#mainNav .lf-brand-mark, header .lf-brand-mark');
            if (headerMark) {
                var clonedMark = headerMark.cloneNode(true);
                clonedMark.style.width = '';
                clonedMark.style.height = '';
                brandLink.appendChild(clonedMark);
            } else {
                var fallbackImg = document.createElement('img');
                fallbackImg.src = '/images/gavel-logo.png';
                fallbackImg.alt = 'Legals Forum';
                brandLink.appendChild(fallbackImg);
            }
            var brandSpan = document.createElement('span');
            brandSpan.textContent = 'Legals Forum';
            brandLink.appendChild(brandSpan);
            topbar.appendChild(brandLink);
            if (closeBtn) {
                topbar.appendChild(closeBtn);
            }

            var body = document.createElement('div');
            body.className = 'lf-drawer-body';

            var footer = document.createElement('div');
            footer.className = 'lf-drawer-footer';

            var navNodes = [];
            var hasSectionLabels = false;
            var hasPricingGroup = !!panel.querySelector('#mobileGroup_pricing');
            var exploreLinks = [];
            var footerLinks = [];

            Array.from(panel.children).forEach(function(child) {
                if (child === topbar || child.tagName === 'STYLE' || child.tagName === 'SCRIPT') return;
                if (child.classList.contains('mobile-drawer-section-label')) {
                    child.classList.add('lf-drawer-section-label');
                    hasSectionLabels = true;
                    navNodes.push(child);
                } else if (child.classList.contains('mobile-nav-group')) {
                    navNodes.push(child);
                } else if (child.tagName === 'A') {
                    var txt = (child.textContent || '').trim().toLowerCase();
                    if (txt.indexOf('sign up') !== -1 || txt.indexOf('sign in') !== -1 || txt.indexOf('dashboard') !== -1 || txt.indexOf('sign out') !== -1 || txt.indexOf('admin') !== -1) {
                        footerLinks.push(child);
                    } else if (txt.indexOf('guest user') !== -1 || (hasPricingGroup && txt === 'pricing')) {
                        child.remove();
                    } else {
                        exploreLinks.push(child);
                    }
                } else if (child.tagName === 'DIV' && child.children.length === 0 && !child.textContent.trim()) {
                    child.remove();
                }
            });

            if (navNodes.length > 0) {
                if (!hasSectionLabels) {
                    var navLabel = document.createElement('div');
                    navLabel.className = 'lf-drawer-section-label';
                    navLabel.textContent = 'Navigation';
                    body.appendChild(navLabel);
                }
                navNodes.forEach(function(node) { body.appendChild(node); });
            }

            if (exploreLinks.length > 0) {
                var hasResources = exploreLinks.some(function(lnk) {
                    return (lnk.textContent || '').trim().toLowerCase().indexOf('legal resources') !== -1;
                });
                if (!hasResources) {
                    var resLink = document.createElement('a');
                    resLink.href = '/#section-resources';
                    resLink.textContent = 'Legal Resources';
                    exploreLinks.unshift(resLink);
                }

                var expLabel = document.createElement('div');
                expLabel.className = 'lf-drawer-section-label';
                expLabel.textContent = 'Explore';
                body.appendChild(expLabel);
                exploreLinks.forEach(function(lnk) {
                    var labelText = (lnk.textContent || '').trim();
                    var lower = labelText.toLowerCase();
                    var iconCls = 'fa-compass';
                    if (lower.indexOf('pricing') !== -1) {
                        iconCls = 'fa-tags';
                    } else if (lower.indexOf('why') !== -1) {
                        iconCls = 'fa-award';
                    }
                    lnk.classList.add('lf-drawer-explore-link');
                    lnk.removeAttribute('style');
                    lnk.innerHTML =
                        '<span class="lf-drawer-explore-icon"><i class="fa-solid ' + iconCls + '"></i></span>' +
                        '<span class="lf-drawer-explore-label"><span>' + labelText + '</span><i class="fa-solid fa-chevron-right mobile-link-chevron" aria-hidden="true"></i></span>';
                    body.appendChild(lnk);
                });
            }

            var hasSignInFooter = false;
            footerLinks.forEach(function(lnk) {
                var lower = (lnk.textContent || '').trim().toLowerCase();
                lnk.removeAttribute('style');
                if (lower.indexOf('sign out') !== -1) {
                    lnk.classList.add('lf-drawer-cta-danger');
                } else if (lower.indexOf('sign in') !== -1) {
                    hasSignInFooter = true;
                    lnk.classList.add('lf-drawer-cta-signin');
                } else {
                    lnk.classList.add('lf-drawer-cta-primary');
                }
                footer.appendChild(lnk);
            });

            if (isGuestAccessDrawer && !hasSignInFooter) {
                var signInLink = document.createElement('a');
                signInLink.href = loginUrlDrawer;
                signInLink.className = 'lf-drawer-cta-signin';
                signInLink.textContent = 'Sign In';
                signInLink.addEventListener('click', function(e) {
                    if (typeof window.openLoginModal === 'function') {
                        e.preventDefault();
                        panel.classList.remove('open');
                        window.openLoginModal();
                    }
                });
                footer.appendChild(signInLink);
            }

            panel.insertBefore(topbar, panel.firstChild);
            panel.insertBefore(body, topbar.nextSibling);
            if (footer.children.length > 0) {
                panel.appendChild(footer);
            }
        }

        window.resetMobileNavFocus = function(panel) {
            var panels = panel ? [panel] : document.querySelectorAll('.mobile-nav-panel');
            panels.forEach(function(p) {
                p.classList.remove('mobile-focus-mode');

                Array.from(p.children).forEach(function(child) {
                    if (child.hasAttribute('data-focus-hidden')) {
                        child.removeAttribute('data-focus-hidden');
                        if (child.classList.contains('mobile-nav-group')) {
                            child.style.display = 'flex';
                        } else {
                            child.style.display = '';
                        }
                    }
                });

                var submenus = p.querySelectorAll('.mobile-submenu-list');
                submenus.forEach(function(sub) {
                    sub.style.display = 'none';
                    sub.classList.remove('open');
                });

                var arrows = p.querySelectorAll('.mobile-submenu-arrow');
                arrows.forEach(function(arr) {
                    arr.style.transform = 'rotate(0deg)';
                });

                var toggles = p.querySelectorAll('.mobile-nav-dropdown-toggle');
                toggles.forEach(function(tog) {
                    tog.classList.remove('submenu-open');
                });

                var focusedGroups = p.querySelectorAll('.focused-active');
                focusedGroups.forEach(function(grp) {
                    grp.classList.remove('focused-active');
                });
            });
        };

        window.toggleMobileNavFocus = function(groupId, triggerEl) {
            var groupEl = document.getElementById(groupId);
            if (!groupEl) return;
            var panel = getMobilePanel(groupEl);
            if (!panel) return;

            var submenu = groupEl.querySelector('.mobile-submenu-list');
            var isOpen = submenu && (submenu.style.display === 'flex' || submenu.classList.contains('open'));

            window.resetMobileNavFocus(panel);

            if (!isOpen && submenu) {
                groupEl.classList.add('focused-active');
                submenu.style.display = 'flex';
                submenu.classList.add('open');

                var arrow = triggerEl ? triggerEl.querySelector('.mobile-submenu-arrow') : groupEl.querySelector('.mobile-submenu-arrow');
                if (arrow) {
                    arrow.style.transform = 'rotate(180deg)';
                }
                if (triggerEl) {
                    triggerEl.classList.add('submenu-open');
                }
            }
        };

        // Backward compatibility
        window.toggleMobileSubmenu = function(submenuId, triggerEl) {
            var submenu = document.getElementById(submenuId);
            if (!submenu) return;
            var group = submenu.closest('.mobile-nav-group');
            if (group && group.id) {
                window.toggleMobileNavFocus(group.id, triggerEl);
            } else {
                var isOpen = submenu.style.display === 'flex' || submenu.classList.contains('open');
                submenu.style.display = isOpen ? 'none' : 'flex';
                var arrow = triggerEl ? triggerEl.querySelector('.mobile-submenu-arrow') : null;
                if (arrow) arrow.style.transform = isOpen ? 'rotate(0deg)' : 'rotate(180deg)';
            }
        };

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', enhanceInteriorMobileDrawer);
        } else {
            enhanceInteriorMobileDrawer();
        }

        // Close / open button click handler
        document.addEventListener('click', function(e) {
            var closeBtn = e.target.closest('.mobile-nav-close');
            if (closeBtn) {
                var p = closeBtn.closest('.mobile-nav-panel') || document.getElementById('mobileNav');
                if (p) {
                    p.classList.remove('open');
                    window.resetMobileNavFocus(p);
                }
            }
            var openToggle = e.target.closest('.nav-mobile-toggle') || e.target.closest('.mobile-menu-toggle');
            if (openToggle) {
                enhanceInteriorMobileDrawer();
                var p = document.getElementById('mobileNav');
                if (p) {
                    window.resetMobileNavFocus(p);
                }
            }
        }, true);
    })();
</script>

