<?php

namespace Tests\Feature;

use App\Models\Qualification;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class QualificationManagementTest extends TestCase
{
    protected User $superAdmin;

    protected User $regularUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superAdmin = User::where('affiliate_id', 'SL-SUPER')->first()
            ?? User::firstOrCreate(
                ['email' => 'superadmin@skilllearne.org'],
                [
                    'name' => 'Alex Rivera',
                    'password' => Hash::make('password123'),
                    'role' => 'super_admin',
                    'affiliate_id' => 'SL-SUPER',
                    'sponsor_id' => 'SL-MASTER',
                    'active_package' => 'Infinity Package',
                    'wallet_balance' => 95000.00,
                ]
            );

        $this->regularUser = User::where('email', 'user@skilllearner.com')->first()
            ?? User::firstOrCreate(
                ['email' => 'user@skilllearner.com'],
                [
                    'name' => 'Vansh Tandon',
                    'password' => Hash::make('password123'),
                    'role' => 'user',
                    'affiliate_id' => 'SL-7719',
                    'sponsor_id' => 'SL-ADMIN',
                    'active_package' => 'Advance Package',
                    'wallet_balance' => 8400.00,
                ]
            );
    }

    public function test_super_admin_can_access_qualification_admin_page(): void
    {
        $response = $this->actingAs($this->superAdmin)
            ->withSession(['user' => ['role' => 'super_admin', 'name' => 'Alex Rivera']])
            ->get('/admin/qualifications');

        $response->assertStatus(200);
        $response->assertSee('Qualification Posters Management');
        $response->assertSee('+ Upload Qualification Poster');
    }

    public function test_regular_user_cannot_access_qualification_admin_page(): void
    {
        $response = $this->actingAs($this->regularUser)
            ->withSession(['user' => ['role' => 'user', 'name' => 'Vansh Tandon']])
            ->get('/admin/qualifications');

        // Middleware role blocks non-admins
        $this->assertTrue(in_array($response->status(), [302, 403]));
    }

    public function test_super_admin_can_upload_qualification_poster_with_file(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->image('dubai_tour_poster.jpg', 1200, 800);

        $response = $this->actingAs($this->superAdmin)
            ->withSession(['user' => ['role' => 'super_admin', 'name' => 'Alex Rivera']])
            ->post('/admin/qualifications', [
                'title' => 'Dubai International Tour 2027',
                'subtitle' => '4 Days / 3 Nights 7-Star Desert Safari & Yacht Party',
                'badge' => '✈️ GLOBAL RETREAT',
                'rewards' => 'Flight Tickets + 7-Star Hotel + Desert Safari + Stage Trophy',
                'target_criteria' => 'Achieve ₹1,50,000 Direct Commission',
                'target_amount' => 150000,
                'starts_at' => date('Y-m-d'),
                'ends_at' => date('Y-m-d', strtotime('+60 days')),
                'description' => 'Top performing affiliates qualify for the grand international retreat.',
                'poster' => $file,
                'is_active' => '1',
            ]);

        $response->assertRedirect('/admin/qualifications');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('qualifications', [
            'title' => 'Dubai International Tour 2027',
            'badge' => '✈️ GLOBAL RETREAT',
            'target_amount' => '150000.00',
            'is_active' => true,
        ]);
    }

    public function test_regular_user_can_view_uploaded_qualification_poster_on_qualification_page(): void
    {
        // 1. Create a qualification with poster
        $qualification = Qualification::create([
            'title' => 'Manali Winter Leadership Camp 2026',
            'subtitle' => 'Exclusive Luxury Mountain Chalet Retreat',
            'badge' => '🏔️ LEADERSHIP CAMP',
            'rewards' => '5-Star Resort + Bonfire Gala + Flight Tickets',
            'target_criteria' => 'Achieve ₹40,000 Direct Commission',
            'target_amount' => 40000.00,
            'poster_url' => 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?w=1200',
            'is_active' => true,
        ]);

        // 2. Regular user visits /qualification
        $response = $this->actingAs($this->regularUser)
            ->withSession(['user' => ['role' => 'user', 'name' => 'Vansh Tandon']])
            ->get('/qualification');

        $response->assertStatus(200);
        $response->assertSee('Manali Winter Leadership Camp 2026');
        $response->assertSee('🏔️ LEADERSHIP CAMP');
        $response->assertSee('Download Tour Poster');
        $response->assertSee('https://images.unsplash.com/photo-1540555700478-4be289fbecef?w=1200');
    }

    public function test_super_admin_can_toggle_qualification_visibility(): void
    {
        $uniqueTitle = 'Toggle Visibility Test Tour '.uniqid();

        $qualification = Qualification::create([
            'title' => $uniqueTitle,
            'badge' => '🏖️ TEST TOUR',
            'is_active' => true,
        ]);

        // Toggle to hidden (false)
        $response = $this->actingAs($this->superAdmin)
            ->withSession(['user' => ['role' => 'super_admin', 'name' => 'Alex Rivera']])
            ->post("/admin/qualifications/{$qualification->id}/toggle-status");

        $response->assertStatus(302);
        $this->assertFalse($qualification->fresh()->is_active);

        // Student cannot see hidden qualification on /qualification
        $studentResponse = $this->actingAs($this->regularUser)
            ->withSession(['user' => ['role' => 'user', 'name' => 'Vansh Tandon']])
            ->get('/qualification');

        $studentResponse->assertStatus(200);
        $studentResponse->assertDontSee($uniqueTitle);

        // Toggle back to active (true)
        $this->actingAs($this->superAdmin)
            ->withSession(['user' => ['role' => 'super_admin', 'name' => 'Alex Rivera']])
            ->post("/admin/qualifications/{$qualification->id}/toggle-status");

        $this->assertTrue($qualification->fresh()->is_active);
    }

    public function test_super_admin_can_edit_qualification_and_delete_it(): void
    {
        $qualification = Qualification::create([
            'title' => 'Original Qualification Title',
            'badge' => '🏖️ TOUR',
            'rewards' => '5-Star Stay',
            'is_active' => true,
        ]);

        // Edit
        $editResponse = $this->actingAs($this->superAdmin)
            ->withSession(['user' => ['role' => 'super_admin', 'name' => 'Alex Rivera']])
            ->put("/admin/qualifications/{$qualification->id}", [
                'title' => 'Updated Tour Title 2026',
                'badge' => '🌟 MEGA TOUR',
                'rewards' => 'Upgraded 5-Star Luxury Villa + Flights',
                'is_active' => '1',
            ]);

        $editResponse->assertRedirect('/admin/qualifications');
        $this->assertEquals('Updated Tour Title 2026', $qualification->fresh()->title);
        $this->assertEquals('🌟 MEGA TOUR', $qualification->fresh()->badge);

        // Delete
        $deleteResponse = $this->actingAs($this->superAdmin)
            ->withSession(['user' => ['role' => 'super_admin', 'name' => 'Alex Rivera']])
            ->delete("/admin/qualifications/{$qualification->id}");

        $deleteResponse->assertRedirect('/admin/qualifications');
        $this->assertNull(Qualification::find($qualification->id));
    }
}
