<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('agricultural_page', function (Blueprint $table) {
            $table->string('whatsapp_number')->nullable()->after('hero_image');
            $table->string('whatsapp_pdf_1')->nullable()->after('whatsapp_number');
            $table->string('whatsapp_pdf_2')->nullable()->after('whatsapp_pdf_1');
            $table->string('whatsapp_pdf_1_label')->nullable()->after('whatsapp_pdf_2');
            $table->string('whatsapp_pdf_2_label')->nullable()->after('whatsapp_pdf_1_label');
        });
    }

    public function down(): void
    {
        Schema::table('agricultural_page', function (Blueprint $table) {
            $table->dropColumn([
                'whatsapp_number',
                'whatsapp_pdf_1',
                'whatsapp_pdf_2',
                'whatsapp_pdf_1_label',
                'whatsapp_pdf_2_label',
            ]);
        });
    }
};
