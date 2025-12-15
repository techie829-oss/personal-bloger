<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'ai_access_enabled',
        'ai_blog_generation_enabled',
        'ai_content_optimization_enabled',
        'ai_access_notes',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'ai_access_enabled' => 'boolean',
        'ai_blog_generation_enabled' => 'boolean',
        'ai_content_optimization_enabled' => 'boolean',
    ];

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is regular user
     */
    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    /**
     * Check if user has AI access enabled
     */
    public function hasAiAccess(): bool
    {
        return $this->ai_access_enabled ?? false;
    }

    /**
     * Check if user can use AI blog generation
     */
    public function canUseAiBlogGeneration(): bool
    {
        return $this->ai_blog_generation_enabled ?? false;
    }

    /**
     * Check if user can use AI content optimization
     */
    public function canUseAiContentOptimization(): bool
    {
        return $this->ai_content_optimization_enabled ?? false;
    }

    /**
     * Check if user can use any AI features
     */
    public function canUseAi(): bool
    {
        return $this->hasAiAccess() && ($this->canUseAiBlogGeneration() || $this->canUseAiContentOptimization());
    }

    /**
     * Get the user's blog posts
     */
    public function blogPosts(): HasMany
    {
        return $this->hasMany(BlogPost::class);
    }
}
