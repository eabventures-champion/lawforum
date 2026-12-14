<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    public const ROLE_STUDENT = 'student';
    public const ROLE_RESEARCHER = 'researcher';
    public const ROLE_LAWYER = 'lawyer';

    protected $table = 'subscriptions';

    protected $fillable = [
        'type',
        'target_role',
        'currency',
        'price',
        'duration',
        'duration_text',
        'no_downloads',
        'max_users',
        'highlight_text',
        'features',
        'general_notes',
        'specific_notes',
        'badge',
        'button_text',
        'is_active',
        'is_button_disabled',
        'is_popular',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'duration' => 'integer',
        'no_downloads' => 'integer',
        'max_users' => 'integer',
        'is_active' => 'boolean',
        'is_button_disabled' => 'boolean',
        'is_popular' => 'boolean',
        'features' => 'array',
    ];

    /**
     * Valid role keys for separate subscription catalogs.
     */
    public static function validRoles(): array
    {
        return [
            self::ROLE_STUDENT,
            self::ROLE_RESEARCHER,
            self::ROLE_LAWYER,
        ];
    }

    /**
     * Available role assignment options for subscription plans.
     */
    public static function roleOptions(): array
    {
        return [
            self::ROLE_STUDENT => 'Students',
            self::ROLE_RESEARCHER => 'Researchers',
            self::ROLE_LAWYER => 'Lawyers',
        ];
    }

    /**
     * Per-role theme, copy, and feature template metadata.
     */
    public static function roleMeta(?string $role = null): array
    {
        $all = [
            self::ROLE_STUDENT => [
                'key' => self::ROLE_STUDENT,
                'label' => 'Students',
                'singular' => 'Student',
                'icon' => 'fa-solid fa-graduation-cap',
                'accent' => '#2563eb',
                'accent_light' => '#60a5fa',
                'badge' => 'Student Subscription Plans',
                'hero_title' => 'Academic <span>Legal Research</span> Plans for Students',
                'hero_desc' => "Student-friendly access to Ghana's 1992 Constitution, statutes, decided cases, study notes, and audio reading for LLB & Ghana School of Law.",
                'admin_desc' => 'Manage academic pricing tiers tailored for law students (semester and annual study passes).',
                'default_features' => [
                    'Free Access to 1992 Constitution & Pre-4th Republic Laws',
                    'Download up to 40 documents (4th Republic Laws & Cases) per semester',
                    'Exam-ready case citations & section bookmarking',
                    'Personal study notes with PDF & Word exports',
                    '24/7 mobile, tablet & campus access',
                ],
            ],
            self::ROLE_RESEARCHER => [
                'key' => self::ROLE_RESEARCHER,
                'label' => 'Researchers',
                'singular' => 'Researcher',
                'icon' => 'fa-solid fa-microscope',
                'accent' => '#7c3aed',
                'accent_light' => '#a78bfa',
                'badge' => 'Researcher Subscription Plans',
                'hero_title' => 'Deep Archive <span>Legal Research</span> for Scholars',
                'hero_desc' => 'Unlock historical Pre-1992 ordinances, Post-1992 Acts, international constitutions, curated PDF library, and citation exports.',
                'admin_desc' => 'Manage research tiers for legal scholars, academics, and institutional policy researchers.',
                'default_features' => [
                    'Free Access and Downloads to Constitution and Pre-4th Republic Laws',
                    'Download up to 100 documents (4th Republic Laws and Cases)',
                    'High-Speed Official PDF Document Downloads',
                    'Search Filter & Section Bookmarking',
                    'Personal Document Notes & Annotations',
                ],
            ],
            self::ROLE_LAWYER => [
                'key' => self::ROLE_LAWYER,
                'label' => 'Lawyers',
                'singular' => 'Lawyer',
                'icon' => 'fa-solid fa-gavel',
                'accent' => '#0f766e',
                'accent_light' => '#10b981',
                'badge' => 'Lawyer & Chambers Subscription Plans',
                'hero_title' => 'Chambers-Grade <span>Legal Intelligence</span> for Counsel',
                'hero_desc' => 'Full Supreme Court, Court of Appeal, and High Court judgments, consolidated statutes, and multi-seat collaboration for chambers.',
                'admin_desc' => 'Manage practitioner and chambers packages with solo and multi-seat team collaboration allowances.',
                'default_features' => [
                    'Full Supreme Court, Court of Appeal & High Court judgments',
                    'Official consolidated 4th Republic & Pre-1992 legislation downloads',
                    'Collaborative chambers seats & shared research notes',
                    'Split-View comparison & hands-free Audio Reader',
                    'Priority legal support & practitioner chatrooms',
                ],
            ],
        ];

        if ($role !== null) {
            return $all[$role] ?? $all[self::ROLE_RESEARCHER];
        }

        return $all;
    }

    /**
     * Scope query to a specific target role.
     */
    public function scopeForRole($query, string $role)
    {
        return $query->where('target_role', $role);
    }

    /**
     * Human-readable target role label.
     */
    public function getDisplayRoleAttribute(): string
    {
        if (empty($this->target_role)) {
            return 'Unassigned';
        }

        $options = self::roleOptions();

        return $options[$this->target_role] ?? ucfirst((string) $this->target_role);
    }

    /**
     * Get the array of features for this subscription plan.
     */
    public function getFeatureListAttribute(): array
    {
        if (!empty($this->features) && is_array($this->features)) {
            return array_values(array_filter(array_map('trim', $this->features)));
        }

        // Fallback for legacy records
        $list = [];
        if (!empty($this->general_notes)) {
            $list[] = trim($this->general_notes);
        }
        if (!empty($this->specific_notes)) {
            $list[] = trim($this->specific_notes);
        }
        $list[] = 'High-Speed Official PDF Document Downloads';
        $list[] = 'Search Filter & Section Bookmarking';
        $list[] = 'Personal Document Notes & Annotations';

        return $list;
    }

    /**
     * Get the display duration label (e.g. "for 3 months", "per year").
     */
    public function getDisplayDurationAttribute(): string
    {
        if (!empty($this->duration_text)) {
            return $this->duration_text;
        }

        $durationDays = (int) $this->duration;
        if ($durationDays >= 365) {
            return 'per year';
        } elseif ($durationDays >= 180) {
            return 'for 6 months';
        } elseif ($durationDays >= 90) {
            return 'for 3 months';
        } elseif ($durationDays >= 30) {
            return 'per month';
        }

        return 'per ' . $durationDays . ' days';
    }

    /**
     * Get the display highlight text (e.g. "Up to 50 document downloads").
     */
    public function getDisplayHighlightAttribute(): string
    {
        if (!empty($this->highlight_text)) {
            return $this->highlight_text;
        }

        if ((int) $this->no_downloads >= 10000) {
            return 'Unlimited document downloads';
        }

        return 'Up to ' . number_format($this->no_downloads) . ' document downloads';
    }

    /**
     * Get the display button text (defaults to "Subscribe Now").
     */
    public function getDisplayButtonTextAttribute(): string
    {
        return !empty($this->button_text) ? $this->button_text : 'Subscribe Now';
    }

    /**
     * Get human-readable seats/user limit (e.g. "1 User", "3 Team Users", "5 Team Users").
     */
    public function getDisplaySeatsAttribute(): string
    {
        $seats = (int) ($this->max_users ?: 1);
        if ($seats === 1) {
            return '1 User';
        }
        return $seats . ' Team Users';
    }
}
