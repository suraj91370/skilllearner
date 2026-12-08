<?php

namespace Tests\Feature;

use App\Mail\VerifyEmailAddress;
use App\Models\Commission;
use App\Models\User;
use App\Services\CommissionService;
use App\Services\EmailNotificationService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Tests\TestCase;

class CommissionEmailVerificationTest extends TestCase
{
    use DatabaseTransactions;

    public function test_active_and_passive_commissions_credit_when_buyer_is_paid_and_pending_when_unpaid(): void
    {
        Mail::fake();

        $suffix = strtoupper(Str::random(8));
        $upline = User::factory()->create([
            'affiliate_id' => 'SL-UP-'.$suffix,
            'active_package' => 'Basic Package',
            'payment_status' => 'paid',
        ]);
        $sponsor = User::factory()->create([
            'affiliate_id' => 'SL-SP-'.$suffix,
            'sponsor_id' => $upline->affiliate_id,
            'active_package' => 'Basic Package',
            'payment_status' => 'paid',
        ]);
        $buyer = User::factory()->create([
            'affiliate_id' => 'SL-BY-'.$suffix,
            'sponsor_id' => $sponsor->affiliate_id,
            'active_package' => 'Basic Package',
            'payment_status' => 'pending',
        ]);
        $buyer->forceFill(['email_verified_at' => null])->save();

        // While buyer payment_status is pending, commissions stay Pending
        $result = CommissionService::processSale(
            'basic',
            $buyer->name,
            $buyer->sponsor_id,
            $buyer,
            initialStatus: 'Credited'
        );
        $pendingCommissions = Commission::where('buyer_user_id', $buyer->id)->get();

        $this->assertSame('Pending', $result['status']);
        $this->assertCount(2, $pendingCommissions);
        $this->assertSame(0, CommissionService::creditPendingCommissionsForBuyer($buyer));
        $this->assertFalse(CommissionService::creditApprovedCommission($pendingCommissions->first()));
        $this->assertSame(0.0, (float) $sponsor->fresh()->wallet_balance);
        $this->assertSame(0.0, (float) $upline->fresh()->wallet_balance);

        // Once buyer payment is paid & verified, Active & Passive commissions credit immediately
        $buyer->update(['payment_status' => 'paid']);
        CommissionService::markPendingCommissionsPaymentVerifiedForBuyer($buyer);
        $this->assertSame(2, CommissionService::creditPendingCommissionsForBuyer($buyer));
        $this->assertSame(420.0, (float) $sponsor->fresh()->wallet_balance);
        $this->assertSame(50.0, (float) $upline->fresh()->wallet_balance);
        $this->assertSame(2, Commission::where('buyer_user_id', $buyer->id)->where('status', 'Credited')->count());
    }

    public function test_email_verification_rejects_a_modified_signed_link(): void
    {
        $buyer = User::factory()->create([
            'payment_status' => 'paid',
        ]);
        $buyer->forceFill(['email_verified_at' => null])->save();
        $verificationUrl = URL::temporarySignedRoute(
            'email.verify',
            now()->addHour(),
            [
                'user' => $buyer->id,
                'hash' => sha1($buyer->email),
            ]
        );
        $modifiedUrl = $verificationUrl.'&signature=invalid';

        $this->get($modifiedUrl)->assertForbidden();
        $this->assertNull($buyer->fresh()->email_verified_at);
    }

    public function test_admin_approval_credits_commission_when_payment_is_verified(): void
    {
        Mail::fake();

        $admin = User::factory()->create([
            'role' => 'super_admin',
            'payment_status' => 'paid',
        ]);
        $affiliate = User::factory()->create([
            'role' => 'affiliate',
            'payment_status' => 'paid',
        ]);
        $buyer = User::factory()->create([
            'payment_status' => 'paid',
        ]);
        $buyer->forceFill(['email_verified_at' => null])->save();
        $commission = Commission::create([
            'user_id' => $affiliate->id,
            'buyer_user_id' => $buyer->id,
            'buyer_name' => $buyer->name,
            'package_name' => 'Basic Package',
            'amount' => 420,
            'commission_type' => 'Active Income (Tier-1)',
            'status' => 'Pending',
        ]);

        $response = $this->actingAs($admin)
            ->post(route('admin.commissions.approve', $commission));

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('commissions', [
            'id' => $commission->id,
            'status' => 'Credited',
        ]);
        $this->assertNotNull($commission->fresh()->payment_verified_at);
        $this->assertSame(420.0, (float) $affiliate->fresh()->wallet_balance);
    }

    public function test_commission_does_not_release_until_payment_is_verified_and_paid(): void
    {
        Mail::fake();

        $suffix = strtoupper(Str::random(8));
        $sponsor = User::factory()->create([
            'affiliate_id' => 'SL-SP-'.$suffix,
            'sponsor_id' => null,
            'active_package' => 'Basic Package',
            'payment_status' => 'paid',
        ]);
        $buyer = User::factory()->create([
            'sponsor_id' => $sponsor->affiliate_id,
            'active_package' => 'Basic Package',
            'payment_status' => 'pending',
        ]);

        CommissionService::processSale(
            'basic',
            $buyer->name,
            $buyer->sponsor_id,
            $buyer,
            initialStatus: 'Pending'
        );
        Commission::where('buyer_user_id', $buyer->id)->update(['buyer_user_id' => null]);

        $this->assertSame(0, CommissionService::creditPendingCommissionsForBuyer($buyer));
        $this->assertSame(0.0, (float) $sponsor->fresh()->wallet_balance);

        $buyer->update(['payment_status' => 'paid']);

        $this->assertSame(0, CommissionService::creditPendingCommissionsForBuyer($buyer));
        $this->assertSame(0.0, (float) $sponsor->fresh()->wallet_balance);

        $this->assertSame(1, CommissionService::markPendingCommissionsPaymentVerifiedForBuyer($buyer));
        $this->assertSame(1, CommissionService::creditPendingCommissionsForBuyer($buyer));
        $this->assertSame(420.0, (float) $sponsor->fresh()->wallet_balance);
        $this->assertDatabaseHas('commissions', [
            'buyer_user_id' => $buyer->id,
            'status' => 'Credited',
        ]);
    }
}
