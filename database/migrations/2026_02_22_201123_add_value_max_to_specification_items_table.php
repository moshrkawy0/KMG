<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // إحنا مش محتاجين value_max في specification_items بعد ما نقلنا القيم لـ specification_values
        // فهنسيب الـ up فاضي عشان الميجريشن تعدّي من غير ما تعمل حاجة
        /*
        Schema::table('specification_items', function (Blueprint $table) {
            $table->string('value_max')->nullable()->after('value');
        });
        */
    }

    public function down(): void
    {
        Schema::table('specification_items', function (Blueprint $table) {
            if (Schema::hasColumn('specification_items', 'value_max')) {
                $table->dropColumn('value_max');
            }
        });
    }
};
