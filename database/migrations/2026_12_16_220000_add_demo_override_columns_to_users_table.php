<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('users', 'demo_custom_end_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->timestamp('demo_custom_end_at')->nullable()->after('demo_started_at');
            });
        }
        if (!Schema::hasColumn('users', 'demo_custom_total_days')) {
            Schema::table('users', function (Blueprint $table) {
                $table->unsignedInteger('demo_custom_total_days')->nullable()->after('demo_custom_end_at');
            });
        }
    }

    public function down()
    {
        $cols = ['demo_custom_total_days', 'demo_custom_end_at'];
        foreach ($cols as $col) {
            if (Schema::hasColumn('users', $col)) {
                Schema::table('users', function (Blueprint $table) use ($col) {
                    $table->dropColumn($col);
                });
            }
        }
    }
};
