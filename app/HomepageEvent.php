<?php

namespace App;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class HomepageEvent extends Model
{
    protected $table = 'homepage_events';

    protected $fillable = [
        'slug',
        'title',
        'theme',
        'badge_label',
        'teaser_title',
        'teaser_text',
        'description',
        'cta_label',
        'file_path',
        'file_name',
        'file_size',
        'downloads_count',
        'is_active',
        'starts_at',
        'ends_at',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'downloads_count' => 'integer',
        'file_size' => 'integer',
        'starts_at' => 'date',
        'ends_at' => 'date',
    ];

    public const THEMES = [
        'christmas' => [
            'name' => 'Christmas',
            'kicker' => 'Christmas Special · Free Package',
            'default_title' => 'Christmas Gift Package',
            'default_badge' => 'FREE GIFT',
            'default_teaser_title' => 'Merry Christmas!',
            'default_teaser_text' => 'Unwrap your free Christmas legal package!',
            'default_description' => 'Celebrate the festive season with a complimentary legal reference package curated specially by Legals Forum. Click below to download your free PDF gift instantly.',
            'default_cta' => 'Download Free Gift (PDF)',
            'gradient' => 'linear-gradient(135deg, #dc2626 0%, #991b1b 55%, #14532d 100%)',
            'hero_gradient' => 'linear-gradient(135deg, #7f1d1d 0%, #991b1b 42%, #14532d 100%)',
            'cta_gradient' => 'linear-gradient(135deg, #dc2626 0%, #b91c1c 100%)',
            'accent' => '#f59e0b',
            'accent_soft' => '#fde68a',
            'halo' => 'rgba(245, 158, 11, 0.7)',
            'border' => 'rgba(251, 191, 36, 0.55)',
            'icon' => 'fa-solid fa-gift',
        ],
        'new_year' => [
            'name' => 'New Year',
            'kicker' => 'Happy New Year · Free Package',
            'default_title' => 'New Year Legal Starter Kit',
            'default_badge' => 'NEW YEAR',
            'default_teaser_title' => 'Happy New Year!',
            'default_teaser_text' => 'Claim your free New Year legal guide!',
            'default_description' => 'Start the year prepared with a complimentary legal toolkit from Legals Forum. Download your free PDF package below.',
            'default_cta' => 'Download Free Guide (PDF)',
            'gradient' => 'linear-gradient(135deg, #1e3a8a 0%, #4f46e5 55%, #b45309 100%)',
            'hero_gradient' => 'linear-gradient(135deg, #0f172a 0%, #312e81 55%, #92400e 100%)',
            'cta_gradient' => 'linear-gradient(135deg, #f59e0b 0%, #d97706 100%)',
            'accent' => '#fbbf24',
            'accent_soft' => '#fef08a',
            'halo' => 'rgba(251, 191, 36, 0.7)',
            'border' => 'rgba(251, 191, 36, 0.55)',
            'icon' => 'fa-solid fa-champagne-glasses',
        ],
        'easter' => [
            'name' => 'Easter',
            'kicker' => 'Easter Special · Free Package',
            'default_title' => 'Easter Legal Gift Bundle',
            'default_badge' => 'EASTER GIFT',
            'default_teaser_title' => 'Happy Easter!',
            'default_teaser_text' => 'Open your free Easter legal resource pack!',
            'default_description' => 'Enjoy the Easter season with a complimentary legal reference bundle from Legals Forum. Download your free PDF gift now.',
            'default_cta' => 'Download Easter Pack (PDF)',
            'gradient' => 'linear-gradient(135deg, #9333ea 0%, #db2777 55%, #f59e0b 100%)',
            'hero_gradient' => 'linear-gradient(135deg, #581c87 0%, #9d174d 55%, #b45309 100%)',
            'cta_gradient' => 'linear-gradient(135deg, #a855f7 0%, #db2777 100%)',
            'accent' => '#f9a8d4',
            'accent_soft' => '#fce7f3',
            'halo' => 'rgba(244, 114, 182, 0.65)',
            'border' => 'rgba(249, 168, 212, 0.6)',
            'icon' => 'fa-solid fa-egg',
        ],
        'independence' => [
            'name' => 'Independence Day',
            'kicker' => 'Independence Special · Free Package',
            'default_title' => 'Independence Day Legal Pack',
            'default_badge' => 'FREE PACK',
            'default_teaser_title' => 'Happy Independence Day!',
            'default_teaser_text' => 'Download our free Ghana legal pack!',
            'default_description' => 'Celebrate freedom and the rule of law with a complimentary Ghana legal reference package from Legals Forum.',
            'default_cta' => 'Download Free Pack (PDF)',
            'gradient' => 'linear-gradient(135deg, #dc2626 0%, #eab308 50%, #15803d 100%)',
            'hero_gradient' => 'linear-gradient(135deg, #991b1b 0%, #a16207 50%, #14532d 100%)',
            'cta_gradient' => 'linear-gradient(135deg, #16a34a 0%, #15803d 100%)',
            'accent' => '#facc15',
            'accent_soft' => '#fef08a',
            'halo' => 'rgba(250, 204, 21, 0.7)',
            'border' => 'rgba(250, 204, 21, 0.6)',
            'icon' => 'fa-solid fa-star',
        ],
        'general' => [
            'name' => 'General Event',
            'kicker' => 'Special Event · Free Package',
            'default_title' => 'Special Event Gift Package',
            'default_badge' => 'FREE GIFT',
            'default_teaser_title' => 'Special Gift!',
            'default_teaser_text' => 'Click to download your free PDF package!',
            'default_description' => 'Enjoy this complimentary legal PDF package from Legals Forum. Click the button below to download instantly.',
            'default_cta' => 'Download Free Package (PDF)',
            'gradient' => 'linear-gradient(135deg, #0ea5e9 0%, #0d9488 100%)',
            'hero_gradient' => 'linear-gradient(135deg, #0f172a 0%, #0e7490 55%, #065f46 100%)',
            'cta_gradient' => 'linear-gradient(135deg, #0891b2 0%, #0d9488 100%)',
            'accent' => '#38bdf8',
            'accent_soft' => '#bae6fd',
            'halo' => 'rgba(56, 189, 248, 0.65)',
            'border' => 'rgba(125, 211, 252, 0.55)',
            'icon' => 'fa-solid fa-gift',
        ],
    ];

    public function downloads()
    {
        return $this->hasMany(HomepageEventDownload::class, 'homepage_event_id');
    }

    public function setStartsAtAttribute($value): void
    {
        $this->attributes['starts_at'] = $value ? Carbon::parse($value)->format('Y-m-d') : null;
    }

    public function setEndsAtAttribute($value): void
    {
        $this->attributes['ends_at'] = $value ? Carbon::parse($value)->format('Y-m-d') : null;
    }

    public function themeConfig(): array
    {
        return self::THEMES[$this->theme] ?? self::THEMES['general'];
    }

    public function hasPdfFile(): bool
    {
        return !empty($this->file_path) && Storage::disk('public')->exists($this->file_path);
    }

    public function formattedFileSize(): string
    {
        $bytes = (int) ($this->file_size ?? 0);
        if ($bytes <= 0) {
            return '';
        }
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 1) . ' KB';
        }

        return $bytes . ' B';
    }

    public function downloadFilename(): string
    {
        $base = $this->file_name ? pathinfo($this->file_name, PATHINFO_FILENAME) : $this->slug;
        $safe = Str::slug($base, '-');
        if ($safe === '') {
            $safe = 'legals-forum-event-package';
        }

        return $safe . '.pdf';
    }

    public function isWithinSchedule(): bool
    {
        return !$this->isScheduled() && !$this->isExpired();
    }

    public function isExpired(): bool
    {
        if (!$this->ends_at) {
            return false;
        }

        return Carbon::parse($this->ends_at)->startOfDay()->lt(Carbon::today());
    }

    public function isScheduled(): bool
    {
        if (!$this->starts_at) {
            return false;
        }

        return Carbon::parse($this->starts_at)->startOfDay()->gt(Carbon::today());
    }

    public function isLiveNow(): bool
    {
        return (bool) $this->is_active && $this->isWithinSchedule();
    }

    public function daysRemaining(): ?int
    {
        if (!$this->ends_at || $this->isExpired()) {
            return null;
        }

        return (int) Carbon::today()->diffInDays(Carbon::parse($this->ends_at)->startOfDay(), false);
    }

    public function daysUntilStart(): ?int
    {
        if (!$this->isScheduled()) {
            return null;
        }

        return (int) Carbon::today()->diffInDays(Carbon::parse($this->starts_at)->startOfDay(), false);
    }

    public function durationSummary(): string
    {
        if ($this->isExpired()) {
            return 'Expired ' . Carbon::parse($this->ends_at)->format('M j, Y');
        }

        if ($this->isScheduled()) {
            $days = $this->daysUntilStart();
            if ($days === 1) {
                return 'Starts tomorrow';
            }

            return 'Starts in ' . $days . ' days';
        }

        $remaining = $this->daysRemaining();
        if ($remaining === null) {
            return 'No expiration set';
        }
        if ($remaining === 0) {
            return 'Expires today';
        }
        if ($remaining === 1) {
            return '1 day left';
        }

        return $remaining . ' days left';
    }

    public function lifecycleStatus(): array
    {
        if ($this->isExpired()) {
            return [
                'code' => 'expired',
                'label' => 'Expired',
                'bg' => 'rgba(239, 68, 68, 0.16)',
                'color' => '#fca5a5',
                'border' => 'rgba(239, 68, 68, 0.35)',
            ];
        }

        if (!$this->is_active) {
            return [
                'code' => 'paused',
                'label' => 'Paused',
                'bg' => 'rgba(148, 163, 184, 0.14)',
                'color' => '#cbd5e1',
                'border' => 'rgba(148, 163, 184, 0.25)',
            ];
        }

        if ($this->isScheduled()) {
            return [
                'code' => 'scheduled',
                'label' => 'Scheduled',
                'bg' => 'rgba(56, 189, 248, 0.16)',
                'color' => '#7dd3fc',
                'border' => 'rgba(56, 189, 248, 0.35)',
            ];
        }

        return [
            'code' => 'live',
            'label' => 'Live',
            'bg' => 'rgba(16, 185, 129, 0.18)',
            'color' => '#6ee7b7',
            'border' => 'rgba(16, 185, 129, 0.35)',
        ];
    }

    public static function activeForHomepage(): ?self
    {
        try {
            if (!Schema::hasTable('homepage_events')) {
                return null;
            }

            $today = Carbon::today()->format('Y-m-d');

            return self::query()
                ->where('is_active', true)
                ->where(function ($q) use ($today) {
                    $q->whereNull('starts_at')->orWhereDate('starts_at', '<=', $today);
                })
                ->where(function ($q) use ($today) {
                    $q->whereNull('ends_at')->orWhereDate('ends_at', '>=', $today);
                })
                ->orderByDesc('updated_at')
                ->first();
        } catch (\Throwable $e) {
            return null;
        }
    }
}
