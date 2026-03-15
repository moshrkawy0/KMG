<?php

namespace App\Http\Controllers;

use App\Models\SparePart;
use App\Models\SparePartCategory;
use Artesaos\SEOTools\Facades\SEOTools;
use Illuminate\Support\Facades\Storage; // ✅ أضف السطر ده

class ShopController extends Controller
{
    public function index()
    {
        SEOTools::setTitle('Spare Parts Shop — Sobek');
        SEOTools::setDescription('Find the right spare parts for your tractor. Browse our full catalog.');

        $categories = SparePartCategory::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $parts = SparePart::where('is_active', true)
            ->with('category')
            ->when(request('category'), fn($q) =>
                $q->whereHas('category', fn($q) =>
                    $q->where('slug', request('category'))
                )
            )
            ->when(request('search'), fn($q) =>
                $q->where('name', 'like', '%' . request('search') . '%')
                    ->orWhere('part_number', 'like', '%' . request('search') . '%')
            )
            ->orderBy('sort_order')
            ->paginate(12);

        return view('shop.index', compact('categories', 'parts'));
    }

    public function show(SparePart $sparePart)
    {
        abort_if(!$sparePart->is_active, 404);

        SEOTools::setTitle($sparePart->meta_title ?? $sparePart->name . ' — Sobek Shop');
        SEOTools::setDescription($sparePart->meta_description ?? 'Buy ' . $sparePart->name . ' — Part No: ' . $sparePart->part_number);
        SEOTools::opengraph()->setUrl(request()->url());

        if ($sparePart->image) {
            SEOTools::opengraph()->addImage(Storage::url($sparePart->image));
        }

        $sparePart->load(['category', 'tractorModels']);

        $relatedParts = SparePart::where('is_active', true)
            ->where('spare_part_category_id', $sparePart->spare_part_category_id)
            ->where('id', '!=', $sparePart->id)
            ->take(4)
            ->get();

        return view('shop.show', compact('sparePart', 'relatedParts'));
    }
}
