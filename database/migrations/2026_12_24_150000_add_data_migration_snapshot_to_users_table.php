<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'data_migration_snapshot')) {
            Schema::table('users', function (Blueprint $table) {
                $table->json('data_migration_snapshot')->nullable()->after('reclaimed_at');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'data_migration_snapshot')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('data_migration_snapshot');
            });
        }
    }
};
