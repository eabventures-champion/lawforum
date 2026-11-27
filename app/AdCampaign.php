<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AdCampaign extends Model
{
    protected $table = 'ad_campaigns';

    protected $fillable = [
        'user_id',
        'advertiser_name',
        'advertiser_email',
        'advertiser_phone',
        'image_path',
        'target_url',
        'ad_duration_id',
        'duration_days',
        'amount',
        'currency',
        'payment_status',
        'payment_reference',
        'payment_method',
        'status',
        'rejection_reason',
        'admin_notes',
        'approved_at',
        'starts_at',
        'expires_at',
        'views_count',
        'clicks_count',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'duration_days' => 'integer',
        'views_count' => 'integer',
        'clicks_count' => 'integer',
        'approved_at' => 'datetime',
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    /**
     * Relationship to the user if logged in when submitting.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship to the duration package.
     */
    public function duration()
    {
        return $this->belongsTo(AdDuration::class, 'ad_duration_id');
    }

    /**
     * Scope for live active approved advertisements.
     */
    public function scopeActive($query)
    {
        $now = now();
        return $query->where('status', 'approved')
            ->where('payment_status', 'paid')
            ->where(function ($q) use ($now) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now);
            })
            ->where(function ($q) use ($now) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>=', $now);
            });
    }

    /**
     * Scope for pending review ads.
     */
    public function scopePendingApproval($query)
    {
        return $query->where('status', 'pending_approval');
    }

    /**
     * Full public URL of the ad banner image.
     */
    public function getImageUrlAttribute(): string
    {
        if (!$this->image_path) {
            return asset('home_background/2.jpg');
        }

        if (filter_var($this->image_path, FILTER_VALIDATE_URL)) {
            return $this->image_path;
        }

        return asset($this->image_path);
    }

    /**
     * Check if the ad is currently active and within its schedule.
     */
    public function isCurrentlyActive(): bool
    {
        if ($this->status !== 'approved' || $this->payment_status !== 'paid') {
            return false;
        }

        $now = now();
        if ($this->starts_at && $this->starts_at->isFuture()) {
            return false;
        }

        if ($this->expires_at && $this->expires_at->isPast()) {
            return false;
        }

        return true;
    }

    /**
     * Approve this ad campaign and set its active window.
     */
    public function approve($notes = null): self
    {
        $now = now();
        $this->status = 'approved';
        $this->payment_status = 'paid';
        $this->approved_at = $now;
        $this->starts_at = $now;
        $this->expires_at = $now->copy()->addDays($this->duration_days ?: 7);

        if ($notes) {
            $this->admin_notes = $notes;
        }

        $this->save();
        return $this;
    }

    /**
     * Reject this ad campaign with an optional reason.
     */
    public function reject(string $reason = null): self
    {
        $this->status = 'rejected';
        $this->rejection_reason = $reason;
        $this->save();
        return $this;
    }

    /**
     * Formatted amount with currency.
     */
    public function getFormattedAmountAttribute(): string
    {
        return ($this->currency ?: 'GHS') . ' ' . number_format($this->amount, 2);
    }

    /**
     * Calculate days remaining.
     */
    public function getDaysRemainingAttribute(): int
    {
        if (!$this->expires_at || $this->expires_at->isPast()) {
            return 0;
        }
        return (int) now()->diffInDays($this->expires_at, false);
    }
}
