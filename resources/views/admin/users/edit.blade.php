@extends('layouts.admin')

@section('title', 'Edit User')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Edit User: {{ $user->name }} {{ $user->lname }}</h1>
        <p class="page-subtitle">Update user profile information, role, and subscription status.</p>
    </div>
    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i> Back to List
    </a>
</div>

@if(!$user->hasVerifiedEmail())
<div class="card-table" style="max-width: 800px; padding: 16px 24px; margin-bottom: 20px; border-left: 4px solid #10b981; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;">
    <div style="display: flex; align-items: center; gap: 12px;">
        <span style="width: 38px; height: 38px; border-radius: 10px; background: rgba(16, 185, 129, 0.15); color: #34d399; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <i class="fa-solid fa-envelope-open-text"></i>
        </span>
        <div>
            <div style="font-size: 14px; font-weight: 700; color: #f8fafc;">Unconfirmed Email Address</div>
            <div style="font-size: 12.5px; color: #94a3b8;">This account ({{ $user->email }}) has not confirmed their verification link yet.</div>
        </div>
    </div>
    <form action="{{ route('admin.users.resend-verification', $user->id) }}" method="POST" style="margin: 0;">
        @csrf
        <button type="submit" class="btn btn-primary" style="background: #0f766e; border-color: #0f766e; padding: 9px 16px; font-size: 13px;">
            <i class="fa-solid fa-paper-plane"></i> Resend Confirmation Link
        </button>
    </form>
</div>
@endif

<div class="card-table" style="max-width: 800px; padding: 32px;">
    <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
            <div class="form-group">
                <label for="name" class="form-label">First Name</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                @error('name') <small style="color: var(--danger-color);">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label for="lname" class="form-label">Last Name</label>
                <input type="text" id="lname" name="lname" class="form-control" value="{{ old('lname', $user->lname) }}" required>
                @error('lname') <small style="color: var(--danger-color);">{{ $message }}</small> @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="email" class="form-label">Email Address</label>
            <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
            @error('email') <small style="color: var(--danger-color);">{{ $message }}</small> @enderror
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
            <div class="form-group">
                <label for="phone" class="form-label">Phone Number</label>
                <input type="text" id="phone" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                @error('phone') <small style="color: var(--danger-color);">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label for="country" class="form-label">Country</label>
                <input type="text" id="country" name="country" class="form-control" value="{{ old('country', $user->country) }}">
                @error('country') <small style="color: var(--danger-color);">{{ $message }}</small> @enderror
            </div>
        </div>

        @if(strtolower((string) $user->user_type) === 'student' || $user->institution || $user->id_card_no || $user->year_of_completion)
        <div class="form-group">
            <label for="institution" class="form-label">Institution (School)</label>
            <input type="text" id="institution" name="institution" class="form-control" value="{{ old('institution', $user->institution) }}" maxlength="255">
            @error('institution') <small style="color: var(--danger-color);">{{ $message }}</small> @enderror
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
            <div class="form-group">
                <label for="id_card_no" class="form-label">ID Card No.</label>
                <input type="text" id="id_card_no" name="id_card_no" class="form-control" value="{{ old('id_card_no', $user->id_card_no) }}" maxlength="100">
                @error('id_card_no') <small style="color: var(--danger-color);">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label for="year_of_completion" class="form-label">Year of Completion</label>
                <input type="text" id="year_of_completion" name="year_of_completion" class="form-control" value="{{ old('year_of_completion', $user->year_of_completion) }}" maxlength="20">
                @error('year_of_completion') <small style="color: var(--danger-color);">{{ $message }}</small> @enderror
            </div>
        </div>
        @endif

        <div style="display: grid; grid-template-columns: 1fr; gap: 24px; margin-bottom: 24px;">
            <div class="form-group">
                <label for="role_id" class="form-label">Role</label>
                <select id="role_id" name="role_id" class="form-control">
                    <option value="2" {{ old('role_id', $user->role_id) != 1 ? 'selected' : '' }}>Regular User</option>
                    <option value="1" {{ old('role_id', $user->role_id) == 1 ? 'selected' : '' }}>Administrator</option>
                </select>
                @error('role_id') <small style="color: var(--danger-color);">{{ $message }}</small> @enderror
            </div>
        </div>

        <!-- Subscription Section -->
        <div style="border-top: 1px solid var(--border-color); padding-top: 24px; margin-top: 24px; margin-bottom: 24px;">
            <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 16px; color: #fff;">Subscription Settings</h3>
            
            <div class="form-group" style="display: flex; align-items: center; gap: 12px;">
                <input type="checkbox" id="check_subscription" name="check_subscription" value="1" {{ old('check_subscription', $user->check_subscription) ? 'checked' : '' }} style="width: 18px; height: 18px; cursor: pointer;">
                <label for="check_subscription" class="form-label" style="margin-bottom: 0; cursor: pointer; color: var(--text-primary);">Enable Active Subscription</label>
            </div>

            <div class="form-group">
                <label for="subscription_id" class="form-label">Subscription Plan</label>
                <select id="subscription_id" name="subscription_id" class="form-control">
                    <option value="">-- No Plan Assigned --</option>
                    @if(isset($subscriptions))
                        @foreach($subscriptions as $sub)
                            <option value="{{ $sub->id }}" {{ old('subscription_id', $user->subscription_id) == $sub->id ? 'selected' : '' }}>
                                [{{ $sub->display_role }}] {{ $sub->type }} ({{ $sub->currency }} {{ number_format($sub->price, 2) }} &bull; {{ $sub->duration }} days)
                            </option>
                        @endforeach
                    @endif
                </select>
                @error('subscription_id') <small style="color: var(--danger-color);">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label for="subscription_expiry" class="form-label">Subscription Expiration Date</label>
                <input type="date" id="subscription_expiry" name="subscription_expiry" class="form-control" value="{{ old('subscription_expiry', $user->subscription_expiry ? \Carbon\Carbon::parse($user->subscription_expiry)->format('Y-m-d') : '') }}">
                @error('subscription_expiry') <small style="color: var(--danger-color);">{{ $message }}</small> @enderror
            </div>
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 14px;">
            <i class="fa-solid fa-floppy-disk"></i> Save User Changes
        </button>
    </form>
</div>
@endsection
