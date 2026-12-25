<?php

namespace App\Console\Commands;

use App\Services\SeoSettings;
use App\Services\SitemapService;
use Illuminate\Console\Command;

class ClearSeoSitemapCache extends Command
{
    protected $signature = 'seo:clear-sitemaps';

    protected $description = 'Clear cached XML sitemaps, RSS feed, inventory stats, and SEO settings cache';

    public function handle(): int
    {
        SeoSettings::clearCache();
        SitemapService::clearCache();

        $this->info('SEO settings and sitemap caches cleared successfully.');

        return 0;
    }
}
