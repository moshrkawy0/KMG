<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('agricultural_page', function (Blueprint $table) {
            $table->string('whatsapp_pdf_1_label_en')->nullable()->after('whatsapp_pdf_1_label');
            $table->string('whatsapp_pdf_1_label_ar')->nullable()->after('whatsapp_pdf_1_label_en');
            $table->string('whatsapp_pdf_2_label_en')->nullable()->after('whatsapp_pdf_2_label');
            $table->string('whatsapp_pdf_2_label_ar')->nullable()->after('whatsapp_pdf_2_label_en');
        });
    }

    public function down(): void
    {
        Schema::table('agricultural_page', function (Blueprint $table) {
            $table->dropColumn([
                'whatsapp_pdf_1_label_en',
                'whatsapp_pdf_1_label_ar',
                'whatsapp_pdf_2_label_en',
                'whatsapp_pdf_2_label_ar',
            ]);
        });
    }
};
