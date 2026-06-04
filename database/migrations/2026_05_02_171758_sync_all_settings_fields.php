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
        Schema::table('settings', function (Blueprint $table) {
            if (!Schema::hasColumn('settings', 'home_page_title')) {
                $table->string('home_page_title')->nullable()->after('site_name');
            }
            if (!Schema::hasColumn('settings', 'logo')) {
                $table->string('logo')->nullable()->after('home_page_title');
            }
            if (!Schema::hasColumn('settings', 'hero_image')) {
                $table->string('hero_image')->nullable()->after('logo');
            }
            if (!Schema::hasColumn('settings', 'menu_title')) {
                $table->string('menu_title')->default('Our Menu')->after('hero_image');
            }
            if (!Schema::hasColumn('settings', 'explore_button_text')) {
                $table->string('explore_button_text')->default('Explore Menu')->after('menu_title');
            }
            if (!Schema::hasColumn('settings', 'book_button_text')) {
                $table->string('book_button_text')->default('Book Now')->after('explore_button_text');
            }
            if (!Schema::hasColumn('settings', 'facebook_url')) {
                $table->string('facebook_url')->nullable()->after('contact_phone');
            }
            if (!Schema::hasColumn('settings', 'instagram_url')) {
                $table->string('instagram_url')->nullable()->after('facebook_url');
            }
            if (!Schema::hasColumn('settings', 'twitter_url')) {
                $table->string('twitter_url')->nullable()->after('instagram_url');
            }
            if (!Schema::hasColumn('settings', 'youtube_url')) {
                $table->string('youtube_url')->nullable()->after('twitter_url');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'home_page_title', 'logo', 'hero_image', 'menu_title',
                'explore_button_text', 'book_button_text',
                'facebook_url', 'instagram_url', 'twitter_url', 'youtube_url'
            ]);
        });
    }
};
