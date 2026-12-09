<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsPinnedToSearchHistoriesTable extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('search_histories', 'is_pinned')) {
            Schema::table('search_histories', function (Blueprint $table) {
                $table->boolean('is_pinned')->default(false)->after('category');
                $table->index(['user_id', 'is_pinned'], 'search_histories_user_pinned_idx');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('search_histories', 'is_pinned')) {
            Schema::table('search_histories', function (Blueprint $table) {
                $table->dropIndex('search_histories_user_pinned_idx');
                $table->dropColumn('is_pinned');
            });
        }
    }
}
