<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            // Basic
            if (!Schema::hasColumn('pages', 'hero_heading')) {
                $table->string('hero_heading')->nullable();
            }

            if (!Schema::hasColumn('pages', 'hero_intro')) {
                $table->text('hero_intro')->nullable();
            }

            // About
            if (!Schema::hasColumn('pages', 'about_block')) {
                $table->longText('about_block')->nullable();
            }

            // Partners
            if (!Schema::hasColumn('pages', 'partners_intro')) {
                $table->text('partners_intro')->nullable();
            }

            if (!Schema::hasColumn('pages', 'partners')) {
                $table->json('partners')->nullable();
            }

            // Manufacturing & Investment
            if (!Schema::hasColumn('pages', 'manufacturing_block')) {
                $table->longText('manufacturing_block')->nullable();
            }

            if (!Schema::hasColumn('pages', 'investment_block')) {
                $table->longText('investment_block')->nullable();
            }

            // Vision & Mission & Values
            if (!Schema::hasColumn('pages', 'vision')) {
                $table->text('vision')->nullable();
            }

            if (!Schema::hasColumn('pages', 'mission')) {
                $table->text('mission')->nullable();
            }

            if (!Schema::hasColumn('pages', 'values')) {
                $table->json('values')->nullable();
            }

            // Board message
            if (!Schema::hasColumn('pages', 'board_message')) {
                $table->longText('board_message')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $columns = [
                'hero_heading',
                'hero_intro',
                'about_block',
                'partners_intro',
                'partners',
                'manufacturing_block',
                'investment_block',
                'vision',
                'mission',
                'values',
                'board_message',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('pages', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
