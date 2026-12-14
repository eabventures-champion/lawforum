<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UpdateStudentStudyGroupSubscriptionFeatures extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $features = [
            'Everything in Single User, plus',
            'Collaboration: Private Study Group Chatroom for your group',
            'Shared Workspace: Shared bookmarks & reading lists for the whole group',
            'Marketplace: Buy and sell as a group, share resources',
            'Publishing & Blogging: Group publishing — co-author articles and earn credit score together',
            'Support: Priority group support',
            'Best for: Moot, study groups, class projects',
        ];

        $payload = [
            'features' => json_encode($features, JSON_UNESCAPED_UNICODE),
            'updated_at' => now(),
        ];

        $updated = DB::table('subscriptions')
            ->where('target_role', 'student')
            ->where('type', 'Study Group')
            ->update($payload);

        if ($updated === 0) {
            DB::table('subscriptions')
                ->where('id', 6)
                ->update($payload);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $original = [
            'Full academic year access to Ghana Statutes & Case Laws',
            'Up to 150 official PDF document downloads',
            'Curated Legal PDF Library & hands-free Audio Reader',
            'Unlimited section bookmarks & thesis annotations',
            'Student discussion chatrooms & peer study threads',
        ];

        $payload = [
            'features' => json_encode($original, JSON_UNESCAPED_UNICODE),
            'updated_at' => now(),
        ];

        $updated = DB::table('subscriptions')
            ->where('target_role', 'student')
            ->where('type', 'Study Group')
            ->update($payload);

        if ($updated === 0) {
            DB::table('subscriptions')
                ->where('id', 6)
                ->update($payload);
        }
    }
}
