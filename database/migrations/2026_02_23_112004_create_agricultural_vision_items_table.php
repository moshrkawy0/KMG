<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agricultural_vision_items', function (Blueprint $table) {
            $table->id();

            $table->string('number')->nullable();      // مثال: 01 / 02 / 03 / 04
            $table->string('title');                   // مثال: Land Expansion
            $table->text('description')->nullable();   // النص أسفل العنوان
            $table->integer('sort_order')->default(0); // لترتيب الكروت
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agricultural_vision_items');
    }
};
