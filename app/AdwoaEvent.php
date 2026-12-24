<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AdwoaEvent extends Model
{
    protected $table = 'adwoa_events';

    protected $fillable = [
        'event_type',
        'interaction_id',
        'conversation_id',
        'user_id',
        'guest_id',
        'is_guest',
        'target_url',
        'target_label',
        'page_url',
        'ip_address',
        'device_type',
    ];

    protected $casts = [
        'is_guest' => 'boolean',
    ];

    public const CLIENT_EVENT_TYPES = [
        'widget_open_launcher',
        'widget_open_teaser',
        'teaser_dismiss',
        'citation_click',
        'quota_signup_click',
        'quota_signin_click',
        'conversation_reset',
        'contextual_ask_click',
        'find_lawyer_click',
    ];

    public const EVENT_LABELS = [
        'widget_open_launcher' => 'Opened via Launcher',
        'widget_open_teaser' => 'Opened via Teaser',
        'teaser_dismiss' => 'Dismissed Teaser',
        'citation_click' => 'Clicked Reference Link',
        'quota_hit' => 'Hit Guest Quota',
        'quota_signup_click' => 'Clicked Sign Up CTA',
        'quota_signin_click' => 'Clicked Sign In CTA',
        'conversation_reset' => 'Reset Conversation',
        'contextual_ask_click' => 'Asked from Law/Case Page',
        'find_lawyer_click' => 'Clicked Find a Lawyer CTA',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function interaction()
    {
        return $this->belongsTo(AdwoaInteraction::class, 'interaction_id');
    }

    public static function labelForEvent(?string $type): string
    {
        if ($type && isset(self::EVENT_LABELS[$type])) {
            return self::EVENT_LABELS[$type];
        }

        return $type ? ucwords(str_replace('_', ' ', $type)) : 'Unknown Event';
    }
}
