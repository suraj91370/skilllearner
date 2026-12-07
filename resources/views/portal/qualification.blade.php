@extends('layouts.app')

@section('title', 'Qualification Contests & Posters — SkillLearner')

@section('content')
<div class="student-portal-wrapper">
    <!-- Top Mobile Quick Tab Slider -->
    @include('portal.mobile-nav', ['active' => 'qualification'])

    <!-- Main Portal Grid -->
    <div class="portal-main-grid">
        <!-- Left Sidebar Card -->
        @include('portal.sidebar', ['active' => 'qualification'])

        <!-- Right Content Area -->
        <main class="portal-content-area">
            <div class="portal-box-card" style="padding: 1.5rem 1.8rem;">
                
                <!-- Super Admin Quick Upload Banner -->
                @if(Auth::check() && in_array(Auth::user()->role, ['super_admin', 'admin']))
                    <div style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); color: #ffffff; border-radius: 14px; padding: 1.1rem 1.4rem; margin-bottom: 1.8rem; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem; box-shadow: 0 4px 14px rgba(15,23,42,0.15); border-left: 5px solid #05B396;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div style="width: 42px; height: 42px; border-radius: 10px; background: rgba(5,179,150,0.2); display: flex; align-items: center; justify-content: center; font-size: 1.4rem;">
                                🎯
                            </div>
                            <div>
                                <div style="font-weight: 800; font-size: 1.02rem; color: #ffffff; display: flex; align-items: center; gap: 8px;">
                                    <span>Super Admin Controls: Qualification Posters</span>
                                    <span style="background: #05B396; color: #ffffff; font-size: 0.72rem; padding: 2px 8px; border-radius: 20px; font-weight: 700;">Admin Mode</span>
                                </div>
                                <div style="font-size: 0.82rem; color: #94a3b8; margin-top: 2px;">
                                    Yahan se aap sabhi users ke liye new Qualification contest poster upload ya change kar sakte hain.
                                </div>
                            </div>
                        </div>
                        <div style="display: flex; gap: 8px; align-items: center;">
                            <a href="{{ route('admin.qualifications') }}" style="background: #05B396; color: #ffffff; font-weight: 700; font-size: 0.85rem; padding: 0.55rem 1.1rem; border-radius: 8px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 2px 8px rgba(5,179,150,0.3);">
                                <span>⚙️ Manage &amp; Upload Posters</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                    </div>
                @endif

                <!-- Page Header Title -->
                {{-- <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
                    <div>
                        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                            <span style="font-size: 1.4rem;">🏖️</span>
                            <h3 style="font-size: 1.4rem; color: #0f172a; font-weight: 800; margin: 0;">
                                Tour Qualifications &amp; Recognition Contests
                            </h3>
                        </div>
                        <p style="color: #64748b; font-size: 0.92rem; margin: 0;">
                            Achieve official targets to qualify for fully sponsored luxury retreats, trophies, and 5-star networking events.
                        </p>
                    </div>

                    @if(!empty($qualifications) && $qualifications->count() > 0)
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span style="background: #f0fdf4; color: #166534; border: 1.5px solid #bbf7d0; font-weight: 800; font-size: 0.8rem; padding: 4px 12px; border-radius: 20px; display: inline-flex; align-items: center; gap: 6px;">
                                <span style="width: 8px; height: 8px; background: #16a34a; border-radius: 50%; display: inline-block;"></span>
                                {{ $qualifications->count() }} Active {{ Str::plural('Contest', $qualifications->count()) }}
                            </span>
                        </div>
                    @endif
                </div> --}}

                @if(empty($qualifications) || $qualifications->count() === 0)
                    <!-- Empty State: No qualification found! -->
                    <div style="text-align: center; padding: 4.5rem 1.5rem; background: #ffffff; border-radius: 16px; border: 1px solid #e2e8f0; box-shadow: 0 1px 4px rgba(0,0,0,0.02); margin-top: 1rem;">
                        <div style="width: 72px; height: 72px; margin: 0 auto 1.2rem; border-radius: 50%; background: #f8fafc; border: 1.5px dashed #cbd5e1; display: flex; align-items: center; justify-content: center; font-size: 2rem;">
                            🏖️
                        </div>
                        <h3 style="font-size: 1.35rem; font-weight: 800; color: #0f172a; margin: 0 0 0.5rem;">
                            No qualification found!
                        </h3>
                        <p style="color: #64748b; font-size: 0.92rem; max-width: 480px; margin: 0 auto 1.5rem; line-height: 1.6;">
                            Currently, there are no active national or international qualification contests running. Upcoming luxury retreats and stage recognition targets will be announced here.
                        </p>
                        
                        @if(Auth::check() && in_array(Auth::user()->role, ['super_admin', 'admin']))
                            <a href="{{ route('admin.qualifications') }}" style="background: #05B396; color: #ffffff; font-weight: 700; padding: 10px 22px; border-radius: 8px; text-decoration: none; font-size: 0.9rem; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 2px 10px rgba(5,179,150,0.3);">
                                <span>+ Upload First Qualification Poster</span>
                                <span>&rarr;</span>
                            </a>
                        @else
                            <a href="{{ url('/dashboard') }}" style="background: #05B396; color: #ffffff; font-weight: 700; padding: 9px 20px; border-radius: 8px; text-decoration: none; font-size: 0.88rem; display: inline-flex; align-items: center; gap: 6px;">
                                <span>Go to Dashboard</span>
                                <span>&rarr;</span>
                            </a>
                        @endif
                    </div>
                @else
                    <!-- Qualifications Contests Grid & Cards -->
                    <div style="display: flex; flex-direction: column; gap: 2rem;">
                        @foreach ($qualifications as $q)
                            @php
                                $targetAmount = (float) ($q->target_amount ?? 0);
                                $currentEarned = (float) ($userEarnings ?? 0);
                                $isQualified = $targetAmount > 0 && $currentEarned >= $targetAmount;
                                $progressPct = $targetAmount > 0 ? min(100, round(($currentEarned / $targetAmount) * 100, 1)) : 0;
                                $remainingAmt = max(0, $targetAmount - $currentEarned);
                            @endphp

                            <div style="border: 1.5px solid #e2e8f0; border-radius: 18px; background: #ffffff; overflow: hidden; box-shadow: 0 4px 16px rgba(15,23,42,0.04); transition: transform 0.2s ease, box-shadow 0.2s ease;">
                                <div style="display: grid; grid-template-columns: minmax(280px, 440px) 1fr; gap: 0; align-items: stretch;" class="qualification-card-grid">
                                    
                                    <!-- Poster Showcase Section -->
                                    <div style="position: relative; background: #0f172a; overflow: hidden; min-height: 340px; display: flex; flex-direction: column;">
                                        <img src="{{ $q->poster_image }}" alt="{{ $q->title }}" style="width: 100%; height: 100%; min-height: 340px; object-fit: cover; display: block; transition: transform 0.3s ease;" class="qualification-poster-img" onclick="openPosterModal('{{ $q->poster_image }}', '{{ addslashes($q->title) }}')">
                                        
                                        <!-- Top Poster Badge Overlay -->
                                        <div style="position: absolute; top: 14px; left: 14px; z-index: 2; display: flex; flex-direction: column; gap: 6px;">
                                            <span style="background: rgba(15, 23, 42, 0.88); backdrop-filter: blur(8px); border: 1px solid rgba(255,255,255,0.2); color: #ffffff; padding: 5px 12px; border-radius: 20px; font-size: 0.76rem; font-weight: 800; letter-spacing: 0.5px; text-transform: uppercase;">
                                                {{ $q->badge ?: '🏖️ NATIONAL TOUR' }}
                                            </span>
                                            
                                            @if($q->days_remaining !== null)
                                                <span style="background: {{ $q->days_remaining <= 5 ? '#ef4444' : '#05B396' }}; color: #ffffff; padding: 4px 10px; border-radius: 20px; font-size: 0.72rem; font-weight: 800;">
                                                    ⏳ {{ $q->days_remaining > 0 ? $q->days_remaining . ' Days Left' : 'Ends Today' }}
                                                </span>
                                            @endif
                                        </div>

                                        <!-- Bottom Quick Action Overlay -->
                                        <div style="position: absolute; bottom: 0; left: 0; right: 0; padding: 14px; background: linear-gradient(to top, rgba(15,23,42,0.92) 0%, rgba(15,23,42,0) 100%); z-index: 2; display: flex; gap: 8px;">
                                            <a href="{{ route('portal.qualification.download', $q) }}" style="flex: 1; background: #05B396; color: #ffffff; text-decoration: none; padding: 8px 12px; border-radius: 8px; font-size: 0.82rem; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; gap: 6px; box-shadow: 0 2px 8px rgba(5,179,150,0.3); transition: background 0.15s ease;" onmouseover="this.style.background='#04967d'" onmouseout="this.style.background='#05B396'">
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                                                <span>Download Poster</span>
                                            </a>
                                            <button type="button" onclick="openPosterModal('{{ $q->poster_image }}', '{{ addslashes($q->title) }}')" style="background: rgba(255,255,255,0.2); backdrop-filter: blur(6px); border: 1px solid rgba(255,255,255,0.3); color: #ffffff; padding: 8px 12px; border-radius: 8px; font-size: 0.82rem; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 6px;">
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line><line x1="11" y1="8" x2="11" y2="14"></line><line x1="8" y1="11" x2="14" y2="11"></line></svg>
                                                <span>View Full</span>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Content & Qualification Criteria Section -->
                                    <div style="padding: 1.8rem; display: flex; flex-direction: column; justify-content: space-between;">
                                        <div>
                                            <!-- Top Status & Deadline -->
                                            {{-- <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.8rem; flex-wrap: wrap; gap: 0.5rem;">
                                                <span style="font-size: 0.78rem; color: #05B396; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; display: inline-flex; align-items: center; gap: 4px;">
                                                    <span style="font-size: 0.9rem;">🏆</span> OFFICIAL SPONSORED TOUR
                                                </span>
                                                <div style="text-align: right;">
                                                    <span style="background: #f1f5f9; color: #334155; font-size: 0.78rem; font-weight: 700; padding: 4px 10px; border-radius: 20px; border: 1px solid #e2e8f0; display: inline-block;">
                                                        📅 Deadline: {{ $q->deadline_formatted }}
                                                    </span>
                                                </div>
                                            </div> --}}

                                            <!-- Main Title -->
                                            <h4 style="font-size: 1.45rem; color: #0f172a; font-weight: 800; margin: 0 0 6px; line-height: 1.3;">
                                                {{ $q->title }}
                                            </h4>

                                            @if($q->subtitle)
                                                <div style="font-size: 0.92rem; color: #475569; font-weight: 600; margin-bottom: 1rem; line-height: 1.4;">
                                                    {{ $q->subtitle }}
                                                </div>
                                            @endif

                                            <!-- Reward Box -->
                                            @if($q->rewards)
                                                <div style="background: #f8fafc; border: 1.5px dashed #cbd5e1; border-radius: 12px; padding: 0.9rem 1.1rem; margin-bottom: 1.2rem; display: flex; align-items: flex-start; gap: 10px;">
                                                    <span style="font-size: 1.3rem;">🎁</span>
                                                    <div>
                                                        <div style="font-size: 0.76rem; font-weight: 800; color: #64748b; text-transform: uppercase;">Included Rewards &amp; Privileges</div>
                                                        <div style="font-size: 0.9rem; font-weight: 700; color: #0f172a; margin-top: 2px;">{{ $q->rewards }}</div>
                                                    </div>
                                                </div>
                                            @endif

                                            <!-- Target Criteria Box -->
                                            @if($q->target_criteria)
                                                <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 12px; padding: 0.85rem 1.1rem; margin-bottom: 1.2rem; display: flex; align-items: center; gap: 10px;">
                                                    <span style="font-size: 1.2rem;">🎯</span>
                                                    <div>
                                                        <span style="font-size: 0.78rem; color: #1e40af; font-weight: 800; text-transform: uppercase;">Qualification Criteria:</span>
                                                        <span style="font-size: 0.88rem; color: #1e3a8a; font-weight: 700; margin-left: 4px;">{{ $q->target_criteria }}</span>
                                                    </div>
                                                </div>
                                            @endif

                                            <!-- User Progress Bar (if target amount is defined) -->
                                            @if($targetAmount > 0)
                                                <div style="margin: 1.2rem 0; padding: 1rem 1.2rem; background: #ffffff; border: 1.5px solid #e2e8f0; border-radius: 12px;">
                                                    <div style="display: flex; justify-content: space-between; align-items: center; font-size: 0.88rem; font-weight: 700; margin-bottom: 8px;">
                                                        <span style="color: #0f172a; display: flex; align-items: center; gap: 6px;">
                                                            <span>Your Achieved Commission:</span>
                                                            <strong style="color: #05B396; font-size: 0.95rem;">₹{{ number_format($currentEarned) }}</strong>
                                                        </span>
                                                        <span style="color: #0f172a;">
                                                            Target: <strong>₹{{ number_format($targetAmount) }}</strong> ({{ $progressPct }}%)
                                                        </span>
                                                    </div>

                                                    <div style="width: 100%; height: 12px; background: #f1f5f9; border-radius: 10px; overflow: hidden; position: relative;">
                                                        <div style="width: {{ $progressPct }}%; height: 100%; background: linear-gradient(90deg, #05B396 0%, #048873 100%); border-radius: 10px; transition: width 0.6s ease;"></div>
                                                    </div>

                                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 8px; font-size: 0.8rem;">
                                                        @if($isQualified)
                                                            <span style="color: #16a34a; font-weight: 800; display: inline-flex; align-items: center; gap: 4px;">
                                                                <span>🎉 Congratulations! You have qualified for this tour!</span>
                                                            </span>
                                                        @else
                                                            <span style="color: #64748b; font-weight: 600;">
                                                                Need ₹{{ number_format($remainingAmt) }} more to qualify!
                                                            </span>
                                                        @endif
                                                        <span style="color: #64748b;">{{ $q->download_count }} Downloads</span>
                                                    </div>
                                                </div>
                                            @endif

                                            @if($q->description)
                                                <p style="font-size: 0.88rem; color: #64748b; line-height: 1.6; margin: 0 0 1rem;">
                                                    {{ $q->description }}
                                                </p>
                                            @endif
                                        </div>

                                        <!-- Footer Action Buttons -->
                                        <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center; border-top: 1px solid #f1f5f9; padding-top: 1rem; margin-top: 0.5rem;">
                                            <a href="{{ route('portal.qualification.download', $q) }}" style="background: #05B396; color: #ffffff; text-decoration: none; padding: 10px 18px; border-radius: 10px; font-size: 0.88rem; font-weight: 800; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 3px 10px rgba(5,179,150,0.25);">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                                                <span>Download Tour Poster</span>
                                            </a>

                                            <button type="button" onclick="openPosterModal('{{ $q->poster_image }}', '{{ addslashes($q->title) }}')" style="background: #f8fafc; border: 1.5px solid #cbd5e1; color: #334155; padding: 9px 16px; border-radius: 10px; font-size: 0.88rem; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                                                <span>🔍 View Full Poster</span>
                                            </button>

                                            @if(Auth::check() && in_array(Auth::user()->role, ['super_admin', 'admin']))
                                                <a href="{{ route('admin.qualifications') }}" style="background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; padding: 9px 14px; border-radius: 10px; font-size: 0.85rem; font-weight: 700; text-decoration: none; margin-left: auto;">
                                                    ✏️ Edit in Admin
                                                </a>
                                            @endif
                                        </div>

                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </main>
    </div>
</div>

<!-- High-Resolution Poster Lightbox Modal -->
<div id="posterLightboxModal" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.88); z-index: 99999; align-items: center; justify-content: center; padding: 1.5rem; backdrop-filter: blur(8px);">
    <div style="background: #ffffff; border-radius: 20px; max-width: 820px; width: 100%; max-height: 92vh; overflow: hidden; display: flex; flex-direction: column; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5); position: relative;">
        <!-- Modal Header -->
        <div style="padding: 1rem 1.4rem; background: #0f172a; color: #ffffff; display: flex; justify-content: space-between; align-items: center;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <span style="font-size: 1.2rem;">🏖️</span>
                <span id="posterModalTitle" style="font-weight: 800; font-size: 1.05rem;">Qualification Poster</span>
            </div>
            <button type="button" onclick="closePosterModal()" style="background: rgba(255,255,255,0.15); border: none; color: #ffffff; width: 32px; height: 32px; border-radius: 50%; font-size: 1.1rem; cursor: pointer; display: flex; align-items: center; justify-content: center;">
                ✕
            </button>
        </div>

        <!-- Poster Image View -->
        <div style="padding: 1.2rem; background: #f8fafc; overflow-y: auto; text-align: center; max-height: calc(92vh - 120px);">
            <img id="posterModalImg" src="" alt="Qualification Poster" style="max-width: 100%; height: auto; max-height: 72vh; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.15); object-fit: contain;">
        </div>

        <!-- Modal Footer -->
        <div style="padding: 0.9rem 1.4rem; background: #ffffff; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
            <span style="font-size: 0.82rem; color: #64748b;">
                Share this poster on WhatsApp Status &amp; Social Media to motivate your team!
            </span>
            <div style="display: flex; gap: 8px;">
                <a id="posterModalDownloadBtn" href="#" download style="background: #05B396; color: #ffffff; padding: 7px 16px; border-radius: 8px; font-weight: 700; font-size: 0.85rem; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                    <span>📥 Download</span>
                </a>
                <button type="button" onclick="closePosterModal()" style="background: #e2e8f0; color: #334155; border: none; padding: 7px 14px; border-radius: 8px; font-weight: 700; font-size: 0.85rem; cursor: pointer;">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function openPosterModal(imgSrc, title) {
    document.getElementById('posterModalImg').src = imgSrc;
    document.getElementById('posterModalTitle').innerText = title || 'Qualification Poster';
    document.getElementById('posterModalDownloadBtn').href = imgSrc;
    const modal = document.getElementById('posterLightboxModal');
    modal.style.display = 'flex';
}

function closePosterModal() {
    document.getElementById('posterLightboxModal').style.display = 'none';
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closePosterModal();
    }
});
</script>

<style>
@media (max-width: 768px) {
    .qualification-card-grid {
        grid-template-columns: 1fr !important;
    }
    .qualification-poster-img {
        min-height: 240px !important;
        max-height: 320px !important;
    }
}
</style>

@include('portal.styles')
@endsection
