<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'package_id',
        'package_name',
        'slug',
        'title',
        'category',
        'category_id',
        'subcategory_id',
        'badge',
        'instructor',
        'instructor_avatar',
        'thumbnail',
        'banner_title',
        'banner_tag',
        'accent',
        'gradient',
        'lessons',
        'duration',
        'video_url',
        'embed_url',
        'price',
        'old_price',
        'tagline',
        'description',
        'is_visible',
        'what_you_learn',
        'modules',
        'requirements',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'old_price' => 'decimal:2',
            'lessons' => 'integer',
            'is_visible' => 'boolean',
            'what_you_learn' => 'array',
            'modules' => 'array',
            'requirements' => 'array',
        ];
    }

    /**
     * Scope a query to only include visible courses for users.
     */
    public function scopeVisible($query)
    {
        return $query->where('is_visible', true);
    }

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function courseCategory()
    {
        return $this->belongsTo(CourseCategory::class, 'category_id');
    }

    public function courseSubcategory()
    {
        return $this->belongsTo(CourseCategory::class, 'subcategory_id');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_courses')
            ->withPivot('progress_percent', 'completed_at')
            ->withTimestamps();
    }
}
