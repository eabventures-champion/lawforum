<?php

namespace Tests\Feature;

use App\AdminNotification;
use App\Services\RegistrationGuard;
use App\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class RegistrationBotProtectionTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->setUpSqliteSchema();

        Mail::fake();
        Notification::fake();

        RateLimiter::clear('reg-ip-min:127.0.0.1');
        RateLimiter::clear('reg-ip-hr:127.0.0.1');
        RateLimiter::clear('check-dup:127.0.0.1');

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
            $table->boolean('registration_locked')->default(true);
            $table->timestamp('reclaimed_at')->nullable();
            $table->boolean('in_all_users')->default(false);
            $table->boolean('is_demo_mode')->default(false);
            $table->timestamp('demo_started_at')->nullable();
            $table->timestamp('demo_custom_end_at')->nullable();
            $table->unsignedInteger('demo_custom_total_days')->nullable();
            $table->boolean('demo_extended')->default(false);
            $table->boolean('demo_used')->default(false);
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

        Schema::create('maintenance_settings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('label')->nullable();
            $table->string('type')->nullable();
            $table->timestamps();
        });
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
            'email' => 'kwame.addo@example.com',
            'user_type' => 'lawyer',
            'password' => 'SecretPass123!',
            'password_confirmation' => 'SecretPass123!',
            $tsField => RegistrationGuard::generateTimestampToken(now()->subSeconds(10)->timestamp),
            $hpField => '',
        ], $overrides);
    }

    public function test_blocks_spam_and_url_bot_names_in_first_and_last_name(): void
    {
        $badNames = [
            'Visit https://phish.example.com now',
            'Free crypto @airdrop_bot www.spam.ru',
            'Promo12345',
            'Hello $1000 Bonus',
            'A',
            'John 🚀 Rocket',
        ];

        foreach ($badNames as $index => $badName) {
            $ip = '198.51.100.' . ($index + 1);
            RateLimiter::clear('reg-ip-min:' . $ip);
            RateLimiter::clear('reg-ip-hr:' . $ip);

            $response = $this->withServerVariables(['REMOTE_ADDR' => $ip])
                ->from('/register')
                ->post('/register', $this->validPayload([
                    'name' => $badName,
                    'email' => "botfirst{$index}@example.com",
                    'phone' => '+2332412340' . str_pad((string) $index, 2, '0', STR_PAD_LEFT),
                ]));

            $response->assertRedirect('/register');
            $response->assertSessionHasErrors('name');
        }

        $lnameIp = '198.51.100.99';
        RateLimiter::clear('reg-ip-min:' . $lnameIp);
        RateLimiter::clear('reg-ip-hr:' . $lnameIp);
        $lnameResponse = $this->withServerVariables(['REMOTE_ADDR' => $lnameIp])
            ->from('/register')
            ->post('/register', $this->validPayload([
                'lname' => 'https://badsite.org',
                'email' => 'botlast@example.com',
                'phone' => '+233241234599',
            ]));

        $lnameResponse->assertRedirect('/register');
        $lnameResponse->assertSessionHasErrors('lname');
        $this->assertSame(0, User::count());
    }

    public function test_accepts_valid_human_names_and_defers_welcome_and_admin_notifications_until_verified(): void
    {
        User::create([
            'name' => 'Site',
            'lname' => 'Admin',
            'email' => User::SUPER_ADMIN_EMAIL,
            'password' => bcrypt('AdminPass123!'),
            'role_id' => 1,
            'email_verified_at' => now(),
        ]);

        $response = $this->post('/register', $this->validPayload([
            'name' => "O'Connor",
            'lname' => 'Nii-Lante',
            'email' => 'oconnor.lawyer@example.com',
            'phone' => '+233241234568',
        ]));

        $response->assertRedirect(route('register.choose-plan'));

        $user = User::where('email', 'oconnor.lawyer@example.com')->first();
        $this->assertNotNull($user);
        $this->assertTrue((bool) $user->in_all_users);
        $this->assertFalse($user->hasVerifiedEmail());

        Notification::assertSentTo($user, VerifyEmail::class);
        $this->assertSame(0, AdminNotification::where('type', 'signup')->count());

        // Verification email template must not echo user-supplied first/last name
        $verifyHtml = view('emails.verify_email', [
            'user' => $user,
            'verificationUrl' => 'https://legalsforum.test/email/verify/1/hash',
        ])->render();
        $this->assertStringNotContainsString("O'Connor", $verifyHtml);
        $this->assertStringNotContainsString('O&#039;Connor', $verifyHtml);

        // Now verify email and ensure AdminNotification & Mail::send run
        Mail::shouldReceive('send')
            ->twice()
            ->withArgs(function ($view, $data) {
                return in_array($view, ['emails.admin_new_signup', 'emails.user_welcome'], true);
            });

        $verifyUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1($user->getEmailForVerification())]
        );

        $verifyResponse = $this->actingAs($user)->get($verifyUrl);
        $verifyResponse->assertRedirect('/home');
        $this->assertTrue($user->fresh()->hasVerifiedEmail());
        $this->assertSame(1, AdminNotification::where('type', 'signup')->count());
    }

    public function test_blocks_disposable_and_spam_email_domains_and_honors_allowlist(): void
    {
        foreach (['mailinator.com', 'yopmail.com', 'mail.ru', 'sub.yopmail.com'] as $idx => $domain) {
            $response = $this->from('/register')->post('/register', $this->validPayload([
                'email' => "spammer{$idx}@{$domain}",
                'phone' => '+2332412346' . str_pad((string) $idx, 2, '0', STR_PAD_LEFT),
            ]));

            $response->assertRedirect('/register');
            $response->assertSessionHasErrors('email');
        }

        $this->assertSame(0, User::count());

        RateLimiter::clear('reg-ip-min:127.0.0.1');
        RateLimiter::clear('reg-ip-hr:127.0.0.1');
        RateLimiter::clear('check-dup:127.0.0.1');

        config(['registration_protection.allowed_email_domains' => ['mail.ru']]);

        $allowedResponse = $this->post('/register', $this->validPayload([
            'email' => 'legit@mail.ru',
            'phone' => '+233241234699',
        ]));

        $allowedResponse->assertRedirect(route('register.choose-plan'));
        $this->assertDatabaseHas('users', ['email' => 'legit@mail.ru']);
    }

    public function test_blocks_honeypot_submissions(): void
    {
        $hpField = RegistrationGuard::honeypotFieldName();

        $response = $this->from('/register')->post('/register', $this->validPayload([
            $hpField => 'https://bot-promo.example.com',
            'email' => 'honeypot@example.com',
        ]));

        $response->assertRedirect('/register');
        $response->assertSessionHasErrors('name');
        $this->assertSame(0, User::count());
    }

    public function test_blocks_missing_tampered_and_too_fast_timestamp_tokens(): void
    {
        $tsField = RegistrationGuard::timestampFieldName();

        // Missing token
        $missing = $this->from('/register')->post('/register', $this->validPayload([
            $tsField => '',
            'email' => 'missing-ts@example.com',
        ]));
        $missing->assertRedirect('/register');
        $missing->assertSessionHasErrors('name');

        // Tampered token
        $tampered = $this->from('/register')->post('/register', $this->validPayload([
            $tsField => 'invalid-encrypted-payload',
            'email' => 'tampered-ts@example.com',
        ]));
        $tampered->assertRedirect('/register');
        $tampered->assertSessionHasErrors('name');

        // Too fast (< 3s)
        $tooFast = $this->from('/register')->post('/register', $this->validPayload([
            $tsField => RegistrationGuard::generateTimestampToken(now()->timestamp),
            'email' => 'fast-ts@example.com',
        ]));
        $tooFast->assertRedirect('/register');
        $tooFast->assertSessionHasErrors('name');

        $this->assertSame(0, User::count());
    }

    public function test_enforces_cloudflare_turnstile_when_active(): void
    {
        RateLimiter::clear('reg-ip-min:127.0.0.1');
        RateLimiter::clear('reg-ip-hr:127.0.0.1');
        RateLimiter::clear('check-dup:127.0.0.1');

        config([
            'services.turnstile.enabled' => true,
            'services.turnstile.site_key' => 'test-site-key',
            'services.turnstile.secret_key' => 'test-secret-key',
            'services.turnstile.verify_url' => 'https://challenges.cloudflare.com/turnstile/v0/siteverify',
        ]);

        // Missing token
        $missing = $this->from('/register')->post('/register', $this->validPayload([
            'email' => 'no-turnstile@example.com',
        ]));
        $missing->assertRedirect('/register');
        $missing->assertSessionHasErrors('cf-turnstile-response');

        // Sequential Cloudflare siteverify responses: first reject, then accept
        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::sequence()
                ->push([
                    'success' => false,
                    'error-codes' => ['invalid-input-response'],
                ], 200)
                ->push([
                    'success' => true,
                ], 200),
        ]);

        $failed = $this->from('/register')->post('/register', $this->validPayload([
            'email' => 'bad-turnstile@example.com',
            'cf-turnstile-response' => 'bad-token',
        ]));
        $failed->assertRedirect('/register');
        $failed->assertSessionHasErrors('cf-turnstile-response');

        $passed = $this->post('/register', $this->validPayload([
            'email' => 'good-turnstile@example.com',
            'phone' => '+233241234700',
            'cf-turnstile-response' => 'valid-token',
        ]));
        $passed->assertRedirect(route('register.choose-plan'));
        $this->assertDatabaseHas('users', ['email' => 'good-turnstile@example.com']);
    }

    public function test_rate_limits_register_and_check_duplicate_endpoints(): void
    {
        $ip = '203.0.113.55';
        RateLimiter::clear('reg-ip-min:' . $ip);
        RateLimiter::clear('reg-ip-hr:' . $ip);
        RateLimiter::clear('check-dup:' . $ip);

        // 5 rapid POST /register attempts allowed, 6th returns 429
        for ($i = 0; $i < 5; $i++) {
            $res = $this->withServerVariables(['REMOTE_ADDR' => $ip])
                ->post('/register', [
                    'name' => 'A',
                    'email' => "limit{$i}@example.com",
                ]);
            $this->assertNotSame(429, $res->getStatusCode());
        }

        $throttled = $this->withServerVariables(['REMOTE_ADDR' => $ip])
            ->post('/register', [
                'name' => 'A',
                'email' => 'limit5@example.com',
            ]);
        $throttled->assertStatus(429);

        // 20 rapid GET /register/check-duplicate allowed, 21st returns 429
        for ($j = 0; $j < 20; $j++) {
            $dupRes = $this->withServerVariables(['REMOTE_ADDR' => $ip])
                ->get('/register/check-duplicate?email=someone@example.com');
            $dupRes->assertStatus(200);
        }

        $dupThrottled = $this->withServerVariables(['REMOTE_ADDR' => $ip])
            ->get('/register/check-duplicate?email=someone@example.com');
        $dupThrottled->assertStatus(429);
    }

    public function test_prune_unverified_users_command_removes_stale_and_spam_accounts_safely(): void
    {
        $staleBot = User::create([
            'name' => 'Stale',
            'lname' => 'Bot',
            'email' => 'stale@example.com',
            'password' => bcrypt('SecretPass123!'),
            'user_type' => 'lawyer',
            'email_verified_at' => null,
        ]);
        $staleBot->forceFill(['created_at' => now()->subHours(72)])->save();

        $recentSpamBot = User::create([
            'name' => 'https://spam.example.com',
            'lname' => 'Bot',
            'email' => 'recentspam@example.com',
            'password' => bcrypt('SecretPass123!'),
            'user_type' => 'lawyer',
            'email_verified_at' => null,
        ]);

        $recentHuman = User::create([
            'name' => 'Ama',
            'lname' => 'Mensah',
            'email' => 'ama.mensah@example.com',
            'password' => bcrypt('SecretPass123!'),
            'user_type' => 'student',
            'email_verified_at' => null,
        ]);

        $verifiedOldUser = User::create([
            'name' => 'Verified',
            'lname' => 'User',
            'email' => 'verified@example.com',
            'password' => bcrypt('SecretPass123!'),
            'user_type' => 'lawyer',
        ]);
        $verifiedOldUser->forceFill([
            'email_verified_at' => now()->subDays(10),
            'created_at' => now()->subDays(10),
        ])->save();

        $oldAdmin = User::create([
            'name' => 'Admin',
            'lname' => 'Account',
            'email' => 'admin@admin.com',
            'password' => bcrypt('SecretPass123!'),
            'role_id' => 1,
            'email_verified_at' => null,
        ]);
        $oldAdmin->forceFill(['created_at' => now()->subDays(10)])->save();

        $subscribedOld = User::create([
            'name' => 'Paid',
            'lname' => 'Subscriber',
            'email' => 'paid@example.com',
            'password' => bcrypt('SecretPass123!'),
            'check_subscription' => 1,
            'subscription_id' => 1,
            'email_verified_at' => null,
        ]);
        $subscribedOld->forceFill(['created_at' => now()->subDays(10)])->save();

        // Dry run keeps all rows
        $this->artisan('users:prune-unverified', ['--spam' => true, '--dry-run' => true])
            ->assertExitCode(0);
        $this->assertDatabaseHas('users', ['id' => $staleBot->id]);
        $this->assertDatabaseHas('users', ['id' => $recentSpamBot->id]);

        // Actual run with --spam deletes staleBot and recentSpamBot, protects others
        $this->artisan('users:prune-unverified', ['--spam' => true])
            ->assertExitCode(0);

        $this->assertDatabaseMissing('users', ['id' => $staleBot->id]);
        $this->assertDatabaseMissing('users', ['id' => $recentSpamBot->id]);
        $this->assertDatabaseHas('users', ['id' => $recentHuman->id]);
        $this->assertDatabaseHas('users', ['id' => $verifiedOldUser->id]);
        $this->assertDatabaseHas('users', ['id' => $oldAdmin->id]);
        $this->assertDatabaseHas('users', ['id' => $subscribedOld->id]);
    }
}
