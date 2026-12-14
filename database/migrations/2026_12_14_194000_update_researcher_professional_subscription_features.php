<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UpdateResearcherProfessionalSubscriptionFeatures extends Migration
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
            'Collaboration: Private Research Chatroom for your team',
            'Shared Workspace: Shared literature lists & project folders',
            'Marketplace: Team buying and selling, shared resources',
            'Publishing & Blogging: Co-authored publishing, shared credit score',
            'Support: Priority support',
            'Best for: Joint research, department projects',
        ];

        $payload = [
            'features' => json_encode($features, JSON_UNESCAPED_UNICODE),
            'updated_at' => now(),
        ];

        $updated = DB::table('subscriptions')
            ->where('target_role', 'researcher')
            ->where('type', 'Professional')
            ->update($payload);

        if ($updated === 0) {
            DB::table('subscriptions')
                ->where('id', 2)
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
            'Download 100 documents (4th Republic Laws and Cases) for 3 months',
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
            ->where('type', 'Professional')
            ->update($payload);

        if ($updated === 0) {
            DB::table('subscriptions')
                ->where('id', 2)
                ->update($payload);
        }
    }
}
