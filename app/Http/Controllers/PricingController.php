<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Admin\HomepageSettingController;
use App\RegistrationSetting;
use App\Subscription;

class PricingController extends Controller
{
    /**
     * Display the public role-based pricing page for Students, Researcher, and Lawyer.
     */
    public function index()
    {
        $subscriptions = Subscription::where('is_active', true)
            ->orderBy('price', 'asc')
            ->get();

        if ($subscriptions->isEmpty()) {
            $subscriptions = Subscription::orderBy('price', 'asc')->get();
        }

        $studentRegEnabled = RegistrationSetting::get('student_registration_enabled', '1') === '1';
        $researcherRegEnabled = RegistrationSetting::get('researcher_registration_enabled', '1') === '1';
        $lawyerRegEnabled = RegistrationSetting::get('lawyer_registration_enabled', '1') === '1';

        $heroSlides = HomepageSettingController::getHeroSlides();
        $bannerImg = !empty($heroSlides[0]['image'])
            ? asset($heroSlides[0]['image'])
            : asset('images/hero/hero-library.jpg');

        $generalPlans = $subscriptions->whereNull('target_role')->values();
        if ($generalPlans->isEmpty()) {
            $generalPlans = $subscriptions->values();
        }

        $roleDefinitions = [
            [
                'key' => Subscription::ROLE_STUDENT,
                'title' => 'Students',
                'singular' => 'Student',
                'subtitle' => 'For LLB & law school students',
                'pill' => 'Academic',
                'icon' => 'fa-solid fa-graduation-cap',
                'accent' => 'student',
                'reg_enabled' => $studentRegEnabled,
                'default_fallback_index' => 0,
                'role_perks' => [
                    'LLB & Ghana School of Law Ready',
                    'Case Citations & Personal Notes',
                ],
            ],
            [
                'key' => Subscription::ROLE_RESEARCHER,
                'title' => 'Researcher',
                'singular' => 'Researcher',
                'subtitle' => 'For legal scholars & policy analysts',
                'pill' => 'Research',
                'icon' => 'fa-solid fa-microscope',
                'accent' => 'researcher',
                'reg_enabled' => $researcherRegEnabled,
                'default_fallback_index' => 1,
                'role_perks' => [
                    'Pre-1992 & Consolidated Archives',
                    'PDF Library & Research Exports',
                ],
            ],
            [
                'key' => Subscription::ROLE_LAWYER,
                'title' => 'Lawyer',
                'singular' => 'Lawyer',
                'subtitle' => 'For practicing counsel & chambers',
                'pill' => 'Practitioner',
                'icon' => 'fa-solid fa-gavel',
                'accent' => 'lawyer',
                'reg_enabled' => $lawyerRegEnabled,
                'default_fallback_index' => 2,
                'role_perks' => [
                    'Full Supreme & High Court Judgments',
                    'Multi-Seat Chambers Collaboration',
                ],
            ],
        ];

        $roleCards = [];
        foreach ($roleDefinitions as $def) {
            $assigned = $subscriptions->where('target_role', $def['key'])->values();

            if ($assigned->isNotEmpty()) {
                $plans = $assigned;
                $isRoleSpecific = true;
                $popularPlan = $assigned->firstWhere('is_popular', true);
                $defaultPlanId = $popularPlan ? $popularPlan->id : $assigned->first()->id;
            } else {
                $plans = $generalPlans;
                $isRoleSpecific = false;
                if ($generalPlans->isNotEmpty()) {
                    $idx = min($def['default_fallback_index'], max(0, $generalPlans->count() - 1));
                    $defaultPlanId = $generalPlans->get($idx)->id;
                } else {
                    $defaultPlanId = null;
                }
            }

            $roleCards[] = array_merge($def, [
                'plans' => $plans,
                'is_role_specific' => $isRoleSpecific,
                'default_plan_id' => $defaultPlanId,
            ]);
        }

        return view('pricing', compact('roleCards', 'bannerImg', 'subscriptions'));
    }
}
