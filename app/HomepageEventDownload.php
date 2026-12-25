<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class HomepageEventDownload extends Model
{
    protected $table = 'homepage_event_downloads';

    public $timestamps = false;

    public const VISITOR_COOKIE = 'lf_event_visitor_id';

    protected $fillable = [
        'homepage_event_id',
        'user_id',
        'visitor_key',
        'visitor_token',
        'ip_address',
        'device_type',
        'user_agent',
        'is_repeat',
        'created_at',
    ];

    protected $casts = [
        'homepage_event_id' => 'integer',
        'user_id' => 'integer',
        'is_repeat' => 'boolean',
        'created_at' => 'datetime',
    ];

    public function event()
    {
        return $this->belongsTo(HomepageEvent::class, 'homepage_event_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public static function detectDeviceType(?string $userAgent): string
    {
        $ua = strtolower((string) $userAgent);
        if ($ua === '') {
            return 'desktop';
        }
        if (str_contains($ua, 'ipad') || str_contains($ua, 'tablet')) {
            return 'tablet';
        }
        if (str_contains($ua, 'mobile') || str_contains($ua, 'android') || str_contains($ua, 'iphone')) {
            return 'mobile';
        }

        return 'desktop';
    }

    /**
     * Record a single event PDF download and classify whether it is a unique visitor or a repeat download.
     *
     * @return array{record: ?self, cookie_token: ?string}
     */
    public static function recordForRequest(HomepageEvent $event, Request $request): array
    {
        if (!Schema::hasTable('homepage_event_downloads')) {
            return ['record' => null, 'cookie_token' => null];
        }

        $ip = $request->ip();
        $ua = Str::limit((string) $request->userAgent(), 500, '');
        $device = self::detectDeviceType($ua);
        $userId = Auth::check() ? Auth::id() : null;
        $cookieToken = null;
        $isRepeat = false;

        if ($userId !== null) {
            $visitorKey = 'user:' . $userId;
            $isRepeat = self::query()
                ->where('homepage_event_id', $event->id)
                ->where('visitor_key', $visitorKey)
                ->exists();
        } else {
            $incomingCookie = trim((string) $request->cookie(self::VISITOR_COOKIE, ''));
            $cookieToken = preg_match('/^[a-zA-Z0-9\-]{8,64}$/', $incomingCookie)
                ? $incomingCookie
                : Str::uuid()->toString();

            $existingGuest = self::query()
                ->where('homepage_event_id', $event->id)
                ->whereNull('user_id')
                ->where(function ($q) use ($cookieToken, $ip) {
                    $q->where('visitor_token', $cookieToken);
                    if (!empty($ip)) {
                        $q->orWhere('ip_address', $ip);
                    }
                })
                ->orderBy('id', 'asc')
                ->first();

            if ($existingGuest) {
                $visitorKey = $existingGuest->visitor_key;
                $isRepeat = true;
            } else {
                $visitorKey = 'guest:' . ($cookieToken ?: ($ip ?: Str::random(16)));
                $isRepeat = false;
            }
        }

        $record = self::create([
            'homepage_event_id' => $event->id,
            'user_id' => $userId,
            'visitor_key' => $visitorKey,
            'visitor_token' => $cookieToken,
            'ip_address' => $ip,
            'device_type' => $device,
            'user_agent' => $ua !== '' ? $ua : null,
            'is_repeat' => $isRepeat,
            'created_at' => now(),
        ]);

        return [
            'record' => $record,
            'cookie_token' => $cookieToken,
        ];
    }
}
