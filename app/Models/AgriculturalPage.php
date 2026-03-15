<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgriculturalPage extends Model
{
    // اسم الجدول الفعلي في قاعدة البيانات
    protected $table = 'agricultural_page';

    protected $fillable = [
        // Hero (قديم)
        'hero_title',
        'hero_subtitle',
        'hero_image',

        // Hero (EN / AR)
        'hero_title_en',
        'hero_title_ar',
        'hero_subtitle_en',
        'hero_subtitle_ar',

        // WhatsApp & PDFs (قديم)
        'whatsapp_number',
        'whatsapp_pdf_1',
        'whatsapp_pdf_2',
        'whatsapp_pdf_1_label',
        'whatsapp_pdf_2_label',

        // WhatsApp & PDFs (EN / AR labels)
        'whatsapp_pdf_1_label_en',
        'whatsapp_pdf_1_label_ar',
        'whatsapp_pdf_2_label_en',
        'whatsapp_pdf_2_label_ar',

        // Overview (قديم)
        'overview_title',
        'overview_description',
        'overview_image',
        'overview_feddans',
        'overview_project',
        'overview_since',

        // Overview (EN / AR)
        'overview_title_en',
        'overview_title_ar',
        'overview_description_en',
        'overview_description_ar',

        // Production header (قديم)
        'production_label',
        'production_title',
        'production_subtitle',
            'production_image',


        // Production header (EN / AR)
        'production_label_en',
        'production_label_ar',
        'production_title_en',
        'production_title_ar',
        'production_subtitle_en',
        'production_subtitle_ar',

        // National (قديم)
        'national_title',
        'national_description',
        'national_image',

        // National (EN / AR)
        'national_title_en',
        'national_title_ar',
        'national_description_en',
        'national_description_ar',

        // Forage (قديم)
        'forage_title',
        'forage_description',
        'forage_image',

        // Forage (EN / AR)
        'forage_title_en',
        'forage_title_ar',
        'forage_description_en',
        'forage_description_ar',

        // Vision (قديم)
        'vision_quote',

        // Vision (EN / AR)
        'vision_quote_en',
        'vision_quote_ar',
    ];

    /**
     * الصفحة الحالية: أول صف موجود (السييدر هو اللي بينشئ/يحدّث).
     */
    public static function current(): ?self
    {
        return static::query()->orderBy('id')->first();
    }

    /**
     * Production crops cards (Date Palms, Lemon & Citrus, etc.)
     */
    public function crops()
    {
        return $this->hasMany(AgriculturalCrop::class, 'agricultural_page_id')
            ->orderBy('sort_order')
            ->orderBy('id');
    }
}
