<?php

namespace App\Console\Commands;

use App\Rules\ValidPersonName;
use App\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PruneUnverifiedUsers extends Command
{
    protected $signature = 'users:prune-unverified
        {--hours= : Hours before an unverified account is pruned (default from config)}
        {--spam : Also prune recent unverified accounts whose first or last name fails human-name validation}
        {--dry-run : Preview matching accounts without deleting}';

    protected $description = 'Remove stale or bot-created unverified user accounts safely.';

    public function handle(): int
    {
        $hoursOption = $this->option('hours');
        $hours = $hoursOption !== null && $hoursOption !== ''
            ? max(0, (int) $hoursOption)
            : max(1, (int) config('registration_protection.unverified_prune_hours', 48));

        $cutoff = now()->subHours($hours);
        $includeSpam = (bool) $this->option('spam');
        $dryRun = (bool) $this->option('dry-run');

        $query = User::query()
            ->whereNull('email_verified_at')
            ->where(function ($q) {
                $q->whereNull('check_subscription')
                    ->orWhere('check_subscription', 0);
            })
            ->where(function ($q) {
                $q->whereNull('subscription_id')
                    ->orWhere('subscription_id', 0);
            });

        if (Schema::hasColumn('users', 'reclaimed_at')) {
            $query->whereNull('reclaimed_at');
        }

        if (Schema::hasTable('subscription_team_members')) {
            $query->whereNotIn('id', DB::table('subscription_team_members')->select('member_id')->whereNotNull('member_id'))
                ->whereNotIn('id', DB::table('subscription_team_members')->select('owner_id')->whereNotNull('owner_id'));
        }

        $candidates = $query->orderBy('id')->get();

        $toDelete = $candidates->filter(function (User $user) use ($cutoff, $includeSpam): bool {
            if ($user->isAdmin()) {
                return false;
            }

            $isExpired = $user->created_at !== null && $user->created_at->lessThanOrEqualTo($cutoff);
            if ($isExpired) {
                return true;
            }

            if ($includeSpam) {
                return !ValidPersonName::isValid($user->name) || !ValidPersonName::isValid($user->lname);
            }

            return false;
        })->values();

        if ($toDelete->isEmpty()) {
            $this->info('No unverified accounts matched the pruning criteria.');

            return self::SUCCESS;
        }

        if ($dryRun) {
            $this->warn(sprintf('Dry run: %d unverified account(s) would be deleted.', $toDelete->count()));
            $this->table(
                ['ID', 'Name', 'Email', 'Created At'],
                $toDelete->take(25)->map(fn (User $user) => [
                    $user->id,
                    mb_strimwidth(trim(($user->name ?? '') . ' ' . ($user->lname ?? '')), 0, 50, '...'),
                    $user->email,
                    $user->created_at ? $user->created_at->toDateTimeString() : 'N/A',
                ])->all()
            );

            return self::SUCCESS;
        }

        $deleted = User::query()
            ->whereIn('id', $toDelete->pluck('id'))
            ->delete();

        $this->info(sprintf('Pruned %d unverified account(s).', $deleted));

        return self::SUCCESS;
    }
}
