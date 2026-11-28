<?php

namespace App\Console\Commands;

use App\Services\CommissionService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class ResetDailyEarnings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'earnings:reset-daily {--force : Force reset even if already run today}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reset today earnings and leaderboard rankings at 12:00 AM IST (Indian Standard Time)';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $timezone = 'Asia/Kolkata';
        $now = Carbon::now($timezone);
        $this->info("Running Daily Earnings & Leaderboard Reset at 12:00 AM IST. Current IST Time: {$now->toDateTimeString()}");

        $force = (bool) $this->option('force');
        $updatedCount = CommissionService::resetDailyEarningsIfNewDay($force);

        $this->info("✅ Daily reset complete. {$updatedCount} users updated to 0.00 today earnings.");

        return Command::SUCCESS;
    }
}
