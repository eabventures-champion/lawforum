<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('homepage_events')) {
            return;
        }

        $row = DB::table('homepage_events')
            ->where('slug', 'christmas-gift-package')
            ->first();

        if ($row && ($row->starts_at === null || $row->ends_at === null)) {
            DB::table('homepage_events')
                ->where('id', $row->id)
                ->update([
                    'starts_at' => $row->starts_at ?: '2026-12-24',
                    'ends_at' => $row->ends_at ?: '2026-12-31',
                    'updated_at' => now(),
                ]);
        }
    }

    public function down(): void
    {
        // Keep duration data intact on rollback
    }
};
