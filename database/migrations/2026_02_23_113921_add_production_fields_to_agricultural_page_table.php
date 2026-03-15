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
    Schema::table('agricultural_page', function (Blueprint $table) {
        $table->string('production_title')->nullable()->after('overview_since');
        $table->text('production_subtitle')->nullable()->after('production_title');
    });
}

public function down(): void
{
    Schema::table('agricultural_page', function (Blueprint $table) {
        $table->dropColumn(['production_title', 'production_subtitle']);
    });
}

};
