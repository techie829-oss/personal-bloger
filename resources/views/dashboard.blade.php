<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Welcome Header -->
        <div class="mb-8">
            <div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 rounded-3xl p-8 text-white relative overflow-hidden">
                <!-- Background Pattern -->
                <div class="absolute inset-0 bg-black/10"></div>
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -translate-y-16 translate-x-16"></div>
                <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/5 rounded-full translate-y-12 -translate-x-12"></div>

                <div class="relative z-10">
                    <h1 class="text-4xl font-bold text-white mb-2">
                        Welcome back, {{ Auth::user()->name }}! ✨
                    </h1>
                    <p class="text-indigo-100 text-lg">
                        Ready to create your next great post?
                    </p>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="mb-8">
            <div class="flex flex-wrap gap-4">
                <a href="{{ route('blog.create') }}"
                   class="bg-white/80 backdrop-blur-sm border border-white/20 text-gray-700 px-6 py-3 rounded-2xl hover:bg-white hover:shadow-lg transition-all duration-200 flex items-center shadow-sm">
                    <i class="fas fa-plus mr-3 text-indigo-600"></i>
                    New Post
                </a>
                <a href="{{ route('blog.index') }}"
                   class="bg-white/80 backdrop-blur-sm border border-white/20 text-gray-700 px-6 py-3 rounded-2xl hover:bg-white hover:shadow-lg transition-all duration-200 flex items-center shadow-sm">
                    <i class="fas fa-newspaper mr-3 text-purple-600"></i>
                    View All Posts
                </a>
                <a href="{{ route('blog.templates') }}"
                   class="bg-white/80 backdrop-blur-sm border border-white/20 text-gray-700 px-6 py-3 rounded-2xl hover:bg-white hover:shadow-lg transition-all duration-200 flex items-center shadow-sm">
                    <i class="fas fa-file-alt mr-3 text-pink-600"></i>
                    Use Templates
                </a>
                <a href="{{ route('blog.analytics') }}"
                   class="bg-white/80 backdrop-blur-sm border border-white/20 text-gray-700 px-6 py-3 rounded-2xl hover:bg-white hover:shadow-lg transition-all duration-200 flex items-center shadow-sm">
                    <i class="fas fa-chart-line mr-3 text-blue-600"></i>
                    Analytics
                </a>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}"
                       class="bg-white/80 backdrop-blur-sm border border-white/20 text-gray-700 px-6 py-3 rounded-2xl hover:bg-white hover:shadow-lg transition-all duration-200 flex items-center shadow-sm">
                        <i class="fas fa-cog mr-3 text-indigo-600"></i>
                        Admin Settings
                    </a>
                @endif
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Total Posts -->
            <div class="group bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 border border-white/20">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-newspaper text-xl text-white"></i>
                        </div>
                        <div class="text-right">
                            <div class="text-2xl font-bold text-gray-900">{{ $stats['total_blog_posts'] ?? 0 }}</div>
                            <div class="text-sm text-gray-500">Total Posts</div>
                        </div>
                    </div>
                    <div class="flex items-center text-sm text-gray-600">
                        <i class="fas fa-arrow-up text-green-500 mr-1"></i>
                        <span class="text-green-600 font-medium">Published</span>
                    </div>
                </div>
            </div>

            <!-- Total Views -->
            <div class="group bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 border border-white/20">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-eye text-xl text-white"></i>
                        </div>
                        <div class="text-right">
                            <div class="text-2xl font-bold text-gray-900">{{ number_format($stats['total_blog_views'] ?? 0) }}</div>
                            <div class="text-sm text-gray-500">Total Views</div>
                        </div>
                    </div>
                    <div class="flex items-center text-sm text-gray-600">
                        <i class="fas fa-chart-line text-blue-500 mr-1"></i>
                        <span class="text-blue-600 font-medium">Growing</span>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="group bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 border border-white/20">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-pink-500 to-pink-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-clock text-xl text-white"></i>
                        </div>
                        <div class="text-right">
                            <div class="text-2xl font-bold text-gray-900">
                                @php
                                    $recentPosts = Auth::user()->blogPosts()->where('created_at', '>=', now()->subDays(7))->count();
                                    echo $recentPosts;
                                @endphp
                            </div>
                            <div class="text-sm text-gray-500">This Week</div>
                        </div>
                    </div>
                    <div class="flex items-center text-sm text-gray-600">
                        <i class="fas fa-calendar text-pink-500 mr-1"></i>
                        <span class="text-pink-600 font-medium">Last 7 days</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Cards -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Quick Actions -->
            <div class="bg-white/80 backdrop-blur-sm rounded-3xl shadow-lg border border-white/20 p-8">
                <h3 class="text-2xl font-bold text-gray-900 mb-6">Quick Actions</h3>
                <div class="space-y-4">
                    <a href="{{ route('blog.create') }}"
                       class="flex items-center p-4 bg-gradient-to-r from-indigo-50 to-indigo-100 rounded-2xl border border-indigo-200 hover:from-indigo-100 hover:to-indigo-200 transition-all duration-200 group">
                        <div class="w-12 h-12 bg-indigo-500 rounded-xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform duration-200">
                            <i class="fas fa-plus text-white text-lg"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900">Create New Post</h4>
                            <p class="text-sm text-gray-600">Start writing your next article</p>
                        </div>
                    </a>

                    <a href="{{ route('blog.templates') }}"
                       class="flex items-center p-4 bg-gradient-to-r from-purple-50 to-purple-100 rounded-2xl border border-purple-200 hover:from-purple-100 hover:to-purple-200 transition-all duration-200 group">
                        <div class="w-12 h-12 bg-purple-500 rounded-xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform duration-200">
                            <i class="fas fa-file-alt text-white text-lg"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900">Use Templates</h4>
                            <p class="text-sm text-gray-600">Start with a professional template</p>
                        </div>
                    </a>

                    <a href="{{ route('blog.index') }}"
                       class="flex items-center p-4 bg-gradient-to-r from-pink-50 to-pink-100 rounded-2xl border border-pink-200 hover:from-pink-100 hover:to-pink-200 transition-all duration-200 group">
                        <div class="w-12 h-12 bg-pink-500 rounded-xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform duration-200">
                            <i class="fas fa-newspaper text-white text-lg"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900">View All Posts</h4>
                            <p class="text-sm text-gray-600">Browse your published articles</p>
                        </div>
                    </a>

                    <a href="{{ route('profile.edit') }}"
                       class="flex items-center p-4 bg-gradient-to-r from-blue-50 to-blue-100 rounded-2xl border border-blue-200 hover:from-blue-100 hover:to-blue-200 transition-all duration-200 group">
                        <div class="w-12 h-12 bg-blue-500 rounded-xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform duration-200">
                            <i class="fas fa-user text-white text-lg"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900">Profile Settings</h4>
                            <p class="text-sm text-gray-600">Update your account information</p>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Recent Posts -->
            <div class="bg-white/80 backdrop-blur-sm rounded-3xl shadow-lg border border-white/20 p-8">
                <h3 class="text-2xl font-bold text-gray-900 mb-6">Recent Posts</h3>
                <div class="space-y-4">
                    @php
                        $recentPosts = Auth::user()->blogPosts()->latest()->take(5)->get();
                    @endphp

                    @forelse($recentPosts as $post)
                        <div class="flex items-center p-4 bg-gray-50 rounded-2xl hover:bg-gray-100 transition-colors">
                            <div class="w-10 h-10 bg-indigo-500 rounded-lg flex items-center justify-center mr-4">
                                <i class="fas fa-file-alt text-white text-sm"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <a href="{{ route('blog.show', $post->slug) }}" class="font-medium text-gray-900 hover:text-indigo-600 truncate block">
                                    {{ $post->title }}
                                </a>
                                <p class="text-sm text-gray-600">
                                    {{ $post->status }} • {{ $post->created_at->diffForHumans() }}
                                </p>
                            </div>
                            <div class="ml-4 text-right">
                                <div class="text-sm font-semibold text-indigo-600">{{ $post->views }}</div>
                                <div class="text-xs text-gray-500">views</div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8">
                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-newspaper text-2xl text-gray-400"></i>
                            </div>
                            <h4 class="font-semibold text-gray-900 mb-2">No posts yet</h4>
                            <p class="text-sm text-gray-600 mb-4">Create your first blog post to get started!</p>
                            <a href="{{ route('blog.create') }}"
                               class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700 transition-colors">
                                <i class="fas fa-plus mr-2"></i>
                                Create Post
                            </a>
                        </div>
                    @endforelse

                    @if($recentPosts->count() > 0)
                        <div class="pt-4 border-t border-gray-200">
                            <a href="{{ route('blog.index') }}"
                               class="text-indigo-600 hover:text-indigo-700 font-medium text-sm flex items-center justify-center">
                                View All Posts
                                <i class="fas fa-arrow-right ml-2"></i>
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
