<x-app-layout>
    <x-slot name="title">Branding Settings - Admin</x-slot>

    <div class="py-12 bg-white min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumb -->
            <nav class="mb-6" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-2 text-sm text-gray-600">
                    <li>
                        <a href="{{ route('dashboard') }}" class="hover:text-indigo-600 transition-colors">
                            <i class="fas fa-home"></i>
                        </a>
                    </li>
                    <li>
                        <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
                    </li>
                    <li>
                        <a href="{{ route('admin.dashboard') }}" class="hover:text-indigo-600 transition-colors">
                            Admin Dashboard
                        </a>
                    </li>
                    <li>
                        <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
                    </li>
                    <li class="text-gray-900 font-medium">
                        Branding Settings
                    </li>
                </ol>
            </nav>

            <!-- Header -->
            <div class="mb-8 flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Branding Settings</h1>
                    <p class="text-gray-600 mt-1">Customize your brand identity and colors</p>
                </div>
                <a href="{{ route('admin.dashboard') }}"
                   class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg text-sm font-medium transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
                </a>
            </div>

            @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">
                    <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.branding-settings.update') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- Brand Information -->
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">
                            <i class="fas fa-signature mr-2 text-blue-600"></i>Brand Information
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="brand_name" class="block text-sm font-medium text-gray-700 mb-2">
                                    Brand Name <span class="text-red-500">*</span>
                                </label>
                                <input type="text" id="brand_name" name="brand_name" value="{{ old('brand_name', $branding->brand_name) }}"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                @error('brand_name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="brand_tagline" class="block text-sm font-medium text-gray-700 mb-2">
                                    Brand Tagline
                                </label>
                                <input type="text" id="brand_tagline" name="brand_tagline" value="{{ old('brand_tagline', $branding->brand_tagline) }}"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                @error('brand_tagline')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="md:col-span-2">
                                <label for="brand_description" class="block text-sm font-medium text-gray-700 mb-2">
                                    Brand Description
                                </label>
                                <textarea id="brand_description" name="brand_description" rows="3"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('brand_description', $branding->brand_description) }}</textarea>
                                @error('brand_description')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Logo & Favicon -->
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">
                            <i class="fas fa-image mr-2 text-green-600"></i>Logo & Icons
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="brand_logo" class="block text-sm font-medium text-gray-700 mb-2">
                                    Brand Logo
                                </label>
                                @if($branding->brand_logo)
                                    <div class="mb-4">
                                        <img src="{{ asset('storage/' . $branding->brand_logo) }}" alt="Current Logo" class="h-20 w-auto rounded-lg border border-gray-200">
                                    </div>
                                @endif
                                <input type="file" id="brand_logo" name="brand_logo" accept="image/*"
                                    class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                                @error('brand_logo')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="favicon" class="block text-sm font-medium text-gray-700 mb-2">
                                    Favicon
                                </label>
                                @if($branding->favicon)
                                    <div class="mb-4">
                                        <img src="{{ asset('storage/' . $branding->favicon) }}" alt="Current Favicon" class="h-16 w-16 rounded-lg border border-gray-200">
                                    </div>
                                @endif
                                <input type="file" id="favicon" name="favicon" accept="image/*"
                                    class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                                @error('favicon')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Color Palette -->
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">
                            <i class="fas fa-palette mr-2 text-yellow-600"></i>Color Palette
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label for="primary_color" class="block text-sm font-medium text-gray-700 mb-2">
                                    Primary Color <span class="text-red-500">*</span>
                                </label>
                                <div class="flex gap-2">
                                    <input type="color" id="primary_color" name="primary_color" value="{{ old('primary_color', $branding->primary_color) }}"
                                        class="h-10 w-20 border border-gray-300 rounded-lg cursor-pointer">
                                    <input type="text" id="primary_color_text" value="{{ old('primary_color', $branding->primary_color) }}"
                                        class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                        onchange="document.getElementById('primary_color').value = this.value">
                                </div>
                                @error('primary_color')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="secondary_color" class="block text-sm font-medium text-gray-700 mb-2">
                                    Secondary Color <span class="text-red-500">*</span>
                                </label>
                                <div class="flex gap-2">
                                    <input type="color" id="secondary_color" name="secondary_color" value="{{ old('secondary_color', $branding->secondary_color) }}"
                                        class="h-10 w-20 border border-gray-300 rounded-lg cursor-pointer">
                                    <input type="text" id="secondary_color_text" value="{{ old('secondary_color', $branding->secondary_color) }}"
                                        class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                        onchange="document.getElementById('secondary_color').value = this.value">
                                </div>
                                @error('secondary_color')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="accent_color" class="block text-sm font-medium text-gray-700 mb-2">
                                    Accent Color <span class="text-red-500">*</span>
                                </label>
                                <div class="flex gap-2">
                                    <input type="color" id="accent_color" name="accent_color" value="{{ old('accent_color', $branding->accent_color) }}"
                                        class="h-10 w-20 border border-gray-300 rounded-lg cursor-pointer">
                                    <input type="text" id="accent_color_text" value="{{ old('accent_color', $branding->accent_color) }}"
                                        class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                        onchange="document.getElementById('accent_color').value = this.value">
                                </div>
                                @error('accent_color')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Gradient Colors -->
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">
                            <i class="fas fa-layer-group mr-2 text-indigo-600"></i>Gradient Colors
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label for="gradient_start" class="block text-sm font-medium text-gray-700 mb-2">
                                    Gradient Start <span class="text-red-500">*</span>
                                </label>
                                <div class="flex gap-2">
                                    <input type="color" id="gradient_start" name="gradient_start" value="{{ old('gradient_start', $branding->gradient_start) }}"
                                        class="h-10 w-20 border border-gray-300 rounded-lg cursor-pointer">
                                    <input type="text" id="gradient_start_text" value="{{ old('gradient_start', $branding->gradient_start) }}"
                                        class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                        onchange="document.getElementById('gradient_start').value = this.value; updatePreview();">
                                </div>
                                @error('gradient_start')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="gradient_end" class="block text-sm font-medium text-gray-700 mb-2">
                                    Gradient Middle <span class="text-red-500">*</span>
                                </label>
                                <div class="flex gap-2">
                                    <input type="color" id="gradient_end" name="gradient_end" value="{{ old('gradient_end', $branding->gradient_end) }}"
                                        class="h-10 w-20 border border-gray-300 rounded-lg cursor-pointer">
                                    <input type="text" id="gradient_end_text" value="{{ old('gradient_end', $branding->gradient_end) }}"
                                        class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                        onchange="document.getElementById('gradient_end').value = this.value; updatePreview();">
                                </div>
                                @error('gradient_end')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="gradient_third" class="block text-sm font-medium text-gray-700 mb-2">
                                    Gradient End <span class="text-red-500">*</span>
                                </label>
                                <div class="flex gap-2">
                                    <input type="color" id="gradient_third" name="gradient_third" value="{{ old('gradient_third', $branding->gradient_third) }}"
                                        class="h-10 w-20 border border-gray-300 rounded-lg cursor-pointer">
                                    <input type="text" id="gradient_third_text" value="{{ old('gradient_third', $branding->gradient_third) }}"
                                        class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                        onchange="document.getElementById('gradient_third').value = this.value; updatePreview();">
                                </div>
                                @error('gradient_third')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Gradient Preview -->
                        <div class="mt-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Gradient Preview
                            </label>
                            <div id="gradient-preview" class="h-20 rounded-lg border border-gray-200"></div>
                        </div>
                    </div>
                </div>

                <!-- Extended Branding Fields -->
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">
                            <i class="fas fa-globe mr-2 text-blue-600"></i>Website & Social Links
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="website_url" class="block text-sm font-medium text-gray-700 mb-2">Website URL</label>
                                <input type="url" id="website_url" name="website_url" value="{{ old('website_url', $branding->website_url) }}"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                    placeholder="https://example.com">
                            </div>
                            <div>
                                <label for="contact_email" class="block text-sm font-medium text-gray-700 mb-2">Contact Email</label>
                                <input type="email" id="contact_email" name="contact_email" value="{{ old('contact_email', $branding->contact_email) }}"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                    placeholder="contact@example.com">
                            </div>
                            <div>
                                <label for="facebook_url" class="block text-sm font-medium text-gray-700 mb-2">Facebook URL</label>
                                <input type="url" id="facebook_url" name="facebook_url" value="{{ old('facebook_url', $branding->facebook_url) }}"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                            <div>
                                <label for="twitter_url" class="block text-sm font-medium text-gray-700 mb-2">Twitter URL</label>
                                <input type="url" id="twitter_url" name="twitter_url" value="{{ old('twitter_url', $branding->twitter_url) }}"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                            <div>
                                <label for="instagram_url" class="block text-sm font-medium text-gray-700 mb-2">Instagram URL</label>
                                <input type="url" id="instagram_url" name="instagram_url" value="{{ old('instagram_url', $branding->instagram_url) }}"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                            <div>
                                <label for="linkedin_url" class="block text-sm font-medium text-gray-700 mb-2">LinkedIn URL</label>
                                <input type="url" id="linkedin_url" name="linkedin_url" value="{{ old('linkedin_url', $branding->linkedin_url) }}"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Content -->
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">
                            <i class="fas fa-file-alt mr-2 text-purple-600"></i>Footer Content
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-6">
                            <div>
                                <label for="footer_text" class="block text-sm font-medium text-gray-700 mb-2">Footer Text</label>
                                <textarea id="footer_text" name="footer_text" rows="3"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('footer_text', $branding->footer_text) }}</textarea>
                            </div>
                            <div>
                                <label for="footer_copyright" class="block text-sm font-medium text-gray-700 mb-2">Footer Copyright</label>
                                <input type="text" id="footer_copyright" name="footer_copyright" value="{{ old('footer_copyright', $branding->footer_copyright) }}"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                    placeholder="© 2024 Personal Blog. All rights reserved.">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Display Options -->
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">
                            <i class="fas fa-toggle-on mr-2 text-green-600"></i>Display Options
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            <label class="flex items-center">
                                <input type="checkbox" name="show_social_links" value="1" {{ old('show_social_links', $branding->show_social_links) ? 'checked' : '' }}
                                    class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                                <span class="ml-2 text-sm text-gray-700">Show Social Links</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="show_contact_info" value="1" {{ old('show_contact_info', $branding->show_contact_info) ? 'checked' : '' }}
                                    class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                                <span class="ml-2 text-sm text-gray-700">Show Contact Information</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="show_address" value="1" {{ old('show_address', $branding->show_address) ? 'checked' : '' }}
                                    class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                                <span class="ml-2 text-sm text-gray-700">Show Address</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Save Button -->
                <div class="flex justify-end">
                    <button type="submit"
                        class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg shadow-lg hover:shadow-xl transition-all duration-200">
                        <i class="fas fa-save mr-2"></i>
                        Save Branding Settings
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Sync color picker with text input
        document.getElementById('primary_color').addEventListener('input', function(e) {
            document.getElementById('primary_color_text').value = e.target.value;
        });
        document.getElementById('secondary_color').addEventListener('input', function(e) {
            document.getElementById('secondary_color_text').value = e.target.value;
        });
        document.getElementById('accent_color').addEventListener('input', function(e) {
            document.getElementById('accent_color_text').value = e.target.value;
        });
        document.getElementById('gradient_start').addEventListener('input', function(e) {
            document.getElementById('gradient_start_text').value = e.target.value;
            updatePreview();
        });
        document.getElementById('gradient_end').addEventListener('input', function(e) {
            document.getElementById('gradient_end_text').value = e.target.value;
            updatePreview();
        });
        document.getElementById('gradient_third').addEventListener('input', function(e) {
            document.getElementById('gradient_third_text').value = e.target.value;
            updatePreview();
        });

        function updatePreview() {
            const start = document.getElementById('gradient_start').value;
            const end = document.getElementById('gradient_end').value;
            const third = document.getElementById('gradient_third').value;
            document.getElementById('gradient-preview').style.background =
                `linear-gradient(to right, ${start}, ${end}, ${third})`;
        }

        // Initialize preview
        updatePreview();
    </script>
</x-app-layout>
