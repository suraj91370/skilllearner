@extends('layouts.app')

@section('title', 'Course Management & Thumbnails — SkillLearner Super Admin')

@section('content')
<div class="student-portal-wrapper">
    <!-- Top Mobile Quick Tab Slider -->
    @include('portal.mobile-nav', ['active' => 'admin-courses'])

    <!-- Main Portal Grid -->
    <div class="portal-main-grid">
        <!-- Left Sidebar Card -->
        @include('portal.sidebar', ['active' => 'admin-courses'])

        <!-- Right Content Area -->
        <main class="portal-content-area">
            <!-- Header & Action Row -->
            <div class="portal-greeting-row" style="margin-bottom: 1.5rem; display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 1rem;">
                <div>
                    <div style="display: inline-flex; align-items: center; gap: 6px; background: rgba(124, 58, 237, 0.12); color: #7c3aed; font-size: 0.75rem; font-weight: 800; padding: 3px 10px; border-radius: 20px; margin-bottom: 0.4rem;">
                        👑 SUPER ADMIN EXCLUSIVE ACCESS
                    </div>
                    <h2 class="welcome-heading" style="font-size: clamp(1.2rem, 4.5vw, 1.6rem); word-break: break-word; overflow-wrap: anywhere; margin-bottom: 0.25rem;">
                        📚 Course Management &amp; Show/Hide Control
                    </h2>
                    <p style="font-size: 0.9rem; color: #64748b; margin: 0;">
                        Upload new courses, change custom thumbnails, and control visibility. All changes immediately sync with student <strong>My Courses</strong> views.
                    </p>
                </div>
                <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
                    <button type="button" onclick="openCreateCourseModal()" style="background: linear-gradient(135deg, #7c3aed 0%, #4f46e5 100%); color: #ffffff; border: none; padding: 0.75rem 1.4rem; border-radius: 10px; font-weight: 800; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 16px rgba(124, 58, 237, 0.35); font-size: 0.92rem; transition: transform 0.15s ease;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                        <span>➕ Upload New Course</span>
                    </button>
                    <a href="{{ url('/my-courses') }}" target="_blank" style="background: #ffffff; border: 1.5px solid #05B396; color: #05B396; padding: 0.72rem 1.25rem; border-radius: 10px; font-weight: 800; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; font-size: 0.92rem; transition: all 0.15s ease;" onmouseover="this.style.background='#05B396'; this.style.color='#ffffff';" onmouseout="this.style.background='#ffffff'; this.style.color='#05B396';">
                        <span>Preview Student "My Course" ↗</span>
                    </a>
                </div>
            </div>

            <!-- Flash Notifications -->
            @if(session('success'))
                <div style="background: #f0fdf4; border-left: 4px solid #05B396; color: #166534; padding: 0.85rem 1.1rem; border-radius: 8px; margin-bottom: 1.5rem; font-size: 0.92rem; font-weight: 600;">
                    ✅ {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div style="background: #fef2f2; border-left: 4px solid #ef4444; color: #991b1b; padding: 0.85rem 1.1rem; border-radius: 8px; margin-bottom: 1.5rem; font-size: 0.92rem; font-weight: 600;">
                    ❌ {{ $errors->first() }}
                </div>
            @endif

            <!-- Live Status Toast for AJAX -->
            <div id="courseLiveToast" style="display: none; position: fixed; top: 24px; right: 24px; z-index: 9999; background: #0f172a; color: #ffffff; padding: 1rem 1.4rem; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); font-weight: 700; font-size: 0.9rem; align-items: center; gap: 10px; border-left: 4px solid #05B396; transition: opacity 0.3s ease;">
                <span id="courseToastIcon">✅</span>
                <span id="courseToastMsg">Course updated successfully.</span>
            </div>

            <!-- Stat Cards Grid -->
            <div class="admin-stats-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 1rem; margin-bottom: 1.8rem;">
                <!-- Total Courses -->
                <div class="admin-stat-card">
                    <div class="admin-stat-label">TOTAL PLATFORM COURSES</div>
                    <div class="admin-stat-val">{{ $counts['total'] }}</div>
                    <div class="admin-stat-sub">Across all bundles &amp; packages</div>
                </div>

                <!-- Visible Courses -->
                <div class="admin-stat-card" style="border-top: 3px solid #05B396;">
                    <div class="admin-stat-label" style="color: #05B396;">👁️ SHOWN IN MY COURSES</div>
                    <div class="admin-stat-val" style="color: #05B396;">{{ $counts['visible'] }}</div>
                    <div class="admin-stat-sub">Visible to regular students</div>
                </div>

                <!-- Hidden Courses -->
                <div class="admin-stat-card" style="border-top: 3px solid #f59e0b;">
                    <div class="admin-stat-label" style="color: #d97706;">🙈 HIDDEN FROM USERS</div>
                    <div class="admin-stat-val" style="color: #d97706;">{{ $counts['hidden'] }}</div>
                    <div class="admin-stat-sub">Excluded from student course grids</div>
                </div>
            </div>

            <!-- Filters & Search Toolbar -->
            <div style="background: #ffffff; border: 1.5px solid #e2e8f0; border-radius: 14px; padding: 1.2rem; margin-bottom: 1.5rem;">
                <form method="GET" action="{{ url('/admin/courses') }}" style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: center; justify-content: space-between;">
                    <!-- Filter Pills -->
                    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                        <a href="{{ url('/admin/courses') }}" class="admin-filter-pill {{ $currentFilter === 'all' ? 'active' : '' }}">
                            All Courses ({{ $counts['total'] }})
                        </a>
                        <a href="{{ url('/admin/courses?filter=visible') }}" class="admin-filter-pill {{ $currentFilter === 'visible' ? 'active' : '' }}" style="{{ $currentFilter === 'visible' ? 'background: #05B396; border-color: #05B396;' : '' }}">
                            👁️ Shown Only ({{ $counts['visible'] }})
                        </a>
                        <a href="{{ url('/admin/courses?filter=hidden') }}" class="admin-filter-pill {{ $currentFilter === 'hidden' ? 'active' : '' }}" style="{{ $currentFilter === 'hidden' ? 'background: #f59e0b; border-color: #f59e0b;' : '' }}">
                            🙈 Hidden Only ({{ $counts['hidden'] }})
                        </a>
                    </div>

                    <!-- Search Input -->
                    <div style="display: flex; gap: 8px; flex: 1; max-width: 340px;">
                        <input type="text" name="search" value="{{ $search }}" placeholder="Search course title, instructor, tag..." style="width: 100%; padding: 0.55rem 0.9rem; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; outline: none;">
                        <button type="submit" style="background: #7c3aed; color: #fff; border: none; padding: 0.55rem 1rem; border-radius: 8px; font-weight: 700; cursor: pointer; font-size: 0.88rem;">Search</button>
                    </div>
                </form>
            </div>

            <!-- Course Management Table Card -->
            <div style="background: #ffffff; border: 1.5px solid #e2e8f0; border-radius: 18px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03); overflow: hidden;">
                <div style="padding: 1.2rem 1.6rem; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.8rem;">
                    <div>
                        <h3 style="font-size: 1.15rem; font-weight: 800; color: #0f172a; margin: 0;">
                            Courses Control List ({{ count($courses) }})
                        </h3>
                        <span style="font-size: 0.8rem; color: #64748b;">
                            Manage thumbnail graphics, edit details, and toggle <strong>Show / Hide</strong> status for students.
                        </span>
                    </div>
                    <button type="button" onclick="openCreateCourseModal()" style="background: rgba(124, 58, 237, 0.1); color: #7c3aed; border: 1.5px solid #7c3aed; padding: 6px 14px; border-radius: 8px; font-weight: 800; font-size: 0.84rem; cursor: pointer;">
                        + Add Course
                    </button>
                </div>

                @if($courses->isEmpty())
                    <div style="padding: 3.5rem 1.5rem; text-align: center;">
                        <div style="font-size: 2.8rem; margin-bottom: 0.6rem;">📚</div>
                        <h4 style="font-size: 1.1rem; font-weight: 800; color: #0f172a; margin-bottom: 0.3rem;">No Courses Found</h4>
                        <p style="font-size: 0.88rem; color: #64748b; margin-bottom: 1.2rem;">Get started by uploading your first course with custom thumbnail.</p>
                        <button type="button" onclick="openCreateCourseModal()" style="background: #7c3aed; color: #fff; padding: 0.65rem 1.4rem; border-radius: 8px; font-weight: 800; border: none; cursor: pointer;">
                            + Upload Course Now
                        </button>
                    </div>
                @else
                    <!-- Desktop Table View -->
                    <div class="admin-courses-desktop-table" style="overflow-x: auto;">
                        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.88rem;">
                            <thead>
                                <tr style="background: #f8fafc; border-bottom: 1.5px solid #e2e8f0; color: #475569; font-size: 0.76rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                    <th style="padding: 0.85rem 1.4rem;">Course Title &amp; Thumbnail</th>
                                    <th style="padding: 0.85rem 1rem;">Instructor &amp; Category</th>
                                    <th style="padding: 0.85rem 1rem;">Lessons &amp; Duration</th>
                                    <th style="padding: 0.85rem 1rem;">Student View (Show / Hide)</th>
                                    <th style="padding: 0.85rem 1.4rem; text-align: right;">Thumbnail &amp; Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($courses as $c)
                                    @php
                                        $thumbSrc = $c->thumbnail ? (str_starts_with($c->thumbnail, 'http') ? $c->thumbnail : asset($c->thumbnail)) : null;
                                    @endphp
                                    <tr id="course-row-{{ $c->id }}" style="border-bottom: 1px solid #f1f5f9; transition: background 0.15s;" onmouseover="this.style.background='#fbfcfe'" onmouseout="this.style.background='transparent'">
                                        <!-- Course Thumbnail & Title -->
                                        <td style="padding: 1rem 1.4rem;">
                                            <div style="display: flex; gap: 12px; align-items: center;">
                                                <!-- Thumbnail Box with Quick Change Hover Overlay -->
                                                <div style="position: relative; width: 72px; height: 46px; border-radius: 8px; overflow: hidden; flex-shrink: 0; box-shadow: 0 2px 8px rgba(0,0,0,0.12); border: 1.5px solid #cbd5e1; background: #0f172a; cursor: pointer;" 
                                                     onclick="openThumbnailModal({{ $c->id }}, '{{ addslashes($c->title) }}', '{{ $thumbSrc ?: '' }}')"
                                                     title="Click to change course thumbnail">
                                                    @if($thumbSrc)
                                                        <img src="{{ $thumbSrc }}" alt="{{ $c->title }}" style="width: 100%; height: 100%; object-fit: cover; display: block;" id="table-thumb-preview-{{ $c->id }}">
                                                    @else
                                                        <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: {{ $c->gradient ?: 'linear-gradient(135deg, #09090b, #1e1b4b)' }}; color: #ffd700; font-size: 0.62rem; font-weight: 800; text-align: center; padding: 2px;">
                                                            {{ strtoupper(substr($c->banner_title ?: $c->title, 0, 8)) }}
                                                        </div>
                                                    @endif
                                                    <div style="position: absolute; inset: 0; background: rgba(0,0,0,0.5); opacity: 0; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 0.72rem; font-weight: 800; transition: opacity 0.15s ease;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0'">
                                                        📷 Change
                                                    </div>
                                                </div>

                                                <div style="min-width: 0;">
                                                    <div style="font-weight: 800; color: #0f172a; font-size: 0.95rem; margin-bottom: 2px;">
                                                        {{ $c->title }}
                                                    </div>
                                                    <div style="font-size: 0.75rem; color: #64748b; display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                                                        <span>Slug: <code>{{ $c->slug }}</code></span>
                                                        <span>•</span>
                                                        @if($thumbSrc)
                                                            <span style="color: #059669; font-weight: 700; background: #ecfdf5; padding: 1px 6px; border-radius: 4px;">Custom Thumbnail Active</span>
                                                        @else
                                                            <span style="color: #b45309; font-weight: 700; background: #fef3c7; padding: 1px 6px; border-radius: 4px;">Default Graphic Banner</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Instructor & Category -->
                                        <td style="padding: 1rem 1rem;">
                                            <div style="font-weight: 700; color: #334155; margin-bottom: 3px;">
                                                {{ $c->instructor ?: 'SkillLearner Mentor' }}
                                            </div>
                                            <span style="background: rgba(124, 58, 237, 0.08); color: #7c3aed; font-size: 0.72rem; font-weight: 800; padding: 2px 7px; border-radius: 4px;">
                                                {{ $c->category ?: 'Masterclass' }}
                                            </span>
                                        </td>

                                        <!-- Lessons & Duration -->
                                        <td style="padding: 1rem 1rem;">
                                            <div style="font-weight: 800; color: #0f172a;">{{ $c->lessons }} Lessons</div>
                                            <div style="font-size: 0.75rem; color: #64748b;">⏱️ {{ $c->duration ?: 'Self-Paced' }}</div>
                                        </td>

                                        <!-- Show / Hide Toggle Control -->
                                        <td style="padding: 1rem 1rem;">
                                            <div style="display: flex; align-items: center; gap: 10px;">
                                                <!-- The Toggle Button -->
                                                <button type="button" 
                                                        onclick="toggleCourseVisibility({{ $c->id }})" 
                                                        id="course-toggle-btn-{{ $c->id }}"
                                                        style="position: relative; width: 48px; height: 26px; border-radius: 20px; border: none; cursor: pointer; transition: background-color 0.25s ease; background-color: {{ $c->is_visible ? '#05B396' : '#cbd5e1' }}; padding: 2px;"
                                                        title="Click to toggle Show/Hide in My Course">
                                                    <span id="course-toggle-knob-{{ $c->id }}" style="position: absolute; top: 3px; left: {{ $c->is_visible ? '25px' : '3px' }}; width: 20px; height: 20px; border-radius: 50%; background: #ffffff; box-shadow: 0 1px 3px rgba(0,0,0,0.3); transition: left 0.25s ease;"></span>
                                                </button>

                                                <!-- Status Badge Text -->
                                                <div id="course-status-badge-{{ $c->id }}">
                                                    @if($c->is_visible)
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

                                        <!-- Action Buttons: Change Thumbnail, Edit, Delete -->
                                        <td style="padding: 1rem 1.4rem; text-align: right;">
                                            <div style="display: flex; gap: 6px; justify-content: flex-end; align-items: center; flex-wrap: wrap;">
                                                <!-- Change Thumbnail Button -->
                                                <button type="button" 
                                                        onclick="openThumbnailModal({{ $c->id }}, '{{ addslashes($c->title) }}', '{{ $thumbSrc ?: '' }}')" 
                                                        style="background: rgba(24, 119, 242, 0.1); border: 1.5px solid #1877f2; color: #1877f2; padding: 5px 10px; border-radius: 6px; font-weight: 700; font-size: 0.78rem; cursor: pointer; display: inline-flex; align-items: center; gap: 4px; transition: all 0.15s ease;"
                                                        onmouseover="this.style.background='#1877f2'; this.style.color='#ffffff';"
                                                        onmouseout="this.style.background='rgba(24, 119, 242, 0.1)'; this.style.color='#1877f2';"
                                                        title="Change course thumbnail image">
                                                    <span>🖼️ Change Thumbnail</span>
                                                </button>

                                                <!-- Edit Course Details Button -->
                                                <button type="button" 
                                                        onclick="openEditCourseModal({{ json_encode($c) }})" 
                                                        style="background: #f1f5f9; border: 1px solid #cbd5e1; color: #334155; padding: 5px 9px; border-radius: 6px; font-weight: 700; font-size: 0.78rem; cursor: pointer;"
                                                        title="Edit course details">
                                                    ✏️ Edit
                                                </button>

                                                <!-- Preview Direct Link -->
                                                <a href="{{ url('/my-courses/'.$c->slug) }}" target="_blank" style="background: #f8fafc; border: 1px solid #e2e8f0; color: #64748b; padding: 5px 8px; border-radius: 6px; text-decoration: none; font-size: 0.78rem; font-weight: 700;" title="Preview Player View">
                                                    👁️
                                                </a>

                                                <!-- Delete Button -->
                                                <form action="{{ route('admin.courses.destroy', $c->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete course \'{{ addslashes($c->title) }}\'?');" style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" style="background: #fee2e2; border: 1px solid #fca5a5; color: #dc2626; padding: 5px 8px; border-radius: 6px; font-size: 0.78rem; font-weight: 700; cursor: pointer;" title="Delete Course">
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

                    <!-- Mobile Cards View -->
                    <div class="admin-courses-mobile-list">
                        @foreach($courses as $c)
                            @php
                                $thumbSrc = $c->thumbnail ? (str_starts_with($c->thumbnail, 'http') ? $c->thumbnail : asset($c->thumbnail)) : null;
                            @endphp
                            <div id="course-mcard-{{ $c->id }}" style="background: #ffffff; border: 1.5px solid {{ $c->is_visible ? '#e2e8f0' : '#fde68a' }}; border-radius: 14px; padding: 1.1rem; box-shadow: 0 2px 10px rgba(0,0,0,0.03); display: flex; flex-direction: column; gap: 0.85rem;">
                                <!-- Top Row: Thumbnail + Title -->
                                <div style="display: flex; gap: 12px; align-items: flex-start;">
                                    <div style="position: relative; width: 68px; height: 44px; border-radius: 8px; overflow: hidden; flex-shrink: 0; box-shadow: 0 2px 6px rgba(0,0,0,0.15); border: 1.5px solid #cbd5e1; background: #0f172a; cursor: pointer;"
                                         onclick="openThumbnailModal({{ $c->id }}, '{{ addslashes($c->title) }}', '{{ $thumbSrc ?: '' }}')">
                                        @if($thumbSrc)
                                            <img src="{{ $thumbSrc }}" alt="{{ $c->title }}" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                                        @else
                                            <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: {{ $c->gradient ?: 'linear-gradient(135deg, #09090b, #1e1b4b)' }}; color: #ffd700; font-size: 0.62rem; font-weight: 800; text-align: center; padding: 2px;">
                                                {{ strtoupper(substr($c->banner_title ?: $c->title, 0, 8)) }}
                                            </div>
                                        @endif
                                    </div>
                                    <div style="flex: 1; min-width: 0;">
                                        <h4 style="margin: 0 0 3px; font-size: 0.95rem; font-weight: 800; color: #0f172a; line-height: 1.3;">
                                            {{ $c->title }}
                                        </h4>
                                        <div style="font-size: 0.74rem; color: #64748b; display: flex; flex-wrap: wrap; gap: 6px;">
                                            <span>{{ $c->category ?: 'Masterclass' }}</span>
                                            <span>•</span>
                                            <span>{{ $c->lessons }} Lessons</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Action Buttons Row for Mobile -->
                                <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
                                    <button type="button" 
                                            onclick="openThumbnailModal({{ $c->id }}, '{{ addslashes($c->title) }}', '{{ $thumbSrc ?: '' }}')"
                                            style="flex: 1; background: rgba(24, 119, 242, 0.1); border: 1.5px solid #1877f2; color: #1877f2; padding: 6px 10px; border-radius: 6px; font-size: 0.78rem; font-weight: 800; cursor: pointer; text-align: center;">
                                        🖼️ Change Thumbnail
                                    </button>
                                    <button type="button" 
                                            onclick="openEditCourseModal({{ json_encode($c) }})"
                                            style="background: #f1f5f9; border: 1px solid #cbd5e1; color: #334155; padding: 6px 12px; border-radius: 6px; font-size: 0.78rem; font-weight: 800; cursor: pointer;">
                                        ✏️ Edit
                                    </button>
                                </div>

                                <!-- Show/Hide Mobile Control Strip -->
                                <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 0.7rem; border-top: 1px solid #f1f5f9;">
                                    <div id="course-m-status-badge-{{ $c->id }}">
                                        @if($c->is_visible)
                                            <span style="display: inline-flex; align-items: center; gap: 4px; background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 800;">
                                                <span style="width: 6px; height: 6px; border-radius: 50%; background: #059669;"></span>
                                                👁️ Shown to Users
                                            </span>
                                        @else
                                            <span style="display: inline-flex; align-items: center; gap: 4px; background: #fef3c7; color: #b45309; border: 1px solid #fde68a; padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 800;">
                                                <span style="width: 6px; height: 6px; border-radius: 50%; background: #b45309;"></span>
                                                🙈 Hidden from Users
                                            </span>
                                        @endif
                                    </div>

                                    <!-- 1-Tap Toggle Button for Mobile -->
                                    <button type="button" 
                                            onclick="toggleCourseVisibility({{ $c->id }})" 
                                            id="course-m-toggle-btn-{{ $c->id }}"
                                            style="background: {{ $c->is_visible ? '#ecfdf5' : '#fef3c7' }}; color: {{ $c->is_visible ? '#059669' : '#b45309' }}; border: 1.5px solid {{ $c->is_visible ? '#a7f3d0' : '#fde68a' }}; padding: 7px 14px; border-radius: 8px; font-size: 0.8rem; font-weight: 800; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; min-height: 38px;">
                                        <span id="course-m-btn-text-{{ $c->id }}">{{ $c->is_visible ? 'Switch to Hide' : 'Switch to Show' }}</span>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </main>
    </div>
</div>

<!-- ================================================================= -->
<!-- 1. DEDICATED CHANGE THUMBNAIL MODAL                               -->
<!-- ================================================================= -->
<div id="thumbnailModal" class="admin-modal-overlay" style="display: none;">
    <div class="admin-modal-card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.2rem; border-bottom: 1px solid #e2e8f0; padding-bottom: 0.8rem;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <span style="font-size: 1.4rem;">🖼️</span>
                <div>
                    <h3 style="margin: 0; font-size: 1.15rem; font-weight: 800; color: #0f172a;">Change Course Thumbnail</h3>
                    <div id="modalCourseTitleLabel" style="font-size: 0.8rem; color: #64748b;">Course Title</div>
                </div>
            </div>
            <button type="button" onclick="closeThumbnailModal()" style="background: none; border: none; font-size: 1.6rem; color: #94a3b8; cursor: pointer; line-height: 1;">&times;</button>
        </div>

        <form id="thumbnailForm" method="POST" enctype="multipart/form-data" action="">
            @csrf
            <!-- Current / Live Preview Box -->
            <div style="margin-bottom: 1.25rem;">
                <label style="display: block; font-size: 0.82rem; font-weight: 800; color: #334155; margin-bottom: 0.4rem;">
                    Thumbnail Preview (16:9 Aspect Ratio)
                </label>
                <div style="width: 100%; aspect-ratio: 16 / 9; border-radius: 10px; overflow: hidden; background: #0f172a; border: 2px dashed #cbd5e1; display: flex; align-items: center; justify-content: center; position: relative;">
                    <img id="thumbLivePreviewImg" src="" alt="Thumbnail Preview" style="width: 100%; height: 100%; object-fit: cover; display: none;">
                    <div id="thumbNoPreviewPlaceholder" style="text-align: center; color: #94a3b8; padding: 1.5rem;">
                        <span style="font-size: 2.2rem; display: block; margin-bottom: 0.4rem;">📷</span>
                        <span style="font-size: 0.84rem; font-weight: 700;">No custom image selected yet</span>
                        <span style="font-size: 0.74rem; display: block; color: #64748b; margin-top: 2px;">Default luxury banner will be used on student portal</span>
                    </div>
                </div>
            </div>

            <!-- Option A: File Upload -->
            <div style="margin-bottom: 1.2rem;">
                <label style="display: block; font-size: 0.82rem; font-weight: 800; color: #334155; margin-bottom: 0.4rem;">
                    Option 1: Upload Image File from Device
                </label>
                <input type="file" name="thumbnail_file" id="modalThumbFileInput" accept="image/*" onchange="previewThumbnailFile(this)" style="width: 100%; padding: 0.55rem; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.84rem; background: #f8fafc; cursor: pointer;">
                <span style="font-size: 0.72rem; color: #64748b; display: block; margin-top: 3px;">Recommended: 1280x720 (16:9). PNG, JPG, WEBP, SVG up to 5MB.</span>
            </div>

            <!-- Option B: Image URL -->
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-size: 0.82rem; font-weight: 800; color: #334155; margin-bottom: 0.4rem;">
                    Option 2: Or Paste Direct Image URL
                </label>
                <input type="url" name="thumbnail_url" id="modalThumbUrlInput" placeholder="https://example.com/banner.jpg" oninput="previewThumbnailUrl(this.value)" style="width: 100%; padding: 0.6rem 0.9rem; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; outline: none; box-sizing: border-box;">
            </div>

            <!-- Actions -->
            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" onclick="closeThumbnailModal()" style="background: #f1f5f9; border: none; padding: 0.65rem 1.2rem; border-radius: 8px; font-weight: 700; color: #475569; cursor: pointer;">
                    Cancel
                </button>
                <button type="submit" style="background: #1877f2; color: #ffffff; border: none; padding: 0.65rem 1.5rem; border-radius: 8px; font-weight: 800; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 4px 12px rgba(24, 119, 242, 0.35);">
                    <span>Save &amp; Update Thumbnail</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ================================================================= -->
<!-- 2. UPLOAD NEW COURSE MODAL                                        -->
<!-- ================================================================= -->
<div id="createCourseModal" class="admin-modal-overlay" style="display: none;">
    <div class="admin-modal-card" style="max-width: 620px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.2rem; border-bottom: 1px solid #e2e8f0; padding-bottom: 0.8rem;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <span style="font-size: 1.4rem;">➕</span>
                <h3 style="margin: 0; font-size: 1.15rem; font-weight: 800; color: #0f172a;">Upload New Course</h3>
            </div>
            <button type="button" onclick="closeCreateCourseModal()" style="background: none; border: none; font-size: 1.6rem; color: #94a3b8; cursor: pointer; line-height: 1;">&times;</button>
        </div>

        <form method="POST" action="{{ route('admin.courses.store') }}" enctype="multipart/form-data">
            @csrf
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                <!-- Title -->
                <div style="grid-column: 1 / -1;">
                    <label style="display: block; font-size: 0.82rem; font-weight: 800; color: #334155; margin-bottom: 0.35rem;">
                        Course Title <span style="color: #ef4444;">*</span>
                    </label>
                    <input type="text" name="title" required placeholder="e.g. Advanced Meta Ads & Lead Funnels" style="width: 100%; padding: 0.6rem 0.9rem; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; box-sizing: border-box;">
                </div>

                <!-- Category -->
                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 800; color: #334155; margin-bottom: 0.35rem;">
                        Category
                    </label>
                    <input type="text" name="category" placeholder="e.g. Digital Marketing, Video Editing" style="width: 100%; padding: 0.6rem 0.9rem; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; box-sizing: border-box;">
                </div>

                <!-- Instructor -->
                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 800; color: #334155; margin-bottom: 0.35rem;">
                        Instructor Name
                    </label>
                    <input type="text" name="instructor" placeholder="e.g. Kunal Sharma" style="width: 100%; padding: 0.6rem 0.9rem; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; box-sizing: border-box;">
                </div>

                <!-- Lessons Count -->
                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 800; color: #334155; margin-bottom: 0.35rem;">
                        Number of Lessons
                    </label>
                    <input type="number" name="lessons" value="4" min="1" max="100" style="width: 100%; padding: 0.6rem 0.9rem; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; box-sizing: border-box;">
                </div>

                <!-- Duration -->
                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 800; color: #334155; margin-bottom: 0.35rem;">
                        Duration
                    </label>
                    <input type="text" name="duration" value="1h 30m" placeholder="e.g. 1h 30m" style="width: 100%; padding: 0.6rem 0.9rem; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; box-sizing: border-box;">
                </div>

                <!-- Video URL -->
                <div style="grid-column: 1 / -1;">
                    <label style="display: block; font-size: 0.82rem; font-weight: 800; color: #334155; margin-bottom: 0.35rem;">
                        Main Course Video URL (YouTube / Video Link)
                    </label>
                    <input type="url" name="video_url" placeholder="https://www.youtube.com/watch?v=..." style="width: 100%; padding: 0.6rem 0.9rem; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; box-sizing: border-box;">
                </div>

                <!-- Thumbnail Upload -->
                <div style="grid-column: 1 / -1;">
                    <label style="display: block; font-size: 0.82rem; font-weight: 800; color: #334155; margin-bottom: 0.35rem;">
                        Course Thumbnail (Image File)
                    </label>
                    <input type="file" name="thumbnail_file" accept="image/*" style="width: 100%; padding: 0.55rem; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.84rem; background: #f8fafc; box-sizing: border-box;">
                    <span style="font-size: 0.72rem; color: #64748b;">Or paste an image URL below:</span>
                    <input type="url" name="thumbnail_url" placeholder="https://..." style="width: 100%; margin-top: 4px; padding: 0.5rem 0.8rem; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.84rem; box-sizing: border-box;">
                </div>

                <!-- Visibility Checkbox -->
                <div style="grid-column: 1 / -1;">
                    <label style="display: inline-flex; align-items: center; gap: 8px; font-size: 0.88rem; font-weight: 700; color: #0f172a; cursor: pointer;">
                        <input type="checkbox" name="is_visible" value="1" checked style="width: 18px; height: 18px; accent-color: #05B396;">
                        <span>Show immediately in student "My Course" list</span>
                    </label>
                </div>
            </div>

            <!-- Actions -->
            <div style="display: flex; justify-content: flex-end; gap: 10px; border-top: 1px solid #f1f5f9; padding-top: 1rem;">
                <button type="button" onclick="closeCreateCourseModal()" style="background: #f1f5f9; border: none; padding: 0.65rem 1.2rem; border-radius: 8px; font-weight: 700; color: #475569; cursor: pointer;">
                    Cancel
                </button>
                <button type="submit" style="background: #7c3aed; color: #ffffff; border: none; padding: 0.65rem 1.5rem; border-radius: 8px; font-weight: 800; cursor: pointer; box-shadow: 0 4px 12px rgba(124, 58, 237, 0.35);">
                    Publish &amp; Upload Course
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ================================================================= -->
<!-- 3. EDIT COURSE DETAILS MODAL                                      -->
<!-- ================================================================= -->
<div id="editCourseModal" class="admin-modal-overlay" style="display: none;">
    <div class="admin-modal-card" style="max-width: 620px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.2rem; border-bottom: 1px solid #e2e8f0; padding-bottom: 0.8rem;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <span style="font-size: 1.4rem;">✏️</span>
                <h3 style="margin: 0; font-size: 1.15rem; font-weight: 800; color: #0f172a;">Edit Course Details</h3>
            </div>
            <button type="button" onclick="closeEditCourseModal()" style="background: none; border: none; font-size: 1.6rem; color: #94a3b8; cursor: pointer; line-height: 1;">&times;</button>
        </div>

        <form id="editCourseForm" method="POST" action="" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                <!-- Title -->
                <div style="grid-column: 1 / -1;">
                    <label style="display: block; font-size: 0.82rem; font-weight: 800; color: #334155; margin-bottom: 0.35rem;">
                        Course Title <span style="color: #ef4444;">*</span>
                    </label>
                    <input type="text" name="title" id="editCourseTitle" required style="width: 100%; padding: 0.6rem 0.9rem; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; box-sizing: border-box;">
                </div>

                <!-- Slug -->
                <div style="grid-column: 1 / -1;">
                    <label style="display: block; font-size: 0.82rem; font-weight: 800; color: #334155; margin-bottom: 0.35rem;">
                        URL Slug
                    </label>
                    <input type="text" name="slug" id="editCourseSlug" style="width: 100%; padding: 0.6rem 0.9rem; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; box-sizing: border-box;">
                </div>

                <!-- Category -->
                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 800; color: #334155; margin-bottom: 0.35rem;">
                        Category
                    </label>
                    <input type="text" name="category" id="editCourseCategory" style="width: 100%; padding: 0.6rem 0.9rem; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; box-sizing: border-box;">
                </div>

                <!-- Instructor -->
                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 800; color: #334155; margin-bottom: 0.35rem;">
                        Instructor
                    </label>
                    <input type="text" name="instructor" id="editCourseInstructor" style="width: 100%; padding: 0.6rem 0.9rem; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; box-sizing: border-box;">
                </div>

                <!-- Lessons -->
                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 800; color: #334155; margin-bottom: 0.35rem;">
                        Lessons
                    </label>
                    <input type="number" name="lessons" id="editCourseLessons" min="1" style="width: 100%; padding: 0.6rem 0.9rem; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; box-sizing: border-box;">
                </div>

                <!-- Duration -->
                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 800; color: #334155; margin-bottom: 0.35rem;">
                        Duration
                    </label>
                    <input type="text" name="duration" id="editCourseDuration" style="width: 100%; padding: 0.6rem 0.9rem; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; box-sizing: border-box;">
                </div>

                <!-- Video URL -->
                <div style="grid-column: 1 / -1;">
                    <label style="display: block; font-size: 0.82rem; font-weight: 800; color: #334155; margin-bottom: 0.35rem;">
                        Video URL
                    </label>
                    <input type="url" name="video_url" id="editCourseVideoUrl" style="width: 100%; padding: 0.6rem 0.9rem; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; box-sizing: border-box;">
                </div>

                <!-- Change Thumbnail in Edit -->
                <div style="grid-column: 1 / -1;">
                    <label style="display: block; font-size: 0.82rem; font-weight: 800; color: #334155; margin-bottom: 0.35rem;">
                        Update Thumbnail Image (Optional)
                    </label>
                    <input type="file" name="thumbnail_file" accept="image/*" style="width: 100%; padding: 0.55rem; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.84rem; background: #f8fafc; box-sizing: border-box;">
                    <input type="url" name="thumbnail_url" id="editCourseThumbnailUrl" placeholder="Or enter image URL..." style="width: 100%; margin-top: 4px; padding: 0.5rem 0.8rem; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.84rem; box-sizing: border-box;">
                </div>

                <!-- Visibility -->
                <div style="grid-column: 1 / -1;">
                    <label style="display: inline-flex; align-items: center; gap: 8px; font-size: 0.88rem; font-weight: 700; color: #0f172a; cursor: pointer;">
                        <input type="checkbox" name="is_visible" id="editCourseIsVisible" value="1" style="width: 18px; height: 18px; accent-color: #05B396;">
                        <span>Show in student "My Course" list</span>
                    </label>
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px; border-top: 1px solid #f1f5f9; padding-top: 1rem;">
                <button type="button" onclick="closeEditCourseModal()" style="background: #f1f5f9; border: none; padding: 0.65rem 1.2rem; border-radius: 8px; font-weight: 700; color: #475569; cursor: pointer;">
                    Cancel
                </button>
                <button type="submit" style="background: #1877f2; color: #ffffff; border: none; padding: 0.65rem 1.5rem; border-radius: 8px; font-weight: 800; cursor: pointer; box-shadow: 0 4px 12px rgba(24, 119, 242, 0.35);">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

@push('styles')
<style>
    .admin-mobile-cards-wrap, .admin-courses-mobile-list { display: none; }
    @media (max-width: 768px) {
        .admin-courses-desktop-table { display: none !important; }
        .admin-courses-mobile-list { display: flex !important; flex-direction: column; gap: 0.9rem; padding: 0.85rem; }
    }
    @media (max-width: 600px) {
        .admin-stats-grid {
            grid-template-columns: 1fr !important;
        }
    }
    @media (min-width: 769px) {
        .admin-courses-desktop-table { display: block !important; }
        .admin-courses-mobile-list { display: none !important; }
    }

    /* Modal Styling */
    .admin-modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.7);
        backdrop-filter: blur(4px);
        z-index: 10000;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1.5rem;
    }

    .admin-modal-card {
        background: #ffffff;
        border-radius: 16px;
        max-width: 520px;
        width: 100%;
        max-height: 90vh;
        overflow-y: auto;
        padding: 1.6rem;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.3);
    }
</style>
@endpush

@push('scripts')
<script>
    // -----------------------------------------------------------------
    // Visibility Toggle AJAX
    // -----------------------------------------------------------------
    function toggleCourseVisibility(courseId) {
        const btn = document.getElementById('course-toggle-btn-' + courseId);
        const knob = document.getElementById('course-toggle-knob-' + courseId);
        const badgeContainer = document.getElementById('course-status-badge-' + courseId);

        const mBtn = document.getElementById('course-m-toggle-btn-' + courseId);
        const mBtnText = document.getElementById('course-m-btn-text-' + courseId);
        const mBadge = document.getElementById('course-m-status-badge-' + courseId);
        const mCard = document.getElementById('course-mcard-' + courseId);

        if (btn) { btn.style.opacity = '0.6'; btn.disabled = true; }
        if (mBtn) { mBtn.style.opacity = '0.6'; mBtn.disabled = true; }

        fetch('{{ url("/admin/courses") }}/' + courseId + '/toggle-visibility', {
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
                            <span style="display: inline-flex; align-items: center; gap: 4px; background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 800;">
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
                            <span style="display: inline-flex; align-items: center; gap: 4px; background: #fef3c7; color: #b45309; border: 1px solid #fde68a; padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 800;">
                                <span style="width: 6px; height: 6px; border-radius: 50%; background: #b45309;"></span>
                                🙈 Hidden from Users
                            </span>`;
                    }
                    if (mCard) {
                        mCard.style.borderColor = '#fde68a';
                    }
                }
                showCourseLiveToast(data.message, '✅');
            } else {
                showCourseLiveToast('Could not toggle course visibility.', '⚠️');
            }
        })
        .catch(err => {
            if (btn) { btn.style.opacity = '1'; btn.disabled = false; }
            if (mBtn) { mBtn.style.opacity = '1'; mBtn.disabled = false; }
            showCourseLiveToast('Network error while toggling course.', '❌');
            console.error(err);
        });
    }

    function showCourseLiveToast(msg, icon) {
        const toast = document.getElementById('courseLiveToast');
        document.getElementById('courseToastMsg').innerText = msg;
        document.getElementById('courseToastIcon').innerText = icon || '✅';
        toast.style.display = 'flex';
        toast.style.opacity = '1';
        setTimeout(() => {
            toast.style.opacity = '0';
            setTimeout(() => { toast.style.display = 'none'; }, 300);
        }, 3200);
    }

    // -----------------------------------------------------------------
    // Thumbnail Modal Controls
    // -----------------------------------------------------------------
    function openThumbnailModal(courseId, courseTitle, currentThumbUrl) {
        document.getElementById('modalCourseTitleLabel').innerText = courseTitle;
        document.getElementById('thumbnailForm').action = '{{ url("/admin/courses") }}/' + courseId + '/thumbnail';
        
        const previewImg = document.getElementById('thumbLivePreviewImg');
        const placeholder = document.getElementById('thumbNoPreviewPlaceholder');
        const fileInput = document.getElementById('modalThumbFileInput');
        const urlInput = document.getElementById('modalThumbUrlInput');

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

        document.getElementById('thumbnailModal').style.display = 'flex';
    }

    function closeThumbnailModal() {
        document.getElementById('thumbnailModal').style.display = 'none';
    }

    function previewThumbnailFile(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.getElementById('thumbLivePreviewImg');
                img.src = e.target.result;
                img.style.display = 'block';
                document.getElementById('thumbNoPreviewPlaceholder').style.display = 'none';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function previewThumbnailUrl(val) {
        const trimmed = val.trim();
        const img = document.getElementById('thumbLivePreviewImg');
        const placeholder = document.getElementById('thumbNoPreviewPlaceholder');
        if (trimmed) {
            img.src = trimmed;
            img.style.display = 'block';
            placeholder.style.display = 'none';
        } else {
            img.style.display = 'none';
            placeholder.style.display = 'block';
        }
    }

    // -----------------------------------------------------------------
    // Create Course Modal Controls
    // -----------------------------------------------------------------
    function openCreateCourseModal() {
        document.getElementById('createCourseModal').style.display = 'flex';
    }

    function closeCreateCourseModal() {
        document.getElementById('createCourseModal').style.display = 'none';
    }

    // -----------------------------------------------------------------
    // Edit Course Modal Controls
    // -----------------------------------------------------------------
    function openEditCourseModal(course) {
        document.getElementById('editCourseForm').action = '{{ url("/admin/courses") }}/' + course.id;
        document.getElementById('editCourseTitle').value = course.title || '';
        document.getElementById('editCourseSlug').value = course.slug || '';
        document.getElementById('editCourseCategory').value = course.category || '';
        document.getElementById('editCourseInstructor').value = course.instructor || '';
        document.getElementById('editCourseLessons').value = course.lessons || 4;
        document.getElementById('editCourseDuration').value = course.duration || '1h 30m';
        document.getElementById('editCourseVideoUrl').value = course.video_url || '';
        document.getElementById('editCourseThumbnailUrl').value = course.thumbnail || '';
        document.getElementById('editCourseIsVisible').checked = Boolean(course.is_visible);

        document.getElementById('editCourseModal').style.display = 'flex';
    }

    function closeEditCourseModal() {
        document.getElementById('editCourseModal').style.display = 'none';
    }

    // Close on overlay backdrop click
    window.addEventListener('click', function(e) {
        if (e.target.classList.contains('admin-modal-overlay')) {
            e.target.style.display = 'none';
        }
    });
</script>
@endpush
@endsection
