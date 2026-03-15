<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('customer_name_en')->nullable()->after('customer_name');
            $table->string('customer_name_ar')->nullable()->after('customer_name_en');

            $table->text('notes_en')->nullable()->after('notes');
            $table->text('notes_ar')->nullable()->after('notes_en');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'customer_name_en',
                'customer_name_ar',
                'notes_en',
                'notes_ar',
            ]);
        });
    }
};
