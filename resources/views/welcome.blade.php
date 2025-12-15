<x-app-layout>
    <x-slot name="title">{{ $brandingSettings->brand_name ?? 'Personal Blog' }} - {{ $brandingSettings->brand_tagline ?? 'My Thoughts & Stories' }}</x-slot>

    <x-slot name="head">
        <meta name="description" content="{{ $brandingSettings->brand_description ?? 'A personal blog sharing thoughts, stories, and experiences.' }}">
        <meta name="keywords" content="blog, personal blog, writing, stories, articles">
        <meta name="robots" content="index, follow">
        <link rel="canonical" href="{{ $brandingSettings->website_url ?? url('/') }}">

        <!-- Open Graph / Facebook -->
        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ $brandingSettings->website_url ?? url('/') }}">
        <meta property="og:title" content="{{ $brandingSettings->brand_name ?? 'Personal Blog' }} - {{ $brandingSettings->brand_tagline ?? 'My Thoughts & Stories' }}">
        <meta property="og:description" content="{{ $brandingSettings->brand_description ?? 'A personal blog sharing thoughts, stories, and experiences.' }}">
        <meta property="og:site_name" content="{{ $brandingSettings->brand_name ?? 'Personal Blog' }}">
        <meta property="og:locale" content="en_US">

        <!-- Twitter -->
        <meta property="twitter:card" content="summary_large_image">
        <meta property="twitter:url" content="{{ $brandingSettings->website_url ?? url('/') }}">
        <meta property="twitter:title" content="{{ $brandingSettings->brand_name ?? 'Personal Blog' }} - {{ $brandingSettings->brand_tagline ?? 'My Thoughts & Stories' }}">
        <meta property="twitter:description" content="{{ $brandingSettings->brand_description ?? 'A personal blog sharing thoughts, stories, and experiences.' }}">
    </x-slot>

    <!-- Hero Section -->
    <div class="bg-brand-gradient py-16 md:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-4 px-4">
                    {{ $brandingSettings->brand_name ?? 'Personal Blog' }}
                </h1>
                @if($brandingSettings->brand_tagline)
                    <p class="text-base sm:text-xl md:text-2xl text-white/90 mb-8 px-4">
                        {{ $brandingSettings->brand_tagline }}
                    </p>
                @endif

                <!-- Search Form -->
                <form method="GET" action="{{ route('welcome') }}" class="max-w-2xl mx-auto px-4">
                    <div class="flex flex-col sm:flex-row gap-2">
                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Search blog posts..."
                               class="flex-1 px-6 py-4 rounded-lg text-gray-900 focus:outline-none focus:ring-2 focus:ring-white/50 text-lg">
                        <button type="submit"
                                class="px-4 sm:px-8 py-3 sm:py-4 bg-white font-semibold rounded-lg hover:bg-gray-100 transition-colors flex items-center justify-center text-sm sm:text-base"
                                style="color: {{ $brandingSettings->primary_color ?? '#6366f1' }};">
                            <i class="fas fa-search mr-2"></i>
                            Search
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Blog Posts Section -->
    <div class="py-12 bg-white min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if(isset($posts) && $posts->count() > 0)
                <div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <h2 class="text-2xl sm:text-3xl font-bold text-gray-900">
                        @if(request('search'))
                            Search Results for "{{ request('search') }}"
                        @else
                            Latest Posts
                        @endif
                    </h2>
                    <a href="{{ route('blog.index') }}"
                       class="inline-flex items-center px-4 sm:px-6 py-2 sm:py-3 text-white font-semibold rounded-lg transition-colors text-sm sm:text-base"
                       style="background-color: {{ $brandingSettings->primary_color ?? '#6366f1' }};"
                       onmouseover="this.style.backgroundColor='{{ $brandingSettings->secondary_color ?? '#8b5cf6' }}'"
                       onmouseout="this.style.backgroundColor='{{ $brandingSettings->primary_color ?? '#6366f1' }}'">
                        <i class="fas fa-arrow-right mr-2"></i>
                        View All Posts
                    </a>
                </div>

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
                                        <i class="fas fa-newspaper text-4xl text-gray-300"></i>
                                    </div>
                                </a>
                            @endif

                            <div class="p-6">
                                <div class="flex items-center gap-3 mb-3 text-sm text-gray-500">
                                    <span class="text-xs font-semibold px-2 py-1 rounded" style="background-color: {{ $brandingSettings->primary_color ?? '#6366f1' }}20; color: {{ $brandingSettings->primary_color ?? '#6366f1' }};">
                                        {{ $post->getTypeDisplayName() }}
                                    </span>
                                    <span>{{ $post->published_at->format('M d, Y') }}</span>
                                </div>

                                <h2 class="text-xl font-bold text-gray-900 mb-2 line-clamp-2 transition-colors">
                                    <a href="{{ route('blog.show', $post->slug) }}"
                                       style="color: {{ $brandingSettings->primary_color ?? '#6366f1' }};"
                                       onmouseover="this.style.color='{{ $brandingSettings->secondary_color ?? '#8b5cf6' }}'"
                                       onmouseout="this.style.color='{{ $brandingSettings->primary_color ?? '#6366f1' }}'">{{ $post->title }}</a>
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

                <!-- View All Link (if more than 6 posts) -->
                <div class="text-center mt-8">
                    <a href="{{ route('blog.index') }}"
                       class="inline-flex items-center px-8 py-4 bg-gray-100 text-gray-700 font-semibold rounded-lg hover:bg-gray-200 transition-colors">
                        <i class="fas fa-arrow-right mr-2"></i>
                        View All Posts
                    </a>
                </div>
            @else
                <!-- Empty State -->
                <div class="text-center py-16">
                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-{{ request('search') ? 'search' : 'newspaper' }} text-3xl text-gray-400"></i>
                    </div>
                    @if(request('search'))
                        <h3 class="text-2xl font-bold text-gray-900 mb-3">No Results Found</h3>
                        <p class="text-gray-600 mb-6">No posts found for "{{ request('search') }}"</p>
                        <a href="{{ route('welcome') }}"
                           class="inline-flex items-center px-4 sm:px-6 py-2 sm:py-3 text-white font-semibold rounded-lg transition-colors text-sm sm:text-base"
                           style="background-color: {{ $brandingSettings->primary_color ?? '#6366f1' }};"
                           onmouseover="this.style.backgroundColor='{{ $brandingSettings->secondary_color ?? '#8b5cf6' }}'"
                           onmouseout="this.style.backgroundColor='{{ $brandingSettings->primary_color ?? '#6366f1' }}'">
                            <i class="fas fa-arrow-left mr-2"></i>
                            Back to Home
                        </a>
                    @else
                        <h3 class="text-2xl font-bold text-gray-900 mb-3">No Posts Yet</h3>
                        <p class="text-gray-600">Check back soon for new content!</p>
                    @endif
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
