<?php

namespace App\Http\Controllers\Admin;

use App\AdminInvitation;
use App\Http\Controllers\Controller;
use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminManagementController extends Controller
{
    protected function authorizeSuperAdmin(): void
    {
        User::ensureAdminRbacColumns();

        if (!auth()->check() || !auth()->user()->isSuperAdmin()) {
            abort(403, 'Only the Main Super Admin (' . User::SUPER_ADMIN_EMAIL . ') can perform this action.');
        }
    }

    /**
     * Resolve and sanitize assigned permissions array from the request.
     *
     * @return array<int, string>
     */
    protected function resolveSubmittedPermissions(Request $request, string $adminRole): array
    {
        $validKeys = array_keys(User::ADMIN_PRIVILEGES);
        $submitted = $request->input('admin_permissions', null);

        if (is_array($submitted)) {
            return array_values(array_intersect($submitted, $validKeys));
        }

        if ($adminRole !== 'custom' && isset(User::ADMIN_ROLE_PRESETS[$adminRole])) {
            return User::ADMIN_ROLE_PRESETS[$adminRole]['permissions'];
        }

        return [];
    }

    public function index()
    {
        $this->authorizeSuperAdmin();
        AdminInvitation::ensureTableExists();
        User::syncSuperAdminAccount();

        $admins = User::admins()
            ->orderByRaw('CASE WHEN LOWER(TRIM(email)) = ? THEN 0 ELSE 1 END', [User::SUPER_ADMIN_EMAIL])
            ->orderBy('created_at', 'desc')
            ->get();

        $pendingInvitations = AdminInvitation::where('status', AdminInvitation::STATUS_PENDING)
            ->orderBy('created_at', 'desc')
            ->get();

        $totalAdmins = $admins->count();
        $activeAdmins = $admins->filter(fn (User $u) => !$u->isSuspendedOrBlocked())->count();
        $suspendedAdmins = $admins->filter(fn (User $u) => $u->isSuspended())->count();
        $blockedAdmins = $admins->filter(fn (User $u) => $u->isBlocked())->count();
        $pendingInvitesCount = $pendingInvitations->count();

        $rolePresets = User::ADMIN_ROLE_PRESETS;
        $privileges = User::ADMIN_PRIVILEGES;

        return view('admin.admins.index', compact(
            'admins',
            'pendingInvitations',
            'totalAdmins',
            'activeAdmins',
            'suspendedAdmins',
            'blockedAdmins',
            'pendingInvitesCount',
            'rolePresets',
            'privileges'
        ));
    }

    public function sendInvite(Request $request)
    {
        $this->authorizeSuperAdmin();
        AdminInvitation::ensureTableExists();

        $presetKeys = array_keys(User::ADMIN_ROLE_PRESETS);
        $privilegeKeys = array_keys(User::ADMIN_PRIVILEGES);

        $request->validate([
            'email' => 'required|email|max:255',
            'admin_role' => ['required', Rule::in($presetKeys)],
            'admin_permissions' => 'nullable|array',
            'admin_permissions.*' => [Rule::in($privilegeKeys)],
            'note' => 'nullable|string|max:500',
        ]);

        $cleanEmail = trim((string) $request->input('email'));
        $existingUser = User::findByNormalizedEmail($cleanEmail);
        if ($existingUser && $existingUser->isAdmin()) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['email' => "{$cleanEmail} already belongs to an administrator account."]);
        }

        // Revoke any earlier pending invites for the same email
        AdminInvitation::whereRaw('LOWER(TRIM(email)) = ?', [strtolower($cleanEmail)])
            ->where('status', AdminInvitation::STATUS_PENDING)
            ->update(['status' => AdminInvitation::STATUS_REVOKED]);

        $adminRole = (string) $request->input('admin_role');
        $permissions = $this->resolveSubmittedPermissions($request, $adminRole);

        $invitation = AdminInvitation::create([
            'email' => $cleanEmail,
            'token' => Str::random(64),
            'admin_role' => $adminRole,
            'admin_permissions' => $permissions,
            'note' => $request->filled('note') ? trim((string) $request->input('note')) : null,
            'invited_by' => auth()->id(),
            'status' => AdminInvitation::STATUS_PENDING,
            'expires_at' => Carbon::now()->addDays(7),
        ]);

        $delivery = $this->deliverInvitationEmail($invitation);

        if ($delivery['sent']) {
            return redirect()->route('admin.admins.index')
                ->with('success', "Invitation email sent to {$cleanEmail}. They can now set up their email, profile details, and password.");
        }

        return redirect()->route('admin.admins.index')
            ->with('success', "Invitation created for {$cleanEmail} (email delivery issue: {$delivery['error']}). Copy the setup link from Pending Admin Invitations below.");
    }

    public function resendInvite($id)
    {
        $this->authorizeSuperAdmin();
        AdminInvitation::ensureTableExists();

        $invitation = AdminInvitation::findOrFail($id);
        if ($invitation->status !== AdminInvitation::STATUS_PENDING) {
            return redirect()->route('admin.admins.index')
                ->with('error', 'Only pending invitations can be resent.');
        }

        $invitation->expires_at = Carbon::now()->addDays(7);
        $invitation->save();

        $delivery = $this->deliverInvitationEmail($invitation);

        if ($delivery['sent']) {
            return redirect()->route('admin.admins.index')
                ->with('success', "Invitation email resent to {$invitation->email} (valid for 7 more days).");
        }

        return redirect()->route('admin.admins.index')
            ->with('error', "Could not send email to {$invitation->email}: {$delivery['error']}. You can still copy their setup link below.");
    }

    public function revokeInvite($id)
    {
        $this->authorizeSuperAdmin();
        AdminInvitation::ensureTableExists();

        $invitation = AdminInvitation::findOrFail($id);
        $email = $invitation->email;
        $invitation->status = AdminInvitation::STATUS_REVOKED;
        $invitation->save();

        return redirect()->route('admin.admins.index')
            ->with('success', "Invitation for {$email} has been revoked.");
    }

    /**
     * @return array{sent: bool, error: ?string}
     */
    protected function deliverInvitationEmail(AdminInvitation $invitation): array
    {
        try {
            $setupUrl = $invitation->getSetupUrl();
            $roleLabel = $invitation->getRoleLabel();
            $privilegeLabels = $invitation->getPrivilegeLabels();
            $inviterEmail = auth()->user()->email ?? User::SUPER_ADMIN_EMAIL;
            $note = $invitation->note;
            $logoPath = public_path('images/gavel-logo.png');

            Mail::send('emails.admin_invitation', [
                'invitation' => $invitation,
                'setupUrl' => $setupUrl,
                'roleLabel' => $roleLabel,
                'privilegeLabels' => $privilegeLabels,
                'inviterEmail' => $inviterEmail,
                'note' => $note,
                'logoSrc' => is_file($logoPath) ? null : asset('images/gavel-logo.png'),
                'logoPath' => is_file($logoPath) ? $logoPath : null,
            ], function ($message) use ($invitation, $roleLabel, $logoPath) {
                $message->to($invitation->email)
                    ->subject("You're Invited to Legals Forum Admin Portal ({$roleLabel})");
            });

            return ['sent' => true, 'error' => null];
        } catch (\Throwable $e) {
            logger()->warning('Failed to send admin invitation email: ' . $e->getMessage(), [
                'invitation_id' => $invitation->id,
                'email' => $invitation->email,
            ]);

            return ['sent' => false, 'error' => $e->getMessage()];
        }
    }

    public function store(Request $request)
    {
        $this->authorizeSuperAdmin();

        $presetKeys = array_keys(User::ADMIN_ROLE_PRESETS);
        $privilegeKeys = array_keys(User::ADMIN_PRIVILEGES);

        $request->validate([
            'name' => 'required|string|max:255',
            'lname' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'nullable|string|max:40',
            'country' => 'nullable|string|max:100',
            'password' => 'required|string|min:8|confirmed',
            'admin_role' => ['required', Rule::in($presetKeys)],
            'admin_permissions' => 'nullable|array',
            'admin_permissions.*' => [Rule::in($privilegeKeys)],
            'admin_status' => ['required', Rule::in([
                User::ADMIN_STATUS_ACTIVE,
                User::ADMIN_STATUS_SUSPENDED,
                User::ADMIN_STATUS_BLOCKED,
            ])],
            'status_reason' => 'nullable|string|max:255',
        ]);

        $adminRole = (string) $request->input('admin_role');
        $permissions = $this->resolveSubmittedPermissions($request, $adminRole);
        $status = (string) $request->input('admin_status', User::ADMIN_STATUS_ACTIVE);

        User::ensureDirectoryPartitionColumn();

        $admin = new User();
        $admin->name = trim((string) $request->input('name'));
        $admin->lname = trim((string) $request->input('lname'));
        $admin->email = trim((string) $request->input('email'));
        $admin->phone = $request->filled('phone') ? trim((string) $request->input('phone')) : null;
        $admin->country = $request->filled('country') ? trim((string) $request->input('country')) : 'Ghana';
        $admin->password = Hash::make((string) $request->input('password'));
        $admin->role_id = 1;
        $admin->admin_role = $adminRole;
        $admin->admin_permissions = $permissions;
        $admin->admin_status = $status;
        $admin->status_reason = $status !== User::ADMIN_STATUS_ACTIVE
            ? ($request->filled('status_reason') ? trim((string) $request->input('status_reason')) : null)
            : null;
        $admin->status_updated_at = $status !== User::ADMIN_STATUS_ACTIVE ? Carbon::now() : null;
        $admin->email_verified_at = Carbon::now();
        $admin->registration_locked = true;
        $admin->in_all_users = true;
        $admin->save();

        return redirect()->route('admin.admins.index')
            ->with('success', "Administrator {$admin->name} {$admin->lname} ({$admin->email}) created with " . count($permissions) . ' privilege(s).');
    }

    public function edit($id)
    {
        $this->authorizeSuperAdmin();

        $admin = User::findOrFail($id);
        if ($admin->isSuperAdmin()) {
            return redirect()->route('admin.profile.index')
                ->with('info', 'Update Main Super Admin details directly in Admin Profile.');
        }

        $rolePresets = User::ADMIN_ROLE_PRESETS;
        $privileges = User::ADMIN_PRIVILEGES;

        return view('admin.admins.edit', compact('admin', 'rolePresets', 'privileges'));
    }

    public function update(Request $request, $id)
    {
        $this->authorizeSuperAdmin();

        $admin = User::findOrFail($id);
        if ($admin->isSuperAdmin()) {
            return redirect()->route('admin.admins.index')
                ->with('error', 'The Main Super Admin role and status cannot be downgraded.');
        }

        $presetKeys = array_keys(User::ADMIN_ROLE_PRESETS);
        $privilegeKeys = array_keys(User::ADMIN_PRIVILEGES);

        $request->validate([
            'name' => 'required|string|max:255',
            'lname' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $admin->id,
            'phone' => 'nullable|string|max:40',
            'country' => 'nullable|string|max:100',
            'password' => 'nullable|string|min:8|confirmed',
            'admin_role' => ['required', Rule::in($presetKeys)],
            'admin_permissions' => 'nullable|array',
            'admin_permissions.*' => [Rule::in($privilegeKeys)],
            'admin_status' => ['required', Rule::in([
                User::ADMIN_STATUS_ACTIVE,
                User::ADMIN_STATUS_SUSPENDED,
                User::ADMIN_STATUS_BLOCKED,
            ])],
            'status_reason' => 'nullable|string|max:255',
        ]);

        $adminRole = (string) $request->input('admin_role');
        $permissions = $this->resolveSubmittedPermissions($request, $adminRole);
        $status = (string) $request->input('admin_status', User::ADMIN_STATUS_ACTIVE);
        $previousStatus = $admin->admin_status ?? User::ADMIN_STATUS_ACTIVE;

        User::ensureDirectoryPartitionColumn();

        $admin->name = trim((string) $request->input('name'));
        $admin->lname = trim((string) $request->input('lname'));
        $admin->email = trim((string) $request->input('email'));
        $admin->phone = $request->filled('phone') ? trim((string) $request->input('phone')) : null;
        $admin->country = $request->filled('country') ? trim((string) $request->input('country')) : $admin->country;
        if ($request->filled('password')) {
            $admin->password = Hash::make((string) $request->input('password'));
        }
        $admin->role_id = 1;
        $admin->admin_role = $adminRole;
        $admin->admin_permissions = $permissions;
        $admin->admin_status = $status;
        $admin->status_reason = $status !== User::ADMIN_STATUS_ACTIVE
            ? ($request->filled('status_reason') ? trim((string) $request->input('status_reason')) : $admin->status_reason)
            : null;
        if ($status !== $previousStatus) {
            $admin->status_updated_at = Carbon::now();
        }
        $admin->registration_locked = true;
        $admin->in_all_users = true;
        $admin->save();

        return redirect()->route('admin.admins.index')
            ->with('success', "Updated roles & privileges for {$admin->name} {$admin->lname}.");
    }

    public function suspend(Request $request, $id)
    {
        $this->authorizeSuperAdmin();

        $target = User::findOrFail($id);
        if ($target->isSuperAdmin() || $target->id === auth()->id()) {
            return redirect()->back()->with('error', 'The Main Super Admin account cannot be suspended.');
        }

        $request->validate(['status_reason' => 'nullable|string|max:255']);

        $target->admin_status = User::ADMIN_STATUS_SUSPENDED;
        $target->status_reason = $request->filled('status_reason')
            ? trim((string) $request->input('status_reason'))
            : 'Suspended by Super Admin';
        $target->status_updated_at = Carbon::now();
        $target->save();

        return redirect()->back()
            ->with('success', "{$target->name} {$target->lname} ({$target->email}) has been suspended.");
    }

    public function block(Request $request, $id)
    {
        $this->authorizeSuperAdmin();

        $target = User::findOrFail($id);
        if ($target->isSuperAdmin() || $target->id === auth()->id()) {
            return redirect()->back()->with('error', 'The Main Super Admin account cannot be blocked.');
        }

        $request->validate(['status_reason' => 'nullable|string|max:255']);

        $target->admin_status = User::ADMIN_STATUS_BLOCKED;
        $target->status_reason = $request->filled('status_reason')
            ? trim((string) $request->input('status_reason'))
            : 'Blocked by Super Admin';
        $target->status_updated_at = Carbon::now();
        $target->save();

        return redirect()->back()
            ->with('success', "{$target->name} {$target->lname} ({$target->email}) has been blocked.");
    }

    public function activate(Request $request, $id)
    {
        $this->authorizeSuperAdmin();

        $target = User::findOrFail($id);
        $target->admin_status = User::ADMIN_STATUS_ACTIVE;
        $target->status_reason = null;
        $target->status_updated_at = Carbon::now();
        $target->save();

        return redirect()->back()
            ->with('success', "{$target->name} {$target->lname} ({$target->email}) is now Active.");
    }

    public function destroy($id)
    {
        $this->authorizeSuperAdmin();

        $target = User::findOrFail($id);
        if ($target->isSuperAdmin() || $target->id === auth()->id()) {
            return redirect()->back()->with('error', 'The Main Super Admin account is protected and cannot be deleted.');
        }

        $label = trim("{$target->name} {$target->lname}") . " ({$target->email})";
        $target->delete();

        return redirect()->route('admin.admins.index')
            ->with('success', "Administrator {$label} has been deleted.");
    }
}
