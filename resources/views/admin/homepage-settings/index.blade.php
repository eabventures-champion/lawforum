@extends('layouts.admin')

@section('title', 'Homepage Slider Settings')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Homepage Slider Settings</h1>
        <p class="page-subtitle">Configure, publish/hide, or edit every single word of the homepage slides.</p>
    </div>
</div>

@if(session('success'))
    <div style="background: rgba(16, 185, 129, 0.1); border: 1px solid var(--success-color); color: var(--success-color); padding: 16px; border-radius: 12px; margin-bottom: 24px; display: flex; align-items: center; gap: 10px;">
        <i class="fa-solid fa-circle-check"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif

<div class="card-table" style="max-width: 1000px; padding: 32px; border-radius: 20px;">
    <form action="{{ route('admin.homepage-settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Tabs Navigation -->
        <div style="display: flex; gap: 8px; border-bottom: 1px solid var(--border-color); padding-bottom: 12px; margin-bottom: 32px;">
            <button type="button" class="tab-btn active" id="btn-slide_0" onclick="switchTab('slide_0')" style="background: transparent; border: none; color: var(--text-secondary); padding: 8px 16px; font-weight: 600; cursor: pointer; border-radius: 8px; transition: all 0.2s;">
                <i class="fa-solid fa-house" style="margin-right: 6px;"></i> Slide 0: Home Section
            </button>
            <button type="button" class="tab-btn" id="btn-slide_1" onclick="switchTab('slide_1')" style="background: transparent; border: none; color: var(--text-secondary); padding: 8px 16px; font-weight: 600; cursor: pointer; border-radius: 8px; transition: all 0.2s;">
                <i class="fa-solid fa-award" style="margin-right: 6px;"></i> Slide 1: Why Choose Us
            </button>
            <button type="button" class="tab-btn" id="btn-slide_2" onclick="switchTab('slide_2')" style="background: transparent; border: none; color: var(--text-secondary); padding: 8px 16px; font-weight: 600; cursor: pointer; border-radius: 8px; transition: all 0.2s;">
                <i class="fa-solid fa-graduation-cap" style="margin-right: 6px;"></i> Slide 2: Students Package
            </button>
        </div>

        <!-- Slide 0 Panel -->
        <div id="panel-slide_0" class="tab-panel">
            <h3 style="color: #fff; margin-bottom: 24px; font-size: 18px; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-house" style="color: #3b82f6;"></i> Home / Hero Slide Settings
            </h3>

            <!-- Header Brand Icon Switcher (Gavel Animation vs Logo) -->
            <div style="background: rgba(59, 130, 246, 0.06); border: 1px solid rgba(59, 130, 246, 0.25); border-radius: 16px; padding: 22px 24px; margin-bottom: 24px;">
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 16px;">
                    <div style="width: 40px; height: 40px; border-radius: 10px; background: rgba(59, 130, 246, 0.16); color: #60a5fa; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                        <i class="fa-solid fa-gavel"></i>
                    </div>
                    <div>
                        <h4 style="color: #fff; margin: 0; font-size: 16px; font-weight: 700;">Header Brand Icon</h4>
                        <p style="color: var(--text-secondary); margin: 2px 0 0; font-size: 12.5px;">Choose whether to display the animated gavel or the balance scale logo across the platform.</p>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px;">
                    <label class="header-brand-option" style="display: flex; align-items: center; gap: 14px; padding: 14px 16px; border-radius: 12px; cursor: pointer; background: {{ ($headerLogoStyle ?? 'gavel') === 'gavel' ? 'rgba(15, 118, 110, 0.22)' : 'rgba(15, 23, 42, 0.65)' }}; border: 2px solid {{ ($headerLogoStyle ?? 'gavel') === 'gavel' ? '#14b8a6' : 'var(--border-color)' }}; transition: all 0.2s ease;" onclick="selectHeaderBrandOption(this)">
                        <input type="radio" name="header_logo_style" value="gavel" {{ ($headerLogoStyle ?? 'gavel') === 'gavel' ? 'checked' : '' }} style="accent-color: #14b8a6; width: 16px; height: 16px; cursor: pointer;">
                        @include('partials._header_brand_mark', ['forceStyle' => 'gavel'])
                        <div>
                            <div style="color: #fff; font-weight: 700; font-size: 14px;">Gavel Animation</div>
                            <div style="color: var(--text-secondary); font-size: 12px;">Animated judge's gavel icon</div>
                        </div>
                    </label>

                    <label class="header-brand-option" style="display: flex; align-items: center; gap: 14px; padding: 14px 16px; border-radius: 12px; cursor: pointer; background: {{ ($headerLogoStyle ?? 'gavel') === 'logo' ? 'rgba(15, 118, 110, 0.22)' : 'rgba(15, 23, 42, 0.65)' }}; border: 2px solid {{ ($headerLogoStyle ?? 'gavel') === 'logo' ? '#14b8a6' : 'var(--border-color)' }}; transition: all 0.2s ease;" onclick="selectHeaderBrandOption(this)">
                        <input type="radio" name="header_logo_style" value="logo" {{ ($headerLogoStyle ?? 'gavel') === 'logo' ? 'checked' : '' }} style="accent-color: #14b8a6; width: 16px; height: 16px; cursor: pointer;">
                        @include('partials._header_brand_mark', ['forceStyle' => 'logo'])
                        <div>
                            <div style="color: #fff; font-weight: 700; font-size: 14px;">Balance Scale Logo</div>
                            <div style="color: var(--text-secondary); font-size: 12px;">Classic Legals Forum scale icon</div>
                        </div>
                    </label>
                </div>
            </div>
            <script>
                function selectHeaderBrandOption(selectedLabel) {
                    document.querySelectorAll('.header-brand-option').forEach(function(el) {
                        el.style.background = 'rgba(15, 23, 42, 0.65)';
                        el.style.borderColor = 'var(--border-color)';
                    });
                    selectedLabel.style.background = 'rgba(15, 118, 110, 0.22)';
                    selectedLabel.style.borderColor = '#14b8a6';
                }
            </script>

            <!-- Hero Background Slider Images Manager -->
            <div style="background: rgba(16, 185, 129, 0.05); border: 1px solid rgba(16, 185, 129, 0.25); border-radius: 16px; padding: 24px; margin-bottom: 28px;">
                <input type="hidden" name="hero_slides_submitted" value="1">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 18px; flex-wrap: wrap; gap: 12px; border-bottom: 1px solid rgba(16, 185, 129, 0.15); padding-bottom: 14px;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div style="width: 40px; height: 40px; border-radius: 10px; background: rgba(16, 185, 129, 0.15); color: #34d399; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                            <i class="fa-solid fa-images"></i>
                        </div>
                        <div>
                            <h4 style="color: #fff; margin: 0; font-size: 16px; font-weight: 700;">Hero Background Slide Images</h4>
                            <p style="color: var(--text-secondary); margin: 2px 0 0; font-size: 12.5px;">Replace, label, remove, or add widescreen images for the homepage hero background slider (JPG, PNG, WebP, max 5MB).</p>
                        </div>
                    </div>
                    <button type="button" onclick="addNewHeroSlideRow()" style="background: #10b981; color: #fff; border: none; border-radius: 8px; padding: 8px 14px; font-size: 12.5px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                        <i class="fa-solid fa-plus"></i> Add Slide Image
                    </button>
                </div>

                <div id="hero-slides-list" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 16px;">
                    @foreach($heroSlides as $sIdx => $slideItem)
                        <div class="hero-slide-admin-card" style="background: rgba(15, 23, 42, 0.65); border: 1px solid var(--border-color); border-radius: 12px; overflow: hidden; display: flex; flex-direction: column;">
                            <div style="position: relative; height: 135px; background: #0f172a;">
                                <img id="hero-slide-preview-{{ $sIdx }}" src="{{ asset($slideItem['image']) }}" alt="{{ $slideItem['label'] ?? 'Hero Slide' }}" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                                <span style="position: absolute; top: 8px; left: 8px; background: rgba(15, 23, 42, 0.85); color: #fff; font-size: 11px; font-weight: 700; padding: 3px 8px; border-radius: 6px;">
                                    Slide {{ $sIdx + 1 }}
                                </span>
                                <label style="position: absolute; top: 8px; right: 8px; background: rgba(239, 68, 68, 0.9); color: #fff; font-size: 11px; font-weight: 600; padding: 3px 8px; border-radius: 6px; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; margin: 0;">
                                    <input type="checkbox" name="hero_slide_remove[{{ $sIdx }}]" value="1" onchange="this.closest('.hero-slide-admin-card').style.opacity = this.checked ? '0.45' : '1'"> Remove
                                </label>
                            </div>
                            <div style="padding: 12px; display: flex; flex-direction: column; gap: 10px;">
                                <input type="hidden" name="hero_slide_existing[{{ $sIdx }}]" value="{{ $slideItem['image'] }}">
                                <div>
                                    <label style="display: block; font-size: 11.5px; color: var(--text-secondary); margin-bottom: 4px;">Slide Label</label>
                                    <input type="text" name="hero_slide_labels[{{ $sIdx }}]" class="form-control" value="{{ $slideItem['label'] ?? '' }}" placeholder="e.g. Law Library" style="padding: 7px 10px; font-size: 13px;">
                                </div>
                                <div>
                                    <label style="display: block; font-size: 11.5px; color: var(--text-secondary); margin-bottom: 4px;">Replace Image</label>
                                    <input type="file" name="hero_slide_files[{{ $sIdx }}]" accept="image/jpeg,image/png,image/webp" class="form-control" style="padding: 6px 8px; font-size: 12px;" onchange="previewHeroSlideFile(this, 'hero-slide-preview-{{ $sIdx }}')">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Container for Newly Added Slides -->
                <div id="new-hero-slides-container" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 16px; margin-top: 16px;"></div>
            </div>
            
            @if(isset($settings['slide_0']))
                @foreach($settings['slide_0'] as $setting)
                    @if($setting->type === 'boolean')
                        <div class="setting-switch-wrapper">
                            <label class="switch">
                                <input type="checkbox" name="settings[{{ $setting->key }}]" value="1" {{ $setting->value == '1' ? 'checked' : '' }}>
                                <span class="slider"></span>
                            </label>
                            <div>
                                <span class="switch-label">{{ $setting->label }}</span>
                                <small class="switch-desc">Toggle whether this slide is visible on the homepage.</small>
                            </div>
                        </div>
                    @else
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label for="settings[{{ $setting->key }}]" class="form-label">{{ $setting->label }}</label>
                            @if($setting->type === 'textarea')
                                <textarea id="settings[{{ $setting->key }}]" name="settings[{{ $setting->key }}]" class="form-control" style="min-height: 80px;">{{ $setting->value }}</textarea>
                            @else
                                <input type="text" id="settings[{{ $setting->key }}]" name="settings[{{ $setting->key }}]" class="form-control" value="{{ $setting->value }}">
                            @endif
                        </div>
                    @endif
                @endforeach
            @endif
        </div>

        <!-- Slide 1 Panel -->
        <div id="panel-slide_1" class="tab-panel" style="display: none;">
            <h3 style="color: #fff; margin-bottom: 24px; font-size: 18px; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-award" style="color: #3b82f6;"></i> Why Choose Us Slide Settings
            </h3>
            
            @if(isset($settings['slide_1']))
                @php
                    $newsKeys = ['slide_1_news_visible', 'slide_1_news_coming_soon', 'slide_1_news_badge', 'slide_1_news_btn_text', 'slide_1_card5_title', 'slide_1_card5_desc'];
                    $newsSettings = $settings['slide_1']->whereIn('key', $newsKeys)->keyBy('key');
                    $isNewsCardVisible = ($newsSettings['slide_1_news_visible']->value ?? '0') == '1';
                @endphp

                <!-- Dedicated Legal News Component & Coming Soon Box -->
                <div style="background: rgba(244, 63, 94, 0.05); border: 1px solid rgba(244, 63, 94, 0.25); border-radius: 16px; padding: 24px; margin-bottom: 32px;">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; flex-wrap: wrap; gap: 12px; border-bottom: 1px solid rgba(244, 63, 94, 0.15); padding-bottom: 16px;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div style="width: 40px; height: 40px; border-radius: 10px; background: rgba(244, 63, 94, 0.15); color: #fb7185; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                                <i class="fa-solid fa-newspaper"></i>
                            </div>
                            <div>
                                <h4 style="color: #fff; margin: 0; font-size: 16px; font-weight: 700;">Legal News & Coming Soon Settings</h4>
                                <p style="color: var(--text-secondary); margin: 2px 0 0; font-size: 12.5px;">Dynamically configure Legal News status, badges, and card text on Slide 1.</p>
                            </div>
                        </div>
                        @if(!$isNewsCardVisible)
                            <span style="background: rgba(245, 158, 11, 0.15); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.35); font-size: 11px; font-weight: 700; padding: 4px 12px; border-radius: 20px;">
                                ● HIDDEN ON HOMEPAGE
                            </span>
                        @elseif(isset($newsSettings['slide_1_news_coming_soon']) && $newsSettings['slide_1_news_coming_soon']->value == '1')
                            <span style="background: rgba(244, 63, 94, 0.15); color: #fb7185; border: 1px solid rgba(244, 63, 94, 0.35); font-size: 11px; font-weight: 700; padding: 4px 12px; border-radius: 20px;">
                                ● COMING SOON ACTIVE
                            </span>
                        @else
                            <span style="background: rgba(16, 185, 129, 0.15); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.35); font-size: 11px; font-weight: 700; padding: 4px 12px; border-radius: 20px;">
                                ● PUBLIC / LIVE
                            </span>
                        @endif
                    </div>

                    <!-- Homepage Card Visibility Switch -->
                    <div class="setting-switch-wrapper" style="background: rgba(0, 0, 0, 0.2); border-color: rgba(59, 130, 246, 0.25);">
                        <label class="switch">
                            <input type="checkbox" name="settings[slide_1_news_visible]" value="1" {{ $isNewsCardVisible ? 'checked' : '' }}>
                            <span class="slider"></span>
                        </label>
                        <div>
                            <span class="switch-label">Show Legal News Card under "Browse Legal Resources"</span>
                            <small class="switch-desc">Turn ON to display the Legal News card on the homepage under Browse Legal Resources. Turn OFF to hide it (the remaining 5 cards automatically expand to fill the row).</small>
                        </div>
                    </div>

                    <!-- Coming Soon Switch -->
                    @if(isset($newsSettings['slide_1_news_coming_soon']))
                    <div class="setting-switch-wrapper" style="background: rgba(0, 0, 0, 0.2); border-color: rgba(244, 63, 94, 0.2);">
                        <label class="switch">
                            <input type="checkbox" name="settings[slide_1_news_coming_soon]" value="1" {{ $newsSettings['slide_1_news_coming_soon']->value == '1' ? 'checked' : '' }}>
                            <span class="slider"></span>
                        </label>
                        <div>
                            <span class="switch-label">Coming Soon Mode for Legal News</span>
                            <small class="switch-desc">When enabled, the homepage card is disabled with a Coming Soon badge, and public navigation to news pages is blocked.</small>
                        </div>
                    </div>
                    @endif

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                        <!-- Badge Text -->
                        <div class="form-group" style="margin-bottom: 0;">
                            <label for="settings[slide_1_news_badge]" class="form-label" style="font-size: 13px;">Coming Soon Badge Text</label>
                            <input type="text" id="settings[slide_1_news_badge]" name="settings[slide_1_news_badge]" class="form-control" value="{{ $newsSettings['slide_1_news_badge']->value ?? 'COMING SOON' }}" placeholder="COMING SOON">
                            <small style="color: var(--text-muted); font-size: 11px;">Appears inside the glowing pill badge at the top right of the card.</small>
                        </div>

                        <!-- Action Button Text -->
                        <div class="form-group" style="margin-bottom: 0;">
                            <label for="settings[slide_1_news_btn_text]" class="form-label" style="font-size: 13px;">Coming Soon Action Text</label>
                            <input type="text" id="settings[slide_1_news_btn_text]" name="settings[slide_1_news_btn_text]" class="form-control" value="{{ $newsSettings['slide_1_news_btn_text']->value ?? 'Coming Soon' }}" placeholder="Coming Soon">
                            <small style="color: var(--text-muted); font-size: 11px;">Appears at the bottom next to the clock icon.</small>
                        </div>
                    </div>

                    <!-- Card Title -->
                    <div class="form-group" style="margin-bottom: 16px;">
                        <label for="settings[slide_1_card5_title]" class="form-label" style="font-size: 13px;">Card Title</label>
                        <input type="text" id="settings[slide_1_card5_title]" name="settings[slide_1_card5_title]" class="form-control" value="{{ $newsSettings['slide_1_card5_title']->value ?? 'Legal News' }}">
                    </div>

                    <!-- Card Description -->
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="settings[slide_1_card5_desc]" class="form-label" style="font-size: 13px;">Card Description / Notice</label>
                        <textarea id="settings[slide_1_card5_desc]" name="settings[slide_1_card5_desc]" class="form-control" style="min-height: 70px;">{{ $newsSettings['slide_1_card5_desc']->value ?? 'Stay updated with relevant legal and business news content from Ghana, Africa, Asia, Europe, and America.' }}</textarea>
                    </div>
                </div>

                @foreach($settings['slide_1'] as $setting)
                    @if(in_array($setting->key, $newsKeys))
                        @continue
                    @endif
                    @if($setting->type === 'boolean')
                        <div class="setting-switch-wrapper">
                            <label class="switch">
                                <input type="checkbox" name="settings[{{ $setting->key }}]" value="1" {{ $setting->value == '1' ? 'checked' : '' }}>
                                <span class="slider"></span>
                            </label>
                            <div>
                                <span class="switch-label">{{ $setting->label }}</span>
                                <small class="switch-desc">
                                    @if($setting->key === 'slide_1_stats_published')
                                        Toggle whether the 4-box statistics counter card (Laws & Acts, Case Laws, Constitutions, Registered Users) is visible.
                                    @else
                                        Toggle whether this slide is visible on the homepage.
                                    @endif
                                </small>
                            </div>
                        </div>
                    @else
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label for="settings[{{ $setting->key }}]" class="form-label">{{ $setting->label }}</label>
                            @if($setting->type === 'textarea')
                                <textarea id="settings[{{ $setting->key }}]" name="settings[{{ $setting->key }}]" class="form-control" style="min-height: 80px;">{{ $setting->value }}</textarea>
                            @else
                                <input type="text" id="settings[{{ $setting->key }}]" name="settings[{{ $setting->key }}]" class="form-control" value="{{ $setting->value }}">
                            @endif
                        </div>
                    @endif
                @endforeach
            @endif
        </div>

        <!-- Slide 2 Panel -->
        <div id="panel-slide_2" class="tab-panel" style="display: none;">
            <h3 style="color: #fff; margin-bottom: 24px; font-size: 18px; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-graduation-cap" style="color: #3b82f6;"></i> Students Package Slide Settings
            </h3>
            
            @if(isset($settings['slide_2']))
                @foreach($settings['slide_2'] as $setting)
                    @if($setting->type === 'boolean')
                        <div class="setting-switch-wrapper">
                            <label class="switch">
                                <input type="checkbox" name="settings[{{ $setting->key }}]" value="1" {{ $setting->value == '1' ? 'checked' : '' }}>
                                <span class="slider"></span>
                            </label>
                            <div>
                                <span class="switch-label">{{ $setting->label }}</span>
                                <small class="switch-desc">Toggle whether this slide is visible on the homepage.</small>
                            </div>
                        </div>
                    @else
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label for="settings[{{ $setting->key }}]" class="form-label">{{ $setting->label }}</label>
                            @if($setting->type === 'textarea')
                                <textarea id="settings[{{ $setting->key }}]" name="settings[{{ $setting->key }}]" class="form-control" style="min-height: 80px;">{{ $setting->value }}</textarea>
                            @else
                                <input type="text" id="settings[{{ $setting->key }}]" name="settings[{{ $setting->key }}]" class="form-control" value="{{ $setting->value }}">
                            @endif
                        </div>
                    @endif
                @endforeach
            @endif
        </div>

        <div style="margin-top: 32px; border-top: 1px solid var(--border-color); padding-top: 24px;">
            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 14px; font-size: 15px;">
                <i class="fa-solid fa-floppy-disk"></i> Save Slider Settings
            </button>
        </div>
    </form>
</div>

<style>
    /* Tab Buttons Style */
    .tab-btn.active {
        background: rgba(59, 130, 246, 0.1) !important;
        color: #fff !important;
        border: 1px solid rgba(59, 130, 246, 0.2) !important;
    }
    .tab-btn:hover {
        color: #fff !important;
    }

    /* Switch Style */
    .setting-switch-wrapper {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 24px;
        background: rgba(255, 255, 255, 0.02);
        padding: 16px;
        border-radius: 12px;
        border: 1px solid var(--border-color);
    }
    .switch {
        position: relative;
        display: inline-block;
        width: 44px;
        height: 24px;
        flex-shrink: 0;
    }
    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }
    .slider {
        position: absolute;
        cursor: pointer;
        inset: 0;
        background-color: #374151;
        transition: .4s;
        border-radius: 24px;
    }
    .slider::before {
        content: "";
        position: absolute;
        height: 16px;
        width: 16px;
        left: 4px;
        bottom: 4px;
        background-color: white;
        transition: .4s;
        border-radius: 50%;
    }
    .switch input:checked + .slider {
        background-color: var(--primary-color, #3b82f6);
    }
    .switch input:checked + .slider::before {
        transform: translateX(20px);
    }
    .switch-label {
        font-weight: 600;
        display: block;
        color: #fff;
        font-size: 14px;
    }
    .switch-desc {
        color: var(--text-secondary);
        font-size: 12px;
    }
</style>

<script>
    function previewHeroSlideFile(input, imgId) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.getElementById(imgId);
                if (img) img.src = e.target.result;
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    let newHeroSlideCounter = 0;
    function addNewHeroSlideRow() {
        const container = document.getElementById('new-hero-slides-container');
        if (!container) return;
        const idx = newHeroSlideCounter++;
        const previewId = 'new-hero-slide-preview-' + idx;

        const card = document.createElement('div');
        card.style.cssText = 'background: rgba(15, 23, 42, 0.65); border: 1px dashed rgba(16, 185, 129, 0.45); border-radius: 12px; overflow: hidden; display: flex; flex-direction: column;';
        card.innerHTML = `
            <div style="position: relative; height: 135px; background: #0f172a; display: flex; align-items: center; justify-content: center;">
                <img id="${previewId}" src="" alt="New Slide Preview" style="width: 100%; height: 100%; object-fit: cover; display: none;">
                <span id="${previewId}-placeholder" style="color: #64748b; font-size: 12px;"><i class="fa-regular fa-image"></i> Select an image below</span>
                <button type="button" onclick="this.closest('div').parentElement.remove()" style="position: absolute; top: 8px; right: 8px; background: rgba(239, 68, 68, 0.9); color: #fff; border: none; font-size: 11px; font-weight: 600; padding: 3px 8px; border-radius: 6px; cursor: pointer;">Cancel</button>
            </div>
            <div style="padding: 12px; display: flex; flex-direction: column; gap: 10px;">
                <div>
                    <label style="display: block; font-size: 11.5px; color: var(--text-secondary); margin-bottom: 4px;">Slide Label</label>
                    <input type="text" name="new_hero_slide_labels[]" class="form-control" placeholder="e.g. Supreme Court" style="padding: 7px 10px; font-size: 13px;">
                </div>
                <div>
                    <label style="display: block; font-size: 11.5px; color: var(--text-secondary); margin-bottom: 4px;">Upload Image</label>
                    <input type="file" name="new_hero_slide_images[]" accept="image/jpeg,image/png,image/webp" required class="form-control" style="padding: 6px 8px; font-size: 12px;" onchange="const img=document.getElementById('${previewId}'); const ph=document.getElementById('${previewId}-placeholder'); if(this.files&&this.files[0]){const r=new FileReader(); r.onload=e=>{img.src=e.target.result; img.style.display='block'; if(ph)ph.style.display='none';}; r.readAsDataURL(this.files[0]);}">
                </div>
            </div>
        `;
        container.appendChild(card);
    }

    function switchTab(slideId) {
        // Hide all panels
        document.querySelectorAll('.tab-panel').forEach(panel => {
            panel.style.display = 'none';
        });
        
        // Remove active class from buttons
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('active');
        });
        
        // Show selected panel
        document.getElementById('panel-' + slideId).style.display = 'block';
        
        // Add active class to clicked button
        document.getElementById('btn-' + slideId).classList.add('active');
    }
</script>
@endsection
