<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Remove MySQL's implicit ON UPDATE CURRENT_TIMESTAMP on expires_at so
     * updating `attempts` or `used` does not overwrite the OTP expiration time.
     */
    public function up(): void
    {
        DB::statement('ALTER TABLE `admin_two_factor_codes` MODIFY `expires_at` TIMESTAMP NULL DEFAULT NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('ALTER TABLE `admin_two_factor_codes` MODIFY `expires_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP');
    }
};
