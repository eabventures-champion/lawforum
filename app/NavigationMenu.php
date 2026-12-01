<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class NavigationMenu extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'navigation_menus';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'title',
        'slug',
        'url',
        'order',
        'is_active',
        'is_dropdown',
        'parent_id',
        'custom_content'
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'is_active' => 'boolean',
        'is_dropdown' => 'boolean',
        'order' => 'integer',
        'parent_id' => 'integer'
    ];

    /**
     * Normalize absolute internal/legacy domain URLs (e.g. https://legalsforum.com/judgement/Ghana)
     * to relative paths so navigation always stays on the current host and preserves the user session.
     */
    public function getUrlAttribute($value)
    {
        if (empty($value) || !is_string($value)) {
            return $value;
        }

        $trimmed = trim($value);
        if (preg_match('/^https?:\/\//i', $trimmed)) {
            $parsed = parse_url($trimmed);
            $host = strtolower($parsed['host'] ?? '');
            $internalHosts = [
                'legalsforum.com',
                'www.legalsforum.com',
                'lawsghana.com',
                'www.lawsghana.com',
                'localhost',
                '127.0.0.1',
            ];

            $appHost = strtolower(parse_url(config('app.url', ''), PHP_URL_HOST) ?? '');
            if ($appHost !== '') {
                $internalHosts[] = $appHost;
            }

            if (in_array($host, $internalHosts, true)) {
                $path = $parsed['path'] ?? '/';
                if ($path === '') {
                    $path = '/';
                }
                $query = isset($parsed['query']) ? '?' . $parsed['query'] : '';
                $fragment = isset($parsed['fragment']) ? '#' . $parsed['fragment'] : '';
                return $path . $query . $fragment;
            }
        }

        return $value;
    }

    /**
     * Get the parent menu item.
     */
    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    /**
     * Get the sub-menu items (children).
     */
    public function children()
    {
        return $this->hasMany(self::class, 'parent_id');
    }
}
