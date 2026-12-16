@extends('layouts.admin')

@section('title', 'Edit Admin Privileges')

@section('styles')
<style>
    .priv-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        gap: 12px;
    }
    .priv-check-card {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 12px 14px;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.1);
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
</style>
@endsection

@section('content')
<div class="page-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
    <div>
        <h1 class="page-title">Edit Admin: {{ $admin->name }} {{ $admin->lname }}</h1>
        <p class="page-subtitle">Configure role preset, granular module privileges, and account status for {{ $admin->email }}.</p>
    </div>
    <a href="{{ route('admin.admins.index') }}" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i> Back to Admins
    </a>
</div>

<div class="card-table" style="max-width: 920px; padding: 30px;">
    <form action="{{ route('admin.admins.update', $admin->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label class="form-label">First Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $admin->name) }}" required>
                @error('name') <small style="color: var(--danger-color);">{{ $message }}</small> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Last Name</label>
                <input type="text" name="lname" class="form-control" value="{{ old('lname', $admin->lname) }}" required>
                @error('lname') <small style="color: var(--danger-color);">{{ $message }}</small> @enderror
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1.4fr 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $admin->email) }}" required>
                @error('email') <small style="color: var(--danger-color);">{{ $message }}</small> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Phone Number</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone', $admin->phone) }}">
                @error('phone') <small style="color: var(--danger-color);">{{ $message }}</small> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Country</label>
                <input type="text" name="country" class="form-control" value="{{ old('country', $admin->country) }}">
                @error('country') <small style="color: var(--danger-color);">{{ $message }}</small> @enderror
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label class="form-label">New Password (leave blank to keep current)</label>
                <input type="password" name="password" class="form-control" minlength="8" autocomplete="new-password">
                @error('password') <small style="color: var(--danger-color);">{{ $message }}</small> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Confirm New Password</label>
                <input type="password" name="password_confirmation" class="form-control" minlength="8" autocomplete="new-password">
            </div>
        </div>

        <hr style="border-color: var(--border-color); margin: 22px 0;">

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label class="form-label">Admin Role Preset</label>
                @php
                    $selectedRole = old('admin_role', $admin->admin_role ?: 'administrator');
                @endphp
                <select name="admin_role" id="edit-admin-role" class="form-control" style="background-color: #121824; color: #f3f4f6;" required>
                    @foreach($rolePresets as $key => $preset)
                        <option value="{{ $key }}" style="background-color: #121824; color: #f3f4f6;" {{ $selectedRole === $key ? 'selected' : '' }}>{{ $preset['label'] }}</option>
                    @endforeach
                </select>
                @error('admin_role') <small style="color: var(--danger-color);">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Account Status</label>
                @php
                    $selectedStatus = old('admin_status', $admin->admin_status ?: 'active');
                @endphp
                <select name="admin_status" id="edit-admin-status" class="form-control" style="background-color: #121824; color: #f3f4f6;" required>
                    <option value="active" style="background-color: #121824; color: #f3f4f6;" {{ $selectedStatus === 'active' ? 'selected' : '' }}>Active (Portal Access Allowed)</option>
                    <option value="suspended" style="background-color: #121824; color: #f3f4f6;" {{ $selectedStatus === 'suspended' ? 'selected' : '' }}>Suspended (Temporarily Paused)</option>
                    <option value="blocked" style="background-color: #121824; color: #f3f4f6;" {{ $selectedStatus === 'blocked' ? 'selected' : '' }}>Blocked (Access Denied)</option>
                </select>
                @error('admin_status') <small style="color: var(--danger-color);">{{ $message }}</small> @enderror
            </div>
        </div>

        <div class="form-group" id="edit-status-reason-wrap" style="{{ $selectedStatus === 'active' ? 'display:none;' : '' }}">
            <label class="form-label">Suspension / Block Reason</label>
            <input type="text" name="status_reason" class="form-control" value="{{ old('status_reason', $admin->status_reason) }}" placeholder="Optional note explaining why access is suspended or blocked">
            @error('status_reason') <small style="color: var(--danger-color);">{{ $message }}</small> @enderror
        </div>

        <div style="margin: 22px 0;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; flex-wrap: wrap; gap: 10px;">
                <div>
                    <label class="form-label" style="margin: 0;">Module Privileges</label>
                    <div style="font-size: 12px; color: var(--text-secondary); margin-top: 2px;">Select exactly which sections of the Admin Portal this administrator can access.</div>
                </div>
                <div style="display: flex; gap: 8px;">
                    <button type="button" onclick="toggleAllEditPrivs(true)" class="btn btn-secondary" style="padding: 5px 12px; font-size: 12px;">Select All</button>
                    <button type="button" onclick="toggleAllEditPrivs(false)" class="btn btn-secondary" style="padding: 5px 12px; font-size: 12px;">Clear All</button>
                </div>
            </div>

            @php
                $currentPerms = old('admin_permissions', $admin->getEffectiveAdminPermissions());
            @endphp
            <div class="priv-grid">
                @foreach($privileges as $pKey => $pMeta)
                    <label class="priv-check-card">
                        <input type="checkbox" name="admin_permissions[]" value="{{ $pKey }}" class="edit-priv-checkbox" {{ in_array($pKey, $currentPerms, true) ? 'checked' : '' }}>
                        <div>
                            <div style="font-size: 13px; font-weight: 600; color: #f8fafc;">
                                <i class="fa-solid {{ $pMeta['icon'] }}" style="color: #60a5fa; margin-right: 4px;"></i>
                                {{ $pMeta['label'] }}
                            </div>
                            <div style="font-size: 11.5px; color: #94a3b8; margin-top: 3px; line-height: 1.4;">{{ $pMeta['description'] }}</div>
                        </div>
                    </label>
                @endforeach
            </div>
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 14px; font-weight: 600;">
            <i class="fa-solid fa-floppy-disk"></i> Save Admin Roles &amp; Privileges
        </button>
    </form>
</div>
@endsection

@section('scripts')
<script>
    const EDIT_ROLE_PRESETS = @json(collect($rolePresets)->map(fn($p) => $p['permissions']));

    function toggleAllEditPrivs(state) {
        document.querySelectorAll('.edit-priv-checkbox').forEach(cb => cb.checked = state);
        document.getElementById('edit-admin-role').value = state ? 'administrator' : 'custom';
    }

    document.addEventListener('DOMContentLoaded', function () {
        const roleSelect = document.getElementById('edit-admin-role');
        const statusSelect = document.getElementById('edit-admin-status');
        const reasonWrap = document.getElementById('edit-status-reason-wrap');

        if (roleSelect) {
            roleSelect.addEventListener('change', function () {
                if (this.value === 'custom') return;
                const perms = EDIT_ROLE_PRESETS[this.value] || [];
                document.querySelectorAll('.edit-priv-checkbox').forEach(cb => {
                    cb.checked = perms.includes(cb.value);
                });
            });
        }

        document.querySelectorAll('.edit-priv-checkbox').forEach(cb => {
            cb.addEventListener('change', function () {
                if (roleSelect && roleSelect.value !== 'custom') {
                    const expected = EDIT_ROLE_PRESETS[roleSelect.value] || [];
                    const checked = Array.from(document.querySelectorAll('.edit-priv-checkbox:checked')).map(c => c.value);
                    const same = expected.length === checked.length && expected.every(v => checked.includes(v));
                    if (!same) {
                        roleSelect.value = 'custom';
                    }
                }
            });
        });

        if (statusSelect && reasonWrap) {
            statusSelect.addEventListener('change', function () {
                reasonWrap.style.display = this.value === 'active' ? 'none' : 'block';
            });
        }
    });
</script>
@endsection
