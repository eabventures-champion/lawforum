<?php

namespace App\Http\Controllers;

use App\HomepageEvent;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class HomepageEventPublicController extends Controller
{
    public function download(string $slug)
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

        return Storage::disk('public')->download(
            $event->file_path,
            $event->downloadFilename(),
            ['Content-Type' => 'application/pdf']
        );
    }
}
