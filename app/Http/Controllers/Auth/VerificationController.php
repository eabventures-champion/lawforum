<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\UserSignupNotifier;
use App\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\VerifiesEmails;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerificationController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Email Verification Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling email verification for any
    | user that recently registered with the application. Emails may also
    | be re-sent if the user didn't receive the original email message.
    |
    */

    use VerifiesEmails;

    /**
     * Where to redirect users after verification.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth')->except('verify');
        $this->middleware('signed')->only('verify');
        $this->middleware('throttle:6,1')->only('verify', 'resend');
    }

    /**
     * Mark the user's email address as verified from the signed link.
     *
     * Works whether or not the user currently has an active session:
     * - If logged in as the verified account, goes straight to the dashboard.
     * - Otherwise pre-fills the verified email on /login so only the password is required.
     */
    public function verify(Request $request)
    {
        $user = User::findOrFail($request->route('id'));

        if (!hash_equals((string) $request->route('hash'), sha1($user->getEmailForVerification()))) {
            throw new AuthorizationException;
        }

        $wasAlreadyVerified = $user->hasVerifiedEmail();
        if (!$wasAlreadyVerified) {
            $user->markEmailAsVerified();
            $user->migrateFromDataToAllUsers($user->email_verified_at ? \Carbon\Carbon::parse($user->email_verified_at) : \Carbon\Carbon::now());
            event(new Verified($user));
            app(UserSignupNotifier::class)->handleVerifiedSignup($user);
        } elseif (!$user->in_all_users && !$user->isAdmin()) {
            $user->migrateFromDataToAllUsers($user->email_verified_at ? \Carbon\Carbon::parse($user->email_verified_at) : \Carbon\Carbon::now());
        }

        $request->session()->forget('url.intended');

        if (Auth::check() && (string) Auth::id() === (string) $user->getKey()) {
            return redirect($this->redirectPath())->with(
                'success',
                $wasAlreadyVerified
                    ? 'Your email address is already verified.'
                    : 'Your email address has been verified! Welcome to your dashboard.'
            );
        }

        if (Auth::check()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return redirect()
            ->route('login', ['email' => $user->email, 'verified' => 1])
            ->with('verified_email', $user->email)
            ->with(
                'status',
                $wasAlreadyVerified
                    ? 'Your email address is already verified. Enter your password to sign in to your dashboard.'
                    : 'Your email address has been verified! Enter your password below to sign in to your dashboard.'
            );
    }
}
