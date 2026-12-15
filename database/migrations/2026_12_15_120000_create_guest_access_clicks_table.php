<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guest_access_clicks', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('source', 60)->default('other')->index();
            $table->string('ip_address', 45)->nullable()->index();
            $table->string('session_id', 120)->nullable()->index();
            $table->string('device_type', 20)->default('desktop')->index();
            $table->string('user_agent', 500)->nullable();
            $table->string('referer_url', 500)->nullable();
            $table->string('redirect_to', 500)->nullable();
            $table->timestamps();

            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guest_access_clicks');
    }
};
