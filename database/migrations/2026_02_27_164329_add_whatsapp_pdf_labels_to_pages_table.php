<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            if (!Schema::hasColumn('pages', 'whatsapp_pdf_1_label')) {
                $table->string('whatsapp_pdf_1_label')->nullable()->after('whatsapp_pdf_2');
            }

            if (!Schema::hasColumn('pages', 'whatsapp_pdf_2_label')) {
                $table->string('whatsapp_pdf_2_label')->nullable()->after('whatsapp_pdf_1_label');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            if (Schema::hasColumn('pages', 'whatsapp_pdf_1_label')) {
                $table->dropColumn('whatsapp_pdf_1_label');
            }

            if (Schema::hasColumn('pages', 'whatsapp_pdf_2_label')) {
                $table->dropColumn('whatsapp_pdf_2_label');
            }
        });
    }
};
