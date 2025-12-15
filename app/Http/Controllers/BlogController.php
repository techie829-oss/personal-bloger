<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\BlogVisitor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class BlogController extends Controller
{
    /**
     * Display welcome/homepage with hero section and latest posts
     */
    public function welcome(Request $request)
    {
        $query = BlogPost::with('user')
            ->published()
            ->orderBy('published_at', 'desc');

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        // Get maximum 6 posts
        $posts = $query->take(6)->get();

        return view('welcome', compact('posts'));
    }

    /**
     * Display a listing of blog posts
     */
    public function index(Request $request)
    {
        $query = BlogPost::with('user')
            ->published()
            ->orderBy('published_at', 'desc');

        // Filter by type
        if ($request->has('type') && $request->type) {
            $query->byType($request->type);
        }

        // Filter by category
        if ($request->has('category') && $request->category) {
            $query->byCategory($request->category);
        }

        // Search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        $posts = $query->paginate(12);

        // Get categories and types for filters
        $categories = BlogPost::published()->distinct()->pluck('category')->filter();
        $types = BlogPost::TYPES;

        return view('blog.index', compact('posts', 'categories', 'types'));
    }

    /**
     * Show the form for creating a new blog post
     */
    public function create()
    {
        $types = BlogPost::TYPES;

        return view('blog.create', compact('types'));
    }

    /**
     * Store a newly created blog post
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'content_type' => 'required|in:' . implode(',', array_keys(BlogPost::CONTENT_TYPES)),
            'type' => 'required|in:' . implode(',', array_keys(BlogPost::TYPES)),
            'category' => 'nullable|string|max:100',
            'tags' => 'nullable|array',
            'tags.*' => 'string|max:50',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'attachments.*' => 'nullable|file|max:10240',
            'meta_title' => 'nullable|string|max:60',
            'meta_description' => 'nullable|string|max:160',
            'meta_keywords' => 'nullable|array',
            'canonical_url' => 'nullable|url',
            'status' => 'required|in:draft,published,scheduled',
            'scheduled_at' => 'nullable|date|after:now|required_if:status,scheduled',
        ]);

        $user = Auth::user();

        // Handle featured image
        $featuredImage = null;
        if ($request->hasFile('featured_image')) {
            $featuredImage = $request->file('featured_image')->store('blog/featured', 'public');
        }

        // Handle gallery images
        $galleryImages = [];
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $image) {
                $galleryImages[] = $image->store('blog/gallery', 'public');
            }
        }

        // Handle attachments
        $attachments = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $attachments[] = [
                    'path' => $file->store('blog/attachments', 'public'),
                    'name' => $file->getClientOriginalName(),
                    'size' => $file->getSize(),
                ];
            }
        }

        // Prepare data for mass assignment
        $data = [
            'user_id' => $user->id,
            'title' => $request->input('title'),
            'slug' => BlogPost::generateSlug($request->input('title')),
            'excerpt' => $request->input('excerpt'),
            'content' => $request->input('content'),
            'content_type' => $request->input('content_type'),
            'type' => $request->input('type'),
            'category' => $request->input('category'),
            'tags' => $request->input('tags'),
            'featured_image' => $featuredImage,
            'gallery_images' => $galleryImages,
            'attachments' => $attachments,
            'meta_title' => $request->input('meta_title'),
            'meta_description' => $request->input('meta_description'),
            'meta_keywords' => $request->input('meta_keywords'),
            'canonical_url' => $request->input('canonical_url'),
            'status' => $request->input('status'),
        ];

        if ($request->status === 'published') {
            $data['published_at'] = now();
        } elseif ($request->status === 'scheduled') {
            $data['scheduled_at'] = $request->scheduled_at;
        }

        $post = BlogPost::create($data);

        return redirect()->route('blog.show', $post->slug)
            ->with('success', 'Blog post created successfully!');
    }

    /**
     * Display the specified blog post
     */
    public function show(string $slug)
    {
        $post = BlogPost::with(['user', 'visitors'])
            ->where('slug', $slug)
            ->published()
            ->firstOrFail();

        // Track visitor
        $this->trackVisitor($post);

        // Get related posts
        $relatedPosts = $post->getRelatedPosts(6);

        // Get popular posts
        $popularPosts = BlogPost::published()
            ->where('id', '!=', $post->id)
            ->orderBy('views', 'desc')
            ->limit(5)
            ->get();

        // Get categories with post counts
        $categories = BlogPost::published()
            ->selectRaw('category, COUNT(*) as count')
            ->whereNotNull('category')
            ->groupBy('category')
            ->orderBy('count', 'desc')
            ->pluck('count', 'category')
            ->take(8);

        // Get popular tags with post counts
        $popularTags = BlogPost::published()
            ->whereNotNull('tags')
            ->get()
            ->flatMap(function ($post) {
                return $post->tags ?? [];
            })
            ->countBy()
            ->sortDesc()
            ->take(12);

        return view('blog.show', compact('post', 'relatedPosts', 'popularPosts', 'categories', 'popularTags'));
    }

    /**
     * Show the form for editing the specified blog post
     */
    public function edit(BlogPost $post)
    {
        $this->authorize('update', $post);

        $types = BlogPost::TYPES;

        return view('blog.edit', compact('post', 'types'));
    }

    /**
     * Update the specified blog post
     */
    public function update(Request $request, BlogPost $post)
    {
        $this->authorize('update', $post);

        $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'type' => 'required|in:' . implode(',', array_keys(BlogPost::TYPES)),
            'category' => 'nullable|string|max:100',
            'tags' => 'nullable|array',
            'tags.*' => 'string|max:50',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'attachments.*' => 'nullable|file|max:10240',
            'meta_title' => 'nullable|string|max:60',
            'meta_description' => 'nullable|string|max:160',
            'meta_keywords' => 'nullable|array',
            'canonical_url' => 'nullable|url',
            'status' => 'required|in:draft,published,archived,scheduled',
            'scheduled_at' => 'nullable|date|after:now|required_if:status,scheduled',
        ]);

        // Handle featured image
        if ($request->hasFile('featured_image')) {
            // Delete old image
            if ($post->featured_image) {
                Storage::disk('public')->delete($post->featured_image);
            }
            $post->featured_image = $request->file('featured_image')->store('blog/featured', 'public');
        }

        // Handle gallery images
        if ($request->hasFile('gallery_images')) {
            // Delete old images
            if ($post->gallery_images) {
                foreach ($post->gallery_images as $image) {
                    Storage::disk('public')->delete($image);
                }
            }
            $galleryImages = [];
            foreach ($request->file('gallery_images') as $image) {
                $galleryImages[] = $image->store('blog/gallery', 'public');
            }
            $post->gallery_images = $galleryImages;
        }

        // Handle attachments
        if ($request->hasFile('attachments')) {
            // Delete old attachments
            if ($post->attachments) {
                foreach ($post->attachments as $attachment) {
                    Storage::disk('public')->delete($attachment['path']);
                }
            }
            $attachments = [];
            foreach ($request->file('attachments') as $file) {
                $attachments[] = [
                    'path' => $file->store('blog/attachments', 'public'),
                    'name' => $file->getClientOriginalName(),
                    'size' => $file->getSize(),
                ];
            }
            $post->attachments = $attachments;
        }

        // Prepare data for update
        $data = [
            'title' => $request->input('title'),
            'excerpt' => $request->input('excerpt'),
            'content' => $request->input('content'),
            'content_type' => $request->input('content_type'),
            'type' => $request->input('type'),
            'category' => $request->input('category'),
            'tags' => $request->input('tags'),
            'meta_title' => $request->input('meta_title'),
            'meta_description' => $request->input('meta_description'),
            'meta_keywords' => $request->input('meta_keywords'),
            'canonical_url' => $request->input('canonical_url'),
            'status' => $request->input('status'),
        ];

        if ($request->status === 'published' && !$post->published_at) {
            $data['published_at'] = now();
        } elseif ($request->status === 'scheduled') {
            $data['scheduled_at'] = $request->scheduled_at;
        }

        $post->update($data);

        return redirect()->route('blog.show', $post->slug)
            ->with('success', 'Blog post updated successfully!');
    }

    /**
     * Remove the specified blog post
     */
    public function destroy(BlogPost $post)
    {
        $this->authorize('delete', $post);

        // Delete images and attachments
        if ($post->featured_image) {
            Storage::disk('public')->delete($post->featured_image);
        }

        if ($post->gallery_images) {
            foreach ($post->gallery_images as $image) {
                Storage::disk('public')->delete($image);
            }
        }

        if ($post->attachments) {
            foreach ($post->attachments as $attachment) {
                Storage::disk('public')->delete($attachment['path']);
            }
        }

        $post->delete();

        return redirect()->route('blog.index')
            ->with('success', 'Blog post deleted successfully!');
    }

    /**
     * Track visitor with basic tracking logic
     */
    public function trackVisitor(BlogPost $post): void
    {
        $request = request();
        $ip = $request->ip();
        $userAgent = $request->userAgent();
        $currentUser = Auth::user();

        // Skip tracking for self visits
        if ($currentUser && $currentUser->id === $post->user_id) {
            return;
        }

        // Check if this is a unique visit (same IP, same post, within 24 hours)
        $existingVisit = $post->visitors()
            ->where('ip_address', $ip)
            ->where('visited_at', '>=', now()->subDay())
            ->first();

        $isUniqueVisit = !$existingVisit;

        // Create visitor record
        $visitor = BlogVisitor::create([
            'blog_post_id' => $post->id,
            'user_id' => $currentUser ? $currentUser->id : null,
            'ip_address' => $ip,
            'user_agent' => $userAgent,
            'visited_at' => now(),
            'is_unique_visit' => $isUniqueVisit,
            'is_bounce' => false,
        ]);

        // Increment post views
        $post->incrementViews();
    }

    /**
     * Handle visitor leaving (AJAX call)
     */
    public function trackLeave(Request $request, BlogPost $post)
    {
        $visitor = $post->visitors()
            ->where('ip_address', $request->ip())
            ->where('visited_at', '>=', now()->subHour())
            ->latest()
            ->first();

        if ($visitor) {
            $visitor->time_spent_seconds = $request->input('time_spent', 0);
            $visitor->scroll_depth_percentage = $request->input('scroll_depth', 0);
            $visitor->is_bounce = $request->input('is_bounce', false);
            $visitor->save();

            // Update post engagement metrics
            $post->updateEngagementMetrics(
                $visitor->time_spent_seconds,
                $visitor->scroll_depth_percentage,
                $visitor->is_bounce
            );
        }

        return response()->json(['success' => true]);
    }

    /**
     * Get blog analytics for user (simplified - view counts only)
     */
    public function analytics()
    {
        $user = Auth::user();

        $posts = $user->blogPosts()
            ->withCount('visitors')
            ->orderBy('created_at', 'desc')
            ->get();

        $totalViews = $posts->sum('views');
        $totalVisitors = $posts->sum('visitors_count');

        return view('blog.analytics', compact('posts', 'totalViews', 'totalVisitors'));
    }

    /**
     * Show templates page
     */
    public function templates()
    {
        return view('blog.templates');
    }

    /**
     * Show case studies page
     */
    public function howWeWork(Request $request)
    {
        $query = BlogPost::with('user')
            ->published()
            ->where(function ($q) {
                $q->where('type', 'case_study')
                  ->orWhereRaw('LOWER(category) LIKE ?', ['%case study%'])
                  ->orWhereRaw('LOWER(category) LIKE ?', ['%case-study%'])
                  ->orWhereRaw('LOWER(category) LIKE ?', ['%casestudy%']);
            })
            ->orderBy('published_at', 'desc');

        $posts = $query->paginate(12);

        return view('blog.how-we-work', compact('posts'));
    }

    /**
     * Show business profile page
     */
    public function businessProfile(Request $request)
    {
        $query = BlogPost::with('user')
            ->published()
            ->where(function ($q) {
                $q->whereIn('type', ['business_page', 'company_portfolio', 'personal_portfolio'])
                  ->orWhereRaw('LOWER(category) LIKE ?', ['%business%'])
                  ->orWhereRaw('LOWER(category) LIKE ?', ['%profile%'])
                  ->orWhereRaw('LOWER(category) LIKE ?', ['%portfolio%']);
            })
            ->orderBy('published_at', 'desc');

        $posts = $query->paginate(12);

        return view('blog.business-profile', compact('posts'));
    }
}
