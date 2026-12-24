<?php

namespace Tests\Feature;

use App\TawkWeeklyVisit;
use App\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class TawkWeeklyVisitsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->setUpSqliteSchema();
        Cache::flush();
    }

    protected function setUpSqliteSchema(): void
    {
        foreach ([
            'tawk_weekly_visits',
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

        Schema::create('payment_settings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        Schema::create('maintenance_settings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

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

        Schema::create('registration_settings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        Schema::create('ad_campaigns', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('status')->nullable();
            $table->timestamps();
        });

        $migration = require database_path('migrations/2026_12_24_180000_create_tawk_weekly_visits_table.php');
        $migration->up();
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
            'admin_permissions' => ['dashboard', 'users', 'site_appearance'],
            'admin_status' => User::ADMIN_STATUS_ACTIVE,
        ]);
        $user->save();

        return $user;
    }

    public function test_migration_seeds_starter_records_and_analytics_are_accurate(): void
    {
        $this->assertSame(5, TawkWeeklyVisit::count());

        $analytics = TawkWeeklyVisit::buildAnalytics(2026);

        $this->assertSame(758, $analytics['summary']['total_visits']);
        $this->assertSame(5, $analytics['summary']['weeks_count']);
        $this->assertEquals(151.6, $analytics['summary']['weekly_avg']);
        $this->assertSame(292, $analytics['summary']['peak_week']['visits']);
        $this->assertSame('Aug 17–23', $analytics['summary']['peak_week']['label']);
        $this->assertSame(248, $analytics['summary']['latest_week']['visits']);
        $this->assertSame('Dec 14–20', $analytics['summary']['latest_week']['label']);
        $this->assertSame(['September', 'October', 'November'], $analytics['summary']['missing_months']);
        $this->assertSame(9, $analytics['summary']['first_missing_month']);

        // Monthly rollup checks
        $this->assertCount(2, $analytics['monthly_series']);
        $aug = $analytics['monthly_series'][0];
        $dec = $analytics['monthly_series'][1];

        $this->assertSame('August', $aug['month_name']);
        $this->assertSame(510, $aug['total_visits']);
        $this->assertSame(4, $aug['weeks_logged']);
        $this->assertSame(5, $aug['expected_weeks']);
        $this->assertEquals(127.5, $aug['avg_visits']);

        $this->assertSame('December', $dec['month_name']);
        $this->assertSame(248, $dec['total_visits']);
        $this->assertSame(1, $dec['weeks_logged']);
        $this->assertSame(4, $dec['expected_weeks']);

        // Weekly moving average & WoW checks
        $weekly = $analytics['weekly_series'];
        $this->assertNull($weekly[0]['wow_diff']);
        $this->assertEquals(180.0, $weekly[0]['moving_avg']);

        $this->assertSame(112, $weekly[1]['wow_diff']);
        $this->assertEquals(62.2, $weekly[1]['wow_pct']);
        $this->assertEquals(236.0, $weekly[1]['moving_avg']);

        $this->assertSame(-276, $weekly[2]['wow_diff']);
        $this->assertEquals(-94.5, $weekly[2]['wow_pct']);
        $this->assertEquals(162.7, $weekly[2]['moving_avg']);

        $this->assertSame(6, $weekly[3]['wow_diff']);
        $this->assertEquals(37.5, $weekly[3]['wow_pct']);
        $this->assertEquals(110.0, $weekly[3]['moving_avg']);

        $this->assertSame(226, $weekly[4]['wow_diff']);
        $this->assertEquals(1027.3, $weekly[4]['wow_pct']);
        $this->assertEquals(95.3, $weekly[4]['moving_avg']);
    }

    public function test_guests_regular_users_and_sub_admins_cannot_access_tawk_visits(): void
    {
        $this->get('/admin/tawk-visits')->assertRedirect('/login');
        $this->post('/admin/tawk-visits', [])->assertRedirect('/login');
        $this->post('/admin/tawk-visits/batch', [])->assertRedirect('/login');
        $this->get('/admin/tawk-visits/export')->assertRedirect('/login');

        $regular = (new User())->forceFill([
            'name' => 'Regular',
            'email' => 'regular@example.com',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
            'is_admin' => 0,
        ]);
        $regular->save();

        $this->actingAs($regular)->get('/admin/tawk-visits')->assertStatus(403);
        $this->actingAs($regular)->post('/admin/tawk-visits', [
            'week_start' => '2026-09-07',
            'week_end' => '2026-09-13',
            'visits' => 100,
        ])->assertStatus(403);

        $subAdmin = $this->makeSubAdmin();
        $this->actingAs($subAdmin)->get('/admin/tawk-visits')->assertRedirect();
        $this->actingAs($subAdmin)->post('/admin/tawk-visits', [
            'week_start' => '2026-09-07',
            'week_end' => '2026-09-13',
            'visits' => 100,
        ])->assertRedirect();

        $this->actingAs($subAdmin)
            ->get('/admin')
            ->assertStatus(200)
            ->assertDontSee('Tawk.to Weekly Visits Progress');

        $this->assertSame(5, TawkWeeklyVisit::count());
    }

    public function test_super_admin_can_view_dashboard_and_dedicated_page(): void
    {
        $superAdmin = $this->makeSuperAdmin();

        $this->actingAs($superAdmin)
            ->get('/admin')
            ->assertStatus(200)
            ->assertSee('Tawk.to Weekly Visits Progress')
            ->assertSee('758')
            ->assertSee('Quick Log Week');

        $this->actingAs($superAdmin)
            ->get('/admin/tawk-visits')
            ->assertStatus(200)
            ->assertSee('Tawk.to Weekly Visits Analytics')
            ->assertSee('Monthly Batch Quick-Fill (2026)')
            ->assertSee('Print Report')
            ->assertSee('printTawkReport()')
            ->assertSee('Aug 10 – Aug 16, 2026')
            ->assertSee('Dec 14 – Dec 20, 2026')
            ->assertSee('292');
    }

    public function test_super_admin_can_create_upsert_update_and_delete_week(): void
    {
        $superAdmin = $this->makeSuperAdmin();

        // Create new week
        $this->actingAs($superAdmin)
            ->post('/admin/tawk-visits', [
                'week_start' => '2026-09-07',
                'week_end' => '2026-09-13',
                'visits' => 145,
                'notes' => 'Launch newsletter',
            ])
            ->assertRedirect(route('admin.tawk-visits.index', ['year' => 2026, 'entry_month' => 9]))
            ->assertSessionHas('success');

        $this->assertSame(6, TawkWeeklyVisit::count());
        $created = TawkWeeklyVisit::where('week_start', '2026-09-07')->firstOrFail();
        $this->assertSame(145, $created->visits);
        $this->assertSame('Launch newsletter', $created->notes);

        // Upsert on duplicate week_start
        $this->actingAs($superAdmin)
            ->post('/admin/tawk-visits', [
                'week_start' => '2026-09-07',
                'week_end' => '2026-09-13',
                'visits' => 190,
                'notes' => 'Revised count',
                'redirect_to' => 'dashboard',
            ])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('success');

        $this->assertSame(6, TawkWeeklyVisit::count());
        $this->assertSame(190, $created->fresh()->visits);

        // Update via PUT
        $this->actingAs($superAdmin)
            ->put('/admin/tawk-visits/' . $created->id, [
                'week_start' => '2026-09-07',
                'week_end' => '2026-09-13',
                'visits' => 210,
                'report_year' => 2026,
                'report_month' => 9,
                'notes' => 'Final count',
            ])
            ->assertRedirect(route('admin.tawk-visits.index', ['year' => 2026, 'entry_month' => 9]))
            ->assertSessionHas('success');

        $this->assertSame(210, $created->fresh()->visits);

        // Validation rejects week_end before week_start and negative visits
        $this->actingAs($superAdmin)
            ->from('/admin/tawk-visits')
            ->post('/admin/tawk-visits', [
                'week_start' => '2026-09-14',
                'week_end' => '2026-09-10',
                'visits' => -5,
            ])
            ->assertSessionHasErrors(['week_end', 'visits']);

        // Delete
        $this->actingAs($superAdmin)
            ->delete('/admin/tawk-visits/' . $created->id)
            ->assertRedirect(route('admin.tawk-visits.index', ['year' => 2026, 'entry_month' => 9]))
            ->assertSessionHas('success');

        $this->assertSame(5, TawkWeeklyVisit::count());
    }

    public function test_super_admin_can_batch_save_month_skipping_blanks_and_keeping_zero(): void
    {
        $superAdmin = $this->makeSuperAdmin();

        $this->actingAs($superAdmin)
            ->post('/admin/tawk-visits/batch', [
                'report_year' => 2026,
                'report_month' => 9,
                'entries' => [
                    ['week_start' => '2026-09-07', 'week_end' => '2026-09-13', 'visits' => '120', 'notes' => 'Week 1'],
                    ['week_start' => '2026-09-14', 'week_end' => '2026-09-20', 'visits' => '', 'notes' => 'Should skip'],
                    ['week_start' => '2026-09-21', 'week_end' => '2026-09-27', 'visits' => '0', 'notes' => 'Zero week'],
                    ['week_start' => '2026-09-28', 'week_end' => '2026-10-04', 'visits' => null, 'notes' => ''],
                ],
            ])
            ->assertRedirect(route('admin.tawk-visits.index', ['year' => 2026, 'entry_month' => 9]))
            ->assertSessionHas('success');

        $this->assertSame(7, TawkWeeklyVisit::count());
        $this->assertSame(120, TawkWeeklyVisit::where('week_start', '2026-09-07')->value('visits'));
        $this->assertSame(0, TawkWeeklyVisit::where('week_start', '2026-09-21')->value('visits'));
        $this->assertNull(TawkWeeklyVisit::where('week_start', '2026-09-14')->first());
        $this->assertNull(TawkWeeklyVisit::where('week_start', '2026-09-28')->first());
    }

    public function test_csv_export_returns_valid_csv_and_neutralizes_formula_injection(): void
    {
        $superAdmin = $this->makeSuperAdmin();

        TawkWeeklyVisit::create([
            'report_year' => 2026,
            'report_month' => 9,
            'week_start' => '2026-09-07',
            'week_end' => '2026-09-13',
            'visits' => 99,
            'notes' => '=SUM(A1:A2)',
        ]);

        $response = $this->actingAs($superAdmin)->get('/admin/tawk-visits/export?year=2026');
        $response->assertStatus(200);
        $this->assertStringContainsString('text/csv', (string) $response->headers->get('Content-Type'));

        $content = $response->streamedContent();
        $this->assertStringContainsString('Year,Month,"Week Start","Week End","Date Range",Visits', $content);
        $this->assertStringContainsString('2026,August,2026-08-17,2026-08-23', $content);
        $this->assertStringContainsString("'=SUM(A1:A2)", $content);
    }
}
