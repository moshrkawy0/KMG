<?php

namespace App\Http\Controllers;

use App\Mail\NewOrderMail;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\TractorRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'customer_name'    => 'required|string|max:255',
            'customer_email'   => 'nullable|email',
            'customer_phone'   => 'required|string|max:20',
            'customer_country' => 'nullable|string|max:100',
            'notes'            => 'nullable|string',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return back()->withErrors(['cart' => 'Your cart is empty!']);
        }

        $order = null;

        DB::transaction(function () use ($request, $cart, &$order) {
            $hasSpareParts = collect($cart)->contains('type', 'spare_part');
            $type  = $hasSpareParts ? 'spare_parts_order' : 'tractor_request';
            $total = collect($cart)
                ->where('type', 'spare_part')
                ->sum(fn($i) => $i['price'] * $i['quantity']);

            $order = Order::create([
                'customer_name'    => $request->customer_name,
                'customer_email'   => $request->customer_email,
                'customer_phone'   => $request->customer_phone,
                'customer_country' => $request->customer_country,
                'notes'            => $request->notes,
                'type'             => $type,
                'status'           => 'new',
                'total_price'      => $total,
            ]);

            foreach ($cart as $item) {
                if ($item['type'] === 'spare_part') {
                    OrderItem::create([
                        'order_id'      => $order->id,
                        'itemable_type' => 'App\Models\SparePart',
                        'itemable_id'   => $item['id'],
                        'item_name'     => $item['name'],
                        'part_number'   => $item['part_number'],
                        'quantity'      => $item['quantity'],
                        'unit_price'    => $item['price'],
                    ]);
                } else {
                    TractorRequest::create([
                        'order_id'         => $order->id,
                        'tractor_model_id' => $item['id'],
                        'message'          => $request->notes,
                    ]);
                }
            }

            session()->forget('cart');
        });

        // ── إرسال Email ──────────────────────────
        if ($order) {
            $order->load(['items', 'tractorRequests.tractorModel']);

            // إلى الأدمن
            Mail::to(config('mail.from.address'))
                ->send(new NewOrderMail($order));

            // إلى العميل لو عنده Email
            if ($order->customer_email) {
                Mail::to($order->customer_email)
                    ->send(new NewOrderMail($order));
            }
        }

        return redirect()->route('home')
            ->with('success', '✅ Order submitted successfully! We will contact you soon.');
    }
}
