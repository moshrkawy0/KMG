<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('spare_part_tractor_model', function (Blueprint $table) {
            $table->foreignId('spare_part_id')->constrained('spare_parts')->cascadeOnDelete();
            $table->foreignId('tractor_model_id')->constrained('tractor_models')->cascadeOnDelete();
            $table->primary(['spare_part_id', 'tractor_model_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spare_part_tractor_model');
    }
};
