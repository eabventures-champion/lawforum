<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UpdateLawyerChambersTeamSubscriptionFeatures extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $features = [
            'Everything in Single User, plus:',
            'Collaboration: Private Practice Chatroom for your team',
            'Shared Workspace: Shared case folders, bookmarks & team notes',
            'Client Onboarding: Shared client onboarding — all 3 users can manage clients',
            'Invoicing: Team invoicing — track who billed what, shared payment records',
            'Case Tracking: Shared case tracking — assign tasks, follow case progress together',
            'Publishing & Blogging: All users can publish, with firm profile',
            'Support: Priority support',
            'Best for: Small chambers, collaborative briefs',
        ];

        $payload = [
            'features' => json_encode($features, JSON_UNESCAPED_UNICODE),
            'updated_at' => now(),
        ];

        $updated = DB::table('subscriptions')
            ->where('target_role', 'lawyer')
            ->where('type', 'Chambers Team')
            ->update($payload);

        if ($updated === 0) {
            DB::table('subscriptions')
                ->where('id', 8)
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
            '5 collaborative chambers seats under one billing workspace',
            'Up to 300 official document & judgment downloads',
            'Shared research bookmarks, case notes & team comments',
            'Full Supreme, Appeal & High Court jurisprudence',
            'Priority legal support & practitioner chatrooms',
        ];

        $payload = [
            'features' => json_encode($original, JSON_UNESCAPED_UNICODE),
            'updated_at' => now(),
        ];

        $updated = DB::table('subscriptions')
            ->where('target_role', 'lawyer')
            ->where('type', 'Chambers Team')
            ->update($payload);

        if ($updated === 0) {
            DB::table('subscriptions')
                ->where('id', 8)
                ->update($payload);
        }
    }
}
