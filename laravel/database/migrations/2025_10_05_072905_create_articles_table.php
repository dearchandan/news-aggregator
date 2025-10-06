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
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('external_id')->unique();
            $table->string('source');
            $table->string('title');
            $table->text('description')->nullable();
            $table->longText('content')->nullable();
            $table->string('author')->nullable();
            $table->string('category')->nullable();
            $table->string('url');
            $table->string('image_url',1000)->nullable();
            $table->timestamp('published_at');
            $table->timestamps();
            
            $table->index(['source', 'published_at']);
            $table->index('category');
            $table->index('published_at');
            $table->fullText(['title', 'description', 'content']);
        });

        Schema::create('user_preferences', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->json('preferred_sources')->nullable();
        $table->json('preferred_categories')->nullable();
        $table->json('preferred_authors')->nullable();
        $table->timestamps();
        
        $table->unique('user_id');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_preferences');
        Schema::dropIfExists('articles');
    }
};
