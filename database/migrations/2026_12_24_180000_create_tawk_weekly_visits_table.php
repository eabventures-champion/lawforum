<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('tawk_weekly_visits')) {
            Schema::create('tawk_weekly_visits', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedSmallInteger('report_year')->index();
                $table->unsignedTinyInteger('report_month')->index();
                $table->date('week_start')->unique();
                $table->date('week_end');
                $table->unsignedInteger('visits')->default(0);
                $table->string('notes', 255)->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();

                $table->index(['report_year', 'report_month', 'week_start'], 'tawk_visits_year_month_week_idx');
            });

            $now = now();
            DB::table('tawk_weekly_visits')->insertOrIgnore([
                [
                    'report_year' => 2026,
                    'report_month' => 8,
                    'week_start' => '2026-08-10',
                    'week_end' => '2026-08-16',
                    'visits' => 180,
                    'notes' => null,
                    'created_by' => null,
                    'updated_by' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'report_year' => 2026,
                    'report_month' => 8,
                    'week_start' => '2026-08-17',
                    'week_end' => '2026-08-23',
                    'visits' => 292,
                    'notes' => null,
                    'created_by' => null,
                    'updated_by' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'report_year' => 2026,
                    'report_month' => 8,
                    'week_start' => '2026-08-24',
                    'week_end' => '2026-08-30',
                    'visits' => 16,
                    'notes' => null,
                    'created_by' => null,
                    'updated_by' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'report_year' => 2026,
                    'report_month' => 8,
                    'week_start' => '2026-08-31',
                    'week_end' => '2026-09-06',
                    'visits' => 22,
                    'notes' => null,
                    'created_by' => null,
                    'updated_by' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'report_year' => 2026,
                    'report_month' => 12,
                    'week_start' => '2026-12-14',
                    'week_end' => '2026-12-20',
                    'visits' => 248,
                    'notes' => null,
                    'created_by' => null,
                    'updated_by' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tawk_weekly_visits');
    }
};
