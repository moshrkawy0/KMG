<?php

namespace App\Http\Controllers;

use App\Models\AgriculturalPage;
use App\Models\AgriculturalCrop;
use App\Models\AgriculturalContribution;
use App\Models\AgriculturalVisionItem;
use App\Models\AgriculturalBulletPoint;

class AgriculturalActivitiesController extends Controller
{
    public function show()
    {
        return view('pages.agricultural-activities', [
            'page'            => AgriculturalPage::current(),
            'crops'           => AgriculturalCrop::active()->get(),
            'contributions'   => AgriculturalContribution::orderBy('sort_order')->get(),
            'visionItems'     => AgriculturalVisionItem::orderBy('sort_order')->get(),
            'nationalBullets' => AgriculturalBulletPoint::where('section', 'national')->orderBy('sort_order')->get(),
            'forageBullets'   => AgriculturalBulletPoint::where('section', 'forage')->orderBy('sort_order')->get(),
        ]);
    }
}
