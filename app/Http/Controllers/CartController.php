<?php

namespace App\Http\Controllers;

use App\Models\SparePart;
use App\Models\TractorModel;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart.index', compact('cart'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'type'     => 'required|in:spare_part,tractor',
            'id'       => 'required|integer',
            'quantity' => 'nullable|integer|min:1',
        ]);

        $cart = session()->get('cart', []);
        $key  = $request->type . '_' . $request->id;

        if ($request->type === 'spare_part') {
            $item = SparePart::findOrFail($request->id);
            $cart[$key] = [
                'type'        => 'spare_part',
                'id'          => $item->id,
                'name'        => $item->name,
                'part_number' => $item->part_number,
                'price'       => $item->price,
                'image'       => $item->image,
                'quantity'    => ($cart[$key]['quantity'] ?? 0) + ($request->quantity ?? 1),
            ];
        } else {
            $item = TractorModel::findOrFail($request->id);
            $cart[$key] = [
                'type'     => 'tractor',
                'id'       => $item->id,
                'name'     => $item->name,
                'image'    => $item->images->first()?->image_path,
                'quantity' => 1,
                'price'    => 0,
            ];
        }

        session()->put('cart', $cart);

        return back()->with('success', 'Added to cart successfully!');
    }

    public function remove(string $id)
    {
        $cart = session()->get('cart', []);
        unset($cart[$id]);
        session()->put('cart', $cart);

        return back()->with('success', 'Item removed from cart!');
    }

    public function clear()
    {
        session()->forget('cart');
        return back()->with('success', 'Cart cleared!');
    }
}
