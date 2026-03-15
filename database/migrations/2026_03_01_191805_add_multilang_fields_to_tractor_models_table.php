<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tractor_models', function (Blueprint $table) {
            // الاسم EN/AR واضح إنه مضاف بالفعل، فــ ما نعيدوش

            // الوصف متعدد اللغات
            if (! Schema::hasColumn('tractor_models', 'description_en')) {
                $table->longText('description_en')->nullable()->after('description');
            }

            if (! Schema::hasColumn('tractor_models', 'description_ar')) {
                $table->longText('description_ar')->nullable()->after('description_en');
            }

            // labels للأعمدة
            if (! Schema::hasColumn('tractor_models', 'value_label_en')) {
                $table->string('value_label_en')->nullable()->after('value_label');
            }

            if (! Schema::hasColumn('tractor_models', 'value_label_ar')) {
                $table->string('value_label_ar')->nullable()->after('value_label_en');
            }

            if (! Schema::hasColumn('tractor_models', 'value_max_label_en')) {
                $table->string('value_max_label_en')->nullable()->after('value_max_label');
            }

            if (! Schema::hasColumn('tractor_models', 'value_max_label_ar')) {
                $table->string('value_max_label_ar')->nullable()->after('value_max_label_en');
            }

            if (! Schema::hasColumn('tractor_models', 'value_unit_label_en')) {
                $table->string('value_unit_label_en')->nullable()->after('value_unit_label');
            }

            if (! Schema::hasColumn('tractor_models', 'value_unit_label_ar')) {
                $table->string('value_unit_label_ar')->nullable()->after('value_unit_label_en');
            }

            // SEO متعدد اللغات
            if (! Schema::hasColumn('tractor_models', 'meta_title_en')) {
                $table->string('meta_title_en')->nullable()->after('meta_title');
            }

            if (! Schema::hasColumn('tractor_models', 'meta_title_ar')) {
                $table->string('meta_title_ar')->nullable()->after('meta_title_en');
            }

            if (! Schema::hasColumn('tractor_models', 'meta_description_en')) {
                $table->text('meta_description_en')->nullable()->after('meta_description');
            }

            if (! Schema::hasColumn('tractor_models', 'meta_description_ar')) {
                $table->text('meta_description_ar')->nullable()->after('meta_description_en');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tractor_models', function (Blueprint $table) {
            // في down هنشيل بس الأعمدة اللي أضفناها هنا (بدون name_en/name_ar)
            $table->dropColumn([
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
