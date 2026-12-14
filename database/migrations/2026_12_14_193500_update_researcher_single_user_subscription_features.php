<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UpdateResearcherSingleUserSubscriptionFeatures extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $features = [
            'Precise Search: Full advanced search + filters + citation tracking',
            'Library: Full access to Constitution, Laws, 10K+ Acts, 5K+ Case Laws, Legal Blog, Global Index',
            'Library of Books: Access to library of books — academic texts, journals, and reference books',
            'Download & Bookmark: Download, bookmark, and organize + export for bibliography',
            'Collaboration: Read Blog + Join Chatrooms',
            'Marketplace: Buy and sell books, research papers, and academic resources',
            'Job Search: Find research fellowships, academic roles, and consultancy opportunities',
            'Publishing & Blogging: Publish research and articles on the Legal Blog',
            'Credit Score for Discounts: Earn credit score from publishing, blogging, and community activity — redeem for subscription discounts',
            'Support: 24/7 access + email support',
            'Comprehensive: Full database, updated daily',
            'Best for: Thesis, journal article, policy paper',
        ];

        $payload = [
            'features' => json_encode($features, JSON_UNESCAPED_UNICODE),
            'updated_at' => now(),
        ];

        $updated = DB::table('subscriptions')
            ->where('target_role', 'researcher')
            ->where('type', 'Single User')
            ->update($payload);

        if ($updated === 0) {
            DB::table('subscriptions')
                ->where('id', 1)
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
            'Download 50 documents (4th Republic Laws and Cases) for 3months',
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
            ->where('type', 'Single User')
            ->update($payload);

        if ($updated === 0) {
            DB::table('subscriptions')
                ->where('id', 1)
                ->update($payload);
        }
    }
}
