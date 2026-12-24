<?php

namespace App;

use Illuminate\Notifications\Notifiable;
use Carbon\Carbon;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Schema;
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
        'admin_role', 'admin_permissions', 'admin_status', 'status_reason', 'status_updated_at',
        'researcher_type', 'researcher_type_other', 'id_card_no', 'year_of_completion', 'institution', 'registration_locked', 'reclaimed_at', 'data_migration_snapshot', 'in_all_users',
        'is_demo_mode', 'demo_started_at', 'demo_custom_end_at', 'demo_custom_total_days', 'demo_extended', 'demo_used',
        'demo_expiry_notified_at', 'demo_extension_started_notified_at', 'demo_extension_notified_at', 'demo_final_expired_notified_at'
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
        'registration_locked' => 'boolean',
        'reclaimed_at' => 'datetime',
        'data_migration_snapshot' => 'array',
        'in_all_users' => 'boolean',
        'admin_permissions' => 'array',
        'status_updated_at' => 'datetime',
        'is_demo_mode' => 'boolean',
        'demo_started_at' => 'datetime',
        'demo_custom_end_at' => 'datetime',
        'demo_custom_total_days' => 'integer',
        'demo_extended' => 'boolean',
        'demo_used' => 'boolean',
        'demo_expiry_notified_at' => 'datetime',
        'demo_extension_started_notified_at' => 'datetime',
        'demo_extension_notified_at' => 'datetime',
        'demo_final_expired_notified_at' => 'datetime',
    ];

    public const SUPER_ADMIN_EMAIL = 'info@legalsforum.com';

    public const ADMIN_STATUS_ACTIVE = 'active';
    public const ADMIN_STATUS_SUSPENDED = 'suspended';
    public const ADMIN_STATUS_BLOCKED = 'blocked';

    /**
     * Granular admin privileges assignable by the Super Admin.
     *
     * @var array<string, array<string, string>>
     */
    public const ADMIN_PRIVILEGES = [
        'dashboard' => [
            'label' => 'Dashboard & Operating Mode',
            'description' => 'View dashboard analytics and switch between Standard & Researcher Event modes.',
            'icon' => 'fa-chart-pie',
        ],
        'users' => [
            'label' => 'Users Management & Impersonation',
            'description' => 'View, edit, verify, export, impersonate, and manage registered users.',
            'icon' => 'fa-users',
        ],
        'guest_monitor' => [
            'label' => 'Guest Access Monitor',
            'description' => 'Track and export Continue as Guest telemetry logs.',
            'icon' => 'fa-user-secret',
        ],
        'bulk_emails' => [
            'label' => 'Bulk Emails & Campaigns',
            'description' => 'Compose, schedule, send, and manage bulk email campaigns.',
            'icon' => 'fa-envelopes-bulk',
        ],
        'sent_emails' => [
            'label' => 'Sent Emails Log',
            'description' => 'Inspect sent emails archive and delivery HTML previews.',
            'icon' => 'fa-paper-plane',
        ],
        'notifications' => [
            'label' => 'Notifications & Support Replies',
            'description' => 'Read system alerts, respond to user complaints, and manage notifications.',
            'icon' => 'fa-bell',
        ],
        'news_blog' => [
            'label' => 'News, Articles & Blog',
            'description' => 'Publish, edit, feature, and moderate news articles and blog posts.',
            'icon' => 'fa-newspaper',
        ],
        'legal_content' => [
            'label' => 'Laws, Constitution, Case Laws & PDF Library',
            'description' => 'Manage Acts, Constitutional articles, Judgments, PDFs, and Legal Categories.',
            'icon' => 'fa-gavel',
        ],
        'site_appearance' => [
            'label' => 'Homepage, Menus, Job Cards & Tours',
            'description' => 'Edit homepage settings, custom slides, navigation menus, chatrooms, researcher types, and guided tours.',
            'icon' => 'fa-sliders',
        ],
        'ads' => [
            'label' => 'Advertisements & Sidebar Ads',
            'description' => 'Approve, reject, pause, and configure ad campaigns and durations.',
            'icon' => 'fa-rectangle-ad',
        ],
        'subscriptions_payments' => [
            'label' => 'Subscriptions, Gates & Payment Gateways',
            'description' => 'Manage subscription plans, demo settings, registration gates, reading limits, and Flutterwave/Alexpay.',
            'icon' => 'fa-credit-card',
        ],
        'system_security' => [
            'label' => 'Maintenance Mode & 2FA Settings',
            'description' => 'Toggle platform maintenance mode and manage global Admin 2FA policy.',
            'icon' => 'fa-shield-halved',
        ],
    ];

    /**
     * Role presets with default privilege sets for sub-administrators.
     *
     * @var array<string, array<string, mixed>>
     */
    public const ADMIN_ROLE_PRESETS = [
        'administrator' => [
            'label' => 'Administrator',
            'description' => 'Full operational access across all modules (cannot manage other admins).',
            'permissions' => [
                'dashboard', 'users', 'guest_monitor', 'bulk_emails', 'sent_emails',
                'notifications', 'news_blog', 'legal_content', 'site_appearance',
                'ads', 'subscriptions_payments', 'system_security',
            ],
        ],
        'content_manager' => [
            'label' => 'Content Manager',
            'description' => 'Manage Laws, Constitutions, Case Laws, PDF Library, News, and Blog.',
            'permissions' => ['dashboard', 'legal_content', 'news_blog'],
        ],
        'user_manager' => [
            'label' => 'User & Support Manager',
            'description' => 'Manage users, guest monitor, notifications, and communications.',
            'permissions' => ['dashboard', 'users', 'guest_monitor', 'notifications', 'bulk_emails', 'sent_emails'],
        ],
        'marketing_manager' => [
            'label' => 'Marketing & Ads Manager',
            'description' => 'Manage email campaigns, ads, homepage appearance, and news.',
            'permissions' => ['dashboard', 'bulk_emails', 'sent_emails', 'ads', 'site_appearance', 'news_blog'],
        ],
        'billing_manager' => [
            'label' => 'Billing & Subscriptions Manager',
            'description' => 'Manage user subscriptions, plans, demo rules, and payment gateways.',
            'permissions' => ['dashboard', 'users', 'subscriptions_payments'],
        ],
        'custom' => [
            'label' => 'Custom Privileges',
            'description' => 'Tailored subset of privileges selected manually.',
            'permissions' => [],
        ],
    ];

    protected static bool $adminRbacColumnsChecked = false;

    /**
     * Existing emails that must always be blocked from re-registering via /register.
     *
     * @var array<int, string>
     */
    public const PROTECTED_REGISTRATION_EMAILS = [
        'rahabcaroleasaremensah@gmail.com',
        'kgefynn@gmail.com',
        'ampofoevelyn5@gmail.com',
        'fritz@builtstudios.org',
        'blessbaniryaraye@gmail.com',
        'angelboadi95@gmail.com',
        'davidanukpor@gmail.com',
        'psalm900@yahoo.com',
        'mrrfreedom99@gmail.com',
        'info@legalsforum.com',
        'adjeteyannanmichael@gmail.com',
        'ezekielcipher@gmail.com',
        'fruitful2.pcf6@gmail.com',
        'ampahkojodavid01@gmail.com',
        'rubyatiley5@gmail.com',
    ];

    protected static bool $registrationLockColumnChecked = false;
    protected static bool $directoryPartitionColumnChecked = false;
    protected static bool $demoOverrideColumnsChecked = false;
    protected static bool $dataMigrationSnapshotColumnChecked = false;

    /**
     * Exact seed email allowlist that belongs under "All Users" (others live in "Data").
     *
     * @var array<int, string>
     */
    public const ALL_USERS_SEED_EMAILS = [
        'mrrfreedom99@gmail.com',
        'psalm900@yahoo.com',
        'davidanukpor@gmail.com',
        'angelboadi95@gmail.com',
        'blessbaniryaraye@gmail.com',
        'fritz@builtstudios.org',
        'ampofoevelyn5@gmail.com',
        'fritzackumey@gmail.com',
        'kgefynn@gmail.com',
        'rahabcaroleasaremensah@gmail.com',
        'rubyatiley5@gmail.com',
        'ampahkojodavid01@gmail.com',
        'fruitful2.pcf6@gmail.com',
        'ezekielcipher@gmail.com',
        'adjeteyannanmichael@gmail.com',
        'info@legalsforum.com',
    ];

    protected static function booted()
    {
        static::creating(function (self $user) {
            if (
                !array_key_exists('in_all_users', $user->getAttributes())
                || $user->getAttributes()['in_all_users'] === null
            ) {
                try {
                    if (Schema::hasColumn('users', 'in_all_users')) {
                        $user->in_all_users = true;
                    }
                } catch (\Throwable $e) {
                    // Ignore if schema check is unavailable during early bootstrap
                }
            }
        });
    }

    /**
     * Ensure the in_all_users partition column exists and is backfilled for existing accounts.
     */
    public static function ensureDirectoryPartitionColumn(): void
    {
        if (static::$directoryPartitionColumnChecked) {
            return;
        }

        static::$directoryPartitionColumnChecked = true;

        try {
            if (!Schema::hasColumn('users', 'in_all_users')) {
                Schema::table('users', function (Blueprint $table) {
                    $table->boolean('in_all_users')->default(false)->index()->after('reclaimed_at');
                });
                static::backfillActiveDirectoryEmails();
            } else {
                static::syncNewRegistrationsToAllUsers();
            }
        } catch (\Throwable $e) {
            logger()->warning('Could not verify in_all_users column: ' . $e->getMessage());
        }
    }

    /**
     * Mark the 16 seed allowlist accounts and any reclaimed or newly registered accounts as belonging to All Users.
     */
    public static function backfillActiveDirectoryEmails(): void
    {
        if (!Schema::hasColumn('users', 'in_all_users')) {
            return;
        }

        $emails = array_values(array_unique(array_map(
            static fn (string $email): string => strtolower(trim($email)),
            self::ALL_USERS_SEED_EMAILS
        )));
        $placeholders = implode(',', array_fill(0, count($emails), '?'));

        self::query()
            ->where(function ($q) use ($placeholders, $emails) {
                $q->whereRaw("LOWER(TRIM(email)) IN ({$placeholders})", $emails);
                if (Schema::hasColumn('users', 'reclaimed_at')) {
                    $q->orWhereNotNull('reclaimed_at');
                }
            })
            ->update(['in_all_users' => true]);

        static::syncNewRegistrationsToAllUsers();
    }

    /**
     * Promote a legacy Data user into All Users as migrated, recording their migration timestamp.
     */
    public function migrateFromDataToAllUsers(?Carbon $migratedAt = null): bool
    {
        if ($this->isAdmin()) {
            return false;
        }

        if (!Schema::hasColumn('users', 'in_all_users')) {
            return false;
        }

        $changed = false;
        $wasInData = !(bool) $this->in_all_users;

        if ($wasInData) {
            $this->in_all_users = true;
            $changed = true;
        }

        if (Schema::hasColumn('users', 'registration_locked') && !$this->registration_locked) {
            $this->registration_locked = true;
            $changed = true;
        }

        if (
            $wasInData
            && Schema::hasColumn('users', 'reclaimed_at')
            && empty($this->reclaimed_at)
            && !in_array(strtolower(trim((string) $this->email)), self::ALL_USERS_SEED_EMAILS, true)
        ) {
            $this->reclaimed_at = $migratedAt ? $migratedAt->copy() : Carbon::now();
            $changed = true;
        }

        if ($changed) {
            $this->save();
        }

        return $changed;
    }

    /**
     * Ensure any reclaimed accounts, newly registered accounts created since the registration lock
     * rollout (2026-12-16), and returning legacy Data users activated after the Dec 18 partition
     * are promoted into All Users without pulling inactive pre-Dec-18 legacy Data rows.
     */
    public static function syncNewRegistrationsToAllUsers(): void
    {
        if (!Schema::hasColumn('users', 'in_all_users')) {
            return;
        }

        $hasReclaimed = Schema::hasColumn('users', 'reclaimed_at');
        $hasRegLocked = Schema::hasColumn('users', 'registration_locked');

        if ($hasReclaimed || $hasRegLocked) {
            self::query()
                ->where(function ($q) {
                    $q->where('in_all_users', false)
                      ->orWhereNull('in_all_users');
                })
                ->where(function ($q) use ($hasReclaimed, $hasRegLocked) {
                    if ($hasReclaimed) {
                        $q->whereNotNull('reclaimed_at');
                    }
                    if ($hasRegLocked) {
                        $method = $hasReclaimed ? 'orWhere' : 'where';
                        $q->{$method}(function ($lockedQuery) {
                            $lockedQuery->where('registration_locked', true)
                                        ->where('created_at', '>=', '2026-12-16 00:00:00');
                        });
                    }
                })
                ->update(['in_all_users' => true]);
        }

        $partitionCutoff = '2026-12-18 17:00:00';
        $hasVerifiedAt = Schema::hasColumn('users', 'email_verified_at');
        $hasDemoStartedAt = Schema::hasColumn('users', 'demo_started_at');

        if ($hasVerifiedAt || $hasDemoStartedAt) {
            $returningUsers = self::query()
                ->where(function ($q) {
                    $q->where('in_all_users', false)
                      ->orWhereNull('in_all_users');
                })
                ->where(function ($q) use ($hasVerifiedAt, $hasDemoStartedAt, $partitionCutoff) {
                    if ($hasVerifiedAt) {
                        $q->where('email_verified_at', '>=', $partitionCutoff);
                    }
                    if ($hasDemoStartedAt) {
                        $method = $hasVerifiedAt ? 'orWhere' : 'where';
                        $q->{$method}('demo_started_at', '>=', $partitionCutoff);
                    }
                })
                ->get();

            $cutoffCarbon = Carbon::parse($partitionCutoff);
            foreach ($returningUsers as $returningUser) {
                if ($returningUser->isAdmin()) {
                    continue;
                }

                $migratedAt = null;
                if ($hasVerifiedAt && $returningUser->email_verified_at) {
                    $verifiedAt = Carbon::parse($returningUser->email_verified_at);
                    if ($verifiedAt->greaterThanOrEqualTo($cutoffCarbon)) {
                        $migratedAt = $verifiedAt;
                    }
                }
                if (!$migratedAt && $hasDemoStartedAt && $returningUser->demo_started_at) {
                    $demoAt = Carbon::parse($returningUser->demo_started_at);
                    if ($demoAt->greaterThanOrEqualTo($cutoffCarbon)) {
                        $migratedAt = $demoAt;
                    }
                }

                $returningUser->migrateFromDataToAllUsers($migratedAt ?: Carbon::now());
            }
        }

        try {
            if (Schema::hasTable('admin_notifications')) {
                $signupNotifications = AdminNotification::where('type', 'signup')
                    ->where('created_at', '>=', $partitionCutoff)
                    ->get();

                foreach ($signupNotifications as $notification) {
                    $data = is_array($notification->data) ? $notification->data : [];
                    $notifiedUser = null;

                    if (!empty($data['user_id'])) {
                        $notifiedUser = self::find($data['user_id']);
                    }
                    if (!$notifiedUser && !empty($data['email'])) {
                        $notifiedUser = self::findByNormalizedEmail((string) $data['email']);
                    }

                    if ($notifiedUser && !$notifiedUser->isAdmin() && !(bool) $notifiedUser->in_all_users) {
                        $notifiedUser->migrateFromDataToAllUsers($notification->created_at ?: Carbon::now());
                    }
                }
            }
        } catch (\Throwable $e) {
            logger()->warning('Could not sync signup notifications to All Users: ' . $e->getMessage());
        }
    }

    /**
     * Ensure custom demo override columns exist on users.
     */
    public static function ensureDemoOverrideColumns(): void
    {
        if (static::$demoOverrideColumnsChecked) {
            return;
        }

        static::$demoOverrideColumnsChecked = true;

        try {
            if (!Schema::hasColumn('users', 'demo_custom_end_at')) {
                Schema::table('users', function (Blueprint $table) {
                    $table->timestamp('demo_custom_end_at')->nullable()->after('demo_started_at');
                });
            }
            if (!Schema::hasColumn('users', 'demo_custom_total_days')) {
                Schema::table('users', function (Blueprint $table) {
                    $table->unsignedInteger('demo_custom_total_days')->nullable()->after('demo_custom_end_at');
                });
            }
        } catch (\Throwable $e) {
            logger()->warning('Could not verify demo override columns: ' . $e->getMessage());
        }
    }

    /**
     * Ensure the registration_locked column exists and protected emails are locked.
     */
    public static function ensureRegistrationLockColumn(): void
    {
        if (static::$registrationLockColumnChecked) {
            return;
        }

        static::$registrationLockColumnChecked = true;

        try {
            if (!Schema::hasColumn('users', 'registration_locked')) {
                Schema::table('users', function (Blueprint $table) {
                    $table->boolean('registration_locked')->default(false)->after('email_verified_at');
                });
                static::backfillProtectedRegistrationLocks();
            }
            if (!Schema::hasColumn('users', 'reclaimed_at')) {
                Schema::table('users', function (Blueprint $table) {
                    $table->timestamp('reclaimed_at')->nullable()->after('registration_locked');
                });
            }
        } catch (\Throwable $e) {
            logger()->warning('Could not verify registration_locked column: ' . $e->getMessage());
        }
    }

    /**
     * Ensure the data_migration_snapshot JSON column exists on users.
     */
    public static function ensureDataMigrationSnapshotColumn(): void
    {
        if (static::$dataMigrationSnapshotColumnChecked) {
            return;
        }

        static::$dataMigrationSnapshotColumnChecked = true;

        try {
            if (!Schema::hasColumn('users', 'data_migration_snapshot')) {
                Schema::table('users', function (Blueprint $table) {
                    $table->json('data_migration_snapshot')->nullable()->after('reclaimed_at');
                });
            }
        } catch (\Throwable $e) {
            logger()->warning('Could not verify data_migration_snapshot column: ' . $e->getMessage());
        }
    }

    /**
     * Build a structured before/after snapshot comparing a legacy Data record against new registration inputs.
     */
    public static function buildDataMigrationSnapshot(self $existingUser, array $newAttributes): array
    {
        $clean = static function ($value): ?string {
            if ($value === null) {
                return null;
            }
            $str = preg_replace('/\s+/u', ' ', trim((string) $value));
            if ($str === '' || strcasecmp($str, 'N/A') === 0) {
                return null;
            }
            return $str;
        };

        $formatRole = static function (?string $role): ?string {
            if ($role === null) {
                return null;
            }
            $lower = strtolower($role);
            $map = [
                'lawyer' => 'Lawyer',
                'researcher' => 'Researcher',
                'student' => 'Student',
            ];
            return $map[$lower] ?? ucfirst($lower);
        };

        $resolveProfession = static function ($type, $other) use ($clean): ?string {
            $t = $clean($type);
            if ($t === null) {
                return null;
            }
            if (strcasecmp($t, 'Other') === 0) {
                return $clean($other) ?? 'Other';
            }
            return $t;
        };

        $previousRaw = [
            'name' => $clean($existingUser->name),
            'lname' => $clean($existingUser->lname),
            'user_type' => $clean($existingUser->user_type),
            'profession' => $resolveProfession($existingUser->researcher_type, $existingUser->researcher_type_other),
            'country' => $clean($existingUser->country),
            'phone' => $clean($existingUser->phone),
            'institution' => $clean($existingUser->institution),
            'id_card_no' => $clean($existingUser->id_card_no),
            'year_of_completion' => $clean($existingUser->year_of_completion),
        ];

        $registeredRaw = [
            'name' => $clean($newAttributes['name'] ?? null),
            'lname' => $clean($newAttributes['lname'] ?? null),
            'user_type' => $clean($newAttributes['user_type'] ?? null),
            'profession' => $resolveProfession($newAttributes['researcher_type'] ?? null, $newAttributes['researcher_type_other'] ?? null),
            'country' => $clean($newAttributes['country'] ?? null),
            'phone' => $clean($newAttributes['phone'] ?? null),
            'institution' => $clean($newAttributes['institution'] ?? null),
            'id_card_no' => $clean($newAttributes['id_card_no'] ?? null),
            'year_of_completion' => $clean($newAttributes['year_of_completion'] ?? null),
        ];

        $fieldDefs = [
            'name' => ['label' => 'First Name', 'always' => true],
            'lname' => ['label' => 'Last Name', 'always' => true],
            'user_type' => ['label' => 'Account Role', 'always' => true],
            'profession' => ['label' => 'Profession', 'always' => false],
            'country' => ['label' => 'Country', 'always' => true],
            'phone' => ['label' => 'Phone / Contact', 'always' => true],
            'institution' => ['label' => 'Institution', 'always' => false],
            'id_card_no' => ['label' => 'ID Card No.', 'always' => false],
            'year_of_completion' => ['label' => 'Year of Completion', 'always' => false],
        ];

        $fields = [];
        $changedCount = 0;
        $addedCount = 0;
        $matchedCount = 0;

        foreach ($fieldDefs as $key => $meta) {
            $prevVal = $previousRaw[$key];
            $newVal = $registeredRaw[$key];

            if (!$meta['always'] && $prevVal === null && $newVal === null) {
                continue;
            }

            if ($prevVal === null && $newVal === null) {
                $status = 'matched';
                $matchedCount++;
            } elseif ($prevVal === null && $newVal !== null) {
                $status = 'added';
                $addedCount++;
            } elseif ($prevVal !== null && $newVal === null) {
                $status = 'removed';
                $changedCount++;
            } elseif (self::migrationFieldValuesMatch($key, $prevVal, $newVal, $previousRaw['country'], $registeredRaw['country'])) {
                $status = 'matched';
                $matchedCount++;
            } else {
                $status = 'changed';
                $changedCount++;
            }

            $fields[] = [
                'key' => $key,
                'label' => $meta['label'],
                'previous' => $key === 'user_type' ? $formatRole($prevVal) : $prevVal,
                'new' => $key === 'user_type' ? $formatRole($newVal) : $newVal,
                'status' => $status,
            ];
        }

        return [
            'captured_at' => Carbon::now()->toIso8601String(),
            'email' => strtolower(trim((string) $existingUser->email)),
            'previous' => $previousRaw,
            'registered' => $registeredRaw,
            'fields' => $fields,
            'changed_count' => $changedCount,
            'added_count' => $addedCount,
            'matched_count' => $matchedCount,
        ];
    }

    /**
     * Compare a single registration field value, normalizing phone formats (including Ghana 0/+233).
     */
    protected static function migrationFieldValuesMatch(
        string $key,
        string $prevVal,
        string $newVal,
        ?string $prevCountry,
        ?string $newCountry
    ): bool {
        if ($key === 'phone') {
            $canonicalPhone = static function (string $phone, ?string $country): string {
                $compact = preg_replace('/[\s\-\(\)\.]+/', '', trim($phone));
                $digits = preg_replace('/\D/', '', $compact);
                if ($digits === '') {
                    return '';
                }

                $isGhana = ($country && strcasecmp($country, 'Ghana') === 0)
                    || strpos($compact, '+233') === 0
                    || strpos($digits, '233') === 0;

                if ($isGhana) {
                    if (preg_match('/^2330(\d{9})$/', $digits, $m)) {
                        return '+233' . $m[1];
                    }
                    if (preg_match('/^233(\d{9})$/', $digits, $m)) {
                        return '+233' . $m[1];
                    }
                    if (preg_match('/^0(\d{9})$/', $digits, $m)) {
                        return '+233' . $m[1];
                    }
                    if (preg_match('/^(\d{9})$/', $digits, $m)) {
                        return '+233' . $m[1];
                    }
                }

                return (strpos($compact, '+') === 0 ? '+' : '') . $digits;
            };

            return $canonicalPhone($prevVal, $prevCountry) === $canonicalPhone($newVal, $newCountry);
        }

        return mb_strtolower(preg_replace('/\s+/u', ' ', trim($prevVal)))
            === mb_strtolower(preg_replace('/\s+/u', ' ', trim($newVal)));
    }

    /**
     * Return an enriched diff summary if this user migrated from Data with a captured snapshot.
     */
    public function getDataMigrationDiff(): ?array
    {
        $snapshot = $this->data_migration_snapshot;
        if (!is_array($snapshot) || empty($snapshot['fields']) || !is_array($snapshot['fields'])) {
            return null;
        }

        $fields = $snapshot['fields'];
        $changedFields = [];
        $addedFields = [];
        $matchedFields = [];
        $fieldMap = [];

        foreach ($fields as $field) {
            if (!is_array($field) || empty($field['key'])) {
                continue;
            }
            $fieldMap[$field['key']] = $field;
            $status = $field['status'] ?? 'matched';
            if ($status === 'changed' || $status === 'removed') {
                $changedFields[] = $field;
            } elseif ($status === 'added') {
                $addedFields[] = $field;
            } else {
                $matchedFields[] = $field;
            }
        }

        $changedCount = count($changedFields);
        $addedCount = count($addedFields);
        $matchedCount = count($matchedFields);

        return [
            'captured_at' => $snapshot['captured_at'] ?? null,
            'email' => $snapshot['email'] ?? strtolower(trim((string) $this->email)),
            'fields' => $fields,
            'field_map' => $fieldMap,
            'changed_fields' => $changedFields,
            'added_fields' => $addedFields,
            'matched_fields' => $matchedFields,
            'changed_count' => $changedCount,
            'added_count' => $addedCount,
            'matched_count' => $matchedCount,
            'has_changes' => $changedCount > 0,
            'all_matched' => $changedCount === 0,
        ];
    }

    /**
     * Mark protected emails and administrator accounts as registration_locked = true.
     */
    public static function backfillProtectedRegistrationLocks(): void
    {
        if (!Schema::hasColumn('users', 'registration_locked')) {
            return;
        }

        $protected = self::PROTECTED_REGISTRATION_EMAILS;
        $placeholders = implode(',', array_fill(0, count($protected), '?'));

        self::query()
            ->where(function ($q) use ($placeholders, $protected) {
                $q->whereRaw("LOWER(TRIM(email)) IN ({$placeholders})", $protected)
                  ->orWhere('role_id', 1)
                  ->orWhere('email', 'admin@admin.com')
                  ->orWhereRaw('LOWER(user_type) = ?', ['admin'])
                  ->orWhere('email', 'like', '%@admin.com%')
                  ->orWhere('email', 'like', '%admin@%');
            })
            ->update(['registration_locked' => true]);
    }

    /**
     * Find a user by case-insensitive trimmed email.
     */
    public static function findByNormalizedEmail(?string $email): ?self
    {
        $normalized = strtolower(trim((string) $email));
        if ($normalized === '') {
            return null;
        }

        return self::query()
            ->whereRaw('LOWER(TRIM(email)) = ?', [$normalized])
            ->first();
    }

    /**
     * Determine whether an existing user account is locked from re-registering.
     */
    public function isRegistrationLocked(): bool
    {
        if ((bool) $this->registration_locked === true) {
            return true;
        }

        $normalized = strtolower(trim((string) $this->email));
        if (in_array($normalized, self::PROTECTED_REGISTRATION_EMAILS, true)) {
            return true;
        }

        return $this->isAdmin();
    }

    /**
     * Determine whether an existing user record can be reclaimed/overridden once via /register.
     */
    public static function canReclaimForRegistration(?self $user): bool
    {
        return $user !== null && !$user->isRegistrationLocked();
    }

    public function setExpiry(){
        if ($this->subscription_expiry < Carbon::today()) {
            return true;
        }
        return false;
    }

    /**
     * Ensure RBAC columns exist on users and sync the Super Admin record safely.
     */
    public static function ensureAdminRbacColumns(): void
    {
        if (static::$adminRbacColumnsChecked) {
            return;
        }

        static::$adminRbacColumnsChecked = true;

        try {
            $added = false;
            if (!Schema::hasColumn('users', 'admin_role')) {
                Schema::table('users', function (Blueprint $table) {
                    $table->string('admin_role', 60)->nullable()->after('role_id');
                });
                $added = true;
            }
            if (!Schema::hasColumn('users', 'admin_permissions')) {
                Schema::table('users', function (Blueprint $table) {
                    $table->text('admin_permissions')->nullable()->after('admin_role');
                });
                $added = true;
            }
            if (!Schema::hasColumn('users', 'admin_status')) {
                Schema::table('users', function (Blueprint $table) {
                    $table->string('admin_status', 20)->default('active')->after('admin_permissions');
                });
                $added = true;
            }
            if (!Schema::hasColumn('users', 'status_reason')) {
                Schema::table('users', function (Blueprint $table) {
                    $table->string('status_reason', 255)->nullable()->after('admin_status');
                });
                $added = true;
            }
            if (!Schema::hasColumn('users', 'status_updated_at')) {
                Schema::table('users', function (Blueprint $table) {
                    $table->timestamp('status_updated_at')->nullable()->after('status_reason');
                });
                $added = true;
            }

            if ($added) {
                static::syncSuperAdminAccount();
            }
        } catch (\Throwable $e) {
            logger()->warning('Could not verify admin RBAC columns: ' . $e->getMessage());
        }
    }

    /**
     * Ensure info@legalsforum.com is configured as the main Super Admin and existing admins have default RBAC values.
     */
    public static function syncSuperAdminAccount(): void
    {
        if (!Schema::hasColumn('users', 'admin_role')) {
            return;
        }

        $superAdmin = self::findByNormalizedEmail(self::SUPER_ADMIN_EMAIL);
        if ($superAdmin) {
            $superAdmin->role_id = 1;
            $superAdmin->admin_role = 'super_admin';
            $superAdmin->admin_permissions = null;
            $superAdmin->admin_status = self::ADMIN_STATUS_ACTIVE;
            $superAdmin->status_reason = null;
            if (Schema::hasColumn('users', 'registration_locked')) {
                $superAdmin->registration_locked = true;
            }
            if (empty($superAdmin->email_verified_at)) {
                $superAdmin->email_verified_at = Carbon::now();
            }
            if (in_array(trim((string) $superAdmin->name), ['', 'Admin'], true)) {
                $superAdmin->name = 'Super';
            }
            if (in_array(trim((string) $superAdmin->lname), ['', 'User'], true)) {
                $superAdmin->lname = 'Admin';
            }
            $superAdmin->save();
        }

        // Default existing non-super admins (role_id = 1 or admin@admin.com) to administrator + active
        self::query()
            ->where(function ($q) {
                $q->where('role_id', 1)
                  ->orWhere('email', 'admin@admin.com');
            })
            ->whereRaw('LOWER(TRIM(email)) != ?', [self::SUPER_ADMIN_EMAIL])
            ->where(function ($q) {
                $q->whereNull('admin_role')->orWhere('admin_role', '');
            })
            ->update([
                'admin_role' => 'administrator',
                'admin_status' => self::ADMIN_STATUS_ACTIVE,
            ]);
    }

    public function isSuperAdmin(): bool
    {
        return strtolower(trim((string) $this->email)) === self::SUPER_ADMIN_EMAIL;
    }

    public function isAdmin()
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        return (int) $this->role_id === 1
            || $this->email === 'admin@admin.com'
            || (isset($this->user_type) && strtolower((string) $this->user_type) === 'admin')
            || (isset($this->role) && strtolower((string) $this->role) === 'admin')
            || !empty($this->admin_role);
    }

    /**
     * Resolve the Super Admin user ID used as the lower boundary for the active directory.
     */
    public static function getActiveUsersCutoffId(): ?int
    {
        $superAdmin = self::findByNormalizedEmail(self::SUPER_ADMIN_EMAIL);

        return $superAdmin ? (int) $superAdmin->id : null;
    }

    /**
     * Scope query to users assigned to All Users (seed allowlist, migrated Data users, and new registrations).
     */
    public function scopeActiveDirectory($query)
    {
        self::ensureDirectoryPartitionColumn();

        return $query->where('users.in_all_users', true);
    }

    /**
     * Scope query to archived/Data users not yet in All Users.
     */
    public function scopeDataArchive($query)
    {
        self::ensureDirectoryPartitionColumn();

        return $query->where(function ($q) {
            $q->where('users.in_all_users', false)
              ->orWhereNull('users.in_all_users');
        });
    }

    /**
     * Determine whether this user originally belonged to Data and migrated into All Users upon registering.
     */
    public function isMigratedFromData(): bool
    {
        $normalizedEmail = strtolower(trim((string) $this->email));

        return !empty($this->reclaimed_at)
            && !in_array($normalizedEmail, self::ALL_USERS_SEED_EMAILS, true);
    }

    /**
     * Scope query to existing/legacy accounts that re-registered via one-time override.
     */
    public function scopeWelcomeBack($query)
    {
        self::ensureRegistrationLockColumn();

        return $query->whereNotNull('reclaimed_at');
    }

    /**
     * Scope query to administrator accounts matching isAdmin().
     */
    public function scopeAdmins($query)
    {
        self::ensureAdminRbacColumns();

        return $query->where(function ($q) {
            $q->where('role_id', 1)
              ->orWhereRaw('LOWER(TRIM(email)) = ?', [self::SUPER_ADMIN_EMAIL])
              ->orWhere('email', 'admin@admin.com')
              ->orWhereRaw('LOWER(user_type) = ?', ['admin'])
              ->orWhere(function ($ar) {
                  $ar->whereNotNull('admin_role')->where('admin_role', '!=', '');
              });
        });
    }

    public function isSuspended(): bool
    {
        return !$this->isSuperAdmin() && ($this->admin_status ?? self::ADMIN_STATUS_ACTIVE) === self::ADMIN_STATUS_SUSPENDED;
    }

    public function isBlocked(): bool
    {
        return !$this->isSuperAdmin() && ($this->admin_status ?? self::ADMIN_STATUS_ACTIVE) === self::ADMIN_STATUS_BLOCKED;
    }

    public function isSuspendedOrBlocked(): bool
    {
        return $this->isSuspended() || $this->isBlocked();
    }

    /**
     * Resolve effective privilege keys for this admin user.
     *
     * @return array<int, string>
     */
    public function getEffectiveAdminPermissions(): array
    {
        $allKeys = array_keys(self::ADMIN_PRIVILEGES);

        if ($this->isSuperAdmin()) {
            return $allKeys;
        }

        if (is_array($this->admin_permissions)) {
            return array_values(array_intersect($this->admin_permissions, $allKeys));
        }

        $roleKey = (string) ($this->admin_role ?: 'administrator');
        if (isset(self::ADMIN_ROLE_PRESETS[$roleKey])) {
            return self::ADMIN_ROLE_PRESETS[$roleKey]['permissions'];
        }

        return $allKeys;
    }

    public function hasAdminPermission(string $permission): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        if (!$this->isAdmin() || $this->isSuspendedOrBlocked()) {
            return false;
        }

        return in_array($permission, $this->getEffectiveAdminPermissions(), true);
    }

    public function getAdminRoleLabel(): string
    {
        if ($this->isSuperAdmin()) {
            return 'Super Admin';
        }

        $roleKey = (string) ($this->admin_role ?: 'administrator');
        if (isset(self::ADMIN_ROLE_PRESETS[$roleKey]['label'])) {
            return self::ADMIN_ROLE_PRESETS[$roleKey]['label'];
        }

        return ucwords(str_replace('_', ' ', $roleKey));
    }

    public function getFirstPermittedAdminRoute(): string
    {
        if ($this->isSuperAdmin() || $this->hasAdminPermission('dashboard')) {
            return 'admin.dashboard';
        }

        $map = [
            'users' => 'admin.users.index',
            'guest_monitor' => 'admin.guest-clicks.index',
            'bulk_emails' => 'admin.bulk-emails.index',
            'sent_emails' => 'admin.sent-emails.index',
            'notifications' => 'admin.notifications.index',
            'news_blog' => 'admin.news.index',
            'legal_content' => 'admin.laws.index',
            'site_appearance' => 'admin.homepage-settings.index',
            'ads' => 'admin.ads.campaigns',
            'subscriptions_payments' => 'admin.subscriptions.index',
            'system_security' => 'admin.maintenance-settings.index',
        ];

        foreach ($map as $perm => $routeName) {
            if ($this->hasAdminPermission($perm)) {
                return $routeName;
            }
        }

        return 'admin.profile.index';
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
                        ->orWhere('email', 'admin@admin.com');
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
     * Resolve the account whose subscription or demo plan governs this user's workspace.
     * Accepted team collaborators without their own active subscription inherit the primary owner's plan.
     */
    public function getEffectivePlanOwner(): User
    {
        if ($this->check_subscription && $this->subscription_expiry && Carbon::parse($this->subscription_expiry)->isFuture()) {
            return $this;
        }

        if ($this->isTeamMember()) {
            $owner = $this->getTeamOwner();
            if ($owner) {
                return $owner;
            }
        }

        return $this;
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
     * Personal notifications for this user (team invite acceptances, demo expiry alerts, etc.).
     */
    public function userNotifications()
    {
        return $this->hasMany(UserNotification::class, 'user_id');
    }

    /**
     * Check whether this user is currently on an active Demo or Extension period.
     */
    public function isActiveDemoAccount(): bool
    {
        return (bool) ($this->is_demo_mode && $this->demo_started_at && ($this->isDemoActive() || $this->isDemoExtensionActive()));
    }

    /**
     * Check whether this user's demo + extension window has ended and awaits Premium subscription (not suspended).
     */
    public function hasExpiredDemoAwaitingSubscription(): bool
    {
        if ($this->isAdmin() || $this->hasActiveSubscription() || $this->isActiveDemoAccount()) {
            return false;
        }

        $planOwner = $this->getEffectivePlanOwner();
        if ($planOwner->id !== $this->id && ($planOwner->hasActiveSubscription() || $planOwner->isActiveDemoAccount())) {
            return false;
        }
        if ($planOwner->demo_custom_end_at) {
            return $planOwner->demo_custom_end_at->isPast();
        }
        if (!$planOwner->demo_used || !$planOwner->demo_started_at) {
            return false;
        }

        $demoDays = max(1, (int) DemoSetting::get('demo_duration_days', 60));
        $extensionDays = max(1, (int) DemoSetting::get('demo_extension_days', 15));

        return $planOwner->demo_started_at->copy()->addDays($demoDays + $extensionDays)->isPast();
    }

    /**
     * Check whether this user holds an active, non-expired paid subscription of their own.
     */
    public function hasActiveOwnSubscription(): bool
    {
        return (bool) (
            $this->check_subscription
            && $this->subscription_id
            && $this->subscription_expiry
            && Carbon::parse($this->subscription_expiry)->endOfDay()->isFuture()
        );
    }

    /**
     * Check if user is an active Account Holder (holds a non-expired paid multi-user subscription).
     */
    public function isPaidAccountHolder(): bool
    {
        if (!$this->hasActiveOwnSubscription()) {
            return false;
        }

        $sub = ($this->relationLoaded('subscription') && $this->subscription)
            ? $this->subscription
            : Subscription::find($this->subscription_id);

        return $sub !== null && (int) $sub->max_users > 1;
    }

    /**
     * Scope query to active Account Holders (non-expired paid multi-user subscribers).
     */
    public function scopePaidAccountHolders($query)
    {
        return $query->where('check_subscription', 1)
            ->whereNotNull('subscription_id')
            ->whereNotNull('subscription_expiry')
            ->whereDate('subscription_expiry', '>=', Carbon::today())
            ->whereHas('subscription', function ($q) {
                $q->where('max_users', '>', 1);
            });
    }

    /**
     * Effective maximum team seat limit for this user's workspace (3 users for Demo accounts).
     */
    public function getTeamSeatLimit(): int
    {
        if ($this->hasActiveOwnSubscription()) {
            $sub = Subscription::find($this->subscription_id);
            return $sub ? max(1, (int) $sub->max_users) : 1;
        }

        if ($this->isActiveDemoAccount() && !$this->isTeamMember()) {
            return max(1, (int) DemoSetting::get('demo_max_team_users', 3));
        }

        if ($this->isTeamMember()) {
            $owner = $this->getTeamOwner();
            return $owner ? $owner->getTeamSeatLimit() : 1;
        }

        return 1;
    }

    /**
     * Check if user is the primary owner of a multi-user team plan (active paid multi-user or active 3-seat demo).
     */
    public function isTeamOwner(): bool
    {
        if ($this->isPaidAccountHolder()) {
            return true;
        }

        if ($this->isActiveDemoAccount() && !$this->isTeamMember() && $this->getTeamSeatLimit() > 1) {
            return true;
        }

        return false;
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
     * Check if user has full platform access (Admin, Active Paid Subscription, Active Demo, or Team Collaboration).
     */
    public function hasFullAccess()
    {
        if ($this->isAdmin()) {
            return true;
        }
        if ($this->hasActiveSubscription()) {
            return true;
        }
        if ($this->isDemoActive() || $this->isDemoExtensionActive()) {
            return true;
        }

        // Accepted invitees on a team whose owner is on an active Demo/Extension also get active collaboration access
        $membership = $this->teamMembership()->with('owner')->first();
        if ($membership && $membership->owner && $membership->owner->isActiveDemoAccount()) {
            return true;
        }

        return false;
    }

    /**
     * Resolve effective demo end timestamp (respecting Super Admin custom overrides).
     */
    public function getDemoEndDate(): ?Carbon
    {
        if ($this->demo_custom_end_at) {
            return $this->demo_custom_end_at->copy();
        }

        if (!$this->demo_started_at) {
            return null;
        }

        $demoDays = (int) DemoSetting::get('demo_duration_days', 60);
        $extDays = $this->demo_extended ? (int) DemoSetting::get('demo_extension_days', 15) : 0;

        return $this->demo_started_at->copy()->addDays($demoDays + $extDays);
    }

    /**
     * Grant, increase, set, or expire a user's demo duration (Super Admin override).
     */
    public function grantOrUpdateDemoDays(int $days, string $mode = 'add'): void
    {
        self::ensureDemoOverrideColumns();

        $baseDays = max(1, (int) DemoSetting::get('demo_duration_days', 60));
        $extDays = max(1, (int) DemoSetting::get('demo_extension_days', 15));

        if ($mode === 'expire' || ($mode === 'set' && $days <= 0)) {
            $this->is_demo_mode = false;
            $this->demo_extended = true;
            $this->demo_used = true;
            if (!$this->demo_started_at) {
                $this->demo_started_at = now();
            }
            $this->demo_custom_end_at = now()->subSecond();
            $this->save();
            return;
        }

        $days = max(1, $days);
        $currentEnd = $this->getDemoEndDate();

        if ($mode === 'add' && $this->is_demo_mode && $currentEnd && $currentEnd->isFuture()) {
            $newEnd = $currentEnd->copy()->addDays($days);
            $prevTotal = $this->demo_custom_total_days
                ? (int) $this->demo_custom_total_days
                : ($baseDays + ($this->demo_extended ? $extDays : 0));
            $newTotal = max($days, $prevTotal + $days);
        } else {
            $this->demo_started_at = now();
            $newEnd = now()->addDays($days);
            $newTotal = $days;
        }

        $this->is_demo_mode = true;
        $this->demo_used = true;
        $this->demo_extended = false;
        $this->demo_custom_end_at = $newEnd;
        $this->demo_custom_total_days = $newTotal;
        $this->demo_expiry_notified_at = null;
        $this->demo_extension_started_notified_at = null;
        $this->demo_extension_notified_at = null;
        $this->demo_final_expired_notified_at = null;
        $this->save();
    }

    /**
     * Check if the user's main demo period is still active.
     */
    public function isDemoActive()
    {
        if (!$this->is_demo_mode) {
            return false;
        }
        if ($this->demo_custom_end_at) {
            return $this->demo_custom_end_at->isFuture();
        }
        if (!$this->demo_started_at) {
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
        if ($this->demo_custom_end_at) {
            return false;
        }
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
        if ($this->demo_custom_end_at) {
            return $this->demo_custom_end_at->isPast();
        }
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
        if ($this->demo_custom_end_at) {
            if (!$this->is_demo_mode || $this->demo_custom_end_at->isPast()) {
                return 0;
            }
            return max(1, (int) ceil(now()->diffInSeconds($this->demo_custom_end_at, false) / 86400));
        }
        if (!$this->is_demo_mode || !$this->demo_started_at) {
            return 0;
        }
        $demoDays = (int) DemoSetting::get('demo_duration_days', 60);
        $extensionDays = $this->demo_extended ? (int) DemoSetting::get('demo_extension_days', 15) : 0;
        $endDate = $this->demo_started_at->copy()->addDays($demoDays + $extensionDays);
        return max(0, (int) now()->diffInDays($endDate, false));
    }

    /**
     * Remaining whole days (rounded up) in the main Demo Duration window.
     */
    public function demoMainRemainingDays(): int
    {
        if ($this->demo_custom_end_at) {
            if (!$this->is_demo_mode || $this->demo_custom_end_at->isPast()) {
                return 0;
            }
            return max(1, (int) ceil(now()->diffInSeconds($this->demo_custom_end_at, false) / 86400));
        }
        if (!$this->is_demo_mode || !$this->demo_started_at) {
            return 0;
        }
        $demoDays = max(1, (int) DemoSetting::get('demo_duration_days', 60));
        $endDate = $this->demo_started_at->copy()->addDays($demoDays);
        if ($endDate->isPast()) {
            return 0;
        }
        return max(1, (int) ceil(now()->diffInSeconds($endDate, false) / 86400));
    }

    /**
     * Remaining whole days (rounded up) in the Demo Extension Duration window.
     */
    public function demoExtensionRemainingDays(): int
    {
        if ($this->demo_custom_end_at) {
            return 0;
        }
        if (!$this->is_demo_mode || !$this->demo_started_at || !$this->demo_extended) {
            return 0;
        }
        $demoDays = max(1, (int) DemoSetting::get('demo_duration_days', 60));
        $extensionDays = max(1, (int) DemoSetting::get('demo_extension_days', 15));
        $endDate = $this->demo_started_at->copy()->addDays($demoDays + $extensionDays);
        if ($endDate->isPast()) {
            return 0;
        }
        return max(1, (int) ceil(now()->diffInSeconds($endDate, false) / 86400));
    }

    /**
     * Activate demo mode for this user.
     */
    public function startDemo()
    {
        $this->update([
            'is_demo_mode' => true,
            'demo_started_at' => now(),
            'demo_custom_end_at' => null,
            'demo_custom_total_days' => null,
            'demo_extended' => false,
            'demo_used' => true,
            'demo_expiry_notified_at' => null,
            'demo_extension_started_notified_at' => null,
            'demo_extension_notified_at' => null,
            'demo_final_expired_notified_at' => null,
        ]);
    }

    /**
     * Mark demo + extension as expired without suspending the account or wiping its role.
     */
    public function expireDemoToGuest()
    {
        $this->update([
            'is_demo_mode' => false,
            'demo_extended' => true,
            'demo_used' => true,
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

        if ($this->demo_custom_end_at) {
            $customTotal = max(1, (int) ($this->demo_custom_total_days ?: $baseDays));
            $endDate = $this->demo_custom_end_at->copy();
            $remaining = ($this->is_demo_mode && $endDate->isFuture())
                ? max(1, (int) ceil(now()->diffInSeconds($endDate, false) / 86400))
                : 0;
            $isExpired = ($remaining <= 0) || !$this->is_demo_mode;
            $isActive = !$isExpired;
            $daysDone = $isExpired ? $customTotal : max(0, min($customTotal, $customTotal - $remaining));

            return [
                'days_done' => $daysDone,
                'total_days' => $customTotal,
                'remaining' => $remaining,
                'is_active' => $isActive,
                'is_expired' => $isExpired,
                'is_not_started' => false,
                'status' => $isActive ? 'active' : 'expired',
                'label' => "{$daysDone}/{$customTotal} days",
                'extended' => (bool) $this->demo_extended,
            ];
        }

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
