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
        Schema::create('pages', function (Blueprint $blueprint) {
            $blueprint->id();
            $blueprint->foreignId('restaurant_id')->constrained()->onDelete('cascade');
            $blueprint->string('title');
            $blueprint->string('slug');
            $blueprint->longText('content')->nullable();
            $blueprint->boolean('is_visible')->default(true);
            
            // Page Specific SEO
            $blueprint->string('meta_title')->nullable();
            $blueprint->text('meta_description')->nullable();
            
            $blueprint->timestamps();
            
            // Unique slug per restaurant
            $blueprint->unique(['restaurant_id', 'slug']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
