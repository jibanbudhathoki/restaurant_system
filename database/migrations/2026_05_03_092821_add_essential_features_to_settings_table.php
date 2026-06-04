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
            $table->string('currency_symbol')->default('Rs.')->after('secondary_color');
            $table->decimal('tax_percentage', 5, 2)->default(13.00)->after('currency_symbol');
            $table->text('custom_header_scripts')->nullable()->after('tax_percentage');
            $table->text('custom_footer_scripts')->nullable()->after('custom_header_scripts');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['currency_symbol', 'tax_percentage', 'custom_header_scripts', 'custom_footer_scripts']);
        });
    }
};
