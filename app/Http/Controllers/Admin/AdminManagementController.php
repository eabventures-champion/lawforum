<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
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
        User::syncSuperAdminAccount();

        $admins = User::admins()
            ->orderByRaw('CASE WHEN LOWER(TRIM(email)) = ? THEN 0 ELSE 1 END', [User::SUPER_ADMIN_EMAIL])
            ->orderBy('created_at', 'desc')
            ->get();

        $totalAdmins = $admins->count();
        $activeAdmins = $admins->filter(fn (User $u) => !$u->isSuspendedOrBlocked())->count();
        $suspendedAdmins = $admins->filter(fn (User $u) => $u->isSuspended())->count();
        $blockedAdmins = $admins->filter(fn (User $u) => $u->isBlocked())->count();

        $rolePresets = User::ADMIN_ROLE_PRESETS;
        $privileges = User::ADMIN_PRIVILEGES;

        return view('admin.admins.index', compact(
            'admins',
            'totalAdmins',
            'activeAdmins',
            'suspendedAdmins',
            'blockedAdmins',
            'rolePresets',
            'privileges'
        ));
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
