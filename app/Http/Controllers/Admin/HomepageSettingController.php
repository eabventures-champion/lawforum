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
        $settings = HomepageSetting::where('key', '!=', 'hero_bg_slides')
            ->orderBy('id', 'asc')
            ->get()
            ->groupBy('group');

        $heroSlides = self::getHeroSlides();

        return view('admin.homepage-settings.index', compact('settings', 'heroSlides'));
    }

    /**
     * Bulk update settings (including hero background slide images).
     */
    public function update(Request $request)
    {
        $request->validate([
            'hero_slide_files.*'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'new_hero_slide_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $allSettings = HomepageSetting::where('key', '!=', 'hero_bg_slides')->get();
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

        // Process Hero Background Slides
        if ($request->has('hero_slides_submitted')) {
            $destDir = public_path('images/hero');
            if (!is_dir($destDir)) {
                mkdir($destDir, 0755, true);
            }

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
                    $file->move($destDir, $filename);
                    $finalPath = 'images/hero/' . $filename;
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
                        $file->move($destDir, $filename);
                        $updatedSlides[] = [
                            'image' => 'images/hero/' . $filename,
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
}
