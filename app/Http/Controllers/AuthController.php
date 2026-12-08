<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\User;
use App\Models\UserCourse;
use App\Services\CommissionService;
use App\Services\ContactValidationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Display the login page.
     */
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            /** @var User $user */
            $user = Auth::user();
            $isAdminOrStaff = in_array($user->role, ['super_admin', 'admin']) || (bool) $user->is_staff;
            $isPaid = strtolower((string) $user->payment_status) === 'paid';

            if (! $isAdminOrStaff && ! $isPaid) {
                Auth::logout();
                session()->forget('user');
                session()->invalidate();
                session()->regenerateToken();

                return view('login')->with('error', '⚠️ Aapka account activate nahi hai (Payment Pending). Jab tak aapka payment verify nahi hota ya superadmin access nahi dete, tab tak aap login nahi kar sakte.');
            }

            return redirect()->route('portal.dashboard');
        }

        return view('login');
    }

    /**
     * Handle an authentication attempt.
     */
    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $username = trim((string) $request->input('username'));
        $password = (string) $request->input('password');
        $remember = $request->boolean('remember');

        // Determine if input is email, phone, or affiliate ID
        $field = 'email';
        if (str_contains($username, '@')) {
            $emailCheck = ContactValidationService::validateEmail($username, checkDns: false);
            if (! $emailCheck['valid']) {
                return back()
                    ->withInput($request->only('username', 'remember'))
                    ->withErrors(['username' => $emailCheck['message']])
                    ->with('error', $emailCheck['message']);
            }

            $field = 'email';
            $username = $emailCheck['normalized'];
            $matchedUser = User::where('email', $username)
                ->orWhere(function ($q) use ($username) {
                    if (str_contains(strtolower($username), 'superadmin@skilllearn')) {
                        $q->where('email', 'superadmin@skilllearne.org')
                            ->orWhere('email', 'superadmin@skilllearner.org')
                            ->orWhere('email', 'superadmin@skilllearner.com');
                    }
                })->first();
            if ($matchedUser) {
                $username = $matchedUser->email;
            }
        } elseif (str_starts_with(strtoupper($username), 'SL-') || str_starts_with(strtoupper($username), 'SKL-')) {
            $field = 'affiliate_id';
        } elseif (preg_match('/^[\d+\s\-\(\)\.]{3,25}$/', $username)) {
            $phoneCheck = ContactValidationService::validatePhone($username);
            if (! $phoneCheck['valid']) {
                return back()
                    ->withInput($request->only('username', 'remember'))
                    ->withErrors(['username' => $phoneCheck['message']])
                    ->with('error', $phoneCheck['message']);
            }

            $field = 'phone';
        } else {
            // Check if matches existing user email prefix or exact match
            $matchedUser = User::where('email', $username)
                ->orWhere('affiliate_id', $username)
                ->orWhere('phone', $username)
                ->first();

            if ($matchedUser) {
                $field = 'email';
                $username = $matchedUser->email;
            }
        }

        $credentials = [$field => $username, 'password' => $password];

        if (Auth::attempt($credentials, $remember)) {
            /** @var User $user */
            $user = Auth::user();

            if ($user->is_blocked) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()
                    ->withInput($request->only('username', 'remember'))
                    ->with('error', '⚠️ Aapka account administration dwara BLOCK kar diya gaya hai. Kripya support/administration se sampark karein.');
            }

            // Verify payment status or admin/staff privilege
            $isAdminOrStaff = in_array($user->role, ['super_admin', 'admin']) || (bool) $user->is_staff;
            $isPaid = strtolower((string) $user->payment_status) === 'paid';

            if (! $isAdminOrStaff && ! $isPaid) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()
                    ->withInput($request->only('username', 'remember'))
                    ->with('error', '⚠️ Aapka account activate nahi hai (Payment Pending). Jab tak aapka payment verify nahi hota ya superadmin access nahi dete, tab tak aap login nahi kar sakte.');
            }

            $storedEmailCheck = ContactValidationService::validateEmail((string) $user->email, checkDns: ! $isAdminOrStaff);
            if (! $storedEmailCheck['valid']) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                $msg = '⚠️ Aapki registered Email ID valid nahi hai. Kripya Super Admin se apni Email ID update karwayein.';

                return back()
                    ->withInput($request->only('username', 'remember'))
                    ->withErrors(['username' => $msg])
                    ->with('error', $msg);
            }

            if (! empty($user->phone)) {
                $storedPhoneCheck = ContactValidationService::validatePhone((string) $user->phone);
                if (! $storedPhoneCheck['valid']) {
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();

                    $msg = '⚠️ Aapka registered Mobile Number valid nahi hai. Kripya Super Admin se apna number update karwayein.';

                    return back()
                        ->withInput($request->only('username', 'remember'))
                        ->withErrors(['username' => $msg])
                        ->with('error', $msg);
                }
            }

            $request->session()->regenerate();
            $this->syncUserSession($user);

            // Trigger welcome video popup on login
            session()->flash('show_login_video_popup', true);

            return redirect()->intended('/dashboard')->with('alert', 'welcome');
        }

        return back()
            ->withInput($request->only('username', 'remember'))
            ->with('error', 'Invalid username/email or password. Please try again.');
    }

    /**
     * Display the registration page.
     */
    public function showRegisterForm(Request $request): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('portal.dashboard');
        }

        $queryRef = trim((string) $request->query('ref', ''));
        if ($queryRef !== '') {
            session(['active_referral_code' => $queryRef]);
        }

        $referralCode = trim((string) ($queryRef !== '' ? $queryRef : session('active_referral_code', 'SKL-ADMIN')));
        $isDirectReferral = $referralCode === ''
            || in_array(strtoupper($referralCode), ['SKL-ADMIN', 'SL-ADMIN', 'ADMIN'], true);
        $referralSponsor = ! $isDirectReferral ? CommissionService::findUserByAffiliateId($referralCode) : null;

        return view('register', [
            'referralCode' => $referralCode,
            'referralSponsor' => $referralSponsor,
            'isDirectReferral' => $isDirectReferral,
        ]);
    }

    /**
     * Handle user registration.
     */
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:25'],
            'password' => ['required', 'string', 'min:6'],
            'package' => ['nullable', 'string', 'max:100'],
            'sponsor_id' => ['nullable', 'string', 'max:50'],
        ]);

        $emailCheck = ContactValidationService::validateEmail($validated['email']);
        if (! $emailCheck['valid']) {
            return back()
                ->withInput($request->except('password'))
                ->withErrors(['email' => $emailCheck['message']])
                ->with('error', $emailCheck['message']);
        }

        $phoneCheck = ContactValidationService::validatePhone($validated['phone']);
        if (! $phoneCheck['valid']) {
            return back()
                ->withInput($request->except('password'))
                ->withErrors(['phone' => $phoneCheck['message']])
                ->with('error', $phoneCheck['message']);
        }

        // Generate unique affiliate ID
        $affiliateId = 'SKL-'.rand(1000, 9999);
        while (User::where('affiliate_id', $affiliateId)->exists()) {
            $affiliateId = 'SKL-'.rand(1000, 9999);
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $emailCheck['normalized'],
            'phone' => $phoneCheck['normalized'],
            'password' => Hash::make($validated['password']),
            'affiliate_id' => $affiliateId,
            'sponsor_id' => $validated['sponsor_id'] ?? 'SL-ADMIN',
            'active_package' => $validated['package'] ?? 'Advance Package',
            'payment_status' => 'pending',
            'wallet_balance' => 0.00,
            'today_earning' => 0.00,
            'weekly_earning' => 0.00,
            'total_earning' => 0.00,
            'kyc_status' => 'Pending Verification',
            'avatar' => null,
            'role' => 'affiliate',
        ]);

        // Automatically enroll the user into all default course tracks
        $courses = Course::all();
        foreach ($courses as $course) {
            UserCourse::create([
                'user_id' => $user->id,
                'course_id' => $course->id,
                'progress_percent' => 0,
            ]);
        }

        // CRITICAL: DO NOT log in unpaid user! Redirect to checkout / buy-now page to complete payment
        $packageSlug = strtolower(str_replace(' Package', '', (string) $user->active_package));

        return redirect('/buy-now?package='.urlencode($packageSlug).'&ref='.urlencode($user->sponsor_id))
            ->with('info', '✅ Aapka account create ho gaya hai! Kripya access pane ke liye payment complete karein. Payment hone ya administration se activate hone ke baad hi aap login kar sakenge.');
    }

    /**
     * Log the user out of the application.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->filled('redirect')) {
            return redirect($request->input('redirect'))->with('info', 'You have been logged out.');
        }

        return redirect('/login')->with('info', 'You have been logged out successfully.');
    }

    /**
     * Sync user details into session for backward compatibility with existing Blade templates.
     */
    private function syncUserSession(User $user): void
    {
        session(['user' => [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone ?? '+91 98765 43210',
            'affiliate_id' => $user->affiliate_id ?? 'SL-'.$user->id,
            'sponsor_id' => $user->sponsor_id ?? 'SL-ADMIN',
            'active_package' => $user->active_package ?? 'Advance Package',
            'wallet_balance' => (float) $user->wallet_balance,
            'today_earning' => (float) $user->today_earning,
            'weekly_earning' => (float) $user->weekly_earning,
            'monthly_earning' => (float) ($user->monthly_earning > 0 ? $user->monthly_earning : ($user->weekly_earning * 2.8)),
            'total_earning' => (float) $user->total_earning,
            'passive_earning' => (float) ($user->passive_earning > 0 ? $user->passive_earning : round($user->total_earning * 0.18, 2)),
            'kyc_status' => $user->kyc_status ?? 'Verified ✅',
            'avatar' => $user->avatar,
            'role' => $user->role ?? 'affiliate',
        ]]);
    }
}
