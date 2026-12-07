<?php

namespace Tests\Feature;

use App\Models\Commission;
use App\Models\Setting;
use App\Models\User;
use App\Services\CommissionService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class DailyLeaderboardResetTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
    }

    public function test_artisan_reset_daily_command_runs_successfully(): void
    {
        $exitCode = Artisan::call('earnings:reset-daily', ['--force' => true]);
        $this->assertEquals(0, $exitCode);

        $output = Artisan::output();
        $this->assertStringContainsString('12:00 AM IST', $output);
        $this->assertStringContainsString('Daily reset complete', $output);
    }

    public function test_previous_day_user_today_earning_is_reset_to_zero_after_midnight(): void
    {
        $timezone = 'Asia/Kolkata';

        // 1. Create a test user with old today_earning from yesterday
        $user = User::firstOrCreate(
            ['email' => 'yesterday_earner@skilllearner.com'],
            [
                'name' => 'Yesterday Top Earner',
                'password' => bcrypt('password'),
                'role' => 'user',
                'affiliate_id' => 'SL-YEST-99',
                'active_package' => 'Advance Package',
                'today_earning' => 15000.00,
                'total_earning' => 50000.00,
            ]
        );

        // Manually touch updated_at to yesterday
        $yesterday = Carbon::now($timezone)->subDay()->setTime(14, 0, 0);
        $user->today_earning = 15000.00;
        $user->updated_at = $yesterday;
        $user->save(['timestamps' => false]);

        // Force reset
        Setting::set('last_daily_earning_reset_date', $yesterday->format('Y-m-d'));
        CommissionService::resetDailyEarningsIfNewDay(true);

        $this->assertEquals(0.00, (float) $user->fresh()->today_earning);
    }

    public function test_todays_leaderboard_does_not_display_yesterday_earners(): void
    {
        $timezone = 'Asia/Kolkata';
        $yesterday = Carbon::now($timezone)->subDay()->setTime(16, 0, 0);

        // User who earned yesterday
        $yesterdayUser = User::firstOrCreate(
            ['email' => 'old_earner_check@skilllearner.com'],
            [
                'name' => 'Old Earner Yesterday',
                'password' => bcrypt('password'),
                'role' => 'user',
                'affiliate_id' => 'SL-OLD-11',
                'active_package' => 'Advance Package',
                'today_earning' => 20000.00,
                'total_earning' => 20000.00,
            ]
        );
        $yesterdayUser->today_earning = 20000.00;
        $yesterdayUser->updated_at = $yesterday;
        $yesterdayUser->save(['timestamps' => false]);

        // Commission was earned yesterday
        Commission::firstOrCreate(
            ['buyer_name' => 'Old Buyer 1', 'user_id' => $yesterdayUser->id],
            [
                'package_name' => 'Advance Package',
                'amount' => 20000.00,
                'commission_type' => 'Active',
                'status' => 'Credited',
                'created_at' => $yesterday,
            ]
        );

        // Visit /leaderboard as an authenticated user
        $yesterdayUser->payment_status = 'paid';
        $yesterdayUser->save(['timestamps' => false]);
        $response = $this->actingAs($yesterdayUser)->get('/leaderboard');
        $response->assertStatus(200);

        // In TODAY'S LEADERBOARD, Old Earner Yesterday should NOT be listed as having today's earnings
        // The controller's getDynamicLeaderboard('today') should return 0 for this user
        $dailyData = $response->viewData('dailyLeaderboard');
        $found = collect($dailyData)->firstWhere('name', 'Old Earner Yesterday');

        $this->assertNull($found, 'Yesterday earner should not be on Today leaderboard after 12:00 AM IST');
    }

    public function test_today_earner_with_commission_today_appears_on_today_leaderboard(): void
    {
        $timezone = 'Asia/Kolkata';
        $todayNow = Carbon::now($timezone);
        $uniq = uniqid();

        $todayUser = User::create([
            'name' => 'Fresh Today Earner '.$uniq,
            'email' => 'today_earner_'.$uniq.'@skilllearner.com',
            'password' => bcrypt('password'),
            'role' => 'user',
            'affiliate_id' => 'SL-TODAY-'.rand(1000, 9999),
            'active_package' => 'Infinity Package',
            'payment_status' => 'paid',
            'today_earning' => 5500.00,
            'total_earning' => 5500.00,
        ]);

        // Add a credited commission TODAY
        Commission::create([
            'user_id' => $todayUser->id,
            'buyer_name' => 'Today Buyer Customer',
            'package_name' => 'Infinity Package',
            'amount' => 5500.00,
            'commission_type' => 'Active',
            'status' => 'Credited',
            'created_at' => $todayNow,
        ]);

        $response = $this->actingAs($todayUser)->get('/leaderboard');
        $response->assertStatus(200);

        $dailyData = $response->viewData('dailyLeaderboard');
        $found = collect($dailyData)->firstWhere('name', 'Fresh Today Earner '.$uniq);

        $this->assertNotNull($found, 'User who earned today after 12:00 AM IST must appear on Today leaderboard');
        $this->assertEquals(5500.00, $found['earnings']);
    }
}
