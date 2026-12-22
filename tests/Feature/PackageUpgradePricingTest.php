<?php

namespace Tests\Feature;

use App\Http\Controllers\CashfreePaymentController;
use App\Models\Commission;
use App\Models\Order;
use App\Models\User;
use App\Services\CommissionService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use ReflectionMethod;
use Tests\TestCase;

class PackageUpgradePricingTest extends TestCase
{
    use DatabaseTransactions;

    public function test_commission_service_upgrade_calculation_from_advance(): void
    {
        $premiumUpgrade = CommissionService::getUpgradeDetails('Advance Package', 'premium');
        $this->assertTrue($premiumUpgrade['is_upgrade']);
        $this->assertEquals(2499, $premiumUpgrade['discount']);
        $this->assertEquals(2500, $premiumUpgrade['payable_price']); // 4999 - 2499 = 2500

        $infinityUpgrade = CommissionService::getUpgradeDetails('Advance Package', 'infinity');
        $this->assertTrue($infinityUpgrade['is_upgrade']);
        $this->assertEquals(2499, $infinityUpgrade['discount']);
        $this->assertEquals(5500, $infinityUpgrade['payable_price']); // 7999 - 2499 = 5500

        $currentUpgrade = CommissionService::getUpgradeDetails('Advance Package', 'advance');
        $this->assertFalse($currentUpgrade['is_upgrade']);
        $this->assertTrue($currentUpgrade['is_current']);

        $lowerUpgrade = CommissionService::getUpgradeDetails('Advance Package', 'basic');
        $this->assertFalse($lowerUpgrade['is_upgrade']);
        $this->assertTrue($lowerUpgrade['is_lower']);
    }

    public function test_plans_page_displays_deducted_value_for_advance_user(): void
    {
        $user = new User([
            'id' => 9999,
            'name' => 'Adarsh Pandey',
            'email' => 'adarsh.test@example.com',
            'active_package' => 'Advance Package',
            'role' => 'affiliate',
        ]);

        $response = $this->actingAs($user)->get('/plans');

        $response->assertStatus(200);
        // Current plan banner
        $response->assertSee('Advance Package');
        $response->assertSee('Worth ₹2,499');
        // Premium upgrade discounted price
        $response->assertSee('₹2,500');
        $response->assertSee('₹2,499 Advance Package value deducted');
        // Infinity upgrade discounted price
        $response->assertSee('₹5,500');
    }

    public function test_buy_now_page_displays_upgrade_calculation_for_advance_user(): void
    {
        $user = new User([
            'id' => 9999,
            'name' => 'Ravi Gond',
            'email' => 'ravi.test@example.com',
            'phone' => '9876543210',
            'active_package' => 'Advance Package',
            'role' => 'affiliate',
        ]);

        $response = $this->actingAs($user)->get('/buy-now?package=premium');

        $response->assertStatus(200);
        $response->assertSee('Upgrade to Premium Package');
        $response->assertSee('₹2,500');
        $response->assertSee('ravi.test@example.com');
    }

    public function test_upgrade_from_basic_to_advance_deducts_previous_active_and_passive_commissions(): void
    {
        Mail::fake();

        $basicPkg = CommissionService::getPackageInfo('basic');
        $advancePkg = CommissionService::getPackageInfo('advance');
        $basicActive = (float) $basicPkg['active_income'];
        $basicPassive = (float) $basicPkg['passive_income'];
        $advanceActive = (float) $advancePkg['active_income'];
        $advancePassive = (float) $advancePkg['passive_income'];

        $this->assertGreaterThan($basicActive, $advanceActive);
        $this->assertGreaterThan($basicPassive, $advancePassive);

        $upline = User::factory()->create([
            'name' => 'Differential Upline '.Str::random(4),
            'affiliate_id' => 'SL-UP-'.Str::upper(Str::random(5)),
            'active_package' => 'Advance Package',
            'payment_status' => 'paid',
            'role' => 'affiliate',
            'wallet_balance' => 0,
            'passive_earning' => 0,
            'total_earning' => 0,
        ]);

        $sponsor = User::factory()->create([
            'name' => 'Differential Sponsor '.Str::random(4),
            'affiliate_id' => 'SL-SP-'.Str::upper(Str::random(5)),
            'sponsor_id' => $upline->affiliate_id,
            'active_package' => 'Advance Package',
            'payment_status' => 'paid',
            'role' => 'affiliate',
            'wallet_balance' => 0,
            'passive_earning' => 0,
            'total_earning' => 0,
        ]);

        $buyer = User::factory()->create([
            'name' => 'Differential Buyer '.Str::random(4),
            'affiliate_id' => 'SL-BY-'.Str::upper(Str::random(5)),
            'sponsor_id' => $sponsor->affiliate_id,
            'active_package' => 'Basic Package',
            'payment_status' => 'paid',
            'role' => 'affiliate',
        ]);

        $initialResult = CommissionService::processSale(
            'Basic Package',
            $buyer->name,
            $sponsor->affiliate_id,
            $buyer,
            initialStatus: 'Credited'
        );

        $this->assertEqualsWithDelta($basicActive, (float) $initialResult['tier1']['amount'], 0.01);
        $this->assertEqualsWithDelta($basicPassive, (float) $initialResult['tier2']['amount'], 0.01);

        $buyer->update(['active_package' => 'Advance Package']);
        $upgradeResult = CommissionService::processSale(
            'Advance Package',
            $buyer->name,
            $sponsor->affiliate_id,
            $buyer,
            initialStatus: 'Credited',
            previousPackageName: 'Basic Package'
        );

        $expectedDiffActive = round($advanceActive - $basicActive, 2);
        $expectedDiffPassive = round($advancePassive - $basicPassive, 2);

        $this->assertEqualsWithDelta($expectedDiffActive, (float) $upgradeResult['tier1']['amount'], 0.01);
        $this->assertEqualsWithDelta($expectedDiffPassive, (float) $upgradeResult['tier2']['amount'], 0.01);

        $sponsor->refresh();
        $upline->refresh();

        $this->assertEqualsWithDelta($advanceActive, (float) $sponsor->wallet_balance, 0.01);
        $this->assertEqualsWithDelta($advanceActive, (float) $sponsor->total_earning, 0.01);
        $this->assertEqualsWithDelta($advancePassive, (float) $upline->passive_earning, 0.01);
        $this->assertEqualsWithDelta($advancePassive, (float) $upline->wallet_balance, 0.01);

        // Referral pages should show combined initial + upgrade income for the buyer
        $activePage = $this->actingAs($sponsor)
            ->withSession(['user' => $sponsor->toArray()])
            ->get('/active-referrals');
        $activePage->assertOk();
        $activePage->assertSee('₹'.number_format($advanceActive, 0));

        $passivePage = $this->actingAs($upline)
            ->withSession(['user' => $upline->toArray()])
            ->get('/passive-referrals');
        $passivePage->assertOk();
        $passivePage->assertSee('₹'.number_format($advancePassive, 0));
    }

    public function test_multi_step_upgrade_basic_to_growth_to_advance_totals_exact_advance_commission(): void
    {
        Mail::fake();

        $basicPkg = CommissionService::getPackageInfo('basic');
        $growthPkg = CommissionService::getPackageInfo('growth');
        $advancePkg = CommissionService::getPackageInfo('advance');

        $upline = User::factory()->create([
            'affiliate_id' => 'SL-MUP-'.Str::upper(Str::random(5)),
            'active_package' => 'Advance Package',
            'payment_status' => 'paid',
            'role' => 'affiliate',
            'wallet_balance' => 0,
            'passive_earning' => 0,
            'total_earning' => 0,
        ]);

        $sponsor = User::factory()->create([
            'affiliate_id' => 'SL-MSP-'.Str::upper(Str::random(5)),
            'sponsor_id' => $upline->affiliate_id,
            'active_package' => 'Advance Package',
            'payment_status' => 'paid',
            'role' => 'affiliate',
            'wallet_balance' => 0,
            'passive_earning' => 0,
            'total_earning' => 0,
        ]);

        $buyer = User::factory()->create([
            'name' => 'MultiStep Buyer '.Str::random(4),
            'affiliate_id' => 'SL-MBY-'.Str::upper(Str::random(5)),
            'sponsor_id' => $sponsor->affiliate_id,
            'active_package' => 'Basic Package',
            'payment_status' => 'paid',
            'role' => 'affiliate',
        ]);

        CommissionService::processSale('Basic Package', $buyer->name, $sponsor->affiliate_id, $buyer, 'Credited');

        $buyer->update(['active_package' => 'Growth Package']);
        $step1 = CommissionService::processSale('Growth Package', $buyer->name, $sponsor->affiliate_id, $buyer, 'Credited', 'Basic Package');

        $buyer->update(['active_package' => 'Advance Package']);
        $step2 = CommissionService::processSale('Advance Package', $buyer->name, $sponsor->affiliate_id, $buyer, 'Credited', 'Growth Package');

        $this->assertEqualsWithDelta((float) $growthPkg['active_income'] - (float) $basicPkg['active_income'], (float) $step1['tier1']['amount'], 0.01);
        $this->assertEqualsWithDelta((float) $growthPkg['passive_income'] - (float) $basicPkg['passive_income'], (float) $step1['tier2']['amount'], 0.01);
        $this->assertEqualsWithDelta((float) $advancePkg['active_income'] - (float) $growthPkg['active_income'], (float) $step2['tier1']['amount'], 0.01);
        $this->assertEqualsWithDelta((float) $advancePkg['passive_income'] - (float) $growthPkg['passive_income'], (float) $step2['tier2']['amount'], 0.01);

        $sponsor->refresh();
        $upline->refresh();
        $this->assertEqualsWithDelta((float) $advancePkg['active_income'], (float) $sponsor->wallet_balance, 0.01);
        $this->assertEqualsWithDelta((float) $advancePkg['passive_income'], (float) $upline->passive_earning, 0.01);
    }

    public function test_tier1_capped_on_basic_skips_zero_active_row_while_tier2_receives_differential_passive(): void
    {
        Mail::fake();

        $basicPkg = CommissionService::getPackageInfo('basic');
        $advancePkg = CommissionService::getPackageInfo('advance');

        $upline = User::factory()->create([
            'affiliate_id' => 'SL-CUP-'.Str::upper(Str::random(5)),
            'active_package' => 'Advance Package',
            'payment_status' => 'paid',
            'role' => 'affiliate',
            'wallet_balance' => 0,
            'passive_earning' => 0,
            'total_earning' => 0,
        ]);

        $sponsor = User::factory()->create([
            'affiliate_id' => 'SL-CSP-'.Str::upper(Str::random(5)),
            'sponsor_id' => $upline->affiliate_id,
            'active_package' => 'Basic Package',
            'payment_status' => 'paid',
            'role' => 'affiliate',
            'wallet_balance' => 0,
            'passive_earning' => 0,
            'total_earning' => 0,
        ]);

        $buyer = User::factory()->create([
            'name' => 'Capped Buyer '.Str::random(4),
            'affiliate_id' => 'SL-CBY-'.Str::upper(Str::random(5)),
            'sponsor_id' => $sponsor->affiliate_id,
            'active_package' => 'Basic Package',
            'payment_status' => 'paid',
            'role' => 'affiliate',
        ]);

        CommissionService::processSale('Basic Package', $buyer->name, $sponsor->affiliate_id, $buyer, 'Credited');

        $buyer->update(['active_package' => 'Advance Package']);
        $upgrade = CommissionService::processSale(
            'Advance Package',
            $buyer->name,
            $sponsor->affiliate_id,
            $buyer,
            initialStatus: 'Credited',
            previousPackageName: 'Basic Package'
        );

        $this->assertNull($upgrade['tier1']);
        $this->assertNotNull($upgrade['tier2']);
        $this->assertEqualsWithDelta(
            (float) $advancePkg['passive_income'] - (float) $basicPkg['passive_income'],
            (float) $upgrade['tier2']['amount'],
            0.01
        );

        $this->assertSame(
            0,
            Commission::where('user_id', $sponsor->id)->where('buyer_user_id', $buyer->id)->where('amount', '<=', 0)->count()
        );

        $sponsor->refresh();
        $upline->refresh();
        $this->assertEqualsWithDelta((float) $basicPkg['active_income'], (float) $sponsor->wallet_balance, 0.01);
        $this->assertEqualsWithDelta((float) $advancePkg['passive_income'], (float) $upline->passive_earning, 0.01);
    }

    public function test_admin_assign_package_and_cashfree_finalize_paid_order_deduct_prior_commissions(): void
    {
        Mail::fake();

        $basicPkg = CommissionService::getPackageInfo('basic');
        $advancePkg = CommissionService::getPackageInfo('advance');
        $expectedDiffActive = round((float) $advancePkg['active_income'] - (float) $basicPkg['active_income'], 2);
        $expectedDiffPassive = round((float) $advancePkg['passive_income'] - (float) $basicPkg['passive_income'], 2);

        $admin = User::factory()->create([
            'role' => 'super_admin',
            'payment_status' => 'paid',
        ]);

        $upline = User::factory()->create([
            'affiliate_id' => 'SL-FUP-'.Str::upper(Str::random(5)),
            'active_package' => 'Advance Package',
            'payment_status' => 'paid',
            'role' => 'affiliate',
            'wallet_balance' => 0,
            'passive_earning' => 0,
            'total_earning' => 0,
        ]);

        $sponsor = User::factory()->create([
            'affiliate_id' => 'SL-FSP-'.Str::upper(Str::random(5)),
            'sponsor_id' => $upline->affiliate_id,
            'active_package' => 'Advance Package',
            'payment_status' => 'paid',
            'role' => 'affiliate',
            'wallet_balance' => 0,
            'passive_earning' => 0,
            'total_earning' => 0,
        ]);

        // Buyer already paid for Basic (even without legacy Commission row — previousPackageName still deducts)
        $adminBuyer = User::factory()->create([
            'name' => 'Admin Upgrade Buyer',
            'affiliate_id' => 'SL-ABY-'.Str::upper(Str::random(5)),
            'sponsor_id' => $sponsor->affiliate_id,
            'active_package' => 'Basic Package',
            'payment_status' => 'paid',
            'role' => 'affiliate',
        ]);

        $resp = $this->actingAs($admin)->post("/admin/users/{$adminBuyer->id}/assign-package", [
            'package_name' => 'Advance Package',
            'payment_status' => 'paid',
            'unlock_courses' => 'none',
            'distribute_commission' => true,
        ]);
        $resp->assertRedirect();

        $sponsor->refresh();
        $upline->refresh();
        $this->assertEqualsWithDelta($expectedDiffActive, (float) $sponsor->wallet_balance, 0.01);
        $this->assertEqualsWithDelta($expectedDiffPassive, (float) $upline->passive_earning, 0.01);

        // Cashfree upgrade buyer: previously paid on Basic Package
        $cfBuyer = User::factory()->create([
            'name' => 'Cashfree Upgrade Buyer',
            'affiliate_id' => 'SL-CFBY-'.Str::upper(Str::random(5)),
            'sponsor_id' => $sponsor->affiliate_id,
            'active_package' => 'Basic Package',
            'payment_status' => 'paid',
            'role' => 'affiliate',
        ]);

        $orderId = 'SKL_'.date('ymd').'_'.$cfBuyer->id.'_9999';
        Order::create([
            'order_id' => $orderId,
            'user_id' => $cfBuyer->id,
            'buyer_name' => $cfBuyer->name,
            'buyer_email' => $cfBuyer->email,
            'buyer_phone' => $cfBuyer->phone ?? '9999999999',
            'sponsor_id' => $sponsor->affiliate_id,
            'package_name' => 'Advance Package',
            'package_slug' => 'advance',
            'amount' => max(1, (float) $advancePkg['price'] - (float) $basicPkg['price']),
            'original_amount' => (float) $advancePkg['price'],
            'payment_method' => 'cashfree',
            'payment_status' => 'pending',
            'gateway_payload' => [
                'is_upgrade' => true,
                'previous_package' => 'Basic Package',
            ],
        ]);

        $controller = new CashfreePaymentController;
        $method = new ReflectionMethod(CashfreePaymentController::class, 'finalizePaidOrder');
        $method->setAccessible(true);
        $method->invoke($controller, $orderId, ['order_status' => 'PAID']);

        $sponsor->refresh();
        $upline->refresh();
        $this->assertEqualsWithDelta($expectedDiffActive * 2, (float) $sponsor->wallet_balance, 0.01);
        $this->assertEqualsWithDelta($expectedDiffPassive * 2, (float) $upline->passive_earning, 0.01);
    }

    public function test_logged_in_process_buy_now_upgrade_deducts_prior_commission_from_pending_payout(): void
    {
        Mail::fake();

        $basicPkg = CommissionService::getPackageInfo('basic');
        $advancePkg = CommissionService::getPackageInfo('advance');
        $expectedDiffActive = round((float) $advancePkg['active_income'] - (float) $basicPkg['active_income'], 2);
        $expectedDiffPassive = round((float) $advancePkg['passive_income'] - (float) $basicPkg['passive_income'], 2);

        $upline = User::factory()->create([
            'affiliate_id' => 'SL-BUP-'.Str::upper(Str::random(5)),
            'active_package' => 'Advance Package',
            'payment_status' => 'paid',
            'role' => 'affiliate',
        ]);

        $sponsor = User::factory()->create([
            'affiliate_id' => 'SL-BSP-'.Str::upper(Str::random(5)),
            'sponsor_id' => $upline->affiliate_id,
            'active_package' => 'Advance Package',
            'payment_status' => 'paid',
            'role' => 'affiliate',
        ]);

        $buyer = User::factory()->create([
            'name' => 'Checkout Upgrade Buyer',
            'affiliate_id' => 'SL-BBY-'.Str::upper(Str::random(5)),
            'sponsor_id' => $sponsor->affiliate_id,
            'active_package' => 'Basic Package',
            'payment_status' => 'paid',
            'role' => 'affiliate',
        ]);

        $response = $this->actingAs($buyer)
            ->withSession(['user' => $buyer->toArray()])
            ->post('/process-buy-now', [
                'package' => 'advance',
                'name' => $buyer->name,
                'email' => $buyer->email,
                'phone' => $buyer->phone ?? '9876543210',
                'payment_method' => 'upi',
            ]);

        $response->assertRedirect('/payment-status');
        $this->assertSame('Basic Package', session('last_order.previous_package'));

        $activeComm = Commission::where('user_id', $sponsor->id)
            ->where('buyer_user_id', $buyer->id)
            ->where('commission_type', 'like', 'Active Income%')
            ->first();
        $passiveComm = Commission::where('user_id', $upline->id)
            ->where('buyer_user_id', $buyer->id)
            ->where('commission_type', 'like', 'Passive Income%')
            ->first();

        $this->assertNotNull($activeComm);
        $this->assertNotNull($passiveComm);
        $this->assertSame('Pending', $activeComm->status);
        $this->assertEqualsWithDelta($expectedDiffActive, (float) $activeComm->amount, 0.01);
        $this->assertEqualsWithDelta($expectedDiffPassive, (float) $passiveComm->amount, 0.01);
    }

    public function test_differential_active_and_passive_deduction_works_across_all_higher_package_jumps(): void
    {
        Mail::fake();

        $upgradePairs = [
            ['basic', 'premium'],
            ['basic', 'infinity'],
            ['growth', 'premium'],
            ['growth', 'infinity'],
            ['advance', 'infinity'],
            ['premium', 'infinity'],
        ];

        $upline = User::factory()->create([
            'affiliate_id' => 'SL-ALLUP-'.Str::upper(Str::random(5)),
            'active_package' => 'Infinity Package',
            'payment_status' => 'paid',
            'role' => 'affiliate',
            'wallet_balance' => 0,
            'passive_earning' => 0,
            'total_earning' => 0,
        ]);

        $sponsor = User::factory()->create([
            'affiliate_id' => 'SL-ALLSP-'.Str::upper(Str::random(5)),
            'sponsor_id' => $upline->affiliate_id,
            'active_package' => 'Infinity Package',
            'payment_status' => 'paid',
            'role' => 'affiliate',
            'wallet_balance' => 0,
            'passive_earning' => 0,
            'total_earning' => 0,
        ]);

        foreach ($upgradePairs as [$fromSlug, $toSlug]) {
            $fromPkg = CommissionService::getPackageInfo($fromSlug);
            $toPkg = CommissionService::getPackageInfo($toSlug);

            $buyer = User::factory()->create([
                'name' => 'Matrix Buyer '.Str::upper(Str::random(5)),
                'affiliate_id' => 'SL-MAT-'.Str::upper(Str::random(5)),
                'sponsor_id' => $sponsor->affiliate_id,
                'active_package' => $fromPkg['name'],
                'payment_status' => 'paid',
                'role' => 'affiliate',
            ]);

            $initial = CommissionService::processSale(
                $fromPkg['name'],
                $buyer->name,
                $sponsor->affiliate_id,
                $buyer,
                initialStatus: 'Credited'
            );

            $this->assertEqualsWithDelta((float) $fromPkg['active_income'], (float) $initial['tier1']['amount'], 0.01);
            $this->assertEqualsWithDelta((float) $fromPkg['passive_income'], (float) $initial['tier2']['amount'], 0.01);

            $buyer->update(['active_package' => $toPkg['name']]);
            $upgrade = CommissionService::processSale(
                $toPkg['name'],
                $buyer->name,
                $sponsor->affiliate_id,
                $buyer,
                initialStatus: 'Credited',
                previousPackageName: $fromPkg['name']
            );

            $expectedActiveDiff = round((float) $toPkg['active_income'] - (float) $fromPkg['active_income'], 2);
            $expectedPassiveDiff = round((float) $toPkg['passive_income'] - (float) $fromPkg['passive_income'], 2);

            $this->assertEqualsWithDelta($expectedActiveDiff, (float) $upgrade['tier1']['amount'], 0.01);
            $this->assertEqualsWithDelta($expectedPassiveDiff, (float) $upgrade['tier2']['amount'], 0.01);
        }
    }
}
