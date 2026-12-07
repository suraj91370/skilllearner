<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VideoCompletion extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'video_id',
        'watched_seconds',
        'completed_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'video_id' => 'integer',
            'watched_seconds' => 'integer',
            'completed_at' => 'datetime',
        ];
    }

    /**
     * Student who watched the video.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Watched video lesson.
     */
    public function video(): BelongsTo
    {
        return $this->belongsTo(Video::class);
    }
}
