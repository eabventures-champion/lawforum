<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UpdateStudentSingleUserSubscriptionFeatures extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $features = [
            'Precise Search: Full advanced search + filters to find exact statutes, cases, and constitutional provisions',
            'Library: Full access to Constitution, Laws, 10K+ Acts, 5K+ Case Laws, Legal Blog',
            'Library of Books: Access to library of books — textbooks, study guides, and reference materials',
            'Download & Bookmark: Download, bookmark, and organize your research',
            'Collaboration: Read Blog + Join Chatrooms with students, lawyers, and researchers',
            'Marketplace: Buy and sell books, notes, and study materials in the marketplace',
            'Job Search: Access job search — internships, pupillage, and entry-level legal roles',
            'Publishing & Blogging: Publish articles and case analyses on the Legal Blog',
            'Credit Score for Discounts: Earn credit score from publishing, blogging, and community activity — redeem for subscription discounts',
            'Support: 24/7 access + email support',
            'Comprehensive: Full database, updated daily',
            'Best for: Exams, assignments, thesis',
        ];

        $payload = [
            'features' => json_encode($features, JSON_UNESCAPED_UNICODE),
            'updated_at' => now(),
        ];

        $updated = DB::table('subscriptions')
            ->where('target_role', 'student')
            ->where('type', 'Single User')
            ->update($payload);

        if ($updated === 0) {
            DB::table('subscriptions')
                ->where('id', 5)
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
            'Free Access to 1992 Constitution & Pre-4th Republic Laws',
            'Download up to 40 documents (4th Republic Laws & Cases) per semester',
            'Exam-ready case citations & section bookmarking',
            'Personal study notes with PDF & Word exports',
            '24/7 mobile, tablet & campus access',
        ];

        $payload = [
            'features' => json_encode($original, JSON_UNESCAPED_UNICODE),
            'updated_at' => now(),
        ];

        $updated = DB::table('subscriptions')
            ->where('target_role', 'student')
            ->where('type', 'Single User')
            ->update($payload);

        if ($updated === 0) {
            DB::table('subscriptions')
                ->where('id', 5)
                ->update($payload);
        }
    }
}
