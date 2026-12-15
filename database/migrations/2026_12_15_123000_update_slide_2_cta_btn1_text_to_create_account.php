<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        DB::table('homepage_settings')
            ->where('key', 'slide_2_cta_btn1_text')
            ->update([
                'value'      => 'Create Account',
                'updated_at' => $now,
            ]);

        DB::table('homepage_settings')
            ->where('value', 'Create Free Account')
            ->update([
                'value'      => 'Create Account',
                'updated_at' => $now,
            ]);

        try {
            Cache::forget('homepage_settings');
            Cache::forget('homepage_settings_all');
        } catch (\Throwable $e) {
            // Cache flush is best-effort during migration
        }
    }

    public function down(): void
    {
        DB::table('homepage_settings')
            ->where('key', 'slide_2_cta_btn1_text')
            ->where('value', 'Create Account')
            ->update([
                'value'      => 'Create Free Account',
                'updated_at' => now(),
            ]);

        try {
            Cache::forget('homepage_settings');
            Cache::forget('homepage_settings_all');
        } catch (\Throwable $e) {
            // Cache flush is best-effort during rollback
        }
    }
};
