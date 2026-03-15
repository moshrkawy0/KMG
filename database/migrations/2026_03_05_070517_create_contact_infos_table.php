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
        Schema::create('contact_infos', function (Blueprint $table) {
            $table->id();

            // أعمدة بيانات التواصل
            $table->string('company_name')->nullable();   // اسم الشركة
            $table->string('phone')->nullable();          // رقم الهاتف
            $table->string('whatsapp')->nullable();       // رقم الواتساب
            $table->string('email')->nullable();          // البريد الإلكتروني
            $table->string('location_text')->nullable();  // العنوان كنص
            $table->string('location_link')->nullable();  // رابط جوجل ماب

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_infos');
    }
};
