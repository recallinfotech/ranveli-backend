<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Wishlist;
use App\Models\WishlistItem;
use App\Models\Product;

class WishlistController extends Controller
{
    private function getOrCreateWishlist(Request $request): Wishlist
    {
        $user = $request->user('sanctum');
        $userId = $user ? $user->id : ($request->input('userId') ?? $request->query('userId'));

        if ($userId && is_numeric($userId)) {
            return Wishlist::firstOrCreate(['user_id' => $userId]);
        }

        // Default to first user or create guest wishlist
        return Wishlist::firstOrCreate(['user_id' => 2]);
    }

    public function index(Request $request)
    {
        $wishlist = $this->getOrCreateWishlist($request);
        $products = Product::with(['category', 'collection', 'images', 'variants'])
            ->whereHas('wishlistItems', function ($q) use ($wishlist) {
                $q->where('wishlist_id', $wishlist->id);
            })
            ->where('is_active', true)
            ->get()
            ->map(fn($p) => ProductController::formatProduct($p));

        return response()->json([
            'success' => true,
            'data' => $products
        ]);
    }

    public function toggle(Request $request)
    {
        $wishlist = $this->getOrCreateWishlist($request);
        $productId = $request->input('productId');

        $item = WishlistItem::where('wishlist_id', $wishlist->id)
            ->where('product_id', $productId)
            ->first();

        $inWishlist = false;
        if ($item) {
            $item->delete();
            $inWishlist = false;
        } else {
            WishlistItem::create([
                'wishlist_id' => $wishlist->id,
                'product_id' => $productId
            ]);
            $inWishlist = true;
        }

        $items = Product::with(['category', 'collection', 'images', 'variants'])
            ->whereHas('wishlistItems', function ($q) use ($wishlist) {
                $q->where('wishlist_id', $wishlist->id);
            })
            ->where('is_active', true)
            ->get()
            ->map(fn($p) => ProductController::formatProduct($p));

        return response()->json([
            'success' => true,
            'message' => $inWishlist ? 'Added to wishlist' : 'Removed from wishlist',
            'data' => [
                'inWishlist' => $inWishlist,
                'items' => $items
            ]
        ]);
    }
}

