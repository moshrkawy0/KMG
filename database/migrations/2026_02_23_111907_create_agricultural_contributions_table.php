<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agricultural_contributions', function (Blueprint $table) {
            $table->id();

            $table->string('icon')->nullable();        // مثال: 📈 / 🔗 / 🌍 / 👷
            $table->string('title');                   // مثال: Agricultural Output
            $table->text('description')->nullable();   // النص اللي تحت العنوان
            $table->integer('sort_order')->default(0); // لترتيب الكروت
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agricultural_contributions');
    }
};
