<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('sent_emails')) {
            Schema::create('sent_emails', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('from_email', 255)->nullable();
                $table->string('from_name', 255)->nullable();
                $table->string('to_email', 255)->index();
                $table->string('to_name', 255)->nullable();
                $table->text('cc')->nullable();
                $table->text('bcc')->nullable();
                $table->string('subject', 500)->nullable()->index();
                $table->longText('body_html')->nullable();
                $table->longText('body_text')->nullable();
                $table->string('source', 50)->default('system')->index();
                $table->unsignedBigInteger('campaign_id')->nullable()->index();
                $table->unsignedBigInteger('sent_by')->nullable()->index();
                $table->boolean('has_attachments')->default(false);
                $table->unsignedSmallInteger('attachment_count')->default(0);
                $table->timestamp('sent_at')->nullable()->index();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('sent_emails');
    }
};
