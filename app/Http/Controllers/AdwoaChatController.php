<?php

namespace App\Http\Controllers;

use App\Services\AdwoaLegalAssistantService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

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

        if (!empty($quota['is_guest']) && !empty($quota['exhausted'])) {
            $response = response()->json([
                'quota_exceeded' => true,
                'message' => "You have used all {$quota['limit']} free guest questions for today. Sign up for a free account or sign in to continue chatting with Adwoa without daily limits.",
                'quota' => $quota,
            ], 429);

            return $this->attachGuestCookieIfNeeded($response, $guest);
        }

        $result = $assistant->answer($validated['message'], $normalizedHistory);

        if (!empty($quota['is_guest'])) {
            $quota = AdwoaLegalAssistantService::consumeGuestQuota($request, $guest['id']);
        }

        $response = response()->json(array_merge($result, [
            'quota' => $quota,
        ]), 200);

        return $this->attachGuestCookieIfNeeded($response, $guest);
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
