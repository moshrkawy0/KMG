<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tractor_models', function (Blueprint $table) {
            // الاسم
            $table->string('name_en')->nullable()->after('name');
            $table->string('name_ar')->nullable()->after('name_en');

            // الوصف
            $table->longText('description_en')->nullable()->after('description');
            $table->longText('description_ar')->nullable()->after('description_en');

            // labels للأعمدة
            $table->string('value_label_en')->nullable()->after('value_label');
            $table->string('value_label_ar')->nullable()->after('value_label_en');

            $table->string('value_max_label_en')->nullable()->after('value_max_label');
            $table->string('value_max_label_ar')->nullable()->after('value_max_label_en');

            $table->string('value_unit_label_en')->nullable()->after('value_unit_label');
            $table->string('value_unit_label_ar')->nullable()->after('value_unit_label_en');

            // SEO
            $table->string('meta_title_en')->nullable()->after('meta_title');
            $table->string('meta_title_ar')->nullable()->after('meta_title_en');

            $table->text('meta_description_en')->nullable()->after('meta_description');
            $table->text('meta_description_ar')->nullable()->after('meta_description_en');
        });
    }

    public function down(): void
    {
        Schema::table('tractor_models', function (Blueprint $table) {
            $table->dropColumn([
                'name_en',
                'name_ar',
                'description_en',
                'description_ar',
                'value_label_en',
                'value_label_ar',
                'value_max_label_en',
                'value_max_label_ar',
                'value_unit_label_en',
                'value_unit_label_ar',
                'meta_title_en',
                'meta_title_ar',
                'meta_description_en',
                'meta_description_ar',
            ]);
        });
    }
};
