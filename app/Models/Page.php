<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = [
        // قديم
        'title',
        'slug',

        'hero_heading',
        'hero_intro',
        'hero_image',

        'about_image',
        'manufacturing_image',
        'investment_image',
        'board_image',
        'service_overview_image',

        'whatsapp_number',
        'whatsapp_pdf_1',
        'whatsapp_pdf_2',
        'whatsapp_pdf_1_label',
        'whatsapp_pdf_2_label',

        'about_block',

        'partners_intro',
        'partners',

        'manufacturing_block',
        'investment_block',

        'vision',
        'mission',

        'values',

        'board_message',

        'service_intro_block',
        'service_types_block',
        'service_advantages_block',
        'warranty_terms_block',

        // جديد: متعدد اللغات

        // Basic
        'title_en',
        'title_ar',
        'whatsapp_pdf_1_label_en',
        'whatsapp_pdf_1_label_ar',
        'whatsapp_pdf_2_label_en',
        'whatsapp_pdf_2_label_ar',

        // Hero
        'hero_heading_en',
        'hero_heading_ar',
        'hero_intro_en',
        'hero_intro_ar',

        // About
        'about_block_en',
        'about_block_ar',

        // Partners intro
        'partners_intro_en',
        'partners_intro_ar',

        // Manufacturing & Investment
        'manufacturing_block_en',
        'manufacturing_block_ar',
        'investment_block_en',
        'investment_block_ar',

        // Vision & Mission
        'vision_en',
        'vision_ar',
        'mission_en',
        'mission_ar',

        // Service & Warranty
        'service_intro_block_en',
        'service_intro_block_ar',
        'service_types_block_en',
        'service_types_block_ar',
        'service_advantages_block_en',
        'service_advantages_block_ar',
        'warranty_terms_block_en',
        'warranty_terms_block_ar',

        // Board message
        'board_message_en',
        'board_message_ar',
    ];

    protected $casts = [
        'partners' => 'array',
        'values'   => 'array',
    ];
}
