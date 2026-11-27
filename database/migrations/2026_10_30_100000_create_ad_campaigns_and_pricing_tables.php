<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Ad Duration Packages (Pricing set by Admin)
        if (!Schema::hasTable('ad_durations')) {
            Schema::create('ad_durations', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->integer('days');
                $table->decimal('price', 10, 2);
                $table->string('currency', 10)->default('GHS');
                $table->boolean('is_active')->default(true);
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });

            // Seed default duration packages
            $now = now();
            DB::table('ad_durations')->insert([
                ['name' => '7 Days', 'days' => 7, 'price' => 150.00, 'currency' => 'GHS', 'is_active' => true, 'sort_order' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['name' => '14 Days (2 Weeks)', 'days' => 14, 'price' => 280.00, 'currency' => 'GHS', 'is_active' => true, 'sort_order' => 2, 'created_at' => $now, 'updated_at' => $now],
                ['name' => '30 Days (1 Month)', 'days' => 30, 'price' => 500.00, 'currency' => 'GHS', 'is_active' => true, 'sort_order' => 3, 'created_at' => $now, 'updated_at' => $now],
                ['name' => '60 Days (2 Months)', 'days' => 60, 'price' => 900.00, 'currency' => 'GHS', 'is_active' => true, 'sort_order' => 4, 'created_at' => $now, 'updated_at' => $now],
            ]);
        }

        // 2. Ad System Settings (Rotation duration, currency, etc.)
        if (!Schema::hasTable('ad_settings')) {
            Schema::create('ad_settings', function (Blueprint $table) {
                $table->id();
                $table->string('key')->unique();
                $table->text('value')->nullable();
                $table->timestamps();
            });

            $now = now();
            DB::table('ad_settings')->insert([
                ['key' => 'ad_display_seconds', 'value' => '8', 'created_at' => $now, 'updated_at' => $now],
                ['key' => 'ad_currency', 'value' => 'GHS', 'created_at' => $now, 'updated_at' => $now],
                ['key' => 'ad_require_payment', 'value' => '1', 'created_at' => $now, 'updated_at' => $now],
            ]);
        }

        // 3. Ad Campaigns (Submitted by Users & Guests, Approved by Admin)
        if (!Schema::hasTable('ad_campaigns')) {
            Schema::create('ad_campaigns', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('advertiser_name');
                $table->string('advertiser_email');
                $table->string('advertiser_phone')->nullable();
                $table->string('image_path');
                $table->text('target_url');
                $table->unsignedBigInteger('ad_duration_id')->nullable();
                $table->integer('duration_days');
                $table->decimal('amount', 10, 2);
                $table->string('currency', 10)->default('GHS');
                $table->string('payment_status', 30)->default('pending'); // pending, paid, failed, refunded
                $table->string('payment_reference')->nullable();
                $table->string('payment_method', 50)->nullable();
                $table->string('status', 30)->default('pending_approval'); // pending_payment, pending_approval, approved, rejected, paused, expired
                $table->text('rejection_reason')->nullable();
                $table->text('admin_notes')->nullable();
                $table->timestamp('approved_at')->nullable();
                $table->timestamp('starts_at')->nullable();
                $table->timestamp('expires_at')->nullable();
                $table->unsignedInteger('views_count')->default(0);
                $table->unsignedInteger('clicks_count')->default(0);
                $table->timestamps();

                $table->index(['status', 'starts_at', 'expires_at']);
                $table->index('user_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ad_campaigns');
        Schema::dropIfExists('ad_settings');
        Schema::dropIfExists('ad_durations');
    }
};
