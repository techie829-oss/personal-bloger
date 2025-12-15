<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\AiController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [BlogController::class, 'welcome'])->name('welcome');

// Laravel Breeze authentication routes
require __DIR__ . '/auth.php';

// Protected routes
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        $user = auth()->user();
        $stats = [
            'total_blog_posts' => $user->blogPosts()->count(),
            'total_blog_views' => $user->blogPosts()->sum('views'),
        ];
        return view('dashboard', compact('stats'));
    })->name('dashboard');

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    // Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy'); // Disabled - delete account option removed

    // AI routes
    Route::post('/ai/generate-blog', [AiController::class, 'generateBlog'])->name('ai.generate-blog');
    Route::post('/ai/generate-image', [AiController::class, 'generateImage'])->name('ai.generate-image');
    Route::post('/ai/analyze-image', [AiController::class, 'analyzeImage'])->name('ai.analyze-image');

    // Blog routes (Authenticated)
    Route::get('/blog-posts/create', [BlogController::class, 'create'])->name('blog.create');
    Route::post('/blog-posts', [BlogController::class, 'store'])->name('blog.store');
    Route::get('/blog-posts/analytics', [BlogController::class, 'analytics'])->name('blog.analytics');
    Route::get('/blog-posts/{post}/edit', [BlogController::class, 'edit'])->name('blog.edit');
    Route::put('/blog-posts/{post}', [BlogController::class, 'update'])->name('blog.update');
    Route::delete('/blog-posts/{post}', [BlogController::class, 'destroy'])->name('blog.destroy');
    Route::get('/blog-posts/{post}/analytics', [BlogController::class, 'postAnalytics'])->name('blog.post-analytics');
});

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/branding-settings', [\App\Http\Controllers\AdminController::class, 'brandingSettings'])->name('branding-settings');
    Route::post('/branding-settings', [\App\Http\Controllers\AdminController::class, 'updateBrandingSettings'])->name('branding-settings.update');
});

// phpMyAdmin route (admin only)
Route::middleware(['auth', 'admin'])->prefix('phpmyadmin')->group(function () {
    Route::any('/{path?}', [\App\Http\Controllers\PhpMyAdminController::class, 'proxy'])->where('path', '.*')->name('phpmyadmin');
});

// Blog routes (Public)
Route::get('/blog-posts', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog-posts/templates', [BlogController::class, 'templates'])->name('blog.templates');
Route::get('/case-studies', [BlogController::class, 'howWeWork'])->name('blog.case-studies');
Route::get('/business-profile', [BlogController::class, 'businessProfile'])->name('blog.business-profile');
Route::post('/blog-posts/{post}/track-leave', [BlogController::class, 'trackLeave'])->name('blog.track-leave');
Route::post('/blog-posts/{post}/track-visitor', [BlogController::class, 'trackVisitorAjax'])->name('blog.track-visitor');

// Blog show route (Public) - Must come after specific routes
Route::get('/blog-posts/{slug}', [BlogController::class, 'show'])->name('blog.show');
