<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('bulk_email_campaigns')) {
            return;
        }

        if (!Schema::hasColumn('bulk_email_campaigns', 'daily_limit')) {
            Schema::table('bulk_email_campaigns', function (Blueprint $table) {
                $table->unsignedInteger('daily_limit')->default(100)->after('embed_images');
            });
        }
        if (!Schema::hasColumn('bulk_email_campaigns', 'auto_continue_daily')) {
            Schema::table('bulk_email_campaigns', function (Blueprint $table) {
                $table->boolean('auto_continue_daily')->default(true)->after('daily_limit');
            });
        }
        if (!Schema::hasColumn('bulk_email_campaigns', 'next_send_at')) {
            Schema::table('bulk_email_campaigns', function (Blueprint $table) {
                $table->timestamp('next_send_at')->nullable()->after('completed_at');
            });
        }
        if (!Schema::hasColumn('bulk_email_campaigns', 'daily_limit_reached_at')) {
            Schema::table('bulk_email_campaigns', function (Blueprint $table) {
                $table->timestamp('daily_limit_reached_at')->nullable()->after('next_send_at');
            });
        }
    }

    public function down()
    {
        if (!Schema::hasTable('bulk_email_campaigns')) {
            return;
        }

        $cols = ['daily_limit_reached_at', 'next_send_at', 'auto_continue_daily', 'daily_limit'];
        foreach ($cols as $col) {
            if (Schema::hasColumn('bulk_email_campaigns', $col)) {
                Schema::table('bulk_email_campaigns', function (Blueprint $table) use ($col) {
                    $table->dropColumn($col);
                });
            }
        }
    }
};
