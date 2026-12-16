@extends('layouts.admin')

@section('title', $campaign->exists ? 'Edit Bulk Email Draft' : 'Compose Bulk Email')

@section('content')
@php
    $filters = $campaign->audience_filters ?? [];
    $audienceType = old('audience_type', $campaign->audience_type ?: 'all');
    $selectedIds = collect(old('selected_ids', $filters['selected_ids'] ?? []))->map(fn($v) => (int) $v)->filter()->values()->all();
    $excludedEmails = collect(old('excluded_emails', $filters['excluded_emails'] ?? []))->map(fn($v) => strtolower(trim((string) $v)))->filter()->unique()->values()->all();
    $excludedEmailNames = $excludedEmailNames ?? [];
    $excludeAdmins = old('exclude_admins', array_key_exists('exclude_admins', $filters) ? ($filters['exclude_admins'] ? '1' : '0') : ($audienceType === 'selected' ? '0' : '1'));
    $embedImages = old('embed_images', $campaign->embed_images ? '1' : '0');
    $skipInvalid = old('skip_invalid', !empty($filters['skip_invalid']) ? '1' : '0');
    $dailyLimitValue = old('daily_limit', $campaign->daily_limit ?? \App\BulkEmailCampaign::DEFAULT_DAILY_LIMIT);
    $autoContinueDaily = old('auto_continue_daily', $campaign->exists ? ($campaign->auto_continue_daily ? '1' : '0') : '1');
@endphp

<link href="https://cdnjs.cloudflare.com/ajax/libs/quill/1.3.7/quill.snow.min.css" rel="stylesheet">
<style>
    .be-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 390px;
        gap: 22px;
        align-items: start;
    }
    @media (max-width: 1120px) {
        .be-grid { grid-template-columns: 1fr; }
    }
    .be-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 18px;
    }
    .be-card-title {
        font-size: 12.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: var(--text-secondary);
        margin: 0 0 14px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .be-card-title i { color: #60a5fa; }
    .be-label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #f1f5f9;
        margin-bottom: 6px;
    }
    .be-label small {
        color: var(--text-secondary);
        font-weight: 400;
        margin-left: 4px;
    }
    .be-input, .be-select {
        width: 100%;
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid var(--border-color);
        color: #fff;
        padding: 10px 13px;
        border-radius: 10px;
        font-size: 13.5px;
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s;
        box-sizing: border-box;
    }
    .be-input:focus, .be-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
    }
    .be-select option, .be-select optgroup {
        background: #0f172a;
        color: #f1f5f9;
    }
    .be-merge-bar {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 10px;
    }
    .be-merge-pill {
        background: rgba(59, 130, 246, 0.12);
        border: 1px solid rgba(59, 130, 246, 0.3);
        color: #93c5fd;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s;
    }
    .be-merge-pill:hover {
        background: rgba(59, 130, 246, 0.25);
        color: #fff;
    }

    /* Quill Dark Theme */
    .be-editor-wrap {
        border: 1px solid var(--border-color);
        border-radius: 12px;
        overflow: hidden;
        background: rgba(15, 23, 42, 0.55);
    }
    .be-editor-wrap .ql-toolbar.ql-snow {
        border: none;
        border-bottom: 1px solid var(--border-color);
        background: rgba(255, 255, 255, 0.03);
        padding: 10px 12px;
    }
    .be-editor-wrap .ql-container.ql-snow {
        border: none;
        font-family: inherit;
        font-size: 15px;
    }
    .be-editor-wrap .ql-editor {
        min-height: 360px;
        padding: 20px;
        line-height: 1.7;
        color: #e2e8f0;
    }
    .be-editor-wrap .ql-editor.ql-blank::before {
        color: rgba(148, 163, 184, 0.55);
        font-style: normal;
        left: 20px;
    }
    .be-editor-wrap .ql-editor img {
        max-width: 100%;
        border-radius: 8px;
        margin: 8px 0;
    }
    .be-editor-wrap .ql-snow .ql-stroke { stroke: #cbd5e1; }
    .be-editor-wrap .ql-snow .ql-fill { fill: #cbd5e1; }
    .be-editor-wrap .ql-snow .ql-picker { color: #cbd5e1; }
    .be-editor-wrap .ql-snow .ql-picker-options {
        background: #0f172a;
        border-color: var(--border-color) !important;
    }
    .be-editor-wrap .ql-snow button:hover .ql-stroke,
    .be-editor-wrap .ql-snow button.ql-active .ql-stroke { stroke: #60a5fa; }
    .be-editor-wrap .ql-snow button:hover .ql-fill,
    .be-editor-wrap .ql-snow button.ql-active .ql-fill { fill: #60a5fa; }
    .be-editor-wrap .ql-snow .ql-tooltip {
        background: #0f172a;
        border-color: var(--border-color);
        color: #e2e8f0;
        z-index: 20;
    }
    .be-editor-wrap .ql-snow .ql-tooltip input[type=text] {
        background: rgba(255, 255, 255, 0.08);
        border-color: var(--border-color);
        color: #fff;
    }
    .be-editor-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 16px;
        border-top: 1px solid var(--border-color);
        font-size: 12px;
        color: var(--text-secondary);
        flex-wrap: wrap;
        gap: 8px;
    }

    /* Banner Upload */
    .be-banner-zone {
        border: 2px dashed rgba(59, 130, 246, 0.35);
        background: rgba(59, 130, 246, 0.04);
        border-radius: 12px;
        padding: 18px;
        text-align: center;
        cursor: pointer;
        position: relative;
        transition: all 0.2s;
    }
    .be-banner-zone:hover {
        border-color: #3b82f6;
        background: rgba(59, 130, 246, 0.08);
    }
    .be-banner-zone input[type="file"] {
        position: absolute;
        inset: 0;
        opacity: 0;
        cursor: pointer;
    }
    .be-banner-preview {
        width: 100%;
        max-height: 220px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid var(--border-color);
        margin-bottom: 10px;
        display: block;
    }

    /* Audience Modes */
    .be-aud-tabs {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 8px;
        margin-bottom: 14px;
    }
    .be-aud-tab {
        padding: 9px 8px;
        border-radius: 10px;
        border: 1px solid var(--border-color);
        background: rgba(255, 255, 255, 0.03);
        color: #94a3b8;
        font-size: 12px;
        font-weight: 600;
        text-align: center;
        cursor: pointer;
        transition: all 0.15s;
    }
    .be-aud-tab.active {
        background: rgba(59, 130, 246, 0.18);
        border-color: rgba(59, 130, 246, 0.5);
        color: #fff;
    }
    .be-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 10px;
        max-height: 150px;
        overflow-y: auto;
    }
    .be-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(59, 130, 246, 0.14);
        border: 1px solid rgba(59, 130, 246, 0.32);
        color: #e2e8f0;
        border-radius: 999px;
        padding: 4px 10px;
        font-size: 11.5px;
    }
    .be-chip button {
        background: transparent;
        border: none;
        color: #fca5a5;
        cursor: pointer;
        font-size: 13px;
        line-height: 1;
        padding: 0;
    }
    .be-chip.be-chip--exclude {
        background: rgba(239, 68, 68, 0.14);
        border-color: rgba(239, 68, 68, 0.35);
        color: #fecaca;
    }
    .be-search-results {
        margin-top: 6px;
        border: 1px solid var(--border-color);
        border-radius: 10px;
        background: #0b1120;
        max-height: 180px;
        overflow-y: auto;
        display: none;
    }
    .be-search-item {
        padding: 8px 12px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 12.5px;
    }
    .be-search-item:hover {
        background: rgba(59, 130, 246, 0.14);
    }
    .be-summary-box {
        background: rgba(15, 23, 42, 0.7);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 14px;
        margin-top: 14px;
    }
    .be-summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 13px;
        padding: 4px 0;
    }
    .be-modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(2, 6, 23, 0.78);
        backdrop-filter: blur(6px);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        padding: 16px;
    }
    .be-modal-overlay.show { display: flex; }
    .be-modal {
        background: #0f172a;
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 18px;
        width: 100%;
        max-width: 540px;
        padding: 24px;
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.7);
        max-height: 92vh;
        overflow-y: auto;
    }
</style>

<div class="page-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
    <div>
        <h1 class="page-title">{{ $campaign->exists ? 'Edit Bulk Email Draft' : 'Compose Bulk Email' }}</h1>
        <p class="page-subtitle">Create rich emails with formatted text and images, target users, and track delivery.</p>
    </div>
    <a href="{{ route('admin.bulk-emails.index') }}" class="btn btn-secondary btn-action" style="height: 38px; padding: 0 16px; border-radius: 8px; display: inline-flex; align-items: center; gap: 7px; text-decoration: none; background: rgba(255,255,255,0.05); border: 1px solid var(--border-color); color: #e2e8f0;">
        <i class="fa-solid fa-arrow-left"></i> All Campaigns
    </a>
</div>

@if($errors->any())
    <div style="background: rgba(239,68,68,0.12); border: 1px solid rgba(239,68,68,0.35); color: #fca5a5; border-radius: 12px; padding: 14px 18px; margin-bottom: 18px; font-size: 13.5px;">
        <strong>Please fix the following:</strong>
        <ul style="margin: 6px 0 0 18px;">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form id="bulkEmailForm"
      action="{{ $campaign->exists ? route('admin.bulk-emails.update', $campaign->id) : route('admin.bulk-emails.store') }}"
      method="POST"
      enctype="multipart/form-data">
    @csrf
    @if($campaign->exists)
        @method('PUT')
    @endif
    <input type="hidden" name="action" id="beActionInput" value="send">
    <input type="hidden" name="audience_type" id="beAudienceTypeInput" value="{{ $audienceType }}">
    <input type="hidden" name="uploaded_banner_path" id="beUploadedBannerPath" value="{{ old('uploaded_banner_path', $campaign->banner_image) }}">
    <textarea name="body_html" id="beBodyHtmlInput" hidden>{{ old('body_html', $campaign->body_html) }}</textarea>
    <div id="beSelectedIdsContainer">
        @foreach($selectedIds as $sid)
            <input type="hidden" name="selected_ids[]" value="{{ $sid }}">
        @endforeach
    </div>
    <div id="beExcludedEmailsContainer">
        @foreach($excludedEmails as $exEmail)
            <input type="hidden" name="excluded_emails[]" value="{{ $exEmail }}">
        @endforeach
    </div>

    <div class="be-grid">
        <!-- LEFT COLUMN: EMAIL CONTENT -->
        <div>
            <div class="be-card">
                <h3 class="be-card-title"><i class="fa-solid fa-heading"></i> Subject &amp; Preheader</h3>

                <div style="margin-bottom: 14px;">
                    <label class="be-label" for="beSubject">Email Subject <small>required &bull; supports @{{first_name}}</small></label>
                    <input type="text" name="subject" id="beSubject" class="be-input" maxlength="255" required
                           value="{{ old('subject', $campaign->subject) }}"
                           placeholder="e.g. Important Update for @{{first_name}} — New Laws Added on Lawsforum">
                </div>

                <div>
                    <label class="be-label" for="bePreviewText">Inbox Preview Text <small>optional preheader shown next to subject in Gmail/Outlook</small></label>
                    <input type="text" name="preview_text" id="bePreviewText" class="be-input" maxlength="255"
                           value="{{ old('preview_text', $campaign->preview_text) }}"
                           placeholder="Short summary line visible before opening the email...">
                </div>
            </div>

            <div class="be-card">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                    <h3 class="be-card-title" style="margin: 0;"><i class="fa-regular fa-image"></i> Header Banner Image <small style="text-transform: none; font-weight: 500;">(Optional)</small></h3>
                    <span id="beBannerUploadingBadge" style="display: none; font-size: 12px; color: #34d399; font-weight: 600;">
                        <i class="fa-solid fa-spinner fa-spin"></i> Optimizing &amp; uploading...
                    </span>
                </div>
                <input type="hidden" name="remove_banner" id="beRemoveBannerInput" value="0">
                <div id="beBannerPreviewWrap" style="position: relative; margin-bottom: 12px; {{ $campaign->bannerUrl() ? '' : 'display: none;' }}">
                    <img id="beBannerPreview" class="be-banner-preview"
                         src="{{ $campaign->bannerUrl() }}"
                         alt="Banner preview"
                         style="margin-bottom: 8px;">
                    <button type="button" id="beDeleteBannerIconBtn" title="Delete header banner image" aria-label="Delete header banner image"
                            style="position: absolute; top: 10px; right: 10px; width: 32px; height: 32px; border-radius: 8px; background: rgba(15, 23, 42, 0.85); border: 1px solid rgba(239, 68, 68, 0.55); color: #fca5a5; display: inline-flex; align-items: center; justify-content: center; cursor: pointer;">
                        <i class="fa-solid fa-trash-can"></i>
                    </button>
                    <div style="display: flex; justify-content: flex-end;">
                        <button type="button" id="beDeleteBannerBtn" class="btn btn-secondary btn-action"
                                style="height: 32px; padding: 0 12px; border-radius: 8px; font-size: 12px; font-weight: 600; background: rgba(239, 68, 68, 0.14); color: #fca5a5; border: 1px solid rgba(239, 68, 68, 0.35); cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                            <i class="fa-solid fa-trash-can"></i> Delete Banner Image
                        </button>
                    </div>
                </div>

                <div class="be-banner-zone">
                    <input type="file" name="banner_image" id="beBannerInput" accept="image/jpeg,image/png,image/webp,image/gif">
                    <i class="fa-solid fa-cloud-arrow-up" style="font-size: 22px; color: #60a5fa;"></i>
                    <div style="font-size: 13px; font-weight: 600; color: #f1f5f9; margin-top: 6px;" id="beBannerLabel">
                        {{ $campaign->bannerUrl() ? 'Replace header banner image' : 'Upload a header banner image' }}
                    </div>
                    <div style="font-size: 11.5px; color: var(--text-secondary); margin-top: 2px;">
                        JPG, PNG, WEBP, GIF &bull; Max 4MB &bull; Displayed full-width at the top of the email
                    </div>
                </div>
            </div>

            <div class="be-card">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; margin-bottom: 10px;">
                    <h3 class="be-card-title" style="margin: 0;"><i class="fa-solid fa-align-left"></i> Email Content (Text &amp; Inline Images)</h3>
                    <span id="beUploadingBadge" style="display: none; font-size: 12px; color: #34d399; font-weight: 600;">
                        <i class="fa-solid fa-spinner fa-spin"></i> Uploading image...
                    </span>
                </div>

                <div class="be-merge-bar">
                    <span style="font-size: 11.5px; color: var(--text-secondary); font-weight: 600;">Insert Personalization:</span>
                    <button type="button" class="be-merge-pill" data-merge="@{{first_name}}">@{{first_name}}</button>
                    <button type="button" class="be-merge-pill" data-merge="@{{full_name}}">@{{full_name}}</button>
                    <button type="button" class="be-merge-pill" data-merge="@{{email}}">@{{email}}</button>
                    <button type="button" class="be-merge-pill" data-merge="@{{country}}">@{{country}}</button>
                </div>

                <div class="be-editor-wrap">
                    <div id="beEditor"></div>
                    <div class="be-editor-footer">
                        <span><i class="fa-solid fa-font"></i> <strong id="beWordCount">0</strong> words</span>
                        <span><i class="fa-regular fa-image"></i> Click the image icon in the toolbar, drag-drop, or paste an image to insert inline images.</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN: AUDIENCE, OPTIONS & ACTIONS -->
        <div>
            <div class="be-card">
                <h3 class="be-card-title"><i class="fa-solid fa-users"></i> Target Audience</h3>

                <div class="be-aud-tabs">
                    <button type="button" class="be-aud-tab {{ $audienceType === 'all' ? 'active' : '' }}" data-aud="all">
                        <i class="fa-solid fa-globe"></i><br>All Users
                    </button>
                    <button type="button" class="be-aud-tab {{ $audienceType === 'selected' ? 'active' : '' }}" data-aud="selected">
                        <i class="fa-solid fa-user-check"></i><br>Selected
                    </button>
                    <button type="button" class="be-aud-tab {{ $audienceType === 'segment' ? 'active' : '' }}" data-aud="segment">
                        <i class="fa-solid fa-filter"></i><br>Segment
                    </button>
                    <button type="button" class="be-aud-tab {{ $audienceType === 'custom' ? 'active' : '' }}" data-aud="custom">
                        <i class="fa-solid fa-envelope-open-text"></i><br>Custom Emails
                    </button>
                </div>

                <!-- Selected Users Panel -->
                <div id="bePanelSelected" style="{{ $audienceType === 'selected' ? '' : 'display:none;' }} margin-bottom: 14px;">
                    <label class="be-label" for="beUserSearch">Find &amp; Add Users</label>
                    <input type="text" id="beUserSearch" class="be-input" placeholder="Search by name or email...">
                    <div id="beUserSearchResults" class="be-search-results"></div>
                    <div id="beSelectedChips" class="be-chips"></div>
                </div>

                <!-- Filtered Segment Panel -->
                <div id="bePanelSegment" style="display: {{ $audienceType === 'segment' ? 'flex' : 'none' }}; flex-direction: column; gap: 10px; margin-bottom: 14px;">
                    <div>
                        <label class="be-label">Account Role</label>
                        <select name="user_type" id="segUserType" class="be-select be-seg-field">
                            <option value="">All Roles</option>
                            <option value="lawyer" {{ old('user_type', $filters['user_type'] ?? '') === 'lawyer' ? 'selected' : '' }}>Lawyers</option>
                            <option value="researcher" {{ old('user_type', $filters['user_type'] ?? '') === 'researcher' ? 'selected' : '' }}>Researchers</option>
                            <option value="student" {{ old('user_type', $filters['user_type'] ?? '') === 'student' ? 'selected' : '' }}>Students</option>
                            <option value="legacy" {{ old('user_type', $filters['user_type'] ?? '') === 'legacy' ? 'selected' : '' }}>Legacy (No Role)</option>
                        </select>
                    </div>
                    <div>
                        <label class="be-label">Subscription / Demo Status</label>
                        <select name="subscription_status" id="segSubStatus" class="be-select be-seg-field">
                            <option value="">All Statuses</option>
                            <option value="active" {{ old('subscription_status', $filters['subscription_status'] ?? '') === 'active' ? 'selected' : '' }}>Active Paid Subscription</option>
                            <option value="inactive" {{ old('subscription_status', $filters['subscription_status'] ?? '') === 'inactive' ? 'selected' : '' }}>Inactive / Expired Subscription</option>
                            <option value="demo_active" {{ old('subscription_status', $filters['subscription_status'] ?? '') === 'demo_active' ? 'selected' : '' }}>Active Demo</option>
                            <option value="demo_expired" {{ old('subscription_status', $filters['subscription_status'] ?? '') === 'demo_expired' ? 'selected' : '' }}>Expired Demo</option>
                        </select>
                    </div>
                    <div>
                        <label class="be-label">Email Confirmation</label>
                        <select name="verification_status" id="segVerifStatus" class="be-select be-seg-field">
                            <option value="">Any</option>
                            <option value="verified" {{ old('verification_status', $filters['verification_status'] ?? '') === 'verified' ? 'selected' : '' }}>Confirmed Only</option>
                            <option value="unverified" {{ old('verification_status', $filters['verification_status'] ?? '') === 'unverified' ? 'selected' : '' }}>Unconfirmed (Guest) Only</option>
                        </select>
                    </div>
                    <div>
                        <label class="be-label">Region / Continent</label>
                        <select name="region" id="segRegion" class="be-select be-seg-field">
                            <option value="">All Regions</option>
                            @foreach(['Ghana', 'Africa', 'Asia', 'Europe', 'North America', 'South America', 'Oceania', 'Others'] as $reg)
                                <option value="{{ $reg }}" {{ old('region', $filters['region'] ?? '') === $reg ? 'selected' : '' }}>{{ $reg }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="be-label">Specific Country</label>
                        <select name="country" id="segCountry" class="be-select be-seg-field">
                            <option value="">All Countries</option>
                            @foreach($countries as $continent => $list)
                                <optgroup label="{{ $continent }}">
                                    @foreach($list as $cName => $cCount)
                                        <option value="{{ $cName }}" {{ old('country', $filters['country'] ?? '') === $cName ? 'selected' : '' }}>
                                            {{ $cName }} ({{ $cCount }})
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </div>
                    <input type="hidden" name="quick_filter" id="segQuickFilter" value="{{ old('quick_filter', $filters['quick_filter'] ?? '') }}">
                    <div>
                        <label class="be-label">Search Keyword</label>
                        <input type="text" name="search" id="segSearch" class="be-input be-seg-field" value="{{ old('search', $filters['search'] ?? '') }}" placeholder="Name, email or phone...">
                    </div>
                </div>

                <!-- Custom External Emails Panel -->
                <div id="bePanelCustom" style="{{ $audienceType === 'custom' ? '' : 'display:none;' }} margin-bottom: 14px;">
                    <label class="be-label">Quick Add Recipient <small>optional name</small></label>
                    <div style="display: grid; grid-template-columns: 1fr 1.2fr auto; gap: 6px; margin-bottom: 10px;">
                        <input type="text" id="beQuickCustomName" class="be-input" placeholder="Name (optional)" style="padding: 8px 10px; font-size: 12.5px;">
                        <input type="email" id="beQuickCustomEmail" class="be-input" placeholder="email@domain.com" style="padding: 8px 10px; font-size: 12.5px;">
                        <button type="button" id="beQuickAddCustomBtn" class="btn btn-secondary btn-action" style="padding: 0 12px; border-radius: 9px; background: rgba(59,130,246,0.16); color: #93c5fd; border: 1px solid rgba(59,130,246,0.35); cursor: pointer; font-weight: 600; font-size: 12.5px; white-space: nowrap;">
                            + Add
                        </button>
                    </div>
                    <label class="be-label" for="beCustomRecipientsRaw">Email Addresses <small>one per line or comma-separated</small></label>
                    <textarea name="custom_recipients_raw" id="beCustomRecipientsRaw" class="be-input" rows="5" style="resize: vertical; line-height: 1.5; font-family: inherit;" placeholder="john@gmail.com&#10;Kwame Mensah &lt;kwame@lawfirm.com&gt;&#10;ama@example.org">{{ old('custom_recipients_raw', $filters['custom_recipients_raw'] ?? '') }}</textarea>
                    <div style="font-size: 11.5px; color: var(--text-secondary); line-height: 1.45; margin-top: 6px;">
                        Send to any registered or unregistered email address. Supports plain emails or <code>Name &lt;email@domain.com&gt;</code>.
                    </div>
                </div>

                <!-- Common Audience Toggles -->
                <div style="display: flex; flex-direction: column; gap: 8px; padding-top: 8px; border-top: 1px dashed var(--border-color);">
                    <div id="beExcludeAdminsWrap" style="{{ $audienceType === 'custom' ? 'display:none;' : '' }}">
                        <label style="display: flex; align-items: center; gap: 8px; font-size: 12.5px; color: #cbd5e1; cursor: pointer;">
                            <input type="hidden" name="exclude_admins" value="0">
                            <input type="checkbox" name="exclude_admins" id="beExcludeAdmins" value="1" {{ $excludeAdmins === '1' ? 'checked' : '' }} style="width: 15px; height: 15px;">
                            Exclude Admin accounts
                        </label>
                    </div>
                    <label style="display: flex; align-items: center; gap: 8px; font-size: 12.5px; color: #cbd5e1; cursor: pointer;" title="Leave unchecked so invalid/dummy addresses are logged as Rejected in your delivery report.">
                        <input type="hidden" name="skip_invalid" value="0">
                        <input type="checkbox" name="skip_invalid" id="beSkipInvalid" value="1" {{ $skipInvalid === '1' ? 'checked' : '' }} style="width: 15px; height: 15px;">
                        Skip flagged/invalid emails upfront
                    </label>
                </div>

                <!-- Exclude Specific Emails -->
                <div id="beExcludeEmailsSection" style="margin-top: 12px; padding-top: 12px; border-top: 1px dashed var(--border-color);">
                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px; margin-bottom: 6px;">
                        <label class="be-label" for="beExcludeSearch" style="margin: 0; display: inline-flex; align-items: center; gap: 6px;">
                            <span>Exclude Specific Emails</span>
                            <span id="beExcludedCountBadge" style="{{ count($excludedEmails) > 0 ? '' : 'display:none;' }} font-size: 10.5px; font-weight: 700; padding: 1px 7px; border-radius: 999px; background: rgba(239, 68, 68, 0.16); color: #fca5a5; border: 1px solid rgba(239, 68, 68, 0.32);">{{ count($excludedEmails) }}</span>
                        </label>
                        <button type="button" id="beClearExcludedBtn" style="{{ count($excludedEmails) > 0 ? '' : 'display:none;' }} background: transparent; border: none; color: #fca5a5; font-size: 11.5px; font-weight: 600; cursor: pointer; padding: 0;">
                            Clear all
                        </button>
                    </div>
                    <div style="display: flex; gap: 6px;">
                        <input type="text" id="beExcludeSearch" class="be-input" placeholder="Search user or type email to exclude..." style="flex: 1; padding: 8px 10px; font-size: 12.5px;">
                        <button type="button" id="beAddExcludeBtn" class="btn btn-secondary btn-action" style="padding: 0 12px; border-radius: 9px; background: rgba(239,68,68,0.14); color: #fca5a5; border: 1px solid rgba(239,68,68,0.35); cursor: pointer; font-weight: 600; font-size: 12.5px; white-space: nowrap;">
                            Exclude
                        </button>
                    </div>
                    <div id="beExcludeSearchResults" class="be-search-results"></div>
                    <div id="beExcludedChips" class="be-chips"></div>
                    <div style="font-size: 11px; color: var(--text-secondary); margin-top: 5px; line-height: 1.4;">
                        Pick registered users or paste/type any email(s) to exclude from this campaign.
                    </div>
                </div>

                <!-- Live Audience Summary -->
                <div class="be-summary-box">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                        <span style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: #60a5fa;">Audience Summary</span>
                        <span id="beAudLoading" style="display: none; font-size: 11px; color: var(--text-secondary);"><i class="fa-solid fa-spinner fa-spin"></i> Updating...</span>
                    </div>
                    <div class="be-summary-row">
                        <span style="color: var(--text-secondary);">Matched Recipients</span>
                        <strong id="beSumTotal" style="color: #fff;">{{ number_format($initialPreview['total_matched']) }}</strong>
                    </div>
                    <div class="be-summary-row">
                        <span style="color: var(--text-secondary);">Valid Deliverables</span>
                        <strong id="beSumValid" style="color: #34d399;">{{ number_format($initialPreview['valid_count']) }}</strong>
                    </div>
                    <div class="be-summary-row">
                        <span style="color: var(--text-secondary);">Flagged (Will Reject)</span>
                        <strong id="beSumFlagged" style="color: {{ $initialPreview['flagged_count'] > 0 ? '#f87171' : '#94a3b8' }};">{{ number_format($initialPreview['flagged_count']) }}</strong>
                    </div>
                    <div class="be-summary-row" id="beDupRow" style="{{ $initialPreview['duplicate_count'] > 0 ? '' : 'display:none;' }}">
                        <span style="color: var(--text-secondary);">Duplicates Deduplicated</span>
                        <strong id="beSumDuplicates" style="color: #fbbf24;">{{ number_format($initialPreview['duplicate_count']) }}</strong>
                    </div>
                    <div class="be-summary-row" id="beExcludedSummaryRow" style="{{ ($initialPreview['excluded_count'] ?? 0) > 0 ? '' : 'display:none;' }}">
                        <span style="color: var(--text-secondary);">Excluded Emails</span>
                        <strong id="beSumExcluded" style="color: #fca5a5;">{{ number_format($initialPreview['excluded_count'] ?? 0) }}</strong>
                    </div>
                    <div id="beSampleBox" style="margin-top: 8px; padding-top: 8px; border-top: 1px dashed var(--border-color); font-size: 11.5px; color: var(--text-secondary);">
                        @if(count($initialPreview['sample']) > 0)
                            <div style="margin-bottom: 4px; font-weight: 600; color: #cbd5e1;">Sample Recipients:</div>
                            @foreach($initialPreview['sample'] as $sp)
                                <div style="display: flex; justify-content: space-between; gap: 6px; white-space: nowrap; overflow: hidden;">
                                    <span style="overflow: hidden; text-overflow: ellipsis;">{{ $sp['email'] }}</span>
                                    <span style="color: {{ $sp['is_flagged'] ? '#f87171' : '#34d399' }};">{{ $sp['is_flagged'] ? 'Flagged' : 'OK' }}</span>
                                </div>
                            @endforeach
                        @else
                            <span>No recipients matched yet.</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Image Delivery Mode -->
            <div class="be-card">
                <h3 class="be-card-title"><i class="fa-solid fa-images"></i> Image Delivery Option</h3>
                <label style="display: flex; align-items: flex-start; gap: 10px; cursor: pointer;">
                    <input type="hidden" name="embed_images" value="0">
                    <input type="checkbox" name="embed_images" id="beEmbedImages" value="1" {{ $embedImages === '1' ? 'checked' : '' }} style="margin-top: 3px; width: 16px; height: 16px; flex-shrink: 0;">
                    <div>
                        <div style="font-size: 13px; font-weight: 600; color: #f1f5f9;">Embed uploaded images directly inside email (CID)</div>
                        <div style="font-size: 11.5px; color: var(--text-secondary); line-height: 1.45; margin-top: 3px;">
                            Recommended for localhost/Mailtrap testing so images display without a public domain. Leave unchecked on live HTTPS for faster large-scale delivery.
                        </div>
                    </div>
                </label>
            </div>

            <!-- Daily Sending Quota -->
            <div class="be-card">
                <h3 class="be-card-title"><i class="fa-solid fa-gauge-high"></i> Daily Sending Limit (Quota)</h3>
                <div style="margin-bottom: 12px;">
                    <label class="be-label" for="beDailyLimit">Max Emails Per Day (0 = Unlimited)</label>
                    <input type="number" name="daily_limit" id="beDailyLimit" class="be-input" min="0" max="10000" value="{{ $dailyLimitValue }}" style="width: 100%; font-weight: 700;">
                    <div style="font-size: 11.5px; color: var(--text-secondary); line-height: 1.45; margin-top: 5px;">
                        Your Hostinger mailbox allows <strong>100 emails/day</strong>. Set e.g. <strong>85–100</strong> to reserve room for order/transactional emails while large campaigns automatically continue the next day.
                    </div>
                </div>
                <label style="display: flex; align-items: flex-start; gap: 10px; cursor: pointer;">
                    <input type="hidden" name="auto_continue_daily" value="0">
                    <input type="checkbox" name="auto_continue_daily" id="beAutoContinueDaily" value="1" {{ $autoContinueDaily === '1' ? 'checked' : '' }} style="margin-top: 3px; width: 16px; height: 16px; flex-shrink: 0;">
                    <div>
                        <div style="font-size: 13px; font-weight: 600; color: #f1f5f9;">Auto-continue daily until all emails are sent</div>
                        <div style="font-size: 11.5px; color: var(--text-secondary); line-height: 1.4; margin-top: 2px;">
                            Pauses when today's quota is reached and resumes the following day automatically.
                        </div>
                    </div>
                </label>
            </div>

            <!-- Send Test Email -->
            <div class="be-card">
                <h3 class="be-card-title"><i class="fa-solid fa-vial"></i> Send Test Email</h3>
                <div style="display: flex; gap: 8px;">
                    <input type="email" id="beTestEmail" class="be-input" value="{{ auth()->user()->email }}" placeholder="test@example.com" style="flex: 1;">
                    <button type="button" id="beSendTestBtn" class="btn btn-secondary btn-action" style="padding: 0 14px; border-radius: 10px; background: rgba(59,130,246,0.16); color: #93c5fd; border: 1px solid rgba(59,130,246,0.35); cursor: pointer; white-space: nowrap; font-weight: 600;">
                        Send Test
                    </button>
                </div>
                <div id="beTestResult" style="margin-top: 8px; font-size: 12px; display: none;"></div>
            </div>

            <!-- Actions Card -->
            <div class="be-card">
                <h3 class="be-card-title"><i class="fa-solid fa-rocket"></i> Launch Campaign</h3>
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <button type="button" id="beOpenSendModalBtn" class="btn btn-primary btn-action" style="height: 44px; border-radius: 10px; font-size: 14px; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px;">
                        <i class="fa-solid fa-paper-plane"></i> Send Bulk Email
                    </button>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                        <button type="button" id="bePreviewBtn" class="btn btn-secondary btn-action" style="height: 38px; border-radius: 9px; background: rgba(255,255,255,0.06); border: 1px solid var(--border-color); color: #e2e8f0; cursor: pointer; font-size: 13px;">
                            <i class="fa-regular fa-eye"></i> Preview
                        </button>
                        <button type="button" id="beDraftBtn" class="btn btn-secondary btn-action" style="height: 38px; border-radius: 9px; background: rgba(255,255,255,0.06); border: 1px solid var(--border-color); color: #e2e8f0; cursor: pointer; font-size: 13px;">
                            <i class="fa-regular fa-floppy-disk"></i> Save Draft
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Preview Modal -->
<div id="bePreviewModal" class="be-modal-overlay">
    <div class="be-modal" style="max-width: 740px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; gap: 10px; flex-wrap: wrap;">
            <div>
                <h3 style="margin: 0; font-size: 17px; color: #fff;">Email Preview</h3>
                <div id="bePreviewSubject" style="font-size: 12.5px; color: var(--text-secondary); margin-top: 2px;"></div>
                <div id="bePreviewRecipient" style="font-size: 11.5px; color: #34d399; margin-top: 2px;"></div>
            </div>
            <div style="display: flex; gap: 8px; align-items: center;">
                <button type="button" class="btn btn-secondary btn-action be-viewport-btn" data-width="100%" style="padding: 5px 12px; font-size: 12px; border-radius: 7px;">Desktop</button>
                <button type="button" class="btn btn-secondary btn-action be-viewport-btn" data-width="375px" style="padding: 5px 12px; font-size: 12px; border-radius: 7px;">Mobile</button>
                <button type="button" id="beClosePreviewBtn" style="background: transparent; border: none; color: #94a3b8; font-size: 22px; cursor: pointer; margin-left: 6px;">&times;</button>
            </div>
        </div>
        <div style="background: #e2e8f0; border-radius: 12px; padding: 10px; display: flex; justify-content: center;">
            <iframe id="bePreviewFrame" style="width: 100%; height: 520px; border: none; border-radius: 8px; background: #f1f5f9;"></iframe>
        </div>
    </div>
</div>

<!-- Confirm Send Modal -->
<div id="beSendModal" class="be-modal-overlay">
    <div class="be-modal">
        <h3 style="margin: 0 0 8px; font-size: 19px; color: #fff;">
            <i class="fa-solid fa-paper-plane" style="color: #60a5fa;"></i> Confirm Bulk Email Dispatch
        </h3>
        <p style="font-size: 13.5px; color: var(--text-secondary); margin: 0 0 16px; line-height: 1.5;">
            Emails will be dispatched in live batches with real-time delivery and rejection tracking. You can pause or resume anytime on the next screen.
        </p>

        <div style="background: rgba(255,255,255,0.03); border: 1px solid var(--border-color); border-radius: 12px; padding: 14px; font-size: 13px; margin-bottom: 18px;">
            <div style="display: flex; justify-content: space-between; padding: 4px 0;">
                <span style="color: var(--text-secondary);">Subject:</span>
                <strong id="beConfirmSubject" style="color: #fff; text-align: right; max-width: 70%;">—</strong>
            </div>
            <div style="display: flex; justify-content: space-between; padding: 4px 0;">
                <span style="color: var(--text-secondary);">Matched Recipients:</span>
                <strong id="beConfirmTotal" style="color: #fff;">0</strong>
            </div>
            <div style="display: flex; justify-content: space-between; padding: 4px 0;">
                <span style="color: var(--text-secondary);">Valid Emails:</span>
                <strong id="beConfirmValid" style="color: #34d399;">0</strong>
            </div>
            <div style="display: flex; justify-content: space-between; padding: 4px 0;">
                <span style="color: var(--text-secondary);">Flagged (Will Report Rejected):</span>
                <strong id="beConfirmFlagged" style="color: #f87171;">0</strong>
            </div>
            <div id="beConfirmExcludedRow" style="display: none; justify-content: space-between; padding: 4px 0;">
                <span style="color: var(--text-secondary);">Excluded Emails:</span>
                <strong id="beConfirmExcluded" style="color: #fca5a5;">0</strong>
            </div>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 10px;">
            <button type="button" id="beCancelSendBtn" class="btn btn-secondary btn-action" style="padding: 8px 16px; border-radius: 8px;">Cancel</button>
            <button type="button" id="beConfirmSendBtn" class="btn btn-primary btn-action" style="padding: 8px 18px; border-radius: 8px; font-weight: 700;">
                <i class="fa-solid fa-rocket"></i> Launch &amp; Start Sending
            </button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/quill/1.3.7/quill.min.js"></script>
<script>
(function () {
    const csrf = @json(csrf_token());
    const uploadUrl = @json(route('admin.bulk-emails.upload-image'));
    const deleteImageUrl = @json(route('admin.bulk-emails.delete-image'));
    const previewAudUrl = @json(route('admin.bulk-emails.preview-audience'));
    const searchUsersUrl = @json(route('admin.bulk-emails.search-users'));
    const previewEmailUrl = @json(route('admin.bulk-emails.preview-email'));
    const sendTestUrl = @json(route('admin.bulk-emails.send-test'));
    const existingBannerPath = @json($campaign->banner_image);

    const form = document.getElementById('bulkEmailForm');
    const subjectInput = document.getElementById('beSubject');
    const previewTextInput = document.getElementById('bePreviewText');
    const bodyField = document.getElementById('beBodyHtmlInput');
    const actionField = document.getElementById('beActionInput');
    const audienceTypeInput = document.getElementById('beAudienceTypeInput');
    const uploadingBadge = document.getElementById('beUploadingBadge');

    // Initialize selected users map from server
    const selectedUsers = new Map();
    @foreach($preselectedUsers as $pu)
        selectedUsers.set({{ (int) $pu->id }}, {
            id: {{ (int) $pu->id }},
            name: @json(trim(($pu->name ?? '') . ' ' . ($pu->lname ?? '')) ?: ('User #' . $pu->id)),
            email: @json($pu->email ?: '(no email)')
        });
    @endforeach

    // Initialize excluded emails map from server
    const excludedEmails = new Map();
    const initialExcludedNames = @json($excludedEmailNames);
    @foreach($excludedEmails as $exEmail)
        excludedEmails.set(@json($exEmail), {
            email: @json($exEmail),
            name: initialExcludedNames[@json($exEmail)] || ''
        });
    @endforeach

    // 1. Quill Editor
    const quill = new Quill('#beEditor', {
        theme: 'snow',
        placeholder: 'Write your announcement or newsletter here... Add headings, lists, links, and inline images.',
        modules: {
            toolbar: {
                container: [
                    [{ header: [1, 2, 3, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ color: [] }, { background: [] }],
                    [{ list: 'ordered' }, { list: 'bullet' }],
                    [{ align: [] }],
                    ['blockquote', 'link', 'image'],
                    ['clean']
                ],
                handlers: { image: toolbarImageHandler }
            }
        }
    });

    if (bodyField.value.trim() !== '') {
        quill.root.innerHTML = bodyField.value;
    }

    function updateWordCount() {
        const text = quill.getText().replace(/\s+/g, ' ').trim();
        const words = text ? text.split(' ').length : 0;
        document.getElementById('beWordCount').textContent = words.toLocaleString();
    }
    quill.on('text-change', updateWordCount);
    updateWordCount();

    const uploadedBannerInput = document.getElementById('beUploadedBannerPath');
    const bannerUploadingBadge = document.getElementById('beBannerUploadingBadge');
    let isBannerUploading = false;

    function compressImageBeforeUpload(file) {
        return new Promise((resolve) => {
            if (!file || file.type === 'image/gif' || !file.type.startsWith('image/')) {
                resolve(file);
                return;
            }
            const reader = new FileReader();
            reader.onerror = () => resolve(file);
            reader.onload = function (ev) {
                const img = new Image();
                img.onerror = () => resolve(file);
                img.onload = function () {
                    const maxW = 1200;
                    if (img.width <= maxW && file.size <= 450 * 1024) {
                        resolve(file);
                        return;
                    }
                    const scale = img.width > maxW ? (maxW / img.width) : 1;
                    const w = Math.max(1, Math.round(img.width * scale));
                    const h = Math.max(1, Math.round(img.height * scale));
                    const canvas = document.createElement('canvas');
                    canvas.width = w;
                    canvas.height = h;
                    const ctx = canvas.getContext('2d');
                    if (!ctx) { resolve(file); return; }
                    ctx.drawImage(img, 0, 0, w, h);

                    const outType = file.type === 'image/webp' ? 'image/webp' : 'image/jpeg';
                    const outExt = outType === 'image/webp' ? 'webp' : 'jpg';
                    canvas.toBlob((blob) => {
                        if (!blob || blob.size >= file.size) {
                            resolve(file);
                            return;
                        }
                        const baseName = (file.name || 'image').replace(/\.[^.]+$/, '');
                        resolve(new File([blob], baseName + '.' + outExt, { type: outType }));
                    }, outType, 0.84);
                };
                img.src = ev.target.result;
            };
            reader.readAsDataURL(file);
        });
    }

    async function uploadInlineImage(file) {
        if (!file || !file.type.startsWith('image/')) return;
        if (file.size > 4 * 1024 * 1024) {
            alert('Images must be smaller than 4MB.');
            return;
        }
        uploadingBadge.style.display = 'inline';
        try {
            const prepared = await compressImageBeforeUpload(file);
            const fd = new FormData();
            fd.append('image', prepared);

            const r = await fetch(uploadUrl, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                body: fd,
                credentials: 'same-origin'
            });
            if (!r.ok) throw new Error('Upload failed');
            const res = await r.json();
            const range = quill.getSelection(true);
            quill.insertEmbed(range ? range.index : quill.getLength(), 'image', res.url, 'user');
        } catch (err) {
            alert('Could not upload image. Please use JPG, PNG, WEBP or GIF under 4MB.');
        } finally {
            uploadingBadge.style.display = 'none';
        }
    }

    function toolbarImageHandler() {
        const input = document.createElement('input');
        input.type = 'file';
        input.accept = 'image/jpeg,image/png,image/webp,image/gif';
        input.onchange = () => {
            if (input.files && input.files[0]) uploadInlineImage(input.files[0]);
        };
        input.click();
    }

    // Paste & Drop image interception so images upload to server instead of base64
    quill.root.addEventListener('paste', function (e) {
        const items = e.clipboardData && e.clipboardData.items ? Array.from(e.clipboardData.items) : [];
        const imgItem = items.find(i => i.type && i.type.startsWith('image/'));
        if (imgItem) {
            e.preventDefault();
            uploadInlineImage(imgItem.getAsFile());
        }
    });
    quill.root.addEventListener('drop', function (e) {
        const files = e.dataTransfer && e.dataTransfer.files ? Array.from(e.dataTransfer.files) : [];
        const imgFile = files.find(f => f.type && f.type.startsWith('image/'));
        if (imgFile) {
            e.preventDefault();
            uploadInlineImage(imgFile);
        }
    });

    // Merge tags
    document.querySelectorAll('.be-merge-pill').forEach(btn => {
        btn.addEventListener('click', function () {
            const token = this.getAttribute('data-merge');
            const range = quill.getSelection(true);
            const idx = range ? range.index : quill.getLength();
            quill.insertText(idx, token, 'user');
            quill.setSelection(idx + token.length, 0);
        });
    });

    // 2. Banner Image Instant Pre-Upload + Delete + Preview
    const bannerInput = document.getElementById('beBannerInput');
    const bannerPreviewWrap = document.getElementById('beBannerPreviewWrap');
    const bannerPreview = document.getElementById('beBannerPreview');
    const removeBannerInput = document.getElementById('beRemoveBannerInput');
    const deleteBannerBtn = document.getElementById('beDeleteBannerBtn');
    const deleteBannerIconBtn = document.getElementById('beDeleteBannerIconBtn');
    let freshUploadedBannerPath = '';

    function handleDeleteBanner() {
        const pathToDelete = freshUploadedBannerPath;
        freshUploadedBannerPath = '';
        uploadedBannerInput.value = '';
        bannerInput.value = '';
        removeBannerInput.value = '1';
        bannerPreviewWrap.style.display = 'none';
        bannerPreview.removeAttribute('src');
        document.getElementById('beBannerLabel').textContent = 'Upload a header banner image';

        if (pathToDelete) {
            fetch(deleteImageUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ path: pathToDelete }),
                credentials: 'same-origin'
            }).catch(() => {});
        }
    }

    if (deleteBannerBtn) deleteBannerBtn.addEventListener('click', handleDeleteBanner);
    if (deleteBannerIconBtn) deleteBannerIconBtn.addEventListener('click', handleDeleteBanner);

    bannerInput.addEventListener('change', async function () {
        const file = this.files[0];
        if (!file) return;
        if (file.size > 4 * 1024 * 1024) {
            alert('Banner image must be smaller than 4MB.');
            this.value = '';
            return;
        }
        const reader = new FileReader();
        reader.onload = e => {
            bannerPreview.src = e.target.result;
            bannerPreviewWrap.style.display = 'block';
        };
        reader.readAsDataURL(file);
        document.getElementById('beBannerLabel').textContent = 'Replace header banner image';
        removeBannerInput.value = '0';

        // Pre-compress and upload immediately so clicking Send/Draft is instant
        const prevFresh = freshUploadedBannerPath;
        isBannerUploading = true;
        bannerUploadingBadge.style.display = 'inline';
        try {
            const prepared = await compressImageBeforeUpload(file);
            const fd = new FormData();
            fd.append('image', prepared);
            const r = await fetch(uploadUrl, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                body: fd,
                credentials: 'same-origin'
            });
            if (r.ok) {
                const res = await r.json();
                uploadedBannerInput.value = res.path || '';
                freshUploadedBannerPath = res.path || '';
                if (res.url) bannerPreview.src = res.url;
                // Clear file input so the form submit doesn't re-upload the image
                bannerInput.value = '';
                // Clean up previously replaced fresh upload if any
                if (prevFresh && prevFresh !== freshUploadedBannerPath) {
                    fetch(deleteImageUrl, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                        body: JSON.stringify({ path: prevFresh }),
                        credentials: 'same-origin'
                    }).catch(() => {});
                }
            }
        } catch (err) {
            // Keep file in input as fallback if background upload fails
        } finally {
            isBannerUploading = false;
            bannerUploadingBadge.style.display = 'none';
        }
    });

    // 3. Audience Tabs & Live Summary
    let latestAudienceData = @json($initialPreview);
    const audTabs = document.querySelectorAll('.be-aud-tab');
    const panelSelected = document.getElementById('bePanelSelected');
    const panelSegment = document.getElementById('bePanelSegment');
    const panelCustom = document.getElementById('bePanelCustom');
    const excludeAdminsWrap = document.getElementById('beExcludeAdminsWrap');
    const customRecipientsRaw = document.getElementById('beCustomRecipientsRaw');
    const quickCustomName = document.getElementById('beQuickCustomName');
    const quickCustomEmail = document.getElementById('beQuickCustomEmail');
    const quickAddCustomBtn = document.getElementById('beQuickAddCustomBtn');

    function syncSelectedInputsAndChips() {
        const hiddenContainer = document.getElementById('beSelectedIdsContainer');
        const chipsBox = document.getElementById('beSelectedChips');
        hiddenContainer.innerHTML = '';
        chipsBox.innerHTML = '';

        selectedUsers.forEach((u, id) => {
            const inp = document.createElement('input');
            inp.type = 'hidden';
            inp.name = 'selected_ids[]';
            inp.value = id;
            hiddenContainer.appendChild(inp);

            const chip = document.createElement('span');
            chip.className = 'be-chip';
            chip.innerHTML = `<span>${escapeHtml(u.name)} &lt;${escapeHtml(u.email)}&gt;</span>`;
            const rmBtn = document.createElement('button');
            rmBtn.type = 'button';
            rmBtn.innerHTML = '&times;';
            rmBtn.onclick = () => {
                selectedUsers.delete(id);
                syncSelectedInputsAndChips();
                refreshAudienceSummary();
            };
            chip.appendChild(rmBtn);
            chipsBox.appendChild(chip);
        });
    }

    function refreshAudienceSummary() {
        const loading = document.getElementById('beAudLoading');
        loading.style.display = 'inline';

        const fd = new FormData(form);
        fd.delete('banner_image');
        fd.delete('body_html');
        fetch(previewAudUrl, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
            body: fd,
            credentials: 'same-origin'
        })
        .then(r => r.json())
        .then(data => {
            latestAudienceData = data;
            document.getElementById('beSumTotal').textContent = Number(data.total_matched || 0).toLocaleString();
            document.getElementById('beSumValid').textContent = Number(data.valid_count || 0).toLocaleString();
            const flaggedEl = document.getElementById('beSumFlagged');
            flaggedEl.textContent = Number(data.flagged_count || 0).toLocaleString();
            flaggedEl.style.color = data.flagged_count > 0 ? '#f87171' : '#94a3b8';

            const dupRow = document.getElementById('beDupRow');
            if (data.duplicate_count > 0) {
                dupRow.style.display = 'flex';
                document.getElementById('beSumDuplicates').textContent = Number(data.duplicate_count).toLocaleString();
            } else {
                dupRow.style.display = 'none';
            }

            const exRow = document.getElementById('beExcludedSummaryRow');
            if (exRow) {
                const exCount = Number(data.excluded_count || excludedEmails.size || 0);
                if (exCount > 0) {
                    exRow.style.display = 'flex';
                    document.getElementById('beSumExcluded').textContent = exCount.toLocaleString();
                } else {
                    exRow.style.display = 'none';
                }
            }

            const sampleBox = document.getElementById('beSampleBox');
            if (data.sample && data.sample.length > 0) {
                let html = '<div style="margin-bottom: 4px; font-weight: 600; color: #cbd5e1;">Sample Recipients:</div>';
                data.sample.forEach(s => {
                    html += `<div style="display:flex;justify-content:space-between;gap:6px;white-space:nowrap;overflow:hidden;">
                        <span style="overflow:hidden;text-overflow:ellipsis;">${escapeHtml(s.email)}</span>
                        <span style="color:${s.is_flagged ? '#f87171' : '#34d399'};">${s.is_flagged ? 'Flagged' : 'OK'}</span>
                    </div>`;
                });
                sampleBox.innerHTML = html;
            } else {
                sampleBox.innerHTML = '<span>No recipients matched yet.</span>';
            }
        })
        .catch(() => {})
        .finally(() => { loading.style.display = 'none'; });
    }

    function switchAudienceMode(mode) {
        audienceTypeInput.value = mode;
        audTabs.forEach(t => t.classList.toggle('active', t.getAttribute('data-aud') === mode));
        panelSelected.style.display = mode === 'selected' ? 'block' : 'none';
        panelSegment.style.display = mode === 'segment' ? 'flex' : 'none';
        panelCustom.style.display = mode === 'custom' ? 'block' : 'none';
        if (excludeAdminsWrap) {
            excludeAdminsWrap.style.display = mode === 'custom' ? 'none' : '';
        }
        document.getElementById('beExcludeAdmins').checked = (mode !== 'selected' && mode !== 'custom');
        refreshAudienceSummary();
    }

    function appendCustomRecipientLine(name, email) {
        const cleanEmail = String(email || '').trim();
        const cleanName = String(name || '').trim();
        if (!cleanEmail) return;
        const entry = cleanName ? `${cleanName} <${cleanEmail}>` : cleanEmail;
        const current = customRecipientsRaw.value.trim();
        customRecipientsRaw.value = current ? `${current}\n${entry}` : entry;
    }

    audTabs.forEach(tab => {
        tab.addEventListener('click', function () {
            switchAudienceMode(this.getAttribute('data-aud'));
        });
    });

    if (quickAddCustomBtn) {
        quickAddCustomBtn.addEventListener('click', function () {
            const emailVal = quickCustomEmail.value.trim();
            if (!emailVal) {
                alert('Please enter an email address to add.');
                quickCustomEmail.focus();
                return;
            }
            appendCustomRecipientLine(quickCustomName.value, emailVal);
            quickCustomName.value = '';
            quickCustomEmail.value = '';
            quickCustomEmail.focus();
            refreshAudienceSummary();
        });
    }

    if (quickCustomEmail) {
        quickCustomEmail.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                quickAddCustomBtn.click();
            }
        });
    }

    let customTimer;
    if (customRecipientsRaw) {
        customRecipientsRaw.addEventListener('input', () => {
            clearTimeout(customTimer);
            customTimer = setTimeout(refreshAudienceSummary, 350);
        });
        customRecipientsRaw.addEventListener('change', refreshAudienceSummary);
    }

    let segTimer;
    document.querySelectorAll('.be-seg-field').forEach(el => {
        el.addEventListener('change', () => refreshAudienceSummary());
        el.addEventListener('input', () => {
            clearTimeout(segTimer);
            segTimer = setTimeout(refreshAudienceSummary, 350);
        });
    });
    document.getElementById('beExcludeAdmins').addEventListener('change', refreshAudienceSummary);
    document.getElementById('beSkipInvalid').addEventListener('change', refreshAudienceSummary);

    // User Search Picker
    const userSearchInput = document.getElementById('beUserSearch');
    const userSearchResults = document.getElementById('beUserSearchResults');
    let userSearchTimer;

    userSearchInput.addEventListener('input', function () {
        clearTimeout(userSearchTimer);
        const q = this.value.trim();
        if (q.length < 1) {
            userSearchResults.style.display = 'none';
            return;
        }
        userSearchTimer = setTimeout(() => {
            fetch(`${searchUsersUrl}?q=${encodeURIComponent(q)}`, { headers: { 'Accept': 'application/json' } })
                .then(r => r.json())
                .then(data => {
                    if (!data.users || data.users.length === 0) {
                        userSearchResults.innerHTML = '';
                        const emptyMsg = document.createElement('div');
                        emptyMsg.style.cssText = 'padding:10px;color:#94a3b8;font-size:12px;';
                        emptyMsg.textContent = 'No registered users found';
                        userSearchResults.appendChild(emptyMsg);

                        if (q.includes('@')) {
                            const extRow = document.createElement('div');
                            extRow.className = 'be-search-item';
                            extRow.innerHTML = `<div><strong style="color:#c4b5fd;">Add "${escapeHtml(q)}" as external email</strong><div style="color:#94a3b8;font-size:11px;">Switch to Custom Emails and add recipient</div></div>
                                <span style="font-size:11px;color:#34d399;">+ Use Custom</span>`;
                            extRow.onclick = () => {
                                appendCustomRecipientLine('', q);
                                userSearchResults.style.display = 'none';
                                userSearchInput.value = '';
                                switchAudienceMode('custom');
                            };
                            userSearchResults.appendChild(extRow);
                        }
                        userSearchResults.style.display = 'block';
                        return;
                    }
                    userSearchResults.innerHTML = '';
                    data.users.forEach(u => {
                        const row = document.createElement('div');
                        row.className = 'be-search-item';
                        row.innerHTML = `<div><strong style="color:#fff;">${escapeHtml(u.name)}</strong><div style="color:#93c5fd;font-size:11.5px;">${escapeHtml(u.email)}</div></div>
                            <span style="font-size:11px;color:#34d399;">${selectedUsers.has(u.id) ? 'Added' : '+ Add'}</span>`;
                        row.onclick = () => {
                            selectedUsers.set(u.id, { id: u.id, name: u.name, email: u.email });
                            syncSelectedInputsAndChips();
                            refreshAudienceSummary();
                            userSearchResults.style.display = 'none';
                            userSearchInput.value = '';
                        };
                        userSearchResults.appendChild(row);
                    });
                    userSearchResults.style.display = 'block';
                });
        }, 250);
    });

    document.addEventListener('click', function (e) {
        if (!e.target.closest('#bePanelSelected')) {
            userSearchResults.style.display = 'none';
        }
        if (!e.target.closest('#beExcludeEmailsSection')) {
            excludeSearchResults.style.display = 'none';
        }
    });

    syncSelectedInputsAndChips();

    // Exclude Specific Emails Picker
    const excludeSearchInput = document.getElementById('beExcludeSearch');
    const excludeAddBtn = document.getElementById('beAddExcludeBtn');
    const excludeSearchResults = document.getElementById('beExcludeSearchResults');
    const clearExcludedBtn = document.getElementById('beClearExcludedBtn');
    let excludeSearchTimer;

    function syncExcludedInputsAndChips() {
        const hiddenContainer = document.getElementById('beExcludedEmailsContainer');
        const chipsBox = document.getElementById('beExcludedChips');
        const countBadge = document.getElementById('beExcludedCountBadge');
        if (!hiddenContainer || !chipsBox) return;

        hiddenContainer.innerHTML = '';
        chipsBox.innerHTML = '';

        excludedEmails.forEach((item, normEmail) => {
            const inp = document.createElement('input');
            inp.type = 'hidden';
            inp.name = 'excluded_emails[]';
            inp.value = normEmail;
            hiddenContainer.appendChild(inp);

            const chip = document.createElement('span');
            chip.className = 'be-chip be-chip--exclude';
            const label = item.name ? `${escapeHtml(item.name)} &lt;${escapeHtml(normEmail)}&gt;` : escapeHtml(normEmail);
            chip.innerHTML = `<span>${label}</span>`;
            const rmBtn = document.createElement('button');
            rmBtn.type = 'button';
            rmBtn.setAttribute('aria-label', 'Remove excluded email');
            rmBtn.innerHTML = '&times;';
            rmBtn.onclick = () => {
                excludedEmails.delete(normEmail);
                syncExcludedInputsAndChips();
                refreshAudienceSummary();
            };
            chip.appendChild(rmBtn);
            chipsBox.appendChild(chip);
        });

        const totalEx = excludedEmails.size;
        if (countBadge) {
            countBadge.textContent = totalEx;
            countBadge.style.display = totalEx > 0 ? 'inline-block' : 'none';
        }
        if (clearExcludedBtn) {
            clearExcludedBtn.style.display = totalEx > 0 ? 'inline-block' : 'none';
        }
    }

    function addExcludedEmailTokens(raw, optionalName = '') {
        const parts = String(raw || '').split(/[\r\n,;]+/);
        let added = 0;
        parts.forEach(part => {
            let token = part.trim();
            if (!token) return;
            let name = optionalName;
            const angleMatch = token.match(/^(.*?)<\s*([^<>]+?)\s*>$/);
            if (angleMatch) {
                if (!name) name = angleMatch[1].replace(/^["'\s]+|["'\s]+$/g, '');
                token = angleMatch[2].trim();
            }
            const subTokens = token.includes('@') && /\s+/.test(token) ? token.split(/\s+/) : [token];
            subTokens.forEach(st => {
                const norm = st.replace(/^["'\s]+|["'\s]+$/g, '').toLowerCase();
                if (!norm || norm.indexOf('@') === -1) return;
                const existing = excludedEmails.get(norm);
                excludedEmails.set(norm, {
                    email: norm,
                    name: name || (existing ? existing.name : '')
                });
                added++;
            });
        });
        return added;
    }

    if (excludeAddBtn) {
        excludeAddBtn.addEventListener('click', function () {
            const raw = excludeSearchInput.value.trim();
            if (!raw) {
                excludeSearchInput.focus();
                return;
            }
            const countAdded = addExcludedEmailTokens(raw);
            if (countAdded <= 0) {
                alert('Please enter a valid email address or pick a user from the search list.');
                excludeSearchInput.focus();
                return;
            }
            excludeSearchInput.value = '';
            excludeSearchResults.style.display = 'none';
            syncExcludedInputsAndChips();
            refreshAudienceSummary();
        });
    }

    if (excludeSearchInput) {
        excludeSearchInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                if (this.value.includes('@')) {
                    excludeAddBtn.click();
                }
            }
        });

        excludeSearchInput.addEventListener('input', function () {
            clearTimeout(excludeSearchTimer);
            const q = this.value.trim();
            if (q.length < 1) {
                excludeSearchResults.style.display = 'none';
                return;
            }
            excludeSearchTimer = setTimeout(() => {
                fetch(`${searchUsersUrl}?q=${encodeURIComponent(q)}`, { headers: { 'Accept': 'application/json' } })
                    .then(r => r.json())
                    .then(data => {
                        excludeSearchResults.innerHTML = '';
                        const users = data.users || [];

                        if (q.includes('@')) {
                            const quickNorm = q.toLowerCase();
                            const directRow = document.createElement('div');
                            directRow.className = 'be-search-item';
                            directRow.innerHTML = `<div><strong style="color:#fca5a5;">Exclude "${escapeHtml(quickNorm)}"</strong><div style="color:#94a3b8;font-size:11px;">Exclude this exact email address</div></div>
                                <span style="font-size:11px;color:#fca5a5;">${excludedEmails.has(quickNorm) ? 'Excluded' : '- Exclude'}</span>`;
                            directRow.onclick = () => {
                                addExcludedEmailTokens(quickNorm);
                                syncExcludedInputsAndChips();
                                refreshAudienceSummary();
                                excludeSearchResults.style.display = 'none';
                                excludeSearchInput.value = '';
                            };
                            excludeSearchResults.appendChild(directRow);
                        }

                        if (users.length === 0 && !q.includes('@')) {
                            const emptyMsg = document.createElement('div');
                            emptyMsg.style.cssText = 'padding:10px;color:#94a3b8;font-size:12px;';
                            emptyMsg.textContent = 'No users found. Type an email address to exclude it.';
                            excludeSearchResults.appendChild(emptyMsg);
                        } else {
                            users.forEach(u => {
                                const rawEmail = (u.email || '').trim();
                                const norm = rawEmail.toLowerCase();
                                if (!norm || norm === '(no email)' || norm.indexOf('@') === -1) return;
                                const row = document.createElement('div');
                                row.className = 'be-search-item';
                                row.innerHTML = `<div><strong style="color:#fff;">${escapeHtml(u.name)}</strong><div style="color:#93c5fd;font-size:11.5px;">${escapeHtml(rawEmail)}</div></div>
                                    <span style="font-size:11px;color:#fca5a5;">${excludedEmails.has(norm) ? 'Excluded' : '- Exclude'}</span>`;
                                row.onclick = () => {
                                    addExcludedEmailTokens(norm, u.name);
                                    syncExcludedInputsAndChips();
                                    refreshAudienceSummary();
                                    excludeSearchResults.style.display = 'none';
                                    excludeSearchInput.value = '';
                                };
                                excludeSearchResults.appendChild(row);
                            });
                        }

                        excludeSearchResults.style.display = excludeSearchResults.children.length > 0 ? 'block' : 'none';
                    })
                    .catch(() => {});
            }, 250);
        });
    }

    if (clearExcludedBtn) {
        clearExcludedBtn.addEventListener('click', function () {
            excludedEmails.clear();
            syncExcludedInputsAndChips();
            refreshAudienceSummary();
        });
    }

    syncExcludedInputsAndChips();

    // 4. Send Test Email
    const sendTestBtn = document.getElementById('beSendTestBtn');
    const testResult = document.getElementById('beTestResult');
    sendTestBtn.addEventListener('click', function () {
        const testEmail = document.getElementById('beTestEmail').value.trim();
        if (!testEmail) { alert('Please enter a test email address.'); return; }
        if (!subjectInput.value.trim()) { alert('Please enter an email subject first.'); subjectInput.focus(); return; }

        sendTestBtn.disabled = true;
        sendTestBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Sending...';
        testResult.style.display = 'none';

        const fd = new FormData(form);
        fd.delete('banner_image');
        fd.set('test_email', testEmail);
        fd.set('subject', subjectInput.value);
        fd.set('preview_text', previewTextInput.value);
        fd.set('body_html', quill.root.innerHTML);
        const bannerForTest = removeBannerInput.value === '1' ? '' : (uploadedBannerInput.value || existingBannerPath || '');
        fd.set('existing_banner_image', bannerForTest);
        fd.set('embed_images', document.getElementById('beEmbedImages').checked ? '1' : '0');

        fetch(sendTestUrl, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrf,
                'Accept': 'application/json'
            },
            body: fd,
            credentials: 'same-origin'
        })
        .then(r => r.json().then(d => ({ ok: r.ok, data: d })))
        .then(({ ok, data }) => {
            testResult.style.display = 'block';
            testResult.style.color = ok && data.success ? '#34d399' : '#f87171';
            testResult.textContent = data.message || (ok ? 'Test sent!' : 'Failed to send test email.');
        })
        .catch(() => {
            testResult.style.display = 'block';
            testResult.style.color = '#f87171';
            testResult.textContent = 'Request failed while sending test email.';
        })
        .finally(() => {
            sendTestBtn.disabled = false;
            sendTestBtn.textContent = 'Send Test';
        });
    });

    // 5. Email Preview Modal
    const previewModal = document.getElementById('bePreviewModal');
    const previewFrame = document.getElementById('bePreviewFrame');
    document.getElementById('bePreviewBtn').addEventListener('click', function () {
        if (isBannerUploading) {
            alert('Please wait a second for the banner image upload to finish.');
            return;
        }
        let bannerUrl = '';
        if (removeBannerInput.value !== '1') {
            if (uploadedBannerInput.value) {
                bannerUrl = uploadedBannerInput.value;
            } else if (bannerPreviewWrap.style.display !== 'none' && bannerPreview.src && !bannerPreview.src.startsWith('data:')) {
                bannerUrl = bannerPreview.src;
            }
        }
        const fd = new FormData(form);
        fd.delete('banner_image');
        fd.set('subject', subjectInput.value || 'Subject Preview');
        fd.set('preview_text', previewTextInput.value);
        fd.set('body_html', quill.root.innerHTML);
        fd.set('banner_image_url', bannerUrl);

        fetch(previewEmailUrl, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrf,
                'Accept': 'application/json'
            },
            body: fd,
            credentials: 'same-origin'
        })
        .then(r => r.json())
        .then(data => {
            document.getElementById('bePreviewSubject').textContent = 'Subject: ' + (data.subject || '');
            const recEl = document.getElementById('bePreviewRecipient');
            if (recEl && data.preview_recipient) {
                recEl.textContent = `Previewing as: ${data.preview_recipient.name} <${data.preview_recipient.email}>`;
            }
            previewFrame.srcdoc = data.html || '';
            previewModal.classList.add('show');
        });
    });
    document.getElementById('beClosePreviewBtn').addEventListener('click', () => previewModal.classList.remove('show'));
    document.querySelectorAll('.be-viewport-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            previewFrame.style.width = this.getAttribute('data-width');
        });
    });

    // 6. Save Draft & Send Confirmation
    function syncBodyHtml() {
        const hasImg = !!quill.root.querySelector('img');
        const plain = quill.getText().replace(/\s+/g, ' ').trim();
        bodyField.value = (!plain && !hasImg) ? '' : quill.root.innerHTML;
    }

    document.getElementById('beDraftBtn').addEventListener('click', function () {
        if (!subjectInput.value.trim()) {
            alert('Please enter an email subject before saving as draft.');
            subjectInput.focus();
            return;
        }
        syncBodyHtml();
        actionField.value = 'draft';
        form.submit();
    });

    const sendModal = document.getElementById('beSendModal');
    document.getElementById('beOpenSendModalBtn').addEventListener('click', function () {
        if (isBannerUploading) {
            alert('Please wait a moment for the banner image to finish uploading.');
            return;
        }
        if (!subjectInput.value.trim()) {
            alert('Please enter an email subject.');
            subjectInput.focus();
            return;
        }
        syncBodyHtml();
        const hasVisibleBanner = bannerPreviewWrap.style.display !== 'none' && removeBannerInput.value !== '1';
        if (!bodyField.value.trim() && !hasVisibleBanner) {
            alert('Please add email text or an image before sending.');
            quill.focus();
            return;
        }
        if ((latestAudienceData.total_matched || 0) <= 0) {
            alert('No recipients matched the selected target audience. Please select users or enter at least one email address.');
            return;
        }
        document.getElementById('beConfirmSubject').textContent = subjectInput.value.trim();
        document.getElementById('beConfirmTotal').textContent = Number(latestAudienceData.total_matched || 0).toLocaleString();
        document.getElementById('beConfirmValid').textContent = Number(latestAudienceData.valid_count || 0).toLocaleString();
        document.getElementById('beConfirmFlagged').textContent = Number(latestAudienceData.flagged_count || 0).toLocaleString();
        const confirmExRow = document.getElementById('beConfirmExcludedRow');
        if (confirmExRow) {
            const exCount = Number(latestAudienceData.excluded_count || excludedEmails.size || 0);
            confirmExRow.style.display = exCount > 0 ? 'flex' : 'none';
            document.getElementById('beConfirmExcluded').textContent = exCount.toLocaleString();
        }
        sendModal.classList.add('show');
    });

    document.getElementById('beCancelSendBtn').addEventListener('click', () => sendModal.classList.remove('show'));
    document.getElementById('beConfirmSendBtn').addEventListener('click', function () {
        this.disabled = true;
        this.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Preparing Recipients...';
        syncBodyHtml();
        actionField.value = 'send';
        form.submit();
    });

    function escapeHtml(str) {
        return String(str || '').replace(/[&<>"']/g, s => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[s]));
    }
})();
</script>
@endsection
