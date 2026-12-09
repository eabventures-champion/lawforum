<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class InjectPagePreloader
{
    /**
     * Inject the global mobile input zoom guard and page refresh preloader into full-page HTML GET responses.
     */
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        if (!$request->isMethod('GET')) {
            return $response;
        }

        if ($request->ajax() || $request->wantsJson() || $request->expectsJson()) {
            return $response;
        }

        if (preg_match('#(^|/)(print|plain|pdf)(_|/|$)|/download/#i', $request->path())) {
            return $response;
        }

        if (!($response instanceof Response)) {
            return $response;
        }

        $statusCode = $response->getStatusCode();
        if ($statusCode < 200 || $statusCode >= 300) {
            return $response;
        }

        if ($response->headers->has('Content-Disposition')) {
            return $response;
        }

        $contentType = (string) $response->headers->get('Content-Type', '');
        if ($contentType !== '' && stripos($contentType, 'text/html') === false) {
            return $response;
        }

        $content = $response->getContent();
        if (!is_string($content) || $content === '' || stripos($content, '<html') === false) {
            return $response;
        }

        $isIframe = strtolower((string) $request->header('Sec-Fetch-Dest')) === 'iframe';
        $modified = false;

        // 1. Inject mobile input zoom guard into all 2xx HTML responses (including iframes)
        if (stripos($content, 'id="lf-global-input-zoom-guard"') === false) {
            try {
                $zoomGuardHtml = view('partials._mobile_input_zoom_guard')->render();
                if (preg_match('/<\/head>/i', $content, $headMatch, PREG_OFFSET_CAPTURE)) {
                    $content = substr_replace($content, "\n" . $zoomGuardHtml, $headMatch[0][1], 0);
                    $modified = true;
                } elseif (preg_match('/<body\b[^>]*>/i', $content, $bodyMatch, PREG_OFFSET_CAPTURE)) {
                    $insertPos = $bodyMatch[0][1] + strlen($bodyMatch[0][0]);
                    $content = substr_replace($content, "\n" . $zoomGuardHtml, $insertPos, 0);
                    $modified = true;
                }
            } catch (\Throwable $e) {
                // Keep response intact on view render failure
            }
        }

        // 2. Inject gavel page refresh preloader into top-level HTML responses
        if (
            !$isIframe
            && stripos($content, 'id="lf-page-preloader"') === false
            && preg_match('/<body\b[^>]*>/i', $content, $matches, PREG_OFFSET_CAPTURE)
        ) {
            try {
                $preloaderHtml = view('partials._page_preloader')->render();
                $insertPos = $matches[0][1] + strlen($matches[0][0]);
                $content = substr_replace($content, "\n" . $preloaderHtml, $insertPos, 0);
                $modified = true;
            } catch (\Throwable $e) {
                // Keep response intact on view render failure
            }
        }

        if ($modified) {
            $response->setContent($content);
            $response->headers->remove('Content-Length');
        }

        return $response;
    }
}
