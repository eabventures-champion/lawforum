<?php

namespace Tests\Feature;

use App\RegistrationSetting;
use App\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class FooterContactSettingsTest extends TestCase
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
            'payment_settings',
            'maintenance_settings',
            'admin_notifications',
            'subscription_team_members',
            'registration_settings',
            'users',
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
            $table->boolean('is_admin')->default(0);
            $table->string('admin_role', 60)->nullable();
            $table->text('admin_permissions')->nullable();
            $table->string('admin_status', 30)->nullable();
            $table->string('status_reason')->nullable();
            $table->boolean('in_all_users')->default(1);
            $table->boolean('migrated_from_data')->default(0);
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

    public function test_footer_contact_is_hidden_by_default_and_not_hardcoded(): void
    {
        $this->assertFalse(RegistrationSetting::isFooterContactVisible());
        $this->assertSame('', RegistrationSetting::getFooterContactPhone());
        $this->assertFalse(RegistrationSetting::shouldDisplayFooterContact());

        $homepageSource = file_get_contents(resource_path('views/homepage.blade.php'));
        $this->assertIsString($homepageSource);
        $this->assertStringNotContainsString('233550688597', $homepageSource);
        $this->assertStringContainsString('RegistrationSetting::shouldDisplayFooterContact()', $homepageSource);

        $snippet = <<<'BLADE'
@php
    $showFooterContact = \App\RegistrationSetting::shouldDisplayFooterContact();
    $footerContactPhone = \App\RegistrationSetting::getFooterContactPhone();
    $footerContactTelHref = \App\RegistrationSetting::getFooterContactTelHref();
@endphp
<div class="footer-col">
    <h4>Contact</h4>
    <a href="mailto:info@legalsforum.com"><i class="fa-solid fa-envelope"></i> info@legalsforum.com</a>
    @if($showFooterContact)
        <a href="tel:{{ $footerContactTelHref }}" title="{{ $footerContactPhone }}"><i class="fa-solid fa-phone"></i> Contact Us</a>
    @endif
</div>
BLADE;

        $renderedHidden = Blade::render($snippet);
        $this->assertStringContainsString('info@legalsforum.com', $renderedHidden);
        $this->assertStringNotContainsString('Contact Us', $renderedHidden);
    }

    public function test_guests_redirected_and_regular_users_forbidden(): void
    {
        $this->get('/admin/footer-contact')->assertRedirect('/login');
        $this->post('/admin/footer-contact/update', [])->assertRedirect('/login');

        $regular = (new User())->forceFill([
            'name' => 'Regular',
            'lname' => 'User',
            'email' => 'regular@example.com',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
            'is_admin' => 0,
        ]);
        $regular->save();

        $this->actingAs($regular)->get('/admin/footer-contact')->assertStatus(403);
        $this->actingAs($regular)->post('/admin/footer-contact/update', [
            'footer_contact_us_visible' => '1',
            'footer_contact_phone' => '+233 24 123 4567',
        ])->assertStatus(403);
    }

    public function test_non_super_admin_cannot_access_or_update_footer_contact_settings(): void
    {
        $subAdmin = (new User())->forceFill([
            'name' => 'Sub',
            'lname' => 'Admin',
            'email' => 'subadmin@legalsforum.com',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
            'is_admin' => 1,
            'admin_role' => 'administrator',
            'admin_permissions' => ['dashboard', 'site_appearance', 'users'],
            'admin_status' => User::ADMIN_STATUS_ACTIVE,
        ]);
        $subAdmin->save();

        $this->actingAs($subAdmin)
            ->get('/admin/footer-contact')
            ->assertRedirect();

        $this->actingAs($subAdmin)
            ->post('/admin/footer-contact/update', [
                'footer_contact_us_visible' => '1',
                'footer_contact_phone' => '+233 24 999 8888',
            ])
            ->assertRedirect();

        $this->assertFalse(RegistrationSetting::isFooterContactVisible());
        $this->assertSame('', RegistrationSetting::getFooterContactPhone());
    }

    public function test_super_admin_can_enable_and_set_footer_contact_phone(): void
    {
        $superAdmin = $this->makeSuperAdmin();

        $this->actingAs($superAdmin)
            ->get('/admin/footer-contact')
            ->assertStatus(200)
            ->assertSee('Footer Contact Us')
            ->assertSee('Hidden from Homepage');

        $this->actingAs($superAdmin)
            ->post('/admin/footer-contact/update', [
                'footer_contact_us_visible' => '1',
                'footer_contact_phone' => '+233 24 123 4567',
            ])
            ->assertRedirect(route('admin.footer-contact.index'))
            ->assertSessionHas('success');

        $this->assertTrue(RegistrationSetting::isFooterContactVisible());
        $this->assertTrue(RegistrationSetting::shouldDisplayFooterContact());
        $this->assertSame('+233 24 123 4567', RegistrationSetting::getFooterContactPhone());
        $this->assertSame('+233241234567', RegistrationSetting::getFooterContactTelHref());

        $this->actingAs($superAdmin)
            ->get('/admin/footer-contact')
            ->assertStatus(200)
            ->assertSee('Visible on Homepage')
            ->assertSee('+233 24 123 4567');
    }

    public function test_super_admin_cannot_enable_without_valid_phone_number(): void
    {
        $superAdmin = $this->makeSuperAdmin();

        $this->actingAs($superAdmin)
            ->from('/admin/footer-contact')
            ->post('/admin/footer-contact/update', [
                'footer_contact_us_visible' => '1',
                'footer_contact_phone' => '',
            ])
            ->assertRedirect(route('admin.footer-contact.index'))
            ->assertSessionHasErrors('footer_contact_phone');

        $this->assertFalse(RegistrationSetting::isFooterContactVisible());
        $this->assertFalse(RegistrationSetting::shouldDisplayFooterContact());

        $this->actingAs($superAdmin)
            ->post('/admin/footer-contact/update', [
                'footer_contact_us_visible' => '1',
                'footer_contact_phone' => '12345',
            ])
            ->assertRedirect(route('admin.footer-contact.index'))
            ->assertSessionHasErrors('footer_contact_phone');

        $this->assertFalse(RegistrationSetting::isFooterContactVisible());
    }

    public function test_super_admin_can_hide_footer_contact_while_retaining_phone(): void
    {
        $superAdmin = $this->makeSuperAdmin();

        RegistrationSetting::set(RegistrationSetting::FOOTER_CONTACT_VISIBLE_KEY, '1');
        RegistrationSetting::set(RegistrationSetting::FOOTER_CONTACT_PHONE_KEY, '+233 50 111 2222');

        $this->actingAs($superAdmin)
            ->post('/admin/footer-contact/update', [
                'footer_contact_phone' => '+233 50 111 2222',
            ])
            ->assertRedirect(route('admin.footer-contact.index'))
            ->assertSessionHas('success');

        $this->assertFalse(RegistrationSetting::isFooterContactVisible());
        $this->assertFalse(RegistrationSetting::shouldDisplayFooterContact());
        $this->assertSame('+233 50 111 2222', RegistrationSetting::getFooterContactPhone());
    }
}
