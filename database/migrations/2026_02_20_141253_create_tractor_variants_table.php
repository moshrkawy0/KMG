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
    Schema::create('tractor_variants', function (Blueprint $table) {
        $table->id();

        // الموديل الأساسي
        $table->foreignId('tractor_model_id')
            ->constrained()
            ->cascadeOnDelete();

        // البراند
        $table->foreignId('brand_id')
            ->constrained()
            ->cascadeOnDelete();

        // اسم اختيارى للكونفيجريشن
        $table->string('name')->nullable(); // مثال: "Standard", "Cabin", "4x4"

        $table->integer('horsepower')->nullable();
        $table->integer('year')->nullable();
        $table->decimal('price', 12, 2)->nullable();

        // مواصفات إضافية لو حبيت تستخدمها بعدين
        $table->json('specs')->nullable();

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tractor_variants');
    }
};
