<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UpdateLawyerSoloCounselSubscriptionFeatures extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $features = [
            'Precise Search: Full advanced search + filters',
            'Library: Full access to Constitution, Laws, 10K+ Acts, 5K+ Case Laws, Legal Blog',
            'Library of Books: Access to library of books — practice guides, precedents, and reference books',
            'Download & Bookmark: Download, bookmark, and organize your research',
            'Collaboration: Read Blog + Join Chatrooms',
            'Marketplace: Buy and sell books, precedents, and practice resources',
            'Job Search: Post jobs and search for associates, pupils, and support staff, plus find new opportunities',
            'Publishing & Blogging: Publish on the Legal Blog to build your reputation',
            'Credit Score for Discounts: Earn credit score from publishing, blogging, and activity — redeem for subscription discounts',
            'Client Onboarding: Onboard new clients with intake forms and client profiles',
            'Invoicing: Create and send invoices, track payments',
            'Case Tracking: Track case processing — deadlines, court dates, filings, and case progress',
            'Support: 24/7 access + email support',
            'Comprehensive: Full database, updated daily',
            'Best for: Solo practice, court prep',
        ];

        $payload = [
            'features' => json_encode($features, JSON_UNESCAPED_UNICODE),
            'updated_at' => now(),
        ];

        $updated = DB::table('subscriptions')
            ->where('target_role', 'lawyer')
            ->where('type', 'Solo Counsel')
            ->update($payload);

        if ($updated === 0) {
            DB::table('subscriptions')
                ->where('id', 7)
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
            'Full Supreme Court, Court of Appeal & High Court judgments',
            'Download up to 100 official Acts & Case PDFs',
            'Consolidated 4th Republic & Pre-1992 legislation',
            'Private case briefs, notes & Word/PDF exports',
            'Hands-free Audio Reader & Split-View comparison',
        ];

        $payload = [
            'features' => json_encode($original, JSON_UNESCAPED_UNICODE),
            'updated_at' => now(),
        ];

        $updated = DB::table('subscriptions')
            ->where('target_role', 'lawyer')
            ->where('type', 'Solo Counsel')
            ->update($payload);

        if ($updated === 0) {
            DB::table('subscriptions')
                ->where('id', 7)
                ->update($payload);
        }
    }
}
