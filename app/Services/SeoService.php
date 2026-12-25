<?php

namespace App\Services;

use App\AllConstitution;
use App\AmendedTitle;
use App\AmendRegulationAct;
use App\BlogCategory;
use App\BlogPost;
use App\ConstitutionalAct;
use App\ExecutiveAct;
use App\FooterContent;
use App\ForeignLawJudgment;
use App\GhAmendedAct;
use App\GhAmendedArticle;
use App\GhanaAct;
use App\GhanaArticle;
use App\GhLawJudgment;
use App\NewsCategory;
use App\NewsContent;
use App\Post1992Act;
use App\Post1992Article;
use App\Pre1992LegislationAct;
use App\Pre1992LegislationArticle;
use App\ReadingLimitSetting;
use App\RegistrationSetting;
use App\RegulationTitle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SeoService
{
    protected const TRACKING_QUERY_PARAMS = [
        'utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content',
        'fbclid', 'gclid', 'msclkid', 'ref', 'search_text', '_ga', '_gl',
    ];

    /**
     * Resolve full SEO metadata & JSON-LD structured data for the given request.
     *
     * @return array<string, mixed>
     */
    public function resolve(Request $request): array
    {
        $baseUrl = SeoSettings::baseUrl($request);
        $siteName = SeoSettings::get('seo_site_name', 'Legals Forum');
        $path = trim($request->path(), '/');
        $decodedPath = trim(rawurldecode($request->path()), '/');
        $lowerPath = strtolower($decodedPath);

        $noindex = $this->shouldNoindex($request, $lowerPath);
        $canonical = $this->buildCanonicalUrl($request, $baseUrl);

        $meta = [
            'title' => SeoSettings::get('seo_default_title'),
            'force_title' => false,
            'description' => SeoSettings::get('seo_default_description'),
            'keywords' => SeoSettings::get('seo_default_keywords'),
            'canonical' => $canonical,
            'robots' => $noindex
                ? 'noindex, follow'
                : 'index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1',
            'noindex' => $noindex,
            'site_name' => $siteName,
            'og_type' => 'website',
            'og_image' => SeoSettings::absoluteUrl(SeoSettings::get('seo_default_og_image', '/logo/legalsforumtagline.jpg'), $request),
            'og_image_alt' => $siteName . " — Ghana's Premier Legal Research Platform",
            'published_time' => null,
            'modified_time' => null,
            'author' => null,
            'section' => null,
            'base_url' => $baseUrl,
            'schemas' => [],
        ];

        if ($noindex) {
            return $meta;
        }

        // Dispatch route-specific metadata & schema resolvers
        if ($path === '' || $path === '/') {
            return $this->resolveHomepage($meta, $baseUrl, $siteName);
        }

        if ($lowerPath === 'pricing') {
            return $this->resolvePricing($meta, $baseUrl, $siteName);
        }

        if ($lowerPath === 'sitemap') {
            return $this->resolveHtmlSitemap($meta, $baseUrl, $siteName);
        }

        if (str_starts_with($lowerPath, 'constitution_amended')) {
            return $this->resolveGhanaAmendedConstitution($meta, $decodedPath, $baseUrl, $siteName);
        }

        if (str_starts_with($lowerPath, 'constitution')) {
            return $this->resolveConstitution($meta, $decodedPath, $baseUrl, $siteName);
        }

        if ($this->startsWithAny($lowerPath, ['new-laws', 'new_laws', 'new-law', 'post-1992-legislation', 'post_1992_legislation'])) {
            return $this->resolveNewLaws($meta, $decodedPath, $baseUrl, $siteName);
        }

        if ($this->startsWithAny($lowerPath, ['existing-laws', 'existing-law', 'existing_laws', 'pre-1992-legislation', 'pre_1992_legislation'])) {
            return $this->resolveExistingLaws($meta, $decodedPath, $baseUrl, $siteName);
        }

        if (str_starts_with($lowerPath, 'judgement')) {
            return $this->resolveJudgements($meta, $decodedPath, $baseUrl, $siteName);
        }

        if ($lowerPath === 'blog' || str_starts_with($lowerPath, 'blog/')) {
            return $this->resolveBlog($meta, $decodedPath, $request, $baseUrl, $siteName);
        }

        if (str_starts_with($lowerPath, 'news/')) {
            return $this->resolveNews($meta, $decodedPath, $baseUrl, $siteName);
        }

        if ($lowerPath === 'chatroom' || str_starts_with($lowerPath, 'chatroom/')) {
            return $this->resolveCommunityPage($meta, $baseUrl, $siteName,
                'Legal Chatroom & Discussions — Legals Forum',
                'Join Ghanaian lawyers, researchers, and law students discussing statutes, constitutional issues, and recent Supreme Court rulings on Legals Forum.',
                'Chatroom', '/chatroom'
            );
        }

        if ($lowerPath === 'jobs') {
            return $this->resolveCommunityPage($meta, $baseUrl, $siteName,
                'Legal Jobs & Careers in Ghana — Legals Forum',
                'Discover legal jobs, pupillage opportunities, chamber vacancies, and legal research careers across Ghana on Legals Forum.',
                'Legal Jobs', '/jobs'
            );
        }

        if ($lowerPath === 'marketplace') {
            return $this->resolveCommunityPage($meta, $baseUrl, $siteName,
                'Legal Marketplace — Legals Forum',
                'Browse legal services, publications, resources, and professional tools curated for Ghana\'s legal community on Legals Forum.',
                'Marketplace', '/marketplace'
            );
        }

        if (str_starts_with($lowerPath, 'caption/')) {
            return $this->resolveFooterCaption($meta, $decodedPath, $baseUrl, $siteName);
        }

        if (str_starts_with($lowerPath, 'page/')) {
            $slug = trim(substr($decodedPath, 5), '/');
            $label = $this->humanize($slug);
            $meta['title'] = $this->truncateTitle($label . ' — ' . $siteName);
            $meta['description'] = $this->cleanText($label . ' on ' . $siteName . ' — Ghana\'s premier cloud-based legal research platform.');
            $meta['schemas'][] = $this->breadcrumbSchema($baseUrl, [
                ['name' => 'Home', 'url' => '/'],
                ['name' => $label, 'url' => '/' . $decodedPath],
            ]);
            return $meta;
        }

        // Default generic indexable page
        return $meta;
    }

    public function shouldNoindex(Request $request, string $lowerPath): bool
    {
        $exactNoindex = [
            'get-started', 'login', 'register', 'home', 'subscription', 'maintenance', 'scan',
        ];
        if (in_array($lowerPath, $exactNoindex, true)) {
            return true;
        }

        $prefixNoindex = [
            'register/', 'password/', 'email/', 'maintenance/', 'admin', 'accounts/',
            'subscription/', 'process/', 'team/', 'downloads', 'bookmarks', 'notes',
            'impersonate/', 'alexpay/', 'ads/', 'adwoa/', 'account/', 'library',
            'categories', 'set-guest-access',
        ];
        if ($this->startsWithAny($lowerPath, $prefixNoindex)) {
            return true;
        }

        // Search endpoints
        if (
            $lowerPath === 'main_home_search'
            || str_contains($lowerPath, '_index_search')
            || str_starts_with($lowerPath, 'search_')
            || str_starts_with($lowerPath, 'search-')
            || str_contains($lowerPath, '-act-search/')
            || str_contains($lowerPath, '/fetch_data')
            || str_contains($lowerPath, '/ajax-data')
        ) {
            return true;
        }

        // Duplicate print / plain / pdf / filter views
        if (preg_match('#(^|/)(print|plain|pdf)(_|/|$)|/filter/|/print_preview/|/plain_view/|/pdf_view/|/act_pdf/|/expanded-view/|/expanded_view/#i', '/' . $lowerPath)) {
            return true;
        }

        // Filtered/sorted blog listing pages should not dilute canonical /blog
        if ($lowerPath === 'blog' && ($request->filled('q') || $request->filled('sort') || $request->filled('author'))) {
            return true;
        }

        return false;
    }

    protected function buildCanonicalUrl(Request $request, string $baseUrl): string
    {
        $path = '/' . ltrim($request->getPathInfo(), '/');

        // Normalize duplicate law prefixes to canonical prefixes
        $path = preg_replace('#^/(new_laws|new-law|post-1992-legislation|post_1992_legislation)(?=/|$)#i', '/new-laws', $path);
        $path = preg_replace('#^/(existing-law|existing_laws|pre-1992-legislation|pre_1992_legislation)(?=/|$)#i', '/existing-laws', $path);

        if ($path !== '/') {
            $path = rtrim($path, '/');
        }

        // Encode each segment safely without double-encoding
        $segments = explode('/', ltrim($path, '/'));
        $encodedSegments = array_map(function (string $seg): string {
            return $seg === '' ? '' : rawurlencode(rawurldecode($seg));
        }, $segments);
        $normalizedPath = $path === '/' ? '/' : '/' . implode('/', $encodedSegments);

        // Preserve meaningful pagination/category/tag query params, drop tracking noise
        $query = $request->query();
        foreach (self::TRACKING_QUERY_PARAMS as $trackingKey) {
            unset($query[$trackingKey]);
        }

        if (isset($query['page']) && (int) $query['page'] <= 1) {
            unset($query['page']);
        }

        $queryStr = !empty($query) ? '?' . http_build_query($query) : '';

        return $baseUrl . $normalizedPath . $queryStr;
    }

    protected function resolveHomepage(array $meta, string $baseUrl, string $siteName): array
    {
        $logoUrl = SeoSettings::absoluteUrl('/logo/LegalsForum.png');

        $orgSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => $siteName,
            'url' => $baseUrl,
            'logo' => $logoUrl,
            'description' => $meta['description'],
        ];

        try {
            if (Schema::hasTable('registration_settings') && RegistrationSetting::shouldDisplayFooterContact()) {
                $phone = RegistrationSetting::getFooterContactPhone();
                if ($phone !== '') {
                    $orgSchema['contactPoint'] = [
                        '@type' => 'ContactPoint',
                        'telephone' => $phone,
                        'contactType' => 'customer support',
                        'areaServed' => 'GH',
                    ];
                }
            }
        } catch (\Throwable $e) {
            // Optional contact point
        }

        $websiteSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => $siteName,
            'url' => $baseUrl,
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => $baseUrl . '/main_home_search?q={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ];

        $faqSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => [
                [
                    '@type' => 'Question',
                    'name' => 'Where can I read the 1992 Constitution of Ghana online?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'You can read, browse by chapter and article, and search the full 1992 Constitution of the Republic of Ghana and its amendments on Legals Forum at ' . $baseUrl . '/constitution/Republic/Ghana/1.',
                    ],
                ],
                [
                    '@type' => 'Question',
                    'name' => 'Does Legals Forum include Ghana Acts of Parliament and subsidiary legislation?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'Yes. Legals Forum indexes Fourth Republic (Post-1992) Acts of Parliament, Legislative Instruments (Regulations), Constitutional Instruments, Executive Instruments, and Amendments.',
                    ],
                ],
                [
                    '@type' => 'Question',
                    'name' => 'Can I search Ghana Supreme Court, Court of Appeal, and High Court judgments?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'Yes. Legals Forum provides a searchable database of Ghanaian case law spanning the Supreme Court, Court of Appeal, High Court, Circuit Court, and District Court, alongside foreign judgments.',
                    ],
                ],
                [
                    '@type' => 'Question',
                    'name' => 'Are Pre-1992 laws such as PNDC Laws and Decrees available?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'Yes. The Existing Laws library covers First, Second, and Third Republic Acts, PNDC Laws, NLC Decrees, NRC Decrees, SMC Decrees, and AFRC Decrees.',
                    ],
                ],
                [
                    '@type' => 'Question',
                    'name' => 'Who is Legals Forum built for?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'Legals Forum is built for Ghanaian lawyers, judges, law students, legal researchers, corporate counsel, and citizens seeking authoritative, fast access to Ghana and global legal resources.',
                    ],
                ],
            ],
        ];

        $meta['schemas'] = [$orgSchema, $websiteSchema, $faqSchema];

        return $meta;
    }

    protected function resolveHtmlSitemap(array $meta, string $baseUrl, string $siteName): array
    {
        $meta['title'] = 'Sitemap — Browse All Ghana Laws, Constitution & Case Laws | ' . $siteName;
        $meta['description'] = 'Navigate the complete Legals Forum sitemap: Ghana 1992 Constitution, Post-1992 Acts of Parliament, Pre-1992 legislation, Supreme Court & High Court case laws, legal blog, and XML sitemaps.';
        $meta['schemas'] = [
            [
                '@context' => 'https://schema.org',
                '@type' => 'WebPage',
                'name' => 'Sitemap — ' . $siteName,
                'url' => $meta['canonical'],
                'description' => $meta['description'],
            ],
            $this->breadcrumbSchema($baseUrl, [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'Sitemap', 'url' => '/sitemap'],
            ]),
        ];

        return $meta;
    }

    protected function resolvePricing(array $meta, string $baseUrl, string $siteName): array
    {
        $meta['title'] = 'Pricing Plans for Students, Researchers & Lawyers — ' . $siteName;
        $meta['description'] = 'Compare affordable Legals Forum subscription plans for law students, legal researchers, and practising lawyers in Ghana. Unlock full legislation, case laws, downloads, and notes.';
        $meta['schemas'] = [
            [
                '@context' => 'https://schema.org',
                '@type' => 'WebPage',
                'name' => 'Pricing — ' . $siteName,
                'url' => $meta['canonical'],
                'description' => $meta['description'],
                'mainEntity' => [
                    '@type' => 'OfferCatalog',
                    'name' => $siteName . ' Subscriptions',
                    'itemListElement' => [
                        ['@type' => 'Offer', 'name' => 'Law Student Plan', 'category' => 'Legal Research Subscription'],
                        ['@type' => 'Offer', 'name' => 'Legal Researcher Plan', 'category' => 'Legal Research Subscription'],
                        ['@type' => 'Offer', 'name' => 'Lawyer / Law Firm Plan', 'category' => 'Legal Research Subscription'],
                    ],
                ],
            ],
            $this->breadcrumbSchema($baseUrl, [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'Pricing', 'url' => '/pricing'],
            ]),
        ];

        return $meta;
    }

    protected function resolveConstitution(array $meta, string $path, string $baseUrl, string $siteName): array
    {
        $parts = explode('/', $path);
        $lower = strtolower($path);

        // /constitution/Republic/Ghana/{id}
        if (preg_match('#^constitution/republic/ghana/(\d+)$#i', $path, $m)) {
            $act = $this->safeFind(GhanaAct::class, (int) $m[1]);
            $title = $act ? $this->titleCase($act->title) : 'Constitution of the Republic of Ghana 1992';
            $meta['title'] = $this->truncateTitle($title . ' — ' . $siteName);
            $meta['description'] = $this->cleanText(
                ($act && $act->preamble) ? $act->preamble : 'Read and search the full 1992 Constitution of the Republic of Ghana chapter by chapter and article by article on ' . $siteName . '.'
            );
            $meta['og_type'] = 'article';
            $meta['section'] = 'Constitution';
            $meta['schemas'] = [
                $this->legislationSchema($title, $meta['description'], $meta['canonical'], 'Ghana', '1992', 'Constitution', $siteName, $baseUrl, false),
                $this->breadcrumbSchema($baseUrl, [
                    ['name' => 'Home', 'url' => '/'],
                    ['name' => 'Constitutions', 'url' => '/constitution/all_countries'],
                    ['name' => $title, 'url' => '/' . $path],
                ]),
            ];
            return $meta;
        }

        // /constitution/Republic/constitution_content/{id}
        if (preg_match('#^constitution/republic/constitution_content/(\d+)$#i', $path, $m)) {
            $article = $this->safeFind(GhanaArticle::class, (int) $m[1]);
            if ($article) {
                $sectionName = trim((string) $article->section);
                $chapter = trim((string) $article->chapter);
                $docTitle = trim($sectionName . ' — 1992 Constitution of Ghana');
                $meta['title'] = $this->truncateTitle($docTitle . ' — ' . $siteName);
                $meta['description'] = $this->cleanText($article->articles ?: ($sectionName . ' of the 1992 Constitution of the Republic of Ghana. Read on ' . $siteName . '.'));
                $meta['og_type'] = 'article';
                $meta['section'] = $chapter ?: '1992 Constitution';
                $meta['schemas'] = [
                    $this->legislationSchema($docTitle, $meta['description'], $meta['canonical'], 'Ghana', '1992', 'Constitutional Article', $siteName, $baseUrl, false),
                    $this->breadcrumbSchema($baseUrl, [
                        ['name' => 'Home', 'url' => '/'],
                        ['name' => '1992 Constitution', 'url' => '/constitution/Republic/Ghana/1'],
                        ['name' => $sectionName ?: 'Article', 'url' => '/' . $path],
                    ]),
                ];
            }
            return $meta;
        }

        // /constitution/1/{continent}/{country}/{id}
        if (preg_match('#^constitution/1/[^/]+/([^/]+)/(\d+)$#i', $path, $m)) {
            $countryConst = $this->safeFind(AllConstitution::class, (int) $m[2]);
            if ($countryConst) {
                $title = $this->titleCase($countryConst->title);
                $country = trim((string) $countryConst->country) ?: rawurldecode($m[1]);
                $meta['title'] = $this->truncateTitle($title . ' — ' . $siteName);
                $meta['description'] = $this->cleanText($countryConst->preamble ?: $countryConst->content ?: "Read the full text of {$title} ({$country}) on {$siteName}.");
                $meta['og_type'] = 'article';
                $meta['section'] = $countryConst->continent ?: 'World Constitutions';
                $meta['schemas'] = [
                    $this->legislationSchema($title, $meta['description'], $meta['canonical'], $country, (string) $countryConst->year, 'Constitution', $siteName, $baseUrl, false),
                    $this->breadcrumbSchema($baseUrl, [
                        ['name' => 'Home', 'url' => '/'],
                        ['name' => 'World Constitutions', 'url' => '/constitution/all_countries'],
                        ['name' => $title, 'url' => '/' . $path],
                    ]),
                ];
            }
            return $meta;
        }

        // Continent or All Countries hub
        $continentName = null;
        if (preg_match('#^constitution/all-countries/\d+/([^/]+)$#i', $path, $m)) {
            $continentName = $this->humanize(str_replace('-', ' ', $m[1]));
        }

        if ($continentName) {
            $meta['title'] = $this->truncateTitle($continentName . ' Constitutions — ' . $siteName);
            $meta['description'] = $this->cleanText("Browse and search national constitutions from countries in {$continentName} on {$siteName}. Compare constitutional provisions worldwide.");
        } else {
            $meta['title'] = $this->truncateTitle('Constitutions of the World & Ghana 1992 — ' . $siteName);
            $meta['description'] = $this->cleanText("Explore the 1992 Constitution of Ghana and national constitutions across Africa, Asia, Europe, North America, and South America on {$siteName}.");
        }
        $meta['schemas'] = [
            [
                '@context' => 'https://schema.org',
                '@type' => 'CollectionPage',
                'name' => $meta['title'],
                'url' => $meta['canonical'],
                'description' => $meta['description'],
            ],
            $this->breadcrumbSchema($baseUrl, [
                ['name' => 'Home', 'url' => '/'],
                ['name' => $continentName ? $continentName . ' Constitutions' : 'Constitutions of the World', 'url' => '/' . $path],
            ]),
        ];

        return $meta;
    }

    protected function resolveGhanaAmendedConstitution(array $meta, string $path, string $baseUrl, string $siteName): array
    {
        if (preg_match('#^constitution_amended/republic/ghana/(\d+)$#i', $path, $m)) {
            $act = $this->safeFind(GhAmendedAct::class, (int) $m[1]);
            $title = $act ? $this->titleCase($act->title) : '1992 Constitution of Ghana (Amended)';
            $meta['title'] = $this->truncateTitle($title . ' — ' . $siteName);
            $meta['description'] = $this->cleanText(($act && $act->preamble) ? $act->preamble : "Read the amended provisions of Ghana's 1992 Constitution on {$siteName}.");
            $meta['og_type'] = 'article';
            $meta['schemas'] = [
                $this->legislationSchema($title, $meta['description'], $meta['canonical'], 'Ghana', '1992', 'Constitutional Amendment', $siteName, $baseUrl, false),
                $this->breadcrumbSchema($baseUrl, [
                    ['name' => 'Home', 'url' => '/'],
                    ['name' => '1992 Constitution', 'url' => '/constitution/Republic/Ghana/1'],
                    ['name' => $title, 'url' => '/' . $path],
                ]),
            ];
            return $meta;
        }

        if (preg_match('#^constitution_amended/republic/constitution_content/(\d+)$#i', $path, $m)) {
            $article = $this->safeFind(GhAmendedArticle::class, (int) $m[1]);
            if ($article) {
                $title = trim((string) $article->section) . ' — Amended 1992 Constitution of Ghana';
                $meta['title'] = $this->truncateTitle($title . ' — ' . $siteName);
                $meta['description'] = $this->cleanText($article->articles ?: $title);
                $meta['og_type'] = 'article';
                $meta['schemas'][] = $this->legislationSchema($title, $meta['description'], $meta['canonical'], 'Ghana', '1992', 'Constitutional Amendment Article', $siteName, $baseUrl, false);
            }
        }

        return $meta;
    }

    protected function resolveNewLaws(array $meta, string $path, string $baseUrl, string $siteName): array
    {
        $paywalled = $this->isReadingLimitActive();

        // Detail table-of-content routes
        $detailRoutes = [
            '#^new-laws/table-of-content/[^/]+/[^/]+/(\d+)$#i' => [Post1992Act::class, 'Acts of Parliament', 'Act of Parliament'],
            '#^new-laws/constitutional-acts-table-of-content/[^/]+/[^/]+/(\d+)$#i' => [ConstitutionalAct::class, 'Constitutional Instruments', 'Constitutional Instrument'],
            '#^new-laws/executive-acts-table-of-content/[^/]+/[^/]+/(\d+)$#i' => [ExecutiveAct::class, 'Executive Instruments', 'Executive Instrument'],
            '#^new-laws/regulation_acts_table_of_content/[^/]+/[^/]+/(\d+)$#i' => [RegulationTitle::class, 'Regulations (L.I.)', 'Legislative Instrument'],
            '#^new-laws/amended_acts_table_of_content/[^/]+/[^/]+/(\d+)$#i' => [AmendedTitle::class, 'Amendments', 'Amendment Act'],
            '#^new-laws/amended_regulation_acts_table_of_content/[^/]+/[^/]+/(\d+)$#i' => [AmendRegulationAct::class, 'Regulation Amendments', 'Regulation Amendment'],
        ];

        foreach ($detailRoutes as $pattern => [$modelClass, $groupLabel, $legType]) {
            if (preg_match($pattern, $path, $m)) {
                $record = $this->safeFind($modelClass, (int) $m[1]);
                if ($record) {
                    $title = $this->titleCase($record->title);
                    $year = trim((string) ($record->year ?? ''));
                    $meta['title'] = $this->truncateTitle($title . ' — ' . $siteName);
                    $fallbackDesc = "Read and search {$title}" . ($year ? " ({$year})" : '') . ", Ghana {$legType}, on {$siteName}.";
                    $meta['description'] = $this->cleanText(!empty($record->preamble) ? $record->preamble : $fallbackDesc);
                    $meta['keywords'] = $title . ', Ghana ' . $legType . ', ' . ($year ? $year . ', ' : '') . 'Ghana legislation, ' . $siteName;
                    $meta['og_type'] = 'article';
                    $meta['section'] = $groupLabel;
                    $meta['modified_time'] = $this->isoDate($record->updated_at ?? null);
                    $meta['schemas'] = [
                        $this->legislationSchema($title, $meta['description'], $meta['canonical'], 'Ghana', $year, $legType, $siteName, $baseUrl, $paywalled),
                        $this->breadcrumbSchema($baseUrl, [
                            ['name' => 'Home', 'url' => '/'],
                            ['name' => 'New Laws (Post-1992)', 'url' => '/new-laws'],
                            ['name' => $title, 'url' => '/' . $path],
                        ]),
                    ];
                }
                return $meta;
            }
        }

        // Individual section route /new-laws/content/{id}
        if (preg_match('#^new-laws/content/(\d+)$#i', $path, $m)) {
            $article = $this->safeFind(Post1992Article::class, (int) $m[1]);
            if ($article) {
                $sec = trim((string) $article->section);
                $actName = $this->titleCase((string) $article->post_act);
                $title = trim($sec . ($actName ? ' — ' . $actName : ''));
                $meta['title'] = $this->truncateTitle($title . ' — ' . $siteName);
                $meta['description'] = $this->cleanText($article->content ?: $title);
                $meta['og_type'] = 'article';
                $meta['section'] = $actName ?: 'New Laws';
                $meta['schemas'][] = $this->legislationSchema($title, $meta['description'], $meta['canonical'], 'Ghana', '', 'Statutory Section', $siteName, $baseUrl, $paywalled);
            }
            return $meta;
        }

        // Hub pages
        $lower = strtolower($path);
        $hubTitle = 'New Laws of Ghana (Post-1992 Acts of Parliament)';
        $hubDesc = "Browse and search Ghana's Fourth Republic legislation: Acts of Parliament, Legislative Instruments, Constitutional Instruments, Executive Instruments, and Amendments on {$siteName}.";
        if (str_contains($lower, 'only-regulations')) {
            $hubTitle = 'Ghana Regulations & Legislative Instruments (L.I.)';
        } elseif (str_contains($lower, 'only-amendments')) {
            $hubTitle = 'Ghana Amendment Acts (Post-1992)';
        } elseif (str_contains($lower, 'constitutional-intruments')) {
            $hubTitle = 'Ghana Constitutional Instruments (C.I.)';
        } elseif (str_contains($lower, 'executive-intruments')) {
            $hubTitle = 'Ghana Executive Instruments (E.I.)';
        } elseif (str_contains($lower, 'acts-of-parliament')) {
            $hubTitle = 'Ghana Acts of Parliament (Fourth Republic)';
        }

        $meta['title'] = $this->truncateTitle($hubTitle . ' — ' . $siteName);
        $meta['force_title'] = true;
        $meta['description'] = $this->cleanText($hubDesc);
        $meta['schemas'] = [
            [
                '@context' => 'https://schema.org',
                '@type' => 'CollectionPage',
                'name' => $hubTitle,
                'url' => $meta['canonical'],
                'description' => $meta['description'],
            ],
            $this->breadcrumbSchema($baseUrl, [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'New Laws', 'url' => '/new-laws'],
            ]),
        ];

        return $meta;
    }

    protected function resolveExistingLaws(array $meta, string $path, string $baseUrl, string $siteName): array
    {
        $paywalled = $this->isReadingLimitActive();

        // /existing-laws/{group}/{title}/{id}
        if (preg_match('#^existing-laws/[^/]+/[^/]+/(\d+)$#i', $path, $m)) {
            $record = $this->safeFind(Pre1992LegislationAct::class, (int) $m[1]);
            if ($record) {
                $title = $this->titleCase($record->title);
                $year = trim((string) ($record->year ?? ''));
                $group = trim((string) ($record->pre_1992_group ?? 'Pre-1992 Legislation'));
                $meta['title'] = $this->truncateTitle($title . ' — ' . $siteName);
                $fallbackDesc = "Read and search {$title}" . ($year ? " ({$year})" : '') . " ({$group}) — Ghana Pre-1992 legislation on {$siteName}.";
                $meta['description'] = $this->cleanText(!empty($record->preamble) ? $record->preamble : $fallbackDesc);
                $meta['keywords'] = $title . ', ' . $group . ', Pre-1992 Ghana laws, ' . $siteName;
                $meta['og_type'] = 'article';
                $meta['section'] = $group;
                $meta['modified_time'] = $this->isoDate($record->updated_at ?? null);
                $meta['schemas'] = [
                    $this->legislationSchema($title, $meta['description'], $meta['canonical'], 'Ghana', $year, $group, $siteName, $baseUrl, $paywalled),
                    $this->breadcrumbSchema($baseUrl, [
                        ['name' => 'Home', 'url' => '/'],
                        ['name' => 'Existing Laws (Pre-1992)', 'url' => '/existing-laws'],
                        ['name' => $title, 'url' => '/' . $path],
                    ]),
                ];
            }
            return $meta;
        }

        // /existing-laws/content/{id}
        if (preg_match('#^existing-laws/content/(\d+)$#i', $path, $m)) {
            $article = $this->safeFind(Pre1992LegislationArticle::class, (int) $m[1]);
            if ($article) {
                $sec = trim((string) $article->section);
                $actName = $this->titleCase((string) $article->pre_1992_act);
                $title = trim($sec . ($actName ? ' — ' . $actName : ''));
                $meta['title'] = $this->truncateTitle($title . ' — ' . $siteName);
                $meta['description'] = $this->cleanText($article->content ?: $title);
                $meta['og_type'] = 'article';
                $meta['schemas'][] = $this->legislationSchema($title, $meta['description'], $meta['canonical'], 'Ghana', '', 'Statutory Section', $siteName, $baseUrl, $paywalled);
            }
            return $meta;
        }

        // Hub pages
        $groupLabel = 'Existing Laws of Ghana (Pre-1992 Legislation)';
        if (preg_match('#^existing-laws/(\d+)/([^/]+)$#i', $path, $m)) {
            $groupLabel = $this->humanize(str_replace('-', ' ', $m[2])) . ' Laws — Ghana Pre-1992';
        }

        $meta['title'] = $this->truncateTitle($groupLabel . ' — ' . $siteName);
        $meta['force_title'] = true;
        $meta['description'] = $this->cleanText("Explore Ghana's historical and existing Pre-1992 laws including First, Second & Third Republic Acts, PNDC Laws, and NLC/NRC/SMC/AFRC Decrees on {$siteName}.");
        $meta['schemas'] = [
            [
                '@context' => 'https://schema.org',
                '@type' => 'CollectionPage',
                'name' => $groupLabel,
                'url' => $meta['canonical'],
                'description' => $meta['description'],
            ],
            $this->breadcrumbSchema($baseUrl, [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'Existing Laws', 'url' => '/existing-laws'],
            ]),
        ];

        return $meta;
    }

    protected function resolveJudgements(array $meta, string $path, string $baseUrl, string $siteName): array
    {
        $paywalled = $this->isReadingLimitActive();

        // Ghana Case Law detail: /judgement/Ghana/{name}/{id}
        if (preg_match('#^judgement/ghana/[^/]+/(\d+)$#i', $path, $m)) {
            $case = $this->safeFind(GhLawJudgment::class, (int) $m[1]);
            if ($case) {
                $caseTitle = $this->titleCase($case->case_title);
                $court = $this->humanize(str_replace('-', ' ', (string) $case->gh_law_judgment_group_name));
                $ref = trim((string) ($case->reference_number ?? ''));
                $year = trim((string) ($case->year ?? ''));
                $meta['title'] = $this->truncateTitle($caseTitle . ($year ? " ({$year})" : '') . ' — ' . $siteName);
                $prefix = trim($caseTitle . ($ref ? " [{$ref}]" : '') . ($court ? " — {$court} of Ghana" : '') . ($year ? " ({$year}). " : '. '));
                $meta['description'] = $this->cleanText($prefix . strip_tags((string) $case->content));
                $meta['keywords'] = $caseTitle . ', ' . ($ref ? $ref . ', ' : '') . $court . ' Ghana, Ghana case law, ' . $siteName;
                $meta['og_type'] = 'article';
                $meta['section'] = $court ?: 'Ghana Case Law';
                $meta['published_time'] = $year && preg_match('/^\d{4}$/', $year) ? $year . '-01-01T00:00:00Z' : null;
                $meta['modified_time'] = $this->isoDate($case->updated_at ?? null);
                $meta['schemas'] = [
                    $this->caseLawSchema($caseTitle, $meta['description'], $meta['canonical'], $ref, $court . ' of Ghana', $year, $siteName, $baseUrl, $paywalled),
                    $this->breadcrumbSchema($baseUrl, [
                        ['name' => 'Home', 'url' => '/'],
                        ['name' => 'Ghana Case Laws', 'url' => '/judgement/Ghana'],
                        ['name' => $caseTitle, 'url' => '/' . $path],
                    ]),
                ];
            }
            return $meta;
        }

        // Ghana court hub tabs: /judgement/{1..6}/{name}
        $courtMap = [
            '1' => 'Supreme Court of Ghana Case Laws & Judgments',
            '2' => 'High Court of Ghana Case Laws & Judgments',
            '3' => 'Court of Appeal of Ghana Case Laws & Judgments',
            '4' => 'Circuit Court of Ghana Case Laws & Judgments',
            '5' => 'District Court of Ghana Case Laws & Judgments',
            '6' => 'High Court (Tema) Case Laws & Judgments',
        ];
        if (preg_match('#^judgement/([1-6])/([^/]+)$#i', $path, $m)) {
            $courtTitle = $courtMap[$m[1]] ?? 'Ghana Case Laws';
            $meta['title'] = $this->truncateTitle($courtTitle . ' — ' . $siteName);
            $meta['force_title'] = true;
            $meta['description'] = $this->cleanText("Search and read official {$courtTitle} on {$siteName}. Filter by year, citation, and legal category.");
            $meta['schemas'] = [
                [
                    '@context' => 'https://schema.org',
                    '@type' => 'CollectionPage',
                    'name' => $courtTitle,
                    'url' => $meta['canonical'],
                    'description' => $meta['description'],
                ],
                $this->breadcrumbSchema($baseUrl, [
                    ['name' => 'Home', 'url' => '/'],
                    ['name' => 'Ghana Case Laws', 'url' => '/judgement/Ghana'],
                    ['name' => $courtTitle, 'url' => '/' . $path],
                ]),
            ];
            return $meta;
        }

        // Foreign Case Law detail: /judgement/all-countries/{1..5}/{name}/{id} or /judgement/{country}/{id}
        if (preg_match('#^judgement/(?:all-countries/\d+/[^/]+|([^/]+))/(\d+)$#i', $path, $m) && !in_array(strtolower($m[1] ?? ''), ['ghana', '1', '2', '3', '4', '5', '6'], true)) {
            $case = $this->safeFind(ForeignLawJudgment::class, (int) $m[2]);
            if ($case) {
                $caseTitle = $this->titleCase($case->case_title);
                $country = trim((string) ($case->country_name ?? ''));
                $year = trim((string) ($case->year ?? ''));
                $meta['title'] = $this->truncateTitle($caseTitle . ' — ' . $siteName);
                $meta['description'] = $this->cleanText($caseTitle . ($country ? " ({$country}" . ($year ? ", {$year}" : '') . '). ' : '. ') . strip_tags((string) $case->content));
                $meta['og_type'] = 'article';
                $meta['section'] = $country ?: 'Foreign Case Law';
                $meta['schemas'] = [
                    $this->caseLawSchema($caseTitle, $meta['description'], $meta['canonical'], '', $country, $year, $siteName, $baseUrl, $paywalled),
                    $this->breadcrumbSchema($baseUrl, [
                        ['name' => 'Home', 'url' => '/'],
                        ['name' => 'Foreign Case Laws', 'url' => '/judgement/all-countries'],
                        ['name' => $caseTitle, 'url' => '/' . $path],
                    ]),
                ];
            }
            return $meta;
        }

        // Ghana / Foreign hubs
        $lower = strtolower($path);
        if (str_contains($lower, 'all-countries')) {
            $hubTitle = 'Foreign & International Case Laws';
            if (preg_match('#^judgement/all-countries/\d+/([^/]+)$#i', $path, $m)) {
                $hubTitle = $this->humanize(str_replace('-', ' ', $m[1])) . ' Case Laws & Judgments';
            }
            $meta['title'] = $this->truncateTitle($hubTitle . ' — ' . $siteName);
            $meta['force_title'] = true;
            $meta['description'] = $this->cleanText("Explore comparative and foreign judicial decisions from courts worldwide on {$siteName}.");
            return $meta;
        }

        $meta['title'] = $this->truncateTitle('Ghana Case Laws — Supreme Court, Appeal & High Court Judgments | ' . $siteName);
        $meta['force_title'] = true;
        $meta['description'] = $this->cleanText("Browse and search thousands of Ghana court judgments from the Supreme Court, Court of Appeal, High Court, Circuit Court, and District Court on {$siteName}.");
        $meta['schemas'] = [
            [
                '@context' => 'https://schema.org',
                '@type' => 'CollectionPage',
                'name' => 'Ghana Case Laws',
                'url' => $meta['canonical'],
                'description' => $meta['description'],
            ],
            $this->breadcrumbSchema($baseUrl, [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'Ghana Case Laws', 'url' => '/judgement/Ghana'],
            ]),
        ];

        return $meta;
    }

    protected function resolveBlog(array $meta, string $path, Request $request, string $baseUrl, string $siteName): array
    {
        if (preg_match('#^blog/([^/]+)$#i', $path, $m)) {
            $slug = rawurldecode($m[1]);
            $post = null;
            try {
                if (Schema::hasTable('blog_posts')) {
                    $post = BlogPost::with(['author', 'category'])->where('slug', $slug)->first();
                }
            } catch (\Throwable $e) {
                $post = null;
            }

            if ($post) {
                $title = trim((string) ($post->meta_title ?: $post->title));
                $meta['title'] = $this->truncateTitle($title . ' — ' . $siteName . ' Blog');
                $meta['description'] = $this->cleanText($post->meta_description ?: $post->excerpt ?: strip_tags((string) $post->content));
                $meta['keywords'] = trim((string) ($post->tags ?: $meta['keywords']));
                $meta['og_type'] = 'article';
                $meta['author'] = $post->author ? $post->author->name : $siteName;
                $meta['section'] = $post->category ? $post->category->name : 'Legal Insights';
                $meta['published_time'] = $this->isoDate($post->published_at ?: $post->created_at);
                $meta['modified_time'] = $this->isoDate($post->updated_at);
                if (!empty($post->cover_image)) {
                    $coverUrl = method_exists($post, 'coverImageUrl') ? $post->coverImageUrl() : SeoSettings::absoluteUrl($post->cover_image, $request);
                    if ($coverUrl) {
                        $meta['og_image'] = SeoSettings::absoluteUrl($coverUrl, $request);
                        $meta['og_image_alt'] = $title;
                    }
                }

                $meta['schemas'] = [
                    [
                        '@context' => 'https://schema.org',
                        '@type' => 'BlogPosting',
                        'headline' => $title,
                        'description' => $meta['description'],
                        'image' => $meta['og_image'],
                        'datePublished' => $meta['published_time'],
                        'dateModified' => $meta['modified_time'] ?: $meta['published_time'],
                        'author' => [
                            '@type' => 'Person',
                            'name' => $meta['author'],
                        ],
                        'publisher' => [
                            '@type' => 'Organization',
                            'name' => $siteName,
                            'logo' => [
                                '@type' => 'ImageObject',
                                'url' => SeoSettings::absoluteUrl('/logo/LegalsForum.png'),
                            ],
                        ],
                        'articleSection' => $meta['section'],
                        'keywords' => $meta['keywords'],
                        'mainEntityOfPage' => [
                            '@type' => 'WebPage',
                            '@id' => $meta['canonical'],
                        ],
                    ],
                    $this->breadcrumbSchema($baseUrl, [
                        ['name' => 'Home', 'url' => '/'],
                        ['name' => 'Blog', 'url' => '/blog'],
                        ['name' => $post->title, 'url' => '/blog/' . $post->slug],
                    ]),
                ];
            }
            return $meta;
        }

        // Blog listing
        $catName = '';
        if ($request->filled('category')) {
            try {
                if (Schema::hasTable('blog_categories')) {
                    $cat = BlogCategory::where('slug', $request->query('category'))->first();
                    if ($cat) {
                        $catName = $cat->name;
                    }
                }
            } catch (\Throwable $e) {}
        }

        $title = $catName ? "{$catName} Articles — {$siteName} Blog" : "Legal Blog & Commentary — {$siteName}";
        $meta['title'] = $this->truncateTitle($title);
        $meta['description'] = $this->cleanText($catName
            ? "Read expert Ghanaian legal commentary and analysis on {$catName} written by lawyers, researchers, and law students on {$siteName}."
            : "Read legal commentary, case analyses, legislative updates, and student insights from Ghana's legal community on the {$siteName} Blog.");
        $meta['schemas'] = [
            [
                '@context' => 'https://schema.org',
                '@type' => 'Blog',
                'name' => $title,
                'url' => $meta['canonical'],
                'description' => $meta['description'],
            ],
            $this->breadcrumbSchema($baseUrl, [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'Blog', 'url' => '/blog'],
            ]),
        ];

        return $meta;
    }

    protected function resolveNews(array $meta, string $path, string $baseUrl, string $siteName): array
    {
        // /News/{category}/{title}/{id}
        if (preg_match('#^news/([^/]+)/[^/]+/(\d+)$#i', $path, $m)) {
            $article = $this->safeFind(NewsContent::class, (int) $m[2]);
            if ($article) {
                $title = trim((string) $article->title);
                $cat = trim((string) ($article->news_category ?: $m[1]));
                $meta['title'] = $this->truncateTitle($title . ' — ' . $siteName . ' News');
                $meta['description'] = $this->cleanText($article->extract ?: strip_tags((string) $article->content));
                $meta['og_type'] = 'article';
                $meta['section'] = $cat;
                $meta['published_time'] = $this->isoDate($article->created_at);
                $meta['modified_time'] = $this->isoDate($article->updated_at);
                if (!empty($article->image)) {
                    $meta['og_image'] = SeoSettings::absoluteUrl('/news/' . ltrim((string) $article->image, '/'));
                }
                $meta['schemas'] = [
                    [
                        '@context' => 'https://schema.org',
                        '@type' => 'NewsArticle',
                        'headline' => $title,
                        'description' => $meta['description'],
                        'image' => $meta['og_image'],
                        'datePublished' => $meta['published_time'],
                        'dateModified' => $meta['modified_time'] ?: $meta['published_time'],
                        'publisher' => [
                            '@type' => 'Organization',
                            'name' => $siteName,
                            'logo' => [
                                '@type' => 'ImageObject',
                                'url' => SeoSettings::absoluteUrl('/logo/LegalsForum.png'),
                            ],
                        ],
                        'articleSection' => $cat,
                        'mainEntityOfPage' => [
                            '@type' => 'WebPage',
                            '@id' => $meta['canonical'],
                        ],
                    ],
                    $this->breadcrumbSchema($baseUrl, [
                        ['name' => 'Home', 'url' => '/'],
                        ['name' => $cat . ' News', 'url' => '/News/' . rawurlencode($cat) . '/1'],
                        ['name' => $title, 'url' => '/' . $path],
                    ]),
                ];
            }
            return $meta;
        }

        // /News/{category}/{id}
        if (preg_match('#^news/([^/]+)/(\d+)$#i', $path, $m)) {
            $catModel = $this->safeFind(NewsCategory::class, (int) $m[2]);
            $cat = $catModel ? $catModel->name : $this->humanize(rawurldecode($m[1]));
            $meta['title'] = $this->truncateTitle($cat . ' Legal News & Updates — ' . $siteName);
            $meta['description'] = $this->cleanText("Latest {$cat} legal news, judicial updates, and legislative insights on {$siteName}.");
            $meta['schemas'][] = $this->breadcrumbSchema($baseUrl, [
                ['name' => 'Home', 'url' => '/'],
                ['name' => $cat . ' News', 'url' => '/' . $path],
            ]);
        }

        return $meta;
    }

    protected function resolveCommunityPage(
        array $meta,
        string $baseUrl,
        string $siteName,
        string $title,
        string $description,
        string $crumbName,
        string $crumbUrl
    ): array {
        $meta['title'] = $this->truncateTitle($title);
        $meta['description'] = $this->cleanText($description);
        $meta['schemas'] = [
            [
                '@context' => 'https://schema.org',
                '@type' => 'WebPage',
                'name' => $title,
                'url' => $meta['canonical'],
                'description' => $meta['description'],
            ],
            $this->breadcrumbSchema($baseUrl, [
                ['name' => 'Home', 'url' => '/'],
                ['name' => $crumbName, 'url' => $crumbUrl],
            ]),
        ];

        return $meta;
    }

    protected function resolveFooterCaption(array $meta, string $path, string $baseUrl, string $siteName): array
    {
        if (preg_match('#^caption/([^/]+)/(\d+)$#i', $path, $m)) {
            $item = $this->safeFind(FooterContent::class, (int) $m[2]);
            if ($item) {
                $label = trim((string) ($item->footer_note ?: $m[1]));
                $meta['title'] = $this->truncateTitle($label . ' — ' . $siteName);
                $meta['description'] = $this->cleanText(strip_tags((string) $item->content) ?: "{$label} — {$siteName}.");
                $meta['schemas'][] = $this->breadcrumbSchema($baseUrl, [
                    ['name' => 'Home', 'url' => '/'],
                    ['name' => $label, 'url' => '/' . $path],
                ]);
            }
        }

        return $meta;
    }

    /**
     * Build Schema.org Legislation JSON-LD object.
     *
     * @return array<string, mixed>
     */
    protected function legislationSchema(
        string $title,
        string $description,
        string $url,
        string $jurisdiction,
        string $year,
        string $legislationType,
        string $siteName,
        string $baseUrl,
        bool $paywalled
    ): array {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Legislation',
            'name' => $title,
            'description' => $description,
            'url' => $url,
            'legislationType' => $legislationType,
            'legislationJurisdiction' => $jurisdiction,
            'inLanguage' => 'en',
            'publisher' => [
                '@type' => 'Organization',
                'name' => $siteName,
                'url' => $baseUrl,
            ],
        ];

        if ($year !== '' && preg_match('/^\d{4}$/', $year)) {
            $schema['legislationDate'] = $year;
        }

        if ($paywalled) {
            $schema['isAccessibleForFree'] = false;
            $schema['hasPart'] = [
                '@type' => 'WebPageElement',
                'isAccessibleForFree' => false,
                'cssSelector' => '.premium-gate-modal, .locked-section-overlay',
            ];
        } else {
            $schema['isAccessibleForFree'] = true;
        }

        return $schema;
    }

    /**
     * Build Schema.org Case Law JSON-LD object (Article + CreativeWork).
     *
     * @return array<string, mixed>
     */
    protected function caseLawSchema(
        string $title,
        string $description,
        string $url,
        string $referenceNumber,
        string $court,
        string $year,
        string $siteName,
        string $baseUrl,
        bool $paywalled
    ): array {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => ['Article', 'CreativeWork'],
            'headline' => $title,
            'description' => $description,
            'url' => $url,
            'inLanguage' => 'en',
            'author' => [
                '@type' => 'Organization',
                'name' => $court !== '' ? $court : 'Superior Courts of Ghana',
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => $siteName,
                'url' => $baseUrl,
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => SeoSettings::absoluteUrl('/logo/LegalsForum.png'),
                ],
            ],
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => $url,
            ],
        ];

        if ($referenceNumber !== '') {
            $schema['identifier'] = $referenceNumber;
        }
        if ($year !== '' && preg_match('/^\d{4}$/', $year)) {
            $schema['datePublished'] = $year . '-01-01';
        }
        if ($court !== '') {
            $schema['about'] = $court;
        }

        if ($paywalled) {
            $schema['isAccessibleForFree'] = false;
            $schema['hasPart'] = [
                '@type' => 'WebPageElement',
                'isAccessibleForFree' => false,
                'cssSelector' => '.premium-gate-modal, .locked-section-overlay',
            ];
        }

        return $schema;
    }

    /**
     * @param  array<int, array{name: string, url: string}>  $items
     * @return array<string, mixed>
     */
    protected function breadcrumbSchema(string $baseUrl, array $items): array
    {
        $list = [];
        $pos = 1;
        foreach ($items as $item) {
            $itemUrl = str_starts_with($item['url'], 'http') ? $item['url'] : $baseUrl . $item['url'];
            $list[] = [
                '@type' => 'ListItem',
                'position' => $pos++,
                'name' => $item['name'],
                'item' => $itemUrl,
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $list,
        ];
    }

    protected function isReadingLimitActive(): bool
    {
        try {
            if (!Schema::hasTable('reading_limit_settings')) {
                return false;
            }
            return (string) ReadingLimitSetting::get('reading_limit_enabled', '1') === '1';
        } catch (\Throwable $e) {
            return false;
        }
    }

    protected function safeFind(string $modelClass, int $id)
    {
        try {
            $model = new $modelClass();
            if (!Schema::hasTable($model->getTable())) {
                return null;
            }
            return $modelClass::find($id);
        } catch (\Throwable $e) {
            return null;
        }
    }

    protected function cleanText(?string $raw, int $limit = 160): string
    {
        $text = html_entity_decode(strip_tags((string) $raw), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/\s+/u', ' ', $text);
        $text = trim((string) $text);

        if ($text === '') {
            return SeoSettings::get('seo_default_description');
        }

        return Str::limit($text, $limit, '...');
    }

    protected function truncateTitle(string $title, int $limit = 68): string
    {
        $cleaned = trim((string) preg_replace('/\s+/u', ' ', $title));

        return Str::limit($cleaned, $limit, '...');
    }

    protected function titleCase(?string $value): string
    {
        $cleaned = trim((string) preg_replace('/\s+/u', ' ', (string) $value));
        if ($cleaned === '') {
            return '';
        }

        return ucwords(strtolower($cleaned));
    }

    protected function humanize(string $value): string
    {
        return ucwords(strtolower(trim(str_replace(['_', '-'], ' ', rawurldecode($value)))));
    }

    protected function isoDate($value): ?string
    {
        if (!$value) {
            return null;
        }
        try {
            return \Carbon\Carbon::parse($value)->toAtomString();
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * @param  array<int, string>  $prefixes
     */
    protected function startsWithAny(string $haystack, array $prefixes): bool
    {
        foreach ($prefixes as $prefix) {
            if ($haystack === $prefix || str_starts_with($haystack, $prefix)) {
                return true;
            }
        }

        return false;
    }
}
