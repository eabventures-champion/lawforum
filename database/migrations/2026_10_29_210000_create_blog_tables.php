<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateBlogTables extends Migration
{
    /**
     * Run the migrations.
     *
     * Creates the Blog module tables:
     *  - blog_categories : admin-managed topic categories
     *  - blog_posts      : posts written by admins, researchers, lawyers and students
     *
     * @return void
     */
    public function up()
    {
        Schema::create('blog_categories', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('description', 500)->nullable();
            $table->string('color', 20)->default('#3b82f6');
            $table->string('icon', 80)->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('blog_posts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id')->index();
            $table->unsignedBigInteger('blog_category_id')->nullable()->index();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('excerpt')->nullable();
            $table->longText('content')->nullable();
            $table->string('cover_image')->nullable();
            $table->text('tags')->nullable(); // JSON encoded array
            // draft | published | hidden (hidden = unpublished by an admin)
            $table->string('status', 20)->default('draft')->index();
            // Ads consent captured at publish time
            $table->boolean('show_ads')->default(false);
            $table->timestamp('ads_confirmed_at')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->string('meta_title')->nullable();
            $table->string('meta_description', 300)->nullable();
            $table->unsignedSmallInteger('reading_time')->default(1); // minutes
            $table->unsignedInteger('views_count')->default(0);
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();
        });

        // Seed sensible default categories
        $now = now();
        $defaults = [
            ['Constitutional Law', 'fa-solid fa-landmark-flag', '#3b82f6'],
            ['Criminal Law', 'fa-solid fa-handcuffs', '#ef4444'],
            ['Corporate & Commercial', 'fa-solid fa-building', '#10b981'],
            ['Human Rights', 'fa-solid fa-hand-holding-heart', '#ec4899'],
            ['Case Analysis', 'fa-solid fa-gavel', '#f59e0b'],
            ['Legal Research', 'fa-solid fa-microscope', '#8b5cf6'],
            ['Legal Education', 'fa-solid fa-graduation-cap', '#14b8a6'],
            ['Legal Practice & Careers', 'fa-solid fa-briefcase', '#f97316'],
            ['Legal Technology', 'fa-solid fa-microchip', '#06b6d4'],
            ['Opinion & Commentary', 'fa-solid fa-comment-dots', '#a855f7'],
        ];

        $rows = [];
        foreach ($defaults as $i => [$name, $icon, $color]) {
            $rows[] = [
                'name'       => $name,
                'slug'       => \Illuminate\Support\Str::slug($name),
                'icon'       => $icon,
                'color'      => $color,
                'is_active'  => true,
                'sort_order' => $i + 1,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        DB::table('blog_categories')->insert($rows);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('blog_posts');
        Schema::dropIfExists('blog_categories');
    }
}
