<?php

namespace App\Console\Commands;

use App\BulkEmailCampaign;
use App\Services\BulkEmailService;
use Illuminate\Console\Command;

class ProcessBulkEmails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bulk-email:process
        {campaign_id? : Optional campaign ID to process}
        {--batch=25 : Recipients per batch (1-50)}
        {--delay=0 : Delay in milliseconds between individual emails}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process pending recipients for active bulk email campaigns';

    public function handle(BulkEmailService $service): int
    {
        $campaignId = $this->argument('campaign_id');
        $batchSize = max(1, min(50, (int) $this->option('batch')));
        $delayMs = max(0, min(2000, (int) $this->option('delay')));

        $query = BulkEmailCampaign::where('status', BulkEmailCampaign::STATUS_SENDING);
        if ($campaignId) {
            $query->where('id', (int) $campaignId);
        }

        $campaigns = $query->orderBy('id')->get();
        if ($campaigns->isEmpty()) {
            $this->info('No active sending campaigns found.');
            return 0;
        }

        foreach ($campaigns as $campaign) {
            $this->info("Processing Campaign #{$campaign->id}: {$campaign->subject}");

            do {
                $result = $service->processBatch($campaign, $batchSize, $delayMs, 30.0);
                $this->line(sprintf(
                    '  Batch: %d processed (%d sent, %d rejected) | Total: %d/%d (%.1f%%)',
                    $result['batch_processed'],
                    $result['batch_sent'],
                    $result['batch_rejected'],
                    $result['processed_count'],
                    $result['total_recipients'],
                    $result['progress_percent']
                ));
            } while (!$result['done'] && $result['batch_processed'] > 0 && $result['status'] === BulkEmailCampaign::STATUS_SENDING);

            $this->info("Finished Campaign #{$campaign->id} (Status: {$result['status']}, Sent: {$result['sent_count']}, Rejected: {$result['rejected_count']}).");
        }

        return 0;
    }
}
