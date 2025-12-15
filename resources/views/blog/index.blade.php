<x-app-layout>
    <x-slot name="title">Blog Posts - Simple Blog</x-slot>

    <x-slot name="head">
        <meta name="description" content="Discover amazing articles, tutorials, and stories from our community of writers. Read the latest content on Simple Blog.">
        <meta name="keywords" content="blog, articles, stories, tutorials, writing, content">
        <meta name="robots" content="index, follow">
        <link rel="canonical" href="{{ url('/blog-posts') }}">

        <!-- Open Graph / Facebook -->
        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ url('/blog-posts') }}">
        <meta property="og:title" content="Blog Posts - Simple Blog">
        <meta property="og:description" content="Discover amazing articles, tutorials, and stories from our community of writers.">
        <meta property="og:site_name" content="Simple Blog">
        <meta property="og:locale" content="en_US">

        <!-- Twitter -->
        <meta property="twitter:card" content="summary_large_image">
        <meta property="twitter:url" content="{{ url('/blog-posts') }}">
        <meta property="twitter:title" content="Blog Posts - Simple Blog">
        <meta property="twitter:description" content="Discover amazing articles, tutorials, and stories from our community of writers.">
    </x-slot>

    <div class="py-12 bg-gradient-to-br from-gray-50 to-blue-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header with Buttons -->
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-2">Blog Posts</h1>
                    <p class="text-sm sm:text-base text-gray-600">Discover amazing content from our community</p>
                </div>
                @auth
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('blog.templates') }}"
                            class="bg-gradient-to-r from-green-600 to-teal-600 hover:from-green-700 hover:to-teal-700 text-white font-bold py-2 sm:py-3 px-4 sm:px-6 rounded-full shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105 text-sm sm:text-base">
                            <i class="fas fa-file-alt mr-2"></i><span class="hidden sm:inline">Use </span>Templates
                        </a>
                        <a href="{{ route('blog.create') }}"
                            class="bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white font-bold py-2 sm:py-3 px-4 sm:px-6 rounded-full shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105 text-sm sm:text-base">
                            <i class="fas fa-plus mr-2"></i>Create Post
                        </a>
                    </div>
                @endauth
            </div>

            <!-- Search and Filters -->
            <div
                class="bg-white/80 backdrop-blur-sm overflow-hidden shadow-xl sm:rounded-2xl mb-8 border border-white/20">
                <div class="p-4 sm:p-6 lg:p-8">
                    <form method="GET" action="{{ route('blog.index') }}" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                            <!-- Search -->
                            <div>
                                <label for="search" class="block text-sm font-semibold text-gray-700 mb-2">Search
                                    Posts</label>
                                <div class="relative">
                                    <i
                                        class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400 z-10"></i>
                                    <input type="text" name="search" id="search" value="{{ request('search') }}"
                                        class="w-full pl-12 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-300"
                                        placeholder="Search posts...">
                                </div>
                            </div>

                            <!-- Type Filter -->
                            <div>
                                <label for="type"
                                    class="block text-sm font-semibold text-gray-700 mb-2">Type</label>
                                <select name="type" id="type"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-300">
                                    <option value="">All Types</option>
                                    @foreach ($types as $key => $type)
                                        <option value="{{ $key }}"
                                            {{ request('type') == $key ? 'selected' : '' }}>
                                            {{ $type }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Category Filter -->
                            <div>
                                <label for="category"
                                    class="block text-sm font-semibold text-gray-700 mb-2">Category</label>
                                <select name="category" id="category"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-300">
                                    <option value="">All Categories</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category }}"
                                            {{ request('category') == $category ? 'selected' : '' }}>
                                            {{ $category }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Filter Buttons -->
                            <div class="flex items-end space-x-3">
                                <button type="submit"
                                    class="flex-1 bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white font-bold py-3 px-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                                    <i class="fas fa-filter mr-2"></i>Apply Filters
                                </button>
                                @if (request('search') || request('type') || request('category'))
                                    <a href="{{ route('blog.index') }}"
                                        class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-3 px-4 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300">
                                        <i class="fas fa-times"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Quick Category/Tag Filters -->
            <div class="mb-8">
                <div class="flex flex-wrap gap-3">
                    <!-- Popular Categories -->
                    @foreach ($categories as $category)
                        <a href="{{ route('blog.index', ['category' => $category]) }}"
                            class="px-4 py-2 bg-white/80 backdrop-blur-sm border border-gray-200 rounded-full text-sm font-medium text-gray-700 hover:bg-purple-50 hover:border-purple-200 hover:text-purple-700 transition-all duration-300">
                            {{ $category }}
                        </a>
                    @endforeach

                    <!-- Popular Tags -->
                    @php
                        $popularTags = [
                            'javascript',
                            'css',
                            'php',
                            'laravel',
                            'web-development',
                            'tutorial',
                            'guide',
                            'tips',
                            'performance',
                            'optimization',
                        ];
                    @endphp
                    @foreach ($popularTags as $tag)
                        <a href="{{ route('blog.index', ['search' => $tag]) }}"
                            class="px-4 py-2 bg-purple-50 border border-purple-200 rounded-full text-sm font-medium text-purple-700 hover:bg-purple-100 hover:border-purple-300 transition-all duration-300">
                            #{{ $tag }}
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Blog Posts Grid -->
            @if ($posts->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 lg:gap-8">
                    @foreach ($posts as $post)
                        <div
                            class="group bg-white/80 backdrop-blur-sm overflow-hidden shadow-xl sm:rounded-2xl hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 border border-white/20">
                            <!-- Featured Image -->
                            @if ($post->featured_image)
                                <div class="aspect-w-16 aspect-h-9">
                                    <img src="{{ Storage::url($post->featured_image) }}" alt="{{ $post->title }}"
                                        class="w-full h-48 object-cover">
                                </div>
                            @else
                                <div
                                    class="w-full h-48 bg-gradient-to-br from-blue-100 to-purple-100 flex items-center justify-center">
                                    <i class="fas fa-newspaper text-4xl text-gray-400"></i>
                                </div>
                            @endif

                            <div class="p-8">
                                <!-- Post Meta -->
                                <div class="flex items-center text-sm text-gray-500 mb-4">
                                    <span
                                        class="bg-gradient-to-r from-blue-500 to-purple-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-lg">
                                        {{ $post->getTypeDisplayName() }}
                                    </span>
                                    @if ($post->category)
                                        <span
                                            class="ml-3 bg-gray-100 text-gray-700 text-xs font-semibold px-3 py-1 rounded-full">
                                            {{ $post->category }}
                                        </span>
                                    @endif
                                </div>

                                <!-- Title -->
                                <h3
                                    class="text-xl font-bold text-gray-900 mb-3 line-clamp-2 group-hover:text-purple-600 transition-colors duration-300">
                                    <a href="{{ route('blog.show', $post->slug) }}"
                                        class="hover:text-purple-600 transition-colors">
                                        {{ $post->title }}
                                    </a>
                                </h3>

                                <!-- Excerpt -->
                                @if ($post->excerpt)
                                    <p class="text-gray-600 mb-4 line-clamp-3 leading-relaxed">{{ $post->excerpt }}</p>
                                @endif

                                <!-- Tags -->
                                @if ($post->tags && count($post->tags) > 0)
                                    <div class="flex flex-wrap gap-2 mb-6">
                                        @foreach (array_slice($post->tags, 0, 3) as $tag)
                                            <a href="{{ route('blog.index', ['search' => $tag]) }}"
                                                class="bg-purple-50 text-purple-700 text-xs font-medium px-3 py-1 rounded-full border border-purple-200 hover:bg-purple-100 hover:border-purple-300 transition-all duration-300">
                                                #{{ $tag }}
                                            </a>
                                        @endforeach
                                        @if (count($post->tags) > 3)
                                            <span
                                                class="text-gray-500 text-xs font-medium">+{{ count($post->tags) - 3 }}
                                                more</span>
                                        @endif
                                    </div>
                                @endif

                                <!-- Post Stats -->
                                <div class="flex items-center justify-between text-sm text-gray-500 mb-6">
                                    <div class="flex items-center space-x-4">
                                        <span class="flex items-center bg-gray-50 px-3 py-1 rounded-full">
                                            <i class="fas fa-eye mr-2 text-purple-500"></i>
                                            {{ number_format($post->views) }}
                                        </span>
                                        <span class="flex items-center bg-gray-50 px-3 py-1 rounded-full">
                                            <i class="fas fa-users mr-2 text-blue-500"></i>
                                            {{ number_format($post->unique_visitors) }}
                                        </span>
                                    </div>
                                    <span
                                        class="bg-gray-50 px-3 py-1 rounded-full font-medium">{{ $post->published_at->diffForHumans() }}</span>
                                </div>

                                <!-- Author -->
                                <div class="pt-4 border-t border-gray-100">
                                    <div class="flex items-center">
                                        <div
                                            class="w-10 h-10 bg-gradient-to-r from-purple-500 to-blue-500 rounded-full flex items-center justify-center shadow-lg">
                                            <i class="fas fa-user text-white"></i>
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm font-semibold text-gray-900">{{ $post->user->name }}</p>
                                            {{-- <p class="text-xs text-gray-500">{{ $post->user->email }}</p> --}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-12">
                    {{ $posts->links() }}
                </div>
            @else
                <!-- No Posts Found -->
                <div
                    class="bg-white/80 backdrop-blur-sm overflow-hidden shadow-xl sm:rounded-2xl border border-white/20">
                    <div class="p-16 text-center">
                        <div
                            class="w-24 h-24 bg-gradient-to-r from-purple-100 to-blue-100 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-newspaper text-4xl text-purple-500"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-3">No blog posts found</h3>
                        <p class="text-gray-600 mb-8 max-w-md mx-auto">
                            @if (request('search') || request('type') || request('category'))
                                Try adjusting your search criteria or filters to find what you're looking for.
                            @else
                                Be the first to create an amazing blog post and share your knowledge with the community!
                            @endif
                        </p>
                        @auth
                            <a href="{{ route('blog.create') }}"
                                class="bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white font-bold py-4 px-8 rounded-full shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                                <i class="fas fa-plus mr-2"></i>Create Your First Post
                            </a>
                        @endauth
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
