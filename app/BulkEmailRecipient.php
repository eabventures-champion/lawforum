<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BulkEmailRecipient extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_SENT = 'sent';
    public const STATUS_REJECTED = 'rejected';

    public const CATEGORY_LABELS = [
        'missing_email'   => 'Missing Email',
        'invalid_email'   => 'Invalid Email Format',
        'dummy_domain'    => 'Placeholder / Dummy Domain',
        'mx_missing'      => 'Domain Cannot Receive Mail (No MX)',
        'smtp_rejected'   => 'Rejected by Mail Server (SMTP)',
        'transport_error' => 'Mail Transport / Connection Error',
    ];

    protected $fillable = [
        'campaign_id',
        'user_id',
        'name',
        'email',
        'status',
        'rejection_category',
        'error_message',
        'attempts',
        'sent_at',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
    ];

    public function campaign()
    {
        return $this->belongsTo(BulkEmailCampaign::class, 'campaign_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function categoryLabel(): string
    {
        if (!$this->rejection_category) {
            return 'Unknown';
        }
        return self::CATEGORY_LABELS[$this->rejection_category]
            ?? ucwords(str_replace('_', ' ', $this->rejection_category));
    }
}
