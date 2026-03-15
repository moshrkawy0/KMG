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
        $table->string('whatsapp_number')->nullable()->after('sort_order'); // أو بعد أي عمود تحبه
    });
}

public function down(): void
{
    Schema::table('tractor_models', function (Blueprint $table) {
        $table->dropColumn('whatsapp_number');
    });
}

};
