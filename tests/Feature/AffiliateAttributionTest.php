<?php

namespace Tests\Feature;

use App\Models\Commission;
use App\Models\Order;
use App\Models\User;
use App\Services\CommissionService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Tests\TestCase;

class AffiliateAttributionTest extends TestCase
{
    use DatabaseTransactions;

    public function test_checkout_shows_the_user_who_shared_the_affiliate_link(): void
    {
        $sponsor = User::factory()->create([
            'name' => 'Affiliate Link Owner',
            'affiliate_id' => 'SL-LINK-OWNER',
            'role' => 'affiliate',
            'payment_status' => 'paid',
        ]);

        $response = $this->get('/buy-now?package=basic&ref='.$sponsor->affiliate_id);

        $response->assertOk();
        $response->assertSee('Referral link shared by');
        $response->assertSee('Affiliate Link Owner');
        $response->assertSee('SL-LINK-OWNER');
    }

    public function test_plans_and_register_show_link_owner_and_persist_referral_to_checkout(): void
    {
        $sponsor = User::factory()->create([
            'name' => 'Plans Referrer Owner',
            'affiliate_id' => 'SL-PLANS-OWNER',
            'role' => 'affiliate',
            'payment_status' => 'paid',
        ]);

        $plansResp = $this->get('/plans?ref='.$sponsor->affiliate_id);
        $plansResp->assertOk();
        $plansResp->assertSee('Referral link shared by');
        $plansResp->assertSee('Plans Referrer Owner');
        $plansResp->assertSee('SL-PLANS-OWNER');

        $registerResp = $this->get('/register?ref='.$sponsor->affiliate_id);
        $registerResp->assertOk();
        $registerResp->assertSee('Referral link shared by');
        $registerResp->assertSee('Plans Referrer Owner');
        $registerResp->assertSee('SL-PLANS-OWNER');

        // Navigating to /buy-now without ?ref still keeps the shared link owner via session
        $checkoutResp = $this->get('/buy-now?package=basic');
        $checkoutResp->assertOk();
        $checkoutResp->assertSee('Plans Referrer Owner');
        $checkoutResp->assertSee('SL-PLANS-OWNER');
    }

    public function test_affiliate_link_page_identifies_the_account_owning_its_links(): void
    {
        $user = User::factory()->create([
            'name' => 'Affiliate Page Owner',
            'affiliate_id' => 'SL-PAGE-OWNER',
            'role' => 'affiliate',
            'payment_status' => 'paid',
        ]);

        $response = $this->actingAs($user)->get('/affiliate-link');

        $response->assertOk();
        $response->assertSee('These links are tracked under');
        $response->assertSee('Affiliate Page Owner');
        $response->assertSee('SL-PAGE-OWNER');
    }

    public function test_admin_user_list_shows_the_referrer_name_and_affiliate_id(): void
    {
        $admin = User::factory()->create([
            'name' => 'Attribution Super Admin',
            'email' => 'attribution-admin@example.test',
            'affiliate_id' => 'SL-ATTR-ADMIN',
            'role' => 'super_admin',
            'payment_status' => 'paid',
        ]);

        $sponsor = User::factory()->create([
            'name' => 'Admin List Referrer',
            'affiliate_id' => 'SL-LIST-REFERRER',
            'role' => 'affiliate',
            'payment_status' => 'paid',
        ]);

        User::factory()->create([
            'name' => 'Referred Student',
            'affiliate_id' => 'SL-REFERRED-STUDENT',
            'sponsor_id' => $sponsor->affiliate_id,
            'role' => 'affiliate',
            'payment_status' => 'paid',
        ]);

        $response = $this->actingAs($admin)->get('/admin/users');

        $response->assertOk();
        $response->assertSee('Referred By');
        $response->assertSee('Admin List Referrer');
        $response->assertSee('SL-LIST-REFERRER');
    }

    public function test_admin_orders_shows_shared_link_owner(): void
    {
        $admin = User::factory()->create([
            'role' => 'super_admin',
            'payment_status' => 'paid',
        ]);

        $sponsor = User::factory()->create([
            'name' => 'Order Link Owner',
            'affiliate_id' => 'SL-ORDER-OWNER',
            'role' => 'affiliate',
            'payment_status' => 'paid',
        ]);

        $buyer = User::factory()->create([
            'name' => 'Order Buyer Student',
            'sponsor_id' => $sponsor->affiliate_id,
            'payment_status' => 'paid',
        ]);

        Order::create([
            'order_id' => 'ORD-TEST-'.strtoupper(Str::random(6)),
            'user_id' => $buyer->id,
            'buyer_name' => $buyer->name,
            'buyer_email' => $buyer->email,
            'buyer_phone' => '9876543210',
            'sponsor_id' => $sponsor->affiliate_id,
            'package_name' => 'Basic Package',
            'package_slug' => 'basic',
            'amount' => 599,
            'payment_method' => 'cashfree',
            'payment_status' => 'paid',
        ]);

        $response = $this->actingAs($admin)->get('/admin/orders');

        $response->assertOk();
        $response->assertSee('Referred By (Link Owner)');
        $response->assertSee('Order Link Owner');
        $response->assertSee('SL-ORDER-OWNER');
    }

    public function test_active_and_passive_commissions_credit_to_link_owner_and_upline_on_paid_referral(): void
    {
        Mail::fake();

        $suffix = strtoupper(Str::random(6));

        $upline = User::factory()->create([
            'name' => 'Tier2 Upline Owner',
            'affiliate_id' => 'SKL-UP-'.$suffix,
            'active_package' => 'Advance Package',
            'payment_status' => 'paid',
            'wallet_balance' => 0,
            'total_earning' => 0,
            'passive_earning' => 0,
        ]);

        $sponsor = User::factory()->create([
            'name' => 'Tier1 Link Sharer',
            'affiliate_id' => 'SKL-SP-'.$suffix,
            'sponsor_id' => $upline->affiliate_id,
            'active_package' => 'Advance Package',
            'payment_status' => 'paid',
            'wallet_balance' => 0,
            'total_earning' => 0,
            'passive_earning' => 0,
        ]);

        $admin = User::factory()->create([
            'role' => 'super_admin',
            'payment_status' => 'paid',
        ]);

        $buyer = User::factory()->create([
            'name' => 'Referred Paid Buyer',
            'sponsor_id' => $sponsor->affiliate_id,
            'active_package' => 'Basic Package',
            'payment_status' => 'pending',
        ]);
        $buyer->forceFill(['email_verified_at' => null])->save();

        // Admin verifies & activates account (e.g. from /admin/users or Mark Paid)
        $verifyResp = $this->actingAs($admin)
            ->post(route('admin.users.verify-account', $buyer->id));

        $verifyResp->assertRedirect();

        $this->assertEquals(420.0, (float) $sponsor->fresh()->wallet_balance);
        $this->assertEquals(420.0, (float) $sponsor->fresh()->total_earning);
        $this->assertEquals(50.0, (float) $upline->fresh()->wallet_balance);
        $this->assertEquals(50.0, (float) $upline->fresh()->passive_earning);

        $this->assertDatabaseHas('commissions', [
            'user_id' => $sponsor->id,
            'buyer_user_id' => $buyer->id,
            'commission_type' => 'Active Income (Tier-1)',
            'status' => 'Credited',
            'amount' => 420.00,
        ]);

        $this->assertDatabaseHas('commissions', [
            'user_id' => $upline->id,
            'buyer_user_id' => $buyer->id,
            'commission_type' => 'Passive Income (Tier-2)',
            'status' => 'Credited',
            'amount' => 50.00,
        ]);

        // Verify Active Referrals and Passive Referrals portal pages display the earnings
        $activePage = $this->actingAs($sponsor)->get('/active-referrals');
        $activePage->assertOk();
        $activePage->assertSee('Referred Paid Buyer');

        $passivePage = $this->actingAs($upline)->get('/passive-referrals');
        $passivePage->assertOk();
        $passivePage->assertSee('Referred Paid Buyer');
    }
}
