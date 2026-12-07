<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\CommissionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmailVerificationController extends Controller
{
    public function verify(Request $request, User $user): RedirectResponse
    {
        abort_unless(hash_equals(sha1($user->email), (string) $request->route('hash')), 403);

        if (! $user->email_verified_at) {
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        CommissionService::creditPendingCommissionsForBuyer($user);

        return redirect('/login')->with(
            'success',
            'Your email address is verified. Any eligible referral commissions have been released.'
        );
    }
}
