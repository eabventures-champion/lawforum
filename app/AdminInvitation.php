<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AdminInvitation extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_ACCEPTED = 'accepted';
    public const STATUS_REVOKED = 'revoked';

    protected $table = 'admin_invitations';

    protected $fillable = [
        'email',
        'token',
        'admin_role',
        'admin_permissions',
        'note',
        'invited_by',
        'status',
        'accepted_user_id',
        'accepted_at',
        'expires_at',
    ];

    protected $casts = [
        'admin_permissions' => 'array',
        'accepted_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    protected static bool $tableChecked = false;

    public static function ensureTableExists(): void
    {
        if (static::$tableChecked) {
            return;
        }

        static::$tableChecked = true;

        try {
            if (!Schema::hasTable('admin_invitations')) {
                Schema::create('admin_invitations', function (Blueprint $table) {
                    $table->id();
                    $table->string('email')->index();
                    $table->string('token', 100)->unique();
                    $table->string('admin_role', 60)->default('administrator');
                    $table->text('admin_permissions')->nullable();
                    $table->text('note')->nullable();
                    $table->unsignedBigInteger('invited_by')->nullable();
                    $table->string('status', 20)->default('pending')->index();
                    $table->unsignedBigInteger('accepted_user_id')->nullable();
                    $table->timestamp('accepted_at')->nullable();
                    $table->timestamp('expires_at')->nullable();
                    $table->timestamps();
                });
            }
        } catch (\Throwable $e) {
            logger()->warning('Could not verify admin_invitations table: ' . $e->getMessage());
        }
    }

    public function inviter()
    {
        return $this->belongsTo(User::class, 'invited_by');
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }

    public function isUsable(): bool
    {
        return $this->isPending() && !$this->isExpired();
    }

    public function getRoleLabel(): string
    {
        $roleKey = (string) ($this->admin_role ?: 'administrator');
        if (isset(User::ADMIN_ROLE_PRESETS[$roleKey]['label'])) {
            return User::ADMIN_ROLE_PRESETS[$roleKey]['label'];
        }

        return ucwords(str_replace('_', ' ', $roleKey));
    }

    public function getSetupUrl(): string
    {
        return route('admin.invite.accept', $this->token);
    }

    /**
     * Resolve human-readable privilege labels for this invitation.
     *
     * @return array<int, string>
     */
    public function getPrivilegeLabels(): array
    {
        $perms = is_array($this->admin_permissions)
            ? $this->admin_permissions
            : (User::ADMIN_ROLE_PRESETS[$this->admin_role]['permissions'] ?? []);

        $labels = [];
        foreach ($perms as $key) {
            if (isset(User::ADMIN_PRIVILEGES[$key]['label'])) {
                $labels[] = User::ADMIN_PRIVILEGES[$key]['label'];
            }
        }

        return $labels;
    }
}
