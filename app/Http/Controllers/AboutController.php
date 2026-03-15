<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Setting;
use Artesaos\SEOTools\Facades\SEOTools;

class AboutController extends Controller
{
    public function index()
    {
        $locale = app()->getLocale();

        // =========================================================
        // Page Data
        // =========================================================
        $page = Page::where('slug', 'about-us')->firstOrFail();

        // =========================================================
        // SEO
        // =========================================================
        $seoTitle = $locale === 'ar'
            ? ($page->seo_title_ar ?? $page->title_ar ?? $page->title_en ?? 'من نحن')
            : ($page->seo_title_en ?? $page->title_en ?? $page->title_ar ?? 'About Us');

        $seoDesc = $locale === 'ar'
            ? ($page->seo_description_ar ?? $page->hero_intro_ar ?? $page->hero_intro_en ?? '')
            : ($page->seo_description_en ?? $page->hero_intro_en ?? $page->hero_intro_ar ?? '');

        SEOTools::setTitle($seoTitle);
        SEOTools::setDescription(\Illuminate\Support\Str::limit(strip_tags($seoDesc), 160));
        SEOTools::opengraph()->setUrl(url('/about-us'));

        if ($page->about_image) {
            SEOTools::opengraph()->addImage(asset('storage/' . $page->about_image));
        }

        // =========================================================
        // Return View (بدون stats)
        // =========================================================
        return view('pages.about', compact(
            'locale',
            'page',
        ));
    }
}
