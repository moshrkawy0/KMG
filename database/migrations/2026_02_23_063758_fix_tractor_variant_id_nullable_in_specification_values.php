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
    Schema::table('specification_values', function (Blueprint $table) {
        $table->unsignedBigInteger('tractor_variant_id')->nullable()->change();
    });
}

public function down(): void
{
    Schema::table('specification_values', function (Blueprint $table) {
        $table->unsignedBigInteger('tractor_variant_id')->nullable(false)->change();
    });
}

};
