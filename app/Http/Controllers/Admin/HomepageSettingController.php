<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\HomepageSetting;
use Illuminate\Http\Request;

class HomepageSettingController extends Controller
{
    /**
     * Default hero background slides.
     */
    public static function defaultHeroSlides(): array
    {
        return [
            ['image' => 'images/hero/hero-library.jpg', 'label' => 'Law Library'],
            ['image' => 'images/hero/hero-courtroom.jpg', 'label' => 'Courtroom'],
            ['image' => 'images/hero/hero-chambers.jpg', 'label' => 'Legal Chambers'],
        ];
    }

    /**
     * Load configured hero background slides from homepage_settings.
     */
    public static function getHeroSlides(): array
    {
        $raw = HomepageSetting::where('key', 'hero_bg_slides')->value('value');
        if ($raw) {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                return array_values(array_filter($decoded, function ($item) {
                    return is_array($item) && !empty($item['image']);
                }));
            }
        }
        return self::defaultHeroSlides();
    }

    /**
     * Display the settings form.
     */
    public function index()
    {
        HomepageSetting::firstOrCreate(
            ['key' => 'slide_1_news_visible'],
            [
                'group' => 'slide_1',
                'label' => 'Show Legal News Card on Homepage',
                'type'  => 'boolean',
                'value' => '0',
            ]
        );

        $settings = HomepageSetting::whereNotIn('key', ['hero_bg_slides', 'header_logo_style'])
            ->orderBy('id', 'asc')
            ->get()
            ->groupBy('group');

        $heroSlides = self::getHeroSlides();
        $headerLogoStyle = homepage_setting('header_logo_style', 'gavel') ?: 'gavel';

        return view('admin.homepage-settings.index', compact('settings', 'heroSlides', 'headerLogoStyle'));
    }

    /**
     * Bulk update settings (including hero background slide images).
     */
    public function update(Request $request)
    {
        $request->validate([
            'hero_slide_files.*'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'new_hero_slide_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'header_logo_style'     => 'nullable|in:gavel,logo',
        ]);

        HomepageSetting::firstOrCreate(
            ['key' => 'slide_1_news_visible'],
            [
                'group' => 'slide_1',
                'label' => 'Show Legal News Card on Homepage',
                'type'  => 'boolean',
                'value' => '0',
            ]
        );

        $allSettings = HomepageSetting::whereNotIn('key', ['hero_bg_slides', 'header_logo_style'])->get();
        $submittedSettings = $request->input('settings', []);

        foreach ($allSettings as $setting) {
            if ($setting->type === 'boolean') {
                // If a boolean/checkbox is unchecked, it won't be sent in the request, so we default to 0
                $value = isset($submittedSettings[$setting->key]) ? '1' : '0';
            } else {
                $value = $submittedSettings[$setting->key] ?? '';
            }

            $setting->update([
                'value' => $value,
            ]);
        }

        // Save Header Brand Icon Choice (Gavel Animation vs Balance Scale Logo)
        if ($request->filled('header_logo_style')) {
            HomepageSetting::updateOrCreate(
                ['key' => 'header_logo_style'],
                [
                    'group' => 'slide_0',
                    'label' => 'Header Brand Icon',
                    'type'  => 'text',
                    'value' => $request->input('header_logo_style'),
                ]
            );
        }

        // Process Hero Background Slides
        if ($request->has('hero_slides_submitted')) {
            $existingPaths  = $request->input('hero_slide_existing', []);
            $existingLabels = $request->input('hero_slide_labels', []);
            $removedFlags   = $request->input('hero_slide_remove', []);
            $replaceFiles   = $request->file('hero_slide_files', []);

            $updatedSlides = [];

            foreach ($existingPaths as $idx => $path) {
                if (!empty($removedFlags[$idx])) {
                    continue;
                }

                $finalPath = trim((string) $path);
                if (isset($replaceFiles[$idx]) && $replaceFiles[$idx]->isValid()) {
                    $file = $replaceFiles[$idx];
                    $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
                    $filename = 'hero-' . time() . '-' . $idx . '-' . uniqid() . '.' . $ext;
                    $finalPath = $this->storeHeroImage($file, $filename);
                }

                if ($finalPath !== '') {
                    $updatedSlides[] = [
                        'image' => $finalPath,
                        'label' => trim((string) ($existingLabels[$idx] ?? 'Hero Slide')),
                    ];
                }
            }

            // Append newly uploaded slides
            $newFiles  = $request->file('new_hero_slide_images', []);
            $newLabels = $request->input('new_hero_slide_labels', []);
            if (is_array($newFiles)) {
                foreach ($newFiles as $nIdx => $file) {
                    if ($file && $file->isValid()) {
                        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
                        $filename = 'hero-' . time() . '-new-' . $nIdx . '-' . uniqid() . '.' . $ext;
                        $updatedSlides[] = [
                            'image' => $this->storeHeroImage($file, $filename),
                            'label' => trim((string) ($newLabels[$nIdx] ?? 'Hero Slide')),
                        ];
                    }
                }
            }

            HomepageSetting::updateOrCreate(
                ['key' => 'hero_bg_slides'],
                [
                    'group' => 'slide_0',
                    'label' => 'Hero Background Slides',
                    'type'  => 'json',
                    'value' => json_encode(array_values($updatedSlides)),
                ]
            );
        }

        return redirect()->route('admin.homepage-settings.index')->with('success', 'Homepage settings and hero slide images updated successfully.');
    }

    /**
     * Save an uploaded hero slide image to public/images/hero (and mirror to DOCUMENT_ROOT if separate, e.g. Hostinger public_html).
     */
    protected function storeHeroImage($file, string $filename): string
    {
        $destDir = public_path('images/hero');
        if (!is_dir($destDir)) {
            @mkdir($destDir, 0755, true);
        }

        $file->move($destDir, $filename);
        $savedPath = $destDir . DIRECTORY_SEPARATOR . $filename;
        @chmod($savedPath, 0644);

        // Mirror into webroot (e.g. Hostinger public_html/images/hero) when DOCUMENT_ROOT differs from public_path()
        try {
            $docRoot = !empty($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;
            $pubRoot = realpath(public_path());
            if ($docRoot && $pubRoot && $docRoot !== $pubRoot) {
                $webHeroDir = $docRoot . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR . 'hero';
                if (!is_dir($webHeroDir)) {
                    @mkdir($webHeroDir, 0755, true);
                }
                if (is_dir($webHeroDir) && is_writable($webHeroDir)) {
                    $webFile = $webHeroDir . DIRECTORY_SEPARATOR . $filename;
                    if (@copy($savedPath, $webFile)) {
                        @chmod($webFile, 0644);
                    }
                }
            }
        } catch (\Throwable $e) {
            // Fallback route /images/hero/{filename} will still serve from public_path()
        }

        return 'images/hero/' . $filename;
    }

    /**
     * Serve hero slide images directly from public/images/hero when the web server's document root
     * is separate from Laravel's public/ directory (e.g. Hostinger public_html).
     */
    public function serveHeroImage(string $filename)
    {
        $safeName = basename($filename);
        $ext = strtolower(pathinfo($safeName, PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
            abort(404);
        }

        $candidates = [
            public_path('images/hero/' . $safeName),
            storage_path('app/public/hero/' . $safeName),
        ];

        if (!empty($_SERVER['DOCUMENT_ROOT'])) {
            $candidates[] = rtrim($_SERVER['DOCUMENT_ROOT'], '/\\') . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR . 'hero' . DIRECTORY_SEPARATOR . $safeName;
        }

        foreach ($candidates as $path) {
            if ($path && is_file($path) && is_readable($path)) {
                return response()->file($path, [
                    'Cache-Control' => 'public, max-age=31536000',
                ]);
            }
        }

        abort(404);
    }
}
