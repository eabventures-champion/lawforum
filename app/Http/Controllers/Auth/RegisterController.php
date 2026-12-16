<?php

namespace App\Http\Controllers\Auth;

use App\User;
use App\ResearcherType;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Auth\RegistersUsers;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Show the registration form.
     *
     * @return \Illuminate\View\View
     */
    public function showRegistrationForm(\Illuminate\Http\Request $request)
    {
        $role = $request->query('role', '');
        $pendingInviteToken = session('pending_team_invite_token');

        // For team invitations, resolve the inviting team owner's role (defaults to researcher)
        if ($pendingInviteToken && empty($role)) {
            $pendingInvite = \App\SubscriptionTeamMember::with('owner')
                ->where('invite_token', $pendingInviteToken)
                ->where('status', 'pending')
                ->first();
            $inviteOwnerRole = ($pendingInvite && $pendingInvite->owner && !empty($pendingInvite->owner->user_type))
                ? strtolower($pendingInvite->owner->user_type)
                : 'researcher';
            $role = $inviteOwnerRole;
        }

        // In Researcher Event Mode, lock registration exclusively to researcher
        if (function_exists('is_researcher_event_mode') && is_researcher_event_mode()) {
            $role = 'researcher';
        }

        // Block registration if the role is disabled via admin settings (team invites always proceed)
        $roleSettingMap = [
            'student' => 'student_registration_enabled',
            'lawyer' => 'lawyer_registration_enabled',
            'researcher' => 'researcher_registration_enabled',
        ];

        if (!$pendingInviteToken && isset($roleSettingMap[$role])) {
            $enabled = \App\RegistrationSetting::get($roleSettingMap[$role], '1');
            if ($enabled !== '1') {
                return redirect()->route('get-started')
                    ->with('error', ucfirst($role) . ' registration is not currently available. Please check back later.');
            }
        }

        $researcherTypes = ResearcherType::active()->get();
        return view('auth.register', compact('role', 'researcherTypes'));
    }

    /**
     * Normalize a phone number using the selected country's calling code.
     */
    protected function normalizePhone(?string $phone, ?string $country = null): string
    {
        $clean = preg_replace('/[^\d+]/', '', trim((string) $phone));
        if ($clean === '') {
            return '';
        }

        if ($country === 'Ghana') {
            $digits = preg_replace('/\D/', '', $clean);
            if (preg_match('/^2330(\d{9})$/', $digits, $m)) {
                return '+233' . $m[1];
            }
            if (preg_match('/^233(\d{9})$/', $digits, $m)) {
                return '+233' . $m[1];
            }
            if (preg_match('/^0(\d{9})$/', $digits, $m)) {
                return '+233' . $m[1];
            }
            if (preg_match('/^(\d{9})$/', $digits, $m)) {
                return '+233' . $m[1];
            }
            return (strpos($clean, '+') === 0 ? '+' : '') . $digits;
        }

        if (strpos($clean, '+') === 0) {
            return '+' . preg_replace('/\D/', '', substr($clean, 1));
        }

        return preg_replace('/\D/', '', $clean);
    }

    /**
     * Generate candidate stored formats for duplicate checking (including legacy Ghana 0-prefix).
     *
     * @return array<int, string>
     */
    protected function phoneDuplicateCandidates(string $normalizedPhone, ?string $country = null): array
    {
        if ($normalizedPhone === '') {
            return [];
        }

        $candidates = [$normalizedPhone];
        $withoutPlus = ltrim($normalizedPhone, '+');
        if ($withoutPlus !== '' && $withoutPlus !== $normalizedPhone) {
            $candidates[] = $withoutPlus;
        }

        if ($country === 'Ghana' || strpos($normalizedPhone, '+233') === 0) {
            if (preg_match('/^\+233(\d{9})$/', $normalizedPhone, $m)) {
                $candidates[] = '0' . $m[1];
            }
        }

        return array_values(array_unique(array_filter($candidates)));
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        User::ensureRegistrationLockColumn();

        $country = $data['country'] ?? null;
        $normalizedPhone = $this->normalizePhone($data['phone'] ?? '', $country);
        $data['phone'] = $normalizedPhone;

        $rawEmail = trim((string) ($data['email'] ?? ''));
        $existingByEmail = $rawEmail !== '' ? User::findByNormalizedEmail($rawEmail) : null;
        $reclaimableUser = User::canReclaimForRegistration($existingByEmail) ? $existingByEmail : null;

        $uniqueEmailRule = function ($attribute, $value, $fail) {
            $existing = User::findByNormalizedEmail((string) $value);
            if ($existing && $existing->isRegistrationLocked()) {
                $fail('This email address is already registered.');
            }
        };

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'lname' => ['required', 'string', 'max:255'],
            'country' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', $uniqueEmailRule],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];

        $uniquePhoneRule = function ($attribute, $value, $fail) use ($country, $reclaimableUser) {
            $candidates = $this->phoneDuplicateCandidates((string) $value, $country);
            if (!empty($candidates)) {
                $query = User::whereIn('phone', $candidates);
                if ($reclaimableUser) {
                    $query->where('id', '!=', $reclaimableUser->id);
                }
                if ($query->exists()) {
                    $fail('The phone has already been taken.');
                }
            }
        };

        if ($country === 'Ghana') {
            $rules['phone'] = ['required', 'regex:/^\+233\d{9}$/', $uniquePhoneRule];
        } else {
            $rules['phone'] = ['required', 'regex:/^\+\d{7,15}$/', $uniquePhoneRule];
        }

        $isResearcherEvent = function_exists('is_researcher_event_mode') && is_researcher_event_mode();

        if ($isResearcherEvent) {
            $rules['user_type'] = ['required', 'in:researcher'];
            $rules['researcher_type'] = ['required', 'string', 'max:255'];
            if (isset($data['researcher_type']) && $data['researcher_type'] === 'Other') {
                $rules['researcher_type_other'] = ['required', 'string', 'max:255'];
            }
        } elseif (isset($data['user_type']) && $data['user_type'] === 'researcher') {
            $rules['researcher_type'] = ['required', 'string', 'max:255'];
            if (isset($data['researcher_type']) && $data['researcher_type'] === 'Other') {
                $rules['researcher_type_other'] = ['required', 'string', 'max:255'];
            }
        } elseif (isset($data['user_type']) && $data['user_type'] === 'student') {
            $rules['id_card_no'] = ['required', 'string', 'max:100'];
            $rules['year_of_completion'] = ['required', 'digits:4', 'integer', 'min:1950', 'max:2050'];
            $rules['institution'] = ['required', 'string', 'max:255'];
        }

        $messages = [
            'phone.regex' => 'Please enter a valid phone number for the selected country.',
        ];

        return Validator::make($data, $rules, $messages);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\User
     */
    protected function create(array $data)
    {
        User::ensureRegistrationLockColumn();

        $isResearcherEvent = function_exists('is_researcher_event_mode') && is_researcher_event_mode();
        $userType = $isResearcherEvent ? 'researcher' : ($data['user_type'] ?? null);
        $normalizedPhone = $this->normalizePhone($data['phone'] ?? '', $data['country'] ?? null);
        $cleanEmail = trim((string) ($data['email'] ?? ''));

        $attributes = [
            'name' => $data['name'],
            'lname' => $data['lname'],
            'country' => $data['country'] ?? null,
            'email' => $cleanEmail,
            'phone' => $normalizedPhone,
            'password' => Hash::make($data['password']),
            'user_type' => $userType,
            'researcher_type' => $userType === 'researcher' ? ($data['researcher_type'] ?? null) : null,
            'researcher_type_other' => ($userType === 'researcher' && ($data['researcher_type'] ?? null) === 'Other')
                ? ($data['researcher_type_other'] ?? null)
                : null,
            'id_card_no' => $userType === 'student' ? (isset($data['id_card_no']) ? trim($data['id_card_no']) : null) : null,
            'year_of_completion' => $userType === 'student' ? ($data['year_of_completion'] ?? null) : null,
            'institution' => $userType === 'student' ? (isset($data['institution']) ? trim($data['institution']) : null) : null,
            'registration_locked' => true,
        ];

        $existingUser = User::findByNormalizedEmail($cleanEmail);
        if ($existingUser && User::canReclaimForRegistration($existingUser)) {
            $existingUser->fill($attributes);
            $existingUser->email_verified_at = null;
            $existingUser->remember_token = null;
            $existingUser->reclaimed_at = \Carbon\Carbon::now();
            $existingUser->save();
            $user = $existingUser;
        } else {
            $user = User::create($attributes);
        }

        \App\AdminNotification::create([
            'type' => 'signup',
            'data' => [
                'user_id' => $user->id,
                'name' => $user->name . ' ' . $user->lname,
                'email' => $user->email,
                'country' => $user->country
            ]
        ]);

        $this->notifyAdminsOfNewSignup($user);
        $this->sendWelcomeEmailToUser($user);

        return $user;
    }

    /**
     * Send an email notification to administrator email(s) when a new user signs up.
     *
     * @param  \App\User  $user
     * @return void
     */
    protected function notifyAdminsOfNewSignup(User $user): void
    {
        try {
            $adminEmails = User::getAdminEmails();

            if (empty($adminEmails)) {
                logger()->warning('No admin email address configured for new signup notification.', [
                    'user_id' => $user->id ?? null,
                ]);
                return;
            }

            $fullName = trim(($user->name ?? '') . ' ' . ($user->lname ?? '')) ?: $user->email;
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

    /**
     * Send a welcome email with platform information to the newly registered user.
     *
     * @param  \App\User  $user
     * @return void
     */
    protected function sendWelcomeEmailToUser(User $user): void
    {
        try {
            if (empty($user->email) || !filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
                return;
            }

            $firstName = trim((string) ($user->name ?? '')) ?: 'there';
            $fullName = trim(($user->name ?? '') . ' ' . ($user->lname ?? '')) ?: $user->email;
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

    /**
     * The user has been registered.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $user
     * @return mixed
     */
    protected function registered(\Illuminate\Http\Request $request, $user)
    {
        // Check if there is an active pending team invitation for this user
        $token = session('pending_team_invite_token');
        $invite = null;
        if ($token) {
            $invite = \App\SubscriptionTeamMember::where('invite_token', $token)->where('status', 'pending')->first();
        }
        if (!$invite && $user->email) {
            $invite = \App\SubscriptionTeamMember::where('email', strtolower($user->email))->where('status', 'pending')->first();
        }

        if ($invite) {
            \App\Http\Controllers\TeamController::completeInviteAcceptance($invite, $user);
            session()->forget(['pending_team_invite_token', 'pending_team_invite_email']);

            return redirect('/home')->with('success', 'Congratulations! Your account is ready and you now share full ' . ucfirst($user->user_type ?: 'Researcher') . ' team collaboration access.');
        }

        session()->flash('new_registration', true);
        return redirect()->route('register.choose-plan');
    }

    public function checkDuplicate(\Illuminate\Http\Request $request)
    {
        User::ensureRegistrationLockColumn();

        $email = $request->input('email');
        $phone = $request->input('phone');
        $country = $request->input('country');
        
        $emailExists = false;
        $phoneExists = false;
        $reclaimableUser = null;

        if ($email) {
            $existingByEmail = User::findByNormalizedEmail((string) $email);
            if ($existingByEmail) {
                if ($existingByEmail->isRegistrationLocked()) {
                    $emailExists = true;
                } else {
                    $reclaimableUser = $existingByEmail;
                }
            }
        }

        if ($phone) {
            $normalizedPhone = $this->normalizePhone($phone, $country);
            $candidates = $this->phoneDuplicateCandidates($normalizedPhone, $country);
            if (!empty($candidates)) {
                $phoneQuery = User::whereIn('phone', $candidates);
                if ($reclaimableUser) {
                    $phoneQuery->where('id', '!=', $reclaimableUser->id);
                }
                $phoneExists = $phoneQuery->exists();
            }
        }

        return response()->json([
            'email_taken' => $emailExists,
            'phone_taken' => $phoneExists
        ]);
    }
}
