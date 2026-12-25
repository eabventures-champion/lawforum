<?php

namespace Tests\Feature;

use App\HomepageEvent;
use App\HomepageEventDownload;
use App\User;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HomepageEventsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        Carbon::setTestNow(Carbon::create(2026, 12, 25, 10, 0, 0));
        $this->setUpSqliteSchema();
        Cache::flush();
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    protected function setUpSqliteSchema(): void
    {
        foreach ([
            'homepage_event_downloads',
            'homepage_events',
            'payment_settings',
            'maintenance_settings',
            'admin_notifications',
            'subscription_team_members',
            'registration_settings',
            'ad_campaigns',
            'users',
            'news_contents',
            'post1992_acts',
            'pre1992_legislation_acts',
            'constitutional_acts',
            'executive_acts',
            'subscriptions',
        ] as $table) {
            Schema::dropIfExists($table);
        }

        Schema::create('users', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('lname')->nullable();
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->unsignedInteger('role_id')->nullable();
            $table->string('user_type')->nullable();
            $table->string('country')->nullable();
            $table->string('phone')->nullable();
            $table->boolean('check_subscription')->default(0);
            $table->unsignedBigInteger('subscription_id')->nullable();
            $table->date('subscription_expiry')->nullable();
            $table->boolean('is_admin')->default(0);
            $table->string('admin_role', 60)->nullable();
            $table->text('admin_permissions')->nullable();
            $table->string('admin_status', 30)->nullable();
            $table->string('status_reason')->nullable();
            $table->boolean('in_all_users')->default(1);
            $table->boolean('migrated_from_data')->default(0);
            $table->timestamps();
        });

        Schema::create('subscriptions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('type')->nullable();
            $table->timestamps();
        });

        Schema::create('news_contents', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('title')->nullable();
            $table->text('extract')->nullable();
            $table->string('news_category')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });

        foreach (['post1992_acts', 'pre1992_legislation_acts', 'constitutional_acts', 'executive_acts'] as $lawTable) {
            Schema::create($lawTable, function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('title')->nullable();
                $table->timestamps();
            });
        }

        foreach (['payment_settings', 'maintenance_settings', 'registration_settings'] as $kvTable) {
            Schema::create($kvTable, function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('key')->unique();
                $table->text('value')->nullable();
                $table->timestamps();
            });
        }

        Schema::create('admin_notifications', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('type')->nullable();
            $table->text('data')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        Schema::create('subscription_team_members', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->unsignedBigInteger('member_id')->nullable();
            $table->string('status', 30)->nullable();
            $table->timestamps();
        });

        Schema::create('ad_campaigns', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('status')->nullable();
            $table->timestamps();
        });

        $migration = require database_path('migrations/2026_12_24_210000_create_homepage_events_table.php');
        $migration->up();

        $downloadsMigration = require database_path('migrations/2026_12_25_003500_create_homepage_event_downloads_table.php');
        $downloadsMigration->up();
    }

    protected function makeSuperAdmin(): User
    {
        $user = (new User())->forceFill([
            'name' => 'Super',
            'lname' => 'Admin',
            'email' => User::SUPER_ADMIN_EMAIL,
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
            'is_admin' => 1,
            'admin_role' => 'super_admin',
            'admin_status' => User::ADMIN_STATUS_ACTIVE,
        ]);
        $user->save();

        return $user;
    }

    protected function makeSubAdmin(): User
    {
        $user = (new User())->forceFill([
            'name' => 'Sub',
            'lname' => 'Admin',
            'email' => 'subadmin@legalsforum.com',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
            'is_admin' => 1,
            'admin_role' => 'administrator',
            'admin_permissions' => ['dashboard', 'site_appearance'],
            'admin_status' => User::ADMIN_STATUS_ACTIVE,
        ]);
        $user->save();

        return $user;
    }

    protected function makeFakePdf(string $name = 'christmas-pack.pdf'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            $name,
            "%PDF-1.4\n1 0 obj << /Type /Catalog >> endobj\n%%EOF"
        );
    }

    public function test_migration_seeds_active_christmas_event(): void
    {
        $event = HomepageEvent::activeForHomepage();
        $this->assertNotNull($event);
        $this->assertSame('christmas-gift-package', $event->slug);
        $this->assertSame('christmas', $event->theme);
        $this->assertSame('FREE GIFT', $event->badge_label);
        $this->assertTrue($event->is_active);
        $this->assertSame('2026-12-24', $event->starts_at->format('Y-m-d'));
        $this->assertSame('2026-12-31', $event->ends_at->format('Y-m-d'));
        $this->assertFalse($event->hasPdfFile());
    }

    public function test_guests_regular_users_and_sub_admins_cannot_manage_events(): void
    {
        $this->get('/admin/homepage-events')->assertRedirect('/login');
        $this->post('/admin/homepage-events', [])->assertRedirect('/login');

        $regular = (new User())->forceFill([
            'name' => 'Regular',
            'email' => 'regular@example.com',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
            'is_admin' => 0,
        ]);
        $regular->save();
        $this->actingAs($regular)->get('/admin/homepage-events')->assertStatus(403);

        $subAdmin = $this->makeSubAdmin();
        $this->actingAs($subAdmin)->get('/admin/homepage-events')->assertRedirect();
        $this->actingAs($subAdmin)->post('/admin/homepage-events', [
            'title' => 'Unauthorized Event',
            'theme' => 'easter',
        ])->assertRedirect();

        $this->actingAs($subAdmin)
            ->get('/admin')
            ->assertStatus(200)
            ->assertDontSee('Event Gift Downloads');

        $this->assertSame(1, HomepageEvent::count());
    }

    public function test_super_admin_can_upload_pdf_create_switch_preview_and_delete_events(): void
    {
        $superAdmin = $this->makeSuperAdmin();
        $christmas = HomepageEvent::where('slug', 'christmas-gift-package')->firstOrFail();

        $this->actingAs($superAdmin)
            ->get('/admin/homepage-events')
            ->assertStatus(200)
            ->assertSee('Homepage Events &amp; Gift Packages', false)
            ->assertSee('Christmas Gift Package')
            ->assertSee('lfevt-svg-christmas')
            ->assertSee('title="Edit event"', false)
            ->assertSee('title="Delete event"', false)
            ->assertSee('title="Pause event"', false);

        // Quick upload PDF to Christmas event
        $this->actingAs($superAdmin)
            ->put('/admin/homepage-events/' . $christmas->id, [
                'quick_pdf_upload' => '1',
                'pdf_file' => $this->makeFakePdf('christmas-legal-guide.pdf'),
            ])
            ->assertRedirect(route('admin.homepage-events.index'))
            ->assertSessionHas('success');

        $christmas->refresh();
        $this->assertTrue($christmas->hasPdfFile());
        $this->assertSame('christmas-legal-guide.pdf', $christmas->file_name);
        $this->assertGreaterThan(0, $christmas->file_size);

        // Preview PDF inline
        $this->actingAs($superAdmin)
            ->get('/admin/homepage-events/' . $christmas->id . '/preview')
            ->assertStatus(200);

        // First-time guest can download free PDF directly (no guest gate!)
        auth()->logout();
        $downloadResp = $this->get('/events/' . $christmas->slug . '/download');
        $downloadResp->assertStatus(200);
        $this->assertStringContainsString('application/pdf', (string) $downloadResp->headers->get('Content-Type'));
        $this->assertSame(1, $christmas->fresh()->downloads_count);

        // Super Admin dashboard displays the live Event Gift Downloads count
        $this->actingAs($superAdmin)
            ->get('/admin')
            ->assertStatus(200)
            ->assertSee('Event Gift Downloads')
            ->assertSee('1 Christmas');

        // Create New Year event & activate it (automatically deactivates Christmas)
        $this->actingAs($superAdmin)
            ->post('/admin/homepage-events', [
                'title' => 'New Year Legal Kit',
                'theme' => 'new_year',
                'badge_label' => 'NEW YEAR',
                'teaser_title' => 'Happy New Year!',
                'teaser_text' => 'Grab your free 2027 legal guide!',
                'starts_at' => '2026-12-25',
                'ends_at' => '2027-01-07',
                'pdf_file' => $this->makeFakePdf('new-year-kit.pdf'),
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.homepage-events.index'))
            ->assertSessionHas('success');

        $this->assertFalse($christmas->fresh()->is_active);
        $newYear = HomepageEvent::where('slug', 'new-year-legal-kit')->firstOrFail();
        $this->assertTrue($newYear->is_active);
        $storedPath = $newYear->file_path;

        // Guest cannot download deactivated Christmas event
        auth()->logout();
        $this->get('/events/' . $christmas->slug . '/download')->assertStatus(404);

        // Rejects missing duration dates
        $this->actingAs($superAdmin)
            ->post('/admin/homepage-events', [
                'title' => 'Missing Dates Event',
                'theme' => 'easter',
            ])
            ->assertSessionHasErrors(['starts_at', 'ends_at']);

        // Rejects non-PDF upload & invalid date range
        $this->actingAs($superAdmin)
            ->post('/admin/homepage-events', [
                'title' => 'Bad Event',
                'theme' => 'easter',
                'starts_at' => '2027-04-10',
                'ends_at' => '2027-04-01',
                'pdf_file' => UploadedFile::fake()->create('notes.txt', 10, 'text/plain'),
            ])
            ->assertSessionHasErrors(['ends_at', 'pdf_file']);

        // Toggle New Year off -> no active event
        $this->actingAs($superAdmin)
            ->post('/admin/homepage-events/' . $newYear->id . '/toggle')
            ->assertRedirect(route('admin.homepage-events.index'));
        $this->assertNull(HomepageEvent::activeForHomepage());

        // Delete New Year event cleans up stored PDF
        $this->actingAs($superAdmin)
            ->delete('/admin/homepage-events/' . $newYear->id)
            ->assertRedirect(route('admin.homepage-events.index'));
        $this->assertFalse(Storage::disk('public')->exists($storedPath));
    }

    public function test_widget_renders_animated_christmas_svg_and_hides_when_inactive(): void
    {
        $rendered = Blade::render('@include("partials._homepage_event_widget")');
        $this->assertStringContainsString('lfHomepageEventRoot', $rendered);
        $this->assertStringContainsString('Merry Christmas!', $rendered);
        $this->assertStringContainsString('FREE GIFT', $rendered);
        $this->assertStringContainsString('lfevt-svg-christmas', $rendered);
        $this->assertStringContainsString('lfevt-tree-group', $rendered);
        $this->assertStringContainsString('lfevt-bells-group', $rendered);
        $this->assertStringContainsString('lfevt-box-group', $rendered);

        HomepageEvent::query()->update(['is_active' => false]);
        request()->attributes->remove('_homepage_event_widget_rendered');
        $hidden = Blade::render('@include("partials._homepage_event_widget")');
        $this->assertStringNotContainsString('lfHomepageEventRoot', $hidden);
    }

    public function test_download_returns_404_when_no_pdf_uploaded(): void
    {
        $christmas = HomepageEvent::where('slug', 'christmas-gift-package')->firstOrFail();
        $this->get('/events/' . $christmas->slug . '/download')->assertStatus(404);
    }

    public function test_super_admin_can_upload_pdf_in_chunks_and_attach_via_token(): void
    {
        $superAdmin = $this->makeSuperAdmin();
        $christmas = HomepageEvent::where('slug', 'christmas-gift-package')->firstOrFail();

        $this->actingAs($superAdmin)
            ->get('/admin/homepage-events')
            ->assertStatus(200)
            ->assertSee('up to 20 MB')
            ->assertSee('max 20 MB');

        $part1 = "%PDF-1.4\n1 0 obj << /Type /Catalog >> endobj\n";
        $part2 = "2 0 obj << /Title (Christmas Gift) >> endobj\n%%EOF";
        $fullPdf = $part1 . $part2;
        $totalSize = strlen($fullPdf);
        $uploadId = 'evt_test_chunk_01';

        $resp1 = $this->actingAs($superAdmin)->postJson('/admin/homepage-events/upload-chunk', [
            'upload_id' => $uploadId,
            'chunk_index' => 0,
            'total_chunks' => 2,
            'file_name' => 'big-christmas-gift.pdf',
            'total_size' => $totalSize,
            'chunk' => UploadedFile::fake()->createWithContent('chunk0.part', $part1),
        ]);
        $resp1->assertStatus(200)->assertJson(['complete' => false, 'chunk_index' => 0]);

        $resp2 = $this->actingAs($superAdmin)->postJson('/admin/homepage-events/upload-chunk', [
            'upload_id' => $uploadId,
            'chunk_index' => 1,
            'total_chunks' => 2,
            'file_name' => 'big-christmas-gift.pdf',
            'total_size' => $totalSize,
            'chunk' => UploadedFile::fake()->createWithContent('chunk1.part', $part2),
        ]);
        $resp2->assertStatus(200)->assertJson(['complete' => true, 'file_name' => 'big-christmas-gift.pdf', 'file_size' => $totalSize]);

        $token = $resp2->json('upload_token');
        $this->assertNotEmpty($token);

        // Attach via token on quick upload
        $this->actingAs($superAdmin)
            ->put('/admin/homepage-events/' . $christmas->id, [
                'quick_pdf_upload' => '1',
                'uploaded_pdf_token' => $token,
            ])
            ->assertRedirect(route('admin.homepage-events.index'))
            ->assertSessionHas('success');

        $christmas->refresh();
        $this->assertTrue($christmas->hasPdfFile());
        $this->assertSame('big-christmas-gift.pdf', $christmas->file_name);
        $this->assertSame($totalSize, $christmas->file_size);
        $this->assertSame($fullPdf, Storage::disk('public')->get($christmas->file_path));

        // Rejects chunk upload over 20 MB
        $this->actingAs($superAdmin)->postJson('/admin/homepage-events/upload-chunk', [
            'upload_id' => 'evt_too_big_01',
            'chunk_index' => 0,
            'total_chunks' => 1,
            'file_name' => 'huge.pdf',
            'total_size' => 21 * 1024 * 1024,
            'chunk' => UploadedFile::fake()->createWithContent('chunk0.part', $part1),
        ])->assertStatus(422)->assertJsonValidationErrors(['total_size']);

        // Rejects non-PDF content disguised with .pdf extension
        $this->actingAs($superAdmin)->postJson('/admin/homepage-events/upload-chunk', [
            'upload_id' => 'evt_fake_pdf_01',
            'chunk_index' => 0,
            'total_chunks' => 1,
            'file_name' => 'fake.pdf',
            'total_size' => 20,
            'chunk' => UploadedFile::fake()->createWithContent('chunk0.part', 'NOT A REAL PDF FILE!'),
        ])->assertStatus(422)->assertJson(['message' => 'The uploaded file is not a valid PDF document.']);
    }

    public function test_event_visibility_and_download_automatically_expire_after_end_date(): void
    {
        $superAdmin = $this->makeSuperAdmin();
        $christmas = HomepageEvent::where('slug', 'christmas-gift-package')->firstOrFail();

        // Upload a valid PDF while active
        $this->actingAs($superAdmin)
            ->put('/admin/homepage-events/' . $christmas->id, [
                'quick_pdf_upload' => '1',
                'pdf_file' => $this->makeFakePdf('christmas-pack.pdf'),
            ])
            ->assertRedirect(route('admin.homepage-events.index'));

        // Test before start date (Dec 23, 2026) -> Scheduled, hidden on homepage
        Carbon::setTestNow(Carbon::create(2026, 12, 23, 12, 0, 0));
        $this->assertNull(HomepageEvent::activeForHomepage());
        $this->assertSame('scheduled', $christmas->fresh()->lifecycleStatus()['code']);
        auth()->logout();
        $this->get('/events/' . $christmas->slug . '/download')->assertStatus(404);
        request()->attributes->remove('_homepage_event_widget_rendered');
        $this->assertStringNotContainsString('lfHomepageEventRoot', Blade::render('@include("partials._homepage_event_widget")'));

        // Test on Dec 25, 2026 -> Live, visible with end date, downloadable
        Carbon::setTestNow(Carbon::create(2026, 12, 25, 12, 0, 0));
        $this->assertNotNull(HomepageEvent::activeForHomepage());
        $this->assertSame('live', $christmas->fresh()->lifecycleStatus()['code']);
        request()->attributes->remove('_homepage_event_widget_rendered');
        $liveWidget = Blade::render('@include("partials._homepage_event_widget")');
        $this->assertStringContainsString('lfHomepageEventRoot', $liveWidget);
        $this->assertStringContainsString('Available free through Dec 31, 2026', $liveWidget);
        $this->get('/events/' . $christmas->slug . '/download')->assertStatus(200);

        // Test on final day (Dec 31, 2026) -> still Live & expires today
        Carbon::setTestNow(Carbon::create(2026, 12, 31, 23, 59, 0));
        $this->assertNotNull(HomepageEvent::activeForHomepage());
        $this->assertSame('Expires today', $christmas->fresh()->durationSummary());
        $this->get('/events/' . $christmas->slug . '/download')->assertStatus(200);

        // Test after expiration (Jan 1, 2027) -> Expired, auto-removed from homepage, download 404
        Carbon::setTestNow(Carbon::create(2027, 1, 1, 0, 1, 0));
        $this->assertNull(HomepageEvent::activeForHomepage());
        $this->assertTrue($christmas->fresh()->isExpired());
        $this->assertSame('expired', $christmas->fresh()->lifecycleStatus()['code']);
        $this->get('/events/' . $christmas->slug . '/download')->assertStatus(404);
        request()->attributes->remove('_homepage_event_widget_rendered');
        $this->assertStringNotContainsString('lfHomepageEventRoot', Blade::render('@include("partials._homepage_event_widget")'));

        // Admin sees Expired badge & cannot re-activate expired event without extending date
        $this->actingAs($superAdmin)
            ->get('/admin/homepage-events')
            ->assertStatus(200)
            ->assertSee('Expired');

        // Pause it then try to re-activate while expired
        $christmas->update(['is_active' => false]);
        $this->actingAs($superAdmin)
            ->post('/admin/homepage-events/' . $christmas->id . '/toggle')
            ->assertRedirect(route('admin.homepage-events.index'))
            ->assertSessionHas('error');
        $this->assertFalse($christmas->fresh()->is_active);

        // Quick duration update extends window
        $this->actingAs($superAdmin)
            ->put('/admin/homepage-events/' . $christmas->id, [
                'quick_duration_update' => '1',
                'starts_at' => '2026-12-24',
                'ends_at' => '2027-01-05',
            ])
            ->assertRedirect(route('admin.homepage-events.index'))
            ->assertSessionHas('success');
        $this->assertSame('2027-01-05', $christmas->fresh()->ends_at->format('Y-m-d'));
        $this->assertFalse($christmas->fresh()->isExpired());
    }

    public function test_future_scheduled_event_auto_activates_when_due_without_hiding_current_event(): void
    {
        $superAdmin = $this->makeSuperAdmin();
        $christmas = HomepageEvent::where('slug', 'christmas-gift-package')->firstOrFail();

        // On Dec 25, 2026, Christmas (Dec 24 - Dec 31) is live
        Carbon::setTestNow(Carbon::create(2026, 12, 25, 10, 0, 0));
        $this->assertSame('christmas-gift-package', HomepageEvent::activeForHomepage()->slug);

        // Schedule New Year event (Jan 1 - Jan 31, 2027) with auto-activation enabled
        $this->actingAs($superAdmin)
            ->post('/admin/homepage-events', [
                'title' => 'New Year Legal Starter Kit',
                'theme' => 'new_year',
                'badge_label' => 'NEW YEAR',
                'teaser_title' => 'Happy New Year!',
                'teaser_text' => 'Claim your free New Year legal guide!',
                'starts_at' => '2027-01-01',
                'ends_at' => '2027-01-31',
                'pdf_file' => $this->makeFakePdf('new-year-guide.pdf'),
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.homepage-events.index'))
            ->assertSessionHas('success', 'Homepage event "New Year Legal Starter Kit" is scheduled and will automatically go live on Jan 1, 2027.');

        $newYear = HomepageEvent::where('slug', 'new-year-legal-starter-kit')->firstOrFail();

        // Christmas remains active & live; New Year stays enabled & scheduled
        $this->assertTrue($christmas->fresh()->is_active);
        $this->assertTrue($newYear->fresh()->is_active);
        $this->assertSame('live', $christmas->fresh()->lifecycleStatus()['code']);
        $this->assertSame('scheduled', $newYear->fresh()->lifecycleStatus()['code']);
        $this->assertSame('christmas-gift-package', HomepageEvent::activeForHomepage()->slug);

        // Travel to Jan 1, 2027 -> Christmas auto-expires and New Year automatically goes live!
        Carbon::setTestNow(Carbon::create(2027, 1, 1, 0, 5, 0));
        $this->assertSame('expired', $christmas->fresh()->lifecycleStatus()['code']);
        $this->assertSame('live', $newYear->fresh()->lifecycleStatus()['code']);
        $this->assertSame('new-year-legal-starter-kit', HomepageEvent::activeForHomepage()->slug);

        auth()->logout();
        request()->attributes->remove('_homepage_event_widget_rendered');
        $widgetHtml = Blade::render('@include("partials._homepage_event_widget")');
        $this->assertStringContainsString('Happy New Year!', $widgetHtml);
        $this->assertStringContainsString('lfevt-svg-newyear', $widgetHtml);
        $this->get('/events/' . $newYear->slug . '/download')->assertStatus(200);

        // Travel to Feb 1, 2027 -> New Year automatically expires
        Carbon::setTestNow(Carbon::create(2027, 2, 1, 0, 5, 0));
        $this->assertNull(HomepageEvent::activeForHomepage());
        $this->assertSame('expired', $newYear->fresh()->lifecycleStatus()['code']);
    }

    public function test_download_tracking_distinguishes_unique_visitors_from_repeat_downloads(): void
    {
        $superAdmin = $this->makeSuperAdmin();
        $christmas = HomepageEvent::where('slug', 'christmas-gift-package')->firstOrFail();

        $this->actingAs($superAdmin)
            ->put('/admin/homepage-events/' . $christmas->id, [
                'quick_pdf_upload' => '1',
                'pdf_file' => $this->makeFakePdf('christmas-pack.pdf'),
            ])
            ->assertRedirect(route('admin.homepage-events.index'));

        auth()->logout();

        // Guest A downloads 3 times from same IP (cookie + no cookie still deduplicated by IP)
        $r1 = $this->withServerVariables(['REMOTE_ADDR' => '102.176.1.10'])
            ->get('/events/' . $christmas->slug . '/download');
        $r1->assertStatus(200);
        $guestACookie = $r1->getCookie(HomepageEventDownload::VISITOR_COOKIE);
        $this->assertNotNull($guestACookie);

        $this->withServerVariables(['REMOTE_ADDR' => '102.176.1.10'])
            ->withCookie(HomepageEventDownload::VISITOR_COOKIE, $guestACookie->getValue())
            ->get('/events/' . $christmas->slug . '/download')
            ->assertStatus(200);

        $this->withServerVariables(['REMOTE_ADDR' => '102.176.1.10'])
            ->withCookie(HomepageEventDownload::VISITOR_COOKIE, '')
            ->get('/events/' . $christmas->slug . '/download')
            ->assertStatus(200);

        // Guest B downloads once from a different IP with a fresh browser (no cookie)
        $this->withServerVariables(['REMOTE_ADDR' => '154.160.5.22'])
            ->withCookie(HomepageEventDownload::VISITOR_COOKIE, '')
            ->get('/events/' . $christmas->slug . '/download')
            ->assertStatus(200);

        // Logged-in Member C downloads twice from 2 different IPs (still 1 unique person!)
        $member = (new User())->forceFill([
            'name' => 'Ama',
            'lname' => 'Mensah',
            'email' => 'ama@example.com',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
            'is_admin' => 0,
        ]);
        $member->save();

        $this->actingAs($member)
            ->withServerVariables(['REMOTE_ADDR' => '41.215.10.1'])
            ->get('/events/' . $christmas->slug . '/download')
            ->assertStatus(200);

        $this->actingAs($member)
            ->withServerVariables(['REMOTE_ADDR' => '41.215.10.2'])
            ->get('/events/' . $christmas->slug . '/download')
            ->assertStatus(200);

        // Totals: 6 downloads = 3 unique visitors + 3 repeat downloads
        $this->assertSame(6, $christmas->fresh()->downloads_count);
        $this->assertSame(6, HomepageEventDownload::count());
        $this->assertSame(3, HomepageEventDownload::where('is_repeat', false)->count());
        $this->assertSame(3, HomepageEventDownload::where('is_repeat', true)->count());

        // Super Admin events page shows exact unique/repeat counts & visitor breakdown
        $this->actingAs($superAdmin)
            ->get('/admin/homepage-events')
            ->assertStatus(200)
            ->assertSee('Visitor Download Breakdown')
            ->assertSee('3 unique')
            ->assertSee('3 repeat')
            ->assertSee('Ama Mensah')
            ->assertSee('102.176.1.10')
            ->assertSee('154.160.5.22')
            ->assertSee('3&times; Repeat', false)
            ->assertSee('2&times; Repeat', false)
            ->assertSee('1&times; Unique', false);

        // Dashboard card shows unique count too
        $this->actingAs($superAdmin)
            ->get('/admin')
            ->assertStatus(200)
            ->assertSee('Event Gift Downloads')
            ->assertSee('3 unique');
    }
}
