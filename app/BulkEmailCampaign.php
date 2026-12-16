<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BulkEmailCampaign extends Model
{
    public const STATUS_DRAFT = 'draft';
    public const STATUS_SENDING = 'sending';
    public const STATUS_PAUSED = 'paused';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_FAILED = 'failed';

    public const UPLOAD_DIR = 'uploads/bulk-emails';

    protected $fillable = [
        'created_by',
        'subject',
        'preview_text',
        'body_html',
        'banner_image',
        'embed_images',
        'audience_type',
        'audience_filters',
        'status',
        'total_recipients',
        'sent_count',
        'rejected_count',
        'pending_count',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'audience_filters' => 'array',
        'embed_images' => 'boolean',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function recipients()
    {
        return $this->hasMany(BulkEmailRecipient::class, 'campaign_id');
    }

    public function bannerUrl(): ?string
    {
        if (!$this->banner_image) {
            return null;
        }
        if (preg_match('#^https?://#i', $this->banner_image)) {
            return $this->banner_image;
        }
        return asset(ltrim($this->banner_image, '/'));
    }

    public function processedCount(): int
    {
        return (int) $this->sent_count + (int) $this->rejected_count;
    }

    public function progressPercent(): float
    {
        $total = (int) $this->total_recipients;
        if ($total <= 0) {
            return 0.0;
        }
        return min(100.0, round(($this->processedCount() / $total) * 100, 1));
    }

    public function deliveryRate(): float
    {
        $processed = $this->processedCount();
        if ($processed <= 0) {
            return 0.0;
        }
        return round(((int) $this->sent_count / $processed) * 100, 1);
    }

    public function recalculateCounts(): self
    {
        $counts = BulkEmailRecipient::where('campaign_id', $this->id)
            ->selectRaw('status, COUNT(*) as cnt')
            ->groupBy('status')
            ->pluck('cnt', 'status');

        $sent = (int) ($counts[BulkEmailRecipient::STATUS_SENT] ?? 0);
        $rejected = (int) ($counts[BulkEmailRecipient::STATUS_REJECTED] ?? 0);
        $pending = (int) ($counts[BulkEmailRecipient::STATUS_PENDING] ?? 0);

        $this->sent_count = $sent;
        $this->rejected_count = $rejected;
        $this->pending_count = $pending;
        $this->total_recipients = $sent + $rejected + $pending;
        $this->save();

        return $this;
    }

    public function audienceLabel(): string
    {
        $filters = $this->audience_filters ?? [];
        $excludedCount = is_array($filters['excluded_emails'] ?? null) ? count($filters['excluded_emails']) : 0;
        $excludedSuffix = $excludedCount > 0 ? " · {$excludedCount} excluded" : '';

        if ($this->audience_type === 'selected') {
            $count = is_array($filters['selected_ids'] ?? null) ? count($filters['selected_ids']) : $this->total_recipients;
            return "Selected Users ({$count})" . $excludedSuffix;
        }

        if ($this->audience_type === 'custom') {
            $count = is_array($filters['custom_recipients'] ?? null) ? count($filters['custom_recipients']) : $this->total_recipients;
            return "Custom Emails ({$count})" . $excludedSuffix;
        }

        if ($this->audience_type === 'segment') {
            $parts = [];
            if (!empty($filters['user_type'])) {
                $parts[] = ucfirst($filters['user_type']) . 's';
            }
            if (!empty($filters['subscription_status'])) {
                $subMap = [
                    'active' => 'Active Sub',
                    'inactive' => 'Inactive Sub',
                    'demo_active' => 'Active Demo',
                    'demo_expired' => 'Expired Demo',
                ];
                $parts[] = $subMap[$filters['subscription_status']] ?? ucfirst($filters['subscription_status']);
            }
            if (!empty($filters['verification_status'])) {
                $parts[] = $filters['verification_status'] === 'verified' ? 'Confirmed' : 'Unconfirmed';
            }
            if (!empty($filters['country'])) {
                $parts[] = $filters['country'];
            } elseif (!empty($filters['region'])) {
                $parts[] = $filters['region'];
            }
            if (!empty($filters['quick_filter'])) {
                $quickMap = [
                    'admins' => 'Admin Accounts',
                    'welcome_back' => 'Welcome Back',
                    'with_phone' => 'With Phone',
                    'email_only' => 'Email Only',
                    'account_holders' => 'Account Holders',
                    'collaborators' => 'Collaborators',
                    'teams' => 'Teams',
                ];
                $parts[] = $quickMap[$filters['quick_filter']] ?? $filters['quick_filter'];
            }
            if (!empty($filters['search'])) {
                $parts[] = 'Search: "' . $filters['search'] . '"';
            }

            $base = !empty($parts) ? 'Segment: ' . implode(' · ', $parts) : 'Filtered Segment';
            return $base . $excludedSuffix;
        }

        return 'All Users' . $excludedSuffix;
    }
}
