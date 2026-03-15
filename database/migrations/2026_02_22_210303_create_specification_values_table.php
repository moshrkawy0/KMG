<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('specification_values')) {
            Schema::create('specification_values', function (Blueprint $table) {
                $table->id();
                $table->foreignId('tractor_model_id')->constrained('tractor_models')->cascadeOnDelete();
                $table->foreignId('specification_group_id')->constrained('specification_groups')->cascadeOnDelete();
                $table->foreignId('specification_item_id')->constrained('specification_items')->cascadeOnDelete();
                $table->foreignId('tractor_variant_id')->constrained('tractor_variants')->cascadeOnDelete();
                $table->string('value');
                $table->string('value_max')->nullable();
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });
        } else {
            Schema::table('specification_values', function (Blueprint $table) {
                if (! Schema::hasColumn('specification_values', 'sort_order')) {
                    $table->integer('sort_order')->default(0)->after('value_max');
                }
                if (! Schema::hasColumn('specification_values', 'value_max')) {
                    $table->string('value_max')->nullable()->after('value');
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('specification_values');
    }
};
