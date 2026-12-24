<?php

namespace Tests\Feature;

use App\AdwoaEvent;
use App\AdwoaInteraction;
use App\AdwoaPlaybook;
use App\BlogPost;
use App\GhanaArticle;
use App\Post1992Act;
use App\Post1992Article;
use App\RegistrationSetting;
use App\Services\AdwoaLegalAssistantService;
use App\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdwoaChatbotTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->setUpSqliteSchema();
        Cache::flush();

        config([
            'services.adwoa.provider' => 'local',
        ]);
    }

    protected function setUpSqliteSchema(): void
    {
        foreach ([
            'adwoa_playbooks',
            'adwoa_events',
            'adwoa_interactions',
            'blog_posts',
            'news_contents',
            'gh_law_judgments',
            'pre1992_legislation_articles',
            'pre1992_legislation_acts',
            'amended_articles',
            'regulation_articles',
            'post1992_articles',
            'post1992_acts',
            'gh_amended_articles',
            'ghana_articles',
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

        Schema::create('ghana_articles', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('gh_title')->nullable();
            $table->string('chapter')->nullable();
            $table->string('section')->nullable();
            $table->text('articles')->nullable();
            $table->integer('priority')->default(1);
            $table->timestamps();
        });

        Schema::create('post1992_acts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('title');
            $table->text('preamble')->nullable();
            $table->string('year')->nullable();
            $table->string('post_category')->nullable();
            $table->string('post_group')->nullable();
            $table->string('upload_pdf')->nullable();
            $table->timestamps();
        });

        Schema::create('post1992_articles', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('post_act')->nullable();
            $table->string('part')->nullable();
            $table->string('section')->nullable();
            $table->text('content')->nullable();
            $table->integer('priority')->default(1);
            $table->timestamps();
        });

        Schema::create('blog_posts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('blog_category_id')->nullable();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('excerpt')->nullable();
            $table->text('content')->nullable();
            $table->string('cover_image')->nullable();
            $table->text('tags')->nullable();
            $table->string('status')->default('published');
            $table->boolean('show_ads')->default(false);
            $table->timestamp('ads_confirmed_at')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->string('meta_title')->nullable();
            $table->string('meta_description')->nullable();
            $table->integer('reading_time')->default(1);
            $table->integer('views_count')->default(0);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('adwoa_interactions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('conversation_id', 64)->nullable()->index();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('guest_id', 64)->nullable()->index();
            $table->boolean('is_guest')->default(true)->index();
            $table->string('source', 30)->default('typed')->index();
            $table->text('question');
            $table->text('reply');
            $table->string('topic', 60)->default('general')->index();
            $table->string('engine', 40)->default('platform_corpus')->index();
            $table->unsignedSmallInteger('citations_count')->default(0)->index();
            $table->json('citations')->nullable();
            $table->boolean('was_fallback')->default(false)->index();
            $table->unsignedInteger('response_time_ms')->nullable();
            $table->tinyInteger('feedback')->nullable()->index();
            $table->timestamp('feedback_at')->nullable();
            $table->string('page_url', 500)->nullable();
            $table->string('ip_address', 45)->nullable()->index();
            $table->string('device_type', 20)->default('desktop')->index();
            $table->string('user_agent', 500)->nullable();
            $table->timestamps();
        });

        Schema::create('adwoa_events', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('event_type', 40)->index();
            $table->unsignedBigInteger('interaction_id')->nullable()->index();
            $table->string('conversation_id', 64)->nullable()->index();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('guest_id', 64)->nullable()->index();
            $table->boolean('is_guest')->default(true)->index();
            $table->string('target_url', 500)->nullable();
            $table->string('target_label', 255)->nullable();
            $table->string('page_url', 500)->nullable();
            $table->string('ip_address', 45)->nullable()->index();
            $table->string('device_type', 20)->default('desktop')->index();
            $table->timestamps();
        });

        Schema::create('adwoa_playbooks', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('slug', 80)->unique();
            $table->string('title', 160);
            $table->text('triggers');
            $table->text('search_terms')->nullable();
            $table->string('summary', 300);
            $table->json('steps');
            $table->json('follow_ups')->nullable();
            $table->boolean('is_urgent')->default(false);
            $table->boolean('is_active')->default(true)->index();
            $table->string('source_gap_question', 300)->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
        });

        // Seed sample legal corpus records
        DB::table('ghana_articles')->insert([
            'id' => 14,
            'gh_title' => '1992 Constitution of the Republic of Ghana',
            'chapter' => 'Chapter 5 — Fundamental Human Rights',
            'section' => 'Article 14 (Protection of Personal Liberty)',
            'articles' => 'A person who is arrested, restricted or detained shall be informed immediately, in a language that he understands, of the reasons for his arrest, restriction or detention and of his right to a lawyer of his choice.',
            'priority' => 1,
        ]);

        DB::table('post1992_acts')->insert([
            'id' => 1036,
            'title' => 'Land Act, 2020 (Act 1036)',
            'preamble' => 'An Act to revise, harmonise and consolidate the laws on land and landguard offences in Ghana.',
            'year' => '2020',
            'post_group' => 'Acts of Parliament',
        ]);

        DB::table('post1992_articles')->insert([
            'id' => 501,
            'post_act' => 'Land Act, 2020 (Act 1036)',
            'part' => 'Part One',
            'section' => 'Section 12 — Prohibition of Landguards',
            'content' => 'A person who uses force, violence or intimidation including landguards commits an offence.',
            'priority' => 1,
        ]);

        DB::table('blog_posts')->insert([
            'id' => 1,
            'title' => 'Understanding the Affirmative Action (Gender Equity) Act, 2024',
            'slug' => 'affirmative-action-act-2024',
            'excerpt' => 'Highlights of Ghana new law promoting women representation across public governance.',
            'content' => 'Parliament passed the Affirmative Action (Gender Equity) Act, 2024 in Ghana.',
            'status' => BlogPost::STATUS_PUBLISHED,
            'published_at' => now()->subDay(),
        ]);
    }

    public function test_guest_can_ask_adwoa_and_receives_citations_and_quota(): void
    {
        $response = $this->postJson('/adwoa/ask', [
            'message' => 'When a police stops me, what should I do or say first?',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('topic', 'police_stop')
            ->assertJsonPath('quota.is_guest', true)
            ->assertJsonPath('quota.limit', 7)
            ->assertJsonPath('quota.used', 1)
            ->assertJsonPath('quota.remaining', 6)
            ->assertJsonPath('quota.exhausted', false);

        $data = $response->json();
        $this->assertStringContainsString('Article 14', $data['reply']);
        $this->assertNotEmpty($data['citations']);
        $this->assertSame('/constitution/Republic/constitution_content/14', $data['citations'][0]['url']);
    }

    public function test_guest_daily_quota_blocks_requests_when_exhausted(): void
    {
        RegistrationSetting::set(AdwoaLegalAssistantService::SETTING_GUEST_QUOTA_KEY, '2');

        $this->postJson('/adwoa/ask', ['message' => 'What are my police stop rights?'])
            ->assertStatus(200)
            ->assertJsonPath('quota.remaining', 1);

        $this->postJson('/adwoa/ask', ['message' => 'Can my landlord evict me without court order?'])
            ->assertStatus(200)
            ->assertJsonPath('quota.remaining', 0)
            ->assertJsonPath('quota.exhausted', true);

        $this->postJson('/adwoa/ask', ['message' => 'Third guest question should be blocked'])
            ->assertStatus(429)
            ->assertJsonPath('quota_exceeded', true)
            ->assertJsonPath('quota.remaining', 0)
            ->assertJsonPath('quota.exhausted', true);
    }

    public function test_authenticated_user_bypasses_guest_daily_quota(): void
    {
        RegistrationSetting::set(AdwoaLegalAssistantService::SETTING_GUEST_QUOTA_KEY, '1');

        $user = (new User())->forceFill([
            'name' => 'Ama',
            'lname' => 'Mensah',
            'email' => 'ama@example.com',
            'password' => bcrypt('secret123'),
            'email_verified_at' => now(),
            'is_admin' => 0,
        ]);
        $user->save();

        for ($i = 1; $i <= 3; $i++) {
            $this->actingAs($user)
                ->postJson('/adwoa/ask', ['message' => "What are some new laws in Ghana? ({$i})"])
                ->assertStatus(200)
                ->assertJsonPath('quota.is_guest', false)
                ->assertJsonPath('quota.unlimited', true)
                ->assertJsonPath('quota.exhausted', false);
        }
    }

    public function test_super_admin_can_toggle_adwoa_and_update_guest_quota(): void
    {
        $superAdmin = (new User())->forceFill([
            'name' => 'Super',
            'lname' => 'Admin',
            'email' => User::SUPER_ADMIN_EMAIL,
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
            'is_admin' => 1,
            'admin_role' => 'super_admin',
            'admin_status' => User::ADMIN_STATUS_ACTIVE,
        ]);
        $superAdmin->save();

        $this->actingAs($superAdmin)
            ->get('/admin/adwoa-settings')
            ->assertStatus(200)
            ->assertSee('Adwoa AI Legal Chatbot');

        // Disable Adwoa & change guest daily quota to 8
        $this->actingAs($superAdmin)
            ->post('/admin/adwoa-settings/update', [
                'adwoa_guest_daily_quota' => 8,
            ])
            ->assertRedirect(route('admin.adwoa-settings.index'));

        $this->assertFalse(AdwoaLegalAssistantService::isEnabled());
        $this->assertSame(8, AdwoaLegalAssistantService::guestDailyQuota());

        // Disabled state blocks /adwoa/ask
        auth()->logout();
        $this->postJson('/adwoa/ask', ['message' => 'Test question while disabled'])
            ->assertStatus(403)
            ->assertJsonPath('disabled', true);

        // Re-enable Adwoa
        $this->actingAs($superAdmin)
            ->post('/admin/adwoa-settings/update', [
                'adwoa_enabled' => '1',
                'adwoa_guest_daily_quota' => 7,
            ])
            ->assertRedirect(route('admin.adwoa-settings.index'));

        $this->assertTrue(AdwoaLegalAssistantService::isEnabled());
        $this->assertSame(7, AdwoaLegalAssistantService::guestDailyQuota());
    }

    public function test_non_super_admin_cannot_access_adwoa_settings(): void
    {
        $subAdmin = (new User())->forceFill([
            'name' => 'Sub',
            'lname' => 'Admin',
            'email' => 'subadmin@legalsforum.com',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
            'is_admin' => 1,
            'admin_role' => 'administrator',
            'admin_permissions' => ['dashboard', 'users'],
            'admin_status' => User::ADMIN_STATUS_ACTIVE,
        ]);
        $subAdmin->save();

        $this->actingAs($subAdmin)
            ->get('/admin/adwoa-settings')
            ->assertRedirect();

        $this->actingAs($subAdmin)
            ->post('/admin/adwoa-settings/update', [
                'adwoa_enabled' => '1',
                'adwoa_guest_daily_quota' => 3,
            ])
            ->assertRedirect();
    }

    public function test_recent_laws_query_returns_new_acts_and_blog_citations(): void
    {
        $response = $this->postJson('/adwoa/ask', [
            'message' => 'What are some recent new laws and acts passed in Ghana?',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('topic', 'recent_laws');

        $citations = $response->json('citations');
        $urls = array_column($citations, 'url');
        $this->assertNotEmpty($citations);
        $this->assertLessThanOrEqual(3, count($citations));
        $this->assertContains('/blog/affirmative-action-act-2024', $urls);
    }

    public function test_long_history_succeeds_and_citations_are_capped_with_labels(): void
    {
        $longAssistantReply = str_repeat('Your rights under the 1992 Constitution protect you. ', 25);

        $response = $this->postJson('/adwoa/ask', [
            'message' => 'When can the Ghana Police search my car or phone without a warrant?',
            'history' => [
                ['role' => 'user', 'content' => 'When a police stops me, what should I do or say first?'],
                ['role' => 'assistant', 'content' => $longAssistantReply],
            ],
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('topic', 'police_search');

        $data = $response->json();
        $this->assertStringContainsString('Article 18(2)', $data['reply']);
        $this->assertLessThanOrEqual(3, count($data['citations']));
        foreach ($data['citations'] as $cite) {
            $this->assertArrayHasKey('label', $cite);
            $this->assertArrayHasKey('title', $cite);
            $this->assertArrayHasKey('url', $cite);
        }
    }

    public function test_asking_adwoa_persists_interaction_and_returns_id(): void
    {
        $response = $this->postJson('/adwoa/ask', [
            'message' => 'When a police stops me, what should I do or say first?',
            'conversation_id' => 'adv_test_session_1',
            'source' => 'starter_chip',
            'page_url' => '/pricing?ref=nav',
        ]);

        $response->assertStatus(200);
        $interactionId = $response->json('interaction_id');
        $this->assertNotNull($interactionId);

        $row = AdwoaInteraction::find($interactionId);
        $this->assertNotNull($row);
        $this->assertSame('adv_test_session_1', $row->conversation_id);
        $this->assertSame('starter_chip', $row->source);
        $this->assertSame('police_stop', $row->topic);
        $this->assertTrue($row->is_guest);
        $this->assertFalse($row->was_fallback);
        $this->assertGreaterThan(0, $row->citations_count);
        $this->assertSame('/pricing?ref=nav', $row->page_url);
        $this->assertNotNull($row->response_time_ms);
    }

    public function test_feedback_endpoint_saves_vote_and_enforces_ownership(): void
    {
        $user = (new User())->forceFill([
            'name' => 'Kofi',
            'lname' => 'Boateng',
            'email' => 'kofi@example.com',
            'password' => bcrypt('secret123'),
            'email_verified_at' => now(),
            'is_admin' => 0,
        ]);
        $user->save();

        $otherUser = (new User())->forceFill([
            'name' => 'Esi',
            'lname' => 'Owusu',
            'email' => 'esi@example.com',
            'password' => bcrypt('secret123'),
            'email_verified_at' => now(),
            'is_admin' => 0,
        ]);
        $otherUser->save();

        $askResp = $this->actingAs($user)->postJson('/adwoa/ask', [
            'message' => 'What does the Land Act say about landguards?',
        ])->assertStatus(200);

        $interactionId = $askResp->json('interaction_id');

        // Another user cannot vote on Kofi's response
        $this->actingAs($otherUser)->postJson('/adwoa/feedback', [
            'interaction_id' => $interactionId,
            'feedback' => -1,
        ])->assertStatus(403);

        // Owner can vote thumbs up
        $this->actingAs($user)->postJson('/adwoa/feedback', [
            'interaction_id' => $interactionId,
            'feedback' => 1,
        ])->assertStatus(200)
          ->assertJsonPath('ok', true)
          ->assertJsonPath('feedback', 1);

        $row = AdwoaInteraction::find($interactionId);
        $this->assertSame(1, (int) $row->feedback);
        $this->assertNotNull($row->feedback_at);
    }

    public function test_events_and_quota_hits_are_recorded(): void
    {
        $this->postJson('/adwoa/event', [
            'event_type' => 'widget_open_launcher',
            'conversation_id' => 'adv_evt_01',
            'page_url' => '/',
        ])->assertStatus(200)->assertJsonPath('ok', true);

        $this->postJson('/adwoa/event', [
            'event_type' => 'citation_click',
            'conversation_id' => 'adv_evt_01',
            'target_url' => '/constitution/Republic/constitution_content/14',
            'target_label' => '1992 Constitution · Article 14',
            'page_url' => '/',
        ])->assertStatus(200)->assertJsonPath('ok', true);

        RegistrationSetting::set(AdwoaLegalAssistantService::SETTING_GUEST_QUOTA_KEY, '1');
        $this->postJson('/adwoa/ask', ['message' => 'First guest question on bail'])->assertStatus(200);
        $this->postJson('/adwoa/ask', ['message' => 'Second guest question hits quota'])->assertStatus(429);

        $this->assertSame(1, AdwoaEvent::where('event_type', 'widget_open_launcher')->count());
        $this->assertSame(1, AdwoaEvent::where('event_type', 'citation_click')->count());
        $this->assertSame(1, AdwoaEvent::where('event_type', 'quota_hit')->count());
    }

    public function test_super_admin_analytics_dashboard_filters_and_csv_export(): void
    {
        $superAdmin = (new User())->forceFill([
            'name' => 'Super',
            'lname' => 'Admin',
            'email' => User::SUPER_ADMIN_EMAIL,
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
            'is_admin' => 1,
            'admin_role' => 'super_admin',
            'admin_status' => User::ADMIN_STATUS_ACTIVE,
        ]);
        $superAdmin->save();

        AdwoaInteraction::create([
            'conversation_id' => 'adv_gap_1',
            'is_guest' => true,
            'guest_id' => 'guest_abc',
            'source' => 'typed',
            'question' => 'xyzzy unmatched legal query',
            'reply' => 'I could not find a clear match.',
            'topic' => 'general',
            'engine' => 'platform_corpus',
            'citations_count' => 0,
            'was_fallback' => true,
            'feedback' => -1,
            'response_time_ms' => 42,
            'page_url' => '/laws',
            'ip_address' => '127.0.0.1',
            'device_type' => 'mobile',
        ]);

        $this->actingAs($superAdmin)
            ->get('/admin/adwoa-settings')
            ->assertStatus(200)
            ->assertSee('Total Questions Asked')
            ->assertSee('xyzzy unmatched legal query')
            ->assertSee('Content Gaps');

        $csvResp = $this->actingAs($superAdmin)
            ->get('/admin/adwoa-settings/export?match=gaps');

        $csvResp->assertStatus(200);
        $this->assertStringContainsString('text/csv', (string) $csvResp->headers->get('content-type'));
        $csvContent = $csvResp->streamedContent();
        $this->assertStringContainsString('xyzzy unmatched legal query', $csvContent);
        $this->assertStringContainsString('Not Helpful', $csvContent);

        // Non-super-admin cannot export CSV
        $subAdmin = (new User())->forceFill([
            'name' => 'Sub',
            'lname' => 'Admin',
            'email' => 'subadmin2@legalsforum.com',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
            'is_admin' => 1,
            'admin_role' => 'administrator',
            'admin_permissions' => ['dashboard'],
            'admin_status' => User::ADMIN_STATUS_ACTIVE,
        ]);
        $subAdmin->save();

        $this->actingAs($subAdmin)
            ->get('/admin/adwoa-settings/export')
            ->assertRedirect();
    }

    public function test_new_built_in_playbooks_and_urgent_lawyer_handoff(): void
    {
        // Company registration (non-urgent) -> no lawyer handoff CTA
        $orc = $this->postJson('/adwoa/ask', [
            'message' => 'How do I register a company at ORC in Ghana?',
        ])->assertStatus(200)
          ->assertJsonPath('topic', 'company_business')
          ->assertJsonPath('lawyer_handoff', null);
        $this->assertStringContainsString('Act 992', $orc->json('reply'));

        // Tax (non-urgent)
        $tax = $this->postJson('/adwoa/ask', [
            'message' => 'How do I get a GRA Tax Clearance Certificate?',
        ])->assertStatus(200)
          ->assertJsonPath('topic', 'tax_gra');
        $this->assertStringContainsString('GRA', $tax->json('reply'));

        // Immigration (non-urgent)
        $imm = $this->postJson('/adwoa/ask', [
            'message' => 'How do foreigners get a work permit and residence permit in Ghana?',
        ])->assertStatus(200)
          ->assertJsonPath('topic', 'immigration_passports');
        $this->assertStringContainsString('Act 573', $imm->json('reply'));

        // Tenancy dispute (urgent) -> triggers Find a Lawyer handoff CTA
        $this->postJson('/adwoa/ask', [
            'message' => 'My landlord cut electricity and I need to go to rent control',
        ])->assertStatus(200)
          ->assertJsonPath('topic', 'tenancy_dispute')
          ->assertJsonPath('lawyer_handoff.show', true)
          ->assertJsonPath('lawyer_handoff.cta_label', 'Find a Lawyer');

        // Consumer/debt dispute (urgent)
        $this->postJson('/adwoa/ask', [
            'message' => 'Someone gave me a bounced cheque and owes me money',
        ])->assertStatus(200)
          ->assertJsonPath('topic', 'consumer_debt')
          ->assertJsonPath('lawyer_handoff.show', true);
    }

    public function test_contextual_explain_button_and_new_events(): void
    {
        $response = $this->postJson('/adwoa/ask', [
            'message' => 'Explain Land Act, 2020 (Section 12) in plain English',
            'source' => 'contextual_button',
            'page_url' => '/new-laws/content/501',
            'context' => [
                'title' => 'Land Act, 2020 (Act 1036)',
                'section' => 'Section 12 — Prohibition of Landguards',
                'doc_type' => 'act',
                'excerpt' => 'A person who uses force, violence or intimidation including landguards commits an offence and is liable on conviction to imprisonment.',
            ],
        ])->assertStatus(200);

        $data = $response->json();
        $this->assertStringContainsString('Plain-English Breakdown', $data['reply']);
        $this->assertStringContainsString('Land Act, 2020', $data['reply']);
        $this->assertTrue((bool) ($data['lawyer_handoff']['show'] ?? false));

        $interaction = AdwoaInteraction::find($data['interaction_id']);
        $this->assertNotNull($interaction);
        $this->assertSame('contextual_button', $interaction->source);
        $this->assertFalse((bool) $interaction->was_fallback);

        // New event types are accepted and stored
        $this->postJson('/adwoa/event', [
            'event_type' => 'contextual_ask_click',
            'target_label' => 'Land Act, 2020 — Section 12',
            'page_url' => '/new-laws/content/501',
        ])->assertStatus(200)->assertJsonPath('ok', true);

        $this->postJson('/adwoa/event', [
            'event_type' => 'find_lawyer_click',
            'interaction_id' => $interaction->id,
            'target_label' => 'land_property',
            'target_url' => '#find-a-lawyer',
        ])->assertStatus(200)->assertJsonPath('ok', true);

        $this->assertSame(1, AdwoaEvent::where('event_type', 'contextual_ask_click')->count());
        $this->assertSame(1, AdwoaEvent::where('event_type', 'find_lawyer_click')->count());
    }

    public function test_super_admin_can_create_match_toggle_and_delete_custom_playbook(): void
    {
        $superAdmin = (new User())->forceFill([
            'name' => 'Super',
            'lname' => 'Admin',
            'email' => User::SUPER_ADMIN_EMAIL,
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
            'is_admin' => 1,
            'admin_role' => 'super_admin',
            'admin_status' => User::ADMIN_STATUS_ACTIVE,
        ]);
        $superAdmin->save();

        // Create a custom playbook directly from a Content Gap
        $this->actingAs($superAdmin)
            ->post('/admin/adwoa-settings/playbooks', [
                'title' => 'Trademark Registration in Ghana',
                'triggers' => 'trademark, brand logo, register logo',
                'search_terms' => 'trademarks, intellectual property',
                'summary' => 'Protect your brand name and logo under Ghana law:',
                'steps' => "**Run a search**: Check availability first.\n**File Form TM2**: Submit your logo and pay the filing fee.",
                'follow_ups' => 'How long does a trademark last in Ghana?',
                'is_urgent' => '1',
                'source_gap_question' => 'How do I register a trademark logo in Ghana?',
            ])
            ->assertRedirect(route('admin.adwoa-settings.index'));

        $playbook = AdwoaPlaybook::where('title', 'Trademark Registration in Ghana')->first();
        $this->assertNotNull($playbook);
        $this->assertTrue($playbook->is_active);
        $this->assertTrue($playbook->is_urgent);

        // User asks matching question -> Adwoa serves the custom playbook + urgent CTA
        auth()->logout();
        $askResp = $this->postJson('/adwoa/ask', [
            'message' => 'Can you explain how to register logo trademark?',
        ])->assertStatus(200)
          ->assertJsonPath('topic', $playbook->slug)
          ->assertJsonPath('lawyer_handoff.show', true);
        $this->assertStringContainsString('File Form TM2', $askResp->json('reply'));

        // Toggle off -> stops matching
        $this->actingAs($superAdmin)
            ->post("/admin/adwoa-settings/playbooks/{$playbook->id}/toggle")
            ->assertRedirect(route('admin.adwoa-settings.index'));
        $this->assertFalse($playbook->fresh()->is_active);

        // Delete
        $this->actingAs($superAdmin)
            ->delete("/admin/adwoa-settings/playbooks/{$playbook->id}")
            ->assertRedirect(route('admin.adwoa-settings.index'));
        $this->assertNull(AdwoaPlaybook::find($playbook->id));

        // Non-super-admin cannot create playbooks
        $subAdmin = (new User())->forceFill([
            'name' => 'Sub',
            'lname' => 'Admin',
            'email' => 'subadmin3@legalsforum.com',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
            'is_admin' => 1,
            'admin_role' => 'administrator',
            'admin_permissions' => ['dashboard'],
            'admin_status' => User::ADMIN_STATUS_ACTIVE,
        ]);
        $subAdmin->save();

        $this->actingAs($subAdmin)
            ->post('/admin/adwoa-settings/playbooks', [
                'title' => 'Blocked',
                'triggers' => 'blocked',
                'summary' => 'Nope',
                'steps' => 'Nope',
            ])
            ->assertRedirect();
        $this->assertSame(0, AdwoaPlaybook::count());
    }
}
