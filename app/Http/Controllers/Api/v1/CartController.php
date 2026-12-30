<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\Coupon;
use App\Models\Setting;
use App\Services\TaxCalculator;

class CartController extends Controller
{
    private function getOrCreateCart(Request $request): Cart
    {
        $user = $request->user('sanctum');
        $sessionId = $request->header('X-Session-Id') ?? $request->cookie('ranveli_session_id') ?? 'session_default';

        if ($user) {
            $cart = Cart::firstOrCreate(['user_id' => $user->id]);
        } else {
            $cart = Cart::firstOrCreate(['session_id' => $sessionId]);
        }

        return $cart;
    }

    private function formatCart(Cart $cart): array
    {
        $cart->load(['items.product.images', 'items.product.category']);

        $items = $cart->items->map(function ($item) {
            $prod = $item->product;
            $formattedProd = $prod ? ProductController::formatProduct($prod) : null;

            return [
                'id' => (string)$item->id,
                'productId' => (string)$item->product_id,
                'product' => $formattedProd,
                'size' => $item->size,
                'color' => $item->color,
                'quantity' => (int)$item->quantity,
                'unitPrice' => (float)$item->unit_price,
                'totalPrice' => (float)$item->total_price
            ];
        });

        $subtotal = $items->sum('totalPrice');
        $discount = 0;
        $couponData = null;

        if ($cart->coupon_code) {
            $coupon = Coupon::where('code', $cart->coupon_code)->where('is_active', true)->first();
            if ($coupon) {
                if ($coupon->discount_type === 'percentage') {
                    $discount = round(($subtotal * $coupon->discount_value) / 100, 2);
                    if ($coupon->max_discount && $discount > $coupon->max_discount) {
                        $discount = (float)$coupon->max_discount;
                    }
                } elseif ($coupon->discount_type === 'fixed') {
                    $discount = min((float)$coupon->discount_value, $subtotal);
                }
                $couponData = [
                    'code' => $coupon->code,
                    'discountType' => $coupon->discount_type,
                    'discountValue' => (float)$coupon->discount_value,
                    'description' => $coupon->description
                ];
            }
        }

        $freeThreshold = (float)Setting::get('freeShippingThreshold', 999);
        $defaultShipping = (float)Setting::get('defaultShippingFee', 150);
        $shippingFee = ($subtotal >= $freeThreshold || $subtotal == 0) ? 0 : $defaultShipping;

        $taxLines = $cart->items->map(function ($item) {
            $prod = $item->product;
            return [
                'lineTotal' => (float)$item->total_price,
                'gstRate' => $prod && $prod->gst_rate !== null ? (float)$prod->gst_rate : 5.0,
                'taxIncluded' => $prod && $prod->tax_included !== null ? (bool)$prod->tax_included : true,
            ];
        })->toArray();

        $taxInfo = TaxCalculator::calculateLines($taxLines, (float)$discount);
        $extraTax = $taxInfo['extraTaxAmount'];
        $includedTax = $taxInfo['includedTaxAmount'];
        $tax = $taxInfo['totalTaxAmount'];
        $total = max(0, round($subtotal - $discount + $shippingFee + $extraTax, 2));

        return [
            'id' => (string)$cart->id,
            'items' => $items,
            'itemCount' => $items->sum('quantity'),
            'subtotal' => (float)$subtotal,
            'discount' => (float)$discount,
            'discountAmount' => (float)$discount,
            'coupon' => $couponData,
            'couponCode' => $cart->coupon_code,
            'shippingFee' => (float)$shippingFee,
            'tax' => (float)$tax,
            'taxAmount' => (float)$tax,
            'extraTaxAmount' => (float)$extraTax,
            'includedTaxAmount' => (float)$includedTax,
            'taxableTotal' => (float)$taxInfo['taxableTotal'],
            'total' => (float)$total
        ];
    }

    public function getCart(Request $request)
    {
        $cart = $this->getOrCreateCart($request);
        return response()->json([
            'success' => true,
            'data' => $this->formatCart($cart)
        ]);
    }

    public function addItem(Request $request)
    {
        $cart = $this->getOrCreateCart($request);
        $product = Product::findOrFail($request->input('productId'));
        $size = $request->input('size', 'M');
        $color = $request->input('color', 'Standard');
        $quantity = max(1, (int)$request->input('quantity', 1));

        // Resolve matching variant price if available
        $variant = \App\Models\ProductVariant::where('product_id', $product->id)
            ->where('size', $size)
            ->where('color', $color)
            ->first();
        if (!$variant) {
            $variant = \App\Models\ProductVariant::where('product_id', $product->id)
                ->where('size', $size)
                ->first();
        }
        $unitPrice = ($variant && $variant->price > 0) ? (float)$variant->price : (float)$product->selling_price;

        $existing = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->where('size', $size)
            ->where('color', $color)
            ->first();

        if ($existing) {
            $existing->quantity += $quantity;
            $existing->unit_price = $unitPrice;
            $existing->total_price = $existing->quantity * $unitPrice;
            $existing->save();
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'size' => $size,
                'color' => $color,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'total_price' => $quantity * $unitPrice
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Item added to bag',
            'data' => $this->formatCart($cart)
        ]);
    }

    public function updateItem(Request $request)
    {
        $cart = $this->getOrCreateCart($request);
        $id = $request->input('cartItemId') ?? $request->input('id');
        $quantity = (int)$request->input('quantity', 1);

        $item = CartItem::where('cart_id', $cart->id)->where('id', $id)->first();
        if ($item) {
            if ($quantity <= 0) {
                $item->delete();
            } else {
                $item->quantity = $quantity;
                $item->total_price = $quantity * $item->unit_price;
                $item->save();
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Cart updated',
            'data' => $this->formatCart($cart)
        ]);
    }

    public function removeItem(Request $request, $id)
    {
        $cart = $this->getOrCreateCart($request);
        CartItem::where('cart_id', $cart->id)->where('id', $id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Item removed from bag',
            'data' => $this->formatCart($cart)
        ]);
    }

    public function applyCoupon(Request $request)
    {
        $cart = $this->getOrCreateCart($request);
        $code = strtoupper(trim($request->input('code', '')));

        $coupon = Coupon::where('code', $code)->where('is_active', true)->first();
        if (!$coupon) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired promo code.'
            ], 422);
        }

        $cart->coupon_code = $coupon->code;
        $cart->save();

        return response()->json([
            'success' => true,
            'message' => "Coupon '{$coupon->code}' applied successfully!",
            'data' => $this->formatCart($cart)
        ]);
    }

    public function removeCoupon(Request $request)
    {
        $cart = $this->getOrCreateCart($request);
        $cart->coupon_code = null;
        $cart->save();

        return response()->json([
            'success' => true,
            'message' => 'Coupon removed',
            'data' => $this->formatCart($cart)
        ]);
    }

    public function clearCart(Request $request)
    {
        $cart = $this->getOrCreateCart($request);
        CartItem::where('cart_id', $cart->id)->delete();
        $cart->coupon_code = null;
        $cart->save();

        return response()->json([
            'success' => true,
            'message' => 'Cart cleared',
            'data' => $this->formatCart($cart)
        ]);
    }
}

