<?php

namespace App\Services;

use App\DemoSetting;
use App\User;
use App\UserNotification;
use Illuminate\Support\Facades\Mail;

class DemoLifecycleService
{
    /**
     * Evaluate a user's Demo / Extension lifecycle state, trigger due notifications/emails,
     * and transition between Demo -> Extension -> Expired (non-suspended, Premium next option).
     */
    public static function evaluateUser(User $user): array
    {
        User::ensureDemoOverrideColumns();

        if ($user->isAdmin() || $user->hasActiveSubscription() || (!$user->demo_started_at && !$user->demo_custom_end_at)) {
            return [
                'phase' => 'none',
                'days_left' => 0,
                'end_date' => null,
                'extension_days' => 0,
            ];
        }

        $demoDays = max(1, (int) DemoSetting::get('demo_duration_days', 60));
        $extensionDays = max(1, (int) DemoSetting::get('demo_extension_days', 15));

        if ($user->demo_custom_end_at) {
            $demoDays = max(1, (int) ($user->demo_custom_total_days ?: $demoDays));
            $extensionDays = 0;
            $demoEnd = $user->demo_custom_end_at->copy();
            $extensionEnd = $demoEnd->copy();
        } else {
            $demoEnd = $user->demo_started_at->copy()->addDays($demoDays);
            $extensionEnd = $user->demo_started_at->copy()->addDays($demoDays + $extensionDays);
        }
        $now = now();

        // Case A: Main Demo Duration still active
        if ($now->lt($demoEnd)) {
            if (!$user->is_demo_mode) {
                $user->is_demo_mode = true;
                $user->save();
            }

            $daysLeft = max(1, (int) ceil($now->diffInSeconds($demoEnd, false) / 86400));

            if ($daysLeft <= 5) {
                if (!$user->demo_expiry_notified_at) {
                    $dayWord = $daysLeft === 1 ? 'Day' : 'Days';
                    $title = "Demo Plan Expiring in {$daysLeft} {$dayWord}";
                    $msg = "Your {$demoDays}-day Demo Duration ends on {$demoEnd->format('M d, Y')}. A {$extensionDays}-day Extension Duration will begin automatically once it expires, or you can subscribe to the Premium Plan anytime.";

                    self::recordAndEmail(
                        $user,
                        'demo_expiring_soon',
                        'Demo Expiring',
                        $title,
                        $msg,
                        '/subscription?plan=premium',
                        'View Premium Plan',
                        'Your Legals Forum Demo Plan Expires Soon',
                        '#0f766e'
                    );

                    $user->demo_expiry_notified_at = $now;
                    $user->save();
                }

                return [
                    'phase' => 'demo_expiring_soon',
                    'days_left' => $daysLeft,
                    'end_date' => $demoEnd,
                    'extension_days' => $extensionDays,
                ];
            }

            return [
                'phase' => 'demo_active',
                'days_left' => $daysLeft,
                'end_date' => $demoEnd,
                'extension_days' => $extensionDays,
            ];
        }

        // Case B: Main Demo expired; Extension Duration now active
        if ($now->lt($extensionEnd)) {
            $dirty = false;
            if (!$user->demo_extended) {
                $user->demo_extended = true;
                $dirty = true;
            }
            if (!$user->is_demo_mode) {
                $user->is_demo_mode = true;
                $dirty = true;
            }
            if ($dirty) {
                $user->save();
            }

            if (!$user->demo_extension_started_notified_at) {
                $title = "{$extensionDays}-Day Extension Duration Activated";
                $msg = "Your initial Demo Duration has ended, so your {$extensionDays}-day Extension Duration is now active until {$extensionEnd->format('M d, Y')}. Subscribe to the Premium Plan to keep uninterrupted access and team collaboration afterwards.";

                self::recordAndEmail(
                    $user,
                    'demo_extension_started',
                    'Extension Active',
                    $title,
                    $msg,
                    '/subscription?plan=premium',
                    'Explore Premium Plan',
                    "Your {$extensionDays}-Day Demo Extension Has Started",
                    '#2563eb'
                );

                $user->demo_extension_started_notified_at = $now;
                $user->save();
            }

            $extDaysLeft = max(1, (int) ceil($now->diffInSeconds($extensionEnd, false) / 86400));

            if ($extDaysLeft <= 3) {
                if (!$user->demo_extension_notified_at) {
                    $dayWord = $extDaysLeft === 1 ? 'Day' : 'Days';
                    $title = "Extension Expires in {$extDaysLeft} {$dayWord}";
                    $msg = "Your Demo Extension Duration ends on {$extensionEnd->format('M d, Y')}. Your account will remain active (never suspended), and your next step will be to subscribe to the Premium Plan for full access & collaboration.";

                    self::recordAndEmail(
                        $user,
                        'demo_extension_expiring_soon',
                        'Extension Expiring',
                        $title,
                        $msg,
                        '/subscription?plan=premium',
                        'Subscribe to Premium',
                        'Action Required: Demo Extension Expires in ' . $extDaysLeft . ' ' . $dayWord,
                        '#d97706'
                    );

                    $user->demo_extension_notified_at = $now;
                    $user->save();
                }

                return [
                    'phase' => 'extension_expiring_soon',
                    'days_left' => $extDaysLeft,
                    'end_date' => $extensionEnd,
                    'extension_days' => $extensionDays,
                ];
            }

            return [
                'phase' => 'extension_active',
                'days_left' => $extDaysLeft,
                'end_date' => $extensionEnd,
                'extension_days' => $extensionDays,
            ];
        }

        // Case C: Extension Duration expired — NEVER suspend account; prompt Premium Plan subscription
        $dirty = false;
        if ($user->is_demo_mode) {
            $user->is_demo_mode = false;
            $dirty = true;
        }
        if (!$user->demo_extended) {
            $user->demo_extended = true;
            $dirty = true;
        }
        if (!$user->demo_used) {
            $user->demo_used = true;
            $dirty = true;
        }
        if ($dirty) {
            $user->save();
        }

        if (!$user->demo_final_expired_notified_at) {
            $title = 'Extension Ended — Subscribe to Premium Plan';
            $msg = 'Your demo extension duration has ended. Your account has NOT been suspended — to continue full research access and team collaboration, subscribe to the Premium Plan.';

            self::recordAndEmail(
                $user,
                'demo_expired_subscribe_premium',
                'Premium Upgrade',
                $title,
                $msg,
                '/subscription?plan=premium',
                'Subscribe to Premium Plan',
                'Demo Extension Ended — Subscribe to Premium Plan',
                '#7c3aed'
            );

            $user->demo_final_expired_notified_at = $now;
            $user->save();
        }

        return [
            'phase' => 'extension_expired',
            'days_left' => 0,
            'end_date' => $extensionEnd,
            'extension_days' => $extensionDays,
        ];
    }

    /**
     * Create an in-app UserNotification and dispatch an HTML email alert.
     */
    protected static function recordAndEmail(
        User $user,
        string $type,
        string $badgeText,
        string $title,
        string $message,
        string $actionUrl,
        string $actionLabel,
        string $emailSubject,
        string $accentHex
    ): void {
        UserNotification::create([
            'user_id' => $user->id,
            'type' => $type,
            'badge_text' => $badgeText,
            'title' => $title,
            'message' => $message,
            'action_url' => $actionUrl,
            'action_label' => $actionLabel,
        ]);

        if (empty($user->email)) {
            return;
        }

        $fullName = trim($user->name . ' ' . $user->lname) ?: 'Researcher';
        $ctaUrl = url($actionUrl);

        $html = '
        <!DOCTYPE html>
        <html>
        <head><meta charset="utf-8"></head>
        <body style="font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, sans-serif; background-color: #f1f5f9; color: #0f172a; padding: 30px 15px; margin: 0;">
            <div style="max-width: 580px; margin: 0 auto; background: #ffffff; border: 1px solid #e2e8f0; border-top: 4px solid ' . e($accentHex) . '; border-radius: 16px; overflow: hidden; box-shadow: 0 12px 32px rgba(15, 23, 42, 0.08);">
                <div style="background: #161925; padding: 24px 28px; color: #ffffff;">
                    <div style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: #34d399; margin-bottom: 6px;">' . e($badgeText) . '</div>
                    <h1 style="margin: 0; font-size: 20px; font-weight: 800; color: #ffffff;">' . e($title) . '</h1>
                </div>
                <div style="padding: 28px;">
                    <p style="font-size: 15px; color: #334155; margin-top: 0;">Hello <strong>' . e($fullName) . '</strong>,</p>
                    <p style="font-size: 14.5px; line-height: 1.65; color: #475569;">' . e($message) . '</p>
                    <div style="margin: 26px 0 8px; text-align: center;">
                        <a href="' . e($ctaUrl) . '" style="display: inline-block; background: ' . e($accentHex) . '; color: #ffffff; padding: 13px 28px; border-radius: 10px; font-size: 14.5px; font-weight: 700; text-decoration: none;">
                            ' . e($actionLabel) . ' &rarr;
                        </a>
                    </div>
                </div>
                <div style="background: #f8fafc; padding: 14px 28px; border-top: 1px solid #e2e8f0; font-size: 12px; color: #64748b; text-align: center;">
                    Legals Forum &bull; Legal Intelligence &amp; Research Collaboration
                </div>
            </div>
        </body>
        </html>';

        try {
            Mail::html($html, function ($mail) use ($user, $emailSubject) {
                $mail->to($user->email)->subject($emailSubject);
            });
        } catch (\Throwable $e) {
            \Log::warning("Could not send demo lifecycle alert email ({$type}) to {$user->email}: " . $e->getMessage());
        }
    }
}
