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
    Schema::table('tractor_models', function (Blueprint $table) {
        $table->string('value_label', 50)->nullable()->after('sort_order');
        $table->string('value_max_label', 50)->nullable()->after('value_label');
        $table->string('value_unit_label', 50)->nullable()->after('value_max_label');
    });
}

public function down(): void
{
    Schema::table('tractor_models', function (Blueprint $table) {
        $table->dropColumn(['value_label', 'value_max_label', 'value_unit_label']);
    });
}

};
