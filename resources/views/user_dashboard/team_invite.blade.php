@extends('layouts.user')

@section('title', 'Invite Members & Collaborators')

@section('styles')
<style>
    .invite-container {
        max-width: 1100px;
        margin: 0 auto;
        padding: 0 0 28px;
    }

    .invite-hero {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px;
        margin-bottom: 20px;
    }

    .invite-kicker {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 4px 12px;
        border-radius: 999px;
        background: var(--lf-teal-tint, rgba(15, 118, 110, 0.1));
        border: 1px solid var(--lf-teal-border, rgba(15, 118, 110, 0.28));
        color: var(--lf-teal, #0f766e);
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }

    .invite-title {
        font-size: 22px;
        font-weight: 800;
        color: var(--lf-text, #0f172a);
        margin: 0 0 4px;
        letter-spacing: -0.02em;
    }

    .invite-subtitle {
        font-size: 13.5px;
        color: var(--lf-muted, #64748b);
        margin: 0;
        max-width: 640px;
        line-height: 1.5;
    }

    .invite-card {
        background: var(--lf-white, #ffffff);
        border: 1px solid var(--lf-border, #e2e8f0);
        border-radius: 16px;
        padding: 22px 24px;
        margin-bottom: 20px;
        box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
    }

    html[data-theme="dark"] body .invite-title {
        color: #f8fafc;
    }

    html[data-theme="dark"] body .invite-subtitle {
        color: #94a3b8;
    }

    html[data-theme="dark"] body .invite-card {
        background: #131926;
        border-color: #232b3e;
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.35);
    }

    .invite-seat-meter {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        padding-bottom: 18px;
        border-bottom: 1px solid var(--lf-border, #e2e8f0);
        margin-bottom: 18px;
    }

    html[data-theme="dark"] body .invite-seat-meter {
        border-bottom-color: #232b3e;
    }

    .invite-progress-track {
        width: 240px;
        max-width: 100%;
        height: 8px;
        border-radius: 999px;
        background: var(--lf-surface, #e2e8f0);
        overflow: hidden;
    }

    html[data-theme="dark"] body .invite-progress-track {
        background: rgba(255, 255, 255, 0.08);
    }

    .invite-progress-fill {
        height: 100%;
        border-radius: 999px;
        background: linear-gradient(90deg, #0f766e 0%, #10b981 100%);
    }

    .invite-form-row {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        align-items: center;
    }

    .invite-email-input {
        flex: 1 1 260px;
        min-width: 0;
        height: 44px;
        padding: 0 14px;
        border-radius: 10px;
        border: 1px solid var(--lf-border-mid, #cbd5e1);
        background: var(--lf-surface, #f8fafc);
        color: var(--lf-text, #0f172a);
        font-size: 14px;
        outline: none;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .invite-email-input:focus {
        background: var(--lf-white, #ffffff);
        border-color: var(--lf-teal, #0f766e);
        box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.14);
    }

    html[data-theme="dark"] body .invite-email-input {
        background: #0b1120;
        border-color: #2d3852;
        color: #f8fafc;
    }

    .invite-submit-btn {
        height: 44px;
        padding: 0 22px;
        border-radius: 10px;
        border: none;
        background: var(--lf-teal, #0f766e);
        color: #ffffff;
        font-size: 14px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
        white-space: nowrap;
        transition: background-color 0.15s ease;
    }

    .invite-submit-btn:hover {
        background: var(--lf-teal-hover, #0d645d);
    }

    .invite-list-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        padding: 13px 16px;
        border-radius: 12px;
        background: var(--lf-surface, #f8fafc);
        border: 1px solid var(--lf-border, #e2e8f0);
    }

    html[data-theme="dark"] body .invite-list-item {
        background: rgba(15, 23, 42, 0.55);
        border-color: #232b3e;
    }

    .invite-badge-role {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 700;
        background: rgba(16, 185, 129, 0.14);
        color: #059669;
        border: 1px solid rgba(16, 185, 129, 0.3);
    }

    html[data-theme="dark"] body .invite-badge-role {
        color: #34d399;
    }
</style>
@endsection

@section('content')
<div class="invite-container">

    @if(session('status'))
        <div style="background: rgba(16, 185, 129, 0.14); border: 1px solid rgba(16, 185, 129, 0.35); border-radius: 12px; padding: 14px 18px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; color: #059669; font-size: 14px; font-weight: 600;">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('status') }}</span>
        </div>
    @endif
    @if(session('warning'))
        <div style="background: rgba(245, 158, 11, 0.14); border: 1px solid rgba(245, 158, 11, 0.35); border-radius: 12px; padding: 14px 18px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; color: #b45309; font-size: 14px; font-weight: 600;">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <span>{{ session('warning') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div style="background: rgba(239, 68, 68, 0.14); border: 1px solid rgba(239, 68, 68, 0.35); border-radius: 12px; padding: 14px 18px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; color: #dc2626; font-size: 14px; font-weight: 600;">
            <i class="fa-solid fa-circle-exclamation"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif
    @if($errors->any())
        <div style="background: rgba(239, 68, 68, 0.14); border: 1px solid rgba(239, 68, 68, 0.35); border-radius: 12px; padding: 14px 18px; margin-bottom: 20px; color: #dc2626; font-size: 13.5px; font-weight: 600;">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="invite-hero">
        <div>
            <div class="invite-kicker">
                <i class="fa-solid fa-user-plus"></i> Team Collaboration Invitations
            </div>
            <h1 class="invite-title">Invite Members</h1>
            <p class="invite-subtitle">
                Invite collaborators by email. When an invitee accepts their email invitation, they are automatically joined as a Researcher, collaboration becomes active, and you are notified immediately.
            </p>
        </div>

        <a href="{{ route('team.index') }}" style="display: inline-flex; align-items: center; gap: 8px; padding: 9px 16px; border-radius: 10px; background: var(--lf-white, #ffffff); border: 1px solid var(--lf-border-mid, #cbd5e1); color: var(--lf-text, #0f172a); font-size: 13px; font-weight: 700; text-decoration: none;">
            <i class="fa-solid fa-users-rectangle" style="color: var(--lf-teal, #0f766e);"></i>
            <span>Open Team Workspace</span>
        </a>
    </div>

    @if(!$hasTeam)
        <div class="invite-card" style="text-align: center; padding: 40px 24px;">
            <div style="width: 56px; height: 56px; border-radius: 16px; background: var(--lf-teal-tint); border: 1px solid var(--lf-teal-border); color: var(--lf-teal); display: inline-flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 14px;">
                <i class="fa-solid fa-users-slash"></i>
            </div>
            <h3 style="font-size: 18px; font-weight: 800; color: var(--lf-text); margin: 0 0 8px;">Multi-User Collaboration Not Active</h3>
            <p style="font-size: 13.5px; color: var(--lf-muted); max-width: 520px; margin: 0 auto 20px; line-height: 1.6;">
                Activate a Demo Plan (up to 3 users) or subscribe to a multi-user plan such as Essential (3 users) or Premium (5 users) to invite collaborators by email.
            </p>
            <a href="{{ route('subscription.index', ['plan' => 'premium']) }}" class="invite-submit-btn" style="text-decoration: none; display: inline-flex;">
                <span>View Subscription Plans</span>
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    @else
        <div class="invite-card">
            <div class="invite-seat-meter">
                <div>
                    <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap; margin-bottom: 4px;">
                        <h2 style="font-size: 17px; font-weight: 800; color: var(--lf-text); margin: 0;">{{ $planLabel }}</h2>
                        @if(!empty($isDemoTeam))
                            <span style="padding: 2px 9px; border-radius: 999px; background: rgba(59, 130, 246, 0.14); color: #2563eb; border: 1px solid rgba(59, 130, 246, 0.28); font-size: 11px; font-weight: 700;">
                                Demo Collaboration (3 Users Max)
                            </span>
                        @endif
                    </div>
                    <p style="font-size: 13px; color: var(--lf-muted); margin: 0;">
                        @if($isOwner)
                            Account holder seat (1) + up to <strong>{{ max(0, $maxUsers - 1) }}</strong> invited collaborators (Total limit: {{ $maxUsers }} users).
                        @else
                            Collaborating in <strong>{{ trim($owner->name . ' ' . $owner->lname) }}</strong>'s workspace.
                        @endif
                    </p>
                </div>

                <div>
                    @php
                        $reservedCount = $usedSeats + $pendingInvites->count();
                        $pct = min(100, round(($reservedCount / max(1, $maxUsers)) * 100));
                    @endphp
                    <div style="display: flex; justify-content: space-between; font-size: 12.5px; font-weight: 700; margin-bottom: 6px; color: var(--lf-text);">
                        <span>Seats Reserved / Active</span>
                        <span style="color: var(--lf-teal);">{{ $reservedCount }} of {{ $maxUsers }} Users</span>
                    </div>
                    <div class="invite-progress-track">
                        <div class="invite-progress-fill" style="width: {{ $pct }}%;"></div>
                    </div>
                    <div style="font-size: 11.5px; color: var(--lf-muted); margin-top: 5px; text-align: right;">
                        {{ $availableSeats }} {{ $availableSeats === 1 ? 'seat' : 'seats' }} remaining
                    </div>
                </div>
            </div>

            @if($isOwner)
                @if($availableSeats > 0)
                    <form action="{{ route('team.invite') }}" method="POST">
                        @csrf
                        <label for="inviteEmailInput" style="display: block; font-size: 13px; font-weight: 700; color: var(--lf-text); margin-bottom: 8px;">
                            Send Email Invitation
                        </label>
                        <div class="invite-form-row">
                            <input id="inviteEmailInput" type="email" name="email" required value="{{ old('email') }}" placeholder="Enter researcher's email address..." class="invite-email-input">
                            <button type="submit" class="invite-submit-btn">
                                <i class="fa-solid fa-paper-plane"></i>
                                <span>Send Invitation</span>
                            </button>
                        </div>
                        <p style="font-size: 12px; color: var(--lf-muted); margin: 10px 0 0;">
                            <i class="fa-solid fa-circle-info" style="color: var(--lf-teal);"></i>
                            Upon accepting the email link, invitees are automatically registered/assigned as <strong>Researchers</strong> and receive immediate collaborative access.
                        </p>
                    </form>
                @else
                    <div style="background: rgba(245, 158, 11, 0.1); border: 1px solid rgba(245, 158, 11, 0.3); border-radius: 12px; padding: 14px 18px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
                        <div style="font-size: 13.5px; color: var(--lf-text); font-weight: 600;">
                            <i class="fa-solid fa-lock" style="color: #d97706; margin-right: 6px;"></i>
                            All {{ $maxUsers }} seats on your {{ $planLabel }} are currently occupied or pending.
                        </div>
                        <a href="{{ route('subscription.index', ['plan' => 'premium']) }}" class="invite-submit-btn" style="height: 38px; padding: 0 16px; font-size: 13px; text-decoration: none;">
                            Upgrade to Premium Plan &rarr;
                        </a>
                    </div>
                @endif
            @else
                <div style="font-size: 13.5px; color: var(--lf-muted);">
                    Only the primary account holder (<strong>{{ trim($owner->name . ' ' . $owner->lname) }}</strong>) can send new team invitations.
                </div>
            @endif
        </div>

        <div class="invite-card">
            <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; margin-bottom: 14px;">
                <h3 style="font-size: 16px; font-weight: 800; color: var(--lf-text); margin: 0;">
                    <i class="fa-solid fa-envelope-open-text" style="color: var(--lf-teal); margin-right: 6px;"></i>
                    Invitations &amp; Active Collaborators
                </h3>
                <span style="font-size: 12.5px; color: var(--lf-muted); font-weight: 600;">
                    {{ $acceptedMembers->count() }} Accepted &bull; {{ $pendingInvites->count() }} Pending
                </span>
            </div>

            <div style="display: flex; flex-direction: column; gap: 10px;">
                @foreach($acceptedMembers as $member)
                    @php
                        $mUser = $member->member;
                        $mName = $mUser ? trim($mUser->name . ' ' . $mUser->lname) : 'Researcher';
                        $mRole = $mUser && $mUser->user_type ? ucfirst($mUser->user_type) : 'Researcher';
                    @endphp
                    <div class="invite-list-item">
                        <div>
                            <div style="font-size: 14px; font-weight: 700; color: var(--lf-text);">{{ $mName }}</div>
                            <div style="font-size: 12.5px; color: var(--lf-muted);">{{ $member->email }} &bull; Joined {{ $member->accepted_at ? \Carbon\Carbon::parse($member->accepted_at)->diffForHumans() : 'recently' }}</div>
                        </div>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span class="invite-badge-role"><i class="fa-solid fa-circle-check"></i> Active {{ $mRole }}</span>
                            @if($isOwner)
                                <form action="{{ route('team.member.remove', $member->id) }}" method="POST" onsubmit="return confirm('Remove {{ $member->email }} from your team?')" style="margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Remove member" style="height: 32px; padding: 0 10px; border-radius: 8px; border: 1px solid rgba(239, 68, 68, 0.3); background: rgba(239, 68, 68, 0.1); color: #dc2626; font-size: 12px; font-weight: 600; cursor: pointer;">
                                        Remove
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach

                @foreach($pendingInvites as $invite)
                    <div class="invite-list-item">
                        <div>
                            <div style="font-size: 14px; font-weight: 700; color: var(--lf-text);">{{ $invite->email }}</div>
                            <div style="font-size: 12.5px; color: var(--lf-muted);">Invitation sent {{ $invite->created_at ? $invite->created_at->diffForHumans() : 'recently' }} &bull; Awaiting email acceptance</div>
                        </div>
                        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                            <span style="padding: 3px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 700; background: rgba(245, 158, 11, 0.14); color: #d97706; border: 1px solid rgba(245, 158, 11, 0.3);">
                                <i class="fa-solid fa-clock"></i> Pending
                            </span>
                            @if($isOwner)
                                <button type="button"
                                        onclick="copyTeamInviteLink('{{ url('/team/join/' . $invite->invite_token) }}', this)"
                                        style="height: 32px; padding: 0 10px; border-radius: 8px; border: 1px solid rgba(15, 118, 110, 0.3); background: rgba(15, 118, 110, 0.1); color: #0f766e; font-size: 12px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 5px;"
                                        title="Copy direct join link for {{ $invite->email }}">
                                    <i class="fa-regular fa-copy"></i> <span>Copy Link</span>
                                </button>
                                <form action="{{ route('team.invite.resend', $invite->id) }}" method="POST" style="margin: 0;">
                                    @csrf
                                    <button type="submit" style="height: 32px; padding: 0 10px; border-radius: 8px; border: 1px solid rgba(59, 130, 246, 0.3); background: rgba(59, 130, 246, 0.1); color: #2563eb; font-size: 12px; font-weight: 600; cursor: pointer;">
                                        Resend
                                    </button>
                                </form>
                                <form action="{{ route('team.member.remove', $invite->id) }}" method="POST" onsubmit="return confirm('Cancel invitation for {{ $invite->email }}?')" style="margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="height: 32px; padding: 0 10px; border-radius: 8px; border: 1px solid rgba(239, 68, 68, 0.3); background: rgba(239, 68, 68, 0.1); color: #dc2626; font-size: 12px; font-weight: 600; cursor: pointer;">
                                        Cancel
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach

                @if($acceptedMembers->isEmpty() && $pendingInvites->isEmpty())
                    <div style="text-align: center; padding: 20px; font-size: 13.5px; color: var(--lf-muted);">
                        No team invitations sent yet. Enter a collaborator's email above to invite them!
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>

<script>
    function copyTeamInviteLink(url, btn) {
        function markCopied() {
            if (!btn) return;
            var label = btn.querySelector('span');
            var orig = label ? label.textContent : 'Copy Link';
            if (label) label.textContent = 'Copied!';
            setTimeout(function () {
                if (label) label.textContent = orig;
            }, 2000);
        }

        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(url).then(markCopied).catch(function () {
                fallbackCopy();
            });
        } else {
            fallbackCopy();
        }

        function fallbackCopy() {
            var ta = document.createElement('textarea');
            ta.value = url;
            ta.setAttribute('readonly', '');
            ta.style.position = 'fixed';
            ta.style.left = '-9999px';
            document.body.appendChild(ta);
            ta.select();
            try { document.execCommand('copy'); } catch (e) {}
            document.body.removeChild(ta);
            markCopied();
        }
    }
</script>
@endsection
