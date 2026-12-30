<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\OrderReturn;
use App\Models\Setting;
use App\Services\OrderMailService;
use App\Services\TaxCalculator;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public static function formatOrder(Order $order): array
    {
        $order->load('items.product');

        $taxLines = $order->items->map(function ($item) {
            return [
                'lineTotal' => (float)$item->total_price,
                'gstRate' => (float)($item->gst_rate ?? $item->product?->gst_rate ?? 5.0),
                'taxIncluded' => (bool)($item->tax_included ?? $item->product?->tax_included ?? true),
            ];
        })->toArray();
        $taxInfo = TaxCalculator::calculateLines($taxLines, (float)$order->discount_amount);

        return [
            'id' => (string)$order->id,
            'orderNumber' => $order->order_number,
            'customerName' => $order->customer_name,
            'customerEmail' => $order->customer_email,
            'customerMobile' => $order->customer_mobile,
            'shippingAddress' => $order->shipping_address ?? [],
            'subtotal' => (float)$order->subtotal,
            'discountAmount' => (float)$order->discount_amount,
            'couponCode' => $order->coupon_code,
            'shippingFee' => (float)$order->shipping_fee,
            'taxAmount' => (float)$order->tax_amount,
            'extraTaxAmount' => (float)$taxInfo['extraTaxAmount'],
            'includedTaxAmount' => (float)$taxInfo['includedTaxAmount'],
            'taxableTotal' => (float)$taxInfo['taxableTotal'],
            'totalAmount' => (float)$order->total_amount,
            'paymentMethod' => $order->payment_method,
            'paymentStatus' => $order->payment_status,
            'orderStatus' => $order->order_status,
            'trackingNumber' => $order->tracking_number,
            'courierName' => $order->courier_name,
            'estimatedDelivery' => $order->estimated_delivery ? $order->estimated_delivery->toDateString() : null,
            'deliveredDate' => $order->delivered_date ? $order->delivered_date->toISOString() : null,
            'statusHistory' => $order->status_history ?? [],
            'createdAt' => $order->created_at ? $order->created_at->toISOString() : now()->toISOString(),
            'items' => $order->items->map(function ($item) {
                return [
                    'id' => (string)$item->id,
                    'productId' => (string)$item->product_id,
                    'productName' => $item->product_name,
                    'productSlug' => $item->product_slug,
                    'image' => $item->image,
                    'size' => $item->size,
                    'color' => $item->color,
                    'hsnCode' => $item->hsn_code ?: ($item->product?->hsn_code ?: '6204'),
                    'gstRate' => (float)($item->gst_rate ?? $item->product?->gst_rate ?? 5.0),
                    'taxIncluded' => (bool)($item->tax_included ?? $item->product?->tax_included ?? true),
                    'quantity' => (int)$item->quantity,
                    'unitPrice' => (float)$item->unit_price,
                    'totalPrice' => (float)$item->total_price
                ];
            })
        ];
    }

    public function activeCoupons()
    {
        $coupons = Coupon::where('is_active', true)->get()->map(function ($c) {
            return [
                'code' => $c->code,
                'discountType' => $c->discount_type,
                'discountValue' => (float)$c->discount_value,
                'minOrderValue' => (float)$c->min_order_value,
                'maxDiscount' => $c->max_discount ? (float)$c->max_discount : null,
                'description' => $c->description,
                'isActive' => (bool)$c->is_active
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $coupons
        ]);
    }

    public function index(Request $request)
    {
        $query = Order::with('items')->latest();

        if ($request->filled('email')) {
            $query->where('customer_email', $request->email);
        }

        $orders = $query->get()->map(fn($o) => self::formatOrder($o));

        return response()->json([
            'success' => true,
            'data' => $orders
        ]);
    }

    public function show($id)
    {
        $order = Order::with('items')->where('id', $id)->orWhere('order_number', $id)->first();

        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Order not found'], 404);
        }

        return response()->json([
            'success' => true,
            'data' => self::formatOrder($order)
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user('sanctum');
        $rawItems = $request->input('items', []);

        if (empty($rawItems)) {
            return response()->json(['success' => false, 'message' => 'No items provided for order.'], 422);
        }

        $subtotal = 0;
        $taxLines = [];
        foreach ($rawItems as $idx => $item) {
            $prodId = $item['productId'] ?? null;
            $prod = $prodId ? Product::find($prodId) : null;
            $size = $item['size'] ?? 'M';
            $color = $item['color'] ?? 'Standard';
            $qty = max(1, (int)($item['quantity'] ?? 1));
            $unitPrice = $item['unitPrice'] ?? $item['price'] ?? null;

            if ($prodId) {
                $variant = \App\Models\ProductVariant::where('product_id', $prodId)
                    ->where('size', $size)
                    ->where('color', $color)
                    ->first()
                    ?? \App\Models\ProductVariant::where('product_id', $prodId)->where('size', $size)->first();
                if ($variant && $variant->price > 0) {
                    $unitPrice = (float)$variant->price;
                } elseif ($unitPrice === null) {
                    $unitPrice = $prod ? (float)$prod->selling_price : 0;
                }
            }
            $resolvedPrice = (float)($unitPrice ?? 0);
            $lineTotal = $resolvedPrice * $qty;

            $rawItems[$idx]['_prod'] = $prod;
            $rawItems[$idx]['_resolvedPrice'] = $resolvedPrice;
            $rawItems[$idx]['_hsnCode'] = $prod?->hsn_code ?: '6204';
            $rawItems[$idx]['_gstRate'] = $prod && $prod->gst_rate !== null ? (float)$prod->gst_rate : 5.0;
            $rawItems[$idx]['_taxIncluded'] = $prod && $prod->tax_included !== null ? (bool)$prod->tax_included : true;

            $taxLines[] = [
                'lineTotal' => $lineTotal,
                'gstRate' => $rawItems[$idx]['_gstRate'],
                'taxIncluded' => $rawItems[$idx]['_taxIncluded'],
            ];
            $subtotal += $lineTotal;
        }

        $discount = 0;
        $couponCode = $request->input('couponCode');
        if ($couponCode) {
            $coupon = Coupon::where('code', $couponCode)->where('is_active', true)->first();
            if ($coupon) {
                if ($coupon->discount_type === 'percentage') {
                    $discount = ($subtotal * $coupon->discount_value) / 100;
                    if ($coupon->max_discount && $discount > $coupon->max_discount) {
                        $discount = $coupon->max_discount;
                    }
                } elseif ($coupon->discount_type === 'fixed') {
                    $discount = min($coupon->discount_value, $subtotal);
                }
                $coupon->increment('usage_count');
            }
        }

        $freeThreshold = (float)Setting::get('freeShippingThreshold', 999);
        $defaultShipping = (float)Setting::get('defaultShippingFee', 150);
        $shippingFee = ($subtotal >= $freeThreshold) ? 0 : $defaultShipping;

        $taxInfo = TaxCalculator::calculateLines($taxLines, (float)$discount);
        $tax = $taxInfo['totalTaxAmount'];
        $total = max(0, round($subtotal - $discount + $shippingFee + $taxInfo['extraTaxAmount'], 2));

        $orderNumber = 'RV-' . date('Ymd') . '-' . strtoupper(Str::random(4));

        $order = Order::create([
            'order_number' => $orderNumber,
            'user_id' => $user ? $user->id : null,
            'customer_name' => $request->input('customerName', 'Guest Client'),
            'customer_email' => $request->input('customerEmail', 'guest@ranveli.in'),
            'customer_mobile' => $request->input('customerMobile', '+91 98765 43210'),
            'shipping_address' => $request->input('shippingAddress', []),
            'subtotal' => $subtotal,
            'discount_amount' => $discount,
            'coupon_code' => $couponCode,
            'shipping_fee' => $shippingFee,
            'tax_amount' => $tax,
            'total_amount' => $total,
            'payment_method' => $request->input('paymentMethod', 'UPI'),
            'payment_status' => $request->input('paymentMethod') === 'COD' ? 'Pending' : 'Paid',
            'order_status' => 'Confirmed',
            'tracking_number' => 'BLUEDART-' . rand(100000000, 999999999),
            'courier_name' => 'Blue Dart Express',
            'estimated_delivery' => now()->addDays(4)->toDateString(),
            'status_history' => [
                [
                    'status' => 'Confirmed',
                    'timestamp' => now()->toISOString(),
                    'note' => 'Order placed and confirmed successfully.'
                ]
            ]
        ]);

        foreach ($rawItems as $item) {
            $prodId = $item['productId'] ?? null;
            $prod = $item['_prod'] ?? ($prodId ? Product::find($prodId) : null);
            $size = $item['size'] ?? 'M';
            $color = $item['color'] ?? 'Standard';
            $unitPrice = $item['_resolvedPrice'] ?? $item['unitPrice'] ?? $item['price'] ?? ($prod ? $prod->selling_price : 0);
            $qty = max(1, (int)($item['quantity'] ?? 1));

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $prodId ?? 1,
                'product_name' => $item['productName'] ?? ($prod ? $prod->name : 'Ethnic Wear'),
                'product_slug' => $item['productSlug'] ?? ($prod ? $prod->slug : 'product'),
                'image' => $item['image'] ?? ($prod && $prod->images()->first() ? $prod->images()->first()->url : ''),
                'size' => $size,
                'color' => $color,
                'hsn_code' => $item['_hsnCode'] ?? ($prod?->hsn_code ?: '6204'),
                'gst_rate' => $item['_gstRate'] ?? ($prod && $prod->gst_rate !== null ? (float)$prod->gst_rate : 5.0),
                'tax_included' => $item['_taxIncluded'] ?? ($prod && $prod->tax_included !== null ? (bool)$prod->tax_included : true),
                'quantity' => $qty,
                'unit_price' => $unitPrice,
                'total_price' => $unitPrice * $qty
            ]);

            // Deduct variant stock & product stock
            if ($prodId) {
                $variant = \App\Models\ProductVariant::where('product_id', $prodId)
                    ->where('size', $size)
                    ->where('color', $color)
                    ->first()
                    ?? \App\Models\ProductVariant::where('product_id', $prodId)->where('size', $size)->first();
                if ($variant && $variant->stock > 0) {
                    $variant->decrement('stock', min($variant->stock, $qty));
                }
            }
            if ($prod && $prod->stock > 0) {
                $prod->decrement('stock', min($prod->stock, $qty));
            }
        }

        // Dispatch automated confirmation email to customer & admin
        OrderMailService::sendOrderReceived($order);

        return response()->json([
            'success' => true,
            'message' => 'Order placed successfully! Thank you for choosing RANVELI.',
            'data' => self::formatOrder($order)
        ], 201);
    }

    public function track($id)
    {
        $order = Order::where('id', $id)->orWhere('order_number', $id)->first();
        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Order not found'], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'orderNumber' => $order->order_number,
                'status' => $order->order_status,
                'courierName' => $order->courier_name ?? 'Blue Dart Express',
                'trackingNumber' => $order->tracking_number ?? 'BLUEDART-889123441',
                'estimatedDelivery' => $order->estimated_delivery ? $order->estimated_delivery->toDateString() : now()->addDays(3)->toDateString(),
                'statusHistory' => $order->status_history ?? []
            ]
        ]);
    }

    public function requestReturn(Request $request, $id)
    {
        $order = Order::where('id', $id)->orWhere('order_number', $id)->first();
        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Order not found'], 404);
        }

        OrderReturn::create([
            'order_id' => $order->id,
            'status' => 'Requested',
            'reason' => $request->input('reason', 'Size issue / Fit issue'),
            'comments' => $request->input('comments', ''),
            'refund_amount' => $order->total_amount
        ]);

        $order->order_status = 'Returned';
        $history = $order->status_history ?? [];
        $history[] = [
            'status' => 'Return Requested',
            'timestamp' => now()->toISOString(),
            'note' => $request->input('reason')
        ];
        $order->status_history = $history;
        $order->save();

        return response()->json([
            'success' => true,
            'message' => 'Return request submitted successfully. Our courier partner will schedule doorstep pickup.',
            'data' => self::formatOrder($order)
        ]);
    }
}

