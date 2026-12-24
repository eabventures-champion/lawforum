<?php

use Illuminate\Database\Migrations\Migration;

class MigrateReturningDataUsersToAllUsers extends Migration
{
    public function up()
    {
        \App\User::ensureDirectoryPartitionColumn();
        \App\User::syncNewRegistrationsToAllUsers();
    }

    public function down()
    {
        // Safe data backfill; no destructive rollback needed.
    }
}
