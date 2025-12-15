<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BrandingSetting;

class BrandingSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if branding settings already exist
        if (BrandingSetting::count() > 0) {
            $this->command->info('Branding settings already exist. Skipping seeder.');
            return;
        }

        // Create default branding settings for personal blog
        BrandingSetting::create([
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

        $this->command->info('Branding settings created successfully!');
    }
}
