<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('agricultural_page', function (Blueprint $table) {
            // Hero
            $table->string('hero_title_en')->nullable()->after('hero_title');
            $table->string('hero_title_ar')->nullable()->after('hero_title_en');

            $table->string('hero_subtitle_en')->nullable()->after('hero_subtitle');
            $table->string('hero_subtitle_ar')->nullable()->after('hero_subtitle_en');

            // Overview
            $table->string('overview_title_en')->nullable()->after('overview_title');
            $table->string('overview_title_ar')->nullable()->after('overview_title_en');

            $table->text('overview_description_en')->nullable()->after('overview_description');
            $table->text('overview_description_ar')->nullable()->after('overview_description_en');

            // Production header
            $table->string('production_label_en')->nullable()->after('production_label');
            $table->string('production_label_ar')->nullable()->after('production_label_en');

            $table->string('production_title_en')->nullable()->after('production_title');
            $table->string('production_title_ar')->nullable()->after('production_title_en');

            $table->text('production_subtitle_en')->nullable()->after('production_subtitle');
            $table->text('production_subtitle_ar')->nullable()->after('production_subtitle_en');

            // National
            $table->string('national_title_en')->nullable()->after('national_title');
            $table->string('national_title_ar')->nullable()->after('national_title_en');

            $table->text('national_description_en')->nullable()->after('national_description');
            $table->text('national_description_ar')->nullable()->after('national_description_en');

            // Forage
            $table->string('forage_title_en')->nullable()->after('forage_title');
            $table->string('forage_title_ar')->nullable()->after('forage_title_en');

            $table->text('forage_description_en')->nullable()->after('forage_description');
            $table->text('forage_description_ar')->nullable()->after('forage_description_en');

            // Vision
            $table->text('vision_quote_en')->nullable()->after('vision_quote');
            $table->text('vision_quote_ar')->nullable()->after('vision_quote_en');
        });
    }

    public function down(): void
    {
        Schema::table('agricultural_page', function (Blueprint $table) {
            $table->dropColumn([
                'hero_title_en',
                'hero_title_ar',
                'hero_subtitle_en',
                'hero_subtitle_ar',
                'overview_title_en',
                'overview_title_ar',
                'overview_description_en',
                'overview_description_ar',
                'production_label_en',
                'production_label_ar',
                'production_title_en',
                'production_title_ar',
                'production_subtitle_en',
                'production_subtitle_ar',
                'national_title_en',
                'national_title_ar',
                'national_description_en',
                'national_description_ar',
                'forage_title_en',
                'forage_title_ar',
                'forage_description_en',
                'forage_description_ar',
                'vision_quote_en',
                'vision_quote_ar',
            ]);
        });
    }
};
