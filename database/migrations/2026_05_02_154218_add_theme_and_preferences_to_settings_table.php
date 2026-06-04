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
            $blueprint->string('timezone')->default('Asia/Kathmandu');
            $blueprint->string('language')->default('en');
            $blueprint->string('theme')->default('modern');
            $blueprint->string('primary_color')->default('#D11218');
            $blueprint->string('secondary_color')->default('#1f2937');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $blueprint) {
            $blueprint->dropColumn(['timezone', 'language', 'theme', 'primary_color', 'secondary_color']);
        });
    }
};
