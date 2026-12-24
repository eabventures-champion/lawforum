<?php

namespace App\Services;

use App\AdwoaPlaybook;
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
    public function answer(string $message, array $history = [], ?array $context = null): array
    {
        $cleanQuestion = trim(preg_replace('/\s+/', ' ', $message));
        $normalizedContext = $this->normalizeContext($context);

        if ($normalizedContext === null && $this->isGreeting($cleanQuestion)) {
            return [
                'reply' => "Akwaaba! I'm **Adwoa**, your Legals Forum Legal Assistant.\n\n"
                    . "Ask me everyday legal questions in Ghana or search across our **1992 Constitution**, **Pre- & Post-1992 Acts**, **Ghana Case Laws**, and **recent Acts of Parliament & legal updates**.\n\n"
                    . "For example, try asking:\n"
                    . "- *When a police officer stops me, what should I do or say first?*\n"
                    . "- *Can my landlord lock me out or increase rent without notice?*\n"
                    . "- *How do I register a company at ORC in Ghana?*",
                'citations' => [],
                'follow_ups' => [
                    'When a police stops me, what should I do or say first?',
                    'How do I register a company at ORC in Ghana?',
                    'What are some recent new laws and Acts passed in Ghana?',
                ],
                'topic' => 'greeting',
                'engine' => 'platform_corpus',
                'lawyer_handoff' => null,
            ];
        }

        $lookupText = $normalizedContext !== null
            ? trim(implode(' ', array_filter([$cleanQuestion, $normalizedContext['title'], $normalizedContext['section']])))
            : $cleanQuestion;

        $topicMatch = $this->matchTopicPlaybook($lookupText);
        $isRecentUpdatesQuery = ($topicMatch && $topicMatch['slug'] === 'recent_laws')
            || $this->looksLikeRecentLawsQuery($cleanQuestion);

        $extraTerms = $topicMatch ? $topicMatch['search_terms'] : [];
        $citations = $this->searchPlatformDocuments($lookupText, $extraTerms, $isRecentUpdatesQuery);

        $lawyerHandoff = $this->resolveLawyerHandoff($lookupText, $topicMatch);
        $resolvedTopic = $topicMatch['slug'] ?? ($normalizedContext !== null ? 'section_explain' : 'general');

        // Try optional grounded LLM synthesis first when configured
        $llmEngine = null;
        $llmReply = $this->tryExternalLlmSynthesis($cleanQuestion, $citations, $topicMatch, $history, $llmEngine, $normalizedContext);

        if ($llmReply !== null && $llmEngine !== null) {
            return [
                'reply' => $llmReply,
                'citations' => $citations,
                'follow_ups' => $this->resolveFollowUps($topicMatch, $isRecentUpdatesQuery, $normalizedContext),
                'topic' => $resolvedTopic,
                'engine' => $llmEngine,
                'lawyer_handoff' => $lawyerHandoff,
            ];
        }

        $composedReply = $normalizedContext !== null
            ? $this->composeContextualExplanation($cleanQuestion, $normalizedContext, $topicMatch, $citations)
            : $this->composeGroundedReply($cleanQuestion, $topicMatch, $citations, $isRecentUpdatesQuery);

        return [
            'reply' => $composedReply,
            'citations' => $citations,
            'follow_ups' => $this->resolveFollowUps($topicMatch, $isRecentUpdatesQuery, $normalizedContext),
            'topic' => $resolvedTopic,
            'engine' => 'platform_corpus',
            'lawyer_handoff' => $lawyerHandoff,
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

        // Deduplicate by URL, filter irrelevant noise, rank by relevance, and return top 3 links
        $deduped = [];
        foreach ($candidates as $item) {
            if (empty($item['url']) || empty($item['title'])) {
                continue;
            }
            if (!$includeRecentUpdates && !empty($keywords) && ($item['hits'] ?? 0) === 0) {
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

        $top = array_slice($ranked, 0, 3);

        return array_map(function ($item) {
            unset($item['score'], $item['hits']);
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
                    $results[] = $this->buildCitation(
                        trim((string) ($row->gh_title ?: '1992 Constitution of Ghana')),
                        $reference !== '' ? $reference : 'Constitutional Provision',
                        $cfg['type'],
                        $this->makeExcerpt($cleanText, $keywords),
                        $cfg['url_prefix'] . $row->id,
                        $cleanText,
                        $keywords,
                        $cfg['boost']
                    );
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

                    $results[] = $this->buildCitation(
                        $title,
                        $reference !== '' ? $reference : 'Statutory Provision',
                        $cfg['type'],
                        $this->makeExcerpt($cleanText, $keywords),
                        $cfg['url_prefix'] . $row->id,
                        $cleanText,
                        $keywords,
                        $cfg['boost']
                    );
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

                $results[] = $this->buildCitation(
                    $title . $yearLabel,
                    $reference !== '' ? $reference : 'Existing Law Provision',
                    'Pre-1992 Law',
                    $this->makeExcerpt($cleanText, $keywords),
                    '/existing-laws/content/' . $row->id,
                    $cleanText,
                    $keywords,
                    14
                );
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

                $results[] = $this->buildCitation(
                    $caseTitle !== '' ? $caseTitle : 'Ghana Judicial Decision',
                    $reference !== '' ? $reference : 'Case Law Judgment',
                    'Ghana Case Law',
                    $this->makeExcerpt($cleanText ?: $caseTitle, $keywords),
                    '/judgement/Ghana/' . rawurlencode($group) . '/' . $row->id,
                    $cleanText,
                    $keywords,
                    11
                );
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
                    $results[] = $this->buildCitation(
                        $post->title,
                        $post->published_at ? 'Published ' . $post->published_at->format('M d, Y') : 'Legal Update',
                        'Legal Update / Blog',
                        $this->makeExcerpt($body, $keywords),
                        '/blog/' . $post->slug,
                        $body,
                        $keywords,
                        9
                    );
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
                    $results[] = $this->buildCitation(
                        $news->title,
                        $cat,
                        'Ghana Legal News',
                        $this->makeExcerpt($body, $keywords),
                        '/News/' . rawurlencode($cat) . '/' . rawurlencode($news->title) . '/' . $news->id,
                        $body,
                        $keywords,
                        8
                    );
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
                    $results[] = $this->buildCitation(
                        $act->title,
                        trim(implode(' · ', array_filter([$group, $act->year ?? '']))),
                        'New Ghana Law / Act',
                        $preamble !== '' ? $this->makeExcerpt($preamble, $keywords) : 'Read full Act on Legals Forum.',
                        '/new-laws/table-of-content/' . rawurlencode($group) . '/' . rawurlencode($act->title) . '/' . $act->id,
                        $preamble,
                        $keywords,
                        14
                    );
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
                    $results[] = $this->buildCitation(
                        $post->title,
                        $post->published_at ? 'Published ' . $post->published_at->format('M d, Y') : 'Legal Update',
                        'Recent Legal Update',
                        $this->makeExcerpt($body, $keywords),
                        '/blog/' . $post->slug,
                        $body,
                        $keywords,
                        10
                    );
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
                'slug' => 'police_search',
                'triggers' => ['search my car', 'search my phone', 'without a warrant', 'search my bag', 'search my house', 'search my home', 'check my phone', 'warrant', 'privacy'],
                'search_terms' => ['article 18', 'privacy', 'search', 'warrant', 'property'],
                'headline' => 'Police Searches of Your Car, Bag, Home, or Phone',
                'summary' => "Stay calm and know where the police need a warrant and where they don't:",
                'is_urgent' => true,
                'steps' => [
                    "**Your home & personal phone**: Under **Article 18(2) of the 1992 Constitution**, your home and private phone communications are protected. Police normally need a **court warrant** to search them, unless an offence is actively taking place or you clearly agree.",
                    "**Your car or bag at a checkpoint**: Police may check your vehicle or boot if they have a **genuine, reasonable suspicion** that stolen goods, weapons, or illegal items are inside (under **Act 30**).",
                    "**Ask politely & watch the search**: Say: *\"Officer, may I ask the reason for this search?\"* Stay calm, watch closely so nothing is placed in your items, and ask for a written list if anything is seized.",
                ],
                'follow_ups' => [
                    'When a police stops me, what should I do or say first?',
                    'How does police enquiry bail work under Ghanaian law?',
                ],
            ],
            [
                'slug' => 'police_stop',
                'triggers' => ['police', 'stopped', 'stop me', 'checkpoint', 'arrest', 'caution', 'detained', 'police station', 'cop', 'officer'],
                'search_terms' => ['arrest', 'personal liberty', 'article 14', 'language he understands', 'forty-eight hours'],
                'headline' => 'What to Do First When Stopped by Police in Ghana',
                'summary' => "Stay calm and polite — here is what to say first and what the law protects:",
                'is_urgent' => true,
                'steps' => [
                    "**Greet & ask why respectfully**: Say, *\"Good morning/afternoon, Officer. Please why am I being stopped?\"* Note the officer's name or service number.",
                    "**You have the right to know the reason**: Under **Article 14(2) of the 1992 Constitution**, police must tell you right away why you are being stopped or arrested, in a language you understand.",
                    "**Ask for a lawyer before writing a statement**: If you are taken to the station, politely say, *\"I would like to speak with a lawyer or family member before giving a statement.\"*",
                    "**Never fight or pay a bribe**: Stay safe without resisting physically. Police must grant bail or take you to court within **48 hours** (**Article 14(3)**).",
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
                'search_terms' => ['bail', 'forty-eight hours', 'article 14', 'remand'],
                'headline' => 'Bail & the 48-Hour Rule in Ghana',
                'summary' => "The police cannot hold someone at the station indefinitely:",
                'is_urgent' => true,
                'steps' => [
                    "**Bail is free**: You should never pay cash to officers as a \"bail fee\". Usually a trusted person (a surety) simply signs a paper promising you will return.",
                    "**48-hour limit (Article 14(3))**: Within **48 hours** of arrest (including weekends and holidays), the police must either grant bail or bring the person before a judge.",
                    "**All offences can be bailed**: Under **Article 14(4)** and the Supreme Court ruling in *Martin Kpebu v. Attorney-General*, courts can grant bail for any offence where the person will show up for trial.",
                ],
                'follow_ups' => [
                    'Who can stand as a surety for bail in Ghana?',
                    'When a police stops me, what should I do or say first?',
                ],
            ],
            [
                'slug' => 'tenancy_dispute',
                'triggers' => ['rent control', 'tenancy dispute', 'rent increase', 'security deposit', 'rent refund', 'notice to quit', 'landlord dispute', 'repair', 'disconnect water', 'cut electricity', 'light off'],
                'search_terms' => ['rent control', 'rent act', 'act 220', 'recovery of possession', 'landlord'],
                'headline' => 'Handling Tenancy & Rent Control Disputes in Ghana',
                'summary' => "Both landlords and tenants must follow the **Rent Act, 1963 (Act 220)** — no self-help lockouts or utility cut-offs:",
                'is_urgent' => true,
                'steps' => [
                    "**File a complaint at Rent Control**: Take your tenancy agreement, rent receipts, and any chat screenshots to the nearest **Rent Control Department** office.",
                    "**Utility cut-offs & lockouts are unlawful**: A landlord cannot disconnect your water/electricity, remove your roof/door, or lock you out to force you to pay or leave.",
                    "**Notice to quit rules**: Proper written notice is required (usually 3 months for certain breaches or 6 months when the landlord needs the premises for personal use) and only a **Rent Magistrate / court** can order eviction.",
                ],
                'follow_ups' => [
                    'Can my landlord lock me out or evict me without a court order?',
                    'What is the maximum rent advance allowed in Ghana?',
                ],
            ],
            [
                'slug' => 'rent_tenant',
                'triggers' => ['landlord', 'tenant', 'rent', 'evict', 'eviction', 'quit notice', 'lock out', 'landlady', 'advance'],
                'search_terms' => ['rent', 'landlord', 'tenant', 'recovery of possession', 'act 220'],
                'headline' => 'Rent & Landlord Rules in Ghana (Rent Act, Act 220)',
                'summary' => "A landlord cannot legally throw your things out, remove your door, or lock you out without a court order:",
                'is_urgent' => true,
                'steps' => [
                    "**6-month rent advance limit**: Under the **Rent Act, 1963 (Act 220)**, demanding more than **6 months' rent advance** for a residential home is unlawful.",
                    "**Only a court can order an eviction**: Even if your rent has ended or you owe rent, your landlord must give proper notice and get a **District Court / Rent Magistrate order** first.",
                    "**Report lockouts right away**: Visit your nearest **Rent Control Department** office if a landlord locks your door or threatens you.",
                ],
                'follow_ups' => [
                    'How much notice must a landlord give before asking a tenant to leave?',
                    'Where do I report a landlord in Ghana?',
                ],
            ],
            [
                'slug' => 'labour_work',
                'triggers' => ['employer', 'employee', 'dismiss', 'fired', 'salary', 'wages', 'termination', 'redundancy', 'labour', 'leave', 'workplace'],
                'search_terms' => ['labour', 'employment', 'termination', 'unfair termination', 'wages', 'act 651'],
                'headline' => 'Your Workplace Rights (Labour Act, Act 651)',
                'summary' => "Workers in Ghana are protected by the **Labour Act, 2003 (Act 651)**:",
                'is_urgent' => true,
                'steps' => [
                    "**Written terms of work**: Your employer should give you written job terms within **2 months** of starting work (Section 12, Act 651).",
                    "**Notice before dismissal**: Ending a job normally requires written notice (or pay instead of notice).",
                    "**Unfair dismissal**: If you are sacked without a good reason or fair hearing, you can report the matter to the **National Labour Commission (NLC)**.",
                ],
                'follow_ups' => [
                    'What counts as unfair dismissal under Ghana law?',
                    'How do I report an employer to the National Labour Commission?',
                ],
            ],
            [
                'slug' => 'land_property',
                'triggers' => ['land', 'indenture', 'stool', 'title', 'landguard', 'lands commission', 'encroach', 'plot', 'acre'],
                'search_terms' => ['land', 'stool land', 'registration', 'landguard', 'act 1036'],
                'headline' => 'Buying Land Safely in Ghana (Land Act, 2020 — Act 1036)',
                'summary' => "Protect yourself before paying for any plot of land:",
                'is_urgent' => true,
                'steps' => [
                    "**Search at the Lands Commission first**: Always check who truly owns the land at the **Lands Commission** before paying money.",
                    "**Landguards are a crime**: Under **Section 12 of the Land Act, 2020 (Act 1036)**, using landguards or threats to stop someone from building carries heavy prison penalties.",
                    "**Spouses' land rights**: Under **Section 47**, land bought during marriage normally belongs to both spouses and needs written consent before sale.",
                ],
                'follow_ups' => [
                    'What does the Land Act, 2020 say about spouses and land?',
                    'How do I check a land indenture before buying?',
                ],
            ],
            [
                'slug' => 'traffic_driving',
                'triggers' => ['traffic', 'driving', 'license', 'licence', 'dvla', 'accident', 'road', 'insurance', 'mttd'],
                'search_terms' => ['motor', 'driving', 'road traffic', 'licence', 'act 683'],
                'headline' => 'Road & Driving Checks in Ghana (Act 683)',
                'summary' => "Here is what keeps you safe during a road check under the **Road Traffic Act, 2004 (Act 683)**:",
                'is_urgent' => true,
                'steps' => [
                    "**Keep 3 documents handy**: Your valid **DVLA Driver's Licence**, **Roadworthy Certificate**, and **Motor Insurance**.",
                    "**Do not pay cash bribes on the roadside**: Real traffic offences go through an official ticket or court summons.",
                    "**If an accident happens**: Stop safely, check if anyone needs medical help, and report it at the nearest police station within **24 hours**.",
                ],
                'follow_ups' => [
                    'When a police stops me, what should I do or say first?',
                    'What should I do after a car accident in Ghana?',
                ],
            ],
            [
                'slug' => 'family_inheritance',
                'triggers' => ['marriage', 'divorce', 'child', 'maintenance', 'custody', 'domestic violence', 'abuse', 'will', 'intestate', 'inherit', 'spouse'],
                'search_terms' => ['marriage', 'child', 'maintenance', 'intestate', 'domestic violence', 'pndcl 111'],
                'headline' => 'Family, Child Care, Abuse & Inheritance in Ghana',
                'summary' => "Ghana's laws protect children, spouses, and anyone facing abuse at home:",
                'is_urgent' => true,
                'steps' => [
                    "**Child support**: Under the **Children's Act, 1998 (Act 560)**, both parents must care for and support their child whether they are married or not.",
                    "**Protection from abuse**: Under the **Domestic Violence Act, 2007 (Act 732)**, hitting, threatening, or denying support at home is an offence — report to **DOVVSU** at the Police Station.",
                    "**Property when there is no Will**: Under **PNDCL 111**, the surviving spouse and children receive the main share of the home and estate.",
                ],
                'follow_ups' => [
                    'How is property shared under PNDCL 111 when someone dies without a Will?',
                    'How do I report domestic abuse to DOVVSU?',
                ],
            ],
            [
                'slug' => 'company_business',
                'triggers' => ['company registration', 'register a company', 'register business', 'business name', 'orc', 'rgd', 'registrar general', 'incorporate', 'limited liability', 'sole proprietorship', 'annual return', 'companies act', 'act 992', 'shareholder', 'director'],
                'search_terms' => ['companies act', 'act 992', 'company', 'incorporation', 'director'],
                'headline' => 'Registering a Company or Business in Ghana (Act 992)',
                'summary' => "Business registration in Ghana is handled by the **Office of the Registrar of Companies (ORC)** under the **Companies Act, 2019 (Act 992)**:",
                'is_urgent' => false,
                'steps' => [
                    "**Pick your structure**: Choose a **Sole Proprietorship** (simpler, owned by one person) or a **Company Limited by Shares (Ltd)** (protects personal assets and allows shareholders).",
                    "**Prepare key details**: Have a unique business name, your **Ghana Card** (which doubles as your TIN), a registered office address, digital address (GhanaPost GPS), and directors'/shareholders' details.",
                    "**File online or at ORC & stay compliant**: Submit incorporation forms and pay the stamp duty/filing fee through the ORC portal. Remember to file **Annual Returns** every year (after 18 months initially) to avoid penalties or being struck off.",
                ],
                'follow_ups' => [
                    'How do I register for tax and get a Tax Clearance Certificate at GRA?',
                    'What is the difference between a Sole Proprietorship and Ltd company in Ghana?',
                ],
            ],
            [
                'slug' => 'tax_gra',
                'triggers' => ['tax', 'gra', 'ghana revenue', 'tin', 'paye', 'vat', 'withholding tax', 'tax clearance', 'tcc', 'income tax', 'corporate tax', 'tax return', 'act 896', 'filing deadline'],
                'search_terms' => ['income tax', 'act 896', 'value added tax', 'revenue administration', 'taxpayer'],
                'headline' => 'Taxes & GRA Compliance in Ghana (Act 896 & VAT)',
                'summary' => "Most individuals and businesses interact with the **Ghana Revenue Authority (GRA)** using their **Ghana Card** as their TIN:",
                'is_urgent' => false,
                'steps' => [
                    "**Use your Ghana Card / TIN**: You need a Taxpayer Identification Number (Ghana Card PIN for Ghanaians) to register a business, open corporate bank accounts, clear goods, or file returns.",
                    "**Key filings & deadlines**: Employers remit **PAYE** tax deducted from salaries by the **15th of the next month**. Annual income tax returns are generally due within **4 months** after the end of your accounting year.",
                    "**Tax Clearance Certificate (TCC)**: Keep filings and payments up to date on the GRA Taxpayers' Portal so you can request a TCC easily for tenders, contracts, or permits.",
                ],
                'follow_ups' => [
                    'How do I register a company at ORC in Ghana?',
                    'What are the penalties for late tax filing in Ghana?',
                ],
            ],
            [
                'slug' => 'immigration_passports',
                'triggers' => ['immigration', 'visa', 'work permit', 'residence permit', 'passport', 'overstay', 'ecowas', 'dual citizenship', 'foreigner', 'expat', 'gis', 'act 573', 'ghana card foreigner'],
                'search_terms' => ['immigration', 'act 573', 'residence permit', 'work permit', 'citizenship'],
                'headline' => 'Visas, Work Permits & Residency in Ghana (Act 573)',
                'summary' => "Entry, stay, and work for non-citizens in Ghana are managed by the **Ghana Immigration Service (GIS)** under the **Immigration Act, 2000 (Act 573)**:",
                'is_urgent' => false,
                'steps' => [
                    "**Entry & ECOWAS stays**: ECOWAS citizens can enter visa-free for up to **90 days**. Other visitors generally need an entry visa or visa-on-arrival approval before travelling.",
                    "**Working legally in Ghana**: Foreign nationals cannot work on a tourist visa — the sponsoring employer must apply for a **Work Permit** (or GIPC quota) and **Residence Permit**.",
                    "**Avoid overstays & keep documents current**: Renew permits before expiry to avoid daily overstay penalties or removal orders. Ghanaians who hold another nationality can apply for **Dual Citizenship** through the Ministry of the Interior.",
                ],
                'follow_ups' => [
                    'How does a company apply for a work permit in Ghana?',
                    'How do I register a company at ORC in Ghana?',
                ],
            ],
            [
                'slug' => 'consumer_debt',
                'triggers' => ['refund', 'defective', 'faulty product', 'consumer', 'bounced cheque', 'dishonoured cheque', 'owes me money', 'recover debt', 'unpaid debt', 'small claims', 'breach of contract', 'warranty'],
                'search_terms' => ['sale of goods', 'contracts act', 'debt', 'cheque', 'act 137'],
                'headline' => 'Defective Goods, Refunds & Debt Recovery in Ghana',
                'summary' => "You have legal options when someone sells you faulty goods, issues a bounced cheque, or refuses to repay a debt:",
                'is_urgent' => true,
                'steps' => [
                    "**Gather clear proof**: Keep receipts, invoices, delivery notes, bounced cheque slips, bank/MoMo transfer records, and WhatsApp chats showing the agreement.",
                    "**Faulty goods & refunds**: Under the **Sale of Goods Act, 1962 (Act 137)**, goods sold must match their description and be reasonably fit for purpose — demand a repair, replacement, or refund in writing first.",
                    "**Unpaid debts & bounced cheques**: Send a formal written demand letter giving a clear deadline. If unpaid, you can recover money through the **District Court** (faster for smaller sums) or **Circuit/High Court**; knowingly issuing a dud cheque can also be reported to the Police.",
                ],
                'follow_ups' => [
                    'Are WhatsApp agreements valid in Ghana?',
                    'How do I report Mobile Money fraud in Ghana?',
                ],
            ],
            [
                'slug' => 'cyber_contracts',
                'triggers' => ['scam', 'momo', 'mobile money', 'cyber', 'online', 'blackmail', 'sextortion', 'defamation', 'contract', 'debt', 'loan', 'fraud'],
                'search_terms' => ['electronic', 'cybersecurity', 'fraud', 'contract', 'act 772', 'act 1038'],
                'headline' => 'MoMo Scams, Online Blackmail & Agreements in Ghana',
                'summary' => "You have clear steps to take if someone scams or blackmails you online:",
                'is_urgent' => true,
                'steps' => [
                    "**Save proof right away**: Take screenshots of chats, MoMo transaction IDs, and phone numbers before blocking the person.",
                    "**Call your network & report to CSA**: Alert your telco fraud line to freeze the wallet and report online blackmail or cyber fraud to the **Cyber Security Authority (CSA)** under the **Cybersecurity Act, 2020 (Act 1038)**.",
                    "**WhatsApp & written deals count**: Under **Act 772** and the **Contracts Act (Act 25)**, clear written messages can prove a loan or agreement in court.",
                ],
                'follow_ups' => [
                    'Are WhatsApp agreements valid in Ghana?',
                    'How do I report Mobile Money fraud in Ghana?',
                ],
            ],
            [
                'slug' => 'recent_laws',
                'triggers' => ['new law', 'new laws', 'recent law', 'recent laws', 'recent act', 'recent acts', 'new act', 'new acts', 'latest law', 'latest act', 'passed in ghana', 'newly passed', 'affirmative action', '2023', '2024', '2025', '2026'],
                'search_terms' => ['land act', 'cybersecurity', 'companies act', 'amendment', 'affirmative action'],
                'headline' => 'Important Recent Laws Passed in Ghana',
                'summary' => "Here are major new Acts passed by Ghana's Parliament in plain terms:",
                'is_urgent' => false,
                'steps' => [
                    "**Affirmative Action (Gender Equity) Act, 2024 (Act 1121)**: Helps more women take leadership and board seats in public institutions.",
                    "**Criminal Offences (Amendment) Act, 2023 (Act 1101)**: Removed the death penalty for ordinary civilian offences and replaced it with life imprisonment.",
                    "**Exemptions Act, 2022 (Act 1083)**: Tightened tax exemptions so Parliament must approve special waivers.",
                    "**Land Act, 2020 (Act 1036) & Cybersecurity Act, 2020 (Act 1038)**: Outlawed landguards and set up the Cyber Security Authority to fight online crime.",
                ],
                'follow_ups' => [
                    'What changed under the Land Act, 2020 (Act 1036)?',
                    'How does the Cybersecurity Act protect people online?',
                ],
            ],
        ];

        // Append active custom playbooks created by Super Admin (e.g. from Content Gaps)
        try {
            if (Schema::hasTable('adwoa_playbooks')) {
                $customRows = AdwoaPlaybook::where('is_active', true)->orderByDesc('id')->get();
                foreach ($customRows as $row) {
                    $converted = $row->toPlaybookArray();
                    if (!empty($converted['triggers']) && !empty($converted['steps'])) {
                        $playbooks[] = $converted;
                    }
                }
            }
        } catch (\Throwable $e) {
            // Gracefully continue with built-in playbooks
        }

        $best = null;
        $bestHits = 0;

        foreach ($playbooks as $playbook) {
            $hits = 0;
            foreach ($playbook['triggers'] as $trigger) {
                if (Str::contains($q, $trigger)) {
                    $hits += substr_count($q, $trigger) * (str_contains($trigger, ' ') ? 3 : 1);
                }
            }
            if ($hits > $bestHits) {
                $bestHits = $hits;
                $best = $playbook;
            }
        }

        return $bestHits > 0 ? $best : null;
    }

    protected function normalizeContext(?array $context): ?array
    {
        if (!is_array($context)) {
            return null;
        }

        $title = trim((string) ($context['title'] ?? ''));
        $section = trim((string) ($context['section'] ?? ''));
        $docType = trim((string) ($context['doc_type'] ?? 'act'));
        $excerpt = $this->cleanText($context['excerpt'] ?? '');

        if ($title === '' && $excerpt === '') {
            return null;
        }

        return [
            'title' => Str::limit($title, 200, ''),
            'section' => Str::limit($section, 200, ''),
            'doc_type' => in_array($docType, ['constitution', 'act', 'case_law'], true) ? $docType : 'act',
            'excerpt' => Str::limit($excerpt, 1400, ''),
        ];
    }

    protected function resolveLawyerHandoff(string $question, ?array $playbook): ?array
    {
        $isUrgentPlaybook = $playbook !== null && !empty($playbook['is_urgent']);
        $q = Str::lower($question);
        $urgentTerms = [
            'arrest', 'arrested', 'detained', 'custody', 'police station', 'bail',
            'evict', 'eviction', 'lock out', 'locked out', 'landlord dispute', 'rent control',
            'abuse', 'domestic violence', 'assault', 'threat', 'blackmail', 'sextortion',
            'scam', 'fraud', 'sued', 'sue ', 'summons', 'court order', 'landguard',
            'fired', 'dismissed', 'unfair termination', 'divorce', 'custody', 'dispute', 'urgent',
        ];

        $matchedUrgentTerm = false;
        foreach ($urgentTerms as $term) {
            if (Str::contains($q, $term)) {
                $matchedUrgentTerm = true;
                break;
            }
        }

        if (!$isUrgentPlaybook && !$matchedUrgentTerm) {
            return null;
        }

        return [
            'show' => true,
            'reason' => $playbook['slug'] ?? 'urgent_query',
            'heading' => 'Need direct help from a Ghanaian lawyer?',
            'text' => 'For arrests, evictions, abuse, scams, or active legal disputes, speaking with a qualified lawyer is the safest next step.',
            'cta_label' => 'Find a Lawyer',
        ];
    }

    protected function composeContextualExplanation(string $question, array $context, ?array $playbook, array $citations): string
    {
        $docLabel = $context['doc_type'] === 'case_law'
            ? 'Case Summary'
            : ($context['doc_type'] === 'constitution' ? 'Constitutional Provision' : 'Law Section');

        $headingParts = array_filter([$context['title'], $context['section']]);
        $heading = !empty($headingParts) ? implode(' — ', $headingParts) : $docLabel;

        $bullets = [];
        $excerpt = $context['excerpt'];

        if ($excerpt !== '') {
            $sentences = preg_split('/(?<=[.;?!])\s+/u', $excerpt, -1, PREG_SPLIT_NO_EMPTY) ?: [];
            $plainSentences = [];
            foreach ($sentences as $sentence) {
                $trimmed = trim($sentence);
                if (mb_strlen($trimmed) < 18) {
                    continue;
                }
                $plainSentences[] = Str::limit($trimmed, 210);
                if (count($plainSentences) >= 2) {
                    break;
                }
            }

            if ($context['doc_type'] === 'case_law') {
                $bullets[] = "**What this case is about**: " . ($plainSentences[0] ?? Str::limit($excerpt, 210));
                if (!empty($plainSentences[1])) {
                    $bullets[] = "**Key court context**: " . $plainSentences[1];
                }
            } else {
                $bullets[] = "**In simple words**: This section sets out rules under **{$context['title']}**. Key wording: *\"" . ($plainSentences[0] ?? Str::limit($excerpt, 210)) . "\"*";
                if (!empty($plainSentences[1])) {
                    $bullets[] = "**What else to note**: " . $plainSentences[1];
                }
            }

            $lowerExcerpt = Str::lower($excerpt);
            $takeaways = [];
            if (Str::contains($lowerExcerpt, ['shall not', 'must not', 'prohibited', 'unlawful', 'offence'])) {
                $takeaways[] = 'sets a **rule or restriction** you must follow (or a protection against abuse)';
            }
            if (Str::contains($lowerExcerpt, ['right to', 'entitled to', 'may apply', 'protection'])) {
                $takeaways[] = 'explains a **right or protection** you can rely on';
            }
            if (Str::contains($lowerExcerpt, ['fine', 'imprisonment', 'penalty', 'liable', 'convicted'])) {
                $takeaways[] = 'states **penalties or consequences** for breaking the rule';
            }
            if (!empty($takeaways)) {
                $bullets[] = "**Why it matters**: This text " . implode(' and ', $takeaways) . '.';
            }
        }

        if ($playbook !== null && !empty($playbook['steps'])) {
            $bullets[] = "**Practical Ghana guidance**: " . $playbook['steps'][0];
        }

        if (empty($bullets)) {
            $bullets[] = "This {$docLabel} comes from **{$heading}**. Read the full wording above and ask me a specific question about any word, right, or penalty in it.";
        }

        return "**Plain-English Breakdown: {$heading}**\n\n"
            . implode("\n", array_map(fn ($b) => "- {$b}", $bullets));
    }

    protected function composeGroundedReply(string $question, ?array $playbook, array $citations, bool $isRecentUpdatesQuery): string
    {
        if ($playbook !== null) {
            return "**{$playbook['headline']}**\n\n"
                . $playbook['summary'] . "\n\n"
                . implode("\n", array_map(fn ($s) => "- {$s}", $playbook['steps']));
        }

        if (!empty($citations)) {
            $titles = array_map(fn ($c) => "**{$c['label']}**", array_slice($citations, 0, 2));
            return "Here is what Ghana law says about *\"{$question}\"*. You can read the exact law section using the reference link(s) below (" . implode(' and ', $titles) . ").";
        }

        if ($isRecentUpdatesQuery) {
            return "You can explore Ghana's latest Acts of Parliament on the [New Laws](/new-laws) page, or ask about a specific law like the Land Act or Cybersecurity Act.";
        }

        return "I couldn't find a clear match for *\"{$question}\"* yet. Try asking in simple everyday words (like *\"police stop\"*, *\"landlord rent\"*, *\"company registration\"*, *\"tax\"*, or *\"immigration\"*) and I will explain it simply with reference links.";
    }

    protected function tryExternalLlmSynthesis(string $question, array $citations, ?array $playbook, array $history, ?string &$usedEngine, ?array $context = null): ?string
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
        if ($context !== null) {
            $heading = trim(implode(' — ', array_filter([$context['title'], $context['section']])));
            $contextBlocks[] = "DOCUMENT CURRENTLY BEING READ ({$heading}):\n" . $context['excerpt'];
        }
        if ($playbook !== null) {
            $contextBlocks[] = "GHANA PRACTICAL GUIDANCE (" . $playbook['headline'] . "):\n- " . implode("\n- ", $playbook['steps']);
        }
        if (!empty($citations)) {
            $docLines = [];
            foreach ($citations as $i => $cite) {
                $num = $i + 1;
                $docLines[] = "[{$num}] {$cite['label']} | {$cite['excerpt']}";
            }
            $contextBlocks[] = "LEGALS FORUM REFERENCES:\n" . implode("\n", $docLines);
        }

        $systemPrompt = "You are Adwoa, a warm, helpful legal assistant for everyday people in Ghana on Legals Forum. "
            . "Always explain answers in simple, clear, everyday English — avoid heavy legal jargon so someone who is not a lawyer understands right away. "
            . "Keep answers short (3 to 4 brief bullet points), mention the key Ghana law or Constitutional Article simply, and do not repeat long statutory text since clickable reference links are shown automatically below your message.";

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

    protected function resolveFollowUps(?array $playbook, bool $isRecentUpdatesQuery, ?array $context = null): array
    {
        if ($context !== null) {
            $target = $context['doc_type'] === 'case_law' ? 'this judgment' : 'this section';
            $contextual = [
                "How does {$target} affect everyday people in Ghana?",
                "What are the penalties or remedies under {$target}?",
            ];
            if ($playbook !== null && !empty($playbook['follow_ups'])) {
                $contextual[] = $playbook['follow_ups'][0];
            }
            return $contextual;
        }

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
            'How do I register a company at ORC in Ghana?',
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

    protected function buildCitation(
        string $title,
        string $reference,
        string $sourceType,
        string $excerpt,
        string $url,
        string $bodyText,
        array $keywords,
        int $boost
    ): array {
        $titleAndRefLower = Str::lower($title . ' ' . $reference);
        $bodyLower = Str::lower($bodyText);

        $titleHits = 0;
        $bodyHits = 0;

        foreach ($keywords as $kw) {
            $kwLower = Str::lower($kw);
            $tCount = substr_count($titleAndRefLower, $kwLower);
            $bCount = substr_count($bodyLower, $kwLower);
            if ($tCount > 0) {
                $titleHits += min($tCount, 3);
            }
            if ($bCount > 0) {
                $bodyHits += min($bCount, 4);
            }
        }

        // Penalize unrelated Schedule appendices unless explicitly asked for schedules
        $schedulePenalty = 0;
        if (
            (Str::contains($titleAndRefLower, 'schedule') || Str::contains($titleAndRefLower, 'appendix'))
            && !in_array('schedule', $keywords, true)
        ) {
            $schedulePenalty = 14;
        }

        $score = $boost + ($titleHits * 8) + ($bodyHits * 2) - $schedulePenalty;

        $shortTitle = Str::contains(Str::lower($title), 'constitution of the republic of ghana')
            ? '1992 Constitution'
            : Str::limit($title, 56);

        $shortRef = '';
        if ($reference !== '' && $reference !== 'Constitutional Provision' && $reference !== 'Statutory Provision' && $reference !== 'Case Law Judgment') {
            $parts = array_map('trim', explode('·', $reference));
            $shortRef = end($parts) ?: '';
            $shortRef = Str::limit($shortRef, 42);
        }

        $label = $shortRef !== '' ? "{$shortTitle} · {$shortRef}" : $shortTitle;

        return [
            'title' => $title,
            'label' => $label,
            'reference' => $reference,
            'source_type' => $sourceType,
            'excerpt' => $excerpt,
            'url' => $url,
            'score' => $score,
            'hits' => $titleHits + $bodyHits,
        ];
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
