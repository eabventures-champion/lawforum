<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLegalCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('legal_categories', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('icon')->default('fa-scale-balanced');
            $table->string('color')->default('#3b82f6');
            $table->string('badge_text')->nullable();
            $table->json('sources')->nullable(); // e.g. ["constitution"], ["post1992_acts", "pre1992_acts"], etc.
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('category_document_mappings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('category_id');
            $table->string('document_type')->default('custom'); // post1992_act, pre1992_act, regulation, case_law, library_pdf, custom
            $table->unsignedBigInteger('document_id')->nullable();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->string('citation')->nullable();
            $table->text('url');
            $table->string('year', 10)->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_downloadable')->default(true);
            $table->timestamps();

            $table->foreign('category_id')->references('id')->on('legal_categories')->onDelete('cascade');
            $table->index(['category_id', 'document_type']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('category_document_mappings');
        Schema::dropIfExists('legal_categories');
    }
}
