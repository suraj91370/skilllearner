<?php

namespace App\Services;

use App\Models\Commission;
use App\Models\Setting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CommissionService
{
    /**
     * Exact 5 Package commission matrix as requested:
     * 1. Basic: ₹599   -> Active: ₹420,  Passive: ₹50
     * 2. Growth: ₹1199  -> Active: ₹840,  Passive: ₹100
     * 3. Advance: ₹2499 -> Active: ₹1900, Passive: ₹200
     * 4. Premium: ₹4999 -> Active: ₹3800, Passive: ₹400
     * 5. Infinity: ₹7999 -> Active: ₹5500, Passive: ₹500
     */
    public const PACKAGES = [
        'basic' => [
            'id' => 'basic',
            'name' => 'Basic Package',
            'price' => 599,
            'active_income' => 420,
            'passive_income' => 50,
        ],
        'growth' => [
            'id' => 'growth',
            'name' => 'Growth Package',
            'price' => 1199,
            'active_income' => 840,
            'passive_income' => 100,
        ],
        'advance' => [
            'id' => 'advance',
            'name' => 'Advance Package',
            'price' => 2499,
            'active_income' => 1900,
            'passive_income' => 200,
        ],
        'premium' => [
            'id' => 'premium',
            'name' => 'Premium Package',
            'price' => 4999,
            'active_income' => 3800,
            'passive_income' => 400,
        ],
        'infinity' => [
            'id' => 'infinity',
            'name' => 'Infinity Package',
            'price' => 7999,
            'active_income' => 5500,
            'passive_income' => 500,
        ],
    ];

    /**
     * Package tier rankings for upgrade comparison.
     */
    public const PACKAGE_TIERS = [
        'basic' => 1,
        'growth' => 2,
        'advance' => 3,
        'premium' => 4,
        'infinity' => 5,
    ];

    /**
     * Resolve package by slug or name (Dynamically linked to Super Admin Packages & Offers).
     */
    public static function getPackageInfo(string $packageSlugOrName): array
    {
        $key = strtolower(trim($packageSlugOrName));
        $key = str_replace(' package', '', $key);

        $fallback = self::PACKAGES[$key] ?? self::PACKAGES['advance'];

        try {
            $dynPkg = PackageService::getPackageBySlug($key, false);
            if (! empty($dynPkg)) {
                if (empty($dynPkg['active_income']) || (float) $dynPkg['active_income'] <= 0) {
                    $dynPkg['active_income'] = (float) ($fallback['active_income'] ?? 420);
                }
                if (empty($dynPkg['passive_income']) || (float) $dynPkg['passive_income'] <= 0) {
                    $dynPkg['passive_income'] = (float) ($fallback['passive_income'] ?? 50);
                }

                return $dynPkg;
            }
        } catch (\Throwable $e) {
            // Fallback to static constant
        }

        return $fallback;
    }

    /**
     * Get upgrade pricing details between two packages.
     * When upgrading, current package value is deducted from target package price.
     */
    public static function getUpgradeDetails(?string $currentPackageName, string $targetPackageSlugOrName): array
    {
        $targetPkg = self::getPackageInfo($targetPackageSlugOrName);
        $targetTier = self::PACKAGE_TIERS[$targetPkg['id']] ?? 3;

        if (empty($currentPackageName)) {
            return [
                'is_upgrade' => false,
                'is_current' => false,
                'is_lower' => false,
                'current_package' => null,
                'current_price' => 0,
                'target_package' => $targetPkg['name'],
                'target_price' => $targetPkg['price'],
                'discount' => 0,
                'payable_price' => $targetPkg['price'],
            ];
        }

        $currentPkg = self::getPackageInfo($currentPackageName);
        $currentTier = self::PACKAGE_TIERS[$currentPkg['id']] ?? 0;

        if ($targetTier < $currentTier) {
            return [
                'is_upgrade' => false,
                'is_current' => false,
                'is_lower' => true,
                'current_package' => $currentPkg['name'],
                'current_price' => $currentPkg['price'],
                'target_package' => $targetPkg['name'],
                'target_price' => $targetPkg['price'],
                'discount' => 0,
                'payable_price' => 0,
            ];
        }

        if ($targetTier === $currentTier) {
            return [
                'is_upgrade' => false,
                'is_current' => true,
                'is_lower' => false,
                'current_package' => $currentPkg['name'],
                'current_price' => $currentPkg['price'],
                'target_package' => $targetPkg['name'],
                'target_price' => $targetPkg['price'],
                'discount' => 0,
                'payable_price' => 0,
            ];
        }

        // Target Tier > Current Tier: Eligible for Differential Upgrade!
        $discount = $currentPkg['price'];
        $payable = max(0, $targetPkg['price'] - $discount);

        return [
            'is_upgrade' => true,
            'is_current' => false,
            'is_lower' => false,
            'current_package' => $currentPkg['name'],
            'current_price' => $currentPkg['price'],
            'target_package' => $targetPkg['name'],
            'target_price' => $targetPkg['price'],
            'discount' => $discount,
            'payable_price' => $payable,
        ];
    }

    /**
     * Distribute commission across strict 2-tier hierarchy:
     * - Level 1 (Direct Sponsor): Receives Active Income
     * - Level 2 (Direct Sponsor's Sponsor): Receives Passive Income
     * - Level 3+ (Uplines above Level 2): Strictly ZERO commission
     *
     * Initial status is 'Pending' until Super Admin verifies payment.
     *
     * @param  string  $packageSlugOrName  Package bought
     * @param  string  $buyerName  Name of student/buyer
     * @param  string|null  $sponsorAffiliateId  Affiliate ID of direct sponsor
     * @param  User|null  $buyerUser  Buyer model if registered
     * @param  string  $initialStatus  'Pending' (default) or 'Credited'
     * @param  string|null  $previousPackageName  Buyer's lower package before an upgrade
     * @return array Summary of distributed commissions
     */
    public static function processSale(
        string $packageSlugOrName,
        string $buyerName,
        ?string $sponsorAffiliateId = null,
        ?User $buyerUser = null,
        string $initialStatus = 'Pending',
        ?string $previousPackageName = null
    ): array {
        $pkg = self::getPackageInfo($packageSlugOrName);
        $previousPkg = self::resolvePreviousUpgradePackage($previousPackageName, $pkg);
        $paymentVerifiedAt = $initialStatus === 'Credited' ? now() : null;
        $commissionStatus = $initialStatus;
        if ($initialStatus === 'Credited'
            && $buyerUser
            && strtolower((string) $buyerUser->payment_status) !== 'paid') {
            $commissionStatus = 'Pending';
        }

        $results = [
            'package' => $pkg['name'],
            'price' => $pkg['price'],
            'status' => $commissionStatus,
            'tier1' => null,
            'tier2' => null,
        ];

        if (empty($sponsorAffiliateId)) {
            $sponsorAffiliateId = $buyerUser?->sponsor_id ?? 'SL-ADMIN';
        }

        // ==========================================
        // LEVEL 1: DIRECT SPONSOR (ACTIVE INCOME)
        // ==========================================
        $tier1User = self::findUserByAffiliateId($sponsorAffiliateId);

        if ($tier1User) {
            $activeAmount = self::calculateDifferentialCommissionAmount(
                targetPkg: $pkg,
                previousPkg: $previousPkg,
                recipientUser: $tier1User,
                buyerUser: $buyerUser,
                buyerName: $buyerName,
                isPassive: false
            );

            if ($activeAmount > 0) {
                // Log commission in database before crediting so rolling earnings include this record
                $comm1 = Commission::create([
                    'user_id' => $tier1User->id,
                    'buyer_user_id' => $buyerUser?->id,
                    'buyer_name' => $buyerName,
                    'package_name' => $pkg['name'],
                    'amount' => $activeAmount,
                    'commission_type' => 'Active Income (Tier-1)',
                    'status' => $commissionStatus,
                    'payment_verified_at' => $paymentVerifiedAt,
                ]);

                // If already verified/credited upon sale, credit immediately
                if ($commissionStatus === 'Credited') {
                    self::creditUserEarnings($tier1User, $activeAmount, isPassive: false);
                }

                // Sync session if currently logged in as Tier 1 user
                if ($commissionStatus === 'Credited') {
                    self::syncCurrentSessionIfMatched($tier1User->id, $activeAmount, isPassive: false, commission: [
                        'name' => $buyerName,
                        'package' => $pkg['name'],
                        'amount' => $activeAmount,
                        'type' => 'Active Income (Tier-1)',
                        'time' => 'Just now',
                        'status' => $commissionStatus,
                    ]);

                    // Dispatch active referral email
                    EmailNotificationService::sendActiveReferral($tier1User, $activeAmount, $buyerName, $pkg['name']);
                } else {
                    // Add pending entry to session commission log without inflating wallet
                    self::appendSessionCommissionOnly($tier1User->id, [
                        'name' => $buyerName,
                        'package' => $pkg['name'],
                        'amount' => $activeAmount,
                        'type' => 'Active Income (Tier-1)',
                        'time' => 'Just now',
                        'status' => 'Pending',
                    ]);
                }

                $results['tier1'] = [
                    'commission_id' => $comm1->id,
                    'user_id' => $tier1User->id,
                    'name' => $tier1User->name,
                    'amount' => $activeAmount,
                    'type' => 'Active Income',
                    'status' => $commissionStatus,
                ];
            }

            // ==========================================
            // LEVEL 2: SPONSOR'S SPONSOR (PASSIVE INCOME)
            // ==========================================
            $tier2SponsorId = $tier1User->sponsor_id;
            if (! empty($tier2SponsorId) && $tier2SponsorId !== $tier1User->affiliate_id) {
                $tier2User = self::findUserByAffiliateId($tier2SponsorId);

                // Ensure Tier 2 is a distinct user and exists
                if ($tier2User && $tier2User->id !== $tier1User->id) {
                    $passiveAmount = self::calculateDifferentialCommissionAmount(
                        targetPkg: $pkg,
                        previousPkg: $previousPkg,
                        recipientUser: $tier2User,
                        buyerUser: $buyerUser,
                        buyerName: $buyerName,
                        isPassive: true
                    );

                    if ($passiveAmount > 0) {
                        // Log commission in database before crediting so rolling earnings include this record
                        $comm2 = Commission::create([
                            'user_id' => $tier2User->id,
                            'buyer_user_id' => $buyerUser?->id,
                            'buyer_name' => "{$buyerName} (via {$tier1User->name})",
                            'package_name' => $pkg['name'],
                            'amount' => $passiveAmount,
                            'commission_type' => 'Passive Income (Tier-2)',
                            'status' => $commissionStatus,
                            'payment_verified_at' => $paymentVerifiedAt,
                        ]);

                        // If already verified/credited upon sale, credit immediately
                        if ($commissionStatus === 'Credited') {
                            self::creditUserEarnings($tier2User, $passiveAmount, isPassive: true);
                        }

                        if ($commissionStatus === 'Credited') {
                            self::syncCurrentSessionIfMatched($tier2User->id, $passiveAmount, isPassive: true, commission: [
                                'name' => "{$buyerName} (via {$tier1User->name})",
                                'package' => $pkg['name'],
                                'amount' => $passiveAmount,
                                'type' => 'Passive Income (Tier-2)',
                                'time' => 'Just now',
                                'status' => $commissionStatus,
                            ]);

                            // Dispatch passive referral email
                            EmailNotificationService::sendPassiveReferral(
                                $tier2User,
                                $passiveAmount,
                                "{$buyerName} (via {$tier1User->name})",
                                $pkg['name']
                            );
                        } else {
                            self::appendSessionCommissionOnly($tier2User->id, [
                                'name' => "{$buyerName} (via {$tier1User->name})",
                                'package' => $pkg['name'],
                                'amount' => $passiveAmount,
                                'type' => 'Passive Income (Tier-2)',
                                'time' => 'Just now',
                                'status' => 'Pending',
                            ]);
                        }

                        $results['tier2'] = [
                            'commission_id' => $comm2->id,
                            'user_id' => $tier2User->id,
                            'name' => $tier2User->name,
                            'amount' => $passiveAmount,
                            'type' => 'Passive Income',
                            'status' => $commissionStatus,
                        ];
                    }
                }
            }
        }

        // ==========================================
        // LEVEL 3+: STRICTLY NO COMMISSION CREDITED
        // ==========================================
        // Hierarchy ends strictly at Level 2.

        return $results;
    }

    /**
     * Resolve the previous package only when it represents a strictly lower upgrade tier.
     */
    private static function resolvePreviousUpgradePackage(?string $previousPackageName, array $targetPkg): ?array
    {
        if (empty($previousPackageName)) {
            return null;
        }

        $prevKey = str_replace(' package', '', strtolower(trim($previousPackageName)));
        if ($prevKey === '' || $prevKey === 'none' || $prevKey === 'null') {
            return null;
        }

        $candidatePkg = self::getPackageInfo($previousPackageName);
        $candidateId = strtolower((string) ($candidatePkg['id'] ?? ''));

        if (! isset(self::PACKAGES[$prevKey]) && $candidateId === 'advance' && ! str_contains($prevKey, 'advance')) {
            return null;
        }

        $targetTier = self::PACKAGE_TIERS[$targetPkg['id']] ?? 0;
        $prevTier = self::PACKAGE_TIERS[$candidatePkg['id']] ?? 0;

        if ($prevTier <= 0 || $prevTier >= $targetTier) {
            return null;
        }

        return $candidatePkg;
    }

    /**
     * Calculate differential Active or Passive commission after capping to the recipient's
     * package and deducting commissions already earned from the buyer's lower package.
     */
    private static function calculateDifferentialCommissionAmount(
        array $targetPkg,
        ?array $previousPkg,
        User $recipientUser,
        ?User $buyerUser,
        string $buyerName,
        bool $isPassive
    ): float {
        $incomeKey = $isPassive ? 'passive_income' : 'active_income';
        $targetIncome = (float) ($targetPkg[$incomeKey] ?? 0);

        if (! empty($recipientUser->active_package)) {
            $recipientPkg = self::getPackageInfo($recipientUser->active_package);
            $recipientMax = (float) ($recipientPkg[$incomeKey] ?? $targetIncome);
            $entitledTotal = min($targetIncome, $recipientMax);
        } else {
            $entitledTotal = $targetIncome;
        }

        $previousLowerCapped = 0.0;
        if ($previousPkg !== null) {
            $prevIncome = (float) ($previousPkg[$incomeKey] ?? 0);
            $previousLowerCapped = ! empty($recipientUser->active_package)
                ? min($prevIncome, $recipientMax)
                : $prevIncome;
        }

        $alreadyCredited = self::getAlreadyCreditedBuyerCommission($recipientUser, $buyerUser, $buyerName, $isPassive);
        $alreadyReceived = max($alreadyCredited, $previousLowerCapped);

        return max(0.0, round($entitledTotal - $alreadyReceived, 2));
    }

    /**
     * Sum already-credited Active or Passive commissions received by a recipient for the same buyer.
     */
    private static function getAlreadyCreditedBuyerCommission(
        User $recipientUser,
        ?User $buyerUser,
        string $buyerName,
        bool $isPassive
    ): float {
        $typePrefix = $isPassive ? 'Passive Income%' : 'Active Income%';
        $escapedBuyerName = addcslashes($buyerName, '\\%_');

        $query = Commission::query()
            ->where('user_id', $recipientUser->id)
            ->where('status', 'Credited')
            ->where('commission_type', 'like', $typePrefix);

        if ($buyerUser) {
            $query->where(function ($q) use ($buyerUser, $buyerName, $escapedBuyerName) {
                $q->where('buyer_user_id', $buyerUser->id)
                    ->orWhere(function ($unlinked) use ($buyerName, $escapedBuyerName) {
                        $unlinked->whereNull('buyer_user_id')
                            ->where(function ($nameQuery) use ($buyerName, $escapedBuyerName) {
                                $nameQuery->where('buyer_name', $buyerName)
                                    ->orWhere('buyer_name', 'like', "{$escapedBuyerName} (via %");
                            });
                    });
            });
        } else {
            $query->where(function ($nameQuery) use ($buyerName, $escapedBuyerName) {
                $nameQuery->where('buyer_name', $buyerName)
                    ->orWhere('buyer_name', 'like', "{$escapedBuyerName} (via %");
            });
        }

        return (float) $query->sum('amount');
    }

    /**
     * Credit a verified / approved commission to the affiliate's wallet.
     */
    public static function creditApprovedCommission(Commission $commission): bool
    {
        $creditedCommission = DB::transaction(function () use ($commission): ?Commission {
            $commission = Commission::query()
                ->whereKey($commission->getKey())
                ->lockForUpdate()
                ->first();

            if (! $commission || $commission->status === 'Credited') {
                return null;
            }

            if (! $commission->payment_verified_at) {
                Log::notice('Commission remains pending until its payment is verified.', [
                    'commission_id' => $commission->id,
                ]);

                return null;
            }

            $user = $commission->user;
            $buyer = self::resolveBuyer($commission);

            if (! $buyer) {
                Log::warning('Commission remains pending because its buyer cannot be uniquely identified.', [
                    'commission_id' => $commission->id,
                    'buyer_user_id' => $commission->buyer_user_id,
                    'buyer_name' => $commission->buyer_name,
                ]);

                return null;
            }

            if (! $user || strtolower((string) $buyer->payment_status) !== 'paid') {
                Log::notice('Commission remains pending until its buyer account is marked paid.', [
                    'commission_id' => $commission->id,
                    'buyer_user_id' => $commission->buyer_user_id,
                ]);

                return null;
            }

            $isPassive = str_contains(strtolower($commission->commission_type), 'passive');
            $amount = (float) $commission->amount;

            if ($amount <= 0 && ! empty($commission->package_name)) {
                $pkgInfo = self::getPackageInfo($commission->package_name);
                $buyerAmount = $isPassive ? (float) $pkgInfo['passive_income'] : (float) $pkgInfo['active_income'];
                if (! empty($user->active_package)) {
                    $userPkg = self::getPackageInfo($user->active_package);
                    $userMax = $isPassive ? (float) ($userPkg['passive_income'] ?? $buyerAmount) : (float) ($userPkg['active_income'] ?? $buyerAmount);
                    $amount = min($buyerAmount, $userMax);
                } else {
                    $amount = $buyerAmount;
                }
            }

            $commission->update([
                'buyer_user_id' => $buyer->id,
                'status' => 'Credited',
                'amount' => $amount,
            ]);

            self::creditUserEarnings($user, $amount, $isPassive);

            return $commission->load('user');
        });

        if (! $creditedCommission) {
            return false;
        }

        $user = $creditedCommission->user;
        $isPassive = str_contains(strtolower($creditedCommission->commission_type), 'passive');
        $amount = (float) $creditedCommission->amount;

        // Sync session if currently logged in
        self::syncCurrentSessionIfMatched($user->id, $amount, $isPassive, [
            'name' => $creditedCommission->buyer_name,
            'package' => $creditedCommission->package_name,
            'amount' => $amount,
            'type' => $creditedCommission->commission_type,
            'time' => 'Just now',
            'status' => 'Credited',
        ]);

        // Dispatch branded email notification to affiliate
        if ($isPassive) {
            EmailNotificationService::sendPassiveReferral(
                $user,
                $amount,
                $creditedCommission->buyer_name,
                $creditedCommission->package_name
            );
        } else {
            EmailNotificationService::sendActiveReferral(
                $user,
                $amount,
                $creditedCommission->buyer_name,
                $creditedCommission->package_name
            );
        }

        return true;
    }

    public static function resolveBuyer(Commission $commission): ?User
    {
        if ($commission->buyer_user_id) {
            return $commission->buyer;
        }

        $buyerName = explode(' (via ', $commission->buyer_name, 2)[0];
        $buyers = User::query()->where('name', $buyerName)->limit(2)->get();

        if ($buyers->count() !== 1) {
            return null;
        }

        $buyer = $buyers->first();
        $commission->update(['buyer_user_id' => $buyer->id]);

        return $buyer;
    }

    public static function markCommissionPaymentVerified(Commission $commission): bool
    {
        $commission = Commission::query()->find($commission->getKey());
        if (! $commission || $commission->status !== 'Pending' || ! self::resolveBuyer($commission)) {
            return false;
        }

        return $commission->update(['payment_verified_at' => now()]);
    }

    public static function markPendingCommissionsPaymentVerifiedForBuyer(User $buyer): int
    {
        $buyerNamePattern = addcslashes($buyer->name, '\\%_');

        return Commission::query()
            ->where('status', 'Pending')
            ->whereNull('payment_verified_at')
            ->where(function ($query) use ($buyer, $buyerNamePattern) {
                $query->where('buyer_user_id', $buyer->id)
                    ->orWhere(function ($unlinkedQuery) use ($buyer, $buyerNamePattern) {
                        $unlinkedQuery->whereNull('buyer_user_id')
                            ->where(function ($buyerNameQuery) use ($buyer, $buyerNamePattern) {
                                $buyerNameQuery->where('buyer_name', $buyer->name)
                                    ->orWhere('buyer_name', 'like', $buyerNamePattern.' (via %');
                            });
                    });
            })
            ->update(['payment_verified_at' => now()]);
    }

    public static function creditPendingCommissionsForBuyer(User $buyer): int
    {
        if (strtolower((string) $buyer->payment_status) !== 'paid') {
            return 0;
        }

        $buyerNamePattern = addcslashes($buyer->name, '\\%_');
        $creditedCount = 0;
        $pendingCommissions = Commission::query()
            ->where('status', 'Pending')
            ->whereNotNull('payment_verified_at')
            ->where(function ($query) use ($buyer, $buyerNamePattern) {
                $query->where('buyer_user_id', $buyer->id)
                    ->orWhere(function ($unlinkedQuery) use ($buyer, $buyerNamePattern) {
                        $unlinkedQuery->whereNull('buyer_user_id')
                            ->where(function ($buyerNameQuery) use ($buyer, $buyerNamePattern) {
                                $buyerNameQuery->where('buyer_name', $buyer->name)
                                    ->orWhere('buyer_name', 'like', $buyerNamePattern.' (via %');
                            });
                    });
            })
            ->get();

        foreach ($pendingCommissions as $commission) {
            if (self::creditApprovedCommission($commission)) {
                $creditedCount++;
            }
        }

        return $creditedCount;
    }

    /**
     * Reject a pending commission (e.g. failed payment or fraudulent referral).
     */
    public static function rejectCommission(Commission $commission, ?string $reason = null): bool
    {
        $commission->update([
            'status' => 'Rejected',
        ]);

        return true;
    }

    /**
     * Credit earnings and update balances for a user.
     */
    public static function creditUserEarnings(User $user, float $amount, bool $isPassive = false): void
    {
        $user->increment('wallet_balance', $amount);
        $user->increment('total_earning', $amount);
        $user->increment('industry_revenue', $amount);

        if ($isPassive) {
            $user->increment('passive_earning', $amount);
        }

        // Recalculate rolling time-window earnings in IST
        self::calculateUserEarnings($user);
    }

    /**
     * Compute and synchronize a user's rolling revenue based on Indian Standard Time (IST / Asia/Kolkata).
     *
     * Today's Revenue:
     * - Counted strictly between 00:00:00 (00:01) and 23:59:59 IST of the current day.
     * - Once midnight passes in IST, Today's Revenue resets to 0.00 until new earnings occur today.
     *
     * 7 Days Revenue:
     * - Rolling 7-day window (subDays(6)->startOfDay() through today->endOfDay() in IST).
     * - On a new day (e.g. next Monday), the day from 8 days ago debits (drops) and today credits.
     *
     * 30 Days Revenue:
     * - Rolling 30-day window (subDays(29)->startOfDay() through today->endOfDay() in IST).
     *
     * Industry Revenue:
     * - Default is 0.00, customizable per-user by Super Admin.
     */
    public static function calculateUserEarnings(User $user): array
    {
        $timezone = 'Asia/Kolkata';
        $nowIst = Carbon::now($timezone);

        // Today: 00:00:00 to 23:59:59 IST
        $todayStart = (clone $nowIst)->startOfDay();
        $todayEnd = (clone $nowIst)->endOfDay();

        // 7 Days Rolling Window: 6 days ago startOfDay through today endOfDay
        $sevenDaysStart = (clone $nowIst)->subDays(6)->startOfDay();

        // 30 Days Rolling Window: 29 days ago startOfDay through today endOfDay
        $thirtyDaysStart = (clone $nowIst)->subDays(29)->startOfDay();

        $creditedComms = $user->commissions()
            ->where('status', 'Credited')
            ->get();

        $today = 0.0;
        $weekly = 0.0;
        $monthly = 0.0;
        $total = 0.0;
        $passive = 0.0;

        foreach ($creditedComms as $c) {
            $amt = (float) $c->amount;
            $total += $amt;

            if (str_contains(strtolower((string) $c->commission_type), 'passive')) {
                $passive += $amt;
            }

            if ($c->created_at) {
                $cDate = Carbon::parse($c->created_at)->timezone($timezone);

                if ($cDate->between($todayStart, $todayEnd)) {
                    $today += $amt;
                }
                if ($cDate->between($sevenDaysStart, $todayEnd)) {
                    $weekly += $amt;
                }
                if ($cDate->between($thirtyDaysStart, $todayEnd)) {
                    $monthly += $amt;
                }
            }
        }

        // If user has no commission records at all, fallback to total_earning / passive_earning from model, but today remains 0.00
        if ($creditedComms->isEmpty()) {
            $total = (float) $user->total_earning;
            $passive = (float) $user->passive_earning;
            $today = 0.0;
            $weekly = 0.0;
            $monthly = 0.0;
        }

        // Keep the database columns synchronized with current rolling values
        $user->update([
            'today_earning' => $today,
            'weekly_earning' => $weekly,
            'monthly_earning' => $monthly,
            'total_earning' => $total,
            'passive_earning' => $passive,
        ]);

        // If industry revenue was never set (0.00) but user has work earnings, default it to total earnings
        if (((float) ($user->industry_revenue ?? 0)) == 0.00 && $total > 0) {
            $user->update(['industry_revenue' => $total]);
            $user->industry_revenue = $total;
        }

        return [
            'today' => $today,
            'weekly' => $weekly,
            'monthly' => $monthly,
            'total' => $total,
            'passive' => $passive,
            'industry_revenue' => (float) ($user->industry_revenue ?? 0.00),
        ];
    }

    /**
     * Automatically reset all users' daily earnings and leaderboard at 12:00 AM IST (midnight).
     * If a new day has arrived in Indian Standard Time (Asia/Kolkata), this zeroes out stale
     * today_earning values in the database so that users do not see previous day's rankings.
     *
     * @param  bool  $force  Force reset regardless of setting check
     * @return int Number of users updated
     */
    public static function resetDailyEarningsIfNewDay(bool $force = false): int
    {
        $timezone = 'Asia/Kolkata';
        $todayIstDate = Carbon::now($timezone)->format('Y-m-d');
        $lastResetDate = Setting::get('last_daily_earning_reset_date');

        if (! $force && $lastResetDate === $todayIstDate) {
            return 0;
        }

        $todayStart = Carbon::now($timezone)->startOfDay();

        // 1. Any user whose updated_at is prior to 12:00:00 AM IST today has yesterday's today_earning
        $count = User::where('today_earning', '>', 0)
            ->where('updated_at', '<', $todayStart)
            ->update(['today_earning' => 0.00]);

        // 2. Fetch all users who have commissions credited TODAY (after 12:00:00 AM IST)
        $todayCommissions = Commission::where('status', 'Credited')
            ->where('created_at', '>=', $todayStart)
            ->selectRaw('user_id, SUM(amount) as total')
            ->groupBy('user_id')
            ->pluck('total', 'user_id');

        // 3. For any user whose today_earning doesn't match today's real commissions, sync it
        $usersWithTodayEarning = User::where('today_earning', '>', 0)->pluck('today_earning', 'id');
        foreach ($usersWithTodayEarning as $userId => $currentToday) {
            $realToday = (float) ($todayCommissions[$userId] ?? 0.00);
            if ((float) $currentToday !== $realToday) {
                User::where('id', $userId)->update(['today_earning' => $realToday]);
                $count++;
            }
        }

        Setting::set('last_daily_earning_reset_date', $todayIstDate);

        return $count;
    }

    /**
     * Compute platform-wide analytics for Super Admin Dashboard.
     */
    public static function getPlatformRevenueStats(): array
    {
        $todayStart = now()->startOfDay();
        $thirtyDaysAgo = now()->subDays(30)->startOfDay();

        // Total commissions by type & status
        $creditedCommissions = Commission::where('status', 'Credited')->get();
        $pendingCommissions = Commission::where('status', 'Pending')->get();

        $totalActiveIncome = (float) $creditedCommissions
            ->filter(fn ($c) => str_contains(strtolower($c->commission_type), 'active') || str_contains(strtolower($c->commission_type), 'direct'))
            ->sum('amount');

        $totalPassiveIncome = (float) $creditedCommissions
            ->filter(fn ($c) => str_contains(strtolower($c->commission_type), 'passive'))
            ->sum('amount');

        // Today & 30 Days user commissions earned
        $todayIncome = (float) $creditedCommissions
            ->filter(fn ($c) => $c->created_at && $c->created_at >= $todayStart)
            ->sum('amount');

        $monthlyIncome = (float) $creditedCommissions
            ->filter(fn ($c) => $c->created_at && $c->created_at >= $thirtyDaysAgo)
            ->sum('amount');

        $pendingAmount = (float) $pendingCommissions->sum('amount');
        $pendingCount = $pendingCommissions->count();

        // Calculate Total Platform Revenue from distinct package sales
        // Every referral sale generates a Tier-1 commission.
        // We look at all Tier-1 commissions (both Credited and Pending) to see total package sales volume
        $allTier1Commissions = Commission::where(function ($q) {
            $q->where('commission_type', 'like', '%Tier-1%')
                ->orWhere('commission_type', 'like', '%Active%')
                ->orWhere('commission_type', 'like', '%Direct%');
        })->get();

        $totalRevenue = 0.0;
        $creditedRevenue = 0.0;
        $todayRevenue = 0.0;
        $monthlyRevenue = 0.0;
        $packageCounts = [
            'Basic Package' => 0,
            'Growth Package' => 0,
            'Advance Package' => 0,
            'Premium Package' => 0,
            'Infinity Package' => 0,
        ];

        foreach ($allTier1Commissions as $t1) {
            $pkgInfo = self::getPackageInfo($t1->package_name);
            $pkgPrice = (float) $pkgInfo['price'];
            $totalRevenue += $pkgPrice;

            if ($t1->status === 'Credited') {
                $creditedRevenue += $pkgPrice;
            }

            if ($t1->created_at && $t1->created_at >= $todayStart) {
                $todayRevenue += $pkgPrice;
            }

            if ($t1->created_at && $t1->created_at >= $thirtyDaysAgo) {
                $monthlyRevenue += $pkgPrice;
            }

            $matchedPkgName = $pkgInfo['name'];
            if (isset($packageCounts[$matchedPkgName])) {
                $packageCounts[$matchedPkgName]++;
            }
        }

        $totalCommissionsPaid = $totalActiveIncome + $totalPassiveIncome;
        $netRetainedProfit = max(0.0, $creditedRevenue - $totalCommissionsPaid);

        return [
            'total_revenue' => $totalRevenue,
            'today_revenue' => $todayRevenue,
            'monthly_revenue' => $monthlyRevenue,
            'today_income' => $todayIncome,
            'monthly_income' => $monthlyIncome,
            'credited_revenue' => $creditedRevenue,
            'total_active_income' => $totalActiveIncome,
            'total_passive_income' => $totalPassiveIncome,
            'total_commissions_paid' => $totalCommissionsPaid,
            'net_retained_profit' => $netRetainedProfit,
            'pending_amount' => $pendingAmount,
            'pending_count' => $pendingCount,
            'total_sales_count' => $allTier1Commissions->count(),
            'package_breakdown' => $packageCounts,
        ];
    }

    /**
     * Find a user by affiliate ID, ID, or fallback.
     */
    public static function findUserByAffiliateId(?string $affiliateId): ?User
    {
        if (empty($affiliateId)) {
            return null;
        }

        $affiliateId = trim($affiliateId);
        $lowerCode = strtolower($affiliateId);

        // Try exact or case-insensitive affiliate ID, email, or phone match
        $user = User::whereRaw('LOWER(affiliate_id) = ?', [$lowerCode])
            ->orWhereRaw('LOWER(email) = ?', [$lowerCode])
            ->orWhere('phone', $affiliateId)
            ->first();
        if ($user) {
            return $user;
        }

        // If ID matches SL-1234 or SKL-1234, try numeric ID
        if (preg_match('/^(?:SL|SKL)-(\d+)$/i', $affiliateId, $m)) {
            $numericId = (int) $m[1];
            $user = User::find($numericId);
            if ($user) {
                return $user;
            }
        }

        // If default SL-ADMIN or SKL-ADMIN, find admin user
        if (in_array(strtoupper($affiliateId), ['SL-ADMIN', 'SKL-ADMIN', 'ADMIN'])) {
            return User::where('role', 'super_admin')->orWhere('role', 'admin')->first()
                ?: User::first();
        }

        return null;
    }

    /**
     * Update active session if it matches the affected user.
     */
    protected static function syncCurrentSessionIfMatched(int $userId, float $amount, bool $isPassive, array $commission): void
    {
        $currentSessionUserId = session('user.id');
        $isAuthMatch = Auth::check() && Auth::id() === $userId;
        $isSessionMatch = $currentSessionUserId && (int) $currentSessionUserId === $userId;

        if ($isAuthMatch || $isSessionMatch) {
            $user = session('user', []);
            $user['wallet_balance'] = ((float) ($user['wallet_balance'] ?? 0)) + $amount;
            $user['today_earning'] = ((float) ($user['today_earning'] ?? 0)) + $amount;
            $user['weekly_earning'] = ((float) ($user['weekly_earning'] ?? 0)) + $amount;
            $user['monthly_earning'] = ((float) ($user['monthly_earning'] ?? 0)) + $amount;
            $user['total_earning'] = ((float) ($user['total_earning'] ?? 0)) + $amount;
            $user['industry_revenue'] = ((float) ($user['industry_revenue'] ?? 0)) + $amount;

            if ($isPassive) {
                $user['passive_earning'] = ((float) ($user['passive_earning'] ?? 0)) + $amount;
            }

            session(['user' => $user]);

            // Prepend new commission entry to session commission log
            $commissions = session('commissions', []);
            array_unshift($commissions, $commission);
            session(['commissions' => $commissions]);
        }
    }

    /**
     * Append to session commission log without modifying wallet balances (for Pending state).
     */
    protected static function appendSessionCommissionOnly(int $userId, array $commission): void
    {
        $currentSessionUserId = session('user.id');
        $isAuthMatch = Auth::check() && Auth::id() === $userId;
        $isSessionMatch = $currentSessionUserId && (int) $currentSessionUserId === $userId;

        if ($isAuthMatch || $isSessionMatch) {
            $commissions = session('commissions', []);
            array_unshift($commissions, $commission);
            session(['commissions' => $commissions]);
        }
    }
}
