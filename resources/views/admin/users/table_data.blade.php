<table class="custom-table">
    <thead>
        <tr>
            <th style="width: 40px; text-align: center;"><input type="checkbox" id="select-all-users" style="width: 16px; height: 16px; cursor: pointer; vertical-align: middle;"></th>
            <th>Name</th>
            <th>Email</th>
            <th>Subscription Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($users as $user)
            @php
                $isPaidAccountHolder = $user->isPaidAccountHolder();
                $isTeamOwner = $user->isTeamOwner();
                $isTeamMember = $user->isTeamMember();
                $teamOwner = $isTeamMember ? $user->getTeamOwner() : null;
                $acceptedMembers = $isTeamOwner ? $user->teamMembers->where('status', 'accepted') : collect();
                $hasCollaborators = $isTeamOwner && $acceptedMembers->count() > 0;
                $migrationDiff = $user->getDataMigrationDiff();
                $migrationDiffJson = null;
                $nameChanged = false;
                $prevFullName = '';
                $phoneDiff = null;
                $countryDiff = null;
                if ($migrationDiff) {
                    $fieldMap = $migrationDiff['field_map'];
                    $firstDiff = $fieldMap['name'] ?? null;
                    $lastDiff = $fieldMap['lname'] ?? null;
                    if (($firstDiff && in_array($firstDiff['status'], ['changed', 'removed'], true))
                        || ($lastDiff && in_array($lastDiff['status'], ['changed', 'removed'], true))) {
                        $nameChanged = true;
                        $prevFullName = trim(($firstDiff['previous'] ?? '') . ' ' . ($lastDiff['previous'] ?? ''));
                    }
                    $pDiff = $fieldMap['phone'] ?? null;
                    if ($pDiff && in_array($pDiff['status'], ['changed', 'removed'], true)) {
                        $phoneDiff = $pDiff;
                    }
                    $cDiff = $fieldMap['country'] ?? null;
                    if ($cDiff && in_array($cDiff['status'], ['changed', 'removed'], true)) {
                        $countryDiff = $cDiff;
                    }
                    $migrationDiffJson = json_encode([
                        'user_name' => trim($user->name . ' ' . $user->lname),
                        'email' => $user->email,
                        'migrated_at' => $user->reclaimed_at ? \Carbon\Carbon::parse($user->reclaimed_at)->format('M d, Y · g:i A') : null,
                        'original_created_at' => $user->created_at ? \Carbon\Carbon::parse($user->created_at)->format('M d, Y · g:i A') : null,
                        'changed_count' => $migrationDiff['changed_count'],
                        'added_count' => $migrationDiff['added_count'],
                        'matched_count' => $migrationDiff['matched_count'],
                        'fields' => $migrationDiff['fields'],
                    ]);
                }
            @endphp
            <tr class="{{ $isTeamMember ? 'is-collaborator-row' : '' }}">
                <td style="text-align: center; vertical-align: middle;">
                    @if($user->isSuperAdmin() || $user->id === auth()->id())
                        <i class="fa-solid fa-crown" title="Main Super Admin Protected" style="opacity: 0.85; color: #fbbf24;"></i>
                    @elseif(!$user->isAdmin() || auth()->user()->isSuperAdmin())
                        <input type="checkbox" class="user-checkbox" value="{{ $user->id }}" style="width: 16px; height: 16px; cursor: pointer; vertical-align: middle;">
                    @else
                        <i class="fa-solid fa-user-shield" title="Admin Account Protected" style="opacity: 0.6; color: #60a5fa;"></i>
                    @endif
                </td>
                <td>
                    <div style="font-weight: 600; color: #fff; font-size: 14px; margin-bottom: 4px; display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                        <span>{{ $user->name }} {{ $user->lname }}</span>

                        @if($isPaidAccountHolder)
                            <span class="badge" style="font-size: 10.5px; padding: 2px 7px; border-radius: 4px; background: rgba(15, 118, 110, 0.15); color: #10b981; border: 1px solid rgba(15, 118, 110, 0.35); display: inline-flex; align-items: center; gap: 4px; font-weight: 600;" title="Primary Subscriber / Team Account Holder">
                                <i class="fa-solid fa-crown" style="font-size: 9.5px;"></i> Account Holder
                            </span>
                        @endif
                        @if($isTeamOwner && $hasCollaborators)
                            <button type="button" class="btn-toggle-team-drawer" onclick="toggleTeamDrawer({{ $user->id }})" title="Toggle collaborators list under {{ $user->name }}" style="background: rgba(16, 185, 129, 0.12); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3); font-size: 10.5px; font-weight: 600; padding: 2px 8px; border-radius: 4px; cursor: pointer; display: inline-flex; align-items: center; gap: 4px;">
                                <i class="fa-solid fa-users" style="font-size: 9.5px;"></i>
                                <span>{{ $acceptedMembers->count() }} Collaborator{{ $acceptedMembers->count() === 1 ? '' : 's' }}</span>
                                <i class="fa-solid fa-chevron-down" id="chevron-drawer-{{ $user->id }}" style="font-size: 8.5px; transition: transform 0.2s;"></i>
                            </button>
                        @endif
                        @if(!$isPaidAccountHolder && $isTeamMember && $teamOwner)
                            <span class="badge" style="font-size: 10.5px; padding: 2px 7px; border-radius: 4px; background: rgba(56, 189, 248, 0.12); color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.3); display: inline-flex; align-items: center; gap: 4px; font-weight: 600;" title="Collaborator on {{ $teamOwner->name }}'s Team Subscription">
                                <i class="fa-solid fa-user-group" style="font-size: 9.5px;"></i> Collaborator
                            </span>
                        @endif
                    </div>

                    @if($nameChanged && $prevFullName !== '')
                        <div style="font-size: 11px; color: #fbbf24; margin-bottom: 4px; display: flex; align-items: center; gap: 5px; flex-wrap: wrap;" title="Previous full name in Data before registration">
                            <i class="fa-solid fa-clock-rotate-left" style="font-size: 9.5px;"></i>
                            <span>Was (Data): <del style="opacity: 0.9;">{{ $prevFullName }}</del></span>
                        </div>
                    @endif

                    <div style="display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                        @if($user->isSuperAdmin())
                            <span class="badge" style="font-size: 11px; padding: 2px 8px; border-radius: 4px; background: rgba(245, 158, 11, 0.18); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.45); display: inline-flex; align-items: center; gap: 4px; font-weight: 700;">
                                <i class="fa-solid fa-crown" style="font-size: 10px;"></i> Super Admin
                            </span>
                        @elseif($user->isAdmin())
                            <span class="badge badge-accent" style="font-size: 11px; padding: 2px 8px; border-radius: 4px; display: inline-flex; align-items: center; gap: 4px;">
                                <i class="fa-solid fa-shield-halved" style="font-size: 10px;"></i> {{ $user->getAdminRoleLabel() }}
                            </span>
                        @elseif($user->user_type === 'student')
                            <span class="badge" style="font-size: 11px; padding: 2px 8px; border-radius: 4px; background: rgba(59, 130, 246, 0.15); color: #60a5fa; border: 1px solid rgba(59, 130, 246, 0.3); display: inline-flex; align-items: center; gap: 4px;">
                                <i class="fa-solid fa-graduation-cap" style="font-size: 10px;"></i> Student
                            </span>
                        @elseif($user->user_type === 'lawyer')
                            <span class="badge" style="font-size: 11px; padding: 2px 8px; border-radius: 4px; background: rgba(15, 118, 110, 0.15); color: #10b981; border: 1px solid rgba(15, 118, 110, 0.3); display: inline-flex; align-items: center; gap: 4px;">
                                <i class="fa-solid fa-gavel" style="font-size: 10px;"></i> Lawyer
                            </span>
                        @elseif($user->user_type === 'researcher')
                            <span class="badge" style="font-size: 11px; padding: 2px 8px; border-radius: 4px; background: rgba(139, 92, 246, 0.15); color: #c084fc; border: 1px solid rgba(139, 92, 246, 0.3); display: inline-flex; align-items: center; gap: 4px;">
                                <i class="fa-solid fa-microscope" style="font-size: 10px;"></i> Researcher
                            </span>
                        @else
                            <span class="badge" style="font-size: 11px; padding: 2px 8px; border-radius: 4px; background: rgba(239, 68, 68, 0.12); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.25); display: inline-flex; align-items: center; gap: 4px;">
                                <i class="fa-solid fa-triangle-exclamation" style="font-size: 10px;"></i> Legacy (No Role)
                            </span>
                        @endif

                        @if($user->isMigratedFromData())
                            <span class="badge" title="Migrated from Data to All Users upon registration on {{ \Carbon\Carbon::parse($user->reclaimed_at)->format('M d, Y g:i A') }}" style="font-size: 11px; padding: 2px 8px; border-radius: 4px; background: rgba(16, 185, 129, 0.16); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.35); display: inline-flex; align-items: center; gap: 4px; font-weight: 600;">
                                <i class="fa-solid fa-arrow-right-arrow-left" style="font-size: 10px;"></i> Migrated from Data
                            </span>
                        @elseif($user->reclaimed_at)
                            <span class="badge" title="Re-registered on {{ \Carbon\Carbon::parse($user->reclaimed_at)->format('M d, Y g:i A') }}" style="font-size: 11px; padding: 2px 8px; border-radius: 4px; background: rgba(16, 185, 129, 0.16); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.35); display: inline-flex; align-items: center; gap: 4px; font-weight: 600;">
                                <i class="fa-solid fa-rotate" style="font-size: 10px;"></i> Re-registered
                            </span>
                        @endif

                        @if($migrationDiff && $migrationDiffJson)
                            @if($migrationDiff['has_changes'])
                                <button type="button"
                                    class="badge"
                                    data-diff="{{ $migrationDiffJson }}"
                                    onclick="openDataMigrationDiffModal(this)"
                                    title="Compare previous Data details against new registration details"
                                    style="font-size: 11px; padding: 2px 8px; border-radius: 4px; background: rgba(245, 158, 11, 0.18); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.42); display: inline-flex; align-items: center; gap: 4px; font-weight: 600; cursor: pointer;">
                                    <i class="fa-solid fa-code-compare" style="font-size: 10px;"></i>
                                    {{ $migrationDiff['changed_count'] }} Detail{{ $migrationDiff['changed_count'] === 1 ? '' : 's' }} Changed &middot; View Diff
                                </button>
                            @else
                                <button type="button"
                                    class="badge"
                                    data-diff="{{ $migrationDiffJson }}"
                                    onclick="openDataMigrationDiffModal(this)"
                                    title="All previous Data details matched on registration — click to inspect"
                                    style="font-size: 11px; padding: 2px 8px; border-radius: 4px; background: rgba(16, 185, 129, 0.14); color: #6ee7b7; border: 1px solid rgba(16, 185, 129, 0.35); display: inline-flex; align-items: center; gap: 4px; font-weight: 600; cursor: pointer;">
                                    <i class="fa-solid fa-check-double" style="font-size: 10px;"></i>
                                    Details Matched &middot; View
                                </button>
                            @endif
                        @endif

                        @if($user->isBlocked())
                            <span class="badge" title="{{ $user->status_reason ?: 'Blocked by Super Admin' }}" style="font-size: 11px; padding: 2px 8px; border-radius: 4px; background: rgba(239, 68, 68, 0.16); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.35); display: inline-flex; align-items: center; gap: 4px; font-weight: 600;">
                                <i class="fa-solid fa-ban" style="font-size: 10px;"></i> Blocked
                            </span>
                        @elseif($user->isSuspended())
                            <span class="badge" title="{{ $user->status_reason ?: 'Suspended by Super Admin' }}" style="font-size: 11px; padding: 2px 8px; border-radius: 4px; background: rgba(245, 158, 11, 0.16); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.35); display: inline-flex; align-items: center; gap: 4px; font-weight: 600;">
                                <i class="fa-solid fa-pause" style="font-size: 10px;"></i> Suspended
                            </span>
                        @endif

                        @php
                            $demo = $user->getDemoDurationInfo();
                        @endphp
                        @if($demo)
                            @if($demo['is_active'])
                                <span class="badge" title="Demo Active: {{ $demo['days_done'] }} of {{ $demo['total_days'] }} days completed ({{ $demo['remaining'] }} day(s) remaining){{ $demo['extended'] ? ' [Extension Granted]' : '' }}" style="font-size: 11px; padding: 2px 8px; border-radius: 4px; background: rgba(16, 185, 129, 0.15); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.35); display: inline-flex; align-items: center; gap: 4px; font-weight: 600;">
                                    <i class="fa-regular fa-clock" style="font-size: 10px;"></i> Demo: {{ $demo['days_done'] }}/{{ $demo['total_days'] }} days
                                </span>
                            @elseif($demo['is_expired'])
                                <span class="badge" title="Demo Expired: Completed {{ $demo['days_done'] }} of {{ $demo['total_days'] }} total days{{ $demo['extended'] ? ' (including extension)' : '' }}" style="font-size: 11px; padding: 2px 8px; border-radius: 4px; background: rgba(239, 68, 68, 0.12); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.25); display: inline-flex; align-items: center; gap: 4px; font-weight: 600;">
                                    <i class="fa-solid fa-hourglass-end" style="font-size: 10px;"></i> Demo: {{ $demo['days_done'] }}/{{ $demo['total_days'] }} days (Expired)
                                </span>
                            @else
                                <span class="badge" title="Demo not started (Total allowance: {{ $demo['total_days'] }} days)" style="font-size: 11px; padding: 2px 8px; border-radius: 4px; background: rgba(148, 163, 184, 0.1); color: #94a3b8; border: 1px solid rgba(148, 163, 184, 0.2); display: inline-flex; align-items: center; gap: 4px; font-weight: 500;">
                                    <i class="fa-regular fa-clock" style="font-size: 10px;"></i> Demo: 0/{{ $demo['total_days'] }} days
                                </span>
                            @endif

                            @if(auth()->check() && auth()->user()->isSuperAdmin())
                                <button type="button"
                                    onclick="openDemoDurationModal('{{ route('admin.users.demo-duration', $user->id) }}', '{{ addslashes(trim($user->name . ' ' . $user->lname)) }}', '{{ addslashes($user->email) }}', '{{ $demo['is_active'] ? $demo['remaining'] . ' day(s) left' : ($demo['is_expired'] ? 'Expired (' . $demo['label'] . ')' : 'Not started (' . $demo['label'] . ')') }}', {{ $demo['is_active'] ? 'true' : 'false' }})"
                                    title="Quick Increase / Update Demo Duration"
                                    aria-label="Quick Increase / Update Demo Duration"
                                    style="font-size: 10.5px; padding: 2px 7px; border-radius: 4px; background: rgba(59, 130, 246, 0.16); color: #93c5fd; border: 1px solid rgba(59, 130, 246, 0.35); cursor: pointer; display: inline-flex; align-items: center; gap: 4px; font-weight: 700;">
                                    <i class="fa-solid fa-plus" style="font-size: 9px;"></i> Days
                                </button>
                            @endif
                        @endif
                    </div>

                    @if($isTeamMember && $teamOwner)
                        <div class="collaborator-hierarchy-tag">
                            <i class="fa-solid fa-arrow-turn-up fa-rotate-90"></i>
                            <span>Under Account Holder: <a href="{{ route('admin.users.index', ['search' => $teamOwner->email]) }}" title="Filter and view {{ $teamOwner->name }} ({{ $teamOwner->email }})">{{ $teamOwner->name }} {{ $teamOwner->lname }}</a></span>
                        </div>
                    @endif
                </td>
                <td>
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <span style="font-weight: 500;">{{ $user->email }}</span>
                        <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
                            @if($user->phone && $user->phone !== 'N/A')
                                <span class="badge" style="width: fit-content; font-size: 11px; padding: 2px 8px; background: rgba(255,255,255,0.05); color: var(--text-secondary); border: 1px solid var(--border-color); border-radius: 4px; display: inline-flex; align-items: center; gap: 4px;">
                                    <i class="fa-solid fa-phone" style="font-size: 9px; opacity: 0.7;"></i>{{ $user->phone }}
                                </span>
                            @endif
                            <span class="badge" style="width: fit-content; font-size: 11px; padding: 2px 8px; background: rgba(16, 185, 129, 0.1); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.2); border-radius: 4px; display: inline-flex; align-items: center; gap: 4px;">
                                <i class="fa-solid fa-globe" style="font-size: 9px;"></i>{{ $user->country ?? 'Ghana' }}
                            </span>
                            @if($user->hasVerifiedEmail())
                                <span style="font-size: 11px; color: #34d399; display: inline-flex; align-items: center; gap: 4px; font-weight: 600;">
                                    <i class="fa-solid fa-circle-check"></i> Confirmed
                                </span>
                            @else
                                <span style="font-size: 11px; color: #10b981; display: inline-flex; align-items: center; gap: 4px; font-weight: 600;">
                                    <i class="fa-solid fa-clock"></i> Unconfirmed (Guest)
                                </span>
                            @endif
                        </div>
                        @if($phoneDiff || $countryDiff)
                            <div style="display: flex; flex-direction: column; gap: 2px; font-size: 11px; color: #fbbf24;">
                                @if($phoneDiff)
                                    <span><i class="fa-solid fa-code-compare" style="font-size: 9.5px;"></i> Data phone: <del style="opacity: 0.85;">{{ $phoneDiff['previous'] ?? 'Empty' }}</del> &rarr; {{ $phoneDiff['new'] ?? 'Cleared' }}</span>
                                @endif
                                @if($countryDiff)
                                    <span><i class="fa-solid fa-code-compare" style="font-size: 9.5px;"></i> Data country: <del style="opacity: 0.85;">{{ $countryDiff['previous'] ?? 'Empty' }}</del> &rarr; {{ $countryDiff['new'] ?? 'Cleared' }}</span>
                                @endif
                            </div>
                        @endif
                    </div>
                </td>
                <td>
                    @php
                        $subPlan = $user->getSubscriptionPlan();
                        $planName = $subPlan ? $subPlan->type : null;
                        $isActive = ($user->check_subscription && $user->subscription_expiry >= \Carbon\Carbon::today()) || $user->hasActiveSubscription();
                        
                        // Plan badge styling
                        $planBadgeStyle = 'background: rgba(59, 130, 246, 0.15); color: #60a5fa; border: 1px solid rgba(59, 130, 246, 0.3);';
                        $crownColor = '#60a5fa';
                        if ($planName) {
                            $lowerPlan = strtolower($planName);
                            if (strpos($lowerPlan, 'starter') !== false) {
                                $planBadgeStyle = 'background: rgba(16, 185, 129, 0.15); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.35);';
                                $crownColor = '#10b981';
                            } elseif (strpos($lowerPlan, 'essential') !== false) {
                                $planBadgeStyle = 'background: rgba(56, 189, 248, 0.15); color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.35);';
                                $crownColor = '#38bdf8';
                            } elseif (strpos($lowerPlan, 'premium') !== false) {
                                $planBadgeStyle = 'background: rgba(168, 85, 247, 0.15); color: #c084fc; border: 1px solid rgba(168, 85, 247, 0.35);';
                                $crownColor = '#c084fc';
                            } elseif (strpos($lowerPlan, 'unlimited') !== false) {
                                $planBadgeStyle = 'background: rgba(15, 118, 110, 0.15); color: #10b981; border: 1px solid rgba(15, 118, 110, 0.35);';
                                $crownColor = '#10b981';
                            }
                        }
                    @endphp

                    @if($isActive)
                        <div style="display: flex; flex-direction: column; gap: 4px;">
                            <div style="display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                                <span class="badge badge-success" style="width: fit-content;">Active</span>
                                @if($planName)
                                    <span class="badge" style="font-size: 11px; padding: 2px 8px; border-radius: 4px; {{ $planBadgeStyle }} display: inline-flex; align-items: center; gap: 4px; font-weight: 600;">
                                        <i class="fa-solid fa-crown" style="font-size: 10px; color: {{ $crownColor }};"></i> {{ $planName }}
                                    </span>
                                @endif
                            </div>

                            @if($isTeamMember && $teamOwner)
                                <div style="font-size: 11px; color: var(--text-secondary); line-height: 1.35; margin-top: 2px;">
                                    <div style="color: #38bdf8; font-weight: 600; display: inline-flex; align-items: center; gap: 4px;">
                                        <i class="fa-solid fa-user-group" style="font-size: 9.5px;"></i> Team Seat (via {{ $teamOwner->name }})
                                    </div>
                                    @if($teamOwner->subscription_expiry)
                                        <div style="color: #64748b;">Expires: {{ \Carbon\Carbon::parse($teamOwner->subscription_expiry)->format('M d, Y') }}</div>
                                    @endif
                                </div>
                            @elseif($isPaidAccountHolder)
                                @php
                                    $maxSeats = $subPlan ? (int) $subPlan->max_users : 1;
                                    $usedSeats = $acceptedMembers->count() + 1;
                                @endphp
                                <div style="font-size: 11px; color: var(--text-secondary); line-height: 1.35; margin-top: 2px;">
                                    <div style="color: #10b981; font-weight: 600; display: inline-flex; align-items: center; gap: 4px;">
                                        <i class="fa-solid fa-crown" style="font-size: 9.5px;"></i> Primary Account ({{ $usedSeats }}/{{ $maxSeats }} Seats)
                                    </div>
                                    @if($user->subscription_expiry)
                                        <div style="color: #64748b;">Expires: {{ \Carbon\Carbon::parse($user->subscription_expiry)->format('M d, Y') }}</div>
                                    @endif
                                </div>
                            @else
                                @if($user->subscription_expiry)
                                    <small style="font-size: 11px; color: var(--text-secondary);">Expires: {{ \Carbon\Carbon::parse($user->subscription_expiry)->format('M d, Y') }}</small>
                                @endif
                            @endif
                        </div>
                    @else
                        <div style="display: flex; flex-direction: column; gap: 4px;">
                            <div style="display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                                <span class="badge badge-danger">Inactive</span>
                                @if($planName)
                                    <span class="badge" title="Past Plan: {{ $planName }}" style="font-size: 11px; padding: 2px 7px; border-radius: 4px; background: rgba(255, 255, 255, 0.05); color: #94a3b8; border: 1px solid rgba(255, 255, 255, 0.1); display: inline-flex; align-items: center; gap: 4px;">
                                        <i class="fa-solid fa-crown" style="font-size: 9px; opacity: 0.6;"></i> {{ $planName }}
                                    </span>
                                @endif
                            </div>
                            @if($user->subscription_expiry)
                                <small style="font-size: 11px; color: #94a3b8;">Expired: {{ \Carbon\Carbon::parse($user->subscription_expiry)->format('M d, Y') }}</small>
                            @endif
                        </div>
                    @endif
                    @php
                        $effectiveSignupAt = $user->reclaimed_at
                            ? \Carbon\Carbon::parse($user->reclaimed_at)
                            : ($user->created_at ? \Carbon\Carbon::parse($user->created_at) : null);
                        $signupTitle = $user->reclaimed_at
                            ? 'Migrated / registered on ' . $effectiveSignupAt->format('M d, Y g:i:s A')
                            : ($effectiveSignupAt ? 'Signed up on ' . $effectiveSignupAt->format('M d, Y g:i:s A') : null);
                    @endphp
                    <div style="font-size: 11px; color: #94a3b8; display: flex; align-items: center; gap: 5px; margin-top: 5px; white-space: nowrap;"
                         @if($signupTitle) title="{{ $signupTitle }}" @endif>
                        <i class="fa-regular fa-clock" style="font-size: 10px; opacity: 0.75;"></i>
                        <span>{{ $effectiveSignupAt ? $effectiveSignupAt->format('M d, Y · g:i A') : 'N/A' }}</span>
                    </div>
                    @if($user->reclaimed_at && $user->created_at)
                        @php $originalCreatedAt = \Carbon\Carbon::parse($user->created_at); @endphp
                        <span class="badge" style="font-size: 10.5px; font-weight: 500; color: #ffffff; background: #000000; border: 1px solid rgba(255, 255, 255, 0.16); border-radius: 4px; padding: 2px 7px; width: fit-content; display: inline-flex; align-items: center; gap: 5px; margin-top: 4px; white-space: nowrap;"
                              title="Original Data record created on {{ $originalCreatedAt->format('M d, Y g:i:s A') }}">
                            <i class="fa-solid fa-database" style="font-size: 9px; opacity: 0.85;"></i>
                            <span>Data: {{ $originalCreatedAt->format('M d, Y · g:i A') }}</span>
                        </span>
                    @endif
                </td>
                <td>
                    <div class="user-action-dropdown">
                        <button type="button" class="btn-action-dropdown-toggle" onclick="toggleUserActionDropdown(this, event)">
                            <span>Actions</span>
                            <i class="fa-solid fa-chevron-down toggle-icon"></i>
                        </button>
                        <div class="user-action-dropdown-menu">
                            @if(!$user->isSuperAdmin() && $user->id !== auth()->id() && (!$user->isAdmin() || auth()->user()->isSuperAdmin()))
                                <form action="{{ route('admin.users.impersonate', $user->id) }}" method="POST" style="margin: 0;">
                                    @csrf
                                    <button type="submit" class="action-dropdown-item impersonate-item">
                                        <i class="fa-solid fa-right-to-bracket"></i>
                                        <span>Impersonate</span>
                                    </button>
                                </form>
                            @endif

                            @if(!$user->hasVerifiedEmail())
                                <form action="{{ route('admin.users.resend-verification', $user->id) }}" method="POST" style="margin: 0;">
                                    @csrf
                                    <button type="submit" class="action-dropdown-item verify-item">
                                        <i class="fa-solid fa-paper-plane"></i>
                                        <span>Resend Confirmation</span>
                                    </button>
                                </form>
                            @endif

                            <a href="{{ route('admin.bulk-emails.create', ['selected_ids' => $user->id]) }}" class="action-dropdown-item verify-item">
                                <i class="fa-solid fa-envelope"></i>
                                <span>Send Email</span>
                            </a>

                            @if($migrationDiff && $migrationDiffJson)
                                <button type="button"
                                    class="action-dropdown-item"
                                    style="color: {{ $migrationDiff['has_changes'] ? '#fbbf24' : '#34d399' }};"
                                    data-diff="{{ $migrationDiffJson }}"
                                    onclick="openDataMigrationDiffModal(this)">
                                    <i class="fa-solid fa-code-compare"></i>
                                    <span>Compare Data Changes</span>
                                </button>
                            @endif

                            @if(!$user->isAdmin() || auth()->user()->isSuperAdmin())
                                @if($user->isAdmin() && !$user->isSuperAdmin() && auth()->user()->isSuperAdmin())
                                    <a href="{{ route('admin.admins.edit', $user->id) }}" class="action-dropdown-item edit-item">
                                        <i class="fa-solid fa-sliders"></i>
                                        <span>Roles &amp; Privileges</span>
                                    </a>
                                @else
                                    <a href="{{ route('admin.users.edit', $user->id) }}" class="action-dropdown-item edit-item">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                        <span>Edit</span>
                                    </a>
                                @endif
                            @endif

                            @if(auth()->user()->isSuperAdmin() && !$user->isSuperAdmin() && $user->id !== auth()->id())
                                @if($user->isSuspendedOrBlocked())
                                    <form action="{{ route('admin.admins.activate', $user->id) }}" method="POST" style="margin: 0;">
                                        @csrf
                                        <button type="submit" class="action-dropdown-item verify-item">
                                            <i class="fa-solid fa-circle-check"></i>
                                            <span>Activate Account</span>
                                        </button>
                                    </form>
                                @else
                                    <button type="button" onclick="openUserStatusModal('{{ route('admin.admins.suspend', $user->id) }}', 'Suspend', '{{ addslashes($user->name . ' ' . $user->lname) }}', '#f59e0b')" class="action-dropdown-item edit-item" style="color: #fbbf24;">
                                        <i class="fa-solid fa-pause"></i>
                                        <span>Suspend</span>
                                    </button>
                                @endif

                                @if(!$user->isBlocked())
                                    <button type="button" onclick="openUserStatusModal('{{ route('admin.admins.block', $user->id) }}', 'Block', '{{ addslashes($user->name . ' ' . $user->lname) }}', '#ef4444')" class="action-dropdown-item delete-item">
                                        <i class="fa-solid fa-ban"></i>
                                        <span>Block</span>
                                    </button>
                                @endif
                            @endif

                            @if(!$user->isSuperAdmin() && $user->id !== auth()->id() && (!$user->isAdmin() || auth()->user()->isSuperAdmin()))
                                <div class="action-dropdown-divider"></div>
                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this user?')" style="margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="action-dropdown-item delete-item">
                                        <i class="fa-solid fa-trash"></i>
                                        <span>Delete</span>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </td>
            </tr>
            @if($isTeamOwner && $hasCollaborators)
                <tr id="team-drawer-{{ $user->id }}" class="team-drawer-row" style="display: none; background: rgba(15, 23, 42, 0.85);">
                    <td colspan="5" style="padding: 12px 20px 16px 52px; border-top: 1px dashed rgba(15, 118, 110, 0.25); border-bottom: 2px solid rgba(15, 118, 110, 0.3);">
                        <div style="background: rgba(255, 255, 255, 0.02); border: 1px solid rgba(255, 255, 255, 0.08); border-left: 3px solid #10b981; border-radius: 8px; padding: 12px 16px;">
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; flex-wrap: wrap; gap: 8px;">
                                <span style="font-size: 12px; font-weight: 700; color: #10b981; text-transform: uppercase; letter-spacing: 0.5px; display: inline-flex; align-items: center; gap: 6px;">
                                    <i class="fa-solid fa-users-viewfinder"></i> Collaborators Under {{ $user->name }} {{ $user->lname }} ({{ $acceptedMembers->count() }})
                                </span>
                                @php
                                    $maxSeats = $user->getTeamSeatLimit();
                                    $usedSeats = $acceptedMembers->count() + 1;
                                @endphp
                                <span style="font-size: 11.5px; color: #94a3b8;">
                                    Account Plan: <strong style="color: #fff;">{{ $planName ?? 'Team' }}</strong> ({{ $usedSeats }} of {{ $maxSeats }} seats utilized)
                                </span>
                            </div>
                            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 10px;">
                                @foreach($acceptedMembers as $tm)
                                    @php
                                        $memberUser = $tm->member;
                                    @endphp
                                    @if($memberUser)
                                        <div style="background: rgba(18, 24, 38, 0.95); border: 1px solid rgba(56, 189, 248, 0.25); border-radius: 8px; padding: 10px 14px; display: flex; align-items: center; justify-content: space-between; gap: 12px;">
                                            <div style="display: flex; align-items: center; gap: 10px; min-width: 0;">
                                                <div style="width: 34px; height: 34px; border-radius: 50%; background: rgba(56, 189, 248, 0.15); color: #38bdf8; font-weight: 700; font-size: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; border: 1px solid rgba(56, 189, 248, 0.35);">
                                                    {{ strtoupper(substr($memberUser->name, 0, 1) . substr($memberUser->lname, 0, 1)) }}
                                                </div>
                                                <div style="min-width: 0;">
                                                    <div style="font-size: 13.5px; font-weight: 600; color: #f1f5f9; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                                        {{ $memberUser->name }} {{ $memberUser->lname }}
                                                    </div>
                                                    <div style="font-size: 11.5px; color: #94a3b8; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                                        {{ $memberUser->email }}
                                                    </div>
                                                    @if($memberUser->phone && $memberUser->phone !== 'N/A')
                                                        <div style="font-size: 11px; color: #64748b; margin-top: 1px;">
                                                            <i class="fa-solid fa-phone" style="font-size: 9.5px;"></i> {{ $memberUser->phone }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                            <div style="display: flex; align-items: center; gap: 6px; flex-shrink: 0;">
                                                <a href="{{ route('admin.users.edit', $memberUser->id) }}" class="btn btn-secondary btn-action" style="padding: 4px 9px; font-size: 11.5px; height: 28px; border-radius: 6px;" title="Edit Collaborator">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </a>
                                                <form action="{{ route('admin.users.impersonate', $memberUser->id) }}" method="POST" style="margin: 0;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-secondary btn-action" style="padding: 4px 9px; font-size: 11.5px; height: 28px; border-radius: 6px; color: #60a5fa;" title="Impersonate Collaborator">
                                                        <i class="fa-solid fa-right-to-bracket"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </td>
                </tr>
            @endif
        @empty
            <tr>
                <td colspan="5" style="text-align: center; color: var(--text-secondary); padding: 32px;">No users found.</td>
            </tr>
        @endforelse
    </tbody>
</table>

@if($users->hasPages())
    <div class="pagination-wrapper">
        <div style="color: var(--text-secondary); font-size: 14px;">
            Showing {{ $users->firstItem() }} to {{ $users->lastItem() }} of {{ $users->total() }} users
        </div>
        <div style="display: flex; gap: 8px;">
            <!-- First Page -->
            @if($users->onFirstPage())
                <button class="btn btn-secondary btn-action" disabled>First</button>
            @else
                <a href="{{ $users->url(1) }}" class="btn btn-secondary btn-action">First</a>
            @endif

            <!-- Previous Page -->
            @if($users->onFirstPage())
                <button class="btn btn-secondary btn-action" disabled>Previous</button>
            @else
                <a href="{{ $users->previousPageUrl() }}" class="btn btn-secondary btn-action">Previous</a>
            @endif

            <!-- Next Page -->
            @if($users->hasMorePages())
                <a href="{{ $users->nextPageUrl() }}" class="btn btn-secondary btn-action">Next</a>
            @else
                <button class="btn btn-secondary btn-action" disabled>Next</button>
            @endif

            <!-- Last Page -->
            @if($users->hasMorePages())
                <a href="{{ $users->url($users->lastPage()) }}" class="btn btn-secondary btn-action">Last</a>
            @else
                <button class="btn btn-secondary btn-action" disabled>Last</button>
            @endif
        </div>
    </div>
@endif
