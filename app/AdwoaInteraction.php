<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AdwoaInteraction extends Model
{
    protected $table = 'adwoa_interactions';

    protected $fillable = [
        'conversation_id',
        'user_id',
        'guest_id',
        'is_guest',
        'source',
        'question',
        'reply',
        'topic',
        'engine',
        'citations_count',
        'citations',
        'was_fallback',
        'response_time_ms',
        'feedback',
        'feedback_at',
        'page_url',
        'ip_address',
        'device_type',
        'user_agent',
    ];

    protected $casts = [
        'is_guest' => 'boolean',
        'was_fallback' => 'boolean',
        'citations' => 'array',
        'feedback_at' => 'datetime',
    ];

    public const TOPIC_LABELS = [
        'police_stop' => 'Police Stop & Rights',
        'police_search' => 'Police Search & Warrant',
        'bail_rights' => 'Bail & 48-Hour Rule',
        'rent_tenant' => 'Rent & Landlord',
        'labour_work' => 'Labour & Workplace',
        'land_property' => 'Land & Property',
        'traffic_driving' => 'Road & Driving',
        'family_inheritance' => 'Family & Inheritance',
        'cyber_contracts' => 'Cyber & Contracts',
        'company_business' => 'Company & Business (ORC)',
        'tax_gra' => 'Tax & GRA Compliance',
        'immigration_passports' => 'Immigration & Passports',
        'tenancy_dispute' => 'Tenancy & Rent Control',
        'consumer_debt' => 'Consumer & Debt Recovery',
        'section_explain' => 'Plain-English Section/Case',
        'recent_laws' => 'Recent Ghana Laws',
        'greeting' => 'Greeting',
        'general' => 'General Query',
    ];

    public const SOURCE_LABELS = [
        'typed' => 'Typed Question',
        'starter_chip' => 'Starter Prompt',
        'follow_up_chip' => 'Follow-up Chip',
        'contextual_button' => 'Contextual Page Button',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function labelForTopic(?string $topic): string
    {
        if ($topic && isset(self::TOPIC_LABELS[$topic])) {
            return self::TOPIC_LABELS[$topic];
        }

        return $topic ? ucwords(str_replace('_', ' ', $topic)) : self::TOPIC_LABELS['general'];
    }

    public static function labelForSource(?string $source): string
    {
        if ($source && isset(self::SOURCE_LABELS[$source])) {
            return self::SOURCE_LABELS[$source];
        }

        return $source ? ucwords(str_replace('_', ' ', $source)) : self::SOURCE_LABELS['typed'];
    }

    public static function detectDeviceType(?string $userAgent): string
    {
        $ua = (string) $userAgent;

        if ($ua !== '' && preg_match('/tablet|ipad|playbook|silk/i', $ua)) {
            return 'tablet';
        }

        if ($ua !== '' && preg_match('/mobile|android|iphone|ipod|blackberry|iemobile|opera mini/i', $ua)) {
            return 'mobile';
        }

        return 'desktop';
    }
}
