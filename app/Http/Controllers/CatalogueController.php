<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\TractorModel;
use App\Models\TractorType;
use Artesaos\SEOTools\Facades\SEOTools;
use Illuminate\Support\Facades\Storage;

class CatalogueController extends Controller
{
    public function index()
    {
        SEOTools::setTitle('Catalogue — Sobek');
        SEOTools::setDescription('Browse our full catalogue of tractors and agricultural equipment.');

        $categories = Category::where('is_active', true)
            ->withCount('brands')
            ->orderBy('sort_order')
            ->get();

        return view('catalogue.index', compact('categories'));
    }

    public function category(Category $category)
    {
        abort_if(!$category->is_active, 404);

        SEOTools::setTitle($category->name . ' — Sobek Catalogue');
        SEOTools::setDescription('Browse all ' . $category->name . ' brands available at Sobek.');

        $brands = $category->brands()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('catalogue.category', compact('category', 'brands'));
    }

    public function brand(Category $category, Brand $brand)
    {
        abort_if(!$category->is_active || !$brand->is_active, 404);

        // ✅ تأكد إن الـ brand تابع للـ category دي
        abort_unless(
            $category->brands()->where('brands.id', $brand->id)->exists(),
            404
        );

        SEOTools::setTitle($brand->name . ' ' . $category->name . ' — Sobek');
        SEOTools::setDescription('Browse all ' . $brand->name . ' models in ' . $category->name . '.');

        $types = $brand->types()
            ->where('is_active', true)
            ->with([
                'models' => fn ($q) => $q->where('is_active', true)
                    ->with('images')
                    ->orderBy('sort_order'),
            ])
            ->orderBy('sort_order')
            ->get();

        return view('catalogue.brand', compact('category', 'brand', 'types'));
    }

    public function model(Category $category, Brand $brand, TractorType $type, TractorModel $model)
    {
        abort_if(
            !$category->is_active ||
            !$brand->is_active ||
            !$type->is_active ||
            !$model->is_active,
            404
        );

        // ✅ تأكد إن الـ brand تابع للـ category دي
        abort_unless(
            $category->brands()->where('brands.id', $brand->id)->exists(),
            404
        );

        // ✅ تحميل كل العلاقات اللي محتاجها الجدول
        $model->loadMissing([
            'images',
            'tractorType.brand',
            'spareParts',
            'specificationGroups.items.values.variant',
            'variants.brand',
        ]);

        // ✅ الـ Variants اللي هنعرضها كأعمدة في الجدول
        $variants = $model->variants()->orderBy('id')->get();

        $relatedModels = $type->models()
            ->where('is_active', true)
            ->where('id', '!=', $model->id)
            ->with('images')
            ->take(4)
            ->get();

        SEOTools::setTitle($model->meta_title ?? $model->name . ' — Sobek');
        SEOTools::setDescription(
            $model->meta_description
            ?? ($model->horsepower
                ? $model->name . ' ' . $model->horsepower . 'HP Tractor.'
                : $model->name . ' Tractor.')
        );

        SEOTools::opengraph()->setUrl(request()->url());

        if ($model->images->isNotEmpty()) {
            SEOTools::opengraph()->addImage(
                Storage::url($model->images->first()->image_path)
            );
        }

        return view('catalogue.model', [
            'category'      => $category,
            'brand'         => $brand,
            'type'          => $type,
            'model'         => $model,
            'relatedModels' => $relatedModels,
            'variants'      => $variants,
        ]);
    }
}
