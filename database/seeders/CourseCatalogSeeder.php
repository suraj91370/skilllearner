<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseCatalogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courses = [
            [
                'slug' => 'reel-mastery-by-canva',
                'title' => 'Reel Mastery by Canva',
                'banner_title' => 'REEL MASTERY COURSE',
                'banner_tag' => 'Create Viral High-Ticket Reels in Canva',
                'instructor' => 'Priya Sharma',
                'instructor_avatar' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&auto=format&fit=crop&q=80',
                'accent' => '#f59e0b',
                'gradient' => 'linear-gradient(135deg, #0a1128 0%, #1e3a8a 60%, #030712 100%)',
                'lessons' => 4,
                'duration' => '1h 15m',
                'category' => 'Video Editing & Reels',
                'video_url' => 'https://www.youtube.com/watch?v=0VKDTph4Kqw',
                'embed_url' => 'https://www.youtube-nocookie.com/embed/0VKDTph4Kqw',
                'is_visible' => true,
            ],
            [
                'slug' => 'canva-graphic-designing',
                'title' => 'Canva Graphic Designing',
                'banner_title' => 'GRAPHIC DESIGNING COURSE',
                'banner_tag' => 'Learn • Create • Inspire • Succeed',
                'instructor' => 'Kunal Sharma',
                'instructor_avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&auto=format&fit=crop&q=80',
                'accent' => '#06b6d4',
                'gradient' => 'linear-gradient(135deg, #09090b 0%, #1e1b4b 50%, #4c1d95 100%)',
                'lessons' => 4,
                'duration' => '1h 30m',
                'category' => 'Graphic Design',
                'video_url' => 'https://www.youtube.com/watch?v=0VKDTph4Kqw',
                'embed_url' => 'https://www.youtube-nocookie.com/embed/0VKDTph4Kqw',
                'is_visible' => true,
            ],
            [
                'slug' => 'e-mail-marketing',
                'title' => 'E-mail Marketing',
                'banner_title' => 'EMAIL MARKETING COURSE',
                'banner_tag' => 'Learn • Engage • Convert • Grow',
                'instructor' => 'Aman Rawat',
                'instructor_avatar' => 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=100&auto=format&fit=crop&q=80',
                'accent' => '#10b981',
                'gradient' => 'linear-gradient(135deg, #070d1e 0%, #0f172a 45%, #0e7490 100%)',
                'lessons' => 4,
                'duration' => '1h 20m',
                'category' => 'Email Marketing',
                'video_url' => 'https://www.youtube.com/watch?v=0VKDTph4Kqw',
                'embed_url' => 'https://www.youtube-nocookie.com/embed/0VKDTph4Kqw',
                'is_visible' => true,
            ],
            [
                'slug' => 'youtube-mastery',
                'title' => 'Youtube Mastery',
                'banner_title' => 'YOUTUBE MASTERY COURSE',
                'banner_tag' => 'Channel Growth, Thumbnails & Monetization',
                'instructor' => 'Rohan Sen',
                'instructor_avatar' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=100&auto=format&fit=crop&q=80',
                'accent' => '#ef4444',
                'gradient' => 'linear-gradient(135deg, #180324 0%, #3b0764 50%, #701a75 100%)',
                'lessons' => 4,
                'duration' => '1h 45m',
                'category' => 'YouTube Monetization',
                'video_url' => 'https://www.youtube.com/watch?v=0VKDTph4Kqw',
                'embed_url' => 'https://www.youtube-nocookie.com/embed/0VKDTph4Kqw',
                'is_visible' => true,
            ],
            [
                'slug' => 'video-marketing',
                'title' => 'Video Marketing',
                'banner_title' => 'VIDEO MARKETING COURSE',
                'banner_tag' => 'Camera Confidence, Hooks & Conversion Systems',
                'instructor' => 'Vikram Malhotra',
                'instructor_avatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100&auto=format&fit=crop&q=80',
                'accent' => '#8b5cf6',
                'gradient' => 'linear-gradient(135deg, #050510 0%, #1e103a 50%, #311054 100%)',
                'lessons' => 4,
                'duration' => '1h 25m',
                'category' => 'Video Production',
                'video_url' => 'https://www.youtube.com/watch?v=0VKDTph4Kqw',
                'embed_url' => 'https://www.youtube-nocookie.com/embed/0VKDTph4Kqw',
                'is_visible' => true,
            ],
            [
                'slug' => 'vn-editing-course',
                'title' => 'VN Editing Course',
                'banner_title' => 'VN EDITING COURSE',
                'banner_tag' => 'Complete Smartphone Video Editing Masterclass',
                'instructor' => 'Kunal Sharma',
                'instructor_avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&auto=format&fit=crop&q=80',
                'accent' => '#0284c7',
                'gradient' => 'linear-gradient(135deg, #020617 0%, #172554 60%, #1e3a8a 100%)',
                'lessons' => 4,
                'duration' => '1h 10m',
                'category' => 'Mobile Video Editing',
                'video_url' => 'https://www.youtube.com/watch?v=0VKDTph4Kqw',
                'embed_url' => 'https://www.youtube-nocookie.com/embed/0VKDTph4Kqw',
                'is_visible' => true,
            ],
            [
                'slug' => 'sales-mastery',
                'title' => 'Sales Mastery',
                'banner_title' => 'SALES MASTERY COURSE',
                'banner_tag' => 'High-Ticket Objection Handling & 1-Call Closing',
                'instructor' => 'Aryan Verma',
                'instructor_avatar' => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?w=100&auto=format&fit=crop&q=80',
                'accent' => '#d97706',
                'gradient' => 'linear-gradient(135deg, #0c0a09 0%, #291505 50%, #7c2d12 100%)',
                'lessons' => 4,
                'duration' => '1h 35m',
                'category' => 'Sales & Closing',
                'video_url' => 'https://www.youtube.com/watch?v=0VKDTph4Kqw',
                'embed_url' => 'https://www.youtube-nocookie.com/embed/0VKDTph4Kqw',
                'is_visible' => true,
            ],
            [
                'slug' => 'communication-skill',
                'title' => 'Communication Skill',
                'banner_title' => 'COMMUNICATION SKILLS COURSE',
                'banner_tag' => 'Public Speaking, Pitching & Executive Presence',
                'instructor' => 'Neha Kapoor',
                'instructor_avatar' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100&auto=format&fit=crop&q=80',
                'accent' => '#0d9488',
                'gradient' => 'linear-gradient(135deg, #022c22 0%, #064e3b 50%, #042f2e 100%)',
                'lessons' => 4,
                'duration' => '1h 15m',
                'category' => 'Communication & Soft Skills',
                'video_url' => 'https://www.youtube.com/watch?v=0VKDTph4Kqw',
                'embed_url' => 'https://www.youtube-nocookie.com/embed/0VKDTph4Kqw',
                'is_visible' => true,
            ],
        ];

        foreach ($courses as $c) {
            Course::updateOrCreate(['slug' => $c['slug']], $c);
        }
    }
}
