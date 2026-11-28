@extends('layouts.app')

@section('title', 'Qualification Contests & Poster Upload — SkillLearner Admin')

@section('content')
<div class="student-portal-wrapper">
    <!-- Top Mobile Quick Tab Slider -->
    @include('portal.mobile-nav', ['active' => 'admin-qualifications'])

    <!-- Main Portal Grid -->
    <div class="portal-main-grid">
        <!-- Left Sidebar Card -->
        @include('portal.sidebar', ['active' => 'admin-qualifications'])

        <!-- Right Content Area -->
        <main class="portal-content-area">
            <!-- Header & Action Row -->
            <div class="portal-greeting-row" style="margin-bottom: 1.5rem; display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 1rem;">
                <div>
                    <div style="display: inline-flex; align-items: center; gap: 6px; background: rgba(5, 179, 150, 0.12); color: #05B396; font-size: 0.75rem; font-weight: 800; padding: 3px 10px; border-radius: 20px; margin-bottom: 0.4rem;">
                        🏖️ TOUR QUALIFICATION &amp; RECOGNITION
                    </div>
                    <h2 class="welcome-heading" style="font-size: clamp(1.2rem, 4.5vw, 1.6rem); word-break: break-word; overflow-wrap: anywhere; margin-bottom: 0.25rem;">
                        Qualification Posters Management
                    </h2>
                    <p style="font-size: 0.9rem; color: #64748b; margin: 0;">
                        Upload promotional posters, set target criteria (commission or direct sales), and control which contest posters are visible to all users on /qualification.
                    </p>
                </div>
                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <a href="{{ route('portal.qualification') }}" target="_blank" style="background: #ffffff; color: #05B396; border: 1.5px solid #05B396; padding: 0.75rem 1.2rem; border-radius: 10px; font-weight: 800; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; font-size: 0.9rem; box-shadow: 0 2px 8px rgba(5,179,150,0.12);">
                        <span>👁️ View User Page</span>
                        <span>↗</span>
                    </a>
                    <button type="button" onclick="openAddModal()" style="background: linear-gradient(135deg, #05B396 0%, #04826d 100%); color: #ffffff; border: none; padding: 0.75rem 1.4rem; border-radius: 10px; font-weight: 800; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 16px rgba(5, 179, 150, 0.35); font-size: 0.92rem; transition: transform 0.15s ease;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                        <span>+ Upload Qualification Poster</span>
                    </button>
                </div>
            </div>

            <!-- Flash Notifications -->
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

            @if($errors->any())
                <div style="background: #fef2f2; border-left: 4px solid #ef4444; color: #991b1b; padding: 0.85rem 1.1rem; border-radius: 8px; margin-bottom: 1.5rem; font-size: 0.92rem;">
                    <strong>Validation errors:</strong>
                    <ul style="margin: 0.5rem 0 0 1.2rem; padding: 0;">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Stats Overview Cards -->
            <div class="admin-stats-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 1rem; margin-bottom: 1.8rem;">
                <div class="admin-stat-card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 1.2rem; box-shadow: 0 1px 3px rgba(0,0,0,0.03);">
                    <div style="font-size: 0.8rem; font-weight: 700; color: #64748b; text-transform: uppercase;">Total Contests</div>
                    <div style="font-size: 1.8rem; font-weight: 800; color: #0f172a; margin: 4px 0;">{{ $counts['total'] }}</div>
                    <div style="font-size: 0.8rem; color: #64748b;">Uploaded in system</div>
                </div>
                <div class="admin-stat-card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 1.2rem; box-shadow: 0 1px 3px rgba(0,0,0,0.03);">
                    <div style="font-size: 0.8rem; font-weight: 700; color: #05B396; text-transform: uppercase;">Active to Users</div>
                    <div style="font-size: 1.8rem; font-weight: 800; color: #05B396; margin: 4px 0;">{{ $counts['active'] }}</div>
                    <div style="font-size: 0.8rem; color: #64748b;">Live on /qualification</div>
                </div>
                <div class="admin-stat-card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 1.2rem; box-shadow: 0 1px 3px rgba(0,0,0,0.03);">
                    <div style="font-size: 0.8rem; font-weight: 700; color: #f59e0b; text-transform: uppercase;">Hidden / Inactive</div>
                    <div style="font-size: 1.8rem; font-weight: 800; color: #d97706; margin: 4px 0;">{{ $counts['hidden'] }}</div>
                    <div style="font-size: 0.8rem; color: #64748b;">Not visible to users</div>
                </div>
                <div class="admin-stat-card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 1.2rem; box-shadow: 0 1px 3px rgba(0,0,0,0.03);">
                    <div style="font-size: 0.8rem; font-weight: 700; color: #2563eb; text-transform: uppercase;">Poster Downloads</div>
                    <div style="font-size: 1.8rem; font-weight: 800; color: #2563eb; margin: 4px 0;">{{ $counts['downloads'] }}</div>
                    <div style="font-size: 0.8rem; color: #64748b;">Downloaded by affiliates</div>
                </div>
            </div>

            <!-- Filter Pills & Search Bar -->
            <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 1rem 1.2rem; margin-bottom: 1.5rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                    <a href="{{ route('admin.qualifications', ['status' => 'all', 'search' => request('search')]) }}" 
                       style="padding: 6px 14px; border-radius: 20px; font-size: 0.82rem; font-weight: 700; text-decoration: none; border: 1.5px solid {{ $statusFilter === 'all' ? '#0f172a' : '#e2e8f0' }}; background: {{ $statusFilter === 'all' ? '#0f172a' : '#ffffff' }}; color: {{ $statusFilter === 'all' ? '#ffffff' : '#475569' }};">
                        All ({{ $counts['total'] }})
                    </a>
                    <a href="{{ route('admin.qualifications', ['status' => 'active', 'search' => request('search')]) }}" 
                       style="padding: 6px 14px; border-radius: 20px; font-size: 0.82rem; font-weight: 700; text-decoration: none; border: 1.5px solid {{ $statusFilter === 'active' ? '#05B396' : '#e2e8f0' }}; background: {{ $statusFilter === 'active' ? '#05B396' : '#ffffff' }}; color: {{ $statusFilter === 'active' ? '#ffffff' : '#475569' }};">
                        Active ({{ $counts['active'] }})
                    </a>
                    <a href="{{ route('admin.qualifications', ['status' => 'hidden', 'search' => request('search')]) }}" 
                       style="padding: 6px 14px; border-radius: 20px; font-size: 0.82rem; font-weight: 700; text-decoration: none; border: 1.5px solid {{ $statusFilter === 'hidden' ? '#f59e0b' : '#e2e8f0' }}; background: {{ $statusFilter === 'hidden' ? '#f59e0b' : '#ffffff' }}; color: {{ $statusFilter === 'hidden' ? '#ffffff' : '#475569' }};">
                        Hidden ({{ $counts['hidden'] }})
                    </a>
                </div>

                <form method="GET" action="{{ route('admin.qualifications') }}" style="display: flex; gap: 6px; flex: 1; max-width: 340px;">
                    <input type="hidden" name="status" value="{{ $statusFilter }}">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by title, badge, rewards..." style="width: 100%; padding: 0.45rem 0.8rem; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem;">
                    <button type="submit" style="background: #0f172a; color: #ffffff; border: none; padding: 0.45rem 0.9rem; border-radius: 8px; font-size: 0.85rem; font-weight: 700; cursor: pointer;">
                        Search
                    </button>
                    @if(request('search'))
                        <a href="{{ route('admin.qualifications', request()->except('search')) }}" style="display: flex; align-items: center; justify-content: center; padding: 0.45rem 0.7rem; background: #e2e8f0; border-radius: 8px; color: #475569; text-decoration: none; font-size: 0.85rem;">✕</a>
                    @endif
                </form>
            </div>

            <!-- Table of Qualifications -->
            <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse; font-size: 0.88rem; text-align: left;">
                        <thead>
                            <tr style="background: #f8fafc; border-bottom: 1.5px solid #e2e8f0; color: #475569; font-size: 0.76rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px;">
                                <th style="padding: 1rem 1.2rem; width: 120px;">Poster</th>
                                <th style="padding: 1rem 1.2rem;">Title &amp; Rewards</th>
                                <th style="padding: 1rem 1.2rem;">Criteria / Target</th>
                                <th style="padding: 1rem 1.2rem;">Deadline</th>
                                <th style="padding: 1rem 1.2rem; text-align: center;">Status</th>
                                <th style="padding: 1rem 1.2rem; text-align: right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody style="divide-y: 1px solid #e2e8f0;">
                            @forelse($qualifications as $item)
                                <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.15s ease;" onmouseover="this.style.background='#fbfcfe'" onmouseout="this.style.background='transparent'">
                                    
                                    <!-- Poster Thumbnail Preview -->
                                    <td style="padding: 1rem 1.2rem;">
                                        <div style="width: 90px; height: 60px; border-radius: 8px; overflow: hidden; background: #0f172a; position: relative; border: 1px solid #cbd5e1; cursor: pointer;" onclick="openPosterModal('{{ $item->poster_image }}', '{{ addslashes($item->title) }}')">
                                            <img src="{{ $item->poster_image }}" alt="{{ $item->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                                            <div style="position: absolute; inset: 0; background: rgba(0,0,0,0.2); display: flex; align-items: center; justify-content: center; color: #fff; font-size: 0.75rem; opacity: 0; transition: opacity 0.2s ease;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0'">
                                                🔍 View
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Title, Subtitle & Badge -->
                                    <td style="padding: 1rem 1.2rem;">
                                        <div style="display: flex; align-items: center; gap: 6px; margin-bottom: 4px;">
                                            <span style="background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe; font-size: 0.72rem; font-weight: 800; padding: 2px 8px; border-radius: 12px;">
                                                {{ $item->badge ?: '🏖️ TOUR' }}
                                            </span>
                                            @if($item->is_running)
                                                <span style="background: #f0fdf4; color: #166534; font-size: 0.7rem; font-weight: 700; padding: 1px 7px; border-radius: 10px;">Live</span>
                                            @endif
                                        </div>
                                        <div style="font-weight: 800; color: #0f172a; font-size: 0.95rem; line-height: 1.3;">
                                            {{ $item->title }}
                                        </div>
                                        @if($item->rewards)
                                            <div style="font-size: 0.8rem; color: #05B396; font-weight: 700; margin-top: 3px;">
                                                🎁 {{ $item->rewards }}
                                            </div>
                                        @endif
                                    </td>

                                    <!-- Criteria & Target -->
                                    <td style="padding: 1rem 1.2rem;">
                                        @if($item->target_amount)
                                            <div style="font-weight: 800; color: #0f172a; font-size: 0.92rem;">
                                                ₹{{ number_format($item->target_amount) }}
                                            </div>
                                        @endif
                                        <div style="font-size: 0.82rem; color: #64748b;">
                                            {{ $item->target_criteria ?: 'General contest qualification' }}
                                        </div>
                                    </td>

                                    <!-- Deadline -->
                                    <td style="padding: 1rem 1.2rem;">
                                        <div style="font-weight: 700; color: #334155; font-size: 0.86rem;">
                                            {{ $item->deadline_formatted }}
                                        </div>
                                        @if($item->days_remaining !== null)
                                            <div style="font-size: 0.76rem; color: {{ $item->days_remaining <= 5 ? '#ef4444' : '#64748b' }}; font-weight: 600;">
                                                {{ $item->days_remaining > 0 ? $item->days_remaining . ' days left' : 'Deadline reached' }}
                                            </div>
                                        @endif
                                    </td>

                                    <!-- Visibility Toggle -->
                                    <td style="padding: 1rem 1.2rem; text-align: center;">
                                        <form method="POST" action="{{ route('admin.qualifications.toggle-status', $item) }}">
                                            @csrf
                                            @if($item->is_active)
                                                <button type="submit" style="background: #f0fdf4; color: #166534; border: 1.5px solid #bbf7d0; padding: 4px 12px; border-radius: 20px; font-size: 0.78rem; font-weight: 800; cursor: pointer; display: inline-flex; align-items: center; gap: 4px;" title="Click to hide from users">
                                                    <span style="width: 7px; height: 7px; background: #16a34a; border-radius: 50%;"></span>
                                                    <span>Visible</span>
                                                </button>
                                            @else
                                                <button type="submit" style="background: #fef2f2; color: #991b1b; border: 1.5px solid #fecaca; padding: 4px 12px; border-radius: 20px; font-size: 0.78rem; font-weight: 800; cursor: pointer; display: inline-flex; align-items: center; gap: 4px;" title="Click to make visible to users">
                                                    <span style="width: 7px; height: 7px; background: #dc2626; border-radius: 50%;"></span>
                                                    <span>Hidden</span>
                                                </button>
                                            @endif
                                        </form>
                                        <div style="font-size: 0.74rem; color: #94a3b8; margin-top: 4px;">
                                            {{ $item->download_count }} downloads
                                        </div>
                                    </td>

                                    <!-- Actions -->
                                    <td style="padding: 1rem 1.2rem; text-align: right;">
                                        <div style="display: inline-flex; gap: 6px; align-items: center;">
                                            <a href="{{ route('portal.qualification.download', $item) }}" title="Download Poster" style="background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; padding: 5px 9px; border-radius: 6px; font-size: 0.78rem; text-decoration: none; display: inline-flex; align-items: center;">
                                                📥
                                            </a>
                                            <button type="button" onclick="openEditModal({{ json_encode($item) }})" title="Edit Details & Poster" style="background: #f8fafc; color: #334155; border: 1px solid #cbd5e1; padding: 5px 10px; border-radius: 6px; font-size: 0.8rem; font-weight: 700; cursor: pointer;">
                                                ✏️ Edit
                                            </button>
                                            <form method="POST" action="{{ route('admin.qualifications.destroy', $item) }}" onsubmit="return confirm('Are you sure you want to delete qualification contest \'{{ addslashes($item->title) }}\'? This will remove the poster.');" style="display: inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Delete" style="background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; padding: 5px 9px; border-radius: 6px; font-size: 0.78rem; font-weight: 700; cursor: pointer;">
                                                    🗑️
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" style="padding: 3rem 1.5rem; text-align: center; color: #64748b;">
                                        <div style="font-size: 2.2rem; margin-bottom: 0.5rem;">🏖️</div>
                                        <div style="font-weight: 700; color: #0f172a; font-size: 1.1rem; margin-bottom: 0.3rem;">No Qualification Contests Found</div>
                                        <p style="margin: 0 0 1rem; font-size: 0.88rem;">Click the button below to upload your first tour contest poster.</p>
                                        <button type="button" onclick="openAddModal()" style="background: #05B396; color: #ffffff; border: none; padding: 0.65rem 1.3rem; border-radius: 8px; font-weight: 700; cursor: pointer; font-size: 0.88rem;">
                                            + Upload Qualification Poster
                                        </button>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($qualifications->hasPages())
                    <div style="padding: 1rem 1.4rem; border-top: 1px solid #e2e8f0;">
                        {{ $qualifications->links() }}
                    </div>
                @endif
            </div>
        </main>
    </div>
</div>

<!-- Add Qualification Poster Modal -->
<div id="addModal" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.7); z-index: 99999; align-items: center; justify-content: center; padding: 1.5rem; backdrop-filter: blur(4px);">
    <div style="background: #ffffff; border-radius: 18px; max-width: 680px; width: 100%; max-height: 90vh; overflow-y: auto; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.35);">
        
        <!-- Modal Header -->
        <div style="padding: 1.2rem 1.5rem; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; background: #0f172a; color: #ffffff; border-radius: 18px 18px 0 0;">
            <div>
                <h3 style="margin: 0; font-size: 1.15rem; font-weight: 800;">+ Upload Qualification Contest Poster</h3>
                <p style="margin: 2px 0 0; font-size: 0.8rem; color: #94a3b8;">This poster and contest will be displayed to all users on /qualification</p>
            </div>
            <button type="button" onclick="closeAddModal()" style="background: rgba(255,255,255,0.1); border: none; color: #ffffff; width: 32px; height: 32px; border-radius: 50%; font-size: 1.1rem; cursor: pointer;">✕</button>
        </div>

        <form method="POST" action="{{ route('admin.qualifications.store') }}" enctype="multipart/form-data" style="padding: 1.5rem;">
            @csrf

            <!-- Contest Title -->
            <div style="margin-bottom: 1.1rem;">
                <label style="display: block; font-weight: 700; font-size: 0.85rem; color: #334155; margin-bottom: 5px;">Contest Title <span style="color: #ef4444;">*</span></label>
                <input type="text" name="title" required placeholder="e.g. Goa National Tour Qualification 2026" style="width: 100%; padding: 0.65rem 0.9rem; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; box-sizing: border-box;">
            </div>

            <!-- Subtitle -->
            <div style="margin-bottom: 1.1rem;">
                <label style="display: block; font-weight: 700; font-size: 0.85rem; color: #334155; margin-bottom: 5px;">Subtitle / Tagline</label>
                <input type="text" name="subtitle" placeholder="e.g. 3 Days / 2 Nights 5-Star Luxury Stay + Stage Trophy" style="width: 100%; padding: 0.65rem 0.9rem; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; box-sizing: border-box;">
            </div>

            <!-- Poster File & URL Inputs -->
            <div style="background: #f8fafc; border: 1.5px dashed #cbd5e1; border-radius: 12px; padding: 1.2rem; margin-bottom: 1.2rem;">
                <label style="display: block; font-weight: 800; font-size: 0.88rem; color: #0f172a; margin-bottom: 4px;">
                    🖼️ Qualification Poster Image
                </label>
                <p style="font-size: 0.8rem; color: #64748b; margin: 0 0 10px;">
                    Upload an image file from your device, or paste a high-resolution image URL.
                </p>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; align-items: start;" class="modal-grid-2">
                    <div>
                        <label style="display: block; font-size: 0.8rem; font-weight: 700; color: #475569; margin-bottom: 4px;">Choose File (JPG, PNG, WEBP)</label>
                        <input type="file" name="poster" id="addPosterFileInput" accept="image/*" onchange="previewAddPoster(this)" style="width: 100%; font-size: 0.82rem; padding: 6px; border: 1px solid #cbd5e1; border-radius: 6px; background: #fff;">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.8rem; font-weight: 700; color: #475569; margin-bottom: 4px;">Or Direct Image URL</label>
                        <input type="url" name="poster_url" id="addPosterUrlInput" oninput="previewAddPosterUrl(this.value)" placeholder="https://example.com/poster.jpg" style="width: 100%; padding: 0.5rem 0.8rem; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.85rem; box-sizing: border-box;">
                    </div>
                </div>

                <!-- Real-time Preview Area -->
                <div id="addPosterPreviewContainer" style="display: none; margin-top: 12px; text-align: center;">
                    <div style="font-size: 0.75rem; color: #05B396; font-weight: 800; margin-bottom: 6px;">LIVE POSTER PREVIEW:</div>
                    <img id="addPosterPreviewImg" src="" alt="Preview" style="max-height: 180px; max-width: 100%; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.15); object-fit: contain;">
                </div>
            </div>

            <!-- Two Columns: Badge & Target Amount -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.1rem;" class="modal-grid-2">
                <div>
                    <label style="display: block; font-weight: 700; font-size: 0.85rem; color: #334155; margin-bottom: 5px;">Badge / Category</label>
                    <input type="text" name="badge" value="🏖️ NATIONAL TOUR" placeholder="e.g. 🏖️ NATIONAL TOUR or ✈️ GLOBAL TRIP" style="width: 100%; padding: 0.65rem 0.9rem; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; box-sizing: border-box;">
                </div>
                <div>
                    <label style="display: block; font-weight: 700; font-size: 0.85rem; color: #334155; margin-bottom: 5px;">Target Amount (₹)</label>
                    <input type="number" step="100" name="target_amount" placeholder="e.g. 50000" style="width: 100%; padding: 0.65rem 0.9rem; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; box-sizing: border-box;">
                </div>
            </div>

            <!-- Rewards & Privileges -->
            <div style="margin-bottom: 1.1rem;">
                <label style="display: block; font-weight: 700; font-size: 0.85rem; color: #334155; margin-bottom: 5px;">Rewards &amp; Privileges</label>
                <input type="text" name="rewards" placeholder="e.g. 5-Star Stay + Flights + Gala Dinner + Main Stage Trophy" style="width: 100%; padding: 0.65rem 0.9rem; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; box-sizing: border-box;">
            </div>

            <!-- Target Criteria Text -->
            <div style="margin-bottom: 1.1rem;">
                <label style="display: block; font-weight: 700; font-size: 0.85rem; color: #334155; margin-bottom: 5px;">Target Criteria Description</label>
                <input type="text" name="target_criteria" placeholder="e.g. Achieve ₹50,000 Direct Commission or 30 Package Sales" style="width: 100%; padding: 0.65rem 0.9rem; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; box-sizing: border-box;">
            </div>

            <!-- Start Date & End Date / Deadline -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.1rem;" class="modal-grid-2">
                <div>
                    <label style="display: block; font-weight: 700; font-size: 0.85rem; color: #334155; margin-bottom: 5px;">Contest Start Date</label>
                    <input type="date" name="starts_at" value="{{ date('Y-m-d') }}" style="width: 100%; padding: 0.65rem 0.9rem; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; box-sizing: border-box;">
                </div>
                <div>
                    <label style="display: block; font-weight: 700; font-size: 0.85rem; color: #334155; margin-bottom: 5px;">Qualification Deadline (End Date)</label>
                    <input type="date" name="ends_at" value="{{ date('Y-m-d', strtotime('+30 days')) }}" style="width: 100%; padding: 0.65rem 0.9rem; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; box-sizing: border-box;">
                </div>
            </div>

            <!-- Description -->
            <div style="margin-bottom: 1.2rem;">
                <label style="display: block; font-weight: 700; font-size: 0.85rem; color: #334155; margin-bottom: 5px;">Contest Details &amp; Terms</label>
                <textarea name="description" rows="3" placeholder="Explain details, terms, hotel stay inclusions, or qualification milestones..." style="width: 100%; padding: 0.65rem 0.9rem; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; box-sizing: border-box;"></textarea>
            </div>

            <!-- Visibility Checkbox -->
            <div style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 8px;">
                <input type="checkbox" id="addIsActive" name="is_active" value="1" checked style="width: 18px; height: 18px; accent-color: #05B396; cursor: pointer;">
                <label for="addIsActive" style="font-size: 0.88rem; font-weight: 700; color: #0f172a; cursor: pointer;">
                    Active &amp; Visible immediately to all students on /qualification
                </label>
            </div>

            <!-- Modal Footer Buttons -->
            <div style="display: flex; justify-content: flex-end; gap: 10px; border-top: 1px solid #e2e8f0; padding-top: 1.2rem;">
                <button type="button" onclick="closeAddModal()" style="background: #f1f5f9; color: #475569; border: none; padding: 0.65rem 1.3rem; border-radius: 8px; font-weight: 700; cursor: pointer;">Cancel</button>
                <button type="submit" style="background: #05B396; color: #ffffff; border: none; padding: 0.65rem 1.6rem; border-radius: 8px; font-weight: 800; cursor: pointer; box-shadow: 0 4px 12px rgba(5,179,150,0.3);">
                    Upload Contest Poster
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Qualification Modal -->
<div id="editModal" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.7); z-index: 99999; align-items: center; justify-content: center; padding: 1.5rem; backdrop-filter: blur(4px);">
    <div style="background: #ffffff; border-radius: 18px; max-width: 680px; width: 100%; max-height: 90vh; overflow-y: auto; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.35);">
        
        <!-- Modal Header -->
        <div style="padding: 1.2rem 1.5rem; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; background: #0f172a; color: #ffffff; border-radius: 18px 18px 0 0;">
            <div>
                <h3 style="margin: 0; font-size: 1.15rem; font-weight: 800;">✏️ Edit Qualification Contest &amp; Poster</h3>
                <p style="margin: 2px 0 0; font-size: 0.8rem; color: #94a3b8;">Modify contest details or replace poster</p>
            </div>
            <button type="button" onclick="closeEditModal()" style="background: rgba(255,255,255,0.1); border: none; color: #ffffff; width: 32px; height: 32px; border-radius: 50%; font-size: 1.1rem; cursor: pointer;">✕</button>
        </div>

        <form id="editQualificationForm" method="POST" action="" enctype="multipart/form-data" style="padding: 1.5rem;">
            @csrf
            @method('PUT')

            <!-- Contest Title -->
            <div style="margin-bottom: 1.1rem;">
                <label style="display: block; font-weight: 700; font-size: 0.85rem; color: #334155; margin-bottom: 5px;">Contest Title <span style="color: #ef4444;">*</span></label>
                <input type="text" id="editTitle" name="title" required style="width: 100%; padding: 0.65rem 0.9rem; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; box-sizing: border-box;">
            </div>

            <!-- Subtitle -->
            <div style="margin-bottom: 1.1rem;">
                <label style="display: block; font-weight: 700; font-size: 0.85rem; color: #334155; margin-bottom: 5px;">Subtitle / Tagline</label>
                <input type="text" id="editSubtitle" name="subtitle" style="width: 100%; padding: 0.65rem 0.9rem; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; box-sizing: border-box;">
            </div>

            <!-- Poster File & URL Inputs -->
            <div style="background: #f8fafc; border: 1.5px dashed #cbd5e1; border-radius: 12px; padding: 1.2rem; margin-bottom: 1.2rem;">
                <label style="display: block; font-weight: 800; font-size: 0.88rem; color: #0f172a; margin-bottom: 4px;">
                    🖼️ Update Poster (Optional)
                </label>
                <p style="font-size: 0.8rem; color: #64748b; margin: 0 0 10px;">
                    Leave empty if you want to keep the current poster image.
                </p>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; align-items: start;" class="modal-grid-2">
                    <div>
                        <label style="display: block; font-size: 0.8rem; font-weight: 700; color: #475569; margin-bottom: 4px;">Replace File (JPG, PNG, WEBP)</label>
                        <input type="file" name="poster" id="editPosterFileInput" accept="image/*" onchange="previewEditPoster(this)" style="width: 100%; font-size: 0.82rem; padding: 6px; border: 1px solid #cbd5e1; border-radius: 6px; background: #fff;">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.8rem; font-weight: 700; color: #475569; margin-bottom: 4px;">Or Image URL</label>
                        <input type="url" name="poster_url" id="editPosterUrlInput" oninput="previewEditPosterUrl(this.value)" placeholder="https://example.com/poster.jpg" style="width: 100%; padding: 0.5rem 0.8rem; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.85rem; box-sizing: border-box;">
                    </div>
                </div>

                <!-- Preview Area -->
                <div id="editPosterPreviewContainer" style="margin-top: 12px; text-align: center;">
                    <div style="font-size: 0.75rem; color: #05B396; font-weight: 800; margin-bottom: 6px;">CURRENT / PREVIEW POSTER:</div>
                    <img id="editPosterPreviewImg" src="" alt="Preview" style="max-height: 180px; max-width: 100%; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.15); object-fit: contain;">
                </div>
            </div>

            <!-- Badge & Target Amount -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.1rem;" class="modal-grid-2">
                <div>
                    <label style="display: block; font-weight: 700; font-size: 0.85rem; color: #334155; margin-bottom: 5px;">Badge / Category</label>
                    <input type="text" id="editBadge" name="badge" style="width: 100%; padding: 0.65rem 0.9rem; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; box-sizing: border-box;">
                </div>
                <div>
                    <label style="display: block; font-weight: 700; font-size: 0.85rem; color: #334155; margin-bottom: 5px;">Target Amount (₹)</label>
                    <input type="number" step="100" id="editTargetAmount" name="target_amount" style="width: 100%; padding: 0.65rem 0.9rem; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; box-sizing: border-box;">
                </div>
            </div>

            <!-- Rewards & Privileges -->
            <div style="margin-bottom: 1.1rem;">
                <label style="display: block; font-weight: 700; font-size: 0.85rem; color: #334155; margin-bottom: 5px;">Rewards &amp; Privileges</label>
                <input type="text" id="editRewards" name="rewards" style="width: 100%; padding: 0.65rem 0.9rem; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; box-sizing: border-box;">
            </div>

            <!-- Target Criteria Text -->
            <div style="margin-bottom: 1.1rem;">
                <label style="display: block; font-weight: 700; font-size: 0.85rem; color: #334155; margin-bottom: 5px;">Target Criteria Description</label>
                <input type="text" id="editTargetCriteria" name="target_criteria" style="width: 100%; padding: 0.65rem 0.9rem; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; box-sizing: border-box;">
            </div>

            <!-- Start Date & End Date / Deadline -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.1rem;" class="modal-grid-2">
                <div>
                    <label style="display: block; font-weight: 700; font-size: 0.85rem; color: #334155; margin-bottom: 5px;">Contest Start Date</label>
                    <input type="date" id="editStartsAt" name="starts_at" style="width: 100%; padding: 0.65rem 0.9rem; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; box-sizing: border-box;">
                </div>
                <div>
                    <label style="display: block; font-weight: 700; font-size: 0.85rem; color: #334155; margin-bottom: 5px;">Qualification Deadline (End Date)</label>
                    <input type="date" id="editEndsAt" name="ends_at" style="width: 100%; padding: 0.65rem 0.9rem; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; box-sizing: border-box;">
                </div>
            </div>

            <!-- Description -->
            <div style="margin-bottom: 1.2rem;">
                <label style="display: block; font-weight: 700; font-size: 0.85rem; color: #334155; margin-bottom: 5px;">Contest Details &amp; Terms</label>
                <textarea id="editDescription" name="description" rows="3" style="width: 100%; padding: 0.65rem 0.9rem; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; box-sizing: border-box;"></textarea>
            </div>

            <!-- Visibility Checkbox -->
            <div style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 8px;">
                <input type="checkbox" id="editIsActive" name="is_active" value="1" style="width: 18px; height: 18px; accent-color: #05B396; cursor: pointer;">
                <label for="editIsActive" style="font-size: 0.88rem; font-weight: 700; color: #0f172a; cursor: pointer;">
                    Active &amp; Visible to all students on /qualification
                </label>
            </div>

            <!-- Modal Footer Buttons -->
            <div style="display: flex; justify-content: flex-end; gap: 10px; border-top: 1px solid #e2e8f0; padding-top: 1.2rem;">
                <button type="button" onclick="closeEditModal()" style="background: #f1f5f9; color: #475569; border: none; padding: 0.65rem 1.3rem; border-radius: 8px; font-weight: 700; cursor: pointer;">Cancel</button>
                <button type="submit" style="background: #05B396; color: #ffffff; border: none; padding: 0.65rem 1.6rem; border-radius: 8px; font-weight: 800; cursor: pointer; box-shadow: 0 4px 12px rgba(5,179,150,0.3);">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Poster Lightbox Modal -->
<div id="posterLightboxModal" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.85); z-index: 99999; align-items: center; justify-content: center; padding: 1.5rem; backdrop-filter: blur(8px);">
    <div style="background: #ffffff; border-radius: 20px; max-width: 820px; width: 100%; max-height: 92vh; overflow: hidden; display: flex; flex-direction: column;">
        <div style="padding: 1rem 1.4rem; background: #0f172a; color: #ffffff; display: flex; justify-content: space-between; align-items: center;">
            <span id="posterModalTitle" style="font-weight: 800; font-size: 1.05rem;">Poster Preview</span>
            <button type="button" onclick="closePosterModal()" style="background: rgba(255,255,255,0.15); border: none; color: #ffffff; width: 32px; height: 32px; border-radius: 50%; font-size: 1.1rem; cursor: pointer;">✕</button>
        </div>
        <div style="padding: 1.2rem; background: #f8fafc; text-align: center; overflow-y: auto;">
            <img id="posterModalImg" src="" alt="Poster" style="max-width: 100%; height: auto; max-height: 72vh; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.15);">
        </div>
    </div>
</div>

<script>
function openAddModal() {
    document.getElementById('addModal').style.display = 'flex';
}
function closeAddModal() {
    document.getElementById('addModal').style.display = 'none';
}

function openEditModal(item) {
    const form = document.getElementById('editQualificationForm');
    form.action = '{{ url("/admin/qualifications") }}/' + item.id;

    document.getElementById('editTitle').value = item.title || '';
    document.getElementById('editSubtitle').value = item.subtitle || '';
    document.getElementById('editBadge').value = item.badge || '🏖️ NATIONAL TOUR';
    document.getElementById('editRewards').value = item.rewards || '';
    document.getElementById('editTargetCriteria').value = item.target_criteria || '';
    document.getElementById('editTargetAmount').value = item.target_amount || '';
    document.getElementById('editDescription').value = item.description || '';
    document.getElementById('editPosterUrlInput').value = item.poster_url || '';
    document.getElementById('editIsActive').checked = Boolean(item.is_active);

    if (item.starts_at) {
        document.getElementById('editStartsAt').value = item.starts_at.substring(0, 10);
    }
    if (item.ends_at) {
        document.getElementById('editEndsAt').value = item.ends_at.substring(0, 10);
    }

    const previewImg = document.getElementById('editPosterPreviewImg');
    previewImg.src = item.poster_image || '';
    document.getElementById('editPosterPreviewContainer').style.display = item.poster_image ? 'block' : 'none';

    document.getElementById('editModal').style.display = 'flex';
}
function closeEditModal() {
    document.getElementById('editModal').style.display = 'none';
}

function openPosterModal(imgSrc, title) {
    document.getElementById('posterModalImg').src = imgSrc;
    document.getElementById('posterModalTitle').innerText = title || 'Poster Preview';
    document.getElementById('posterLightboxModal').style.display = 'flex';
}
function closePosterModal() {
    document.getElementById('posterLightboxModal').style.display = 'none';
}

function previewAddPoster(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('addPosterPreviewImg').src = e.target.result;
            document.getElementById('addPosterPreviewContainer').style.display = 'block';
        }
        reader.readAsDataURL(input.files[0]);
    }
}
function previewAddPosterUrl(url) {
    if (url && url.length > 5) {
        document.getElementById('addPosterPreviewImg').src = url;
        document.getElementById('addPosterPreviewContainer').style.display = 'block';
    }
}

function previewEditPoster(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('editPosterPreviewImg').src = e.target.result;
            document.getElementById('editPosterPreviewContainer').style.display = 'block';
        }
        reader.readAsDataURL(input.files[0]);
    }
}
function previewEditPosterUrl(url) {
    if (url && url.length > 5) {
        document.getElementById('editPosterPreviewImg').src = url;
        document.getElementById('editPosterPreviewContainer').style.display = 'block';
    }
}
</script>

<style>
@media (max-width: 640px) {
    .modal-grid-2 {
        grid-template-columns: 1fr !important;
    }
}
</style>

@include('portal.styles')
@endsection
