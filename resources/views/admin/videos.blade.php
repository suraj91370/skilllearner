@extends('layouts.app')

@section('title', 'Video Option & Show/Hide Management — SkillLearner Super Admin')

@section('content')
<div class="student-portal-wrapper">
    <!-- Top Mobile Quick Tab Slider -->
    @include('portal.mobile-nav', ['active' => 'admin-videos'])

    <!-- Main Portal Grid -->
    <div class="portal-main-grid">
        <!-- Left Sidebar Card -->
        @include('portal.sidebar', ['active' => 'admin-videos'])

        <!-- Right Content Area -->
        <main class="portal-content-area">
            <!-- Header & Action Row -->
            <div class="portal-greeting-row" style="margin-bottom: 1.5rem; display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 1rem;">
                <div>
                    <div style="display: inline-flex; align-items: center; gap: 6px; background: rgba(124, 58, 237, 0.12); color: #7c3aed; font-size: 0.75rem; font-weight: 800; padding: 3px 10px; border-radius: 20px; margin-bottom: 0.4rem;">
                        👑 SUPER ADMIN EXCLUSIVE ACCESS
                    </div>
                    <h2 class="welcome-heading" style="font-size: clamp(1.2rem, 4.5vw, 1.6rem); word-break: break-word; overflow-wrap: anywhere; margin-bottom: 0.25rem;">
                        🎥 Video Option &amp; Show/Hide Control
                    </h2>
                    <p style="font-size: 0.9rem; color: #64748b; margin: 0;">
                        Manage masterclass videos, add new training links, and control visibility (Show / Hide) for regular users.
                    </p>
                </div>
                <button type="button" onclick="openAddVideoModal()" style="background: linear-gradient(135deg, #7c3aed 0%, #4f46e5 100%); color: #ffffff; border: none; padding: 0.75rem 1.4rem; border-radius: 10px; font-weight: 800; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 16px rgba(124, 58, 237, 0.35); font-size: 0.92rem; transition: transform 0.15s ease;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                    <span>Add New Video</span>
                </button>
            </div>

            <!-- Flash Notifications -->
            @if(session('success'))
                <div id="flashSuccess" style="background: #f0fdf4; border-left: 4px solid #05B396; color: #166534; padding: 0.85rem 1.1rem; border-radius: 8px; margin-bottom: 1.5rem; font-size: 0.92rem; font-weight: 600;">
                    ✅ {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div style="background: #fef2f2; border-left: 4px solid #ef4444; color: #991b1b; padding: 0.85rem 1.1rem; border-radius: 8px; margin-bottom: 1.5rem; font-size: 0.92rem; font-weight: 600;">
                    ⚠️ {{ session('error') }}
                </div>
            @endif

            <!-- Live Status Toast for AJAX -->
            <div id="liveToast" style="display: none; position: fixed; top: 24px; right: 24px; z-index: 9999; background: #0f172a; color: #ffffff; padding: 1rem 1.4rem; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); font-weight: 700; font-size: 0.9rem; align-items: center; gap: 10px; border-left: 4px solid #05B396; transition: opacity 0.3s ease;">
                <span id="toastIcon">✅</span>
                <span id="toastMsg">Visibility updated successfully.</span>
            </div>

            <!-- Stat Cards Grid -->
            <div class="admin-stats-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 1rem; margin-bottom: 1.8rem;">
                <!-- Total Videos -->
                <div class="admin-stat-card">
                    <div class="admin-stat-label">TOTAL VIDEOS IN SYSTEM</div>
                    <div class="admin-stat-val">{{ $counts['total'] }}</div>
                    <div class="admin-stat-sub">Across all video categories</div>
                </div>

                <!-- Visible Videos -->
                <div class="admin-stat-card" style="border-top: 3px solid #05B396;">
                    <div class="admin-stat-label" style="color: #05B396;">👁️ VISIBLE (SHOWN TO USERS)</div>
                    <div class="admin-stat-val" style="color: #05B396;">{{ $counts['visible'] }}</div>
                    <div class="admin-stat-sub">Students can access &amp; watch</div>
                </div>

                <!-- Hidden Videos -->
                <div class="admin-stat-card" style="border-top: 3px solid #f59e0b;">
                    <div class="admin-stat-label" style="color: #d97706;">🙈 HIDDEN FROM USERS</div>
                    <div class="admin-stat-val" style="color: #d97706;">{{ $counts['hidden'] }}</div>
                    <div class="admin-stat-sub">Invisible to regular student accounts</div>
                </div>
            </div>

            <!-- 🎬 Welcome Orientation Video Hero Banner ("Watch This First" Popup) -->
            <div style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #312e81 100%); border: 1.5px solid rgba(124, 58, 237, 0.4); border-radius: 18px; padding: 1.35rem 1.6rem; margin-bottom: 1.6rem; color: #ffffff; box-shadow: 0 10px 25px rgba(30, 27, 75, 0.25); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1.2rem;">
                <div style="display: flex; gap: 14px; align-items: center; min-width: 0; flex: 1;">
                    <div style="width: 52px; height: 52px; border-radius: 14px; background: rgba(124, 58, 237, 0.25); border: 1.5px solid rgba(167, 139, 250, 0.4); display: flex; align-items: center; justify-content: center; font-size: 1.8rem; flex-shrink: 0; box-shadow: 0 4px 12px rgba(124, 58, 237, 0.3);">
                        🎬
                    </div>
                    <div style="min-width: 0;">
                        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap; margin-bottom: 4px;">
                            <span style="font-size: 0.72rem; font-weight: 800; background: rgba(5, 179, 150, 0.25); color: #2dd4bf; border: 1px solid rgba(45, 212, 191, 0.4); padding: 2px 8px; border-radius: 20px; text-transform: uppercase; letter-spacing: 0.5px;">
                                STUDENT WELCOME POPUP
                            </span>
                            <span id="welcomeAutoStatusBadge">
                                @if(!empty($welcomeVideo['enabled']))
                                    <span style="font-size: 0.72rem; font-weight: 700; color: #34d399; display: inline-flex; align-items: center; gap: 4px;">
                                        <span style="width: 7px; height: 7px; border-radius: 50%; background: #34d399;"></span> Auto-Popup Active on Login
                                    </span>
                                @else
                                    <span style="font-size: 0.72rem; font-weight: 700; color: #94a3b8; display: inline-flex; align-items: center; gap: 4px;">
                                        <span style="width: 7px; height: 7px; border-radius: 50%; background: #94a3b8;"></span> Auto-Popup Disabled
                                    </span>
                                @endif
                            </span>
                        </div>
                        <h3 id="adminWelcomeBannerTitle" style="font-size: 1.15rem; font-weight: 800; margin: 0 0 3px; color: #ffffff; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            {{ $welcomeVideo['title'] ?? 'Welcome to SkillLearner! Watch This First' }}
                        </h3>
                        <p id="adminWelcomeBannerDesc" style="font-size: 0.82rem; color: #cbd5e1; margin: 0; line-height: 1.4; max-width: 620px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            {{ $welcomeVideo['description'] ?? 'Watch this introductory guide to navigate your courses and explore your student portal.' }}
                        </p>
                    </div>
                </div>
                
                <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
                    <!-- Preview Button (Opens real login video popup) -->
                    <button type="button" onclick="previewWelcomeVideoPopup()" style="background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.25); color: #ffffff; font-size: 0.84rem; font-weight: 700; padding: 8px 15px; border-radius: 8px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: background 0.2s;" title="Preview the live popup as students see it">
                        <span>👁️ Preview Popup</span>
                    </button>

                    <!-- Edit Button (Opens Edit Welcome Video Modal Popup) -->
                    <button type="button" onclick="openEditWelcomeVideoModal()" style="background: #05B396; border: none; color: #ffffff; font-size: 0.84rem; font-weight: 700; padding: 8px 18px; border-radius: 8px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 4px 14px rgba(5, 179, 150, 0.4); transition: transform 0.15s;" title="Change Video URL, Title, and Description">
                        <span>✏️ Change Welcome Video</span>
                    </button>
                </div>
            </div>

            <!-- Filters & Search Toolbar -->
            <div style="background: #ffffff; border: 1.5px solid #e2e8f0; border-radius: 14px; padding: 1.2rem; margin-bottom: 1.5rem;">
                <form method="GET" action="{{ url('/admin/videos') }}" style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: center; justify-content: space-between;">
                    <!-- Filter Pills -->
                    <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
                        <a href="{{ url('/admin/videos') }}" class="admin-filter-pill {{ $currentFilter === 'all' && ($currentPackageFilter ?? 'all') === 'all' ? 'active' : '' }}">
                            All Videos ({{ $counts['total'] }})
                        </a>
                        <a href="{{ url('/admin/videos?filter=visible') }}" class="admin-filter-pill {{ $currentFilter === 'visible' ? 'active' : '' }}" style="{{ $currentFilter === 'visible' ? 'background: #05B396; border-color: #05B396;' : '' }}">
                            👁️ Visible Only ({{ $counts['visible'] }})
                        </a>
                        <a href="{{ url('/admin/videos?filter=hidden') }}" class="admin-filter-pill {{ $currentFilter === 'hidden' ? 'active' : '' }}" style="{{ $currentFilter === 'hidden' ? 'background: #f59e0b; border-color: #f59e0b;' : '' }}">
                            🙈 Hidden Only ({{ $counts['hidden'] }})
                        </a>

                        <!-- Package Filter Dropdown -->
                        @if(!empty($packages) && $packages->isNotEmpty())
                            <select onchange="window.location.href = this.value" style="padding: 0.45rem 0.8rem; border-radius: 20px; font-size: 0.82rem; font-weight: 700; border: 1.5px solid #cbd5e1; background: #ffffff; color: #334155; cursor: pointer; outline: none;">
                                <option value="{{ url('/admin/videos?filter=' . $currentFilter) }}" {{ ($currentPackageFilter ?? 'all') === 'all' ? 'selected' : '' }}>
                                    📦 Filter by Package (All)
                                </option>
                                <option value="{{ url('/admin/videos?filter=' . $currentFilter . '&package=universal') }}" {{ ($currentPackageFilter ?? '') === 'universal' ? 'selected' : '' }}>
                                    🌐 Universal (All Packages)
                                </option>
                                @foreach($packages as $pkg)
                                    <option value="{{ url('/admin/videos?filter=' . $currentFilter . '&package=' . $pkg->id . (($currentModuleFilter ?? 'all') !== 'all' ? '&module=' . urlencode($currentModuleFilter) : '')) }}" {{ ($currentPackageFilter ?? '') == $pkg->id ? 'selected' : '' }}>
                                        📦 {{ $pkg->name }}
                                    </option>
                                @endforeach
                            </select>
                        @endif

                        <!-- Module Filter Dropdown -->
                        @if(!empty($modules) && $modules->isNotEmpty())
                            <select onchange="window.location.href = this.value" style="padding: 0.45rem 0.8rem; border-radius: 20px; font-size: 0.82rem; font-weight: 700; border: 1.5px solid #cbd5e1; background: #ffffff; color: #334155; cursor: pointer; outline: none;">
                                <option value="{{ url('/admin/videos?filter=' . $currentFilter . '&package=' . ($currentPackageFilter ?? 'all')) }}" {{ ($currentModuleFilter ?? 'all') === 'all' ? 'selected' : '' }}>
                                    📂 Filter by Module (All)
                                </option>
                                @foreach($modules as $mName)
                                    <option value="{{ url('/admin/videos?filter=' . $currentFilter . '&package=' . ($currentPackageFilter ?? 'all') . '&module=' . urlencode($mName)) }}" {{ ($currentModuleFilter ?? '') === $mName ? 'selected' : '' }}>
                                        📂 {{ $mName }}
                                    </option>
                                @endforeach
                            </select>
                        @endif
                    </div>

                    <!-- Search Input -->
                    <div style="display: flex; gap: 8px; flex: 1; max-width: 340px;">
                        <input type="text" name="search" value="{{ $search }}" placeholder="Search title, category, description..." style="width: 100%; padding: 0.55rem 0.9rem; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; outline: none;">
                        <button type="submit" style="background: #7c3aed; color: #fff; border: none; padding: 0.55rem 1rem; border-radius: 8px; font-weight: 700; cursor: pointer; font-size: 0.88rem;">Search</button>
                    </div>
                </form>
            </div>

            <!-- Video Management Table Card -->
            <div style="background: #ffffff; border: 1.5px solid #e2e8f0; border-radius: 18px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03); overflow: hidden;">
                <div style="padding: 1.2rem 1.6rem; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.8rem;">
                    <div>
                        <h3 style="font-size: 1.15rem; font-weight: 800; color: #0f172a; margin: 0;">
                            Platform Videos ({{ count($videos) }})
                        </h3>
                        <span style="font-size: 0.8rem; color: #64748b;">
                            Use the <strong>Show / Hide switch</strong> in each row to immediately enable or disable user visibility.
                        </span>
                    </div>
                    <a href="{{ url('/videos') }}" target="_blank" style="font-size: 0.82rem; font-weight: 700; color: #05B396; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; padding: 4px 10px; background: rgba(5,179,150,0.08); border-radius: 6px;">
                        <span>View User Page ↗</span>
                    </a>
                </div>

                @if($videos->isEmpty())
                    <div style="padding: 3.5rem 1.5rem; text-align: center;">
                        <div style="font-size: 2.8rem; margin-bottom: 0.6rem;">🎬</div>
                        <h4 style="font-size: 1.1rem; font-weight: 800; color: #0f172a; margin-bottom: 0.3rem;">No Videos Found</h4>
                        <p style="font-size: 0.88rem; color: #64748b; margin-bottom: 1.2rem;">No video entries match your current filter criteria.</p>
                        <button type="button" onclick="openAddVideoModal()" style="background: #7c3aed; color: #ffffff; border: none; padding: 0.6rem 1.2rem; border-radius: 8px; font-weight: 700; cursor: pointer; font-size: 0.88rem;">
                            + Add First Video
                        </button>
                    </div>
                @else
                    <!-- Desktop Table View (Hidden on mobile < 768px) -->
                    <div class="admin-videos-desktop-table" style="overflow-x: auto;">
                        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.88rem;">
                            <thead>
                                <tr style="background: #f8fafc; border-bottom: 1.5px solid #e2e8f0; color: #475569; font-size: 0.76rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                    <th style="padding: 0.85rem 1.4rem;">Video Details</th>
                                    <th style="padding: 0.85rem 1rem;">Category &amp; Meta</th>
                                    <th style="padding: 0.85rem 1rem;">Package Access</th>
                                    <th style="padding: 0.85rem 1rem;">User Visibility (Show / Hide)</th>
                                    <th style="padding: 0.85rem 1rem;">Views</th>
                                    <th style="padding: 0.85rem 1.4rem; text-align: right;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($videos as $v)
                                    <tr id="video-row-{{ $v->id }}" style="border-bottom: 1px solid #f1f5f9; transition: background 0.15s;" onmouseover="this.style.background='#fbfcfe'" onmouseout="this.style.background='transparent'">
                                        <!-- Video Thumbnail & Title -->
                                        <td style="padding: 1rem 1.4rem;">
                                            <div style="display: flex; gap: 12px; align-items: center;">
                                                <div style="position: relative; width: 88px; height: 52px; border-radius: 8px; overflow: hidden; background: #000; flex-shrink: 0; box-shadow: 0 2px 8px rgba(0,0,0,0.1); cursor: pointer;" title="Click to change video thumbnail" onclick="openVideoThumbnailModal({{ $v->id }}, '{{ addslashes($v->title) }}', '{{ $v->thumbnail_image }}')">
                                                    <img src="{{ $v->thumbnail_image }}" alt="{{ $v->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                                                    <button type="button" onclick="event.stopPropagation(); previewVideo('{{ addslashes($v->title) }}', '{{ $v->embed_url }}', {{ $v->is_iframe ? 'true' : 'false' }})" style="position: absolute; inset: 0; margin: auto; width: 26px; height: 26px; border-radius: 50%; background: rgba(0,0,0,0.65); border: none; color: #fff; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: transform 0.15s;" title="Preview Video">
                                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><polygon points="6,3 20,12 6,21"></polygon></svg>
                                                    </button>
                                                </div>
                                                <div>
                                                    <div style="font-weight: 800; color: #0f172a; font-size: 0.95rem; margin-bottom: 2px;">
                                                        {{ $v->title }}
                                                    </div>
                                                    <div style="font-size: 0.78rem; color: #64748b; line-height: 1.35; max-width: 320px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                                        {{ $v->description ?: 'No description provided.' }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Category & Duration -->
                                        <td style="padding: 1rem 1rem;">
                                            <div style="display: flex; flex-direction: column; gap: 4px; align-items: flex-start;">
                                                <span style="background: rgba(124, 58, 237, 0.08); color: #7c3aed; font-size: 0.74rem; font-weight: 800; padding: 2px 8px; border-radius: 4px;">
                                                    {{ $v->category }}
                                                </span>
                                                <!-- Module & Sub-Module Badge -->
                                                <div style="display: inline-flex; align-items: center; gap: 4px; background: rgba(79, 70, 229, 0.08); border: 1px solid rgba(79, 70, 229, 0.2); color: #4338ca; font-size: 0.72rem; font-weight: 800; padding: 2px 7px; border-radius: 5px;">
                                                    <span>📂 {{ $v->module_name ?: 'General Module' }}</span>
                                                    <span style="color: #94a3b8;">❯</span>
                                                    <span>📁 {{ $v->sub_module_name ?: 'Main Lessons' }}</span>
                                                </div>
                                                <div style="display: flex; align-items: center; gap: 6px; font-size: 0.75rem; color: #64748b;">
                                                    <span>⏱️ {{ $v->duration ?: 'Self-Paced' }}</span>
                                                    @if($v->badge)
                                                        <span>•</span>
                                                        <span style="color: #05B396; font-weight: 700;">{{ $v->badge }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Target Package Access -->
                                        <td style="padding: 1rem 1rem;">
                                            @if($v->package)
                                                <span style="display: inline-flex; align-items: center; gap: 5px; background: rgba(14, 165, 233, 0.1); color: #0284c7; font-weight: 800; font-size: 0.78rem; padding: 3px 9px; border-radius: 6px; border: 1px solid rgba(14, 165, 233, 0.25);">
                                                    <span>📦</span> {{ $v->package->name }}
                                                </span>
                                                <div style="font-size: 0.72rem; color: #64748b; margin-top: 3px;">₹{{ number_format($v->package->price) }}+ Tiers</div>
                                            @else
                                                <span style="display: inline-flex; align-items: center; gap: 5px; background: #f1f5f9; color: #475569; font-weight: 700; font-size: 0.78rem; padding: 3px 9px; border-radius: 6px;">
                                                    <span>🌐</span> All Packages
                                                </span>
                                            @endif
                                        </td>

                                        <!-- Interactive Show / Hide Toggle Control -->
                                        <td style="padding: 1rem 1rem;">
                                            <div style="display: flex; align-items: center; gap: 10px;">
                                                <!-- The Toggle Button -->
                                                <button type="button" 
                                                        onclick="toggleVideoVisibility({{ $v->id }})" 
                                                        id="toggle-btn-{{ $v->id }}"
                                                        class="video-toggle-switch {{ $v->is_visible ? 'on' : 'off' }}"
                                                        style="position: relative; width: 48px; height: 26px; border-radius: 20px; border: none; cursor: pointer; transition: background-color 0.25s ease; background-color: {{ $v->is_visible ? '#05B396' : '#cbd5e1' }}; padding: 2px;"
                                                        title="Click to toggle Show/Hide">
                                                    <span id="toggle-knob-{{ $v->id }}" style="position: absolute; top: 3px; left: {{ $v->is_visible ? '25px' : '3px' }}; width: 20px; height: 20px; border-radius: 50%; background: #ffffff; box-shadow: 0 1px 3px rgba(0,0,0,0.3); transition: left 0.25s ease;"></span>
                                                </button>

                                                <!-- Status Badge Text -->
                                                <div id="status-badge-{{ $v->id }}">
                                                    @if($v->is_visible)
                                                        <span style="display: inline-flex; align-items: center; gap: 4px; background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; padding: 3px 9px; border-radius: 20px; font-size: 0.75rem; font-weight: 800;">
                                                            <span style="width: 6px; height: 6px; border-radius: 50%; background: #059669;"></span>
                                                            👁️ Shown
                                                        </span>
                                                    @else
                                                        <span style="display: inline-flex; align-items: center; gap: 4px; background: #fef3c7; color: #b45309; border: 1px solid #fde68a; padding: 3px 9px; border-radius: 20px; font-size: 0.75rem; font-weight: 800;">
                                                            <span style="width: 6px; height: 6px; border-radius: 50%; background: #b45309;"></span>
                                                            🙈 Hidden
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Views Count -->
                                        <td style="padding: 1rem 1rem; color: #475569; font-weight: 700;">
                                            {{ number_format($v->views_count) }}
                                        </td>

                                        <!-- Actions -->
                                        <td style="padding: 1rem 1.4rem; text-align: right;">
                                            <div style="display: inline-flex; align-items: center; gap: 6px; flex-wrap: wrap; justify-content: flex-end;">
                                                <!-- Change Thumbnail Button -->
                                                <button type="button" onclick="openVideoThumbnailModal({{ $v->id }}, '{{ addslashes($v->title) }}', '{{ $v->thumbnail_image }}')" style="background: rgba(24, 119, 242, 0.1); border: 1.5px solid #1877f2; color: #1877f2; padding: 5px 9px; border-radius: 6px; cursor: pointer; font-size: 0.78rem; font-weight: 700;" title="Change Video Thumbnail">
                                                    🖼️ Change Thumbnail
                                                </button>

                                                <!-- Preview Button -->
                                                <button type="button" onclick="previewVideo('{{ addslashes($v->title) }}', '{{ $v->embed_url }}', {{ $v->is_iframe ? 'true' : 'false' }})" style="background: #f1f5f9; border: 1px solid #cbd5e1; color: #334155; padding: 5px 9px; border-radius: 6px; cursor: pointer; font-size: 0.78rem; font-weight: 700;" title="Watch Video Preview">
                                                    👁️ Preview
                                                </button>

                                                <!-- Edit Button -->
                                                <button type="button" onclick="openEditVideoModal({{ json_encode($v) }})" style="background: rgba(124,58,237,0.1); border: 1px solid rgba(124,58,237,0.3); color: #7c3aed; padding: 5px 9px; border-radius: 6px; cursor: pointer; font-size: 0.78rem; font-weight: 700;" title="Edit Video">
                                                    ✏️ Edit
                                                </button>

                                                <!-- Delete Button -->
                                                <form method="POST" action="{{ url('/admin/videos/'.$v->id) }}" onsubmit="return confirm('Are you sure you want to delete this video?')" style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" style="background: #fff1f2; border: 1px solid #fecdd3; color: #e11d48; padding: 5px 9px; border-radius: 6px; cursor: pointer; font-size: 0.78rem; font-weight: 700;" title="Delete Video">
                                                        🗑️
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Mobile Cards View (Visible on mobile <= 768px, No Horizontal Scroll Needed) -->
                    <div class="admin-videos-mobile-list">
                        @foreach($videos as $v)
                            <div id="video-mcard-{{ $v->id }}" style="background: #ffffff; border: 1.5px solid {{ $v->is_visible ? '#e2e8f0' : '#fde68a' }}; border-radius: 14px; padding: 1.1rem; box-shadow: 0 2px 10px rgba(0,0,0,0.03); display: flex; flex-direction: column; gap: 0.85rem;">
                                <!-- Top Row: Thumb + Title -->
                                <div style="display: flex; gap: 12px; align-items: flex-start;">
                                    <div style="position: relative; width: 84px; height: 50px; border-radius: 8px; overflow: hidden; background: #000; flex-shrink: 0; box-shadow: 0 2px 6px rgba(0,0,0,0.15);" onclick="openVideoThumbnailModal({{ $v->id }}, '{{ addslashes($v->title) }}', '{{ $v->thumbnail_image }}')">
                                        <img src="{{ $v->thumbnail_image }}" alt="{{ $v->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                                        <button type="button" onclick="event.stopPropagation(); previewVideo('{{ addslashes($v->title) }}', '{{ $v->embed_url }}', {{ $v->is_iframe ? 'true' : 'false' }})" style="position: absolute; inset: 0; margin: auto; width: 26px; height: 26px; border-radius: 50%; background: rgba(0,0,0,0.7); border: none; color: #fff; display: flex; align-items: center; justify-content: center; cursor: pointer;" title="Preview Video">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><polygon points="6,3 20,12 6,21"></polygon></svg>
                                        </button>
                                    </div>
                                    <div style="flex: 1; min-width: 0;">
                                        <h4 style="margin: 0 0 3px; font-size: 0.95rem; font-weight: 800; color: #0f172a; line-height: 1.3;">
                                            {{ $v->title }}
                                        </h4>
                                        <!-- Module & Sub-Module Badge -->
                                        <div style="display: inline-flex; align-items: center; gap: 5px; background: linear-gradient(135deg, rgba(124,58,237,0.08), rgba(79,70,229,0.08)); border: 1px solid rgba(124,58,237,0.22); padding: 3px 8px; border-radius: 6px; font-size: 0.73rem; font-weight: 800; color: #4338ca; margin: 2px 0 5px;">
                                            <span>📂 {{ $v->module_name ?: 'General Module' }}</span>
                                            <span style="color: #94a3b8;">❯</span>
                                            <span>📁 {{ $v->sub_module_name ?: 'Main Lessons' }}</span>
                                        </div>
                                        <div style="font-size: 0.74rem; color: #64748b; display: flex; flex-wrap: wrap; gap: 6px; align-items: center;">
                                            <span style="background: rgba(124,58,237,0.1); color: #7c3aed; padding: 1px 6px; border-radius: 4px; font-weight: 700;">{{ $v->category }}</span>
                                            <span>•</span>
                                            <span>⏱️ {{ $v->duration ?: 'Self-Paced' }}</span>
                                            <span>•</span>
                                            @if($v->package)
                                                <span style="background: rgba(14, 165, 233, 0.1); color: #0284c7; font-weight: 800; padding: 1px 6px; border-radius: 4px;">📦 {{ $v->package->name }}</span>
                                            @else
                                                <span style="background: #f1f5f9; color: #475569; font-weight: 700; padding: 1px 6px; border-radius: 4px;">🌐 All Packages</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Visibility Toggle Strip -->
                                <div style="display: flex; justify-content: space-between; align-items: center; background: #f8fafc; padding: 8px 12px; border-radius: 10px;">
                                    <div id="video-m-status-badge-{{ $v->id }}">
                                        @if($v->is_visible)
                                            <span style="display: inline-flex; align-items: center; gap: 4px; background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; padding: 4px 9px; border-radius: 20px; font-size: 0.74rem; font-weight: 800;">
                                                <span style="width: 6px; height: 6px; border-radius: 50%; background: #059669;"></span>
                                                👁️ Shown to Users
                                            </span>
                                        @else
                                            <span style="display: inline-flex; align-items: center; gap: 4px; background: #fef3c7; color: #b45309; border: 1px solid #fde68a; padding: 4px 9px; border-radius: 20px; font-size: 0.74rem; font-weight: 800;">
                                                <span style="width: 6px; height: 6px; border-radius: 50%; background: #b45309;"></span>
                                                🙈 Hidden from Users
                                            </span>
                                        @endif
                                    </div>

                                    <!-- 1-Tap Toggle Button for Mobile -->
                                    <button type="button" 
                                            onclick="toggleVideoVisibility({{ $v->id }})" 
                                            id="video-m-toggle-btn-{{ $v->id }}"
                                            style="background: {{ $v->is_visible ? '#ecfdf5' : '#fef3c7' }}; color: {{ $v->is_visible ? '#059669' : '#b45309' }}; border: 1.5px solid {{ $v->is_visible ? '#a7f3d0' : '#fde68a' }}; padding: 6px 13px; border-radius: 8px; font-size: 0.78rem; font-weight: 800; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; min-height: 36px;">
                                        <span id="video-m-btn-text-{{ $v->id }}">{{ $v->is_visible ? 'Switch to Hide' : 'Switch to Show' }}</span>
                                    </button>
                                </div>

                                <!-- Action Buttons Row -->
                                <div style="display: flex; gap: 8px; justify-content: flex-end; padding-top: 0.4rem; border-top: 1px solid #f1f5f9; flex-wrap: wrap;">
                                    <button type="button" onclick="openVideoThumbnailModal({{ $v->id }}, '{{ addslashes($v->title) }}', '{{ $v->thumbnail_image }}')" style="flex: 1; background: rgba(24,119,242,0.1); border: 1.5px solid #1877f2; color: #1877f2; padding: 7px 10px; border-radius: 6px; cursor: pointer; font-size: 0.8rem; font-weight: 700; text-align: center;">
                                        🖼️ Thumbnail
                                    </button>
                                    <button type="button" onclick="previewVideo('{{ addslashes($v->title) }}', '{{ $v->embed_url }}', {{ $v->is_iframe ? 'true' : 'false' }})" style="flex: 1; background: #f1f5f9; border: 1px solid #cbd5e1; color: #334155; padding: 7px 10px; border-radius: 6px; cursor: pointer; font-size: 0.8rem; font-weight: 700; text-align: center;">
                                        👁️ Preview
                                    </button>
                                    <button type="button" onclick="openEditVideoModal({{ json_encode($v) }})" style="flex: 1; background: rgba(124,58,237,0.1); border: 1px solid rgba(124,58,237,0.3); color: #7c3aed; padding: 7px 10px; border-radius: 6px; cursor: pointer; font-size: 0.8rem; font-weight: 700; text-align: center;">
                                        ✏️ Edit
                                    </button>
                                    <form method="POST" action="{{ url('/admin/videos/'.$v->id) }}" onsubmit="return confirm('Are you sure you want to delete this video?')" style="margin: 0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="background: #fff1f2; border: 1px solid #fecdd3; color: #e11d48; padding: 7px 12px; border-radius: 6px; cursor: pointer; font-size: 0.8rem; font-weight: 700;">
                                            🗑️
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </main>
    </div>
</div>

<!-- Autocomplete Datalists for Modules & Sub-Modules -->
<datalist id="existingModulesList">
    @if(!empty($modules))
        @foreach($modules as $mOption)
            <option value="{{ $mOption }}"></option>
        @endforeach
    @endif
</datalist>
<datalist id="existingSubModulesList">
    @if(!empty($subModules))
        @foreach($subModules as $smOption)
            <option value="{{ $smOption }}"></option>
        @endforeach
    @endif
</datalist>

<!-- ============================================================== -->
<!-- 1. ADD VIDEO MODAL                                             -->
<!-- ============================================================== -->
<div id="addVideoModal" class="modal-backdrop" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.65); z-index: 9999; backdrop-filter: blur(4px); align-items: center; justify-content: center; padding: 1.5rem;">
    <div style="background: #ffffff; border-radius: 18px; max-width: 580px; width: 100%; max-height: 90vh; overflow-y: auto; padding: 2rem; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); position: relative;">
        <!-- Modal Header -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 1rem;">
            <div>
                <span style="font-size: 0.74rem; font-weight: 800; color: #7c3aed; text-transform: uppercase;">SUPER ADMIN OPTION</span>
                <h3 style="font-size: 1.3rem; font-weight: 800; color: #0f172a; margin: 0;">Add New Video</h3>
            </div>
            <button type="button" onclick="closeAddVideoModal()" style="background: none; border: none; font-size: 1.5rem; color: #94a3b8; cursor: pointer;">&times;</button>
        </div>

        <form method="POST" action="{{ url('/admin/videos') }}" enctype="multipart/form-data">
            @csrf
            
            <!-- Video Title -->
            <div style="margin-bottom: 1.2rem;">
                <label style="display: block; font-size: 0.86rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">
                    Video Title <span style="color: #e11d48;">*</span>
                </label>
                <input type="text" name="title" required placeholder="e.g. 06. Live Affiliate Closing Masterclass" class="clean-form-input">
            </div>

            <!-- Video URL -->
            <div style="margin-bottom: 1.2rem;">
                <label style="display: block; font-size: 0.86rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">
                    Video Stream / Embed URL <span style="color: #e11d48;">*</span>
                </label>
                <input type="url" name="video_url" required placeholder="https://... (MP4 direct link, YouTube URL, or Vimeo)" class="clean-form-input">
                <span style="font-size: 0.74rem; color: #64748b;">Supports direct MP4 links, YouTube (watch/shorts), or Vimeo links.</span>
            </div>

            <!-- Module & Sub-Module Hierarchy -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.2rem;">
                <div>
                    <label style="display: block; font-size: 0.86rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">
                        📂 Module Name
                    </label>
                    <input type="text" name="module_name" list="existingModulesList" placeholder="e.g. Module 1: Affiliate Mastery" class="clean-form-input">
                    <span style="font-size: 0.72rem; color: #64748b; display: block; margin-top: 3px;">Select existing or type a new module</span>
                </div>
                <div>
                    <label style="display: block; font-size: 0.86rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">
                        📁 Sub-Module Name
                    </label>
                    <input type="text" name="sub_module_name" list="existingSubModulesList" placeholder="e.g. 1.1 Profile Setup" class="clean-form-input">
                    <span style="font-size: 0.72rem; color: #64748b; display: block; margin-top: 3px;">Sub-unit inside this module</span>
                </div>
            </div>

            <!-- Category & Duration Grid -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.2rem;">
                <div>
                    <label style="display: block; font-size: 0.86rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">
                        Category
                    </label>
                    <select name="category" class="clean-form-input">
                        <option value="Affiliate Training">Affiliate Training</option>
                        <option value="Organic Growth">Organic Growth</option>
                        <option value="Video Editing & Reels">Video Editing &amp; Reels</option>
                        <option value="Sales Closing">Sales Closing</option>
                        <option value="Pro Masterclass">Pro Masterclass</option>
                        <option value="General Orientation">General Orientation</option>
                    </select>
                </div>
                <div>
                    <label style="display: block; font-size: 0.86rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">
                        Duration
                    </label>
                    <input type="text" name="duration" placeholder="e.g. 22m 15s" class="clean-form-input">
                </div>
            </div>

            <!-- Thumbnail File & URL + Badge -->
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1rem; margin-bottom: 1.2rem;">
                <div>
                    <label style="display: block; font-size: 0.86rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">
                        Upload Thumbnail Image (or Paste URL)
                    </label>
                    <input type="file" name="thumbnail_file" accept="image/*" class="clean-form-input" style="margin-bottom: 6px;">
                    <input type="url" name="thumbnail_url" placeholder="https://images.unsplash.com/..." class="clean-form-input">
                </div>
                <div>
                    <label style="display: block; font-size: 0.86rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">
                        Badge Label
                    </label>
                    <input type="text" name="badge" placeholder="e.g. New / Pro" class="clean-form-input">
                </div>
            </div>

            <!-- Target Package Access -->
            <div style="margin-bottom: 1.2rem;">
                <label style="display: block; font-size: 0.86rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">
                    Target Package Access <span style="color: #7c3aed;">★</span>
                </label>
                <select name="package_id" class="clean-form-input">
                    <option value="">🌐 Universal (All Packages Can Watch)</option>
                    @if(!empty($packages))
                        @foreach($packages as $pkg)
                            <option value="{{ $pkg->id }}">📦 {{ $pkg->name }} (₹{{ number_format($pkg->price) }}+ Tiers)</option>
                        @endforeach
                    @endif
                </select>
                <span style="font-size: 0.74rem; color: #64748b; display: block; margin-top: 4px;">
                    Users with this package and all higher tiers will automatically unlock this video. Lower packages won't have access.
                </span>
            </div>

            <!-- Description -->
            <div style="margin-bottom: 1.4rem;">
                <label style="display: block; font-size: 0.86rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">
                    Video Description
                </label>
                <textarea name="description" rows="3" placeholder="Brief synopsis of what users will learn in this video..." class="clean-form-input" style="resize: vertical;"></textarea>
            </div>

            <!-- Initial Visibility Toggle -->
            <div style="background: #f8fafc; border: 1.5px solid #e2e8f0; border-radius: 12px; padding: 1rem; margin-bottom: 1.6rem; display: flex; align-items: center; justify-content: space-between;">
                <div>
                    <div style="font-size: 0.9rem; font-weight: 800; color: #0f172a;">Show to Users Immediately?</div>
                    <div style="font-size: 0.78rem; color: #64748b;">If unchecked, video will be saved as <strong>Hidden</strong> and not visible to students.</div>
                </div>
                <label style="position: relative; display: inline-block; width: 44px; height: 24px; cursor: pointer;">
                    <input type="checkbox" name="is_visible" value="1" checked style="opacity: 0; width: 0; height: 0;" id="add_is_visible_checkbox">
                    <span style="position: absolute; cursor: pointer; inset: 0; background-color: #05B396; transition: .3s; border-radius: 24px;" id="add_toggle_slider"></span>
                </label>
            </div>

            <!-- Modal Action Buttons -->
            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" onclick="closeAddVideoModal()" style="background: #f1f5f9; border: none; padding: 0.75rem 1.4rem; border-radius: 8px; font-weight: 700; color: #475569; cursor: pointer;">
                    Cancel
                </button>
                <button type="submit" style="background: linear-gradient(135deg, #7c3aed 0%, #4f46e5 100%); color: #ffffff; border: none; padding: 0.75rem 1.6rem; border-radius: 8px; font-weight: 800; cursor: pointer; box-shadow: 0 4px 14px rgba(124, 58, 237, 0.35);">
                    Save &amp; Create Video ➔
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ============================================================== -->
<!-- 2. EDIT VIDEO MODAL                                            -->
<!-- ============================================================== -->
<div id="editVideoModal" class="modal-backdrop" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.65); z-index: 9999; backdrop-filter: blur(4px); align-items: center; justify-content: center; padding: 1.5rem;">
    <div style="background: #ffffff; border-radius: 18px; max-width: 580px; width: 100%; max-height: 90vh; overflow-y: auto; padding: 2rem; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); position: relative;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 1rem;">
            <div>
                <span style="font-size: 0.74rem; font-weight: 800; color: #7c3aed; text-transform: uppercase;">SUPER ADMIN OPTION</span>
                <h3 style="font-size: 1.3rem; font-weight: 800; color: #0f172a; margin: 0;">Edit Video</h3>
            </div>
            <button type="button" onclick="closeEditVideoModal()" style="background: none; border: none; font-size: 1.5rem; color: #94a3b8; cursor: pointer;">&times;</button>
        </div>

        <form id="editVideoForm" method="POST" action="" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div style="margin-bottom: 1.2rem;">
                <label style="display: block; font-size: 0.86rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">Video Title</label>
                <input type="text" id="edit_title" name="title" required class="clean-form-input">
            </div>

            <div style="margin-bottom: 1.2rem;">
                <label style="display: block; font-size: 0.86rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">Video Stream / Embed URL</label>
                <input type="url" id="edit_video_url" name="video_url" required class="clean-form-input">
            </div>

            <!-- Edit Module & Sub-Module Hierarchy -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.2rem;">
                <div>
                    <label style="display: block; font-size: 0.86rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">
                        📂 Module Name
                    </label>
                    <input type="text" id="edit_module_name" name="module_name" list="existingModulesList" placeholder="e.g. Module 1: Affiliate Mastery" class="clean-form-input">
                    <span style="font-size: 0.72rem; color: #64748b; display: block; margin-top: 3px;">Select existing or type a new module</span>
                </div>
                <div>
                    <label style="display: block; font-size: 0.86rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">
                        📁 Sub-Module Name
                    </label>
                    <input type="text" id="edit_sub_module_name" name="sub_module_name" list="existingSubModulesList" placeholder="e.g. 1.1 Profile Setup" class="clean-form-input">
                    <span style="font-size: 0.72rem; color: #64748b; display: block; margin-top: 3px;">Sub-unit inside this module</span>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.2rem;">
                <div>
                    <label style="display: block; font-size: 0.86rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">Category</label>
                    <input type="text" id="edit_category" name="category" class="clean-form-input">
                </div>
                <div>
                    <label style="display: block; font-size: 0.86rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">Duration</label>
                    <input type="text" id="edit_duration" name="duration" class="clean-form-input">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1rem; margin-bottom: 1.2rem;">
                <div>
                    <label style="display: block; font-size: 0.86rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">Change Thumbnail (File or URL)</label>
                    <input type="file" name="thumbnail_file" accept="image/*" class="clean-form-input" style="margin-bottom: 6px;">
                    <input type="text" id="edit_thumbnail_url" name="thumbnail_url" placeholder="Or paste image URL..." class="clean-form-input">
                </div>
                <div>
                    <label style="display: block; font-size: 0.86rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">Badge</label>
                    <input type="text" id="edit_badge" name="badge" class="clean-form-input">
                </div>
            </div>

            <!-- Edit Target Package Access -->
            <div style="margin-bottom: 1.2rem;">
                <label style="display: block; font-size: 0.86rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">
                    Target Package Access <span style="color: #7c3aed;">★</span>
                </label>
                <select id="edit_package_id" name="package_id" class="clean-form-input">
                    <option value="">🌐 Universal (All Packages Can Watch)</option>
                    @if(!empty($packages))
                        @foreach($packages as $pkg)
                            <option value="{{ $pkg->id }}">📦 {{ $pkg->name }} (₹{{ number_format($pkg->price) }}+ Tiers)</option>
                        @endforeach
                    @endif
                </select>
                <span style="font-size: 0.74rem; color: #64748b; display: block; margin-top: 4px;">
                    Users with this package and all higher tiers will automatically unlock this video. Lower packages won't have access.
                </span>
            </div>

            <div style="margin-bottom: 1.4rem;">
                <label style="display: block; font-size: 0.86rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">Description</label>
                <textarea id="edit_description" name="description" rows="3" class="clean-form-input" style="resize: vertical;"></textarea>
            </div>

            <!-- Edit Visibility Checkbox -->
            <div style="background: #f8fafc; border: 1.5px solid #e2e8f0; border-radius: 12px; padding: 1rem; margin-bottom: 1.6rem; display: flex; align-items: center; justify-content: space-between;">
                <div>
                    <div style="font-size: 0.9rem; font-weight: 800; color: #0f172a;">Show / Hide for Users</div>
                    <div style="font-size: 0.78rem; color: #64748b;">Turn ON to show on student portal, OFF to hide.</div>
                </div>
                <input type="checkbox" id="edit_is_visible" name="is_visible" value="1" style="width: 20px; height: 20px; accent-color: #05B396;">
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" onclick="closeEditVideoModal()" style="background: #f1f5f9; border: none; padding: 0.75rem 1.4rem; border-radius: 8px; font-weight: 700; color: #475569; cursor: pointer;">
                    Cancel
                </button>
                <button type="submit" style="background: #05B396; color: #ffffff; border: none; padding: 0.75rem 1.6rem; border-radius: 8px; font-weight: 800; cursor: pointer;">
                    Update Video ➔
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ============================================================== -->
<!-- 3. PREVIEW VIDEO MODAL                                         -->
<!-- ============================================================== -->
<div id="previewVideoModal" class="modal-backdrop" style="display: none; position: fixed; inset: 0; background: rgba(0, 0, 0, 0.85); z-index: 10000; backdrop-filter: blur(6px); align-items: center; justify-content: center; padding: 1.5rem;">
    <div style="background: #0f172a; border: 1px solid rgba(255,255,255,0.15); border-radius: 18px; max-width: 800px; width: 100%; padding: 1.5rem; box-shadow: 0 25px 50px rgba(0,0,0,0.5); position: relative;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
            <h4 id="previewModalTitle" style="color: #ffffff; font-size: 1.1rem; font-weight: 800; margin: 0;">Video Preview</h4>
            <button type="button" onclick="closePreviewModal()" style="background: none; border: none; color: #ffffff; font-size: 1.8rem; cursor: pointer;">&times;</button>
        </div>

        <div id="videoContainer" style="aspect-ratio: 16 / 9; background: #000; border-radius: 10px; overflow: hidden; display: flex; align-items: center; justify-content: center;">
            <!-- Injected dynamically via JS -->
        </div>
    </div>
</div>

<!-- ============================================================== -->
<!-- 4. EDIT WELCOME ORIENTATION VIDEO MODAL ("Watch This First")  -->
<!-- ============================================================== -->
<div id="editWelcomeVideoModal" class="modal-backdrop" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.65); z-index: 9999; backdrop-filter: blur(4px); align-items: center; justify-content: center; padding: 1.5rem;">
    <div style="background: #ffffff; border-radius: 18px; max-width: 580px; width: 100%; max-height: 90vh; overflow-y: auto; padding: 2rem; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); position: relative;">
        <!-- Modal Header -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 1rem;">
            <div>
                <span style="font-size: 0.74rem; font-weight: 800; color: #05B396; text-transform: uppercase;">ORIENTATION LOGIN POPUP</span>
                <h3 style="font-size: 1.3rem; font-weight: 800; color: #0f172a; margin: 2px 0 0;">Change "Watch This First" Welcome Video</h3>
            </div>
            <button type="button" onclick="closeEditWelcomeVideoModal()" style="background: none; border: none; font-size: 1.5rem; color: #94a3b8; cursor: pointer;">&times;</button>
        </div>

        <form method="POST" action="{{ url('/admin/videos/welcome-video') }}" id="welcomeVideoAdminForm" onsubmit="handleWelcomeVideoSubmit(event)">
            @csrf
            
            <!-- Video Title -->
            <div style="margin-bottom: 1.2rem;">
                <label style="display: block; font-size: 0.86rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">
                    Video Popup Title <span style="color: #e11d48;">*</span>
                </label>
                <input type="text" name="login_video_title" id="admin_welcome_title" required value="{{ $welcomeVideo['title'] ?? 'Welcome to SkillLearner! Watch This First' }}" placeholder="e.g. Welcome to SkillLearner! Watch This First" class="clean-form-input">
            </div>

            <!-- Video URL -->
            <div style="margin-bottom: 1.2rem;">
                <label style="display: block; font-size: 0.86rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">
                    Video Stream / YouTube URL <span style="color: #e11d48;">*</span>
                </label>
                <input type="url" name="login_video_url" id="admin_welcome_url" required value="{{ $welcomeVideo['url'] ?? '' }}" placeholder="https://www.youtube.com/watch?v=... or https://youtu.be/..." class="clean-form-input">
                <span style="font-size: 0.74rem; color: #64748b; display: block; margin-top: 4px;">
                    Supports YouTube (watch links, youtu.be, shorts), Vimeo, or direct MP4 stream URL.
                </span>
            </div>

            <!-- Description -->
            <div style="margin-bottom: 1.2rem;">
                <label style="display: block; font-size: 0.86rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">
                    Subtitle / Description
                </label>
                <textarea name="login_video_description" id="admin_welcome_desc" rows="3" placeholder="Brief orientation guide text shown in the popup header..." class="clean-form-input" style="resize: vertical;">{{ $welcomeVideo['description'] ?? '' }}</textarea>
            </div>

            <!-- Auto Popup Switch -->
            <div style="margin-bottom: 1.6rem; background: #f8fafc; border: 1.5px solid #e2e8f0; border-radius: 10px; padding: 0.9rem 1.2rem; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <div style="font-weight: 700; font-size: 0.88rem; color: #0f172a;">Automatic Popup on Student Login</div>
                    <div style="font-size: 0.76rem; color: #64748b;">Automatically show this video popup when students log into their portal.</div>
                </div>
                <label style="display: inline-flex; align-items: center; cursor: pointer; margin: 0;">
                    <input type="checkbox" name="login_video_enabled" id="admin_welcome_enabled" value="1" {{ !empty($welcomeVideo['enabled']) ? 'checked' : '' }} style="accent-color: #05B396; width: 20px; height: 20px; cursor: pointer;">
                </label>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" onclick="closeEditWelcomeVideoModal()" style="background: #f1f5f9; border: none; padding: 0.75rem 1.4rem; border-radius: 8px; font-weight: 700; color: #475569; cursor: pointer;">
                    Cancel
                </button>
                <button type="submit" id="welcomeVideoSubmitBtn" style="background: #05B396; color: #ffffff; border: none; padding: 0.75rem 1.6rem; border-radius: 8px; font-weight: 800; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                    <span>Save Welcome Video ➔</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ============================================================== -->
<!-- 5. UNIVERSAL CHANGE THUMBNAIL MODAL (COURSE & VIDEO)           -->
<!-- ============================================================== -->
<div id="universalThumbnailModal" class="modal-backdrop" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.65); z-index: 10000; backdrop-filter: blur(4px); align-items: center; justify-content: center; padding: 1.5rem;">
    <div style="background: #ffffff; border-radius: 18px; max-width: 520px; width: 100%; max-height: 90vh; overflow-y: auto; padding: 1.8rem; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.3); position: relative;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.2rem; border-bottom: 1px solid #e2e8f0; padding-bottom: 0.8rem;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <span style="font-size: 1.4rem;">🖼️</span>
                <div>
                    <h3 id="universalThumbModalHeading" style="margin: 0; font-size: 1.15rem; font-weight: 800; color: #0f172a;">Change Thumbnail</h3>
                    <div id="universalThumbTitleLabel" style="font-size: 0.8rem; color: #64748b;">Item Title</div>
                </div>
            </div>
            <button type="button" onclick="closeUniversalThumbnailModal()" style="background: none; border: none; font-size: 1.6rem; color: #94a3b8; cursor: pointer; line-height: 1;">&times;</button>
        </div>

        <form id="universalThumbnailForm" method="POST" enctype="multipart/form-data" action="">
            @csrf
            <div style="margin-bottom: 1.2rem;">
                <label style="display: block; font-size: 0.82rem; font-weight: 800; color: #334155; margin-bottom: 0.4rem;">
                    Thumbnail Preview (16:9)
                </label>
                <div style="width: 100%; aspect-ratio: 16 / 9; border-radius: 10px; overflow: hidden; background: #0f172a; border: 2px dashed #cbd5e1; display: flex; align-items: center; justify-content: center; position: relative;">
                    <img id="universalThumbPreviewImg" src="" alt="Thumbnail Preview" style="width: 100%; height: 100%; object-fit: cover; display: none;">
                    <div id="universalThumbPlaceholder" style="text-align: center; color: #94a3b8; padding: 1.5rem;">
                        <span style="font-size: 2.2rem; display: block; margin-bottom: 0.4rem;">📷</span>
                        <span style="font-size: 0.84rem; font-weight: 700;">No custom image selected yet</span>
                    </div>
                </div>
            </div>

            <div style="margin-bottom: 1.1rem;">
                <label style="display: block; font-size: 0.82rem; font-weight: 800; color: #334155; margin-bottom: 0.4rem;">
                    Option 1: Upload Image File from Device
                </label>
                <input type="file" name="thumbnail_file" id="universalThumbFileInput" accept="image/*" onchange="previewUniversalThumbFile(this)" style="width: 100%; padding: 0.55rem; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.84rem; background: #f8fafc; cursor: pointer; box-sizing: border-box;">
                <span style="font-size: 0.72rem; color: #64748b; display: block; margin-top: 3px;">PNG, JPG, WEBP, SVG up to 5MB.</span>
            </div>

            <div style="margin-bottom: 1.4rem;">
                <label style="display: block; font-size: 0.82rem; font-weight: 800; color: #334155; margin-bottom: 0.4rem;">
                    Option 2: Or Paste Direct Image URL
                </label>
                <input type="url" name="thumbnail_url" id="universalThumbUrlInput" placeholder="https://example.com/banner.jpg" oninput="previewUniversalThumbUrl(this.value)" style="width: 100%; padding: 0.6rem 0.9rem; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; outline: none; box-sizing: border-box;">
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" onclick="closeUniversalThumbnailModal()" style="background: #f1f5f9; border: none; padding: 0.65rem 1.2rem; border-radius: 8px; font-weight: 700; color: #475569; cursor: pointer;">
                    Cancel
                </button>
                <button type="submit" style="background: #1877f2; color: #ffffff; border: none; padding: 0.65rem 1.5rem; border-radius: 8px; font-weight: 800; cursor: pointer; box-shadow: 0 4px 12px rgba(24, 119, 242, 0.35);">
                    Save &amp; Update Thumbnail
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    .clean-form-input {
        width: 100%;
        padding: 0.65rem 0.9rem;
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.9rem;
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s;
        box-sizing: border-box;
    }
    .clean-form-input:focus {
        border-color: #7c3aed;
        box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.15);
    }
    .modal-backdrop.active {
        display: flex !important;
    }
    .admin-videos-desktop-table {
        display: block !important;
    }
    .admin-videos-mobile-list {
        display: none !important;
    }
    @media (max-width: 768px) {
        .admin-videos-desktop-table {
            display: none !important;
        }
        .admin-videos-mobile-list {
            display: flex !important;
            flex-direction: column;
            gap: 0.9rem;
            padding: 0.85rem;
        }
    }
    @media (max-width: 600px) {
        .admin-stats-grid {
            grid-template-columns: 1fr !important;
        }
    }
</style>

@push('scripts')
<script>
    // 1. AJAX Show / Hide Toggle Function
    function toggleVideoVisibility(videoId) {
        const btn = document.getElementById('toggle-btn-' + videoId);
        const knob = document.getElementById('toggle-knob-' + videoId);
        const badgeContainer = document.getElementById('status-badge-' + videoId);

        const mBtn = document.getElementById('video-m-toggle-btn-' + videoId);
        const mBtnText = document.getElementById('video-m-btn-text-' + videoId);
        const mBadge = document.getElementById('video-m-status-badge-' + videoId);
        const mCard = document.getElementById('video-mcard-' + videoId);

        // Optimistic UI feedback
        if (btn) { btn.style.opacity = '0.6'; btn.disabled = true; }
        if (mBtn) { mBtn.style.opacity = '0.6'; mBtn.disabled = true; }

        fetch('{{ url("/admin/videos") }}/' + videoId + '/toggle-visibility', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'Content-Type': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (btn) { btn.style.opacity = '1'; btn.disabled = false; }
            if (mBtn) { mBtn.style.opacity = '1'; mBtn.disabled = false; }

            if (data.success) {
                if (data.is_visible) {
                    if (btn && knob) {
                        btn.style.backgroundColor = '#05B396';
                        knob.style.left = '25px';
                    }
                    if (badgeContainer) {
                        badgeContainer.innerHTML = `
                            <span style="display: inline-flex; align-items: center; gap: 4px; background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; padding: 3px 9px; border-radius: 20px; font-size: 0.75rem; font-weight: 800;">
                                <span style="width: 6px; height: 6px; border-radius: 50%; background: #059669;"></span>
                                👁️ Shown
                            </span>`;
                    }
                    if (mBtn && mBtnText) {
                        mBtn.style.background = '#ecfdf5';
                        mBtn.style.color = '#059669';
                        mBtn.style.borderColor = '#a7f3d0';
                        mBtnText.innerText = 'Switch to Hide';
                    }
                    if (mBadge) {
                        mBadge.innerHTML = `
                            <span style="display: inline-flex; align-items: center; gap: 4px; background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; padding: 4px 9px; border-radius: 20px; font-size: 0.74rem; font-weight: 800;">
                                <span style="width: 6px; height: 6px; border-radius: 50%; background: #059669;"></span>
                                👁️ Shown to Users
                            </span>`;
                    }
                    if (mCard) {
                        mCard.style.borderColor = '#e2e8f0';
                    }
                } else {
                    if (btn && knob) {
                        btn.style.backgroundColor = '#cbd5e1';
                        knob.style.left = '3px';
                    }
                    if (badgeContainer) {
                        badgeContainer.innerHTML = `
                            <span style="display: inline-flex; align-items: center; gap: 4px; background: #fef3c7; color: #b45309; border: 1px solid #fde68a; padding: 3px 9px; border-radius: 20px; font-size: 0.75rem; font-weight: 800;">
                                <span style="width: 6px; height: 6px; border-radius: 50%; background: #b45309;"></span>
                                🙈 Hidden
                            </span>`;
                    }
                    if (mBtn && mBtnText) {
                        mBtn.style.background = '#fef3c7';
                        mBtn.style.color = '#b45309';
                        mBtn.style.borderColor = '#fde68a';
                        mBtnText.innerText = 'Switch to Show';
                    }
                    if (mBadge) {
                        mBadge.innerHTML = `
                            <span style="display: inline-flex; align-items: center; gap: 4px; background: #fef3c7; color: #b45309; border: 1px solid #fde68a; padding: 4px 9px; border-radius: 20px; font-size: 0.74rem; font-weight: 800;">
                                <span style="width: 6px; height: 6px; border-radius: 50%; background: #b45309;"></span>
                                🙈 Hidden from Users
                            </span>`;
                    }
                    if (mCard) {
                        mCard.style.borderColor = '#fde68a';
                    }
                }
                showLiveToast(data.message, '✅');
            } else {
                showLiveToast('Could not toggle visibility.', '⚠️');
            }
        })
        .catch(err => {
            if (btn) { btn.style.opacity = '1'; btn.disabled = false; }
            if (mBtn) { mBtn.style.opacity = '1'; mBtn.disabled = false; }
            showLiveToast('Network error while toggling video.', '❌');
            console.error(err);
        });
    }

    // Live Toast Feedback
    function showLiveToast(msg, icon) {
        const toast = document.getElementById('liveToast');
        document.getElementById('toastMsg').innerText = msg;
        document.getElementById('toastIcon').innerText = icon || '✅';
        toast.style.display = 'flex';
        toast.style.opacity = '1';
        setTimeout(() => {
            toast.style.opacity = '0';
            setTimeout(() => { toast.style.display = 'none'; }, 300);
        }, 3200);
    }

    // Modal Control: Add Video
    function openAddVideoModal() {
        document.getElementById('addVideoModal').classList.add('active');
    }
    function closeAddVideoModal() {
        document.getElementById('addVideoModal').classList.remove('active');
    }

    // Modal Control: Edit Video
    function openEditVideoModal(video) {
        const form = document.getElementById('editVideoForm');
        form.action = '{{ url("/admin/videos") }}/' + video.id;

        document.getElementById('edit_title').value = video.title || '';
        document.getElementById('edit_video_url').value = video.video_url || '';
        document.getElementById('edit_module_name').value = video.module_name || '';
        document.getElementById('edit_sub_module_name').value = video.sub_module_name || '';
        document.getElementById('edit_category').value = video.category || '';
        document.getElementById('edit_duration').value = video.duration || '';
        document.getElementById('edit_thumbnail_url').value = video.thumbnail_url || '';
        document.getElementById('edit_badge').value = video.badge || '';
        document.getElementById('edit_package_id').value = video.package_id || '';
        document.getElementById('edit_description').value = video.description || '';
        document.getElementById('edit_is_visible').checked = Boolean(video.is_visible);

        document.getElementById('editVideoModal').classList.add('active');
    }
    function closeEditVideoModal() {
        document.getElementById('editVideoModal').classList.remove('active');
    }

    // Modal Control: Preview Video
    function previewVideo(title, url, isIframe) {
        document.getElementById('previewModalTitle').innerText = title;
        const container = document.getElementById('videoContainer');
        if (isIframe) {
            container.innerHTML = `<iframe src="${url}" style="width: 100%; height: 100%; border: none;" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>`;
        } else {
            container.innerHTML = `<video controls autoplay style="width: 100%; height: 100%;"><source src="${url}" type="video/mp4">Your browser does not support video.</video>`;
        }
        document.getElementById('previewVideoModal').classList.add('active');
    }
    function closePreviewModal() {
        const container = document.getElementById('videoContainer');
        container.innerHTML = '';
        document.getElementById('previewVideoModal').classList.remove('active');
    }

    // Modal Control: Welcome Orientation Video Popup
    function openEditWelcomeVideoModal() {
        document.getElementById('editWelcomeVideoModal').classList.add('active');
    }
    function closeEditWelcomeVideoModal() {
        document.getElementById('editWelcomeVideoModal').classList.remove('active');
    }
    function previewWelcomeVideoPopup() {
        if (typeof window.openLoginVideoModal === 'function') {
            window.openLoginVideoModal();
        } else {
            alert('Welcome video popup player not found on page.');
        }
    }

    function handleWelcomeVideoSubmit(e) {
        e.preventDefault();
        const btn = document.getElementById('welcomeVideoSubmitBtn');
        const origText = btn ? btn.innerText : 'Save';
        if (btn) { btn.disabled = true; btn.innerText = 'Saving...'; }

        const title = document.getElementById('admin_welcome_title').value;
        const url = document.getElementById('admin_welcome_url').value;
        const desc = document.getElementById('admin_welcome_desc').value;
        const enabled = document.getElementById('admin_welcome_enabled').checked ? 1 : 0;

        fetch('{{ url("/admin/videos/welcome-video") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                login_video_title: title,
                login_video_url: url,
                login_video_description: desc,
                login_video_enabled: enabled
            })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success && data.data) {
                // Update hero card in real time
                const bannerTitle = document.getElementById('adminWelcomeBannerTitle');
                if (bannerTitle) bannerTitle.innerText = data.data.title;
                const bannerDesc = document.getElementById('adminWelcomeBannerDesc');
                if (bannerDesc) bannerDesc.innerText = data.data.description;

                const statusBadge = document.getElementById('welcomeAutoStatusBadge');
                if (statusBadge) {
                    if (data.data.enabled) {
                        statusBadge.innerHTML = '<span style="font-size: 0.72rem; font-weight: 700; color: #34d399; display: inline-flex; align-items: center; gap: 4px;"><span style="width: 7px; height: 7px; border-radius: 50%; background: #34d399;"></span> Auto-Popup Active on Login</span>';
                    } else {
                        statusBadge.innerHTML = '<span style="font-size: 0.72rem; font-weight: 700; color: #94a3b8; display: inline-flex; align-items: center; gap: 4px;"><span style="width: 7px; height: 7px; border-radius: 50%; background: #94a3b8;"></span> Auto-Popup Disabled</span>';
                    }
                }

                // Also update the global popup modal if present
                const iframe = document.getElementById('loginVideoIframe');
                if (iframe) {
                    iframe.setAttribute('data-embed-url', data.data.embed_url);
                }
                const modalTitle = document.getElementById('loginVideoModalTitle');
                if (modalTitle) modalTitle.innerText = data.data.title;
                const modalSub = document.querySelector('.login-video-subtitle');
                if (modalSub) modalSub.innerText = data.data.description;

                closeEditWelcomeVideoModal();
                alert('✅ Welcome video popup settings updated successfully!');
            } else {
                alert(data.message || 'Error updating welcome video.');
            }
        })
        .catch(err => {
            document.getElementById('welcomeVideoAdminForm').submit();
        })
        .finally(() => {
            if (btn) { btn.disabled = false; btn.innerText = origText; }
        });
    }

    // Close modals on clicking backdrop
    window.addEventListener('click', function(e) {
        if (e.target.classList.contains('modal-backdrop')) {
            e.target.classList.remove('active');
            const container = document.getElementById('videoContainer');
            if (container) container.innerHTML = '';
        }
    });

    // Universal Thumbnail Modal Controls (Course & Video)
    function openUniversalThumbnailModal(heading, itemTitle, actionUrl, currentThumbUrl) {
        document.getElementById('universalThumbModalHeading').innerText = heading;
        document.getElementById('universalThumbTitleLabel').innerText = itemTitle;
        document.getElementById('universalThumbnailForm').action = actionUrl;

        const previewImg = document.getElementById('universalThumbPreviewImg');
        const placeholder = document.getElementById('universalThumbPlaceholder');
        const fileInput = document.getElementById('universalThumbFileInput');
        const urlInput = document.getElementById('universalThumbUrlInput');

        fileInput.value = '';
        urlInput.value = currentThumbUrl || '';

        if (currentThumbUrl) {
            previewImg.src = currentThumbUrl;
            previewImg.style.display = 'block';
            placeholder.style.display = 'none';
        } else {
            previewImg.style.display = 'none';
            placeholder.style.display = 'block';
        }

        document.getElementById('universalThumbnailModal').classList.add('active');
    }

    function openVideoThumbnailModal(videoId, videoTitle, currentThumbUrl) {
        openUniversalThumbnailModal(
            'Change Video Thumbnail',
            videoTitle,
            '{{ url("/admin/videos") }}/' + videoId + '/thumbnail',
            currentThumbUrl
        );
    }

    function closeUniversalThumbnailModal() {
        document.getElementById('universalThumbnailModal').classList.remove('active');
    }

    function previewUniversalThumbFile(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.getElementById('universalThumbPreviewImg');
                img.src = e.target.result;
                img.style.display = 'block';
                document.getElementById('universalThumbPlaceholder').style.display = 'none';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function previewUniversalThumbUrl(val) {
        const trimmed = val.trim();
        const img = document.getElementById('universalThumbPreviewImg');
        const placeholder = document.getElementById('universalThumbPlaceholder');
        if (trimmed) {
            img.src = trimmed;
            img.style.display = 'block';
            placeholder.style.display = 'none';
        } else {
            img.style.display = 'none';
            placeholder.style.display = 'block';
        }
    }
</script>
@endpush
@endsection
