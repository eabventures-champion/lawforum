<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('admin_invitations')) {
            Schema::create('admin_invitations', function (Blueprint $table) {
                $table->id();
                $table->string('email')->index();
                $table->string('token', 100)->unique();
                $table->string('admin_role', 60)->default('administrator');
                $table->text('admin_permissions')->nullable();
                $table->text('note')->nullable();
                $table->unsignedBigInteger('invited_by')->nullable();
                $table->string('status', 20)->default('pending')->index();
                $table->unsignedBigInteger('accepted_user_id')->nullable();
                $table->timestamp('accepted_at')->nullable();
                $table->timestamp('expires_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('admin_invitations');
    }
};
