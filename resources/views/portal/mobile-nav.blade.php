@php
    $currentActive = $active ?? 'courses';
    $userRole = Auth::user()?->role ?? session('user.role', 'user');
    if (in_array($userRole, ['affiliate', 'student'])) {
        $userRole = 'user';
    }
    $isSuperAdmin = ($userRole === 'super_admin');
    $isAdmin = in_array($userRole, ['super_admin', 'admin']);
    $isUser = ($userRole === 'user');
@endphp

<!-- Top Mobile Quick Tab Slider (Visible on Mobile/Tablet <= 992px) -->
<div class="mobile-portal-nav">
    <div class="mobile-nav-header-row" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; width: 100%; max-width: 100%; box-sizing: border-box; margin-bottom: 0.65rem;">
        <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 6px; min-width: 0;">
            <span class="mobile-nav-title" style="white-space: nowrap; font-size: 0.78rem; font-weight: 800; color: #64748b; letter-spacing: 0.6px; text-transform: uppercase;">PORTAL MENU</span>
            @if ($isSuperAdmin)
                <span style="background: #7c3aed; color: #fff; font-size: 0.65rem; font-weight: 800; padding: 2px 7px; border-radius: 12px; letter-spacing: 0.5px; white-space: nowrap;">👑 SUPER ADMIN</span>
            @elseif ($isAdmin)
                <span style="background: #0284c7; color: #fff; font-size: 0.65rem; font-weight: 800; padding: 2px 7px; border-radius: 12px; letter-spacing: 0.5px; white-space: nowrap;">ADMIN</span>
            @else
                <span style="background: rgba(5, 179, 150, 0.15); color: #05B396; font-size: 0.65rem; font-weight: 800; padding: 2px 7px; border-radius: 12px; letter-spacing: 0.5px; white-space: nowrap;">STUDENT</span>
            @endif
        </div>
        <button type="button" onclick="window.toggleRightDrawer(event)" class="mobile-open-drawer-btn" style="border: 1.5px solid #05B396; background: #ffffff; color: #05B396; font-size: 0.78rem; padding: 4px 11px; border-radius: 20px; font-weight: 800; cursor: pointer; flex-shrink: 0; box-shadow: 0 2px 6px rgba(5, 179, 150, 0.15); display: inline-flex; align-items: center; gap: 5px;">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
            <span>All Features</span>
        </button>
    </div>
    <div class="mobile-tabs-scroll" style="width: 100%; max-width: 100%; box-sizing: border-box;">
        {{-- ================= ADMIN TABS ================= --}}
        @if ($isAdmin)
            <!-- Admin Dashboard -->
            <a href="{{ url('/admin') }}" class="m-portal-tab {{ $currentActive === 'admin-dashboard' ? 'active' : '' }}" style="{{ $currentActive === 'admin-dashboard' ? '' : 'background: #05B396; color: #ffffff;' }}">
                <svg width="15" height="15" style="width: 15px; height: 15px; min-width: 15px; flex-shrink: 0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/></svg>
                <span>Dashboard</span>
            </a>

            <!-- Mentors Tab -->
            <a href="{{ url('/admin/mentors') }}" class="m-portal-tab {{ $currentActive === 'admin-mentors' ? 'active' : '' }}" style="{{ $currentActive === 'admin-mentors' ? '' : 'border: 1.5px solid #7c3aed; color: #7c3aed; background: #faf5ff;' }}">
                <svg width="15" height="15" style="width: 15px; height: 15px; min-width: 15px; flex-shrink: 0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                <span>Mentors</span>
            </a>

            @if ($isSuperAdmin)
                <!-- Super Admin Course Option (Show/Hide) -->
                <a href="{{ url('/admin/courses') }}" class="m-portal-tab {{ $currentActive === 'admin-courses' ? 'active' : '' }}" style="{{ $currentActive === 'admin-courses' ? '' : 'border: 1.5px solid #7c3aed; color: #7c3aed; background: #faf5ff;' }}">
                    <svg width="15" height="15" style="width: 15px; height: 15px; min-width: 15px; flex-shrink: 0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                    <span>Course Option (Show/Hide)</span>
                </a>

                <!-- Super Admin Videos Management (Show/Hide) -->
                <a href="{{ url('/admin/videos') }}" class="m-portal-tab {{ $currentActive === 'admin-videos' ? 'active' : '' }}" style="{{ $currentActive === 'admin-videos' ? '' : 'border: 1.5px solid #7c3aed; color: #7c3aed; background: #faf5ff;' }}">
                    <svg width="15" height="15" style="width: 15px; height: 15px; min-width: 15px; flex-shrink: 0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="23 7 16 12 23 17 23 7"></polygon><rect x="1" y="5" width="15" height="14" rx="2" ry="2"></rect></svg>
                    <span>Videos Management</span>
                </a>

                <!-- Super Admin Offers & Discounts -->
                <a href="{{ url('/admin/offers') }}" class="m-portal-tab {{ $currentActive === 'admin-offers' ? 'active' : '' }}" style="{{ $currentActive === 'admin-offers' ? '' : 'border: 1.5px solid #d97706; color: #d97706; background: #fffbeb;' }}">
                    <svg width="15" height="15" style="width: 15px; height: 15px; min-width: 15px; flex-shrink: 0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><line x1="7" y1="7" x2="7.01" y2="7"></line></svg>
                    <span>Offers &amp; Discounts</span>
                </a>
            @endif

            <a href="{{ url('/admin/users') }}" class="m-portal-tab {{ $currentActive === 'admin-users' ? 'active' : '' }}">
                <svg width="15" height="15" style="width: 15px; height: 15px; min-width: 15px; flex-shrink: 0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                <span>Users</span>
            </a>
            <a href="{{ url('/admin/kyc-requests') }}" class="m-portal-tab {{ $currentActive === 'admin-kyc' ? 'active' : '' }}">
                <svg width="15" height="15" style="width: 15px; height: 15px; min-width: 15px; flex-shrink: 0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="m9 15 2 2 4-4"/></svg>
                <span>KYC</span>
            </a>
            <a href="{{ url('/admin/payout-requests') }}" class="m-portal-tab {{ $currentActive === 'admin-payouts' ? 'active' : '' }}">
                <svg width="15" height="15" style="width: 15px; height: 15px; min-width: 15px; flex-shrink: 0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M12 14v4"/><path d="m10 16 2-2 2 2"/></svg>
                <span>Payouts</span>
            </a>
            <a href="{{ url('/admin/orders') }}" class="m-portal-tab {{ $currentActive === 'admin-orders' ? 'active' : '' }}" style="{{ $currentActive === 'admin-orders' ? '' : 'border: 1.5px solid #05B396; color: #05B396; background: #f0fdfa;' }}">
                <svg width="15" height="15" style="width: 15px; height: 15px; min-width: 15px; flex-shrink: 0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/><line x1="6" y1="15" x2="10" y2="15"/></svg>
                <span>Orders</span>
            </a>
            <a href="{{ route('admin.reports.index') }}" class="m-portal-tab {{ str_starts_with($currentActive, 'admin-reports') ? 'active' : '' }}" style="{{ str_starts_with($currentActive, 'admin-reports') ? '' : 'border: 1.5px solid #0284c7; color: #0284c7; background: #f0f9ff;' }}">
                <svg width="15" height="15" style="width: 15px; height: 15px; min-width: 15px; flex-shrink: 0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                <span>Reports</span>
            </a>
            <a href="{{ url('/admin/marketing-tools') }}" class="m-portal-tab {{ $currentActive === 'admin-marketing' ? 'active' : '' }}" style="{{ $currentActive === 'admin-marketing' ? '' : 'border: 1.5px solid #05B396; color: #05B396; background: #f0fdfa;' }}">
                <svg width="15" height="15" style="width: 15px; height: 15px; min-width: 15px; flex-shrink: 0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 2 7 12 12 22 7 12 2"></polygon><polyline points="2 17 12 22 22 17"></polyline><polyline points="2 12 12 17 22 12"></polyline></svg>
                <span>Marketing</span>
            </a>
            <a href="{{ url('/admin/affiliate-training') }}" class="m-portal-tab {{ $currentActive === 'admin-training' ? 'active' : '' }}" style="{{ $currentActive === 'admin-training' ? '' : 'border: 1.5px solid #7c3aed; color: #7c3aed; background: #faf5ff;' }}">
                <svg width="15" height="15" style="width: 15px; height: 15px; min-width: 15px; flex-shrink: 0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                <span>Training</span>
            </a>
            <a href="{{ url('/admin/social-communities') }}" class="m-portal-tab {{ $currentActive === 'admin-communities' ? 'active' : '' }}" style="{{ $currentActive === 'admin-communities' ? '' : 'border: 1.5px solid #2563eb; color: #2563eb; background: #eff6ff;' }}">
                <svg width="15" height="15" style="width: 15px; height: 15px; min-width: 15px; flex-shrink: 0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                <span>Community</span>
            </a>
            <a href="{{ url('/admin/live-offers') }}" class="m-portal-tab {{ $currentActive === 'admin-live-offers' ? 'active' : '' }}" style="{{ $currentActive === 'admin-live-offers' ? '' : 'border: 1.5px solid #05B396; color: #05B396; background: #f0fdf4;' }}">
                <svg width="15" height="15" style="width: 15px; height: 15px; min-width: 15px; flex-shrink: 0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
                <span>Offers</span>
            </a>
            <a href="{{ url('/admin/webinars') }}" class="m-portal-tab {{ $currentActive === 'admin-webinars' ? 'active' : '' }}" style="{{ $currentActive === 'admin-webinars' ? '' : 'border: 1.5px solid #0284c7; color: #0284c7; background: #f0f9ff;' }}">
                <svg width="15" height="15" style="width: 15px; height: 15px; min-width: 15px; flex-shrink: 0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2" ry="2"/></svg>
                <span>Webinars</span>
            </a>
            <a href="{{ url('/admin/qualifications') }}" class="m-portal-tab {{ $currentActive === 'admin-qualifications' ? 'active' : '' }}" style="{{ $currentActive === 'admin-qualifications' ? '' : 'border: 1.5px solid #10b981; color: #059669; background: #ecfdf5;' }}">
                <svg width="15" height="15" style="width: 15px; height: 15px; min-width: 15px; flex-shrink: 0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/></svg>
                <span>Qualifications</span>
            </a>
            @if ($isSuperAdmin)
                <a href="{{ url('/admin/payment-gateway') }}" class="m-portal-tab {{ $currentActive === 'admin-payment-gateway' ? 'active' : '' }}" style="{{ $currentActive === 'admin-payment-gateway' ? '' : 'border: 1.5px solid #10b981; color: #10b981; background: #ecfdf5;' }}">
                    <svg width="15" height="15" style="width: 15px; height: 15px; min-width: 15px; flex-shrink: 0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    <span>Cashfree</span>
                </a>
                <a href="{{ route('admin.content.categories') }}" class="m-portal-tab {{ str_starts_with($currentActive, 'admin-content') ? 'active' : '' }}" style="{{ str_starts_with($currentActive, 'admin-content') ? '' : 'border: 1.5px solid #7c3aed; color: #7c3aed; background: #faf5ff;' }}">
                    <svg width="15" height="15" style="width: 15px; height: 15px; min-width: 15px; flex-shrink: 0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                    <span>CMS</span>
                </a>
                <a href="{{ route('admin.roles') }}" class="m-portal-tab {{ str_starts_with($currentActive, 'admin-roles') ? 'active' : '' }}" style="{{ str_starts_with($currentActive, 'admin-roles') ? '' : 'border: 1.5px solid #05B396; color: #05B396; background: #f0fdf9;' }}">
                    <svg width="15" height="15" style="width: 15px; height: 15px; min-width: 15px; flex-shrink: 0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    <span>RBAC</span>
                </a>
                <a href="{{ route('admin.activity-logs') }}" class="m-portal-tab {{ $currentActive === 'admin-activity-logs' ? 'active' : '' }}" style="{{ $currentActive === 'admin-activity-logs' ? '' : 'border: 1.5px solid #0f172a; color: #0f172a; background: #f8fafc;' }}">
                    <svg width="15" height="15" style="width: 15px; height: 15px; min-width: 15px; flex-shrink: 0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                    <span>Audit</span>
                </a>
                <a href="{{ url('/admin/settings') }}" class="m-portal-tab {{ $currentActive === 'admin-settings' ? 'active' : '' }}">
                    <svg width="15" height="15" style="width: 15px; height: 15px; min-width: 15px; flex-shrink: 0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                    <span>Settings</span>
                </a>
            @endif
        @endif

        {{-- ================= CORE TABS ================= --}}
        <!-- 1. Dashboard -->
        <a href="{{ url('/dashboard') }}" class="m-portal-tab {{ $currentActive === 'dashboard' ? 'active' : '' }}">
            <svg width="15" height="15" style="width: 15px; height: 15px; min-width: 15px; flex-shrink: 0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
            <span>Dashboard</span>
        </a>

        <!-- 2. My Course -->
        <a href="{{ url('/my-courses') }}" class="m-portal-tab {{ in_array($currentActive, ['videos', 'courses']) ? 'active' : '' }}">
            <svg width="15" height="15" style="width: 15px; height: 15px; min-width: 15px; flex-shrink: 0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polygon points="10 8 16 12 10 16 10 8"/></svg>
            <span>My Course</span>
        </a>

        <!-- 3. Profile -->
        <a href="{{ url('/profile') }}" class="m-portal-tab {{ $currentActive === 'profile' ? 'active' : '' }}">
            <svg width="15" height="15" style="width: 15px; height: 15px; min-width: 15px; flex-shrink: 0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            <span>Profile</span>
        </a>

        <!-- 4. Social Community -->
        <a href="{{ url('/social-community') }}" class="m-portal-tab {{ $currentActive === 'community' ? 'active' : '' }}">
            <svg width="15" height="15" style="width: 15px; height: 15px; min-width: 15px; flex-shrink: 0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
            <span>Community</span>
        </a>

        <!-- 5. Leaderboard -->
        <a href="{{ url('/leaderboard') }}" class="m-portal-tab {{ $currentActive === 'leaderboard' ? 'active' : '' }}">
            <svg width="15" height="15" style="width: 15px; height: 15px; min-width: 15px; flex-shrink: 0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
            <span>Leaderboard</span>
        </a>

        {{-- ================= AFFILIATE TOOLS (User Only) ================= --}}
        @if ($isUser)
            <!-- Kyc -->
            <a href="{{ url('/kyc') }}" class="m-portal-tab {{ $currentActive === 'kyc' ? 'active' : '' }}">
                <svg width="15" height="15" style="width: 15px; height: 15px; min-width: 15px; flex-shrink: 0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                <span>Kyc</span>
            </a>

            <!-- Affiliate Link -->
            <a href="{{ url('/affiliate-link') }}" class="m-portal-tab {{ $currentActive === 'affiliate-link' ? 'active' : '' }}">
                <svg width="15" height="15" style="width: 15px; height: 15px; min-width: 15px; flex-shrink: 0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
                <span>Affiliate Link</span>
            </a>

            <!-- Active Referral -->
            <a href="{{ url('/active-referrals') }}" class="m-portal-tab {{ $currentActive === 'active-referrals' ? 'active' : '' }}">
                <svg width="15" height="15" style="width: 15px; height: 15px; min-width: 15px; flex-shrink: 0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><polyline points="17 11 19 13 23 9"/></svg>
                <span>Active Ref</span>
            </a>

            <!-- Passive Referral -->
            <a href="{{ url('/passive-referrals') }}" class="m-portal-tab {{ $currentActive === 'passive-referrals' ? 'active' : '' }}">
                <svg width="15" height="15" style="width: 15px; height: 15px; min-width: 15px; flex-shrink: 0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                <span>Passive Ref</span>
            </a>

            <!-- Webinars -->
            <a href="{{ url('/webinars') }}" class="m-portal-tab {{ $currentActive === 'webinars' ? 'active' : '' }}">
                <svg width="15" height="15" style="width: 15px; height: 15px; min-width: 15px; flex-shrink: 0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2" ry="2"/></svg>
                <span>Webinars</span>
            </a>

            <!-- Live Offers -->
            <a href="{{ url('/live-offers') }}" class="m-portal-tab {{ $currentActive === 'live-offers' ? 'active' : '' }}">
                <svg width="15" height="15" style="width: 15px; height: 15px; min-width: 15px; flex-shrink: 0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
                <span>Live Offers</span>
            </a>

            <!-- Affiliate Training -->
            <a href="{{ url('/affiliate-training') }}" class="m-portal-tab {{ $currentActive === 'training' ? 'active' : '' }}">
                <svg width="15" height="15" style="width: 15px; height: 15px; min-width: 15px; flex-shrink: 0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                <span>Training</span>
            </a>

            <!-- Upgrade -->
            <a href="{{ url('/plans') }}" class="m-portal-tab {{ $currentActive === 'upgrade' ? 'active' : '' }}">
                <svg width="15" height="15" style="width: 15px; height: 15px; min-width: 15px; flex-shrink: 0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                <span>Upgrade</span>
            </a>

            <!-- Marketing Tool -->
            <a href="{{ url('/marketing-tool') }}" class="m-portal-tab {{ $currentActive === 'marketing' ? 'active' : '' }}">
                <svg width="15" height="15" style="width: 15px; height: 15px; min-width: 15px; flex-shrink: 0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
                <span>Marketing</span>
            </a>

            <!-- My Payout -->
            <a href="{{ url('/my-payout') }}" class="m-portal-tab {{ $currentActive === 'payout' ? 'active' : '' }}">
                <svg width="15" height="15" style="width: 15px; height: 15px; min-width: 15px; flex-shrink: 0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                <span>Payout</span>
            </a>

            <!-- Qualification -->
            <a href="{{ url('/qualification') }}" class="m-portal-tab {{ $currentActive === 'qualification' ? 'active' : '' }}">
                <svg width="15" height="15" style="width: 15px; height: 15px; min-width: 15px; flex-shrink: 0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/></svg>
                <span>Qualification</span>
            </a>
        @endif
    </div>
</div>
