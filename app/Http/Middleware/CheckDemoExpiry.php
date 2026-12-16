<?php

namespace App\Http\Middleware;

use App\Services\DemoLifecycleService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckDemoExpiry
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $user = Auth::user();
            $status = DemoLifecycleService::evaluateUser($user->getEffectivePlanOwner());
            view()->share('demoLifecycleStatus', $status);
        }

        return $next($request);
    }
}
