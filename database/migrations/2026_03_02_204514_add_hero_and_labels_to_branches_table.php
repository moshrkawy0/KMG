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
        Schema::table('branches', function (Blueprint $table) {
            // Page meta & hero
            $table->string('page_title_en')->nullable()->after('id');
            $table->string('page_title_ar')->nullable()->after('page_title_en');

            $table->string('hero_title_en')->nullable()->after('page_title_ar');
            $table->string('hero_title_ar')->nullable()->after('hero_title_en');

            $table->string('hero_subtitle_en')->nullable()->after('hero_title_ar');
            $table->string('hero_subtitle_ar')->nullable()->after('hero_subtitle_en');

            $table->text('hero_description_en')->nullable()->after('hero_subtitle_ar');
            $table->text('hero_description_ar')->nullable()->after('hero_description_en');

            // Labels
            $table->string('branches_label_en')->nullable()->after('hero_description_ar');
            $table->string('branches_label_ar')->nullable()->after('branches_label_en');

            $table->string('details_label_en')->nullable()->after('branches_label_ar');
            $table->string('details_label_ar')->nullable()->after('details_label_en');

            $table->string('team_label_en')->nullable()->after('details_label_ar');
            $table->string('team_label_ar')->nullable()->after('team_label_en');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('branches', function (Blueprint $table) {
            $table->dropColumn([
                'page_title_en',
                'page_title_ar',
                'hero_title_en',
                'hero_title_ar',
                'hero_subtitle_en',
                'hero_subtitle_ar',
                'hero_description_en',
                'hero_description_ar',
                'branches_label_en',
                'branches_label_ar',
                'details_label_en',
                'details_label_ar',
                'team_label_en',
                'team_label_ar',
            ]);
        });
    }
};
