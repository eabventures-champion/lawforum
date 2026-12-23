<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class RegistrationSetting extends Model
{
    protected $table = 'registration_settings';

    protected $fillable = [
        'key',
        'value',
    ];

    public const FOOTER_CONTACT_VISIBLE_KEY = 'footer_contact_us_visible';
    public const FOOTER_CONTACT_PHONE_KEY = 'footer_contact_phone';

    public static function get($key, $default = null)
    {
        $setting = self::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    public static function set($key, $value)
    {
        return self::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }

    public static function isFooterContactVisible(): bool
    {
        try {
            $val = self::get(self::FOOTER_CONTACT_VISIBLE_KEY, '0');
            return in_array(strtolower(trim((string) $val)), ['1', 'true', 'yes', 'on'], true);
        } catch (\Throwable $e) {
            return false;
        }
    }

    public static function getFooterContactPhone(): string
    {
        try {
            return trim((string) self::get(self::FOOTER_CONTACT_PHONE_KEY, ''));
        } catch (\Throwable $e) {
            return '';
        }
    }

    public static function getFooterContactTelHref(): string
    {
        $phone = self::getFooterContactPhone();
        return (string) preg_replace('/(?!^\+)[^\d]/', '', $phone);
    }

    public static function shouldDisplayFooterContact(): bool
    {
        return self::isFooterContactVisible() && self::getFooterContactTelHref() !== '';
    }

    public static function getSystemMode()
    {
        return self::get('system_mode', 'standard');
    }

    public static function isResearcherEventMode()
    {
        return self::getSystemMode() === 'researcher_event';
    }
}
