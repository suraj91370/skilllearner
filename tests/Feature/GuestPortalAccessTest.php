<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class GuestPortalAccessTest extends TestCase
{
    public function test_guest_viewing_social_community_does_not_auto_login_as_demo_user_or_show_sidebar(): void
    {
        $response = $this->get('/social-community');

        $response->assertStatus(200);
        $this->assertGuest();
        $this->assertFalse(session()->has('user'));
        $response->assertSee('Official Social Communities');
        $response->assertSee('Login to Account');
        $response->assertDontSee('Demo User');
        $response->assertDontSee('<aside class="portal-sidebar-card">', false);
        $response->assertDontSee('<div class="sidebar-role-header">', false);
    }

    public function test_guest_viewing_affiliate_training_does_not_auto_login_as_demo_user_or_show_sidebar(): void
    {
        $response = $this->get('/affiliate-training');

        $response->assertStatus(200);
        $this->assertGuest();
        $this->assertFalse(session()->has('user'));
        $response->assertSee('Elite Affiliate Training Center');
        $response->assertSee('Login to Account');
        $response->assertDontSee('Demo User');
        $response->assertDontSee('<aside class="portal-sidebar-card">', false);
        $response->assertDontSee('<div class="sidebar-role-header">', false);
    }

    public function test_guest_cannot_open_any_other_portal_pages(): void
    {
        $protectedRoutes = [
            '/dashboard',
            '/my-courses',
            '/profile',
            '/kyc',
            '/leaderboard',
            '/affiliate-link',
            '/active-referrals',
            '/passive-referrals',
            '/my-payout',
            '/qualification',
            '/marketing-tool',
            '/webinars',
            '/live-offers',
            '/videos',
            '/classroom',
        ];

        foreach ($protectedRoutes as $uri) {
            $response = $this->get($uri);
            $response->assertRedirect(route('login'));
            $this->assertGuest();
        }
    }

    public function test_authenticated_user_still_sees_portal_sidebar_on_social_community_and_training(): void
    {
        $user = User::where('email', 'user@skilllearner.com')->first()
            ?? User::create([
                'name' => 'Vansh Tandon',
                'email' => 'user@skilllearner.com',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'payment_status' => 'paid',
                'affiliate_id' => 'SL-7719',
                'active_package' => 'Advance Package',
            ]);

        $communityResponse = $this->actingAs($user)->get('/social-community');
        $communityResponse->assertStatus(200);
        $communityResponse->assertSee('<aside class="portal-sidebar-card">', false);
        $communityResponse->assertSee($user->name);

        $trainingResponse = $this->actingAs($user)->get('/affiliate-training');
        $trainingResponse->assertStatus(200);
        $trainingResponse->assertSee('<aside class="portal-sidebar-card">', false);
    }
}
