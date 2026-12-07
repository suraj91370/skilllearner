<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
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
}
