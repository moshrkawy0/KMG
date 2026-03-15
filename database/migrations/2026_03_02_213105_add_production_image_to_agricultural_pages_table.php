<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('agricultural_page', function (Blueprint $table) {
            $table->string('production_image')->nullable()->after('production_subtitle_ar');
        });
    }

    public function down(): void
    {
        Schema::table('agricultural_page', function (Blueprint $table) {
            $table->dropColumn('production_image');
        });
    }
};
