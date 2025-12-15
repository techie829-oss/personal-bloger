<x-guest-layout>
    <x-slot name="title">Login - {{ $brandingSettings->brand_name ?? 'Personal Blog' }}</x-slot>

    <x-slot name="head">
        <meta name="description" content="Sign in to your account to create posts and manage your content.">
        <meta name="keywords" content="login, sign in, account access">
        <meta name="robots" content="noindex, nofollow">
        <link rel="canonical" href="{{ url('/login') }}">
    </x-slot>

    <!-- Login Container -->
    <div class="w-full max-w-md mx-auto">
        <!-- Logo & Branding -->
        <div class="text-center mb-8">
            @if($brandingSettings->brand_logo)
                <div class="inline-block mb-4">
                    <img src="{{ asset('storage/' . $brandingSettings->brand_logo) }}"
                         alt="{{ $brandingSettings->brand_name }}"
                         class="h-16 w-auto mx-auto">
                </div>
            @else
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl shadow-lg mb-4 logo-gradient">
                    <i class="fas fa-pen-nib text-2xl text-white"></i>
                </div>
            @endif
            <h1 class="text-2xl sm:text-3xl font-bold text-white mb-2">
                {{ $brandingSettings->brand_name ?? 'Personal Blog' }}
            </h1>
            @if($brandingSettings->brand_tagline)
                <p class="text-white/80 text-sm">{{ $brandingSettings->brand_tagline }}</p>
            @endif
        </div>

        <!-- Login Card -->
        <div class="bg-white/95 backdrop-blur-sm rounded-2xl shadow-xl border border-white/20 p-6 sm:p-8">
            <!-- Header -->
            <div class="text-center mb-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-1">Sign In</h2>
                <p class="text-sm text-gray-600">Enter your credentials to continue</p>
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4 p-3 bg-green-50 border border-green-200 rounded-lg text-green-700 text-sm" :status="session('status')" />

            <!-- Login Form -->
            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <!-- Email Field -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-envelope text-gray-400 text-sm"></i>
                        </div>
                        <input id="email"
                               type="email"
                               name="email"
                               :value="old('email')"
                               required
                               autofocus
                               autocomplete="username"
                               placeholder="your@email.com"
                               class="w-full pl-10 pr-3 py-2 text-sm border border-gray-300 rounded-lg focus-ring-brand-primary transition-colors">
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs text-red-600" />
                </div>

                <!-- Password Field -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-gray-400 text-sm"></i>
                        </div>
                        <input id="password"
                               type="password"
                               name="password"
                               required
                               autocomplete="current-password"
                               placeholder="••••••••"
                               class="w-full pl-10 pr-3 py-2 text-sm border border-gray-300 rounded-lg focus-ring-brand-primary transition-colors">
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs text-red-600" />
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="flex items-center justify-between text-sm">
                    <label for="remember_me" class="flex items-center">
                        <input id="remember_me"
                               type="checkbox"
                               class="w-4 h-4 rounded border-gray-300"
                               name="remember">
                        <span class="ml-2 text-gray-700">{{ __('Remember me') }}</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="text-sm font-medium link-brand-primary transition-colors"
                           href="{{ route('password.request') }}">
                            {{ __('Forgot password?') }}
                        </a>
                    @endif
                </div>

                <!-- Sign In Button -->
                <button type="submit"
                        class="w-full text-white font-semibold py-2.5 px-4 rounded-lg shadow-md hover:shadow-lg transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 text-sm btn-brand-primary">
                    <i class="fas fa-sign-in-alt mr-2"></i>
                    Sign In
                </button>
            </form>
        </div>

        <!-- Feature Highlights -->
        <div class="mt-8 grid grid-cols-3 gap-4 text-center">
            <div class="text-white">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center mx-auto mb-2 icon-gradient-1 opacity-80">
                    <i class="fas fa-pen-nib text-lg"></i>
                </div>
                <p class="text-xs font-medium">Write Posts</p>
            </div>
            <div class="text-white">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center mx-auto mb-2 icon-gradient-2 opacity-80">
                    <i class="fas fa-file-alt text-lg"></i>
                </div>
                <p class="text-xs font-medium">Templates</p>
            </div>
            <div class="text-white">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center mx-auto mb-2 icon-gradient-3 opacity-80">
                    <i class="fas fa-chart-line text-lg"></i>
                </div>
                <p class="text-xs font-medium">Analytics</p>
            </div>
        </div>
    </div>
</x-guest-layout>
