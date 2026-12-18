@extends('layouts.admin')

@section('title', 'Admins & Privileges')

@section('styles')
<style>
    .rbac-kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .rbac-kpi-card {
        background: rgba(18, 24, 38, 0.85);
        border: 1px solid var(--border-color);
        border-radius: 14px;
        padding: 18px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
    }
    .rbac-kpi-value {
        font-size: 26px;
        font-weight: 800;
        color: #f8fafc;
        line-height: 1.1;
    }
    .rbac-kpi-label {
        font-size: 12px;
        font-weight: 600;
        color: var(--text-secondary);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-top: 4px;
    }
    .rbac-kpi-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }
    .super-admin-pill {
        background: linear-gradient(135deg, rgba(245, 158, 11, 0.22), rgba(217, 119, 6, 0.14));
        color: #fbbf24;
        border: 1px solid rgba(245, 158, 11, 0.45);
        font-size: 11px;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .role-preset-pill {
        background: rgba(59, 130, 246, 0.14);
        color: #93c5fd;
        border: 1px solid rgba(59, 130, 246, 0.3);
        font-size: 11px;
        font-weight: 600;
        padding: 3px 9px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .status-pill-active {
        background: rgba(16, 185, 129, 0.14);
        color: #34d399;
        border: 1px solid rgba(16, 185, 129, 0.35);
    }
    .status-pill-suspended {
        background: rgba(245, 158, 11, 0.14);
        color: #fbbf24;
        border: 1px solid rgba(245, 158, 11, 0.35);
    }
    .status-pill-blocked {
        background: rgba(239, 68, 68, 0.14);
        color: #f87171;
        border: 1px solid rgba(239, 68, 68, 0.35);
    }
    .priv-chip {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 11px;
        padding: 2px 8px;
        border-radius: 5px;
        background: rgba(255, 255, 255, 0.05);
        color: #cbd5e1;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    .priv-summary-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 12px;
        border-radius: 8px;
        background: rgba(59, 130, 246, 0.12);
        color: #93c5fd;
        border: 1px solid rgba(59, 130, 246, 0.32);
        font-family: inherit;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
        transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease, transform 0.15s ease;
    }
    .priv-summary-btn:hover {
        background: rgba(59, 130, 246, 0.22);
        border-color: rgba(96, 165, 250, 0.55);
        color: #dbeafe;
        transform: translateY(-1px);
    }
    .priv-modal-list {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        gap: 10px;
        margin-top: 14px;
    }
    .priv-modal-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 11px 13px;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.035);
        border: 1px solid rgba(255, 255, 255, 0.08);
    }
    .priv-modal-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: rgba(59, 130, 246, 0.14);
        border: 1px solid rgba(59, 130, 246, 0.26);
        color: #60a5fa;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        flex-shrink: 0;
    }
    .priv-modal-item-title {
        font-size: 12.5px;
        font-weight: 700;
        color: #f1f5f9;
        line-height: 1.3;
    }
    .priv-modal-item-desc {
        font-size: 11px;
        color: #94a3b8;
        margin-top: 3px;
        line-height: 1.4;
    }
    .rbac-modal-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 1200;
        background: rgba(2, 6, 23, 0.78);
        backdrop-filter: blur(8px);
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    .rbac-modal-card {
        background: #0f172a;
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 16px;
        width: 100%;
        max-width: 760px;
        max-height: 90vh;
        overflow-y: auto;
        padding: 26px 28px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.6);
    }
    .priv-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 10px;
    }
    .priv-check-card {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 10px 12px;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.09);
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .priv-check-card:hover {
        background: rgba(59, 130, 246, 0.08);
        border-color: rgba(59, 130, 246, 0.35);
    }
    .priv-check-card input {
        margin-top: 3px;
        width: 16px;
        height: 16px;
        cursor: pointer;
        flex-shrink: 0;
    }
    .modal-tab-bar {
        display: flex;
        gap: 8px;
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.08);
        padding: 4px;
        border-radius: 10px;
        margin-bottom: 18px;
    }
    .modal-tab-btn {
        flex: 1;
        padding: 9px 14px;
        border-radius: 8px;
        border: none;
        background: transparent;
        color: #94a3b8;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        transition: all 0.15s ease;
    }
    .modal-tab-btn.active {
        background: rgba(59, 130, 246, 0.18);
        color: #fff;
        box-shadow: 0 0 0 1px rgba(59, 130, 246, 0.45);
    }
</style>
@endsection

@section('content')
<div class="page-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
    <div>
        <h1 class="page-title" style="display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-crown" style="color: #fbbf24;"></i>
            <span>Admins &amp; Privileges</span>
        </h1>
        <p class="page-subtitle">
            Main Super Admin: <strong style="color: #fbbf24;">{{ \App\User::SUPER_ADMIN_EMAIL }}</strong> — create sub-admins, assign roles &amp; granular privileges, and suspend, block, or delete admin accounts.
        </p>
    </div>
    <div style="display: flex; align-items: center; gap: 10px;">
        <a href="{{ route('admin.users.index', ['filter' => 'admins']) }}" class="btn btn-secondary" style="height: 40px; padding: 0 16px; display: inline-flex; align-items: center; gap: 7px;">
            <i class="fa-solid fa-users"></i> Users Management
        </a>
        <button type="button" onclick="openCreateAdminModal('invite')" class="btn btn-primary" style="height: 40px; padding: 0 18px; display: inline-flex; align-items: center; gap: 8px; font-weight: 600;">
            <i class="fa-solid fa-envelope-open-text"></i> Invite / Create Admin
        </button>
    </div>
</div>

@if($errors->any())
    <div style="background: rgba(239, 68, 68, 0.12); border: 1px solid rgba(239, 68, 68, 0.35); color: #fca5a5; border-radius: 12px; padding: 14px 18px; margin-bottom: 20px; font-size: 13.5px;">
        <strong style="display: block; margin-bottom: 6px; color: #f87171;"><i class="fa-solid fa-triangle-exclamation"></i> Please fix the following errors:</strong>
        <ul style="margin: 0; padding-left: 18px;">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- KPI Cards -->
<div class="rbac-kpi-grid">
    <div class="rbac-kpi-card">
        <div>
            <div class="rbac-kpi-value">{{ $totalAdmins }}</div>
            <div class="rbac-kpi-label">Total Admins</div>
        </div>
        <div class="rbac-kpi-icon" style="background: rgba(59, 130, 246, 0.14); color: #60a5fa;">
            <i class="fa-solid fa-user-shield"></i>
        </div>
    </div>
    <div class="rbac-kpi-card">
        <div>
            <div class="rbac-kpi-value" style="color: #34d399;">{{ $activeAdmins }}</div>
            <div class="rbac-kpi-label">Active Admins</div>
        </div>
        <div class="rbac-kpi-icon" style="background: rgba(16, 185, 129, 0.14); color: #34d399;">
            <i class="fa-solid fa-circle-check"></i>
        </div>
    </div>
    <div class="rbac-kpi-card">
        <div>
            <div class="rbac-kpi-value" style="color: #fbbf24;">{{ $suspendedAdmins }}</div>
            <div class="rbac-kpi-label">Suspended</div>
        </div>
        <div class="rbac-kpi-icon" style="background: rgba(245, 158, 11, 0.14); color: #fbbf24;">
            <i class="fa-solid fa-pause-circle"></i>
        </div>
    </div>
    <div class="rbac-kpi-card">
        <div>
            <div class="rbac-kpi-value" style="color: #f87171;">{{ $blockedAdmins }}</div>
            <div class="rbac-kpi-label">Blocked</div>
        </div>
        <div class="rbac-kpi-icon" style="background: rgba(239, 68, 68, 0.14); color: #f87171;">
            <i class="fa-solid fa-ban"></i>
        </div>
    </div>
    <div class="rbac-kpi-card">
        <div>
            <div class="rbac-kpi-value" style="color: #38bdf8;">{{ $pendingInvitesCount }}</div>
            <div class="rbac-kpi-label">Pending Invites</div>
        </div>
        <div class="rbac-kpi-icon" style="background: rgba(56, 189, 248, 0.14); color: #38bdf8;">
            <i class="fa-solid fa-paper-plane"></i>
        </div>
    </div>
</div>

<!-- Admins Table -->
<div class="card-table">
    <div class="table-header" style="padding: 18px 24px;">
        <h2 class="table-title" style="margin: 0; font-size: 18px;">Administrator Directory</h2>
    </div>

    <div style="overflow-x: auto;">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Administrator</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Assigned Privileges</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($admins as $adminUser)
                    @php
                        $isSuper = $adminUser->isSuperAdmin();
                        $isSus = $adminUser->isSuspended();
                        $isBlk = $adminUser->isBlocked();
                        $perms = $adminUser->getEffectiveAdminPermissions();
                    @endphp
                    <tr>
                        <td>
                            <div style="font-weight: 700; color: #fff; font-size: 14px; display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                <span>{{ $adminUser->name }} {{ $adminUser->lname }}</span>
                            </div>
                            <div style="font-size: 12.5px; color: #cbd5e1; margin-top: 3px;">{{ $adminUser->email }}</div>
                            <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-top: 5px; font-size: 11px; color: var(--text-secondary);">
                                @if($adminUser->phone)
                                    <span><i class="fa-solid fa-phone" style="font-size: 9.5px;"></i> {{ $adminUser->phone }}</span>
                                @endif
                                @if($adminUser->country)
                                    <span><i class="fa-solid fa-globe" style="font-size: 9.5px;"></i> {{ $adminUser->country }}</span>
                                @endif
                            </div>
                        </td>
                        <td>
                            @if($isSuper)
                                <span class="super-admin-pill"><i class="fa-solid fa-shield-halved"></i> Super Admin</span>
                            @else
                                <span class="role-preset-pill"><i class="fa-solid fa-user-gear"></i> {{ $adminUser->getAdminRoleLabel() }}</span>
                            @endif
                        </td>
                        <td>
                            @if($isBlk)
                                <span class="badge status-pill-blocked" style="font-size: 11px; padding: 3px 9px; border-radius: 6px; font-weight: 600; display: inline-flex; align-items: center; gap: 5px;">
                                    <i class="fa-solid fa-ban"></i> <span>Blocked</span>
                                </span>
                            @elseif($isSus)
                                <span class="badge status-pill-suspended" style="font-size: 11px; padding: 3px 9px; border-radius: 6px; font-weight: 600; display: inline-flex; align-items: center; gap: 5px;">
                                    <i class="fa-solid fa-pause"></i> <span>Suspended</span>
                                </span>
                            @else
                                <span class="badge status-pill-active" style="font-size: 11px; padding: 3px 9px; border-radius: 6px; font-weight: 600; display: inline-flex; align-items: center; gap: 5px;">
                                    <i class="fa-solid fa-circle-check"></i> <span>Active</span>
                                </span>
                            @endif
                            @if(($isSus || $isBlk) && $adminUser->status_reason)
                                <div style="font-size: 11px; color: #94a3b8; margin-top: 4px; max-width: 220px;">
                                    {{ $adminUser->status_reason }}
                                </div>
                            @endif
                        </td>
                        <td>
                            @if($isSuper)
                                <span class="badge" style="background: rgba(245, 158, 11, 0.14); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.3); font-size: 11.5px; padding: 4px 10px; white-space: nowrap; display: inline-flex; align-items: center; gap: 6px;">
                                    <i class="fa-solid fa-infinity"></i> <span>Full Access</span>
                                </span>
                            @elseif(empty($perms))
                                <span style="font-size: 12px; color: #f87171;">No module privileges assigned</span>
                            @else
                                @php
                                    $assignedPrivItems = [];
                                    foreach ($perms as $pKey) {
                                        if (isset($privileges[$pKey])) {
                                            $assignedPrivItems[] = [
                                                'key' => $pKey,
                                                'icon' => $privileges[$pKey]['icon'] ?? 'fa-shield-halved',
                                                'label' => $privileges[$pKey]['label'] ?? $pKey,
                                                'description' => $privileges[$pKey]['description'] ?? '',
                                            ];
                                        }
                                    }
                                @endphp
                                <button
                                    type="button"
                                    class="priv-summary-btn"
                                    data-admin-name="{{ trim($adminUser->name . ' ' . $adminUser->lname) }}"
                                    data-admin-email="{{ $adminUser->email }}"
                                    data-admin-role="{{ $adminUser->getAdminRoleLabel() }}"
                                    data-edit-url="{{ route('admin.admins.edit', $adminUser->id) }}"
                                    data-privileges="{{ json_encode($assignedPrivItems) }}"
                                    onclick="openPrivilegesModal(this)"
                                    title="Click to view assigned privileges"
                                >
                                    <i class="fa-solid fa-key" style="font-size: 11px; color: #60a5fa;"></i>
                                    <span>{{ count($assignedPrivItems) }} {{ count($assignedPrivItems) === 1 ? 'Privilege' : 'Privileges' }}</span>
                                    <i class="fa-regular fa-eye" style="font-size: 11px; opacity: 0.85;"></i>
                                </button>
                            @endif
                        </td>
                        <td style="text-align: right; white-space: nowrap;">
                            @if($isSuper)
                                <a href="{{ route('admin.profile.index') }}" class="btn btn-secondary btn-action" title="Edit Profile" aria-label="Edit Profile" style="width: 34px; height: 34px; padding: 0; font-size: 13px; display: inline-flex; align-items: center; justify-content: center;">
                                    <i class="fa-solid fa-user-pen"></i>
                                </a>
                            @else
                                <div style="display: inline-flex; align-items: center; gap: 6px; flex-wrap: wrap; justify-content: flex-end;">
                                    <a href="{{ route('admin.admins.edit', $adminUser->id) }}" class="btn btn-secondary btn-action" style="height: 32px; padding: 0 11px; font-size: 12px; display: inline-flex; align-items: center; gap: 5px;" title="Edit Role & Privileges">
                                        <i class="fa-solid fa-sliders"></i> Privileges
                                    </a>

                                    @if($isSus || $isBlk)
                                        <form action="{{ route('admin.admins.activate', $adminUser->id) }}" method="POST" style="margin: 0; display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-action" style="height: 32px; padding: 0 11px; font-size: 12px; background: rgba(16, 185, 129, 0.14); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.35); border-radius: 7px; cursor: pointer; display: inline-flex; align-items: center; gap: 5px;">
                                                <i class="fa-solid fa-check"></i> Activate
                                            </button>
                                        </form>
                                    @else
                                        <button type="button" onclick="openStatusModal('{{ route('admin.admins.suspend', $adminUser->id) }}', 'Suspend', '{{ addslashes($adminUser->name . ' ' . $adminUser->lname) }}', '#f59e0b')" class="btn btn-action" style="height: 32px; padding: 0 11px; font-size: 12px; background: rgba(245, 158, 11, 0.12); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.3); border-radius: 7px; cursor: pointer; display: inline-flex; align-items: center; gap: 5px;">
                                            <i class="fa-solid fa-pause"></i> Suspend
                                        </button>
                                    @endif

                                    @if(!$isBlk)
                                        <button type="button" onclick="openStatusModal('{{ route('admin.admins.block', $adminUser->id) }}', 'Block', '{{ addslashes($adminUser->name . ' ' . $adminUser->lname) }}', '#ef4444')" class="btn btn-action" style="height: 32px; padding: 0 11px; font-size: 12px; background: rgba(239, 68, 68, 0.12); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.3); border-radius: 7px; cursor: pointer; display: inline-flex; align-items: center; gap: 5px;">
                                            <i class="fa-solid fa-ban"></i> Block
                                        </button>
                                    @endif

                                    <form action="{{ route('admin.admins.destroy', $adminUser->id) }}" method="POST" style="margin: 0; display: inline;" onsubmit="return confirm('Permanently delete administrator {{ addslashes($adminUser->name . ' ' . $adminUser->lname) }}? This cannot be undone.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-action" style="height: 32px; padding: 0 10px; font-size: 12px; background: rgba(239, 68, 68, 0.18); color: #fca5a5; border: 1px solid rgba(239, 68, 68, 0.35); border-radius: 7px; cursor: pointer;" title="Delete Admin">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 36px; color: var(--text-secondary);">No administrators found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($pendingInvitations->count() > 0)
<!-- Pending Admin Invitations -->
<div class="card-table" style="margin-top: 24px;">
    <div class="table-header" style="padding: 18px 24px; display: flex; justify-content: space-between; align-items: center;">
        <h2 class="table-title" style="margin: 0; font-size: 18px; display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-envelope-open-text" style="color: #38bdf8;"></i>
            <span>Pending Admin Invitations ({{ $pendingInvitations->count() }})</span>
        </h2>
    </div>

    <div style="overflow-x: auto;">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Invited Email</th>
                    <th>Role &amp; Privileges</th>
                    <th>Expires</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pendingInvitations as $invite)
                    @php
                        $invPerms = $invite->getPrivilegeLabels();
                        $isExp = $invite->isExpired();
                    @endphp
                    <tr>
                        <td>
                            <div style="font-weight: 600; color: #f8fafc; font-size: 14px;">{{ $invite->email }}</div>
                            @if($invite->note)
                                <div style="font-size: 11.5px; color: #94a3b8; margin-top: 3px; max-width: 260px;">{{ $invite->note }}</div>
                            @endif
                        </td>
                        <td>
                            <span class="role-preset-pill">{{ $invite->getRoleLabel() }}</span>
                            <div style="font-size: 11px; color: #94a3b8; margin-top: 4px;">
                                {{ count($invPerms) }} privilege(s) assigned
                            </div>
                        </td>
                        <td>
                            @if($isExp)
                                <span class="badge status-pill-blocked" style="font-size: 11px; padding: 3px 9px; border-radius: 6px;">Expired</span>
                            @elseif($invite->expires_at)
                                <span style="font-size: 12.5px; color: #cbd5e1;">{{ $invite->expires_at->diffForHumans() }}</span>
                            @endif
                        </td>
                        <td style="text-align: right; white-space: nowrap;">
                            <div style="display: inline-flex; align-items: center; gap: 6px;">
                                <button type="button" onclick="copyInviteLink('{{ $invite->getSetupUrl() }}', this)" class="btn btn-secondary btn-action" style="height: 32px; padding: 0 11px; font-size: 12px; display: inline-flex; align-items: center; gap: 5px;" title="Copy Setup Link">
                                    <i class="fa-regular fa-copy"></i> <span>Copy Link</span>
                                </button>
                                <form action="{{ route('admin.admins.invitations.resend', $invite->id) }}" method="POST" style="margin: 0; display: inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-action" style="height: 32px; padding: 0 11px; font-size: 12px; background: rgba(59, 130, 246, 0.14); color: #93c5fd; border: 1px solid rgba(59, 130, 246, 0.35); border-radius: 7px; cursor: pointer; display: inline-flex; align-items: center; gap: 5px;" title="Resend Invitation Email">
                                        <i class="fa-solid fa-paper-plane"></i> Resend
                                    </button>
                                </form>
                                <form action="{{ route('admin.admins.invitations.revoke', $invite->id) }}" method="POST" style="margin: 0; display: inline;" onsubmit="return confirm('Revoke invitation for {{ addslashes($invite->email) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-action" style="height: 32px; padding: 0 10px; font-size: 12px; background: rgba(239, 68, 68, 0.16); color: #fca5a5; border: 1px solid rgba(239, 68, 68, 0.35); border-radius: 7px; cursor: pointer;" title="Revoke Invitation">
                                        <i class="fa-solid fa-xmark"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<!-- Invite / Create New Admin Modal -->
<div id="create-admin-modal" class="rbac-modal-backdrop">
    <div class="rbac-modal-card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; border-bottom: 1px solid rgba(255,255,255,0.08); padding-bottom: 12px;">
            <h3 style="margin: 0; font-size: 18px; font-weight: 700; color: #fff; display: flex; align-items: center; gap: 9px;">
                <i class="fa-solid fa-user-plus" style="color: #60a5fa;"></i> Add Administrator
            </h3>
            <button type="button" onclick="closeCreateAdminModal()" style="background: transparent; border: none; color: #94a3b8; font-size: 22px; cursor: pointer; line-height: 1;">&times;</button>
        </div>

        <div class="modal-tab-bar">
            <button type="button" id="modal-tab-btn-invite" class="modal-tab-btn active" onclick="switchAdminModalTab('invite')">
                <i class="fa-solid fa-paper-plane"></i> Invite by Email
            </button>
            <button type="button" id="modal-tab-btn-direct" class="modal-tab-btn" onclick="switchAdminModalTab('direct')">
                <i class="fa-solid fa-user-check"></i> Create Directly
            </button>
        </div>

        <!-- Tab 1: Invite by Email -->
        <form id="modal-panel-invite" action="{{ route('admin.admins.invite') }}" method="POST">
            @csrf
            <input type="hidden" name="_modal_tab" value="invite">

            <div style="background: rgba(56, 189, 248, 0.08); border: 1px solid rgba(56, 189, 248, 0.25); border-radius: 10px; padding: 11px 14px; font-size: 12.5px; color: #bae6fd; margin-bottom: 16px;">
                <i class="fa-solid fa-circle-info" style="margin-right: 6px;"></i>
                Send a secure setup link to their email so they can confirm or customize their email address, fill in their name &amp; profile, and set their own password.
            </div>

            <div style="display: grid; grid-template-columns: 1.3fr 1fr; gap: 14px;">
                <div class="form-group">
                    <label class="form-label">Recipient Email Address</label>
                    <input type="email" name="email" class="form-control" value="{{ old('_modal_tab') === 'invite' ? old('email') : '' }}" required placeholder="new.admin@example.com">
                </div>
                <div class="form-group">
                    <label class="form-label">Admin Role Preset</label>
                    <select name="admin_role" id="invite-admin-role" class="form-control" style="background-color: #121824; color: #f3f4f6;" required>
                        @foreach($rolePresets as $key => $preset)
                            <option value="{{ $key }}" style="background-color: #121824; color: #f3f4f6;" {{ old('_modal_tab') === 'invite' && old('admin_role') === $key ? 'selected' : ($key === 'content_manager' && old('_modal_tab') !== 'invite' ? 'selected' : '') }}>{{ $preset['label'] }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Personal Note (Optional)</label>
                <input type="text" name="note" class="form-control" value="{{ old('note') }}" maxlength="500" placeholder="Optional welcome note included in the invitation email">
            </div>

            <div style="margin-top: 10px; margin-bottom: 18px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                    <label class="form-label" style="margin: 0;">Assigned Module Privileges</label>
                    <div style="display: flex; gap: 8px;">
                        <button type="button" onclick="toggleAllInvitePrivs(true)" class="btn btn-secondary" style="padding: 4px 10px; font-size: 11px;">Select All</button>
                        <button type="button" onclick="toggleAllInvitePrivs(false)" class="btn btn-secondary" style="padding: 4px 10px; font-size: 11px;">Clear All</button>
                    </div>
                </div>
                <div class="priv-grid">
                    @foreach($privileges as $pKey => $pMeta)
                        <label class="priv-check-card">
                            <input type="checkbox" name="admin_permissions[]" value="{{ $pKey }}" class="invite-priv-checkbox">
                            <div>
                                <div style="font-size: 12.5px; font-weight: 600; color: #f1f5f9;">
                                    <i class="fa-solid {{ $pMeta['icon'] }}" style="color: #60a5fa; margin-right: 4px;"></i>
                                    {{ $pMeta['label'] }}
                                </div>
                                <div style="font-size: 11px; color: #94a3b8; margin-top: 2px; line-height: 1.35;">{{ $pMeta['description'] }}</div>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px; border-top: 1px solid rgba(255,255,255,0.08); padding-top: 16px;">
                <button type="button" onclick="closeCreateAdminModal()" class="btn btn-secondary" style="height: 40px; padding: 0 18px;">Cancel</button>
                <button type="submit" class="btn btn-primary" style="height: 40px; padding: 0 22px; font-weight: 600;">
                    <i class="fa-solid fa-paper-plane"></i> Send Admin Invitation
                </button>
            </div>
        </form>

        <!-- Tab 2: Create Directly -->
        <form id="modal-panel-direct" action="{{ route('admin.admins.store') }}" method="POST" style="display: none;">
            @csrf
            <input type="hidden" name="_modal_tab" value="direct">

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                <div class="form-group">
                    <label class="form-label">First Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="e.g. Kwame">
                </div>
                <div class="form-group">
                    <label class="form-label">Last Name</label>
                    <input type="text" name="lname" class="form-control" value="{{ old('lname') }}" required placeholder="e.g. Mensah">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1.3fr 1fr; gap: 14px;">
                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" value="{{ old('_modal_tab') === 'direct' ? old('email') : '' }}" required placeholder="admin.member@legalsforum.com">
                </div>
                <div class="form-group">
                    <label class="form-label">Phone Number</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="+233...">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 14px;">
                <div class="form-group">
                    <label class="form-label">Country</label>
                    <input type="text" name="country" class="form-control" value="{{ old('country', 'Ghana') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Password (min 8 chars)</label>
                    <input type="password" name="password" class="form-control" required minlength="8">
                </div>
                <div class="form-group">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control" required minlength="8">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-top: 6px;">
                <div class="form-group">
                    <label class="form-label">Admin Role Preset</label>
                    <select name="admin_role" id="create-admin-role" class="form-control" style="background-color: #121824; color: #f3f4f6;" required>
                        @foreach($rolePresets as $key => $preset)
                            <option value="{{ $key }}" style="background-color: #121824; color: #f3f4f6;" {{ old('_modal_tab') === 'direct' && old('admin_role', 'content_manager') === $key ? 'selected' : ($key === 'content_manager' && old('_modal_tab') !== 'direct' ? 'selected' : '') }}>{{ $preset['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Initial Account Status</label>
                    <select name="admin_status" id="create-admin-status" class="form-control" style="background-color: #121824; color: #f3f4f6;" required>
                        <option value="active" style="background-color: #121824; color: #f3f4f6;" selected>Active (Immediate Portal Access)</option>
                        <option value="suspended" style="background-color: #121824; color: #f3f4f6;">Suspended (Temporarily Paused)</option>
                        <option value="blocked" style="background-color: #121824; color: #f3f4f6;">Blocked (Access Denied)</option>
                    </select>
                </div>
            </div>

            <div class="form-group" id="create-status-reason-wrap" style="display: none;">
                <label class="form-label">Suspension / Block Reason</label>
                <input type="text" name="status_reason" class="form-control" value="{{ old('status_reason') }}" placeholder="Optional reason displayed if the user tries to sign in">
            </div>

            <div style="margin-top: 10px; margin-bottom: 18px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                    <label class="form-label" style="margin: 0;">Assigned Module Privileges</label>
                    <div style="display: flex; gap: 8px;">
                        <button type="button" onclick="toggleAllCreatePrivs(true)" class="btn btn-secondary" style="padding: 4px 10px; font-size: 11px;">Select All</button>
                        <button type="button" onclick="toggleAllCreatePrivs(false)" class="btn btn-secondary" style="padding: 4px 10px; font-size: 11px;">Clear All</button>
                    </div>
                </div>
                <div class="priv-grid">
                    @foreach($privileges as $pKey => $pMeta)
                        <label class="priv-check-card">
                            <input type="checkbox" name="admin_permissions[]" value="{{ $pKey }}" class="create-priv-checkbox">
                            <div>
                                <div style="font-size: 12.5px; font-weight: 600; color: #f1f5f9;">
                                    <i class="fa-solid {{ $pMeta['icon'] }}" style="color: #60a5fa; margin-right: 4px;"></i>
                                    {{ $pMeta['label'] }}
                                </div>
                                <div style="font-size: 11px; color: #94a3b8; margin-top: 2px; line-height: 1.35;">{{ $pMeta['description'] }}</div>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px; border-top: 1px solid rgba(255,255,255,0.08); padding-top: 16px;">
                <button type="button" onclick="closeCreateAdminModal()" class="btn btn-secondary" style="height: 40px; padding: 0 18px;">Cancel</button>
                <button type="submit" class="btn btn-primary" style="height: 40px; padding: 0 22px; font-weight: 600;">
                    <i class="fa-solid fa-check"></i> Create Admin Account
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Suspend / Block Reason Modal -->
<div id="status-action-modal" class="rbac-modal-backdrop">
    <div class="rbac-modal-card" style="max-width: 460px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
            <h3 id="status-modal-title" style="margin: 0; font-size: 17px; font-weight: 700; color: #fff;">Update Account Status</h3>
            <button type="button" onclick="closeStatusModal()" style="background: transparent; border: none; color: #94a3b8; font-size: 20px; cursor: pointer;">&times;</button>
        </div>
        <p id="status-modal-desc" style="font-size: 13px; color: #94a3b8; margin-bottom: 14px;"></p>
        <form id="status-modal-form" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Reason (Optional)</label>
                <input type="text" name="status_reason" id="status-modal-reason" class="form-control" maxlength="255" placeholder="e.g. Policy review or role paused">
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 16px;">
                <button type="button" onclick="closeStatusModal()" class="btn btn-secondary" style="height: 38px; padding: 0 16px;">Cancel</button>
                <button type="submit" id="status-modal-submit" class="btn btn-primary" style="height: 38px; padding: 0 18px; border: none; font-weight: 600;">Confirm</button>
            </div>
        </form>
    </div>
</div>

<!-- View Assigned Privileges Modal -->
<div id="view-privileges-modal" class="rbac-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="priv-modal-title" onclick="if (event.target === this) closePrivilegesModal();">
    <div class="rbac-modal-card" style="max-width: 680px;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; border-bottom: 1px solid rgba(255,255,255,0.08); padding-bottom: 14px;">
            <div>
                <div style="display: flex; align-items: center; gap: 9px; flex-wrap: wrap;">
                    <h3 id="priv-modal-title" style="margin: 0; font-size: 17px; font-weight: 700; color: #fff;">Assigned Privileges</h3>
                    <span id="priv-modal-role" class="role-preset-pill"></span>
                    <span id="priv-modal-count" style="font-size: 11px; font-weight: 700; padding: 3px 9px; border-radius: 999px; background: rgba(16, 185, 129, 0.14); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3);"></span>
                </div>
                <div id="priv-modal-subtitle" style="font-size: 12.5px; color: #94a3b8; margin-top: 4px;"></div>
            </div>
            <button type="button" onclick="closePrivilegesModal()" style="background: transparent; border: none; color: #94a3b8; font-size: 22px; cursor: pointer; line-height: 1;" aria-label="Close modal">&times;</button>
        </div>

        <div id="priv-modal-list" class="priv-modal-list"></div>

        <div style="display: flex; justify-content: flex-end; gap: 10px; border-top: 1px solid rgba(255,255,255,0.08); padding-top: 16px; margin-top: 18px;">
            <a id="priv-modal-edit-link" href="#" class="btn btn-primary" style="height: 38px; padding: 0 16px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                <i class="fa-solid fa-sliders"></i> Edit Privileges
            </a>
            <button type="button" onclick="closePrivilegesModal()" class="btn btn-secondary" style="height: 38px; padding: 0 16px; font-size: 13px;">Close</button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const ROLE_PRESETS_MAP = @json(collect($rolePresets)->map(fn($p) => $p['permissions']));

    function switchAdminModalTab(tab) {
        const invitePanel = document.getElementById('modal-panel-invite');
        const directPanel = document.getElementById('modal-panel-direct');
        const inviteBtn = document.getElementById('modal-tab-btn-invite');
        const directBtn = document.getElementById('modal-tab-btn-direct');

        if (tab === 'direct') {
            invitePanel.style.display = 'none';
            directPanel.style.display = 'block';
            inviteBtn.classList.remove('active');
            directBtn.classList.add('active');
            applyPresetToCheckboxes(document.getElementById('create-admin-role').value, '.create-priv-checkbox');
        } else {
            directPanel.style.display = 'none';
            invitePanel.style.display = 'block';
            directBtn.classList.remove('active');
            inviteBtn.classList.add('active');
            applyPresetToCheckboxes(document.getElementById('invite-admin-role').value, '.invite-priv-checkbox');
        }
    }

    function openCreateAdminModal(tab = 'invite') {
        document.getElementById('create-admin-modal').style.display = 'flex';
        switchAdminModalTab(tab);
    }

    function closeCreateAdminModal() {
        document.getElementById('create-admin-modal').style.display = 'none';
    }

    function applyPresetToCheckboxes(presetKey, selector) {
        if (presetKey === 'custom') return;
        const perms = ROLE_PRESETS_MAP[presetKey] || [];
        document.querySelectorAll(selector).forEach(cb => {
            cb.checked = perms.includes(cb.value);
        });
    }

    function toggleAllCreatePrivs(state) {
        document.querySelectorAll('.create-priv-checkbox').forEach(cb => cb.checked = state);
        document.getElementById('create-admin-role').value = state ? 'administrator' : 'custom';
    }

    function toggleAllInvitePrivs(state) {
        document.querySelectorAll('.invite-priv-checkbox').forEach(cb => cb.checked = state);
        document.getElementById('invite-admin-role').value = state ? 'administrator' : 'custom';
    }

    function copyInviteLink(url, btn) {
        navigator.clipboard.writeText(url).then(function () {
            const label = btn.querySelector('span');
            if (label) {
                const orig = label.textContent;
                label.textContent = 'Copied!';
                setTimeout(() => label.textContent = orig, 1800);
            }
        });
    }

    function openStatusModal(actionUrl, actionLabel, targetName, accentHex) {
        const modal = document.getElementById('status-action-modal');
        const form = document.getElementById('status-modal-form');
        const title = document.getElementById('status-modal-title');
        const desc = document.getElementById('status-modal-desc');
        const submit = document.getElementById('status-modal-submit');
        const reasonInput = document.getElementById('status-modal-reason');

        form.action = actionUrl;
        title.textContent = `${actionLabel} Account`;
        desc.textContent = `Are you sure you want to ${actionLabel.toLowerCase()} "${targetName}"? They will immediately lose portal sign-in access until reactivated.`;
        submit.textContent = `Confirm ${actionLabel}`;
        submit.style.background = accentHex;
        submit.style.color = actionLabel === 'Suspend' ? '#0f172a' : '#fff';
        reasonInput.value = '';
        modal.style.display = 'flex';
    }

    function closeStatusModal() {
        document.getElementById('status-action-modal').style.display = 'none';
    }

    const TOTAL_AVAILABLE_PRIVILEGES = {{ count($privileges) }};

    function openPrivilegesModal(btn) {
        const modal = document.getElementById('view-privileges-modal');
        const titleEl = document.getElementById('priv-modal-title');
        const subtitleEl = document.getElementById('priv-modal-subtitle');
        const roleEl = document.getElementById('priv-modal-role');
        const countEl = document.getElementById('priv-modal-count');
        const listEl = document.getElementById('priv-modal-list');
        const editLink = document.getElementById('priv-modal-edit-link');
        if (!modal || !listEl) return;

        const adminName = btn.getAttribute('data-admin-name') || 'Administrator';
        const adminEmail = btn.getAttribute('data-admin-email') || '';
        const adminRole = btn.getAttribute('data-admin-role') || 'Administrator';
        const editUrl = btn.getAttribute('data-edit-url') || '#';

        let items = [];
        try {
            items = JSON.parse(btn.getAttribute('data-privileges') || '[]');
        } catch (e) {
            items = [];
        }

        if (titleEl) titleEl.textContent = adminName;
        if (subtitleEl) subtitleEl.textContent = adminEmail;
        if (roleEl) roleEl.textContent = adminRole;
        if (countEl) countEl.textContent = `${items.length} of ${TOTAL_AVAILABLE_PRIVILEGES} modules`;
        if (editLink) editLink.setAttribute('href', editUrl);

        listEl.innerHTML = '';
        items.forEach(function (item) {
            const card = document.createElement('div');
            card.className = 'priv-modal-item';

            const iconWrap = document.createElement('span');
            iconWrap.className = 'priv-modal-icon';
            const icon = document.createElement('i');
            icon.className = 'fa-solid ' + (item.icon || 'fa-shield-halved');
            iconWrap.appendChild(icon);

            const body = document.createElement('div');
            const title = document.createElement('div');
            title.className = 'priv-modal-item-title';
            title.textContent = item.label || item.key || '';
            body.appendChild(title);

            if (item.description) {
                const desc = document.createElement('div');
                desc.className = 'priv-modal-item-desc';
                desc.textContent = item.description;
                body.appendChild(desc);
            }

            card.appendChild(iconWrap);
            card.appendChild(body);
            listEl.appendChild(card);
        });

        modal.style.display = 'flex';
    }

    function closePrivilegesModal() {
        const modal = document.getElementById('view-privileges-modal');
        if (modal) {
            modal.style.display = 'none';
        }
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closePrivilegesModal();
        }
    });

    function wirePresetSync(selectId, checkboxSelector) {
        const roleSelect = document.getElementById(selectId);
        if (!roleSelect) return;

        roleSelect.addEventListener('change', function () {
            applyPresetToCheckboxes(this.value, checkboxSelector);
        });

        document.querySelectorAll(checkboxSelector).forEach(cb => {
            cb.addEventListener('change', function () {
                if (roleSelect.value !== 'custom') {
                    const expected = ROLE_PRESETS_MAP[roleSelect.value] || [];
                    const checked = Array.from(document.querySelectorAll(checkboxSelector + ':checked')).map(c => c.value);
                    const same = expected.length === checked.length && expected.every(v => checked.includes(v));
                    if (!same) {
                        roleSelect.value = 'custom';
                    }
                }
            });
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        wirePresetSync('invite-admin-role', '.invite-priv-checkbox');
        wirePresetSync('create-admin-role', '.create-priv-checkbox');

        const statusSelect = document.getElementById('create-admin-status');
        const reasonWrap = document.getElementById('create-status-reason-wrap');
        if (statusSelect && reasonWrap) {
            statusSelect.addEventListener('change', function () {
                reasonWrap.style.display = this.value === 'active' ? 'none' : 'block';
            });
        }

        @if($errors->any())
            openCreateAdminModal(@json(old('_modal_tab', 'invite')));
        @endif
    });
</script>
@endsection
