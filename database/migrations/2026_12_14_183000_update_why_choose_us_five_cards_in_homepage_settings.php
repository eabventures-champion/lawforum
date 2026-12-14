<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UpdateWhyChooseUsFiveCardsInHomepageSettings extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $now = now();

        $settings = [
            [
                'key' => 'slide_1_f1_title',
                'value' => 'Precise Search',
                'label' => 'Feature 1 Title',
                'type' => 'text',
            ],
            [
                'key' => 'slide_1_f1_desc',
                'value' => 'Find exactly what you need, fast. Advanced search filters and keyword matching help you locate the exact statute, case citation, court, or constitutional provision — not just related results. Perfect for exams, briefs, theses, and opinions.',
                'label' => 'Feature 1 Description',
                'type' => 'textarea',
            ],
            [
                'key' => 'slide_1_f2_title',
                'value' => 'Library',
                'label' => 'Feature 2 Title',
                'type' => 'text',
            ],
            [
                'key' => 'slide_1_f2_desc',
                'value' => 'Your entire legal library in one place. Access 10K+ Laws & Acts, 5K+ Case Laws, the Constitution, Constitutional Instruments, New Laws, Existing Laws, and the Legal Blog. Download, bookmark, and organize your research effortlessly from any device.',
                'label' => 'Feature 2 Description',
                'type' => 'textarea',
            ],
            [
                'key' => 'slide_1_f3_title',
                'value' => 'Collaboration',
                'label' => 'Feature 3 Title',
                'type' => 'text',
            ],
            [
                'key' => 'slide_1_f3_desc',
                'value' => 'Never research alone. Join Chatrooms and discussion groups for students, lawyers, and researchers to ask questions, debate cases, share insights, and get peer feedback. Read and publish case analyses and commentary on the Legal Blog and build your reputation in Ghana’s legal community.',
                'label' => 'Feature 3 Description',
                'type' => 'textarea',
            ],
            [
                'key' => 'slide_1_f4_title',
                'value' => 'Support',
                'label' => 'Feature 4 Title',
                'type' => 'text',
            ],
            [
                'key' => 'slide_1_f4_desc',
                'value' => 'Always on, always current. Cloud-based platform available 24/7 from any device — in the library, in chambers, in court, or at home. Updated daily so you never cite an outdated law, with support when you need it.',
                'label' => 'Feature 4 Description',
                'type' => 'textarea',
            ],
            [
                'key' => 'slide_1_f5_title',
                'value' => 'Comprehensive',
                'label' => 'Feature 5 Title',
                'type' => 'text',
            ],
            [
                'key' => 'slide_1_f5_desc',
                'value' => 'One of the largest collections of Ghanaian legislation — from pre-independence ordinances to the latest Acts of Parliament, plus Supreme Court, High Court, and Court of Appeal rulings, and the Ghana & Global Legal Index. Depth, breadth, and accuracy in one place.',
                'label' => 'Feature 5 Description',
                'type' => 'textarea',
            ],
        ];

        foreach ($settings as $item) {
            DB::table('homepage_settings')->updateOrInsert(
                ['key' => $item['key']],
                [
                    'value' => $item['value'],
                    'label' => $item['label'],
                    'type' => $item['type'],
                    'group' => 'slide_1',
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('homepage_settings')
            ->whereIn('key', [
                'slide_1_f4_title',
                'slide_1_f4_desc',
                'slide_1_f5_title',
                'slide_1_f5_desc',
            ])
            ->delete();

        $now = now();
        $original = [
            'slide_1_f1_title' => 'Precise Search',
            'slide_1_f1_desc' => 'Find exactly what you need with our advanced search filters and keyword matching system.',
            'slide_1_f2_title' => 'Comprehensive Database',
            'slide_1_f2_desc' => 'Access one of the largest collections of Ghanaian legislation, from pre-independence ordinances to the latest Acts of Parliament.',
            'slide_1_f3_title' => 'Instant Access',
            'slide_1_f3_desc' => 'Cloud-based platform available 24/7 from any device. Download, bookmark, and organize your research effortlessly.',
        ];

        foreach ($original as $key => $value) {
            DB::table('homepage_settings')
                ->where('key', $key)
                ->update(['value' => $value, 'updated_at' => $now]);
        }
    }
}
