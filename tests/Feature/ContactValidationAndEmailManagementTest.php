<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ContactValidationAndEmailManagementTest extends TestCase
{
    public function test_checkout_blocks_invalid_email_and_phone(): void
    {
        $unique = time().rand(100, 999);
        $badEmail = "typo{$unique}@gamil.com";

        $respEmail = $this->post('/payment/cashfree/initiate', [
            'name' => 'Checkout Tester',
            'email' => $badEmail,
            'phone' => '9876543210',
            'password' => 'secret123',
            'package' => 'advance',
        ]);

        $respEmail->assertSessionHasErrors('email');
        $this->assertDatabaseMissing('users', ['email' => $badEmail]);

        $goodEmail = "validbuyer{$unique}@gmail.com";
        $respPhone = $this->post('/payment/cashfree/initiate', [
            'name' => 'Checkout Tester',
            'email' => $goodEmail,
            'phone' => '12345',
            'password' => 'secret123',
            'package' => 'advance',
        ]);

        $respPhone->assertSessionHasErrors('phone');
        $this->assertDatabaseMissing('users', ['email' => $goodEmail]);
    }

    public function test_registration_requires_valid_email_and_phone(): void
    {
        $unique = time().rand(100, 999);
        $disposableEmail = "temp{$unique}@mailinator.com";

        $badResp = $this->post('/register-user', [
            'name' => 'Test User',
            'email' => $disposableEmail,
            'phone' => '9876543210',
            'password' => 'secret123',
            'package' => 'Advance Package',
        ]);

        $badResp->assertSessionHasErrors('email');
        $this->assertDatabaseMissing('users', ['email' => $disposableEmail]);

        $validEmail = "realstudent{$unique}@gmail.com";
        $badPhoneResp = $this->post('/register-user', [
            'name' => 'Test User',
            'email' => $validEmail,
            'phone' => '0000000000',
            'password' => 'secret123',
            'package' => 'Advance Package',
        ]);

        $badPhoneResp->assertSessionHasErrors('phone');
        $this->assertDatabaseMissing('users', ['email' => $validEmail]);

        $goodResp = $this->post('/register-user', [
            'name' => 'Valid Student',
            'email' => $validEmail,
            'phone' => '+91 98765 43210',
            'password' => 'secret123',
            'package' => 'Advance Package',
        ]);

        $goodResp->assertRedirect();
        $this->assertDatabaseHas('users', ['email' => $validEmail]);

        User::where('email', $validEmail)->delete();
    }

    public function test_login_validates_credentials_and_stored_contact_validity(): void
    {
        $unique = time().rand(100, 999);

        // 1. Rejects invalid email/phone login input right away
        $badLogin = $this->post('/login', [
            'username' => 'wrong@gamil.com',
            'password' => 'password123',
        ]);
        $badLogin->assertSessionHasErrors('username');
        $this->assertGuest();

        // 2. User with invalid stored phone cannot login until fixed
        $user = User::create([
            'name' => 'Invalid Contact User',
            'email' => "badcontact{$unique}@gmail.com",
            'phone' => '12345',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'payment_status' => 'paid',
            'affiliate_id' => 'SL-V'.$unique,
        ]);

        try {
            $blockedResp = $this->post('/login', [
                'username' => $user->email,
                'password' => 'password123',
            ]);
            $blockedResp->assertSessionHas('error');
            $this->assertGuest();

            // Update to valid phone -> now login succeeds
            $user->update(['phone' => '9876543210']);

            $okResp = $this->post('/login', [
                'username' => $user->email,
                'password' => 'password123',
            ]);
            $okResp->assertRedirect('/dashboard');
            $this->assertAuthenticatedAs($user);
        } finally {
            $this->post('/logout');
            $user->delete();
        }
    }

    public function test_only_super_admin_can_change_user_email_id(): void
    {
        $unique = time().rand(100, 999);

        $superAdmin = User::create([
            'name' => 'SA Email Test',
            'email' => "sa_email{$unique}@gmail.com",
            'phone' => '9876500001',
            'password' => Hash::make('password123'),
            'role' => 'super_admin',
            'payment_status' => 'paid',
            'affiliate_id' => 'SL-SA'.$unique,
        ]);

        $admin = User::create([
            'name' => 'Admin Email Test',
            'email' => "adm_email{$unique}@gmail.com",
            'phone' => '9876500002',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'payment_status' => 'paid',
            'affiliate_id' => 'SL-AD'.$unique,
        ]);

        $targetUser = User::create([
            'name' => 'Target User',
            'email' => "oldtarget{$unique}@gmail.com",
            'phone' => '9876500003',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'payment_status' => 'paid',
            'affiliate_id' => 'SL-TG'.$unique,
        ]);

        try {
            // Regular Admin is blocked from changing email
            $adminAttempt = $this->actingAs($admin)
                ->withSession(['user' => ['id' => $admin->id, 'role' => 'admin', 'name' => $admin->name]])
                ->post("/admin/users/{$targetUser->id}/update-email", [
                    'email' => "hacked{$unique}@gmail.com",
                ]);
            $adminAttempt->assertRedirect('/my-courses');
            $this->assertEquals("oldtarget{$unique}@gmail.com", $targetUser->fresh()->email);

            // Regular User cannot change their own email via /profile
            $userProfileAttempt = $this->actingAs($targetUser)
                ->withSession(['user' => ['id' => $targetUser->id, 'role' => 'user', 'name' => $targetUser->name, 'email' => $targetUser->email]])
                ->post('/profile', [
                    'name' => 'Target User',
                    'email' => "userchanged{$unique}@gmail.com",
                ]);
            $userProfileAttempt->assertSessionHas('success');
            $this->assertEquals("oldtarget{$unique}@gmail.com", $targetUser->fresh()->email);

            // Super Admin cannot set an invalid email
            $invalidSaAttempt = $this->actingAs($superAdmin)
                ->withSession(['user' => ['id' => $superAdmin->id, 'role' => 'super_admin', 'name' => $superAdmin->name]])
                ->post("/admin/users/{$targetUser->id}/update-email", [
                    'email' => "bad{$unique}@gamil.com",
                ]);
            $invalidSaAttempt->assertSessionHasErrors('email');
            $this->assertEquals("oldtarget{$unique}@gmail.com", $targetUser->fresh()->email);

            // Super Admin CAN update user's email to a valid email
            $newTargetEmail = "newtarget{$unique}@gmail.com";
            $validSaAttempt = $this->actingAs($superAdmin)
                ->withSession(['user' => ['id' => $superAdmin->id, 'role' => 'super_admin', 'name' => $superAdmin->name]])
                ->post("/admin/users/{$targetUser->id}/update-email", [
                    'email' => $newTargetEmail,
                    'phone' => '9876543211',
                ]);
            $validSaAttempt->assertSessionHas('success');
            $this->assertEquals($newTargetEmail, $targetUser->fresh()->email);
            $this->assertEquals('9876543211', $targetUser->fresh()->phone);

            // Super Admin CAN also update their own email via /profile
            $newSaEmail = "sa_updated{$unique}@gmail.com";
            $saProfileResp = $this->actingAs($superAdmin)
                ->withSession(['user' => ['id' => $superAdmin->id, 'role' => 'super_admin', 'name' => $superAdmin->name, 'email' => $superAdmin->email]])
                ->post('/profile', [
                    'name' => 'SA Email Test',
                    'email' => $newSaEmail,
                    'phone' => '9876500001',
                ]);
            $saProfileResp->assertSessionHas('success');
            $this->assertEquals($newSaEmail, $superAdmin->fresh()->email);

            // Admin Users page shows Email button only to Super Admin
            $usersPageForSuper = $this->actingAs($superAdmin)
                ->withSession(['user' => ['id' => $superAdmin->id, 'role' => 'super_admin', 'name' => $superAdmin->name]])
                ->get('/admin/users');
            $usersPageForSuper->assertStatus(200);
            $usersPageForSuper->assertSee('Change Email ID');

            $usersPageForAdmin = $this->actingAs($admin)
                ->withSession(['user' => ['id' => $admin->id, 'role' => 'admin', 'name' => $admin->name]])
                ->get('/admin/users');
            $usersPageForAdmin->assertStatus(200);
            $usersPageForAdmin->assertDontSee('openEditEmailModal');
        } finally {
            $targetUser->delete();
            $admin->delete();
            $superAdmin->delete();
        }
    }
}
