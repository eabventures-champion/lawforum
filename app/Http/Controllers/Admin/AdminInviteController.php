<?php

namespace App\Http\Controllers\Admin;

use App\AdminInvitation;
use App\Http\Controllers\Controller;
use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminInviteController extends Controller
{
    public function show(string $token)
    {
        AdminInvitation::ensureTableExists();
        User::ensureAdminRbacColumns();

        $invitation = AdminInvitation::where('token', $token)->first();
        $invalidReason = $this->resolveInvalidReason($invitation);

        $existingUser = ($invitation && !$invalidReason)
            ? User::findByNormalizedEmail($invitation->email)
            : null;

        if ($existingUser && $existingUser->isAdmin()) {
            $invalidReason = 'This email address already belongs to an active administrator account. You can sign in directly at the Admin Portal.';
        }

        $roleLabel = $invitation ? $invitation->getRoleLabel() : '';
        $privilegeLabels = $invitation ? $invitation->getPrivilegeLabels() : [];

        return view('admin.auth.accept_invite', compact(
            'invitation',
            'existingUser',
            'roleLabel',
            'privilegeLabels',
            'invalidReason'
        ));
    }

    public function complete(Request $request, string $token)
    {
        AdminInvitation::ensureTableExists();
        User::ensureAdminRbacColumns();

        $invitation = AdminInvitation::where('token', $token)->first();
        if ($invalidReason = $this->resolveInvalidReason($invitation)) {
            return redirect()->route('admin.invite.accept', $token)
                ->with('error', $invalidReason);
        }

        $invitedUser = User::findByNormalizedEmail($invitation->email);
        if ($invitedUser && $invitedUser->isAdmin()) {
            return redirect()->route('admin.invite.accept', $token)
                ->with('error', 'This email already belongs to an administrator account.');
        }

        $allowedUpgradeId = ($invitedUser && !$invitedUser->isAdmin()) ? $invitedUser->id : null;

        $request->validate([
            'name' => 'required|string|max:255',
            'lname' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                function ($attribute, $value, $fail) use ($allowedUpgradeId) {
                    $owner = User::findByNormalizedEmail((string) $value);
                    if (!$owner) {
                        return;
                    }
                    if ($owner->isAdmin()) {
                        $fail('This email address already belongs to an administrator account.');
                        return;
                    }
                    if ($allowedUpgradeId === null || $owner->id !== $allowedUpgradeId) {
                        $fail('This email address is already associated with another user account.');
                    }
                },
            ],
            'phone' => 'nullable|string|max:40',
            'country' => 'nullable|string|max:100',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $cleanEmail = trim((string) $request->input('email'));
        $permissions = is_array($invitation->admin_permissions)
            ? array_values(array_intersect($invitation->admin_permissions, array_keys(User::ADMIN_PRIVILEGES)))
            : (User::ADMIN_ROLE_PRESETS[$invitation->admin_role]['permissions'] ?? []);

        User::ensureDirectoryPartitionColumn();

        $admin = $allowedUpgradeId ? $invitedUser : new User();
        $admin->name = trim((string) $request->input('name'));
        $admin->lname = trim((string) $request->input('lname'));
        $admin->email = $cleanEmail;
        $admin->phone = $request->filled('phone') ? trim((string) $request->input('phone')) : null;
        $admin->country = $request->filled('country') ? trim((string) $request->input('country')) : 'Ghana';
        $admin->password = Hash::make((string) $request->input('password'));
        $admin->role_id = 1;
        $admin->admin_role = $invitation->admin_role ?: 'administrator';
        $admin->admin_permissions = $permissions;
        $admin->admin_status = User::ADMIN_STATUS_ACTIVE;
        $admin->status_reason = null;
        $admin->email_verified_at = Carbon::now();
        $admin->registration_locked = true;
        $admin->in_all_users = true;
        $admin->save();

        $invitation->status = AdminInvitation::STATUS_ACCEPTED;
        $invitation->accepted_user_id = $admin->id;
        $invitation->accepted_at = Carbon::now();
        $invitation->save();

        Auth::login($admin);
        if ($request->hasSession()) {
            $request->session()->regenerate();
        }
        session(['admin_2fa_verified' => true]);

        return redirect()->route($admin->getFirstPermittedAdminRoute())
            ->with('success', "Welcome to Legals Forum Admin Portal, {$admin->name}! Your administrator profile is now active.");
    }

    protected function resolveInvalidReason(?AdminInvitation $invitation): ?string
    {
        if (!$invitation) {
            return 'This administrator invitation link is invalid or could not be found.';
        }
        if ($invitation->status === AdminInvitation::STATUS_ACCEPTED) {
            return 'This administrator invitation has already been accepted. Please sign in with your credentials.';
        }
        if ($invitation->status === AdminInvitation::STATUS_REVOKED) {
            return 'This administrator invitation has been revoked by the Super Admin.';
        }
        if ($invitation->isExpired()) {
            return 'This administrator invitation has expired. Please ask the Main Super Admin (' . User::SUPER_ADMIN_EMAIL . ') to resend a fresh invitation.';
        }

        return null;
    }
}
