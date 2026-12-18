<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Product;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $query = Review::with('product')->where('status', 'approved')->latest();

        if ($request->filled('productId')) {
            $query->where('product_id', $request->productId);
        }

        $reviews = $query->get()->map(function ($r) {
            return [
                'id' => (string)$r->id,
                'productId' => (string)$r->product_id,
                'userName' => $r->user_name,
                'userEmail' => $r->user_email,
                'rating' => (int)$r->rating,
                'title' => $r->title,
                'comment' => $r->comment,
                'isVerifiedPurchase' => (bool)$r->is_verified_purchase,
                'status' => $r->status,
                'createdAt' => $r->created_at->toISOString()
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $reviews
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'productId' => 'required',
            'userName' => 'required|string|max:100',
            'userEmail' => 'required|email',
            'rating' => 'required|integer|min:1|max:5',
            'title' => 'required|string|max:200',
            'comment' => 'required|string'
        ]);

        $review = Review::create([
            'product_id' => $request->productId,
            'user_name' => $request->userName,
            'user_email' => $request->userEmail,
            'rating' => $request->rating,
            'title' => $request->title,
            'comment' => $request->comment,
            'is_verified_purchase' => true,
            'status' => 'approved' // auto-approve or pending
        ]);

        // Update product rating and reviews count
        $prod = Product::find($request->productId);
        if ($prod) {
            $avg = Review::where('product_id', $prod->id)->where('status', 'approved')->avg('rating');
            $count = Review::where('product_id', $prod->id)->where('status', 'approved')->count();
            $prod->rating = round($avg, 1);
            $prod->reviews_count = $count;
            $prod->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Thank you for your valuable feedback! Your review has been published.',
            'data' => [
                'id' => (string)$review->id,
                'productId' => (string)$review->product_id,
                'userName' => $review->user_name,
                'userEmail' => $review->user_email,
                'rating' => (int)$review->rating,
                'title' => $review->title,
                'comment' => $review->comment,
                'isVerifiedPurchase' => true,
                'status' => $review->status,
                'createdAt' => $review->created_at->toISOString()
            ]
        ], 201);
    }
}

