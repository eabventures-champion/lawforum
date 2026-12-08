<?php

namespace App;

use Illuminate\Notifications\Notifiable;
use Carbon\Carbon;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\DemoSetting;

class User extends Authenticatable implements MustVerifyEmail
{
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password', 'phone', 'country', 'lname', 'check_subscription', 'subscription_id', 'subscription_expiry', 'role_id', 'user_type',
        'researcher_type', 'researcher_type_other', 'is_demo_mode', 'demo_started_at', 'demo_extended', 'demo_used'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_demo_mode' => 'boolean',
        'demo_started_at' => 'datetime',
        'demo_extended' => 'boolean',
        'demo_used' => 'boolean',
    ];

    public function setExpiry(){
        if ($this->subscription_expiry < Carbon::today()) {
            return true;
        }
        return false;
    }

    public function isAdmin()
    {
        return $this->role_id == 1 
            || $this->email === 'admin@admin.com'
            || (isset($this->user_type) && strtolower($this->user_type) === 'admin')
            || (isset($this->role) && strtolower($this->role) === 'admin')
            || (is_string($this->email) && strpos($this->email, '@admin.com') !== false)
            || (is_string($this->email) && strpos($this->email, 'admin@') !== false);
    }

    /**
     * Resolve valid, deduplicated administrator email addresses for admin notifications.
     *
     * @return array<int, string>
     */
    public static function getAdminEmails(): array
    {
        $candidates = [];

        try {
            $adminEmails = self::query()
                ->where(function ($query) {
                    $query->where('role_id', 1)
                        ->orWhereRaw('LOWER(user_type) = ?', ['admin'])
                        ->orWhere('email', 'admin@admin.com')
                        ->orWhere('email', 'like', '%@admin.com')
                        ->orWhere('email', 'like', 'admin@%');
                })
                ->pluck('email')
                ->all();

            $candidates = array_merge($candidates, $adminEmails);
        } catch (\Throwable $e) {
            logger()->warning('Unable to query admin user emails: ' . $e->getMessage());
        }

        $envAdminEmail = env('ADMIN_EMAIL');
        if (is_string($envAdminEmail) && trim($envAdminEmail) !== '') {
            $candidates[] = $envAdminEmail;
        }

        $uniqueEmails = [];
        foreach ($candidates as $email) {
            if (!is_string($email)) {
                continue;
            }
            $trimmed = trim($email);
            if ($trimmed !== '' && filter_var($trimmed, FILTER_VALIDATE_EMAIL)) {
                $uniqueEmails[strtolower($trimmed)] = $trimmed;
            }
        }

        if (empty($uniqueEmails)) {
            $fallback = config('mail.from.address');
            if (is_string($fallback)) {
                $trimmedFallback = trim($fallback);
                if ($trimmedFallback !== '' && filter_var($trimmedFallback, FILTER_VALIDATE_EMAIL)) {
                    $uniqueEmails[strtolower($trimmedFallback)] = $trimmedFallback;
                }
            }
        }

        return array_values($uniqueEmails);
    }

    /**
     * Check if the user may author blog posts (Admin, Researcher, Lawyer or Student).
     */
    public function canWriteBlog(): bool
    {
        // Admins, Researchers, Lawyers and Students may author blog posts
        return $this->isAdmin()
            || in_array(strtolower((string) $this->user_type), ['researcher', 'lawyer', 'student'], true);
    }

    /**
     * Blog posts authored by this user.
     */
    public function blogPosts()
    {
        return $this->hasMany(BlogPost::class, 'user_id');
    }

    /**
     * Check if user currently has an active, valid paid subscription (own or via team).
     */
    public function hasActiveSubscription()
    {
        if ($this->isAdmin()) {
            return true;
        }
        if ($this->check_subscription && $this->subscription_expiry && Carbon::parse($this->subscription_expiry)->isFuture()) {
            return true;
        }
        // Check if user is an accepted member of a team whose owner has an active subscription
        $membership = $this->teamMembership()->with('owner')->first();
        if ($membership && $membership->owner && $membership->owner->hasActiveSubscription()) {
            return true;
        }
        return false;
    }

    /**
     * Team members invited by this user (if this user is the primary subscriber).
     */
    public function teamMembers()
    {
        return $this->hasMany(SubscriptionTeamMember::class, 'owner_id');
    }

    /**
     * Team membership if this user joined someone else's subscription.
     */
    public function teamMembership()
    {
        return $this->hasOne(SubscriptionTeamMember::class, 'member_id')->where('status', 'accepted');
    }

    /**
     * Get the team owner User object for this user (self if owner, or owner model if member).
     */
    public function getTeamOwner()
    {
        if ($this->isTeamOwner()) {
            return $this;
        }
        $membership = $this->teamMembership()->with('owner')->first();
        if ($membership && $membership->owner) {
            return $membership->owner;
        }
        return null;
    }

    /**
     * The subscription plan assigned to the user.
     */
    public function subscription()
    {
        return $this->belongsTo(Subscription::class, 'subscription_id');
    }

    /**
     * Get the subscription plan model for this user (own or team owner's).
     */
    public function getSubscriptionPlan()
    {
        if ($this->relationLoaded('subscription') && $this->subscription) {
            return $this->subscription;
        }
        if ($this->subscription_id) {
            return Subscription::find($this->subscription_id);
        }
        return $this->getTeamSubscription();
    }

    /**
     * Get the subscription plan name / kind (e.g. Starter, Essential, Premium, Unlimited).
     */
    public function getSubscriptionPlanName(): ?string
    {
        $sub = $this->getSubscriptionPlan();
        return $sub ? $sub->type : null;
    }

    /**
     * Get the active Subscription model for this user (own or team owner's).
     */
    public function getTeamSubscription()
    {
        if ($this->subscription_id) {
            return Subscription::find($this->subscription_id);
        }
        $owner = $this->getTeamOwner();
        if ($owner && $owner->subscription_id) {
            return Subscription::find($owner->subscription_id);
        }
        return null;
    }

    /**
     * Check if user is the primary owner of a multi-user team plan.
     */
    public function isTeamOwner(): bool
    {
        if (!$this->check_subscription || !$this->subscription_id) {
            return false;
        }
        $sub = Subscription::find($this->subscription_id);
        return $sub && (int) $sub->max_users > 1;
    }

    /**
     * Check if user is an accepted member of someone else's team.
     */
    public function isTeamMember(): bool
    {
        return $this->teamMembership()->exists();
    }

    /**
     * Check if user belongs to any multi-user collaborative team (as owner or member).
     */
    public function isInTeam(): bool
    {
        return $this->isTeamOwner() || $this->isTeamMember();
    }

    /**
     * Check if user is authorized to manage or purchase subscriptions for their workspace.
     * Solo users & Team Owners have full billing authority.
     * Collaborators require explicit permission (can_manage_billing) granted by the Account Holder.
     */
    public function canManageTeamBilling(): bool
    {
        if ($this->isAdmin() || $this->isTeamOwner()) {
            return true;
        }

        if ($this->isTeamMember()) {
            $membership = $this->teamMembership;
            return (bool) ($membership && $membership->can_manage_billing);
        }

        return true;
    }

    /**
     * Get array of all user IDs in this user's team workspace.
     * Returns [$this->id] if solo user.
     */
    public function getTeamUserIds(): array
    {
        if ($this->isTeamOwner()) {
            $memberIds = $this->teamMembers()
                ->where('status', 'accepted')
                ->whereNotNull('member_id')
                ->pluck('member_id')
                ->toArray();
            return array_values(array_unique(array_merge([$this->id], $memberIds)));
        }

        if ($this->isTeamMember()) {
            $membership = $this->teamMembership()->with('owner.teamMembers')->first();
            if ($membership && $membership->owner) {
                $owner = $membership->owner;
                $peerIds = $owner->teamMembers()
                    ->where('status', 'accepted')
                    ->whereNotNull('member_id')
                    ->pluck('member_id')
                    ->toArray();
                return array_values(array_unique(array_merge([$owner->id, $this->id], $peerIds)));
            }
        }

        return [$this->id];
    }

    /**
     * Check if user has full platform access (Admin, Active Paid Subscription, or Active Demo).
     */
    public function hasFullAccess()
    {
        if ($this->isAdmin()) {
            return true;
        }
        if ($this->hasActiveSubscription()) {
            return true;
        }
        return $this->isDemoActive() || $this->isDemoExtensionActive();
    }

    /**
     * Check if the user's main demo period is still active.
     */
    public function isDemoActive()
    {
        if (!$this->is_demo_mode || !$this->demo_started_at) {
            return false;
        }
        $demoDays = (int) DemoSetting::get('demo_duration_days', 60);
        return $this->demo_started_at->copy()->addDays($demoDays)->isFuture();
    }

    /**
     * Check if the user is in the extension period (main demo expired, extension active).
     */
    public function isDemoExtensionActive()
    {
        if (!$this->is_demo_mode || !$this->demo_started_at || !$this->demo_extended) {
            return false;
        }
        $demoDays = (int) DemoSetting::get('demo_duration_days', 60);
        $extensionDays = (int) DemoSetting::get('demo_extension_days', 15);
        $extensionEnd = $this->demo_started_at->copy()->addDays($demoDays + $extensionDays);
        return $extensionEnd->isFuture() && !$this->isDemoActive();
    }

    /**
     * Check if both the demo and extension periods have expired.
     */
    public function isDemoExpired()
    {
        if (!$this->is_demo_mode || !$this->demo_started_at) {
            return false;
        }
        $demoDays = (int) DemoSetting::get('demo_duration_days', 60);
        $extensionDays = $this->demo_extended ? (int) DemoSetting::get('demo_extension_days', 15) : 0;
        return $this->demo_started_at->copy()->addDays($demoDays + $extensionDays)->isPast();
    }

    /**
     * Get the number of remaining days in the demo (including extension).
     */
    public function demoRemainingDays()
    {
        if (!$this->is_demo_mode || !$this->demo_started_at) {
            return 0;
        }
        $demoDays = (int) DemoSetting::get('demo_duration_days', 60);
        $extensionDays = $this->demo_extended ? (int) DemoSetting::get('demo_extension_days', 15) : 0;
        $endDate = $this->demo_started_at->copy()->addDays($demoDays + $extensionDays);
        return max(0, (int) now()->diffInDays($endDate, false));
    }

    /**
     * Activate demo mode for this user.
     */
    public function startDemo()
    {
        $this->update([
            'is_demo_mode' => true,
            'demo_started_at' => now(),
            'demo_used' => true,
        ]);
    }

    /**
     * Expire demo and downgrade user to guest access.
     */
    public function expireDemoToGuest()
    {
        $this->update([
            'is_demo_mode' => false,
            'user_type' => null,
        ]);
    }

    /**
     * Get demo duration stats: days done, total days, status, and formatted label.
     */
    public function getDemoDurationInfo()
    {
        if ($this->isAdmin()) {
            return null;
        }

        $baseDays = (int) DemoSetting::get('demo_duration_days', 60);
        $extDays = (int) DemoSetting::get('demo_extension_days', 15);
        $totalDays = $baseDays + ($this->demo_extended ? $extDays : 0);

        if (!$this->demo_started_at) {
            return [
                'days_done' => 0,
                'total_days' => $baseDays,
                'remaining' => 0,
                'is_active' => false,
                'is_expired' => false,
                'is_not_started' => true,
                'status' => 'not_started',
                'label' => "0/{$baseDays} days",
                'extended' => false,
            ];
        }

        $endDate = $this->demo_started_at->copy()->addDays($totalDays);
        $remaining = max(0, (int) now()->diffInDays($endDate, false));
        
        $isExpired = ($remaining <= 0) || !$this->is_demo_mode || $this->isDemoExpired();
        $isActive = !$isExpired && $this->is_demo_mode && ($remaining > 0);

        if ($isExpired) {
            $daysDone = $totalDays;
        } else {
            $daysDone = max(0, min($totalDays, $totalDays - $remaining));
        }

        return [
            'days_done' => $daysDone,
            'total_days' => $totalDays,
            'remaining' => $remaining,
            'is_active' => $isActive,
            'is_expired' => $isExpired,
            'is_not_started' => false,
            'status' => $isActive ? ($this->demo_extended ? 'extended' : 'active') : 'expired',
            'label' => "{$daysDone}/{$totalDays} days",
            'extended' => (bool) $this->demo_extended,
        ];
    }
}
