<?php

namespace App\Http\Controllers\Auth;

use App\User;
use App\ResearcherType;
use App\Http\Controllers\Controller;
use App\Rules\NotBlockedEmailDomain;
use App\Rules\ValidPersonName;
use App\Services\RegistrationGuard;
use App\Services\TurnstileService;
use App\Services\UserSignupNotifier;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Validation\ValidationException;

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
     * Handle a registration request with multi-layer anti-bot protection.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function register(Request $request)
    {
        $guard = app(RegistrationGuard::class);
        $blocked = $guard->validateBotTraps($request);
        if ($blocked !== null) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => $blocked['message'],
                    'errors' => [
                        $blocked['field'] => [$blocked['message']],
                    ],
                ], 422);
            }

            return back()
                ->withErrors([$blocked['field'] => $blocked['message']])
                ->withInput($request->except(['password', 'password_confirmation', 'cf-turnstile-response']));
        }

        $normalizedName = preg_replace('/\s+/u', ' ', trim((string) $request->input('name', '')));
        $normalizedLname = preg_replace('/\s+/u', ' ', trim((string) $request->input('lname', '')));
        $normalizedEmail = strtolower(trim((string) $request->input('email', '')));
        $request->merge([
            'name' => $normalizedName,
            'lname' => $normalizedLname,
            'email' => $normalizedEmail,
        ]);

        $this->validator($request->all())->validate();

        $turnstile = app(TurnstileService::class);
        if ($turnstile->isActive()) {
            $verification = $turnstile->verify(
                $request->input('cf-turnstile-response'),
                $request->ip()
            );

            if (!$verification['success']) {
                throw ValidationException::withMessages([
                    'cf-turnstile-response' => [$verification['error'] ?? 'Please complete the security verification check.'],
                ]);
            }
        }

        event(new Registered($user = $this->create($request->all())));

        $this->guard()->login($user);

        if ($response = $this->registered($request, $user)) {
            return $response;
        }

        return $request->wantsJson()
            ? new JsonResponse([], 201)
            : redirect($this->redirectPath());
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
        User::ensureDirectoryPartitionColumn();
        User::ensureDataMigrationSnapshotColumn();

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

        $emailRule = config('registration_protection.check_email_dns', true) ? 'email:rfc,dns' : 'email:rfc';

        $rules = [
            'name' => ['required', 'string', 'min:2', 'max:50', new ValidPersonName()],
            'lname' => ['required', 'string', 'min:2', 'max:50', new ValidPersonName()],
            'country' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'string', $emailRule, 'max:255', new NotBlockedEmailDomain(), $uniqueEmailRule],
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
        $noUrlRegex = 'not_regex:/(https?:\/\/|www\.|:\/\/)/i';

        if ($isResearcherEvent) {
            $rules['user_type'] = ['required', 'in:researcher'];
            $rules['researcher_type'] = ['required', 'string', 'max:255'];
            if (isset($data['researcher_type']) && $data['researcher_type'] === 'Other') {
                $rules['researcher_type_other'] = ['required', 'string', 'max:255', $noUrlRegex];
            }
        } elseif (isset($data['user_type']) && $data['user_type'] === 'researcher') {
            $rules['researcher_type'] = ['required', 'string', 'max:255'];
            if (isset($data['researcher_type']) && $data['researcher_type'] === 'Other') {
                $rules['researcher_type_other'] = ['required', 'string', 'max:255', $noUrlRegex];
            }
        } elseif (isset($data['user_type']) && $data['user_type'] === 'student') {
            $rules['id_card_no'] = ['required', 'string', 'max:100'];
            $rules['year_of_completion'] = ['required', 'digits:4', 'integer', 'min:1950', 'max:2050'];
            $rules['institution'] = ['required', 'string', 'max:255', $noUrlRegex];
        }

        if (app(TurnstileService::class)->isActive()) {
            $rules['cf-turnstile-response'] = ['required', 'string'];
        }

        $messages = [
            'phone.regex' => 'Please enter a valid phone number for the selected country.',
            'cf-turnstile-response.required' => 'Please complete the security verification check.',
            'institution.not_regex' => 'Please enter a valid institution name without links or URLs.',
            'researcher_type_other.not_regex' => 'Please enter a valid profession without links or URLs.',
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
        User::ensureDirectoryPartitionColumn();
        User::ensureDataMigrationSnapshotColumn();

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
            'in_all_users' => true,
        ];

        $existingUser = User::findByNormalizedEmail($cleanEmail);
        if ($existingUser && User::canReclaimForRegistration($existingUser)) {
            $migrationSnapshot = User::buildDataMigrationSnapshot($existingUser, $attributes);
            $existingUser->fill($attributes);
            $existingUser->in_all_users = true;
            $existingUser->email_verified_at = null;
            $existingUser->remember_token = null;
            $existingUser->reclaimed_at = \Carbon\Carbon::now();
            if (Schema::hasColumn('users', 'data_migration_snapshot')) {
                $existingUser->data_migration_snapshot = $migrationSnapshot;
            }
            $existingUser->save();
            $user = $existingUser;
        } else {
            $user = User::create($attributes);
        }

        return $user;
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
            app(UserSignupNotifier::class)->handleVerifiedSignup($user);

            return redirect('/home')->with('success', 'Congratulations! Your account is ready and you now share full ' . ucfirst($user->user_type ?: 'Researcher') . ' team collaboration access.');
        }

        session()->flash('new_registration', true);
        return redirect()->route('register.choose-plan');
    }

    public function checkDuplicate(\Illuminate\Http\Request $request)
    {
        User::ensureRegistrationLockColumn();
        User::ensureDirectoryPartitionColumn();
        User::ensureDataMigrationSnapshotColumn();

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
