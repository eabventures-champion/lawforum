<?php

namespace App\Http\Controllers;

use App\Subscription;
use App\SubscriptionTeamMember;
use App\User;
use App\UserBookmark;
use App\UserNote;
use App\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class TeamController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['acceptInvite']);
    }

    /**
     * Build shared workspace/team state for /team and /team/invite.
     */
    protected function buildTeamWorkspaceData(User $user): array
    {
        $isOwner = $user->isTeamOwner();
        $isMember = $user->isTeamMember();
        $subscription = $user->getTeamSubscription();

        if (!$isOwner && !$isMember) {
            $plansQuery = Subscription::where('is_active', true)
                ->where('max_users', '>', 1);

            $userRole = strtolower(trim((string) ($user->user_type ?? '')));
            if (!$user->isAdmin() && in_array($userRole, Subscription::validRoles(), true)) {
                $plansQuery->where('target_role', $userRole);
            }

            $multiSeatPlans = $plansQuery->orderBy('price', 'asc')->get();

            return [
                'hasTeam' => false,
                'isOwner' => false,
                'isMember' => false,
                'isDemoTeam' => false,
                'planLabel' => $subscription ? $subscription->type : 'Solo',
                'subscription' => $subscription,
                'multiSeatPlans' => $multiSeatPlans,
            ];
        }

        $owner = $user->getTeamOwner() ?: $user;
        $maxUsers = $owner->getTeamSeatLimit();
        $isDemoTeam = !$subscription && $owner->isActiveDemoAccount();
        $planLabel = $subscription
            ? $subscription->type
            : ucfirst($owner->user_type ?: 'Researcher') . ' Demo Plan';

        $acceptedMembers = SubscriptionTeamMember::where('owner_id', $owner->id)
            ->where('status', 'accepted')
            ->with(['member', 'requestedPlan'])
            ->orderBy('accepted_at', 'desc')
            ->get();

        $pendingInvites = SubscriptionTeamMember::where('owner_id', $owner->id)
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();

        $usedSeats = 1 + $acceptedMembers->count();
        $availableSeats = max(0, $maxUsers - ($usedSeats + $pendingInvites->count()));

        $teamUserIds = $user->getTeamUserIds();
        $recentNotes = UserNote::whereIn('user_id', $teamUserIds)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->take(8)
            ->get();

        $recentBookmarks = UserBookmark::whereIn('user_id', $teamUserIds)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->take(8)
            ->get();

        return [
            'hasTeam' => true,
            'isOwner' => $isOwner,
            'isMember' => $isMember,
            'isDemoTeam' => $isDemoTeam,
            'owner' => $owner,
            'subscription' => $subscription,
            'planLabel' => $planLabel,
            'maxUsers' => $maxUsers,
            'usedSeats' => $usedSeats,
            'availableSeats' => $availableSeats,
            'acceptedMembers' => $acceptedMembers,
            'pendingInvites' => $pendingInvites,
            'recentNotes' => $recentNotes,
            'recentBookmarks' => $recentBookmarks,
        ];
    }

    /**
     * Team Management & Collaboration Workspace.
     */
    public function index()
    {
        return view('user_dashboard.team', $this->buildTeamWorkspaceData(Auth::user()));
    }

    /**
     * Dedicated Invite Members page.
     */
    public function invitePage()
    {
        return view('user_dashboard.team_invite', $this->buildTeamWorkspaceData(Auth::user()));
    }

    /**
     * Invite a new team member by email.
     */
    public function invite(Request $request)
    {
        $user = Auth::user();

        if (!$user->isTeamOwner()) {
            return redirect()->back()->with('error', 'Only the primary account holder on an active Demo or multi-user team plan can invite members.');
        }

        $request->validate([
            'email' => 'required|email|max:191',
        ]);

        $email = strtolower(trim($request->email));

        if ($email === strtolower($user->email)) {
            return redirect()->back()->with('error', 'You cannot invite yourself to your own team.');
        }

        $subscription = $user->getTeamSubscription();
        $maxUsers = $user->getTeamSeatLimit();
        $planLabel = $subscription
            ? $subscription->type
            : ucfirst($user->user_type ?: 'Researcher') . ' Demo';

        $currentUsed = 1 + $user->teamMembers()->whereIn('status', ['accepted', 'pending'])->count();
        if ($currentUsed >= $maxUsers) {
            return redirect()->back()->with('error', "You have reached the maximum seat limit ({$maxUsers} users) for your {$planLabel} plan. Subscribe to Premium or remove an existing member/invite to free up a seat.");
        }

        $existingInvite = $user->teamMembers()
            ->where('email', $email)
            ->whereIn('status', ['accepted', 'pending'])
            ->first();

        if ($existingInvite) {
            return redirect()->back()->with('error', "{$email} is already in your team or has a pending invitation.");
        }

        $token = Str::random(40);
        $registeredUser = User::where('email', $email)->first();

        SubscriptionTeamMember::create([
            'owner_id' => $user->id,
            'member_id' => $registeredUser ? $registeredUser->id : null,
            'email' => $email,
            'invite_token' => $token,
            'status' => 'pending',
        ]);

        $mailSent = $this->sendInviteEmail($email, $user, $token, (bool) $registeredUser);

        if ($mailSent) {
            return redirect()->back()->with('status', "Invitation email sent to {$email}. Once they accept via the email link, collaboration becomes active and you will be notified.");
        }

        return redirect()->back()->with('warning', "Invitation saved for {$email}, but the email could not be delivered by the configured mail server. Check your SMTP mail settings or use Copy Link below to share the invitation directly.");
    }

    /**
     * Resend team invitation email.
     */
    public function resendInvite($id)
    {
        $user = Auth::user();
        $invite = $user->teamMembers()->findOrFail($id);

        if ($invite->status !== 'pending') {
            return redirect()->back()->with('error', 'Invitation has already been accepted.');
        }

        $mailSent = $this->sendInviteEmail($invite->email, $user, $invite->invite_token, false);

        if ($mailSent) {
            return redirect()->back()->with('status', "Invitation email re-sent to {$invite->email}.");
        }

        return redirect()->back()->with('warning', "Could not send invitation email to {$invite->email} via the configured mail server. Check your SMTP mail settings or use Copy Link below.");
    }

    /**
     * Remove a member or cancel an invite.
     */
    public function removeMember($id)
    {
        $user = Auth::user();
        $member = $user->teamMembers()->findOrFail($id);
        $email = $member->email;

        $member->delete();

        return redirect()->back()->with('status', "{$email} has been removed from your team. A seat is now available.");
    }

    /**
     * Finalize acceptance of a team invitation:
     * - Assign invitee role (e.g. Researcher) so collaboration is immediately active
     * - Activate seat
     * - Notify account holder via in-app notification + email
     */
    public static function completeInviteAcceptance(SubscriptionTeamMember $invite, User $invitee): void
    {
        $owner = $invite->owner ?: User::find($invite->owner_id);

        $invite->update([
            'member_id' => $invitee->id,
            'status' => 'accepted',
            'accepted_at' => now(),
        ]);

        if ($owner) {
            $targetRole = !empty($owner->user_type) ? strtolower($owner->user_type) : 'researcher';
            $dirty = false;

            if ($invitee->user_type !== $targetRole) {
                $invitee->user_type = $targetRole;
                $dirty = true;
            }
            if (empty($invitee->email_verified_at)) {
                $invitee->email_verified_at = now();
                $dirty = true;
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'in_all_users') && !$invitee->in_all_users) {
                $invitee->in_all_users = true;
                $dirty = true;
            }
            $hasOwnActivePaidSub = $invitee->check_subscription && $invitee->subscription_expiry && \Carbon\Carbon::parse($invitee->subscription_expiry)->isFuture();
            if (!$hasOwnActivePaidSub && ($invitee->is_demo_mode || $invitee->demo_started_at)) {
                $invitee->is_demo_mode = false;
                $invitee->demo_started_at = null;
                $dirty = true;
            }
            if ($dirty) {
                $invitee->save();
            }

            $inviteeName = trim($invitee->name . ' ' . $invitee->lname) ?: $invitee->email;
            $roleLabel = ucfirst($targetRole);

            UserNotification::create([
                'user_id' => $owner->id,
                'type' => 'team_invite_accepted',
                'badge_text' => 'Invitation Accepted',
                'title' => "{$inviteeName} Joined Your Team",
                'message' => "{$inviteeName} ({$invitee->email}) accepted your team invitation as a {$roleLabel}. Team collaboration is now active.",
                'action_url' => '/team',
                'action_label' => 'Open Team Workspace',
            ]);

            if (!empty($owner->email)) {
                $ownerName = trim($owner->name . ' ' . $owner->lname) ?: 'Account Holder';
                $workspaceUrl = url('/team');
                $subject = "{$inviteeName} accepted your Legals Forum team invitation";
                $html = '
                <!DOCTYPE html>
                <html>
                <head><meta charset="utf-8"></head>
                <body style="font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, sans-serif; background-color: #f1f5f9; color: #0f172a; padding: 30px 15px; margin: 0;">
                    <div style="max-width: 580px; margin: 0 auto; background: #ffffff; border: 1px solid #e2e8f0; border-top: 4px solid #0f766e; border-radius: 16px; overflow: hidden; box-shadow: 0 12px 32px rgba(15, 23, 42, 0.08);">
                        <div style="background: #161925; padding: 24px 28px; color: #ffffff;">
                            <div style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: #34d399; margin-bottom: 6px;">Team Collaboration Active</div>
                            <h1 style="margin: 0; font-size: 20px; font-weight: 800; color: #ffffff;">Invitation Accepted</h1>
                        </div>
                        <div style="padding: 28px;">
                            <p style="font-size: 15px; color: #334155; margin-top: 0;">Hello <strong>' . e($ownerName) . '</strong>,</p>
                            <p style="font-size: 14.5px; line-height: 1.65; color: #475569;">
                                <strong>' . e($inviteeName) . '</strong> (' . e($invitee->email) . ') has accepted your email invitation and automatically joined your workspace as a <strong>' . e($roleLabel) . '</strong>. Your team collaboration is now active.
                            </p>
                            <div style="margin: 24px 0 8px; text-align: center;">
                                <a href="' . e($workspaceUrl) . '" style="display: inline-block; background: #0f766e; color: #ffffff; padding: 13px 26px; border-radius: 10px; font-size: 14px; font-weight: 700; text-decoration: none;">
                                    Open Team Workspace &rarr;
                                </a>
                            </div>
                        </div>
                        <div style="background: #f8fafc; padding: 14px 28px; border-top: 1px solid #e2e8f0; font-size: 12px; color: #64748b; text-align: center;">
                            Legals Forum &bull; Team Workspace &amp; Collaboration
                        </div>
                    </div>
                </body>
                </html>';

                try {
                    Mail::html($html, function ($mail) use ($owner, $subject) {
                        $mail->to($owner->email)->subject($subject);
                    });
                } catch (\Throwable $e) {
                    \Log::warning("Could not notify owner {$owner->email} of invite acceptance: " . $e->getMessage());
                }
            }
        }
    }

    /**
     * Direct link invitation acceptance.
     */
    public function acceptInvite($token)
    {
        $invite = SubscriptionTeamMember::where('invite_token', $token)
            ->where('status', 'pending')
            ->firstOrFail();

        if (Auth::check()) {
            $currentUser = Auth::user();

            if ((int) $currentUser->id === (int) $invite->owner_id) {
                return redirect()->route('team.index')->with('error', 'You are already the primary holder of this team workspace.');
            }

            self::completeInviteAcceptance($invite, $currentUser);

            return redirect('/home')->with('success', 'Congratulations! You have joined the collaborative research workspace as a ' . ucfirst($currentUser->user_type ?: 'Researcher') . '.');
        }

        session([
            'pending_team_invite_token' => $token,
            'pending_team_invite_email' => $invite->email,
        ]);

        $owner = $invite->owner;
        $ownerName = $owner ? trim($owner->name . ' ' . $owner->lname) : 'a team administrator';
        $ownerRole = ($owner && !empty($owner->user_type)) ? strtolower($owner->user_type) : 'researcher';

        if (User::where('email', strtolower($invite->email))->exists()) {
            return redirect()->route('login', ['email' => $invite->email])
                ->with('status', "Sign in with {$invite->email} to accept {$ownerName}'s invitation and activate team collaboration.");
        }

        return redirect()->route('register', ['email' => $invite->email, 'role' => $ownerRole])
            ->with('status', "You have been invited to join {$ownerName}'s collaborative research team! Complete your registration below to join as a " . ucfirst($ownerRole) . " and activate collaboration.");
    }

    /**
     * Send email invitation with styled notification.
     */
    protected function sendInviteEmail(string $recipientEmail, User $owner, string $token, bool $isAlreadyRegistered): bool
    {
        $joinUrl = url("/team/join/{$token}");
        $teamSub = $owner->getTeamSubscription();
        $planName = $teamSub ? $teamSub->type : ($owner->isActiveDemoAccount() ? ucfirst($owner->user_type ?: 'Researcher') . ' Demo' : 'Premium');
        $ownerName = trim($owner->name . ' ' . $owner->lname) ?: 'A team administrator';

        $subject = "Invitation to collaborate on Legals Forum: {$planName} Team Plan";

        $html = '
        <!DOCTYPE html>
        <html>
        <head><meta charset="utf-8"></head>
        <body style="font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, sans-serif; background-color: #0b1120; color: #f1f5f9; padding: 30px 15px; margin: 0;">
            <div style="max-width: 600px; margin: 0 auto; background: #0f172a; border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; overflow: hidden; box-shadow: 0 20px 40px rgba(0,0,0,0.5);">
                <div style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); padding: 32px 28px; text-align: center;">
                    <h1 style="color: #ffffff; font-size: 24px; margin: 0 0 8px; font-weight: 800;">Legals Forum Research Team</h1>
                    <p style="color: #bfdbfe; font-size: 14px; margin: 0;">Collaborative Legal Intelligence & Document Access</p>
                </div>
                <div style="padding: 32px 28px;">
                    <p style="font-size: 15px; line-height: 1.6; color: #cbd5e1; margin-top: 0;">
                        Hello,
                    </p>
                    <p style="font-size: 15px; line-height: 1.6; color: #cbd5e1;">
                        <strong style="color: #60a5fa;">' . e($ownerName) . '</strong> has invited you to collaborate under their <strong>' . e($planName) . ' Plan</strong> on Legals Forum.
                    </p>
                    <div style="background: rgba(59, 130, 246, 0.08); border: 1px solid rgba(59, 130, 246, 0.25); border-radius: 12px; padding: 18px 20px; margin: 24px 0;">
                        <h4 style="margin: 0 0 10px; color: #93c5fd; font-size: 14px; font-weight: 700;">Included Collaborative Privileges:</h4>
                        <ul style="margin: 0; padding-left: 20px; color: #cbd5e1; font-size: 13.5px; line-height: 1.8;">
                            <li>Full access to 4th Republic Laws, Acts, & Supreme Court Judgments</li>
                            <li><strong>Shared Team Bookmarks</strong> with instant live sync</li>
                            <li><strong>Collaborative Notes & Annotations</strong> across team research</li>
                            <li>Document PDF Downloads &amp; active collaboration seat</li>
                        </ul>
                    </div>
                    <div style="text-align: center; margin: 32px 0 24px;">
                        <a href="' . e($joinUrl) . '" style="display: inline-block; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: #ffffff; padding: 14px 32px; border-radius: 10px; text-decoration: none; font-weight: 700; font-size: 15px; box-shadow: 0 4px 14px rgba(59, 130, 246, 0.4);">
                            Accept Invitation &amp; Activate Collaboration
                        </a>
                    </div>
                    <p style="font-size: 12.5px; color: #94a3b8; text-align: center; margin: 0;">
                        Or copy and paste this link in your browser:<br>
                        <a href="' . e($joinUrl) . '" style="color: #60a5fa; word-break: break-all;">' . e($joinUrl) . '</a>
                    </p>
                </div>
                <div style="background: rgba(255,255,255,0.02); padding: 18px 28px; text-align: center; border-top: 1px solid rgba(255,255,255,0.06); font-size: 12px; color: #64748b;">
                    Legals Forum &bull; Ghana\'s Leading Legal Research & Analytics Platform
                </div>
            </div>
        </body>
        </html>';

        try {
            Mail::html($html, function ($message) use ($recipientEmail, $subject) {
                $message->to($recipientEmail)
                    ->subject($subject);
            });
            return true;
        } catch (\Throwable $e) {
            \Log::warning("Could not dispatch team invite email to {$recipientEmail}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Collaborator requests subscription plan upgrade or billing permission from Account Holder.
     */
    public function requestBillingPlan(Request $request)
    {
        $user = Auth::user();

        if (!$user->isTeamMember()) {
            return response()->json([
                'success' => false,
                'message' => 'Only team collaborators can request plan changes from an account holder.'
            ], 403);
        }

        $request->validate([
            'plan_id' => 'required|exists:subscriptions,id',
            'note' => 'nullable|string|max:500',
        ]);

        $membership = $user->teamMembership;
        if (!$membership) {
            return response()->json(['success' => false, 'message' => 'Team membership not found.'], 404);
        }

        $targetPlan = Subscription::findOrFail($request->plan_id);

        $membership->update([
            'billing_request_plan_id' => $targetPlan->id,
            'billing_request_note' => trim($request->note),
            'billing_request_status' => 'pending',
            'billing_requested_at' => now(),
        ]);

        $owner = $user->getTeamOwner();
        $ownerName = $owner ? trim($owner->name . ' ' . $owner->lname) : 'Account Holder';

        return response()->json([
            'success' => true,
            'message' => "Upgrade request for {$targetPlan->type} sent to {$ownerName}! You will be notified when granted.",
            'plan_type' => $targetPlan->type,
        ]);
    }

    /**
     * Account Holder grants or revokes billing permission for a team member.
     */
    public function toggleBillingPermission(Request $request, $id)
    {
        $owner = Auth::user();
        if (!$owner->isTeamOwner()) {
            return redirect()->back()->with('error', 'Only the primary Account Holder can manage team billing permissions.');
        }

        $member = $owner->teamMembers()->findOrFail($id);
        $newPermission = !$member->can_manage_billing;

        $member->update([
            'can_manage_billing' => $newPermission,
        ]);

        $memberName = $member->member ? trim($member->member->name . ' ' . $member->member->lname) : $member->email;
        $statusText = $newPermission ? 'granted' : 'revoked';

        return redirect()->back()->with('status', "Billing permission successfully {$statusText} for {$memberName}.");
    }

    /**
     * Account Holder dismisses or approves a collaborator's plan request.
     */
    public function respondBillingRequest(Request $request, $id)
    {
        $owner = Auth::user();
        if (!$owner->isTeamOwner()) {
            return redirect()->back()->with('error', 'Only the primary Account Holder can respond to plan requests.');
        }

        $member = $owner->teamMembers()->findOrFail($id);
        $action = $request->input('action', 'dismiss');

        if ($action === 'grant_and_approve') {
            $member->update([
                'can_manage_billing' => true,
                'billing_request_status' => 'approved',
            ]);
            $memberName = $member->member ? trim($member->member->name . ' ' . $member->member->lname) : $member->email;
            return redirect()->back()->with('status', "Billing permission granted to {$memberName}. They can now complete the subscription upgrade.");
        } else {
            $member->update([
                'billing_request_status' => 'rejected',
            ]);
            return redirect()->back()->with('status', 'Plan upgrade request dismissed.');
        }
    }
}
