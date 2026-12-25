<?php

namespace App\Http\Middleware;

use App\Services\SeoService;
use App\Services\SeoSettings;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class InjectSeoMetaMiddleware
{
    /**
     * Generic placeholder descriptions present in legacy Blade views that
     * should be upgraded with dynamic route-specific meta descriptions.
     *
     * @var array<int, string>
     */
    protected const GENERIC_DESCRIPTION_PATTERNS = [
        '/^Explore constitution laws on Legals Forum\.?$/i',
        '/^Browse and search Ghana case laws including Supreme Court/i',
        '/^Read and search the Post-1992 Legislation /i',
        '/^Read and search the Pre-1992 Legislation /i',
        '/^Read and search the Constitution of the Republic of Ghana 1992/i',
    ];

    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        if (!$request->isMethod('GET') && !$request->isMethod('HEAD')) {
            return $response;
        }

        if ($request->ajax() || $request->wantsJson() || $request->expectsJson()) {
            return $response;
        }

        if (strtolower((string) $request->header('Sec-Fetch-Dest')) === 'iframe') {
            return $response;
        }

        if (!($response instanceof Response)) {
            return $response;
        }

        if ($response->headers->has('Content-Disposition')) {
            return $response;
        }

        $statusCode = $response->getStatusCode();
        if ($statusCode < 200 || $statusCode >= 300) {
            return $response;
        }

        $contentType = (string) $response->headers->get('Content-Type', '');
        if ($contentType !== '' && stripos($contentType, 'text/html') === false) {
            return $response;
        }

        // Skip raw discovery routes
        $path = trim($request->path(), '/');
        if (in_array($path, ['robots.txt', 'llms.txt', 'sitemap.xml', 'feed.xml', 'rss.xml'], true) || fnmatch('sitemap-*.xml', $path)) {
            return $response;
        }

        try {
            $seo = app(SeoService::class)->resolve($request);
        } catch (\Throwable $e) {
            return $response;
        }

        // Always emit X-Robots-Tag header for non-indexable HTML pages (including print/plain/pdf)
        if (!empty($seo['noindex'])) {
            $response->headers->set('X-Robots-Tag', 'noindex, follow');
        }

        if ($request->isMethod('HEAD')) {
            return $response;
        }

        $content = $response->getContent();
        if (!is_string($content) || $content === '' || stripos($content, '<html') === false || stripos($content, '</head>') === false) {
            return $response;
        }

        // Avoid double injection
        if (stripos($content, 'id="lf-seo-meta-end"') !== false) {
            return $response;
        }

        // Split head so regex checks only inspect <head>...</head>
        if (!preg_match('/<head\b[^>]*>(.*?)<\/head>/is', $content, $headMatch, PREG_OFFSET_CAPTURE)) {
            return $response;
        }

        $headFull = $headMatch[0][0];
        $headOffset = $headMatch[0][1];
        $headInner = $headMatch[1][0];
        $headInnerOffset = $headMatch[1][1];

        $updatedHeadInner = $headInner;
        $modified = false;

        // 1. Update <title> if forced or currently blank
        $seoTitle = trim((string) ($seo['title'] ?? ''));
        if ($seoTitle !== '') {
            $escapedTitle = e($seoTitle);
            if (preg_match('/<title\b[^>]*>(.*?)<\/title>/is', $updatedHeadInner, $tMatch)) {
                $existingTitle = trim(html_entity_decode(strip_tags($tMatch[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                if (!empty($seo['force_title']) || $existingTitle === '') {
                    $updatedHeadInner = preg_replace('/<title\b[^>]*>.*?<\/title>/is', '<title>' . $escapedTitle . '</title>', $updatedHeadInner, 1);
                    $modified = true;
                } else {
                    // Preserve specific page title for OG/Twitter tags
                    $seo['title'] = $existingTitle;
                }
            } else {
                $updatedHeadInner .= "\n    <title>{$escapedTitle}</title>";
                $modified = true;
            }
        }

        // 2. Replace empty or generic <meta name="description">
        $seoDesc = trim((string) ($seo['description'] ?? ''));
        $hasDescriptionTag = (bool) preg_match('/<meta\s+[^>]*name=["\']description["\'][^>]*>/i', $updatedHeadInner, $descMatch);
        if ($hasDescriptionTag && $seoDesc !== '') {
            $existingDesc = '';
            if (preg_match('/content=["\']([^"\']*)["\']/i', $descMatch[0], $cMatch)) {
                $existingDesc = trim(html_entity_decode($cMatch[1], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            }
            $isGeneric = $existingDesc === '';
            if (!$isGeneric) {
                foreach (self::GENERIC_DESCRIPTION_PATTERNS as $pat) {
                    if (preg_match($pat, $existingDesc)) {
                        $isGeneric = true;
                        break;
                    }
                }
            }
            if ($isGeneric) {
                $replacementMeta = '<meta name="description" content="' . e($seoDesc) . '">';
                $updatedHeadInner = str_replace($descMatch[0], $replacementMeta, $updatedHeadInner);
                $modified = true;
            } else {
                $seo['description'] = $existingDesc;
            }
        }

        // 3. Build SEO tags block (only emit tags not already present in <head>)
        $tags = [];
        if (!$hasDescriptionTag && $seoDesc !== '') {
            $tags[] = '<meta name="description" content="' . e($seoDesc) . '">';
        }

        if (!preg_match('/<meta\s+[^>]*name=["\']robots["\']/i', $updatedHeadInner)) {
            $tags[] = '<meta name="robots" content="' . e($seo['robots']) . '">';
        }

        if (empty($seo['noindex'])) {
            if (!empty($seo['keywords']) && !preg_match('/<meta\s+[^>]*name=["\']keywords["\']/i', $updatedHeadInner)) {
                $tags[] = '<meta name="keywords" content="' . e($seo['keywords']) . '">';
            }

            if (!empty($seo['canonical']) && !preg_match('/<link\s+[^>]*rel=["\']canonical["\']/i', $updatedHeadInner)) {
                $tags[] = '<link rel="canonical" href="' . e($seo['canonical']) . '">';
            }

            if (!preg_match('/type=["\']application\/rss\+xml["\']/i', $updatedHeadInner)) {
                $tags[] = '<link rel="alternate" type="application/rss+xml" title="' . e($seo['site_name'] . ' Feed') . '" href="' . e($seo['base_url'] . '/feed.xml') . '">';
            }

            // Open Graph
            $ogDefaults = [
                'og:site_name' => $seo['site_name'],
                'og:locale' => 'en_GH',
                'og:type' => $seo['og_type'] ?? 'website',
                'og:title' => $seo['title'] ?? $seo['site_name'],
                'og:description' => $seo['description'] ?? '',
                'og:url' => $seo['canonical'] ?? $seo['base_url'],
                'og:image' => $seo['og_image'] ?? '',
                'og:image:alt' => $seo['og_image_alt'] ?? $seo['site_name'],
            ];
            foreach ($ogDefaults as $prop => $val) {
                if ($val !== '' && !preg_match('/<meta\s+[^>]*property=["\']' . preg_quote($prop, '/') . '["\']/i', $updatedHeadInner)) {
                    $tags[] = '<meta property="' . e($prop) . '" content="' . e($val) . '">';
                }
            }

            if (($seo['og_type'] ?? '') === 'article') {
                if (!empty($seo['published_time']) && !preg_match('/property=["\']article:published_time["\']/i', $updatedHeadInner)) {
                    $tags[] = '<meta property="article:published_time" content="' . e($seo['published_time']) . '">';
                }
                if (!empty($seo['modified_time']) && !preg_match('/property=["\']article:modified_time["\']/i', $updatedHeadInner)) {
                    $tags[] = '<meta property="article:modified_time" content="' . e($seo['modified_time']) . '">';
                }
                if (!empty($seo['section']) && !preg_match('/property=["\']article:section["\']/i', $updatedHeadInner)) {
                    $tags[] = '<meta property="article:section" content="' . e($seo['section']) . '">';
                }
            }

            // Twitter Cards
            $twHandle = trim(SeoSettings::get('seo_twitter_handle', ''));
            $twDefaults = [
                'twitter:card' => 'summary_large_image',
                'twitter:title' => $seo['title'] ?? $seo['site_name'],
                'twitter:description' => $seo['description'] ?? '',
                'twitter:image' => $seo['og_image'] ?? '',
            ];
            if ($twHandle !== '') {
                $twDefaults['twitter:site'] = str_starts_with($twHandle, '@') ? $twHandle : '@' . $twHandle;
            }
            foreach ($twDefaults as $name => $val) {
                if ($val !== '' && !preg_match('/<meta\s+[^>]*name=["\']' . preg_quote($name, '/') . '["\']/i', $updatedHeadInner)) {
                    $tags[] = '<meta name="' . e($name) . '" content="' . e($val) . '">';
                }
            }

            // Search Console & Bing Verification
            $googleVerify = trim(SeoSettings::get('seo_google_verification', ''));
            if ($googleVerify !== '' && !preg_match('/name=["\']google-site-verification["\']/i', $updatedHeadInner)) {
                $tags[] = '<meta name="google-site-verification" content="' . e($googleVerify) . '">';
            }

            $bingVerify = trim(SeoSettings::get('seo_bing_verification', ''));
            if ($bingVerify !== '' && !preg_match('/name=["\']msvalidate\.01["\']/i', $updatedHeadInner)) {
                $tags[] = '<meta name="msvalidate.01" content="' . e($bingVerify) . '">';
            }

            // GA4 Measurement ID
            $ga4Id = SeoSettings::ga4MeasurementId();
            if ($ga4Id !== '' && stripos($updatedHeadInner, $ga4Id) === false) {
                $tags[] = '<script async src="https://www.googletagmanager.com/gtag/js?id=' . e($ga4Id) . '"></script>';
                $tags[] = "<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','" . e($ga4Id) . "');</script>";
            }

            // Structured Data JSON-LD
            if (!empty($seo['schemas']) && is_array($seo['schemas'])) {
                foreach ($seo['schemas'] as $schema) {
                    $json = json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
                    if ($json !== false) {
                        // Prevent accidental </script> breakout
                        $safeJson = str_replace('</', '<\/', $json);
                        $tags[] = '<script type="application/ld+json">' . $safeJson . '</script>';
                    }
                }
            }
        }

        $tags[] = '<meta id="lf-seo-meta-end" name="lf-seo-ready" content="1">';

        $snippet = "\n    <!-- SEO Meta & Structured Data -->\n    " . implode("\n    ", $tags) . "\n";
        $updatedHeadInner .= $snippet;
        $modified = true;

        if ($modified) {
            $content = substr_replace($content, $updatedHeadInner, $headInnerOffset, strlen($headInner));
            $response->setContent($content);
            $response->headers->remove('Content-Length');
        }

        return $response;
    }
}
