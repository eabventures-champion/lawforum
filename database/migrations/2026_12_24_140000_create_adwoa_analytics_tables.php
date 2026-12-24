<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('adwoa_interactions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('conversation_id', 64)->nullable()->index();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('guest_id', 64)->nullable()->index();
            $table->boolean('is_guest')->default(true)->index();
            $table->string('source', 30)->default('typed')->index();
            $table->text('question');
            $table->text('reply');
            $table->string('topic', 60)->default('general')->index();
            $table->string('engine', 40)->default('platform_corpus')->index();
            $table->unsignedSmallInteger('citations_count')->default(0)->index();
            $table->json('citations')->nullable();
            $table->boolean('was_fallback')->default(false)->index();
            $table->unsignedInteger('response_time_ms')->nullable();
            $table->tinyInteger('feedback')->nullable()->index();
            $table->timestamp('feedback_at')->nullable();
            $table->string('page_url', 500)->nullable();
            $table->string('ip_address', 45)->nullable()->index();
            $table->string('device_type', 20)->default('desktop')->index();
            $table->string('user_agent', 500)->nullable();
            $table->timestamps();

            $table->index('created_at');
        });

        Schema::create('adwoa_events', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('event_type', 40)->index();
            $table->unsignedBigInteger('interaction_id')->nullable()->index();
            $table->string('conversation_id', 64)->nullable()->index();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('guest_id', 64)->nullable()->index();
            $table->boolean('is_guest')->default(true)->index();
            $table->string('target_url', 500)->nullable();
            $table->string('target_label', 255)->nullable();
            $table->string('page_url', 500)->nullable();
            $table->string('ip_address', 45)->nullable()->index();
            $table->string('device_type', 20)->default('desktop')->index();
            $table->timestamps();

            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('adwoa_events');
        Schema::dropIfExists('adwoa_interactions');
    }
};
