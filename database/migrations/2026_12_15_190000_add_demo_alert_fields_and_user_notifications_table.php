<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDemoAlertFieldsAndUserNotificationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'demo_expiry_notified_at')) {
                $table->timestamp('demo_expiry_notified_at')->nullable()->after('demo_used');
            }
            if (!Schema::hasColumn('users', 'demo_extension_started_notified_at')) {
                $table->timestamp('demo_extension_started_notified_at')->nullable()->after('demo_expiry_notified_at');
            }
            if (!Schema::hasColumn('users', 'demo_extension_notified_at')) {
                $table->timestamp('demo_extension_notified_at')->nullable()->after('demo_extension_started_notified_at');
            }
            if (!Schema::hasColumn('users', 'demo_final_expired_notified_at')) {
                $table->timestamp('demo_final_expired_notified_at')->nullable()->after('demo_extension_notified_at');
            }
        });

        if (!Schema::hasTable('user_notifications')) {
            Schema::create('user_notifications', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('user_id')->index();
                $table->string('type', 64)->index();
                $table->string('badge_text', 64)->nullable();
                $table->string('title', 191);
                $table->text('message');
                $table->string('action_url', 255)->nullable();
                $table->string('action_label', 80)->nullable();
                $table->timestamp('read_at')->nullable()->index();
                $table->timestamps();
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
        if (Schema::hasTable('user_notifications')) {
            Schema::dropIfExists('user_notifications');
        }

        Schema::table('users', function (Blueprint $table) {
            $cols = [
                'demo_expiry_notified_at',
                'demo_extension_started_notified_at',
                'demo_extension_notified_at',
                'demo_final_expired_notified_at',
            ];
            foreach ($cols as $col) {
                if (Schema::hasColumn('users', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
}
