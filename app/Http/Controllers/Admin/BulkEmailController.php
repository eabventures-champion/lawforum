<?php

namespace App\Http\Controllers\Admin;

use App\BulkEmailCampaign;
use App\BulkEmailRecipient;
use App\Http\Controllers\Controller;
use App\Services\BlogHtmlSanitizer;
use App\Services\BulkEmailService;
use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BulkEmailController extends Controller
{
    protected BulkEmailService $service;

    public function __construct(BulkEmailService $service)
    {
        $this->service = $service;
    }

    /**
     * List all bulk email campaigns with summary KPIs.
     */
    public function index(Request $request)
    {
        BulkEmailCampaign::ensureDailyLimitColumns();
        $statusFilter = $request->input('status', 'all');

        $query = BulkEmailCampaign::with('creator')->orderByDesc('created_at');
        if ($statusFilter !== 'all' && in_array($statusFilter, [
            BulkEmailCampaign::STATUS_DRAFT,
            BulkEmailCampaign::STATUS_SENDING,
            BulkEmailCampaign::STATUS_SCHEDULED,
            BulkEmailCampaign::STATUS_PAUSED,
            BulkEmailCampaign::STATUS_COMPLETED,
            BulkEmailCampaign::STATUS_FAILED,
        ], true)) {
            $query->where('status', $statusFilter);
        }

        $campaigns = $query->paginate(15)->withQueryString();

        $totalCampaigns = BulkEmailCampaign::count();
        $totalSent = (int) BulkEmailCampaign::sum('sent_count');
        $totalRejected = (int) BulkEmailCampaign::sum('rejected_count');
        $totalProcessed = $totalSent + $totalRejected;
        $overallDeliveryRate = $totalProcessed > 0 ? round(($totalSent / $totalProcessed) * 100, 1) : 0.0;

        $statusCounts = [
            'all' => $totalCampaigns,
            'sending' => BulkEmailCampaign::where('status', BulkEmailCampaign::STATUS_SENDING)->count(),
            'scheduled' => BulkEmailCampaign::where('status', BulkEmailCampaign::STATUS_SCHEDULED)->count(),
            'paused' => BulkEmailCampaign::where('status', BulkEmailCampaign::STATUS_PAUSED)->count(),
            'completed' => BulkEmailCampaign::where('status', BulkEmailCampaign::STATUS_COMPLETED)->count(),
            'draft' => BulkEmailCampaign::where('status', BulkEmailCampaign::STATUS_DRAFT)->count(),
        ];

        $dailyQuota = $this->service->getDailyQuotaStatus();

        return view('admin.bulk_emails.index', compact(
            'campaigns',
            'statusFilter',
            'statusCounts',
            'totalCampaigns',
            'totalSent',
            'totalRejected',
            'overallDeliveryRate',
            'dailyQuota'
        ));
    }

    /**
     * Show the bulk email composer, optionally pre-filled from Users Management.
     */
    public function create(Request $request)
    {
        $campaign = new BulkEmailCampaign();
        $appUrl = (string) config('app.url', '');
        $campaign->embed_images = Str::contains(strtolower($appUrl), ['localhost', '127.0.0.1']);

        $selectedIds = $this->service->normalizeIdArray($request->query('selected_ids', []));
        $preselectedUsers = collect();

        $audienceType = 'all';
        $filters = ['exclude_admins' => true];

        if (!empty($selectedIds)) {
            $audienceType = 'selected';
            $filters['selected_ids'] = $selectedIds;
            $filters['exclude_admins'] = false;
            $preselectedUsers = User::whereIn('id', $selectedIds)
                ->select(['id', 'name', 'lname', 'email', 'country'])
                ->get();
        } elseif ($request->query('audience_type') === 'custom' || $request->filled('email')) {
            $audienceType = 'custom';
            $filters['exclude_admins'] = false;
            if ($request->filled('email')) {
                $rawEmailParam = trim((string) $request->query('email'));
                $filters['custom_recipients_raw'] = $rawEmailParam;
                $filters['custom_recipients'] = $this->service->parseCustomRecipients($rawEmailParam);
            }
        } elseif ($request->filled('filter') || $request->filled('country') || $request->filled('search')) {
            $audienceType = 'segment';
            if ($request->filled('country')) {
                $filters['country'] = $request->query('country');
            }
            if ($request->filled('search')) {
                $filters['search'] = $request->query('search');
            }
            if ($request->filled('filter')) {
                $qf = (string) $request->query('filter');
                $continents = ['Ghana', 'Africa', 'Asia', 'Europe', 'North America', 'South America', 'Oceania', 'Others'];
                if (in_array($qf, $continents, true)) {
                    $filters['region'] = $qf;
                } else {
                    $filters['quick_filter'] = $qf;
                    if ($qf === 'admins') {
                        $filters['exclude_admins'] = false;
                    }
                }
            }
        }

        $campaign->audience_type = $audienceType;
        $campaign->audience_filters = $filters;

        $countries = $this->getGroupedCountries();
        $initialPreview = $this->service->previewAudience($audienceType, $filters);
        $excludedEmailNames = $this->resolveExcludedEmailNames($filters['excluded_emails'] ?? []);

        return view('admin.bulk_emails.compose', compact(
            'campaign',
            'preselectedUsers',
            'countries',
            'initialPreview',
            'excludedEmailNames'
        ));
    }

    /**
     * Edit an existing draft campaign.
     */
    public function edit($id)
    {
        $campaign = BulkEmailCampaign::findOrFail($id);

        if ($campaign->status !== BulkEmailCampaign::STATUS_DRAFT) {
            return redirect()
                ->route('admin.bulk-emails.show', $campaign->id)
                ->with('error', 'Only draft campaigns can be edited. Duplicate this campaign to edit and send again.');
        }

        $filters = $campaign->audience_filters ?? [];
        $selectedIds = $this->service->normalizeIdArray($filters['selected_ids'] ?? []);
        $preselectedUsers = !empty($selectedIds)
            ? User::whereIn('id', $selectedIds)->select(['id', 'name', 'lname', 'email', 'country'])->get()
            : collect();

        $countries = $this->getGroupedCountries();
        $initialPreview = $this->service->previewAudience($campaign->audience_type, $filters);
        $excludedEmailNames = $this->resolveExcludedEmailNames($filters['excluded_emails'] ?? []);

        return view('admin.bulk_emails.compose', compact(
            'campaign',
            'preselectedUsers',
            'countries',
            'initialPreview',
            'excludedEmailNames'
        ));
    }

    /**
     * Save a new campaign as draft or launch it for sending.
     */
    public function store(Request $request)
    {
        return $this->saveCampaign($request, new BulkEmailCampaign());
    }

    /**
     * Update an existing draft campaign or launch it.
     */
    public function update(Request $request, $id)
    {
        $campaign = BulkEmailCampaign::findOrFail($id);
        if ($campaign->status !== BulkEmailCampaign::STATUS_DRAFT) {
            return redirect()
                ->route('admin.bulk-emails.show', $campaign->id)
                ->with('error', 'Launched campaigns cannot be modified.');
        }

        return $this->saveCampaign($request, $campaign);
    }

    protected function saveCampaign(Request $request, BulkEmailCampaign $campaign)
    {
        BulkEmailCampaign::ensureDailyLimitColumns();
        $action = $request->input('action', 'send');

        $rules = [
            'subject' => 'required|string|max:255',
            'preview_text' => 'nullable|string|max:255',
            'body_html' => $action === 'send' ? 'required|string|max:2000000' : 'nullable|string|max:2000000',
            'banner_image' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:4096',
            'uploaded_banner_path' => 'nullable|string|max:500',
            'remove_banner' => 'nullable|boolean',
            'audience_type' => 'required|in:all,selected,segment,custom',
            'custom_recipients_raw' => 'nullable|string|max:500000',
            'excluded_emails' => 'nullable|array',
            'excluded_emails.*' => 'nullable|string|max:255',
            'embed_images' => 'nullable|boolean',
            'daily_limit' => 'nullable|integer|min:0|max:10000',
            'auto_continue_daily' => 'nullable|boolean',
            'action' => 'required|in:draft,send',
        ];

        $validated = $request->validate($rules, [
            'body_html.required' => 'Please enter email content before sending.',
            'banner_image.max' => 'Banner image may not exceed 4MB.',
        ]);

        $uploadedBannerPath = trim((string) $request->input('uploaded_banner_path', ''));
        $hasValidPreuploadedBanner = $uploadedBannerPath !== ''
            && Str::startsWith($uploadedBannerPath, BulkEmailCampaign::UPLOAD_DIR . '/')
            && !Str::contains($uploadedBannerPath, '..');

        if ($action === 'send') {
            $plainText = trim(strip_tags((string) $request->input('body_html', '')));
            $hasImg = preg_match('/<img\b/i', (string) $request->input('body_html', '')) === 1;
            if ($plainText === '' && !$hasImg && !$request->hasFile('banner_image') && !$campaign->banner_image && !$hasValidPreuploadedBanner) {
                return back()->withInput()->withErrors(['body_html' => 'Please add some text or an image to your email before sending.']);
            }
        }

        if (!$campaign->exists) {
            $campaign->created_by = auth()->id();
            $campaign->status = BulkEmailCampaign::STATUS_DRAFT;
        }

        $rawBodyHtml = $this->service->externalizeDataUriImages((string) $request->input('body_html', ''));

        $campaign->subject = trim($validated['subject']);
        $campaign->preview_text = $request->filled('preview_text') ? trim((string) $request->input('preview_text')) : null;
        $campaign->body_html = BlogHtmlSanitizer::clean($rawBodyHtml);
        $campaign->embed_images = $request->boolean('embed_images');
        $campaign->daily_limit = $request->filled('daily_limit')
            ? (int) $request->input('daily_limit')
            : BulkEmailCampaign::DEFAULT_DAILY_LIMIT;
        $campaign->auto_continue_daily = $request->has('auto_continue_daily')
            ? $request->boolean('auto_continue_daily')
            : true;
        $campaign->audience_type = $validated['audience_type'];
        $campaign->audience_filters = $this->extractAudienceFilters($request);

        if ($request->boolean('remove_banner')) {
            $campaign->banner_image = null;
        } elseif ($request->hasFile('banner_image')) {
            $campaign->banner_image = $this->service->storeImage($request->file('banner_image'));
        } elseif ($hasValidPreuploadedBanner) {
            $campaign->banner_image = $uploadedBannerPath;
        }

        $campaign->save();

        if ($action === 'draft') {
            $preview = $this->service->previewAudience($campaign->audience_type, $campaign->audience_filters ?? []);
            $campaign->total_recipients = $preview['total_matched'];
            $campaign->pending_count = $preview['total_matched'];
            $campaign->save();

            return redirect()
                ->route('admin.bulk-emails.edit', $campaign->id)
                ->with('success', 'Campaign saved as draft.');
        }

        $count = $this->service->populateRecipients($campaign);
        if ($count <= 0) {
            $campaign->status = BulkEmailCampaign::STATUS_DRAFT;
            $campaign->save();

            return redirect()
                ->route('admin.bulk-emails.edit', $campaign->id)
                ->withInput()
                ->with('error', 'No recipients matched the selected audience. Please adjust your target audience or add at least one email address.');
        }

        $quota = $this->service->getDailyQuotaStatus($campaign);
        if ($quota['limit_reached']) {
            $campaign->status = BulkEmailCampaign::STATUS_SCHEDULED;
            $campaign->started_at = now();
            $campaign->completed_at = null;
            $campaign->daily_limit_reached_at = now();
            $campaign->next_send_at = Carbon::tomorrow()->startOfDay();
            $campaign->save();

            return redirect()
                ->route('admin.bulk-emails.show', $campaign->id)
                ->with('success', "Campaign prepared for {$count} recipient(s). Today's daily limit ({$quota['daily_limit']}/day) is already reached, so sending is queued to continue automatically tomorrow.");
        }

        $campaign->status = BulkEmailCampaign::STATUS_SENDING;
        $campaign->started_at = now();
        $campaign->completed_at = null;
        $campaign->next_send_at = null;
        $campaign->save();

        return redirect()
            ->route('admin.bulk-emails.show', ['id' => $campaign->id, 'autostart' => 1])
            ->with('success', "Campaign queued for {$count} recipient(s). Live sending has started (up to {$campaign->daily_limit} per day).");
    }

    /**
     * Show campaign delivery report, live progress runner, and rejection details.
     */
    public function show(Request $request, $id)
    {
        BulkEmailCampaign::ensureDailyLimitColumns();
        $campaign = BulkEmailCampaign::with('creator')->findOrFail($id);

        if ($campaign->status !== BulkEmailCampaign::STATUS_DRAFT) {
            $campaign->recalculateCounts();
        }

        $dailyQuota = $this->service->getDailyQuotaStatus($campaign);
        if ($campaign->status === BulkEmailCampaign::STATUS_SENDING && $dailyQuota['limit_reached'] && (int) $campaign->pending_count > 0) {
            $campaign->status = BulkEmailCampaign::STATUS_SCHEDULED;
            $campaign->daily_limit_reached_at = $campaign->daily_limit_reached_at ?: now();
            $campaign->next_send_at = Carbon::tomorrow()->startOfDay();
            $campaign->save();
        }

        $statusFilter = $request->input('status', 'all');
        $search = trim((string) $request->input('search', ''));
        $sentDate = trim((string) $request->input('sent_date', ''));
        if ($sentDate !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $sentDate)) {
            $sentDate = '';
        }

        $recipientsQuery = $campaign->recipients()->orderByRaw("
            CASE status
                WHEN 'rejected' THEN 0
                WHEN 'pending' THEN 1
                ELSE 2
            END ASC
        ")->orderBy('id', 'asc');

        if ($sentDate !== '') {
            $recipientsQuery->where('status', BulkEmailRecipient::STATUS_SENT)
                ->whereDate('sent_at', $sentDate);
        } elseif (in_array($statusFilter, [
            BulkEmailRecipient::STATUS_SENT,
            BulkEmailRecipient::STATUS_REJECTED,
            BulkEmailRecipient::STATUS_PENDING,
        ], true)) {
            $recipientsQuery->where('status', $statusFilter);
        }

        if ($search !== '') {
            $recipientsQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('error_message', 'like', "%{$search}%")
                    ->orWhere('rejection_category', 'like', "%{$search}%");
            });
        }

        $recipients = $recipientsQuery->paginate(25)->withQueryString();

        $rejectionBreakdown = BulkEmailRecipient::where('campaign_id', $campaign->id)
            ->where('status', BulkEmailRecipient::STATUS_REJECTED)
            ->selectRaw('rejection_category, COUNT(*) as total')
            ->groupBy('rejection_category')
            ->orderByDesc('total')
            ->get()
            ->map(function ($row) {
                $cat = $row->rejection_category ?: 'unknown';
                return [
                    'category' => $cat,
                    'label' => BulkEmailRecipient::CATEGORY_LABELS[$cat] ?? ucwords(str_replace('_', ' ', $cat)),
                    'total' => (int) $row->total,
                ];
            });

        $smtpRetryableCount = BulkEmailRecipient::where('campaign_id', $campaign->id)
            ->where('status', BulkEmailRecipient::STATUS_REJECTED)
            ->whereIn('rejection_category', ['smtp_rejected', 'transport_error'])
            ->count();

        $dailyReport = $this->service->getDailyDeliveryReport($campaign);

        if ($request->ajax()) {
            return response()->json([
                'html' => view('admin.bulk_emails._recipients_table', compact('recipients', 'campaign'))->render(),
                'stats' => [
                    'status' => $campaign->status,
                    'status_label' => $campaign->statusLabel(),
                    'total_recipients' => (int) $campaign->total_recipients,
                    'sent_count' => (int) $campaign->sent_count,
                    'rejected_count' => (int) $campaign->rejected_count,
                    'pending_count' => (int) $campaign->pending_count,
                    'progress_percent' => $campaign->progressPercent(),
                    'delivery_rate' => $campaign->deliveryRate(),
                ],
                'daily_quota' => $dailyQuota,
                'daily_report' => $dailyReport,
                'rejection_breakdown' => $rejectionBreakdown,
                'smtp_retryable_count' => $smtpRetryableCount,
            ]);
        }

        $firstRecipient = $campaign->recipients()->with('user')->orderBy('id')->first();
        $sampleUser = $firstRecipient ? $firstRecipient->user : auth()->user();
        $mergeVars = $this->service->extractMergeVarsFromUser(
            $sampleUser,
            $firstRecipient->name ?? null,
            $firstRecipient->email ?? null
        );
        $renderedPreview = $this->service->renderEmailHtml($campaign, $mergeVars);

        return view('admin.bulk_emails.show', compact(
            'campaign',
            'recipients',
            'statusFilter',
            'search',
            'sentDate',
            'dailyQuota',
            'dailyReport',
            'rejectionBreakdown',
            'smtpRetryableCount',
            'renderedPreview'
        ));
    }

    /**
     * AJAX endpoint: process the next batch of pending recipients.
     */
    public function processBatch(Request $request, $id)
    {
        BulkEmailCampaign::ensureDailyLimitColumns();
        $campaign = BulkEmailCampaign::findOrFail($id);

        if ($request->boolean('resume') && in_array($campaign->status, [BulkEmailCampaign::STATUS_PAUSED, BulkEmailCampaign::STATUS_SCHEDULED], true) && (int) $campaign->pending_count > 0) {
            $quota = $this->service->getDailyQuotaStatus($campaign);
            if (!$quota['limit_reached']) {
                $campaign->status = BulkEmailCampaign::STATUS_SENDING;
                $campaign->next_send_at = null;
                $campaign->save();
            }
        }

        $batchSize = max(1, min(50, (int) $request->input('batch_size', 10)));
        $delayMs = max(0, min(2000, (int) $request->input('delay_ms', 0)));

        $result = $this->service->processBatch($campaign, $batchSize, $delayMs, 15.0);

        return response()->json($result);
    }

    public function pause(Request $request, $id)
    {
        $campaign = BulkEmailCampaign::findOrFail($id);
        if ($campaign->status === BulkEmailCampaign::STATUS_SENDING) {
            $campaign->status = BulkEmailCampaign::STATUS_PAUSED;
            $campaign->save();
        }

        if ($request->ajax()) {
            return response()->json(['success' => true, 'status' => $campaign->status]);
        }

        return redirect()->route('admin.bulk-emails.show', $campaign->id)->with('success', 'Campaign sending paused.');
    }

    public function updateDailyLimit(Request $request, $id)
    {
        BulkEmailCampaign::ensureDailyLimitColumns();
        $campaign = BulkEmailCampaign::findOrFail($id);

        $request->validate([
            'daily_limit' => 'required|integer|min:0|max:10000',
            'auto_continue_daily' => 'nullable|boolean',
        ]);

        $campaign->daily_limit = (int) $request->input('daily_limit');
        $campaign->auto_continue_daily = $request->boolean('auto_continue_daily');
        $campaign->save();

        $quota = $this->service->getDailyQuotaStatus($campaign);
        if ((int) $campaign->pending_count > 0) {
            if (!$quota['limit_reached'] && $campaign->status === BulkEmailCampaign::STATUS_SCHEDULED) {
                $campaign->status = BulkEmailCampaign::STATUS_SENDING;
                $campaign->next_send_at = null;
                $campaign->save();
            } elseif ($quota['limit_reached'] && $campaign->status === BulkEmailCampaign::STATUS_SENDING) {
                $campaign->status = BulkEmailCampaign::STATUS_SCHEDULED;
                $campaign->daily_limit_reached_at = $campaign->daily_limit_reached_at ?: now();
                $campaign->next_send_at = Carbon::tomorrow()->startOfDay();
                $campaign->save();
            }
        }

        $limitLabel = $campaign->daily_limit > 0 ? "{$campaign->daily_limit} emails/day" : 'Unlimited';

        return redirect()
            ->route('admin.bulk-emails.show', $campaign->id)
            ->with('success', "Daily sending settings updated ({$limitLabel}).");
    }

    public function resume(Request $request, $id)
    {
        BulkEmailCampaign::ensureDailyLimitColumns();
        $campaign = BulkEmailCampaign::findOrFail($id);
        $campaign->recalculateCounts();
        $quota = $this->service->getDailyQuotaStatus($campaign);

        if ((int) $campaign->pending_count > 0) {
            if ($quota['limit_reached']) {
                $campaign->status = BulkEmailCampaign::STATUS_SCHEDULED;
                $campaign->next_send_at = Carbon::tomorrow()->startOfDay();
                $campaign->daily_limit_reached_at = $campaign->daily_limit_reached_at ?: now();
                $campaign->save();

                return redirect()->route('admin.bulk-emails.show', $campaign->id)
                    ->with('error', "Today's daily sending limit ({$quota['daily_limit']}/day) has already been reached. Remaining emails are scheduled for tomorrow.");
            }

            $campaign->status = BulkEmailCampaign::STATUS_SENDING;
            $campaign->completed_at = null;
            $campaign->next_send_at = null;
            if (!$campaign->started_at) {
                $campaign->started_at = now();
            }
            $campaign->save();
        }

        if ($request->ajax()) {
            return response()->json(['success' => true, 'status' => $campaign->status]);
        }

        return redirect()->route('admin.bulk-emails.show', ['id' => $campaign->id, 'autostart' => 1]);
    }

    /**
     * Queue rejected recipients back to pending for next submission / retry.
     */
    public function retryRejected(Request $request, $id)
    {
        $campaign = BulkEmailCampaign::findOrFail($id);
        $scope = $request->input('scope', 'smtp_only');

        $result = $this->service->requeueRejectedForNextSubmission($campaign, $scope);

        if ((int) $result['requeued'] <= 0) {
            return redirect()
                ->route('admin.bulk-emails.show', $campaign->id)
                ->with('error', 'No matching rejected recipients to queue.');
        }

        if (!empty($result['daily_limit_reached'])) {
            return redirect()
                ->route('admin.bulk-emails.show', $campaign->id)
                ->with('success', "{$result['requeued']} rejected recipient(s) queued for next day's submission (today's daily sending limit is reached).");
        }

        return redirect()
            ->route('admin.bulk-emails.show', ['id' => $campaign->id, 'autostart' => 1])
            ->with('success', "{$result['requeued']} rejected recipient(s) queued for next submission.");
    }

    /**
     * Stream CSV delivery report for the campaign (optionally filtered by delivered date).
     */
    public function exportReport(Request $request, $id)
    {
        $campaign = BulkEmailCampaign::findOrFail($id);
        $status = $request->input('status', 'all');
        $sentDate = trim((string) $request->input('sent_date', ''));

        $query = $campaign->recipients()->orderBy('id', 'asc');
        if ($sentDate !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $sentDate)) {
            $query->where('status', BulkEmailRecipient::STATUS_SENT)
                ->whereDate('sent_at', $sentDate);
            $fileName = 'bulk_email_report_' . $campaign->id . '_day_' . $sentDate . '.csv';
        } else {
            if (in_array($status, [
                BulkEmailRecipient::STATUS_SENT,
                BulkEmailRecipient::STATUS_REJECTED,
                BulkEmailRecipient::STATUS_PENDING,
            ], true)) {
                $query->where('status', $status);
            }
            $fileName = 'bulk_email_report_' . $campaign->id . '_' . $status . '_' . date('Y-m-d_H-i-s') . '.csv';
        }

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($query) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'User ID',
                'Name',
                'Email',
                'Delivery Status',
                'Rejection Category',
                'Error Details',
                'Attempts',
                'Sent At',
            ]);

            $query->chunkById(500, function ($rows) use ($handle) {
                foreach ($rows as $row) {
                    fputcsv($handle, [
                        $row->user_id ?? '',
                        $row->name ?? '',
                        $row->email ?? '',
                        ucfirst($row->status),
                        $row->status === BulkEmailRecipient::STATUS_REJECTED ? $row->categoryLabel() : '',
                        $row->error_message ?? '',
                        $row->attempts,
                        $row->sent_at ? $row->sent_at->format('Y-m-d H:i:s') : '',
                    ]);
                }
            });

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function duplicate($id)
    {
        $source = BulkEmailCampaign::findOrFail($id);

        $copy = BulkEmailCampaign::create([
            'created_by' => auth()->id(),
            'subject' => Str::limit('Copy of ' . $source->subject, 255, ''),
            'preview_text' => $source->preview_text,
            'body_html' => $source->body_html,
            'banner_image' => $source->banner_image,
            'embed_images' => $source->embed_images,
            'daily_limit' => $source->daily_limit ?? BulkEmailCampaign::DEFAULT_DAILY_LIMIT,
            'auto_continue_daily' => $source->auto_continue_daily ?? true,
            'audience_type' => $source->audience_type,
            'audience_filters' => $source->audience_filters,
            'status' => BulkEmailCampaign::STATUS_DRAFT,
        ]);

        return redirect()
            ->route('admin.bulk-emails.edit', $copy->id)
            ->with('success', 'Campaign duplicated as a new draft.');
    }

    public function destroy($id)
    {
        $campaign = BulkEmailCampaign::findOrFail($id);
        $campaign->delete();

        return redirect()
            ->route('admin.bulk-emails.index')
            ->with('success', 'Bulk email campaign deleted.');
    }

    /**
     * AJAX image upload endpoint for Quill inline images.
     */
    public function uploadImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp,gif|max:4096',
        ]);

        $path = $this->service->storeImage($request->file('image'));

        return response()->json([
            'url' => asset($path),
            'path' => $path,
        ]);
    }

    /**
     * AJAX endpoint to delete an unused uploaded banner image from disk.
     */
    public function deleteImage(Request $request)
    {
        $request->validate([
            'path' => 'required|string|max:500',
        ]);

        $deleted = $this->service->deleteImageByPath($request->input('path'));

        return response()->json([
            'success' => true,
            'deleted' => $deleted,
        ]);
    }

    /**
     * AJAX endpoint returning matched audience counts and sample recipients.
     */
    public function previewAudience(Request $request)
    {
        $audienceType = $request->input('audience_type', 'all');
        if (!in_array($audienceType, ['all', 'selected', 'segment', 'custom'], true)) {
            $audienceType = 'all';
        }

        $filters = $this->extractAudienceFilters($request);

        return response()->json($this->service->previewAudience($audienceType, $filters));
    }

    /**
     * AJAX user search endpoint for the Selected Users recipient picker.
     */
    public function searchUsers(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $query = User::query()->select(['id', 'name', 'lname', 'email', 'user_type', 'country']);

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('lname', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%");
            });
        }

        $users = $query->orderBy('name')->limit(20)->get()->map(function ($u) {
            return [
                'id' => $u->id,
                'name' => trim(($u->name ?? '') . ' ' . ($u->lname ?? '')) ?: 'User #' . $u->id,
                'email' => $u->email ?: '(no email)',
                'user_type' => $u->user_type ?: 'legacy',
                'country' => $u->country ?: 'N/A',
            ];
        });

        return response()->json(['users' => $users]);
    }

    /**
     * AJAX endpoint returning rendered HTML email preview for desktop/mobile inspection.
     */
    public function previewEmail(Request $request)
    {
        $temp = new BulkEmailCampaign([
            'subject' => $request->input('subject', 'Email Subject Preview'),
            'preview_text' => $request->input('preview_text'),
            'body_html' => (string) $request->input('body_html', ''),
            'banner_image' => $request->input('banner_image_url'),
        ]);

        $audienceType = $request->input('audience_type', 'all');
        if (!in_array($audienceType, ['all', 'selected', 'segment', 'custom'], true)) {
            $audienceType = 'all';
        }
        $filters = $this->extractAudienceFilters($request);

        if ($audienceType === 'custom') {
            $excludedLookup = array_fill_keys($this->service->normalizeEmailArray($filters['excluded_emails'] ?? []), true);
            $custom = array_values(array_filter(
                $this->service->extractCustomRecipientsFromFilters($filters),
                fn ($entry) => !isset($excludedLookup[strtolower(trim((string) ($entry['email'] ?? '')))])
            ));
            $first = $custom[0] ?? null;
            $mergeVars = $first
                ? $this->service->extractMergeVarsFromUser(null, $first['name'], $first['email'])
                : $this->service->extractMergeVarsFromUser(auth()->user());
        } else {
            $sampleUser = $this->service->buildAudienceQuery($audienceType, $filters)
                ->orderBy('id')
                ->first() ?: auth()->user();
            $mergeVars = $this->service->extractMergeVarsFromUser($sampleUser);
        }

        $rendered = $this->service->renderEmailHtml($temp, $mergeVars);

        return response()->json([
            'subject' => $rendered['subject'],
            'html' => $rendered['html'],
            'preview_recipient' => [
                'name' => $mergeVars['full_name'],
                'email' => $mergeVars['email'],
            ],
        ]);
    }

    /**
     * AJAX endpoint to send a single live test email.
     */
    public function sendTest(Request $request)
    {
        $request->validate([
            'test_email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'body_html' => 'required|string|max:2000000',
            'preview_text' => 'nullable|string|max:255',
            'existing_banner_image' => 'nullable|string|max:500',
            'embed_images' => 'nullable|boolean',
        ]);

        try {
            $audienceType = $request->input('audience_type', 'all');
            if (!in_array($audienceType, ['all', 'selected', 'segment', 'custom'], true)) {
                $audienceType = 'all';
            }
            $filters = $this->extractAudienceFilters($request);
            $sampleUser = $audienceType === 'custom'
                ? null
                : ($this->service->buildAudienceQuery($audienceType, $filters)->orderBy('id')->first() ?: auth()->user());

            $this->service->sendTestEmail([
                'subject' => $request->input('subject'),
                'preview_text' => $request->input('preview_text'),
                'body_html' => $request->input('body_html'),
                'banner_image' => $request->input('existing_banner_image'),
                'embed_images' => $request->boolean('embed_images'),
            ], trim((string) $request->input('test_email')), $sampleUser);

            return response()->json([
                'success' => true,
                'message' => 'Test email sent to ' . trim((string) $request->input('test_email')) . '.',
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Test email failed: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Public fallback route for serving uploaded campaign images when webroot differs from public/.
     */
    public function serveImage(string $filename)
    {
        $path = $this->service->resolveLocalImagePath($filename);
        if (!$path) {
            abort(404);
        }

        return response()->file($path, [
            'Cache-Control' => 'public, max-age=31536000',
        ]);
    }

    protected function extractAudienceFilters(Request $request): array
    {
        $audienceType = $request->input('audience_type', 'all');
        $filters = [
            'exclude_admins' => $request->has('exclude_admins') ? $request->boolean('exclude_admins') : ($audienceType !== 'selected'),
            'skip_invalid' => $request->boolean('skip_invalid'),
        ];

        if ($audienceType === 'selected') {
            $filters['selected_ids'] = $this->service->normalizeIdArray($request->input('selected_ids', []));
        } elseif ($audienceType === 'custom') {
            $filters['exclude_admins'] = false;
            $rawCustom = (string) $request->input('custom_recipients_raw', '');
            $filters['custom_recipients_raw'] = $rawCustom;
            $filters['custom_recipients'] = $this->service->parseCustomRecipients($rawCustom);
        } elseif ($audienceType === 'segment') {
            foreach (['user_type', 'subscription_status', 'verification_status', 'region', 'country', 'quick_filter', 'search'] as $key) {
                $val = trim((string) $request->input($key, ''));
                if ($val !== '') {
                    $filters[$key] = $val;
                }
            }
        }

        $excludedEmails = $this->service->normalizeEmailArray($request->input('excluded_emails', []));
        if (!empty($excludedEmails)) {
            $filters['excluded_emails'] = $excludedEmails;
        }

        return $filters;
    }

    /**
     * Resolve display names for excluded email addresses that belong to registered users.
     *
     * @param  mixed  $raw
     * @return array<string, string>
     */
    protected function resolveExcludedEmailNames($raw): array
    {
        $emails = $this->service->normalizeEmailArray($raw);
        if (empty($emails)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($emails), '?'));
        $users = User::whereNotNull('email')
            ->whereRaw("LOWER(TRIM(email)) IN ({$placeholders})", $emails)
            ->select(['name', 'lname', 'email'])
            ->get();

        $map = [];
        foreach ($users as $u) {
            $key = strtolower(trim((string) $u->email));
            $full = trim(($u->name ?? '') . ' ' . ($u->lname ?? ''));
            if ($key !== '' && $full !== '') {
                $map[$key] = $full;
            }
        }

        return $map;
    }

    protected function getGroupedCountries(): array
    {
        $countryCounts = User::whereNotNull('country')
            ->where('country', '<>', '')
            ->where('country', '<>', 'N/A')
            ->groupBy('country')
            ->selectRaw('country, count(*) as total')
            ->pluck('total', 'country')
            ->sortKeys()
            ->all();

        $grouped = [];
        foreach ($countryCounts as $name => $count) {
            $continent = UserController::$countryToContinent[$name] ?? 'Others';
            $grouped[$continent][$name] = $count;
        }
        ksort($grouped);

        return $grouped;
    }
}
