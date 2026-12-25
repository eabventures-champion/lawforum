<?php

namespace App\Services;

use App\RegistrationSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class SeoSettings
{
    public const DEFAULTS = [
        'seo_open_corpus_indexing' => '1',
        'seo_site_name' => 'Legals Forum',
        'seo_default_title' => "Legals Forum — Ghana's Premier Legal Research Platform | 1992 Constitution, Laws & Case Law",
        'seo_default_description' => "Search and read Ghana's 1992 Constitution, 10,000+ Acts of Parliament, Pre-1992 legislation, and 5,000+ Supreme Court, Court of Appeal & High Court judgments on Legals Forum.",
        'seo_default_keywords' => 'Ghana laws, 1992 Constitution of Ghana, Ghana Acts of Parliament, Ghana case law, Supreme Court of Ghana judgments, Pre-1992 legislation Ghana, legal research Ghana, Legals Forum',
        'seo_default_og_image' => '/logo/legalsforumtagline.jpg',
        'seo_twitter_handle' => '',
        'seo_google_verification' => '',
        'seo_bing_verification' => '',
        'seo_ga4_measurement_id' => '',
        'seo_indexnow_key' => '',
        'seo_canonical_base_url' => '',
    ];

    /**
     * In-request cache of loaded settings.
     *
     * @var array<string, string>|null
     */
    protected static ?array $cache = null;

    /**
     * Whether the backing table exists in the current connection.
     */
    protected static ?bool $tableExists = null;

    public static function get(string $key, ?string $default = null): string
    {
        $fallback = $default !== null ? $default : (self::DEFAULTS[$key] ?? '');

        self::loadCache();

        if (self::$cache !== null && array_key_exists($key, self::$cache)) {
            $val = (string) self::$cache[$key];
            return $val === '' && $key === 'seo_site_name' ? $fallback : $val;
        }

        return $fallback;
    }

    public static function set(string $key, $value): void
    {
        $strValue = $value === null ? '' : trim((string) $value);

        try {
            if (Schema::hasTable('registration_settings')) {
                RegistrationSetting::set($key, $strValue);
                self::$tableExists = true;
            }
        } catch (\Throwable $e) {
            // Silently ignore if DB is unavailable
        }

        if (self::$cache !== null) {
            self::$cache[$key] = $strValue;
        }
    }

    /**
     * Return all SEO settings merged with defaults.
     *
     * @return array<string, string>
     */
    public static function all(): array
    {
        $result = self::DEFAULTS;
        foreach (array_keys(self::DEFAULTS) as $key) {
            $result[$key] = self::get($key);
        }

        return $result;
    }

    public static function isOpenCorpusIndexingEnabled(): bool
    {
        $val = strtolower(trim(self::get('seo_open_corpus_indexing', '1')));

        return in_array($val, ['1', 'true', 'yes', 'on'], true);
    }

    public static function ga4MeasurementId(): string
    {
        $id = strtoupper(trim(self::get('seo_ga4_measurement_id', '')));

        return preg_match('/^G-[A-Z0-9]+$/', $id) ? $id : '';
    }

    public static function indexNowKey(): string
    {
        $key = trim(self::get('seo_indexnow_key', ''));

        return preg_match('/^[A-Za-z0-9\-]{8,128}$/', $key) ? $key : '';
    }

    public static function baseUrl(?Request $request = null): string
    {
        $configured = rtrim(trim(self::get('seo_canonical_base_url', '')), '/');
        if ($configured !== '' && preg_match('#^https?://[A-Za-z0-9.\-:\[\]]+#i', $configured)) {
            return $configured;
        }

        if (app()->environment('production')) {
            $appUrl = rtrim(trim((string) config('app.url', '')), '/');
            if ($appUrl !== '' && stripos($appUrl, 'localhost') === false && stripos($appUrl, '127.0.0.1') === false) {
                return preg_replace('#^http://#i', 'https://', $appUrl);
            }

            return 'https://legalsforum.com';
        }

        if ($request !== null) {
            $schemeHost = rtrim($request->getSchemeAndHttpHost(), '/');
            if ($schemeHost !== '') {
                return $schemeHost;
            }
        }

        $appUrl = rtrim(trim((string) config('app.url', 'https://legalsforum.com')), '/');

        return $appUrl !== '' ? $appUrl : 'https://legalsforum.com';
    }

    public static function absoluteUrl(string $pathOrUrl, ?Request $request = null): string
    {
        $trimmed = trim($pathOrUrl);
        if ($trimmed === '') {
            return self::baseUrl($request);
        }

        if (preg_match('#^https?://#i', $trimmed)) {
            return $trimmed;
        }

        return self::baseUrl($request) . '/' . ltrim($trimmed, '/');
    }

    public static function clearCache(): void
    {
        self::$cache = null;
        self::$tableExists = null;
    }

    protected static function loadCache(): void
    {
        if (self::$cache !== null) {
            return;
        }

        self::$cache = [];

        try {
            if (self::$tableExists === null) {
                self::$tableExists = Schema::hasTable('registration_settings');
            }
            if (!self::$tableExists) {
                return;
            }

            $rows = RegistrationSetting::whereIn('key', array_keys(self::DEFAULTS))->get(['key', 'value']);
            foreach ($rows as $row) {
                self::$cache[$row->key] = $row->value === null ? '' : (string) $row->value;
            }
        } catch (\Throwable $e) {
            self::$cache = [];
        }
    }
}
