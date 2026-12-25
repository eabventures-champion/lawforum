@extends('layouts.admin')

@section('title', 'SEO & Growth Center')

@section('content')
<div class="page-header" style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 16px;">
    <div>
        <h1 class="page-title">SEO &amp; Growth Center</h1>
        <p class="page-subtitle">Manage crawlability, sitemaps, structured data, analytics, Search Console verification, and IndexNow pings for {{ $baseUrl }}.</p>
    </div>
    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
        <form action="{{ route('admin.seo-settings.regenerate-sitemaps') }}" method="POST" style="margin: 0;">
            @csrf
            <button type="submit" class="btn-primary" style="background: #0f766e; border: none; border-radius: 10px; padding: 10px 16px; color: #fff; font-weight: 600; cursor: pointer;">
                <i class="fa-solid fa-arrows-rotate"></i> Rebuild Sitemaps
            </button>
        </form>
        <form action="{{ route('admin.seo-settings.ping-indexnow') }}" method="POST" style="margin: 0;">
            @csrf
            <button type="submit" class="btn-primary" style="background: #2563eb; border: none; border-radius: 10px; padding: 10px 16px; color: #fff; font-weight: 600; cursor: pointer;">
                <i class="fa-solid fa-paper-plane"></i> Ping IndexNow
            </button>
        </form>
    </div>
</div>

@if(session('success'))
    <div style="background: rgba(16, 185, 129, 0.14); border: 1px solid rgba(16, 185, 129, 0.35); color: #6ee7b7; padding: 12px 16px; border-radius: 12px; margin-bottom: 18px;">
        <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div style="background: rgba(239, 68, 68, 0.14); border: 1px solid rgba(239, 68, 68, 0.35); color: #fca5a5; padding: 12px 16px; border-radius: 12px; margin-bottom: 18px;">
        <i class="fa-solid fa-triangle-exclamation"></i> {{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div style="background: rgba(239, 68, 68, 0.14); border: 1px solid rgba(239, 68, 68, 0.35); color: #fca5a5; padding: 12px 16px; border-radius: 12px; margin-bottom: 18px;">
        <ul style="margin: 0; padding-left: 18px;">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- KPI Overview Cards --}}
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div class="card-table" style="padding: 18px 20px;">
        <div style="font-size: 11px; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.06em;">SEO Readiness Score</div>
        <div style="font-size: 28px; font-weight: 800; color: {{ $scorePercent >= 80 ? '#34d399' : '#fbbf24' }}; margin-top: 4px;">{{ $scorePercent }}%</div>
        <div style="font-size: 12px; color: var(--text-secondary); margin-top: 2px;">Checks configured &amp; live</div>
    </div>
    <div class="card-table" style="padding: 18px 20px;">
        <div style="font-size: 11px; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.06em;">Indexable URLs</div>
        <div style="font-size: 28px; font-weight: 800; color: #38bdf8; margin-top: 4px;">{{ number_format($stats['total_indexable']) }}</div>
        <div style="font-size: 12px; color: var(--text-secondary); margin-top: 2px;">Across sharded sitemaps</div>
    </div>
    <div class="card-table" style="padding: 18px 20px;">
        <div style="font-size: 11px; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.06em;">Laws &amp; Constitutions</div>
        <div style="font-size: 28px; font-weight: 800; color: var(--text-primary); margin-top: 4px;">{{ number_format($stats['new_laws'] + $stats['existing_laws'] + $stats['ghana_articles'] + $stats['world_constitutions']) }}</div>
        <div style="font-size: 12px; color: var(--text-secondary); margin-top: 2px;">{{ number_format($stats['new_laws']) }} New · {{ number_format($stats['existing_laws']) }} Existing</div>
    </div>
    <div class="card-table" style="padding: 18px 20px;">
        <div style="font-size: 11px; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.06em;">Case Laws &amp; Blog</div>
        <div style="font-size: 28px; font-weight: 800; color: var(--text-primary); margin-top: 4px;">{{ number_format($stats['case_laws'] + $stats['blog_posts']) }}</div>
        <div style="font-size: 12px; color: var(--text-secondary); margin-top: 2px;">{{ number_format($stats['gh_cases']) }} Ghana Cases · {{ number_format($stats['blog_posts']) }} Posts</div>
    </div>
</div>

{{-- Discovery Endpoints Strip --}}
<div class="card-table" style="padding: 18px 22px; margin-bottom: 24px;">
    <div style="font-size: 13px; font-weight: 700; color: var(--text-primary); margin-bottom: 12px;">
        <i class="fa-solid fa-sitemap" style="color: #10b981;"></i> Live Discovery Endpoints
    </div>
    <div style="display: flex; flex-wrap: wrap; gap: 10px;">
        <a href="{{ url('/sitemap') }}" target="_blank" style="padding: 7px 12px; border-radius: 8px; background: rgba(16, 185, 129, 0.22); color: #6ee7b7; font-size: 12.5px; font-weight: 700; text-decoration: none;">/sitemap (HTML)</a>
        <a href="{{ url('/sitemap.xml') }}" target="_blank" style="padding: 7px 12px; border-radius: 8px; background: rgba(16, 185, 129, 0.12); color: #34d399; font-size: 12.5px; text-decoration: none;">/sitemap.xml</a>
        <a href="{{ url('/sitemap-static.xml') }}" target="_blank" style="padding: 7px 12px; border-radius: 8px; background: rgba(56, 189, 248, 0.12); color: #7dd3fc; font-size: 12.5px; text-decoration: none;">/sitemap-static.xml</a>
        <a href="{{ url('/sitemap-constitutions.xml') }}" target="_blank" style="padding: 7px 12px; border-radius: 8px; background: rgba(56, 189, 248, 0.12); color: #7dd3fc; font-size: 12.5px; text-decoration: none;">/sitemap-constitutions.xml</a>
        <a href="{{ url('/sitemap-new-laws-1.xml') }}" target="_blank" style="padding: 7px 12px; border-radius: 8px; background: rgba(56, 189, 248, 0.12); color: #7dd3fc; font-size: 12.5px; text-decoration: none;">/sitemap-new-laws-1.xml</a>
        <a href="{{ url('/sitemap-existing-laws-1.xml') }}" target="_blank" style="padding: 7px 12px; border-radius: 8px; background: rgba(56, 189, 248, 0.12); color: #7dd3fc; font-size: 12.5px; text-decoration: none;">/sitemap-existing-laws-1.xml</a>
        <a href="{{ url('/sitemap-case-laws-1.xml') }}" target="_blank" style="padding: 7px 12px; border-radius: 8px; background: rgba(56, 189, 248, 0.12); color: #7dd3fc; font-size: 12.5px; text-decoration: none;">/sitemap-case-laws-1.xml</a>
        <a href="{{ url('/sitemap-editorial.xml') }}" target="_blank" style="padding: 7px 12px; border-radius: 8px; background: rgba(56, 189, 248, 0.12); color: #7dd3fc; font-size: 12.5px; text-decoration: none;">/sitemap-editorial.xml</a>
        <a href="{{ url('/robots.txt') }}" target="_blank" style="padding: 7px 12px; border-radius: 8px; background: rgba(148, 163, 184, 0.14); color: #cbd5e1; font-size: 12.5px; text-decoration: none;">/robots.txt</a>
        <a href="{{ url('/llms.txt') }}" target="_blank" style="padding: 7px 12px; border-radius: 8px; background: rgba(167, 139, 250, 0.14); color: #c4b5fd; font-size: 12.5px; text-decoration: none;">/llms.txt</a>
        <a href="{{ url('/feed.xml') }}" target="_blank" style="padding: 7px 12px; border-radius: 8px; background: rgba(251, 191, 36, 0.14); color: #fcd34d; font-size: 12.5px; text-decoration: none;">/feed.xml</a>
    </div>
</div>

<div style="display: grid; grid-template-columns: minmax(0, 1.4fr) minmax(0, 1fr); gap: 24px; align-items: start;">
    {{-- Settings Form --}}
    <div class="card-table" style="padding: 28px;">
        <h2 style="font-size: 16px; font-weight: 700; color: var(--text-primary); margin: 0 0 18px 0;">
            <i class="fa-solid fa-sliders" style="color: #38bdf8;"></i> SEO Configuration
        </h2>
        <form action="{{ route('admin.seo-settings.update') }}" method="POST">
            @csrf

            <div style="margin-bottom: 20px; padding: 16px 18px; border-radius: 12px; background: var(--bg-secondary); border: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center; gap: 16px;">
                <div>
                    <div style="font-size: 14px; font-weight: 600; color: var(--text-primary);">Open Legal Corpus Indexing</div>
                    <div style="font-size: 12px; color: var(--text-secondary); margin-top: 2px;">Allow Googlebot &amp; organic search visitors to open public laws, constitution &amp; case pages directly (scroll/reading gates still enforce subscriptions).</div>
                </div>
                <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer; flex-shrink: 0;">
                    <input type="checkbox" name="seo_open_corpus_indexing" value="1" {{ old('seo_open_corpus_indexing', $settings['seo_open_corpus_indexing']) == '1' ? 'checked' : '' }} style="width: 18px; height: 18px;">
                </label>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                <div>
                    <label style="display: block; font-size: 12.5px; color: var(--text-secondary); margin-bottom: 6px;">Site Name</label>
                    <input type="text" name="seo_site_name" value="{{ old('seo_site_name', $settings['seo_site_name']) }}" class="form-control" style="width: 100%; padding: 10px 12px; border-radius: 8px; background: var(--bg-secondary); border: 1px solid var(--border-color); color: var(--text-primary);">
                </div>
                <div>
                    <label style="display: block; font-size: 12.5px; color: var(--text-secondary); margin-bottom: 6px;">Twitter / X Handle (optional)</label>
                    <input type="text" name="seo_twitter_handle" placeholder="@legalsforum" value="{{ old('seo_twitter_handle', $settings['seo_twitter_handle']) }}" class="form-control" style="width: 100%; padding: 10px 12px; border-radius: 8px; background: var(--bg-secondary); border: 1px solid var(--border-color); color: var(--text-primary);">
                </div>
            </div>

            <div style="margin-bottom: 14px;">
                <label style="display: block; font-size: 12.5px; color: var(--text-secondary); margin-bottom: 6px;">Default Title</label>
                <input type="text" name="seo_default_title" value="{{ old('seo_default_title', $settings['seo_default_title']) }}" class="form-control" style="width: 100%; padding: 10px 12px; border-radius: 8px; background: var(--bg-secondary); border: 1px solid var(--border-color); color: var(--text-primary);">
            </div>

            <div style="margin-bottom: 14px;">
                <label style="display: block; font-size: 12.5px; color: var(--text-secondary); margin-bottom: 6px;">Default Meta Description</label>
                <textarea name="seo_default_description" rows="3" class="form-control" style="width: 100%; padding: 10px 12px; border-radius: 8px; background: var(--bg-secondary); border: 1px solid var(--border-color); color: var(--text-primary);">{{ old('seo_default_description', $settings['seo_default_description']) }}</textarea>
            </div>

            <div style="margin-bottom: 14px;">
                <label style="display: block; font-size: 12.5px; color: var(--text-secondary); margin-bottom: 6px;">Default Meta Keywords</label>
                <textarea name="seo_default_keywords" rows="2" class="form-control" style="width: 100%; padding: 10px 12px; border-radius: 8px; background: var(--bg-secondary); border: 1px solid var(--border-color); color: var(--text-primary);">{{ old('seo_default_keywords', $settings['seo_default_keywords']) }}</textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                <div>
                    <label style="display: block; font-size: 12.5px; color: var(--text-secondary); margin-bottom: 6px;">Default Open Graph Image</label>
                    <input type="text" name="seo_default_og_image" placeholder="/logo/legalsforumtagline.jpg" value="{{ old('seo_default_og_image', $settings['seo_default_og_image']) }}" class="form-control" style="width: 100%; padding: 10px 12px; border-radius: 8px; background: var(--bg-secondary); border: 1px solid var(--border-color); color: var(--text-primary);">
                </div>
                <div>
                    <label style="display: block; font-size: 12.5px; color: var(--text-secondary); margin-bottom: 6px;">Canonical Base URL (optional)</label>
                    <input type="text" name="seo_canonical_base_url" placeholder="https://legalsforum.com" value="{{ old('seo_canonical_base_url', $settings['seo_canonical_base_url']) }}" class="form-control" style="width: 100%; padding: 10px 12px; border-radius: 8px; background: var(--bg-secondary); border: 1px solid var(--border-color); color: var(--text-primary);">
                </div>
            </div>

            <div style="border-top: 1px solid var(--border-color); margin: 20px 0; padding-top: 18px;">
                <h3 style="font-size: 14px; font-weight: 700; color: var(--text-primary); margin: 0 0 14px 0;">Webmaster Verification &amp; Analytics</h3>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                    <div>
                        <label style="display: block; font-size: 12.5px; color: var(--text-secondary); margin-bottom: 6px;">Google Search Console Token</label>
                        <input type="text" name="seo_google_verification" placeholder="google-site-verification content" value="{{ old('seo_google_verification', $settings['seo_google_verification']) }}" class="form-control" style="width: 100%; padding: 10px 12px; border-radius: 8px; background: var(--bg-secondary); border: 1px solid var(--border-color); color: var(--text-primary);">
                    </div>
                    <div>
                        <label style="display: block; font-size: 12.5px; color: var(--text-secondary); margin-bottom: 6px;">Bing Webmaster Token</label>
                        <input type="text" name="seo_bing_verification" placeholder="msvalidate.01 content" value="{{ old('seo_bing_verification', $settings['seo_bing_verification']) }}" class="form-control" style="width: 100%; padding: 10px 12px; border-radius: 8px; background: var(--bg-secondary); border: 1px solid var(--border-color); color: var(--text-primary);">
                    </div>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                    <div>
                        <label style="display: block; font-size: 12.5px; color: var(--text-secondary); margin-bottom: 6px;">GA4 Measurement ID</label>
                        <input type="text" name="seo_ga4_measurement_id" placeholder="G-XXXXXXXXXX" value="{{ old('seo_ga4_measurement_id', $settings['seo_ga4_measurement_id']) }}" class="form-control" style="width: 100%; padding: 10px 12px; border-radius: 8px; background: var(--bg-secondary); border: 1px solid var(--border-color); color: var(--text-primary);">
                    </div>
                    <div>
                        <label style="display: block; font-size: 12.5px; color: var(--text-secondary); margin-bottom: 6px;">IndexNow API Key</label>
                        <input type="text" name="seo_indexnow_key" placeholder="8-128 letters, digits, hyphens" value="{{ old('seo_indexnow_key', $settings['seo_indexnow_key']) }}" class="form-control" style="width: 100%; padding: 10px 12px; border-radius: 8px; background: var(--bg-secondary); border: 1px solid var(--border-color); color: var(--text-primary);">
                    </div>
                </div>
            </div>

            <button type="submit" style="background: #10b981; color: #062118; border: none; border-radius: 10px; padding: 11px 22px; font-weight: 700; cursor: pointer;">
                <i class="fa-solid fa-floppy-disk"></i> Save SEO Settings
            </button>
        </form>
    </div>

    {{-- Live Checklist --}}
    <div class="card-table" style="padding: 24px;">
        <h2 style="font-size: 16px; font-weight: 700; color: var(--text-primary); margin: 0 0 14px 0;">
            <i class="fa-solid fa-list-check" style="color: #10b981;"></i> Live SEO Health Checklist
        </h2>
        <div style="display: flex; flex-direction: column; gap: 10px;">
            @foreach($checklist as $item)
                <div style="display: flex; align-items: flex-start; gap: 10px; padding: 10px 12px; border-radius: 10px; background: var(--bg-secondary); border: 1px solid var(--border-color);">
                    <i class="fa-solid {{ $item['ok'] ? 'fa-circle-check' : 'fa-circle-exclamation' }}" style="color: {{ $item['ok'] ? '#34d399' : '#fbbf24' }}; margin-top: 2px;"></i>
                    <div>
                        <div style="font-size: 13px; font-weight: 600; color: var(--text-primary);">{{ $item['label'] }}</div>
                        <div style="font-size: 11.5px; color: var(--text-secondary); margin-top: 2px;">{{ $item['detail'] }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
