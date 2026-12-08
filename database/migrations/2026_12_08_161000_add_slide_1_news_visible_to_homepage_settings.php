<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $exists = DB::table('homepage_settings')->where('key', 'slide_1_news_visible')->exists();
        if (!$exists) {
            DB::table('homepage_settings')->insert([
                'key' => 'slide_1_news_visible',
                'value' => '0',
                'label' => 'Show Legal News Card on Homepage',
                'type' => 'boolean',
                'group' => 'slide_1',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('homepage_settings')
            ->where('key', 'slide_1_news_visible')
            ->delete();
    }
};
