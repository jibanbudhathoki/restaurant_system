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
        Schema::table('settings', function (Blueprint $blueprint) {
            $blueprint->string('meta_title')->nullable();
            $blueprint->text('meta_description')->nullable();
            $blueprint->string('social_sharing_image')->nullable();
            $blueprint->string('facebook_url')->nullable();
            $blueprint->string('twitter_url')->nullable();
            $blueprint->string('instagram_url')->nullable();
            $blueprint->string('youtube_url')->nullable();
            $blueprint->text('google_analytics_code')->nullable();
            $blueprint->text('meta_pixel_code')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $blueprint) {
            $blueprint->dropColumn([
                'meta_title', 'meta_description', 'social_sharing_image', 
                'facebook_url', 'twitter_url', 'instagram_url', 'youtube_url',
                'google_analytics_code', 'meta_pixel_code'
            ]);
        });
    }
};
