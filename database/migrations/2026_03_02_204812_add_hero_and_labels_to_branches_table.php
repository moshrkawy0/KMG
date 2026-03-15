<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('branches', function (Blueprint $table) {
            // لو name_en / name_ar مش موجودين، سيبهم هنا، لو موجودين شيل السطور دي
            if (! Schema::hasColumn('branches', 'name_en')) {
                $table->string('name_en')->nullable()->after('name');
            }
            if (! Schema::hasColumn('branches', 'name_ar')) {
                $table->string('name_ar')->nullable()->after('name_en');
            }

            if (! Schema::hasColumn('branches', 'city_en')) {
                $table->string('city_en')->nullable()->after('city');
            }
            if (! Schema::hasColumn('branches', 'city_ar')) {
                $table->string('city_ar')->nullable()->after('city_en');
            }

            if (! Schema::hasColumn('branches', 'country_en')) {
                $table->string('country_en')->nullable()->after('country');
            }
            if (! Schema::hasColumn('branches', 'country_ar')) {
                $table->string('country_ar')->nullable()->after('country_en');
            }

            if (! Schema::hasColumn('branches', 'address_en')) {
                $table->string('address_en')->nullable()->after('address');
            }
            if (! Schema::hasColumn('branches', 'address_ar')) {
                $table->string('address_ar')->nullable()->after('address_en');
            }

            // Page meta & hero
            if (! Schema::hasColumn('branches', 'page_title_en')) {
                $table->string('page_title_en')->nullable()->after('id');
            }
            if (! Schema::hasColumn('branches', 'page_title_ar')) {
                $table->string('page_title_ar')->nullable()->after('page_title_en');
            }

            if (! Schema::hasColumn('branches', 'hero_title_en')) {
                $table->string('hero_title_en')->nullable()->after('page_title_ar');
            }
            if (! Schema::hasColumn('branches', 'hero_title_ar')) {
                $table->string('hero_title_ar')->nullable()->after('hero_title_en');
            }

            if (! Schema::hasColumn('branches', 'hero_subtitle_en')) {
                $table->string('hero_subtitle_en')->nullable()->after('hero_title_ar');
            }
            if (! Schema::hasColumn('branches', 'hero_subtitle_ar')) {
                $table->string('hero_subtitle_ar')->nullable()->after('hero_subtitle_en');
            }

            if (! Schema::hasColumn('branches', 'hero_description_en')) {
                $table->text('hero_description_en')->nullable()->after('hero_subtitle_ar');
            }
            if (! Schema::hasColumn('branches', 'hero_description_ar')) {
                $table->text('hero_description_ar')->nullable()->after('hero_description_en');
            }

            // Labels
            if (! Schema::hasColumn('branches', 'branches_label_en')) {
                $table->string('branches_label_en')->nullable()->after('hero_description_ar');
            }
            if (! Schema::hasColumn('branches', 'branches_label_ar')) {
                $table->string('branches_label_ar')->nullable()->after('branches_label_en');
            }

            if (! Schema::hasColumn('branches', 'details_label_en')) {
                $table->string('details_label_en')->nullable()->after('branches_label_ar');
            }
            if (! Schema::hasColumn('branches', 'details_label_ar')) {
                $table->string('details_label_ar')->nullable()->after('details_label_en');
            }

            if (! Schema::hasColumn('branches', 'team_label_en')) {
                $table->string('team_label_en')->nullable()->after('details_label_ar');
            }
            if (! Schema::hasColumn('branches', 'team_label_ar')) {
                $table->string('team_label_ar')->nullable()->after('team_label_en');
            }
        });
    }

    public function down(): void
    {
        Schema::table('branches', function (Blueprint $table) {
            $cols = [
                'name_en','name_ar',
                'city_en','city_ar',
                'country_en','country_ar',
                'address_en','address_ar',
                'page_title_en','page_title_ar',
                'hero_title_en','hero_title_ar',
                'hero_subtitle_en','hero_subtitle_ar',
                'hero_description_en','hero_description_ar',
                'branches_label_en','branches_label_ar',
                'details_label_en','details_label_ar',
                'team_label_en','team_label_ar',
            ];

            foreach ($cols as $col) {
                if (Schema::hasColumn('branches', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
