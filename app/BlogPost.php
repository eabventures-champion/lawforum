<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class BlogPost extends Model
{
    protected $table = 'blog_posts';

    const STATUS_DRAFT = 'draft';
    const STATUS_PUBLISHED = 'published';
    const STATUS_HIDDEN = 'hidden';

    /** Directory (relative to /public) where blog images are stored. */
    const UPLOAD_DIR = 'uploads/blog';

    protected $fillable = [
        'user_id', 'blog_category_id', 'title', 'slug', 'excerpt', 'content', 'cover_image', 'tags',
        'status', 'show_ads', 'ads_confirmed_at', 'is_featured', 'meta_title', 'meta_description',
        'reading_time', 'views_count', 'published_at',
    ];

    protected $casts = [
        'tags'             => 'array',
        'show_ads'         => 'boolean',
        'is_featured'      => 'boolean',
        'ads_confirmed_at' => 'datetime',
        'published_at'     => 'datetime',
        'reading_time'     => 'integer',
        'views_count'      => 'integer',
    ];

    /* ------------------------------------------------------------------
     | Relationships
     * ------------------------------------------------------------------ */

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category()
    {
        return $this->belongsTo(BlogCategory::class, 'blog_category_id');
    }

    /* ------------------------------------------------------------------
     | Scopes
     * ------------------------------------------------------------------ */

    /** Posts that are publicly visible right now (published & not scheduled for the future). */
    public function scopeLive($query)
    {
        return $query->where('status', self::STATUS_PUBLISHED)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function scopeSearch($query, $term)
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $query;
        }
        return $query->where(function ($q) use ($term) {
            $q->where('title', 'like', "%{$term}%")
              ->orWhere('excerpt', 'like', "%{$term}%")
              ->orWhere('tags', 'like', "%{$term}%");
        });
    }

    /* ------------------------------------------------------------------
     | State helpers
     * ------------------------------------------------------------------ */

    public function isLive(): bool
    {
        return $this->status === self::STATUS_PUBLISHED && $this->published_at && $this->published_at->lte(now());
    }

    public function isScheduled(): bool
    {
        return $this->status === self::STATUS_PUBLISHED && $this->published_at && $this->published_at->isFuture();
    }

    public function isHidden(): bool
    {
        return $this->status === self::STATUS_HIDDEN;
    }

    public function getStatusLabelAttribute(): string
    {
        if ($this->isHidden()) {
            return 'Hidden';
        }
        if ($this->isScheduled()) {
            return 'Scheduled';
        }
        if ($this->isLive()) {
            return 'Published';
        }
        return 'Draft';
    }

    public function getStatusColorAttribute(): string
    {
        switch ($this->status_label) {
            case 'Published': return '#10b981';
            case 'Scheduled': return '#3b82f6';
            case 'Hidden':    return '#ef4444';
            default:          return '#f59e0b';
        }
    }

    /** Can the given user manage (edit/delete) this post? */
    public function canBeManagedBy($user): bool
    {
        if (!$user) {
            return false;
        }
        return $user->isAdmin() || (int) $this->user_id === (int) $user->id;
    }

    /* ------------------------------------------------------------------
     | Presentation helpers
     * ------------------------------------------------------------------ */

    public function getCoverUrlAttribute(): ?string
    {
        if (!$this->cover_image) {
            return null;
        }
        if (Str::startsWith($this->cover_image, ['http://', 'https://'])) {
            return $this->cover_image;
        }
        return asset($this->cover_image);
    }

    public function getUrlAttribute(): string
    {
        return url('/blog/' . $this->slug);
    }

    public function getTagListAttribute(): array
    {
        return is_array($this->tags) ? array_values(array_filter($this->tags)) : [];
    }

    public function getAuthorNameAttribute(): string
    {
        $author = $this->author;
        if (!$author) {
            return 'Legals Forum';
        }
        return trim(($author->name ?? '') . ' ' . ($author->lname ?? '')) ?: 'Legals Forum Member';
    }

    public function getAuthorRoleAttribute(): string
    {
        return static::roleLabelFor($this->author);
    }

    public static function roleLabelFor($user): string
    {
        if (!$user) {
            return 'Contributor';
        }
        if ($user->isAdmin()) {
            return 'Editorial Team';
        }
        switch (strtolower($user->user_type ?? '')) {
            case 'lawyer':     return 'Lawyer';
            case 'student':    return 'Law Student';
            case 'researcher': return 'Researcher';
            default:           return 'Contributor';
        }
    }

    public static function roleColorFor(string $label): string
    {
        switch ($label) {
            case 'Editorial Team': return '#3b82f6';
            case 'Lawyer':         return '#f59e0b';
            case 'Law Student':    return '#10b981';
            case 'Researcher':     return '#8b5cf6';
            default:               return '#94a3b8';
        }
    }

    /* ------------------------------------------------------------------
     | Static utilities
     * ------------------------------------------------------------------ */

    public static function uniqueSlug(string $title, $ignoreId = null): string
    {
        $base = Str::limit(Str::slug($title), 120, '') ?: 'post';
        $slug = $base;
        $i = 2;
        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }

    public static function plainText(?string $html): string
    {
        $text = html_entity_decode(strip_tags(str_replace(['</p>', '<br>', '<br/>', '<br />'], ' ', (string) $html)), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return trim(preg_replace('/\s+/u', ' ', $text));
    }

    public static function estimateReadingTime(?string $html): int
    {
        $words = str_word_count(static::plainText($html));
        return max(1, (int) ceil($words / 200));
    }
}
