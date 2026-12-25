<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('homepage_event_downloads')) {
            Schema::create('homepage_event_downloads', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('homepage_event_id')->index();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('visitor_key', 100)->index();
                $table->string('visitor_token', 64)->nullable()->index();
                $table->string('ip_address', 45)->nullable()->index();
                $table->string('device_type', 20)->default('desktop');
                $table->string('user_agent', 500)->nullable();
                $table->boolean('is_repeat')->default(false)->index();
                $table->timestamp('created_at')->nullable()->index();

                $table->index(['homepage_event_id', 'visitor_key'], 'hed_event_visitor_idx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('homepage_event_downloads');
    }
};
