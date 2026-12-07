@extends('layouts.app')

@section('title', 'All Users & Role Control — SkillLearner Admin')

@section('content')
<div class="student-portal-wrapper">
    <!-- Top Mobile Quick Tab Slider -->
    @include('portal.mobile-nav', ['active' => 'admin-users'])

    <!-- Main Portal Grid -->
    <div class="portal-main-grid">
        <!-- Left Sidebar Card -->
        @include('portal.sidebar', ['active' => 'admin-users'])

        <!-- Right Content Area -->
        <main class="portal-content-area">
            <!-- Header & Welcome Banner -->
            <div class="portal-greeting-row" style="margin-bottom: 1.5rem;">
                <div>
                    <h2 class="welcome-heading" style="font-size: 1.6rem; margin-bottom: 0.25rem;">
                        👥 User Management &amp; Access Control
                    </h2>
                    <p style="font-size: 0.9rem; color: #64748b; margin: 0;">
                        Inspect user profiles, manage course enrollments, track learning progress, block/unblock accounts, and reset credentials.
                    </p>
                </div>
            </div>

            @if(session('success'))
                <div style="background: #f0fdf4; border-left: 4px solid #05B396; color: #166534; padding: 0.85rem 1.1rem; border-radius: 8px; margin-bottom: 1.5rem; font-size: 0.92rem; font-weight: 600;">
                    ✅ {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div style="background: #fef2f2; border-left: 4px solid #ef4444; color: #991b1b; padding: 0.85rem 1.1rem; border-radius: 8px; margin-bottom: 1.5rem; font-size: 0.92rem; font-weight: 600;">
                    ⚠️ {{ session('error') }}
                </div>
            @endif

            <!-- Role Stat Summary Cards -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 1rem; margin-bottom: 1.8rem;">
                <!-- Total Users -->
                <div class="admin-stat-card">
                    <div class="admin-stat-label">TOTAL PLATFORM USERS</div>
                    <div class="admin-stat-val">{{ $counts['total'] }}</div>
                    <div class="admin-stat-sub">Across all registered roles</div>
                </div>

                <!-- Super Admins -->
                <div class="admin-stat-card" style="border-top: 3px solid #7c3aed;">
                    <div class="admin-stat-label" style="color: #7c3aed;">👑 SUPER ADMINS</div>
                    <div class="admin-stat-val" style="color: #7c3aed;">{{ $counts['super_admin'] }}</div>
                    <div class="admin-stat-sub">Master system access</div>
                </div>

                <!-- Operations Admins -->
                <div class="admin-stat-card" style="border-top: 3px solid #0284c7;">
                    <div class="admin-stat-label" style="color: #0284c7;">🛡️ ADMINS</div>
                    <div class="admin-stat-val" style="color: #0284c7;">{{ $counts['admin'] }}</div>
                    <div class="admin-stat-sub">KYC &amp; payout managers</div>
                </div>

                <!-- Students & Affiliates -->
                <div class="admin-stat-card" style="border-top: 3px solid #05B396;">
                    <div class="admin-stat-label" style="color: #05B396;">🎓 STUDENTS</div>
                    <div class="admin-stat-val" style="color: #05B396;">{{ $counts['user'] }}</div>
                    <div class="admin-stat-sub">Active course learners</div>
                </div>

                <!-- Blocked Accounts -->
                <div class="admin-stat-card" style="border-top: 3px solid #ef4444;">
                    <div class="admin-stat-label" style="color: #ef4444;">🔴 BLOCKED ACCOUNTS</div>
                    <div class="admin-stat-val" style="color: #ef4444;">{{ $counts['blocked'] }}</div>
                    <div class="admin-stat-sub">Login access restricted</div>
                </div>

                <!-- Pending Payment -->
                <div class="admin-stat-card" style="border-top: 3px solid #f59e0b;">
                    <div class="admin-stat-label" style="color: #f59e0b;">⏳ PENDING VERIFY</div>
                    <div class="admin-stat-val" style="color: #f59e0b;">{{ $counts['pending'] }}</div>
                    <div class="admin-stat-sub">Awaiting verification</div>
                </div>
            </div>

            <!-- Search Bar & Filter Pills -->
            <div style="background: #ffffff; border: 1.5px solid #e2e8f0; border-radius: 14px; padding: 1.2rem; margin-bottom: 1.5rem;">
                <form method="GET" action="{{ url('/admin/users') }}" style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: center; justify-content: space-between;">
                    <!-- Filter Pills -->
                    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                        <a href="{{ url('/admin/users') }}" class="admin-filter-pill {{ $currentFilter === 'all' ? 'active' : '' }}">
                            All ({{ $counts['total'] }})
                        </a>
                        <a href="{{ url('/admin/users?role=super_admin') }}" class="admin-filter-pill {{ $currentFilter === 'super_admin' ? 'active' : '' }}">
                            👑 Super Admin ({{ $counts['super_admin'] }})
                        </a>
                        <a href="{{ url('/admin/users?role=admin') }}" class="admin-filter-pill {{ $currentFilter === 'admin' ? 'active' : '' }}">
                            🛡️ Admin ({{ $counts['admin'] }})
                        </a>
                        <a href="{{ url('/admin/users?role=user') }}" class="admin-filter-pill {{ $currentFilter === 'user' ? 'active' : '' }}">
                            🎓 Users ({{ $counts['user'] }})
                        </a>
                        <a href="{{ url('/admin/users?status=active') }}" class="admin-filter-pill {{ $currentFilter === 'active' ? 'active' : '' }}">
                            🟢 Active
                        </a>
                        <a href="{{ url('/admin/users?status=blocked') }}" class="admin-filter-pill {{ $currentFilter === 'blocked' ? 'active' : '' }}">
                            🔴 Blocked ({{ $counts['blocked'] }})
                        </a>
                        <a href="{{ url('/admin/users?status=pending') }}" class="admin-filter-pill {{ $currentFilter === 'pending' ? 'active' : '' }}">
                            ⏳ Pending ({{ $counts['pending'] }})
                        </a>
                    </div>

                    <!-- Search Input -->
                    <div style="display: flex; gap: 8px; flex: 1; max-width: 320px;">
                        <input type="text" name="search" value="{{ $search }}" placeholder="Search by name, email, ID..." style="width: 100%; padding: 0.55rem 0.9rem; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; outline: none;">
                        <button type="submit" style="background: #05B396; color: #fff; border: none; padding: 0.55rem 1rem; border-radius: 8px; font-weight: 700; cursor: pointer; font-size: 0.88rem;">Search</button>
                    </div>
                </form>
            </div>

            <!-- Users Data Table Card -->
            <div style="background: #ffffff; border: 1.5px solid #a7f3d0; border-radius: 18px; box-shadow: 0 4px 20px rgba(5, 179, 150, 0.04); overflow: hidden;">
                <div style="padding: 1.2rem 1.6rem; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px;">
                    <h3 style="font-size: 1.1rem; font-weight: 800; color: #0f172a; margin: 0;">
                        Registered Accounts ({{ count($users) }})
                    </h3>
                    <span style="font-size: 0.8rem; color: #64748b; font-weight: 600;">
                        Logged in as: <strong>{{ session('user.name') }}</strong> ({{ strtoupper(session('user.role', 'user')) }})
                    </span>
                </div>

                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.88rem;">
                        <thead>
                            <tr style="background: #f8fafc; border-bottom: 1.5px solid #e2e8f0; color: #475569; font-size: 0.76rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                <th style="padding: 0.85rem 1.2rem;">User</th>
                                <th style="padding: 0.85rem 0.8rem;">Referred By</th>
                                <th style="padding: 0.85rem 0.8rem;">Role</th>
                                <th style="padding: 0.85rem 0.8rem;">Status</th>
                                <th style="padding: 0.85rem 0.8rem;">Package &amp; Courses</th>
                                <th style="padding: 0.85rem 0.8rem;">Wallet / Earned</th>
                                <th style="padding: 0.85rem 0.8rem;">Industry Rev</th>
                                <th style="padding: 0.85rem 0.8rem;">KYC</th>
                                <th style="padding: 0.85rem 1.2rem; text-align: right;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $u)
                                <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.15s ease; {{ $u->is_blocked ? 'background: #fff5f5;' : '' }}" onmouseover="this.style.background='{{ $u->is_blocked ? '#fee2e2' : '#f0fdfa' }}'" onmouseout="this.style.background='{{ $u->is_blocked ? '#fff5f5' : '#ffffff' }}'">
                                    
                                    <!-- User Info -->
                                    <td style="padding: 0.95rem 1.2rem;">
                                        <div style="display: flex; align-items: center; gap: 10px;">
                                            <img src="{{ $u->avatar ?? 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=100&auto=format&fit=crop&q=80' }}" alt="{{ $u->name }}" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 2px solid {{ $u->is_blocked ? '#ef4444' : '#05B396' }};">
                                            <div>
                                                <div style="display: flex; align-items: center; gap: 6px;">
                                                    <a href="{{ route('admin.users.show', $u->id) }}" style="font-weight: 800; color: #0f172a; font-size: 0.92rem; text-decoration: none;" onmouseover="this.style.color='#05B396'" onmouseout="this.style.color='#0f172a'">
                                                        {{ $u->name }}
                                                    </a>
                                                    @if($u->is_blocked)
                                                        <span style="background: #dc2626; color: #fff; font-size: 0.65rem; font-weight: 800; padding: 1px 6px; border-radius: 4px; text-transform: uppercase;">Blocked</span>
                                                    @endif
                                                </div>
                                                <div style="font-size: 0.78rem; color: #64748b;">{{ $u->email }}</div>
                                                <div style="font-size: 0.72rem; color: #05B396; font-weight: 700;">ID: {{ $u->affiliate_id ?? 'N/A' }}</div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Referral Source -->
                                    <td style="padding: 0.95rem 0.8rem;">
                                        @php
                                            $sponsor = $sponsorsByIdentifier[$u->sponsor_id] ?? null;
                                        @endphp
                                        @if($sponsor)
                                            <div style="font-weight: 700; color: #0f172a;">{{ $sponsor->name }}</div>
                                            <div style="font-size: 0.74rem; color: #64748b;">ID: {{ $sponsor->affiliate_id ?? $u->sponsor_id }}</div>
                                        @elseif(in_array(strtoupper((string) $u->sponsor_id), ['SKL-ADMIN', 'SL-ADMIN', 'ADMIN'], true))
                                            <div style="font-weight: 700; color: #334155;">SkillLearner Official</div>
                                            <div style="font-size: 0.74rem; color: #64748b;">Direct platform referral</div>
                                        @else
                                            <div style="font-weight: 700; color: #64748b;">Unknown / unlinked</div>
                                            <div style="font-size: 0.74rem; color: #64748b;">Code: {{ $u->sponsor_id ?: 'Not recorded' }}</div>
                                        @endif
                                    </td>

                                    <!-- Role Badge -->
                                    <td style="padding: 0.95rem 0.8rem;">
                                        @if($u->role === 'super_admin')
                                            <span style="background: rgba(124, 58, 237, 0.12); color: #7c3aed; font-weight: 800; font-size: 0.75rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(124, 58, 237, 0.3); display: inline-flex; align-items: center; gap: 4px;">
                                                👑 Super Admin
                                            </span>
                                        @elseif($u->role === 'admin')
                                            <span style="background: rgba(2, 132, 199, 0.12); color: #0284c7; font-weight: 800; font-size: 0.75rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(2, 132, 199, 0.3); display: inline-flex; align-items: center; gap: 4px;">
                                                🛡️ Admin
                                            </span>
                                        @else
                                            <span style="background: rgba(5, 179, 150, 0.12); color: #05B396; font-weight: 800; font-size: 0.75rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(5, 179, 150, 0.3); display: inline-flex; align-items: center; gap: 4px;">
                                                👤 User
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Status (Account & Payment) -->
                                    <td style="padding: 0.95rem 0.8rem;">
                                        <div style="display: flex; flex-direction: column; gap: 4px; align-items: flex-start;">
                                            @if($u->is_blocked)
                                                <span style="background: #fef2f2; color: #dc2626; font-weight: 800; font-size: 0.72rem; padding: 2px 7px; border-radius: 6px; border: 1px solid #fecaca;">
                                                    🔒 Blocked
                                                </span>
                                            @else
                                                <span style="background: #f0fdf4; color: #166534; font-weight: 800; font-size: 0.72rem; padding: 2px 7px; border-radius: 6px; border: 1px solid #bbf7d0;">
                                                    🟢 Active
                                                </span>
                                            @endif

                                            @if(($u->payment_status ?? 'paid') === 'pending')
                                                <span style="background: #fffbeb; color: #b45309; font-weight: 700; font-size: 0.72rem; padding: 2px 7px; border-radius: 6px; border: 1px solid #fde68a;">
                                                    ⏳ Pending Pay
                                                </span>
                                            @else
                                                <span style="background: #f0fdf4; color: #059669; font-weight: 700; font-size: 0.72rem; padding: 2px 7px; border-radius: 6px;">
                                                    ✔ Paid
                                                </span>
                                            @endif
                                        </div>
                                    </td>

                                    <!-- Active Package & Enrolled Courses -->
                                    <td style="padding: 0.95rem 0.8rem;">
                                        <div style="display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                                            <span style="font-weight: 700; color: #334155; font-size: 0.88rem;">{{ $u->active_package ?? 'Advance Package' }}</span>
                                            <button type="button" 
                                                    onclick="openAssignPackageModal('{{ $u->id }}', '{{ addslashes($u->name) }}', '{{ addslashes($u->email) }}', '{{ addslashes($u->active_package ?? 'Advance Package') }}', '{{ $u->payment_status ?? 'paid' }}')" 
                                                    title="Change Package or Free Activate without payment"
                                                    style="background: #f0fdfa; border: 1px solid #05B396; color: #05B396; border-radius: 5px; padding: 2px 6px; font-size: 0.7rem; font-weight: 700; cursor: pointer; transition: all 0.15s ease;">
                                                ⚡ Assign
                                            </button>
                                        </div>
                                        <div style="margin-top: 4px;">
                                            <a href="{{ route('admin.users.show', $u->id) }}" style="display: inline-flex; align-items: center; gap: 4px; background: #f0fdfa; border: 1px solid #a7f3d0; color: #05B396; font-size: 0.74rem; font-weight: 700; padding: 2px 8px; border-radius: 6px; text-decoration: none;">
                                                <span>🎓 {{ $u->user_courses_count ?? 0 }} Courses</span>
                                            </a>
                                        </div>
                                    </td>

                                    <!-- Wallet Balance -->
                                    <td style="padding: 0.95rem 0.8rem;">
                                        <div style="font-weight: 800; color: #0f172a;">₹{{ number_format((float) $u->wallet_balance, 2) }}</div>
                                        <div style="font-size: 0.75rem; color: #64748b;">Earned: ₹{{ number_format((float) $u->total_earning, 2) }}</div>
                                    </td>

                                    <!-- Industry Revenue (Admin Editable) -->
                                    <td style="padding: 0.95rem 0.8rem;">
                                        <div style="display: flex; align-items: center; gap: 6px;">
                                            <div>
                                                <div style="font-weight: 800; color: #0284c7; font-size: 0.88rem;">
                                                    ₹{{ number_format((float) ($u->industry_revenue ?? 0), 2) }}
                                                </div>
                                            </div>
                                            <button type="button" 
                                                    onclick="openEditIndustryRevenueModal('{{ $u->id }}', '{{ addslashes($u->name) }}', '{{ (float) ($u->industry_revenue ?? 0) }}', '{{ (float) ($u->total_earning ?? 0) }}')"
                                                    title="Change Industry Revenue" 
                                                    style="background: #e0f2fe; border: 1px solid #bae6fd; color: #0369a1; border-radius: 4px; padding: 3px 7px; font-size: 0.72rem; font-weight: 700; cursor: pointer;">
                                                ✏️ Edit
                                            </button>
                                        </div>
                                    </td>

                                    <!-- KYC Status -->
                                    <td style="padding: 0.95rem 0.8rem;">
                                        @if(str_contains(strtolower($u->kyc_status ?? ''), 'verified'))
                                            <span style="background: #f0fdf4; color: #166534; font-weight: 700; font-size: 0.74rem; padding: 3px 8px; border-radius: 6px;">Verified ✅</span>
                                        @else
                                            <span style="background: #fffbeb; color: #b45309; font-weight: 700; font-size: 0.74rem; padding: 3px 8px; border-radius: 6px;">Pending ⏳</span>
                                        @endif
                                    </td>

                                    <!-- Action Buttons -->
                                    <td style="padding: 0.95rem 1.2rem; text-align: right;">
                                        @php
                                            $currentActiveRole = Auth::user()?->role ?? session('user.role', 'user');
                                            $canLoginAs = in_array($currentActiveRole, ['super_admin', 'admin']) && (Auth::id() !== $u->id);
                                            $isSuper = $currentActiveRole === 'super_admin';
                                        @endphp
                                        <div style="display: inline-flex; align-items: center; justify-content: flex-end; gap: 6px; flex-wrap: wrap;">
                                            
                                            <!-- 1. View Profile, Courses & Progress -->
                                            <a href="{{ route('admin.users.show', $u->id) }}" 
                                               class="btn-action-pill"
                                               style="background: #f0fdfa; border: 1.5px solid #05B396; color: #05B396;"
                                               title="View full profile, course enrollments & certificates">
                                                <span>👁️ View</span>
                                            </a>

                                            <!-- 2. Assign Package / Free Activate ID -->
                                            <button type="button" 
                                                    onclick="openAssignPackageModal('{{ $u->id }}', '{{ addslashes($u->name) }}', '{{ addslashes($u->email) }}', '{{ addslashes($u->active_package ?? 'Advance Package') }}', '{{ $u->payment_status ?? 'paid' }}')" 
                                                    class="btn-action-pill"
                                                    style="background: linear-gradient(135deg, #05B396 0%, #00137a 100%); color: #ffffff; border: none; font-weight: 800;"
                                                    title="Assign any package or activate ID for free (without payment)">
                                                <span>⚡ Package</span>
                                            </button>

                                            <!-- 3. Verify Account (if pending) -->
                                            @if(($u->payment_status ?? 'paid') === 'pending')
                                                <form method="POST" action="{{ route('admin.users.verify-account', $u->id) }}" style="margin: 0;">
                                                    @csrf
                                                    <button type="submit" 
                                                            onclick="return confirm('Kya aap {{ $u->name }} ka account verify karke activate karna chahte hain?');" 
                                                            class="btn-action-pill"
                                                            style="background: #05B396; color: #ffffff; border: none;"
                                                            title="Approve payment & activate ID">
                                                        <span>✔ Verify</span>
                                                    </button>
                                                </form>
                                            @endif

                                            <!-- 3. Reset Password -->
                                            <button type="button" 
                                                    onclick="openPasswordResetModal('{{ $u->id }}', '{{ addslashes($u->name) }}')" 
                                                    class="btn-action-pill"
                                                    style="background: #f8fafc; border: 1px solid #cbd5e1; color: #334155;"
                                                    title="Reset user password">
                                                <span>🔑 Pwd</span>
                                            </button>

                                            <!-- 3b. Change Email ID (Super Admin ONLY) -->
                                            @if($isSuper)
                                                <button type="button"
                                                        onclick="openEditEmailModal('{{ $u->id }}', '{{ addslashes($u->name) }}', '{{ addslashes($u->email) }}', '{{ addslashes($u->phone ?? '') }}')"
                                                        class="btn-action-pill"
                                                        style="background: #eff6ff; border: 1px solid #93c5fd; color: #1d4ed8;"
                                                        title="Change user Email ID (Super Admin Only)">
                                                    <span>✉️ Email</span>
                                                </button>
                                            @endif

                                            <!-- 4. Block / Unblock Account -->
                                            @if(Auth::id() !== $u->id)
                                                <form method="POST" action="{{ route('admin.users.toggle-block', $u->id) }}" style="margin: 0;">
                                                    @csrf
                                                    <button type="submit" 
                                                            onclick="return confirm('Kya aap {{ $u->name }} ko {{ $u->is_blocked ? 'UNBLOCK' : 'BLOCK' }} karna chahte hain?');" 
                                                            class="btn-action-pill"
                                                            style="background: {{ $u->is_blocked ? '#ecfdf5' : '#fef2f2' }}; border: 1px solid {{ $u->is_blocked ? '#a7f3d0' : '#fecaca' }}; color: {{ $u->is_blocked ? '#059669' : '#dc2626' }};"
                                                            title="{{ $u->is_blocked ? 'Unblock user' : 'Block user from logging in' }}">
                                                        <span>{{ $u->is_blocked ? '🔓 Unblock' : '🔒 Block' }}</span>
                                                    </button>
                                                </form>
                                            @endif

                                            <!-- 5. Login As (Impersonate) -->
                                            @if($canLoginAs)
                                                <a href="{{ route('admin.impersonate', $u->id) }}" 
                                                   class="btn-impersonate-action"
                                                   onclick="return confirm('Kya aap {{ $u->name }} ke account me login karna chahte hain?');"
                                                   title="Login directly as {{ $u->name }}">
                                                    <span>Login As</span>
                                                </a>
                                            @endif

                                            <!-- 6. Role Selector (Super Admin) -->
                                            @if($isSuper)
                                                <form method="POST" action="{{ url('/admin/users/'.$u->id.'/role') }}" style="display: inline-flex; align-items: center; margin: 0;">
                                                    @csrf
                                                    <select name="role" style="font-size: 0.74rem; font-weight: 600; padding: 4px 6px; border: 1px solid #cbd5e1; border-radius: 6px; background: #fff; outline: none; cursor: pointer;" onchange="this.form.submit()">
                                                        <option value="super_admin" {{ $u->role === 'super_admin' ? 'selected' : '' }}>👑 Super Admin</option>
                                                        <option value="admin" {{ $u->role === 'admin' ? 'selected' : '' }}>🛡️ Admin</option>
                                                        <option value="user" {{ in_array($u->role, ['user', 'affiliate', 'student']) ? 'selected' : '' }}>👤 User</option>
                                                    </select>
                                                </form>

                                                <!-- 7. Hard Delete -->
                                                @if(Auth::id() !== $u->id)
                                                    <form method="POST" action="{{ route('admin.users.delete', $u->id) }}" style="display: inline-flex; align-items: center; margin: 0;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" 
                                                                onclick="return confirm('⚠️ DANGER: Kya aap sach me user \'{{ addslashes($u->name) }}\' (ID: {{ $u->affiliate_id ?? $u->id }}) aur iska SARA DATA permanently HARD DELETE karna chahte hain?');"
                                                                title="Permanently hard delete user"
                                                                class="btn-delete-user-action">
                                                            <span>Delete</span>
                                                        </button>
                                                    </form>
                                                @endif
                                            @endif

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" style="padding: 3rem 1rem; text-align: center; color: #64748b;">
                                        No users found matching your search.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Reset Password Modal -->
            <div id="passwordResetModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.65); z-index: 9999; backdrop-filter: blur(4px); align-items: center; justify-content: center; padding: 1rem;">
                <div style="background: #ffffff; border-radius: 18px; max-width: 440px; width: 100%; box-shadow: 0 20px 40px rgba(0,0,0,0.25); border: 1.5px solid #cbd5e1; overflow: hidden;">
                    <div style="background: #0f172a; padding: 1.2rem 1.4rem; color: #ffffff; display: flex; justify-content: space-between; align-items: center;">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span style="font-size: 1.2rem;">🔑</span>
                            <h3 style="margin: 0; font-size: 1.05rem; font-weight: 800; color: #ffffff;">Reset User Password</h3>
                        </div>
                        <button type="button" onclick="closePasswordResetModal()" style="background: rgba(255,255,255,0.2); border: none; color: #ffffff; width: 28px; height: 28px; border-radius: 50%; cursor: pointer; font-size: 1rem; display: flex; align-items: center; justify-content: center; font-weight: 700;">&times;</button>
                    </div>

                    <form id="passwordResetForm" method="POST" action="" style="padding: 1.4rem;">
                        @csrf
                        <p style="font-size: 0.88rem; color: #475569; margin: 0 0 1rem; line-height: 1.5;">
                            Enter a new password for <strong id="resetModalUserName"></strong>. User will immediately be able to log in with this new password.
                        </p>

                        <div style="margin-bottom: 1.2rem;">
                            <label style="display: block; font-size: 0.82rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem; text-transform: uppercase;">
                                New Password
                            </label>
                            <input type="text" name="password" id="newPasswordInput" required minlength="6" placeholder="Enter at least 6 characters" style="width: 100%; box-sizing: border-box; padding: 0.65rem 0.9rem; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.95rem; font-weight: 600; outline: none;">
                        </div>

                        <div style="display: flex; gap: 10px; justify-content: flex-end;">
                            <button type="button" onclick="closePasswordResetModal()" style="background: #f1f5f9; border: 1px solid #cbd5e1; color: #475569; padding: 8px 16px; border-radius: 8px; font-weight: 700; cursor: pointer; font-size: 0.86rem;">
                                Cancel
                            </button>
                            <button type="submit" style="background: #05B396; color: #ffffff; border: none; padding: 8px 20px; border-radius: 8px; font-weight: 800; cursor: pointer; font-size: 0.86rem;">
                                Save Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Edit Industry Revenue Modal -->
            <div id="industryRevenueModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.65); z-index: 9999; backdrop-filter: blur(4px); align-items: center; justify-content: center; padding: 1rem;">
                <div style="background: #ffffff; border-radius: 18px; max-width: 440px; width: 100%; box-shadow: 0 20px 40px rgba(0,0,0,0.25); border: 1.5px solid #a7f3d0; overflow: hidden;">
                    <!-- Modal Header -->
                    <div style="background: linear-gradient(135deg, #00137a 0%, #05B396 100%); padding: 1.2rem 1.4rem; color: #ffffff; display: flex; justify-content: space-between; align-items: center;">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span style="font-size: 1.2rem;">🏢</span>
                            <h3 style="margin: 0; font-size: 1.05rem; font-weight: 800; color: #ffffff;">Adjust &amp; Edit Industry Revenue</h3>
                        </div>
                        <button type="button" onclick="closeEditIndustryRevenueModal()" style="background: rgba(255,255,255,0.2); border: none; color: #ffffff; width: 28px; height: 28px; border-radius: 50%; cursor: pointer; font-size: 1rem; display: flex; align-items: center; justify-content: center; font-weight: 700;">&times;</button>
                    </div>

                    <!-- Modal Form -->
                    <form id="industryRevenueForm" method="POST" action="" style="padding: 1.4rem;">
                        @csrf
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 12px 14px; margin-bottom: 1.2rem;">
                            <div style="font-size: 0.95rem; font-weight: 800; color: #0f172a; margin-bottom: 4px;" id="modalUserName">User Name</div>
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 8px; flex-wrap: wrap; gap: 8px;">
                                <div style="font-size: 0.8rem; color: #64748b;">
                                    Current Industry Rev: <strong id="modalCurrentIndRev" style="color: #0284c7; font-size: 0.9rem;">₹0.00</strong>
                                </div>
                                <div style="font-size: 0.8rem; color: #64748b;">
                                    Real Work Earnings: <strong id="modalRealEarned" style="color: #05B396; font-size: 0.9rem;">₹0.00</strong>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Increment / Decrement Buttons -->
                        <div style="margin-bottom: 1.2rem;">
                            <label style="display: block; font-size: 0.78rem; font-weight: 700; color: #475569; margin-bottom: 0.4rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                Quick Adjustment (Increase / Decrease)
                            </label>
                            <div style="display: flex; flex-wrap: wrap; gap: 6px;">
                                <button type="button" onclick="adjustIndustryRevenue(500)" style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; font-size: 0.75rem; font-weight: 700; padding: 4px 8px; border-radius: 6px; cursor: pointer;">+ ₹500</button>
                                <button type="button" onclick="adjustIndustryRevenue(1000)" style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; font-size: 0.75rem; font-weight: 700; padding: 4px 8px; border-radius: 6px; cursor: pointer;">+ ₹1,000</button>
                                <button type="button" onclick="adjustIndustryRevenue(5000)" style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; font-size: 0.75rem; font-weight: 700; padding: 4px 8px; border-radius: 6px; cursor: pointer;">+ ₹5,000</button>
                                <button type="button" onclick="adjustIndustryRevenue(10000)" style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; font-size: 0.75rem; font-weight: 700; padding: 4px 8px; border-radius: 6px; cursor: pointer;">+ ₹10,000</button>
                                <button type="button" onclick="adjustIndustryRevenue(50000)" style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; font-size: 0.75rem; font-weight: 700; padding: 4px 8px; border-radius: 6px; cursor: pointer;">+ ₹50,000</button>
                                <button type="button" onclick="adjustIndustryRevenue(-1000)" style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; font-size: 0.75rem; font-weight: 700; padding: 4px 8px; border-radius: 6px; cursor: pointer;">- ₹1,000</button>
                                <button type="button" onclick="adjustIndustryRevenue(-5000)" style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; font-size: 0.75rem; font-weight: 700; padding: 4px 8px; border-radius: 6px; cursor: pointer;">- ₹5,000</button>
                                <button type="button" onclick="resetToRealEarnings()" style="background: #eff6ff; border: 1px solid #bfdbfe; color: #1e40af; font-size: 0.75rem; font-weight: 700; padding: 4px 8px; border-radius: 6px; cursor: pointer;">Reset to Real Earnings</button>
                            </div>
                        </div>

                        <div style="margin-bottom: 1.2rem;">
                            <label style="display: block; font-size: 0.82rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                New Industry Revenue Amount (₹)
                            </label>
                            <div style="position: relative;">
                                <span style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); font-weight: 800; color: #05B396; font-size: 1.05rem;">₹</span>
                                <input type="number" 
                                       step="0.01" 
                                       min="0" 
                                       name="industry_revenue" 
                                       id="modalIndustryRevenueInput" 
                                       required 
                                       placeholder="0.00"
                                       style="width: 100%; box-sizing: border-box; padding: 0.75rem 1rem 0.75rem 2rem; border: 1.5px solid #cbd5e1; border-radius: 10px; font-size: 1.05rem; font-weight: 800; color: #0f172a; outline: none;">
                            </div>
                            <!-- Live Info Note -->
                            <div style="margin-top: 8px; background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 8px 12px; font-size: 0.78rem; color: #166534; line-height: 1.4;">
                                💡 <strong>How it works:</strong> Setting this will immediately update the user's Industry Revenue card. Any future commissions this affiliate earns will <strong>add on top of this amount</strong>.
                            </div>
                        </div>

                        <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 1.5rem;">
                            <button type="button" onclick="closeEditIndustryRevenueModal()" style="background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; padding: 0.65rem 1.1rem; border-radius: 8px; font-weight: 700; font-size: 0.88rem; cursor: pointer;">
                                Cancel
                            </button>
                            <button type="submit" style="background: #05B396; color: #ffffff; border: none; padding: 0.65rem 1.3rem; border-radius: 8px; font-weight: 800; font-size: 0.88rem; cursor: pointer; box-shadow: 0 4px 12px rgba(5, 179, 150, 0.35);">
                                Save Industry Revenue 🚀
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Super Admin: Assign Package & Free Activate Modal -->
            <div id="assignPackageModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.7); z-index: 9999; backdrop-filter: blur(5px); align-items: center; justify-content: center; padding: 1rem;">
                <div style="background: #ffffff; border-radius: 20px; max-width: 540px; width: 100%; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35); border: 1.5px solid #a7f3d0; overflow: hidden; animation: popIn 0.2s ease-out;">
                    <!-- Modal Header -->
                    <div style="background: linear-gradient(135deg, #00137a 0%, #05B396 100%); padding: 1.2rem 1.5rem; color: #ffffff; display: flex; justify-content: space-between; align-items: center;">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <div style="width: 38px; height: 38px; border-radius: 10px; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; font-size: 1.25rem;">
                                ⚡
                            </div>
                            <div>
                                <h3 style="margin: 0; font-size: 1.1rem; font-weight: 800; color: #ffffff; line-height: 1.2;">Assign Package / Free Activate</h3>
                                <div style="font-size: 0.78rem; color: #e2e8f0; margin-top: 2px;">Bina payment ke ID active karein &amp; package assign karein</div>
                            </div>
                        </div>
                        <button type="button" onclick="closeAssignPackageModal()" style="background: rgba(255,255,255,0.2); border: none; color: #ffffff; width: 32px; height: 32px; border-radius: 50%; cursor: pointer; font-size: 1.1rem; display: flex; align-items: center; justify-content: center; font-weight: 700; transition: background 0.15s ease;">&times;</button>
                    </div>

                    <!-- Modal Body Form -->
                    <form id="assignPackageForm" method="POST" action="" style="padding: 1.4rem 1.5rem; max-height: calc(85vh - 70px); overflow-y: auto;">
                        @csrf
                        
                        <!-- User Highlight Card -->
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 0.85rem 1rem; margin-bottom: 1.2rem; display: flex; align-items: center; justify-content: space-between; gap: 10px;">
                            <div>
                                <div style="font-size: 0.72rem; text-transform: uppercase; font-weight: 800; color: #64748b; letter-spacing: 0.5px;">Target User</div>
                                <div id="assignModalUserName" style="font-weight: 800; color: #0f172a; font-size: 0.95rem; margin-top: 2px;">User Name</div>
                                <div id="assignModalUserEmail" style="font-size: 0.8rem; color: #64748b;">user@example.com</div>
                            </div>
                            <div style="text-align: right;">
                                <div style="font-size: 0.72rem; text-transform: uppercase; font-weight: 800; color: #64748b; letter-spacing: 0.5px;">Current Status</div>
                                <div id="assignModalCurrentBadge" style="display: inline-block; margin-top: 2px; font-size: 0.75rem; font-weight: 800; padding: 2px 8px; border-radius: 6px; background: #fffbeb; color: #b45309;">
                                    Advance Package
                                </div>
                            </div>
                        </div>

                        <!-- 1. Select Package -->
                        <div style="margin-bottom: 1.1rem;">
                            <label style="display: block; font-size: 0.82rem; font-weight: 800; color: #1e293b; margin-bottom: 0.4rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                📦 Select Package to Assign <span style="color: #ef4444;">*</span>
                            </label>
                            <select name="package_name" id="assignModalPackageSelect" required style="width: 100%; box-sizing: border-box; padding: 0.75rem 1rem; border: 1.5px solid #cbd5e1; border-radius: 10px; font-size: 0.92rem; font-weight: 700; color: #0f172a; outline: none; background: #ffffff; cursor: pointer;">
                                @if(!empty($packages) && count($packages) > 0)
                                    @foreach($packages as $pkg)
                                        <option value="{{ $pkg['name'] }}">
                                            {{ $pkg['name'] }} (₹{{ number_format($pkg['price']) }}) &mdash; {{ $pkg['access_badge'] ?? ($pkg['total_courses_count'] ?? 0).' Courses' }}
                                        </option>
                                    @endforeach
                                @else
                                    <option value="Basic Package">Basic Package (₹599) &mdash; 3 Courses</option>
                                    <option value="Growth Package">Growth Package (₹1,199) &mdash; 6 Courses</option>
                                    <option value="Advance Package">Advance Package (₹2,399) &mdash; 10+ Courses</option>
                                    <option value="Premium Package">Premium Package (₹4,799) &mdash; 15+ Courses</option>
                                    <option value="Infinity Package">Infinity Package (₹9,599) &mdash; All 20+ Courses</option>
                                @endif
                            </select>
                            <div style="font-size: 0.75rem; color: #64748b; margin-top: 4px;">
                                User's active package will be updated immediately.
                            </div>
                        </div>

                        <!-- 2. Payment & Activation Status -->
                        <div style="margin-bottom: 1.1rem;">
                            <label style="display: block; font-size: 0.82rem; font-weight: 800; color: #1e293b; margin-bottom: 0.5rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                🟢 Payment &amp; Activation Mode <span style="color: #ef4444;">*</span>
                            </label>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                                <label style="display: flex; align-items: flex-start; gap: 8px; border: 1.5px solid #a7f3d0; background: #f0fdf4; padding: 0.75rem; border-radius: 10px; cursor: pointer;">
                                    <input type="radio" name="payment_status" value="paid" id="assignStatusPaid" checked style="margin-top: 3px; accent-color: #05B396;">
                                    <div>
                                        <div style="font-weight: 800; color: #166534; font-size: 0.86rem;">🟢 Free Active (Paid)</div>
                                        <div style="font-size: 0.72rem; color: #15803d; line-height: 1.3; margin-top: 2px;">
                                            Account active instantly. User can login immediately without payment.
                                        </div>
                                    </div>
                                </label>

                                <label style="display: flex; align-items: flex-start; gap: 8px; border: 1.5px solid #e2e8f0; background: #f8fafc; padding: 0.75rem; border-radius: 10px; cursor: pointer;">
                                    <input type="radio" name="payment_status" value="pending" id="assignStatusPending" style="margin-top: 3px; accent-color: #05B396;">
                                    <div>
                                        <div style="font-weight: 800; color: #475569; font-size: 0.86rem;">⏳ Keep Pending</div>
                                        <div style="font-size: 0.72rem; color: #64748b; line-height: 1.3; margin-top: 2px;">
                                            Assign package only. Login remains gated until payment.
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- 3. Course Access / Unlock Mode -->
                        <div style="margin-bottom: 1.1rem;">
                            <label style="display: block; font-size: 0.82rem; font-weight: 800; color: #1e293b; margin-bottom: 0.4rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                🎓 Course Access Unlock
                            </label>
                            <select name="unlock_courses" style="width: 100%; box-sizing: border-box; padding: 0.75rem 1rem; border: 1.5px solid #cbd5e1; border-radius: 10px; font-size: 0.9rem; font-weight: 600; color: #0f172a; outline: none; background: #ffffff;">
                                <option value="package_only" selected>🎓 Unlock all courses of selected package bundle (Recommended)</option>
                                <option value="all_courses">🌟 Unlock ALL platform courses (Full Access)</option>
                                <option value="none">🔒 Do not auto-unlock courses</option>
                            </select>
                        </div>

                        <!-- 4. Sponsor Commission Toggle -->
                        <div style="background: #fffbeb; border: 1px solid #fde68a; border-radius: 10px; padding: 0.75rem 0.9rem; margin-bottom: 1.1rem;">
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; margin: 0;">
                                <input type="checkbox" name="distribute_commission" value="1" style="accent-color: #05B396; width: 16px; height: 16px;">
                                <span style="font-weight: 700; color: #92400e; font-size: 0.84rem;">
                                    Sponsor ko affiliate commission credit karein
                                </span>
                            </label>
                            <div style="font-size: 0.73rem; color: #b45309; margin-top: 4px; padding-left: 24px; line-height: 1.3;">
                                Default unchecked: Bina payment ki free activation me sponsor wallet me fake money add nahi hoga jab tak aap explicitly check na karein.
                            </div>
                        </div>

                        <!-- 5. Admin Note / Remarks -->
                        <div style="margin-bottom: 1.2rem;">
                            <label style="display: block; font-size: 0.82rem; font-weight: 800; color: #1e293b; margin-bottom: 0.4rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                📝 Admin Remarks / Reason
                            </label>
                            <input type="text" 
                                   name="admin_note" 
                                   id="assignModalAdminNote" 
                                   placeholder="Reason (e.g. Free activation by Super Admin, Special Onboarding, VIP pass)" 
                                   value="Activated by Super Admin without payment"
                                   style="width: 100%; box-sizing: border-box; padding: 0.7rem 0.9rem; border: 1.5px solid #cbd5e1; border-radius: 10px; font-size: 0.88rem; outline: none;">
                        </div>

                        <!-- Modal Actions -->
                        <div style="display: flex; gap: 10px; justify-content: flex-end; padding-top: 0.8rem; border-top: 1px solid #e2e8f0;">
                            <button type="button" onclick="closeAssignPackageModal()" style="background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; padding: 0.7rem 1.2rem; border-radius: 8px; font-weight: 700; font-size: 0.88rem; cursor: pointer;">
                                Cancel
                            </button>
                            <button type="submit" style="background: linear-gradient(135deg, #05B396 0%, #00137a 100%); color: #ffffff; border: none; padding: 0.7rem 1.4rem; border-radius: 8px; font-weight: 800; font-size: 0.9rem; cursor: pointer; box-shadow: 0 4px 14px rgba(5, 179, 150, 0.4); display: inline-flex; align-items: center; gap: 6px;">
                                <span>⚡ Activate &amp; Assign Package</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </main>
    </div>
</div>

<script>
    function openPasswordResetModal(userId, userName) {
        const modal = document.getElementById('passwordResetModal');
        const form = document.getElementById('passwordResetForm');
        const nameSpan = document.getElementById('resetModalUserName');
        const input = document.getElementById('newPasswordInput');

        if (nameSpan) nameSpan.innerText = userName;
        if (form) form.action = "/admin/users/" + userId + "/reset-password";
        if (input) input.value = "Skill@" + Math.floor(1000 + Math.random() * 9000);

        if (modal) {
            modal.style.display = 'flex';
        }
    }

    function closePasswordResetModal() {
        const modal = document.getElementById('passwordResetModal');
        if (modal) modal.style.display = 'none';
    }

    let currentModalBaseRevenue = 0;
    let currentModalRealEarned = 0;

    function openEditIndustryRevenueModal(userId, userName, currentAmount, realEarned = 0) {
        const modal = document.getElementById('industryRevenueModal');
        const form = document.getElementById('industryRevenueForm');
        const nameSpan = document.getElementById('modalUserName');
        const input = document.getElementById('modalIndustryRevenueInput');
        const currentIndRevEl = document.getElementById('modalCurrentIndRev');
        const realEarnedEl = document.getElementById('modalRealEarned');

        currentModalBaseRevenue = parseFloat(currentAmount) || 0;
        currentModalRealEarned = parseFloat(realEarned) || 0;

        form.action = '{{ url("/admin/users") }}/' + userId + '/industry-revenue';
        nameSpan.textContent = userName;
        if (currentIndRevEl) {
            currentIndRevEl.textContent = '₹' + currentModalBaseRevenue.toLocaleString('en-IN', {minimumFractionDigits: 2});
        }
        if (realEarnedEl) {
            realEarnedEl.textContent = '₹' + currentModalRealEarned.toLocaleString('en-IN', {minimumFractionDigits: 2});
        }

        input.value = currentModalBaseRevenue.toFixed(2);

        modal.style.display = 'flex';
        setTimeout(() => input.focus(), 100);
    }

    function adjustIndustryRevenue(delta) {
        const input = document.getElementById('modalIndustryRevenueInput');
        let current = parseFloat(input.value) || 0;
        let updated = Math.max(0, current + delta);
        input.value = updated.toFixed(2);
    }

    function resetToRealEarnings() {
        const input = document.getElementById('modalIndustryRevenueInput');
        input.value = currentModalRealEarned.toFixed(2);
    }

    function closeEditIndustryRevenueModal() {
        const modal = document.getElementById('industryRevenueModal');
        modal.style.display = 'none';
    }

    function openAssignPackageModal(userId, userName, userEmail, currentPackage, currentStatus) {
        const modal = document.getElementById('assignPackageModal');
        const form = document.getElementById('assignPackageForm');
        const nameSpan = document.getElementById('assignModalUserName');
        const emailSpan = document.getElementById('assignModalUserEmail');
        const badgeDiv = document.getElementById('assignModalCurrentBadge');
        const pkgSelect = document.getElementById('assignModalPackageSelect');
        const statusPaidRadio = document.getElementById('assignStatusPaid');

        if (form) form.action = '{{ url("/admin/users") }}/' + userId + '/assign-package';
        if (nameSpan) nameSpan.textContent = userName;
        if (emailSpan) emailSpan.textContent = userEmail || 'No email';
        if (badgeDiv) {
            badgeDiv.textContent = (currentPackage || 'None') + ' • ' + (currentStatus || 'pending').toUpperCase();
            if (currentStatus === 'paid') {
                badgeDiv.style.background = '#f0fdf4';
                badgeDiv.style.color = '#166534';
            } else {
                badgeDiv.style.background = '#fffbeb';
                badgeDiv.style.color = '#b45309';
            }
        }

        // Set matching package option if exists
        if (pkgSelect && currentPackage) {
            let matched = false;
            for (let i = 0; i < pkgSelect.options.length; i++) {
                if (pkgSelect.options[i].value.toLowerCase() === currentPackage.toLowerCase()) {
                    pkgSelect.selectedIndex = i;
                    matched = true;
                    break;
                }
            }
            if (!matched) {
                // If currentPackage doesn't match an exact option, leave current or select default
            }
        }

        // Default to Free Active (Paid)
        if (statusPaidRadio) {
            statusPaidRadio.checked = true;
        }

        if (modal) {
            modal.style.display = 'flex';
        }
    }

    function closeAssignPackageModal() {
        const modal = document.getElementById('assignPackageModal');
        if (modal) {
            modal.style.display = 'none';
        }
    }

    @if((Auth::user()?->role ?? session('user.role')) === 'super_admin')
        function openEditEmailModal(userId, userName, currentEmail, currentPhone) {
            const modal = document.getElementById('editEmailModal');
            const form = document.getElementById('editEmailForm');
            const nameSpan = document.getElementById('editEmailModalUserName');
            const emailInput = document.getElementById('editEmailModalInput');
            const phoneInput = document.getElementById('editPhoneModalInput');

            if (form) form.action = '{{ url("/admin/users") }}/' + userId + '/update-email';
            if (nameSpan) nameSpan.textContent = userName;
            if (emailInput) emailInput.value = currentEmail || '';
            if (phoneInput) phoneInput.value = currentPhone || '';
            if (modal) modal.style.display = 'flex';
        }

        function closeEditEmailModal() {
            const modal = document.getElementById('editEmailModal');
            if (modal) modal.style.display = 'none';
        }
    @endif
</script>

@if((Auth::user()?->role ?? session('user.role')) === 'super_admin')
    <!-- Super Admin ONLY: Edit User Email ID Modal -->
    <div id="editEmailModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.65); z-index: 9999; align-items: center; justify-content: center; backdrop-filter: blur(4px); padding: 1rem;">
        <div style="background: #ffffff; border-radius: 18px; width: 100%; max-width: 440px; padding: 1.8rem; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); position: relative;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.2rem;">
                <div>
                    <span style="font-size: 0.72rem; font-weight: 800; color: #1d4ed8; text-transform: uppercase;">SUPER ADMIN ONLY</span>
                    <h3 style="margin: 0; font-size: 1.2rem; font-weight: 800; color: #0f172a;">Change Email ID</h3>
                </div>
                <button type="button" onclick="closeEditEmailModal()" style="background: none; border: none; font-size: 1.5rem; color: #94a3b8; cursor: pointer;">&times;</button>
            </div>

            <p style="font-size: 0.86rem; color: #64748b; margin: 0 0 1rem;">
                Account: <strong id="editEmailModalUserName" style="color: #0f172a;"></strong>
            </p>

            <form method="POST" id="editEmailForm" action="">
                @csrf
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; font-size: 0.82rem; font-weight: 800; color: #1e293b; margin-bottom: 0.4rem;">
                        Valid Email ID <span style="color: #ef4444;">*</span>
                    </label>
                    <input type="email" name="email" id="editEmailModalInput" required placeholder="valid@gmail.com" style="width: 100%; box-sizing: border-box; padding: 0.7rem 0.9rem; border: 1.5px solid #cbd5e1; border-radius: 10px; font-size: 0.92rem; outline: none;">
                </div>

                <div style="margin-bottom: 1.2rem;">
                    <label style="display: block; font-size: 0.82rem; font-weight: 800; color: #1e293b; margin-bottom: 0.4rem;">
                        Mobile Number (Optional)
                    </label>
                    <input type="tel" name="phone" id="editPhoneModalInput" placeholder="9876543210" style="width: 100%; box-sizing: border-box; padding: 0.7rem 0.9rem; border: 1.5px solid #cbd5e1; border-radius: 10px; font-size: 0.92rem; outline: none;">
                </div>

                <div style="display: flex; gap: 10px; justify-content: flex-end;">
                    <button type="button" onclick="closeEditEmailModal()" style="background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; padding: 0.65rem 1.2rem; border-radius: 8px; font-weight: 700; cursor: pointer;">Cancel</button>
                    <button type="submit" style="background: #1d4ed8; color: #ffffff; border: none; padding: 0.65rem 1.3rem; border-radius: 8px; font-weight: 800; cursor: pointer;">Save Valid Email</button>
                </div>
            </form>
        </div>
    </div>
@endif

@include('portal.styles')

@push('styles')
<style>
    .admin-stat-card {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 14px;
        padding: 1.1rem 1.3rem;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
    }
    .admin-stat-label {
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.6px;
        color: #64748b;
        margin-bottom: 0.35rem;
    }
    .admin-stat-val {
        font-size: 1.8rem;
        font-weight: 900;
        color: #0f172a;
        line-height: 1.1;
        margin-bottom: 0.25rem;
    }
    .admin-stat-sub {
        font-size: 0.78rem;
        color: #94a3b8;
        font-weight: 500;
    }
    .admin-filter-pill {
        display: inline-block;
        padding: 0.45rem 0.95rem;
        border-radius: 20px;
        background: #f1f5f9;
        color: #475569;
        font-size: 0.82rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .admin-filter-pill:hover {
        background: #e2e8f0;
        color: #0f172a;
    }
    .admin-filter-pill.active {
        background: #05B396;
        color: #ffffff;
    }
    .btn-action-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 0.74rem;
        font-weight: 700;
        padding: 4px 9px;
        border-radius: 6px;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.15s ease;
        white-space: nowrap;
    }
    .btn-action-pill:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    .btn-impersonate-action {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #0284c7;
        color: #ffffff;
        font-size: 0.74rem;
        font-weight: 700;
        padding: 4px 9px;
        border-radius: 6px;
        text-decoration: none;
        box-shadow: 0 1px 4px rgba(2, 132, 199, 0.25);
        transition: all 0.2s ease;
        white-space: nowrap;
    }
    .btn-impersonate-action:hover {
        background: #0369a1;
        color: #ffffff;
        transform: translateY(-1px);
    }
    .btn-delete-user-action {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fecaca;
        font-size: 0.74rem;
        font-weight: 700;
        padding: 4px 8px;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.2s ease;
        white-space: nowrap;
    }
    .btn-delete-user-action:hover {
        background: #dc2626;
        color: #ffffff;
        border-color: #dc2626;
        transform: translateY(-1px);
    }
</style>
@endpush
@endsection
