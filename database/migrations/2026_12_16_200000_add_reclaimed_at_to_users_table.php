<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('users', 'reclaimed_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->timestamp('reclaimed_at')->nullable()->after('registration_locked');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('users', 'reclaimed_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('reclaimed_at');
            });
        }
    }
};
