@extends('layouts.app')

@section('title', ($course['title'] ?? 'Course Video') . ' — SkillLearner')

@section('content')
<div class="student-portal-wrapper">
    <!-- Top Mobile Quick Tab Slider -->
    @include('portal.mobile-nav', ['active' => 'courses'])

    <!-- Main Portal Grid -->
    <div class="portal-main-grid">
        <!-- Left Sidebar Card -->
        @include('portal.sidebar', ['active' => 'courses'])

        <!-- Right Content Area -->
        <main class="portal-content-area">
            <!-- Navigation & Breadcrumb Top Bar -->
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.5rem;">
                <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                    <a href="{{ url('/my-courses') }}" style="display: inline-flex; align-items: center; gap: 6px; background: #ffffff; border: 1.5px solid #cbd5e1; color: #334155; padding: 6px 14px; border-radius: 8px; font-weight: 700; font-size: 0.84rem; text-decoration: none; transition: all 0.15s ease;" onmouseover="this.style.borderColor='#1877f2'; this.style.color='#1877f2';" onmouseout="this.style.borderColor='#cbd5e1'; this.style.color='#334155';">
                        <span>⬅</span>
                        <span>Back to My Courses</span>
                    </a>
                    <span style="color: #94a3b8; font-size: 0.85rem;">•</span>
                    <span style="background: rgba(24, 119, 242, 0.1); color: #1877f2; font-size: 0.8rem; font-weight: 800; padding: 4px 12px; border-radius: 20px;">
                        🎓 {{ $course['title'] }}
                    </span>
                </div>

                <div style="font-size: 0.82rem; color: #64748b; font-weight: 700;">
                    <span id="lessonCounterText">Lesson {{ ($activeLessonIndex ?? 0) + 1 }} of {{ count($lessons) }}</span>
                </div>
            </div>

            <!-- Two-Card Layout: COURSE VIDEO (Left) + COURSE LESSONS (Right) (Matches Image 2 Exactly) -->
            <div class="course-player-stage-grid">
                
                <!-- ========================================================= -->
                <!-- LEFT CARD: COURSE VIDEO (Matches Image 2)                 -->
                <!-- ========================================================= -->
                <div class="course-player-box">
                    <h3 class="course-card-header-title">COURSE VIDEO</h3>

                    <!-- Video Screen Container -->
                    @php
                        $activeIsIframe = (bool) ($activeLesson['is_iframe'] ?? $course['is_iframe'] ?? true);
                        $activeEmbedUrl = $activeLesson['embed_url'] ?? $course['embed_url'] ?? '';
                        $activeVideoUrl = $activeLesson['video_url'] ?? $course['video_url'] ?? '';
                        $activePosterUrl = $activeLesson['thumbnail_image'] ?? $course['thumbnail_url'] ?? '';
                    @endphp
                    <div class="video-screen-container">
                        <iframe id="activeCourseIframe"
                                src="{{ $activeIsIframe ? $activeEmbedUrl : '' }}"
                                style="display: {{ $activeIsIframe ? 'block' : 'none' }};"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen>
                        </iframe>
                        <video id="activeCourseVideo"
                               controls
                               poster="{{ $activePosterUrl }}"
                               style="display: {{ $activeIsIframe ? 'none' : 'block' }}; width: 100%; height: 100%; object-fit: cover;">
                            @if(! $activeIsIframe && $activeVideoUrl)
                                <source id="activeCourseVideoSource" src="{{ $activeVideoUrl }}" type="video/mp4">
                            @else
                                <source id="activeCourseVideoSource" src="" type="video/mp4">
                            @endif
                            Your browser does not support HTML5 video.
                        </video>

                        <!-- Anti-Piracy Watermark -->
                        <div id="coursePlayerDrmWatermark" class="player-floating-drm">
                            SKILLLEARNER • {{ session('user.name', 'Student') }} • {{ session('user.affiliate_id', 'SL-STUDENT') }}
                        </div>
                    </div>

                    <!-- Certificate Unlock / Download Area (Only unlocks when ALL videos are watched) -->
                    @php
                        $watchedIds = $watchedVideoIds ?? [];
                        $totalLessonsCount = count($lessons);
                        $watchedCount = count($watchedIds);
                        $isCourseCompleted = !empty($allVideosCompleted);
                        $studentDisplayName = Auth::user()?->name ?? session('user.name', 'Student');
                    @endphp
                    <div id="certificateActionWrap" style="margin-top: 1.25rem;">
                        @if($isCourseCompleted)
                            <button type="button" id="downloadCertificateBtn" onclick="openCertificateModal()" class="btn-download-certificate" style="margin-top: 0; background: linear-gradient(135deg, #059669 0%, #047857 100%); box-shadow: 0 4px 14px rgba(5, 150, 105, 0.35);">
                                <span>🎓 DOWNLOAD CERTIFICATE</span>
                            </button>
                        @else
                            <div id="certificateLockedBox" style="background: #f8fafc; border: 1.5px dashed #cbd5e1; border-radius: 10px; padding: 0.9rem 1rem;">
                                <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px; flex-wrap: wrap; margin-bottom: 6px;">
                                    <span style="font-size: 0.85rem; font-weight: 800; color: #334155;">
                                        🔒 Watch all course videos to unlock Certificate
                                    </span>
                                    <span id="certificateProgressText" style="font-size: 0.78rem; font-weight: 800; color: #059669; background: #ecfdf5; border: 1px solid #a7f3d0; padding: 2px 9px; border-radius: 20px;">
                                        {{ $watchedCount }} / {{ $totalLessonsCount }} Watched
                                    </span>
                                </div>
                                <div style="width: 100%; height: 7px; background: #e2e8f0; border-radius: 99px; overflow: hidden;">
                                    <div id="certificateProgressBar" style="width: {{ $totalLessonsCount > 0 ? round(($watchedCount / $totalLessonsCount) * 100) : 0 }}%; height: 100%; background: linear-gradient(90deg, #05B396, #059669); transition: width 0.35s ease;"></div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- ========================================================= -->
                <!-- RIGHT CARD: COURSE LESSONS SUBMENU (Matches Image 2)       -->
                <!-- ========================================================= -->
                <div class="course-lessons-box">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; gap: 8px;">
                        <h3 class="course-card-header-title" style="margin: 0;">COURSE LESSONS</h3>
                        <span id="lessonsProgressBadge" style="font-size: 0.74rem; font-weight: 800; color: #047857; background: #ecfdf5; border: 1px solid #a7f3d0; padding: 3px 9px; border-radius: 20px;">
                            ✓ {{ $watchedCount }}/{{ $totalLessonsCount }} Completed
                        </span>
                    </div>

                    <!-- Lessons List: Outlined Rounded Rectangles (Matches Image 2) -->
                    <div class="lessons-vertical-menu" id="lessonsMenuContainer">
                        @foreach($lessons as $idx => $l)
                            @php
                                $isActive = ($idx === ($activeLessonIndex ?? 0));
                                $isWatched = in_array((int) ($l['id'] ?? 0), $watchedIds, true);
                            @endphp
                            <button type="button" 
                                    class="lesson-item-btn {{ $isActive ? 'active' : '' }}" 
                                    id="lesson-btn-{{ $idx }}"
                                    onclick="switchLesson({{ $idx }})">
                                <span class="lesson-name-text">{{ $l['title'] }}</span>
                                <span id="watched-badge-{{ $idx }}" style="font-size: 0.72rem; font-weight: 800; color: #059669; background: #ecfdf5; border: 1px solid #a7f3d0; padding: 2px 7px; border-radius: 99px; display: {{ $isWatched ? 'inline-flex' : 'none' }}; flex-shrink: 0;">
                                    ✓ Watched
                                </span>
                            </button>
                        @endforeach
                    </div>

                    <!-- Prev & Next Bottom Navigation (Matches Image 2) -->
                    <div class="lessons-bottom-nav">
                        <button type="button" onclick="navigatePrevLesson()" id="btnPrevLesson" class="btn-nav-pagination">
                            Prev
                        </button>
                        <button type="button" onclick="navigateNextLesson()" id="btnNextLesson" class="btn-nav-pagination">
                            Next
                        </button>
                    </div>
                </div>

            </div>
        </main>
    </div>
</div>

<!-- ================================================================= -->
<!-- OFFICIAL VERIFIED COURSE CERTIFICATE MODAL                        -->
<!-- ================================================================= -->
<div id="certificateModal" class="certificate-modal-overlay" style="display: none;">
    <div class="certificate-modal-content" style="max-width: 820px;">
        <div class="no-print" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; border-bottom: 1px solid #e2e8f0; padding-bottom: 0.75rem;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <span style="font-size: 1.4rem;">🎖️</span>
                <h3 style="margin: 0; font-size: 1.15rem; font-weight: 800; color: #0f172a;">Course Completion Certificate</h3>
            </div>
            <button type="button" onclick="closeCertificateModal()" style="background: none; border: none; font-size: 1.6rem; color: #94a3b8; cursor: pointer; line-height: 1;">&times;</button>
        </div>

        <!-- Printable SkillLearner Certificate Matching Uploaded Template -->
        <div id="printableCertificateCard" class="sl-cert-canvas">
            <!-- Outer & Inner Gold Border -->
            <div class="sl-cert-gold-border"></div>

            <!-- Top-Left Emerald & Gold Corner Swoosh -->
            <svg class="sl-cert-corner-tl" viewBox="0 0 260 190" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M0,0 L240,0 C175,38 95,62 0,145 Z" fill="#034d39"/>
                <path d="M0,120 C75,65 150,30 220,0 L255,0 C180,45 95,88 0,170 Z" fill="url(#goldGradTL)"/>
                <path d="M0,0 L165,0 C115,28 55,48 0,100 Z" fill="#066147"/>
                <defs>
                    <linearGradient id="goldGradTL" x1="0" y1="150" x2="240" y2="0" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#b8860b"/>
                        <stop offset="45%" stop-color="#f7dc6f"/>
                        <stop offset="100%" stop-color="#c9971c"/>
                    </linearGradient>
                </defs>
            </svg>

            <!-- Bottom-Right Emerald & Gold Corner Swoosh -->
            <svg class="sl-cert-corner-br" viewBox="0 0 260 190" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M260,190 L20,190 C85,152 165,128 260,45 Z" fill="#034d39"/>
                <path d="M260,70 C185,125 110,160 40,190 L5,190 C80,145 165,102 260,20 Z" fill="url(#goldGradBR)"/>
                <path d="M260,190 L95,190 C145,162 205,142 260,90 Z" fill="#066147"/>
                <defs>
                    <linearGradient id="goldGradBR" x1="260" y1="40" x2="20" y2="190" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#b8860b"/>
                        <stop offset="45%" stop-color="#f7dc6f"/>
                        <stop offset="100%" stop-color="#c9971c"/>
                    </linearGradient>
                </defs>
            </svg>

            <!-- Soft Sage Background Waves -->
            <svg class="sl-cert-bg-waves" viewBox="0 0 800 560" preserveAspectRatio="none" aria-hidden="true">
                <path d="M0,130 C220,70 520,210 800,110 L800,0 L0,0 Z" fill="rgba(5,179,150,0.045)"/>
                <path d="M0,450 C280,380 540,510 800,400 L800,560 L0,560 Z" fill="rgba(5,179,150,0.045)"/>
            </svg>

            <div class="sl-cert-inner">
                <!-- Brand Header -->
                <div class="sl-cert-brand-wrap">
                    <img src="{{ asset('images/logo.png') }}" alt="SkillLearner" class="sl-cert-logo" onerror="this.style.display='none'">
                    <div class="sl-cert-tagline-row">
                        <span class="sl-cert-tag-line"></span>
                        <span class="sl-cert-tagline">BUILD SKILLS &nbsp;|&nbsp; BUILD FUTURE</span>
                        <span class="sl-cert-tag-line"></span>
                    </div>
                </div>

                <!-- CERTIFICATE Heading with Gold Laurels -->
                <div class="sl-cert-title-row">
                    <span class="sl-cert-laurel" aria-hidden="true">🌿</span>
                    <h2 class="sl-cert-main-heading">CERTIFICATE</h2>
                    <span class="sl-cert-laurel sl-cert-laurel-right" aria-hidden="true">🌿</span>
                </div>

                <!-- Gold Ribbon Banner: OF COMPLETION -->
                <div class="sl-cert-ribbon-banner">
                    <span>OF COMPLETION</span>
                </div>

                <p class="sl-cert-intro-text">This is to proudly certify that</p>

                <!-- Dynamic Student Name -->
                <div class="sl-cert-student-name-wrap">
                    <div class="sl-cert-student-name" id="certDynamicStudentName">{{ $studentDisplayName }}</div>
                    <div class="sl-cert-name-underline"></div>
                </div>

                <!-- Dynamic Course Name Body Text -->
                <p class="sl-cert-body-text">
                    has successfully completed the <strong>&ldquo;<span id="certDynamicCourseTitle">{{ $course['title'] }}</span>&rdquo;</strong> on SkillLearner.<br>
                    We appreciate the dedication, hard work and commitment shown throughout the course.
                </p>

                <!-- Footer: Signatures & Center Gold Seal -->
                <div class="sl-cert-footer-row">
                    <div class="sl-cert-sig-col">
                        <div class="sl-cert-sig-script">Adarsh Pandey</div>
                        <div class="sl-cert-sig-line"></div>
                        <div class="sl-cert-sig-name">Adarsh Pandey</div>
                        <div class="sl-cert-sig-role">Founder &amp; CEO</div>
                    </div>

                    <div class="sl-cert-seal-col" aria-hidden="true">
                        <svg width="78" height="92" viewBox="0 0 80 96" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <polygon points="26,56 18,92 31,82 38,93 40,60" fill="#d4a017"/>
                            <polygon points="54,56 62,92 49,82 42,93 40,60" fill="#e6b82e"/>
                            <circle cx="40" cy="38" r="29" fill="url(#sealGold)" stroke="#b8860b" stroke-width="2" stroke-dasharray="4 2"/>
                            <circle cx="40" cy="38" r="21" fill="#064e3b" stroke="#f7dc6f" stroke-width="1.5"/>
                            <!-- Graduation Cap Icon -->
                            <polygon points="40,27 25,34 40,41 55,34" fill="#ffffff"/>
                            <path d="M31,37 L31,44 C31,46 49,46 49,44 L49,37" stroke="#ffffff" stroke-width="1.8" fill="none"/>
                            <line x1="53" y1="35" x2="53" y2="45" stroke="#f7dc6f" stroke-width="1.6"/>
                            <defs>
                                <radialGradient id="sealGold" cx="50%" cy="40%" r="55%">
                                    <stop offset="0%" stop-color="#fef08a"/>
                                    <stop offset="60%" stop-color="#eab308"/>
                                    <stop offset="100%" stop-color="#a16207"/>
                                </radialGradient>
                            </defs>
                        </svg>
                    </div>

                    <div class="sl-cert-sig-col">
                        <div class="sl-cert-sig-script">Ravi Gond</div>
                        <div class="sl-cert-sig-line"></div>
                        <div class="sl-cert-sig-name">Ravi Gond</div>
                        <div class="sl-cert-sig-role">Co-Founder</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Actions -->
        <div class="no-print" style="display: flex; justify-content: flex-end; gap: 10px; flex-wrap: wrap;">
            <button type="button" onclick="closeCertificateModal()" style="background: #f1f5f9; border: none; padding: 0.65rem 1.3rem; border-radius: 8px; font-weight: 700; color: #475569; cursor: pointer;">
                Close
            </button>
            <button type="button" onclick="downloadCertificatePng()" style="background: #059669; color: #ffffff; border: none; padding: 0.65rem 1.4rem; border-radius: 8px; font-weight: 800; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                <span>⬇️ Download Certificate (PNG)</span>
            </button>
            <button type="button" onclick="window.print()" style="background: #1877f2; color: #ffffff; border: none; padding: 0.65rem 1.4rem; border-radius: 8px; font-weight: 800; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                <span>🖨️ Print / Save as PDF</span>
            </button>
        </div>
    </div>
</div>
            </button>
        </div>
    </div>
</div>

@push('styles')
<style>
    /* Two-Card Side-by-Side Layout (Matches Image 2) */
    .course-player-stage-grid {
        display: grid;
        grid-template-columns: 1.65fr 1.35fr;
        gap: 1.5rem;
        align-items: flex-start;
    }

    /* Left Card: Course Video */
    .course-player-box {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 14px;
        padding: 1.4rem;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.02);
    }

    /* Right Card: Course Lessons */
    .course-lessons-box {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 14px;
        padding: 1.4rem;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.02);
    }

    .course-card-header-title {
        font-size: 0.96rem;
        font-weight: 800;
        color: #0f172a;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        margin: 0 0 1rem;
    }

    /* Video Player Screen */
    .video-screen-container {
        position: relative;
        background: #000000;
        border-radius: 10px;
        overflow: hidden;
        aspect-ratio: 16 / 9;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
    }

    .video-screen-container iframe,
    .video-screen-container video {
        width: 100%;
        height: 100%;
        border: none;
        display: block;
    }

    /* Anti-Piracy Watermark */
    .player-floating-drm {
        position: absolute;
        top: 14px;
        left: 14px;
        color: rgba(255, 255, 255, 0.35);
        font-weight: 800;
        font-size: 0.78rem;
        pointer-events: none;
        text-shadow: 0 0 4px rgba(0, 0, 0, 0.9);
        z-index: 40;
        transition: all 2.5s ease-in-out;
    }

    /* Download Certificate Button (Matches Image 2) */
    .btn-download-certificate {
        width: 100%;
        margin-top: 1.25rem;
        background: #1877f2;
        color: #ffffff;
        border: none;
        padding: 0.75rem 1rem;
        border-radius: 8px;
        font-weight: 800;
        font-size: 0.88rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-shadow: 0 4px 12px rgba(24, 119, 242, 0.35);
        transition: background-color 0.15s ease, transform 0.15s ease;
    }

    .btn-download-certificate:hover {
        background: #1464cc;
        transform: translateY(-1px);
    }

    /* Lessons Submenu: Outlined Rounded Pill Boxes (Matches Image 2) */
    .lessons-vertical-menu {
        display: flex;
        flex-direction: column;
        gap: 0.65rem;
        max-height: 480px;
        overflow-y: auto;
        padding-right: 4px;
    }

    .lesson-item-btn {
        width: 100%;
        text-align: left;
        padding: 0.72rem 1rem;
        border-radius: 8px;
        border: 1.5px solid #cbd5e1;
        background: #ffffff;
        color: #0f172a;
        font-size: 0.88rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s ease;
        outline: none;
        font-family: inherit;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-sizing: border-box;
    }

    .lesson-item-btn:hover {
        border-color: #94a3b8;
        background: #f8fafc;
    }

    .lesson-item-btn.active {
        border-color: #1877f2;
        background: #eff6ff;
        color: #1877f2;
        box-shadow: 0 0 0 1px #1877f2;
    }

    .lesson-active-indicator {
        font-size: 0.72rem;
        color: #1877f2;
        font-weight: 900;
    }

    /* Prev & Next Navigation (Matches Image 2) */
    .lessons-bottom-nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 1.4rem;
        padding-top: 0.9rem;
        border-top: 1px solid #f1f5f9;
    }

    .btn-nav-pagination {
        border: 1.5px solid #cbd5e1;
        background: #ffffff;
        color: #475569;
        padding: 6px 18px;
        border-radius: 6px;
        font-weight: 700;
        font-size: 0.85rem;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .btn-nav-pagination:hover:not(:disabled) {
        border-color: #1877f2;
        color: #1877f2;
        background: #eff6ff;
    }

    .btn-nav-pagination:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    /* Certificate Modal */
    .certificate-modal-overlay {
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

    .certificate-modal-content {
        background: #ffffff;
        border-radius: 16px;
        max-width: 680px;
        width: 100%;
        max-height: 90vh;
        overflow-y: auto;
        padding: 1.8rem;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.3);
    }

    @media (max-width: 900px) {
        .course-player-stage-grid {
            grid-template-columns: 1fr !important;
            gap: 1.25rem !important;
        }
    }

    /* SkillLearner Certificate Styling */
    @import url('https://fonts.googleapis.com/css2?family=Great+Vibes&family=Playfair+Display:wght@700;900&display=swap');

    .sl-cert-canvas {
        position: relative;
        background: #ffffff;
        padding: 2.3rem 2.2rem 1.9rem;
        border-radius: 8px;
        text-align: center;
        overflow: hidden;
        box-shadow: 0 12px 35px rgba(2, 76, 56, 0.14);
        margin-bottom: 1.25rem;
        border: 2px solid #d4af37;
    }

    .sl-cert-gold-border {
        position: absolute;
        inset: 7px;
        border: 1.5px solid #d4af37;
        pointer-events: none;
        z-index: 3;
    }

    .sl-cert-corner-tl {
        position: absolute;
        top: 0;
        left: 0;
        width: 175px;
        height: 128px;
        pointer-events: none;
        z-index: 2;
    }

    .sl-cert-corner-br {
        position: absolute;
        bottom: 0;
        right: 0;
        width: 175px;
        height: 128px;
        pointer-events: none;
        z-index: 2;
    }

    .sl-cert-bg-waves {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 1;
    }

    .sl-cert-inner {
        position: relative;
        z-index: 4;
    }

    .sl-cert-brand-wrap {
        display: flex;
        flex-direction: column;
        align-items: center;
        margin-bottom: 0.65rem;
    }

    .sl-cert-logo {
        height: 52px;
        width: auto;
        object-fit: contain;
        margin-bottom: 4px;
    }

    .sl-cert-tagline-row {
        display: flex;
        align-items: center;
        gap: 8px;
        justify-content: center;
    }

    .sl-cert-tag-line {
        width: 28px;
        height: 2px;
        background: #d4af37;
        display: inline-block;
    }

    .sl-cert-tagline {
        font-size: 0.68rem;
        font-weight: 800;
        letter-spacing: 1.2px;
        color: #064e3b;
    }

    .sl-cert-title-row {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 14px;
        margin: 0.35rem 0 0.45rem;
    }

    .sl-cert-main-heading {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: clamp(1.6rem, 4vw, 2.35rem);
        font-weight: 900;
        color: #033d2e;
        letter-spacing: 3px;
        margin: 0;
        line-height: 1;
    }

    .sl-cert-laurel {
        font-size: 1.6rem;
        color: #d4af37;
        filter: sepia(1) saturate(3) hue-rotate(5deg);
    }

    .sl-cert-laurel-right {
        display: inline-block;
        transform: scaleX(-1);
    }

    .sl-cert-ribbon-banner {
        display: inline-block;
        background: linear-gradient(90deg, #c9971c 0%, #f7dc6f 50%, #c9971c 100%);
        color: #0f172a;
        font-weight: 900;
        font-size: 0.85rem;
        letter-spacing: 2.5px;
        padding: 5px 34px;
        clip-path: polygon(0 0, 100% 0, 94% 50%, 100% 100%, 0 100%, 6% 50%);
        margin-bottom: 0.85rem;
    }

    .sl-cert-intro-text {
        font-size: 0.92rem;
        color: #1e293b;
        font-weight: 600;
        margin: 0 0 0.35rem;
    }

    .sl-cert-student-name-wrap {
        max-width: 440px;
        margin: 0 auto 0.85rem;
    }

    .sl-cert-student-name {
        font-family: 'Great Vibes', 'Brush Script MT', Georgia, serif;
        font-size: clamp(1.9rem, 4.5vw, 2.6rem);
        color: #033d2e;
        line-height: 1.15;
        padding: 0 10px;
    }

    .sl-cert-name-underline {
        height: 1.5px;
        background: linear-gradient(90deg, transparent, #c9971c, transparent);
        margin-top: 3px;
    }

    .sl-cert-body-text {
        font-size: 0.88rem;
        color: #1e293b;
        max-width: 560px;
        margin: 0 auto 1.3rem;
        line-height: 1.55;
    }

    .sl-cert-footer-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        max-width: 560px;
        margin: 0 auto;
        gap: 1rem;
    }

    .sl-cert-sig-col {
        flex: 1;
        text-align: center;
    }

    .sl-cert-sig-script {
        font-family: 'Great Vibes', 'Brush Script MT', cursive;
        font-size: 1.35rem;
        color: #0f172a;
        line-height: 1.1;
    }

    .sl-cert-sig-line {
        height: 1px;
        background: #c9971c;
        margin: 4px auto 5px;
        width: 85%;
    }

    .sl-cert-sig-name {
        font-size: 0.86rem;
        font-weight: 800;
        color: #033d2e;
    }

    .sl-cert-sig-role {
        font-size: 0.72rem;
        color: #334155;
        font-weight: 600;
    }

    .sl-cert-seal-col {
        flex-shrink: 0;
    }

    @media print {
        body * {
            visibility: hidden;
        }
        #printableCertificateCard, #printableCertificateCard * {
            visibility: visible;
        }
        #printableCertificateCard {
            position: fixed;
            left: 0;
            top: 0;
            width: 100%;
            margin: 0;
            box-shadow: none;
        }
        .no-print {
            display: none !important;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    // Lessons JSON Array & Completion State from PHP
    const courseLessons = @json($lessons);
    const courseSlug = @json($course['slug'] ?? '');
    const courseTitleForCert = @json($course['title'] ?? 'SkillLearner Course');
    const studentNameForCert = @json($studentDisplayName);
    const logoAssetUrl = @json(asset('images/logo.png'));
    const watchedVideoSet = new Set(@json($watchedVideoIds ?? []).map(Number));
    let currentLessonIdx = {{ $activeLessonIndex ?? 0 }};
    let ytPlayerInstance = null;
    let ytApiRequested = false;

    function extractYouTubeId(url) {
        if (!url) return null;
        const m = url.match(/(?:youtube\.com\/(?:watch\?v=|shorts\/|embed\/)|youtu\.be\/)([a-zA-Z0-9_-]+)/i);
        return m ? m[1] : null;
    }

    function initOrUpdateYouTubePlayer(embedUrl) {
        const videoId = extractYouTubeId(embedUrl);
        if (!videoId) return;

        if (!ytApiRequested) {
            ytApiRequested = true;
            const tag = document.createElement('script');
            tag.src = 'https://www.youtube.com/iframe_api';
            document.head.appendChild(tag);
        }

        if (ytPlayerInstance && typeof ytPlayerInstance.loadVideoById === 'function') {
            ytPlayerInstance.loadVideoById(videoId);
            return;
        }

        const bindYt = () => {
            if (!window.YT || !window.YT.Player) return;
            ytPlayerInstance = new window.YT.Player('activeCourseIframe', {
                events: {
                    onStateChange: function(event) {
                        if (event.data === window.YT.PlayerState.ENDED) {
                            const active = courseLessons[currentLessonIdx];
                            if (active && active.id) {
                                markLessonWatched(active.id);
                            }
                        }
                    }
                }
            });
        };

        if (window.YT && window.YT.Player) {
            bindYt();
        } else {
            window.onYouTubeIframeAPIReady = bindYt;
        }
    }

    async function markLessonWatched(videoId, watchedSeconds = 0) {
        if (!videoId) return;

        try {
            const resp = await fetch('/my-courses/videos/' + videoId + '/complete', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    course_slug: courseSlug,
                    watched_seconds: Math.floor(watchedSeconds || 0),
                }),
            });

            if (!resp.ok) return;
            const data = await resp.json();
            if (!data.success) return;

            watchedVideoSet.add(Number(videoId));
            if (Array.isArray(data.watched_video_ids)) {
                data.watched_video_ids.forEach(id => watchedVideoSet.add(Number(id)));
            }

            refreshLessonProgressUi(Boolean(data.all_completed));
        } catch (err) {
            // Ignore transient network errors
        }
    }

    function refreshLessonProgressUi(allCompleted) {
        const total = courseLessons.length;
        const doneCount = courseLessons.filter(l => watchedVideoSet.has(Number(l.id))).length;

        courseLessons.forEach((l, idx) => {
            const badge = document.getElementById('watched-badge-' + idx);
            if (badge) {
                badge.style.display = watchedVideoSet.has(Number(l.id)) ? 'inline-flex' : 'none';
            }
        });

        const headerBadge = document.getElementById('lessonsProgressBadge');
        if (headerBadge) {
            headerBadge.innerText = '✓ ' + doneCount + '/' + total + ' Completed';
        }

        const progText = document.getElementById('certificateProgressText');
        if (progText) {
            progText.innerText = doneCount + ' / ' + total + ' Watched';
        }

        const progBar = document.getElementById('certificateProgressBar');
        if (progBar) {
            progBar.style.width = (total > 0 ? Math.round((doneCount / total) * 100) : 0) + '%';
        }

        if (allCompleted || (total > 0 && doneCount >= total)) {
            const wrap = document.getElementById('certificateActionWrap');
            if (wrap && !document.getElementById('downloadCertificateBtn')) {
                const unlockBtn = document.createElement('button');
                unlockBtn.type = 'button';
                unlockBtn.id = 'downloadCertificateBtn';
                unlockBtn.className = 'btn-download-certificate';
                unlockBtn.style.marginTop = '0';
                unlockBtn.style.background = 'linear-gradient(135deg, #059669 0%, #047857 100%)';
                unlockBtn.style.boxShadow = '0 4px 14px rgba(5, 150, 105, 0.35)';
                unlockBtn.onclick = openCertificateModal;
                unlockBtn.textContent = '🎓 DOWNLOAD ' + 'CERTIFICATE';
                wrap.replaceChildren(unlockBtn);
            }
        }
    }

    function switchLesson(idx) {
        if (idx < 0 || idx >= courseLessons.length) return;
        currentLessonIdx = idx;
        const lesson = courseLessons[idx];

        const iframe = document.getElementById('activeCourseIframe');
        const videoEl = document.getElementById('activeCourseVideo');
        const videoSrc = document.getElementById('activeCourseVideoSource');
        const isIframe = lesson.is_iframe !== false;

        if (isIframe) {
            if (videoEl) {
                videoEl.pause();
                videoEl.style.display = 'none';
            }
            if (iframe) {
                iframe.style.display = 'block';
                if (extractYouTubeId(lesson.embed_url) && ytPlayerInstance && typeof ytPlayerInstance.loadVideoById === 'function') {
                    ytPlayerInstance.loadVideoById(extractYouTubeId(lesson.embed_url));
                } else {
                    iframe.src = lesson.embed_url || '';
                    initOrUpdateYouTubePlayer(lesson.embed_url);
                }
            }
        } else {
            if (iframe) {
                iframe.src = '';
                iframe.style.display = 'none';
            }
            if (videoEl) {
                if (lesson.thumbnail_image) {
                    videoEl.poster = lesson.thumbnail_image;
                }
                if (videoSrc) {
                    videoSrc.src = lesson.video_url || '';
                }
                videoEl.load();
                videoEl.style.display = 'block';
            }
        }

        // Update Title & Duration
        const titleEl = document.getElementById('currentLessonDisplayTitle');
        if (titleEl) titleEl.innerText = lesson.title;

        const durEl = document.getElementById('currentLessonDisplayDuration');
        if (durEl) durEl.innerText = '⏱️ ' + (lesson.duration || '15m');

        const counterEl = document.getElementById('lessonCounterText');
        if (counterEl) counterEl.innerText = 'Lesson ' + (idx + 1) + ' of ' + courseLessons.length;

        // Update Active Button styling
        courseLessons.forEach((_, i) => {
            const btn = document.getElementById('lesson-btn-' + i);
            const ind = document.getElementById('indicator-' + i);
            if (btn) {
                if (i === idx) {
                    btn.classList.add('active');
                } else {
                    btn.classList.remove('active');
                }
            }
            if (ind) {
                ind.style.display = (i === idx) ? 'inline-block' : 'none';
            }
        });

        // Update Prev / Next state
        updateNavState();
    }

    function navigatePrevLesson() {
        if (currentLessonIdx > 0) {
            switchLesson(currentLessonIdx - 1);
        }
    }

    function navigateNextLesson() {
        if (currentLessonIdx < courseLessons.length - 1) {
            switchLesson(currentLessonIdx + 1);
        }
    }

    function updateNavState() {
        const prevBtn = document.getElementById('btnPrevLesson');
        const nextBtn = document.getElementById('btnNextLesson');
        if (prevBtn) prevBtn.disabled = (currentLessonIdx <= 0);
        if (nextBtn) nextBtn.disabled = (currentLessonIdx >= courseLessons.length - 1);
    }

    // Modal Control
    function openCertificateModal() {
        const modal = document.getElementById('certificateModal');
        if (modal) modal.style.display = 'flex';
    }

    function closeCertificateModal() {
        const modal = document.getElementById('certificateModal');
        if (modal) modal.style.display = 'none';
    }

    function downloadCertificatePng() {
        const canvas = document.createElement('canvas');
        canvas.width = 1600;
        canvas.height = 1130;
        const ctx = canvas.getContext('2d');
        if (!ctx) {
            window.print();
            return;
        }

        // White background + soft corner tint
        ctx.fillStyle = '#ffffff';
        ctx.fillRect(0, 0, canvas.width, canvas.height);

        // Top-Left Emerald Swoosh
        ctx.fillStyle = '#034d39';
        ctx.beginPath();
        ctx.moveTo(0, 0);
        ctx.lineTo(420, 0);
        ctx.bezierCurveTo(280, 70, 150, 120, 0, 260);
        ctx.closePath();
        ctx.fill();

        const goldTL = ctx.createLinearGradient(0, 270, 440, 0);
        goldTL.addColorStop(0, '#b8860b');
        goldTL.addColorStop(0.5, '#f7dc6f');
        goldTL.addColorStop(1, '#c9971c');
        ctx.fillStyle = goldTL;
        ctx.beginPath();
        ctx.moveTo(0, 220);
        ctx.bezierCurveTo(130, 120, 260, 60, 390, 0);
        ctx.lineTo(450, 0);
        ctx.bezierCurveTo(310, 80, 160, 160, 0, 300);
        ctx.closePath();
        ctx.fill();

        // Bottom-Right Emerald Swoosh
        ctx.fillStyle = '#034d39';
        ctx.beginPath();
        ctx.moveTo(1600, 1130);
        ctx.lineTo(1180, 1130);
        ctx.bezierCurveTo(1320, 1060, 1450, 1010, 1600, 870);
        ctx.closePath();
        ctx.fill();

        ctx.fillStyle = goldTL;
        ctx.beginPath();
        ctx.moveTo(1600, 910);
        ctx.bezierCurveTo(1470, 1010, 1340, 1070, 1210, 1130);
        ctx.lineTo(1150, 1130);
        ctx.bezierCurveTo(1290, 1050, 1440, 970, 1600, 830);
        ctx.closePath();
        ctx.fill();

        // Gold borders
        ctx.strokeStyle = '#d4af37';
        ctx.lineWidth = 6;
        ctx.strokeRect(18, 18, canvas.width - 36, canvas.height - 36);
        ctx.lineWidth = 2.5;
        ctx.strokeRect(30, 30, canvas.width - 60, canvas.height - 60);

        const drawContent = () => {
            ctx.textAlign = 'center';

            // Tagline
            ctx.fillStyle = '#064e3b';
            ctx.font = 'bold 20px sans-serif';
            ctx.fillText('BUILD SKILLS  |  BUILD FUTURE', 800, 225);

            // CERTIFICATE
            ctx.fillStyle = '#033d2e';
            ctx.font = '900 88px Georgia, serif';
            ctx.fillText('CERTIFICATE', 800, 345);

            // Ribbon banner OF COMPLETION
            const ribGrad = ctx.createLinearGradient(510, 0, 1090, 0);
            ribGrad.addColorStop(0, '#c9971c');
            ribGrad.addColorStop(0.5, '#f7dc6f');
            ribGrad.addColorStop(1, '#c9971c');
            ctx.fillStyle = ribGrad;
            ctx.beginPath();
            ctx.moveTo(510, 380);
            ctx.lineTo(1090, 380);
            ctx.lineTo(1055, 412);
            ctx.lineTo(1090, 444);
            ctx.lineTo(510, 444);
            ctx.lineTo(545, 412);
            ctx.closePath();
            ctx.fill();

            ctx.fillStyle = '#0f172a';
            ctx.font = '900 30px sans-serif';
            ctx.fillText('OF COMPLETION', 800, 422);

            // Intro text
            ctx.fillStyle = '#1e293b';
            ctx.font = '600 30px sans-serif';
            ctx.fillText('This is to proudly certify that', 800, 510);

            // Student Name
            ctx.fillStyle = '#033d2e';
            ctx.font = 'italic 78px "Brush Script MT", Georgia, serif';
            ctx.fillText(studentNameForCert, 800, 610);

            ctx.strokeStyle = '#c9971c';
            ctx.lineWidth = 3;
            ctx.beginPath();
            ctx.moveTo(430, 635);
            ctx.lineTo(1170, 635);
            ctx.stroke();

            // Course completion line
            ctx.fillStyle = '#1e293b';
            ctx.font = '600 28px sans-serif';
            ctx.fillText('has successfully completed the "' + courseTitleForCert + '" on SkillLearner.', 800, 705);
            ctx.font = '500 26px sans-serif';
            ctx.fillText('We appreciate the dedication, hard work and commitment shown', 800, 748);
            ctx.fillText('throughout the course.', 800, 788);

            // Center Gold Seal
            ctx.fillStyle = '#d4a017';
            ctx.beginPath();
            ctx.moveTo(765, 965);
            ctx.lineTo(745, 1065);
            ctx.lineTo(778, 1038);
            ctx.lineTo(796, 1065);
            ctx.closePath();
            ctx.fill();

            ctx.fillStyle = '#e6b82e';
            ctx.beginPath();
            ctx.moveTo(835, 965);
            ctx.lineTo(855, 1065);
            ctx.lineTo(822, 1038);
            ctx.lineTo(804, 1065);
            ctx.closePath();
            ctx.fill();

            ctx.fillStyle = '#eab308';
            ctx.beginPath();
            ctx.arc(800, 930, 68, 0, Math.PI * 2);
            ctx.fill();

            ctx.fillStyle = '#064e3b';
            ctx.beginPath();
            ctx.arc(800, 930, 50, 0, Math.PI * 2);
            ctx.fill();

            // Signatures
            ctx.fillStyle = '#0f172a';
            ctx.font = 'italic 36px "Brush Script MT", Georgia, serif';
            ctx.fillText('Adarsh Pandey', 370, 925);
            ctx.fillText('Ravi Gond', 1230, 925);

            ctx.strokeStyle = '#c9971c';
            ctx.lineWidth = 2;
            ctx.beginPath();
            ctx.moveTo(220, 945);
            ctx.lineTo(520, 945);
            ctx.moveTo(1080, 945);
            ctx.lineTo(1380, 945);
            ctx.stroke();

            ctx.fillStyle = '#033d2e';
            ctx.font = 'bold 26px sans-serif';
            ctx.fillText('Adarsh Pandey', 370, 982);
            ctx.fillText('Ravi Gond', 1230, 982);

            ctx.fillStyle = '#334155';
            ctx.font = '600 22px sans-serif';
            ctx.fillText('Founder & CEO', 370, 1014);
            ctx.fillText('Co-Founder', 1230, 1014);

            const link = document.createElement('a');
            const safeCourse = (courseSlug || 'course').replace(/[^a-z0-9\-]/gi, '-');
            link.download = 'SkillLearner-Certificate-' + safeCourse + '.png';
            link.href = canvas.toDataURL('image/png');
            link.click();
        };

        const logoImg = new Image();
        logoImg.crossOrigin = 'anonymous';
        logoImg.onload = function() {
            const ratio = logoImg.width / Math.max(1, logoImg.height);
            const drawH = 110;
            const drawW = drawH * ratio;
            ctx.drawImage(logoImg, 800 - drawW / 2, 70, drawW, drawH);
            drawContent();
        };
        logoImg.onerror = drawContent;
        logoImg.src = logoAssetUrl;
    }

    window.addEventListener('click', function(e) {
        const modal = document.getElementById('certificateModal');
        if (e.target === modal) {
            closeCertificateModal();
        }
    });

    // Attach HTML5 Video & Embedded Player Completion Listeners
    document.addEventListener('DOMContentLoaded', function() {
        const videoEl = document.getElementById('activeCourseVideo');
        if (videoEl) {
            let lastRecordedId = null;
            videoEl.addEventListener('ended', function() {
                const active = courseLessons[currentLessonIdx];
                if (active && active.id) {
                    lastRecordedId = active.id;
                    markLessonWatched(active.id, videoEl.duration || 0);
                }
            });
            videoEl.addEventListener('timeupdate', function() {
                const active = courseLessons[currentLessonIdx];
                if (active && active.id && videoEl.duration > 0 && (videoEl.currentTime / videoEl.duration) >= 0.92) {
                    if (lastRecordedId !== active.id && !watchedVideoSet.has(Number(active.id))) {
                        lastRecordedId = active.id;
                        markLessonWatched(active.id, videoEl.currentTime || 0);
                    }
                }
            });
        }

        const activeInitial = courseLessons[currentLessonIdx];
        if (activeInitial && activeInitial.is_iframe !== false && extractYouTubeId(activeInitial.embed_url)) {
            initOrUpdateYouTubePlayer(activeInitial.embed_url);
        }

        window.addEventListener('message', function(event) {
            if (!event.data) return;
            try {
                const payload = typeof event.data === 'string' ? JSON.parse(event.data) : event.data;
                if (payload && (payload.event === 'finish' || payload.event === 'ended')) {
                    const active = courseLessons[currentLessonIdx];
                    if (active && active.id) {
                        markLessonWatched(active.id);
                    }
                }
            } catch (e) {
                // Non-JSON postMessage ignored
            }
        });
    });

    // Dynamic Moving DRM Watermark
    const wm = document.getElementById('coursePlayerDrmWatermark');
    const container = document.querySelector('.video-screen-container');
    if (wm && container) {
        setInterval(() => {
            const maxX = container.clientWidth - wm.clientWidth - 30;
            const maxY = container.clientHeight - wm.clientHeight - 30;
            const randX = Math.max(10, Math.floor(Math.random() * maxX));
            const randY = Math.max(10, Math.floor(Math.random() * maxY));
            wm.style.left = randX + 'px';
            wm.style.top = randY + 'px';
        }, 4000);
    }

    // Initial check
    updateNavState();
</script>
@endpush
@endsection
