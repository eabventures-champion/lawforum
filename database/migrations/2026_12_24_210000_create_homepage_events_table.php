<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('homepage_events')) {
            Schema::create('homepage_events', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('slug', 100)->unique();
                $table->string('title', 160);
                $table->string('theme', 40)->default('christmas')->index();
                $table->string('badge_label', 40)->default('FREE GIFT');
                $table->string('teaser_title', 80)->nullable();
                $table->string('teaser_text', 180)->nullable();
                $table->text('description')->nullable();
                $table->string('cta_label', 80)->default('Download Free Gift (PDF)');
                $table->string('file_path', 255)->nullable();
                $table->string('file_name', 255)->nullable();
                $table->unsignedBigInteger('file_size')->nullable();
                $table->unsignedInteger('downloads_count')->default(0);
                $table->boolean('is_active')->default(false)->index();
                $table->date('starts_at')->nullable();
                $table->date('ends_at')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();
            });

            $now = now();
            DB::table('homepage_events')->insertOrIgnore([
                'slug' => 'christmas-gift-package',
                'title' => 'Christmas Gift Package',
                'theme' => 'christmas',
                'badge_label' => 'FREE GIFT',
                'teaser_title' => 'Merry Christmas!',
                'teaser_text' => 'Unwrap your free Christmas legal package!',
                'description' => 'Celebrate the festive season with a complimentary legal reference package curated specially by Legals Forum. Click below to download your free PDF gift instantly.',
                'cta_label' => 'Download Free Gift (PDF)',
                'file_path' => null,
                'file_name' => null,
                'file_size' => null,
                'downloads_count' => 0,
                'is_active' => true,
                'starts_at' => '2026-12-24',
                'ends_at' => '2026-12-31',
                'created_by' => null,
                'updated_by' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('homepage_events');
    }
};
