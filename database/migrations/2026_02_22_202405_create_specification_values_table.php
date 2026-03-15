<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('specification_values', function (Blueprint $table) {
            $table->id();

            $table->foreignId('specification_item_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('tractor_variant_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('value')->nullable();
            $table->string('value_max')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('specification_values');
    }
};
