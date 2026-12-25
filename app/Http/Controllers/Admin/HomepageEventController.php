<?php

namespace App\Http\Controllers\Admin;

use App\HomepageEvent;
use App\HomepageEventDownload;
use App\Http\Controllers\Controller;
use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class HomepageEventController extends Controller
{
    public const MAX_PDF_BYTES = 20971520; // 20 MB
    public const MAX_PDF_KB = 20480; // 20 MB
    public function index()
    {
        $this->authorizeSuperAdmin();

        $hasTable = Schema::hasTable('homepage_events');
        $events = $hasTable
            ? HomepageEvent::orderByDesc('is_active')->orderByDesc('updated_at')->get()
            : collect();

        $activeEvent = $events->first(fn (HomepageEvent $e) => $e->isLiveNow())
            ?? $events->first(fn (HomepageEvent $e) => $e->is_active && !$e->isExpired());
        $upcomingScheduledEvent = $events
            ->filter(fn (HomepageEvent $e) => $e->is_active && $e->isScheduled())
            ->sortBy(fn (HomepageEvent $e) => $e->starts_at ? $e->starts_at->format('Y-m-d') : '9999-12-31')
            ->first();
        $totalEvents = $events->count();
        $totalDownloads = (int) $events->sum('downloads_count');

        $hasDownloadsTable = Schema::hasTable('homepage_event_downloads');
        $eventDownloadStats = [];
        $totalUniqueDownloads = 0;
        $totalRepeatDownloads = 0;
        $visitorBreakdown = collect();

        if ($hasDownloadsTable) {
            $rawStats = HomepageEventDownload::query()
                ->select(
                    'homepage_event_id',
                    DB::raw('COUNT(*) as tracked_total'),
                    DB::raw('COUNT(DISTINCT visitor_key) as unique_visitors'),
                    DB::raw('SUM(CASE WHEN is_repeat = 1 THEN 1 ELSE 0 END) as repeat_downloads')
                )
                ->groupBy('homepage_event_id')
                ->get();

            foreach ($rawStats as $row) {
                $unique = (int) $row->unique_visitors;
                $repeats = (int) $row->repeat_downloads;
                $eventDownloadStats[(int) $row->homepage_event_id] = [
                    'tracked_total' => (int) $row->tracked_total,
                    'unique_visitors' => $unique,
                    'repeat_downloads' => $repeats,
                ];
                $totalUniqueDownloads += $unique;
                $totalRepeatDownloads += $repeats;
            }

            $groupedVisitors = HomepageEventDownload::query()
                ->select(
                    'homepage_event_id',
                    'visitor_key',
                    DB::raw('MAX(user_id) as user_id'),
                    DB::raw('MAX(ip_address) as ip_address'),
                    DB::raw('MAX(device_type) as device_type'),
                    DB::raw('COUNT(*) as download_count'),
                    DB::raw('MIN(created_at) as first_downloaded_at'),
                    DB::raw('MAX(created_at) as last_downloaded_at')
                )
                ->groupBy('homepage_event_id', 'visitor_key')
                ->orderByDesc(DB::raw('MAX(created_at)'))
                ->limit(30)
                ->get();

            $userIds = $groupedVisitors->pluck('user_id')->filter()->unique()->values()->all();
            $usersById = !empty($userIds)
                ? User::whereIn('id', $userIds)->get(['id', 'name', 'lname', 'email'])->keyBy('id')
                : collect();
            $eventsById = $events->keyBy('id');

            $visitorBreakdown = $groupedVisitors->map(function ($row) use ($usersById, $eventsById) {
                $user = $row->user_id ? $usersById->get((int) $row->user_id) : null;
                $evt = $eventsById->get((int) $row->homepage_event_id);
                $count = (int) $row->download_count;

                return [
                    'visitor_key' => $row->visitor_key,
                    'is_member' => (bool) $user,
                    'visitor_label' => $user
                        ? trim($user->name . ' ' . ($user->lname ?? ''))
                        : ('Guest' . ($row->ip_address ? ' · ' . $row->ip_address : '')),
                    'visitor_sub' => $user
                        ? $user->email
                        : ($row->ip_address ? 'Guest visitor (IP tracked)' : 'Guest visitor'),
                    'device_type' => $row->device_type ?: 'desktop',
                    'event_title' => $evt ? $evt->title : 'Event #' . $row->homepage_event_id,
                    'download_count' => $count,
                    'is_repeat_visitor' => $count > 1,
                    'first_downloaded_at' => $row->first_downloaded_at ? Carbon::parse($row->first_downloaded_at) : null,
                    'last_downloaded_at' => $row->last_downloaded_at ? Carbon::parse($row->last_downloaded_at) : null,
                ];
            });
        }

        return view('admin.homepage_events.index', [
            'hasTable' => $hasTable,
            'hasDownloadsTable' => $hasDownloadsTable,
            'events' => $events,
            'activeEvent' => $activeEvent,
            'upcomingScheduledEvent' => $upcomingScheduledEvent,
            'totalEvents' => $totalEvents,
            'totalDownloads' => $totalDownloads,
            'totalUniqueDownloads' => $totalUniqueDownloads,
            'totalRepeatDownloads' => $totalRepeatDownloads,
            'eventDownloadStats' => $eventDownloadStats,
            'visitorBreakdown' => $visitorBreakdown,
            'themes' => HomepageEvent::THEMES,
        ]);
    }

    public function store(Request $request)
    {
        $this->authorizeSuperAdmin();

        $validated = $request->validate([
            'title' => 'required|string|max:160',
            'theme' => 'required|string|in:' . implode(',', array_keys(HomepageEvent::THEMES)),
            'badge_label' => 'nullable|string|max:40',
            'teaser_title' => 'nullable|string|max:80',
            'teaser_text' => 'nullable|string|max:180',
            'description' => 'nullable|string|max:2000',
            'cta_label' => 'nullable|string|max:80',
            'starts_at' => 'required|date',
            'ends_at' => 'required|date|after_or_equal:starts_at',
            'pdf_file' => 'nullable|file|mimes:pdf|max:' . self::MAX_PDF_KB,
            'uploaded_pdf_token' => 'nullable|string|max:80',
        ]);

        $themeCfg = HomepageEvent::THEMES[$validated['theme']] ?? HomepageEvent::THEMES['general'];

        $baseSlug = Str::slug($validated['title'], '-') ?: $validated['theme'] . '-event';
        $baseSlug = Str::limit($baseSlug, 88, '');
        $slug = $baseSlug;
        $counter = 2;
        while (HomepageEvent::where('slug', $slug)->exists()) {
            $slug = Str::limit($baseSlug, 82, '') . '-' . $counter++;
        }

        $filePath = null;
        $fileName = null;
        $fileSize = null;
        $chunkedFile = $this->consumeUploadedPdfToken($validated['uploaded_pdf_token'] ?? null);
        if ($chunkedFile) {
            $filePath = $chunkedFile['file_path'];
            $fileName = $chunkedFile['file_name'];
            $fileSize = $chunkedFile['file_size'];
        } elseif ($request->hasFile('pdf_file')) {
            $file = $request->file('pdf_file');
            $filePath = $file->store('homepage_events', 'public');
            $fileName = $file->getClientOriginalName();
            $fileSize = $file->getSize();
        }

        $isActive = $request->boolean('is_active');
        if ($isActive) {
            $this->deactivateOverlappingEvents($validated['starts_at'], $validated['ends_at']);
        }

        $event = HomepageEvent::create([
            'slug' => $slug,
            'title' => trim($validated['title']),
            'theme' => $validated['theme'],
            'badge_label' => trim((string) ($validated['badge_label'] ?? '')) ?: $themeCfg['default_badge'],
            'teaser_title' => trim((string) ($validated['teaser_title'] ?? '')) ?: $themeCfg['default_teaser_title'],
            'teaser_text' => trim((string) ($validated['teaser_text'] ?? '')) ?: $themeCfg['default_teaser_text'],
            'description' => trim((string) ($validated['description'] ?? '')) ?: $themeCfg['default_description'],
            'cta_label' => trim((string) ($validated['cta_label'] ?? '')) ?: $themeCfg['default_cta'],
            'file_path' => $filePath,
            'file_name' => $fileName,
            'file_size' => $fileSize,
            'downloads_count' => 0,
            'is_active' => $isActive,
            'starts_at' => $validated['starts_at'] ?? null,
            'ends_at' => $validated['ends_at'] ?? null,
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]);

        if ($isActive && $event->isScheduled()) {
            $flashMessage = "Homepage event \"{$event->title}\" is scheduled and will automatically go live on " . $event->starts_at->format('M j, Y') . '.';
        } elseif ($isActive && $event->isLiveNow()) {
            $flashMessage = "Homepage event \"{$event->title}\" is now live on the homepage.";
        } else {
            $flashMessage = "Homepage event \"{$event->title}\" has been created.";
        }

        return redirect()
            ->route('admin.homepage-events.index')
            ->with('success', $flashMessage);
    }

    public function update(Request $request, HomepageEvent $event)
    {
        $this->authorizeSuperAdmin();

        $quickUploadOnly = $request->boolean('quick_pdf_upload');

        if ($request->boolean('quick_duration_update')) {
            $validated = $request->validate([
                'starts_at' => 'required|date',
                'ends_at' => 'required|date|after_or_equal:starts_at',
            ]);

            $event->update([
                'starts_at' => $validated['starts_at'],
                'ends_at' => $validated['ends_at'],
                'updated_by' => Auth::id(),
            ]);

            if ($event->is_active) {
                $this->deactivateOverlappingEvents($validated['starts_at'], $validated['ends_at'], $event->id);
            }

            $rangeLabel = $event->starts_at->format('M j, Y') . ' – ' . $event->ends_at->format('M j, Y');

            return redirect()
                ->route('admin.homepage-events.index')
                ->with('success', "Visibility duration for \"{$event->title}\" updated to {$rangeLabel}.");
        }

        if ($quickUploadOnly) {
            $request->validate([
                'pdf_file' => 'nullable|file|mimes:pdf|max:' . self::MAX_PDF_KB,
                'uploaded_pdf_token' => 'nullable|string|max:80',
            ]);

            $chunkedFile = $this->consumeUploadedPdfToken($request->input('uploaded_pdf_token'));
            if (!$chunkedFile && !$request->hasFile('pdf_file')) {
                return redirect()
                    ->route('admin.homepage-events.index')
                    ->withErrors(['pdf_file' => 'Please select a PDF file (up to 20 MB) to upload.']);
            }

            if ($event->file_path && Storage::disk('public')->exists($event->file_path)) {
                Storage::disk('public')->delete($event->file_path);
            }

            if ($chunkedFile) {
                $event->update([
                    'file_path' => $chunkedFile['file_path'],
                    'file_name' => $chunkedFile['file_name'],
                    'file_size' => $chunkedFile['file_size'],
                    'updated_by' => Auth::id(),
                ]);
            } else {
                $file = $request->file('pdf_file');
                $event->update([
                    'file_path' => $file->store('homepage_events', 'public'),
                    'file_name' => $file->getClientOriginalName(),
                    'file_size' => $file->getSize(),
                    'updated_by' => Auth::id(),
                ]);
            }

            return redirect()
                ->route('admin.homepage-events.index')
                ->with('success', "PDF gift package uploaded for \"{$event->title}\".");
        }

        $validated = $request->validate([
            'title' => 'required|string|max:160',
            'theme' => 'required|string|in:' . implode(',', array_keys(HomepageEvent::THEMES)),
            'badge_label' => 'nullable|string|max:40',
            'teaser_title' => 'nullable|string|max:80',
            'teaser_text' => 'nullable|string|max:180',
            'description' => 'nullable|string|max:2000',
            'cta_label' => 'nullable|string|max:80',
            'starts_at' => 'required|date',
            'ends_at' => 'required|date|after_or_equal:starts_at',
            'pdf_file' => 'nullable|file|mimes:pdf|max:' . self::MAX_PDF_KB,
            'uploaded_pdf_token' => 'nullable|string|max:80',
        ]);

        $themeCfg = HomepageEvent::THEMES[$validated['theme']] ?? HomepageEvent::THEMES['general'];

        $data = [
            'title' => trim($validated['title']),
            'theme' => $validated['theme'],
            'badge_label' => trim((string) ($validated['badge_label'] ?? '')) ?: $themeCfg['default_badge'],
            'teaser_title' => trim((string) ($validated['teaser_title'] ?? '')) ?: $themeCfg['default_teaser_title'],
            'teaser_text' => trim((string) ($validated['teaser_text'] ?? '')) ?: $themeCfg['default_teaser_text'],
            'description' => trim((string) ($validated['description'] ?? '')) ?: $themeCfg['default_description'],
            'cta_label' => trim((string) ($validated['cta_label'] ?? '')) ?: $themeCfg['default_cta'],
            'starts_at' => $validated['starts_at'] ?? null,
            'ends_at' => $validated['ends_at'] ?? null,
            'updated_by' => Auth::id(),
        ];

        if ($request->boolean('remove_pdf')) {
            if ($event->file_path && Storage::disk('public')->exists($event->file_path)) {
                Storage::disk('public')->delete($event->file_path);
            }
            $data['file_path'] = null;
            $data['file_name'] = null;
            $data['file_size'] = null;
        }

        $chunkedFile = $this->consumeUploadedPdfToken($validated['uploaded_pdf_token'] ?? null);
        if ($chunkedFile) {
            if ($event->file_path && Storage::disk('public')->exists($event->file_path)) {
                Storage::disk('public')->delete($event->file_path);
            }
            $data['file_path'] = $chunkedFile['file_path'];
            $data['file_name'] = $chunkedFile['file_name'];
            $data['file_size'] = $chunkedFile['file_size'];
        } elseif ($request->hasFile('pdf_file')) {
            if ($event->file_path && Storage::disk('public')->exists($event->file_path)) {
                Storage::disk('public')->delete($event->file_path);
            }
            $file = $request->file('pdf_file');
            $data['file_path'] = $file->store('homepage_events', 'public');
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_size'] = $file->getSize();
        }

        $isActive = $request->boolean('is_active');
        if ($isActive) {
            $this->deactivateOverlappingEvents($validated['starts_at'], $validated['ends_at'], $event->id);
        }
        $data['is_active'] = $isActive;

        $event->update($data);

        return redirect()
            ->route('admin.homepage-events.index')
            ->with('success', "Homepage event \"{$event->title}\" has been updated.");
    }

    public function toggleActive(HomepageEvent $event)
    {
        $this->authorizeSuperAdmin();

        if ($event->is_active) {
            $event->update(['is_active' => false, 'updated_by' => Auth::id()]);
            $message = "Event \"{$event->title}\" has been hidden from the homepage.";
        } else {
            if ($event->isExpired()) {
                return redirect()
                    ->route('admin.homepage-events.index')
                    ->with('error', "Event \"{$event->title}\" has expired (" . $event->ends_at->format('M j, Y') . '). Extend its expiration end date in Edit before activating it on the homepage.');
            }
            if ($event->starts_at && $event->ends_at) {
                $this->deactivateOverlappingEvents(
                    $event->starts_at->format('Y-m-d'),
                    $event->ends_at->format('Y-m-d'),
                    $event->id
                );
            }
            $event->update(['is_active' => true, 'updated_by' => Auth::id()]);
            $message = $event->isScheduled()
                ? "Event \"{$event->title}\" is scheduled and will automatically go live on " . $event->starts_at->format('M j, Y') . '.'
                : "Event \"{$event->title}\" is now live on the homepage.";
        }

        return redirect()
            ->route('admin.homepage-events.index')
            ->with('success', $message);
    }

    public function preview(HomepageEvent $event)
    {
        $this->authorizeSuperAdmin();

        if (!$event->hasPdfFile()) {
            abort(404, 'PDF package not found for this event.');
        }

        return response()->file(Storage::disk('public')->path($event->file_path), [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $event->downloadFilename() . '"',
        ]);
    }

    public function destroy(HomepageEvent $event)
    {
        $this->authorizeSuperAdmin();

        $title = $event->title;
        if (Schema::hasTable('homepage_event_downloads')) {
            HomepageEventDownload::where('homepage_event_id', $event->id)->delete();
        }
        if ($event->file_path && Storage::disk('public')->exists($event->file_path)) {
            Storage::disk('public')->delete($event->file_path);
        }
        $event->delete();

        return redirect()
            ->route('admin.homepage-events.index')
            ->with('success', "Event \"{$title}\" has been deleted.");
    }

    public function uploadChunk(Request $request)
    {
        $this->authorizeSuperAdmin();

        $validated = $request->validate([
            'upload_id' => ['required', 'string', 'regex:/^[a-zA-Z0-9_-]{8,64}$/'],
            'chunk_index' => 'required|integer|min:0|max:25',
            'total_chunks' => 'required|integer|min:1|max:25',
            'file_name' => 'required|string|max:255',
            'total_size' => 'required|integer|min:1|max:' . self::MAX_PDF_BYTES,
            'chunk' => 'required|file|max:2048',
        ]);

        $fileName = basename(trim($validated['file_name']));
        if (strtolower((string) pathinfo($fileName, PATHINFO_EXTENSION)) !== 'pdf') {
            return response()->json(['message' => 'Only PDF (.pdf) files are allowed.'], 422);
        }

        $uploadId = $validated['upload_id'];
        $chunkIndex = (int) $validated['chunk_index'];
        $totalChunks = (int) $validated['total_chunks'];
        if ($chunkIndex >= $totalChunks) {
            return response()->json(['message' => 'Invalid chunk index.'], 422);
        }

        $tmpDir = storage_path('app/homepage_events_tmp');
        if (!File::isDirectory($tmpDir)) {
            File::makeDirectory($tmpDir, 0755, true);
        }

        $tmpPath = $tmpDir . DIRECTORY_SEPARATOR . $uploadId . '.part';
        $mode = $chunkIndex === 0 ? 'wb' : 'ab';
        $chunkContents = file_get_contents($request->file('chunk')->getRealPath());
        if ($chunkContents === false) {
            return response()->json(['message' => 'Could not read uploaded chunk.'], 422);
        }

        $existingSize = ($chunkIndex > 0 && is_file($tmpPath)) ? (int) filesize($tmpPath) : 0;
        if (($existingSize + strlen($chunkContents)) > self::MAX_PDF_BYTES) {
            if (is_file($tmpPath)) {
                @unlink($tmpPath);
            }
            return response()->json(['message' => 'PDF file exceeds the maximum allowed size of 20 MB.'], 422);
        }

        $handle = fopen($tmpPath, $mode);
        if ($handle === false) {
            return response()->json(['message' => 'Could not write temporary upload chunk.'], 500);
        }
        fwrite($handle, $chunkContents);
        fclose($handle);
        clearstatcache(true, $tmpPath);

        if ($chunkIndex < $totalChunks - 1) {
            return response()->json([
                'complete' => false,
                'chunk_index' => $chunkIndex,
            ]);
        }

        // Final chunk received — validate PDF magic header
        $headHandle = fopen($tmpPath, 'rb');
        $headerBytes = $headHandle ? fread($headHandle, 1024) : '';
        if ($headHandle) {
            fclose($headHandle);
        }
        if (strpos((string) $headerBytes, '%PDF-') === false) {
            @unlink($tmpPath);
            return response()->json(['message' => 'The uploaded file is not a valid PDF document.'], 422);
        }

        $finalSize = (int) filesize($tmpPath);
        if ($finalSize <= 0 || $finalSize > self::MAX_PDF_BYTES) {
            @unlink($tmpPath);
            return response()->json(['message' => 'PDF file must be between 1 byte and 20 MB.'], 422);
        }

        $destPath = 'homepage_events/' . Str::uuid()->toString() . '.pdf';
        $readStream = fopen($tmpPath, 'rb');
        Storage::disk('public')->put($destPath, $readStream);
        if (is_resource($readStream)) {
            fclose($readStream);
        }
        @unlink($tmpPath);

        $token = Str::random(40);
        Cache::put('homepage_event_upload:' . $token, [
            'user_id' => Auth::id(),
            'file_path' => $destPath,
            'file_name' => $fileName,
            'file_size' => $finalSize,
        ], now()->addMinutes(30));

        return response()->json([
            'complete' => true,
            'upload_token' => $token,
            'file_name' => $fileName,
            'file_size' => $finalSize,
        ]);
    }

    protected function consumeUploadedPdfToken(?string $token): ?array
    {
        if (!$token || trim($token) === '') {
            return null;
        }

        $cacheKey = 'homepage_event_upload:' . trim($token);
        $payload = Cache::pull($cacheKey);
        if (!is_array($payload)) {
            return null;
        }
        if ((int) ($payload['user_id'] ?? 0) !== (int) Auth::id()) {
            return null;
        }
        $path = $payload['file_path'] ?? '';
        if ($path === '' || !Storage::disk('public')->exists($path)) {
            return null;
        }

        return [
            'file_path' => $path,
            'file_name' => (string) ($payload['file_name'] ?? basename($path)),
            'file_size' => (int) ($payload['file_size'] ?? 0),
        ];
    }

    protected function deactivateOverlappingEvents(string $startsAt, string $endsAt, ?int $ignoreId = null): void
    {
        $query = HomepageEvent::where('is_active', true);

        if ($ignoreId !== null) {
            $query->where('id', '!=', $ignoreId);
        }

        $query->where(function ($q) use ($endsAt) {
            $q->whereNull('starts_at')->orWhereDate('starts_at', '<=', $endsAt);
        })->where(function ($q) use ($startsAt) {
            $q->whereNull('ends_at')->orWhereDate('ends_at', '>=', $startsAt);
        })->update(['is_active' => false]);
    }

    protected function authorizeSuperAdmin(): void
    {
        abort_unless(
            Auth::check() && Auth::user()->isSuperAdmin(),
            403,
            'Only the Main Super Admin can manage Homepage Events.'
        );
    }
}
