<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * This namespace is applied to your controller routes.
     *
     * In addition, it is set as the URL generator's root namespace.
     *
     * @var string
     */
    protected $namespace = 'App\Http\Controllers';

    /**
     * Define your route model bindings, pattern filters, etc.
     *
     * @return void
     */
    public function boot()
    {
        $this->configureRateLimiting();

        parent::boot();
    }

    /**
     * Configure the rate limiters for the application.
     *
     * @return void
     */
    protected function configureRateLimiting()
    {
        RateLimiter::for('register', function (Request $request) {
            $ip = (string) $request->ip();
            $email = strtolower(trim((string) $request->input('email', '')));

            $limits = [
                Limit::perMinute(5)->by('reg-ip-min:' . $ip),
                Limit::perHour(15)->by('reg-ip-hr:' . $ip),
            ];

            if ($email !== '') {
                $limits[] = Limit::perHour(5)->by('reg-email-hr:' . sha1($email));
            }

            return $limits;
        });

        RateLimiter::for('check-duplicate', function (Request $request) {
            return Limit::perMinute(20)->by('check-dup:' . $request->ip());
        });

        RateLimiter::for('adwoa-chat', function (Request $request) {
            return Limit::perMinute(20)->by(optional($request->user())->id ?: 'adwoa-ip:' . $request->ip());
        });

        RateLimiter::for('adwoa-events', function (Request $request) {
            return Limit::perMinute(60)->by(optional($request->user())->id ?: 'adwoa-evt:' . $request->ip());
        });
    }

    /**
     * Define the routes for the application.
     *
     * @return void
     */
    public function map()
    {
        $this->mapApiRoutes();

        $this->mapWebRoutes();

        //
    }

    /**
     * Define the "web" routes for the application.
     *
     * These routes all receive session state, CSRF protection, etc.
     *
     * @return void
     */
    protected function mapWebRoutes()
    {
        Route::middleware('web')
             ->namespace($this->namespace)
             ->group(base_path('routes/web.php'));
    }

    /**
     * Define the "api" routes for the application.
     *
     * These routes are typically stateless.
     *
     * @return void
     */
    protected function mapApiRoutes()
    {
        Route::prefix('api')
             ->middleware('api')
             ->namespace($this->namespace)
             ->group(base_path('routes/api.php'));
    }
}
