<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            // hero_image من ميجريشن تانية، سيبه زي ما هو

            if (!Schema::hasColumn('pages', 'about_image')) {
                $table->string('about_image')->nullable()->after('about_block');
            }

            if (!Schema::hasColumn('pages', 'manufacturing_image')) {
                $table->string('manufacturing_image')->nullable()->after('manufacturing_block');
            }

            if (!Schema::hasColumn('pages', 'investment_image')) {
                $table->string('investment_image')->nullable()->after('investment_block');
            }

            if (!Schema::hasColumn('pages', 'board_image')) {
                $table->string('board_image')->nullable()->after('board_message');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $cols = [
                'about_image',
                'manufacturing_image',
                'investment_image',
                'board_image',
            ];

            foreach ($cols as $col) {
                if (Schema::hasColumn('pages', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
