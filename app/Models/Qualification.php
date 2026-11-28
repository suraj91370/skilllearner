<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Qualification extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'subtitle',
        'poster',
        'poster_url',
        'badge',
        'rewards',
        'target_criteria',
        'target_amount',
        'starts_at',
        'ends_at',
        'description',
        'download_count',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'download_count' => 'integer',
        'sort_order' => 'integer',
        'target_amount' => 'decimal:2',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
    ];

    protected $appends = [
        'poster_image',
        'is_running',
        'days_remaining',
        'deadline_formatted',
    ];

    /**
     * Get poster full URL
     */
    public function getPosterImageAttribute(): string
    {
        if (! empty($this->poster)) {
            if (str_starts_with($this->poster, 'http://') || str_starts_with($this->poster, 'https://')) {
                return $this->poster;
            }
            if (file_exists(public_path($this->poster))) {
                return asset($this->poster);
            }

            return asset($this->poster);
        }

        if (! empty($this->poster_url)) {
            return $this->poster_url;
        }

        // High-definition luxury qualification fallback poster
        return 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?w=1200&auto=format&fit=crop&q=80';
    }

    /**
     * Check if qualification contest is currently running
     */
    public function getIsRunningAttribute(): bool
    {
        if (! $this->is_active) {
            return false;
        }

        $now = Carbon::now();

        if ($this->starts_at && $now->lt($this->starts_at)) {
            return false;
        }

        if ($this->ends_at && $now->gt($this->ends_at)) {
            return false;
        }

        return true;
    }

    /**
     * Get days remaining until deadline
     */
    public function getDaysRemainingAttribute(): ?int
    {
        if (! $this->ends_at) {
            return null;
        }

        $now = Carbon::now();
        if ($now->gt($this->ends_at)) {
            return 0;
        }

        return (int) $now->diffInDays($this->ends_at, false);
    }

    /**
     * Format deadline date
     */
    public function getDeadlineFormattedAttribute(): string
    {
        if (! $this->ends_at) {
            return 'Open Qualification';
        }

        return $this->ends_at->format('d M, Y');
    }
}
