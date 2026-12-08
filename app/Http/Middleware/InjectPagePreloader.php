<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class InjectPagePreloader
{
    /**
     * Inject the global gavel page refresh preloader into full-page HTML GET responses.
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

        if (strtolower((string) $request->header('Sec-Fetch-Dest')) === 'iframe') {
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
        if (
            !is_string($content)
            || $content === ''
            || stripos($content, '<html') === false
            || stripos($content, 'id="lf-page-preloader"') !== false
        ) {
            return $response;
        }

        if (!preg_match('/<body\b[^>]*>/i', $content, $matches, PREG_OFFSET_CAPTURE)) {
            return $response;
        }

        try {
            $preloaderHtml = view('partials._page_preloader')->render();
        } catch (\Throwable $e) {
            return $response;
        }

        $insertPos = $matches[0][1] + strlen($matches[0][0]);
        $updatedContent = substr_replace($content, "\n" . $preloaderHtml, $insertPos, 0);

        $response->setContent($updatedContent);
        $response->headers->remove('Content-Length');

        return $response;
    }
}
