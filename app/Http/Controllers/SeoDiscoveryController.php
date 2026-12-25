<?php

namespace App\Http\Controllers;

use App\Services\SeoSettings;
use App\Services\SitemapService;
use Illuminate\Http\Request;

class SeoDiscoveryController extends Controller
{
    protected SitemapService $sitemaps;

    public function __construct(SitemapService $sitemaps)
    {
        $this->sitemaps = $sitemaps;
    }

    public function htmlSitemap(Request $request)
    {
        $data = $this->sitemaps->getHtmlSitemapData(SeoSettings::baseUrl($request));

        return view('seo.sitemap', compact('data'));
    }

    public function sitemapIndex(Request $request)
    {
        $xml = $this->sitemaps->buildIndexXml(SeoSettings::baseUrl($request));

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function sitemapStatic(Request $request)
    {
        $xml = $this->sitemaps->buildStaticXml(SeoSettings::baseUrl($request));

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function sitemapConstitutions(Request $request)
    {
        $xml = $this->sitemaps->buildConstitutionsXml(SeoSettings::baseUrl($request));

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function sitemapNewLaws(Request $request, $page)
    {
        $xml = $this->sitemaps->buildNewLawsXml(SeoSettings::baseUrl($request), (int) $page);

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function sitemapExistingLaws(Request $request, $page)
    {
        $xml = $this->sitemaps->buildExistingLawsXml(SeoSettings::baseUrl($request), (int) $page);

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function sitemapCaseLaws(Request $request, $page)
    {
        $xml = $this->sitemaps->buildCaseLawsXml(SeoSettings::baseUrl($request), (int) $page);

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function sitemapEditorial(Request $request)
    {
        $xml = $this->sitemaps->buildEditorialXml(SeoSettings::baseUrl($request));

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function robots(Request $request)
    {
        $txt = $this->sitemaps->buildRobotsTxt(SeoSettings::baseUrl($request));

        return response($txt, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function llms(Request $request)
    {
        $txt = $this->sitemaps->buildLlmsTxt(SeoSettings::baseUrl($request));

        return response($txt, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function feed(Request $request)
    {
        $xml = $this->sitemaps->buildRssFeedXml(SeoSettings::baseUrl($request));

        return response($xml, 200, [
            'Content-Type' => 'application/rss+xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function indexNowKey(string $key)
    {
        $configured = SeoSettings::indexNowKey();
        if ($configured === '' || !hash_equals($configured, $key)) {
            abort(404);
        }

        return response($configured, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }
}
