<?php

if (!function_exists('setting')) {
    /**
     * Get Voyager setting fallback or config value.
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    function setting($key, $default = null) {
        if ($key === 'site.title') {
            return config('app.name', 'Legals Forum');
        }
        return $default;
    }
}

if (!function_exists('homepage_setting')) {
    /**
     * Get homepage setting value.
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    function homepage_setting($key, $default = null) {
        try {
            $setting = \App\HomepageSetting::where('key', $key)->first();
            if ($setting) {
                if ($setting->type === 'boolean') {
                    return (bool) $setting->value;
                }
                return $setting->value;
            }
        } catch (\Exception $e) {
            // Fallback
        }
        return $default;
    }
}

if (!function_exists('maintenance_setting')) {
    /**
     * Get maintenance setting value.
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    function maintenance_setting($key, $default = null) {
        try {
            $setting = \App\MaintenanceSetting::where('key', $key)->first();
            if ($setting) {
                if ($setting->type === 'boolean') {
                    return (bool) $setting->value;
                }
                if ($setting->type === 'json') {
                    return json_decode($setting->value, true) ?: $default;
                }
                return $setting->value;
            }
        } catch (\Exception $e) {
            // Fallback if table doesn't exist yet
        }
        return $default;
    }
}

if (!function_exists('registration_setting')) {
    /**
     * Get registration setting value.
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    function registration_setting($key, $default = null) {
        try {
            return \App\RegistrationSetting::get($key, $default);
        } catch (\Exception $e) {
            // Fallback if table doesn't exist yet
        }
        return $default;
    }
}

if (!function_exists('system_mode')) {
    /**
     * Get system operating mode ('standard' or 'researcher_event').
     *
     * @return string
     */
    function system_mode() {
        return registration_setting('system_mode', 'standard') ?: 'standard';
    }
}

if (!function_exists('is_researcher_event_mode')) {
    /**
     * Check if Researcher Event Mode is active.
     *
     * @return bool
     */
    function is_researcher_event_mode() {
        return system_mode() === 'researcher_event';
    }
}
