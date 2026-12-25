<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        \App\User::ensureAdminRbacColumns();

        if (Auth::check() && Auth::user()->isAdmin()) {
            $user = Auth::user();

            // Block suspended or blocked accounts immediately
            if ($user->isSuspendedOrBlocked()) {
                $statusLabel = $user->isBlocked() ? 'blocked' : 'suspended';
                $reason = $user->status_reason ? ' Reason: ' . $user->status_reason : '';
                $message = "Your administrator account has been {$statusLabel}.{$reason} Contact " . \App\User::SUPER_ADMIN_EMAIL . '.';

                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json(['message' => $message], 403);
                }

                return redirect()->route('admin.login')->withErrors(['email' => $message]);
            }

            // Bypass 2FA during automated testing, when 2FA is disabled, or leave-impersonation flows
            if (app()->environment('testing') || !\App\AdminTwoFactorCode::isEnabled() || session('admin_2fa_verified', false) || session('impersonating_admin_id')) {
                if ($denied = $this->enforceRoutePermissions($request, $user)) {
                    return $denied;
                }
                return $next($request);
            }

            // If 2FA is already pending, redirect to verification screen
            if (session('admin_2fa_pending')) {
                return redirect()->route('admin.login.2fa');
            }

            // Generate and send 2FA OTP for the authenticated admin
            $twoFactor = \App\AdminTwoFactorCode::generateForUser($user, $request);

            session([
                'admin_2fa_pending' => [
                    'user_id'  => $user->id,
                    'remember' => true,
                    'sent_at'  => now()->timestamp,
                ],
                'admin_2fa_dev_code' => app()->environment('local') ? $twoFactor->code : null,
            ]);

            try {
                \Illuminate\Support\Facades\Mail::send('emails.admin_2fa_code', [
                    'user'      => $user,
                    'code'      => $twoFactor->code,
                    'ipAddress' => $request->ip(),
                ], function ($message) use ($user, $twoFactor) {
                    $message->to($user->email)
                            ->subject('Legals Forum Admin Verification Code: ' . $twoFactor->code);
                });
            } catch (\Exception $e) {
                logger()->error('Failed to send admin 2FA email: ' . $e->getMessage());
            }

            return redirect()->route('admin.login.2fa')
                ->with('info', 'Two-Factor Authentication is required to access the Administration Portal.');
        }

        abort(403, 'Unauthorized access.');
    }

    protected function enforceRoutePermissions(Request $request, \App\User $user): ?Response
    {
        if ($user->isSuperAdmin()) {
            return null;
        }

        if ($request->is('admin/admins*')) {
            return $this->denyAccess($request, $user, 'Only the Main Super Admin can manage administrator accounts and privileges.');
        }

        if ($request->is('admin/adwoa-settings*')) {
            return $this->denyAccess($request, $user, 'Only the Main Super Admin can manage Adwoa Chatbot settings.');
        }

        if ($request->is('admin/footer-contact*')) {
            return $this->denyAccess($request, $user, 'Only the Main Super Admin can manage Footer Contact settings.');
        }

        if ($request->is('admin/tawk-visits*')) {
            return $this->denyAccess($request, $user, 'Only the Main Super Admin can manage Tawk.to weekly visit reports.');
        }

        if ($request->is('admin/homepage-events*')) {
            return $this->denyAccess($request, $user, 'Only the Main Super Admin can manage Homepage Events.');
        }

        if ($request->is('admin/seo-settings*')) {
            return $this->denyAccess($request, $user, 'Only the Main Super Admin can manage SEO & Growth settings.');
        }

        $required = $this->resolveRequiredPermission($request);
        if ($required !== null && !$user->hasAdminPermission($required)) {
            $label = \App\User::ADMIN_PRIVILEGES[$required]['label'] ?? $required;
            return $this->denyAccess($request, $user, "Access Denied: You do not have permission for {$label}.");
        }

        return null;
    }

    protected function denyAccess(Request $request, \App\User $user, string $message): Response
    {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['message' => $message], 403);
        }

        $targetRoute = $user->getFirstPermittedAdminRoute();
        if ($request->routeIs($targetRoute)) {
            abort(403, $message);
        }

        return redirect()->route($targetRoute)->with('error', $message);
    }

    protected function resolveRequiredPermission(Request $request): ?string
    {
        if ($request->is('admin/profile/two-factor*')) {
            return 'system_security';
        }
        if ($request->is('admin/profile*')) {
            return null;
        }
        if ($request->is('admin/users*')) {
            return 'users';
        }
        if ($request->is('admin/guest-clicks*')) {
            return 'guest_monitor';
        }
        if ($request->is('admin/bulk-emails*')) {
            return 'bulk_emails';
        }
        if ($request->is('admin/sent-emails*')) {
            return 'sent_emails';
        }
        if ($request->is('admin/notifications*') || $request->is('admin/complaints*')) {
            return 'notifications';
        }
        if ($request->is('admin/news*') || $request->is('admin/blog*')) {
            return 'news_blog';
        }
        if (
            $request->is('admin/laws*')
            || $request->is('admin/constitutions*')
            || $request->is('admin/case-laws*')
            || $request->is('admin/library*')
            || $request->is('admin/legal-categories*')
        ) {
            return 'legal_content';
        }
        if (
            $request->is('admin/homepage-settings*')
            || $request->is('admin/homepage-custom-slides*')
            || $request->is('admin/navigation-menus*')
            || $request->is('admin/additional-menus*')
            || $request->is('admin/job-category-cards*')
            || $request->is('admin/researcher-types*')
            || $request->is('admin/onboarding-tour*')
            || $request->is('admin/platform-updates*')
        ) {
            return 'site_appearance';
        }
        if ($request->is('admin/sidebar-ads*') || $request->is('admin/ads*')) {
            return 'ads';
        }
        if (
            $request->is('admin/demo-settings*')
            || $request->is('admin/registration-settings*')
            || $request->is('admin/reading-limits*')
            || $request->is('admin/subscriptions*')
            || $request->is('admin/payment-settings*')
        ) {
            return 'subscriptions_payments';
        }
        if ($request->is('admin/maintenance-settings*')) {
            return 'system_security';
        }
        if ($request->is('admin') || $request->is('admin/system-mode*')) {
            return 'dashboard';
        }

        return null;
    }
}
