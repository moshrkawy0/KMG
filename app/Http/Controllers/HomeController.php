<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Page;
use App\Models\Setting;
use App\Models\SparePart;
use App\Models\TractorModel;
use Artesaos\SEOTools\Facades\SEOTools;

class HomeController extends Controller
{
    public function index()
    {
        $locale = app()->getLocale();

        // =========================================================
        // SEO
        // =========================================================
        $seoTitle = $locale === 'ar'
            ? (Setting::get('seo_title_ar') ?? 'MKG — ')
            : (Setting::get('seo_title_en') ?? 'MKG — ');

        $seoDesc = $locale === 'ar'
            ? (Setting::get('seo_description_ar') ?? '   .')
            : (Setting::get('seo_description_en') ?? ' ');

        SEOTools::setTitle($seoTitle);
        SEOTools::setDescription($seoDesc);
        SEOTools::opengraph()->setUrl(url('/'));
        SEOTools::opengraph()->addImage(asset('images/og-image.jpg'));

        // =========================================================
        // Hero
        // =========================================================
        $videoType = Setting::getHeroVideoType();
        $videoPath = Setting::getHeroVideoPath();
        $videoUrl  = Setting::getHeroVideoUrl();
        $youtubeId = ($videoType === 'url' && $videoUrl)
            ? Setting::getYoutubeId()
            : null;

        $heroTitle = $locale === 'ar'
            ? (Setting::get('hero_title_ar') ?? Setting::get('hero_title_en') ?? 'POWER MEETS PRECISION')
            : (Setting::get('hero_title_en') ?? Setting::get('hero_title_ar') ?? 'POWER MEETS PRECISION');

        $heroSubtitle = $locale === 'ar'
            ? (Setting::get('hero_subtitle_ar') ?? Setting::get('hero_subtitle_en') ?? '')
            : (Setting::get('hero_subtitle_en') ?? Setting::get('hero_subtitle_ar') ?? '');

        $whatsappNumber = Setting::get('whatsapp_number');

        // =========================================================
        // Brands — بدون تكرار
        // =========================================================
        $brands = Brand::forHome(12)->get();

        // =========================================================
        // Categories
        // =========================================================
        $categories = Category::where('is_active', true)
            ->withCount('brands')
            ->orderBy('sort_order')
            ->get();

        // =========================================================
        // Featured Tractors
        // =========================================================
        $featuredTractors = TractorModel::where('is_featured', true)
            ->where('is_active', true)
            ->with(['tractorType.brand', 'images'])
            ->orderBy('sort_order')
            ->take(3)
            ->get();

        // =========================================================
        // Featured Spare Parts
        // =========================================================
        $featuredParts = SparePart::where('is_featured', true)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->take(8)
            ->get();

        // =========================================================
        // About Page
        // =========================================================
        $page = Page::where('slug', 'about-us')->first();

        // =========================================================
        // Return View (بدون stats)
        // =========================================================
        return view('home.index', compact(
            'locale',
            'videoType',
            'videoPath',
            'videoUrl',
            'youtubeId',
            'heroTitle',
            'heroSubtitle',
            'whatsappNumber',
            'brands',
            'categories',
            'featuredTractors',
            'featuredParts',
            'page',
        ));
    }
}
