<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // صفحة عرض كل المنتجات
    public function index()
    {
        $products = Product::with(['activeItems'])
            ->active()
            ->orderBy('sort_order')
            ->paginate(12);

        return view('products.index', compact('products'));
    }

    // صفحة عرض منتج واحد مع الأصناف بتاعته
    public function show($slug)
    {
        $product = Product::where('slug', $slug)
            ->with(['activeItems' => function($q) {
                $q->orderBy('sort_order');
            }])
            ->active()
            ->firstOrFail();

        return view('products.show', compact('product'));
    }
}