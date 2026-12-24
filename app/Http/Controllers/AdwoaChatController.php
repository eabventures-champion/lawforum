<?php

namespace App\Http\Controllers;

use App\AdwoaEvent;
use App\AdwoaInteraction;
use App\Services\AdwoaLegalAssistantService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdwoaChatController extends Controller
{
    /**
     * Handle a chat message sent to Adwoa Legal Assistant.
     */
    public function ask(Request $request, AdwoaLegalAssistantService $assistant)
    {
        if (!AdwoaLegalAssistantService::isEnabled()) {
            return response()->json([
                'disabled' => true,
                'message' => 'Adwoa is currently disabled by the administrator. Please check back later.',
            ], 403);
        }

        $validated = $request->validate([
            'message' => 'required|string|min:2|max:600',
            'history' => 'nullable|array|max:12',
            'history.*.role' => 'nullable|string|in:user,assistant',
            'history.*.content' => 'nullable|string',
            'conversation_id' => 'nullable|string|max:64',
            'source' => 'nullable|string|in:typed,starter_chip,follow_up_chip,contextual_button',
            'page_url' => 'nullable|string|max:500',
            'context' => 'nullable|array',
            'context.title' => 'nullable|string|max:240',
            'context.section' => 'nullable|string|max:240',
            'context.doc_type' => 'nullable|string|in:constitution,act,case_law',
            'context.excerpt' => 'nullable|string|max:1600',
        ]);

        $normalizedHistory = [];
        foreach (array_slice($validated['history'] ?? [], -8) as $turn) {
            $content = trim((string) ($turn['content'] ?? ''));
            if ($content === '') {
                continue;
            }
            $normalizedHistory[] = [
                'role' => ($turn['role'] ?? 'user') === 'assistant' ? 'assistant' : 'user',
                'content' => Str::limit($content, 500, ''),
            ];
        }

        $guest = AdwoaLegalAssistantService::resolveGuestId($request);
        $quota = AdwoaLegalAssistantService::getQuotaStatus($request, $guest['id']);
        $conversationId = $this->sanitizeConversationId($validated['conversation_id'] ?? null);
        $pageUrl = $this->resolvePageUrl($request, $validated['page_url'] ?? null);
        $source = $validated['source'] ?? 'typed';

        if (!empty($quota['is_guest']) && !empty($quota['exhausted'])) {
            $this->recordEventSafely($request, 'quota_hit', $guest['id'], [
                'conversation_id' => $conversationId,
                'page_url' => $pageUrl,
            ]);

            $response = response()->json([
                'quota_exceeded' => true,
                'message' => "You have used all {$quota['limit']} free guest questions for today. Sign up for a free account or sign in to continue chatting with Adwoa without daily limits.",
                'quota' => $quota,
            ], 429);

            return $this->attachGuestCookieIfNeeded($response, $guest);
        }

        $startedAt = microtime(true);
        $result = $assistant->answer($validated['message'], $normalizedHistory, $validated['context'] ?? null);
        $responseTimeMs = max(0, (int) round((microtime(true) - $startedAt) * 1000));

        if (!empty($quota['is_guest'])) {
            $quota = AdwoaLegalAssistantService::consumeGuestQuota($request, $guest['id']);
        }

        $interaction = $this->recordInteractionSafely($request, $guest['id'], [
            'conversation_id' => $conversationId,
            'source' => $source,
            'question' => trim($validated['message']),
            'reply' => (string) ($result['reply'] ?? ''),
            'topic' => (string) ($result['topic'] ?? 'general'),
            'engine' => (string) ($result['engine'] ?? 'platform_corpus'),
            'citations' => $result['citations'] ?? [],
            'response_time_ms' => $responseTimeMs,
            'page_url' => $pageUrl,
        ]);

        $response = response()->json(array_merge($result, [
            'quota' => $quota,
            'interaction_id' => $interaction ? $interaction->id : null,
        ]), 200);

        return $this->attachGuestCookieIfNeeded($response, $guest);
    }

    /**
     * Save a helpfulness thumbs up / thumbs down vote for an Adwoa reply.
     */
    public function feedback(Request $request)
    {
        if (!AdwoaLegalAssistantService::isEnabled()) {
            return response()->json([
                'disabled' => true,
                'message' => 'Adwoa is currently disabled.',
            ], 403);
        }

        $validated = $request->validate([
            'interaction_id' => 'required|integer|min:1',
            'feedback' => 'required|integer|in:1,-1',
        ]);

        if (!Schema::hasTable('adwoa_interactions')) {
            return response()->json(['ok' => false, 'message' => 'Feedback storage unavailable.'], 503);
        }

        $interaction = AdwoaInteraction::find($validated['interaction_id']);
        if (!$interaction) {
            return response()->json(['ok' => false, 'message' => 'Interaction not found.'], 404);
        }

        $isOwner = false;
        if (Auth::check()) {
            $isOwner = $interaction->user_id !== null && (int) $interaction->user_id === (int) Auth::id();
        } else {
            $guestCookie = (string) $request->cookie(AdwoaLegalAssistantService::GUEST_COOKIE_NAME, '');
            $hasValidCookie = (bool) preg_match('/^[a-f0-9]{32}$/i', $guestCookie);
            if ($interaction->is_guest) {
                if ($hasValidCookie && $interaction->guest_id !== null && hash_equals(strtolower($interaction->guest_id), strtolower($guestCookie))) {
                    $isOwner = true;
                } elseif ($interaction->ip_address !== null && $interaction->ip_address === $request->ip()) {
                    $isOwner = true;
                }
            }
        }

        if (!$isOwner) {
            return response()->json(['ok' => false, 'message' => 'You cannot rate this response.'], 403);
        }

        $interaction->feedback = (int) $validated['feedback'];
        $interaction->feedback_at = now();
        $interaction->save();

        return response()->json([
            'ok' => true,
            'interaction_id' => $interaction->id,
            'feedback' => (int) $interaction->feedback,
        ]);
    }

    /**
     * Record a lightweight widget engagement event (open, dismiss, citation click, CTA click).
     */
    public function trackEvent(Request $request)
    {
        if (!AdwoaLegalAssistantService::isEnabled()) {
            return response()->json([
                'disabled' => true,
                'message' => 'Adwoa is currently disabled.',
            ], 403);
        }

        $validated = $request->validate([
            'event_type' => ['required', 'string', Rule::in(AdwoaEvent::CLIENT_EVENT_TYPES)],
            'conversation_id' => 'nullable|string|max:64',
            'interaction_id' => 'nullable|integer|min:1',
            'target_url' => 'nullable|string|max:500',
            'target_label' => 'nullable|string|max:255',
            'page_url' => 'nullable|string|max:500',
        ]);

        $guest = AdwoaLegalAssistantService::resolveGuestId($request);

        $this->recordEventSafely($request, $validated['event_type'], $guest['id'], [
            'interaction_id' => $validated['interaction_id'] ?? null,
            'conversation_id' => $this->sanitizeConversationId($validated['conversation_id'] ?? null),
            'target_url' => isset($validated['target_url']) ? Str::limit(trim($validated['target_url']), 500, '') : null,
            'target_label' => isset($validated['target_label']) ? Str::limit(trim($validated['target_label']), 255, '') : null,
            'page_url' => $this->resolvePageUrl($request, $validated['page_url'] ?? null),
        ]);

        $response = response()->json(['ok' => true], 200);

        return $this->attachGuestCookieIfNeeded($response, $guest);
    }

    protected function recordInteractionSafely(Request $request, string $guestId, array $data): ?AdwoaInteraction
    {
        try {
            if (!Schema::hasTable('adwoa_interactions')) {
                return null;
            }

            $citations = is_array($data['citations'] ?? null) ? $data['citations'] : [];
            $compactCitations = array_values(array_map(function ($cite) {
                return [
                    'label' => Str::limit((string) ($cite['label'] ?? $cite['title'] ?? ''), 120, ''),
                    'url' => Str::limit((string) ($cite['url'] ?? ''), 300, ''),
                    'source_type' => Str::limit((string) ($cite['source_type'] ?? ''), 60, ''),
                ];
            }, array_slice($citations, 0, 5)));

            $topic = (string) ($data['topic'] ?? 'general');
            $wasFallback = ($topic === 'general' && count($citations) === 0);
            $userAgent = (string) $request->userAgent();
            $isAuth = Auth::check();

            return AdwoaInteraction::create([
                'conversation_id' => $data['conversation_id'] ?? null,
                'user_id' => $isAuth ? Auth::id() : null,
                'guest_id' => $isAuth ? null : $guestId,
                'is_guest' => !$isAuth,
                'source' => $data['source'] ?? 'typed',
                'question' => (string) ($data['question'] ?? ''),
                'reply' => (string) ($data['reply'] ?? ''),
                'topic' => Str::limit($topic, 60, ''),
                'engine' => Str::limit((string) ($data['engine'] ?? 'platform_corpus'), 40, ''),
                'citations_count' => count($citations),
                'citations' => $compactCitations,
                'was_fallback' => $wasFallback,
                'response_time_ms' => $data['response_time_ms'] ?? null,
                'page_url' => $data['page_url'] ?? null,
                'ip_address' => $request->ip(),
                'device_type' => AdwoaInteraction::detectDeviceType($userAgent),
                'user_agent' => $userAgent !== '' ? Str::limit($userAgent, 500, '') : null,
            ]);
        } catch (\Throwable $e) {
            return null;
        }
    }

    protected function recordEventSafely(Request $request, string $eventType, string $guestId, array $data = []): void
    {
        try {
            if (!Schema::hasTable('adwoa_events')) {
                return;
            }

            $isAuth = Auth::check();
            $userAgent = (string) $request->userAgent();

            AdwoaEvent::create([
                'event_type' => $eventType,
                'interaction_id' => $data['interaction_id'] ?? null,
                'conversation_id' => $data['conversation_id'] ?? null,
                'user_id' => $isAuth ? Auth::id() : null,
                'guest_id' => $isAuth ? null : $guestId,
                'is_guest' => !$isAuth,
                'target_url' => $data['target_url'] ?? null,
                'target_label' => $data['target_label'] ?? null,
                'page_url' => $data['page_url'] ?? null,
                'ip_address' => $request->ip(),
                'device_type' => AdwoaInteraction::detectDeviceType($userAgent),
            ]);
        } catch (\Throwable $e) {
            // Never interrupt chat UX due to analytics write errors
        }
    }

    protected function sanitizeConversationId(?string $value): ?string
    {
        $clean = trim((string) $value);
        if ($clean === '') {
            return null;
        }

        return preg_match('/^[a-zA-Z0-9\-_]{6,64}$/', $clean) ? $clean : null;
    }

    protected function resolvePageUrl(Request $request, ?string $pageUrl): ?string
    {
        $candidate = trim((string) $pageUrl);
        if ($candidate !== '') {
            $parsedPath = parse_url($candidate, PHP_URL_PATH);
            $parsedQuery = parse_url($candidate, PHP_URL_QUERY);
            if (is_string($parsedPath) && $parsedPath !== '') {
                $combined = $parsedPath . ($parsedQuery ? '?' . $parsedQuery : '');
                return Str::limit($combined, 500, '');
            }
        }

        $referer = (string) $request->headers->get('referer', '');
        if ($referer !== '') {
            $path = parse_url($referer, PHP_URL_PATH);
            $query = parse_url($referer, PHP_URL_QUERY);
            if (is_string($path) && $path !== '') {
                return Str::limit($path . ($query ? '?' . $query : ''), 500, '');
            }
        }

        return null;
    }

    protected function attachGuestCookieIfNeeded($response, array $guest)
    {
        if (!empty($guest['is_new']) && !auth()->check()) {
            return $response->cookie(
                AdwoaLegalAssistantService::GUEST_COOKIE_NAME,
                $guest['id'],
                60 * 24 * 30,
                '/',
                null,
                request()->isSecure(),
                true,
                false,
                'lax'
            );
        }

        return $response;
    }
}
