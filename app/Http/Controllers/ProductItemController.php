<?php

namespace App\Http\Controllers;

use App\Models\ProductItem;
use Illuminate\Http\Request;

class ProductItemController extends Controller
{
    public function show($sku)
    {
        $item = ProductItem::with(['product'])
            ->where('sku', $sku)
            ->active()
            ->firstOrFail();

        return view('products.item', compact('item'));
    }
}