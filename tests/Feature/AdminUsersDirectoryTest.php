<?php

namespace Tests\Feature;

use App\AdminNotification;
use App\Services\RegistrationGuard;
use App\Subscription;
use App\SubscriptionTeamMember;
use App\User;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class AdminUsersDirectoryTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->setUpSqliteSchema();

        Mail::fake();
        Notification::fake();

        RateLimiter::clear('reg-ip-min:127.0.0.1');
        RateLimiter::clear('reg-ip-hr:127.0.0.1');

        config([
            'services.turnstile.enabled' => false,
            'registration_protection.timing_enabled' => true,
            'registration_protection.min_submit_seconds' => 3,
            'registration_protection.check_email_dns' => false,
        ]);
    }

    protected function setUpSqliteSchema(): void
    {
        Schema::dropIfExists('subscription_team_members');
        Schema::dropIfExists('subscriptions');
        Schema::dropIfExists('payment_settings');
        Schema::dropIfExists('maintenance_settings');
        Schema::dropIfExists('demo_settings');
        Schema::dropIfExists('researcher_types');
        Schema::dropIfExists('registration_settings');
        Schema::dropIfExists('admin_notifications');
        Schema::dropIfExists('users');

        Schema::create('users', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('lname')->nullable();
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('country')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->unsignedInteger('role_id')->nullable();
            $table->string('user_type')->nullable();
            $table->string('admin_role', 60)->nullable();
            $table->text('admin_permissions')->nullable();
            $table->string('admin_status', 30)->nullable();
            $table->text('status_reason')->nullable();
            $table->timestamp('status_updated_at')->nullable();
            $table->string('researcher_type')->nullable();
            $table->string('researcher_type_other')->nullable();
            $table->string('id_card_no', 100)->nullable();
            $table->unsignedSmallInteger('year_of_completion')->nullable();
            $table->string('institution')->nullable();
            $table->boolean('check_subscription')->default(0);
            $table->unsignedBigInteger('subscription_id')->nullable();
            $table->date('subscription_expiry')->nullable();
            $table->boolean('registration_locked')->default(false);
            $table->timestamp('reclaimed_at')->nullable();
            $table->json('data_migration_snapshot')->nullable();
            $table->boolean('in_all_users')->default(false);
            $table->boolean('is_demo_mode')->default(false);
            $table->timestamp('demo_started_at')->nullable();
            $table->timestamp('demo_custom_end_at')->nullable();
            $table->unsignedInteger('demo_custom_total_days')->nullable();
            $table->boolean('demo_extended')->default(false);
            $table->boolean('demo_used')->default(false);
            $table->timestamp('demo_expiry_notified_at')->nullable();
            $table->timestamp('demo_extension_started_notified_at')->nullable();
            $table->timestamp('demo_extension_notified_at')->nullable();
            $table->timestamp('demo_final_expired_notified_at')->nullable();
            $table->timestamps();
        });

        Schema::create('subscriptions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('type')->nullable();
            $table->decimal('price', 10, 2)->default(0);
            $table->unsignedInteger('max_users')->default(1);
            $table->timestamps();
        });

        Schema::create('subscription_team_members', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->unsignedBigInteger('member_id')->nullable();
            $table->string('email')->nullable();
            $table->string('invite_token')->nullable();
            $table->string('status')->default('pending');
            $table->timestamp('accepted_at')->nullable();
            $table->timestamps();
        });

        Schema::create('admin_notifications', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('type')->nullable();
            $table->text('data')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        Schema::create('registration_settings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        Schema::create('researcher_types', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('demo_settings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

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
            $table->string('label')->nullable();
            $table->string('type')->nullable();
            $table->timestamps();
        });
    }

    protected function makeSuperAdmin(): User
    {
        return User::create([
            'name' => 'Super',
            'lname' => 'Admin',
            'email' => User::SUPER_ADMIN_EMAIL,
            'password' => bcrypt('AdminPass123!'),
            'role_id' => 1,
            'admin_role' => 'super_admin',
            'admin_status' => User::ADMIN_STATUS_ACTIVE,
            'email_verified_at' => now(),
            'registration_locked' => true,
            'in_all_users' => true,
        ]);
    }

    protected function validPayload(array $overrides = []): array
    {
        $tsField = RegistrationGuard::timestampFieldName();
        $hpField = RegistrationGuard::honeypotFieldName();

        return array_merge([
            'name' => 'Kwame',
            'lname' => 'Addo',
            'country' => 'Ghana',
            'phone' => '+233241234567',
            'email' => 'kwame.new@example.com',
            'user_type' => 'lawyer',
            'password' => 'SecretPass123!',
            'password_confirmation' => 'SecretPass123!',
            $tsField => RegistrationGuard::generateTimestampToken(now()->subSeconds(10)->timestamp),
            $hpField => '',
        ], $overrides);
    }

    public function test_admin_users_table_shows_created_at_signup_date_and_time_below_subscription_status(): void
    {
        $admin = $this->makeSuperAdmin();

        $activeTime = Carbon::create(2026, 12, 20, 14, 35, 10);
        $activeUser = User::create([
            'name' => 'Active',
            'lname' => 'Subscriber',
            'email' => 'active.sub@example.com',
            'password' => bcrypt('SecretPass123!'),
            'user_type' => 'lawyer',
            'check_subscription' => 1,
            'subscription_expiry' => now()->addDays(30)->toDateString(),
            'in_all_users' => true,
        ]);
        $activeUser->forceFill(['created_at' => $activeTime])->save();

        $inactiveTime = Carbon::create(2026, 12, 18, 9, 5, 42);
        $inactiveUser = User::create([
            'name' => 'Inactive',
            'lname' => 'Member',
            'email' => 'inactive.mem@example.com',
            'password' => bcrypt('SecretPass123!'),
            'user_type' => 'researcher',
            'check_subscription' => 0,
            'in_all_users' => true,
        ]);
        $inactiveUser->forceFill(['created_at' => $inactiveTime])->save();

        $migratedOriginalTime = Carbon::create(2026, 1, 17, 19, 20, 0);
        $migratedAtTime = Carbon::create(2026, 12, 24, 11, 14, 0);
        $migratedUser = User::create([
            'name' => 'Bedima',
            'lname' => 'Duut',
            'email' => 'bedima.test@example.com',
            'password' => bcrypt('SecretPass123!'),
            'user_type' => 'researcher',
            'check_subscription' => 0,
            'reclaimed_at' => $migratedAtTime,
            'in_all_users' => true,
        ]);
        $migratedUser->forceFill(['created_at' => $migratedOriginalTime])->save();

        $response = $this->actingAs($admin)->get('/admin/users');

        $response->assertStatus(200);
        $response->assertSee($activeTime->format('M d, Y · g:i A'), false);
        $response->assertSee('Signed up on ' . $activeTime->format('M d, Y g:i:s A'), false);
        $response->assertSee($inactiveTime->format('M d, Y · g:i A'), false);
        $response->assertSee('Signed up on ' . $inactiveTime->format('M d, Y g:i:s A'), false);
        $response->assertSee($migratedAtTime->format('M d, Y · g:i A'), false);
        $response->assertSee('Migrated / registered on ' . $migratedAtTime->format('M d, Y g:i:s A'), false);
        $response->assertSee('Data: ' . $migratedOriginalTime->format('M d, Y · g:i A'), false);
    }

    public function test_new_and_reclaimed_registrations_appear_in_all_users_not_data(): void
    {
        $admin = $this->makeSuperAdmin();

        // Pre-existing legacy Data account eligible for one-time reclaim
        $legacy = User::create([
            'name' => 'Legacy',
            'lname' => 'Archive',
            'email' => 'legacy.reclaim@example.com',
            'phone' => '+233240000111',
            'country' => 'Ghana',
            'password' => bcrypt('OldPass123!'),
            'registration_locked' => false,
            'in_all_users' => false,
        ]);
        $legacy->forceFill(['created_at' => Carbon::create(2022, 5, 1, 10, 0, 0)])->save();

        // 1. Fresh registration
        $freshResp = $this->post('/register', $this->validPayload([
            'email' => 'fresh.user@example.com',
            'phone' => '+233241234901',
        ]));
        $freshResp->assertRedirect(route('register.choose-plan'));
        auth()->logout();

        // 2. Reclaimed legacy registration
        $reclaimResp = $this->post('/register', $this->validPayload([
            'name' => 'Reclaimed',
            'lname' => 'User',
            'email' => 'legacy.reclaim@example.com',
            'phone' => '+233241234902',
        ]));
        $reclaimResp->assertRedirect(route('register.choose-plan'));
        auth()->logout();

        $freshUser = User::where('email', 'fresh.user@example.com')->firstOrFail();
        $reclaimedUser = User::where('email', 'legacy.reclaim@example.com')->firstOrFail();

        $this->assertTrue((bool) $freshUser->in_all_users);
        $this->assertTrue((bool) $reclaimedUser->in_all_users);

        $allUsersResp = $this->actingAs($admin)->get('/admin/users');
        $allUsersResp->assertStatus(200);
        $allUsersResp->assertSee('fresh.user@example.com');
        $allUsersResp->assertSee('legacy.reclaim@example.com');

        $dataUsersResp = $this->actingAs($admin)->get('/admin/users?filter=data');
        $dataUsersResp->assertStatus(200);
        $dataUsersResp->assertDontSee('fresh.user@example.com');
        $dataUsersResp->assertDontSee('legacy.reclaim@example.com');
    }

    public function test_user_create_defaults_in_all_users_to_true_unless_explicitly_false(): void
    {
        $defaulted = User::create([
            'name' => 'Default',
            'lname' => 'User',
            'email' => 'default.inall@example.com',
            'password' => bcrypt('SecretPass123!'),
        ]);

        $explicitFalse = User::create([
            'name' => 'Archive',
            'lname' => 'Row',
            'email' => 'archive.row@example.com',
            'password' => bcrypt('SecretPass123!'),
            'in_all_users' => false,
        ]);

        $this->assertTrue((bool) $defaulted->fresh()->in_all_users);
        $this->assertFalse((bool) $explicitFalse->fresh()->in_all_users);
    }

    public function test_sync_new_registrations_promotes_post_dec16_and_preserves_legacy_locked_rows(): void
    {
        $newLocked = User::create([
            'name' => 'Recent',
            'lname' => 'Signup',
            'email' => 'recent.locked@example.com',
            'password' => bcrypt('SecretPass123!'),
            'registration_locked' => true,
            'in_all_users' => false,
        ]);
        $newLocked->forceFill(['created_at' => '2026-12-17 15:00:00'])->save();

        $reclaimedOld = User::create([
            'name' => 'Reclaimed',
            'lname' => 'Old',
            'email' => 'reclaimed.old@example.com',
            'password' => bcrypt('SecretPass123!'),
            'registration_locked' => true,
            'reclaimed_at' => '2026-12-17 16:00:00',
            'in_all_users' => false,
        ]);
        $reclaimedOld->forceFill(['created_at' => '2021-01-10 10:00:00'])->save();

        $legacyLocked = User::create([
            'name' => 'Legacy',
            'lname' => 'Locked',
            'email' => 'legacy.locked@example.com',
            'password' => bcrypt('SecretPass123!'),
            'registration_locked' => true,
            'in_all_users' => false,
        ]);
        $legacyLocked->forceFill(['created_at' => '2020-11-26 11:46:18'])->save();

        User::syncNewRegistrationsToAllUsers();

        $this->assertTrue((bool) $newLocked->fresh()->in_all_users);
        $this->assertTrue((bool) $reclaimedOld->fresh()->in_all_users);
        $this->assertFalse((bool) $legacyLocked->fresh()->in_all_users);
    }

    public function test_admin_users_table_is_ordered_by_effective_signup_or_migration_timestamp_newest_first(): void
    {
        $admin = $this->makeSuperAdmin();
        $admin->forceFill(['created_at' => Carbon::create(2026, 1, 1, 8, 0, 0)])->save();

        // Migrated Data user: original created_at is oldest, but reclaimed_at is newest — must appear FIRST
        $migratedLatest = User::create([
            'name' => 'Migrated',
            'lname' => 'Latest',
            'email' => 'migrated.latest@example.com',
            'password' => bcrypt('SecretPass123!'),
            'reclaimed_at' => Carbon::create(2026, 12, 24, 12, 0, 0),
            'in_all_users' => true,
        ]);
        $migratedLatest->forceFill(['created_at' => Carbon::create(2026, 1, 17, 19, 20, 0)])->save();

        // Brand-new signup created Dec 23 — must appear SECOND
        $newest = User::create([
            'name' => 'Newest',
            'lname' => 'Signup',
            'email' => 'newest.signup@example.com',
            'password' => bcrypt('SecretPass123!'),
            'in_all_users' => true,
        ]);
        $newest->forceFill(['created_at' => Carbon::create(2026, 12, 23, 18, 30, 0)])->save();

        // Created Dec 19 — must appear THIRD
        $middle = User::create([
            'name' => 'Middle',
            'lname' => 'Signup',
            'email' => 'middle.signup@example.com',
            'password' => bcrypt('SecretPass123!'),
            'in_all_users' => true,
        ]);
        $middle->forceFill(['created_at' => Carbon::create(2026, 12, 19, 14, 15, 0)])->save();

        $response = $this->actingAs($admin)->get('/admin/users');

        $response->assertStatus(200);
        $response->assertSeeInOrder([
            'migrated.latest@example.com',
            'newest.signup@example.com',
            'middle.signup@example.com',
            User::SUPER_ADMIN_EMAIL,
        ]);
    }

    public function test_legacy_data_user_upgrading_role_and_verifying_migrates_to_all_users_with_badge(): void
    {
        $admin = $this->makeSuperAdmin();
        $admin->forceFill(['created_at' => Carbon::create(2026, 7, 3, 0, 48, 25)])->save();

        $returningUser = User::create([
            'name' => 'Bedima',
            'lname' => 'Duut',
            'email' => 'bmd100@example.edu',
            'country' => 'Ghana',
            'password' => bcrypt('SecretPass123!'),
            'user_type' => null,
            'registration_locked' => false,
            'in_all_users' => false,
            'email_verified_at' => null,
        ]);
        $returningUser->forceFill(['created_at' => Carbon::create(2026, 1, 17, 19, 20, 0)])->save();

        $upgradeResp = $this->actingAs($returningUser)->post('/account/upgrade-role', [
            'user_type' => 'researcher',
            'researcher_type' => 'Academic Researcher',
        ]);
        $upgradeResp->assertRedirect(route('verification.notice'));

        $verifyUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $returningUser->id, 'hash' => sha1($returningUser->getEmailForVerification())]
        );

        $this->actingAs($returningUser->fresh())->get($verifyUrl)->assertRedirect('/home');

        $returningUser->refresh();
        $this->assertTrue((bool) $returningUser->in_all_users);
        $this->assertTrue((bool) $returningUser->registration_locked);
        $this->assertTrue($returningUser->isMigratedFromData());
        $this->assertNotNull($returningUser->reclaimed_at);

        $allResp = $this->actingAs($admin)->get('/admin/users');
        $allResp->assertStatus(200);
        $allResp->assertSee('bmd100@example.edu');
        $allResp->assertSee('Migrated from Data');
        $allResp->assertSee('Data: Jan 17, 2026 · 7:20 PM', false);
        $allResp->assertSeeInOrder([
            'bmd100@example.edu',
            User::SUPER_ADMIN_EMAIL,
        ]);

        $dataResp = $this->actingAs($admin)->get('/admin/users?filter=data');
        $dataResp->assertStatus(200);
        $dataResp->assertDontSee('bmd100@example.edu');
    }

    public function test_sync_promotes_already_verified_or_notified_returning_data_users_after_dec18(): void
    {
        $bedima = User::create([
            'name' => 'Bedima',
            'lname' => 'Duut',
            'email' => 'bmd100@georgetown.example',
            'country' => 'Ghana',
            'password' => bcrypt('SecretPass123!'),
            'user_type' => 'researcher',
            'registration_locked' => false,
            'reclaimed_at' => null,
            'in_all_users' => false,
            'email_verified_at' => Carbon::create(2026, 12, 24, 11, 14, 0),
            'demo_started_at' => Carbon::create(2026, 12, 24, 11, 14, 0),
        ]);
        $bedima->forceFill(['created_at' => Carbon::create(2026, 1, 17, 19, 20, 0)])->save();

        $notification = AdminNotification::create([
            'type' => 'signup',
            'data' => [
                'user_id' => $bedima->id,
                'name' => 'Bedima Duut',
                'email' => $bedima->email,
                'country' => 'Ghana',
                'verified' => true,
            ],
        ]);
        $notification->forceFill(['created_at' => Carbon::create(2026, 12, 24, 11, 14, 0)])->save();

        $preDec18 = User::create([
            'name' => 'Older',
            'lname' => 'Verified',
            'email' => 'older.verified@example.com',
            'password' => bcrypt('SecretPass123!'),
            'user_type' => 'researcher',
            'registration_locked' => false,
            'reclaimed_at' => null,
            'in_all_users' => false,
            'email_verified_at' => Carbon::create(2026, 12, 16, 2, 18, 44),
        ]);
        $preDec18->forceFill(['created_at' => Carbon::create(2026, 12, 16, 2, 18, 36)])->save();

        User::syncNewRegistrationsToAllUsers();

        $bedima->refresh();
        $this->assertTrue((bool) $bedima->in_all_users);
        $this->assertTrue((bool) $bedima->registration_locked);
        $this->assertTrue($bedima->isMigratedFromData());
        $this->assertSame('2026-12-24 11:14:00', $bedima->reclaimed_at->format('Y-m-d H:i:s'));

        $preDec18->refresh();
        $this->assertFalse((bool) $preDec18->in_all_users);
    }

    public function test_account_holder_badge_and_privilege_require_active_non_expired_paid_multi_user_subscription(): void
    {
        $admin = $this->makeSuperAdmin();
        $admin->forceFill(['created_at' => Carbon::create(2026, 1, 1, 8, 0, 0)])->save();

        $teamPlan = Subscription::create([
            'type' => 'Team Plan',
            'price' => 250,
            'max_users' => 5,
        ]);

        $soloPlan = Subscription::create([
            'type' => 'Solo Plan',
            'price' => 100,
            'max_users' => 1,
        ]);

        // 1. Active paid multi-user subscriber — SHOULD be Account Holder
        $activeTeamOwner = User::create([
            'name' => 'Active',
            'lname' => 'TeamOwner',
            'email' => 'active.teamowner@example.com',
            'password' => bcrypt('SecretPass123!'),
            'user_type' => 'lawyer',
            'check_subscription' => 1,
            'subscription_id' => $teamPlan->id,
            'subscription_expiry' => now()->addDays(30)->toDateString(),
            'in_all_users' => true,
        ]);

        // 2. Expired paid multi-user subscriber — MUST be stripped of Account Holder privilege
        $expiredTeamOwner = User::create([
            'name' => 'Expired',
            'lname' => 'TeamOwner',
            'email' => 'expired.teamowner@example.com',
            'password' => bcrypt('SecretPass123!'),
            'user_type' => 'lawyer',
            'check_subscription' => 1,
            'subscription_id' => $teamPlan->id,
            'subscription_expiry' => now()->subDay()->toDateString(),
            'in_all_users' => true,
        ]);

        // 3. Active Demo user — retains 3-seat demo collaboration, NO Account Holder badge
        $activeDemoUser = User::create([
            'name' => 'Demo',
            'lname' => 'Host',
            'email' => 'demo.host@example.com',
            'password' => bcrypt('SecretPass123!'),
            'user_type' => 'researcher',
            'check_subscription' => 0,
            'is_demo_mode' => true,
            'demo_started_at' => now(),
            'in_all_users' => true,
        ]);

        // 4. Active single-user paid subscriber — NOT an Account Holder
        $soloSubscriber = User::create([
            'name' => 'Solo',
            'lname' => 'Subscriber',
            'email' => 'solo.subscriber@example.com',
            'password' => bcrypt('SecretPass123!'),
            'user_type' => 'lawyer',
            'check_subscription' => 1,
            'subscription_id' => $soloPlan->id,
            'subscription_expiry' => now()->addDays(30)->toDateString(),
            'in_all_users' => true,
        ]);

        // Model assertions
        $this->assertTrue($activeTeamOwner->isPaidAccountHolder());
        $this->assertTrue($activeTeamOwner->isTeamOwner());
        $this->assertSame(5, $activeTeamOwner->getTeamSeatLimit());

        $this->assertFalse($expiredTeamOwner->isPaidAccountHolder());
        $this->assertFalse($expiredTeamOwner->isTeamOwner());
        $this->assertSame(1, $expiredTeamOwner->getTeamSeatLimit());

        $this->assertFalse($activeDemoUser->isPaidAccountHolder());
        $this->assertTrue($activeDemoUser->isTeamOwner());

        $this->assertFalse($soloSubscriber->isPaidAccountHolder());
        $this->assertFalse($soloSubscriber->isTeamOwner());

        // Expired paid multi-user user cannot invite team members
        $inviteResp = $this->actingAs($expiredTeamOwner)->from('/team')->post('/team/invite', [
            'email' => 'new.teammate@example.com',
        ]);
        $inviteResp->assertRedirect('/team');
        $inviteResp->assertSessionHas('error');
        $this->assertSame(0, SubscriptionTeamMember::count());

        // Account Holders filter tab shows ONLY the active paid multi-user subscriber
        $accountHoldersResp = $this->actingAs($admin)->get('/admin/users?filter=account_holders');
        $accountHoldersResp->assertStatus(200);
        $accountHoldersResp->assertSee('active.teamowner@example.com');
        $accountHoldersResp->assertSee('Account Holder');
        $accountHoldersResp->assertDontSee('expired.teamowner@example.com');
        $accountHoldersResp->assertDontSee('demo.host@example.com');
        $accountHoldersResp->assertDontSee('solo.subscriber@example.com');

        // All Users tab renders the Account Holder crown badge ONLY once (for the active paid multi-user owner)
        $allResp = $this->actingAs($admin)->get('/admin/users');
        $allResp->assertStatus(200);
        $this->assertSame(1, substr_count($allResp->getContent(), 'Primary Subscriber / Team Account Holder'));
    }

    public function test_migrated_data_user_records_and_displays_detail_changes_on_registration(): void
    {
        $admin = $this->makeSuperAdmin();

        $legacyUser = User::create([
            'name' => 'Kwabena',
            'lname' => 'Adu-Gyamfi',
            'email' => 'kumaninadugyamfi@yahoo.com',
            'phone' => '0265633308',
            'country' => 'Ghana',
            'password' => bcrypt('OldPass123!'),
            'user_type' => null,
            'registration_locked' => false,
            'in_all_users' => false,
        ]);
        $legacyUser->forceFill(['created_at' => Carbon::create(2020, 5, 2, 3, 49, 0)])->save();

        $response = $this->post('/register', $this->validPayload([
            'name' => 'Gabriel Anthony',
            'lname' => 'Doe',
            'email' => 'kumaninadugyamfi@yahoo.com',
            'user_type' => 'researcher',
            'researcher_type' => 'Legal Practitioner',
            'country' => 'Nigeria',
            'phone' => '+2348012345678',
        ]));
        $response->assertRedirect();

        $legacyUser->refresh();
        $this->assertTrue((bool) $legacyUser->in_all_users);
        $this->assertNotNull($legacyUser->reclaimed_at);

        $diff = $legacyUser->getDataMigrationDiff();
        $this->assertNotNull($diff);
        $this->assertSame(4, $diff['changed_count']);
        $this->assertSame(2, $diff['added_count']);
        $this->assertTrue($diff['has_changes']);
        $this->assertFalse($diff['all_matched']);

        $this->assertSame('Kwabena', $diff['field_map']['name']['previous']);
        $this->assertSame('Gabriel Anthony', $diff['field_map']['name']['new']);
        $this->assertSame('changed', $diff['field_map']['name']['status']);

        $this->assertSame('Adu-Gyamfi', $diff['field_map']['lname']['previous']);
        $this->assertSame('Doe', $diff['field_map']['lname']['new']);
        $this->assertSame('changed', $diff['field_map']['lname']['status']);

        $this->assertSame('Ghana', $diff['field_map']['country']['previous']);
        $this->assertSame('Nigeria', $diff['field_map']['country']['new']);
        $this->assertSame('changed', $diff['field_map']['country']['status']);

        $this->assertSame('0265633308', $diff['field_map']['phone']['previous']);
        $this->assertSame('+2348012345678', $diff['field_map']['phone']['new']);
        $this->assertSame('changed', $diff['field_map']['phone']['status']);

        $this->assertSame('added', $diff['field_map']['user_type']['status']);
        $this->assertSame('added', $diff['field_map']['profession']['status']);

        // Users Management table displays inline diff cues & clickable badge
        $listResp = $this->actingAs($admin)->get('/admin/users');
        $listResp->assertStatus(200);
        $listResp->assertSee('4 Details Changed');
        $listResp->assertSee('Was (Data):');
        $listResp->assertSee('Kwabena Adu-Gyamfi');
        $listResp->assertSee('0265633308');
        $listResp->assertSee('Compare Data Changes');

        // Edit User page displays full Data -> Registration Comparison card
        $editResp = $this->actingAs($admin)->get('/admin/users/' . $legacyUser->id . '/edit');
        $editResp->assertStatus(200);
        $editResp->assertSee('Registration Comparison');
        $editResp->assertSee('Kwabena');
        $editResp->assertSee('Gabriel Anthony');
        $editResp->assertSee('Adu-Gyamfi');
        $editResp->assertSee('0265633308');
        $editResp->assertSee('+2348012345678');
        $editResp->assertSee('Legal Practitioner');
    }

    public function test_migrated_data_user_marks_matching_details_including_ghana_phone_format(): void
    {
        $admin = $this->makeSuperAdmin();

        $legacyUser = User::create([
            'name' => 'Kwabena',
            'lname' => 'Adu-Gyamfi',
            'email' => 'kwabena.match@example.com',
            'phone' => '0265633308',
            'country' => 'Ghana',
            'password' => bcrypt('OldPass123!'),
            'user_type' => null,
            'registration_locked' => false,
            'in_all_users' => false,
        ]);

        $response = $this->post('/register', $this->validPayload([
            'name' => 'kwabena',
            'lname' => 'adu-gyamfi',
            'email' => 'kwabena.match@example.com',
            'user_type' => 'lawyer',
            'country' => 'Ghana',
            'phone' => '0265633308',
        ]));
        $response->assertRedirect();

        $legacyUser->refresh();
        $diff = $legacyUser->getDataMigrationDiff();
        $this->assertNotNull($diff);
        $this->assertSame(0, $diff['changed_count']);
        $this->assertTrue($diff['all_matched']);
        $this->assertSame('matched', $diff['field_map']['name']['status']);
        $this->assertSame('matched', $diff['field_map']['lname']['status']);
        $this->assertSame('matched', $diff['field_map']['country']['status']);
        $this->assertSame('matched', $diff['field_map']['phone']['status']);

        $listResp = $this->actingAs($admin)->get('/admin/users');
        $listResp->assertStatus(200);
        $listResp->assertSee('Details Matched');
    }
}
