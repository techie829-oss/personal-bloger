<?php

namespace App\Http\Controllers;

use App\Models\BrandingSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class AdminController extends Controller
{
    /**
     * Show admin dashboard
     */
    public function dashboard()
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Access denied. Admin privileges required.');
        }

        $stats = [
            'total_users' => \App\Models\User::count(),
            'total_posts' => \App\Models\BlogPost::count(),
            'published_posts' => \App\Models\BlogPost::published()->count(),
            'total_views' => \App\Models\BlogPost::sum('views'),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    /**
     * Show branding settings page
     */
    public function brandingSettings()
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Access denied. Admin privileges required.');
        }

        $branding = BrandingSetting::getSettings();

        return view('admin.branding-settings', compact('branding'));
    }

    /**
     * Update branding settings
     */
    public function updateBrandingSettings(Request $request)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Access denied. Admin privileges required.');
        }

        $request->validate([
            'brand_name' => 'required|string|max:255',
            'brand_tagline' => 'nullable|string|max:255',
            'brand_description' => 'nullable|string',
            'primary_color' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'secondary_color' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'accent_color' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'gradient_start' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'gradient_end' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'gradient_third' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'website_url' => 'nullable|url',
            'facebook_url' => 'nullable|url',
            'twitter_url' => 'nullable|url',
            'instagram_url' => 'nullable|url',
            'linkedin_url' => 'nullable|url',
            'youtube_url' => 'nullable|url',
            'github_url' => 'nullable|url',
            'pinterest_url' => 'nullable|url',
            'contact_email' => 'nullable|email',
            'contact_phone' => 'nullable|string',
            'support_email' => 'nullable|email',
            'address_line1' => 'nullable|string',
            'address_line2' => 'nullable|string',
            'city' => 'nullable|string',
            'state' => 'nullable|string',
            'postal_code' => 'nullable|string',
            'country' => 'nullable|string',
            'footer_text' => 'nullable|string',
            'footer_copyright' => 'nullable|string',
            'show_social_links' => 'boolean',
            'show_contact_info' => 'boolean',
            'show_address' => 'boolean',
        ]);

        $branding = BrandingSetting::getSettings();
        $data = $request->only([
            'brand_name', 'brand_tagline', 'brand_description',
            'primary_color', 'secondary_color', 'accent_color',
            'gradient_start', 'gradient_end', 'gradient_third',
            'website_url', 'facebook_url', 'twitter_url', 'instagram_url',
            'linkedin_url', 'youtube_url', 'github_url', 'pinterest_url',
            'contact_email', 'contact_phone', 'support_email',
            'address_line1', 'address_line2', 'city', 'state', 'postal_code', 'country',
            'footer_text', 'footer_copyright',
        ]);

        // Handle checkboxes
        $data['show_social_links'] = $request->has('show_social_links');
        $data['show_contact_info'] = $request->has('show_contact_info');
        $data['show_address'] = $request->has('show_address');

        $branding->fill($data);
        $branding->save();

        // Handle logo upload
        if ($request->hasFile('brand_logo')) {
            if ($branding->brand_logo) {
                Storage::delete('public/' . $branding->brand_logo);
            }
            $logo = $request->file('brand_logo');
            $logoName = 'logo-' . time() . '.' . $logo->getClientOriginalExtension();
            $logo->storeAs('public/logos', $logoName);
            $branding->brand_logo = 'logos/' . $logoName;
            $branding->save();
        }

        // Handle favicon upload
        if ($request->hasFile('favicon')) {
            if ($branding->favicon) {
                Storage::delete('public/' . $branding->favicon);
            }
            $favicon = $request->file('favicon');
            $faviconName = 'favicon-' . time() . '.' . $favicon->getClientOriginalExtension();
            $favicon->storeAs('public/icons', $faviconName);
            $branding->favicon = 'icons/' . $faviconName;
            $branding->save();
        }

        // Clear cache
        BrandingSetting::clearCache();

        return back()->with('success', 'Branding settings updated successfully!');
    }
}
