<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public API endpoints (no authentication required)
Route::get('/status', [ApiController::class, 'status']);

// Protected API endpoints (authentication required)
Route::middleware('auth:sanctum')->group(function () {

    // API Status and Info
    Route::get('/info', [ApiController::class, 'status']);

    // Blog Posts Management
    Route::prefix('blog-posts')->group(function () {
        Route::get('/', [ApiController::class, 'getBlogPosts']);
        Route::get('/{post}', [ApiController::class, 'getBlogPost']);
    });

    // Analytics
    Route::prefix('analytics')->group(function () {
        Route::get('/', [ApiController::class, 'getAnalytics']);
    });
});

// Rate limiting for API endpoints
Route::middleware('throttle:api')->group(function () {
    // Additional rate-limited endpoints can be added here
});

// API Documentation endpoint
Route::get('/docs', function () {
    return response()->json([
        'message' => 'Simple Blog API Documentation',
        'version' => '1.0.0',
        'endpoints' => [
            'GET /api/status' => 'Get API status',
            'GET /api/blog-posts' => 'Get user blog posts',
            'GET /api/blog-posts/{id}' => 'Get specific blog post',
            'GET /api/analytics' => 'Get user analytics',
        ],
        'authentication' => 'Bearer token required for protected endpoints',
        'rate_limiting' => '60 requests per minute per user',
    ]);
});
