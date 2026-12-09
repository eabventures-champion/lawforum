<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bulk_email_campaigns', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('created_by')->nullable()->index();
            $table->string('subject', 255);
            $table->string('preview_text', 255)->nullable();
            $table->longText('body_html');
            $table->string('banner_image', 500)->nullable();
            $table->boolean('embed_images')->default(false);
            $table->string('audience_type', 50)->default('all');
            $table->json('audience_filters')->nullable();
            $table->string('status', 30)->default('draft')->index();
            $table->unsignedInteger('total_recipients')->default(0);
            $table->unsignedInteger('sent_count')->default(0);
            $table->unsignedInteger('rejected_count')->default(0);
            $table->unsignedInteger('pending_count')->default(0);
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('bulk_email_recipients', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('campaign_id');
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('name', 255)->nullable();
            $table->string('email', 255)->nullable();
            $table->string('status', 30)->default('pending');
            $table->string('rejection_category', 50)->nullable();
            $table->text('error_message')->nullable();
            $table->unsignedSmallInteger('attempts')->default(0);
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();

            $table->foreign('campaign_id')
                ->references('id')
                ->on('bulk_email_campaigns')
                ->onDelete('cascade');

            $table->index(['campaign_id', 'status']);
            $table->index(['campaign_id', 'email']);
            $table->index(['campaign_id', 'rejection_category']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bulk_email_recipients');
        Schema::dropIfExists('bulk_email_campaigns');
    }
};
