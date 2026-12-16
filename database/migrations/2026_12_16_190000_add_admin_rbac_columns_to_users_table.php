<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('users', 'admin_role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('admin_role', 60)->nullable()->after('role_id');
            });
        }
        if (!Schema::hasColumn('users', 'admin_permissions')) {
            Schema::table('users', function (Blueprint $table) {
                $table->text('admin_permissions')->nullable()->after('admin_role');
            });
        }
        if (!Schema::hasColumn('users', 'admin_status')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('admin_status', 20)->default('active')->after('admin_permissions');
            });
        }
        if (!Schema::hasColumn('users', 'status_reason')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('status_reason', 255)->nullable()->after('admin_status');
            });
        }
        if (!Schema::hasColumn('users', 'status_updated_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->timestamp('status_updated_at')->nullable()->after('status_reason');
            });
        }

        \App\User::syncSuperAdminAccount();
    }

    public function down()
    {
        $cols = ['status_updated_at', 'status_reason', 'admin_status', 'admin_permissions', 'admin_role'];
        foreach ($cols as $col) {
            if (Schema::hasColumn('users', $col)) {
                Schema::table('users', function (Blueprint $table) use ($col) {
                    $table->dropColumn($col);
                });
            }
        }
    }
};
