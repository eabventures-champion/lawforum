<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddAdmin2faEnabledToRegistrationSettings extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $now = now();

        DB::table('registration_settings')->updateOrInsert(
            ['key' => 'admin_2fa_enabled'],
            [
                'value' => '1',
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('registration_settings')
            ->where('key', 'admin_2fa_enabled')
            ->delete();
    }
}
