<?php

namespace App\Services;

use App\AmendedArticle;
use App\BlogPost;
use App\GhAmendedArticle;
use App\GhLawJudgment;
use App\GhanaArticle;
use App\NewsContent;
use App\Post1992Act;
use App\Post1992Article;
use App\RegistrationSetting;
use App\RegulationArticle;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AdwoaLegalAssistantService
{
    const SETTING_ENABLED_KEY = 'adwoa_enabled';
    const SETTING_GUEST_QUOTA_KEY = 'adwoa_guest_daily_quota';
    const DEFAULT_GUEST_DAILY_QUOTA = 7;
    const MIN_GUEST_DAILY_QUOTA = 1;
    const MAX_GUEST_DAILY_QUOTA = 50;
    const GUEST_COOKIE_NAME = 'adwoa_guest_id';

    /**
     * Determine whether the Adwoa chatbot is enabled by the Super Admin.
     */
    public static function isEnabled(): bool
    {
        try {
            $value = RegistrationSetting::get(self::SETTING_ENABLED_KEY, '1');
            return $value === '1' || $value === 1 || $value === true || $value === 'true';
        } catch (\Throwable $e) {
            return true;
        }
    }

    /**
     * Return the configured daily question limit for unauthenticated guests.
     */
    public static function guestDailyQuota(): int
    {
        try {
            $raw = (int) RegistrationSetting::get(self::SETTING_GUEST_QUOTA_KEY, (string) self::DEFAULT_GUEST_DAILY_QUOTA);
            if ($raw < self::MIN_GUEST_DAILY_QUOTA) {
                return self::DEFAULT_GUEST_DAILY_QUOTA;
            }
            return min($raw, self::MAX_GUEST_DAILY_QUOTA);
        } catch (\Throwable $e) {
            return self::DEFAULT_GUEST_DAILY_QUOTA;
        }
    }

    /**
     * Resolve or generate a persistent pseudonymous guest identifier.
     */
    public static function resolveGuestId(Request $request): array
    {
        $existing = (string) $request->cookie(self::GUEST_COOKIE_NAME, '');
        if (preg_match('/^[a-f0-9]{32}$/i', $existing)) {
            return [
                'id' => strtolower($existing),
                'is_new' => false,
            ];
        }

        return [
            'id' => bin2hex(random_bytes(16)),
            'is_new' => true,
        ];
    }

    /**
     * Build current daily quota status for the requester (unlimited for signed-in users).
     */
    public static function getQuotaStatus(Request $request, ?string $guestId = null): array
    {
        if (Auth::check()) {
            return [
                'is_guest' => false,
                'unlimited' => true,
                'limit' => null,
                'used' => 0,
                'remaining' => null,
                'exhausted' => false,
            ];
        }

        $limit = self::guestDailyQuota();
        $dateKey = Carbon::today()->format('Y-m-d');
        $ipKey = self::ipQuotaCacheKey($dateKey, (string) $request->ip());

        $ipUsed = (int) Cache::get($ipKey, 0);
        $gidUsed = 0;

        if ($guestId !== null && $guestId !== '') {
            $gidKey = self::guestIdQuotaCacheKey($dateKey, $guestId);
            $gidUsed = (int) Cache::get($gidKey, 0);
        }

        $used = max($ipUsed, $gidUsed);
        $remaining = max(0, $limit - $used);

        return [
            'is_guest' => true,
            'unlimited' => false,
            'limit' => $limit,
            'used' => $used,
            'remaining' => $remaining,
            'exhausted' => $used >= $limit,
        ];
    }

    /**
     * Increment the guest daily quota usage for today and return the updated status.
     */
    public static function consumeGuestQuota(Request $request, string $guestId): array
    {
        if (Auth::check()) {
            return self::getQuotaStatus($request, $guestId);
        }

        $limit = self::guestDailyQuota();
        $dateKey = Carbon::today()->format('Y-m-d');
        $expiresAt = Carbon::tomorrow()->addMinutes(5);

        $ipKey = self::ipQuotaCacheKey($dateKey, (string) $request->ip());
        $gidKey = self::guestIdQuotaCacheKey($dateKey, $guestId);

        $nextCount = max((int) Cache::get($ipKey, 0), (int) Cache::get($gidKey, 0)) + 1;

        Cache::put($ipKey, $nextCount, $expiresAt);
        if ($guestId !== '') {
            Cache::put($gidKey, $nextCount, $expiresAt);
        }

        $remaining = max(0, $limit - $nextCount);

        return [
            'is_guest' => true,
            'unlimited' => false,
            'limit' => $limit,
            'used' => $nextCount,
            'remaining' => $remaining,
            'exhausted' => $nextCount >= $limit,
        ];
    }

    /**
     * Indicate whether an external LLM API key (Gemini or OpenAI) is configured.
     */
    public static function hasExternalLlmConfigured(): bool
    {
        $provider = strtolower((string) config('services.adwoa.provider', 'auto'));
        if ($provider === 'local') {
            return false;
        }

        return !empty(config('services.adwoa.gemini_api_key'))
            || !empty(config('services.adwoa.openai_api_key'));
    }

    /**
     * Answer a user's legal question grounded in Legals Forum's platform corpora and Ghana law updates.
     */
    public function answer(string $message, array $history = []): array
    {
        $cleanQuestion = trim(preg_replace('/\s+/', ' ', $message));

        if ($this->isGreeting($cleanQuestion)) {
            return [
                'reply' => "Akwaaba! I'm **Adwoa**, your Legals Forum Legal Assistant.\n\n"
                    . "Ask me everyday legal questions in Ghana or search across our **1992 Constitution**, **Pre- & Post-1992 Acts**, **Ghana Case Laws**, and **recent Acts of Parliament & legal updates**.\n\n"
                    . "For example, try asking:\n"
                    . "- *When a police officer stops me, what should I do or say first?*\n"
                    . "- *Can my landlord lock me out or increase rent without notice?*\n"
                    . "- *What are some recent new laws and Acts passed in Ghana?*",
                'citations' => [],
                'follow_ups' => [
                    'When a police stops me, what should I do or say first?',
                    'Can my landlord evict me without a court order?',
                    'What are some recent new laws and Acts passed in Ghana?',
                ],
                'topic' => 'greeting',
                'engine' => 'platform_corpus',
            ];
        }

        $topicMatch = $this->matchTopicPlaybook($cleanQuestion);
        $isRecentUpdatesQuery = ($topicMatch && $topicMatch['slug'] === 'recent_laws')
            || $this->looksLikeRecentLawsQuery($cleanQuestion);

        $extraTerms = $topicMatch ? $topicMatch['search_terms'] : [];
        $citations = $this->searchPlatformDocuments($cleanQuestion, $extraTerms, $isRecentUpdatesQuery);

        // Try optional grounded LLM synthesis first when configured
        $llmEngine = null;
        $llmReply = $this->tryExternalLlmSynthesis($cleanQuestion, $citations, $topicMatch, $history, $llmEngine);

        if ($llmReply !== null && $llmEngine !== null) {
            return [
                'reply' => $llmReply,
                'citations' => $citations,
                'follow_ups' => $this->resolveFollowUps($topicMatch, $isRecentUpdatesQuery),
                'topic' => $topicMatch['slug'] ?? 'general',
                'engine' => $llmEngine,
            ];
        }

        $composedReply = $this->composeGroundedReply($cleanQuestion, $topicMatch, $citations, $isRecentUpdatesQuery);

        return [
            'reply' => $composedReply,
            'citations' => $citations,
            'follow_ups' => $this->resolveFollowUps($topicMatch, $isRecentUpdatesQuery),
            'topic' => $topicMatch['slug'] ?? 'general',
            'engine' => 'platform_corpus',
        ];
    }

    /**
     * Search across Constitution, Post-1992 laws, Pre-1992 laws, Case Laws, and News/Blog updates.
     */
    public function searchPlatformDocuments(string $query, array $extraTerms = [], bool $includeRecentUpdates = false): array
    {
        $keywords = $this->extractKeywords($query, $extraTerms);
        if (empty($keywords) && !$includeRecentUpdates) {
            return [];
        }

        $candidates = [];

        if (!empty($keywords)) {
            $naturalQuery = implode(' ', array_slice($keywords, 0, 8));

            $candidates = array_merge(
                $candidates,
                $this->queryGhanaConstitution($naturalQuery, $keywords),
                $this->queryPost1992Laws($naturalQuery, $keywords),
                $this->queryPre1992Laws($naturalQuery, $keywords),
                $this->queryCaseLaws($naturalQuery, $keywords),
                $this->queryBlogAndNews($keywords)
            );
        }

        if ($includeRecentUpdates || count($candidates) < 3) {
            $candidates = array_merge($candidates, $this->queryLatestActsAndNews($keywords));
        }

        // Score, deduplicate by URL, and return the top 6 most relevant citations
        $deduped = [];
        foreach ($candidates as $item) {
            if (empty($item['url']) || empty($item['title'])) {
                continue;
            }
            $urlKey = $item['url'];
            if (!isset($deduped[$urlKey]) || ($item['score'] ?? 0) > ($deduped[$urlKey]['score'] ?? 0)) {
                $deduped[$urlKey] = $item;
            }
        }

        $ranked = array_values($deduped);
        usort($ranked, function ($a, $b) {
            return ($b['score'] ?? 0) <=> ($a['score'] ?? 0);
        });

        $top = array_slice($ranked, 0, 6);

        return array_map(function ($item) {
            unset($item['score']);
            return $item;
        }, $top);
    }

    protected function queryGhanaConstitution(string $naturalQuery, array $keywords): array
    {
        $results = [];

        foreach ([
            [
                'model' => GhanaArticle::class,
                'table' => 'ghana_articles',
                'type' => '1992 Constitution',
                'url_prefix' => '/constitution/Republic/constitution_content/',
                'boost' => 18,
            ],
            [
                'model' => GhAmendedArticle::class,
                'table' => 'gh_amended_articles',
                'type' => 'Constitution (Amended)',
                'url_prefix' => '/constitution_amended/Republic/constitution_content/',
                'boost' => 15,
            ],
        ] as $cfg) {
            try {
                if (!Schema::hasTable($cfg['table'])) {
                    continue;
                }
                $model = $cfg['model'];
                $rows = $this->runFulltextOrLikeQuery(
                    $model::query(),
                    'articles, gh_title, chapter, section',
                    ['articles', 'gh_title', 'chapter', 'section'],
                    $naturalQuery,
                    $keywords,
                    3
                );

                foreach ($rows as $row) {
                    $cleanText = $this->cleanText($row->articles ?? '');
                    if ($cleanText === '') {
                        continue;
                    }
                    $reference = trim(implode(' · ', array_filter([
                        $row->chapter ?? '',
                        $row->section ?? '',
                    ])));
                    $results[] = [
                        'title' => trim((string) ($row->gh_title ?: '1992 Constitution of the Republic of Ghana')),
                        'reference' => $reference !== '' ? $reference : 'Constitutional Provision',
                        'source_type' => $cfg['type'],
                        'excerpt' => $this->makeExcerpt($cleanText, $keywords),
                        'url' => $cfg['url_prefix'] . $row->id,
                        'score' => $this->scoreText($cleanText . ' ' . $reference, $keywords) + $cfg['boost'],
                    ];
                }
            } catch (\Throwable $e) {
                continue;
            }
        }

        return $results;
    }

    protected function queryPost1992Laws(string $naturalQuery, array $keywords): array
    {
        $results = [];

        $corpora = [
            [
                'model' => Post1992Article::class,
                'table' => 'post1992_articles',
                'match_cols' => 'content, post_act, part, section',
                'like_cols' => ['content', 'post_act', 'section'],
                'title_col' => 'post_act',
                'part_col' => 'part',
                'type' => 'Acts of Parliament (Post-1992)',
                'url_prefix' => '/new-laws/content/',
                'boost' => 16,
            ],
            [
                'model' => RegulationArticle::class,
                'table' => 'regulation_articles',
                'match_cols' => 'content, regulation_title, part, section',
                'like_cols' => ['content', 'regulation_title', 'section'],
                'title_col' => 'regulation_title',
                'part_col' => 'part',
                'type' => 'Regulation / L.I.',
                'url_prefix' => '/new-laws/content/',
                'boost' => 12,
            ],
            [
                'model' => AmendedArticle::class,
                'table' => 'amended_articles',
                'match_cols' => 'content, act_title, section',
                'like_cols' => ['content', 'act_title', 'section'],
                'title_col' => 'act_title',
                'part_col' => null,
                'type' => 'Amended Act',
                'url_prefix' => '/new-laws/amended_acts/content/',
                'boost' => 13,
            ],
        ];

        foreach ($corpora as $cfg) {
            try {
                if (!Schema::hasTable($cfg['table'])) {
                    continue;
                }
                $model = $cfg['model'];
                $rows = $this->runFulltextOrLikeQuery(
                    $model::query(),
                    $cfg['match_cols'],
                    $cfg['like_cols'],
                    $naturalQuery,
                    $keywords,
                    3
                );

                foreach ($rows as $row) {
                    $cleanText = $this->cleanText($row->content ?? '');
                    if ($cleanText === '') {
                        continue;
                    }
                    $title = trim((string) ($row->{$cfg['title_col']} ?? 'Ghana Legislation'));
                    $partVal = $cfg['part_col'] ? ($row->{$cfg['part_col']} ?? '') : '';
                    $reference = trim(implode(' · ', array_filter([$partVal, $row->section ?? ''])));

                    $results[] = [
                        'title' => $title,
                        'reference' => $reference !== '' ? $reference : 'Statutory Provision',
                        'source_type' => $cfg['type'],
                        'excerpt' => $this->makeExcerpt($cleanText, $keywords),
                        'url' => $cfg['url_prefix'] . $row->id,
                        'score' => $this->scoreText($title . ' ' . $cleanText, $keywords) + $cfg['boost'],
                    ];
                }
            } catch (\Throwable $e) {
                continue;
            }
        }

        return $results;
    }

    protected function queryPre1992Laws(string $naturalQuery, array $keywords): array
    {
        $results = [];

        try {
            if (!Schema::hasTable('pre1992_legislation_articles')) {
                return [];
            }

            $baseQuery = DB::table('pre1992_legislation_articles as a');
            if (Schema::hasTable('pre1992_legislation_acts')) {
                $baseQuery->leftJoin('pre1992_legislation_acts as acts', 'acts.title', '=', 'a.pre_1992_act')
                    ->select('a.id', 'a.pre_1992_act', 'a.section', 'a.content', 'acts.year', 'acts.pre_1992_group');
            } else {
                $baseQuery->select('a.id', 'a.pre_1992_act', 'a.section', 'a.content');
            }

            $rows = $this->runFulltextOrLikeQuery(
                $baseQuery,
                'a.content, a.section, a.pre_1992_act',
                ['a.content', 'a.pre_1992_act', 'a.section'],
                $naturalQuery,
                $keywords,
                3
            );

            foreach ($rows as $row) {
                $cleanText = $this->cleanText($row->content ?? '');
                if ($cleanText === '') {
                    continue;
                }
                $title = trim((string) ($row->pre_1992_act ?: 'Pre-1992 Ghana Enactment'));
                $yearLabel = !empty($row->year) ? " ({$row->year})" : '';
                $reference = trim(implode(' · ', array_filter([
                    $row->section ?? '',
                    $row->pre_1992_group ?? '',
                ])));

                $results[] = [
                    'title' => $title . $yearLabel,
                    'reference' => $reference !== '' ? $reference : 'Existing Law Provision',
                    'source_type' => 'Pre-1992 Law',
                    'excerpt' => $this->makeExcerpt($cleanText, $keywords),
                    'url' => '/existing-laws/content/' . $row->id,
                    'score' => $this->scoreText($title . ' ' . $cleanText, $keywords) + 14,
                ];
            }
        } catch (\Throwable $e) {
            return [];
        }

        return $results;
    }

    protected function queryCaseLaws(string $naturalQuery, array $keywords): array
    {
        $results = [];

        try {
            if (!Schema::hasTable('gh_law_judgments')) {
                return [];
            }

            $rows = $this->runFulltextOrLikeQuery(
                GhLawJudgment::query(),
                'case_title, content, case_title_1, case_title_2, reference_number, court_name, coram, counsellors',
                ['case_title', 'content', 'reference_number', 'court_name'],
                $naturalQuery,
                $keywords,
                3
            );

            foreach ($rows as $row) {
                $cleanText = $this->cleanText($row->content ?? '');
                $caseTitle = trim((string) ($row->case_title ?: trim(($row->case_title_1 ?? '') . ' v. ' . ($row->case_title_2 ?? ''))));
                if ($caseTitle === '' && $cleanText === '') {
                    continue;
                }
                $group = $row->gh_law_judgment_group_name ?: 'Supreme-Court';
                $reference = trim(implode(' · ', array_filter([
                    $row->court_name ?? '',
                    $row->reference_number ?? '',
                ])));

                $results[] = [
                    'title' => $caseTitle !== '' ? $caseTitle : 'Ghana Judicial Decision',
                    'reference' => $reference !== '' ? $reference : 'Case Law Judgment',
                    'source_type' => 'Ghana Case Law',
                    'excerpt' => $this->makeExcerpt($cleanText ?: $caseTitle, $keywords),
                    'url' => '/judgement/Ghana/' . rawurlencode($group) . '/' . $row->id,
                    'score' => $this->scoreText($caseTitle . ' ' . $cleanText, $keywords) + 11,
                ];
            }
        } catch (\Throwable $e) {
            return [];
        }

        return $results;
    }

    protected function queryBlogAndNews(array $keywords): array
    {
        $results = [];
        $likeKeywords = array_slice($keywords, 0, 4);

        try {
            if (Schema::hasTable('blog_posts')) {
                $blogQuery = BlogPost::live();
                if (!empty($likeKeywords)) {
                    $blogQuery->where(function ($q) use ($likeKeywords) {
                        foreach ($likeKeywords as $kw) {
                            $q->orWhere('title', 'LIKE', "%{$kw}%")
                              ->orWhere('excerpt', 'LIKE', "%{$kw}%")
                              ->orWhere('content', 'LIKE', "%{$kw}%");
                        }
                    });
                }
                $posts = $blogQuery->orderByDesc('published_at')->limit(2)->get();

                foreach ($posts as $post) {
                    $body = $this->cleanText(($post->excerpt ?? '') . ' ' . ($post->content ?? ''));
                    $results[] = [
                        'title' => $post->title,
                        'reference' => $post->published_at ? 'Published ' . $post->published_at->format('M d, Y') : 'Legal Update',
                        'source_type' => 'Legal Update / Blog',
                        'excerpt' => $this->makeExcerpt($body, $keywords),
                        'url' => '/blog/' . $post->slug,
                        'score' => $this->scoreText($post->title . ' ' . $body, $keywords) + 9,
                    ];
                }
            }
        } catch (\Throwable $e) {
            // Skip silently if unavailable
        }

        try {
            if (Schema::hasTable('news_contents')) {
                $newsQuery = NewsContent::query();
                if (!empty($likeKeywords)) {
                    $newsQuery->where(function ($q) use ($likeKeywords) {
                        foreach ($likeKeywords as $kw) {
                            $q->orWhere('title', 'LIKE', "%{$kw}%")
                              ->orWhere('extract', 'LIKE', "%{$kw}%")
                              ->orWhere('content', 'LIKE', "%{$kw}%");
                        }
                    });
                }
                $newsRows = $newsQuery->orderByDesc('id')->limit(2)->get();

                foreach ($newsRows as $news) {
                    $body = $this->cleanText(($news->extract ?? '') . ' ' . ($news->content ?? ''));
                    $cat = $news->news_category ?: 'General';
                    $results[] = [
                        'title' => $news->title,
                        'reference' => $cat,
                        'source_type' => 'Ghana Legal News',
                        'excerpt' => $this->makeExcerpt($body, $keywords),
                        'url' => '/News/' . rawurlencode($cat) . '/' . rawurlencode($news->title) . '/' . $news->id,
                        'score' => $this->scoreText($news->title . ' ' . $body, $keywords) + 8,
                    ];
                }
            }
        } catch (\Throwable $e) {
            // Skip silently if unavailable
        }

        return $results;
    }

    protected function queryLatestActsAndNews(array $keywords): array
    {
        $results = [];

        try {
            if (Schema::hasTable('post1992_acts')) {
                $actsQuery = Post1992Act::query();
                if (!empty($keywords)) {
                    $filtered = (clone $actsQuery)->where(function ($q) use ($keywords) {
                        foreach (array_slice($keywords, 0, 5) as $kw) {
                            $q->orWhere('title', 'LIKE', "%{$kw}%")
                              ->orWhere('preamble', 'LIKE', "%{$kw}%")
                              ->orWhere('year', 'LIKE', "%{$kw}%");
                        }
                    })->orderByDesc('year')->orderByDesc('id')->limit(3)->get();

                    $acts = $filtered->isNotEmpty()
                        ? $filtered
                        : Post1992Act::orderByDesc('year')->orderByDesc('id')->limit(3)->get();
                } else {
                    $acts = Post1992Act::orderByDesc('year')->orderByDesc('id')->limit(3)->get();
                }

                foreach ($acts as $act) {
                    $group = !empty($act->post_group) ? $act->post_group : 'Acts of Parliament';
                    $preamble = $this->cleanText($act->preamble ?? '');
                    $results[] = [
                        'title' => $act->title,
                        'reference' => trim(implode(' · ', array_filter([$group, $act->year ?? '']))),
                        'source_type' => 'New Ghana Law / Act',
                        'excerpt' => $preamble !== '' ? $this->makeExcerpt($preamble, $keywords) : 'Full statutory table of contents and sections available on Legals Forum.',
                        'url' => '/new-laws/table-of-content/' . rawurlencode($group) . '/' . rawurlencode($act->title) . '/' . $act->id,
                        'score' => 14,
                    ];
                }
            }
        } catch (\Throwable $e) {
            // Ignore table errors gracefully
        }

        try {
            if (Schema::hasTable('blog_posts')) {
                $latestBlogs = BlogPost::live()->orderByDesc('published_at')->limit(2)->get();
                foreach ($latestBlogs as $post) {
                    $body = $this->cleanText(($post->excerpt ?? '') . ' ' . ($post->content ?? ''));
                    $results[] = [
                        'title' => $post->title,
                        'reference' => $post->published_at ? 'Published ' . $post->published_at->format('M d, Y') : 'Legal Update',
                        'source_type' => 'Recent Legal Update',
                        'excerpt' => $this->makeExcerpt($body, $keywords),
                        'url' => '/blog/' . $post->slug,
                        'score' => 10,
                    ];
                }
            }
        } catch (\Throwable $e) {
            // Ignore
        }

        return $results;
    }

    /**
     * Execute MySQL FULLTEXT search with transparent LIKE fallback for SQLite/non-FULLTEXT tables.
     */
    protected function runFulltextOrLikeQuery($queryBuilder, string $matchCols, array $likeCols, string $naturalQuery, array $keywords, int $limit)
    {
        $driver = DB::connection()->getDriverName();

        if ($driver === 'mysql' && mb_strlen($naturalQuery) >= 3) {
            try {
                $ft = (clone $queryBuilder)
                    ->whereRaw("MATCH({$matchCols}) AGAINST(? IN NATURAL LANGUAGE MODE)", [$naturalQuery])
                    ->orderByRaw("MATCH({$matchCols}) AGAINST(? IN NATURAL LANGUAGE MODE) DESC", [$naturalQuery])
                    ->limit($limit)
                    ->get();

                if ($ft->isNotEmpty()) {
                    return $ft;
                }
            } catch (\Throwable $e) {
                // Fall back to LIKE below if FULLTEXT index is absent on this table/environment
            }
        }

        $likeTerms = array_slice($keywords, 0, 5);
        if (empty($likeTerms)) {
            return collect();
        }

        return (clone $queryBuilder)->where(function ($q) use ($likeCols, $likeTerms) {
            foreach ($likeTerms as $term) {
                foreach ($likeCols as $col) {
                    $q->orWhere($col, 'LIKE', "%{$term}%");
                }
            }
        })->limit($limit)->get();
    }

    /**
     * Everyday Ghanaian legal playbooks parameterized uniformly.
     */
    protected function matchTopicPlaybook(string $question): ?array
    {
        $q = Str::lower($question);

        $playbooks = [
            [
                'slug' => 'police_stop',
                'triggers' => ['police', 'stopped', 'stop me', 'checkpoint', 'arrest', 'warrant', 'caution', 'detained', 'police station', 'cop', 'officer'],
                'search_terms' => ['arrest', 'personal liberty', 'article 14', 'police', 'language he understands', 'forty-eight hours'],
                'headline' => 'Your First Steps & Rights When Stopped or Arrested by Police in Ghana',
                'summary' => "Stay calm, polite, and cooperative — **what you say and ask first matters** under the 1992 Constitution and the Criminal and Other Offences (Procedure) Act, 1960 (Act 30):",
                'steps' => [
                    "**Greet calmly & verify identity politely**: You can say, *\"Good morning/afternoon, Officer. Please may I know why I am being stopped?\"* Note the officer's name/service number if visible.",
                    "**Ask the reason immediately**: Under **Article 14(2) of the 1992 Constitution**, any person arrested, restricted, or detained must be informed **immediately**, in a language they understand, of the **reasons** for the arrest or detention.",
                    "**Exercise your right to a lawyer & silence**: Before making any written or caution statement, politely state: *\"I would like to speak with my lawyer or family member before making a statement.\"* Article 14(2) guarantees your right to consult a lawyer of your choice.",
                    "**Do not resist physically or offer bribes**: Even if you believe a stop or arrest is unlawful, comply safely without obstruction and challenge it legally later (bribery is an offence under Act 29).",
                    "**48-hour constitutional limit**: Under **Article 14(3)**, if you are not released on police enquiry bail, you must be brought before a court within **48 hours** of arrest.",
                ],
                'statutory_refs' => [
                    '1992 Constitution of Ghana, Article 14(1)–(4) (Protection of Personal Liberty)',
                    'Criminal and Other Offences (Procedure) Act, 1960 (Act 30), Sections 3–15 (Arrest & Caution)',
                    'Police Service Act, 1970 (Act 350) (Police duties & disciplinary standards)',
                ],
                'follow_ups' => [
                    'When can the Ghana Police search my car or phone without a warrant?',
                    'How does police enquiry bail work under Ghanaian law?',
                    'What if the police hold someone beyond 48 hours?',
                ],
            ],
            [
                'slug' => 'bail_rights',
                'triggers' => ['bail', '48 hours', '48hrs', 'remand', 'surety', 'custody', 'station'],
                'search_terms' => ['bail', 'forty-eight hours', 'article 14', 'remand', 'offence'],
                'headline' => 'Bail & the 48-Hour Detention Rule in Ghana',
                'summary' => "Every person detained in Ghana has strict constitutional timelines and bail protections:",
                'steps' => [
                    "**Bail is free at the Police Station**: You should **not** pay cash to police officers as a fee for bail. A police enquiry bail bond usually requires a credible surety to sign a recognizance.",
                    "**48-Hour Rule (Article 14(3))**: Police cannot lawfully detain someone indefinitely. Within **48 hours** (including weekends/public holidays per *Martin Kpebu v. Attorney-General*), the person must either be granted bail or put before a court.",
                    "**All offences are bailable in law**: Following the Supreme Court decision in *Martin Kpebu v. Attorney-General (No. 2)*, courts can consider bail for any offence where the accused will appear for trial.",
                ],
                'statutory_refs' => [
                    '1992 Constitution of Ghana, Article 14(3) & (4)',
                    'Criminal and Other Offences (Procedure) Act, 1960 (Act 30), Section 96',
                    'Martin Kpebu v. Attorney-General (Supreme Court of Ghana — 48-hour rule & right to bail)',
                ],
                'follow_ups' => [
                    'Who qualifies to stand as a surety for bail in Ghana?',
                    'When a police stops me, what should I do or say first?',
                ],
            ],
            [
                'slug' => 'rent_tenant',
                'triggers' => ['landlord', 'tenant', 'rent', 'evict', 'eviction', 'quit notice', 'lock out', 'landlady', 'advance'],
                'search_terms' => ['rent', 'landlord', 'tenant', 'recovery of possession', 'act 220'],
                'headline' => 'Tenant & Landlord Rights in Ghana (Rent Act, 1963 — Act 220)',
                'summary' => "Your landlord **cannot legally throw you out by force**, remove your roof/door, disconnect utilities unlawfully, or lock you out without a court order:",
                'steps' => [
                    "**Rent Advance Cap**: Under Section 25(5) of the **Rent Act, 1963 (Act 220)**, demanding more than **6 months' rent advance** for residential premises is unlawful.",
                    "**Eviction requires a Court Order**: Even after tenancy expiry or rent arrears, a landlord must serve proper statutory notice and obtain an order for recovery of possession from a Rent Magistrate/Court.",
                    "**Report unlawful harassment to Rent Control**: Visit the nearest **Rent Control Department** office or District Court if a landlord locks your door or seizes your belongings.",
                ],
                'statutory_refs' => [
                    'Rent Act, 1963 (Act 220), Sections 17, 25 & 27 (Recovery of Possession & Rent Advance)',
                    '1992 Constitution of Ghana, Article 18 (Protection of Property)',
                ],
                'follow_ups' => [
                    'How many months notice must a landlord give a tenant in Ghana?',
                    'Where do I file a complaint against a landlord in Ghana?',
                ],
            ],
            [
                'slug' => 'labour_work',
                'triggers' => ['employer', 'employee', 'dismiss', 'fired', 'salary', 'wages', 'termination', 'redundancy', 'labour', 'leave', 'workplace'],
                'search_terms' => ['labour', 'employment', 'termination', 'unfair termination', 'wages', 'act 651'],
                'headline' => 'Employment & Workplace Rights Under the Labour Act, 2003 (Act 651)',
                'summary' => "Employment relationships in Ghana are governed primarily by the **Labour Act, 2003 (Act 651)**:",
                'steps' => [
                    "**Written contract within 2 months**: Employers must provide a written statement of particulars of employment within 2 months of hiring (Section 12, Act 651).",
                    "**Notice before termination**: Termination requires written notice (e.g., 1 month for 3+ years of service, or 2 weeks for under 3 years) or payment in lieu of notice (Section 17).",
                    "**Protection against unfair termination**: Dismissal without valid reason connected to capacity/conduct or without due process can be challenged at the **National Labour Commission (NLC)** (Sections 62–64).",
                ],
                'statutory_refs' => [
                    'Labour Act, 2003 (Act 651), Sections 12, 17, 62–65 & 79 (Contracts, Notice, Unfair Termination)',
                    'National Pensions Act, 2008 (Act 766) (SSNIT Tier 1 & Tier 2 contributions)',
                ],
                'follow_ups' => [
                    'What makes a dismissal unfair under Ghana’s Labour Act?',
                    'How do I file a complaint with the National Labour Commission?',
                ],
            ],
            [
                'slug' => 'land_property',
                'triggers' => ['land', 'indenture', 'stool', 'title', 'landguard', 'lands commission', 'encroach', 'plot', 'acre'],
                'search_terms' => ['land', 'stool land', 'registration', 'landguard', 'act 1036'],
                'headline' => 'Buying Land & Handling Land Disputes Under the Land Act, 2020 (Act 1036)',
                'summary' => "The **Land Act, 2020 (Act 1036)** consolidated Ghana's land laws and introduced strict protections for buyers and landowners:",
                'steps' => [
                    "**Conduct an official Lands Commission search first**: Never pay for land based solely on receipts or unverified site plans. Verify title, encumbrances, and stool/family consent.",
                    "**Landguards are strictly criminalised**: Under **Section 12 of Act 1036**, using landguards or force/intimidation to prevent lawful development or extort fees is a serious criminal offence punishable by imprisonment.",
                    "**Register spousal/family interests carefully**: Act 1036 protects spouses' joint interest in land acquired during marriage and requires written consent before disposal (Section 47).",
                ],
                'statutory_refs' => [
                    'Land Act, 2020 (Act 1036), Sections 12, 38–47 & 80–105',
                    '1992 Constitution of Ghana, Articles 18 & 267 (Property & Stool Lands)',
                ],
                'follow_ups' => [
                    'What does the Land Act, 2020 say about spouses and land?',
                    'How do I verify an indenture before paying for land in Ghana?',
                ],
            ],
            [
                'slug' => 'traffic_driving',
                'triggers' => ['traffic', 'driving', 'license', 'licence', 'dvla', 'accident', 'road', 'insurance', 'mttd'],
                'search_terms' => ['motor', 'driving', 'road traffic', 'licence', 'act 683'],
                'headline' => 'Road Traffic Stops & Driving Rules in Ghana (Act 683)',
                'summary' => "When stopped by MTTD police on a Ghanaian road under the **Road Traffic Act, 2004 (Act 683)** and **L.I. 2180**:",
                'steps' => [
                    "**Keep essential documents ready**: Valid DVLA Driver's Licence, valid Roadworthiness Certificate, and valid Motor Insurance sticker.",
                    "**Spot fines & court summons**: Police cannot demand undocumented cash bribes on the spot; genuine traffic offences go through court summons or official e-payment receipts where applicable.",
                    "**If an accident occurs**: Stop safely, render emergency aid, call emergency services/MTTD, and report the accident to the nearest police station within 24 hours.",
                ],
                'statutory_refs' => [
                    'Road Traffic Act, 2004 (Act 683)',
                    'Road Traffic Regulations, 2012 (L.I. 2180)',
                ],
                'follow_ups' => [
                    'When a police stops me, what should I do or say first?',
                    'What should I do after a road traffic accident in Ghana?',
                ],
            ],
            [
                'slug' => 'family_inheritance',
                'triggers' => ['marriage', 'divorce', 'child', 'maintenance', 'custody', 'domestic violence', 'abuse', 'will', 'intestate', 'inherit', 'spouse'],
                'search_terms' => ['marriage', 'child', 'maintenance', 'intestate', 'domestic violence', 'pndcl 111'],
                'headline' => 'Family, Child Maintenance, Domestic Violence & Inheritance Rights in Ghana',
                'summary' => "Ghana provides clear statutory protections for spouses, children, and victims of domestic abuse:",
                'steps' => [
                    "**Child Maintenance & Custody**: Under the **Children's Act, 1998 (Act 560)**, both parents have a legal duty to maintain their child regardless of marital status; disputes go to the Family Tribunal or DSW.",
                    "**Domestic Violence Protection**: Under the **Domestic Violence Act, 2007 (Act 732)**, physical, sexual, economic, or psychological abuse is an offence — report immediately to **DOVVSU** (Ghana Police) and apply for a Protection Order.",
                    "**Intestate Succession**: If someone dies without a valid Will, the **Intestate Succession Law, 1985 (PNDCL 111)** protects the surviving spouse and children's share of the estate.",
                ],
                'statutory_refs' => [
                    "Children's Act, 1998 (Act 560)",
                    'Domestic Violence Act, 2007 (Act 732)',
                    'Intestate Succession Law, 1985 (PNDCL 111)',
                    'Matrimonial Causes Act, 1971 (Act 367)',
                ],
                'follow_ups' => [
                    'How is property shared under PNDCL 111 when someone dies without a Will?',
                    'How do I get a Domestic Violence Protection Order in Ghana?',
                ],
            ],
            [
                'slug' => 'cyber_contracts',
                'triggers' => ['scam', 'momo', 'mobile money', 'cyber', 'online', 'blackmail', 'sextortion', 'defamation', 'contract', 'debt', 'loan', 'fraud'],
                'search_terms' => ['electronic', 'cybersecurity', 'fraud', 'contract', 'defamation', 'act 772', 'act 1038'],
                'headline' => 'Cybercrime, Mobile Money Fraud, Defamation & Contracts in Ghana',
                'summary' => "Online fraud, non-consensual sharing of intimate images, and breach of contract are enforceable under Ghanaian law:",
                'steps' => [
                    "**Preserve digital evidence immediately**: Screenshot messages, transaction IDs, phone numbers, URLs, and bank/MoMo alerts before blocking the account.",
                    "**Report cyber & MoMo fraud**: Contact your telco/bank fraud desk immediately to freeze the recipient wallet, report to the Police CID Cybercrime Unit, or submit an incident to the **Cyber Security Authority (CSA)** under the **Cybersecurity Act, 2020 (Act 1038)**.",
                    "**Written/WhatsApp agreements count**: Under the **Electronic Transactions Act, 2008 (Act 772)** and **Contracts Act, 1960 (Act 25)**, electronic agreements and messages can serve as valid evidence of a contract or debt.",
                ],
                'statutory_refs' => [
                    'Cybersecurity Act, 2020 (Act 1038) (Child protection, cyberbullying & non-consensual intimate images)',
                    'Electronic Transactions Act, 2008 (Act 772)',
                    'Criminal Offences Act, 1960 (Act 29) (Defrauding by false pretences)',
                    'Contracts Act, 1960 (Act 25)',
                ],
                'follow_ups' => [
                    'Are WhatsApp agreements binding under Ghanaian contract law?',
                    'What penalties exist under the Cybersecurity Act, 2020 (Act 1038)?',
                ],
            ],
            [
                'slug' => 'recent_laws',
                'triggers' => ['new law', 'new laws', 'recent law', 'recent laws', 'recent act', 'recent acts', 'new act', 'new acts', 'latest law', 'latest act', 'passed in ghana', 'newly passed', 'affirmative action', '2023', '2024', '2025', '2026'],
                'search_terms' => ['land act', 'cybersecurity', 'companies act', 'amendment', 'affirmative action'],
                'headline' => 'Notable Recent Acts & Legal Developments in Ghana',
                'summary' => "Ghana's Parliament has enacted major modernizing statutes in recent years. Key milestone Acts and updates include:",
                'steps' => [
                    "**Affirmative Action (Gender Equity) Act, 2024 (Act 1121)**: Promotes progressive representation of women in public governance, boards, and decision-making institutions.",
                    "**Criminal Offences (Amendment) Act, 2023 (Act 1101)** & **Armed Forces (Amendment) Act, 2023**: Abolished the death penalty for ordinary civilian offences in favour of life imprisonment.",
                    "**Exemptions Act, 2022 (Act 1083)**: Overhauled tax exemptions regime with strict Parliamentary approval and transparency controls.",
                    "**Land Act, 2020 (Act 1036)** & **Cybersecurity Act, 2020 (Act 1038)**: Unified Ghana's land registration/anti-landguard law and established the Cyber Security Authority.",
                    "**Companies Act, 2019 (Act 992)** & **Narcotics Control Commission Act, 2020 (Act 1019)**: Modernized corporate governance, beneficial ownership disclosures, and drug policy enforcement.",
                ],
                'statutory_refs' => [
                    'Affirmative Action (Gender Equity) Act, 2024 (Act 1121)',
                    'Criminal Offences (Amendment) Act, 2023 (Act 1101)',
                    'Exemptions Act, 2022 (Act 1083)',
                    'Land Act, 2020 (Act 1036) & Cybersecurity Act, 2020 (Act 1038)',
                    'Companies Act, 2019 (Act 992)',
                ],
                'follow_ups' => [
                    'What changed under the Land Act, 2020 (Act 1036)?',
                    'What does the Criminal Offences (Amendment) Act, 2023 change?',
                    'Show me the latest Post-1992 Acts available on Legals Forum',
                ],
            ],
        ];

        $best = null;
        $bestHits = 0;

        foreach ($playbooks as $playbook) {
            $hits = 0;
            foreach ($playbook['triggers'] as $trigger) {
                if (Str::contains($q, $trigger)) {
                    $hits += substr_count($q, $trigger) * (str_contains($trigger, ' ') ? 2 : 1);
                }
            }
            if ($hits > $bestHits) {
                $bestHits = $hits;
                $best = $playbook;
            }
        }

        return $bestHits > 0 ? $best : null;
    }

    protected function composeGroundedReply(string $question, ?array $playbook, array $citations, bool $isRecentUpdatesQuery): string
    {
        $parts = [];

        if ($playbook !== null) {
            $parts[] = "**{$playbook['headline']}**";
            $parts[] = $playbook['summary'];
            $parts[] = implode("\n", array_map(fn ($s) => "- {$s}", $playbook['steps']));

            if (!empty($playbook['statutory_refs'])) {
                $parts[] = "**Key Ghanaian Legal Authorities Cited:**\n" . implode("\n", array_map(fn ($r) => "- {$r}", $playbook['statutory_refs']));
            }
        } else {
            if (!empty($citations)) {
                $parts[] = "Here is what I found in **Legals Forum's legal database** related to *\"{$question}\"*:";
                $summaryLines = [];
                foreach (array_slice($citations, 0, 3) as $cite) {
                    $ref = $cite['reference'] ? " ({$cite['reference']})" : '';
                    $summaryLines[] = "- **{$cite['title']}**{$ref} [{$cite['source_type']}]: {$cite['excerpt']}";
                }
                $parts[] = implode("\n", $summaryLines);
            } else {
                $parts[] = "I searched our Constitution, Pre- & Post-1992 Laws, Ghana Case Laws, and recent legal updates, and couldn't find an exact section match for *\"{$question}\"* yet.";
                $parts[] = "Try rephrasing with key legal terms (for example: *arrest*, *rent advance*, *landguard*, *bail*, *termination*, or *Cybersecurity Act*) so I can pull the exact provisions and cases for you.";
            }
        }

        if (!empty($citations)) {
            $parts[] = "**Platform Documents You Can Open Below:**\nI found **" . count($citations) . "** relevant document(s) in Legals Forum's Constitution, Acts, Case Laws, or News/Blog sections. Click any card below to read the full official text.";
        } elseif ($isRecentUpdatesQuery) {
            $parts[] = "You can also browse all newly indexed **Post-1992 Acts of Parliament** directly on the [New Laws](/new-laws) section.";
        }

        $parts[] = "*Note: Adwoa provides general Ghanaian legal information with statutory & case citations, not formal legal representation. For urgent or court matters, consult a licensed Ghanaian lawyer.*";

        return implode("\n\n", $parts);
    }

    protected function tryExternalLlmSynthesis(string $question, array $citations, ?array $playbook, array $history, ?string &$usedEngine): ?string
    {
        $provider = strtolower((string) config('services.adwoa.provider', 'auto'));
        if ($provider === 'local') {
            return null;
        }

        $geminiKey = trim((string) config('services.adwoa.gemini_api_key', ''));
        $openaiKey = trim((string) config('services.adwoa.openai_api_key', ''));

        if ($geminiKey === '' && $openaiKey === '') {
            return null;
        }

        $contextBlocks = [];
        if ($playbook !== null) {
            $contextBlocks[] = "GHANA PRACTICAL LEGAL GUIDANCE (" . $playbook['headline'] . "):\n- " . implode("\n- ", $playbook['steps'])
                . "\nStatutory Authorities: " . implode('; ', $playbook['statutory_refs']);
        }
        if (!empty($citations)) {
            $docLines = [];
            foreach ($citations as $i => $cite) {
                $num = $i + 1;
                $docLines[] = "[{$num}] {$cite['source_type']} | {$cite['title']} ({$cite['reference']}) | {$cite['excerpt']}";
            }
            $contextBlocks[] = "LEGALS FORUM DATABASE EXCERPTS:\n" . implode("\n", $docLines);
        }

        $systemPrompt = "You are Adwoa, the friendly, practical Ghanaian legal research assistant for Legals Forum (legalsforum.com). "
            . "Answer clearly for everyday citizens as well as students and lawyers. "
            . "Cite exact Ghanaian Constitutional articles, Acts of Parliament, Regulations, Pre-1992 laws, and Ghana case laws grounded in the provided context and recent Ghana laws. "
            . "Use concise bullet points for first steps when someone faces a real-life situation (e.g. a police stop). "
            . "Do not fabricate section numbers you are unsure of, and end with a brief 1-line note that this is general legal information rather than formal legal representation.";

        $userPayload = "Question: {$question}\n\n" . implode("\n\n", $contextBlocks);

        if (($provider === 'gemini' || ($provider === 'auto' && $geminiKey !== '')) && $geminiKey !== '') {
            try {
                $model = config('services.adwoa.gemini_model', 'gemini-2.0-flash');
                $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key=" . urlencode($geminiKey);

                $resp = Http::timeout(12)->post($endpoint, [
                    'systemInstruction' => ['parts' => [['text' => $systemPrompt]]],
                    'contents' => [['role' => 'user', 'parts' => [['text' => $userPayload]]]],
                    'generationConfig' => ['temperature' => 0.3, 'maxOutputTokens' => 700],
                ]);

                if ($resp->successful()) {
                    $text = data_get($resp->json(), 'candidates.0.content.parts.0.text');
                    if (is_string($text) && trim($text) !== '') {
                        $usedEngine = 'gemini';
                        return trim($text);
                    }
                }
            } catch (\Throwable $e) {
                // Fall through cleanly
            }
        }

        if (($provider === 'openai' || $provider === 'auto') && $openaiKey !== '') {
            try {
                $messages = [['role' => 'system', 'content' => $systemPrompt]];
                foreach (array_slice($history, -4) as $turn) {
                    $role = ($turn['role'] ?? '') === 'user' ? 'user' : 'assistant';
                    $content = trim((string) ($turn['content'] ?? ''));
                    if ($content !== '') {
                        $messages[] = ['role' => $role, 'content' => Str::limit($content, 400)];
                    }
                }
                $messages[] = ['role' => 'user', 'content' => $userPayload];

                $resp = Http::withToken($openaiKey)->timeout(12)->post('https://api.openai.com/v1/chat/completions', [
                    'model' => config('services.adwoa.openai_model', 'gpt-4o-mini'),
                    'messages' => $messages,
                    'temperature' => 0.3,
                    'max_tokens' => 700,
                ]);

                if ($resp->successful()) {
                    $text = data_get($resp->json(), 'choices.0.message.content');
                    if (is_string($text) && trim($text) !== '') {
                        $usedEngine = 'openai';
                        return trim($text);
                    }
                }
            } catch (\Throwable $e) {
                // Fall through cleanly
            }
        }

        return null;
    }

    protected function resolveFollowUps(?array $playbook, bool $isRecentUpdatesQuery): array
    {
        if ($playbook !== null && !empty($playbook['follow_ups'])) {
            return $playbook['follow_ups'];
        }

        if ($isRecentUpdatesQuery) {
            return [
                'What changed under the Land Act, 2020 (Act 1036)?',
                'What penalties exist under the Cybersecurity Act, 2020 (Act 1038)?',
                'When a police stops me, what should I do or say first?',
            ];
        }

        return [
            'When a police stops me, what should I do or say first?',
            'Can a landlord evict a tenant without a court order in Ghana?',
            'What are some recent new laws and Acts passed in Ghana?',
        ];
    }

    protected function isGreeting(string $question): bool
    {
        $lower = Str::lower(trim($question, " \t\n\r\0\x0B?!."));
        if (mb_strlen($lower) > 35) {
            return false;
        }

        $greetings = ['hi', 'hello', 'hey', 'akwaaba', 'good morning', 'good afternoon', 'good evening', 'who are you', 'help', 'adwoa'];
        return in_array($lower, $greetings, true);
    }

    protected function looksLikeRecentLawsQuery(string $question): bool
    {
        $q = Str::lower($question);
        foreach (['new law', 'new act', 'recent law', 'recent act', 'latest law', 'passed in ghana', 'newly enacted', '2024', '2025', '2026'] as $needle) {
            if (Str::contains($q, $needle)) {
                return true;
            }
        }
        return false;
    }

    protected function extractKeywords(string $query, array $extraTerms = []): array
    {
        $stopwords = [
            'a', 'about', 'after', 'all', 'am', 'an', 'and', 'any', 'are', 'as', 'at', 'be',
            'been', 'before', 'but', 'by', 'can', 'could', 'did', 'do', 'does', 'first', 'for',
            'from', 'get', 'ghana', 'ghanaian', 'has', 'have', 'he', 'her', 'here', 'his', 'how',
            'i', 'if', 'in', 'into', 'is', 'it', 'its', 'just', 'know', 'law', 'laws', 'may',
            'me', 'must', 'my', 'new', 'not', 'of', 'on', 'or', 'our', 'say', 'she', 'should',
            'some', 'tell', 'that', 'the', 'their', 'them', 'then', 'there', 'they', 'this',
            'to', 'under', 'us', 'was', 'we', 'what', 'when', 'where', 'which', 'who', 'will',
            'with', 'would', 'you', 'your',
        ];

        $combined = trim($query . ' ' . implode(' ', $extraTerms));
        $tokens = preg_split('/[^\p{L}\p{N}]+/u', Str::lower($combined), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        $out = [];
        foreach ($tokens as $token) {
            if (mb_strlen($token) < 3 || in_array($token, $stopwords, true)) {
                continue;
            }
            if (!in_array($token, $out, true)) {
                $out[] = $token;
            }
        }

        return $out;
    }

    protected function cleanText(?string $html): string
    {
        if ($html === null || $html === '') {
            return '';
        }
        $plain = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return trim(preg_replace('/\s+/u', ' ', $plain));
    }

    protected function makeExcerpt(string $text, array $keywords, int $maxLength = 190): string
    {
        if (mb_strlen($text) <= $maxLength) {
            return $text;
        }

        $lower = Str::lower($text);
        $bestPos = 0;

        foreach ($keywords as $kw) {
            $pos = mb_strpos($lower, Str::lower($kw));
            if ($pos !== false) {
                $bestPos = max(0, $pos - 45);
                break;
            }
        }

        $slice = mb_substr($text, $bestPos, $maxLength);
        if ($bestPos > 0) {
            $slice = '...' . ltrim($slice);
        }
        if ($bestPos + $maxLength < mb_strlen($text)) {
            $slice = rtrim($slice) . '...';
        }

        return $slice;
    }

    protected function scoreText(string $haystack, array $keywords): int
    {
        $lower = Str::lower($haystack);
        $score = 0;

        foreach ($keywords as $kw) {
            $hits = substr_count($lower, Str::lower($kw));
            if ($hits > 0) {
                $score += min($hits, 5) * 4;
            }
        }

        return $score;
    }

    protected static function ipQuotaCacheKey(string $dateKey, string $ip): string
    {
        return 'adwoa_guest_quota:' . $dateKey . ':ip:' . sha1($ip);
    }

    protected static function guestIdQuotaCacheKey(string $dateKey, string $guestId): string
    {
        return 'adwoa_guest_quota:' . $dateKey . ':gid:' . sha1($guestId);
    }
}
