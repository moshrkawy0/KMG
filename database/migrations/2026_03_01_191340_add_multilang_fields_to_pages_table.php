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
            $table->string('title_en')->nullable()->after('title');
            $table->string('title_ar')->nullable()->after('title_en');

            $table->string('whatsapp_pdf_1_label_en')->nullable()->after('whatsapp_pdf_1_label');
            $table->string('whatsapp_pdf_1_label_ar')->nullable()->after('whatsapp_pdf_1_label_en');

            $table->string('whatsapp_pdf_2_label_en')->nullable()->after('whatsapp_pdf_2_label');
            $table->string('whatsapp_pdf_2_label_ar')->nullable()->after('whatsapp_pdf_2_label_en');

            // Hero
            $table->string('hero_heading_en')->nullable()->after('hero_heading');
            $table->string('hero_heading_ar')->nullable()->after('hero_heading_en');

            $table->text('hero_intro_en')->nullable()->after('hero_intro');
            $table->text('hero_intro_ar')->nullable()->after('hero_intro_en');

            // About
            $table->longText('about_block_en')->nullable()->after('about_block');
            $table->longText('about_block_ar')->nullable()->after('about_block_en');

            // Partners intro
            $table->text('partners_intro_en')->nullable()->after('partners_intro');
            $table->text('partners_intro_ar')->nullable()->after('partners_intro_en');

            // Manufacturing & Investment
            $table->longText('manufacturing_block_en')->nullable()->after('manufacturing_block');
            $table->longText('manufacturing_block_ar')->nullable()->after('manufacturing_block_en');

            $table->longText('investment_block_en')->nullable()->after('investment_block');
            $table->longText('investment_block_ar')->nullable()->after('investment_block_en');

            // Vision & Mission
            $table->text('vision_en')->nullable()->after('vision');
            $table->text('vision_ar')->nullable()->after('vision_en');

            $table->text('mission_en')->nullable()->after('mission');
            $table->text('mission_ar')->nullable()->after('mission_en');

            // Service & Warranty
            $table->longText('service_intro_block_en')->nullable()->after('service_intro_block');
            $table->longText('service_intro_block_ar')->nullable()->after('service_intro_block_en');

            $table->longText('service_types_block_en')->nullable()->after('service_types_block');
            $table->longText('service_types_block_ar')->nullable()->after('service_types_block_en');

            $table->longText('service_advantages_block_en')->nullable()->after('service_advantages_block');
            $table->longText('service_advantages_block_ar')->nullable()->after('service_advantages_block_en');

            $table->longText('warranty_terms_block_en')->nullable()->after('warranty_terms_block');
            $table->longText('warranty_terms_block_ar')->nullable()->after('warranty_terms_block_en');

            // Board
            $table->longText('board_message_en')->nullable()->after('board_message');
            $table->longText('board_message_ar')->nullable()->after('board_message_en');
        });
    }

    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn([
                'title_en',
                'title_ar',
                'whatsapp_pdf_1_label_en',
                'whatsapp_pdf_1_label_ar',
                'whatsapp_pdf_2_label_en',
                'whatsapp_pdf_2_label_ar',
                'hero_heading_en',
                'hero_heading_ar',
                'hero_intro_en',
                'hero_intro_ar',
                'about_block_en',
                'about_block_ar',
                'partners_intro_en',
                'partners_intro_ar',
                'manufacturing_block_en',
                'manufacturing_block_ar',
                'investment_block_en',
                'investment_block_ar',
                'vision_en',
                'vision_ar',
                'mission_en',
                'mission_ar',
                'service_intro_block_en',
                'service_intro_block_ar',
                'service_types_block_en',
                'service_types_block_ar',
                'service_advantages_block_en',
                'service_advantages_block_ar',
                'warranty_terms_block_en',
                'warranty_terms_block_ar',
                'board_message_en',
                'board_message_ar',
            ]);
        });
    }
};
