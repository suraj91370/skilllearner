<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Reset today's earnings and leaderboard automatically at 12:00 AM IST (Indian Standard Time)
Schedule::command('earnings:reset-daily')
    ->dailyAt('00:00')
    ->timezone('Asia/Kolkata')
    ->description('Reset today earnings and leaderboard rankings at 12:00 AM IST');
