<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddInAllUsersToUsersTable extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('users', 'in_all_users')) {
            Schema::table('users', function (Blueprint $table) {
                $table->boolean('in_all_users')->default(false)->index()->after('reclaimed_at');
            });
        }

        \App\User::backfillActiveDirectoryEmails();
    }

    public function down()
    {
        if (Schema::hasColumn('users', 'in_all_users')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropIndex(['in_all_users']);
                $table->dropColumn('in_all_users');
            });
        }
    }
}
