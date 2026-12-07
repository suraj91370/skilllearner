<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Package;
use App\Models\User;
use App\Models\Video;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PortalDataService
{
    public static function getDemoUserData(): array
    {
        return [
            'name' => 'Demo User',
            'email' => 'user@skilllearner.com',
            'phone' => '+91 98765 43210',
            'affiliate_id' => 'SL-1001',
            'sponsor_id' => 'SL-ADMIN',
            'active_package' => 'Advance Package',
            'wallet_balance' => 0,
            'pending_withdrawal' => 0,
            'today_earning' => 0,
            'weekly_earning' => 0,
            'monthly_earning' => 0,
            'total_earning' => 0,
            'passive_earning' => 0,
            'industry_revenue' => 0,
            'kyc_status' => 'Pending',
            'holder_name' => '',
            'upi_id' => '',
            'bank_name' => '',
            'account_number' => '',
            'ifsc_code' => '',
            'role' => 'user',
            'avatar' => 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=100&auto=format&fit=crop&q=80',
        ];
    }

    public static function ensureUserSession(): void
    {
        $timezone = 'Asia/Kolkata';
        $currentIstDate = Carbon::now($timezone)->format('Y-m-d');

        // Automatic 12:00 AM IST midnight reset check
        if (class_exists(CommissionService::class)) {
            CommissionService::resetDailyEarningsIfNewDay();
        }

        // If session is from a previous day, zero out today's earning
        if (session('user_session_ist_date') !== $currentIstDate) {
            if (session()->has('user')) {
                $sessionUser = session('user');
                $sessionUser['today_earning'] = 0.00;
                session(['user' => $sessionUser]);
            }
            session(['user_session_ist_date' => $currentIstDate]);
        }

        if (! Auth::check()) {
            // Never auto-login or create a Demo User session for unauthenticated guests
            if (session()->has('user')) {
                session()->forget(['user', 'commissions', 'payouts']);
            }

            return;
        }

        /** @var User $user */
        $user = Auth::user();

        $isAdminOrStaff = in_array($user->role, ['super_admin', 'admin']) || (bool) $user->is_staff;
        $isPaid = strtolower((string) $user->payment_status) === 'paid';

        if ($user->is_blocked || (! $isAdminOrStaff && ! $isPaid)) {
            Auth::logout();
            session()->forget('user');
            session()->invalidate();
            session()->regenerateToken();

            return;
        }

        $earnings = CommissionService::calculateUserEarnings($user);
        $kyc = $user->kyc;
        $pendingWithdrawal = $user->payouts()->whereIn('status', ['Pending', 'Processing'])->sum('amount');
        $industryRevenue = (float) ($user->industry_revenue ?? 0.00);
        if ($industryRevenue == 0.00 && (float) $earnings['total'] > 0) {
            $industryRevenue = (float) $earnings['total'];
        }
        session(['user' => [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone ?? '+91 98765 43210',
            'affiliate_id' => $user->affiliate_id ?? 'SL-'.$user->id,
            'sponsor_id' => $user->sponsor_id ?? 'SL-ADMIN',
            'active_package' => $user->active_package ?? 'Advance Package',
            'wallet_balance' => (float) $user->wallet_balance,
            'pending_withdrawal' => (float) $pendingWithdrawal,
            'today_earning' => (float) $earnings['today'],
            'weekly_earning' => (float) $earnings['weekly'],
            'monthly_earning' => (float) $earnings['monthly'],
            'total_earning' => (float) $earnings['total'],
            'passive_earning' => (float) $earnings['passive'],
            'industry_revenue' => $industryRevenue,
            'kyc_status' => $user->kyc_status ?? ($kyc?->status === 'Approved' ? 'Verified ✅' : ($kyc ? $kyc->status : 'Pending')),
            'holder_name' => $kyc?->holder_name ?? session('user.holder_name', ''),
            'upi_id' => $kyc?->upi_id ?? session('user.upi_id', ''),
            'bank_name' => $kyc?->bank_name ?? session('user.bank_name', ''),
            'account_number' => $kyc?->account_number ?? session('user.account_number', ''),
            'ifsc_code' => $kyc?->ifsc_code ?? session('user.ifsc_code', ''),
            'avatar' => $user->avatar ?? 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=100&auto=format&fit=crop&q=80',
            'role' => $user->role ?? 'user',
        ]]);
        self::initDefaultCommissions();
    }

    public static function initDefaultCommissions(): void
    {
        if (Auth::check()) {
            /** @var User $user */
            $user = Auth::user();
            $commissions = $user->commissions()->get();
            session(['commissions' => $commissions->map(function ($c) {
                return [
                    'name' => $c->buyer_name,
                    'package' => $c->package_name,
                    'amount' => (float) $c->amount,
                    'type' => $c->commission_type,
                    'time' => $c->created_at ? $c->created_at->diffForHumans() : 'Recently',
                    'status' => $c->status,
                ];
            })->toArray()]);

            $payouts = $user->payouts()->get();
            session(['payouts' => $payouts->map(function ($p) {
                return [
                    'id' => $p->payout_code,
                    'amount' => (float) $p->amount,
                    'method' => $p->payment_method,
                    'status' => $p->status,
                    'date' => $p->created_at ? $p->created_at->format('Y-m-d') : date('Y-m-d'),
                ];
            })->toArray()]);

            return;
        }

        if (! session()->has('commissions')) {
            session(['commissions' => []]);
        }

        if (! session()->has('payouts')) {
            session(['payouts' => []]);
        }
    }

    /**
     * Get Enrolled Courses dynamically from Videos Management (`videos` table).
     * Videos sharing a `module_name` are grouped into one course card; standalone videos render as individual cards.
     * Regular users see only visible videos unlocked by their package tier.
     *
     * @return list<array<string, mixed>>
     */
    public static function getEnrolledCourses(bool $onlyVisible = true): array
    {
        if (! class_exists(Video::class)) {
            return [];
        }

        $user = Auth::user() ?? session('user');
        $isStaffOrAdmin = false;
        if ($user) {
            $role = strtolower((string) ($user->role ?? $user['role'] ?? ''));
            $isStaffOrAdmin = in_array($role, ['super_admin', 'admin', 'staff'], true)
                || ! empty($user->is_staff ?? $user['is_staff'] ?? false);
        }

        $query = Video::query()
            ->with('package')
            ->orderBy('sort_order')
            ->orderBy('id', 'asc');

        if ($onlyVisible) {
            $query->where('is_visible', true);
        }

        if (! $isStaffOrAdmin) {
            $allPackages = Package::orderBy('price', 'asc')->get();
            $activePackageRaw = trim((string) ($user->active_package ?? $user['active_package'] ?? 'Basic Package'));

            $matchedPackage = $allPackages->first(function (Package $pkg) use ($activePackageRaw): bool {
                return strtolower(trim($pkg->name)) === strtolower($activePackageRaw)
                    || strtolower(trim((string) $pkg->slug)) === strtolower($activePackageRaw);
            });

            $currentPrice = $matchedPackage ? (float) $matchedPackage->price : (float) ($allPackages->first()?->price ?? 0);
            $accessiblePackageIds = $allPackages->where('price', '<=', $currentPrice)->pluck('id')->all();

            $query->where(function ($q) use ($accessiblePackageIds): void {
                $q->whereNull('package_id')
                    ->orWhereIn('package_id', $accessiblePackageIds);
            });
        }

        $videos = $query->get();
        if ($videos->isEmpty()) {
            return [];
        }

        $grouped = $videos->groupBy(function (Video $v): string {
            $moduleName = trim((string) $v->module_name);

            if ($moduleName !== '') {
                return 'module:'.mb_strtolower($moduleName);
            }

            return 'video:'.$v->id;
        });

        $usedSlugs = [];

        return $grouped->map(function ($groupVideos) use (&$usedSlugs): array {
            /** @var Video $first */
            $first = $groupVideos->first();
            $moduleName = trim((string) $first->module_name);
            $isModuleGroup = $moduleName !== '';

            $title = $isModuleGroup ? $moduleName : $first->title;
            $baseSlug = $isModuleGroup
                ? (Str::slug($title) ?: 'module-'.$first->id)
                : ('video-'.$first->id.'-'.(Str::slug($first->title) ?: 'lesson'));

            $slug = $baseSlug;
            if (in_array($slug, $usedSlugs, true)) {
                $slug = $baseSlug.'-'.$first->id;
            }
            $usedSlugs[] = $slug;

            $thumbVideo = $groupVideos->first(fn (Video $v): bool => ! empty($v->thumbnail_url)) ?? $first;
            $thumbnail = $thumbVideo->thumbnail_image;

            $lessonsList = $groupVideos->values()->map(function (Video $v): array {
                return [
                    'id' => $v->id,
                    'title' => $v->title,
                    'duration' => $v->duration ?: 'Self-Paced',
                    'video_url' => $v->video_url,
                    'embed_url' => $v->embed_url,
                    'is_iframe' => (bool) $v->is_iframe,
                    'thumbnail_image' => $v->thumbnail_image,
                    'sub_module_name' => $v->sub_module_name,
                ];
            })->all();

            return [
                'id' => $first->id,
                'slug' => $slug,
                'title' => $title,
                'banner_title' => strtoupper($title),
                'banner_tag' => $first->category ?: 'Masterclass',
                'instructor' => 'SkillLearner Mentor',
                'instructor_avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&auto=format&fit=crop&q=80',
                'thumbnail' => $thumbnail,
                'thumbnail_url' => $thumbnail,
                'accent' => '#1877f2',
                'gradient' => 'linear-gradient(135deg, #0a1128 0%, #1e3a8a 60%, #030712 100%)',
                'lessons' => count($lessonsList),
                'duration' => $first->duration ?: 'Self-Paced',
                'category' => $first->category ?: 'Masterclass',
                'video_url' => $first->video_url,
                'embed_url' => $first->embed_url,
                'is_iframe' => (bool) $first->is_iframe,
                'is_visible' => $groupVideos->contains(fn (Video $v): bool => (bool) $v->is_visible),
                'lessons_list' => $lessonsList,
            ];
        })->values()->all();
    }

    /**
     * Get a single course dynamically by slug from Videos Management.
     *
     * @return array<string, mixed>
     */
    public static function getCourseBySlug(string $slug, bool $onlyVisible = false): array
    {
        $all = self::getEnrolledCourses($onlyVisible);
        $course = collect($all)->firstWhere('slug', $slug);

        return is_array($course) ? $course : [];
    }

    /**
     * Format an Eloquent Course model into a structured array with full thumbnail and lesson metadata.
     */
    public static function formatCourseModel(Course $c): array
    {
        $thumbnail = $c->thumbnail;
        $thumbnailUrl = null;
        if (! empty($thumbnail)) {
            $thumbnailUrl = str_starts_with($thumbnail, 'http') ? $thumbnail : asset($thumbnail);
        }

        $videoUrl = $c->video_url ?: 'https://www.youtube.com/watch?v=0VKDTph4Kqw';
        $embedUrl = $c->embed_url ?: 'https://www.youtube-nocookie.com/embed/0VKDTph4Kqw';

        $lessonPrefix = $c->slug === 'reel-mastery-by-canva' ? 'Reels Mastery' : $c->title;

        return [
            'id' => $c->id,
            'slug' => $c->slug,
            'title' => $c->title,
            'banner_title' => $c->banner_title ?: strtoupper($c->title),
            'banner_tag' => $c->banner_tag ?: 'Master this skill step-by-step',
            'instructor' => $c->instructor ?: 'SkillLearner Mentor',
            'instructor_avatar' => $c->instructor_avatar ?: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&auto=format&fit=crop&q=80',
            'thumbnail' => $thumbnail,
            'thumbnail_url' => $thumbnailUrl,
            'accent' => $c->accent ?: '#1877f2',
            'gradient' => $c->gradient ?: 'linear-gradient(135deg, #0a1128 0%, #1e3a8a 60%, #030712 100%)',
            'lessons' => (int) ($c->lessons ?: 4),
            'duration' => $c->duration ?: '1h 30m',
            'category' => $c->category ?: 'Masterclass',
            'video_url' => $videoUrl,
            'embed_url' => $embedUrl,
            'is_visible' => (bool) $c->is_visible,
            'lessons_list' => [
                ['id' => 1, 'title' => $lessonPrefix.' Intro', 'duration' => '12m 45s', 'video_url' => $videoUrl, 'embed_url' => $embedUrl],
                ['id' => 2, 'title' => $lessonPrefix.' Part 1', 'duration' => '16m 20s', 'video_url' => 'https://www.youtube.com/watch?v=ScMzIvxBSi4', 'embed_url' => 'https://www.youtube-nocookie.com/embed/ScMzIvxBSi4'],
                ['id' => 3, 'title' => $lessonPrefix.' Part 2', 'duration' => '19m 50s', 'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', 'embed_url' => 'https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ'],
                ['id' => 4, 'title' => $lessonPrefix.' Part 3', 'duration' => '24m 10s', 'video_url' => $videoUrl, 'embed_url' => $embedUrl],
            ],
        ];
    }
}
