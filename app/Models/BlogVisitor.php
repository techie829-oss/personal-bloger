<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BlogVisitor extends Model
{
    protected $fillable = [
        'blog_post_id',
        'user_id',
        'ip_address',
        'user_agent',
        'visited_at',
        'time_spent_seconds',
        'scroll_depth_percentage',
        'is_unique_visit',
        'is_bounce',
    ];

    protected $casts = [
        'visited_at' => 'datetime',
        'is_unique_visit' => 'boolean',
        'is_bounce' => 'boolean',
    ];

    /**
     * Get the blog post
     */
    public function blogPost(): BelongsTo
    {
        return $this->belongsTo(BlogPost::class);
    }

    /**
     * Get the user (if logged in)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get time spent in minutes
     */
    public function getTimeSpentMinutesAttribute(): float
    {
        return round($this->time_spent_seconds / 60, 2);
    }

    /**
     * Get time spent in hours
     */
    public function getTimeSpentHoursAttribute(): float
    {
        return round($this->time_spent_seconds / 3600, 2);
    }

    /**
     * Scope for unique visits
     */
    public function scopeUnique($query)
    {
        return $query->where('is_unique_visit', true);
    }
}
