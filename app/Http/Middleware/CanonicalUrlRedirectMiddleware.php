<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CanonicalUrlRedirectMiddleware
{
    /**
     * Permanently redirect (301) duplicate legislation URL prefixes to their
     * single canonical prefix so search engines consolidate ranking signals.
     */
    public function handle(Request $request, Closure $next)
    {
        if (!$request->isMethod('GET') && !$request->isMethod('HEAD')) {
            return $next($request);
        }

        if ($request->ajax() || $request->wantsJson()) {
            return $next($request);
        }

        $path = '/' . ltrim($request->getPathInfo(), '/');

        // Skip AJAX data feeds and legacy DB-lookup redirects
        if (
            stripos($path, '/ajax-data') !== false
            || preg_match('#^/post_1992_legislation/all_post_1992_acts/#i', $path)
            || preg_match('#^/pre_1992_legislation/all_pre_1992_acts/#i', $path)
        ) {
            return $next($request);
        }

        $targetPath = null;

        if (preg_match('#^/(new_laws|new-law|post-1992-legislation|post_1992_legislation)(/.*)?$#i', $path, $matches)) {
            $suffix = $matches[2] ?? '';
            $targetPath = '/new-laws' . $suffix;
        } elseif (preg_match('#^/(existing-law|existing_laws|pre_1992_legislation|pre-1992-legislation)(/.*)?$#i', $path, $matches)) {
            $suffix = $matches[2] ?? '';
            $targetPath = '/existing-laws' . $suffix;
        }

        if ($targetPath !== null && $targetPath !== $path) {
            $qs = $request->getQueryString();
            $destination = $targetPath . ($qs !== null && $qs !== '' ? '?' . $qs : '');

            return redirect($destination, 301);
        }

        return $next($request);
    }
}
