<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GuestAccessClick extends Model
{
    protected $table = 'guest_access_clicks';

    protected $fillable = [
        'source',
        'ip_address',
        'session_id',
        'device_type',
        'user_agent',
        'referer_url',
        'redirect_to',
    ];

    public const SOURCE_LABELS = [
        'get_started'            => 'Get Started Page',
        'homepage_mobile_drawer' => 'Homepage Mobile Menu',
        'pricing_mobile_drawer'  => 'Pricing Mobile Menu',
        'blog_mobile_drawer'     => 'Blog Mobile Menu',
        'interior_mobile_drawer' => 'Interior Mobile Menu',
        'homepage'               => 'Homepage',
        'other'                  => 'Other / Direct',
    ];

    /**
     * Human-readable label for a recorded entry point source.
     */
    public static function labelForSource(?string $source): string
    {
        if ($source && isset(self::SOURCE_LABELS[$source])) {
            return self::SOURCE_LABELS[$source];
        }

        return $source ? ucwords(str_replace('_', ' ', $source)) : self::SOURCE_LABELS['other'];
    }

    /**
     * Classify a User-Agent string into tablet, mobile, or desktop.
     */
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

    /**
     * Determine the click entry point from the explicit input or HTTP referer.
     */
    public static function resolveSource(Request $request): string
    {
        $source = (string) $request->input('source', '');
        if ($source !== '' && array_key_exists($source, self::SOURCE_LABELS)) {
            return $source;
        }

        $referer = (string) $request->headers->get('referer', '');
        if ($referer !== '') {
            if (Str::contains($referer, '/get-started')) {
                return 'get_started';
            }
            if (Str::contains($referer, '/pricing')) {
                return 'pricing_mobile_drawer';
            }
            if (Str::contains($referer, '/blog')) {
                return 'blog_mobile_drawer';
            }
            $path = parse_url($referer, PHP_URL_PATH);
            if ($path === null || $path === '' || $path === '/') {
                return 'homepage';
            }
        }

        return 'other';
    }

    /**
     * Persist a guest access click from an incoming /set-guest-access request.
     */
    public static function recordFromRequest(Request $request, string $redirectTo): self
    {
        $userAgent = (string) $request->userAgent();
        $referer = (string) $request->headers->get('referer', '');

        return self::create([
            'source'      => self::resolveSource($request),
            'ip_address'  => $request->ip(),
            'session_id'  => $request->hasSession() ? Str::limit((string) $request->session()->getId(), 120, '') : null,
            'device_type' => self::detectDeviceType($userAgent),
            'user_agent'  => $userAgent !== '' ? Str::limit($userAgent, 500, '') : null,
            'referer_url' => $referer !== '' ? Str::limit($referer, 500, '') : null,
            'redirect_to' => $redirectTo !== '' ? Str::limit($redirectTo, 500, '') : '/',
        ]);
    }
}
