<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->text('service_intro_block')->nullable()->after('board_message');
            $table->text('service_types_block')->nullable()->after('service_intro_block');
            $table->text('service_advantages_block')->nullable()->after('service_types_block');
            $table->text('warranty_terms_block')->nullable()->after('service_advantages_block');
        });
    }

    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn([
                'service_intro_block',
                'service_types_block',
                'service_advantages_block',
                'warranty_terms_block',
            ]);
        });
    }
};
