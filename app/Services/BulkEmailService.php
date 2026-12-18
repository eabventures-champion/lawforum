<?php

namespace App\Services;

use App\BulkEmailCampaign;
use App\BulkEmailRecipient;
use App\DemoSetting;
use App\Http\Controllers\Admin\UserController;
use App\SubscriptionTeamMember;
use App\User;
use Carbon\Carbon;
use DOMDocument;
use DOMElement;
use DOMXPath;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mime\Exception\RfcComplianceException;

class BulkEmailService
{
    public const DUMMY_DOMAINS = [
        'example.com',
        'example.org',
        'example.net',
        'test.com',
        'dummy.com',
        'domain.com',
        'mailinator.com',
        'invalid',
        'localhost',
    ];

    /** @var array<string, bool> */
    protected array $domainMxCache = [];

    protected ?bool $dnsAvailable = null;

    /** @var array<string, string> */
    protected array $preparedBodyCache = [];

    public static ?int $activeCampaignId = null;

    public static ?string $activeMailSource = null;

    /**
     * Build the User Eloquent query matching the target audience configuration.
     */
    public function buildAudienceQuery(string $audienceType, array $filters = []): Builder
    {
        $query = User::query();

        $excludeAdmins = array_key_exists('exclude_admins', $filters)
            ? (bool) $filters['exclude_admins']
            : ($audienceType !== 'selected');

        if ($excludeAdmins) {
            $query->where(function ($q) {
                $q->whereNull('role_id')->orWhere('role_id', '!=', 1);
            })->where(function ($q) {
                $q->whereNull('email')->orWhere('email', '!=', 'admin@admin.com');
            })->where(function ($q) {
                $q->whereNull('user_type')->orWhereRaw('LOWER(user_type) != ?', ['admin']);
            });
        }

        $excludedEmails = $this->normalizeEmailArray($filters['excluded_emails'] ?? []);
        if (!empty($excludedEmails)) {
            $placeholders = implode(',', array_fill(0, count($excludedEmails), '?'));
            $query->where(function ($q) use ($placeholders, $excludedEmails) {
                $q->whereNull('email')
                    ->orWhereRaw("LOWER(TRIM(email)) NOT IN ({$placeholders})", $excludedEmails);
            });
        }

        if ($audienceType === 'custom') {
            return $query->whereRaw('1 = 0');
        }

        if ($audienceType === 'selected') {
            $selectedIds = $this->normalizeIdArray($filters['selected_ids'] ?? []);
            if (empty($selectedIds)) {
                return $query->whereRaw('1 = 0');
            }
            return $query->whereIn('id', $selectedIds);
        }

        if ($audienceType !== 'segment') {
            return $query;
        }

        // Role / user_type
        if (!empty($filters['user_type'])) {
            $type = strtolower((string) $filters['user_type']);
            if ($type === 'legacy') {
                $query->where(function ($q) {
                    $q->whereNull('user_type')->orWhere('user_type', '');
                });
            } else {
                $query->whereRaw('LOWER(user_type) = ?', [$type]);
            }
        }

        // Subscription / demo status
        if (!empty($filters['subscription_status'])) {
            $subStatus = (string) $filters['subscription_status'];
            $demoDays = (int) DemoSetting::get('demo_duration_days', 60);
            $extDays = (int) DemoSetting::get('demo_extension_days', 15);

            if ($subStatus === 'active') {
                $query->where('check_subscription', 1)
                    ->whereNotNull('subscription_expiry')
                    ->where('subscription_expiry', '>=', Carbon::today());
            } elseif ($subStatus === 'inactive') {
                $query->where(function ($q) {
                    $q->where('check_subscription', '!=', 1)
                        ->orWhereNull('check_subscription')
                        ->orWhereNull('subscription_expiry')
                        ->orWhere('subscription_expiry', '<', Carbon::today());
                });
            } elseif ($subStatus === 'demo_active') {
                $cutoffBase = Carbon::now()->subDays($demoDays);
                $cutoffExt = Carbon::now()->subDays($demoDays + $extDays);
                $query->where('is_demo_mode', true)
                    ->whereNotNull('demo_started_at')
                    ->where(function ($q) use ($cutoffBase, $cutoffExt) {
                        $q->where('demo_started_at', '>', $cutoffBase)
                            ->orWhere(function ($q2) use ($cutoffExt) {
                                $q2->where('demo_extended', true)
                                    ->where('demo_started_at', '>', $cutoffExt);
                            });
                    });
            } elseif ($subStatus === 'demo_expired') {
                $cutoffBase = Carbon::now()->subDays($demoDays);
                $cutoffExt = Carbon::now()->subDays($demoDays + $extDays);
                $query->where('is_demo_mode', true)
                    ->whereNotNull('demo_started_at')
                    ->where(function ($q) use ($cutoffBase, $cutoffExt) {
                        $q->where(function ($q1) use ($cutoffBase) {
                            $q1->where(function ($qe) {
                                $qe->where('demo_extended', false)->orWhereNull('demo_extended');
                            })->where('demo_started_at', '<=', $cutoffBase);
                        })->orWhere(function ($q2) use ($cutoffExt) {
                            $q2->where('demo_extended', true)
                                ->where('demo_started_at', '<=', $cutoffExt);
                        });
                    });
            }
        }

        // Email verification status
        if (!empty($filters['verification_status'])) {
            if ($filters['verification_status'] === 'verified') {
                $query->whereNotNull('email_verified_at');
            } elseif ($filters['verification_status'] === 'unverified') {
                $query->whereNull('email_verified_at');
            }
        }

        // Country or continent region
        if (!empty($filters['country'])) {
            $query->where('country', $filters['country']);
        } elseif (!empty($filters['region'])) {
            $this->applyRegionFilter($query, (string) $filters['region']);
        }

        // Quick filter passed from Users Management tabs
        if (!empty($filters['quick_filter'])) {
            $qf = (string) $filters['quick_filter'];
            if ($qf === 'admins') {
                $query->admins();
            } elseif ($qf === 'data' || $qf === 'welcome_back') {
                $query->dataArchive();
            } elseif ($qf === 'with_phone') {
                $query->whereNotNull('phone')->where('phone', '<>', '')->where('phone', '<>', 'N/A');
            } elseif ($qf === 'email_only') {
                $query->where(function ($q) {
                    $q->whereNull('phone')->orWhere('phone', '')->orWhere('phone', 'N/A');
                });
            } elseif ($qf === 'account_holders') {
                $ownerIds = User::where('check_subscription', 1)
                    ->whereHas('subscription', function ($q) {
                        $q->where('max_users', '>', 1);
                    })->pluck('id')->all();
                $query->whereIn('id', !empty($ownerIds) ? $ownerIds : [0]);
            } elseif ($qf === 'collaborators') {
                $memberIds = SubscriptionTeamMember::where('status', 'accepted')
                    ->pluck('member_id')->filter()->unique()->all();
                $query->whereIn('id', !empty($memberIds) ? $memberIds : [0]);
            } elseif ($qf === 'teams') {
                $memberIds = SubscriptionTeamMember::where('status', 'accepted')
                    ->pluck('member_id')->filter()->unique()->all();
                $ownerIds = User::where('check_subscription', 1)
                    ->whereHas('subscription', function ($q) {
                        $q->where('max_users', '>', 1);
                    })->pluck('id')->all();
                $allTeamIds = array_unique(array_merge($memberIds, $ownerIds));
                $query->whereIn('id', !empty($allTeamIds) ? $allTeamIds : [0]);
            } else {
                $this->applyRegionFilter($query, $qf);
            }
        }

        // Free-text search
        if (!empty($filters['search'])) {
            $search = trim((string) $filters['search']);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('lname', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        return $query;
    }

    protected function applyRegionFilter(Builder $query, string $region): void
    {
        if ($region === 'Ghana') {
            $query->where('country', 'Ghana');
            return;
        }

        $continents = ['Africa', 'Asia', 'Europe', 'North America', 'South America', 'Oceania', 'Others'];
        if (!in_array($region, $continents, true)) {
            return;
        }

        $map = UserController::$countryToContinent;
        if ($region === 'Others') {
            $known = array_keys($map);
            $query->where(function ($q) use ($known) {
                $q->whereNotIn('country', $known)
                    ->orWhereNull('country')
                    ->orWhere('country', '')
                    ->orWhere('country', 'N/A');
            });
        } else {
            $countriesInContinent = array_keys(array_filter($map, fn ($c) => $c === $region));
            $query->whereIn('country', !empty($countriesInContinent) ? $countriesInContinent : ['__none__']);
        }
    }

    /**
     * Parse raw custom recipient text (newline, comma, or semicolon separated) into [['name' => ..., 'email' => ...], ...].
     *
     * @return array<int, array{name: string, email: string}>
     */
    public function parseCustomRecipients(string $raw): array
    {
        $raw = trim($raw);
        if ($raw === '') {
            return [];
        }

        $lines = preg_split('/\r\n|\r|\n/', $raw) ?: [];
        $parsed = [];

        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }

            // Support two-column CSV/paste on a single line: "Name, email@domain.com" or "email@domain.com, Name"
            $commaCount = substr_count($line, ',');
            if ($commaCount === 1 && strpos($line, ';') === false && strpos($line, '<') === false) {
                [$partA, $partB] = array_map('trim', explode(',', $line, 2));
                $aHasAt = strpos($partA, '@') !== false;
                $bHasAt = strpos($partB, '@') !== false;
                if ($aHasAt xor $bHasAt) {
                    $parsed[] = $bHasAt
                        ? ['name' => trim($partA, " \t\"'"), 'email' => trim($partB, " \t\"'")]
                        : ['name' => trim($partB, " \t\"'"), 'email' => trim($partA, " \t\"'")];
                    continue;
                }
            }

            $tokens = preg_split('/[,;]+/', $line) ?: [];
            foreach ($tokens as $token) {
                $token = trim($token);
                if ($token === '') {
                    continue;
                }

                if (preg_match('/^(.*?)<\s*([^<>]+?)\s*>$/', $token, $m)) {
                    $name = trim($m[1], " \t\"'");
                    $email = trim($m[2], " \t\"'");
                    $parsed[] = ['name' => $name, 'email' => $email];
                } else {
                    $parsed[] = ['name' => '', 'email' => trim($token, " \t\"'")];
                }
            }
        }

        return $parsed;
    }

    /**
     * Extract normalized custom recipient entries from campaign audience filters.
     *
     * @return array<int, array{name: string, email: string}>
     */
    public function extractCustomRecipientsFromFilters(array $filters): array
    {
        if (array_key_exists('custom_recipients_raw', $filters) && is_string($filters['custom_recipients_raw'])) {
            return $this->parseCustomRecipients($filters['custom_recipients_raw']);
        }

        $entries = $filters['custom_recipients'] ?? [];
        if (!is_array($entries)) {
            return [];
        }

        $normalized = [];
        foreach ($entries as $item) {
            if (is_array($item)) {
                $name = trim((string) ($item['name'] ?? ''));
                $email = trim((string) ($item['email'] ?? ''));
                if ($email !== '' || $name !== '') {
                    $normalized[] = ['name' => $name, 'email' => $email];
                }
            } elseif (is_string($item) && trim($item) !== '') {
                foreach ($this->parseCustomRecipients($item) as $parsed) {
                    $normalized[] = $parsed;
                }
            }
        }

        return $normalized;
    }

    /**
     * Preview matched audience counts, flagged emails, and sample rows.
     */
    public function previewAudience(string $audienceType, array $filters = []): array
    {
        $totalMatched = 0;
        $validCount = 0;
        $flaggedCount = 0;
        $duplicateCount = 0;
        $seenEmails = [];
        $sample = [];
        $excludedEmails = $this->normalizeEmailArray($filters['excluded_emails'] ?? []);
        $excludedLookup = array_fill_keys($excludedEmails, true);

        if ($audienceType === 'custom') {
            foreach ($this->extractCustomRecipientsFromFilters($filters) as $entry) {
                $rawEmail = $entry['email'];
                $normRaw = strtolower(trim($rawEmail));
                if ($normRaw !== '' && isset($excludedLookup[$normRaw])) {
                    continue;
                }

                $totalMatched++;
                $issue = $this->validateEmailPreSend($rawEmail, false);

                if ($issue !== null) {
                    $flaggedCount++;
                } else {
                    if (isset($seenEmails[$normRaw])) {
                        $duplicateCount++;
                    } else {
                        $seenEmails[$normRaw] = true;
                        $validCount++;
                    }
                }

                if (count($sample) < 5) {
                    $sample[] = [
                        'id' => null,
                        'name' => $entry['name'] !== '' ? $entry['name'] : 'External Recipient',
                        'email' => $rawEmail !== '' ? $rawEmail : '(no email)',
                        'country' => 'External',
                        'is_flagged' => $issue !== null,
                        'flag_reason' => $issue['message'] ?? null,
                    ];
                }
            }

            return [
                'total_matched' => $totalMatched,
                'valid_count' => $validCount,
                'flagged_count' => $flaggedCount,
                'duplicate_count' => $duplicateCount,
                'excluded_count' => count($excludedEmails),
                'sample' => $sample,
            ];
        }

        $query = $this->buildAudienceQuery($audienceType, $filters);

        (clone $query)
            ->select(['id', 'name', 'lname', 'email', 'country'])
            ->orderBy('id')
            ->chunkById(1000, function ($users) use (&$totalMatched, &$validCount, &$flaggedCount, &$duplicateCount, &$seenEmails, &$sample) {
                foreach ($users as $user) {
                    $totalMatched++;
                    $issue = $this->validateEmailPreSend($user->email, false);

                    if ($issue !== null) {
                        $flaggedCount++;
                    } else {
                        $norm = strtolower(trim((string) $user->email));
                        if (isset($seenEmails[$norm])) {
                            $duplicateCount++;
                        } else {
                            $seenEmails[$norm] = true;
                            $validCount++;
                        }
                    }

                    if (count($sample) < 5) {
                        $sample[] = [
                            'id' => $user->id,
                            'name' => trim(($user->name ?? '') . ' ' . ($user->lname ?? '')) ?: 'User #' . $user->id,
                            'email' => $user->email ?: '(no email)',
                            'country' => $user->country ?: 'N/A',
                            'is_flagged' => $issue !== null,
                            'flag_reason' => $issue['message'] ?? null,
                        ];
                    }
                }
            });

        return [
            'total_matched' => $totalMatched,
            'valid_count' => $validCount,
            'flagged_count' => $flaggedCount,
            'duplicate_count' => $duplicateCount,
            'excluded_count' => count($excludedEmails),
            'sample' => $sample,
        ];
    }

    /**
     * Snapshot matched users into bulk_email_recipients in 500-row bulk inserts.
     */
    public function populateRecipients(BulkEmailCampaign $campaign): int
    {
        BulkEmailRecipient::where('campaign_id', $campaign->id)
            ->where('status', BulkEmailRecipient::STATUS_PENDING)
            ->delete();

        $filters = $campaign->audience_filters ?? [];
        $skipInvalid = !empty($filters['skip_invalid']);
        $query = $this->buildAudienceQuery($campaign->audience_type, $filters);

        $seenValidEmails = [];
        $existingEmails = BulkEmailRecipient::where('campaign_id', $campaign->id)
            ->whereNotNull('email')
            ->pluck('email')
            ->all();
        foreach ($existingEmails as $ex) {
            $normEx = strtolower(trim((string) $ex));
            if ($normEx !== '') {
                $seenValidEmails[$normEx] = true;
            }
        }

        $now = now()->toDateTimeString();
        $excludedEmails = $this->normalizeEmailArray($filters['excluded_emails'] ?? []);
        $excludedLookup = array_fill_keys($excludedEmails, true);

        if ($campaign->audience_type === 'custom') {
            $entries = $this->extractCustomRecipientsFromFilters($filters);
            foreach (array_chunk($entries, 500) as $chunk) {
                $batch = [];
                foreach ($chunk as $entry) {
                    $rawEmail = trim((string) ($entry['email'] ?? ''));
                    $normRaw = strtolower($rawEmail);
                    if ($normRaw !== '' && isset($excludedLookup[$normRaw])) {
                        continue;
                    }
                    $cleanName = trim((string) ($entry['name'] ?? ''));
                    $issue = $this->validateEmailPreSend($rawEmail, false);

                    if ($issue !== null) {
                        if ($skipInvalid) {
                            continue;
                        }
                    } else {
                        if (isset($seenValidEmails[$normRaw])) {
                            continue;
                        }
                        $seenValidEmails[$normRaw] = true;
                    }

                    $batch[] = [
                        'campaign_id' => $campaign->id,
                        'user_id' => null,
                        'name' => $cleanName !== '' ? Str::limit($cleanName, 250, '') : null,
                        'email' => $rawEmail !== '' ? Str::limit($rawEmail, 250, '') : null,
                        'status' => BulkEmailRecipient::STATUS_PENDING,
                        'rejection_category' => null,
                        'error_message' => null,
                        'attempts' => 0,
                        'sent_at' => null,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }

                if (!empty($batch)) {
                    BulkEmailRecipient::insert($batch);
                }
            }

            $campaign->recalculateCounts();

            return (int) $campaign->total_recipients;
        }

        (clone $query)
            ->select(['id', 'name', 'lname', 'email'])
            ->orderBy('id')
            ->chunkById(500, function ($users) use ($campaign, $skipInvalid, &$seenValidEmails, $excludedLookup, $now) {
                $batch = [];
                foreach ($users as $user) {
                    $rawEmail = is_string($user->email) ? trim($user->email) : '';
                    $norm = strtolower($rawEmail);
                    if ($norm !== '' && isset($excludedLookup[$norm])) {
                        continue;
                    }
                    $issue = $this->validateEmailPreSend($rawEmail, false);

                    if ($issue !== null) {
                        if ($skipInvalid) {
                            continue;
                        }
                    } else {
                        if (isset($seenValidEmails[$norm])) {
                            continue;
                        }
                        $seenValidEmails[$norm] = true;
                    }

                    $fullName = trim(($user->name ?? '') . ' ' . ($user->lname ?? ''));

                    $batch[] = [
                        'campaign_id' => $campaign->id,
                        'user_id' => $user->id,
                        'name' => $fullName !== '' ? Str::limit($fullName, 250, '') : 'User #' . $user->id,
                        'email' => $rawEmail !== '' ? Str::limit($rawEmail, 250, '') : null,
                        'status' => BulkEmailRecipient::STATUS_PENDING,
                        'rejection_category' => null,
                        'error_message' => null,
                        'attempts' => 0,
                        'sent_at' => null,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }

                if (!empty($batch)) {
                    BulkEmailRecipient::insert($batch);
                }
            });

        $campaign->recalculateCounts();

        return (int) $campaign->total_recipients;
    }

    /**
     * Store an uploaded banner or inline image under public/uploads/bulk-emails,
     * downscale/compress it for fast email delivery, and mirror to DOCUMENT_ROOT if separate.
     */
    public function storeImage(UploadedFile $file): string
    {
        $dir = BulkEmailCampaign::UPLOAD_DIR;
        $absolute = public_path($dir);
        if (!File::isDirectory($absolute)) {
            File::makeDirectory($absolute, 0755, true);
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'jpg');
        $name = date('Ymd') . '_' . Str::random(20) . '.' . $ext;
        $file->move($absolute, $name);

        $savedPath = $absolute . DIRECTORY_SEPARATOR . $name;
        $name = $this->optimizeImageAtPath($savedPath, $absolute, $name);
        $savedPath = $absolute . DIRECTORY_SEPARATOR . $name;
        @chmod($savedPath, 0644);

        $this->mirrorImageToDocRoot($savedPath, $name);

        return $dir . '/' . $name;
    }

    /**
     * Convert any inline base64 data-URI images in editor HTML into optimized hosted image files.
     */
    public function externalizeDataUriImages(string $html): string
    {
        if (stripos($html, 'data:image/') === false) {
            return $html;
        }

        $dir = BulkEmailCampaign::UPLOAD_DIR;
        $absolute = public_path($dir);
        if (!File::isDirectory($absolute)) {
            File::makeDirectory($absolute, 0755, true);
        }

        return preg_replace_callback(
            '/src=(["\'])data:image\/(png|jpe?g|webp|gif);base64,([A-Za-z0-9+\/=\r\n]+)\1/i',
            function ($matches) use ($dir, $absolute) {
                $quote = $matches[1];
                $rawExt = strtolower($matches[2]);
                $ext = $rawExt === 'jpeg' ? 'jpg' : $rawExt;
                $binary = base64_decode(preg_replace('/\s+/', '', $matches[3]), true);
                if ($binary === false || strlen($binary) === 0) {
                    return $matches[0];
                }

                $name = date('Ymd') . '_' . Str::random(20) . '.' . $ext;
                $savedPath = $absolute . DIRECTORY_SEPARATOR . $name;
                if (@file_put_contents($savedPath, $binary) === false) {
                    return $matches[0];
                }

                $name = $this->optimizeImageAtPath($savedPath, $absolute, $name);
                $savedPath = $absolute . DIRECTORY_SEPARATOR . $name;
                @chmod($savedPath, 0644);
                $this->mirrorImageToDocRoot($savedPath, $name);

                return 'src=' . $quote . asset($dir . '/' . $name) . $quote;
            },
            $html
        );
    }

    /**
     * Downscale wide images (>1200px) and compress for fast email delivery using PHP GD.
     */
    protected function optimizeImageAtPath(string $savedPath, string $dir, string $filename): string
    {
        if (!extension_loaded('gd') || !is_file($savedPath)) {
            return $filename;
        }

        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            return $filename;
        }

        $info = @getimagesize($savedPath);
        if (!$info || empty($info[0]) || empty($info[1])) {
            return $filename;
        }

        [$origW, $origH] = [$info[0], $info[1]];
        $maxWidth = 1200;
        $needsResize = $origW > $maxWidth;
        $fileSize = @filesize($savedPath) ?: 0;

        if (!$needsResize && $fileSize > 0 && $fileSize <= 220 * 1024) {
            return $filename;
        }

        $srcImg = match ($ext) {
            'jpg', 'jpeg' => @imagecreatefromjpeg($savedPath),
            'png' => @imagecreatefrompng($savedPath),
            'webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($savedPath) : false,
            default => false,
        };

        if (!$srcImg) {
            return $filename;
        }

        $targetW = $needsResize ? $maxWidth : $origW;
        $targetH = $needsResize ? max(1, (int) round($origH * ($maxWidth / $origW))) : $origH;

        $dstImg = imagecreatetruecolor($targetW, $targetH);
        $hasTransparency = false;

        if ($ext === 'png' || $ext === 'webp') {
            $hasTransparency = $this->imageHasTransparency($srcImg, $origW, $origH);
            imagealphablending($dstImg, false);
            imagesavealpha($dstImg, true);
            $trans = imagecolorallocatealpha($dstImg, 0, 0, 0, 127);
            imagefilledrectangle($dstImg, 0, 0, $targetW - 1, $targetH - 1, $trans);
            imagealphablending($dstImg, true);
        }

        imagecopyresampled($dstImg, $srcImg, 0, 0, 0, 0, $targetW, $targetH, $origW, $origH);

        // Convert large opaque PNGs to JPEG to cut size dramatically for email delivery
        if ($ext === 'png' && !$hasTransparency && ($needsResize || $fileSize > 250 * 1024)) {
            $jpgName = pathinfo($filename, PATHINFO_FILENAME) . '.jpg';
            $jpgPath = $dir . DIRECTORY_SEPARATOR . $jpgName;
            if (@imagejpeg($dstImg, $jpgPath, 84)) {
                @unlink($savedPath);
                imagedestroy($srcImg);
                imagedestroy($dstImg);
                return $jpgName;
            }
        }

        if ($ext === 'jpg' || $ext === 'jpeg') {
            @imagejpeg($dstImg, $savedPath, 82);
        } elseif ($ext === 'png') {
            @imagepng($dstImg, $savedPath, 8);
        } elseif ($ext === 'webp' && function_exists('imagewebp')) {
            @imagewebp($dstImg, $savedPath, 82);
        }

        imagedestroy($srcImg);
        imagedestroy($dstImg);

        return $filename;
    }

    protected function imageHasTransparency($gdImage, int $w, int $h): bool
    {
        $stepX = max(1, (int) floor($w / 40));
        $stepY = max(1, (int) floor($h / 40));
        for ($y = 0; $y < $h; $y += $stepY) {
            for ($x = 0; $x < $w; $x += $stepX) {
                $rgba = @imagecolorat($gdImage, $x, $y);
                $alpha = ($rgba & 0x7F000000) >> 24;
                if ($alpha > 5) {
                    return true;
                }
            }
        }
        return false;
    }

    protected function mirrorImageToDocRoot(string $savedPath, string $filename): void
    {
        try {
            $docRoot = !empty($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;
            $pubRoot = realpath(public_path());
            if ($docRoot && $pubRoot && $docRoot !== $pubRoot) {
                $webDir = $docRoot . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'bulk-emails';
                if (!is_dir($webDir)) {
                    @mkdir($webDir, 0755, true);
                }
                if (is_dir($webDir) && is_writable($webDir)) {
                    $webFile = $webDir . DIRECTORY_SEPARATOR . $filename;
                    if (@copy($savedPath, $webFile)) {
                        @chmod($webFile, 0644);
                    }
                }
            }
        } catch (\Throwable $e) {
            // Public fallback route /uploads/bulk-emails/{filename} handles serving from public_path()
        }
    }

    /**
     * Safely delete an unused uploaded campaign image from public/ and DOCUMENT_ROOT mirror.
     */
    public function deleteImageByPath(?string $relativePath): bool
    {
        $relative = ltrim(trim((string) $relativePath), '/');
        if (
            $relative === ''
            || !Str::startsWith($relative, BulkEmailCampaign::UPLOAD_DIR . '/')
            || Str::contains($relative, ['..', '\\'])
        ) {
            return false;
        }

        // Never delete an image that is currently saved on any campaign
        if (BulkEmailCampaign::where('banner_image', $relative)->exists()) {
            return false;
        }

        $safeName = basename($relative);
        $deleted = false;

        $pubFile = public_path(BulkEmailCampaign::UPLOAD_DIR . '/' . $safeName);
        if (is_file($pubFile) && @unlink($pubFile)) {
            $deleted = true;
        }

        try {
            $docRoot = !empty($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;
            $pubRoot = realpath(public_path());
            if ($docRoot && $pubRoot && $docRoot !== $pubRoot) {
                $webFile = $docRoot . DIRECTORY_SEPARATOR . 'uploads'
                    . DIRECTORY_SEPARATOR . 'bulk-emails'
                    . DIRECTORY_SEPARATOR . $safeName;
                if (is_file($webFile) && @unlink($webFile)) {
                    $deleted = true;
                }
            }
        } catch (\Throwable $e) {
            // Ignore mirror cleanup error
        }

        return $deleted;
    }

    /**
     * Sanitize, inline-style (cached per body template), and personalize merge variables.
     */
    public function prepareEmailBody(string $bodyHtml, array $mergeVars = []): string
    {
        $cacheKey = hash('sha256', $bodyHtml);

        if (!isset($this->preparedBodyCache[$cacheKey])) {
            $clean = BlogHtmlSanitizer::clean($bodyHtml);
            if ($clean === '') {
                $this->preparedBodyCache[$cacheKey] = '';
            } else {
                $doc = new DOMDocument('1.0', 'UTF-8');
                $previous = libxml_use_internal_errors(true);
                $doc->loadHTML(
                    '<?xml encoding="UTF-8"><div id="__bulk_root">' . $clean . '</div>',
                    LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
                );
                libxml_clear_errors();
                libxml_use_internal_errors($previous);

                $xpath = new DOMXPath($doc);
                $root = $xpath->query('//div[@id="__bulk_root"]')->item(0);
                if (!$root) {
                    $this->preparedBodyCache[$cacheKey] = $clean;
                } else {
                    foreach (iterator_to_array($xpath->query('.//iframe', $root)) as $iframe) {
                        if ($iframe->parentNode) {
                            $iframe->parentNode->removeChild($iframe);
                        }
                    }

                    foreach (iterator_to_array($xpath->query('.//*', $root)) as $el) {
                        if (!$el instanceof DOMElement) {
                            continue;
                        }
                        $tag = strtolower($el->nodeName);
                        $classes = preg_split('/\s+/', (string) $el->getAttribute('class'));
                        $existingStyle = trim((string) $el->getAttribute('style'));
                        $extraStyle = '';

                        foreach ($classes as $cls) {
                            if ($cls === 'ql-align-center') {
                                $extraStyle .= 'text-align:center;';
                            } elseif ($cls === 'ql-align-right') {
                                $extraStyle .= 'text-align:right;';
                            } elseif ($cls === 'ql-align-justify') {
                                $extraStyle .= 'text-align:justify;';
                            } elseif (preg_match('/^ql-indent-([1-4])$/', $cls, $m)) {
                                $px = ((int) $m[1]) * 24;
                                $extraStyle .= "padding-left:{$px}px;";
                            }
                        }

                        if ($tag === 'p') {
                            $extraStyle .= 'margin:0 0 14px 0;line-height:1.65;color:#334155;font-size:15px;';
                        } elseif (in_array($tag, ['h1', 'h2', 'h3', 'h4'], true)) {
                            $size = $tag === 'h1' ? '22px' : ($tag === 'h2' ? '19px' : '16.5px');
                            $extraStyle .= "margin:20px 0 10px 0;font-weight:700;color:#0f172a;font-size:{$size};line-height:1.3;";
                        } elseif ($tag === 'blockquote') {
                            $extraStyle .= 'margin:16px 0;padding:12px 16px;border-left:4px solid #0f766e;background:#f8fafc;color:#475569;font-style:italic;border-radius:4px;';
                        } elseif ($tag === 'ul' || $tag === 'ol') {
                            $extraStyle .= 'margin:0 0 16px 0;padding-left:22px;color:#334155;font-size:15px;line-height:1.65;';
                        } elseif ($tag === 'li') {
                            $extraStyle .= 'margin-bottom:6px;';
                        } elseif ($tag === 'a') {
                            $extraStyle .= 'color:#0f766e;text-decoration:underline;font-weight:600;';
                            if ($el->hasAttribute('href')) {
                                $href = trim($el->getAttribute('href'));
                                if (Str::startsWith($href, '/') && !Str::startsWith($href, '//')) {
                                    $el->setAttribute('href', url($href));
                                }
                            }
                        } elseif ($tag === 'img') {
                            $extraStyle .= 'max-width:100%;height:auto;display:block;border-radius:8px;margin:14px auto;border:0;';
                            if ($el->hasAttribute('src')) {
                                $src = trim($el->getAttribute('src'));
                                if (Str::startsWith($src, '/') && !Str::startsWith($src, '//')) {
                                    $el->setAttribute('src', url($src));
                                }
                            }
                        } elseif ($tag === 'pre') {
                            $extraStyle .= 'background:#0f172a;color:#e2e8f0;padding:12px 14px;border-radius:8px;font-size:13px;overflow-x:auto;margin:14px 0;';
                        }

                        if ($extraStyle !== '') {
                            $combined = $existingStyle !== '' ? rtrim($existingStyle, ';') . ';' . $extraStyle : $extraStyle;
                            $el->setAttribute('style', $combined);
                        }
                    }

                    $out = '';
                    foreach (iterator_to_array($root->childNodes) as $child) {
                        $out .= $doc->saveHTML($child);
                    }
                    $this->preparedBodyCache[$cacheKey] = trim($out);
                }
            }
        }

        $template = $this->preparedBodyCache[$cacheKey];
        if ($template === '') {
            return '';
        }

        $firstName = e($mergeVars['first_name'] ?? 'Member');
        $fullName = e($mergeVars['full_name'] ?? 'Valued Member');
        $email = e($mergeVars['email'] ?? '');
        $country = e($mergeVars['country'] ?? 'Ghana');

        return preg_replace([
            '/\{\{\s*first_name\s*\}\}/i',
            '/\{\{\s*full_name\s*\}\}/i',
            '/\{\{\s*email\s*\}\}/i',
            '/\{\{\s*country\s*\}\}/i',
        ], [
            $firstName,
            $fullName,
            $email,
            $country,
        ], $template);
    }

    /**
     * Render final HTML, plain-text fallback, and personalized subject for a recipient.
     */
    public function renderEmailHtml(BulkEmailCampaign $campaign, array $mergeVars = []): array
    {
        $this->ensureBrandLogoInDocRoot();

        $firstName = $mergeVars['first_name'] ?? 'Member';
        $fullName = $mergeVars['full_name'] ?? 'Valued Member';
        $email = $mergeVars['email'] ?? '';
        $country = $mergeVars['country'] ?? 'Ghana';

        $subject = preg_replace([
            '/\{\{\s*first_name\s*\}\}/i',
            '/\{\{\s*full_name\s*\}\}/i',
            '/\{\{\s*email\s*\}\}/i',
            '/\{\{\s*country\s*\}\}/i',
        ], [
            $firstName,
            $fullName,
            $email,
            $country,
        ], (string) $campaign->subject);

        $bodyHtml = $this->prepareEmailBody((string) $campaign->body_html, $mergeVars);
        $bannerUrl = $campaign->bannerUrl();

        $html = view('emails.bulk_campaign', [
            'subject' => $subject,
            'previewText' => $campaign->preview_text,
            'bannerUrl' => $bannerUrl,
            'bodyHtml' => $bodyHtml,
            'recipientName' => $fullName,
            'appName' => config('app.name', 'Legals Forum'),
            'appUrl' => url('/'),
            'fromAddress' => config('mail.from.address', 'eabventures@gmail.com'),
        ])->render();

        $plainSource = strip_tags(str_replace(['<br>', '<br/>', '<br />', '</p>', '</div>', '</li>', '</h1>', '</h2>', '</h3>'], "\n", $bodyHtml));
        $plainText = trim(preg_replace("/\n{3,}/", "\n\n", html_entity_decode($plainSource, ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        if ($plainText === '') {
            $plainText = $subject;
        }

        return [
            'subject' => $subject,
            'html' => $html,
            'text' => $plainText,
        ];
    }

    /**
     * Pre-send validation to catch missing, malformed, dummy, or non-routable emails before SMTP.
     */
    public function validateEmailPreSend(?string $email, bool $checkDns = true): ?array
    {
        $trimmed = is_string($email) ? trim($email) : '';

        if ($trimmed === '') {
            return [
                'category' => 'missing_email',
                'message' => 'User account has no email address.',
            ];
        }

        if (filter_var($trimmed, FILTER_VALIDATE_EMAIL) === false) {
            return [
                'category' => 'invalid_email',
                'message' => 'Invalid email syntax: ' . $trimmed,
            ];
        }

        $atPos = strrpos($trimmed, '@');
        $domain = $atPos !== false ? strtolower(substr($trimmed, $atPos + 1)) : '';
        if ($domain === '') {
            return [
                'category' => 'invalid_email',
                'message' => 'Missing email domain.',
            ];
        }

        foreach (self::DUMMY_DOMAINS as $dummy) {
            if ($domain === $dummy || Str::endsWith($domain, '.' . $dummy)) {
                return [
                    'category' => 'dummy_domain',
                    'message' => "Placeholder or disposable domain (@{$domain}) is not deliverable.",
                ];
            }
        }

        if ($checkDns && $this->shouldPerformDnsCheck()) {
            if (!isset($this->domainMxCache[$domain])) {
                $this->domainMxCache[$domain] = @checkdnsrr($domain, 'MX') || @checkdnsrr($domain, 'A');
            }
            if (!$this->domainMxCache[$domain]) {
                return [
                    'category' => 'mx_missing',
                    'message' => "Domain '{$domain}' has no active MX or A mail-routing DNS records.",
                ];
            }
        }

        return null;
    }

    protected function shouldPerformDnsCheck(): bool
    {
        $mailer = (string) config('mail.default', config('mail.driver', 'smtp'));
        if (in_array($mailer, ['log', 'array'], true)) {
            return false;
        }

        $host = strtolower((string) config('mail.mailers.smtp.host', config('mail.host', '')));
        if ($host === '' || Str::contains($host, ['mailtrap', 'localhost', '127.0.0.1', 'mailhog', 'mailpit'])) {
            return false;
        }

        if ($this->dnsAvailable === null) {
            $this->dnsAvailable = function_exists('checkdnsrr') && @checkdnsrr('gmail.com', 'MX');
        }

        return $this->dnsAvailable;
    }

    /**
     * Extract consistent personalization merge variables from a User (or fallback name/email).
     */
    public function extractMergeVarsFromUser(?User $user, ?string $fallbackName = null, ?string $fallbackEmail = null): array
    {
        $firstNamePart = $user && !empty($user->name) ? trim((string) $user->name) : '';
        $lastNamePart = $user && !empty($user->lname) ? trim((string) $user->lname) : '';
        $fullName = trim($firstNamePart . ' ' . $lastNamePart);
        $fallbackClean = trim((string) ($fallbackName ?? ''));

        if ($fullName === '') {
            $fullName = $fallbackClean !== '' ? $fallbackClean : 'Valued Member';
        }

        $firstSource = $firstNamePart !== '' ? $firstNamePart : $fallbackClean;
        $tokens = $firstSource !== '' ? preg_split('/\s+/', $firstSource, -1, PREG_SPLIT_NO_EMPTY) : [];
        $firstName = $tokens[0] ?? 'Member';

        return [
            'first_name' => $firstName,
            'full_name' => $fullName,
            'email' => trim((string) ($fallbackEmail ?: ($user->email ?? 'member@lawsforum.com'))),
            'country' => $user && !empty($user->country) ? $user->country : 'Ghana',
        ];
    }

    /**
     * Dispatch the campaign email to one recipient and record delivery or rejection.
     */
    public function sendToRecipient(BulkEmailCampaign $campaign, BulkEmailRecipient $recipient): array
    {
        $recipient->attempts = ((int) $recipient->attempts) + 1;

        $issue = $this->validateEmailPreSend($recipient->email, true);
        if ($issue !== null) {
            $recipient->status = BulkEmailRecipient::STATUS_REJECTED;
            $recipient->rejection_category = $issue['category'];
            $recipient->error_message = Str::limit($issue['message'], 1000, '...');
            $recipient->sent_at = null;
            $recipient->save();

            return [
                'status' => BulkEmailRecipient::STATUS_REJECTED,
                'category' => $recipient->rejection_category,
                'error_message' => $recipient->error_message,
            ];
        }

        $user = $recipient->user;
        $mergeVars = $this->extractMergeVarsFromUser($user, $recipient->name, $recipient->email);
        $rendered = $this->renderEmailHtml($campaign, $mergeVars);
        $toEmail = trim((string) $recipient->email);
        $hasRecipientName = $user !== null || trim((string) ($recipient->name ?? '')) !== '';
        $toName = $hasRecipientName ? $mergeVars['full_name'] : null;
        $embedImages = (bool) $campaign->embed_images;

        try {
            self::$activeMailSource = 'bulk_campaign';
            self::$activeCampaignId = $campaign->id;

            Mail::send([], [], function ($message) use ($toEmail, $toName, $rendered, $embedImages) {
                if ($toName !== null && $toName !== '') {
                    $message->to($toEmail, $toName);
                } else {
                    $message->to($toEmail);
                }
                $message->subject($rendered['subject']);

                $finalHtml = $this->embedLocalCampaignImages($rendered['html'], $message, $embedImages);

                $message->html($finalHtml)
                    ->text($rendered['text']);
            });

            $recipient->status = BulkEmailRecipient::STATUS_SENT;
            $recipient->rejection_category = null;
            $recipient->error_message = null;
            $recipient->sent_at = now();
            $recipient->save();

            return [
                'status' => BulkEmailRecipient::STATUS_SENT,
                'category' => null,
                'error_message' => null,
            ];
        } catch (RfcComplianceException $e) {
            $recipient->status = BulkEmailRecipient::STATUS_REJECTED;
            $recipient->rejection_category = 'invalid_email';
            $recipient->error_message = Str::limit($e->getMessage(), 1000, '...');
            $recipient->sent_at = null;
            $recipient->save();
        } catch (TransportExceptionInterface $e) {
            $msg = $e->getMessage();
            $category = $this->classifyTransportError($msg);

            $recipient->status = BulkEmailRecipient::STATUS_REJECTED;
            $recipient->rejection_category = $category;
            $recipient->error_message = Str::limit($msg, 1000, '...');
            $recipient->sent_at = null;
            $recipient->save();
        } catch (\Throwable $e) {
            $msg = $e->getMessage();
            $category = $this->classifyTransportError($msg);

            $recipient->status = BulkEmailRecipient::STATUS_REJECTED;
            $recipient->rejection_category = $category;
            $recipient->error_message = Str::limit($msg, 1000, '...');
            $recipient->sent_at = null;
            $recipient->save();
        } finally {
            self::$activeMailSource = null;
            self::$activeCampaignId = null;
        }

        return [
            'status' => BulkEmailRecipient::STATUS_REJECTED,
            'category' => $recipient->rejection_category,
            'error_message' => $recipient->error_message,
        ];
    }

    protected function classifyTransportError(string $message): string
    {
        if (preg_match('/\b(5[0-9]{2}|4[0-9]{2})\b|recipient|mailbox|user unknown|does not exist|relay|rejected|blocked|bounce/i', $message)) {
            return 'smtp_rejected';
        }
        return 'transport_error';
    }

    /**
     * Always CID-embed the brand gavel logo for reliable rendering, and optionally embed uploaded campaign images.
     */
    protected function embedLocalCampaignImages(string $html, $message, bool $includeUploadedImages = true): string
    {
        $cidCache = [];

        return preg_replace_callback(
            '/(<img\b[^>]*\bsrc=["\'])([^"\']+)(["\'])/i',
            function ($matches) use ($message, $includeUploadedImages, &$cidCache) {
                $prefix = $matches[1];
                $src = $matches[2];
                $suffix = $matches[3];

                $localPath = null;
                if (preg_match('#/images/gavel-logo\.png(?:\?[^"\']*)?$#i', $src)) {
                    $candidates = [public_path('images/gavel-logo.png')];
                    if (!empty($_SERVER['DOCUMENT_ROOT'])) {
                        $candidates[] = rtrim($_SERVER['DOCUMENT_ROOT'], '/\\')
                            . DIRECTORY_SEPARATOR . 'images'
                            . DIRECTORY_SEPARATOR . 'gavel-logo.png';
                    }
                    foreach ($candidates as $cand) {
                        if ($cand && is_file($cand) && is_readable($cand)) {
                            $localPath = $cand;
                            break;
                        }
                    }
                } elseif ($includeUploadedImages && preg_match('#/uploads/bulk-emails/([A-Za-z0-9._-]+)(?:\?[^"\']*)?$#i', $src, $fileMatch)) {
                    $safeName = basename($fileMatch[1]);
                    $localPath = $this->resolveLocalImagePath($safeName);
                }

                if (!$localPath) {
                    return $matches[0];
                }

                if (!isset($cidCache[$localPath])) {
                    try {
                        $cidCache[$localPath] = $message->embed($localPath);
                    } catch (\Throwable $e) {
                        return $matches[0];
                    }
                }

                return $prefix . $cidCache[$localPath] . $suffix;
            },
            $html
        );
    }

    /**
     * Mirror public/images/gavel-logo.png to DOCUMENT_ROOT/images/ once per request when webroot differs from public/.
     */
    protected function ensureBrandLogoInDocRoot(): void
    {
        static $checked = false;
        if ($checked) {
            return;
        }
        $checked = true;

        try {
            $docRoot = !empty($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;
            $pubRoot = realpath(public_path());
            if (!$docRoot || !$pubRoot || $docRoot === $pubRoot) {
                return;
            }

            $src = public_path('images/gavel-logo.png');
            if (!is_file($src) || !is_readable($src)) {
                return;
            }

            $destDir = $docRoot . DIRECTORY_SEPARATOR . 'images';
            if (!is_dir($destDir)) {
                @mkdir($destDir, 0755, true);
            }

            $destFile = $destDir . DIRECTORY_SEPARATOR . 'gavel-logo.png';
            if (!is_file($destFile) && is_dir($destDir) && is_writable($destDir)) {
                if (@copy($src, $destFile)) {
                    @chmod($destFile, 0644);
                }
            }
        } catch (\Throwable $e) {
            // Public fallback route /images/gavel-logo.png handles serving when DOCUMENT_ROOT is not writable
        }
    }

    public function resolveLocalImagePath(string $filename): ?string
    {
        $safeName = basename($filename);
        $ext = strtolower(pathinfo($safeName, PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
            return null;
        }

        $candidates = [
            public_path(BulkEmailCampaign::UPLOAD_DIR . '/' . $safeName),
        ];

        if (!empty($_SERVER['DOCUMENT_ROOT'])) {
            $candidates[] = rtrim($_SERVER['DOCUMENT_ROOT'], '/\\')
                . DIRECTORY_SEPARATOR . 'uploads'
                . DIRECTORY_SEPARATOR . 'bulk-emails'
                . DIRECTORY_SEPARATOR . $safeName;
        }

        foreach ($candidates as $path) {
            if ($path && is_file($path) && is_readable($path)) {
                return $path;
            }
        }

        return null;
    }

    /**
     * Evaluate today's global/campaign sending quota against the daily limit.
     */
    public function getDailyQuotaStatus(?BulkEmailCampaign $campaign = null): array
    {
        BulkEmailCampaign::ensureDailyLimitColumns();

        $dailyLimit = $campaign && $campaign->daily_limit !== null
            ? (int) $campaign->daily_limit
            : BulkEmailCampaign::DEFAULT_DAILY_LIMIT;

        $today = Carbon::today();

        $sentTodayGlobal = BulkEmailRecipient::where('status', BulkEmailRecipient::STATUS_SENT)
            ->whereDate('sent_at', $today)
            ->count();

        $sentTodayCampaign = $campaign
            ? BulkEmailRecipient::where('campaign_id', $campaign->id)
                ->where('status', BulkEmailRecipient::STATUS_SENT)
                ->whereDate('sent_at', $today)
                ->count()
            : $sentTodayGlobal;

        $remainingToday = $dailyLimit > 0 ? max(0, $dailyLimit - $sentTodayGlobal) : null;
        $limitReached = $dailyLimit > 0 && $remainingToday <= 0;
        $nextWindow = Carbon::tomorrow()->startOfDay();

        return [
            'daily_limit' => $dailyLimit,
            'sent_today_global' => $sentTodayGlobal,
            'sent_today_campaign' => $sentTodayCampaign,
            'remaining_today' => $remainingToday,
            'limit_reached' => $limitReached,
            'next_window_at' => $nextWindow->toIso8601String(),
            'next_window_label' => $nextWindow->format('M d, Y H:i'),
        ];
    }

    /**
     * Summarize delivered recipients grouped by delivery date (per-day quota batch report).
     *
     * @return array<int, array<string, mixed>>
     */
    public function getDailyDeliveryReport(BulkEmailCampaign $campaign): array
    {
        $dailyLimit = $campaign->daily_limit !== null
            ? (int) $campaign->daily_limit
            : BulkEmailCampaign::DEFAULT_DAILY_LIMIT;

        $rows = BulkEmailRecipient::where('campaign_id', $campaign->id)
            ->where('status', BulkEmailRecipient::STATUS_SENT)
            ->whereNotNull('sent_at')
            ->selectRaw('DATE(sent_at) as send_date, COUNT(*) as sent_count, MIN(sent_at) as first_sent_at, MAX(sent_at) as last_sent_at')
            ->groupByRaw('DATE(sent_at)')
            ->orderBy('send_date', 'asc')
            ->get();

        $report = [];
        foreach ($rows as $idx => $row) {
            $dateStr = (string) $row->send_date;
            $count = (int) $row->sent_count;
            $report[] = [
                'day_number' => $idx + 1,
                'date' => $dateStr,
                'date_label' => Carbon::parse($dateStr)->format('D, M d, Y'),
                'sent_count' => $count,
                'daily_limit' => $dailyLimit,
                'first_sent_at' => $row->first_sent_at ? Carbon::parse($row->first_sent_at)->format('H:i') : '',
                'last_sent_at' => $row->last_sent_at ? Carbon::parse($row->last_sent_at)->format('H:i') : '',
                'quota_reached' => $dailyLimit > 0 && $count >= $dailyLimit,
            ];
        }

        return $report;
    }

    /**
     * Detect SMTP transport errors that indicate daily sending quota or rate throttling.
     */
    public function isSmtpQuotaOrRateLimitError(string $message): bool
    {
        return (bool) preg_match(
            '/daily.*limit|sending limit|limit.*reached|quota|too many|rate.*limit|exceeded|try again later|throttl|\b(421|450|451|452|550\s*5\.7)\b/i',
            $message
        );
    }

    /**
     * Re-queue rejected recipients back to pending for the next available sending window.
     */
    public function requeueRejectedForNextSubmission(BulkEmailCampaign $campaign, string $scope = 'smtp_only'): array
    {
        BulkEmailCampaign::ensureDailyLimitColumns();

        $query = BulkEmailRecipient::where('campaign_id', $campaign->id)
            ->where('status', BulkEmailRecipient::STATUS_REJECTED);

        if ($scope === 'smtp_only') {
            $query->whereIn('rejection_category', ['smtp_rejected', 'transport_error']);
        }

        $updated = $query->update([
            'status' => BulkEmailRecipient::STATUS_PENDING,
            'rejection_category' => null,
            'error_message' => null,
            'sent_at' => null,
            'updated_at' => now(),
        ]);

        if ($updated <= 0) {
            return [
                'requeued' => 0,
                'daily_limit_reached' => $this->getDailyQuotaStatus($campaign)['limit_reached'],
                'status' => $campaign->status,
            ];
        }

        $campaign->recalculateCounts();
        $quota = $this->getDailyQuotaStatus($campaign);

        if ($quota['limit_reached']) {
            $campaign->status = BulkEmailCampaign::STATUS_SCHEDULED;
            $campaign->next_send_at = Carbon::tomorrow()->startOfDay();
            $campaign->daily_limit_reached_at = $campaign->daily_limit_reached_at ?: now();
        } else {
            $campaign->status = BulkEmailCampaign::STATUS_SENDING;
            $campaign->next_send_at = null;
        }
        $campaign->completed_at = null;
        $campaign->save();

        return [
            'requeued' => $updated,
            'daily_limit_reached' => $quota['limit_reached'],
            'status' => $campaign->status,
        ];
    }

    /**
     * Process the next chunk of pending recipients for a campaign, respecting the daily limit.
     */
    public function processBatch(BulkEmailCampaign $campaign, int $batchSize = 10, int $delayMs = 0, float $maxSeconds = 15.0): array
    {
        BulkEmailCampaign::ensureDailyLimitColumns();
        $campaign->refresh();

        if (in_array($campaign->status, [BulkEmailCampaign::STATUS_PAUSED, BulkEmailCampaign::STATUS_COMPLETED, BulkEmailCampaign::STATUS_DRAFT], true)) {
            return $this->buildBatchResponse($campaign, 0, 0, 0, [], false, 0);
        }

        $quota = $this->getDailyQuotaStatus($campaign);
        if ($quota['limit_reached']) {
            if ((int) $campaign->pending_count > 0 && $campaign->status !== BulkEmailCampaign::STATUS_SCHEDULED) {
                $campaign->status = BulkEmailCampaign::STATUS_SCHEDULED;
                $campaign->daily_limit_reached_at = $campaign->daily_limit_reached_at ?: now();
                $campaign->next_send_at = Carbon::tomorrow()->startOfDay();
                $campaign->save();
            }

            return $this->buildBatchResponse($campaign, 0, 0, 0, [], true, 0);
        }

        if ($campaign->status !== BulkEmailCampaign::STATUS_SENDING) {
            $campaign->status = BulkEmailCampaign::STATUS_SENDING;
            $campaign->next_send_at = null;
            if (!$campaign->started_at) {
                $campaign->started_at = now();
            }
            $campaign->save();
        }

        $limit = min(max($batchSize, 1), 50);
        if ($quota['daily_limit'] > 0 && $quota['remaining_today'] !== null) {
            $limit = min($limit, max(1, (int) $quota['remaining_today']));
        }

        $recipients = BulkEmailRecipient::with('user')
            ->where('campaign_id', $campaign->id)
            ->where('status', BulkEmailRecipient::STATUS_PENDING)
            ->orderBy('id', 'asc')
            ->limit($limit)
            ->get();

        $startTime = microtime(true);
        $batchProcessed = 0;
        $batchSent = 0;
        $batchRejected = 0;
        $recentItems = [];
        $consecutiveSmtpFailures = 0;
        $batchSmtpFailedIds = [];
        $quotaHitBySmtp = false;
        $autoRequeuedCount = 0;

        foreach ($recipients as $recipient) {
            if ($batchProcessed > 0 && (microtime(true) - $startTime) >= $maxSeconds) {
                break;
            }

            // Re-check daily quota and pause state before each send
            $liveQuota = $this->getDailyQuotaStatus($campaign);
            if ($liveQuota['limit_reached']) {
                break;
            }

            if ($batchProcessed > 0 && $batchProcessed % 5 === 0) {
                $latestStatus = BulkEmailCampaign::where('id', $campaign->id)->value('status');
                if ($latestStatus === BulkEmailCampaign::STATUS_PAUSED) {
                    break;
                }
            }

            $res = $this->sendToRecipient($campaign, $recipient);
            $batchProcessed++;

            if ($res['status'] === BulkEmailRecipient::STATUS_SENT) {
                $batchSent++;
                $consecutiveSmtpFailures = 0;
                $batchSmtpFailedIds = [];
            } else {
                $batchRejected++;

                if (in_array($res['category'], ['smtp_rejected', 'transport_error'], true)) {
                    $consecutiveSmtpFailures++;
                    $batchSmtpFailedIds[] = $recipient->id;

                    if ($this->isSmtpQuotaOrRateLimitError((string) ($res['error_message'] ?? '')) || $consecutiveSmtpFailures >= 3) {
                        // Auto-requeue quota-rejected recipients for the next day's submission
                        if (!empty($batchSmtpFailedIds)) {
                            $autoRequeuedCount = BulkEmailRecipient::whereIn('id', $batchSmtpFailedIds)->update([
                                'status' => BulkEmailRecipient::STATUS_PENDING,
                                'rejection_category' => null,
                                'error_message' => null,
                                'sent_at' => null,
                                'updated_at' => now(),
                            ]);
                            $batchRejected = max(0, $batchRejected - $autoRequeuedCount);
                        }

                        $quotaHitBySmtp = true;
                        $recentItems[] = [
                            'id' => $recipient->id,
                            'name' => $recipient->name ?: 'User',
                            'email' => $recipient->email ?: '(no email)',
                            'status' => BulkEmailRecipient::STATUS_PENDING,
                            'category' => 'quota_requeued',
                            'category_label' => 'Queued for Tomorrow (Daily Limit Reached)',
                            'error_message' => $res['error_message'],
                        ];
                        break;
                    }
                }
            }

            $recentItems[] = [
                'id' => $recipient->id,
                'name' => $recipient->name ?: 'User',
                'email' => $recipient->email ?: '(no email)',
                'status' => $res['status'],
                'category' => $res['category'],
                'category_label' => $recipient->categoryLabel(),
                'error_message' => $res['error_message'],
            ];

            if ($delayMs > 0) {
                usleep(min($delayMs, 2000) * 1000);
            }
        }

        $campaign->recalculateCounts();
        $freshQuota = $this->getDailyQuotaStatus($campaign);
        $dailyLimitReached = $quotaHitBySmtp || $freshQuota['limit_reached'];

        if ((int) $campaign->pending_count === 0) {
            $campaign->status = BulkEmailCampaign::STATUS_COMPLETED;
            $campaign->completed_at = now();
            $campaign->next_send_at = null;
            $campaign->save();
        } elseif ($dailyLimitReached) {
            $campaign->status = BulkEmailCampaign::STATUS_SCHEDULED;
            $campaign->daily_limit_reached_at = now();
            $campaign->next_send_at = Carbon::tomorrow()->startOfDay();
            $campaign->save();
        }

        return $this->buildBatchResponse($campaign, $batchProcessed, $batchSent, $batchRejected, $recentItems, $dailyLimitReached, $autoRequeuedCount);
    }

    protected function buildBatchResponse(
        BulkEmailCampaign $campaign,
        int $batchProcessed,
        int $batchSent,
        int $batchRejected,
        array $recentItems,
        bool $dailyLimitReached = false,
        int $autoRequeuedCount = 0
    ): array {
        $breakdown = BulkEmailRecipient::where('campaign_id', $campaign->id)
            ->where('status', BulkEmailRecipient::STATUS_REJECTED)
            ->selectRaw('rejection_category, COUNT(*) as total')
            ->groupBy('rejection_category')
            ->get()
            ->map(function ($row) {
                $cat = $row->rejection_category ?: 'unknown';
                return [
                    'category' => $cat,
                    'label' => BulkEmailRecipient::CATEGORY_LABELS[$cat] ?? ucwords(str_replace('_', ' ', $cat)),
                    'total' => (int) $row->total,
                ];
            })
            ->values()
            ->all();

        $dailyQuota = $this->getDailyQuotaStatus($campaign);
        $dailyReport = $this->getDailyDeliveryReport($campaign);

        return [
            'status' => $campaign->status,
            'status_label' => $campaign->statusLabel(),
            'done' => $campaign->status === BulkEmailCampaign::STATUS_COMPLETED || (int) $campaign->pending_count === 0,
            'daily_limit_reached' => $dailyLimitReached || $campaign->status === BulkEmailCampaign::STATUS_SCHEDULED,
            'daily_quota' => $dailyQuota,
            'daily_report' => $dailyReport,
            'auto_requeued_count' => $autoRequeuedCount,
            'total_recipients' => (int) $campaign->total_recipients,
            'sent_count' => (int) $campaign->sent_count,
            'rejected_count' => (int) $campaign->rejected_count,
            'pending_count' => (int) $campaign->pending_count,
            'processed_count' => $campaign->processedCount(),
            'progress_percent' => $campaign->progressPercent(),
            'delivery_rate' => $campaign->deliveryRate(),
            'batch_processed' => $batchProcessed,
            'batch_sent' => $batchSent,
            'batch_rejected' => $batchRejected,
            'recent_items' => $recentItems,
            'rejection_breakdown' => $breakdown,
        ];
    }

    /**
     * Send a single live test email using current composer fields.
     */
    public function sendTestEmail(array $payload, string $testEmail, ?User $sampleUser = null): void
    {
        $temp = new BulkEmailCampaign([
            'subject' => '[TEST] ' . trim((string) ($payload['subject'] ?? 'Bulk Email Preview')),
            'preview_text' => $payload['preview_text'] ?? null,
            'body_html' => (string) ($payload['body_html'] ?? ''),
            'banner_image' => $payload['banner_image'] ?? null,
            'embed_images' => !empty($payload['embed_images']),
        ]);

        $targetUser = $sampleUser ?: auth()->user();
        $mergeVars = $this->extractMergeVarsFromUser($targetUser, null, $testEmail);

        $rendered = $this->renderEmailHtml($temp, $mergeVars);
        $embedImages = (bool) $temp->embed_images;

        try {
            self::$activeMailSource = 'test_email';
            self::$activeCampaignId = null;

            Mail::send([], [], function ($message) use ($testEmail, $rendered, $embedImages) {
                $message->to($testEmail)
                    ->subject($rendered['subject']);

                $finalHtml = $this->embedLocalCampaignImages($rendered['html'], $message, $embedImages);

                $message->html($finalHtml)
                    ->text($rendered['text']);
            });
        } finally {
            self::$activeMailSource = null;
            self::$activeCampaignId = null;
        }
    }

    /**
     * @param  mixed  $raw
     * @return array<int, int>
     */
    public function normalizeIdArray($raw): array
    {
        if (is_string($raw)) {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                $raw = $decoded;
            } else {
                $raw = explode(',', $raw);
            }
        }

        if (!is_array($raw)) {
            return [];
        }

        return array_values(array_unique(array_filter(array_map('intval', $raw), fn ($id) => $id > 0)));
    }

    /**
     * Normalize an array or delimited string of emails into unique lowercase email addresses.
     *
     * @param  mixed  $raw
     * @return array<int, string>
     */
    public function normalizeEmailArray($raw): array
    {
        if (is_string($raw)) {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                $raw = $decoded;
            } else {
                $raw = preg_split('/[\r\n,;]+/', $raw) ?: [];
            }
        }

        if (!is_array($raw)) {
            return [];
        }

        $emails = [];
        foreach ($raw as $item) {
            if (!is_string($item) && !is_numeric($item)) {
                continue;
            }
            $val = trim((string) $item);
            if ($val === '') {
                continue;
            }
            if (preg_match('/<\s*([^<>]+?)\s*>$/', $val, $m)) {
                $val = trim($m[1]);
            }
            $val = strtolower(trim($val, " \t\"'"));
            if ($val !== '') {
                $emails[$val] = $val;
            }
        }

        return array_values($emails);
    }
}
