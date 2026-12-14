<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTargetRoleToSubscriptionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('subscriptions', 'target_role')) {
            Schema::table('subscriptions', function (Blueprint $table) {
                $table->string('target_role', 32)->nullable()->after('type')->index();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumn('subscriptions', 'target_role')) {
            Schema::table('subscriptions', function (Blueprint $table) {
                $table->dropIndex(['target_role']);
                $table->dropColumn('target_role');
            });
        }
    }
}
