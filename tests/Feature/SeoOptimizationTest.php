<?php

namespace Tests\Feature;

use App\Services\SeoSettings;
use App\Services\SitemapService;
use App\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SeoOptimizationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        SeoSettings::clearCache();
        SitemapService::clearCache();

        if (!Schema::hasTable('registration_settings')) {
            Schema::create('registration_settings', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('key')->unique();
                $table->text('value')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('homepage_settings')) {
            Schema::create('homepage_settings', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('key')->unique();
                $table->text('value')->nullable();
                $table->string('label')->nullable();
                $table->string('type')->default('text');
                $table->string('group')->default('general');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('demo_settings')) {
            Schema::create('demo_settings', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('key')->unique();
                $table->text('value')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('payment_settings')) {
            Schema::create('payment_settings', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('key')->unique();
                $table->text('value')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('subscription_team_members')) {
            Schema::create('subscription_team_members', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('owner_id')->nullable();
                $table->unsignedBigInteger('member_id')->nullable();
                $table->string('email')->nullable();
                $table->string('status')->default('pending');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('admin_notifications')) {
            Schema::create('admin_notifications', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('type')->nullable();
                $table->string('title')->nullable();
                $table->text('message')->nullable();
                $table->timestamp('read_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('name');
                $table->string('email')->unique();
                $table->string('password');
                $table->string('role')->nullable()->default('user');
                $table->unsignedBigInteger('role_id')->nullable();
                $table->string('admin_role', 60)->nullable();
                $table->string('admin_status')->default('active');
                $table->string('status_reason')->nullable();
                $table->text('admin_permissions')->nullable();
                $table->boolean('is_super_admin')->default(false);
                $table->boolean('in_all_users')->default(true);
                $table->string('account_status')->nullable();
                $table->rememberToken();
                $table->timestamps();
            });
        }
    }

    protected function tearDown(): void
    {
        SeoSettings::clearCache();
        SitemapService::clearCache();
        parent::tearDown();
    }

    public function test_sitemap_index_returns_valid_xml_without_guest_redirect(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertStatus(200);
        $this->assertStringContainsString('application/xml', (string) $response->headers->get('Content-Type'));
        $content = $response->getContent();
        $this->assertStringContainsString('<sitemapindex', $content);
        $this->assertStringContainsString('/sitemap-static.xml', $content);
        $this->assertStringContainsString('/sitemap-constitutions.xml', $content);
        $this->assertStringContainsString('/sitemap-new-laws-1.xml', $content);
        $this->assertStringContainsString('/sitemap-existing-laws-1.xml', $content);
        $this->assertStringContainsString('/sitemap-case-laws-1.xml', $content);
        $this->assertStringContainsString('/sitemap-editorial.xml', $content);

        $xml = simplexml_load_string($content);
        $this->assertNotFalse($xml, 'sitemap.xml must be valid XML');
    }

    public function test_child_sitemaps_return_valid_xml_urlsets(): void
    {
        $endpoints = [
            '/sitemap-static.xml',
            '/sitemap-constitutions.xml',
            '/sitemap-new-laws-1.xml',
            '/sitemap-existing-laws-1.xml',
            '/sitemap-case-laws-1.xml',
            '/sitemap-editorial.xml',
        ];

        foreach ($endpoints as $endpoint) {
            $response = $this->get($endpoint);
            $response->assertStatus(200);
            $this->assertStringContainsString('application/xml', (string) $response->headers->get('Content-Type'));
            $content = $response->getContent();
            $this->assertStringContainsString('<urlset', $content, "{$endpoint} must contain <urlset>");
            $this->assertNotFalse(simplexml_load_string($content), "{$endpoint} must be well-formed XML");
        }
    }

    public function test_robots_llms_and_rss_feed_endpoints(): void
    {
        $robots = $this->get('/robots.txt');
        $robots->assertStatus(200);
        $this->assertStringContainsString('text/plain', (string) $robots->headers->get('Content-Type'));
        $this->assertStringContainsString('Sitemap:', $robots->getContent());
        $this->assertStringContainsString('Disallow: /admin', $robots->getContent());
        $this->assertStringContainsString('Disallow: /get-started', $robots->getContent());

        $llms = $this->get('/llms.txt');
        $llms->assertStatus(200);
        $this->assertStringContainsString('text/plain', (string) $llms->headers->get('Content-Type'));
        $this->assertStringContainsString('# Legals Forum', $llms->getContent());
        $this->assertStringContainsString('/sitemap.xml', $llms->getContent());

        $feed = $this->get('/feed.xml');
        $feed->assertStatus(200);
        $this->assertStringContainsString('application/rss+xml', (string) $feed->headers->get('Content-Type'));
        $this->assertNotFalse(simplexml_load_string($feed->getContent()), 'feed.xml must be well-formed XML');

        $rssRedirect = $this->get('/rss.xml');
        $rssRedirect->assertStatus(301);
        $rssRedirect->assertRedirect('/feed.xml');
    }

    public function test_homepage_contains_canonical_og_twitter_rss_and_json_ld(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $html = $response->getContent();

        $this->assertStringContainsString('<link rel="canonical"', $html);
        $this->assertStringContainsString('property="og:title"', $html);
        $this->assertStringContainsString('property="og:description"', $html);
        $this->assertStringContainsString('property="og:image"', $html);
        $this->assertStringContainsString('name="twitter:card"', $html);
        $this->assertStringContainsString('application/rss+xml', $html);
        $this->assertStringContainsString('"@type":"Organization"', $html);
        $this->assertStringContainsString('"@type":"WebSite"', $html);
        $this->assertStringContainsString('"@type":"SearchAction"', $html);
        $this->assertStringContainsString('"@type":"FAQPage"', $html);
    }

    public function test_open_corpus_indexing_controls_guest_gate_for_public_legal_routes(): void
    {
        Route::middleware('web')->get('/new-laws/__seo_probe', fn () => response('<html><head><title>Probe</title></head><body>ok</body></html>'));
        Route::middleware('web')->get('/existing-laws/__seo_probe', fn () => response('<html><head><title>Probe</title></head><body>ok</body></html>'));
        Route::middleware('web')->get('/judgement/__seo_probe', fn () => response('<html><head><title>Probe</title></head><body>ok</body></html>'));
        Route::middleware('web')->get('/constitution/__seo_probe', fn () => response('<html><head><title>Probe</title></head><body>ok</body></html>'));

        // Enabled by default
        SeoSettings::set('seo_open_corpus_indexing', '1');
        SeoSettings::clearCache();

        foreach (['/new-laws/__seo_probe', '/existing-laws/__seo_probe', '/judgement/__seo_probe', '/constitution/__seo_probe'] as $url) {
            $resp = $this->get($url);
            $resp->assertStatus(200);
            $this->assertStringContainsString('<link rel="canonical"', $resp->getContent());
        }

        // Turning off re-enables /get-started redirect
        SeoSettings::set('seo_open_corpus_indexing', '0');
        SeoSettings::clearCache();

        $gated = $this->get('/new-laws/__seo_probe');
        $gated->assertStatus(302);
        $this->assertStringContainsString('/get-started', (string) $gated->headers->get('Location'));
    }

    public function test_legacy_legislation_prefixes_redirect_301_to_canonical(): void
    {
        $r1 = $this->get('/post-1992-legislation');
        $r1->assertStatus(301);
        $this->assertStringEndsWith('/new-laws', (string) $r1->headers->get('Location'));

        $r2 = $this->get('/post_1992_legislation/only-regulations?page=2');
        $r2->assertStatus(301);
        $this->assertStringEndsWith('/new-laws/only-regulations?page=2', (string) $r2->headers->get('Location'));

        $r3 = $this->get('/pre_1992_legislation/1/First-Republic');
        $r3->assertStatus(301);
        $this->assertStringEndsWith('/existing-laws/1/First-Republic', (string) $r3->headers->get('Location'));
    }

    public function test_noindex_applied_to_auth_gateway_and_search_pages(): void
    {
        $getStarted = $this->get('/get-started');
        $getStarted->assertStatus(200);
        $this->assertStringContainsString('noindex', (string) $getStarted->headers->get('X-Robots-Tag'));
        $this->assertStringContainsString('name="robots" content="noindex, follow"', $getStarted->getContent());

        $login = $this->get('/login');
        $login->assertStatus(200);
        $this->assertStringContainsString('noindex', (string) $login->headers->get('X-Robots-Tag'));
        $this->assertStringContainsString('name="robots" content="noindex, follow"', $login->getContent());

        Route::middleware('web')->get('/main_home_search', fn () => response('<html><head><title>Search</title></head><body>results</body></html>'));
        $search = $this->get('/main_home_search?q=rent');
        $search->assertStatus(200);
        $this->assertStringContainsString('noindex', (string) $search->headers->get('X-Robots-Tag'));
        $this->assertStringContainsString('name="robots" content="noindex, follow"', $search->getContent());
    }

    public function test_super_admin_can_update_seo_settings_and_tags_render_on_homepage(): void
    {
        $superAdmin = new User();
        $superAdmin->forceFill([
            'name' => 'Super Admin',
            'email' => User::SUPER_ADMIN_EMAIL,
            'password' => bcrypt('password'),
            'role' => 'admin',
            'role_id' => 1,
            'admin_status' => 'active',
            'is_super_admin' => true,
        ])->save();

        $regularAdmin = new User();
        $regularAdmin->forceFill([
            'name' => 'Sub Admin',
            'email' => 'subadmin@legalsforum.test',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'role_id' => 1,
            'admin_role' => 'content_admin',
            'admin_status' => 'active',
            'is_super_admin' => false,
            'admin_permissions' => json_encode(['dashboard']),
        ])->save();

        // Non-super-admin is denied
        $denied = $this->actingAs($regularAdmin)->get('/admin/seo-settings');
        $this->assertContains($denied->getStatusCode(), [302, 403], 'Expected 302 or 403 for non-super-admin, got ' . $denied->getStatusCode() . ': ' . substr((string) $denied->getContent(), 0, 500));

        // Super admin can view & update
        $this->actingAs($superAdmin)->get('/admin/seo-settings')->assertStatus(200);

        $update = $this->actingAs($superAdmin)->post('/admin/seo-settings/update', [
            'seo_open_corpus_indexing' => '1',
            'seo_site_name' => 'Legals Forum',
            'seo_default_title' => "Legals Forum — Ghana's Premier Legal Research Platform",
            'seo_default_description' => 'Authoritative Ghana laws, 1992 Constitution, and court judgments.',
            'seo_google_verification' => 'google-verify-abc123',
            'seo_bing_verification' => 'bing-verify-xyz789',
            'seo_ga4_measurement_id' => 'G-TEST12345',
            'seo_indexnow_key' => 'legalsforum-indexnow-key-2026',
            'seo_canonical_base_url' => 'https://legalsforum.com',
        ]);
        $update->assertRedirect('/admin/seo-settings');

        // Meta tags & GA4 render on homepage
        SeoSettings::clearCache();
        $home = $this->get('/');
        $home->assertStatus(200);
        $html = $home->getContent();
        $this->assertStringContainsString('content="google-verify-abc123"', $html);
        $this->assertStringContainsString('content="bing-verify-xyz789"', $html);
        $this->assertStringContainsString('G-TEST12345', $html);

        // IndexNow verification file serves exact key
        $keyResp = $this->get('/legalsforum-indexnow-key-2026.txt');
        $keyResp->assertStatus(200);
        $this->assertSame('legalsforum-indexnow-key-2026', $keyResp->getContent());

        // Non-matching key returns 404
        $this->get('/wrong-indexnow-key-9999.txt')->assertStatus(404);
    }

    public function test_html_sitemap_page_is_publicly_accessible_and_linked_from_homepage(): void
    {
        $response = $this->get('/sitemap');
        $response->assertStatus(200);
        $html = $response->getContent();

        $this->assertStringContainsString('<h1>Platform Sitemap</h1>', $html);
        $this->assertStringContainsString('<link rel="canonical"', $html);
        $this->assertStringContainsString('/sitemap"', $html);
        $this->assertStringContainsString('property="og:title"', $html);
        $this->assertStringContainsString('"@type":"BreadcrumbList"', $html);
        $this->assertStringContainsString('/constitution/Republic/Ghana/1', $html);
        $this->assertStringContainsString('/new-laws', $html);
        $this->assertStringContainsString('/existing-laws', $html);
        $this->assertStringContainsString('/judgement/Ghana', $html);
        $this->assertStringContainsString('/blog', $html);
        $this->assertStringContainsString('/pricing', $html);
        $this->assertStringContainsString('/sitemap.xml', $html);

        $home = $this->get('/');
        $home->assertStatus(200);
        $this->assertStringContainsString('/sitemap', $home->getContent());

        $staticXml = $this->get('/sitemap-static.xml');
        $staticXml->assertStatus(200);
        $this->assertStringContainsString('/sitemap</loc>', $staticXml->getContent());
    }
}
