<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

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
            }

            .bg-brand-gradient {
                background: var(--brand-gradient);
            }

            .bg-brand-primary {
                background-color: var(--brand-primary);
            }

            .bg-brand-secondary {
                background-color: var(--brand-secondary);
            }

            .text-brand-primary {
                color: var(--brand-primary);
            }

            .text-brand-secondary {
                color: var(--brand-secondary);
            }

            .border-brand-primary {
                border-color: var(--brand-primary);
            }

            .focus-ring-brand-primary:focus {
                border-color: var(--brand-primary);
                box-shadow: 0 0 0 2px color-mix(in srgb, var(--brand-primary) 40%, transparent);
                outline: none;
            }

            .btn-brand-primary {
                background-color: var(--brand-primary);
                --tw-ring-color: var(--brand-primary);
            }

            .btn-brand-primary:hover {
                background-color: var(--brand-secondary);
            }

            .link-brand-primary {
                color: var(--brand-primary);
            }

            .link-brand-primary:hover {
                color: var(--brand-secondary);
            }

            .icon-gradient-1 {
                background: linear-gradient(to right, var(--brand-gradient-start), var(--brand-gradient-end));
            }

            .icon-gradient-2 {
                background: linear-gradient(to right, var(--brand-gradient-end), var(--brand-gradient-third));
            }

            .icon-gradient-3 {
                background: linear-gradient(to right, var(--brand-gradient-third), var(--brand-primary));
            }

            .logo-gradient {
                background: var(--brand-gradient);
            }

            input[type="checkbox"] {
                accent-color: var(--brand-primary);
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
    <body class="font-sans antialiased bg-brand-gradient min-h-screen">
        <!-- Animated Background Elements -->
        <div class="fixed inset-0 -z-10">
            <div class="absolute top-0 -left-4 w-72 h-72 bg-purple-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob"></div>
            <div class="absolute top-0 -right-4 w-72 h-72 bg-yellow-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-2000"></div>
            <div class="absolute -bottom-8 left-20 w-72 h-72 bg-pink-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-4000"></div>
        </div>

        <!-- Floating Particles -->
        <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
            <div class="absolute top-1/4 left-1/4 w-2 h-2 bg-white rounded-full opacity-60 animate-ping"></div>
            <div class="absolute top-3/4 right-1/4 w-1 h-1 bg-purple-300 rounded-full opacity-80 animate-pulse"></div>
            <div class="absolute top-1/2 left-3/4 w-1.5 h-1.5 bg-yellow-300 rounded-full opacity-70 animate-bounce"></div>
        </div>

        <!-- Main Content -->
        <div class="min-h-screen w-full flex items-center justify-center px-4 sm:px-6 lg:px-8 py-8">
            {{ $slot }}
        </div>

        <!-- Footer -->
        <div class="fixed bottom-0 left-0 right-0 text-center pb-4 z-10">
            <div class="bg-white/20 backdrop-blur-sm rounded-full px-4 sm:px-6 py-2 inline-block">
                <p class="text-xs sm:text-sm text-white/90 font-medium">
                    © {{ date('Y') }} {{ $brandingSettings->brand_name ?? 'Personal Blog' }}. All rights reserved.
                </p>
            </div>
        </div>

        <style>
            @keyframes blob {
                0% { transform: translate(0px, 0px) scale(1); }
                33% { transform: translate(30px, -50px) scale(1.1); }
                66% { transform: translate(-20px, 20px) scale(0.9); }
                100% { transform: translate(0px, 0px) scale(1); }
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
