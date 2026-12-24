<?php

namespace App\Http\Controllers\Admin;

use App\AdwoaEvent;
use App\AdwoaInteraction;
use App\AdwoaPlaybook;
use App\Http\Controllers\Controller;
use App\RegistrationSetting;
use App\Services\AdwoaLegalAssistantService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AdwoaSettingController extends Controller
{
    public function index(Request $request)
    {
        abort_unless(Auth::check() && Auth::user()->isSuperAdmin(), 403, 'Only the Main Super Admin can manage Adwoa Chatbot settings.');

        $hasInteractionsTable = Schema::hasTable('adwoa_interactions');
        $hasEventsTable = Schema::hasTable('adwoa_events');
        $hasPlaybooksTable = Schema::hasTable('adwoa_playbooks');
        $customPlaybooks = $hasPlaybooksTable
            ? AdwoaPlaybook::orderByDesc('created_at')->get()
            : collect();

        $totalQuestions = 0;
        $todayQuestions = 0;
        $last7DaysQuestions = 0;
        $last30DaysQuestions = 0;
        $guestQuestions = 0;
        $memberQuestions = 0;
        $uniqueMembers = 0;
        $uniqueGuests = 0;
        $uniqueSessions = 0;
        $avgQuestionsPerSession = 0;
        $helpfulCount = 0;
        $notHelpfulCount = 0;
        $satisfactionRate = null;
        $fallbackCount = 0;
        $avgResponseMs = null;

        $dailyTrend = [];
        $topicBreakdown = collect();
        $sourceBreakdown = [];
        $deviceBreakdown = [];
        $recentGaps = collect();
        $interactions = null;

        if ($hasInteractionsTable) {
            $totalQuestions = AdwoaInteraction::count();
            $todayQuestions = AdwoaInteraction::whereDate('created_at', Carbon::today())->count();
            $last7DaysQuestions = AdwoaInteraction::where('created_at', '>=', Carbon::now()->subDays(6)->startOfDay())->count();
            $last30DaysQuestions = AdwoaInteraction::where('created_at', '>=', Carbon::now()->subDays(29)->startOfDay())->count();

            $guestQuestions = AdwoaInteraction::where('is_guest', true)->count();
            $memberQuestions = AdwoaInteraction::where('is_guest', false)->count();

            $uniqueMembers = AdwoaInteraction::whereNotNull('user_id')
                ->distinct('user_id')
                ->count('user_id');

            $uniqueGuests = (int) AdwoaInteraction::where('is_guest', true)
                ->where(function (Builder $q) {
                    $q->whereNotNull('guest_id')->orWhereNotNull('ip_address');
                })
                ->selectRaw('COUNT(DISTINCT COALESCE(guest_id, ip_address)) as total')
                ->value('total');

            $uniqueSessions = AdwoaInteraction::whereNotNull('conversation_id')
                ->distinct('conversation_id')
                ->count('conversation_id');

            $avgQuestionsPerSession = $uniqueSessions > 0 ? round($totalQuestions / $uniqueSessions, 1) : 0;

            $helpfulCount = AdwoaInteraction::where('feedback', 1)->count();
            $notHelpfulCount = AdwoaInteraction::where('feedback', -1)->count();
            $totalVotes = $helpfulCount + $notHelpfulCount;
            $satisfactionRate = $totalVotes > 0 ? round(($helpfulCount / $totalVotes) * 100, 1) : null;

            $fallbackCount = AdwoaInteraction::where('was_fallback', true)->count();
            $avgRaw = AdwoaInteraction::whereNotNull('response_time_ms')->avg('response_time_ms');
            $avgResponseMs = $avgRaw !== null ? (int) round($avgRaw) : null;

            // 14-day daily trend (including zero-question days)
            $startDate = Carbon::today()->subDays(13);
            $rawDaily = AdwoaInteraction::select(
                DB::raw('DATE(created_at) as ask_date'),
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN is_guest = 1 THEN 1 ELSE 0 END) as guest_total'),
                DB::raw('SUM(CASE WHEN is_guest = 0 THEN 1 ELSE 0 END) as member_total')
            )
                ->where('created_at', '>=', $startDate->copy()->startOfDay())
                ->groupBy(DB::raw('DATE(created_at)'))
                ->get()
                ->keyBy('ask_date');

            $maxDailyCount = 0;
            for ($i = 0; $i < 14; $i++) {
                $day = $startDate->copy()->addDays($i);
                $dateKey = $day->format('Y-m-d');
                $row = $rawDaily->get($dateKey);
                $count = $row ? (int) $row->total : 0;
                $guestCount = $row ? (int) $row->guest_total : 0;
                $memberCount = $row ? (int) $row->member_total : 0;

                if ($count > $maxDailyCount) {
                    $maxDailyCount = $count;
                }

                $dailyTrend[] = [
                    'date' => $dateKey,
                    'label' => $day->format('M d'),
                    'count' => $count,
                    'guest_count' => $guestCount,
                    'member_count' => $memberCount,
                ];
            }

            $dailyDenominator = max(1, $maxDailyCount);
            foreach ($dailyTrend as &$item) {
                $item['percent'] = $item['count'] > 0
                    ? max(8, (int) round(($item['count'] / $dailyDenominator) * 100))
                    : 0;
            }
            unset($item);

            // Top topics breakdown
            $rawTopics = AdwoaInteraction::select('topic', DB::raw('COUNT(*) as total'))
                ->groupBy('topic')
                ->orderByDesc('total')
                ->limit(8)
                ->get();

            $topicBreakdown = $rawTopics->map(function ($row) use ($totalQuestions) {
                $count = (int) $row->total;
                return [
                    'topic' => $row->topic,
                    'label' => AdwoaInteraction::labelForTopic($row->topic),
                    'count' => $count,
                    'percent' => $totalQuestions > 0 ? round(($count / $totalQuestions) * 100, 1) : 0,
                ];
            })->values();

            // Prompt source breakdown
            $rawSources = AdwoaInteraction::select('source', DB::raw('COUNT(*) as total'))
                ->groupBy('source')
                ->pluck('total', 'source');

            foreach (AdwoaInteraction::SOURCE_LABELS as $key => $label) {
                $count = (int) ($rawSources[$key] ?? 0);
                $sourceBreakdown[] = [
                    'source' => $key,
                    'label' => $label,
                    'count' => $count,
                    'percent' => $totalQuestions > 0 ? round(($count / $totalQuestions) * 100, 1) : 0,
                ];
            }

            // Device breakdown
            $rawDevices = AdwoaInteraction::select('device_type', DB::raw('COUNT(*) as total'))
                ->groupBy('device_type')
                ->pluck('total', 'device_type');

            foreach (['mobile' => 'Mobile', 'desktop' => 'Desktop', 'tablet' => 'Tablet'] as $key => $label) {
                $count = (int) ($rawDevices[$key] ?? 0);
                $deviceBreakdown[] = [
                    'type' => $key,
                    'label' => $label,
                    'count' => $count,
                    'percent' => $totalQuestions > 0 ? round(($count / $totalQuestions) * 100, 1) : 0,
                ];
            }

            $recentGaps = AdwoaInteraction::where('was_fallback', true)
                ->orderByDesc('created_at')
                ->limit(8)
                ->get();

            $interactions = $this->buildFilteredQuery($request)
                ->with('user')
                ->orderByDesc('created_at')
                ->paginate(20)
                ->withQueryString();
        } else {
            // Still build an empty 14-day chart placeholder
            $startDate = Carbon::today()->subDays(13);
            for ($i = 0; $i < 14; $i++) {
                $day = $startDate->copy()->addDays($i);
                $dailyTrend[] = [
                    'date' => $day->format('Y-m-d'),
                    'label' => $day->format('M d'),
                    'count' => 0,
                    'guest_count' => 0,
                    'member_count' => 0,
                    'percent' => 0,
                ];
            }
            foreach (AdwoaInteraction::SOURCE_LABELS as $key => $label) {
                $sourceBreakdown[] = ['source' => $key, 'label' => $label, 'count' => 0, 'percent' => 0];
            }
            foreach (['mobile' => 'Mobile', 'desktop' => 'Desktop', 'tablet' => 'Tablet'] as $key => $label) {
                $deviceBreakdown[] = ['type' => $key, 'label' => $label, 'count' => 0, 'percent' => 0];
            }
        }

        // Event funnel counts
        $launcherOpens = 0;
        $teaserOpens = 0;
        $teaserDismisses = 0;
        $citationClicks = 0;
        $quotaHits = 0;
        $quotaSignupClicks = 0;
        $quotaSigninClicks = 0;
        $contextualAskClicks = 0;
        $findLawyerClicks = 0;

        if ($hasEventsTable) {
            $eventCounts = AdwoaEvent::select('event_type', DB::raw('COUNT(*) as total'))
                ->groupBy('event_type')
                ->pluck('total', 'event_type');

            $launcherOpens = (int) ($eventCounts['widget_open_launcher'] ?? 0);
            $teaserOpens = (int) ($eventCounts['widget_open_teaser'] ?? 0);
            $teaserDismisses = (int) ($eventCounts['teaser_dismiss'] ?? 0);
            $citationClicks = (int) ($eventCounts['citation_click'] ?? 0);
            $quotaHits = (int) ($eventCounts['quota_hit'] ?? 0);
            $quotaSignupClicks = (int) ($eventCounts['quota_signup_click'] ?? 0);
            $quotaSigninClicks = (int) ($eventCounts['quota_signin_click'] ?? 0);
            $contextualAskClicks = (int) ($eventCounts['contextual_ask_click'] ?? 0);
            $findLawyerClicks = (int) ($eventCounts['find_lawyer_click'] ?? 0);
        }

        $totalOpens = $launcherOpens + $teaserOpens;
        $openToAskRate = $totalOpens > 0 ? round(($uniqueSessions / $totalOpens) * 100, 1) : null;

        return view('admin.adwoa_settings.index', [
            'adwoa_enabled' => AdwoaLegalAssistantService::isEnabled(),
            'adwoa_guest_daily_quota' => AdwoaLegalAssistantService::guestDailyQuota(),
            'has_external_llm' => AdwoaLegalAssistantService::hasExternalLlmConfigured(),
            'llm_provider' => strtolower((string) config('services.adwoa.provider', 'auto')),
            'hasInteractionsTable' => $hasInteractionsTable,
            'totalQuestions' => $totalQuestions,
            'todayQuestions' => $todayQuestions,
            'last7DaysQuestions' => $last7DaysQuestions,
            'last30DaysQuestions' => $last30DaysQuestions,
            'guestQuestions' => $guestQuestions,
            'memberQuestions' => $memberQuestions,
            'uniqueMembers' => $uniqueMembers,
            'uniqueGuests' => $uniqueGuests,
            'uniqueSessions' => $uniqueSessions,
            'avgQuestionsPerSession' => $avgQuestionsPerSession,
            'helpfulCount' => $helpfulCount,
            'notHelpfulCount' => $notHelpfulCount,
            'satisfactionRate' => $satisfactionRate,
            'fallbackCount' => $fallbackCount,
            'avgResponseMs' => $avgResponseMs,
            'launcherOpens' => $launcherOpens,
            'teaserOpens' => $teaserOpens,
            'teaserDismisses' => $teaserDismisses,
            'totalOpens' => $totalOpens,
            'citationClicks' => $citationClicks,
            'quotaHits' => $quotaHits,
            'quotaSignupClicks' => $quotaSignupClicks,
            'quotaSigninClicks' => $quotaSigninClicks,
            'contextualAskClicks' => $contextualAskClicks,
            'findLawyerClicks' => $findLawyerClicks,
            'hasPlaybooksTable' => $hasPlaybooksTable,
            'customPlaybooks' => $customPlaybooks,
            'openToAskRate' => $openToAskRate,
            'dailyTrend' => $dailyTrend,
            'topicBreakdown' => $topicBreakdown,
            'sourceBreakdown' => $sourceBreakdown,
            'deviceBreakdown' => $deviceBreakdown,
            'recentGaps' => $recentGaps,
            'interactions' => $interactions,
            'topicLabels' => AdwoaInteraction::TOPIC_LABELS,
            'sourceLabels' => AdwoaInteraction::SOURCE_LABELS,
        ]);
    }

    public function export(Request $request)
    {
        abort_unless(Auth::check() && Auth::user()->isSuperAdmin(), 403, 'Only the Main Super Admin can export Adwoa analytics.');

        $filename = 'adwoa-engagement-' . Carbon::now()->format('Y-m-d') . '.csv';

        if (!Schema::hasTable('adwoa_interactions')) {
            return response()->streamDownload(function () {
                $handle = fopen('php://output', 'w');
                fputcsv($handle, [
                    'ID', 'Asked At', 'Audience', 'User / Guest', 'Topic', 'Source',
                    'Question', 'Citations Count', 'Content Gap', 'Feedback',
                    'Response Time (ms)', 'Engine', 'Page URL', 'Device', 'IP Address',
                ]);
                fclose($handle);
            }, $filename, [
                'Content-Type' => 'text/csv; charset=UTF-8',
            ]);
        }

        $query = $this->buildFilteredQuery($request)->with('user')->orderByDesc('created_at');

        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'ID',
                'Asked At',
                'Audience',
                'User / Guest',
                'Topic',
                'Source',
                'Question',
                'Citations Count',
                'Content Gap',
                'Feedback',
                'Response Time (ms)',
                'Engine',
                'Page URL',
                'Device',
                'IP Address',
            ]);

            $query->chunk(500, function ($rows) use ($handle) {
                foreach ($rows as $row) {
                    $audience = $row->is_guest ? 'Guest' : 'Member';
                    $actor = $row->is_guest
                        ? ($row->guest_id ? 'Guest #' . Str::limit($row->guest_id, 8, '') : 'Guest')
                        : ($row->user ? trim($row->user->name . ' ' . ($row->user->lname ?? '')) . ' (' . $row->user->email . ')' : 'User #' . $row->user_id);

                    $feedbackLabel = $row->feedback === 1
                        ? 'Helpful'
                        : ($row->feedback === -1 ? 'Not Helpful' : 'Unrated');

                    fputcsv($handle, [
                        $row->id,
                        $row->created_at ? $row->created_at->format('Y-m-d H:i:s') : '',
                        $audience,
                        $this->sanitizeCsvCell($actor),
                        $this->sanitizeCsvCell(AdwoaInteraction::labelForTopic($row->topic)),
                        $this->sanitizeCsvCell(AdwoaInteraction::labelForSource($row->source)),
                        $this->sanitizeCsvCell((string) $row->question),
                        (int) $row->citations_count,
                        $row->was_fallback ? 'Yes' : 'No',
                        $feedbackLabel,
                        $row->response_time_ms !== null ? (int) $row->response_time_ms : '',
                        $this->sanitizeCsvCell((string) $row->engine),
                        $this->sanitizeCsvCell((string) ($row->page_url ?? '')),
                        $this->sanitizeCsvCell(ucfirst((string) $row->device_type)),
                        $this->sanitizeCsvCell((string) ($row->ip_address ?? '')),
                    ]);
                }
            });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function update(Request $request)
    {
        abort_unless(Auth::check() && Auth::user()->isSuperAdmin(), 403, 'Only the Main Super Admin can manage Adwoa Chatbot settings.');

        $validated = $request->validate([
            'adwoa_guest_daily_quota' => 'required|integer|min:' . AdwoaLegalAssistantService::MIN_GUEST_DAILY_QUOTA . '|max:' . AdwoaLegalAssistantService::MAX_GUEST_DAILY_QUOTA,
        ]);

        $enabled = $request->has('adwoa_enabled') ? '1' : '0';

        RegistrationSetting::set(AdwoaLegalAssistantService::SETTING_ENABLED_KEY, $enabled);
        RegistrationSetting::set(AdwoaLegalAssistantService::SETTING_GUEST_QUOTA_KEY, (string) $validated['adwoa_guest_daily_quota']);

        $statusLabel = $enabled === '1' ? 'enabled and visible across the platform' : 'disabled and hidden from the platform';

        return redirect()
            ->route('admin.adwoa-settings.index')
            ->with('success', "Adwoa AI Chatbot is now {$statusLabel}. Guest daily quota is set to {$validated['adwoa_guest_daily_quota']} question(s)/day.");
    }

    public function storePlaybook(Request $request)
    {
        abort_unless(Auth::check() && Auth::user()->isSuperAdmin(), 403, 'Only the Main Super Admin can manage Adwoa playbooks.');

        if (!Schema::hasTable('adwoa_playbooks')) {
            return redirect()->route('admin.adwoa-settings.index')
                ->with('error', 'Playbooks table is not migrated yet. Please run php artisan migrate.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:160',
            'triggers' => 'required|string|max:1000',
            'search_terms' => 'nullable|string|max:500',
            'summary' => 'required|string|max:300',
            'steps' => 'required|string|max:3000',
            'follow_ups' => 'nullable|string|max:1000',
            'source_gap_question' => 'nullable|string|max:300',
        ]);

        $steps = AdwoaPlaybook::parseLinesList($validated['steps'], 6);
        if (empty($steps)) {
            return redirect()->route('admin.adwoa-settings.index')
                ->with('error', 'Please enter at least one guidance bullet point for the playbook.');
        }

        $triggers = AdwoaPlaybook::parseCsvList($validated['triggers']);
        if (empty($triggers)) {
            return redirect()->route('admin.adwoa-settings.index')
                ->with('error', 'Please enter at least one trigger keyword or phrase.');
        }

        $baseSlug = Str::slug($validated['title'], '_') ?: 'custom_playbook';
        $baseSlug = Str::limit($baseSlug, 70, '');
        $slug = $baseSlug;
        $counter = 2;
        while (AdwoaPlaybook::where('slug', $slug)->exists()) {
            $slug = Str::limit($baseSlug, 65, '') . '_' . $counter++;
        }

        AdwoaPlaybook::create([
            'slug' => $slug,
            'title' => trim($validated['title']),
            'triggers' => implode(', ', $triggers),
            'search_terms' => isset($validated['search_terms']) ? implode(', ', AdwoaPlaybook::parseCsvList($validated['search_terms'])) : null,
            'summary' => trim($validated['summary']),
            'steps' => $steps,
            'follow_ups' => AdwoaPlaybook::parseLinesList($validated['follow_ups'] ?? null, 4),
            'is_urgent' => $request->has('is_urgent'),
            'is_active' => true,
            'source_gap_question' => isset($validated['source_gap_question']) ? trim($validated['source_gap_question']) : null,
            'created_by' => Auth::id(),
        ]);

        return redirect()
            ->route('admin.adwoa-settings.index')
            ->with('success', "Custom playbook \"{$validated['title']}\" is now live inside Adwoa!");
    }

    public function togglePlaybook(AdwoaPlaybook $playbook)
    {
        abort_unless(Auth::check() && Auth::user()->isSuperAdmin(), 403, 'Only the Main Super Admin can manage Adwoa playbooks.');

        $playbook->is_active = !$playbook->is_active;
        $playbook->save();

        $label = $playbook->is_active ? 'activated' : 'paused';
        return redirect()
            ->route('admin.adwoa-settings.index')
            ->with('success', "Playbook \"{$playbook->title}\" has been {$label}.");
    }

    public function destroyPlaybook(AdwoaPlaybook $playbook)
    {
        abort_unless(Auth::check() && Auth::user()->isSuperAdmin(), 403, 'Only the Main Super Admin can manage Adwoa playbooks.');

        $title = $playbook->title;
        $playbook->delete();

        return redirect()
            ->route('admin.adwoa-settings.index')
            ->with('success', "Playbook \"{$title}\" was deleted.");
    }

    protected function buildFilteredQuery(Request $request): Builder
    {
        $query = AdwoaInteraction::query();

        if ($request->input('audience') === 'guest') {
            $query->where('is_guest', true);
        } elseif ($request->input('audience') === 'member') {
            $query->where('is_guest', false);
        }

        if ($request->filled('topic')) {
            $query->where('topic', $request->input('topic'));
        }

        if ($request->filled('source')) {
            $query->where('source', $request->input('source'));
        }

        if ($request->input('feedback') === 'helpful') {
            $query->where('feedback', 1);
        } elseif ($request->input('feedback') === 'not_helpful') {
            $query->where('feedback', -1);
        } elseif ($request->input('feedback') === 'unrated') {
            $query->whereNull('feedback');
        }

        if ($request->input('match') === 'gaps') {
            $query->where('was_fallback', true);
        } elseif ($request->input('match') === 'matched') {
            $query->where('was_fallback', false);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->input('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->input('date_to'));
        }

        if ($request->filled('search')) {
            $term = trim((string) $request->input('search'));
            $query->where(function (Builder $q) use ($term) {
                $q->where('question', 'like', '%' . $term . '%')
                    ->orWhere('reply', 'like', '%' . $term . '%')
                    ->orWhere('page_url', 'like', '%' . $term . '%')
                    ->orWhere('ip_address', 'like', '%' . $term . '%');
            });
        }

        return $query;
    }

    protected function sanitizeCsvCell(string $value): string
    {
        if ($value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $value;
        }

        return $value;
    }
}
