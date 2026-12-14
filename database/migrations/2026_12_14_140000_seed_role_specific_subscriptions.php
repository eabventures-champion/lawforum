<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SeedRoleSpecificSubscriptions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('subscriptions') || !Schema::hasColumn('subscriptions', 'target_role')) {
            return;
        }

        if (DB::table('subscriptions')->whereNotNull('target_role')->count() > 0) {
            return;
        }

        $now = now();

        // Preserve existing subscription IDs (1..4) as Researcher plans so user.subscription_id stays intact
        DB::table('subscriptions')
            ->whereNull('target_role')
            ->update([
                'target_role' => 'researcher',
                'updated_at' => $now,
            ]);

        $studentPlans = [
            [
                'type' => 'Semester Pass',
                'target_role' => 'student',
                'currency' => 'GHS',
                'price' => 30.00,
                'duration' => 90,
                'duration_text' => 'per semester',
                'no_downloads' => 40,
                'max_users' => 1,
                'highlight_text' => 'Up to 40 document downloads',
                'features' => json_encode([
                    'Free Access to 1992 Constitution & Pre-4th Republic Laws',
                    'Download up to 40 documents (4th Republic Laws & Cases) per semester',
                    'Exam-ready case citations & section bookmarking',
                    'Personal study notes with PDF & Word exports',
                    '24/7 mobile, tablet & campus access',
                ]),
                'general_notes' => 'Free Access to 1992 Constitution & Pre-4th Republic Laws',
                'specific_notes' => 'Download up to 40 documents (4th Republic Laws & Cases) per semester',
                'badge' => null,
                'button_text' => 'Subscribe Now',
                'is_active' => true,
                'is_button_disabled' => false,
                'is_popular' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'type' => 'Academic Year',
                'target_role' => 'student',
                'currency' => 'GHS',
                'price' => 80.00,
                'duration' => 365,
                'duration_text' => 'per year',
                'no_downloads' => 150,
                'max_users' => 1,
                'highlight_text' => 'Up to 150 document downloads',
                'features' => json_encode([
                    'Full academic year access to Ghana Statutes & Case Laws',
                    'Up to 150 official PDF document downloads',
                    'Curated Legal PDF Library & hands-free Audio Reader',
                    'Unlimited section bookmarks & thesis annotations',
                    'Student discussion chatrooms & peer study threads',
                ]),
                'general_notes' => 'Full academic year access to Ghana Statutes & Case Laws',
                'specific_notes' => 'Up to 150 official PDF document downloads',
                'badge' => 'Best for Students',
                'button_text' => 'Subscribe Now',
                'is_active' => true,
                'is_button_disabled' => false,
                'is_popular' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        $lawyerPlans = [
            [
                'type' => 'Solo Counsel',
                'target_role' => 'lawyer',
                'currency' => 'GHS',
                'price' => 120.00,
                'duration' => 90,
                'duration_text' => 'for 3 months',
                'no_downloads' => 100,
                'max_users' => 1,
                'highlight_text' => 'Up to 100 document downloads',
                'features' => json_encode([
                    'Full Supreme Court, Court of Appeal & High Court judgments',
                    'Download up to 100 official Acts & Case PDFs',
                    'Consolidated 4th Republic & Pre-1992 legislation',
                    'Private case briefs, notes & Word/PDF exports',
                    'Hands-free Audio Reader & Split-View comparison',
                ]),
                'general_notes' => 'Full Supreme Court, Court of Appeal & High Court judgments',
                'specific_notes' => 'Download up to 100 official Acts & Case PDFs',
                'badge' => null,
                'button_text' => 'Subscribe Now',
                'is_active' => true,
                'is_button_disabled' => false,
                'is_popular' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'type' => 'Chambers Team',
                'target_role' => 'lawyer',
                'currency' => 'GHS',
                'price' => 250.00,
                'duration' => 180,
                'duration_text' => 'for 6 months',
                'no_downloads' => 300,
                'max_users' => 5,
                'highlight_text' => 'Up to 300 document downloads',
                'features' => json_encode([
                    '5 collaborative chambers seats under one billing workspace',
                    'Up to 300 official document & judgment downloads',
                    'Shared research bookmarks, case notes & team comments',
                    'Full Supreme, Appeal & High Court jurisprudence',
                    'Priority legal support & practitioner chatrooms',
                ]),
                'general_notes' => '5 collaborative chambers seats under one billing workspace',
                'specific_notes' => 'Up to 300 official document & judgment downloads',
                'badge' => 'Most Popular',
                'button_text' => 'Subscribe Now',
                'is_active' => true,
                'is_button_disabled' => false,
                'is_popular' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'type' => 'Law Firm Enterprise',
                'target_role' => 'lawyer',
                'currency' => 'GHS',
                'price' => 450.00,
                'duration' => 365,
                'duration_text' => 'per year',
                'no_downloads' => 20000,
                'max_users' => 10,
                'highlight_text' => 'Unlimited document downloads',
                'features' => json_encode([
                    '10 chambers seats with centralized team management',
                    'Unlimited official PDF downloads across all statutes & cases',
                    'Complete historical & 4th Republic legal archive',
                    'Curated Legal PDF Library, Split-View & Audio Reader',
                    'Dedicated firm support & priority onboarding',
                ]),
                'general_notes' => '10 chambers seats with centralized team management',
                'specific_notes' => 'Unlimited official PDF downloads across all statutes & cases',
                'badge' => 'Full Chambers',
                'button_text' => 'Subscribe Now',
                'is_active' => true,
                'is_button_disabled' => false,
                'is_popular' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('subscriptions')->insert(array_merge($studentPlans, $lawyerPlans));
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Non-destructive rollback to avoid orphaning user subscription references.
    }
}
