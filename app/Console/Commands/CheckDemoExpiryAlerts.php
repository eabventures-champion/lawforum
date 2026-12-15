<?php

namespace App\Console\Commands;

use App\Services\DemoLifecycleService;
use App\User;
use Illuminate\Console\Command;

class CheckDemoExpiryAlerts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'demo:check-expiry-alerts';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Evaluate Demo & Extension durations for demo accounts and send 5-day, 3-day, and Premium upgrade notifications.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $users = User::whereNotNull('demo_started_at')
            ->where(function ($q) {
                $q->where('check_subscription', false)
                  ->orWhereNull('check_subscription')
                  ->orWhere('subscription_expiry', '<', now());
            })
            ->get();

        $counts = [
            'evaluated' => 0,
            'demo_expiring_soon' => 0,
            'extension_active' => 0,
            'extension_expiring_soon' => 0,
            'extension_expired' => 0,
        ];

        foreach ($users as $user) {
            $status = DemoLifecycleService::evaluateUser($user);
            $counts['evaluated']++;
            $phase = $status['phase'] ?? 'none';
            if (isset($counts[$phase])) {
                $counts[$phase]++;
            }
        }

        $this->info(
            "Evaluated {$counts['evaluated']} demo user(s): " .
            "demo_expiring_soon={$counts['demo_expiring_soon']}, " .
            "extension_active={$counts['extension_active']}, " .
            "extension_expiring_soon={$counts['extension_expiring_soon']}, " .
            "extension_expired={$counts['extension_expired']}."
        );

        return 0;
    }
}
