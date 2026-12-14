<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RenameLawyerChambersAndLawFirmSubscriptionTypes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('subscriptions')) {
            return;
        }

        $now = now();

        $chambersUpdated = DB::table('subscriptions')
            ->where('target_role', 'lawyer')
            ->where('type', 'Chambers Team')
            ->update([
                'type' => 'Chambers',
                'updated_at' => $now,
            ]);

        if ($chambersUpdated === 0) {
            DB::table('subscriptions')
                ->where('id', 8)
                ->where('target_role', 'lawyer')
                ->update([
                    'type' => 'Chambers',
                    'updated_at' => $now,
                ]);
        }

        $lawFirmUpdated = DB::table('subscriptions')
            ->where('target_role', 'lawyer')
            ->where('type', 'Law Firm Enterprise')
            ->update([
                'type' => 'Law Firm',
                'updated_at' => $now,
            ]);

        if ($lawFirmUpdated === 0) {
            DB::table('subscriptions')
                ->where('id', 9)
                ->where('target_role', 'lawyer')
                ->update([
                    'type' => 'Law Firm',
                    'updated_at' => $now,
                ]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (!Schema::hasTable('subscriptions')) {
            return;
        }

        $now = now();

        DB::table('subscriptions')
            ->where('target_role', 'lawyer')
            ->where('type', 'Chambers')
            ->update([
                'type' => 'Chambers Team',
                'updated_at' => $now,
            ]);

        DB::table('subscriptions')
            ->where('target_role', 'lawyer')
            ->where('type', 'Law Firm')
            ->update([
                'type' => 'Law Firm Enterprise',
                'updated_at' => $now,
            ]);
    }
}
