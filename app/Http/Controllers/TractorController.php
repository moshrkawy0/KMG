<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\TractorModel;
use App\Models\TractorType;
use Artesaos\SEOTools\Facades\SEOTools;
use Illuminate\Support\Facades\Storage;

class TractorController extends Controller
{
    // قائمة البراندات
    public function index()
    {
        SEOTools::setTitle('Tractors — Sobek');
        SEOTools::setDescription('Browse our full range of Agricultural and Industrial Tractors.');

        $brands = Brand::where('is_active', true)
            ->with(['types' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('sort_order')
            ->get();

        return view('tractors.index', compact('brands'));
    }

    // الكتالوج (قائمة كل الموديلات)
    public function catalog()
    {
        SEOTools::setTitle('Product Catalog — Sobek');
        SEOTools::setDescription('Explore all tractor models available across our partner brands in one catalog view.');

        $tractors = TractorModel::where('is_active', true)
            ->with(['tractorType.brand', 'images', 'variants.brand'])
            ->orderBy('sort_order')
            ->get();

        return view('tractors.catalog', compact('tractors'));
    }

    // صفحة موديل داخل الكتالوج (تعرض كل الـ Variants للموديل)
    public function catalogShow(TractorModel $model)
    {
        $model->load([
            'tractorType.brand',
            'images',
            'variants.brand',
        ]);

        $type      = $model->tractorType;
        $mainBrand = $type?->brand;      // البرند الأساسي حسب الـ type
        $variants  = $model->variants;   // كل الكونفيجريشنز من جدول tractor_variants

        SEOTools::setTitle(($model->meta_title ?? $model->name) . ' — Sobek');
        SEOTools::setDescription(
            $model->meta_description
            ?? ($model->horsepower
                ? $model->name . ' ' . $model->horsepower . 'HP Tractor.'
                : $model->name . ' Tractor.')
        );

        return view('tractors.catalog-show', compact('model', 'type', 'mainBrand', 'variants'));
    }

    // صفحة براند
    public function brand(Brand $brand)
    {
        abort_if(!$brand->is_active, 404);

        SEOTools::setTitle($brand->name . ' Tractors — Sobek');
        SEOTools::setDescription($brand->description ?? 'Browse ' . $brand->name . ' tractor models.');

        $types = $brand->types()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('tractors.brand', compact('brand', 'types'));
    }

    // صفحة نوع تحت براند
    public function type(Brand $brand, TractorType $type)
    {
        abort_if(!$type->is_active, 404);

        SEOTools::setTitle($brand->name . ' ' . $type->name . ' — Sobek');
        SEOTools::setDescription('Browse ' . $brand->name . ' ' . $type->name . ' tractor models.');

        $models = $type->models()
            ->where('is_active', true)
            ->with(['images', 'brands'])
            ->orderBy('sort_order')
            ->get();

        return view('tractors.type', compact('brand', 'type', 'models'));
    }

    // صفحة تفاصيل موديل: per brand + type + model
    public function show(Brand $brand, TractorType $type, TractorModel $model)
    {
        abort_if(!$brand->is_active || !$type->is_active || !$model->is_active, 404);

        // type لازم يتبع brand
        if ($type->brand_id !== $brand->id) {
            abort(404);
        }

        // model لازم يتبع type
        if ($model->tractor_type_id !== $type->id) {
            abort(404);
        }

        // تحميل كل ما نحتاجه للصفحة، بما فيهم الـ variants و قيم المواصفات لكل variant
        $model->loadMissing([
            'images',
            'tractorType.brand',
            'brands',
            'spareParts',
            'variants.brand',
            'specificationGroups.items.values.variant',
        ]);

        // كل الـ variants للموديل (هتستخدم في الجدول كأعمدة)
        $variants = $model->variants()->orderBy('id')->get();

        SEOTools::setTitle(
            $model->meta_title
            ?? ($model->name . ' — Sobek')
        );

        SEOTools::setDescription(
            $model->meta_description
            ?? ($model->horsepower
                ? $model->name . ' ' . $model->horsepower . 'HP Tractor.'
                : $model->name . ' Tractor.')
        );

        SEOTools::opengraph()->setUrl(request()->url());

        if ($model->images->isNotEmpty()) {
            SEOTools::opengraph()->addImage(Storage::url($model->images->first()->image_path));
        }

        $relatedModels = $type->models()
            ->where('is_active', true)
            ->where('id', '!=', $model->id)
            ->with('images')
            ->take(4)
            ->get();

        return view('tractors.show', [
            'brand'         => $brand,
            'type'          => $type,
            'model'         => $model,
            'relatedModels' => $relatedModels,
            'variants'      => $variants,
        ]);
    }
}
