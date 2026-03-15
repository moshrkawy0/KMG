<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table) {

            $cols = [
                // Basic
                ['string', 'title_en'],
                ['string', 'title_ar'],
                ['string', 'whatsapp_pdf_1_label_en'],
                ['string', 'whatsapp_pdf_1_label_ar'],
                ['string', 'whatsapp_pdf_2_label_en'],
                ['string', 'whatsapp_pdf_2_label_ar'],

                // Hero
                ['string', 'hero_heading_en'],
                ['string', 'hero_heading_ar'],
                ['text',   'hero_intro_en'],
                ['text',   'hero_intro_ar'],

                // About
                ['text', 'about_block_en'],
                ['text', 'about_block_ar'],

                // Partners
                ['text', 'partners_intro_en'],
                ['text', 'partners_intro_ar'],

                // Manufacturing & Investment
                ['text', 'manufacturing_block_en'],
                ['text', 'manufacturing_block_ar'],
                ['text', 'investment_block_en'],
                ['text', 'investment_block_ar'],

                // Vision & Mission
                ['text', 'vision_en'],
                ['text', 'vision_ar'],
                ['text', 'mission_en'],
                ['text', 'mission_ar'],

                // Service & Warranty
                ['text', 'service_intro_block_en'],
                ['text', 'service_intro_block_ar'],
                ['text', 'service_types_block_en'],
                ['text', 'service_types_block_ar'],
                ['text', 'service_advantages_block_en'],
                ['text', 'service_advantages_block_ar'],
                ['text', 'warranty_terms_block_en'],
                ['text', 'warranty_terms_block_ar'],

                // Board
                ['text', 'board_message_en'],
                ['text', 'board_message_ar'],
            ];

            foreach ($cols as [$type, $col]) {
                if (!Schema::hasColumn('pages', $col)) {
                    $table->$type($col)->nullable();
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {

            $cols = [
                'title_en', 'title_ar',
                'whatsapp_pdf_1_label_en', 'whatsapp_pdf_1_label_ar',
                'whatsapp_pdf_2_label_en', 'whatsapp_pdf_2_label_ar',
                'hero_heading_en', 'hero_heading_ar',
                'hero_intro_en', 'hero_intro_ar',
                'about_block_en', 'about_block_ar',
                'partners_intro_en', 'partners_intro_ar',
                'manufacturing_block_en', 'manufacturing_block_ar',
                'investment_block_en', 'investment_block_ar',
                'vision_en', 'vision_ar',
                'mission_en', 'mission_ar',
                'service_intro_block_en', 'service_intro_block_ar',
                'service_types_block_en', 'service_types_block_ar',
                'service_advantages_block_en', 'service_advantages_block_ar',
                'warranty_terms_block_en', 'warranty_terms_block_ar',
                'board_message_en', 'board_message_ar',
            ];

            foreach ($cols as $col) {
                if (Schema::hasColumn('pages', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
