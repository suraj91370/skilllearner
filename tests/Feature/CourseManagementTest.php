<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use App\Models\Video;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class CourseManagementTest extends TestCase
{
    protected User $superAdmin;

    protected User $regularUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superAdmin = User::where('affiliate_id', 'SL-SUPER')->first()
            ?? User::firstOrCreate(
                ['email' => 'superadmin@skilllearne.org'],
                [
                    'name' => 'Alex Rivera',
                    'password' => Hash::make('password123'),
                    'role' => 'super_admin',
                    'affiliate_id' => 'SL-SUPER',
                    'sponsor_id' => 'SL-MASTER',
                    'active_package' => 'Infinity Package',
                    'wallet_balance' => 95000.00,
                ]
            );

        $this->regularUser = User::where('email', 'user@skilllearner.com')->first()
            ?? User::firstOrCreate(
                ['email' => 'user@skilllearner.com'],
                [
                    'name' => 'Vansh Tandon',
                    'password' => Hash::make('password123'),
                    'role' => 'user',
                    'affiliate_id' => 'SL-7719',
                    'sponsor_id' => 'SL-ADMIN',
                    'active_package' => 'Advance Package',
                    'wallet_balance' => 8400.00,
                ]
            );
    }

    public function test_super_admin_can_access_course_management(): void
    {
        $response = $this->actingAs($this->superAdmin)
            ->withSession(['user' => ['role' => 'super_admin', 'name' => 'Alex Rivera']])
            ->get('/admin/courses');

        $response->assertStatus(200);
        $response->assertSee('Course Management &amp; Show/Hide Control', false);
        $response->assertSee('TOTAL PLATFORM COURSES');
    }

    public function test_regular_user_cannot_access_super_admin_course_management(): void
    {
        $response = $this->actingAs($this->regularUser)
            ->withSession(['user' => ['role' => 'user', 'name' => 'Vansh Tandon']])
            ->get('/admin/courses');

        $response->assertRedirect('/my-courses');
        $response->assertSessionHas('error');
    }

    public function test_super_admin_can_toggle_course_show_and_hide(): void
    {
        $course = Course::firstOrCreate(
            ['slug' => 'test-show-hide-course'],
            [
                'title' => 'Test Show Hide Course',
                'category' => 'Marketing',
                'lessons' => 10,
                'duration' => '2h 30m',
                'is_visible' => true,
            ]
        );
        $course->update(['is_visible' => true]);

        try {
            // 1. Toggle to Hidden (false)
            $response = $this->actingAs($this->superAdmin)
                ->withSession(['user' => ['role' => 'super_admin', 'name' => 'Alex Rivera']])
                ->postJson("/admin/courses/{$course->id}/toggle-visibility");

            $response->assertStatus(200);
            $response->assertJson([
                'success' => true,
                'is_visible' => false,
            ]);

            $this->assertFalse($course->fresh()->is_visible);

            // 2. Toggle back to Shown (true)
            $response2 = $this->actingAs($this->superAdmin)
                ->withSession(['user' => ['role' => 'super_admin', 'name' => 'Alex Rivera']])
                ->postJson("/admin/courses/{$course->id}/toggle-visibility");

            $response2->assertStatus(200);
            $response2->assertJson([
                'success' => true,
                'is_visible' => true,
            ]);

            $this->assertTrue($course->fresh()->is_visible);
        } finally {
            $course->delete();
        }
    }

    public function test_my_courses_page_loads_dynamically_from_videos_without_hardcoded_courses(): void
    {
        $visibleVideo = Video::create([
            'title' => 'Dynamic Module Lesson One',
            'module_name' => 'Dynamic Video Course 2026',
            'category' => 'Affiliate Training',
            'video_url' => 'https://www.youtube.com/watch?v=0VKDTph4Kqw',
            'thumbnail_url' => 'https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?w=800',
            'is_visible' => true,
        ]);

        $hiddenVideo = Video::create([
            'title' => 'Hidden Module Lesson Secret',
            'module_name' => 'Hidden Video Course 2026',
            'category' => 'Affiliate Training',
            'video_url' => 'https://www.youtube.com/watch?v=0VKDTph4Kqw',
            'is_visible' => false,
        ]);

        try {
            $response = $this->actingAs($this->regularUser)
                ->withSession(['user' => ['role' => 'user', 'name' => 'Vansh Tandon', 'active_package' => 'Advance Package']])
                ->get('/my-courses');

            $response->assertStatus(200);
            $response->assertSee('Dynamic Video Course 2026');
            $response->assertSee('START NOW');
            $response->assertDontSee('Hidden Video Course 2026');
            $response->assertDontSee('Test Show Hide Course');
            $response->assertDontSee('Reel Mastery by Canva');
            $response->assertDontSee('Canva Graphic Designing');
        } finally {
            $visibleVideo->delete();
            $hiddenVideo->delete();
        }
    }

    public function test_student_can_open_course_player_with_video_and_lessons_submenu(): void
    {
        $lesson1 = Video::create([
            'title' => 'Module Intro Lesson',
            'module_name' => 'Test Player Course',
            'category' => 'Training',
            'video_url' => 'https://www.youtube.com/watch?v=0VKDTph4Kqw',
            'is_visible' => true,
            'sort_order' => 1,
        ]);

        $lesson2 = Video::create([
            'title' => 'Module Part One',
            'module_name' => 'Test Player Course',
            'category' => 'Training',
            'video_url' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4',
            'is_visible' => true,
            'sort_order' => 2,
        ]);

        try {
            $slug = Str::slug('Test Player Course');

            // 1. Before watching all videos: Certificate Download button is hidden
            $response = $this->actingAs($this->regularUser)
                ->withSession(['user' => ['role' => 'user', 'name' => 'Vansh Tandon', 'active_package' => 'Advance Package']])
                ->get("/my-courses/{$slug}");

            $response->assertStatus(200);
            $response->assertSee('COURSE VIDEO');
            $response->assertSee('COURSE LESSONS');
            $response->assertSee('Watch all course videos to unlock Certificate');
            $response->assertSee('0 / 2 Watched');
            $response->assertDontSee('DOWNLOAD CERTIFICATE');
            $response->assertDontSee('id="downloadCertificateBtn"', false);
            $response->assertSee('Module Intro Lesson');
            $response->assertSee('Module Part One');
            $response->assertSee('Prev');
            $response->assertSee('Next');

            // 2. Watch first video only -> Certificate still locked (1 / 2)
            $completeOne = $this->actingAs($this->regularUser)
                ->withSession(['user' => ['role' => 'user', 'name' => 'Vansh Tandon', 'active_package' => 'Advance Package']])
                ->postJson("/my-courses/videos/{$lesson1->id}/complete", [
                    'course_slug' => $slug,
                    'watched_seconds' => 120,
                ]);
            $completeOne->assertStatus(200)->assertJson([
                'success' => true,
                'completed_count' => 1,
                'total_lessons' => 2,
                'all_completed' => false,
            ]);

            $partialResp = $this->actingAs($this->regularUser)
                ->withSession(['user' => ['role' => 'user', 'name' => 'Vansh Tandon', 'active_package' => 'Advance Package']])
                ->get("/my-courses/{$slug}");
            $partialResp->assertSee('1 / 2 Watched');
            $partialResp->assertDontSee('DOWNLOAD CERTIFICATE');
            $partialResp->assertDontSee('id="downloadCertificateBtn"', false);

            // 3. Watch second (final) video -> Certificate unlocks with dynamic Name & Course Title
            $completeTwo = $this->actingAs($this->regularUser)
                ->withSession(['user' => ['role' => 'user', 'name' => 'Vansh Tandon', 'active_package' => 'Advance Package']])
                ->postJson("/my-courses/videos/{$lesson2->id}/complete", [
                    'course_slug' => $slug,
                    'watched_seconds' => 180,
                ]);
            $completeTwo->assertStatus(200)->assertJson([
                'success' => true,
                'completed_count' => 2,
                'total_lessons' => 2,
                'all_completed' => true,
            ]);

            $unlockedResp = $this->actingAs($this->regularUser)
                ->withSession(['user' => ['role' => 'user', 'name' => 'Vansh Tandon', 'active_package' => 'Advance Package']])
                ->get("/my-courses/{$slug}");
            $unlockedResp->assertStatus(200);
            $unlockedResp->assertSee('DOWNLOAD CERTIFICATE');
            $unlockedResp->assertSee('OF COMPLETION');
            $unlockedResp->assertSee('Vansh Tandon');
            $unlockedResp->assertSee('Test Player Course');
            $unlockedResp->assertSee('Adarsh Pandey');
            $unlockedResp->assertSee('Ravi Gond');
            $unlockedResp->assertSee('Download Certificate (PNG)');
        } finally {
            $lesson1->delete();
            $lesson2->delete();
        }
    }

    public function test_super_admin_video_thumbnail_update_reflects_in_my_courses(): void
    {
        $video = Video::create([
            'title' => 'Standalone Thumbnail Course Video',
            'category' => 'Design',
            'video_url' => 'https://www.youtube.com/watch?v=0VKDTph4Kqw',
            'is_visible' => true,
        ]);

        try {
            $newThumbUrl = 'https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?w=800';

            $response = $this->actingAs($this->superAdmin)
                ->withSession(['user' => ['role' => 'super_admin', 'name' => 'Alex Rivera']])
                ->post("/admin/videos/{$video->id}/thumbnail", [
                    'thumbnail_url' => $newThumbUrl,
                ]);

            $response->assertSessionHas('success');
            $this->assertEquals($newThumbUrl, $video->fresh()->thumbnail_url);

            $studentResponse = $this->actingAs($this->regularUser)
                ->withSession(['user' => ['role' => 'user', 'name' => 'Vansh Tandon', 'active_package' => 'Advance Package']])
                ->get('/my-courses');

            $studentResponse->assertStatus(200);
            $studentResponse->assertSee('Standalone Thumbnail Course Video');
            $studentResponse->assertSee($newThumbUrl);
        } finally {
            $video->delete();
        }
    }

    public function test_super_admin_can_upload_new_video_and_it_appears_dynamically_in_my_courses(): void
    {
        $uniqueTitle = 'Dynamic AI Masterclass '.time();
        $videoData = [
            'title' => $uniqueTitle,
            'module_name' => $uniqueTitle,
            'category' => 'Affiliate Training',
            'duration' => '2h 15m',
            'video_url' => 'https://www.youtube.com/watch?v=0VKDTph4Kqw',
            'thumbnail_url' => 'https://images.unsplash.com/photo-1677442136019-21780efad99a?w=800',
            'is_visible' => 1,
        ];

        $response = $this->actingAs($this->superAdmin)
            ->withSession(['user' => ['role' => 'super_admin', 'name' => 'Alex Rivera']])
            ->post('/admin/videos', $videoData);

        $response->assertSessionHas('success');

        $video = Video::where('title', $uniqueTitle)->first();
        $this->assertNotNull($video);

        try {
            $studentResponse = $this->actingAs($this->regularUser)
                ->withSession(['user' => ['role' => 'user', 'name' => 'Vansh Tandon', 'active_package' => 'Advance Package']])
                ->get('/my-courses');

            $studentResponse->assertStatus(200);
            $studentResponse->assertSee($uniqueTitle);
            $studentResponse->assertSee(Str::slug($uniqueTitle));
        } finally {
            $video->delete();
        }
    }
}
