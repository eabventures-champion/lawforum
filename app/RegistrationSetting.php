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

    public static function getSystemMode()
    {
        return self::get('system_mode', 'standard');
    }

    public static function isResearcherEventMode()
    {
        return self::getSystemMode() === 'researcher_event';
    }
}
