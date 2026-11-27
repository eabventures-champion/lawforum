{{--
    Shared Blog Post Editor
    Used by: user_dashboard/blog/{create,edit} (researchers, lawyers, students) and admin/blog/{create,edit}

    Expected variables:
      $post        App\BlogPost (new or existing)
      $categories  Collection of App\BlogCategory
      $formAction  string  form submit URL
      $formMethod  string  'POST' | 'PUT'
      $uploadUrl   string  inline image upload endpoint
      $cancelUrl   string
      $isAdmin     bool    shows admin-only options (featured)
--}}
@php
    $isAdmin = $isAdmin ?? false;
    $adsPreviouslyConfirmed = $post->exists && $post->ads_confirmed_at;
    $currentShowAds = old('show_ads', $adsPreviouslyConfirmed ? ($post->show_ads ? '1' : '0') : '');
    $tagsValue = old('tags', implode(', ', $post->tag_list ?? []));
    $publishedAtValue = old('published_at', $post->published_at ? $post->published_at->format('Y-m-d\TH:i') : '');
    $slugLocked = $post->exists && $post->isLive();
@endphp

<link href="https://cdnjs.cloudflare.com/ajax/libs/quill/1.3.7/quill.snow.min.css" rel="stylesheet">
<style>
    .bf-wrap { --bf-card: rgba(13, 20, 38, 0.6); --bf-border: var(--border-color, rgba(255,255,255,0.08)); --bf-muted: var(--text-secondary, #94a3b8); --bf-accent: #3b82f6; color: #e2e8f0; }
    .bf-grid { display: grid; grid-template-columns: minmax(0, 1fr) 340px; gap: 22px; align-items: start; }
    @media (max-width: 1100px) { .bf-grid { grid-template-columns: 1fr; } }
    .bf-card { background: var(--bf-card); border: 1px solid var(--bf-border); border-radius: 16px; padding: 20px; margin-bottom: 18px; }
    .bf-card-title { font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: .6px; color: var(--bf-muted); margin: 0 0 14px; display: flex; align-items: center; gap: 8px; }
    .bf-card-title i { color: var(--bf-accent); }
    .bf-label { display: block; font-size: 13px; font-weight: 600; color: #fff; margin-bottom: 7px; }
    .bf-label small { color: var(--bf-muted); font-weight: 400; margin-left: 4px; }
    .bf-input, .bf-select, .bf-textarea { width: 100%; background: rgba(255,255,255,0.04); border: 1px solid var(--bf-border); color: #fff; padding: 11px 14px; border-radius: 10px; font-size: 14px; outline: none; transition: border-color .2s, box-shadow .2s; font-family: inherit; box-sizing: border-box; }
    .bf-input:focus, .bf-select:focus, .bf-textarea:focus { border-color: var(--bf-accent); box-shadow: 0 0 0 3px rgba(59,130,246,.15); }
    .bf-select option { background: #0f172a; color: #fff; }
    .bf-title-input { font-size: 26px; font-weight: 800; padding: 14px 16px; letter-spacing: -.3px; }
    .bf-slug { font-size: 12.5px; color: var(--bf-muted); margin-top: 8px; word-break: break-all; }
    .bf-slug b { color: #93c5fd; font-weight: 600; }
    .bf-counter { font-size: 11.5px; color: var(--bf-muted); text-align: right; margin-top: 5px; }
    .bf-counter.over { color: #f87171; }
    .bf-help { font-size: 12px; color: var(--bf-muted); margin-top: 6px; line-height: 1.5; }
    .bf-field { margin-bottom: 16px; }
    .bf-field:last-child { margin-bottom: 0; }

    /* Editor */
    .bf-editor-card { padding: 0; overflow: hidden; }
    .bf-editor-card .ql-toolbar.ql-snow { border: none; border-bottom: 1px solid var(--bf-border); background: rgba(255,255,255,0.03); padding: 10px 12px; position: sticky; top: 0; z-index: 5; }
    .bf-editor-card .ql-container.ql-snow { border: none; font-family: inherit; font-size: 16px; }
    .bf-editor-card .ql-editor { min-height: 420px; padding: 22px 24px; line-height: 1.75; color: #e2e8f0; }
    .bf-editor-card .ql-editor.ql-blank::before { color: rgba(148,163,184,.6); font-style: normal; left: 24px; }
    .bf-editor-card .ql-editor h2 { font-size: 1.6em; font-weight: 800; margin: 1em 0 .4em; }
    .bf-editor-card .ql-editor h3 { font-size: 1.3em; font-weight: 700; margin: 1em 0 .4em; }
    .bf-editor-card .ql-editor blockquote { border-left: 4px solid var(--bf-accent); padding-left: 16px; color: #cbd5e1; font-style: italic; }
    .bf-editor-card .ql-editor img { max-width: 100%; border-radius: 10px; }
    .bf-editor-card .ql-editor pre.ql-syntax { background: #0b1220; color: #e2e8f0; border-radius: 8px; }
    .bf-editor-card .ql-snow .ql-stroke { stroke: #cbd5e1; }
    .bf-editor-card .ql-snow .ql-fill { fill: #cbd5e1; }
    .bf-editor-card .ql-snow .ql-picker { color: #cbd5e1; }
    .bf-editor-card .ql-snow .ql-picker-options { background: #0f172a; border-color: var(--bf-border) !important; }
    .bf-editor-card .ql-snow button:hover .ql-stroke, .bf-editor-card .ql-snow button.ql-active .ql-stroke { stroke: #60a5fa; }
    .bf-editor-card .ql-snow button:hover .ql-fill, .bf-editor-card .ql-snow button.ql-active .ql-fill { fill: #60a5fa; }
    .bf-editor-card .ql-snow .ql-picker-label:hover, .bf-editor-card .ql-snow .ql-picker-item:hover { color: #60a5fa; }
    .bf-editor-card .ql-snow .ql-tooltip { background: #0f172a; border-color: var(--bf-border); color: #e2e8f0; box-shadow: 0 10px 30px rgba(0,0,0,.5); z-index: 10; }
    .bf-editor-card .ql-snow .ql-tooltip input[type=text] { background: rgba(255,255,255,.06); border-color: var(--bf-border); color: #fff; }
    .bf-editor-footer { display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 10px 18px; border-top: 1px solid var(--bf-border); font-size: 12px; color: var(--bf-muted); flex-wrap: wrap; }
    .bf-editor-footer span i { margin-right: 4px; }
    .bf-uploading { color: #fbbf24; display: none; }

    /* Publish panel */
    .bf-status-row { display: flex; justify-content: space-between; align-items: center; padding: 9px 0; border-bottom: 1px dashed var(--bf-border); font-size: 13px; }
    .bf-status-row:last-of-type { border-bottom: none; }
    .bf-status-row span:first-child { color: var(--bf-muted); }
    .bf-pill { display: inline-flex; align-items: center; gap: 5px; padding: 3px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 700; }
    .bf-btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 11px 16px; border-radius: 10px; font-size: 14px; font-weight: 700; cursor: pointer; border: 1px solid transparent; text-decoration: none; transition: all .2s; font-family: inherit; }
    .bf-btn:disabled { opacity: .5; cursor: not-allowed; }
    .bf-btn-primary { background: linear-gradient(135deg, #3b82f6, #6366f1); color: #fff; box-shadow: 0 6px 18px -6px rgba(99,102,241,.7); }
    .bf-btn-primary:hover:not(:disabled) { transform: translateY(-1px); }
    .bf-btn-ghost { background: rgba(255,255,255,0.05); color: #e2e8f0; border-color: var(--bf-border); }
    .bf-btn-ghost:hover { background: rgba(255,255,255,0.1); color: #fff; }
    .bf-btn-block { width: 100%; }
    .bf-actions { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 16px; }
    .bf-actions .bf-btn-primary { grid-column: 1 / -1; }

    /* Cover */
    .bf-cover-zone { border: 2px dashed rgba(59,130,246,.35); background: rgba(59,130,246,.04); border-radius: 12px; padding: 22px 14px; text-align: center; cursor: pointer; transition: all .2s; position: relative; }
    .bf-cover-zone:hover { border-color: var(--bf-accent); background: rgba(59,130,246,.08); }
    .bf-cover-zone input { position: absolute; inset: 0; opacity: 0; cursor: pointer; }
    .bf-cover-preview { width: 100%; aspect-ratio: 16/9; object-fit: cover; border-radius: 10px; border: 1px solid var(--bf-border); display: block; margin-bottom: 10px; }

    /* Tags */
    .bf-tags { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 8px; }
    .bf-tag { background: rgba(59,130,246,.12); border: 1px solid rgba(59,130,246,.3); color: #93c5fd; padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; }

    /* Switch */
    .bf-switch-row { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
    .bf-switch { position: relative; display: inline-block; width: 46px; height: 24px; flex-shrink: 0; }
    .bf-switch input { opacity: 0; width: 0; height: 0; }
    .bf-switch span { position: absolute; inset: 0; background: rgba(255,255,255,.12); border-radius: 24px; transition: .2s; cursor: pointer; }
    .bf-switch span::before { content: ''; position: absolute; width: 18px; height: 18px; left: 3px; top: 3px; background: #fff; border-radius: 50%; transition: .2s; }
    .bf-switch input:checked + span { background: #3b82f6; }
    .bf-switch input:checked + span::before { transform: translateX(22px); }

    /* SEO preview */
    .bf-seo-preview { background: #fff; border-radius: 10px; padding: 14px 16px; margin-top: 6px; font-family: Arial, sans-serif; }
    .bf-seo-preview .u { color: #202124; font-size: 12px; }
    .bf-seo-preview .t { color: #1a0dab; font-size: 18px; line-height: 1.3; margin: 3px 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .bf-seo-preview .d { color: #4d5156; font-size: 13px; line-height: 1.45; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    details.bf-card > summary { cursor: pointer; list-style: none; }
    details.bf-card > summary::-webkit-details-marker { display: none; }
    details.bf-card[open] > summary { margin-bottom: 14px; }
    details.bf-card > summary .bf-card-title { margin: 0; }
    details.bf-card > summary .fa-chevron-down { margin-left: auto; transition: transform .2s; }
    details.bf-card[open] > summary .fa-chevron-down { transform: rotate(180deg); }

    .bf-alert { padding: 14px 16px; border-radius: 12px; margin-bottom: 18px; font-size: 13.5px; display: flex; gap: 10px; align-items: flex-start; line-height: 1.5; }
    .bf-alert-error { background: rgba(239,68,68,.1); border: 1px solid rgba(239,68,68,.35); color: #fca5a5; }
    .bf-alert-warn { background: rgba(245,158,11,.1); border: 1px solid rgba(245,158,11,.35); color: #fcd34d; }
    .bf-alert ul { margin: 4px 0 0; padding-left: 18px; }
    .bf-inline-error { color: #f87171; font-size: 12.5px; margin-top: 6px; display: none; }

    /* Ads confirmation modal */
    .bf-modal-overlay { position: fixed; inset: 0; background: rgba(2,6,23,.75); backdrop-filter: blur(6px); display: none; align-items: center; justify-content: center; z-index: 99999; padding: 16px; }
    .bf-modal-overlay.show { display: flex; animation: bfFade .2s ease; }
    @keyframes bfFade { from { opacity: 0; } to { opacity: 1; } }
    .bf-modal { background: #0f172a; border: 1px solid rgba(255,255,255,.1); border-radius: 20px; width: 100%; max-width: 560px; padding: 28px; box-shadow: 0 30px 80px -20px rgba(0,0,0,.8); animation: bfPop .25s ease; max-height: 92vh; overflow-y: auto; }
    @keyframes bfPop { from { transform: translateY(14px) scale(.98); opacity: 0; } to { transform: none; opacity: 1; } }
    .bf-modal-icon { width: 54px; height: 54px; border-radius: 16px; background: transparent; color: #fbbf24; display: flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 16px; }
    .bf-modal h3 { color: #fff; font-size: 21px; font-weight: 800; margin: 0 0 8px; }
    .bf-modal p { color: var(--bf-muted); font-size: 14px; line-height: 1.6; margin: 0 0 18px; }
    .bf-choice { display: flex; gap: 14px; align-items: flex-start; padding: 16px; border: 2px solid rgba(255,255,255,.08); border-radius: 14px; cursor: pointer; margin-bottom: 12px; transition: all .2s; background: rgba(255,255,255,.02); }
    .bf-choice:hover { border-color: rgba(59,130,246,.4); }
    .bf-choice input { margin-top: 4px; accent-color: #3b82f6; width: 18px; height: 18px; flex-shrink: 0; }
    .bf-choice.selected { border-color: #3b82f6; background: rgba(59,130,246,.08); }
    .bf-choice .ci { width: 38px; height: 38px; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 16px; }
    .bf-choice strong { color: #fff; display: block; font-size: 15px; margin-bottom: 3px; }
    .bf-choice small { color: var(--bf-muted); font-size: 12.5px; line-height: 1.5; display: block; }
    .bf-modal-summary { background: rgba(255,255,255,.03); border: 1px solid rgba(255,255,255,.06); border-radius: 12px; padding: 12px 14px; font-size: 13px; color: #cbd5e1; margin: 6px 0 20px; }
    .bf-modal-summary div { display: flex; justify-content: space-between; gap: 10px; padding: 3px 0; }
    .bf-modal-summary div span:first-child { color: var(--bf-muted); }
    .bf-modal-actions { display: flex; gap: 10px; justify-content: flex-end; flex-wrap: wrap; }

    html[data-theme="light"] .bf-wrap { --bf-card: #ffffff; color: #0f172a; }
    html[data-theme="light"] .bf-label, html[data-theme="light"] .bf-input, html[data-theme="light"] .bf-select, html[data-theme="light"] .bf-textarea { color: #0f172a; }
    html[data-theme="light"] .bf-editor-card .ql-editor { color: #0f172a; }
    html[data-theme="light"] .bf-editor-card .ql-snow .ql-stroke { stroke: #334155; }
    html[data-theme="light"] .bf-editor-card .ql-snow .ql-fill { fill: #334155; }
    html[data-theme="light"] .bf-editor-card .ql-snow .ql-picker { color: #334155; }
</style>

<div class="bf-wrap">
    @if($errors->any())
        <div class="bf-alert bf-alert-error">
            <i class="fa-solid fa-circle-exclamation" style="margin-top: 3px;"></i>
            <div>
                <strong>Please fix the following:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    @if($post->exists && $post->isHidden())
        <div class="bf-alert bf-alert-warn">
            <i class="fa-solid fa-eye-slash" style="margin-top: 3px;"></i>
            <div>
                <strong>This post is hidden by an administrator.</strong>
                @if($isAdmin)
                    It is not publicly visible. Use "Restore" in the blog list, or publish it below to make it visible again.
                @else
                    You can still edit it, but it will not be visible on the public blog until an administrator restores it.
                @endif
            </div>
        </div>
    @endif

    <form id="blogForm" action="{{ $formAction }}" method="POST" enctype="multipart/form-data" novalidate>
        @csrf
        @if(strtoupper($formMethod) !== 'POST')
            @method($formMethod)
        @endif
        <input type="hidden" name="action" id="bfAction" value="draft">
        <input type="hidden" name="show_ads" id="bfShowAds" value="{{ $currentShowAds }}">
        <textarea name="content" id="bfContent" hidden>{{ old('content', $post->content) }}</textarea>

        <div class="bf-grid">
            {{-- ======================= MAIN COLUMN ======================= --}}
            <div class="bf-main">
                <div class="bf-card">
                    <input type="text" name="title" id="bfTitle" class="bf-input bf-title-input" maxlength="200"
                           placeholder="Give your post a compelling title…" value="{{ old('title', $post->title) }}" required autocomplete="off">
                    <div class="bf-inline-error" id="bfTitleError">Please enter a title.</div>
                    <div class="bf-slug">
                        <i class="fa-solid fa-link" style="font-size: 11px;"></i>
                        {{ url('/blog') }}/<b id="bfSlugPreview">{{ $post->slug ?: 'your-post-title' }}</b>
                        @if($slugLocked)
                            <span title="The link stays the same once a post is live so shared links keep working." style="margin-left: 6px; color: #fbbf24;"><i class="fa-solid fa-lock" style="font-size: 10px;"></i> locked</span>
                        @endif
                    </div>
                </div>

                <div class="bf-card bf-editor-card">
                    <div id="bfEditor"></div>
                    <div class="bf-editor-footer">
                        <span>
                            <span><i class="fa-solid fa-font"></i><b id="bfWordCount">0</b> words</span>
                            &nbsp;·&nbsp;
                            <span><i class="fa-regular fa-clock"></i><b id="bfReadTime">1</b> min read</span>
                            <span class="bf-uploading" id="bfUploading">&nbsp;·&nbsp;<i class="fa-solid fa-spinner fa-spin"></i> Uploading image…</span>
                        </span>
                        <span><i class="fa-solid fa-circle-info"></i> Tip: paste links, embed YouTube videos and upload images from the toolbar.</span>
                    </div>
                </div>
                <div class="bf-inline-error" id="bfContentError" style="margin: -10px 0 16px;">Your post needs at least 50 characters of content before it can be published.</div>

                <div class="bf-card">
                    <h4 class="bf-card-title"><i class="fa-solid fa-align-left"></i> Excerpt / Summary</h4>
                    <textarea name="excerpt" id="bfExcerpt" class="bf-textarea" rows="3" maxlength="500"
                              placeholder="A short summary shown on blog cards and in search results. Leave empty to auto-generate from your content.">{{ old('excerpt', $post->excerpt) }}</textarea>
                    <div class="bf-counter" data-counter-for="bfExcerpt" data-max="500"></div>
                </div>

                <details class="bf-card" {{ old('meta_title', $post->meta_title) || old('meta_description', $post->meta_description) ? 'open' : '' }}>
                    <summary><h4 class="bf-card-title"><i class="fa-solid fa-magnifying-glass-chart"></i> SEO Settings <small style="text-transform:none; font-weight:500; letter-spacing:0;">(optional)</small> <i class="fa-solid fa-chevron-down"></i></h4></summary>
                    <div class="bf-field">
                        <label class="bf-label" for="bfMetaTitle">Meta title <small>defaults to the post title</small></label>
                        <input type="text" name="meta_title" id="bfMetaTitle" class="bf-input" maxlength="120" value="{{ old('meta_title', $post->meta_title) }}">
                        <div class="bf-counter" data-counter-for="bfMetaTitle" data-max="60" data-soft="1"></div>
                    </div>
                    <div class="bf-field">
                        <label class="bf-label" for="bfMetaDesc">Meta description <small>defaults to the excerpt</small></label>
                        <textarea name="meta_description" id="bfMetaDesc" class="bf-textarea" rows="2" maxlength="300">{{ old('meta_description', $post->meta_description) }}</textarea>
                        <div class="bf-counter" data-counter-for="bfMetaDesc" data-max="160" data-soft="1"></div>
                    </div>
                    <label class="bf-label">Search result preview</label>
                    <div class="bf-seo-preview">
                        <div class="u">{{ parse_url(url('/'), PHP_URL_HOST) }} › blog › <span id="bfSeoSlug">{{ $post->slug ?: 'your-post-title' }}</span></div>
                        <div class="t" id="bfSeoTitle">{{ $post->meta_title ?: ($post->title ?: 'Your post title') }}</div>
                        <div class="d" id="bfSeoDesc">{{ $post->meta_description ?: ($post->excerpt ?: 'Your post summary will appear here.') }}</div>
                    </div>
                </details>
            </div>

            {{-- ======================= SIDEBAR ======================= --}}
            <aside class="bf-side">
                <div class="bf-card">
                    <h4 class="bf-card-title"><i class="fa-solid fa-paper-plane"></i> Publish</h4>
                    <div class="bf-status-row">
                        <span>Status</span>
                        <span class="bf-pill" style="background: {{ $post->exists ? $post->status_color : '#f59e0b' }}22; color: {{ $post->exists ? $post->status_color : '#f59e0b' }}; border: 1px solid {{ $post->exists ? $post->status_color : '#f59e0b' }}55;">
                            {{ $post->exists ? $post->status_label : 'New Draft' }}
                        </span>
                    </div>
                    <div class="bf-status-row">
                        <span>Ads</span>
                        @if($adsPreviouslyConfirmed)
                            <span class="bf-pill" style="{{ $post->show_ads ? 'background: rgba(245,158,11,.12); color:#fbbf24; border:1px solid rgba(245,158,11,.35);' : 'background: rgba(148,163,184,.12); color:#cbd5e1; border:1px solid rgba(148,163,184,.3);' }}">
                                <i class="fa-solid {{ $post->show_ads ? 'fa-rectangle-ad' : 'fa-ban' }}"></i> {{ $post->show_ads ? 'Enabled' : 'Ad-free' }}
                            </span>
                        @else
                            <span style="font-size: 12px; color: var(--bf-muted);">Asked when you publish</span>
                        @endif
                    </div>
                    @if($post->exists)
                        <div class="bf-status-row"><span>Views</span><span>{{ number_format($post->views_count) }}</span></div>
                        <div class="bf-status-row"><span>Last saved</span><span>{{ $post->updated_at->diffForHumans() }}</span></div>
                    @endif

                    <div class="bf-field" style="margin-top: 14px;">
                        <label class="bf-label" for="bfPublishedAt"><i class="fa-regular fa-calendar"></i> Publish date <small>optional — set a future date to schedule</small></label>
                        <input type="datetime-local" name="published_at" id="bfPublishedAt" class="bf-input" value="{{ $publishedAtValue }}" style="color-scheme: dark;">
                    </div>

                    <div class="bf-actions">
                        <button type="button" class="bf-btn bf-btn-primary" id="bfPublishBtn">
                            <i class="fa-solid fa-rocket"></i> <span id="bfPublishLabel">{{ $post->exists && $post->isLive() ? 'Update Post' : 'Publish' }}</span>
                        </button>
                        <button type="button" class="bf-btn bf-btn-ghost" id="bfDraftBtn"><i class="fa-regular fa-floppy-disk"></i> {{ $post->exists && $post->isLive() ? 'Unpublish' : 'Save Draft' }}</button>
                        @if($post->exists)
                            <a href="{{ route('blog.show', $post->slug) }}" target="_blank" class="bf-btn bf-btn-ghost"><i class="fa-regular fa-eye"></i> {{ $post->isLive() ? 'View' : 'Preview' }}</a>
                        @else
                            <a href="{{ $cancelUrl }}" class="bf-btn bf-btn-ghost"><i class="fa-solid fa-xmark"></i> Cancel</a>
                        @endif
                    </div>
                    @if($post->exists && $post->isLive())
                        <div class="bf-help" style="margin-top: 10px;"><i class="fa-solid fa-circle-info"></i> "Unpublish" saves your changes and moves the post back to drafts.</div>
                    @endif
                </div>

                <div class="bf-card">
                    <h4 class="bf-card-title"><i class="fa-solid fa-folder-open"></i> Category</h4>
                    <select name="blog_category_id" class="bf-select">
                        <option value="">— Uncategorised —</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ (string) old('blog_category_id', $post->blog_category_id) === (string) $category->id ? 'selected' : '' }}>
                                {{ $category->name }}{{ $category->is_active ? '' : ' (hidden)' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="bf-card">
                    <h4 class="bf-card-title"><i class="fa-solid fa-tags"></i> Tags</h4>
                    <input type="text" name="tags" id="bfTags" class="bf-input" placeholder="e.g. land law, supreme court, 1992 constitution" value="{{ $tagsValue }}" maxlength="500">
                    <div class="bf-help">Separate with commas. Up to 10 tags.</div>
                    <div class="bf-tags" id="bfTagChips"></div>
                </div>

                <div class="bf-card">
                    <h4 class="bf-card-title"><i class="fa-regular fa-image"></i> Cover Image</h4>
                    <img id="bfCoverPreview" class="bf-cover-preview" src="{{ $post->cover_url }}" alt="Cover preview" style="{{ $post->cover_url ? '' : 'display:none;' }}">
                    <div class="bf-cover-zone">
                        <input type="file" name="cover_image" id="bfCoverInput" accept="image/jpeg,image/png,image/webp,image/gif">
                        <i class="fa-solid fa-cloud-arrow-up" style="font-size: 22px; color: #60a5fa;"></i>
                        <div style="font-size: 13px; font-weight: 600; margin-top: 6px;" id="bfCoverLabel">{{ $post->cover_url ? 'Replace cover image' : 'Upload a cover image' }}</div>
                        <div class="bf-help" style="margin-top: 2px;">JPG, PNG, WEBP · max 4MB · 1200×675 recommended</div>
                    </div>
                    @if($post->cover_url)
                        <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; margin-top: 10px; color: #fca5a5; cursor: pointer;">
                            <input type="checkbox" name="remove_cover" value="1" id="bfRemoveCover"> Remove current cover
                        </label>
                    @endif
                </div>

                @if($isAdmin)
                    <div class="bf-card">
                        <h4 class="bf-card-title"><i class="fa-solid fa-star"></i> Admin Options</h4>
                        <div class="bf-switch-row">
                            <div>
                                <div style="font-weight: 600; font-size: 14px;">Feature this post</div>
                                <div class="bf-help" style="margin-top: 2px;">Highlights it at the top of the blog.</div>
                            </div>
                            <label class="bf-switch">
                                <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $post->is_featured) ? 'checked' : '' }}>
                                <span></span>
                            </label>
                        </div>
                        @if($post->exists && $post->author)
                            <div class="bf-help" style="margin-top: 14px; padding-top: 12px; border-top: 1px dashed var(--bf-border);">
                                <i class="fa-solid fa-user-pen"></i> Author: <strong style="color:#fff;">{{ $post->author_name }}</strong> ({{ $post->author_role }})
                            </div>
                        @endif
                    </div>
                @endif

                <div class="bf-card" style="background: rgba(59,130,246,.05); border-color: rgba(59,130,246,.2);">
                    <h4 class="bf-card-title"><i class="fa-solid fa-lightbulb" style="color:#fbbf24;"></i> Writing Tips</h4>
                    <ul style="margin: 0; padding-left: 18px; font-size: 12.5px; color: var(--bf-muted); line-height: 1.7;">
                        <li>Use headings (H2/H3) to structure long analyses.</li>
                        <li>Cite statutes, cases and articles accurately.</li>
                        <li>Do not include confidential client information.</li>
                        <li>A clear cover image and excerpt boost readership.</li>
                    </ul>
                </div>
            </aside>
        </div>

        {{-- ======================= ADS CONFIRMATION MODAL ======================= --}}
        <div class="bf-modal-overlay" id="bfAdsModal" role="dialog" aria-modal="true" aria-labelledby="bfAdsModalTitle">
            <div class="bf-modal">
                <div class="bf-modal-icon"><i class="fa-solid fa-rectangle-ad"></i></div>
                <h3 id="bfAdsModalTitle">Display ads on this blog post?</h3>
                <p>Legals Forum will soon introduce advertising. Before your post goes live, please confirm whether ads may be shown alongside it. You can change this later by updating the post.</p>

                <label class="bf-choice" data-value="1">
                    <input type="radio" name="bf_ads_choice" value="1">
                    <span class="ci" style="background: rgba(245,158,11,.15); color: #fbbf24;"><i class="fa-solid fa-circle-check"></i></span>
                    <span>
                        <strong>Yes, display ads</strong>
                        <small>Relevant ads may appear above, below and beside your post once the ads programme launches.</small>
                    </span>
                </label>
                <label class="bf-choice" data-value="0">
                    <input type="radio" name="bf_ads_choice" value="0">
                    <span class="ci" style="background: rgba(148,163,184,.15); color: #cbd5e1;"><i class="fa-solid fa-ban"></i></span>
                    <span>
                        <strong>No, keep it ad-free</strong>
                        <small>Your post will be shown without any advertisements.</small>
                    </span>
                </label>

                <div class="bf-modal-summary">
                    <div><span>Title</span><span id="bfSumTitle" style="text-align:right; max-width: 70%; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">—</span></div>
                    <div><span>Goes live</span><span id="bfSumWhen">Immediately</span></div>
                </div>

                <div class="bf-modal-actions">
                    <button type="button" class="bf-btn bf-btn-ghost" id="bfModalCancel">Back to editing</button>
                    <button type="button" class="bf-btn bf-btn-primary" id="bfModalConfirm" disabled><i class="fa-solid fa-rocket"></i> <span id="bfModalConfirmLabel">Confirm &amp; Publish</span></button>
                </div>
            </div>
        </div>
    </form>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/quill/1.3.7/quill.min.js"></script>
<script>
(function () {
    var form = document.getElementById('blogForm');
    var contentField = document.getElementById('bfContent');
    var titleInput = document.getElementById('bfTitle');
    var actionField = document.getElementById('bfAction');
    var showAdsField = document.getElementById('bfShowAds');
    var publishedAt = document.getElementById('bfPublishedAt');
    var uploadUrl = @json($uploadUrl);
    var csrf = @json(csrf_token());
    var slugLocked = @json($slugLocked);
    var isLive = @json($post->exists && $post->isLive());
    var dirty = false;

    /* ---------- Editor ---------- */
    var quill = new Quill('#bfEditor', {
        theme: 'snow',
        placeholder: 'Start writing your article… Share your legal insight, case analysis or research.',
        modules: {
            toolbar: {
                container: [
                    [{ header: [2, 3, 4, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ color: [] }, { background: [] }],
                    ['blockquote', 'code-block'],
                    [{ list: 'ordered' }, { list: 'bullet' }],
                    [{ align: [] }],
                    ['link', 'image', 'video'],
                    ['clean']
                ],
                handlers: { image: imageHandler }
            }
        }
    });

    if (contentField.value.trim() !== '') {
        quill.root.innerHTML = contentField.value;
    }

    function plainText() { return quill.getText().replace(/\s+/g, ' ').trim(); }

    function updateStats() {
        var text = plainText();
        var words = text ? text.split(' ').length : 0;
        document.getElementById('bfWordCount').textContent = words.toLocaleString();
        document.getElementById('bfReadTime').textContent = Math.max(1, Math.ceil(words / 200));
    }
    quill.on('text-change', function () { dirty = true; updateStats(); document.getElementById('bfContentError').style.display = 'none'; });
    updateStats();

    function imageHandler() {
        var input = document.createElement('input');
        input.type = 'file';
        input.accept = 'image/jpeg,image/png,image/webp,image/gif';
        input.onchange = function () {
            var file = input.files[0];
            if (!file) return;
            if (file.size > 4 * 1024 * 1024) { alert('Images must be smaller than 4MB.'); return; }
            var data = new FormData();
            data.append('image', file);
            var indicator = document.getElementById('bfUploading');
            indicator.style.display = 'inline';
            fetch(uploadUrl, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }, body: data, credentials: 'same-origin' })
                .then(function (r) { if (!r.ok) throw new Error('Upload failed'); return r.json(); })
                .then(function (res) {
                    var range = quill.getSelection(true);
                    quill.insertEmbed(range ? range.index : quill.getLength(), 'image', res.url, 'user');
                })
                .catch(function () { alert('Sorry, the image could not be uploaded. Please try a different file.'); })
                .finally(function () { indicator.style.display = 'none'; });
        };
        input.click();
    }

    /* ---------- Slug + SEO preview ---------- */
    function slugify(s) {
        return (s || '').toString().toLowerCase().normalize('NFKD').replace(/[\u0300-\u036f]/g, '')
            .replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '').substring(0, 120) || 'your-post-title';
    }
    var seoTitle = document.getElementById('bfSeoTitle');
    var seoDesc = document.getElementById('bfSeoDesc');
    var metaTitle = document.getElementById('bfMetaTitle');
    var metaDesc = document.getElementById('bfMetaDesc');
    var excerpt = document.getElementById('bfExcerpt');
    function refreshSeo() {
        if (!slugLocked) {
            var s = slugify(titleInput.value);
            document.getElementById('bfSlugPreview').textContent = s;
            document.getElementById('bfSeoSlug').textContent = s;
        }
        seoTitle.textContent = metaTitle.value || titleInput.value || 'Your post title';
        seoDesc.textContent = metaDesc.value || excerpt.value || plainText().substring(0, 160) || 'Your post summary will appear here.';
    }
    [titleInput, metaTitle, metaDesc, excerpt].forEach(function (el) {
        el.addEventListener('input', function () { dirty = true; refreshSeo(); });
    });
    titleInput.addEventListener('input', function () { document.getElementById('bfTitleError').style.display = 'none'; });
    refreshSeo();

    /* ---------- Counters ---------- */
    document.querySelectorAll('[data-counter-for]').forEach(function (counter) {
        var field = document.getElementById(counter.getAttribute('data-counter-for'));
        var max = parseInt(counter.getAttribute('data-max'), 10);
        var soft = counter.hasAttribute('data-soft');
        function update() {
            var len = field.value.length;
            counter.textContent = len + ' / ' + max + (soft ? ' recommended' : '');
            counter.classList.toggle('over', len > max);
        }
        field.addEventListener('input', update);
        update();
    });

    /* ---------- Tags ---------- */
    var tagsInput = document.getElementById('bfTags');
    var chips = document.getElementById('bfTagChips');
    function renderTags() {
        var seen = {};
        var tags = tagsInput.value.split(/[,#]+/).map(function (t) { return t.trim(); }).filter(function (t) {
            var k = t.toLowerCase();
            if (!t || seen[k]) return false;
            seen[k] = true; return true;
        }).slice(0, 10);
        chips.innerHTML = '';
        tags.forEach(function (t) {
            var span = document.createElement('span');
            span.className = 'bf-tag';
            span.textContent = '#' + t;
            chips.appendChild(span);
        });
    }
    tagsInput.addEventListener('input', function () { dirty = true; renderTags(); });
    renderTags();

    /* ---------- Cover preview ---------- */
    var coverInput = document.getElementById('bfCoverInput');
    var coverPreview = document.getElementById('bfCoverPreview');
    coverInput.addEventListener('change', function () {
        var file = coverInput.files[0];
        if (!file) return;
        if (file.size > 4 * 1024 * 1024) { alert('Cover images must be smaller than 4MB.'); coverInput.value = ''; return; }
        var reader = new FileReader();
        reader.onload = function (e) { coverPreview.src = e.target.result; coverPreview.style.display = 'block'; };
        reader.readAsDataURL(file);
        document.getElementById('bfCoverLabel').textContent = file.name;
        var rm = document.getElementById('bfRemoveCover');
        if (rm) rm.checked = false;
        dirty = true;
    });

    /* ---------- Publish label (Publish vs Schedule) ---------- */
    function isFutureDate() {
        return publishedAt.value && new Date(publishedAt.value).getTime() > Date.now();
    }
    function refreshPublishLabel() {
        var label = isFutureDate() ? 'Schedule' : (isLive ? 'Update Post' : 'Publish');
        document.getElementById('bfPublishLabel').textContent = label;
        document.getElementById('bfModalConfirmLabel').textContent = 'Confirm & ' + label;
    }
    publishedAt.addEventListener('change', function () { dirty = true; refreshPublishLabel(); });
    refreshPublishLabel();

    /* ---------- Submit helpers ---------- */
    function syncContent() {
        contentField.value = plainText().length === 0 && !quill.root.querySelector('img, iframe') ? '' : quill.root.innerHTML;
    }
    function submitAs(action) {
        actionField.value = action;
        syncContent();
        dirty = false;
        form.submit();
    }

    document.getElementById('bfDraftBtn').addEventListener('click', function () {
        if (!titleInput.value.trim()) {
            document.getElementById('bfTitleError').style.display = 'block';
            titleInput.focus();
            return;
        }
        submitAs('draft');
    });

    /* ---------- Ads confirmation modal ---------- */
    var modal = document.getElementById('bfAdsModal');
    var confirmBtn = document.getElementById('bfModalConfirm');
    var choices = modal.querySelectorAll('.bf-choice');

    function selectChoice(value) {
        choices.forEach(function (c) {
            var match = c.getAttribute('data-value') === value;
            c.classList.toggle('selected', match);
            c.querySelector('input').checked = match;
        });
        confirmBtn.disabled = !(value === '0' || value === '1');
    }
    choices.forEach(function (c) {
        c.addEventListener('click', function () { selectChoice(c.getAttribute('data-value')); });
    });

    function openModal() {
        selectChoice(showAdsField.value);
        document.getElementById('bfSumTitle').textContent = titleInput.value.trim() || '—';
        document.getElementById('bfSumWhen').textContent = isFutureDate()
            ? new Date(publishedAt.value).toLocaleString([], { dateStyle: 'medium', timeStyle: 'short' })
            : 'Immediately';
        modal.classList.add('show');
        document.body.style.overflow = 'hidden';
    }
    function closeModal() {
        modal.classList.remove('show');
        document.body.style.overflow = '';
    }

    document.getElementById('bfPublishBtn').addEventListener('click', function () {
        var ok = true;
        if (!titleInput.value.trim()) {
            document.getElementById('bfTitleError').style.display = 'block';
            titleInput.focus();
            ok = false;
        }
        if (plainText().length < 50) {
            document.getElementById('bfContentError').style.display = 'block';
            if (ok) quill.focus();
            ok = false;
        }
        if (ok) openModal();
    });
    document.getElementById('bfModalCancel').addEventListener('click', closeModal);
    modal.addEventListener('click', function (e) { if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && modal.classList.contains('show')) closeModal(); });

    confirmBtn.addEventListener('click', function () {
        var chosen = modal.querySelector('input[name="bf_ads_choice"]:checked');
        if (!chosen) return;
        showAdsField.value = chosen.value;
        confirmBtn.disabled = true;
        confirmBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Publishing…';
        submitAs('publish');
    });

    // Server rejected publish because ads consent was missing -> reopen the dialog
    @if($errors->has('show_ads'))
        openModal();
    @endif

    /* ---------- Unsaved changes guard ---------- */
    form.addEventListener('change', function () { dirty = true; });
    window.addEventListener('beforeunload', function (e) {
        if (!dirty) return;
        e.preventDefault();
        e.returnValue = '';
    });
})();
</script>
