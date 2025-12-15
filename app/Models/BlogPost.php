<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class BlogPost extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'content_type',
        'type',
        'category',
        'tags',
        'featured_image',
        'gallery_images',
        'attachments',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'canonical_url',
        'sections',
        'code_blocks',
        'tables',
        'quotes',
        'status',
        'published_at',
        'scheduled_at',
    ];

    protected $casts = [
        'tags' => 'array',
        'gallery_images' => 'array',
        'attachments' => 'array',
        'meta_keywords' => 'array',
        'sections' => 'array',
        'code_blocks' => 'array',
        'tables' => 'array',
        'quotes' => 'array',
        'published_at' => 'datetime',
        'scheduled_at' => 'datetime',
        'last_viewed_at' => 'datetime',
    ];

    /**
     * Blog types with descriptions
     */
    public const TYPES = [
        'tutorial' => 'Tutorial',
        'news' => 'News',
        'guide' => 'Guide',
        'review' => 'Review',
        'article' => 'Article',
        'case_study' => 'Case Study',
        'list' => 'List',
        'business_page' => 'Business Page',
        'company_portfolio' => 'Company Portfolio',
        'personal_portfolio' => 'Personal Portfolio',
    ];

    /**
     * Content types
     */
    public const CONTENT_TYPES = [
        'markdown' => 'Markdown',
        'text' => 'Plain Text',
        'html' => 'HTML',
    ];

    /**
     * Get the user that owns the blog post
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get formatted content based on content type
     */
    public function getFormattedContent(): string
    {
        switch ($this->content_type) {
            case 'markdown':
                return Str::markdown($this->content);
            case 'html':
                return $this->content; // HTML content is already formatted
            case 'text':
            default:
                return nl2br(e($this->content)); // Convert line breaks to <br> tags
        }
    }

    /**
     * Get the blog visitors
     */
    public function visitors(): HasMany
    {
        return $this->hasMany(BlogVisitor::class);
    }

    /**
     * Generate slug from title
     */
    public static function generateSlug(string $title): string
    {
        $slug = Str::slug($title);
        $originalSlug = $slug;
        $counter = 1;

        while (static::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * Get the blog type display name
     */
    public function getTypeDisplayName(): string
    {
        return self::TYPES[$this->type] ?? 'Unknown';
    }

    /**
     * Check if post is published
     */
    public function isPublished(): bool
    {
        return $this->status === 'published' && $this->published_at !== null;
    }

    /**
     * Check if post is scheduled
     */
    public function isScheduled(): bool
    {
        return $this->status === 'scheduled' && $this->scheduled_at !== null;
    }

    /**
     * Get the full URL to the blog post
     */
    public function getUrlAttribute(): string
    {
        return url('/blog/' . $this->slug);
    }

    /**
     * Get the featured image URL
     */
    public function getFeaturedImageUrlAttribute(): ?string
    {
        if (!$this->featured_image) {
            return null;
        }

        return asset('storage/' . $this->featured_image);
    }

    /**
     * Get the gallery images URLs
     */
    public function getGalleryImageUrlsAttribute(): array
    {
        if (!$this->gallery_images) {
            return [];
        }

        return array_map(function ($image) {
            return asset('storage/' . $image);
        }, $this->gallery_images);
    }

    /**
     * Get the attachment URLs
     */
    public function getAttachmentUrlsAttribute(): array
    {
        if (!$this->attachments) {
            return [];
        }

        return array_map(function ($attachment) {
            return [
                'url' => asset('storage/' . $attachment['path']),
                'name' => $attachment['name'] ?? 'Attachment',
                'size' => $attachment['size'] ?? 0,
            ];
        }, $this->attachments);
    }

    /**
     * Get the average time spent in minutes
     */
    public function getAverageTimeSpentMinutesAttribute(): float
    {
        return round($this->avg_time_spent / 60, 2);
    }

    /**
     * Get the bounce rate percentage
     */
    public function getBounceRatePercentageAttribute(): float
    {
        return round($this->bounce_rate, 2);
    }

    /**
     * Get the scroll depth percentage
     */
    public function getScrollDepthPercentageAttribute(): float
    {
        return round($this->scroll_depth_avg, 2);
    }

    /**
     * Scope for published posts
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published')
                    ->whereNotNull('published_at')
                    ->where('published_at', '<=', now());
    }

    /**
     * Scope for posts by type
     */
    public function scopeByType($query, string $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope for posts by category
     */
    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Scope for posts with tags
     */
    public function scopeWithTags($query, array $tags)
    {
        return $query->whereJsonContains('tags', $tags);
    }

    /**
     * Get related posts
     */
    public function getRelatedPosts(int $limit = 5): \Illuminate\Database\Eloquent\Collection
    {
        $query = static::published()
            ->where('id', '!=', $this->id)
            ->where(function ($query) {
                $query->where('category', $this->category)
                      ->orWhere('type', $this->type);

                // Handle tags query safely for SQLite
                if (!empty($this->tags) && is_array($this->tags)) {
                    foreach ($this->tags as $tag) {
                        $query->orWhere('tags', 'LIKE', '%"' . $tag . '"%');
                    }
                }
            })
            ->orderBy('views', 'desc')
            ->limit($limit);

        return $query->get();
    }

    /**
     * Increment view count
     */
    public function incrementViews(): void
    {
        $this->increment('views');
        $this->update(['last_viewed_at' => now()]);
    }

    /**
     * Update engagement metrics
     */
    public function updateEngagementMetrics(int $timeSpent, int $scrollDepth, bool $isBounce = false): void
    {
        $this->avg_time_spent = $this->calculateNewAverage($this->avg_time_spent, $timeSpent, $this->views);
        $this->scroll_depth_avg = $this->calculateNewAverage($this->scroll_depth_avg, $scrollDepth, $this->views);

        if ($isBounce) {
            $this->bounce_rate = $this->calculateNewBounceRate();
        }

        $this->save();
    }

    /**
     * Calculate new average
     */
    private function calculateNewAverage(int $currentAvg, int $newValue, int $count): int
    {
        if ($count === 0) {
            return $newValue;
        }

        return (int) (($currentAvg * ($count - 1) + $newValue) / $count);
    }

    /**
     * Calculate new bounce rate
     */
    private function calculateNewBounceRate(): int
    {
        $bounceVisitors = $this->visitors()->where('is_bounce', true)->count();
        $totalVisitors = $this->visitors()->count();

        if ($totalVisitors === 0) {
            return 0;
        }

        return (int) (($bounceVisitors / $totalVisitors) * 100);
    }
}
