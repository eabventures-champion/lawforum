<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SeoSettings;
use App\Services\SitemapService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SeoSettingController extends Controller
{
    public function index(Request $request, SitemapService $sitemaps)
    {
        $settings = SeoSettings::all();
        $baseUrl = SeoSettings::baseUrl($request);
        $stats = $sitemaps->getInventoryStats();

        $isHttps = str_starts_with(strtolower($baseUrl), 'https://');
        $openCorpus = SeoSettings::isOpenCorpusIndexingEnabled();
        $ga4Id = SeoSettings::ga4MeasurementId();
        $googleVerify = trim($settings['seo_google_verification']);
        $bingVerify = trim($settings['seo_bing_verification']);
        $indexNowKey = SeoSettings::indexNowKey();

        $checklist = [
            [
                'label' => 'HTTPS Canonical Base URL',
                'ok' => $isHttps,
                'detail' => $baseUrl,
            ],
            [
                'label' => 'Open Legal Corpus Indexing',
                'ok' => $openCorpus,
                'detail' => $openCorpus ? 'Crawlers can directly index public laws, constitution & cases' : 'Disabled — public corpus redirects to /get-started',
            ],
            [
                'label' => 'Dynamic XML Sitemap Index',
                'ok' => true,
                'detail' => $baseUrl . '/sitemap.xml (' . number_format($stats['total_indexable']) . ' URLs)',
            ],
            [
                'label' => 'Robots.txt & AI Directory (llms.txt)',
                'ok' => true,
                'detail' => '/robots.txt, /llms.txt & /feed.xml active',
            ],
            [
                'label' => '301 Canonical Prefix Consolidation',
                'ok' => true,
                'detail' => 'Duplicate legislation prefixes redirect 301 to /new-laws & /existing-laws',
            ],
            [
                'label' => 'Structured Data (Schema.org JSON-LD)',
                'ok' => true,
                'detail' => 'Organization, WebSite SearchAction, FAQPage, Legislation, Case Law, BlogPosting & Breadcrumbs',
            ],
            [
                'label' => 'Google Search Console Verification',
                'ok' => $googleVerify !== '',
                'detail' => $googleVerify !== '' ? 'Meta tag active on all public pages' : 'Add your google-site-verification token below',
            ],
            [
                'label' => 'Google Analytics 4 (GA4)',
                'ok' => $ga4Id !== '',
                'detail' => $ga4Id !== '' ? 'Tracking active (' . $ga4Id . ')' : 'Add your G-XXXXXXXXXX measurement ID below',
            ],
            [
                'label' => 'Bing Webmaster Tools Verification',
                'ok' => $bingVerify !== '',
                'detail' => $bingVerify !== '' ? 'Meta tag active on all public pages' : 'Add your msvalidate.01 token below',
            ],
            [
                'label' => 'IndexNow Instant Indexing Key',
                'ok' => $indexNowKey !== '',
                'detail' => $indexNowKey !== '' ? "Hosted at {$baseUrl}/{$indexNowKey}.txt" : 'Generate or enter an 8–128 char key to notify Bing/Yandex',
            ],
        ];

        $passedCount = count(array_filter($checklist, fn (array $item) => $item['ok']));
        $scorePercent = (int) round(($passedCount / max(1, count($checklist))) * 100);

        return view('admin.seo_settings.index', compact('settings', 'baseUrl', 'stats', 'checklist', 'scorePercent'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'seo_open_corpus_indexing' => 'nullable|in:0,1,on,true',
            'seo_site_name' => 'nullable|string|max:80',
            'seo_default_title' => 'nullable|string|max:120',
            'seo_default_description' => 'nullable|string|max:260',
            'seo_default_keywords' => 'nullable|string|max:500',
            'seo_default_og_image' => 'nullable|string|max:255',
            'seo_twitter_handle' => 'nullable|string|max:60',
            'seo_google_verification' => 'nullable|string|max:200',
            'seo_bing_verification' => 'nullable|string|max:200',
            'seo_ga4_measurement_id' => ['nullable', 'string', 'max:32', 'regex:/^$|^G-[A-Za-z0-9]+$/'],
            'seo_indexnow_key' => ['nullable', 'string', 'max:128', 'regex:/^$|^[A-Za-z0-9\-]{8,128}$/'],
            'seo_canonical_base_url' => ['nullable', 'string', 'max:255', 'regex:/^$|^https?:\/\/[A-Za-z0-9.\-:\[\]]+(\/.*)?$/i'],
        ], [
            'seo_ga4_measurement_id.regex' => 'GA4 Measurement ID must match the format G-XXXXXXXXXX.',
            'seo_indexnow_key.regex' => 'IndexNow key must be 8–128 characters using letters, numbers, or hyphens.',
            'seo_canonical_base_url.regex' => 'Canonical base URL must start with http:// or https://.',
        ]);

        SeoSettings::set('seo_open_corpus_indexing', $request->boolean('seo_open_corpus_indexing') ? '1' : '0');

        $stringKeys = [
            'seo_site_name',
            'seo_default_title',
            'seo_default_description',
            'seo_default_keywords',
            'seo_default_og_image',
            'seo_twitter_handle',
            'seo_google_verification',
            'seo_bing_verification',
            'seo_ga4_measurement_id',
            'seo_indexnow_key',
            'seo_canonical_base_url',
        ];

        foreach ($stringKeys as $key) {
            $value = trim((string) ($validated[$key] ?? ''));
            if ($key === 'seo_ga4_measurement_id') {
                $value = strtoupper($value);
            }
            if ($key === 'seo_canonical_base_url') {
                $value = rtrim($value, '/');
            }
            SeoSettings::set($key, $value);
        }

        SeoSettings::clearCache();
        SitemapService::clearCache();

        return redirect()->route('admin.seo-settings.index')
            ->with('success', 'SEO settings updated and sitemap caches refreshed.');
    }

    public function regenerateSitemaps(Request $request, SitemapService $sitemaps)
    {
        SeoSettings::clearCache();
        SitemapService::clearCache();
        $baseUrl = SeoSettings::baseUrl($request);
        $sitemaps->buildIndexXml($baseUrl);
        $stats = $sitemaps->getInventoryStats();

        return redirect()->route('admin.seo-settings.index')
            ->with('success', 'Sitemap cache cleared and rebuilt with ' . number_format($stats['total_indexable']) . ' indexable URLs.');
    }

    public function pingIndexNow(Request $request, SitemapService $sitemaps)
    {
        $key = SeoSettings::indexNowKey();
        if ($key === '') {
            return redirect()->route('admin.seo-settings.index')
                ->with('error', 'Please save a valid IndexNow key (8–128 alphanumeric/hyphen characters) before pinging.');
        }

        $baseUrl = SeoSettings::baseUrl($request);
        $host = parse_url($baseUrl, PHP_URL_HOST) ?: 'legalsforum.com';
        $urls = $sitemaps->collectPriorityUrls($baseUrl);

        try {
            $response = Http::timeout(10)->post('https://api.indexnow.org/indexnow', [
                'host' => $host,
                'key' => $key,
                'keyLocation' => "{$baseUrl}/{$key}.txt",
                'urlList' => $urls,
            ]);

            if ($response->successful()) {
                return redirect()->route('admin.seo-settings.index')
                    ->with('success', 'IndexNow ping accepted (' . $response->status() . ') for ' . count($urls) . ' priority URLs.');
            }

            return redirect()->route('admin.seo-settings.index')
                ->with('error', 'IndexNow returned HTTP ' . $response->status() . '. Verify your key file is reachable at ' . "{$baseUrl}/{$key}.txt");
        } catch (\Throwable $e) {
            return redirect()->route('admin.seo-settings.index')
                ->with('error', 'Unable to reach IndexNow API: ' . $e->getMessage());
        }
    }
}
