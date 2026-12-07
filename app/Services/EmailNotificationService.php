<?php

namespace App\Services;

use App\Mail\AccountCreatedMail;
use App\Mail\ActiveReferralMail;
use App\Mail\ForgotPasswordMail;
use App\Mail\PassiveReferralMail;
use App\Mail\PayoutProcessedMail;
use App\Mail\VerifyEmailAddress;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Throwable;

class EmailNotificationService
{
    /**
     * Store the last error encountered during an email dispatch attempt.
     */
    protected static ?string $lastError = null;

    /**
     * Get the last error message.
     */
    public static function getLastError(): ?string
    {
        return self::$lastError;
    }

    /**
     * Send Passive Referral (Level-2) email notification to affiliate.
     */
    public static function sendPassiveReferral(
        User $user,
        float $amount,
        ?string $buyerName = null,
        ?string $packageName = null
    ): bool {
        self::$lastError = null;

        if (empty($user->email)) {
            self::$lastError = "User #{$user->id} has no registered email address.";
            Log::warning('Skipped sending Passive Referral email: '.self::$lastError);

            return false;
        }

        try {
            Mail::to($user->email, $user->name)->send(
                new PassiveReferralMail(
                    userName: $user->name,
                    amount: $amount,
                    buyerName: $buyerName,
                    packageName: $packageName
                )
            );

            Log::info("Passive referral email sent to {$user->email} for amount {$amount} INR.");

            return true;
        } catch (Throwable $e) {
            self::$lastError = $e->getMessage();
            Log::error("Failed to send Passive Referral email to {$user->email}: ".$e->getMessage());

            return false;
        }
    }

    /**
     * Send Direct Active Referral (Level-1) email notification to affiliate.
     */
    public static function sendActiveReferral(
        User $user,
        float $amount,
        ?string $buyerName = null,
        ?string $packageName = null
    ): bool {
        self::$lastError = null;

        if (empty($user->email)) {
            self::$lastError = "User #{$user->id} has no registered email address.";
            Log::warning('Skipped sending Active Referral email: '.self::$lastError);

            return false;
        }

        try {
            Mail::to($user->email, $user->name)->send(
                new ActiveReferralMail(
                    userName: $user->name,
                    amount: $amount,
                    buyerName: $buyerName,
                    packageName: $packageName
                )
            );

            Log::info("Active referral email sent to {$user->email} for amount {$amount} INR.");

            return true;
        } catch (Throwable $e) {
            self::$lastError = $e->getMessage();
            Log::error("Failed to send Active Referral email to {$user->email}: ".$e->getMessage());

            return false;
        }
    }

    /**
     * Send Welcome / Account Created email notification to new user.
     * Optionally sends a copy/BCC to administration.
     */
    public static function sendAccountCreated(User $user, ?string $packageName = null, bool $notifyAdminCopy = true): bool
    {
        self::$lastError = null;

        if (empty($user->email)) {
            self::$lastError = "User #{$user->id} has no registered email address.";
            Log::warning('Skipped sending Account Created email: '.self::$lastError);

            return false;
        }

        try {
            $mailable = new AccountCreatedMail(
                userName: $user->name,
                email: $user->email,
                affiliateId: $user->affiliate_id,
                packageName: $packageName ?? $user->active_package
            );

            // 1. Send welcome email directly to the student
            Mail::to($user->email, $user->name)->send($mailable);
            Log::info("Account created welcome email sent to student: {$user->email}.");

            // 2. Also send notification copy to Super Admin / Admin
            if ($notifyAdminCopy) {
                $adminEmail = config('mail.from.address') ?: 'superadmin@skilllearne.org';
                if (! empty($adminEmail) && strtolower($adminEmail) !== strtolower($user->email)) {
                    try {
                        Mail::to($adminEmail)->send(clone $mailable);
                        Log::info("Account created welcome email copy sent to admin: {$adminEmail}.");
                    } catch (Throwable $adminEx) {
                        Log::warning("Admin copy welcome email could not be sent to {$adminEmail}: ".$adminEx->getMessage());
                    }
                }
            }

            return true;
        } catch (Throwable $e) {
            self::$lastError = $e->getMessage();
            Log::error("Failed to send Account Created email to {$user->email}: ".$e->getMessage());

            return false;
        }
    }

    public static function sendEmailVerificationLink(User $user): bool
    {
        self::$lastError = null;

        if ($user->email_verified_at) {
            return true;
        }

        if (empty($user->email)) {
            self::$lastError = "User #{$user->id} has no registered email address.";
            Log::warning('Skipped sending email verification link: '.self::$lastError);

            return false;
        }

        try {
            $verificationUrl = URL::temporarySignedRoute(
                'email.verify',
                now()->addDay(),
                [
                    'user' => $user->getKey(),
                    'hash' => sha1($user->email),
                ]
            );

            Mail::to($user->email, $user->name)->send(
                new VerifyEmailAddress(
                    userName: $user->name,
                    verificationUrl: $verificationUrl
                )
            );

            Log::info("Email verification link sent to {$user->email}.");

            return true;
        } catch (Throwable $e) {
            self::$lastError = $e->getMessage();
            Log::error("Failed to send email verification link to {$user->email}: ".$e->getMessage());

            return false;
        }
    }

    /**
     * Send Password Reset email notification.
     */
    public static function sendForgotPassword(User $user, string $resetUrl): bool
    {
        self::$lastError = null;

        if (empty($user->email)) {
            self::$lastError = "User #{$user->id} has no registered email address.";
            Log::warning('Skipped sending Password Reset email: '.self::$lastError);

            return false;
        }

        try {
            Mail::to($user->email, $user->name)->send(
                new ForgotPasswordMail(
                    userName: $user->name,
                    resetUrl: $resetUrl
                )
            );

            Log::info("Password reset email sent to {$user->email}.");

            return true;
        } catch (Throwable $e) {
            self::$lastError = $e->getMessage();
            Log::error("Failed to send Password Reset email to {$user->email}: ".$e->getMessage());

            return false;
        }
    }

    /**
     * Send Payout Processed / Transferred email notification to affiliate.
     */
    public static function sendPayoutProcessed(
        User $user,
        float $amount,
        string $payoutCode,
        string $paymentMethod,
        ?string $utrNumber = null,
        ?string $remarks = null,
        ?string $processedAt = null
    ): bool {
        self::$lastError = null;

        if (empty($user->email)) {
            self::$lastError = "User #{$user->id} has no registered email address.";
            Log::warning('Skipped sending Payout Processed email: '.self::$lastError);

            return false;
        }

        try {
            Mail::to($user->email, $user->name)->send(
                new PayoutProcessedMail(
                    userName: $user->name,
                    amount: $amount,
                    payoutCode: $payoutCode,
                    paymentMethod: $paymentMethod,
                    utrNumber: $utrNumber,
                    remarks: $remarks,
                    processedAt: $processedAt ?? now()->format('d M Y, h:i A')
                )
            );

            Log::info("Payout processed email sent to {$user->email} for payout #{$payoutCode} (₹{$amount}).");

            return true;
        } catch (Throwable $e) {
            self::$lastError = $e->getMessage();
            Log::error("Failed to send Payout Processed email to {$user->email}: ".$e->getMessage());

            return false;
        }
    }
}
