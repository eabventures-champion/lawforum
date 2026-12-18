{{-- 1-Minute Interactive Demo Package Intro Modal (Guests Only) --}}
@once
@guest
@php
    $diExcludedRoute = request()->is(
        'login',
        'login/*',
        'register',
        'register/*',
        'get-started',
        'password/*',
        'email/*',
        'admin',
        'admin/*',
        'maintenance',
        'account/upgrade-role'
    );
    $diEventMode = function_exists('is_researcher_event_mode') && is_researcher_event_mode();

    $diDemoDays = (int) \App\DemoSetting::get('demo_duration_days', 60);
    $diExtDays = (int) \App\DemoSetting::get('demo_extension_days', 15);
    $diStudentEnabled = \App\RegistrationSetting::get('student_registration_enabled', '1') === '1';
    $diResearcherEnabled = \App\RegistrationSetting::get('researcher_registration_enabled', '1') === '1';
    $diLawyerEnabled = \App\RegistrationSetting::get('lawyer_registration_enabled', '1') === '1';

    $diRoleMeta = [
        'student' => [
            'label' => 'Student',
            'icon' => 'fa-solid fa-graduation-cap',
            'accent' => '#2563eb',
            'tint' => '#eff6ff',
            'enabled' => $diStudentEnabled,
            'desc' => 'LLB coursework, case citations, study notes & exam audio.',
            'url' => '/register?role=student',
        ],
        'researcher' => [
            'label' => 'Researcher',
            'icon' => 'fa-solid fa-microscope',
            'accent' => '#7c3aed',
            'tint' => '#f5f3ff',
            'enabled' => $diResearcherEnabled,
            'desc' => 'Pre-1992 archives, foreign constitutions & PDF library.',
            'url' => '/register?role=researcher',
        ],
        'lawyer' => [
            'label' => 'Lawyer',
            'icon' => 'fa-solid fa-gavel',
            'accent' => '#0f766e',
            'tint' => '#f0fdfa',
            'enabled' => $diLawyerEnabled,
            'desc' => 'Consolidated statutes, court judgments & team workspace.',
            'url' => '/register?role=lawyer',
        ],
    ];

    $diDefaultRole = null;
    foreach (['student', 'researcher', 'lawyer'] as $diRoleKey) {
        if ($diRoleMeta[$diRoleKey]['enabled']) {
            $diDefaultRole = $diRoleKey;
            break;
        }
    }
@endphp

@if(!$diExcludedRoute && !$diEventMode)
<style id="lf-demo-intro-modal-styles">
    .lf-di-overlay {
        position: fixed;
        inset: 0;
        z-index: 2147483645;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
        background: rgba(15, 23, 42, 0.72);
        backdrop-filter: blur(5px);
        -webkit-backdrop-filter: blur(5px);
    }

    .lf-di-overlay.is-open {
        display: flex;
    }

    .lf-di-dialog {
        width: 100%;
        max-width: 760px;
        max-height: 92vh;
        overflow-y: auto;
        background: #ffffff;
        color: #0f172a;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 28px 70px rgba(15, 23, 42, 0.35);
        animation: lfDiPopIn 0.24s cubic-bezier(0.16, 1, 0.3, 1);
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    }

    @keyframes lfDiPopIn {
        from {
            opacity: 0;
            transform: translateY(14px) scale(0.97);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .lf-di-hero {
        position: relative;
        background: linear-gradient(135deg, #111827 0%, #0f2926 100%);
        color: #ffffff;
        padding: 24px 28px 22px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }

    .lf-di-close {
        position: absolute;
        top: 16px;
        right: 16px;
        width: 34px;
        height: 34px;
        padding: 0;
        border-radius: 10px;
        border: 1px solid rgba(255, 255, 255, 0.16);
        background: rgba(255, 255, 255, 0.08);
        color: #e2e8f0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        cursor: pointer;
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .lf-di-close:hover {
        background: rgba(255, 255, 255, 0.18);
        color: #ffffff;
    }

    .lf-di-close:focus-visible {
        outline: 2px solid #34d399;
        outline-offset: 2px;
    }

    .lf-di-badges {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 10px;
        padding-right: 40px;
    }

    .lf-di-badge-demo {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 11px;
        border-radius: 999px;
        background: rgba(16, 185, 129, 0.18);
        border: 1px solid rgba(52, 211, 153, 0.4);
        color: #6ee7b7;
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 0.03em;
        text-transform: uppercase;
    }

    .lf-di-badge-ext {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.18);
        color: #cbd5e1;
        font-size: 11.5px;
        font-weight: 600;
    }

    .lf-di-hero-title {
        margin: 0 0 6px;
        padding-right: 40px;
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: 22px;
        font-weight: 800;
        line-height: 1.25;
        color: #ffffff;
    }

    .lf-di-hero-sub {
        margin: 0;
        font-size: 13.5px;
        line-height: 1.55;
        color: #cbd5e1;
        max-width: 620px;
    }

    .lf-di-body {
        padding: 20px 26px 22px;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    /* Section 1: Subscriber Features Showcase */
    .lf-di-features-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 16px;
    }

    .lf-di-features-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 12px;
    }

    .lf-di-section-label {
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #0f766e;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .lf-di-fnav-wrap {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .lf-di-step-badge {
        font-size: 12px;
        font-weight: 700;
        color: #475569;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 999px;
        padding: 3px 10px;
    }

    .lf-di-nav-btn {
        width: 28px;
        height: 28px;
        padding: 0;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        cursor: pointer;
        transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }

    .lf-di-nav-btn:hover {
        background: #0f766e;
        border-color: #0f766e;
        color: #ffffff;
    }

    .lf-di-ftabs {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
        margin-bottom: 12px;
    }

    .lf-di-ftab {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 11px;
        border-radius: 999px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        font-family: inherit;
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .lf-di-ftab:hover {
        border-color: #94a3b8;
        color: #0f172a;
    }

    .lf-di-ftab.is-active {
        background: var(--di-tab-accent, #0f766e);
        border-color: var(--di-tab-accent, #0f766e);
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.12);
    }

    .lf-di-fpanel {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 13px;
        padding: 16px;
        display: grid;
        grid-template-columns: 46px minmax(0, 1fr);
        column-gap: 14px;
        row-gap: 6px;
        align-items: start;
    }

    .lf-di-fpanel-icon {
        grid-column: 1;
        grid-row: 1 / span 3;
        width: 46px;
        height: 46px;
        border-radius: 12px;
        background: #10b981;
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }

    .lf-di-fpanel-title {
        grid-column: 2;
        font-size: 11.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #0f766e;
    }

    .lf-di-fpanel-headline {
        grid-column: 2;
        margin: 0;
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.3;
    }

    .lf-di-fpanel-desc {
        grid-column: 2;
        margin: 2px 0 8px;
        font-size: 13px;
        line-height: 1.5;
        color: #475569;
    }

    .lf-di-fpanel-benefits {
        grid-column: 2;
        list-style: none;
        margin: 0;
        padding: 0;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .lf-di-fpanel-benefits li {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        font-size: 12.5px;
        line-height: 1.45;
        color: #1e293b;
        font-weight: 500;
    }

    .lf-di-fpanel-benefits li i {
        color: #10b981;
        font-size: 13px;
        margin-top: 2px;
        flex-shrink: 0;
    }

    /* Section 2: Role Selection & Dashboard Journey */
    .lf-di-role-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 12px;
    }

    .lf-di-role-heading {
        margin: 0;
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: 16.5px;
        font-weight: 800;
        color: #0f172a;
    }

    .lf-di-journey {
        display: inline-flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
        font-size: 11.5px;
        font-weight: 600;
        color: #475569;
    }

    .lf-di-journey span {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 8px;
        border-radius: 6px;
        background: #f1f5f9;
        color: #334155;
    }

    .lf-di-roles-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
        margin-bottom: 16px;
    }

    .lf-di-role-card {
        position: relative;
        text-align: left;
        padding: 14px 13px;
        border-radius: 13px;
        border: 1.5px solid #e2e8f0;
        background: #ffffff;
        color: #0f172a;
        font-family: inherit;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        gap: 6px;
        transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease, transform 0.15s ease;
    }

    .lf-di-role-card:hover:not(.is-disabled) {
        border-color: var(--di-role-accent, #0f766e);
        transform: translateY(-1px);
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
    }

    .lf-di-role-card.is-selected {
        border-color: var(--di-role-accent, #0f766e);
        background: var(--di-role-tint, #f0fdfa);
        box-shadow: 0 0 0 2px rgba(15, 118, 110, 0.14);
    }

    .lf-di-role-card.is-disabled {
        opacity: 0.62;
        cursor: not-allowed;
        background: #f8fafc;
    }

    .lf-di-role-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .lf-di-role-icon {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        background: var(--di-role-tint, #f0fdfa);
        color: var(--di-role-accent, #0f766e);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
    }

    .lf-di-role-check {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        border: 1.5px solid #cbd5e1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        color: transparent;
        background: #ffffff;
        transition: all 0.15s ease;
    }

    .lf-di-role-card.is-selected .lf-di-role-check {
        border-color: var(--di-role-accent, #0f766e);
        background: var(--di-role-accent, #0f766e);
        color: #ffffff;
    }

    .lf-di-role-soon {
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        padding: 2px 7px;
        border-radius: 999px;
        background: #fef3c7;
        color: #92400e;
    }

    .lf-di-role-title {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
    }

    .lf-di-role-desc {
        font-size: 12px;
        line-height: 1.45;
        color: #475569;
    }

    .lf-di-cta-row {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .lf-di-cta {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        width: 100%;
        padding: 13px 20px;
        border-radius: 12px;
        background: #0f766e;
        color: #ffffff !important;
        font-size: 14.5px;
        font-weight: 700;
        text-decoration: none !important;
        box-shadow: 0 8px 22px rgba(15, 118, 110, 0.28);
        transition: background-color 0.15s ease, transform 0.15s ease;
    }

    .lf-di-cta:hover {
        background: #0d645d;
        transform: translateY(-1px);
    }

    .lf-di-cta.is-disabled {
        background: #94a3b8;
        box-shadow: none;
        pointer-events: none;
    }

    .lf-di-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        padding-top: 8px;
        border-top: 1px solid #e2e8f0;
        font-size: 13px;
        color: #475569;
    }

    .lf-di-link-btn {
        background: none;
        border: none;
        padding: 0;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        color: #0f766e;
        cursor: pointer;
        text-decoration: underline;
        text-underline-offset: 2px;
    }

    .lf-di-link-btn:hover {
        color: #0d645d;
    }

    .lf-di-guest-btn {
        background: none;
        border: none;
        padding: 0;
        font-family: inherit;
        font-size: 12.5px;
        font-weight: 600;
        color: #64748b;
        cursor: pointer;
    }

    .lf-di-guest-btn:hover {
        color: #0f172a;
    }

    @media (max-width: 640px) {
        .lf-di-overlay {
            padding: 10px;
        }

        .lf-di-hero {
            padding: 20px 18px 18px;
        }

        .lf-di-hero-title {
            font-size: 18.5px;
        }

        .lf-di-body {
            padding: 16px 16px 18px;
            gap: 16px;
        }

        .lf-di-features-box {
            padding: 13px;
        }

        .lf-di-fpanel {
            grid-template-columns: 38px minmax(0, 1fr);
            column-gap: 10px;
            padding: 13px;
        }

        .lf-di-fpanel-icon {
            width: 38px;
            height: 38px;
            font-size: 15px;
            grid-row: 1 / span 2;
        }

        .lf-di-fpanel-desc,
        .lf-di-fpanel-benefits {
            grid-column: 1 / -1;
        }

        .lf-di-roles-grid {
            grid-template-columns: 1fr;
        }

        .lf-di-footer {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>

<div id="lfDemoIntroModal" class="lf-di-overlay" role="dialog" aria-modal="true" aria-labelledby="lfDemoIntroTitle" aria-hidden="true">
    <div class="lf-di-dialog">
        <div class="lf-di-hero">
            <button type="button" class="lf-di-close" id="lfDemoIntroCloseBtn" onclick="closeDemoIntroModal(true)" aria-label="Close Demo Package introduction">
                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
            </button>

            <div class="lf-di-badges">
                <span class="lf-di-badge-demo">
                    <i class="fa-solid fa-rocket" aria-hidden="true"></i>
                    Free {{ $diDemoDays }}-Day Demo Package
                </span>
                @if($diExtDays > 0)
                <span class="lf-di-badge-ext">
                    + {{ $diExtDays }}-Day Extension Included
                </span>
                @endif
            </div>

            <h2 class="lf-di-hero-title" id="lfDemoIntroTitle">Unlock Your Full Legal Research Dashboard</h2>
            <p class="lf-di-hero-sub">
                Sign up as a Student, Researcher, or Lawyer to activate your {{ $diDemoDays }}-day free demo and unlock your personal workspace across Ghana's laws, case judgments, and tools.
            </p>
        </div>

        <div class="lf-di-body">
            <!-- Section 1: Subscriber Features (Bookmarks through Audio) -->
            <div class="lf-di-features-box" id="lfDiFeaturesBox">
                <div class="lf-di-features-top">
                    <span class="lf-di-section-label">
                        <i class="fa-solid fa-sparkles" aria-hidden="true"></i>
                        What's Included — Subscriber Features
                    </span>
                    <div class="lf-di-fnav-wrap">
                        <span class="lf-di-step-badge" id="lfDiFeatureStep">1 of 6</span>
                        <button type="button" class="lf-di-nav-btn" id="lfDiPrevFeatureBtn" aria-label="Previous subscriber feature" title="Previous feature">
                            <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
                        </button>
                        <button type="button" class="lf-di-nav-btn" id="lfDiNextFeatureBtn" aria-label="Next subscriber feature" title="Next feature">
                            <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>

                <div class="lf-di-ftabs" role="tablist" aria-label="Subscriber features from Bookmarks to Audio">
                    <button type="button" class="lf-di-ftab is-active" data-di-feature="bookmarks" style="--di-tab-accent: #10b981;" role="tab" aria-selected="true">
                        <i class="fa-solid fa-bookmark" aria-hidden="true"></i> Bookmarks
                    </button>
                    <button type="button" class="lf-di-ftab" data-di-feature="notes" style="--di-tab-accent: #2563eb;" role="tab" aria-selected="false">
                        <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i> Notes
                    </button>
                    <button type="button" class="lf-di-ftab" data-di-feature="library" style="--di-tab-accent: #7c3aed;" role="tab" aria-selected="false">
                        <i class="fa-solid fa-book-open" aria-hidden="true"></i> Library
                    </button>
                    <button type="button" class="lf-di-ftab" data-di-feature="workspace" style="--di-tab-accent: #0f766e;" role="tab" aria-selected="false">
                        <i class="fa-solid fa-table-columns" aria-hidden="true"></i> Workspace
                    </button>
                    <button type="button" class="lf-di-ftab" data-di-feature="chatroom" style="--di-tab-accent: #d97706;" role="tab" aria-selected="false">
                        <i class="fa-solid fa-comments" aria-hidden="true"></i> Chatroom
                    </button>
                    <button type="button" class="lf-di-ftab" data-di-feature="audio" style="--di-tab-accent: #0284c7;" role="tab" aria-selected="false">
                        <i class="fa-solid fa-volume-high" aria-hidden="true"></i> Audio
                    </button>
                </div>

                <div class="lf-di-fpanel" role="tabpanel">
                    <div class="lf-di-fpanel-icon" id="lfDiFeatureIcon">
                        <i class="fa-solid fa-bookmark" aria-hidden="true"></i>
                    </div>
                    <div class="lf-di-fpanel-title" id="lfDiFeatureTitle">Bookmarks</div>
                    <h3 class="lf-di-fpanel-headline" id="lfDiFeatureHeadline">Save Key Statutes, Articles &amp; Case Laws Instantly</h3>
                    <p class="lf-di-fpanel-desc" id="lfDiFeatureDesc">Keep every critical section of the 1992 Constitution, Acts of Parliament, and court judgments one click away while researching.</p>
                    <ul class="lf-di-fpanel-benefits" id="lfDiFeatureBenefits">
                        <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i><span>One-click bookmarking across Constitutions, Legislation &amp; Case Laws</span></li>
                        <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i><span>Jump straight back to exact sections and legal citations anytime</span></li>
                        <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i><span>Synced personal reference list accessible across desktop &amp; mobile</span></li>
                    </ul>
                </div>
            </div>

            <!-- Section 2: Role-Specific Demo Onboarding -->
            <div>
                <div class="lf-di-role-header">
                    <h3 class="lf-di-role-heading">Choose Your Role to Start Your Demo</h3>
                    <div class="lf-di-journey">
                        <span>1. Choose Role</span>
                        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                        <span>2. Activate {{ $diDemoDays }}-Day Demo</span>
                        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                        <span>3. Access Dashboard</span>
                    </div>
                </div>

                <div class="lf-di-roles-grid">
                    @foreach($diRoleMeta as $roleKey => $roleInfo)
                        @php
                            $isSelected = $diDefaultRole === $roleKey;
                            $isDisabled = !$roleInfo['enabled'];
                        @endphp
                        <button
                            type="button"
                            class="lf-di-role-card{{ $isSelected ? ' is-selected' : '' }}{{ $isDisabled ? ' is-disabled' : '' }}"
                            data-di-role="{{ $roleKey }}"
                            data-di-role-label="{{ $roleInfo['label'] }}"
                            data-di-role-url="{{ $roleInfo['url'] }}"
                            style="--di-role-accent: {{ $roleInfo['accent'] }}; --di-role-tint: {{ $roleInfo['tint'] }};"
                            aria-pressed="{{ $isSelected ? 'true' : 'false' }}"
                            @if($isDisabled) disabled title="{{ $roleInfo['label'] }} registration is coming soon" @endif
                        >
                            <div class="lf-di-role-top">
                                <span class="lf-di-role-icon">
                                    <i class="{{ $roleInfo['icon'] }}" aria-hidden="true"></i>
                                </span>
                                @if($isDisabled)
                                    <span class="lf-di-role-soon">Coming Soon</span>
                                @else
                                    <span class="lf-di-role-check" aria-hidden="true">
                                        <i class="fa-solid fa-check"></i>
                                    </span>
                                @endif
                            </div>
                            <span class="lf-di-role-title">{{ $roleInfo['label'] }}</span>
                            <span class="lf-di-role-desc">{{ $roleInfo['desc'] }}</span>
                        </button>
                    @endforeach
                </div>

                <div class="lf-di-cta-row">
                    @if($diDefaultRole)
                        <a
                            href="{{ $diRoleMeta[$diDefaultRole]['url'] }}"
                            id="lfDiPrimaryCta"
                            class="lf-di-cta"
                        >
                            <span id="lfDiPrimaryCtaText">Continue as {{ $diRoleMeta[$diDefaultRole]['label'] }} — Start {{ $diDemoDays }}-Day Demo</span>
                            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    @else
                        <a href="/get-started" id="lfDiPrimaryCta" class="lf-di-cta is-disabled" aria-disabled="true">
                            <span id="lfDiPrimaryCtaText">Registration Opening Soon</span>
                        </a>
                    @endif
                </div>
            </div>

            <div class="lf-di-footer">
                <div>
                    Already have an account?
                    <button type="button" class="lf-di-link-btn" id="lfDiSignInBtn">Sign In to Dashboard</button>
                </div>
                <button type="button" class="lf-di-guest-btn" onclick="closeDemoIntroModal(true)">
                    Continue browsing as guest
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        if (window.self !== window.top) {
            return;
        }

        var VISIT_KEY = 'lf_demo_intro_visit_started_at';
        var DISMISS_KEY = 'lf_demo_intro_dismissed_v1';
        var DELAY_MS = 60000;
        var DEMO_DAYS = {{ $diDemoDays }};

        var order = ['bookmarks', 'notes', 'library', 'workspace', 'chatroom', 'audio'];
        var features = {
            bookmarks: {
                title: 'Bookmarks',
                icon: 'fa-solid fa-bookmark',
                accent: '#10b981',
                headline: 'Save Key Statutes, Articles & Case Laws Instantly',
                desc: 'Keep every critical section of the 1992 Constitution, Acts of Parliament, and court judgments one click away while researching.',
                benefits: [
                    'One-click bookmarking across Constitutions, Legislation & Case Laws',
                    'Jump straight back to exact sections and legal citations anytime',
                    'Synced personal reference list accessible across desktop & mobile'
                ]
            },
            notes: {
                title: 'Notes',
                icon: 'fa-solid fa-pen-to-square',
                accent: '#2563eb',
                headline: 'Write Personal Legal Notes & Case Annotations',
                desc: 'Draft legal opinions, case briefs, and research takeaways directly alongside the laws you read, then export them in seconds.',
                benefits: [
                    'Attach structured notes directly to specific statutes and judgments',
                    'Export individual or all notes to PDF and Microsoft Word',
                    'Collaborate with team members through shared note comments'
                ]
            },
            library: {
                title: 'Library',
                icon: 'fa-solid fa-book-open',
                accent: '#7c3aed',
                headline: 'Unlock the Curated Legal PDF Library',
                desc: 'Browse an expanding collection of legal reference texts, practice guides, and curated PDF publications right inside your account.',
                benefits: [
                    'Read curated legal PDFs directly in the built-in viewer',
                    'Filter publications by legal category for faster discovery',
                    'Download approved reference materials for offline reading'
                ]
            },
            workspace: {
                title: 'Workspace',
                icon: 'fa-solid fa-table-columns',
                accent: '#0f766e',
                headline: 'Your Unified Cloud Legal Research Workspace',
                desc: 'Bring bookmarks, notes, search history, split-view comparison, and hands-free audio reading together in one dashboard.',
                benefits: [
                    'Compare legal provisions side-by-side with Split View & Expanded View',
                    'Pin and revisit past queries with Search History tracking',
                    'Manage multi-user team seats and shared research in one place'
                ]
            },
            chatroom: {
                title: 'Chatroom',
                icon: 'fa-solid fa-comments',
                accent: '#d97706',
                headline: 'Join Live Legal Discussions & Peer Chatrooms',
                desc: 'Connect with Ghanaian lawyers, researchers, and law students in dedicated legal chatrooms to debate cases, share insights, and ask questions in real time.',
                benefits: [
                    'Participate in topic-focused legal discussions with peers and practitioners',
                    'Access exclusive premium chatrooms and specialist legal groups',
                    'Exchange case citations, study tips, and practical guidance live'
                ]
            },
            audio: {
                title: 'Audio',
                icon: 'fa-solid fa-volume-high',
                accent: '#0284c7',
                headline: 'Listen Hands-Free with the Built-In Audio Reader',
                desc: 'Turn Constitutions, Acts of Parliament, and case judgments into spoken audio so you can study, review, and research effortlessly on the go.',
                benefits: [
                    'Hands-free audio playback across Ghanaian Constitutions, statutes & case laws',
                    'Control playback anytime with play, pause, stop, and the floating audio dock',
                    'Listen while commuting, revising for exams, or drafting legal notes'
                ]
            }
        };

        var modal = document.getElementById('lfDemoIntroModal');
        var closeBtn = document.getElementById('lfDemoIntroCloseBtn');
        var featuresBox = document.getElementById('lfDiFeaturesBox');
        var prevBtn = document.getElementById('lfDiPrevFeatureBtn');
        var nextBtn = document.getElementById('lfDiNextFeatureBtn');
        var tabBtns = Array.prototype.slice.call(document.querySelectorAll('.lf-di-ftab[data-di-feature]'));
        var roleBtns = Array.prototype.slice.call(document.querySelectorAll('.lf-di-role-card[data-di-role]'));
        var primaryCta = document.getElementById('lfDiPrimaryCta');
        var primaryCtaText = document.getElementById('lfDiPrimaryCtaText');
        var signInBtn = document.getElementById('lfDiSignInBtn');

        if (!modal) {
            return;
        }

        var currentFeatureIndex = 0;
        var cycleTimer = null;
        var userInteractedWithFeatures = false;
        var isHovered = false;
        var openDelayTimer = null;

        function getStorage(key) {
            try {
                return window.sessionStorage.getItem(key);
            } catch (e) {
                return null;
            }
        }

        function setStorage(key, value) {
            try {
                window.sessionStorage.setItem(key, value);
            } catch (e) {}
        }

        function renderFeatureByIndex(index) {
            currentFeatureIndex = (index + order.length) % order.length;
            var key = order[currentFeatureIndex];
            var data = features[key];
            if (!data) {
                return;
            }

            var iconEl = document.getElementById('lfDiFeatureIcon');
            var titleEl = document.getElementById('lfDiFeatureTitle');
            var headlineEl = document.getElementById('lfDiFeatureHeadline');
            var descEl = document.getElementById('lfDiFeatureDesc');
            var stepEl = document.getElementById('lfDiFeatureStep');
            var listEl = document.getElementById('lfDiFeatureBenefits');

            if (iconEl) {
                iconEl.style.background = data.accent;
                iconEl.innerHTML = '';
                var iTag = document.createElement('i');
                iTag.className = data.icon;
                iTag.setAttribute('aria-hidden', 'true');
                iconEl.appendChild(iTag);
            }
            if (titleEl) {
                titleEl.textContent = data.title;
                titleEl.style.color = data.accent;
            }
            if (headlineEl) {
                headlineEl.textContent = data.headline;
            }
            if (descEl) {
                descEl.textContent = data.desc;
            }
            if (stepEl) {
                stepEl.textContent = (currentFeatureIndex + 1) + ' of ' + order.length;
            }
            if (listEl) {
                listEl.innerHTML = '';
                data.benefits.forEach(function (benefitText) {
                    var li = document.createElement('li');
                    var checkIcon = document.createElement('i');
                    checkIcon.className = 'fa-solid fa-circle-check';
                    checkIcon.setAttribute('aria-hidden', 'true');
                    checkIcon.style.color = data.accent;
                    var span = document.createElement('span');
                    span.textContent = benefitText;
                    li.appendChild(checkIcon);
                    li.appendChild(span);
                    listEl.appendChild(li);
                });
            }

            tabBtns.forEach(function (btn) {
                var active = btn.getAttribute('data-di-feature') === key;
                btn.classList.toggle('is-active', active);
                btn.setAttribute('aria-selected', active ? 'true' : 'false');
            });
        }

        function stopFeatureCycle() {
            if (cycleTimer) {
                window.clearInterval(cycleTimer);
                cycleTimer = null;
            }
        }

        function startFeatureCycle() {
            stopFeatureCycle();
            if (userInteractedWithFeatures) {
                return;
            }
            cycleTimer = window.setInterval(function () {
                if (!modal.classList.contains('is-open') || isHovered || userInteractedWithFeatures) {
                    return;
                }
                renderFeatureByIndex(currentFeatureIndex + 1);
            }, 5500);
        }

        tabBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                userInteractedWithFeatures = true;
                stopFeatureCycle();
                var idx = order.indexOf(btn.getAttribute('data-di-feature'));
                if (idx !== -1) {
                    renderFeatureByIndex(idx);
                }
            });
        });

        if (prevBtn) {
            prevBtn.addEventListener('click', function () {
                userInteractedWithFeatures = true;
                stopFeatureCycle();
                renderFeatureByIndex(currentFeatureIndex - 1);
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', function () {
                userInteractedWithFeatures = true;
                stopFeatureCycle();
                renderFeatureByIndex(currentFeatureIndex + 1);
            });
        }

        if (featuresBox) {
            featuresBox.addEventListener('mouseenter', function () {
                isHovered = true;
            });
            featuresBox.addEventListener('mouseleave', function () {
                isHovered = false;
            });
        }

        roleBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (btn.disabled || btn.classList.contains('is-disabled')) {
                    return;
                }
                var label = btn.getAttribute('data-di-role-label') || 'User';
                var url = btn.getAttribute('data-di-role-url') || '/get-started';

                roleBtns.forEach(function (other) {
                    var selected = other === btn;
                    other.classList.toggle('is-selected', selected);
                    other.setAttribute('aria-pressed', selected ? 'true' : 'false');
                });

                if (primaryCta) {
                    primaryCta.setAttribute('href', url);
                    primaryCta.classList.remove('is-disabled');
                    primaryCta.removeAttribute('aria-disabled');
                }
                if (primaryCtaText) {
                    primaryCtaText.textContent = 'Continue as ' + label + ' — Start ' + DEMO_DAYS + '-Day Demo';
                }
            });
        });

        if (primaryCta) {
            primaryCta.addEventListener('click', function () {
                setStorage(DISMISS_KEY, '1');
            });
        }

        function isAnyOtherModalOpen() {
            var checks = [
                { id: 'loginModalOverlay', cls: 'active' },
                { id: 'premiumGateModalBackdrop', cls: 'active' },
                { id: 'lfFindLawyerModal', cls: 'is-open' },
                { id: 'adwoaChatPanel', cls: 'is-open' },
                { id: 'sfSpotlightBackdrop', cls: 'is-open' },
                { id: 'researcher-event-modal', cls: 'modal-active' },
                { id: 'advertiseModalOverlay', cls: 'is-open' }
            ];
            for (var i = 0; i < checks.length; i++) {
                var el = document.getElementById(checks[i].id);
                if (el && (el.classList.contains(checks[i].cls) || el.classList.contains('open') || el.classList.contains('show'))) {
                    return true;
                }
            }
            return false;
        }

        window.openDemoIntroModal = function () {
            if (!modal) {
                return;
            }
            renderFeatureByIndex(currentFeatureIndex);
            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            startFeatureCycle();
            if (closeBtn) {
                closeBtn.focus();
            }
        };

        window.closeDemoIntroModal = function (persistDismiss) {
            if (!modal) {
                return;
            }
            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
            stopFeatureCycle();
            if (persistDismiss !== false) {
                setStorage(DISMISS_KEY, '1');
            }
        };

        if (signInBtn) {
            signInBtn.addEventListener('click', function () {
                window.closeDemoIntroModal(true);
                if (typeof window.openLoginModal === 'function') {
                    window.openLoginModal();
                } else {
                    window.location.href = '/login';
                }
            });
        }

        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                window.closeDemoIntroModal(true);
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && modal.classList.contains('is-open')) {
                window.closeDemoIntroModal(true);
            }
        });

        function scheduleDemoIntro() {
            if (getStorage(DISMISS_KEY) === '1') {
                return;
            }

            var now = Date.now();
            var startedRaw = getStorage(VISIT_KEY);
            var startedAt = startedRaw ? parseInt(startedRaw, 10) : NaN;
            if (isNaN(startedAt) || startedAt <= 0 || startedAt > now) {
                startedAt = now;
                setStorage(VISIT_KEY, String(startedAt));
            }

            var elapsed = now - startedAt;
            var remaining = Math.max(0, DELAY_MS - elapsed);

            function tryAutoOpen() {
                if (getStorage(DISMISS_KEY) === '1' || modal.classList.contains('is-open')) {
                    return;
                }
                if (isAnyOtherModalOpen()) {
                    openDelayTimer = window.setTimeout(tryAutoOpen, 4000);
                    return;
                }
                window.openDemoIntroModal();
            }

            openDelayTimer = window.setTimeout(tryAutoOpen, remaining);
        }

        scheduleDemoIntro();
    })();
</script>
@endif
@endguest
@endonce
