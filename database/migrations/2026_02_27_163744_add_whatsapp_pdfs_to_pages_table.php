<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            // مسار الملفات
            $table->string('whatsapp_pdf_1')->nullable()->after('whatsapp_number');
            $table->string('whatsapp_pdf_2')->nullable()->after('whatsapp_pdf_1');

            // أسماء الأزرار التي تظهر في الواجهة
            $table->string('whatsapp_pdf_1_label')->nullable()->after('whatsapp_pdf_2');
            $table->string('whatsapp_pdf_2_label')->nullable()->after('whatsapp_pdf_1_label');
        });
    }

    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn([
                'whatsapp_pdf_1',
                'whatsapp_pdf_2',
                'whatsapp_pdf_1_label',
                'whatsapp_pdf_2_label',
            ]);
        });
    }
};
