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
            $blueprint->string('hero_title')->nullable();
            $blueprint->text('hero_subtitle')->nullable();
            $blueprint->string('hero_image')->nullable();
            $blueprint->string('established_year')->nullable();
            $blueprint->text('footer_text')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $blueprint) {
            $blueprint->dropColumn(['hero_title', 'hero_subtitle', 'hero_image', 'established_year', 'footer_text']);
        });
    }
};
