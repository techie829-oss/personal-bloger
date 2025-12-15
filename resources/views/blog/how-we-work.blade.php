<x-app-layout>
    <x-slot name="title">Case Studies - {{ $brandingSettings->brand_name ?? 'Personal Blog' }}</x-slot>

    <x-slot name="head">
        <meta name="description" content="Explore case studies and success stories from our work.">
        <meta name="keywords" content="case studies, success stories, portfolio">
        <meta name="robots" content="index, follow">
        <link rel="canonical" href="{{ url('/case-studies') }}">

        <!-- Open Graph / Facebook -->
        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ url('/case-studies') }}">
        <meta property="og:title" content="Case Studies - {{ $brandingSettings->brand_name ?? 'Personal Blog' }}">
        <meta property="og:description" content="Explore case studies and success stories from our work.">
        <meta property="og:site_name" content="{{ $brandingSettings->brand_name ?? 'Personal Blog' }}">
        <meta property="og:locale" content="en_US">

        <!-- Twitter -->
        <meta property="twitter:card" content="summary_large_image">
        <meta property="twitter:url" content="{{ url('/case-studies') }}">
        <meta property="twitter:title" content="Case Studies - {{ $brandingSettings->brand_name ?? 'Personal Blog' }}">
        <meta property="twitter:description" content="Explore case studies and success stories from our work.">
    </x-slot>

    <!-- Hero Section with Dynamic Branding -->
    <div class="bg-brand-gradient py-16 md:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 sm:w-20 sm:h-20 bg-white/20 backdrop-blur-sm rounded-2xl shadow-2xl mb-6 sm:mb-8">
                    <i class="fas fa-folder-open text-2xl sm:text-4xl text-white"></i>
                </div>
                <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-4">Case Studies</h1>
                <p class="text-base sm:text-xl md:text-2xl text-white/90 max-w-3xl mx-auto px-4">
                    Success stories and detailed case studies from our work
                </p>
            </div>
        </div>
    </div>

    <!-- Case Studies Posts -->
    <div class="py-12 bg-white min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if(isset($posts) && $posts->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 mb-8">
                    @foreach($posts as $post)
                        <article class="bg-white border border-gray-200 rounded-lg overflow-hidden hover:shadow-lg transition-shadow duration-300 group">
                            @if($post->featured_image)
                                <a href="{{ route('blog.show', $post->slug) }}" class="block">
                                    <img src="{{ Storage::url($post->featured_image) }}"
                                         alt="{{ $post->title }}"
                                         class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300">
                                </a>
                            @else
                                <a href="{{ route('blog.show', $post->slug) }}" class="block">
                                    <div class="w-full h-48 flex items-center justify-center" style="background: linear-gradient(to right, {{ $brandingSettings->gradient_start ?? '#6366f1' }}, {{ $brandingSettings->gradient_end ?? '#8b5cf6' }}, {{ $brandingSettings->gradient_third ?? '#ec4899' }}); opacity: 0.1;">
                                        <i class="fas fa-folder-open text-4xl text-gray-300"></i>
            </div>
                                </a>
                            @endif

                            <div class="p-6">
                                <div class="flex items-center gap-3 mb-3 text-sm text-gray-500 flex-wrap">
                                    <span class="text-xs font-semibold px-2 py-1 rounded" style="background-color: {{ $brandingSettings->primary_color ?? '#6366f1' }}20; color: {{ $brandingSettings->primary_color ?? '#6366f1' }};">
                                        {{ $post->getTypeDisplayName() }}
                                    </span>
                                    @if($post->category)
                                        <span class="text-xs font-semibold px-2 py-1 rounded" style="background-color: {{ $brandingSettings->secondary_color ?? '#8b5cf6' }}20; color: {{ $brandingSettings->secondary_color ?? '#8b5cf6' }};">
                                            {{ $post->category }}
                                        </span>
                                    @endif
                                    <span>{{ $post->published_at->format('M d, Y') }}</span>
                </div>

                                <h2 class="text-xl font-bold text-gray-900 mb-2 line-clamp-2 transition-colors" style="color: {{ $brandingSettings->primary_color ?? '#6366f1' }};" onmouseover="this.style.color='{{ $brandingSettings->primary_color ?? '#6366f1' }}'" onmouseout="this.style.color='{{ $brandingSettings->primary_color ?? '#6366f1' }}'">
                                    <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                                </h2>

                                <p class="text-gray-600 mb-4 line-clamp-3 text-sm">
                                    {{ $post->excerpt ?: Str::limit(strip_tags($post->content), 150) }}
                                </p>

                                <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                                    <div class="flex items-center text-sm text-gray-500">
                                        <i class="fas fa-user-circle mr-2"></i>
                                        {{ $post->user->name }}
            </div>
                                    <div class="flex items-center text-sm text-gray-500">
                                        <i class="fas fa-eye mr-2"></i>
                                        {{ number_format($post->views) }}
                </div>
            </div>
        </div>
                        </article>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $posts->links() }}
                </div>
            @else
                <!-- Empty State -->
                <div class="text-center py-16">
                    <div class="w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6" style="background-color: {{ $brandingSettings->primary_color ?? '#6366f1' }}20;">
                        <i class="fas fa-folder-open text-3xl" style="color: {{ $brandingSettings->primary_color ?? '#6366f1' }};"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">No Case Studies Yet</h3>
                    <p class="text-gray-600 mb-8">Case studies will appear here when posts are created with type "Case Study" or category containing "case study".</p>
                    @auth
                        <a href="{{ route('blog.create') }}"
                           class="inline-flex items-center px-4 sm:px-8 py-2 sm:py-4 text-white font-semibold rounded-lg transition-colors shadow-lg hover:shadow-xl text-sm sm:text-base"
                           style="background: linear-gradient(to right, {{ $brandingSettings->gradient_start ?? '#6366f1' }}, {{ $brandingSettings->gradient_end ?? '#8b5cf6' }});">
                            <i class="fas fa-plus mr-2"></i>
                            Create Case Study
                        </a>
                    @endif
                </div>
            @endif

            <!-- Back to Home -->
            <div class="mt-8 sm:mt-12 text-center">
                <a href="{{ route('welcome') }}"
                   class="inline-flex items-center px-4 sm:px-6 py-2 sm:py-3 text-white font-semibold rounded-lg transition-colors text-sm sm:text-base"
                   style="background-color: {{ $brandingSettings->primary_color ?? '#6366f1' }};">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back to Home
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
