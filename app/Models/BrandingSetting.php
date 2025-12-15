<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class BrandingSetting extends Model
{
    protected $fillable = [
        'brand_name',
        'brand_logo',
        'primary_color',
        'secondary_color',
        'accent_color',
        'gradient_start',
        'gradient_end',
        'gradient_third',
        'brand_tagline',
        'brand_description',
        'favicon',
        // Website & Social Links
        'website_url',
        'facebook_url',
        'twitter_url',
        'instagram_url',
        'linkedin_url',
        'youtube_url',
        'github_url',
        'pinterest_url',
        // Contact Information
        'contact_email',
        'contact_phone',
        'support_email',
        // Address
        'address_line1',
        'address_line2',
        'city',
        'state',
        'postal_code',
        'country',
        // Footer Content
        'footer_text',
        'footer_copyright',
        // Display Options
        'show_social_links',
        'show_contact_info',
        'show_address',
    ];

    protected $casts = [
        'show_social_links' => 'boolean',
        'show_contact_info' => 'boolean',
        'show_address' => 'boolean',
    ];

    /**
     * Get branding settings (cached for performance)
     */
    public static function getSettings(): self
    {
        return Cache::remember('branding_settings', 3600, function () {
            return self::first() ?? self::createDefaultSettings();
        });
    }

    /**
     * Clear branding settings cache
     */
    public static function clearCache(): void
    {
        Cache::forget('branding_settings');
    }

    /**
     * Create default branding settings
     */
    public static function createDefaultSettings(): self
    {
        return self::create([
            'brand_name' => 'Personal Blog',
            'brand_logo' => null,
            'primary_color' => '#6366f1', // Indigo
            'secondary_color' => '#8b5cf6', // Purple
            'accent_color' => '#ec4899', // Pink
            'gradient_start' => '#6366f1', // Indigo
            'gradient_end' => '#8b5cf6', // Purple
            'gradient_third' => '#ec4899', // Pink
            'brand_tagline' => 'My Thoughts & Stories',
            'brand_description' => 'A personal blog sharing thoughts, experiences, and stories with the world.',
            'favicon' => null,
            // Website & Social Links
            'website_url' => null,
            'facebook_url' => null,
            'twitter_url' => null,
            'instagram_url' => null,
            'linkedin_url' => null,
            'youtube_url' => null,
            'github_url' => null,
            'pinterest_url' => null,
            // Contact Information
            'contact_email' => null,
            'contact_phone' => null,
            'support_email' => null,
            // Address
            'address_line1' => null,
            'address_line2' => null,
            'city' => null,
            'state' => null,
            'postal_code' => null,
            'country' => null,
            // Footer Content
            'footer_text' => 'A personal blog sharing thoughts, experiences, and stories.',
            'footer_copyright' => '© ' . date('Y') . ' Personal Blog. All rights reserved.',
            // Display Options
            'show_social_links' => true,
            'show_contact_info' => false,
            'show_address' => false,
        ]);
    }

    /**
     * Get full address as a formatted string
     */
    public function getFullAddressAttribute(): ?string
    {
        $parts = array_filter([
            $this->address_line1,
            $this->address_line2,
            $this->city,
            $this->state,
            $this->postal_code,
            $this->country,
        ]);

        return !empty($parts) ? implode(', ', $parts) : null;
    }

    /**
     * Get social links as an array
     */
    public function getSocialLinksAttribute(): array
    {
        return [
            'facebook' => $this->facebook_url,
            'twitter' => $this->twitter_url,
            'instagram' => $this->instagram_url,
            'linkedin' => $this->linkedin_url,
            'youtube' => $this->youtube_url,
            'github' => $this->github_url,
            'pinterest' => $this->pinterest_url,
        ];
    }
}
