<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddAlexpayGatewaySettings extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $now = now();

        // Insert Alexpay-related settings and active gateway selector
        $newSettings = [
            ['key' => 'active_payment_gateway', 'value' => 'flutterwave', 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'alexpay_mode', 'value' => 'test', 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'alexpay_test_public_key', 'value' => env('ALEXPAY_TEST_PUBLIC_KEY', ''), 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'alexpay_test_secret_key', 'value' => env('ALEXPAY_TEST_SECRET_KEY', ''), 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'alexpay_live_public_key', 'value' => env('ALEXPAY_LIVE_PUBLIC_KEY', ''), 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'alexpay_live_secret_key', 'value' => env('ALEXPAY_LIVE_SECRET_KEY', ''), 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'alexpay_api_base_url', 'value' => env('ALEXPAY_API_BASE_URL', 'https://api.alexpay.com/'), 'created_at' => $now, 'updated_at' => $now],
        ];

        foreach ($newSettings as $setting) {
            // Only insert if the key doesn't already exist
            if (!DB::table('payment_settings')->where('key', $setting['key'])->exists()) {
                DB::table('payment_settings')->insert($setting);
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('payment_settings')->whereIn('key', [
            'active_payment_gateway',
            'alexpay_mode',
            'alexpay_test_public_key',
            'alexpay_test_secret_key',
            'alexpay_live_public_key',
            'alexpay_live_secret_key',
            'alexpay_api_base_url',
        ])->delete();
    }
}
