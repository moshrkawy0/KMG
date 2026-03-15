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
        Schema::create('agricultural_crops', function (Blueprint $table) {
            $table->id();

            $table->string('emoji')->default('🌿');      // أيقونة صغيرة
            $table->string('title');                     // عنوان الكرت (Date Palms, Citrus...)
            $table->text('description')->nullable();     // وصف قصير
            $table->string('image')->nullable();         // مسار الصورة في storage
            $table->integer('sort_order')->default(0);   // ترتيب العرض
            $table->boolean('is_active')->default(true); // اظهار/إخفاء الكرت

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agricultural_crops');
    }
};
