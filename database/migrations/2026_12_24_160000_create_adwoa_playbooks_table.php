<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('adwoa_playbooks')) {
            Schema::create('adwoa_playbooks', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('slug', 80)->unique();
                $table->string('title', 160);
                $table->text('triggers');
                $table->text('search_terms')->nullable();
                $table->string('summary', 300);
                $table->json('steps');
                $table->json('follow_ups')->nullable();
                $table->boolean('is_urgent')->default(false);
                $table->boolean('is_active')->default(true)->index();
                $table->string('source_gap_question', 300)->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('adwoa_playbooks');
    }
};
