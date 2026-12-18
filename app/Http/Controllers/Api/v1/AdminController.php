<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Category;
use App\Models\Collection;
use App\Models\Order;
use App\Models\Coupon;
use App\Models\Review;
use App\Models\Setting;
use App\Models\InventoryMovement;
use App\Services\OrderMailService;

class AdminController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['success' => false, 'message' => 'Invalid admin credentials.'], 401);
        }

        if ($user->role !== 'admin') {
            return response()->json(['success' => false, 'message' => 'Access denied: Admin privileges required.'], 403);
        }

        $token = $user->createToken('ranveli_admin_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Admin authentication granted.',
            'data' => [
                'user' => $user,
                'token' => $token
            ]
        ]);
    }

    public function dashboard()
    {
        $totalSales = Order::where('payment_status', 'Paid')->sum('total_amount');
        $totalOrders = Order::count();
        $pendingOrders = Order::whereIn('order_status', ['Pending', 'Confirmed', 'Processing'])->count();
        $totalCustomers = User::where('role', 'customer')->count();
        $totalProducts = Product::count();
        $lowStockCount = Product::where('stock', '<=', 5)->count();

        $recentOrders = Order::with('items')->latest()->take(5)->get()->map(fn($o) => OrderController::formatOrder($o));

        return response()->json([
            'success' => true,
            'data' => [
                'metrics' => [
                    'totalSales' => (float)$totalSales,
                    'totalOrders' => $totalOrders,
                    'pendingOrders' => $pendingOrders,
                    'totalCustomers' => $totalCustomers,
                    'totalProducts' => $totalProducts,
                    'lowStockCount' => $lowStockCount
                ],
                'recentOrders' => $recentOrders,
                'salesChart' => [
                    ['day' => 'Mon', 'sales' => 34500],
                    ['day' => 'Tue', 'sales' => 48200],
                    ['day' => 'Wed', 'sales' => 52100],
                    ['day' => 'Thu', 'sales' => 61000],
                    ['day' => 'Fri', 'sales' => 74200],
                    ['day' => 'Sat', 'sales' => 98400],
                    ['day' => 'Sun', 'sales' => 89100]
                ]
            ]
        ]);
    }

    public function products()
    {
        $products = Product::with(['category', 'collection', 'images', 'variants'])
            ->latest()
            ->get()
            ->map(fn($p) => ProductController::formatProduct($p));

        return response()->json(['success' => true, 'data' => $products]);
    }

    public function createProduct(Request $request)
    {
        $catId = null;
        if ($request->filled('category')) {
            $cat = Category::where('slug', $request->category)->orWhere('name', $request->category)->first();
            $catId = $cat ? $cat->id : 1;
        }

        $slug = Str::slug($request->name);
        $sku = $request->sku ?? ('RV-' . strtoupper(Str::random(6)));

        $product = Product::create([
            'name' => $request->name,
            'slug' => $slug,
            'sku' => $sku,
            'category_id' => $catId ?? 1,
            'description' => $request->description,
            'mrp' => $request->mrp ?? 4999,
            'selling_price' => $request->sellingPrice ?? 3999,
            'discount' => $request->discount ?? 20,
            'fabric' => $request->fabric ?? 'Chanderi Silk',
            'pattern' => $request->pattern ?? 'Embroidered',
            'fit' => $request->fit ?? 'Regular Fit',
            'occasion' => $request->occasion ?? 'Festive',
            'care_instructions' => $request->careInstructions ?? 'Dry Clean Only',
            'stock' => $request->stock ?? 10,
            'is_new_arrival' => $request->boolean('isNewArrival', true),
            'is_trending' => $request->boolean('isTrending', false),
            'is_bestseller' => $request->boolean('isBestseller', false),
            'is_active' => true
        ]);

        if ($request->filled('imageUrl')) {
            ProductImage::create([
                'product_id' => $product->id,
                'url' => $request->imageUrl,
                'is_primary' => true,
                'sort_order' => 0
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Product created successfully',
            'data' => ProductController::formatProduct($product->fresh(['category', 'images', 'variants']))
        ], 201);
    }

    public function updateProduct(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        if ($request->has('name')) $product->name = $request->name;
        if ($request->has('sellingPrice')) $product->selling_price = $request->sellingPrice;
        if ($request->has('mrp')) $product->mrp = $request->mrp;
        if ($request->has('stock')) $product->stock = $request->stock;
        if ($request->has('isActive')) $product->is_active = $request->isActive;
        if ($request->has('isNewArrival')) $product->is_new_arrival = $request->isNewArrival;
        if ($request->has('isTrending')) $product->is_trending = $request->isTrending;
        if ($request->has('isBestseller')) $product->is_bestseller = $request->isBestseller;

        $product->save();

        return response()->json([
            'success' => true,
            'message' => 'Product updated successfully',
            'data' => ProductController::formatProduct($product->fresh(['category', 'images', 'variants']))
        ]);
    }

    public function deleteProduct($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return response()->json(['success' => true, 'message' => 'Product deleted successfully']);
    }

    public function orders()
    {
        $orders = Order::with('items')->latest()->get()->map(fn($o) => OrderController::formatOrder($o));
        return response()->json(['success' => true, 'data' => $orders]);
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $newStatus = $request->input('status');
        $order->order_status = $newStatus;

        $history = $order->status_history ?? [];
        $history[] = [
            'status' => $newStatus,
            'timestamp' => now()->toISOString(),
            'note' => $request->input('note', "Status changed to {$newStatus}")
        ];
        $order->status_history = $history;

        if ($newStatus === 'Delivered') {
            $order->delivered_date = now();
            $order->payment_status = 'Paid';
        }

        $order->save();

        // Dispatch status update email to patron
        OrderMailService::sendOrderStatusChanged($order, $request->input('note'));

        return response()->json([
            'success' => true,
            'message' => 'Order status updated',
            'data' => OrderController::formatOrder($order)
        ]);
    }

    public function updateOrderTracking(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->courier_name = $request->input('courierName', $order->courier_name);
        $order->tracking_number = $request->input('trackingNumber', $order->tracking_number);
        $order->save();

        // Dispatch status update email to patron
        OrderMailService::sendOrderStatusChanged($order, $request->input('note'));

        return response()->json([
            'success' => true,
            'message' => 'Tracking information updated',
            'data' => OrderController::formatOrder($order)
        ]);
    }

    public function refundOrder(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->payment_status = 'Refunded';
        $order->order_status = 'Returned';
        $order->save();

        // Dispatch status update email to patron
        OrderMailService::sendOrderStatusChanged($order, $request->input('note'));

        return response()->json([
            'success' => true,
            'message' => 'Order refund processed successfully',
            'data' => OrderController::formatOrder($order)
        ]);
    }

    public function customers()
    {
        $customers = User::where('role', 'customer')
            ->withCount('orders')
            ->latest()
            ->get();

        return response()->json(['success' => true, 'data' => $customers]);
    }

    public function toggleBlockCustomer($id)
    {
        $customer = User::findOrFail($id);
        $customer->is_blocked = !$customer->is_blocked;
        $customer->save();

        return response()->json([
            'success' => true,
            'message' => $customer->is_blocked ? 'Customer account blocked' : 'Customer account unblocked',
            'data' => $customer
        ]);
    }

    public function inventory()
    {
        $inventory = Product::select('id', 'name', 'sku', 'stock', 'selling_price', 'category_id')
            ->with('category:id,name')
            ->get()
            ->map(function ($p) {
                return [
                    'id' => (string)$p->id,
                    'name' => $p->name,
                    'sku' => $p->sku,
                    'category' => $p->category ? $p->category->name : 'General',
                    'stock' => (int)$p->stock,
                    'price' => (float)$p->selling_price,
                    'status' => $p->stock <= 0 ? 'Out of Stock' : ($p->stock <= 5 ? 'Low Stock' : 'In Stock')
                ];
            });

        return response()->json(['success' => true, 'data' => $inventory]);
    }

    public function updateInventory(Request $request)
    {
        $productId = $request->input('productId');
        $newStock = (int)$request->input('stock');

        $product = Product::findOrFail($productId);
        $diff = $newStock - $product->stock;
        $product->stock = $newStock;
        $product->save();

        InventoryMovement::create([
            'product_id' => $product->id,
            'quantity_change' => $diff,
            'reason' => $request->input('reason', 'Manual Inventory Adjustment')
        ]);

        return response()->json(['success' => true, 'message' => 'Inventory updated successfully']);
    }

    public function coupons()
    {
        $coupons = Coupon::latest()->get();
        return response()->json(['success' => true, 'data' => $coupons]);
    }

    public function createCoupon(Request $request)
    {
        $coupon = Coupon::create([
            'code' => strtoupper(trim($request->code)),
            'discount_type' => $request->discountType ?? 'percentage',
            'discount_value' => $request->discountValue ?? 10,
            'min_order_value' => $request->minOrderValue ?? 0,
            'max_discount' => $request->maxDiscount,
            'description' => $request->description,
            'is_active' => true
        ]);

        return response()->json(['success' => true, 'message' => 'Coupon created', 'data' => $coupon], 201);
    }

    public function deleteCoupon($code)
    {
        Coupon::where('code', $code)->delete();
        return response()->json(['success' => true, 'message' => 'Coupon deleted']);
    }

    public function reviews()
    {
        $reviews = Review::with('product')->latest()->get();
        return response()->json(['success' => true, 'data' => $reviews]);
    }

    public function moderateReview(Request $request, $id)
    {
        $review = Review::findOrFail($id);
        $review->status = $request->input('status', 'approved');
        $review->save();

        return response()->json(['success' => true, 'message' => 'Review status updated']);
    }

    public function getSettings()
    {
        $settings = Setting::all()->pluck('value', 'key');
        return response()->json(['success' => true, 'data' => $settings]);
    }

    public function updateSettings(Request $request)
    {
        foreach ($request->all() as $key => $val) {
            Setting::set($key, is_array($val) ? json_encode($val) : $val);
        }

        return response()->json(['success' => true, 'message' => 'Settings saved successfully']);
    }
}

