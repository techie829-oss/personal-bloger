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
        Schema::create('blog_visitors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blog_post_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');

            // Visitor identification
            $table->string('ip_address');
            $table->string('user_agent')->nullable();

            // Visit tracking
            $table->timestamp('visited_at');
            $table->integer('time_spent_seconds')->default(0);
            $table->integer('scroll_depth_percentage')->default(0);

            // Engagement metrics
            $table->boolean('is_unique_visit')->default(true);
            $table->boolean('is_bounce')->default(false);

            $table->timestamps();

            // Indexes
            $table->index(['blog_post_id', 'visited_at']);
            $table->index(['ip_address', 'blog_post_id']);
            $table->index(['user_id', 'visited_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blog_visitors');
    }
};
