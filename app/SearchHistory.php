<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SearchHistory extends Model
{
    protected $table = 'search_histories';

    protected $fillable = [
        'user_id',
        'session_id',
        'search_text',
        'results_count',
        'category',
        'is_pinned',
        'ip_address',
        'searched_at',
    ];

    protected $dates = ['searched_at'];

    protected $casts = [
        'is_pinned' => 'boolean',
    ];

    /**
     * Human-readable labels for stored search category keys.
     */
    public static function categoryLabels(): array
    {
        return [
            'All' => 'All Collections',
            'Constitution_Ghana' => '1992 Constitution',
            'Pre_4th_Republic' => 'Existing Laws',
            '4th_Republic' => 'New Laws',
            'Case_Laws' => 'Case Laws',
            'Constitution_Others' => 'World Constitutions',
        ];
    }

    public function getCategoryLabelAttribute(): string
    {
        $key = trim((string) $this->category);
        if ($key === '' || strcasecmp($key, 'All') === 0) {
            return 'All Collections';
        }

        $labels = static::categoryLabels();
        if (isset($labels[$key])) {
            return $labels[$key];
        }

        return ucwords(str_replace('_', ' ', $key));
    }

    public function getReplayUrlAttribute(): string
    {
        $params = ['search_text' => $this->search_text];
        $category = trim((string) $this->category);
        if ($category !== '' && strcasecmp($category, 'All') !== 0) {
            $params['category'] = $category;
        }

        return url('main_home_search') . '?' . http_build_query($params);
    }

    /**
     * Relationship to User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope: get searches for the current user (authenticated or guest via session/IP)
     */
    public function scopeForCurrentUser($query)
    {
        if (auth()->check()) {
            return $query->where('user_id', auth()->id());
        }

        $sessionId = session()->getId();
        $ip = request()->ip();

        return $query->where(function ($q) use ($sessionId, $ip) {
            if (!empty($sessionId)) {
                $q->where('session_id', $sessionId);
            }
            if (!empty($ip)) {
                $q->orWhere(function ($sub) use ($ip) {
                    $sub->whereNull('user_id')->where('ip_address', $ip);
                });
            }
        });
    }
}
