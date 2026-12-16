<?php

namespace App\Console\Commands;

use App\BulkEmailCampaign;
use App\Services\BulkEmailService;
use Illuminate\Console\Command;

class ProcessDailyBulkEmails extends Command
{
    protected $signature = 'bulk-emails:process-daily {--batch=25 : Max emails to attempt per campaign run}';

    protected $description = 'Continue sending scheduled daily bulk email campaigns up to each campaign daily limit.';

    public function handle(BulkEmailService $service): int
    {
        BulkEmailCampaign::ensureDailyLimitColumns();

        $batchSize = max(1, min(50, (int) $this->option('batch')));

        $campaigns = BulkEmailCampaign::where('auto_continue_daily', true)
            ->where('pending_count', '>', 0)
            ->whereIn('status', [BulkEmailCampaign::STATUS_SCHEDULED, BulkEmailCampaign::STATUS_SENDING])
            ->where(function ($q) {
                $q->whereNull('next_send_at')
                  ->orWhere('next_send_at', '<=', now());
            })
            ->orderBy('id', 'asc')
            ->get();

        if ($campaigns->isEmpty()) {
            $this->info('No bulk email campaigns due for daily processing.');
            return 0;
        }

        foreach ($campaigns as $campaign) {
            $totalSentThisRun = 0;

            while (true) {
                $res = $service->processBatch($campaign, $batchSize, 150, 45.0);
                $totalSentThisRun += (int) ($res['batch_sent'] ?? 0);

                if (!empty($res['done']) || !empty($res['daily_limit_reached']) || ($res['batch_processed'] ?? 0) === 0) {
                    break;
                }
            }

            $this->info("Campaign #{$campaign->id} ({$campaign->subject}): sent {$totalSentThisRun}, status={$campaign->status}, pending={$campaign->pending_count}");
        }

        return 0;
    }
}
