<?php

namespace App\Services;

use App\AdminNotification;
use App\User;
use Illuminate\Support\Facades\Mail;

class UserSignupNotifier
{
    /**
     * Dispatch admin notification record, admin alert email, and user welcome email
     * after a newly registered user's email has been verified.
     */
    public function handleVerifiedSignup(User $user): void
    {
        $fullName = trim(($user->name ?? '') . ' ' . ($user->lname ?? '')) ?: $user->email;

        try {
            AdminNotification::create([
                'type' => 'signup',
                'data' => [
                    'user_id' => $user->id,
                    'name' => $fullName,
                    'email' => $user->email,
                    'country' => $user->country,
                    'verified' => true,
                ],
            ]);
        } catch (\Throwable $e) {
            logger()->error('Failed to create AdminNotification for verified signup: ' . $e->getMessage(), [
                'user_id' => $user->id ?? null,
            ]);
        }

        $this->notifyAdminsOfNewSignup($user, $fullName);
        $this->sendWelcomeEmailToUser($user, $fullName);
    }

    protected function notifyAdminsOfNewSignup(User $user, string $fullName): void
    {
        try {
            $adminEmails = User::getAdminEmails();

            if (empty($adminEmails)) {
                logger()->warning('No admin email address configured for new signup notification.', [
                    'user_id' => $user->id ?? null,
                ]);
                return;
            }

            $subject = 'New User Signup: ' . $fullName . ' — ' . config('app.name', 'Legals Forum');

            Mail::send('emails.admin_new_signup', [
                'user' => $user,
                'fullName' => $fullName,
                'notificationsUrl' => url('/admin/notifications'),
                'usersUrl' => url('/admin/users'),
            ], function ($message) use ($adminEmails, $subject) {
                $message->to($adminEmails)
                    ->subject($subject);
            });
        } catch (\Throwable $e) {
            logger()->error('Failed to send admin new signup email: ' . $e->getMessage(), [
                'user_id' => $user->id ?? null,
            ]);
        }
    }

    protected function sendWelcomeEmailToUser(User $user, string $fullName): void
    {
        try {
            if (empty($user->email) || !filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
                return;
            }

            $firstName = trim((string) ($user->name ?? '')) ?: 'there';
            $subject = 'Welcome to ' . config('app.name', 'Legals Forum') . ' — Start Your Legal Research';

            Mail::send('emails.user_welcome', [
                'user' => $user,
                'firstName' => $firstName,
                'fullName' => $fullName,
                'homeUrl' => url('/'),
                'dashboardUrl' => url('/home'),
                'constitutionUrl' => url('/constitution/Republic/Ghana/1'),
                'newLawsUrl' => url('/new-laws'),
                'caseLawsUrl' => url('/judgement/Ghana'),
            ], function ($message) use ($user, $subject) {
                $message->to($user->email)
                    ->subject($subject);
            });
        } catch (\Throwable $e) {
            logger()->error('Failed to send welcome email to new user: ' . $e->getMessage(), [
                'user_id' => $user->id ?? null,
            ]);
        }
    }
}
