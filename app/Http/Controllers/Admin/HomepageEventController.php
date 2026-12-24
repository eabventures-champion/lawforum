<?php

namespace App\Http\Controllers\Admin;

use App\HomepageEvent;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class HomepageEventController extends Controller
{
    public function index()
    {
        $this->authorizeSuperAdmin();

        $hasTable = Schema::hasTable('homepage_events');
        $events = $hasTable
            ? HomepageEvent::orderByDesc('is_active')->orderByDesc('updated_at')->get()
            : collect();

        $activeEvent = $events->firstWhere('is_active', true);
        $totalEvents = $events->count();
        $totalDownloads = (int) $events->sum('downloads_count');

        return view('admin.homepage_events.index', [
            'hasTable' => $hasTable,
            'events' => $events,
            'activeEvent' => $activeEvent,
            'totalEvents' => $totalEvents,
            'totalDownloads' => $totalDownloads,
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
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
            'pdf_file' => 'nullable|file|mimes:pdf|max:51200',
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
        if ($request->hasFile('pdf_file')) {
            $file = $request->file('pdf_file');
            $filePath = $file->store('homepage_events', 'public');
            $fileName = $file->getClientOriginalName();
            $fileSize = $file->getSize();
        }

        $isActive = $request->boolean('is_active');
        if ($isActive) {
            HomepageEvent::where('is_active', true)->update(['is_active' => false]);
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

        return redirect()
            ->route('admin.homepage-events.index')
            ->with('success', "Homepage event \"{$event->title}\" has been created" . ($isActive ? ' and activated on the homepage.' : '.'));
    }

    public function update(Request $request, HomepageEvent $event)
    {
        $this->authorizeSuperAdmin();

        $quickUploadOnly = $request->boolean('quick_pdf_upload');

        if ($quickUploadOnly) {
            $request->validate([
                'pdf_file' => 'required|file|mimes:pdf|max:51200',
            ]);

            if ($event->file_path && Storage::disk('public')->exists($event->file_path)) {
                Storage::disk('public')->delete($event->file_path);
            }

            $file = $request->file('pdf_file');
            $event->update([
                'file_path' => $file->store('homepage_events', 'public'),
                'file_name' => $file->getClientOriginalName(),
                'file_size' => $file->getSize(),
                'updated_by' => Auth::id(),
            ]);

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
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
            'pdf_file' => 'nullable|file|mimes:pdf|max:51200',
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

        if ($request->hasFile('pdf_file')) {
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
            HomepageEvent::where('id', '!=', $event->id)->where('is_active', true)->update(['is_active' => false]);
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
            HomepageEvent::where('id', '!=', $event->id)->where('is_active', true)->update(['is_active' => false]);
            $event->update(['is_active' => true, 'updated_by' => Auth::id()]);
            $message = "Event \"{$event->title}\" is now active on the homepage.";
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
        if ($event->file_path && Storage::disk('public')->exists($event->file_path)) {
            Storage::disk('public')->delete($event->file_path);
        }
        $event->delete();

        return redirect()
            ->route('admin.homepage-events.index')
            ->with('success', "Event \"{$title}\" has been deleted.");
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
