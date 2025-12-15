<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- PWA Meta Tags -->
    <meta name="theme-color" content="{{ $brandingSettings->primary_color ?? '#6366f1' }}">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="{{ $brandingSettings->brand_name ?? 'Simple Blog' }}">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="application-name" content="{{ $brandingSettings->brand_name ?? 'Simple Blog' }}">
    <meta name="msapplication-TileColor" content="{{ $brandingSettings->primary_color ?? '#6366f1' }}">
    <meta name="msapplication-tap-highlight" content="no">

    <!-- PWA Icons -->
    @if($brandingSettings->favicon)
        <link rel="icon" type="image/png" href="{{ asset('storage/' . $brandingSettings->favicon) }}">
    @else
        <link rel="icon" type="image/png" sizes="32x32" href="/icons/icon-32x32.png">
        <link rel="icon" type="image/png" sizes="16x16" href="/icons/icon-16x16.png">
    @endif
    <link rel="apple-touch-icon" href="/icons/icon-192x192.png">
    <link rel="manifest" href="/manifest.json">

    <title>{{ $title ?? ($brandingSettings->brand_name ?? 'Simple Blog') }}</title>

    {{ $head ?? '' }}

    <!-- Dynamic Branding Colors CSS -->
    <style>
        :root {
            --brand-primary: {{ $brandingSettings->primary_color ?? '#6366f1' }};
            --brand-secondary: {{ $brandingSettings->secondary_color ?? '#8b5cf6' }};
            --brand-accent: {{ $brandingSettings->accent_color ?? '#ec4899' }};
            --brand-gradient-start: {{ $brandingSettings->gradient_start ?? '#6366f1' }};
            --brand-gradient-end: {{ $brandingSettings->gradient_end ?? '#8b5cf6' }};
            --brand-gradient-third: {{ $brandingSettings->gradient_third ?? '#ec4899' }};
            --brand-gradient: linear-gradient(to right, var(--brand-gradient-start), var(--brand-gradient-end), var(--brand-gradient-third));

            /* Color variations */
            --indigo-50: rgb(from var(--brand-primary) r g b / 0.1);
            --indigo-100: rgb(from var(--brand-primary) r g b / 0.2);
            --indigo-500: var(--brand-primary);
            --indigo-600: color-mix(in srgb, var(--brand-primary) 90%, black);
            --indigo-700: color-mix(in srgb, var(--brand-primary) 80%, black);

            --purple-50: rgb(from var(--brand-secondary) r g b / 0.1);
            --purple-100: rgb(from var(--brand-secondary) r g b / 0.2);
            --purple-500: var(--brand-secondary);
            --purple-600: color-mix(in srgb, var(--brand-secondary) 90%, black);
            --purple-700: color-mix(in srgb, var(--brand-secondary) 80%, black);

            --pink-50: rgb(from var(--brand-accent) r g b / 0.1);
            --pink-100: rgb(from var(--brand-accent) r g b / 0.2);
            --pink-500: var(--brand-accent);
            --pink-600: color-mix(in srgb, var(--brand-accent) 90%, black);
            --pink-700: color-mix(in srgb, var(--brand-accent) 80%, black);
        }

        .bg-brand-gradient {
            background: var(--brand-gradient);
        }

        .text-brand-primary {
            color: var(--brand-primary);
        }

        .text-brand-secondary {
            color: var(--brand-secondary);
        }

        .text-brand-accent {
            color: var(--brand-accent);
        }

        .border-brand-primary {
            border-color: var(--brand-primary);
        }

        .bg-brand-primary\/10 {
            background-color: var(--indigo-50);
        }

        .bg-brand-primary\/20 {
            background-color: var(--indigo-100);
        }

        .hover\:bg-brand-primary\/10:hover {
            background-color: var(--indigo-50);
        }

        .hover\:text-brand-primary:hover {
            color: var(--brand-primary);
        }
    </style>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gradient-to-br from-slate-50 via-indigo-50 to-purple-50">
    <!-- Animated Background Elements -->
    <div class="fixed inset-0 -z-10">
        <div class="absolute top-0 -left-4 w-72 h-72 bg-indigo-200 rounded-full mix-blend-multiply filter blur-xl opacity-30 animate-blob"></div>
        <div class="absolute top-0 -right-4 w-72 h-72 bg-purple-200 rounded-full mix-blend-multiply filter blur-xl opacity-30 animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-8 left-20 w-72 h-72 bg-pink-200 rounded-full mix-blend-multiply filter blur-xl opacity-30 animate-blob animation-delay-4000"></div>
    </div>

    <!-- Navigation -->
    <nav class="bg-white/80 backdrop-blur-xl border-b border-white/20 sticky top-0 z-50 shadow-sm" x-data="{ mobileMenuOpen: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Mobile Menu Button -->
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden p-2 text-gray-600 hover:text-indigo-600 focus:outline-none">
                    <i class="fas fa-bars text-xl"></i>
                </button>

                <!-- Logo -->
                <div class="flex items-center">
                    <a href="{{ route('welcome') }}" class="flex items-center space-x-3">
                        @if($brandingSettings->brand_logo)
                            <div class="w-10 h-10 rounded-2xl overflow-hidden shadow-lg">
                                <img src="{{ asset('storage/' . $brandingSettings->brand_logo) }}" alt="{{ $brandingSettings->brand_name }}" class="w-full h-full object-cover">
                            </div>
                        @else
                            <div class="w-10 h-10 rounded-2xl flex items-center justify-center shadow-lg" style="background: linear-gradient(to right, {{ $brandingSettings->gradient_start ?? '#6366f1' }}, {{ $brandingSettings->gradient_end ?? '#8b5cf6' }}, {{ $brandingSettings->gradient_third ?? '#ec4899' }});">
                                <i class="fas fa-pen-nib text-white text-lg"></i>
                            </div>
                        @endif
                        <div>
                            <div class="text-xl font-bold text-gray-900">{{ $brandingSettings->brand_name ?? 'Simple Blog' }}</div>
                            <div class="hidden md:block text-xs text-gray-600">{{ $brandingSettings->brand_tagline ?? 'Write, Share, Inspire' }}</div>
                        </div>
                    </a>
                </div>

                <!-- Navigation Links -->
                @auth
                    <div class="hidden md:flex items-center space-x-6">
                        <a href="{{ route('dashboard') }}"
                            class="px-3 py-2 rounded-lg text-sm font-medium text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 transition-all duration-200 {{ request()->routeIs('dashboard') ? 'text-indigo-600 bg-indigo-50' : '' }}">
                            <i class="fas fa-home mr-2"></i>
                            Dashboard
                        </a>
                        <a href="{{ route('blog.index') }}"
                            class="px-3 py-2 rounded-lg text-sm font-medium text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 transition-all duration-200 {{ request()->routeIs('blog.*') ? 'text-indigo-600 bg-indigo-50' : '' }}">
                            <i class="fas fa-newspaper mr-2"></i>
                            Blog
                        </a>
                        <a href="{{ route('blog.templates') }}"
                            class="px-3 py-2 rounded-lg text-sm font-medium text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 transition-all duration-200 {{ request()->routeIs('blog.templates') ? 'text-indigo-600 bg-indigo-50' : '' }}">
                            <i class="fas fa-file-alt mr-2"></i>
                            Templates
                        </a>
                    </div>
                @else
                    <div class="hidden md:flex items-center space-x-8">
                        <a href="{{ route('welcome') }}"
                            class="px-3 py-2 rounded-lg text-sm font-medium text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 transition-all duration-200 {{ request()->routeIs('welcome') ? 'text-indigo-600 bg-indigo-50' : '' }}">
                            <i class="fas fa-home mr-2"></i>
                            Home
                        </a>
                        <a href="{{ route('blog.index') }}"
                            class="px-3 py-2 rounded-lg text-sm font-medium text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 transition-all duration-200 {{ request()->routeIs('blog.*') ? 'text-indigo-600 bg-indigo-50' : '' }}">
                            <i class="fas fa-newspaper mr-2"></i>
                            Blog
                        </a>
                        <a href="{{ route('blog.case-studies') }}"
                            class="px-3 py-2 rounded-lg text-sm font-medium text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 transition-all duration-200 {{ request()->routeIs('blog.case-studies') ? 'text-indigo-600 bg-indigo-50' : '' }}">
                            <i class="fas fa-folder-open mr-2"></i>
                            Case Studies
                        </a>
                        <a href="{{ route('blog.business-profile') }}"
                            class="px-3 py-2 rounded-lg text-sm font-medium text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 transition-all duration-200 {{ request()->routeIs('blog.business-profile') ? 'text-indigo-600 bg-indigo-50' : '' }}">
                            <i class="fas fa-briefcase mr-2"></i>
                            Business Profile
                        </a>
                    </div>
                @endauth

                <!-- Right Side -->
                <div class="flex items-center space-x-4">
                    @auth
                        <!-- Profile Dropdown -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open"
                                class="flex items-center space-x-3 p-2 rounded-lg hover:bg-gray-100 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <div class="w-8 h-8 bg-gradient-to-r from-indigo-500 to-purple-500 rounded-full flex items-center justify-center">
                                    <span class="text-white text-sm font-semibold">{{ substr(Auth::user()->name, 0, 1) }}</span>
                                </div>
                                <span class="hidden md:inline text-sm font-medium text-gray-700">{{ Auth::user()->name }}</span>
                                <i class="hidden md:inline fas fa-chevron-down text-xs text-gray-400"></i>
                            </button>

                            <!-- Dropdown Menu -->
                            <div x-show="open" @click.away="open = false"
                                x-transition:enter="transition ease-out duration-100"
                                x-transition:enter-start="transform opacity-0 scale-95"
                                x-transition:enter-end="transform opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-75"
                                x-transition:leave-start="transform opacity-100 scale-100"
                                x-transition:leave-end="transform opacity-0 scale-95"
                                class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-gray-100 py-2 z-50">

                                <a href="{{ route('profile.edit') }}"
                                    class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition-all duration-200">
                                    <i class="fas fa-user mr-3 text-gray-400"></i>
                                    Profile
                                </a>

                                <a href="{{ route('dashboard') }}"
                                    class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition-all duration-200">
                                    <i class="fas fa-home mr-3 text-gray-400"></i>
                                    Dashboard
                                </a>

                                <hr class="my-2 border-gray-100">

                                <!-- Logout -->
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="w-full flex items-center px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-all duration-200">
                                        <i class="fas fa-sign-out-alt mr-3"></i>
                                        Log Out
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <!-- Guest User Actions -->
                        <div class="flex items-center space-x-3">
                            <a href="{{ route('login') }}"
                                class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-4 py-2 text-sm font-medium rounded-lg hover:from-indigo-700 hover:to-purple-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                                Sign In
                            </a>
                        </div>
                    @endauth
                </div>
            </div>

            <!-- Mobile Menu -->
            <div x-show="mobileMenuOpen" x-transition
                class="md:hidden border-t border-gray-200 bg-white">
                <div class="px-2 pt-2 pb-3 space-y-1">
                    @auth
                        <a href="{{ route('dashboard') }}"
                            class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors duration-200">
                            <i class="fas fa-home mr-2"></i>
                            Dashboard
                        </a>
                        <a href="{{ route('blog.index') }}"
                            class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors duration-200">
                            <i class="fas fa-newspaper mr-2"></i>
                            Blog
                        </a>
                        <a href="{{ route('blog.templates') }}"
                            class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors duration-200">
                            <i class="fas fa-file-alt mr-2"></i>
                            Templates
                        </a>
                        <a href="{{ route('profile.edit') }}"
                            class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors duration-200">
                            <i class="fas fa-user mr-2"></i>
                            Profile
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="block">
                            @csrf
                            <button type="submit"
                                class="w-full text-left px-3 py-2 text-base font-medium text-red-600 hover:bg-red-50 rounded-lg transition-colors duration-200">
                                <i class="fas fa-sign-out-alt mr-2"></i>
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('welcome') }}"
                            class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors duration-200">
                            <i class="fas fa-home mr-2"></i>
                            Home
                        </a>
                        <a href="{{ route('blog.index') }}"
                            class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors duration-200">
                            <i class="fas fa-newspaper mr-2"></i>
                            Blog
                        </a>
                        <a href="{{ route('blog.case-studies') }}"
                            class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors duration-200">
                            <i class="fas fa-folder-open mr-2"></i>
                            Case Studies
                        </a>
                        <a href="{{ route('blog.business-profile') }}"
                            class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors duration-200">
                            <i class="fas fa-briefcase mr-2"></i>
                            Business Profile
                        </a>
                        <a href="{{ route('login') }}"
                            class="block px-3 py-2 text-base font-medium bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg transition-all duration-200">
                            <i class="fas fa-sign-in-alt mr-2"></i>
                            Sign In
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Page Content -->
    <main class="pt-0 pb-5">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Main Footer Content -->
            <div class="py-12">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <!-- Company Info -->
                    <div class="md:col-span-2">
                        <div class="flex items-center space-x-3 mb-4">
                            @if($brandingSettings->brand_logo)
                                <div class="w-10 h-10 rounded-xl overflow-hidden shadow-lg">
                                    <img src="{{ asset('storage/' . $brandingSettings->brand_logo) }}" alt="{{ $brandingSettings->brand_name }}" class="w-full h-full object-cover">
                                </div>
                            @else
                                <div class="w-10 h-10 rounded-xl flex items-center justify-center shadow-lg" style="background: linear-gradient(to right, {{ $brandingSettings->gradient_start ?? '#6366f1' }}, {{ $brandingSettings->gradient_end ?? '#8b5cf6' }}, {{ $brandingSettings->gradient_third ?? '#ec4899' }});">
                                    <i class="fas fa-pen-nib text-white text-lg"></i>
                                </div>
                            @endif
                            <div>
                                <h3 class="text-xl font-bold text-gray-900">{{ $brandingSettings->brand_name ?? 'Simple Blog' }}</h3>
                                <p class="text-sm text-gray-600">{{ $brandingSettings->brand_tagline ?? 'Write, Share, Inspire' }}</p>
                            </div>
                        </div>
                        @if($brandingSettings->footer_text)
                            <p class="text-gray-600 text-sm leading-relaxed mb-6 max-w-md">
                                {{ $brandingSettings->footer_text }}
                            </p>
                        @else
                            <p class="text-gray-600 text-sm leading-relaxed mb-6 max-w-md">
                                {{ $brandingSettings->brand_description ?? 'A clean and simple blog platform designed for writers who want to focus on creating great content. Share your stories with the world.' }}
                            </p>
                        @endif

                        @if($brandingSettings->show_social_links)
                            <!-- Social Links -->
                            <div class="flex flex-wrap gap-3">
                                @if($brandingSettings->facebook_url)
                                    <a href="{{ $brandingSettings->facebook_url }}" target="_blank" rel="noopener noreferrer" class="w-8 h-8 bg-gray-100 hover:bg-indigo-100 rounded-lg flex items-center justify-center transition-all duration-200 hover:scale-105">
                                        <i class="fab fa-facebook text-gray-600 hover:text-indigo-600 text-sm"></i>
                                    </a>
                                @endif
                                @if($brandingSettings->twitter_url)
                                    <a href="{{ $brandingSettings->twitter_url }}" target="_blank" rel="noopener noreferrer" class="w-8 h-8 bg-gray-100 hover:bg-indigo-100 rounded-lg flex items-center justify-center transition-all duration-200 hover:scale-105">
                                        <i class="fab fa-twitter text-gray-600 hover:text-indigo-600 text-sm"></i>
                                    </a>
                                @endif
                                @if($brandingSettings->instagram_url)
                                    <a href="{{ $brandingSettings->instagram_url }}" target="_blank" rel="noopener noreferrer" class="w-8 h-8 bg-gray-100 hover:bg-indigo-100 rounded-lg flex items-center justify-center transition-all duration-200 hover:scale-105">
                                        <i class="fab fa-instagram text-gray-600 hover:text-indigo-600 text-sm"></i>
                                    </a>
                                @endif
                                @if($brandingSettings->linkedin_url)
                                    <a href="{{ $brandingSettings->linkedin_url }}" target="_blank" rel="noopener noreferrer" class="w-8 h-8 bg-gray-100 hover:bg-indigo-100 rounded-lg flex items-center justify-center transition-all duration-200 hover:scale-105">
                                        <i class="fab fa-linkedin text-gray-600 hover:text-indigo-600 text-sm"></i>
                                    </a>
                                @endif
                                @if($brandingSettings->youtube_url)
                                    <a href="{{ $brandingSettings->youtube_url }}" target="_blank" rel="noopener noreferrer" class="w-8 h-8 bg-gray-100 hover:bg-indigo-100 rounded-lg flex items-center justify-center transition-all duration-200 hover:scale-105">
                                        <i class="fab fa-youtube text-gray-600 hover:text-indigo-600 text-sm"></i>
                                    </a>
                                @endif
                                @if($brandingSettings->github_url)
                                    <a href="{{ $brandingSettings->github_url }}" target="_blank" rel="noopener noreferrer" class="w-8 h-8 bg-gray-100 hover:bg-indigo-100 rounded-lg flex items-center justify-center transition-all duration-200 hover:scale-105">
                                        <i class="fab fa-github text-gray-600 hover:text-indigo-600 text-sm"></i>
                                    </a>
                                @endif
                                @if($brandingSettings->pinterest_url)
                                    <a href="{{ $brandingSettings->pinterest_url }}" target="_blank" rel="noopener noreferrer" class="w-8 h-8 bg-gray-100 hover:bg-indigo-100 rounded-lg flex items-center justify-center transition-all duration-200 hover:scale-105">
                                        <i class="fab fa-pinterest text-gray-600 hover:text-indigo-600 text-sm"></i>
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>

                    <!-- Quick Links -->
                    <div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-4 uppercase tracking-wide">Quick Links</h4>
                        <ul class="space-y-2">
                            @auth
                                <li><a href="{{ route('dashboard') }}" class="text-sm text-gray-600 hover:text-indigo-600 transition-colors duration-200">Dashboard</a></li>
                                <li><a href="{{ route('blog.index') }}" class="text-sm text-gray-600 hover:text-indigo-600 transition-colors duration-200">Blog</a></li>
                                <li><a href="{{ route('blog.templates') }}" class="text-sm text-gray-600 hover:text-indigo-600 transition-colors duration-200">Templates</a></li>
                                <li><a href="{{ route('blog.create') }}" class="text-sm text-gray-600 hover:text-indigo-600 transition-colors duration-200">Create Post</a></li>
                            @else
                                <li><a href="{{ route('welcome') }}" class="text-sm text-gray-600 hover:text-indigo-600 transition-colors duration-200">Home</a></li>
                                <li><a href="{{ route('blog.index') }}" class="text-sm text-gray-600 hover:text-indigo-600 transition-colors duration-200">Blog</a></li>
                                <li><a href="{{ route('blog.case-studies') }}" class="text-sm text-gray-600 hover:text-indigo-600 transition-colors duration-200">Case Studies</a></li>
                                <li><a href="{{ route('blog.business-profile') }}" class="text-sm text-gray-600 hover:text-indigo-600 transition-colors duration-200">Business Profile</a></li>
                                <li><a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-indigo-600 transition-colors duration-200">Sign In</a></li>
                            @endauth
                        </ul>
                    </div>

                    <!-- Contact & Support -->
                    <div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-4 uppercase tracking-wide">Contact</h4>
                        <ul class="space-y-2">
                            @if($brandingSettings->show_contact_info)
                                @if($brandingSettings->contact_email)
                                    <li>
                                        <a href="mailto:{{ $brandingSettings->contact_email }}" class="text-sm text-gray-600 hover:text-indigo-600 transition-colors duration-200 flex items-center">
                                            <i class="fas fa-envelope mr-2 text-xs"></i>
                                            {{ $brandingSettings->contact_email }}
                                        </a>
                                    </li>
                                @endif
                                @if($brandingSettings->contact_phone)
                                    <li>
                                        <a href="tel:{{ $brandingSettings->contact_phone }}" class="text-sm text-gray-600 hover:text-indigo-600 transition-colors duration-200 flex items-center">
                                            <i class="fas fa-phone mr-2 text-xs"></i>
                                            {{ $brandingSettings->contact_phone }}
                                        </a>
                                    </li>
                                @endif
                                @if($brandingSettings->support_email)
                                    <li>
                                        <a href="mailto:{{ $brandingSettings->support_email }}" class="text-sm text-gray-600 hover:text-indigo-600 transition-colors duration-200 flex items-center">
                                            <i class="fas fa-life-ring mr-2 text-xs"></i>
                                            Support
                                        </a>
                                    </li>
                                @endif
                            @endif
                            @if($brandingSettings->show_address && $brandingSettings->full_address)
                                <li class="text-sm text-gray-600 flex items-start">
                                    <i class="fas fa-map-marker-alt mr-2 text-xs mt-1"></i>
                                    <span>{{ $brandingSettings->full_address }}</span>
                                </li>
                            @endif
                            <li><a href="{{ route('blog.case-studies') }}" class="text-sm text-gray-600 hover:text-indigo-600 transition-colors duration-200">Case Studies</a></li>
                            <li><a href="{{ route('blog.business-profile') }}" class="text-sm text-gray-600 hover:text-indigo-600 transition-colors duration-200">Business Profile</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Copyright -->
            <div class="py-6 border-t border-gray-200">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <p class="text-sm text-gray-500">
                        @if($brandingSettings->footer_copyright)
                            {!! $brandingSettings->footer_copyright !!}
                        @else
                            © {{ date('Y') }} {{ $brandingSettings->brand_name ?? 'Simple Blog' }}. All rights reserved.
                        @endif
                    </p>
                    <div class="flex space-x-6 mt-4 md:mt-0">
                        <a href="#" class="text-sm text-gray-500 hover:text-gray-700 transition-colors duration-200">Privacy</a>
                        <a href="#" class="text-sm text-gray-500 hover:text-gray-700 transition-colors duration-200">Terms</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <style>
        @keyframes blob {
            0% {
                transform: translate(0px, 0px) scale(1);
            }
            33% {
                transform: translate(30px, -50px) scale(1.1);
            }
            66% {
                transform: translate(-20px, 20px) scale(0.9);
            }
            100% {
                transform: translate(0px, 0px) scale(1);
            }
        }

        .animate-blob {
            animation: blob 7s infinite;
        }

        .animation-delay-2000 {
            animation-delay: 2s;
        }

        .animation-delay-4000 {
            animation-delay: 4s;
        }
    </style>
</body>

</html>
