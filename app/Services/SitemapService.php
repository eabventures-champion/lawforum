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
use App\GhanaAct;
use App\GhanaArticle;
use App\GhLawJudgment;
use App\NewsCategory;
use App\NewsContent;
use App\Post1992Act;
use App\Pre1992LegislationAct;
use App\RegulationTitle;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SitemapService
{
    public const CHUNK_SIZE = 2500;
    public const CACHE_TTL = 21600; // 6 hours
    protected const TRACKED_KEYS_CACHE = 'seo_sitemap_tracked_keys';

    public function buildIndexXml(string $baseUrl): string
    {
        return $this->remember('seo_sitemap_index_' . md5($baseUrl), function () use ($baseUrl): string {
            $stats = $this->getInventoryStats();
            $today = Carbon::now()->toDateString();

            $sitemaps = [
                ['loc' => $baseUrl . '/sitemap-static.xml', 'lastmod' => $today],
                ['loc' => $baseUrl . '/sitemap-constitutions.xml', 'lastmod' => $today],
            ];

            $newLawsPages = max(1, (int) ceil($stats['new_laws'] / self::CHUNK_SIZE));
            for ($i = 1; $i <= $newLawsPages; $i++) {
                $sitemaps[] = ['loc' => "{$baseUrl}/sitemap-new-laws-{$i}.xml", 'lastmod' => $today];
            }

            $existingLawsPages = max(1, (int) ceil($stats['existing_laws'] / self::CHUNK_SIZE));
            for ($i = 1; $i <= $existingLawsPages; $i++) {
                $sitemaps[] = ['loc' => "{$baseUrl}/sitemap-existing-laws-{$i}.xml", 'lastmod' => $today];
            }

            $caseLawsPages = max(1, (int) ceil($stats['case_laws'] / self::CHUNK_SIZE));
            for ($i = 1; $i <= $caseLawsPages; $i++) {
                $sitemaps[] = ['loc' => "{$baseUrl}/sitemap-case-laws-{$i}.xml", 'lastmod' => $today];
            }

            $sitemaps[] = ['loc' => $baseUrl . '/sitemap-editorial.xml', 'lastmod' => $today];

            $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
            $xml .= '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
            foreach ($sitemaps as $sm) {
                $xml .= "  <sitemap>\n";
                $xml .= '    <loc>' . $this->xmlEscape($sm['loc']) . "</loc>\n";
                $xml .= '    <lastmod>' . $this->xmlEscape($sm['lastmod']) . "</lastmod>\n";
                $xml .= "  </sitemap>\n";
            }
            $xml .= '</sitemapindex>';

            return $xml;
        });
    }

    public function buildStaticXml(string $baseUrl): string
    {
        return $this->remember('seo_sitemap_static_' . md5($baseUrl), function () use ($baseUrl): string {
            $today = Carbon::now()->toDateString();
            $urls = [
                ['loc' => $baseUrl . '/', 'changefreq' => 'daily', 'priority' => '1.0', 'lastmod' => $today],
                ['loc' => $baseUrl . '/sitemap', 'changefreq' => 'daily', 'priority' => '0.8', 'lastmod' => $today],
                ['loc' => $baseUrl . '/pricing', 'changefreq' => 'weekly', 'priority' => '0.8', 'lastmod' => $today],
                ['loc' => $baseUrl . '/constitution/all_countries', 'changefreq' => 'weekly', 'priority' => '0.9', 'lastmod' => $today],
                ['loc' => $baseUrl . '/constitution/all-countries/1/Africa', 'changefreq' => 'weekly', 'priority' => '0.7', 'lastmod' => $today],
                ['loc' => $baseUrl . '/constitution/all-countries/2/Asia', 'changefreq' => 'weekly', 'priority' => '0.7', 'lastmod' => $today],
                ['loc' => $baseUrl . '/constitution/all-countries/3/Europe', 'changefreq' => 'weekly', 'priority' => '0.7', 'lastmod' => $today],
                ['loc' => $baseUrl . '/constitution/all-countries/4/North-America', 'changefreq' => 'weekly', 'priority' => '0.7', 'lastmod' => $today],
                ['loc' => $baseUrl . '/constitution/all-countries/5/South-America', 'changefreq' => 'weekly', 'priority' => '0.7', 'lastmod' => $today],
                ['loc' => $baseUrl . '/new-laws', 'changefreq' => 'daily', 'priority' => '0.9', 'lastmod' => $today],
                ['loc' => $baseUrl . '/new-laws/1/Acts%20of%20Parliament', 'changefreq' => 'weekly', 'priority' => '0.8', 'lastmod' => $today],
                ['loc' => $baseUrl . '/new-laws/only-regulations', 'changefreq' => 'weekly', 'priority' => '0.8', 'lastmod' => $today],
                ['loc' => $baseUrl . '/new-laws/only-amendments', 'changefreq' => 'weekly', 'priority' => '0.8', 'lastmod' => $today],
                ['loc' => $baseUrl . '/new-laws/Constitutional-Intruments', 'changefreq' => 'weekly', 'priority' => '0.7', 'lastmod' => $today],
                ['loc' => $baseUrl . '/new-laws/Executive-Intruments', 'changefreq' => 'weekly', 'priority' => '0.7', 'lastmod' => $today],
                ['loc' => $baseUrl . '/existing-laws', 'changefreq' => 'weekly', 'priority' => '0.9', 'lastmod' => $today],
                ['loc' => $baseUrl . '/judgement/Ghana', 'changefreq' => 'daily', 'priority' => '0.9', 'lastmod' => $today],
                ['loc' => $baseUrl . '/judgement/1/Supreme-Court', 'changefreq' => 'weekly', 'priority' => '0.8', 'lastmod' => $today],
                ['loc' => $baseUrl . '/judgement/2/High-Court', 'changefreq' => 'weekly', 'priority' => '0.8', 'lastmod' => $today],
                ['loc' => $baseUrl . '/judgement/3/Court-of-Appeal', 'changefreq' => 'weekly', 'priority' => '0.8', 'lastmod' => $today],
                ['loc' => $baseUrl . '/judgement/4/Circuit-Court', 'changefreq' => 'weekly', 'priority' => '0.7', 'lastmod' => $today],
                ['loc' => $baseUrl . '/judgement/5/District-Court', 'changefreq' => 'weekly', 'priority' => '0.7', 'lastmod' => $today],
                ['loc' => $baseUrl . '/judgement/all-countries', 'changefreq' => 'weekly', 'priority' => '0.7', 'lastmod' => $today],
                ['loc' => $baseUrl . '/blog', 'changefreq' => 'daily', 'priority' => '0.8', 'lastmod' => $today],
                ['loc' => $baseUrl . '/chatroom', 'changefreq' => 'daily', 'priority' => '0.7', 'lastmod' => $today],
                ['loc' => $baseUrl . '/jobs', 'changefreq' => 'daily', 'priority' => '0.7', 'lastmod' => $today],
                ['loc' => $baseUrl . '/marketplace', 'changefreq' => 'weekly', 'priority' => '0.6', 'lastmod' => $today],
            ];

            if ($this->hasTable('footer_contents')) {
                try {
                    foreach (FooterContent::select('id', 'footer_note', 'updated_at')->get() as $fc) {
                        $seg = $this->encodeSegment((string) $fc->footer_note);
                        if ($seg !== null) {
                            $urls[] = [
                                'loc' => "{$baseUrl}/caption/{$seg}/{$fc->id}",
                                'changefreq' => 'monthly',
                                'priority' => '0.4',
                                'lastmod' => $this->formatDate($fc->updated_at),
                            ];
                        }
                    }
                } catch (\Throwable $e) {}
            }

            return $this->renderUrlset($urls);
        });
    }

    public function buildConstitutionsXml(string $baseUrl): string
    {
        return $this->remember('seo_sitemap_constitutions_' . md5($baseUrl), function () use ($baseUrl): string {
            $urls = [];

            if ($this->hasTable('ghana_acts')) {
                try {
                    foreach (GhanaAct::select('id', 'updated_at')->get() as $act) {
                        $urls[] = [
                            'loc' => "{$baseUrl}/constitution/Republic/Ghana/{$act->id}",
                            'changefreq' => 'monthly',
                            'priority' => '0.95',
                            'lastmod' => $this->formatDate($act->updated_at),
                        ];
                    }
                } catch (\Throwable $e) {}
            }

            if ($this->hasTable('ghana_articles')) {
                try {
                    GhanaArticle::select('id', 'updated_at')->orderBy('id')->chunk(500, function ($rows) use (&$urls, $baseUrl) {
                        foreach ($rows as $row) {
                            $urls[] = [
                                'loc' => "{$baseUrl}/constitution/Republic/constitution_content/{$row->id}",
                                'changefreq' => 'yearly',
                                'priority' => '0.8',
                                'lastmod' => $this->formatDate($row->updated_at),
                            ];
                        }
                    });
                } catch (\Throwable $e) {}
            }

            if ($this->hasTable('gh_amended_acts')) {
                try {
                    foreach (GhAmendedAct::select('id', 'updated_at')->get() as $act) {
                        $urls[] = [
                            'loc' => "{$baseUrl}/constitution_amended/Republic/Ghana/{$act->id}",
                            'changefreq' => 'monthly',
                            'priority' => '0.85',
                            'lastmod' => $this->formatDate($act->updated_at),
                        ];
                    }
                } catch (\Throwable $e) {}
            }

            if ($this->hasTable('all_constitutions')) {
                try {
                    AllConstitution::select('id', 'continent', 'country', 'updated_at')->orderBy('id')->chunk(500, function ($rows) use (&$urls, $baseUrl) {
                        foreach ($rows as $row) {
                            $continent = $this->encodeSegment((string) $row->continent);
                            $country = $this->encodeSegment((string) $row->country);
                            if ($continent !== null && $country !== null) {
                                $urls[] = [
                                    'loc' => "{$baseUrl}/constitution/1/{$continent}/{$country}/{$row->id}",
                                    'changefreq' => 'yearly',
                                    'priority' => '0.7',
                                    'lastmod' => $this->formatDate($row->updated_at),
                                ];
                            }
                        }
                    });
                } catch (\Throwable $e) {}
            }

            return $this->renderUrlset($urls);
        });
    }

    public function buildNewLawsXml(string $baseUrl, int $page): string
    {
        $page = max(1, $page);

        return $this->remember("seo_sitemap_new_laws_{$page}_" . md5($baseUrl), function () use ($baseUrl, $page): string {
            $all = [];

            $sources = [
                ['table' => 'post1992_acts', 'class' => Post1992Act::class, 'group_col' => 'post_group', 'default_group' => 'Acts of Parliament', 'prefix' => '/new-laws/table-of-content', 'priority' => '0.85'],
                ['table' => 'constitutional_acts', 'class' => ConstitutionalAct::class, 'group_col' => 'constitutional_group', 'default_group' => 'Constitutional Instruments', 'prefix' => '/new-laws/constitutional-acts-table-of-content', 'priority' => '0.8'],
                ['table' => 'executive_acts', 'class' => ExecutiveAct::class, 'group_col' => 'executive_group', 'default_group' => 'Executive Instruments', 'prefix' => '/new-laws/executive-acts-table-of-content', 'priority' => '0.8'],
                ['table' => 'regulation_titles', 'class' => RegulationTitle::class, 'group_col' => 'act_category', 'default_group' => 'Regulations', 'prefix' => '/new-laws/regulation_acts_table_of_content', 'priority' => '0.8'],
                ['table' => 'amended_titles', 'class' => AmendedTitle::class, 'group_col' => 'post_category', 'default_group' => 'Amendments', 'prefix' => '/new-laws/amended_acts_table_of_content', 'priority' => '0.75'],
                ['table' => 'amend_regulation_acts', 'class' => AmendRegulationAct::class, 'group_col' => 'act_category', 'default_group' => 'Regulation Amendments', 'prefix' => '/new-laws/amended_regulation_acts_table_of_content', 'priority' => '0.75'],
            ];

            foreach ($sources as $src) {
                if (!$this->hasTable($src['table'])) {
                    continue;
                }
                try {
                    $cls = $src['class'];
                    $grpCol = $src['group_col'];
                    $cls::select('id', 'title', $grpCol, 'updated_at')->orderBy('id')->chunk(500, function ($rows) use (&$all, $baseUrl, $src, $grpCol) {
                        foreach ($rows as $row) {
                            $group = $this->encodeSegment((string) ($row->{$grpCol} ?: $src['default_group']));
                            $title = $this->encodeSegment((string) $row->title);
                            if ($group !== null && $title !== null) {
                                $all[] = [
                                    'loc' => "{$baseUrl}{$src['prefix']}/{$group}/{$title}/{$row->id}",
                                    'changefreq' => 'monthly',
                                    'priority' => $src['priority'],
                                    'lastmod' => $this->formatDate($row->updated_at),
                                ];
                            }
                        }
                    });
                } catch (\Throwable $e) {}
            }

            $slice = array_slice($all, ($page - 1) * self::CHUNK_SIZE, self::CHUNK_SIZE);

            return $this->renderUrlset($slice);
        });
    }

    public function buildExistingLawsXml(string $baseUrl, int $page): string
    {
        $page = max(1, $page);

        return $this->remember("seo_sitemap_existing_laws_{$page}_" . md5($baseUrl), function () use ($baseUrl, $page): string {
            $all = [];

            if ($this->hasTable('pre1992_legislation_acts')) {
                try {
                    Pre1992LegislationAct::select('id', 'title', 'pre_1992_group', 'updated_at')->orderBy('id')->chunk(500, function ($rows) use (&$all, $baseUrl) {
                        foreach ($rows as $row) {
                            $group = $this->encodeSegment((string) ($row->pre_1992_group ?: 'Existing Laws'));
                            $title = $this->encodeSegment((string) $row->title);
                            if ($group !== null && $title !== null) {
                                $all[] = [
                                    'loc' => "{$baseUrl}/existing-laws/{$group}/{$title}/{$row->id}",
                                    'changefreq' => 'yearly',
                                    'priority' => '0.8',
                                    'lastmod' => $this->formatDate($row->updated_at),
                                ];
                            }
                        }
                    });
                } catch (\Throwable $e) {}
            }

            $slice = array_slice($all, ($page - 1) * self::CHUNK_SIZE, self::CHUNK_SIZE);

            return $this->renderUrlset($slice);
        });
    }

    public function buildCaseLawsXml(string $baseUrl, int $page): string
    {
        $page = max(1, $page);

        return $this->remember("seo_sitemap_case_laws_{$page}_" . md5($baseUrl), function () use ($baseUrl, $page): string {
            $all = [];

            if ($this->hasTable('gh_law_judgments')) {
                try {
                    GhLawJudgment::select('id', 'gh_law_judgment_group_name', 'updated_at')->orderBy('id')->chunk(500, function ($rows) use (&$all, $baseUrl) {
                        foreach ($rows as $row) {
                            $group = $this->encodeSegment((string) $row->gh_law_judgment_group_name);
                            if ($group !== null) {
                                $all[] = [
                                    'loc' => "{$baseUrl}/judgement/Ghana/{$group}/{$row->id}",
                                    'changefreq' => 'yearly',
                                    'priority' => '0.8',
                                    'lastmod' => $this->formatDate($row->updated_at),
                                ];
                            }
                        }
                    });
                } catch (\Throwable $e) {}
            }

            if ($this->hasTable('foreign_law_judgments')) {
                try {
                    ForeignLawJudgment::select('id', 'country_name', 'updated_at')->orderBy('id')->chunk(500, function ($rows) use (&$all, $baseUrl) {
                        foreach ($rows as $row) {
                            $country = $this->encodeSegment((string) $row->country_name);
                            if ($country !== null) {
                                $all[] = [
                                    'loc' => "{$baseUrl}/judgement/{$country}/{$row->id}",
                                    'changefreq' => 'yearly',
                                    'priority' => '0.65',
                                    'lastmod' => $this->formatDate($row->updated_at),
                                ];
                            }
                        }
                    });
                } catch (\Throwable $e) {}
            }

            $slice = array_slice($all, ($page - 1) * self::CHUNK_SIZE, self::CHUNK_SIZE);

            return $this->renderUrlset($slice);
        });
    }

    public function buildEditorialXml(string $baseUrl): string
    {
        return $this->remember('seo_sitemap_editorial_' . md5($baseUrl), function () use ($baseUrl): string {
            $urls = [];

            if ($this->hasTable('blog_categories')) {
                try {
                    foreach (BlogCategory::where('is_active', true)->select('slug', 'updated_at')->get() as $cat) {
                        $seg = $this->encodeSegment((string) $cat->slug);
                        if ($seg !== null) {
                            $urls[] = [
                                'loc' => "{$baseUrl}/blog?category={$seg}",
                                'changefreq' => 'weekly',
                                'priority' => '0.65',
                                'lastmod' => $this->formatDate($cat->updated_at),
                            ];
                        }
                    }
                } catch (\Throwable $e) {}
            }

            if ($this->hasTable('blog_posts')) {
                try {
                    BlogPost::live()->select('slug', 'published_at', 'updated_at')->orderByDesc('published_at')->chunk(500, function ($rows) use (&$urls, $baseUrl) {
                        foreach ($rows as $post) {
                            $seg = $this->encodeSegment((string) $post->slug);
                            if ($seg !== null) {
                                $urls[] = [
                                    'loc' => "{$baseUrl}/blog/{$seg}",
                                    'changefreq' => 'weekly',
                                    'priority' => '0.85',
                                    'lastmod' => $this->formatDate($post->updated_at ?: $post->published_at),
                                ];
                            }
                        }
                    });
                } catch (\Throwable $e) {}
            }

            $newsComingSoon = (string) homepage_setting('slide_1_news_coming_soon', '1') === '1';
            if (!$newsComingSoon) {
                if ($this->hasTable('news_categories')) {
                    try {
                        foreach (NewsCategory::where('is_enabled', true)->select('id', 'name')->get() as $cat) {
                            $seg = $this->encodeSegment((string) $cat->name);
                            if ($seg !== null) {
                                $urls[] = [
                                    'loc' => "{$baseUrl}/News/{$seg}/{$cat->id}",
                                    'changefreq' => 'daily',
                                    'priority' => '0.7',
                                    'lastmod' => Carbon::now()->toDateString(),
                                ];
                            }
                        }
                    } catch (\Throwable $e) {}
                }

                if ($this->hasTable('news_contents')) {
                    try {
                        NewsContent::select('id', 'title', 'news_category', 'updated_at', 'created_at')->orderByDesc('created_at')->chunk(500, function ($rows) use (&$urls, $baseUrl) {
                            foreach ($rows as $row) {
                                $cat = $this->encodeSegment((string) $row->news_category);
                                $title = $this->encodeSegment((string) $row->title);
                                if ($cat !== null && $title !== null) {
                                    $urls[] = [
                                        'loc' => "{$baseUrl}/News/{$cat}/{$title}/{$row->id}",
                                        'changefreq' => 'monthly',
                                        'priority' => '0.75',
                                        'lastmod' => $this->formatDate($row->updated_at ?: $row->created_at),
                                    ];
                                }
                            }
                        });
                    } catch (\Throwable $e) {}
                }
            }

            return $this->renderUrlset($urls);
        });
    }

    public function buildRssFeedXml(string $baseUrl): string
    {
        return $this->remember('seo_rss_feed_' . md5($baseUrl), function () use ($baseUrl): string {
            $siteName = SeoSettings::get('seo_site_name', 'Legals Forum');
            $siteDesc = SeoSettings::get('seo_default_description');
            $items = [];

            if ($this->hasTable('blog_posts')) {
                try {
                    foreach (BlogPost::live()->orderByDesc('published_at')->take(25)->get(['title', 'slug', 'excerpt', 'content', 'published_at', 'created_at']) as $post) {
                        $seg = $this->encodeSegment((string) $post->slug);
                        if ($seg === null) {
                            continue;
                        }
                        $dt = $post->published_at ?: $post->created_at ?: Carbon::now();
                        $items[] = [
                            'title' => (string) $post->title,
                            'link' => "{$baseUrl}/blog/{$seg}",
                            'description' => Str::limit(trim(strip_tags((string) ($post->excerpt ?: $post->content))), 260),
                            'pubDate' => Carbon::parse($dt)->toRssString(),
                            'timestamp' => Carbon::parse($dt)->timestamp,
                            'category' => 'Blog',
                        ];
                    }
                } catch (\Throwable $e) {}
            }

            if ($this->hasTable('post1992_acts')) {
                try {
                    foreach (Post1992Act::orderByDesc('id')->take(15)->get(['id', 'title', 'post_group', 'preamble', 'year', 'created_at']) as $act) {
                        $grp = $this->encodeSegment((string) ($act->post_group ?: 'Acts of Parliament'));
                        $ttl = $this->encodeSegment((string) $act->title);
                        if ($grp === null || $ttl === null) {
                            continue;
                        }
                        $dt = $act->created_at ?: Carbon::now();
                        $items[] = [
                            'title' => ucwords(strtolower((string) $act->title)),
                            'link' => "{$baseUrl}/new-laws/table-of-content/{$grp}/{$ttl}/{$act->id}",
                            'description' => Str::limit(trim(strip_tags((string) ($act->preamble ?: "Ghana legislation ({$act->year}) available on {$siteName}."))), 260),
                            'pubDate' => Carbon::parse($dt)->toRssString(),
                            'timestamp' => Carbon::parse($dt)->timestamp,
                            'category' => 'New Laws',
                        ];
                    }
                } catch (\Throwable $e) {}
            }

            if ($this->hasTable('gh_law_judgments')) {
                try {
                    foreach (GhLawJudgment::orderByDesc('id')->take(15)->get(['id', 'case_title', 'gh_law_judgment_group_name', 'reference_number', 'year', 'content', 'created_at']) as $case) {
                        $grp = $this->encodeSegment((string) $case->gh_law_judgment_group_name);
                        if ($grp === null) {
                            continue;
                        }
                        $dt = $case->created_at ?: Carbon::now();
                        $items[] = [
                            'title' => ucwords(strtolower((string) $case->case_title)),
                            'link' => "{$baseUrl}/judgement/Ghana/{$grp}/{$case->id}",
                            'description' => Str::limit(trim(strip_tags((string) ($case->reference_number ? "[{$case->reference_number}] " : '') . $case->content)), 260),
                            'pubDate' => Carbon::parse($dt)->toRssString(),
                            'timestamp' => Carbon::parse($dt)->timestamp,
                            'category' => 'Case Law',
                        ];
                    }
                } catch (\Throwable $e) {}
            }

            usort($items, fn (array $a, array $b) => $b['timestamp'] <=> $a['timestamp']);

            $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
            $xml .= '<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">' . "\n";
            $xml .= "  <channel>\n";
            $xml .= '    <title>' . $this->xmlEscape($siteName . ' — Ghana Legal Updates') . "</title>\n";
            $xml .= '    <link>' . $this->xmlEscape($baseUrl . '/') . "</link>\n";
            $xml .= '    <description>' . $this->xmlEscape($siteDesc) . "</description>\n";
            $xml .= "    <language>en-gh</language>\n";
            $xml .= '    <lastBuildDate>' . Carbon::now()->toRssString() . "</lastBuildDate>\n";
            $xml .= '    <atom:link href="' . $this->xmlEscape($baseUrl . '/feed.xml') . '" rel="self" type="application/rss+xml"/>' . "\n";

            foreach ($items as $item) {
                $xml .= "    <item>\n";
                $xml .= '      <title>' . $this->xmlEscape($item['title']) . "</title>\n";
                $xml .= '      <link>' . $this->xmlEscape($item['link']) . "</link>\n";
                $xml .= '      <guid isPermaLink="true">' . $this->xmlEscape($item['link']) . "</guid>\n";
                $xml .= '      <description>' . $this->xmlEscape($item['description']) . "</description>\n";
                $xml .= '      <category>' . $this->xmlEscape($item['category']) . "</category>\n";
                $xml .= '      <pubDate>' . $this->xmlEscape($item['pubDate']) . "</pubDate>\n";
                $xml .= "    </item>\n";
            }

            $xml .= "  </channel>\n";
            $xml .= '</rss>';

            return $xml;
        });
    }

    public function buildLlmsTxt(string $baseUrl): string
    {
        $siteName = SeoSettings::get('seo_site_name', 'Legals Forum');
        $stats = $this->getInventoryStats();

        $lines = [
            "# {$siteName}",
            '',
            "> Ghana's premier cloud-based legal research platform providing searchable access to the 1992 Constitution of Ghana, Acts of Parliament, Pre-1992 legislation, Supreme Court and Superior Court judgments, global constitutions, legal commentary, and news.",
            '',
            '## Key Legal Collections',
            "- [1992 Constitution of Ghana]({$baseUrl}/constitution/Republic/Ghana/1): Full chapter-by-chapter and article-by-article text ({$stats['ghana_articles']} articles).",
            "- [World Constitutions]({$baseUrl}/constitution/all_countries): Comparative national constitutions across Africa, Asia, Europe, North America, and South America ({$stats['world_constitutions']} records).",
            "- [New Laws (Post-1992 Legislation)]({$baseUrl}/new-laws): Fourth Republic Acts of Parliament, Regulations (L.I.), Constitutional Instruments (C.I.), Executive Instruments (E.I.), and Amendments ({$stats['new_laws']} records).",
            "- [Existing Laws (Pre-1992 Legislation)]({$baseUrl}/existing-laws): First, Second, and Third Republic Acts, PNDC Laws, NLC/NRC/SMC/AFRC Decrees ({$stats['existing_laws']} records).",
            "- [Ghana Case Laws]({$baseUrl}/judgement/Ghana): Judgments from the Supreme Court, Court of Appeal, High Court, Circuit Court, and District Court ({$stats['gh_cases']} cases).",
            "- [Foreign Case Laws]({$baseUrl}/judgement/all-countries): Comparative international judgments ({$stats['foreign_cases']} cases).",
            "- [Legal Blog & Commentary]({$baseUrl}/blog): Analysis and commentary by lawyers, researchers, and law students.",
            "- [Pricing & Subscriptions]({$baseUrl}/pricing): Plans for students, researchers, and lawyers.",
            '',
            '## Discovery & Search',
            "- [HTML Sitemap]({$baseUrl}/sitemap): Human-friendly directory of all platform sections, laws, constitutions, and case laws.",
            "- [XML Sitemap Index]({$baseUrl}/sitemap.xml)",
            "- [RSS Feed]({$baseUrl}/feed.xml)",
            "- Search endpoint: `{$baseUrl}/main_home_search?q={query}`",
        ];

        return implode("\n", $lines) . "\n";
    }

    public function buildRobotsTxt(string $baseUrl): string
    {
        $lines = [
            'User-agent: *',
            'Allow: /',
            '',
            '# Private, auth, and transactional endpoints',
            'Disallow: /admin',
            'Disallow: /admin/',
            'Disallow: /accounts/',
            'Disallow: /home',
            'Disallow: /login',
            'Disallow: /register',
            'Disallow: /password/',
            'Disallow: /email/',
            'Disallow: /get-started',
            'Disallow: /set-guest-access',
            'Disallow: /subscription',
            'Disallow: /process/',
            'Disallow: /alexpay/',
            'Disallow: /team/',
            'Disallow: /downloads',
            'Disallow: /bookmarks',
            'Disallow: /notes',
            'Disallow: /maintenance',
            'Disallow: /impersonate/',
            'Disallow: /adwoa/',
            'Disallow: /ads/',
            '',
            '# Search results and duplicate print/plain/PDF/filter variants',
            'Disallow: /main_home_search',
            'Disallow: /search-history',
            'Disallow: /search-autocomplete',
            'Disallow: /*_index_search',
            'Disallow: /*/filter/',
            'Disallow: /*/print_',
            'Disallow: /*/plain_',
            'Disallow: /*/pdf_',
            'Disallow: /*/print/',
            'Disallow: /*/plain/',
            'Disallow: /*/pdf/',
            'Disallow: /*/ajax-data',
            'Disallow: /*/fetch_data',
            '',
            'Sitemap: ' . rtrim($baseUrl, '/') . '/sitemap.xml',
            '',
        ];

        return implode("\n", $lines);
    }

    /**
     * @return array<string, int>
     */
    public function getInventoryStats(): array
    {
        return $this->remember('seo_sitemap_inventory_stats', function (): array {
            $ghanaArticles = $this->safeCount(GhanaArticle::class, 'ghana_articles');
            $worldConst = $this->safeCount(AllConstitution::class, 'all_constitutions');
            $newLaws = $this->safeCount(Post1992Act::class, 'post1992_acts')
                + $this->safeCount(ConstitutionalAct::class, 'constitutional_acts')
                + $this->safeCount(ExecutiveAct::class, 'executive_acts')
                + $this->safeCount(RegulationTitle::class, 'regulation_titles')
                + $this->safeCount(AmendedTitle::class, 'amended_titles')
                + $this->safeCount(AmendRegulationAct::class, 'amend_regulation_acts');
            $existingLaws = $this->safeCount(Pre1992LegislationAct::class, 'pre1992_legislation_acts');
            $ghCases = $this->safeCount(GhLawJudgment::class, 'gh_law_judgments');
            $foreignCases = $this->safeCount(ForeignLawJudgment::class, 'foreign_law_judgments');
            $caseLaws = $ghCases + $foreignCases;
            $blogPosts = 0;
            if ($this->hasTable('blog_posts')) {
                try {
                    $blogPosts = BlogPost::live()->count();
                } catch (\Throwable $e) {}
            }
            $newsPosts = $this->safeCount(NewsContent::class, 'news_contents');

            return [
                'ghana_articles' => $ghanaArticles,
                'world_constitutions' => $worldConst,
                'new_laws' => $newLaws,
                'existing_laws' => $existingLaws,
                'gh_cases' => $ghCases,
                'foreign_cases' => $foreignCases,
                'case_laws' => $caseLaws,
                'blog_posts' => $blogPosts,
                'news_posts' => $newsPosts,
                'total_indexable' => 26 + $ghanaArticles + $worldConst + $newLaws + $existingLaws + $caseLaws + $blogPosts,
            ];
        });
    }

    /**
     * Collect up to 50 key canonical URLs for IndexNow pings.
     *
     * @return array<int, string>
     */
    public function collectPriorityUrls(string $baseUrl): array
    {
        $urls = [
            $baseUrl . '/',
            $baseUrl . '/sitemap',
            $baseUrl . '/pricing',
            $baseUrl . '/constitution/Republic/Ghana/1',
            $baseUrl . '/constitution/all_countries',
            $baseUrl . '/new-laws',
            $baseUrl . '/existing-laws',
            $baseUrl . '/judgement/Ghana',
            $baseUrl . '/judgement/1/Supreme-Court',
            $baseUrl . '/judgement/2/High-Court',
            $baseUrl . '/judgement/3/Court-of-Appeal',
            $baseUrl . '/blog',
        ];

        if ($this->hasTable('blog_posts')) {
            try {
                foreach (BlogPost::live()->orderByDesc('published_at')->take(10)->pluck('slug') as $slug) {
                    $seg = $this->encodeSegment((string) $slug);
                    if ($seg !== null) {
                        $urls[] = "{$baseUrl}/blog/{$seg}";
                    }
                }
            } catch (\Throwable $e) {}
        }

        if ($this->hasTable('post1992_acts')) {
            try {
                foreach (Post1992Act::orderByDesc('id')->take(15)->get(['id', 'title', 'post_group']) as $act) {
                    $grp = $this->encodeSegment((string) ($act->post_group ?: 'Acts of Parliament'));
                    $ttl = $this->encodeSegment((string) $act->title);
                    if ($grp !== null && $ttl !== null) {
                        $urls[] = "{$baseUrl}/new-laws/table-of-content/{$grp}/{$ttl}/{$act->id}";
                    }
                }
            } catch (\Throwable $e) {}
        }

        if ($this->hasTable('gh_law_judgments')) {
            try {
                foreach (GhLawJudgment::orderByDesc('id')->take(14)->get(['id', 'gh_law_judgment_group_name']) as $case) {
                    $grp = $this->encodeSegment((string) $case->gh_law_judgment_group_name);
                    if ($grp !== null) {
                        $urls[] = "{$baseUrl}/judgement/Ghana/{$grp}/{$case->id}";
                    }
                }
            } catch (\Throwable $e) {}
        }

        return array_slice(array_values(array_unique($urls)), 0, 50);
    }

    /**
     * Build structured data for the public, human-friendly HTML sitemap page (/sitemap).
     *
     * @return array<string, mixed>
     */
    public function getHtmlSitemapData(string $baseUrl): array
    {
        return $this->remember('seo_html_sitemap_data_' . md5($baseUrl), function () use ($baseUrl): array {
            $stats = $this->getInventoryStats();

            $corePages = [
                ['label' => 'Homepage', 'url' => '/', 'desc' => "Ghana's premier cloud-based legal research platform"],
                ['label' => '1992 Constitution of Ghana', 'url' => '/constitution/Republic/Ghana/1', 'desc' => 'Complete searchable text with chapters & articles'],
                ['label' => 'New Laws (Post-1992)', 'url' => '/new-laws', 'desc' => 'Fourth Republic Acts, L.I., C.I., E.I. & Amendments'],
                ['label' => 'Existing Laws (Pre-1992)', 'url' => '/existing-laws', 'desc' => '1st–3rd Republic Acts, PNDC Laws & Decrees'],
                ['label' => 'Ghana Case Laws', 'url' => '/judgement/Ghana', 'desc' => 'Supreme Court, Court of Appeal, High Court & lower courts'],
                ['label' => 'Legal Blog & Commentary', 'url' => '/blog', 'desc' => 'Articles from lawyers, researchers & law students'],
                ['label' => 'Pricing & Plans', 'url' => '/pricing', 'desc' => 'Subscriptions for students, researchers & lawyers'],
                ['label' => 'Legal Chatroom', 'url' => '/chatroom', 'desc' => 'Community discussions & legal forums'],
                ['label' => 'Legal Jobs Board', 'url' => '/jobs', 'desc' => 'Careers, pupillage & chamber opportunities'],
                ['label' => 'Legal Marketplace', 'url' => '/marketplace', 'desc' => 'Legal tools, publications & professional resources'],
                ['label' => 'Global Search', 'url' => '/main_home_search', 'desc' => 'Search across laws, constitutions & judgments'],
            ];

            // Constitution section
            $ghanaActs = [];
            if ($this->hasTable('ghana_acts')) {
                try {
                    foreach (GhanaAct::select('id', 'title')->orderBy('id')->get() as $act) {
                        $ghanaActs[] = [
                            'title' => ucwords(strtolower((string) $act->title)),
                            'url' => '/constitution/Republic/Ghana/' . $act->id,
                            'badge' => '1992',
                        ];
                    }
                } catch (\Throwable $e) {}
            }
            if (empty($ghanaActs)) {
                $ghanaActs[] = [
                    'title' => 'The Constitution of the Republic of Ghana 1992',
                    'url' => '/constitution/Republic/Ghana/1',
                    'badge' => '1992',
                ];
            }

            if ($this->hasTable('gh_amended_acts')) {
                try {
                    foreach (GhAmendedAct::select('id', 'title')->orderBy('id')->get() as $act) {
                        $ghanaActs[] = [
                            'title' => ucwords(strtolower((string) $act->title)),
                            'url' => '/constitution_amended/Republic/Ghana/' . $act->id,
                            'badge' => 'Amended',
                        ];
                    }
                } catch (\Throwable $e) {}
            }

            $ghanaChapters = [];
            if ($this->hasTable('ghana_articles')) {
                try {
                    $rows = GhanaArticle::select('id', 'chapter')->orderBy('id')->get();
                    $grouped = [];
                    foreach ($rows as $row) {
                        $chapter = trim((string) $row->chapter);
                        if ($chapter === '') {
                            continue;
                        }
                        if (!isset($grouped[$chapter])) {
                            $grouped[$chapter] = [
                                'title' => ucwords(strtolower($chapter)),
                                'url' => '/constitution/Republic/constitution_content/' . $row->id,
                                'count' => 0,
                            ];
                        }
                        $grouped[$chapter]['count']++;
                    }
                    $ghanaChapters = array_values($grouped);
                } catch (\Throwable $e) {}
            }

            $continents = [
                ['title' => 'All World Constitutions', 'url' => '/constitution/all_countries'],
                ['title' => 'Africa Constitutions', 'url' => '/constitution/all-countries/1/Africa'],
                ['title' => 'Asia Constitutions', 'url' => '/constitution/all-countries/2/Asia'],
                ['title' => 'Europe Constitutions', 'url' => '/constitution/all-countries/3/Europe'],
                ['title' => 'North America Constitutions', 'url' => '/constitution/all-countries/4/North-America'],
                ['title' => 'South America Constitutions', 'url' => '/constitution/all-countries/5/South-America'],
            ];

            $worldConstitutions = [];
            if ($this->hasTable('all_constitutions')) {
                try {
                    foreach (AllConstitution::select('id', 'title', 'country', 'continent', 'year')->orderBy('country')->take(60)->get() as $row) {
                        $cSeg = $this->encodeSegment((string) $row->continent);
                        $countrySeg = $this->encodeSegment((string) $row->country);
                        if ($cSeg !== null && $countrySeg !== null) {
                            $worldConstitutions[] = [
                                'title' => ucwords(strtolower((string) ($row->country ? "{$row->country} — {$row->title}" : $row->title))),
                                'url' => "/constitution/1/{$cSeg}/{$countrySeg}/{$row->id}",
                                'badge' => (string) ($row->year ?: $row->continent),
                            ];
                        }
                    }
                } catch (\Throwable $e) {}
            }

            // New Laws (Post-1992)
            $newLawHubs = [
                ['title' => 'All New Laws (Post-1992)', 'url' => '/new-laws'],
                ['title' => 'Acts of Parliament', 'url' => '/new-laws/1/Acts%20of%20Parliament'],
                ['title' => 'Regulations & L.I.', 'url' => '/new-laws/only-regulations'],
                ['title' => 'Amendment Acts', 'url' => '/new-laws/only-amendments'],
                ['title' => 'Constitutional Instruments', 'url' => '/new-laws/Constitutional-Intruments'],
                ['title' => 'Executive Instruments', 'url' => '/new-laws/Executive-Intruments'],
            ];

            $newLawItems = [];
            if ($this->hasTable('post1992_acts')) {
                try {
                    foreach (Post1992Act::select('id', 'title', 'post_group', 'year')->orderBy('title')->take(120)->get() as $row) {
                        $grp = $this->encodeSegment((string) ($row->post_group ?: 'Acts of Parliament'));
                        $ttl = $this->encodeSegment((string) $row->title);
                        if ($grp !== null && $ttl !== null) {
                            $newLawItems[] = [
                                'title' => ucwords(strtolower((string) $row->title)),
                                'url' => "/new-laws/table-of-content/{$grp}/{$ttl}/{$row->id}",
                                'year' => (string) ($row->year ?? ''),
                                'group' => 'Act',
                            ];
                        }
                    }
                } catch (\Throwable $e) {}
            }
            if ($this->hasTable('regulation_titles')) {
                try {
                    foreach (RegulationTitle::select('id', 'title', 'act_category', 'year')->orderBy('title')->take(30)->get() as $row) {
                        $grp = $this->encodeSegment((string) ($row->act_category ?: 'Regulations'));
                        $ttl = $this->encodeSegment((string) $row->title);
                        if ($grp !== null && $ttl !== null) {
                            $newLawItems[] = [
                                'title' => ucwords(strtolower((string) $row->title)),
                                'url' => "/new-laws/regulation_acts_table_of_content/{$grp}/{$ttl}/{$row->id}",
                                'year' => (string) ($row->year ?? ''),
                                'group' => 'L.I.',
                            ];
                        }
                    }
                } catch (\Throwable $e) {}
            }
            if ($this->hasTable('amended_titles')) {
                try {
                    foreach (AmendedTitle::select('id', 'title', 'post_category', 'year')->orderBy('title')->take(30)->get() as $row) {
                        $grp = $this->encodeSegment((string) ($row->post_category ?: 'Amendments'));
                        $ttl = $this->encodeSegment((string) $row->title);
                        if ($grp !== null && $ttl !== null) {
                            $newLawItems[] = [
                                'title' => ucwords(strtolower((string) $row->title)),
                                'url' => "/new-laws/amended_acts_table_of_content/{$grp}/{$ttl}/{$row->id}",
                                'year' => (string) ($row->year ?? ''),
                                'group' => 'Amendment',
                            ];
                        }
                    }
                } catch (\Throwable $e) {}
            }

            // Existing Laws (Pre-1992)
            $existingLawHubs = [
                ['title' => 'All Existing Laws', 'url' => '/existing-laws'],
                ['title' => 'First Republic', 'url' => '/existing-laws/1/First-Republic'],
                ['title' => 'Second Republic', 'url' => '/existing-laws/2/Second-Republic'],
                ['title' => 'Third Republic', 'url' => '/existing-laws/3/Third-Republic'],
                ['title' => 'PNDC Laws', 'url' => '/existing-laws/4/PNDC-Law'],
                ['title' => 'NLC Decrees', 'url' => '/existing-laws/5/NLC-Decree'],
                ['title' => 'NRC Decrees', 'url' => '/existing-laws/6/NRC-Decree'],
                ['title' => 'SMC Decrees', 'url' => '/existing-laws/7/SMC-Decree'],
                ['title' => 'AFRC Decrees', 'url' => '/existing-laws/8/AFRC-Decree'],
            ];

            $existingLawItems = [];
            if ($this->hasTable('pre1992_legislation_acts')) {
                try {
                    foreach (Pre1992LegislationAct::select('id', 'title', 'pre_1992_group', 'year')->orderBy('title')->take(150)->get() as $row) {
                        $grp = $this->encodeSegment((string) ($row->pre_1992_group ?: 'Existing Laws'));
                        $ttl = $this->encodeSegment((string) $row->title);
                        if ($grp !== null && $ttl !== null) {
                            $existingLawItems[] = [
                                'title' => ucwords(strtolower((string) $row->title)),
                                'url' => "/existing-laws/{$grp}/{$ttl}/{$row->id}",
                                'year' => (string) ($row->year ?? ''),
                                'group' => (string) ($row->pre_1992_group ?: 'Pre-1992'),
                            ];
                        }
                    }
                } catch (\Throwable $e) {}
            }

            // Case Laws
            $caseLawHubs = [
                ['title' => 'All Ghana Case Laws', 'url' => '/judgement/Ghana'],
                ['title' => 'Supreme Court', 'url' => '/judgement/1/Supreme-Court'],
                ['title' => 'Court of Appeal', 'url' => '/judgement/3/Court-of-Appeal'],
                ['title' => 'High Court', 'url' => '/judgement/2/High-Court'],
                ['title' => 'Circuit Court', 'url' => '/judgement/4/Circuit-Court'],
                ['title' => 'District Court', 'url' => '/judgement/5/District-Court'],
                ['title' => 'Foreign Case Laws', 'url' => '/judgement/all-countries'],
            ];

            $caseLawItems = [];
            if ($this->hasTable('gh_law_judgments')) {
                try {
                    foreach (GhLawJudgment::select('id', 'case_title', 'reference_number', 'gh_law_judgment_group_name', 'year')->orderByDesc('year')->orderByDesc('id')->take(150)->get() as $row) {
                        $grp = $this->encodeSegment((string) $row->gh_law_judgment_group_name);
                        if ($grp !== null) {
                            $caseLawItems[] = [
                                'title' => ucwords(strtolower((string) $row->case_title)),
                                'url' => "/judgement/Ghana/{$grp}/{$row->id}",
                                'year' => (string) ($row->year ?? ''),
                                'group' => str_replace('-', ' ', (string) $row->gh_law_judgment_group_name),
                                'ref' => (string) ($row->reference_number ?? ''),
                            ];
                        }
                    }
                } catch (\Throwable $e) {}
            }

            // Editorial (Blog & News)
            $blogCategories = [];
            if ($this->hasTable('blog_categories')) {
                try {
                    foreach (BlogCategory::where('is_active', true)->select('name', 'slug')->orderBy('sort_order')->get() as $cat) {
                        $seg = $this->encodeSegment((string) $cat->slug);
                        if ($seg !== null) {
                            $blogCategories[] = [
                                'title' => (string) $cat->name,
                                'url' => "/blog?category={$seg}",
                            ];
                        }
                    }
                } catch (\Throwable $e) {}
            }

            $blogPosts = [];
            if ($this->hasTable('blog_posts')) {
                try {
                    foreach (BlogPost::live()->select('title', 'slug', 'published_at')->orderByDesc('published_at')->take(50)->get() as $post) {
                        $seg = $this->encodeSegment((string) $post->slug);
                        if ($seg !== null) {
                            $blogPosts[] = [
                                'title' => (string) $post->title,
                                'url' => "/blog/{$seg}",
                                'date' => $this->formatDate($post->published_at),
                            ];
                        }
                    }
                } catch (\Throwable $e) {}
            }

            $newsCategories = [];
            $newsArticles = [];
            $newsComingSoon = (string) homepage_setting('slide_1_news_coming_soon', '1') === '1';
            if (!$newsComingSoon) {
                if ($this->hasTable('news_categories')) {
                    try {
                        foreach (NewsCategory::where('is_enabled', true)->select('id', 'name')->get() as $cat) {
                            $seg = $this->encodeSegment((string) $cat->name);
                            if ($seg !== null) {
                                $newsCategories[] = [
                                    'title' => (string) $cat->name,
                                    'url' => "/News/{$seg}/{$cat->id}",
                                ];
                            }
                        }
                    } catch (\Throwable $e) {}
                }
                if ($this->hasTable('news_contents')) {
                    try {
                        foreach (NewsContent::select('id', 'title', 'news_category', 'created_at')->orderByDesc('created_at')->take(30)->get() as $row) {
                            $catSeg = $this->encodeSegment((string) $row->news_category);
                            $ttlSeg = $this->encodeSegment((string) $row->title);
                            if ($catSeg !== null && $ttlSeg !== null) {
                                $newsArticles[] = [
                                    'title' => (string) $row->title,
                                    'url' => "/News/{$catSeg}/{$ttlSeg}/{$row->id}",
                                    'date' => $this->formatDate($row->created_at),
                                ];
                            }
                        }
                    } catch (\Throwable $e) {}
                }
            }

            // Footer / Informational pages
            $footerPages = [];
            if ($this->hasTable('footer_contents')) {
                try {
                    foreach (FooterContent::select('id', 'footer_note')->get() as $fc) {
                        $seg = $this->encodeSegment((string) $fc->footer_note);
                        if ($seg !== null) {
                            $footerPages[] = [
                                'title' => (string) $fc->footer_note,
                                'url' => "/caption/{$seg}/{$fc->id}",
                            ];
                        }
                    }
                } catch (\Throwable $e) {}
            }

            // Machine-readable XML / discovery endpoints
            $xmlSitemaps = [
                ['label' => 'XML Sitemap Index', 'url' => '/sitemap.xml', 'type' => 'XML Index'],
                ['label' => 'Static & Hub Pages Sitemap', 'url' => '/sitemap-static.xml', 'type' => 'XML'],
                ['label' => 'Constitutions Sitemap', 'url' => '/sitemap-constitutions.xml', 'type' => 'XML'],
                ['label' => 'New Laws Sitemap (Part 1)', 'url' => '/sitemap-new-laws-1.xml', 'type' => 'XML'],
                ['label' => 'Existing Laws Sitemap (Part 1)', 'url' => '/sitemap-existing-laws-1.xml', 'type' => 'XML'],
                ['label' => 'Case Laws Sitemap (Part 1)', 'url' => '/sitemap-case-laws-1.xml', 'type' => 'XML'],
                ['label' => 'Blog & News Sitemap', 'url' => '/sitemap-editorial.xml', 'type' => 'XML'],
                ['label' => 'Robots Directives', 'url' => '/robots.txt', 'type' => 'TXT'],
                ['label' => 'RSS 2.0 Feed', 'url' => '/feed.xml', 'type' => 'RSS'],
                ['label' => 'AI Discovery Index (llms.txt)', 'url' => '/llms.txt', 'type' => 'TXT'],
            ];

            return [
                'stats' => $stats,
                'core_pages' => $corePages,
                'constitution' => [
                    'ghana_acts' => $ghanaActs,
                    'ghana_chapters' => $ghanaChapters,
                    'continents' => $continents,
                    'world_constitutions' => $worldConstitutions,
                ],
                'new_laws' => [
                    'hubs' => $newLawHubs,
                    'items' => $newLawItems,
                ],
                'existing_laws' => [
                    'hubs' => $existingLawHubs,
                    'items' => $existingLawItems,
                ],
                'case_laws' => [
                    'hubs' => $caseLawHubs,
                    'items' => $caseLawItems,
                ],
                'editorial' => [
                    'blog_categories' => $blogCategories,
                    'blog_posts' => $blogPosts,
                    'news_categories' => $newsCategories,
                    'news_articles' => $newsArticles,
                    'news_coming_soon' => $newsComingSoon,
                ],
                'footer_pages' => $footerPages,
                'xml_sitemaps' => $xmlSitemaps,
                'updated_at' => Carbon::now()->format('M j, Y'),
            ];
        });
    }

    public static function clearCache(): void
    {
        try {
            $keys = Cache::get(self::TRACKED_KEYS_CACHE, []);
            if (is_array($keys)) {
                foreach ($keys as $key) {
                    Cache::forget($key);
                }
            }
            Cache::forget(self::TRACKED_KEYS_CACHE);
            Cache::forget('seo_sitemap_inventory_stats');
        } catch (\Throwable $e) {
            // Safe ignore
        }
    }

    /**
     * Encode a single URL path segment; returns null if empty or contains literal '/'.
     * Literal slashes encoded as %2F cause 404 errors on default Apache/Hostinger configs.
     */
    public function encodeSegment(string $segment): ?string
    {
        $trimmed = trim($segment);
        if ($trimmed === '' || str_contains($trimmed, '/')) {
            return null;
        }

        return rawurlencode($trimmed);
    }

    public function xmlEscape(string $value): string
    {
        return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    /**
     * @param  array<int, array<string, string>>  $urls
     */
    protected function renderUrlset(array $urls): string
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $u) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . $this->xmlEscape($u['loc']) . "</loc>\n";
            if (!empty($u['lastmod'])) {
                $xml .= '    <lastmod>' . $this->xmlEscape($u['lastmod']) . "</lastmod>\n";
            }
            if (!empty($u['changefreq'])) {
                $xml .= '    <changefreq>' . $this->xmlEscape($u['changefreq']) . "</changefreq>\n";
            }
            if (!empty($u['priority'])) {
                $xml .= '    <priority>' . $this->xmlEscape($u['priority']) . "</priority>\n";
            }
            $xml .= "  </url>\n";
        }
        $xml .= '</urlset>';

        return $xml;
    }

    protected function remember(string $key, \Closure $callback)
    {
        try {
            $keys = Cache::get(self::TRACKED_KEYS_CACHE, []);
            if (!is_array($keys)) {
                $keys = [];
            }
            if (!in_array($key, $keys, true)) {
                $keys[] = $key;
                Cache::put(self::TRACKED_KEYS_CACHE, $keys, self::CACHE_TTL + 3600);
            }

            return Cache::remember($key, self::CACHE_TTL, $callback);
        } catch (\Throwable $e) {
            return $callback();
        }
    }

    protected function formatDate($value): string
    {
        if (!$value) {
            return Carbon::now()->toDateString();
        }
        try {
            return Carbon::parse($value)->toDateString();
        } catch (\Throwable $e) {
            return Carbon::now()->toDateString();
        }
    }

    protected function hasTable(string $table): bool
    {
        try {
            return Schema::hasTable($table);
        } catch (\Throwable $e) {
            return false;
        }
    }

    protected function safeCount(string $modelClass, string $table): int
    {
        if (!$this->hasTable($table)) {
            return 0;
        }
        try {
            return (int) $modelClass::count();
        } catch (\Throwable $e) {
            return 0;
        }
    }
}
