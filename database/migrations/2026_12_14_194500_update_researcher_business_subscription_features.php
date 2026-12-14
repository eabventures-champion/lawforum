<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UpdateResearcherBusinessSubscriptionFeatures extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $features = [
            'Everything in Professional, plus',
            'Collaboration: Private Research Chatroom + institutional collaboration',
            'Shared Workspace: Advanced shared workspace — literature lists, project folders, team notes, admin controls',
            'Publishing & Blogging: Institutional profile + all users can publish',
            'Job Search: Post research roles and recruit team members',
            'Support: Dedicated priority support',
            'Best for: Large studies, institutional research',
        ];

        $payload = [
            'features' => json_encode($features, JSON_UNESCAPED_UNICODE),
            'updated_at' => now(),
        ];

        $updated = DB::table('subscriptions')
            ->where('target_role', 'researcher')
            ->where('type', 'Business')
            ->update($payload);

        if ($updated === 0) {
            DB::table('subscriptions')
                ->where('id', 3)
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
            'Free Access and Downloads to Constitution and Pre-4th Republic Laws',
            'Download 200 documents (4th Republic Laws and Cases) for 1 year',
            'High-Speed Official PDF Document Downloads',
            'Search Filter & Section Bookmarking',
            'Personal Document Notes & Annotations',
        ];

        $payload = [
            'features' => json_encode($original, JSON_UNESCAPED_UNICODE),
            'updated_at' => now(),
        ];

        $updated = DB::table('subscriptions')
            ->where('target_role', 'researcher')
            ->where('type', 'Business')
            ->update($payload);

        if ($updated === 0) {
            DB::table('subscriptions')
                ->where('id', 3)
                ->update($payload);
        }
    }
}
