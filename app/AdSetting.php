<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AdSetting extends Model
{
    protected $table = 'ad_settings';

    protected $fillable = [
        'key',
        'value',
    ];

    /**
     * Get a setting by key with an optional default.
     */
    public static function get(string $key, $default = null)
    {
        $setting = static::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    /**
     * Set/update a setting value by key.
     */
    public static function set(string $key, $value)
    {
        return static::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }

    /**
     * Get rotation duration in seconds per ad (set by admin).
     */
    public static function getDisplaySeconds(): int
    {
        $val = (int) static::get('ad_display_seconds', 8);
        return $val > 0 ? $val : 8;
    }
}
