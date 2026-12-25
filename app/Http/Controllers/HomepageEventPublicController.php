<?php

namespace App\Http\Controllers;

use App\HomepageEvent;
use App\HomepageEventDownload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class HomepageEventPublicController extends Controller
{
    public function download(Request $request, string $slug)
    {
        $event = HomepageEvent::where('slug', $slug)->firstOrFail();

        $isSuperAdmin = Auth::check() && Auth::user()->isSuperAdmin();
        if (!$isSuperAdmin && (!$event->is_active || !$event->isWithinSchedule())) {
            abort(404);
        }

        if (!$event->hasPdfFile()) {
            abort(404, 'Event PDF package is not available yet.');
        }

        $event->increment('downloads_count');

        $cookieToken = null;
        try {
            $tracking = HomepageEventDownload::recordForRequest($event, $request);
            $cookieToken = $tracking['cookie_token'] ?? null;
        } catch (\Throwable $e) {
            Log::warning('Failed to log homepage event download: ' . $e->getMessage());
        }

        $response = Storage::disk('public')->download(
            $event->file_path,
            $event->downloadFilename(),
            ['Content-Type' => 'application/pdf']
        );

        if ($cookieToken) {
            $response->headers->setCookie(
                cookie(HomepageEventDownload::VISITOR_COOKIE, $cookieToken, 60 * 24 * 365)
            );
        }

        return $response;
    }
}
