<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStudentFieldsToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'id_card_no')) {
                $table->string('id_card_no', 100)->nullable()->after('researcher_type_other');
            }
            if (!Schema::hasColumn('users', 'year_of_completion')) {
                $table->string('year_of_completion', 20)->nullable()->after('id_card_no');
            }
            if (!Schema::hasColumn('users', 'institution')) {
                $table->string('institution', 255)->nullable()->after('year_of_completion');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $columns = [];
            foreach (['id_card_no', 'year_of_completion', 'institution'] as $col) {
                if (Schema::hasColumn('users', $col)) {
                    $columns[] = $col;
                }
            }
            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
}
