<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = ['key', 'value', 'group'];

    public static function get(string $key, $default = null)
    {
        return static::where('key', $key)->value('value') ?? $default;
    }

    public static function set(string $key, $value, string $group = 'general')
    {
        return static::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'group' => $group]
        );
    }

    /**
     * Hero Video helpers
     */
    public static function getHeroVideoType(): string
    {
        return static::get('hero_video_type', 'file');
    }

    public static function getHeroVideoPath(): ?string
    {
        return static::get('hero_video_path');
    }

    public static function getHeroVideoUrl(): ?string
    {
        return static::get('hero_video_url');
    }

    public static function getYoutubeId(): string
    {
        $url = static::getHeroVideoUrl() ?? '';
        preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^\&\?\/]+)/', $url, $matches);
        return $matches[1] ?? '';
    }

    /**
     * Hero title/subtitle (EN / AR) helpers – اختياري
     */
    public static function getHeroTitleEn(): ?string
    {
        return static::get('hero_title_en');
    }

    public static function getHeroTitleAr(): ?string
    {
        return static::get('hero_title_ar');
    }

    public static function getHeroSubtitleEn(): ?string
    {
        return static::get('hero_subtitle_en');
    }

    public static function getHeroSubtitleAr(): ?string
    {
        return static::get('hero_subtitle_ar');
    }

    /**
     * Header tagline (EN / AR)
     */
    public static function getHeaderTaglineEn(): ?string
    {
        return static::get('header_tagline_en');
    }

    public static function getHeaderTaglineAr(): ?string
    {
        return static::get('header_tagline_ar');
    }

    /**
     * SEO meta (EN / AR)
     */
    public static function getMetaTitleEn(): ?string
    {
        return static::get('meta_title_en');
    }

    public static function getMetaTitleAr(): ?string
    {
        return static::get('meta_title_ar');
    }

    public static function getMetaDescriptionEn(): ?string
    {
        return static::get('meta_description_en');
    }

    public static function getMetaDescriptionAr(): ?string
    {
        return static::get('meta_description_ar');
    }
}
