<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UpdateLawyerLawFirmEnterpriseSubscriptionFeatures extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $features = [
            'Everything in Practice Fellow, plus',
            'Collaboration: Private Firm Chatroom + team-wide collaboration',
            'Shared Workspace: Advanced shared workspace — case folders, bookmarks, team notes, and admin controls',
            'Client Onboarding: Full firm-wide client onboarding and management',
            'Invoicing: Full firm invoicing system — multiple billers, reports, payment tracking',
            'Case Tracking: Full firm case tracking — dashboard for all cases, deadlines, and team workload',
            'Marketplace: Sell firm publications, books, and templates',
            'Support: Dedicated priority support',
            'Best for: Growing firms, team research',
        ];

        $payload = [
            'features' => json_encode($features, JSON_UNESCAPED_UNICODE),
            'updated_at' => now(),
        ];

        $updated = DB::table('subscriptions')
            ->where('target_role', 'lawyer')
            ->where('type', 'Law Firm Enterprise')
            ->update($payload);

        if ($updated === 0) {
            DB::table('subscriptions')
                ->where('id', 9)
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
            '10 chambers seats with centralized team management',
            'Unlimited official PDF downloads across all statutes & cases',
            'Complete historical & 4th Republic legal archive',
            'Curated Legal PDF Library, Split-View & Audio Reader',
            'Dedicated firm support & priority onboarding',
        ];

        $payload = [
            'features' => json_encode($original, JSON_UNESCAPED_UNICODE),
            'updated_at' => now(),
        ];

        $updated = DB::table('subscriptions')
            ->where('target_role', 'lawyer')
            ->where('type', 'Law Firm Enterprise')
            ->update($payload);

        if ($updated === 0) {
            DB::table('subscriptions')
                ->where('id', 9)
                ->update($payload);
        }
    }
}
