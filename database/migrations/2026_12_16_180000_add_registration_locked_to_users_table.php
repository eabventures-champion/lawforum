<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('users', 'registration_locked')) {
            Schema::table('users', function (Blueprint $table) {
                $table->boolean('registration_locked')->default(false)->after('email_verified_at');
            });
        }

        \App\User::backfillProtectedRegistrationLocks();
    }

    public function down()
    {
        if (Schema::hasColumn('users', 'registration_locked')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('registration_locked');
            });
        }
    }
};
