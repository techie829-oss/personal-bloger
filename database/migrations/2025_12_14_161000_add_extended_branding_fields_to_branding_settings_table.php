<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('branding_settings', function (Blueprint $table) {
            // Website & Social Links
            $table->string('website_url')->nullable()->after('favicon');
            $table->string('facebook_url')->nullable();
            $table->string('twitter_url')->nullable();
            $table->string('instagram_url')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->string('youtube_url')->nullable();
            $table->string('github_url')->nullable();
            $table->string('pinterest_url')->nullable();

            // Contact Information
            $table->string('contact_email')->nullable();
            $table->string('contact_phone')->nullable();
            $table->string('support_email')->nullable();

            // Address
            $table->string('address_line1')->nullable();
            $table->string('address_line2')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('postal_code')->nullable();
            $table->string('country')->nullable();

            // Footer Content
            $table->text('footer_text')->nullable();
            $table->text('footer_copyright')->nullable();

            // Additional Options
            $table->boolean('show_social_links')->default(true);
            $table->boolean('show_contact_info')->default(true);
            $table->boolean('show_address')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('branding_settings', function (Blueprint $table) {
            $table->dropColumn([
                'website_url',
                'facebook_url',
                'twitter_url',
                'instagram_url',
                'linkedin_url',
                'youtube_url',
                'github_url',
                'pinterest_url',
                'contact_email',
                'contact_phone',
                'support_email',
                'address_line1',
                'address_line2',
                'city',
                'state',
                'postal_code',
                'country',
                'footer_text',
                'footer_copyright',
                'show_social_links',
                'show_contact_info',
                'show_address',
            ]);
        });
    }
};
