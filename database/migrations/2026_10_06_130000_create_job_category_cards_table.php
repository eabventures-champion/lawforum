<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateJobCategoryCardsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('job_category_cards')) {
            Schema::create('job_category_cards', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('title');
                $table->text('description')->nullable();
                $table->string('icon')->default('fa-solid fa-briefcase');
                $table->string('color')->nullable()->default('#f59e0b');
                $table->string('bg_color')->nullable()->default('rgba(245, 158, 11, 0.15)');
                $table->string('link_url')->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });

            // Seed initial 12 cards from the flyer
            $now = now();
            $initialCards = [
                [
                    'title'       => '1. Internships & Attachments',
                    'description' => 'Law students, vacation clerkships',
                    'icon'        => 'fa-solid fa-graduation-cap',
                    'color'       => '#34d399',
                    'bg_color'    => 'rgba(16, 185, 129, 0.15)',
                    'link_url'    => null,
                    'sort_order'  => 1,
                    'is_active'   => true,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
                [
                    'title'       => '2. Pupillage / National Service',
                    'description' => 'For law graduates',
                    'icon'        => 'fa-solid fa-scale-balanced',
                    'color'       => '#fbbf24',
                    'bg_color'    => 'rgba(245, 158, 11, 0.15)',
                    'link_url'    => null,
                    'sort_order'  => 2,
                    'is_active'   => true,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
                [
                    'title'       => '3. Associate Lawyer Positions',
                    'description' => 'Junior lawyer roles at law firms',
                    'icon'        => 'fa-solid fa-user-tie',
                    'color'       => '#60a5fa',
                    'bg_color'    => 'rgba(59, 130, 246, 0.15)',
                    'link_url'    => null,
                    'sort_order'  => 3,
                    'is_active'   => true,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
                [
                    'title'       => '4. Paralegal & Legal Assistant Jobs',
                    'description' => 'Support legal teams & case preparation',
                    'icon'        => 'fa-solid fa-clipboard-list',
                    'color'       => '#fb923c',
                    'bg_color'    => 'rgba(249, 115, 22, 0.15)',
                    'link_url'    => null,
                    'sort_order'  => 4,
                    'is_active'   => true,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
                [
                    'title'       => '5. Legal Secretary & Admin',
                    'description' => 'Administrative & documentation support',
                    'icon'        => 'fa-solid fa-file-signature',
                    'color'       => '#c084fc',
                    'bg_color'    => 'rgba(168, 85, 247, 0.15)',
                    'link_url'    => null,
                    'sort_order'  => 5,
                    'is_active'   => true,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
                [
                    'title'       => '6. Compliance & Regulatory Officer',
                    'description' => 'Ensure compliance with regulations',
                    'icon'        => 'fa-solid fa-shield-halved',
                    'color'       => '#22d3ee',
                    'bg_color'    => 'rgba(6, 182, 212, 0.15)',
                    'link_url'    => null,
                    'sort_order'  => 6,
                    'is_active'   => true,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
                [
                    'title'       => '7. In-House Counsel / Corporate Lawyer',
                    'description' => 'Legal advisor for companies',
                    'icon'        => 'fa-solid fa-building-columns',
                    'color'       => '#facc15',
                    'bg_color'    => 'rgba(234, 179, 8, 0.15)',
                    'link_url'    => null,
                    'sort_order'  => 7,
                    'is_active'   => true,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
                [
                    'title'       => '8. Litigation & Court Clerk',
                    'description' => 'Court proceedings & filings support',
                    'icon'        => 'fa-solid fa-gavel',
                    'color'       => '#fb7185',
                    'bg_color'    => 'rgba(244, 63, 94, 0.15)',
                    'link_url'    => null,
                    'sort_order'  => 8,
                    'is_active'   => true,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
                [
                    'title'       => '9. Research Assistant & Legal Researcher',
                    'description' => 'Legal research & analysis work',
                    'icon'        => 'fa-solid fa-magnifying-glass',
                    'color'       => '#818cf8',
                    'bg_color'    => 'rgba(99, 102, 241, 0.15)',
                    'link_url'    => null,
                    'sort_order'  => 9,
                    'is_active'   => true,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
                [
                    'title'       => '10. Remote / Freelance Legal Jobs',
                    'description' => 'Flexible remote & freelance roles',
                    'icon'        => 'fa-solid fa-laptop-code',
                    'color'       => '#38bdf8',
                    'bg_color'    => 'rgba(14, 165, 233, 0.15)',
                    'link_url'    => null,
                    'sort_order'  => 10,
                    'is_active'   => true,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
                [
                    'title'       => '11. Legal Education & Tutoring Jobs',
                    'description' => 'Teaching law and tutoring roles',
                    'icon'        => 'fa-solid fa-chalkboard-user',
                    'color'       => '#a3e635',
                    'bg_color'    => 'rgba(132, 204, 22, 0.15)',
                    'link_url'    => null,
                    'sort_order'  => 11,
                    'is_active'   => true,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
                [
                    'title'       => '12. NGO, CSR & Pro Bono Roles',
                    'description' => 'Community legal & pro bono work',
                    'icon'        => 'fa-solid fa-handshake-angle',
                    'color'       => '#f472b6',
                    'bg_color'    => 'rgba(236, 72, 153, 0.15)',
                    'link_url'    => null,
                    'sort_order'  => 12,
                    'is_active'   => true,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
            ];

            DB::table('job_category_cards')->insert($initialCards);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('job_category_cards');
    }
}
