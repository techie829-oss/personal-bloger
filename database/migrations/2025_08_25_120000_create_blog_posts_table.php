<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('blog_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Basic post info
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('excerpt')->nullable();
            $table->longText('content');
            $table->enum('content_type', ['markdown', 'text', 'html'])->default('markdown');

            // Blog type and category
            $table->enum('type', ['tutorial', 'news', 'guide', 'review', 'article', 'case_study'])->default('article');
            $table->string('category')->nullable();
            $table->json('tags')->nullable();

            // Featured image and media
            $table->string('featured_image')->nullable();
            $table->json('gallery_images')->nullable();
            $table->json('attachments')->nullable();

            // SEO and meta
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->json('meta_keywords')->nullable();
            $table->string('canonical_url')->nullable();

            // Content structure
            $table->json('sections')->nullable()->comment('Multiple sections for complex blog posts');
            $table->json('code_blocks')->nullable()->comment('Code blocks for tutorials');
            $table->json('tables')->nullable()->comment('Data tables');
            $table->json('quotes')->nullable()->comment('Quote blocks');

            // Status and publishing
            $table->enum('status', ['draft', 'published', 'archived', 'scheduled'])->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->timestamp('scheduled_at')->nullable();

            // Statistics
            $table->integer('views')->default(0);
            $table->integer('unique_visitors')->default(0);
            $table->integer('avg_time_spent')->default(0)->comment('Average time spent in seconds');

            // Engagement tracking
            $table->timestamp('last_viewed_at')->nullable();
            $table->integer('bounce_rate')->default(0)->comment('Percentage of single-page visits');
            $table->integer('scroll_depth_avg')->default(0)->comment('Average scroll depth percentage');

            $table->timestamps();

            // Indexes
            $table->index(['status', 'published_at']);
            $table->index(['user_id', 'status']);
            $table->index(['type', 'category']);
            $table->index(['slug']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blog_posts');
    }
};
