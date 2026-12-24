<?php

use Illuminate\Database\Migrations\Migration;

class EnsureNewRegisteredUsersInAllUsers extends Migration
{
    public function up()
    {
        \App\User::ensureDirectoryPartitionColumn();
        \App\User::backfillActiveDirectoryEmails();
    }

    public function down()
    {
        // Safe data backfill; no destructive rollback needed.
    }
}
