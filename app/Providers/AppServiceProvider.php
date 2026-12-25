<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        if (env('APP_ENV') === 'production') {
            URL::forceScheme('https');
        }

        // Dynamically bind active Flutterwave payment gateway keys to configuration
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('payment_settings')) {
                $pubKey = \App\PaymentSetting::getPublicKey();
                if (!empty($pubKey)) {
                    config(['services.flutterwave.public_key' => $pubKey]);
                }
                $secKey = \App\PaymentSetting::getSecretKey();
                if (!empty($secKey)) {
                    config(['services.flutterwave.secret_key' => $secKey]);
                }
                $encKey = \App\PaymentSetting::getEncryptionKey();
                if (!empty($encKey)) {
                    config(['services.flutterwave.encryption_key' => $encKey]);
                }
            }
        } catch (\Exception $e) {}

        // Share active navigation menus and sidebar ads globally with all views
        view()->composer('*', function ($view) {
            try {
                $menus = \App\NavigationMenu::whereNull('parent_id')
                    ->where('is_active', true)
                    ->with(['children' => function ($query) {
                        $query->where('is_active', true)->orderBy('order')
                            ->with(['children' => function ($q) {
                                $q->where('is_active', true)->orderBy('order');
                            }]);
                    }])
                    ->orderBy('order')
                    ->get();
                $view->with('headerMenus', $menus);
            } catch (\Exception $e) {
                $view->with('headerMenus', collect());
            }

            try {
                $ads = \App\SidebarAd::get()->keyBy('slot_name');
                $view->with('sidebarAds', $ads);
            } catch (\Exception $e) {
                $view->with('sidebarAds', collect());
            }

            try {
                $activeApprovedAds = \App\AdCampaign::active()->latest('approved_at')->get();
                $adDisplaySeconds = \App\AdSetting::getDisplaySeconds();
                $adDurationPackages = \App\AdDuration::active()->ordered()->get();
                $view->with('activeApprovedAds', $activeApprovedAds);
                $view->with('adDisplaySeconds', $adDisplaySeconds);
                $view->with('adDurationPackages', $adDurationPackages);
            } catch (\Exception $e) {
                $view->with('activeApprovedAds', collect());
                $view->with('adDisplaySeconds', 8);
                $view->with('adDurationPackages', collect());
            }
        });

        // Automatically refresh search suggestions & sitemap caches whenever documents are created, updated, or deleted
        $documentModels = [
            \App\Post1992Act::class,
            \App\Pre1992LegislationAct::class,
            \App\GhanaAct::class,
            \App\GhanaArticle::class,
            \App\ConstitutionalAct::class,
            \App\ExecutiveAct::class,
            \App\RegulationTitle::class,
            \App\AmendedTitle::class,
            \App\AmendRegulationAct::class,
            \App\GhAmendedAct::class,
            \App\GhLawJudgment::class,
            \App\ForeignLawJudgment::class,
            \App\AllConstitution::class,
            \App\BlogPost::class,
            \App\NewsContent::class,
        ];

        foreach ($documentModels as $modelClass) {
            try {
                if (class_exists($modelClass)) {
                    $modelClass::saved(function () {
                        \App\Services\SearchSuggestionService::clearCache();
                        \App\Services\SitemapService::clearCache();
                    });
                    $modelClass::deleted(function () {
                        \App\Services\SearchSuggestionService::clearCache();
                        \App\Services\SitemapService::clearCache();
                    });
                }
            } catch (\Exception $e) {}
        }
    }
}
