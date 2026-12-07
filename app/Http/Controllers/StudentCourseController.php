<?php

namespace App\Http\Controllers;

use App\Models\Video;
use App\Models\VideoCompletion;
use App\Services\PortalDataService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class StudentCourseController extends Controller
{
    /**
     * Display Enrolled Courses in Student Portal.
     * Regular users see only visible courses; Super Admin sees all courses with visibility controls.
     */
    public function index(Request $request): View
    {
        PortalDataService::ensureUserSession();

        $userRole = Auth::user()?->role ?? session('user.role', 'user');
        $isSuperAdmin = ($userRole === 'super_admin');

        // Regular users only see visible courses
        $courses = PortalDataService::getEnrolledCourses(! $isSuperAdmin);

        return view('portal.courses', [
            'courses' => $courses,
            'isSuperAdmin' => $isSuperAdmin,
            'active' => 'courses',
        ]);
    }

    /**
     * Display Single Course Video Player & Lessons Submenu (Matches Image 2).
     */
    public function show(Request $request, string $slug): View|RedirectResponse
    {
        PortalDataService::ensureUserSession();

        $userRole = Auth::user()?->role ?? session('user.role', 'user');
        $isSuperAdmin = ($userRole === 'super_admin');

        $courses = PortalDataService::getEnrolledCourses(! $isSuperAdmin);
        $course = PortalDataService::getCourseBySlug($slug, ! $isSuperAdmin);

        if (empty($course)) {
            return redirect()->route('portal.courses')->with('error', 'Selected course is not available.');
        }

        $lessons = $course['lessons_list'] ?? [];
        $lessonIndex = (int) $request->query('lesson', 0);
        if ($lessonIndex < 0 || $lessonIndex >= count($lessons)) {
            $lessonIndex = 0;
        }

        $activeLesson = $lessons[$lessonIndex] ?? ($lessons[0] ?? null);

        $userId = Auth::id();
        $lessonVideoIds = collect($lessons)->pluck('id')->filter()->map(fn ($id): int => (int) $id)->values()->all();
        $watchedVideoIds = ($userId && ! empty($lessonVideoIds))
            ? VideoCompletion::where('user_id', $userId)
                ->whereIn('video_id', $lessonVideoIds)
                ->whereNotNull('completed_at')
                ->pluck('video_id')
                ->map(fn ($id): int => (int) $id)
                ->values()
                ->all()
            : [];

        $allVideosCompleted = count($lessonVideoIds) > 0 && count($watchedVideoIds) >= count($lessonVideoIds);

        return view('portal.course-player', [
            'course' => $course,
            'courses' => $courses,
            'lessons' => $lessons,
            'activeLesson' => $activeLesson,
            'activeLessonIndex' => $lessonIndex,
            'watchedVideoIds' => $watchedVideoIds,
            'allVideosCompleted' => $allVideosCompleted,
            'isSuperAdmin' => $isSuperAdmin,
            'active' => 'courses',
        ]);
    }

    /**
     * Mark a video lesson as watched/completed for the authenticated student.
     */
    public function markVideoCompleted(Request $request, Video $video): JsonResponse
    {
        $userId = Auth::id();
        if (! $userId) {
            return response()->json(['success' => false, 'message' => 'Authentication required.'], 401);
        }

        $watchedSeconds = max(0, (int) $request->input('watched_seconds', 0));

        VideoCompletion::updateOrCreate(
            [
                'user_id' => $userId,
                'video_id' => $video->id,
            ],
            [
                'watched_seconds' => $watchedSeconds,
                'completed_at' => now(),
            ]
        );

        $courseSlug = trim((string) $request->input('course_slug', ''));
        $watchedVideoIds = [];
        $totalLessons = 1;
        $allCompleted = true;

        if ($courseSlug !== '') {
            $userRole = Auth::user()?->role ?? session('user.role', 'user');
            $isSuperAdmin = ($userRole === 'super_admin');
            $course = PortalDataService::getCourseBySlug($courseSlug, ! $isSuperAdmin);
            $lessonVideoIds = collect($course['lessons_list'] ?? [])
                ->pluck('id')
                ->filter()
                ->map(fn ($id): int => (int) $id)
                ->values()
                ->all();

            if (! empty($lessonVideoIds)) {
                $totalLessons = count($lessonVideoIds);
                $watchedVideoIds = VideoCompletion::where('user_id', $userId)
                    ->whereIn('video_id', $lessonVideoIds)
                    ->whereNotNull('completed_at')
                    ->pluck('video_id')
                    ->map(fn ($id): int => (int) $id)
                    ->values()
                    ->all();
                $allCompleted = count($watchedVideoIds) >= $totalLessons;
            }
        }

        return response()->json([
            'success' => true,
            'video_id' => $video->id,
            'watched_video_ids' => $watchedVideoIds,
            'completed_count' => count($watchedVideoIds),
            'total_lessons' => $totalLessons,
            'all_completed' => $allCompleted,
        ]);
    }

    /**
     * Classroom route proxy to show the course player.
     */
    public function classroom(Request $request): View|RedirectResponse
    {
        $slug = (string) $request->query('course', '');

        if ($slug === '') {
            $first = PortalDataService::getEnrolledCourses(true)[0] ?? null;
            $slug = $first['slug'] ?? '';
        }

        if ($slug === '') {
            return redirect()->route('portal.courses');
        }

        return $this->show($request, $slug);
    }
}
