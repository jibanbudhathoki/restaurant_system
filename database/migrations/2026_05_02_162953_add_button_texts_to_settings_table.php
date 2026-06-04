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
            $blueprint->string('menu_title')->default('Our Menu');
            $blueprint->string('explore_button_text')->default('Explore Menu');
            $blueprint->string('book_button_text')->default('Book Now');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $blueprint) {
            $blueprint->dropColumn(['menu_title', 'explore_button_text', 'book_button_text']);
        });
    }
};
